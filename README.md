# Yarrowpoint

Nairobi is where Yarrowpoint put Business Control. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Yarrowpoint](docs/screenshots/dashboard.svg)

Business Control is the local business desk Yarrowpoint runs in Nairobi, Kenya. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in KES. Tax is seeded as VAT at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Yarrowpoint
- Admin at `/admin` with a dashboard that counts every book in KES
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `YARR-0950`
- Three roles: owner, lead, and floor
- Sample rows that name Yarrowpoint and are not the rows of another app
- Chat on the public site
- Kenya profile: KES, VAT 16%, timezone Africa/Nairobi, locale en_KE, address 1050 Kenyatta Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Yarrowpoint uses Business Control to keep the day's work in Nairobi: the main record, the people who pay, the money in KES, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `YARR-0950`

This copy is seeded for Kenya (KES, VAT 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Yarrowpoint only.

## Books

### Business Control

Table `b0950_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Finished** (`finished`, bool)
- **Balance** (`balance_due`, decimal)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Business Control record 1 · Amara Boateng Yarrowpoint · Yarrowpoint · 3690.00
- Business Control record 2 · Chika Osei Yarrowpoint · Yarrowpoint · 3714.00
- Business Control record 3 · Kwame Boateng Yarrowpoint · Yarrowpoint · 3738.00
- Business Control record 4 · Amina Osei Yarrowpoint · Yarrowpoint · 3762.00

### Accounts · Business Control

Table `b0950_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Opened** (`opened_on`, date)
- **Window end** (`window_end`, datetime)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Business Control party 1 · Jelani Boateng Yarrowpoint · Yarrowpoint · 3701.00
- Business Control party 2 · Zuri Osei Yarrowpoint · Yarrowpoint · 3725.00
- Business Control party 3 · Kofi Boateng Yarrowpoint · Yarrowpoint · 3749.00
- Business Control party 4 · Ayo Osei Yarrowpoint · Yarrowpoint · 3773.00

### Money · Yarrowpoint

Table `b0950_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Receipt sent** (`receipt_sent`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Business Control cash 1 · Imani Boateng Yarrowpoint · Yarrowpoint · 3712.00
- Business Control cash 2 · Thabo Osei Yarrowpoint · Yarrowpoint · 3736.00
- Business Control cash 3 · Nia Boateng Yarrowpoint · Yarrowpoint · 3760.00
- Business Control cash 4 · Sefu Osei Yarrowpoint · Yarrowpoint · 3784.00

### Crew · Nairobi

Table `b0950_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Business Control crew 1 · Amara Boateng Yarrowpoint · Yarrowpoint · 3723.00
- Business Control crew 2 · Chika Osei Yarrowpoint · Yarrowpoint · 3747.00
- Business Control crew 3 · Kwame Boateng Yarrowpoint · Yarrowpoint · 3771.00
- Business Control crew 4 · Amina Osei Yarrowpoint · Yarrowpoint · 3795.00

### Suppliers · Business Control

Table `b0950_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Business Control supply 1 · Jelani Boateng Yarrowpoint · Yarrowpoint · 3734.00
- Business Control supply 2 · Zuri Osei Yarrowpoint · Yarrowpoint · 3758.00
- Business Control supply 3 · Kofi Boateng Yarrowpoint · Yarrowpoint · 3782.00
- Business Control supply 4 · Ayo Osei Yarrowpoint · Yarrowpoint · 3806.00

### Diary · Yarrowpoint

Table `b0950_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Follow up** (`follow_up_on`, date)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Business Control diary 1 · Imani Boateng Yarrowpoint · Yarrowpoint · 3745.00
- Business Control diary 2 · Thabo Osei Yarrowpoint · Yarrowpoint · 3769.00
- Business Control diary 3 · Nia Boateng Yarrowpoint · Yarrowpoint · 3793.00
- Business Control diary 4 · Sefu Osei Yarrowpoint · Yarrowpoint · 3817.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Yarrowpoint Owner | admin@example.com | password | Every book, settings, and users |
| Amara Boateng Yarrowpoint | manager@business-control.test | password | Money, crew, and suppliers |
| Chika Osei Yarrowpoint | staff@business-control.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Business Control**. The first sample already there is “Business Control record 1 · Amara Boateng Yarrowpoint · Yarrowpoint”.
3. The lead checks **Money · Yarrowpoint** and marks what was paid.
4. Crew changes go on **Crew · Nairobi**. Supplier changes go on **Suppliers · Business Control**.
5. The day closes with a line on **Diary · Yarrowpoint**.
6. Settings is where the owner changes the logo, the Kenya tax, or the KES label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Yarrowpoint.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Yarrowpoint uses it for the desk assistant: draft a reply, summarize **Diary · Yarrowpoint**, or turn a local business note into a customer message in the language of Kenya.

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

Yarrowpoint uses it when a KES document has to print in the script Nairobi actually uses. An invoice prefix `YARR-0950`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Business Control stay readable in the local script. A post, a knowledge article, or a record title from **Business Control** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Yarrowpoint in Nairobi
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in KES
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Kenya and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

