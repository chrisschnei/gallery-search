# FooGallery Search Plugin - Database Query Fix

## Problem
The plugin's initial database search query was based on incorrect assumptions about how FooGallery stores image metadata:
- Initial assumption: Image metadata stored with meta keys like `foogallery_attachment_*_caption`
- Actual storage: FooGallery uses a serialized PHP array in the `foogallery_attachments` meta key containing attachment IDs

## Real Data Structure

### Galleries (Post Type: foogallery)
- Stored as WordPress posts with post_type='foogallery'
- Attachments linked via postmeta entry with meta_key='foogallery_attachments'
- Meta value is a serialized PHP array: `a:8:{i:0;s:4:"1991";i:1;s:4:"1992";...}`

### Image Descriptions
- Stored in WordPress attachment posts (post_type='attachment')
- Description in attachment post_content field
- Filename in attachment post's guid field (e.g., `/wp-content/uploads/2026/04/ak_751nL.jpg`)

## Solution

The fixed search query now:

1. **Finds matching attachments** by searching:
   - post_content (image description)
   - post_title (image title)
   - post_excerpt (image excerpt)
   - post_name (URL slug)
   - guid (full URL path with filename)

2. **Maps attachments to galleries** by:
   - Extracting matching attachment IDs
   - Building precise serialized PHP patterns (e.g., `s:4:"1992"` for ID 1992)
   - Searching gallery foogallery_attachments meta value for these patterns

3. **Includes direct gallery matches** for:
   - Gallery title matches
   - Gallery post_content matches

## Example: "Noch kann PKP-Intercity" Search

1. Query finds attachment post ID 1992
   - post_content = "Noch kann PKP-Intercity nicht auf die betagten Gleichstromloks..."
   - post_title = "Immer noch unverzichtbar"
   - guid = "https://dampfwolke.de/wp-content/uploads/2026/04/ak_751nL.jpg"

2. Build pattern: `s:4:"1992"`

3. Find gallery 2025 with foogallery_attachments containing `s:4:"1992"`
   - Result: "Alltag in Polen (April 2026)" gallery appears in search results ✓

## Example: "ak_751nL" Search

1. Query finds attachment post ID 1992
   - guid contains "ak_751nL.jpg" ✓

2. Build pattern: `s:4:"1992"`

3. Find gallery 2025 with foogallery_attachments containing `s:4:"1992"`
   - Result: "Alltag in Polen (April 2026)" gallery appears in search results ✓

## Code Changes

File: `foogallery-search.php`
Method: `search_foogallery_content()` (lines 101-170)

Key improvements:
- Added guid field to attachment search (line 125)
- Removed incorrect foogallery_attachment_*_caption meta key assumptions
- Implemented precise serialized array pattern matching (line 150-157)
- More robust SQL query construction with proper prepared statements
