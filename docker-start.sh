#!/bin/sh
set -e

php artisan config:clear
php artisan migrate --force

php -r "
require 'vendor/autoload.php';
\$app = require 'bootstrap/app.php';
\$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (\App\Models\User::count() === 0) {
    exit(0);
}
exit(1);
" && php artisan db:seed --force || true

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
