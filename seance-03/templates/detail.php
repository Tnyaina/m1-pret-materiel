<main class="container my-4">
    <a href="<?= e(url('/equipements')) ?>" class="btn btn-outline-secondary mb-3">Retour à la liste</a>

    <div class="card mb-4">
        <div class="card-body">
            <h1 class="h4"><?= e($equipement['reference']) ?> - <?= e($equipement['designation']) ?></h1>
            <span class="badge <?= e(classe_etat($equipement['etat'])) ?>"><?= e($equipement['etat']) ?></span>
            <?php if ($equipement['etat'] === 'Disponible'): ?>
                <a href="<?= e(url('/prets/nouveau', ['equipement' => (int) $equipement['id']])) ?>" class="btn btn-primary">Emprunter</a>
            <?php endif; ?>
        </div>
    </div>

    <h2 class="h4">Historique des prêts</h2>
    <?php if (!$prets): ?>
        <p>Aucun prêt enregistré.</p>
    <?php else: ?>
        <ul class="list-group">
            <?php foreach ($prets as $pret): ?>
                <li class="list-group-item">
                    <?= e($pret['emprunteur']) ?> - sortie : <?= e($pret['date_sortie']) ?>
                    - retour prévu : <?= e($pret['date_retour_prevue']) ?>
                    <?php if ($pret['date_retour_effective'] !== null): ?>
                        - retour effectif : <?= e($pret['date_retour_effective']) ?>
                    <?php else: ?>
                        <form action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>" method="post" class="d-inline">
                            <button type="submit" class="btn btn-sm btn-outline-success">Enregistrer le retour</button>
                        </form>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>
