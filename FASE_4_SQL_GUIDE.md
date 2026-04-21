# FASE 4 - SQL Lanjutan Guide

## 🎯 Objek Database Dibuat
```
✅ VIEW: v_transaction_summary (JOIN 4 tables)
✅ SP: sp_create_transaction (with ROLLBACK)
✅ FUNCTION: fn_daily_revenue 
✅ TRIGGER: tr_auto_finance_log (auto debit)
```

## 📊 **Eloquent ORM vs Raw SQL Decision Matrix**

| Use Case | Eloquent | Raw SQL | Reason |
|----------|----------|---------|--------|
| **Simple CRUD** | ✅ | ❌ | Developer-friendly, relationships |
| **Complex JOIN (4+ tables)** | ❌ | ✅ | Performance + maintainability |
| **Stored Proc** | ❌ | ✅ | Server-side logic, transactions |
| **Reporting** | ❌ | ✅ | VIEW + aggregate functions |
| **Bulk Operations** | ❌ | ✅ | Raw INSERT/UPDATE faster |
| **Audit Logs** | ❌ | ✅ | TRIGGER auto-maintain |

## 🚀 **Laravel Integration Examples**

### 1. VIEW Usage (FinanceController)
```php
public function index()
{
    $summary = DB::select('SELECT * FROM v_transaction_summary WHERE status_pekerjaan = ?', ['ready']);
    // JOIN users, service, transaction_items AUTOMATIC
}
```

### 2. Stored Procedure
```php
list($id) = DB::select('CALL sp_create_transaction(?, ?, ?, ?, ?, ?, ?, ?)', [
    $nama, $wa, $item, 1, $total, $dibayar, $kasir->id, ''
]);
```

### 3. Stored Function
```php
$revenue = DB::select('SELECT fn_daily_revenue(?) as revenue', [$date])[0]->revenue;
```

### 4. DB::transaction() + Rollback
```php
DB::transaction(function () {
    // Safe transaction create
}, 3); // Retry 3x
```

## ⚡ **Performance Benefits**
```
Eloquent: N+1 → 20 queries
Raw VIEW: 1 query (JOIN optimized)
SP + TRIGGER: Zero app-side logic
```

**Production Ready!** 🚀

