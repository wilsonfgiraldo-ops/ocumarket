<?php
/**
 * Plugin Name: Ocumarket - Pulido responsive y animaciones
 * Description: Proporciones fluidas + animaciones de entrada sutiles (fade + slide-up) con IntersectionObserver. Respeta prefers-reduced-motion. No modifica el contenido.
 * Author: Ocumarket
 * Version: 1.5
 */
if(!defined('ABSPATH')) exit;

add_action('wp_head', function(){ ?>
<style id="ocu-polish">
/* ---- Proporciones fluidas ---- */
.elementor img{max-width:100%;height:auto}
.elementor .elementor-widget-image img{width:100%;height:auto;display:block}
.elementor .elementor-widget-icon svg,
.elementor .elementor-widget-icon-box .elementor-icon svg{max-width:100%;height:auto}
html,body{overflow-x:hidden}
.elementor-widget-text-editor,.elementor-widget-heading{overflow-wrap:break-word}
.woocommerce ul.products li.product img{aspect-ratio:4/3;object-fit:cover;width:100%}
/* #1 Tabla de pedidos responsive dentro de la tarjeta */
.woocommerce-account .woocommerce{max-width:100%;overflow-x:auto}
.woocommerce-account table.woocommerce-orders-table,.woocommerce table.shop_table{width:100%;border-collapse:collapse}
.woocommerce-account table.woocommerce-orders-table thead{display:table-header-group}
.woocommerce-account table.woocommerce-orders-table thead th{font-family:Poppins,sans-serif;font-size:12.5px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;color:#74841E;text-align:left;padding:12px 14px;border-bottom:2px solid #90A427;background:#F4F5F0}
.woocommerce-account table.woocommerce-orders-table tbody td{padding:14px;border-bottom:1px solid #E3E5DA;font-family:Poppins,sans-serif;font-size:14px;color:#3C3C3B;vertical-align:middle}
.woocommerce-account table.woocommerce-orders-table{border:1px solid #E3E5DA;border-radius:12px;overflow:hidden}
@media(max-width:600px){.woocommerce-account table.woocommerce-orders-table thead{display:none}.woocommerce-account table.woocommerce-orders-table tr{display:block;margin-bottom:14px;border:1px solid #E3E5DA;border-radius:10px;padding:8px}.woocommerce-account table.woocommerce-orders-table td{display:flex;justify-content:space-between;gap:12px;border:0;padding:6px 8px;text-align:right}.woocommerce-account table.woocommerce-orders-table td::before{content:attr(data-title);font-weight:600;color:#3C3C3B;text-align:left}}
/* #7 Ocultar textos de registro cuando el usuario esta logueado */
body.logged-in .ocu-guest-only{display:none !important}
/* ===== Mi cuenta: layout UX limpio ===== */
.woocommerce-account .woocommerce{display:flex;flex-wrap:wrap;gap:30px;align-items:flex-start}
.woocommerce-account .woocommerce-MyAccount-navigation{flex:0 0 240px;max-width:240px;width:240px}
.woocommerce-MyAccount-navigation ul{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:4px}
.woocommerce-MyAccount-navigation ul li{margin:0}
.woocommerce-MyAccount-navigation ul li a{display:flex;align-items:center;gap:11px;padding:12px 16px;border-radius:10px;font-family:Poppins,sans-serif;font-size:14.5px;font-weight:500;color:#3C3C3B;text-decoration:none;transition:.15s;border:1px solid transparent}
.woocommerce-MyAccount-navigation ul li a:hover{background:#EEF1DE;color:#5f7015}
.woocommerce-MyAccount-navigation ul li.is-active a{background:#90A427;color:#fff;font-weight:600}
.woocommerce-MyAccount-navigation-link--dashboard a::before{content:"\25A9";font-size:15px}
.woocommerce-MyAccount-navigation-link--orders a::before{content:"\1F4E6"}
.woocommerce-MyAccount-navigation-link--downloads a::before{content:"\2B07"}
.woocommerce-MyAccount-navigation-link--edit-address a::before{content:"\1F4CD"}
.woocommerce-MyAccount-navigation-link--edit-account a::before{content:"\2699"}
.woocommerce-MyAccount-navigation-link--customer-logout a::before{content:"\21AA"}
.woocommerce-account .woocommerce-MyAccount-content{flex:1 1 0;min-width:0;background:#fff;border:1px solid #E3E5DA;border-radius:16px;padding:30px 34px}
.woocommerce-MyAccount-content p{font-family:Poppins,sans-serif;color:#4a4b45;line-height:1.7;margin:0 0 16px}
.woocommerce-MyAccount-content a{color:#5f7015;font-weight:600}
.ocu-account-hero{margin:0 0 22px;padding:0 0 18px;border-bottom:1px solid #E3E5DA}
.ocu-account-eyebrow{font-family:Poppins,sans-serif;font-size:12px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:#90A427;margin-bottom:6px}
.ocu-account-hi{font-family:Montserrat,sans-serif;font-weight:800;font-size:26px;color:#3C3C3B;margin:0 0 4px;line-height:1.15}
.ocu-account-company{font-family:Poppins,sans-serif;font-size:14px;color:#6B6C68}
.ocu-account-logout-note{margin-top:10px;font-family:Poppins,sans-serif;font-size:13px;color:#9a9b94}
.ocu-account-logout-note a{color:#90A427;font-weight:600;text-decoration:none}
.ocu-account-intro{font-family:Poppins,sans-serif;font-size:15px;line-height:1.7;color:#4a4b45;margin:0 0 8px}
body.logged-in .ocu-account-col{width:100% !important;flex:1 1 100% !important;max-width:100% !important}
.elementor-widget-icon-box .elementor-icon{color:#90A427;font-size:34px}
.elementor-widget-icon-box .elementor-icon-box-title{font-family:Montserrat,sans-serif;font-weight:700;font-size:16px;color:#3C3C3B}
.elementor-widget-icon-box .elementor-icon-box-description{font-family:Poppins,sans-serif;font-size:13.5px;line-height:1.55;color:#6B6C68}
@media(max-width:782px){.woocommerce-account .woocommerce-MyAccount-navigation{flex:1 1 100%;max-width:100%;width:100%}.woocommerce-MyAccount-navigation ul{flex-direction:row;flex-wrap:wrap}.woocommerce-account .woocommerce-MyAccount-content{padding:22px 20px}}
/* #2 Dashboard: aprovechar todo el ancho cuando el usuario esta logueado */
body.logged-in .ocu-account-col{width:100% !important;flex:1 1 100% !important;max-width:100% !important}
body.logged-in .ocu-account-col{margin:0 !important}
body.logged-in .ocu-account-col > .e-con,body.logged-in .ocu-account-col > div{width:100%}
body.logged-in .ocu-account-col .elementor-widget-shortcode,body.logged-in .ocu-account-col .elementor-widget-container{width:100%}
.woocommerce-account .woocommerce{gap:32px}
.woocommerce-account .woocommerce-MyAccount-navigation{flex:0 0 250px;max-width:250px}
.woocommerce-account .woocommerce-MyAccount-content{flex:1 1 auto;min-width:0;padding:30px 34px;word-break:normal;overflow-wrap:break-word;line-height:1.7}
.woocommerce-MyAccount-content p{margin:0 0 16px;max-width:640px}
.ocu-account-hero{margin-bottom:24px;padding-bottom:20px}
/* Cotizar-fix: quitar reborde/outline externo de los botones del header */
.xpro-theme-builder-header .elementor-button,.xpro-theme-builder-header .elementor-button:focus,.xpro-theme-builder-header .elementor-button:active{outline:none !important;box-shadow:none !important}
.xpro-theme-builder-header .elementor-button::before,.xpro-theme-builder-header .elementor-button::after{display:none !important}
@media(max-width:782px){.woocommerce-account .woocommerce-MyAccount-navigation{flex:1 1 100%;max-width:100%}.woocommerce-MyAccount-navigation ul{flex-direction:row;flex-wrap:wrap}.woocommerce-MyAccount-navigation ul li a{padding:9px 13px;font-size:13.5px}}
/* Saludo de usuario logueado */
.ocu-user-greeting{display:none}
body.logged-in .ocu-user-greeting{display:inline-flex;align-items:center;gap:8px;background:#EEF1DE;color:#3C3C3B;padding:8px 16px;border-radius:999px;font-family:Poppins,sans-serif;font-weight:600;font-size:14px}

/* ---- Animaciones de entrada ---- */
@media (prefers-reduced-motion: no-preference){
  .ocu-anim{opacity:0;transform:translateY(40px) scale(.985);transition:opacity .8s ease,transform .8s cubic-bezier(.22,.61,.36,1);will-change:opacity,transform}
  .ocu-anim.ocu-in{opacity:1;transform:none}
  .ocu-d1{transition-delay:.1s}.ocu-d2{transition-delay:.2s}.ocu-d3{transition-delay:.3s}.ocu-d4{transition-delay:.4s}
}
</style>
<?php });

add_action('wp_footer', function(){ ?>
<script id="ocu-anim-js">
(function(){
  if(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  function ready(fn){ if(document.readyState!=='loading'){fn();} else {document.addEventListener('DOMContentLoaded',fn);} }
  ready(function(){
    try{
      var sel = '.e-con.e-parent, .e-con-inner > .e-con, .elementor-widget-icon-box, .elementor-widget-image, .elementor-section';
      var nodes = Array.prototype.slice.call(document.querySelectorAll(sel));
      nodes = nodes.filter(function(n){ return !n.closest('.xpro-theme-builder-header') && !n.closest('.xpro-theme-builder-footer'); });
      if(!nodes.length) return;
      var vh = window.innerHeight || 800;
      nodes.forEach(function(n){
        n.classList.add('ocu-anim');
        // stagger siblings in same row
        var p=n.parentElement;
        if(p){ var sibs=Array.prototype.filter.call(p.children,function(c){return c.classList&&c.classList.contains('ocu-anim');}); if(sibs.length>1){ var i=sibs.indexOf(n); if(i>=0&&i<4) n.classList.add('ocu-d'+(i+1)); } }
      });
      if(!('IntersectionObserver' in window)){ nodes.forEach(function(n){n.classList.add('ocu-in');}); return; }
      var io=new IntersectionObserver(function(entries){
        entries.forEach(function(en){ if(en.isIntersecting){ en.target.classList.add('ocu-in'); io.unobserve(en.target); } });
      },{threshold:0.12, rootMargin:'0px 0px -10% 0px'});
      nodes.forEach(function(n){
        var r=n.getBoundingClientRect();
        // Reveal immediately only what's clearly in the first viewport (above ~85% of fold)
        if(r.top < vh*0.85 && r.bottom > 0){ n.classList.add('ocu-in'); }
        else { io.observe(n); }
      });
    }catch(e){ document.querySelectorAll('.ocu-anim').forEach(function(n){n.classList.add('ocu-in');}); }
  });
})();
</script>
<?php });






/* Refuerzo de autoplay para el carrusel nativo de Elementor */
add_action('wp_footer', function(){ ?>
<script id="ocu-carousel-autoplay">
(function(){
  function startAutoplay(){
    var wrappers = document.querySelectorAll('.elementor-widget-image-carousel .elementor-image-carousel-wrapper.swiper');
    wrappers.forEach(function(w){
      var sw = w.swiper;
      if(!sw){ return; }
      if(sw.autoplay){
        try{
          // ensure params, then start
          if(sw.params && sw.params.autoplay){
            sw.params.autoplay.delay = 3000;
            sw.params.autoplay.disableOnInteraction = false;
          }
          sw.autoplay.start();
          w.__ocuAuto = true;
        }catch(e){}
      }
    });
  }
  function tryStart(tries){
    startAutoplay();
    var pending = document.querySelectorAll('.elementor-image-carousel-wrapper.swiper');
    var anyMissing = false;
    pending.forEach(function(w){ if(!w.__ocuAuto) anyMissing = true; });
    if(anyMissing && tries < 12){ setTimeout(function(){ tryStart(tries+1); }, 400); }
  }
  window.addEventListener('load', function(){ setTimeout(function(){ tryStart(0); }, 500); });
})();
</script>
<?php }, 999);


/* Estilos elegantes para paginas legales */
add_action('wp_head', function(){
  if(!is_page(array('tratamiento-datos-personales','politica-de-compras','terminos-y-condiciones','politica-de-privacidad'))) return;
  ?>
<style id="ocu-legal-styles">
/* Contenedor centrado con margenes responsive */
.ocu-legal{
  max-width:820px;
  margin:0 auto;
  padding:64px 24px 80px;
  font-family:Poppins,-apple-system,sans-serif;
  color:#3C3C3B;
  line-height:1.75;
}
/* Titulo principal de la pagina (viene del <h1> del tema, si aplica) */
.ocu-legal h1{
  font-family:Montserrat,sans-serif;
  font-weight:800;
  font-size:clamp(28px,4vw,40px);
  color:#3C3C3B;
  margin:0 0 8px;
  line-height:1.15;
}
.ocu-legal-header{margin:0 0 32px;padding:0 0 24px;border-bottom:2px solid #90A427}
.ocu-legal-eyebrow{font-family:Poppins,sans-serif;font-size:12px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:#90A427;margin-bottom:8px}
.ocu-legal .ocu-legal-intro{
  font-size:clamp(16px,2vw,18px);
  color:#4a4b45;
  background:#F4F5F0;
  border-left:4px solid #90A427;
  padding:20px 24px;
  border-radius:0 12px 12px 0;
  margin:0 0 28px;
}
.ocu-legal h2{
  font-family:Montserrat,sans-serif;
  font-weight:700;
  font-size:clamp(19px,2.5vw,23px);
  color:#74841E;
  margin:38px 0 12px;
  padding-bottom:8px;
  border-bottom:1px solid #E3E5DA;
}
.ocu-legal p{
  margin:0 0 16px;
  font-size:15.5px;
  color:#4a4b45;
}
.ocu-legal ul{
  margin:0 0 20px;
  padding-left:4px;
  list-style:none;
}
.ocu-legal ul li{
  position:relative;
  padding-left:28px;
  margin-bottom:10px;
  font-size:15.5px;
  color:#4a4b45;
}
.ocu-legal ul li::before{
  content:"";
  position:absolute;
  left:4px;
  top:10px;
  width:8px;
  height:8px;
  border-radius:50%;
  background:#90A427;
}
.ocu-legal strong{color:#3C3C3B;font-weight:600}
.ocu-legal em{color:#6B6C68;font-style:italic;font-size:14px}
.ocu-legal .ocu-legal-note{
  margin-top:36px;
  padding:18px 22px;
  background:#FDF6E3;
  border:1px solid #F0E0B0;
  border-radius:12px;
  font-size:14px;
  color:#7a6a2f;
}
.ocu-legal .ocu-legal-note strong{color:#5f5320}
/* Responsive: margenes mas ajustados en movil */
@media(max-width:600px){
  .ocu-legal{padding:40px 18px 56px}
  .ocu-legal .ocu-legal-intro{padding:16px 18px}
}
</style>
<?php });








/* Forzar menu horizontal en escritorio (>=768px) */
add_action('wp_head', function(){ ?>
<style id="ocu-menu-horizontal-fix">
@media (min-width:768px){
  /* La barra de navegacion se muestra horizontal */
  .xpro-theme-builder-header .xpro-elementor-horizontal-navbar-wrapper{
    display:flex !important;
    position:static !important;
    transform:none !important;
    width:auto !important;
    height:auto !important;
    background:transparent !important;
    box-shadow:none !important;
  }
  .xpro-theme-builder-header .xpro-elementor-horizontal-navbar{
    display:flex !important;
    position:static !important;
  }
  /* La lista de items en fila horizontal */
  .xpro-theme-builder-header ul.xpro-elementor-horizontal-navbar-nav{
    display:flex !important;
    flex-direction:row !important;
    align-items:center !important;
    gap:6px;
    flex-wrap:nowrap;
  }
  .xpro-theme-builder-header ul.xpro-elementor-horizontal-navbar-nav > li{
    display:inline-flex !important;
    width:auto !important;
    border:0 !important;
  }
  /* Ocultar el boton hamburguesa y el boton cerrar en escritorio */
  .xpro-theme-builder-header .xpro-elementor-horizontal-menu-toggle,
  .xpro-theme-builder-header .xpro-elementor-horizontal-menu-close{
    display:none !important;
  }
}
</style>
<?php }, 102);
