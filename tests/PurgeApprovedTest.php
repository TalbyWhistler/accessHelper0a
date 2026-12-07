<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

require_once __DIR__ . '/../mainPage/php/operations.php';


final class PurgeApprovedTest extends TestCase
{
    public function setUp(): void 
    {
        setupApprovedTest();
        purgeApprovedSetup();
    }
    
    public function testPurgeApproved()
    {
        $testName=
       // require_once __DIR__ . '/../loginPage/php/db_operations.php';
      //  $testEmail = "stephen.tatone@mohawkcollege.ca";
      purgeApproved();
        $result = fetchApprovedRequests();
         $this->assertNotContains(
        'dave.test@test.org',
        array_column($result, 'requesterId')
        );
    }

    
}