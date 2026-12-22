<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>
<?php
$titrePage = 'Équipements';
$pageActive = 'equipements';
require __DIR__ . '/inc/header.php';
?>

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
                    <?php if (count($equipements) === 0): ?>
                        <tr>
                            <td colspan="4">Aucun équipement</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($equipements as $eq): ?>
                            <tr>
                                <td><?= e($eq['reference']) ?></td>
                                <td><?= e($eq['designation']) ?></td>
                                <td>
                                    <?php if ($eq['etat'] === 'Disponible'): ?>
                                        <span class="badge text-bg-success"><?= e($eq['etat']) ?></span>
                                    <?php elseif ($eq['etat'] === 'Prêté'): ?>
                                        <span class="badge text-bg-warning"><?= e($eq['etat']) ?></span>
                                    <?php else: ?>
                                        <span class="badge text-bg-danger"><?= e($eq['etat']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a class="btn btn-sm btn-outline-primary"
                                        href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </main>

        <?php require __DIR__ . '/inc/footer.php'; ?>

