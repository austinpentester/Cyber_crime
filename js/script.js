console.log('hello from script file');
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

$('#usertable').DataTable();

$('#dataTable').DataTable();


setTimeout(function() {
    $(".alert-success").fadeOut("slow", function() {
        $(this).remove();
    });
}, 2000); 