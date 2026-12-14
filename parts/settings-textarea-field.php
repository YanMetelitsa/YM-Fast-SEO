<?php
	// Exits if accessed directly.
	if ( ! defined( 'ABSPATH' ) ) exit;

	printf( '<textarea name="%1$s" id="%1$s" class="regular-text %2$s" rows="%3$s" cols="50" %4$s>%5$s</textarea>',
		esc_attr( $args[ 'label_for' ] ),
		esc_attr( $args[ 'input_class' ] ?? '' ),
		esc_attr( $args[ 'rows' ] ?? 4 ),
		isset( $args[ 'length_check' ] )
			? \sprintf( 'data-min="%s" data-rec="%s" data-max="%s"',
					esc_attr( $args[ 'length_check' ][ 'min' ] ),
					esc_attr( implode( '-', $args[ 'length_check' ][ 'rec' ] ) ),
					esc_attr( $args[ 'length_check' ][ 'max' ] ),
				)
			: '',
		esc_textarea( YMFSEO\Settings::get_option( $args[ 'label_for' ] ) ),
	);

	if ( isset( $args[ 'length_check' ] ) ) {
		printf( '<div class="ymfseo-length-indicator" data-for="' . esc_attr( $args[ 'label_for' ] ) . '"></div>' );
	}

	if ( isset( $args[ 'description' ] ) ) {
		printf( '<p class="description">%s</p>', wp_kses_post( $args[ 'description' ] ) );
	}
?>

<?php if ( $args[ 'codemirror' ] ?? false ) : ?>
	<script>
		jQuery( function ( $ ) {
			wp.codeEditor.initialize( '<?php echo esc_html( $args[ 'label_for' ] ); ?>', {} );
		});
	</script>
<?php endif; ?>