Contao-Bootstrap Form Component
===============================

[![Version](http://img.shields.io/packagist/v/contao-bootstrap/form.svg?style=for-the-badge&label=Latest)](http://packagist.org/packages/contao-bootstrap/form)
[![GitHub issues](https://img.shields.io/github/issues/contao-bootstrap/form.svg?style=for-the-badge&logo=github)](https://github.com/contao-bootstrap/form/issues)
[![License](http://img.shields.io/packagist/l/contao-bootstrap/form.svg?style=for-the-badge&label=License)](http://packagist.org/packages/contao-bootstrap/form)
[![Code Quality Diagnostics](https://img.shields.io/github/actions/workflow/status/contao-bootstrap/form/diagnostics.yml?branch=master&style=for-the-badge&logo=githubactions&logoColor=%23fff&label=Diagnostics)](https://github.com/contao-bootstrap/form/actions/workflows/diagnostics.yml)
[![Downloads](http://img.shields.io/packagist/dt/contao-bootstrap/form.svg?style=for-the-badge&label=Downloads)](http://packagist.org/packages/contao-bootstrap/form)


This extension provides Bootstrap 5 form support for Contao CMS.

Features
--------

 - Horizontal forms
 - Vertical forms
 - Floating labels forms
 - Choose different form layouts for each form
 - Choose form layout in content element or module
 - Uses custom styles by default
 - Support of non custom styles by changing form layout

Changelog
---------

See [changelog](CHANGELOG.md)

Requirements
------------

 - PHP ^8.3
 - Contao ^5.3 (modern layouts require Contao 5.7)

Install
-------

### Managed edition

When using the managed edition it's pretty simple to install the package. Just search for the package in the
Contao Manager and install it. Alternatively you can use the CLI.

```bash
# Using the contao manager
$ php contao-manager.phar.php composer require contao-bootstrap/form ^3.1

# Using composer directly
$ php composer.phar require contao-bootstrap/form ^3.1
```
