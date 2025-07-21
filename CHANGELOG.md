# CHANGELOG Module Linets RetailRocket

## 1.2.1
    - refactor(retailrocket): remove inline tracking script
    - Removed the embedded Retail Rocket tracking script from the `head.phtml` template to streamline the codebase.

## 1.2.0
    - Update module to comply with new retail rocket markup code 

## 1.1.8
    - Fix attribute (type=price) value parsing

## 1.1.7
    - Fix product view was not being registered because method call was made outside the definition

## 1.1.6
    - Fix price attributes display

## 1.1.5
    - Autopush products to retail rocket now depends on config

## 1.1.4
    - Product ID has been fixed from string to int.
## 1.1.3
    - A new method of validation for product availability based on quantity has been added.
    - A fallback has been implemented for configurable products to set the price when products are out of stock.
## 1.1.2
    - The CLI store ID parameter is now required.
    - The version in the module and composer files has been corrected and set accurately.
## 1.1.1
    - Extensibility has been improved regarding product builder creation by product type.
    This means you can now set a custom class for a specific product type.
## 1.1.0
    - Added new functionality through a CLI command to send product details
      to the Retail Rocket API based on the Store ID.
    - Created a change log table to store and update products on the 
      Retail Rocket API.
    - Implemented a capture event for changes or creations of products.
    - Scheduled a cron job task to update products with new modifications for 
      updating on the Retail Rocket API.
    - Added a logger to record request and response details from products sent 
      to the Retail Rocket API.
## 1.0.2
    - Fix similar products and related products ids
    Added CHANGELOG.md
## 1.0.1
    - Update Readme.md with most recent functionalities
## 1.0.0
    - Module creation, visit README.md to review full functionalities list
