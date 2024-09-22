$(document).ready(function() {

    let tab = sessionStorage.getItem('tab')
    console.log('on page load' , tab)
    let element = document.getElementById(`${tab}`)
    element.click()


    $('#dataTable').DataTable({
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
// JavaScript to hide the alert after 3 seconds
$(document).ready(function() {
    setTimeout(function() {
        $(".alert-success").fadeOut("slow", function() {
            $(this).remove();
        });
    }, 2000); // Time in milliseconds (3000 ms = 3 seconds)
});


console.log('hello from case file')


function tabSelector(arr){
    for(let i=0;i<=arr.length;i++){
        console.log(arr[i])
        $(`#${arr[i]}`).click(function(e){
            console.log('current tab key : ' , sessionStorage.getItem('tab'))
            sessionStorage.setItem('tab', e.target.id);
        })
    }
    
}
    
array = ['csr-tab' , 'fir-tab']
tabSelector(array)