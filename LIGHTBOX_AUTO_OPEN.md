# FooGallery lightbox auto-open

Search results for a gallery link directly to a published page or post
containing its FooGallery block or shortcode. If more than one contains it, the
one with the lowest post ID is selected. The plugin also supports the
`_foogallery` post metadata fallback.

When an attachment matches the search, the link includes `foogallery-id` and
the zero-based `foogallery-image` index. On the destination page, the plugin
waits for FooGallery to initialize and clicks that gallery thumbnail, so its
configured lightbox and captions are used. A gallery-title match without an
image match opens the containing page without a lightbox.

Older `?foogallery=slug&image=index` links continue to redirect to the
containing page, including index zero. If no containing page is found for a
new search result, the original gallery permalink is retained.

Auto-opening requires JavaScript, an initialized FooGallery instance, and a
lightbox configured for the gallery. If the gallery or image cannot be found,
the browser console reports a warning.
