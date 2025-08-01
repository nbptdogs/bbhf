<?php get_header(); ?>

<div id="indent">
	<div class="wrapper">

<div id="content" class="grid_11">
	<div id="error404" class="post">
		<h1>Error 404 Not Found</h1>
		<div class="postContent">
			<p>Oops. Fail. The page cannot be found.</p>
			<p>Please check your URL or use the search form below.</p>
			<?php get_search_form(); ?> <!-- outputs the default Wordpress search form-->
		</div><!--.post-content-->
	</div><!--#error404 .post-->
</div><!--#content-->
<?php get_sidebar(); ?>

	</div>
</div>

<?php get_footer(); ?>