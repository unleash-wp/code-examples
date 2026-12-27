<?php
defined( 'ABSPATH' ) || exit;

$mein_name = trim(
	(string) easy_fields_get( 'name', $block )
);
if ( '' === $mein_name ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes(); ?>>
	<?php echo easy_fields_get(
		'foto',
		$block,
		array( 'html' => true )
	); ?>
	<h3><?php echo esc_html( $mein_name ); ?></h3>
</div>
