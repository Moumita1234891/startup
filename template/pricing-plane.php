<?php
// Template name:Pricing plane
get_header()?>

<div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px;">
            <div class="row py-5">
                <div class="col-12 pt-lg-5 mt-lg-5 text-center">
                    <h1 class="display-4 text-white animated zoomIn">Prices</h1>
                    <a href="" class="h5 text-white">Home</a>
                    <i class="far fa-circle text-white px-2"></i>
                    <a href="" class="h5 text-white">Prices</a>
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
      <!-- Pricing Plan Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-primary text-uppercase"><?php echo get_field('plans_sub_title')?></h5>
                <h1 class="mb-0"><?php echo get_field('plans_title')?></h1>
            </div>
            <div class="row g-0">
                <?php
                    $custom_query_right = new WP_Query(array(
                        'post_type' => 'price',
                        'posts_per_page' => 1, 
                       'order' => 'ASC'
                    ));
                    if ($custom_query_right->have_posts()):
                        while ($custom_query_right->have_posts()): $custom_query_right->the_post(); ?>
   

                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.6s">
                    <div class="bg-light rounded">
                        <div class="border-bottom py-4 px-5 mb-4">
                           
                            <h4 class="text-primary mb-1"><?php echo get_field('basic_plane')?></h4>
                            <small class="text-uppercase"><?php echo get_field('basic_plane_title')?></small>
                        </div>
                        <div class="p-5 pt-0">
                             <h1 class="display-5 mb-3">
                                <small class="align-top" style="font-size: 22px; line-height: 45px;"><?php echo get_field('currency')?>
                            </small><?php echo get_field('amount')?><small
                                    class="align-bottom" style="font-size: 16px; line-height: 40px;"><?php echo get_field('month_years')?>
                                </small>
                            </h1>
                             <div class="d-flex justify-content-between mb-3"><span><?php echo get_field('feature1')?></span><i class="fa fa-check text-primary pt-1"></i></div>
                            <div class="d-flex justify-content-between mb-3"><span><?php echo get_field('feature2')?></span><i class="fa fa-check text-primary pt-1"></i></div>
                            <div class="d-flex justify-content-between mb-3"><span><?php echo get_field('feature3')?></span><i class="fa fa-times text-danger pt-1"></i></div>
                            <div class="d-flex justify-content-between mb-2"><span><?php echo get_field('feature4')?></span><i class="fa fa-times text-danger pt-1"></i></div>
                            <a href="<?php echo get_field('order_button')?>" class="btn btn-primary py-2 px-4 mt-4">Order Now</a>
                        </div>
                    </div>
                </div>
                 <?php
               
                endwhile;
                wp_reset_postdata();
            else:
                echo "<p class='text-center'>No Pricing Plan  found</p>";
            endif;
            ?>
             <?php
                    $custom_query_right = new WP_Query(array(
                        'post_type' => 'price',
                        'posts_per_page' => 1, 
                         'offset' => 1, // skip first 1
                        'order' => 'ASC'
                    ));
                    if ($custom_query_right->have_posts()):
                        while ($custom_query_right->have_posts()): $custom_query_right->the_post(); ?>
   
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
                    <div class="bg-white rounded shadow position-relative" style="z-index: 1;">
                        <div class="border-bottom py-4 px-5 mb-4">
                             <h4 class="text-primary mb-1"><?php echo get_field('basic_plane')?></h4>
                            <small class="text-uppercase"><?php echo get_field('basic_plane_title')?></small>
                        </div>
                        <div class="p-5 pt-0">
                            <h1 class="display-5 mb-3">
                                     <small class="align-top" style="font-size: 22px; line-height: 45px;"><?php echo get_field('currency')?>
                            </small><?php echo get_field('amount')?><small
                                    class="align-bottom" style="font-size: 16px; line-height: 40px;"><?php echo get_field('month_years')?>
                                </small>
                            </h1>
                           
                          <div class="d-flex justify-content-between mb-3"><span><?php echo get_field('feature1')?></span><i class="fa fa-check text-primary pt-1"></i></div>
                            <div class="d-flex justify-content-between mb-3"><span><?php echo get_field('feature2')?></span><i class="fa fa-check text-primary pt-1"></i></div>
                            <div class="d-flex justify-content-between mb-3"><span><?php echo get_field('feature3')?></span><i class="fa fa-check text-primary pt-1"></i></div>
                            <div class="d-flex justify-content-between mb-2"><span><?php echo get_field('feature4')?></span><i class="fa fa-times text-danger pt-1"></i></div>
                            <a href="<?php echo get_field('order_button')?>" class="btn btn-primary py-2 px-4 mt-4">Order Now</a>

                        </div>
                    </div>
                </div>
                 <?php
               
                endwhile;
                wp_reset_postdata();
            else:
                echo "<p class='text-center'>No Pricing Plan  found</p>";
            endif;
            ?>

                 <?php
                    $custom_query_right = new WP_Query(array(
                        'post_type' => 'price',
                        'posts_per_page' => 1, // right 2 features
                         'offset' => 2, // skip first 2
                        'order' => 'ASC'
                    ));
                    if ($custom_query_right->have_posts()):
                        while ($custom_query_right->have_posts()): $custom_query_right->the_post(); ?>
   
                <div class="col-lg-4 wow slideInUp" data-wow-delay="0.9s">
                    <div class="bg-light rounded">
                        <div class="border-bottom py-4 px-5 mb-4">
                             <h4 class="text-primary mb-1"><?php echo get_field('basic_plane')?></h4>
                            <small class="text-uppercase"><?php echo get_field('basic_plane_title')?></small>
                        </div>
                        <div class="p-5 pt-0">
                            <h1 class="display-5 mb-3">
                                     <small class="align-top" style="font-size: 22px; line-height: 45px;"><?php echo get_field('currency')?>
                            </small><?php echo get_field('amount')?><small
                                    class="align-bottom" style="font-size: 16px; line-height: 40px;"><?php echo get_field('month_years')?>
                                </small>
                            </h1>
                              <div class="d-flex justify-content-between mb-3"><span><?php echo get_field('feature1')?></span><i class="fa fa-check text-primary pt-1"></i></div>
                            <div class="d-flex justify-content-between mb-3"><span><?php echo get_field('feature2')?></span><i class="fa fa-check text-primary pt-1"></i></div>
                            <div class="d-flex justify-content-between mb-3"><span><?php echo get_field('feature3')?></span><i class="fa fa-check text-primary pt-1"></i></div>
                            <div class="d-flex justify-content-between mb-2"><span><?php echo get_field('feature4')?></span><i class="fa fa-check text-primary pt-1"></i></div>
                            <a href="<?php echo get_field('order_button')?>" class="btn btn-primary py-2 px-4 mt-4">Order Now</a>
                            
                        </div>
                    </div>
                </div>
                 <?php
               
                endwhile;
                wp_reset_postdata();
            else:
                echo "<p class='text-center'>No Pricing Plan  found</p>";
            endif;
            ?>
            </div>
        </div>
    </div>
    <!-- Pricing Plan End -->
      <!-- Quote Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-7">
                    <div class="section-title position-relative pb-3 mb-5">
                        <h5 class="fw-bold text-primary text-uppercase"><?php echo get_field('quote_sub_title')?></h5>
                        <h1 class="mb-0"><?php echo get_field('quote_title')?></h1>
                    </div>
                    <div class="row gx-3">
                        <div class="col-sm-6 wow zoomIn" data-wow-delay="0.2s">
                            <h5 class="mb-4"><i class="fa fa-reply text-primary me-3"></i>Reply within 24 hours</h5>
                        </div>
                        <div class="col-sm-6 wow zoomIn" data-wow-delay="0.4s">
                            <h5 class="mb-4"><i class="fa fa-phone-alt text-primary me-3"></i>24 hrs telephone support</h5>
                        </div>
                    </div>
                    <p class="mb-4">Eirmod sed tempor lorem ut dolores. Aliquyam sit sadipscing kasd ipsum. Dolor ea et dolore et at sea ea at dolor, justo ipsum duo rebum sea invidunt voluptua. Eos vero eos vero ea et dolore eirmod et. Dolores diam duo invidunt lorem. Elitr ut dolores magna sit. Sea dolore sanctus sed et. Takimata takimata sanctus sed.</p>
                    <div class="d-flex align-items-center mt-2 wow zoomIn" data-wow-delay="0.6s">
                        <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                            <i class="fa fa-phone-alt text-white"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="mb-2">Call to ask any question</h5>
                            <h4 class="text-primary mb-0">+012 345 6789</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="bg-primary rounded h-100 d-flex align-items-center p-5 wow zoomIn" data-wow-delay="0.9s">
                      <?php echo do_shortcode('[contact-form-7 id="e4dddf9" title="Quote"]'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quote End -->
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
    <!-- Vendor End -->
<?php
get_footer();
?>