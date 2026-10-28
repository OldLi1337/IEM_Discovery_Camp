// logout.js : the "Log out" pop-up (JavaScript runs in the browser)
// Clicking "Log out" in the navigation bar runs this function.
function logout() {
    if (confirm("Are you sure you want to log out?")) {
        alert("You have logged out. See you next time!");
        window.location.href = "login.html";
    }
}
