<div class="modal fade photogallery-modal" id="imageLibraryModal" tabindex="-1" aria-labelledby="photolabeltitle">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="photolabeltitle">Cover Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="$('#search-media').val('').trigger('input');"></button>
            </div>
            <div class="modal-body media-list">
              
                <div class="container">
                    <div class="header-search-form photo-search">
                        <input type="submit" name="search" value="">
                        <input type="text" class="form-control form-input" placeholder="Search" id="search-media" autocomplete="off">
                    </div>
                    <div class="gallery-listing">
                        <h3>Featured</h3>
                        <div class="row">
                            <div class=" col-lg-10 col-md-8 col-sm-8 responsice-col-new">
                                <div class="clsloader" style="display: none;">
                                    <img src="{{ asset('images/li_loader.gif') }}">
                                </div>
                                <div class="row" id="image-gallery">
                                </div>
                                <div id="pagination-links" class="media_pagination">
                                    {{-- {{ $media->links('pagination::bootstrap-5') }} --}}
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-4" id="image-detail">
                            </div>
                            {{-- @foreach ($media as $item)
                            <div class="col-6 col-sm-4 col-md-3 col-lg-3">
                                <div class="gallerypop-photo" data-id="{{ $item->id }}">
                                    <a href="javascript:void(0)" class="image-link">
                                        <img src="{{ asset('storage/'.$item->image_path) }}" alt="{{$item->alt_text}}" class="library-image">
                                    </a>
                                    <input type="radio" name="cover_photo" class="cover-photo-radio" data-src="{{ asset('storage/'.$item->image_path) }}" value="{{ $item->id }}" style="display:none;">
                                </div>
                            </div>
                            @endforeach --}}
                           
                        </div>

                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="bntsize table-sm-btn big-btn redbg" data-bs-dismiss="modal" onclick="$('#search-media').val('').trigger('input');">Close</button>
                <button type="button" id="save-cover-photo" class="bntsize table-sm-btn big-btn blackbg">Select</button>
            </div>
        </div>
    </div>
</div>
