<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

//require_once __DIR__ . '/../mainPage/php/operations.php';
require_once __DIR__ . '/../addUsers/php/operations.php';


final class FetchUserListTest extends TestCase
{
    public function setUp(): void 
    {
       deleteUserTestSetup();
        
        //setupApprovedTest();
        //purgeApprovedSetup();
       // deleteUserTestSetup();
    }
    
    public function testFetchUserList()
    {
        
         require_once __DIR__ . '/../loginPage/php/db_operations.php';
      //  $testEmail = "stephen.tatone@mohawkcollege.ca";
         $testOrgNumber=99;
         $result=fetchUserList($testOrgNumber);
        
         $this->assertContains(
        'dan.test@test.org',
        array_column($result,'email')
        );
    }
    
    public function tearDown(): void 
    {
        $testUser='dan.test@test.org';
        deleteUser($testUser);
    }

    
}