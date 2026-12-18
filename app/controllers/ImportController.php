
<?php

function showImport(): void
{
    view('import/index');
}

function importDatabase(string $database_name): void
{
    $temporary_files = [];
    $installed_files = [];
    $target_directory = null;

    try {

        // Validate name.
        $database_name = trim($database_name);

        if (!preg_match('/^[a-zA-Z0-9_-]{1,100}$/', $database_name)) {
            throw new RuntimeException('Nom de base de données invalide.');
        }

        if (getDatabaseByName($database_name)) {
            throw new RuntimeException('Cette base de données existe déjà.');
        }

        // Retrieve uploaded files.
        $database_file = $_FILES['database_file'] ?? [];
        $sql_file = $_FILES['sql_file'] ?? [];

        foreach ([$database_file, $sql_file] as $file) {
            if (empty($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])
            ) {
                throw new RuntimeException('Les fichiers envoyés sont invalides.');
            }
        }

        if (strtolower(pathinfo($database_file['name'], PATHINFO_EXTENSION)) !== 'db' ||strtolower(pathinfo($sql_file['name'], PATHINFO_EXTENSION)) !== 'sql'
        ) {
            throw new RuntimeException('Formats de fichiers invalides.');
        }

        // Prepare temporary directory.
        if (!is_dir(UPLOAD_TEMP_PATH)) {
            mkdir(UPLOAD_TEMP_PATH, 0700, true);
        }

        $temporary_database = UPLOAD_TEMP_PATH . '/' . uniqid('', true) . '.db';
        $temporary_sql = UPLOAD_TEMP_PATH . '/' . uniqid('', true) . '.sql';

        if (!move_uploaded_file($database_file['tmp_name'], $temporary_database)) {
            throw new RuntimeException('Impossible de récupérer le fichier SQLite.');
        }

        $temporary_files[] = $temporary_database;

        if (!move_uploaded_file($sql_file['tmp_name'], $temporary_sql)) {
            throw new RuntimeException('Impossible de récupérer le fichier SQL.');
        }

        $temporary_files[] = $temporary_sql;

        // Check SQLite database.
        $sqlite = new PDO('sqlite:' . $temporary_database);
        $sqlite->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $check = $sqlite->query('PRAGMA quick_check')->fetchColumn();
        $sqlite = null;

        if ($check !== 'ok') {
            throw new RuntimeException('La base SQLite est invalide.');
        }

        if (filesize($temporary_sql) === 0) {
            throw new RuntimeException('Le fichier SQL est vide.');
        }

        // Create database directory.
        $target_directory = DATABASES_PATH . '/' . $database_name;

        if (!mkdir($target_directory, 0750)) {
            throw new RuntimeException('Impossible de créer le dossier.');
        }

        // Install files.
        $target_database = $target_directory . '/' . $database_name . '.db';
        $target_sql = $target_directory . '/' . $database_name . '.sql';

        $installed_files = [$target_database, $target_sql];

        if (!copy($temporary_database, $target_database) ||!copy($temporary_sql, $target_sql)
        ) {
            throw new RuntimeException('Impossible d’installer les fichiers.');
        }

        // Register database.
        if (!addDatabase($database_name)) {
            throw new RuntimeException('Impossible d’enregistrer la base.');
        }

        // Remove temporary files.
        foreach ($temporary_files as $file) {
            unlink($file);
        }

    } catch (Throwable $exception) {

        error_log('IMPORT: ' . $exception->getMessage());

        // Remove installed files and temporary files.
        foreach (array_merge($installed_files, $temporary_files) as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }

        if ($target_directory && is_dir($target_directory)) {
            rmdir($target_directory);
        }

        $error = $exception instanceof RuntimeException? $exception->getMessage() : 'Une erreur est survenue pendant l’importation.';

        view('import/index', 
        ['error' => $error,
        ]);
    }

    redirect('databases');
}