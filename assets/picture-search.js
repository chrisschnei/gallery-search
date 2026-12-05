(function($) {
    $(document).ready(function() {
        $('.foogallery-search-form').on('submit', function(e) {
            e.preventDefault();
            var searchQuery = $(this).find('input[name="fooPicture_Search"]').val();
            var url = new URL(window.location.href);
            url.searchParams.set('fooPicture_Search', searchQuery);
            window.location.href = url.toString();
        });
    });
})(jQuery);

