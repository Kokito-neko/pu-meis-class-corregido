<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../app/functions.php';

class FunctionsTest extends TestCase {

    public function testSuma() {
        $this->assertEquals(5, suma(2,3)); // FALLA
    }

    public function testEsPar() {
        $this->assertTrue(esPar(4)); // FALLA
    }

}
