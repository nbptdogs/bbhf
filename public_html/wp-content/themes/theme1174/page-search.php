<?php
/*
 * Template Name: Search
 */

get_header(); ?>
	
<div id="indent">
	<div class="wrapper">

      <div id="content" class="grid_11">
         <div class="indent">
          	
            <h1><?php the_title(''); ?></h1>
            
            <form method="get" id="searchform" action="<?php echo get_option('home'); ?>/">
               <input type="text" name="s"><input type="submit" value="Search">
            </form>
          
        </div>
      </div><!--#content-->
      
      <?php get_sidebar(); ?>

	</div>
</div>

<?php get_footer(); ?>