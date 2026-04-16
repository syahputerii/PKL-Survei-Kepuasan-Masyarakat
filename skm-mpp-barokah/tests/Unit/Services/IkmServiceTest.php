<?php

namespace Tests\Unit\Services;

use App\Services\IkmService;
use Tests\TestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IkmServiceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test IkmService hitungIKM with no data
     */
    public function test_hitung_ikm_with_no_data()
    {
        $result = IkmService::hitungIKM();
        $this->assertEquals(0, $result);
    }

    /**
     * Test IkmService hitungIKM returns float
     */
    public function test_hitung_ikm_returns_float()
    {
        $result = IkmService::hitungIKM();
        $this->assertIsFloat($result);
    }

    /**
     * Test IkmService kategoriMutu for grade A
     */
    public function test_kategori_mutu_grade_a()
    {
        $result = IkmService::kategoriMutu(88);
        $this->assertEquals('A (Sangat Baik)', $result);
    }

    /**
     * Test IkmService kategoriMutu for grade A with 100
     */
    public function test_kategori_mutu_grade_a_with_100()
    {
        $result = IkmService::kategoriMutu(100);
        $this->assertEquals('A (Sangat Baik)', $result);
    }

    /**
     * Test IkmService kategoriMutu for grade B
     */
    public function test_kategori_mutu_grade_b()
    {
        $result = IkmService::kategoriMutu(76);
        $this->assertEquals('B (Baik)', $result);
    }

    /**
     * Test IkmService kategoriMutu for grade B with 87 (below A)
     */
    public function test_kategori_mutu_grade_b_with_87()
    {
        $result = IkmService::kategoriMutu(87);
        $this->assertEquals('B (Baik)', $result);
    }

    /**
     * Test IkmService kategoriMutu for grade C
     */
    public function test_kategori_mutu_grade_c()
    {
        $result = IkmService::kategoriMutu(65);
        $this->assertEquals('C (Kurang Baik)', $result);
    }

    /**
     * Test IkmService kategoriMutu for grade C with 75 (below B)
     */
    public function test_kategori_mutu_grade_c_with_75()
    {
        $result = IkmService::kategoriMutu(75);
        $this->assertEquals('C (Kurang Baik)', $result);
    }

    /**
     * Test IkmService kategoriMutu for grade D
     */
    public function test_kategori_mutu_grade_d()
    {
        $result = IkmService::kategoriMutu(50);
        $this->assertEquals('D (Tidak Baik)', $result);
    }

    /**
     * Test IkmService kategoriMutu for grade D with 64 (below C)
     */
    public function test_kategori_mutu_grade_d_with_64()
    {
        $result = IkmService::kategoriMutu(64);
        $this->assertEquals('D (Tidak Baik)', $result);
    }

    /**
     * Test IkmService kategoriMutu for grade D with 0
     */
    public function test_kategori_mutu_grade_d_with_zero()
    {
        $result = IkmService::kategoriMutu(0);
        $this->assertEquals('D (Tidak Baik)', $result);
    }

    /**
     * Test IkmService kategoriMutu returns string
     */
    public function test_kategori_mutu_returns_string()
    {
        $result = IkmService::kategoriMutu(80);
        $this->assertIsString($result);
    }

    /**
     * Test IkmService hitungIKM with custom query
     */
    public function test_hitung_ikm_with_custom_query()
    {
        $query = DB::table('survei')->where('survei.status_submit', 1);
        $result = IkmService::hitungIKM($query);
        
        $this->assertIsFloat($result);
        $this->assertGreaterThanOrEqual(0, $result);
    }
}
