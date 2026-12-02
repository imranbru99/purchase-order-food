# Copperdesk

Copperdesk keeps Purchase Order Food on one screen so a restaurant team in Berlin can see jobs, stock, and cash together.

![Dashboard of Copperdesk](docs/screenshots/dashboard.svg)

Purchase Order Food is the restaurant desk Copperdesk runs in Berlin, Germany. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as MwSt at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Copperdesk
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `COPP-0107`
- Three roles: owner, lead, and floor
- Sample rows that name Copperdesk and are not the rows of another app
- Chat on the public site
- Germany profile: EUR, MwSt 19%, timezone Europe/Berlin, locale de_DE, address 207 Friedrichstrasse
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Copperdesk uses Purchase Order Food to keep the day's work in Berlin: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, MwSt, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `COPP-0107`

This copy is seeded for Germany (EUR, MwSt 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Copperdesk only.

## Books

### Purchase Order Food

Table `b0107_record`.

- **Purchase order number** (`po_number`, string)
- **Vendor** (`vendor_name`, string)
- **Needed by** (`needed_by`, date)
- **PO state** (`po_state`, select)
- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)

Sample rows already loaded:

- Purchase Order Food record 1 · Elena Vogel Copperdesk · Copperdesk · 2073.00
- Purchase Order Food record 2 · Jonas Novak Copperdesk · Copperdesk · 2097.00
- Purchase Order Food record 3 · Ines Vogel Copperdesk · Copperdesk · 2121.00
- Purchase Order Food record 4 · Hugo Novak Copperdesk · Copperdesk · 2145.00

### Accounts · Purchase Order Food

Table `b0107_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Guest note** (`guest_note`, text)
- **Customer since** (`since_on`, date)
- **Priority** (`priority_band`, select)

Sample rows already loaded:

- Purchase Order Food party 1 · Greta Vogel Copperdesk · Copperdesk · 2084.00
- Purchase Order Food party 2 · Luca Novak Copperdesk · Copperdesk · 2108.00
- Purchase Order Food party 3 · Freya Vogel Copperdesk · Copperdesk · 2132.00
- Purchase Order Food party 4 · Mateo Novak Copperdesk · Copperdesk · 2156.00

### Money · Copperdesk

Table `b0107_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Purchase Order Food cash 1 · Clara Vogel Copperdesk · Copperdesk · 2095.00
- Purchase Order Food cash 2 · Soren Novak Copperdesk · Copperdesk · 2119.00
- Purchase Order Food cash 3 · Petra Vogel Copperdesk · Copperdesk · 2143.00
- Purchase Order Food cash 4 · Nolan Novak Copperdesk · Copperdesk · 2167.00

### Crew · Berlin

Table `b0107_crew`.

- **Person** (`crew_name`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Skill** (`skill_name`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Purchase Order Food crew 1 · Elena Vogel Copperdesk · Copperdesk · 2106.00
- Purchase Order Food crew 2 · Jonas Novak Copperdesk · Copperdesk · 2130.00
- Purchase Order Food crew 3 · Ines Vogel Copperdesk · Copperdesk · 2154.00
- Purchase Order Food crew 4 · Hugo Novak Copperdesk · Copperdesk · 2178.00

### Suppliers · Purchase Order Food

Table `b0107_supply`.

- **Supplier** (`supplier_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Quality ok** (`quality_ok`, bool)
- **Tax number** (`tax_number`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Purchase Order Food supply 1 · Greta Vogel Copperdesk · Copperdesk · 2117.00
- Purchase Order Food supply 2 · Luca Novak Copperdesk · Copperdesk · 2141.00
- Purchase Order Food supply 3 · Freya Vogel Copperdesk · Copperdesk · 2165.00
- Purchase Order Food supply 4 · Mateo Novak Copperdesk · Copperdesk · 2189.00

### Diary · Copperdesk

Table `b0107_diary`.

- **Entry** (`entry_title`, string)
- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Purchase Order Food diary 1 · Clara Vogel Copperdesk · Copperdesk · 2128.00
- Purchase Order Food diary 2 · Soren Novak Copperdesk · Copperdesk · 2152.00
- Purchase Order Food diary 3 · Petra Vogel Copperdesk · Copperdesk · 2176.00
- Purchase Order Food diary 4 · Nolan Novak Copperdesk · Copperdesk · 2200.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Copperdesk Owner | admin@example.com | password | Every book, settings, and users |
| Elena Vogel Copperdesk | manager@purchase-order-food.test | password | Money, crew, and suppliers |
| Jonas Novak Copperdesk | staff@purchase-order-food.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Purchase Order Food**. The first sample already there is “Purchase Order Food record 1 · Elena Vogel Copperdesk · Copperdesk”.
3. The lead checks **Money · Copperdesk** and marks what was paid.
4. Crew changes go on **Crew · Berlin**. Supplier changes go on **Suppliers · Purchase Order Food**.
5. The day closes with a line on **Diary · Copperdesk**.
6. Settings is where the owner changes the logo, the Germany tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Copperdesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Copperdesk uses it for the desk assistant: draft a reply, summarize **Diary · Copperdesk**, or turn a restaurant note into a customer message in the language of Germany.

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

Copperdesk uses it when a EUR document has to print in the script Berlin actually uses. An invoice prefix `COPP-0107`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Purchase Order Food stay readable in the local script. A post, a knowledge article, or a record title from **Purchase Order Food** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Copperdesk in Berlin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Germany and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

