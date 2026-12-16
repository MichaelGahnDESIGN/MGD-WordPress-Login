<?php
defined( 'ABSPATH' ) || exit;

/** Alles was auf wp-login.php passiert: Styles, Hintergrund, Texte, Vorschau. */
final class MGD_Login_Frontend {
	private static array $s = array();
	private static string $tpl = 'aurora';

	public static function register(): void {
		add_action( 'login_init', array( self::class, 'preview' ), 1 );
		add_action( 'login_init', array( self::class, 'load' ), 2 );
		add_action( 'login_enqueue_scripts', array( self::class, 'enqueue' ), 20 );
		add_filter( 'login_body_class', array( self::class, 'body_class' ) );
		add_filter( 'login_headertext', array( self::class, 'header_text' ) );
		add_filter( 'login_headerurl', array( self::class, 'header_url' ) );
		add_filter( 'login_message', array( self::class, 'message' ) );
		add_action( 'login_header', array( self::class, 'background' ) );
		add_action( 'login_footer', array( self::class, 'footer' ) );
	}

	public static function load(): void {
		self::$s   = MGD_Login_Settings::get();
		self::$tpl = MGD_Login_Templates::usable( (string) self::$s['template'] );
	}

	/** Live-Vorschau für das Backend: nur Admin mit gültigem Nonce, zeigt ein Fake-Formular */
	public static function preview(): void {
		if ( ! isset( $_GET['mgd_login_preview'] ) ) {
			return;
		}
		$nonce = isset( $_POST['mgd_preview_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['mgd_preview_nonce'] ) ) : '';
		if ( ! current_user_can( 'manage_options' ) || ! wp_verify_nonce( $nonce, 'mgd_login_preview' ) ) {
			wp_die( 'Vorschau nicht erlaubt.', '', array( 'response' => 403 ) );
		}
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- wird in sanitize() geprüft
		$draft = isset( $_POST['mgd_login_settings'] ) && is_array( $_POST['mgd_login_settings'] ) ? wp_unslash( $_POST['mgd_login_settings'] ) : array();
		MGD_Login_Settings::set_override( $draft );
		self::load();

		// Kern-Texte aus WordPress, damit die Vorschau in jeder Sprache stimmt
		// phpcs:disable WordPress.WP.I18n.TextDomainMismatch,WordPress.WP.I18n.MissingArgDomain
		$s      = MGD_Login_Settings::get();
		$sample = '' !== $s['m_bg'] . $s['m_text'] . $s['m_border_c'] ? '<p class="message">So sieht eine Meldung aus.</p>' : '';
		login_header( __( 'Log In' ), $sample, null );
		?>
		<form name="loginform" id="loginform" action="#" method="post" onsubmit="return false;">
			<p><label for="user_login"><?php echo esc_html__( 'Username or Email Address' ); ?></label>
			<input type="text" name="log" id="user_login" class="input" value="" size="20" autocomplete="off"></p>
			<div class="user-pass-wrap"><label for="user_pass"><?php echo esc_html__( 'Password' ); ?></label>
				<div class="wp-pwd"><input type="password" name="pwd" id="user_pass" class="input password-input" value="" size="20" autocomplete="off">
				<button type="button" class="button button-secondary wp-hide-pw hide-if-no-js" aria-label="<?php echo esc_attr__( 'Show password' ); ?>"><span class="dashicons dashicons-visibility" aria-hidden="true"></span></button></div></div>
			<p class="forgetmenot"><input name="rememberme" type="checkbox" id="rememberme" value="forever"> <label for="rememberme"><?php echo esc_html__( 'Remember Me' ); ?></label></p>
			<p class="submit"><input type="submit" name="wp-submit" id="wp-submit" class="button button-primary button-large" value="<?php echo esc_attr__( 'Log In' ); ?>"></p>
		</form>
		<p id="nav"><a href="#" onclick="return false;"><?php echo esc_html__( 'Lost your password?' ); ?></a></p>
		<?php
		login_footer( 'user_login' );
		// phpcs:enable
		exit;
	}

	public static function enqueue(): void {
		if ( empty( self::$s ) ) {
			self::load();
		}
		$tpl = MGD_Login_Templates::get( self::$tpl );
		wp_enqueue_style( 'mgd-login-base', MGD_LOGIN_URL . 'assets/login-base.css', array( 'login' ), MGD_LOGIN_VERSION );
		wp_enqueue_style( 'mgd-login-tpl-' . self::$tpl, $tpl['css'], array( 'mgd-login-base' ), $tpl['ver'] );
		if ( ! empty( $tpl['js'] ) && ! empty( self::$s['animation'] ) ) {
			wp_enqueue_script( 'mgd-login-tpl-' . self::$tpl, $tpl['js'], array(), $tpl['ver'], true );
		}
		// Partikel, Lichtkegel, 3D-Neigung > ein Script für alles, nur wenn was an ist
		$fx = MGD_Login_Templates::fx( self::$tpl, self::$s );
		if ( ! empty( self::$s['animation'] ) && ( 'none' !== $fx['particles'] || 'on' === $fx['light'] || 'tilt' === $fx['card_fx'] ) ) {
			wp_enqueue_script( 'mgd-login-fx', MGD_LOGIN_URL . 'assets/js/effects.js', array(), MGD_LOGIN_VERSION, true );
			$conf = array(
				'particles' => $fx['particles'],
				'amount'    => round( (int) self::$s['particle_amount'] / 100, 2 ),
				'light'     => 'on' === $fx['light'],
				'tilt'      => 'tilt' === $fx['card_fx'],
			);
			wp_add_inline_script( 'mgd-login-fx', 'window.MGDLoginFX=' . wp_json_encode( $conf ) . ';', 'before' );
		}
		$css = self::variables( $tpl );
		// eigene Karte + Feinschliff, vor dem eigenen CSS
		$css .= "\n" . MGD_Login_Styles::css( self::$s, self::values( $tpl ) );
		if ( '' !== self::$s['custom_css'] ) {
			$css .= "\n" . MGD_Login_Settings::clean_css( self::$s['custom_css'] );
		}
		wp_add_inline_style( 'mgd-login-tpl-' . self::$tpl, str_ireplace( '</style', '', $css ) );
	}

	/** Template-Standard + eigene Werte */
	private static function values( array $tpl ): array {
		$v = $tpl['vars'];
		foreach ( array( 'bg1', 'bg2', 'accent', 'card', 'text', 'card_opacity', 'radius', 'blur', 'card_width', 'overlay' ) as $key ) {
			if ( '' !== self::$s[ $key ] ) {
				$v[ $key ] = self::$s[ $key ];
			}
		}
		return $v;
	}

	private static function variables( array $tpl ): string {
		$s = self::$s;
		$v = self::values( $tpl );
		$fonts = MGD_Login_Settings::fonts();
		$font  = $fonts[ $s['font'] ][1] ?? $fonts['system'][1];
		$logo  = $s['logo_id'] ? wp_get_attachment_image_url( (int) $s['logo_id'], 'full' ) : '';
		$bg    = $s['bg_id'] ? wp_get_attachment_image_url( (int) $s['bg_id'], 'full' ) : '';
		$mode  = MGD_Login_Settings::bg_modes()[ $s['bg_mode'] ] ?? MGD_Login_Settings::bg_modes()['cover'];
		$pos   = MGD_Login_Settings::bg_positions()[ $s['bg_pos'] ] ?? MGD_Login_Settings::bg_positions()['center'];
		$url   = static fn( string $u ): string => 'url("' . str_replace( array( '"', '\\', "\n", "\r" ), array( '%22', '%5C', '', '' ), esc_url_raw( $u ) ) . '")';

		$decl = array(
			'--mgd-bg1'        => $v['bg1'],
			'--mgd-bg2'        => $v['bg2'],
			'--mgd-accent'     => $v['accent'],
			'--mgd-card'       => $v['card'],
			'--mgd-text'       => $v['text'],
			'--mgd-btn-text'   => self::contrast( (string) $v['accent'] ),
			'--mgd-card-pct'   => (int) $v['card_opacity'] . '%',
			'--mgd-radius'     => (int) $v['radius'] . 'px',
			'--mgd-blur'       => (int) $v['blur'] . 'px',
			'--mgd-card-width' => (int) $v['card_width'] . 'px',
			'--mgd-overlay'    => (int) $v['overlay'] . '%',
			'--mgd-speed'      => (string) round( (int) $s['speed'] / 100, 2 ),
			'--mgd-logo-h'     => (int) $s['logo_height'] . 'px',
			'--mgd-logo-ratio' => (string) self::logo_ratio( (int) $s['logo_id'] ),
			'--mgd-font'       => $font,
			'--mgd-logo'       => $logo ? $url( $logo ) : 'none',
			'--mgd-bg-image'   => $bg ? $url( $bg ) : 'none',
			'--mgd-bg-size'    => $mode[1],
			'--mgd-bg-repeat'  => $mode[2],
			'--mgd-bg-pos'     => $pos[1],
		);
		$out = '';
		foreach ( $decl as $name => $value ) {
			$out .= $name . ':' . $value . ';';
		}
		return 'html body.login.mgd-login{' . $out . '}';
	}

	/** Seitenverhältnis vom Logo, damit "Logo-Höhe" auch bei breiten Logos greift */
	public static function logo_ratio( int $id ): float {
		$fallback = 3.0;
		if ( ! $id ) {
			return $fallback;
		}
		$meta = wp_get_attachment_metadata( $id );
		if ( is_array( $meta ) && ! empty( $meta['width'] ) && ! empty( $meta['height'] ) ) {
			return self::clamp_ratio( (float) $meta['width'] / (float) $meta['height'] );
		}
		// SVG hat meist keine Maße in WP > viewBox aus der Datei lesen
		$file = get_attached_file( $id );
		if ( ! is_string( $file ) || ! str_ends_with( strtolower( $file ), '.svg' ) || ! is_readable( $file ) ) {
			return $fallback;
		}
		$head = (string) file_get_contents( $file, false, null, 0, 8192 );
		if ( preg_match( '/viewBox\s*=\s*["\']\s*[-\d.]+[\s,]+[-\d.]+[\s,]+([\d.]+)[\s,]+([\d.]+)/i', $head, $m ) && (float) $m[2] > 0 ) {
			return self::clamp_ratio( (float) $m[1] / (float) $m[2] );
		}
		if ( preg_match( '/<svg[^>]*\swidth\s*=\s*["\']([\d.]+)[^>]*\sheight\s*=\s*["\']([\d.]+)/i', $head, $m ) && (float) $m[2] > 0 ) {
			return self::clamp_ratio( (float) $m[1] / (float) $m[2] );
		}
		return $fallback;
	}

	private static function clamp_ratio( float $r ): float {
		return round( max( 0.2, min( 12.0, $r ) ), 4 );
	}

	/** Schwarz oder Weiß, je nachdem was auf der Farbe besser lesbar ist */
	public static function contrast( string $hex ): string {
		$hex = ltrim( $hex, '#' );
		if ( 3 === strlen( $hex ) ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}
		if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
			return '#ffffff';
		}
		$lin = static function ( int $c ): float {
			$c /= 255;
			return $c <= 0.03928 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 );
		};
		$l = 0.2126 * $lin( hexdec( substr( $hex, 0, 2 ) ) ) + 0.7152 * $lin( hexdec( substr( $hex, 2, 2 ) ) ) + 0.0722 * $lin( hexdec( substr( $hex, 4, 2 ) ) );
		return $l > 0.36 ? '#10141a' : '#ffffff';
	}

	public static function body_class( array $classes ): array {
		$classes[] = 'mgd-login';
		$classes[] = 'mgd-t-' . self::$tpl;
		if ( empty( self::$s['animation'] ) ) {
			$classes[] = 'mgd-no-anim';
		}
		if ( self::$s['bg_id'] ) {
			$classes[] = 'mgd-has-bg';
		}
		$classes[] = self::$s['logo_id'] ? 'mgd-logo-image' : 'mgd-logo-' . self::$s['logo_mode'];
		$fx        = MGD_Login_Templates::fx( self::$tpl, self::$s );
		$classes[] = 'mgd-pos-' . $fx['position'];
		$classes[] = 'mgd-card-' . $fx['card_fx'];
		$classes[] = 'mgd-fx-' . $fx['particles'];
		if ( 'on' === $fx['light'] ) {
			$classes[] = 'mgd-light';
		}
		if ( self::$s['hide_back'] ) {
			$classes[] = 'mgd-hide-back';
		}
		return $classes;
	}

	// Ohne eigenes Logo steht der Seitenname als Text
	public static function header_text( string $text ): string {
		return ( self::$s['logo_id'] || 'name' !== self::$s['logo_mode'] ) ? $text : get_bloginfo( 'name' );
	}

	public static function header_url( string $url ): string {
		return home_url( '/' );
	}

	public static function message( string $message ): string {
		$title = self::$s['title'];
		$sub   = self::$s['subtitle'];
		if ( '' === $title && '' === $sub ) {
			return $message;
		}
		$html = '<div class="mgd-login-welcome">';
		if ( '' !== $title ) {
			$html .= '<h2>' . esc_html( $title ) . '</h2>';
		}
		if ( '' !== $sub ) {
			$html .= '<p>' . esc_html( $sub ) . '</p>';
		}
		return $html . '</div>' . $message;
	}

	/** Hintergrund-Ebene mit Animationsformen, kommt direkt nach <body> */
	public static function background(): void {
		// 6 Ebenen für die Layouts, nicht jedes nutzt alle
		echo '<div class="mgd-login-bg" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span><span></span>';
		echo '<div class="mgd-login-hero"><strong>' . esc_html( get_bloginfo( 'name' ) ) . '</strong>';
		if ( '' !== self::$s['subtitle'] ) {
			echo '<em>' . esc_html( self::$s['subtitle'] ) . '</em>';
		}
		echo '</div></div>';
	}

	public static function footer(): void {
		// WP fokussiert das Feld per setTimeout > Seite scrollt, Logo oben weg. Fokus ja, scrollen nein
		echo '<script>(function(){["user_login","user_pass","user_email"].forEach(function(id){var el=document.getElementById(id);if(!el){return;}var f=el.focus;el.focus=function(o){f.call(el,Object.assign({preventScroll:true},o||{}));};});})();</script>';
		if ( '' === self::$s['footer'] ) {
			return;
		}
		echo '<div class="mgd-login-footer">' . wp_kses_post( self::$s['footer'] ) . '</div>';
	}
}
