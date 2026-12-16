
<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/remise.php';

class RemiseTest extends TestCase
{
    public function testCalculPour200Euros(): void
    {
        $remise = new Remise();

        $resultat = $remise->calcul(200);

        $this->assertEquals(20, $resultat);
    }

    public function testCalculPour300Euros(): void
    {
        $remise = new Remise();

        $resultat = $remise->calcul(300);

        $this->assertEquals(30, $resultat);
    }
}
