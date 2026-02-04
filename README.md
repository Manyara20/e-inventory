Directorate
Departments
Section
Units

## Addational product capturing
  price
  ram size
  processor
  storage
  quantity,unit of measure remove 

  Create category on its own
  Create category for software

  on assigned add staff name and kfs number


## division part
- add staff name(upper case),kfs number) print of pass

## To clear all caches in one go
- php artisan cache:clear
- php artisan route:clear
- php artisan config:clear
- php artisan view:clear
- php artisan clear-compiled
- php artisan optimize
## other command 
    - php artisan config:clear
    - php artisan cache:clear
    - php artisan route:clear

## 2. Re-generate the font cache
    If you're using custom fonts (like Poppins), you need to tell dompdf to generate the font cache:
    php artisan dompdf:clear
    php artisan dompdf:install
    Or if you’re using barryvdh's dompdf package:
    php artisan vendor:publish --tag=laravel-dompdf
    Then regenerate fonts:
    php artisan dompdf:clear
    php artisan dompdf:install
    And to add the custom font like Poppins:
    php artisan dompdf:font --family="Poppins" --path=public/fonts/Poppins-Regular.ttf
    Make sure the .ttf file exists at that path.

## 3. Check storage link
Sometimes fonts are written to storage/ by dompdf. Ensure that your storage directory is writable:
chmod -R 775 storage
php artisan storage:link



## running the system 
- composer install
- edit .env.example to .env
- php artisan key:generate
- php artisan migrate
