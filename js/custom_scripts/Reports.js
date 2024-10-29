 $(document).ready(function() {
        $('#search').on('keydown', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                $(this).val('');
                $(this).closest('form').submit();
            }
        });
});

$("#filter").click(function(e) {
    $("#filter-win").addClass('active')
})

$("#cancel-filter").click(function(e) {
    $("#filter-win").removeClass('active')
})