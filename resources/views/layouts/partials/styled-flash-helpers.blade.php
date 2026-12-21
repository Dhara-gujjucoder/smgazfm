<script>
    function show_success(msg) {
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: msg,
            confirmButtonText: 'OK',
            showCancelButton: false,
            customClass: {
                popup: 'my-custom-popup cust-pop-mess learner-flash-popup',
                title: 'my-custom-title',
                confirmButton: 'btn btn-primary table-sm-btn big-btn greenbg',
                icon: 'my-custom-icon swal2-success'
            }
        });
    }

    function show_error(msg) {
        Swal.fire({
            icon: 'warning',
            title: 'Error',
            text: msg,
            confirmButtonText: 'OK',
            showCancelButton: false,
            customClass: {
                popup: 'my-custom-popup cust-pop-mess learner-flash-popup',
                title: 'my-custom-title',
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg',
                icon: 'my-custom-icon swal2-warning'
            }
        });
    }
</script>
