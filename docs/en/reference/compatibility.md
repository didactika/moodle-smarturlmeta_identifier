---
title: "Compatibility"
summary: "The Moodle versions of each line of the extension and how to move between them."
order: 50
---

| Moodle | Smart URL | Branch | Releases |
|---|---|---|---|
| 4.5 to 5.2 | `1.0.0-m405` or later | `MOODLE_405_STABLE` | `X.Y.Z-m405` |
| 5.3 | `1.0.0-m503` or later | `main` | `X.Y.Z-m503` |

Both lines have the same features.

## Move to Moodle 5.3

1. Back up the database.
2. Put the Moodle 5.3 code in place with the `-m503` release of Smart URL in `public/mod/smarturl`, and the `-m503` release of the extension in `public/mod/smarturl/metadata/type/identifier`.
3. Finish the upgrade in **Site administration** or with `php admin/cli/upgrade.php`.

The fields and the ISBNs saved stay in the database.
