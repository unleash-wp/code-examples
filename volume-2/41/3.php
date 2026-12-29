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
$tel   = preg_replace( '/[^0-9+]/', '', $phone );
?>
<div <?php echo get_block_wrapper_attributes(); ?>>
	<?php echo easy_fields_get(
		'photo',
		$block,
		array( 'html' => true )
	); ?>
	<h3><?php echo esc_html( $contact_name ); ?></h3>
	<?php if ( '' !== $role ) : ?>
		<p><?php echo esc_html( $role ); ?></p>
	<?php endif; ?>
	<?php if ( '' !== $phone ) : ?>
		<p>
			<a href="<?php echo esc_url( 'tel:' . $tel ); ?>"><?php
				echo esc_html( $phone );
			?></a>
		</p>
	<?php endif; ?>
</div>
