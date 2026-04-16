<?php

namespace Tests\Unit\Jobs;

use App\Jobs\SendWhatsappJob;
use App\Models\PenerimaSurvei;
use Tests\TestCase;

class SendWhatsappJobTest extends TestCase
{
    /**
     * Test SendWhatsappJob can be instantiated
     */
    public function test_send_whatsapp_job_can_be_instantiated()
    {
        $job = new SendWhatsappJob(1);
        
        $this->assertInstanceOf(SendWhatsappJob::class, $job);
        $this->assertEquals(1, $job->penerimaId);
    }

    /**
     * Test SendWhatsappJob tries property
     */
    public function test_send_whatsapp_job_tries()
    {
        $job = new SendWhatsappJob(1);
        
        $this->assertEquals(2, $job->tries);
    }

    /**
     * Test SendWhatsappJob timeout property
     */
    public function test_send_whatsapp_job_timeout()
    {
        $job = new SendWhatsappJob(1);
        
        $this->assertEquals(180, $job->timeout);
    }

    /**
     * Test SendWhatsappJob backoff method
     */
    public function test_send_whatsapp_job_backoff()
    {
        $job = new SendWhatsappJob(1);
        
        $backoff = $job->backoff();
        
        $this->assertIsArray($backoff);
        $this->assertCount(2, $backoff);
        $this->assertEquals(300, $backoff[0]);
        $this->assertEquals(900, $backoff[1]);
    }

    /**
     * Test SendWhatsappJob is queueable
     */
    public function test_send_whatsapp_job_is_queueable()
    {
        $job = new SendWhatsappJob(1);
        
        $this->assertTrue(method_exists($job, 'handle'));
    }

    /**
     * Test SendWhatsappJob constructor stores penerima id
     */
    public function test_send_whatsapp_job_stores_penerima_id()
    {
        $penerimaId = 42;
        $job = new SendWhatsappJob($penerimaId);
        
        $this->assertEquals($penerimaId, $job->penerimaId);
    }

    /**
     * Test SendWhatsappJob with different penerima ids
     */
    public function test_send_whatsapp_job_with_different_ids()
    {
        $ids = [1, 5, 10, 100, 999];
        
        foreach ($ids as $id) {
            $job = new SendWhatsappJob($id);
            $this->assertEquals($id, $job->penerimaId);
        }
    }
}
