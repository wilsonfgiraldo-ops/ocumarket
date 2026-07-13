<?php
/**
 * Plugin Name: Ocumarket - Mejoras de producto
 * Description: Estrellas de valoracion siempre visibles, tag de stock/inventario, y contador "X personas viendo" (parametrizable, realista B2B).
 * Author: Ocumarket
 * Version: 1.1
 */
if(!defined('ABSPATH')) exit;

/* 1) Estrellas de valoracion siempre visibles (loop) */
add_action('woocommerce_after_shop_loop_item_title', function(){
  global $product;
  if(!$product) return;
  $avg = (float) $product->get_average_rating();
  $count = (int) $product->get_review_count();
  echo '<div class="ocu-stars" aria-label="Valoracion">';
  echo wc_get_rating_html($avg ?: 0);
  echo $count > 0 ? '<span class="ocu-star-count">('.$count.')</span>' : '<span class="ocu-star-count">Nuevo</span>';
  echo '</div>';
}, 6);

/* 2) Tag de stock/inventario (loop) */
add_action('woocommerce_after_shop_loop_item_title', function(){
  global $product; if(!$product) return;
  $status = $product->get_stock_status();
  if($status === 'instock'){ $txt = 'Disponible'; $cls = 'in'; }
  elseif($status === 'onbackorder'){ $txt = 'Bajo pedido'; $cls = 'back'; }
  else { $txt = 'Agotado'; $cls = 'out'; }
  echo '<div class="ocu-stock ocu-stock--'.$cls.'">'.$txt.'</div>';
}, 7);

/* 3) Contador "X personas viendo" (parametrizable, realista B2B) */
function ocu_viewers_count($product_id){
  $min = (int) get_option('ocu_viewers_min', 1);
  $max = (int) get_option('ocu_viewers_max', 4);
  $chance = (int) get_option('ocu_viewers_chance', 55);
  if($max < $min){ $max = $min; }
  $seed = (int) $product_id + (int) date('YmdH');
  mt_srand($seed);
  $roll = mt_rand(1, 100);
  if($roll > $chance){ mt_srand(); return 0; }
  $n = mt_rand($min, $max);
  mt_srand();
  return $n;
}
function ocu_viewers_html($n, $inline = false){
  if($n <= 0) return '';
  $label = ($n == 1) ? ' persona viendo ahora' : ' personas viendo ahora';
  $tag = $inline ? 'span' : 'div';
  return '<'.$tag.' class="ocu-viewers"><span class="ocu-dot"></span>'.$n.$label.'</'.$tag.'>';
}
add_action('woocommerce_after_shop_loop_item_title', function(){
  global $product; if(!$product) return;
  echo ocu_viewers_html(ocu_viewers_count($product->get_id()), false);
}, 8);

/* Ficha de producto: estrellas + stock + viewers */
add_action('woocommerce_single_product_summary', function(){
  global $product; if(!$product) return;
  $avg = (float) $product->get_average_rating();
  $count = (int) $product->get_review_count();
  $status = $product->get_stock_status();
  if($status === 'instock'){ $txt = 'Disponible'; $cls = 'in'; }
  elseif($status === 'onbackorder'){ $txt = 'Bajo pedido'; $cls = 'back'; }
  else { $txt = 'Agotado'; $cls = 'out'; }
  $stars = '<span class="ocu-stars">'.wc_get_rating_html($avg ?: 0).($count > 0 ? '<span class="ocu-star-count">('.$count.')</span>' : '<span class="ocu-star-count">Nuevo</span>').'</span>';
  $stock = '<span class="ocu-stock ocu-stock--'.$cls.'">'.$txt.'</span>';
  $viewers = ocu_viewers_html(ocu_viewers_count($product->get_id()), true);
  echo '<div class="ocu-single-meta">'.$stars.$stock.$viewers.'</div>';
}, 6);

/* Estilos */
add_action('wp_head', function(){ ?>
<style id="ocu-product-enhance">
.ocu-stars{display:flex;align-items:center;gap:6px;margin:6px 0}
.ocu-stars .star-rating{font-size:14px;color:#FDB92E;margin:0}
.ocu-star-count{font-size:12px;color:#6B6C68;font-family:Poppins,sans-serif}
.ocu-stock{display:inline-block;font-family:Poppins,sans-serif;font-size:12px;font-weight:600;padding:3px 10px;border-radius:999px;margin:4px 0}
.ocu-stock--in{background:#EEF1DE;color:#5f7015}
.ocu-stock--back{background:#FDECC4;color:#BD8A13}
.ocu-stock--out{background:#f5dcdc;color:#b23b3b}
.ocu-viewers{display:flex;align-items:center;gap:6px;font-family:Poppins,sans-serif;font-size:12px;color:#6B6C68;margin:4px 0}
.ocu-viewers .ocu-dot{width:8px;height:8px;border-radius:50%;background:#EC4F61;display:inline-block;animation:ocu-pulse 1.6s infinite}
@keyframes ocu-pulse{0%{box-shadow:0 0 0 0 rgba(236,79,97,.5)}70%{box-shadow:0 0 0 6px rgba(236,79,97,0)}100%{box-shadow:0 0 0 0 rgba(236,79,97,0)}}
.ocu-single-meta{display:flex;flex-wrap:wrap;align-items:center;gap:16px;margin:10px 0 6px}
</style>
<?php });
