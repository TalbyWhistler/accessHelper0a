<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

require_once __DIR__ . '/../mainPage/php/operations.php';


final class ComposeMailTest extends TestCase
{
   
    /*   
    public function setUp() : void
    {
        $requester = 'stephen.tatone@mohawkcollege.ca';
        $resource='The Green Room';
        $testName=
       // require_once __DIR__ . '/../loginPage/php/db_operations.php';
      //  $testEmail = "stephen.tatone@mohawkcollege.ca";
        $result = createRequest($requester,$resource);
         $this->assertEquals(
       'Record updated',$result);
    }
    */
    public function testComposeMail()
    {
        $requester='loureed@hotmail.com';
        $resource='The Green Room';
       // require_once __DIR__ . '/../loginPage/php/db_operations.php';
      //  $testEmail = "stephen.tatone@mohawkcollege.ca";
        $result = composeMail($requester,$resource);
         $this->assertEquals(
        "Hello James Bond,\nI'm writing to ask if it is permissable to give Lou Reed(who is a Guitarist on the Velvet Underground team) access to the The Green Room resource.\nPlease click on the appropriate link below to indicate your wishes.  Thank you!",
        $result
        );
    }



    
}