# Installation

## Setup this repository first

Usage

```bash
git clone https://github.com/unggarmadi21/wedding
cd wedding
```

## Setup Laravel Packages and Migrations

### Make sure you do this before setup on bash

-   PHP version is on version 8
-   .env File is available or exists
-   Change database config on .env file
-   Composer installed

### Bash Usage

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install && npm run dev
php artisan migrate:fresh --seed
php artisan serve
php artisan storage:link
```
### On Dokcker

Here are the steps to set up and run an existing Laravel project with Docker/Sail.

## 🛠️ Steps to Run a Laravel Project with Docker (Sail)

Make sure you have Docker Desktop (or Docker Engine & Compose) installed before starting.

### Step 1: Move to the Project Directory

Access the Laravel project folder you just cloned in your terminal:

```bash
cd laravel-project-folder-name
```

-----

## Step 2: Set Up the Environment File (`.env`)

Cloned projects typically don't include a `.env` file because it contains sensitive credentials.

1. **Duplicate File:** Create a copy of the example file (`.env.example`) into a `.env` file.

```bash
cp .env.example .env
```

2. **Database Configuration:** Open the new `.env` file and ensure the database configuration matches Sailor. By default, Sail will use the following connection:

```env
# Make sure DB_HOST is 'mysql' (the service name in docker-compose.yml)
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password
```

-----

### Step 3: Running the Docker Container (Sail)

Run the following command to download the required image, build the container, and run it in the background (detached mode):

```bash
./vendor/bin/sail up -d
```

* If you have previously created a `sail` alias, you can simply use `sail up -d`.

* **Important:** This command will take some time initially because it has to download the PHP, MySQL, and Nginx images.

-----

### Step 4: Installing PHP Dependencies (Composer)

Since you just cloned the project, the `vendor` folder containing all PHP dependencies (managed by Composer) likely doesn't exist yet. You'll need to install it **inside the container** to match the PHP/Docker environment:

```bash
sail composer install
```

* This command will read `composer.json` and install all packages into the `vendor` folder in the container environment.

-----

### Step 5: Generate Application Key

Every Laravel application requires a unique encryption key (`APP_KEY`) stored in the `.env` file. You'll need to create it:

```bash
sail artisan key:generate
```

-----

### Step 6: Database Migration

Run migrations to create the necessary database tables. Make sure the `mysql` service in Docker is running.

```bash
sail artisan migrate
```

* If you have seeders for initial data, you can add them: `sail artisan db:seed`.

-----

### Step 7: Application Access

Your application is now ready to be accessed. Open a browser and visit:

* **http://localhost**

Your Laravel project is now running in an isolated and consistent Docker environment!

**Tip:** To see all running containers, you can use the `docker ps` or `sail ps` commands.

### Demo

[vokoscreenNG-2025-12-07_21-07-30.webm](https://github.com/user-attachments/assets/82b83c6e-261f-4bff-9355-2f25e76d3cbe)




