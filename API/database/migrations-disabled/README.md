# Disabled migrations

Migrations here are not run by `php artisan migrate` (Laravel only reads
`database/migrations`).

- `2026_11_21_000002_create_discount_ids_table.php`: PWD/Senior discount
  (`discount_ids` table and `orders.pwd_senior_*`, `orders.discount_id_id`).
  The feature is switched off. To turn it on, move this file back into
  `database/migrations`, run `php artisan migrate --force`, then uncomment the
  PWD code in CheckoutController and the routes in routes/api.php and
  routes/admin.php.

Staging (`palengkey_stg`) already ran it, so it has these columns; that is harmless.
