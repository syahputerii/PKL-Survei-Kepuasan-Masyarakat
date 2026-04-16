<?php

namespace Tests\Unit\Models;

use App\Models\DraftSurvei;
use Tests\TestCase;

class DraftSurveiModelTest extends TestCase
{
    /**
     * Test DraftSurvei model table name
     */
    public function test_draft_survei_model_uses_correct_table()
    {
        $draft = new DraftSurvei();
        $this->assertEquals('draft_survei', $draft->getTable());
    }

    /**
     * Test DraftSurvei model primary key
     */
    public function test_draft_survei_model_primary_key()
    {
        $draft = new DraftSurvei();
        $this->assertEquals('id_draft', $draft->getKeyName());
    }

    /**
     * Test DraftSurvei model fillable attributes
     */
    public function test_draft_survei_model_fillable_attributes()
    {
        $draft = new DraftSurvei();
        $fillable = [
            'draft_token',
            'last_step',
            'nama_lengkap',
            'usia',
            'alamat',
            'pekerjaan',
            'jenis_kelamin',
            'pendidikan_terakhir',
            'id_instansi',
            'id_layanan',
            'jawaban_json',
            'ikm_keseluruhan',
            'kritik',
            'saran',
            'expired_at',
        ];
        
        foreach ($fillable as $attribute) {
            $this->assertContains($attribute, $draft->getFillable());
        }
    }

    /**
     * Test DraftSurvei model casts
     */
    public function test_draft_survei_model_casts()
    {
        $draft = new DraftSurvei();
        $casts = $draft->getCasts();
        
        $this->assertArrayHasKey('jawaban_json', $casts);
        $this->assertArrayHasKey('expired_at', $casts);
    }

    /**
     * Test DraftSurvei model can fill data
     */
    public function test_draft_survei_model_can_fill_data()
    {
        $draftData = [
            'draft_token' => 'token_draft_123',
            'last_step' => 3,
            'nama_lengkap' => 'John Doe',
            'usia' => 35,
            'alamat' => 'Jl. Merdeka No. 1',
            'pekerjaan' => 'Karyawan Swasta',
            'jenis_kelamin' => 'Laki-laki',
            'pendidikan_terakhir' => 'S1',
            'id_instansi' => 1,
            'id_layanan' => 1,
            'jawaban_json' => ['pertanyaan_1' => 5],
            'ikm_keseluruhan' => 85.5,
            'kritik' => 'Kritik penting',
            'saran' => 'Saran pembangunan',
        ];

        $draft = new DraftSurvei($draftData);

        foreach ($draftData as $key => $value) {
            $this->assertEquals($value, $draft->$key);
        }
    }

    /**
     * Test DraftSurvei uses factory
     */
    public function test_draft_survei_model_uses_factory()
    {
        $draftClass = new \ReflectionClass(DraftSurvei::class);
        $hasTrait = collect($draftClass->getTraits())
            ->keys()
            ->contains('Illuminate\\Database\\Eloquent\\Factories\\HasFactory');
        
        $this->assertTrue($hasTrait);
    }
}
