# Deploying to Vercel

This Laravel app uses Vercel's Container Runtime, which is currently in Beta. It is not deployed as a native PHP Function.

## Vercel project

1. Import this repository into Vercel.
2. Set **Root Directory** to `antrean-museum`.
3. Use the Container preset and `Dockerfile.vercel` as the container entrypoint if Vercel does not detect it automatically.
4. Add the environment variables below in Vercel before deploying.

## Required environment variables

Set these in Vercel Project Settings. Keep credentials out of Git:

```text
APP_ENV=production
APP_DEBUG=false
APP_URL=https://film-mgm.vercel.app
APP_KEY=base64:...                       # Generate with: php artisan key:generate --show
DB_CONNECTION=mysql
DB_HOST=gateway01.ap-northeast-1.prod.aws.tidbcloud.com
DB_PORT=4000
DB_DATABASE=test
DB_USERNAME=35jgAbWv5fBdz6B.root
DB_PASSWORD=...
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
SESSION_SECURE_COOKIE=true
QUEUE_ADS_DISK=public
```

When `QUEUE_ADS_DISK=s3`, ad images are stored in an S3-compatible bucket; configure `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, and the appropriate `AWS_ENDPOINT`, `AWS_URL`, and `AWS_USE_PATH_STYLE_ENDPOINT` values in that case. Otherwise, new ad images up to 2 MB are base64-encoded into TiDB's `museum_ads.image_data` LONGTEXT column and served by the application, so Vercel's temporary local filesystem is not used. The default disk is `public`, which selects this database fallback for new uploads. Existing ads that only reference a local file are not migrated automatically; re-upload them or copy the existing objects to S3.

The deployment image defaults to the TiDB MySQL port and database-session driver. Set `DB_CONNECTION=mysql` explicitly in Vercel and remove any `DB_CONNECTION=sqlite` value; also set the TiDB host, database, username, and password above. `DB_PASSWORD` must be stored as a Vercel secret.

Set `APP_URL` to the canonical HTTPS URL. Leave `ASSET_URL` unset for same-origin assets; if you use a separate asset host, it must also use HTTPS. The app trusts only the forwarded protocol header from the Vercel proxy so Laravel-generated assets, forms, and route URLs use HTTPS.

TiDB Cloud Starter and Essential require TLS. The image installs the Debian CA bundle and configures PDO MySQL to use it at `/etc/ssl/certs/ca-certificates.crt` with server-certificate verification enabled. Do not disable certificate verification.

The container builds the Vite/Tailwind assets with Node and copies the generated `public/build` directory, including its manifest, into the PHP image. It also creates Laravel's writable storage directories at startup under `/tmp/storage`, including the compiled-view directory, and sends logs to stderr. Vercel's temporary filesystem is not persistent, so do not switch sessions, cache, or uploads to local-file storage in production. Set `APP_KEY` in Vercel; Laravel intentionally does not use a built-in fallback key.

## Database initialization

TiDB does not support adding `AUTO_INCREMENT` to an existing column with `ALTER TABLE ... MODIFY`. The repair migration recreates only affected numeric-ID tables (`migrations`, `users`, `queues`, `museum_ads`, `jobs`, and `failed_jobs`) from their existing definitions, copies their rows, verifies row counts, then swaps the tables. Take a database backup and pause writes while this one-time table rebuild runs.

From a trusted terminal configured for the TiDB `test` database, run once after deploying the migration:

```sh
php artisan migrate --force
php artisan db:seed --force
```

The database-backed ad-image storage requires the migration that adds nullable `image_data` and `image_mime` columns to `museum_ads`. It is applied by the same `php artisan migrate --force` command.

The seeder creates the default operator accounts. Change both passwords immediately after the first login, before sharing the public URL.

## References

- [Vercel Container Runtime](https://vercel.com/docs/functions/runtimes/container)
- [Vercel Function filesystem](https://vercel.com/docs/functions/runtimes#file-system-support)
