<?php
get_header()?>

  <div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px;">
            <div class="row py-5">
                <div class="col-12 pt-lg-5 mt-lg-5 text-center">
                    <h1 class="display-4 text-white animated zoomIn">Blog</h1>
                    <a href="" class="h5 text-white">Home</a>
                    <i class="far fa-circle text-white px-2"></i>
                    <a href="" class="h5 text-white">Blog</a>
                </div>
            </div>
        </div>
    </div>

      <!-- Full Screen Search Start -->
    <div class="modal fade" id="searchModal" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content" style="background: rgba(9, 30, 62, .7);">
                <div class="modal-header border-0">
                    <button type="button" class="btn bg-white btn-close" data-bs-dismiss="modal" aria-label="Close">
                        
                    </button>
                </div>
                <div class="modal-body d-flex align-items-center justify-content-center">
                    <div class="input-group" style="max-width: 600px;">
                        <input type="text" class="form-control bg-transparent border-primary p-3" placeholder="Type search keyword">
                        <button class="btn btn-primary px-4"><i class="bi bi-search"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Full Screen Search End -->
<!-- Blog Start -->
  
      <?php
$custom_query_right = new WP_Query(array(
    'post_type' => 'blog',
    'posts_per_page' => 3,
    'order' => 'ASC'
));

if ($custom_query_right->have_posts()): ?>
    <div class="row g-5">
        <?php
        while ($custom_query_right->have_posts()): $custom_query_right->the_post(); ?>
            <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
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
                        <a class="text-uppercase" href="<?php the_permalink(); ?>"> Read More<i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
    <?php
    wp_reset_postdata();
else:
    echo "<p class='text-center'>No Blog found</p>";
endif;
?>
</div>
</div>
<!-- Vendor Start -->
 <?php
$custom_query_right = new WP_Query(array(
    'post_type' => 'vendor',
    'posts_per_page' => -1,
    'order' => 'ASC'
));

if ($custom_query_right->have_posts()):
    while ($custom_query_right->have_posts()): $custom_query_right->the_post(); ?>
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5 mb-5">
            <div class="bg-white">
                <div class="owl-carousel vendor-carousel">
                    <img src="<?php echo get_field('vendor_img1'); ?>" alt="">
                    <img src="<?php echo get_field('vendor_img2'); ?>" alt="">
                    <img src="<?php echo get_field('vendor_img3'); ?>" alt="">
                    <img src="<?php echo get_field('vendor_img4'); ?>" alt="">
                    <img src="<?php echo get_field('vendor_img5'); ?>" alt="">
                    <img src="<?php echo get_field('vendor_img6'); ?>" alt="">
                    <img src="<?php echo get_field('vendor_img7'); ?>" alt="">
                    <img src="<?php echo get_field('vendor_img8'); ?>" alt="">
                    <img src="<?php echo get_field('vendor_img9'); ?>" alt="">
                </div>
            </div>
        </div>
    </div>

    <?php
    endwhile;
    wp_reset_postdata();
else:
    echo "<p class='text-center'>No Vendor found</p>";
endif;
?>
    <!-- Blog Start -->
     <?php get_footer();?>