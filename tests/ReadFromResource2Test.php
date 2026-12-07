<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

//require_once __DIR__ . '/../mainPage/php/operations.php';
//require_once __DIR__ . '/../loginPage/php/db_operations.php';
require_once __DIR__ . '/../ingestPage/php/operations.php';


final class ReadFromResource2Test extends TestCase
{
   
    
    public function setUp() : void
    {
        testReadFromResource2Setup();
        
    }
    
    public function testReadFromResource2()
    {
        $email='dan.test@test.org';
        $firstName='dan';
        $lastName='test';
        $title='student';
        $resource='The Water Park';
        $result=readFromResource2();
        //$result = composeMail($requester,$resource);
      //  $result=testReturnLoginCount($email);
         $this->assertContains(
        'tester',
        array_column($result, 'approverTitle')
        );
    }
    
    

    public function tearDown(): void 
    {
         mergeRecordTestTeardown();
    }



    
}