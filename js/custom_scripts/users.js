
$(document).ready(function() {

    let tab = sessionStorage.getItem('tab')
    console.log('on page load' , tab)
    let element = document.getElementById(`${tab}`)
    element.click()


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
    
array = ['fir-tab' , 'csr-tab']
tabSelector(array)

