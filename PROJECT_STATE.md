# Project State

## Current milestone

- **M1 — Single product page and AJAX Add to Cart: implemented.**
- **M2 — Global cart drawer: implemented.**
- **M3 — Native Cart page: implemented.**
- **M4 — Checkout page and Cash on Delivery: implemented.**
- **M5 — Order confirmation presentation: implemented.** Live end-to-end and notification verification remains pending because the local WordPress runtime is unavailable in this environment.

## Architecture and implementation

- WooCommerce is the source of truth for products, variation values, availability, prices, cart items, sessions, and totals. The theme drawer renders current `WC()->cart` data and calls native cart methods for changes.
- `woocommerce/single-product.php` renders the shared product details. `template-parts/product-detail.php` presents visual color swatches and size buttons backed by WooCommerce's native variable product form.
- `js/product-detail.js` synchronizes swatches with WooCommerce variation selects; updates price, availability, and product image from variation events; submits product ID, variation ID, attributes, and quantity to AJAX; applies fragments; updates the header count; and emits `fishing-store:added-to-cart` on success.
- `inc/cart.php` handles M1 add-to-cart and M2 drawer operations. The add endpoint validates a nonce, product visibility, variation ownership and selected attributes, quantity limits, then delegates final stock/purchasability checks to `WC()->cart->add_to_cart()`.
- `fishing_store_cart_drawer_contents_html()` renders WooCommerce cart items, thumbnails, formatted selected variation data, item quantities, item subtotals, and an empty-cart state. It uses WooCommerce formatted cart data and pricing APIs.
- `fishing_store_cart_drawer_html()` renders the global drawer shell, cart count, subtotal, loading/error messages, checkout/cart links, and continue-shopping action. `fishing_store_render_cart_drawer()` attaches it globally to `wp_footer`.
- `fishing_store_cart_count_fragment()` refreshes both `#fishing-store-cart-count` and `#fishing-store-cart-drawer` through WooCommerce's fragment system.
- The `fishing_store_cart_drawer` authenticated and guest AJAX endpoint verifies a dedicated nonce, validates the cart item key and quantity against server-side product limits, and uses `WC()->cart->set_quantity()` / `remove_cart_item()`. It returns refreshed WooCommerce fragments, count, and cart hash.
- `js/cart-drawer.js` opens the drawer from the header cart link or `fishing-store:added-to-cart`; sends quantity/removal changes to the drawer endpoint; applies returned fragments while preserving the open state; updates count; and manages overlay transitions, body scroll lock, Escape support, focus trapping/restoration, and live loading/error feedback.
- The header cart link retains the native cart URL as a no-JavaScript fallback and declares its dialog relationship.
- `inc/template-functions.php` maps the supported Serbian color values: Bela `#ECE9ED`, Crna `#171617`, Roza `#E999B6`, Siva `#C7C5C7`, and Maslinasta `#454029`.
- The classic `[woocommerce_cart]` shortcode uses the theme's `woocommerce/cart/cart.php` override (based on installed WooCommerce 11.3.0) for the responsive two-column cart and the native `woocommerce/cart/cart-empty.php` override for its empty state. The core cart form, nonce, coupon/update actions, cart item hooks/filters, and cart collaterals hooks remain in place.
- Cart items and variation display use WooCommerce cart data and `wc_get_formatted_cart_item_data()`. Quantity inputs keep the native `cart[<item-key>][qty]` names and WooCommerce quantity helper. Shipping, subtotal, taxes, totals, and checkout action remain in the unmodified native cart totals template.
- The classic `[woocommerce_checkout]` shortcode uses `woocommerce/checkout/form-checkout.php` to render customer fields and the native live order review in a responsive two-column layout. Native checkout hooks, form fields, AJAX review target, checkout URL, and checkout processing remain active.
- `inc/checkout.php` keeps guest checkout available, defaults empty billing/shipping country values to Serbia (`RS`), limits storefront allowed countries to Serbia, localizes native billing/shipping/order fields, and exposes only WooCommerce's native `cod` gateway on the storefront. It changes the `cod` gateway title/description and native order button text using WooCommerce filters.
- `woocommerce/checkout/form-billing.php` and `form-shipping.php` retain native checkout field rendering/hooks with Serbian section titles. `woocommerce/checkout/review-order.php` is the installed WooCommerce 11.2.2 template with Serbian product/subtotal/total headings; cart item names, variation data, quantities, shipping methods, taxes, fees, totals, and review hooks remain WooCommerce generated.
- Cash on Delivery order status/payment handling is not overridden. WooCommerce's native COD gateway creates unpaid COD orders and handles standard validation and order processing.
- The order-received shortcode continues to validate the order ID against the supplied WooCommerce order key and runs WooCommerce's known-customer and guest email-verification checks before loading the thank-you template. Theme confirmation templates do not retrieve orders independently.
- `woocommerce/checkout/thankyou.php` preserves failed-order handling, `woocommerce_before_thankyou`, payment-specific and general `woocommerce_thankyou` actions. It displays the confirmation, order number/date, total, payment method, COD amount due to the courier, payment instruction, and a continue-shopping link.
- `woocommerce/checkout/order-received.php` provides a Serbian success or generic unavailable message without exposing order details when WooCommerce passes no authorized order.
- The standard `woocommerce_thankyou` action continues to render the order details table. `woocommerce/order/order-details.php` preserves order item hooks, variation metadata, quantities, purchase notes, totals and action rows while localizing standard total labels. `woocommerce/order/order-details-customer.php` preserves WooCommerce's customer-detail visibility check and displays billing/shipping details only on the authorized order view.
- `woocommerce/checkout/form-verify-email.php` preserves WooCommerce's verification field names, action URL and nonce while localizing the guest verification form.
- No email templates, order creation code, payment status logic, or notification hooks were replaced. WooCommerce's native customer/admin notification behavior remains responsible for sending order email.

## Data flow and integration

1. WooCommerce supplies the native product variation form; M1 submits its chosen attributes/variation/quantity to the native cart API through a nonce-protected AJAX action.
2. The add endpoint responds with WooCommerce fragments and count. The product script updates the header and drawer fragments, then emits `fishing-store:added-to-cart`; the drawer opens.
3. The drawer displays only current cart data rendered from `WC()->cart`.
4. Quantity or remove actions post a cart item key and operation to the drawer AJAX endpoint. No client prices or totals are sent.
5. The server updates WooCommerce's cart, recalculates totals, then returns refreshed drawer/count fragments and cart hash.

There is no JavaScript cart copy, localStorage cart, custom session store, or custom order data.

## Required configuration and dependencies

- WooCommerce must be active, with variable product attributes and variations configured in WooCommerce.
- Configure the native WooCommerce Cart and Checkout pages for the drawer actions.
- Configure a Serbia shipping zone and its shipping methods in WooCommerce. Enable the native Cash on Delivery (`cod`) gateway in WooCommerce → Settings → Payments; the theme intentionally does not create or enable gateways.
- The theme allows guest checkout through WooCommerce's registration-required filter. COD is the only storefront payment method exposed for this Serbia-only launch.
- Tailwind CSS is compiled using `npm run build:css` from `src/tailwind.css` to `css/tailwind.css`.

## M2 files and responsibilities

- `inc/cart.php` — cart count and drawer fragments, server-rendered drawer/cart rows, and secure AJAX quantity/removal action.
- `js/cart-drawer.js` — global drawer interactions, request handling, fragment reconciliation, and accessibility behavior.
- `functions.php` — globally enqueues/localizes the drawer script with AJAX URL and nonce.
- `header.php` — cart trigger references the global dialog and keeps native cart URL fallback.
- `src/tailwind.css` and generated `css/tailwind.css` — drawer/body-scroll styles.
- `js/product-detail.js` — existing add-to-cart integration triggers the drawer event after success.
- `woocommerce/cart/cart.php` — WooCommerce 11.3.0 classic cart template override with responsive item table and desktop summary column.
- `woocommerce/cart/cart-empty.php` — empty cart state with WooCommerce notices/action and Serbian continue-shopping link.
- `src/tailwind.css` and generated `css/tailwind.css` — cart row, quantity, collaterals, shipping, and button styles.
- `inc/checkout.php` — Serbia storefront country defaults, guest checkout, Serbian native checkout field labels, COD-only gateway filtering/copy, and order button text.
- `woocommerce/checkout/form-checkout.php` — installed WooCommerce 9.4.0 classic checkout layout override; retains core hooks and order-review integration.
- `woocommerce/checkout/form-billing.php` — native billing fields and optional account flow with Serbian section copy.
- `woocommerce/checkout/form-shipping.php` — native shipping fields and order notes with Serbian copy.
- `woocommerce/checkout/review-order.php` — installed WooCommerce 11.2.2 native cart review/totals template with Serbian headings.
- `woocommerce/checkout/thankyou.php` — installed WooCommerce 11.2.0 thank-you template override with Serbian order summary and preserved thank-you hooks.
- `woocommerce/checkout/order-received.php` — safe Serbian received/unavailable message.
- `woocommerce/checkout/form-verify-email.php` — Serbian guest email verification while preserving the WooCommerce nonce and submitted field contract.
- `woocommerce/order/order-details.php` — installed WooCommerce 10.9.0 order item/totals template override; keeps native item meta and hooks.
- `woocommerce/order/order-details-customer.php` — installed WooCommerce 8.7.0 authorized customer address details with Serbian headings.
- `src/tailwind.css` and generated `css/tailwind.css` — checkout columns, form controls, order summary, payment, terms, and submit button styling.
- `src/tailwind.css` and generated `css/tailwind.css` — order confirmation, order totals, variation metadata, and delivery detail styling.

## Verification

- `npm run lint:js -- --no-fix` — passed.
- `npm run build:css` — passed; Tailwind generated `css/tailwind.css`.
- `git diff --check` — passed.
- PHP syntax checks could not run because no Linux PHP executable is available; the Local Windows PHP executable also cannot run through this WSL session. The local host `fishing-store.local` does not resolve here, so no browser or WordPress/WooCommerce workflow could be exercised.
- Source inspection confirmed that WooCommerce's order-key and guest email-verification checks precede the theme confirmation templates and that native thank-you/email hooks remain connected. This is not a live purchase or email-delivery test.
- Still required on the local site: execute the full product-to-COD order workflow, verify authorized order details and COD unpaid status in Admin, confirm customer/admin emails, and exercise invalid order keys, failed checkout/order states, guest email verification, and responsive layouts.

## Known limits and next steps

- Run the pending M1–M5 end-to-end tests on the reachable Local WordPress site. Confirm Cart/Checkout page assignments, `[woocommerce_cart]` and `[woocommerce_checkout]` shortcodes, COD enablement, and a Serbia shipping zone first; then verify cart persistence, guest checkout, COD order status/details, protected order-received access, and customer/admin email delivery.
