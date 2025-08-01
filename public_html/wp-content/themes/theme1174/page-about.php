<?php
/*
 * Template Name: About
 */

get_header(); ?>
	
   <div id="indent">
   	<div class="wrapper">
      
         <div class="wrapper">
            <?php include_once (TEMPLATEPATH . '/title.php');?> 
            <?php the_content(); ?>
         </div>
         
         <div class="wrapper indent-top">
         
            <div class="one_half">
               <?php if ( ! dynamic_sidebar( 'about-left' ) ) : ?>
                  <!-- Widgetized About -->
               <?php endif ?>
            </div>
         
            <div class="one_half last_col">
               <?php if ( ! dynamic_sidebar( 'about-right' ) ) : ?>
                  <!-- Widgetized About -->
               <?php endif ?>
            </div>
            
         </div>
      
      </div>
   </div>

<?php get_footer(); ?>
