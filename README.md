# Technical Blog

A personal blog and portfolio for practical notes on Laravel, Vue, AI-assisted development, and lessons from building web applications.

The first version is deliberately small: write in Markdown, review the change in Git, and deploy it. Laravel owns the routes and renders Markdown; Inertia passes the page data to Vue. There is no database, sign-in, or admin panel required for the blog.

## Run locally

Requirements: PHP 8.4.1+ with the standard Laravel extensions, Composer 2, and Node.js 22.12+.

```sh
composer install
cp .env.example .env
php artisan key:generate
npm ci
composer run dev
```

Open <http://localhost:8000>. In production, serve Laravel from `public/`, run `npm run build`, and set `APP_ENV=production`, `APP_DEBUG=false`, and a private `APP_KEY`.

## Write an article

1. Keep private drafts outside the public Git repository. Files under `content/drafts/` are not served by the application, but anyone can read tracked drafts if the repository is public.
2. Name the published file `content/posts/YYYY-MM-DD-your-slug.md`. Use a unique lowercase slug with hyphens.
3. Put the title on the first line as an H1. Write the body in Markdown below it. Raw HTML and unsafe URLs are disabled.
4. Open `/artigos/your-slug` to check the result. Posts dated in the future are hidden until their publication date in the application's timezone. The included article is a test fixture for the initial scaffold; replace it before launch.

## Project map

| Path | Purpose |
| --- | --- |
| `app/Blog/Posts.php` | Finds, sorts, and renders published articles |
| `routes/web.php` | Home, About, and article routes |
| `resources/js/pages/` | Vue pages rendered through Inertia |
| `content/posts/` | Versioned Markdown articles |
| `tests/Feature/BlogTest.php` | HTTP checks for the publication flow |

## Checks

```sh
php artisan test
npm run build
```

## Before launch

- Replace the demo with the first real article.
- Add confirmed portfolio and contact links to the About page.
- Verify the deployed site and choose a license before making the repository public.
- Keep search, comments, and the admin panel out of the first release.
