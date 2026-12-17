<!DOCTYPE html>
<!-- WP-funktion för att ladda in språk -->
<html <?php language_attributes(); ?>> <!-- -->

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <a class="skip-link" href="#main-content">Hoppa till huvudinnehåll</a>

    <header class="site-header">
        <div class="container header-inner">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo" aria-label="<?php bloginfo('name'); ?> – Startsida">
                <svg width="32" height="32" viewBox="0 0 64 64" fill="none" aria-hidden="true">
                    <circle cx="32" cy="32" r="28" stroke="#7FB3C8" stroke-width="2.5" />
                    <path d="M12 32 A20 20 0 0 1 52 32 Z" fill="#D99B52" />
                    <path d="M8 41 Q20 33 32 41 T56 41" stroke="#7FB3C8" stroke-width="2.5" fill="none" />
                </svg>
                <span><?php bloginfo('name'); ?></span>
            </a>

            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
                Meny ☰
            </button>

            <nav id="primary-navigation" class="main-nav" aria-label="Huvudmeny">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'fallback_cb'    => false,
                ));
                ?>
            </nav>

            <a href="<?php echo esc_url(home_url('/bokning')); ?>" class="btn btn-primary header-cta">
                Boka tid
            </a>
        </div>
    </header>

    <main id="main-content">