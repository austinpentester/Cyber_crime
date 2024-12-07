$(document).ready(function() {

    let tab = sessionStorage.getItem('tab')
    let element = document.getElementById(`${tab}`)
    element.click()
    let stab = sessionStorage.getItem('stab')
    let selement = document.getElementById(`${stab}`)
    selement.click()
});

var modal = document.getElementById("myModal");
var modalImg = document.getElementById("img01");
var captionText = document.getElementById("caption");
var images = document.getElementsByClassName("myImg");
for (var i = 0; i < images.length; i++) {
    images[i].onclick = function() {
        modal.style.display = "block";
        modalImg.src = this.src;
        captionText.innerHTML = this.alt;
    }
}
var span = document.getElementsByClassName("close")[0];
span.onclick = function() {
    modal.style.display = "none";
}

function getCookie(name) {
    let value = `; ${document.cookie}`;
    let parts = value.split(`; ${name}=`);
    if (parts.length === 2) return parts.pop().split(';').shift();
}


$(document).ready(function() {
    let role = getCookie('role');
    if (role == 'admin' || role == 'super_admin') {
        $(':input').prop('disabled', true);
    }
});

$(document).ready(function() {
    $('#subDivision').change(function() {
        var selectedValue = $(this).val();
        $.ajax({
            url: 'register.php',
            type: 'POST',
            data: {
                value: selectedValue
            },
            success: function(response) {
                try {
                    var data = JSON.parse(response);
                    var options = '<option value="">Select Station Limit</option>';
                    for (var i = 0; i < data.length; i++) {
                        options += '<option value="' + data[i] + '">' + data[i] +
                            '</option>';
                    }
                    $('#stationLimit').html(options);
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

$(document).ready(function() {
    function tabSelector(arr){
        for(let i=0;i<arr.length;i++){
            $(`#${arr[i]}`).click(function(e){
                sessionStorage.setItem('tab', e.target.id);
            })
        }
        
    }
    array = ['outer-nav-home-tab' , 'outer-nav-vbank-tab' , 'outer-nav-profile-tab' , 'outer-nav-Additional-tab']
    tabSelector(array)
    function subTabSelector(arr){
        for(let i=0;i<arr.length;i++){
            $(`#${arr[i]}`).click(function(e){
                sessionStorage.setItem('stab', e.target.id);
            })
        }
        
    }
    array1 = ['inner-nav-home-tab' , 'inner-nav-profile-tab' , 'nner-nav-contact-tab' , 'inner-nav-upi-tab' , 'inner-nav-sms-tab' , 'inner-nav-email-tab' , 'inner-nav-domin-tab' , 'inner-nav-imei-tab' , 'inner-nav-accused-tab']
    subTabSelector(array1)

});

$('#is_victim').change(function() {
    $('#complainant').toggleClass('d-none', !this.checked);
});
