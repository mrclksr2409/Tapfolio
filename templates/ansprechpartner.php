<?php
/**
 * Contact person card.
 *
 * Copy this file to yourtheme/tapfolio/ansprechpartner.php to override it.
 * The markup uses the column/element classes of the Bridge theme and WPBakery.
 *
 * @package Tapfolio
 *
 * @var array $tapfolio {
 *     @type array        $contact    Contact details, see Tapfolio_Fields::get_contact().
 *     @type WP_Term|null $department Department selected by the shortcode.
 *     @type array        $action     mode (contact|button), text, class, url.
 *     @type string       $email_href mailto: link incl. subject.
 *     @type string       $phone_href tel: link of the phone number.
 *     @type string       $mobil_href tel: link of the mobile number.
 *     @type string       $vcard_url  vCard download URL (empty when disabled).
 *     @type string       $vcard_text Link text of the vCard download.
 *     @type array        $show       name, position, firma, separator, adresse, mobil, fax (bool).
 *     @type array        $colors     name, separator, adresse (hex or empty).
 *     @type string       $class      Extra CSS classes of the wrapper.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tapfolio_contact = $tapfolio['contact'];
$tapfolio_show    = $tapfolio['show'];
$tapfolio_colors  = $tapfolio['colors'];

$tapfolio_style = static function ( $property, $color ) {
	return '' === $color ? '' : ' style="' . esc_attr( $property . ': ' . $color ) . '"';
};

$tapfolio_image = static function () use ( $tapfolio_contact ) {
	if ( ! $tapfolio_contact['image_id'] ) {
		return;
	}
	?>
	<div class="wpb_single_image wpb_content_element vc_align_center">
		<div class="wpb_wrapper">
			<div class="vc_single_image-wrapper vc_box_border_grey">
				<?php
				echo wp_get_attachment_image(
					$tapfolio_contact['image_id'],
					'full',
					false,
					array(
						'class'   => 'vc_single_image-img attachment-full',
						'alt'     => $tapfolio_contact['full_name'],
						'title'   => $tapfolio_contact['full_name'],
						'loading' => 'lazy',
						'sizes'   => '(max-width: 400px) 100vw, 400px',
					)
				);
				?>
			</div>
		</div>
	</div>
	<?php
};

$tapfolio_icon_link = static function ( $icon, $label, $href, $download = false ) {
	?>
	<div class="q_icon_with_title tiny normal_icon left_from_title vc_hidden-xs">
		<div class="icon_text_holder">
			<div class="icon_text_inner">
				<div class="icon_title_holder">
					<div class="icon_holder">
						<span data-icon-type="normal" class="qode_iwt_icon_holder q_font_awsome_icon fa-lg">
							<i class="qode_icon_font_awesome fa <?php echo esc_attr( $icon ); ?> qode_iwt_icon_element" style="color: #ffffff;" aria-hidden="true"></i>
						</span>
					</div>
					<?php if ( '' !== $href ) : ?>
						<a itemprop="url" href="<?php echo esc_url( $href, array( 'mailto', 'tel', 'http', 'https' ) ); ?>" target="_self" class="icon_title" style="color: #ffffff; font-weight: 400;"<?php echo $download ? ' download rel="nofollow"' : ''; ?>><?php echo esc_html( $label ); ?></a>
					<?php else : ?>
						<span class="icon_title" style="color: #ffffff; font-weight: 400;"><?php echo esc_html( $label ); ?></span>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
	<?php
};

$tapfolio_square_link = static function ( $icon, $label, $href, $download = false ) {
	if ( '' === $href ) {
		return;
	}
	?>
	<span data-type="square" data-hover-bg-color="#ffffff" data-hover-icon-color="#000000" class="qode_icon_shortcode fa-stack q_font_awsome_icon_square fa-lg pull-left vc_hidden-lg vc_hidden-md vc_hidden-sm" style="border: 1px solid rgb(255, 255, 255); margin: 0 15px 0 0; border-radius: 0; background-color: rgb(37, 113, 184);">
		<a itemprop="url" href="<?php echo esc_url( $href, array( 'mailto', 'tel', 'http', 'https' ) ); ?>" target="_self" aria-label="<?php echo esc_attr( $label ); ?>"<?php echo $download ? ' download rel="nofollow"' : ''; ?>>
			<i class="qode_icon_font_awesome fa <?php echo esc_attr( $icon ); ?> qode_icon_element" style="color: rgb(255, 255, 255);" aria-hidden="true"></i>
		</a>
	</span>
	<?php
};

$tapfolio_city    = trim( $tapfolio_contact['plz'] . ' ' . $tapfolio_contact['ort'] );
$tapfolio_address = implode( ' – ', array_filter( array( $tapfolio_contact['strasse'], $tapfolio_city ) ) );
?>
<div class="<?php echo esc_attr( trim( 'tapfolio ansprechpartner wpb_column vc_column_container vc_col-sm-12 ' . $tapfolio['class'] ) ); ?>">
	<div class="vc_column-inner">
		<div class="wpb_wrapper">
			<div class="q_elements_holder two_columns eh_two_columns_66_33 responsive_mode_from_768">
				<div class="q_elements_item vc_hidden-sm vc_hidden-xs" data-animation="no" style="vertical-align: bottom;">
					<div class="q_elements_item_inner">
						<div class="q_elements_item_content" style="padding: 50px 0 0 0;">
							<?php $tapfolio_image(); ?>
						</div>
					</div>
				</div>
				<div class="q_elements_item" data-animation="no">
					<div class="q_elements_item_inner">
						<div class="q_elements_item_content" style="padding: 50px 0;">
							<?php if ( $tapfolio_show['name'] ) : ?>
								<div class="wpb_text_column wpb_content_element">
									<div class="wpb_wrapper">
										<h2 class="h1"<?php echo $tapfolio_style( 'color', $tapfolio_colors['name'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the closure. ?>><?php echo esc_html( $tapfolio_contact['full_name'] ); ?></h2>
									</div>
								</div>
							<?php endif; ?>

							<?php if ( ( $tapfolio_show['position'] && '' !== $tapfolio_contact['position'] ) || ( $tapfolio_show['firma'] && '' !== $tapfolio_contact['firma'] ) ) : ?>
								<p class="tapfolio__role"<?php echo $tapfolio_style( 'color', $tapfolio_colors['name'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the closure. ?>>
									<?php
									$tapfolio_role = array();
									if ( $tapfolio_show['position'] && '' !== $tapfolio_contact['position'] ) {
										$tapfolio_role[] = $tapfolio_contact['position'];
									}
									if ( $tapfolio_show['firma'] && '' !== $tapfolio_contact['firma'] ) {
										$tapfolio_role[] = $tapfolio_contact['firma'];
									}
									echo esc_html( implode( ' · ', $tapfolio_role ) );
									?>
								</p>
							<?php endif; ?>

							<?php if ( $tapfolio_show['separator'] ) : ?>
								<div class="separator small left"<?php echo $tapfolio_style( 'background-color', $tapfolio_colors['separator'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the closure. ?>></div>
							<?php endif; ?>

							<?php if ( $tapfolio_show['adresse'] && ( '' !== $tapfolio_address || '' !== $tapfolio_contact['bundesland'] ) ) : ?>
								<div class="wpb_text_column wpb_content_element">
									<div class="wpb_wrapper">
										<p<?php echo $tapfolio_style( 'color', $tapfolio_colors['adresse'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the closure. ?>>
											<?php echo esc_html( $tapfolio_address ); ?>
											<?php if ( '' !== $tapfolio_contact['bundesland'] ) : ?>
												<br><?php echo esc_html( $tapfolio_contact['bundesland'] ); ?>
											<?php endif; ?>
										</p>
									</div>
								</div>
							<?php endif; ?>

							<?php if ( Tapfolio_Departments::MODE_BUTTON === $tapfolio['action']['mode'] ) : ?>
								<a rel="nofollow" itemprop="url" class="<?php echo esc_attr( trim( 'qbutton white default ' . $tapfolio['action']['class'] ) ); ?>"<?php echo '' !== $tapfolio['action']['url'] ? ' href="' . esc_url( $tapfolio['action']['url'] ) . '"' : ' role="button" tabindex="0"'; ?>><?php echo esc_html( $tapfolio['action']['text'] ); ?></a>
								<?php
								if ( '' !== $tapfolio['vcard_url'] ) {
									$tapfolio_icon_link( 'fa-address-card', $tapfolio['vcard_text'], $tapfolio['vcard_url'], true );
								}
								?>
							<?php else : ?>
								<?php
								if ( '' !== $tapfolio_contact['email'] ) {
									$tapfolio_icon_link( 'fa-envelope', $tapfolio_contact['email'], $tapfolio['email_href'] );
								}
								if ( '' !== $tapfolio_contact['telefon'] ) {
									$tapfolio_icon_link( 'fa-phone', $tapfolio_contact['telefon'], $tapfolio['phone_href'] );
								}
								if ( $tapfolio_show['mobil'] && '' !== $tapfolio_contact['mobil'] ) {
									$tapfolio_icon_link( 'fa-mobile', $tapfolio_contact['mobil'], $tapfolio['mobil_href'] );
								}
								if ( $tapfolio_show['fax'] && '' !== $tapfolio_contact['fax'] ) {
									$tapfolio_icon_link( 'fa-fax', $tapfolio_contact['fax'], '' );
								}
								if ( '' !== $tapfolio['vcard_url'] ) {
									$tapfolio_icon_link( 'fa-address-card', $tapfolio['vcard_text'], $tapfolio['vcard_url'], true );
								}

								$tapfolio_square_link( 'fa-envelope', $tapfolio_contact['email'], $tapfolio['email_href'] );
								$tapfolio_square_link( 'fa-phone', $tapfolio_contact['telefon'], $tapfolio['phone_href'] );
								if ( $tapfolio_show['mobil'] ) {
									$tapfolio_square_link( 'fa-mobile', $tapfolio_contact['mobil'], $tapfolio['mobil_href'] );
								}
								$tapfolio_square_link( 'fa-address-card', $tapfolio['vcard_text'], $tapfolio['vcard_url'], true );
								?>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<div class="q_elements_item vc_hidden-lg vc_hidden-md" data-animation="no" style="vertical-align: bottom;">
					<div class="q_elements_item_inner">
						<div class="q_elements_item_content" style="padding: 50px 0 0 0;">
							<?php $tapfolio_image(); ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
