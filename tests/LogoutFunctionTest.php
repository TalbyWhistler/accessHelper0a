<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

//require_once __DIR__ . '/../mainPage/php/operations.php';
require_once __DIR__ . '/../loginPage/php/db_operations.php';


final class LogoutFunctionTest extends TestCase
{
   
    
    
    
    public function testLogoutFunction()
    {
        $email='dan.test@test.org';
        $result=logout();
        //$result = composeMail($requester,$resource);
      //  $result=testReturnLoginCount($email);
         $this->assertEquals(
        "No user logged in.",
        $result
        );
    }




    
}