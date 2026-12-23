<main class="container my-4">
    <h1>Équipements</h1>
    <form action="<?= e(url('/equipements')) ?>" method="get" class="mb-3">
        <label for="q" class="form-label">Rechercher par désignation</label>
        <div class="input-group">
            <input type="search" class="form-control" id="q" name="q" value="<?= e($q) ?>">
            <button class="btn btn-outline-primary" type="submit">Rechercher</button>
        </div>
    </form>
    <table class="table">
        <thead>
            <tr><th>Référence</th><th>Désignation</th><th>État</th><th>Action</th></tr>
        </thead>
        <tbody>
            <?php if (!$equipements): ?>
                <tr><td colspan="4">Aucun équipement</td></tr>
            <?php else: ?>
                <?php foreach ($equipements as $eq): ?>
                    <tr>
                        <td><?= e($eq['reference']) ?></td>
                        <td><?= e($eq['designation']) ?></td>
                        <td><span class="badge <?= e(classe_etat($eq['etat'])) ?>"><?= e($eq['etat']) ?></span></td>
                        <td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/equipements/' . (int) $eq['id'])) ?>">Voir</a></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</main>
