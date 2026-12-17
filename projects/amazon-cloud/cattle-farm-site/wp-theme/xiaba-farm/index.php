<?php
/**
 * 兜底模板：所有页面/文章通用。
 * 首页由 front-page.php 接管；具体内容模板在内容导入后逐步补齐。
 */
get_header();
?>
<main class="wrap xb-entry">
<?php
if ( have_posts() ) :
	while ( have_posts() ) : the_post();
		?>
	<article <?php post_class(); ?>>
		<header class="xb-entry-h">
			<h1><?php the_title(); ?></h1>
		</header>
		<div class="xb-entry-b">
			<?php the_content(); ?>
		</div>
	</article>
		<?php
	endwhile;
else :
	?>
	<section class="xb-empty">
		<h1>内容建设中</h1>
		<p>该页面内容即将上线。</p>
	</section>
	<?php
endif;
?>
</main>
<?php get_footer(); ?>
