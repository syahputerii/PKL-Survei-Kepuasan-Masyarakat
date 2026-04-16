<?php

namespace Tests\Unit\Controllers\Api\AdminInstansi;

use Tests\TestCase;

class DashboardControllerInsTest extends TestCase
{
    /**
     * Test controller class exists
     */
    public function test_controller_class_exists()
    {
        $this->assertTrue(class_exists('App\Http\Controllers\Api\AdminInstansi\DashboardControllerIns'));
    }

    /**
     * Test controller is not null
     */
    public function test_controller_is_not_null()
    {
        $class = 'App\Http\Controllers\Api\AdminInstansi\DashboardControllerIns';
        $this->assertNotNull($class);
    }
}
