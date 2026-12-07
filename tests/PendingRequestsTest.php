<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

require_once __DIR__ . '/../mainPage/php/operations.php';


final class PendingRequestsTest extends TestCase
{
    public function setUp(): void 
    {
        setupPendingTest();
    }
    
    public function testPendingRequests()
    {
        $testName=
       // require_once __DIR__ . '/../loginPage/php/db_operations.php';
      //  $testEmail = "stephen.tatone@mohawkcollege.ca";
        $result = fetchPendingRequests();
         $this->assertContains(
        'dan.test@test.org',
        array_column($result, 'requester')
        );
    }

    public function tearDown(): void 
    {
        tearDownPendingTest();
    }
}