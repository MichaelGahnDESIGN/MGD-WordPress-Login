<?php
/**
 * Schneller Test ohne WordPress-Installation: php tests/settings.php
 * Prüft Bereinigung der Einstellungen und Kontrastfarbe.
 */
define( 'ABSPATH', __DIR__ );
define( 'MGD_LOGIN_URL', 'http://x/' );
define( 'MGD_LOGIN_VERSION', 'test' );

// Minimale WordPress-Ersatzfunktionen
function sanitize_key( $k ) { return strtolower( preg_replace( '/[^a-z0-9_\-]/i', '', (string) $k ) ); }
function sanitize_hex_color( $c ) { return preg_match( '/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/', (string) $c ) ? $c : ''; }
function sanitize_text_field( $s ) { return trim( strip_tags( (string) $s ) ); }
function wp_strip_all_tags( $s ) { return trim( strip_tags( (string) $s ) ); }
function wp_kses( $s, $a ) { return strip_tags( (string) $s, '<a><strong><em><br>' ); }
function absint( $n ) { return abs( (int) $n ); }
function wp_attachment_is_image( $id ) { return 7 === (int) $id; }
function apply_filters( $t, $v ) { return $v; }
// Logo-Seitenverhältnis: 11 = PNG mit Maßen, 12 = SVG mit viewBox, 13 = SVG ohne alles
function wp_get_attachment_metadata( $id ) { return 11 === $id ? array( 'width' => 600, 'height' => 150 ) : array(); }
function get_attached_file( $id ) { return $GLOBALS['mgd_test_files'][ $id ] ?? false; }
$GLOBALS['mgd_test_files'] = array( 12 => tempnam( sys_get_temp_dir(), 'mgd' ) . '.svg', 13 => tempnam( sys_get_temp_dir(), 'mgd' ) . '.svg' );
file_put_contents( $GLOBALS['mgd_test_files'][12], '<?xml version="1.0"?><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1175.52 155.09"></svg>' );
file_put_contents( $GLOBALS['mgd_test_files'][13], '<svg xmlns="http://www.w3.org/2000/svg"></svg>' );

require __DIR__ . '/../mgd-wordpress-login/includes/class-mgd-login-styles.php';
require __DIR__ . '/../mgd-wordpress-login/includes/class-mgd-login-settings.php';
require __DIR__ . '/../mgd-wordpress-login/includes/class-mgd-login-templates.php';
require __DIR__ . '/../mgd-wordpress-login/includes/class-mgd-login-frontend.php';

$fails = 0;
function check( string $name, bool $ok ): void {
	global $fails;
	echo ( $ok ? 'OK    ' : 'FEHLER' ) . ' ' . $name . "\n";
	$fails += $ok ? 0 : 1;
}

$s = MGD_Login_Settings::sanitize( array(
	'template' => 'gibts-nicht', 'accent' => 'red;}</style>', 'bg1' => '#abc', 'radius' => '999', 'blur' => '-5',
	'card_opacity' => '', 'logo_id' => '7', 'bg_id' => '8', 'font' => 'comic', 'speed' => 'abc',
	'custom_css' => 'a{color:red} @import url(x); </style><script>alert(1)</script> b{width:expression(1)}',
	'title' => '<b>Hi</b>', 'animation' => '1',
) );
check( 'Unbekanntes Template fällt auf Aurora zurück', 'aurora' === $s['template'] );
check( 'Ungültige Farbe wird leer', '' === $s['accent'] );
check( 'Kurze Hex-Farbe bleibt', '#abc' === $s['bg1'] );
check( 'Radius wird auf 48 begrenzt', 48 === $s['radius'] );
check( 'Blur wird auf 0 begrenzt', 0 === $s['blur'] );
check( 'Leere Deckkraft bleibt leer', '' === $s['card_opacity'] );
check( 'Echtes Bild-ID bleibt, falsche wird 0', 7 === $s['logo_id'] && 0 === $s['bg_id'] );
check( 'Unbekannte Schrift wird System', 'system' === $s['font'] );
check( 'Ungültiges Tempo wird 100', 100 === $s['speed'] );
check( 'CSS ohne Tags, Import und expression', ! preg_match( '/<|@import|expression/i', $s['custom_css'] ) );
check( 'Titel ohne HTML', 'Hi' === $s['title'] );
check( 'Animation bleibt an', 1 === $s['animation'] && 0 === $s['hide_back'] );
check( 'Kontrast: heller Akzent bekommt dunklen Text', '#10141a' === MGD_Login_Frontend::contrast( '#ffd166' ) );
check( 'Kontrast: dunkler Akzent bekommt weißen Text', '#ffffff' === MGD_Login_Frontend::contrast( '#1f5d50' ) );
check( 'Pro-Template ohne Freischaltung nicht nutzbar', 'aurora' === MGD_Login_Templates::usable( 'aurora' ) );
check( 'Logo ohne Bild: Standard-Verhältnis 3', 3.0 === MGD_Login_Frontend::logo_ratio( 0 ) );
check( 'Logo PNG: Verhältnis aus Bildmaßen', 4.0 === MGD_Login_Frontend::logo_ratio( 11 ) );
check( 'Logo SVG: Verhältnis aus viewBox', abs( MGD_Login_Frontend::logo_ratio( 12 ) - 7.5796 ) < 0.001 );
check( 'Logo SVG ohne Maße: Standard-Verhältnis', 3.0 === MGD_Login_Frontend::logo_ratio( 13 ) );
array_map( 'unlink', $GLOBALS['mgd_test_files'] );

// 8 Layouts + Effekte
check( 'Genau 8 Layouts', 8 === count( MGD_Login_Templates::all() ) );
check( 'Jedes Layout hat Effekt-Standard', ! in_array( false, array_map( static fn( $t ) => ! empty( $t['fx'] ) && is_file( __DIR__ . '/../mgd-wordpress-login/assets/templates/' . basename( $t['css'] ) ), MGD_Login_Templates::all() ), true ) );
$fx = MGD_Login_Templates::fx( 'cosmos', array() );
check( 'Kosmos: Sternenflug und Karte rechts', 'warp' === $fx['particles'] && 'right' === $fx['position'] );
$fx = MGD_Login_Templates::fx( 'cosmos', array( 'particles' => 'snow', 'position' => 'left', 'card_fx' => 'kaputt' ) );
check( 'Eigene Effekte überschreiben das Layout, Unsinn wird ignoriert', 'snow' === $fx['particles'] && 'left' === $fx['position'] && 'none' === $fx['card_fx'] );
$e = MGD_Login_Settings::sanitize( array( 'particles' => '<script>', 'light' => 'on', 'particle_amount' => '9999' ) );
check( 'Effekt-Einstellungen werden bereinigt', '' === $e['particles'] && 'on' === $e['light'] && 200 === $e['particle_amount'] );

// Hintergrundbild: Anzeige-Art + Ausrichtung
$b = MGD_Login_Settings::sanitize( array( 'bg_mode' => 'repeat', 'bg_pos' => 'top-right' ) );
check( 'Hintergrund: gültige Anzeige-Art und Ausrichtung bleiben', 'repeat' === $b['bg_mode'] && 'top-right' === $b['bg_pos'] );
$b = MGD_Login_Settings::sanitize( array( 'bg_mode' => 'x;}', 'bg_pos' => 'url(evil)' ) );
check( 'Hintergrund: Unsinn fällt auf Ausschnitt + Mitte zurück', 'cover' === $b['bg_mode'] && 'center' === $b['bg_pos'] );
$b = MGD_Login_Settings::sanitize( array() );
check( 'Hintergrund: Standard ist Ausschnitt + Mitte', 'cover' === $b['bg_mode'] && 'center' === $b['bg_pos'] );

// Feinschliff + Karte
$css = static function ( array $raw ): string {
	$s = MGD_Login_Settings::sanitize( $raw );
	$v = MGD_Login_Templates::get( 'aurora' )['vars'];
	foreach ( array( 'card', 'card_opacity' ) as $k ) {
		if ( '' !== $s[ $k ] ) {
			$v[ $k ] = $s[ $k ];
		}
	}
	return MGD_Login_Styles::css( $s, $v );
};
check( 'Ohne eigene Werte kein zusätzliches CSS (Update ändert nichts)', '' === $css( array() ) );
check( 'Alte Einstellungen ohne neue Schlüssel laufen', '' === MGD_Login_Styles::css( array_fill_keys( array( 'card', 'text', 'card_opacity', 'radius', 'blur', 'card_width' ), '' ), array() ) );
$o = $css( array( 'card' => '#8a8a8a', 'card_opacity' => '10', 'blur' => '40' ) );
check( 'Karte: Farbe + Deckkraft mit !important', str_contains( $o, 'html body.login.mgd-login #login form{background:color-mix(in srgb, #8a8a8a 10%, transparent) !important;' ) );
check( 'Karte: Unschärfe mit !important', str_contains( $o, 'backdrop-filter:blur(40px) saturate(140%) !important' ) );
check( 'Kosmos-Panel bekommt die Deckkraft', str_contains( $o, '.mgd-t-cosmos.mgd-pos-right::before{background:color-mix(in srgb, #8a8a8a 10%, transparent) !important' ) );
check( 'Split bekommt bei Deckkraft eine Karte', str_contains( $o, '.mgd-t-split #login form{padding:30px 28px 28px !important' ) );
$o = $css( array( 'card' => '#8a8a8a' ) );
check( 'Split ohne Deckkraft bleibt am Desktop ohne Karte', str_contains( $o, '@media (min-width: 861px){html body.login.mgd-login.mgd-t-split #login form{background:transparent !important' ) );
$o = $css( array( 'f_border_w' => '2', 'f_border_c' => '#ff0000', 'f_focus_style' => 'dashed', 'f_focus_w' => '3' ) );
check( 'Feld-Rahmen: Stärke ohne Art wird durchgezogen', str_contains( $o, 'border-width:2px !important;border-style:solid !important;border-color:#ff0000 !important' ) );
check( 'Feld aktiv: eigene Art + Stärke', str_contains( $o, ':focus{border-width:3px !important;border-style:dashed !important;}' ) );
$o = $css( array( 'b_bg' => '#111111', 'b_hover_bg' => '#ce1517', 'c_link' => '#00ff00', 'c_holder' => '#abcdef', 'm_text' => '#123456', 'cb_on' => '#654321' ) );
foreach ( array( '.button-primary{color:#ffffff !important;background:#111111', ':hover{background:#ce1517', '#nav a,', '::placeholder', 'color:#123456', 'checked{background:#654321' ) as $needle ) {
	check( 'CSS enthält ' . $needle, str_contains( $o, $needle ) );
}
$x = MGD_Login_Settings::sanitize( array( 'c_title' => 'red;}</style>', 'k_border_style' => 'solid;}body{display:none', 'f_height' => '9999', 'b_radius' => '4px;}', 'm_bg' => array( 'x' ), 'k_shadow' => 'url(x)' ) );
check( 'Feinschliff: Farbe wird bereinigt', '' === $x['c_title'] && '' === $x['m_bg'] );
check( 'Feinschliff: Rahmenart und Schatten nur aus der Liste', '' === $x['k_border_style'] && '' === $x['k_shadow'] );
check( 'Feinschliff: Zahlen werden begrenzt, Unsinn wird leer', 80 === $x['f_height'] && '' === $x['b_radius'] );

exit( $fails ? 1 : 0 );
