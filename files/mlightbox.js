/* 
 Plugin     : Video Player & Image Lightbox
 */

(function($) {
    $.fn.mlightbox = function(option) {

        var $el = $(this);
        var $preloader = $('.mlightbox#loader');
        var $this = $($el.attr('href'));

        function showLightbox(title, description, src, isVideo) {
            $('.mlightbox-title').html(title);
            $('.mlightbox-subtitle').html(description);

            if (isVideo) {
                var $video = $('.fitvideo', $this);
                $('iframe', $video).attr('src', src);
                $('.mlightbox-content img', $this).hide();
                $video.show();
                $video.fitVids();
            } else {
                $('.mlightbox-content img', $this).attr('src', src).show();
                var $video = $('.fitvideo', $this);
                $video.hide();
                $('iframe', $video).attr('src', '');
            }

            $preloader.fadeIn();

            setTimeout(function(){
                $this.fadeIn(1000);
                var $details = $('.mlightbox-details', $this);
                $details.css({ 'right': -$details.width() + 'px' });
                $details.delay(500).animate({ 'right': '0px' }, 500);
                $('.mlightbox-content', $this).fadeIn(0);
                $(window).trigger('resize');
            }, 500);

            $preloader.delay(500).fadeOut(500);
        }

        $el.click(function(e) {
            e.preventDefault();
            var title = $el.attr('data-title');
            var description = $el.attr('data-description');
            var src = $el.attr('data-src');
            var isVideo = (option == 'video');
            showLightbox(title, description, src, isVideo);
        });

        $('.close-mlightbox', $this).click(function(e) {
            $this.fadeOut();
            $preloader.fadeOut();
            $('.mlightbox-content img', $this).attr('src', 'files/a.htm');
            $('iframe', $this).attr('src', '');
            e.preventDefault();
        });


    };
}(jQuery));