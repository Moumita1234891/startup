<?php
// Template name: About Us
get_header()?>

  <div class="container-fluid bg-primary py-5 bg-header" style="margin-bottom: 90px;">
            <div class="row py-5">
                <div class="col-12 pt-lg-5 mt-lg-5 text-center">
                    <h1 class="display-4 text-white animated zoomIn">About Us</h1>
                    <a href="" class="h5 text-white">Home</a>
                    <i class="far fa-circle text-white px-2"></i>
                    <a href="" class="h5 text-white">About</a>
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
<?php get_footer()?>
