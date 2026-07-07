$(function () {

    function passwordCheck(password) {
        if (
            password.length >= 8 &&
            password.match(/(?=.*[a-z])/) &&
            password.match(/(?=.*[A-Z])/) &&
            password.match(/(?=.*[0-9])/) &&
            password.match(/[-!@#$%^&*()_+|~=`{}\[\]:";'<>?,.\/\\\\/]/)
        ) {
            strength = 3;
        } else if (
            password.length >= 8 &&
            (
                (password.match(/(?=.*[a-z])/) && password.match(/(?=.*[0-9])/)) ||
                (password.match(/(?=.*[a-z])/) && password.match(/(?=.*[A-Z])/))||
                (password.match(/(?=.*[a-z])/) && password.match(/[-!@#$%^&*()_+|~=`{}\[\]:";'<>?,.\/\\\\/]/)) ||
                (password.match(/(?=.*[A-Z])/) && password.match(/(?=.*[0-9])/)) ||
                (password.match(/(?=.*[A-Z])/) && password.match(/(?=.*[a-z])/))||
                (password.match(/(?=.*[A-Z])/) && password.match(/[-!@#$%^&*()_+|~=`{}\[\]:";'<>?,.\/\\\\/]/)) ||
                (password.match(/[-!@#$%^&*()_+|~=`{}\[\]:";'<>?,.\/\\\\/]/) && password.match(/(?=.*[0-9])/)) ||
                (password.match(/[-!@#$%^&*()_+|~=`{}\[\]:";'<>?,.\/\\\\/]/) && password.match(/(?=.*[a-z])/))||
                (password.match(/[-!@#$%^&*()_+|~=`{}\[\]:";'<>?,.\/\\\\/]/) && password.match(/(?=.*[A-Z])/))
            )
        ) {
            strength = 2;
        } else if (
            password.match(/(?=.*[a-z])/) ||
            password.match(/(?=.*[A-Z])/) ||
            password.match(/(?=.*[0-9])/) ||
            password.match(/[-!@#$%^&*()_+|~=`{}\[\]:";'<>?,.\/\\\\/]/)
        ) {
            strength = 1;
        }

        displayBar(strength);
    }

    function displayBar(strength) {
        switch (strength) {
            case 1:
                $("#password-strength span").css({
                    "width": "33%",
                    "background": "#F8374B"
                }).html('asasas');
				$("#password-strength span").addClass('tbr_ps_weak');
				$("#password-strength span").removeClass('tbr_ps_medium tbr_ps_strong');
                $("#password-strength span").html('Lemah');
                addCheckbox();
                break;

            case 2:
                $("#password-strength span").css({
                    "width": "66%",
                    "background": "#FFA800"
                });
				$("#password-strength span").addClass('tbr_ps_medium');
				$("#password-strength span").removeClass('tbr_ps_weak tbr_ps_strong');
                $("#password-strength span").html('Sedang');
                removeCheckbox();
                break;

            case 3:
                $("#password-strength span").css({
                    "width": "100%",
                    "background": "#28AF52"
                });
				$("#password-strength span").addClass('tbr_ps_strong');
				$("#password-strength span").removeClass('tbr_ps_weak tbr_ps_medium');
                $("#password-strength span").html('Kuat');
                removeCheckbox();
                break;

            default:
                $("#password-strength span").css({
                    "width": "0",
                    "background": "#E4007E"
                });
                $("#password-strength span").html('');
                removeCheckbox();
        }
    }

    $("[name='password']").keyup(function () {
        strength = 0;
        var password = $(this).val();
        passwordCheck(password);
    });

    $("[name='password']").on("keyup", function () {
        if ($(this).val() == "") {
            $("#password-strength").addClass('d-none');
        } else {
            $("#password-strength").removeClass('d-none');
        }
    })
});

function addCheckbox() {
    $("#week-password-checkbox").addClass('form-group');
    $("#week-password-checkbox").html(`
    <div class="custom-control custom-checkbox mt-3">
        <input type="hidden" name="weak_password" value="">
        <input type="checkbox" class="custom-control-input form-check-input" name="weak_password" id="weak_password" value="1">
        <label class="custom-control-label form-check-label" for="weak_password">
            Anda yakin ingin melanjutkan dengan pasword lemah?
        </label>
    </div>
    `);
}

function removeCheckbox() {
    $("#week-password-checkbox").removeClass('form-group');
    $("#week-password-checkbox").html(``);
}
