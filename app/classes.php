<?php
#sluit de klassedefinitie in met require_once
require_once'classes/character.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="../css/style.css">
    <title>klasssen en objecten</title>
</head>
<body>
    <h3><u>klassen en objecten</u></h3>

    <?php

    $character = [
        'naam' => 'mario',
        'levens' => 3,
        'munten'=> 10
    ];

    echo "<p>De character {$character['naam']}
    heeft {$character['levens']} levens en 
    {$character['munten']} munten</p>";

     $character1 = [
        'naam' => 'peach',
        'levens' => 8,
        'munten'=> 5
    ];

    echo "<p>De character {$character1['naam']}
    heeft {$character['levens']} levens en 
    {$character['munten']} munten</p>";


class character {
    public string $naam;
    public int $levens;
    public int $munten;

}

#dit is een object van de klasse character
$mario = new character();
# met een pijltje na de naam van het object kun je een waarde geven
#aan de klassenvariabelen (properties/eigenschappen)
$mario->naam = 'Super Mario';
$mario-> levens = 45;
$mario-> munten = 10;

echo "<p>De character $mario->naam heeft
$mario->levens levens en 
$mario->munten munten</p>";

$mario->gegevenscharacter ();



#dit is een object van de klasse character
$zelda = new character();
# met een pijltje na de naam van het object kun je een waarde geven
#aan de klassenvariabelen (properties/eigenschappen)
$zelda->naam = 'Super zelda';
$zelda-> levens = 67;
$zelda-> munten = 20;

echo "<p>De character $zelda->naam heeft
$zelda->levens levens en 
$zelda->munten munten</p>";

$luigi = new character();

$luigi->naam = "luigi";
$luigi->levens = 5;
$luigi->munten = 8;

echo "<p>De character $luigi->naam heeft
$luigi->levens levens en 
$luigi->munten munten</p>";



    ?>
    
</body>
</html>