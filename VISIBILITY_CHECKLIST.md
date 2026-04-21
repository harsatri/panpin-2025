# ✅ Visibility Checklist - Fitur-Fitur yang Harus Terlihat

## FASE 3: Upload Multimedia
**Lokasi**: Di halaman Service dan Transaction
- [ ] Upload button untuk image/file
- [ ] Preview thumbnail setelah upload
- [ ] Delete button untuk remove file
- [ ] Drag & drop zone (jika implemented)

**Routes untuk verify**:
- `/services` - Service CRUD dengan upload
- `/transactions` - Transaction CRUD dengan upload

---

## FASE 5: Global Error Alert (Telegram + Log)
**Behavior**:
- Trigger error dengan sengaja → cek apakah notifikasi masuk ke Telegram
- Check `storage/logs/laravel.log` untuk error log
- Pastikan env vars tersetting: `TELEGRAM_BOT_TOKEN`, `TELEGRAM_CHAT_ID`

**Env Check Command**:
```bash
php artisan tinker
> env('TELEGRAM_BOT_TOKEN')
> env('TELEGRAM_CHAT_ID')
```

---

## FASE 7: Monitoring Dashboard
**Lokasi**: `/monitoring` (Pemilik only)
- [ ] Sidebar sudah punya menu "📊 Monitoring"
- [ ] Click → redirect ke `/monitoring`
- [ ] Dashboard show: CPU, RAM, Disk, Network metrics
- [ ] Real-time updates (jika ada JS refresh)

**Login Requirements**:
- User harus punya role `pemilik`
- Di-protect oleh middleware `role:pemilik`

---

## FASE 2: RBAC (Role-Based Access Control)
**Sidebar Changes**:
- [ ] **Pemilik** : Lihat menu Finance, Users, Services, Transactions, Monitoring
- [ ] **Kasir** : Lihat menu Services, Transactions (TIDAK ada Finance & Monitoring)

**Route Protection**:
- Try access `/users` dengan kasir account → harus 403
- Try access `/finances/summary` dengan kasir account → harus 403
- Try access `/monitoring` dengan kasir account → harus 403

---

## Database Triggers & SP (FASE 4)
Tidak terlihat di UI, tapi working backend:

**Verify Commands**:
```bash
php artisan tinker

# Check trigger
> Schema::hasTable('transactions')  // true

# Test transaction creation
> \App\Models\Transaction::create([...]) // Check otomatis update finance table

# Check stored procedures exist
> DB::select('SELECT * FROM information_schema.ROUTINES WHERE ROUTINE_SCHEMA = DATABASE()')
```

---

## CSS/UI Changes (Tailwind)
- [ ] Dashboard styling berubah (Tailwind 4.0)
- [ ] Error alerts styled dengan Tailwind
- [ ] Upload form styling konsisten
- [ ] Monitoring dashboard layout responsive

---

## Step-by-step Verification:

### 1. **Clear Everything** ✅
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
npm run build
```

### 2. **Restart Dev Server**
```bash
php artisan serve
```

### 3. **Login & Test Each Feature**
- [ ] Clear browser cache (Ctrl+Shift+Del)
- [ ] Hard refresh page (Ctrl+Shift+R)
- [ ] Test dengan Pemilik account first
- [ ] Then test dengan Kasir account

### 4. **Check Console Errors**
- [ ] Open F12 → Console tab
- [ ] Open F12 → Network tab
- [ ] Reload page, filter for errors (red)

### 5. **Check Server Logs**
```bash
# Real-time log viewing
tail -f storage/logs/laravel.log

# In another terminal, trigger error
php artisan tinker
> throw new Exception('Test error');
```

---

## Common Issues & Fixes

| Issue | Cause | Fix |
|-------|-------|-----|
| UI tidak berubah | Cache tidak clear | `php artisan cache:clear` |
| CSS tidak apply | Assets not compiled | `npm run build` |
| Route not found | Routes not registered | Check `routes/web.php` |
| 403 Forbidden | RBAC middleware | Check user role |
| Upload not working | Storage config | Check `config/filesystems.php` |
| Monitoring 404 | Route not defined | Run `php artisan route:list \| grep monitoring` |

---

## What You Should See After Fix:

### Dashboard (Pemilik)
```
✓ New stats cards with data
✓ Charts loading properly
✓ Sidebar showing all menu items
✓ Monitoring link in sidebar
```

### Services Page
```
✓ Upload button untuk images
✓ Preview setelah upload
✓ Delete image functionality
```

### Transactions Page
```
✓ Upload button untuk photos
✓ Status berubah (Mark Ready, Mark Done)
✓ Multi-item transaction support
```

### Monitoring Page (FASE 7)
```
✓ CPU metrics (load average)
✓ RAM usage percentage
✓ Disk usage with chart
✓ Laravel environment info
✓ Queue jobs count
```

---

## All Passing? ✅

If semua terlihat, berarti FASE 1-7 sudah **fully integrated** dan **production-ready**!

Silakan update ini checklist seiring testing.
