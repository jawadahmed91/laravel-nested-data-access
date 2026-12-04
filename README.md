# Read nested integration data with Laravel data helpers

This Laravel 13 example includes a focused implementation and a standalone PHPUnit suite.

~~~sh
composer install
composer test
~~~

## Add this to an existing Laravel project

1. Use a Laravel 13 application on PHP 8.3 or newer.
2. Copy `ShipmentStatuses.php` to `app/Services/ShipmentStatuses.php`. Change its namespace to `App\Services` and import `App\Services\ShipmentStatuses` wherever you use it.
3. Inject ShipmentStatuses into the service that consumes your shipment provider's decoded payload.
4. Validate the outer `shipments` value as an array before mapping an external payload. Use the extracted statuses to build your own response.
5. Use the example below in the application location described above. Replace model variables with records from your application.

   ~~~php
   $statuses = app(ShipmentStatuses::class)->extract([
       'shipments' => [['tracking' => ['status' => 'sent']]],
   ]);
   ~~~

6. Try a shipment without the `tracking` key and verify the mapper omits that entry. Copy `ShipmentStatusesTest.php` to `tests/Unit/ShipmentStatusesTest.php`, adapt its namespace and implementation import, and run `php artisan test --filter=ShipmentStatusesTest`.

[Laravel documentation](https://laravel.com/docs/13.x/helpers)
