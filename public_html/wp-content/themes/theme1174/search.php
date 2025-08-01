<?php get_header(); ?>

<div id="indent">
	<div class="wrapper">

<div id="content" class="search grid_11">
	<div class="indent">
    <h1><?php the_search_query(); ?></h1>
		<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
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
  
    <?php endwhile; else: ?>
      <div class="no-results">
        <h2>No Results</h2>
        <p>Please feel free try again!</p>
        <?php get_search_form(); ?> <!-- outputs the default Wordpress search form-->
      </div><!--noResults-->
    <?php endif; ?>
  
    <nav class="oldernewer">
      <div class="older">
          <?php next_posts_link('&laquo; Older Entries') ?>
      </div><!--.older-->
      <div class="newer">
          <?php previous_posts_link('Newer Entries &raquo;') ?>
      </div><!--.older-->
    </nav><!--.oldernewer-->
  </div>
</div><!-- #content -->
<?php get_sidebar(); ?>

	</div>
</div>

<?php get_footer(); ?>
