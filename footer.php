<?php
/**
 * Footer global + drawers, busca, toast e sprite de ícones.
 */

defined( 'ABSPATH' ) || exit;

$copyright = str_replace( '{ano}', wp_date( 'Y' ), cv_field( 'footer_copyright', '© {ano} Contravenção. Todos os direitos reservados.' ) );
?>

<footer class="site-footer">
	<div class="container">
		<div class="footer-cols">
			<div class="footer-col footer-col--brand">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
					<img class="footer-mark" src="<?php echo esc_url( CV_URI . '/assets/images/macaco-footer.png' ); ?>" alt="" width="350" height="402" loading="lazy">
				</a>
			</div>
			<?php
			$whats = cv_field( 'footer_whatsapp', '(41) 99963-1609' );
			$email = cv_field( 'footer_email', 'contato@contravencao.com' );
			$hours = cv_field( 'footer_hours', 'Segunda à Sexta das 9h às 19h' );
			?>
			<div class="footer-col footer-col--contact">
				<?php if ( $whats ) : ?>
					<h4>Fale por WhatsApp</h4>
					<p>SAC<br><a href="<?php echo esc_url( cv_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $whats ); ?></a></p>
				<?php endif; ?>
				<?php if ( $email ) : ?>
					<h4>Fale por e-mail</h4>
					<p><a href="<?php echo esc_url( 'mailto:' . antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></p>
				<?php endif; ?>
				<?php if ( $hours ) : ?>
					<h4>Horário de atendimento</h4>
					<p><?php echo esc_html( $hours ); ?></p>
				<?php endif; ?>
			</div>
			<?php foreach ( [ 'footer-2', 'footer-3' ] as $loc ) : ?>
				<?php if ( has_nav_menu( $loc ) ) : ?>
					<div class="footer-col">
						<h4><?php echo esc_html( cv_menu_title( $loc ) ); ?></h4>
						<?php cv_menu( $loc ); ?>
					</div>
				<?php endif; ?>
			<?php endforeach; ?>
			<div class="footer-col footer-col--seals">
				<?php
				$img = static function ( string $file, string $alt, int $w, int $h ): void {
					printf( '<img src="%s" alt="%s" width="%d" height="%d" loading="lazy">', esc_url( CV_URI . '/assets/images/' . $file ), esc_attr( $alt ), $w, $h );
				};
				?>
				<div class="footer-seals">
					<?php
					$img( 'selo_Footer.png', 'Loja confiável — Yourviews', 88, 91 );
					$img( 'selo_google.png', 'Google Safe Browsing', 118, 36 );
					$img( 'selo_selo_lojaprotegida.gif', 'Loja protegida', 130, 38 );
					?>
				</div>
				<div class="footer-pay" aria-label="Formas de pagamento">
					<?php
					$img( 'selo_pag_peqpix.png', 'Pix', 45, 36 );
					$img( 'selo_pag_peqcartaovisa.png', 'Visa', 45, 36 );
					$img( 'selo_pag_peqcartaomastercard.png', 'Mastercard', 45, 36 );
					$img( 'selo_pag_peqcartaoelo.png', 'Elo', 45, 36 );
					$img( 'selo_pag_peqboletotraycheckout.png', 'Boleto', 45, 36 );
					?>
				</div>
			</div>
		</div>

		<div class="footer-bottom">
			<p><?php echo esc_html( $copyright ); ?></p>
		</div>
	</div>
	<div class="footer-wordmark" aria-hidden="true">
		<?php echo cv_lettering() ?: esc_html( mb_strtoupper( get_bloginfo( 'name' ) ) ); // phpcs:ignore ?>
	</div>
</footer>

<?php
get_template_part( 'template-parts/overlays' );
get_template_part( 'template-parts/icons' );
wp_footer();
?>
</body>
</html>
