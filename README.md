<div align="center">

<img src="docs/_assets/icon.svg" width="96" alt="Bibliographic identifiers icon">

# Bibliographic identifiers

*Adds an ISBN field type to Smart URL, so the ISBN of a book is checked before it is saved*

[![Release](https://img.shields.io/github/v/release/didactika/moodle-smarturlmeta_identifier?filter=v*-m405&style=flat-square)](https://github.com/didactika/moodle-smarturlmeta_identifier/releases)
[![Moodle](https://img.shields.io/badge/Moodle-4.5_to_5.2-f98012?style=flat-square&logo=moodle&logoColor=white)](https://moodle.org)
[![PHP](https://img.shields.io/badge/PHP-8.1+-777bb4?style=flat-square&logo=php&logoColor=white)](https://www.php.net)
[![License](https://img.shields.io/badge/License-GPL_v3-blue?style=flat-square)](LICENSE)

[Overview](#overview) • [Installation](#installation) • [Usage](#usage) • [Development](#development) • [Troubleshooting](#troubleshooting)

</div>

Bibliographic identifiers (**smarturlmeta_identifier**) is a metadata type extension of [Smart URL](https://github.com/didactika/moodle-mod_smarturl). Smart URL describes each resource with resource fields, such as its authors, publisher or year, and each field has a type. This extension adds the type **ISBN**: a field of that type takes an ISBN-10 or an ISBN-13, refuses one whose check digit does not match, and saves it in a single form, without spaces or hyphens.

## Overview

- **One more field type**: *ISBN* joins the types of a resource field (text, number, date...) in the configuration of Smart URL. The extension adds no field by itself: a site administrator creates the fields that use it.
- **Checked when saved**: the check digit of an ISBN-10, which may end in X, or of an ISBN-13, which starts with 978 or 979, must match. Otherwise saving the activity stops with the error page *Invalid parameter value detected*, and what was written in the form is lost.
- **One canonical form**: `978-0-306-40615-7` and `978 0 306 40615 7` are both saved as `9780306406157`, and a final `x` as `X`, so the same book is written the same way in every activity.

## Installation

**Requirements:** Moodle 4.5 to 5.2 and PHP 8.1 or newer, with [Smart URL](https://github.com/didactika/moodle-mod_smarturl) `1.0.0-m405` or later installed first. Moodle 5.3 has a line of its own (`main`) with the same features.

**From a release:** download the release ZIP of this line (`-m405`), open **Site administration → Plugins → Install plugins**, upload the package and follow the prompts. Moodle places it in `mod/smarturl/metadata/type/identifier`, or `public/mod/smarturl/metadata/type/identifier` from Moodle 5.1 on.

**From Git:**

```bash
cd /path/to/moodle
git clone --branch MOODLE_405_STABLE https://github.com/didactika/moodle-smarturlmeta_identifier.git mod/smarturl/metadata/type/identifier
php admin/cli/upgrade.php --non-interactive
```

On Moodle 5.1 and 5.2 clone it into `public/mod/smarturl/metadata/type/identifier`.

The extension is enabled once installed, and has no settings. **Site administration → Plugins → Activity modules → Smart URL → Extensions** enables or disables it.

### Branches and releases

| Branch | Moodle | Directory | Release |
|--------|--------|-----------|---------|
| `main` | 5.3 | `public/mod/smarturl/metadata/type/identifier` | `X.Y.Z-m503` |
| `MOODLE_405_STABLE` | 4.5 to 5.2 | `mod/smarturl/metadata/type/identifier`, under `public/` from 5.1 | `X.Y.Z-m405` |

A release is named after the delivery and the lowest Moodle version of the line, like the releases of Smart URL: install the one that matches your Moodle and your Smart URL. The release ZIP carries the English strings only; the other languages come from the Moodle language packs.

## Usage

1. Open **Site administration → Plugins → Activity modules → Smart URL → Configuration**, go to **Resource fields** and press **Add field**.
2. Give the field a key and a name, such as `isbn` and *ISBN*, choose **ISBN** as its **Field type** and, for instance, *Bibliographic* as its **Category**.
3. In the form of a Smart URL, write the ISBN of the resource in that field under **Resource details**. Smart URL checks it and saves it in its canonical form.

> [!NOTE]
> A value saved before its field became an ISBN field is kept as it was. It is checked the next time it is changed.

### Privacy

The extension stores no personal data: the ISBNs are saved by Smart URL with the other resource fields of the activity.

## Development

The tests run in a Moodle checkout with Smart URL and this extension installed:

```bash
vendor/bin/phpunit --testsuite smarturlmeta_identifier_testsuite
```

PHPUnit covers which values are taken as an ISBN and in what form, and storing one as a resource field of a Smart URL.

Pull requests to `main` and `MOODLE_*_STABLE` run `moodle-plugin-ci` against every Moodle version in `$plugin->supported`, inside the matching line of Smart URL. A release is published when `$plugin->release` has its section in [CHANGELOG.md](CHANGELOG.md).

## Troubleshooting

| Problem | Check |
|---|---|
| *ISBN* is not offered as a **Field type** | The extension is disabled under **Extensions**, or it is not installed in `mod/smarturl/metadata/type/identifier` (`public/mod/smarturl/metadata/type/identifier` from Moodle 5.1). |
| An ISBN that looks right is refused | Its check digit does not match, usually because of a mistyped digit. Only ISBN-10 and ISBN-13 starting with 978 or 979 are taken; an ISSN or another identifier is not. |
| ISBN fields take any value | The extension is disabled: without it, Smart URL keeps the values of those fields as plain text. Enable it again under **Extensions**. |

## Getting help

Open an [issue](https://github.com/didactika/moodle-smarturlmeta_identifier/issues) with your Moodle, PHP and Smart URL versions and what you expected to happen.
