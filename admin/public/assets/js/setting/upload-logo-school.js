/**
 * LOGO
 */
function readLogoURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#logoPreview').css('background-image', 'url('+e.target.result +')');
            $('#logoPreview').hide();
            $('#logoPreview').fadeIn(650);
            $('#logoPreview').removeClass("tbr_d-none");
            // $('#logoUpload').addClass("tbr_d-none");
            // $('#logoDestroy').removeClass("tbr_d-none");
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// $(function(){
//     $('#logoDestroy').on("click", function () {
//        $('#logoPreview, #logoDestroy').addClass("tbr_d-none");
//        $('#logoUpload').removeClass("tbr_d-none");
//     });
// });

$('#logo').change(function() {
    readLogoURL(this);
});

/**
 * FAVICON
 */
function readFaviconURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            $('#faviconPreview').css('background-image', 'url('+e.target.result +')');
            $('#faviconPreview').hide();
            $('#faviconPreview').fadeIn(650);
            $('#faviconPreview').removeClass("tbr_d-none");
        }
        reader.readAsDataURL(input.files[0]);
    }
}

$('#favicon').change(function() {
    readFaviconURL(this);
});

/**
 * VALIDATION
 */
function logo(input, uploadBtn, wrapper, img, deleteBtn, empty) {
    $(input).on("change", function () {
        if (checkFileSize(this) === true) {
            $(uploadBtn).addClass("tbr_d-none");
            $(wrapper).removeClass("d-none");
            $(img).attr("src", window.URL.createObjectURL(this.files[0]));
            $(empty).val(0);
        }
    });

    $(deleteBtn).on("click", function () {
        $(uploadBtn).removeClass("tbr_d-none");
        $(wrapper).addClass("d-none");
        $(img).attr("src", "");
        $(input).val(null);
        $(empty).val(1);
    });
}

$(function () {
    let inputLogo = $("input[name='logo']");
    let buttonUploadLogo = $(".btn_upload_logo");
    let logoWrapper = $(".tbr_logo_preview");
    let imgLogo = $(".logo_img");
    let deleteLogo = $(".delete_logo");
    let inputFavicon = $("input[name='favicon']");
    let buttonUploadFavicon = $(".btn_upload_favicon");
    let FaviconWrapper = $(".tbr_favicon_preview");
    let imgFavicon = $(".favicon_img");
    let deleteFavicon = $(".delete_favicon");
    let emptyLogo = $("input[name='empty_logo']");
    let emptyFavicon = $("input[name='empty_favicon']");

    logo(
        inputLogo,
        buttonUploadLogo,
        logoWrapper,
        imgLogo,
        deleteLogo,
        emptyLogo
    );
    logo(
        inputFavicon,
        buttonUploadFavicon,
        FaviconWrapper,
        imgFavicon,
        deleteFavicon,
        emptyFavicon
    );
});

function checkFileSize(target) {
    if (target.name == 'logo') {
        let fileSize = target.files[0].size / 1024 / 1024;
        if (fileSize > 0.5) {
            new PNotify({
                title: "<strong>Gagal!</strong>",
                text: 'Ukuran logo maksimal 500kb!',
                icon: false,
                width: "340px",
                type: "error",
                animate_speed: "fast",
            });
            return false;
        }
        return true;
    }

    if(target.name == 'favicon') {
        let fileSize = target.files[0].size / 1024 / 1024;
        if (fileSize > 0.25) {
            new PNotify({
                title: "<strong>Gagal!</strong>",
                text: 'Ukuran logo maksimal 250kb!',
                icon: false,
                width: "340px",
                type: "error",
                animate_speed: "fast",
            });
            return false;
        }
        return true;
    }
}