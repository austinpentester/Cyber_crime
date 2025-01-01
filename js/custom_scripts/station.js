$(document).ready(function() {
    let tab = sessionStorage.getItem('tab')
    let element = document.getElementById(`${tab}`)
    element.click()
    setTimeout(function() {
        $(".alert-success").fadeOut("slow", function() {
            $(this).remove();
        });
    }, 2000);
});

$('#dataTable').DataTable();
$('#dataTable2').DataTable();
$('#dataTable3').DataTable();

function tabSelector(arr){
    for(let i=0;i<arr.length;i++){
        $(`#${arr[i]}`).click(function(e){
            sessionStorage.setItem('tab', e.target.id);
        })
    }
}
    
array = ['fir-tab' , 'Station-tab']
tabSelector(array)