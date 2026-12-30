=== DiscoSave Stacked Discount Calculator ===
Contributors: discosave
Tags: discount, calculator, percentage, sale, block
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show shoppers what they really pay when one discount comes off after another, such as 20% off a sale and then 10% off with a code.

== Description ==

20% off and then an extra 10% off isn't 30% off. It's 28%, because the second discount comes off the lower price.

This plugin adds a small calculator to a page or post. Your visitor types the full price and the two discounts, and it tells them:

* what they pay
* how much they save
* the real percentage off, once both discounts are counted

It suits shops that run a sale and a code at the same time, and blogs that write about sales, student discounts or saving money.

= Using it =

Add the **Stacked Discount Calculator** block, or put `[discosave_discount_calculator]` where you want it. You can change the heading, the currency sign and the numbers it starts with, and ask for a delivery cost as well.

= Light and private =

It has no settings page and saves nothing in your database. It doesn't use cookies, collect anything about your visitors or contact any other website. The script and the styles only load on pages that have the calculator.

= Who makes it =

It's made by [DiscoSave](https://discosave.com/uk), which lists checked discount codes and deals for UK shops. Not every shop lets you use two discounts at once, so we also wrote a guide on [how to combine discounts](https://discosave.com/uk/guides/how-to-combine-discounts).

== Installation ==

1. In your dashboard, go to Plugins, then Add New Plugin, and search for "DiscoSave Stacked Discount Calculator".
2. Press Install Now, then Activate.
3. Edit a page or post and add the Stacked Discount Calculator block.

== Frequently Asked Questions ==

= Why isn't 20% plus 10% the same as 30%? =

The first discount takes $100 down to $80. The extra 10% then comes off the $80, not the $100, so it's worth $8. You pay $72, which is 28% off.

= Does the order of the discounts matter? =

No. 20% then 10% comes to the same price as 10% then 20%.

= Can I use it without the block editor? =

Yes, with the shortcode. All of these are optional:

`[discosave_discount_calculator title="Work out your price" currency="£" price="50" first="25" second="15" delivery="yes"]`

= Which currency does it use? =

Your shop's own if you have WooCommerce. If not, it picks one from your site's language, and you can change it.

= Does it change prices in my shop? =

No. It only does the sums for the person looking at the page.

== Screenshots ==

1. The calculator on a page.
2. Its settings in the editor.

== Changelog ==

= 1.0.0 =
* First version.
