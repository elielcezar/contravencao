<?php
/**
 * Painel do admin: troca os blocos genéricos por um resumo da loja com atalhos.
 *
 * - Checklist da loja: o roteiro de NOVA-LOJA.md conferido sozinho (✅ / ⚠️).
 * - Identidade, Vendas e entrega, Contato e rodapé, Home: o que está configurado
 *   e links que abrem direto na aba certa (#aba, ver assets/js/admin-acf.js).
 *
 * Os campos continuam nas páginas do tema (Identidade, Geral, Home).
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_dashboard_setup', function () {
	// Blocos genéricos. Ficam "Status do WooCommerce" e "Avaliações recentes".
	remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
	remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );
	remove_meta_box( 'e-dashboard-overview', 'dashboard', 'normal' );
	remove_meta_box( 'wc_admin_dashboard_setup', 'dashboard', 'normal' );
	remove_action( 'welcome_panel', 'wp_welcome_panel' );

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	add_meta_box( 'cv_dash_checklist', 'Checklist da loja', 'cv_dash_checklist', 'dashboard', 'normal', 'high' );
	add_meta_box( 'cv_dash_brand', 'Identidade', 'cv_dash_brand', 'dashboard', 'side', 'high' );
	add_meta_box( 'cv_dash_sales', 'Vendas e entrega', 'cv_dash_sales', 'dashboard', 'column3', 'high' );
	add_meta_box( 'cv_dash_contact', 'Contato e rodapé', 'cv_dash_contact', 'dashboard', 'column4', 'high' );
	add_meta_box( 'cv_dash_home', 'Home', 'cv_dash_home', 'dashboard', 'column4', 'default' );
}, 100 );

// Fundo branco em todo o admin (o padrão é cinza #f0f0f1).
add_action( 'admin_head', function () {
	echo '<style>html.wp-toolbar, body.wp-admin, #wpwrap, #wpcontent, #wpbody { background: #fff; }</style>';
} );

add_action( 'admin_head-index.php', function () {
	echo '<style>
		.cv-dash p { margin: 0 0 10px; }
		.cv-dash h4 { margin: 14px 0 6px; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; color: #646970; }
		.cv-dash h4:first-child { margin-top: 0; }
		.cv-check { margin: 0; }
		.cv-check li { display: grid; grid-template-columns: 20px 1fr; gap: 2px 8px; margin: 0; padding: 8px 0; border-top: 1px solid #f0f0f1; }
		.cv-check li:first-child { border-top: 0; padding-top: 0; }
		.cv-check .dashicons { grid-row: span 2; font-size: 18px; width: 18px; height: 18px; }
		.cv-check .is-ok .dashicons { color: #00a32a; }
		.cv-check .is-warn .dashicons { color: #dba617; }
		.cv-check .is-info .dashicons { color: #8c8f94; }
		.cv-check a { font-weight: 600; text-decoration: none; }
		.cv-check small { color: #646970; }
		.cv-dash__count { float: right; font-weight: 400; color: #646970; }
		.cv-logo { display: grid; grid-template-columns: 1fr 1fr; gap: 6px; margin-bottom: 4px; }
		.cv-logo > div { display: grid; place-items: center; min-height: 56px; padding: 10px; border: 1px solid #dcdcde; border-radius: 4px; }
		.cv-logo .is-dark { background: #1d2327; color: #fff; border-color: #1d2327; }
		.cv-logo svg { width: 100%; max-width: 160px; height: auto; max-height: 36px; }
		.cv-logo .lettering { display: block; }
		.cv-marks { display: flex; gap: 6px; }
		.cv-marks > div { display: grid; place-items: center; width: 64px; height: 64px; border: 1px solid #dcdcde; border-radius: 4px; font-size: 11px; color: #646970; text-align: center; }
		.cv-marks .is-dark { background: #1d2327; border-color: #1d2327; }
		.cv-marks img { max-width: 52px; max-height: 52px; width: auto; height: auto; }
		.cv-swatches { display: flex; flex-wrap: wrap; gap: 6px; }
		.cv-swatches span { width: 24px; height: 24px; border-radius: 50%; box-shadow: inset 0 0 0 1px rgba(0,0,0,.15); }
		.cv-kv { display: grid; grid-template-columns: auto 1fr; gap: 4px 12px; margin: 0; }
		.cv-kv dt { color: #646970; }
		.cv-kv dd { margin: 0; }
		.cv-links { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 12px; }
		.cv-sections { margin: 0; columns: 2; }
		.cv-sections li { margin: 0 0 6px; }
	</style>';
} );

/* ---------- Utilitários ---------- */

/** Link para uma página do tema, já na aba (o rótulo da aba vira #slug). */
function cv_dash_url( string $page, string $tab = '' ): string {
	return admin_url( 'admin.php?page=' . $page ) . ( $tab !== '' ? '#' . sanitize_title( $tab ) : '' );
}

/** null quando o campo nunca foi salvo (o site usa o padrão do tema). */
function cv_dash_saved( string $name ) {
	return function_exists( 'get_field' ) ? get_field( $name, 'option' ) : null;
}

function cv_dash_button( string $label, string $url, bool $primary = false ): string {
	return sprintf( '<a class="button%s" href="%s">%s</a>', $primary ? ' button-primary' : '', esc_url( $url ), esc_html( $label ) );
}

/** Plugin ativo pela pasta (ex.: complianz-gdpr). */
function cv_dash_plugin_active( string $folder ): bool {
	foreach ( (array) get_option( 'active_plugins', [] ) as $plugin ) {
		if ( str_starts_with( $plugin, $folder . '/' ) ) {
			return true;
		}
	}
	return false;
}

/** Itens do checklist: [estado ok|warn|info, título, detalhe, link]. */
function cv_dash_items(): array {
	$items = [];
	$add   = static function ( string $state, string $title, string $detail, string $url ) use ( &$items ) {
		$items[] = compact( 'state', 'title', 'detail', 'url' );
	};
	$general = 'cv-general';

	// Identidade
	$add( cv_field( 'brand_logo' ) ? 'ok' : 'warn', 'Logotipo', cv_field( 'brand_logo' ) ? 'Enviado.' : 'Não enviado: o topo mostra o nome do site em texto.', cv_dash_url( 'cv-brand', 'Logotipo' ) );
	$add( has_site_icon() ? 'ok' : 'warn', 'Ícone do site (favicon)', has_site_icon() ? 'Definido.' : 'Não definido.', admin_url( 'customize.php?autofocus[section]=title_tagline' ) );

	$seals = cv_field( 'brand_seals', [] );
	if ( ! cv_enabled( 'brand_seals_show' ) ) {
		$add( 'ok', 'Selos do rodapé', 'Desligados.', cv_dash_url( 'cv-brand', 'Selos do rodapé' ) );
	} elseif ( is_array( $seals ) && $seals ) {
		$add( 'ok', 'Selos do rodapé', sprintf( _n( '%d selo próprio.', '%d selos próprios.', count( $seals ) ), count( $seals ) ), cv_dash_url( 'cv-brand', 'Selos do rodapé' ) );
	} else {
		$add( 'warn', 'Selos do rodapé', 'Usando os selos padrão do tema (Contravenção).', cv_dash_url( 'cv-brand', 'Selos do rodapé' ) );
	}

	$fb = cv_dash_saved( 'brand_fb_verification' );
	if ( $fb === null ) {
		$add( 'warn', 'Verificação de domínio do Facebook', 'Usando o código padrão do tema (Contravenção). Salve o código deste domínio, ou deixe em branco.', cv_dash_url( 'cv-brand', 'Facebook' ) );
	} else {
		$add( trim( (string) $fb ) !== '' ? 'ok' : 'info', 'Verificação de domínio do Facebook', trim( (string) $fb ) !== '' ? 'Código salvo.' : 'Sem verificação.', cv_dash_url( 'cv-brand', 'Facebook' ) );
	}

	// Contato
	$whats = cv_dash_saved( 'footer_whatsapp' );
	$email = cv_dash_saved( 'footer_email' );
	if ( $whats === null || $email === null ) {
		$add( 'warn', 'WhatsApp e e-mail do SAC', 'Usando o padrão do tema (Contravenção). Confira e salve em Geral > Rodapé.', cv_dash_url( $general, 'Rodapé' ) );
	} else {
		$add( 'ok', 'WhatsApp e e-mail do SAC', trim( $whats . ' · ' . $email, ' ·' ), cv_dash_url( $general, 'Rodapé' ) );
	}

	// Conteúdo
	$add( has_nav_menu( 'primary' ) ? 'ok' : 'warn', 'Menu principal', has_nav_menu( 'primary' ) ? 'Definido.' : 'Nenhum menu no local "principal".', admin_url( 'nav-menus.php?action=locations' ) );

	$pages = [];
	foreach ( [ 'Termos' => (int) get_option( 'woocommerce_terms_page_id' ), 'Privacidade' => (int) get_option( 'wp_page_for_privacy_policy' ) ] as $label => $id ) {
		if ( ! $id || get_post_status( $id ) !== 'publish' ) {
			$pages[] = $label;
		}
	}
	$add( $pages ? 'warn' : 'ok', 'Termos e Privacidade', $pages ? 'Falta definir/publicar: ' . implode( ', ', $pages ) . '.' : 'Publicadas.', $pages && in_array( 'Termos', $pages, true ) ? admin_url( 'admin.php?page=wc-settings&tab=advanced' ) : admin_url( 'options-privacy.php' ) );

	$add( cv_dash_plugin_active( 'complianz-gdpr' ) ? 'ok' : 'warn', 'Aviso de cookies (LGPD)', cv_dash_plugin_active( 'complianz-gdpr' ) ? 'Complianz ativo.' : 'Complianz não está ativo.', admin_url( 'plugins.php' ) );

	if ( class_exists( 'WooCommerce' ) ) {
		$products = (int) ( wp_count_posts( 'product' )->publish ?? 0 );
		$add( $products ? 'ok' : 'warn', 'Produtos', $products ? sprintf( '%d publicados.', $products ) : 'Nenhum produto publicado.', admin_url( 'edit.php?post_type=product' ) );

		$address = trim( get_option( 'woocommerce_store_address', '' ) . ' ' . get_option( 'woocommerce_store_city', '' ) );
		$add( $address !== '' ? 'ok' : 'warn', 'Endereço da loja', $address !== '' ? $address : 'Não preenchido (usado em e-mails e no cálculo de frete).', admin_url( 'admin.php?page=wc-settings&tab=general' ) );

		$zones = cv_dash_shipping_zones();
		$add( $zones ? 'ok' : 'warn', 'Entrega', $zones ? sprintf( _n( '%d zona com métodos ativos.', '%d zonas com métodos ativos.', $zones ), $zones ) : 'Nenhuma zona de entrega com método ativo.', admin_url( 'admin.php?page=wc-settings&tab=shipping' ) );

		$pay = cv_dash_gateways();
		if ( ! $pay['enabled'] ) {
			$add( 'warn', 'Pagamento', 'Nenhuma forma de pagamento ativa.', admin_url( 'admin.php?page=wc-settings&tab=checkout' ) );
		} else {
			$notes = [];
			if ( $pay['test'] ) {
				$notes[] = 'em modo de teste: ' . implode( ', ', $pay['test'] );
			}
			if ( $pay['debug'] ) {
				$notes[] = 'registro (debug) ligado: ' . implode( ', ', $pay['debug'] ) . ' (grava dados dos clientes nos logs)';
			}
			$add( $notes ? 'warn' : 'ok', 'Pagamento', implode( ', ', $pay['enabled'] ) . ( $notes ? '. ' . ucfirst( implode( '; ', $notes ) ) . '.' : '.' ), admin_url( 'admin.php?page=wc-settings&tab=checkout' ) );
		}

		$soon = get_option( 'woocommerce_coming_soon' ) === 'yes';
		$add( $soon ? 'warn' : 'ok', 'Loja visível', $soon ? 'Modo "Em breve" ligado: visitantes não veem a loja.' : 'Aberta ao público.', admin_url( 'admin.php?page=wc-settings&tab=site-visibility' ) );
	}

	return $items;
}

/** Zonas de entrega (incluindo "demais regiões") com ao menos um método ativo. */
function cv_dash_shipping_zones(): int {
	$zones   = WC_Shipping_Zones::get_zones();
	$zones[] = [ 'shipping_methods' => ( new WC_Shipping_Zone( 0 ) )->get_shipping_methods() ];
	$count   = 0;
	foreach ( $zones as $zone ) {
		foreach ( $zone['shipping_methods'] as $method ) {
			if ( $method->enabled === 'yes' ) {
				$count++;
				break;
			}
		}
	}
	return $count;
}

/** Formas de pagamento ativas, e quais estão em teste ou com registro ligado. */
function cv_dash_gateways(): array {
	$out = [ 'enabled' => [], 'test' => [], 'debug' => [] ];
	foreach ( WC()->payment_gateways()->payment_gateways() as $gateway ) {
		if ( $gateway->enabled !== 'yes' ) {
			continue;
		}
		$title            = wp_strip_all_tags( $gateway->get_method_title() ?: $gateway->get_title() );
		$out['enabled'][] = $title;
		// Cada plugin dá um nome à opção; procura os mais comuns.
		foreach ( (array) $gateway->settings as $key => $value ) {
			$key = strtolower( (string) $key );
			if ( ( str_contains( $key, 'sandbox' ) || str_contains( $key, 'testmode' ) || $key === 'environment' ) && in_array( $value, [ 'yes', 'sandbox', 'test' ], true ) ) {
				$out['test'][] = $title;
			}
			if ( ( $key === 'debug' || $key === 'logs' || $key === 'log' || str_contains( $key, 'debug' ) ) && $value === 'yes' ) {
				$out['debug'][] = $title;
			}
		}
	}
	$out['test']  = array_values( array_unique( $out['test'] ) );
	$out['debug'] = array_values( array_unique( $out['debug'] ) );
	return $out;
}

/* ---------- Blocos ---------- */

function cv_dash_checklist(): void {
	$items   = cv_dash_items();
	$pending = count( array_filter( $items, fn( $i ) => $i['state'] === 'warn' ) );
	echo '<div class="cv-dash">';
	printf( '<p>%s</p>', $pending ? sprintf( _n( '<strong>%d item</strong> para conferir.', '<strong>%d itens</strong> para conferir.', $pending ), $pending ) : '<strong>Tudo certo.</strong> Nada pendente.' ); // phpcs:ignore
	echo '<ul class="cv-check">';
	$icons = [ 'ok' => 'yes-alt', 'warn' => 'warning', 'info' => 'info-outline' ];
	foreach ( $items as $i ) {
		printf(
			'<li class="is-%1$s"><span class="dashicons dashicons-%2$s" aria-hidden="true"></span><a href="%3$s">%4$s</a><small>%5$s</small></li>',
			esc_attr( $i['state'] ), esc_attr( $icons[ $i['state'] ] ), esc_url( $i['url'] ), esc_html( $i['title'] ), esc_html( $i['detail'] )
		);
	}
	echo '</ul></div>';
}

function cv_dash_brand(): void {
	echo '<div class="cv-dash">';

	echo '<h4>Logotipo</h4>';
	$logo = cv_lettering();
	if ( $logo ) {
		printf( '<div class="cv-logo"><div>%1$s</div><div class="is-dark">%1$s</div></div>', $logo ); // phpcs:ignore -- SVG limpo em cv_brand_logo_svg()
	} else {
		echo '<p>Não enviado.</p>';
	}

	echo '<h4>Mascote</h4><div class="cv-marks">';
	foreach ( [ 'menu' => [ 'Menu', '' ], 'footer' => [ 'Rodapé', 'is-dark' ] ] as $where => [ $label, $class ] ) {
		$mark = cv_brand_mark( $where, '' );
		printf( '<div class="%s" title="%s">%s</div>', esc_attr( $class ), esc_attr( $label ), $mark ?: esc_html( $label . ': nenhum' ) ); // phpcs:ignore
	}
	echo '</div>';

	echo '<h4>Cores</h4><div class="cv-swatches">';
	foreach ( CV_BRAND_COLORS as $key => [ , $label ] ) {
		$color = cv_brand_color( $key );
		printf( '<span style="background:%s" title="%s"></span>', esc_attr( $color ), esc_attr( $label . ': ' . $color ) );
	}
	echo '</div>';

	echo '<h4>Fontes</h4><dl class="cv-kv">';
	foreach ( CV_BRAND_FONTS as $key => [ , $label, $default ] ) {
		printf( '<dt>%s</dt><dd>%s</dd>', esc_html( $label ), esc_html( (string) cv_field( "brand_font_{$key}", $default ) ) );
	}
	echo '</dl>';

	echo '<div class="cv-links">';
	echo cv_dash_button( 'Editar identidade', cv_dash_url( 'cv-brand' ), true ); // phpcs:ignore
	foreach ( [ 'Cores', 'Fontes', 'Selos do rodapé' ] as $tab ) {
		echo cv_dash_button( $tab, cv_dash_url( 'cv-brand', $tab ) ); // phpcs:ignore
	}
	echo '</div></div>';
}

function cv_dash_sales(): void {
	echo '<div class="cv-dash">';
	if ( ! class_exists( 'WooCommerce' ) ) {
		echo '<p>WooCommerce inativo.</p></div>';
		return;
	}
	$pay = cv_dash_gateways();
	echo '<h4>Pagamento</h4><dl class="cv-kv">';
	printf( '<dt>Ativas</dt><dd>%s</dd>', esc_html( $pay['enabled'] ? implode( ', ', $pay['enabled'] ) : 'nenhuma' ) );
	$inst = (int) cv_field( 'pay_installments', 6 );
	$min  = (float) cv_field( 'pay_min_installment', 0 );
	printf( '<dt>Parcelas</dt><dd>até %dx sem juros%s</dd>', $inst, $min > 0 ? esc_html( ', mínimo de ' . html_entity_decode( wp_strip_all_tags( wc_price( $min ) ) ) ) : '' );
	echo '</dl>';

	echo '<h4>Entrega</h4><dl class="cv-kv">';
	printf( '<dt>Zonas</dt><dd>%d com métodos ativos</dd>', cv_dash_shipping_zones() );
	$rule = function_exists( 'cv_free_shipping_rule' ) ? cv_free_shipping_rule() : null;
	if ( ! $rule ) {
		$free = 'desligado';
	} elseif ( $rule['min'] > 0 ) {
		$free = 'acima de ' . html_entity_decode( wp_strip_all_tags( wc_price( $rule['min'] ) ) ) . ( $rule['partial'] ? ' (algumas regiões)' : '' );
	} else {
		$free = 'em qualquer valor' . ( $rule['partial'] ? ' (algumas regiões)' : '' );
	}
	printf( '<dt>Frete grátis</dt><dd>%s</dd>', esc_html( $free ) );
	echo '</dl>';

	echo '<div class="cv-links">';
	echo cv_dash_button( 'Pagamentos', admin_url( 'admin.php?page=wc-settings&tab=checkout' ) ); // phpcs:ignore
	echo cv_dash_button( 'Entrega', admin_url( 'admin.php?page=wc-settings&tab=shipping' ) ); // phpcs:ignore
	echo cv_dash_button( 'Parcelas', cv_dash_url( 'cv-general', 'Pagamento' ) ); // phpcs:ignore
	echo cv_dash_button( 'Textos do frete', cv_dash_url( 'cv-general', 'Frete grátis' ) ); // phpcs:ignore
	if ( cv_dash_plugin_active( 'social-proof-notices' ) ) {
		echo cv_dash_button( 'Prova social', admin_url( 'admin.php?page=spn-settings' ) ); // phpcs:ignore
	}
	echo '</div></div>';
}

function cv_dash_contact(): void {
	$rows = [
		'WhatsApp' => cv_field( 'footer_whatsapp', '(41) 99963-1609' ),
		'E-mail'   => cv_field( 'footer_email', 'contato@contravencao.com' ),
		'Horário'  => cv_field( 'footer_hours', 'Segunda à Sexta das 9h às 19h' ),
		'Topbar'   => cv_field( 'topbar_notice', '' ),
	];
	echo '<div class="cv-dash"><dl class="cv-kv">';
	foreach ( $rows as $label => $value ) {
		printf( '<dt>%s</dt><dd>%s</dd>', esc_html( $label ), esc_html( $value ?: '—' ) );
	}
	echo '</dl><div class="cv-links">';
	echo cv_dash_button( 'Rodapé', cv_dash_url( 'cv-general', 'Rodapé' ), true ); // phpcs:ignore
	echo cv_dash_button( 'Topbar', cv_dash_url( 'cv-general', 'Topbar' ) ); // phpcs:ignore
	echo cv_dash_button( 'Menus', admin_url( 'nav-menus.php' ) ); // phpcs:ignore
	echo '</div></div>';
}

function cv_dash_home(): void {
	$tabs = [];
	if ( function_exists( 'acf_get_fields' ) ) {
		foreach ( (array) acf_get_fields( 'group_cv_home' ) as $field ) {
			if ( ( $field['type'] ?? '' ) === 'tab' ) {
				$tabs[] = $field['label'];
			}
		}
	}
	echo '<div class="cv-dash">';
	if ( $tabs ) {
		echo '<ul class="cv-sections">';
		foreach ( $tabs as $label ) {
			printf( '<li><a href="%s">%s</a></li>', esc_url( cv_dash_url( 'cv-home', $label ) ), esc_html( $label ) );
		}
		echo '</ul>';
	}
	echo '<div class="cv-links">';
	echo cv_dash_button( 'Editar home', cv_dash_url( 'cv-home' ), true ); // phpcs:ignore
	echo cv_dash_button( 'Ver site', home_url( '/' ) ); // phpcs:ignore
	echo '</div></div>';
}
