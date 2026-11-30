# Project State

## Current milestone

- **M1 — Single product page and AJAX Add to Cart: implemented.**
- **M2 — Global cart drawer: implemented.**
- **M3 — Native Cart page: implemented.**
- **M4 — Checkout page and Cash on Delivery: implemented.**
- M5 remains pending. Do not begin another milestone until requested.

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
- `src/tailwind.css` and generated `css/tailwind.css` — checkout columns, form controls, order summary, payment, terms, and submit button styling.

## Verification

- `npm run lint:js -- --no-fix` — passed.
- `npm run build:css` — passed; Tailwind generated `css/tailwind.css`.
- `git diff --check` — passed.
- PHP syntax checks and live WordPress/WooCommerce/browser interaction could not run because this environment has no PHP executable or connected runtime. Checkout field validation, guest order creation, COD unpaid status, shipping/tax calculation, terms acceptance, payment notifications, and responsive behavior remain to be verified on the site.

## Known limits and next steps

- Verify M1 through M4 on the live store, including variation and cart synchronization, shipping calculations, coupon handling, guest checkout, required-field errors, COD payment selection, terms acceptance, resulting unpaid order status, and customer/admin emails. Confirm the assigned WordPress Checkout page contains `[woocommerce_checkout]`, the Cart/Checkout pages are selected in WooCommerce settings, COD is enabled, and a Serbia shipping zone is configured.
- **M5 — Order confirmation and end-to-end testing** is the next milestone.
