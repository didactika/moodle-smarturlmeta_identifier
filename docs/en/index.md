---
title: "Bibliographic identifiers"
summary: "What the extension adds to Smart URL, who it is for and the versions it works with."
order: 1
---

Bibliographic identifiers is a metadata type extension of [Smart URL](https://docs.didactika.org/en/plugins/mod-smarturl/). Smart URL describes each resource with resource fields, such as its authors or its year, and each field has a type. The extension adds the type **ISBN**: a field of that type takes an ISBN-10 or an ISBN-13, refuses one whose check digit does not match, and saves it without spaces or hyphens.

![A course section with a Smart URL whose ISBN shows as a badge under its name](asset:en/course-badge.png)

## Who it is for

- **Administrators** create the field once for the site: [Add an ISBN field](page:guides/administrators/add-an-isbn-field).
- **Teachers** write the ISBN of a resource: [Enter the ISBN of a resource](page:guides/teachers/enter-an-isbn).

The extension adds no field by itself.

## Compatible versions

| Moodle | Smart URL | Branch | Releases |
|---|---|---|---|
| 4.5 to 5.2 | `1.0.0-m405` or later | `MOODLE_405_STABLE` | `X.Y.Z-m405` |
| 5.3 | `1.0.0-m503` or later | `main` | `X.Y.Z-m503` |

[Install it](page:getting-started/installation).
