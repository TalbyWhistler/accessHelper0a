<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

require_once __DIR__ . '/../mainPage/php/operations.php';


final class FetchResourceListTest extends TestCase
{
    public function setUp(): void 
    {
        setupFetchResourceInfoTest();
    }
    
    public function testFetchResourceList()
    {
       // require_once __DIR__ . '/../loginPage/php/db_operations.php';

        $result = fetchResourceList();
        $this->assertContains(
        'Test File',
        array_column($result, 'resourceName')
        );
    }

    public function tearDown(): void 
    {
        teardownFetchResourceInfoTest();
    }
}