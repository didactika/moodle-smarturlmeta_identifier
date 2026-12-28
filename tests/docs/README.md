# Documentation captures

One recipe per capture. Each runs in English and in Spanish and writes to `docs/_assets/<language>/`. What the recipes share (site, account and `before` command) is in `_defaults.json`; `data/` holds the script the `before` command runs.

## Site

A local Moodle 4.5 to 5.2 with Smart URL and the extension installed from checkouts of their repositories (the release ZIP carries English only), the English and Spanish language packs and the theme Boost, with its user tours off. Recipes point at `http://localhost:8405`; another one can be given when they run. No capture needs anything from outside the site.

## Environment

- `DOCS_PASSWORD`: password of the example accounts. `seed.php` sets it when it creates them.
- `DOCS_SEED`: the command that runs `seed.php` on the site, as the web server user and with `DOCS_PASSWORD`. The recipes run it before each capture. For a site in a container:

  ```bash
  export DOCS_SEED='docker exec -u <web user> -e DOCS_PASSWORD <container> php <Moodle root>/mod/smarturl/metadata/type/identifier/tests/docs/seed.php'
  ```

## Example data

All names are invented. Create the data, or bring it back to its initial state, from the Moodle root:

```bash
DOCS_PASSWORD='<password>' php mod/smarturl/metadata/type/identifier/tests/docs/seed.php
```

Run it as the web server user. From Moodle 5.1 the path starts with `public/`. `--remove` deletes the course, the accounts, the role and the ISBN field.

| Account | Name | Roles |
| --- | --- | --- |
| `idadmin` | Elena Pizarro | Manager and `idsiteadmin` (`moodle/site:config`) |
| `idmanager` | Ramiro Escudero | Manager |
| `idteacher` | Carla Ibarrola | Teacher in the course |
| `idstudent` | Dario Lasheras | Student in the course |

The course `Science Reading Club` (`ID-LIB`) has one Smart URL, `Field guide to tide pools`, with an author and the ISBN `9780306406157`. The script creates the resource field `isbn` of type ISBN, highlighted, if no field has that key.

The script turns the extension on.

## Capture

Run the recipes from the root of the repository, with both variables set, the `before` commands allowed.
