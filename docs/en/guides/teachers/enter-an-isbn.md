---
title: "Enter the ISBN of a resource"
summary: "Write the ISBN of a book in a Smart URL, and see how it is checked and saved."
order: 10
---

**Who:** a teacher who can add or change a Smart URL. **Before you start:** an administrator has [added an ISBN field](page:guides/administrators/add-an-isbn-field). Have the ISBN of the resource at hand.

> [!IMPORTANT]
> Check the number before you save. A wrong ISBN is not marked in the form: saving shows the error page **Invalid parameter value detected**, and what you had written in the form is lost.

## Write the ISBN

1. Add a **Smart URL** to the course, or edit one.
2. Open **Resource details** and choose your ISBN field (1).
3. Write the ISBN in its value (2), with or without spaces and hyphens.
4. Save the activity.

![The Resource details section with the ISBN field chosen (1) and an ISBN written with hyphens (2)](asset:en/resource-details.png)

## Result

The ISBN is saved in one form: `978-0-306-40615-7` and `978 0 306 40615 7` are both saved as `9780306406157`, and a final `x` as `X`. With the **Display priority** **Highlighted**, the field shows on the course page.

![A course section with a Smart URL whose ISBN shows as a badge under its name](asset:en/course-badge.png)

## What is accepted

| Number | Rule |
|---|---|
| ISBN-10 | Nine digits and a check digit, which may be `X` |
| ISBN-13 | Thirteen digits that start with `978` or `979`, the last one the check digit |

An ISSN or another identifier is not accepted.

The rest of the section is described in [Resource details](https://docs.didactika.org/en/plugins/mod-smarturl/guides/resource-details/).
