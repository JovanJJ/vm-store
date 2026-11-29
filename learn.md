Cemu sluze funkcije wp_head() wp_body_open() body_class(). Zasto si stavio  <?php wp_footer(); ?> ?
+1 thought
Te četiri funkcije su standardne WordPress „ulazne tačke“ kroz koje WordPress i pluginovi ubacuju svoj kod u stranicu. Bez njih tema izgleda kao običan HTML fajl — enqueued CSS/JS se ne štampa.
Kratak pregled
Funkcija	Gde se poziva	Čemu služi
wp_head()	neposredno pre </head>	Štampa enqueued CSS/JS za <head>, <title>, meta tagove, canonical, SEO/analytics plugin output
wp_body_open()	odmah posle <body>	Pokreće wp_body_open hook za GTM, cookie consent, pixel, razne pluginove skripte
body_class()	u <body> tagu	Ispisuje class="..." sa kontekstualnim klasama (home, page-id-42, logged-in, admin-bar...)
wp_footer()	neposredno pre </body>	Štampa footer skripte, pokreće wp_footer hook, prikazuje admin bar, ubacuje analytics/WooCommerce skripte
1. wp_head()
Ovo je mesto gde WordPress štampa sve što je enqueued za head:
wp_enqueue_style(
    'fishing-store-tailwind',
    get_template_directory_uri() . '/css/tailwind.css',
    array(),
    filemtime( $tailwind_css )
);
Bez wp_head() taj <link> se nikada ne pojavi u HTML-u — to je bio upravo razlog zašto Tailwind nije radio kada si obrisao CDN.
wp_head() takođe štampa:
- <title> (zato smo obrisali hardkodovani <title> da ne bude duplikat)
- meta tagove
- canonical link
- RSS linkove
- SEO plugin output (Yoast, Rank Math...)
- analytics skripte
- wp_head action hook
Zato ide pre </head>.
2. wp_body_open()
Ova funkcija se poziva odmah posle <body>:
<body <?php body_class( 'bg-white font-sans text-ink antialiased' ); ?>>
<?php wp_body_open(); ?>
Ona pokreće wp_body_open hook. Koriste je npr.:
- Google Tag Manager
- cookie consent pluginovi
- Facebook Pixel
- razni pluginovi koji moraju da ubace kod odmah na početku <body>
Ako je nema, ti pluginovi neće raditi. Nije obavezna za sam Tailwind, ali je deo standardnog WordPress šablona od WP 5.2.
3. body_class()
Ova funkcija ispisuje class atribut za <body> i dodaje kontekstualne klase:
<body class="bg-white font-sans text-ink antialiased home blog logged-in admin-bar">
Klase zavise od stranice, npr.:
- home, blog, page, single
- page-id-42, postid-123
- logged-in, admin-bar
- woocommerce, woocommerce-cart
To koriste tema, pluginovi i CSS da ciljaju samo određene stranice:
.home .site-header { ... }
.page-id-42 .hero { ... }
Bitno: body_class() već ispisuje class="...", pa se ne piše ručno:
// Ispravno
<body <?php body_class( 'bg-white font-sans' ); ?>>

// Pogrešno — dupli class atribut
<body class="<?php body_class(); ?>">
4. wp_footer() — zašto je na kraju?
Zato što WordPress skripte deli na head i footer grupu. Kada se skripta registruje sa true:
wp_enqueue_script(
    'fishing-store-navigation',
    get_template_directory_uri() . '/js/navigation.js',
    array(),
    _S_VERSION,
    true // <-- u footeru
);
WordPress je ne štampa u wp_head(), već čeka wp_footer(). Bez wp_footer():
- navigation.js se ne učitava
- WooCommerce footer skripte se ne učitavaju
- analytics/plugin skripte se ne ubacuju
- admin bar se ne prikazuje ispravno
Zato wp_footer() ide neposredno pre </body>, da bi se skripte izvršile tek kada je DOM učitan.
Redosled u tvom front-page.php
Trenutno je ovako:
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
    ...
    <?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-white font-sans text-ink antialiased' ); ?>>
<?php wp_body_open(); ?>

    ... sadržaj stranice ...

<?php wp_footer(); ?>
</body>
</html>
To je ispravan raspored.
Šta bi se pokvarilo bez njih
- Bez wp_head() — nema Tailwind CSS-a, nema <title>, nema SEO meta tagova, nema plugin CSS-a.
- Bez wp_body_open() — GTM, consent i pixel pluginovi ne rade.
- Bez body_class() — CSS/JS koji ciljaju home, page-id-*, logged-in ne rade.
- Bez wp_footer() — footer skripte, navigacija, WooCommerce i analytics ne rade.
U klasičnoj temi ove pozive obično imaš u header.php (wp_head) i footer.php (wp_footer), a u šablonima koristiš get_header() / get_footer(). Pošto je tvoj front-page.php samostalan custom šablon, morali smo ih pozvati direktno.