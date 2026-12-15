<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Remise.php';

class RemiseTest extends TestCase
{
    public function testCalculRemiseDixPourCent(): void
    {
        $remise = new Remise();
        $this->assertEquals(10.0, $remise->calcul(100.0));
        $this->assertEquals(25.5, $remise->calcul(255.0));
        $this->assertEquals(0.0, $remise->calcul(0.0));
    }
}
