<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/EmailValidator.php';

class EmailValidatorTest extends TestCase
{
    public function testValidEmails()
    {
        $this->assertTrue(isValidEmail("patient@gmail.com"));
        $this->assertTrue(isValidEmail("patient@yahoo.com"));
    }

    public function testInvalidEmails()
    {
        $this->assertFalse(isValidEmail("patientgmail.com"));
        $this->assertFalse(isValidEmail("patient@"));
        $this->assertFalse(isValidEmail("@gmail.com"));
        $this->assertFalse(isValidEmail("patient@gmail"));
        $this->assertFalse(isValidEmail(""));
        $this->assertFalse(isValidEmail("patient @gmail.com"));
        $this->assertFalse(isValidEmail("patient@gmail..com"));
    }
}
