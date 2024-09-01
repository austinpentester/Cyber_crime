$(document).ready(function() {
    $("#moneyloss").hide();
    $("#complint_type").change(function() {
        var selected = $('#complint_type').val();
        console.log(selected);

        if (selected === 'Financial') {
            $("#moneyloss").show();
            $("#money_lost").attr("required", "required");
        } else {
            $("#moneyloss").hide();
            $("#money_lost").removeAttr("required");


        }

    });
});


console.log('hello from fir js')