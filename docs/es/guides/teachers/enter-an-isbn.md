---
title: "Escribir el ISBN de un recurso"
summary: "Escriba el ISBN de un libro en un Smart URL y vea cómo se comprueba y se guarda."
order: 10
---

**Quién:** un docente que puede añadir o cambiar un Smart URL. **Antes de empezar:** un administrador ha [añadido un campo ISBN](page:guides/administrators/add-an-isbn-field). Tenga a mano el ISBN del recurso.

> [!IMPORTANT]
> Revise el número antes de guardar. El formulario no marca un ISBN incorrecto: al guardar aparece la página de error **Detectado valor de parámetro no válido**, y se pierde lo escrito en el formulario.

## Escribir el ISBN

1. Añada un **Smart URL** al curso, o edite uno.
2. Abra **Detalles del recurso** y elija su campo ISBN (1).
3. Escriba el ISBN en su valor (2), con o sin espacios y guiones.
4. Guarde la actividad.

![La sección Detalles del recurso con el campo ISBN elegido (1) y un ISBN escrito con guiones (2)](asset:es/resource-details.png)

## Resultado

El ISBN se guarda de una sola forma: `978-0-306-40615-7` y `978 0 306 40615 7` se guardan los dos como `9780306406157`, y una `x` final como `X`. Con la **Prioridad de visualización** **Destacado**, el campo se muestra en la página del curso.

![Una sección del curso con un Smart URL cuyo ISBN se muestra como una insignia bajo su nombre](asset:es/course-badge.png)

## Qué se admite

| Número | Regla |
|---|---|
| ISBN-10 | Nueve cifras y un dígito de control, que puede ser `X` |
| ISBN-13 | Trece cifras que empiezan por `978` o `979`, la última es el dígito de control |

No se admite un ISSN ni otro identificador.

El resto de la sección se describe en [Detalles del recurso](https://docs.didactika.org/es/plugins/mod-smarturl/guides/resource-details/).
