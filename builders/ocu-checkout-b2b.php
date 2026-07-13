<?php
/**
 * Plugin Name: Ocumarket - Checkout B2B
 * Description: Anade campos B2B al checkout (Razon social / Empresa y NIT), los muestra en el pedido, correos y facturas.
 * Author: Ocumarket
 * Version: 1.0
 */
if(!defined('ABSPATH')) exit;

/* 1) Anadir campos Empresa (razon social) y NIT al checkout de facturacion */
add_filter('woocommerce_billing_fields', function($fields){
  // Empresa / Razon social
  $fields['billing_company']['label'] = 'Razon social (empresa)';
  $fields['billing_company']['placeholder'] = 'Nombre de tu empresa';
  $fields['billing_company']['required'] = true;
  $fields['billing_company']['priority'] = 25;
  $fields['billing_company']['class'] = array('form-row-wide');

  // NIT (campo personalizado)
  $fields['billing_nit'] = array(
    'label'       => 'NIT',
    'placeholder' => 'NIT de la empresa (sin digito de verificacion)',
    'required'    => true,
    'class'       => array('form-row-wide'),
    'priority'    => 26,
    'clear'       => true,
  );
  return $fields;
});

/* 2) Validar el NIT en el checkout */
add_action('woocommerce_checkout_process', function(){
  if(empty($_POST['billing_nit'])){
    wc_add_notice('Por favor ingresa el <strong>NIT</strong> de tu empresa.', 'error');
  }
});

/* 3) Guardar el NIT en el pedido */
add_action('woocommerce_checkout_update_order_meta', function($order_id){
  if(!empty($_POST['billing_nit'])){
    update_post_meta($order_id, '_billing_nit', sanitize_text_field($_POST['billing_nit']));
  }
});

/* 4) Mostrar el NIT en el detalle del pedido (admin) */
add_action('woocommerce_admin_order_data_after_billing_address', function($order){
  $nit = get_post_meta($order->get_id(), '_billing_nit', true);
  if($nit){ echo '<p><strong>NIT:</strong> '.esc_html($nit).'</p>'; }
});

/* 5) Mostrar el NIT en emails y pagina de pedido del cliente */
add_filter('woocommerce_order_formatted_billing_address', function($address, $order){
  $nit = get_post_meta($order->get_id(), '_billing_nit', true);
  if($nit){ $address['nit'] = $nit; }
  return $address;
}, 10, 2);

add_filter('woocommerce_localisation_address_formats', function($formats){
  foreach($formats as $k=>$f){
    if(strpos($f, '{nit}')===false){
      $formats[$k] = $f . "\n{nit}";
    }
  }
  return $formats;
});

add_filter('woocommerce_formatted_address_replacements', function($replacements, $args){
  $replacements['{nit}'] = !empty($args['nit']) ? 'NIT: '.$args['nit'] : '';
  return $replacements;
}, 10, 2);

/* 6) Mostrar NIT en los detalles de pedido (order details table del cliente) */
add_action('woocommerce_order_details_after_order_table', function($order){
  $nit = get_post_meta($order->get_id(), '_billing_nit', true);
  if($nit){
    echo '<p class="ocu-order-nit"><strong>NIT de facturacion:</strong> '.esc_html($nit).'</p>';
  }
});
