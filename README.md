- PHP >= 8.2.12 with the `zip` extension enabled
- npm >= 10.9.2
- Composer >= 2.10.3
- Git



### installing after git clone
```ps
git clone https://github.com/kinsin5/WSB-worker-registry.git
cd WSB-worker-registry
composer install
npm install
copy .env.example .env
php artisan key:generate
```

### Database setup:
in .env change:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=worker_registry
DB_USERNAME=root
DB_PASSWORD=

### Running it

php artisan migrate
php artisan db:seed
php artisan serve

#### probably also:
npm run dev

### Errors

#### php ZIP

### Enable the PHP ZIP extension (XAMPP on Windows)

Composer uses the PHP CLI configuration shown in its error output. Open that
`php.ini` file, find `;extension=zip`, and remove the leading semicolon so it
reads `extension=zip`. Save the file, then open a new terminal and verify that
the CLI has loaded ZIP:

```powershell
php -m | findstr /i zip
```


### Docs

#### Factory:
https://laravel.com/framework/docs/12.x/eloquent-factories#defining-model-factories

`php artisan make:factory WorkEntry`

#### running migration again with fresh seed
php artisan migrate:fresh --seed