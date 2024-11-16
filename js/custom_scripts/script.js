setTimeout(function () {
  var alertElement = document.getElementById("alertMessage");
  if (alertElement) {
    alertElement.style.display = "none";
  }
}, 3000);

$(document).ready(function () {
  $("#moneyloss").hide();
  $("#complint_type").change(function () {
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
