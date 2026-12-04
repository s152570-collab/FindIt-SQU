
/*
This file validates the questionnaire before sending
the answers to feedback.php.
*/

window.addEventListener("load", function () {

    var form = document.getElementById("feedbackForm");

    if (form == null) {
        return;
    }

    var nameInput = document.getElementById("fullname");
    var emailInput = document.getElementById("email");
    var phoneInput = document.getElementById("phone");
    var commentsInput = document.getElementById("comments");
    var ratingError = document.getElementById("ratingError");

    // Validation rules
    var NAME_RULE = /^[A-Za-z\u0600-\u06FF]{2,}(?:[ '\-][A-Za-z\u0600-\u06FF]{2,}){1,3}$/;

    var EMAIL_RULE = /^(?:s\d{6}@student\.squ\.edu\.om|[a-z]+(?:\.[a-z]+)*@squ\.edu\.om)$/i;

    var PHONE_RULE = /^[279]\d{7}$/;

    var COMMENTS_RULE = /^(?=(?:.*\b[A-Za-z]{3,}\b){3})[\s\S]{15,500}$/;

    // Show validation result
    function showResult(input, isValid) {
        input.classList.toggle("is-valid", isValid);
        input.classList.toggle("is-invalid", !isValid);
    }

    function setMessage(input, text) {
        var message = document.getElementById(input.id + "Feedback");

        if (message !== null) {
            message.textContent = text;
        }
    }

    // Check full name
    function checkName() {
        var value = nameInput.value.trim();
        var ok = NAME_RULE.test(value);

        if (!ok) {
            setMessage(nameInput,
                "Please enter your first name and last name using letters only.");
        }

        showResult(nameInput, ok);
        return ok;
    }

    // Check university email
    function checkEmail() {
        var value = emailInput.value.trim();
        var ok = EMAIL_RULE.test(value);

        if (!ok) {
            if (value === "") {
                setMessage(emailInput, "The email is required.");
            } else {
                setMessage(emailInput,
                    "Use your SQU email, for example s123456@student.squ.edu.om.");
            }
        }

        showResult(emailInput, ok);
        return ok;
    }

    // Check optional phone number
    function checkPhone() {
        var value = phoneInput.value.trim();

        if (value === "") {
            phoneInput.classList.remove("is-valid", "is-invalid");
            return true;
        }

        var ok = PHONE_RULE.test(value);

        if (!ok) {
            setMessage(phoneInput,
                "Enter an Omani number: 8 digits starting with 2, 7 or 9.");
        }

        showResult(phoneInput, ok);
        return ok;
    }

    // Check comments
    function checkComments() {
        var value = commentsInput.value.trim();
        var ok = COMMENTS_RULE.test(value);

        if (!ok) {
            setMessage(commentsInput,
                "Please write 15 to 500 characters, including at least 3 English words of 3 or more letters.");
        }

        showResult(commentsInput, ok);
        return ok;
    }

    // Check rating
    function checkRating() {
        var chosen = form.querySelector('input[name="rating"]:checked');
        var ok = chosen !== null;

        ratingError.classList.toggle("d-none", ok);

        return ok;
    }

    // Validate when the user leaves a field
    nameInput.addEventListener("blur", checkName);
    emailInput.addEventListener("blur", checkEmail);
    phoneInput.addEventListener("blur", checkPhone);
    commentsInput.addEventListener("blur", checkComments);

    // Recommendation slider
    var slider = document.getElementById("recommend");
    var sliderValue = document.getElementById("recommendValue");

    if (slider && sliderValue) {

        slider.addEventListener("input", function () {
            sliderValue.textContent = slider.value;
        });

        slider.addEventListener("change", function () {
            sliderValue.textContent = slider.value;
        });
    }

    // Comments counter
    var counter = document.getElementById("commentsCount");

    commentsInput.addEventListener("input", function () {
        counter.textContent = commentsInput.value.length;
    });

    // Submit the questionnaire
    form.addEventListener("submit", function (event) {

        event.preventDefault();

        var nameOK = checkName();
        var emailOK = checkEmail();
        var phoneOK = checkPhone();
        var commentsOK = checkComments();
        var ratingOK = checkRating();

        if (nameOK && emailOK && phoneOK && commentsOK && ratingOK) {
            form.submit();
        }
    });

    // Reset the questionnaire
    form.addEventListener("reset", function () {

        var fields = [
            nameInput,
            emailInput,
            phoneInput,
            commentsInput
        ];

        for (var i = 0; i < fields.length; i++) {
            fields[i].classList.remove("is-valid", "is-invalid");
        }

        ratingError.classList.add("d-none");
        sliderValue.textContent = "5";
        counter.textContent = "0";

    });

});

