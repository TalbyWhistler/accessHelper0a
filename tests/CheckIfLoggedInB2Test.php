<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

//require_once __DIR__ . '/../mainPage/php/operations.php';
require_once __DIR__ . '/../adminPage/php/adminOperations.php';


final class CheckIfLoggedInB2Test extends TestCase
{
   
    
    public function testComposeMail()
    {
      
        $result=checkIfLoggedInBoolean();
        $this->assertEquals(
        false,
        $result
        );
    }

    
}