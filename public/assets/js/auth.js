const toggle = document.getElementById("togglePassword");

if (toggle) {
    toggle.addEventListener("click", function () {
        const password = document.getElementById("password");

        if (password.type === "password") {
            password.type = "text";

            this.innerHTML = '<i class="fa-solid fa-eye-slash"></i>';
        } else {
            password.type = "password";

            this.innerHTML = '<i class="fa-solid fa-eye"></i>';
        }
    });
}
