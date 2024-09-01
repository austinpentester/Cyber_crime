   // Hide the alert after 3 seconds
   setTimeout(function() {
    var alertElement = document.getElementById('alertMessage');
    if (alertElement) {
        alertElement.style.display = 'none';
    }
}, 3000); // 3000 milliseconds = 3 seconds



$(document).ready(function() {
    $('#subDivision').change(function() {
        var selectedValue = $(this).val();
        console.log(selectedValue);
        $.ajax({
            url: 'profile.php',
            type: 'POST',
            data: {
                value: selectedValue
            },
            success: function(response) {
                try {
                    var data = JSON.parse(response);
                    var options = '<option value="">Select Station Limit</option>';
                    for (var i = 0; i < data.length; i++) {
                        options += '<option value="' + data[i] + '">' + data[i] + '</option>';
                    }
                    $('#stationLimit').html(options);
                } catch (e) {
                    console.error('Parsing error:', e);
                    console.error('Response:', response);
                }
            },
            error: function(xhr, status, error) {
                console.log('Error:', error);
            }
        });
    });
});


console.log('from profile.js')