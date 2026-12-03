<?php
/**
 * Compartilhamento do produto + tags Open Graph (prévia do link no WhatsApp,
 * Facebook, X…). Só links, sem script de terceiros; copiar link e o menu
 * nativo do celular ficam em assets/js/main.js.
 */

defined( 'ABSPATH' ) || exit;

/* ---------- Botões na página do produto (abaixo do "Comprar") ---------- */

add_action( 'woocommerce_single_product_summary', 'cv_product_share', 35 );

function cv_product_share(): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$url   = get_permalink( $product->get_id() );
	$name  = wp_strip_all_tags( $product->get_name() );
	$image = wp_get_attachment_image_url( $product->get_image_id(), 'full' ) ?: '';
	$enc   = 'rawurlencode';

	$networks = [
		'whatsapp'  => [ 'WhatsApp', 'https://wa.me/?text=' . $enc( $name . ' ' . $url ) ],
		'facebook'  => [ 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $enc( $url ) ],
		'pinterest' => [ 'Pinterest', 'https://pinterest.com/pin/create/button/?url=' . $enc( $url ) . '&media=' . $enc( $image ) . '&description=' . $enc( $name ) ],
		'x'         => [ 'X', 'https://x.com/intent/post?url=' . $enc( $url ) . '&text=' . $enc( $name ) ],
	];
	?>
	<div class="product-share" data-share data-url="<?php echo esc_url( $url ); ?>" data-title="<?php echo esc_attr( $name ); ?>">
		<span class="product-share__label">Compartilhar</span>
		<ul class="product-share__list">
			<?php foreach ( $networks as $key => [ $label, $href ] ) : ?>
				<li>
					<a class="product-share__btn" href="<?php echo esc_url( $href ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( 'Compartilhar no ' . $label ); ?>">
						<?php echo cv_icon( $key ); // phpcs:ignore ?>
					</a>
				</li>
			<?php endforeach; ?>
			<li>
				<button class="product-share__btn" type="button" data-share-copy aria-label="Copiar link"><?php echo cv_icon( 'link' ); // phpcs:ignore ?></button>
			</li>
			<li data-share-native hidden>
				<button class="product-share__btn" type="button" aria-label="Mais opções de compartilhamento"><?php echo cv_icon( 'share' ); // phpcs:ignore ?></button>
			</li>
		</ul>
	</div>
	<?php
}

/* ---------- Open Graph ---------- */
// Se um plugin de SEO (Yoast, Rank Math, AIOSEO, SEOPress) for ativado, ele assume.

add_action( 'wp_head', function () {
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) ) {
		return;
	}

	$tags = [
		'og:locale'    => 'pt_BR',
		'og:site_name' => get_bloginfo( 'name' ),
		'og:type'      => 'website',
		'og:title'     => wp_get_document_title(),
		'og:url'       => is_singular() ? get_permalink() : home_url( add_query_arg( [] ) ),
	];
	$desc     = get_bloginfo( 'description' );
	$image_id = 0;

	if ( is_singular() ) {
		$post     = get_queried_object();
		$image_id = get_post_thumbnail_id( $post );
		$excerpt  = has_excerpt( $post ) ? get_the_excerpt( $post ) : $post->post_content;
		$desc     = $excerpt ?: $desc;
		$tags['og:title'] = wp_strip_all_tags( get_the_title( $post ) );
	}

	if ( function_exists( 'is_product' ) && is_product() ) {
		$product = wc_get_product( get_queried_object_id() );
		if ( $product ) {
			$tags['og:type'] = 'product';
			$desc            = $product->get_short_description() ?: $product->get_description();
			$image_id        = $product->get_image_id();
			$price           = wc_get_price_to_display( $product );
			if ( $price ) {
				$tags['product:price:amount']   = wc_format_decimal( $price, wc_get_price_decimals() );
				$tags['product:price:currency'] = get_woocommerce_currency();
			}
			$tags['product:availability'] = $product->is_in_stock() ? 'in stock' : 'out of stock';
		}
	}

	$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( (string) $desc ) ) ) );
	if ( $desc !== '' ) {
		$tags['og:description'] = wp_html_excerpt( $desc, 200, '…' );
	}

	$image = $image_id ? wp_get_attachment_image_src( $image_id, 'full' ) : false;
	if ( $image ) {
		$tags['og:image']        = $image[0];
		$tags['og:image:width']  = $image[1];
		$tags['og:image:height'] = $image[2];
	}

	foreach ( $tags as $property => $content ) {
		printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $property ), esc_attr( (string) $content ) );
	}
	printf( '<meta name="twitter:card" content="%s">' . "\n", $image ? 'summary_large_image' : 'summary' );
}, 5 );
