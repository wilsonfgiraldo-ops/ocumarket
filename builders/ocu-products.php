<?php
if(!defined('ABSPATH')) exit;
$catmap=get_option('ocu_cat_map');
$ph=get_option('ocu_ph_map'); // placeholder attachment for product image
$img_id = isset($ph['product']['id']) ? $ph['product']['id'] : 0;

// [name, sku, brand, cat-slug, availability-label, badge]
$products=array(
 array('Guante de nitrilo negro calibre 8','NIT-N8-100','SteelPro','epp','Entrega 24-48 h','Certificado'),
 array('Toalla de manos institucional Scott rollo','KC-TM-6R','Kimberly Clark','higiene-institucional','Entrega 24-48 h','Volumen'),
 array('Desinfectante de superficies x 3.8 L','JGB-DS-38','JGB','limpieza-institucional','Entrega 24-48 h','Grado hospitalario'),
 array('Casco de seguridad industrial ratchet','DP-CS-01','Delta Plus','seguridad-industrial','Entrega 48-72 h','Certificado'),
 array('Tapabocas tres capas x 50 und','3M-TB-50','3M','bioseguridad','Entrega 24-48 h','Certificado'),
 array('Bolsa de basura industrial 55x60 x 100 und','OM-BB-100','Ocumarket','implementos-de-aseo','Entrega 24-48 h','Volumen'),
 array('Gel antibacterial x 3.8 L','JGB-GA-38','JGB','bioseguridad','Entrega 24-48 h','Registro sanitario'),
 array('Bota de seguridad puntera de acero','SP-BS-42','SteelPro','seguridad-industrial','Entrega 48-72 h','Certificado'),
 array('Overol industrial dril antifluido','OM-OV-DR','Ocumarket','dotaciones-empresariales','Bajo pedido - 8-12 dias','Bajo pedido'),
 array('Trapeador de microfibra industrial','OM-TR-MF','Ocumarket','implementos-de-aseo','Entrega 24-48 h','Volumen'),
 array('Gafa de seguridad antiempanante','3M-GS-01','3M','epp','Entrega 24-48 h','Certificado'),
 array('Jabon liquido de manos x 1 L (cartucho)','KC-JL-1','Kimberly Clark','higiene-institucional','Entrega 24-48 h','Registro sanitario'),
);

$made=array();
foreach($products as $p){
  list($name,$sku,$brand,$catslug,$avail,$badge)=$p;
  // skip if SKU exists
  $existing=wc_get_product_id_by_sku($sku);
  if($existing){ $made[$sku]=$existing; continue; }
  $prod=new WC_Product_Simple();
  $prod->set_name($name);
  $prod->set_sku($sku);
  $prod->set_status('publish');
  $prod->set_catalog_visibility('visible');
  $prod->set_description('Producto institucional '.$brand.'. '.$badge.'. Disponibilidad: '.$avail.'. Precios corporativos disponibles al iniciar sesion con cuenta empresarial. Referencia '.$sku.'.');
  $prod->set_short_description($brand.' - '.$badge.' - '.$avail);
  // price hidden strategy: set 0 for now, mark as "quote" via meta
  $prod->set_regular_price('');
  $prod->set_manage_stock(false);
  if(isset($catmap[$catslug])) $prod->set_category_ids(array((int)$catmap[$catslug]));
  if($img_id) $prod->set_image_id($img_id);
  $id=$prod->save();
  update_post_meta($id,'_ocu_brand',$brand);
  update_post_meta($id,'_ocu_badge',$badge);
  update_post_meta($id,'_ocu_availability',$avail);
  update_post_meta($id,'_ocu_quote_only','yes');
  $made[$sku]=$id;
}
update_option('ocu_product_map',$made);
return array('created'=>count($made),'ids'=>$made);
