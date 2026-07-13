# Ocumarket — Portal B2B

Portal de comercio electrónico B2B para **Ocumarket**, marca de **OCUSERVIS S.A.S.** (NIT 805.017.950-7), construido sobre WordPress + WooCommerce + Elementor.

🌐 Producción: https://ocumarket.com.co/

## ¿Qué es este repositorio?

Este repositorio contiene el **código a medida** del proyecto Ocumarket: los plugins personalizados, los scripts de construcción (builders) que generan las páginas con Elementor, los templates y la documentación técnica.

> **Nota:** No incluye WordPress core, WooCommerce, Elementor ni otros plugins de terceros (se instalan por separado). Tampoco incluye la base de datos ni credenciales.

## Estructura

```
/plugins        Plugins personalizados del proyecto
  ocu-polish/            Estilos globales, animaciones, dashboard, carrusel autoplay, responsive
  ocu-b2b-pricing/       Banner de tienda, estilos WooCommerce, saludo de cuenta, override dashboard
  ocu-product-enhance/   Estrellas, tag de stock, contador "personas viendo" (parametrizable B2B)
  ocu-under-construction/ Interruptor de modo "En construcción"

/builders       Scripts PHP que construyen el sitio vía la librería ocu-lib
  ocu-lib.php           Factory de elementos Elementor (contenedores, widgets, etc.)
  ocu-sections.php      Constantes de marca y helpers de sección
  ocu-icons.php         Set de íconos SVG
  ocu-brand.php         Logos y redes sociales
  ocu-page-*.php        Builders por página (inicio, nosotros, contacto, etc.)
  ocu-header-v2.php     Builder del header (Xpro)
  ocu-footer-v2.php     Builder del footer (4 columnas)
  ocu-carousel.php      Carrusel de campañas (nativo Elementor)
  ocu-dashboard-template.php  Override del dashboard de Mi cuenta
  ocu-legal-*.php       Contenido de las páginas legales
  ocu-responsive.php    Ajustes responsive

/docs           Documentación técnica del proyecto
  ARQUITECTURA.md       IDs, decisiones técnicas, stack y configuración
```

## Stack

- **WordPress** + **WooCommerce** (tienda B2B)
- **Elementor** (free) + **Xpro Elementor Addons** + **Xpro Theme Builder** (header/footer)
- **B2BKing** (precios B2B, visibles solo con sesión)
- **WPForms** (formulario de contacto)
- Tema base: **Hello Biz**

## Identidad de marca

- Verde `#90A427`, verde oscuro `#74841E`, verde lima `#C9D137`
- Ámbar `#FDB92E`, dorado `#BD8A13`, carbón `#3C3C3B`
- Fuentes: **Montserrat** (títulos), **Poppins** (cuerpo), **Caveat** (acentos)
- Moneda: COP

## Créditos

Desarrollado por **SOLTEC Consultoría** — https://soltecconsultoria.com/
