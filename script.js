$(document).ready(function () {

    $("#registrationForm").submit(function (event) {
        event.preventDefault();

        $("#result").empty();

        $("#result").append(
            $("<h2>").text("Registration Successful!")
        );

        $(this).serializeArray().forEach(function (field) {
            $("#result").append(
                $("<p>").text(field.name + ": " + field.value)
            );
        });

        $("#result").hide().fadeIn(500);
    });

    $("#registrationForm").on("reset", function () {
        $("#result").empty();
    });

});