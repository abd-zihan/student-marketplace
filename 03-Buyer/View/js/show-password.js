for (const field of document.querySelectorAll(".password-field input")) {
    const button = document.createElement("button");
    button.type = "button";
    button.setAttribute("aria-controls", field.id);
    button.innerHTML = `
        <svg width="21" height="21" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
            <path d="M2 12Q12 -3 22 12Q12 27 2 12Z"/>
            <circle cx="12" cy="12" r="3"/>
            <line x1="4" y1="4" x2="20" y2="20"/>
        </svg>`;
    field.after(button);

    function setVisible(visible) {
        field.type = visible ? "text" : "password";
        button.querySelector("line").style.display = visible ? "" : "none";
        const label = field.id === "confirmPassword" ? "confirmation password" : "password";
        button.title = (visible ? "Hide " : "Show ") + label;
        button.setAttribute("aria-label", button.title);
    }

    setVisible(false);
    button.addEventListener("click", () => setVisible(field.type === "password"));
    window.addEventListener("pageshow", () => setVisible(false));
}
