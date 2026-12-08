# Online Store — Test Plan (Topic A)

This document records the manual test cases for the Online Store final exam project. The exam asks for at least five passing automated tests and a documented manual test plan. Automated tests are located in `tests/Feature` and `tests/Unit`.

> Mark a test as PASS only after performing it manually in the running application. Leave the result as NOT RUN until you have verified it.

## A. Manual functional test cases

| ID  | Scenario                     | Steps                                                                                      | Expected result                                                                              | Result  |
| --- | ---------------------------- | ------------------------------------------------------------------------------------------ | -------------------------------------------------------------------------------------------- | ------- |
| M01 | Browse catalog               | Open the home page as a guest.                                                             | Active products and product details are displayed.                                           | NOT RUN |
| M02 | Product details              | Open a product from the catalog.                                                           | Correct product name, image, description, price, stock, and category appear.                 | NOT RUN |
| M03 | Search products              | Search for a known product name.                                                           | Matching products are shown; unrelated products are excluded.                                | NOT RUN |
| M04 | Filter by category           | Select a category filter.                                                                  | Only products in the selected category are shown.                                            | NOT RUN |
| M05 | Register customer            | Register with a new name, email, and valid password.                                       | Account is created and the user is signed in or redirected as implemented.                   | NOT RUN |
| M06 | Duplicate email              | Try to register using an existing email address.                                           | Validation error appears and no duplicate account is created.                                | NOT RUN |
| M07 | Customer login/logout        | Log in with the seeded customer account, then log out.                                     | Valid login succeeds; logout ends the authenticated session.                                 | NOT RUN |
| M08 | Add to cart                  | Add an in-stock product to the cart.                                                       | Item is added and cart count updates without a full page reload (AJAX).                      | NOT RUN |
| M09 | Update cart quantity         | Change the quantity of a cart item and submit.                                             | Cart quantity and subtotal update correctly.                                                 | NOT RUN |
| M10 | Remove cart item             | Remove an item from the cart.                                                              | Item disappears and cart total/count are recalculated.                                       | NOT RUN |
| M11 | Reject invalid cart quantity | Submit zero, negative, non-numeric, or excessive quantity.                                 | Server rejects invalid quantity and does not add an invalid cart item.                       | NOT RUN |
| M12 | Checkout as guest            | Add a product and open checkout without logging in.                                        | Guest is redirected to the login page.                                                       | NOT RUN |
| M13 | Successful checkout          | Log in as customer, add available products, enter a shipping address, and place the order. | Order and order items are created, total is correct, stock is reduced, and cart is cleared.  | NOT RUN |
| M14 | Insufficient stock           | Attempt checkout with a cart quantity greater than available stock.                        | Checkout is rejected; no order is created and stock is unchanged.                            | NOT RUN |
| M15 | Customer order history       | Log in as a customer and open order history.                                               | Only that customer's orders are listed.                                                      | NOT RUN |
| M16 | Customer order privacy       | Try to open another customer's order URL.                                                  | Access is denied (403) or otherwise blocked.                                                 | NOT RUN |
| M17 | Admin access                 | Open an admin URL as a guest, then as a regular customer.                                  | Guest is sent to login; regular customer receives 403.                                       | NOT RUN |
| M18 | Admin product CRUD           | As admin, create, edit, and delete a product.                                              | Changes are saved and reflected in the catalog/admin list.                                   | NOT RUN |
| M19 | Product image upload         | Upload a valid image when creating/editing a product.                                      | Image is stored and displayed; stored filename is generated.                                 | NOT RUN |
| M20 | Reject unsafe upload         | Try uploading a PHP/script file and an oversized image.                                    | Upload is rejected with validation feedback; no unsafe file is stored.                       | NOT RUN |
| M21 | Admin category CRUD          | Create, rename, and delete an unused category.                                             | Category changes are saved. A category containing products cannot be deleted.                | NOT RUN |
| M22 | Admin order management       | Open the admin order list and change an order status to a permitted status.                | Order details are visible and the valid status is saved.                                     | NOT RUN |
| M23 | Invalid order status         | Submit a status outside the allowed list.                                                  | Validation rejects the value and order status remains unchanged.                             | NOT RUN |
| M24 | Responsive layout            | Open the site at desktop and mobile viewport widths.                                       | Navigation, catalog, forms, cart, and admin pages remain usable without horizontal overflow. | NOT RUN |

## B. Security self-check

| ID  | Security check            | Steps                                                                                                       | Expected result                                                                                          | Result  |
| --- | ------------------------- | ----------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | ------- |
| S01 | SQL injection input       | Enter `' OR 1=1 --` in the product search field.                                                            | It is treated as ordinary search text; it does not bypass filters or expose records.                     | NOT RUN |
| S02 | XSS/output escaping       | Enter `<script>alert(1)</script>` into a permitted text field or search field.                              | Input is displayed as text or safely rejected; JavaScript does not execute.                              | NOT RUN |
| S03 | CSRF protection           | Submit a state-changing form without its CSRF token (use browser developer tools or a manual HTTP request). | Request is rejected by Laravel's CSRF protection.                                                        | NOT RUN |
| S04 | Password hashing          | Register a test account and inspect its database password column.                                           | Stored password is a hash, not the original password.                                                    | NOT RUN |
| S05 | Server-side authorization | Sign in as a customer and manually visit an admin URL.                                                      | Request is denied by server-side middleware.                                                             | NOT RUN |
| S06 | Order ownership           | Sign in as customer A and request customer B's order URL.                                                   | Customer A cannot view customer B's order.                                                               | NOT RUN |
| S07 | Safe file upload          | Attempt to upload a `.php` file or an oversized file as an admin.                                           | Validation rejects the file; it is not made publicly executable.                                         | NOT RUN |
| S08 | Secret handling           | Inspect files staged for Git submission.                                                                    | `.env`, database credentials, app keys, and other secrets are not committed; `.env.example` is included. | NOT RUN |

## C. Automated test coverage

Run the suite from the project root:

```bash
php artisan test
```

Useful focused commands:

```bash
php artisan test --testsuite=Feature
php artisan test --filter=AuthTest
php artisan test --filter=CatalogTest
php artisan test --filter=CartCheckoutTest
php artisan test --filter=AdminProductTest
php artisan test --filter=AuthorizationTest
```

The current test classes cover:

- `AuthTest`: registration, password hashing, invalid registration, duplicate email, role escalation prevention, login.
- `CatalogTest`: guest catalog access, product details, search, category filter, inactive product visibility, output escaping.
- `CartCheckoutTest`: AJAX add-to-cart JSON, cart quantity update/removal, stock and quantity validation, login requirement, checkout/order creation, stock decrement, validation, transaction rollback.
- `AdminProductTest`: admin product creation with image, unsafe/oversized upload rejection, validation, role restrictions, update/delete behavior, deletion guard for ordered products.
- `AdminManagementTest`: category create/update/delete, protection against deleting a category that still has products, valid order-status update, invalid order-status rejection.
- `AuthorizationTest`: admin route protection, customer/admin order access, order-history ownership.

## D. Test execution record

Fill this section after running tests on your own development machine.

| Date       | Command            |  Passed |  Failed | Notes                                                                                                                                                                   |
| ---------- | ------------------ | ------: | ------: | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 2026-12-08 | `php artisan test` | Not run | Not run | Blocked in the inspection environment: PHP CLI is missing `dom`, `mbstring`, and `xmlwriter`; `pdo_sqlite` is also not loaded. Enable the extensions and rerun locally. |

## E. Defect log

| ID  | Problem                                                             | Steps to reproduce | Fix / status |
| --- | ------------------------------------------------------------------- | ------------------ | ------------ |
| —   | No defects recorded yet. Update this table when a problem is found. | —                  | —            |
