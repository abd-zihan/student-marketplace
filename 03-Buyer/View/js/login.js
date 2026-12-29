function validateLogin() {
    var email = document.getElementById("email").value.trim();
    var password = document.getElementById("password").value;
    var error = document.getElementById("error");

    error.textContent = "";

    if (email == "") {
        error.textContent = "Please enter your email.";
        return false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        error.textContent = "Please enter a valid email.";
        return false;
    } else if (password == "") {
        error.textContent = "Please enter your password.";
        return false;
    }

    return true;
}

window.addEventListener("pageshow", function () {
    if (new URLSearchParams(location.search).has("logout")) {
        document.getElementById("password").value = "";
    }
});
