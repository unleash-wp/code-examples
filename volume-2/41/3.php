<?php
defined( 'ABSPATH' ) || exit;

$contact_name = trim(
	(string) easy_fields_get( 'name', $block )
);
if ( '' === $contact_name ) {
	return;
}
$role  = (string) easy_fields_get( 'role', $block );
$phone = (string) easy_fields_get( 'phone', $block );
$tel   = preg_replace( '/(?<=\d) *\(0\)|[^0-9+]/', '', $phone );
?>
<div <?php echo get_block_wrapper_attributes(); ?>>
	<?php echo easy_fields_get(
		'photo',
		$block,
		array( 'html' => true )
	); ?>
	<p><strong><?php
		echo esc_html( $contact_name );
	?></strong></p>
	<?php if ( '' !== $role ) : ?>
		<p><?php echo esc_html( $role ); ?></p>
	<?php endif; ?>
	<?php if ( '' !== $phone && strlen( $tel ) < 5 ) : ?>
		<p><?php echo esc_html( $phone ); ?></p>
	<?php elseif ( '' !== $phone ) : ?>
		<p>
			<a href="<?php
				echo esc_url( 'tel:' . $tel );
			?>"><?php
				echo esc_html( $phone );
			?></a>
		</p>
	<?php endif; ?>
</div>
