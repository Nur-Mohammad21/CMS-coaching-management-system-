<style>
    a.text-body:hover,
    a.text-muted:hover,
    a:hover .text-primary-hover {
        color: black !important;
    }
</style>
<li class="dropdown ms-2 d-inline-block position-static">
    <a class="btn btn-light btn-icon rounded-circle text-muted indicator indicator-primary" href="#" role="button"
        id="dropdownNotificationSecond" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fe fe-bell"> </i>
    </a>
    <div class="dropdown-menu dropdown-menu-end dropdown-menu-lg position-absolute mx-3 my-5"
        aria-labelledby="dropdownNotificationSecond">
        <div>
            <div class="border-bottom px-3 pb-3 d-flex justify-content-between align-items-center">
                <span class="h5 mb-0"> Notification </span>
                <a href="#" class="text-muted">
                    <span class="align-middle">
                        <i class="fe fe-airplay me-1"></i>
                    </span>
                </a>
            </div> 
            @php
            $notifications = App\Models\Notification::where('notifiable_id', Auth::id())
                ->orderBy('created_at', 'DESC')
                ->whereNotIn('type', ['App\Notifications\StudentNotification'])
                ->take(7)
                ->get();

        @endphp
        
        
        @if(isset($notifications) && count($notifications) > 0)
            @foreach ($notifications as $notification)
                @php
                    $data = json_decode($notification->data, true) ?? [];
                @endphp

                   
                @if ($notification->type == 'App\Notifications\StudentVideoNitification')
                    @php
                        $video = isset($data['videoId']) ? App\Models\Video::find($data['videoId']) : null;
                        $user = isset($data['userComment']) ? App\Models\User::find($data['userComment']) : null;
                        $course = isset($data['courseId']) ? App\Models\Course::find($data['courseId']) : null;
                    @endphp
        
                    @if ($video && $user && $course)
                        <ul class="list-group list-group-flush" data-simplebar
                            style="background-color:{{ $notification->read_at == null ? '#E7F3FF' : '' }}; width: 100%; max-width: 600px; margin: auto; text-align: justify;">
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col">
                                        <a class="text-body"
                                            href="{{ route('student.show-video', ['id' => $video->id, 'notificationId' => $notification->id]) }}"
                                            style="color: black !important;">
                                            <div class="d-flex">
                                                <img src="{{ asset($user->image ? $user->image : defaultUserImage()) }}"
                                                    alt="" class="avatar-md rounded-circle">
                                                <div class="ms-3 justify-content-center">
                                                    <p style="margin-bottom: 0px !important;">
                                                        <span class="fw-bold">{{ $user->name }}</span>
                                                        {{ $user->type == 'super_admin' ? 'replied to the question you asked' : 'commented on your reply' }}
                                                        at class video: <span class="fw-bold">“{{ $video->title }}”</span>
                                                        <span>At Course</span>
                                                        <span class="fw-bold">{{ $course->title }}</span>
                                                    </p>
                                                    <div class="long-text" style="text-align: justify !important;">
                                                        {!! Str::limit(strip_tags($data['message'] ?? ''), 20) !!}
                                                    </div>
                                                    <div style="font-size: 10px;">
                                                        {{ $notification->created_at->format('M d') }} &nbsp;
                                                        {{ $notification->created_at->format('h:i A') }}
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    @endif
        
                @elseif ($notification->type == 'App\Notifications\ComplainNotification')
                    @php
                        $comment = isset($data['commemtId']) ? App\Models\Comment::find($data['commemtId']) : null;
                        $complain = isset($data['complainId']) ? App\Models\Complain::find($data['complainId']) : null;
                        $user = isset($data['userCommentId']) ? App\Models\User::find($data['userCommentId']) : null;
                    @endphp
        
                    @if ($complain && $user)
                        <ul class="list-group list-group-flush" data-simplebar
                            style="background-color: {{ $notification->read_at == null ? '#E7F3FF' : '' }}; width: 100%; max-width: 600px; margin: auto; text-align: justify;">
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col">
                                        <a class="text-body"
                                            href="{{ route('student.complain.index', ['notificationId' => $notification->id]) }}"
                                            style="color: black !important;">
                                            <div class="d-flex">
                                                <img src="{{ asset($user->image ? $user->image : defaultUserImage()) }}"
                                                    alt="" class="avatar-md rounded-circle">
                                                <div class="ms-3 justify-content-center">
                                                    <p style="margin-bottom: 0px !important;">
                                                        <span class="fw-bold">{{ $user->name }}</span>
                                                        {{ $user->type == 'super_admin' ? 'replied on your complain' : 'replied on your complain' }}
                                                        at topic: <span class="fw-bold">“{{ $complain->type }}”</span>
                                                    </p>
                                                    <div class="long-text" style="text-align: justify !important;">
                                                        {!! Str::limit(strip_tags($data['message'] ?? ''), 20) !!}
                                                    </div>
                                                    <div style="font-size: 10px;">
                                                        {{ $notification->created_at->format('M d') }} &nbsp;
                                                        {{ $notification->created_at->format('h:i A') }}
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                @endif

                @elseif ($notification->type == 'App\Notifications\PostNotification')

                    @php
                        $user = isset($data['userCommentId']) ? App\Models\User::find($data['userCommentId']) : null;
                        
                        $post = isset($data['commentId']) ? App\Models\Comment::find($data['commentId']) : null; 
                        
                    @endphp
                        @if(isset($post))
                        @php
                        $postImage = App\Models\PostImage::where('comment_id',$post->id)->count();                            
                        @endphp

                        @endif
                           <ul class="list-group list-group-flush" data-simplebar
                            style="background-color: {{ $notification->read_at == null ? '#E7F3FF' : '' }}; width: 100%; max-width: 600px; margin: auto; text-align: justify;">
                            <li class="list-group-item">
                                <div class="row">
                                    <div class="col">
                                        <a class="text-body"
                                            href="{{ route('student.post.data.notification', ['notificationId' => $notification->id]) }}"
                                            style="color: black !important;">
                                            <div class="d-flex">
                                                <img src="{{ asset($user->image ? $user->image : defaultUserImage()) }}"
                                                    alt="" class="avatar-md rounded-circle">
                                                <div class="ms-3 justify-content-center">
                                                    <p style="margin-bottom: 0px !important;">
                                                        <span class="fw-bold">{{ $user->name }}</span>
                                                        
                                                        @if(isset($post->image))

                                                        {{ $user->type == 'super_admin' ? 'Commented on your Photo' : 'Commented on your post :' }} “  {!! Str::limit(strip_tags($post->message ?? ''), 50) !!} ” at Community
                                                         <span class="fw-bold">“”</span>
                                                        @else
                                                        {{ $user->type == 'super_admin' ? 'Commented on your post' : 'Commented on your post :' }}  “  {!! Str::limit(strip_tags($post->message ?? ''), 50) !!} ” at Community
                                                        <span class="fw-bold">“”</span>
                                                        @endif
                                                    </p>
                                                    <div class="long-text" style="text-align: justify !important;">
                                                        {!! Str::limit(strip_tags($data['message'] ?? ''), 20) !!}
                                                    </div>
                                                    <div style="font-size: 10px;">
                                                        {{ $notification->created_at->format('M d') }} &nbsp;
                                                        {{ $notification->created_at->format('h:i A') }}
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </li>
                        </ul>

                        @elseif ($notification->type == 'App\Notifications\ShareNotification')
                        @php
                            $user = isset($data['userCommentId']) ? App\Models\User::find($data['userCommentId']) : null;
                            
                            $post = isset($data['commentId']) ? App\Models\Comment::find($data['commentId']) : null; 
    
                        @endphp
                              
                               <ul class="list-group list-group-flush" data-simplebar
                                style="background-color: {{ $notification->read_at == null ? '#E7F3FF' : '' }}; width: 100%; max-width: 600px; margin: auto; text-align: justify;">
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col">
                                            <a class="text-body"
                                                href="{{ route('student.about', [$user->id, 'notificationId' => $notification->id]) }}"
                                                style="color: black !important;">
                                                <div class="d-flex">
                                                    <img src="{{ asset($user->image ? $user->image : defaultUserImage()) }}"
                                                        alt="" class="avatar-md rounded-circle">
                                                    <div class="ms-3 justify-content-center">
                                                        <p style="margin-bottom: 0px !important;">
                                                            <span class="fw-bold">{{ $user->name }}</span>
                                                            @if($post->image)
                                                            {{ $user->type == 'super_admin' ? 'Shared your Photo in the timeline' : 'm Shared your Photo in the timeline :' }} “  {!! Str::limit(strip_tags($post->message ?? ''), 50) !!} ” at Community
                                                             <span class="fw-bold">“”</span>
                                                            @else
                                                            {{ $user->type == 'super_admin' ? 'Shared your Post' : 'Shared your Post :' }}  “  {!! Str::limit(strip_tags($post->message ?? ''), 50) !!} ” at Community
                                                            <span class="fw-bold">“”</span>
                                                            @endif
                                                        </p>
                                                        <div class="long-text" style="text-align: justify !important;">
                                                            {!! Str::limit(strip_tags($data['message'] ?? ''), 20) !!}
                                                        </div>
                                                        <div style="font-size: 10px;">
                                                            {{ $notification->created_at->format('M d') }} &nbsp;
                                                            {{ $notification->created_at->format('h:i A') }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            </ul>

                            @elseif ($notification->type == 'App\Notifications\LikeNotification')
                            @php
                                $user = isset($data['userCommentId']) ? App\Models\User::find($data['userCommentId']) : null;
                                
                                $post = isset($data['commentId']) ? App\Models\Comment::find($data['commentId']) : null; 
                                $postImage = App\Models\PostImage::where('comment_id',$post->id)->count();
        
                            @endphp
                                  
                                   <ul class="list-group list-group-flush" data-simplebar
                                    style="background-color: {{ $notification->read_at == null ? '#E7F3FF' : '' }}; width: 100%; max-width: 600px; margin: auto; text-align: justify;">
                                    <li class="list-group-item">
                                        <div class="row">
                                            <div class="col">
                                                <a class="text-body"
                                                    href="{{ route('student.post.data.notification', ['notificationId' => $notification->id]) }}"
                                                    style="color: black !important;">
                                                    <div class="d-flex">
                                                        <img src="{{ asset($user->image ? $user->image : defaultUserImage()) }}"
                                                            alt="" class="avatar-md rounded-circle">
                                                        <div class="ms-3 justify-content-center">
                                                            <p style="margin-bottom: 0px !important;">
                                                                <span class="fw-bold">{{ $user->name }}</span>
                                                                @if($post->image)
                                                                {{ $user->type == 'super_admin' ? 'Reacted on your Photo ' : 'Reacted on your Photo :' }} “  {!! Str::limit(strip_tags($post->message ?? ''), 50) !!} ” at Community
                                                                 <span class="fw-bold">“”</span>
                                                                @else
                                                                {{ $user->type == 'super_admin' ? 'Reacted on your Post ' : 'Reacted on your Post :' }}  “  {!! Str::limit(strip_tags($post->message ?? ''), 50) !!} ” at Community
                                                                <span class="fw-bold">“”</span>
                                                                @endif
                                                            </p>
                                                            <div class="long-text" style="text-align: justify !important;">
                                                                {!! Str::limit(strip_tags($data['message'] ?? ''), 20) !!}
                                                            </div>
                                                            <div style="font-size: 10px;">
                                                                {{ $notification->created_at->format('M d') }} &nbsp;
                                                                {{ $notification->created_at->format('h:i A') }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                    @endif

            @endforeach
        @endif
        
            <div class="border-top text-center px-3 pt-3 pb-0 fw-bold text-secondary">
                <a href="{{ route('student.notification.all') }}" class="fw-bold"
                    style="font-size: 20px !important; color: #3498c7">See all
                    Notifications </a>
            </div>
        </div>
    </div>
</li>
