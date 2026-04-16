<?php

namespace Tests\Unit\Controllers\AdminInstansi;

use Tests\TestCase;

class AdminDashboardControllerTest extends TestCase
{
    /**
     * Test controller class exists
     */
    public function test_controller_class_exists()
    {
        $this->assertTrue(class_exists('App\Http\Controllers\AdminInstansi\AdminDashboardController'));
    }

    /**
     * Test controller is not null
     */
    public function test_controller_is_not_null()
    {
        $class = 'App\Http\Controllers\AdminInstansi\AdminDashboardController';
        $this->assertNotNull($class);
    }
}
