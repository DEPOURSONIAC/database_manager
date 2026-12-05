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

            <li class="breadcrumb-item active" aria-current="page">
                <?= htmlspecialchars($database_name, ENT_QUOTES, 'UTF-8') ?>
            </li>
        </ol>
    </nav>


    <!-- Header -->
    <header class="mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-3">

            <div>
                <div class="d-flex align-items-center gap-2 mb-2">

                    <span class="text-muted small">BASE DE DONNÉES</span>

                    <?php if ($available): ?>
                        <span class="small text-success">Disponible</span>
                    <?php else: ?>
                        <span class="small text-danger">Indisponible</span>
                    <?php endif; ?>

                </div>

                <h1 class="h3 fw-semibold mb-1">
                    <?= htmlspecialchars($database_name, ENT_QUOTES, 'UTF-8') ?>
                </h1>

                <p class="text-muted mb-0">
                    Exploration des tables et des vues SQLite.
                </p>
            </div>

            <a href="<?= BASE_URL ?>?action=databases" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>
                Retour
            </a>

        </div>
    </header>


    <!-- Summary -->
    <section class="border rounded-3 mb-4">
        <div class="row g-0">

            <!-- Tables -->
            <div class="col-6 col-md-4 p-3 border-end">
                <div class="text-muted small mb-1">Tables</div>
                <div class="fs-4 fw-semibold">
                    <?= $tableCount ?>
                </div>
            </div>

            <!-- Views -->
            <div class="col-6 col-md-4 p-3 border-end">
                <div class="text-muted small mb-1">Vues</div>
                <div class="fs-4 fw-semibold">
                    <?= $viewCount ?>
                </div>
            </div>

            <!-- Format -->
            <div class="col-12 col-md-4 p-3">
                <div class="text-muted small mb-1">Format</div>
                <div class="fs-6 fw-semibold">SQLite</div>
            </div>

        </div>
    </section>


    <!-- Database objects -->
    <section>

        <div class="mb-3">
            <h2 class="h5 fw-semibold mb-1">
                Objets de la base
            </h2>

            <p class="text-muted small mb-0">
                Sélectionnez une table ou une vue pour consulter ses données.
            </p>
        </div>


        <!-- Tables -->
        <div class="border rounded-3 mb-4">

            <div class="d-flex justify-content-between align-items-center px-3 py-3 border-bottom">

                <h3 class="h6 fw-semibold mb-0">
                    Tables
                </h3>

                <span class="text-muted small">
                    <?= $tableCount ?> résultat(s)
                </span>

            </div>


            <?php if ($tableCount > 0): ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-3 fw-medium text-muted small">
                                    Nom
                                </th>

                                <th class="text-muted fw-medium small">
                                    Type
                                </th>

                                <th class="text-end pe-3"></th>
                            </tr>
                        </thead>


                        <tbody>

                            <?php foreach ($tables as $table): ?>

                                <tr>
                                    <td class="ps-3">

                                        <a href="<?= BASE_URL ?>?action=table&id=<?= (int) $id ?>&table=<?= urlencode($table['name']) ?>" class="text-decoration-none text-body fw-medium">

                                            <i class="bi bi-table text-muted me-2"></i>

                                            <?= htmlspecialchars($table['name'], ENT_QUOTES, 'UTF-8') ?>

                                        </a>

                                    </td>


                                    <td>
                                        <span class="text-muted small">
                                            Table
                                        </span>
                                    </td>


                                    <td class="text-end pe-3">

                                        <a href="<?= BASE_URL ?>?action=table&id=<?= (int) $id ?>&table=<?= urlencode($table['name']) ?>" class="text-muted" aria-label="Consulter <?= htmlspecialchars($table['name'], ENT_QUOTES, 'UTF-8') ?>">

                                            <i class="bi bi-arrow-up-right"></i>

                                        </a>

                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <p class="text-muted small px-3 py-4 mb-0">
                    Aucune table dans cette base de données.
                </p>

            <?php endif; ?>

        </div>



        <!-- Views -->
        <div class="border rounded-3">

            <div class="d-flex justify-content-between align-items-center px-3 py-3 border-bottom">

                <h3 class="h6 fw-semibold mb-0">
                    Vues
                </h3>

                <span class="text-muted small">
                    <?= $viewCount ?> résultat(s)
                </span>

            </div>


            <?php if ($viewCount > 0): ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-3 fw-medium text-muted small">
                                    Nom
                                </th>

                                <th class="text-muted fw-medium small">
                                    Type
                                </th>

                                <th class="text-end pe-3"></th>
                            </tr>
                        </thead>


                        <tbody>

                            <?php foreach ($views as $view): ?>

                                <tr>
                                    <td class="ps-3">

                                        <a href="<?= BASE_URL ?>?action=table&id=<?= (int) $id ?>&table=<?= urlencode($view['name']) ?>" class="text-decoration-none text-body fw-medium">

                                            <i class="bi bi-eye text-muted me-2"></i>

                                            <?= htmlspecialchars($view['name'], ENT_QUOTES, 'UTF-8') ?>

                                        </a>

                                    </td>


                                    <td>
                                        <span class="text-muted small">
                                            Vue
                                        </span>
                                    </td>


                                    <td class="text-end pe-3">

                                        <a href="<?= BASE_URL ?>?action=table&id=<?= (int) $id ?>&table=<?= urlencode($view['name']) ?>" class="text-muted" aria-label="Consulter <?= htmlspecialchars($view['name'], ENT_QUOTES, 'UTF-8') ?>">

                                            <i class="bi bi-arrow-up-right"></i>

                                        </a>

                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <p class="text-muted small px-3 py-4 mb-0">
                    Aucune vue dans cette base de données.
                </p>

            <?php endif; ?>

        </div>

    </section>


    <!-- Footer -->
    <footer class="border-top mt-5 pt-3">

        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 text-muted small">

            <span>
                <i class="bi bi-shield-lock me-1"></i>
                Accès en lecture seule
            </span>

            <span>
                <?= $tableCount + $viewCount ?> objet(s) au total
            </span>

        </div>

    </footer>

</main>