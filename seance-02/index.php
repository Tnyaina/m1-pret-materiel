<?php
$titrePage = 'Accueil';
$pageActive = 'accueil';
require __DIR__ . '/inc/header.php';
?>
<main class="container my-4">
    <h1>Prêt de matériel</h1>
    <p>Consultez les équipements ou enregistrez un nouveau prêt.</p>
    <a class="btn btn-primary" href="liste.php">Voir les équipements</a>
    <a class="btn btn-outline-primary" href="formulaire.php">Nouveau prêt</a>
</main>
<?php require __DIR__ . '/inc/footer.php'; ?>
