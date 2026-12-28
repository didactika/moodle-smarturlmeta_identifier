---
title: "Identificadores bibliográficos"
summary: "Lo que la extensión añade a Smart URL, para quién es y las versiones con las que funciona."
order: 1
---

Identificadores bibliográficos es una extensión de tipo de metadato de [Smart URL](https://docs.didactika.org/es/plugins/mod-smarturl/). Smart URL describe cada recurso con campos, como sus autores o su año, y cada campo tiene un tipo. La extensión añade el tipo **ISBN**: un campo de ese tipo admite un ISBN-10 o un ISBN-13, rechaza el que no cuadra con su dígito de control y lo guarda sin espacios ni guiones.

![Una sección del curso con un Smart URL cuyo ISBN se muestra como una insignia bajo su nombre](asset:es/course-badge.png)

## Para quién es

- **Los administradores** crean el campo una vez para el sitio: [Añadir un campo ISBN](page:guides/administrators/add-an-isbn-field).
- **El profesorado** escribe el ISBN de un recurso: [Escribir el ISBN de un recurso](page:guides/teachers/enter-an-isbn).

La extensión no añade ningún campo por sí sola.

## Versiones compatibles

| Moodle | Smart URL | Rama | Versiones publicadas |
|---|---|---|---|
| 4.5 a 5.2 | `1.0.0-m405` o posterior | `MOODLE_405_STABLE` | `X.Y.Z-m405` |
| 5.3 | `1.0.0-m503` o posterior | `main` | `X.Y.Z-m503` |

[Instalarla](page:getting-started/installation).
