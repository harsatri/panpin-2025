# FASE 2: RBAC BACKEND CONSISTENCY - IMPLEMENTATION PLAN

**Status**: PENDING START  
**Estimated Duration**: 5-7 development sessions  
**Dependencies**: FASE 1 ✅ COMPLETE  
**Blocking Issues**: 0  
**Critical Security Gaps**: 3

---

## 🎯 FASE 2 OBJECTIVE

Implement **konsisten RBAC backend** across all endpoints dengan:
- ✅ Standardized authorization patterns
- ✅ Role-based route protection
- ✅ Policy-based resource authorization
- ✅ 100% endpoint coverage
- ✅ Comprehensive test suite

---

## 📋 FASE 2 SUBTASKS

### 2.1 - Middleware Foundation (CRITICAL)
**Status**: PENDING  
**Est. Time**: 1 session

#### Checklist:
- [ ] Register `CheckOwnerRole` middleware in `app/Http/Kernel.php`
- [ ] Create `CheckKasir` middleware (pemilik + kasir only)
- [ ] Create `CheckPemilik` middleware (pemilik only)
- [ ] Add 'role:X' middleware support
- [ ] Test middleware chain with auth.php setup

**Files to Create/Modify:**
- `app/Http/Kernel.php` - Register middleware
- `app/Http/Middleware/CheckKasir.php` - NEW
- `app/Http/Middleware/CheckPemilik.php` - NEW

**Verification:**
```php
php artisan middleware:list
```

---

### 2.2 - Authorization Gates & Policies (HIGH)
**Status**: PENDING  
**Est. Time**: 1.5 sessions

#### Checklist:
- [ ] Add 6 new Gates to `AuthServiceProvider`:
  - `view-services` → kasir, pemilik
  - `manage-services` → pemilik
  - `view-finances` → pemilik
  - `manage-finances` → pemilik
  - `view-transactions` → kasir, pemilik, teknisi (read-only)
  - `manage-transactions` → kasir, pemilik
- [ ] Create Transaction Policy class
- [ ] Create Service Policy class
- [ ] Create Finance Policy class
- [ ] Create User Policy class (already partially exists)
- [ ] Define policies for: view, create, update, delete

**Files to Create/Modify:**
- `app/Providers/AuthServiceProvider.php` - Update gates
- `app/Policies/TransactionPolicy.php` - NEW
- `app/Policies/ServicePolicy.php` - NEW
- `app/Policies/FinancePolicy.php` - NEW
- `app/Policies/UserPolicy.php` - UPDATE if exists

**Verification:**
```php
php artisan list policy
Gate::guessPoliciesUsing(...);
```

---

### 2.3 - Route Protection Architecture (MEDIUM)
**Status**: PENDING  
**Est. Time**: 1.5 sessions

#### Checklist:
- [ ] Create route group: `web.pemilik` (pemilik only routes)
- [ ] Create route group: `web.kasir` (kasir + pemilik routes)
- [ ] Create route group: `web.teknisi` (teknisi + kasir + pemilik routes - read-only for teknisi)
- [ ] Reorganize routes/web.php with group middleware
- [ ] Add route:list for verification
- [ ] Cross-check against current 40 routes

**Files to Create/Modify:**
- `routes/web.php` - Restructure with middleware groups

**Route Grouping Target:**
```php
// Pemilik-only: users, user-management, settings
middleware(['auth', 'check.user.status', 'role:pemilik'])

// Kasir + Pemilik: services, transactions, products
middleware(['auth', 'check.user.status', 'role:kasir,pemilik'])

// All roles: profile, dashboard (with teknisi redirect)
middleware(['auth', 'check.user.status'])
```

**Verification:**
```bash
php artisan route:list --name=users
php artisan route:list --name=services
```

---

### 2.4 - Controller Authorization Standardization (CRITICAL)
**Status**: PENDING  
**Est. Time**: 2 sessions (largest refactor)

#### ServiceController Refactor (CRITICAL GAP)
```php
// CURRENT: ❌ NO AUTHORIZATION
class ServiceController {
    public function index() { ... }  // Anyone can see
}

// TARGET: ✅ AUTHORIZED
class ServiceController {
    public function index() {
        $this->authorize('view-services');
        ...
    }
}
```

**Checklist:**
- [ ] Add authorization check to ServiceController::index()
- [ ] Add authorization check to ServiceController::create()
- [ ] Add authorization check to ServiceController::store()
- [ ] Add authorization check to ServiceController::edit()
- [ ] Add authorization check to ServiceController::update()
- [ ] Add authorization check to ServiceController::destroy()
- [ ] Refactor to use Policy pattern: `$this->authorize('update', $service)`

**Files to Modify:**
- `app/Http/Controllers/ServiceController.php`

---

#### FinanceController Refactor (CRITICAL GAP)
```php
// CURRENT: ❌ NO AUTHORIZATION
class FinanceController {
    public function index() { ... }      // Teknisi shouldn't see!
    public function export() { ... }     // Teknisi shouldn't export!
}

// TARGET: ✅ AUTHORIZED (pemilik only)
class FinanceController {
    public function index() {
        Gate::authorize('view-finances');
        ...
    }
}
```

**Checklist:**
- [ ] Restrict FinanceController to pemilik only
- [ ] Add Gate check in constructor middleware
- [ ] Restrict summary(), report(), export(), index() endpoints
- [ ] Add clearCache() protection

**Files to Modify:**
- `app/Http/Controllers/FinanceController.php`

---

#### TransactionController Standardization (MEDIUM GAP)
```php
// CURRENT: ⚠️ PARTIAL - only store() + update() checked
class TransactionController {
    public function index() { ... }      // ⚠️ No check
    public function store() { ... }      // ✅ Has check
    public function destroy() { ... }    // ⚠️ No check
}

// TARGET: ✅ ALL METHODS CHECKED
class TransactionController {
    public function index() {
        Gate::authorize('view-transactions');
        ...
    }
}
```

**Checklist:**
- [ ] Standardize to Policy pattern for all methods
- [ ] Add index() authorization check
- [ ] Add show() authorization check
- [ ] Add edit() authorization check
- [ ] Add destroy() authorization check
- [ ] Refactor manual canCreateTransactions() calls
- [ ] Handle teknisi read-only access properly

**Files to Modify:**
- `app/Http/Controllers/TransactionController.php`

---

#### UserManagementController (Already Good)
```php
// ✅ Current implementation is OK, but verify:
- All methods protected by Gate::denies('manage-users')
- No bypass possible
```

**Checklist:**
- [ ] Verify constructor middleware applies to all methods
- [ ] No public methods exposed
- [ ] Add test for each action

**Files to Verify:**
- `app/Http/Controllers/UserManagementController.php`

---

#### DashboardController (Already Partial)
```php
// ⚠️ Current: Mixed approach - middleware + canAccessDashboard()
// Target: Standardize to one approach
```

**Checklist:**
- [ ] Keep middleware teknisi redirect (GOOD)
- [ ] Verify canAccessDashboard() used correctly
- [ ] Add getChartData() authorization check
- [ ] Test access per role

**Files to Verify:**
- `app/Http/Controllers/DashboardController.php`

---

### 2.5 - Testing Authorization (HIGH)
**Status**: PENDING  
**Est. Time**: 1.5 sessions

#### Test Coverage Needed:
```php
// Feature tests per role for each endpoint
tests/Feature/Authorization/
├── PemilikAuthorizationTest.php (20+ tests)
├── KasirAuthorizationTest.php (15+ tests)
├── TeknisiAuthorizationTest.php (15+ tests)
└── UnauthorizedAccessTest.php (10+ tests)
```

**Checklist:**
- [ ] Create PemilikAuthorizationTest (full CRUD access)
- [ ] Create KasirAuthorizationTest (transaction + service access)
- [ ] Create TeknisiAuthorizationTest (read-only transaction access)
- [ ] Create UnauthorizedAccessTest (deny unauthorized)
- [ ] Test 10 critical endpoints per test class
- [ ] Achieve 100% authorization code coverage

**Test Scenarios:**
```php
// Example per endpoint:
test('pemilik can view services')
test('kasir can view services')
test('teknisi cannot view services') // Deny
test('guest cannot view services')
```

**Files to Create:**
- `tests/Feature/Authorization/PemilikAuthorizationTest.php`
- `tests/Feature/Authorization/KasirAuthorizationTest.php`
- `tests/Feature/Authorization/TeknisiAuthorizationTest.php`
- `tests/Feature/Authorization/UnauthorizedAccessTest.php`

---

### 2.6 - Validation & Documentation (MEDIUM)
**Status**: PENDING  
**Est. Time**: 1 session

#### Checklist:
- [ ] Create RBAC_ARCHITECTURE.md documentation
- [ ] Create role-permission matrix table
- [ ] Document each middleware + gate + policy
- [ ] Create authorization troubleshooting guide
- [ ] Update AUDIT_RBAC.md with implementation results
- [ ] Add comments to complex authorization logic

**Files to Create/Modify:**
- `docs/RBAC_ARCHITECTURE.md` - NEW
- `AUDIT_RBAC.md` - UPDATE with completion status

---

## 📊 IMPLEMENTATION SEQUENCE

```
Week 1:
  Session 1 → 2.1 Middleware Foundation
  Session 2 → 2.2 Gates & Policies + 2.3 Route Protection

Week 2:
  Session 3-4 → 2.4 Controller Refactoring (ServiceController + FinanceController)
  Session 5 → 2.4 Controller Refactoring (TransactionController + Verification)

Week 3:
  Session 6-7 → 2.5 Authorization Testing
  Session 8 → 2.6 Documentation + Validation
```

---

## 🔗 DEPENDENCY CHAIN

```
1️⃣ Middleware Foundation
   ↓ (enables)
2️⃣ Route Protection Architecture
   ↓ (uses)
3️⃣ Gates & Policies
   ↓ (applied in)
4️⃣ Controller Standardization
   ↓ (verified by)
5️⃣ Authorization Testing
   ↓ (documented in)
6️⃣ RBAC Documentation
```

---

## ✅ SUCCESS CRITERIA

- [ ] All 40 routes protected by at least one authorization check
- [ ] All 5 controllers (users, services, finance, transactions, dashboard) use standardized pattern
- [ ] 0-critical security gaps remaining
- [ ] 80%+ test coverage for authorization logic
- [ ] All tests pass: `php artisan test tests/Feature/Authorization/`
- [ ] Code review: No manual authorization bypasses detected
- [ ] Documentation complete: `RBAC_ARCHITECTURE.md` published

---

## 🚀 READY TO START?

When ready:
1. Run `git status` - verify FASE 1 committed
2. Create feature branch: `git checkout -b fase-2-rbac`
3. Start with session 2.1 (Middleware Foundation)
4. Run tests after each change

---

**Last Updated**: 19 April 2026  
**Review Status**: PENDING START  
**Approval**: User review + approval before session 1

