<?php
/**
 * Template Name: Portfolio
 *
 * A custom page template without sidebar.
 *
 * The "Template Name:" bit above allows this to be selectable
 * from a dropdown menu on the edit page screen.
 */

get_header(); ?>

<div id="indent">
  
  		<?php include_once (TEMPLATEPATH . '/title.php');?>   
      
		<?php $wp_query = new WP_Query('post_type=portfolio&posts_per_page=5&paged='.$paged ); ?>
      <?php $posts_counter = 0; ?>
      <ul class="example">
         <?php while ($wp_query->have_posts()) :$wp_query->the_post(); $posts_counter++; ?>
            <li class="example-<?php echo $posts_counter; ?>">
               <a href="<?php the_permalink(); ?>">
               	<div class="inner">
                  	<div class="wrapper">
								<?php echo '<div class="thumbnail">'; the_post_thumbnail(''); echo '</div>'; ?> <!-- loades the post's featured thumbnail, requires Wordpress 3.0+ -->
                        <strong><?php the_title(''); ?></strong>
                        <?php $excerpt = get_the_excerpt(); echo my_string_limit_words($excerpt,40);?>
                        <b>learn more</b>
                     </div>
                  </div>
               </a>
            </li>
         <?php endwhile; ?>
      </ul>
      
		<?php /* Display navigation to next/previous pages when applicable */ ?>
      <?php if (  $wp_query->max_num_pages > 1 ) : ?>
				<div id="nav-below" class="navigation">
					<div class="nav-previous"><?php next_posts_link( __( '<span class="meta-nav">&larr;</span> Older posts', 'theme_name' ) ); ?></div>
					<div class="nav-next"><?php previous_posts_link( __( 'Newer posts <span class="meta-nav">&rarr;</span>', 'theme_name' ) ); ?></div>
				</div><!-- #nav-below -->
		<?php endif; ?>
  
</div>
<!-- end #main -->
<?php get_footer(); ?>
