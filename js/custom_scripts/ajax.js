
// to store a caase information
$('#caseForm').on('submit', function(e) {
    e.preventDefault();
    let formData = $('#caseForm').serialize();
    console.log(formData);

    $.ajax({
        type: 'POST',
        url: 'functions/caseFunction.php',
        data: {
            'formData': formData,
            'request_type': 'save'
        },
        success: function(response) {
           const data = JSON.parse(response);
            $('#caseForm').trigger("reset");
            if (data.status === 'success') {
                console.log(data.message);
                $('#alert-message').removeClass('d-none alert-danger').addClass('alert-success').text(data.message);
                $('#alert-message').fadeIn();
                setTimeout(function() {
                    $('#alert-message').fadeOut();
                }, 3000);
            } else {
                $('#alert-message').removeClass('d-none alert-success').addClass('alert-danger').text(data.message);
                $('#alert-message').fadeIn();
                setTimeout(function() {
                    $('#alert-message').fadeOut();
                }, 3000);
            }
        },
        error: function(xhr, status, error) {
            console.log(response);
        }
    });

});

