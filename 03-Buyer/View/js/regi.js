function validateRegistration() {
    var fullname = document.getElementById("fullname").value.trim();
    var email = document.getElementById("email").value.trim();
    var phone = document.getElementById("phone").value.trim();
    var dob = document.getElementById("dob").value;
    var studyLevel = document.getElementById("studyLevel").value;
    var password = document.getElementById("password").value;
    var confirmPassword = document.getElementById("confirmPassword").value;
    var terms = document.getElementById("terms").checked;
    var error = document.getElementById("error");

    var buyer = document.getElementById("buyer").checked;
    var seller = document.getElementById("seller").checked;
    var male = document.getElementById("male").checked;
    var female = document.getElementById("female").checked;
    var other = document.getElementById("other").checked;

    error.textContent = "";

    if (fullname == "") {
        error.textContent = "Please enter your full name.";
        return false;
    }

    if (email == "") {
        error.textContent = "Please enter your email address.";
        return false;
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        error.textContent = "Please enter a valid email address.";
        return false;
    }

    if (phone == "") {
        error.textContent = "Please enter your phone number.";
        return false;
    }

    if (!/^01[3-9][0-9]{8}$/.test(phone)) {
        error.textContent = "Phone must be 11 digits and start with 013 to 019.";
        return false;
    }

    if (dob == "") {
        error.textContent = "Please select your date of birth.";
        return false;
    }

    if (studyLevel == "") {
        error.textContent = "Please select your class or study level.";
        return false;
    }

    if (password == "") {
        error.textContent = "Please enter your password.";
        return false;
    }

    if (new TextEncoder().encode(password).length > 72) {
        error.textContent = "Password cannot exceed 72 bytes.";
        return false;
    }
    if (password.length < 6) {
        error.textContent = "Password must be at least 6 characters.";
        return false;
    }

    if (
        !/[A-Z]/.test(password) ||
        !/[a-z]/.test(password) ||
        !/[0-9]/.test(password) ||
        !/[^A-Za-z0-9]/.test(password)
    ) {
        error.textContent =
            "Password needs a capital letter, a small letter, a number and a special character.";
        return false;
    }

    if (confirmPassword == "") {
        error.textContent = "Please confirm your password.";
        return false;
    }

    if (password != confirmPassword) {
        error.textContent = "Password and Confirm Password do not match.";
        return false;
    }

    if (male == false && female == false && other == false) {
        error.textContent = "Please select your gender.";
        return false;
    }

    if (buyer == false && seller == false) {
        error.textContent = "Please select your role.";
        return false;
    }

    if (terms == false) {
        error.textContent = "Please agree to the Terms and Conditions.";
        return false;
    }

    return true;
}
