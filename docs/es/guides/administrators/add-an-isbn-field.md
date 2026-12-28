---
title: "Añadir un campo ISBN"
summary: "Cree el campo de tipo ISBN que rellena el profesorado, o deje de comprobar los ISBN."
order: 10
---

**Quién:** quien administra el sitio. **Antes de empezar:** la extensión está [instalada](page:getting-started/installation).

## Comprobar que la extensión está activada

1. Vaya a **Administración del sitio > Extensiones > Módulos de Actividad > Smart URL > Extensiones**.
2. Compruebe que el interruptor (1) de **Identificadores bibliográficos** está activado.

![La página de extensiones de Smart URL con el interruptor de Identificadores bibliográficos (1)](asset:es/extensions.png)

## Añadir el campo

1. Vaya a **Administración del sitio > Extensiones > Módulos de Actividad > Smart URL > Configuración**.
2. Abra la pestaña **Campos del recurso** y pulse **Añadir campo**.
3. Escriba el **Nombre** (1), como `ISBN`, y la **Clave** (2), como `isbn`.
4. Elija una **Categoría** (3), por ejemplo **Bibliographic**.
5. Elija **ISBN** como **Tipo de campo** (4).
6. Pulse **Guardar cambios**.

![La ventana Añadir campo con el Nombre (1), la Clave (2), la Categoría (3) y el Tipo de campo ISBN (4)](asset:es/add-field.png)

Resultado esperado: el profesorado puede elegir el campo en **Detalles del recurso** en el formulario de cualquier Smart URL. La **Prioridad de visualización** decide dónde se muestra su valor: vea [Detalles del recurso](https://docs.didactika.org/es/plugins/mod-smarturl/guides/resource-details/). Las demás opciones de los campos se describen en [Catálogo](https://docs.didactika.org/es/plugins/mod-smarturl/guides/catalogue/).

> [!NOTE]
> Un valor guardado antes de que su campo pasara a ser ISBN se conserva tal como estaba. Se comprueba la próxima vez que se cambie.

## Dejar de comprobar los ISBN

1. Vaya a **Administración del sitio > Extensiones > Módulos de Actividad > Smart URL > Extensiones**.
2. Desactive el interruptor de **Identificadores bibliográficos**.

Resultado esperado: los campos de tipo **ISBN** aceptan cualquier valor y lo guardan como texto sin formato. No edite esos campos mientras la extensión esté desactivada: guardar uno lo convierte en un campo de **Texto**.
