<?php
// Template name:features
get_header()?>

<div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px;">
            <div class="row py-5">
                <div class="col-12 pt-lg-5 mt-lg-5 text-center">
                    <h1 class="display-4 text-white animated zoomIn">Features</h1>
                    <a href="" class="h5 text-white">Home</a>
                    <i class="far fa-circle text-white px-2"></i>
                    <a href="" class="h5 text-white">Features</a>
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

 <!-- Features Start -->
<div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <!-- Section Title -->
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
            <h5 class="fw-bold text-primary text-uppercase"><?php echo get_field('sub_title'); ?></h5>
            <h1 class="mb-0"><?php echo get_field('title'); ?></h1>
        </div>

        <div class="row g-5">
            <!-- Left Feature Column -->
            <div class="col-lg-4">
                <div class="row g-5">
                    <?php
                    $custom_query = new WP_Query(array(
                        'post_type' => 'features',
                        'posts_per_page' => 2, // left 2 features
                        'order' => 'ASC'
                    ));
                    if ($custom_query->have_posts()):
                        while ($custom_query->have_posts()): $custom_query->the_post(); ?>
                            <div class="col-12 wow zoomIn" data-wow-delay="0.2s">
                                <div class="bg-primary rounded d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="<?php echo get_field('features_icon'); ?> text-white"></i>
                                </div>
                                <h4><?php echo get_field('features_title'); ?></h4>
                                <p class="mb-0"><?php echo get_field('features_contant'); ?></p>
                            </div>
                        <?php endwhile;
                        wp_reset_postdata();
                    else:
                        echo "No features found";
                    endif;
                    ?>
                </div>
            </div>

            <!-- Center Image -->
            <div class="col-lg-4 wow zoomIn" data-wow-delay="0.9s" style="min-height: 350px;">
                <div class="position-relative h-100">
                    <img class="position-absolute w-100 h-100 rounded wow zoomIn" data-wow-delay="0.1s" src="<?php echo get_template_directory_uri();?>/img/feature.jpg" style="object-fit: cover;">
                </div>
            </div>

            <!-- Right Feature Column -->
            <div class="col-lg-4">
                <div class="row g-5">
                    <?php
                    $custom_query_right = new WP_Query(array(
                        'post_type' => 'features',
                        'posts_per_page' => 2, // right 2 features
                        'offset' => 2, // skip first 2
                        'order' => 'ASC'
                    ));
                    if ($custom_query_right->have_posts()):
                        while ($custom_query_right->have_posts()): $custom_query_right->the_post(); ?>
                            <div class="col-12 wow zoomIn" data-wow-delay="0.4s">
                                <div class="bg-primary rounded d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="<?php echo get_field('features_icon'); ?> text-white"></i>
                                </div>
                                <h4><?php echo get_field('features_title'); ?></h4>
                                <p class="mb-0"><?php echo get_field('features_contant'); ?></p>
                            </div>
                        <?php endwhile;
                        wp_reset_postdata();
                    else:
                        echo "No features found";
                    endif;
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Features End -->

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
     <?php get_footer();?>