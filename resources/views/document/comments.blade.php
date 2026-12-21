@foreach ($comments as $comment)
    <div class="comment">
        <div class="comment-avatar"><img
                src="{{ getProfileImage($comment->creator->profile_path, $comment->creator->name) }}"></div>
        <div class="comment-content">
            <div class="comment-author">{{ $comment->creator->name }}</div>
            <div class="comment-text">{!! $comment->comment !!}</div>
            <div class="comment-time">{{ $comment->created_at->diffForHumans() }}</div>
        </div>
    </div>
@endforeach
@if ($comments->count() == 0)
    <div class="col-12">
        <div class="text-center w-100 p-2 no_data_image">
            <img src="{{ asset(Config::get('custom.no_data_image')) }}" />
            <div class="text-center w-100 p-2">No Comments.</div>
        </div>
    </div>
@endif
