<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

require_once __DIR__ . '/../mainPage/php/operations.php';


final class CreateRequestTest extends TestCase
{
   
    
    public function testCreateRequests()
    {
        $requester = 'stephen.tatone@mohawkcollege.ca';
        $resource='The Green Room';
        $testName=
       // require_once __DIR__ . '/../loginPage/php/db_operations.php';
      //  $testEmail = "stephen.tatone@mohawkcollege.ca";
        $result = createRequest($requester,$resource);
         $this->assertEquals(
       'Record updated',$result);
    }


    public function tearDown(): void 
    {
      tearDownCreateRequest();
    }

    
}