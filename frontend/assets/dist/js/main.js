$(document).ready(function () {
    // page loader
    $('body').removeClass('loader-init').addClass('loaded');
    $(window).bind('beforeunload', function () {
        $('body').removeClass('loaded').addClass('reload');
    });
    // on page scroll
    $(window).scroll(function () {
        var weight = $(window).scrollTop();
        if (weight > 0) {
            $('body').addClass('header-min');
        } else {
            $('body').removeClass('header-min');
        }
    });
    $(window).trigger('scroll');
    // prevent showing the ghost preview by showing empty/transparent image
    document.addEventListener("dragstart", function (event) {
        var img = new Image();
        img.src = 'data:image/gif;base64,R0lGODlhAQABAIAAAAUEBAAAACwAAAAAAQABAAACAkQBADs=';
        event.dataTransfer.setDragImage(img, 0, 0);
    }, false);

    $('.btn-navbar').on('click', function () {
        let container = $('.header-wrapper .navbar-nav');
        let width = container.outerWidth();
        if (width === 0) {
            let w70 = Math.floor(70 * $(window).width() / 100);
            container.animate({width: w70 + "px"}, 300, () => {
                $(this).animate({left: w70 + "px"});
            });
        } else {
            $(this).animate({left: "0"}, 0, () => {
                container.animate({width: 0}, 300);
            });
        }
    });
    $(document).mouseup(function (e) {
        if ($('body').hasClass('mobile')/* || $(window).width() <= 767*/) {
            var container = $('.header-wrapper .navbar-nav');
            var container2 = $('.btn-navbar');

            if (!container.is(e.target)
                && container.has(e.target).length === 0
                && !container2.is(e.target)
                && container2.has(e.target).length === 0) {
                container2.animate({left: "0"}, 0, () => {
                    container.animate({width: 0}, 300);
                });
            }
        }
    });
});

function isMobile() {
    if (navigator.userAgent.match(/Android/i)
        || navigator.userAgent.match(/webOS/i)
        || navigator.userAgent.match(/iPhone/i)
        || navigator.userAgent.match(/iPad/i)
        || navigator.userAgent.match(/iPod/i)
        || navigator.userAgent.match(/BlackBerry/i)
        || navigator.userAgent.match(/Windows Phone/i)
    ) {
        return true;
    } else {
        return false;
    }
}
