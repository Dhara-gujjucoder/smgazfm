<script>
    // Handle gallery item selection
    $(document).on('click', '.gallerypop-photo', function() {
        $('.gallerypop-photo').removeClass('selected');
        $(this).addClass('selected').find('input[type="radio"]').prop('checked', true);
        $('#selected-cover-photo-id').val($(this).data('id'));
    });

    // Open the modal and fetch the images with pagination
    $('#openImageLibraryModal').on('click', function() {
        $('#imageLibraryModal').modal('show');
        loadMediaPage(1); // Load the first page
    });

    // Search debounce
    let searchTimeout;
    $('#search-media').on('input', () => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => loadMediaPage(1), 300);
    });

    // Event handler for pagination links
    $(document).on('click', '.media_pagination .pagination a', function(e) {
        e.preventDefault();
        var page = $(this).attr('href').split('page=')[1]; // Get the page number
        loadMediaPage(page); // Load the media for that page
    });


    // Load media and pagination on page change
    function loadMediaPage(page) {
        var search = $('#search-media').val();
        $('.clsloader').show();
        $.ajax({
            url: '{{ route('media.index') }}' + '?page=' + page + '&search=' + search,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                // Populate the image gallery
                $('#image-gallery').html(response.media);
                // Update pagination
                $('.clsloader').hide();
                $('#pagination-links').html(response.pagination);
                $('#image-detail').html('');
            }
        });
    }

    //delete image from library
    function deleteMedia(id) {

        Swal.fire({
            title: "Do you want to remove this media ?",
            text: " It is used across the system, and once removed, it cannot be recovered.",
            icon: 'warning',
            showCancelButton: true, // Display a cancel button
            confirmButtonText: 'Delete', // Text for the confirm button
            customClass: {
                popup: 'my-custom-popup cust-pop-mess', // Custom class for the popup
                title: 'my-custom-title', // Custom class for the title
                confirmButton: 'btn btn-primary table-sm-btn big-btn redbg', // Custom class for the confirm button
                cancelButton: 'btn btn-secondary table-sm-btn big-btn blackbg', // Custom class for the cancel button
                icon: 'my-custom-icon swal2-warning'
            }

        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('media.destroy', ['medium' => ':id']) }}".replace(':id', id),
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: () => loadMediaPage(),
                    error: () => show_error('Failed to delete image.')
                });
            }
        });
    }

    function showMediaDetail($el) {
        var media = $el.data('media');
        console.log(media);
        var storageAssetPath = "{{ asset('storage') }}/";

        $('#image-detail').html(`
        <div class="media_detail">
            <label>Image Title: </label> <span>`  + (media.title ?? '') + ` </span><br>
            <label>Type of File: </label> <span> ` + media.mime_type + `</span> <br>
            <label>Image URL: </label> <span><a target="_blank" href="`+ storageAssetPath + media.image_path + `">` + media.image_path + `</a></span>  <br> 
            <label>Image Size: </label>  <span>` + media.file_size_formatted + `</span> <br>
            <label>Alt Text: </label>  <span>` + (media.alt_text ?? '') + `</span> <br>
            <label>Uploaded At: </label> <span> ` + media.created_date + `</span> 
            <div class="media_delete mt-2"><button type="button" 
                class="bntsize table-sm-btn big-btn redbg" onclick="deleteMedia(` + media.id +
            `)">Delete Permanently</button>
            </div>

        </div>`);
    }
</script>