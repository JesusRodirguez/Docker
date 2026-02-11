<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
    ];
}
// @JesusRodirguez ➜ /workspaces/Docker (main) $ php artisan make:migtation create_product_table --table=products
// Could not open input file: artisan
// @JesusRodirguez ➜ /workspaces/Docker (main) $ cd ejemplo
// @JesusRodirguez ➜ /workspaces/Docker/ejemplo (main) $ php artisan make:migtation create_product_table --table=products
// Xdebug: [Step Debug] Could not connect to debugging client. Tried: localhost:9003 (through xdebug.client_host/xdebug.client_port).

//    ERROR  Command "make:migtation" is not defined. Did you mean one of these?  

//   ⇂ make:cache-table  
//   ⇂ make:cast  
//   ⇂ make:channel  
//   ⇂ make:class  
//   ⇂ make:command  
//   ⇂ make:component  
//   ⇂ make:config  
//   ⇂ make:controller  
//   ⇂ make:enum  
//   ⇂ make:event  
//   ⇂ make:exception  
//   ⇂ make:factory  
//   ⇂ make:interface  
//   ⇂ make:job  
//   ⇂ make:job-middleware  
//   ⇂ make:listener  
//   ⇂ make:mail  
//   ⇂ make:middleware  
//   ⇂ make:migration  
//   ⇂ make:model  
//   ⇂ make:notification  
//   ⇂ make:notifications-table  
//   ⇂ make:observer  
//   ⇂ make:policy  
//   ⇂ make:provider  
//   ⇂ make:queue-batches-table  
//   ⇂ make:queue-failed-table  
//   ⇂ make:queue-table  
//   ⇂ make:request  
//   ⇂ make:resource  
//   ⇂ make:rule  
//   ⇂ make:scope  
//   ⇂ make:seeder  
//   ⇂ make:session-table  
//   ⇂ make:test  
//   ⇂ make:trait  
//   ⇂ make:view  

// @JesusRodirguez ➜ /workspaces/Docker/ejemplo (main) $ php artisan make:migration create_product_table --table=products
// Xdebug: [Step Debug] Could not connect to debugging client. Tried: localhost:9003 (through xdebug.client_host/xdebug.client_port).

//    INFO  Migration [database/migrations/2026_02_11_202644_create_product_table.php] created successfully.  

// @JesusRodirguez ➜ /workspaces/Docker/ejemplo (main) $ docker ps
// CONTAINER ID   IMAGE          COMMAND                  CREATED       STATUS          PORTS                                                    NAMES
// 240e9cbc7f38   nginx:alpine   "/docker-entrypoint.…"   2 hours ago   Up 51 minutes   0.0.0.0:8000->80/tcp, [::]:8000->80/tcp                  laravel_nginx
// 8e185396ecb5   ejemplo-app    "docker-php-entrypoi…"   2 hours ago   Up 51 minutes   9000/tcp                                                 laravel_app
// 31f91c8ff6c4   mysql:8.0      "docker-entrypoint.s…"   2 hours ago   Up 51 minutes   0.0.0.0:3306->3306/tcp, [::]:3306->3306/tcp, 33060/tcp   laravel_db
// @JesusRodirguez ➜ /workspaces/Docker/ejemplo (main) $ docker exec -it  laravel_app sh
// # php artisan migrate

//    INFO  Running migrations.  

//   2026_02_11_202644_create_product_table ............................................. 3.58ms FAIL

//    ErrorException 

//   Undefined variable $talbe

//   at database/migrations/2026_02_11_202644_create_product_table.php:17
//      13▕     {
//      14▕         Schema::create('products',function(Blueprint $table){
//      15▕             $table->id();
//      16▕             $table->string('name');
//   ➜  17▕             $talbe->text('description')->nullable();
//      18▕             $table->decimal('price',8,2);
//      19▕             $table->integer('stock')->default(0);
//      20▕             $table->timestamps();
//      21▕         });

//   1   database/migrations/2026_02_11_202644_create_product_table.php:17
//       Illuminate\Foundation\Bootstrap\HandleExceptions::Illuminate\Foundation\Bootstrap\{closure}("Undefined variable $talbe", "/var/www/database/migrations/2026_02_11_202644_create_product_table.php")
//       +4 vendor frames 

//   6   database/migrations/2026_02_11_202644_create_product_table.php:14
//       Illuminate\Support\Facades\Facade::__callStatic("create")

// # php artisan migration

//    ERROR  Command "migration" is not defined. Did you mean one of these?  

//   ⇂ make:migration  
//   ⇂ migrate  
//   ⇂ migrate:fresh  
//   ⇂ migrate:install  
//   ⇂ migrate:refresh  
//   ⇂ migrate:reset  
//   ⇂ migrate:rollback  
//   ⇂ migrate:status  

// # php artisan migrate

//    INFO  Running migrations.  

//   2026_02_11_202644_create_product_table ............................................ 25.38ms DONE

// # exit 
// @JesusRodirguez ➜ /workspaces/Docker/ejemplo (main) $ php artisan make:request ProductsRequest
// Xdebug: [Step Debug] Could not connect to debugging client. Tried: localhost:9003 (through xdebug.client_host/xdebug.client_port).

//    INFO  Request [app/Http/Requests/ProductsRequest.php] created successfully.  

// @JesusRodirguez ➜ /workspaces/Docker/ejemplo (main) $ php artisan make:model Product
// Xdebug: [Step Debug] Could not connect to debugging client. Tried: localhost:9003 (through xdebug.client_host/xdebug.client_port).

//    INFO  Model [app/Models/Product.php] created successfully.  

// @JesusRodirguez ➜ /workspaces/Docker/ejemplo (main) $ 
