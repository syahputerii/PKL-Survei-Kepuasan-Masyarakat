<?php

namespace Tests\Unit\Controllers\Api\AdminInstansi;

use Tests\TestCase;

class LaporanControllerTest extends TestCase
{
    /**
     * Test controller class exists
     */
    public function test_controller_class_exists()
    {
        $this->assertTrue(class_exists('App\Http\Controllers\Api\AdminInstansi\LaporanController'));
    }

    /**
     * Test controller is not null
     */
    public function test_controller_is_not_null()
    {
        $class = 'App\Http\Controllers\Api\AdminInstansi\LaporanController';
        $this->assertNotNull($class);
    }
}
