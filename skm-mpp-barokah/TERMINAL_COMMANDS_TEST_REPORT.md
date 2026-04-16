# 📟 TERMINAL COMMANDS - TEST REPORTING & EXECUTION
## Panduan Lengkap Menjalankan & Melihat Laporan Test

**Environment:** Windows PowerShell / CMD  
**Location:** Project Root Directory (`skm-mpp-barokah/`)

---

## 🚀 QUICK START - PERINTAH PALING PENTING

### 1️⃣ Jalankan Seluruh Test Suite
```powershell
vendor\bin\phpunit tests/Unit/
```
**Hasil:** Laporan test di terminal  
**Waktu:** ~15-17 detik

### 2️⃣ Generate HTML Coverage Report
```powershell
vendor\bin\phpunit --coverage-html=reports/coverage
```
**Hasil:** Buka di browser: [reports/coverage/index.html](reports/coverage/index.html)

### 3️⃣ Generate HTML Test Report
```powershell
vendor\bin\phpunit tests/Unit/ --testdox-html=reports/testdox.html
```
**Hasil:** Buka di browser: [reports/testdox.html](reports/testdox.html)

---

## 📊 BASIC TEST COMMANDS

### Jalankan Semua Tests
```powershell
vendor\bin\phpunit
```

### Jalankan Tests dengan Verbose Output
```powershell
vendor\bin\phpunit tests/Unit/ -v
```
**Hasil:** Melihat detail setiap test (PASS/FAIL)

### Jalankan Tests Spesifik

#### Satu Test File Tertentu
```powershell
vendor\bin\phpunit tests/Unit/Services/IkmServiceTest.php
```

#### Satu Test Method Tertentu
```powershell
vendor\bin\phpunit tests/Unit/Services/IkmServiceTest.php --filter test_hitung_ikm_returns_float
```

#### Semua Tests di Folder Tertentu
```powershell
vendor\bin\phpunit tests/Unit/Models/
```

#### Semua Tests dari Satu Class
```powershell
vendor\bin\phpunit --filter IkmServiceTest
```

---

## 📈 REPORTING & FORMAT OPTIONS

### 1. Terminal Text Output (Default)

```powershell
vendor\bin\phpunit tests/Unit/
```

**Output di Terminal:**
```
Time: 00:15.638, Memory: 62.00 MB

OK (165 tests, 262 assertions) ✅
```

### 2. Verbose Output (Detail Per Test)

```powershell
vendor\bin\phpunit tests/Unit/ -v
```

**Melihat:** Setiap test dan status-nya
- `✓` = PASSED
- `✗` = FAILED  
- `E` = ERROR

### 3. TestDox Format (Human-Readable)

```powershell
vendor\bin\phpunit tests/Unit/ --testdox
```

**Output:** Format yang user-friendly
```
IkmService
 ✓ Hitung ikm with no data
 ✓ Hitung ikm returns float
 ✓ Kategori mutu grade a
 ✓ Kategori mutu grade b
 ...
```

### 4. HTML Report Format

```powershell
vendor\bin\phpunit tests/Unit/ --testdox-html=reports/testdox-report.html
```

**Buka:** Browser → [reports/testdox-report.html](reports/testdox-report.html)

### 5. JSON Format (untuk parsing otomatis)

```powershell
vendor\bin\phpunit tests/Unit/ --log-json=reports/test-report.json
```

**Output:** File JSON yang bisa diparse

### 6. XML Format (untuk CI/CD)

```powershell
vendor\bin\phpunit tests/Unit/ --log-junit=reports/junit.xml
```

**Output:** Format XML standar

---

## 🎨 CODE COVERAGE REPORTS

### Generate Coverage HTML Report
```powershell
vendor\bin\phpunit --coverage-html=reports/coverage
```

**Hasil:**
- Local: [reports/coverage/index.html](reports/coverage/index.html)
- Lihat: Mana saja code yang belum tercakup tes

### Generate Coverage Text Report (Terminal)
```powershell
vendor\bin\phpunit --coverage-text
```

**Output di Terminal:**
```
Code Coverage

Classes: 45.00% (18/40)
Methods: 50.21% (106/211)
Lines: 62.34% (1234/1979)
```

### Generate Coverage PHP Format
```powershell
vendor\bin\phpunit --coverage-php=reports/coverage.php
```

### Coverage dengan Minimum Threshold
```powershell
vendor\bin\phpunit --coverage-html=reports/coverage --coverage-html-show-uncovered-files
```

---

## 🔍 FILTERING & SEARCH TESTS

### Run Tests Matching Pattern
```powershell
vendor\bin\phpunit --filter "Admin"
```
**Hasil:** Hanya tests dengan nama "Admin"

### Run Tests Matching Multiple Patterns
```powershell
vendor\bin\phpunit --filter "Admin|Dashboard"
```
**Hasil:** Tests dengan "Admin" ATAU "Dashboard"

### Run Specific Test Group
```powershell
vendor\bin\phpunit --group models
```
*(Tests harus diberi @group models annotation)*

### Skip Tests Matching Pattern
```powershell
vendor\bin\phpunit --exclude-group slow
```

---

## ⏱️ EXECUTION OPTIONS

### Fail on First Error
```powershell
vendor\bin\phpunit --fail-on-warning --fail-on-risky --stop-on-failure
```

### Run Tests in Parallel (Faster)
```powershell
vendor\bin\phpunit tests/Unit/ --processes=4
```
*(Membutuhkan `phpunit/phpunit process-isolation` extension)*

### Show Slowest Tests
```powershell
vendor\bin\phpunit --testdox --display-incomplete
```

### Run Only Failed Tests dari Execution Sebelumnya
```powershell
vendor\bin\phpunit --failed-tests
```

### Run Tests dalam Random Order
```powershell
vendor\bin\phpunit --random-order
```
**Untuk memastikan tests tidak bergantung order**

---

## 📁 SAVING & VIEWING REPORTS

### Generate Multiple Formats Sekaligus
```powershell
vendor\bin\phpunit tests/Unit/ `
  --testdox-html=reports/testdox.html `
  --coverage-html=reports/coverage `
  --log-junit=reports/junit.xml
```

### View HTML Report di Browser (Windows)
```powershell
# Buka coverage report
start reports/coverage/index.html

# Buka testdox report
start reports/testdox.html
```

### Convert Report ke PDF
```powershell
# Generate HTML dulu
vendor\bin\phpunit tests/Unit/ --testdox-html=reports/report.html

# Then convert HTML to PDF using external tool
# (contoh: menggunakan wkhtmltopdf)
wkhtmltopdf reports/report.html reports/report.pdf
```

---

## 🎯 BEFORE & AFTER - COMPARISON COMMANDS

### Jalankan Test untuk Verifikasi Before State
```powershell
# Backup RefreshDatabase trait dulu
# Jalankan test
vendor\bin\phpunit tests/Unit/Services/IkmServiceTest.php

# Hasil: Akan ada 3 errors (SQLSTATE database errors)
```

### Jalankan Test Setelah Fix
```powershell
# Pastikan RefreshDatabase trait sudah ditambah
vendor\bin\phpunit tests/Unit/Services/IkmServiceTest.php

# Hasil: 13 tests, all passed ✅
```

### Compare dengan Full Suite
```powershell
# Jalankan full suite untuk lihat improvement
vendor\bin\phpunit tests/Unit/ -v > reports/after-fix-results.txt

# Bandingkan dengan before:
# Before: 164 passed, 1 failed
# After: 164 passed, 1 failed (IkmService errors fixed!)
```

---

## 🛠️ USEFUL DEBUG COMMANDS

### Run Single Test dengan Full Stack Trace
```powershell
vendor\bin\phpunit tests/Unit/Services/IkmServiceTest.php::test_hitung_ikm_returns_float -v
```

### Show Print Statements dari Test
```powershell
vendor\bin\phpunit tests/Unit/Services/IkmServiceTest.php --display-incomplete
```

### Debug Mode (Show All Output)
```powershell
vendor\bin\phpunit tests/Unit/Services/IkmServiceTest.php --display-incomplete --verbose
```

### List semua Test yang Ada
```powershell
vendor\bin\phpunit tests/Unit/ --list-tests
```

### Count Total Tests
```powershell
vendor\bin\phpunit tests/Unit/ --list-tests | wc -l
```

---

## 💾 STORING & ARCHIVING REPORTS

### Create Timestamped Report
```powershell
$timestamp = Get-Date -Format "yyyy-MM-dd_HH-mm-ss"
vendor\bin\phpunit tests/Unit/ --testdox-html="reports/report_$timestamp.html"
```

### Archive Old Reports
```powershell
$old_reports = Get-ChildItem reports/ -Filter "*.html" -Exclude "*latest*"
$old_reports | Move-Item -Destination reports/archive/
```

### Create Summary Report
```powershell
@"
Test Report Generated: $(Get-Date)
Total Tests: 165
Status: 99.4% Pass Rate
Coverage: Excellent

Details: See reports/testdox.html
$" | Out-File -Encoding UTF8 reports/summary.txt
```

---

## 📋 RECOMMENDED WORKFLOW

### Setiap Kali Develop/Test:

```powershell
# 1. Quick check
vendor\bin\phpunit tests/Unit/Models/ -q

# 2. Full test dengan detail
vendor\bin\phpunit tests/Unit/ -v

# 3. Generate reports
vendor\bin\phpunit tests/Unit/ `
  --testdox-html=reports/latest-testdox.html `
  --coverage-html=reports/latest-coverage

# 4. View results
start reports/latest-testdox.html
```

### Untuk Code Review:

```powershell
# Generate comprehensive report
vendor\bin\phpunit tests/Unit/ `
  --testdox-html=reports/code-review.html `
  --coverage-html=reports/coverage `
  --log-junit=reports/junit.xml `
  -v > reports/detailed-output.txt

# Then share the HTML reports
```

### Sebelum Commit:

```powershell
# Ensure all tests pass
vendor\bin\phpunit tests/Unit/ --stop-on-failure

# Generate final report
vendor\bin\phpunit tests/Unit/ --testdox-html=reports/commit-report-$(Get-Date -Format yyyy-MM-dd).html
```

---

## 🔗 USEFUL ALIASES (Optional - Add to PowerShell Profile)

Add ke `$PROFILE` untuk shortcut:

```powershell
function test:all {
    vendor\bin\phpunit tests/Unit/
}

function test:verbose {
    vendor\bin\phpunit tests/Unit/ -v
}

function test:coverage {
    vendor\bin\phpunit --coverage-html=reports/coverage
    start reports/coverage/index.html
}

function test:report {
    $timestamp = Get-Date -Format "yyyy-MM-dd_HH-mm-ss"
    vendor\bin\phpunit tests/Unit/ --testdox-html="reports/report_$timestamp.html"
    start "reports/report_$timestamp.html"
}

function test:quick {
    vendor\bin\phpunit tests/Unit/ -q
}

# Usage: test:all, test:verbose, test:coverage, etc.
```

---

## 📌 MOST IMPORTANT COMMANDS SUMMARY

| Task | Command |
|------|---------|
| **Sederhana** | `vendor\bin\phpunit tests/Unit/` |
| **Dengan Detail** | `vendor\bin\phpunit tests/Unit/ -v` |
| **HTML Coverage** | `vendor\bin\phpunit --coverage-html=reports/coverage` |
| **HTML TestDox** | `vendor\bin\phpunit tests/Unit/ --testdox-html=reports/testdox.html` |
| **Hanya 1 File** | `vendor\bin\phpunit tests/Unit/Services/IkmServiceTest.php` |
| **Hanya 1 Test** | `vendor\bin\phpunit --filter test_hitung_ikm_returns_float` |
| **View di Browser** | `start reports/coverage/index.html` |
| **Jalankan & Lihat** | `vendor\bin\phpunit tests/Unit/ && start reports/coverage/index.html` |

---

**Last Updated:** April 15, 2026  
**PHPUnit Version:** 11.5.48  
**Laravel Version:** 11.x

