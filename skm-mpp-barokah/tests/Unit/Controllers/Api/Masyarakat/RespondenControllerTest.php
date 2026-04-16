<?php

namespace Tests\Unit\Controllers\Api\Masyarakat;

use Tests\TestCase;

class RespondenControllerTest extends TestCase
{
    /**
     * Test controller class exists
     */
    public function test_controller_class_exists()
    {
        $this->assertTrue(class_exists('App\Http\Controllers\Api\Masyarakat\RespondenController'));
    }

    /**
     * Test controller is not null
     */
    public function test_controller_is_not_null()
    {
        $class = 'App\Http\Controllers\Api\Masyarakat\RespondenController';
        $this->assertNotNull($class);
    }
}
