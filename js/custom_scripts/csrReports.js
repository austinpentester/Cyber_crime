$(document).ready(function() {

    // this is for data table code
    $('#dataTable1').DataTable({
        dom: 'Bfrtip',
        lengthChange: true,
        lengthMenu: [
            [10, 25, 50, -1],
            [10, 25, 50, "All"]
        ],
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ],

    });




});


console.log('hello world from new file')