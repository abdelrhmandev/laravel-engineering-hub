# top-business

## Admin permission synchronization

The dedicated `permissions.sync` permission is managed with the existing code-first permission scanner.
Run the targeted, idempotent seeder on existing installations to create the permission and assign it to
the `super-admin` role:

```shell
php artisan db:seed --class=Database\Seeders\AdminPermissionSeeder
```

The seeder does not grant `permissions.sync` to ordinary admin roles. Super Admin authorization remains
provided by the application's existing Gate bypass, so the initial synchronization may also be performed
before the permission exists.