---
name: GyM mSL
description: Letrero de bodega pintado a mano para un gimnasio de barrio en Huancayo.
colors:
  enamel-yellow: "#efb51b"
  enamel-shadow: "#d79f0c"
  ink: "#16130f"
  ink-soft: "#4a3d16"
  signal-red: "#c42b1c"
  signal-red-deep: "#9c1f13"
  paper: "#f7f1e1"
  paper-shade: "#e7dcc2"
  closing-blue: "#1c3f6e"
  closing-blue-light: "#2f5c96"
typography:
  display:
    fontFamily: "Big Shoulders Display, Archivo, sans-serif"
    fontSize: "clamp(3.1rem, 6.4vw, 6rem)"
    fontWeight: 800
    lineHeight: 0.86
    letterSpacing: "-0.01em"
  headline-lg:
    fontFamily: "Big Shoulders Display, Archivo, sans-serif"
    fontSize: "clamp(2.7rem, 5.4vw, 4.4rem)"
    fontWeight: 800
    lineHeight: 0.88
  headline:
    fontFamily: "Big Shoulders Display, Archivo, sans-serif"
    fontSize: "clamp(2.4rem, 4.4vw, 3.6rem)"
    fontWeight: 800
    lineHeight: 0.9
  title:
    fontFamily: "Big Shoulders Display, Archivo, sans-serif"
    fontSize: "2.125rem"
    fontWeight: 800
    lineHeight: 1
    letterSpacing: "0.02em"
  title-md:
    fontFamily: "Big Shoulders Display, Archivo, sans-serif"
    fontSize: "1.6875rem"
    fontWeight: 800
    lineHeight: 1
    letterSpacing: "0.02em"
  title-sm:
    fontFamily: "Big Shoulders Display, Archivo, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 700
    lineHeight: 1
    letterSpacing: "0.05em"
  price:
    fontFamily: "Big Shoulders Display, Archivo, sans-serif"
    fontSize: "3.25rem"
    fontWeight: 800
    lineHeight: 1
  price-sm:
    fontFamily: "Big Shoulders Display, Archivo, sans-serif"
    fontSize: "2.625rem"
    fontWeight: 800
    lineHeight: 1
  body:
    fontFamily: "Archivo, sans-serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.625
  lead:
    fontFamily: "Archivo, sans-serif"
    fontSize: "1.125rem"
    fontWeight: 400
    lineHeight: 1.625
  body-sm:
    fontFamily: "Archivo, sans-serif"
    fontSize: "0.9375rem"
    fontWeight: 400
    lineHeight: 1.55
  caption:
    fontFamily: "Archivo, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 400
    lineHeight: 1.45
  label:
    fontFamily: "Archivo, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 500
    lineHeight: 1.4
    letterSpacing: "0.18em"
  label-sm:
    fontFamily: "Archivo, sans-serif"
    fontSize: "0.75rem"
    fontWeight: 500
    lineHeight: 1.4
    letterSpacing: "0.22em"
rounded:
  plate: "0px"
  dot: "9999px"
spacing:
  gutter: "20px"
  band: "56px"
  stack-sm: "12px"
  stack-md: "24px"
  stack-lg: "40px"
components:
  action-plate:
    backgroundColor: "{colors.signal-red}"
    textColor: "{colors.paper}"
    rounded: "{rounded.plate}"
    padding: "14px 20px"
  action-plate-hover:
    backgroundColor: "{colors.signal-red-deep}"
    textColor: "{colors.paper}"
    rounded: "{rounded.plate}"
    padding: "14px 20px"
  tariff-panel:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink}"
    rounded: "{rounded.plate}"
    padding: "0px"
  tariff-panel-head:
    backgroundColor: "{colors.ink}"
    textColor: "{colors.paper}"
    rounded: "{rounded.plate}"
    padding: "8px 16px"
  tariff-row-featured:
    backgroundColor: "{colors.signal-red}"
    textColor: "{colors.paper}"
    rounded: "{rounded.plate}"
    padding: "12px 16px"
  header-nav-link:
    backgroundColor: "transparent"
    textColor: "{colors.paper}"
    rounded: "{rounded.plate}"
    padding: "0px"
  rule-chip:
    backgroundColor: "transparent"
    textColor: "{colors.ink}"
    rounded: "{rounded.plate}"
    padding: "4px 10px"
---

# Design System: GyM mSL

## Overview

**Creative North Star: "El letrero de bodega"**

La página no imita un sitio de gimnasio: es un muro pintado a mano y el tarifario es la obra. La composición se lee como rotulación popular peruana — fondo de esmalte a sangre, tinta negra de borde entero, papel pegado encima y una sola fila de rojo señal donde está el precio que conviene. La densidad es alta y ordenada, de cartel de esquina: pocos elementos, cada uno grande, nada decorativo que no diga un dato.

El material de la página es opaco y plano: no hay vidrio, degradados ni luces en la interfaz; la profundidad sale de bandas de color alternadas y de las reglas de tinta que separan secciones. Las salas se muestran con fotografías enmarcadas en tinta, tratadas como material del local; no hay fotos de atletas posando, resultados ni testimonios.

La autoridad del sistema viene de la transparencia, no del músculo. La fila roja no grita «oferta»: marca el plan que más conviene porque cuesta menos por mes. La única acción importante, WhatsApp, repite la misma placa roja en los tres puntos donde alguien puede decidir. El canon de la categoría —hero oscuro, foto de atleta, acento lima y tres tarjetas de plan— es la referencia que este sistema rechaza.

**Key Characteristics:**
- Esmalte amarillo a sangre como suelo de toda la página.
- Tinta negra de 3px como estructura, no como adorno.
- Una sola fila roja: el plan trimestral.
- Papel como material de los paneles; azul profundo como banda de cierre.
- Display condensada en mayúsculas y cifras tabulares a escala de cartel.
- Estado «abierto ahora» calculado contra el horario publicado.

## Colors

Paleta de esmalte y tinta: un amarillo de pared, un negro de rótulo, un rojo de señal y un papel cálido que se apoya encima.

### Primary
- **Esmalte de pared** (`{colors.enamel-yellow}`): fondo a sangre de la portada y de toda banda principal. Es el color que define el mundo; ninguna sección compite con él en superficie.
- **Esmalte en sombra** (`{colors.enamel-shadow}`): reservado a estados presionados y a detalles de la sala; no se usa como fondo de bloque.

### Secondary
- **Rojo de señal** (`{colors.signal-red}`): solo dos usos, la fila del plan trimestral y toda acción de WhatsApp. Su escasez es lo que lo vuelve una instrucción.
- **Rojo de señal, hondo** (`{colors.signal-red-deep}`): estado hover de esas mismas placas.

### Tertiary
- **Azul de cierre** (`{colors.closing-blue}`): banda final de la página y bloques de clase en la barra de horario. También marca los checks de «incluye».
- **Azul de cierre, claro** (`{colors.closing-blue-light}`): apoyo en detalles gráficos; nunca texto sobre papel.

### Neutral
- **Tinta** (`{colors.ink}`): tipografía, bordes, banda de cabecera y pie. Es el único color que puede llevar texto de cuerpo sobre papel o esmalte.
- **Tinta suave** (`{colors.ink-soft}`): texto secundario sobre esmalte, donde la tinta plena pesaría demasiado.
- **Papel** (`{colors.paper}`): paneles de tarifario, fondo de la sección de horario y texto sobre tinta o rojo.
- **Papel en sombra** (`{colors.paper-shade}`): tramos cerrados del horario, hover de filas y fondos de las placas.

### Named Rules
**The Two-Ink Rule.** Solo tinta y papel cargan texto; el rojo y el azul son superficies o marcas, nunca color de párrafo.

**The Rare Red Rule.** El rojo aparece en una sola fila del tarifario y en las placas de WhatsApp. Cualquier otro uso lo convierte en decoración y pierde su función de señal.

## Typography

**Display Font:** Big Shoulders Display (con Archivo y sans-serif de respaldo)
**Body Font:** Archivo (con sans-serif de respaldo)

**Character:** Una condensada de rótulo, alta y apretada, contra una grotesca neutra que solo hace el trabajo de leer. La display pone el precio y el nombre del plan; Archivo explica y nunca compite.

### Hierarchy
- **Display** (800, `clamp(3.1rem, 6.4vw, 6rem)`, 0.86): titular de portada, en dos líneas forzadas y mayúsculas. Es el elemento más grande de la página y no se repite en ninguna otra sección.
- **Headline lg** (800, `clamp(2.7rem, 5.4vw, 4.4rem)`, 0.88): cierre de página, donde el titular vuelve a crecer sobre el azul.
- **Headline** (800, `clamp(2.4rem, 4.4vw, 3.6rem)`, 0.9): títulos de sección; mismo tratamiento, un escalón abajo.
- **Title** (800, 2.125rem, 1.0, 0.02em): nombre del plan en la tabla de tarifas.
- **Title md** (800, 1.6875rem, 1.0, 0.02em): marca de cabecera, nombre de plan en el panel y título de la placa de acción.
- **Title sm** (700, 1.25rem, 1.0, 0.05em): rótulos de zona, cabeceras de día en el horario y subtítulos de panel.
- **Price** (800, 3.25rem, 1.0): cifra del tarifario completo. **Price sm** (2.625rem) es la misma cifra dentro del panel de portada. Ambas con numerales tabulares y el prefijo `S/` a 10px.
- **Body** (400, 1rem, 1.625): texto corrido, con líneas de 44–46 caracteres.
- **Body sm** (400, 0.9375rem, 1.55): resúmenes de plan, listas de inclusión y notas al pie del tarifario.
- **Caption** (400, 0.875rem, 1.45): detalle de zona y metadatos sobre fondo oscuro.
- **Label** (500, 0.75rem, 1.4, 0.18em, mayúsculas): navegación, botones, marcas de demostración y estado abierto/cerrado.
- **Label sm** (500, 0.75rem, 1.4, 0.22em, mayúsculas): cabecera del panel de tarifario, rótulo de sala, eje y sala del horario. Es el piso del sistema: no existe texto menor a 12px.

### Named Rules
**The Poster Caps Rule.** La display siempre va en mayúsculas; no existe display en caja baja ni en cursiva.

**The Tabular Price Rule.** Toda cifra se compone con numerales tabulares para que los precios se alineen de fila a fila, aunque cambie el número de dígitos.

## Layout

Contenedor de 1200px con 20px de margen lateral; nada se centra en una columna estrecha. La portada alterna bandas a sangre separadas por reglas de tinta de 3px: esmalte, tinta, esmalte, papel y azul. El hero usa una retícula de 12 columnas en escritorio (7 de texto y tarifario, 5 de foto y acción) que colapsa a una sola columna por debajo de 1024px, con la acción de WhatsApp subida bajo el párrafo para que quepa en el primer viewport móvil.

El ritmo vertical es de cartel: 56px de relleno por banda, 24–40px entre bloques internos, y el titular de portada arrancando a 48px del borde superior. Los paneles se pegan a la retícula, sin flotar ni centrarse; la única pieza que se separa del muro es el panel de papel del tarifario.

## Elevation & Depth

Sistema plano por defecto: la profundidad se construye con bandas de color y reglas de tinta, no con sombras. Existe una sola elevación, la del panel de papel del tarifario, que se despega del muro como una hoja física clavada en él. Las placas, las zonas y el horario no proyectan sombra.

### Shadow Vocabulary
- **Paper lift** (`box-shadow: 0 26px 44px -32px rgba(22, 19, 15, 0.9)`): solo bajo el panel de papel del tarifario en portada; en el resto de paneles, ninguna.

### Named Rules
**The Pinned Paper Rule.** Si una superficie necesita sombra para leerse, no es papel: es una placa, y las placas van planas con borde de tinta.

## Shapes

Todo es rectángulo. El radio de esquina es cero en placas, paneles, filas y botones; la única forma redonda de la interfaz es el punto de estado de 10px; las fotos traen sus propias formas. El borde es estructural: 3px de tinta para el contorno de cualquier panel o placa, 2px para divisiones internas de peso medio y 1px al 15% de tinta para separadores de metadatos.

## Components

### Buttons
- **Shape:** rectángulo de esquina viva (0px), contorno de tinta de 3px.
- **Primary (placa de WhatsApp):** fondo rojo de señal, texto papel, título en display 27px mayúsculas y metadato de 10px con el número. Padding de 14px 20px; icono de WhatsApp dibujado en SVG a 32px, alineado a la derecha.
- **Hover / Focus:** el fondo baja al rojo hondo en 150ms; el foco dibuja un contorno de tinta de 3px con 3px de separación (papel sobre fondos oscuros).
- **Secondary:** placa contorneada en esmalte sobre la banda de tinta de la cabecera; se rellena de esmalte y pasa a tinta en hover.

### Chips
- **Style:** rectángulo sin relleno, borde de 2px al 25% de tinta, texto de 10px en mayúsculas con 0.14em de tracking.
- **State:** no son interactivos; listan lo que el gimnasio no cobra. Nunca llevan color de acento.

### Cards / Containers
- **Corner Style:** 0px.
- **Background:** papel para paneles de lectura; tinta para bandas oscuras; rojo solo para la fila destacada y la placa de prueba.
- **Shadow Strategy:** ver Elevation & Depth; solo el panel de papel del tarifario se eleva.
- **Border:** 3px de tinta; las figuras sobre fondo oscuro usan 3px de papel al 25%.
- **Internal Padding:** 16–24px; las filas del tarifario usan 12–16px vertical para mantener densidad de cartel.

### Logo
- **Mark:** placa roja de 40px (arte de 48) con borde de tinta de 3px y una «M» de papel a trazo grueso. Vive en `images/logo-mark.svg`.
- **Lockup:** el mark más «GyM mSL» en display 27px, esmalte sobre tinta, tracking 0.14em; la ciudad no forma parte del lockup.
- **Favicon:** el mismo mark como `image/svg+xml`; el `.ico` queda de respaldo.

### Navigation
- Banda de tinta fija de 58px con el lockup de la marca —placa roja de 40px y «GyM mSL» en esmalte a 27px, 0.14em— y enlaces de 10px en mayúsculas con 0.2em. El enlace activo va en esmalte; el resto en papel al 70% con transición a papel pleno.
- En móvil, un `<details>` nativo abre una hoja de papel con las nueve rutas, fila activa en tinta y esmalte.

### Signature Components

**Tariff panel (la obra).** Cabecera de tinta con dos etiquetas de 9px —«Tarifario» y «Cifras de demostración»— y tres filas de papel separadas por 3px de tinta. Cada fila es una etiqueta de canto: nombre del plan en display 27px, resumen de 10px en mayúsculas y la cifra a 42px con numerales tabulares. La fila trimestral va rellena de rojo y es la única que cambia de color al pasar el cursor.

**Zone plate (placa estarcida).** Figura de borde 3px sobre fondo oscuro, con fotografía de la sala (4:3, object-cover) y rótulo tipo equipamiento (`SALA 1 · MUSCULACIÓN`) en display 20px más un detalle de 11px. Al pasar el cursor por la retícula, las otras dos placas bajan al 40% de opacidad en 220ms.

**Schedule band (horario medido).** Cabecera de tinta con el día y el rango, y una barra de 36px que mide el horario real sobre un eje de 6:00 a 22:00: tramos cerrados rayados, clases en azul de cierre y una línea roja de 3px marcando la hora actual. Debajo, cada clase en una fila con la hora en display tabular.

**Live state.** El estado abierto/cerrado se calcula al renderizar contra el horario publicado y la zona `America/Lima`, y se muestra con un punto azul o rojo más una frase con la próxima apertura. No es un adorno: es el dato que evita que alguien camine hasta la puerta.

## Do's and Don'ts

### Do:
- **Do** dejar que el esmalte ocupe la superficie a sangre; los paneles se apoyan encima como papel o banda de tinta.
- **Do** usar el lockup de la marca en cabecera y pie; el logo no lleva la ciudad.
- **Do** enmarcar las fotos de las salas con la regla del panel y recortarlas a 4:3.
- **Do** componer cada precio a escala de cartel con numerales tabulares y el prefijo `S/` pequeño.
- **Do** cerrar cada panel con 3px de tinta y usar la misma regla para dividir filas.
- **Do** reservar el rojo para la fila trimestral y las placas de WhatsApp.
- **Do** rotular las cifras, horarios, dirección y teléfono de demostración junto al dato que califican.
- **Do** calcular el estado abierto/cerrado contra el horario publicado en cada render.
- **Do** dibujar los iconos como SVG de trazo 2px.

### Don't:
- **Don't** reconstruir el canon de la categoría: hero oscuro, foto de atleta, acento lima y tres tarjetas de plan.
- **Don't** introducir un tercer acento; el mundo tiene esmalte, tinta, rojo y azul, y nada más.
- **Don't** redondear esquinas, usar píldoras ni aplicar vidrio o desenfoque.
- **Don't** usar sombras duras desplazadas; la única sombra es la elevación suave del papel.
- **Don't** sustituir iconos por glifos Unicode o emoji.
- **Don't** componer texto corrido en la display ni titulares en Archivo.
- **Don't** publicar una cifra de demostración sin su marca de demostración visible.
- **Don't** usar fotos con texto, marcas de agua o resultados.
- **Don't** agregar «Huancayo» al lockup de la marca.
