$(function () {
	/* ======================================
	* Button ripple
	====================================== */
	"use strict";
	[].map.call(document.querySelectorAll('[anim="ripple"]'), (el) => {
		el.addEventListener("click", (e) => {
			e = e.touches ? e.touches[0] : e;
			const r = el.getBoundingClientRect(),
				d = Math.sqrt(Math.pow(r.width, 2) + Math.pow(r.height, 2)) * 2;
			el.style.cssText = `--s: 0; --o: 1;`;
			el.offsetTop;
			el.style.cssText = `--t: 1; --o: 0; --d: ${d}; --x:${e.clientX - r.left}; --y:${
				e.clientY - r.top
			};`;
		});
	});

	/* ======================================
    * Custom file input
    ====================================== */
	$(".custom-file-input").on("change", function () {
		let fileName = $(this).val().split("\\").pop();
		$(this).next(".custom-file-label").addClass("selected").html(fileName);
	});

    /* ======================================
    * Prevent clicking a link if scroll on mobile
    ====================================== */
    // var disable_click_flag = false;

    // $(window).scroll(function() {
    //     disable_click_flag = true;

    //     clearTimeout($.data(this, 'scrollTimer'));

    //     $.data(this, 'scrollTimer', setTimeout(function() {
    //         disable_click_flag = false;
    //     }, 250));
    // });

    // $("#menu").on("click", "a", function(e) {
    //     if( disable_click_flag ){
    //         e.preventDefault();
    //     }
    // });
});