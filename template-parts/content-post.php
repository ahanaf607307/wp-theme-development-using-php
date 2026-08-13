<?php
/**
 * Template part for displaying posts in a grid
 *
 * @package AhanafThemePro
 */

$categories = get_the_category();
$category_name = ! empty( $categories ) ? $categories[0]->name : 'Uncategorized';
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
    <div class="post-card-thumb">
        <a href="<?php the_permalink(); ?>">
            <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'medium_large' ); ?>
            <?php else : ?>
                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, rgba(99, 102, 241, 0.2), rgba(236, 72, 153, 0.2)); color: var(--primary-color);">
                    <i class="fa-solid fa-newspaper fa-3x"></i>
                </div>
            <?php endif; ?>
        </a>
    </div>

    <div class="post-card-body">
        <div class="post-meta">
            <span class="post-category"><?php echo esc_html( $category_name ); ?></span>
            <span><i class="fa-regular fa-calendar"></i> <?php echo get_the_date(); ?></span>
        </div>

        <h3 class="post-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>

        <div class="post-excerpt">
            <?php echo wp_trim_words( get_the_excerpt(), 18, '...' ); ?>
        </div>

        <div class="post-card-footer">
            <span style="font-size: 0.85rem; color: var(--text-muted);">
                <i class="fa-regular fa-user"></i> <?php the_author(); ?>
            </span>
            <a href="<?php the_permalink(); ?>" class="btn btn-outline btn-sm">
                <?php if ( is_user_logged_in() ) : ?>
                    Read Article <i class="fa-solid fa-arrow-right"></i>
                <?php else : ?>
                    Preview <i class="fa-solid fa-lock" style="color: var(--secondary-color);"></i>
                <?php endif; ?>
            </a>
        </div>
    </div>
</article>
