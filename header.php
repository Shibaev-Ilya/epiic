<?php
/**
 * The header for our theme
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

    <header class="simple_woo__header <?php echo is_front_page() ? 'no-border' : '' ?>">
        <?php
        /**
         * Functions hooked into simple_woo_header
         *
         * @hooked simple_woo_container            - 0
         * @hooked simple_woo_logo                 - 10
         * @hooked simple_woo_header_nav           - 20
         * @hooked simple_woo_header_phone         - 30
         * @hooked simple_woo_header_cta_button    - 40
         * @hooked simple_woo_container_close      - 50
         */
        do_action('simple_woo_header');
        ?>
    </header>

    <?php
    /**
     * Functions hooked in to simple_woo_before_content
     *
     * @hooked simple_woo_container - 10
     * @hooked simple_woo_breadcrumbs - 20
     * @hooked simple_woo_page_title - 30
     * @hooked simple_woo_container_close - 40
     */
    do_action('simple_woo_before_content');
