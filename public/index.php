<?php

require_once __DIR__ . '/../src/remise.php';

$remise = null;
$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $montant = $_POST['montant'] ?? '';

    if ($montant === '' || !is_numeric($montant) || (float)$montant < 0) {
        $erreur = "Veuillez saisir un montant valide.";
    } else {
        $calculateur = new Remise();
        $remise = $calculateur->calcul((float)$montant);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Calcul de remise</title>
</head>
<body>

    <h1>Calculateur de remise de 10 %</h1>

    <form method="POST">
        <label for="montant">Entrez un montant :</label>
        <input type="number" id="montant" name="montant" min="0" step="0.01" required>
        <button type="submit">Calculer</button>
    </form>

    <?php if ($erreur !== null): ?>
        <p><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($remise !== null): ?>
        <h2>Résultat</h2>
        <p>La remise de 10 % est de :
            <?= number_format($remise, 2, ',', ' ') ?> €
        </p>
    <?php endif; ?>

</body>
</html>