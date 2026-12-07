<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

//require_once __DIR__ . '/../mainPage/php/operations.php';
require_once __DIR__ . '/../loginPage/php/db_operations.php';


final class IncrementLoginCountTest extends TestCase
{
   
    
    public function setUp() : void
    {
        testIncrementLoginCountSetup();
    }
    
    public function testComposeMail()
    {
        $email='dan.test@test.org';
        $result=incrementLoginCount($email);
        //$result = composeMail($requester,$resource);
      //  $result=testReturnLoginCount($email);
         $this->assertEquals(
        false,
        $result
        );
    }



    public function tearDown(): void 
    {
        testIncrementLoginCountTearDown();
    }



    
}