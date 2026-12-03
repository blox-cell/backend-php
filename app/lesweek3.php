<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../img/favicon.ico" type="image/x-icon">
    <title>loops</title>
</head>
<body>
    <h2>Loops in PHP</h2>

    <?php
        for ($i = 1; $i < 11; $i++) {
            echo "<p> $i x 7 = " . $i * 7 . "</p>";
        }

        echo "<hr>";
        # deze for-loop
        for ($i = 1; $i <= 5; $i++) {
            echo str_repeat("*",$i); 
        }
        echo "<hr>";
        echo "<h3<u><foreach-loop</u></h3>";
        
        $dieren = ['paard',
                    'kat',
                   'cavia',
                   'hond',
                   'geit',
                   'hamster',
                   'wandelende tak',
                   'konijn',
                   'goudvis',
                   'gerbil',];
        echo "<h4>Top 10 populairste huisdieren</4>";  
        echo "<ol>"; 
       foreach($dieren as $dier) {
       echo "<li>$dier</li>";
       }
       echo "</ol>";
       echo "<hr>";



       echo "<h3<u><foreach-loop</u></h3>";
        
        $choco = [
                   'milka',
                   'mars',
                   'twix',
                   'bounty',
                   'milka',
                   'milkyway',
                   'galaxy',
                   'snicker'];
        echo "<h4>Top 8 populairste chocolade</4>";  
        echo "<ol>"; 
       foreach($choco as $chocolade) {
       echo "<li>$chocolade</li>";
       }
       echo "</ol>";
       echo "<hr>";

       $leeftijden = [
                  'siebe' => 32,
                  'nicole' => 23,
                  'bert' => 14
       ];

       foreach ($leeftijden as $naam => $leeftijd) {
        echo "<p>Mijn naam is arjan en ik ben $leeftijd jaar oud</p>";
       }
       echo "<hr>";


       $voetbalclubs = [
        'Ajax' => 'Amsterdam',
        'Feyenoord' => 'Rotterdam',
        'Sparta' => 'Rotterdam',
        'Fc Utrecht' => 'Utrecht',
        'nec' => 'Nijmegen',
        'nac' => 'Breda',
        'cambuur' => 'leewaarde',
       ];

    echo "<h3>uit welke stad komt welke club?</h3>";
    
    foreach($voetbalclubs as $club => $stad) {
        echo"<p>De voetbalclub $club komt uit de stad $stad.</p>";
    }

echo "<h2><>while-loop</u></h2>";



 $dieren = ['paard',
                    'kat',
                   'cavia',
                   'hond',
                   'geit',
                   'hamster',
                   'wandelende tak',
                   'konijn',
                   'goudvis',
                   'gerbil',];


#-hr staat voor horizontal rule en maakt een horizontale lijn op de scherm
$getal = 0;
while($getal < 10) {
    echo"<p>$dieren[$getal]</p>"; 
    $getal++;

}

echo"<hr>";
echo"<h3>de do-while loop word minimaal 1 keer uitgevoerd</h3>";

$j = 9;
do {
    echo "<p>ik word altijd een keer afgebeeld op het scherm</p>";
    $j++; }
    while($j <= 1);



    $snacks = [
        'friet',
        'bamieschijf',
        'frikandel',
        'loempia',
        'hamburger',
        'kroket',
        'nasiball'
        
    ];

    echo"<hr>";
    echo "<h3>Mijn favoiriete snacks</h3>";
    $teller = 0;
    do{
        echo "<p>" . $teller +1  . ". $snacks[$teller]</p>";
        if ($teller == 2) {
            //break;
            }
            $teller++;
        }while($teller < count($snacks));

        
    ?>

</body>
</html>