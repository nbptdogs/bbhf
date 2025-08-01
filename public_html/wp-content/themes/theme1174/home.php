<?php get_header(); ?>

	<div class="custom grid_6 alpha">
   	<div class="indent">
			<?php $loop = new WP_Query(array('post_type' => 'custom_post', 'posts_per_page' => 1)); ?>
         <?php if ($loop->have_posts()): ?>
            <?php while ($loop->have_posts()) :	$loop->the_post(); ?>
               <h3><?php the_title(''); ?></h3>
               <?php $excerpt = get_the_excerpt(); echo my_string_limit_words($excerpt,37);?>
               <div class="clear"></div>
               <a href="<?php the_permalink(); ?>" class="link-1">read more</a>
               <div class="clear"></div>
            <?php endwhile; ?>
         <?php endif; ?>
      </div>
   </div>
     
      <div id="content" class="grid_6">
         
         <div class="box">
         	<div class="indent">
					<?php $wp_query = new WP_Query('post_type=post&posts_per_page=1&paged='.$paged ); ?>
               <?php $posts_counter = 0; ?>
               <?php while ($wp_query->have_posts()) :$wp_query->the_post(); $posts_counter++; ?>
                  <article class="post-<?php echo $posts_counter; ?>">
                     <div class="title-1"><?php the_title(''); ?></div>
                     <?php echo '<div class="featured-thumbnail-1">'; the_post_thumbnail(''); echo '</div>'; ?> <!-- loades the post's featured thumbnail, requires Wordpress 3.0+ -->
                     <p><?php $excerpt = get_the_excerpt(); echo my_string_limit_words($excerpt,19);?></p>
                     <a href="<?php the_permalink(); ?>" class="link">more about us</a>
                     <div class="clear"></div>
                  </article>
               <?php endwhile; ?>
            </div>
         </div>
         
      </div><!--#content-->
      
   <?php get_sidebar(); ?>

<?php get_footer(); ?>
