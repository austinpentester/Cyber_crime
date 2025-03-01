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


$(document).ready(function () {
    console.log('from ready function');
    if ($('#public-access-key').val() == "") {
        $('#create-link').text('Create');
    } else {
        $('#create-link').text('Reset');
    }
});



$('#create-link').on('click', function(e){
    let recordId = $('#record-id').val();
    $.ajax({
        type: 'POST',
        url: 'Ajax/ajax.php',
        data: {
            'record_id': recordId,
            'request_type': 'create-url'
        },
        success: function(response) {
            let baseUrl = window.location.origin;
            const data = JSON.parse(response);
            if (data.status === 'success') {
                let publicLink = baseUrl+"/view_case.php?record_id="+btoa(recordId)+"&public_key="+data.data;
                $('#public-access-key').val('');
                $('#public-access-key').val(publicLink);
                $('#create-link').text('Reset');
            }
        },
        error: function(xhr, status, error) {
            console.log(response);
        }
    });
})

$('#copy-public-key').on('click', function(e){
    let textToCopy = $('#public-access-key').val();
    navigator.clipboard.writeText(textToCopy).then(function () {
        $('#copy-public-key').text('Copied!')
    }).catch(function (error) {
        $('#copy-public-key').text('error!')
    });
})

$('#district1').on('change', function(e){
    let districtId = $(this).val();
    $.ajax({
        type: 'POST',
        url: 'Ajax/ajax.php',
        data: {
            'id': districtId,
            'request_type': 'get-sub-division'
        },
        success: function(response) {
            const data = JSON.parse(response);
            if (data.status === 'success') {
                var options = '<option value="">Select Sub Division</option>';
                $.each(data.data, function(index, item) {
                    options += '<option value="' + item.id + '">' + item.Division + '</option>';
                });
                $('#sub_division').html(options);
            }
        },
        error: function(xhr, status, error) {
            console.log(response);
        }
    });
})



$('#sub-division-fetch').on('change', function(e){
    console.log('triger working fine');
    let subDivision = $(this).val();
    $.ajax({
        type: 'POST',
        url: 'Ajax/ajax.php',
        data: {
            'id': subDivision,
            'request_type': 'get-station-limit'
        },
        success: function(response) {
            const data = JSON.parse(response);
            if (data.status === 'success') {
                var options = '<option value="">Select Station Limit</option>';
                $.each(data.data, function(index, item) {
                    options += '<option value="' + item.id + '">' + item.station_Limit + '</option>';
                });
                $('#station-Limit').html(options);
            }
        },
        error: function(xhr, status, error) {
            console.log(response);
        }
    });
})

$('#on-track-beneficiary, #on-track-account-freeze, #on-track-social-media').on('change', function(e) {
    let recordId = $('#hiddden-record-id').val();
    let name = $(this).attr('data-name');
    let stateValue = 0;
    if($(this).is(':checked')){
        stateValue = 1;
    }
    $.ajax({
        type: 'POST',
        url: 'Ajax/ajax.php',
        data: {
            'record_id': recordId,
            'request_type': 'ontrack',
            'name' : name,
            'state': stateValue
        },
        success: function(response) {
            const data = JSON.parse(response);
            if (data.status === 'success') {
                console.log('sucess');
            }
        },
        error: function(xhr, status, error) {
            console.log(response);
        }
    });
})