<?php
add_action('after_setup_theme',function(){add_theme_support('title-tag');add_theme_support('post-thumbnails');});
add_action('wp_enqueue_scripts',function(){wp_enqueue_style('globalbridge',get_stylesheet_uri(),[], '0.1.0');});
add_action('init',function(){register_post_type('programme',['label'=>'Programmes','public'=>true,'has_archive'=>true,'show_in_rest'=>true,'supports'=>['title','editor','thumbnail']]);});
add_filter('pll_get_post_types',function($types){$types['programme']='programme';return $types;});
