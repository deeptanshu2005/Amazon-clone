function showForm(formId) {
    const loginForm = document.getElementById("login-form");
    const registerForm = document.getElementById("create-form");

    // Remove active state
    loginForm.classList.remove("active");
    registerForm.classList.remove("active");

    // Small delay for smooth transition
    setTimeout(() => {
        document.getElementById(formId).classList.add("active");
    }, 150);
}
