<?php
/**
 * 商品详情页模板（single-product.php）。
 * 正文即 v8 的 .prod 商品结构，含规格切换 / 风味指标 / 手风琴，由 app.js 接管。
 */
get_header();
while ( have_posts() ) : the_post();
	the_content();
endwhile;
get_footer();
