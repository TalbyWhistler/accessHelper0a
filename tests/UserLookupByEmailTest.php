<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

require_once __DIR__ . '/../mainPage/php/operations.php';


final class UserLookupByEmailTest extends TestCase
{
    
    public function testUserLookupByEmail()
    {
        $testName=
       // require_once __DIR__ . '/../loginPage/php/db_operations.php';
        $testEmail = "stephen.tatone@mohawkcollege.ca";
        $result = userLookupByEmail($testEmail);
        $this->assertContains(
        'Steve',
        array_column($result, 'firstName')
        );
    }
}