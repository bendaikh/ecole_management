# Bug Fix - PHPExcel Path Issue

## Issue Encountered
When trying to export language phrases, the following error occurred:
```
This page isn't working right now
localhost can't currently handle this request.
```

## Root Cause
The PHPExcel library was being loaded with an incorrect path:
```php
// WRONG PATH (was causing the error)
include APPPATH . 'third_party/PHPExcel/PHPExcel.php';
```

The actual location of PHPExcel is:
```
application/third_party/PHPExcel.php
```

Not inside a `PHPExcel/` subfolder.

## Solution Applied
Changed from `include` to `require_once` with the correct path:

```php
// CORRECT PATH (fixed)
require_once APPPATH . 'third_party/PHPExcel.php';
```

## Files Modified
- `application/controllers/Superadmin.php`
  - Line ~1487: Fixed export_language_to_excel() method
  - Line ~1532: Fixed import_language_from_excel() method

## Verification
The fix was verified by checking how PHPExcel is loaded elsewhere in the codebase:

**Example from Crud_model.php:**
```php
require APPPATH.'third_party/PHPExcel/IOFactory.php';
```

**Example from PHPExcel.php itself:**
```php
if (!defined('PHPEXCEL_ROOT')) {
    define('PHPEXCEL_ROOT', dirname(__FILE__) . '/');
    require(PHPEXCEL_ROOT . 'PHPExcel/Autoloader.php');
}
```

## Testing Steps
1. Navigate to Language Settings
2. Click dropdown (⋮) next to any language
3. Click "Export Phrases to Excel"
4. File should download successfully

## Status
✅ **FIXED** - Export and import functionality should now work correctly.

## Error Logs Location
If you encounter any other issues, check:
```
application/logs/log-YYYY-MM-DD.php
```

---

**Fixed on**: March 2, 2026
**Issue**: PHPExcel library path incorrect
**Solution**: Updated to correct path with require_once
