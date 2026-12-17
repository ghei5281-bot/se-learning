<?php
/**
 * 文章模板：知识库文章（a-*）。
 * 正文即 v8 的 .art 文章结构。
 */
get_header();
while ( have_posts() ) : the_post();
	the_content();
endwhile;
get_footer();
