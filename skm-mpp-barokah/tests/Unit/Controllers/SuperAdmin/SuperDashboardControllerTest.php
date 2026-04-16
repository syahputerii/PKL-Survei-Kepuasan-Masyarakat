<?php

namespace Tests\Unit\Controllers\SuperAdmin;

use Tests\TestCase;

class SuperDashboardControllerTest extends TestCase
{
    /**
     * Test controller class exists
     */
    public function test_controller_class_exists()
    {
        $this->assertTrue(class_exists('App\Http\Controllers\SuperAdmin\SuperDashboardController'));
    }

    /**
     * Test controller has index method
     */
    public function test_controller_has_index_method()
    {
        $reflection = new \ReflectionClass('App\Http\Controllers\SuperAdmin\SuperDashboardController');
        $this->assertTrue($reflection->hasMethod('index'));
    }

    /**
     * Test controller has safeCount method
     */
    public function test_controller_has_safe_count_method()
    {
        $reflection = new \ReflectionClass('App\Http\Controllers\SuperAdmin\SuperDashboardController');
        $this->assertTrue($reflection->hasMethod('safeCount'));
    }

    /**
     * Test index method is public
     */
    public function test_index_method_is_public()
    {
        $reflection = new \ReflectionClass('App\Http\Controllers\SuperAdmin\SuperDashboardController');
        $method = $reflection->getMethod('index');
        $this->assertTrue($method->isPublic());
    }
}
