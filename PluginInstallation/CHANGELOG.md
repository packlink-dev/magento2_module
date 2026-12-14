# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/en/1.0.0/).

## [1.6.0](https://github.com/packlink-dev/magento2_module/compare/v1.5.6...1.6.0)
### Changed
- Packlink PRO requires multi-factor authentication, so an account can only be created on Packlink PRO. Choosing a country in the "Register me" window now opens the Packlink PRO registration page in a new tab, in the admin user's language, and the window says that the account is created on Packlink PRO
### Removed
- Removed the embedded registration form

## [1.5.6](https://github.com/packlink-dev/magento2_module/compare/v1.5.5...1.5.6)
### Changed
- Rebrand the module to the new Packlink PRO logo and Figtree font, with black delivery type icons and a black drop-off map pin at checkout

## [1.5.5](https://github.com/packlink-dev/magento2_module/compare/v1.5.4...1.5.5)
### Fixed
- Fixed tracking numbers being displayed as raw HTML on the admin order details page

## [1.5.4](https://github.com/packlink-dev/magento2_module/compare/v1.5.3...1.5.4)
### Fixed
- Fixed XSS sinks in the admin interface
- Added admin ACL checks to the module's controllers
- Stopped leaking API credentials and customer data in the debug export

## [1.5.3](https://github.com/packlink-dev/magento2_module/compare/v1.5.2...1.5.3)
### Changed
- Fixed an issue where an incorrect service ID was sent to the Packlink API
- Fix postal code for AE

## [1.5.2](https://github.com/packlink-dev/magento2_module/compare/v1.5.1...1.5.2)
### Changed
- Fix uninstallation

## [1.5.1](https://github.com/packlink-dev/magento2_module/compare/v1.5.0...1.5.1)
### Changed
- Fix the price display on the order details page

## [1.5.0](https://github.com/packlink-dev/magento2_module/compare/v1.4.3...1.5.0)
### Changed
- Add Cash On Delivery feature

## [1.4.3](https://github.com/packlink-dev/magento2_module/compare/v1.4.2...1.4.3)
### Changed
- Remove customs section from configuration

## [1.4.2](https://github.com/packlink-dev/magento2_module/compare/v1.4.1...1.4.2)
### Changed
- Modify displaying services at checkout
- Update core to the latest version 3.6.5

## [1.4.1](https://github.com/packlink-dev/magento2_module/compare/v1.4.0...v1.4.1)
### Added
- Add security improvements
### Changed
- Update core to the latest version

## [v1.4.0](https://github.com/packlink-dev/magento2_module/compare/v1.3.8...v1.4.0) - 2025-03-27
### Added
- Support for the special services
- Manual refresh for shipping services
### Changed
- Updated to the latest Core version 3.5.0

## [1.3.7](https://github.com/packlink-dev/magento2_module/compare/v1.3.6...v1.3.8)
### Added
- Compatibility with Magento 2.4.7
### Fixed
- PacklinkPro zip generation 

## [1.3.7](https://github.com/packlink-dev/magento2_module/compare/v1.3.6...1.3.7)
### Added
- Compatibility with Magento 2.4.7

## [1.3.6](https://github.com/packlink-dev/magento2_module/compare/v1.3.5...1.3.6)
### Changed
- Update core to the latest version

## [1.3.5](https://github.com/packlink-dev/magento2_module/compare/v1.3.4...1.3.5)
### Changed
- Updated link to order draft on Packlink

## [1.3.4](https://github.com/packlink-dev/magento2_module/compare/v1.3.3...1.3.4)
### Changed
- Fixed Zip Archive opening for PHP8.1 and updated to the latest Core version regarding new webhook event

## [1.3.3](https://github.com/packlink-dev/magento2_module/compare/v1.3.2...1.3.3)
### Added
- Added carrier logos for Colis Prive and Shop2Shop shipping services.

## [1.3.2](https://github.com/packlink-dev/magento2_module/compare/v1.3.1...1.3.2)
### Changed
- Updated to the latest Core changes regarding changing the value of the marketing calls flag.

## [1.3.1](https://github.com/packlink-dev/magento2_module/compare/v1.3.0...1.3.1)
### Changed
- Updated to the new shipping statuses and sending custom shipment reference to the Packlink API.

## [1.3.0](https://github.com/packlink-dev/magento2_module/compare/v1.2.0...1.3.0)
### Changed
- Updated to the module white-label changes.
- Updated to the multi-currency changes.

## [1.2.0](https://github.com/packlink-dev/magento2_module/compare/v1.1.7...1.2.0)
### Changed
- Applied the new module design.
- Changed pricing policies management.

## [1.1.7](https://github.com/packlink-dev/magento2_module/compare/v1.1.6...v1.1.7)
### Changed
- Fix translations in admin section and storefront.

## [1.1.6](https://github.com/packlink-dev/magento2_module/compare/v1.1.5...v1.1.6)
### Added
- Compatibility with Magento 2.4.

## [1.1.5](https://github.com/packlink-dev/magento2_module/compare/v1.1.4...v1.1.5)
### Added
- Add task runner wakeup on the order overview page.
- Add third address line when creating order shipment draft.

## [1.1.4](https://github.com/packlink-dev/magento2_module/compare/v1.1.3...v1.1.4)
### Added
- Added Hungary to the list of supported countries.

## [1.1.3](https://github.com/packlink-dev/magento2_module/compare/v1.1.2...v1.1.3)
### Added
- Added "Send with Packlink" button on order overview page. 

### Changed
- Fix event name for sales order event. 

## [1.1.2](https://github.com/packlink-dev/magento2_module/compare/v1.1.1...v1.1.2)
### Changed
- Fix issue with parcel price calculation.

## [1.1.1](https://github.com/packlink-dev/magento2_module/compare/v1.1.0...v1.1.1)
### Changed
- Enable multi-store support in such a way that the same carriers are displayed across all stores, not just in default one.
- Fix package cost calculation
- Sever-side validation when drop-off is selected before placing the order.

## [1.1.0](https://github.com/packlink-dev/magento2_module/compare/v1.0.1...v1.1.0)
### Changed
- Updated to the latest Packlink Integration Core v2.0.0. The most important changes:
  * Update interval for shipment details is optimized. Now, the data for active shipments will be updated once a day.
  * Optimized code
  * Added a background task for cleaning up the task runner queue for completed tasks.
- Fixed problem with bulk label print on some servers
- Display better progress status for creating a draft shipment

### Added
- Added CSRF checks for webhooks endpoints
- Added more supported countries for Packlink accounts and shipments.

## [1.0.1](https://github.com/packlink-dev/magento2_module/compare/v1.0.0...v1.0.1)
### Changed
- Shipment data update interval.
- Fixed bugs in base repository discovered by the new test suite. 

### Added
- Option to select destination countries for shipping service.
- Lower bound greater than zero for price and weight range pricing policy.

## [1.0.0](https://github.com/packlink-dev/magento2_module/compare/v1.0.0...v1.0.0-BETA-1)
### Added
- JSON serializer

### Changed
- Updated to latest CORE

## [1.0.0-BETA-1](https://github.com/packlink-dev/magento2_module/compare/v1.0.0-BETA-1...v1.0.0-BETA)
### Added
- Implemented CR-12: Auto-test and auto-configuration
- Updated to latest core with some bugfixes

## [1.0.0-BETA](https://github.com/packlink-dev/magento2_module/compare/v1.0.0-BETA...dev)
- First release of module.
