---
title: "Troubleshooting"
summary: "The usual problems with ISBN fields, their causes and their solutions."
order: 90
---

| Symptom | Cause | Solution |
|---|---|---|
| Saving a Smart URL shows **Invalid parameter value detected** | The check digit of an ISBN does not match, usually because of a mistyped digit, or the value is another identifier | Go back, check the number against the book and save again |
| **ISBN** is not offered as a **Field type** | The extension is off, or it is not installed in its folder | Turn its switch on in **Extensions**, or check the [installation](page:getting-started/installation) |
| ISBN fields take any value | The extension is off | Turn its switch on in **Extensions** |
| A field that was of type **ISBN** is now **Text** | It was saved while the extension was off or uninstalled | Edit the field and choose **ISBN** again |
| A wrong ISBN stays in an activity | It was saved before the field became an ISBN field | Change the value |
| A manager does not find **Configuration**, or gets **Access denied** on it | Only site administrators can open it | Ask an administrator to add the field |
| The extension comes back after uninstalling it | Its folder was not deleted | Delete the folder and uninstall it again |

To report a bug, open an [issue](https://github.com/didactika/moodle-smarturlmeta_identifier/issues) with your Moodle, PHP and Smart URL versions and what you expected to happen.
