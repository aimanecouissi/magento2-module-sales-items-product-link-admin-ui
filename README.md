# AimaneCouissi_SalesItemsProductLinkAdminUi

[![Latest Stable Version](http://poser.pugx.org/aimanecouissi/module-sales-items-product-link-admin-ui/v)](https://packagist.org/packages/aimanecouissi/module-sales-items-product-link-admin-ui) [![Total Downloads](http://poser.pugx.org/aimanecouissi/module-sales-items-product-link-admin-ui/downloads)](https://packagist.org/packages/aimanecouissi/module-sales-items-product-link-admin-ui) [![Magento Version](https://img.shields.io/badge/magento-2.4.x-E68718)](https://packagist.org/packages/aimanecouissi/module-sales-items-product-link-admin-ui) [![License](http://poser.pugx.org/aimanecouissi/module-sales-items-product-link-admin-ui/license)](https://packagist.org/packages/aimanecouissi/module-sales-items-product-link-admin-ui) [![PHP Version Require](http://poser.pugx.org/aimanecouissi/module-sales-items-product-link-admin-ui/require/php)](https://packagist.org/packages/aimanecouissi/module-sales-items-product-link-admin-ui)

Links **Product Name** values in Admin order, invoice, shipment, and credit memo item tables to product edit pages. The
module turns existing sales item product names into Admin catalog navigation links when the referenced product still
exists.

## Installation

```bash
composer require aimanecouissi/module-sales-items-product-link-admin-ui
bin/magento module:enable AimaneCouissi_SalesItemsProductLinkAdminUi
bin/magento setup:upgrade
bin/magento cache:flush
```

## Usage

Open an order, invoice, shipment, or credit memo in the Admin. Each **Product Name** in the item table links to the
related **Admin → Catalog → Products** edit page when the product still exists; deleted or missing product references
render the original item name.

## Uninstall

```bash
bin/magento module:disable AimaneCouissi_SalesItemsProductLinkAdminUi
composer remove aimanecouissi/module-sales-items-product-link-admin-ui
bin/magento setup:upgrade
bin/magento cache:flush
```

## Changelog

See [CHANGELOG](CHANGELOG.md) for all recent changes.

## License

[MIT](LICENSE)
