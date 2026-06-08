<?php
/**
 * 404 错误页面模板
 * @package InternationalBusinessPro
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto text-center">
            <div style="padding: 60px 0">
                <h1 style="font-size: 120px; font-weight: 700; color: var(--primary-color); margin: 0">404</h1>
                <h2 style="font-size: 48px; margin-top: 20px; color: var(--link-color)">
                    <?php esc_html_e( 'Page Not Found', 'international-business-pro' ); ?>
                </h2>
                <p style="font-size: 18px; color: #666; max-width: 500px; margin: 0 auto 30px">
                    <?php esc_html_e( 'Sorry, the page you are looking for does not exist. It might have been removed, or you might have mistyped the URL.', 'international-business-pro' ); ?>
                </p>

                <div class="my-4">
                    <?php get_search_form(); ?>
                </div>

                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary">
                    <?php esc_html_e( 'Back to Home', 'international-business-pro' ); ?>
                </a>

                <div class="mt-5">
                    <h3><?php esc_html_e( 'Recent Posts', 'international-business-pro' ); ?></h3>
                    <ul class="list-unstyled">
                        <?php
                        $recent_posts = wp_get_recent_posts( array(
                            'numberposts' => 5,
                            'post_status' => 'publish',
                        ) );
                        foreach ( $recent_posts as $post ) {
                            echo '<li><a href="' . esc_url( get_permalink( $post['ID'] ) ) . '">' . esc_html( $post['post_title'] ) . '</a></li>';
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_footer();
