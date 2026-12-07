<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

//require_once __DIR__ . '/../mainPage/php/operations.php';
require_once __DIR__ . '/../addUsers/php/operations.php';


final class DeleteUserTest extends TestCase
{
    public function setUp(): void 
    {
        //setupApprovedTest();
        //purgeApprovedSetup();
        deleteUserTestSetup();
    }
    
    public function testDeleteUser()
    {
        $testName='dan.test@test.org';
       // require_once __DIR__ . '/../loginPage/php/db_operations.php';
      //  $testEmail = "stephen.tatone@mohawkcollege.ca";
        $result=deleteUser($testName);
        
         $this->assertEquals(
        'User deleted.',
        $result
        );
    }

    
}