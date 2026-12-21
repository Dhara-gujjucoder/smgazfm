@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection
<div class="row justify-content-end text-end">
    <div class="fillter-add-row">
        <div class="fil-left-col">
            <div class="fil-exp-btns">
                <a href="{{ route('msha_form.create') }}" class="table-sm-btn big-btn redbg">
                    <i class="ti ti-plus"></i> {{ __('Add New Form') }}</a>
            </div>
        </div>
        
    </div>
</div>
<section class="page-content">
    <div class="row ">
        <div class="">
            <div class="">
                <div class="header_add">
                    <div class="form"></div>
                </div>
                <div
                    class="commontable tablesection invoice-table table-responsive oddeven-table camp-tab-dark-color tab-border-none">
                    <table class="table" id="pages">
                        <thead>
                            <tr>
                                <th scope="col" hidden>{{ __('ID') }}</th>
                                <th scope="col">{{ __('Serial Number') }}</th>
                                <th scope="col">{{ __('Trainer Name') }}</th>
                                <th scope="col">{{ __('Date') }}</th>
                                <th scope="col">{{ __('Status') }}</th>
                                <th scope="col">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@section('script')
<script>
   
</script>
@endsection
