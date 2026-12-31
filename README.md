# Volunteers

Thank the people who help. Volunteers gives a member one point whenever somebody borrows one of their tools from the [Tool Shed](https://github.com/XoopsModules/toolshed), and shows administrators the most helpful members.

It is a small example module for XOOPS 4.0. It shows how one module can react to another without changing it.

## What it does

- Counts one point for the owner of a tool each time it is borrowed.
- Shows the 50 members with the most points in the administration.
- Needs no settings and has no page for visitors.

## Requirements

- XOOPS 4.0.0
- PHP 8.4
- The module [Tool Shed](https://github.com/XoopsModules/toolshed)

> **XOOPS 4.0 is not released yet.** This module cannot run on a public version of XOOPS before the Developer Preview, planned for January 2027.

## Installation

1. Copy the folder `volunteers` into the folder `modules` of your site.
2. Open **System > Modules** and install Volunteers.

## Where to look

| File | What you find there |
|---|---|
| `admin/index.php` | The start page of the administration |
| `preloads/toolshed.php` | Hears that a tool was borrowed and adds the point |
| `sql/mysql.sql` | The table with the points |
| `templates/admin/volunteers_admin.tpl` | The list of members |

## License

[GPL 2.0](LICENSE) or later
