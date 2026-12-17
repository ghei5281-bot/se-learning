<?php
/**
 * 霞拔牛场主题入口。
 * 视觉与交互复用 v8 静态站的 site.css / app.js / products.js，零返工。
 * 站点信息（电话/邮箱/微信号）集中在此处 SITE 常量，模板统一取值。
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ==================== 关闭自动段落 ==================== */
// 导入的正文本身是结构完整的 HTML（section / grid / 卡片）。
// wpautop 会往块级标签之间插 <p> 与 <br />，破坏 CSS Grid/Flex 结构
// （实测会把 <a class="dual"> 内部改写成非法嵌套，导致卡片布局错乱）。
remove_filter( 'the_content', 'wpautop' );
remove_filter( 'the_excerpt', 'wpautop' );
// 同理关闭会改写引号与连字符的文本美化，正文已按中文排版写定
remove_filter( 'the_content', 'wptexturize' );
remove_filter( 'the_title', 'wptexturize' );

/* ==================== 站点信息（唯一来源） ==================== */
// 上线替换真实电话/邮箱/微信号时只改这里。
function xb_site( $key = '' ) {
	$site = array(
		'phone_tel'     => 'YOUR_PHONE',
		'phone_display' => '137 0000 0000',
		'email'         => 'sales@example.com',
		'wx'            => 'xiaba-farm',
		'icp'           => '', // ICP 备案号，就绪后填入
		'license'       => '', // 食品生产许可证编号，就绪后填入
		'address'       => '福建省福州市',
	);
	if ( '' === $key ) return $site;
	return isset( $site[ $key ] ) ? $site[ $key ] : '';
}

/* ==================== 主题初始化 ==================== */
function xb_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption' ) );
	add_theme_support( 'automatic-feed-links' );

	register_nav_menus( array(
		'primary' => '主导航',
	) );
}
add_action( 'after_setup_theme', 'xb_setup' );

/* ==================== 资源入队 ==================== */
function xb_assets() {
	$ver = wp_get_theme()->get( 'Version' );
	// 视觉样式：复用 v8 的 site.css（一字不改）
	wp_enqueue_style( 'xb-site', get_template_directory_uri() . '/assets/site.css', array(), $ver );
	// 商品数据 + 交互脚本：复用 v8 的 products.js / app.js
	wp_enqueue_script( 'xb-products', get_template_directory_uri() . '/assets/products.js', array(), $ver, true );
	wp_enqueue_script( 'xb-app', get_template_directory_uri() . '/assets/app.js', array( 'xb-products' ), $ver, true );

	// 表单收单已移交 xb-farm-core 插件（自带 nonce 与 admin-ajax 入口），
	// 主题不再注入 XB_CFG，避免与插件双重提交。详见 docs/09 §六。
}
add_action( 'wp_enqueue_scripts', 'xb_assets' );

/* ==================== 今日天气（服务端缓存） ====================
 * 为什么放服务端：wttr.in 从国内实测 2.0–4.4 秒才返回，而前端原来设 3 秒超时，
 * 经常还没拿到数据就被掐掉、整条静默隐藏 —— 用户根本看不到天气。
 * 改为服务端每小时抓一次存进 transient，前端直接读缓存，0 等待、且外网抽风也不影响。
 */

/** 天气英文描述 → 中文。覆盖 wttr.in 会返回的全部 WWO 天气码文案。 */
function xb_weather_zh( $desc ) {
	$desc = trim( (string) $desc );
	if ( '' === $desc ) return '';
	$map = array(
		'sunny' => '晴', 'clear' => '晴',
		'partly cloudy' => '多云', 'partly sunny' => '多云',
		'cloudy' => '多云', 'overcast' => '阴',
		'mist' => '薄雾', 'fog' => '雾', 'freezing fog' => '冻雾',
		'haze' => '霾', 'smoky haze' => '霾', 'smoke' => '浮尘', 'dust' => '浮尘',
		'patchy rain possible' => '局部有雨', 'patchy rain nearby' => '附近有雨',
		'patchy light rain' => '零星小雨', 'light rain' => '小雨',
		'light rain shower' => '小阵雨', 'light drizzle' => '毛毛雨',
		'patchy light drizzle' => '零星毛毛雨',
		'moderate rain at times' => '间歇中雨', 'moderate rain' => '中雨',
		'heavy rain at times' => '间歇大雨', 'heavy rain' => '大雨',
		'torrential rain shower' => '暴雨', 'moderate or heavy rain shower' => '中到大阵雨',
		'light rain shower' => '小阵雨', 'patchy light rain with thunder' => '雷阵雨',
		'moderate or heavy rain with thunder' => '强雷雨',
		'thundery outbreaks possible' => '可能有雷', 'thunder' => '雷雨', 'thunderstorm' => '雷雨',
		'patchy snow possible' => '局部有雪', 'light snow' => '小雪',
		'moderate snow' => '中雪', 'heavy snow' => '大雪', 'blizzard' => '暴雪',
		'patchy sleet possible' => '可能有雨夹雪', 'light sleet' => '小雨夹雪',
		'ice pellets' => '冰粒', 'freezing drizzle' => '冻毛毛雨',
		'light freezing rain' => '小冻雨', 'moderate or heavy freezing rain' => '冻雨',
		'shower' => '阵雨', 'showers' => '阵雨', 'rain' => '雨', 'drizzle' => '毛毛雨',
		'snow' => '雪', 'sleet' => '雨夹雪',
	);
	$lower = strtolower( $desc );
	if ( isset( $map[ $lower ] ) ) return $map[ $lower ];
	// 兜底：按关键词归类，保证任何未知文案都不会漏出英文、也不会留空
	if ( preg_match( '/thunder|雷/', $lower ) ) return '雷雨';
	if ( preg_match( '/snow|blizzard|雪/', $lower ) ) return '雪';
	if ( preg_match( '/sleet|ice|freezing|冻/', $lower ) ) return '雨夹雪';
	if ( preg_match( '/heavy rain|torrential|暴雨/', $lower ) ) return '大雨';
	if ( preg_match( '/rain|drizzle|shower|雨/', $lower ) ) return '雨';
	if ( preg_match( '/haze|smok|dust|霾|尘/', $lower ) ) return '霾';
	if ( preg_match( '/fog|mist|雾/', $lower ) ) return '雾';
	if ( preg_match( '/overcast|阴/', $lower ) ) return '阴';
	if ( preg_match( '/cloud|云/', $lower ) ) return '多云';
	if ( preg_match( '/sun|clear|晴/', $lower ) ) return '晴';
	return '多云'; // 实在归类不了给保守值，绝不显示英文或空白
}

/** 抓取并解析天气，返回结构化数组；失败返回 WP_Error。 */
function xb_fetch_weather() {
	$res = wp_remote_get( 'https://wttr.in/Fuzhou?format=j1&lang=zh', array(
		'timeout'    => 12,   // 服务端可以慢慢等，不占用访客时间
		'user-agent' => 'Mozilla/5.0 (compatible; XiabaFarm/1.0)',
	) );
	if ( is_wp_error( $res ) ) return $res;
	if ( 200 !== (int) wp_remote_retrieve_response_code( $res ) ) {
		return new WP_Error( 'xb_weather_http', 'weather http error' );
	}
	$d = json_decode( wp_remote_retrieve_body( $res ), true );
	if ( empty( $d['current_condition'][0] ) ) return new WP_Error( 'xb_weather_parse', 'weather parse error' );

	$c = $d['current_condition'][0];
	$today = isset( $d['weather'][0] ) ? $d['weather'][0] : array();

	// 中文描述：优先 lang_zh，再 weatherDesc，最后兜底
	$desc = '';
	if ( ! empty( $c['lang_zh'][0]['value'] ) )      $desc = $c['lang_zh'][0]['value'];
	elseif ( ! empty( $c['weatherDesc'][0]['value'] ) ) $desc = $c['weatherDesc'][0]['value'];
	$desc_zh = xb_weather_zh( $desc );

	// 未来逐时降雨概率取最大值（决定要不要带伞）
	$rain_max = 0;
	if ( ! empty( $today['hourly'] ) ) {
		foreach ( $today['hourly'] as $h ) {
			if ( isset( $h['chanceofrain'] ) ) $rain_max = max( $rain_max, (int) $h['chanceofrain'] );
		}
	}
	$astro = isset( $today['astronomy'][0] ) ? $today['astronomy'][0] : array();

	return array(
		'temp'      => isset( $c['temp_C'] ) ? (int) $c['temp_C'] : null,
		'feels'     => isset( $c['FeelsLikeC'] ) ? (int) $c['FeelsLikeC'] : null,
		'humidity'  => isset( $c['humidity'] ) ? (int) $c['humidity'] : null,
		'desc'      => $desc_zh,
		'uv'        => isset( $c['uvIndex'] ) ? (int) $c['uvIndex'] : null,
		'wind'      => isset( $c['windspeedKmph'] ) ? (int) $c['windspeedKmph'] : null,
		'hi'        => isset( $today['maxtempC'] ) ? (int) $today['maxtempC'] : null,
		'lo'        => isset( $today['mintempC'] ) ? (int) $today['mintempC'] : null,
		'rain'      => $rain_max,
		'sunrise'   => isset( $astro['sunrise'] ) ? xb_24h( $astro['sunrise'] ) : '',
		'sunset'    => isset( $astro['sunset'] ) ? xb_24h( $astro['sunset'] ) : '',
		'updated'   => current_time( 'timestamp' ),
	);
}

/** "06:33 AM" → "06:33" */
function xb_24h( $t ) {
	$t = trim( (string) $t );
	$ts = strtotime( $t );
	return $ts ? date( 'H:i', $ts ) : $t;
}

/** 取天气：命中缓存直接返回；未命中则抓取。失败时保留旧数据兜底。 */
function xb_get_weather() {
	$cached = get_transient( 'xb_weather' );
	if ( is_array( $cached ) && ! empty( $cached['desc'] ) ) return $cached;

	$data = xb_fetch_weather();
	if ( is_wp_error( $data ) ) {
		// 抓取失败：宁可给上一次的数据，也不让信息带空着
		$stale = get_option( 'xb_weather_last' );
		if ( is_array( $stale ) && ! empty( $stale['desc'] ) ) {
			set_transient( 'xb_weather', $stale, 15 * MINUTE_IN_SECONDS ); // 15 分钟后重试
			return $stale;
		}
		set_transient( 'xb_weather_fail', 1, 15 * MINUTE_IN_SECONDS );
		return null;
	}
	set_transient( 'xb_weather', $data, HOUR_IN_SECONDS );
	update_option( 'xb_weather_last', $data, false ); // 长期兜底副本
	return $data;
}

/** 定时预热，保证访客永远命中缓存（不必由某个倒霉的访客触发抓取）。 */
function xb_weather_cron() {
	$data = xb_fetch_weather();
	if ( ! is_wp_error( $data ) ) {
		set_transient( 'xb_weather', $data, 2 * HOUR_IN_SECONDS );
		update_option( 'xb_weather_last', $data, false );
	}
}
add_action( 'xb_weather_refresh', 'xb_weather_cron' );
add_action( 'after_switch_theme', function () {
	if ( ! wp_next_scheduled( 'xb_weather_refresh' ) ) {
		wp_schedule_event( time() + 60, 'hourly', 'xb_weather_refresh' );
	}
} );
// 主题已激活时也要确保计划存在
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'xb_weather_refresh' ) ) {
		wp_schedule_event( time() + 60, 'hourly', 'xb_weather_refresh' );
	}
} );

/** 由天气数据推导三类生活提醒（穿衣 / 降雨 / 防晒）。 */
function xb_weather_tips( $w ) {
	$tips = array();
	if ( ! is_array( $w ) ) return $tips;

	// 穿衣：按体感温度分档，没有体感就用实际温度
	$t = isset( $w['feels'] ) && null !== $w['feels'] ? $w['feels'] : $w['temp'];
	if ( null !== $t ) {
		if ( $t >= 28 )      $cloth = '体感 ' . $t . '°，短袖透气，注意补水';
		elseif ( $t >= 23 )  $cloth = '体感 ' . $t . '°，单衣舒适，山区早晚偏凉';
		elseif ( $t >= 18 )  $cloth = '体感 ' . $t . '°，薄外套或长袖正合适';
		elseif ( $t >= 12 )  $cloth = '体感 ' . $t . '°，建议夹克或薄毛衣';
		elseif ( $t >= 6 )   $cloth = '体感 ' . $t . '°，需厚外套，山茶风大';
		else                 $cloth = '体感 ' . $t . '°，请穿羽绒或棉服保暖';
		$tips[] = array( 'k' => 'cloth', 'label' => '穿衣', 'text' => $cloth );
	}

	// 降雨：看今日逐时最大降雨概率
	$rain = isset( $w['rain'] ) ? (int) $w['rain'] : 0;
	if ( $rain >= 70 )     $rt = '降雨概率 ' . $rain . '%，请务必带伞，山路湿滑';
	elseif ( $rain >= 40 ) $rt = '降雨概率 ' . $rain . '%，建议随身带伞';
	elseif ( $rain >= 20 ) $rt = '降雨概率 ' . $rain . '%，可能有零星小雨';
	else                   $rt = '降雨概率 ' . $rain . '%，今日基本无雨';
	$tips[] = array( 'k' => 'rain', 'label' => '雨具', 'text' => $rt );

	// 防晒：按紫外线指数分级（WHO 标准）
	$uv = isset( $w['uv'] ) ? (int) $w['uv'] : null;
	if ( null === $uv )      $ut = '紫外线数据暂缺，户外久留仍建议遮阳';
	elseif ( $uv >= 8 )      $ut = '紫外线很强（' . $uv . '），需遮阳帽与防晒霜';
	elseif ( $uv >= 6 )      $ut = '紫外线强（' . $uv . '），建议涂防晒并戴帽';
	elseif ( $uv >= 3 )      $ut = '紫外线中等（' . $uv . '），户外久留建议防晒';
	else                     $ut = '紫外线弱（' . $uv . '），无需特别防护';
	$tips[] = array( 'k' => 'uv', 'label' => '防晒', 'text' => $ut );

	return $tips;
}

/** 供模板直接调用：天气 + 提醒 + 到访提示，一次取齐。 */
function xb_today() {
	$w = xb_get_weather();
	if ( ! $w ) return null;
	$w['tips'] = xb_weather_tips( $w );

	// 到访提示：结合日落时间与降雨
	$visit = '';
	if ( ! empty( $w['sunset'] ) ) {
		$rain = isset( $w['rain'] ) ? (int) $w['rain'] : 0;
		if ( $rain >= 70 )     $visit = '今日多雨，到访建议改期或备好雨具';
		elseif ( $rain >= 40 ) $visit = '可能有雨，到访请备伞，穿防滑鞋';
		else                   $visit = '天气适宜到访，' . $w['sunset'] . ' 日落前光线最好';
	}
	$w['visit'] = $visit;
	return $w;
}

/** 天气图标：内联 SVG，随天气状况切换。stroke 用 currentColor 便于配色。 */
function xb_weather_icon( $desc ) {
	$s = 'viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"';
	$sun  = '<circle cx="24" cy="24" r="8"/><path d="M24 6v4M24 38v4M6 24h4M38 24h4M11.5 11.5l2.8 2.8M33.7 33.7l2.8 2.8M36.5 11.5l-2.8 2.8M14.3 33.7l-2.8 2.8"/>';
	$cloud = '<path d="M14 32h20a7 7 0 0 0 .6-14A10 10 0 0 0 15 19.5 6.5 6.5 0 0 0 14 32z"/>';
	$rain  = '<path d="M14 27h20a7 7 0 0 0 .6-14A10 10 0 0 0 15 14.5 6.5 6.5 0 0 0 14 27z"/><path d="M18 33l-2 6M25 33l-2 6M32 33l-2 6"/>';
	$snow  = '<path d="M14 27h20a7 7 0 0 0 .6-14A10 10 0 0 0 15 14.5 6.5 6.5 0 0 0 14 27z"/><path d="M18 34v4M16 36h4M28 34v4M26 36h4"/>';
	$fog   = '<path d="M14 24h20a7 7 0 0 0 .6-14A10 10 0 0 0 15 11.5 6.5 6.5 0 0 0 14 24z"/><path d="M11 31h26M14 37h20"/>';
	$haze  = '<circle cx="24" cy="20" r="7"/><path d="M9 31h30M13 37h22"/>';
	$bolt  = '<path d="M14 25h20a7 7 0 0 0 .6-14A10 10 0 0 0 15 12.5 6.5 6.5 0 0 0 14 25z"/><path d="M25 29l-6 9h6l-2 7 8-11h-6z"/>';

	if ( preg_match( '/雷/', $desc ) )        $inner = $bolt;
	elseif ( preg_match( '/雪|雨夹/', $desc ) ) $inner = $snow;
	elseif ( preg_match( '/雨/', $desc ) )     $inner = $rain;
	elseif ( preg_match( '/霾|尘/', $desc ) )  $inner = $haze;
	elseif ( preg_match( '/雾/', $desc ) )     $inner = $fog;
	elseif ( preg_match( '/阴/', $desc ) )     $inner = $cloud;
	elseif ( preg_match( '/多云/', $desc ) )   $inner = '<circle cx="17" cy="17" r="6"/><path d="M17 5v3M5 17h3M8.5 8.5l2 2"/>' . $cloud;
	else                                      $inner = $sun;

	return '<svg class="tb-ico" ' . $s . ' aria-hidden="true">' . $inner . '</svg>';
}

/** 三类提醒各自的图标 */
function xb_tip_icon( $k ) {
	$s = 'viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"';
	$icons = array(
		'cloth' => '<path d="M8 3l4 2 4-2 4 3-2 3v12H6V9L4 6z"/>',
		'rain'  => '<path d="M12 3a7 7 0 0 1 7 7H5a7 7 0 0 1 7-7z"/><path d="M12 10v8a2.5 2.5 0 0 0 5 0"/>',
		'uv'    => '<circle cx="12" cy="12" r="4"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2"/>',
	);
	$inner = isset( $icons[ $k ] ) ? $icons[ $k ] : $icons['uv'];
	return '<svg class="tip-ico" ' . $s . ' aria-hidden="true">' . $inner . '</svg>';
}

/** 渲染「今日农场」信息带。无数据时返回空字符串（不留空壳、不显示错误）。 */
function xb_today_band() {
	$w = xb_today();
	if ( ! $w || empty( $w['desc'] ) ) return '';

	$e = function ( $v ) { return esc_html( (string) $v ); };

	// 农历（服务端算不了，交给前端 Intl 填，占位不显示"获取中"）
	$date_txt = date_i18n( 'n月j日 l', current_time( 'timestamp' ) );

	$out  = '<section class="today" id="today" aria-label="今日天气与出行提醒">';
	$out .= '<div class="wrap today-in">';

	// ── 左：今日天气
	$out .= '<div class="td-now rv">';
	$out .= '<div class="td-head"><span class="td-eyebrow">今日 · 福州</span>';
	$out .= '<span class="td-date" id="td-date">' . $e( $date_txt ) . '</span></div>';
	$out .= '<div class="td-main">';
	$out .= xb_weather_icon( $w['desc'] );
	$out .= '<div class="td-temp"><b>' . $e( $w['temp'] ) . '</b><i>°C</i></div>';
	$out .= '<div class="td-desc"><strong>' . $e( $w['desc'] ) . '</strong>';
	if ( null !== $w['feels'] ) $out .= '<span>体感 ' . $e( $w['feels'] ) . '°</span>';
	$out .= '</div></div>';
	$out .= '<div class="td-meta">';
	if ( null !== $w['lo'] && null !== $w['hi'] ) {
		$out .= '<span>今日 ' . $e( $w['lo'] ) . '° ~ ' . $e( $w['hi'] ) . '°</span>';
	}
	if ( null !== $w['humidity'] ) $out .= '<span>湿度 ' . $e( $w['humidity'] ) . '%</span>';
	if ( null !== $w['wind'] )     $out .= '<span>风速 ' . $e( $w['wind'] ) . ' km/h</span>';
	$out .= '</div></div>';

	// ── 中：三条生活提醒
	if ( ! empty( $w['tips'] ) ) {
		$out .= '<div class="td-tips">';
		foreach ( $w['tips'] as $i => $t ) {
			$out .= '<div class="td-tip rv" style="--d:' . ( $i * 90 ) . 'ms">';
			$out .= xb_tip_icon( $t['k'] );
			$out .= '<div class="tip-b"><em>' . $e( $t['label'] ) . '</em><span>' . $e( $t['text'] ) . '</span></div>';
			$out .= '</div>';
		}
		$out .= '</div>';
	}

	// ── 右：到访提示
	$out .= '<div class="td-visit rv">';
	if ( ! empty( $w['sunrise'] ) && ! empty( $w['sunset'] ) ) {
		$out .= '<div class="tv-sun"><span>日出 ' . $e( $w['sunrise'] ) . '</span><span>日落 ' . $e( $w['sunset'] ) . '</span></div>';
	}
	if ( ! empty( $w['visit'] ) ) {
		$out .= '<p class="tv-txt">' . $e( $w['visit'] ) . '</p>';
	}
	$out .= '<a class="tv-link" href="' . esc_url( home_url( '/visit/' ) ) . '">查看到访路线<span>→</span></a>';
	$out .= '</div>';

	$out .= '</div></section>';
	return $out;
}

/* ==================== 自定义文章类型 ==================== */
function xb_register_cpt() {
	// 产品（牛肉/茶油）
	register_post_type( 'product', array(
		'labels'      => array(
			'name'          => '产品',
			'singular_name' => '产品',
			'add_new'       => '新增产品',
			'add_new_item'  => '新增产品',
			'edit_item'     => '编辑产品',
		),
		'public'       => true,
		'menu_icon'    => 'dashicons-cart',
		'menu_position'=> 5,
		'supports'     => array( 'title', 'editor', 'thumbnail' ),
		'rewrite'      => array( 'slug' => 'product' ),
		'has_archive'  => true,
	) );

	// 证照档案
	register_post_type( 'cert', array(
		'labels'      => array( 'name' => '证照档案', 'singular_name' => '证照' ),
		'public'       => true,
		'menu_icon'    => 'dashicons-shield-alt',
		'supports'     => array( 'title', 'editor', 'thumbnail' ),
		'rewrite'      => array( 'slug' => 'cert' ),
		'has_archive'  => true,
	) );

	// 节气日志
	register_post_type( 'journal', array(
		'labels'      => array( 'name' => '节气日志', 'singular_name' => '日志' ),
		'public'       => true,
		'menu_icon'    => 'dashicons-calendar-alt',
		'supports'     => array( 'title', 'editor', 'thumbnail' ),
		'rewrite'      => array( 'slug' => 'journal' ),
		'has_archive'  => true,
	) );

	// 煎烤食谱
	register_post_type( 'recipe', array(
		'labels'      => array( 'name' => '煎烤食谱', 'singular_name' => '食谱' ),
		'public'       => true,
		'menu_icon'    => 'dashicons-food',
		'supports'     => array( 'title', 'editor', 'thumbnail' ),
		'rewrite'      => array( 'slug' => 'recipe' ),
		'has_archive'  => true,
	) );
}
add_action( 'init', 'xb_register_cpt' );

/* ==================== 客户留言落库（已移交插件） ====================
 * 询价 / 预约 / 集采 / 投稿四类表单的收单、落库、后台审核与发布，
 * 统一由 xb-farm-core 插件实现：
 *   - CPT：xb_message（投稿，pending→publish）/ xb_inquiry（询价，私有）
 *   - 收单：admin-ajax action=xb_submit（nonce + 蜜罐 + 30s 限频 + 校验）
 *   - 后台：行内「通过并发布」+ 庄主回复；联系方式永不公开，照片审核前 private。
 * 主题不再注册 inquiry 类型与 xb_inquiry ajax，避免与插件双重收件箱、双重提交。
 * 停用插件即整体回滚。详见 docs/09 §六、§七。
 */

/* ==================== 导航高亮映射 ==================== */
// 根据当前页面/文章返回导航项键（home/beef/tea/journal/certs/visit/supply/b2b）
function xb_active_section() {
	if ( is_front_page() || is_home() ) return 'home';
	if ( is_singular( 'product' ) ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		return ( 0 === strpos( $slug, 'oil' ) ) ? 'tea' : 'beef';
	}
	if ( is_singular( array( 'post', 'recipe', 'journal' ) ) ) return 'journal';
	if ( is_post_type_archive( 'product' ) ) return 'beef';
	if ( is_post_type_archive( 'cert' ) || is_singular( 'cert' ) || is_page( 'certs' ) ) return 'certs';
	if ( is_page( 'visit' ) ) return 'visit';
	// b2b 已并入「批发合作」，高亮跟随 supply
	if ( is_page( array( 'supply', 'b2b' ) ) ) return 'supply';
	if ( is_page( array( 'beef', 'tea', 'learn', 'journal', 'kitchen', 'talk' ) ) ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		if ( 'beef' === $slug ) return 'beef';
		if ( 'tea' === $slug ) return 'tea';
		return 'journal';
	}
	return 'home';
}

/* ==================== 页面模板输出辅助 ==================== */
// 输出 <head> 内的 og / canonical（title 由 title-tag 处理）
function xb_head_meta() {
	$desc = '';
	if ( is_singular() ) {
		$desc = get_the_excerpt();
		// 页面（page）没有摘要，原先一律落到公共文案，27 个页面 meta description 全同。
		// 这里从正文抽前 110 字兜底，至少每页描述不同。
		if ( '' === $desc ) {
			$raw = (string) get_post_field( 'post_content', get_queried_object_id() );
			$raw = wp_strip_all_tags( strip_shortcodes( $raw ) );
			$raw = trim( preg_replace( '/\s+/u', ' ', $raw ) );
			if ( '' !== $raw ) $desc = mb_substr( $raw, 0, 110 );
		}
	}
	if ( '' === $desc ) {
		$desc = '福州霞拔牛场：西门塔尔牛生态栏养与霞拔茶山高山油茶两条独立业务线，各有各的标准与供应链。';
	}
	$url = ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
	?>
<meta name="description" content="<?php echo esc_attr( $desc ); ?>">
<link rel="canonical" href="<?php echo esc_url( $url ); ?>">
<link rel="icon" type="image/svg+xml" href="<?php echo esc_url( get_template_directory_uri() . '/assets/favicon.svg' ); ?>">
<link rel="icon" type="image/png" sizes="48x48" href="<?php echo esc_url( get_template_directory_uri() . '/assets/favicon.png' ); ?>">
<link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/apple-touch-icon.png' ); ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="福州霞拔牛场">
<meta property="og:title" content="<?php echo esc_attr( wp_get_document_title() ); ?>">
<meta property="og:description" content="<?php echo esc_attr( $desc ); ?>">
<meta property="og:url" content="<?php echo esc_url( $url ); ?>">
<meta property="og:image" content="<?php echo esc_url( get_template_directory_uri() . '/assets/og-default.jpg' ); ?>">
<script>document.documentElement.className+=" js";setTimeout(function(){try{if(window.__xbRv)return;var e=document.querySelectorAll(".rv:not(.in)");for(var i=0;i<e.length;i++)e[i].classList.add("in")}catch(e){}},3000);</script>
	<?php
}
add_action( 'wp_head', 'xb_head_meta', 1 );
