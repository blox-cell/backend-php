<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
    
    <title>php Basics</title>
</head>
<body>
    <h2>Controlestructuren</h2>
        <?php
        $getal = 12;
        
        if($getal < 12) {
            echo "<p>Het getal $getal is kleiner dan 12</p>";
        }elseif($getal > 12){
            echo "<p>Het getal $getal is groter dan 12</p>";
        } else{
            echo "<p> het getal is gelijk dan 12</p>";
        }


        $dagdeel = "middag"; // middag , avond , nacht

        // ik wens je een goede morgen , middag , avond , nacht
        if ($dagdeel == 'ochtend'){
            echo "<p>Ik wens je een hele goeden morgen</p>";

        }elseif ($dagdeel == 'middag'){
            echo "<p> ik wens je een hele goeden middag</p>";
        }elseif ($dagdeel == 'avond'){
            echo "<p>ik wens je een hele goeden avond</p>";
        }elseif ($dagdeel == 'nacht'){
            echo "<p> ik wens je een hele goeden nachtrust</p>";
        }else{
            echo "<p> u heeft een verkeert dag deel opgegeven probeer het opnieuw.</p>";
        }




        $userrole = 'admin';

        switch($userrole){
            case 'admin':
                echo "welkom terug op de admin homepage</p>";
                break;
                case 'klant':
                    echo"<p>welkom terug op de klant homepage...</p>";
                    break;
                    case 'modarator':
                        echo"<p> welkom als modarotor</p>";
                        break;
                        case 'hacker':
                            echo"<p> welkom als hacker</p>";
                            break;
                            case 'superuser':
                            echo"<p>  welkom op de superuser homepage</p>";
                 default:
                echo"<p>dezen gebruikersrol is niet bekent in het systeem!</p>";
                break;
        }


        $diplomachecker = 'vmbo TL'; // vwo , havo , vmbo kader,


        $diplomachecker = 'vwo';

        switch($diplomachecker){
            case 'vmbo tl':
            echo"<p> je hebt vmbo tl diploma gehaald</p>";
            break;
            case 'vwo' :
             echo"<p> je hebt je vwo diploma gehaald</p>";
             break;
             case 'havo':
             echo"<p> je hebt je havo diploma gehaald</p>";
             break;
             case 'vmbo kader':
             echo"<p> je hebt je vmbo kader diploma gehaald</p>";
            default:
             echo"<p> dezen gebruikersrol is niet bekent in het systeem!</p>";
             break;


             $dag = 'maandag' ;//maandag, dinsdag, woensdag, donderdag, vrijdag, zaterdag, zondag
 

$boodschap = match($dag){
    'maandag' => '<p>de week is begonnen, het is maandag</P>',
    'dinsdag' => '<p>het is disndag</p>',
    'woensdag' => '<p>het is woendsfag</p>',
    'donderdag' => '<p>het is donderdag</p>',
    'vrijdag' => '<p> het is vrijdag</p>',
    'zaterdag' => '<p>het is zaterdag</p>',
    'zondag' => '<p>de week is afgelopen, het is zondag</p>',
    default => '<p>onbekende dag controleer je invoer</p>;',

 
};

echo $boodschap;

$cijfer = 6;

$rapportcijfer = match($cijfer){
    1 => 'onvoldoende',
    2 => 'onvoldoende',
    3 => 'onvoldoende',
    3 => 'onvoldoende',
    5 => 'onvoldoende',
    6 => 'voldoende',
    7 => 'voldoende',
    8 => 'goed',
    9 => 'goed',
    10 => 'uitstekend',
  
    default => '<p>ongeldig cijfer</p>'

}

//onvoldoende, voldoende, goed, uitstekend , ontgedldig cijfer


echo $rapportcijfer;

            




        






            
        

        
        
     ?>

</body>
</html> 