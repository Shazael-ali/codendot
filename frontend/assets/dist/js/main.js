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
});