// Validate lost item form
function validateLostForm() {
    return validateReport("date_lost");
}

// Validate found item form
function validateFoundForm() {
    return validateReport("date_found");
}

// Check the report information
function validateReport(dateId) {
    var form = document.querySelector("form");
    var name = document.getElementById("item_name").value.trim();
    var description = document.getElementById("description").value.trim();
    var location = document.getElementById("location").value.trim();
    var fullname = document.getElementById("fullname").value.trim();
    var email = document.getElementById("email").value.trim();
    var phone = document.getElementById("phone").value;
    var date = document.getElementById(dateId).value;

    if (name == "" || description == "" ||
        location == "" || fullname == "") {
        alert("Please complete all required fields.");
        return false;
    }

    var emailPattern = /^[a-zA-Z0-9._%+-]+@(student\.)?squ\.edu\.om$/i;

    if (!emailPattern.test(email)) {
        alert("Please enter a valid SQU email.");
        return false;
    }

    if (phone != "" && !/^[0-9]{8}$/.test(phone)) {
        alert("Phone number must contain 8 digits.");
        return false;
    }

    if (date == "" || new Date(date + "T00:00:00") > new Date()) {
        alert("Please enter a valid date.");
        return false;
    }

    form.classList.add("was-validated");

    if (!form.checkValidity()) {
        alert("Please check all required fields.");
        return false;
    }

    return true;
}
