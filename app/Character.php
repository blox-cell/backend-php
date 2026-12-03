<?php
/**
 * op deze pagina staat de klasse (class) definitie van de character
 * dezen klasse heeft 3 eigenschappen (properties)namelijk:
 * -naam
 * -levens
 * -munten
 */

class character {
    public string $naam;
    public int $levens;
    public int $munten;
    
    #een functie in een klasse heeft een aparte naam, namelijk
    #een methode of in het engels een methode
    public function gegevenscharacter()
    {
        return "<p>De character $this->naam heeft 
        $this->levens levens en 
        $this->munten munten</p>";
    }
}