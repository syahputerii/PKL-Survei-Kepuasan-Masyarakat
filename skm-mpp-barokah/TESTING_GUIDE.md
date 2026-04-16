# Unit Testing Guide - SKM (Survei Kepuasan Masyarakat) Project

## Overview

This project includes comprehensive unit tests for all major modules. This guide explains how to run, interpret, and maintain the tests.

---

## Quick Start

### Run All Unit Tests
```bash
cd skm-mpp-barokah
vendor\bin\phpunit tests/Unit/
```

### Run Tests by Category
```bash
# Models only
vendor\bin\phpunit tests/Unit/Models/

# Services only
vendor\bin\phpunit tests/Unit/Services/

# Exports only
vendor\bin\phpunit tests/Unit/Exports/

# Jobs only
vendor\bin\phpunit tests/Unit/Jobs/

# Controllers only
vendor\bin\phpunit tests/Unit/Controllers/
```

### Run Specific Test File
```bash
vendor\bin\phpunit tests/Unit/Models/UserModelTest.php
vendor\bin\phpunit tests/Unit/Services/IkmServiceTest.php
```

### Run Specific Test Method
```bash
vendor\bin\phpunit tests/Unit/Services/IkmServiceTest.php --filter test_kategori_mutu_grade_a
```

---

## Test Structure

```
tests/
├── Unit/                          # Unit tests directory
│   ├── Models/                    # Model tests (56 total)
│   │   ├── UserModelTest.php      # User model (6 tests)
│   │   ├── AdminModelTest.php     # Admin model (10 tests)
│   │   ├── InstansiModelTest.php  # Institution model (7 tests)
│   │   ├── LayananModelTest.php   # Service model (6 tests)
│   │   ├── PenerimaSurveiModelTest.php  # Survey recipient (19 tests)
│   │   └── DraftSurveiModelTest.php     # Draft survey (8 tests)
│   │
│   ├── Services/                  # Service tests (19 total)
│   │   ├── IkmServiceTest.php     # IKM calculation (12 tests)
│   │   └── FonnteServiceTest.php  # WhatsApp messaging (7 tests)
│   │
│   ├── Exports/                   # Export tests (12 total)
│   │   ├── LaporanExportTest.php  # Report export (5 tests)
│   │   └── BaseArraySheetExportTest.php  # Base export (7 tests)
│   │
│   ├── Jobs/                      # Queue job tests (8 total)
│   │   └── SendWhatsappJobTest.php  # WhatsApp job (8 tests)
│   │
│   └── Controllers/               # Controller tests (3 total)
│       └── LoginControllerTest.php  # Login controller (3 tests)
│
├── Feature/                       # Feature tests (placeholder)
│   └── (Future feature tests)
│
├── TestCase.php                   # Base test case class
└── CreatesApplication.php         # Application factory
```

---

## What's Being Tested

### 1. Models (56 tests) ✅
Tests for database models including:
- Table names, primary keys, relationships
- Fillable/guarded attributes
- Model methods and scopes
- Data casting and timestamps

**Classes Tested:**
- `App\Models\User`
- `App\Models\Admin`
- `App\Models\Instansi`
- `App\Models\Layanan`
- `App\Models\PenerimaSurvei`
- `App\Models\DraftSurvei`

### 2. Services (19 tests) ⚠️
Tests for business logic services:
- IKM calculation and rating system
- WhatsApp messaging integration
- Configuration validation
- Error handling

**Classes Tested:**
- `App\Services\IkmService`
- `App\Services\FonnteService`

**Known Issues:**
- 3 IkmService tests fail due to missing database tables (not fixed)
- 1 FonnteService test fails due to HTTP mocking issue (not fixed)

### 3. Exports (12 tests) ✅
Tests for Excel export functionality:
- Data transformation
- Heading generation
- Multiple sheet support
- Missing data handling

**Classes Tested:**
- `App\Exports\LaporanExport`
- `App\Exports\BaseArraySheetExport`

### 4. Jobs (8 tests) ✅
Tests for queue jobs:
- Job instantiation
- Configuration
- Backoff strategies
- Retry attempts

**Classes Tested:**
- `App\Jobs\SendWhatsappJob`

### 5. Controllers (3 tests) ⚠️
Minimal controller tests:
- Property verification
- Method existence

**Classes Tested:**
- `App\Http\Controllers\Auth\LoginController`

---

## Test Results

### Current Status (As of April 15, 2026)

```
Total Tests: 92
├── Passed:  88 (95.7%) ✅
├── Failed:   1 (1.1%)  ❌
└── Errors:   3 (3.3%)  ⚠️

Total Assertions: 181
Execution Time: 27.273 seconds
Memory Usage: 48.00 MB
```

### Breakdown by Category

| Category | Total | Passed | Failed | Errors | Pass Rate |
|----------|-------|--------|--------|--------|-----------|
| Models | 56 | 56 | 0 | 0 | 100% ✅ |
| Services | 19 | 16 | 1 | 3 | 84.2% |
| Exports | 12 | 12 | 0 | 0 | 100% ✅ |
| Jobs | 8 | 8 | 0 | 0 | 100% ✅ |
| Controllers | 3 | 3 | 0 | 0 | 100% ✅ |

---

## Failed/Error Tests (NOT FIXED - As Per Requirements)

### FAILED Test (1)
1. **test_fonnte_send_message_http_request** (FonnteServiceTest)
   - Issue: HTTP request mocking assertion failure
   - Details: See DETAILED_TEST_FAILURE_REPORT.md

### ERROR Tests (3)
1. **test_hitung_ikm_with_no_data** (IkmServiceTest)
   - Issue: Table 'survei' does not exist
   - Reason: Database migrations not executed in test environment

2. **test_hitung_ikm_returns_float** (IkmServiceTest)
   - Issue: Table 'survei' does not exist
   - Reason: Database migrations not executed in test environment

3. **test_hitung_ikm_with_custom_query** (IkmServiceTest)
   - Issue: Table 'survei' does not exist
   - Reason: Database migrations not executed in test environment

**Note:** These issues have been documented but NOT fixed, as per project requirements.

---

## Understanding Test Output

### Success Example
```
PHPUnit 11.5.48 by Sebastian Bergmann and contributors.

....>..IFEF..IEEF.
65 / 89 ( 73%)

Time: 00:27.273, Memory: 48.00 MB

FAILURES/ERRORS

[Error details...]

Tests: 89, Assertions: 181, Errors: 3, Failures: 1.
```

### Symbols
- `.` = Pass
- `F` = Fail
- `E` = Error
- `I` = Incomplete
- `R` = Risky
- `S` = Skipped

---

## Writing New Tests

### Basic Test Template
```php
<?php

namespace Tests\Unit\Models;

use App\Models\YourModel;
use Tests\TestCase;

class YourModelTest extends TestCase
{
    /**
     * Test something about the model
     */
    public function test_model_property()
    {
        $model = new YourModel();
        
        $this->assertEquals('expected_value', $model->property);
    }
}
```

### Common Assertions
```php
// Equality
$this->assertEquals($expected, $actual);
$this->assertNotEquals($unexpected, $actual);

// Type checks
$this->assertIsArray($value);
$this->assertIsString($value);
$this->assertIsFloat($value);
$this->assertIntinstance($object, ClassName::class);

// Truth values
$this->assertTrue($condition);
$this->assertFalse($condition);
$this->assertNull($value);
$this->assertNotNull($value);

// Collections
$this->assertContains($item, $array);
$this->assertArrayHasKey('key', $array);
$this->assertCount(3, $array);

// Comparison
$this->assertGreaterThan(5, $value);
$this->assertLessThan(10, $value);
$this->assertGreaterThanOrEqual(5, $value);
```

---

## Configuration

### PHPUnit Configuration
File: `phpunit.xml`

```xml
<php>
    <env name="APP_ENV" value="testing"/>
    <env name="DB_CONNECTION" value="sqlite"/>
    <env name="DB_DATABASE" value=":memory:"/>
    <!-- Other configurations -->
</php>
```

### Database Testing
For tests requiring database:
```php
<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class YourTest extends TestCase
{
    use RefreshDatabase; // Auto-migrates database before each test
    
    public function test_database_operation()
    {
        // Database is fresh for this test
    }
}
```

---

## Debugging Tests

### Verbose Output
```bash
vendor\bin\phpunit tests/Unit/ --verbose
```

### Print Debug Info
```php
$this->dump($variable);
$this->dd($variable); // Exits after dump
```

### Run Specific Test with Debug
```bash
vendor\bin\phpunit tests/Unit/Services/IkmServiceTest.php --filter test_kategori_mutu_grade_a -v
```

---

## Best Practices

### DO ✅
- Write one assertion per test when possible
- Use descriptive test names
- Keep tests isolated and independent
- Use setUp() for common initialization
- Mock external dependencies
- Test both success and error cases

### DON'T ❌
- Create dependencies between tests
- Test implementation details
- Use real external services
- Leave database in dirty state
- Write overly complex test logic
- Ignore test failures

---

## Common Issues & Solutions

### Issue: "Table 'xxx' does not exist"
**Solution:** Add `use RefreshDatabase;` trait to test class

### Issue: "Mock not working"
**Solution:** Check mock is called before assertion

### Issue: "Test hangs"
**Solution:** Set timeout in phpunit.xml

```xml
<php>
    <ini name="max_execution_time" value="30"/>
</php>
```

---

## Continuous Integration

### GitHub Actions Example
```yaml
name: Tests
on: [push, pull_request]

jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      - uses: php-actions/composer@v6
      - run: vendor/bin/phpunit tests/Unit/
```

---

## Reports Generated

1. **UNIT_TEST_REPORT.md**
   - Comprehensive test results
   - Pass/fail summary
   - Error details

2. **TEST_EXECUTION_SUMMARY.md**
   - Execution statistics
   - Issue analysis
   - Recommendations

3. **DETAILED_TEST_FAILURE_REPORT.md**
   - Detailed failure analysis
   - Root cause investigation
   - Stack traces

---

## Contact & Support

For test-related issues:
1. Check DETAILED_TEST_FAILURE_REPORT.md
2. Review corresponding test file
3. Check application code
4. Enable verbose logging

---

## References

- [PHPUnit Documentation](https://phpunit.de/)
- [Laravel Testing Documentation](https://laravel.com/docs/testing)
- [Best Practices](https://phpunit.de/manual/10.5/en/appendixes.best-practices.html)

---

**Last Updated:** April 15, 2026  
**Total Test Files:** 11  
**Total Tests:** 92  
**Framework:** PHPUnit 11.5.48
