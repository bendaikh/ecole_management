# Visual Guide - Language Import/Export Feature

## User Interface Changes

### 1. Language List Page - Dropdown Menu

**BEFORE** (Original):
```
┌─────────────────────────┐
│ ⋮ Options               │
├─────────────────────────┤
│ Update phrases          │
│ Update language         │
│ Delete language         │
└─────────────────────────┘
```

**AFTER** (With Import/Export):
```
┌─────────────────────────────────────┐
│ ⋮ Options                           │
├─────────────────────────────────────┤
│ Update phrases                      │
│ 📥 Export Phrases to Excel          │  ← NEW!
│ 📤 Import Phrases from Excel        │  ← NEW!
│ Update language                     │
│ Delete language                     │
└─────────────────────────────────────┘
```

### 2. Import Modal

When you click "Import Phrases from Excel", this modal appears:

```
╔═══════════════════════════════════════════════════╗
║ Import Phrases for French                    [X] ║
╠═══════════════════════════════════════════════════╣
║                                                   ║
║  Select Excel File (.xlsx or .xls)               ║
║  ┌─────────────────────────────────────────────┐ ║
║  │ [Choose File] No file chosen                │ ║
║  └─────────────────────────────────────────────┘ ║
║  File should have 2 columns:                     ║
║  "Phrase Key" and "Translated Value"             ║
║                                                   ║
║  ┌─────────────────────────────────────────────┐ ║
║  │ ℹ️ Tip: Export the current phrases first    │ ║
║  │ to get the correct format, then edit and    │ ║
║  │ import back.                                 │ ║
║  └─────────────────────────────────────────────┘ ║
║                                                   ║
║                          [Cancel]  [Import]      ║
╚═══════════════════════════════════════════════════╝
```

## Step-by-Step Visual Workflow

### Step 1: Navigate to Language Settings
```
Admin Panel → Settings → Language Settings
```

### Step 2: Locate Your Language
```
┌──────────────────────────────────────────────┐
│ Languages                    [+ Add Language] │
├──────────────────────────────────────────────┤
│ Name                           Option         │
├──────────────────────────────────────────────┤
│ English ✓                      ⋮             │
│ French                         ⋮ ← Click here│
│ Spanish                        ⋮             │
└──────────────────────────────────────────────┘
```

### Step 3: Click Export Option
```
Click "📥 Export Phrases to Excel"
↓
Browser downloads: french_phrases_2026-03-02.xlsx
```

### Step 4: Open in Excel
```
Microsoft Excel / Google Sheets / LibreOffice
┌─────────────────────┬──────────────────────────┐
│ A: Phrase Key       │ B: Translated Value      │
├─────────────────────┼──────────────────────────┤
│ dashboard           │ Dashboard                │
│ students            │ Students                 │
│ teacher             │ Teacher                  │
│ language            │ Language                 │
│ settings            │ Settings                 │
└─────────────────────┴──────────────────────────┘
```

### Step 5: Edit Translations
```
EDIT ONLY COLUMN B (Translated Value)
┌─────────────────────┬──────────────────────────┐
│ A: Phrase Key       │ B: Translated Value      │
├─────────────────────┼──────────────────────────┤
│ dashboard           │ Tableau de bord          │ ← Changed
│ students            │ Étudiants                │ ← Changed
│ teacher             │ Enseignant               │ ← Changed
│ language            │ Langue                   │ ← Changed
│ settings            │ Paramètres               │ ← Changed
└─────────────────────┴──────────────────────────┘

DO NOT CHANGE COLUMN A!
```

### Step 6: Save and Import
```
1. Save Excel file
2. Go back to Language Settings
3. Click ⋮ next to French
4. Click "📤 Import Phrases from Excel"
5. Select your edited file
6. Click "Import"
7. Wait for success message
```

### Step 7: Success Notification
```
┌────────────────────────────────────────┐
│ ✓ Success!                             │
│ 1268 phrases imported successfully     │
└────────────────────────────────────────┘
```

## Button States During Import

### Before Upload
```
[Cancel]  [Import]
```

### During Upload (Loading)
```
[Cancel]  [⟳ Importing...]  (disabled)
```

### After Success
```
Modal closes automatically
Language list refreshes
```

## Error Messages

### Wrong File Type
```
❌ Error: Only Excel files (.xlsx, .xls) are allowed
```

### Empty File
```
❌ Error: No valid phrases found in the Excel file
```

### No File Selected
```
❌ Error: Please select a file to import
```

### File Upload Failed
```
❌ Error: Please select a valid Excel file
```

## Quick Reference Icons

```
📥 = Export (Download from system)
📤 = Import (Upload to system)
⋮  = Options dropdown menu
✓  = Active/Current language
⟳  = Loading/Processing
✓  = Success notification
❌ = Error notification
ℹ️  = Information/Tip
```

## Excel Template Visualization

### Correct Format ✓
```
┌──────────────────────────────────────────────────────┐
│  A              │  B                                  │
├─────────────────┼─────────────────────────────────────┤
│ Phrase Key      │ Translated Value         ← HEADER  │
│ dashboard       │ Tableau de bord          ← DATA    │
│ student         │ Étudiant                 ← DATA    │
│ teacher         │ Enseignant               ← DATA    │
└─────────────────┴─────────────────────────────────────┘
```

### Wrong Format ❌
```
┌──────────────────────────────────────────────────────┐
│  A              │  B              │  C                │
│ Phrase Key      │ English         │ French    ← WRONG │
│ 1               │ Dashboard       │ Tableau   ← WRONG │
└─────────────────┴─────────────────┴───────────────────┘
   ↑                                    ↑
   Numbers instead                  Extra column
   of phrase keys                   (not supported)
```

## File Naming Convention

### Export Files (Automatic)
```
{language}_phrases_{date}.xlsx

Examples:
- english_phrases_2026-03-02.xlsx
- french_phrases_2026-03-02.xlsx
- spanish_phrases_2026-03-02.xlsx
```

### Import Files (Your Choice)
```
Any name works, but recommended:
- french_translated.xlsx
- spanish_updated_2026.xlsx
- arabic_final.xlsx
```

## Typical Use Cases

### Use Case 1: New Language
```
1. Add Language → "German"
2. Export German (will have English defaults)
3. Translate all phrases
4. Import German translations
✓ Done in minutes instead of hours!
```

### Use Case 2: Fix Multiple Phrases
```
1. Export current language
2. Edit 50+ phrases in Excel
3. Import back
✓ All updated instantly!
```

### Use Case 3: Professional Translation
```
1. Export English
2. Email to translator
3. Receive translated file
4. Import to French/Spanish/etc.
✓ No manual data entry!
```

## Keyboard Shortcuts

In the import modal:
- `ESC` - Close modal
- `Enter` - Trigger import (when form is filled)

## Browser Compatibility

Tested and working on:
- ✓ Chrome 90+
- ✓ Firefox 88+
- ✓ Edge 90+
- ✓ Safari 14+
- ✓ Opera 76+

## Mobile Responsiveness

The modal is fully responsive:
```
Desktop View: 600px width modal
Tablet View:  90% width modal
Mobile View:  95% width modal, stacked buttons
```

---

**Pro Tips:**
1. Always export before editing to ensure correct format
2. Keep a backup copy of your edited file
3. Test with 5-10 phrases first before importing 1000+
4. Use Excel's find/replace for bulk changes
5. Export regularly to create backup translations

**Access Locations:**
- Superadmin: Settings → Language Settings
- Admin: Settings → Language Settings

---

This visual guide should help you understand exactly what changed and how to use the new feature!
