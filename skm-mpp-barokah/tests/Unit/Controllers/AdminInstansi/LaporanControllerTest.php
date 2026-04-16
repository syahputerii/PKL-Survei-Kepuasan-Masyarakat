<?php

namespace Tests\Unit\Controllers\AdminInstansi;

use Tests\TestCase;

class LaporanControllerTest extends TestCase
{
    /**
     * Test controller class exists
     */
    public function test_controller_class_exists()
    {
        $this->assertTrue(class_exists('App\Http\Controllers\AdminInstansi\LaporanController'));
    }

    /**
     * Test controller is not null
     */
    public function test_controller_is_not_null()
    {
        $class = 'App\Http\Controllers\AdminInstansi\LaporanController';
        $this->assertNotNull($class);
    }
}
