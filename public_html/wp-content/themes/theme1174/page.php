<?php get_header(); ?>

<div id="indent">
	<div class="wrapper">

      <div id="content" class="grid_11">
         <div class="indent">
         <?php if ( have_posts() ) while ( have_posts() ) : the_post(); ?>
            <div id="post-<?php the_ID(); ?>" <?php post_class('page'); ?>>
              <article>
                <h1><?php edit_post_link('<small>Edit this entry</small>','',''); ?><?php the_title(); ?></h1>
                <?php echo '<div class="featured-thumbnail">'; the_post_thumbnail(); echo '</div>'; ?> <!-- loades the post's featured thumbnail, requires Wordpress 3.0+ -->
          
                <div id="page-content">
                  <?php the_content(); ?>
                  <div class="pagination">
                    <?php wp_link_pages('before=<div class="pagination">&after=</div>'); ?>
                  </div><!--.pagination-->
                </div><!--#pageContent -->
              </article>
        
            </div><!--#post-# .post-->
        
        
          <?php endwhile; ?>
        </div>
      </div><!--#content-->
      
      <?php get_sidebar(); ?>

	</div>
</div>

<?php get_footer(); ?>
