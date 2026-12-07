<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

require_once __DIR__ . '/../mainPage/php/operations.php';


final class SentRequestsTest extends TestCase
{
    public function setUp() : void 
    {
        setupSentRequestsTest();
    }
    public function testFetchSentRequests()
    {
        $testName=
       // require_once __DIR__ . '/../loginPage/php/db_operations.php';
      //  $testEmail = "stephen.tatone@mohawkcollege.ca";
        $result = fetchSentRequests();
         $this->assertContains(
        'The Blue Room',
        array_column($result, 'resource')
        );
    }

    public function tearDown() : void 
    {
        teardownSentRequestsTest();
    }
}