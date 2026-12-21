@foreach ($media as $item)
<div class="col-6 col-sm-6 col-md-4 col-lg-2 fix_image">
    <div class="gallerypop-photo" data-id="{{ $item->id }}"   data-media='@json($item)' onclick="showMediaDetail($(this))">
        <a href="javascript:void(0)" class="image-link">
            <img src="{{ asset('storage/'.$item->image_path) }}" alt="{{$item->alt_text}}" class="library-image">
        </a>
        <input type="radio" name="cover_photo" class="cover-photo-radio" data-src="{{ asset('storage/'.$item->image_path) }}" value="{{ $item->id }}" style="display:none;">
        {{ $item->title }}
    </div>
</div>
@endforeach