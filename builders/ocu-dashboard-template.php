<?php
/**
 * Override del dashboard de Mi cuenta - Ocumarket
 * Saludo de marca arriba + texto descriptivo bien distribuido.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$allowed_html = array( 'a' => array( 'href' => array() ) );
$u        = wp_get_current_user();
$name     = $u->first_name ? $u->first_name : $u->display_name;
$company  = get_user_meta( $u->ID, 'billing_company', true );
$logout   = esc_url( wc_logout_url() );
?>

<div class="ocu-account-hero">
	<div class="ocu-account-eyebrow">Acceso empresarial</div>
	<h2 class="ocu-account-hi">Hola, <?php echo esc_html( $name ); ?></h2>
	<?php if ( $company ) : ?>
		<div class="ocu-account-company"><?php echo esc_html( $company ); ?></div>
	<?php endif; ?>
	<div class="ocu-account-logout-note">
		<?php echo esc_html( '¿No eres ' . $name . '?' ); ?>
		<a href="<?php echo $logout; ?>">Cerrar sesión</a>
	</div>
</div>

<p class="ocu-account-intro">
	<?php
	$dashboard_desc = __( 'From your account dashboard you can view your <a href="%1$s">recent orders</a>, manage your <a href="%2$s">shipping and billing addresses</a>, and <a href="%3$s">edit your password and account details</a>.', 'woocommerce' );
	printf(
		wp_kses( $dashboard_desc, $allowed_html ),
		esc_url( wc_get_endpoint_url( 'orders' ) ),
		esc_url( wc_get_endpoint_url( 'edit-address' ) ),
		esc_url( wc_get_endpoint_url( 'edit-account' ) )
	);
	?>
</p>

<?php
	do_action( 'woocommerce_account_dashboard' );
