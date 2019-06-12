$(document).ready(function () {
    // page loader
    $('body').removeClass('loader-init').addClass('loaded');
    $(window).bind('beforeunload', function () {
        $('body').removeClass('loaded').addClass('reload');
    });
    // on page scroll
    $(window).scroll(function() {
        var weight = $(window).scrollTop();
        if(weight > 0){
            $('body').addClass('header-min');
        }else{
            $('body').removeClass('header-min');
        }
    });
    // prevent showing the ghost preview by showing empty/transparent image
    document.addEventListener("dragstart", function( event ) {
        var img = new Image();
        img.src = 'data:image/gif;base64,R0lGODlhAQABAIAAAAUEBAAAACwAAAAAAQABAAACAkQBADs=';
        event.dataTransfer.setDragImage(img, 0, 0);
    }, false);
});