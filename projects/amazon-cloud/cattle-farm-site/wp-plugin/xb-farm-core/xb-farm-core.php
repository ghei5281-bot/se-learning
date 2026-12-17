<?php
/**
 * Plugin Name: 霞拔农场核心修复
 * Description: 表单复活与落库（留言/询盘）、留言审核发布、二级导航悬停交互。纯增量修复：不改主题文件、不改数据库正文，停用即回滚。
 * Version: 1.0.0
 * Author: 霞拔牛场
 * License: GPL-2.0+
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'XB_CORE_VER', '1.0.0' );
define( 'XB_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'XB_CORE_URL', plugin_dir_url( __FILE__ ) );

/* ============================================================
 * 一、CPT：留言（审核制）与询盘（后台可见）
 * ============================================================ */
add_action( 'init', function () {
	register_post_type( 'xb_message', array(
		'labels' => array(
			'name' => '庄园留言', 'singular_name' => '留言',
			'add_new_item' => '新增留言', 'edit_item' => '编辑留言',
			'menu_name' => '庄园留言',
		),
		'public' => false, 'show_ui' => true, 'show_in_menu' => true,
		'menu_icon' => 'dashicons-format-chat', 'menu_position' => 26,
		'supports' => array( 'title' ), 'capability_type' => 'post',
	) );
	register_post_type( 'xb_inquiry', array(
		'labels' => array(
			'name' => '客户询盘', 'singular_name' => '询盘',
			'edit_item' => '查看询盘', 'menu_name' => '客户询盘',
		),
		'public' => false, 'show_ui' => true, 'show_in_menu' => true,
		'menu_icon' => 'dashicons-cart', 'menu_position' => 27,
		'supports' => array( 'title' ), 'capability_type' => 'post',
	) );
} );

/* ============================================================
 * 二、表单模板库（运行时替换正文残骸，数据库不动）
 * ============================================================ */
function xb_core_forms() {
	static $forms = null;
	if ( $forms === null ) $forms = require XB_CORE_DIR . 'forms.php';
	return $forms;
}

function xb_core_current_slug() {
	if ( ! is_singular( 'page' ) ) return '';
	$obj = get_queried_object();
	return ( $obj && isset( $obj->post_name ) ) ? $obj->post_name : '';
}

add_filter( 'the_content', 'xb_core_content', 20 );
function xb_core_content( $content ) {
	// 注意：front-page.php 在循环外 apply_filters('the_content')，不能用 in_the_loop() 守卫。
	// 改用内容特征匹配：表单残骸正则在全站只有 8 个页面能命中一次；talk 分支要求 talk-grid 存在。
	if ( ! is_singular( 'page' ) ) return $content;
	$slug  = xb_core_current_slug();
	$forms = xb_core_forms();

	// 1) 表单残骸 → 完整表单（幂等：已有 data-xbform 就跳过）
	if ( isset( $forms[ $slug ] ) && strpos( $content, 'data-xbform' ) === false ) {
		$pattern = '~<div class="(?:f2|fld)">.*?<button type="submit" class="sub">.*?</button>(?:\s*<p class="form-note">.*?</p>)?~s';
		$new = preg_replace( $pattern, $forms[ $slug ], $content, 1, $count );
		if ( $count === 1 && $new !== null ) {
			$content = $new;
		} else {
			error_log( '[xb-core] form remnant not matched on page ' . $slug );
		}
	}

	// 2) 留言页：文案归真 + 硬编码演示留言 → 真实已发布留言
	if ( $slug === 'talk' && strpos( $content, 'talk-grid' ) !== false ) {
		$content = str_replace(
			'当前为静态站点，投稿经表单收集后由人工整理发布。接入后台后可直接在页面展示。',
			'提交后我们会尽快回复；审核通过的内容会展示在上方。',
			$content
		);
		// 移除全部旧卡片（硬编码种子或上次渲染结果），再注入当前已发布留言 → 幂等
		$content = preg_replace( '~<article class="talk-i rv">.*?</article>~s', '', $content );
		$content = preg_replace( '~<div class="talk-empty rv">.*?</div>~s', '', $content );
		$rendered = xb_core_render_messages();
		$content = preg_replace( '~(<div class="talk-grid">)~', '$1' . $rendered, $content, 1 );
	}

	return $content;
}

function xb_core_render_messages() {
	$q = new WP_Query( array(
		'post_type' => 'xb_message', 'post_status' => 'publish',
		'posts_per_page' => 50, 'orderby' => 'date', 'order' => 'DESC',
		'no_found_rows' => true, 'update_post_term_cache' => false,
	) );
	if ( ! $q->have_posts() ) {
		return '<div class="talk-empty rv">还没有留言。提第一个问题，我们认真答。</div>';
	}
	$out = '';
	while ( $q->have_posts() ) {
		$q->the_post();
		$id     = get_the_ID();
		$name   = get_post_meta( $id, 'xb_name', true );
		$topic  = get_post_meta( $id, 'xb_topic', true );
		$reply  = get_post_meta( $id, 'xb_reply', true );
		$photos = get_post_meta( $id, 'xb_photos', true );
		$raw    = get_post_field( 'post_content', $id ); // 原始内容，避免 the_content 递归
		$out .= '<article class="talk-i rv">';
		$out .= '<div class="talk-h"><span class="talk-tag">' . esc_html( $topic ?: '其他' ) . '</span><span class="talk-d">' . esc_html( get_the_date( 'Y.m.d' ) ) . '</span></div>';
		$out .= '<h3>' . esc_html( get_the_title() ) . '</h3>';
		$out .= '<p>' . nl2br( esc_html( $raw ) ) . '</p>';
		if ( is_array( $photos ) && $photos ) {
			$out .= '<div class="talk-pics">';
			foreach ( array_slice( $photos, 0, 3 ) as $pid ) {
				$full = wp_get_attachment_image_url( $pid, 'large' );
				$img  = wp_get_attachment_image( $pid, 'thumbnail', false, array( 'alt' => '读者实拍' ) );
				if ( $img ) $out .= '<a href="' . esc_url( $full ) . '" target="_blank" rel="noopener">' . $img . '</a>';
			}
			$out .= '</div>';
		}
		if ( $reply ) {
			$out .= '<div class="talk-reply"><b>庄主回复</b><p>' . nl2br( esc_html( $reply ) ) . '</p></div>';
		}
		$out .= '<div class="talk-m">读者 · ' . esc_html( $name ?: '匿名' ) . ' · 已审核发布</div>';
		$out .= '</article>';
	}
	wp_reset_postdata();
	return $out;
}

/* ============================================================
 * 三、收单：nonce + 蜜罐 + 限频 + 校验 + 照片
 * ============================================================ */
function xb_core_sources() {
	return array(
		'front'  => array( 'label' => '首页询价',   'name' => 'cn', 'contact' => 'cp', 'want' => 'cw', 'note' => 'cm', 'extra' => array() ),
		'beef'   => array( 'label' => '牛肉页询价', 'name' => 'cn', 'contact' => 'cp', 'want' => 'cw', 'note' => 'cm', 'extra' => array() ),
		'tea'    => array( 'label' => '茶油页询价', 'name' => 'cn', 'contact' => 'cp', 'want' => 'cw', 'note' => 'cm', 'extra' => array() ),
		'b2b'    => array( 'label' => '企业集采',   'name' => 'cn', 'contact' => 'cp', 'want' => 'cw', 'note' => 'cm', 'extra' => array() ),
		'certs'  => array( 'label' => '证照索取',   'name' => 'vn', 'contact' => 'vp', 'want' => 'vs', 'note' => 'vm', 'extra' => array() ),
		'visit'  => array( 'label' => '到访预约',   'name' => 'zn', 'contact' => 'zp', 'want' => 'zt', 'note' => 'zm', 'extra' => array( 'zc' => '参观人数', 'zd' => '期望日期' ) ),
		'supply' => array( 'label' => '采购报价',   'name' => 'sn', 'contact' => 'sp', 'want' => 'st', 'note' => 'sm', 'extra' => array( 'sc' => '单位名称', 'sq' => '预计采购量', 'sd' => '期望到货' ) ),
	);
}

add_action( 'wp_ajax_nopriv_xb_submit', 'xb_core_submit' );
add_action( 'wp_ajax_xb_submit', 'xb_core_submit' );
function xb_core_submit() {
	check_ajax_referer( 'xb_submit', 'nonce' );

	// 蜜罐：填了就静默丢弃（假装成功，不给机器人反馈）
	if ( ! empty( $_POST['xb_hp'] ) ) {
		wp_send_json_success( array( 'msg' => '已收到，我们会尽快处理' ) );
	}

	$type   = isset( $_POST['form_type'] ) ? sanitize_key( $_POST['form_type'] ) : '';
	$source = isset( $_POST['source'] ) ? sanitize_key( $_POST['source'] ) : '';
	$post   = function ( $k ) { return isset( $_POST[ $k ] ) ? wp_unslash( $_POST[ $k ] ) : ''; };

	if ( $type === 'message' ) {
		$name    = sanitize_text_field( $post( 'tn' ) );
		$contact = sanitize_text_field( $post( 'tp' ) );
		$topic   = sanitize_text_field( $post( 'tt' ) );
		$title   = sanitize_text_field( $post( 'ts' ) );
		$body    = sanitize_textarea_field( $post( 'tc' ) );
		if ( $name === '' || $contact === '' ) wp_send_json_error( array( 'msg' => '称呼与联系方式必填' ) );
		if ( $title === '' || $body === '' ) wp_send_json_error( array( 'msg' => '标题与内容必填' ) );
		if ( mb_strlen( $name ) > 40 || mb_strlen( $contact ) > 60 || mb_strlen( $title ) > 80 || mb_strlen( $body ) > 5000 ) {
			wp_send_json_error( array( 'msg' => '内容超出长度限制' ) );
		}

		// 照片预检（先验后存，避免半成品）
		$files = isset( $_FILES['photos'] ) ? $_FILES['photos'] : null;
		$n = ( $files && is_array( $files['name'] ) ) ? count( $files['name'] ) : 0;
		if ( $n > 3 ) wp_send_json_error( array( 'msg' => '最多 3 张照片' ) );
		for ( $i = 0; $i < $n; $i++ ) {
			if ( $files['error'][ $i ] !== UPLOAD_ERR_OK ) wp_send_json_error( array( 'msg' => '照片上传失败，请重试' ) );
			if ( $files['size'][ $i ] > 5 * 1024 * 1024 ) wp_send_json_error( array( 'msg' => '单张照片不能超过 5MB' ) );
		}

		$pid = wp_insert_post( array(
			'post_type' => 'xb_message', 'post_status' => 'pending',
			'post_title' => $title, 'post_content' => $body,
		), true );
		if ( is_wp_error( $pid ) ) wp_send_json_error( array( 'msg' => '保存失败，请稍后再试' ) );

		update_post_meta( $pid, 'xb_name', $name );
		update_post_meta( $pid, 'xb_contact', $contact );
		update_post_meta( $pid, 'xb_topic', $topic ?: '其他' );
		update_post_meta( $pid, 'xb_reply', '' );

		$ids = array();
		if ( $n > 0 ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';
			$allowed = array( 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp' );
			for ( $i = 0; $i < $n; $i++ ) {
				$f = array(
					'name' => $files['name'][ $i ], 'type' => $files['type'][ $i ],
					'tmp_name' => $files['tmp_name'][ $i ], 'error' => $files['error'][ $i ], 'size' => $files['size'][ $i ],
				);
				$check = wp_check_filetype_and_ext( $f['tmp_name'], $f['name'], $allowed );
				if ( empty( $check['ext'] ) ) {
					wp_delete_post( $pid, true );
					wp_send_json_error( array( 'msg' => '仅支持 jpg / png / webp 图片' ) );
				}
				$aid = media_handle_sideload( $f, $pid );
				if ( is_wp_error( $aid ) ) {
					foreach ( $ids as $x ) wp_delete_attachment( $x, true );
					wp_delete_post( $pid, true );
					wp_send_json_error( array( 'msg' => '照片保存失败，请重试' ) );
				}
				// 审核通过前照片不公开
				wp_update_post( array( 'ID' => $aid, 'post_status' => 'private' ) );
				$ids[] = $aid;
			}
		}
		update_post_meta( $pid, 'xb_photos', $ids );
		xb_core_rate_limit();
		wp_send_json_success( array( 'msg' => '已收到，审核通过后会在本页展示' ) );
	}

	if ( $type === 'inquiry' ) {
		$sources = xb_core_sources();
		if ( ! isset( $sources[ $source ] ) ) wp_send_json_error( array( 'msg' => '无效的表单来源' ) );
		$cfg  = $sources[ $source ];
		$name    = sanitize_text_field( $post( $cfg['name'] ) );
		$contact = sanitize_text_field( $post( $cfg['contact'] ) );
		$want    = sanitize_text_field( $post( $cfg['want'] ) );
		$note    = sanitize_textarea_field( $post( $cfg['note'] ) );
		if ( $name === '' || $contact === '' ) wp_send_json_error( array( 'msg' => '称呼与联系方式必填' ) );
		if ( $want === '' ) wp_send_json_error( array( 'msg' => '请填写想买什么 / 所需文件 / 采购类型' ) );
		if ( mb_strlen( $name ) > 40 || mb_strlen( $contact ) > 60 || mb_strlen( $want ) > 120 || mb_strlen( $note ) > 2000 ) {
			wp_send_json_error( array( 'msg' => '内容超出长度限制' ) );
		}
		$lines = array(
			'来源：' . $cfg['label'],
			'称呼：' . $name,
			'联系方式：' . $contact,
			'需求：' . $want,
		);
		foreach ( $cfg['extra'] as $k => $label ) {
			$v = sanitize_text_field( $post( $k ) );
			if ( $v !== '' ) $lines[] = $label . '：' . $v;
		}
		if ( $note !== '' ) $lines[] = '备注：' . $note;

		$pid = wp_insert_post( array(
			'post_type' => 'xb_inquiry', 'post_status' => 'publish',
			'post_title' => $name . ' · ' . $cfg['label'],
			'post_content' => implode( "\n", $lines ),
		), true );
		if ( is_wp_error( $pid ) ) wp_send_json_error( array( 'msg' => '保存失败，请稍后再试' ) );
		update_post_meta( $pid, 'xb_contact', $contact );
		update_post_meta( $pid, 'xb_source', $cfg['label'] );
		update_post_meta( $pid, 'xb_name', $name );
		xb_core_rate_limit();
		wp_send_json_success( array( 'msg' => '已收到，我们会尽快按你留的联系方式回复' ) );
	}

	wp_send_json_error( array( 'msg' => '无效的表单类型' ) );
}

function xb_core_rate_limit() {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '';
	set_transient( 'xb_rl_' . md5( $ip ), 1, 30 );
}

// 限频检查放在收单最前（蜜罐之后）：用独立前置钩子不行，直接在 submit 开头补
add_action( 'wp_ajax_nopriv_xb_submit', 'xb_core_rate_check', 5 );
add_action( 'wp_ajax_xb_submit', 'xb_core_rate_check', 5 );
function xb_core_rate_check() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '';
	if ( get_transient( 'xb_rl_' . md5( $ip ) ) ) {
		wp_send_json_error( array( 'msg' => '提交太频繁，请 30 秒后再试' ) );
	}
}

/* ============================================================
 * 四、审核发布：照片随留言公开
 * ============================================================ */
function xb_core_make_photos_public( $post_id ) {
	$photos = get_post_meta( $post_id, 'xb_photos', true );
	if ( is_array( $photos ) ) {
		foreach ( $photos as $aid ) {
			if ( get_post_status( $aid ) === 'private' ) {
				wp_update_post( array( 'ID' => $aid, 'post_status' => 'inherit' ) );
			}
		}
	}
}
add_action( 'transition_post_status', function ( $new, $old, $post ) {
	if ( $post->post_type === 'xb_message' && $new === 'publish' && $old !== 'publish' ) {
		xb_core_make_photos_public( $post->ID );
	}
}, 10, 3 );

// 列表行内「通过并发布」
add_filter( 'post_row_actions', function ( $actions, $post ) {
	if ( $post->post_type === 'xb_message' && $post->post_status === 'pending' && current_user_can( 'edit_post', $post->ID ) ) {
		$url = wp_nonce_url( admin_url( 'admin.php?xb_publish=' . $post->ID ), 'xb_publish_' . $post->ID );
		$actions['xb_publish'] = '<a href="' . esc_url( $url ) . '" style="color:#2D5A27;font-weight:600">通过并发布</a>';
	}
	return $actions;
}, 10, 2 );
add_action( 'admin_init', function () {
	if ( empty( $_GET['xb_publish'] ) ) return;
	$id = absint( $_GET['xb_publish'] );
	check_admin_referer( 'xb_publish_' . $id );
	if ( ! current_user_can( 'edit_post', $id ) ) wp_die( '权限不足' );
	wp_update_post( array( 'ID' => $id, 'post_status' => 'publish' ) );
	wp_safe_redirect( admin_url( 'edit.php?post_type=xb_message&xb_published=1' ) );
	exit;
} );
add_action( 'admin_notices', function () {
	if ( ! empty( $_GET['xb_published'] ) ) {
		echo '<div class="notice notice-success is-dismissible"><p>留言已发布，前台「庄园对话」页可见。</p></div>';
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && in_array( $screen->id, array( 'dashboard', 'edit-xb_message' ), true ) ) {
		$n = (int) wp_count_posts( 'xb_message' )->pending;
		if ( $n > 0 ) {
			echo '<div class="notice notice-warning"><p>有 <b>' . $n . '</b> 条留言待审核。<a href="' . esc_url( admin_url( 'edit.php?post_type=xb_message&post_status=pending' ) ) . '">去处理</a></p></div>';
		}
	}
} );

/* ============================================================
 * 五、后台详情框与列表列
 * ============================================================ */
add_action( 'add_meta_boxes', function () {
	add_meta_box( 'xb_message_detail', '留言详情与回复', 'xb_core_msg_box', 'xb_message', 'normal', 'high' );
	add_meta_box( 'xb_inquiry_detail', '询盘详情', 'xb_core_inq_box', 'xb_inquiry', 'normal', 'high' );
} );
function xb_core_msg_box( $post ) {
	wp_nonce_field( 'xb_reply_save', 'xb_reply_nonce' );
	$name    = get_post_meta( $post->ID, 'xb_name', true );
	$contact = get_post_meta( $post->ID, 'xb_contact', true );
	$topic   = get_post_meta( $post->ID, 'xb_topic', true );
	$reply   = get_post_meta( $post->ID, 'xb_reply', true );
	$photos  = get_post_meta( $post->ID, 'xb_photos', true );
	echo '<table class="form-table"><tbody>';
	echo '<tr><th style="width:90px">称呼</th><td>' . esc_html( $name ) . '</td></tr>';
	echo '<tr><th>联系方式</th><td><b>' . esc_html( $contact ) . '</b>（仅后台可见，不公开）</td></tr>';
	echo '<tr><th>话题</th><td>' . esc_html( $topic ) . '</td></tr>';
	echo '<tr><th>正文</th><td>' . nl2br( esc_html( $post->post_content ) ) . '</td></tr>';
	if ( is_array( $photos ) && $photos ) {
		echo '<tr><th>照片</th><td>';
		foreach ( $photos as $aid ) echo wp_get_attachment_image( $aid, 'thumbnail', false, array( 'style' => 'margin-right:8px' ) );
		echo '</td></tr>';
	}
	echo '</tbody></table>';
	echo '<p><label for="xb_reply"><b>庄主回复</b>（发布后显示在留言下方）</label></p>';
	echo '<textarea id="xb_reply" name="xb_reply" rows="4" style="width:100%">' . esc_textarea( $reply ) . '</textarea>';
	echo '<p class="description">审核通过后点「发布」或列表里的「通过并发布」。联系方式永远不会出现在前台。</p>';
}
function xb_core_inq_box( $post ) {
	$contact = get_post_meta( $post->ID, 'xb_contact', true );
	$source  = get_post_meta( $post->ID, 'xb_source', true );
	echo '<p><b>来源：</b>' . esc_html( $source ) . '　<b>联系方式：</b>' . esc_html( $contact ) . '</p>';
	echo '<pre style="white-space:pre-wrap;background:#f6f7f7;padding:14px;border:1px solid #dcdcde">' . esc_html( $post->post_content ) . '</pre>';
	echo '<p class="description">询盘只存后台，不对外展示。跟进后可自行删除或保留存档。</p>';
}
add_action( 'save_post_xb_message', function ( $post_id ) {
	if ( ! isset( $_POST['xb_reply_nonce'] ) || ! wp_verify_nonce( $_POST['xb_reply_nonce'], 'xb_reply_save' ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;
	if ( isset( $_POST['xb_reply'] ) ) {
		update_post_meta( $post_id, 'xb_reply', sanitize_textarea_field( wp_unslash( $_POST['xb_reply'] ) ) );
	}
} );

add_filter( 'manage_xb_message_posts_columns', function ( $cols ) {
	return array(
		'cb' => $cols['cb'], 'title' => '标题',
		'xb_name' => '称呼', 'xb_topic' => '话题', 'xb_contact' => '联系方式',
		'date' => '日期',
	);
} );
add_action( 'manage_xb_message_posts_custom_column', function ( $col, $post_id ) {
	if ( $col === 'xb_name' ) echo esc_html( get_post_meta( $post_id, 'xb_name', true ) );
	if ( $col === 'xb_topic' ) echo esc_html( get_post_meta( $post_id, 'xb_topic', true ) );
	if ( $col === 'xb_contact' ) echo esc_html( get_post_meta( $post_id, 'xb_contact', true ) );
}, 10, 2 );
add_filter( 'manage_xb_inquiry_posts_columns', function ( $cols ) {
	return array(
		'cb' => $cols['cb'], 'title' => '询盘',
		'xb_source' => '来源', 'xb_contact' => '联系方式', 'date' => '日期',
	);
} );
add_action( 'manage_xb_inquiry_posts_custom_column', function ( $col, $post_id ) {
	if ( $col === 'xb_source' ) echo esc_html( get_post_meta( $post_id, 'xb_source', true ) );
	if ( $col === 'xb_contact' ) echo esc_html( get_post_meta( $post_id, 'xb_contact', true ) );
}, 10, 2 );

/* ============================================================
 * 六、前台资源
 * ============================================================ */
add_action( 'wp_enqueue_scripts', function () {
	// 导航修复全站生效
	wp_enqueue_style( 'xb-nav', XB_CORE_URL . 'assets/xb-nav.css', array(), XB_CORE_VER );
	wp_enqueue_script( 'xb-nav', XB_CORE_URL . 'assets/xb-nav.js', array(), XB_CORE_VER, true );

	$slug  = xb_core_current_slug();
	$forms = xb_core_forms();
	if ( isset( $forms[ $slug ] ) ) {
		wp_enqueue_style( 'xb-core', XB_CORE_URL . 'assets/xb-core.css', array(), XB_CORE_VER );
		wp_enqueue_script( 'xb-forms', XB_CORE_URL . 'assets/xb-forms.js', array(), XB_CORE_VER, true );
		wp_localize_script( 'xb-forms', 'XB_CORE', array(
			'ajax'  => admin_url( 'admin-ajax.php' ),
			'nonce' => wp_create_nonce( 'xb_submit' ),
		) );
	}
} );