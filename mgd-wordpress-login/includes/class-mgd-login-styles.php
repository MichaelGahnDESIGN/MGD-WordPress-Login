<?php
defined( 'ABSPATH' ) || exit;

/**
 * Feinschliff: eigene Farben, Rahmen und Maße + alles, was der Kunde an der Karte selbst eingestellt hat.
 * CSS gibt es nur für gesetzte Werte. Leer = Vorlage, dann kommt hier gar nix raus.
 */
final class MGD_Login_Styles {
	// Stark + !important: Themes und andere Plugins stylen gern body.login div#login form#loginform
	const BODY  = 'html body.login.mgd-login';
	const LOGIN = 'html body.login.mgd-login #login';
	const FORM  = 'html body.login.mgd-login #login form';

	private static function border_styles(): array {
		return array(
			'solid'  => 'Durchgezogen',
			'dashed' => 'Gestrichelt',
			'dotted' => 'Gepunktet',
			'double' => 'Doppelt (ab 3 px)',
			'none'   => 'Kein Rahmen',
		);
	}

	/** Gruppen > Felder. Eine Liste für Formular, Bereinigung und Standardwerte */
	public static function groups(): array {
		$c = static fn( string $label ): array => array( 'type' => 'color', 'label' => $label );
		$n = static fn( string $label, int $min, int $max, string $unit = 'px' ): array => array( 'type' => 'num', 'label' => $label, 'min' => $min, 'max' => $max, 'unit' => $unit );
		$s = static fn( string $label, array $choices ): array => array( 'type' => 'select', 'label' => $label, 'choices' => $choices );
		$b = self::border_styles();

		return array(
			'fonts'   => array(
				'title'  => 'Schriftfarben und Größen',
				'hint'   => 'Jede Stelle einzeln. Was leer bleibt, sieht aus wie in der Vorlage.',
				'fields' => array(
					'c_title'      => $c( 'Titel und Überschrift' ),
					'c_sub'        => $c( 'Text unter der Überschrift' ),
					'c_text'       => $c( 'Text in der Karte' ),
					'c_label'      => $c( 'Beschriftung der Felder' ),
					'c_field'      => $c( 'Eingegebener Text' ),
					'c_holder'     => $c( 'Platzhalter' ),
					'c_link'       => $c( 'Links unter der Karte' ),
					'c_link_hover' => $c( 'Links bei Maus darüber' ),
					'c_footer'     => $c( 'Fußzeile' ),
					'title_size'   => $n( 'Größe Seitenname', 14, 72 ),
					'label_size'   => $n( 'Größe Beschriftungen', 10, 24 ),
				),
			),
			'card'    => array(
				'title'  => 'Karte: Rahmen und Schatten',
				'hint'   => 'Farbe, Deckkraft und Unschärfe der Karte stellst du oben ein.',
				'fields' => array(
					'k_border_w'     => $n( 'Rahmen Stärke', 0, 12 ),
					'k_border_style' => $s( 'Rahmen Art', $b ),
					'k_border_c'     => $c( 'Rahmen Farbe' ),
					'k_shadow'       => $s( 'Schatten', array( 'none' => 'Keiner', 'soft' => 'Weich', 'strong' => 'Kräftig' ) ),
					'k_padding'      => $n( 'Innenabstand', 8, 64 ),
				),
			),
			'field'   => array(
				'title'  => 'Eingabefelder (normal)',
				'hint'   => 'Gilt auch, wenn der Browser ein Feld automatisch ausfüllt.',
				'fields' => array(
					'f_bg'           => $c( 'Hintergrund' ),
					'f_bg_opacity'   => $n( 'Deckkraft Hintergrund', 0, 100, '%' ),
					'f_border_w'     => $n( 'Rahmen Stärke', 0, 12 ),
					'f_border_style' => $s( 'Rahmen Art', $b ),
					'f_border_c'     => $c( 'Rahmen Farbe' ),
					'f_radius'       => $n( 'Eckenrundung', 0, 40 ),
					'f_height'       => $n( 'Höhe', 36, 80 ),
					'f_eye'          => $c( 'Auge im Passwortfeld' ),
				),
			),
			'focus'   => array(
				'title'  => 'Eingabefelder (aktiv)',
				'hint'   => 'So sieht ein Feld aus, in das gerade geschrieben wird. Zum Testen in der Vorschau ins Feld klicken.',
				'fields' => array(
					'f_focus_bg'    => $c( 'Hintergrund' ),
					'f_focus_w'     => $n( 'Rahmen Stärke', 0, 12 ),
					'f_focus_style' => $s( 'Rahmen Art', $b ),
					'f_focus_c'     => $c( 'Rahmen Farbe' ),
					'f_focus_ring'  => $s( 'Leuchten um das Feld', array( 'none' => 'Keins', 'soft' => 'Weich', 'strong' => 'Kräftig' ) ),
				),
			),
			'check'   => array(
				'title'  => 'Häkchen „Angemeldet bleiben“',
				'hint'   => '',
				'fields' => array(
					'cb_bg'       => $c( 'Kästchen leer' ),
					'cb_border_c' => $c( 'Rahmen' ),
					'cb_on'       => $c( 'Kästchen angehakt' ),
					'cb_mark'     => $c( 'Farbe vom Haken' ),
				),
			),
			'button'  => array(
				'title'  => 'Button',
				'hint'   => 'Die zweite Farbe gilt, wenn die Maus über dem Button steht.',
				'fields' => array(
					'b_bg'             => $c( 'Hintergrund' ),
					'b_text'           => $c( 'Schrift' ),
					'b_hover_bg'       => $c( 'Hintergrund bei Maus darüber' ),
					'b_hover_text'     => $c( 'Schrift bei Maus darüber' ),
					'b_border_w'       => $n( 'Rahmen Stärke', 0, 12 ),
					'b_border_style'   => $s( 'Rahmen Art', $b ),
					'b_border_c'       => $c( 'Rahmen Farbe' ),
					'b_hover_border_c' => $c( 'Rahmen bei Maus darüber' ),
					'b_radius'         => $n( 'Eckenrundung', 0, 40 ),
					'b_height'         => $n( 'Höhe', 36, 80 ),
				),
			),
			'message' => array(
				'title'  => 'Meldungen und Fehler',
				'hint'   => 'Zum Beispiel „Passwort falsch“ oder „Du hast dich abgemeldet“.',
				'fields' => array(
					'm_bg'       => $c( 'Hintergrund' ),
					'm_text'     => $c( 'Schrift' ),
					'm_border_c' => $c( 'Rahmen' ),
				),
			),
		);
	}

	public static function fields(): array {
		$all = array();
		foreach ( self::groups() as $group ) {
			$all += $group['fields'];
		}
		return $all;
	}

	public static function defaults(): array {
		return array_fill_keys( array_keys( self::fields() ), '' );
	}

	public static function sanitize( array $raw ): array {
		$out = array();
		foreach ( self::fields() as $key => $f ) {
			$val = $raw[ $key ] ?? '';
			$val = is_scalar( $val ) ? trim( (string) $val ) : '';
			if ( 'color' === $f['type'] ) {
				$out[ $key ] = (string) sanitize_hex_color( $val );
			} elseif ( 'select' === $f['type'] ) {
				$out[ $key ] = isset( $f['choices'][ $val ] ) ? $val : '';
			} else {
				$out[ $key ] = is_numeric( $val ) ? max( $f['min'], min( $f['max'], (int) $val ) ) : '';
			}
		}
		return $out;
	}

	/** Eine Regel, jede Zeile mit !important. Leere Werte fallen raus */
	private static function rule( string $selector, array $decl ): string {
		$out = '';
		foreach ( $decl as $prop => $value ) {
			if ( '' !== $value ) {
				$out .= $prop . ':' . $value . ' !important;';
			}
		}
		return '' === $out ? '' : $selector . '{' . $out . "}\n";
	}

	private static function px( mixed $value ): string {
		return '' === $value ? '' : (int) $value . 'px';
	}

	// Rahmen: nur Stärke gesetzt > solid dazu, sonst sieht man bei rahmenlosen Vorlagen nix
	private static function border( array $s, string $w, string $style, string $color ): array {
		$line = (string) $s[ $style ];
		if ( '' === $line && '' !== $s[ $w ] && $s[ $w ] > 0 ) {
			$line = 'solid';
		}
		return array(
			'border-width' => self::px( $s[ $w ] ),
			'border-style' => $line,
			'border-color' => (string) $s[ $color ],
		);
	}

	private static function inputs( string $suffix = '' ): string {
		$out = array();
		foreach ( array( 'form .input', 'input[type="text"]', 'input[type="password"]', 'input[type="email"]' ) as $sel ) {
			$out[] = self::LOGIN . ' ' . $sel . $suffix;
		}
		return implode( ',', $out );
	}

	/** $s = bereinigte Einstellungen, $v = Vorlagenwerte + eigene Werte */
	public static function css( array $s, array $v ): string {
		$s += self::defaults();
		return self::card( $s, $v ) . self::texts( $s ) . self::field_css( $s ) . self::checkbox( $s ) . self::button( $s ) . self::messages( $s );
	}

	private static function card( array $s, array $v ): string {
		$glass = '' !== $s['card_opacity'] || '' !== $s['blur'];
		$look  = array();
		if ( '' !== $s['card'] || '' !== $s['card_opacity'] ) {
			$look['background'] = 'color-mix(in srgb, ' . $v['card'] . ' ' . (int) $v['card_opacity'] . '%, transparent)';
		}
		if ( '' !== $s['blur'] ) {
			$blur                            = 'blur(' . (int) $s['blur'] . 'px) saturate(140%)';
			$look['-webkit-backdrop-filter'] = $blur;
			$look['backdrop-filter']         = $blur;
		}
		$out = self::rule( self::FORM, $look + array( 'border-radius' => self::px( $s['radius'] ) ) );
		if ( '' !== $s['card_width'] ) {
			$out .= self::rule( self::LOGIN, array( 'width' => 'min(' . (int) $s['card_width'] . 'px, 100%)' ) );
		}

		$mix   = static fn( int $pct ): string => 'color-mix(in srgb, ' . $v['card'] . ' ' . $pct . '%, transparent)';
		$clear = array( 'background' => 'transparent', '-webkit-backdrop-filter' => 'none', 'backdrop-filter' => 'none' );
		$split = 'html body.login.mgd-login.mgd-t-split #login form';
		$cos   = 'html body.login.mgd-login.mgd-t-cosmos';
		if ( '' !== $s['card_opacity'] ) {
			// Split hat von Haus aus keine Karte > mit eigener Deckkraft bekommt sie eine
			$out .= self::rule( $split, array( 'padding' => '' === $s['k_padding'] ? '30px 28px 28px' : self::px( $s['k_padding'] ), 'border-radius' => (int) $v['radius'] . 'px' ) );
		} elseif ( '' !== $s['card'] || $glass ) {
			$out .= '@media (min-width: 861px){' . self::rule( $split, $clear ) . "}\n";
		}
		if ( '' !== $s['card'] && '' === $s['card_opacity'] ) {
			// Am Handy haben Split und Kosmos ihre eigene Deckkraft, die bleibt
			$out .= '@media (max-width: 860px){' . self::rule( $split, array( 'background' => $mix( 94 ) ) ) . "}\n";
			$out .= '@media (max-width: 899px){' . self::rule( $cos . ' #login form', array( 'background' => $mix( 78 ) ) ) . "}\n";
		}
		if ( '' !== $s['card'] || $glass ) {
			// Kosmos rechts: die Karte ist das Panel über die ganze Höhe
			$panel = array();
			if ( '' !== $s['card'] || '' !== $s['card_opacity'] ) {
				$panel['background'] = $mix( '' !== $s['card_opacity'] ? (int) $s['card_opacity'] : 55 );
			}
			if ( '' !== $s['blur'] ) {
				$panel['-webkit-backdrop-filter'] = $look['-webkit-backdrop-filter'];
				$panel['backdrop-filter']         = $look['backdrop-filter'];
			}
			$out .= '@media (min-width: 900px){'
				. self::rule( $cos . '.mgd-pos-right::before', $panel )
				. self::rule( $cos . '.mgd-pos-right #login form', $clear )
				. "}\n";
		}

		$decl = self::border( $s, 'k_border_w', 'k_border_style', 'k_border_c' );
		$shadows = array( 'none' => 'none', 'soft' => '0 18px 44px -24px rgba(0,0,0,.35)', 'strong' => '0 34px 84px -18px rgba(0,0,0,.7)' );
		if ( '' !== $s['k_shadow'] ) {
			$decl['box-shadow'] = $shadows[ $s['k_shadow'] ];
		}
		$decl['padding'] = self::px( $s['k_padding'] );
		$out            .= self::rule( self::FORM, $decl );
		if ( '' !== $s['k_padding'] ) {
			// Split + Kosmos nehmen sich links/rechts den Abstand weg
			$out .= self::rule( $split . ',' . $cos . '.mgd-pos-right #login form', array( 'padding' => $decl['padding'] ) );
		}
		return $out;
	}

	private static function texts( array $s ): string {
		$f    = self::FORM;
		$l    = self::LOGIN;
		$b    = self::BODY;
		$text = '' !== $s['c_text'] ? $s['c_text'] : $s['text'];
		$lab  = '' !== $s['c_label'] ? $s['c_label'] : $s['text'];
		$link = static fn( string $state ): string => "$l #nav a$state,$l #backtoblog a$state,$b .privacy-policy-page-link a$state";

		return self::rule( "$f,$f p,$f .description", array( 'color' => $text ) )
			. self::rule( "$f label,$f .forgetmenot label", array( 'color' => $lab, 'font-size' => self::px( $s['label_size'] ) ) )
			. self::rule( "$l h1 a,$b .mgd-login-welcome h2,$b .mgd-login-hero strong", array( 'color' => $s['c_title'] ) )
			. self::rule( "$b.mgd-logo-name #login h1 a", array( 'font-size' => self::px( $s['title_size'] ) ) )
			. self::rule( "$b .mgd-login-welcome p,$b .mgd-login-hero em", array( 'color' => $s['c_sub'] ) )
			. self::rule( $link( '' ), array( 'color' => $s['c_link'] ) )
			. self::rule( $link( ':hover' ), array( 'color' => $s['c_link_hover'] ) )
			. self::rule( "$b .mgd-login-footer,$b .mgd-login-footer a", array( 'color' => $s['c_footer'] ) );
	}

	private static function field_css( array $s ): string {
		$bg = (string) $s['f_bg'];
		if ( '' !== $s['f_bg_opacity'] ) {
			$bg = 'color-mix(in srgb, ' . ( '' !== $bg ? $bg : 'var(--mgd-text)' ) . ' ' . (int) $s['f_bg_opacity'] . '%, transparent)';
		}
		$out = self::rule(
			self::inputs(),
			array( 'background' => $bg, 'color' => $s['c_field'], 'caret-color' => $s['c_field'], 'border-radius' => self::px( $s['f_radius'] ), 'min-height' => self::px( $s['f_height'] ) )
			+ self::border( $s, 'f_border_w', 'f_border_style', 'f_border_c' )
		);
		if ( '' !== $s['c_holder'] ) {
			$out .= self::rule( self::inputs( '::placeholder' ), array( 'color' => $s['c_holder'], 'opacity' => '1' ) );
		}
		if ( '' !== $s['f_height'] ) {
			$h    = self::px( $s['f_height'] );
			$out .= self::rule( self::LOGIN . ' .button.wp-hide-pw', array( 'height' => $h, 'min-height' => $h ) );
		}
		$out .= self::rule( self::LOGIN . ' .button.wp-hide-pw', array( 'color' => $s['f_eye'] ) );

		$focus = array( 'background' => $s['f_focus_bg'] ) + self::border( $s, 'f_focus_w', 'f_focus_style', 'f_focus_c' );
		$glow  = '' !== $s['f_focus_c'] ? $s['f_focus_c'] : 'var(--mgd-accent)';
		$rings = array(
			'none'   => 'none',
			'soft'   => '0 0 0 3px color-mix(in srgb, ' . $glow . ' 30%, transparent)',
			'strong' => '0 0 0 5px color-mix(in srgb, ' . $glow . ' 55%, transparent)',
		);
		if ( '' !== $s['f_focus_ring'] ) {
			$focus['box-shadow'] = $rings[ $s['f_focus_ring'] ];
		} elseif ( '' !== $s['f_focus_c'] ) {
			$focus['box-shadow'] = '0 0 0 3px color-mix(in srgb, ' . $glow . ' 40%, transparent)';
		}
		$out .= self::rule( self::inputs( ':focus' ), $focus );

		// Autofill: Browser malt sonst gelb/blau drüber. Langer Übergang hält die eigene Farbe
		if ( '' !== $bg . $s['f_focus_bg'] . $s['c_field'] ) {
			$fill = '' !== $s['c_field'] ? $s['c_field'] : 'var(--mgd-text)';
			$auto = array( '-webkit-text-fill-color' => $fill, 'transition' => 'background-color 0s 600000s, color 0s 600000s' );
			// getrennt: kennt ein Browser eine Pseudo-Klasse nicht, fällt sonst die ganze Regel weg
			$out .= self::rule( self::inputs( ':-webkit-autofill' ), $auto ) . self::rule( self::inputs( ':autofill' ), $auto );
		}
		return $out;
	}

	private static function checkbox( array $s ): string {
		$box = self::LOGIN . ' input[type="checkbox"]';
		return self::rule( $box, array( 'background' => $s['cb_bg'], 'border-color' => $s['cb_border_c'] ) )
			. self::rule( $box . ':checked', array( 'background' => $s['cb_on'], 'border-color' => $s['cb_on'] ) )
			. self::rule( $box . ':checked::before', array( 'border-color' => $s['cb_mark'] ) );
	}

	private static function button( array $s ): string {
		$btn  = self::LOGIN . ' .button-primary';
		// eigene Button-Farbe ohne Schriftfarbe > Schwarz oder Weiß, was lesbar ist
		$color = '' === $s['b_text'] && '' !== $s['b_bg'] ? MGD_Login_Frontend::contrast( $s['b_bg'] ) : $s['b_text'];
		$decl  = array( 'color' => $color, 'border-radius' => self::px( $s['b_radius'] ), 'min-height' => self::px( $s['b_height'] ) )
			+ self::border( $s, 'b_border_w', 'b_border_style', 'b_border_c' );
		if ( '' !== $s['b_bg'] ) {
			// background statt -color: Pro-Vorlagen haben einen Verlauf drauf
			$decl['background'] = $s['b_bg'];
		}
		$hover = array( 'color' => $s['b_hover_text'], 'border-color' => $s['b_hover_border_c'] );
		if ( '' !== $s['b_hover_bg'] ) {
			$hover['background'] = $s['b_hover_bg'];
			$hover['filter']     = 'none';
		}
		return self::rule( $btn, $decl ) . self::rule( $btn . ':hover', $hover );
	}

	private static function messages( array $s ): string {
		$l   = self::LOGIN;
		$box = "$l .message,$l .success,$l #login_error,$l .notice";
		return self::rule( $box, array( 'background' => $s['m_bg'], 'border-color' => $s['m_border_c'] ) )
			. self::rule( "$l .message,$l .message p,$l .message a,$l .success,$l .success p,$l #login_error,$l #login_error p,$l #login_error a,$l .notice,$l .notice p,$l .notice a", array( 'color' => $s['m_text'] ) );
	}
}
