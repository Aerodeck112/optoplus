# OPTO PLUS — instrucțiuni de proiect

Platforma Optoplus (optoplus.ro): magazin B2C (rame, ochelari compleți, lentile), lentile produse în laboratorul
propriu, configurator ghidat, portal B2B pentru clinici/cabinete/magazine de optică, CRM, producție, asistent,
CMS și actualizări ZIP semnate. Rulează pe hosting cPanel.

Citește întâi: `docs/ARHITECTURA.md`, `docs/SCHEMA-BD.md`, `docs/STATUS.md`, `docs/BACKLOG.md`,
`docs/INTREBARI.md`, `docs/audit/`.

## Reguli de neîncălcat

- Limba interfeței, mesajelor, documentației și comentariilor: **română cu diacritice** (ș, ț cu virgulă).
- **Nu inventa** prețuri, intervale de fabricație, termene, certificări, recenzii, garanții, număr de clienți,
  date de firmă, endpointuri sau scheme de furnizori. Ce nu e confirmat rămâne configurabil, marcat
  „neconfirmat” în date și în `docs/STATUS.md`.
- Lentilele **produse de Optoplus** (`made_in_house = true`) se separă de ramele și produsele comercializate.
  Nu sugera că Optoplus produce ramele sau mărcile din catalog.
- **Prețul vine numai din `PriceEngine`, validarea numai din `ConfigurationValidator`** (server). Nimic din
  browser sau din asistent nu stabilește un preț sau o compatibilitate.
- Rețetele sunt date privind sănătatea: criptate, fișiere private (în afara webroot, nume aleatoare), acces
  doar proprietar + personal cu permisiune, audit la consultare/descărcare. Nu ajung în loguri, analytics,
  marketing sau AI extern fără acord explicit configurat.
- O comandă cu rețetă nu devine „aprobată pentru producție” fără acțiunea unui specialist optic.
- Plata se marchează doar din webhook verificat / interogare la procesator / acțiune explicită auditată —
  niciodată din revenirea pe pagina de succes.
- Izolare strictă între organizațiile B2B (politici pe obiect, interogări filtrate pe organizație, fără cache
  public pentru prețuri private).
- Date fictive în teste și demo (`@demo.optoplus.invalid`, nume evident fictive). Seederul demo refuză producția.
- Nu modifica siteul vechi (WordPress) — doar citire.
- Autorizare pe server pentru fiecare acțiune (`permission:` pe rute + politici). Audit
  (`App\Core\Audit\Audit::log`) pentru date sensibile, prețuri, aprobări, exporturi. Fără parole, tokenuri,
  date de card sau conținutul rețetei în context/loguri.
- Fără Docker, root, Redis, Node pe server sau worker permanent; taskurile de fundal din cron
  (`ModuleServiceProvider::schedule()`, `withoutOverlapping()`, loturi limitate).
- HTML din CMS sanitizat cu HTMLPurifier; fără PHP/JS arbitrar.

## Structură și convenții

- Monolit modular: `app/Modules/<Modul>/` cu `ModuleServiceProvider.php` (descoperit automat),
  `routes/public.php`, `routes/panel.php` (prefix `/panou`, nume `panou.`, middleware `auth` + `panou`),
  `Views/` (namespace = cheia modulului), `Models/`, `Services/`, `Http/Controllers/`, `Policies/`, `Console/`.
- Modulul declară `permissions()`, `roleGrants()`, `navigation()`, `dashboardWidgets()`, `schedule()`.
  După permisiuni noi: `php artisan optoplus:sync-permissions` și `php artisan optoplus:permissions-matrix`.
- Bani: întregi în subunități (`App\Core\Support\Money`); catalogul e în RON. Procente în puncte de bază.
  Valute (1.0.17): siteul în maghiară afișează HUF, cel în engleză EUR, calculate din lei la cursul BNR
  (`Regions\Services\ExchangeRates`); `PriceEngine` calculează direct în valuta din `PricingContext`.
  Nu formata o sumă fără monedă: `Money::format($suma, true, $quote->currency / $order->currency)`, iar prețurile
  brute din catalog (lei) cu `Money::display()`. Panoul și B2B rămân în lei.
- Migrări în `database/migrations/`, prefix de dată pe modul (ordinea contează): `2026_01_01` core ·
  `2026_01_05` customers · `2026_02_*` cms · `2026_03_*` catalog · `2026_04_*` lenses · `2026_05_*` pricing ·
  `2026_06_*` configurator · `2026_07_*` notifications, shop, orders, payments, shipping, invoicing ·
  `2026_08_*` production · `2026_09_*` b2b · `2026_10_0*` crm, assistant, import · `2026_10_20` updates/backup.
  Numele de indici ≤ 64 caractere (MariaDB).
- **Migrările rulează în timpul actualizării cu codul versiunii VECHI în memorie** (actualizatorul le aplică în
  procesul curent; pe cPanel nu avem garanția `proc_open`). O migrare nu are voie să depindă de clase noi sau
  modificate în aceeași versiune: folosește doar `Schema`/`DB` sau modele neschimbate; dacă are nevoie de o
  clasă nouă, o încarcă explicit cu `require_once dirname(__DIR__, 2).'/app/...'` (vezi
  `2026_11_02_000100_refresh_home_and_production_content.php`). Dacă o clasă există deja în versiunea veche,
  `class_exists()` o găsește pe cea veche: nu adăuga metode noi la ea pentru migrări, ci creează o clasă nouă
  (ex. `PartnersPageRefresh`). Testează fiecare pachet pe simularea cPanel
  (actualizare reală peste versiunea anterioară), nu doar cu `php artisan test`.
- Panou: `@extends('layouts.panou')`, componente `x-panou.*`. Site public: `@extends('layouts.site')`,
  CSS `resources/css/site.css` (tokeni pe `:root`), JS pe pagină în `resources/js/site/<nume>.js`
  (`data-module`). CSP cu nonce: scripturile inline au `nonce="{{ app('csp-nonce') }}"`; preferă fișiere JS.
- Teste: PHPUnit pe MariaDB (`optoplus_test`), `tests/Feature/<Modul>/`. Rulează `php artisan test` înainte de
  fiecare commit.
- Limbi (1.0.15): siteul public se scrie în română; engleza (`/en/`) și maghiara (`/hu/`) vin din dicționarul
  `translations` (modulul I18n), aplicat paginii la afișare. Orice text nou vizibil clientului primește traducerea
  în `database/content/i18n/en.json` și `hu.json` (cifrele ca {0}, {1}…; {t} = parte variabilă). Textele afișate
  din JavaScript trec prin `JsStrings`. Textele juridice nu se traduc.
  Fișierele JSON se încarcă în bază doar din migrări: o versiune care adaugă traduceri are o migrare care
  rulează `TranslationSeed::run(dirname(__DIR__, 2).'/database/content/i18n')` (dosarul explicit, vezi 1.0.16).

## Skilluri de proiect (`.claude/skills/`)

Preluate din repository-ul `elgarom` (2026-11-07): `frontend-design`, `gsap-*` (core, timeline, scrolltrigger,
performance) și `threejs-*` (core, geometry, materials, lighting, animation, performance). Regulile de mai sus
au prioritate față de ele:
- GSAP / Three.js se instalează cu `npm` și se împachetează cu Vite (fără CDN: CSP-ul permite doar scripturi
  proprii) și se încarcă doar pe paginile care le folosesc (`data-module`), nu în pachetul comun.
- Orice animație respectă `prefers-reduced-motion` (`gsap.matchMedia()`), iar pagina funcționează și fără JS.
- Scenele 3D (ex. o lentilă care se rotește) au o imagine statică de rezervă și nu încetinesc telefoanele
  (fără umbre/HDR grele; o singură scenă pe pagină).
- `frontend-design` nu schimbă identitatea Optoplus (bleumarinul logo-ului, Hanken Grotesk, stilul de magazin
  din 1.0.12 — `docs/DIRECTIE-VIZUALA.md`); se aplică în interiorul ei.

## Mediu local

```
mysqld_safe --user=mysql &           # MariaDB 10.11 (optoplus / optoplus_dev; baze optoplus, optoplus_test)
composer install && npm ci && npm run build
php artisan migrate:fresh --seed
php artisan db:seed --class='Database\Seeders\Demo\DemoSeeder'
php artisan optoplus:import:woocommerce database/content/woocommerce/wc-product-export-2026-10-29.csv --commit
php artisan serve                    # / site, /panou/autentificare — conturi demo în docs/DEMO.md
```

## Sarcină deschisă: conectarea cu panoul VITIM AI

La următoarea versiune a proiectului, leagă conectorul `app/Support/Vitim.php` de aplicație, după pașii din
`docs/INTEGRARE-VITIM-AI.md`: configurare, rută, middleware, semnal orar, un test, apoi pachetul de actualizare.
Fișierul este deja în depozit și nu face nimic până atunci. Respectă regulile despre datele personale din acel
document. După lansare, șterge această secțiune.
