$("#tbr_hide_ewallet_notif").on("click", function(){
    $("#tbr_ewallet_notif").hide();
    const cookieDomain = $(this).data("cookie-domain");
    const expiredOnOneWeek = new Date(new Date().getTime() + 604800000).toUTCString(); // one week
    const testExpiredOnMinute = new Date(new Date().getTime() + 60 * 1000).toUTCString(); // one minute test
    const userId = $("#tbr_ewallet_notif").attr("data-user-id");
    const cookieName = 'tbr_ewallet_notif_' + userId;

    document.cookie = `${cookieName}=1; expires=${expiredOnOneWeek}; path=/; domain=${cookieDomain}`;

    location.reload();
});