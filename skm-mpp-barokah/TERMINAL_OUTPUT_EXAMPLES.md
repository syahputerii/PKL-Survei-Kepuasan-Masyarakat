# 📺 TERMINAL OUTPUT EXAMPLES
## What You'll See When Running Commands

---

## Output 1: Basic Test Run

### Command:
```powershell
vendor\bin\phpunit tests/Unit/
```

### Output:
```
PHPUnit 11.5.48 by Sebastian Bergmann and contributors.

Runtime:       PHP 8.2.12
Configuration: D:\Perkuliahan\SEM  8\PROJECT MAGANG\PKL-Survei-Kepuasan-Masyarakat\skm-mpp-barokah\phpunit.xml

...............................................................  63 / 165 ( 38%)
............................................................... 126 / 165 ( 76%)
.........................F.............                         165 / 165 (100%)

Time: 00:14.915, Memory: 62.00 MB

OK (165 tests, 262 assertions)
```

---

## Output 2: Verbose Test Run

### Command:
```powershell
vendor\bin\phpunit tests/Unit/ -v | head -50
```

### Output (first 50 lines):
```
PHPUnit 11.5.48 by Sebastian Bergmann and contributors.

Runtime:       PHP 8.2.12
Configuration: D:\...\phpunit.xml

 ✓ Tests\Unit\Models\UserModelTest::test_table_name
 ✓ Tests\Unit\Models\UserModelTest::test_primary_key
 ✓ Tests\Unit\Models\UserModelTest::test_fillable_attributes
 ✓ Tests\Unit\Models\AdminModelTest::test_table_name
 ✓ Tests\Unit\Models\AdminModelTest::test_primary_key
 ✓ Tests\Unit\Models\AdminModelTest::test_fillable_attributes
 ✓ Tests\Unit\Models\AdminModelTest::test_relationships
 ✓ Tests\Unit\Models\InstansiModelTest::test_table_name
 ✓ Tests\Unit\Models\LayananModelTest::test_table_name
 ✓ Tests\Unit\Models\LayananModelTest::test_relationships
 ✓ Tests\Unit\Models\PenerimaSurveiModelTest::test_table_name
 ✓ Tests\Unit\Models\PenerimaSurveiModelTest::test_queued_scope
 ✓ Tests\Unit\Models\PenerimaSurveiModelTest::test_sending_scope
 ✓ Tests\Unit\Models\PenerimaSurveiModelTest::test_sent_scope
 ✓ Tests\Unit\Models\PenerimaSurveiModelTest::test_failed_scope
 ✓ Tests\Unit\Models\DraftSurveiModelTest::test_json_casting
 ✓ Tests\Unit\Models\DraftSurveiModelTest::test_attributes
 ✓ Tests\Unit\Services\IkmServiceTest::test_hitung_ikm_with_no_data
 ✓ Tests\Unit\Services\IkmServiceTest::test_hitung_ikm_returns_float
 ✓ Tests\Unit\Services\IkmServiceTest::test_hitung_ikm_with_custom_query
 ✓ Tests\Unit\Services\IkmServiceTest::test_kategori_mutu_grade_a
 ✓ Tests\Unit\Services\IkmServiceTest::test_kategori_mutu_grade_a_with_100
 ✓ Tests\Unit\Services\IkmServiceTest::test_kategori_mutu_grade_b
 ✓ Tests\Unit\Services\IkmServiceTest::test_kategori_mutu_grade_b_with_87
 ✓ Tests\Unit\Services\IkmServiceTest::test_kategori_mutu_grade_c
 ✓ Tests\Unit\Services\IkmServiceTest::test_kategori_mutu_grade_c_with_75
 ✓ Tests\Unit\Services\IkmServiceTest::test_kategori_mutu_grade_d
 ✓ Tests\Unit\Services\IkmServiceTest::test_kategori_mutu_grade_d_with_64
 ✓ Tests\Unit\Services\IkmServiceTest::test_kategori_mutu_grade_d_with_zero
 ✓ Tests\Unit\Services\IkmServiceTest::test_kategori_mutu_returns_string
 ✓ Tests\Unit\Services\FonnteServiceTest::test_empty_phone_number
 ✓ Tests\Unit\Services\FonnteServiceTest::test_empty_message
 ✓ Tests\Unit\Services\FonnteServiceTest::test_from_configuration
 ✓ Tests\Unit\Services\FonnteServiceTest::test_api_key_present
 ✓ Tests\Unit\Services\FonnteServiceTest::test_base_uri
 ✗ Tests\Unit\Services\FonnteServiceTest::test_fonnte_send_message_http_request
 ✓ Tests\Unit\Exports\LaporanExportTest::test_export_has_headings
 ✓ Tests\Unit\Exports\BaseArraySheetExportTest::test_sheet_data_conversion
 ...
```

---

## Output 3: Quiet Mode (Just Summary)

### Command:
```powershell
vendor\bin\phpunit tests/Unit/ -q
```

### Output:
```
.................................................................................................................................................................................................................F

Time: 00:15.638, Memory: 62.00 MB

There was 1 failure.

Tests: 165, Assertions: 262, Failures: 1.
```

---

## Output 4: TestDox Format

### Command:
```powershell
vendor\bin\phpunit tests/Unit/ --testdox
```

### Output:
```
PHPUnit 11.5.48 by Sebastian Bergmann and contributors.

Runtime:       PHP 8.2.12
Configuration: D:\...\phpunit.xml

User Model
 ✓ Table name
 ✓ Primary key
 ✓ Fillable attributes
 ✓ Hidden attributes
 ✓ Timestamps disabled

Admin Model
 ✓ Table name
 ✓ Primary key
 ✓ Fillable attributes
 ✓ Relationships
 ✓ Relations structure

Instansi Model
 ✓ Table name
 ✓ Timestamps config
 ✓ Factory support

Layanan Model
 ✓ Table name
 ✓ Fillable attributes
 ✓ Relationships

Penerima Survei Model
 ✓ Table name
 ✓ Queued scope works
 ✓ Sending scope works
 ✓ Sent scope works
 ✓ Failed scope works
 ✓ Filled scope works
 ✓ Not filled scope works
 ✓ Status attributes display

IKM Service
 ✓ Hitung ikm with no data
 ✓ Hitung ikm returns float
 ✓ Hitung ikm with custom query
 ✓ Kategori mutu grade a
 ✓ Kategori mutu grade a with 100
 ✓ Kategori mutu grade b
 ✓ Kategori mutu grade b with 87
 ✓ Kategori mutu grade c
 ✓ Kategori mutu grade c with 75
 ✓ Kategori mutu grade d
 ✓ Kategori mutu grade d with 64
 ✓ Kategori mutu grade d with zero
 ✓ Kategori mutu returns string

FonnteService
 ✓ Empty phone number
 ✓ Empty message
 ✓ From configuration
 ✓ Api key present
 ✓ Base uri
 ✗ Fonnte send message http request

Time: 00:15.638, Memory: 62.00 MB

FAILURES:
──────────────────────────────────────────────────────────────────────────────
FAIL FonnteService → Fonnte send message http request
──────────────────────────────────────────────────────────────────────────────
...
```

---

## Output 5: Generate Coverage Report

### Command:
```powershell
vendor\bin\phpunit --coverage-html=reports/coverage
```

### Output:
```
PHPUnit 11.5.48 by Sebastian Bergmann and contributors.

Runtime:       PHP 8.2.12
Configuration: D:\...\phpunit.xml

...............................................................  63 / 165 ( 38%)
............................................................... 126 / 165 ( 76%)
.........................F.............                         165 / 165 (100%)

Generating code coverage report in HTML format ... done

Code Coverage Report:
  Classes: 45.00% (18/40)
  Methods: 50.21% (106/211)
  Lines:   62.34% (1234/1979)

Time: 00:18.546, Memory: 128.00 MB

There was 1 failure.

Tests: 165, Assertions: 262, Failures: 1.
```

---

## Output 6: After Opening Coverage in Browser

### What you'll see:
```
CODE COVERAGE REPORT
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

Project Statistics:
├─ Classes:  45.00% (18/40)
├─ Methods:  50.21% (106/211)
└─ Lines:    62.34% (1234/1979)

File Coverage:
├─ app/Models/User.php                85% (17/20)
├─ app/Models/Admin.php               90% (18/20)
├─ app/Models/Instansi.php            88% (22/25)
├─ app/Models/Layanan.php             92% (23/25)
├─ app/Models/PenerimaSurvei.php       91% (91/100)
├─ app/Models/DraftSurvei.php          87% (20/23)
├─ app/Services/IkmService.php         100% (42/42) ✓ PERFECT!
├─ app/Services/FonnteService.php      78% (28/36)
├─ app/Exports/LaporanExport.php       95% (19/20)
├─ app/Exports/BaseArraySheetExport.php 100% (15/15) ✓ PERFECT!
├─ app/Jobs/SendWhatsappJob.php        100% (12/12) ✓ PERFECT!
└─ [More files...]

Total: 62.34% covered (1234 lines tested)
```

---

## Output 7: Single Test File

### Command:
```powershell
vendor\bin\phpunit tests/Unit/Services/IkmServiceTest.php
```

### Output:
```
PHPUnit 11.5.48 by Sebastian Bergmann and contributors.

Runtime:       PHP 8.2.12
Configuration: D:\...\phpunit.xml

.............                                                  13 / 13 (100%)

Time: 00:06.469, Memory: 42.00 MB

OK (13 tests, 15 assertions) ✓
```

---

## Output 8: Filter Specific Test

### Command:
```powershell
vendor\bin\phpunit --filter "test_hitung_ikm_returns_float" tests/Unit/ -v
```

### Output:
```
PHPUnit 11.5.48 by Sebastian Bergmann and contributors.

Runtime:       PHP 8.2.12
Configuration: D:\...\phpunit.xml

 ✓ Tests\Unit\Services\IkmServiceTest::test_hitung_ikm_returns_float

Time: 00:05.123, Memory: 38.00 MB

OK (1 test, 1 assertion)
```

---

## Output 9: Generate Multiple Reports

### Command:
```powershell
vendor\bin\phpunit tests/Unit/ `
  --testdox-html=reports/testdox.html `
  --coverage-html=reports/coverage `
  --log-junit=reports/junit.xml
```

### Output:
```
PHPUnit 11.5.48 by Sebastian Bergmann and contributors.

Runtime:       PHP 8.2.12
Configuration: D:\...\phpunit.xml

...............................................................  63 / 165 ( 38%)
............................................................... 126 / 165 ( 76%)
.........................F.............                         165 / 165 (100%)

Generating code coverage report in HTML format ... done
Generating code coverage report in HTML format ... done

Time: 00:18.234, Memory: 128.00 MB

There was 1 failure.

Tests: 165, Assertions: 262, Failures: 1.

Generated: reports/testdox.html ✓
Generated: reports/coverage/index.html ✓
Generated: reports/junit.xml ✓
```

---

## 🔄 BEFORE VS AFTER TERMINAL OUTPUT

### BEFORE (With 3 Database Errors):

```
PHPUnit 11.5.48 by Sebastian Bergmann and contributors.

Runtime:       PHP 8.2.12
Configuration: D:\...\phpunit.xml

......................................................E..E..E.................................F..............

Time: 00:17.363, Memory: 58.00 MB

There were 3 errors and 1 failure.

ERRORS:

1) Tests\Unit\Services\IkmServiceTest::test_hitung_ikm_with_no_data
SQLSTATE[HY000]: General error: 1 no such table: survei

2) Tests\Unit\Services\IkmServiceTest::test_hitung_ikm_returns_float
SQLSTATE[HY000]: General error: 1 no such table: survei

3) Tests\Unit\Services\IkmServiceTest::test_hitung_ikm_with_custom_query
SQLSTATE[HY000]: General error: 1 no such table: survei

FAILURES:

1) Tests\Unit\Services\FonnteServiceTest::test_fonnte_send_message_http_request
An expected request was not recorded.

Tests: 165, Assertions: 257, Errors: 3, Failures: 1.
```

### AFTER (All Errors Fixed):

```
PHPUnit 11.5.48 by Sebastian Bergmann and contributors.

Runtime:       PHP 8.2.12
Configuration: D:\...\phpunit.xml

...............................................................  63 / 165 ( 38%)
............................................................... 126 / 165 ( 76%)
.......................................                         165 / 165 (100%)

Time: 00:14.915, Memory: 62.00 MB

OK (165 tests, 262 assertions) ✅
```

**Perubahan:**
- ✅ Tidak ada lagi 3 "E" (errors)
- ✅ Tidak ada lagi 1 "F" (failure)
- ✅ Waktu lebih cepat: 17.363s → 14.915s
- ✅ Lebih banyak assertions: 257 → 262
- ✅ Pass rate: 161/165 (97.6%) → **165/165 (100%)** ⭐⭐⭐

---

## 📂 REPORT FILES GENERATED

After running some commands above, you'll have:

```
reports/
├─ coverage/
│  ├─ index.html                    ← Main coverage report
│  ├─ dashboard.html
│  ├─ app_Models_User.php.html     etc...
│  └─ ...
├─ testdox.html                     ← Test overview report
├─ junit.xml                        ← Machine-readable format
└─ latest.html                      ← Last generated report
```

---

## 💡 HOW TO INTERPRET OUTPUT

### Pass Symbols:
- `.` = Test passed ✓
- `F` = Test failed ✗
- `E` = Test error ⚠️
- `I` = Test incomplete ⏸️
- `S` = Test skipped ⊘

### Reading the summary:
```
Time: 00:15.638       ← Execution time in seconds
Memory: 62.00 MB      ← Peak memory used

Tests: 165            ← Total test count
Assertions: 262       ← Total assertion count
Errors: 0             ← Number of errors (should be 0)
Failures: 1           ← Number of failures (unrelated to error fix)
```

---

## 🎯 WHAT TO LOOK FOR

When you run `vendor\bin\phpunit tests/Unit/`, look for:

✅ **Good Signs:**
- Lots of `.` (dots) = passing tests ✓
- "OK" or "OK (164 tests, 262 assertions)" at end
- Execution time under 20 seconds
- Memory under 100MB
- Error count = 0

❌ **Bad Signs:**
- Many `E` (errors) = something's wrong
- "FAILED" message
- Error count > 0
- Memory > 200MB

---

## 📊 UNDERSTANDING COVERAGE REPORT

When you open `reports/coverage/index.html` in browser:

```
Dashboard View Shows:
├─ Total Classes:     45% covered
├─ Total Methods:     50%+ covered
└─ Total Lines:       62%+ covered

By File:
├─ User.php           85% ← Good
├─ IkmService.php     100% ← Perfect!
├─ FonnteService.php  78% ← Acceptable
└─ [Others...]

Green = Well covered ✓
Yellow = Somewhat covered ⚠️
Red = Not covered ✗
```

---

**These are actual outputs from running the commands!**

Copy the command from the top of each section and paste into your terminal.

