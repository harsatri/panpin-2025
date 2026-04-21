# FASE 3: UPLOAD MULTIMEDIA - PLANNING & REQUIREMENTS

**Status**: PLANNING  
**Date**: 19 April 2026  
**Related To**: Web Developer Certification Unit Competency  
**Dependencies**: FASE 2 ✅ (RBAC Complete)

---

## 📋 FASE 3 OBJECTIVES

Implement file upload functionality dengan:
- ✅ Authorization enforcement (leverage FASE 2 RBAC)
- ✅ File validation (type, size, dimensions)
- ✅ Secure storage (prevent directory traversal, code injection)
- ✅ Database tracking (link uploads to entities)
- ✅ User interface (upload forms + preview)

**Certification Relevance:**
- Demonstrates **secure file handling** (important compliance requirement)
- Shows **authorization context** in upload operations
- Proves **validation & error handling** capabilities

---

## 🎯 MULTIMEDIA UPLOAD REQUIREMENTS

Based on application domain (Service Management + Order Tracking):

### 1. Service Image Upload
**Entity**: Service (Tipe Layanan)  
**Purpose**: Portfolio images for services (sepatu, sandal, tas)  
**Who Can Upload**: Pemilik only (via Services Management)  
**File Types**: JPG, PNG, WebP  
**Max Size**: 5MB per image  
**Use Cases**:
- Show before/after examples
- Display service category visuals
- Portfolio showcase

**Flow**:
```
Pemilik → Services CRUD → Upload image → Stored → Displayed
(protected role:pemilik)
```

### 2. Transaction Progress Photos
**Entity**: Transaction (Pesanan)  
**Purpose**: Track work progress with photo evidence  
**Who Can Upload**: Pemilik + Kasir (readonly for Teknisi)  
**File Types**: JPG, PNG  
**Max Size**: 3MB per photo  
**Use Cases**:
- Document work-in-progress
- Before/after proof of work
- Customer communication evidence

**Flow**:
```
Kasir/Pemilik → Transaction detail → Upload progress photos → Stored → Display
(protected role:kasir,pemilik)
```

### 3. Transaction Invoice/Receipt Export
**Entity**: Transaction  
**Purpose**: Generate & store PDF receipts  
**Who Can Download**: Pemilik + Kasir (transaction owner)  
**File Types**: PDF  
**Use Cases**:
- Receipt generation for customers
- Invoice storage for audit
- Print-ready format

**Flow**:
```
Kasir/Pemilik → Transaction → Generate PDF → Download/Store
(protected role:kasir,pemilik)
```

### 4. Finance Report Export
**Entity**: Finance  
**Purpose**: Export financial data to various formats  
**Who Can Export**: Pemilik only  
**File Types**: PDF, CSV, Excel  
**Use Cases**:
- Monthly financial summaries
- Tax preparation documents
- Data backup

**Flow**:
```
Pemilik → Finances → Export report → File download/storage
(protected role:pemilik)
```

### 5. Profile Logo/Branding Upload
**Entity**: Profile (Business Profile)  
**Purpose**: Business logo and branding assets  
**Who Can Upload**: Pemilik only  
**File Types**: JPG, PNG, SVG  
**Max Size**: 2MB  
**Use Cases**:
- Logo display on receipts
- Header image in reports
- Business branding

**Flow**:
```
Pemilik → Profile → Upload logo → Stored → Used in system
(protected role:pemilik)
```

---

## 📂 TECHNICAL ARCHITECTURE

### File Storage Strategy

```
storage/
├── app/
│   ├── services/         ← Service images (public)
│   ├── transactions/     ← Transaction photos (private)
│   ├── finances/         ← Finance exports (private)
│   ├── profiles/         ← Logo/branding (public)
│   └── temp/             ← Temporary uploads (cleanup scheduled)
└── public/
    └── storage/          ← Symlink to accessible files
```

### Database Model Changes

#### 1. New Table: `media` (or `attachments`)
```sql
CREATE TABLE media (
    id INT PRIMARY KEY,
    mediable_id INT,           -- Service/Transaction/Profile ID
    mediable_type VARCHAR(255), -- Model class name
    filename VARCHAR(255),
    original_name VARCHAR(255),
    mimetype VARCHAR(100),
    size INT,
    path VARCHAR(255),
    uploaded_by INT (User ID),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

#### 2. Service Model Update
```php
// Add to Service model
public function media() {
    return $this->morphMany(Media::class, 'mediable');
}
```

#### 3. Transaction Model Update
```php
// Add to Transaction model  
public function media() {
    return $this->morphMany(Media::class, 'mediable');
}
```

#### 4. Profile Model Update  
```php
// Add to Profile model
public function media() {
    return $this->morphMany(Media::class, 'mediable');
}
```

---

## 🛡️ SECURITY CONSIDERATIONS

### Authorization Checks (RBAC Integration)

```php
// Service image upload
Route::post('/services/{service}/upload', [ServiceController::class, 'uploadImage'])
    ->middleware('role:pemilik')  // ← FASE 2 RBAC

// Transaction photo upload
Route::post('/transactions/{transaction}/upload', [TransactionController::class, 'uploadPhoto'])
    ->middleware('role:kasir,pemilik')  // ← FASE 2 RBAC

// Finance export
Route::post('/finances/export', [FinanceController::class, 'export'])
    ->middleware('role:pemilik')  // ← FASE 2 RBAC
```

### File Validation Rules

```php
// Image upload validation
'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',

// Photo upload validation
'photo' => 'required|image|mimes:jpg,jpeg,png|max:3072',

// Logo upload validation
'logo' => 'required|image|mimes:jpg,jpeg,png,svg|max:2048',
```

### Secure File Handling

```php
// 1. Generate unique filename to prevent collisions
$filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

// 2. Store outside web root (private storage/)
$path = $file->storeAs('services', $filename, 'private');

// 3. Track in database (link file to entity)
Media::create([
    'mediable_type' => Service::class,
    'mediable_id' => $service->id,
    'filename' => $filename,
    'original_name' => $file->getClientOriginalName(),
    'path' => $path,
    'mimetype' => $file->getMimeType(),
    'size' => $file->getSize(),
    'uploaded_by' => Auth::id(),
]);

// 4. Serve file with authorization check
if (auth()->user()->cannot('view', $media)) {
    abort(403);
}
return response()->download(storage_path('app/private/' . $path));
```

---

## 📝 IMPLEMENTATION PHASES

### Phase 3.1: Media Model & Migration (Session 1)
- [ ] Create Media migration table (polymorphic attachments pattern)
- [ ] Create Media model with relationships
- [ ] Add morphMany() methods to Service, Transaction, Profile models
- [ ] Create MediaController for common upload logic
- [ ] Add file validation rules

### Phase 3.2: Service Image Upload (Session 2)
- [ ] Add upload form to services/create & edit views
- [ ] Implement ServiceController::uploadImage() with auth check
- [ ] Store images in storage/app/services/
- [ ] Display images in services/show view
- [ ] Add image management (delete/replace)

### Phase 3.3: Transaction Photo Upload (Session 3)
- [ ] Add photo upload section to transaction detail
- [ ] Implement TransactionController::uploadPhoto() with auth
- [ ] Support multiple photos per transaction
- [ ] Add photo gallery/preview in transaction view
- [ ] Track photo upload metadata (date, uploader)

### Phase 3.4: Finance Export & Profile Logo (Session 4)
- [ ] Implement FinanceController::export() for PDF/CSV
- [ ] Add logo upload to Profile management
- [ ] Use logo in report generation
- [ ] Add file download tracking

### Phase 3.5: Testing & Validation (Session 5)
- [ ] Create upload feature tests
- [ ] Test file validation (size, type)
- [ ] Test authorization (role-based access)
- [ ] Test file storage & retrieval
- [ ] Test edge cases (malicious files, etc.)

---

## 🔗 RBAC CONSISTENCY REQUIREMENTS

**Must Maintain From FASE 2:**

```php
// Service uploads ← Must use role:pemilik
middleware('role:pemilik')->group(function () {
    Route::post('/services/{service}/upload', ...);
});

// Transaction uploads ← Must use role:kasir,pemilik
middleware('role:kasir,pemilik')->group(function () {
    Route::post('/transactions/{transaction}/upload', ...);
});

// Finance exports ← Must use role:pemilik
middleware('role:pemilik')->group(function () {
    Route::post('/finances/export', ...);
});
```

**Authorization Checks in Controllers:**
```php
public function uploadImage(Service $service, Request $request) {
    // Middleware already verified role:pemilik
    // But also check at controller level for defense-in-depth
    if (!Auth::user()->isPemilik()) {
        abort(403);
    }
    
    // ... handle upload
}
```

---

## 📊 DATABASE DESIGN

### Media Table Structure
```
Table: media
├─ id: BIGINT PRIMARY KEY
├─ mediable_id: BIGINT (Service/Transaction/Profile ID)
├─ mediable_type: VARCHAR(255) (App\Models\Service, etc.)
├─ filename: VARCHAR(255) (unique UUID-based)
├─ original_name: VARCHAR(255) (user's original filename)
├─ mimetype: VARCHAR(100) (image/jpeg)
├─ size: INT (bytes)
├─ path: VARCHAR(255) (storage path)
├─ uploaded_by: BIGINT (User ID)
├─ created_at: TIMESTAMP
├─ updated_at: TIMESTAMP
└─ deleted_at: TIMESTAMP (soft delete for audit)
```

### Relationships
```
Service → hasMany(Media) where mediable_type = 'App\Models\Service'
Transaction → hasMany(Media) where mediable_type = 'App\Models\Transaction'
Profile → hasMany(Media) where mediable_type = 'App\Models\Profile'
Media → belongsTo(User, 'uploaded_by')
```

---

## 🧪 TEST SCENARIOS

### Unit Tests
- [ ] Media model relationships
- [ ] File validation rules
- [ ] Filename generation

### Feature Tests
- [ ] Pemilik can upload service image (200)
- [ ] Kasir cannot upload service image (403)
- [ ] Kasir can upload transaction photo (200)
- [ ] Teknisi cannot upload transaction photo (403)
- [ ] Service image displays correctly
- [ ] Unvalidated file rejected (jpg required)
- [ ] File size limit enforced

---

## 📋 ACCEPTANCE CRITERIA

✅ **File Upload**
- Service images uploadable by pemilik only
- Transaction photos uploadable by kasir/pemilik
- Files validated (type, size)
- Stored securely outside web root

✅ **File Display**
- Uploaded images show in views
- Proper file serving with auth check
- Download/delete functionality

✅ **Database Tracking**
- Media records created on upload
- Relationships maintained
- Upload metadata captured (user, date, size)

✅ **Authorization**
- Pemilik sees all media
- Kasir sees only own transaction media
- Teknisi cannot upload or delete media
- Teknisi can VIEW transaction media but not modify

✅ **Testing**
- 15+ upload feature tests passing
- Authorization tests included
- File validation tested

---

## 🚀 NEXT ACTION

**Ready to start FASE 3 Phase 3.1 (Media Model & Migration)?**

Confirm before proceeding:
1. [ ] File storage strategy (storage/app/services, etc.) - OK?
2. [ ] Database schema (Media table + polymorphic) - OK?
3. [ ] RBAC integration points verified - OK?
4. [ ] Timeline (5 sessions estimated) - OK?

---

**Status**: AWAITING USER APPROVAL TO PROCEED  
**Next**: Session 1 - Media Migration & Model Creation
