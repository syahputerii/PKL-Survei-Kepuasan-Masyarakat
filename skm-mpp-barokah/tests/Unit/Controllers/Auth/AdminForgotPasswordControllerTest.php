<?php

namespace Tests\Unit\Controllers\Auth;

use Tests\TestCase;

class AdminForgotPasswordControllerTest extends TestCase
{
    /**
     * Test controller class exists
     */
    public function test_controller_class_exists()
    {
        $this->assertTrue(class_exists('App\Http\Controllers\Auth\AdminForgotPasswordController'));
    }

    /**
     * Test controller has show method
     */
    public function test_controller_has_show_method()
    {
        $reflection = new \ReflectionClass('App\Http\Controllers\Auth\AdminForgotPasswordController');
        $this->assertTrue($reflection->hasMethod('show'));
    }

    /**
     * Test controller has send method
     */
    public function test_controller_has_send_method()
    {
        $reflection = new \ReflectionClass('App\Http\Controllers\Auth\AdminForgotPasswordController');
        $this->assertTrue($reflection->hasMethod('send'));
    }

    /**
     * Test show method is public
     */
    public function test_show_method_is_public()
    {
        $reflection = new \ReflectionClass('App\Http\Controllers\Auth\AdminForgotPasswordController');
        $method = $reflection->getMethod('show');
        $this->assertTrue($method->isPublic());
    }

    /**
     * Test send method is public
     */
    public function test_send_method_is_public()
    {
        $reflection = new \ReflectionClass('App\Http\Controllers\Auth\AdminForgotPasswordController');
        $method = $reflection->getMethod('send');
        $this->assertTrue($method->isPublic());
    }
}
