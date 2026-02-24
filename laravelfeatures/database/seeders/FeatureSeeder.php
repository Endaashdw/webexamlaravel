<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FeatureSeeder extends Seeder
{
    public function run()
    {
        $features = [
            ['name' => 'Model', 'description' => 'Represents the data and business logic of the application, interacting with the database using Eloquent ORM. This basically handles retrieving, insert, update, and deleting records in the database.'],
            ['name' => 'View', 'description' => 'Handles the UI by using Blade templates to display data to users.'],
            ['name' => 'Controller', 'description' => 'Handles incoming requests, logic processing , and is responsible for returning the responses.'],
            ['name' => 'Routes', 'description' => 'Defines URL patterns and maps them to controllers.'],
            ['name' => 'Middleware', 'description' => 'Filters HTTP requests entering the application, this is what handles things such as authentication checking.'],
            ['name' => 'Blade Templates', 'description' => 'This is Laravel\'s templating engine that allows dynamic HTML generation.'],
            ['name' => 'Migrations', 'description' => 'Database version control system that allows you to define and manage your database.'],
            ['name' => 'Seeders', 'description' => 'Populates the database with sample or default data usually for testing.'],
            ['name' => 'Database', 'description' => 'Stores application data, and allows Laravel to connect and communicate with various databases like MySQL, PostgreSQL, SQLite, and SQL Server.'],
            ['name' => 'Eloquent ORM', 'description' => 'An object-relational mapper that allows developers to interact with the database records using PHP syntax instead of writing raw SQL queries.'],
        ];

        DB::table('tbl_features')->insert($features);
    }
}