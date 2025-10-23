<?php
// Menus 
function Menus(){
    register_nav_menus(
        array(
            
            'footer-menu' => 'Footer menu',
            'footer-part-2-menu' => 'footer-part-2-menu',
            'header-menu' => 'header menu',
        )
    );
}
add_action('init','Menus');



//footer signup
function footer(){
    $labels = array('name' => 'footer');
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt', 'comments'),
       'menu_icon'   =>   'dashicons-pressthis',
    );
    register_post_type('footer',$args);
}
add_action('init', 'footer');

// slider
function slider(){
    $labels = array('name' => 'slider');
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt', 'comments'),
       'menu_icon'   =>   'dashicons-pressthis',
    );
    register_post_type('slider',$args);
}
add_action('init', 'slider');


// about
function about(){
    $labels = array('name' => 'about');
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt', 'comments'),
       'menu_icon'   =>   'dashicons-pressthis',
    );
    register_post_type('about',$args);
}
add_action('init', 'about');


// Features
function Features(){
    $labels = array('name' => 'features');
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt', 'comments'),
       'menu_icon'   =>   'dashicons-pressthis',
    );
    register_post_type('features',$args);
}
add_action('init', 'Features');


// Features
function Service(){
    $labels = array('name' => 'Service');
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt', 'comments'),
       'menu_icon'   =>   'dashicons-pressthis',
    );
    register_post_type('Service',$args);
}
add_action('init', 'Service');

// price
function price(){
    $labels = array('name' => 'price');
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt', 'comments'),
       'menu_icon'   =>   'dashicons-pressthis',
    );
    register_post_type('price',$args);
}
add_action('init', 'price');

// Team
function team(){
    $labels = array('name' => 'team');
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt', 'comments'),
       'menu_icon'   =>   'dashicons-pressthis',
        'public' => true,         
    'has_archive' => true,  
    );
    register_post_type('team',$args);
}
add_action('init', 'team');



// blog
function blog(){
    $labels = array('name' => 'blog');
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt', 'comments'),
       'menu_icon'   =>   'dashicons-pressthis',
        'public' => true,         
    'has_archive' => true,  
    );
    register_post_type('blog',$args);
}
add_action('init', 'blog');

// Team
function vendor(){
    $labels = array('name' => 'vendor');
    $args = array(
        'labels'      => $labels,
        'public'      => true,
        'supports'    => array('title', 'editor', 'thumbnail', 'excerpt', 'comments'),
       'menu_icon'   =>   'dashicons-pressthis',
        'public' => true,         
    'has_archive' => true,  
    );
    register_post_type('vendor',$args);
}
add_action('init', 'vendor');
?>