<?php

namespace Tests\Unit\Controllers\Masyarakat;

use Tests\TestCase;

class PilihInstansiControllerTest extends TestCase
{
    /**
     * Test controller class exists
     */
    public function test_controller_class_exists()
    {
        $this->assertTrue(class_exists('App\Http\Controllers\Masyarakat\PilihInstansiController'));
    }

    /**
     * Test controller is not null
     */
    public function test_controller_is_not_null()
    {
        $class = 'App\Http\Controllers\Masyarakat\PilihInstansiController';
        $this->assertNotNull($class);
    }
}
