<?php

namespace Tests\Unit\Controllers\Masyarakat;

use Tests\TestCase;

class MasyarakatDashboardControllerTest extends TestCase
{
    /**
     * Test controller class exists
     */
    public function test_controller_class_exists()
    {
        $this->assertTrue(class_exists('App\Http\Controllers\Masyarakat\MasyarakatDashboardController'));
    }

    /**
     * Test controller has index method
     */
    public function test_controller_has_index_method()
    {
        $reflection = new \ReflectionClass('App\Http\Controllers\Masyarakat\MasyarakatDashboardController');
        $this->assertTrue($reflection->hasMethod('index'));
    }

    /**
     * Test index method is public
     */
    public function test_index_method_is_public()
    {
        $reflection = new \ReflectionClass('App\Http\Controllers\Masyarakat\MasyarakatDashboardController');
        $method = $reflection->getMethod('index');
        $this->assertTrue($method->isPublic());
    }
}
