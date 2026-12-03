# FooGallery Search Plugin - Quick Start Guide

## What is FooGallery Search?

FooGallery Search is a WordPress plugin that extends the default WordPress search to include FooGallery galleries and images. When someone searches your website, they'll now find your FooGallery images in the search results.

## ⚡ 60-Second Setup

### 1. Install FooGallery First
- If not already installed, install the **FooGallery** plugin from WordPress.org
- This plugin requires FooGallery to work

### 2. Upload This Plugin
- Download the `foogallery-search.zip` file
- In WordPress admin: **Plugins → Add New → Upload Plugin**
- Choose the ZIP file and click **Install Now**

### 3. Activate
- Click **Activate Plugin**
- Done! Your galleries are now searchable

## 🔍 How to Use

### For Website Visitors
Your website's search box now automatically searches:
- Gallery titles and descriptions
- Image captions, descriptions, titles, and alt text

**Example:** Search "Alltag in Polen" or "Noch kann PKP-Intercity" and find the matching galleries and images.

### For Site Owners
Add this shortcode to any page to show a dedicated search form:
```
[foogallery_search]
```

## 📋 Requirements

- ✅ WordPress 5.0 or higher
- ✅ FooGallery plugin installed and activated
- ✅ PHP 7.2 or higher

## 🚀 Key Features

✨ **Automatic Integration** - Works with your existing WordPress search  
✨ **Image Metadata Search** - Searches captions, descriptions, titles, alt text  
✨ **Gallery Search** - Find galleries by name and description  
✨ **Performance Optimized** - Efficient database queries  
✨ **GPL v2 Licensed** - Free and open-source  
✨ **No Configuration** - Works out of the box  

## 📚 Documentation

- **Full Documentation**: See `README.md`
- **Installation Guide**: See `INSTALLATION.md`  
- **Package Contents**: See `PACKAGE.md`
- **Version History**: See `CHANGELOG.md`

## ⚙️ Configuration

**No configuration needed!** The plugin works automatically after activation.

Optionally, customize the search form styling by editing:
```
assets/css/foogallery-search.css
```

## 🐛 Troubleshooting

### "FooGallery Search requires FooGallery"
→ Install and activate FooGallery plugin first

### No search results showing
→ Ensure galleries are **Published** (not Draft)  
→ Ensure images have descriptions or captions  
→ Clear any caching plugins  

### Search is slow
→ This is normal on large sites  
→ Consider adding database indexes  

## 👨‍💻 For Developers

Access search functions programmatically:

```php
$search = FooGallery_Search::get_instance();

// Get matching galleries
$galleries = $search->get_foogallery_search_results('search term');

// Get matching images in a gallery
$images = $search->get_matching_images($gallery_id, 'search term');
```

## 📝 License

GNU General Public License v2 or later

This means:
- ✅ Free to use and modify
- ✅ Can be used commercially
- ✅ Must share improvements back
- ✅ Must include license

See `LICENSE` file for full text.

## 🆘 Support

**Documentation**: Check README.md, INSTALLATION.md, and PACKAGE.md  
**Issues**: Report on the plugin repository  
**Community**: Support via plugin forums  

## 📊 Database

The plugin searches these FooGallery metadata fields:
- `foogallery_attachment_*_caption`
- `foogallery_attachment_*_title`
- `foogallery_attachment_*_description`
- `foogallery_attachment_*_alt`

No additional database tables are created.

## 🔒 Security

✅ Proper input sanitization  
✅ Database query escaping  
✅ WordPress standards compliance  
✅ No external data collection  
✅ No permission changes  

## 📈 Version

**Current Version:** 2.0  
**Released:** December 2, 2026  
**Compatible With:** WordPress 5.0+, FooGallery 1.5+, PHP 7.2+  

## 🎯 Next Steps

1. ✅ Install and activate the plugin
2. ✅ Ensure galleries have good descriptions and captions
3. ✅ Test search with gallery names and image descriptions
4. ✅ Optionally add `[foogallery_search]` shortcode to your site

## 📞 Need Help?

1. Check the **INSTALLATION.md** file for detailed setup
2. Review the **README.md** for comprehensive documentation
3. See the **PACKAGE.md** for file information
4. Check the **CHANGELOG.md** for version history

---

**Happy searching! 🎉**

For more information, see the full documentation in README.md.
