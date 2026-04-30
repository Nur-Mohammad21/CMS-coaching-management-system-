<?php $__env->startSection('blog'); ?>



<link rel="stylesheet" href="<?php echo e(asset('frontend/youtube/css/player.css')); ?>" />

<link rel="stylesheet" href="<?php echo e(asset('frontend/youtube/css/plyr.css')); ?>" />

<script src="<?php echo e(asset('frontend/youtube/js/speedplyr.js')); ?>" type="module"></script>

<script src="<?php echo e(asset('frontend/youtube/js/plyr.js')); ?>"></script>

<script src="<?php echo e(asset('frontend/youtube/js/plyrdev.js')); ?>"></script>

<script src="<?php echo e(asset('frontend/youtube/js/vidstack.js')); ?>" type="module"></script>

<style>
    .match-card {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 15px;
        background: #fff;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    }

    .team {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .team img {
        width: 20px;
        height: 15px;
    }

    .match-info {
        font-size: 12px;
        color: gray;
    }

    .match-score {
        font-weight: bold;
    }

    .btn-group a {
        text-decoration: none;
        font-size: 12px;
        color: #007bff;
    }

    .thumb--size-1 {
        height: 240px !important;
    }

</style>




<!-- Trending Now -->
<div class="container">
    <div class="trending-now">
        <span class="trending-now__label">
            <i class="ui-flash"></i>
            <span class="trending-now__text d-lg-inline-block d-none">Newsflash</span>
        </span>
        <div class="newsticker">
            <ul class="newsticker__list">
                <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="newsticker__item"><a href="<?php echo e(route('frontend.v2.news.details',$post->slug)); ?>" class="newsticker__item-url"><?php echo e($post->title); ?></a></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <div class="newsticker-buttons">
            <button class="newsticker-button newsticker-button--prev" id="newsticker-button--prev" aria-label="next article"><i class="ui-arrow-left"></i></button>
            <button class="newsticker-button newsticker-button--next" id="newsticker-button--next" aria-label="previous article"><i class="ui-arrow-right"></i></button>
        </div>
    </div>
</div>

<!-- Featured Posts Grid -->
<section class="featured-posts-grid">
    <div class="container">
        <div class="row row-8">
            <div class="col-lg-6">

                <?php $__currentLoopData = $latestNews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $latestNew): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <!-- Small post -->
                <div class="featured-posts-grid__item featured-posts-grid__item--sm">
                    <article class="entry card post-list featured-posts-grid__entry">
                        <div class="entry__img-holder post-list__img-holder card__img-holder" style="background-image: url(<?php echo e(asset($latestNew->image)); ?>)">
                            <a href="<?php echo e(route('frontend.v2.news.details',$latestNew->slug)); ?>" class="thumb-url"></a>
                            <img src="<?php echo e(asset($latestNew->image)); ?>" alt="" class="entry__img d-none">
                            <a href="categories.html" class="entry__meta-category entry__meta-category--label entry__meta-category--align-in-corner entry__meta-category--violet"><?php echo e($latestNew->category->name); ?></a>
                        </div>

                        <div class="entry__body post-list__body card__body">
                            <h2 class="entry__title">
                                <a href="<?php echo e(route('frontend.v2.news.details',$latestNew->slug)); ?>"><?php echo e($latestNew->title); ?></a>
                            </h2>
                            <ul class="entry__meta">
                                <li class="entry__meta-author">
                                    <span>by</span>
                                    <a href="#"><?php echo e($latestNew->user->name); ?></a>
                                </li>
                                <li class="entry__meta-date">
                                    <?php echo e($latestNew->created_at->format('M d, Y')); ?>

                                </li>
                            </ul>
                        </div>
                    </article>
                </div> <!-- end post -->

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div> <!-- end col -->

            <div class="col-lg-6">

                <?php if($additionalNews): ?>
                <!-- Large post -->
                <div class="featured-posts-grid__item featured-posts-grid__item--lg">
                    <article class="entry card featured-posts-grid__entry">
                        <div class="entry__img-holder card__img-holder">
                            <a href="<?php echo e(route('frontend.v2.news.details',$additionalNews->slug)); ?>">
                                <img src="<?php echo e(asset($additionalNews->image)); ?>" alt="" class="entry__img">
                            </a>
                            <a href="categories.html" class="entry__meta-category entry__meta-category--label entry__meta-category--align-in-corner entry__meta-category--green"><?php echo e($additionalNews->category->name); ?></a>
                        </div>
                        <div class="entry__body card__body">
                            <h2 class="entry__title">
                                <a href="<?php echo e(route('frontend.v2.news.details',$additionalNews->slug)); ?>"><?php echo e($additionalNews->title); ?></a>
                            </h2>
                            <ul class="entry__meta">
                                <li class="entry__meta-author">
                                    <span>by</span>
                                    <a href="#"><?php echo e($additionalNews->user->name); ?></a>
                                </li>
                                <li class="entry__meta-date">
                                    <?php echo e($additionalNews->created_at->format('M d, Y')); ?>

                                </li>
                            </ul>
                        </div>
                    </article>
                </div> <!-- end large post -->

                <?php endif; ?>
            </div>
        </div>
    </div>
</section> <!-- end featured posts grid -->

<div class="main-container container pt-24" id="main-container">
    <!-- Content -->
    <div class="row">
        <!-- Posts -->
        <div class="col-lg-8 blog__content">
            <!-- Latest News -->
            <section class="section tab-post mb-16">
                <div class="title-wrap title-wrap--line">
                    <h3 class="section-title">Latest News</h3>

                    <div class="tabs tab-post__tabs">
                        <ul class="tabs__list">

                            <li class="tabs__item tabs__item--active">
                                <a href="#tab-all" class="tabs__trigger">All</a>
                            </li>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                            <li class="tabs__item">
                                <a href="#<?php echo e($category->id); ?>" class="tabs__trigger"><?php echo e($category->name); ?></a>
                            </li>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                        </ul> <!-- end tabs -->
                    </div>
                </div>

                <!-- tab content -->
                <div class="tabs__content tabs__content-trigger tab-post__tabs-content">

                    <div class="tabs__content-pane tabs__content-pane--active" id="tab-all">
                        <div class="row card-row">
                            <?php $__currentLoopData = $allPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $allPost): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-6">
                                <article class="entry card">
                                    <div class="entry__img-holder card__img-holder">
                                        <a href="<?php echo e(route('frontend.v2.news.details',$allPost->slug)); ?>">
                                            <div class="thumb-container thumb-70">
                                                <img data-src="<?php echo e(asset($allPost->image)); ?>" src="<?php echo e(asset($allPost->image)); ?>" class="entry__img lazyload" alt="" />
                                            </div>
                                        </a>
                                        <a href="#" class="entry__meta-category entry__meta-category--label entry__meta-category--align-in-corner entry__meta-category--violet"><?php echo e($allPost->category->name); ?></a>
                                    </div>

                                    <div class="entry__body card__body">
                                        <div class="entry__header">

                                            <h2 class="entry__title">
                                                <a href="<?php echo e(route('frontend.v2.news.details',$allPost->slug)); ?>"><?php echo e($allPost->title); ?></a>
                                            </h2>
                                            <ul class="entry__meta">
                                                <li class="entry__meta-author">
                                                    <span>by</span>
                                                    <a href="#"><?php echo e($allPost->user->name); ?></a>
                                                </li>
                                                <li class="entry__meta-date">
                                                    <?php echo e($allPost->created_at->format('M d, Y')); ?>


                                                </li>
                                            </ul>
                                        </div>
                                        <div class="entry__excerpt">
                                            <p><?php echo Str::limit($allPost->description, 100); ?></p>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div> <!-- end pane 1 -->


                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="tabs__content-pane" id="<?php echo e($category->id); ?>">
                        <div class="row card-row">

                            <?php $__currentLoopData = $category->news; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-6">
                                <article class="entry card">
                                    <div class="entry__img-holder card__img-holder">
                                        <a href="<?php echo e(route('frontend.v2.news.details',$post->slug)); ?>">
                                            <div class="thumb-container thumb-70">
                                                <img data-src="<?php echo e(asset($post->image)); ?>" src="<?php echo e(asset($post->image)); ?>" class="entry__img lazyload" alt="" />
                                            </div>
                                        </a>
                                        <a href="#" class="entry__meta-category entry__meta-category--label entry__meta-category--align-in-corner entry__meta-category--orange"><?php echo e($category->name); ?></a>
                                    </div>

                                    <div class="entry__body card__body">
                                        <div class="entry__header">

                                            <h2 class="entry__title">
                                                <a href="<?php echo e(route('frontend.v2.news.details',$post->slug)); ?>"><?php echo e($post->title); ?></a>
                                            </h2>
                                            <ul class="entry__meta">
                                                <li class="entry__meta-author">
                                                    <span>by</span>
                                                    <a href="#"><?php echo e($post->user->name); ?></a>
                                                </li>
                                                <li class="entry__meta-date">
                                                    <?php echo e($post->created_at->format('M d, Y')); ?>

                                                </li>
                                            </ul>
                                        </div>
                                        <div class="entry__excerpt">
                                            <p><?php echo Str::limit($post->description, 200); ?></p>
                                        </div>
                                    </div>
                                </article>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                        </div>
                    </div> <!-- end pane 2 -->

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


                </div> <!-- end tab content -->
            </section> <!-- end latest news -->

        </div> <!-- end posts -->

        <?php echo $__env->make('frontend.blog.bloginc.rightsidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    </div> <!-- end content -->

    <!-- Ad Banner 728 -->
    <div class="text-center pb-48">
        <a href="#">
            <img src="img/content/placeholder_728.jpg" alt="">
        </a>
    </div>

    <section class="section mb-0">
        <div class="title-wrap title-wrap--line title-wrap--pr">
            <h3 class="section-title">Ensiner Course</h3>
        </div>
        <!-- Slider -->
        <div id="owl-posts" class="owl-carousel owl-theme owl-carousel--arrows-outside">

            <?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="entry thumb thumb--size-1">
                <div class="entry__img-holder thumb__img-holder" style="background-image: url(<?php echo e(asset($course->image)); ?>);">
                    <div class="bottom-gradient"></div>
                    <div class="thumb-text-holder">
                        
                    </div>
                    <a href="<?php echo e(route('frontend.v2.details',$course->slug)); ?>" class="thumb-url"></a>
                </div>
            </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div> <!-- end slider -->
    </section> <!-- end carousel posts -->


    <!-- Carousel posts -->
    <section class="section mb-0" style="background: #ffff;">
        <div class="title-wrap title-wrap--line title-wrap--pr">
            <h3 class="section-title">Cricket News</h3>
        </div>
        <!-- Slider -->
        <div id="owl-posts-cricket" class="owl-carousel owl-theme owl-carousel--arrows-outside">
            <?php if(isset($liveScores['data']) && count($liveScores['data']) > 0): ?>
            <?php $__currentLoopData = $liveScores['data']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="min-height: 300px;" class="mb-4 rounded-lg">
                <div class="match-card p-4">
                    <div class="match-header mb-2 text-center font-semibold">
                        <?php echo e($match['name']); ?>

                    </div>
                    <div class="text-center text-sm text-gray-600 mb-2">
                        📍 <?php echo e($match['venue']); ?> | 🗓️ <?php echo e(\Carbon\Carbon::parse($match['date'])->format('M d, Y')); ?>

                    </div>
                    <?php if(isset($match['teams']) && count($match['teams']) == 2): ?>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <div class="team-name font-bold"><?php echo e($match['teams'][0]); ?></div>
                        <div class="score"><?php echo e($match['score'][0]['r'] ?? '-'); ?>/<?php echo e($match['score'][0]['w'] ?? '-'); ?> (<?php echo e($match['score'][0]['o'] ?? '-'); ?> overs)</div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="team-name font-bold"><?php echo e($match['teams'][1]); ?></div>
                        <div class="score"><?php echo e($match['score'][1]['r'] ?? '-'); ?>/<?php echo e($match['score'][1]['w'] ?? '-'); ?> (<?php echo e($match['score'][1]['o'] ?? '-'); ?> overs)</div>
                    </div>
                    <?php endif; ?>
                    <div class="result text-center text-red-600 font-semibold">
                        <?php echo e($match['status']); ?>

                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
            <p class="text-center text-gray-400">No live matches available.</p>
            <?php endif; ?>
        </div> <!-- end slider -->
    </section>



    



    



    <section class="section mb-0" style="background: #ffff;">
        <div class="title-wrap title-wrap--line title-wrap--pr">
            <h3 class="section-title">Football News</h3>
        </div>

        <div id="owl-posts-football" class="owl-carousel owl-theme owl-carousel--arrows-outside">
            <?php if(count($matches) > 0): ?>
            <?php $__currentLoopData = $matches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="match-card mb-4">
                <div class="match-info"><?php echo e($match['league_name'] ?? 'Unknown League'); ?></div>
                <div class="team">
                    <span><?php echo e($match['match_hometeam_name'] ?? 'Home Team'); ?> vs <?php echo e($match['match_awayteam_name'] ?? 'Away Team'); ?></span>
                </div>
                <div class="mt-2 text-success">
                    <?php echo e($match['match_date'] ?? 'Unknown Date'); ?>, <?php echo e($match['match_time'] ?? 'Unknown Time'); ?>

                </div>
                <div class="btn-group mt-2">
                    <a href="#">DETAILS</a> &middot; <a href="#">SCHEDULE</a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
            <p class="text-center">No matches found for today.</p>
            <?php endif; ?>
        </div>
    </section>



    <!-- Posts from categories -->
    <section class="section mb-0">
        <div class="row">
            <?php $__empty_1 = true; $__currentLoopData = $categoryWisePosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoryWisePost): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <!-- Technology -->
            <div class="col-md-6">
                <div class="title-wrap title-wrap--line">
                    <h3 class="section-title"><?php echo e(strtoupper($categoryWisePost->name)); ?></h3>
                </div>
                <div class="row">
                    <?php if($categoryWisePost->news->isNotEmpty()): ?>
                    <?php $firstNews = $categoryWisePost->news->first(); ?>
                    <div class="col-lg-6">
                        <article class="entry thumb thumb--size-2">
                            <div class="entry__img-holder thumb__img-holder" style="background-image: url(<?php echo e(asset($firstNews->image)); ?>);">
                                <div class="bottom-gradient"></div>
                                <div class="thumb-text-holder thumb-text-holder--1">
                                    <h2 class="thumb-entry-title">
                                        <a href="<?php echo e(route('frontend.v2.news.details',$firstNews->slug)); ?>"><?php echo e(Str::limit($firstNews->title, 50)); ?></a>
                                    </h2>
                                    <ul class="entry__meta">
                                        <li class="entry__meta-author">
                                            <span>by</span>
                                            <a href="#"><?php echo e($firstNews->user->name); ?></a>
                                        </li>
                                        <li class="entry__meta-date">
                                            <?php echo e($firstNews->created_at->format('M d, Y')); ?>

                                        </li>
                                    </ul>
                                </div>
                                <a href="<?php echo e(route('frontend.v2.news.details',$firstNews->slug)); ?>" class="thumb-url"></a>
                            </div>
                        </article>
                    </div>
                    <?php endif; ?>

                    <div class="col-lg-6">
                        <ul class="post-list-small post-list-small--dividers post-list-small--arrows mb-24">
                            <?php $__currentLoopData = $categoryWisePost->news->skip(1); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $news): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="post-list-small__item">
                                <article class="post-list-small__entry">
                                    <div class="post-list-small__body">
                                        <h3 class="post-list-small__entry-title">
                                            <a href="<?php echo e(route('frontend.v2.news.details',$news->slug)); ?>"><?php echo e($news->title); ?></a>
                                        </h3>
                                    </div>
                                </article>
                            </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
            </div> <!-- end technology -->
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p style="text-align: center;"> post not found </p>
            <?php endif; ?>

        </div>
    </section> <!-- end posts from categories -->

    <!-- Video posts -->
    <section class="section mb-24">
        <div class="title-wrap title-wrap--line">
            <h3 class="section-title">Videos</h3>
            <a href="" class="all-posts-url">View All</a>
        </div>
        <div class="row card-row">
            <?php $__currentLoopData = $newsYoutubes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $newsYoutube): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>


            <div class="col-md-6">
                <article class="entry card">
                    <div class="entry__img-holder card__img-holder">

                        <media-player title="Sprite Fight" src="youtube/<?php echo e($newsYoutube->link); ?>" playsinline webkit-playsinline disableFullscreen>
                            <media-provider playsInline>
                                <media-youtube-layout playsinline modestbranding="1" rel="0">
                                </media-youtube-layout>
                            </media-provider>
                            <media-plyr-layout thumbnails=""></media-plyr-layout>
                        </media-player>


                        <div class="entry__play-time"><i class="ui-play"></i>3:21</div>
                    </div>

                    <div class="entry__body card__body">
                        <div class="entry__header">
                            <h2 class="entry__title">
                                <a href="<?php echo e(route('frontend.v2.news.video',$newsYoutube->title)); ?>"><?php echo e($newsYoutube->title); ?></a>
                            </h2>
                            <ul class="entry__meta">
                                <li class="entry__meta-author">
                                    <span>by</span>
                                    <a href="#"><?php echo e($newsYoutube->user->name); ?></a>
                                </li>
                                <li class="entry__meta-date">
                                    <?php echo e($newsYoutube->created_at->format('M d, Y')); ?>


                                </li>
                            </ul>
                        </div>
                        <div class="entry__excerpt">
                            <p><?php echo Str::limit($newsYoutube->description, 200); ?></p>
                        </div>
                    </div>
                </article>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section> <!-- end video posts -->


    <!-- Content Secondary -->
    <div class="row">

        <!-- Posts -->
        <div class="col-lg-8 blog__content mb-72">
            <!-- Worldwide News -->
            <section class="section">
                <div class="title-wrap title-wrap--line">
                    <h3 class="section-title">Worldwide</h3>
                    <a href="<?php echo e(route('frontend.v2.all.news')); ?>" class="all-posts-url">View All</a>
                </div>

                <?php $__empty_1 = true; $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <article class="entry card post-list">
                    <div class="entry__img-holder post-list__img-holder card__img-holder" style="background-image: url(<?php echo e(asset($post->image)); ?>)">
                        <a href="<?php echo e(route('frontend.v2.news.details',$post->slug)); ?>" class="thumb-url"></a>
                        <img src="img/content/list/list_post_1.jpg" alt="" class="entry__img d-none">
                        <a href="<?php echo e(route('frontend.v2.news.details',$post->slug)); ?>" class="entry__meta-category entry__meta-category--label entry__meta-category--align-in-corner entry__meta-category--blue"><?php echo e($post->category->name); ?></a>
                    </div>
                    <div class="entry__body post-list__body card__body">
                        <div class="entry__header">
                            <h2 class="entry__title">
                                <a href="<?php echo e(route('frontend.v2.news.details',$post->slug)); ?>"><?php echo e($post->title); ?></a>
                            </h2>
                            <ul class="entry__meta">
                                <li class="entry__meta-author">
                                    <span>by</span>
                                    <a href="#"><?php echo e($post->user->name); ?></a>
                                </li>
                                <li class="entry__meta-date">
                                    <?php echo e($post->created_at->format('M d, Y')); ?>


                                </li>
                            </ul>
                        </div>
                        <div class="entry__excerpt">
                            <p> <?php echo $post->description; ?>

                            </p>
                        </div>
                    </div>
                </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="m-5 text-center" style="">
                    <p class="text-center">No Post Found</p>
                </div>
                    <?php endif; ?>
            <!-- Pagination -->
            

        </div> <!-- end posts -->

        <!-- Sidebar 1 -->
        <aside class="col-lg-4 sidebar sidebar--1 sidebar--right">

            <!-- Widget Ad 300 -->
            <aside class="widget widget_media_image">
                <a href="#">
                    <img src="img/content/placeholder_336.jpg" alt="">
                </a>
            </aside> <!-- end widget ad 300 -->

            <!-- Widget Categories -->
            



            <!-- Widget Recommended (Rating) -->
            <aside class="widget widget-rating-posts">
                <h4 class="widget-title">Recommended</h4>
                <article class="entry">
                    <div class="entry__img-holder">
                        <a href="single-post.html">
                            <div class="thumb-container thumb-60">
                                <img data-src="img/content/review/review_post_1.jpg" src="img/empty.png" class="entry__img lazyload" alt="">
                            </div>
                        </a>
                    </div>

                    <div class="entry__body">
                        <div class="entry__header">

                            <h2 class="entry__title">
                                <a href="single-post.html">UN’s WFP Building Up Blockchain-Based Payments System</a>
                            </h2>
                            <ul class="entry__meta">
                                <li class="entry__meta-author">
                                    <span>by</span>
                                    <a href="#">DeoThemes</a>
                                </li>
                                <li class="entry__meta-date">
                                    Jan 21, 2018
                                </li>
                            </ul>
                            <ul class="entry__meta">
                                <li class="entry__meta-rating">
                                    <i class="ui-star"></i>
                                    <!--
                    --><i class="ui-star"></i>
                                    <!--
                    --><i class="ui-star"></i>
                                    <!--
                    --><i class="ui-star"></i>
                                    <!--
                    --><i class="ui-star-empty"></i>
                                </li>
                            </ul>
                        </div>
                    </div>
                </article>
                <article class="entry">
                    <div class="entry__img-holder">
                        <a href="single-post.html">
                            <div class="thumb-container thumb-60">
                                <img data-src="img/content/review/review_post_2.jpg" src="img/empty.png" class="entry__img lazyload" alt="">
                            </div>
                        </a>
                    </div>

                    <div class="entry__body">
                        <div class="entry__header">

                            <h2 class="entry__title">
                                <a href="single-post.html">4 credit card tips to make business travel easier</a>
                            </h2>
                            <ul class="entry__meta">
                                <li class="entry__meta-author">
                                    <span>by</span>
                                    <a href="#">DeoThemes</a>
                                </li>
                                <li class="entry__meta-date">
                                    Jan 21, 2018
                                </li>
                            </ul>
                            <ul class="entry__meta">
                                <li class="entry__meta-rating">
                                    <i class="ui-star"></i>
                                    <!--
                    --><i class="ui-star"></i>
                                    <!--
                    --><i class="ui-star"></i>
                                    <!--
                    --><i class="ui-star"></i>
                                    <!--
                    --><i class="ui-star-empty"></i>
                                </li>
                            </ul>
                        </div>
                    </div>
                </article>
            </aside> <!-- end widget recommended (rating) -->
        </aside> <!-- end sidebar 1 -->
    </div> <!-- content secondary -->


</div> <!-- end main container -->

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.blog.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/blog/home/home.blade.php ENDPATH**/ ?>