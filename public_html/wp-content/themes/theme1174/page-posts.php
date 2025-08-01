<?php
/*
 * Template Name: All posts
 */

get_header(); ?>
	
<div id="indent">
	<div class="wrapper">

	<div id="content" class="grid_11">
		<div class="indent">
      
		<?php $wp_query = new WP_Query('post_type=post&posts_per_page=10&paged='.$paged ); ?>
      <?php $posts_counter = 0; ?>
         <?php while ($wp_query->have_posts()) :$wp_query->the_post(); $posts_counter++; ?>
            <h2><strong>Written on <?php the_time('F j, Y'); ?> at <?php the_time() ?>, by <?php the_author_posts_link() ?></strong><a href="<?php the_permalink() ?>" title="<?php the_title(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>
        
            <div class="post-excerpt">
              <p><?php $excerpt = get_the_excerpt(); echo my_string_limit_words($excerpt,40);?></p>
            </div><!--.post-excerpt-->
            
            <div class="post-meta">
              <p>
                <?php comments_popup_link('No Comments', '1 Comment', '% Comments'); ?>
                <br />
                Categories: <?php the_category(', ') ?>
                <br />
                <?php if (the_tags('Tags: ', ', ', ' ')); ?>
              </p>
            </div><!--.postMeta-->
         <?php endwhile; ?>
        
      <nav class="oldernewer">
        <div class="older">
            <?php next_posts_link('&laquo; Older Entries') ?>
        </div><!--.older-->
        <div class="newer">
            <?php previous_posts_link('Newer Entries &raquo;') ?>
        </div><!--.newer-->
      </nav><!--.oldernewer-->
      
    </div>

	</div><!--#content-->
      
      <?php get_sidebar(); ?>

	</div>
</div>

<?php get_footer(); ?>