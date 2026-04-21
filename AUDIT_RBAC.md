# AUDIT RBAC - FASE 2 BASELINE

**Tanggal**: 19 April 2026  
**Status**: PRE-IMPLEMENTATION ANALYSIS  
**Tujuan**: Identifikasi celah keamanan dan inconsistency authorization

---

## 📋 ROLE STRUCTURE

```
pemilik   = Admin penuh, kelola semua resources
kasir     = Kelola transaksi, lihat laporan
teknisi   = Hanya lihat transaksi (read-only dari view-only)
```

| Role | Users | Services | Finance | Transactions | Dashboard |
|------|-------|----------|---------|--------------|-----------|
| **pemilik** | ✅ CRUD | ✅ CRUD | ✅ View/Export | ✅ CRUD | ✅ Access |
| **kasir** | ❌ No | ❌ No | ✅ View | ✅ CRUD | ✅ Access |
| **teknisi** | ❌ No | ❌ No | ❌ No | ⚠️ READ ONLY | ❌ Redirect |

---

## 🔍 MIDDLEWARE STATUS

### ✅ Existing Middleware

#### 1. `CheckUserStatus` (app/Http/Middleware/CheckUserStatus.php)
- **Purpose**: Cek status akun aktif/nonaktif
- **Logic**: If `status_akun !== 'aktif'` → logout + redirect login
- **Applied**: global via `check.user.status` (auth group)
- **Status**: ✅ GOOD

#### 2. `CheckOwnerRole` (app/Http/Middleware/CheckOwnerRole.php)
- **Purpose**: Restrict akses ke pemilik only
- **Logic**: If `peran !== 'pemilik'` → abort 403
- **Applied**: NOT REGISTERED IN KERNEL (❌ UNUSED)
- **Status**: ⚠️ EXISTS BUT NOT HOOKED

---

## ⚠️ GATE/AUTHORIZATION STATUS

### Defined Gates (AuthServiceProvider.php)

```
✅ manage-settings → pemilik only
✅ manage-users → pemilik only  
✅ view-reports → pemilik only
```

### **Problem**: Gates defined tapi:
- Tidak di-apply di semua controller
- Inconsistent application across endpoints
- No role-based access di finance/services endpoints

---

## 🚨 SECURITY GAPS FOUND

### CRITICAL GAPS

| Endpoint | Route | Auth Check | Risk | Severity |
|----------|-------|------------|------|----------|
| **Services** | /services | ❌ NONE | Kasir/Teknisi bisa CRUD |  🔴 CRITICAL |
| /services/{id}/edit | ❌ NONE | Kasir/Teknisi bisa edit | 🔴 CRITICAL |
| /services/{id}/delete | ❌ NONE | Kasir/Teknisi bisa delete | 🔴 CRITICAL |
| **Finance** | /finances | ❌ NONE | Teknisi bisa view | 🟠 HIGH |
| /finances/export | ❌ NONE | Teknisi bisa export data | 🟠 HIGH |
| /finances/summary | ❌ NONE | Teknisi bisa view | 🟠 HIGH |
| **Transactions** | /transactions (listing) | ⚠️ PARTIAL | Teknisi ada akses | 🟡 MEDIUM |
| /transactions/{id}/edit | ⚠️ PARTIAL | Teknisi bisa edit | 🟡 MEDIUM |
| /transactions/{id}/delete | ⚠️ PARTIAL | Teknisi bisa delete | 🟡 MEDIUM |
| **Users** | /users | ✅ GATE | Tapi via constructor middleware (hard to test) | 🟡 MEDIUM |

### Controller-Level Authorization

```
UserManagementController
├─ ✅ __construct() → Gate::denies('manage-users') check
├─ ✅ All methods protected
└─ Status: ✅ GOOD

ServiceController (❌ NO CHECKS)
├─ index()  → ❌ UNPROTECTED
├─ create() → ❌ UNPROTECTED
├─ store()  → ❌ UNPROTECTED
├─ edit()   → ❌ UNPROTECTED
├─ update() → ❌ UNPROTECTED
└─ destroy() → ❌ UNPROTECTED

FinanceController (❌ NO CHECKS)
├─ index()  → ❌ UNPROTECTED
├─ summary() → ❌ UNPROTECTED
├─ export() → ❌ UNPROTECTED
└─ Status: ⚠️ HIGH RISK

TransactionController (⚠️ PARTIAL)
├─ index()   → ❌ UNPROTECTED (teknisi bisa list semua)
├─ store()   → ✅ Check: canCreateTransactions()
├─ show()    → ❌ UNPROTECTED
├─ edit()    → ❌ UNPROTECTED
├─ update()  → ✅ Check: canCreateTransactions()
├─ destroy() → ❌ UNPROTECTED
└─ sendTelegramNotificationMulti() → ❌ UNPROTECTED (bisa bypass)
```

---

## 🎯 AUTHORIZATION PATTERNS

### Pattern 1: Manual Check in Each Method (⚠️ Inconsistent)
```php
// TransactionController::store()
if (!Auth::user()->canCreateTransactions()) {
    abort(403, 'Only pemilik and kasir...');
}
```
**Problem**: Harus di-repeat di setiap method → duplikasi code

### Pattern 2: Constructor Middleware (✅ Consistent)
```php
// UserManagementController::__construct()
$this->middleware(function ($request, $next) {
    if (Gate::denies('manage-users')) {
        abort(403, '...');
    }
    return $next($request);
});
```
**Good**: Automatic untuk semua method, tapi hard to test individual methods

### Pattern 3: Authorize via Model Policy (❌ NOT USED)
```php
// Not implemented yet
$this->authorize('update', $transaction);
```
**NOT USED di project**

---

## 📊 CONSISTENCY MATRIX

| Aspect | Current | Target | Gap |
|--------|---------|--------|-----|
| **Middleware Registration** | Partial | Full | Need to hook CheckOwnerRole |
| **Gate Definition** | 3 gates | +6 more needed | Need CRUD gates per resource |
| **Policy Classes** | 0 | 4 needed | Need Transaction, Service, Finance policies |
| **Controller Checks** | Inconsistent | Consistent | Standardize via middleware/policy |
| **Route Protection** | Ad-hoc | Systematic | Need route group middleware |
| **Test Coverage** | 0% auth tests | 100% auth tests | Add feature tests for each role |

---

## 🛠️ RECOMMENDED FIXES

### PHASE 2A: Middleware & Route Protection
1. ✅ Register `CheckOwnerRole` middleware in Kernel
2. Add HTTP middleware classes:
   - `CheckKasir` → pemilik + kasir only
   - `CheckPemilik` → pemilik only
3. Apply middleware ke routes via groups

### PHASE 2B: Gates & Policies
1. Add 6 new gates:
   - view-services, manage-services
   - view-finances, manage-finances
   - view-transactions, manage-transactions
2. Create 4 Policy classes (Transaction, Service, Finance, User)
3. Replace manual checks dengan formal policies

### PHASE 2C: Controller Standardization
1. ServiceController: Add authorization checks
2. FinanceController: Add authorization checks
3. TransactionController: Standardize checks
4. DashboardController: Already partial-good

### PHASE 2D: Route Protection
```php
// Current: all routes in auth group
Route::middleware(['auth', 'check.user.status'])->group(...)

// Target: add role-specific groups
Route::middleware(['auth', 'check.user.status', 'role:pemilik'])->group(...)
Route::middleware(['auth', 'check.user.status', 'role:kasir,pemilik'])->group(...)
```

### PHASE 2E: Testing
- Add 15+ feature tests for authorization
- Test each endpoint per role
- Test denied access for unauthorized roles

---

## 📝 ACTIONABLE CHECKLIST

- [ ] Register CheckOwnerRole middleware
- [ ] Create role-based middleware classes
- [ ] Add gates for CRUD operations
- [ ] Create Policy classes for resources
- [ ] Refactor ServiceController with auth
- [ ] Refactor FinanceController with auth
- [ ] Standardize TransactionController auth
- [ ] Update routes with middleware protection
- [ ] Add authorization feature tests
- [ ] Document role-permission matrix
- [ ] Test all endpoints per role

---

## 🎬 NEXT STEP

Run: `php artisan audit:rbac` (to be created) to verify implementation.

