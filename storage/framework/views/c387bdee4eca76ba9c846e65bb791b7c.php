<?php $__env->startSection('blog'); ?>


<div class="container">
    <ul class="breadcrumbs">
      <li class="breadcrumbs__item">
        <a href="index.html" class="breadcrumbs__url">Home</a>
      </li>
      <li class="breadcrumbs__item">
        <a href="index.html" class="breadcrumbs__url">News</a>
      </li>
      <li class="breadcrumbs__item breadcrumbs__item--current">
        World
      </li>
    </ul>
  </div>


  <div class="main-container container" id="main-container">         

    <!-- Content -->
    <div class="row">

      <!-- Posts -->
      <div class="col-lg-8 blog__content mb-72">
        <h1 class="page-title">World</h1>

        <div class="row card-row">


         <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            
        
          <div class="col-md-6">
            <article class="entry card">
              <div class="entry__img-holder card__img-holder">
                <a href="<?php echo e(route('frontend.v2.news.details',$post->slug)); ?>">
                  <div class="thumb-container thumb-70">
                    <img data-src="<?php echo e(asset($post->image)); ?>" src="<?php echo e(asset($post->image)); ?>" class="entry__img lazyloaded" alt="">
                  </div>
                </a>
                <a href="#" class="entry__meta-category entry__meta-category--label entry__meta-category--align-in-corner entry__meta-category--violet"><?php echo e($post->category->name); ?></a>
              </div>

              <div class="entry__body card__body">
                <div class="entry__header">
                  
                  <h2 class="entry__title">
                    <a href="<?php echo e(route('frontend.v2.news.details',$post->slug)); ?>"> <?php echo e($post->title); ?> </a>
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

        <!-- Pagination -->
        <nav class="pagination">
          <span class="pagination__page pagination__page--current">1</span>
          <a href="#" class="pagination__page">2</a>
          <a href="#" class="pagination__page">3</a>
          <a href="#" class="pagination__page">4</a>
          <a href="#" class="pagination__page pagination__icon pagination__page--next"><i class="ui-arrow-right"></i></a>
        </nav>
      </div> <!-- end posts -->

      <!-- Sidebar -->
      <?php echo $__env->make('frontend.blog.bloginc.rightsidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    </div> <!-- end content -->
  </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.blog.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/marinevoyagebd/public_html/resources/views/frontend/blog/category/category.blade.php ENDPATH**/ ?>