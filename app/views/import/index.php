<div class="container-fluid py-4">

    <!-- En-tête -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item">
                        <a href="#" class="text-decoration-none">Accueil</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="#" class="text-decoration-none">Bases de données</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Importer
                    </li>
                </ol>
            </nav>

            <h1 class="h3 fw-bold mb-1">Importer une base de données</h1>
            <p class="text-muted mb-0">
                Importez une base SQLite existante ou créez-en une depuis un script SQL.
            </p>
        </div>

        <a href="#" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>
            Retour aux bases
        </a>
    </div>

    <!-- Formulaire d'importation -->
    <div class="row justify-content-center">
        <div class="col-xl-9 col-xxl-8">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-lg-5">

                    <!-- Présentation -->
                    <div class="text-center mb-4">
                        <div class="rounded-4 bg-primary bg-opacity-10 text-primary d-inline-flex
                                    align-items-center justify-content-center p-3 mb-3">
                            <i class="bi bi-database-add fs-2"></i>
                        </div>

                        <h2 class="h4 fw-bold mb-2">
                            Nouvelle base de données
                        </h2>

                        <p class="text-muted mb-0">
                            Renseignez un nom et choisissez votre méthode d'importation.
                        </p>
                    </div>

                    <hr class="my-4">

                    <!-- Nom commun -->
                    <div class="mb-4">
                        <label for="databaseName" class="form-label fw-semibold">
                            Nom de la base de données
                            <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control form-control-lg"
                            id="databaseName"
                            name="database_name"
                            placeholder="Ex : ecommerce"
                            required
                        >

                        <div class="form-text">
                            Ce nom sera utilisé pour le dossier et les deux fichiers associés.
                        </div>
                    </div>

                    <!-- Aperçu des fichiers -->
                    <div class="bg-light rounded-3 p-3 mb-4">

                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bi bi-folder2-open text-primary"></i>
                            <span class="fw-semibold small">Aperçu de l'organisation</span>
                        </div>

                        <div class="d-flex flex-column gap-2">

                            <div class="d-flex align-items-center gap-3">
                                <i class="bi bi-folder-fill text-warning"></i>
                                <span class="small text-muted">storage/databases/</span>
                                <span class="fw-semibold small" id="previewFolder">
                                    nom_base/
                                </span>
                            </div>

                            <div class="d-flex align-items-center gap-3 ps-4">
                                <i class="bi bi-database text-primary"></i>
                                <span class="small fw-medium" id="previewDb">
                                    nom_base.db
                                </span>
                            </div>

                            <div class="d-flex align-items-center gap-3 ps-4">
                                <i class="bi bi-filetype-sql text-success"></i>
                                <span class="small fw-medium" id="previewSql">
                                    nom_base.sql
                                </span>
                            </div>

                        </div>
                    </div>

                    <!-- Méthode d'importation -->
                    <h3 class="h6 fw-bold mb-3">
                        Méthode d'importation
                    </h3>

                    <div class="row g-3 mb-4">

                        <!-- Fichier SQLite -->
                        <div class="col-md-6">
                            <div class="border rounded-3 p-3 h-100">

                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="bi bi-database text-primary fs-4"></i>
                                    <span class="fw-semibold">Base SQLite</span>
                                </div>

                                <p class="text-muted small mb-3">
                                    Importer une base existante.
                                </p>

                                <label for="databaseFile" class="form-label small fw-semibold">
                                    Fichier SQLite
                                </label>

                                <input
                                    type="file"
                                    class="form-control"
                                    id="databaseFile"
                                    name="database_file"
                                    accept=".db,.sqlite,.sqlite3"
                                    required
                                >

                                <div class="form-text">
                                    Formats : .db, .sqlite, .sqlite3
                                </div>

                            </div>
                        </div>

                        <!-- Fichier SQL -->
                        <div class="col-md-6">
                            <div class="border rounded-3 p-3 h-100">

                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="bi bi-filetype-sql text-success fs-4"></i>
                                    <span class="fw-semibold">Script SQL</span>
                                </div>

                                <p class="text-muted small mb-3">
                                    Importer le script associé à la base.
                                </p>

                                <label for="sqlFile" class="form-label small fw-semibold">
                                    Fichier SQL
                                </label>

                                <input
                                    type="file"
                                    class="form-control"
                                    id="sqlFile"
                                    name="sql_file"
                                    accept=".sql"
                                    required
                                >

                                <div class="form-text">
                                    Format : .sql
                                </div>

                            </div>
                        </div>

                    </div>

                    <!-- Information -->
                    <div class="alert alert-info border-0 d-flex gap-3 align-items-start mb-4">
                        <i class="bi bi-info-circle-fill mt-1"></i>
                        <div class="small">
                            <strong>À savoir</strong>
                            <p class="mb-0 mt-1">
                                Les deux fichiers doivent correspondre à la même base de données.
                                Ils seront enregistrés dans un dossier portant le nom renseigné
                                ci-dessus.
                            </p>
                        </div>
                    </div>

                    <!-- Bouton -->
                    <button
                        type="submit"
                        class="btn btn-primary btn-lg w-100"
                        disabled
                    >
                        <i class="bi bi-cloud-arrow-up me-2"></i>
                        Importer la base de données
                    </button>

                </div>
            </div>

            <!-- Sécurité -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body p-4">

                    <h3 class="h6 fw-bold mb-3">
                        <i class="bi bi-shield-check text-success me-2"></i>
                        Sécurité de l'importation
                    </h3>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <div class="d-flex gap-2 small">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                Vérification des fichiers importés.
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex gap-2 small">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                Protection contre les noms dangereux.
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex gap-2 small">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                Prévention des doublons.
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex gap-2 small">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                Stockage hors du répertoire public.
                            </div>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

<!-- Aperçu dynamique du nom -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const nameInput = document.getElementById('databaseName');

    const previewFolder = document.getElementById('previewFolder');
    const previewDb = document.getElementById('previewDb');
    const previewSql = document.getElementById('previewSql');

    nameInput.addEventListener('input', function () {

        const name = this.value.trim() || 'nom_base';

        previewFolder.textContent = name + '/';
        previewDb.textContent = name + '.db';
        previewSql.textContent = name + '.sql';

    });

});
</script>
