# Code Review Checklist - Panpin 2025

## 🔒 Security
- [ ] **SQL Injection**: Query Builder/Eloquent → no raw SQL
- [ ] **Mass Assignment**: `$fillable` defined on all Models
- [ ] **CSRF Protection**: `@csrf` on all forms, `VerifyCsrfToken` middleware
- [ ] **Authorization**: `Gate::authorize()`, middleware, policy checks
- [ ] **File Upload**: MIME validation, size limits, storage permissions
- [ ] **Session Security**: `SESSION_SECURE_COOKIE=true` (prod)

## ✅ Input Validation
- [ ] **Form Requests**: Custom `FormRequest` classes or `$request->validate()`
- [ ] **File Validation**: MIME types, max size, image dimensions
- [ ] **Database Constraints**: NOT NULL, foreign keys, unique indexes
- [ ] **Sanitization**: `Purifier` for user content, `Str::limit()` for display

## 📝 Naming Convention
- [ ] **Controller**: `PascalCase` (`TransactionController`)
- [ ] **Model**: `PascalCase` (`Transaction`)
- [ ] **Method**: `camelCase` (`uploadPhoto()`)
- [ ] **Variable**: `camelCase` (`$transactionId`)
- [ ] **Database**: `snake_case` (`transaction_items`)
- [ ] **Route**: `kebab-case` (`transactions.photos.store`)

## 🛡️ Exception Handling
- [ ] **Global Handler**: `app/Exceptions/Handler.php` → custom pages
- [ ] **Controller**: `try-catch` + `abort(403)` or `redirect()->back()`
- [ ] **Validation**: Automatic `ValidationException` handling
- [ ] **Logging**: `Log::error()` with context
- [ ] **User-friendly**: Generic error pages, no stack traces (prod)

## 🎯 Authorization
- [ ] **Middleware**: `role:kasir,pemilik` on protected routes
- [ ] **Policies**: `UserPolicy` for resource access
- [ ] **Gates**: `Gate::define()` for complex logic
- [ ] **Model Scopes**: `scopeKasirOnly()`
- [ ] **Blade**: `@can()`, `@role()`

## 🧪 Test Coverage
- [ ] **Feature Tests**: HTTP requests, auth states
- [ ] **Unit Tests**: Business logic, services
- [ ] **Authorization**: All role combinations
- [ ] **Validation**: Success + failure cases
- [ ] **File Upload**: MIME, size, auth
- [ ] **Database**: Factory data → production-like

## 🚀 Performance
- [ ] **Eager Loading**: `with(['kasir', 'layanan'])`
- [ ] **Indexes**: Migration indexes on foreign keys
- [ ] **Pagination**: `paginate(10)`
- [ ] **Caching**: Dashboard stats, expensive queries
- [ ] **Queue**: Email, WhatsApp notifications

## 📚 Documentation
- [ ] **PHPDoc**: `@param`, `@return`, `@throws`
- [ ] **README**: Setup, run commands
- [ ] **Migration Comments**: Purpose of changes
- [ ] **Controller DocBlocks**: `@test` links

## 🎨 Code Style
- [ ] **Pint**: `composer run lint`
- [ ] **PHPStan**: `composer run analyse` (level 6+)
- [ ] **No Debug Code**: `dd()`, `dump()`
- [ ] **Type Hints**: Method signatures, return types

---

**Usage:** Copy to PR template. Use as pre-commit checklist.

**Run Quality Check:**
```bash
composer run qa
```

