<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<title>
	<?php if ( is_tag() ) {
			echo 'Tag Archive for &quot;'.$tag.'&quot; | '; bloginfo( 'name' );
		} elseif ( is_archive() ) {
			wp_title(); echo ' Archive | '; bloginfo( 'name' );
		} elseif ( is_search() ) {
			echo 'Search for &quot;'.wp_specialchars($s).'&quot; | '; bloginfo( 'name' );
		} elseif ( is_home() ) {
			bloginfo( 'name' ); echo ' | '; bloginfo( 'description' );
		}  elseif ( is_404() ) {
			echo 'Error 404 Not Found | '; bloginfo( 'name' );
		} else {
			echo wp_title( ' | ', false, right ); bloginfo( 'name' );
		} ?>
	</title>
	<!--
		Semi dynamic meta keywords and meta description. Google likes meta info that changes for each page.
		While these meta keywords are not ideal and the meta description could be better, they are better than nothing.
	-->
	<meta name="keywords" content="<?php wp_title(); echo ' , '; bloginfo( 'name' ); echo ' , '; bloginfo( 'description' ); ?>" />
	<meta name="description" content="<?php wp_title(); echo ' | '; bloginfo( 'description' ); ?>" />
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<link rel="profile" href="http://gmpg.org/xfn/11" />
	<link rel="index" title="<?php bloginfo( 'name' ); ?>" href="<?php echo get_option('home'); ?>/" />
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />
	<link rel="alternate" type="application/rss+xml" title="<?php bloginfo( 'name' ); ?>" href="<?php bloginfo( 'rss2_url' ); ?>" />
	<link rel="alternate" type="application/atom+xml" title="<?php bloginfo( 'name' ); ?>" href="<?php bloginfo( 'atom_url' ); ?>" />
	<!-- The HTML5 Shim is required for older browsers, mainly older versions IE -->
   <!--[if lt IE 7]>
      <script type="text/javascript" src="http://info.template-help.com/files/ie6_warning/ie6_script_other.js"></script>
   <![endif]-->
   <!--[if IE]>
      <style type="text/css">
         .button a, .link, .link-1, span.text-styled a {behavior: url(<?php bloginfo('stylesheet_directory'); ?>/PIE.php)}
      </style>
   <![endif]-->
	<!--[if lt IE 9]>
		<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>
	<![endif]-->
   <link rel="stylesheet" type="text/css" media="all" href="<?php bloginfo( 'stylesheet_url' ); ?>" />
   <link rel="stylesheet" type="text/css" media="all" href="<?php bloginfo( 'template_url' ); ?>/css/prettyPhoto.css" />
   <link rel="stylesheet" type="text/css" media="all" href="<?php bloginfo( 'template_url' ); ?>/css/grid.css" />
	<?php
		/* We add some JavaScript to pages with the comment form
		 * to support sites with threaded comments (when in use).
		 */
		if ( is_singular() && get_option( 'thread_comments' ) )
			wp_enqueue_script( 'comment-reply' );
	
		/* Always have wp_head() just before the closing </head>
		 * tag of your theme, or you will break many plugins, which
		 * generally use this hook to add elements to <head> such
		 * as styles, scripts, and meta tags.
		 */
		wp_head();
	?>
  <script type="text/javascript">
  	// initialise plugins
		jQuery(function(){
			// main navigation init
			jQuery('ul.sf-menu').superfish({
				animation:   {opacity:'show', height:'show'}
			});
			
			// prettyphoto init
			jQuery("#gallery .portfolio a[rel^='prettyPhoto']").prettyPhoto({
				animationSpeed:'slow',
				theme:'facebook',
				slideshow:false,
				autoplay_slideshow: false,
				show_title: true,
				overlay_gallery: false
			});
			
			//faded slider init
			jQuery("#faded").faded({
				speed: 500,
				crossfade: true,
				bigtarget: false,
				loading: true,
				autoplay: 5000,
				autorestart: 8000,
				autopagination: true
			});
		});
  </script>
</head>

<body <?php body_class(); ?>>

   <div id="main"><!-- this encompasses the entire Web site -->
   
      <header>
         <div class="container">
         
            <div class="logo">
               <?php if( is_front_page() || is_home() ) { ?>
                  <h1><a href="<?php bloginfo('url'); ?>/" title="<?php bloginfo('description'); ?>"><img src="<?php bloginfo( 'template_url' ); ?>/images/logo.png" alt="" /></a></h1>
               <?php } else { ?>
                  <h2><a href="<?php bloginfo('url'); ?>/" title="<?php bloginfo('description'); ?>"><img src="<?php bloginfo( 'template_url' ); ?>/images/logo.png" alt="" /></a></h2>
               <?php } ?>
            </div>
            
            <p class="description"><?php bloginfo('description'); ?></p>
         
            <nav class="primary">
               <?php wp_nav_menu( array(
                  'container'       => 'ul', 
                  'menu_class'      => 'sf-menu', 
                  'menu_id'         => 'topnav',
                  'depth'           => 0,
                  'theme_location' => 'header_menu' 
                  )); 
               ?>
            </nav><!--.primary-->
            
            <div id="header-widget">
					<?php if ( ! dynamic_sidebar( 'Header' ) ) : ?>
                  <!-- Widgetized Header -->
               <?php endif ?>
            </div>
            
				<?php if( is_front_page() || is_home() ) { ?>
					<?php if ( ! dynamic_sidebar( 'Banners' ) ) : ?>
                  <!-- Widgetized banner -->
               <?php endif ?>
            <?php } ?>
            
         </div><!--.container-->
      </header>
      
      
      <?php if( is_front_page() || is_home() ) { ?>
      
         <section id="slider">
            <div class="container">
               <?php include_once(TEMPLATEPATH . '/slider.php'); ?>
            </div>
         </section><!--#slider-->
         
      <?php } ?>
      
      <?php if( is_front_page() || is_home() ) { ?>
      
         <section id="info-block">
            <div class="container">
               <div class="inner">
               	<div class="wrapper">
                  	
							<?php $loop = new WP_Query(array('post_type' => 'info_box', 'posts_per_page' => 1)); ?>
								<?php if ($loop->have_posts()): ?>
                           <?php while ($loop->have_posts()) :	$loop->the_post(); ?>
                              <div class="title"><a href="<?php the_permalink(); ?>"><?php the_title(''); ?></a></div>
                              <div class="text"><?php $excerpt = get_the_excerpt(); echo my_string_limit_words($excerpt,26);?></div>
                              <div class="button"><a href="<?php the_permalink(); ?>">Read More</a></div>
									<?php endwhile; ?>
                        <?php endif; ?>
                     
                  </div>
               </div>
            </div>
         </section><!--#slider-->
         
      <?php } ?>
     
     
      <div id="primary-content">
         <div class="container">
         	<div class="container_16 alpha omega">
               <div class="inner">
                  <div class="wrapper">