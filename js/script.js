document.addEventListener("DOMContentLoaded", function () {
    const togglePasswords = document.querySelectorAll(".toggle-password");

    togglePasswords.forEach(togglePassword => {
        togglePassword.addEventListener("click", function () {
            const passwordInput = this.previousElementSibling;

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                this.innerHTML = "🙈"; // Hide password
            } else {
                passwordInput.type = "password";
                this.innerHTML = "👁️"; // Show password
            }
        });
    });
});
