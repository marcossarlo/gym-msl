---
version: 1
slug: "schedule"
primary_target: "schedule"
related_targets: []
---

# Horario `/horario`

## Scope and mode

Una sola superficie: la página de horario, modo **Read**. Extensión directa del componente «banda de horario» que ya vive en el sistema; no hay ronda de estructura.

## Audience, job, action

El socio que quiere confirmar a qué hora hay clase y quien decide si la semana le calza. Su trabajo: leer la semana completa, ubicar cada clase con su sala y saber si el gimnasio está abierto ahora. Acción primaria: reservar una clase por WhatsApp; secundaria: ver el detalle de cada clase.

## Proof and content

Los horarios de lunes a viernes y sábado, las tres clases grupales, la musculación libre en todo el horario, el domingo cerrado y el estado abierto/cerrado calculado en vivo contra la zona `America/Lima`. Horarios de demostración; no se inventan cupos, feriados ni clases fuera del horario publicado.

## Chosen direction

**El tablero medido** — la página es el tablero completo del sistema: dos bandas de 6:00 a 22:00 que miden la semana, con los bloques de clase en azul, los tramos cerrados rayados y la línea roja de la hora actual. Debajo de cada banda, las filas de clase con hora, sala y reserva; al pie, la musculación libre y el cierre de primera visita.

## Unresolved

- WhatsApp y dirección reales.
- Horarios de demostración, no del negocio.
- Feriados y cambios de último minuto no están modelados.

## Direction contract

THESIS: La página de horario es el tablero medido del gimnasio: la semana se lee como una regla de 6:00 a 22:00, no como una tabla de texto.

OWN-WORLD: Esmalte #EFB51B a sangre en la cabecera; papel #F7F1E1 para el tablero; tinta #16130F para ejes, reglas y filas; azul de cierre #1C3F6E para los bloques de clase; rojo #C42B1C solo para la línea de ahora y las placas de WhatsApp. Bandas de 36px, numerales tabulares y etiquetas de 9–10px.

STORY: El visitante ve de un vistazo qué hay cada día, a qué hora y en qué sala, confirma si está abierto ahora y escribe por WhatsApp con la clase y el día ya elegidos.

FIRST VIEWPORT: Banda de tinta de 58px; titular a 56px en dos líneas y la marca «Horarios de demostración» a la derecha; estado abierto/cerrado con punto y la placa roja «Reservar una clase»; debajo, la banda de lunes a viernes con eje 6–22, bloques azules de funcional, spinning y baile, línea roja de ahora y las filas de clase con su enlace.

FORM: seed: none (pinned) — «Extensión + 3 rondas: /horario, /instalaciones, /contacto y /faq usan las piezas que ya existen (banda de horario, placas de zona, banda de cierre, lista de dudas)».

FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance.
