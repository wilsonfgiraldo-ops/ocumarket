<?php
$hoy='Julio de 2026';
$w='<div class="ocu-legal">';
$c='</div>';

$ocu_privacidad = $w.'
<p class="ocu-legal-intro">La presente Política de Privacidad describe cómo <strong>Ocumarket</strong>, marca de OCUSERVIS S.A.S. (NIT 805.017.950-7), recolecta, usa y protege la información de los usuarios del portal ocumarket.com.co.</p>

<p><em>Última actualización: '.$hoy.'</em></p>

<h2>1. Información que recolectamos</h2>
<p>Recolectamos información que usted nos proporciona al registrarse o realizar pedidos (datos de identificación, contacto y de su empresa), así como información de navegación recolectada automáticamente mediante cookies y tecnologías similares.</p>

<h2>2. Uso de la información</h2>
<p>Utilizamos su información para procesar pedidos, gestionar su cuenta, mejorar la experiencia de compra, enviar comunicaciones comerciales y cumplir obligaciones legales.</p>

<h2>3. Cookies</h2>
<p>El portal utiliza cookies para mejorar la funcionalidad, recordar preferencias y analizar el uso del sitio. Usted puede configurar su navegador para rechazar cookies, aunque esto puede afectar algunas funcionalidades del portal.</p>

<h2>4. Compartir información</h2>
<p>No vendemos ni alquilamos su información personal. Podemos compartir datos con proveedores de servicios (logística, pagos, tecnología) estrictamente para la operación del portal, y con autoridades cuando la ley lo exija.</p>

<h2>5. Seguridad de la información</h2>
<p>Implementamos medidas técnicas y organizativas razonables para proteger su información contra acceso no autorizado, pérdida o alteración. Sin embargo, ningún sistema es completamente infalible.</p>

<h2>6. Conservación de datos</h2>
<p>Conservamos su información durante el tiempo necesario para cumplir las finalidades descritas y las obligaciones legales, contables y tributarias aplicables.</p>

<h2>7. Sus derechos</h2>
<p>Usted puede acceder, actualizar, rectificar o solicitar la supresión de sus datos, así como revocar su autorización, conforme a la Ley 1581 de 2012 y la Política de Tratamiento de Datos Personales de la Empresa.</p>

<h2>8. Menores de edad</h2>
<p>El portal está dirigido a empresas y personas mayores de edad. No recolectamos intencionalmente información de menores de edad.</p>

<h2>9. Cambios en esta política</h2>
<p>Podemos actualizar esta Política de Privacidad periódicamente. Las modificaciones se publicarán en el portal con su respectiva fecha de actualización.</p>

<h2>10. Contacto</h2>
<p>Para consultas sobre esta política o el manejo de su información, puede comunicarse a través de los canales de contacto dispuestos en el portal.</p>

<p class="ocu-legal-note"><strong>Nota:</strong> Este documento es una guía base y debe ser revisado y validado por el área jurídica de la empresa antes de su uso definitivo.</p>
'.$c;

update_option('ocu_legal_privacidad',$ocu_privacidad);
return 'politica de privacidad lista';
