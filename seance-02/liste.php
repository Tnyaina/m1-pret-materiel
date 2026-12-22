<!doctype html>
<html lang="fr">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Équipements | Prêt de matériel</title>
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
                                <a class="nav-link"
                                    href="index.php">Accueil</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active"
                                    href="liste.php">Équipements</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link"
                                    href="formulaire.php">Nouveau prêt</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>

        <main class="container my-4">
            <h2>Équipements</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Désignation</th>
                        <th>État</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>VP-001</td>
                        <td>Vidéo projecteur</td>
                        <td><span class="badge text-bg-success">Disponible</span></td>
                        <td><a
                                href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
                    </tr>
                    <tr>
                        <td>PC-001</td>
                        <td>Ordinateur portable</td>
                        <td><span class="badge text-bg-warning">Prêté</span></td>
                        <td><a
                                href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
                    </tr>
                    <tr>
                        <td>IM-001</td>
                        <td>Imprimante</td>
                        <td><span class="badge text-bg-danger">En panne</span></td>
                        <td><a
                                href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
                    </tr>
                    <tr>
                        <td>SR-001</td>
                        <td>Souris sans fil</td>
                        <td><span class="badge text-bg-success">Disponible</span></td>
                        <td><a
                                href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
                    </tr>
                </tbody>
            </table>
        </main>

        <footer class="text-center text-muted py-3 mt-4">
            <p>© 2026 ITUniversity</p>
        </footer>
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
