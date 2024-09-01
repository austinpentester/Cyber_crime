// Hide the alert after 3 seconds
setTimeout(function () {
  var alertElement = document.getElementById("alertMessage");
  if (alertElement) {
    alertElement.style.display = "none";
  }
}, 3000); // 3000 milliseconds = 3 seconds

$(document).ready(function () {
  $("#moneyloss").hide();
  $("#complint_type").change(function () {
    var selected = $("#complint_type").val();
    console.log(selected);

    if (selected === "Financial") {
      $("#moneyloss").show();
      $("#money_lost").attr("required", "required");
    } else {
      $("#moneyloss").hide();
      $("#money_lost").removeAttr("required");
    }
  });
});
