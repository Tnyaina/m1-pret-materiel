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
<?php
$titrePage = 'Détail équipement';
$pageActive = 'equipements';
require __DIR__ . '/inc/header.php';
?>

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

        <?php require __DIR__ . '/inc/footer.php'; ?>

