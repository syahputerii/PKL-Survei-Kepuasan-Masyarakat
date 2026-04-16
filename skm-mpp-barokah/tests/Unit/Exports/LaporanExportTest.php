<?php

namespace Tests\Unit\Exports;

use App\Exports\LaporanExport;
use Tests\TestCase;

class LaporanExportTest extends TestCase
{
    /**
     * Test LaporanExport with empty rows
     */
    public function test_laporan_export_with_empty_rows()
    {
        $export = new LaporanExport([]);
        
        $headings = $export->headings();
        
        $expectedHeadings = [
            'No',
            'Nama',
            'Usia',
            'Jenis Kelamin',
            'Pekerjaan',
            'Pendidikan',
            'Alamat',
            'Layanan',
            'Nilai IKM',
        ];
        
        $this->assertEquals($expectedHeadings, $headings);
    }

    /**
     * Test LaporanExport with data rows
     */
    public function test_laporan_export_with_data_rows()
    {
        $rows = [
            [
                'No' => 1,
                'Nama' => 'John Doe',
                'Usia' => 35,
                'Jenis Kelamin' => 'Laki-laki',
                'Pekerjaan' => 'Karyawan',
                'Pendidikan' => 'S1',
                'Alamat' => 'Jl. Merdeka',
                'Layanan' => 'Layanan A',
                'Nilai IKM' => '85.50',
            ]
        ];
        
        $export = new LaporanExport($rows);
        
        $headings = $export->headings();
        $data = $export->array();
        
        $this->assertCount(1, $data);
        $this->assertCount(9, $headings);
    }

    /**
     * Test LaporanExport array method
     */
    public function test_laporan_export_array_method()
    {
        $rows = [
            [
                'No' => 1,
                'Nama' => 'Jane Doe',
                'Usia' => 28,
                'Jenis Kelamin' => 'Perempuan',
                'Pekerjaan' => 'Guru',
                'Pendidikan' => 'S1',
                'Alamat' => 'Jl. Sudirman',
                'Layanan' => 'Layanan B',
                'Nilai IKM' => '90.00',
            ]
        ];
        
        $export = new LaporanExport($rows);
        $data = $export->array();
        
        $this->assertCount(1, $data);
        $this->assertIsArray($data[0]);
    }

    /**
     * Test LaporanExport with missing keys
     */
    public function test_laporan_export_with_missing_keys()
    {
        $rows = [
            [
                'No' => 1,
                'Nama' => 'Incomplete Data',
                // Missing other keys
            ]
        ];
        
        $export = new LaporanExport($rows);
        $data = $export->array();
        
        $this->assertCount(1, $data);
        $this->assertCount(9, $data[0]); // Should still have 9 columns
    }

    /**
     * Test LaporanExport with multiple rows
     */
    public function test_laporan_export_with_multiple_rows()
    {
        $rows = [
            [
                'No' => 1,
                'Nama' => 'Person 1',
                'Usia' => 25,
                'Jenis Kelamin' => 'Laki-laki',
                'Pekerjaan' => 'IT',
                'Pendidikan' => 'S1',
                'Alamat' => 'Alamat 1',
                'Layanan' => 'Layanan 1',
                'Nilai IKM' => '80.00',
            ],
            [
                'No' => 2,
                'Nama' => 'Person 2',
                'Usia' => 30,
                'Jenis Kelamin' => 'Perempuan',
                'Pekerjaan' => 'HR',
                'Pendidikan' => 'S2',
                'Alamat' => 'Alamat 2',
                'Layanan' => 'Layanan 2',
                'Nilai IKM' => '85.00',
            ]
        ];
        
        $export = new LaporanExport($rows);
        $data = $export->array();
        
        $this->assertCount(2, $data);
    }
}
