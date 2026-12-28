---
title: "Add an ISBN field"
summary: "Create the resource field of type ISBN that teachers fill in, or stop checking ISBNs."
order: 10
---

**Who:** a site administrator. **Before you start:** the extension is [installed](page:getting-started/installation).

## Check that the extension is on

1. Go to **Site administration > Plugins > Activity modules > Smart URL > Extensions**.
2. Check that the switch (1) of **Bibliographic identifiers** is on.

![The Smart URL extensions page with the switch of Bibliographic identifiers (1)](asset:en/extensions.png)

## Add the field

1. Go to **Site administration > Plugins > Activity modules > Smart URL > Configuration**.
2. Open the tab **Resource fields** and select **Add field**.
3. Enter the **Name** (1), such as `ISBN`, and the **Key** (2), such as `isbn`.
4. Choose a **Category** (3), for example **Bibliographic**.
5. Choose **ISBN** as the **Field type** (4).
6. Select **Save changes**.

![The Add field dialog with the Name (1), the Key (2), the Category (3) and the Field type ISBN (4)](asset:en/add-field.png)

Expected result: teachers can choose the field under **Resource details** in the form of any Smart URL. **Display priority** decides where its value shows: see [Resource details](https://docs.didactika.org/en/plugins/mod-smarturl/guides/resource-details/). The other options of fields are described in [Catalogue](https://docs.didactika.org/en/plugins/mod-smarturl/guides/catalogue/).

> [!NOTE]
> A value saved before its field became an ISBN field is kept as it was. It is checked the next time it is changed.

## Stop checking ISBNs

1. Go to **Site administration > Plugins > Activity modules > Smart URL > Extensions**.
2. Turn off the switch of **Bibliographic identifiers**.

Expected result: the fields of type **ISBN** take any value and keep it as plain text. Do not edit those fields while the extension is off: saving one turns it into a **Text** field.
