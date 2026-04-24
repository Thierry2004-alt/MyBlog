# Migration Instructions

## Running Database Migrations

To set up the database with all required tables and columns, follow these steps:

### 1. Run All Migrations

```bash
cd MyBlog
php artisan migrate
```

This will run all migrations including:
- `2014_10_12_000000_create_users_table.php` - Creates users table
- `2014_10_12_100000_create_password_resets_table.php` - Creates password resets table
- `2019_08_19_000000_create_failed_jobs_table.php` - Creates failed jobs table
- `2019_12_14_000001_create_personal_access_tokens_table.php` - Creates personal access tokens table
- `2026_02_09_094628_create_posts_table.php` - Creates posts table
- `2026_02_09_094740_create_likes_table.php` - Creates likes table
- `2026_02_09_094800_create_comments_table.php` - Creates comments table
- `2026_02_09_095056_create_categories_table.php` - Creates categories table
- `2026_04_24_000000_add_role_and_tel_to_users_table.php` - Adds role, tel, email_verified_at, remember_token to users table

### 2. If You Get "Column Already Exists" Error

If you see an error like "Column 'role' already exists" or "Column 'tel' already exists", it means the columns were already added to your database. You can:

**Option A: Rollback and Re-run**
```bash
php artisan migrate:rollback
php artisan migrate
```

**Option B: Check Current Database State**
```bash
php artisan migrate:status
```

**Option C: Run Specific Migration**
If you only need to add the missing columns:
```bash
php artisan migrate --path=/database/migrations/2026_04_24_000000_add_role_and_tel_to_users_table.php
```

### 3. Fresh Start (Drop All Tables and Re-create)

If you want to start completely fresh:

```bash
php artisan migrate:fresh
```

**WARNING**: This will delete ALL data in your database!

### 4. Run with Seeders (Optional)

If you have seeders set up:

```bash
php artisan migrate:fresh --seed
```

## Database Structure

### Users Table
- `id` - Primary key
- `name` - User's full name
- `email` - User's email (unique)
- `role` - User role (default: 'user')
- `tel` - Phone number (nullable)
- `email_verified_at` - Email verification timestamp (nullable)
- `password` - Hashed password
- `remember_token` - Remember me token (nullable)
- `created_at`, `updated_at` - Timestamps

### Posts Table
- `id` - Primary key
- `user_id` - Foreign key to users
- `category_id` - Foreign key to categories
- `title` - Post title
- `content` - Post content
- `is_published` - Boolean (default: false)
- `created_at`, `updated_at` - Timestamps

### Likes Table
- `id` - Primary key
- `user_id` - Foreign key to users
- `post_id` - Foreign key to posts
- `created_at`, `updated_at` - Timestamps

### Comments Table
- `id` - Primary key
- `user_id` - Foreign key to users
- `post_id` - Foreign key to posts
- `comment` - Comment text
- `created_at`, `updated_at` - Timestamps

### Categories Table
- `id` - Primary key
- `name` - Category name
- `created_at`, `updated_at` - Timestamps

## Troubleshooting

### Error: "Column not found"

If you see errors about missing columns after running migrations:

1. Check if the migration ran successfully:
   ```bash
   php artisan migrate:status
   ```

2. Check your database directly to see if columns exist

3. Run the specific migration again:
   ```bash
   php artisan migrate --path=/database/migrations/2026_04_24_000000_add_role_and_tel_to_users_table.php
   ```

### Error: "Base table or view already exists"

This means the table was already created. Try:

```bash
php artisan migrate:refresh
```

Or rollback and re-run:

```bash
php artisan migrate:rollback --step=10
php artisan migrate
```

### Laravel Sail (Docker)

If using Laravel Sail:

```bash
./vendor/bin/sail artisan migrate
```

## Verification

After running migrations, verify the database structure:

```bash
php artisan tinker
```

Then in tinker:
```php
>>> Schema::hasColumn('users', 'role')
=> true
>>> Schema::hasColumn('users', 'tel')
=> true
>>> Schema::hasColumn('users', 'email_verified_at')
=> true
```

## Important Notes

1. **Always backup your database** before running migrations in production
2. The `2026_04_24_000000_add_role_and_tel_to_users_table.php` migration is safe to run multiple times - it checks if columns exist before adding them
3. If migrating on a production database with existing data, test on a copy first
4. The `role` column defaults to 'user' for all existing and new users
5. The `tel` column is nullable - users don't have to provide a phone number
