# Primeworks

Primeworks keeps Retail KPI Tracker on one screen so a retail team in Stockholm can see jobs, stock, and cash together.

![Dashboard of Primeworks](docs/screenshots/dashboard.svg)

Retail KPI Tracker is the retail desk Primeworks runs in Stockholm, Sweden. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SEK. Tax is seeded as Moms at 25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Primeworks
- Admin at `/admin` with a dashboard that counts every book in SEK
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PRIM-0067`
- Three roles: owner, lead, and floor
- Sample rows that name Primeworks and are not the rows of another app
- Chat on the public site
- Sweden profile: SEK, Moms 25%, timezone Europe/Stockholm, locale sv_SE, address 167 Drottninggatan
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Primeworks uses Retail KPI Tracker to keep the day's work in Stockholm: the main record, the people who pay, the money in SEK, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Moms, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PRIM-0067`

This copy is seeded for Sweden (SEK, Moms 25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Primeworks only.

## Books

### Retail KPI Tracker

Table `b0067_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Floor note** (`floor_note`, text)
- **Window start** (`window_start`, datetime)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Retail KPI Tracker record 1 · Elena Vogel Primeworks · Primeworks · 1313.00
- Retail KPI Tracker record 2 · Jonas Novak Primeworks · Primeworks · 1337.00
- Retail KPI Tracker record 3 · Ines Vogel Primeworks · Primeworks · 1361.00
- Retail KPI Tracker record 4 · Hugo Novak Primeworks · Primeworks · 1385.00

### Accounts · Retail KPI Tracker

Table `b0067_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Last visit** (`last_visit_on`, date)
- **Opened** (`opened_on`, date)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Retail KPI Tracker party 1 · Greta Vogel Primeworks · Primeworks · 1324.00
- Retail KPI Tracker party 2 · Luca Novak Primeworks · Primeworks · 1348.00
- Retail KPI Tracker party 3 · Freya Vogel Primeworks · Primeworks · 1372.00
- Retail KPI Tracker party 4 · Mateo Novak Primeworks · Primeworks · 1396.00

### Money · Primeworks

Table `b0067_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Retail KPI Tracker cash 1 · Clara Vogel Primeworks · Primeworks · 1335.00
- Retail KPI Tracker cash 2 · Soren Novak Primeworks · Primeworks · 1359.00
- Retail KPI Tracker cash 3 · Petra Vogel Primeworks · Primeworks · 1383.00
- Retail KPI Tracker cash 4 · Nolan Novak Primeworks · Primeworks · 1407.00

### Crew · Stockholm

Table `b0067_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Retail KPI Tracker crew 1 · Elena Vogel Primeworks · Primeworks · 1346.00
- Retail KPI Tracker crew 2 · Jonas Novak Primeworks · Primeworks · 1370.00
- Retail KPI Tracker crew 3 · Ines Vogel Primeworks · Primeworks · 1394.00
- Retail KPI Tracker crew 4 · Hugo Novak Primeworks · Primeworks · 1418.00

### Suppliers · Retail KPI Tracker

Table `b0067_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Retail KPI Tracker supply 1 · Greta Vogel Primeworks · Primeworks · 1357.00
- Retail KPI Tracker supply 2 · Luca Novak Primeworks · Primeworks · 1381.00
- Retail KPI Tracker supply 3 · Freya Vogel Primeworks · Primeworks · 1405.00
- Retail KPI Tracker supply 4 · Mateo Novak Primeworks · Primeworks · 1429.00

### Diary · Primeworks

Table `b0067_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)

Sample rows already loaded:

- Retail KPI Tracker diary 1 · Clara Vogel Primeworks · Primeworks · 1368.00
- Retail KPI Tracker diary 2 · Soren Novak Primeworks · Primeworks · 1392.00
- Retail KPI Tracker diary 3 · Petra Vogel Primeworks · Primeworks · 1416.00
- Retail KPI Tracker diary 4 · Nolan Novak Primeworks · Primeworks · 1440.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Primeworks Owner | admin@example.com | password | Every book, settings, and users |
| Elena Vogel Primeworks | manager@retail-kpi-tracker.test | password | Money, crew, and suppliers |
| Jonas Novak Primeworks | staff@retail-kpi-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Retail KPI Tracker**. The first sample already there is “Retail KPI Tracker record 1 · Elena Vogel Primeworks · Primeworks”.
3. The lead checks **Money · Primeworks** and marks what was paid.
4. Crew changes go on **Crew · Stockholm**. Supplier changes go on **Suppliers · Retail KPI Tracker**.
5. The day closes with a line on **Diary · Primeworks**.
6. Settings is where the owner changes the logo, the Sweden tax, or the SEK label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Primeworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Primeworks uses it for the desk assistant: draft a reply, summarize **Diary · Primeworks**, or turn a retail note into a customer message in the language of Sweden.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Primeworks uses it when a SEK document has to print in the script Stockholm actually uses. An invoice prefix `PRIM-0067`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Retail KPI Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Retail KPI Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Primeworks in Stockholm
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in SEK
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Sweden and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

