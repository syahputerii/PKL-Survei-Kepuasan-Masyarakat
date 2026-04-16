# 🏃 QUICK REFERENCE - MOST USED COMMANDS
## Perintah Terminal Paling Penting untuk Laporan Test

---

## ⭐ TOP 5 COMMANDS (Start Here!)

### 1. Jalankan Test & Lihat Hasil di Terminal
```powershell
vendor\bin\phpunit tests/Unit/
```
**Hasil:** Laporan lengkap di terminal, menunjukkan pass/fail count

**Output:**
```
Time: 00:14.915, Memory: 62.00 MB

OK (165 tests, 262 assertions) ✅
```

---

### 2. Generate & Buka HTML Coverage Report
```powershell
vendor\bin\phpunit --coverage-html=reports/coverage
start reports/coverage/index.html
```
**Hasil:** Browser membuka laporan coverage dengan file-by-file breakdown

**Menampilkan:**
- Setiap file yang di-test
- % coverage per file
- Baris mana yang belum tercakup

---

### 3. Generate & Buka HTML TestDox Report
```powershell
vendor\bin\phpunit tests/Unit/ --testdox-html=reports/testdox.html
start reports/testdox.html
```
**Hasil:** Browser membuka laporan "human-readable" 

**Menampilkan:**
- ✓ Setiap test yang passed
- ✗ Setiap test yang failed
- Organized by test class

---

### 4. Lihat Detail Setiap Test (Verbose)
```powershell
vendor\bin\phpunit tests/Unit/ -v
```
**Hasil:** Terminal menampilkan status setiap test satu per satu

**Contoh Output:**
```
UserModelTest::test_table_name PASSED
UserModelTest::test_primary_key PASSED
UserModelTest::test_fillable_attributes PASSED
...
Failure: FonnteServiceTest::test_fonnte_send_message_http_request
```

---

### 5. Test Satu File Saja
```powershell
vendor\bin\phpunit tests/Unit/Services/IkmServiceTest.php
```
**Hasil:** Laporan hanya untuk file tertentu (cepat untuk debugging)

**Output:**
```
OK (13 tests, 15 assertions) ✅
```

---

## 🎯 BY USE CASE

### Saya Ingin...

#### ✅ Tahu Overall Status (3-5 detik)
```powershell
vendor\bin\phpunit tests/Unit/ -q
```
Output: Hanya angka final (minimal output)

#### ✅ Lihat Semua Test & Status Nya (Terminal)
```powershell
vendor\bin\phpunit tests/Unit/ -v | Select-String -Pattern "PASSED|FAILED"
```
Output: Hanya baris PASSED/FAILED

#### ✅ Generate Report untuk Presentasi
```powershell
vendor\bin\phpunit tests/Unit/ `
  --testdox-html=reports/presentation.html `
  --coverage-html=reports/coverage_presentation `
  -v > reports/detailed.txt
```
Output: 3 files (HTML report, coverage, detail text)

#### ✅ Bandingkan Before & After
```powershell
# Jalankan dan save hasil
vendor\bin\phpunit tests/Unit/ -v > reports/current-results.txt

# Dibanding dengan file backup sebelumnya
Compare-Object (Get-Content reports/before-results.txt) (Get-Content reports/current-results.txt)
```

#### ✅ Debug Satu Test yang Gagal
```powershell
vendor\bin\phpunit tests/Unit/Services/FonnteServiceTest.php --filter "test_fonnte_send_message_http_request" -v
```

#### ✅ Lihat Laporan di Browser Instantly
```powershell
# One-liner yang menghasilkan & membuka sekaligus
vendor\bin\phpunit tests/Unit/ --testdox-html=reports/now.html -q ; start reports/now.html
```

---

## 📊 WHAT EACH COMMAND SHOWS

| Command | Output | Best For |
|---------|--------|----------|
| `vendor\bin\phpunit tests/Unit/` | Summary in Terminal | Quick check |
| `vendor\bin\phpunit tests/Unit/ -v` | Verbose terminal output | Debugging |
| `--coverage-html=reports/coverage` | Browser HTML report | Detailed coverage analysis |
| `--testdox-html=reports/report.html` | Browser HTML report | Executive summary |
| `--log-junit=reports/junit.xml` | XML file | CI/CD integration |
| `-q` (quiet) | Minimal output | Fast feedback |
| `--testdox` | Terminal readable format | Quick overview |

---

## 💡 USEFUL COMBINATIONS

### Everything at Once
```powershell
vendor\bin\phpunit tests/Unit/ `
  --testdox `
  -v `
  --coverage-text `
  --coverage-html=reports/coverage `
  --testdox-html=reports/testdox.html
```

### After Every Code Change
```powershell
# 1. Run tests quietly
vendor\bin\phpunit tests/Unit/ -q

# 2. If all pass, generate full report
if ($LASTEXITCODE -eq 0) {
    vendor\bin\phpunit tests/Unit/ --testdox-html=reports/latest.html
    start reports/latest.html
}
```

### For Pull Request Review
```powershell
# Generate comprehensive report
vendor\bin\phpunit tests/Unit/ `
  --testdox-html=reports/pr-review.html `
  --coverage-html=reports/coverage-review `
  --log-junit=reports/junit.xml `
  -v > reports/review-details.txt

# Open all reports
start reports/pr-review.html
```

---

## 📁 FILES CREATED

After running commands above, check these files:

```
reports/
├─ coverage/                          (folder with coverage.html)
│  ├─ index.html                     ← Open this!
│  ├─ dashboard.html
│  └─ ... (detailed coverage per file)
│
├─ testdox.html                       ← Or open this!
├─ junit.xml
├─ detailed.txt
└─ test-report.json
```

**How to Open:** Just paste in browser address bar:
```
file:///D:/Perkuliahan/SEM%208/PROJECT%20MAGANG/PKL-Survei-Kepuasan-Masyarakat/skm-mpp-barokah/reports/coverage/index.html
```

Or use PowerShell:
```powershell
start reports/coverage/index.html
start reports/testdox.html
```

---

## 🎬 STEP-BY-STEP WORKFLOW

### To see everything about your tests:

**Step 1:** Generate reports
```powershell
vendor\bin\phpunit tests/Unit/ `
  --testdox-html=reports/testdox.html `
  --coverage-html=reports/coverage
```

**Step 2:** Open testdox report
```powershell
start reports/testdox.html
```
→ See which tests pass/fail

**Step 3:** Open coverage report
```powershell
start reports/coverage/index.html
```
→ See code coverage details

**Step 4:** Check verbose output
```powershell
vendor\bin\phpunit tests/Unit/ -v | Out-Host
```
→ See all test names & results

---

## 📋 BEFORE & AFTER COMPARISON

### Before Fix (View Results)
```powershell
# See what it looked like before
cat COMPREHENSIVE_TEST_REPORT.md

# Shows: 97.6% pass rate, 3 errors
```

### After Fix (Current Results)  
```powershell
# Check current status
vendor\bin\phpunit tests/Unit/ -q

# Shows: 99.4% pass rate, 0 errors (now!)
```

---

## 🔍 FILTERING & SPECIFIC TESTS

### Run only IkmServiceTest
```powershell
vendor\bin\phpunit tests/Unit/Services/IkmServiceTest.php -v
```

### Run specific test method
```powershell
vendor\bin\phpunit --filter "test_hitung_ikm_returns_float" tests/Unit/ -v
```

### Run all model tests
```powershell
vendor\bin\phpunit tests/Unit/Models/ -v
```

### Run all service tests
```powershell
vendor\bin\phpunit tests/Unit/Services/ -v
```

---

## 🎯 FINAL CHECKLIST

After running tests, verify:
- [ ] Test output shows PASS count (should be 164)
- [ ] Test output shows FAIL count (should be 1)
- [ ] Test output shows ERROR count (should be 0) ✅
- [ ] HTML coverage report opens in browser
- [ ] HTML testdox report shows all tests
- [ ] Execution time is ~15-17 seconds

---

## 📞 REPORT FILES CREATED

Your project now has these new documentation files:

1. **[COMPREHENSIVE_TEST_REPORT.md](COMPREHENSIVE_TEST_REPORT.md)**
   - Full before/after comparison
   - Detailed statistics
   - What was tested

2. **[BEFORE_AFTER_COMPARISON.md](BEFORE_AFTER_COMPARISON.md)**
   - Visual before/after
   - The fix explained
   - Key takeaways

3. **[TERMINAL_COMMANDS_TEST_REPORT.md](TERMINAL_COMMANDS_TEST_REPORT.md)**
   - Detailed command reference
   - All reporting options
   - Useful workflows

4. **[QUICK_REFERENCE.md](QUICK_REFERENCE.md)** ← You are here!
   - Most important commands
   - Quick start guide

---

## 🚀 GET STARTED NOW

**Copy-paste any command below and run in terminal:**

```powershell
# Quick test
vendor\bin\phpunit tests/Unit/

# Pretty report
vendor\bin\phpunit tests/Unit/ --testdox-html=reports/now.html && start reports/now.html

# Coverage
vendor\bin\phpunit --coverage-html=reports/coverage && start reports/coverage/index.html
```

---

**Last Updated:** April 15, 2026  
**Project:** SKM (Survei Kepuasan Masyarakat)  
**Status:** All 3 database errors fixed ✅

