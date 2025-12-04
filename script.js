$(document).ready(function () {

    $(".submit-weave").on("mouseenter", function () {
        $(this).css("filter", "brightness(1.2)");
    });

    $(".submit-weave").on("mouseleave", function () {
        $(this).css("filter", "brightness(1)");
    });

    $(".field-input, .field-select, .field-textarea").on("focus", function () {
        $(this).css("box-shadow", "0 0 15px #d8c28f");
    }).on("blur", function () {
        $(this).css("box-shadow", "none");
    });

});
