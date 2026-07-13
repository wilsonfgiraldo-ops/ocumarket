# Arquitectura técnica — Ocumarket

Documentación de referencia del proyecto. IDs, decisiones y configuración.

## IDs de páginas Elementor (opción `ocu_page_map`)

| Página | ID |
|--------|----|
| Inicio | 52 |
| Catálogo (borrador, reemplazado por Tienda WC) | 53 |
| Producto | 54 |
| Compras corporativas | 55 |
| Nosotros | 56 |
| Contacto | 57 |
| Mi cuenta | 58 |
| En construcción | 97 |

## Componentes Xpro

| Componente | ID / opción |
|-----------|-------------|
| Header | 64 (`ocu_header_id`) |
| Footer | 65 (`ocu_footer_id`) |
| Menú WP | 3 (`ocu_menu_id`) |

## WooCommerce

- Categorías: IDs 18-24 (`ocu_cat_map`)
- Productos: IDs 78-89, 12 productos (`ocu_product_map`)
- Formulario WPForms: 70 (`ocu_form_id`)
- Páginas: tienda `/tienda/` (73), carrito `/carrito/` (74), checkout `/finalizar-compra/` (75), mi-cuenta `/mi-cuenta/` (58)
- Usuario de prueba: `cliente_prueba` (ID 4, rol customer)

## Páginas legales (opción `ocu_legal_pages`)

| Documento | Slug | ID |
|-----------|------|----|
| Tratamiento de Datos Personales | tratamiento-datos-personales | 121 |
| Política de Compras | politica-de-compras | 122 |
| Términos y Condiciones | terminos-y-condiciones | 123 |
| Política de Privacidad | politica-de-privacidad | 124 |

## Carrusel de campañas

- Widget: **`image-carousel` NATIVO de Elementor** (NO el hero-slider de Xpro, que tenía bugs de init JS)
- Ubicación: home, posición 0 (arriba del hero)
- Config: autoplay 3s, loop infinito, flechas + puntos, sin pausa en interacción
- 4 banners SVG (IDs 116-119, opción `ocu_carousel_banners`) con texto+botón dibujados dentro
- Autoplay reforzado vía script en `ocu-polish` (accede a `.swiper.autoplay.start()`)

## Decisiones técnicas clave

### Renderizado Xpro
Para que header/footer rendericen: (1) plugin Xpro Addons activo; (2) meta `xpro_theme_builder_template_type` = `type_header`/`type_footer`; (3) páginas en plantilla `elementor_header_footer`.

### CSS print method
`internal` (inline) — inmune a borrado de archivos de caché, más resiliente.

### Modelo B2B
Precios visibles solo con sesión iniciada (B2BKing). El login activa la experiencia de compra corporativa.

### Dashboard Mi cuenta
Layout UX: navegación como barra lateral izquierda (240px) + contenido a la derecha. Saludo de marca arriba (override de template `myaccount/dashboard.php`). Beneficios en franja inferior de ancho completo. Elementos guest-only se ocultan al loguear vía `body.logged-in .ocu-guest-only{display:none}`.

## Notas de mantenimiento

- **Guardar `_elementor_data`:** usar `wp_slash(wp_json_encode($data))`.
- **Regenerar CSS tras cambios:** `\Elementor\Plugin::$instance->files_manager->clear_cache()` + `\Elementor\Core\Files\CSS\Post::create($id)->update()` para cada ID.
- **Widget menu header:** `xpro-horizontal-menu` (los nativos de Elementor son stubs Pro).
- **exec/shell_exec deshabilitados** en el servidor (Hostinger). Sin git directo; se usa la API de GitHub vía HTTPS.
- **hCDN de Hostinger** cachea agresivamente; hay regla anti-caché de desarrollo en `.htaccess` (revertir al lanzar).

## Advertencias de estado (al momento de este commit)

- Sitio visible al público (modo "En construcción" apagado).
- Regla anti-caché de desarrollo activa en `.htaccess` (revertir al lanzar para recuperar CDN).
- Productos con imágenes placeholder y precios de prueba (pendiente cargar reales).


## Actualizaciones recientes (pagos y facturacion)

### Pasarela de pago Wompi
- Plugin oficial 'Wompi Portal de Pagos' v3.2.0 instalado.
- URL de eventos: https://ocumarket.com.co/?wc-api=wc_wompi
- Requiere llaves de comercio (se ingresan en la config del plugin, no en codigo).

### Facturacion electronica (datos base DIAN)
- IVA activado: 19% (general), 5% (reducida), 0% (exento/excluido).
- Precios sin IVA; IVA se suma en checkout; basado en direccion de facturacion.
- Emisor: OCUSERVIS S.A.S., NIT 805.017.950-7, responsable de IVA, Cali.
- Plugin ocu-checkout-b2b: campos fiscales DIAN (tipo persona, tipo documento, NIT, DV, razon social, responsabilidad fiscal).
- La emision oficial ante DIAN (CUFE, numeracion, firma) requiere proveedor tecnologico (Siigo/Alegra/etc.).

### Paginas legales (opcion ocu_legal_pages)
- Tratamiento de datos (121), Politica de compras (122), Terminos (123), Politica de privacidad (124).
- Footer ampliado a 4 columnas (Marca, Navegacion, Contacto, Legal).

### Plugins personalizados (actualizado)
- ocu-checkout-b2b: campos fiscales B2B/DIAN en el checkout.
