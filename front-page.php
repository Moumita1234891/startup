<?php
get_header();
?>
<?php
$custom_query = new WP_Query(array(
    'post_type' => 'slider',
    'posts_per_page' => -1,
    'order' => 'ASC'
));

if($custom_query->have_posts()): ?>
<div id="header-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-inner">
        <?php 
        $i = 0; // for active class
        while($custom_query->have_posts()): $custom_query->the_post(); 
        ?>
        <div class="carousel-item <?php if($i==0) echo 'active'; ?>">
            <img src="<?php echo get_field('slider_img'); ?>" alt="Image" class="w-100">
            <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                <div class="p-3" style="max-width: 900px;">
                    <h5 class="text-white text-uppercase mb-3 animated slideInDown"><?php echo get_field('sub_title'); ?></h5>
                    <h1 class="display-1 text-white mb-md-4 animated zoomIn"><?php echo get_field('title'); ?></h1>
                    <a href="<?php echo get_field('free_quote'); ?>" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Free Quote</a>
                    <a href="<?php echo get_field('contact'); ?>" class="btn btn-outline-light py-md-3 px-md-5 animated slideInRight">Contact</a>
                </div>
            </div>
        </div>
        <?php $i++; endwhile; ?>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#header-carousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>
<?php
wp_reset_postdata();
else:
    echo "<p>No found</p>";
endif;
?>
    <!-- Navbar & Carousel End -->


<!-- Full Screen Search Start -->
    <div class="modal fade" id="searchModal" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content" style="background: rgba(9, 30, 62, .7);">
                <div class="modal-header border-0">
                    <button type="button" class="btn bg-white btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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

 <!-- Facts Start -->
    <div class="container-fluid facts py-5 pt-lg-0">
        <div class="container py-5 pt-lg-0">
            <div class="row gx-0">
                <div class="col-lg-4 wow zoomIn" data-wow-delay="0.1s">
                    <div class="bg-primary shadow d-flex align-items-center justify-content-center p-4" style="height: 150px;">
                        <div class="bg-white d-flex align-items-center justify-content-center rounded mb-2" style="width: 60px; height: 60px;">
                            <i class="fa fa-users text-primary"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="text-white mb-0">Happy Clients</h5>
                            <h1 class="text-white mb-0" data-toggle="counter-up"><?php echo get_field('happy_clients_count')?></h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow zoomIn" data-wow-delay="0.3s">
                    <div class="bg-light shadow d-flex align-items-center justify-content-center p-4" style="height: 150px;">
                        <div class="bg-primary d-flex align-items-center justify-content-center rounded mb-2" style="width: 60px; height: 60px;">
                            <i class="fa fa-check text-white"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="text-primary mb-0">Projects Done</h5>
                            <h1 class="mb-0" data-toggle="counter-up"><?php echo get_field('projects_done_number')?></h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow zoomIn" data-wow-delay="0.6s">
                    <div class="bg-primary shadow d-flex align-items-center justify-content-center p-4" style="height: 150px;">
                        <div class="bg-white d-flex align-items-center justify-content-center rounded mb-2" style="width: 60px; height: 60px;">
                            <i class="fa fa-award text-primary"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="text-white mb-0">Win Awards</h5>
                            <h1 class="text-white mb-0" data-toggle="counter-up"><?php echo get_field('win_awards_count')?></h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Facts Start -->
<!-- About Start -->
  <?php
        $custom_query = new WP_Query(array(
            'post_type' => 'about',
            'posts_per_page' => 1,
            'order' => 'ASC'
        ));
        if($custom_query->have_posts()):
            while($custom_query->have_posts()): $custom_query->the_post(); ?>


    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-7">
                    <div class="section-title position-relative pb-3 mb-5">
                        <h5 class="fw-bold text-primary text-uppercase"><?php echo get_field('sub_title')?></h5>
                          <h1 class="mb-0"><?php echo get_field('title')?></h1>
                    </div>
                 <p class="mb-4"><?php echo get_field('constant')?></p>
                    <div class="row g-0 mb-3">
                        <div class="col-sm-6 wow zoomIn" data-wow-delay="0.2s">
                        </div>
                        <div class="col-sm-6 wow zoomIn" data-wow-delay="0.4s">
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-4 wow fadeIn" data-wow-delay="0.6s">
                        <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                             <i class="<?php echo get_field('icons')?>"></i>
                        </div>
                        <div class="ps-4">
                             <h5 class="mb-2"><?php echo get_field('call')?></h5>
                             <h4 class="text-primary mb-0"><?php echo get_field('call_number')?></h4>
                        </div>
                    </div>
                     <a href="<?php echo get_field('button')?>" class="btn btn-primary py-3 px-5 mt-3 wow zoomIn" data-wow-delay="0.9s">Request A Quote</a>
                </div>
                <div class="col-lg-5" style="min-height: 500px;">
                    <div class="position-relative h-100">
                       
                         <img class="position-absolute w-100 h-100 rounded wow zoomIn" data-wow-delay="0.9s" src="<?php echo get_field('aboutus_img')?>" style="object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
    </div>
       <?php endwhile;
            wp_reset_postdata();
        else:
            echo "No found";
        endif;
        ?>
    <!-- About End -->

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

 <!-- Service Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container py-5">
        <!-- Section Title -->
        <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
            <h5 class="fw-bold text-primary text-uppercase"><?php echo get_field('services_sub_title'); ?></h5>
            <h1 class="mb-0"><?php echo get_field('services_title'); ?></h1>
        </div>
<!-- Row wrapper should be outside the loop -->
        <div class="row g-5">
            <?php
            $custom_query_right = new WP_Query(array(
                'post_type' => 'Service',
                'posts_per_page' => 5,
                'order' => 'ASC'
            ));
             if ($custom_query_right->have_posts()):
                while ($custom_query_right->have_posts()): $custom_query_right->the_post(); ?>
                    <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="0.3s">
                        <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                            <div class="service-icon">
                                <i class="<?php echo get_field('service_icon'); ?> text-white"></i>
                            </div>
                            <h4 class="mb-3"><?php echo get_field('service_title'); ?></h4>
                            <p class="m-0 mb-5"><?php echo get_field('service_contant'); ?></p>
                            <a class="btn btn-lg btn-primary rounded" href="">
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                <?php
               
                endwhile;
                wp_reset_postdata();
            else:
                echo "<p class='text-center'>No services found</p>";
            endif;
            ?>

            <!-- Optional Static Last Box (Like Call Us for Quote) -->
            <div class="col-lg-4 col-md-6 wow zoomIn" data-wow-delay="<?php echo $delay; ?>s">
                <div class="position-relative bg-primary rounded h-100 d-flex flex-column align-items-center justify-content-center text-center p-5">
                    <h3 class="text-white mb-3">Call Us For Quote</h3>
                    <p class="text-white mb-3">Clita ipsum magna kasd rebum at ipsum amet dolor justo dolor est magna stet eirmod</p>
                    <h2 class="text-white mb-0">+012 345 6789</h2>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Service End -->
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

    <!-- Testimonial Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="section-title text-center position-relative pb-3 mb-4 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-primary text-uppercase"><?php echo get_field('comments_sub_title')?></h5>
                <h1 class="mb-0"><?php echo get_field('comments_title')?></h1>
            </div>
            <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.6s">
                <div class="testimonial-item bg-light my-4">
                    <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">
                        <img class="img-fluid rounded" src="<?php echo get_template_directory_uri();?>/img/testimonial-1.jpg" style="width: 60px; height: 60px;" >
                        <div class="ps-4">
                            <h4 class="text-primary mb-1">Client Name</h4>
                            <small class="text-uppercase">Profession</small>
                        </div>
                    </div>
                    <div class="pt-4 pb-5 px-5">
                        Dolor et eos labore, stet justo sed est sed. Diam sed sed dolor stet amet eirmod eos labore diam
                    </div>
                </div>
                <div class="testimonial-item bg-light my-4">
                    <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">
                        <img class="img-fluid rounded" src="<?php echo get_template_directory_uri();?>/img/testimonial-2.jpg" style="width: 60px; height: 60px;" >
                        <div class="ps-4">
                            <h4 class="text-primary mb-1">Client Name</h4>
                            <small class="text-uppercase">Profession</small>
                        </div>
                    </div>
                    <div class="pt-4 pb-5 px-5">
                        Dolor et eos labore, stet justo sed est sed. Diam sed sed dolor stet amet eirmod eos labore diam
                    </div>
                </div>
                <div class="testimonial-item bg-light my-4">
                    <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">
                        <img class="img-fluid rounded" src="<?php echo get_template_directory_uri();?>/img/testimonial-3.jpg" style="width: 60px; height: 60px;" >
                        <div class="ps-4">
                            <h4 class="text-primary mb-1">Client Name</h4>
                            <small class="text-uppercase">Profession</small>
                        </div>
                    </div>
                    <div class="pt-4 pb-5 px-5">
                        Dolor et eos labore, stet justo sed est sed. Diam sed sed dolor stet amet eirmod eos labore diam
                    </div>
                </div>
                <div class="testimonial-item bg-light my-4">
                    <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">
                        <img class="img-fluid rounded" src="<?php echo get_template_directory_uri();?>/img/testimonial-4.jpg" style="width: 60px; height: 60px;" >
                        <div class="ps-4">
                            <h4 class="text-primary mb-1">Client Name</h4>
                            <small class="text-uppercase">Profession</small>
                        </div>
                    </div>
                    <div class="pt-4 pb-5 px-5">
                        Dolor et eos labore, stet justo sed est sed. Diam sed sed dolor stet amet eirmod eos labore diam
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End -->

    <!-- Team Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-primary text-uppercase"><?php echo get_field('team_sub_title')?></h5>
                <h1 class="mb-0"><?php echo get_field('team_title')?></h1>
            </div>

       <div class="row g-5">
<?php
$custom_query_right = new WP_Query(array(
    'post_type' => 'team',
    'posts_per_page' => 3,
    'order' => 'ASC'
));

if ($custom_query_right->have_posts()):
    while ($custom_query_right->have_posts()): $custom_query_right->the_post(); ?>
    
    <div class="col-lg-4 wow slideInUp" data-wow-delay="0.3s">
        <div class="team-item bg-light rounded overflow-hidden">
            <div class="team-img position-relative overflow-hidden">
              
                <img class="img-fluid w-100" src="<?php echo get_field('image_of_team_member'); ?>" alt="<?php the_title(); ?>">
            
                <div class="team-social">
                    <a class="btn btn-lg btn-primary btn-lg-square rounded" href=""><i class="fab fa-twitter fw-normal"></i></a>
                    <a class="btn btn-lg btn-primary btn-lg-square rounded" href=""><i class="fab fa-facebook-f fw-normal"></i></a>
                    <a class="btn btn-lg btn-primary btn-lg-square rounded" href=""><i class="fab fa-instagram fw-normal"></i></a>
                    <a class="btn btn-lg btn-primary btn-lg-square rounded" href=""><i class="fab fa-linkedin-in fw-normal"></i></a>
                </div>
            </div>
            <div class="text-center py-4">
                <h4 class="text-primary"><?php echo get_field('name'); ?></h4>
                  <a href="<?php the_permalink(); ?>"> <!-- LINK to single-team.php -->
                <p class="text-uppercase m-0"><?php echo get_field('designation'); ?></p>
                </a>
            </div>
        </div>
    </div>

<?php
    endwhile;
    wp_reset_postdata();
else:
    echo "<p class='text-center'>No Team Member found</p>";
endif;
?>
</div>
</div>
</div>
    
    <!-- Team End -->
<!-- Blog Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-primary text-uppercase"><?php echo get_field('blog_sub_title'); ?></h5>
                <h1 class="mb-0"><?php echo get_field('blog_titles'); ?></h1>
            </div>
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
    <!-- Blog Start -->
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