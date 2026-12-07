<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

require_once __DIR__ . '/../mainPage/php/operations.php';


final class RejectedRequestsTest extends TestCase
{
    public function setUp(): void 
    {
        setupRejectedTest();
    }
    
    public function testRejectedRequests()
    {
        $testName=
       // require_once __DIR__ . '/../loginPage/php/db_operations.php';
      //  $testEmail = "stephen.tatone@mohawkcollege.ca";
        $result = fetchRejectedRequests();
         $this->assertContains(
        'The Blue Room',
        array_column($result, 'resourceId')
        );
    }

    public function tearDown(): void 
    {
        tearDownRejectedTest();
    }
}