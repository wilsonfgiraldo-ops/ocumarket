<?php
/**
 * Plugin Name: Ocumarket - Pulido responsive y animaciones
 * Description: Proporciones fluidas + animaciones de entrada sutiles (fade + slide-up) con IntersectionObserver. Respeta prefers-reduced-motion. No modifica el contenido.
 * Author: Ocumarket
 * Version: 1.1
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

/* ---- Animaciones de entrada ---- */
@media (prefers-reduced-motion: no-preference){
  .ocu-anim{opacity:0;transform:translateY(24px);transition:opacity .7s ease,transform .7s cubic-bezier(.22,.61,.36,1);will-change:opacity,transform}
  .ocu-anim.ocu-in{opacity:1;transform:none}
  .ocu-d1{transition-delay:.08s}.ocu-d2{transition-delay:.16s}.ocu-d3{transition-delay:.24s}.ocu-d4{transition-delay:.32s}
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
