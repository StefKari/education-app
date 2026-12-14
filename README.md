# OD REČI DO REČI – WordPress sajt

WordPress verzija sajta edukativnog centra OD REČI DO REČI, preneta 1/1 sa React (Lovable) aplikacije.

## Sadržaj repozitorijuma

- WordPress core + `wp-content` (tema, plugini, upload-ovane slike)
- Tema: `wp-content/themes/odrecidoreci` (klasična PHP tema, Tailwind CSS v4, bez jQuery-ja)
- Plugini: Advanced Custom Fields PRO, Contact Form 7, Flamingo, WP Mail SMTP

U repozitorijumu **nisu**: `wp-config.php`, dump baze, zip arhive, cache, `node_modules`.

## Instalacija

1. Kopirati `wp-config-sample.php` u `wp-config.php` i upisati podatke baze.
2. Instalirati WordPress (`/wp-admin/install.php`), aktivirati plugine i temu „Od reči do reči”.
3. Uvesti sadržaj (stranice, meni, slike, ACF polja, formular):

   ```bash
   wp eval-file wp-content/themes/odrecidoreci/bin/seed.php
   ```

   Skripta se može pokretati više puta; postojeće stranice, slike i formular ažurira, ne pravi duplikate.

## Uređivanje sadržaja

- **Podešavanja sajta** (glavni meni u adminu): logo, kontakt, obaveštenje, predmeti, pripremna nastava, paketi, vrednosti, utisci, česta pitanja, poziv na kontakt, podrazumevani SEO.
- **Stranice**: uvodni deo (hero), SEO naslov/opis, sadržaj specifičan za stranicu (O nama, Galerija, Kontakt – formular i mapa).
- **Izgled → Meniji**: „Glavni meni” (zaglavlje i podnožje).
- **Kontakt → Contact Forms**: „Formular za upis” (stiže na centar@odrecidoreci.rs, šalje noreply@odrecidoreci.rs). Poslate prijave čuva Flamingo.

## Razvoj teme

```bash
cd wp-content/themes/odrecidoreci
npm install
npm run build   # ili: npm run watch
```

CSS se gradi iz `assets/src/main.css` u `assets/css/main.css` i ubacuje inline u `<head>`.
