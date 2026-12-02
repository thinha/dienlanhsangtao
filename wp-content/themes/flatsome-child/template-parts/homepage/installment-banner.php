<?php
/**
 * Homepage — 0% installment promotional banner (Darling & Sanaky freezers).
 *
 * @package Flatsome_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$banner_enabled = function_exists( 'dmc_tmp_hp_installment_banner_enabled' )
	? dmc_tmp_hp_installment_banner_enabled()
	: true;

if ( ! $banner_enabled ) {
	return;
}

$custom_banner = function_exists( 'dmc_tmp_get_hp_installment_banner' )
	? dmc_tmp_get_hp_installment_banner()
	: null;

if ( ! empty( $custom_banner['image']['url'] ) ) :
	$custom_img  = $custom_banner['image'];
	$custom_link = $custom_banner['link'] ?? '';
	?>
	<section class="dmc-installment-banner dmc-installment-banner--image" aria-label="<?php esc_attr_e( 'Trả góp 0% lãi suất', 'flatsome-child' ); ?>">
		<?php if ( '' !== $custom_link ) : ?>
			<a href="<?php echo esc_url( $custom_link ); ?>" class="dmc-installment-banner__link">
				<img
					src="<?php echo esc_url( $custom_img['url'] ); ?>"
					alt="<?php echo esc_attr( ! empty( $custom_img['alt'] ) ? $custom_img['alt'] : get_bloginfo( 'name' ) ); ?>"
					class="dmc-installment-banner__img"
					loading="lazy"
				>
			</a>
		<?php else : ?>
			<img
				src="<?php echo esc_url( $custom_img['url'] ); ?>"
				alt="<?php echo esc_attr( ! empty( $custom_img['alt'] ) ? $custom_img['alt'] : get_bloginfo( 'name' ) ); ?>"
				class="dmc-installment-banner__img"
				loading="lazy"
			>
		<?php endif; ?>
	</section>
	<?php
	return;
endif;

$logo_url    = get_stylesheet_directory_uri() . '/assets/imgs/commons/logo-st-color.png';
$hotline_raw = '0909 628 704';
$hotline_tel = '0909628704';
?>
<section class="dmc-installment-banner" aria-label="<?php esc_attr_e( 'Trả góp 0% lãi suất', 'flatsome-child' ); ?>">
	<div class="dmc-installment-banner__bg" aria-hidden="true">
		<svg class="dmc-installment-banner__wave-left" viewBox="0 0 60 130" preserveAspectRatio="none">
			<path d="M22,0 C46,35 6,85 28,130 L60,130 L60,0 Z" fill="#f3f8ff"/>
			<path d="M22,0 C46,35 6,85 28,130" fill="none" stroke="#1868d8" stroke-width="3.5"/>
		</svg>
		<svg class="dmc-installment-banner__wave-right" viewBox="0 0 420 130" preserveAspectRatio="none">
			<defs>
				<linearGradient id="dmcInstBlueGrad" x1="0%" y1="0%" x2="100%" y2="100%">
					<stop offset="0%" stop-color="#1670e6"/>
					<stop offset="55%" stop-color="#0753c4"/>
					<stop offset="100%" stop-color="#043f9b"/>
				</linearGradient>
			</defs>
			<path d="M125,0 C95,48 55,105 0,130 L420,130 L420,0 Z" fill="url(#dmcInstBlueGrad)"/>
			<path d="M145,0 C115,52 72,108 18,130 L420,130 L420,0 Z" fill="rgba(255,255,255,0.06)"/>
		</svg>
	</div>

	<div class="dmc-installment-banner__inner">
		<div class="dmc-installment-banner__brand">
			<img
				src="<?php echo esc_url( $logo_url ); ?>"
				alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
				class="dmc-installment-banner__logo"
				loading="lazy"
			>
			<div class="dmc-installment-banner__trust-badge">
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
					<path d="M12 2L4 5.5V11.5C4 16.8 7.4 21.6 12 23C16.6 21.6 20 16.8 20 11.5V5.5L12 2Z" fill="#ffffff"/>
					<path d="M9.5 12.2L11.2 13.9L15 10.1" stroke="#0758c9" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
				<span><?php esc_html_e( 'Uy tín tạo niềm tin', 'flatsome-child' ); ?></span>
			</div>
		</div>

		<div class="dmc-installment-banner__center">
			<div class="dmc-installment-banner__headline">
				<span class="dmc-installment-banner__title-text"><?php esc_html_e( 'TRẢ GÓP', 'flatsome-child' ); ?></span>
				<span class="dmc-installment-banner__zero">0<small>%</small></span>
				<span class="dmc-installment-banner__title-text"><?php esc_html_e( 'LÃI SUẤT', 'flatsome-child' ); ?></span>
			</div>

			<div class="dmc-installment-banner__features">
				<div class="dmc-installment-banner__feature">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" fill="#0758c9"/>
						<path d="M14 2v6h6" fill="#7eb6ff"/>
						<path d="M8 13h8M8 17h5" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round"/>
					</svg>
					<span><?php esc_html_e( 'Thủ tục đơn giản', 'flatsome-child' ); ?></span>
				</div>

				<div class="dmc-installment-banner__feature">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<circle cx="12" cy="13" r="8" stroke="#0758c9" stroke-width="2.2" fill="#e8f1ff"/>
						<path d="M12 9v4l2.5 1.5M10 2h4" stroke="#0758c9" stroke-width="2.2" stroke-linecap="round"/>
					</svg>
					<span><?php esc_html_e( 'Duyệt nhanh', 'flatsome-child' ); ?></span>
				</div>

				<div class="dmc-installment-banner__feature">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<rect x="3" y="4" width="18" height="17" rx="2.5" fill="#0758c9"/>
						<path d="M3 9h18" stroke="#ffffff" stroke-width="1.8"/>
						<path d="M8 2v4M16 2v4" stroke="#0758c9" stroke-width="2.2" stroke-linecap="round"/>
						<circle cx="8.5" cy="13.5" r="1" fill="#ffffff"/>
						<circle cx="12" cy="13.5" r="1" fill="#ffffff"/>
						<circle cx="15.5" cy="13.5" r="1" fill="#ffffff"/>
						<circle cx="8.5" cy="17" r="1" fill="#ffffff"/>
						<circle cx="12" cy="17" r="1" fill="#ffffff"/>
					</svg>
					<span><?php esc_html_e( 'Kỳ hạn linh hoạt', 'flatsome-child' ); ?></span>
				</div>

				<div class="dmc-installment-banner__apply-pill">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<path d="M12 2v20M2 12h20M4.9 4.9l14.2 14.2M19.1 4.9L4.9 19.1" stroke="#ffffff" stroke-width="2.2" stroke-linecap="round"/>
					</svg>
					<span><?php esc_html_e( 'Áp dụng cho tủ đông Darling, Sanaky', 'flatsome-child' ); ?></span>
				</div>
			</div>
		</div>

		<div class="dmc-installment-banner__visuals">
			<div class="dmc-installment-banner__card-graphic" aria-hidden="true">
				<svg width="92" height="62" viewBox="0 0 110 74" fill="none">
					<defs>
						<linearGradient id="dmcCardGrad" x1="0%" y1="0%" x2="100%" y2="100%">
							<stop offset="0%" stop-color="#1e88ff"/>
							<stop offset="100%" stop-color="#0545a8"/>
						</linearGradient>
					</defs>
					<g transform="rotate(-8 55 37)">
						<rect x="8" y="8" width="94" height="58" rx="7" fill="url(#dmcCardGrad)" stroke="rgba(255,255,255,0.45)" stroke-width="1.2"/>
						<text x="16" y="20" fill="rgba(255,255,255,0.85)" font-size="6.5" font-weight="700" font-family="Arial, sans-serif">CREDIT CARD</text>
						<rect x="16" y="26" width="13" height="10" rx="2" fill="#f7c844"/>
						<text x="16" y="47" fill="#ffffff" font-size="7.2" font-weight="700" font-family="monospace">1234 5678 9012 3456</text>
						<text x="16" y="57" fill="rgba(255,255,255,0.8)" font-size="5.5" font-family="Arial, sans-serif">JOHN DOE</text>
					</g>
					<circle cx="15" cy="40" r="10" fill="#ffffff" stroke="#1e88ff" stroke-width="2"/>
					<path d="M11 40l2.8 2.8 5.2-5.4" stroke="#0758c9" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</div>

			<div class="dmc-installment-banner__freezers" aria-hidden="true">
				<svg width="132" height="82" viewBox="0 0 150 92" fill="none">
					<!-- Darling Freezer -->
					<g transform="translate(2, 10)">
						<rect x="0" y="6" width="68" height="62" rx="3" fill="#f8fafd" stroke="#cdd8ea" stroke-width="1.2"/>
						<rect x="0" y="0" width="68" height="9" rx="2" fill="#e9eff8" stroke="#c3d0e5" stroke-width="1"/>
						<rect x="12" y="10" width="14" height="3.5" rx="1.5" fill="#9fb2cf"/>
						<rect x="42" y="10" width="14" height="3.5" rx="1.5" fill="#9fb2cf"/>
						<rect x="0" y="68" width="68" height="5" rx="1" fill="#d8e2f0"/>
						<circle cx="8" cy="75" r="2.5" fill="#475569"/>
						<circle cx="60" cy="75" r="2.5" fill="#475569"/>
						<text x="34" y="42" text-anchor="middle" fill="#e11d2e" font-size="9.5" font-weight="800" font-family="Arial, sans-serif">DARLING</text>
					</g>
					<!-- Sanaky Freezer -->
					<g transform="translate(74, 4)">
						<rect x="0" y="6" width="72" height="68" rx="3" fill="#ffffff" stroke="#cdd8ea" stroke-width="1.2"/>
						<rect x="0" y="0" width="72" height="9" rx="2" fill="#eef3fa" stroke="#c3d0e5" stroke-width="1"/>
						<rect x="14" y="10" width="15" height="3.5" rx="1.5" fill="#9fb2cf"/>
						<rect x="44" y="10" width="15" height="3.5" rx="1.5" fill="#9fb2cf"/>
						<rect x="0" y="74" width="72" height="5" rx="1" fill="#d8e2f0"/>
						<circle cx="9" cy="81" r="2.5" fill="#475569"/>
						<circle cx="63" cy="81" r="2.5" fill="#475569"/>
						<text x="36" y="45" text-anchor="middle" fill="#dc2626" font-size="10" font-weight="800" font-family="Arial, sans-serif">SANAKY</text>
					</g>
				</svg>
			</div>

			<a class="dmc-installment-banner__hotline" href="<?php echo esc_url( 'tel:' . $hotline_tel ); ?>">
				<span class="dmc-installment-banner__hotline-icon" aria-hidden="true">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none">
						<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" fill="#ffffff"/>
					</svg>
				</span>
				<span class="dmc-installment-banner__hotline-text">
					<small><?php esc_html_e( 'Hotline liên hệ:', 'flatsome-child' ); ?></small>
					<strong><?php echo esc_html( $hotline_raw ); ?></strong>
				</span>
			</a>
		</div>
	</div>
</section>
