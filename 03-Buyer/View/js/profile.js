function editProfile() {
    document.getElementById("name").readOnly = false;
    document.getElementById("email").readOnly = false;
    document.getElementById("phone").readOnly = false;
}

function saveProfile() {
    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let message = document.getElementById("message");

    message.className = "message error";

    if (!name || !email || !phone) {
        message.textContent = "Please fill in every field.";
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        message.textContent = "Please enter a valid email.";
    } else if (!/^01[3-9][0-9]{8}$/.test(phone)) {
        message.textContent = "Phone must be 11 digits and start with 013 to 019.";
    } else {
        return true;
    }
    return false;
}

function deleteAccount() {
    return window.confirm("Are you sure you want to delete your account? This cannot be undone.");
}

function logout() {
    window.location.href = "./logout.php";
}

function validatePassword() {
    let p = document.getElementById("new_password").value;
    let confirm = document.getElementById("confirm_password").value;
    let error = document.getElementById("password-error");
    if (new TextEncoder().encode(p).length > 72) {
        error.textContent = "Password cannot exceed 72 bytes.";
        return false;
    }
    if (
        p.length < 6 ||
        !/[A-Z]/.test(p) ||
        !/[a-z]/.test(p) ||
        !/[0-9]/.test(p) ||
        !/[^A-Za-z0-9]/.test(p)
    ) {
        error.textContent = "Use upper and lower case, a number and special character.";
        return false;
    }
    if (p !== confirm) {
        error.textContent = "Passwords do not match.";
        return false;
    }
    return true;
}
