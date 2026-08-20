<?php

/**
 * Server-side rendering for the Recent block.
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Block default content.
 * @var WP_Block $block      Block instance.
 */

$posts_to_show          = isset($attributes['postsToShow']) ? $attributes['postsToShow'] : 6;
$order                  = isset($attributes['order']) ? $attributes['order'] : 'desc';
$order_by               = isset($attributes['orderBy']) ? $attributes['orderBy'] : 'date';
$display_featured_image = isset($attributes['displayFeaturedImage']) ? $attributes['displayFeaturedImage'] : true;
$display_portfolio_categories = isset($attributes['displayCategories']) ? $attributes['displayCategories'] : true;

$query_args = array(
    'post_type'      => 'portfolio',
    'posts_per_page' => $posts_to_show,
    'order'          => strtoupper($order),
    'orderby'        => $order_by,
    'post_status'    => 'publish',
);

$portfolio_query = new WP_Query($query_args);
?>

<div class="wp-block-theme-blocks-recent-projects">
    <?php if ($portfolio_query->have_posts()) : ?>
        <ul class="wp-block-theme-blocks-recent-projects__list">
            <?php while ($portfolio_query->have_posts()) : $portfolio_query->the_post(); ?>
                <li class="wp-block-theme-blocks-recent-projects__item">
                    <a class="wp-block-theme-blocks-recent-projects__link" href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail('large', array('class' => 'wp-block-theme-blocks-recent-projects__image')); ?>
                    </a>
                    <div class="wp-block-theme-blocks-recent-projects__content">
                        <h3 class="wp-block-theme-blocks-recent-projects__title">
                            <?php the_title(); ?>
                        </h3>
                        <?php if ($display_portfolio_categories) : ?>
                            <?php
                            $categories_list = get_the_term_list(get_the_ID(), 'portfolio_category', '');
                            ?>
                            <?php if (! empty($categories_list) && ! is_wp_error($categories_list)) : ?>
                                <div class="wp-block-theme-blocks-recent-projects__categories">
                                    <?php echo $categories_list; ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endwhile; ?>
        </ul>
        <?php wp_reset_postdata(); ?>
    <?php else : ?>
        <p><?php esc_html_e('No portfolio items found.', 'recent-projects'); ?></p>
    <?php endif; ?>
</div>