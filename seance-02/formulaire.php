<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$erreurs = [];
$emprunteur = '';
$email = '';
$dateSortie = '';
$dateRetour = '';
$remarques = '';
$equipementSelectionne = (int) ($_GET['equipement'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $equipementSelectionne = filter_var($_POST['equipement'] ?? '', FILTER_VALIDATE_INT);
    $dateSortie = trim($_POST['date_sortie'] ?? '');
    $dateRetour = trim($_POST['date_retour'] ?? '');
    $remarques = trim($_POST['remarques'] ?? '');

    if ($emprunteur === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'L’adresse e-mail est invalide.';
    }
    if ($dateSortie === '') {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }
    if ($dateRetour === '') {
        $erreurs[] = 'La date de retour est obligatoire.';
    }

    $sortie = DateTimeImmutable::createFromFormat('!Y-m-d', $dateSortie);
    $retour = DateTimeImmutable::createFromFormat('!Y-m-d', $dateRetour);

    if ($dateSortie !== '' && (!$sortie || $sortie->format('Y-m-d') !== $dateSortie)) {
        $erreurs[] = 'La date de sortie est invalide.';
    }
    if ($dateRetour !== '' && (!$retour || $retour->format('Y-m-d') !== $dateRetour)) {
        $erreurs[] = 'La date de retour est invalide.';
    }
    if ($sortie && $retour && $retour < $sortie) {
        $erreurs[] = 'La date de retour ne peut pas précéder la date de sortie.';
    }

    if ($equipementSelectionne === false || $equipementSelectionne < 1) {
        $erreurs[] = 'Choisissez un équipement disponible.';
    } else {
        $verification = $pdo->prepare(
            "SELECT id FROM equipements WHERE id = ? AND etat = 'Disponible'"
        );
        $verification->execute([$equipementSelectionne]);
        if (!$verification->fetch()) {
            $erreurs[] = 'Cet équipement n’est pas disponible.';
        }
    }

    if (!$erreurs) {
        try {
            $pdo->beginTransaction();

            $miseAJour = $pdo->prepare(
                "UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'"
            );
            $miseAJour->execute([$equipementSelectionne]);

            if ($miseAJour->rowCount() !== 1) {
                $pdo->rollBack();
                $erreurs[] = 'Cet équipement n’est plus disponible.';
            } else {
                $ajout = $pdo->prepare(
                    'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                     VALUES (?, ?, ?, ?, ?, ?)'
                );
                $ajout->execute([
                    $equipementSelectionne,
                    $emprunteur,
                    $email,
                    $dateSortie,
                    $dateRetour,
                    $remarques === '' ? null : $remarques,
                ]);

                $pdo->commit();
                header('Location: liste.php', true, 303);
                exit;
            }
        } catch (PDOException $erreur) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = 'L’enregistrement a échoué. Réessayez.';
        }
    }
}

$equipementsDisponibles = $pdo->query(
    "SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
)->fetchAll();
?>
<!doctype html>
<html lang="fr">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Nouveau prêt | Prêt de matériel</title>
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
                                <a class="nav-link"
                                    href="liste.php">Équipements</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active"
                                    href="formulaire.php">Nouveau prêt</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>

        <main class="container my-4">
            <h2>Nouveau prêt</h2>

            <?php if ($erreurs): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($erreurs as $erreur): ?>
                            <li><?= e($erreur) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="formulaire.php" method="post">

                <div class="mb-3">
                    <label for="emprunteur" class="form-label">Nom de
                        l'emprunteur</label>
                    <input type="text" class="form-control" id="emprunteur"
                        name="emprunteur" value="<?= e($emprunteur) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="email"
                        name="email" value="<?= e($email) ?>" required>
                </div>

                <div class="mb-3">
                    <label for="equipement"
                        class="form-label">Équipement</label>
                    <select class="form-select" id="equipement"
                        name="equipement" required>
                        <option value="">Choisir un équipement</option>
                        <?php foreach ($equipementsDisponibles as $eq): ?>
                            <option value="<?= (int) $eq['id'] ?>"
                                <?= (int) $eq['id'] === $equipementSelectionne ? 'selected' : '' ?>>
                                <?= e($eq['reference']) ?> — <?= e($eq['designation']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="date_sortie" class="form-label">Date de
                            sortie</label>
                        <input type="date" class="form-control" id="date_sortie"
                            name="date_sortie" value="<?= e($dateSortie) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="date_retour" class="form-label">Retour
                            prévu</label>
                        <input type="date" class="form-control" id="date_retour"
                            name="date_retour" value="<?= e($dateRetour) ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="remarques" class="form-label">Remarques</label>
                    <textarea class="form-control" id="remarques"
                        name="remarques" rows="3"><?= e($remarques) ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Enregistrer le
                    prêt</button>

            </form>
        </main>

        <footer class="text-center text-muted py-3 mt-4">
            <p>© 2026 ITUniversity</p>
        </footer>
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
