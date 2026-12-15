<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Calcul de remise</title>
</head>
<body>

    <h1>Calculer une remise de 10 %</h1>

    <form method="POST">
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

    require_once __DIR__ . '/../src/Remise.php';

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $montant = filter_input(
            INPUT_POST,
            "montant",
            FILTER_VALIDATE_FLOAT
        );

        if ($montant !== false && $montant !== null && $montant >= 0) {

            $remise = new Remise();

            $resultat = $remise->calculer($montant);

            echo "<h2>Résultat</h2>";

            echo "Montant saisi : " . htmlspecialchars((string)$montant) . " €<br>";

            echo "Remise de 10 % : " .
                number_format($resultat, 2) . " €";

        } else {
            echo "<p>Montant invalide.</p>";
        }
    }

    ?>

</body>
</html>