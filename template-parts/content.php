<?php
/**
 * Template part for displaying posts
 *
 * @package taehos-light-core
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <header class="entry-header">
        <?php
        if ( is_singular() ) :
            the_title( '<h1 class="entry-title">', '</h1>' );
        else :
            the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
        endif;

        if ( 'post' === get_post_type() ) :
            ?>
            <div class="entry-meta" style="margin-bottom: 1.2em; color: #666; font-size: 0.9em; display: flex; flex-wrap: wrap; align-items: center; gap: 4px;">
                <?php
                $categories = get_the_category();
                if ( ! empty( $categories ) ) {
                    foreach ( $categories as $category ) {
                        echo '<a href="' . esc_url( get_category_link( $category->term_id ) ) . '" class="cat-chip">' . esc_html( $category->name ) . '</a>';
                    }
                    echo '<span class="meta-sep" style="margin: 0 4px; color: #cbd5e1;">|</span>';
                }
                echo '<span>최초 작성일 : ' . esc_html( get_the_date( 'Y-m-d' ) ) . '</span>';
                if ( get_theme_mod( 'show_modified_date', true ) ) {
                    echo '<span class="meta-sep" style="margin: 0 4px; color: #cbd5e1;">|</span>';
                    echo '<span>마지막 수정일 : ' . esc_html( get_the_modified_date( 'Y-m-d' ) ) . '</span>';
                }
                ?>
            </div>
            <?php
        endif;
        ?>
    </header>

    <?php if ( has_post_thumbnail() ) : ?>
        <div class="post-thumbnail">
            <?php the_post_thumbnail(); ?>
        </div>
    <?php endif; ?>

    <div class="entry-content">
        <?php
        the_content();
        ?>
    </div>
</article>
