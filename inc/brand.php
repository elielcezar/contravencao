<?php
/**
 * Identidade da loja (menu do tema > Identidade): logotipo, mascote, cores, fontes,
 * selos do rodapé e verificação de domínio do Facebook.
 *
 * O mesmo tema serve várias lojas, cada uma com a sua identidade salva no admin.
 * Logotipo e mascote vazios = não aparecem (o logo vira o nome do site em texto).
 * Cores, fontes, selos e Facebook vazios = padrão do tema (os da Contravenção).
 */

defined( 'ABSPATH' ) || exit;

/** Cores editáveis: campo => [variável CSS, rótulo, padrão de main.css]. */
const CV_BRAND_COLORS = [
	'text'  => [ '--c-text', 'Texto e botões', '#141414' ],
	'black' => [ '--c-black', 'Fundo escuro (rodapé e faixas)', '#141414' ],
	'green' => [ '--c-green', 'Destaque 1', '#4e5b3e' ],
	'beige' => [ '--c-beige', 'Destaque 2', '#c8b08a' ],
	'cream' => [ '--c-cream', 'Fundo claro', '#f9f6f2' ],
	'chalk' => [ '--c-chalk', 'Claro sobre os destaques', '#f4f1ea' ],
	'sale'  => [ '--c-sale', 'Promoção (preço e avisos)', '#c0392b' ],
	'badge' => [ '--c-badge', 'Selo de promoção do produto', '#6effc4' ],
	'star'  => [ '--c-star', 'Estrelas das avaliações', '#e6a817' ],
];

/** Fontes: campo => [variável CSS, rótulo, família padrão, alternativas]. */
const CV_BRAND_FONTS = [
	'sans'    => [ '--f-sans', 'Textos', 'Instrument Sans', 'system-ui, sans-serif' ],
	'serif'   => [ '--f-serif', 'Títulos de destaque', 'Cormorant Garamond', 'Georgia, serif' ],
	'grotesk' => [ '--f-grotesk', 'Subtítulos (H3 e equivalentes)', 'Space Grotesk', 'sans-serif' ],
];

const CV_BRAND_FB_VERIFICATION = 'i0xse2x0g4yansw2oob1tpsw9plikr';

const CV_BRAND_FONTS_URL = 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500;1,600&family=Instrument+Sans:wght@400;500;600&family=Space+Grotesk:wght@400;500;600&display=swap';

/** Selos padrão do rodapé (assets/images): [arquivo, texto alternativo, largura, altura]. */
const CV_BRAND_SEALS = [
	[ 'selo_Footer.png', 'Loja confiável — Yourviews', 88, 91 ],
	[ 'selo_google.png', 'Google Safe Browsing', 118, 36 ],
	[ 'selo_selo_lojaprotegida.gif', 'Loja protegida', 130, 38 ],
];

/* ---------- Campos (ACF) ---------- */

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_options_sub_page' ) ) {
		return;
	}
	acf_add_options_sub_page( [ 'page_title' => 'Identidade', 'menu_title' => 'Identidade', 'menu_slug' => 'cv-brand', 'parent_slug' => 'cv-options' ] );

	$colors = [];
	foreach ( CV_BRAND_COLORS as $key => [ , $label, $default ] ) {
		$colors[] = cv_f( 'color_picker', "brand_color_{$key}", $label, [ 'default_value' => $default, 'wrapper' => [ 'width' => 33 ] ] );
	}
	$fonts = [];
	foreach ( CV_BRAND_FONTS as $key => [ , $label, $default ] ) {
		$fonts[] = cv_f( 'text', "brand_font_{$key}", $label, [ 'placeholder' => $default, 'instructions' => "Em branco: {$default}.", 'wrapper' => [ 'width' => 33 ] ] );
	}

	acf_add_local_field_group( [
		'key'      => 'group_cv_brand',
		'title'    => 'Identidade',
		'style'    => 'seamless',
		'location' => [ [ [ 'param' => 'options_page', 'operator' => '==', 'value' => 'cv-brand' ] ] ],
		'fields'   => array_merge(
			[
				cv_tab( 'Logotipo' ),
				cv_f( 'file', 'brand_logo', 'Logotipo (SVG)', [
					'return_format' => 'id',
					'mime_types'    => 'svg',
					'instructions'  => 'Arquivo SVG. Com fill="currentColor" ele muda de cor sozinho (branco sobre a foto da home, preto no topo fixo). Também vira o letreiro grande do rodapé. Em branco: o nome do site em texto (ou a imagem de Aparência > Personalizar > Identidade do site > Logo).',
				] ),
				cv_f( 'image', 'brand_mark_menu', 'Mascote no menu do celular', [ 'return_format' => 'id', 'preview_size' => 'thumbnail', 'instructions' => 'SVG, PNG ou JPG, exibido com 100px de altura. Em branco: sem mascote.', 'wrapper' => [ 'width' => 50 ] ] ),
				cv_f( 'image', 'brand_mark_footer', 'Mascote no rodapé', [ 'return_format' => 'id', 'preview_size' => 'thumbnail', 'instructions' => 'Sobre fundo escuro: use a versão clara. 100px de altura. Em branco: sem mascote.', 'wrapper' => [ 'width' => 50 ] ] ),

				cv_tab( 'Cores' ),
				cv_f( 'message', 'brand_colors_info', '', [ 'message' => 'Cores do tema. As dos avisos de prova social ficam no plugin (WooCommerce > Prova social).' ] ),
			],
			$colors,
			[
				cv_tab( 'Fontes' ),
				cv_f( 'repeater', 'brand_fonts_urls', 'Links das fontes', [
					'instructions' => 'Um link por linha, do Google Fonts ou outro serviço, com os pesos 400, 500 e 600. Sem nenhum: as fontes padrão do tema.',
					'layout'       => 'table',
					'button_label' => 'Adicionar link',
					'sub_fields'   => [
						cv_f( 'url', 'brand_font_url', 'Link', [ 'placeholder' => 'https://fonts.googleapis.com/css2?family=…' ] ),
					],
				] ),
			],
			$fonts,
			[
				cv_tab( 'Selos do rodapé' ),
				cv_f( 'true_false', 'brand_seals_show', 'Mostrar selos', [ 'ui' => 1, 'default_value' => 1 ] ),
				cv_f( 'repeater', 'brand_seals', 'Selos', [
					'instructions' => 'Em branco: selos padrão do tema. Os ícones de pagamento continuam abaixo deles.',
					'layout'       => 'table',
					'button_label' => 'Adicionar selo',
					'sub_fields'   => [
						cv_f( 'image', 'brand_seal_image', 'Imagem', [ 'return_format' => 'id', 'preview_size' => 'thumbnail', 'required' => 1 ] ),
						cv_f( 'text', 'brand_seal_alt', 'Descrição', [ 'instructions' => 'Para leitores de tela.' ] ),
						cv_f( 'url', 'brand_seal_url', 'Link (opcional)' ),
					],
				] ),

				cv_tab( 'Facebook' ),
				cv_f( 'text', 'brand_fb_verification', 'Verificação de domínio', [
					'default_value' => CV_BRAND_FB_VERIFICATION,
					'instructions'  => 'Só o código do content="…" da meta tag facebook-domain-verification. Cada domínio tem o seu (Meta Business > Segurança da marca > Domínios). Em branco: a tag não sai.',
				] ),
			]
		),
	] );
}, 20 );

/* ---------- Leitura ---------- */

/** Cor salva ou a padrão. */
function cv_brand_color( string $key ): string {
	$default = CV_BRAND_COLORS[ $key ][2] ?? '';
	return sanitize_hex_color( (string) cv_field( "brand_color_{$key}", $default ) ) ?: $default;
}

/** Links das folhas de fontes (padrão do tema quando não há nenhum). */
function cv_brand_fonts_urls(): array {
	$urls = [];
	$rows = cv_field( 'brand_fonts_urls', [] );
	foreach ( is_array( $rows ) ? $rows : [] as $row ) {
		$url = esc_url_raw( (string) ( $row['brand_font_url'] ?? '' ) );
		if ( $url ) {
			$urls[] = $url;
		}
	}
	return $urls ?: [ CV_BRAND_FONTS_URL ];
}

/**
 * SVG do logotipo (arquivo enviado em Identidade), pronto para entrar inline e mudar de cor
 * com o contexto. '' quando não há.
 *
 * - As classes do <style> viram atributos (o <style> sairia para a página inteira).
 * - Formas brancas são "furos" desenhados por cima (miolo do O, do R…): saem, e o desenho
 *   passa a usar fill-rule="evenodd", que vaza esses miolos de verdade.
 * - Sem cor na raiz, ganha fill="currentColor".
 */
function cv_brand_logo_svg(): string {
	$id   = (int) cv_field( 'brand_logo', 0 );
	$file = $id ? get_attached_file( $id ) : '';
	if ( ! $file || ! is_readable( $file ) || strtolower( pathinfo( $file, PATHINFO_EXTENSION ) ) !== 'svg' ) {
		return '';
	}
	$svg = cv_brand_svg_clean( cv_brand_svg_inline_classes( (string) file_get_contents( $file ) ), false );
	if ( $svg === '' ) {
		return '';
	}

	$white = '(?:#fff|#ffffff|white)';
	$holes = 0;
	$svg   = preg_replace( '~<(path|rect|circle|ellipse|polygon|polyline)\b[^>]*\sfill="' . $white . '"[^>]*?(?:/>|>\s*</\1>)~i', '', $svg, -1, $holes );
	if ( $holes && ! preg_match( '/^<svg[^>]*\sfill-rule=/i', $svg ) ) {
		$svg = preg_replace( '/^<svg/i', '<svg fill-rule="evenodd"', $svg, 1 );
	}
	// Cores das formas que sobraram passam a seguir o contexto.
	$svg = preg_replace( '#(<(?:path|rect|circle|ellipse|polygon|polyline|g)\b[^>]*?)\sfill="(?!none|url)[^"]*"#i', '$1', $svg );
	if ( ! preg_match( '/^<svg[^>]*\sfill=/i', $svg ) ) {
		$svg = preg_replace( '/^<svg/i', '<svg fill="currentColor"', $svg, 1 );
	}
	return $svg;
}

/** Regras simples de classe do <style> (.cls-1 { fill: #fff }) viram atributos nas formas. */
function cv_brand_svg_inline_classes( string $code ): string {
	if ( ! preg_match_all( '#<style\b[^>]*>(.*?)</style>#is', $code, $blocks ) ) {
		return $code;
	}
	$css   = preg_replace( '#/\*.*?\*/#s', '', implode( "\n", $blocks[1] ) );
	$props = [ 'fill', 'fill-rule', 'fill-opacity', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin', 'stroke-miterlimit', 'stroke-opacity', 'opacity', 'clip-rule' ];
	$rules = [];
	preg_match_all( '/([^{}]+)\{([^}]*)\}/', $css, $m, PREG_SET_ORDER );
	foreach ( $m as [ , $selectors, $body ] ) {
		$decl = [];
		foreach ( explode( ';', $body ) as $line ) {
			[ $prop, $value ] = array_map( 'trim', explode( ':', $line, 2 ) + [ 1 => '' ] );
			if ( in_array( strtolower( $prop ), $props, true ) && $value !== '' ) {
				$decl[ strtolower( $prop ) ] = $value;
			}
		}
		foreach ( explode( ',', $selectors ) as $sel ) {
			if ( preg_match( '/^\s*\.([\w-]+)\s*$/', $sel, $c ) ) {
				$rules[ $c[1] ] = array_merge( $rules[ $c[1] ] ?? [], $decl );
			}
		}
	}
	if ( ! $rules ) {
		return $code;
	}
	return preg_replace_callback( '#<([a-zA-Z]+)\b([^>]*?)\sclass="([^"]*)"([^>]*)>#', static function ( $t ) use ( $rules ) {
		$attrs = '';
		$tag   = $t[0];
		foreach ( preg_split( '/\s+/', trim( $t[3] ) ) as $class ) {
			foreach ( $rules[ $class ] ?? [] as $prop => $value ) {
				if ( ! preg_match( '/\s' . preg_quote( $prop, '/' ) . '=/', $tag . $attrs ) ) {
					$attrs .= sprintf( ' %s="%s"', $prop, esc_attr( $value ) );
				}
			}
		}
		return '<' . $t[1] . $attrs . $t[2] . ' class="' . $t[3] . '"' . $t[4] . '>';
	}, $code );
}

/**
 * Deixa no SVG só desenho: formas, grupos, degradês e (opcional) estilos.
 * Sai: script, eventos (onload…), links, imagens embutidas, foreignObject.
 */
function cv_brand_svg_clean( string $code, bool $keep_style = true ): string {
	$strip = [ '/<\?xml.*?\?>/s', '/<!DOCTYPE.*?>/is', '/<!--.*?-->/s', '#<script\b.*?</script\s*>#is' ];
	if ( ! $keep_style ) {
		$strip[] = '#<style\b.*?</style\s*>#is';
	}
	$code = preg_replace( $strip, '', $code );

	$geo = [ 'fill' => true, 'fill-rule' => true, 'fill-opacity' => true, 'clip-rule' => true, 'clip-path' => true, 'mask' => true, 'stroke' => true, 'stroke-width' => true, 'stroke-linecap' => true, 'stroke-linejoin' => true, 'stroke-miterlimit' => true, 'stroke-opacity' => true, 'opacity' => true, 'transform' => true, 'id' => true, 'class' => true, 'data-name' => true ];
	if ( $keep_style ) {
		$geo['style'] = true;
	}
	$grad    = [ 'id' => true, 'x1' => true, 'y1' => true, 'x2' => true, 'y2' => true, 'cx' => true, 'cy' => true, 'r' => true, 'fx' => true, 'fy' => true, 'gradientunits' => true, 'gradienttransform' => true, 'spreadmethod' => true ];
	$allowed = [
		'svg'            => $geo + [ 'xmlns' => true, 'viewbox' => true, 'width' => true, 'height' => true, 'x' => true, 'y' => true, 'preserveaspectratio' => true, 'version' => true ],
		'g'              => $geo,
		'path'           => $geo + [ 'd' => true ],
		'rect'           => $geo + [ 'x' => true, 'y' => true, 'width' => true, 'height' => true, 'rx' => true, 'ry' => true ],
		'circle'         => $geo + [ 'cx' => true, 'cy' => true, 'r' => true ],
		'ellipse'        => $geo + [ 'cx' => true, 'cy' => true, 'rx' => true, 'ry' => true ],
		'polygon'        => $geo + [ 'points' => true ],
		'polyline'       => $geo + [ 'points' => true ],
		'line'           => $geo + [ 'x1' => true, 'y1' => true, 'x2' => true, 'y2' => true ],
		'defs'           => [],
		'clippath'       => [ 'id' => true, 'clippathunits' => true ],
		'mask'           => [ 'id' => true, 'x' => true, 'y' => true, 'width' => true, 'height' => true, 'maskunits' => true ],
		'lineargradient' => $grad,
		'radialgradient' => $grad,
		'stop'           => [ 'offset' => true, 'stop-color' => true, 'stop-opacity' => true, 'style' => $keep_style ],
		'title'          => [],
	];
	if ( $keep_style ) {
		$allowed['style'] = [ 'type' => true ];
	}

	// Propriedades de SVG que o filtro de CSS do WordPress não conhece.
	$props = static fn( array $p ): array => array_merge( $p, [ 'fill', 'fill-opacity', 'fill-rule', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin', 'stroke-miterlimit', 'stroke-opacity', 'opacity', 'clip-rule', 'stop-color', 'stop-opacity', 'isolation', 'mix-blend-mode' ] );
	add_filter( 'safe_style_css', $props );
	$svg = trim( wp_kses( $code, $allowed ) );
	remove_filter( 'safe_style_css', $props );

	return str_starts_with( $svg, '<svg' ) ? cv_brand_svg_case( $svg ) : '';
}

/**
 * O wp_kses deixa nomes em minúsculas. Dentro de <img> o SVG é lido como XML e
 * "viewbox" não vale (o desenho não escala): volta a grafia certa.
 */
function cv_brand_svg_case( string $svg ): string {
	$attrs = [ 'viewBox', 'preserveAspectRatio', 'gradientUnits', 'gradientTransform', 'spreadMethod', 'clipPathUnits', 'maskUnits' ];
	foreach ( $attrs as $a ) {
		$svg = preg_replace( '/(\s)' . strtolower( $a ) . '=/', '$1' . $a . '=', $svg );
	}
	foreach ( [ 'linearGradient', 'radialGradient', 'clipPath' ] as $el ) {
		$svg = preg_replace( '#<(/?)' . strtolower( $el ) . '\b#', '<$1' . $el, $svg );
	}
	return $svg;
}

/**
 * Mascote. $where: menu | footer. '' quando não há.
 */
function cv_brand_mark( string $where, string $class ): string {
	$id = (int) cv_field( "brand_mark_{$where}", 0 );
	if ( ! $id ) {
		return '';
	}
	$attr = [ 'class' => $class, 'alt' => '', 'loading' => $where === 'footer' ? 'lazy' : false ];
	// SVG não tem tamanhos gerados pelo WordPress: vai direto pelo arquivo.
	if ( get_post_mime_type( $id ) === 'image/svg+xml' ) {
		$url = wp_get_attachment_url( $id );
		return $url ? sprintf( '<img class="%s" src="%s" alt=""%s>', esc_attr( $class ), esc_url( $url ), $attr['loading'] ? ' loading="lazy"' : '' ) : '';
	}
	return wp_get_attachment_image( $id, 'medium', false, $attr );
}

/** Selos do rodapé, já em HTML. */
function cv_brand_seals(): string {
	if ( ! cv_enabled( 'brand_seals_show' ) ) {
		return '';
	}
	$out  = '';
	$rows = cv_field( 'brand_seals', [] );
	if ( is_array( $rows ) && $rows ) {
		foreach ( $rows as $row ) {
			$img = wp_get_attachment_image( (int) ( $row['brand_seal_image'] ?? 0 ), 'full', false, [ 'alt' => (string) ( $row['brand_seal_alt'] ?? '' ), 'loading' => 'lazy' ] );
			if ( ! $img ) {
				continue;
			}
			$url  = (string) ( $row['brand_seal_url'] ?? '' );
			$out .= $url ? sprintf( '<a href="%s" target="_blank" rel="noopener">%s</a>', esc_url( $url ), $img ) : $img;
		}
	} else {
		foreach ( CV_BRAND_SEALS as [ $file, $alt, $w, $h ] ) {
			$out .= sprintf( '<img src="%s" alt="%s" width="%d" height="%d" loading="lazy">', esc_url( CV_URI . '/assets/images/' . $file ), esc_attr( $alt ), $w, $h );
		}
	}
	return $out;
}

/* ---------- Saída ---------- */

// Cores e fontes que fogem do padrão viram variáveis CSS (depois do main.css).
add_action( 'wp_enqueue_scripts', function () {
	$vars = [];
	foreach ( CV_BRAND_COLORS as $key => [ $var, , $default ] ) {
		$value = cv_brand_color( $key );
		if ( strtolower( $value ) !== strtolower( $default ) ) {
			$vars[] = "{$var}:{$value}";
		}
	}
	foreach ( CV_BRAND_FONTS as $key => [ $var, , $default, $fallback ] ) {
		$family = trim( preg_replace( '/[^\p{L}\p{N} \-]/u', '', (string) cv_field( "brand_font_{$key}", '' ) ) );
		if ( $family !== '' && $family !== $default ) {
			$vars[] = sprintf( '%s:"%s", %s', $var, $family, $fallback );
		}
	}
	if ( $vars ) {
		wp_add_inline_style( 'cv-main', ':root{' . implode( ';', $vars ) . '}' );
	}
}, 20 );

// Verificação de domínio do Facebook / Meta Business.
add_action( 'wp_head', function () {
	// Nunca salvo (null): código da Contravenção. Salvo em branco: sem tag.
	$saved = function_exists( 'get_field' ) ? get_field( 'brand_fb_verification', 'option' ) : null;
	$code  = preg_replace( '/[^A-Za-z0-9]/', '', (string) ( $saved ?? CV_BRAND_FB_VERIFICATION ) );
	if ( $code !== '' ) {
		printf( '<meta name="facebook-domain-verification" content="%s" />' . "\n", esc_attr( $code ) );
	}
}, 1 );

/* ---------- Envio de SVG (logotipo, mascote, selos) ---------- */
// Só para quem administra o tema, e o arquivo é limpo antes de entrar na biblioteca.

add_filter( 'upload_mimes', function ( array $mimes ): array {
	if ( current_user_can( 'edit_theme_options' ) ) {
		$mimes['svg'] = 'image/svg+xml';
	}
	return $mimes;
} );

// Alguns servidores identificam o SVG como text/plain ou text/html: confirma pela extensão.
add_filter( 'wp_check_filetype_and_ext', function ( $data, $file, $filename ) {
	if ( current_user_can( 'edit_theme_options' ) && strtolower( pathinfo( (string) $filename, PATHINFO_EXTENSION ) ) === 'svg' ) {
		$data['ext']             = 'svg';
		$data['type']            = 'image/svg+xml';
		$data['proper_filename'] = $data['proper_filename'] ?? false;
	}
	return $data;
}, 10, 3 );

$cv_svg_prefilter = function ( array $file ): array {
	if ( strtolower( pathinfo( (string) $file['name'], PATHINFO_EXTENSION ) ) !== 'svg' ) {
		return $file;
	}
	$clean = cv_brand_svg_clean( (string) file_get_contents( $file['tmp_name'] ) );
	if ( $clean === '' ) {
		$file['error'] = 'Este SVG não pôde ser lido. Exporte de novo como SVG simples (sem scripts, imagens embutidas ou estilos).';
		return $file;
	}
	file_put_contents( $file['tmp_name'], $clean );
	return $file;
};
add_filter( 'wp_handle_upload_prefilter', $cv_svg_prefilter );   // biblioteca de mídia
add_filter( 'wp_handle_sideload_prefilter', $cv_svg_prefilter ); // envios por código
