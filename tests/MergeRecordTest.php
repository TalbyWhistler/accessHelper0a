<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

//require_once __DIR__ . '/../mainPage/php/operations.php';
//require_once __DIR__ . '/../loginPage/php/db_operations.php';
require_once __DIR__ . '/../ingestPage/php/operations.php';


final class MergeRecordTest extends TestCase
{
   
    
    public function setUp() : void
    {
        
    }
    
    public function testMergeRecord()
    {
        $email='dan.test@test.org';
        $firstName='dan';
        $lastName='test';
        $title='student';
        $resource='The Water Park';
        $result=mergeRecord($firstName,$lastName,$title,$resource,$email);
        //$result = composeMail($requester,$resource);
      //  $result=testReturnLoginCount($email);
         $this->assertEquals(
        'Record updated',
        $result
        );
    }



    public function tearDown(): void 
    {
         mergeRecordTestTeardown();
    }



    
}