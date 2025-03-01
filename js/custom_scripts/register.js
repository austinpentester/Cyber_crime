$(document).ready(function() {
    document.getElementById("showPassword").addEventListener("change", function() {
        var passwordField = document.getElementById("password");
        var confirmPassword = document.getElementById("confirmPassword");
        if (passwordField.type === "password") {
            passwordField.type = "text";
            confirmPassword.type = "text";
        } else {
            passwordField.type = "password";
            confirmPassword.type = "password";
        }
    });
});


console.log('from register js')