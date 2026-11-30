
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("login-form");
    const message = document.getElementById("login-message");

    if (!form || !message) {
        console.error("Login form elements not found.");
        return;
    }

    form.addEventListener("submit", function (event) {
        event.preventDefault();

        const email = document
            .getElementById("email")
            .value.trim()
            .toLowerCase();

        const password = document
            .getElementById("password")
            .value;

        if (password.length < 8) {
            message.style.color = "red";
            message.textContent =
                "Password must be at least 8 characters.";
            return;
        }

        try {
            const users = JSON.parse(
                localStorage.getItem("stylecraftUsers") || "[]"
            );

            const user = users.find(
                item => item.email === email
            );

            if (!user) {
                message.style.color = "red";
                message.textContent =
                    "Account not found. Please sign up first.";
                return;
            }

            message.style.color = "#17243A";
            message.textContent =
                "Account found, but password verification is not set up yet.";

        } catch (error) {
            console.error("Login error:", error);
            message.style.color = "red";
            message.textContent =
                "Unable to read account data. Please try again.";
        }
    });
});
