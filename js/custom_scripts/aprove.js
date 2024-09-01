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


console.log('hleo from aprove js')