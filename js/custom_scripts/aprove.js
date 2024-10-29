$(document).ready(function() {

    $('#usertable').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": "Ajax/Table/UserTable.php",
            "columns": [{
                    "data": "id"
                },
                {
                    "data": "full_name"
                },
                {
                    "data": "email"
                },
                {
                    "data": "phone_number"
                },
                    {
                    "data": "password"
                },
                {
                    "data": "district"
                },
                {
                    "data": "actions",
                    "orderable": false,
                    "searchable": false
                }
            ],
    });
    
    $('#dataTable').DataTable();

    setTimeout(function() {
        $(".alert-success").fadeOut("slow", function() {
            $(this).remove();
        });
    }, 2000); 
});