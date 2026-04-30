<?php

namespace App\Repositories;

use App\Models\LikeCount;
use App\Models\UserFollow;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StudentPostRepository
{
    public function studentPost($comments)
    {

        $data = '';
        foreach ($comments as $key => $comment) {

            $totalComment = $comment->count();

            if ($comment->replayComments != null && $comment->replayComments->isNotEmpty()) {
                foreach ($comment->replayComments as $reply) {
                    $totalComment += $this->calculateTotalComments($reply);
                }
            }

            $posLikeCount = LikeCount::where('comment_id', $comment->id)->where('reaction_type', 1)->count();
            $posLoveCount = LikeCount::where('comment_id', $comment->id)->where('reaction_type', 2)->count();
            $posHahaCount = LikeCount::where('comment_id', $comment->id)->where('reaction_type', 3)->count();
            $posSadCount = LikeCount::where('comment_id', $comment->id)->where('reaction_type', 4)->count();
            $posAngryCount = LikeCount::where('comment_id', $comment->id)->where('reaction_type', 5)->count();

            $posReactCount = LikeCount::where('comment_id', $comment->id)->where('reaction_type', 4)->count();
           


            $posLikeUser = LikeCount::where('comment_id', $comment->id)->where('reaction_type', 1)->where('user_id', Auth::user()->id)->count();
            $posLoveUser = LikeCount::where('comment_id', $comment->id)->where('reaction_type', 2)->where('user_id', Auth::user()->id)->count();
            $posHahaUser = LikeCount::where('comment_id', $comment->id)->where('reaction_type', 3)->where('user_id', Auth::user()->id)->count();
            $posSadUser = LikeCount::where('comment_id', $comment->id)->where('reaction_type', 4)->where('user_id', Auth::user()->id)->count();
            $posAngryUser = LikeCount::where('comment_id', $comment->id)->where('reaction_type', 5)->where('user_id', Auth::user()->id)->count();

            $posReactUser = LikeCount::where('comment_id', $comment->id)->where('reaction_type', 4)->where('user_id', Auth::user()->id)->count();
           



            $posLikeCheck = LikeCount::where('user_id', Auth::id())->where('comment_id', $comment->id)->first();
            $data .= ' <div class="my-4 container editModalHide' . $comment->id . '">
            <form action="' . route('student.post.edit.post') . '" id="editCommunityPost' . $comment->id . '" method="POST" data-target="exampleTargetValue' . $comment->id . '" enctype="multipart/form-data">
                ' . csrf_field() . '
                   <div class="modal fade" id="createPostModalEdit' . $comment->id . '" tabindex="-1" aria-labelledby="exampleModalLabelEdit' . $comment->id . '" aria-hidden="true">
                       <div class="modal-dialog">
                           <div class="modal-content">
                               <div class="modal-header">
                                   <h5 class="modal-title" id="exampleModalLabelEdit' . $comment->id . '">Edit Post</h5>
                                   <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                       <span aria-hidden="true">&times;</span>
                                   </button>
                               </div>
                               <div class="modal-body">
                                   <textarea class="form-control" rows="3" name="message" placeholder="Whats on your mind?" id="modalTextarea' . $comment->id . '" style="word-break: break-word; white-space: pre-wrap; overflow-wrap: break-word; resize: vertical; height: auto !important; width: 100%; box-sizing: border-box;">' . $comment->message . '</textarea>
                                     <input type="hidden" id="commentId' . $comment->id . '" name="comment_id" value="' . $comment->id . '">
                                   <div class="image-preview-container mt-3" id="modalImagePreviewContainer' . $comment->id . '">
                                   
                                   <div class="image-preview">';

            if ($comment->postImage) {
                foreach ($comment->postImage as $key => $postImage) {
                    $data .= '<span id="removeImageEdit' . $postImage->id . '"><img src="' . asset("img/" . $postImage->image) . '" alt="Selected Image">
                                                                   <input type="hidden" name="postimage" value="' . $postImage->image . '">
                                                                   <a id="removeEditImage' . $postImage->id . '" href="#" class="remove-image" data-index="0">×</a></div><div class="image-preview"></span>';
                }
            }

            $data .= '</div>
                                                               </div>
                                                               <label for="editModalImageUpload' . $comment->id . '" class="btn btn-outline-primary mt-3">
                                                                   <i class="fas fa-camera"></i> Add Photos
                                                               </label>
                                                               <input type="file" id="editModalImageUpload' . $comment->id . '" name="image[]" class="d-none" accept="image/*" multiple>
                                                               <div style="text-align: right !important;">
                                                                   <img id="loading-on-reply' . $comment->id . '" src="' . asset('img/VAyR.gif') . '" style="height: 40px; width: 40px; display: none;" alt="">
                                                               </div>
                                                            </div>
                                                              <div class="modal-">
                                                               <div class="container">
                                                                   <div class="row mb-3">
                                                                       <div class="col-6"> <button type="button" class="btn btn-danger btn-block" data-dismiss="modal">Cancel</button> <br> </div>
                                                                       <div class="col-6"> <input type="submit" class="btn btn-primary btn-block"></input> <br> </div>
                                                                   </div>
                                                               </div>
                                                           </div>
                                                       </div>
                                                   </div>
                                               </div>
                                       </form>
                                   </div>';

            $data .= ' <div class="my-4 container editModalReportHide' . $comment->id . '">
            <form action="' . route('student.post.edit.post') . '" id="editCommunityPost' . $comment->id . '" method="POST" data-target="exampleTargetValue' . $comment->id . '" enctype="multipart/form-data">
                ' . csrf_field() . '
                   <div class="modal fade" id="createReportModalEdit' . $comment->id . '" tabindex="-1" aria-labelledby="exampleReportModalLabelEdit' . $comment->id . '" aria-hidden="true">
                       <div class="modal-dialog">
                           <div class="modal-content">
                               <div class="modal-header">
                                   <h5 class="modal-title" id="exampleReportModalLabelEdit' . $comment->id . '"></h5>
                                   <p>Report On This Post</p>
                                   <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                       <span aria-hidden="true">&times;</span>
                                   </button>
                               </div>
                               <div class="modal-body">
                                   <textarea class="form-control" rows="3" name="message" placeholder="Whats on your mind?" id="modalTextarea' . $comment->id . '" style="word-break: break-word; white-space: pre-wrap; overflow-wrap: break-word; resize: vertical; width: 100%; box-sizing: border-box;"></textarea>
                                     <input type="hidden" id="commentId' . $comment->id . '" name="comment_id" value="' . $comment->id . '">
                                   <div class="image-preview-container mt-3" id="modalImagePreviewContainer' . $comment->id . '">
                                   <div class="image-preview">';


            $data .= '</div>
                                                               </div>
                                                               <div style="text-align: right !important;">
                                                                   <img id="loading-on-reply' . $comment->id . '" src="' . asset('img/VAyR.gif') . '" style="height: 40px; width: 40px; display: none;" alt="">
                                                               </div>
                                                            </div>
                                                              <div class="modal-">
                                                               <div class="container">
                                                                   <div class="row mb-3">
                                                                       <div class="col-6"> <button type="button" class="btn btn-danger btn-block" data-dismiss="modal">Cancel</button> <br> </div>
                                                                       <div class="col-6"> <input type="submit" class="btn btn-primary btn-block"></input> <br> </div>
                                                                   </div>
                                                               </div>
                                                           </div>
                                                       </div>
                                                   </div>
                                               </div>
                                       </form>
                                   </div>';


            $data .= ' <form action="' . route('student.post.store') . '" id="communityPostReply' . $comment->id . '" method="POST" data-target="exampleTargetValue' . $comment->id . '" enctype="multipart/form-data">
                       ' . csrf_field() . '
                       <div class="modal fade" id="createPostModalComments' . $comment->id . '" tabindex="-1" aria-labelledby="exampleModalLabelComments' . $comment->id . '" aria-hidden="true">
                           <div class="modal-dialog">
                               <div class="modal-content">
                                   <div class="modal-header">
                                       <h5 class="modal-title" id="exampleModalLabelComments' . $comment->id . '">Reply Comment</h5>
                                       <input type="hidden" name="commentable_id" value="' . $comment->id . '">
                                       <input type="hidden" name="commentId" value="' . $comment->id . '">
                                       <input type="hidden" name="mainCommentUser" value="' . $comment->id . '">
                                       <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                           <span aria-hidden="true">×</span>
                                       </button>
                                   </div>
                                   <div class="modal-body">
                                       <textarea class="form-control" rows="3" name="message" placeholder="Whats on your mind?" id="modalTextareaComments' . $comment->id . '" style="word-break: break-word; white-space: pre-wrap; overflow-wrap: break-word; resize: vertical; width: 100%; box-sizing: border-box;"></textarea>
                                       <div class="image-preview-container mt-3" id="modalImagePreviewContainerComments' . $comment->id . '">
                                       </div>
                                       <label for="modalImageUploadComments' . $comment->id . '" class="btn btn-outline-primary mt-3">
                                           <i class="fas fa-camera"></i>   Add Photos
                                       </label>
                                       <input type="file" id="modalImageUploadComments' . $comment->id . '" name="image[]" class="d-none" accept="image/*" multiple="">
                                       <div style="text-align: right !important;">
                                               <img id="loading-reply' . $comment->id . '" src="' . asset('img/VAyR.gif') . '" style="height: 40px; width: 40px; display: none;" alt="">
                                           </div>
                                   </div>
                                   <div class="modal-">
                                       <div class="container">
                                           <div class="row mb-3">
                                               <div class="col-6"> <button type="button" class="btn btn-danger btn-block" data-dismiss="modal">Cancel</button> <br> </div>
                                               <div class="col-6"> <input type="submit" class="btn btn-primary btn-block"><br> </div>
                                           </div>
                                       </div>
                                   </div>
                               </div>
                           </div>
                       </div>
                   </form>
           
           <div class="post-card">
               <div class="container pt-3 pl-3 post-header">
                   <div class="d-flex align-items-center">
                   <a href="' . route('student.about', $comment->user->id) . '" style="text-decoration: none !important;">
                       <img src="' . ($comment->user->image ? asset($comment->user->image) :  defaultUserImage()) . '" alt="User Avatar" style="margin-right: 10px;">
                       </a>
                       <div>
                       <a href="' . route('student.about', $comment->user->id) . '" style="text-decoration: none !important;">
                           <p class="mb-0 fw-bold" style="font-size: 15px; color: black; font-weight: 600;">' . $comment->user->name . '</p>
                           </a>
                           <div class="text-dark mt-0">' . $comment->created_at->format('d-m-y  h:i:s A') . '</div>
                       </div>
                   </div>';
            $data .= ' <div class="dropdown">
                       <button class="btn btn-link text-muted dropdown-toggle" type="button" id="postOptions' . $comment->id . '">
                          <i class="fas fa-ellipsis-h"></i>
                       </button>
                       <div class="dropdown-menu dropdown-menu-right" aria-labelledby="postOptions' . $comment->id . '">';
            if ($comment->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {
                $data .= ' <a href="#" class="dropdown-item" id="editPost' . $comment->id . '">Edit</a>
                           <a class="dropdown-item" onclick="deleteComment(' . $comment->id . ',' . $comment->id . ')">Delete</a>';
            }
            $data .= ' <a href="#" class="dropdown-item" id="reportPost' . $comment->id . '">Report</a>';

            $data .= ' </div>
                   </div>';

            $data .= ' </div>
                  <div class="post-content">

                   <p class=" break-word mb-2" style="text-align: justify !important; font-size: 15px; width: 95%; margin: auto; color: black;" id="readMoreButton' . $comment->id . '"> ' . nl2br(Str::limit($comment->message, 100, '&nbsp;<span class="fw-bold"> Read More..</span>'))  . ' </p>';

            $totalImages = count($comment->postImage);
            $imagesToShow = 3;
            if ($totalImages == 1) {
                $data .=  ' <p id="readLessMainButton' . $comment->id . '" class=" d-none break-word mb-2" style="text-align: justify !important; font-size: 15px; width: 95%; margin: auto; color: black;" > ' . nl2br($comment->message) . '<span class="fw-bold" id="readLessButton' . $comment->id . '"> Show less </span> </p> <div class="image-grid">';
            } else {
                $data .=  ' <p id="readLessMainButton' . $comment->id . '" class=" d-none break-word mb-2" style="text-align: justify !important; font-size: 15px; width: 95%; margin: auto; color: black;" > ' . nl2br($comment->message) . '<span class="fw-bold" id="readLessButton' . $comment->id . '"> Show less </span> </p> <div class="image-grid imagePosition">';
            }
            foreach ($comment->postImage as $index => $commentImage) {
                if ($index < $imagesToShow) {
                    $data .= '<a href="' . asset("img/" . $commentImage->image) . '" data-fancybox="gallery' . $comment->id . '">
                                           <img class="img-fluid" src="' . asset("img/" . $commentImage->image) . '" alt="Image ' . $index + 1 . '">
                                       </a>';
                } elseif ($index == $imagesToShow) {
                    $remainingImages = $totalImages - $imagesToShow;
                    $data .= '<a href="' . asset("img/" . $commentImage->image) . '" data-fancybox="gallery' . $comment->id . '">
                                           <div class="more-images">
                                               <img class="img-fluid" src="' . asset("img/" . $commentImage->image) . '" alt="Image ' . $index + 1 . '">
                                               <span class="more-text">+' . $remainingImages . '</span>
                                           </div>
                                       </a>';
                } elseif ($totalImages > $imagesToShow) {
                    // Add a hidden class or style for images beyond the 4th
                    $data .= ' <a href="' . asset("img/" . $commentImage->image) . '" data-fancybox="gallery' . $comment->id . '" class="hidden-image" style="display: none;">
                                            <img class="img-fluid" src="' . asset("img/" . $commentImage->image) . '" alt="Image ' . ($index + 1) . '">
                                        </a>';
                }
            }

            $data .= '</div>
                               </div>

                              <div class="modal fade show" id="likeModalLong' . $comment->id . '" tabindex="-1" role="dialog" aria-labelledby="bbbvvvv" aria-modal="true" aria-hidden="true">
                               <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                                   <div class="modal-content"><div class="" style="max-height: calc(70vh - 200px); overflow-y: auto;">
                                               <div class="reaction-list">
                                               <div class="reaction-header d-flex align-items-center justify-content-between">';

            if (isset($posLikeCheck->reaction_type) && $posLikeCheck->reaction_type == 1) {

                // $data .= ' <div id="showReactionIcon' . $comment->id . '">
                // <span id="posDislike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 1 . '"> <img src="'.asset('images/icon/emoji-like.gif').'" title="Like" alt="Girl in a jacket" width="35" height="35" style="background: #ffe6e6; padding: 4px;  border-radius: 25px;"> '. $posLikeCount .'
                // <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 2 . '">  <img src="'.asset('images/icon/emoji-love.gif').'" title="Love" alt="Girl in a jacket" width="35" height="35">'. $posLoveCount .'</span>
                // <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 3 . '"><img src="'.asset('images/icon/emoji-haha.gif').'" title="Haha" alt="Girl in a jacket" width="35" height="35"> '.$posHahaCount.'
                // <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 4 . '"><img src="'.asset('images/icon/emoji-sad.gif').'" title="Sad" alt="Girl in a jacket" width="35" height="35"> '.$posReactCount.'
                // <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 4 . '"><img src="'.asset('images/icon/emoji-angry.gif').'" title="Angry" alt="Girl in a jacket" width="35" height="35"> '.$posReactCount.'
                // </div>';

                $data .= ' <div id="showReactionIcon' . $comment->id . '">
                                                <span id="posDislike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 1 . '"><img src="' . asset('images/icon/emoji-like.gif') . '" title="Like" alt="Girl in a jacket" width="42" height="42" style="background: #f4a460; padding: 7px;  border-radius: 25px;"> <span style=" visibility: hidden;"> ' . $posLikeCount . '</span> </span>
                                                <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 2 . '"><img src="' . asset('images/icon/emoji-love.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' . $posLoveCount . '</span></span>
                                                <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 3 . '"><img src="' . asset('images/icon/emoji-haha.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' . $posHahaCount . '</span></span>
                                                <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 4 . '"><img src="' . asset('images/icon/emoji-sad.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' . $posReactCount . '</span></span>
                                                 <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 5 . '"><img src="' . asset('images/icon/emoji-angry.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' . $posReactCount . '</span></span>
                                                </div>';
            } elseif ((isset($posLikeCheck->reaction_type) && $posLikeCheck->reaction_type == 2)) {
                // $data .= ' <div id="showReactionIcon' . $comment->id . '">
                // <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 1 . '">👍'. $posLikeCount .'</span>
                // <span id="posDislike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 2 . '" style="background: #ffe6e6; padding: 7px;  border-radius: 25px;">❤️ '. $posLoveCount .'</span>
                // <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 3 . '">😮 '.$posHahaCount.'</span>
                // <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 4 . '">😂 '.$posReactCount.'</span>
                // </div>';
                $data .= ' <div id="showReactionIcon' . $comment->id . '">
                                                <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 1 . '"><img src="' . asset('images/icon/emoji-like.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35" > <span style=" visibility: hidden;"> ' . $posLikeCount . '</span> </span>
                                                <span id="posDislike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 2 . '"><img src="' . asset('images/icon/emoji-love.gif') . '" title="Like" alt="Girl in a jacket" width="42" height="42" style="background: #4169E1; padding: 7px;  border-radius: 25px;"> <span style=" visibility: hidden;">' . $posLoveCount . '</span></span>
                                                <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 3 . '"><img src="' . asset('images/icon/emoji-haha.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' . $posHahaCount . '</span></span>
                                                <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 4 . '"><img src="' . asset('images/icon/emoji-sad.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' . $posReactCount . '</span></span>
                                                 <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 5 . '"><img src="' . asset('images/icon/emoji-angry.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' . $posReactCount . '</span></span>
                                                </div>';
            } elseif ((isset($posLikeCheck->reaction_type) && $posLikeCheck->reaction_type == 3)) {
                // $data .= ' <div id="showReactionIcon' . $comment->id . '">
                // <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 1 . '">👍'. $posLikeCount .'</span>
                // <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 2 . '">❤️ '. $posLoveCount .'</span>
                // <span id="posDislike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 3 . '" style="background: #ffe6e6; padding: 7px;  border-radius: 25px;"> 😮 '.$posHahaCount.'</span>
                // <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 4 . '">😂 '.$posReactCount.'</span>
                // </div>';

                $data .= ' <div id="showReactionIcon' . $comment->id . '">
                                                <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 1 . '"><img src="' . asset('images/icon/emoji-like.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;"> ' . $posLikeCount . '</span> </span>
                                                <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 2 . '"><img src="' . asset('images/icon/emoji-love.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' . $posLoveCount . '</span></span>
                                                <span id="posDislike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 3 . '"><img src="' . asset('images/icon/emoji-haha.gif') . '" title="Like" alt="Girl in a jacket" width="42" height="42" style="background: #4169E1; padding: 7px;  border-radius: 25px;"> <span style=" visibility: hidden;">' . $posHahaCount . '</span></span>
                                                <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 4 . '"><img src="' . asset('images/icon/emoji-sad.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' . $posReactCount . '</span></span>
                                                 <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 5 . '"><img src="' . asset('images/icon/emoji-angry.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' . $posReactCount . '</span></span>
                                                </div>';
            } elseif ((isset($posLikeCheck->reaction_type) && $posLikeCheck->reaction_type == 4)) {
                // $data .= ' <div id="showReactionIcon' . $comment->id . '">
                // <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 1 . '">👍'. $posLikeCount .'</span>
                // <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 2 . '">❤️ '. $posLoveCount .'</span>
                // <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 3 . '">😮 '.$posHahaCount.'</span>
                // <span id="posDislike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 4 . '" style="background: #ffe6e6; padding: 7px;  border-radius: 25px;">😂 '.$posReactCount.'</span>
                // </div>';
                $data .= ' <div id="showReactionIcon' . $comment->id . '">
                                                <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 1 . '"><img src="' . asset('images/icon/emoji-like.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;"> ' . $posLikeCount . '</span> </span>
                                                <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 2 . '"><img src="' . asset('images/icon/emoji-love.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' . $posLoveCount . '</span></span>
                                                <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 3 . '"><img src="' . asset('images/icon/emoji-haha.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' . $posHahaCount . '</span></span>
                                                <span id="posDislike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 4 . '"><img src="' . asset('images/icon/emoji-sad.gif') . '" title="Like" alt="Girl in a jacket" width="42" height="42" style="background: #4169E1; padding: 7px;  border-radius: 25px;"> <span style=" visibility: hidden;">' . $posReactCount . '</span></span>
                                                 <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 5 . '"><img src="' . asset('images/icon/emoji-angry.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' . $posReactCount . '</span></span>
                                                </div>';
            }elseif ((isset($posLikeCheck->reaction_type) && $posLikeCheck->reaction_type == 5)) {
                // $data .= ' <div id="showReactionIcon' . $comment->id . '">
                // <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 1 . '">👍'. $posLikeCount .'</span>
                // <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 2 . '">❤️ '. $posLoveCount .'</span>
                // <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 3 . '">😮 '.$posHahaCount.'</span>
                // <span id="posDislike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 4 . '" style="background: #ffe6e6; padding: 7px;  border-radius: 25px;">😂 '.$posReactCount.'</span>
                // </div>';
                $data .= ' <div id="showReactionIcon' . $comment->id . '">
                                                <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 1 . '"><img src="' . asset('images/icon/emoji-like.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;"> ' . $posLikeCount . '</span> </span>
                                                <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 2 . '"><img src="' . asset('images/icon/emoji-love.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' . $posLoveCount . '</span></span>
                                                <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 3 . '"><img src="' . asset('images/icon/emoji-haha.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' . $posHahaCount . '</span></span>
                                                <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 4 . '"><img src="' . asset('images/icon/emoji-sad.gif') . '" title="Like" alt="Girl in a jacket" width="42" height="42" > <span style=" visibility: hidden;">' . $posReactCount . '</span></span>
                                                 <span id="posDislike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 5 . '"><img src="' . asset('images/icon/emoji-angry.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35" style="background: #4169E1; padding: 7px;  border-radius: 25px;"> <span style=" visibility: hidden;">' . $posReactCount . '</span></span>
                                                </div>';
            } else {

                // $data .= ' <div id="showReactionIcon' . $comment->id . '">
                // <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 1 . '">👍'. $posLikeCount .'</span>
                // <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 2 . '">❤️ '. $posLoveCount .'</span>
                // <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 3 . '">😮 '.$posHahaCount.'</span>
                // <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 4 . '">😂 '.$posReactCount.'</span>
                // </div>';

                $data .= ' <div id="showReactionIcon' . $comment->id . '">
                                                <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 1 . '"><img src="' . asset('images/icon/emoji-like.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;"> ' . $posLikeCount . '</span> </span>
                                                <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 2 . '"><img src="' . asset('images/icon/emoji-love.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' . $posLoveCount . '</span></span>
                                                <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 3 . '"><img src="' . asset('images/icon/emoji-haha.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' . $posHahaCount . '</span></span>
                                                <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 4 . '"><img src="' . asset('images/icon/emoji-sad.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' . $posReactCount . '</span></span>
                                                 <span id="postLike' . $comment->id . '" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '" data-main-react-id="' . 5 . '"><img src="' . asset('images/icon/emoji-angry.gif') . '" title="Like" alt="Girl in a jacket" width="35" height="35"> <span style=" visibility: hidden;">' . $posReactCount . '</span></span>
                                                </div>';
            }

            
            $data .= ' <button class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                                                   </div></div>
                                          
                                   </div>
                                   </div>
                               </div>
                               </div>


                               <div class="modal fade" id="exampleModalLong' . $comment->id . '" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                               <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                                   <div class="modal-content">';
            $likeLists = LikeCount::with('user')->where('comment_id', $comment->id)->get();
            $likeListsLikes = LikeCount::with('user')->where('comment_id', $comment->id)->where('reaction_type', 1)->get();
            $likeListsLoves = LikeCount::with('user')->where('comment_id', $comment->id)->where('reaction_type', 2)->get();
            $likeListsHahas = LikeCount::with('user')->where('comment_id', $comment->id)->where('reaction_type', 3)->get();
            $likeListsAngrys = LikeCount::with('user')->where('comment_id', $comment->id)->where('reaction_type', 4)->get();
            $likeListsSad = LikeCount::with('user')->where('comment_id', $comment->id)->where('reaction_type', 5)->get();
            $data .= '<div class="" style="max-height: calc(70vh - 200px); overflow-y: auto;">
                                               <div class="reaction-list">
                                               <div class="reaction-header d-flex align-items-center justify-content-between">';

            $data .= ' <div class="reaction-container">
                                                           <span id="checkAllLike' . $comment->id . '" class="selectCheckWhoAll' . $comment->id . '">All</span>
                                                           <span id="checkWhoLike' . $comment->id . '" class="selectCheckWhoLike' . $comment->id . '" style=""><img src="' .  asset('images/icon/emoji-like.gif') . '" title="Like" alt="Girl in a jacket" width="20" height="20">' . $posLikeCount . '</span>
                                                           <span id="checkWhoLove' . $comment->id . '" class="selectCheckWhoLove' . $comment->id . '"> <img src="' .  asset('images/icon/emoji-love.gif') . '" title="Love" alt="Girl in a jacket" width="20" height="20">' . $posLoveCount . '</span>
                                                           <span id="checkWhoHaha' . $comment->id . '" class="selectCheckWhoHaha' . $comment->id . '"> <img src="' .  asset('images/icon/emoji-haha.gif') . '" title="Haha" alt="Girl in a jacket" width="20" height="20">' . $posHahaCount . '</span>
                                                           <span id="checkWhoAngry' . $comment->id . '" class="selectCheckWhoAngry' . $comment->id . '"><img src="' .  asset('images/icon/emoji-sad.gif') . '" title="Angry" alt="Girl in a jacket" width="20" height="20"> ' . $posReactCount . '</span>
                                                           <span id="checkWhoSad' . $comment->id . '" class="selectCheckWhoSad' . $comment->id . '"><img src="' .  asset('images/icon/emoji-angry.gif') . '" title="Angry" alt="Girl in a jacket" width="20" height="20"> ' . $posSadCount . '</span>
                                                           <div class="selected-reaction-line"></div>
                                                      
                                                           </div>';

            $data .= ' <button class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                                                   </div>';

            $data .= '<span id="mainLike' . $comment->id . '">';
            foreach ($likeLists as $key => $likeList) {
                $checkFollower = UserFollow::where('user_id', $likeList->user->id)->where('follower_id', Auth::id())->first();
                if (isset($checkFollower)) {
                    $data .= '<div class="reaction-item fw-bold text-dark">
                                                           <img src="' . ($likeList->user->image ? asset($likeList->user->image) :  defaultUserImage()) . '" alt="User">
                                                            <span >  <a href="' . route('student.about', $likeList->user->id) . '" class="text-dark">' . $likeList->user->name . '</a> </span>
                                                             <button class="btn bg-primary btn-sm text-white d-none" id="userFollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Follow</button>
                                                             <button class="btn bg-warning  btn-sm text-white" id="userUnfollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Unfollow</button>
                                                                </div>';
                } else {

                    $data .= '<div class="reaction-item fw-bold text-dark">
                                                      <img src="' . ($likeList->user->image ? asset($likeList->user->image) :  defaultUserImage()) . '" alt="User">
                                                       <span >  <a href="' . route('student.about', $likeList->user->id) . '" class="text-dark">' . $likeList->user->name . '</a> </span>';

                    if ($likeList->reaction_type == 1) {
                        $data .= ' <span class="ml-2"> <img src="' .  asset('images/icon/like.svg') . '" title="Like" alt="Girl in a jacket" width="5" height="5" style="height: 20px; width: 20px;"> </span>';
                    } elseif ($likeList->reaction_type == 2) {
                        $data .= ' <span class="ml-2"> <img src="' .  asset('images/icon/love.svg') . '" title="Love" alt="Girl in a jacket" width="5" height="5" style="height: 20px; width: 20px;"> </span>';
                    } elseif ($likeList->reaction_type == 3) {
                        $data .= ' <span class="ml-2"> <img src="' .  asset('images/icon/haha.svg') . '" title="Haha" alt="Girl in a jacket" width="5" height="5" style="height: 20px; width: 20px;"> </span>';
                    } elseif ($likeList->reaction_type == 4) {
                        $data .= ' <span class="ml-2"> <img src="' .  asset('images/icon/emoji-sad.png') . '" title="Sad" alt="Girl in a jacket" width="5" height="5" style="height: 20px; width: 20px;"> </span>';
                    } elseif ($likeList->reaction_type == 5) {
                        $data .= ' <span class="ml-2"> <img src="' .  asset('images/icon/angry.png') . '" title="Angry" alt="Girl in a jacket" width="5" height="5" style="height: 20px; width: 20px;"> </span>';
                    }



                    $data .= '   <button class="btn bg-primary btn-sm text-white" id="userFollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Follow</button>
                                                        <button class="btn bg-warning  btn-sm text-white d-none" id="userUnfollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Unfollow</button>
                                                           </div>';
                }
            }
            $data .= '</span>';





            $data .= '<span class="d-none" id="isLike' . $comment->id . '">';
            foreach ($likeListsLikes as $key => $likeList) {
                $checkFollower = UserFollow::where('user_id', $likeList->user->id)->where('follower_id', Auth::id())->first();
                if (isset($checkFollower)) {
                    $data .= '<div class="reaction-item fw-bold text-dark">
                                                           <img src="' . ($likeList->user->image ? asset($likeList->user->image) :  defaultUserImage()) . '" alt="User">
                                                            <span >  <a href="' . route('student.about', $likeList->user->id) . '" class="text-dark">' . $likeList->user->name . '</a> </span>
                                                             <button class="btn bg-primary btn-sm text-white d-none" id="userFollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Follow</button>
                                                             <button class="btn bg-warning  btn-sm text-white" id="userUnfollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Unfollow</button>
                                                                </div>';
                } else {

                    $data .= '<div class="reaction-item fw-bold text-dark">
                                                      <img src="' . ($likeList->user->image ? asset($likeList->user->image) :  defaultUserImage()) . '" alt="User">
                                                       <span >  <a href="' . route('student.about', $likeList->user->id) . '" class="text-dark">' . $likeList->user->name . '</a> </span>
                                                       <span class="ml-2"> <img src="' .  asset('images/icon/like.svg') . '" title="Like" alt="Girl in a jacket" width="5" height="5" style="height: 20px; width: 20px;"> </span>
                                                        <button class="btn bg-primary btn-sm text-white" id="userFollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Follow</button>
                                                        <button class="btn bg-warning  btn-sm text-white d-none" id="userUnfollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Unfollow</button>
                                                           </div>';
                }
            }
            $data .= '</span>';



            $data .= '<span class="d-none" id="isAreLove' . $comment->id . '">';
            foreach ($likeListsLoves as $key => $likeList) {
                $checkFollower = UserFollow::where('user_id', $likeList->user->id)->where('follower_id', Auth::id())->first();
                if (isset($checkFollower)) {
                    $data .= '<div class="reaction-item fw-bold text-dark">
                                                           <img src="' . ($likeList->user->image ? asset($likeList->user->image) :  defaultUserImage()) . '" alt="User">
                                                            <span >  <a href="' . route('student.about', $likeList->user->id) . '" class="text-dark">' . $likeList->user->name . 'dsf dfg fd g</a> </span>
                                                             <button class="btn bg-primary btn-sm text-white d-none" id="userFollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Follow</button>
                                                             <button class="btn bg-warning  btn-sm text-white" id="userUnfollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Unfollow</button>
                                                                </div>';
                } else {

                    $data .= '<div class="reaction-item fw-bold text-dark">
                                                      <img src="' . ($likeList->user->image ? asset($likeList->user->image) :  defaultUserImage()) . '" alt="User">
                                                       <span >  <a href="' . route('student.about', $likeList->user->id) . '" class="text-dark">' . $likeList->user->name . '</a> </span>
                                                       <span class="ml-2"> <img src="' .  asset('images/icon/love.svg') . '" title="Like" alt="Girl in a jacket" width="5" height="5" style="height: 20px; width: 20px;"> </span>
                                                        <button class="btn bg-primary btn-sm text-white" id="userFollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Follow</button>
                                                        <button class="btn bg-warning  btn-sm text-white d-none" id="userUnfollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Unfollow</button>
                                                           </div>';
                }
            }
            $data .= '</span>';

            $data .= '<span class="d-none" id="isHaha' . $comment->id . '">';
            foreach ($likeListsHahas as $key => $likeList) {
                $checkFollower = UserFollow::where('user_id', $likeList->user->id)->where('follower_id', Auth::id())->first();
                if (isset($checkFollower)) {
                    $data .= '<div class="reaction-item fw-bold text-dark">
                                                           <img src="' . ($likeList->user->image ? asset($likeList->user->image) :  defaultUserImage()) . '" alt="User">
                                                            <span >  <a href="' . route('student.about', $likeList->user->id) . '" class="text-dark">' . $likeList->user->name . '</a> </span>
                                                             <button class="btn bg-primary btn-sm text-white d-none" id="userFollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Follow</button>
                                                               <span class="ml-2"> <img src="' .  asset('images/icon/haha.svg') . '" title="Like" alt="Girl in a jacket" width="5" height="5" style="height: 20px; width: 20px;"> </span>
                                                             <button class="btn bg-warning  btn-sm text-white" id="userUnfollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Unfollow</button>
                                                                </div>';
                } else {
                    $data .= '<div class="reaction-item fw-bold text-dark">
                                                      <img src="' . ($likeList->user->image ? asset($likeList->user->image) :  defaultUserImage()) . '" alt="User">
                                                       <span >  <a href="' . route('student.about', $likeList->user->id) . '" class="text-dark">' . $likeList->user->name . '</a> </span>
                                                       <span class="ml-2"> <img src="' .  asset('images/icon/haha.svg') . '" title="Like" alt="Girl in a jacket" width="5" height="5" style="height: 20px; width: 20px;"> </span>
                                                        <button class="btn bg-primary btn-sm text-white" id="userFollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Follow</button>
                                                        <button class="btn bg-warning  btn-sm text-white d-none" id="userUnfollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Unfollow</button>
                                                           </div>';
                }
            }
            $data .= '</span>';

            $data .= '<span class="d-none" id="isAngry' . $comment->id . '">';
            foreach ($likeListsAngrys as $key => $likeList) {
                $checkFollower = UserFollow::where('user_id', $likeList->user->id)->where('follower_id', Auth::id())->first();
                if (isset($checkFollower)) {
                    $data .= '<div class="reaction-item fw-bold text-dark">
                                                           <img src="' . ($likeList->user->image ? asset($likeList->user->image) :  defaultUserImage()) . '" alt="User">
                                                            <span >  <a href="' . route('student.about', $likeList->user->id) . '" class="text-dark">' . $likeList->user->name . '</a> </span>
                                                             <button class="btn bg-primary btn-sm text-white d-none" id="userFollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Follow</button>
                                                             <button class="btn bg-warning  btn-sm text-white" id="userUnfollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Unfollow</button>
                                                                </div>';
                } else {

                    $data .= '<div class="reaction-item fw-bold text-dark">
                                                      <img src="' . ($likeList->user->image ? asset($likeList->user->image) :  defaultUserImage()) . '" alt="User">
                                                       <span >  <a href="' . route('student.about', $likeList->user->id) . '" class="text-dark">' . $likeList->user->name . '</a> </span>
                                                       <span class="ml-2"> <img src="' .  asset('images/icon/sad.png') . '" title="Like" alt="Girl in a jacket" width="5" height="5" style="height: 20px; width: 20px;"> </span>
                                                        <button class="btn bg-primary btn-sm text-white" id="userFollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Follow</button>
                                                        <button class="btn bg-warning  btn-sm text-white d-none" id="userUnfollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Unfollow</button>
                                                           </div>';
                }
            }
            $data .= '</span>';


            $data .= '<span class="d-none" id="isSad' . $comment->id . '">';
            foreach ($likeListsSad as $key => $likeList) {
                $checkFollower = UserFollow::where('user_id', $likeList->user->id)->where('follower_id', Auth::id())->first();
                if (isset($checkFollower)) {
                    $data .= '<div class="reaction-item fw-bold text-dark">
                                                           <img src="' . ($likeList->user->image ? asset($likeList->user->image) :  defaultUserImage()) . '" alt="User">
                                                            <span >  <a href="' . route('student.about', $likeList->user->id) . '" class="text-dark">' . $likeList->user->name . '</a> </span>
                                                             <button class="btn bg-primary btn-sm text-white d-none" id="userFollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Follow</button>
                                                             <button class="btn bg-warning  btn-sm text-white" id="userUnfollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Unfollow</button>
                                                                </div>';
                } else {

                    $data .= '<div class="reaction-item fw-bold text-dark">
                                                      <img src="' . ($likeList->user->image ? asset($likeList->user->image) :  defaultUserImage()) . '" alt="User">
                                                       <span >  <a href="' . route('student.about', $likeList->user->id) . '" class="text-dark">' . $likeList->user->name . '</a> </span>
                                                       <span class="ml-2"> <img src="' .  asset('images/icon/sad.png') . '" title="Like" alt="Girl in a jacket" width="5" height="5" style="height: 20px; width: 20px;"> </span>
                                                        <button class="btn bg-primary btn-sm text-white" id="userFollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Follow</button>
                                                        <button class="btn bg-warning  btn-sm text-white d-none" id="userUnfollow' . $likeList->user->id . '' . $comment->id . '" data-user-id="' . $likeList->user->id . '">Unfollow</button>
                                                           </div>';
                }
            }
            $data .= '</span>';

            

            $data .= '</div>
                                          
                                   </div>
                                   </div>
                               </div>
                               </div>

               <!-- Post Actions First -->

                 <div class="post-actions" >';

            if (isset($posLikeCheck)) {

                if (isset($posLikeCheck->reaction_type) && $posLikeCheck->reaction_type == 1) {

                    $data .= '<p data-toggle="modal" data-target="#exampleModalLong' . $comment->id . '"> <span id="showLikeCount' . $comment->id . '">' . $comment->like->count() . '</span>';

                    if (!empty($posLikeCount) && $posLikeCount > $posLikeUser) {
                        $data .= '<span id="showLikeIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/like.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLikeIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posLikeCount) && $posLikeCount <= $posLikeUser) {

                        $data .= '<span id="showLikeIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/like.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLikeIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showLikeIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowLikeIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }

                    if (!empty($posLoveCount) && $posLoveCount > $posLoveUser) {
                        $data .= '<span id="showLoveIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/love.svg') . '" title="Love" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLoveIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posLoveCount) && $posLoveCount <= $posLoveUser) {

                        $data .= '<span id="showLoveIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/love.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLoveIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showLoveIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowLoveIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }

                    if (!empty($posHahaCount) && $posHahaCount > $posHahaUser) {

                        $data .= '<span id="showHaraIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/haha.svg') . '" title="Haha" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowHaraIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posHahaCount) && $posHahaCount <= $posHahaUser) {

                        $data .= '<span id="showHaraIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/haha.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowHaraIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showHaraIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowHaraIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }

                    if (!empty($posSadCount) && $posSadCount > $posSadUser) {
                        $data .= '<span id="showSadIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/emoji-sad.png') . '" title="Sad" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowSadIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posSadCount) && $posSadCount <= $posSadUser) {

                        $data .= '<span id="showSadIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/emoji-sad.png') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowSadIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showSadIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowSadIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }


                    if (!empty($posAngryCount) && $posAngryCount > $posAngryUser) {
                        $data .= '<span id="showAngryIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/angry.png') . '" title="Sad" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowAngryIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posAngryCount) && $posAngryCount <= $posAngryUser) {

                        $data .= '<span id="showAngeyIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/angry.png') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowAngryIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showAngryIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowAngryIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }


                    $data .= '</span>';
                } elseif ((isset($posLikeCheck->reaction_type) && $posLikeCheck->reaction_type == 2)) {

                    $data .= '<p data-toggle="modal" data-target="#exampleModalLong' . $comment->id . '"> <span id="showLikeCount' . $comment->id . '">' . $comment->like->count() . '</span>';

                    if (!empty($posLikeCount) && $posLikeCount > $posLikeUser) {
                        $data .= '<span id="showLikeIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/like.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLikeIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posLikeCount) && $posLikeCount <= $posLikeUser) {

                        $data .= '<span id="showLikeIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/like.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLikeIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showLikeIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowLikeIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }

                    if (!empty($posLoveCount) && $posLoveCount > $posLoveUser) {
                        $data .= '<span id="showLoveIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/love.svg') . '" title="Love" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLoveIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posLoveCount) && $posLoveCount <= $posLoveUser) {

                        $data .= '<span id="showLoveIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/love.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLoveIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showLoveIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowLoveIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }

                    if (!empty($posHahaCount) && $posHahaCount > $posHahaUser) {

                        $data .= '<span id="showHaraIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/haha.svg') . '" title="Haha" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowHaraIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posHahaCount) && $posHahaCount <= $posHahaUser) {

                        $data .= '<span id="showHaraIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/haha.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowHaraIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showHaraIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowHaraIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }

                    if (!empty($posSadCount) && $posSadCount > $posSadUser) {
                        $data .= '<span id="showSadIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/emoji-sad.png') . '" title="Sad" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowSadIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posSadCount) && $posSadCount <= $posSadUser) {

                        $data .= '<span id="showSadIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/emoji-sad.png') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowSadIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showSadIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowSadIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }


                    if (!empty($posAngryCount) && $posAngryCount > $posAngryUser) {
                        $data .= '<span id="showAngryIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/angry.png') . '" title="Sad" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowAngryIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posAngryCount) && $posAngryCount <= $posAngryUser) {

                        $data .= '<span id="showAngeyIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/angry.png') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowAngryIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showAngryIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowAngryIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }


                    $data .= '</span>';
                } elseif ((isset($posLikeCheck->reaction_type) && $posLikeCheck->reaction_type == 3)) {

                    $data .= '<p data-toggle="modal" data-target="#exampleModalLong' . $comment->id . '"> <span id="showLikeCount' . $comment->id . '">' . $comment->like->count() . '</span>';

                    if (!empty($posLikeCount) && $posLikeCount > $posLikeUser) {
                        $data .= '<span id="showLikeIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/like.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLikeIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posLikeCount) && $posLikeCount <= $posLikeUser) {

                        $data .= '<span id="showLikeIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/like.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLikeIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showLikeIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowLikeIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }

                    if (!empty($posLoveCount) && $posLoveCount > $posLoveUser) {
                        $data .= '<span id="showLoveIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/love.svg') . '" title="Love" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLoveIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posLoveCount) && $posLoveCount <= $posLoveUser) {

                        $data .= '<span id="showLoveIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/love.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLoveIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showLoveIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowLoveIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }

                    if (!empty($posHahaCount) && $posHahaCount > $posHahaUser) {

                        $data .= '<span id="showHaraIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/haha.svg') . '" title="Haha" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowHaraIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posHahaCount) && $posHahaCount <= $posHahaUser) {

                        $data .= '<span id="showHaraIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/haha.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowHaraIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showHaraIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowHaraIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }

                    if (!empty($posSadCount) && $posSadCount > $posSadUser) {
                        $data .= '<span id="showSadIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/emoji-sad.png') . '" title="Sad" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowSadIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posSadCount) && $posSadCount <= $posSadUser) {

                        $data .= '<span id="showSadIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/emoji-sad.png') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowSadIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showSadIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowSadIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }


                    if (!empty($posAngryCount) && $posAngryCount > $posAngryUser) {
                        $data .= '<span id="showAngryIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/angry.png') . '" title="Sad" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowAngryIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posAngryCount) && $posAngryCount <= $posAngryUser) {

                        $data .= '<span id="showAngeyIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/angry.png') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowAngryIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showAngryIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowAngryIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }


                    $data .= '</span>';
                } elseif ((isset($posLikeCheck->reaction_type) && $posLikeCheck->reaction_type == 4)) {



                    $data .= '<p data-toggle="modal" data-target="#exampleModalLong' . $comment->id . '"> <span id="showLikeCount' . $comment->id . '">' . $comment->like->count() . '</span>';

                    if (!empty($posLikeCount) && $posLikeCount > $posLikeUser) {
                        $data .= '<span id="showLikeIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/like.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLikeIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posLikeCount) && $posLikeCount <= $posLikeUser) {

                        $data .= '<span id="showLikeIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/like.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLikeIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showLikeIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowLikeIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }

                    if (!empty($posLoveCount) && $posLoveCount > $posLoveUser) {
                        $data .= '<span id="showLoveIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/love.svg') . '" title="Love" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLoveIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posLoveCount) && $posLoveCount <= $posLoveUser) {

                        $data .= '<span id="showLoveIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/love.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLoveIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showLoveIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowLoveIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }

                    if (!empty($posHahaCount) && $posHahaCount > $posHahaUser) {

                        $data .= '<span id="showHaraIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/haha.svg') . '" title="Haha" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowHaraIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posHahaCount) && $posHahaCount <= $posHahaUser) {

                        $data .= '<span id="showHaraIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/haha.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowHaraIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showHaraIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowHaraIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }

                    if (!empty($posSadCount) && $posSadCount > $posSadUser) {
                        $data .= '<span id="showSadIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/emoji-sad.png') . '" title="Sad" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowSadIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posSadCount) && $posSadCount <= $posSadUser) {

                        $data .= '<span id="showSadIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/emoji-sad.png') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowSadIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showSadIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowSadIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }


                    if (!empty($posAngryCount) && $posAngryCount > $posAngryUser) {
                        $data .= '<span id="showAngryIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/angry.png') . '" title="Sad" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowAngryIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posAngryCount) && $posAngryCount <= $posAngryUser) {

                        $data .= '<span id="showAngeyIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/angry.png') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowAngryIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showAngryIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowAngryIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }


                    $data .= '</span>';

                }elseif ((isset($posLikeCheck->reaction_type) && $posLikeCheck->reaction_type == 5)) {


                    $data .= '<p data-toggle="modal" data-target="#exampleModalLong' . $comment->id . '"> <span id="showLikeCount' . $comment->id . '">' . $comment->like->count() . '</span>';

                    if (!empty($posLikeCount) && $posLikeCount > $posLikeUser) {
                        $data .= '<span id="showLikeIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/like.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLikeIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posLikeCount) && $posLikeCount <= $posLikeUser) {

                        $data .= '<span id="showLikeIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/like.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLikeIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showLikeIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowLikeIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }

                    if (!empty($posLoveCount) && $posLoveCount > $posLoveUser) {
                        $data .= '<span id="showLoveIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/love.svg') . '" title="Love" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLoveIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posLoveCount) && $posLoveCount <= $posLoveUser) {

                        $data .= '<span id="showLoveIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/love.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLoveIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showLoveIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowLoveIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }

                    if (!empty($posHahaCount) && $posHahaCount > $posHahaUser) {

                        $data .= '<span id="showHaraIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/haha.svg') . '" title="Haha" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowHaraIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posHahaCount) && $posHahaCount <= $posHahaUser) {

                        $data .= '<span id="showHaraIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/haha.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowHaraIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showHaraIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowHaraIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }

                    if (!empty($posSadCount) && $posSadCount > $posSadUser) {
                        $data .= '<span id="showSadIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/emoji-sad.png') . '" title="Sad" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowSadIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posSadCount) && $posSadCount <= $posSadUser) {

                        $data .= '<span id="showSadIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/emoji-sad.png') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowSadIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showSadIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowSadIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }


                    if (!empty($posAngryCount) && $posAngryCount > $posAngryUser) {
                        $data .= '<span id="showAngryIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/angry.png') . '" title="Sad" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowAngryIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posAngryCount) && $posAngryCount <= $posAngryUser) {

                        $data .= '<span id="showAngeyIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/angry.png') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowAngryIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showAngryIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowAngryIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }


                    $data .= '</span>';
                } else {

                    $data .= '<p data-toggle="modal" data-target="#exampleModalLong' . $comment->id . '"> <span id="showLikeCount' . $comment->id . '">' . $comment->like->count() . '</span> ';

                    if (!empty($posLikeCount) && $posLikeCount > $posLikeUser) {
                        $data .= '<span id="showLikeIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/like.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLikeIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posLikeCount) && $posLikeCount <= $posLikeUser) {

                        $data .= '<span id="showLikeIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/like.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLikeIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showLikeIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowLikeIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }

                    if (!empty($posLoveCount) && $posLoveCount > $posLoveUser) {
                        $data .= '<span id="showLoveIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/love.svg') . '" title="Love" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLoveIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posLoveCount) && $posLoveCount <= $posLoveUser) {

                        $data .= '<span id="showLoveIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/love.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowLoveIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showLoveIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowLoveIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }

                    if (!empty($posHahaCount) && $posHahaCount > $posHahaUser) {

                        $data .= '<span id="showHaraIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/haha.svg') . '" title="Haha" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowHaraIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posHahaCount) && $posHahaCount <= $posHahaUser) {

                        $data .= '<span id="showHaraIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/haha.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowHaraIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showHaraIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowHaraIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }

                    if (!empty($posSadCount) && $posSadCount > $posSadUser) {
                        $data .= '<span id="showSadIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/emoji-sad.png') . '" title="Sad" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowSadIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posSadCount) && $posSadCount <= $posSadUser) {

                        $data .= '<span id="showSadIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/emoji-sad.png') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowSadIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showSadIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowSadIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }


                    if (!empty($posAngryCount) && $posAngryCount > $posAngryUser) {
                        $data .= '<span id="showAngryIcon' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/angry.png') . '" title="Sad" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowAngryIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                    } elseif (!empty($posAngryCount) && $posAngryCount <= $posAngryUser) {

                        $data .= '<span id="showAngeyIconUser' . $comment->id . '">';
                        $data .= '<img src="' .  asset('images/icon/angry.png') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                        $data .= '</span><span id="checkShowAngryIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                    } else {
                        $data .= '<span id="showAngryIcon' . $comment->id . '">';
                        $data .= '</span><span id="checkShowAngryIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                        $data .= '</span>';
                    }


                    $data .= '</span>';
                }
            } else {
                if($comment->like->count() >0){
                    $data .= '<p data-toggle="modal" data-target="#exampleModalLong' . $comment->id . '"> <span id="showLikeCount' . $comment->id . '">' . $comment->like->count() . '</span> <span class="icondesign">';

                }else{
                    $data .= '<p data-toggle="modal" data-target="#exampleModalLong' . $comment->id . '"> <span id="showLikeCount' . $comment->id . '"></span> <span class="icondesign">';

                }
              
                $data .= '</span>';
                if (!empty($posLikeCount) && $posLikeCount > $posLikeUser) {
                    $data .= '<span id="showLikeIcon' . $comment->id . '">';
                    $data .= '<img src="' .  asset('images/icon/like.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                    $data .= '</span><span id="checkShowLikeIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                } elseif (!empty($posLikeCount) && $posLikeCount < $posLikeUser) {

                    $data .= '<span id="showLikeIconUser' . $comment->id . '">';
                    $data .= '<img src="' .  asset('images/icon/like.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                    $data .= '</span><span id="checkShowLikeIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                } else {
                    $data .= '<span id="showLikeIcon' . $comment->id . '">';

                    $data .= '</span>';
                }

                if (!empty($posLoveCount) && $posLoveCount > $posLoveUser) {

                    $data .= '<span id="showLoveIcon' . $comment->id . '">';
                    $data .= '<img src="' .  asset('images/icon/love.svg') . '" title="Love" alt="Girl in a jacket" width="20" height="20">';
                    $data .= '</span><span id="checkShowLoveIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                } elseif (!empty($posLoveCount) && $posLoveCount < $posLoveUser) {

                    $data .= '<span id="showLoveIconUser' . $comment->id . '">';
                    $data .= '<img src="' .  asset('images/icon/love.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                    $data .= '</span><span id="checkShowLoveIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                } else {
                    $data .= '<span id="showLoveIcon' . $comment->id . '">';

                    $data .= '</span>';
                }

                if (!empty($posHahaCount) && $posHahaCount > $posHahaUser) {

                    $data .= '<span id="showHaraIcon' . $comment->id . '">';
                    $data .= '<img src="' .  asset('images/icon/haha.svg') . '" title="Haha" alt="Girl in a jacket" width="20" height="20">';
                    $data .= '</span><span id="checkShowHaraIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                } elseif (!empty($posHahaCount) && $posHahaCount < $posHahaUser) {

                    $data .= '<span id="showHaraIconUser' . $comment->id . '">';
                    $data .= '<img src="' .  asset('images/icon/like.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                    $data .= '</span><span id="checkShowHaraIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                } else {
                    $data .= '<span id="showHaraIcon' . $comment->id . '">';
                    $data .= '</span>';
                }

                if (!empty($posReactCount) && $posReactCount > $posReactUser) {
                    $data .= '<span id="showSadIcon' . $comment->id . '">';
                    $data .= '<img src="' .  asset('images/icon/sad.png') . '" title="Sad" alt="Girl in a jacket" width="20" height="20">';
                    $data .= '</span><span id="checkShowSadIcon' . $comment->id . '" style="visibility: hidden;">1</span>';
                } elseif (!empty($posReactCount) && $posReactCount < $posReactUser) {

                    $data .= '<span id="showSadIconUser' . $comment->id . '">';
                    $data .= '<img src="' .  asset('images/icon/like.svg') . '" title="Like" alt="Girl in a jacket" width="20" height="20">';
                    $data .= '</span><span id="checkShowSadIcon' . $comment->id . '" style="visibility: hidden;">2</span>';
                } else {
                    $data .= '<span id="showSadIcon' . $comment->id . '">';
                    $data .= '</span>';
                }


                $data .= '  </span>
                </p> 

                  <a href="#" class="text-primary d-none" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '">   <i class="far fa-thumbs-up" ></i>   <span>' . $comment->like->count() . '</span></a> ';
            }

            $data .= ' <p></p> ';

            $data .= '
                </a> <a href="#">';

            $data  .= ' ' .  $comment->getAllChildrenCount() . ' Comments
            </a>   </a> <a href="#">';

            $data  .= ' ' .  $comment->getAllChildrenCount() . ' Share
            </a>';

            $data .= '</div>

               <div class="post-actions" id="asdfg">';

            if (isset($posLikeCheck)) {

                if (isset($posLikeCheck->reaction_type) && $posLikeCheck->reaction_type == 1) {

                    $data .= ' <a href="#" class="d-none" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '"> <i class="far fa-thumbs-up"></i></a>
                <a href="#" data-toggle="modal" data-target="#likeModalLong' . $comment->id . '" class="text-primary" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '"> <span id="reactShow' . $comment->id . '">    <small>you</small>  <img src="' .  asset('images/icon/emoji-like.gif') . '" title="Like" alt="Girl in a jacket" width="20" height="20">  </span>  </a>';
                } elseif ((isset($posLikeCheck->reaction_type) && $posLikeCheck->reaction_type == 2)) {


                    $data .= ' <a href="#" class="d-none" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '"> <i class="far fa-thumbs-up"></i> </a>
                <a href="#" data-toggle="modal" data-target="#likeModalLong' . $comment->id . '" class="text-primary" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '"> <span id="reactShow' . $comment->id . '">  <small>you</small>  <img src="' .  asset('images/icon/emoji-love.gif') . '" title="Like" alt="Girl in a jacket" width="20" height="20">  </span>  </a>';
                } elseif ((isset($posLikeCheck->reaction_type) && $posLikeCheck->reaction_type == 3)) {

                    $data .= '<a href="#" class="d-none" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '"> <i class="far fa-thumbs-up"></i> </a>
                <a href="#" data-toggle="modal" data-target="#likeModalLong' . $comment->id . '" class="text-primary" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '"> <span id="reactShow' . $comment->id . '">  <small>you</small>   <img src="' .  asset('images/icon/emoji-haha.gif') . '" title="Like" alt="Girl in a jacket" width="20" height="20">  </span>  </a>';
                } elseif ((isset($posLikeCheck->reaction_type) && $posLikeCheck->reaction_type == 4)) {


                    $data .= '<a href="#" class="d-none" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '"> <i class="far fa-thumbs-up"></i> </a>
            <a href="#" data-toggle="modal" data-target="#likeModalLong' . $comment->id . '" class="text-primary" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '"> <span id="reactShow' . $comment->id . '">  <small>you</small> <img src="' .  asset('images/icon/emoji-sad.gif') . '" title="Like" alt="Girl in a jacket" width="20" height="20">  </span>  </a>';
                } elseif ((isset($posLikeCheck->reaction_type) && $posLikeCheck->reaction_type == 5)) {


                    $data .= '<a href="#" class="d-none" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '"> <i class="far fa-thumbs-up"></i> </a>
            <a href="#" data-toggle="modal" data-target="#likeModalLong' . $comment->id . '" class="text-primary" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '"> <span id="reactShow' . $comment->id . '">  <small>you</small> <img src="' .  asset('images/icon/emoji-angry.gif') . '" title="Like" alt="Girl in a jacket" width="20" height="20">  </span>  </a>';
                } else {


                    $data .= '<a href="#" class="d-none" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '"> <i class="far fa-thumbs-up"></i></a>
            <a href="#" data-toggle="modal" data-target="#likeModalLong' . $comment->id . '" class="text-primary" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '"> <span id="reactShow' . $comment->id . '">   <i class="far fa-thumbs-up" ></i>  </span>  </a>';
                }
            } else {

                $data .= '  </span>
            

            <a href="#" data-toggle="modal" data-target="#likeModalLong' . $comment->id . '" class="" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '" data-main-comment-id="' . $comment->id . '"> 
            <span id="reactShow' . $comment->id . '" style="font-size : 17px;     margin-bottom: 6px;"> <span style="font-size : 13px;"> Like </span> <i class="far fa-thumbs-up"></i></span></a>
              <a href="#" class="text-primary d-none" data-user-id="' . $comment->user->id . '" data-comment-id="' . $comment->id . '">   <i class="far fa-thumbs-up" ></i>   <span>' . $comment->like->count() . '</span></a> ';
            }


            $data .= ' <a href="#" data-bs-toggle="collapse" id="collapseFiveReply' . $comment->id . '" data-bs-target="#replyCollapse' . $comment->id . '">';
            $data  .= ' <i class="far fa-comment"></i> Comments
                   </a>';
            $data .= ' <a onclick="shareData([' . $comment->id . ',' . $comment->user->id . '])"> <i class="fas fa-share"></i> Share</a>
               </div>

               <div id="videoCommentsReply' . $comment->id . '" class="d-none">
                   <div class="card mb-0 rounded-0">
                       <div id="replyCollapse' . $comment->id . '" class="collapse show mt-2" aria-labelledby="headingFive" data-bs-parent="#custom-accordion-one">
                           <div class="card-body">
                               <form id="video-on-reply" style="width: 95%; margin: auto;" action="" method="post" data-target="exampleTargetValue' . $comment->id . '" enctype="multipart/form-data">
                                   ' . csrf_field() . '
                                   <div class="">
                                       <div class="create-post d-flex align-items-center">
                                           <textarea rows="1" class="mainTextareaComment" id="mainTextareaComment' . $comment->id . '" placeholder="Share your comment here"></textarea>
                                       </div>
                                   </div>
                                   <div style="text-align: right !important;">
                                       <img id="loading-on-reply" src="' . asset('img/VAyR.gif') . '" alt="">
                                   </div>
                               </form>
                               <div class="wrapper">
                                   <ul id="depthOne" class="list" depth="0" style="--depth: 0;">';

            if ($comment->replayComments != null && $comment->replayComments->isNotEmpty()) {
                if ($comment->replayComments) {
                    foreach ($comment->replayComments as $index => $reply) {

                        $now = Carbon::now();
                        $diffInSeconds = $now->diffInSeconds($reply->created_at);
                        $diffInMinutes = $now->diffInMinutes($reply->created_at);
                        $diffInHours = $now->diffInHours($reply->created_at);
                        $diffInDays = $now->diffInDays($reply->created_at);
                        $diffInMonths = $now->diffInMonths($reply->created_at);
                        $diffInYears = $now->diffInYears($reply->created_at);
                        if ($diffInSeconds < 60) {
                            $timeDifference = $diffInSeconds . 's';
                        } elseif ($diffInMinutes < 60) {
                            $timeDifference = $diffInMinutes . 'm';
                        } elseif ($diffInHours < 24) {
                            $timeDifference = $diffInHours . 'h';
                        } elseif ($diffInDays < 30) {
                            $timeDifference = $diffInDays . 'D';
                        } elseif ($diffInMonths < 12) {
                            $timeDifference = $diffInMonths . 'M';
                        } else {
                            $timeDifference = $diffInYears . 'Y';
                        }

                        $data .= ' <div class="my-4 container">
                       <form action="' . route('student.post.edit.post') . '" id="editCommunityPost' . $reply->id . '" method="POST" enctype="multipart/form-data" data-target="exampleTargetValue' . $reply->id . '">
                           ' . csrf_field() . '
                              <div class="modal fade" id="createPostModalEdit' . $reply->id . '" tabindex="-1" aria-labelledby="exampleModalLabelEdit" aria-hidden="true">
                                  <div class="modal-dialog">
                                      <div class="modal-content">
                                          <div class="modal-header">
                                              <h5 class="modal-title" id="exampleModalLabelEdit">Edit Post</h5>
                                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                  <span aria-hidden="true">&times;</span>
                                              </button>
                                          </div>
                                          <div class="modal-body">
                                              <textarea class="form-control" rows="3" name="message" placeholder="Whats on your mind?" id="modalTextarea' . $reply->id . '" style="word-break: break-word; white-space: pre-wrap; overflow-wrap: break-word; resize: vertical; width: 100%; box-sizing: border-box;">' . $reply->message . '</textarea>
                                                <input type="hidden" id="commentId' . $reply->id . '" name="comment_id" value="' . $reply->id . '">
                                              <div class="image-preview-container mt-3" id="modalImagePreviewContainer' . $reply->id . '">
                                              
                                              <div class="image-preview">';
                        foreach ($reply->postImage as $key => $postImage) {
                            $data .= '<span id="removeImageEdit' . $postImage->id . '"><img src="' . asset("img/" . $postImage->image) . '" alt="Selected Image">
                                                                              <input type="hidden" name="postimage" value="' . $postImage->image . '">
                                                                              <a id="removeEditImage' . $postImage->id . '" href="#" class="remove-image" data-index="0">×</a></div><div class="image-preview"></span>';
                        }

                        $data .= '</div>
                                                                          </div>
                                                                          <label for="editModalImageUpload' . $reply->id . '" class="btn btn-outline-primary mt-3">
                                                                              <i class="fas fa-camera"></i> Add Photos
                                                                          </label>
                                                                          <input type="file" id="editModalImageUpload' . $reply->id . '" name="image[]" class="d-none" accept="image/*" multiple>
                                                                          <div style="text-align: right !important;">
                                                                              <img id="loading-on-reply' . $reply->id . '" src="' . asset('img/VAyR.gif') . '" style="height: 40px; width: 40px; display: none;" alt="">
                                                                          </div>
                                                                       </div>
                                                                         <div class="modal-">
                                                                           <div class="container">
                                                                               <div class="row mb-3">
                                                                                   <div class="col-6"> <button type="button" class="btn btn-danger btn-block" data-dismiss="modal">Cancel</button> <br> </div>
                                                                                   <div class="col-6"> <input type="submit" class="btn btn-primary btn-block"></input> <br> </div>
                                                                               </div>
                                                                           </div>
                                                                       </div>
                                                                  </div>
                                                              </div>
                                                          </div>
                                                  </form>
                                              </div>';

                        $data .=  '<div class="modal fade" id="exampleModalLong' . $reply->id . '" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                       <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                           <div class="modal-content">';
                        $likeListsReplays = LikeCount::with('user')->where('comment_id', $reply->id)->get();
                        $data .= '<div class="" style="max-height: calc(70vh - 200px); overflow-y: auto;">

                                       <div class="reaction-list">
                                       <div class="reaction-header d-flex align-items-center justify-content-between">
                                               <div>
                                                   <span>👍 ' . $likeListsReplays->count() . '</span>
                                                   <span>❤️ 0</span>
                                                   <span>😮 0</span>
                                                   <span>😂 0</span>
                                               </div>
                                               <button class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                                           </div>';
                        foreach ($likeListsReplays as $key => $likeListsReplay) {
                            $checkFollowerReply = UserFollow::where('user_id', $likeListsReplay->user->id)->where('follower_id', Auth::id())->first();
                            if (isset($checkFollowerReply)) {
                                $data .= '<div class="reaction-item fw-bold text-dark">
                                                   <img src="' . ($likeListsReplay->user->image ? asset($likeListsReplay->user->image) :  defaultUserImage()) . '" alt="User">
                                                    <span >  <a href="' . route('student.about', $likeListsReplay->user->id) . '" class="text-dark">' . $likeListsReplay->user->name . '</a> </span>
                                                     <button class="btn bg-primary btn-sm text-white d-none" id="userFollow' . $likeListsReplay->user->id . '' . $reply->id . '" data-user-id="' . $likeListsReplay->user->id . '">Follow</button>
                                                     <button class="btn bg-warning  btn-sm text-white" id="userUnfollow' . $likeListsReplay->user->id . '' . $reply->id . '" data-user-id="' . $likeListsReplay->user->id . '">Unfollow</button>
                                                        </div>';
                            } else {

                                $data .= '<div class="reaction-item fw-bold text-dark">
                                              <img src="' . ($likeListsReplay->user->image ? asset($likeListsReplay->user->image) :  defaultUserImage()) . '" alt="User">
                                               <span >  <a href="' . route('student.about', $likeListsReplay->user->id) . '" class="text-dark">' . $likeListsReplay->user->name . '</a> </span>
                                                <button class="btn bg-primary btn-sm text-white" id="userFollow' . $likeListsReplay->user->id . '' . $reply->id . '" data-user-id="' . $likeListsReplay->user->id . '">Follow</button>
                                                <button class="btn bg-warning  btn-sm text-white d-none" id="userUnfollow' . $likeListsReplay->user->id . '' . $reply->id . '" data-user-id="' . $likeListsReplay->user->id . '">Unfollow</button>
                                                   </div>';
                            }
                        }

                        $data .= '</div>
                           </div>
                           </div>
                       </div>
                       </div>';

                        $posLikeCheckReply = LikeCount::where('user_id', Auth::id())->where('comment_id', $reply->id)->first();

                        $data .= '<li class="" style="--nested: true;">
                                           <div class="comment">
                                               <div class="user">
                                               <a href="' . route('student.about', $reply->user->id) . '" style="text-decoration: none !important;">
                                                   <img class="img-fluid img img-rounded" src="' . ($reply->user->image ? asset($reply->user->image) :  defaultUserImage()) . '" alt="" style="border-radius: 50%;">
                                              </a>
                                                   </div>
                                               <div class="comment-margin">
                                                   <div class="comment__body">
                                                       <span>
                                                         <a href="' . route('student.about', $reply->user->id) . '" style="text-decoration: none !important;">
                                                       <strong class="text-dark">' . $reply->user->name . ' </strong>
                                                         </a>
                                                       </span><br>
                                                    
                                                     <div class="post-content">
                                                           <p class="" style="text-align: justify !important; font-size: 15px; width: 95%; margin: auto; color: black;" id="readMorexcfsdfdButton' . $reply->id . '"> ' . nl2br($reply->message) .  ' </p>';
                        $totalImages = count($reply->postImage); // Count total images
                        $imagesToShow = 3; // Number of images to show before the "+X"

                        if ($totalImages == 1) {
                            $data .=  ' <p class=" d-none break-word" style="text-align: justify !important; font-size: 15px; width: 95%; margin: auto; color: black;" id="readLessButton' . $comment->id . '">' . $comment->message . '<span class="fw-bold"> Show less </span> </p> <div class="image-grid">';
                        } else {
                            $data .=  ' <p class=" d-none break-word" style="text-align: justify !important; font-size: 15px; width: 95%; margin: auto; color: black;" id="readLessButton' . $comment->id . '"> ' . $comment->message . '<span class="fw-bold"> Show less </span> </p> <div class="image-grid imagePosition">';
                        }


                        foreach ($reply->postImage as $index => $commentImage) {

                            if ($index < $imagesToShow) {
                                $data .= '<a href="' . asset("img/" . $commentImage->image) . '" data-fancybox="gallery' . $reply->id . '">
                                                                                       <img class="img-fluid" src="' . asset("img/" . $commentImage->image) . '" alt="Image ' . $index + 1 . '">
                                                                                   </a>';
                            } elseif ($index == $imagesToShow) {
                                $remainingImages = $totalImages - $imagesToShow; // Calculate the remaining images
                                $data .= '<a href="' . asset("img/" . $commentImage->image) . '" data-fancybox="gallery' . $reply->id . '">
                                                                                       <div class="more-images">
                                                                                           <img class="img-fluid" src="' . asset("img/" . $commentImage->image) . '" alt="Image ' . $index + 1 . '">
                                                                                           <span class="more-text">+' . $remainingImages . '</span> 
                                                                                       </div>
                                                                                   </a>';
                            }
                        }
                        $data .= '</div>
                                                       </div>
                                                   </div>
                                                   <div class="comment__actions">
                                                       <p>' . $timeDifference . '</p>';

                        if (isset($posLikeCheckReply)) {

                            $data .= '<p class="d-none" id="postLike' . $reply->id . '" data-user-id="' . $reply->user->id . '" data-comment-id="' . $reply->id . '" data-main-comment-id="' . $comment->id . '"><i class="far fa-thumbs-up"></i> ' . $reply->like->count() . '</p>
                                                               
                               <p class="text-primary" id="posDislike' . $reply->id . '" data-user-id="' . $reply->user->id . '" data-comment-id="' . $reply->id . '"><i class="far fa-thumbs-up"></i> ' . $reply->like->count() . '</p>';
                        } else {
                            $data .= '<p class="" id="postLike' . $reply->id . '" data-user-id="' . $reply->user->id . '" data-comment-id="' . $reply->id . '" data-main-comment-id="' . $comment->id . '"><i class="far fa-thumbs-up"></i> ' . $reply->like->count() . '</p>
                                                               
                                   <p class="text-primary d-none" id="posDislike' . $reply->id . '" data-user-id="' . $reply->user->id . '" data-comment-id="' . $reply->id . '"><i class="far fa-thumbs-up"></i> ' . $reply->like->count() . '</p>';
                        }

                        $data .= '<p data-toggle="modal" data-target="#exampleModalLong' . $reply->id . '">
                                                     <i class="far fa-eye"></i></p>  
                                                     
                                                     <p class="text-muted" id="showCommentsForm' . $reply->id . '">
                                                           Reply</p>';
                        if ($reply->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {
                            $data .= ' <p class="text-muted" id="editPost' . $reply->id . '">
                                                           Edit</p>
                                                       <p onclick="deleteComment(' . $reply->id . ',' . $comment->id . ')">
                                                           Delete</p>';
                        }
                        $data .= ' </div>
                                               </div>
                                           </div>
                                           <div id="replay-comment-from" style="position: fixed; bottom: 0 !important; width: 30%; margin: auto !important;">
                                           </div>
                                           <div id="commentsFrom' . $reply->id . '" style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2">
                                               <form class="complainReplyImage' . $reply->id . '" id="complaint-on-reply' . $reply->id . '" action="' . route('student.post.reply.store') . '" method="post" data-target="exampleTargetValue' . $comment->id . '" enctype="multipart/form-data">
                                                   ' . csrf_field() . '
                                                   <div id="textareaMessage' . $reply->id . '" class="form-control editable-div" contenteditable="true">
                                                       <b class="text-primary">' . $reply->user->name . '</b>&nbsp; 
                                                   </div>
                                                   <input type="hidden" id="hiddenInput' . $reply->id . '" name="message">
                                                   <div class="my-2">
                                                       <div style="text-align: right !important;">
                                                           <img id="loadingOnReply' . $reply->id . '" src="' . asset('img/VAyR.gif') . '" alt="" style="height: 40px; width: 40px; display: none;">
                                                       </div>
                                                       <label for="replycommentImage' . $reply->id . '">
                                                           <div id="imageContainerComplainReply' . $reply->id . '" style="width: 100px; height: auto;">
                                                           </div>
                                                           <i class="mdi mdi-image mdi-24px text-success"></i>
                                                           <input type="file" id="replycommentImage' . $reply->id . '" name="image" class="hidden sr-only imageInputVideoReply' . $reply->id . '" hidden="">
                                                       </label>
                                                       <input type="hidden" id="commentId" name="commentId" value="' . $reply->id . '">
                                                       <input type="hidden" name="commentable_id" value="' . $reply->id . '">
                                                       <input type="hidden" name="mainCommentUser" value="' . $comment->id . '">
                                                       <input type="hidden" name="is_replay" value="1">
                                                       <input type="hidden" name="videoid" value="530">
                                                       <input type="hidden" name="userComment" value="' . $reply->user->id . '">
                                                       <button type="submit" class="btn btn-primary btn-sm float-end">Post</button>
                                                   </div>
                                               </form>
                                           </div>

                                           <div id="commentsEditFromComment' . $reply->id . '" style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2">
                                               <form class="complainEditImage' . $reply->id . '" id="complaintOnEdit' . $reply->id . '" action="' . route('student.post.reply.update') . '" method="post" data-target="exampleTargetValue' . $comment->id . '" enctype="multipart/form-data">
                                                   ' . csrf_field() . '
                                                   <div id="textareaEditCommentMessage' . $reply->id . '" class="form-control textareamessage" contenteditable="true">
                                                       ' . $reply->message . '
                                                   </div>
                                                   <input type="hidden" id="hiddenInputEditMessage' . $reply->id . '" name="message">
                                                   <div class="my-2">
                                                       <div style="text-align: right !important;">
                                                           <img id="loading-on-comment-reply' . $reply->id . '" src="' . asset('img/VAyR.gif') . '" alt="" style="height: 40px; width: 40px; display: none;">
                                                       </div>
                                                       <label for="editImageReply' . $reply->id . '">
                                                           <div id="imageContainerComplainReplyUpdate' . $reply->id . '" style="width: 100px; height: auto;">
                                                           </div>
                                                           <i class="mdi mdi-image mdi-24px text-success"></i>
                                                           <input type="file" id="editImageReply' . $reply->id . '" name="image" class="hidden sr-only imageInputVideoReplyEdit' . $reply->id . '" hidden="">
                                                       </label>
                                                       <input type="hidden" id="commentId" name="commentId" value="' . $reply->id . '">
                                                       <input type="hidden" id="" name="videoId" value="530">
                                                       <button type="submit" class="btn btn-primary btn-sm float-end">Post</button>
                                                   </div>
                                               </form>
                                           </div>';


                        if ($reply->replayComments != null && $reply->replayComments->isNotEmpty()) {

                            $data .= '<ul class="list" depth="1" style="--depth: 1">';
                            foreach ($reply->replayComments as $replyData) {
                                $now = Carbon::now();
                                $diffInSecondsreply = $now->diffInSeconds($replyData->created_at);
                                $diffInMinutesreply = $now->diffInMinutes($replyData->created_at);
                                $diffInHoursreply = $now->diffInHours($replyData->created_at);
                                $diffInDaysreply = $now->diffInDays($replyData->created_at);
                                $diffInMonthsreply = $now->diffInMonths($replyData->created_at);
                                $diffInYearsreply = $now->diffInYears($replyData->created_at);
                                if ($diffInSecondsreply < 60) {
                                    $timeDifferencereply = $diffInSecondsreply . 's';
                                } elseif ($diffInMinutesreply < 60) {
                                    $timeDifferencereply = $diffInMinutesreply . 'm';
                                } elseif ($diffInHoursreply < 24) {
                                    $timeDifferencereply = $diffInHoursreply . 'h';
                                } elseif ($diffInDaysreply < 30) {
                                    $timeDifferencereply = $diffInDaysreply . 'D';
                                } elseif ($diffInMonthsreply < 12) {
                                    $timeDifferencereply = $diffInMonthsreply . 'M';
                                } else {
                                    $timeDifferencereply = $diffInYearsreply . 'Y';
                                }

                                $reply_message_data = $replyData->message;
                                $after_nbsp_data = strstr($reply_message_data, '&nbsp;'); // Get the part after &nbsp;
                                $after_nbsp_data = strip_tags($after_nbsp_data); // Remove any HTML tags
                                $only_text_data = trim(str_replace('&nbsp;', '', $after_nbsp_data)); // Remove &nbsp; and trim spaces
                                $count_data = strlen($only_text_data); // Get the length of the remaining string

                                $data .=  '<div class="modal fade" id="exampleModalLong' . $replyData->id . '" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                                               <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                                                   <div class="modal-content">';
                                $likeListsreplyDatas = LikeCount::with('user')->where('comment_id', $replyData->id)->get();
                                $data .= '<div class="" style="max-height: calc(70vh - 200px); overflow-y: auto;">
                                                               <div class="reaction-list">
                                                               <div class="reaction-header d-flex align-items-center justify-content-between">
                                                                       <div>
                                                                           <span>👍 ' . $likeListsreplyDatas->count() . '</span>
                                                                           <span>❤️ 0</span>
                                                                           <span>😮 0</span>
                                                                           <span>😂 0</span>
                                                                       </div>
                                                                       <button class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                                                                   </div>';
                                foreach ($likeListsreplyDatas as $key => $likeListsreplyData) {
                                    $checkFollowerreplyData = UserFollow::where('user_id', $likeListsreplyData->user->id)->where('follower_id', Auth::id())->first();

                                    if (isset($checkFollowerreplyData)) {
                                        $data .= '<div class="reaction-item fw-bold text-dark">
                                                                           <img src="' . ($likeListsreplyData->user->image ? asset($likeListsreplyData->user->image) :  defaultUserImage()) . '" alt="User">
                                                                            <span >  <a href="' . route('student.about', $likeListsreplyData->user->id) . '" class="text-dark">' . $likeListsreplyData->user->name . '</a> </span>
                                                                             <button class="btn bg-primary btn-sm text-white d-none" id="userFollow' . $likeListsreplyData->user->id . '' . $replyData->id . '" data-user-id="' . $likeListsreplyData->user->id . '">Follow</button>
                                                                             <button class="btn bg-warning  btn-sm text-white" id="userUnfollow' . $likeListsreplyData->user->id . '' . $replyData->id . '" data-user-id="' . $likeListsreplyData->user->id . '">Unfollow</button>
                                                                                </div>';
                                    } else {

                                        $data .= '<div class="reaction-item fw-bold text-dark">
                                                                      <img src="' . ($likeListsreplyData->user->image ? asset($likeListsreplyData->user->image) :  defaultUserImage()) . '" alt="User">
                                                                       <span >  <a href="' . route('student.about', $likeListsreplyData->user->id) . '" class="text-dark">' . $likeListsreplyData->user->name . '</a> </span>
                                                                        <button class="btn bg-primary btn-sm text-white" id="userFollow' . $likeListsreplyData->user->id . '' . $replyData->id . '" data-user-id="' . $likeListsreplyData->user->id . '">Follow</button>
                                                                        <button class="btn bg-warning  btn-sm text-white d-none" id="userUnfollow' . $likeListsreplyData->user->id . '' . $replyData->id . '" data-user-id="' . $likeListsreplyData->user->id . '">Unfollow</button>
                                                                           </div>';
                                    }
                                }

                                $data .= '</div>
                                                          
                                                   </div>
                                                   </div>
                                               </div>
                                               </div>';


                                $posLikeCheckreplayComments = LikeCount::where('user_id', Auth::id())->where('comment_id', $replyData->id)->first();
                                $data .= '<li style="--nested: true;">
                                                   <div class="comment">
                                                       <div class="user">
                                                            <a href="' . route('student.about', $replyData->user->id) . '" style="text-decoration: none !important;">
                                                           <img class="img-fluid img img-rounded" src="' . ($replyData->user->image ? asset($replyData->user->image) :  defaultUserImage()) . '" alt="" style="border-radius: 50%;">
                                                            </a>
                                                           </div>
                                                       <div class="">
                                                           <div class="comment__body">
                                                               <span>
                                                               <a href="' . route('student.about', $replyData->user->id) . '" style="text-decoration: none !important;">
                                                               <strong class="text-dark">' . $replyData->user->name . '</strong>
                                                               </a>
                                                               </span><br>
                                                               <span class="text-dark">
                                                               ' . $replyData->message . '
                                                               </span>
                                                           </div>';
                                if ($replyData->image) {
                                    $data .= ' <img id="commentUserImage' . $replyData->id . '" class="img-fluid img"
                                                                                       src="' . asset('img/' . $replyData->image) . '"
                                                                                       alt=""
                                                                                       style="width: 40%; margin: auto !important; border-radius: 5% !important;"> ';
                                }
                                $data .= ' <div class="comment__actions">
                                                               <p>' . $timeDifferencereply . '</p>';
                                if (isset($posLikeCheckreplayComments)) {

                                    $data .= '<p class="d-none" id="postLike' . $replyData->id . '" data-user-id="' . $replyData->user->id . '" data-comment-id="' . $replyData->id . '" data-main-comment-id="' . $comment->id . '"><i class="far fa-thumbs-up"></i> ' . $replyData->like->count() . '</p>
                                                                    
                                                                    <p class="text-primary" id="posDislike' . $replyData->id . '" data-user-id="' . $replyData->user->id . '" data-comment-id="' . $replyData->id . '"><i class="far fa-thumbs-up"></i> ' . $replyData->like->count() . '</p>';
                                } else {
                                    $data .= '<p class="" id="postLike' . $replyData->id . '" data-user-id="' . $replyData->user->id . '" data-comment-id="' . $replyData->id . '" data-main-comment-id="' . $comment->id . '"><i class="far fa-thumbs-up"></i> ' . $replyData->like->count() . '</p>
                                                                    
                                                                        <p class="text-primary d-none" id="posDislike' . $replyData->id . '" data-user-id="' . $replyData->user->id . '" data-comment-id="' . $replyData->id . '"><i class="far fa-thumbs-up"></i> ' . $replyData->like->count() . '</p>';
                                }

                                $data .= '<p data-toggle="modal" data-target="#exampleModalLong' . $replyData->id . '">
                                                                    <i class="far fa-eye"></i></p>
                                                               <p class="text-muted" id="showCommentFormReply' . $replyData->id . '"> Reply</p>';

                                if ($replyData->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {
                                    $data .= ' <p class="text-muted" id="showCommentFormEdit' . $replyData->id . '"> Edit</p>
                                                               <p onclick="deleteComment(' . $replyData->id . ',' . $comment->id . ')">Delete</p>';
                                }

                                $data .= ' <p>' . $count_data . 'CH</p>
                                                           </div>
                                                       </div>
                                                   </div>
                                                   <div id="commentsFromReply' . $replyData->id . '" style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2">
                                                       <form class="complainEditImage' . $replyData->id . '" id="complaint-on-reply' . $replyData->id . '" action="' . route('student.post.reply.store') . '" method="post" enctype="multipart/form-data" data-target="exampleTargetValue' . $comment->id . '">
                                                          ' . csrf_field() . '             
                                                           <div id="textareaMessageReply' . $replyData->id . '" class="form-control editable-div" contenteditable="true">
                                                               <b class="text-primary">' . $replyData->user->name . '</b>&nbsp;
                                                           </div>
                                                           <input type="hidden" id="hiddenInputReply' . $replyData->id . '" name="message">
                                                           <div class="my-2">
                                                               <div style="text-align: right !important;">
                                                                   <img id="loadingOnReply' . $replyData->id . '" src="' . asset('img/VAyR.gif') . '" alt="" style="height: 40px; width: 40px; display: none;">
                                                               </div>
                                                               <label for="imageReplyChield' . $replyData->id . '">
                                                                   <div id="imageContainerComplainReplyOne' . $replyData->id . '" style="width: 100px; height: auto;">
                                                                   </div>
                                                                   <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                   <input type="file" id="imageReplyChield' . $replyData->id . '" name="image" class="hidden sr-only imageInputVideoReply' . $replyData->id . '" hidden="">
                                                               </label>
                                                               <input type="hidden" id="commentId" name="commentId" value="' . $replyData->id . '">
                                                               <input type="hidden" name="mainCommentUser" value="' . $comment->id . '">
                                                               <input type="hidden" name="commentable_id" value="' . $replyData->id . '">
                                                                <input type="hidden" name="userComment" value="' . $replyData->user->id . '">
                                                               <input type="hidden" name="is_replay" value="1">
                                                               <button type="submit" class="btn btn-primary btn-sm float-end">Post</button>
                                                           </div>

                                                       </form>
                                                   </div>

                                                   <div id="commentsEditFrom' . $replyData->id . '" style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2">
                                                       <form class="complainEditImage' . $replyData->id . '" id="complaintOnEdit' . $replyData->id . '" action="' . route('student.post.reply.update') . '" method="post" data-target="exampleTargetValue' . $comment->id . '" enctype="multipart/form-data">
                                                           ' . csrf_field() . '
                                                           <div id="textareaEditMessageReply' . $replyData->id . '" class="form-control textareamessage" contenteditable="true">
                                                               ' . $replyData->message . '
                                                           </div>
                                                           <input type="hidden" id="hiddenInputEditMessage' . $replyData->id . '" name="message">
                                                           <div class="my-2">
                                                               <div style="text-align: right !important;">
                                                                   <img id="loading-on-comment-reply' . $replyData->id . '" src="' . asset('img/VAyR.gif') . '" alt="" style="height: 40px; width: 40px; display: none;">
                                                               </div>
                                                               <label for="editImageReply' . $replyData->id . '">
                                                                   <div id="imageContainerComplainReplyUpdate' . $replyData->id . '" style="width: 100px; height: auto;">
                                                                   </div>
                                                                   <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                   <input type="file" id="editImageReply' . $replyData->id . '" name="image" class="hidden sr-only imageInputVideoReplyEdit' . $replyData->id . '" hidden="">
                                                               </label>
                                                               <input type="hidden" id="commentId" name="commentId" value="' . $replyData->id . '">
                                                               <input type="hidden" name="videoId" value="530">
                                                               <button type="submit" class="btn btn-primary btn-sm float-end">Post</button>
                                                           </div>

                                                       </form>
                                                   </div>';
                                if ($replyData->replayComments != null && $replyData->replayComments->isNotEmpty())
                                    $data .= '<ul class="list" depth="2" style="--depth: 2">';
                                foreach ($replyData->replayComments as $replyDataComment) {

                                    $now = Carbon::now();
                                    $diffInSecondsreplyData = $now->diffInSeconds($replyDataComment->created_at);
                                    $diffInMinutesreplyData = $now->diffInMinutes($replyDataComment->created_at);
                                    $diffInHoursreplyData = $now->diffInHours($replyDataComment->created_at);
                                    $diffInDaysreplyData = $now->diffInDays($replyDataComment->created_at);
                                    $diffInMonthsreplyData = $now->diffInMonths($replyDataComment->created_at);
                                    $diffInYearsreplyData = $now->diffInYears($replyDataComment->created_at);

                                    if ($diffInSecondsreplyData < 60) {
                                        $timeDifferencereplyData = $diffInSecondsreplyData . 's';
                                    } elseif ($diffInMinutesreply < 60) {
                                        $timeDifferencereplyData = $diffInMinutesreplyData . 'm';
                                    } elseif ($diffInHoursreplyData < 24) {
                                        $timeDifferencereplyData = $diffInHoursreplyData . 'h';
                                    } elseif ($diffInDaysreplyData < 30) {
                                        $timeDifferencereplyData = $diffInDaysreplyData . 'D';
                                    } elseif ($diffInMonthsreplyData < 12) {
                                        $timeDifferencereply = $diffInMonthsreplyData . 'M';
                                    } else {
                                        $timeDifferencereplyData = $diffInYearsreplyData . 'Y';
                                    }

                                    $reply_message_data = $replyDataComment->message;
                                    $after_nbsp_data = strstr($reply_message_data, '&nbsp;'); // Get the part after &nbsp;
                                    $after_nbsp_data = strip_tags($after_nbsp_data); // Remove any HTML tags
                                    $only_text_data = trim(str_replace('&nbsp;', '', $after_nbsp_data)); // Remove &nbsp; and trim spaces
                                    $count_data = strlen($only_text_data); // Get the length of the remaining string

                                    $data .=  '<div class="modal fade" id="exampleModalLong' . $replyDataComment->id . '" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                                                           <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                                                               <div class="modal-content">';
                                    $likeListsReplyDataComments = LikeCount::with('user')->where('comment_id', $replyDataComment->id)->get();
                                    $data .= '<div class="" style="max-height: calc(70vh - 200px); overflow-y: auto;">
                                                                           <div class="reaction-list">
                                                                           <div class="reaction-header d-flex align-items-center justify-content-between">
                                                                                   <div>
                                                                                       <span>👍 ' . $likeListsReplyDataComments->count() . '</span>
                                                                                       <span>❤️ 0</span>
                                                                                       <span>😮 0</span>
                                                                                       <span>😂 0</span>
                                                                                   </div>
                                                                                   <button class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                                                                               </div>';
                                    foreach ($likeListsReplyDataComments as $key => $likeListsReplyDataComment) {

                                        $checkFollowerreplyDataComments = UserFollow::where('user_id', $likeListsReplyDataComment->user->id)->where('follower_id', Auth::id())->first();

                                        if (isset($checkFollowerreplyDataComments)) {
                                            $data .= '<div class="reaction-item fw-bold text-dark">
                                                                                       <img src="' . ($likeListsReplyDataComment->user->image ? asset($likeListsReplyDataComment->user->image) :  defaultUserImage()) . '" alt="User">
                                                                                        <span >  <a href="' . route('student.about', $likeListsReplyDataComment->user->id) . '" class="text-dark">' . $likeListsReplyDataComment->user->name . '</a> </span>
                                                                                         <button class="btn bg-primary btn-sm text-white d-none" id="userFollow' . $likeListsReplyDataComment->user->id . '' . $replyDataComment->id . '" data-user-id="' . $likeListsReplyDataComment->user->id . '">Follow</button>
                                                                                         <button class="btn bg-warning  btn-sm text-white" id="userUnfollow' . $likeListsReplyDataComment->user->id . '' . $replyDataComment->id . '" data-user-id="' . $likeListsReplyDataComment->user->id . '">Unfollow</button>
                                                                                            </div>';
                                        } else {

                                            $data .= '<div class="reaction-item fw-bold text-dark">
                                                                                  <img src="' . ($likeListsReplyDataComment->user->image ? asset($likeListsReplyDataComment->user->image) :  defaultUserImage()) . '" alt="User">
                                                                                   <span >  <a href="' . route('student.about', $likeListsReplyDataComment->user->id) . '" class="text-dark">' . $likeListsReplyDataComment->user->name . '</a> </span>
                                                                                    <button class="btn bg-primary btn-sm text-white" id="userFollow' . $likeListsReplyDataComment->user->id . '' . $replyDataComment->id . '" data-user-id="' . $likeListsReplyDataComment->user->id . '">Follow</button>
                                                                                    <button class="btn bg-warning  btn-sm text-white d-none" id="userUnfollow' . $likeListsReplyDataComment->user->id . '' . $replyDataComment->id . '" data-user-id="' . $likeListsReplyDataComment->user->id . '">Unfollow</button>
                                                                                       </div>';
                                        }
                                    }

                                    $data .= '</div>
                                                                      
                                                               </div>
                                                               </div>
                                                           </div>
                                                           </div>';
                                    $posLikeCheckreplyDataComment = LikeCount::where('user_id', Auth::id())->where('comment_id', $replyDataComment->id)->first();
                                    $data .= '<li style="">
                                                           <div class="comment">
                                                               <div class="user">
                                                                   <a href="' . route('student.about', $replyDataComment->user->id) . '" style="text-decoration: none !important;">
                                                                   <img class="img-fluid img img-rounded" src="' . ($replyDataComment->user->image ? asset($replyDataComment->user->image) :  defaultUserImage()) . '" alt="" style="border-radius: 50%;">
                                                                    </a>
                                                                   </div>
                                                               <div class="">
                                                                   <!-- body -->
                                                                    <div class="comment__body" style="text-align: justify !important;">
                                                                       <span>
                                                                       <a href="' . route('student.about', $replyDataComment->user->id) . '" style="text-decoration: none !important;">
                                                                       <strong class="text-dark">' . $replyDataComment->user->name . '
                                                                           </strong>
                                                                           </a>
                                                                           </span><br>
                                                                       <span class="text-dark">
                                                                           ' . $replyDataComment->message . '</span>
                                                                   </div>';

                                    if ($replyDataComment->image) {
                                        $data .= '<div class="mt-1">
                                                                                   <img id="commentImage' . $replyDataComment->id . '" class="img-fluid img" src="' . asset('img/' . $replyDataComment->image) . '"
                                                                                       alt=""
                                                                                       style="width: 40%; margin: auto !important; border-radius: 5% !important;">
                                                                               </div>';
                                    }
                                    if (isset($timeDifferencereplyData)) {
                                        $data .= '<div class="comment__actions">


                                                                       <p>' . $timeDifferencereplyData . '</p>';
                                    }

                                    if (isset($posLikeCheckreplyDataComment)) {

                                        $data .= ' <p class="d-none" id="postLike' . $replyDataComment->id . '" data-user-id="' . $replyDataComment->user->id . '" data-comment-id="' . $replyDataComment->id . '" data-main-comment-id="' . $comment->id . '"><i class="far fa-thumbs-up"></i> ' . $replyDataComment->like->count() . '</p>
                                                                            
                                                                            <p class="text-primary" id="posDislike' . $replyDataComment->id . '" data-user-id="' . $replyDataComment->user->id . '" data-comment-id="' . $replyDataComment->id . '"><i class="far fa-thumbs-up"></i> ' . $replyDataComment->like->count() . '</p>';
                                    } else {
                                        $data .= ' <p class="" id="postLike' . $replyDataComment->id . '" data-user-id="' . $replyDataComment->user->id . '" data-comment-id="' . $replyDataComment->id . '" data-main-comment-id="' . $comment->id . '"><i class="far fa-thumbs-up"></i> ' . $replyDataComment->like->count() . '</p>
                                                                            
                                                                                <p class="text-primary d-none" id="posDislike' . $replyDataComment->id . '" data-user-id="' . $replyDataComment->user->id . '" data-comment-id="' . $replyDataComment->id . '"><i class="far fa-thumbs-up"></i> ' . $replyDataComment->like->count() . '</p>';
                                    }

                                    $data .= ' <p data-toggle="modal" data-target="#exampleModalLong' . $replyDataComment->id . '">
                                                                    <i class="far fa-eye"></i></p>  
                                                                       <p class="text-muted" id="showCommentFormReplyData' . $replyDataComment->id . '">Reply</p>';
                                    if ($comment->user_id == auth()->user()->id || auth()->user()->type == 'super_admin') {
                                        $data .= ' <p class="text-muted" id="showCommentFormEditData' . $replyDataComment->id . '">Edit</p>
                                                                       <p class="text-muted" onclick="deleteComment(' . $replyDataComment->id . ',' . $comment->id . ')">Delete</p>';
                                    }
                                    $data .= '</div>
                                                               </div>
                                                           </div>

                                                            <div id="commentsReplyData' . $replyDataComment->id . '" style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2">
                                                               <form class="complainEditImage' . $replyDataComment->id . '" id="complaint-on-reply' . $replyDataComment->id . '" action="' . route('student.post.reply.store') . '" method="post" enctype="multipart/form-data" data-target="exampleTargetValue' . $comment->id . '">
                                                               ' . csrf_field() . '             
                                                                   <div id="textareaMessageReply' . $replyDataComment->id . '" class="form-control editable-div" contenteditable="true">
                                                                       <b class="text-primary">' . $replyDataComment->user->name . '</b>&nbsp;
                                                                   </div>
                                                                   <input type="hidden" id="hiddenInputReply' . $replyDataComment->id . '" name="message">
                                                                   <div class="my-2">
                                                                       <div style="text-align: right !important;">
                                                                           <img id="loadingOnReply' . $replyDataComment->id . '" src="' . asset('img/VAyR.gif') . '" alt="" style="height: 40px; width: 40px; display: none;">
                                                                       </div>
                                                                       <label for="imageReplyChield' . $replyDataComment->id . '">
                                                                           <div id="imageContainerComplainReplyOne' . $replyDataComment->id . '" style="width: 100px; height: auto;">
                                                                           </div>
                                                                           <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                           <input type="file" id="imageReplyChield' . $replyDataComment->id . '" name="image" class="hidden sr-only imageInputVideoReply' . $replyDataComment->id . '" hidden="">
                                                                       </label>
                                                                       <input type="hidden" id="commentId" name="commentId" value="' . $replyData->id . '"> 
                                                                       <input type="hidden" name="commentable_id" value="' . $replyData->id . '">
                                                                       <input type="hidden" name="mainCommentUser" value="' . $comment->id . '">
                                                                       <input type="hidden" name="userComment" value="' . $replyDataComment->user->id . '">
                                                                       <input type="hidden" name="is_replay" value="1">
                                                                       <button type="submit" class="btn btn-primary btn-sm float-end">Post</button>
                                                                   </div>
                                                               </form>
                                                   </div>

                                                          
                                                           <div id="videocommentEditTwo' . $replyDataComment->id . '" style="display: none; width: 90%; margin: auto;" class="p-2 bg-white mb-2">
                                                               <form class="complainReplyImage' . $replyDataComment->id . '" id="complaintOnEdit' . $replyDataComment->id . '" action="' . route('student.post.reply.update') . '" method="post"  data-target="exampleTargetValue' . $comment->id . '" enctype="multipart/form-data">
                                                                  ' . csrf_field() . '                                                                    
                                                                  <div id="textareaEditMessageData' . $replyDataComment->id . '" class="form-control textareamessage" contenteditable="true">
                                                                      ' . $replyDataComment->message . '
                                                                   </div>
                                                                   <input type="hidden" id="hiddenInputEditData' . $replyDataComment->id . '" name="message">
                                                                   <div class="my-2">
                                                                       <div style="text-align: right !important;">
                                                                           <img id="loading-on-comment-reply' . $replyDataComment->id . '" src="' . asset('img/VAyR.gif') . '" alt="" style="height: 40px; width: 40px; display: none;">
                                                                       </div>
                                                                       <label for="editImageReplyData' . $replyDataComment->id . '">
                                                                           <div id="ContainerComplainReplyUpdate' . $replyDataComment->id . '" style="width: 100px; height: auto;">
                                                                           </div>
                                                                           <i class="mdi mdi-image mdi-24px text-success"></i>
                                                                           <input type="file" id="editImageReplyData' . $replyDataComment->id . '" name="image" class="hidden sr-only imageInputVideoReplyEdit' . $replyDataComment->id . '" hidden="">
                                                                       </label>
                                                                       <input type="hidden" id="commentId" name="commentId" value="' . $replyDataComment->id . '">
                                                                       <input type="hidden" name="videoId" value="530">
                                                                       <button type="submit" class="btn btn-primary btn-sm float-end">Post</button>
                                                                   </div>
                                                               </form>
                                                           </div>
                                                       </li>';
                                }
                            }
                            $data .= '</ul>';
                        }

                        $data .= '</li>';

                        $data .= '</ul>';

                        $data .= '</li>';
                    }
                }
            }
            $data .= '</ul>
                               </div>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
           ';
        }

        return $data;
    }

    function calculateTotalComments($comment)
    {
        $total = $comment->count();
        if ($comment->replayComments != null && $comment->replayComments->isNotEmpty()) {
            foreach ($comment->replayComments as $reply) {
                $total += $this->calculateTotalComments($reply);
            }
        }

        return $total;
    }
}
