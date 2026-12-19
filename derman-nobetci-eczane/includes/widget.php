<?php
/**
 * Classic widget for themes without block widgets.
 *
 * @package DermanNobetciEczane
 */

defined( 'ABSPATH' ) || exit;

/**
 * Nöbetçi eczane kutusu widget.
 */
class Derman_NE_Widget extends WP_Widget {

	/**
	 * Constructor.
	 */
	public function __construct() {
		parent::__construct(
			'derman_ne_widget',
			__( 'Nöbetçi Eczane Kutusu', 'derman-nobetci-eczane' ),
			array( 'description' => __( "Today's on-duty pharmacies for one district, from derman.life.", 'derman-nobetci-eczane' ) )
		);
	}

	/**
	 * Front end.
	 *
	 * @param array $args     Sidebar args.
	 * @param array $instance Saved values.
	 */
	public function widget( $args, $instance ) {
		$parts = explode( '/', isset( $instance['yer'] ) ? (string) $instance['yer'] : '' );
		$html  = derman_ne_render_box( isset( $parts[0] ) ? $parts[0] : '', isset( $parts[1] ) ? $parts[1] : '' );
		if ( '' === $html ) {
			return;
		}
		echo wp_kses_post( $args['before_widget'] );
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts in derman_ne_render_box().
		echo wp_kses_post( $args['after_widget'] );
	}

	/**
	 * Admin form.
	 *
	 * @param array $instance Saved values.
	 * @return string
	 */
	public function form( $instance ) {
		$current = isset( $instance['yer'] ) ? (string) $instance['yer'] : '';
		$field   = $this->get_field_id( 'yer' );
		?>
		<p>
			<label for="<?php echo esc_attr( $field ); ?>"><?php esc_html_e( 'Province / district', 'derman-nobetci-eczane' ); ?></label>
			<select class="widefat" id="<?php echo esc_attr( $field ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'yer' ) ); ?>">
				<option value=""><?php esc_html_e( '— Select —', 'derman-nobetci-eczane' ); ?></option>
				<?php foreach ( derman_ne_districts_for_js() as $opt ) : ?>
					<option value="<?php echo esc_attr( $opt[0] ); ?>" <?php selected( $current, $opt[0] ); ?>><?php echo esc_html( $opt[1] ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<?php
		return '';
	}

	/**
	 * Save.
	 *
	 * @param array $new_instance New values.
	 * @param array $old_instance Old values.
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		$yer   = isset( $new_instance['yer'] ) ? (string) $new_instance['yer'] : '';
		$parts = explode( '/', $yer );
		$ok    = 2 === count( $parts ) && null !== derman_ne_find_district( $parts[0], $parts[1] );
		return array( 'yer' => $ok ? sanitize_key( $parts[0] ) . '/' . sanitize_key( $parts[1] ) : '' );
	}
}

/**
 * Register the widget.
 */
function derman_ne_register_widget() {
	register_widget( 'Derman_NE_Widget' );
}
add_action( 'widgets_init', 'derman_ne_register_widget' );
