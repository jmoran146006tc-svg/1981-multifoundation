const signupForm = document.getElementById("signupForm");
const password = document.getElementById("signupPassword");
const confirmPassword = document.getElementById("confirmPassword");
const message = document.getElementById("signupMessage");

const showPassword = document.getElementById("check");

const loginForm = document.getElementById("loginForm");
const loginUsername = document.getElementById("loginUsername");
const loginPassword = document.getElementById("loginPassword");
const loginMessage = document.getElementById("loginMessage");


if (signupForm) {


    signupForm.addEventListener("submit", function (event) {

        event.preventDefault();

        message.textContent = ""; 

        if (password.value !== confirmPassword.value) {
            message.textContent = "Passwords do not match.";
            message.style.color = "red";
            return;
        }
        const username = document.getElementById("signupUsername").value;
        const email = document.getElementById("signupEmail").value;
        localStorage.setItem(username, password.value, email.value);
        message.textContent = "Signup successful!";
        message.style.color = "green";

        setTimeout(function () {
            window.location.href = "sacrosanct.html";
        }, 1000);
    });

}


if (loginForm) {

    loginForm.addEventListener("submit", function (event) {
        event.preventDefault();
        loginMessage.textContent = "";

        const username = loginUsername.value;
        const password = loginPassword.value;

        const storedPassword = localStorage.getItem(username);

        if (!storedPassword) {
            loginMessage.textContent = "User does not exist";
            loginMessage.style.color = "red";
            return;
        }

        if (storedPassword !== password) {
            loginMessage.textContent = "Password incorrect";
            loginMessage.style.color = "red";
            return;
        }

        loginMessage.textContent = "Login successful!";
        loginMessage.style.color = "green";

        setTimeout(function () {
            window.location.href = "savant.html";
        }, 1000);

    });

}


showPassword.addEventListener("change", function () {
    if (loginForm) {
        loginPassword.type = this.checked ? "text" : "password";
    } 
    if (signupForm) {
        password.type = this.checked ? "text" : "password";
        confirmPassword.type = this.checked ? "text" : "password";
    }
});