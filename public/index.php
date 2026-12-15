<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Calcul de remise</title>
</head>
<body>

    <h1>Calculer une remise de 10 %</h1>

    <form method="POST" action="">
        <label for="montant">Entrez un montant :</label>

        <input
            type="number"
            id="montant"
            name="montant"
            step="0.01"
            min="0"
            required
        >

        <button type="submit">Calculer</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $montant = filter_input(INPUT_POST, "montant", FILTER_VALIDATE_FLOAT);

        if ($montant !== false && $montant !== null && $montant >= 0) {

            $remise = $montant * 0.10;

            echo "<h2>Résultat</h2>";
            echo "Montant saisi : " . htmlspecialchars((string)$montant) . " €<br>";
            echo "Remise de 10 % : " . number_format($remise, 2) . " €";

        } else {
            echo "<p>Veuillez saisir un montant valide.</p>";
        }
    }
    ?>

</body>
</html>