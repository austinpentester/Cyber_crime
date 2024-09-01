$(document).ready(function() {
    $('#dataTable').DataTable();
    $('#dataTable2').DataTable();
    // JavaScript to hide the alert after 3 seconds
    setTimeout(function() {
        $(".alert-success").fadeOut("slow", function() {
            $(this).remove();
        });
    }, 2000); // Time in milliseconds (2000 ms = 2 seconds)
});

$(document).ready(function() {
    $('#district1').change(function() {
        var selectedValue = $(this).val();
        console.log(selectedValue);
        $.ajax({
            url: window.location.href, // Update URL to the current script
            type: 'POST',
            data: {
                value: selectedValue
            },
            success: function(response) {
                try {
                    var data = JSON.parse(response);
                    console.log(data);
                    var options = '<option value="">Select Sub division</option>';
                    for (var i = 0; i < data.length; i++) {
                        options += '<option value="' + data[i] + '">' + data[i] +
                            '</option>';
                    }
                    $('#sub_division').html(options);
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

console.log('hello from station.js')