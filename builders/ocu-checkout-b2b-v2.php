<?php
/**
 * Plugin Name: Ocumarket - Checkout B2B
 * Description: Anade los datos fiscales obligatorios para facturacion electronica DIAN (Colombia) al checkout: tipo de persona, tipo de documento, numero, digito de verificacion, razon social, responsabilidad fiscal. Los guarda en el pedido para facturacion.
 * Author: Ocumarket
 * Version: 2.0
 */
if(!defined('ABSPATH')) exit;

/* ============================================================
   1) CAMPOS FISCALES EN EL CHECKOUT (facturacion DIAN)
   ============================================================ */
add_filter('woocommerce_billing_fields', function($fields){

  // --- Tipo de persona ---
  $fields['billing_tipo_persona'] = array(
    'type'     => 'select',
    'label'    => 'Tipo de persona',
    'required' => true,
    'class'    => array('form-row-first'),
    'priority' => 21,
    'options'  => array(
      ''         => 'Selecciona...',
      'juridica' => 'Persona juridica (empresa)',
      'natural'  => 'Persona natural',
    ),
  );

  // --- Tipo de documento ---
  $fields['billing_tipo_documento'] = array(
    'type'     => 'select',
    'label'    => 'Tipo de documento',
    'required' => true,
    'class'    => array('form-row-last'),
    'priority' => 22,
    'options'  => array(
      ''     => 'Selecciona...',
      'NIT'  => 'NIT',
      'CC'   => 'Cedula de ciudadania',
      'CE'   => 'Cedula de extranjeria',
      'PAS'  => 'Pasaporte',
    ),
  );

  // --- Numero de documento (NIT / Cedula) ---
  $fields['billing_nit'] = array(
    'label'       => 'Numero de documento (NIT / Cedula)',
    'placeholder' => 'Sin puntos ni digito de verificacion',
    'required'    => true,
    'class'       => array('form-row-first'),
    'priority'    => 23,
  );

  // --- Digito de verificacion (solo NIT) ---
  $fields['billing_dv'] = array(
    'label'       => 'DV',
    'placeholder' => 'Digito',
    'required'    => false,
    'class'       => array('form-row-last'),
    'priority'    => 24,
  );

  // --- Razon social / Empresa ---
  $fields['billing_company']['label'] = 'Razon social (empresa)';
  $fields['billing_company']['placeholder'] = 'Nombre o razon social';
  $fields['billing_company']['required'] = true;
  $fields['billing_company']['priority'] = 25;
  $fields['billing_company']['class'] = array('form-row-wide');

  // --- Responsabilidad fiscal ---
  $fields['billing_resp_fiscal'] = array(
    'type'     => 'select',
    'label'    => 'Responsabilidad fiscal',
    'required' => true,
    'class'    => array('form-row-wide'),
    'priority' => 27,
    'options'  => array(
      ''            => 'Selecciona...',
      'responsable' => 'Responsable de IVA',
      'no_resp'     => 'No responsable de IVA',
      'gran_cont'   => 'Gran contribuyente',
      'autorretenedor' => 'Autorretenedor',
      'regimen_simple' => 'Regimen simple de tributacion',
    ),
  );

  return $fields;
});

/* ============================================================
   2) VALIDACION EN EL CHECKOUT
   ============================================================ */
add_action('woocommerce_checkout_process', function(){
  if(empty($_POST['billing_tipo_persona'])) wc_add_notice('Selecciona el <strong>tipo de persona</strong>.', 'error');
  if(empty($_POST['billing_tipo_documento'])) wc_add_notice('Selecciona el <strong>tipo de documento</strong>.', 'error');
  if(empty($_POST['billing_nit'])) wc_add_notice('Ingresa el <strong>numero de documento (NIT / Cedula)</strong>.', 'error');
  if(empty($_POST['billing_resp_fiscal'])) wc_add_notice('Selecciona la <strong>responsabilidad fiscal</strong>.', 'error');
  // If NIT, DV recommended
  if(($_POST['billing_tipo_documento'] ?? '')==='NIT' && empty($_POST['billing_dv'])){
    wc_add_notice('Para NIT, ingresa el <strong>digito de verificacion (DV)</strong>.', 'error');
  }
});

/* ============================================================
   3) GUARDAR LOS DATOS FISCALES EN EL PEDIDO
   ============================================================ */
add_action('woocommerce_checkout_update_order_meta', function($order_id){
  $map = array('billing_tipo_persona','billing_tipo_documento','billing_nit','billing_dv','billing_resp_fiscal');
  foreach($map as $k){
    if(!empty($_POST[$k])){ update_post_meta($order_id, '_'.$k, sanitize_text_field($_POST[$k])); }
  }
});

/* ============================================================
   4) MOSTRAR DATOS FISCALES EN EL DETALLE DEL PEDIDO (ADMIN)
   ============================================================ */
add_action('woocommerce_admin_order_data_after_billing_address', function($order){
  $id = $order->get_id();
  $tp = get_post_meta($id,'_billing_tipo_persona',true);
  $td = get_post_meta($id,'_billing_tipo_documento',true);
  $nit= get_post_meta($id,'_billing_nit',true);
  $dv = get_post_meta($id,'_billing_dv',true);
  $rf = get_post_meta($id,'_billing_resp_fiscal',true);
  if($tp||$td||$nit||$rf){
    echo '<div style="margin-top:10px;padding:10px;background:#f6f7f1;border-radius:6px">';
    echo '<p style="margin:0 0 6px;font-weight:600;color:#74841E">Datos de facturacion (DIAN)</p>';
    if($tp) echo '<p style="margin:2px 0"><strong>Tipo de persona:</strong> '.esc_html($tp).'</p>';
    if($td) echo '<p style="margin:2px 0"><strong>Documento:</strong> '.esc_html($td).' '.esc_html($nit).($dv?'-'.esc_html($dv):'').'</p>';
    if($rf) echo '<p style="margin:2px 0"><strong>Responsabilidad fiscal:</strong> '.esc_html($rf).'</p>';
    echo '</div>';
  }
});

/* ============================================================
   5) MOSTRAR EN LA PAGINA DE PEDIDO DEL CLIENTE Y CORREOS
   ============================================================ */
add_action('woocommerce_order_details_after_order_table', function($order){
  $id = $order->get_id();
  $td = get_post_meta($id,'_billing_tipo_documento',true);
  $nit= get_post_meta($id,'_billing_nit',true);
  $dv = get_post_meta($id,'_billing_dv',true);
  if($nit){
    echo '<p class="ocu-order-nit" style="margin-top:14px"><strong>Documento de facturacion:</strong> '.esc_html($td).' '.esc_html($nit).($dv?'-'.esc_html($dv):'').'</p>';
  }
});

/* ============================================================
   6) DATOS FISCALES DEL EMISOR (Ocuservis) - para pie de factura/pedido
   ============================================================ */
add_action('woocommerce_email_after_order_table', function($order, $sent_to_admin, $plain_text, $email){
  if($plain_text) return;
  echo '<div style="margin-top:16px;padding:12px;background:#f6f7f1;border-radius:6px;font-size:12px;color:#555">';
  echo '<strong>OCUSERVIS S.A.S.</strong> &middot; NIT 805.017.950-7<br>';
  echo 'Responsable de IVA &middot; Cali, Valle del Cauca, Colombia<br>';
  echo 'Este documento es un comprobante de pedido. La factura electronica sera emitida conforme a la normatividad DIAN.';
  echo '</div>';
}, 20, 4);
