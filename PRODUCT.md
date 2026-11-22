# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

**Primario — quien busca empezar o retomar:** adultos de Huancayo que evalúan dónde entrenar desde el celular, muchas veces fuera del horario laboral. Llegan con una duda concreta (cuánto cuesta, qué horarios hay, si hay alguien que les enseñe) y con poca tolerancia a la letra chica. Su trabajo: decidir si este gimnasio encaja con su presupuesto y su semana, y dar el paso de reservar una primera visita.

**Secundario — socio actual:** persona que ya entrena y entra al sitio a confirmar horarios, tarifas o datos de contacto. No necesita que lo convenzan; necesita encontrar el dato rápido.

## Product Purpose

Sitio público de un gimnasio de barrio en Huancayo. Existe para convertir visitas en reservas de clase de prueba gratis y, en segundo lugar, para resolver consultas de socios actuales (horarios, tarifas, contacto). El éxito se mide en reservas de prueba iniciadas y en consultas que llegan por WhatsApp con la información ya resuelta.

## Positioning

**Precio accesible y transparente** como propuesta central: las tarifas se publican completas, sin matrícula escondida ni condiciones en letra chica. Un gimnasio vecino puede copiar el precio, pero no la claridad con la que este sitio lo presenta. Como apoyo: musculación con acompañamiento y un conjunto acotado de clases grupales.

## Operating Context

- La mayoría de las visitas ocurren en móvil, en trayectos o ratos libres; la decisión se toma en pocas pantallas.
- El canal de contacto y de reserva es WhatsApp; no hay carrito, pasarela de pago ni cuenta de usuario.
- La conversión real ocurre en la visita presencial: el sitio solo tiene que conseguir que la persona escriba o se apersone.
- El contenido del sitio se escribe en español peruano, con tono directo y sin jerga de gimnasio.

## Capabilities and Constraints

- Diez páginas informativas: inicio, clases, horario, tarifas, instalaciones, equipo, nosotros, contacto, prueba gratis y FAQ. Son estáticas, renderizadas con Blade.
- Sin backend de reservas, sin autenticación, sin pagos y sin base de datos de contenido. Cualquier formulario debe resolverse como enlace a WhatsApp o correo.
- El número de WhatsApp, la dirección, los horarios, los precios y los nombres del equipo son **marcadores de posición** en `config/gym.php` y en las vistas.
- No se inventan testimonios, cifras de socios, certificaciones, marcas aliadas ni reseñas.
- El nombre "GyM mSL" es provisional y puede cambiar sin invalidar el resto del producto.

## Brand Commitments

- Nombre de trabajo: **GyM mSL** (provisional).
- Idioma: español (Perú).
- Tono: claro, cercano y sin presión de venta.
- Identidad visual, logo, paleta, tipografía y fotografía: **no definidos**. Ninguno debe darse por establecido en trabajo posterior sin una decisión explícita.

## Evidence on Hand

Ninguna. No existen logo, fotografías, precios reales, horarios reales, dirección, testimonios ni casos. Todo contenido publicado hasta ahora es estructural y debe tratarse como relleno marcado. El trabajo futuro no puede presentar estos datos como hechos del negocio.

## Product Principles

1. **El precio se dice antes de que lo pregunten.** Ninguna pantalla esconde tarifas, matrícula o permanencia mínima.
2. **Una decisión por pantalla.** Cada página empuja a un solo paso siguiente: reservar la prueba, escribir por WhatsApp o leer el horario.
3. **Móvil primero, de verdad.** Si una sección no se lee y se acciona con el pulgar, no está terminada.
4. **Cero promesas no verificables.** Sin cifras, sin "los mejores", sin resultados garantizados: solo lo que el gimnasio puede sostener.
5. **El socio actual también cuenta.** Los datos operativos (horario, tarifas, contacto) se encuentran en un toque, no al final de un embudo.
