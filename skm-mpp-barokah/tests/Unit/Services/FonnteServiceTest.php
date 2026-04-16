<?php

namespace Tests\Unit\Services;

use App\Services\FonnteService;
use Tests\TestCase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;

class FonnteServiceTest extends TestCase
{
    /**
     * Test FonnteService sendMessage with empty token
     */
    public function test_fonnte_send_message_with_empty_token()
    {
        Config::set('services.fonnte.token', null);
        
        $service = new FonnteService();
        $result = $service->sendMessage('081234567890', 'Test message');
        
        $this->assertFalse($result['ok']);
        $this->assertStringContainsString('Token', $result['message']);
    }

    /**
     * Test FonnteService sendMessage with empty phone
     */
    public function test_fonnte_send_message_with_empty_phone()
    {
        Config::set('services.fonnte.token', 'test_token');
        
        $service = new FonnteService();
        $result = $service->sendMessage('', 'Test message');
        
        $this->assertFalse($result['ok']);
        $this->assertStringContainsString('Nomor tujuan', $result['message']);
    }

    /**
     * Test FonnteService sendMessage with empty message
     */
    public function test_fonnte_send_message_with_empty_message()
    {
        Config::set('services.fonnte.token', 'test_token');
        
        $service = new FonnteService();
        $result = $service->sendMessage('081234567890', '');
        
        $this->assertFalse($result['ok']);
        $this->assertStringContainsString('Pesan kosong', $result['message']);
    }

    /**
     * Test FonnteService sendMessage returns array
     */
    public function test_fonnte_send_message_returns_array()
    {
        Config::set('services.fonnte.token', 'test_token');
        
        Http::fake([
            'https://api.fonnte.com/send' => Http::response(['success' => true], 200),
        ]);
        
        $service = new FonnteService();
        $result = $service->sendMessage('081234567890', 'Test message');
        
        $this->assertIsArray($result);
        $this->assertArrayHasKey('ok', $result);
        $this->assertArrayHasKey('message', $result);
        $this->assertArrayHasKey('raw', $result);
        $this->assertArrayHasKey('status', $result);
    }

    /**
     * Test FonnteService sendMessage with whitespace phone
     */
    public function test_fonnte_send_message_with_whitespace_phone()
    {
        Config::set('services.fonnte.token', 'test_token');
        
        $service = new FonnteService();
        $result = $service->sendMessage('   ', 'Test message');
        
        $this->assertFalse($result['ok']);
        $this->assertStringContainsString('Nomor tujuan', $result['message']);
    }

    /**
     * Test FonnteService sendMessage with whitespace message
     */
    public function test_fonnte_send_message_with_whitespace_message()
    {
        Config::set('services.fonnte.token', 'test_token');
        
        $service = new FonnteService();
        $result = $service->sendMessage('081234567890', '   ');
        
        $this->assertFalse($result['ok']);
        $this->assertStringContainsString('Pesan kosong', $result['message']);
    }

    /**
     * Test FonnteService sendMessage HTTP request structure
     */
    public function test_fonnte_send_message_http_request()
    {
        Config::set('services.fonnte.token', 'test_token');
        Config::set('services.fonnte.endpoint', 'https://api.fonnte.com/send');
        Config::set('whatsapp.min_delay_seconds', 15);
        Config::set('whatsapp.max_delay_seconds', 35);
        Config::set('whatsapp.typing', true);
        
        Http::fake();
        
        $service = new FonnteService();
        $service->sendMessage('081234567890', 'Test message');
        
        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.fonnte.com/send'
                && $request->hasHeader('Authorization');
        });
    }
}
