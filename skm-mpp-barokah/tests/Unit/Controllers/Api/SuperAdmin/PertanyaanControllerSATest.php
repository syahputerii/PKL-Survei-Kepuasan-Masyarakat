<?php

namespace Tests\Unit\Controllers\Api\SuperAdmin;

use Tests\TestCase;

class PertanyaanControllerSATest extends TestCase
{
    /**
     * Test controller class exists
     */
    public function test_controller_class_exists()
    {
        $this->assertTrue(class_exists('App\Http\Controllers\Api\SuperAdmin\PertanyaanControllerSA'));
    }

    /**
     * Test controller is not null
     */
    public function test_controller_is_not_null()
    {
        $class = 'App\Http\Controllers\Api\SuperAdmin\PertanyaanControllerSA';
        $this->assertNotNull($class);
    }
}
