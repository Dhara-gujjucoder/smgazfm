 @foreach ($categories as $category)
     <div class="col-xxl-4 col-lg-4 col-md-6 col-sm-6">
         <div class="ler-fav-box-border ler-fav-bigbox">
             <div class="ler-fav-box-img ler-fav-box-bigimg">
                 <a href="{{ route('categories.show', $category->id) }}">
                     <img class="ler-fav-main-img"
                         src="{{ $category->image ? asset('storage/' . $category->image) : asset(config('custom.no_data_image')) }}"
                         alt="">
                     <div class="lea-fav-tag new-lea-tag">
                         @if ($category->status)
                             <div class="table-sm-btn round-border-btn greenbg">Active</div>
                         @else
                             <div class="table-sm-btn round-border-btn graybg">Inactive</div>
                         @endif
                     </div>
                 </a>
             </div>
             <div class="ler-fav-det">
                <h6><a href="{{ route('categories.show', $category->id) }}">{{ $category->title }}</a></h6>
                <div class="com-info-text">
                  {{ $category->description }}
                </div>
                 <!-- <div class="com-icon-text"> -->
                 <div class="com-down-f learner-com-down-f">
                     <div class="com-down-col">
                         <!-- <i class="ti ti-book"></i> -->
                        <!-- <div class="com-text"> -->
                            <b>{{ $category->courses()->where('publish', 1)->count() }}</b><span>Courses</span>
                        <!-- </div> -->
                     </div>
                     <div class="com-down-col">
                         <!-- <i class="ti ti-users"></i> -->
                         <!-- <div class="com-text"> -->
                        <b>{{ $category->courses()->where('publish', 1)
                            ->withCount('group_enroll')
                            ->get()
                            ->sum('group_enroll_count') }}
                            {{-- {{ $category->groups()->when(auth()->user()->hasRole('manager'), function ($query) {
                                    $query->whereIn('groups.id', auth()->user()->group_managers->pluck('id'));
                                })->count() }} --}}
                            </b><span>Groups</span>
                            <!-- </div> -->
                     </div>
                     <div class="com-down-col">
                         <!-- <i class="ti ti-user"></i> -->
                         <!-- <div class="com-text"> -->
                            <b>{{ $category->courses()->where('publish', 1)
                                ->withCount('enrollments')
                                ->get()
                                ->sum('enrollments_count') }}
                             {{-- {{ $category->learners()->when(auth()->user()->hasRole('manager'), function ($query) {
                                     $query->whereHas('groups', function ($q) {
                                         $q->whereIn('groups.id', auth()->user()->group_managers->pluck('id'));
                                     });
                                 })->where('status', 1)->count() }} --}}
                            </b><span>Learners</span>
                        <!-- </div> -->
                     </div>
                 </div>
                 <!-- </div> -->
                 <!-- <div class="com-info-text">
     <div class="com-text">
      <div class="com-icon"><i class="ti ti-book"></i></div>
      {{ $category->courses_count }} Courses,
      {{ $category->groups_count }} Groups,
      {{ $category->learners_count }} Learners
     </div>
    </div> -->
                 
             </div>
             <div class="com-icon-text mt-auto justify-content-end">
                 <!--  -->
                 <div class="action_btn gap-2">
                     @can('edit category')
                         <a href="javascript:void(0)" data-id="{{ $category->id }}"
                             class="btn btn-outline-warning btn-sm edit-btn table-sm-btn orangebg">Edit</a>
                     @endcan
                     @can('delete category')
                         <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="delete-form"
                             data-id="{{ $category->id }}">
                             @csrf
                             @method('DELETE')
                             <button type="button" class="btn btn-outline-danger btn-sm table-sm-btn redbg deletecategory"
                                 data-id="{{ $category->id }}">
                                 <i class="bi bi-trash-fill"></i> {{ __('Delete') }}
                             </button>
                         </form>
                     @endcan

                 </div>
             </div>
         </div>
     </div>
 @endforeach
