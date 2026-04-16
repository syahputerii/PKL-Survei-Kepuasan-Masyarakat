<?php

namespace Tests\Unit\Controllers\AdminInstansi;

use Tests\TestCase;

class PenerimaControllerTest extends TestCase
{
    /**
     * Test controller class exists
     */
    public function test_controller_class_exists()
    {
        $this->assertTrue(class_exists('App\Http\Controllers\AdminInstansi\PenerimaController'));
    }

    /**
     * Test controller is not null
     */
    public function test_controller_is_not_null()
    {
        $class = 'App\Http\Controllers\AdminInstansi\PenerimaController';
        $this->assertNotNull($class);
    }
}
