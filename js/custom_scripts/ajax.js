
// to store a caase information
$('#caseForm').on('submit', function(e) {
    e.preventDefault();
    let formData = $('#caseForm').serialize();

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

$('#victim-button').on('click', function(e) {
    e.preventDefault();
    let formData = $('#victim-tab').serialize();
    let is_victim = 0;
    if ($('#is_victim').is(':checked')) {
        is_victim = 1;
    }

    $.ajax({
    type: 'POST',
    url: 'functions/ViewcaseFunction.php',
    data: {
        'formData': formData + '&is_victim='+ is_victim,
        'request_type': 'save'
    },
    success: function(response) {
        const data = JSON.parse(response);
        if (data.status === 'success') {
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

$('#victim-bank-details').on('submit', function(e) {
    e.preventDefault();
    let formData = $('#victim-bank-details').serialize();

    $.ajax({
        type: 'POST',
        url: 'functions/ViewcaseFunction.php',
        data: {
            'formData': formData,
            'request_type': 'victim-bank-details'
        },
        success: function(response) {
           const data = JSON.parse(response);
            if (data.status === 'success') {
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