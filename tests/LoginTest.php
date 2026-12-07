<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

require_once __DIR__ . '/../loginPage/php/db_operations.php';


final class LoginTest extends TestCase
{

public function setUp(): void 
{
    testLoginFunctionSetup();
}
    // should return password 
    public function testAcceptsCorrectPassword(): void
    {
        $this->assertSame(
        'test',
        loginFunction('dan.test@test.org', 'test')
        );
    }
    
    
    public function testRejectsIncorrectPassword(): void
    {
        // should return nothing
        $this->assertSame(
        '',
        loginFunction('wrongGuy@spectre.org', 'wrongTestPassword')
        );
    }


    public function tearDown(): void 
    {
        testLoginFunctionTeardown();
    }
}