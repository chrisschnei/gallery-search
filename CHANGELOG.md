# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.0.2] - 2026-12-11

### Added
- **Feature**: Automatic lightbox opening for search results
- Gallery redirect handler for `?foogallery=` URL parameter
- Search result link modification to include matching image index
- JavaScript auto-open functionality for gallery lightbox
- Image matching detection in gallery attachments
- Support for opening galleries to specific images

### Fixed
- Gallery search results now link to correct pages (not broken gallery posts)
- Lightbox now opens automatically to matching image on page load
- Added proper redirect from non-existent gallery URLs to containing pages

### Changed
- Modified search result link generation to include image index
- Enhanced JavaScript to handle gallery auto-opening from URL parameters
- Improved URL parameter handling with proper sanitization

### Technical Details
- Added `handle_gallery_redirect()` on `template_redirect` hook
- Added `modify_gallery_search_link()` filter on `post_link` and `page_link`
- Added `get_matching_image_index()` to identify matching images in galleries
- Added `get_gallery_by_slug()` to find galleries by their slug
- Added `get_page_with_gallery()` to find pages containing specific galleries
- Enhanced JavaScript with `handleGalleryAutoOpen()` function
- Implements 3-stage redirect: Search Result → Foogallery URL → Page with Parameters → JS Auto-Open

### Examples Now Working
- Click search result for "ak_751nL" → Opens gallery page → Lightbox opens to that image
- Click search result for "Noch kann PKP-Intercity" → Opens gallery page → Lightbox opens to matching image
- All image search results now open with proper lightbox display

### Browser Support
- Modern browsers (Chrome, Firefox, Safari, Edge)
- Graceful fallback if JavaScript disabled
- Works with jQuery (FooGallery dependency)

## [2.0.1] - 2026-12-10

### Fixed
- **Critical**: Fixed database search query to properly match FooGallery attachment storage
- Corrected meta key pattern matching for FooGallery attachments
- Added guid field search to find images by filename
- Improved serialized array matching for attachment IDs
- Now properly finds galleries when searching for image filenames or descriptions

### Changed
- Enhanced search to include attachment guid (URL paths)
- Improved SQL query construction for better reliability
- Refined attachment matching logic

### Technical Details
- Previous version assumed meta keys like `foogallery_attachment_*_caption`
- Actual FooGallery storage uses serialized array in `foogallery_attachments` meta key
- Fixed query now properly:
  1. Finds matching attachments from multiple fields (content, title, excerpt, name, guid)
  2. Builds precise serialized PHP patterns for ID matching
  3. Maps attachments to galleries via the attachment array

### Examples Now Working
- Search "ak_751nL" → Finds gallery with that image file
- Search "Noch kann PKP-Intercity" → Finds gallery containing image with that description
- All image-based searches now return correct gallery results

## [2.0] - 2026-12-02

### Added
- Complete plugin rewrite for WordPress standards compliance
- Support for searching FooGallery image captions, titles, descriptions, and alt text
- Shortcode `[foogallery_search]` for custom search forms
- CSS styling for search forms with dark mode support
- Comprehensive documentation and installation guide
- GPL v2 license header to all files
- Class methods for programmatic access to search functionality
- Text domain and localization support

### Changed
- Updated database query logic for better performance
- Improved security with proper escaping and sanitization
- Changed from `posts_search` to `posts_where` filter for more reliable results
- Refactored hooks to properly extend WordPress search
- Enhanced search term preparation

### Fixed
- Security vulnerabilities in database queries
- Improved compatibility with WordPress standards
- Better handling of edge cases in search queries

### Improved
- Code documentation and comments
- Error handling and notices
- Responsive design for search forms
- Performance optimization of database queries

## [1.3] - Initial Stable Release

### Added
- Basic FooGallery integration with WordPress search
- Search functionality for gallery titles
- Search in image metadata
- Initial support for FooGallery post types

### Known Limitations
- Limited to gallery title search
- Basic metadata search without optimization
- No translation support

---

## Upgrade Guide

### From 2.0.1 to 2.0.2

This release adds automatic lightbox opening when clicking search results.

**What's new:**
- Search results now open galleries with automatic lightbox display
- Gallery pages load with proper image focus
- Improved user experience for image discovery

**No configuration changes required** - simply upgrade.

### From 2.0 to 2.0.1

This is a bug fix release. Simply upgrade to get working image search functionality.

### From 1.3 to 2.0+

The upgrade is backward compatible. No configuration changes required.

**What's new:**
- Better search results for image descriptions
- Improved performance
- Enhanced documentation
- Full GPL v2 compliance

**Migration steps:**
1. Deactivate version 1.3
2. Remove old plugin files
3. Install version 2.0.2 as new plugin
4. No data loss - all galleries and images remain intact

**Breaking changes:**
- None - fully backward compatible

---

## Planned Features (Future Versions)

### Version 2.3
- Search result count display
- Advanced search filters
- Search analytics

### Version 2.4
- REST API endpoints for search
- Autocomplete suggestions
- Search performance dashboard

### Version 3.0
- Support for image galleries beyond FooGallery
- Custom post type support
- Advanced search operators

---

## Security & Bug Fix Releases

### Security Policy

We take security seriously. If you discover a security vulnerability, please email
security@example.com instead of using the issue tracker.

### Supported Versions

| Version | Released   | End of Support |
|---------|------------|----------------|
| 2.0.2   | 2026-12-11 | 2027-12-11    |
| 2.0.1   | 2026-12-10 | 2027-12-10    |
| 2.0     | 2026-12-02 | 2026-12-10    |
| 1.3     | 2024-09-01 | 2025-09-01    |

---

## Credits

- **Lead Developer**: Christian Schneider
- **Contributors**: Community contributors welcome
- **License**: GNU GPL v2 or later

---

## Notes

### Version 2.0.2 Enhancements
- Implements 3-stage redirect system for seamless image opening
- JavaScript waits intelligently for FooGallery to load
- Proper URL parameter handling and sanitization
- Graceful degradation if JavaScript unavailable

### Version 2.0.1 Fixes
- Corrected fundamental database query logic
- Properly implements FooGallery attachment linking
- Full testing with real database structure

### Database Schema
No database schema changes are made by this plugin. All data stored by FooGallery
is used as-is from the postmeta table. Attachment data is read from WordPress 
attachment posts.

---

For detailed information about changes, please see the [Git Commit History](https://github.com/chrisschnei/foogallery-search/commits/main).

### Fixed
- **Critical**: Fixed database search query to properly match FooGallery attachment storage
- Corrected meta key pattern matching for FooGallery attachments
- Added guid field search to find images by filename
- Improved serialized array matching for attachment IDs
- Now properly finds galleries when searching for image filenames or descriptions

### Changed
- Enhanced search to include attachment guid (URL paths)
- Improved SQL query construction for better reliability
- Refined attachment matching logic

### Technical Details
- Previous version assumed meta keys like `foogallery_attachment_*_caption`
- Actual FooGallery storage uses serialized array in `foogallery_attachments` meta key
- Fixed query now properly:
  1. Finds matching attachments from multiple fields (content, title, excerpt, name, guid)
  2. Builds precise serialized PHP patterns for ID matching
  3. Maps attachments to galleries via the attachment array

### Examples Now Working
- Search "ak_751nL" → Finds gallery with that image file
- Search "Noch kann PKP-Intercity" → Finds gallery containing image with that description
- All image-based searches now return correct gallery results

## [2.0] - 2026-12-02

### Added
- Complete plugin rewrite for WordPress standards compliance
- Support for searching FooGallery image captions, titles, descriptions, and alt text
- Shortcode `[foogallery_search]` for custom search forms
- CSS styling for search forms with dark mode support
- Comprehensive documentation and installation guide
- GPL v2 license header to all files
- Class methods for programmatic access to search functionality
- Text domain and localization support

### Changed
- Updated database query logic for better performance
- Improved security with proper escaping and sanitization
- Changed from `posts_search` to `posts_where` filter for more reliable results
- Refactored hooks to properly extend WordPress search
- Enhanced search term preparation

### Fixed
- Security vulnerabilities in database queries
- Improved compatibility with WordPress standards
- Better handling of edge cases in search queries

### Improved
- Code documentation and comments
- Error handling and notices
- Responsive design for search forms
- Performance optimization of database queries

## [1.3] - Initial Stable Release

### Added
- Basic FooGallery integration with WordPress search
- Search functionality for gallery titles
- Search in image metadata
- Initial support for FooGallery post types

### Known Limitations
- Limited to gallery title search
- Basic metadata search without optimization
- No translation support

---

## Upgrade Guide

### From 2.0 to 2.0.1

This is a bug fix release. Simply upgrade to get working image search functionality.

### From 1.3 to 2.0+

The upgrade is backward compatible. No configuration changes required.

**What's new:**
- Better search results for image descriptions
- Improved performance
- Enhanced documentation
- Full GPL v2 compliance

**Migration steps:**
1. Deactivate version 1.3
2. Remove old plugin files
3. Install version 2.0.1 as new plugin
4. No data loss - all galleries and images remain intact

**Breaking changes:**
- None - fully backward compatible

---

## Planned Features (Future Versions)

### Version 2.2
- Search result count display
- Advanced search filters
- Search analytics

### Version 2.3
- REST API endpoints for search
- Autocomplete suggestions
- Search performance dashboard

### Version 3.0
- Support for image galleries beyond FooGallery
- Custom post type support
- Advanced search operators

---

## Security & Bug Fix Releases

### Security Policy

We take security seriously. If you discover a security vulnerability, please email
security@example.com instead of using the issue tracker.

### Supported Versions

| Version | Released   | End of Support |
|---------|------------|----------------|
| 2.0.1   | 2026-12-10 | 2027-12-10    |
| 2.0     | 2026-12-02 | 2026-12-10    |
| 1.3     | 2024-09-01 | 2025-09-01    |

---

## Credits

- **Lead Developer**: Christian Schneider
- **Contributors**: Community contributors welcome
- **License**: GNU GPL v2 or later

---

## Notes

### Version 2.0.1 Fixes
- Corrected fundamental database query logic
- Properly implements FooGallery attachment linking
- Full testing with real database structure

### Database Schema
No database schema changes are made by this plugin. All data stored by FooGallery
is used as-is from the postmeta table. Attachment data is read from WordPress 
attachment posts.

---

For detailed information about changes, please see the [Git Commit History](https://github.com/chrisschnei/foogallery-search/commits/main).

