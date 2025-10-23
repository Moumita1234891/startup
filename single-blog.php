<?php
/* Single Blog Template */
get_header();
?>

<section class="py-5 bg-light">
  <div class="container">
    <?php
    if (have_posts()):
        while (have_posts()): the_post();
    ?>
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <!-- Blog Image -->
        <?php if (get_field('image')): ?>
          <div class="mb-4 text-center">
            <img class="img-fluid rounded shadow" src="<?php echo get_field('image'); ?>" alt="">
          </div>
        <?php endif; ?>

        <!-- Blog Title -->
        <h1 class="mb-3 text-center fw-bold"><?php echo get_field('title'); ?></h1>

        <!-- Meta Info -->
        <div class="text-center mb-4">
          <small class="me-3"><i class="far fa-user text-primary me-2"></i><?php echo get_field('name'); ?></small>
          <small><i class="far fa-calendar-alt text-primary me-2"></i><?php echo get_field('date'); ?></small>
        </div>

        <!-- Blog Content -->
        <div class="blog-content fs-5 text-dark mb-5">
          <?php the_content(); ?>
        </div>

        <!-- Social Share -->
        <div class="text-center">
          <h5 class="mb-3">Share this post:</h5>
          <a href="#" class="btn btn-primary btn-sm rounded-circle mx-1"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="btn btn-danger btn-sm rounded-circle mx-1"><i class="fab fa-instagram"></i></a>
          <a href="#" class="btn btn-info btn-sm rounded-circle mx-1"><i class="fab fa-twitter"></i></a>
        </div>

      </div>
      
    </div>
    <?php
        endwhile;
    endif;
    ?>
  </div>
    <div class="blog-comment">
     <?php comments_template(); ?>
   </div>
</section>
    <div class="section-title text-center position-relative pb-3 mb-4 mx-auto py-3" style="max-width: 600px;">
                <h5 class="fw-bold text-primary text-uppercase">Related Post</h5>
</div>
 <?php
$custom_query_right = new WP_Query(array(
    'post_type' => 'blog',
    'posts_per_page' => -1, // all posts
    'order' => 'ASC'
));

if ($custom_query_right->have_posts()): ?>
<div id="blog-carousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        <?php 
        $i = 0;
        while ($custom_query_right->have_posts()): $custom_query_right->the_post(); ?>
            <?php if ($i % 4 == 0): // 3 posts per slide ?>
                <div class="carousel-item <?php if($i==0) echo 'active'; ?>">
                    <div class="row g-4 justify-content-center">
            <?php endif; ?>

            <div class="col-lg-3">
                <div class="blog-item bg-light rounded overflow-hidden">
                    <div class="blog-img position-relative overflow-hidden">
                        <img class="img-fluid" src="<?php echo get_field('image'); ?>" alt="">
                        <a class="position-absolute top-0 start-0 bg-primary text-white rounded-end mt-5 py-2 px-4" href=""><?php echo get_field('working_type'); ?></a>
                    </div>
                    <div class="p-4">
                        <div class="d-flex mb-3">
                            <small class="me-3"><i class="far fa-user text-primary me-2"></i><?php echo get_field('name'); ?></small>
                            <small><i class="far fa-calendar-alt text-primary me-2"></i><?php echo get_field('date'); ?></small>
                        </div>
                        <h4 class="mb-3"><?php echo get_field('title'); ?></h4>
                        <p><?php echo get_field('short_contant'); ?></p>
                        <a class="text-uppercase" href="<?php the_permalink(); ?>">Read More<i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <?php 
            $i++;
            if ($i % 4 == 0 || $i == $custom_query_right->post_count): ?>
                    </div> <!-- row end -->
                </div> <!-- carousel-item end -->
            <?php endif; ?>
        <?php endwhile; ?>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#blog-carousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#blog-carousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<?php wp_reset_postdata(); else: ?>
    <p class="text-center">No Blog found</p>
<?php endif; ?>


<?php get_footer(); ?>
