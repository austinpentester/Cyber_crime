

$(document).ready(function() {

    let tab = sessionStorage.getItem('tab')
    console.log('on page load' , tab)
    let element = document.getElementById(`${tab}`)
    element.click()


    
    let stab = sessionStorage.getItem('stab')
    console.log('on page load s : ' , stab)
    let selement = document.getElementById(`${stab}`)
    selement.click()


});



// Get the modal
var modal = document.getElementById("myModal");

// Get the modal image and caption
var modalImg = document.getElementById("img01");
var captionText = document.getElementById("caption");

// Get all elements with the class 'myImg'
var images = document.getElementsByClassName("myImg");

// Loop through all images and add a click event
for (var i = 0; i < images.length; i++) {
    images[i].onclick = function() {
        modal.style.display = "block";
        modalImg.src = this.src;
        captionText.innerHTML = this.alt;
    }
}

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks on <span> (x), close the modal
span.onclick = function() {
    modal.style.display = "none";
}



// this function is use to grap a cooki from browswer
function getCookie(name) {
    let value = `; ${document.cookie}`;
    let parts = value.split(`; ${name}=`);
    if (parts.length === 2) return parts.pop().split(';').shift();
}


$(document).ready(function() {
    // this function is use to check user role
    let role = getCookie('role');
    console.log(role);
    if (role == 'admin' || role == 'super_admin') {
        $(':input').prop('disabled', true);
    }
});


$(document).ready(function() {
    $('#subDivision').change(function() {
        var selectedValue = $(this).val();
        console.log(selectedValue);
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
    $('#victim-station-limit').select2();
});

$(document).ready(function() {
    // Check initial state of checkbox
    if ($('#Victim').is(':checked')) {
        $('.complainant').css('display', 'block');
    } else {
        $('.complainant').css('display', 'none');
    }

    // Toggle visibility on checkbox click
    $('#Victim').on('click', function() {
        if ($(this).is(':checked')) {
            $('.complainant').css('display', 'block');
        } else {
            $('.complainant').css('display', 'none');
        }
    });


    

    function tabSelector(arr){
        console.log('function call')
        for(let i=0;i<arr.length;i++){
            console.log(arr[i])
            $(`#${arr[i]}`).click(function(e){
                console.log('current tab key : ' , sessionStorage.getItem('tab'))
                sessionStorage.setItem('tab', e.target.id);
            })
        }
        
    }
        
    array = ['outer-nav-home-tab' , 'outer-nav-vbank-tab' , 'outer-nav-profile-tab' , 'outer-nav-Additional-tab']
    tabSelector(array)
    

    function subTabSelector(arr){
        console.log('function call')
        for(let i=0;i<arr.length;i++){
            console.log(arr[i])
            $(`#${arr[i]}`).click(function(e){
                console.log('current tab key : ' , sessionStorage.getItem('tab'))
                sessionStorage.setItem('stab', e.target.id);
            })
        }
        
    }
        
    array1 = ['inner-nav-home-tab' , 'inner-nav-profile-tab' , 'nner-nav-contact-tab' , 'inner-nav-upi-tab' , 'inner-nav-sms-tab' , 'inner-nav-email-tab' , 'inner-nav-domin-tab' , 'inner-nav-imei-tab' , 'inner-nav-accused-tab']
    subTabSelector(array1)
    



});