<?php
/**
 * The template for displaying all single posts
 *
 * @package taehos-light-core
 */

get_header();
?>

<main id="primary" class="site-main">
    <?php
    while ( have_posts() ) :
        the_post();

        get_template_part( 'template-parts/content', get_post_type() );

        // 작성자 프로필 카드 (Author Bio Box - Customizer On/Off 옵션 연동)
        if ( 'post' === get_post_type() && get_theme_mod( 'show_author_profile', true ) ) :
            $author_id          = get_the_author_meta( 'ID' );
            $author_name        = get_the_author();
            $author_description = get_the_author_meta( 'description' );
            $profile_url        = home_url( '/taeho-profile/' );
            if ( empty( $author_description ) ) {
                $author_description = esc_html__( 'IT 인프라, 정보보안 및 일상의 유익한 정보를 기록하는 블로그입니다.', 'taehos-light-core' );
            }
            ?>
            <section class="author-bio-box">
                <div class="author-avatar">
                    <a href="<?php echo esc_url( $profile_url ); ?>" title="<?php echo esc_attr( $author_name ); ?> 프로필 보기">
                        <?php echo get_avatar( $author_id, 80, '', esc_attr( $author_name ) ); ?>
                    </a>
                </div>
                <div class="author-info">
                    <div class="author-header">
                        <h3 class="author-name">
                            <a href="<?php echo esc_url( $profile_url ); ?>"><?php echo esc_html( $author_name ); ?></a>
                        </h3>
                        <span class="author-badge"><?php esc_html_e( '블로그 운영자', 'taehos-light-core' ); ?></span>
                        <a href="<?php echo esc_url( $profile_url ); ?>" class="author-profile-btn"><?php esc_html_e( '프로필 보기', 'taehos-light-core' ); ?></a>
                    </div>
                    <div class="author-desc">
                        <?php echo wp_kses_post( $author_description ); ?>
                    </div>
                </div>
            </section>
            <?php
        endif;

        // 이전 글 / 다음 글 카드 네비게이션
        the_post_navigation(
            array(
                'prev_text' => '<span class="nav-subtitle">' . esc_html__( '이전 글', 'taehos-light-core' ) . '</span> <span class="nav-title">%title</span>',
                'next_text' => '<span class="nav-subtitle">' . esc_html__( '다음 글', 'taehos-light-core' ) . '</span> <span class="nav-title">%title</span>',
            )
        );

        // If comments are open or we have at least one comment, load up the comment template.
        if ( comments_open() || get_comments_number() ) :
            comments_template();
        endif;

    endwhile; // End of the loop.
    ?>
</main>

<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
<aside id="secondary" class="widget-area">
    <?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
<?php endif; ?>

<?php
get_footer();
