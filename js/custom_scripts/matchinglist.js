$(document).ready(function() {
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
$(document).ready(function() {
    $('#dataTable2').DataTable({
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
$(document).ready(function() {
    $('#dataTable3').DataTable({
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
$(document).ready(function() {
    $('#dataTable4').DataTable({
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
$(document).ready(function() {
    $('#dataTable5').DataTable({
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
$(document).ready(function() {
    $('#dataTable6').DataTable({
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
$(document).ready(function() {
    $('#dataTable7').DataTable({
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
$(document).ready(function() {
    $('#dataTable8').DataTable({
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


function SelectTabs(tabList){
    for(let i=0;i<tabList.length ; i++){
        console.log(tabList[i])
        $(`#${tabList[i]}`).click(function(e){
            sessionStorage.setItem('tab' , e.target.id)
        })
    }    
}



let tabIds = ['fir-tab' , 'csr-tab' , 'sms-tab' , 'upi-tab' , 'email-tab' , 'domin-tab' , 'social-tab' , 'imei-tab']

SelectTabs(tabIds)