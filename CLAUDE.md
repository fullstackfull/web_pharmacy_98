# Syria Cosmetics: the website, the panels and the server of the apps

Lavkoo's STANDING DEVELOPMENT DELEGATION (`docs/gcc/AUTONOMOUS_DEVELOPMENT_CHARTER.md`) was given for Lavkoo's three repositories. It grants
nothing in this one, where the owner is asked first. `docs/gcc` is the record of how the platform was developed there: it is here because the tests
and the tools read it, and no task, approval or date in it is one of this shop.

The shop stands at https://pharmacysyria.com. Its customers' app is https://github.com/fullstackfull/syria_cosmatic_new98_app, its sellers' app
https://github.com/fullstackfull/sellersyria_new_98_app.

## What needs the owner's word every time

Merging into `main`, publishing, the live database and its migrations, real payments, shipments and messages, keys and passwords, a force push, the application ids
and versions of the apps, and taking away anything a person can do in the shop today. A test is not weakened or skipped to make it pass.

## Project Rules
@.claude/rules/translate.md
@.claude/rules/response-style.md
@.claude/rules/coding-standards.md
@.claude/rules/auction-ui.md

## Commands

### Artisan
- `php artisan serve` — dev server
- `php artisan migrate` — apply pending migrations (see Database note below)
- `php artisan optimize:clear` — clear all caches
- `php artisan generate:entity {name}` — scaffold model + repo interface + impl
- `php artisan file:permission` — fix storage permissions after deployment

### Frontend (Laravel Mix 5)
- `npm run dev` / `npm run watch` / `npm run prod`

## Database
**Critical:** Never run `php artisan migrate` on an empty database. Import `installation/backup/database.sql` first, then migrate.

## Architecture

**Flow:** Controller → Service → Repository → Model. Controllers are thin; logic lives in `app/Services/`. Repos in `app/Contracts/Repositories/`. Helpers in `app/Utils/`.

**Routes** (non-standard, loaded by `app/Providers/RouteServiceProvider.php`):
- Admin: `routes/admin/routes.php`
- Vendor: `routes/vendor/routes.php`
- Web: `routes/web/routes.php`
- API v1/v2: `routes/rest_api/v{1,2}/api.php`
- API v3 seller: `routes/rest_api/v3/seller.php`
- Each `Modules/` dir has its own RouteServiceProvider.

**Modules** (`nwidart/laravel-modules`): each is a self-contained mini-app. `modules_statuses.json` enables five — `Blog`, `Gateways`, `TaxModule`, `AI`, `Auction` — but only `Modules/AI`, `Modules/Blog` and `Modules/TaxModule` are in this repository. `Modules/Gateways` is gitignored (`.gitignore:25`); `Modules/Auction` was never committed on any ref, so its classes exist in no checkout and `getCheckAddonPublishedStatus(moduleName: 'Auction')` answers 0. Every reference to an absent add-on's code asks that helper first — `tests/Unit/Architecture/EveryCallOfAnAbsentAddonsCodeAsksWhetherItIsPublishedTest.php` pins all 83, excepting the two dormant `auctionProduct()` relations on `Brand` and `Category`.

**Bootstrap:** `AppServiceProvider` loads themes, settings, payment configs, and add-on states from DB at boot. Many behaviors are DB-driven, not code-driven.

**AI Module:** `Modules/AI/AIProviders/AIProviderManager.php` selects active provider (OpenAI/Claude) from DB config.

**Addresses:** one central system — regions/cities live in `address_regions` / `address_cities` (ids, never names, are keys); couriers, warehouses and marketplaces are only mapped to them through `provider_city_mappings`. Saudi addresses use region + city + district + National Address; `zip` stays and is never derived from the National Address. Mode `off|soft|strict` is the `unified_address_mode` setting (`App\Services\Address\AddressSchema`); code ships dormant until its migrations run. All writes go through `ShippingAddressService`, orders keep an immutable copy (`AddressSnapshot`). Read `docs/address/README.md` before touching any address, city or provider-mapping code.

**Frontend:** Vue 2 + Bootstrap 4 + Laravel Mix 5 — intentionally legacy, be conservative.

## Design

One look for the website, both panels, the seller centre and the two apps. Before drawing or changing anything a person sees, read:
- `docs/design-system/README.md` — the look, the tokens, the parts (`x-k.*` in the panels, `x-lk.*` on the website), movement, words and figures, what a redesign may not lose, and what is checked before a page is done.
- `docs/design-references/README.md` — the owner's reference pictures and links, what was learnt from each, and the licence of every library. Read the licence before using anything of anybody else; paid work needs the owner's approval.
- `docs/design-system/register/README.md` — every page of the web with its design state. A new page needs its row (`php scripts/design/register.php build`), and `composed` is written only when the page has a composition of its own.

Sources of the look: `resources/assets/aura-panels/` (panels, built with `bash scripts/build-panels.sh`) and `resources/assets/aura/` (website, built with `bash scripts/build-look.sh`). Never edit the built files under `public/assets/aura-panels/` or `public/assets/aura/css|js`. Use a part that exists before drawing a new one; a new part is described in the design system in the same change.

## What is this shop's own

- **Its country** is Syria (SY, +963, SYP, Asia/Damascus), written once in `config/home.php`. The rows of every table keep it by default from the first
  migration on, so it is not moved afterwards. No list and no fallback in the code names a country of its own: ask `App\Services\Storefront\HomeCountry`.
- **Selling in several countries** is off and is turned on in the panel, under the storefronts (`App\Services\Storefront\MultiCountryMode`). While it is off nobody is
  shown a choice of country.
- **Its look** is written once in `brand/brand.json`: the names, the logo files, the colours by day and by night, and the letters. The sources of the look, the mails and the
  invoices follow it. After a change: `php scripts/brand/apply.php`, then the two build scripts named above.
- **The inner name** of the platform's parts is `aura`: folders, classes, the names of push topics. It is never shown to a person.
