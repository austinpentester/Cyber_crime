$(document).ready(function() {
    // $('#district1').change(function() {
    //     var selectedValue = $(this).val();
    //     console.log(selectedValue);
    //     $.ajax({
    //         url: window.location.href,
    //         type: 'POST',
    //         data: { value1: selectedValue },
    //         success: function(response) {
    //             try {
    //                 var data = JSON.parse(response);
    //                 console.log(data);
    //                 var options = '<option value="">Select Sub Division</option>';
    //                 for (var i = 0; i < data.length; i++) {
    //                     options += '<option value="' + data[i] + '">' + data[i] + '</option>';
    //                 }
    //                 $('#sub_division').html(options);
    //             } catch (e) {
    //                 console.error('Parsing error:', e);
    //                 console.error('Response:', response);
    //             }
    //         },
    //         error: function(xhr, status, error) {
    //             console.log('Error:', error);
    //         }
    //     });
    // });

    // $('#sub_division').change(function() {
    //     var selectedValue = $(this).val();
    //     console.log(selectedValue);
    //     $.ajax({
    //         url: window.location.href,
    //         type: 'POST',
    //         data: { value: selectedValue },
    //         success: function(response) {
    //             try {
    //                 var data = JSON.parse(response);
    //                 console.log(data);
    //                 var options = '<option value="">Select Station Limit</option>';
    //                 for (var i = 0; i < data.length; i++) {
    //                     options += '<option value="' + data[i] + '">' + data[i] + '</option>';
    //                 }
    //                 $('#stationLimit').html(options);
    //             } catch (e) {
    //                 console.error('Parsing error:', e);
    //                 console.error('Response:', response);
    //             }
    //         },
    //         error: function(xhr, status, error) {
    //             console.log('Error:', error);
    //         }
    //     });
    // });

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