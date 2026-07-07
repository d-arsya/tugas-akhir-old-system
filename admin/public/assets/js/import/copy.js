function setTooltip(btn, message) {
    $(btn).tooltip({
        trigger: 'click',
        placement: 'left',
        boundary: 'window'
    });
    $(btn).tooltip('hide')
        .attr('data-original-title', message)
        .tooltip('show');
    }
    function hideTooltip(btn) {
    setTimeout(function() {
        $(btn).tooltip('hide');
    }, 1000);
}
var clipboard = new ClipboardJS('.copy');
clipboard.on('success', function(e) {
    setTooltip(e.trigger, 'Copied!');
    hideTooltip(e.trigger);
});
clipboard.on('error', function(e) {
    setTooltip(e.trigger, 'Failed!');
    hideTooltip(e.trigger);
});