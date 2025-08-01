<?php
function elegance_widgets_init() {
	// Header Widget
	// Location: right after the navigation
	register_sidebar(array(
		'name'					=> 'Header',
		'id' 						=> 'header-sidebar',
		'description'   => __( 'Located at the top of pages.'),
		'before_widget' => '<div id="%1$s" class="widget">',
		'after_widget' => '</div>',
		'before_title' => '<h3>',
		'after_title' => '</h3>',
	));
	// Banner Widget
	// Location: left after the slider
	register_sidebar(array(
		'name'					=> 'Banners',
		'id' 						=> 'ban',
		'description'   => __( 'Located at the left of pages.'),
		'before_widget' => '<div id="%1$s" class="widget">',
		'after_widget' => '</div>',
		'before_title' => '<h3>',
		'after_title' => '</h3>',
	));
	// Sidebar Widget
	// Location: the sidebar
	register_sidebar(array(
		'name'					=> 'Sidebar',
		'id' 						=> 'main-sidebar',
		'description'   => __( 'Located at the right side of pages.'),
		'before_widget' => '<div id="%1$s" class="widget">',
		'after_widget' => '</div>',
		'before_title' => '<h3>',
		'after_title' => '</h3>',
	));
	// About Widget
	// Location: at the left of the content
	register_sidebar(array(
		'name'					=> 'Page - About (Left part)',
		'id' 						=> 'about-left',
		'description'   => __( 'Located at the left of the content.'),
		'before_widget' => '<div id="%1$s" class="widget-area"><div class="widget-box">',
		'after_widget' => '</div></div>',
		'before_title' => '<h4>',
		'after_title' => '</h4>',
	));
	// About Widget
	// Location: at the right of the content
	register_sidebar(array(
		'name'					=> 'Page - About (Right part)',
		'id' 						=> 'about-right',
		'description'   => __( 'Located at the right of the content.'),
		'before_widget' => '<div id="%1$s" class="widget-area"><div class="widget-box">',
		'after_widget' => '</div></div>',
		'before_title' => '<h4>',
		'after_title' => '</h4>',
	));
	// Contacts Widget
	// Location: at the right of the content
	register_sidebar(array(
		'name'					=> 'Page - Contacts (Right part)',
		'id' 						=> 'contacts-right',
		'description'   => __( 'Located at the right of the content.'),
		'before_widget' => '<div id="%1$s" class="widget-area"><div class="widget-box">',
		'after_widget' => '</div></div>',
		'before_title' => '<h4>',
		'after_title' => '</h4>',
	));
	// Contacts Widget
	// Location: at the bottom of the content
	register_sidebar(array(
		'name'					=> 'Page - Contacts (Bottom part)',
		'id' 						=> 'contacts-bottom',
		'description'   => __( 'Located at the bottom of the content.'),
		'before_widget' => '<div id="%1$s" class="widget-area"><div class="widget-box">',
		'after_widget' => '</div></div>',
		'before_title' => '<h4>',
		'after_title' => '</h4>',
	));

}
/** Register sidebars by running elegance_widgets_init() on the widgets_init hook. */
add_action( 'widgets_init', 'elegance_widgets_init' );
?>