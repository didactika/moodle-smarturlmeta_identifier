---
title: "Solución de problemas"
summary: "Los problemas habituales con los campos ISBN, sus causas y sus soluciones."
order: 90
---

| Síntoma | Causa | Solución |
|---|---|---|
| Al guardar un Smart URL aparece **Detectado valor de parámetro no válido** | El dígito de control de un ISBN no cuadra, casi siempre por una cifra mal escrita, o el valor es otro identificador | Vuelva atrás, compare el número con el libro y guarde otra vez |
| No se ofrece **ISBN** como **Tipo de campo** | La extensión está desactivada o no está instalada en su carpeta | Active su interruptor en **Extensiones**, o revise la [instalación](page:getting-started/installation) |
| Los campos ISBN aceptan cualquier valor | La extensión está desactivada | Active su interruptor en **Extensiones** |
| Un campo que era de tipo **ISBN** ahora es de **Texto** | Se guardó con la extensión desactivada o desinstalada | Edite el campo y elija **ISBN** otra vez |
| Queda un ISBN incorrecto en una actividad | Se guardó antes de que el campo pasara a ser ISBN | Cambie el valor |
| Un gestor no encuentra **Configuración**, o recibe **Acceso denegado** en ella | Solo puede abrirla quien administra el sitio | Pida a un administrador que añada el campo |
| La extensión vuelve después de desinstalarla | Su carpeta no se borró | Borre la carpeta y desinstálela otra vez |

Para informar de un error, abra una [incidencia](https://github.com/didactika/moodle-smarturlmeta_identifier/issues) con las versiones de Moodle, PHP y Smart URL y lo que esperaba que ocurriera.
