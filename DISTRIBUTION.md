# Distribution & Package Instructions

This document explains how to package and distribute the FooGallery Search plugin.

## Creating the Installation Package

### Step 1: Prepare Files

Ensure the plugin directory contains:

```
foogallery-search/
├── foogallery-search.php                 ✓ Required
├── includes/
│   └── class-foogallery-search.php      ✓ Required
├── assets/
│   ├── js/
│   │   └── foogallery-search.js         ✓ Recommended
│   └── css/
│       └── foogallery-search.css        ✓ Recommended
├── languages/                            ✓ Required (directory)
├── README.md                             ✓ Recommended
├── INSTALLATION.md                       ✓ Recommended
├── CHANGELOG.md                          ✓ Recommended
├── QUICK_START.md                        ✓ Recommended
├── PACKAGE.md                            ✓ Recommended
└── LICENSE                               ✓ Required
```

**Do NOT include:**
- `.git/` directory
- `.gitignore` file
- `dbs16376106.sql` database dump
- `prompt.txt` notes
- Any temporary files
- IDE configuration files (`.vscode/`, etc.)

### Step 2: Create ZIP Package

Using command line:

```bash
# Navigate to parent directory
cd /home/christian/

# Create ZIP excluding unnecessary files
zip -r foogallery-search.zip foogallery-search/ \
  -x "foogallery-search/.git/*" \
  "foogallery-search/dbs16376106.sql" \
  "foogallery-search/prompt.txt" \
  "foogallery-search/.gitignore" \
  "foogallery-search/.DS_Store"
```

Or using a GUI file manager:
1. Right-click `foogallery-search/` folder
2. Select "Compress" or "Create Archive"
3. Save as `foogallery-search.zip`

### Step 3: Verify Package Contents

```bash
# List ZIP contents
unzip -l foogallery-search.zip | head -30

# Should show:
# Archive:  foogallery-search.zip
#   Length      Date    Time    Name
# ---------  ---------- -----   ----
#       1234  2026-12-02 14:20  foogallery-search/
#       5287  2026-12-02 14:20  foogallery-search/foogallery-search.php
#       4123  2026-12-02 14:20  foogallery-search/includes/class-foogallery-search.php
#       ...
```

## Distribution Methods

### Method 1: Direct Download (Recommended for Users)

**For simple distribution to customers or users:**

1. Upload `foogallery-search.zip` to your website
2. Create a download link: `https://yoursite.com/downloads/foogallery-search.zip`
3. Users download and upload via WordPress admin

**Website Requirements:**
- ZIP file must be publicly accessible
- Recommended: Behind authentication or registration
- Include SHA-256 checksum for verification

**Generate checksum:**
```bash
sha256sum foogallery-search.zip
# Output: a1b2c3d4... foogallery-search.zip
```

### Method 2: WordPress Plugin Repository

**For public distribution (requires review):**

1. Create account at https://wordpress.org/plugins/
2. Submit plugin for review:
   - Follow WordPress plugin standards (already done!)
   - Provide plugin details
   - Upload ZIP file
3. Wait for approval (typically 1-2 weeks)
4. Once approved, plugin appears in WordPress admin search

**Requirements for WP.org:**
- ✅ GPL v2 or compatible license (we have this)
- ✅ Proper readme.txt file (optional for us)
- ✅ No promotional content (we have none)
- ✅ Security best practices (implemented)
- ✅ No third-party code without attribution (none included)

### Method 3: GitHub Releases

**For developers and collaborative distribution:**

```bash
# Create git tag for version
git tag -a v2.0 -m "FooGallery Search v2.0"

# Push tag to GitHub
git push origin v2.0

# Create release on GitHub with ZIP attachment
# Go to: https://github.com/chrisschnei/foogallery-search/releases
# - Click "Create a new release"
# - Tag: v2.0
# - Title: "FooGallery Search v2.0"
# - Description: See CHANGELOG.md
# - Upload: foogallery-search.zip
```

**Users can then:**
- Download from releases page
- Use WP-CLI to install from GitHub

### Method 4: Self-Hosted Updates (Advanced)

**For automatic updates on your website:**

Create a `plugin-manifest.json` file:

```json
{
  "name": "FooGallery Search",
  "slug": "foogallery-search",
  "version": "2.0",
  "homepage": "https://yoursite.com/foogallery-search",
  "description": "Integrates FooGallery galleries into WordPress search",
  "requires": "5.0",
  "tested": "6.5",
  "requires_php": "7.2",
  "author": "Christian Schneider",
  "download_url": "https://yoursite.com/downloads/foogallery-search.zip",
  "last_updated": "2026-12-02T14:30:00Z",
  "sections": {
    "description": "Extend WordPress search to include FooGallery galleries.",
    "installation": "Upload via WordPress admin or use the plugin installer.",
    "changelog": "See CHANGELOG.md for details."
  },
  "banners": {
    "low": "https://yoursite.com/images/banner-772x250.png",
    "high": "https://yoursite.com/images/banner-1544x500.png"
  }
}
```

Then use a plugin like "Orion" or "Easy Updater" to serve updates.

## File Size Optimization

Current package size: ~71 KB (uncompressed)

### Reduce Size (Optional)

**Minify CSS and JavaScript:**

```bash
# Minify CSS
npx csso assets/css/foogallery-search.css -o assets/css/foogallery-search.min.css

# Minify JavaScript
npx terser assets/js/foogallery-search.js -o assets/js/foogallery-search.min.js
```

**Remove documentation for smaller package:**
- Remove README.md, INSTALLATION.md if hosting elsewhere
- Keep LICENSE.txt (required)
- Result: ~40 KB

We recommend keeping documentation for user benefit.

## Quality Assurance Checklist

Before distributing, verify:

- [ ] All files present and no extra files included
- [ ] PHP syntax is valid (if PHP available, run `php -l`)
- [ ] No .git directory in package
- [ ] No database dumps or config files
- [ ] LICENSE file included
- [ ] Plugin header complete and valid
- [ ] Version number updated (if applicable)
- [ ] Tested on WordPress 5.0+
- [ ] Tested with latest FooGallery version
- [ ] All documentation files present
- [ ] SHA-256 checksum generated
- [ ] ZIP file smaller than 5 MB

## Installation Instructions for Users

Create this user-facing guide:

---

### Installation Instructions

**Version:** 2.0  
**Last Updated:** December 2, 2026

#### Requirements
- WordPress 5.0 or higher
- FooGallery plugin (must be installed first)
- PHP 7.2 or higher

#### Installation Steps

1. **Download the Plugin**
   - Download `foogallery-search.zip`
   - Save to your computer

2. **Install via WordPress**
   - Log in to WordPress admin
   - Go to **Plugins → Add New**
   - Click **Upload Plugin**
   - Select the ZIP file
   - Click **Install Now**

3. **Activate**
   - Click **Activate Plugin**
   - You're done!

#### Verification
- Go to **Plugins** in WordPress admin
- Find "FooGallery Search" and confirm it shows as "Active"
- Test by searching your site for a gallery name

#### Need Help?
See the included documentation:
- `README.md` - Complete documentation
- `INSTALLATION.md` - Detailed installation guide
- `QUICK_START.md` - 60-second setup
- `CHANGELOG.md` - Version history

---

## WordPress.org Submission Checklist

If submitting to WordPress Plugin Repository:

- [ ] Plugin header includes: Plugin Name, Description, Version, Author, License, License URI
- [ ] Uses GPL v2 or compatible license
- [ ] Proper readme.txt with headers
- [ ] No minified files required (we have readable code)
- [ ] Uses wp_enqueue_scripts correctly
- [ ] Proper data sanitization (implemented)
- [ ] No external resource dependencies
- [ ] No promotional links or ads
- [ ] Support for minimum WordPress version
- [ ] Tested and confirmed working

## Maintaining Updates

### Update Frequency
- Maintenance releases: As needed for bugs
- Feature releases: Twice yearly
- Security releases: Immediately when needed

### Publishing Updates

1. Update version number in:
   - `foogallery-search.php` header
   - Annotate in CHANGELOG.md

2. Create new ZIP package

3. Test on clean WordPress installation

4. Publish:
   - Upload to distribution channel
   - Create GitHub release
   - Announce via email/blog

## Support for Distributors

### Common Issues

**Q: Can I modify the plugin?**  
A: Yes, it's GPL v2. You must share modifications and maintain attribution.

**Q: Can I sell the plugin?**  
A: Yes, but you must provide source code and maintain GPL license.

**Q: How do I add custom branding?**  
A: Modify plugin header with your name, but keep original author noted.

**Q: Can I include in a package?**  
A: Yes, as long as you include license and don't remove attribution.

## Version Numbering

Using Semantic Versioning (MAJOR.MINOR.PATCH):

- **2.0.0** - Major version (breaking changes)
- **2.1.0** - Minor version (new features, backward compatible)
- **2.1.1** - Patch version (bug fixes)

Current version: **2.0** (2.0.0)

## Marketing Points

When distributing, highlight:

✨ **Easy Installation** - Upload and activate  
✨ **No Configuration** - Works automatically  
✨ **Search Enhancement** - Find galleries by name and image content  
✨ **Performance** - Optimized database queries  
✨ **Open Source** - GPL v2 licensed  
✨ **Well Documented** - Complete guides included  

---

**Last Updated:** December 2, 2026  
**Maintained By:** Christian Schneider
