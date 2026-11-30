# Project State

## Current milestone

- **M1 — Single product page and AJAX Add to Cart: implemented.**
- **M2 — Global cart drawer: implemented.**
- **M3 — Native Cart page: implemented.**
- **M4 — Checkout page and Cash on Delivery: implemented.**
- **M5 — Order confirmation presentation: implemented.** Live end-to-end and notification verification remains pending because the local WordPress runtime is unavailable in this environment.
- **Checkout UI refinement: implemented.** The checkout route now forces the documented classic WooCommerce shortcode so theme checkout overrides and Tailwind styles are used even if the saved page content contains the Checkout Block. The classic checkout uses paired cards in a centered responsive layout. Live visual verification remains pending because the local WordPress runtime and browser are unavailable in this environment.
- **Dedicated “Klupske majice” page: implemented.** The `page-klupske-majice.php` slug template presents temporary local apparel imagery, four printing option cards, and a secure inquiry form. Live rendering, validation, upload, and mail delivery remain pending because the local WordPress runtime is unavailable.

## Architecture and implementation

- WooCommerce is the source of truth for products, variation values, availability, prices, cart items, sessions, and totals. The theme drawer renders current `WC()->cart` data and calls native cart methods for changes.
- `woocommerce/single-product.php` renders the shared product details. `template-parts/product-detail.php` presents visual color swatches and size buttons backed by WooCommerce's native variable product form.
- `js/product-detail.js` synchronizes swatches with WooCommerce variation selects; updates price, availability, and product image from variation events; submits product ID, variation ID, attributes, and quantity to AJAX; applies fragments; updates the header count; and emits `fishing-store:added-to-cart` on success.
- `inc/cart.php` handles M1 add-to-cart and M2 drawer operations. The add endpoint validates a nonce, product visibility, variation ownership and selected attributes, quantity limits, then delegates final stock/purchasability checks to `WC()->cart->add_to_cart()`.
- `fishing_store_cart_drawer_contents_html()` renders WooCommerce cart items, thumbnails, formatted selected variation data, item quantities, item subtotals, and an empty-cart state. It uses WooCommerce formatted cart data and pricing APIs.
- `fishing_store_cart_drawer_html()` renders the global drawer shell, cart count, subtotal, loading/error messages, checkout/cart links, and continue-shopping action. `fishing_store_render_cart_drawer()` attaches it globally to `wp_footer`.
- `fishing_store_cart_count_fragment()` refreshes both `#fishing-store-cart-count` and `#fishing-store-cart-drawer` through WooCommerce's fragment system.
- The `fishing_store_cart_drawer` authenticated and guest AJAX endpoint verifies a dedicated nonce, validates the cart item key and quantity against server-side product limits, and uses `WC()->cart->set_quantity()` / `remove_cart_item()`. It returns refreshed WooCommerce fragments, count, and cart hash.
- On cart page requests the same endpoint also returns a server-rendered `[woocommerce_cart]` fragment. Cart quantity edits debounce for 400ms and serialize mutations by item key, replacing cart page, drawer, and header count from WooCommerce fragments when the latest queued mutation completes. Cart page removal uses this endpoint too.
- `js/cart-drawer.js` opens the drawer from the header cart link or `fishing-store:added-to-cart`; sends quantity/removal changes to the drawer endpoint; applies returned fragments while preserving the open state; updates count; and manages overlay transitions, body scroll lock, Escape support, focus trapping/restoration, and live loading/error feedback.
- The header cart link retains the native cart URL as a no-JavaScript fallback and declares its dialog relationship.
- `inc/template-functions.php` maps the supported Serbian color values: Bela `#ECE9ED`, Crna `#171617`, Roza `#E999B6`, Siva `#C7C5C7`, and Maslinasta `#454029`.
- The classic `[woocommerce_cart]` shortcode uses the theme's `woocommerce/cart/cart.php` override (based on installed WooCommerce 11.3.0) for the responsive two-column cart and the native `woocommerce/cart/cart-empty.php` override for its empty state. The native cart form, nonce, update fallback, cart item hooks/filters, and cart collaterals hooks remain in place; the coupon entry form is intentionally omitted from the cart UI.
- Cart page presentation uses a centered 1280px container with a padded product card and matching sticky totals card. Product thumbnails and item/variation/price/quantity details align left; the remove action aligns right. Product images use a 3:4 frame with the theme product background. WooCommerce supplies cart data and handles update/remove and totals behavior. The cart shipping template retains native rates and method inputs while omitting destination details and address/shipping calculator controls. Package headings display as “Dostava” on cart and checkout. The cart route skips Underscores and default WooCommerce styles to prevent conflicts with the Tailwind layout.
- `page.php` detects the Cart page and directly renders WooCommerce's classic `[woocommerce_cart]` shortcode, so a saved Cart Block does not bypass the theme template. Cart and checkout routes both omit the generic sidebar, which contains the search widget that had appeared below store content.
- `fishing_store_cart_translations()` in `inc/cart.php` localizes native WooCommerce cart interface strings when rendering the cart page.
- Cart items and variation display use WooCommerce cart data and `wc_get_formatted_cart_item_data()`. Quantity inputs keep the native `cart[<item-key>][qty]` names and WooCommerce quantity helper. Shipping, subtotal, taxes, totals, and checkout action remain in the unmodified native cart totals template.
- The classic `[woocommerce_checkout]` shortcode uses `woocommerce/checkout/form-checkout.php` to render customer fields and the native live order review in a responsive two-column layout. Native checkout hooks, form fields, AJAX review target, checkout URL, and checkout processing remain active. The order summary is sticky on desktop with spacing for the sticky theme header; mobile uses the same one-column document flow.
- `inc/checkout.php` keeps guest checkout available, defaults empty billing/shipping country values to Serbia (`RS`), limits storefront allowed countries to Serbia, localizes native billing/shipping/order fields, and exposes only WooCommerce's native `cod` gateway on the storefront. It changes the `cod` gateway title/description and native order button text using WooCommerce filters.
- `inc/checkout.php` labels checkout country, address, city, district, postcode, and phone fields in Serbian Latin while preserving WooCommerce's required/optional metadata. It disables the different-shipping-address selection so shipping uses the entered billing address, and removes the native coupon prompt only from checkout. The cart page omits its coupon entry form through its template.
- `inc/checkout.php` removes the native COD thank-you callback on the order-received endpoint to avoid its configured English instruction sentence. The custom thank-you summary retains the Serbian COD payment instruction and payment method label.
- `page-klupske-majice.php` is the `klupske-majice` page template. It uses the shared header/footer, local temporary apparel images, responsive 3:4 printing option cards, and a multipart inquiry form that posts to WordPress `admin-post.php`.
- `inc/club-inquiries.php` registers authenticated and guest `admin_post` handlers, verifies the form nonce, sanitizes scalar fields, validates required values and the selected printing option, checks optional JPG/PNG/WebP uploads by extension and image MIME, and sends the inquiry plus logo attachment to the site admin email with `wp_mail()`. The image is staged in a temporary file and deleted after mail handling. Short-lived transients carry sanitized values and Serbian error/success feedback through a one-time redirect reference; success is shown only after `wp_mail()` returns true.
- `js/club-inquiry.js` smoothly scrolls the hero CTA to the inquiry form and respects reduced-motion preferences. It is enqueued only on the dedicated page.
- `functions.php` skips the Underscores stylesheet on the dedicated page and enqueues the page-specific scroll helper; Tailwind remains the styling source.
- `js/checkout-localization.js` handles late client-side rendering on checkout: it localizes the WooCommerce Checkout Block's English field labels and headings when they are inserted or replaced, and removes the native coupon prompt if it is injected after initial page render. The classic shortcode continues using the server-side field labels in `inc/checkout.php`.
- `woocommerce/checkout/form-billing.php` and `form-shipping.php` retain native checkout field rendering/hooks with Serbian section titles. `woocommerce/checkout/review-order.php` is the installed WooCommerce 11.2.2 template with Serbian product/subtotal/total headings. Each live cart line shows its WooCommerce product image in a 3:4 frame, name, selected variation data, quantity, server-calculated unit price, and line subtotal. Shipping methods, taxes, fees, totals, and review hooks remain WooCommerce generated.
- `page.php` detects the checkout endpoint and directly renders `[woocommerce_checkout]` (when registered), without relying on the saved checkout page content. This ensures the classic template override remains active if the editor page contains a WooCommerce Checkout Block. It also omits the generic Underscores article/title/thumbnail wrapper, comments, and sidebar while loading the existing theme header.
- `footer.php` now loads `template-parts/site-footer.php` and performs the shared document close/`wp_footer()` call. This reuses the existing custom footer markup on generic pages, including checkout.
- `functions.php` omits the Underscores `style.css` and dequeues WooCommerce default styles on checkout so the Tailwind checkout layout controls the presentation. Tailwind remains enqueued normally.
- Checkout presentation: `woocommerce/checkout/form-checkout.php` constrains the form to 1280px, uses a single-column mobile layout and balanced two-column desktop layout, and wraps native delivery fields in a padded light card with a fine border, rounded corners, and subtle shadow matching the order summary. The order summary stays sticky on desktop.
- `woocommerce/checkout/form-billing.php` labels the billing/delivery section “Informacije za dostavu” while retaining the native WooCommerce field loop and billing form hooks. `src/tailwind.css` styles labels, optional/required indicators, consistent rounded inputs, placeholders, focus and invalid states, and checkout notices; generated output is `css/tailwind.css`.
- Cash on Delivery order status/payment handling is not overridden. WooCommerce's native COD gateway creates unpaid COD orders and handles standard validation and order processing.
- The order-received shortcode continues to validate the order ID against the supplied WooCommerce order key and runs WooCommerce's known-customer and guest email-verification checks before loading the thank-you template. Theme confirmation templates do not retrieve orders independently.
- `woocommerce/checkout/thankyou.php` preserves failed-order handling, `woocommerce_before_thankyou`, payment-specific and general `woocommerce_thankyou` actions. It displays the confirmation, order number/date, total, payment method, COD amount due to the courier, payment instruction, and a continue-shopping link.
- `woocommerce/order/order-details.php` localizes the payment method total row in the “Proizvodi i iznosi” card as “Način plaćanja”.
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
- Create a WordPress Page with slug `klupske-majice` to activate the dedicated page template. Inquiry mail is sent to the WordPress Administration Email Address; configure working WordPress mail delivery before launch.
- The theme allows guest checkout through WooCommerce's registration-required filter. COD is the only storefront payment method exposed for this Serbia-only launch.
- Tailwind CSS is compiled using `npm run build:css` from `src/tailwind.css` to `css/tailwind.css`.

## M2 files and responsibilities

- `inc/cart.php` — cart count and drawer fragments, server-rendered drawer/cart rows, and secure AJAX quantity/removal action.
- `js/cart-drawer.js` — global drawer interactions, request handling, fragment reconciliation, and accessibility behavior.
- `js/cart-drawer.js` — also owns cart page quantity debounce/queue, AJAX removal, pending/error feedback, synchronized fragment replacement, and checkout navigation guarding.
- `js/checkout-localization.js` — checkout-only observer for late WooCommerce block label rendering and coupon prompt removal; enqueued only on checkout from `functions.php`.
- `functions.php` — globally enqueues/localizes the drawer script with AJAX URL and nonce.
- `header.php` — cart trigger references the global dialog and keeps native cart URL fallback.
- `src/tailwind.css` and generated `css/tailwind.css` — drawer/body-scroll styles.
- `js/product-detail.js` — existing add-to-cart integration triggers the drawer event after success.
- `woocommerce/cart/cart.php` — WooCommerce 11.3.0 classic cart template override with responsive item table and desktop summary column.
- `woocommerce/cart/cart.php` — native cart form with centered responsive layout, product card, 3:4 thumbnails, sticky order summary, COD copy, and continue-shopping link.
- `woocommerce/cart/cart.php` — left-aligned thumbnail and product details, right-aligned remove action, and no coupon entry form.
- `woocommerce/cart/cart-shipping.php` — native shipping rate display without destination details or shipping address calculator; WooCommerce rate inputs remain functional.
- `woocommerce/cart/cart.php` — marks cart rows for AJAX targeting, adds live pending/error feedback, and retains the native update button as a no-JavaScript fallback.
- `woocommerce/cart/cart-empty.php` — empty cart state with WooCommerce notices/action and Serbian continue-shopping link.
- `src/tailwind.css` and generated `css/tailwind.css` — cart row, quantity, collaterals, shipping, and button styles.
- `src/tailwind.css` and generated `css/tailwind.css` — hides the fallback update button after cart JavaScript initializes and styles pending checkout navigation.
- `inc/checkout.php` — Serbia storefront country defaults, guest checkout, Serbian native checkout field labels, COD-only gateway filtering/copy, and order button text.
- `woocommerce/checkout/form-checkout.php` — installed WooCommerce 9.4.0 classic checkout layout override; retains core hooks and order-review integration.
- `page.php` — generic page template with a checkout-specific direct shortcode rendering path.
- `page.php` — generic page template with direct classic cart and checkout shortcode rendering and no sidebar on either store route.
- `inc/cart.php` — includes cart-scoped WooCommerce string localization in addition to cart drawer logic.
- `footer.php` and `template-parts/site-footer.php` — shared theme footer and document close used by generic pages.
- `woocommerce/checkout/form-billing.php` — native billing fields and optional account flow with Serbian section copy.
- `woocommerce/checkout/form-billing.php` — native billing fields and optional account flow; delivery section title is “Informacije za dostavu”.
- `woocommerce/checkout/form-shipping.php` — renders order notes only. Removed the duplicate shipping address markup left behind when the alternate address checkbox was removed. WooCommerce uses the entered billing address for delivery.
- `woocommerce/checkout/review-order.php` — installed WooCommerce 11.2.2 native cart review/totals template with Serbian headings, 72px-wide 3:4 product images, unit price, variation, and quantity display.
- `woocommerce/checkout/thankyou.php` — installed WooCommerce 11.2.0 thank-you template override with Serbian order summary and preserved thank-you hooks.
- `woocommerce/checkout/order-received.php` — safe Serbian received/unavailable message.
- `woocommerce/checkout/form-verify-email.php` — Serbian guest email verification while preserving the WooCommerce nonce and submitted field contract.
- `woocommerce/order/order-details.php` — installed WooCommerce 10.9.0 order item/totals template override; keeps native item meta and hooks.
- `woocommerce/order/order-details-customer.php` — installed WooCommerce 8.7.0 authorized customer address details with Serbian headings.
- `src/tailwind.css` and generated `css/tailwind.css` — checkout columns and paired cards, responsive spacing, form labels/inputs/focus/validation states, order summary, product imagery, payment, terms, and submit button styling.
- `src/tailwind.css` and generated `css/tailwind.css` — order confirmation, order totals, variation metadata, and delivery detail styling.

- `inc/checkout.php` localizes default WooCommerce shipping package headings through `woocommerce_shipping_package_name` on cart, checkout, and AJAX requests. The default heading is “Dostava” or “Dostava %d” for multiple packages.

## Verification

- Dedicated “Klupske majice” page: `npm run build:css`, `npm run lint:js -- --no-fix`, and `git diff --check` passed. PHP lint and live form, file-upload, mail, and responsive-browser checks could not run because PHP is not installed and the local WordPress site is unavailable.
- Cart page alignment, coupon, and shipping summary refinement: `npm run build:css` — passed; `git diff --check` — passed. Source inspection confirmed the cart template has no coupon form and the shipping override keeps native rates while omitting destination/calculator markup. Visual desktop/tablet/mobile checks and live WooCommerce behavior could not be performed: `localhost:10010` refused the connection and PHP is unavailable in this environment.
- Duplicate address and shipment label update: inspected the installed WooCommerce shipping and checkout code and ran `git diff --check` successfully. Live verification remains pending because localhost port 10010 was unreachable.

- `npm run lint:js -- --no-fix` — passed.
- `npm run build:css` — passed; Tailwind generated `css/tailwind.css`.
- Cart page visual refactor: `npm run build:css` — passed. `npm run lint:js -- --no-fix` and `git diff --check` — passed.
- Automatic AJAX cart updates: Tailwind build, `npm run lint:js -- --no-fix`, and `git diff --check` passed. PHP lint and live tests for quantity changes, rapid edits, removal, stock validation, session persistence, cart totals, and checkout synchronization could not run because PHP is unavailable and `localhost:10010` is not accepting connections.
- Desktop/tablet/mobile visual and WooCommerce cart behavior could not be exercised because the local site is unavailable in this environment. Source inspection confirmed the native cart form, nonce, item quantity/remove actions, update fallback, cart collaterals hooks, and shipping rate inputs remain in place. The coupon form is omitted; destination details and the shipping calculator are omitted by the cart shipping template override.
- Cart rendering inspection found the page template was rendering saved editor content, which could contain a WooCommerce Cart Block and bypass the theme override. The generic page template also appended the widget sidebar. The route now forces the classic cart shortcode and skips that sidebar. Native WooCommerce cart text is localized through a cart-only `gettext` filter.
- `git diff --check` — passed.
- Checkout template/source inspection confirmed native checkout form actions and order-review hooks remain present; the summary still renders WooCommerce totals, payment, terms, and place-order components.
- Source checks confirmed Serbian checkout field labels are applied through `woocommerce_checkout_fields`, the alternate-address state defaults false, and the checkout coupon prompt is removed from `woocommerce_before_checkout_form`. Cart coupon entry markup is omitted in the cart template; server-side WooCommerce discount and totals calculations remain unchanged.
- `npm run lint:js -- --no-fix` — run after adding checkout localization; see current verification results below.
- The English labels are absent from the theme's classic checkout templates; the reported Serbian-to-English flash indicates client-rendered checkout markup may replace server-rendered labels after initial page load. `js/checkout-localization.js` is enqueued only on checkout and reapplies Serbian copy when WooCommerce inserts/replaces text nodes. The live DOM source could not be inspected because the local site is unavailable, so the exact client renderer remains unconfirmed.
- `npm run lint:js -- --no-fix` — passed after adding `js/checkout-localization.js`.
- `git diff --check` — passed after the checkout localization update.
- Order-received COD presentation update: source inspection confirmed WooCommerce emits the configured gateway instruction through `woocommerce_thankyou_cod`; the theme now removes that callback only on the order-received page. `git diff --check` passed.
- Desktop/mobile layout was checked in source for the max-width container, mobile stacking, desktop grid breakpoint, and desktop sticky summary. No visual browser check was possible: no browser executable is available and `fishing-store.local` does not resolve in this environment. PHP syntax checking is also unavailable because PHP is not installed in WSL.
- PHP syntax checks could not run because no Linux PHP executable is available; the Local Windows PHP executable also cannot run through this WSL session. The local host `fishing-store.local` does not resolve here, so no browser or WordPress/WooCommerce workflow could be exercised.
- Source inspection confirmed that WooCommerce's order-key and guest email-verification checks precede the theme confirmation templates and that native thank-you/email hooks remain connected. This is not a live purchase or email-delivery test.
- Still required on the local site: execute the full product-to-COD order workflow, verify authorized order details and COD unpaid status in Admin, confirm customer/admin emails, and exercise invalid order keys, failed checkout/order states, guest email verification, and responsive layouts.

## Known limits and next steps

- Run the pending M1–M5 end-to-end tests on the reachable Local WordPress site. Confirm Cart/Checkout page assignments, `[woocommerce_cart]` and `[woocommerce_checkout]` shortcodes, COD enablement, and a Serbia shipping zone first; then verify cart persistence, guest checkout, COD order status/details, protected order-received access, and customer/admin email delivery.
