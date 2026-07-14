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








/* Override del template dashboard de Mi cuenta (saludo arriba) */
add_filter('wc_get_template',function($located,$template_name,$args,$template_path,$default_path){
  if($template_name==='myaccount/dashboard.php'){
    $custom=WP_CONTENT_DIR.'/novamira-sandbox/ocu-dashboard-template.php';
    if(file_exists($custom)){ return $custom; }
  }
  return $located;
},10,5);


/* ============ Icono de carrito funcional para el header ============ */
add_shortcode('ocu_cart_icon', function(){
  if(!function_exists('WC')||!WC()->cart){ return ''; }
  $count = WC()->cart->get_cart_contents_count();
  $url = wc_get_cart_url();
  $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>';
  // El span .ocu-cart-count-frag se actualiza via fragmentos AJAX de WooCommerce
  $badge = '<span class="ocu-cart-badge ocu-cart-count-frag" style="'.($count>0?'':'display:none').'">'.$count.'</span>';
  return '<a href="'.esc_url($url).'" class="ocu-cart-link" aria-label="Ver carrito">'.$svg.$badge.'</a>';
});
/* Registrar el contador como fragmento AJAX de WooCommerce (auto-actualiza) */
add_filter('woocommerce_add_to_cart_fragments', function($fragments){
  $count = WC()->cart->get_cart_contents_count();
  $fragments['.ocu-cart-count-frag'] = '<span class="ocu-cart-badge ocu-cart-count-frag" style="'.($count>0?'':'display:none').'">'.$count.'</span>';
  return $fragments;
});

/* Estilos del icono de carrito */
add_action('wp_head', function(){ ?>
<style id="ocu-cart-icon-css">
.ocu-cart-link{position:relative;display:inline-flex;align-items:center;justify-content:center;color:#3C3C3B;width:42px;height:42px;border-radius:50%;transition:.15s;text-decoration:none}
.ocu-cart-link:hover{background:#EEF1DE;color:#74841E}
.ocu-cart-badge{position:absolute;top:2px;right:2px;background:#90A427;color:#fff;font-family:Poppins,sans-serif;font-weight:700;font-size:10px;min-width:17px;height:17px;line-height:17px;text-align:center;border-radius:50%;padding:0 4px;box-shadow:0 0 0 2px #fff}
</style>
<?php });


/* Traducir/ajustar textos de WooCommerce en carrito y checkout */
add_filter('gettext', function($translated, $text, $domain){
  if($domain === 'woocommerce'){
    $map = array(
      'Estimated total' => 'Total estimado',
      'Subtotal' => 'Subtotal',
      'Cart totals' => 'Resumen del pedido',
      'Proceed to checkout' => 'Continuar al pago',
      'Update cart' => 'Actualizar carrito',
      'Apply coupon' => 'Aplicar cupon',
    );
    if(isset($map[$text])) return $map[$text];
  }
  return $translated;
}, 20, 3);


/* Corregir 'Estimated total' en los bloques de carrito/checkout (render por JS) */
add_action('wp_footer', function(){
  if(!is_cart() && !is_checkout()) return;
  ?>
  <script id='ocu-fix-estimated'>
  (function(){
    function fixText(){
      var map = {'Estimated total':'Total estimado','Estimated Total':'Total estimado'};
      var walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null, false);
      var node;
      while(node = walker.nextNode()){
        var t = node.nodeValue;
        for(var k in map){ if(t.indexOf(k)!==-1){ node.nodeValue = t.split(k).join(map[k]); } }
      }
    }
    fixText();
    // Re-run when blocks update (cart changes)
    var obs = new MutationObserver(function(){ fixText(); });
    obs.observe(document.body, {childList:true, subtree:true, characterData:true});
  })();
  </script>
  <?php
}, 999);


/* Estado de login en el boton del header via JS (robusto, funciona en todas las paginas) */
add_action('wp_footer', function(){
  $logged = is_user_logged_in();
  $name = '';
  if($logged){
    $u = wp_get_current_user();
    if(!empty($u->first_name)){ $name = $u->first_name; }
    elseif(!empty($u->display_name) && strpos($u->display_name,'@')===false){ $name = $u->display_name; }
  }
  $account_url = esc_url(wc_get_account_endpoint_url('dashboard'));
  ?>
  <script id='ocu-login-state-js'>
  (function(){
    var isLogged = <?php echo $logged ? 'true' : 'false'; ?>;
    var userName = <?php echo json_encode($name); ?>;
    var accountUrl = <?php echo json_encode($account_url); ?>;
    function updateLoginButton(){
      // Buscar el boton que dice 'Ingresar' o que apunta a mi-cuenta
      var links = document.querySelectorAll('.xpro-theme-builder-header a.elementor-button, .xpro-theme-builder-header .elementor-button');
      links.forEach(function(btn){
        var txtEl = btn.querySelector('.elementor-button-text') || btn;
        var txt = (txtEl.textContent||'').trim();
        var href = btn.getAttribute('href')||'';
        var isLoginBtn = txt.indexOf('Ingresar')!==-1 || txt.indexOf('Mi cuenta')!==-1 || txt.indexOf('Hola,')!==-1 || (href.indexOf('mi-cuenta')!==-1 && txt.indexOf('Cotizar')===-1);
        if(isLoginBtn){
          if(isLogged){
            txtEl.textContent = userName ? ('Hola, '+userName) : 'Mi cuenta';
            if(btn.tagName==='A'){ btn.setAttribute('href', accountUrl); }
          } else {
            txtEl.textContent = 'Ingresar';
          }
        }
      });
    }
    if(document.readyState!=='loading'){ updateLoginButton(); }
    else { document.addEventListener('DOMContentLoaded', updateLoginButton); }
  })();
  </script>
  <?php
}, 998);
