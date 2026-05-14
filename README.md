# Resume AI Lab

![Laravel](https://img.shields.io/badge/Laravel-13.x-red)
![PHP](https://img.shields.io/badge/PHP-8.4%2B-blue)
![AI](https://img.shields.io/badge/AI-Groq%20%7C%20Llama%203.3-green)
![License](https://img.shields.io/badge/license-MIT-blue)


An AI-powered resume reviewer SaaS built with Laravel 13 and Llama 3.3 70B.
Upload your resume, paste a job description, and get a scored analysis with
keyword gaps and section-by-section improvements in under 30 seconds.


## Features

- **AI Analysis** — Overall score, ATS score, section-by-section feedback
- **Keyword Gap Report** — Matched vs missing keywords from the job description
- **Score History Chart** — Track improvement across multiple submissions
- **Copy Feedback** — One-click export of full analysis report
- **Three Plan Tiers** — Spark (free), Ignite ($9), Forge ($29/unlimited)
- **Admin Dashboard** — User management, stats, manual plan upgrades
- **Async Processing** — Laravel queues, results appear automatically
- **Usage Limits** — Enforced per plan, resets monthly

## Tech Stack

- **Backend** — Laravel 13, PHP 8.4
- **AI** — Groq API / Llama 3.3 70B
- **Database** — PostgreSQL
- **Queue** — Laravel database queue driver
- **PDF Parsing** — smalot/pdfparser
- **Frontend** — Blade + Tailwind CSS CDN + Chart.js
- **Auth** — Laravel Breeze

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate

# Configure .env: DB_*, GROQ_API_KEY
php artisan migrate --seed
php artisan serve

# In a second terminal:
php artisan queue:work
```

## Admin Login detail

```bash
**email**: admin@example
**password**: 12345
```

## Plans

| Plan   | Price | Reviews/month |
|--------|-------|---------------|
| ✨ Spark  | Free  | 3             |
| 🔥 Ignite | $9    | 20            |
| ⚒️ Forge  | $29   | Unlimited     |


---

## Screanshots

![Dashboard](docs/screenshots/dashboard.jpg)

![Resume Review](docs/screenshots/review.jpg)

![Resume Analysis](docs/screenshots/analysis-1.jpg)
![Resume Analysis](docs/screenshots/analysis-2.jpg)

![Admin Dashboard](docs/screenshots/admin-dashboard.jpg)
![Admin Dashboard](docs/screenshots/admin-user.jpg)


---

Built as part of a 24-week AI Engineering roadmap.