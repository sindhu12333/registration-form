$(document).ready(function () {

    $("#regForm").submit(function (e) {

        let phone = $("#phone").val();

        if (!/^\d{10}$/.test(phone)) {
            alert("Please enter a valid 10-digit phone number!");
            e.preventDefault();
        }

        let name = $("#name").val().trim();
        if (name.length < 3) {
            alert("Name must be at least 3 characters!");
            e.preventDefault();
        }
    });

});
