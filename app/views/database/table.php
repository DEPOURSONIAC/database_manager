<main class="container py-4 py-lg-5">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb small mb-0">

            <li class="breadcrumb-item">
                <a href="<?= BASE_URL ?>?action=home" class="text-decoration-none text-muted">
                    Accueil
                </a>
            </li>

            <li class="breadcrumb-item">
                <a href="<?= BASE_URL ?>?action=databases" class="text-decoration-none text-muted">
                    Bases de données
                </a>
            </li>

            <li class="breadcrumb-item">
                <a href="<?= BASE_URL ?>?action=database&id=<?= (int) $id ?>" class="text-decoration-none text-muted">
                    <?= htmlspecialchars($database_name ?? '', ENT_QUOTES, 'UTF-8') ?>
                </a>
            </li>

            <li class="breadcrumb-item active" aria-current="page">
                <?= htmlspecialchars($table_name, ENT_QUOTES, 'UTF-8') ?>
            </li>

        </ol>
    </nav>


    <!-- Header -->
    <header class="mb-4">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3">

            <div>

                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="text-muted small">TABLE SQLITE</span>
                    <span class="small text-success">Lecture seule</span>
                </div>

                <h1 class="h3 fw-semibold mb-1">
                    <?= htmlspecialchars($table_name, ENT_QUOTES, 'UTF-8') ?>
                </h1>

                <p class="text-muted mb-0">
                    Structure et contenu de la table.
                </p>

            </div>

            <a href="<?= BASE_URL ?>?action=database&id=<?= (int) $id ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>
                Retour à la base
            </a>

        </div>

    </header>


    <!-- Summary -->
    <section class="border rounded-3 mb-4">

        <div class="row g-0">

            <!-- Columns -->
            <div class="col-6 col-md-4 p-3 border-end">
                <div class="text-muted small mb-1">
                    Colonnes
                </div>

                <div class="fs-4 fw-semibold">
                    <?= count($columns) ?>
                </div>
            </div>


            <!-- Records -->
            <div class="col-6 col-md-4 p-3 border-end">
                <div class="text-muted small mb-1">
                    Enregistrements
                </div>

                <div class="fs-4 fw-semibold">
                    <?= number_format($rowCount, 0, ',', ' ') ?>
                </div>
            </div>


            <!-- Database -->
            <div class="col-12 col-md-4 p-3">
                <div class="text-muted small mb-1">
                    Base de données
                </div>

                <div class="fw-semibold text-truncate">
                    <?= htmlspecialchars($database_name ?? '', ENT_QUOTES, 'UTF-8') ?>
                </div>
            </div>

        </div>

    </section>


    <!-- Table structure -->
    <section class="mb-5">

        <div class="mb-3">
            <h2 class="h5 fw-semibold mb-1">
                Structure
            </h2>

            <p class="text-muted small mb-0">
                Colonnes et propriétés de la table.
            </p>
        </div>


        <div class="border rounded-3">

            <?php if (empty($columns)): ?>

                <p class="text-muted small px-3 py-4 mb-0">
                    Aucune colonne trouvée.
                </p>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-3 text-muted small fw-medium">
                                    Nom
                                </th>

                                <th class="text-muted small fw-medium">
                                    Type
                                </th>

                                <th class="text-muted small fw-medium">
                                    NULL autorisé
                                </th>

                                <th class="text-muted small fw-medium">
                                    Clé primaire
                                </th>
                            </tr>
                        </thead>


                        <tbody>

                            <?php foreach ($columns as $column): ?>

                                <tr>

                                    <td class="ps-3 fw-medium">
                                        <?= htmlspecialchars($column['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>


                                    <td>
                                        <code class="text-body">
                                            <?= htmlspecialchars($column['type'] ?: 'Aucun', ENT_QUOTES, 'UTF-8') ?>
                                        </code>
                                    </td>


                                    <td>
                                        <?php if (!empty($column['notnull'])): ?>
                                            <span class="text-muted">Non</span>
                                        <?php else: ?>
                                            <span class="text-muted">Oui</span>
                                        <?php endif; ?>
                                    </td>


                                    <td>
                                        <?php if (!empty($column['pk'])): ?>
                                            <span class="text-primary fw-medium">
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

    </section>


    <!-- Table records -->
    <section>

        <div class="d-flex flex-column flex-md-row
                    justify-content-between align-items-md-center gap-2 mb-3">

            <div>
                <h2 class="h5 fw-semibold mb-1">
                    Enregistrements
                </h2>

                <p class="text-muted small mb-0">
                    Données contenues dans cette table.
                </p>
            </div>

            <span class="text-muted small">
                <?= count($rows) ?> ligne(s) affichée(s)
            </span>

        </div>


        <div class="border rounded-3">

            <?php if (empty($rows)): ?>

                <div class="px-3 py-5 text-center">

                    <h3 class="h6 fw-semibold">
                        Aucun enregistrement
                    </h3>

                    <p class="text-muted small mb-0">
                        Cette table ne contient aucune donnée.
                    </p>

                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover table-striped
                                  align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <?php foreach (array_keys($rows[0]) as $columnName): ?>

                                    <th class="text-nowrap text-muted
                                               small fw-medium">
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

                                                <span class="text-muted fst-italic">
                                                    NULL
                                                </span>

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


                <div class="border-top px-3 py-3">

                    <p class="text-muted small mb-0">
                        <?= count($rows) ?> enregistrement(s) affiché(s)
                        sur <?= number_format($rowCount, 0, ',', ' ') ?>.
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </section>


    <!-- Footer -->
    <footer class="border-top mt-5 pt-3">

        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 text-muted small">

            <span>
                <i class="bi bi-shield-lock me-1"></i>
                Consultation en lecture seule
            </span>

            <span>
                <?= count($columns) ?> colonne(s) ·
                <?= number_format($rowCount, 0, ',', ' ') ?> enregistrement(s)
            </span>

        </div>

    </footer>

</main>