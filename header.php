<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="navbar">

     <!-- LEFT → LOGO -->
    <div class="nav-logo">
        <a href="<?php echo home_url(); ?>">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="logo">
        </a>
    </div>

    <!-- CENTER MENU (desktop) -->
    <nav id="primaryNav" class="nav-menu">
        <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container' => false,
                'menu_class' => 'menu-items'
            ]);
        ?>
    </nav>
 
    <!-- RIGHT → SEARCH + THEME TOGGLE + HAMBURGER -->
    <div class="nav-right">

        <div class="search-area">
            <img id="searchIcon"
                 src="<?php echo get_template_directory_uri(); ?>/assets/images/search.png"
                 alt="search"
                 role="button"
                 aria-controls="searchWrap"
                 aria-expanded="false"
                 tabindex="0">
            <div id="searchWrap" class="search-wrap" aria-hidden="true">
                <form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url('/') ); ?>">
                    <input type="search" id="searchInput" class="search-field" placeholder="Search…" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" />
                    <button type="submit" class="search-submit" aria-label="Search"></button>
                </form>
            </div>
        </div>

        <img id="themeToggle" 
             src="<?php echo get_template_directory_uri(); ?>/assets/images/light-bulb.png" 
             alt="theme">

        <div id="hamburger" class="hamburger" aria-controls="primaryNav" aria-expanded="false" aria-label="Toggle menu">
            <span></span>
            <span></span>
            <span></span>
        </div>

    </div>

</header>
