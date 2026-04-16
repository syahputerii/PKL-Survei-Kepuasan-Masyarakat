<?php

namespace Tests\Unit\Models;

use App\Models\Instansi;
use Tests\TestCase;

class InstansiModelTest extends TestCase
{
    /**
     * Test Instansi model table name
     */
    public function test_instansi_model_uses_instansi_table()
    {
        $instansi = new Instansi();
        $this->assertEquals('instansi', $instansi->getTable());
    }

    /**
     * Test Instansi model primary key
     */
    public function test_instansi_model_primary_key()
    {
        $instansi = new Instansi();
        $this->assertEquals('id_instansi', $instansi->getKeyName());
    }

    /**
     * Test Instansi model incrementing
     */
    public function test_instansi_model_incrementing()
    {
        $instansi = new Instansi();
        $this->assertTrue($instansi->getIncrementing());
    }

    /**
     * Test Instansi model key type
     */
    public function test_instansi_model_key_type()
    {
        $instansi = new Instansi();
        $this->assertEquals('int', $instansi->getKeyType());
    }

    /**
     * Test Instansi model has timestamps
     */
    public function test_instansi_model_has_timestamps()
    {
        $instansi = new Instansi();
        $this->assertTrue($instansi->usesTimestamps());
    }

    /**
     * Test Instansi model can fill data
     */
    public function test_instansi_model_can_fill_data()
    {
        $instansiData = [
            'nama_instansi' => 'Dinas Pendidikan',
            'alamat' => 'Jl. Jenderal Sudirman',
            'kontak' => '081234567890',
        ];

        $instansi = new Instansi($instansiData);

        foreach ($instansiData as $key => $value) {
            $this->assertEquals($value, $instansi->$key);
        }
    }

    /**
     * Test Instansi model guarded
     */
    public function test_instansi_model_guarded_is_empty()
    {
        $instansi = new Instansi();
        $this->assertEmpty($instansi->getGuarded());
    }
}
