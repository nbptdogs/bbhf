<?php
/*
 * Template Name: Contacts
 */

get_header(); ?>

   <div id="indent">
   	<div class="wrapper">

         <div class="wrapper">
            
            <div class="column-right">
               <?php if ( ! dynamic_sidebar( 'contacts-right' ) ) : ?>
                  <!-- Widgetized Contacts -->
               <?php endif ?>
            </div>
         
            <div class="one_half">
               <?php include_once (TEMPLATEPATH . '/title.php');?> 
               <?php the_content(); ?>
            </div><!--#content-->
         
         </div>
         
         <div class="wrapper indent-top">
            <?php if ( ! dynamic_sidebar( 'contacts-bottom' ) ) : ?>
               <!-- Widgetized Contacts -->
            <?php endif ?>
         </div>
   	
      </div>
   </div>

<?php get_footer(); ?>
