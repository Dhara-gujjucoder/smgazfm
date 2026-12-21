@extends('layouts.module')

@section('title')
Review document
@endsection

@section('custom_style')
<link href="{{ asset('css/new-doc.css') }}" rel="stylesheet">
<link href="{{ asset('css/new-doc-responsive.css') }}" rel="stylesheet">
<script src="{{ asset('js/jquery.min.js') }}"></script>
@endsection

@section('content')
<div class="main-content">
    <div class="dashboard-middle-wrapper dc-wrap">
        @include('document-new.partials.workflow-report-panels', ['showSignatureCompletion' => false])

        @php
            $workflowLocked = !empty($workflowState['locked']);
            $reviewComments = $ownerReview?->comments;
        @endphp
        @if (! $workflowLocked)
        <div class="row g-3 mt-1">
            <div class="col-lg-12">
                <div class="wf-panel dv-section-card" style="margin-top:0;">
                    <h5 class="dv-section-title">Reviewer notes</h5>
                    @if ($document->isReviewed())
                    <div class="cdb-preview mt-0">
                        <small>Reviewer description</small>
                        <b>{{ $reviewComments ?: 'Marked as reviewed.' }}</b>
                        <p class="mb-0 mt-2 text-muted">
                            Reviewed by {{ optional($ownerReview?->actor)->name ?: 'a reviewer' }}
                            @if ($ownerReview?->acted_at)
                            on {{ $ownerReview->acted_at->format('M j, Y g:i A') }}
                            @endif
                        </p>
                    </div>
                    @else
                    <form id="cdbReviewForm" action="{{ route('admin.document.review', $document->id) }}" method="POST">
                        @csrf
                        <div class="cdb-field full mt-2">
                            <label class="cdb-label">Reviewer description</label>
                            <textarea name="review_description" class="form-control" rows="5"
                                placeholder="Add your review notes, findings or description.">{{ old('review_description', $reviewComments) }}</textarea>
                        </div>
                        <div class="cdb-foot cdb-foot-inline px-0 pb-0">
                            <button type="submit" class="table-sm-btn big-btn bluebg greenbtn" id="cdbMarkReviewed">
                                Mark as reviewed
                            </button>
                        </div>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@section('script')
<script>
    $('#cdbReviewForm').on('submit', function(e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $('#cdbMarkReviewed');
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.invalid-feedback').remove();
        $btn.prop('disabled', true);
        $btn.find('.spinner-border').remove();
        $btn.append('<span class="spinner-border spinner-border-sm ms-2" role="status" aria-hidden="true"></span>');

        $.ajax({
            url: $form.attr('action'),
            type: 'POST',
            data: $form.serialize(),
            success: function(response) {
                show_success(response.msg);
                setTimeout(function() {
                    window.location.href = response.redirect;
                }, 1200);
            },
            error: function(xhr) {
                $btn.prop('disabled', false);
                $btn.find('.spinner-border').remove();
                var errors = xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors : {};
                Object.keys(errors).forEach(function(field) {
                    var $field = $form.find('[name="' + field + '"]');
                    $field.addClass('is-invalid');
                    $field.after('<div class="invalid-feedback">' + errors[field][0] + '</div>');
                });
            }
        });
    });
</script>
@endsection

