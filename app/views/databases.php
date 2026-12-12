<main class="container py-4 py-lg-5">

    <!-- En-tête -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

        <div>
            <h1 class="h3 fw-bold mb-1">Mes bases de données</h1>
            <p class="text-muted mb-0">
                Gérez et explorez vos bases de données SQLite.
            </p>
        </div>

        <a href="<?= BASE_URL ?>?action=import" class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>
            Ajouter une base
        </a>

    </div>

    <!-- Statistiques -->
    <div class="d-flex flex-wrap gap-4 mb-4 pb-3 border-bottom">

        <div>
            <div class="text-muted small">Bases enregistrées</div>
            <div class="fs-4 fw-semibold">
                <?= (int) $databaseCount ?>
            </div>
        </div>

        <div>
            <div class="text-muted small">Bases disponibles</div>
            <div class="fs-4 fw-semibold text-success">
                <?= count(array_filter($databases, fn($database) => $database['available'])) ?>
            </div>
        </div>

        <div>
            <div class="text-muted small">Bases indisponibles</div>
            <div class="fs-4 fw-semibold text-danger">
                <?= count(array_filter($databases, fn($database) => !$database['available'])) ?>
            </div>
        </div>

    </div>

    <!-- Liste des bases -->
    <div class="mb-3">
        <h2 class="h5 fw-semibold mb-1">Liste des bases de données</h2>
        <p class="text-muted small mb-0">
            Retrouvez ici toutes vos bases enregistrées.
        </p>
    </div>

    <?php if (empty($databases)): ?>

        <!-- État vide -->
        <div class="border rounded p-4 p-md-5 text-center">

            <i class="bi bi-database-x fs-1 text-muted"></i>

            <h3 class="h5 fw-semibold mt-3">
                Aucune base de données
            </h3>

            <p class="text-muted mb-3">
                Vous n'avez pas encore enregistré de base de données.
            </p>

            <a href="<?= BASE_URL ?>?action=import" class="btn btn-primary">
                <i class="bi bi-plus-lg me-2"></i>
                Importer une base
            </a>

        </div>

    <?php else: ?>

        <div class="table-responsive border rounded">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Nom</th>
                        <th>Identifiant</th>
                        <th>Disponibilité</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($databases as $database): ?>

                        <tr>

                            <!-- Nom -->
                            <td class="ps-3">
                                <div class="fw-semibold">
                                    <?= htmlspecialchars($database['name'], ENT_QUOTES, 'UTF-8') ?>
                                </div>
                                <div class="text-muted small">
                                    Base SQLite
                                </div>
                            </td>

                            <!-- Identifiant -->
                            <td class="text-muted">
                                #<?= (int) $database['id'] ?>
                            </td>

                            <!-- Disponibilité -->
                            <td>
                                <?php if ($database['available']): ?>
                                    <span class="text-success">Disponible</span>
                                <?php else: ?>
                                    <span class="text-danger">Indisponible</span>
                                <?php endif; ?>
                            </td>

                            <!-- Actions -->
                            <td class="text-end pe-3">

                                <div class="d-inline-flex flex-wrap justify-content-end gap-2">

                                    <?php if ($database['available']): ?>

                                        <a href="<?= BASE_URL ?>?action=database&id=<?= (int) $database['id'] ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye me-1"></i>
                                            Explorer
                                        </a>

                                    <?php else: ?>

                                        <button type="button" class="btn btn-sm btn-outline-secondary" disabled>
                                            Indisponible
                                        </button>

                                    <?php endif; ?>

                                    <form action="<?= BASE_URL ?>?action=deleteDatabase" method="POST">

                                        <input type="hidden" name="id" value="<?= (int) $database['id'] ?>">

                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Attention : cette action supprimera définitivement la base et ses fichiers associés. Continuer ?');">

                                            <i class="bi bi-trash me-1"></i>
                                            Supprimer

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</main>