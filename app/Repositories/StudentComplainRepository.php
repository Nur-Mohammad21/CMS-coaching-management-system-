<?php

namespace App\Repositories;

use Carbon\Carbon;

class StudentComplainRepository
{
    // Define your methods for managing student complaints here

    public function studentComplain($comments){

        $data = '';
        $data .= '<div class="card mb-0 rounded-0">
                      <div class="row">
                      <div class="wrapper">
                                <ul id="depthOne" class="list" depth="0" style="--depth: 0;">';

        foreach ($comments as $comment) {

            $commentIds = $comment->id;
            $data .=  '<li class="" style="--nested: true;">
                                            <div class="comment">
                                                <div class="user">
                                                    <img id="commentUserImage' . $commentIds . '"
                                                        class="img-fluid img img-rounded"
                                                        src="' . ($comment->user->image ? asset($comment->user->image) :  defaultUserImage() ) . '" alt=""
                                                        style="border-radius: 50%;">
                                                </div>';
            $data .= '<div class="">
                                                    <div class="comment__body">
                                                    <p class="text-success text-center" style="font-size: 20px;">  Topic :  ' . $comment->type . '</p>
                                                        <span><strong class="text-dark">' . $comment->user->name . '</strong>
                                                        </span><br />

                                                        <span class="text-dark ">' . $comment->message . '</span>
                                                    </div>';



            if ($comment->image) {
                $data .= '<div class="mt-1">
                                                            <img id="commentImage' . $commentIds . '" class="img-fluid img" src="' . asset('img/' . $comment->image) . '"
                                                                alt=""
                                                                style="width: 40%; margin: auto !important; border-radius: 5% !important;">
                                                        </div>';
            }



            $now = Carbon::now();
            $diffInSeconds = $now->diffInSeconds($comment->created_at);
            $diffInMinutes = $now->diffInMinutes($comment->created_at);
            $diffInHours = $now->diffInHours($comment->created_at);
            $diffInDays = $now->diffInDays($comment->created_at);
            $diffInMonths = $now->diffInMonths($comment->created_at);
            $diffInYears = $now->diffInYears($comment->created_at);

            if ($diffInSeconds < 60) {
                $timeDifference = $diffInSeconds . 's';
            } elseif ($diffInMinutes < 60) {
                $timeDifference = $diffInMinutes . 'm';
            } elseif ($diffInHours < 24) {
                $timeDifference = $diffInHours . 'H';
            } elseif ($diffInDays < 30) {
                $timeDifference = $diffInDays . 'D';
            } elseif ($diffInMonths < 12) {
                $timeDifference = $diffInMonths . 'M';
            } else {
                $timeDifference = $diffInYears . 'Y';
            }

            $data .= ' <div class="comment__actions">
                                                        <p>' . $timeDifference . ' </p>
                                                        <p>Like</p>
                                                        <p class="text-muted" id="showCommentsForm' . $commentIds . '"
                                                           >
                                                            Reply</p>
                                                        <p>' . strlen($comment->message) . 'CH</p>';
            if ($comment->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {

                $data .=  '<p class="text-muted" id="showCommentsEditForm' . $commentIds . '">
                                                            Edit</p>
                                                            <p
                                                                onclick="deleteVideo(event, \'' . route('student.complain.comments.delete', ['complainId' => $commentIds, 'videoId' => 1]) . '\');  return false;">
                                                                Delete</p>';
            }


            $data .= '</div>
                                                </div>
                                            </div>
                                            <div id="replay-comment-from"
                                                style="position: fixed; bottom: 0 !important; z-index: 999 !important; width: 30%; margin: auto !important;">
                                            </div>
                                            <div id="commentsFrom' . $commentIds . '" style="display: none; width: 90%; margin: auto;"
                                                class="p-2 bg-white mb-2" style="scroll-margin-top: 100px;">
                                                <form class="complainReplyImage' . $commentIds . '" id="complaint-on-reply' . $commentIds . '"
                                                    action="' . route('student.complain-replay-store') . '" method="post"
                                                    enctype="multipart/form-data">
                                                    ' . csrf_field() . '
                                                    <div id="textareaMessage' . $commentIds . '"
                                                        class="form-control editable-div" contenteditable="true">
                                                        <b class="text-primary">' . $comment->user->name . '</b>&nbsp;
                                                    </div>

                                                    <input type="hidden" id="hiddenInput' . $commentIds . '"
                                                        name="message">';

            $data .= '<div class="my-2">
                                                        <label for="replycommentImage' . $commentIds . '">
                                                            <div id="imageContainerComplainReply' . $commentIds . '"
                                                                style="width: 100px; height: auto;">
                                                            </div>
                                                            <i class="mdi mdi-image mdi-24px"></i>
                                                            <input type="file" id="replycommentImage' . $commentIds . '"
                                                                name="image"
                                                                class="hidden sr-only imageInputVideoReply' . $commentIds . '"
                                                                hidden>
                                                        </label>
                                                        <input type="hidden" id="commentId" name="commentId"
                                                            value="">
                                                        <input type="hidden" name="commentable_id"
                                                            value="' . $commentIds . '">
                                                            
                                                            <input type="hidden" name="isRead"
                                                            value="' . $commentIds . '">

                                                        <input type="hidden" name="is_replay" value="1">
                                                        <input type="hidden" name="videoid"
                                                            value="">
                                                        <input type="hidden" name="userComment"
                                                            value="' . $comment->user->id . '">
                                                        <button type="submit"
                                                            class="btn btn-primary btn-sm float-end">Post</button>
                                                    </div>
                                                    <div style="text-align: right !important;">
                                                        <img id="loadingOnReply' . $commentIds . '"
                                                            src="' . asset('img/VAyR.gif') . '" alt=""
                                                            style="height: 40px; width: 40px; display: none;">
                                                    </div>
                                                </form>
                                            </div>


                                        <div id="commentsEditFromComment' . $commentIds . '"
                                                style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2"
                                                style="scroll-margin-top: 100px;">
                                                <form class="complainEditImage' . $commentIds . '" id="complaintOnEdit' . $commentIds . '"
                                                    action="' . route('student.complain-replay-update') . '" method="post"
                                                    enctype="multipart/form-data">
                                                    ' . csrf_field() . '
                                                    <div id="textareaEditCommentMessage' . $commentIds . '"
                                                        class="form-control textareamessage" contenteditable="true">
                                                        ' . $comment->message . '
                                                    </div>
                                                    <input type="hidden" id="hiddenInputEditMessage' . $commentIds . '"
                                                        name="message">
                                                    <div class="my-2">
                                                        <label for="editImageReply' . $commentIds . '">
                                                            <div id="imageContainerComplainReplyUpdate' . $commentIds . '"
                                                                style="width: 100px; height: auto;">
                                                            </div>
                                                            <i class="mdi mdi-image mdi-24px"></i>
                                                            <input type="file" id="editImageReply' . $commentIds . '"
                                                                name="image"
                                                                class="hidden sr-only imageInputVideoReplyEdit' . $commentIds . '"
                                                                hidden>
                                                        </label>
                                                        <input type="hidden" id="commentId" name="commentId"
                                                            value="' . $commentIds . '">
                                                        <input type="hidden" name="videoId"
                                                            value="">
                                                        <button type="submit"
                                                            class="btn btn-primary btn-sm float-end">Post</button>
                                                    </div>

                                                    <div style="text-align: right !important;">
                                                        <img id="loading-on-comment-reply' . $commentIds . '"
                                                            src="' . asset('img/VAyR.gif') . '" alt=""
                                                            style="height: 40px; width: 40px; display: none;">
                                                    </div>
                                                </form>
                                            </div>';



            if ($comment->comments != null && $comment->comments->isNotEmpty()) {

                $data .= '<ul class="list" depth="1" style="--depth: 1">';
                if ($comment->comments) {
                    foreach ($comment->comments as $index => $reply) {

                        $data .=   '<li style="--nested: true;">
                                                                <div class="comment">
                                                                    <div class="user">
                                                                        <img id="commentUserImage' . $reply->id . '" class="img-fluid img img-rounded"
                                                                            src="' . ($reply->user->image ? asset($reply->user->image) :  defaultUserImage() ) . '"
                                                                            alt="" style="border-radius: 50%;">
                                                                    </div>';


                        $data .=  '<div class="">

                                                                        <div class="comment__body">
                                                                            <span><strong
                                                                                    class="text-dark">' . $reply->user->name . '</strong>
                                                                            </span><br />
                                                                            <span class="text-dark">' . $reply->message . '
                                                                            </span>
                                                                        </div>';

                        if ($reply->image) {
                            $data .= '<div class="mt-1">
                                                                                <img id="commentUserImage' . $reply->id . '" class="img-fluid img"
                                                                                    src="' . asset('img/' . $reply->image) . '"
                                                                                    alt=""
                                                                                    style="width: 40%; margin: auto !important; border-radius: 5% !important;">
                                                                            </div>';
                        }

                        $now = Carbon::now();
                        $diffInSecondsreply = $now->diffInSeconds($reply->created_at);
                        $diffInMinutesreply = $now->diffInMinutes($reply->created_at);
                        $diffInHoursreply = $now->diffInHours($reply->created_at);
                        $diffInDaysreply = $now->diffInDays($reply->created_at);
                        $diffInMonthsreply = $now->diffInMonths($reply->created_at);
                        $diffInYearsreply = $now->diffInYears($reply->created_at);

                        if ($diffInSecondsreply < 60) {
                            $timeDifferencereply = $diffInSecondsreply . 's';
                        } elseif ($diffInMinutesreply < 60) {
                            $timeDifferencereply = $diffInMinutesreply . 'm';
                        } elseif ($diffInHoursreply < 24) {
                            $timeDifferencereply = $diffInHoursreply . 'H';
                        } elseif ($diffInDaysreply < 30) {
                            $timeDifferencereply = $diffInDaysreply . 'D';
                        } elseif ($diffInMonthsreply < 12) {
                            $timeDifferencereply = $diffInMonthsreply . 'M';
                        } else {
                            $timeDifferencereply = $diffInYearsreply . 'Y';
                        }

                        $reply_message = $reply->message;
                        $after_nbsp = strstr($reply_message, '&nbsp;'); // Get the part after &nbsp;
                        $after_nbsp = strip_tags($after_nbsp); // Remove any HTML tags
                        $only_text = trim(str_replace('&nbsp;', '', $after_nbsp)); // Remove &nbsp; and trim spaces
                        $count = strlen($only_text); // Get the length of the remaining string

                        $data .= '<div class="comment__actions">
                                                                            <p>' . $timeDifferencereply . ' </p>
                                                                            <p>Like</p>
                                                                         
                                                                           <p class="text-muted" id="showCommentFormReply' . $reply->id . '"> Reply</p>
                                                                          
                                                                            <p>' .  $count . 'CH</p>';

                        if ($comment->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {


                            $data .= '<p class="text-muted" id="showCommentFormEdit' . $reply->id . '"> Edit</p>';
                            $data .= '<p onclick="deleteVideo(event, \'' . route('student.comments.comments.delete', ['complainId' => $reply->id, 'videoId' => 1]) . '\'); return false;">Delete</p>';
                        }

                        $data .= '</div>
                                                                    </div>
                                                                </div>

                                                                <div  id="commentsFromReply' . $reply->id . '"
                                                                    style="display: none; width: 90%; margin: auto;"
                                                                    class="p-2 bg-white mb-2"
                                                                    style="scroll-margin-top: 100px;">
                                                                    <form class="complainEditImage' . $reply->id . '"
                                                                        id="one-complaint-reply' . $reply->id . '"
                                                                        action="' . route('student.complain-replay-store')  . '"
                                                                        method="post" enctype="multipart/form-data">
                                                                        ' . csrf_field() . '
                                                                       <div id="textareaMessageReply' . $reply->id . '"
                                                        class="form-control editable-div" contenteditable="true">
                                                        <b class="text-primary">' . $reply->user->name . '</b>&nbsp;
                                                    </div>
                                                                        <input type="hidden"
                                                                            id="hiddenInputReply' . $reply->id . '"
                                                                            name="message">
                                                                        <div class="my-2">
                                                                            <label
                                                                                for="imageReplyChield' . $reply->id . '">
                                                                                <div id="imageContainerComplainReplyOne' . $reply->id . '"
                                                                                    style="width: 100px; height: auto;">
                                                                                </div>
                                                                                <i class="mdi mdi-image mdi-24px"></i>
                                                                                <input type="file"
                                                                                    id="imageReplyChield' . $reply->id . '"
                                                                                    name="image"
                                                                                    class="hidden sr-only imageInputVideoReply' . $reply->id . '"
                                                                                    hidden>
                                                                            </label>
                                                                            <input type="hidden" id="commentId"
                                                                                name="commentId"
                                                                                value="' . $reply->id . '">
                                                                           
                                                                            <input type="hidden" name="is_replay"
                                                                                value="1">
                                                                                <input type="hidden" name="isRead" value="' . $commentIds . '">
                                                                            <input type="hidden" name="videoid"
                                                                                value="">
                                                                            <input type="hidden" name="userComment"
                                                                                value="' . $reply->user->id . '">
                                                                            <button type="submit"
                                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                                        </div>
                                                                        <div style="text-align: right !important;">
                                                                            <img id="loadingOnReply' . $reply->id . '"
                                                                                src="' . asset('img/VAyR.gif') . '"
                                                                                alt=""
                                                                                style="height: 40px; width: 40px; display: none;">
                                                                        </div>
                                                                    </form>
                                                                </div>

                                                                 <div id="commentsEditFrom' . $reply->id . '"
                                                style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2"
                                                style="scroll-margin-top: 100px;">
                                                <form class="complainEditImage' . $reply->id . '" id="complaintOnEdit' . $reply->id . '"
                                                    action="' . route('student.comment-replay-update') . '" method="post"
                                                    enctype="multipart/form-data">
                                                    ' . csrf_field() . '
                                                    <div id="textareaEditMessageReply' . $reply->id . '"
                                                        class="form-control textareamessage" contenteditable="true">
                                                        ' . $reply->message . '
                                                    </div>
                                                    <input type="hidden" id="hiddenInputEditMessage' . $reply->id . '"
                                                        name="message">
                                                    <div class="my-2">
                                                        <label for="editImageReply' . $reply->id . '">
                                                            <div id="imageContainerComplainReplyUpdate' . $reply->id . '"
                                                                style="width: 100px; height: auto;">
                                                            </div>
                                                            <i class="mdi mdi-image mdi-24px"></i>
                                                            <input type="file" id="editImageReply' . $reply->id . '"
                                                                name="image"
                                                                class="hidden sr-only imageInputVideoReplyEdit' . $reply->id . '"
                                                                hidden>
                                                        </label>
                                                        <input type="hidden" id="commentId" name="commentId"
                                                            value="' . $reply->id . '">
                                                        <input type="hidden" name="videoId"
                                                            value="">
                                                        <button type="submit"
                                                            class="btn btn-primary btn-sm float-end">Post</button>
                                                    </div>

                                                    <div style="text-align: right !important;">
                                                        <img id="loading-on-comment-reply' . $reply->id . '"
                                                            src="' . asset('img/VAyR.gif') . '" alt=""
                                                            style="height: 40px; width: 40px; display: none;">
                                                    </div>
                                                </form>
                                            </div>';

                        if ($reply->replayComments != null && $reply->replayComments->isNotEmpty()) {
                            $data .=  '<ul class="list" depth="2" style="--depth: 2">';
                            foreach ($reply->replayComments as $replyData) {
                                $data .=  '<li style="">
                                                                                <div class="comment justify-content-center">
                                                                                    <div class="user">
                                                                                        <img id="commentUserImage' . $reply->id . '" class="img-fluid img img-rounded"
                                                                                            src="' . ($replyData->user->image ? asset($replyData->user->image) :  defaultUserImage() ) . '"
                                                                                            alt=""
                                                                                            style="border-radius: 50%;">
                                                                                    </div>
                                                                         <div class="">
                                                                                        <!-- body -->
                                                                                        <div class="comment__body justify-content-center"
                                                                                            style="text-align: justify !important;">
                                                                                            <span><strong
                                                                                                    class="text-dark">' . $replyData->user->name . '
                                                                                                </strong></span><br />
                                                                                            <span class="text-dark justify-content-center">
                                                                                                ' . $replyData->message . '</span>
                                                                                        </div>';
                                if ($replyData->image) {
                                    $data .= '<div class="mt-1">
                                                                                                <img id="commentImage' . $replyData->id . '" class="img-fluid img"
                                                                                                    src="' . asset('img/' . $replyData->image) . '"
                                                                                                    alt=""
                                                                                                    style="width: 40%; margin: auto !important; border-radius: 5% !important;">
                                                                                            </div>';
                                }

                                $now = Carbon::now();
                                $diffInSecondsreplyData = $now->diffInSeconds($replyData->created_at);
                                $diffInMinutesreplyData = $now->diffInMinutes($replyData->created_at);
                                $diffInHoursreplyData = $now->diffInHours($replyData->created_at);
                                $diffInDaysreplyData = $now->diffInDays($replyData->created_at);
                                $diffInMonthsreplyData = $now->diffInMonths($replyData->created_at);
                                $diffInYearsreplyData = $now->diffInYears($replyData->created_at);

                                if ($diffInSecondsreplyData < 60) {
                                    $timeDifferencereplyData = $diffInSecondsreplyData . 's';
                                } elseif ($diffInMinutesreply < 60) {
                                    $timeDifferencereplyData = $diffInMinutesreplyData . 'm';
                                } elseif ($diffInHoursreplyData < 24) {
                                    $timeDifferencereplyData = $diffInHoursreplyData . 'H';
                                } elseif ($diffInDaysreplyData < 30) {
                                    $timeDifferencereplyData = $diffInDaysreplyData . 'D';
                                } elseif ($diffInMonthsreplyData < 12) {
                                    $timeDifferencereply = $diffInMonthsreplyData . 'M';
                                } else {
                                    $timeDifferencereplyData = $diffInYearsreplyData . 'Y';
                                }

                                $reply_message_data = $replyData->message;
                                $after_nbsp_data = strstr($reply_message_data, '&nbsp;'); // Get the part after &nbsp;
                                $after_nbsp_data = strip_tags($after_nbsp_data); // Remove any HTML tags
                                $only_text_data = trim(str_replace('&nbsp;', '', $after_nbsp_data)); // Remove &nbsp; and trim spaces
                                $count_data = strlen($only_text_data); // Get the length of the remaining string


                                $data .= '<div class="comment__actions justify-content-center" style="gap: 7px !important;">
                                                                                            <p> ' . $timeDifferencereplyData . ' </p>
                                                                                         
                                                                                          
                                                                                                  <p class="text-muted" id="showCommentFormReplyData' . $replyData->id . '">Reply</p>';
                                if ($replyData->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {
                                    $data .= '
                                                                                                <p class="text-muted" id="showCommentFormEditData' . $replyData->id . '">Edit</p>
                                                                                                <p onclick="deleteVideo(event, \'' . route('student.comments.comments.delete', ['complainId' => $replyData->id, 'videoId' => 1]) . '\'); return false;">
                                                                                                    Delete
                                                                                                </p>';
                                }
                                $data .= '</div>
                                                                                    </div>
                                                                                </div>


                                                                                <div id="commentsReplyData' . $replyData->id . '"
                                                                                    style="display: none; width: 90%; margin: auto;"
                                                                                    class="p-2 bg-white mb-2"
                                                                                    style="scroll-margin-top: 100px;">
                                                                                    <form
                                                                                        class="complainEditImage' . $replyData->id . '"
                                                                                        id="reply-on-complaint-two' . $replyData->id . '"
                                                                                        action="' . route('student.complain-replay-store')  . '"
                                                                                        method="post"
                                                                                        enctype="multipart/form-data">
                                                                                        ' . csrf_field() . '

                                                                                       <div id="textareaMessageData' . $replyData->id . '"
                                                        class="form-control editable-div" contenteditable="true">
                                                        <b class="text-primary">' . $replyData->user->name . '</b>&nbsp;
                                                    </div>

                                                                                        <input type="hidden"
                                                                                            id="hiddenInputReplyData' . $replyData->id . '"
                                                                                            name="message">


                                                                                        <div class="my-2">
                                                                                            <label
                                                                                                for="imageReplyreplyData' . $replyData->id . '">
                                                                                                <div id="imageContainerComplainReplyData' . $replyData->id . '"
                                                                                                    style="width: 100px; height: auto;">
                                                                                                </div>
                                                                                                <i
                                                                                                    class="mdi mdi-image mdi-24px"></i>
                                                                                                <input type="file"
                                                                                                    id="imageReplyreplyData' . $replyData->id . '"
                                                                                                    name="image"
                                                                                                    class="hidden sr-only imageInputVideoReply' . $replyData->id . '"
                                                                                                    hidden>
                                                                                            </label>
                                                                                            <input type="hidden"
                                                                                                id="commentId"
                                                                                                name="commentId"
                                                                                                value="' . $reply->id . '">
                                                                                            <input type="hidden"
                                                                                                name="videoid"
                                                                                                value="">
                                                                                                <input type="hidden" name="isRead" value="' . $commentIds . '">
                                                                                            <input type="hidden"
                                                                                                name="userComment"
                                                                                                value="' . $replyData->user->id . '">
                                                                                            <input type="hidden"
                                                                                                name="is_replay"
                                                                                                value="1">
                                                                                            <button type="submit"
                                                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                                                        </div>
                                                                                        <div
                                                                                            style="text-align: right !important;">
                                                                                            <img id="loadingOnReply' . $replyData->id . '"
                                                                                                src="' . asset('img/VAyR.gif') . '"
                                                                                                alt=""
                                                                                                style="height: 40px; width: 40px; display: none;">
                                                                                        </div>
                                                                                    </form>
                                                                                </div>

                                                                                <div id="videocommentEditTwo' . $replyData->id . '"
                                                                                    style="display: none; width: 90%; margin: auto;"
                                                                                    class="p-2 bg-white mb-2"
                                                                                    style="scroll-margin-top: 100px;">
                                                                                    <form
                                                                                        class="complainReplyImage' . $replyData->id . '"
                                                                                        id="complaintOnEdit' . $replyData->id . '"
                                                                                        action="' . route('student.comment-replay-update') . '"
                                                                                        method="post"
                                                                                        enctype="multipart/form-data">
                                                                                        ' . csrf_field() . '
                                                                                        <div id="textareaEditMessageData' . $replyData->id . '"
                                                                                            class="form-control textareamessage"
                                                                                            contenteditable="true">
                                                                                            ' . $replyData->message . '
                                                                                        </div>
                                                                                        <input type="hidden"
                                                                                            id="hiddenInputEditData' . $replyData->id . '"
                                                                                            name="message">
                                                                                        <div class="my-2">
                                                                                            <label
                                                                                                for="editImageReplyData' . $replyData->id . '">

                                                                                                <div id="ContainerComplainReplyUpdate' . $replyData->id . '"
                                                                                                    style="width: 100px; height: auto;">
                                                                                                </div>
                                                                                                <i
                                                                                                    class="mdi mdi-image mdi-24px"></i>
                                                                                                <input type="file"
                                                                                                    id="editImageReplyData' . $replyData->id . '"
                                                                                                    name="image"
                                                                                                    class="hidden sr-only imageInputVideoReplyEdit' . $replyData->id . '"
                                                                                                    hidden>
                                                                                            </label>
                                                                                            <input type="hidden"
                                                                                                id="commentId"
                                                                                                name="commentId"
                                                                                                value="' . $replyData->id . '">
                                                                                            <input type="hidden"
                                                                                                name="videoId"
                                                                                                value="">
                                                                                            <button type="submit"
                                                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                                                        </div>
                                                                                        <div
                                                                                            style="text-align: right !important;">
                                                                                            <img id="loading-on-comment-reply' . $replyData->id . '"
                                                                                                src="' . asset('img/VAyR.gif') . '"
                                                                                                alt=""
                                                                                                style="height: 40px; width: 40px; display: none;">
                                                                                        </div>
                                                                                    </form>
                                                                                </div>
                                                                            
                                                                            </li>';
                            }

                            $data .=  '</ul>';
                        }

                        $data .= '</li>';
                    }
                    $data .=  '</ul>';
                }
            }
            $data .=   '</li>';
        }

        $data .= '</ul>

                                  </div>
                        </div>
                    </div>
                </div>';
      

        return $data;
    }

    public function adminComplain($comments){

        $data = '';
        $data .= '<div class="card mb-0 rounded-0">
                      <div class="row">
                      <div class="wrapper">
                                <ul id="depthOne" class="list" depth="0" style="--depth: 0;">';


        foreach ($comments as $comment) {

            $commentIds = $comment->id;
            $data .=  '<li class="" style="--nested: true;">
                                            <div class="comment">
                                                <div class="user">
                                                    <img id="commentUserImage' . $commentIds . '"
                                                        class="img-fluid img img-rounded"
                                                        src="' . ($comment->user->image ? asset($comment->user->image) :  defaultUserImage()) . '" alt=""
                                                        style="border-radius: 50%;">
                                                </div>';
            $data .= '<div class="">
                                                    <div class="comment__body">
                                                    <p class="text-success text-center" style="font-size: 20px;">  Topic :  ' . $comment->type . '</p>
                                                        <span><strong class="text-dark">' . $comment->user->name . '</strong>
                                                        </span><br />

                                                        <span class="text-dark ">' . $comment->message . '</span>
                                                    </div>';



            if ($comment->image) {
                $data .= '<div class="mt-1">
                                                            <img id="commentImage' . $commentIds . '" class="img-fluid img" src="' . asset('img/' . $comment->image) . '"
                                                                alt=""
                                                                style="width: 50%; margin: auto !important; border-radius: 5% !important;">
                                                        </div>';
            }



            $now = Carbon::now();
            $diffInSeconds = $now->diffInSeconds($comment->created_at);
            $diffInMinutes = $now->diffInMinutes($comment->created_at);
            $diffInHours = $now->diffInHours($comment->created_at);
            $diffInDays = $now->diffInDays($comment->created_at);
            $diffInMonths = $now->diffInMonths($comment->created_at);
            $diffInYears = $now->diffInYears($comment->created_at);

            if ($diffInSeconds < 60) {
                $timeDifference = $diffInSeconds . 's';
            } elseif ($diffInMinutes < 60) {
                $timeDifference = $diffInMinutes . 'm';
            } elseif ($diffInHours < 24) {
                $timeDifference = $diffInHours . 'H';
            } elseif ($diffInDays < 30) {
                $timeDifference = $diffInDays . 'D';
            } elseif ($diffInMonths < 12) {
                $timeDifference = $diffInMonths . 'M';
            } else {
                $timeDifference = $diffInYears . 'Y';
            }

            $data .= ' <div class="comment__actions">
                                                        <p>' . $timeDifference . ' </p>
                                                        <p>Like</p>
                                                        <p class="text-muted" id="showCommentsForm' . $commentIds . '"
                                                           >
                                                            Reply</p>
                                                        <p>' . strlen($comment->message) . 'CH</p>';
            if ($comment->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {

                $data .=  '<p class="text-muted" id="showCommentsEditForm' . $commentIds . '">
                                                            Edit</p>
                                                            <p
                                                                onclick="deleteVideo(event, \'' . route('admin.complain.comments.delete', ['complainId' => $commentIds, 'videoId' => $commentIds]) . '\');  return false;">
                                                                Delete</p>';
            }


            $data .= '</div>
                                                </div>
                                            </div>
                                            <div id="replay-comment-from"
                                                style="position: fixed; bottom: 0 !important; z-index: 999 !important; width: 30%; margin: auto !important;">
                                            </div>
                                            <div id="commentsFrom' . $commentIds . '" style="display: none; width: 90%; margin: auto;"
                                                class="p-2 bg-white mb-2" style="scroll-margin-top: 100px;">
                                                <form class="complainReplyImage' . $commentIds . '" id="complaint-on-reply' . $commentIds . '"
                                                    action="' . route('admin.complain-replay-store') . '" method="post"
                                                    enctype="multipart/form-data">
                                                    ' . csrf_field() . '
                                                    <div id="textareaMessage' . $commentIds . '"
                                                        class="form-control editable-div" contenteditable="true">
                                                        <b class="text-primary">' . $comment->user->name . '</b>&nbsp;
                                                    </div>

                                                    <input type="hidden" id="hiddenInput' . $commentIds . '"
                                                        name="message">';

            $data .= '<div class="my-2">
                                                        <label for="replycommentImage' . $commentIds . '">
                                                            <div id="imageContainerComplainReply' . $commentIds . '"
                                                                style="width: 100px; height: auto;">
                                                            </div>
                                                            <i class="mdi mdi-image mdi-24px"></i>
                                                            <input type="file" id="replycommentImage' . $commentIds . '"
                                                                name="image"
                                                                class="hidden sr-only imageInputVideoReply' . $commentIds . '"
                                                                hidden>
                                                        </label>
                                                        <input type="hidden" id="commentId" name="commentId"
                                                            value="">
                                                              <input type="hidden" name="isRead"
                                                            value="' . $commentIds . '">
                                                        <input type="hidden" name="commentable_id"
                                                            value="' . $commentIds . '">
                                                        <input type="hidden" name="is_replay" value="1">
                                                        <input type="hidden" name="id"
                                                            value="' . $commentIds . '">
                                                        <input type="hidden" name="userComment"
                                                            value="' . $comment->user->id . '">
                                                        <button type="submit"
                                                            class="btn btn-primary btn-sm float-end">Post</button>
                                                    </div>

                                                    <div style="text-align: right !important;">
                                                        <img id="loadingOnReply' . $commentIds . '"
                                                            src="' . asset('img/VAyR.gif') . '" alt=""
                                                            style="height: 40px; width: 40px; display: none;">
                                                    </div>
                                                </form>
                                            </div>


                                        <div id="commentsEditFromComment' . $commentIds . '"
                                                style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2"
                                                style="scroll-margin-top: 100px;">
                                                <form class="complainEditImage' . $commentIds . '" id="complaintOnEdit' . $commentIds . '"
                                                    action="' . route('admin.complain-replay-update') . '" method="post"
                                                    enctype="multipart/form-data">
                                                    ' . csrf_field() . '
                                                    <div id="textareaEditCommentMessage' . $commentIds . '"
                                                        class="form-control textareamessage" contenteditable="true">
                                                        ' . $comment->message . '
                                                    </div>
                                                    <input type="hidden" id="hiddenInputEditMessage' . $commentIds . '"
                                                        name="message">
                                                    <div class="my-2">
                                                        <label for="editImageReply' . $commentIds . '">
                                                            <div id="imageContainerComplainReplyUpdate' . $commentIds . '"
                                                                style="width: 100px; height: auto;">
                                                            </div>
                                                            <i class="mdi mdi-image mdi-24px"></i>
                                                            <input type="file" id="editImageReply' . $commentIds . '"
                                                                name="image"
                                                                class="hidden sr-only imageInputVideoReplyEdit' . $commentIds . '"
                                                                hidden>
                                                        </label>
                                                        <input type="hidden" id="commentId" name="commentId"
                                                            value="' . $commentIds . '">
                                                        <input type="hidden" name="id"
                                                            value="' . $commentIds . '">
                                                        <button type="submit"
                                                            class="btn btn-primary btn-sm float-end">Post</button>
                                                    </div>

                                                    <div style="text-align: right !important;">
                                                        <img id="loading-on-comment-reply' . $commentIds . '"
                                                            src="' . asset('img/VAyR.gif') . '" alt=""
                                                            style="height: 40px; width: 40px; display: none;">
                                                    </div>
                                                </form>
                                            </div>';

            if ($comment->comments != null && $comment->comments->isNotEmpty()) {
                $data .= '<ul class="list" depth="1" style="--depth: 1">';
                if ($comment->comments) {
                    foreach ($comment->comments as $index => $reply) {
                        $data .=   '<li style="--nested: true;">
                                                                <div class="comment">
                                                                    <div class="user">
                                                                        <img id="commentUserImage' . $reply->id . '" class="img-fluid img img-rounded"
                                                                            src="' . ($reply->user->image ? asset($reply->user->image) :  defaultUserImage()) . '"
                                                                            alt="" style="border-radius: 50%;">
                                                                    </div>';


                        $data .=  '<div class="">

                                                                        <div class="comment__body">
                                                                            <span><strong
                                                                                    class="text-dark">' . $reply->user->name . '</strong>
                                                                            </span><br />
                                                                            <span class="text-dark">' . $reply->message . '
                                                                            </span>
                                                                        </div>';

                        if ($reply->image) {
                            $data .= '<div class="mt-1">
                                                                                <img id="commentUserImage' . $reply->id . '" class="img-fluid img"
                                                                                    src="' . asset('img/' . $reply->image) . '"
                                                                                    alt=""
                                                                                    style="width: 50%; margin: auto !important; border-radius: 5% !important;">
                                                                            </div>';
                        }

                        $now = Carbon::now();
                        $diffInSecondsreply = $now->diffInSeconds($reply->created_at);
                        $diffInMinutesreply = $now->diffInMinutes($reply->created_at);
                        $diffInHoursreply = $now->diffInHours($reply->created_at);
                        $diffInDaysreply = $now->diffInDays($reply->created_at);
                        $diffInMonthsreply = $now->diffInMonths($reply->created_at);
                        $diffInYearsreply = $now->diffInYears($reply->created_at);

                        if ($diffInSecondsreply < 60) {
                            $timeDifferencereply = $diffInSecondsreply . 's';
                        } elseif ($diffInMinutesreply < 60) {
                            $timeDifferencereply = $diffInMinutesreply . 'm';
                        } elseif ($diffInHoursreply < 24) {
                            $timeDifferencereply = $diffInHoursreply . 'H';
                        } elseif ($diffInDaysreply < 30) {
                            $timeDifferencereply = $diffInDaysreply . 'D';
                        } elseif ($diffInMonthsreply < 12) {
                            $timeDifferencereply = $diffInMonthsreply . 'M';
                        } else {
                            $timeDifferencereply = $diffInYearsreply . 'Y';
                        }


                        $reply_message = $reply->message;
                        $after_nbsp = strstr($reply_message, '&nbsp;'); // Get the part after &nbsp;
                        $after_nbsp = strip_tags($after_nbsp); // Remove any HTML tags
                        $only_text = trim(str_replace('&nbsp;', '', $after_nbsp)); // Remove &nbsp; and trim spaces
                        $count = strlen($only_text); // Get the length of the remaining string




                        $data .= '<div class="comment__actions">
                                                                            <p>' . $timeDifferencereply . ' </p>
                                                                            <p>Like</p>
                                                                         
                                                                           <p class="text-muted" id="showCommentFormReply' . $reply->id . '"> Reply</p>
                                                                          
                                                                            <p>' .  $count . 'CH</p>';

                        if ($comment->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {


                            $data .= '<p class="text-muted" id="showCommentFormEdit' . $reply->id . '"> Edit</p>';
                            $data .= '<p onclick="deleteVideo(event, \'' . route('admin.comments.comments.delete', ['complainId' => $reply->id, 'videoId' => $commentIds]) . '\'); return false;">Delete</p>';
                        }

                        $data .= '</div>
                                                                    </div>
                                                                </div>

                                                                <div  id="commentsFromReply' . $reply->id . '"
                                                                    style="display: none; width: 90%; margin: auto;"
                                                                    class="p-2 bg-white mb-2"
                                                                    style="scroll-margin-top: 100px;">
                                                                    <form class="complainEditImage' . $reply->id . '"
                                                                        id="one-complaint-reply' . $reply->id . '"
                                                                        action="' . route('admin.complain-replay-store')  . '"
                                                                        method="post" enctype="multipart/form-data">
                                                                        ' . csrf_field() . '
                                                                       <div id="textareaMessageReply' . $reply->id . '"
                                                        class="form-control editable-div" contenteditable="true">
                                                        <b class="text-primary">' . $reply->user->name . '</b>&nbsp;
                                                    </div>
                                                                        <input type="hidden"
                                                                            id="hiddenInputReply' . $reply->id . '"
                                                                            name="message">
                                                                        <div class="my-2">
                                                                            <label
                                                                                for="imageReplyChield' . $reply->id . '">
                                                                                <div id="imageContainerComplainReplyOne' . $reply->id . '"
                                                                                    style="width: 100px; height: auto;">
                                                                                </div>
                                                                                <i class="mdi mdi-image mdi-24px"></i>
                                                                                <input type="file"
                                                                                    id="imageReplyChield' . $reply->id . '"
                                                                                    name="image"
                                                                                    class="hidden sr-only imageInputVideoReply' . $reply->id . '"
                                                                                    hidden>
                                                                            </label>
                                                                            <input type="hidden" id="commentId"
                                                                                name="commentId"
                                                                                value="' . $reply->id . '">
                                                                             <input type="hidden" name="isRead" value="' . $commentIds . '">
                                                                            <input type="hidden" name="is_replay"
                                                                                value="1">
                                                                           <input type="hidden" name="id"
                                                            value="' . $commentIds . '">
                                                                            <input type="hidden" name="userComment"
                                                                                value="' . $reply->user->id . '">
                                                                            <button type="submit"
                                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                                        </div>
                                                                        <div style="text-align: right !important;">
                                                                            <img id="loadingOnReply' . $reply->id . '"
                                                                                src="' . asset('img/VAyR.gif') . '"
                                                                                alt=""
                                                                                style="height: 40px; width: 40px; display: none;">
                                                                        </div>
                                                                    </form>
                                                                </div>

                                                                 <div id="commentsEditFrom' . $reply->id . '"
                                                style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2"
                                                style="scroll-margin-top: 100px;">
                                                <form class="complainEditImage' . $reply->id . '" id="complaintOnEdit' . $reply->id . '"
                                                    action="' . route('admin.comment-replay-update') . '" method="post"
                                                    enctype="multipart/form-data">
                                                    ' . csrf_field() . '
                                                    <div id="textareaEditMessageReply' . $reply->id . '"
                                                        class="form-control textareamessage" contenteditable="true">
                                                        ' . $reply->message . '
                                                    </div>
                                                    <input type="hidden" id="hiddenInputEditMessage' . $reply->id . '"
                                                        name="message">
                                                    <div class="my-2">
                                                        <label for="editImageReply' . $reply->id . '">
                                                            <div id="imageContainerComplainReplyUpdate' . $reply->id . '"
                                                                style="width: 100px; height: auto;">
                                                            </div>
                                                            <i class="mdi mdi-image mdi-24px"></i>
                                                            <input type="file" id="editImageReply' . $reply->id . '"
                                                                name="image"
                                                                class="hidden sr-only imageInputVideoReplyEdit' . $reply->id . '"
                                                                hidden>
                                                        </label>
                                                        <input type="hidden" id="commentId" name="commentId"
                                                            value="' . $reply->id . '">
                                                      <input type="hidden" name="id"
                                                            value="' . $commentIds . '">
                                                        <button type="submit"
                                                            class="btn btn-primary btn-sm float-end">Post</button>
                                                    </div>

                                                    <div style="text-align: right !important;">
                                                        <img id="loading-on-comment-reply' . $reply->id . '"
                                                            src="' . asset('img/VAyR.gif') . '" alt=""
                                                            style="height: 40px; width: 40px; display: none;">
                                                    </div>
                                                </form>
                                            </div>';

                        if ($reply->replayComments != null && $reply->replayComments->isNotEmpty()) {
                            $data .=  '<ul class="list" depth="2" style="--depth: 2">';
                            foreach ($reply->replayComments as $replyData) {
                                $data .=  '<li style="">
                                                                                <div class="comment justify-content-center">
                                                                                    <div class="user">
                                                                                        <img id="commentUserImage' . $reply->id . '" class="img-fluid img img-rounded"
                                                                                            src="' . ($replyData->user->image ? asset($replyData->user->image) :  defaultUserImage()) . '"
                                                                                            alt=""
                                                                                            style="border-radius: 50%;">
                                                                                    </div>
                                                                         <div class="">
                                                                                        <!-- body -->
                                                                                        <div class="comment__body justify-content-center"
                                                                                            style="text-align: justify !important;">
                                                                                            <span><strong
                                                                                                    class="text-dark">' . $replyData->user->name . '
                                                                                                </strong></span><br />
                                                                                            <span class="text-dark justify-content-center">
                                                                                                ' . $replyData->message . '</span>
                                                                                        </div>';
                                if ($replyData->image) {
                                    $data .= '<div class="mt-1">
                                                                                                <img id="commentImage' . $replyData->id . '" class="img-fluid img"
                                                                                                    src="' . asset('img/' . $replyData->image) . '"
                                                                                                    alt=""
                                                                                                    style="width: 50%; margin: auto !important; border-radius: 5% !important;">
                                                                                            </div>';
                                }

                                $now = Carbon::now();
                                $diffInSecondsreplyData = $now->diffInSeconds($replyData->created_at);
                                $diffInMinutesreplyData = $now->diffInMinutes($replyData->created_at);
                                $diffInHoursreplyData = $now->diffInHours($replyData->created_at);
                                $diffInDaysreplyData = $now->diffInDays($replyData->created_at);
                                $diffInMonthsreplyData = $now->diffInMonths($replyData->created_at);
                                $diffInYearsreplyData = $now->diffInYears($replyData->created_at);
                                $timeDifferencereplyData = '';
                                if ($diffInSecondsreplyData < 60) {
                                    $timeDifferencereplyData = $diffInSecondsreplyData . 's';
                                } elseif ($diffInMinutesreply < 60) {
                                    $timeDifferencereplyData = $diffInMinutesreplyData . 'm';
                                } elseif ($diffInHoursreplyData < 24) {
                                    $timeDifferencereplyData = $diffInHoursreplyData . 'H';
                                } elseif ($diffInDaysreplyData < 30) {
                                    $timeDifferencereplyData = $diffInDaysreplyData . 'D';
                                } elseif ($diffInMonthsreplyData < 12) {
                                    $timeDifferencereply = $diffInMonthsreplyData . 'M';
                                } else {
                                    $timeDifferencereplyData = $diffInYearsreplyData . 'Y';
                                }

                                $reply_message_data = $replyData->message;
                                $after_nbsp_data = strstr($reply_message_data, '&nbsp;'); // Get the part after &nbsp;
                                $after_nbsp_data = strip_tags($after_nbsp_data); // Remove any HTML tags
                                $only_text_data = trim(str_replace('&nbsp;', '', $after_nbsp_data)); // Remove &nbsp; and trim spaces
                                $count_data = strlen($only_text_data); // Get the length of the remaining string


                                $data .= '<div class="comment__actions justify-content-center" style="gap: 7px !important;">
                                                                                            <p> ' . $timeDifferencereplyData . ' </p>
                                                                                         
                                                                                          
                                                                                                  <p class="text-muted" id="showCommentFormReplyData' . $replyData->id . '">Reply</p>';
                                if ($replyData->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {
                                    $data .= '
                                                                                                <p class="text-muted" id="showCommentFormEditData' . $replyData->id . '">Edit</p>
                                                                                                <p onclick="deleteVideo(event, \'' . route('admin.comments.comments.delete', ['complainId' => $replyData->id, 'videoId' => $commentIds]) . '\'); return false;">
                                                                                                    Delete
                                                                                                </p>';
                                }
                                $data .= '</div>
                                                                                    </div>
                                                                                </div>


                                                                                <div id="commentsReplyData' . $replyData->id . '"
                                                                                    style="display: none; width: 90%; margin: auto;"
                                                                                    class="p-2 bg-white mb-2"
                                                                                    style="scroll-margin-top: 100px;">
                                                                                    <form
                                                                                        class="complainEditImage' . $replyData->id . '"
                                                                                        id="reply-on-complaint-two' . $replyData->id . '"
                                                                                        action="' . route('admin.complain-replay-store')  . '"
                                                                                        method="post"
                                                                                        enctype="multipart/form-data">
                                                                                        ' . csrf_field() . '

                                                                                       <div id="textareaMessageData' . $replyData->id . '"
                                                        class="form-control editable-div" contenteditable="true">
                                                        <b class="text-primary">' . $replyData->user->name . '</b>&nbsp;
                                                    </div>

                                                                                        <input type="hidden"
                                                                                            id="hiddenInputReplyData' . $replyData->id . '"
                                                                                            name="message">


                                                                                        <div class="my-2">
                                                                                            <label
                                                                                                for="imageReplyreplyData' . $replyData->id . '">
                                                                                                <div id="imageContainerComplainReplyData' . $replyData->id . '"
                                                                                                    style="width: 100px; height: auto;">
                                                                                                </div>
                                                                                                <i
                                                                                                    class="mdi mdi-image mdi-24px"></i>
                                                                                                <input type="file"
                                                                                                    id="imageReplyreplyData' . $replyData->id . '"
                                                                                                    name="image"
                                                                                                    class="hidden sr-only imageInputVideoReply' . $replyData->id . '"
                                                                                                    hidden>
                                                                                            </label>
                                                                                            <input type="hidden"
                                                                                                id="commentId"
                                                                                                name="commentId"
                                                                                                value="' . $reply->id . '">

                                                                                            <input type="hidden" name="isRead" value="' . $commentIds . '">
                                                                                           <input type="hidden" name="id"
                                                            value="' . $commentIds . '">
                                                                                            <input type="hidden"
                                                                                                name="userComment"
                                                                                                value="' . $replyData->user->id . '">
                                                                                            <input type="hidden"
                                                                                                name="is_replay"
                                                                                                value="1">
                                                                                            <button type="submit"
                                                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                                                        </div>
                                                                                        <div
                                                                                            style="text-align: right !important;">
                                                                                            <img id="loadingOnReply' . $replyData->id . '"
                                                                                                src="' . asset('img/VAyR.gif') . '"
                                                                                                alt=""
                                                                                                style="height: 40px; width: 40px; display: none;">
                                                                                        </div>
                                                                                    </form>
                                                                                </div>

                                                                                <div id="videocommentEditTwo' . $replyData->id . '"
                                                                                    style="display: none; width: 90%; margin: auto;"
                                                                                    class="p-2 bg-white mb-2"
                                                                                    style="scroll-margin-top: 100px;">
                                                                                    <form
                                                                                        class="complainReplyImage' . $replyData->id . '"
                                                                                        id="complaintOnEdit' . $replyData->id . '"
                                                                                        action="' . route('admin.comment-replay-update') . '"
                                                                                        method="post"
                                                                                        enctype="multipart/form-data">
                                                                                        ' . csrf_field() . '
                                                                                        <div id="textareaEditMessageData' . $replyData->id . '"
                                                                                            class="form-control textareamessage"
                                                                                            contenteditable="true">
                                                                                            ' . $replyData->message . '
                                                                                        </div>
                                                                                        <input type="hidden"
                                                                                            id="hiddenInputEditData' . $replyData->id . '"
                                                                                            name="message">
                                                                                        <div class="my-2">
                                                                                            <label
                                                                                                for="editImageReplyData' . $replyData->id . '">

                                                                                                <div id="ContainerComplainReplyUpdate' . $replyData->id . '"
                                                                                                    style="width: 100px; height: auto;">
                                                                                                </div>
                                                                                                <i
                                                                                                    class="mdi mdi-image mdi-24px"></i>
                                                                                                <input type="file"
                                                                                                    id="editImageReplyData' . $replyData->id . '"
                                                                                                    name="image"
                                                                                                    class="hidden sr-only imageInputVideoReplyEdit' . $replyData->id . '"
                                                                                                    hidden>
                                                                                            </label>
                                                                                            <input type="hidden"
                                                                                                id="commentId"
                                                                                                name="commentId"
                                                                                                value="' . $replyData->id . '">
                                                                                          <input type="hidden" name="id"
                                                            value="' . $commentIds . '">
                                                                                            <button type="submit"
                                                                                                class="btn btn-primary btn-sm float-end">Post</button>
                                                                                        </div>
                                                                                        <div
                                                                                            style="text-align: right !important;">
                                                                                            <img id="loading-on-comment-reply' . $replyData->id . '"
                                                                                                src="' . asset('img/VAyR.gif') . '"
                                                                                                alt=""
                                                                                                style="height: 40px; width: 40px; display: none;">
                                                                                        </div>
                                                                                    </form>
                                                                                </div>
                                                                            
                                                                            </li>';
                            }

                            $data .=  '</ul>';
                        }

                        $data .= '</li>';
                    }
                    $data .=  '</ul>';
                }
            }
            $data .=   '</li>';
        }

        $data .= '</ul>

                                  </div>
                        </div>
                    </div>
                </div>';


        return $data;
    }
}
