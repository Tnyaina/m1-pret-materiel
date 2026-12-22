<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$equipement = null;
$prets = [];

if ($id === false || $id === null || $id < 1) {
    http_response_code(404);
} else {
    $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $requete->execute([$id]);
    $equipement = $requete->fetch();

    if ($equipement === false) {
        http_response_code(404);
    } else {
        $requete = $pdo->prepare(
            'SELECT emprunteur, date_sortie, date_retour_prevue, date_retour_effective
             FROM prets
             WHERE equipement_id = ?
             ORDER BY date_sortie DESC, id DESC'
        );
        $requete->execute([$id]);
        $prets = $requete->fetchAll();
    }
}
?>
<!doctype html>
<html lang="fr">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Détail équipement | Prêt de matériel</title>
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
                                <a class="nav-link"
                                    href="formulaire.php">Nouveau prêt</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>

        <main class="container my-4">
            <a href="liste.php" class="btn btn-outline-secondary mb-3">
                Retour à la liste
            </a>

            <?php if ($equipement === null || $equipement === false): ?>
                <div class="alert alert-danger">Équipement introuvable.</div>
            <?php else: ?>
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">
                            <?= e($equipement['reference']) ?> - <?= e($equipement['designation']) ?>
                            <span class="badge text-bg-secondary"><?= e($equipement['etat']) ?></span>
                        </h5>

                        <?php if ($equipement['etat'] === 'Disponible'): ?>
                            <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>"
                                class="btn btn-primary">Emprunter</a>
                        <?php endif; ?>
                    </div>
                </div>

                <h4>Historique des prêts</h4>
                <?php if (count($prets) === 0): ?>
                    <p>Aucun prêt enregistré.</p>
                <?php else: ?>
                    <ul class="list-group">
                        <?php foreach ($prets as $pret): ?>
                            <li class="list-group-item">
                                <?= e($pret['emprunteur']) ?> — sortie : <?= e($pret['date_sortie']) ?>
                                — retour prévu : <?= e($pret['date_retour_prevue']) ?>
                                <?php if ($pret['date_retour_effective'] !== null): ?>
                                    — retour effectif : <?= e($pret['date_retour_effective']) ?>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            <?php endif; ?>
        </main>

        <footer class="text-center text-muted py-3 mt-4">
            <p>© 2026 ITUniversity</p>
        </footer>
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
