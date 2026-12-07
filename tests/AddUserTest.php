<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

//require_once __DIR__ . '/../mainPage/php/operations.php';
require_once __DIR__ . '/../addUsers/php/operations.php';


final class AddUserTest extends TestCase
{
    public function setUp(): void 
    {
        //setupApprovedTest();
        //purgeApprovedSetup();
       // deleteUserTestSetup();
    }
    
    public function testAddUser()
    {
        $email='dan.test@test.org';
        $orgnumber=20;
        $title='regularUser';
        $team='tester';
        $password='test';
        $result=addUser($orgnumber,$email,$title,$team,$password);
       // require_once __DIR__ . '/../loginPage/php/db_operations.php';
      //  $testEmail = "stephen.tatone@mohawkcollege.ca";
        
        
         $this->assertEquals(
        'User added',
        $result
        );
    }

    public function tearDown(): void 
    {
        $testUser='dan.test@test.org';
        deleteUser($testUser);
    }

    
}