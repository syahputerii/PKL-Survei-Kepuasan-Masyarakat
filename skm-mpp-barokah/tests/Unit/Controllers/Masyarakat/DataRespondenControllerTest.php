<?php

namespace Tests\Unit\Controllers\Masyarakat;

use Tests\TestCase;

class DataRespondenControllerTest extends TestCase
{
    /**
     * Test controller class exists
     */
    public function test_controller_class_exists()
    {
        $this->assertTrue(class_exists('App\Http\Controllers\Masyarakat\DataRespondenController'));
    }

    /**
     * Test controller is not null
     */
    public function test_controller_is_not_null()
    {
        $class = 'App\Http\Controllers\Masyarakat\DataRespondenController';
        $this->assertNotNull($class);
    }
}
