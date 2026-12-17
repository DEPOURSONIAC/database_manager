<?php

/**
 * Display all registered databases.
 *
 * @return void
 */
function showDatabases(): void
{
    $databases = getAllDatabases();

    foreach ($databases as &$database) {
        $database['available'] = tableModelIsDatabaseAvailable($database['name']);
    }

    unset($database);

    $databaseCount = count($databases);

    view('databases', [
        'databases' => $databases,
        'databaseCount' => $databaseCount,
    ]);
}


/**
 * Display a specific database and its tables and views.
 *
 * @param int $id The database identifier.
 * @return void
 */
function showDatabase(int $id): void
{
    $database_name = 'BDD_NON_EXISTANTE';
    $tables = [];
    $views = [];
    $tableCount = 0;
    $viewCount = 0;
    $available = false;

    $database_report = getDatabaseById($id);

    if ($database_report !== null) {

        $database_name = $database_report['name'];

        $objects = getTablesAndViews($database_name);

        foreach ($objects as $object) {
            if ($object['type'] === 'table') {
                $tables[] = $object;
            } elseif ($object['type'] === 'view') {
                $views[] = $object;
            }
        }

        $tableCount = count($tables);
        $viewCount = count($views);

        $available = true;
    }

    view('database/index', [
        'database_name' => $database_name,
        'tables' => $tables,
        'views' => $views,
        'tableCount' => $tableCount,
        'viewCount' => $viewCount,
        'id' => $id,
        'available' => $available,
    ]);
}

/**
 * Delete a registered database and its associated files.
 *
 * @param int $id Database identifier.
 *
 * @return void
 */


function deleteDatabase(int $id): void
{
    $deleted = false;
    $database = getDatabaseById($id);

    if ($database !== null) {
        $filesDeleted = deleteDatabaseFiles($database['name']);

        if ($filesDeleted) {
            $deleted = deleteDatabaseRecord($id);
        }
    }

    if (!$deleted) {
        error_log('DELETE: Échec de suppression de la base ID ' . $id);
    }

    redirect('databases');
}