<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

require_once __DIR__ . '/../mainPage/php/operations.php';


final class FetchResourceInfoTest extends TestCase
{
    public function setUp(): void 
    {
        setupFetchResourceInfoTest();
    }
    public function testFetchResourceInfo()
    {
       // require_once __DIR__ . '/../loginPage/php/db_operations.php';
        $testResource = "The Blue Room";
        $result = fetchResourceInfo($testResource);
        $this->assertContains(
        'The Blue Room',
        array_column($result, 'resourceName')
        );
    }
    public function tearDown(): void 
    {
        teardownFetchResourceInfoTest();
    }
}