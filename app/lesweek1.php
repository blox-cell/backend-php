<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="../css/style.css">
    <title>PHP Basics A</title>
</head>
<body>
    <h1>Tekst op het scherm en commentaar</h1>

    <?php
        # Met echo zet je tekst op het scherm

        /* Met een variabele kun je tijdelijk
        informatie in je werkgeheugen stoppen */
        $voornaam = "Ismail";
        $achternaam = "Abdelmalki";

        /**
         * en deze later weer weergeven op het scherm.
         */
        echo "Mijn naam is " . $voornaam . " en achternaam is " . $achternaam;
    ?>

</body>
</html>
