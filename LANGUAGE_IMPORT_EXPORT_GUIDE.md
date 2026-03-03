# Language Phrases Import/Export Guide

## Overview
This guide explains how to use the new **Import/Export** feature for language phrases in Ekattor School ERP. This feature allows you to manage translations efficiently by importing and exporting language phrases via Excel files.

## Features Added

### 1. Export Language Phrases to Excel
- Download all phrases for any language as an Excel (.xlsx) file
- The Excel file contains two columns:
  - **Column A**: Phrase Key (the internal identifier)
  - **Column B**: Translated Value (the actual translation)

### 2. Import Language Phrases from Excel
- Upload an Excel file (.xlsx or .xls) to bulk import translations
- Automatically updates existing phrases or adds new ones
- Validates file format before importing

## How to Use

### Step 1: Export Current Phrases (Recommended First Step)

1. Navigate to **Language Settings** in your admin panel
2. Find the language you want to translate (e.g., French)
3. Click the **dropdown menu** (three dots) next to the language
4. Select **"Export Phrases to Excel"**
5. An Excel file will be downloaded (e.g., `french_phrases_2026-03-02.xlsx`)

### Step 2: Edit the Excel File

1. Open the downloaded Excel file in Microsoft Excel, Google Sheets, or LibreOffice
2. You'll see two columns:
   - **Phrase Key**: DO NOT modify this column (these are internal identifiers)
   - **Translated Value**: Edit this column with your translations

**Example:**
```
Phrase Key              | Translated Value
------------------------|---------------------------
dashboard               | Tableau de bord
students                | Étudiants
total_number_of_student | Nombre total d'étudiants
teacher                 | Enseignant
```

3. Save the file when you're done editing

### Step 3: Import the Translated File

1. Navigate back to **Language Settings**
2. Click the **dropdown menu** next to the language
3. Select **"Import Phrases from Excel"**
4. A modal will appear
5. Click **"Choose File"** and select your edited Excel file
6. Click **"Import"**
7. Wait for the success message

## Tips & Best Practices

### ✅ DO:
- Always export first to get the correct file format
- Keep the "Phrase Key" column unchanged
- Use proper character encoding (UTF-8) for special characters
- Save your Excel file before uploading
- Test with a small set of phrases first

### ❌ DON'T:
- Don't modify or delete the "Phrase Key" column
- Don't change the column order (A must be Key, B must be Translation)
- Don't add extra columns or sheets
- Don't leave the "Translated Value" column empty for phrases you want to keep

## Use Cases

### New Language Translation
1. Add a new language (e.g., Spanish) via the "Add Language" button
2. Export the Spanish phrases (they'll be in English by default)
3. Translate all phrases in Excel using translation tools or services
4. Import the translated file back

### Bulk Updates
1. Export the current language file
2. Make changes to multiple translations at once
3. Import the file to update all phrases instantly

### Using Translation Services
1. Export phrases to Excel
2. Upload to professional translation services (Google Translate, DeepL, etc.)
3. Download translated file
4. Import back into the system

## File Format Requirements

**Supported File Types:**
- `.xlsx` (Excel 2007+)
- `.xls` (Excel 97-2003)

**File Structure:**
- **Row 1**: Headers (Phrase Key | Translated Value)
- **Row 2+**: Data rows
- **Column A**: Phrase keys (required, must not be empty)
- **Column B**: Translated values (required, must not be empty)

## Troubleshooting

### Error: "No valid phrases found"
- Make sure Column A contains phrase keys
- Make sure Column B contains translations
- Check that you're not uploading an empty file

### Error: "Only Excel files are allowed"
- Ensure your file has .xlsx or .xls extension
- Re-save the file in Excel format if needed

### Import doesn't show changes
- Clear your browser cache
- Reload the page (Ctrl+F5 or Cmd+Shift+R)
- Check if the correct language was selected

### Special characters not showing correctly
- Make sure your Excel file is saved with UTF-8 encoding
- Use Excel's "Save As" and select UTF-8 encoding option

## Technical Details

### Location of Changes
- **Controller**: `application/controllers/Superadmin.php`
  - Added `export_language_to_excel()` method
  - Added `import_language_from_excel()` method
- **Views**: 
  - `application/views/backend/superadmin/language/list.php`
  - `application/views/backend/superadmin/language/index.php`
  - `application/views/backend/admin/language/list.php`
  - `application/views/backend/admin/language/index.php`

### Routes
- Export: `/language/export_phrases/{language_code}`
- Import: `/language/import_phrases` (POST with file upload)

### Libraries Used
- **PHPExcel**: For reading and writing Excel files (already included in the project)

## Example Workflow for French Translation

1. **Export English phrases**: Download `english_phrases_2026-03-02.xlsx`
2. **Create French version**: 
   - Copy the English export file
   - Rename to `french_translations.xlsx`
3. **Translate in Excel**:
   ```
   dashboard → Tableau de bord
   student → Étudiant
   teacher → Enseignant
   ```
4. **Import to French language**: Upload `french_translations.xlsx` to French
5. **Verify**: Check the language settings to confirm translations

## Support

If you encounter any issues:
1. Check this guide first
2. Verify file format matches requirements
3. Test with a small sample file (10-20 phrases)
4. Check browser console for JavaScript errors
5. Verify PHP has write permissions to `application/language/` directory

---

**Created**: March 2, 2026
**Version**: 1.0
**Compatible with**: Ekattor School ERP v7.x+
