<?php
/**
 * Caixinha "Frete grátis" na página do produto, lida do método "Frete grátis"
 * configurado em WooCommerce > Configurações > Entrega > Zonas de entrega.
 * Sem método ativo, a caixinha não aparece.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Regra de frete grátis da loja.
 *
 * @return array{min: float, partial: bool}|null
 *   min: valor mínimo do pedido (0 = qualquer valor);
 *   partial: true se alguma zona com entrega não tem frete grátis.
 */
function cv_free_shipping_rule(): ?array {
	static $rule = false;
	if ( $rule !== false ) {
		return $rule;
	}
	$rule  = null;
	$zones = WC_Shipping_Zones::get_zones();
	$zones[] = [ 'shipping_methods' => ( new WC_Shipping_Zone( 0 ) )->get_shipping_methods() ];

	$mins    = [];
	$partial = false;
	foreach ( $zones as $zone ) {
		$active   = array_filter( $zone['shipping_methods'], fn( $m ) => $m->enabled === 'yes' );
		$zone_min = null;
		foreach ( $active as $method ) {
			if ( $method->id !== 'free_shipping' ) {
				continue;
			}
			// Cupom obrigatório ("coupon" e "both") não vale como frete grátis para todos.
			$requires = (string) $method->requires;
			if ( $requires === '' ) {
				$value = 0.0;
			} elseif ( in_array( $requires, [ 'min_amount', 'either' ], true ) ) {
				$value = (float) wc_format_decimal( $method->min_amount );
			} else {
				continue;
			}
			$zone_min = $zone_min === null ? $value : min( $zone_min, $value );
		}
		if ( $zone_min !== null ) {
			$mins[] = $zone_min;
		} elseif ( $active ) {
			$partial = true; // zona que entrega, mas sem frete grátis
		}
	}

	if ( $mins ) {
		$rule = [ 'min' => min( $mins ), 'partial' => $partial ];
	}
	return $rule;
}

add_action( 'woocommerce_single_product_summary', 'cv_free_shipping_box', 32 );

function cv_free_shipping_box(): void {
	global $product;
	if ( ! $product instanceof WC_Product || ! $product->is_purchasable() || ! $product->needs_shipping() ) {
		return;
	}
	$rule = cv_free_shipping_rule();
	if ( ! $rule ) {
		return;
	}

	// Textos em Contravenção > Geral > Frete grátis.
	$title = (string) cv_field( 'ship_title', 'Frete grátis' );

	// Preço exibido (em produto variável, o menor preço entre as variações).
	$price = (float) wc_get_price_to_display( $product );
	if ( $rule['min'] <= 0 || $price >= $rule['min'] ) {
		$text = (string) cv_field( 'ship_text_free', 'Este produto tem frete grátis.' );
	} else {
		$value = html_entity_decode( wp_strip_all_tags( wc_price( $rule['min'] ) ) );
		$text  = str_replace( '{valor}', $value, (string) cv_field( 'ship_text_min', 'Em compras acima de {valor}.' ) );
	}
	if ( $rule['partial'] ) {
		// Aqui o campo em branco vale: some o complemento (cv_field voltaria ao padrão).
		$extra = function_exists( 'get_field' ) ? get_field( 'ship_text_partial', 'option' ) : null;
		$extra = $extra === null ? 'Consulte sua região no carrinho.' : trim( (string) $extra );
		if ( $extra !== '' ) {
			$text .= ' ' . $extra;
		}
	}
	?>
	<div class="product-ship">
		<span class="product-ship__icon"><?php echo cv_icon( 'truck' ); // phpcs:ignore ?></span>
		<p class="product-ship__body">
			<strong class="product-ship__title"><?php echo esc_html( $title ); ?></strong>
			<span class="product-ship__text"><?php echo esc_html( $text ); ?></span>
		</p>
	</div>
	<?php
}
