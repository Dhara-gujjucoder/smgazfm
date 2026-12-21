@extends('layouts.main')
@section('content')
@section('title')
    {{ $page_title }}
@endsection

<div class="setting-wrapper">
   <div class="setting-box-widht">
        <div class="backtopagelink"><a href="{{ route('settings.learner_notification') }}" class="common-btn"><i class="ti ti-chevron-left"></i> Back to Learner Notifications</a></div>
        <div class="sett-main-title"><h5>{{ $main_title }}</h5></div>
        <!-- <h6>Edit content</h6>
        <div class="editcont-title">
            <div class="editer-course-lear-path-link">
                <a href="javascript:void(0);" class="active"><i class="ti ti-book"></i> Course</a>
                <a href="javascript:void(0);" ><i class="ti ti-route"></i> Learning Path</a>
            </div>
            <a href="javascript:void(0);" class="text-link-unline"><i class="ti ti-refresh"></i> Reset</a>
        </div> -->
        <form id="edit_mail_notification">
            @csrf
            <input type="hidden" name="id" value="1">
            <input type="hidden" name="email_type" value="welcome_email">

            <div class="edit-learner-form">
                <div class="form-setting subject-textarea">
                    <label>Subject</label>
                    <input type="text" class="form-control sm-h" name="email_subject" id="email_subject" value="{{ $email->email_subject }}">
                </div>

                <div class="form-setting">
                    <label>Body</label>
                    <textarea class="form-control sm-h summernote" name="email_body" id="summernote">{{ $email->email_body }}</textarea>
                </div>

                <div class="form-setting">
                    <h6>Support</h6>
                    @foreach($email_rules as $email_rule)
                    <div class="accordion accordion-flush support-acc-sec" id="support-accordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#support-collapse-1" aria-expanded="false" aria-controls="support-collapse-1">{{ $email_rule->title }}</button>
                            </h2>
                            <div id="support-collapse-1" class="accordion-collapse collapse" data-bs-parent="#support-accordion">
                            <div class="accordion-body">
                                <div class="supportmidd-cont">
                                    {!! $email_rule->content !!}
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="edit-lear-btn-form">
                    <input type="hidden" name="action_type" id="action_type" value="">
                    <div class="form-setting mb-0">
                        <button type="submit" class="table-sm-btn big-btn blackbg bluebg">Save Changes</button>
                    </div>
                    <div class="form-setting mb-0">
                        <button onclick="save_and_preview()" class="table-sm-btn big-btn blackbg common-btn">Save Changes & Send me a preview</button>
                    </div>
                    <div class="clsloader" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>


                <!-- <div class="edit-lear-btn-form justify-content-end pt-2">
                    <div class="clsloader" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                    <input type="hidden" name="action_type" id="action_type" value="">
                    <div class="form-setting mb-0">
                        <button onclick="save_and_preview()" class="table-sm-btn big-btn common-btn">Save Changes & Send me a preview</button>
                    </div>
                    <div class="form-setting mb-0">
                        <button type="submit" class="table-sm-btn big-btn redbg">Save Changes</button>
                    </div>
                </div> -->
            </div>
        </form>
   </div>
</div>


@endsection
@section('script')

<script>
    $(document).ready(function() {
        $('.summernote').summernote({
            height: 300,
            callbacks: {
                onChange: function (contents, $editable) {
                    let plainText = $('<div>').html(contents).text().trim();
                    let $textarea = $('textarea[name="email_body"]');

                    $textarea.val(plainText === '' ? '' : contents);
                    $textarea.valid(); // This triggers highlight/unhighlight
                }
            }
        });

        // $('#email_subject').on('input', function() {
        //     let subject = $(this).val();
        //     subject.valid();
        // });

        // setTimeout(function() {
        //     showdata();
        // }, 300);
    });

    function showdata(){
        $.ajax({
            type: "GET",
            url: "{{ route('settings.show.notification') }}",
            data: {id: 1},
            success: function(response) {
                if(response.success) {
                    $('input[name=email_subject]').val(response.data.email_subject);
                    $('#summernote').summernote('code', response.data.email_body);
                } else {
                    show_error(response.message);
                }
            }
        });
    }

    $(".editlearndropdown a").click(function() {
        $('.editlearnopendropdown').slideToggle(300);
    });
    $('body').click(function(evt) {
        if ($(evt.target).closest('.editlearndropdown a').length)
            return;
        $('.editlearnopendropdown').slideUp(300);
    }); 

    $.validator.addMethod("summernoteRequired", function (value, element) {
        let content = $(element).summernote('code');
        let plainText = $('<div>').html(content).text().trim();
        return plainText.length > 0;
    }, "Please enter Body");

    let validator = $("#edit_mail_notification").validate({
        ignore: ':hidden:not(.summernote),.note-editable.card-block',
        rules: {
            email_subject: {
                required: true,
                maxlength: 255,
            },
            email_body: {
                summernoteRequired: true,
                maxlength: 2000 
            }
        },
        messages: {
            email_subject: {
                required: "Please enter Subject",
                maxlength: "Maximum length is 255 characters"
            },
            email_body: {
                summernoteRequired: "Please enter Body",
                maxlength: "Maximum length is 2000 characters"
            }
        },
        errorPlacement: function (error, element) {
            if (element.hasClass('summernote')) {
                error.insertAfter(element.next('.note-editor'));
            } else {
                error.insertAfter(element);
            }
        },
        highlight: function (element) {
            if ($(element).hasClass('summernote')) {
                $(element).siblings('.note-editor').find('.note-editable').addClass('form-control is-invalid');
            } else {
                $(element).addClass('is-invalid');
            }
        },
        unhighlight: function (element) {
            if ($(element).hasClass('summernote')) {
                $(element).siblings('.note-editor').find('.note-editable').removeClass('form-control is-invalid');
            } else {
                $(element).removeClass('is-invalid');
            }
        },
        submitHandler: function (form, event) {
            event.preventDefault();
            $('.blackbg').addClass('disabled').css('pointer-events', 'none').css('opacity', '0.6');
            $('.clsloader').show();
            $('textarea[name="email_body"]').val($('textarea[name="email_body"]').summernote('code'));

            let id = $("#edit_mail_notification input[name=id]").val();
            let url = "{{ route('settings.update.notification', ['id' => ':id']) }}".replace(':id', id);
            let method = "POST";
            let actionType = $("#action_type").val(); 

            let formData = new FormData(form);
            formData.append("_method", method);
            formData.append("action_type", actionType);
           

            $.ajax({
                url: url,
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    $('.clsloader').hide();
                    $('.blackbg').removeClass('disabled').css('pointer-events', '').css('opacity', '');
                    if (response.success) {
                        show_success(response.message);
                        showdata();
                    }
                    $('#action_type').val('');
                },
                error: function (response) {
                    $('.clsloader').hide();
                    $('.blackbg').removeClass('disabled').css('pointer-events', '').css('opacity', '');
                    if (response.status == 422) {
                        display_errors(response.responseJSON.errors);
                    } else {
                        show_error(response.message);
                    }
                    $('#action_type').val('');
                }
            });
        }
    });

    function save_and_preview(){
        $('#action_type').val('save_and_email');
    }

</script>

<script>
    $('.subject-textarea textarea').keyup(function() {
    
    var characterCount = $(this).val().length,
        current = $('.current'),
        maximum = $('.maximum'),
        theCount = $('#the-count');
      
    current.text(characterCount);
   
    
    /*This isn't entirely necessary, just playin around*/
    if (characterCount < 70) {
      current.css('color', '#666');
    }
    if (characterCount > 120 && characterCount < 121) {
      current.css('color', '#8f0001');
    }
    
    if (characterCount >= 120) {
      maximum.css('color', '#8f0001');
      current.css('color', '#8f0001');
      theCount.css('font-weight','bold');
    } else {
      maximum.css('color','#666');
      theCount.css('font-weight','normal');
    }
    
        
  });
</script>

@endsection