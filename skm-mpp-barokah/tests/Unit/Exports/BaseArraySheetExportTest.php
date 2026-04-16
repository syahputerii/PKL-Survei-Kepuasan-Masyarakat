<?php

namespace Tests\Unit\Exports;

use App\Exports\BaseArraySheetExport;
use Tests\TestCase;

class BaseArraySheetExportTest extends TestCase
{
    /**
     * Test BaseArraySheetExport title method
     */
    public function test_base_array_sheet_export_title()
    {
        $export = new BaseArraySheetExport('Test Sheet', [], []);
        
        $this->assertEquals('Test Sheet', $export->title());
    }

    /**
     * Test BaseArraySheetExport headings method
     */
    public function test_base_array_sheet_export_headings()
    {
        $headings = ['No', 'Name', 'Email'];
        $export = new BaseArraySheetExport('Test Sheet', [], $headings);
        
        $this->assertEquals($headings, $export->headings());
    }

    /**
     * Test BaseArraySheetExport array method
     */
    public function test_base_array_sheet_export_array()
    {
        $rows = [
            ['1', 'John', 'john@example.com'],
            ['2', 'Jane', 'jane@example.com'],
        ];
        
        $export = new BaseArraySheetExport('Test Sheet', $rows, []);
        
        $this->assertEquals($rows, $export->array());
    }

    /**
     * Test BaseArraySheetExport with empty data
     */
    public function test_base_array_sheet_export_with_empty_data()
    {
        $export = new BaseArraySheetExport('Empty Sheet', [], ['Header1', 'Header2']);
        
        $this->assertEquals('Empty Sheet', $export->title());
        $this->assertEquals(['Header1', 'Header2'], $export->headings());
        $this->assertEquals([], $export->array());
    }

    /**
     * Test BaseArraySheetExport with multiple rows
     */
    public function test_base_array_sheet_export_with_multiple_rows()
    {
        $rows = [
            ['1', 'Data1', 'Data2'],
            ['2', 'Data3', 'Data4'],
            ['3', 'Data5', 'Data6'],
        ];
        
        $export = new BaseArraySheetExport(
            'Multi Row Sheet',
            $rows,
            ['Col1', 'Col2', 'Col3']
        );
        
        $this->assertCount(3, $export->array());
    }

    /**
     * Test BaseArraySheetExport with special characters in title
     */
    public function test_base_array_sheet_export_special_chars_in_title()
    {
        $title = 'Sheet - 2024 (Test)';
        $export = new BaseArraySheetExport($title, [], []);
        
        $this->assertEquals($title, $export->title());
    }

    /**
     * Test BaseArraySheetExport constructor initialization
     */
    public function test_base_array_sheet_export_constructor()
    {
        $title = 'Constructor Test';
        $rows = [['data1', 'data2']];
        $headings = ['Header1', 'Header2'];
        
        $export = new BaseArraySheetExport($title, $rows, $headings);
        
        $this->assertEquals($title, $export->title());
        $this->assertEquals($rows, $export->array());
        $this->assertEquals($headings, $export->headings());
    }
}
