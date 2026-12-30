<?php
/**
 * Plugin Name:       DiscoSave Stacked Discount Calculator
 * Description:       A block that shows shoppers what they really pay when one discount comes off after another, such as 20% off a sale and then 10% off with a code.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            DiscoSave
 * Author URI:        https://discosave.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       discosave-stacked-discount-calculator
 *
 * @package DiscoSaveStackedDiscountCalculator
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the block and the shortcode, which show the same calculator.
 */
function discosave_sdc_init() {
	register_block_type( __DIR__ . '/block', array( 'render_callback' => 'discosave_sdc_render_block' ) );
	add_shortcode( 'discosave_discount_calculator', 'discosave_sdc_render_shortcode' );
}
add_action( 'init', 'discosave_sdc_init' );

/**
 * The currency sign to use when nobody has picked one: the shop's own with WooCommerce, or a guess from the site's language.
 *
 * @return string
 */
function discosave_sdc_default_currency() {
	if ( function_exists( 'get_woocommerce_currency_symbol' ) ) {
		return html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' );
	}
	$locale = get_locale();
	if ( 'en_GB' === $locale ) {
		return '£';
	}
	return preg_match( '/^(de|fr|es|it|nl|pt_PT|fi|el|ga|sk|sl|et|lv|lt)(_(DE|FR|ES|IT|NL|PT|AT|BE)|$)/', $locale ) ? '€' : '$';
}

/**
 * Works out what's left to pay. The second discount comes off the price that's left after the first.
 *
 * @param float $price    Full price.
 * @param float $first    First discount, as a percentage.
 * @param float $second   Second discount, as a percentage.
 * @param float $delivery Delivery cost.
 * @return array{pay: float, saved: float, real: float}
 */
function discosave_sdc_work_out( $price, $first, $second, $delivery ) {
	$left = round( $price * ( 1 - $first / 100 ) * ( 1 - $second / 100 ), 2 );
	return array(
		'pay'   => $left + $delivery,
		'saved' => $price - $left,
		'real'  => $price > 0 ? round( ( 1 - ( 1 - $first / 100 ) * ( 1 - $second / 100 ) ) * 100, 1 ) : 0,
	);
}

/**
 * Turns a setting into a number that makes sense.
 *
 * @param mixed $value Anything someone typed.
 * @param float $most  The highest it can be.
 * @return float
 */
function discosave_sdc_number( $value, $most ) {
	return is_numeric( $value ) ? min( $most, max( 0, (float) $value ) ) : 0.0;
}

/**
 * The calculator itself.
 *
 * @param array  $settings Settings from the block or the shortcode.
 * @param string $wrapper  Attributes for the outside element, already escaped.
 * @return string
 */
function discosave_sdc_calculator( $settings, $wrapper ) {
	$currency = '' === trim( (string) $settings['currency'] ) ? discosave_sdc_default_currency() : $settings['currency'];
	$values   = array(
		'price'  => discosave_sdc_number( $settings['price'], 9999999 ),
		'first'  => discosave_sdc_number( $settings['first'], 100 ),
		'second' => discosave_sdc_number( $settings['second'], 100 ),
	);
	$result   = discosave_sdc_work_out( $values['price'], $values['first'], $values['second'], 0 );
	$fields   = array(
		/* translators: %s: a currency sign, such as $. */
		'price'    => array( sprintf( __( 'Full price (%s)', 'discosave-stacked-discount-calculator' ), $currency ), $values['price'], '0.01', '9999999' ),
		'first'    => array( __( 'First discount (%)', 'discosave-stacked-discount-calculator' ), $values['first'], 'any', '100' ),
		'second'   => array( __( 'Extra discount (%)', 'discosave-stacked-discount-calculator' ), $values['second'], 'any', '100' ),
		/* translators: %s: a currency sign, such as $. */
		'delivery' => array( sprintf( __( 'Delivery (%s)', 'discosave-stacked-discount-calculator' ), $currency ), 0, '0.01', '9999999' ),
	);
	if ( ! $settings['showDelivery'] ) {
		unset( $fields['delivery'] );
	}
	/* translators: 1: a percentage, such as 28. 2: the two discounts added together, such as 30. */
	$real_words = __( 'That\'s %1$s%% off in all, not %2$s%%, because the second discount comes off the lower price.', 'discosave-stacked-discount-calculator' );
	/* translators: %s: a percentage, such as 20. */
	$one_words = __( 'That\'s %s%% off in all.', 'discosave-stacked-discount-calculator' );
	$both      = $values['first'] > 0 && $values['second'] > 0;
	$id        = wp_unique_id( 'discosave-sdc-' );
	ob_start();
	?>
	<div <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Comes from get_block_wrapper_attributes() or is a fixed string. ?> data-discosave-sdc data-currency="<?php echo esc_attr( $currency ); ?>" data-real="<?php echo esc_attr( $real_words ); ?>" data-one="<?php echo esc_attr( $one_words ); ?>">
		<?php if ( '' !== trim( (string) $settings['title'] ) ) : ?>
			<p class="discosave-sdc-title"><?php echo esc_html( $settings['title'] ); ?></p>
		<?php endif; ?>
		<div class="discosave-sdc-fields">
			<?php foreach ( $fields as $name => $field ) : ?>
				<div class="discosave-sdc-field">
					<label for="<?php echo esc_attr( $id . '-' . $name ); ?>"><?php echo esc_html( $field[0] ); ?></label>
					<input id="<?php echo esc_attr( $id . '-' . $name ); ?>" data-field="<?php echo esc_attr( $name ); ?>" type="number" inputmode="decimal" min="0" max="<?php echo esc_attr( $field[3] ); ?>" step="<?php echo esc_attr( $field[2] ); ?>" value="<?php echo esc_attr( $field[1] ); ?>" />
				</div>
			<?php endforeach; ?>
		</div>
		<div class="discosave-sdc-result" role="status">
			<p class="discosave-sdc-pay"><?php esc_html_e( 'You pay', 'discosave-stacked-discount-calculator' ); ?> <strong data-out="pay"><?php echo esc_html( $currency . number_format( $result['pay'], 2, '.', ',' ) ); ?></strong></p>
			<p><?php esc_html_e( 'You save', 'discosave-stacked-discount-calculator' ); ?> <span data-out="saved"><?php echo esc_html( $currency . number_format( $result['saved'], 2, '.', ',' ) ); ?></span>. <span data-out="real"><?php echo esc_html( $both ? sprintf( $real_words, $result['real'], $values['first'] + $values['second'] ) : sprintf( $one_words, $result['real'] ) ); ?></span></p>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Settings nobody has to touch.
 *
 * @return array
 */
function discosave_sdc_defaults() {
	return array(
		'title'        => __( 'What do two discounts really take off?', 'discosave-stacked-discount-calculator' ),
		'currency'     => '',
		'price'        => 100,
		'first'        => 20,
		'second'       => 10,
		'showDelivery' => false,
	);
}

/**
 * Shows the block.
 *
 * @param array $attributes Block settings.
 * @return string
 */
function discosave_sdc_render_block( $attributes ) {
	return discosave_sdc_calculator( array_merge( discosave_sdc_defaults(), $attributes ), get_block_wrapper_attributes( array( 'class' => 'discosave-sdc' ) ) );
}

/**
 * Shows the shortcode, for sites that don't use blocks.
 *
 * @param array|string $attributes Shortcode settings.
 * @return string
 */
function discosave_sdc_render_shortcode( $attributes ) {
	$defaults = discosave_sdc_defaults();
	$settings = shortcode_atts(
		array(
			'title'    => $defaults['title'],
			'currency' => '',
			'price'    => $defaults['price'],
			'first'    => $defaults['first'],
			'second'   => $defaults['second'],
			'delivery' => 'no',
		),
		$attributes,
		'discosave_discount_calculator'
	);

	$settings['showDelivery'] = 'yes' === strtolower( (string) $settings['delivery'] );

	wp_enqueue_style( 'discosave-stacked-discount-calculator-style' );
	wp_enqueue_script( 'discosave-stacked-discount-calculator-view-script' );
	return discosave_sdc_calculator( $settings, 'class="discosave-sdc"' );
}
