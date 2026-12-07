<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

//require_once __DIR__ . '/../mainPage/php/operations.php';
//require_once __DIR__ . '/../loginPage/php/db_operations.php';
require_once __DIR__ . '/../adminPage/php/adminOperations.php';


final class CheckIfLoggedIn2Test extends TestCase
{
   
    
    public function testComposeMail()
    {
      
        $result=checkIfLoggedIn();
        $this->assertEquals(
        ' not logged in.',
        $result
        );
    }

    
}