<main class="container-fluid py-4">

    <!-- Fil d'Ariane -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="<?= BASE_URL ?>?action=home" class="text-decoration-none">
                    Accueil
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="<?= BASE_URL ?>?action=databases" class="text-decoration-none">
                    Mes bases de données
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="<?= BASE_URL ?>?action=database&id=<?= $id ?>" class="text-decoration-none">
                    <?= htmlspecialchars($database_name ?? '', ENT_QUOTES, 'UTF-8') ?>
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                <?= htmlspecialchars($table_name, ENT_QUOTES, 'UTF-8') ?>
            </li>
        </ol>
    </nav>

    <!-- En-tête -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="rounded-3 bg-primary bg-opacity-10 p-2">
                    <i class="bi bi-table text-primary fs-4"></i>
                </div>
                <span class="badge rounded-pill text-bg-success">
                    <i class="bi bi-eye me-1"></i>
                    Lecture seule
                </span>
            </div>

            <h1 class="h3 fw-bold mb-1">
                <?= htmlspecialchars($table_name, ENT_QUOTES, 'UTF-8') ?>
            </h1>

            <p class="text-muted mb-0">
                Consultez les colonnes et les enregistrements de cette table.
            </p>
        </div>

        <a href="<?= BASE_URL ?>?action=database&id=<?= $id ?>"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>
            Retour à la base
        </a>
    </div>

    <!-- Statistiques -->
    <div class="row g-3 mb-4">

        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary bg-opacity-10 p-3">
                        <i class="bi bi-list-columns fs-3 text-primary"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-1">Colonnes</p>
                        <h2 class="h3 fw-bold mb-0"><?= count($columns) ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success bg-opacity-10 p-3">
                        <i class="bi bi-card-list fs-3 text-success"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-1">Enregistrements</p>
                        <h2 class="h3 fw-bold mb-0">
                            <?= number_format($rowCount, 0, ',', ' ') ?>
                        </h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-info bg-opacity-10 p-3">
                        <i class="bi bi-database fs-3 text-info"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-1">Base de données</p>
                        <h2 class="h5 fw-bold mb-0">
                            <?= htmlspecialchars($database_name ?? '', ENT_QUOTES, 'UTF-8') ?>
                        </h2>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Structure de la table -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 px-4 pt-4">
            <h2 class="h5 fw-bold mb-1">
                <i class="bi bi-diagram-3 text-primary me-2"></i>
                Structure de la table
            </h2>
            <p class="text-muted small mb-0">
                Liste des colonnes et de leurs propriétés.
            </p>
        </div>

        <div class="card-body p-4">
            <?php if (empty($columns)): ?>
                <p class="text-muted mb-0">
                    Aucune colonne trouvée.
                </p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nom</th>
                                <th>Type</th>
                                <th>Null autorisé</th>
                                <th>Clé primaire</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($columns as $column): ?>
                                <tr>
                                    <td class="fw-semibold">
                                        <?= htmlspecialchars($column['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>
                                    <td>
                                        <span class="badge text-bg-light">
                                            <?= htmlspecialchars($column['type'] ?: 'Aucun', ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= !empty($column['notnull']) ? 'Non' : 'Oui' ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($column['pk'])): ?>
                                            <span class="badge text-bg-warning">
                                                <i class="bi bi-key-fill me-1"></i>
                                                Oui
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">Non</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Données de la table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 px-4 pt-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div>
                    <h2 class="h5 fw-bold mb-1">
                        <i class="bi bi-table text-primary me-2"></i>
                        Enregistrements
                    </h2>
                    <p class="text-muted small mb-0">
                        Contenu de la table <?= htmlspecialchars($table_name, ENT_QUOTES, 'UTF-8') ?>.
                    </p>
                </div>

                <span class="badge text-bg-light">
                    <?= count($rows) ?> lignes affichées
                </span>
            </div>
        </div>

        <div class="card-body p-4">

            <?php if (empty($rows)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-4 text-muted"></i>
                    <h3 class="h6 fw-semibold mt-3">Aucun enregistrement</h3>
                    <p class="text-muted mb-0">
                        Cette table ne contient aucune donnée.
                    </p>
                </div>
            <?php else: ?>

                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <?php foreach (array_keys($rows[0]) as $columnName): ?>
                                    <th class="text-nowrap">
                                        <?= htmlspecialchars((string) $columnName, ENT_QUOTES, 'UTF-8') ?>
                                    </th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($rows as $row): ?>
                                <tr>
                                    <?php foreach ($row as $value): ?>
                                        <td class="text-nowrap">
                                            <?php if ($value === null): ?>
                                                <span class="text-muted fst-italic">NULL</span>
                                            <?php else: ?>
                                                <?= htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') ?>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <p class="text-muted small mt-3 mb-0">
                    <?= count($rows) ?> enregistrement(s) affiché(s)
                    sur <?= number_format($rowCount, 0, ',', ' ') ?>.
                </p>

            <?php endif; ?>

        </div>
    </div>

</main>