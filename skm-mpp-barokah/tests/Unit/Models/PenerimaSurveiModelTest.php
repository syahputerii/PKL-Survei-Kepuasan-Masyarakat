<?php

namespace Tests\Unit\Models;

use App\Models\PenerimaSurvei;
use App\Models\Layanan;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tests\TestCase;

class PenerimaSurveiModelTest extends TestCase
{
    /**
     * Test PenerimaSurvei model table name
     */
    public function test_penerima_survei_model_uses_correct_table()
    {
        $penerima = new PenerimaSurvei();
        $this->assertEquals('penerima_survei', $penerima->getTable());
    }

    /**
     * Test PenerimaSurvei model primary key
     */
    public function test_penerima_survei_model_primary_key()
    {
        $penerima = new PenerimaSurvei();
        $this->assertEquals('id_penerima', $penerima->getKeyName());
    }

    /**
     * Test PenerimaSurvei model fillable attributes
     */
    public function test_penerima_survei_model_fillable_attributes()
    {
        $penerima = new PenerimaSurvei();
        $fillable = [
            'token',
            'nama',
            'no_whatsapp',
            'tanggal_kirim',
            'last_sent_at',
            'last_error',
            'tanggal_isi',
            'status',
            'send_status',
            'id_layanan',
        ];
        
        foreach ($fillable as $attribute) {
            $this->assertContains($attribute, $penerima->getFillable());
        }
    }

    /**
     * Test PenerimaSurvei model has layanan relationship
     */
    public function test_penerima_survei_has_layanan_relationship()
    {
        $penerima = new PenerimaSurvei();
        $relation = $penerima->layanan();
        
        $this->assertInstanceOf(BelongsTo::class, $relation);
    }

    /**
     * Test PenerimaSurvei queued scope
     */
    public function test_penerima_survei_queued_scope()
    {
        $query = PenerimaSurvei::queued();
        $this->assertNotNull($query);
    }

    /**
     * Test PenerimaSurvei sending scope
     */
    public function test_penerima_survei_sending_scope()
    {
        $query = PenerimaSurvei::sending();
        $this->assertNotNull($query);
    }

    /**
     * Test PenerimaSurvei sent scope
     */
    public function test_penerima_survei_sent_scope()
    {
        $query = PenerimaSurvei::sent();
        $this->assertNotNull($query);
    }

    /**
     * Test PenerimaSurvei failed scope
     */
    public function test_penerima_survei_failed_scope()
    {
        $query = PenerimaSurvei::failed();
        $this->assertNotNull($query);
    }

    /**
     * Test PenerimaSurvei filled scope
     */
    public function test_penerima_survei_filled_scope()
    {
        $query = PenerimaSurvei::filled();
        $this->assertNotNull($query);
    }

    /**
     * Test PenerimaSurvei notFilled scope
     */
    public function test_penerima_survei_not_filled_scope()
    {
        $query = PenerimaSurvei::notFilled();
        $this->assertNotNull($query);
    }

    /**
     * Test PenerimaSurvei getDisplayStatus attribute when filled
     */
    public function test_penerima_survei_display_status_when_filled()
    {
        $penerima = new PenerimaSurvei();
        $penerima->status = 'filled';
        $penerima->send_status = 'sent';
        
        $this->assertEquals('filled', $penerima->getDisplayStatusAttribute());
    }

    /**
     * Test PenerimaSurvei getDisplayStatus attribute when queued
     */
    public function test_penerima_survei_display_status_when_queued()
    {
        $penerima = new PenerimaSurvei();
        $penerima->status = 'not_filled';
        $penerima->send_status = 'queued';
        
        $this->assertEquals('queued', $penerima->getDisplayStatusAttribute());
    }

    /**
     * Test PenerimaSurvei getDisplayStatus attribute when sending
     */
    public function test_penerima_survei_display_status_when_sending()
    {
        $penerima = new PenerimaSurvei();
        $penerima->status = 'not_filled';
        $penerima->send_status = 'sending';
        
        $this->assertEquals('sending', $penerima->getDisplayStatusAttribute());
    }

    /**
     * Test PenerimaSurvei getDisplayStatus attribute when failed
     */
    public function test_penerima_survei_display_status_when_failed()
    {
        $penerima = new PenerimaSurvei();
        $penerima->status = 'not_filled';
        $penerima->send_status = 'failed';
        
        $this->assertEquals('failed', $penerima->getDisplayStatusAttribute());
    }

    /**
     * Test PenerimaSurvei getDisplayStatus attribute when not filled
     */
    public function test_penerima_survei_display_status_when_not_filled()
    {
        $penerima = new PenerimaSurvei();
        $penerima->status = 'not_filled';
        $penerima->send_status = 'sent';
        
        $this->assertEquals('not_filled', $penerima->getDisplayStatusAttribute());
    }

    /**
     * Test PenerimaSurvei model can fill data
     */
    public function test_penerima_survei_model_can_fill_data()
    {
        $penerimadata = [
            'token' => 'token123',
            'nama' => 'John Doe',
            'no_whatsapp' => '081234567890',
            'status' => 'not_filled',
            'send_status' => 'queued',
            'id_layanan' => 1,
        ];

        $penerima = new PenerimaSurvei($penerimadata);

        foreach ($penerimadata as $key => $value) {
            $this->assertEquals($value, $penerima->$key);
        }
    }
}
