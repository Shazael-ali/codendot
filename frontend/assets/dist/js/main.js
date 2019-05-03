$(document).ready(function () {
    // page loader
    //setTimeout(function () {
        $('body').removeClass('loader-init').addClass('loaded');
    //}, 1000);
    $(window).bind('beforeunload', function () {
        $('body').removeClass('loaded').addClass('reload');
    });
});