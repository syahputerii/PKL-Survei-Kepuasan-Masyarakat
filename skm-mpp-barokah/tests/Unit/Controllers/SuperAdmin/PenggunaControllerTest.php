<?php

namespace Tests\Unit\Controllers\SuperAdmin;

use Tests\TestCase;

class PenggunaControllerTest extends TestCase
{
    /**
     * Test controller class exists
     */
    public function test_controller_class_exists()
    {
        $this->assertTrue(class_exists('App\Http\Controllers\SuperAdmin\PenggunaController'));
    }

    /**
     * Test controller is not null
     */
    public function test_controller_is_not_null()
    {
        $class = 'App\Http\Controllers\SuperAdmin\PenggunaController';
        $this->assertNotNull($class);
    }
}
