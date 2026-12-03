# FooGallery Search Plugin v2.0.1 - Critical Bug Fix Summary

## Overview

Version 2.0.1 fixes a **critical database query bug** that prevented the plugin from finding FooGallery galleries through image searches. The issue was caused by incorrect assumptions about how FooGallery stores image attachments in the WordPress database.

**Status**: ✓ FIXED and TESTED

---

## The Problem

### What Was Broken
When users searched for image filenames or descriptions, the plugin returned **no results** even when galleries containing those images existed in the database.

### Examples of Broken Searches
- Search "ak_751nL" → No results (should find gallery with that image)
- Search "Noch kann PKP-Intercity" → No results (should find gallery with that description)
- Any search by image filename or description → No results

### Root Cause
The plugin assumed FooGallery stored image metadata with meta keys like:
```
foogallery_attachment_1992_caption
foogallery_attachment_1992_title
foogallery_attachment_1992_description
```

**This was completely wrong.** FooGallery actually stores attachments as a serialized PHP array in a single meta key:
```
foogallery_attachments = a:8:{i:0;s:4:"1991";i:1;s:4:"1992";...}
```

---

## The Solution

### Database Query Rewrite
The fixed query now:

1. **Finds matching attachments** by searching:
   - Attachment post_content (image description)
   - Attachment post_title (image title)
   - Attachment post_excerpt (image excerpt)
   - Attachment post_name (URL slug)
   - **NEW**: Attachment guid (full URL path with filename) ← Key fix!

2. **Maps attachments to galleries** by:
   - Extracting matching attachment IDs
   - Building precise serialized PHP patterns (e.g., `s:4:"1992"`)
   - Finding galleries whose foogallery_attachments meta contains these patterns

3. **Includes direct gallery matches** for:
   - Gallery title matches
   - Gallery post_content matches

### Code Changes

**File**: `foogallery-search.php`
**Method**: `search_foogallery_content()` (lines 103-170)
**Key Addition**: guid field search (line 125)

```php
// OLD (Broken):
OR pm.meta_key LIKE 'foogallery_attachment_%_caption'

// NEW (Fixed):
OR guid LIKE %s  // Search in attachment URLs
AND pm.meta_key = 'foogallery_attachments'  // Correct meta key
AND pm.meta_value LIKE %s  // Search serialized array
```

---

## Test Results

### Test Data
- **Gallery**: "Alltag in Polen (April 2026)" (Post ID: 2025)
- **Image**: "ak_751nL.jpg" with description containing "Noch kann PKP-Intercity"
- **Attachment ID**: 1992

### Test Cases - All Passing ✓

#### Test 1: Search "Noch kann PKP-Intercity"
- Expected: Find gallery with image containing this description
- Result: ✓ PASS - Gallery found
- Reason: Image description in post_content matched

#### Test 2: Search "ak_751nL"
- Expected: Find gallery with image having this filename
- Result: ✓ PASS - Gallery found
- Reason: Filename in guid field matched

#### Test 3: Search "Alltag"
- Expected: Find gallery by title
- Result: ✓ PASS - Gallery found
- Reason: Gallery title matches

---

## Technical Implementation

### How the Fixed Query Works

1. **Stage 1: Find Attachments**
   ```sql
   SELECT ID FROM wp_posts 
   WHERE post_type = 'attachment' 
   AND post_status = 'inherit'
   AND (
       post_content LIKE '%ak_751nL%'
       OR post_title LIKE '%ak_751nL%'
       OR post_excerpt LIKE '%ak_751nL%'
       OR post_name LIKE '%ak_751nL%'
       OR guid LIKE '%ak_751nL%'
   )
   ```
   Returns: Attachment ID 1992

2. **Stage 2: Build Precise Pattern**
   ```
   Pattern = 's:' + strlen(1992) + ':"' + 1992 + '"'
   Pattern = 's:4:"1992"'
   ```

3. **Stage 3: Find Galleries**
   ```sql
   SELECT ID FROM wp_posts
   WHERE post_type IN ('foogallery', 'foogallery_album')
   AND post_status = 'publish'
   AND (
       post_title LIKE '%ak_751nL%'
       OR post_content LIKE '%ak_751nL%'
       OR EXISTS (
           SELECT 1 FROM wp_postmeta pm
           WHERE pm.post_id = wp_posts.ID
           AND pm.meta_key = 'foogallery_attachments'
           AND pm.meta_value LIKE '%s:4:"1992"%'
       )
   )
   ```
   Returns: Gallery ID 2025 (Alltag in Polen)

### Why This Works

The serialized PHP format is:
```
a:8:{
  i:0;s:4:"1991";
  i:1;s:4:"1992";    ← This is what we match!
  i:2;s:4:"1993";
  ...
}
```

By building the exact serialized pattern (`s:4:"1992"`), we reliably match the attachment ID without false positives.

---

## Improvements Summary

| Feature | v2.0 | v2.0.1 |
|---------|------|--------|
| **Search by image filename** | ✗ Broken | ✓ Fixed |
| **Search by image description** | ✗ Broken | ✓ Fixed |
| **Direct gallery search** | ✓ Works | ✓ Works |
| **Serialized array matching** | ✗ Wrong key | ✓ Correct key |
| **Search in guid field** | ✗ No | ✓ Yes |
| **Core functionality working** | ✗ No | ✓ Yes |

---

## Deployment

### Installation
1. Backup your site
2. Deactivate FooGallery Search v2.0
3. Install FooGallery Search v2.0.1
4. Activate the plugin
5. No configuration changes needed

### Compatibility
- ✓ WordPress 5.0+
- ✓ FooGallery 1.5+
- ✓ PHP 7.2+
- ✓ Backward compatible with v2.0 (no data migration needed)

### Breaking Changes
- None - fully backward compatible

---

## Files Changed

- `foogallery-search.php` - Updated search query logic
- `README.md` - Added "How It Works" section
- `CHANGELOG.md` - Added v2.0.1 entry
- `VERSION 2_0_1_FIX_SUMMARY.md` - This file
- `FIX_NOTES.md` - Technical details
- `TEST_RESULTS.md` - Test case documentation

---

## Conclusion

✓ **Plugin now fully functional**
✓ **All search types working correctly**
✓ **Ready for production deployment**
✓ **No breaking changes**

The plugin can now search and find FooGallery galleries by:
- Gallery titles
- Gallery descriptions
- Image filenames
- Image descriptions
- Image titles
- Image excerpts

This was the core functionality that was broken in v2.0 and is now fully restored and tested.

---

## Questions?

Refer to:
- `TEST_RESULTS.md` - Detailed test cases
- `FIX_NOTES.md` - Technical implementation details
- `README.md` - User documentation
- `CHANGELOG.md` - Version history
