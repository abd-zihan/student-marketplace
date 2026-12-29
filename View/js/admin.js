const userSearch = document.getElementById("userSearch");
if (userSearch) {
    const select = document.getElementById("warningUser");
    const users = Array.from(select.options).slice(1);

    userSearch.addEventListener("input", function () {
        const query = userSearch.value.trim().toLowerCase();
        const matches = users.filter((user) => user.text.toLowerCase().includes(query));
        const prompt = matches.length ? "Select a user" : "No users found";
        select.replaceChildren(new Option(prompt, ""), ...matches);
        select.value = "";
    });

    userSearch.addEventListener("keydown", function (event) {
        if (event.key === "Enter") event.preventDefault();
    });
}

function validateWarning() {
    var user = document.getElementById("warningUser").value;
    var reason = document.getElementById("warningReason").value;
    var action = document.getElementById("warningAction").value;

    var error = document.getElementById("warningError");
    error.textContent = "";

    if (user == "") {
        error.textContent = "Please select a user.";
        return false;
    } else if (reason == "") {
        error.textContent = "Please enter a reason.";
        return false;
    } else if (action == "") {
        error.textContent = "Please select an action.";
        return false;
    } else {
        return true;
    }
}

function validateAnnouncement() {
    var title = document.getElementById("announcementTitle").value;
    var message = document.getElementById("announcementText").value;
    var audience = document.getElementById("announcementAudience").value;

    var error = document.getElementById("announcementError");
    error.textContent = "";

    if (title == "") {
        error.textContent = "Please enter a title.";
        return false;
    } else if (message == "") {
        error.textContent = "Please enter a message.";
        return false;
    } else if (audience == "") {
        error.textContent = "Please select an audience.";
        return false;
    } else {
        return true;
    }
}

function validateProfile() {
    var name = document.getElementById("profileName").value;
    var email = document.getElementById("profileEmail").value;
    var phone = document.getElementById("profilePhone").value;

    var error = document.getElementById("profileError");
    error.textContent = "";

    if (name == "") {
        error.textContent = "Please enter your name.";
        return false;
    } else if (email == "") {
        error.textContent = "Please enter your email.";
        return false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        error.textContent = "Please enter a valid email.";
        return false;
    } else if (phone == "") {
        error.textContent = "Please enter your phone number.";
        return false;
    } else if (!/^01[3-9][0-9]{8}$/.test(phone)) {
        error.textContent = "Phone must be 11 digits and start with 013 to 019.";
        return false;
    } else {
        return true;
    }
}
