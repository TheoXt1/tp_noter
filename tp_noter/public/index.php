<?php
require_once __DIR__ . '/../src/Remise.php';

$resultat = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['montant']) && is_numeric($_POST['montant'])) {
    $montant = (float) $_POST['montant'];
    $objetRemise = new Remise();
    $resultat = $objetRemise->calcul($montant);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Calcul de remise</title>
</head>
<body>
    <h1>Calculer une remise de 10%</h1>
    <form method="POST" action="">
        <label for="montant">Montant (€) :</label>
        <input type="number" step="0.01" name="montant" id="montant" required>
        <button type="submit">Calculer</button>
    </form>

    <?php if ($resultat !== null): ?>
        <p>Montant de la remise (10%) : <strong><?= htmlspecialchars((string)$resultat) ?> €</strong></p>
    <?php endif; ?>
</body>
</html>
