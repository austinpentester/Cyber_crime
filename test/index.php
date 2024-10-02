<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server-side DataTable with Export</title>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">

    <!-- DataTables Buttons extension CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.7/css/buttons.dataTables.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

    <!-- DataTables Buttons extension JS -->
    <script src="https://cdn.datatables.net/buttons/2.3.7/js/dataTables.buttons.min.js"></script>

    <!-- JSZip for Excel export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

    <!-- PDFMake for PDF export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

    <!-- Buttons for Excel and PDF export -->
    <script src="https://cdn.datatables.net/buttons/2.3.7/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.7/js/buttons.print.min.js"></script>
</head>

<body>
    <table id="serverSideTable" class="display" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>NCRP No</th>
                <th>Case Type</th>
                <th>Father Name</th>
                <th>Actions</th>
            </tr>
        </thead>
    </table>

    <script>
    $(document).ready(function() {
        $('#serverSideTable').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": "server_processing.php",
            "columns": [{
                    "data": "id"
                },
                {
                    "data": "name"
                },
                {
                    "data": "ncrp_no"
                },
                {
                    "data": "case_type"
                },
                {
                    "data": "father_name"
                },
                {
                    "data": "actions",
                    "orderable": false,
                    "searchable": false
                }
            ],
            "dom": 'Bfrtip', // Add 'B' to enable buttons
            "buttons": [{
                    extend: 'excelHtml5',
                    text: 'Export to Excel',
                    title: 'Data Export'
                },
                {
                    extend: 'pdfHtml5',
                    text: 'Export to PDF',
                    title: 'Data Export'
                },
                {
                    extend: 'print',
                    text: 'Print',
                    title: 'Print Preview',
                    customize: function(win) {
                        $(win.document.body).css('font-size', '10pt')
                            .prepend(
                                '<h3>Data Export</h3>'
                            );
                    }
                }
            ]
        });
    });
    </script>
</body>

</html>