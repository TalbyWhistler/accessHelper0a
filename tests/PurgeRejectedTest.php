<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

require_once __DIR__ . '/../mainPage/php/operations.php';


final class PurgeRejectedTest extends TestCase
{
    public function setUp(): void 
    {
        setupRejectedTest();
       // purgeRejectedSetup();
    }
    
    public function testPurgeRejected()
    {
        $testName=
       // require_once __DIR__ . '/../loginPage/php/db_operations.php';
      //  $testEmail = "stephen.tatone@mohawkcollege.ca";
        purgeRejected();
        $result = fetchRejectedRequests();
         $this->assertNotContains(
        'dave.test@test.org',
        array_column($result, 'requesterId')
        );
    }

    
}