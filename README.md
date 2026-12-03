# Cleartable

Cleartable in Medellin: For real estate in Medellin, Cleartable uses Client Portal Property instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Cleartable](docs/screenshots/dashboard.svg)

Client Portal Property is the real estate desk Cleartable runs in Medellin, Colombia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in COP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Cleartable
- Admin at `/admin` with a dashboard that counts every book in COP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CLEA-0424`
- Three roles: owner, lead, and floor
- Sample rows that name Cleartable and are not the rows of another app
- Chat on the public site
- Colombia profile: COP, IVA 19%, timezone America/Bogota, locale es_CO, address 524 Carrera 70
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Cleartable uses Client Portal Property to keep the day's work in Medellin: the main record, the people who pay, the money in COP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CLEA-0424`

This copy is seeded for Colombia (COP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Cleartable only.

## Books

### Client Portal Property

Table `b0424_record`.

- **Property code** (`property_code`, string)
- **Address** (`address_line`, string)
- **Available** (`available_on`, date)
- **Property state** (`property_state`, select)
- **Amount** (`money_amount`, decimal)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Client Portal Property record 1 · Mateo Santos Cleartable · Cleartable · 3296.00
- Client Portal Property record 2 · Sofia Oliveira Cleartable · Cleartable · 3320.00
- Client Portal Property record 3 · Camila Santos Cleartable · Cleartable · 3344.00
- Client Portal Property record 4 · Andre Oliveira Cleartable · Cleartable · 3368.00

### Accounts · Client Portal Property

Table `b0424_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Customer since** (`since_on`, date)
- **Location** (`location_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Client Portal Property party 1 · Lucia Santos Cleartable · Cleartable · 3307.00
- Client Portal Property party 2 · Diego Oliveira Cleartable · Cleartable · 3331.00
- Client Portal Property party 3 · Valentina Santos Cleartable · Cleartable · 3355.00
- Client Portal Property party 4 · Noah Oliveira Cleartable · Cleartable · 3379.00

### Money · Cleartable

Table `b0424_cash`.

- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Client Portal Property cash 1 · Isabella Santos Cleartable · Cleartable · 3318.00
- Client Portal Property cash 2 · Leo Oliveira Cleartable · Cleartable · 3342.00
- Client Portal Property cash 3 · Maya Santos Cleartable · Cleartable · 3366.00
- Client Portal Property cash 4 · Owen Oliveira Cleartable · Cleartable · 3390.00

### Crew · Medellin

Table `b0424_crew`.

- **Emergency contact** (`emergency_name`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)

Sample rows already loaded:

- Client Portal Property crew 1 · Mateo Santos Cleartable · Cleartable · 3329.00
- Client Portal Property crew 2 · Sofia Oliveira Cleartable · Cleartable · 3353.00
- Client Portal Property crew 3 · Camila Santos Cleartable · Cleartable · 3377.00
- Client Portal Property crew 4 · Andre Oliveira Cleartable · Cleartable · 3401.00

### Suppliers · Client Portal Property

Table `b0424_supply`.

- **Currency** (`currency_code`, string)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Client Portal Property supply 1 · Lucia Santos Cleartable · Cleartable · 3340.00
- Client Portal Property supply 2 · Diego Oliveira Cleartable · Cleartable · 3364.00
- Client Portal Property supply 3 · Valentina Santos Cleartable · Cleartable · 3388.00
- Client Portal Property supply 4 · Noah Oliveira Cleartable · Cleartable · 3412.00

### Diary · Cleartable

Table `b0424_diary`.

- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- Client Portal Property diary 1 · Isabella Santos Cleartable · Cleartable · 3351.00
- Client Portal Property diary 2 · Leo Oliveira Cleartable · Cleartable · 3375.00
- Client Portal Property diary 3 · Maya Santos Cleartable · Cleartable · 3399.00
- Client Portal Property diary 4 · Owen Oliveira Cleartable · Cleartable · 3423.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Cleartable Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Santos Cleartable | manager@client-portal-property.test | password | Money, crew, and suppliers |
| Sofia Oliveira Cleartable | staff@client-portal-property.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Client Portal Property**. The first sample already there is “Client Portal Property record 1 · Mateo Santos Cleartable · Cleartable”.
3. The lead checks **Money · Cleartable** and marks what was paid.
4. Crew changes go on **Crew · Medellin**. Supplier changes go on **Suppliers · Client Portal Property**.
5. The day closes with a line on **Diary · Cleartable**.
6. Settings is where the owner changes the logo, the Colombia tax, or the COP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Cleartable.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Cleartable uses it for the desk assistant: draft a reply, summarize **Diary · Cleartable**, or turn a real estate note into a customer message in the language of Colombia.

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

Cleartable uses it when a COP document has to print in the script Medellin actually uses. An invoice prefix `CLEA-0424`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Client Portal Property stay readable in the local script. A post, a knowledge article, or a record title from **Client Portal Property** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Cleartable in Medellin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this real estate desk
- Print a Unicode PDF of a record in COP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Colombia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

