
$(document).ready(function () {

    // 1. Live character counter for Additional Notes
    $("#notes").on("input", function () {
        $("#count").text(this.value.length + "/200");
    }).trigger("input");


    // 2. Allow only digits in the phone number field
    $("#phone").on("input", function () {
        this.value = this.value.replace(/\D/g, "").slice(0, 10);
    });


    // 3. Function to display validation messages
    function setErr(id, message) {

        $('[data-for="' + id + '"]').text(message);

        $("#" + id).toggleClass("invalid", !!message);

        return !message;
    }


    // 4. Client-side form validation
    $("#appForm").on("submit", function (event) {

        let valid = true;

        // Validate name
        valid = setErr(
            "name",
            $.trim($("#name").val()) === ""
                ? "Enter your full name."
                : ""
        ) && valid;


        // Validate email
        valid = setErr(
            "email",
            /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($("#email").val())
                ? ""
                : "Enter a valid email address."
        ) && valid;


        // Validate phone number
        valid = setErr(
            "phone",
            /^\d{10}$/.test($("#phone").val())
                ? ""
                : "Phone number must be 10 digits."
        ) && valid;


        // Validate course selection
        valid = setErr(
            "course",
            $("#course").val()
                ? ""
                : "Please select a course."
        ) && valid;


        // Prevent submission if any validation fails
        if (!valid) {

            event.preventDefault();

            $(".invalid").first().trigger("focus");
        }

    });


    // 5. Print submitted application details
    $("#printBtn").on("click", function () {
        window.print();
    });


    // 6. Automatically scroll to the submitted result
    if ($("#result").length) {

        $("html, body").animate({
            scrollTop: $("#result").offset().top - 20
        }, 400);

    }

});
