
<div class="container-fluid py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item">
                        <a href="index.php?action=home" class="text-decoration-none">Accueil</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="index.php?action=databases" class="text-decoration-none">Bases de données</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Importer
                    </li>
                </ol>
            </nav>

            <h1 class="h3 fw-bold mb-1">Importer une base de données</h1>
            <p class="text-muted mb-0">
                Importez une base SQLite existante avec son export SQL.
            </p>
        </div>

        <a href="index.php?action=databases" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>
            Retour aux bases
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-9 col-xxl-8">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-lg-5">

                    <div class="text-center mb-4">
                        <div class="rounded-4 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center p-3 mb-3">
                            <i class="bi bi-database-add fs-2"></i>
                        </div>

                        <h2 class="h4 fw-bold mb-2">Nouvelle base de données</h2>

                        <p class="text-muted mb-0">
                            Renseignez un nom et sélectionnez vos deux fichiers.
                        </p>
                    </div>

                    <hr class="my-4">

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger" role="alert">
                            <?= e($error) ?>
                        </div>
                    <?php endif; ?>

                    <form action="index.php?action=import" method="POST" enctype="multipart/form-data">

                        <!-- Nom de la base -->
                        <div class="mb-4">
                            <label for="database_name" class="form-label fw-semibold">
                                Nom de la base de données
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" class="form-control form-control-lg" id="database_name" name="database_name" placeholder="Ex : ecommerce" pattern="[a-zA-Z0-9_-]+" maxlength="100" required>

                            <div class="form-text">
                                Ce nom sera utilisé pour le dossier et les deux fichiers.
                            </div>
                        </div>

                        <!-- Aperçu -->
                        <div class="bg-light rounded-3 p-3 mb-4">

                            <div class="d-flex align-items-center gap-2 mb-3">
                                <i class="bi bi-folder2-open text-primary"></i>
                                <span class="fw-semibold small">Aperçu de l'organisation</span>
                            </div>

                            <div class="d-flex flex-column gap-2">

                                <div class="d-flex align-items-center gap-3">
                                    <i class="bi bi-folder-fill text-warning"></i>
                                    <span class="small text-muted">storage/databases/</span>
                                    <span class="fw-semibold small" id="preview_folder">
                                        nom_base/
                                    </span>
                                </div>

                                <div class="d-flex align-items-center gap-3 ps-4">
                                    <i class="bi bi-database text-primary"></i>
                                    <span class="small fw-medium" id="preview_db">
                                        nom_base.db
                                    </span>
                                </div>

                                <div class="d-flex align-items-center gap-3 ps-4">
                                    <i class="bi bi-filetype-sql text-success"></i>
                                    <span class="small fw-medium" id="preview_sql">
                                        nom_base.sql
                                    </span>
                                </div>

                            </div>
                        </div>

                        <!-- Fichiers -->
                        <h3 class="h6 fw-bold mb-3">Fichiers à importer</h3>

                        <div class="row g-3 mb-4">

                            <div class="col-md-6">
                                <div class="border rounded-3 p-3 h-100">

                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="bi bi-database text-primary fs-4"></i>
                                        <span class="fw-semibold">Base SQLite</span>
                                    </div>

                                    <label for="database_file" class="form-label small fw-semibold">
                                        Fichier SQLite
                                    </label>

                                    <input type="file" class="form-control" id="database_file" name="database_file" accept=".db" required>

                                    <div class="form-text">
                                        Formats : .db
                                    </div>

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="border rounded-3 p-3 h-100">

                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="bi bi-filetype-sql text-success fs-4"></i>
                                        <span class="fw-semibold">Export SQL</span>
                                    </div>

                                    <label for="sql_file" class="form-label small fw-semibold">
                                        Fichier SQL
                                    </label>

                                    <input type="file" class="form-control" id="sql_file" name="sql_file" accept=".sql" required>

                                    <div class="form-text">
                                        Format : .sql
                                    </div>

                                </div>
                            </div>

                        </div>

                        <div class="alert alert-info border-0 d-flex gap-3 align-items-start mb-4">
                            <i class="bi bi-info-circle-fill mt-1"></i>
                            <div class="small">
                                <strong>À savoir</strong>
                                <p class="mb-0 mt-1">
                                    Les deux fichiers doivent correspondre à la même base de données.
                                    Ils seront renommés avec le nom renseigné ci-dessus.
                                </p>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-cloud-arrow-up me-2"></i>
                            Importer la base de données
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const name_input = document.getElementById('database_name');

    const preview_folder = document.getElementById('preview_folder');
    const preview_db = document.getElementById('preview_db');
    const preview_sql = document.getElementById('preview_sql');

    name_input.addEventListener('input', function () {

        const database_name = this.value.trim() || 'nom_base';

        preview_folder.textContent = database_name + '/';
        preview_db.textContent = database_name + '.db';
        preview_sql.textContent = database_name + '.sql';

    });

});
</script>