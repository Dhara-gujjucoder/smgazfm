 @foreach ($courses as $course)
     <div class="col-xxl-4 col-xl-6 col-lg-6 col-md-6">
         <div class="ler-fav-box-border ler-fav-bigbox">
             <div class="ler-fav-box-img ler-fav-box-bigimg">
                
                <a href="{{ route('course.edit', $course->id) }}">
                    <img class="ler-fav-main-img" src="{{ $course->cover_image_path }}" alt="">
                </a>
               
                 <!-- @if ($course->completedCourse && $course->learner_certificate)
                     <a href="{{ asset('storage/certificates/certificate_' . $course->learner_certificate->id . '.pdf') }}"
                         class="lea-fav-tag new-lea-tag new-lea-tag-download" download>Certificate <i
                             class="ti ti-download"></i></a>
                 @endif -->
             </div>
             <div class="ler-fav-det">
                 <div class="ler-new-title">
                    <h6>{{ $course->title }}</h6>
                     
                     {{-- <div class="fav-icon1"><a href="javascript:void(0);" class="fav-icon addtofav"
                            data-id="{{ $course->id }}" data-type="course"><i
                                class="ti ti-heart {{ $is_fav ? 'clsfavorites' : '' }}"></i></a></div> --}}
                 </div>

                <!-- <div class="ler-new-title"> -->
                    <div class="com-down-f learner-com-down-f">
                        <div class="com-down-col">
							<!-- <i class="ti ti-users"></i> -->
							<!-- <div class="com-text"> -->
                                <b>{{ $course->group_enroll->count() }}</b><span>Groups</span>
                            <!-- </div> -->
						</div>
						<div class="com-down-col">
							<!-- <i class="ti ti-route"></i> -->
							<!-- <div class="com-text"> -->
                                <b>{{ $course->categories->count() }}</b><span>Categories</span>
                            <!-- </div> -->
						</div>
						
						<div class="com-down-col">
							<!-- <i class="ti ti-user"></i> -->
							<!-- <div class="com-text"> -->
                                <b>{{ $course->learners->count() }}</b><span>Learners</span>
                            <!-- </div> -->
						</div>
					</div>
                    <!-- {{ $course->group_enroll->count() }} Groups, {{ $course->categories->count() }} Categories, {{ $course->learners->count() }} Learners -->
                <!-- </div> -->
                    
                @if($course->description)
                <div class="ler-new-title">
                        {{ $course->description }}
                </div>
                @endif

                

                 <!-- @if ($course->user_course_enrollment)
                     <a target="_blank" href="{{ route('course.learn', $course->id) }}">
                         <div class="com-down-f">
                             @if ($course->due_type)
                                 <div class="com-down-col">
                                     @if ($course->due_type)
                                         <img src="{{ asset('images/due-date.svg') }}" alt="">
                                         @if ($course->due_type == 'date')
                                             <div>Due Date:
                                                 <strong>{{ \Carbon\Carbon::parse($course->due_date)->format('d/m/Y') }}</strong>
                                             </div>
                                         @elseif ($course->due_type == 'day')
                                             <div>Due Days: <strong>{{ $course->due_in_days }}</strong></div>
                                         @endif
                                     @endif
                                 </div>
                             @endif
                             @if ($course->user_course_enrollment?->quiz_score > 0)
                                 <div class="com-down-col">
                                     <img src="{{ asset('images/quiz-score.svg') }}" alt="">
                                     <div>Quiz Score:
                                         {!! $course->user_course_enrollment?->quiz_display !!}
                                     </div>
                                 </div>
                             @endif
                         </div>
                     </a>
                 @endif -->
             </div>

             <div class="com-icon-text mt-auto justify-content-end">
					<!--  -->
				<div class="action_btn gap-2">
					<a href="{{ route('course.edit', $course->id) }}" class="btn btn-outline-warning btn-sm table-sm-btn orangebg">Edit</a>
				</div>
			</div>

             <!-- @if ($course->user_course_enrollment)
                 <a target="_blank" href="{{ route('course.learn', $course->id) }}" class="box-progressbar">
                     <div class="progerss-info">
                         @if ($course->completedCourse)
                             <div class="com-down-col">
                                 Completed on
                                 <strong>{{ $course->completedCourse ? $course->completedCourse->created_at->format('d/m/Y') : '' }}</strong>
                             </div>
                         @endif
                         <p>
                             @if ($course->user_course_enrollment->progress && $course->user_course_enrollment->progress < 100)
                                 {{ $course->user_course_enrollment?->progress }}% Complete
                             @endif
                         </p>

                         @if ($course->show_estimated_duration)
                             <div class="learn-down-sec">
                                 <div class="com-down-f">
                                     @if ($course->show_estimated_duration && $course->estimated_duration)
                                         <div class="com-down-col">
                                             @php
                                                 $estimated_duration_hour =
                                                     explode(':', $course->estimated_duration)[0] ?? '';
                                                 $estimated_duration_min =
                                                     explode(':', $course->estimated_duration)[1] ?? '';
                                             @endphp
                                             <img src="{{ asset('images/course-duration.svg') }}" alt="">
                                             <span>{{ $estimated_duration_hour . 'hr ' . $estimated_duration_min . 'min' }}</span>
                                         </div>
                                     @endif
                                 </div>
                             </div>
                         @endif
                     </div>
                     <div class="progress theme_progressBar">
                         <div class="progress-bar" role="progressbar"
                             style="width: {{ $course->user_course_enrollment?->progress }}%" aria-valuenow="25"
                             aria-valuemin="0" aria-valuemax="100">
                         </div>
                     </div>
                 </a>
             @else
                 <div class="enroll-info-here">
                     <div class="message-text">You have the ability to enroll in this course on your own. No additional
                         approval is required.</div>
                     <a href="javascript:void(0)"
                         onclick="location.href='{{ route('course.enrollself', ['course' => $course->id, 'self_enroll' => 1]) }}&category_id=' + window.location.pathname.split('/').pop()"
                         class="lea-fav-tag new-lea-tag new-lea-tag-download">Enroll Self <i class="ti ti-user"></i></a>
                 </div>
             @endif -->
         </div>
     </div>
 @endforeach
