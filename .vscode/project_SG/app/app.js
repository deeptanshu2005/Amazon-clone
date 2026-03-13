function goTo(page) {
    window.location.href = page;
}

function goBack() {
    window.history.back();
}

function login() {
    const role = document.querySelector('input[name="role"]:checked').value;

    if (role === "admin") {
        window.location.href = "dashboard.html";
    } else {
        window.location.href = "dashboard.html";
    }
}
function goTo(page) {
    window.location.href = page;
}