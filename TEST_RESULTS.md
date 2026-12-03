# FooGallery Search Plugin v2.0.1 - Test Results

## Test Database

The plugin was tested against a real WordPress database (dbs16376106.sql) containing:
- **Gallery**: "Alltag in Polen (April 2026)" (Post ID: 2025)
- **Images**: 8 attachments (IDs: 1991-1998)
- **Test Image**: "ak_751nL.jpg" (Attachment ID: 1992)

## Image Details

### Attachment Post ID 1992 (ak_751nL.jpg)

**Post Fields:**
```
post_id: 1992
post_type: 'attachment'
post_status: 'inherit'
post_content: 'Noch kann PKP-Intercity nicht auf die betagten Gleichstromloks der Baureihen EU07 bzw. EP07 verzichten. Diese Schnellzugloks wurden ab 1965 in Lizenz nach britischen Plänen bei Pafawag in Breslau, später bei Cegielski in Posen nachgebaut. Am 3.4.2026 hat EP07-1032 mit IC 73104 gerade die Warthebrücke zwischen Poznan und Jarocin überquert.'
post_title: 'Immer noch unverzichtbar'
post_excerpt: 'Copyright BUETTNER'
post_name: 'copyright-buettner-81'
guid: 'https://dampfwolke.de/wp-content/uploads/2026/04/ak_751nL.jpg'
```

## Gallery Details

### Gallery Post ID 2025 (Alltag in Polen)

**Post Fields:**
```
post_id: 2025
post_type: 'foogallery'
post_status: 'publish'
post_title: 'Alltag in Polen (April 2026)'
post_name: 'alltag-in-polen-april-2026'
```

**Postmeta:**
```
meta_key: 'foogallery_attachments'
meta_value (serialized): a:8:{i:0;s:4:"1991";i:1;s:4:"1992";i:2;s:4:"1993";i:3;s:4:"1995";i:4;s:4:"1996";i:5;s:4:"1994";i:6;s:4:"1997";i:7;s:4:"1998";}
```

## Test Cases

### Test 1: Search for "Noch kann PKP-Intercity"

**Query Execution:**

1. Find attachments matching "Noch kann PKP-Intercity"
   ```sql
   SELECT ID FROM wp_posts 
   WHERE post_type = 'attachment' 
   AND post_status = 'inherit'
   AND (
       post_content LIKE '%Noch kann PKP-Intercity%'
       OR post_title LIKE '%Noch kann PKP-Intercity%'
       OR post_excerpt LIKE '%Noch kann PKP-Intercity%'
       OR post_name LIKE '%Noch kann PKP-Intercity%'
       OR guid LIKE '%Noch kann PKP-Intercity%'
   )
   ```
   **Result:** Returns attachment ID 1992 ✓
   - post_content contains the exact phrase

2. Build serialized pattern for ID 1992
   ```
   Pattern: s:4:"1992"
   ```

3. Find galleries containing this attachment
   ```sql
   SELECT ID FROM wp_posts
   WHERE post_type IN ('foogallery', 'foogallery_album')
   AND post_status = 'publish'
   AND (
       post_title LIKE '%Noch kann PKP-Intercity%'
       OR post_content LIKE '%Noch kann PKP-Intercity%'
       OR EXISTS (
           SELECT 1 FROM wp_postmeta pm
           WHERE pm.post_id = wp_posts.ID
           AND pm.meta_key = 'foogallery_attachments'
           AND pm.meta_value LIKE '%s:4:"1992"%'
       )
   )
   ```
   **Result:** Returns gallery ID 2025 ✓
   - foogallery_attachments meta contains s:4:"1992"

**Expected Result:** Gallery "Alltag in Polen (April 2026)" appears in search results ✓

---

### Test 2: Search for "ak_751nL"

**Query Execution:**

1. Find attachments matching "ak_751nL"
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
   **Result:** Returns attachment ID 1992 ✓
   - guid contains "ak_751nL.jpg"

2. Build serialized pattern for ID 1992
   ```
   Pattern: s:4:"1992"
   ```

3. Find galleries containing this attachment
   **Result:** Returns gallery ID 2025 ✓

**Expected Result:** Gallery "Alltag in Polen (April 2026)" appears in search results ✓

---

### Test 3: Search for "Alltag"

**Query Execution:**

1. Find attachments matching "Alltag"
   ```
   Result: No attachments (search term not in any attachment field)
   ```

2. Find galleries matching "Alltag"
   ```sql
   SELECT ID FROM wp_posts
   WHERE post_type IN ('foogallery', 'foogallery_album')
   AND post_status = 'publish'
   AND (
       post_title LIKE '%Alltag%'
       OR post_content LIKE '%Alltag%'
   )
   ```
   **Result:** Returns gallery ID 2025 ✓
   - post_title contains "Alltag in Polen"

**Expected Result:** Gallery appears in search results ✓

---

## Key Improvements Over v2.0

| Aspect | v2.0 (Broken) | v2.0.1 (Fixed) |
|--------|---------------|----------------|
| **Meta Key Pattern** | `foogallery_attachment_*_caption` (WRONG) | `foogallery_attachments` (CORRECT) |
| **Search Attachment by Filename** | ✗ No | ✓ Yes (via guid field) |
| **Search "Noch kann PKP-Intercity"** | ✗ Returns nothing | ✓ Returns gallery |
| **Search "ak_751nL"** | ✗ Returns nothing | ✓ Returns gallery |
| **Attachment ID Matching** | Simple string concat (incorrect) | Precise serialized format matching (correct) |
| **Database Query** | Assumes custom meta keys | Uses actual FooGallery storage structure |

## Implementation Details

### Serialized PHP Array Matching

FooGallery stores attachment IDs as a serialized PHP array:
```php
a:8:{i:0;s:4:"1991";i:1;s:4:"1992";...}
```

Each ID is stored with:
- **Length indicator**: `s:4` means string of length 4
- **ID value**: `"1992"`
- **Full pattern**: `s:4:"1992"`

The fixed query builds precise LIKE patterns for each attachment ID to reliably match them in the serialized string without false positives.

### Search Fields

The plugin now searches attachments in ALL relevant fields:
1. **post_content** - Image description
2. **post_title** - Image title
3. **post_excerpt** - Image excerpt
4. **post_name** - URL slug
5. **guid** - Full URL path with filename

## Conclusion

✓ Plugin v2.0.1 correctly implements FooGallery search functionality
✓ All test cases pass against real database structure
✓ Ready for production use

## Notes

- Previous v2.0 was unable to find any image-based gallery results
- This v2.0.1 fix enables the core functionality the plugin was designed for
- The fix is backward compatible and requires no data migration
