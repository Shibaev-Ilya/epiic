<?php
/**
 * The template for displaying the footer
 */

?>

<?php do_action( 'simple_woo_before_footer' ); ?>

<footer class="simple_woo__footer">
    <?php

    /**
     * Functions hooked in to simple_woo_footer action
     *
     * @hooked simple_woo_container        - 0
     * @hooked simple_woo_footer_info      - 20
     * @hooked simple_woo_container_close  - 50
     */
    do_action( 'simple_woo_footer' );

    ?>
</footer>

<?php do_action( 'simple_woo_after_footer' ); ?>

<?php wp_footer(); ?>

</body>
</html>
