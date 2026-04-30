<section class="py-2">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h1 class="mb-2">Available Course</h1>
            </div>
        </div>

        <div class="row">
            @foreach($tags as $tag)
                @if($tag->publishedCourse->count() > 0 )
                    <div class="col-12 col-md-3 card bg-transparent mb-3">
                        <a href="{{ route('frontend.v2.tag-course',$tag->id) }}" class="btn btn-primary">{{ $tag->name ?? "" }}</a>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
