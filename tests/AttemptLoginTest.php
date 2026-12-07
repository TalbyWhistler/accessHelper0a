<?php

use PHPUnit\Framework\TestCase;

//require_once __DIR__ . '/../php/loginFunction.php'; // adjust path

require_once __DIR__ . '/../loginPage/php/db_operations.php';


final class AttemptLoginTest extends TestCase
{
    // should return password 
    public function testAcceptsCorrectPassword(): void
    {
        $this->assertSame(
        'Login successful',
        attemptLogin('steve@smersh.org', 'smersh')
        );
    }
    
    
    public function testRejectsIncorrectPassword(): void
    {
        
        $this->assertSame(
        'Bad or incomplete login credentials',
        attemptLogin('wrongGuy@spectre.org', 'wrongTestPassword')
        );
    }
}