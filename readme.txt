=== Connector for Gravity Forms and MailPoet ===
Contributors: gravitywp
Tags: gravity forms, mailpoet, newsletter, integration, connector
Requires at least: 5.0
Tested up to: 6.8
Stable tag: 1.0.2
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Integrate Gravity Forms with MailPoet to easily subscribe users to your MailPoet newsletters upon form submission.

== Description ==

The Connector for Gravity Forms and MailPoet plugin allows you to seamlessly integrate your Gravity Forms with the MailPoet newsletter service. This plugin provides an easy way to add subscribers to your MailPoet lists when they submit a form on your WordPress website.

For more details, visit the [Connector for Gravity Forms and MailPoet Add-On](https://gravitywp.com/add-on/connector-for-gravityforms-and-mailpoet/) page on our website.

= Features =
* Map Gravity Form fields to MailPoet subscriber fields.
* Automatically subscribe users to one or more MailPoet lists upon form submission.
* Optionally update existing subscribers' details.
* Conditional logic support to control when subscriptions are added.

== About GravityWP ==

GravityWP is a third party that develops high-quality addons for Gravity Forms. We provide additional tools that can be used to build full-blown web applications.

- **Advanced Merge Tags**: Unlock deeper customization by creating dynamic merge tags that allow you to pull in and display specific data from other form entries.
- **JWT Prefill**: Securely prefill your forms with user data using JSON Web Tokens (JWT), making form submissions smoother and more user-friendly, especially for logged-in users.
- **List Number Format**: Easily format numbers and currencies in list fields, perfect for handling prices, quantities, or any numeric data directly in Gravity Forms.
- **List Dropdown**: Convert list field columns into dropdown selections, giving users structured and predefined options when filling out your forms.
- **Advanced Number Field**: Add powerful number fields to your forms with advanced formatting options, including currency, decimal places, and validation for more precise data handling.
- And many more...

Discover our full range of powerful [Add-ons for Gravity Forms](https://gravitywp.com/add-ons/).

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/connector-for-gravityforms-mailpoet/` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Create or edit a form and add a MailPoet feed to start collecting subscribers.

== Frequently Asked Questions ==

= Does this plugin require Gravity Forms? =

Yes, you must have Gravity Forms installed and activated to use this plugin.

= Does this plugin work with the free version of MailPoet? =

Yes, it works with both the free and premium versions of MailPoet.

= Which fields from my Gravity Forms can I map to MailPoet? =

You can map most Gravity Forms fields to default MailPoet fields using the field mapping settings in the feed configuration.

= How do I set up conditional logic for subscriptions? =

When configuring your MailPoet feed within a form, you can set conditions under the 'Condition' section to control when the feed is processed.

== Screenshots ==

1. Feed Settings - Configure your MailPoet feeds within the form editor.
2. Field Mapping - Easily map form fields to MailPoet subscriber fields.
3. Conditional Logic - Set conditions for when subscriptions should occur.

== Changelog ==

= 1.0.3 =
- Fixed: the MailPoet Lists column in the feed list was always empty.
- Added: warning in the feed settings when MailPoet has required custom fields, because these can prevent subscribers from being added.
- Added: entry note when a subscriber is added to MailPoet, or when MailPoet returns an error.

= 1.0.2 =
- Added specific capabilities to support the Members plugin.

= 1.0.1 =
* Visual improvements.

= 1.0 =
* Initial release.