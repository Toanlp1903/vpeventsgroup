<?php
/**
 * Plugin Name: VP Events — Lop bao ve bat buoc
 * Description: Cac bien phap bao mat duoc rut ra truc tiep tu vu xam nhap thang 1 va thang 7/2026. Nam trong mu-plugins nen LUON tu kich hoat va KHONG the tat tu trang quan tri.
 * Version:     1.0
 * Author:      Incident response
 *
 * ---------------------------------------------------------------------------
 * VI SAO DAT O DAY?
 *   - mu-plugins tu chay, khong can kich hoat, khong hien trong danh sach
 *     plugin de tat -> ke tan cong chiem duoc admin cung khong vo hieu hoa duoc.
 *   - Thu muc nay NAM TRONG wp-content nen di theo ban export All-in-One
 *     WP Migration. wp-config.php va .htaccess goc thi KHONG.
 * ---------------------------------------------------------------------------
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =========================================================================
 * 1. CAM SUA FILE TU TRANG QUAN TRI
 *
 * Vu vua roi ke tan cong co tai khoan admin ('zetgifari'). Hai hang nay
 * khien chiem duoc admin cung khong dan duoc ma doc vao theme/plugin.
 * ========================================================================= */
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
	define( 'DISALLOW_FILE_EDIT', true );
}

/* =========================================================================
 * 2. CHAN UPLOAD FILE THUC THI DUOC
 *
 * Lop nay bo tro cho wp-content/uploads/.htaccess. Neu host dung Nginx
 * (khong doc .htaccess) thi day van con tac dung.
 * ========================================================================= */
const VP_EXT_CAM = array(
	'php', 'php1', 'php2', 'php3', 'php4', 'php5', 'php6', 'php7', 'php8',
	'phps', 'phtml', 'phtm', 'pht', 'phar', 'inc',
	'cgi', 'pl', 'py', 'sh', 'bash', 'asp', 'aspx', 'jsp', 'exe', 'dll', 'htaccess',
);

/** Chan theo duoi file khi upload */
add_filter(
	'wp_handle_upload_prefilter',
	function ( $file ) {
		$ten   = strtolower( $file['name'] );
		$phan  = explode( '.', $ten );
		array_shift( $phan ); // bo phan ten, chi xet cac duoi

		foreach ( $phan as $ext ) {
			if ( in_array( $ext, VP_EXT_CAM, true ) ) {
				$file['error'] = sprintf(
					'Khong cho phep tai len file co duoi ".%s". Thu muc upload chi dung cho hinh anh va tai lieu.',
					$ext
				);
				break;
			}
		}
		return $file;
	}
);

/** Go cac kieu file nguy hiem khoi danh sach duoc phep */
add_filter(
	'upload_mimes',
	function ( $mimes ) {
		foreach ( array_keys( $mimes ) as $key ) {
			foreach ( explode( '|', $key ) as $ext ) {
				if ( in_array( strtolower( $ext ), VP_EXT_CAM, true ) ) {
					unset( $mimes[ $key ] );
					break;
				}
			}
		}
		return $mimes;
	},
	PHP_INT_MAX
);

/* =========================================================================
 * 3. CANH BAO KHI CO TAI KHOAN QUAN TRI MOI
 *
 * Day la bien phap nham thang vao cach ke tan cong da lam: tao tai khoan
 * 'zetgifari' quyen administrator luc 07/07/2026 05:35 va ton tai nhieu thang
 * ma khong ai biet.
 * ========================================================================= */

/** Gui canh bao toi email quan tri */
function vp_canh_bao( $tieu_de, $noi_dung ) {
	$to = get_option( 'admin_email' );
	if ( ! $to ) {
		return;
	}
	$noi_dung .= "\n\n-- \n";
	$noi_dung .= 'Site  : ' . home_url() . "\n";
	$noi_dung .= 'Thoi gian: ' . current_time( 'mysql' ) . "\n";
	$noi_dung .= 'IP    : ' . ( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'khong ro' ) . "\n";
	@wp_mail( $to, '[Bao mat] ' . $tieu_de, $noi_dung );

	// Ghi log ke ca khi email that bai (host local thuong khong gui duoc).
	error_log( '[VP-SECURITY] ' . $tieu_de . ' | ' . str_replace( "\n", ' ', $noi_dung ) );
}

/** Tai khoan moi duoc tao voi quyen admin */
add_action(
	'user_register',
	function ( $user_id ) {
		$u = get_userdata( $user_id );
		if ( $u && in_array( 'administrator', (array) $u->roles, true ) ) {
			vp_canh_bao(
				'Tai khoan QUAN TRI moi vua duoc tao',
				"Tai khoan: {$u->user_login}\nEmail: {$u->user_email}\n\n"
				. "Neu khong phai ban tao, day rat co the la tai khoan cua hau. Hay kiem tra ngay."
			);
		}
	},
	10,
	1
);

/** Tai khoan cu duoc NANG len quyen admin */
add_action(
	'set_user_role',
	function ( $user_id, $role, $old_roles ) {
		if ( 'administrator' === $role && ! in_array( 'administrator', (array) $old_roles, true ) ) {
			$u = get_userdata( $user_id );
			vp_canh_bao(
				'Tai khoan vua duoc NANG len quyen quan tri',
				"Tai khoan: {$u->user_login}\nEmail: {$u->user_email}\n"
				. 'Quyen cu: ' . implode( ', ', (array) $old_roles ) . "\n"
			);
		}
	},
	10,
	3
);

/* =========================================================================
 * 4. CHAN DO TIM TEN DANG NHAP (user enumeration)
 *
 * Ke tan cong thuong do ten dang nhap truoc khi thu mat khau.
 * Chi chan voi khach chua dang nhap; nguoi dung hop le khong bi anh huong.
 * ========================================================================= */

/**
 * Chan ?author=1 VA ca trang luu tru tac gia /author/ten-dang-nhap/.
 *
 * Do uu tien 0: phai chay TRUOC redirect_canonical (uu tien 10) cua WordPress.
 * Neu de mac dinh, WordPress se doi ?author=1 thanh /author/admin/ va lo
 * ten dang nhap ngay trong header Location truoc khi hook nay kip chan.
 */
add_action(
	'template_redirect',
	function () {
		if ( is_user_logged_in() ) {
			return;
		}
		if ( isset( $_GET['author'] ) || is_author() ) {
			wp_safe_redirect( home_url(), 301 );
			exit;
		}
	},
	0
);

/** Chan REST API /wp/v2/users voi khach */
add_filter(
	'rest_authentication_errors',
	function ( $ket_qua ) {
		if ( ! empty( $ket_qua ) ) {
			return $ket_qua;
		}
		$duong_dan = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
		if ( ! is_user_logged_in() && false !== stripos( $duong_dan, '/wp/v2/users' ) ) {
			return new WP_Error( 'rest_forbidden', 'Khong duoc phep.', array( 'status' => 401 ) );
		}
		return $ket_qua;
	}
);

/** Khong tiet lo tai khoan nao ton tai khi dang nhap sai */
add_filter(
	'login_errors',
	function () {
		return 'Ten dang nhap hoac mat khau khong dung.';
	}
);

/* =========================================================================
 * 5. TAT XML-RPC
 *
 * Cong nay chu yeu de brute-force mat khau va khuech dai tan cong.
 * Site nay khong dung Jetpack hay app di dong nen tat duoc an toan.
 * ========================================================================= */
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter(
	'wp_headers',
	function ( $headers ) {
		unset( $headers['X-Pingback'] );
		return $headers;
	}
);

/* =========================================================================
 * 6. GIAU THONG TIN PHIEN BAN
 *
 * Bot tu dong doc phien ban WordPress de chon dung ma khai thac.
 * ========================================================================= */
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

/* =========================================================================
 * 7. THEO DOI FILE PHP LA XUAT HIEN
 *
 * Day la bien phap dang le da phat hien vu tan cong ngay trong ngay:
 * 9 webshell duoc tao cung luc 18:12 ngay 31/01/2026 nhung khong ai biet
 * suot 5,5 thang.
 *
 * Cach hoat dong: moi 24 gio quet mot lan, so sanh danh sach file .php voi
 * lan quet truoc. Co file MOI trong wp-admin / wp-includes / uploads thi
 * gui canh bao. Chay sau khi da tra trang cho khach nen khong lam cham site.
 * ========================================================================= */
function vp_quet_file_la() {
	$goc = array(
		ABSPATH . 'wp-admin',
		ABSPATH . WPINC,
		WP_CONTENT_DIR . '/uploads',
	);

	$hien_tai = array();
	foreach ( $goc as $thu_muc ) {
		if ( ! is_dir( $thu_muc ) ) {
			continue;
		}
		try {
			$it = new RecursiveIteratorIterator(
				new RecursiveDirectoryIterator( $thu_muc, FilesystemIterator::SKIP_DOTS ),
				RecursiveIteratorIterator::LEAVES_ONLY,
				RecursiveIteratorIterator::CATCH_GET_CHILD
			);
			foreach ( $it as $f ) {
				if ( $f->isFile() && 'php' === strtolower( $f->getExtension() ) ) {
					$hien_tai[] = str_replace( ABSPATH, '', $f->getPathname() );
				}
			}
		} catch ( Exception $e ) {
			return; // khong doc duoc thi bo qua, khong lam gay site
		}
	}
	sort( $hien_tai );

	$truoc_do = get_option( 'vp_danh_sach_php' );

	// Lan chay dau tien: chi luu lam moc so sanh, khong canh bao.
	if ( ! is_array( $truoc_do ) ) {
		update_option( 'vp_danh_sach_php', $hien_tai, false );
		return;
	}

	$moi = array_diff( $hien_tai, $truoc_do );
	if ( ! empty( $moi ) ) {
		$ds = implode( "\n  ", array_slice( $moi, 0, 40 ) );
		if ( count( $moi ) > 40 ) {
			$ds .= "\n  ... va " . ( count( $moi ) - 40 ) . ' file khac';
		}
		vp_canh_bao(
			'Phat hien ' . count( $moi ) . ' file PHP MOI',
			"Cac file PHP sau vua xuat hien:\n\n  {$ds}\n\n"
			. "Neu ban vua cap nhat WordPress hoac plugin thi day la binh thuong.\n"
			. "Neu KHONG, rat co the site da bi cai ma doc — hay kiem tra ngay."
		);
	}

	update_option( 'vp_danh_sach_php', $hien_tai, false );
}

add_action(
	'shutdown',
	function () {
		// Chan lai: 24 gio moi quet mot lan.
		if ( get_transient( 'vp_da_quet' ) ) {
			return;
		}
		set_transient( 'vp_da_quet', 1, DAY_IN_SECONDS );

		// Tra trang cho khach truoc roi moi quet, de khong lam cham trai nghiem.
		if ( function_exists( 'fastcgi_finish_request' ) ) {
			fastcgi_finish_request();
		}
		vp_quet_file_la();
	},
	PHP_INT_MAX
);
