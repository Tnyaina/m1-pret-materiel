<?php
require_once __DIR__ . '/db.php';

function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $q = trim($_GET['q'] ?? '');
    $requete = connecter()->prepare(
        'SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference'
    );
    $requete->execute(['%' . $q . '%']);

    vue('liste', [
        'equipements' => $requete->fetchAll(),
        'q' => $q,
    ], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();
    $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $requete->execute([$id]);
    $equipement = $requete->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
        return;
    }

    $requete = $pdo->prepare(
        'SELECT id, emprunteur, date_sortie, date_retour_prevue, date_retour_effective
         FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC'
    );
    $requete->execute([$id]);

    vue('detail', [
        'equipement' => $equipement,
        'prets' => $requete->fetchAll(),
    ], 'Détail équipement');
}

function action_formulaire(): void
{
    $equipementsDisponibles = connecter()->query(
        "SELECT id, reference, designation FROM equipements
         WHERE etat = 'Disponible' ORDER BY reference"
    )->fetchAll();

    vue('formulaire', [
        'erreurs' => [],
        'emprunteur' => '',
        'email' => '',
        'equipementSelectionne' => (int) ($_GET['equipement'] ?? 0),
        'dateSortie' => '',
        'dateRetour' => '',
        'remarques' => '',
        'equipementsDisponibles' => $equipementsDisponibles,
    ], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $pdo = connecter();
    $erreurs = [];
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
                    'INSERT INTO prets
                     (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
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
                rediriger('/equipements/' . (int) $equipementSelectionne);
            }
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = 'L’enregistrement a échoué. Réessayez.';
        }
    }

    $equipementsDisponibles = $pdo->query(
        "SELECT id, reference, designation FROM equipements
         WHERE etat = 'Disponible' ORDER BY reference"
    )->fetchAll();

    vue('formulaire', [
        'erreurs' => $erreurs,
        'emprunteur' => $emprunteur,
        'email' => $email,
        'equipementSelectionne' => $equipementSelectionne,
        'dateSortie' => $dateSortie,
        'dateRetour' => $dateRetour,
        'remarques' => $remarques,
        'equipementsDisponibles' => $equipementsDisponibles,
    ], 'Nouveau prêt');
}

function action_retour(int $id): void
{
    $pdo = connecter();
    $requete = $pdo->prepare(
        'SELECT equipement_id FROM prets WHERE id = ? AND date_retour_effective IS NULL'
    );
    $requete->execute([$id]);
    $pret = $requete->fetch();

    if (!$pret) {
        erreur(404, 'Prêt introuvable ou déjà rendu.');
        return;
    }

    $pdo->beginTransaction();
    $requete = $pdo->prepare(
        'UPDATE prets SET date_retour_effective = ? WHERE id = ? AND date_retour_effective IS NULL'
    );
    $requete->execute([date('Y-m-d'), $id]);

    if ($requete->rowCount() === 1) {
        $miseAJour = $pdo->prepare(
            "UPDATE equipements SET etat = 'Disponible' WHERE id = ?"
        );
        $miseAJour->execute([$pret['equipement_id']]);
    }
    $pdo->commit();

    rediriger('/equipements/' . (int) $pret['equipement_id']);
}
