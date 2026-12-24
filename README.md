# 📡 API Health Monitor

A website / API **uptime monitor** built with **Laravel Blade**, **Tailwind CSS** and **jQuery**. Add any URL, and the app keeps checking it — is it up or down, how fast does it respond, and what is its uptime %?

This is my **medium-level project**. After a basic CRUD project, I wanted to build something closer to real production work: scheduled background checks, HTTP client, charts, incidents and uptime calculation — the kind of tool every company uses but students rarely build.

🌐 **Live demo:** https://api-health-monitor-six.vercel.app

It comes pre-loaded with **30+ real free public APIs** (no API key needed) — JSONPlaceholder, GitHub API, Open-Meteo, CoinGecko, PokeAPI and more — so the dashboard is monitoring actual services from the first minute.

## ✨ Features

- ✅ **Dashboard** — total / up / down monitors, average response time, 24h uptime %
- ✅ **Monitor CRUD** — name, URL, method (GET/POST), expected status code, check interval, active/paused
- ✅ **Check now** button — jQuery AJAX, status updates without page reload
- ✅ **Scheduled checks** — artisan command `monitors:check` runs every minute via Laravel scheduler, checks only monitors whose interval is due
- ✅ **Response time** measured in milliseconds for every check
- ✅ **Monitor detail page** — Chart.js response-time graph (last 30 checks), check history, uptime % for 24h and 7 days
- ✅ **Incident log** — when a site goes down an incident opens, when it recovers it closes with downtime duration
- ✅ **Live search + status filter + pagination** via jQuery AJAX, list auto-refreshes every 30 seconds
- ✅ **Dark dashboard UI** with Tailwind CSS
- ✅ Seeder with **30+ real free APIs** + my portfolio site + 24h of sample check history (idempotent — safe to run on every deploy)
- ✅ Feature tests using `Http::fake()` — no real internet calls in tests

## 📸 Screenshots

### Dashboard
![Dashboard](screenshots/01-dashboard.png)

### Monitors List
![Monitors](screenshots/02-monitors.png)

### Monitor Detail + Response Chart
![Monitor detail](screenshots/03-detail.png)

## 🌍 Monitored Free APIs (seeded)

All free, no API key required:

| Category | APIs |
|---|---|
| Developer | JSONPlaceholder, GitHub API, DummyJSON, FakeStore, ReqRes, Httpbin |
| Data | Open-Meteo Weather, ExchangeRate, CoinGecko, IPify, Zippopotam, Universities, Open Library, Wikipedia, Hacker News, Cloudflare Trace |
| Fun | Dog CEO, Cat Facts, Advice Slip, Bored API, JokeAPI, Chuck Norris, Open Trivia, Deck of Cards |
| Prediction | Agify, Genderize, Nationalize, RandomUser |
| Entertainment | PokeAPI, Rick and Morty API, SWAPI |
| My sites | Jatin OS Portfolio, Google |

Plus one demo-down monitor so the incident log is never empty.

## 🛠 Tech Stack

- **Backend:** Laravel 11, PHP 8.2+
- **Frontend:** Blade, Tailwind CSS 3, jQuery 3 (CDN), Chart.js (CDN), Vite
- **Database:** MySQL (SQLite also works)

## 🚀 Installation

This repo contains the application code (controllers, models, views, migrations…). To run it, create a fresh Laravel app and copy these files in, or clone and set it up like this:

```bash
# 1. Clone the repo
git clone https://github.com/jatinrathod1125/api-health-monitor.git
cd api-health-monitor

# 2. Install dependencies
composer install
npm install

# 3. Environment file
cp .env.example .env
php artisan key:generate
# set your DB details in .env

# 4. Database + sample data
php artisan migrate --seed

# 5. Run
npm run dev
php artisan serve
```

Then open http://127.0.0.1:8000

## ☁️ Deploy (Vercel)

The repo includes `Dockerfile.vercel` + `vercel.json` for Vercel's Container Runtime. The image creates a fresh Laravel 11 skeleton, copies this app over it, builds assets with Vite, and on start runs migrations + the idempotent seeder on SQLite, then serves with `php -S`. Import the repo in Vercel and deploy — no env vars required (`APP_KEY` is auto-generated if not set).

## ⏰ How Scheduled Checks Work

Every monitor has its own interval (1, 5, 10… minutes). One artisan command does the checking:

```bash
php artisan monitors:check
```

The Laravel scheduler runs this command **every minute**, and the command itself skips monitors whose interval is not due yet. On a server you only add one cron entry:

```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

For local testing without cron, just run `php artisan schedule:work` in a terminal, or click **Check now** on any monitor.

## 🧮 How Uptime % Is Calculated

Every check is saved in the `checks` table with `is_up` true/false.

```
uptime % = (up checks / total checks) × 100
```

Calculated for the last 24 hours and last 7 days, per monitor and overall on the dashboard.

## 📁 Project Structure

```
app/
  Console/Commands/CheckMonitors.php   <- scheduled check command
  Http/Controllers/                    <- Dashboard + Monitor controllers
  Http/Requests/                       <- validation
  Models/                              <- Monitor, Check, Incident
  Services/MonitorChecker.php          <- actual ping logic
database/
  migrations/ factories/ seeders/
resources/views/
  dashboard.blade.php
  monitors/                            <- index, create, edit, show, _form, _table
routes/
  web.php
  console.php                          <- scheduler definition
tests/Feature/MonitorTest.php
```

## 🎓 What I Learned (Interview Points)

- **Laravel Http client** — `Http::timeout(10)->send($method, $url)`, handling exceptions for timeout / DNS failures
- **Service class** — ping logic kept in `MonitorChecker`, so controller and artisan command both reuse it
- **Task scheduling** — `Schedule::command(...)->everyMinute()` + one server cron entry
- **Artisan command** — custom `monitors:check` command with console output
- **Eloquent relationships** — Monitor hasMany Checks and Incidents, `latestOfMany()` for latest check
- **State change logic** — incident opens only when status *changes* to down, closes on recovery (no duplicate incidents)
- **Aggregates** — uptime %, average response time with `avg()` and date filters
- **Chart.js** — passing Blade data to JavaScript with `@json()`
- **AJAX with jQuery** — check now, live search, delete, auto-refresh, CSRF token setup
- **Testing external APIs** — `Http::fake()` so tests never hit the real internet

## 🔜 Future Improvements

- Login with Laravel Breeze (right now it is a single-user tool, no auth)
- Email / Telegram alert when a site goes down
- Queue the checks so many monitors can be checked in parallel
- Public status page like status.example.com

---

Made by [Jatin Rathod](https://github.com/jatinrathod1125) while learning Laravel.
