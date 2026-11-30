
console.log("StyleCraft login.js loaded!");

async function checkPassword(password, saltBase64) {
    const saltString = atob(saltBase64);

    const salt = Uint8Array.from(
        saltString,
        character => character.charCodeAt(0)
    );

    const encoder = new TextEncoder();

    const key = await crypto.subtle.importKey(
        "raw",
        encoder.encode(password),
        "PBKDF2",
        false,
        ["deriveBits"]
    );

    const hash = await crypto.subtle.deriveBits(
        {
            name: "PBKDF2",
            salt: salt,
            iterations: 310000,
            hash: "SHA-256"
        },
        key,
        256
    );

    return btoa(
        String.fromCharCode(...new Uint8Array(hash))
    );
}

document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("login-form");
    const message = document.getElementById("login-message");

    if (!form || !message) {
        console.error("Login form or message not found.");
        return;
    }

    form.addEventListener("submit", async function (event) {
        event.preventDefault();

        const email = document.getElementById("email")
            .value.trim().toLowerCase();
        const password = document.getElementById("password").value;

        message.style.color = "red";

        if (!email || !password) {
            message.textContent = "Please enter your email and password.";
            return;
        }

        if (!window.crypto || !crypto.subtle) {
            message.textContent =
                "Please open the website using VS Code Live Server.";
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
                message.textContent =
                    "Account not found. Please sign up first.";
                return;
            }

            if (!user.passwordHash || !user.salt) {
                message.textContent =
                    "This old account has no password record. Please sign up again using this email.";
                return;
            }

            const enteredHash = await checkPassword(
                password,
                user.salt
            );

            if (enteredHash !== user.passwordHash) {
                message.textContent =
                    "Incorrect email or password.";
                return;
            }

            // Demo-only session; not secure authentication.
            sessionStorage.setItem(
                "stylecraftLoggedIn",
                user.email
            );

            message.style.color = "green";
            message.textContent =
                "Login successful! Opening your dashboard...";

            window.location.href = "Dashboard.html";

        } catch (error) {
            console.error("Login error:", error);
            message.style.color = "red";
            message.textContent =
                "Unable to log in. Please try again.";
        }
    });
});
