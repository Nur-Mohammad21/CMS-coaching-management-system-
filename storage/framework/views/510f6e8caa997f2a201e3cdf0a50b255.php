<?php $__env->startSection('blog'); ?>


<div class="container">
    <ul class="breadcrumbs">
      <li class="breadcrumbs__item">
        <a href="index.html" class="breadcrumbs__url">Home</a>
      </li>
      <li class="breadcrumbs__item">
        <a href="index.html" class="breadcrumbs__url"><?php echo e($post->category->name); ?></a>
      </li>
      <li class="breadcrumbs__item breadcrumbs__item--current">
        World
      </li>
    </ul>
  </div>

<div class="main-container container" id="main-container">

    <!-- Content -->
    <div class="row">
          
      <!-- post content -->
      <div class="col-lg-8 blog__content mb-72">
        <div class="content-box">           

          <!-- standard post -->
          <article class="entry mb-0">
            
            <div class="single-post__entry-header entry__header">
              <a href="categories.html" class="entry__meta-category entry__meta-category--label entry__meta-category--green"><?php echo e($post->category->name); ?></a>
              <h1 class="single-post__entry-title">
               <?php echo e($post->title); ?>

              </h1>

              <div class="entry__meta-holder">
                <ul class="entry__meta">
                  <li class="entry__meta-author">
                    <span>by</span>
                    <a href="#"><?php echo e($post->user->name); ?></a>
                  </li>
                  <li class="entry__meta-date">
                    <?php echo e($post->created_at->format('M d, Y')); ?>


                  </li>
                </ul>

                <ul class="entry__meta">
                  <li class="entry__meta-views">
                    <i class="ui-eye"></i>
                    <span> <?php echo e($post->view_count); ?></span>
                  </li>
                  <li class="entry__meta-comments">
                    <a href="#">
                      <i class="ui-chat-empty"></i>13
                    </a>
                  </li>
                </ul>
              </div>
            </div> <!-- end entry header -->

            <div class="entry__img-holder">
              <img src="<?php echo e(asset($post->image)); ?>" alt="" class="entry__img">
              
            </div>

            <div class="entry__article-wrap">

              <!-- Share -->
              <div class="entry__share">
                <div class="sticky-col">
                  <div class="socials socials--rounded socials--large">
                    <a class="social social-facebook" href="#" title="facebook" target="_blank" aria-label="facebook">
                      <i class="ui-facebook"></i>
                    </a>
                    <a class="social social-twitter" href="#" title="twitter" target="_blank" aria-label="twitter">
                      <i class="ui-twitter"></i>
                    </a>
                    <a class="social social-google-plus" href="#" title="google" target="_blank" aria-label="google">
                      <i class="ui-google"></i>
                    </a>
                    <a class="social social-pinterest" href="#" title="pinterest" target="_blank" aria-label="pinterest">
                      <i class="ui-pinterest"></i>
                    </a>
                  </div>
                </div>                  
              </div> <!-- share -->

              <div class="entry__article">
                
                        <?php echo $post->description; ?>                

              </div> <!-- end entry article -->
            </div> <!-- end entry article wrap -->
            

            <!-- Newsletter Wide -->
            <div class="newsletter-wide">
              <div class="widget widget_mc4wp_form_widget">
                <div class="newsletter-wide__container">
                  <div class="newsletter-wide__text-holder">
                    <p class="newsletter-wide__text">
                      <i class="ui-email newsletter__icon"></i>
                      Subscribe for our daily news
                    </p>
                  </div>
                  <div class="newsletter-wide__form">
                    <form class="mc4wp-form" method="post">
                      <div class="mc4wp-form-fields">
                        <div class="form-group">
                          <input type="email" name="EMAIL" placeholder="Your email" required="">
                        </div>
                        <div class="form-group">
                          <input type="submit" class="btn btn-lg btn-color" value="Sign Up">
                        </div>
                      </div>
                    </form>
                  </div> 
                </div>         
              </div>
            </div> <!-- end newsletter wide -->

            <!-- Prev / Next Post -->
            <nav class="entry-navigation">
              <div class="clearfix">
                <div class="entry-navigation--left">
                  <i class="ui-arrow-left"></i>
                  <span class="entry-navigation__label">Previous Post</span>
                  <div class="entry-navigation__link">
                    <a href="#" rel="next">How to design your first mobile app</a>
                  </div>
                </div>
                <div class="entry-navigation--right">
                  <span class="entry-navigation__label">Next Post</span>
                  <i class="ui-arrow-right"></i>
                  <div class="entry-navigation__link">
                    <a href="#" rel="prev">Video Youtube format post. Made with WordPress</a>
                  </div>
                </div>
              </div>
            </nav>

            <!-- Author -->
            <div class="entry-author clearfix">
              <img alt="" data-src="img/content/single/author.jpg" src="img/empty.png" class="avatar lazyload">
              <div class="entry-author__info">
                <h6 class="entry-author__name">
                  <a href="#">John Carpet</a>
                </h6>
                <p class="mb-0">But unfortunately for most of us our role as gardener has never been explained to us. And in misunderstanding our role, we have allowed seeds of all types, both good and bad, to enter our inner garden.</p>
              </div>
            </div>              

            <!-- Related Posts -->
            <section class="section related-posts mt-40 mb-0">
              <div class="title-wrap title-wrap--line title-wrap--pr">
                <h3 class="section-title">Related Articles</h3>
              </div>

              <!-- Slider -->
              <div id="owl-posts-3-items" class="owl-carousel owl-theme owl-carousel--arrows-outside owl-loaded owl-drag">
                
                
                
                
                
              <div class="owl-stage-outer"><div class="owl-stage" style="transform: translate3d(-741px, 0px, 0px); transition: all; width: 2721px;"><div class="owl-item cloned" style="width: 227.333px; margin-right: 20px;"><article class="entry thumb thumb--size-1">
                  <div class="entry__img-holder thumb__img-holder" style="background-image: url('img/content/carousel/carousel_post_3.jpg');">
                    <div class="bottom-gradient"></div>
                    <div class="thumb-text-holder">   
                      <h2 class="thumb-entry-title">
                        <a href="single-post.html">(Infographic) Is Work-Life Balance Even Possible?</a>
                      </h2>
                    </div>
                    <a href="single-post.html" class="thumb-url"></a>
                  </div>
                </article></div><div class="owl-item cloned" style="width: 227.333px; margin-right: 20px;"><article class="entry thumb thumb--size-1">
                  <div class="entry__img-holder thumb__img-holder" style="background-image: url('img/content/carousel/carousel_post_4.jpg');">
                    <div class="bottom-gradient"></div>
                    <div class="thumb-text-holder">   
                      <h2 class="thumb-entry-title">
                        <a href="single-post.html">Is Uber Considering To Sell its Southeast Asia Business to Grab?</a>
                      </h2>
                    </div>
                    <a href="single-post.html" class="thumb-url"></a>
                  </div>
                </article></div><div class="owl-item cloned" style="width: 227.333px; margin-right: 20px;"><article class="entry thumb thumb--size-1">
                  <div class="entry__img-holder thumb__img-holder" style="background-image: url('img/content/carousel/carousel_post_2.jpg');">              
                    <div class="bottom-gradient"></div>
                    <div class="thumb-text-holder">   
                      <h2 class="thumb-entry-title">
                        <a href="single-post.html">Gov’t Toughens Rules to Ensure 3rd Telco Player Doesn’t Slack Off</a>
                      </h2>
                    </div>
                    <a href="single-post.html" class="thumb-url"></a>
                  </div>
                </article></div><div class="owl-item active" style="width: 227.333px; margin-right: 20px;"><article class="entry thumb thumb--size-1">
                  <div class="entry__img-holder thumb__img-holder" style="background-image: url('img/content/carousel/carousel_post_1.jpg');">
                    <div class="bottom-gradient"></div>
                    <div class="thumb-text-holder">   
                      <h2 class="thumb-entry-title">
                        <a href="single-post.html">9 Things to Consider Before Accepting a New Job</a>
                      </h2>
                    </div>
                    <a href="single-post.html" class="thumb-url"></a>
                  </div>
                </article></div><div class="owl-item active" style="width: 227.333px; margin-right: 20px;"><article class="entry thumb thumb--size-1">
                  <div class="entry__img-holder thumb__img-holder" style="background-image: url('img/content/carousel/carousel_post_2.jpg');">
                    <div class="bottom-gradient"></div>
                    <div class="thumb-text-holder">   
                      <h2 class="thumb-entry-title">
                        <a href="single-post.html">Gov’t Toughens Rules to Ensure 3rd Telco Player Doesn’t Slack Off</a>
                      </h2>
                    </div>
                    <a href="single-post.html" class="thumb-url"></a>
                  </div>
                </article></div><div class="owl-item active" style="width: 227.333px; margin-right: 20px;"><article class="entry thumb thumb--size-1">
                  <div class="entry__img-holder thumb__img-holder" style="background-image: url('img/content/carousel/carousel_post_3.jpg');">
                    <div class="bottom-gradient"></div>
                    <div class="thumb-text-holder">   
                      <h2 class="thumb-entry-title">
                        <a href="single-post.html">(Infographic) Is Work-Life Balance Even Possible?</a>
                      </h2>
                    </div>
                    <a href="single-post.html" class="thumb-url"></a>
                  </div>
                </article></div><div class="owl-item" style="width: 227.333px; margin-right: 20px;"><article class="entry thumb thumb--size-1">
                  <div class="entry__img-holder thumb__img-holder" style="background-image: url('img/content/carousel/carousel_post_4.jpg');">
                    <div class="bottom-gradient"></div>
                    <div class="thumb-text-holder">   
                      <h2 class="thumb-entry-title">
                        <a href="single-post.html">Is Uber Considering To Sell its Southeast Asia Business to Grab?</a>
                      </h2>
                    </div>
                    <a href="single-post.html" class="thumb-url"></a>
                  </div>
                </article></div><div class="owl-item" style="width: 227.333px; margin-right: 20px;"><article class="entry thumb thumb--size-1">
                  <div class="entry__img-holder thumb__img-holder" style="background-image: url('img/content/carousel/carousel_post_2.jpg');">              
                    <div class="bottom-gradient"></div>
                    <div class="thumb-text-holder">   
                      <h2 class="thumb-entry-title">
                        <a href="single-post.html">Gov’t Toughens Rules to Ensure 3rd Telco Player Doesn’t Slack Off</a>
                      </h2>
                    </div>
                    <a href="single-post.html" class="thumb-url"></a>
                  </div>
                </article></div><div class="owl-item cloned" style="width: 227.333px; margin-right: 20px;"><article class="entry thumb thumb--size-1">
                  <div class="entry__img-holder thumb__img-holder" style="background-image: url('img/content/carousel/carousel_post_1.jpg');">
                    <div class="bottom-gradient"></div>
                    <div class="thumb-text-holder">   
                      <h2 class="thumb-entry-title">
                        <a href="single-post.html">9 Things to Consider Before Accepting a New Job</a>
                      </h2>
                    </div>
                    <a href="single-post.html" class="thumb-url"></a>
                  </div>
                </article></div><div class="owl-item cloned" style="width: 227.333px; margin-right: 20px;"><article class="entry thumb thumb--size-1">
                  <div class="entry__img-holder thumb__img-holder" style="background-image: url('img/content/carousel/carousel_post_2.jpg');">
                    <div class="bottom-gradient"></div>
                    <div class="thumb-text-holder">   
                      <h2 class="thumb-entry-title">
                        <a href="single-post.html">Gov’t Toughens Rules to Ensure 3rd Telco Player Doesn’t Slack Off</a>
                      </h2>
                    </div>
                    <a href="single-post.html" class="thumb-url"></a>
                  </div>
                </article></div><div class="owl-item cloned" style="width: 227.333px; margin-right: 20px;"><article class="entry thumb thumb--size-1">
                  <div class="entry__img-holder thumb__img-holder" style="background-image: url('img/content/carousel/carousel_post_3.jpg');">
                    <div class="bottom-gradient"></div>
                    <div class="thumb-text-holder">   
                      <h2 class="thumb-entry-title">
                        <a href="single-post.html">(Infographic) Is Work-Life Balance Even Possible?</a>
                      </h2>
                    </div>
                    <a href="single-post.html" class="thumb-url"></a>
                  </div>
                </article></div></div></div><div class="owl-nav"><div class="owl-prev"><i class="ui-arrow-left"></i></div><div class="owl-next"><i class="ui-arrow-right"></i></div></div><div class="owl-dots disabled"></div></div> <!-- end slider -->

            </section> <!-- end related posts -->            

          </article> <!-- end standard post -->

          <!-- Comments -->
          <div class="entry-comments">
            <div class="title-wrap title-wrap--line">
              <h3 class="section-title">3 comments</h3>
            </div>
            <ul class="comment-list">
                <?php $__currentLoopData = $post->comments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                
              <li class="comment"> 
                <div class="comment-body">
                  <div class="comment-avatar">
                    <?php if(Auth::check()): ?>
                    <img class="img-fluid" alt="" src="<?php echo e(asset(Auth::user()->image)); ?>" style="width: 50px; height: 50px;">
                    <?php else: ?>
                    <img class="img-fluid" alt="" src="<?php echo e(asset('frontend/images/avatar/profileavater.png')); ?>" style="width: 50px; height: 50px;">
                    <?php endif; ?>


                  </div>
                  <div class="comment-text">
                    <h6 class="comment-author"><?php echo e($comment->name); ?></h6>
                    <div class="comment-metadata">
                      <a href="#" class="comment-date"><?php echo e($comment->created_at->format('F j, Y \a\t h:i a')); ?></a>
                    </div>
                    <p><?php echo e($comment->comment); ?></p>
                    <a href="javascript:void(0);" class="comment-reply" onclick="showReplyForm(<?php echo e($comment->id); ?>)">Reply</a>
                    
                    <!-- Reply Form (Initially Hidden) -->
                    <div id="reply-form-<?php echo e($comment->id); ?>" class="reply-form" style="display: none; margin-top: 10px;">
                      <form action="<?php echo e(route('frontend.v2.news.comment.reply')); ?>" method="POST">
                        <?php echo csrf_field(); ?>

                        <?php if(Auth::check()): ?>
                        <?php else: ?>
                        <div class="mb-2">
                          <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                        </div>
                        <div class="mb-2">
                          <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                        </div>
                        <div class="mb-2">
                          <input type="text" name="phone" class="form-control" placeholder="Your Phone" required>
                        </div>
                        <?php endif; ?>

                        <input type="hidden" name="news_comment_id" value="<?php echo e($comment->id); ?>">

                        <div class="mb-2">
                          <textarea name="reply" rows="3" class="form-control" placeholder="Write your reply..." required></textarea>
                        </div>
                        <input type="submit" class="btn btn-lg btn-color btn-button" value="Reply Comment" id="submit-message">
                      </form>
                    </div>
                  </div>
                </div>
                
                   <?php
                    $replies = App\Models\NewsCommentReply::with('user')->where('news_comment_id', $comment->id)->get();
                   ?>
                  
                  <?php $__currentLoopData = $replies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $replie): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    
                <ul class="children">
                  <li class="comment">
                    <div class="comment-body">
                      <div class="comment-avatar">
                          
                        
                        <?php if($replie->user_id): ?>
                        <?php if($replie->user->image ): ?>
                        
                        <img class="img-fluid" alt="" src="<?php echo e($replie->user->image); ?>" style="width: 50px; height: 50px;">

                          <?php else: ?>
                          <img alt="" src="<?php echo e(asset('frontend/images/avatar/profileavater.png')); ?>" style="width: 50px; height: 50px;">
                        <?php endif; ?>
                        <?php else: ?>
                        <img alt="" src="<?php echo e(asset('frontend/images/avatar/profileavater.png')); ?>" style="width: 50px; height: 50px;">
                        <?php endif; ?>
                      </div>
                      <div class="comment-text">
                        <h6 class="comment-author"><?php echo e($replie->name); ?></h6>
                        <div class="comment-metadata">
                          <a href="#" class="comment-date"><?php echo e($replie->created_at->format('F j, Y \a\t h:i a')); ?></a>  
                        </div>                      
                        <p><?php echo e($replie->reply); ?></p>
                        
                      </div>
                    </div>
                  </li> <!-- end reply comment -->
                </ul>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </li> <!-- end 1-2 comment -->
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              
            </ul>         
          </div> <!-- end comments -->

          <!-- Comment Form -->
          <div id="respond" class="comment-respond">
            <div class="title-wrap">
              <h5 class="comment-respond__title section-title">Leave a Reply</h5>
            </div>
            <form id="form" class="comment-form" method="post" action="<?php echo e(route('frontend.v2.news.comment')); ?>">
              <?php echo csrf_field(); ?>
              <p class="comment-form-comment">
                <label for="comment">Comment</label>
                <textarea id="comment" name="comment" rows="5" required="required"></textarea>
              </p>
              <input type="hidden" name="news_id" value="<?php echo e($post->id); ?>">
                <?php if(Auth::check()): ?>
                <?php else: ?>
              <div class="row row-20">
                <div class="col-lg-4">
                  <label for="name">Name: *</label>
                  <input name="name" id="name" type="text" required>
                </div>
                <div class="col-lg-4">
                  <label for="comment">Email: *</label>
                  <input name="email" id="email" type="email" required>
                </div>
                <div class="col-lg-4">
                  <label for="comment">Phone:</label>
                  <input name="phone" id="phone" type="text">
                </div>
              </div>
              <?php endif; ?>
              <p class="comment-form-submit">
                <input type="submit" class="btn btn-lg btn-color btn-button" value="Post Comment" id="submit-message">
              </p>
              
            </form>
          </div> <!-- end comment form -->

        </div> <!-- end content box -->
      </div> <!-- end post content -->
      
      <!-- Sidebar -->
      <?php echo $__env->make('frontend.blog.bloginc.rightsidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    
    </div> <!-- end content -->
  </div>

<?php $__env->stopSection(); ?>

  <script>
  function showReplyForm(commentId) {
    const form = document.getElementById(`reply-form-${commentId}`);
    form.style.display = (form.style.display === 'none') ? 'block' : 'none';
  }
</script>

<?php echo $__env->make('frontend.blog.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/blog/details/details.blade.php ENDPATH**/ ?>