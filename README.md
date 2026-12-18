(Important) Run this 3 commands FIRST  
composer require laravel/breeze --dev  
php artisan breeze:install  
npm install && npm run dev  

-After ensuring laravel breeze is installed (required for authentication), replace the given folders.  
-Set up apache and mysql  
-migrate db -> php artisan migrate  
-Run the server -> php artisan serve  
-Run the DB Seeder to get the admin account -> php artisan db:seed --class=AdminSeeder  
-Login into the admin account in one window, create a new user account in another  
