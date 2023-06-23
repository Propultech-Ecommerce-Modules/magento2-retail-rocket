# Mage2 Module Linets RetailRocket

    linets/module-retail-rocket

 - [Main Functionalities](#markdown-header-main-functionalities)
 - [Installation using composer](#markdown-header-installation)
 - [Configuration](#markdown-header-configuration)
 - [Specifications](#markdown-header-specifications)

## Main Functionalities
    Retailrocket addon for magento2
    This module integrates Adobe Commerce / Magento OS with retail-rocket

### Tracking events
 - Main tracking (included in every page)
 - Product page tracker (simple and configurable products only)
 - Category page tracker
 - Add to cart tracker
 - Transaction tracker
 - Email tracking code

### Product recommendations blocks
    Move this blocks via layout if required
 - Product page
 - Category page
 - Search with results
 - Search without results
 - Cart
 - Empty cart

## Installation using composer

    This module requires linets/module-core:*

 - `composer config repositories.gitlab-linets-package composer  https://gitlab.com/api/v4/group/14234890/-/packages/composer/packages.json`
 - `composer config -a gitlab-token.gitlab.com "<GITLAB-PERSONAL-ACCESS-TOKEN>"`
 - `composer require linets/module-retail-rocket`
 - Apply changes by running `php bin/magento setup:upgrade`


## Configuration
    Go to Admin Main menu -> Linets -> Retail Rocket Configuration

 - General
   - Enabled
   - Configuration
     - Partner id
     - Categories blacklist
     - Image resize enabled
     - Success page urls
     - Email track forms urls
     - Email track forms fields
   - Blocks
     - Exit intent bar
     - Category
     - Similar products
     - Related products
     - Related products cart
     - Empty cart
     - Search
     - Empty search

### Attribute Mapping

    Map Product attributes to Retail Rocket attributes
    e.g.: size, vendor, color, brand
    To map new attributes:
    Go to Admin Main menu -> Linets -> Retail Rocket - Product Attributes

## Specifications

 - ViewModels
	- Linets\RetailRocket\ViewModel\Datalayer\Product
	- Linets\RetailRocket\ViewModel\Datalayer\Category
	- Linets\RetailRocket\ViewModel\Datalayer\Search
	- Linets\RetailRocket\ViewModel\Datalayer\Cart
	- Linets\RetailRocket\ViewModel\Configuration
 - Product Builder
   - \Linets\RetailRocket\Model\Builder\Request\Configurable\ProductConfigurableBuilder
   - \Linets\RetailRocket\Model\Builder\Request\Simple\ProductSimpleBuilder




