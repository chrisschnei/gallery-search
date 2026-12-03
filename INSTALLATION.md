# FooGallery Search Plugin - Installation & Setup Guide

## Quick Start

This guide will help you install and set up the FooGallery Search plugin to integrate FooGallery galleries into your WordPress default search.

---

## Prerequisites

Before installation, ensure you have:

- **WordPress 5.0+** installed and running
- **FooGallery plugin** installed and activated (version 1.5 or later)
- **PHP 7.2+** on your hosting
- **MySQL 5.6+** or **MariaDB 10.1+**
- Administrator access to your WordPress dashboard

### Verify FooGallery Installation

1. Log in to your WordPress admin panel
2. Navigate to **Plugins**
3. Look for "FooGallery" in the list
4. If not installed, install it first from [foogallery.com](https://www.foogallery.com)

---

## Installation Methods

### Method 1: WordPress Admin Dashboard (Easiest)

This is the recommended method for most users.

#### Step 1: Download the Plugin
- Download `foogallery-search.zip` from the repository
- Or obtain it from your plugin provider

#### Step 2: Upload the Plugin
1. Log in to your WordPress admin dashboard
2. Navigate to **Plugins → Add New**
3. Click the **Upload Plugin** button
4. Click **Choose File** and select `foogallery-search.zip`
5. Click **Install Now**
6. Wait for the installation to complete

#### Step 3: Activate the Plugin
1. After installation, click **Activate Plugin**
2. You should see a success message: "Plugin activated successfully"

#### Verification
- Go to **Plugins** and find "FooGallery Search" in the list
- Status should show "Active" in blue
- You should NOT see any error messages

---

### Method 2: Manual FTP Installation

This method is useful if the WordPress admin upload is disabled.

#### Step 1: Extract the Plugin
1. Download `foogallery-search.zip`
2. Extract it to get the `foogallery-search/` folder

#### Step 2: Upload via FTP
1. Connect to your hosting via FTP client (FileZilla, etc.)
2. Navigate to `/wp-content/plugins/`
3. Upload the entire `foogallery-search/` directory
4. Wait for upload to complete

#### Step 3: Activate in WordPress
1. Log in to your WordPress admin dashboard
2. Navigate to **Plugins**
3. Find "FooGallery Search" in the list
4. Click **Activate**

---

### Method 3: WordPress CLI (For Developers)

If you have WP-CLI installed:

```bash
# Download and install
wp plugin install /path/to/foogallery-search.zip

# Activate the plugin
wp plugin activate foogallery-search

# Verify installation
wp plugin list | grep foogallery-search
```

---

## Post-Installation Setup

### 1. Verify Installation

After activation:

1. Navigate to **Plugins** in WordPress admin
2. Confirm "FooGallery Search" shows as "Active"
3. No error messages should appear

### 2. Prepare Your Galleries

The plugin works best when galleries have:
- **Gallery Title**: Descriptive name (e.g., "Alltag in Polen (April 2026)")
- **Gallery Description**: Details about the gallery
- **Image Captions**: For each image in the gallery
- **Image Descriptions**: Detailed text about images
- **Image Alt Text**: For accessibility

#### How to Add Image Descriptions to FooGallery

1. Go to **FooGallery**
2. Click on your gallery
3. Click **Edit Gallery**
4. Click on an image to edit
5. Add or edit:
   - **Caption**: Short image description
   - **Title**: Image name
   - **Description**: Longer description
   - **Alt Text**: Accessibility text

### 3. Test the Search

#### Basic Search Test
1. Go to your website's frontend
2. Use your site's search box (or add one using `[wp_searchform]`)
3. Search for a term that appears in your gallery (e.g., "Alltag in Polen")
4. Verify gallery results appear

#### Advanced Search Test
1. Search for specific image descriptions (e.g., "Noch kann PKP-Intercity")
2. The gallery containing that image should appear in results
3. Click the gallery link to view the gallery with that image

---

## Configuration

The plugin requires **no configuration** - it works automatically after activation.

However, you can customize the search form appearance using CSS or add the search form to pages/posts:

### Add Search Form to Your Site

Use this shortcode in any page or post:

```
[foogallery_search]
```

This displays a dedicated FooGallery search form.

### Customize Search Form Styling

Edit `assets/css/foogallery-search.css` to match your theme colors:

```css
.foogallery-search-button {
    background-color: #your-color-here;
}
```

---

## Troubleshooting

### Problem: "FooGallery Search requires FooGallery plugin"

**Solution:**
- Install and activate FooGallery plugin first
- Go to **Plugins → Add New**
- Search for "FooGallery"
- Click **Install Now** and **Activate**
- Then activate FooGallery Search

### Problem: No search results for galleries

**Solution:**
1. Verify galleries are **Published** (not Draft)
2. Check images have **captions or descriptions**
3. Clear any caching plugins (WP Super Cache, W3 Total Cache, etc.)
4. Test with a simple search term like your gallery name

**To verify gallery status:**
1. Go to **FooGallery** in WordPress admin
2. Find your gallery in the list
3. Check "Status" column shows "Publish"
4. Click gallery name to edit
5. Ensure "Visibility" is set to "Public"

### Problem: Search is slow

**Solution:**
1. This is normal on large sites with many images
2. Consider adding database indexes:
   - Contact your hosting provider for help
   - Or ask a WordPress developer
3. Use caching plugins to speed up search results

### Problem: Plugin conflicts with other plugins

**Solution:**
1. Temporarily disable other search-related plugins
2. Test if search works
3. Reactivate plugins one-by-one to identify conflict
4. Keep conflicting plugin disabled

### Problem: Search returns too many results

**Solution:**
1. This may be expected if galleries have similar content
2. Try more specific search terms
3. Users can filter results manually on search results page

---

## Database Information

The plugin searches the following FooGallery metadata fields:

```
Post Meta Keys:
- foogallery_attachment_{id}_caption
- foogallery_attachment_{id}_title
- foogallery_attachment_{id}_description
- foogallery_attachment_{id}_alt
```

These are automatically populated by FooGallery when you add images to galleries.

---

## Uninstalling the Plugin

If you need to remove the plugin:

1. Go to **Plugins** in WordPress admin
2. Find "FooGallery Search"
3. Click **Deactivate**
4. Click **Delete**
5. Confirm deletion

**Note:** This removes the plugin code only. All your galleries and images remain intact.

---

## Support for Developers

### Accessing Plugin Functions

You can programmatically use the search:

```php
// Get instance
$search = FooGallery_Search::get_instance();

// Search galleries
$results = $search->get_foogallery_search_results( 'search term' );

// Get matching images in a gallery
$images = $search->get_matching_images( $gallery_id, 'search term' );
```

### Available Classes & Methods

**Class:** `FooGallery_Search`

**Methods:**
- `get_instance()` - Get singleton instance
- `render_search_form( $atts )` - Render search form
- `get_foogallery_search_results( $search_term )` - Get matching galleries
- `get_matching_images( $gallery_id, $search_term )` - Get matching images
- `extract_image_index( $meta_key )` - Extract image ID from meta key
- `get_gallery_attachments( $gallery_id )` - Get gallery attachment IDs

---

## Frequently Asked Questions (FAQ)

### Q: Will this search regular WordPress posts?
**A:** Yes! The plugin extends search to galleries while keeping regular post search active.

### Q: Does it search attachments and media?
**A:** No, only FooGallery galleries and their images.

### Q: Can I exclude certain galleries from search?
**A:** Currently no, but you can disable galleries by setting them to "Draft" status.

### Q: Does it impact site performance?
**A:** Minimal impact. It adds one additional WHERE clause to search queries.

### Q: Is it compatible with other search plugins?
**A:** Most likely yes, but test before using in production. Contact support if issues arise.

### Q: Can I customize the search form?
**A:** Yes, use CSS or customize the shortcode output with custom code.

---

## Next Steps

1. **Add galleries** with detailed descriptions and captions
2. **Test the search** with various terms
3. **Place the search form** on your site using `[foogallery_search]`
4. **Promote search functionality** to your visitors

---

## Support & Documentation

- **Plugin Documentation**: See `README.md`
- **FooGallery Docs**: https://www.foogallery.com/docs/
- **WordPress Support**: https://wordpress.org/support/

---

## Version Information

- **Current Version**: 2.0
- **Last Updated**: December 2026
- **License**: GNU GPL v2 or later

---

## Credits

**Developer:** Christian Schneider  
**Website:** https://www.dampfwolke.de

---

**Happy searching! 🔍**
