<?php
/**
 * 普通页面模板：beef / tea / certs / visit / supply / b2b / journal / kitchen / learn / talk
 * 正文即 v8 的 section 内容，直接原样输出。
 */
get_header();
while ( have_posts() ) : the_post();
	the_content();
endwhile;
get_footer();
