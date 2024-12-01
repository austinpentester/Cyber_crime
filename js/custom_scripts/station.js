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

$(document).ready(function() {
    $('#district1').change(function() {
        let selectedValue = $(this).val();
        $.ajax({
            url: window.location.href,
            type: 'POST',
            data: {
                value: selectedValue
            },
            success: function(response) {
                try {
                    var data = JSON.parse(response);
                    var options = '<option value="">Select Sub division</option>';
                    for (var i = 0; i < data.length; i++) {
                        options += '<option value="' + data[i] + '">' + data[i] +
                            '</option>';
                    }
                    $('#sub_division').html(options);
                } catch (e) {
                    console.error('Parsing error:', e);
                    console.error('Response:', response);
                }
            },
            error: function(xhr, status, error) {
                console.log('Error:', error);
            }
        });
    });
});

function tabSelector(arr){
    for(let i=0;i<arr.length;i++){
        $(`#${arr[i]}`).click(function(e){
            sessionStorage.setItem('tab', e.target.id);
        })
    }
}
    
array = ['fir-tab' , 'Station-tab']
tabSelector(array)