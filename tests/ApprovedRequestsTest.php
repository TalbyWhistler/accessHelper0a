<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

require_once __DIR__ . '/../mainPage/php/operations.php';


final class ApprovedRequestsTest extends TestCase
{
   
    public function setUp(): void 
    {
        setupApprovedTest();
    }
    public function testApprovedRequests()
    {
        $testName=
       // require_once __DIR__ . '/../loginPage/php/db_operations.php';
      //  $testEmail = "stephen.tatone@mohawkcollege.ca";
        $result = fetchApprovedRequests();
         $this->assertContains(
        'The Blue Room',
        array_column($result, 'resourceId')
        );
    }
    public function tearDown(): void 
    {
        tearDownApprovedTest();
    }

    
}