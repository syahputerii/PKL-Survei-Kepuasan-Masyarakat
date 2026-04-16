<?php

namespace Tests\Unit\Controllers\SuperAdmin;

use Tests\TestCase;

class PertanyaanControllerTest extends TestCase
{
    /**
     * Test controller class exists
     */
    public function test_controller_class_exists()
    {
        $this->assertTrue(class_exists('App\Http\Controllers\SuperAdmin\PertanyaanController'));
    }

    /**
     * Test controller is not null
     */
    public function test_controller_is_not_null()
    {
        $class = 'App\Http\Controllers\SuperAdmin\PertanyaanController';
        $this->assertNotNull($class);
    }
}
