<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

require_once __DIR__ . '/../mainPage/php/operations.php';


final class PurgeNeedInfoTest extends TestCase
{
    public function setUp(): void 
    {
        setupNeedInfoTest();
       // purgeRejectedSetup();
    }
    
    public function testPurgeNeedInfo()
    {
        $testName=
       // require_once __DIR__ . '/../loginPage/php/db_operations.php';
      //  $testEmail = "stephen.tatone@mohawkcollege.ca";
        purgeNeedInfo();
        $result = fetchRejectedRequests();
         $this->assertNotContains(
        'dave.test@test.org',
        array_column($result, 'requesterId')
        );
    }

    
}