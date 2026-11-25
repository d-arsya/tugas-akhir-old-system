function showChildData() {
    if (document.getElementById("child").checked) {
        document.getElementById("childData").hidden = false;
    } else {
        document.getElementById("childData").hidden = true;
    }
}

function modalHelp() {
    $.magnificPopup.open({
        type: "inline",
        fixedContentPos: false,
        fixedBgPos: true,
        overflowY: "auto",
        closeBtnInside: true,
        preloader: false,
        midClick: true,
        removalDelay: 300,
        mainClass: "my-mfp-zoom-in",
        modal: true,

        items: {
            src: $("#modalHelp"),
            type: "inline",
        },
    });
}
