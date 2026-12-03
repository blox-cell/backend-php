<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <title>Document</title>
</head>
<body>
   <h2>data typen in php</h2>
<?php
// string veriable
$sport = "voetbal";
echo "<P>mijn sport is $sport</php>";
// integer veriable
$leeftijd = 17;
echo "<p>mijn leeftijd is $leeftijd</p> ";
// float
$prijs = 300;
echo "ik heb $prijs gewonnen van een lotterij";
// boolean veriable an treu of false zijn of 1 / 0
$ikbenmiljonair = false ;
echo "ben ik miljonair over 30 jaar? antwoord: $ikbenmiljonair";

// hieronder staat een samgesteld datatype
// indexed-array
$snoep = [ 'mars',
          'snickers',
          'milky way',
          'nuts',
          'lion',
          'twix',
          'kitkat',
          'galaxy'
];
echo "<p>=====================</p>";
echo "<p>Op de eerst plaats in mijn snoeplijst staat $snoep[0]</p>";
echo "<p>Op de laaste plaats in mijn snoeplijst staat $snoep[7]</p>";


//hier beginnen met je games-array
$games = ['valorant',
          'minecraft',
          'call of duty',
          'fortnite',
          'roblox'
];

echo "<h3>Mijn favoriete games</h3>";
echo"<p>============</p>";
echo "<p>$games[0]</p>";
echo "<p>$games[1]</p>";
echo "<p>$games[2]</p>";
echo "<p>$games[3]</p>";
echo "<p>$games[4]</p>";

// dit is een associatief array
$persoonsgegevens = [
   'voornaam' => 'ismail',
   'achternaam' => 'abdelmalki',
   'straatnaam' => 'hamidjacksonlaan',
   'huisnummer' => 67,
   'postcode' => '3454ND'

];

echo "<p>mijn naam is: {$persoonsgegevens['voornaam']} {$persoonsgegevens['achternaam']}</p>";
echo "<p>ik woon op: {$persoonsgegevens['straatnaam']} {$persoonsgegevens['huisnummer']}</p>";
echo "<p>mijn postcode is: {$persoonsgegevens['postcode']}</p>";

// dit is ook een ossociatief array 
$autoos = [
    'bugattiveyron' => 456,
    'koenigseggAgera' => 447,
    'FaitDiablo' => 334,
    'tung tung car' => 6767,
    'lightning mcqueen' => 1111



]; 

echo "<p>=======================</p>";
echo "<h3>top 5 snelste sportauto's ter wereld</h3>";
echo "<p>=======================</p>";
echo "<p>1. tung tung car => {$autoos['tung tung car']} km/u</p>";
echo "<p>2. lightning mcqueen => {$autoos['lightning mcqueen']} km/u</p>";
echo"<p>3. bugattiveyron => {$autoos['bugattiveyron']} km/u</p>";
echo "<p>4. koenigseggAgera => {$autoos['koenigseggAgera']} km/u</p>";
echo"<p>5. FaitDiablo => {$autoos['FaitDiablo']} km/u</p>";


$sneakers = [
    'tung tung sneaker' => 6767,
    'subway sufers boots' => 500,
    'spongebob schoenen' => 400,
    'daimonds boots' => '4 daimonds',
    'netherite boots' => '4 netherite',
    'speed coil' => '10 robux',
    'tribe shoes' => '10 sticks',
    'lightning mcqueen' => 326


];

echo "<p class='marginTop'>=======================</p>";
echo"<h3>top 8 schoenen</h3>";
echo "<p>=======================</p>";
echo "<p>1. tung tung sneaker =  {$sneakers['tung tung sneaker']} euro ";
echo "<p>2. subway sufers boots = {$sneakers['subway sufers boots']} euro ";
echo "<p>3. spongebob schoenen = {$sneakers['spongebob schoenen']} euro ";
echo "<p>4.daimonds boots = {$sneakers['daimonds boots']}";
echo "<p>5. netherite boots = {$sneakers['netherite boots']}";
echo "<p>6. speed coil = {$sneakers['speed coil']}";
echo "<p>7. tribe shoes = {$sneakers['tribe shoes']}";
echo "<p>8. lightning mcqueen = {$sneakers['lightning mcqueen']}";





?>


</body>
</html>