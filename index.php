<?php get_header(); ?>

<main>
    <!-- HERO / BANNER (Improved) -->
    <div class="banner-container">
        <section class="banner">
            <div id="bannerSlider" class="banner-slider">
                <?php $banner = new WP_Query(['posts_per_page' => 5, 'ignore_sticky_posts' => 1]);
                $bIndex = 0;
                if ($banner->have_posts()) : while ($banner->have_posts()) : $banner->the_post(); $bIndex++; ?>
                    <article class="banner-slide<?php echo $bIndex===1 ? ' active' : ''; ?>">
                        <div class="banner-aside">
                            <div class="banner-title-wrap">
                                <h2 class="banner-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                            </div>
                            <div class="banner-meta">
                                <?php echo onespace_render_post_meta(get_the_ID(), [
                                    'show_author'=>true,
                                    'show_date'=>true,
                                    'show_updated'=>false,
                                    'show_views'=>false,
                                    'show_read'=>false,
                                    'show_comments'=>false
                                ]); ?>
                            </div>
                        </div>
                        <div class="banner-media">
                            <?php if (has_post_thumbnail()) { the_post_thumbnail('hero-large'); } ?>
                        </div>
                    </article>
                <?php endwhile; wp_reset_postdata(); endif; ?>
            </div>
            <button class="banner-arrow prev" aria-label="Previous"></button>
            <button class="banner-arrow next" aria-label="Next"></button>
        </section>
    </div>

    <div class="content-container">
        <div class="content-grid">
        <!-- POSTS GRID -->
        <section class="posts-grid">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <article <?php post_class('post-card'); ?>>
                    <a class="card-media" href="<?php the_permalink(); ?>">
                        <?php if (has_post_thumbnail()) { the_post_thumbnail('card-thumb'); } ?>
                    </a>
                    <div class="card-body">
                        <h3 class="card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <div class="card-meta">
                            <?php echo onespace_render_post_meta(get_the_ID(), ['show_author'=>false,'show_date'=>true,'show_updated'=>false,'show_views'=>true,'show_read'=>true,'show_comments'=>true]); ?>
                        </div>
                        <p class="card-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 24); ?></p>
                        <a class="card-read" href="<?php the_permalink(); ?>">Read More…</a>
                    </div>
                </article>
            <?php endwhile; else: ?>
                <p>No posts found.</p>
            <?php endif; ?>
        </section>

        <!-- RIGHT SIDEBAR -->
        <aside class="sidebar">
            <?php if (is_active_sidebar('primary-sidebar')) { dynamic_sidebar('primary-sidebar'); } ?>

            <section class="widget widget_recent_posts">
                <h3 class="widget-title">Recent Posts</h3>
                <ul class="widget-list">
                    <?php
                    $rp = new WP_Query(['posts_per_page' => 5]);
                    while ($rp->have_posts()) : $rp->the_post(); ?>
                        <li>
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('thumbnail'); ?>
                            <?php endif; ?>
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </li>
                    <?php endwhile; wp_reset_postdata(); ?>
                </ul>
            </section>

            <section class="widget widget_recent_comments">
                <h3 class="widget-title">Recent Comments</h3>
                <ul class="widget-list">
                    <?php
                    $comments = get_comments(['number' => 5, 'status' => 'approve']);
                    foreach ($comments as $c) {
                        $avatar = get_avatar($c, 40, '', '', ['class' => 'comment-author-avatar']);
                        echo '<li>';
                        echo $avatar;
                        echo '<div class="comment-content">';
                        echo '<div class="comment-author">' . esc_html(get_comment_author($c)) . '</div>';
                        echo '<a href="' . esc_url(get_comment_link($c)) . '">' . get_the_title($c->comment_post_ID) . '</a>';
                        echo '</div>';
                        echo '</li>';
                    }
                    ?>
                </ul>
            </section>

            <section class="widget widget_categories">
                <h3 class="widget-title">Categories</h3>
                <ul class="widget-list">
                    <?php wp_list_categories(['title_li' => '', 'show_count' => true]); ?>
                </ul>
            </section>
        </aside>
        </div>
    </div>
</main>

<?php get_footer(); ?>
