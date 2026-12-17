<?php
/**
 * 首页模板。首页内容存于「front」页面（slug=front），由后台设置为静态首页。
 * 「今日天气」信息带插在首屏与信任条之间：首屏讲品牌，紧接着给一条每天都在变的实况。
 */
get_header();
$front = get_page_by_path( 'front' );
$body  = '';
if ( $front ) {
	$body = apply_filters( 'the_content', $front->post_content );
} elseif ( have_posts() ) {
	while ( have_posts() ) : the_post();
		$body .= get_the_content();
	endwhile;
	$body = apply_filters( 'the_content', $body );
}

/*
 * 天气信息带的位置：放在「联系」区之前，而不是首屏之后。
 *
 * 原先插在第一个 </section>（hero）之后，虽已移出首屏，却挤在
 * 首屏与商品区中间，把「第二屏就是货」的设计顶掉了 —— 买家滑一屏
 * 先看到天气，才看到能订什么。天气是到访决策的辅助信息，
 * 归到页面尾部、联系区之前更合顺序。
 */
$band = xb_today_band();
if ( $band ) {
	$anchor = strpos( $body, '<section class="contact"' );
	if ( false === $anchor ) {
		$anchor = strpos( $body, 'id="contact"' );
		// 回退到该 section 的起始标签，避免插进标签内部
		if ( false !== $anchor ) {
			$anchor = strrpos( substr( $body, 0, $anchor ), '<section' );
		}
	}
	if ( false !== $anchor && null !== $anchor ) {
		$body = substr( $body, 0, $anchor ) . $band . substr( $body, $anchor );
	} else {
		$body .= $band; // 找不到联系区就追加到末尾，不至于丢失
	}
}
echo $body;
get_footer();
