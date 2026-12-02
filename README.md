# Velvetworks

Velvetworks in Lisbon: For retail in Lisbon, Velvetworks uses User Roles Retail instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Velvetworks](docs/screenshots/dashboard.svg)

User Roles Retail is the retail desk Velvetworks runs in Lisbon, Portugal. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as IVA at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Velvetworks
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `VELV-0064`
- Three roles: owner, lead, and floor
- Sample rows that name Velvetworks and are not the rows of another app
- Chat on the public site
- Portugal profile: EUR, IVA 23%, timezone Europe/Lisbon, locale pt_PT, address 164 Avenida da Liberdade
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Velvetworks uses User Roles Retail to keep the day's work in Lisbon: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `VELV-0064`

This copy is seeded for Portugal (EUR, IVA 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Velvetworks only.

## Books

### User Roles Retail

Table `b0064_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Floor note** (`floor_note`, text)
- **Location** (`location_name`, string)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- User Roles Retail record 1 · Elena Moreau Velvetworks · Velvetworks · 1256.00
- User Roles Retail record 2 · Jonas Costa Velvetworks · Velvetworks · 1280.00
- User Roles Retail record 3 · Ines Moreau Velvetworks · Velvetworks · 1304.00
- User Roles Retail record 4 · Hugo Costa Velvetworks · Velvetworks · 1328.00

### Accounts · User Roles Retail

Table `b0064_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Last visit** (`last_visit_on`, date)
- **Account note** (`account_note`, text)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- User Roles Retail party 1 · Greta Moreau Velvetworks · Velvetworks · 1267.00
- User Roles Retail party 2 · Luca Costa Velvetworks · Velvetworks · 1291.00
- User Roles Retail party 3 · Freya Moreau Velvetworks · Velvetworks · 1315.00
- User Roles Retail party 4 · Mateo Costa Velvetworks · Velvetworks · 1339.00

### Money · Velvetworks

Table `b0064_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- User Roles Retail cash 1 · Clara Moreau Velvetworks · Velvetworks · 1278.00
- User Roles Retail cash 2 · Soren Costa Velvetworks · Velvetworks · 1302.00
- User Roles Retail cash 3 · Petra Moreau Velvetworks · Velvetworks · 1326.00
- User Roles Retail cash 4 · Nolan Costa Velvetworks · Velvetworks · 1350.00

### Crew · Lisbon

Table `b0064_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Language** (`language_name`, string)

Sample rows already loaded:

- User Roles Retail crew 1 · Elena Moreau Velvetworks · Velvetworks · 1289.00
- User Roles Retail crew 2 · Jonas Costa Velvetworks · Velvetworks · 1313.00
- User Roles Retail crew 3 · Ines Moreau Velvetworks · Velvetworks · 1337.00
- User Roles Retail crew 4 · Hugo Costa Velvetworks · Velvetworks · 1361.00

### Suppliers · User Roles Retail

Table `b0064_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- User Roles Retail supply 1 · Greta Moreau Velvetworks · Velvetworks · 1300.00
- User Roles Retail supply 2 · Luca Costa Velvetworks · Velvetworks · 1324.00
- User Roles Retail supply 3 · Freya Moreau Velvetworks · Velvetworks · 1348.00
- User Roles Retail supply 4 · Mateo Costa Velvetworks · Velvetworks · 1372.00

### Diary · Velvetworks

Table `b0064_diary`.

- **Entry** (`entry_title`, string)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)

Sample rows already loaded:

- User Roles Retail diary 1 · Clara Moreau Velvetworks · Velvetworks · 1311.00
- User Roles Retail diary 2 · Soren Costa Velvetworks · Velvetworks · 1335.00
- User Roles Retail diary 3 · Petra Moreau Velvetworks · Velvetworks · 1359.00
- User Roles Retail diary 4 · Nolan Costa Velvetworks · Velvetworks · 1383.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Velvetworks Owner | admin@example.com | password | Every book, settings, and users |
| Elena Moreau Velvetworks | manager@user-roles-retail.test | password | Money, crew, and suppliers |
| Jonas Costa Velvetworks | staff@user-roles-retail.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **User Roles Retail**. The first sample already there is “User Roles Retail record 1 · Elena Moreau Velvetworks · Velvetworks”.
3. The lead checks **Money · Velvetworks** and marks what was paid.
4. Crew changes go on **Crew · Lisbon**. Supplier changes go on **Suppliers · User Roles Retail**.
5. The day closes with a line on **Diary · Velvetworks**.
6. Settings is where the owner changes the logo, the Portugal tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Velvetworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Velvetworks uses it for the desk assistant: draft a reply, summarize **Diary · Velvetworks**, or turn a retail note into a customer message in the language of Portugal.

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

Velvetworks uses it when a EUR document has to print in the script Lisbon actually uses. An invoice prefix `VELV-0064`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for User Roles Retail stay readable in the local script. A post, a knowledge article, or a record title from **User Roles Retail** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Velvetworks in Lisbon
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Portugal and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

