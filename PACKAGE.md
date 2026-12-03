# FooGallery Search Plugin - Package Contents

This document describes all files included in the FooGallery Search plugin package.

## Directory Structure

```
foogallery-search/
├── foogallery-search.php                 # Main plugin file (WordPress entry point)
├── README.md                             # Plugin documentation
├── INSTALLATION.md                       # Installation guide
├── CHANGELOG.md                          # Version history
├── LICENSE                               # GNU GPL v2 License
├── includes/
│   └── class-foogallery-search.php      # Main search class
├── assets/
│   ├── js/
│   │   └── foogallery-search.js         # Frontend JavaScript
│   └── css/
│       └── foogallery-search.css        # Frontend styling
├── languages/                            # Localization files (empty - add translations here)
└── [this file]
```

## File Descriptions

### Root Level Files

#### `foogallery-search.php`
**Type:** PHP Plugin Main File  
**Size:** ~5 KB  
**Purpose:** Main plugin entry point for WordPress  
**Contains:**
- Plugin header with metadata
- Main plugin class `FooGallery_Search_Plugin`
- WordPress hooks and filters registration
- Plugin initialization logic

**Key Classes:**
- `FooGallery_Search_Plugin` - Main plugin controller

**Key Methods:**
- `init()` - Initialize plugin when WordPress loads
- `register_search_shortcode()` - Register the search form shortcode
- `enqueue_scripts()` - Load JavaScript and CSS
- `search_foogallery_galleries()` - Modify search query to include FooGallery
- `search_foogallery_content()` - Extend search WHERE clause for image metadata

#### `README.md`
**Type:** Markdown Documentation  
**Size:** ~8 KB  
**Purpose:** Complete plugin documentation  
**Contains:**
- Plugin description and features
- Requirements
- Installation instructions (3 methods)
- Usage guide
- Configuration options
- Troubleshooting guide
- Developer documentation
- Code examples
- License information

#### `INSTALLATION.md`
**Type:** Markdown Installation Guide  
**Size:** ~9 KB  
**Purpose:** Detailed installation and setup instructions  
**Contains:**
- Step-by-step installation guide (3 methods)
- Post-installation setup
- Configuration instructions
- Troubleshooting solutions
- Database information
- Developer reference

#### `CHANGELOG.md`
**Type:** Markdown Version History  
**Size:** ~4 KB  
**Purpose:** Document changes across versions  
**Contains:**
- Version history and release dates
- Added, changed, fixed, and improved features
- Upgrade guide from previous versions
- Security policy
- Planned features

#### `LICENSE`
**Type:** Text License File  
**Size:** ~35 KB  
**Purpose:** GNU General Public License v2  
**Contains:**
- Complete GPL v2 license text
- Terms and conditions
- Copyright information
- Warranty disclaimer

### Source Code Files

#### `includes/class-foogallery-search.php`
**Type:** PHP Class File  
**Size:** ~4 KB  
**Purpose:** Main search functionality class  
**Contains:**

**Class:** `FooGallery_Search`

**Public Methods:**
- `get_instance()` - Singleton pattern access
- `render_search_form($atts)` - Render shortcode for search form
- `get_foogallery_search_results($search_term)` - Get matching galleries
- `get_matching_images($gallery_id, $search_term)` - Get matching images in gallery
- `extract_image_index($meta_key)` - Extract image ID from meta key
- `get_gallery_attachments($gallery_id)` - Get gallery attachment list

**Usage:**
```php
$search = FooGallery_Search::get_instance();
$results = $search->get_foogallery_search_results('search term');
```

### Asset Files

#### `assets/js/foogallery-search.js`
**Type:** JavaScript  
**Size:** ~2 KB  
**Purpose:** Frontend search form functionality  
**Features:**
- Form event handling
- Input validation
- Keyboard navigation (Enter key)
- Focus management
- Responsive behavior

**Global Object:** `window.FooGallerySearch`

**Functions:**
- `initFooGallerySearch()` - Initialize search forms
- `attachFormHandlers(form)` - Attach event handlers to form

#### `assets/css/foogallery-search.css`
**Type:** CSS Stylesheet  
**Size:** ~1.6 KB  
**Purpose:** Styling for search forms  
**Features:**
- Responsive design (desktop and mobile)
- Dark mode support
- Accessibility styling
- Hover and focus states
- Color scheme variables

**Classes:**
- `.foogallery-search-form` - Container
- `.foogallery-search-wrapper` - Flex container
- `.foogallery-search-input` - Text input
- `.foogallery-search-button` - Submit button
- `.active` - Active state modifier

### Directory: `languages/`
**Type:** Translation Directory  
**Purpose:** Localization files  
**Current Files:** Empty (ready for translations)  
**Usage:** Add `.po` and `.mo` files for translations  
**Text Domain:** `foogallery-search`

## Installation Package Contents Summary

| File/Folder | Type | Size | Purpose |
|------------|------|------|---------|
| foogallery-search.php | PHP | 5 KB | Main plugin file |
| README.md | Docs | 8 KB | Documentation |
| INSTALLATION.md | Docs | 9 KB | Installation guide |
| CHANGELOG.md | Docs | 4 KB | Version history |
| LICENSE | License | 35 KB | GPL v2 License |
| includes/ | Folder | - | Plugin classes |
| class-foogallery-search.php | PHP | 4 KB | Search class |
| assets/ | Folder | - | Frontend assets |
| js/foogallery-search.js | JS | 2 KB | JavaScript |
| css/foogallery-search.css | CSS | 1.6 KB | Styling |
| languages/ | Folder | - | Translations |

**Total Size:** ~71 KB (uncompressed)

## Code Quality Standards

All files in this package follow:

- **WordPress Coding Standards**: https://developer.wordpress.org/coding-standards/
- **PHP Standards**: PSR-2 naming conventions
- **Security Standards**: OWASP top 10 considerations
- **Accessibility**: WCAG 2.1 Level AA compliance

## Licensing

All files in this package are licensed under the GNU General Public License v2 or later.

Each PHP file contains the license header:

```php
/**
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 */
```

## File Dependencies

```
foogallery-search.php
├── depends on: WordPress core
├── loads: class-foogallery-search.php
├── enqueues: foogallery-search.js
└── enqueues: foogallery-search.css

class-foogallery-search.php
├── depends on: WordPress core
├── depends on: FooGallery plugin
└── uses: WordPress database functions

foogallery-search.js
└── depends on: Browser JavaScript (no jQuery required)

foogallery-search.css
└── depends on: Browser CSS (no framework required)
```

## Security Considerations

### File Permissions (Recommended)

After installation, set these permissions:

```bash
# Plugin directory
chmod 755 foogallery-search/

# PHP files
chmod 644 foogallery-search/*.php
chmod 644 foogallery-search/includes/*.php

# Asset files
chmod 644 foogallery-search/assets/js/*
chmod 644 foogallery-search/assets/css/*

# Documentation
chmod 644 foogallery-search/*.md
```

### File Integrity

The plugin uses only WordPress core functions and FooGallery plugin APIs. It doesn't:
- Modify WordPress core files
- Modify FooGallery files
- Create external network connections
- Store external data
- Modify user permissions

## Update Instructions

To update from an older version:

1. Keep the old `foogallery-search/` directory
2. Download the new version
3. Extract to the same location (overwrite files)
4. Reactivate the plugin if it was deactivated
5. No database migration needed

All settings and data are preserved during updates.

## Support & Maintenance

- **Issues**: Report at the plugin repository
- **Documentation**: See README.md and INSTALLATION.md
- **Updates**: Check repository for latest version
- **Community**: Support via plugin repository

## Version Information

- **Current Version**: 2.0
- **Release Date**: December 2, 2026
- **WordPress Compatibility**: 5.0+
- **PHP Compatibility**: 7.2+
- **FooGallery Compatibility**: 1.5+

---

**Last Updated:** December 2, 2026
