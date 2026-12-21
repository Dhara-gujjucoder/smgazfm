 @foreach ($categories as $category)
     <div class="col-xxl-4 col-xl-6 col-lg-6 col-md-6">
         <div class="ler-fav-box-border ler-fav-bigbox">
             <div class="ler-fav-box-img ler-fav-box-bigimg">
                 <a href="{{ route('learner.janitorial_categories.show', $category->id) }}">
                     <img class="ler-fav-main-img"
                         src="{{ $category->image ? asset('storage/' . $category->image) : asset(config('custom.no_data_image')) }}"
                         alt="">
                 </a>
             </div>
             <div class="ler-fav-det">
                 <h6><a href="{{ route('learner.janitorial_categories.show', $category->id) }}">{{ $category->title }}</a></h6>
                 <div class="com-icon-text">
                     <div class="com-icon"><img src="{{ asset('images/course-icon-solid.svg') }}" alt="Icon"></div>
                     <div class="com-text">{{ $category->courses()->count() }} Courses</div>
                 </div>
                 <div class="com-info-text">
                     {{ $category->description }}
                 </div>
             </div>
         </div>
     </div>
 @endforeach
