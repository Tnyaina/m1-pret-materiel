<!doctype html>
<html lang="fr">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?> | Prêt de matériel</title>
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
            rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">
    </head>
    <body>
        <header>
            <nav class="navbar navbar-expand-md">
                <div class="container">
                    <a class="navbar-brand" href="index.php">
                        Prêt de matériel
                    </a>
                    <button class="navbar-toggler" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#menu">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="menu">
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item">
                                <a class="nav-link <?= $pageActive === 'accueil' ? 'active' : '' ?>"
                                    href="index.php">Accueil</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $pageActive === 'equipements' ? 'active' : '' ?>"
                                    href="liste.php">Équipements</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $pageActive === 'pret' ? 'active' : '' ?>"
                                    href="formulaire.php">Nouveau prêt</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>
        <footer class="text-center text-muted py-3 mt-4">
            <p>© 2026 ITUniversity</p>
        </footer>
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
