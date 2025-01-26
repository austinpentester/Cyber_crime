console.log('hello from script file');

$('#usertable').DataTable();
$('#dataTable').DataTable();
$('#ac-table-crime-section').DataTable();
$('#socialMedia-table-crime-section').DataTable();
$('#upi-table-crime-section').DataTable();
$('#sms-table-crime-section').DataTable();
$('#imei-table-crime-section').DataTable();
$('#email-table-crime-section').DataTable();
$('#domain-table-crime-section').DataTable();
$('#accused-table-crime-section').DataTable();
$('#mobilenumber-table-crime-section').DataTable();
$('#add-social-media-table').DataTable();


$(document).ready(function() {
    $('.select-to').select2();
    $('.select-to').select2({
      width: '100%'
    });
});

let userRole= $.cookie('role');
$('#sub-category-table').DataTable();
$('#bank-name-table').DataTable();


setTimeout(function () {
  var alertElement = document.getElementById("alertMessage");
  if (alertElement) {
    alertElement.style.display = "none";
  }
}, 3000);

$(document).ready(function () {
    $("#moneyloss").hide();
    $("#complint_type").change(function () {
    $('#money_lost').val('');
        var selected = $("#complint_type").val();
        if (selected == 1) {
            $("#moneyloss").show();
            $("#money_lost").attr("required", "required");
        } else {
            $("#moneyloss").hide();
            $("#money_lost").removeAttr("required");
        }
    });
});



if(userRole != 'user'){
    $('.case-delete-button').addClass('disabled-link');
}




setTimeout(function() {
    $(".alert-success").fadeOut("slow", function() {
        $(this).remove();
    });
}, 2000); 


$(document).on("click", ".edit-account-number", function () {

    let accountId = $(this).val();
    let clickedRow = $(this).closest("tr");
    let accountNumber = clickedRow.find(".accnumber").text();
    let accountHolderName = clickedRow.find(".accountholder").text();
    let bankName = clickedRow.find(".bankname").text();
    let ifscCode = clickedRow.find(".ifsccode").text();
    let branchName = clickedRow.find(".branchName").text();
    let amount = clickedRow.find(".amount_text").text();
    let transactionDate = clickedRow.find(".transactiondate").text();
    let rrn = clickedRow.find(".rrn_text").text();
    let toAddress = clickedRow.find(".to_address").text();
    $('#account_number').val(accountNumber);
    $('#acc_holder_name').val(accountHolderName);
    $('#bank_name_value').val(bankName).trigger('change');
    $('#ifsc_code_value').val(ifscCode);
    $('#branch_Name_value').val(branchName);
    $('#amount').val(amount);
    $('#transaction_date').val(transactionDate);
    $('#rrn').val(rrn);
    $('#to_address').val(toAddress);
    $('#accountnumber-id').val(accountId);

    $('#add-accountnumber-btn').text("Update");
    $('#request-type-value').val('update');

});

// convert CSR to FIR

$('#csrToFir').on('change', function() {
    if ($(this).prop('checked')) {
        $('#firNumber').prop('disabled', false);
        $('#convert-button').prop('disabled', false);
    } else {
        $('#firNumber').prop('disabled', true);
        $('#convert-button').prop('disabled', true);
    }
});

