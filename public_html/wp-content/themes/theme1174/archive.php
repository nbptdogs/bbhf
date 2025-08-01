<?php get_header(); ?>

<div id="indent">
	<div class="wrapper">

<div id="content" class="grid_11">
	<div class="indent">
    <h1>
			<?php if ( is_day() ) : ?> <!-- if the daily archive is loaded -->
        <?php printf( __( 'Daily Archives: <span>%s</span>' ), get_the_date() ); ?>
      <?php elseif ( is_month() ) : ?> <!-- if the montly archive is loaded -->
        <?php printf( __( 'Monthly Archives: <span>%s</span>' ), get_the_date('F Y') ); ?>
      <?php elseif ( is_year() ) : ?> <!-- if the yearly archive is loaded -->
        <?php printf( __( 'Yearly Archives: <span>%s</span>' ), get_the_date('Y') ); ?>
      <?php else : ?> <!-- if anything else is loaded, ex. if the tags or categories template is missing this page will load -->
        Blog Archives
      <?php endif; ?>
    </h1>
  
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
      <h2><strong>Written on <?php the_time('F j, Y'); ?> at <?php the_time() ?>, by <?php the_author_posts_link() ?></strong><a href="<?php the_permalink() ?>" title="<?php the_title(); ?>" rel="bookmark"><?php the_title(); ?></a></h2>
      <div class="post-excerpt">
        <p><?php $excerpt = get_the_excerpt(); echo my_string_limit_words($excerpt,40);?></p>
      </div>
      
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
        <p><strong>There has been an error.</strong></p>
        <p>We apologize for any inconvenience, please <a href="<?php bloginfo('url'); ?>/" title="<?php bloginfo('description'); ?>">return to the home page</a> or use the search form below.</p>
        <?php get_search_form(); ?> <!-- outputs the default Wordpress search form-->
      </div><!--noResults-->
    <?php endif; ?>
      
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
