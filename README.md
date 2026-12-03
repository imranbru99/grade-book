# Umberandco

Umberandco keeps Grade Book on one screen so a education team in Dubai can see jobs, stock, and cash together.

![Dashboard of Umberandco](docs/screenshots/dashboard.svg)

Grade Book is the education desk Umberandco runs in Dubai, United Arab Emirates. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in AED. Tax is seeded as VAT at 5%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Umberandco
- Admin at `/admin` with a dashboard that counts every book in AED
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `UMBE-0347`
- Three roles: owner, lead, and floor
- Sample rows that name Umberandco and are not the rows of another app
- Chat on the public site
- United Arab Emirates profile: AED, VAT 5%, timezone Asia/Dubai, locale en_AE, address 447 Sheikh Zayed Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Umberandco uses Grade Book to keep the day's work in Dubai: the main record, the people who pay, the money in AED, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `UMBE-0347`

This copy is seeded for United Arab Emirates (AED, VAT 5%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Umberandco only.

## Books

### Grade Book

Table `b0347_record`.

- **Learner code** (`student_code`, string)
- **Course** (`course_name`, string)
- **Fee balance** (`fee_balance`, decimal)
- **Amount** (`money_amount`, decimal)
- **Handler** (`handler_name`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Grade Book record 1 · Omar Rahal Umberandco · Umberandco · 1833.00
- Grade Book record 2 · Layla Farouk Umberandco · Umberandco · 1857.00
- Grade Book record 3 · Hassan Rahal Umberandco · Umberandco · 1881.00
- Grade Book record 4 · Yara Farouk Umberandco · Umberandco · 1905.00

### Accounts · Grade Book

Table `b0347_party`.

- **Learner** (`learner_name`, string)
- **Guardian** (`guardian_name`, string)
- **Attendance** (`attendance_pct`, int)
- **Enrolled** (`enrolled_on`, date)
- **Contact** (`contact_name`, string)
- **Opened** (`opened_on`, date)

Sample rows already loaded:

- Grade Book party 1 · Karim Rahal Umberandco · Umberandco · 1844.00
- Grade Book party 2 · Hiba Farouk Umberandco · Umberandco · 1868.00
- Grade Book party 3 · Samir Rahal Umberandco · Umberandco · 1892.00
- Grade Book party 4 · Dina Farouk Umberandco · Umberandco · 1916.00

### Money · Umberandco

Table `b0347_cash`.

- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Issued** (`issued_on`, date)
- **Paid** (`paid_amount`, decimal)

Sample rows already loaded:

- Grade Book cash 1 · Rashid Rahal Umberandco · Umberandco · 1855.00
- Grade Book cash 2 · Salma Farouk Umberandco · Umberandco · 1879.00
- Grade Book cash 3 · Farid Rahal Umberandco · Umberandco · 1903.00
- Grade Book cash 4 · Amira Farouk Umberandco · Umberandco · 1927.00

### Crew · Dubai

Table `b0347_crew`.

- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)

Sample rows already loaded:

- Grade Book crew 1 · Omar Rahal Umberandco · Umberandco · 1866.00
- Grade Book crew 2 · Layla Farouk Umberandco · Umberandco · 1890.00
- Grade Book crew 3 · Hassan Rahal Umberandco · Umberandco · 1914.00
- Grade Book crew 4 · Yara Farouk Umberandco · Umberandco · 1938.00

### Suppliers · Grade Book

Table `b0347_supply`.

- **Currency** (`currency_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Grade Book supply 1 · Karim Rahal Umberandco · Umberandco · 1877.00
- Grade Book supply 2 · Hiba Farouk Umberandco · Umberandco · 1901.00
- Grade Book supply 3 · Samir Rahal Umberandco · Umberandco · 1925.00
- Grade Book supply 4 · Dina Farouk Umberandco · Umberandco · 1949.00

### Diary · Umberandco

Table `b0347_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Grade Book diary 1 · Rashid Rahal Umberandco · Umberandco · 1888.00
- Grade Book diary 2 · Salma Farouk Umberandco · Umberandco · 1912.00
- Grade Book diary 3 · Farid Rahal Umberandco · Umberandco · 1936.00
- Grade Book diary 4 · Amira Farouk Umberandco · Umberandco · 1960.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Umberandco Owner | admin@example.com | password | Every book, settings, and users |
| Omar Rahal Umberandco | manager@grade-book.test | password | Money, crew, and suppliers |
| Layla Farouk Umberandco | staff@grade-book.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Grade Book**. The first sample already there is “Grade Book record 1 · Omar Rahal Umberandco · Umberandco”.
3. The lead checks **Money · Umberandco** and marks what was paid.
4. Crew changes go on **Crew · Dubai**. Supplier changes go on **Suppliers · Grade Book**.
5. The day closes with a line on **Diary · Umberandco**.
6. Settings is where the owner changes the logo, the United Arab Emirates tax, or the AED label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Umberandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Umberandco uses it for the desk assistant: draft a reply, summarize **Diary · Umberandco**, or turn a education note into a customer message in the language of United Arab Emirates.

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

Umberandco uses it when a AED document has to print in the script Dubai actually uses. An invoice prefix `UMBE-0347`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Grade Book stay readable in the local script. A post, a knowledge article, or a record title from **Grade Book** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Umberandco in Dubai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this education desk
- Print a Unicode PDF of a record in AED
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for United Arab Emirates and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

