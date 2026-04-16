<?php

namespace Tests\Unit\Controllers\Auth;

use Tests\TestCase;

class AdminResetPasswordControllerTest extends TestCase
{
    /**
     * Test controller class exists
     */
    public function test_controller_class_exists()
    {
        $this->assertTrue(class_exists('App\Http\Controllers\Auth\AdminResetPasswordController'));
    }

    /**
     * Test controller has show method
     */
    public function test_controller_has_show_method()
    {
        $reflection = new \ReflectionClass('App\Http\Controllers\Auth\AdminResetPasswordController');
        $this->assertTrue($reflection->hasMethod('show'));
    }

    /**
     * Test controller has update method
     */
    public function test_controller_has_update_method()
    {
        $reflection = new \ReflectionClass('App\Http\Controllers\Auth\AdminResetPasswordController');
        $this->assertTrue($reflection->hasMethod('update'));
    }

    /**
     * Test show method is public
     */
    public function test_show_method_is_public()
    {
        $reflection = new \ReflectionClass('App\Http\Controllers\Auth\AdminResetPasswordController');
        $method = $reflection->getMethod('show');
        $this->assertTrue($method->isPublic());
    }

    /**
     * Test update method is public
     */
    public function test_update_method_is_public()
    {
        $reflection = new \ReflectionClass('App\Http\Controllers\Auth\AdminResetPasswordController');
        $method = $reflection->getMethod('update');
        $this->assertTrue($method->isPublic());
    }
}
