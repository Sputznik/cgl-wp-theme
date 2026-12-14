<?php

    /*  CONSTANTS */
    if( !defined( 'CGL_WP_THEME_VERSION' ) ) {
        define( 'CGL_WP_THEME_VERSION', time() );
    }
    
    if( !defined( 'CGL_THEME_URI' ) ) {
        define( 'CGL_THEME_URI', get_stylesheet_directory_uri() );
    }
    
    if( !defined( 'CGL_THEME_PATH' ) ) {
        define( 'CGL_THEME_PATH', get_stylesheet_directory() );
    }

    $inc_files = array(
        'lib/class-cgl-theme.php',
        'lib/cgl-orbit-cf.php',
        'lib/cgl-category-cf.php',
        'lib/shortcodes/cgl-filters.php',
    );

    foreach ($inc_files as $inc_file) {
        require_once $inc_file;
    }