=== Registry - Gift Registry for WooCommerce ===
Contributors: motylanogha
Tags: woocommerce, gift registry, wishlist, wedding, baby shower
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Requires Plugins: woocommerce
Stable tag: 1.1.13
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Let customers create shareable gift registries for weddings, baby showers and events, with purchase tracking so guests never double-buy.

== Description ==

Registry adds gift registries to your WooCommerce store. A logged-in customer creates a named registry for an event (wedding, baby shower, birthday, housewarming or other), picks the products they want from the shop, and gets a shareable link to send to friends and family.

Guests open that link, see which items are still needed, and buy a gift. Purchased quantities are counted from real WooCommerce orders, so anything already bought is marked as fully purchased and two people don't buy the same thing twice.

Source and issue tracker live on GitHub: [github.com/wppoland/registry](https://github.com/wppoland/registry)

= Documentation and links =

* **Documentation**: [plogins.com/registry/docs/](https://plogins.com/registry/docs/)
* **Plugin page**: [plogins.com/registry/](https://plogins.com/registry/)
* **Source code**: [github.com/wppoland/registry](https://github.com/wppoland/registry)
* **Bug reports and feature requests**: [github.com/wppoland/registry/issues](https://github.com/wppoland/registry/issues)
* **Discussions and questions**: [github.com/wppoland/registry/discussions](https://github.com/wppoland/registry/discussions)


= Features =

* Customers create and manage their registries under My Account > Gift Registries.
* Each registry has an event type (wedding, baby shower, birthday, housewarming, other) and an event date.
* An "Add to gift registry" control on single product pages, with a per-item desired quantity.
* A public, read-only registry page on its own permalink, made for sharing.
* Purchased quantities are read back from paid WooCommerce orders, so remaining counts stay current without manual updates.
* Optional direct purchase from the shared page; with it off, guests are sent to the product page instead.
* Every action checks registry ownership, so one customer can never edit another's registry.
* On WordPress 6.9 and later, registries are exposed to the Abilities API, so an AI assistant in your admin can report what is still unbought. Reading only; it cannot change what is on a list.

Reporting a security issue: email security@wppoland.com, and under our [coordinated disclosure policy](https://plogins.com/security/) we acknowledge reports within 72 hours, assess within 5 working days, and aim to patch or withdraw a confirmed critical issue within 7 days. Security updates are provided for 5 years from the release of each major version.

== Registry Pro ==

Registry Pro is a separate paid plugin that extends Registry.

Included in Registry:

* Registries in My Account
* Event type and date
* Add from product pages
* Shareable page
* Purchase tracking

Registry Pro adds:

* Owner notifications
* Registry co-owners
* Registry themes
* Thank-you tracking

The free edition is not a trial and its features stay available without a time limit.

* **Registry Pro** - [plogins.com/registry-pro/](https://plogins.com/registry-pro/)
* **Compare editions and pricing** - [plogins.com/registry-pro/pricing/](https://plogins.com/registry-pro/pricing/)
* **PRO documentation** - [plogins.com/registry-pro/docs/](https://plogins.com/registry-pro/docs/)

== Installation ==

1. Upload the plugin to `/wp-content/plugins/registry`, or install via Plugins > Add New.
2. Activate it. WooCommerce must be installed and active.
3. Registries are on by default. Visit WooCommerce > Gift Registries to turn them off or to choose whether guests can buy directly from the shared page.

== Frequently Asked Questions ==

= Does it require WooCommerce? =

Yes. WooCommerce must be installed and active.

= Who can create a registry? =

Any logged-in customer, from the My Account > Gift Registries area.

= How does purchase tracking work? =

When a gift is bought through a registry, the registry it belongs to is stored on the order line item. When that order reaches processing or completed, the quantity is added to the registry's purchased count, and the public page subtracts it from what's still needed. Each order is only counted once.

= Can guests buy directly from the shared page? =

Yes, if "Allow direct purchase" is enabled in the settings. Otherwise the buy button sends guests to the product page. Gifts that need options picked first, such as a variable product with a size or colour, always open the product page so the guest can choose; the registry is remembered while they do, so the gift still counts.

= Do guests need an account to view a shared registry? =

No. The public registry page is read-only for anyone with the link; only creating and editing registries requires a logged-in customer.


= Does this plugin work on WordPress Multisite? =

Yes. This plugin is compatible with WordPress Multisite. Network activate it or activate it on individual sites; each site keeps its own settings and data.

== Screenshots ==

1. On the storefront.
2. Settings in the WordPress admin.
3. On a mobile device.
== External Services ==

Registry does not connect to any external service. It makes no outbound network requests and sends no data off your site. Registries are stored in WordPress as a `gift_registry` custom post type with `_registry_*` post meta (event type, event date, chosen items and purchased counts), and the plugin's settings live in the `registry_settings` and `registry_db_version` options. Purchase tracking reads from your own WooCommerce orders and records `_registry_id`, `_registry_purchased` and `_registry_counted` on the relevant order line items; everything stays in your database.

== Translations ==

Registry is fully translatable and ships the `plogins-registry.pot` template. Translations are delivered by WordPress.org language packs from translate.wordpress.org, which is where Polish, German and Spanish are being contributed; the package itself carries no compiled translation files.

== Changelog ==

= 1.1.13 =
* Security (medium): every shared registry, with its event date and wish list, was listed in the public WordPress sitemap and could be indexed by search engines, so anyone could find registries meant to be shared by link only. Registries are now left out of the sitemap and marked noindex.
* Security (low): a shopper could credit a purchase to a registry that does not list that product, or to an unpublished registry, adding stray entries to its purchase counts. Only gifts on a published registry's list are credited now.

= 1.1.12 =
* Security (low): a cancelled, refunded, failed or deleted order kept its gifts marked as purchased, so anyone able to place an unpaid order (for example with Cash on Delivery) could make a shared registry show gifts as bought. Such orders now give the quantities back.

= 1.1.11 =
* The Registry Pro list in this readme matches what Registry Pro ships: several registries per customer already work in this free plugin, and Pro adds co-owners, not shared payments.

= 1.1.10 =
* Add to registry works on variable products: the control now sits under the cart form instead of inside it, so it no longer submits the cart form ("Please choose product options").
* A confirmation notice shows after a product is added to a registry, and an error notice when it cannot be added.
* The example share link on the settings screen uses the real address, /gift-registry/.

= 1.1.9 =
* Plugins list shows a shortcut to the settings screen.

= 1.1.8 =
* Fixed: deleting the plugin on a multisite network now removes its settings from every site, not only the main one.

= 1.1.7 =
* Security (low): gift registries can be edited and deleted only by shop managers and administrators, not by every Editor or Author on the site.

= 1.1.6 =
* The read-only abilities are now flagged read-only where the Abilities API looks for it (meta.annotations), so they are called with GET as the API expects; GET used to return 405 and only POST worked.

= 1.1.5 =
* Display name drops the "Plogins " prefix; the slug, text domain and option keys are unchanged.

= 1.1.4 =
* Fixed: arrow glyphs in the admin menu paths, and in the strings handed to translators. An arrow inside a translatable string makes the glyph every translator's problem and changes the layout in any locale that drops it.

= 1.1.3 =
* The readme still said the plugin was tested up to WordPress 7.0. WordPress 7.1 is current, and a plugin whose readme names an older version is hidden from the plugin directory's search results.

= 1.1.2 =
* Registry Pro could never start. Registry finished loading without announcing it, so the paid add-on sat waiting for a signal that was never sent and none of its features (owner notifications, multiple registries per customer, group gifting) ever appeared. Registry now announces the end of its own boot, which is what Registry Pro listens for.
* The translation template was regenerated. It still named an older version of the plugin and pointed at source lines that had since moved, which is what translation tools read to show a string in context.

= 1.1.1 =
* Renamed to Registry - Gift Registry for WooCommerce so the name leads with the brand rather than a generic word, which is what the WordPress.org plugin review team asks for. The plugin slug is unchanged.

= 1.1.0 =
* An AI assistant working in your wp-admin can now read gift registries for you, through the WordPress Abilities API (WordPress 6.9 and later). Ask what is still unbought on a registry and the answer comes from the real list: what was wanted, how many guests have already bought, and how many are still needed.
* Reading only. Nothing an assistant can call adds an item, changes a wanted quantity or removes anything, and registries are identified by customer id rather than by name or email. Only shop managers can use these, and on WordPress 6.8 and earlier nothing changes.

= 1.0.5 =
* Gifts with options, such as a variable product with a size or colour, now show "Choose options" and open the product page, instead of a "Buy this gift" button that added nothing to the cart.
* The registry is remembered while the guest picks those options, so the gift is counted as bought once the order is paid.

= 1.0.3 =
* Fixed low-contrast admin headings under an OS dark-mode preference.

= 1.0.2 =
* Added bundled Polish, German and Spanish translations for the plugin interface.

= 1.0.1 =
* First stable release.

= 0.1.4 =
* `registry/purchase_recorded` and `registry/thankyou_purchase` actions after paid registry gifts are counted.
* `registry/theme`, `registry/theme_vars` filters and `registry/public_hero` action for PRO registry themes.

= 0.1.3 =
* Add registry/can_manage, registry/can_delete, registry/user_registries and registry/is_owner filters for shared registries.
* Add registry/account/single_registry action, registry/account/notices filter and _registry_contributors meta helper for co-owned lists.

= 0.1.2 =
* Add registry/max_registries_limit filter.
* Add registry limit checks and notices in My Account.

= 0.1.0 =
* Initial release.

== Upgrade Notice ==

= 1.1.13 =
Security release. Default installations were exposed: shared registries appeared in the public sitemap. Update, nothing else to do.

= 1.1.12 =
Security release. Default installations were exposed only when a payment method that marks unpaid orders as processing, such as Cash on Delivery, is enabled. Update, nothing else to do.

= 1.1.7 =
Security release. Default installations are not exposed; only sites that give other users the Editor or Author role. Update, nothing else to do.
