<?php
/**
 * Plugin Name: Ocumarket - Tienda de marca
 * Description: Banner e intro de marca sobre la grilla nativa de WooCommerce + estilos de marca. La logica B2B (precios por rol, cotizaciones) la maneja B2BKing.
 * Author: Ocumarket
 * Version: 2.0
 */
if(!defined('ABSPATH')) exit;

/* ---- Banner e intro de marca sobre la Tienda ---- */
add_action('woocommerce_before_main_content', function(){
  if( function_exists('is_shop') && is_shop() ){
    $cats = get_terms(array('taxonomy'=>'product_cat','hide_empty'=>false));
    echo '<div class="ocu-shop-hero"><div class="ocu-shop-hero__inner">';
    echo '<span class="ocu-eyebrow">Catalogo B2B</span>';
    echo '<h1 class="ocu-shop-title">Insumos institucionales listos para cotizar</h1>';
    echo '<p class="ocu-shop-lead">Limpieza, higiene, bioseguridad, EPP, dotacion y seguridad industrial. Precios corporativos al iniciar sesion con tu cuenta empresarial.</p>';
    if(!empty($cats) && !is_wp_error($cats)){
      echo '<div class="ocu-cat-pills"><a class="ocu-cat-pill ocu-cat-pill--active" href="'.esc_url(get_permalink(wc_get_page_id('shop'))).'">Todas</a>';
      foreach($cats as $c){ if($c->slug==='uncategorized'||$c->slug==='sin-categoria')continue; echo '<a class="ocu-cat-pill" href="'.esc_url(get_term_link($c)).'">'.esc_html($c->name).'</a>'; }
      echo '</div>';
    }
    echo '</div></div>';
  }
},5);

/* ---- Estilos de marca para WooCommerce ---- */
add_action('wp_head', function(){ ?>
<style>
.ocu-shop-hero{background:#F4F5F0;border-bottom:1px solid #E3E5DA;margin-bottom:32px}
.ocu-shop-hero__inner{max-width:1200px;margin:0 auto;padding:48px 20px}
.ocu-eyebrow{display:inline-block;color:#90A427;font-family:Montserrat,sans-serif;font-weight:700;font-size:13px;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:8px}
.ocu-shop-title{font-family:Montserrat,sans-serif;font-weight:800;color:#3C3C3B;font-size:34px;margin:0 0 10px}
.ocu-shop-lead{font-family:Poppins,sans-serif;color:#6B6C68;font-size:17px;max-width:720px;line-height:1.6;margin:0 0 20px}
.ocu-cat-pills{display:flex;flex-wrap:wrap;gap:8px}
.ocu-cat-pill{display:inline-block;padding:8px 16px;border-radius:999px;background:#fff;border:1px solid #E3E5DA;color:#3C3C3B !important;font-family:Poppins,sans-serif;font-size:14px;text-decoration:none;transition:.15s}
.ocu-cat-pill:hover{background:#90A427 !important;border-color:#90A427 !important;color:#fff !important}
.ocu-cat-pill--active{background:#90A427 !important;border-color:#90A427;color:#fff !important}
.woocommerce ul.products li.product h2,.woocommerce ul.products li.product .woocommerce-loop-product__title{font-family:Montserrat,sans-serif;font-weight:700;color:#3C3C3B;font-size:16px}
.woocommerce ul.products li.product{border:1px solid #E3E5DA;border-radius:14px;padding:16px;background:#fff;text-align:left}
.woocommerce ul.products li.product img{border-radius:10px;margin-bottom:12px}
.woocommerce .button,.woocommerce a.button,.woocommerce button.button{background:#90A427;color:#fff;border-radius:999px;font-family:Poppins,sans-serif;font-weight:600}
.woocommerce .button:hover,.woocommerce a.button:hover{background:#74841E;color:#fff}
.woocommerce span.onsale{background:#FDB92E;color:#3C3C3B;border-radius:999px}
.woocommerce div.product .product_title{font-family:Montserrat,sans-serif;font-weight:800;color:#3C3C3B}
.woocommerce ul.products li.product .price{color:#3C3C3B;font-family:Poppins,sans-serif;font-weight:600}
.woocommerce nav.woocommerce-pagination ul li a,.woocommerce nav.woocommerce-pagination ul li span.current{background:#90A427;color:#fff;border-radius:8px}
</style>
<?php });


/* #7 Mostrar estado de login en el boton del header */
add_filter('elementor/widget/render_content', function($content, $widget){
  if($widget->get_name() !== 'button') return $content;
  if(strpos($content,'Ingresar') === false) return $content;
  if(is_user_logged_in()){
    $u = wp_get_current_user();
    $name = $u->first_name ? $u->first_name : $u->display_name;
    $name = esc_html($name);
    $content = str_replace('Ingresar', 'Hola, '.$name, $content);
  }
  return $content;
}, 10, 2);





/* Override del template dashboard de Mi cuenta (saludo arriba) */
add_filter('wc_get_template',function($located,$template_name,$args,$template_path,$default_path){
  if($template_name==='myaccount/dashboard.php'){
    $custom=WP_CONTENT_DIR.'/novamira-sandbox/ocu-dashboard-template.php';
    if(file_exists($custom)){ return $custom; }
  }
  return $located;
},10,5);
