function showOptionData() {
    if (document.getElementById("maximum").checked) {
        document.getElementById("optionmaximum").hidden = false;
        document.getElementById("optionpilihan").hidden = true;
        document.getElementById("toolTipMax").hidden = false;
        document.getElementById("toolTipOpt").hidden = true;
    } else if(document.getElementById("option").checked) {
        document.getElementById("optionmaximum").hidden = true;
        document.getElementById("optionpilihan").hidden = false;
        document.getElementById("toolTipMax").hidden = true;
        document.getElementById("toolTipOpt").hidden = false;
    }
}

function showPeriodData() {
    if (document.getElementById("once").checked) {
        document.getElementById("once-option").hidden = false;
        document.getElementById("monthly-option").hidden = true;
    } else if(document.getElementById("monthly").checked) {
        document.getElementById("once-option").hidden = true;
        document.getElementById("monthly-option").hidden = false;
    }
}

if ($(".number-separator")[0]) {
    var ab = new AutoNumeric.multiple('.number-separator', {
        allowDecimalPadding: false,
        minimumValue: 0,
        decimalCharacter: ",",
        digitGroupSeparator: ".",
        defaultValueOverride: "",
        modifyValueOnWheel: false,
    });
}

$(".time-span").datepicker({
    format: "dd/mm/yyyy",
    language: "id"
});

function resetCreate() {
    $(".input-daterange").datepicker('clearDates');
    $(".label-date div:nth-child(1)").html(0);
    $(".label-date div:nth-child(3)").html(0);

    document.getElementById("main-form").reset();
    $("#month_of_month").empty().trigger('change');
    $("#day_of_month").empty().trigger('change');
    $("#year_of_year").empty().trigger('change');
    $("#month_of_year").empty().trigger('change');
    $("#day_of_year").empty().trigger('change');
    if (document.getElementById("maximum").checked) {
        document.getElementById("optionmaximum").hidden = false;
        document.getElementById("optionpilihan").hidden = true;
        document.getElementById("toolTipMax").hidden = false;
        document.getElementById("toolTipOpt").hidden = true;
    } else if(document.getElementById("option").checked) {
        document.getElementById("optionmaximum").hidden = true;
        document.getElementById("optionpilihan").hidden = false;
        document.getElementById("toolTipMax").hidden = true;
        document.getElementById("toolTipOpt").hidden = false;
    }

    if (document.getElementById("once").checked) {
        document.getElementById("once-option").hidden = false;
        document.getElementById("monthly-option").hidden = true;
    } else if(document.getElementById("monthly").checked) {
        document.getElementById("once-option").hidden = true;
        document.getElementById("monthly-option").hidden = false;
    }
}

function resetEdit() {
    $(".input-daterange").datepicker('clearDates');
    $(".label-date div:nth-child(1)").html(0);
    $(".label-date div:nth-child(3)").html(0);

    document.getElementById("main-form").reset();
    var month_month = $('#hidden_month_month').val();
    var day_month = $('#hidden_day_month').val();
    if (document.getElementById("maximum").checked) {
        document.getElementById("optionmaximum").hidden = false;
        document.getElementById("optionpilihan").hidden = true;
        document.getElementById("toolTipMax").hidden = false;
        document.getElementById("toolTipOpt").hidden = true;
    } else if(document.getElementById("option").checked) {
        document.getElementById("optionmaximum").hidden = true;
        document.getElementById("optionpilihan").hidden = false;
        document.getElementById("toolTipMax").hidden = true;
        document.getElementById("toolTipOpt").hidden = false;
    }

    if (document.getElementById("once").checked) {
        document.getElementById("once-option").hidden = false;
        document.getElementById("monthly-option").hidden = true;

    } else if(document.getElementById("monthly").checked) {
        document.getElementById("once-option").hidden = true;
        document.getElementById("monthly-option").hidden = false;
        $("#month_of_month").select2({
            theme: "bootstrap"
        }).val(month_month).trigger('change.select2');
        $("#day_of_month").select2({
            theme: "bootstrap"
        }).val(day_month).trigger('change.select2');
        $("#year_of_year").empty().trigger('change');
        $("#month_of_year").empty().trigger('change');
        $("#day_of_year").empty().trigger('change');
    }
}