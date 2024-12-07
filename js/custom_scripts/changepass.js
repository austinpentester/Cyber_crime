       // Hide the alert after 3 seconds
       setTimeout(function() {
        var alertElement = document.getElementById('alertMessage');
        if (alertElement) {
            alertElement.style.display = 'none';
        }
    }, 3000); // 3000 milliseconds = 3 seconds

    function validatePassword() {
        var currentPassword = document.getElementById("currentPassword").value;
        var newPassword = document.getElementById("newPassword").value;
        var confirmPassword = document.getElementById("confirmPassword").value;

        if (!currentPassword || !newPassword || !confirmPassword) {
            alert("All fields are required.");
            return false;
        }

        if (newPassword !== confirmPassword) {
            alert("New password and confirm password do not match.");
            return false;
        }

        document.getElementById("changePasswordForm").submit();
    }


console.log('hello from change pass file')