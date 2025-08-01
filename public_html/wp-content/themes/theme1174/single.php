<?php get_header(); ?>

<div id="indent">
	<div class="wrapper">

      <div id="content" class="grid_11">
         <div class="indent">
          <?php if ( have_posts() ) while ( have_posts() ) : the_post(); ?>
            <div id="post-<?php the_ID(); ?>" <?php post_class('post'); ?>>
              <article>
                <h1><?php edit_post_link('<small>Edit this entry</small>','',''); ?><?php the_title(); ?></h1>
        
                <div id="post-content">
                  <?php the_content(); ?>
                  <div class="pagination">
                    <?php wp_link_pages('before=<div class="pagination">&after=</div>'); ?>
                  </div><!--.pagination-->
                </div><!--#post-content-->
              </article>
        
            </div><!-- #post-## -->
        
            <nav class="oldernewer">
              <div class="older">
                 <?php previous_post_link('%link', '&laquo; Previous post') ?> <!-- outputs a link to the previous post, if there is one -->
              </div><!--.older-->
              <div class="newer">
                 <?php next_post_link('%link', 'Next Post &raquo;') ?> <!-- outputs a link to the next post, if there is one -->
              </div><!--.newer-->
            </nav><!--.oldernewer-->
        
            <?php comments_template( '', true ); ?>
        
          <?php endwhile; ?><!--end loop-->
        </div>
      </div><!--#content-->
      
      <?php get_sidebar(); ?>

	</div>
</div>

<?php get_footer(); ?>