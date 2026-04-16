<?php

namespace Tests\Unit\Models;

use App\Models\Layanan;
use Tests\TestCase;

class LayananModelTest extends TestCase
{
    /**
     * Test Layanan model table name
     */
    public function test_layanan_model_uses_layanan_table()
    {
        $layanan = new Layanan();
        $this->assertEquals('layanan', $layanan->getTable());
    }

    /**
     * Test Layanan model primary key
     */
    public function test_layanan_model_primary_key()
    {
        $layanan = new Layanan();
        $this->assertEquals('id_layanan', $layanan->getKeyName());
    }

    /**
     * Test Layanan model fillable attributes
     */
    public function test_layanan_model_fillable_attributes()
    {
        $layanan = new Layanan();
        $fillable = ['nama_layanan'];
        
        foreach ($fillable as $attribute) {
            $this->assertContains($attribute, $layanan->getFillable());
        }
    }

    /**
     * Test Layanan model can fill data
     */
    public function test_layanan_model_can_fill_data()
    {
        $layananData = [
            'nama_layanan' => 'Layanan Administrasi',
        ];

        $layanan = new Layanan($layananData);

        foreach ($layananData as $key => $value) {
            $this->assertEquals($value, $layanan->$key);
        }
    }

    /**
     * Test Layanan uses factory
     */
    public function test_layanan_model_uses_factory()
    {
        $layananClass = new \ReflectionClass(Layanan::class);
        $hasTrait = collect($layananClass->getTraits())
            ->keys()
            ->contains('Illuminate\\Database\\Eloquent\\Factories\\HasFactory');
        
        $this->assertTrue($hasTrait);
    }
}
