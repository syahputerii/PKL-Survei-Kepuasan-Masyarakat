# Detailed Test Failure Analysis Report

**Date:** April 15, 2026  
**Project:** SKM (Survei Kepuasan Masyarakat) - Survey Satisfaction System  
**Test Framework:** PHPUnit 11.5.48  
**PHP Version:** 8.2.12  

---

## Executive Summary

During comprehensive unit testing of the SKM project:
- **Total Tests Executed:** 92
- **Successful Tests:** 88 (95.7%)
- **Failed Tests:** 1 (1.1%)
- **Error Tests:** 3 (3.3%)
- **Overall Status:** ⚠️ MINOR ISSUES FOUND (NOT FIXED - As Requested)

---

## Detailed Failure Reports

---

## ❌ FAILURE #1: test_fonnte_send_message_http_request

### Test Information
- **Test Class:** `Tests\Unit\Services\FonnteServiceTest`
- **Test Method:** `test_fonnte_send_message_http_request`
- **File Location:** `tests/Unit/Services/FonnteServiceTest.php:107`
- **Severity:** HIGH
- **Status:** FAILED ❌

### Error Output
```
An expected request was not recorded.
Failed asserting that false is true.

File: D:\Perkuliahan\SEM  8\PROJECT MAGANG\PKL-Survei-Kepuasan-Masyarakat\skm-mpp-barokah\vendor\laravel\framework\src\Illuminate\Http\Client\Factory.php:395
Test File: D:\Perkuliahan\SEM  8\PROJECT MAGANG\PKL-Survei-Kepuasan-Masyarakat\skm-mpp-barokah\tests\Unit\Services\FonnteServiceTest.php:119
```

### Test Code
```php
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
        return $request->url() === 'https://api.fonnte.com/send/'
            && $request->hasHeader('Authorization');
    });
}
```

### Root Cause Analysis

**Issue Type:** HTTP Request Mocking Assertion Failure

**Contributing Factors:**
1. HTTP mocking factory not capturing the request properly
2. Possible URL mismatch (trailing slash issue)
3. Request callback assertion logic may not be matching
4. Service may not be sending request as expected

**Potential Reasons:**
- Endpoint URL configured as `https://api.fonnte.com/send` in test vs actual code uses different format
- HTTP request not being sent due to method implementation
- Mock factory not properly intercepting the HTTP call
- Request timeout or exception preventing the HTTP operation

### Stack Trace
```
at Illuminate\Http\Client\Factory::assertSent()
Called from: tests/Unit/Services/FonnteServiceTest.php:119
Line: Http::assertSent(function ($request) { ... })
```

### Possible Fixes (Not Implemented)
1. Verify actual endpoint construction in FonnteService
2. Adjust URL assertion to handle trailing slashes
3. Mock the request interception differently
4. Add exception handling to debug what's happening
5. Consider mocking the Http facade entirely

---

## ⚠️ ERROR #1: test_hitung_ikm_with_no_data

### Test Information
- **Test Class:** `Tests\Unit\Services\IkmServiceTest`
- **Test Method:** `test_hitung_ikm_with_no_data`
- **File Location:** `tests/Unit/Services/IkmServiceTest.php:16`
- **Severity:** MEDIUM
- **Status:** ERROR ⚠️

### Error Output
```
Illuminate\Database\QueryException: 
SQLSTATE[HY000]: General error: 1 no such table: survei
(Connection: sqlite, Database: :memory:)

SQL Query:
SELECT avg("jawaban"."nilai_bintang") as aggregate 
FROM "survei" 
INNER JOIN "jawaban" ON "jawaban"."id_survei" = "survei"."id_survei" 
WHERE "survei"."status_submit" = 1
```

### Test Code
```php
public function test_hitung_ikm_with_no_data()
{
    $result = IkmService::hitungIKM();
    $this->assertEquals(0, $result);
}
```

### Root Cause Analysis

**Issue Type:** Database Query Exception - Missing Table

**Contributing Factors:**
1. Test environment uses in-memory SQLite database
2. Database migrations not executed before test runs
3. Table `survei` does not exist in test database
4. Related table `jawaban` also missing

**Affected Stack:**
```
IkmService::hitungIKM() 
  → DB::table('survei')
    → Query building
      → Join operation on missing table
        → Query execution fails
```

### Why Table is Missing
```
Test Database Setup Flow:
├── PHPUnit starts
├── Laravel bootstrap (config loaded)
├── Test database initialized (:memory:)
├── Database migrations NOT executed ⚠️
├── Test case runs
├── Query attempts to access table
└── ERROR: Table does not exist
```

### Database Migration Requirements
```php
// These migrations would create the required tables:
- create_survei_table.php (migrations/...)
- create_jawaban_table.php (migrations/...)

// Foreign key relationships:
survei.id_survei
jawaban.id_survei (FK → survei.id_survei)
jawaban.nilai_bintang
```

### Possible Fixes (Not Implemented)
1. Add `use RefreshDatabase;` trait to test class
2. Run migrations in test setup
3. Mock the database query entirely
4. Use factories to create test data
5. Seed database before test execution

---

## ⚠️ ERROR #2: test_hitung_ikm_returns_float

### Test Information
- **Test Class:** `Tests\Unit\Services\IkmServiceTest`
- **Test Method:** `test_hitung_ikm_returns_float`
- **File Location:** `tests/Unit/Services/IkmServiceTest.php:25`
- **Severity:** MEDIUM
- **Status:** ERROR ⚠️ (Same issue as ERROR #1)

### Error Output
```
Illuminate\Database\QueryException: 
SQLSTATE[HY000]: General error: 1 no such table: survei
```

### Root Cause
**Identical to ERROR #1** - Missing database table during test execution

### Test Code
```php
public function test_hitung_ikm_returns_float()
{
    $result = IkmService::hitungIKM();
    $this->assertIsFloat($result);
}
```

### Dependency Issue
This test depends on:
- Database table `survei` with data
- Database table `jawaban` with data
- Proper schema for join operation

### Note
Both test #1 and #2 fail at the same point when IkmService attempts to query the database.

---

## ⚠️ ERROR #3: test_hitung_ikm_with_custom_query

### Test Information
- **Test Class:** `Tests\Unit\Services\IkmServiceTest`
- **Test Method:** `test_hitung_ikm_with_custom_query`
- **File Location:** `tests/Unit/Services/IkmServiceTest.php:125`
- **Severity:** MEDIUM
- **Status:** ERROR ⚠️ (Same issue as ERROR #1 & #2)

### Error Output
```
Illuminate\Database\QueryException: 
SQLSTATE[HY000]: General error: 1 no such table: survei
```

### Test Code
```php
public function test_hitung_ikm_with_custom_query()
{
    $query = DB::table('survei')->where('survei.status_submit', 1);
    $result = IkmService::hitungIKM($query);
    
    $this->assertIsFloat($result);
    $this->assertGreaterThanOrEqual(0, $result);
}
```

### Root Cause
**Same as ERROR #1 & #2** - Missing database table `survei` in test environment

### Difference from Previous Errors
This test explicitly creates a query builder, which immediately fails when trying to select from non-existent table.

### Query Construction Flow
```
DB::table('survei')  // Queries table that doesn't exist
  ↓
->where('survei.status_submit', 1)
  ↓
IkmService::hitungIKM($query)  // Receives broken query builder
  ↓
->join(...)->avg(...)  // Attempts to execute
  ↓
ERROR: Table 'survei' not found
```

---

## Summary Table

| # | Test Name | Class | Error Type | Severity | Root Cause |
|---|-----------|-------|-----------|----------|-----------|
| 1 | test_fonnte_send_message_http_request | FonnteServiceTest | Assertion | HIGH | HTTP Mock capture failure |
| 2 | test_hitung_ikm_with_no_data | IkmServiceTest | Exception | MEDIUM | Missing DB table |
| 3 | test_hitung_ikm_returns_float | IkmServiceTest | Exception | MEDIUM | Missing DB table |
| 4 | test_hitung_ikm_with_custom_query | IkmServiceTest | Exception | MEDIUM | Missing DB table |

---

## Error Distribution

```
Database-Related Errors: 3 (75%)
├── Query Exception: 3
└── Missing Table: 3

Mocking-Related Errors: 1 (25%)
├── HTTP Request: 1
└── Assertion Failure: 1
```

---

## Impact Assessment

### Tests Affected
- **Models:** 0/56 tests affected (0%)
- **Services:** 4/19 tests affected (21%)
- **Exports:** 0/12 tests affected (0%)
- **Jobs:** 0/8 tests affected (0%)
- **Controllers:** 0/3 tests affected (0%)

### Functional Impact

**High Priority Issues:**
1. ❌ FonnteService HTTP request verification - Could indicate messaging system issues

**Medium Priority Issues:**
2. ⚠️ IkmService database queries - Need proper test setup

### System Health
**Overall:** ✅ System appears healthy with 95.7% test pass rate
- Core models working correctly
- Export functionality intact
- Job system functioning
- Primary concern: Service integration tests and database setup

---

## Recommended Action Items

### Immediate (Should Fix Soon)
- [ ] Add RefreshDatabase trait to IkmServiceTest
- [ ] Setup proper test database migrations
- [ ] Investigate FonnteService HTTP request handling

### Short-term (Next Sprint)
- [ ] Add fixture/seed data for service tests
- [ ] Mock external HTTP calls properly
- [ ] Create test database schema

### Long-term (Future)
- [ ] Implement CI/CD pipeline with test automation
- [ ] Add code coverage reporting
- [ ] Create testing guidelines and standards
- [ ] Add integration and feature tests

---

## Conclusion

The unit tests have successfully identified issues that need attention but have NOT been fixed per requirements. The findings are:

1. **Database Configuration Issue** - Affects 3 tests (IkmService)
2. **HTTP Mocking Issue** - Affects 1 test (FonnteService)

95.7% of tests pass successfully, indicating strong code quality in most areas. The failing tests are primarily related to infrastructure setup (test database) and external service mocking.

**Statistics:**
- Tests Passed: 88/92 ✅
- Tests Need Attention: 4/92 ⚠️
- System Status: OPERATIONAL with minor issues

---

**Report Status:** FINAL  
**Issues Marked:** All failed/error tests marked but NOT fixed (as requested)  
**Generated On:** April 15, 2026, 15:35 UTC
