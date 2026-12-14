# SEO audit: OD REČI DO REČI (decembar 2026)

Urađeno po dva skill-a: **seo-potentials-audit** (tehnika, indeksacija, on-page, schema) i **ai-seo-content-guidelines** (sadržaj spreman za citiranje u Google AI odgovorima, ChatGPT-u i Perplexity-ju).
Sve je mereno lokalno (`localhost:10010`). Posle objave na produkciji treba ponoviti proveru sa pravim podacima: Search Console, Bing i analitika.

## 1. Šta je urađeno

### Tehnika i indeksacija

| Kod | Problem (pre) | Rešenje (posle) |
|---|---|---|
| C10 | `/category/uncategorized/`, arhive po datumu i autoru vraćale su 200 i praznu stranu (soft 404) | Sajt nema blog, pa sve te arhive vraćaju **404** (`inc/crawl.php`) |
| C9 | `/feed/` i `/comments/feed/` vraćali su 200, a linkovi ka feed-u stajali su u `<head>` | Feed-ovi vraćaju 404, a linkovi su uklonjeni |
| C7 | `/O-NAMA/` je vraćao 200, pa je ista strana imala dupli URL | Putanje sa velikim slovima idu **301** na mala slova; query string se zadržava |
| C13 | Pretraga na sajtu | `noindex, nofollow` |
| C5 | Podrazumevani WordPress robots.txt | Novi robots.txt: blokiran `/wp-admin/`, eksplicitno dozvoljeni OAI-SearchBot, GPTBot, ChatGPT-User, Google-Extended, PerplexityBot i Bingbot; dodata linija `Sitemap:` |
| C11 | Sitemap | Yoast `sitemap_index.xml` sa samo 7 stranica i datumom poslednje izmene |
| Bezbednost | `/wp-json/wp/v2/users` otkrivao je korisnička imena | Endpoint je dostupan samo ulogovanim korisnicima |
| B5 | Dva menija u kodu (desktop i mobilni) | **Jedan** `<nav>`: na telefonu se otvara kao bočni panel, od `lg` širine stoji u redu |
| E4 | H2 „Brzi linkovi” i „Kontakt” u podnožju | Pretvoreni u `<p>`; H2 su sada samo naslovi sadržaja |

### On-page (Yoast SEO modul)

- Instaliran je **Yoast SEO**. On upravlja title-om, meta opisom, OG tagovima, canonical-om, robots meta tagom i sitemap-om.
- JSON-LD graf ostaje temin, jer je potpuniji od Yoast-ovog. Yoast schema je isključena, pa na stranici postoji samo **jedan** graf (`inc/yoast.php`).
- Temin ACF „SEO” box je sakriven dok je Yoast aktivan, tako da postoji samo jedno mesto za uređivanje SEO podataka.
- Pravila iz skill-a (E1, E3, E8):
  - glavna ključna reč stoji na početku;
  - brend se navodi jednom na kraju, posle `|`;
  - title ima do 60 znakova;
  - meta opis ima do 155 znakova i nosi konkretne činjenice (grupe 4–6, 90 min, cena, adresa, telefon);
  - og:title i og:description su isti kao title i meta opis.

| Stranica | Title (znakova) | Meta opis (znakova) | Fokus ključna reč |
|---|---|---|---|
| Početna | Priprema za malu maturu Beograd \| OD REČI DO REČI (49) | 147 | priprema za malu maturu |
| O nama | Edukativni centar Voždovac, Beograd \| OD REČI DO REČI (53) | 150 | edukativni centar Voždovac |
| Predmeti | Časovi srpskog jezika i matematike \| OD REČI DO REČI (52) | 150 | časovi srpskog jezika i matematike |
| Pripremna nastava | Pripremna nastava za malu maturu \| OD REČI DO REČI (50) | 153 | pripremna nastava za malu maturu |
| Paketi | Cene časova i paketi za malu maturu \| OD REČI DO REČI (53) | 146 | cene časova za malu maturu |
| Galerija | Galerija učionica na Voždovcu \| OD REČI DO REČI (47) | 134 | učionice OD REČI DO REČI |
| Kontakt | Kontakt i upis na pripremnu nastavu \| OD REČI DO REČI (53) | 135 | upis na pripremnu nastavu |

### Sadržaj za AI pretragu

Svi tekstovi se menjaju iz admina (ACF), a seed (`bin/seed.php`) ih upisuje. Nije izmišljena nijedna brojka, citat ni ocena: korišćene su samo činjenice koje već stoje na sajtu.

- **Česta pitanja:** svaki odgovor je proširen na 43–47 reči (cilj skill-a je 40–80).
- **„Kako radimo”:** dodat je direktan odgovor od oko 45 reči odmah ispod naslova; novo polje „Kratak odgovor”. Podnaslov „Priprema za malu maturu” postao je deo H2.
- **„Šta učimo”:** isti princip, novo polje „Kratak odgovor „Šta učimo””.
- **„Ko smo mi”:** uvod je podeljen na pasuse; u admin polju svaki red je poseban pasus.
- **Paketi:** dodata je **uporedna tabela** (`<table>` sa `<caption>` i `<th scope>`) koja se puni iz polja „Tabela: …” kod svakog paketa.

### Merenja posle izmena

- **AI SEO QC skripta:** nijedan blokirajući nalaz ni na jednoj stranici. Ostala su dva upozorenja „za procenu”:
  - O nama: nema rečenice sa brojkom ili izvorom; to traži podatke od klijenta (videti 3).
  - Kontakt: lažno pozitivan nalaz, jer skripta labele forme čita kao jednu dugu rečenicu.
- **Lighthouse (mobilni i desktop, svih 7 stranica):** Performance 99–100; Accessibility, Best Practices i SEO 100.
- **JSON-LD:** po jedan graf na svakoj stranici:
  - na svim stranicama EducationalOrganization + LocalBusiness, WebSite i WebPage odgovarajućeg tipa;
  - BreadcrumbList na unutrašnjim stranicama;
  - FAQPage na stranicama gde postoje česta pitanja;
  - sve `@id` reference se razrešavaju.

## 2. Scorecard (20 faktora AI vidljivosti)

| # | Faktor | Status |
|---|---|---|
| 1 | Server-side HTML (bez JS renderovanja) | ✅ |
| 2 | Jedan H1 i logična H2/H3 hijerarhija | ✅ |
| 3 | Direktan odgovor od 40–80 reči ispod naslova u obliku pitanja | ✅ |
| 4 | Česta pitanja + FAQPage schema | ✅ |
| 5 | Tabele za uporedne podatke | ✅ (paketi) |
| 6 | Kratki pasusi (do 50 reči) | ✅ |
| 7 | Konkretne brojke (grupe, trajanje, cene, popust) | ✅ |
| 8 | Izvori i statistika sa poreklom | ⚠️ treba podatak od klijenta |
| 9 | Autor / predavači (Person schema, E-E-A-T) | ❌ treba podatak od klijenta |
| 10 | Organization + LocalBusiness schema | ✅ (radno vreme i geo su prazni) |
| 11 | BreadcrumbList | ✅ |
| 12 | Canonical, jedan URL po strani | ✅ |
| 13 | robots.txt dozvoljava AI botove | ✅ |
| 14 | XML sitemap sa lastmod | ✅ |
| 15 | Nema soft 404 ni ghost URL-ova | ✅ |
| 16 | Title i meta opis po stranici | ✅ |
| 17 | OG tagovi i slike | ✅ |
| 18 | Brzina (Core Web Vitals) | ✅ lab 99–100; terenski podaci tek posle objave |
| 19 | Datum ažuriranja / svežina | ⚠️ opciono, blok „Poslednje izmene” |
| 20 | Pominjanja van sajta (Google profil, imenici, PR) | ❌ posle objave |

## 3. Šta treba od klijenta ili posle objave

1. **Google Search Console i Bing Webmaster:** verifikacioni kodovi se upisuju u *Podešavanja sajta → Google i SEO*. Posle toga treba poslati `sitemap_index.xml`.
2. **GA4 ili GTM ID:** upisuje se na istom mestu. Učitavanje je odloženo da ne bi kvarilo brzinu, a događaj `generate_lead` je već vezan za formu.
3. **Radno vreme i koordinate** (polja `schema_hours`, `schema_lat`, `schema_lng`): podaci moraju biti identični Google Business profilu (F1).
4. **Predavači:** ime, zvanje, iskustvo i fotografija. Od toga se pravi blok „Naš tim” i Person schema (faktor 9, najveći preostali E-E-A-T potencijal).
5. **Brojke sa izvorom:** na primer broj upisanih učenika po godini ili prosečan broj bodova na maloj maturi. Navode se samo ako su stvarne i proverljive (faktor 8).
6. **Cene paketa Osnovni i Premijum:** trenutno piše „Cena uskoro”. Kada se upišu, automatski idu u tabelu i u OfferCatalog schema.
7. **Google Business profil:** otvoriti ga ili srediti, sa istom adresom, telefonom i radnim vremenom kao na sajtu (NAP).
8. **Keyword research (posle objave, iz GSC podataka):** proveriti obim pretrage za „priprema za malu maturu”, „časovi matematike Voždovac”, „časovi srpskog jezika Beograd” i slične upite, pa po potrebi korigovati title-ove.
9. **Proširenje sadržaja (A8, A11):** stranice za faze odluke roditelja, na primer „Kako izgleda mala matura”, „Koliko bodova nosi test” ili „Kada početi pripremu”. Opciono, stranica po kvartu ili gradskoj opštini ako centar privlači decu iz više opština.

## 4. Gde se šta menja

- **Title i meta opis:** Yoast box na dnu svake stranice u adminu.
- **Kratki odgovori, česta pitanja i tabela paketa:** *Podešavanja sajta*, tabovi Pripremna nastava, Predmeti, Česta pitanja i Paketi.
- **robots.txt, 404 pravila i preusmerenja na mala slova:** `wp-content/themes/odrecidoreci/inc/crawl.php`.
- **Veza sa Yoast-om:** `wp-content/themes/odrecidoreci/inc/yoast.php`.
- **JSON-LD:** `wp-content/themes/odrecidoreci/inc/seo.php`.
- **Analitika i GTM:** *Podešavanja sajta → Google i SEO*. Za GA4 i GTM dovoljno je upisati ID, a tema ga učitava odloženo i sama dodaje GTM `<noscript>`. Kod koji se lepi u celosti (Meta Pixel, Hotjar, ceo GTM snippet) ide u polja „Kod u `<head>`”, „Kod odmah posle `<body>`” i „Kod pre `</body>`”. Ako nalepljeni kod sadrži isti GA4/GTM ID, ugrađeno učitavanje se preskače, pa se tag ne učita dvaput.
