const togglePassword = document.querySelector(".toggle-password");
const passwordInput = document.querySelector("#password");

if (togglePassword && passwordInput) {
    togglePassword.addEventListener("click", function () {

        const isHidden = passwordInput.type === "password";

        passwordInput.type = isHidden ? "text" : "password";

        togglePassword.textContent = isHidden ? "Ẩn" : "Hiện";

        togglePassword.setAttribute(
            "aria-label",
            isHidden ? "Ẩn mật khẩu" : "Hiện mật khẩu"
        );

    });
}