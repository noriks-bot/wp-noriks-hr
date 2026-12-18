<?php
/*
Plugin Name: Orto Bundle Selector
Description: Custom bundle radio buttons for Orto products (multiple pairs, supports 2 or 4+ custom attributes like 2 colors + 2 sizes).
Version: 3.3
Author: Ante
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ============================================================
// OFFERS (ACF repeater)
// ============================================================

/**
 * Build bundle offers dynamically from ACF repeater _singlepp_orto_pairs.
 * Uses:
 *  - cena_1 = regular price
 *  - cena_2 = sale price (actual price)
 * Also reads:
 *  - p1, p2 (labels for 4-attribute UI headings + cart meta grouping)
 *  - tip (mixed|majica|bokserica|empty) -> controls which selectors appear in 4-attr products
 */
function gck_get_bundle_offers( $product_id = null ) : array {

    if ( ! $product_id ) {
        $product_id = get_the_ID();
    }
    if ( ! $product_id ) {
        return [];
    }

    $rows = get_field('_singlepp_orto_pairs', $product_id);

    // Fallback: če ACF ne vrne podatkov (field ni bil ustvarjen prek ACF UI),
    // preberi navadne post_meta ključe v formatu _singlepp_orto_pairs_{N}_{field}
    if ( empty($rows) || ! is_array($rows) ) {
        $count = (int) get_post_meta( $product_id, '_singlepp_orto_pairs', true );
        if ( $count > 0 ) {
            $rows = [];
            for ( $i = 0; $i < $count; $i++ ) {
                $row = array(
                    'qty'       => get_post_meta( $product_id, "_singlepp_orto_pairs_{$i}_qty", true ),
                    'tekst_1'   => get_post_meta( $product_id, "_singlepp_orto_pairs_{$i}_tekst_1", true ),
                    'tekst_2'   => get_post_meta( $product_id, "_singlepp_orto_pairs_{$i}_tekst_2", true ),
                    'cena_1'    => get_post_meta( $product_id, "_singlepp_orto_pairs_{$i}_cena_1", true ),
                    'cena_2'    => get_post_meta( $product_id, "_singlepp_orto_pairs_{$i}_cena_2", true ),
                    'prihranek' => get_post_meta( $product_id, "_singlepp_orto_pairs_{$i}_prihranek", true ),
                    'p1'        => get_post_meta( $product_id, "_singlepp_orto_pairs_{$i}_p1", true ),
                    'p2'        => get_post_meta( $product_id, "_singlepp_orto_pairs_{$i}_p2", true ),
                    'tip'       => get_post_meta( $product_id, "_singlepp_orto_pairs_{$i}_tip", true ),
                );
                $rows[] = $row;
            }
        }
    }

    if ( empty($rows) || ! is_array($rows) ) {
        return [];
    }

    $offers = [];
    $idx    = 0;

    foreach ( $rows as $row ) {
        $idx++;

        $qty = isset($row['qty']) ? (int) $row['qty'] : 0;
        if ( $qty <= 0 ) continue;

        $tekst1 = trim((string)($row['tekst_1'] ?? ''));
        $title  = trim($tekst1 . ' ');

        $regular = isset($row['cena_1']) ? (float) $row['cena_1'] : 0;
        $sale    = isset($row['cena_2']) ? (float) $row['cena_2'] : 0;
        if ( $sale <= 0 ) continue;

        $saving_amount = $regular - $sale;
        $saving_text   = "Ukupna ušteda " . number_format($saving_amount, 2, '.', '') . "€";

        $p1  = trim((string)($row['p1'] ?? ''));
        $p2  = trim((string)($row['p2'] ?? ''));
        $tip = trim((string)($row['tip'] ?? '')); // NEW
        $unit = trim((string)($row['tekst_2'] ?? '')); // enota na kartici: "/ kom", "/ par" ...

        // unique offer id per row
        $offer_id = $qty . '__' . $idx;

        // qty=1 exact
        if ( $qty === 1 ) {
            $offers[$offer_id] = [
                "id"     => $offer_id,
                "qty"    => $qty,
                "title"  => $title,
                "per"    => number_format($sale, 2, '.', ''),
                "total"  => number_format($sale, 2, '.', ''),
                "regular" => number_format($regular, 2, '.', ''), // cena_1
                "saving" => $saving_text,
                "p1"     => $p1,
                "p2"     => $p2,
                "tip"    => $tip,
                "unit"   => $unit,
            ];
            continue;
        }

        // multi-item: floor down per item to 2 decimals
        $per_item       = $sale / $qty;
        $per_item_fixed = floor(round($per_item * 100, 6)) / 100; // round(): 151.98 / 2 ne sme dati 75.98

        $offers[$offer_id] = [
            "id"     => $offer_id,
            "qty"    => $qty,
            "title"  => $title,
            "per"    => number_format($per_item_fixed, 2, '.', ''),
            "total"  => number_format($sale, 2, '.', ''),
            "regular" => number_format($regular, 2, '.', ''), // cena_1
            "saving" => $saving_text,
            "p1"     => $p1,
            "p2"     => $p2,
            "tip"    => $tip,
            "unit"   => $unit,
        ];
    }

    return $offers;
}

/**
 * Cene po velikosti (izdelki, kjer ima vsaka velikost svojo ceno kot na originalu).
 * sizes: velikost => array( akcijska, redna ) za 1 kos; factor: popust na kos po kolicini.
 * Paket = vsota cen izbranih velikosti * factor, zaokrozeno navzdol na .99 (kot ACF ponudbe).
 */
function gck_size_prices( $product_id ) : array {
    if ( $product_id && has_term( 'orto-nursingbra', 'product_cat', $product_id ) ) {
        // NORIKS NursingBra: original (maternique.com, tudi za EU obiskovalce samo USD) Color Black / Nude / Green / Taupe /
        // Pink / White USD 49,95, Nude Lace 54,95, brez precrtane cene; po ECB 0,89342 (23. 10. 2026) zaokrozeno na .99
        // -> 44,99 / 49,99 EUR. Kaching ponudbi "1 Bliss Bra" (polna cena) in "2+1 FREE" (3 kosi za USD 93 = 83,99 EUR,
        // privzeto izbrana): faktor 0,6224 -> 3 x 44,99 = 83,99 (z bez cipko sorazmerno drazje). Privzeta barva Crna kot na originalu.
        return array(
            'default' => 'Crna',
            'sizes'   => array(
                'Crna'       => array( 44.99, 44.99 ),
                'Bež'        => array( 44.99, 44.99 ),
                'Zelena'     => array( 44.99, 44.99 ),
                'Sivo-smeđa' => array( 44.99, 44.99 ),
                'Ružičasta'  => array( 44.99, 44.99 ),
                'Bijela'     => array( 44.99, 44.99 ),
                'Bež čipka'  => array( 49.99, 49.99 ),
            ),
            'factor'  => array( 1 => 1, 3 => 0.6224 ),
        );
    }
    if ( $product_id && has_term( 'orto-busyboard', 'product_cat', $product_id ) ) {
        // NORIKS Montessori ploca: original (toddla.co, USD) Blue / Pink 39,99 (79,98), Blue Plus / Pink Plus 44,99 (89,98);
        // USD x 0,89015 zaokrozeno na ,99 -> 35,99 (71,99) in 39,99 (79,99). Standard = 4 stranice, Plus = 8 stranic. 2 kosa -20 %, 3 kosi -30 % na kos.
        return array(
            'default' => 'Plava',
            'sizes'   => array(
                'Plava'          => array( 35.99, 71.99 ),
                'Plava Plus'     => array( 39.99, 79.99 ),
                'Ružičasta'      => array( 35.99, 71.99 ),
                'Ružičasta Plus' => array( 39.99, 79.99 ),
            ),
            'factor'  => array( 1 => 1, 2 => 0.8, 3 => 0.7 ),
        );
    }
    // NORIKS Sweeper: cena po velikosti ni vec tu - vsaka kartica ponude je svoja velikost (David 16.11.), cene so v meta ponud.
    if ( $product_id && has_term( 'orto-puretitan', 'product_cat', $product_id ) ) {
        // NORIKS PureTitan: original (titanoxufficiale.com, EUR) 26 cm 59,99 (120,00), 28 cm 64,99 (130,00), 30 cm 69,99 (140,00)
        // -> akcijska = cena originala, redna na ,99 (popust -50 %). 2 kosa -20 %, 3 kosi -30 % na kos.
        return array(
            'default' => '26 cm',
            'sizes'   => array(
                '26 cm' => array( 59.99, 119.99 ),
                '28 cm' => array( 64.99, 129.99 ),
                '30 cm' => array( 69.99, 139.99 ),
            ),
            'factor'  => array( 1 => 1, 2 => 0.8, 3 => 0.7 ),
        );
    }
    if ( $product_id && has_term( 'orto-silkcase', 'product_cat', $product_id ) ) {
        // NORIKS SilkCase: original (kinubrand.com, EUR) Queen 99,95 (129,95), King in Euro Square 109,95 (139,95), Doble 189,95
        // (249,95) -> akcijska na ,99; redna dvignjena, da je popust vsaj -40 %. 2 kosa -20 %, 3 kosi -30 % na kos.
        return array(
            'default' => 'Queen 50 × 75',
            'sizes'   => array(
                'Queen 50 × 75'      => array( 99.99, 166.99 ),
                'King 50 × 90'       => array( 109.99, 183.99 ),
                'Kvadratna 66 × 66'  => array( 109.99, 183.99 ),
                'Dvostruka 45 × 150' => array( 189.99, 316.99 ),
            ),
            'factor'  => array( 1 => 1, 2 => 0.8, 3 => 0.7 ),
        );
    }
    if ( $product_id && has_term( 'orto-muslin', 'product_cat', $product_id ) ) {
        // NORIKS Muslin: original (swiatmuslinu.pl) PLN 289 / 369 / 449 / 529 brez precrtane cene, x 0,232 -> 67,05 / 85,61 /
        // 104,17 / 122,73 EUR -> akcijska na ,99; redna tako, da je popust vsaj -40 %. 2 kosa -20 %, 3 kosi -30 % na kos.
        return array(
            'default' => 'Prekrivač 130 × 150',
            'sizes'   => array(
                'Prekrivač 130 × 150'        => array( 66.99, 111.99 ),
                'Veliki prekrivač 150 × 200' => array( 85.99, 143.99 ),
                'Dvostruki 200 × 230'        => array( 103.99, 173.99 ),
                'Obiteljski 230 × 230'       => array( 122.99, 204.99 ),
            ),
            'factor'  => array( 1 => 1, 2 => 0.8, 3 => 0.7 ),
        );
    }
    if ( $product_id && has_term( 'orto-dograincoat', 'product_cat', $product_id ) ) {
        // NORIKS DogRaincoat: original (sparkpaws.com) USD 32/54, 33/55, 34/57, 35/59, 37/62, 38/64, 38/64
        // po ECB 0,89246 (22. 10. 2026), zaokrozeno na .99; privzeta velikost S kot na originalu.
        return array(
            'default' => 'S',
            'sizes'   => array(
                'S'   => array( 28.99, 48.99 ),
                'M'   => array( 29.99, 49.99 ),
                'L'   => array( 30.99, 50.99 ),
                'XL'  => array( 31.99, 52.99 ),
                '2XL' => array( 33.99, 55.99 ),
                '3XL' => array( 33.99, 57.99 ),
                '4XL' => array( 33.99, 57.99 ),
            ),
            'factor'  => array( 1 => 1, 2 => 0.9, 3 => 0.8 ),
        );
    }
    if ( $product_id && has_term( 'orto-blato', 'product_cat', $product_id ) ) {
        // NORIKS DryStep: original (buy.muddymats.com, USD) Small 18x28 $16,95, Medium 19x30 $19,95, Large 2x3 ft $34,95,
        // Runner 2x5 ft $69,95, XL 3x5 ft $89,95 (enako za vse barve) -> x 0,89015 zaokrozeno na ,99 = 14,99 / 17,99 / 30,99 / 61,99 / 79,99;
        // redna 2x akcijska (-50 %). 2 kosa -20 %, 3 kosi -30 % na kos. Privzeta velikost S (prva na originalu).
        return array(
            'default' => 'S',
            'sizes'   => array(
                'S'     => array( 14.99, 29.99 ),
                'M'     => array( 17.99, 35.99 ),
                'L'     => array( 30.99, 61.99 ),
                'Staza' => array( 61.99, 123.99 ),
                'XL'    => array( 79.99, 159.99 ),
            ),
            'factor'  => array( 1 => 1, 2 => 0.8, 3 => 0.7 ),
        );
    }
    if ( $product_id && has_term( 'orto-cozymat', 'product_cat', $product_id ) ) {
        // NORIKS CozyMat: original (vermeira.com) kaze $61 / $76 / $91 / $106 (enako za vse barve).
        // David 24. 11.: cena enaka kot pri konkurenci -> 60,99 / 75,99 / 90,99 / 105,99; redna 2x akcijska (-50 %).
        // Paketi kot na originalu (Kaching): 2x Mats -15 %, 3x Mats -20 % na kos (David 24. 11.: enako kot konkurenca).
        // Privzeta velikost S (prva varianta originala Gray / S).
        return array(
            'default' => 'S',
            'sizes'   => array(
                'S'  => array( 60.99, 121.99 ),
                'M'  => array( 75.99, 151.99 ),
                'L'  => array( 90.99, 181.99 ),
                'XL' => array( 105.99, 211.99 ),
            ),
            'factor'  => array( 1 => 1, 2 => 0.85, 3 => 0.8 ),
            'kos99'   => true, // cena na kos na ,99, paket = kos x kolicina (S: 2 x 51,99 / 3 x 48,99)
        );
    }
    if ( $product_id && has_term( 'orto-warming', 'product_cat', $product_id ) ) {
        // NORIKS WarmNest: original (senairy.com) kaze $39 / $41 / $45 / $47 (precrtano $78 / $82 / $90 / $94, enako za vse barve).
        // David 24. 11.: cena enaka kot pri konkurenci -> 38,99 / 40,99 / 44,99 / 46,99; redna 2x akcijska (-50 % kot na originalu).
        // Paketi kot na originalu (quantity-break): 2 kosa = 63 % cene na kos ($49,14 / $24,57 kos), 3 kosi = 51 % ($59,67 / $19,89 kos)
        // -> S: 49,98 / 59,97. Privzeta velikost S (prva varianta originala Grey / S).
        return array(
            'default' => 'S',
            'sizes'   => array(
                'S'  => array( 38.99, 77.99 ),
                'M'  => array( 40.99, 81.99 ),
                'L'  => array( 44.99, 89.99 ),
                'XL' => array( 46.99, 93.99 ),
            ),
            'factor'  => array( 1 => 1, 2 => 0.63, 3 => 0.51 ),
            'kos99'   => true, // cena na kos na ,99, paket = kos x kolicina (S: 2 x 24,99 / 3 x 19,99)
        );
    }
    if ( $product_id && has_term( 'orto-dogbed', 'product_cat', $product_id ) ) {
        // NORIKS DogBed: original (doulia-store.com, FR) prikazuje EUR: M 29,99 (precrtano 59,99), L 32,99 (65,99),
        // XL 34,99 (69,99), 2XL 39,99 (79,99). Kaching ponudbi: "1 piece" (polna cena) in "1 ACHETE = 1 OFFERT"
        // (kupi 1, drugi gratis; privzeto izbrana) -> 2 kosa = (akcijska 1 + akcijska 2) x 0,5. 'exact' => true: brez .99
        // (cene 1:1 z originala). Privzeta velikost M kot na originalu.
        return array(
            'default' => 'M',
            'sizes'   => array(
                'M'   => array( 29.99, 59.99 ),
                'L'   => array( 32.99, 65.99 ),
                'XL'  => array( 34.99, 69.99 ),
                '2XL' => array( 39.99, 79.99 ),
            ),
            'factor'  => array( 1 => 1, 2 => 0.5 ),
            'exact'   => true,
            'reg_from_sale' => true, // 2 kosa: precrtano 2 x akcijska (M 59,98) -> -50 % kot na originalu
        );
    }
    if ( $product_id && has_term( 'orto-slingbag', 'product_cat', $product_id ) ) {
        // NORIKS SlingBag: original (conceptglobal.co) prikazuje EUR tudi za EU obiskovalce: Regular / Mini 69,90 EUR,
        // Max 79,90 EUR (brez precrtane cene); Kaching ponudbe (A/B test, varianta A): 1-PACK -15 %, 2-PACK "BUY 1 GET 1 FREE"
        // -57,5 % od rednih cen. 1 kos = 59,42 / 67,92 EUR, 2 kosa = (redna 1 + redna 2) x 0,425 = (akcijska 1 + akcijska 2) x 0,5.
        // 'exact' => true: paket brez zaokrozevanja na .99 (cene 1:1 z originala). Privzeta velikost Regular kot na originalu.
        return array(
            'default' => 'Regular',
            'sizes'   => array(
                'Regular' => array( 59.42, 69.90 ),
                'Mini'    => array( 59.42, 69.90 ),
                'Max'     => array( 67.92, 79.90 ),
            ),
            'factor'  => array( 1 => 1, 2 => 0.5 ),
            'exact'   => true,
        );
    }
    if ( $product_id && has_term( 'orto-bathmat', 'product_cat', $product_id ) ) {
        // NORIKS BathMat: original (modrnizd.com, osnovna valuta USD; GB oglasi prikazujejo GBP po tecaju trgovine) Size
        // Small (16" x 24") USD 36 (precrtano 67) / Regular (20" x 32") USD 54 (precrtano 102), enako za vse barve;
        // po ECB 0,89342 (23. 10. 2026) zaokrozeno na .99 -> 32,99 / 59,99 in 48,99 / 91,99 EUR.
        // Pack Size originala: 2 Pack USD 71 / 107 (-1,4 % / -0,9 %), 3 Pack USD 90 / 136 (-17 % / -16 %) -> faktor 0,98 / 0,828:
        // Small 63,99 / 80,99 EUR (tocno kot original), Regular 95,99 / 120,99 (original 121,99). Privzeta velikost Small kot na originalu.
        return array(
            'default' => '40 x 60 cm',
            'sizes'   => array(
                '40 x 60 cm' => array( 32.99, 59.99 ),
                '50 x 80 cm' => array( 48.99, 91.99 ),
            ),
            'factor'  => array( 1 => 1, 2 => 0.98, 3 => 0.828 ),
        );
    }
    if ( $product_id && has_term( 'orto-plushblanket', 'product_cat', $product_id ) ) {
        // NORIKS PlushBlanket: original (comfrt.com, osnovna valuta USD) Size Medium USD 99 (precrtano 259) / Large 129 (309) /
        // XL Dreamer 159 (349) / Mega Dreamer 199 (brez precrtane cene), enako za vse barve; po ECB 0,89342 (23. 10. 2026)
        // zaokrozeno na .99 -> 88,99 / 231,99, 115,99 / 276,99, 142,99 / 311,99 in 177,99 / 177,99 EUR.
        // Original nima paketov -> lestvica serije 2x -25 % / 3x -37 % na kos. Privzeta velikost Velika (Large) kot na originalu.
        return array(
            'default' => 'Velika 152 x 203 cm',
            'sizes'   => array(
                'Srednja 127 x 152 cm' => array( 88.99, 231.99 ),
                'Velika 152 x 203 cm'  => array( 115.99, 276.99 ),
                'XL 229 x 229 cm'      => array( 142.99, 311.99 ),
                'Mega 254 x 274 cm'    => array( 177.99, 177.99 ),
            ),
            'factor'  => array( 1 => 1, 2 => 0.75, 3 => 0.63 ),
        );
    }
    if ( $product_id && has_term( 'orto-travelbag', 'product_cat', $product_id ) ) {
        // NORIKS TravelBag: original (luhxe.com, osnovna valuta USD) Model Classic USD 129,00 (precrtano 199,99) /
        // Roller Edition USD 179,00 (precrtano 279,99), enako za vse barve; po ECB 0,89342 (23. 10. 2026) zaokrozeno na .99
        // -> 115,99 / 178,99 in 159,99 / 250,99 EUR. Original nima paketov -> lestvica serije 2x -25 % / 3x -37 % na kos.
        // Velicina = model torbe (Classic / Roller); privzeto Classic kot na originalu.
        return array(
            'default' => 'Classic',
            'sizes'   => array(
                'Classic' => array( 115.99, 178.99 ),
                'Roller'  => array( 159.99, 250.99 ),
            ),
            'factor'  => array( 1 => 1, 2 => 0.75, 3 => 0.63 ),
        );
    }
    if ( $product_id && has_term( 'orto-mattresstopper', 'product_cat', $product_id ) ) {
        // NORIKS MattressTopper: original (casanuve.co.uk, samo GBP) Bedding Size Single / Small Double (4FT) / Double / King /
        // Super King GBP 34,99 / 36,99 / 38,99 / 40,99 / 42,99, precrtano 69,99 za vse; po ECB 1,1937 (22. 10. 2026),
        // zaokrozeno na .99. Original nima paketov -> faktor kolicine 1 / 0,9 / 0,8. Privzeta velikost Single kot na originalu.
        return array(
            'default' => '90 x 190 cm',
            'sizes'   => array(
                '90 x 190 cm'  => array( 41.99, 83.99 ),
                '120 x 190 cm' => array( 44.99, 83.99 ),
                '137 x 190 cm' => array( 46.99, 83.99 ),
                '152 x 203 cm' => array( 48.99, 83.99 ),
                '198 x 203 cm' => array( 51.99, 83.99 ),
            ),
            'factor'  => array( 1 => 1, 2 => 0.9, 3 => 0.8 ),
        );
    }
    if ( $product_id && has_term( 'orto-airtravel', 'product_cat', $product_id ) ) {
        // NORIKS AirTravel (SKU NORIKS-AIRTRAVEL): original (flovir.com, samo USD) Color Jet Black / Solid Black /
        // Solid Grey USD 149 / 169 / 169, precrtano 279 za vse; po ECB 0,89342 (23. 10. 2026), zaokrozeno na .99.
        // Kaching paketa "1 TRAVEL BUNDLE" (polna cena) in "2 TRAVEL BUNDLES" (9 USD popusta na kos = 8,04 EUR, 'unit_off').
        // Privzeta barva Jet Black (Crno-crvena) kot na originalu.
        return array(
            'default'  => 'Crno-crvena',
            'sizes'    => array(
                'Crno-crvena' => array( 133.99, 249.99 ),
                'Crna'        => array( 150.99, 249.99 ),
                'Siva'        => array( 150.99, 249.99 ),
            ),
            'factor'   => array( 1 => 1, 2 => 1 ),
            'unit_off' => array( 2 => 8.04 ),
        );
    }
    if ( $product_id && has_term( 'orto-tusfilter', 'product_cat', $product_id ) ) {
        // NORIKS PureShower: original (eskiin.com/pages/wm-hh) Wall Mount USD 115 (Autoship) / 149, Handheld USD 139 / 169;
        // Cena po Davidovem komentarju (28. 10. 2026: 39,00 za obe varijaciji) -> 38,99 zaradi pravila ,99; redna 69,99 (-44 %). Privzeto zidna kot na originalu.
        // 2 kosa -20 %, 3 kosi -30 % na kos.
        return array(
            'default' => 'Zidna tuš-glava',
            'sizes'   => array(
                'Zidna tuš-glava' => array( 38.99, 69.99 ),
                'Ručna tuš-glava' => array( 38.99, 69.99 ),
            ),
            'factor'  => array( 1 => 1, 2 => 0.8, 3 => 0.7 ),
        );
    }
    if ( $product_id && has_term( 'orto-acryliques', 'product_cat', $product_id ) ) {
        // NORIKS Flomasteri: original (monpetitcurieux.fr, EUR) Pack 24 / 48 / 72 / 96 / 120 / 168 Couleurs
        // 29,90/59,90, 35,90/79,90, 42,90/99,90, 48,90/109,90, 56,90/119,90, 62,90/149,90 -> na ,99; privzeto 24 boje kot na originalu.
        // 2 kompleta -20 %, 3 kompleti -30 % na kos.
        return array(
            'default' => '24 boje',
            'sizes'   => array(
                '24 boje'  => array( 29.99, 59.99 ),
                '48 boja'  => array( 35.99, 79.99 ),
                '72 boje'  => array( 42.99, 99.99 ),
                '96 boja'  => array( 48.99, 109.99 ),
                '120 boja' => array( 56.99, 119.99 ),
                '168 boja' => array( 62.99, 149.99 ),
            ),
            'factor'  => array( 1 => 1, 2 => 0.8, 3 => 0.7 ),
        );
    }
    if ( $product_id && has_term( 'orto-travelvac', 'product_cat', $product_id ) ) {
        // NORIKS TravelVac (David 16.11.): vec vrecic v setu = visja cena. Original (tryrhona.com/products/rhona-travelvac-pro)
        // 6 / 9 / 12 / 15 Pack EUR 57,95 / 69,95 / 79,95 / 85,95 -> David 16.11.: najcenejsi paket (6 vrecic) 57,99,
        // ostali stopnjevano kot na originalu (69,99 / 79,99 / 85,99); redna = akcijska / 0,6 na ,99 (popust ~40 %).
        // David 18.11.: 6 vrecic 1x 49,99 / 2x 79,99 / 3x 104,99 (meta ponud, orto_rocna_cena). 'packs' = fiksne cene paketov
        // (skupaj za kolicino) po setu; vecji seti v istem razmerju (x1,6 / x2,1), lepe cene ,99 skupaj in na kos.
        return array(
            'default' => '6 vrećica - 2 S, 2 M, 2 L',
            'sizes'   => array(
                '6 vrećica - 2 S, 2 M, 2 L'  => array( 49.99, 96.99 ),
                '9 vrećica - 3 S, 3 M, 3 L'  => array( 69.99, 116.99 ),
                '12 vrećica - 4 S, 4 M, 4 L' => array( 79.99, 133.99 ),
                '15 vrećica - 5 S, 5 M, 5 L' => array( 85.99, 143.99 ),
            ),
            'factor'  => array( 1 => 1, 2 => 0.8, 3 => 0.7 ),
            'packs'   => array(
                '6 vrećica - 2 S, 2 M, 2 L'  => array( 1 => 49.99, 2 => 79.99, 3 => 104.99 ),
                '9 vrećica - 3 S, 3 M, 3 L'  => array( 1 => 69.99, 2 => 111.99, 3 => 146.99 ),
                '12 vrećica - 4 S, 4 M, 4 L' => array( 1 => 79.99, 2 => 127.99, 3 => 167.99 ),
                '15 vrećica - 5 S, 5 M, 5 L' => array( 1 => 85.99, 2 => 137.99, 3 => 179.99 ),
            ),
        );
    }
    if ( $product_id && has_term( 'orto-vacuumsealer', 'product_cat', $product_id ) ) {
        // NORIKS VacuumSealer: original (chefpreserve.com) Bag Quantity 10 / 20 / 30 Bags USD 79/162, 89/182, 99/204
        // po ECB 0,89246 (22. 10. 2026), zaokrozeno na .99; privzeto 10 vrecic kot na originalu.
        return array(
            'default' => '10 vrećica',
            'sizes'   => array(
                '10 vrećica' => array( 70.99, 144.99 ),
                '20 vrećica' => array( 79.99, 162.99 ),
                '30 vrećica' => array( 88.99, 182.99 ),
            ),
            'factor'  => array( 1 => 1, 2 => 0.9, 3 => 0.8 ),
        );
    }
    if ( $product_id && has_term( 'orto-titaniumpan', 'product_cat', $product_id ) ) {
        // original USD 137/457, 144/480, 149/497 po ECB 0,89015 na .99
        return array(
            'default' => '28 cm',
            'sizes'   => array(
                '26 cm' => array( 121.99, 406.99 ),
                '28 cm' => array( 127.99, 426.99 ),
                '30 cm' => array( 132.99, 442.99 ),
            ),
            'factor'  => array( 1 => 1, 2 => 0.9, 3 => 0.8 ),
        );
    }
    return array();
}

/** Vrne array( akcijska, redna ) za izbrane velikosti ali null, ce izbor ni veljaven. */
function gck_size_priced_totals( array $table, array $sizes ) {
    $qty = count( $sizes );
    if ( $qty <= 0 || empty( $table['factor'][ $qty ] ) ) return null;

    $sale_c = 0;
    $reg_c  = 0;
    foreach ( $sizes as $s ) {
        if ( ! isset( $table['sizes'][ $s ] ) ) return null;
        $sale_c += (int) round( $table['sizes'][ $s ][0] * 100 );
        $reg_c  += (int) round( $table['sizes'][ $s ][1] * 100 );
    }
    if ( ! empty( $table['packs'] ) ) {
        // fiksne cene paketov: vsota (cena paketa izbranega seta / kolicina), mesani izbor zaokrozen navzdol na ,99
        $pack_c = 0;
        foreach ( $sizes as $s ) {
            if ( empty( $table['packs'][ $s ][ $qty ] ) ) return null;
            $pack_c += (int) round( $table['packs'][ $s ][ $qty ] * 100 ) / $qty;
        }
        $pack_c = (int) round( $pack_c );
        if ( $pack_c % 100 !== 99 ) $pack_c = (int) floor( $pack_c / 100 ) * 100 - 1;
        return array( $pack_c / 100, $reg_c / 100 );
    }
    if ( $qty > 1 && ! empty( $table['reg_from_sale'] ) ) {
        $reg_c = $sale_c; // precrtana cena paketa = vsota akcijskih cen (kot Kaching na originalu)
    }
    if ( ! empty( $table['unit_off'][ $qty ] ) ) {
        $sale_c -= (int) round( $table['unit_off'][ $qty ] * 100 ) * $qty; // fiksni popust na kos (npr. Kaching "amount")
    }
    if ( $qty > 1 && ! empty( $table['kos99'] ) ) {
        // cena na kos zaokrozena na najblizjo ,99, paket = kos x kolicina (npr. 2 x 45,99 = 91,98)
        $unit_c = $sale_c * $table['factor'][ $qty ] / $qty; // povprecna akcijska cena na kos izbranih velikosti x faktor
        $lo     = floor( $unit_c / 100 ) * 100 - 1;
        $hi     = $lo + 100;
        $sale_c = (int) ( ( $unit_c - $lo <= $hi - $unit_c ) ? $lo : $hi ) * $qty;
    } elseif ( $qty > 1 && ! empty( $table['exact'] ) ) {
        $sale_c = (int) round( $sale_c * $table['factor'][ $qty ] ); // cene 1:1 z originala (brez .99)
    } elseif ( $qty > 1 ) {
        $sale_c = (int) floor( round( $sale_c * $table['factor'][ $qty ] ) / 100 ) * 100 - 1;
    }
    return array( $sale_c / 100, $reg_c / 100 );
}

// Privzeta izbira v izbirniku ponud (meta orto_privzeta_velikost / orto_privzeta_barva), kadar ni prva moznost -
// npr. ShapeShorts XL-2XL. Enostavni izdelki nimajo default_attributes, zato meta.
function gck_privzeto( $product_id, string $vrsta ) : string {
    return $product_id ? trim( (string) get_post_meta( $product_id, 'orto_privzeta_' . $vrsta, true ) ) : '';
}

function gck_is_orto_bundle_enabled( $product_id ) : bool {
    if ( ! $product_id ) return false;
    $flag = get_post_meta( $product_id, '_singlepp_orto_ison', true );
    return ! empty( $flag );
}

// ============================================================
// ATTRIBUTE HELPERS (supports 2 attrs OR 4 attrs)
// ============================================================

function gck_get_custom_attributes_in_order( $product ) : array {
    $attributes   = $product->get_attributes();
    $custom_attrs = [];

    foreach ( $attributes as $key => $attr ) {
        if ( $attr && ! $attr->is_taxonomy() ) {
            $custom_attrs[ $key ] = $attr;
        }
    }
    return $custom_attrs;
}

function gck_split_attrs_color_size( array $custom_attrs ) : array {
    $colors = [];
    $sizes  = [];
    $others = [];

    foreach ( $custom_attrs as $key => $attr ) {
        $label = method_exists($attr, 'get_name') ? (string) $attr->get_name() : (string) $key;

        $hay = strtolower( $key . ' ' . $label );

        $is_color = ( strpos($hay, 'stranica') !== false || strpos($hay, 'strana') !== false || strpos($hay, 'seite') !== false || strpos($hay, 'boja') !== false || strpos($hay, 'barva') !== false || strpos($hay, 'farb') !== false || strpos($hay, 'culoare') !== false || strpos($hay, 'color') !== false || strpos($hay, 'colour') !== false || strpos($hay, 'colore') !== false || strpos($hay, 'kolor') !== false || strpos($hay, 'szín') !== false || strpos($hay, 'szin') !== false || strpos($hay, 'ρώμ') !== false || strpos($hay, 'цвят') !== false );
        $is_size = ( strpos($hay, 'vel') !== false || strpos($hay, 'nijans') !== false || strpos($hay, 'size') !== false || strpos($hay, 'marime') !== false || strpos($hay, 'mărime') !== false || strpos($hay, 'rozmiar') !== false || strpos($hay, 'taglia') !== false || strpos($hay, 'größe') !== false || strpos($hay, 'grosse') !== false || strpos($hay, 'groesse') !== false || strpos($hay, 'meret') !== false || strpos($hay, 'méret') !== false || strpos($hay, 'εγεθ') !== false || strpos($hay, 'азмер') !== false || strpos($hay, 'размер') !== false );

        $values = $attr->get_options();
        if ( ! is_array($values) ) $values = [];

        $item = [
            'key'       => $key,
            'label'     => $label,
            'field_key' => 'attribute_' . $key,
            'values'    => $values,
        ];

        if ( $is_color && ! $is_size ) {
            $colors[] = $item;
        } elseif ( $is_size && ! $is_color ) {
            $sizes[] = $item;
        } else {
            $others[] = $item;
        }
    }

    // fallback to old behavior if not detected
    if ( empty($colors) && empty($sizes) && count($custom_attrs) >= 2 ) {
        $keys = array_keys($custom_attrs);

        $first  = $custom_attrs[$keys[0]];
        $second = $custom_attrs[$keys[1]];

        $colors[] = [
            'key'       => $keys[0],
            'label'     => (string) $first->get_name(),
            'field_key' => 'attribute_' . $keys[0],
            'values'    => (array) $first->get_options(),
        ];
        $sizes[] = [
            'key'       => $keys[1],
            'label'     => (string) $second->get_name(),
            'field_key' => 'attribute_' . $keys[1],
            'values'    => (array) $second->get_options(),
        ];

        for ( $i = 2; $i < count($keys); $i++ ) {
            $a = $custom_attrs[$keys[$i]];
            $others[] = [
                'key'       => $keys[$i],
                'label'     => (string) $a->get_name(),
                'field_key' => 'attribute_' . $keys[$i],
                'values'    => (array) $a->get_options(),
            ];
        }
    }

    return [
        'colors' => $colors,
        'sizes'  => $sizes,
        'others' => $others,
    ];
}

function gck_attr_group_token( string $label, string $type ) : string {
    $l = strtolower( trim( $label ) );

    if ( $type === 'color' ) {
        $l = str_replace(['boja', 'color', 'colour', ':'], ' ', $l);
    } else {
        $l = str_replace(['veličina', 'velicina', 'size', ':'], ' ', $l);
    }

    $l = trim( preg_replace('/\s+/', ' ', $l) );
    return sanitize_title( $l );
}

/**
 * Pair color + size into logical rows:
 * Prefer matching tokens, fallback by index.
 */
function gck_pair_color_size_groups( array $colors, array $sizes ) : array {
    $groups = [];

    $sizes_by_token = [];
    $sizes_used     = [];

    foreach ( $sizes as $i => $s ) {
        $tok = gck_attr_group_token( (string)($s['label'] ?? ''), 'size' );
        if ( $tok !== '' ) {
            $sizes_by_token[$tok][] = $i;
        }
    }

    foreach ( $colors as $ci => $c ) {
        $ctok = gck_attr_group_token( (string)($c['label'] ?? ''), 'color' );

        $matched_si = null;

        if ( $ctok !== '' && ! empty($sizes_by_token[$ctok]) ) {
            foreach ( $sizes_by_token[$ctok] as $candidate_si ) {
                if ( empty($sizes_used[$candidate_si]) ) {
                    $matched_si = $candidate_si;
                    break;
                }
            }
        }

        if ( $matched_si === null && isset($sizes[$ci]) && empty($sizes_used[$ci]) ) {
            $matched_si = $ci;
        }

        if ( $matched_si === null ) {
            foreach ( $sizes as $si => $_s ) {
                if ( empty($sizes_used[$si]) ) {
                    $matched_si = $si;
                    break;
                }
            }
        }

        $size_item = null;
        if ( $matched_si !== null && isset($sizes[$matched_si]) ) {
            $size_item = $sizes[$matched_si];
            $sizes_used[$matched_si] = true;
        }

        $groups[] = [
            'token' => $ctok,
            'color' => $c,
            'size'  => $size_item,
        ];
    }

    foreach ( $sizes as $si => $s ) {
        if ( empty($sizes_used[$si]) ) {
            $stok = gck_attr_group_token( (string)($s['label'] ?? ''), 'size' );
            $groups[] = [
                'token' => $stok,
                'color' => null,
                'size'  => $s,
            ];
        }
    }

    return $groups;
}

// ============================================================
// RENDER UI
// ============================================================

// ============================================================
// BUNDLE OFFERS REPEATER (registered in code)
// ============================================================
add_action( 'acf/init', 'gck_register_orto_bundle_offers_fields' );
function gck_register_orto_bundle_offers_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }
    acf_add_local_field_group( array(
        'key'    => 'group_singlepp_orto_pairs',
        'title'  => 'Orto Bundle – ponude (kartice)',
        'fields' => array(
            array(
                'key'          => 'field_6926d0deb1e5e',
                'label'        => 'Aktiviraj bundle kartice',
                'name'         => '_singlepp_orto_ison',
                'type'         => 'true_false',
                'ui'           => 1,
            ),
            array(
                'key'          => 'field_692961841385b',
                'label'        => 'Ponude',
                'name'         => '_singlepp_orto_pairs',
                'type'         => 'repeater',
                'layout'       => 'table',
                'button_label' => 'Dodaj ponudu',
                'sub_fields'   => array(
                    array(
                        'key'   => 'field_692961991385c',
                        'label' => 'Količina',
                        'name'  => 'qty',
                        'type'  => 'number',
                        'min'   => 1,
                    ),
                    array(
                        'key'   => 'field_6929619d1385d',
                        'label' => 'Naslov (npr. "3x kom")',
                        'name'  => 'tekst_1',
                        'type'  => 'text',
                    ),
                    array(
                        'key'   => 'field_692961a21385e',
                        'label' => 'Enota (npr. "kom", "par")',
                        'name'  => 'tekst_2',
                        'type'  => 'text',
                    ),
                    array(
                        'key'   => 'field_692961a41385f',
                        'label' => 'Redovna cijena (ukupno)',
                        'name'  => 'cena_1',
                        'type'  => 'text',
                    ),
                    array(
                        'key'   => 'field_692961a913860',
                        'label' => 'Akcijska cijena (ukupno)',
                        'name'  => 'cena_2',
                        'type'  => 'text',
                    ),
                    array(
                        'key'   => 'field_692961ab13861',
                        'label' => 'Prihranek %',
                        'name'  => 'prihranek',
                        'type'  => 'text',
                    ),
                    array(
                        'key'   => 'field_6968dfc7eee25',
                        'label' => 'p1 (redovna/kom)',
                        'name'  => 'p1',
                        'type'  => 'text',
                    ),
                    array(
                        'key'   => 'field_6968dfcceee26',
                        'label' => 'p2 (akcijska/kom)',
                        'name'  => 'p2',
                        'type'  => 'text',
                    ),
                    array(
                        'key'   => 'field_696a45d4a7972',
                        'label' => 'Tip (npr. "3+1")',
                        'name'  => 'tip',
                        'type'  => 'text',
                    ),
                ),
            ),
        ),
        'location'   => array(
            array(
                array( 'param' => 'post_type', 'operator' => '==', 'value' => 'product' ),
            ),
        ),
        'menu_order' => 0,
        'position'   => 'normal',
        'style'      => 'default',
        'active'     => true,
    ) );
}

// ============================================================
// COUNTDOWN / SCARCITY FIELDS (registered in code)
// ============================================================
add_action( 'acf/init', 'gck_register_orto_countdown_fields' );
function gck_register_orto_countdown_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }
    acf_add_local_field_group( array(
        'key'    => 'group_orto_countdown_options',
        'title'  => 'Orto Bundle – countdown',
        'fields' => array(
            array(
                'key'          => 'field_orto_precheck_second',
                'label'        => 'Zadano označi 2. ponudu',
                'name'         => 'orto_precheck_second',
                'type'         => 'true_false',
                'instructions' => 'Ako je uključeno, pri učitavanju stranice unaprijed je označena DRUGA ponuda umjesto prve. Vrijedi samo za ovaj proizvod.',
                'ui'           => 1,
            ),
            array(
                'key'          => 'field_orto_show_gratis_labels',
                'label'        => 'Prikaži "Gratis majica" oznake',
                'name'         => 'orto_show_gratis_labels',
                'type'         => 'true_false',
                'instructions' => 'Dodaje oznake (Izaberi N majica, Izaberi još N besplatnih majica ...) iznad izbornika boja/veličina. Broj gratis komada čita se iz naslova ponude, npr. "2+2".',
                'ui'           => 1,
            ),
            array(
                'key'          => 'field_orto_alt_dropdowns',
                'label'        => 'Alternativni izbornici (Veličina + Boja kao dropdown)',
                'name'         => 'orto_alt_dropdowns',
                'type'         => 'true_false',
                'instructions' => 'Umjesto trake krugova s bojama prikazuje dva prilagođena izbornika: prvo VELIČINA, zatim BOJA (s uzorkom boje uz svaki naziv). Vrijedi samo za ovaj proizvod.',
                'ui'           => 1,
            ),
            array(
                'key'          => 'field_orto_show_price_highlights',
                'label'        => 'Prikaži isticanje cijene (cijena/kom + popust)',
                'name'         => 'orto_show_price_highlights',
                'type'         => 'true_false',
                'instructions' => 'Dodaje okvir s cijenom po komadu (precrtana redovna cijena/kom) i zelenu oznaku popusta (−XX%) uz svaku ponudu. Vrijedi samo za ovaj proizvod.',
                'ui'           => 1,
            ),
            array(
                'key'          => 'field_orto_show_countdown',
                'label'        => 'Show countdown (scarcity bar)',
                'name'         => 'orto_show_countdown',
                'type'         => 'true_false',
                'instructions' => 'Shows a scarcity/urgency bar with an evergreen per-visitor countdown above the offers. Applies only to this product.',
                'ui'           => 1,
            ),
            array(
                'key'               => 'field_orto_countdown_minutes',
                'label'             => 'Countdown duration (minutes)',
                'name'              => 'orto_countdown_minutes',
                'type'              => 'number',
                'instructions'      => 'How many minutes the countdown runs per visitor. Default 10. Resets discreetly on the next visit once it expires.',
                'default_value'     => 10,
                'min'               => 1,
                'max'               => 1440,
                'append'            => 'min',
                'conditional_logic' => array(
                    array(
                        array( 'field' => 'field_orto_show_countdown', 'operator' => '==', 'value' => '1' ),
                    ),
                ),
            ),
            array(
                'key'               => 'field_orto_countdown_stock',
                'label'             => 'Remaining stock (pieces)',
                'name'              => 'orto_countdown_stock',
                'type'              => 'number',
                'instructions'      => 'Number shown in the bar ("Only X left"). Set 0 or leave empty to hide it.',
                'default_value'     => 27,
                'min'               => 0,
                'max'               => 9999,
                'append'            => 'pcs',
                'conditional_logic' => array(
                    array(
                        array( 'field' => 'field_orto_show_countdown', 'operator' => '==', 'value' => '1' ),
                    ),
                ),
            ),
        ),
        'location'   => array(
            array(
                array( 'param' => 'post_type', 'operator' => '==', 'value' => 'product' ),
            ),
        ),
        'menu_order' => 0,
        'position'   => 'normal',
        'style'      => 'default',
        'active'     => true,
    ) );
}

/**
 * Croatian declension for garment nouns used in gratis labels.
 * Both "majica" (t-shirt) and "bokserica" (boxers) are -ica feminine nouns that
 * decline identically; only the stem differs (majic- vs bokseric-).
 * 1 -icu, 2-4 -ice, 5+ -ica. Free adjective: besplatnu/besplatne/besplatnih.
 *
 * @param int    $n    Count.
 * @param bool   $free Prefix the "free" adjective when true.
 * @param string $type Garment type: 'majica' (default) or 'bokserica'.
 */
function gck_hr_majice_phrase( int $n, bool $free = false, string $type = 'majica' ) : string {
    $m100 = $n % 100;
    $m10  = $n % 10;

    $is1   = ( $m10 === 1 && $m100 !== 11 );
    $is234 = ( in_array( $m10, array( 2, 3, 4 ), true ) && ! in_array( $m100, array( 12, 13, 14 ), true ) );

    if ( $type === 'bokserica' ) {
        $stem = 'bokseric';
    } elseif ( $type === 'carapa' ) {
        $stem = 'čarap'; // čarapu / čarape / čarapa
    } elseif ( $type === 'grudnjak' ) {
        // grudnjak: grudnjak / grudnjaka / grudnjaka
        if ( $n % 10 === 1 && $n % 100 !== 11 ) { $adj = 'besplatan'; $noun = 'grudnjak'; }
        elseif ( in_array( $n % 10, array( 2, 3, 4 ), true ) && ! in_array( $n % 100, array( 12, 13, 14 ), true ) ) { $adj = 'besplatna'; $noun = 'grudnjaka'; }
        else { $adj = 'besplatnih'; $noun = 'grudnjaka'; }
        return $free ? ( $adj . ' ' . $noun ) : $noun;
    } elseif ( $type === 'gacice' ) {
        // gacice so pluralia tantum: 1-4 gacice / besplatne gacice, 5+ gacica / besplatnih gacica.
        if ( $is1 || $is234 ) { $adj = 'besplatne'; $noun = 'gaćice'; } else { $adj = 'besplatnih'; $noun = 'gaćica'; }
        return $free ? ( $adj . ' ' . $noun ) : $noun;
    } elseif ( $type === 'steznica' ) {
        $stem = 'steznic'; // steznicu / steznice / steznica
    } elseif ( $type === 'kosulja' ) {
        $stem = 'košulj'; // košulju / košulje / košulja
    } else {
        $stem = 'majic';
    }

    if ( $is1 ) {
        $adj = 'besplatnu'; $noun = $stem . 'u';
    } elseif ( $is234 ) {
        $adj = 'besplatne'; $noun = $stem . 'e';
    } else {
        $adj = 'besplatnih'; $noun = $stem . 'a';
    }

    return $free ? ( $adj . ' ' . $noun ) : $noun;
}

add_action( 'woocommerce_before_add_to_cart_button', 'gck_render_bundle_selector', 5 );

function gck_render_bundle_selector() {

    global $product;


    if ( ! is_product() || ! $product || ! gck_is_orto_bundle_enabled( $product->get_id() ) ) {
        return;
    }

    $product_id = $product->get_id();

    $offers = gck_get_bundle_offers( $product_id );
    if ( empty( $offers ) ) {
        return;
    }

    // Per-product display toggles (registered in code).
    $precheck_second       = (bool) get_field( 'orto_precheck_second', $product_id );
    $show_gratis           = (bool) get_field( 'orto_show_gratis_labels', $product_id );
    $show_price_highlights = (bool) get_field( 'orto_show_price_highlights', $product_id );
    // Alternativni izbornici (Velicina + Boja kao dropdown) — ukljucuje se po proizvodu.
    $gck_alt_dropdowns     = function_exists( 'get_field' )
        ? (bool) get_field( 'orto_alt_dropdowns', $product_id )
        : (bool) get_post_meta( $product_id, 'orto_alt_dropdowns', true );

    // Garment type for gratis labels: "bokserica" (boxers), "carapa"
    // (compression socks) vs default "majica" (t-shirt). Detect via product
    // category or slug/name so each product gets the correct noun.
    $gck_garment = 'majica';
    if (
        has_term( array( 'orto-bokserice', 'orto-bokserice2' ), 'product_cat', $product_id )
        || ( stripos( (string) $product->get_slug(), 'bokseric' ) !== false )
        || ( stripos( (string) $product->get_name(), 'bokseric' ) !== false )
    ) {
        $gck_garment = 'bokserica';
    } elseif (
        has_term( array( 'orto-kompresijske-carape' ), 'product_cat', $product_id )
        || ( stripos( (string) $product->get_slug(), 'nogavic' ) !== false )
        || ( stripos( (string) $product->get_slug(), 'carap' ) !== false )
        || ( stripos( (string) $product->get_name(), 'čarap' ) !== false )
        || ( stripos( (string) $product->get_name(), 'nogavic' ) !== false )
    ) {
        // Compression SOCKS only. Note: the compression MAJICA (orto-kompresijske-majice)
        // must NOT match here — it keeps the default "majica" noun.
        $gck_garment = 'carapa';
    } elseif (
        has_term( array( 'orto-bra', 'orto-ondersteun' ), 'product_cat', $product_id )
        || ( stripos( (string) $product->get_slug(), 'noriks-bra' ) !== false )
    ) {
        // NORIKS BRA je grudnjak, ne majica.
        $gck_garment = 'grudnjak';
    } elseif (
        has_term( array( 'orto-kneefix' ), 'product_cat', $product_id )
        || ( stripos( (string) $product->get_slug(), 'kneefix' ) !== false )
        || ( stripos( (string) $product->get_name(), 'kneefix' ) !== false )
    ) {
        // KneeFix je steznica za koljeno, ne majica.
        $gck_garment = 'steznica';
    } elseif ( has_term( array( 'orto-dryseam' ), 'product_cat', $product_id ) ) {
        // DrySeam: gacice (oznake Izaberi 1 gacice / Izaberi jos 1 besplatne gacice).
        $gck_garment = 'gacice';
    } elseif (
        has_term( array( 'orto-sr' ), 'product_cat', $product_id )
        || ( stripos( (string) $product->get_slug(), 'noriks-sr' ) !== false )
    ) {
        // NORIKS FlexShirt je košulja, ne majica.
        $gck_garment = 'kosulja';
    }

    // Countdown / scarcity element (registered in code, per-product toggle).
    $show_countdown    = (bool) get_field( 'orto_show_countdown', $product_id );
    $countdown_minutes = (int) get_field( 'orto_countdown_minutes', $product_id );
    if ( $countdown_minutes < 1 || $countdown_minutes > 1440 ) {
        $countdown_minutes = 10;
    }
    $countdown_stock = (int) get_field( 'orto_countdown_stock', $product_id );
    if ( $countdown_stock < 0 ) {
        $countdown_stock = 0;
    }

    $custom_attrs = gck_get_custom_attributes_in_order( $product );

    // Special orto products that don't use the standard colour + size selectors:
    //  - orto-bunion  : quantity-only bundle, NO colour and NO size selectors.
    //  - orto-ortopas : single "Veličina" attribute, no colour (size selector only).
    // Every other product keeps the original 2-attribute (colour + size) requirement.
    // Podnaslovi ponuda (naziv paketa ispod naslova) — zasad samo Polar NORIKS Cloth.
    if ( has_term( array( 'orto-cloath' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( 'Set za kupaonicu', 'Paket za cijeli dom', 'Paket za obitelj i prijatelje' );
    } elseif ( has_term( array( 'orto-seal' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( 'Uređaj + 10 vrećica', 'Uređaj + 20 vrećica', 'Uređaj + 30 vrećica' );
    } elseif ( has_term( array( 'orto-acryliques' ), 'product_cat', $product_id ) ) {
        // Flomasteri: kartice kot na originalu (monpetitcurieux.fr) - naslov + podnaslov pod njim.
        $gck_offer_subs = array( 'Od 24 do 168 boja', '2 kompleta po izboru', '3 kompleta po izboru' );
    } elseif ( has_term( array( 'orto-twisthook' ), 'product_cat', $product_id ) ) {
        // TwistHook: 1 komplet = 4 kukice (David 29.10.: mora biti jasno, koliko kukica dobis).
        $gck_offer_subs = array( '1 komplet u boji po izboru', '2 kompleta u bojama po izboru', '3 kompleta u bojama po izboru' );
    } elseif ( has_term( array( 'orto-brewer' ), 'product_cat', $product_id ) ) {
        // Brewer: aparat za kavu - jasno, kaj dobis v vsakem paketu.
        $gck_offer_subs = array( '1 aparat · 8 šalica za 6 minuta', '2 aparata – za dom i ured', '3 aparata – za dom, ured i poklon' );
    } elseif ( has_term( array( 'orto-elowen' ), 'product_cat', $product_id ) ) {
        // Elowen: ogrtac od merino vune - jasno, koliko ogrtacev dobis (boja po izboru za vsakega).
        $gck_offer_subs = array( '1 ogrtač · boja po izboru', '2 ogrtača – za sebe i za poklon', '3 ogrtača – u tri boje' );
    } elseif ( has_term( array( 'orto-emsbunion' ), 'product_cat', $product_id ) ) {
        // EMS Bunion: korektor cuklja - 1 za lijevo ali desno stopalo, 2 = oba stopala (kot Both Feet na originalu).
        $gck_offer_subs = array( '1 uređaj · lijevo ili desno stopalo', '2 uređaja – za oba stopala', '3 uređaja – oba stopala + za poklon' );
    } elseif ( has_term( array( 'orto-dryseam' ), 'product_cat', $product_id ) ) {
        // DrySeam (David 3.11.): ponudbe kot na originalu in v oglasih - 1+1, 2+2 in 3+4 GRATIS.
        $gck_offer_subs = array( '2 gaćice – plaćate jedne', '4 gaćice – plaćate dvoje', '7 gaćica – plaćate troje' );
    } elseif ( has_term( array( 'orto-kneesleeve' ), 'product_cat', $product_id ) ) {
        // KneeSleeve (David 4.11.): v kompletu navlaka za obe nogi.
        $gck_offer_subs = array( 'Komplet za obje noge – lijevu i desnu', '2 kompleta – za obje noge', '3 kompleta – za obje noge' );
    } elseif ( has_term( array( 'orto-leakbrief' ), 'product_cat', $product_id ) ) {
        // LeakBrief (David 4.11.): v gumbu jasno, da so gacice perive in za veckratno uporabo.
        $gck_offer_subs = array( 'Perive · za višekratnu upotrebu', 'Svake u veličini i boji po izboru · perive', 'Svake u veličini i boji po izboru · perive' );
    } elseif ( has_term( array( 'orto-busyboard' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( 'Boja i verzija po izboru', 'Svaka ploča u boji i verziji po izboru', 'Svaka ploča u boji i verziji po izboru' );
    } elseif ( has_term( array( 'orto-spotpro' ), 'product_cat', $product_id ) ) {
        // Kartica za pracenje PRO: jasno, koliko kartic dobis (boja po izboru za vsako).
        $gck_offer_subs = array( '1 kartica · boja po izboru', '2 kartice – novčanik i prtljaga', '3 kartice – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-spotminder' ), 'product_cat', $product_id ) ) {
        // Kartica za pracenje: jasno, koliko kartic dobis (boja po izboru za vsako).
        $gck_offer_subs = array( '1 kartica · boja po izboru', '2 kartice – novčanik i prtljaga', '3 kartice – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-kneewrap' ), 'product_cat', $product_id ) ) {
        // KneeWrap: steznik za koljeno, prodaja se v paru (kot Pair na originalu) - velicina po izboru za vsak par.
        $gck_offer_subs = array( '1 par · za oba koljena', '2 para – za trening i rezervu', '3 para – za cijelu ekipu' );
    } elseif ( has_term( array( 'orto-sheer' ), 'product_cat', $product_id ) ) {
        // Sheer: prozirne hulahop carape - jasno, koliko parov dobis (velicina po izboru za vsak par).
        $gck_offer_subs = array( '1 par · veličina po izboru', '2 para – za posao i izlaske', '3 para – za cijeli tjedan' );
    } elseif ( has_term( array( 'orto-adapter' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 adapter · za jedan auto', '2 adaptera – za oba auta', '3 adaptera – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-leggings' ), 'product_cat', $product_id ) ) {
        // Thermal Sculpt: termo tajice - ton koze in velicina po izboru za vsak par.
        $gck_offer_subs = array( '1 par · ton i veličina po izboru', '2 para – za posao i izlaske', '3 para – za cijelu zimu' );
    } elseif ( has_term( array( 'orto-kleanpro' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 kapsula · za jedan WC', '2 kapsule – za dva WC-a', '3 kapsule – za cijeli dom' );
    } elseif ( has_term( array( 'orto-travelvac' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 pumpa · s vakuumskim vrećicama', '2 pumpe – za vas i suputnika', '3 pumpe – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-corgifit' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 oprsnica · boja i veličina po izboru', '2 oprsnice – za šetnju i rezervu', '3 oprsnice – za cijeli čopor' );
    } elseif ( has_term( array( 'orto-sconces' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 set · 2 zidne lampe – boja po izboru', '2 seta – 4 lampe za dvije sobe', '3 seta – 6 lampi za cijeli dom' );
    } elseif ( has_term( array( 'orto-woodsalve' ), 'product_cat', $product_id ) ) {
        // WoodRevive (David 16.11.): ponudbe kot na originalu - kupi 1 dobis 1 gratis (1+1, 2+2, 3+3).
        $gck_offer_subs = array( '2 posude po 227 g – plaćate jednu', '4 posude – plaćate dvije', '6 posuda – plaćate tri' );
    } elseif ( has_term( array( 'orto-sweeper' ), 'product_cat', $product_id ) ) {
        // Sweeper: vsaka kartica 1 cistac v svoji velikosti (David 16.11., kot na originalu "Choose your size").
        $gck_offer_subs = array( 'Za manja dvorišta i brza čišćenja', 'Najpopularnija – većina dvorišta u par prolaza', 'Za velika dvorišta – najmanje prolaza' );
    } elseif ( has_term( array( 'orto-bodysculpt' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 uređaj · s USB kabelom i uputama', '2 uređaja – za vas i poklon', '3 uređaja – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-straw' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 slamka · s kompletom za filtraciju', '2 slamke – za dom i auto', '3 slamke – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-lockd' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 brava · boja po izboru, 3 ključa', '2 brave – za oba auta', '3 brave – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-defender' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 lokot · boja po izboru, 3 ključa', '2 lokota – za oba auta', '3 lokota – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-wallet' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 novčanik · boja po izboru', '2 novčanika – za vas i za poklon', '3 novčanika – najbolja vrijednost' );
    } elseif ( has_term( array( 'orto-pillow' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 jastuk s jastučnicom', '2 jastuka – za vas i partnera', 'Komplet – rezervna jastučnica za svaki jastuk' );
    } elseif ( has_term( array( 'orto-pawfence' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 ogrlica + 1 daljinski upravljač', '2 ogrlice + 1 daljinski – za dva psa', '3 ogrlice + 1 daljinski – za tri psa' );
    } elseif ( has_term( array( 'orto-boxbag' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 vreća · izdanje po izboru', '2 vreće – kombinirajte izdanja', '3 vreće – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-backrelax' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 masažer · 3 funkcije u jednom', '2 masažera – za vas i partnera', '3 masažera – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-pawfile' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 kutija · za jednu mačku', '2 kutije – za dvije mačke ili dvije sobe', '3 kutije – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-rollpro' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 valjak · za jednu osobu', '2 valjka – za vas i partnera', '3 valjka – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-cardwallet' ), 'product_cat', $product_id ) ) {
        // David 18.11.: jasno, da kupec dobi samo novcanik - kartica-lokator in kartice s slik niso v paketu.
        // David 18.11. (3): v ponudbi samo novcanik - brez omembe kartic.
        $gck_offer_subs = array( 'Dobivate: 1 novčanik CardSafe u boji po izboru', 'Dobivate: 2 novčanika CardSafe, svaki u boji po izboru', 'Dobivate: 3 novčanika CardSafe, svaki u boji po izboru' );
    } elseif ( has_term( array( 'orto-clickwallet' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 novčanik · boja po izboru', '2 novčanika – za vas i za poklon', '3 novčanika – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-filterless' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 fontana · za jednog psa', '2 fontane – voda na svakom katu', '3 fontane – za cijeli dom' );
    } elseif ( has_term( array( 'orto-chewtoy' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 igračka · životinja po izboru', '2 igračke – za zamjenu', '3 igračke – za više pasa' );
    } elseif ( has_term( array( 'orto-postpartum' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 haljina · za porod', '2 haljine – jedna za porod, jedna za poslije', '3 haljine – za porod, babinje i dom' );
    } elseif ( has_term( array( 'orto-mshirt' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 košulja · boja po izboru', '2 košulje – kombinirajte boje', '3 košulje – za cijeli tjedan' );
    } elseif ( has_term( array( 'orto-duoseat' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 sjedalo · za drugo dijete', '2 sjedala – za dvoja kolica', '3 sjedala – i za baku i djeda' );
    } elseif ( has_term( array( 'orto-aparat' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 komplet · 2 aparata + kutija za punjenje', '2 kompleta – za vas i partnera', '3 kompleta – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-survival' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 komplet · za vas', '2 kompleta – za dom i auto', '3 kompleta – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-nvision' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 naočale · za vas', '2 naočala – za vas i partnera', '3 naočala – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-roadpillow' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 jastuk · za vas', '2 jastuka – za vas i partnera', '3 jastuka – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-periodbelt' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 pojas · za vas', '2 pojasa – za vas i sestru ili prijateljicu', '3 pojasa – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-bidet' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 nastavak · za jednu kupaonicu', '2 nastavka – kupaonica i WC', '3 nastavka – za cijeli dom' );
    } elseif ( has_term( array( 'orto-puncher' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 komplet · za vas', '2 kompleta – za vas i prijatelja', '3 kompleta – za cijelu radionicu' );
    } elseif ( has_term( array( 'orto-trainer' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 trenažer · za vas', '2 trenažera – za vas i prijatelja', '3 trenažera – za cijelu ekipu iz teretane' );
    } elseif ( has_term( array( 'orto-cozymat' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 podloga · za jednog ljubimca', '2 podloge – za dva omiljena mjesta', '3 podloge – za više ljubimaca ili mjesta' );
    } elseif ( has_term( array( 'orto-warming' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 podloga · za jednog ljubimca', '2 podloge – za dva omiljena mjesta', '3 podloge – za više ljubimaca ili mjesta' );
    } elseif ( has_term( array( 'orto-trousers' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 par · boja, kroj i duljina po izboru', '2 para – svaki po izboru', '3 para – za cijelu zimu' );
    } elseif ( has_term( array( 'orto-universal' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 štitnik · do godinu dana', '2 štitnika – za vas i partnera', '3 štitnika – za tri godine' );
    } elseif ( has_term( array( 'orto-nebulizer' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 inhalator · za vas', '2 inhalatora – za kuću i za put', '3 inhalatora – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-ginger' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 boca · do 60 čašica', '6 boca – zaliha za cijelu sezonu', '12 boca – za obitelj ili ured' );
    } elseif ( has_term( array( 'orto-vocalmist' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 inhalator · za vašu torbu', '2 inhalatora – za studio i za put', '3 inhalatora – za cijeli bend ili zbor' );
    } elseif ( has_term( array( 'orto-blato' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 otirač · za ulazna vrata', '2 otirača – ulaz i stražnja vrata', '3 otirača – ulaz, kuhinja i kupaonica' );
    } elseif ( has_term( array( 'orto-glezenj' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 rukav · za jedno stopalo', '2 rukava – za oba stopala', '3 rukava – par + rezerva za pranje' );
    } elseif ( has_term( array( 'orto-cupper' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( 'Uštedite', 'Popularno', 'Najbolja vrijednost' );
    } elseif ( has_term( array( 'orto-gripblock' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 GripBlock · za vas', '2 GripBlocka – za vas i prijatelja', '3 GripBlocka – za cijelu ekipu' );
    } elseif ( has_term( array( 'orto-ioniser' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 ionizator · za jednu sobu', '2 ionizatora – dnevni boravak i spavaća soba', '3 ionizatora – za cijeli dom' );
    } elseif ( has_term( array( 'orto-cushion' ), 'product_cat', $product_id ) ) {
        // Mitja/David 2.12. (3/3): ponudbe kot original - 1 vozac / komplet vozac + suvozac / 2x vozac za siroko sjedalo.
        $gck_offer_subs = array(
            'U paketu: 1 jastuk za vozača (36,5 x 40 x 4 cm) s podesivim remenima',
            'U paketu: 1 jastuk za vozača (36,5 x 40 x 4 cm) + 1 jastuk za suvozača (21 x 31 cm), oba s podesivim remenima',
            'U paketu: 2 jastuka za vozača (36,5 x 40 x 4 cm) s podesivim remenima – za motore sa širokim sjedalom',
        );
    } elseif ( has_term( array( 'orto-valuables' ), 'product_cat', $product_id ) ) {
        // David 2.12.: v ponudbi podrobno, kaj kupec dobi (vsebina paketa iz FAQ - original "What's in the box").
        $gck_offer_subs = array(
            '1 kamera za ulaz ILI dvorište · u paketu: microSD kartica (već u kameri), ravni i kosi nosač za prozor, 2 ljepljive podloge, kabel USB-C 3 m i upute',
            '2 kamere za ulaz I dvorište · svaka s microSD karticom, 2 nosača za prozor, 2 ljepljive podloge, kabelom USB-C 3 m i uputama',
            '3 kamere za zaštitu cijele kuće · svaka s microSD karticom, 2 nosača za prozor, 2 ljepljive podloge, kabelom USB-C 3 m i uputama',
        );
    } elseif ( has_term( array( 'orto-metulje' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 kućica · za vaš vrt', '2 kućice – za vas i nekoga dragog', '3 kućice – za cijeli vrt' );
    } elseif ( has_term( array( 'orto-calmpulse' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 uređaj · za vas', '2 uređaja – za vas i sestru ili prijateljicu', '3 uređaja – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-tummyhush' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 pojas · isprobajte', '2 pojasa – jedan kod kuće, jedan kod bake', '3 pojasa – jedan uvijek u pranju' );
    } elseif ( has_term( array( 'orto-saunadecke' ), 'product_cat', $product_id ) ) {
        // David 3.12.: v ponudbi odpisano, kaj kupec dobi (original "Was ist im Lieferumfang enthalten?": Saunadecke, Controller, Tragetasche).
        $gck_offer_subs = array(
            '1 deka za vas · u paketu: infracrvena sauna deka (1,85 m), upravljač sa 6 razina topline i tajmerom do 60 min i torba za nošenje',
            '2 deke – za vas i partnera · svaka sa svojim upravljačem (6 razina, tajmer do 60 min) i torbom za nošenje',
            '3 deke – za cijelu obitelj · svaka sa svojim upravljačem (6 razina, tajmer do 60 min) i torbom za nošenje',
        );
    } elseif ( has_term( array( 'orto-hothug' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 termofor · za vas', '2 termofora – za vas i nekoga dragog', '3 termofora – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-uvlight' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 svjetlo · za jednu kupaonicu', '2 svjetla – kupaonica i WC', '3 svjetla – za cijeli dom' );
    } elseif ( has_term( array( 'orto-purifier' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 pročišćivač · za jednu sobu', '2 pročišćivača – spavaća i dnevna soba', '3 pročišćivača – za cijeli dom' );
    } elseif ( has_term( array( 'orto-slouchsocks' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 komplet · 5 pari u 5 boja', '2 kompleta – 10 pari, za vas i poklon', '3 kompleta – 15 pari za cijelu zimu' );
    } elseif ( has_term( array( 'orto-neurosoothe' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 NeuroSoothe · za vas', '2 NeuroSoothe – za vas i partnera', '3 NeuroSoothe – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-novaflow' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 uređaj · za jednu osobu', '2 uređaja – za vas i partnera', '3 uređaja – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-biochips' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 naljepnica · za jedan uređaj', '2 naljepnice – mobitel i tablet', '3 naljepnice – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-grandpa' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 maska · lice po izboru', '2 maske – kombinirajte lica', '3 maske – sva tri lica za ekipu' );
    } elseif ( has_term( array( 'orto-perfclogs' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 par · boja i veličina po izboru', '2 para – za posao i za kuću', '3 para – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-sleekbrush' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 četka · boja po izboru', '2 četke – za vas i kćer ili prijateljicu', '3 četke – najbolja vrijednost' );
    } elseif ( has_term( array( 'orto-straw2' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 slamka · s vrećicom i štrcaljkom', '2 slamke – kuća i auto', '3 slamke – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-tank' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 majica · boja i veličina po izboru', '2 majice – za svaki dan', '3 majice – cijeli tjedan bez grudnjaka' );
    } elseif ( has_term( array( 'orto-boots' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 par · boja i veličina po izboru', '2 para – za vas i partnera', '3 para – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-nyslipper' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 par · boja i veličina po izboru', '2 para – za vas i za nju', '3 para – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-gripsocks' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 par · boja i veličina po izboru', '2 para – za trening i utakmicu', '3 para – za cijeli tjedan' );
    } elseif ( has_term( array( 'orto-skinlift' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 uređaj · s gelom i punjačem', '2 uređaja – za vas i poklon', '3 uređaja – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-supreme' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( '1 sušilo · s XL difuzorom', '2 sušila – za vas i poklon', '3 sušila – za cijelu obitelj' );
    } elseif ( has_term( array( 'orto-capri' ), 'product_cat', $product_id ) ) {
        // Capri: polo majica - jasno, koliko majic dobis (boja in velicina po izboru za vsako).
        $gck_offer_subs = array( '1 majica · boja i veličina po izboru', '2 majice – za posao i vikend', '3 majice – za cijeli tjedan' );
    } elseif ( has_term( array( 'orto-comptank' ), 'product_cat', $product_id ) ) {
        // CompTank: kompresijska potkosulja - jasno, koliko majic dobis (boja in velicina po izboru za vsako).
        $gck_offer_subs = array( '1 majica · boja i veličina po izboru', '2 majice – jedna na sebi, jedna u pranju', '3 majice – za cijeli tjedan' );
    } elseif ( has_term( array( 'orto-runshort' ), 'product_cat', $product_id ) ) {
        // RunShort: kratke hlace za trcanje 2-u-1 - jasno, koliko hlac dobis (velicina po izboru za vsak par).
        $gck_offer_subs = array( '1 hlače · veličina po izboru', '2 hlače – za trening i utrku', '3 hlače – za cijeli tjedan trčanja' );
    } elseif ( has_term( array( 'orto-topper' ), 'product_cat', $product_id ) ) {
        // 3D Topperi: digitalni komplet - jasno, kaj dobis v vsakem paketu (750+ dizajnov + 6 bonusov).
        $gck_offer_subs = array( '750+ dizajna + 6 bonusa · preuzimanje odmah', '2 kompleta – za vas i za poklon', '3 kompleta – za vas i dva poklona' );
    } elseif ( has_term( array( 'orto-popuptent' ), 'product_cat', $product_id ) ) {
        // PopUp: vsak gumb svoja velikost kot na originalu (David 29.10.: jasno, za koliko oseb).
        $gck_offer_subs = array( 'Mali šator + cerada gratis', 'Veliki šator + cerada gratis', 'Mali + veliki šator + 2 cerade gratis' );
    } elseif ( has_term( array( 'orto-slipshort' ), 'product_cat', $product_id ) ) {
        $gck_offer_subs = array( 'Veličina i boja po izboru', 'Svake hlačice u veličini i boji po izboru', 'Svake hlačice u veličini i boji po izboru' );
    } elseif ( has_term( array( 'orto-seamthong' ), 'product_cat', $product_id ) ) {
        // SeamThong: v vsakem kompletu vsaka tanga svoja velikost in barva (David 29.10.).
        $gck_offer_subs = array( 'Svaka tanga u veličini i boji po izboru', 'Svaka tanga u veličini i boji po izboru', 'Svaka tanga u veličini i boji po izboru' );
    } elseif ( has_term( array( 'orto-tactical' ), 'product_cat', $product_id ) ) {
        // TacBelt: jedna velicina (David 29.10.: mora biti jasno, da je remen za vse velicine).
        $gck_offer_subs = array( 'Jedna veličina za sve – do 120 cm', 'Jedna veličina do 120 cm · svaki u boji po izboru', 'Jedna veličina do 120 cm · svaki u boji po izboru' );
    } elseif ( has_term( array( 'orto-beltfit' ), 'product_cat', $product_id ) ) {
        // BeltFit: jedna velicina kot TacBelt/AutoLock (David 29.10.: velja za vse remene).
        $gck_offer_subs = array( 'Jedna veličina za sve – do 125 cm', 'Jedna veličina do 125 cm · svaki u boji po izboru', 'Jedna veličina do 125 cm · svaki u boji po izboru' );
    } elseif ( has_term( array( 'orto-ratchet' ), 'product_cat', $product_id ) ) {
        // AutoLock: jedna velicina (David 29.10.: mora biti jasno, da je remen za vse velicine).
        $gck_offer_subs = array( 'Jedna veličina za sve – do 130 cm', 'Jedna veličina do 130 cm · svaki u boji po izboru', 'Jedna veličina do 130 cm · svaki u boji po izboru' );
    } elseif ( has_term( array( 'orto-winecooler' ), 'product_cat', $product_id ) ) {
        // WineCooler 13.12.: 1+1 / 2+2 / 3+3 GRATIS - jasno, koliko kosov dobis.
        $gck_offer_subs = array( 'Dobivate 2 komada · plaćate samo 1', 'Dobivate 4 komada · plaćate samo 2', 'Dobivate 6 komada · plaćate samo 3' );
    } else {
        $gck_offer_subs = array();
    }
    // Mala oznaka pokraj naslova ponude (index => tekst). Trenutno se ne koristi.
    $gck_offer_tags = array();

    // Slicica u kartici ponude (index => datoteka u temi /img/seal/).
    $gck_offer_imgs = has_term( array( 'orto-seal' ), 'product_cat', $product_id )
        ? array( 'seal-paket-10-v2.jpg', 'seal-paket-20-v2.jpg', 'seal-paket-30-v2.jpg' )
        : array();
    // Flomasteri: slicica kompleta v vsaki kartici kot na originalu (pot z / = relativno na /img/).
    if ( has_term( array( 'orto-acryliques' ), 'product_cat', $product_id ) ) {
        $gck_offer_imgs = array( 'acryliques/noriks-acryliques-kartica.webp', 'acryliques/noriks-acryliques-kartica.webp', 'acryliques/noriks-acryliques-kartica.webp' );
    }
    // Premium kartice ponud (David 29.10.: „1x kom" izgleda poceni) - slicica izdelka v kartici, opisni naslov,
    // vrstica „Ustedite X €" in znacka kot na originalih (Kaching). Slicica: komplet z originala ali glavna slika izdelka.
    $gck_premium_cards = has_term( array( 'orto-utilitypants', 'orto-gordura', 'orto-bodysculpt', 'orto-filterless', 'orto-purifier', 'orto-uvlight', 'orto-periodbelt', 'orto-puncher', 'orto-trainer', 'orto-calmpulse', 'orto-metulje', 'orto-valuables', 'orto-universal', 'orto-nebulizer', 'orto-vocalmist', 'orto-ginger', 'orto-cupper', 'orto-gripblock', 'orto-glezenj', 'orto-blato', 'orto-ioniser', 'orto-cushion', 'orto-warming', 'orto-cozymat', 'orto-bidet', 'orto-saunadecke', 'orto-tummyhush', 'orto-hothug', 'orto-roadpillow', 'orto-nvision', 'orto-survival', 'orto-aparat', 'orto-duoseat', 'orto-neurosoothe', 'orto-slouchsocks', 'orto-travelvac', 'orto-kleanpro', 'orto-leggings', 'orto-mshirt', 'orto-postpartum', 'orto-corgifit', 'orto-sconces', 'orto-woodsalve', 'orto-cardwallet', 'orto-clickwallet', 'orto-novaflow', 'orto-biochips', 'orto-sweeper', 'orto-puretitan', 'orto-wakealarm', 'orto-earcalm', 'orto-seamthong', 'orto-slipshort', 'orto-kneesleeve', 'orto-popuptent', 'orto-twisthook', 'orto-lumiwand', 'orto-topper', 'orto-brewer', 'orto-elowen', 'orto-runshort', 'orto-comptank', 'orto-capri', 'orto-supreme', 'orto-skinlift', 'orto-gripsocks', 'orto-nyslipper', 'orto-boots', 'orto-tank', 'orto-boxbag', 'orto-pawfence', 'orto-pillow', 'orto-wallet', 'orto-defender', 'orto-lockd', 'orto-straw', 'orto-backrelax', 'orto-pawfile', 'orto-rollpro', 'orto-sleekbrush', 'orto-chewtoy', 'orto-grandpa', 'orto-perfclogs', 'orto-straw2', 'orto-adapter', 'orto-sheer', 'orto-kneewrap', 'orto-spotminder', 'orto-spotpro', 'orto-busyboard', 'orto-emsbunion', 'orto-tactical', 'orto-ratchet', 'orto-steampro', 'orto-neckgrip', 'orto-diskret', 'orto-titancrep', 'orto-leash', 'orto-shiftclog', 'orto-shapeshorts', 'orto-beltfit', 'orto-mamabelt', 'orto-tusfilter', 'orto-leakbrief', 'orto-dryseam' ), 'product_cat', $product_id );
    if ( $gck_premium_cards && empty( $gck_offer_imgs ) ) {
        if ( has_term( 'orto-sweeper', 'product_cat', $product_id ) ) {
            // David 16.11.: vsaka kartica slika svoje velikosti (53 / 66 / 76 cm, napis sirine na sliki)
            $gck_offer_imgs = array( 'sweeper/noriks-sweeper-galerija-6.webp', 'sweeper/noriks-sweeper-galerija-8.webp', 'sweeper/noriks-sweeper-galerija-9.webp' );
        } elseif ( has_term( 'orto-pawfence', 'product_cat', $product_id ) ) {
            // David 16.11.: v kartici se jasno vidi, kaj dobite (1 / 2 / 3 ogrlice + 1 daljinski, kompleti z originala)
            $gck_offer_imgs = array( 'pawfence/noriks-pawfence-12-komplet-1.webp', 'pawfence/noriks-pawfence-13-komplet-2.webp', 'pawfence/noriks-pawfence-14-komplet-3.webp' );
        } elseif ( has_term( 'orto-shapeshorts', 'product_cat', $product_id ) ) {
            // Dejan 3.12.: samo hlacke na beli podlagi, brez modela in napisov.
            $gck_offer_imgs = array( 'shapeshorts/noriks-shapeshorts-kartica-v2-1.webp', 'shapeshorts/noriks-shapeshorts-kartica-v2-2.webp', 'shapeshorts/noriks-shapeshorts-kartica-v2-3.webp' );
        } elseif ( has_term( 'orto-shiftclog', 'product_cat', $product_id ) ) {
            // Dejan 3.12.: klompa na beli podlagi, menja se z barvo (gck_shiftclog_offer_img_js).
            $gck_offer_imgs = array( 'shiftclog/noriks-shiftclog-kartica-v2-c.webp', 'shiftclog/noriks-shiftclog-kartica-v2-cc.webp', 'shiftclog/noriks-shiftclog-kartica-v2-ccc.webp' );
        } elseif ( $gck_p6 = gck_port6_tip( $product_id ) ) {
            // Dejan 3.12.: samo izdelek na beli podlagi, toliko kosov, kot jih je v ponudbi; barvo menja gck_port6_js.
            $gck_p6_k = $gck_p6 . '/noriks-' . ( 'gordura' === $gck_p6 ? 'shapebody' : $gck_p6 ) . '-kartica-v2-';
            $gck_p6_c = in_array( $gck_p6, array( 'puretitan', 'leash' ), true ) ? 'x' : 'c';
            $gck_offer_imgs = array( $gck_p6_k . $gck_p6_c . '.webp', $gck_p6_k . $gck_p6_c . $gck_p6_c . '.webp', $gck_p6_k . $gck_p6_c . $gck_p6_c . $gck_p6_c . '.webp' );
        } elseif ( has_term( 'orto-biochips', 'product_cat', $product_id ) ) {
            // David 18.11.: na slicici v kartici toliko nalepk, kot jih je v ponudbi (1 / 2 / 3).
            // 18.11.: slika 2 kosov znova 1024 px, belo ozadje, enako merilo kot 1/3 - ?v=2 zaradi predpomnilnika.
            $gck_offer_imgs = array( 'biochips/noriks-biochips-crna-1.webp', 'biochips/noriks-biochips-crna-2.webp?v=2', 'biochips/noriks-biochips-crna-3.webp' );
        } elseif ( has_term( 'orto-uvlight', 'product_cat', $product_id ) ) {
            // David 20.11.: v kartici toliko svetilk, kolikor jih kupec dobi (1 / 2 / 3).
            $gck_offer_imgs = array( 'uvlight/noriks-uvlight-kartica-1.webp', 'uvlight/noriks-uvlight-kartica-2.webp', 'uvlight/noriks-uvlight-kartica-3.webp' );
        } elseif ( has_term( 'orto-pawfile', 'product_cat', $product_id ) ) {
            // David 18.11.: v karticah ponud slika, ne animacija (glavna slika izdelka je GIF z originala).
            $gck_offer_imgs = array_fill( 0, 3, 'pawfile/noriks-pawfile-kutija.webp' );
        } elseif ( has_term( 'orto-popuptent', 'product_cat', $product_id ) ) {
            $gck_offer_imgs = array( 'popuptent/noriks-popuptent-kartica-mali.webp', 'popuptent/noriks-popuptent-kartica-veliki.webp', 'popuptent/noriks-popuptent-kartica-obiteljski.webp' );
        } elseif ( has_term( 'orto-leakbrief', 'product_cat', $product_id ) ) {
            // David 4.11.: v gumbu samo gatke na beli podlagi, ne prva slika galerije (primerjava ulosci / gacice).
            $gck_offer_imgs = array_fill( 0, 3, 'leakbrief/noriks-leakbrief-kartica.webp' );
        } elseif ( has_term( 'orto-dryseam', 'product_cat', $product_id ) ) {
            // David 29.10.: v gumbu samo izdelek na beli podlagi (glavna slika je primerjava ulosci / gacice).
            $gck_offer_imgs = array( 'dryseam/noriks-dryseam-kartica.webp', 'dryseam/noriks-dryseam-kartica.webp', 'dryseam/noriks-dryseam-kartica.webp' );
        } elseif ( has_term( array( 'orto-wakealarm', 'orto-earcalm', 'orto-busyboard', 'orto-gripsocks' ), 'product_cat', $product_id ) ) {
            // David 3.11.: gumbi kot povsod - v kartici samo izdelek na beli podlagi (glavne slike imajo napise / ozadje).
            $gck_k = 'busyboard';
            foreach ( array( 'wakealarm', 'earcalm', 'gripsocks' ) as $gck_kk ) { if ( has_term( 'orto-' . $gck_kk, 'product_cat', $product_id ) ) { $gck_k = $gck_kk; break; } }
            // EarCalm 3.11.: nov izrez pisala na cisto beli podlagi - ?v=2 zaradi Cloudflare predpomnilnika.
            $gck_offer_imgs = array_fill( 0, 3, $gck_k . '/noriks-' . $gck_k . '-kartica.webp' . ( 'earcalm' === $gck_k ? '?v=2' : '' ) );
        } else {
            $gck_thumb = get_the_post_thumbnail_url( $product_id, 'woocommerce_thumbnail' );
            if ( $gck_thumb ) { $gck_offer_imgs = array( $gck_thumb, $gck_thumb, $gck_thumb ); }
        }
    }
    // Kartusi iznad kartice ponude (index => tekst).
    if ( has_term( array( 'orto-cloath', 'orto-cloud' ), 'product_cat', $product_id ) ) {
        $gck_offer_badges = array( 1 => 'NAJPRODAVANIJE', 2 => 'NAJBOLJA CIJENA' );
    } elseif ( has_term( array( 'orto-seal' ), 'product_cat', $product_id ) ) {
        $gck_offer_badges = array( 2 => 'NAJBOLJA VRIJEDNOST' );
    } elseif ( has_term( array( 'orto-acryliques' ), 'product_cat', $product_id ) ) {
        $gck_offer_badges = array( 1 => 'NAJBOLJA PONUDA' );
    } elseif ( $gck_premium_cards ) {
        $gck_offer_badges = array( 2 => 'NAJBOLJA PONUDA' );
    } else {
        $gck_offer_badges = array();
    }

    $gck_no_attrs    = has_term( array( 'orto-pillow', 'orto-sweeper', 'orto-pawfence', 'orto-woodsalve', 'orto-bodysculpt', 'orto-supreme', 'orto-skinlift', 'orto-straw', 'orto-straw2', 'orto-adapter', 'orto-popuptent', 'orto-leash', 'orto-titancrep', 'orto-neckgrip', 'orto-steampro', 'orto-freshseal', 'orto-widebeam', 'orto-wakeband', 'orto-wakealarm', 'orto-earcalm', 'orto-seatsleep', 'orto-daily', 'orto-vinocool', 'orto-odorpro', 'orto-gelcushion', 'orto-gelsit', 'orto-struja', 'orto-ritual', 'orto-retrobox', 'orto-faith', 'orto-devotions', 'orto-womens', 'orto-midnight', 'orto-viinia', 'orto-destapacan', 'orto-bracelet', 'orto-winecooler', 'orto-catfountain', 'orto-dishsheets', 'orto-phonestrap', 'orto-pal', 'orto-bowl', 'orto-gelseat', 'orto-kneebrace', 'orto-red', 'orto-seal', 'orto-snore', 'orto-cloud', 'orto-cloath', 'orto-hyd', 'orto-bunion', 'orto-flomasteri', 'orto-lumiwand', 'orto-topper', 'orto-brewer', 'orto-kleanpro', 'orto-backrelax', 'orto-pawfile', 'orto-rollpro', 'orto-neurosoothe', 'orto-purifier', 'orto-uvlight', 'orto-periodbelt', 'orto-puncher', 'orto-trainer', 'orto-calmpulse', 'orto-metulje', 'orto-valuables', 'orto-universal', 'orto-nebulizer', 'orto-ioniser', 'orto-cushion', 'orto-bidet', 'orto-roadpillow', 'orto-nvision', 'orto-survival', 'orto-aparat', 'orto-duoseat', 'orto-filterless', 'orto-vocalmist', 'orto-ginger', 'orto-cupper', 'orto-gripblock', 'orto-fisiorest', 'orto-glasspro', 'orto-norikshers', 'orto-noriks-hers', 'orto-ortopedski-jastuk', 'orto-controlpro', 'orto-kneeheat', 'orto-cards', 'noriks-cards', 'orto-noriks-cards', 'orto-norikshersbrush', 'orto-petdental', 'orto-calmingcollar', 'orto-therapillow', 'orto-grillbasket', 'orto-seatcushion', 'orto-groundingmat', 'orto-neckmassager', 'orto-upholsterycleaner', 'orto-kneelight', 'orto-travelkit', 'orto-breadbag', 'orto-pethairglove', 'orto-dualpillow', 'orto-calendar' ), 'product_cat', $product_id );
    $gck_single_size = has_term( array( 'orto-glezenj', 'orto-slouchsocks', 'orto-calm', 'orto-tusfilter', 'orto-corrector', 'orto-titaniumpan', 'orto-puretitan', 'orto-relief', 'orto-kneetape', 'orto-ortopas', 'orto-kidsnest', 'orto-norikshershairmagic', 'noriks-dental', 'orto-lift', 'orto-hug', 'orto-pre', 'orto-anklesleeve', 'orto-slabproof', 'orto-sheer', 'orto-insoles', 'orto-silkboxers', 'orto-vacuumsealer', 'orto-acryliques', 'orto-mattresstopper', 'orto-kidspillow', 'orto-airtravel', 'orto-runshort', 'orto-emsbunion', 'orto-kneewrap', 'orto-travelvac' ), 'product_cat', $product_id );

    // Relief ima en sam izbirnik (velicina), a tabelo velicin vseeno potrebuje.
    $gck_size_link_force = has_term( array( 'orto-slouchsocks', 'orto-corrector', 'orto-relief', 'orto-titaniumpan', 'orto-anklesleeve', 'orto-silkboxers', 'orto-mattresstopper', 'orto-kidspillow', 'orto-cashmeresweater', 'orto-runshort', 'orto-comptank', 'orto-capri', 'orto-gripsocks', 'orto-nyslipper', 'orto-boots', 'orto-perfclogs', 'orto-tank', 'orto-sheer', 'orto-leggings', 'orto-mshirt', 'orto-postpartum', 'orto-kneewrap' ), 'product_cat', $product_id );

    // SHGIFTS (orto-majica-darila): the SAME split-garment selector as SHBOX,
    // extended to 3 garment groups (4 majica + 1 bokserica + 1 čarapa). Gated
    // strictly to this category. This site's save/sync collapses product
    // attributes to a single Boja/Veličina, so the 3 groups' colour/size options
    // are sourced from hardcoded arrays fed into the EXACT SHBOX swatch/select
    // markup + CSS (see the render branch below). Detected early and bypasses the
    // attribute guards so it always renders regardless of product attributes.
    $gck_shgifts = has_term( 'orto-majica-darila', 'product_cat', $product_id );

    // KneeFix: dva izbornika (Velicina + Stranica) umjesto swatcheva boje. KneeWrap: od 4.11. (David) samo Velicina, brez izbire stabilizatorja.
    $gck_side_select = has_term( array( 'orto-kneefix' ), 'product_cat', $product_id );

    // NORIKS FlexShirt kosulja: TRI izbora kao na originalu (Boja + Velicina + Rukav).
    // Treci atribut se ne prepoznaje kao boja ni velicina, pa zavrsi u $split['others']
    // i ovdje ga uzimamo kao dodatni <select> uz par.
    // NORIKS HOME PowerHook: jedini izbor je BOJA i prikazuje se kao krugovi (kao original).
    $gck_single_color = has_term( array( 'orto-saunadecke', 'orto-tummyhush', 'orto-hothug', 'orto-cardwallet', 'orto-clickwallet', 'orto-novaflow', 'orto-biochips', 'orto-grandpa', 'orto-sleekbrush', 'orto-chewtoy', 'orto-wallet', 'orto-defender', 'orto-lockd', 'orto-boxbag', 'orto-sconces', 'orto-spotminder', 'orto-spotpro', 'orto-busyboard', 'orto-mamabelt', 'orto-beltfit', 'orto-tactical', 'orto-ratchet', 'orto-twisthook', 'orto-webshot', 'orto-aircircle', 'orto-sunover', 'orto-quiet', 'orto-tacpro', 'orto-salon', 'orto-home', 'orto-snug', 'orto-raincoat', 'orto-seatcover', 'orto-litterbox', 'orto-sleepearplugs', 'orto-travelpillow', 'orto-fleeceshawl', 'orto-bottlesling', 'orto-pillorganizer', 'orto-ultrasoniccleaner', 'orto-antitheftbag', 'orto-showertowel', 'orto-birdie', 'orto-birdie-3', 'orto-cashmeresweater', 'orto-elowen' ), 'product_cat', $product_id );

    // NORIKS ComfortJeans: treci izbornik Duljina (L26–L36) uz Boju i Velicinu, kao na originalu (Colour / Length / Waist Size).
    // NORIKS Classics: Nijansa (krugovi) + Velicina + Prsti, kot Color / Size / Style originala.
    $gck_extra_select = has_term( array( 'orto-sr', 'orto-comfortjeans', 'orto-trousers', 'orto-classics' ), 'product_cat', $product_id );
    $gck_extra_attr   = null;

    if ( ! $gck_no_attrs && ! $gck_single_size && ! $gck_single_color && ! $gck_shgifts && count( $custom_attrs ) < 2 ) return;

    $gck_single_is_color = false; // edini izbirnik je boja (kvadratic uz dropdown)
    $split  = gck_split_attrs_color_size( $custom_attrs );
    $colors = $split['colors'];
    $sizes  = $split['sizes'];

    if ( $gck_extra_select && ! empty( $split['others'] ) ) {
        $gck_extra_attr = $split['others'][0];
    }

    // NORIKS Classics: 'nijans' se sicer prepozna kot velicina - tu atribute razporedi po imenu.
    if ( has_term( 'orto-classics', 'product_cat', $product_id ) ) {
        $colors = array(); $sizes = array(); $gck_extra_attr = null;
        foreach ( $custom_attrs as $k => $a ) {
            $it = array( 'key' => $k, 'label' => (string) $a->get_name(), 'field_key' => 'attribute_' . $k, 'values' => (array) $a->get_options() );
            $n  = strtolower( remove_accents( $it['label'] ) );
            if ( strpos( $n, 'nijans' ) !== false ) $colors[] = $it;
            elseif ( strpos( $n, 'prst' ) !== false ) $gck_extra_attr = $it;
            else $sizes[] = $it;
        }
    }

    // KneeFix (dva izbornika): ne oslanjaj se na prepoznavanje naziva atributa.
    // Ako je uključen side-select, a podjela nije uspjela, uzmi redom:
    // prvi atribut = veličina, drugi = strana. Radi na svim tržištima bez obzira na jezik.
    if ( $gck_side_select && ( empty($colors) || empty($sizes) ) && count($custom_attrs) >= 2 ) {
        $all = array();
        foreach ( $custom_attrs as $k => $a ) {
            $all[] = array(
                'key'       => $k,
                'label'     => method_exists($a,'get_name') ? (string) $a->get_name() : (string) $k,
                'field_key' => 'attribute_' . $k,
                'values'    => is_array($a->get_options()) ? $a->get_options() : array(),
            );
        }
        $sizes  = array( $all[0] );
        $colors = array( $all[1] );
    }

    if ( $gck_single_color ) {
        // Samo boja, prikazana kao krugovi (bez selecta).
        $sizes = array();
        if ( empty( $colors ) && ! empty( $custom_attrs ) ) {
            $k = array_key_first( $custom_attrs );
            $a = $custom_attrs[ $k ];
            $colors = array( array( 'key' => $k, 'label' => (string) $a->get_name(),
                                    'field_key' => 'attribute_' . $k, 'values' => (array) $a->get_options() ) );
        }
    } elseif ( $gck_no_attrs ) {
        // Bunion: quantity-only, render offers with no colour/size pickers at all.
        $colors = array();
        $sizes  = array();
    } elseif ( $gck_single_size ) {
        // Jedan izbornik. Ako proizvod nema veličinu nego samo boju (NORIKS Dental:
        // Bijela / Crna), boja preuzima ulogu tog jedinog izbornika.
        if ( empty($sizes) && ! empty($colors) ) { $sizes = $colors; $colors = array(); $gck_single_is_color = true; }
        // NORIKS Calm: edini atribut ni ne boja ne velicina (Okus) - postane edini spustni seznam.
        if ( empty($sizes) && empty($colors) && ! empty($split['others']) ) { $sizes = array( $split['others'][0] ); }
        if ( empty($sizes) ) return;
    } elseif ( ! $gck_shgifts ) {
        if ( empty($colors) || empty($sizes) ) return;
    }

    $attr_groups = gck_pair_color_size_groups( $colors, $sizes );

    // "4-attribute case" in your implementation means we have 2 selector groups (majica + bokserica)
    $show_group_titles = ( count($attr_groups) > 1 );

    // Special product (SKU NORIKS-ORTO-SHBOX): show the two garment groups as separate
    // gratis-style sections ("Izaberi N majice" + "Izaberi još N bokserice gratis")
    // instead of interleaved pairs. Saved data structure stays identical (same field keys/indices).
    $gck_split_garments = ( strtoupper( (string) $product->get_sku() ) === 'NORIKS-ORTO-SHBOX' && count( $attr_groups ) >= 2 );

    ?>
    <style>
      /* Kratek opis izdelka: zelene kljukice namesto pik — za VSE izdelke s ponudbami. */
      .woocommerce-product-details__short-description ul {
        list-style: none !important; margin: 10px 0 14px !important; padding-left: 0 !important; }
      .woocommerce-product-details__short-description ul li {
        list-style: none !important; text-indent: 0 !important; margin: 0 0 7px !important;
        line-height: 1.45 !important; font-size: 15.5px !important;
        display: block !important; position: relative !important; padding-left: 31px !important; }
      .woocommerce-product-details__short-description ul li::marker { content: "" !important; }
      .woocommerce-product-details__short-description ul li::before { content: none !important; }
      .woocommerce-product-details__short-description ul li > span[class$="-tick"] {
        position: absolute !important; left: 0 !important; top: 1px !important;
        width: 21px; height: 21px; border-radius: 50%;
        background: #2f9e5f !important; color: #fff !important;
        font-size: 12px !important; font-weight: 800 !important; line-height: 21px !important;
        text-align: center !important; display: inline-block !important; }
      .woocommerce-product-details__short-description p:first-of-type { font-size: 16px; line-height: 1.55; }

      /* Tesnejsi razmiki okoli cene, tablice velicin in odstevalnika. */
      .summary .price, .summary p.price { margin: 8px 0 8px !important; }
      .summary .price-badge { margin-left: 10px !important; }
      .summary .gck-size-link { margin-top: 0 !important; margin-bottom: 0 !important; }
      .summary .gck-size-link + * { margin-top: 8px !important; }
      .summary .gck-stock-pill, .summary .gck-countdown-box, .summary .gck-urgency { margin: 8px 0 !important; }
      #bundle-selector { margin-top: 8px !important; }

      /* Kartice ponud: tanki robovi (kot na NeckRelax). */
      #bundle-selector .bundle-option { border-width: 1px !important; }
      #bundle-selector .bundle-option.active { border-width: 2px !important; }
      /* Znacka popusta je zelena (kot na NeckRelax), cena na kos ostane v barvi izdelka. */
      #bundle-selector .gck-discount-badge { background: #2f7d4f !important; color: #fff !important; }

      .single_add_to_cart_button {
          font-family: 'Roboto', sans-serif;
          height: 60px;
          width: 100%;
          background: #c00 !important;
          letter-spacing: -0.5px !important;
          border-radius: 8px;
          font-size: 17px !important;
          letter-spacing: 0.2px !important;
          color: white;
          text-transform: uppercase  !important;
      }
      body.single-product .quantity { display: none; }

      .bundle-box { margin: 0 0 15px 0 }
      .bundle-option {
         display: block;
         border: 2px solid #939393;
         background: #f4f4f4b0;
         border-radius: 8px;
         padding: 10px 5px 10px 15px;
         margin-bottom: 12px;
         cursor: pointer;
         position: relative;
         box-shadow: rgba(60, 64, 67, 0.3) 0px 1px 2px 0px, rgba(60, 64, 67, 0.15) 0px 2px 6px 2px;
      }
      /* NORIKS FlexShirt: treci izbornik (Rukav) mora izgledati IDENTICNO kao gck-dd gumbi
         (visina 38, crni rub 1px, radijus 4, bijela pozadina, 18px/600). */
      #bundle-selector .bundle-pair .gck-extra-select {
          flex: 0 1 auto; width: auto !important; min-width: 132px;
          height: 38px !important; box-sizing: border-box !important;
          border: 1px solid #111 !important; border-radius: 4px !important;
          background-color: #fff !important; color: #333 !important;
          font-size: 18px !important; font-weight: 600 !important; line-height: 1.2 !important;
          padding: 4px 26px 4px 10px !important; margin: 0 !important;
          appearance: none; -webkit-appearance: none;
          background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' fill='none' stroke='%236d6d6d' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
          background-repeat: no-repeat; background-position: right 10px center;
      }
      .gck-offer-sub {
          display: block;
          font-size: 13.5px;
          font-weight: 500;
          color: #5a5a5a;
          line-height: 1.3;
          margin: 6px 0 0;
      }
      .bundle-option-title {
          font-weight: 600;
          color: black;
          letter-spacing: 0.3px;
      }
      .bundle-option.active { border-color: #f39c12; background: #f39c1217; }
      .bundle-pairs { margin-top: 10px; padding-top: 10px; border-top: 1px solid #969696; }

      .bundle-pair { display: flex; flex-direction: column; gap: 8px; margin-bottom: 12px; }
      .bundle-attr-row{ display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }

      .gck-group-title{
          width: 100%;
          font-weight: 800;
          font-size: 14px;
          color: #111;
          margin: 2px 0 0 0;
          letter-spacing: .2px;
      }

      .gck-pair-label{
          width: 100%;
          font-weight: 800;
          font-size: 15px;
          color: #111;
          margin: 2px 0 5px 0;
          letter-spacing: .2px;
          line-height: 1.2;
      }
      .gck-pair-label.is-gratis{ color: #c00; margin-top: 12px; }

      .gck-per-chip{
          display: inline-flex;
          align-items: center;
          gap: 6px;
          background: #c00;
          border-radius: 4px;
          padding: 6px 9px;
          margin-left: 4px;
          font-size: 14px;
          font-weight: 600;
          line-height: 1;
          vertical-align: middle;
      }
      .gck-per-old{ color: rgba(255,255,255,0.85); text-decoration: line-through; font-weight: 600; }
      .gck-per-new{ color: #fff; font-weight: 800; }
      .gck-discount-badge{
          display: inline-flex;
          align-items: center;
          margin-left: 6px;
          background: #2e7d32;
          color: #fff;
          font-size: 13px;
          font-weight: 800;
          padding: 6px 9px;
          border-radius: 4px;
          line-height: 1;
          vertical-align: middle;
      }
      .gck-hl-break{ display: none; }

      .bundle-total-line { margin-top: 0px; text-align: right; font-weight: 600; color: black; }
      small { color: black; }

      .hidden { visibility: hidden !important; height: 0 !important; overflow: hidden !important; opacity: 0 !important; pointer-events: none !important; display: none; }

      .color-swatches { display: flex; gap: 2px; align-items: center; }
      .color-swatches .swatch {
          width: 33px; height: 34px;
          border-radius: 4px;
          border: 2px solid #ddd;
          cursor: pointer;
          display: flex;
          justify-content: center;
          align-items: center;
          transition: all .15s;
      }
      .color-swatches .swatch.active { border-color: #ff6d2e; transform: scale(1.08); }
      .swatch-circle { width: 27px; height: 27px; border-radius: 50%; }

      .color-black { background: #000; } .color-crna { background: #000; }
      .color-ljubicasta { background: #8f6fb0; } .color-ljubicasto { background: #8f6fb0; }
      .color-tamnosiva { background: #4a4a4f; }
      .color-blue  { background: #203240; } .color-modra { background: #203240; } .color-plava { background: #203240; }
      .color-green  { background: #294d3b; } .color-zelena { background: #294d3b; }
      .color-gray { background: #706d78; } .color-siva { background: #706d78; }
      .color-crvena { background: #ba212f; }
      .color-white { background: #fff; border: 1px solid #ccc; }
      .color-bela  { background: #fff; border: 1px solid #ccc; }
      .color-bijela{ background: #fff; border: 1px solid #ccc; }
      .color-bez { background: #e4e0cf; }
      /* NORIKS Home — nijanse kuka */
      .color-krom          { background: linear-gradient(135deg,#e9ecef 0%,#b9c0c7 50%,#eef1f4 100%); }
      .color-zlatna        { background: linear-gradient(135deg,#e7c66a 0%,#c9a227 55%,#f0dc9a 100%); }
      /* NORIKS FlexShirt kosulja — nijanse ocitane s fotografija proizvoda. */
      .color-svijetloplava { background: #c5d2ec; }
      .color-grafitna      { background: #3d3a40; }
      .color-bordo         { background: #61282f; }
      .color-petrol        { background: #0a4467; }
      /* NORIKS BRA — leopard uzorak (CSS, bez slike). */
      .color-leopard {
        background-color: #a5573a;
        background-image:
          radial-gradient(circle at 22% 26%, #2b1a12 0 2.2px, transparent 2.6px),
          radial-gradient(circle at 68% 20%, #2b1a12 0 1.8px, transparent 2.2px),
          radial-gradient(circle at 40% 58%, #2b1a12 0 2.4px, transparent 2.8px),
          radial-gradient(circle at 78% 66%, #2b1a12 0 1.9px, transparent 2.3px),
          radial-gradient(circle at 18% 78%, #2b1a12 0 1.7px, transparent 2.1px);
      }
      .color-smeda { background: #9f6f4e; }
      .color-taupe { background: #a89684; }
      .color-kapucino { background: #a89684; }
      .color-tirkizna { background: #57bfb5; }
      .color-breskva { background: #f0bfa2; }
      .color-krem { background: #f0e7d6; }
      .color-roza { background: #f2b8c6; }
      .color-zelena { background: #65633c; }
      .color-tamnoplava { background: #2a3262; }

      .bundle-option input[type="radio"] {
          -webkit-appearance: none;
          appearance: none;
          margin: -2px 2px 0 2px;
          width: 16px; height: 16px;
          border-radius: 50%;
          border: 2px solid #ff6d2e;
          background: #fff;
          position: relative;
          cursor: pointer;
          vertical-align: middle;
          outline: none;
          box-shadow: none;
          accent-color: initial;
      }
      .bundle-option input[type="radio"]::before {
          content: '';
          position: absolute;
          inset: 3px;
          border-radius: 50%;
          background: #ff6d2e;
          transform: scale(0);
          transition: transform 0.15s ease;
      }
      .bundle-option input[type="radio"]:checked::before { transform: scale(1); }

      .bundle-box select {
          flex: 0 0 auto;
          max-width: 150px;
          min-width: 69px;
          padding: 1px 10px;
          border-radius: 4px;
          border: 2px solid #ff6d2e;
          background: #ffffff;
          font-size: 18px;
          font-weight: 600;
          color: #333;
          appearance: none;
          background-image: linear-gradient(45deg, transparent 50%, #444 50%),
                            linear-gradient(135deg, #444 50%, transparent 50%);
          background-position: calc(100% - 13px) 50%, calc(100% - 8px) 50%;
          background-size: 6px 6px, 6px 6px;
          background-repeat: no-repeat;
          margin-left: -2px;
      }

      .gck-popular-badge,
      .gck-popular-badge-2 {
          
          display: none !important;
          
          transform: rotate(3deg);
          position: absolute;
          top: -18px;
          right: -15px;
          background: #000;
          color: #fff;
          font-size: 13px;
          padding: 3px 17px;
          border-radius: 8px;
          font-weight: 600;
          z-index: 10;
          box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
          white-space: nowrap;
      }

      /* Znacka iz $gck_offer_badges je prije imala inline "display:inline-block !important".
         Sada je razred, pa mora nadjacati gornji display:none — zato ID u selektoru. */
      #bundle-selector .gck-popular-badge--offer { display: inline-block !important; }

      .gck-top-banner-wrap { margin-bottom: 0px; }
      .gck-divider { display:flex; align-items:center; justify-content:center; margin: 8px 0 4px; }
      .gck-divider span { font-size: 15px; font-weight: 600; color: black; padding: 0 12px; text-transform: uppercase; }
      .gck-divider:before, .gck-divider:after { content:""; flex:1; height:2px; background:#f39c12; max-width:400px; }

      .gck-timer-bar { background: #f39c12; color: #fff; padding: 4px 14px; border-radius: 4px; text-align: center; font-weight: 600; font-size: 15px; }
      .gck-benefits-box { margin-top:-15px; color: #000; }
      .gck-benefits-list { list-style:none; margin:0 0 8px; padding:0; margin-top:-25px !important; }
      .gck-benefits-list li { font-size:15px; line-height:1.6; margin:0 0 4px; display:flex; align-items:flex-start; }
      .gck-check { margin-right:6px; font-size:14px; }

      .gck-size-link {
          display: inline-flex;
          align-items: center;
          font-size: 14px;
          text-decoration: underline;
          color: #000;
          margin-left: -5px;
          font-weight: bold;
          text-transform: uppercase;
          margin-top: 10px;
      }
      .features { display: none !important; }
      
      
      
      @media (max-width: 490px) {
         .gck-divider span {
             }

      }

      @media (max-width: 767px) {
          .gck-pair-label { font-size: 14px; margin: 1px 0 4px 0; }
          .gck-pair-label.is-gratis { margin-top: 8px; }
          .gck-hl-break { display: block; }
          .gck-per-chip { margin-left: 0; margin-top: 4px; }
          .gck-discount-badge { margin-top: 4px; margin-left: 6px; }
      }


      .gck-regular-price{
  color:#c00;
  text-decoration: line-through;
  font-weight:700;
  margin-right:6px;
}
    </style>
    
    
    
    

    <?php
    // Your extra conditional style block (kept)
    if (  !has_term( array( 'orto-corrector', 'orto-travelvac', 'orto-corgifit', 'orto-sconces', 'orto-woodsalve', 'orto-cardwallet', 'orto-novaflow', 'orto-biochips', 'orto-bodysculpt', 'orto-sweeper', 'orto-leakbrief', 'orto-tusfilter', 'orto-mamabelt', 'orto-beltfit', 'orto-tactical', 'orto-shiftclog', 'orto-neckgrip', 'orto-steampro', 'orto-tradesman', 'orto-freshseal', 'orto-zipcomp', 'orto-webshot', 'orto-gelcushion', 'orto-noiron', 'orto-sunstep', 'orto-aircircle', 'orto-widebeam', 'orto-wakeband', 'orto-wakealarm', 'orto-earcalm', 'orto-seatsleep', 'orto-sculptleg', 'orto-vinocool', 'orto-odorpro', 'orto-mamafit', 'orto-shapeshorts', 'orto-diskret', 'orto-leash', 'orto-titancrep', 'orto-alpakacrew', 'orto-gelsit', 'orto-struja', 'orto-calm', 'orto-shapetank', 'orto-sunover', 'orto-silkcase', 'orto-muslin', 'orto-quiet', 'orto-daily', 'orto-travel', 'orto-flops', 'orto-classics', 'orto-acryliques', 'orto-midnight', 'orto-gordura', 'orto-womens', 'orto-draps', 'orto-ritual', 'orto-salon', 'orto-destapacan', 'orto-ondersteun', 'orto-snug', 'orto-kompwom', 'orto-pal', 'orto-slim', 'orto-bowl', 'orto-relief', 'orto-gelseat', 'orto-kneebrace', 'orto-kneetape', 'orto-celleg', 'orto-buildshirt', 'orto-hands', 'orto-stepcloud', 'orto-slabproof', 'orto-insoles', 'orto-brassiere', 'orto-blanket', 'orto-bratank', 'orto-floatsuit', 'orto-phonestrap', 'orto-supportsocks', 'orto-tuck', 'orto-winecooler', 'orto-bracelet', 'orto-doggo', 'orto-polo', 'orto-fleecetights', 'orto-sculptbrief', 'orto-smartjacket', 'orto-utilitypants', 'orto-hoodie', 'orto-catfountain', 'orto-dishsheets', 'orto-litterbox', 'orto-sleepearplugs', 'orto-travelpillow', 'orto-fleeceshawl', 'orto-bottlesling', 'orto-pillorganizer', 'orto-ultrasoniccleaner', 'orto-antitheftbag', 'orto-showertowel', 'orto-petdental', 'orto-calmingcollar', 'orto-therapillow', 'orto-grillbasket', 'orto-seatcushion', 'orto-groundingmat', 'orto-neckmassager', 'orto-upholsterycleaner', 'orto-kneelight', 'orto-travelkit', 'orto-breadbag', 'orto-pethairglove', 'orto-dualpillow', 'orto-vacuumsealer', 'orto-airtravel', 'orto-orthomules', 'orto-widetoeshoes', 'orto-thermoboots', 'orto-leatherboots', 'orto-snugboot', 'orto-cloudclogs', 'orto-compressionsocks', 'orto-wafflelongsleeve', 'orto-sleepset', 'orto-plushblanket', 'orto-hikingshoes', 'orto-hoodiedress', 'orto-comfortjeans', 'orto-trousers', 'orto-slingbag', 'orto-travelbag', 'orto-bathmat', 'orto-dogbed', 'orto-minimizerbra', 'orto-nursingbra', 'orto-cashmeresweater', 'orto-techtee', 'orto-modalsweatshirt', 'orto-silkboxers', 'orto-mattresstopper', 'orto-kidspillow', 'orto-maternityleggings', 'orto-dograincoat', 'orto-raincoat', 'orto-titaniumpan', 'orto-harness', 'orto-seatcover', 'orto-corksandals', 'orto-anklesleeve', 'orto-slippers', 'orto-red', 'orto-home', 'orto-seal', 'orto-sr', 'orto-starter', 'orto-majice', 'orto-snore', 'orto-cloud', 'orto-cloath', 'orto-bra', 'orto-ondersteun', 'orto-hyd', 'orto-bokserice', 'orto-kompresijske-carape', 'orto-ortopas', 'orto-kneefix', 'orto-tacpro', 'orto-controlpro', 'orto-kneeheat', 'orto-pre', 'orto-hug', 'orto-lift', 'orto-cards', 'noriks-cards', 'orto-noriks-cards', 'orto-norikshersbrush', 'orto-norikshershairmagic', 'noriks-dental', 'orto-bunion', 'orto-flomasteri', 'orto-puretitan', 'orto-popuptent', 'orto-ratchet', 'orto-twisthook', 'orto-kneesleeve', 'orto-seamthong', 'orto-slipshort', 'orto-dryseam', 'orto-lumiwand', 'orto-topper', 'orto-brewer', 'orto-elowen', 'orto-runshort', 'orto-comptank', 'orto-capri', 'orto-supreme', 'orto-skinlift', 'orto-gripsocks', 'orto-nyslipper', 'orto-boots', 'orto-tank', 'orto-boxbag', 'orto-pawfence', 'orto-pillow', 'orto-wallet', 'orto-defender', 'orto-lockd', 'orto-straw', 'orto-straw2', 'orto-adapter', 'orto-sheer', 'orto-kneewrap', 'orto-spotminder', 'orto-emsbunion', 'orto-spotpro', 'orto-busyboard', 'orto-leggings', 'orto-mshirt', 'orto-postpartum', 'orto-kleanpro', 'orto-backrelax', 'orto-sleekbrush', 'orto-chewtoy', 'orto-grandpa', 'orto-perfclogs', 'orto-clickwallet', 'orto-pawfile', 'orto-rollpro', 'orto-neurosoothe', 'orto-slouchsocks', 'orto-purifier', 'orto-uvlight', 'orto-periodbelt', 'orto-puncher', 'orto-trainer', 'orto-calmpulse', 'orto-metulje', 'orto-valuables', 'orto-universal', 'orto-nebulizer', 'orto-ioniser', 'orto-cushion', 'orto-warming', 'orto-cozymat', 'orto-bidet', 'orto-saunadecke', 'orto-tummyhush', 'orto-hothug', 'orto-roadpillow', 'orto-nvision', 'orto-survival', 'orto-aparat', 'orto-duoseat', 'orto-filterless', 'orto-vocalmist', 'orto-ginger', 'orto-cupper', 'orto-gripblock', 'orto-glezenj', 'orto-blato', 'orto-fisiorest', 'orto-glasspro', 'orto-norikshers', 'orto-noriks-hers', 'orto-majica-darila', 'orto-leak-boxers', 'orto-kompresijske-majice', 'orto-ortopedski-jastuk', 'orto-nosilka', 'orto-kidsnest', 'orto-calendar', 'orto-faith', 'orto-devotions', 'orto-retrobox', 'orto-viinia', 'orto-birdie', 'orto-birdie-3' ), 'product_cat', $product_id )  )   :
    ?>
        <style>
          .bundle-option { border: 2px solid #ededed; background: #f4f4f4b0  !important; border-radius: 4px; }
          .bundle-option.active { border-color: #969696 !important;  background: #62626217  !important; border: none !important; }
          .color-swatches .swatch.active { border-color: black  !important; }
          .bundle-box select { border: 2px solid black !important; }
        </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-home' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS HOME PowerHook — kartica ponude 1:1 kao original */
      #bundle-selector .bundle-option { position: relative; padding: 16px 150px 16px 16px !important; }
      #bundle-selector .bundle-option > br { display: none !important; }
      /* uz naslov: samo konacna cijena po komadu + zeleni postotak popusta */
      #bundle-selector .bundle-option .gck-per-chip .gck-per-old { display: none !important; }
      #bundle-selector .bundle-option .gck-discount-badge { display: inline-flex !important; margin: 0 !important; }
      /* desno: KONCNA cijena paketa; cijena po komadu i postotak u REDU ISPOD naslova */
      #bundle-selector .bundle-option .gck-hl-break { display: block !important; }
      #bundle-selector .bundle-option .gck-offer-prices {
          display: inline-flex !important; align-items: center; gap: 8px; white-space: nowrap;
          margin: 6px 0 0 0 !important; }
      #bundle-selector .bundle-option .bundle-total-line {
          position: absolute !important; top: 16px !important; right: 16px !important;
          margin: 0 !important; padding: 0 !important;
          display: inline-flex !important; align-items: baseline; gap: 9px; white-space: nowrap; }
      #bundle-selector .bundle-option .bundle-total-line > span:not(.line-total):not(.gck-regular-price) { display: none !important; }
      #bundle-selector .bundle-option .bundle-total-line .line-total {
          order: 1; color: #151515 !important; font-size: 22px !important; font-weight: 800 !important; }
      #bundle-selector .bundle-option .bundle-total-line .gck-regular-price {
          order: 2; color: #9aa3ad !important; font-size: 14.5px !important; font-weight: 500 !important; margin: 0 !important; }
      #bundle-selector .bundle-option small { display: none !important; }
      #bundle-selector .bundle-option .bundle-option-title { font-size: 15px !important; font-weight: 800; letter-spacing: -.01em; }
      #bundle-selector .bundle-option .gck-offer-sub { display: block; margin: 2px 0 0 !important; font-size: 14px; color: #6b6b6b; }
      /* cijena po pakiranju desno gore */
      /* krugovi boja u okviru, s oznakom #1 / #2 / #3 */
      #bundle-selector .bundle-option .bundle-pairs { counter-reset: nhmpair; border-top: 0 !important; padding-top: 14px !important; margin: 0 !important; }
      #bundle-selector .bundle-option .bundle-pair { counter-increment: nhmpair; margin-bottom: 8px !important; }
      #bundle-selector .bundle-option .bundle-pair:last-child { margin-bottom: 0 !important; }
      #bundle-selector .bundle-option .bundle-pairs .bundle-pair { display: flex !important; }
      #bundle-selector .bundle-option .bundle-attr-row {
          display: inline-flex !important; align-items: center; gap: 16px;
          width: fit-content !important; max-width: 100% !important; flex: 0 0 auto !important;
          border: 1px solid #e4e4e6; border-radius: 0; padding: 12px 16px; background: #fff; }
      #bundle-selector .bundle-option .color-swatches { flex: 0 0 auto !important; }
      #bundle-selector .bundle-option .bundle-attr-row:before {
          content: "#" counter(nhmpair); flex: 0 0 auto; font-size: 15px; font-weight: 800; color: #6b6b6b; }
      #bundle-selector .bundle-option .color-swatches { display: flex !important; gap: 12px; flex-wrap: wrap; }
      #bundle-selector .bundle-option .color-swatches .swatch {
          width: 52px !important; height: 52px !important; padding: 6px !important;
          border-radius: 8px !important; box-sizing: border-box; }
      #bundle-selector .bundle-option .color-swatches .swatch.active { transform: none !important; }
      #bundle-selector .bundle-option .color-swatches .swatch-circle { width: 38px !important; height: 38px !important; }
      @media (max-width: 560px) {
          #bundle-selector .bundle-option { padding: 14px 108px 14px 12px !important; }
          #bundle-selector .bundle-option .bundle-option-title { font-size: 13.5px !important; }
          #bundle-selector .bundle-option .bundle-total-line { top: 13px !important; right: 12px !important; gap: 6px; }
          #bundle-selector .bundle-option .bundle-total-line .line-total { font-size: 17px !important; }
          #bundle-selector .bundle-option .bundle-total-line .gck-regular-price { font-size: 12.5px !important; }
          /* naslov ostaje u istom redu s gumbom; oblacici samo manji */
          #bundle-selector .bundle-option .gck-offer-prices { margin: 5px 0 0 0 !important; gap: 6px; }
          #bundle-selector .bundle-option .gck-per-chip { padding: 3px 8px !important; }
          #bundle-selector .bundle-option .gck-per-chip .gck-per-new { font-size: 12px !important; }
          #bundle-selector .bundle-option .gck-discount-badge { font-size: 11.5px !important; padding: 3px 8px !important; }
          #bundle-selector .bundle-option .bundle-pairs { padding-top: 11px !important; }
          /* na mobilnom okvir ide preko cijele sirine kartice, sve boje u JEDNOM redu */
          #bundle-selector .bundle-option .bundle-pairs { margin-right: -96px !important; }
          #bundle-selector .bundle-option .bundle-attr-row {
              display: flex !important; width: 100% !important; gap: 8px; padding: 9px 10px; flex-wrap: nowrap !important; }
          #bundle-selector .bundle-option .bundle-attr-row { width: 100% !important; }
          #bundle-selector .bundle-option .color-swatches {
              display: flex !important; flex-wrap: nowrap !important; gap: 6px;
              flex: 1 1 auto !important; justify-content: space-between; min-width: 0; }
          #bundle-selector .bundle-option .color-swatches .swatch {
              width: 50px !important; height: 50px !important; flex: 0 0 auto !important;
              padding: 5px !important; display: flex !important; align-items: center; justify-content: center; }
          #bundle-selector .bundle-option .color-swatches .swatch-circle {
              width: 36px !important; height: 36px !important; }
      }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-sr' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS FlexShirt: bez crte iznad izbornika — kartica je ciscija. */
      #bundle-selector .bundle-option .bundle-pairs {
          border-top: 0 !important; padding-top: 13px !important; padding-bottom: 0 !important;
          margin-top: 0 !important; margin-bottom: 0 !important;
      }
      #bundle-selector .bundle-option .bundle-pairs { counter-reset: fsxpair; }
      #bundle-selector .bundle-option .bundle-pairs .bundle-pair {
          counter-increment: fsxpair; margin-bottom: 12px !important; padding-bottom: 0 !important;
      }
      #bundle-selector .bundle-option .bundle-pairs .bundle-pair:last-child { margin-bottom: 0 !important; }
      /* jasno je koji izbornici pripadaju kojoj kosulji */
      #bundle-selector .bundle-option .bundle-pairs:not([data-qty="1"]) .bundle-pair:before {
          content: counter(fsxpair) ". košulja";
          display: block; font-size: 12px; font-weight: 800; color: #7a7a7a;
          letter-spacing: .06em; text-transform: uppercase; margin: 0 0 7px;
      }
      #bundle-selector .bundle-option .bundle-pairs .bundle-pair + .bundle-pair {
          position: relative; padding-top: 14px !important; border-top: 0 !important;
      }
      #bundle-selector .bundle-option .bundle-pairs .bundle-pair + .bundle-pair:after {
          content: ""; position: absolute; top: 0; left: -16px; right: -175px;
          border-top: 1px solid #e6e2d8;
      }
      /* cijena po komadu i postotak u istom redu */
      #bundle-selector .bundle-option .gck-offer-prices {
          display: inline-flex !important; align-items: center; gap: 8px; flex-wrap: nowrap;
          white-space: nowrap; top: 0 !important;
      }
      #bundle-selector .bundle-option .gck-per-chip,
      #bundle-selector .bundle-option .gck-discount-badge { white-space: nowrap; }
      #bundle-selector .bundle-option .bundle-pairs .bundle-pair .bundle-attr-row { margin-bottom: 0 !important; }
      /* cijena u istom redu kao naslov, bez rijeci "Ukupno:" */
      #bundle-selector .bundle-option { position: relative; padding: 16px 175px 12px 16px !important; }
      #bundle-selector .bundle-option > br { display: none !important; }
      #bundle-selector .bundle-option .bundle-total-line {
          position: absolute !important; top: 13px !important; right: 16px !important;
          margin: 0 !important; padding: 0 !important;
          display: flex !important; align-items: baseline; gap: 8px;
      }
      #bundle-selector .bundle-option .bundle-total-line > span:not(.line-total):not(.gck-regular-price) {
          display: none !important;
      }
      #bundle-selector .bundle-option .bundle-total-line .gck-regular-price { order: 1; margin: 0 !important; }
      #bundle-selector .bundle-option .bundle-total-line .line-total { order: 2; font-weight: 800; }
      /* bez recenice o povratu unutar kartice */
      #bundle-selector .bundle-option small { display: none !important; }
      @media (max-width: 560px) {
          /* izbornici u urednoj mrezi: velicina + boja u redu, rukav preko cijele sirine */
          #bundle-selector .bundle-pair .bundle-attr-row {
              display: grid !important; grid-template-columns: 1fr; gap: 8px;
              align-items: center; width: 100%;
          }
          #bundle-selector .bundle-pair .gck-dd { width: 100% !important; max-width: none !important; }
          #bundle-selector .bundle-pair .gck-dd .gck-dd-btn { width: 100% !important; }
          #bundle-selector .bundle-pair .gck-dd-extra { grid-column: 1 / -1; }
          #bundle-selector .bundle-pair .gck-extra-select { grid-column: 1 / -1; width: 100% !important; min-width: 0 !important; }
          #bundle-selector .bundle-option { padding: 14px 130px 10px 12px !important; }
          #bundle-selector .bundle-option .bundle-pairs .bundle-pair + .bundle-pair:after { left: -12px; right: -130px; }
          #bundle-selector .bundle-option .bundle-pairs { padding-top: 11px !important; margin-top: 0 !important; }
          #bundle-selector .bundle-option .bundle-total-line { top: 11px !important; right: 12px !important; }
      }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-corrector', 'orto-filterless', 'orto-purifier', 'orto-uvlight', 'orto-periodbelt', 'orto-puncher', 'orto-trainer', 'orto-calmpulse', 'orto-metulje', 'orto-valuables', 'orto-universal', 'orto-nebulizer', 'orto-vocalmist', 'orto-ginger', 'orto-cupper', 'orto-gripblock', 'orto-glezenj', 'orto-blato', 'orto-ioniser', 'orto-cushion', 'orto-warming', 'orto-cozymat', 'orto-bidet', 'orto-saunadecke', 'orto-tummyhush', 'orto-hothug', 'orto-roadpillow', 'orto-nvision', 'orto-survival', 'orto-aparat', 'orto-duoseat', 'orto-neurosoothe', 'orto-slouchsocks', 'orto-travelvac', 'orto-kleanpro', 'orto-leggings', 'orto-mshirt', 'orto-postpartum', 'orto-corgifit', 'orto-sconces', 'orto-woodsalve', 'orto-cardwallet', 'orto-clickwallet', 'orto-novaflow', 'orto-biochips', 'orto-bodysculpt', 'orto-sweeper', 'orto-leakbrief', 'orto-tusfilter', 'orto-mamabelt', 'orto-beltfit', 'orto-tactical', 'orto-puretitan', 'orto-popuptent', 'orto-ratchet', 'orto-twisthook', 'orto-lumiwand', 'orto-topper', 'orto-brewer', 'orto-elowen', 'orto-runshort', 'orto-comptank', 'orto-capri', 'orto-supreme', 'orto-skinlift', 'orto-gripsocks', 'orto-nyslipper', 'orto-boots', 'orto-tank', 'orto-boxbag', 'orto-pawfence', 'orto-pillow', 'orto-wallet', 'orto-defender', 'orto-lockd', 'orto-straw', 'orto-backrelax', 'orto-pawfile', 'orto-rollpro', 'orto-sleekbrush', 'orto-chewtoy', 'orto-grandpa', 'orto-perfclogs', 'orto-straw2', 'orto-adapter', 'orto-sheer', 'orto-kneewrap', 'orto-spotminder', 'orto-spotpro', 'orto-busyboard', 'orto-emsbunion', 'orto-shiftclog', 'orto-neckgrip', 'orto-steampro', 'orto-tradesman', 'orto-freshseal', 'orto-zipcomp', 'orto-webshot', 'orto-gelcushion', 'orto-noiron', 'orto-sunstep', 'orto-aircircle', 'orto-widebeam', 'orto-wakeband', 'orto-wakealarm', 'orto-earcalm', 'orto-seatsleep', 'orto-sculptleg', 'orto-vinocool', 'orto-odorpro', 'orto-mamafit', 'orto-shapeshorts', 'orto-diskret', 'orto-leash', 'orto-titancrep', 'orto-alpakacrew', 'orto-kneesleeve', 'orto-seamthong', 'orto-slipshort', 'orto-dryseam', 'orto-gelsit', 'orto-struja', 'orto-calm', 'orto-shapetank', 'orto-sunover', 'orto-silkcase', 'orto-muslin', 'orto-quiet', 'orto-daily', 'orto-travel', 'orto-flops', 'orto-classics', 'orto-tacpro', 'orto-destapacan', 'orto-glasspro', 'orto-acryliques', 'orto-midnight', 'orto-gordura', 'orto-womens', 'orto-draps', 'orto-ritual', 'orto-salon', 'orto-ondersteun', 'orto-red', 'orto-gelseat', 'orto-kneebrace', 'orto-relief', 'orto-kneetape', 'orto-celleg', 'orto-buildshirt', 'orto-hands', 'orto-stepcloud', 'orto-slabproof', 'orto-insoles', 'orto-brassiere', 'orto-blanket', 'orto-bratank', 'orto-floatsuit', 'orto-phonestrap', 'orto-supportsocks', 'orto-tuck', 'orto-winecooler', 'orto-bracelet', 'orto-doggo', 'orto-polo', 'orto-fleecetights', 'orto-sculptbrief', 'orto-smartjacket', 'orto-utilitypants', 'orto-hoodie', 'orto-catfountain', 'orto-dishsheets', 'orto-litterbox', 'orto-sleepearplugs', 'orto-travelpillow', 'orto-fleeceshawl', 'orto-bottlesling', 'orto-pillorganizer', 'orto-ultrasoniccleaner', 'orto-antitheftbag', 'orto-showertowel', 'orto-petdental', 'orto-calmingcollar', 'orto-therapillow', 'orto-grillbasket', 'orto-seatcushion', 'orto-groundingmat', 'orto-neckmassager', 'orto-upholsterycleaner', 'orto-kneelight', 'orto-travelkit', 'orto-breadbag', 'orto-pethairglove', 'orto-dualpillow', 'orto-vacuumsealer', 'orto-airtravel', 'orto-orthomules', 'orto-widetoeshoes', 'orto-thermoboots', 'orto-leatherboots', 'orto-snugboot', 'orto-cloudclogs', 'orto-compressionsocks', 'orto-wafflelongsleeve', 'orto-sleepset', 'orto-plushblanket', 'orto-hikingshoes', 'orto-hoodiedress', 'orto-comfortjeans', 'orto-trousers', 'orto-slingbag', 'orto-travelbag', 'orto-bathmat', 'orto-dogbed', 'orto-minimizerbra', 'orto-nursingbra', 'orto-cashmeresweater', 'orto-techtee', 'orto-modalsweatshirt', 'orto-silkboxers', 'orto-mattresstopper', 'orto-kidspillow', 'orto-maternityleggings', 'orto-dograincoat', 'orto-raincoat', 'orto-titaniumpan', 'orto-harness', 'orto-seatcover', 'orto-corksandals', 'orto-anklesleeve', 'orto-slippers', 'orto-calendar', 'orto-faith', 'orto-devotions', 'orto-retrobox', 'orto-viinia', 'orto-birdie', 'orto-birdie-3' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* RedRelief + GelSeat + 4 nova proizvoda: razmak izmedu kartica mora biti jednak izmedu svih ponuda.
         Inline margin-top: 25px na drugoj kartici radio je veci razmak 1-2 nego 2-3. */
      #bundle-selector label.bundle-option { margin-top: 0 !important; margin-bottom: 14px !important; }
      #bundle-selector label.bundle-option:last-of-type { margin-bottom: 0 !important; }
    </style>
    <?php endif; ?>

    <?php
    // Snug / FIT Woman / Pal: cistija kartica ponude — bez "Ukupno:", bez cijene po
    // komadu kod jednog komada, i okrugli swatchevi u pravim nijansama.
    if ( has_term( array( 'orto-corrector', 'orto-filterless', 'orto-purifier', 'orto-uvlight', 'orto-periodbelt', 'orto-puncher', 'orto-trainer', 'orto-calmpulse', 'orto-metulje', 'orto-valuables', 'orto-universal', 'orto-nebulizer', 'orto-vocalmist', 'orto-ginger', 'orto-cupper', 'orto-gripblock', 'orto-glezenj', 'orto-blato', 'orto-ioniser', 'orto-cushion', 'orto-warming', 'orto-cozymat', 'orto-bidet', 'orto-saunadecke', 'orto-tummyhush', 'orto-hothug', 'orto-roadpillow', 'orto-nvision', 'orto-survival', 'orto-aparat', 'orto-duoseat', 'orto-neurosoothe', 'orto-slouchsocks', 'orto-travelvac', 'orto-kleanpro', 'orto-leggings', 'orto-mshirt', 'orto-postpartum', 'orto-corgifit', 'orto-sconces', 'orto-woodsalve', 'orto-cardwallet', 'orto-clickwallet', 'orto-novaflow', 'orto-biochips', 'orto-bodysculpt', 'orto-sweeper', 'orto-leakbrief', 'orto-tusfilter', 'orto-mamabelt', 'orto-beltfit', 'orto-tactical', 'orto-puretitan', 'orto-popuptent', 'orto-ratchet', 'orto-twisthook', 'orto-lumiwand', 'orto-topper', 'orto-brewer', 'orto-elowen', 'orto-runshort', 'orto-comptank', 'orto-capri', 'orto-supreme', 'orto-skinlift', 'orto-gripsocks', 'orto-nyslipper', 'orto-boots', 'orto-tank', 'orto-boxbag', 'orto-pawfence', 'orto-pillow', 'orto-wallet', 'orto-defender', 'orto-lockd', 'orto-straw', 'orto-backrelax', 'orto-pawfile', 'orto-rollpro', 'orto-sleekbrush', 'orto-chewtoy', 'orto-grandpa', 'orto-perfclogs', 'orto-straw2', 'orto-adapter', 'orto-sheer', 'orto-kneewrap', 'orto-spotminder', 'orto-spotpro', 'orto-busyboard', 'orto-emsbunion', 'orto-shiftclog', 'orto-neckgrip', 'orto-steampro', 'orto-tradesman', 'orto-freshseal', 'orto-zipcomp', 'orto-webshot', 'orto-gelcushion', 'orto-noiron', 'orto-sunstep', 'orto-aircircle', 'orto-widebeam', 'orto-wakeband', 'orto-wakealarm', 'orto-earcalm', 'orto-seatsleep', 'orto-sculptleg', 'orto-vinocool', 'orto-odorpro', 'orto-mamafit', 'orto-shapeshorts', 'orto-diskret', 'orto-leash', 'orto-titancrep', 'orto-alpakacrew', 'orto-kneesleeve', 'orto-seamthong', 'orto-slipshort', 'orto-dryseam', 'orto-gelsit', 'orto-struja', 'orto-calm', 'orto-shapetank', 'orto-sunover', 'orto-silkcase', 'orto-muslin', 'orto-quiet', 'orto-daily', 'orto-travel', 'orto-flops', 'orto-classics', 'orto-tacpro', 'orto-destapacan', 'orto-glasspro', 'orto-acryliques', 'orto-midnight', 'orto-gordura', 'orto-womens', 'orto-draps', 'orto-ritual', 'orto-salon', 'orto-ondersteun', 'orto-snug', 'orto-kompwom', 'orto-pal', 'orto-slim', 'orto-bowl', 'orto-relief', 'orto-gelseat', 'orto-kneebrace', 'orto-kneetape', 'orto-celleg', 'orto-buildshirt', 'orto-hands', 'orto-stepcloud', 'orto-slabproof', 'orto-insoles', 'orto-brassiere', 'orto-blanket', 'orto-bratank', 'orto-floatsuit', 'orto-phonestrap', 'orto-supportsocks', 'orto-tuck', 'orto-winecooler', 'orto-bracelet', 'orto-doggo', 'orto-polo', 'orto-fleecetights', 'orto-sculptbrief', 'orto-smartjacket', 'orto-utilitypants', 'orto-hoodie', 'orto-catfountain', 'orto-dishsheets', 'orto-litterbox', 'orto-sleepearplugs', 'orto-travelpillow', 'orto-fleeceshawl', 'orto-bottlesling', 'orto-pillorganizer', 'orto-ultrasoniccleaner', 'orto-antitheftbag', 'orto-showertowel', 'orto-petdental', 'orto-calmingcollar', 'orto-therapillow', 'orto-grillbasket', 'orto-seatcushion', 'orto-groundingmat', 'orto-neckmassager', 'orto-upholsterycleaner', 'orto-kneelight', 'orto-travelkit', 'orto-breadbag', 'orto-pethairglove', 'orto-dualpillow', 'orto-vacuumsealer', 'orto-airtravel', 'orto-orthomules', 'orto-widetoeshoes', 'orto-thermoboots', 'orto-leatherboots', 'orto-snugboot', 'orto-cloudclogs', 'orto-compressionsocks', 'orto-wafflelongsleeve', 'orto-sleepset', 'orto-plushblanket', 'orto-hikingshoes', 'orto-hoodiedress', 'orto-comfortjeans', 'orto-trousers', 'orto-slingbag', 'orto-travelbag', 'orto-bathmat', 'orto-dogbed', 'orto-minimizerbra', 'orto-nursingbra', 'orto-cashmeresweater', 'orto-techtee', 'orto-modalsweatshirt', 'orto-silkboxers', 'orto-mattresstopper', 'orto-kidspillow', 'orto-maternityleggings', 'orto-dograincoat', 'orto-raincoat', 'orto-titaniumpan', 'orto-harness', 'orto-seatcover', 'orto-corksandals', 'orto-anklesleeve', 'orto-slippers', 'orto-calendar', 'orto-faith', 'orto-devotions', 'orto-retrobox', 'orto-viinia', 'orto-birdie', 'orto-birdie-3' ), 'product_cat', $product_id ) ) :
    ?>
    <style>
      /* rijec "Ukupno:" ne treba — cijena govori sama za sebe */
      #bundle-selector .bundle-option .bundle-total-line > span:not(.line-total):not(.gck-regular-price) { display: none !important; }
      #bundle-selector .bundle-option .bundle-total-line { display: flex !important; align-items: baseline; justify-content: flex-end; gap: 8px; }
      #bundle-selector .bundle-option .bundle-total-line .gck-regular-price { order: 1; font-size: 14px; color: #9aa3ad; margin: 0 !important; }
      #bundle-selector .bundle-option .bundle-total-line .line-total { order: 2; font-size: 19px; font-weight: 800; color: #141414; }
      /* kod jednog komada je cijena po komadu ista kao ukupna — suvisna je */
      #bundle-selector label.bundle-option:first-of-type .gck-per-chip { display: none !important; }
      /* u cipu ide samo konacna cijena po komadu, bez precrtane */
      #bundle-selector .bundle-option .gck-per-chip .gck-per-old { display: none !important; }
      #bundle-selector .bundle-option br { display: none !important; }
    </style>
    <?php endif; ?>

    <?php
    // NORIKS Classics: Nijansa kao krugovi u tonovima koze (Vanilija ... Moka), uz Velicinu i Prste.
    if ( has_term( array( 'orto-classics' ), 'product_cat', $product_id ) ) :
    ?>
    <style>
      #bundle-selector .color-swatches { display: flex !important; gap: 8px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #e3ddd6 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #1b1b1b !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      #bundle-selector .swatch-circle.color-vanilija { background: #ecd0b2 !important; }
      #bundle-selector .swatch-circle.color-med      { background: #d6a679 !important; }
      #bundle-selector .swatch-circle.color-karamela { background: #b9845a !important; }
      #bundle-selector .swatch-circle.color-kakao    { background: #8b5c3e !important; }
      #bundle-selector .swatch-circle.color-moka     { background: #5c3c2a !important; }
      #bundle-selector .bundle-attr-row { flex-wrap: wrap; gap: 8px; }
    </style>
    <?php endif; ?>

    <?php
    // NORIKS Snug: jedini izbor je BOJA, prikazana kao krugovi u stvarnim nijansama jastuka.
    if ( has_term( array( 'orto-snug' ), 'product_cat', $product_id ) ) :
    ?>
    <style>
      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; width: fit-content !important; }
      #bundle-selector .color-swatches .swatch { width: 46px !important; height: 46px !important; border-radius: 50% !important;
          border: 2px solid #dfe3e8 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #ff6d2e !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 34px !important; height: 34px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.08); }
      /* stvarne nijanse jastuka — globalne boje su za bokserice, ovdje su drukcije */
      #bundle-selector .swatch-circle.color-plava      { background: #b7c4e6 !important; }
      #bundle-selector .swatch-circle.color-roza       { background: #e6a8b8 !important; }
      #bundle-selector .swatch-circle.color-siva       { background: #c9c2ba !important; }
      #bundle-selector .swatch-circle.color-zelena     { background: #b3bf9a !important; }
      #bundle-selector .swatch-circle.color-ljubicasta { background: #b48fc4 !important; }
      #bundle-selector .swatch-circle.color-tamnoplava { background: #2b3a63 !important; }
      @media (max-width: 560px) {
        #bundle-selector .color-swatches { gap: 8px; width: 100% !important; }
        #bundle-selector .color-swatches .swatch { width: 42px !important; height: 42px !important; }
        #bundle-selector .color-swatches .swatch-circle { width: 30px !important; height: 30px !important; }
      }
    </style>
    <?php endif; ?>

    <?php
    // NORIKS FIT Woman: boja + velicina, swatchevi u nijansama majice.
    if ( has_term( array( 'orto-kompwom' ), 'product_cat', $product_id ) ) :
    ?>
    <style>
      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #e7dde1 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a8536b !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      #bundle-selector .swatch-circle.color-crna      { background: #17161a !important; }
      #bundle-selector .swatch-circle.color-tamnosiva { background: #4a4a4f !important; }
      #bundle-selector .swatch-circle.color-roza      { background: #e28ba4 !important; }

      /* Cijeli izbornik ponuda u roza/bordo paleti stranice (#a8536b / #5c2331 / #fbf3f4).
         Gumb "Dodaj u kosaricu" ostaje nepromijenjen. */
      #bundle-selector .bundle-option {
          border: 2px solid #e7dde1 !important; background: #fdfafb !important;
          box-shadow: 0 1px 2px rgba(36,28,34,.10), 0 2px 6px 2px rgba(36,28,34,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #a8536b !important; background: #fbf3f4 !important; }
      #bundle-selector .bundle-option-title { color: #241c22 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a8536b !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a8536b !important; }
      /* Cijena po komadu i znacka popusta ostaju u izvornim bojama. */
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #efe2e6 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a8536b !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #a08d95 !important; }
      #bundle-selector .gck-offer-sub { color: #7b6d73 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a8536b !important; color: #241c22 !important; }
      .gck-size-link { color: #a8536b !important; }
    </style>
    <?php endif; ?>

    <?php
    // NORIKS Slim: boja + velicina, krugovi u stvarnim nijansama gacica, magenta paleta stranice.
    if ( has_term( array( 'orto-slim' ), 'product_cat', $product_id ) ) :
    ?>
    <style>
      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #efdfe7 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a3336b !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      /* nijanse sa slika gacica (sanitize_title: "Boja kože" -> boja-koze, "Šljiva" -> sljiva) */
      #bundle-selector .swatch-circle.color-crna       { background: #17161a !important; }
      #bundle-selector .swatch-circle.color-boja-koze  { background: #ecd9bd !important; }
      #bundle-selector .swatch-circle.color-tamnoplava { background: #232b52 !important; }
      #bundle-selector .swatch-circle.color-lila       { background: #d8c1ee !important; }
      #bundle-selector .swatch-circle.color-fuksija    { background: #d81b72 !important; }
      #bundle-selector .swatch-circle.color-sljiva     { background: #5b2147 !important; }

      #bundle-selector .bundle-option {
          border: 2px solid #efdfe7 !important; background: #fdf9fb !important;
          box-shadow: 0 1px 2px rgba(58,20,40,.10), 0 2px 6px 2px rgba(58,20,40,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #a3336b !important; background: #fbf1f6 !important; }
      #bundle-selector .bundle-option-title { color: #2b1622 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a3336b !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a3336b !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #f1e3ea !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a3336b !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #a38b97 !important; }
      #bundle-selector .gck-offer-sub { color: #7d6572 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a3336b !important; color: #2b1622 !important; }
      .gck-size-link { color: #a3336b !important; }
    </style>
    <?php endif; ?>

    <?php
    // Novi izdelki (Relief, GelSeat, KneeTape, CelLeg, StepCloud): paleta izbirnika po izdelku
    // + barvni krogci v pravih odtenkih (sanitize_title: "Boja kože" -> boja-koze, "Žuta" -> zuta).
    ?>
    <?php if ( has_term( array( 'orto-relief' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* en sam izbornik: kratak i u stilu alternativnih izbornika */
      #bundle-selector.is-single-size .gck-size-select,
      #bundle-selector .bundle-pair .gck-dd {
          width: 190px !important; max-width: 190px !important; min-width: 0 !important;
          font-size: 15px !important; }
      #bundle-selector.is-single-size .gck-size-select {
          border: 2px solid #2f8f7d !important; border-radius: 8px !important;
          padding: 12px 34px 12px 14px !important; font-weight: 600; color: #111 !important; }
      @media (max-width: 560px) {
        #bundle-selector.is-single-size .gck-size-select,
        #bundle-selector .bundle-pair .gck-dd { width: 100% !important; max-width: 100% !important; }
      }
      #bundle-selector .bundle-option {
          border: 2px solid #dcebe7 !important; background: #f4faf8 !important;
          box-shadow: 0 1px 2px rgba(20,25,40,.10), 0 2px 6px 2px rgba(20,25,40,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #2f8f7d !important; background: #eaf5f2 !important; }
      #bundle-selector .bundle-option-title { color: #17302c !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #2f8f7d !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #2f8f7d !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcebe7 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #2f8f7d !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #6a7d78 !important; }
      #bundle-selector .gck-offer-sub { color: #6a7d78 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #2f8f7d !important; color: #17302c !important; }
      .gck-size-link { color: #2f8f7d !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-gelseat', 'orto-kneebrace' ), 'product_cat', $product_id ) ) : ?>
    <style>
      #bundle-selector .bundle-option {
          border: 2px solid #d9e5f8 !important; background: #f6f9fe !important;
          box-shadow: 0 1px 2px rgba(20,25,40,.10), 0 2px 6px 2px rgba(20,25,40,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #1f63c8 !important; background: #eef4fd !important; }
      #bundle-selector .bundle-option-title { color: #16233b !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #1f63c8 !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #1f63c8 !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #d9e5f8 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #1f63c8 !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #6a7689 !important; }
      #bundle-selector .gck-offer-sub { color: #6a7689 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #1f63c8 !important; color: #16233b !important; }
      .gck-size-link { color: #1f63c8 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-kneetape' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila moraju postojati i bez prefiksa (inace ostane osnovna tamna boja). */
      .swatch-circle.color-plava                { background: #3680c6 !important; }
      .swatch-circle.color-crna                 { background: #1c1c1c !important; }
      .swatch-circle.color-boja-koze            { background: #e5b79c !important; }
      .swatch-circle.color-roza                 { background: #ee51b6 !important; }
      /* en sam izbornik: kratak i u stilu alternativnih izbornika */
      #bundle-selector.is-single-size .gck-size-select,
      #bundle-selector .bundle-pair .gck-dd {
          width: 190px !important; max-width: 190px !important; min-width: 0 !important;
          font-size: 15px !important; }
      #bundle-selector.is-single-size .gck-size-select {
          border: 2px solid #1f6fd0 !important; border-radius: 8px !important;
          padding: 12px 34px 12px 14px !important; font-weight: 600; color: #111 !important; }
      @media (max-width: 560px) {
        #bundle-selector.is-single-size .gck-size-select,
        #bundle-selector .bundle-pair .gck-dd { width: 100% !important; max-width: 100% !important; }
      }
      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #d9e6f8 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #1f6fd0 !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      #bundle-selector .swatch-circle.color-plava                { background: #3680c6 !important; }
      #bundle-selector .swatch-circle.color-crna                 { background: #1c1c1c !important; }
      #bundle-selector .swatch-circle.color-boja-koze            { background: #e5b79c !important; }
      #bundle-selector .swatch-circle.color-roza                 { background: #ee51b6 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #d9e6f8 !important; background: #f6f9fe !important;
          box-shadow: 0 1px 2px rgba(20,25,40,.10), 0 2px 6px 2px rgba(20,25,40,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #1f6fd0 !important; background: #eef4fd !important; }
      #bundle-selector .bundle-option-title { color: #15243d !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #1f6fd0 !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #1f6fd0 !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #d9e6f8 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #1f6fd0 !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #6a7689 !important; }
      #bundle-selector .gck-offer-sub { color: #6a7689 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #1f6fd0 !important; color: #15243d !important; }
      .gck-size-link { color: #1f6fd0 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-hands' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Hands: izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila moraju postojati i bez prefiksa. */
      .swatch-circle.color-bez             { background: #e3cdb4 !important; }
      .swatch-circle.color-ljubicasta      { background: #7b2fa3 !important; }
      .swatch-circle.color-crna            { background: #1b1b1b !important; }
      .swatch-circle.color-siva            { background: #b9b4ae !important; }

      #bundle-selector .bundle-pair .gck-dd { min-width: 132px !important; }
      #bundle-selector .bundle-pair .gck-dd-extra { min-width: 180px !important; }
      #bundle-selector .bundle-pair .gck-dd .gck-dd-btn { width: 100% !important; }
      @media (max-width: 560px) {
        #bundle-selector .bundle-pair .gck-dd,
        #bundle-selector .bundle-pair .gck-dd-extra { min-width: 0 !important; }
      }
      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #ecdfd3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      #bundle-selector .swatch-circle.color-bez             { background: #e3cdb4 !important; }
      #bundle-selector .swatch-circle.color-ljubicasta      { background: #7b2fa3 !important; }
      #bundle-selector .swatch-circle.color-crna            { background: #1b1b1b !important; }
      #bundle-selector .swatch-circle.color-siva            { background: #b9b4ae !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #ecdfd3 !important; background: #fdfaf7 !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #a9683f !important; background: #f7f2ec !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #ecdfd3 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-buildshirt' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS BuildShirt: izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila moraju postojati i bez prefiksa. */
      .swatch-circle.color-crna             { background: #17161a !important; }
      .swatch-circle.color-bijela           { background: #f3f1ec !important; }
      .swatch-circle.color-siva             { background: #8b9099 !important; }
      .swatch-circle.color-boja-koze        { background: #e0b48f !important; }
      .swatch-circle.color-kava             { background: #6b4a3a !important; }
      .swatch-circle.color-maslinasta       { background: #6d6b33 !important; }
      .swatch-circle.color-tirkizna         { background: #4f8e8c !important; }
      .swatch-circle.color-stara-roza       { background: #c08a7d !important; }
      .swatch-circle.color-vinsko-crvena    { background: #6e1f2e !important; }
      .swatch-circle.color-svijetloplava    { background: #c9dbe8 !important; }

      /* dva izbornika u redu: velicina uze, boja sira (ime boje mora stati) */
      #bundle-selector .bundle-pair .gck-dd { min-width: 132px !important; }
      #bundle-selector .bundle-pair .gck-dd-extra { min-width: 196px !important; }
      #bundle-selector .bundle-pair .gck-dd .gck-dd-btn { width: 100% !important; }
      @media (max-width: 560px) {
        #bundle-selector .bundle-pair .gck-dd,
        #bundle-selector .bundle-pair .gck-dd-extra { min-width: 0 !important; }
      }
      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #ecdfd7 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a8705a !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      #bundle-selector .swatch-circle.color-crna             { background: #17161a !important; }
      #bundle-selector .swatch-circle.color-bijela           { background: #f3f1ec !important; }
      #bundle-selector .swatch-circle.color-siva             { background: #8b9099 !important; }
      #bundle-selector .swatch-circle.color-boja-koze        { background: #e0b48f !important; }
      #bundle-selector .swatch-circle.color-kava             { background: #6b4a3a !important; }
      #bundle-selector .swatch-circle.color-maslinasta       { background: #6d6b33 !important; }
      #bundle-selector .swatch-circle.color-tirkizna         { background: #4f8e8c !important; }
      #bundle-selector .swatch-circle.color-stara-roza       { background: #c08a7d !important; }
      #bundle-selector .swatch-circle.color-vinsko-crvena    { background: #6e1f2e !important; }
      #bundle-selector .swatch-circle.color-svijetloplava    { background: #c9dbe8 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #ecdfd7 !important; background: #fdfaf8 !important;
          box-shadow: 0 1px 2px rgba(40,25,20,.10), 0 2px 6px 2px rgba(40,25,20,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #a8705a !important; background: #f7f1ec !important; }
      #bundle-selector .bundle-option-title { color: #2a2320 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a8705a !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a8705a !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #ecdfd7 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a8705a !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a72 !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a72 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a8705a !important; color: #2a2320 !important; }
      .gck-size-link { color: #a8705a !important; }
    </style>
    <?php endif; ?>
    <?php if ( has_term( array( 'orto-postpartum' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* BirthWrap (Mitja 19.11.): barve krogcev po haljinah z galerije originala (roza, tamno roza, svijetloplava). */
      .swatch-circle.color-ruzicasta                    { background: #d9a7b4 !important; }
      .swatch-circle.color-tamnoruzicasta               { background: #b8566f !important; }
      .swatch-circle.color-plava                        { background: #9db8de !important; }
      #bundle-selector .swatch-circle.color-ruzicasta      { background: #d9a7b4 !important; }
      #bundle-selector .swatch-circle.color-tamnoruzicasta { background: #b8566f !important; }
      #bundle-selector .swatch-circle.color-plava          { background: #9db8de !important; }
      /* BirthWrap (David 20.11.): jasna oznaka velikosti v karticah ponud */
      #bundle-selector .gck-vel-info { font-size: 13px; line-height: 1.45; color: #4a3f42; background: #f7eef0; border-radius: 8px; padding: 8px 10px; margin: 2px 0 10px; }
      #bundle-selector .gck-vel-info strong { color: #1c1c1c; }
      #bundle-selector .gck-vel-info-link { color: #a8536b; font-weight: 700; text-decoration: underline; white-space: nowrap; }
      #bundle-selector .gck-vel-label { font-size: 14px; margin: 4px 0 4px; }
    </style>
    <?php endif; ?>
    <?php if ( has_term( array( 'orto-celleg' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila moraju postojati i bez prefiksa (inace ostane osnovna tamna boja). */
      .swatch-circle.color-crna                 { background: #17161a !important; }
      .swatch-circle.color-siva                 { background: #6f7377 !important; }
      .swatch-circle.color-paunovo-zelena       { background: #1f8a8f !important; }
      .swatch-circle.color-bez                  { background: #d8c3a5 !important; }
      .swatch-circle.color-tamnoplava           { background: #23314f !important; }
      .swatch-circle.color-roza                 { background: #e35bb6 !important; }
      .swatch-circle.color-plava                { background: #23a3dd !important; }
      .swatch-circle.color-zuta                 { background: #f2d43c !important; }
      .swatch-circle.color-svijetloljubicasta   { background: #cfd3ec !important; }

      /* dva izbornika u redu: velicina uze, boja sira (ime boje mora stati) */
      #bundle-selector .bundle-pair .gck-dd { min-width: 132px !important; }
      #bundle-selector .bundle-pair .gck-dd-extra { min-width: 188px !important; }
      #bundle-selector .bundle-pair .gck-dd .gck-dd-btn { width: 100% !important; }
      @media (max-width: 560px) {
        #bundle-selector .bundle-pair .gck-dd,
        #bundle-selector .bundle-pair .gck-dd-extra { min-width: 0 !important; }
      }
      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #efdfe7 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a4557f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      #bundle-selector .swatch-circle.color-crna                 { background: #17161a !important; }
      #bundle-selector .swatch-circle.color-siva                 { background: #6f7377 !important; }
      #bundle-selector .swatch-circle.color-paunovo-zelena       { background: #1f8a8f !important; }
      #bundle-selector .swatch-circle.color-bez                  { background: #d8c3a5 !important; }
      #bundle-selector .swatch-circle.color-tamnoplava           { background: #23314f !important; }
      #bundle-selector .swatch-circle.color-roza                 { background: #e35bb6 !important; }
      #bundle-selector .swatch-circle.color-plava                { background: #23a3dd !important; }
      #bundle-selector .swatch-circle.color-zuta                 { background: #f2d43c !important; }
      #bundle-selector .swatch-circle.color-svijetloljubicasta   { background: #cfd3ec !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #efdfe7 !important; background: #fdf9fb !important;
          box-shadow: 0 1px 2px rgba(20,25,40,.10), 0 2px 6px 2px rgba(20,25,40,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #a4557f !important; background: #fbf1f6 !important; }
      #bundle-selector .bundle-option-title { color: #2a1c26 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a4557f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a4557f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #efdfe7 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a4557f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #7d6572 !important; }
      #bundle-selector .gck-offer-sub { color: #7d6572 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a4557f !important; color: #2a1c26 !important; }
      .gck-size-link { color: #a4557f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-stepcloud' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila moraju postojati i bez prefiksa (inace ostane osnovna tamna boja). */
      .swatch-circle.color-narancasta           { background: #f0581a !important; }
      .swatch-circle.color-crna                 { background: #2b2b2d !important; }
      .swatch-circle.color-siva                 { background: #9aa0a6 !important; }

      /* dva izbornika u redu: velicina uze, boja sira (ime boje mora stati) */
      #bundle-selector .bundle-pair .gck-dd { min-width: 132px !important; }
      #bundle-selector .bundle-pair .gck-dd-extra { min-width: 188px !important; }
      #bundle-selector .bundle-pair .gck-dd .gck-dd-btn { width: 100% !important; }
      @media (max-width: 560px) {
        #bundle-selector .bundle-pair .gck-dd,
        #bundle-selector .bundle-pair .gck-dd-extra { min-width: 0 !important; }
      }
      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #f7ded1 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #f0581a !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      #bundle-selector .swatch-circle.color-narancasta           { background: #f0581a !important; }
      #bundle-selector .swatch-circle.color-crna                 { background: #2b2b2d !important; }
      #bundle-selector .swatch-circle.color-siva                 { background: #9aa0a6 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #f7ded1 !important; background: #fffaf7 !important;
          box-shadow: 0 1px 2px rgba(20,25,40,.10), 0 2px 6px 2px rgba(20,25,40,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #f0581a !important; background: #fff2ea !important; }
      #bundle-selector .bundle-option-title { color: #2b1a10 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #f0581a !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #f0581a !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #f7ded1 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #f0581a !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7466 !important; }
      #bundle-selector .gck-offer-sub { color: #8a7466 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #f0581a !important; color: #2b1a10 !important; }
      .gck-size-link { color: #f0581a !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-slabproof', 'orto-insoles' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila moraju postojati i bez prefiksa (inace ostane osnovna tamna boja). */
      .swatch-circle.color-crna                 { background: #1b1916 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #e4decf !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #d2632e !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      #bundle-selector .swatch-circle.color-crna                 { background: #1b1916 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #e4decf !important; background: #faf7f0 !important;
          box-shadow: 0 1px 2px rgba(20,25,40,.10), 0 2px 6px 2px rgba(20,25,40,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #d2632e !important; background: #fbf1ea !important; }
      #bundle-selector .bundle-option-title { color: #15140f !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #d2632e !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #d2632e !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #e4decf !important; }
      #bundle-selector .bundle-total-line .line-total { color: #d2632e !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a877f !important; }
      #bundle-selector .gck-offer-sub { color: #8a877f !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #d2632e !important; color: #15140f !important; }
      .gck-size-link { color: #d2632e !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-floatsuit' ), 'product_cat', $product_id ) ) : $gck_fs_img = get_template_directory_uri() . '/img/floatsuit/'; ?>
    <style>
      /* NORIKS FloatSuit: modri akcent originala (#002a71 / #0a97d5). Stil = boja + rukavi, zato je v krogcu
         slicica kostima. Izbornik boje cita nijanso s probnega elementa IZVAN #bundle-selector,
         zato ista pravila moraju postojati i bez prefiksa. */
      .swatch-circle.color-zuta-kratki-rukavi         { background: #f5d22a url('<?php echo esc_url( $gck_fs_img . 'fs-sw-zuta-kratki-rukavi.webp' ); ?>') center / cover no-repeat !important; }
      .swatch-circle.color-plava-kratki-rukavi        { background: #2a5a9c url('<?php echo esc_url( $gck_fs_img . 'fs-sw-plava-kratki-rukavi.webp' ); ?>') center / cover no-repeat !important; }
      .swatch-circle.color-plava-dugi-rukavi          { background: #7cc4e4 url('<?php echo esc_url( $gck_fs_img . 'fs-sw-plava-dugi-rukavi.webp' ); ?>') center / cover no-repeat !important; }
      .swatch-circle.color-ruzicasta-dugi-rukavi      { background: #f4b6c8 url('<?php echo esc_url( $gck_fs_img . 'fs-sw-ruzicasta-dugi-rukavi.webp' ); ?>') center / cover no-repeat !important; }
      .swatch-circle.color-ruzicasta-kratki-rukavi    { background: #ee5f8f url('<?php echo esc_url( $gck_fs_img . 'fs-sw-ruzicasta-kratki-rukavi.webp' ); ?>') center / cover no-repeat !important; }
      .swatch-circle.color-narancasta-dugi-rukavi     { background: #f08a2c url('<?php echo esc_url( $gck_fs_img . 'fs-sw-narancasta-dugi-rukavi.webp' ); ?>') center / cover no-repeat !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #d6e6f2 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #0a97d5 !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      #bundle-selector .swatch-circle.color-zuta-kratki-rukavi         { background: #f5d22a url('<?php echo esc_url( $gck_fs_img . 'fs-sw-zuta-kratki-rukavi.webp' ); ?>') center / cover no-repeat !important; }
      #bundle-selector .swatch-circle.color-plava-kratki-rukavi        { background: #2a5a9c url('<?php echo esc_url( $gck_fs_img . 'fs-sw-plava-kratki-rukavi.webp' ); ?>') center / cover no-repeat !important; }
      #bundle-selector .swatch-circle.color-plava-dugi-rukavi          { background: #7cc4e4 url('<?php echo esc_url( $gck_fs_img . 'fs-sw-plava-dugi-rukavi.webp' ); ?>') center / cover no-repeat !important; }
      #bundle-selector .swatch-circle.color-ruzicasta-dugi-rukavi      { background: #f4b6c8 url('<?php echo esc_url( $gck_fs_img . 'fs-sw-ruzicasta-dugi-rukavi.webp' ); ?>') center / cover no-repeat !important; }
      #bundle-selector .swatch-circle.color-ruzicasta-kratki-rukavi    { background: #ee5f8f url('<?php echo esc_url( $gck_fs_img . 'fs-sw-ruzicasta-kratki-rukavi.webp' ); ?>') center / cover no-repeat !important; }
      #bundle-selector .swatch-circle.color-narancasta-dugi-rukavi     { background: #f08a2c url('<?php echo esc_url( $gck_fs_img . 'fs-sw-narancasta-dugi-rukavi.webp' ); ?>') center / cover no-repeat !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #d6e6f2 !important; background: #f4f9fd !important; border-radius: 8px !important;
          box-shadow: none !important; }
      #bundle-selector .bundle-option.active { border-color: #0a97d5 !important; background: #fff !important; }
      #bundle-selector .bundle-option-title { color: #002a71 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #0a97d5 !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #0a97d5 !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #002a71 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #0a97d5 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #d6e6f2 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #002a71 !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #6b7a90 !important; }
      #bundle-selector .gck-offer-sub { color: #4a5a72 !important; font-weight: 500; }
      #bundle-selector .gck-popular-badge--offer { background: #0a97d5 !important; color: #fff !important; transform: none !important; right: 12px !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #0a97d5 !important; color: #121212 !important; }
      .gck-size-link { color: #0a97d5 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-tuck' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Tuck: kartice ponud v privzeti topli rjavi paleti (kot Hands, #a9683f), zaobljene. Izbornik boje cita nijanso
         s probnega elementa IZVAN #bundle-selector, zato ista pravila moraju postojati i bez prefiksa. */
      .swatch-circle.color-smeda { background: #c59a87 !important; }
      .swatch-circle.color-crna { background: #161616 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #e4ddd3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.14); }
      #bundle-selector .swatch-circle.color-smeda { background: #c59a87 !important; }
      #bundle-selector .swatch-circle.color-crna { background: #161616 !important; }
      /* kartice ponud: privzeta topla rjava paleta NORIKS (kot orto-hands) - barvne in zaobljene */
      #bundle-selector .bundle-option {
          border: 2px solid #ecdfd3 !important; background: #fdfaf7 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #a9683f !important; background: #f7f2ec !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #ecdfd3 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; font-weight: 400; }
      #bundle-selector .gck-popular-badge--offer { background: #a9683f !important; color: #fff !important; transform: none !important; right: 12px !important; letter-spacing: .06em; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
      /* "Između dvije veličine?" in naslov bloka ponud (kot na originalu) */
      .gck-tk-size { display: grid; grid-template-columns: 22px 1fr auto; gap: 12px; align-items: center; border: 1.5px solid #e4ddd3; padding: 12px 14px; margin: 12px 0; color: #222; }
      .gck-tk-size svg { width: 22px; height: 22px; }
      .gck-tk-size strong { display: block; font-size: 13.5px; font-weight: 700; line-height: 1.3; }
      .gck-tk-size span { display: block; font-size: 12.5px; color: #7a6e64; line-height: 1.3; }
      .gck-tk-size__link { font-size: 12.5px; font-weight: 700; text-decoration: underline; white-space: nowrap; }
      .gck-tk-title { display: flex; justify-content: space-between; align-items: baseline; margin: 14px 0 6px; color: #222; }
      .gck-tk-title strong { font-size: 15px; font-weight: 700; }
      .gck-tk-title span { font-size: 13px; color: #7a6e64; }
    </style>
    <?php endif; ?>


    <?php if ( has_term( array( 'orto-doggo' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Doggo: temno modri akcent originala (#1c3b4b, waggingrights). Original nima paketov — ena kartica (1x kom),
         izbira barve (krogci Navy / Black / Green / Grey) in velikosti (M / XL). Izbornik boje cita nijanso s probnega
         elementa IZVAN #bundle-selector, zato ista pravila moraju postojati i bez prefiksa. */
      .swatch-circle.color-tamnoplava { background: #2c4a74 !important; }
      .swatch-circle.color-crna { background: #1d1f22 !important; }
      .swatch-circle.color-zelena { background: #8b9a87 !important; }
      .swatch-circle.color-siva { background: #b7babd !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 42px !important; height: 42px !important; border-radius: 50% !important;
          border: 2px solid #d5dfe5 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #1c3b4b !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.14); }
      #bundle-selector .swatch-circle.color-tamnoplava { background: #2c4a74 !important; }
      #bundle-selector .swatch-circle.color-crna { background: #1d1f22 !important; }
      #bundle-selector .swatch-circle.color-zelena { background: #8b9a87 !important; }
      #bundle-selector .swatch-circle.color-siva { background: #b7babd !important; }
      #bundle-selector .bundle-option {
          border: 1.5px solid #c9d6de !important; background: #fff !important; border-radius: 10px !important; box-shadow: none !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #1c3b4b !important; background: #f3f8fb !important; }
      #bundle-selector .bundle-option-title { color: #1c3b4b !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #1c3b4b !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #1c3b4b !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #1c3b4b !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #1c3b4b !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dbe5eb !important; }
      #bundle-selector .bundle-total-line .line-total { color: #1c3b4b !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #6b7d88 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #1c3b4b !important; color: #1c3b4b !important; }
      .gck-size-link { color: #1c3b4b !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-bracelet' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Bracelet: kartice ponud kot na originalu (Kaching, myhematix.com) — bele, temno modri rob #105a85,
         izbrana svetlo modra #e6f6ff, modra cena, modra oznaka. Nad ponudami naslov originala
         "SPECIAL OFFER — 50% OFF ENDS TODAY!" s crtama levo in desno. Izdelek nima atributov, zato krogcev ni. */
      #bundle-selector .bundle-option {
          border: 1px solid #105a85 !important; background: #fff !important; border-radius: 8px !important; box-shadow: none !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #105a85 !important; background: #e6f6ff !important; }
      #bundle-selector .bundle-option-title { color: #000 !important; font-weight: 800 !important; }
      #bundle-selector .gck-offer-sub { color: #555 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #105a85 !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #105a85 !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #105a85 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #105a85 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #cfe3f0 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #105a85 !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #555 !important; }
      #bundle-selector .gck-popular-badge--offer { background: #105a85 !important; color: #fff !important; }
    </style>
    <?php endif; ?>



    <?php if ( has_term( array( 'orto-shapetank' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS ShapeTank: Boja (3 barve originala) kot krogci + Velicina (S–5XL) kot spustni seznam. Ista pravila tudi
         brez prefiksa, ker izbirnik bere nianso s probnega elementa izven #bundle-selector. */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
      .swatch-circle.color-bijela, #bundle-selector .swatch-circle.color-bijela { background: #f7f7f5 !important; }
      .swatch-circle.color-siva, #bundle-selector .swatch-circle.color-siva { background: #8a8b8d !important; }
      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #e2e2e2 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #1c1c1e !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.14); }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-gordura' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS ShapeBody: Boja (3 barve originala) kot krogci + Velicina S–3XL. */
      .swatch-circle.color-bez, #bundle-selector .swatch-circle.color-bez { background: #d9bfa3 !important; }
      .swatch-circle.color-smeda, #bundle-selector .swatch-circle.color-smeda { background: #6b4a35 !important; }
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-draps' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS DuoSleep: Boja (9 barv kot original) kot krogci + Velicina. */
      .swatch-circle.color-plava, #bundle-selector .swatch-circle.color-plava { background: #5b8fb9 !important; }
      .swatch-circle.color-bez, #bundle-selector .swatch-circle.color-bez { background: #d9c7ab !important; }
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1f1f22 !important; }
      .swatch-circle.color-bijela, #bundle-selector .swatch-circle.color-bijela { background: #f6f6f4 !important; }
      .swatch-circle.color-siva, #bundle-selector .swatch-circle.color-siva { background: #8a8d91 !important; }
      .swatch-circle.color-mentol, #bundle-selector .swatch-circle.color-mentol { background: #a9c8a6 !important; }
      .swatch-circle.color-narancasta, #bundle-selector .swatch-circle.color-narancasta { background: #d98a4b !important; }
      .swatch-circle.color-crvena, #bundle-selector .swatch-circle.color-crvena { background: #a8443d !important; }
      .swatch-circle.color-ljubicasta, #bundle-selector .swatch-circle.color-ljubicasta { background: #7a5aa3 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-webshot' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS WebShot: Boja (plava = Original, crna = Blackout). */
      .swatch-circle.color-plava, #bundle-selector .swatch-circle.color-plava { background: #2aa7e0 !important; }
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-zipcomp' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS ZipComp: Boja (crna, bez kot original) kot krogci + Velicina (S/M, L/XL, XXL). */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
      .swatch-circle.color-bez, #bundle-selector .swatch-circle.color-bez { background: #d6b28c !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-aircircle' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS AirCircle: Boja (2 barvi originala) kot krogca - crna in bijela. */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
      .swatch-circle.color-bijela, #bundle-selector .swatch-circle.color-bijela { background: #f4f4f2 !important; border: 1px solid #cfcfcf !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-sunstep' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS SunStep: Boja (5 barv originala) kot krogci + Velicina (XS - 18 do 19 ... L - 24 do 25). */
      .swatch-circle.color-plava, #bundle-selector .swatch-circle.color-plava { background: #b9d3ea !important; }
      .swatch-circle.color-ruzicasta, #bundle-selector .swatch-circle.color-ruzicasta { background: #f2c4cc !important; }
      .swatch-circle.color-zuta, #bundle-selector .swatch-circle.color-zuta { background: #f4dc6a !important; }
      .swatch-circle.color-siva, #bundle-selector .swatch-circle.color-siva { background: #b8bcc0 !important; }
      .swatch-circle.color-zelena, #bundle-selector .swatch-circle.color-zelena { background: #a9cfa4 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-noiron' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS NoIron: Boja (8 barv originala) kot krogci + Velicina (XXS - 39 ... 5XL - 48). */
      .swatch-circle.color-bijela, #bundle-selector .swatch-circle.color-bijela { background: #f6f6f4 !important; }
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
      .swatch-circle.color-svijetloplava, #bundle-selector .swatch-circle.color-svijetloplava { background: #a9c6e6 !important; }
      .swatch-circle.color-tamnoplava, #bundle-selector .swatch-circle.color-tamnoplava { background: #1f2a4d !important; }
      .swatch-circle.color-siva, #bundle-selector .swatch-circle.color-siva { background: #5f6670 !important; }
      .swatch-circle.color-ruzicasta, #bundle-selector .swatch-circle.color-ruzicasta { background: #efcfd6 !important; }
      .swatch-circle.color-bijela-s-dzepom, #bundle-selector .swatch-circle.color-bijela-s-dzepom { background: #f6f6f4 !important; }
      .swatch-circle.color-bordo, #bundle-selector .swatch-circle.color-bordo { background: #7a2343 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-sculptleg' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS SculptLeg: Boja (9 barv originala) kot krogci + Velicina (XS–5XL). */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
      .swatch-circle.color-siva, #bundle-selector .swatch-circle.color-siva { background: #6b6d70 !important; }
      .swatch-circle.color-paunova-zelena, #bundle-selector .swatch-circle.color-paunova-zelena { background: #1f8a8a !important; }
      .swatch-circle.color-bez, #bundle-selector .swatch-circle.color-bez { background: #d8c6ad !important; }
      .swatch-circle.color-tamnoplava, #bundle-selector .swatch-circle.color-tamnoplava { background: #1f2a4d !important; }
      .swatch-circle.color-ruzicasta, #bundle-selector .swatch-circle.color-ruzicasta { background: #e07ab8 !important; }
      .swatch-circle.color-plava, #bundle-selector .swatch-circle.color-plava { background: #3aa6e0 !important; }
      .swatch-circle.color-zuta, #bundle-selector .swatch-circle.color-zuta { background: #ecd93a !important; }
      .swatch-circle.color-svijetloljubicasta, #bundle-selector .swatch-circle.color-svijetloljubicasta { background: #c9c6e3 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-leakbrief' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS LeakBrief: Boja (6 barv originala) kot krogci + Velicina XS-4XL (EU). */
      .swatch-circle.color-roza, #bundle-selector .swatch-circle.color-roza { background: #d99aa6 !important; }
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
      .swatch-circle.color-bez, #bundle-selector .swatch-circle.color-bez { background: #e8c9a6 !important; }
      .swatch-circle.color-plava, #bundle-selector .swatch-circle.color-plava { background: #262b5c !important; }
      .swatch-circle.color-crvena, #bundle-selector .swatch-circle.color-crvena { background: #9e1c2c !important; }
      .swatch-circle.color-ljubicasta, #bundle-selector .swatch-circle.color-ljubicasta { background: #5e2c4a !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-mamabelt' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS MamaBelt: Boja crna / ruzicasta (barve originala) kot krogci. */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
      .swatch-circle.color-ruzicasta, #bundle-selector .swatch-circle.color-ruzicasta { background: #f06aa8 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-twisthook' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS TwistHook: Boja mat crna / krom / bruseno zlatna / bijela / grafit / sjajno zlatna (zakljucne obdelave kukic na originalu) kot krogci. */
      .swatch-circle.color-mat-crna, #bundle-selector .swatch-circle.color-mat-crna { background: #1d1c1c !important; }
      .swatch-circle.color-krom, #bundle-selector .swatch-circle.color-krom { background: linear-gradient(135deg,#f4f4f4,#a9adb2 55%,#e6e7e9) !important; }
      .swatch-circle.color-bruseno-zlatna, #bundle-selector .swatch-circle.color-bruseno-zlatna { background: #c9a75e !important; }
      .swatch-circle.color-bijela, #bundle-selector .swatch-circle.color-bijela { background: #f7f7f5 !important; box-shadow: inset 0 0 0 1px #d6d6d6; }
      .swatch-circle.color-grafit, #bundle-selector .swatch-circle.color-grafit { background: #5c5b59 !important; }
      .swatch-circle.color-sjajno-zlatna, #bundle-selector .swatch-circle.color-sjajno-zlatna { background: linear-gradient(135deg,#f5d77a,#d4a72c 55%,#f0cf6a) !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-busyboard' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Montessori ploca: Boja plava / plava plus / ruzicasta / ruzicasta plus (Blue / Blue Plus / Pink / Pink Plus na originalu) kot krogci. */
      .swatch-circle.color-plava, #bundle-selector .swatch-circle.color-plava { background: #1f4fb8 !important; }
      .swatch-circle.color-plava-plus, #bundle-selector .swatch-circle.color-plava-plus { background: linear-gradient(135deg,#1f4fb8 50%,#1fbea9 50%) !important; }
      .swatch-circle.color-ruzicasta, #bundle-selector .swatch-circle.color-ruzicasta { background: #f19bb8 !important; }
      .swatch-circle.color-ruzicasta-plus, #bundle-selector .swatch-circle.color-ruzicasta-plus { background: linear-gradient(135deg,#f19bb8 50%,#1fbea9 50%) !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-spotminder', 'orto-spotpro' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS kartica za pracenje: Boja crna / tamnocrvena / nebeskoplava / tamnoplava / narancasta / ruzicasta (Black / Dark Cherry / Sky Blue / Harbor Navy / Flame Orange / Pink na originalu) kot krogci. */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
      .swatch-circle.color-tamnocrvena, #bundle-selector .swatch-circle.color-tamnocrvena { background: #6e1f2b !important; }
      .swatch-circle.color-nebeskoplava, #bundle-selector .swatch-circle.color-nebeskoplava { background: #8fb8de !important; }
      .swatch-circle.color-tamnoplava, #bundle-selector .swatch-circle.color-tamnoplava { background: #23365c !important; }
      .swatch-circle.color-narancasta, #bundle-selector .swatch-circle.color-narancasta { background: #f07a2b !important; }
      .swatch-circle.color-ruzicasta, #bundle-selector .swatch-circle.color-ruzicasta { background: #d9939d !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-lockd' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Defender (lockd): 3 boje navlake kao na originalu (Yellow / Red / Black). */
      .swatch-circle.color-zuta, #bundle-selector .swatch-circle.color-zuta { background: #f2d21b !important; }
      .swatch-circle.color-crvena, #bundle-selector .swatch-circle.color-crvena { background: #d8262f !important; }
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1c !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-defender' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS AutoLock: 5 boja navlake (Black / Red / Blue / Yellow / Orange na originalu) kot krogci. */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1c !important; }
      .swatch-circle.color-crvena, #bundle-selector .swatch-circle.color-crvena { background: #d8262f !important; }
      .swatch-circle.color-plava, #bundle-selector .swatch-circle.color-plava { background: #2c64c8 !important; }
      .swatch-circle.color-zuta, #bundle-selector .swatch-circle.color-zuta { background: #e9d61c !important; }
      .swatch-circle.color-narancasta, #bundle-selector .swatch-circle.color-narancasta { background: #f26522 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-cardwallet', 'orto-clickwallet' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS CardSafe novcanik: 5 boja originala kao krugovi. */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1a1a1a !important; }
      .swatch-circle.color-svijetlosmeda, #bundle-selector .swatch-circle.color-svijetlosmeda { background: #8a6a3e !important; }
      .swatch-circle.color-smeda, #bundle-selector .swatch-circle.color-smeda { background: #5a3624 !important; }
      .swatch-circle.color-karbon, #bundle-selector .swatch-circle.color-karbon { background: repeating-linear-gradient(45deg,#2a2a2a 0 3px,#3d3d3d 3px 6px) !important; }
      .swatch-circle.color-plava, #bundle-selector .swatch-circle.color-plava { background: #22385e !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-novaflow' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS NovaFlow: 3 boje uredaja originala. */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1b1b1d !important; }
      .swatch-circle.color-crvena, #bundle-selector .swatch-circle.color-crvena { background: #c62a2a !important; }
      .swatch-circle.color-bijela, #bundle-selector .swatch-circle.color-bijela { background: #f4f4f4 !important; box-shadow: inset 0 0 0 1px #d0d0d0; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-biochips' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS BioChips: 3 boje naljepnice originala. */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #17161a !important; }
      .swatch-circle.color-srebrna, #bundle-selector .swatch-circle.color-srebrna { background: linear-gradient(135deg,#e4e8ec 0%,#b9c1c9 55%,#eef1f4 100%) !important; }
      .swatch-circle.color-zlatna, #bundle-selector .swatch-circle.color-zlatna { background: linear-gradient(135deg,#e7c66a 0%,#c9a227 55%,#f0dc9a 100%) !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-grandpa' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Grandpa: 3 lica originala kot krogci s slicico lica. */
      .swatch-circle.color-krezubi-gary, #bundle-selector .swatch-circle.color-krezubi-gary { background: #c9a58b url('<?php echo esc_url( get_template_directory_uri() . '/img/grandpa/' ); ?>noriks-grandpa-krezubi-gary-ikona.webp') center/cover no-repeat !important; }
      .swatch-circle.color-brkati-manny, #bundle-selector .swatch-circle.color-brkati-manny { background: #c9a58b url('<?php echo esc_url( get_template_directory_uri() . '/img/grandpa/' ); ?>noriks-grandpa-brkati-manny-ikona.webp') center/cover no-repeat !important; }
      .swatch-circle.color-djed-gordon, #bundle-selector .swatch-circle.color-djed-gordon { background: #c9a58b url('<?php echo esc_url( get_template_directory_uri() . '/img/grandpa/' ); ?>noriks-grandpa-djed-gordon-ikona.webp') center/cover no-repeat !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-perfclogs' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS CloudStep: 5 barv originala (Black / White / Blue / Pink / Grey) kot krogci. */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1d1d1f !important; }
      .swatch-circle.color-bijela, #bundle-selector .swatch-circle.color-bijela { background: #f6f6f6 !important; box-shadow: inset 0 0 0 1px #cfcfcf !important; }
      .swatch-circle.color-plava, #bundle-selector .swatch-circle.color-plava { background: #8fbbe8 !important; }
      .swatch-circle.color-ruzicasta, #bundle-selector .swatch-circle.color-ruzicasta { background: #f1bccb !important; }
      .swatch-circle.color-siva, #bundle-selector .swatch-circle.color-siva { background: #7d8a96 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-sleekbrush' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS SleekBrush: 4 barve originala kot krogci. */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1e1e22 !important; }
      .swatch-circle.color-bijela, #bundle-selector .swatch-circle.color-bijela { background: #f4f4f4 !important; box-shadow: inset 0 0 0 1px #cfcfcf !important; }
      .swatch-circle.color-ruzicasta, #bundle-selector .swatch-circle.color-ruzicasta { background: #f0b8c8 !important; }
      .swatch-circle.color-sampanjac, #bundle-selector .swatch-circle.color-sampanjac { background: #d9c39a !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-wallet' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Slide novcanik: 12 barv originala kot krogci. */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #141414 !important; }
      .swatch-circle.color-bez, #bundle-selector .swatch-circle.color-bez { background: #d8c8b0 !important; }
      .swatch-circle.color-siva, #bundle-selector .swatch-circle.color-siva { background: #a7a29b !important; }
      .swatch-circle.color-ruzicasta, #bundle-selector .swatch-circle.color-ruzicasta { background: #e6b7bf !important; }
      .swatch-circle.color-crvena, #bundle-selector .swatch-circle.color-crvena { background: #b3202c !important; }
      .swatch-circle.color-zelena, #bundle-selector .swatch-circle.color-zelena { background: #2f5d43 !important; }
      .swatch-circle.color-crna-i-zlatna, #bundle-selector .swatch-circle.color-crna-i-zlatna { background: linear-gradient(135deg,#141414 0 55%,#c9a35b 55% 100%) !important; }
      .swatch-circle.color-smeda, #bundle-selector .swatch-circle.color-smeda { background: #7a5236 !important; }
      .swatch-circle.color-plava, #bundle-selector .swatch-circle.color-plava { background: #2c4a6e !important; }
      .swatch-circle.color-tamnosmeda, #bundle-selector .swatch-circle.color-tamnosmeda { background: #4a3226 !important; }
      .swatch-circle.color-crna-i-srebrna, #bundle-selector .swatch-circle.color-crna-i-srebrna { background: linear-gradient(135deg,#141414 0 55%,#c0c0c0 55% 100%) !important; }
      .swatch-circle.color-maslinasta, #bundle-selector .swatch-circle.color-maslinasta { background: #7d8a5a !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-boxbag' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS BoxBag: 5 izdanj reprezentacij kot krogci - glavne barve vrece in stojala. */
      .swatch-circle.color-brazil, #bundle-selector .swatch-circle.color-brazil { background: linear-gradient(135deg,#1f9a3e 0 55%,#f6d000 55% 100%) !important; }
      .swatch-circle.color-sad, #bundle-selector .swatch-circle.color-sad { background: linear-gradient(135deg,#1f2d5c 0 50%,#d2202f 50% 100%) !important; }
      .swatch-circle.color-njemacka, #bundle-selector .swatch-circle.color-njemacka { background: linear-gradient(180deg,#111 0 33%,#d2202f 33% 66%,#f2b800 66% 100%) !important; }
      .swatch-circle.color-meksiko, #bundle-selector .swatch-circle.color-meksiko { background: linear-gradient(90deg,#127a3f 0 33%,#fff 33% 66%,#c8102e 66% 100%) !important; box-shadow: inset 0 0 0 1px #d6d0c4; }
      .swatch-circle.color-engleska, #bundle-selector .swatch-circle.color-engleska { background: linear-gradient(90deg,#fff 0 42%,#cf142b 42% 58%,#fff 58% 100%) !important; box-shadow: inset 0 0 0 1px #d6d0c4; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-tank' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Comfort majica: 8 boja originala kot krogci. */
      .swatch-circle.color-bez, #bundle-selector .swatch-circle.color-bez { background: #e8d3b9 !important; }
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1c !important; }
      .swatch-circle.color-bijela, #bundle-selector .swatch-circle.color-bijela { background: #ffffff !important; box-shadow: inset 0 0 0 1px #d6d0c4; }
      .swatch-circle.color-smeda, #bundle-selector .swatch-circle.color-smeda { background: #a5532f !important; }
      .swatch-circle.color-ruzicasta, #bundle-selector .swatch-circle.color-ruzicasta { background: #e9b3bb !important; }
      .swatch-circle.color-svijetlosiva, #bundle-selector .swatch-circle.color-svijetlosiva { background: #cfcac6 !important; }
      .swatch-circle.color-vinska, #bundle-selector .swatch-circle.color-vinska { background: #7e1d32 !important; }
      .swatch-circle.color-maslinasta, #bundle-selector .swatch-circle.color-maslinasta { background: #8c9466 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-boots' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS ThermaBoots: 3 boje (Black / Grey / Tan na originalu) kot krogci. */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1d1d1f !important; }
      .swatch-circle.color-siva, #bundle-selector .swatch-circle.color-siva { background: #5f6266 !important; }
      .swatch-circle.color-smeda, #bundle-selector .swatch-circle.color-smeda { background: #c98b45 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-nyslipper' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS NY Slipper: 4 boje (Coffee / Cream / Gray / Black na originalu) kot krogci - boja kovrcavog krzna. */
      .swatch-circle.color-bez, #bundle-selector .swatch-circle.color-bez { background: #b9987a !important; }
      .swatch-circle.color-krem, #bundle-selector .swatch-circle.color-krem { background: #efe8da !important; box-shadow: inset 0 0 0 1px #d6d0c4; }
      .swatch-circle.color-siva, #bundle-selector .swatch-circle.color-siva { background: #a3a5a8 !important; }
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1d1d1f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-gripsocks' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS GripSocks: 10 boja (Black / White / Orange / Red / Navy Blue / Royal Blue / Yellow / Pink / Light Blue / Forest Green na originalu) kot krogci - boja tockica na potplatu. */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1d1d1f !important; }
      .swatch-circle.color-bijela, #bundle-selector .swatch-circle.color-bijela { background: #f7f7f5 !important; box-shadow: inset 0 0 0 1px #d6d6d6; }
      .swatch-circle.color-narancasta, #bundle-selector .swatch-circle.color-narancasta { background: #f08a24 !important; }
      .swatch-circle.color-crvena, #bundle-selector .swatch-circle.color-crvena { background: #c8202c !important; }
      .swatch-circle.color-tamnoplava, #bundle-selector .swatch-circle.color-tamnoplava { background: #263a6b !important; }
      .swatch-circle.color-plava, #bundle-selector .swatch-circle.color-plava { background: #1f5fc9 !important; }
      .swatch-circle.color-zuta, #bundle-selector .swatch-circle.color-zuta { background: #f2d81c !important; }
      .swatch-circle.color-roza, #bundle-selector .swatch-circle.color-roza { background: #f2738f !important; }
      .swatch-circle.color-svijetloplava, #bundle-selector .swatch-circle.color-svijetloplava { background: #5ab8e8 !important; }
      .swatch-circle.color-zelena, #bundle-selector .swatch-circle.color-zelena { background: #2e7d3a !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-capri' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Capri: Boja crna / tamnosiva / svijetloplava / tamnoplava / zelena / bordo / srebrnosiva (Negro espresso / Gris Puerto / Azul Costero / Azul Marino Medianoche / Verde Salvia / Rojo Merlot / Gris Silverwood na originalu) kot krogci. */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #262626 !important; }
      .swatch-circle.color-tamnosiva, #bundle-selector .swatch-circle.color-tamnosiva { background: #4a4d52 !important; }
      .swatch-circle.color-svijetloplava, #bundle-selector .swatch-circle.color-svijetloplava { background: #6f93bd !important; }
      .swatch-circle.color-tamnoplava, #bundle-selector .swatch-circle.color-tamnoplava { background: #283350 !important; }
      .swatch-circle.color-zelena, #bundle-selector .swatch-circle.color-zelena { background: #6c7c62 !important; }
      .swatch-circle.color-bordo, #bundle-selector .swatch-circle.color-bordo { background: #5a2a2e !important; }
      .swatch-circle.color-srebrnosiva, #bundle-selector .swatch-circle.color-srebrnosiva { background: #7f8794 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-leggings' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Thermal Sculpt: Boja vanilija / bez / bronca / espresso (Vanilla / Tan / Bronze / Espresso na originalu - toni koze) kot krogci. */
      .swatch-circle.color-vanilija, #bundle-selector .swatch-circle.color-vanilija { background: #d9b59a !important; }
      .swatch-circle.color-bez, #bundle-selector .swatch-circle.color-bez { background: #a87a58 !important; }
      .swatch-circle.color-bronca, #bundle-selector .swatch-circle.color-bronca { background: #7a5038 !important; }
      .swatch-circle.color-espresso, #bundle-selector .swatch-circle.color-espresso { background: #3f2a20 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-comptank' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS CompTank: Boja bijela / bez / crna / siva (White / Sand / Black / Gray na originalu) kot krogci. */
      .swatch-circle.color-bijela, #bundle-selector .swatch-circle.color-bijela { background: #f7f7f5 !important; box-shadow: inset 0 0 0 1px #d6d6d6; }
      .swatch-circle.color-bez, #bundle-selector .swatch-circle.color-bez { background: #d6bc94 !important; }
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
      .swatch-circle.color-siva, #bundle-selector .swatch-circle.color-siva { background: #a9a9b0 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-elowen' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Elowen: Boja bez / crna / crvena / svijetlo bez (nijanse ogrtaca Almond / Black / Red / Oat na originalu) kot krogci. */
      .swatch-circle.color-bez, #bundle-selector .swatch-circle.color-bez { background: #a8927a !important; }
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
      .swatch-circle.color-crvena, #bundle-selector .swatch-circle.color-crvena { background: #b3202c !important; }
      .swatch-circle.color-svijetlo-bez, #bundle-selector .swatch-circle.color-svijetlo-bez { background: #d8c7a8 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-dryseam' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS DrySeam: Boja roza / crna / plava / crvena / ljubicasta (nijanse gacica na originalu) kot krogci. */
      .swatch-circle.color-roza, #bundle-selector .swatch-circle.color-roza { background: #c48a92 !important; }
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
      .swatch-circle.color-plava, #bundle-selector .swatch-circle.color-plava { background: #262b55 !important; }
      .swatch-circle.color-crvena, #bundle-selector .swatch-circle.color-crvena { background: #8e1f2c !important; }
      .swatch-circle.color-ljubicasta, #bundle-selector .swatch-circle.color-ljubicasta { background: #5e2c4a !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-slipshort' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS oblikujuce hlacice: v kompletu vsake hlacice svoj izbor - oznaka 1. hlacice, 2. hlacice ... */
      #bundle-selector .bundle-pairs { counter-reset: gckslip; }
      #bundle-selector .bundle-pairs .bundle-pair { counter-increment: gckslip; }
      #bundle-selector .bundle-pairs .bundle-pair:before {
          content: counter(gckslip) ". hlačice"; display: block; font-size: 12px; font-weight: 800; color: #7a7a7a;
          letter-spacing: .06em; text-transform: uppercase; margin: 0 0 6px;
      }
      /* Boja smeda (mocha ton originala) / crna kot krogci. */
      .swatch-circle.color-smeda, #bundle-selector .swatch-circle.color-smeda { background: #a08473 !important; }
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-seamthong' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS SeamThong: vsaka tanga v kompletu ima svoj izbor - oznaka 1. tanga, 2. tanga ... (David 29.10.). */
      #bundle-selector .bundle-pairs { counter-reset: gckthong; }
      #bundle-selector .bundle-pairs .bundle-pair { counter-increment: gckthong; }
      #bundle-selector .bundle-pairs .bundle-pair:before {
          content: counter(gckthong) ". tanga"; display: block; font-size: 12px; font-weight: 800; color: #7a7a7a;
          letter-spacing: .06em; text-transform: uppercase; margin: 0 0 6px;
      }
      /* NORIKS SeamThong: Boja bez / crna / maslinasta / smeda (nijanse gacica na originalu) kot krogci. */
      .swatch-circle.color-bez, #bundle-selector .swatch-circle.color-bez { background: #d9bfa0 !important; }
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
      .swatch-circle.color-maslinasta, #bundle-selector .swatch-circle.color-maslinasta { background: #6f7a5e !important; }
      .swatch-circle.color-smeda, #bundle-selector .swatch-circle.color-smeda { background: #6b4a35 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-kneesleeve' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS KneeSleeve: Boja crna / bijela (barve rukavov na originalu) kot krogci. */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
      .swatch-circle.color-bijela, #bundle-selector .swatch-circle.color-bijela { background: #f4f4f4 !important; border: 1px solid #cfcfcf !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-ratchet' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS AutoLock: Boja crna / smeda (barve kozi na originalu) kot krogci. */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
      .swatch-circle.color-smeda, #bundle-selector .swatch-circle.color-smeda { background: #6b4a2f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-tactical' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS TacBelt: Boja crna / maslinasto zelena / pjescana (barve remena na originalu) kot krogci. */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
      .swatch-circle.color-maslinasto-zelena, #bundle-selector .swatch-circle.color-maslinasto-zelena { background: #4f5a32 !important; }
      .swatch-circle.color-pjescana, #bundle-selector .swatch-circle.color-pjescana { background: #a08654 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-beltfit' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS BeltFit: Boja = kopca + remen (4 kombinacije originala) kot dvobarvni krogci. */
      .swatch-circle.color-zlatna-crna, #bundle-selector .swatch-circle.color-zlatna-crna { background: linear-gradient(135deg, #d4b26a 50%, #1c1c1e 50%) !important; }
      .swatch-circle.color-zlatna-smeda, #bundle-selector .swatch-circle.color-zlatna-smeda { background: linear-gradient(135deg, #d4b26a 50%, #a8642f 50%) !important; }
      .swatch-circle.color-srebrna-crna, #bundle-selector .swatch-circle.color-srebrna-crna { background: linear-gradient(135deg, #c9cdd2 50%, #1c1c1e 50%) !important; }
      .swatch-circle.color-srebrna-smeda, #bundle-selector .swatch-circle.color-srebrna-smeda { background: linear-gradient(135deg, #c9cdd2 50%, #a8642f 50%) !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-shiftclog' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS ShiftClog: Boja crna/bez (3.12.: bez = svetla klompa, krem ukinjen) (barve originala) kot krogci + Velicina (XS-2XL po broju cipele). */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
      .swatch-circle.color-bez, #bundle-selector .swatch-circle.color-bez { background: #efe7d3 !important; border: 1px solid #d8d0bd !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-tradesman' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Tradesman: Boja crna/bijela (barve originala) kot krogci + Velicina (M-XL po broju cipele). */
      .swatch-circle.color-bijela, #bundle-selector .swatch-circle.color-bijela { background: #f4f4f2 !important; border: 1px solid #cfcfcf !important; }
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-diskret' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Diskret: Ton (3 tona koze z originala) kot krogci + Velicina (S/M/L po kosarici). */
      .swatch-circle.color-med, #bundle-selector .swatch-circle.color-med { background: #e3bf96 !important; }
      .swatch-circle.color-karamel, #bundle-selector .swatch-circle.color-karamel { background: #a77a55 !important; }
      .swatch-circle.color-cokolada, #bundle-selector .swatch-circle.color-cokolada { background: #4b2e25 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-alpakacrew' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS AlpakaCrew: Boja (3 barve originala brez licencnega maskirnega vzorca) kot krogci + Velicina (S-XL po broju cipele). */
      .swatch-circle.color-bijela, #bundle-selector .swatch-circle.color-bijela { background: #f4f4f2 !important; border: 1px solid #cfcfcf !important; }
      .swatch-circle.color-siva, #bundle-selector .swatch-circle.color-siva { background: #8a8a8a !important; }
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-shapeshorts' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS ShapeShorts: Boja (2 barvi originala) kot krogca - crna in bijela + Velicina (XS-S ... 4XL). */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
      .swatch-circle.color-bijela, #bundle-selector .swatch-circle.color-bijela { background: #f4f4f2 !important; border: 1px solid #cfcfcf !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-mamafit' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS MamaFit: Boja (4 barve originala) kot krogci + Velicina (S–3XL). Ista pravila tudi brez prefiksa,
         ker izbirnik bere nianso s probnega elementa izven #bundle-selector. */
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1c1c1e !important; }
      .swatch-circle.color-tamnoplava, #bundle-selector .swatch-circle.color-tamnoplava { background: #1f2a4d !important; }
      .swatch-circle.color-ruzicasta, #bundle-selector .swatch-circle.color-ruzicasta { background: #d6457f !important; }
      .swatch-circle.color-boja-koze, #bundle-selector .swatch-circle.color-boja-koze { background: #e8cfb4 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-bratank' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS BraTank: rozi akcent originala (#B57E7E). Izbornik boje cita nijansu s probnog
         elementa IZVAN #bundle-selector, zato ista pravila moraju postojati i bez prefiksa. */
      .swatch-circle.color-bez                  { background: #ecd6b8 !important; }
      .swatch-circle.color-crna                 { background: #1c1c1e !important; }
      .swatch-circle.color-bijela               { background: #f7f7f5 !important; }
      .swatch-circle.color-paunovo-plava        { background: #0f6f9e !important; }
      .swatch-circle.color-stara-ruza           { background: #d29b95 !important; }
      .swatch-circle.color-siva                 { background: #77777a !important; }
      .swatch-circle.color-vinsko-crvena        { background: #b3163b !important; }
      .swatch-circle.color-kava                 { background: #7a4128 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #e8ded6 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #b57e7e !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.14); }
      #bundle-selector .swatch-circle.color-bez                  { background: #ecd6b8 !important; }
      #bundle-selector .swatch-circle.color-crna                 { background: #1c1c1e !important; }
      #bundle-selector .swatch-circle.color-bijela               { background: #f7f7f5 !important; }
      #bundle-selector .swatch-circle.color-paunovo-plava        { background: #0f6f9e !important; }
      #bundle-selector .swatch-circle.color-stara-ruza           { background: #d29b95 !important; }
      #bundle-selector .swatch-circle.color-siva                 { background: #77777a !important; }
      #bundle-selector .swatch-circle.color-vinsko-crvena        { background: #b3163b !important; }
      #bundle-selector .swatch-circle.color-kava                 { background: #7a4128 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #ededed !important; background: #ededed !important; border-radius: 8px !important;
          box-shadow: none !important; }
      #bundle-selector .bundle-option.active { border-color: #b57e7e !important; background: #fff !important; }
      #bundle-selector .bundle-option-title { color: #000 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #b57e7e !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #b57e7e !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #b57e7e !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #b57e7e !important; }
      #bundle-selector .bundle-pairs { border-top-color: #e8ded6 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #b57e7e !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #555 !important; }
      #bundle-selector .gck-offer-sub { color: #555 !important; font-weight: 500; }
      #bundle-selector .gck-popular-badge--offer { background: #b57e7e !important; color: #fff !important; transform: none !important; right: 12px !important; font-size: 12px !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #b57e7e !important; color: #121212 !important; }
      .gck-size-link { color: #b57e7e !important; }
      /* sporocilo o velikosti + naslov bloka ponud (original: "TRUE TO SIZE", "SALE ENDS TONIGHT") */
      .gck-bt-size { background: linear-gradient(135deg, #faf5f5 0%, #f5eded 100%); border-left: 3px solid #b57e7e; border-radius: 4px; padding: 12px 16px; margin: 12px 0; }
      .gck-bt-size .main { margin: 0; font-size: 14px; font-weight: 600; color: #1a1a1a; line-height: 1.4; }
      .gck-bt-size strong { color: #b57e7e; font-size: 15px; font-weight: 700; }
      .gck-bt-size .proof { margin: 4px 0 0; font-size: 12.7px; font-weight: 500; color: #777; line-height: 1.4; }
      .gck-bt-title { display: flex; align-items: center; gap: 10px; margin: 16px 0 6px; color: #b57e7e; font-weight: 700; font-size: 14px; letter-spacing: .04em; }
      .gck-bt-title::before, .gck-bt-title::after { content: ""; flex: 1 1 auto; height: 2px; background: #b57e7e; opacity: .5; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-blanket' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Blanket: lila akcent kao na originalu. Izbornik boje cita nijansu s probnog
         elementa IZVAN #bundle-selector, zato ista pravila moraju postojati i bez prefiksa. */
      .swatch-circle.color-plava                { background: #1fb3c9 !important; }
      .swatch-circle.color-siva                 { background: #6b6b6e !important; }
      .swatch-circle.color-ruzicasta            { background: #e3577d !important; }
      .swatch-circle.color-ljubicasta           { background: #a57fc0 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #e2d9ee !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #7a5aa3 !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      #bundle-selector .swatch-circle.color-plava                { background: #1fb3c9 !important; }
      #bundle-selector .swatch-circle.color-siva                 { background: #6b6b6e !important; }
      #bundle-selector .swatch-circle.color-ruzicasta            { background: #e3577d !important; }
      #bundle-selector .swatch-circle.color-ljubicasta           { background: #a57fc0 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #cec1df !important; background: #faf8fd !important;
          box-shadow: 0 1px 2px rgba(20,25,40,.10), 0 2px 6px 2px rgba(20,25,40,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #7a5aa3 !important; background: #f4f0f8 !important; }
      #bundle-selector .bundle-option-title { color: #121212 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #7a5aa3 !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #7a5aa3 !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #e2d9ee !important; }
      #bundle-selector .bundle-total-line .line-total { color: #7a5aa3 !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8c8c8c !important; }
      #bundle-selector .gck-offer-sub { color: #5f5f5f !important; font-weight: 600; }
      #bundle-selector .gck-popular-badge--offer { background: #7a5aa3 !important; transform: none !important; right: 12px !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #7a5aa3 !important; color: #121212 !important; }
      .gck-size-link { color: #7a5aa3 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-brassiere' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila moraju postojati i bez prefiksa (inace ostane osnovna tamna boja). */
      .swatch-circle.color-crna                 { background: #1c1c1e !important; }
      .swatch-circle.color-tamnoplava           { background: #22325e !important; }
      .swatch-circle.color-siva                 { background: #6b6b6e !important; }
      .swatch-circle.color-petrolej             { background: #0f6f7a !important; }
      .swatch-circle.color-ruzicasta            { background: #e46ab8 !important; }
      .swatch-circle.color-bez                  { background: #cdb898 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #eadcdb !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a65a5d !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      #bundle-selector .swatch-circle.color-crna                 { background: #1c1c1e !important; }
      #bundle-selector .swatch-circle.color-tamnoplava           { background: #22325e !important; }
      #bundle-selector .swatch-circle.color-siva                 { background: #6b6b6e !important; }
      #bundle-selector .swatch-circle.color-petrolej             { background: #0f6f7a !important; }
      #bundle-selector .swatch-circle.color-ruzicasta            { background: #e46ab8 !important; }
      #bundle-selector .swatch-circle.color-bez                  { background: #cdb898 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #eadcdb !important; background: #fcf8f7 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(20,25,40,.10), 0 2px 6px 2px rgba(20,25,40,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #a65a5d !important; background: #f7efee !important; }
      #bundle-selector .bundle-option-title { color: #121212 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a65a5d !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a65a5d !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #eadcdb !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a65a5d !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8f8384 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a65a5d !important; color: #121212 !important; }
      .gck-size-link { color: #a65a5d !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-polo' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Polo: privzeta topla rjava paleta NORIKS (kot orto-hands, #a9683f) - barvne in zaobljene kartice.
         Izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila moraju postojati i bez prefiksa (inace ostane osnovna tamna boja). */
      .swatch-circle.color-crna                     { background: #1f1f21 !important; }
      .swatch-circle.color-tamnosiva                { background: #47484d !important; }
      .swatch-circle.color-plava                    { background: #7fa2c6 !important; }
      .swatch-circle.color-tamnoplava               { background: #262f55 !important; }
      .swatch-circle.color-zelena                   { background: #6e7d62 !important; }
      .swatch-circle.color-bordo                    { background: #4f2024 !important; }
      .swatch-circle.color-srebrnosiva              { background: #8a93a2 !important; }
      .swatch-circle.color-sljiva                   { background: #9a3b5f !important; }
      .swatch-circle.color-camel                    { background: #b0946f !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #ecdfd3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      #bundle-selector .swatch-circle.color-crna                     { background: #1f1f21 !important; }
      #bundle-selector .swatch-circle.color-tamnosiva                { background: #47484d !important; }
      #bundle-selector .swatch-circle.color-plava                    { background: #7fa2c6 !important; }
      #bundle-selector .swatch-circle.color-tamnoplava               { background: #262f55 !important; }
      #bundle-selector .swatch-circle.color-zelena                   { background: #6e7d62 !important; }
      #bundle-selector .swatch-circle.color-bordo                    { background: #4f2024 !important; }
      #bundle-selector .swatch-circle.color-srebrnosiva              { background: #8a93a2 !important; }
      #bundle-selector .swatch-circle.color-sljiva                   { background: #9a3b5f !important; }
      #bundle-selector .swatch-circle.color-camel                    { background: #b0946f !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #ecdfd3 !important; background: #fdfaf7 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #a9683f !important; background: #f7f2ec !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #ecdfd3 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-fleecetights' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS FleeceTights: privzeta topla rjava paleta NORIKS (nijanse koze) (kot orto-hands, #a9683f) - barvne in zaobljene kartice.
         Izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila moraju postojati i bez prefiksa (inace ostane osnovna tamna boja). */
      .swatch-circle.color-vanilija-svijetla             { background: #ecc5ac !important; }
      .swatch-circle.color-latte-preplanula              { background: #d09b6b !important; }
      .swatch-circle.color-karamela-broncana             { background: #7e3f00 !important; }
      .swatch-circle.color-espresso-tamna                { background: #5c4033 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #ecdfd3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      #bundle-selector .swatch-circle.color-vanilija-svijetla             { background: #ecc5ac !important; }
      #bundle-selector .swatch-circle.color-latte-preplanula              { background: #d09b6b !important; }
      #bundle-selector .swatch-circle.color-karamela-broncana             { background: #7e3f00 !important; }
      #bundle-selector .swatch-circle.color-espresso-tamna                { background: #5c4033 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-flops' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Flops: 14 barv kot na originalu. */
      .swatch-circle.color-bez { background: #d9c3a5 !important; }
      #bundle-selector .swatch-circle.color-bez { background: #d9c3a5 !important; }
      .swatch-circle.color-siva { background: #9a9a98 !important; }
      #bundle-selector .swatch-circle.color-siva { background: #9a9a98 !important; }
      .swatch-circle.color-bijela { background: #f4f4f2 !important; }
      #bundle-selector .swatch-circle.color-bijela { background: #f4f4f2 !important; }
      .swatch-circle.color-narancasta { background: #f08a3c !important; }
      #bundle-selector .swatch-circle.color-narancasta { background: #f08a3c !important; }
      .swatch-circle.color-crvena { background: #d9393b !important; }
      #bundle-selector .swatch-circle.color-crvena { background: #d9393b !important; }
      .swatch-circle.color-neon-zelena { background: #b5e43a !important; }
      #bundle-selector .swatch-circle.color-neon-zelena { background: #b5e43a !important; }
      .swatch-circle.color-smeda { background: #7a5638 !important; }
      #bundle-selector .swatch-circle.color-smeda { background: #7a5638 !important; }
      .swatch-circle.color-ljubicasta { background: #7a5aa3 !important; }
      #bundle-selector .swatch-circle.color-ljubicasta { background: #7a5aa3 !important; }
      .swatch-circle.color-zuta { background: #f2c94c !important; }
      #bundle-selector .swatch-circle.color-zuta { background: #f2c94c !important; }
      .swatch-circle.color-nebesko-plava { background: #8cc4e8 !important; }
      #bundle-selector .swatch-circle.color-nebesko-plava { background: #8cc4e8 !important; }
      .swatch-circle.color-tamnoplava { background: #2f3f66 !important; }
      #bundle-selector .swatch-circle.color-tamnoplava { background: #2f3f66 !important; }
      .swatch-circle.color-ruzicasta { background: #f2a7b8 !important; }
      #bundle-selector .swatch-circle.color-ruzicasta { background: #f2a7b8 !important; }
      .swatch-circle.color-zelena { background: #5f8f5a !important; }
      #bundle-selector .swatch-circle.color-zelena { background: #5f8f5a !important; }
      .swatch-circle.color-crna { background: #1e1d1f !important; }
      #bundle-selector .swatch-circle.color-crna { background: #1e1d1f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-salon' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Salon: nijanse cetkice za obrve (5, kot na originalu). Pravila tudi brez predpone (probni element izven #bundle-selector). */
      .swatch-circle.color-pepeljasto-siva { background: #8e8b86 !important; }
      #bundle-selector .swatch-circle.color-pepeljasto-siva { background: #8e8b86 !important; }
      .swatch-circle.color-tamnosmeda { background: #4a3428 !important; }
      #bundle-selector .swatch-circle.color-tamnosmeda { background: #4a3428 !important; }
      .swatch-circle.color-prirodno-smeda { background: #7a5638 !important; }
      #bundle-selector .swatch-circle.color-prirodno-smeda { background: #7a5638 !important; }
      .swatch-circle.color-svijetlosmeda { background: #a8825f !important; }
      #bundle-selector .swatch-circle.color-svijetlosmeda { background: #a8825f !important; }
      .swatch-circle.color-crna { background: #1e1d1f !important; }
      #bundle-selector .swatch-circle.color-crna { background: #1e1d1f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-orthomules' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS OrthoMules: kartice ponud barvne in zaobljene v privzeti topli rjavi paleti NORIKS (kot orto-hands, #a9683f).
         Boja (6) + Velicina (EU 35-43) kot spustna seznama (orto_alt_dropdowns), nijansa boje v polju.
         Izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-zlatna          { background: #d4bc86 !important; }
      .swatch-circle.color-bijela          { background: #f6f4ef !important; }
      .swatch-circle.color-srebrna         { background: #c4c6ca !important; }
      .swatch-circle.color-crna            { background: #1e1d1f !important; }
      .swatch-circle.color-svijetlosmeda   { background: #b98a52 !important; }
      .swatch-circle.color-smeda           { background: #8a5226 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #ecdfd3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.14); }
      #bundle-selector .swatch-circle.color-zlatna          { background: #d4bc86 !important; }
      #bundle-selector .swatch-circle.color-bijela          { background: #f6f4ef !important; }
      #bundle-selector .swatch-circle.color-srebrna         { background: #c4c6ca !important; }
      #bundle-selector .swatch-circle.color-crna            { background: #1e1d1f !important; }
      #bundle-selector .swatch-circle.color-svijetlosmeda   { background: #b98a52 !important; }
      #bundle-selector .swatch-circle.color-smeda           { background: #8a5226 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-dograincoat' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS DogRaincoat: kartice ponud barvne in zaobljene v gorcicno rumeni barvi izdelka (sparkpaws »Mustard
         Yellow«; mocni odtenki kot pri rjavi: izbrana #f6e2a9 + obroba #a87508, ostale #fbf0d2 + obroba #e3c77e).
         Boja (12 barv originala, vecbarvni modeli kot gradient, maskirni kot crte) + Velicina (S–4XL) kot spustna
         seznama (orto_alt_dropdowns); cena po velikosti (gck_size_prices). Izbornik boje cita nijansu s probnog
         elementa IZVAN #bundle-selector, zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-zuta                       { background: #f2a516 !important; }
      .swatch-circle.color-ruzicasto-ljubicasta       { background: linear-gradient(135deg, #d9467a 0 40%, #c4a8ea 40% 62%, #4a2a5e 62% 100%) !important; }
      .swatch-circle.color-plavo-zlatno-crna          { background: linear-gradient(135deg, #24405f 0 40%, #b8955a 40% 62%, #1d1d1f 62% 100%) !important; }
      .swatch-circle.color-zeleno-smeda               { background: linear-gradient(135deg, #6f7a4a 0 40%, #5b3a2e 40% 62%, #c9a57c 62% 100%) !important; }
      .swatch-circle.color-ruzicasta                  { background: #e59a9a !important; }
      .swatch-circle.color-neon-bijelo-tamnoplava     { background: linear-gradient(135deg, #d4f56a 0 40%, #e8e8ea 40% 62%, #1f2c4a 62% 100%) !important; }
      .swatch-circle.color-ljubicasta                 { background: #b48ae0 !important; }
      .swatch-circle.color-narancasta                 { background: #f26a1b !important; }
      .swatch-circle.color-tirkizno-bijelo-ljubicasta { background: linear-gradient(135deg, #2cc4e0 0 40%, #ececf2 40% 62%, #a98ad6 62% 100%) !important; }
      .swatch-circle.color-maskirna-ljubicasta        { background: repeating-linear-gradient(45deg, #b49ae6 0 5px, #ddd0f4 5px 10px) !important; }
      .swatch-circle.color-maskirna-tirkizna          { background: repeating-linear-gradient(45deg, #45c4c0 0 5px, #1f7f8a 5px 10px) !important; }
      .swatch-circle.color-maskirna-siva              { background: repeating-linear-gradient(45deg, #b3adb8 0 5px, #dcd8e0 5px 10px) !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #e3c77e !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a87508 !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-zuta                       { background: #f2a516 !important; }
      #bundle-selector .swatch-circle.color-ruzicasto-ljubicasta       { background: linear-gradient(135deg, #d9467a 0 40%, #c4a8ea 40% 62%, #4a2a5e 62% 100%) !important; }
      #bundle-selector .swatch-circle.color-plavo-zlatno-crna          { background: linear-gradient(135deg, #24405f 0 40%, #b8955a 40% 62%, #1d1d1f 62% 100%) !important; }
      #bundle-selector .swatch-circle.color-zeleno-smeda               { background: linear-gradient(135deg, #6f7a4a 0 40%, #5b3a2e 40% 62%, #c9a57c 62% 100%) !important; }
      #bundle-selector .swatch-circle.color-ruzicasta                  { background: #e59a9a !important; }
      #bundle-selector .swatch-circle.color-neon-bijelo-tamnoplava     { background: linear-gradient(135deg, #d4f56a 0 40%, #e8e8ea 40% 62%, #1f2c4a 62% 100%) !important; }
      #bundle-selector .swatch-circle.color-ljubicasta                 { background: #b48ae0 !important; }
      #bundle-selector .swatch-circle.color-narancasta                 { background: #f26a1b !important; }
      #bundle-selector .swatch-circle.color-tirkizno-bijelo-ljubicasta { background: linear-gradient(135deg, #2cc4e0 0 40%, #ececf2 40% 62%, #a98ad6 62% 100%) !important; }
      #bundle-selector .swatch-circle.color-maskirna-ljubicasta        { background: repeating-linear-gradient(45deg, #b49ae6 0 5px, #ddd0f4 5px 10px) !important; }
      #bundle-selector .swatch-circle.color-maskirna-tirkizna          { background: repeating-linear-gradient(45deg, #45c4c0 0 5px, #1f7f8a 5px 10px) !important; }
      #bundle-selector .swatch-circle.color-maskirna-siva              { background: repeating-linear-gradient(45deg, #b3adb8 0 5px, #dcd8e0 5px 10px) !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #e3c77e !important; background: #fbf0d2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(50,35,5,.10), 0 2px 6px 2px rgba(50,35,5,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a87508 !important; background: #f6e2a9 !important; }
      #bundle-selector .bundle-option-title { color: #2b2414 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a87508 !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a87508 !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #e3c77e !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a87508 !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #85775a !important; }
      #bundle-selector .gck-offer-sub { color: #85775a !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a87508 !important; color: #2b2414 !important; }
      .gck-size-link { color: #a87508 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-maternityleggings' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS MaternityLeggings: kartice ponud barvne in zaobljene v nezno roza paleti originala (sivara.de, #f69799),
         mocnejsi odtenki kot pri rjavi (izbrana #f6d7d8 + obroba #c9606a, ostale #fbe9e9 + obroba #ecbfc1).
         Boja (3 barve: crna, tamnosiva, svijetlosmeda) + Velicina (S–XXL). Izbornik boje cita nijansu s probnog
         elementa IZVAN #bundle-selector, zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-crna           { background: #141414 !important; }
      .swatch-circle.color-tamnosiva      { background: #7d7d7b !important; }
      .swatch-circle.color-svijetlosmeda  { background: #b49f8b !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #ecbfc1 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #c9606a !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-crna           { background: #141414 !important; }
      #bundle-selector .swatch-circle.color-tamnosiva      { background: #7d7d7b !important; }
      #bundle-selector .swatch-circle.color-svijetlosmeda  { background: #b49f8b !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #ecbfc1 !important; background: #fbe9e9 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(60,20,25,.10), 0 2px 6px 2px rgba(60,20,25,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #c9606a !important; background: #f6d7d8 !important; }
      #bundle-selector .bundle-option-title { color: #2a1d1e !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #c9606a !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #c9606a !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #ecbfc1 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #c9606a !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8e7476 !important; }
      #bundle-selector .gck-offer-sub { color: #8e7476 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #c9606a !important; color: #2a1d1e !important; }
      .gck-size-link { color: #c9606a !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-vacuumsealer' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS VacuumSealer: kartice ponud barvne in zaobljene v privzeti topli rjavi paleti NORIKS (mocnejsi odtenki:
         izbrana #eeddcd + obroba #a9683f, ostale #f7ece2 + obroba #dcc3ad). En izbirnik (Velicina pakiranja = 10 / 20 / 30
         vrecic kot "Bag Quantity" originala) s ceno po izbiri (gck_size_prices), brez tablice velicin. */
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; background-color: #fff !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-airtravel' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS AirTravel (SKU NORIKS-AIRTRAVEL): kartice ponud barvne in zaobljene v rdeci paleti izdelka (crn ruksak z
         rdecimi detajli; mocnejsi odtenki: izbrana #f6dcda + obroba #b8282e, ostale #fbeceb + obroba #e7c3c0). En izbirnik
         Boja (Crno-crvena / Crna / Siva kot Color originala, $gck_single_size + gck-color-select) s ceno po barvi
         (gck_size_prices), brez tablice velicin. Izbornik boje cita nijanso s probnog elementa IZVAN #bundle-selector,
         zato pravila postoje v obje forme. */
      #bundle-selector .bundle-option {
          border: 2px solid #e7c3c0 !important; background: #fbeceb !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,15,15,.10), 0 2px 6px 2px rgba(40,15,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #b8282e !important; background: #f6dcda !important; }
      #bundle-selector .bundle-option-title { color: #1d1b1c !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #b8282e !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #b8282e !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #e7c3c0 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #b8282e !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7577 !important; }
      #bundle-selector .gck-offer-sub { color: #8a7577 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .gck-cdd-btn { border-color: #b8282e !important; color: #1d1b1c !important; background-color: #fff !important; }
      #bundle-selector .gck-cdd-opt[aria-selected="true"] { background: #fbeceb !important; }
      .swatch-circle.color-crno-crvena,
      #bundle-selector .swatch-circle.color-crno-crvena { background: linear-gradient(90deg, #151515 0 44%, #c0262d 44% 56%, #151515 56% 100%) !important; }
      .swatch-circle.color-crna,
      #bundle-selector .swatch-circle.color-crna { background: #151515 !important; }
      .swatch-circle.color-siva,
      #bundle-selector .swatch-circle.color-siva { background: #6f7275 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-dualpillow' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS DualPillow: kartice ponud barvne in zaobljene v modri paleti (mornarsko modra originala; mocnejsi odtenki po
         navodilu: izbrana #dce8f5 + obroba #1f568e, ostale #ebf2f9 + obroba #b9cde3). Izdelek nima atributov (ponudbe so
         paketi 1/2/3/4 jastuki kot na originalu), zato krogcev ni. */
      #bundle-selector .bundle-option {
          border: 2px solid #b9cde3 !important; background: #ebf2f9 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(15,35,60,.10), 0 2px 6px 2px rgba(15,35,60,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #1f568e !important; background: #dce8f5 !important; }
      #bundle-selector .bundle-option-title { color: #1b2233 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #1f568e !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #1f568e !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #b9cde3 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #1f568e !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #5a6275 !important; }
      #bundle-selector .gck-offer-sub { color: #5a6275 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-pethairglove' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS PetHairGlove: kartice ponud barvne in zaobljene v modri paleti originala (mocnejsi odtenki po navodilu:
         izbrana #dce8f5 + obroba #1f568e, ostale #ebf2f9 + obroba #b9cde3). Izdelek nima atributov (ena sama varianta),
         zato krogcev ni. Ponudbe 1x/2x/3x/4x kom kot Kaching paketi originala, predizbrana 2x kom. */
      #bundle-selector .bundle-option {
          border: 2px solid #b9cde3 !important; background: #ebf2f9 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(20,35,58,.10), 0 2px 6px 2px rgba(20,35,58,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #1f568e !important; background: #dce8f5 !important; }
      #bundle-selector .bundle-option-title { color: #14233a !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #1f568e !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #1f568e !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #b9cde3 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #1f568e !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #5a6275 !important; }
      #bundle-selector .gck-offer-sub { color: #5a6275 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-compressionsocks' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS CompressionSocks (siroke bambusove kompresijske carape; ni SupportSocks): kartice ponud izrazito barvne in zaobljene
         v malinasto-rozi paleti originala (poudarek #b8264f; nasicenost kot rjava #eeddcd / #f7ece2 in modra #dce8f5 / #ebf2f9):
         izbrana #f6d6df + obroba #b8264f, ostale #fbe9ee + obroba #e6bccb. Boja (10 barv originala, nijanse s fotografij) +
         Velicina (M–3XL po opsegu lista) kot spustna seznama (orto_alt_dropdowns), nijansa boje v polju. Izbornik boje cita nijanso
         s probnega elementa IZVAN #bundle-selector, zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-tamnoplava,
      #bundle-selector .swatch-circle.color-tamnoplava { background: #262b5e !important; }
      .swatch-circle.color-bez,
      #bundle-selector .swatch-circle.color-bez { background: #eedcb8 !important; }
      .swatch-circle.color-crna,
      #bundle-selector .swatch-circle.color-crna { background: #151515 !important; }
      .swatch-circle.color-bijela,
      #bundle-selector .swatch-circle.color-bijela { background: #f5f4f0 !important; }
      .swatch-circle.color-siva,
      #bundle-selector .swatch-circle.color-siva { background: #7f8083 !important; }
      .swatch-circle.color-tamnoljubicasta,
      #bundle-selector .swatch-circle.color-tamnoljubicasta { background: #4b1a3f !important; }
      .swatch-circle.color-bordo,
      #bundle-selector .swatch-circle.color-bordo { background: #8f1535 !important; }
      .swatch-circle.color-ruzicasta,
      #bundle-selector .swatch-circle.color-ruzicasta { background: #e6a0ab !important; }
      .swatch-circle.color-kaki-s-krem-prugama,
      #bundle-selector .swatch-circle.color-kaki-s-krem-prugama { background: repeating-linear-gradient(180deg, #4f5628 0 5px, #ece5cf 5px 7px) !important; }
      .swatch-circle.color-krem-sa-sivosmedim-prugama,
      #bundle-selector .swatch-circle.color-krem-sa-sivosmedim-prugama { background: repeating-linear-gradient(180deg, #f3efe4 0 5px, #9b7f79 5px 7px) !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #e6bccb !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #b8264f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .bundle-option {
          border: 2px solid #e6bccb !important; background: #fbe9ee !important; border-radius: 9px !important;
          box-shadow: 0 1px 2px rgba(70,15,35,.10), 0 2px 6px 2px rgba(70,15,35,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #b8264f !important; background: #f6d6df !important; }
      #bundle-selector .bundle-option-title { color: #2a1520 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #b8264f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #b8264f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #e6bccb !important; }
      #bundle-selector .bundle-total-line .line-total { color: #b8264f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #7a6670 !important; }
      #bundle-selector .gck-offer-sub { color: #7a6670 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #b8264f !important; color: #2a1520 !important; }
      .gck-size-link { color: #b8264f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-seatcushion' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS SeatCushion: kartice ponud izrazito barvne in zaobljene v rozi paleti originala (poudarek #b83a72; nasicenost
         kot rjava #eeddcd / #f7ece2 in modra #dce8f5 / #ebf2f9): izbrana #f6d9e6 + obroba #b83a72, ostale #fbebf2 + obroba #e6bfd1.
         Izdelek nima atributov (ena sama varianta), zato krogcev ni. */
      #bundle-selector .bundle-option {
          border: 2px solid #e6bfd1 !important; background: #fbebf2 !important; border-radius: 9px !important;
          box-shadow: 0 1px 2px rgba(70,20,45,.10), 0 2px 6px 2px rgba(70,20,45,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #b83a72 !important; background: #f6d9e6 !important; }
      #bundle-selector .bundle-option-title { color: #1c1d3a !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #b83a72 !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #b83a72 !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #e6bfd1 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #b83a72 !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #76687a !important; }
      #bundle-selector .gck-offer-sub { color: #76687a !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-breadbag' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS BreadBag: kartice ponud izrazito barvne in zaobljene v rjavi paleti po originalu (bombaž + med + temno rjava; mocni
         odtenki: izbrana #eeddcd + obroba #a9683f, ostale #f7ece2 + obroba #dcc3ad). Izdelek nima atributov (ena izvedba 33 x 43 cm),
         zato izbirnikov ni; ponudbe 2x/4x/6x kom kot kompleti originala, predizbrano 4x kom (kot original). */
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 9px !important;
          box-shadow: 0 1px 2px rgba(36,26,16,.10), 0 2px 6px 2px rgba(36,26,16,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #241a10 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #7a6a58 !important; }
      #bundle-selector .gck-offer-sub { color: #7a6a58 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-travelkit' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS TravelKit: kartice ponud izrazito barvne in zaobljene v oranzni paleti po originalu (poudarek #e8590c, temno #1a1a1a;
         mocni odtenki kot pri modri/rjavi): izbrana #fde0cb + obroba #e8590c, ostale #fff0e4 + obroba #f5c6a5.
         Izdelek nima atributov (ena izvedba: vrecica + pumpa), zato izbirnikov ni. */
      #bundle-selector .bundle-option {
          border: 2px solid #f5c6a5 !important; background: #fff0e4 !important; border-radius: 9px !important;
          box-shadow: 0 1px 2px rgba(26,26,26,.10), 0 2px 6px 2px rgba(26,26,26,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #e8590c !important; background: #fde0cb !important; }
      #bundle-selector .bundle-option-title { color: #1a1a1a !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #e8590c !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #e8590c !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #f5c6a5 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #e8590c !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #6f6a66 !important; }
      #bundle-selector .gck-offer-sub { color: #6f6a66 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-kneelight' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS KneeLight: kartice ponud izrazito barvne in zaobljene v rdeci paleti po originalu (poudarek #bd1e2e, temno #171414;
         mocni odtenki kot pri modri/rjavi): izbrana #f6d9dc + obroba #bd1e2e, ostale #fbecee + obroba #e8bcc1.
         Izdelek nima atributov (ena izvedba, polnjenje USB-C), zato izbirnikov ni. */
      #bundle-selector .bundle-option {
          border: 2px solid #e8bcc1 !important; background: #fbecee !important; border-radius: 9px !important;
          box-shadow: 0 1px 2px rgba(23,20,20,.10), 0 2px 6px 2px rgba(23,20,20,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #bd1e2e !important; background: #f6d9dc !important; }
      #bundle-selector .bundle-option-title { color: #171414 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #bd1e2e !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #bd1e2e !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #e8bcc1 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #bd1e2e !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #7a6f6d !important; }
      #bundle-selector .gck-offer-sub { color: #7a6f6d !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-upholsterycleaner' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS UpholsteryCleaner: kartice ponud izrazito barvne in zaobljene v modri paleti (original temno modra #0a1c26;
         mocnejsi odtenki): izbrana #dce8f5 + obroba #1f568e, ostale #ebf2f9 + obroba #b9cde3.
         Izdelek nima atributov (ena izvedba, EU utikac), zato izbirnikov ni. */
      #bundle-selector .bundle-option {
          border: 2px solid #b9cde3 !important; background: #ebf2f9 !important; border-radius: 9px !important;
          box-shadow: 0 1px 2px rgba(10,28,38,.10), 0 2px 6px 2px rgba(10,28,38,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #1f568e !important; background: #dce8f5 !important; }
      #bundle-selector .bundle-option-title { color: #0a1c26 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #1f568e !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #1f568e !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #b9cde3 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #1f568e !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #5d6f82 !important; }
      #bundle-selector .gck-offer-sub { color: #5d6f82 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-neckmassager' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS NeckMassager: kartice ponud izrazito barvne in zaobljene v privzeti topli rjavi paleti NORIKS (original je bez/taupe #927861;
         mocnejsi odtenki): izbrana #eeddcd + obroba #a9683f, ostale #f7ece2 + obroba #dcc3ad.
         Izdelek nima atributov (ena izvedba), zato izbirnikov ni. */
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 9px !important;
          box-shadow: 0 1px 2px rgba(60,40,20,.10), 0 2px 6px 2px rgba(60,40,20,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #2e241c !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #7a6a5e !important; }
      #bundle-selector .gck-offer-sub { color: #7a6a5e !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-groundingmat' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS GroundingMat: kartice ponud izrazito barvne in zaobljene v temno zeleni paleti originala (poudarek #2f6b3a;
         nasicenost kot rjava #eeddcd / #f7ece2 in modra #dce8f5 / #ebf2f9): izbrana #d6e9d8 + obroba #2f6b3a, ostale #eaf4eb +
         obroba #b6d3ba. Izdelek nima atributov (za HR samo EU adapter), zato izbirnikov ni. */
      #bundle-selector .bundle-option {
          border: 2px solid #b6d3ba !important; background: #eaf4eb !important; border-radius: 9px !important;
          box-shadow: 0 1px 2px rgba(20,50,25,.10), 0 2px 6px 2px rgba(20,50,25,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #2f6b3a !important; background: #d6e9d8 !important; }
      #bundle-selector .bundle-option-title { color: #1d2b20 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #2f6b3a !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #2f6b3a !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #b6d3ba !important; }
      #bundle-selector .bundle-total-line .line-total { color: #2f6b3a !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #66766b !important; }
      #bundle-selector .gck-offer-sub { color: #66766b !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-grillbasket' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS GrillBasket: kartice ponud barvne in zaobljene v bordo paleti originala (#a33428; mocnejsi odtenki po navodilu,
         nasicenost kot modra #dce8f5 / #ebf2f9): izbrana #f5dcd7 + obroba #a33428, ostale #fbece9 + obroba #e3bdb6.
         Izdelek nima atributov (ena sama varianta), zato krogcev ni. */
      #bundle-selector .bundle-option {
          border: 2px solid #e3bdb6 !important; background: #fbece9 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(60,20,15,.10), 0 2px 6px 2px rgba(60,20,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a33428 !important; background: #f5dcd7 !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a33428 !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a33428 !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #e3bdb6 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a33428 !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #7a6a62 !important; }
      #bundle-selector .gck-offer-sub { color: #7a6a62 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-therapillow' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS TheraPillow: kartice ponud barvne in zaobljene v skrilasto modri paleti originala (#2c3b4e; mocnejsi odtenki po
         navodilu, nasicenost kot modra #dce8f5 / #ebf2f9): izbrana #d9e2ee + obroba #2c3b4e, ostale #ebf0f6 + obroba #b7c4d4.
         Izdelek nima atributov (ena sama varianta), zato krogcev ni. */
      #bundle-selector .bundle-option {
          border: 2px solid #b7c4d4 !important; background: #ebf0f6 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(28,38,50,.10), 0 2px 6px 2px rgba(28,38,50,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #2c3b4e !important; background: #d9e2ee !important; }
      #bundle-selector .bundle-option-title { color: #1c2632 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #2c3b4e !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #2c3b4e !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #b7c4d4 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #2c3b4e !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #5b6470 !important; }
      #bundle-selector .gck-offer-sub { color: #5b6470 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-calmingcollar' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS CalmingCollar: kartice ponud barvne in zaobljene v vijolicni paleti ovratnice (mocnejsi odtenki po navodilu,
         nasicenost kot modra #dce8f5 / #ebf2f9): izbrana #e0dbf5 + obroba #594aa5, ostale #eeebf9 + obroba #c8c0e7.
         Izdelek nima atributov, zato krogcev ni. */
      #bundle-selector .bundle-option {
          border: 2px solid #c8c0e7 !important; background: #eeebf9 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,30,90,.10), 0 2px 6px 2px rgba(40,30,90,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #594aa5 !important; background: #e0dbf5 !important; }
      #bundle-selector .bundle-option-title { color: #1f1b32 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #594aa5 !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #594aa5 !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #c8c0e7 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #594aa5 !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #6b6585 !important; }
      #bundle-selector .gck-offer-sub { color: #6b6585 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-petdental' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS PetDental: kartice ponud barvne in zaobljene v zeleno-modri (teal) paleti originala (mocnejsi odtenki po
         navodilu, nasicenost kot modra #dce8f5 / #ebf2f9): izbrana #d3ebe5 + obroba #2a8a78, ostale #e8f4f1 + obroba #b3d9cf.
         Izdelek nima atributov, zato krogcev ni. */
      #bundle-selector .bundle-option {
          border: 2px solid #b3d9cf !important; background: #e8f4f1 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(15,50,45,.10), 0 2px 6px 2px rgba(15,50,45,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #2a8a78 !important; background: #d3ebe5 !important; }
      #bundle-selector .bundle-option-title { color: #1b2b28 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #2a8a78 !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #2a8a78 !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #b3d9cf !important; }
      #bundle-selector .bundle-total-line .line-total { color: #2a8a78 !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #5f7570 !important; }
      #bundle-selector .gck-offer-sub { color: #5f7570 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-showertowel' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS ShowerTowel: kartice ponud barvne in zaobljene v modri paleti (svetlo modra originala; mocnejsi odtenki
         po navodilu: izbrana #dce8f5 + obroba #2f6fa8, ostale #ebf2f9 + obroba #b9cfe6). En sam atribut (Boja: crna, roza,
         plava, bijela) -> $gck_single_color, krogci. Izbornik boje cita nijanso s probnega elementa IZVAN #bundle-selector,
         zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-crna                        { background: #2b2d31 !important; }
      .swatch-circle.color-roza                        { background: #f4a6c6 !important; }
      .swatch-circle.color-plava                       { background: #7fb2e5 !important; }
      .swatch-circle.color-bijela                      { background: #f1f1ef !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #b9cfe6 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #2f6fa8 !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-crna       { background: #2b2d31 !important; }
      #bundle-selector .swatch-circle.color-roza       { background: #f4a6c6 !important; }
      #bundle-selector .swatch-circle.color-plava      { background: #7fb2e5 !important; }
      #bundle-selector .swatch-circle.color-bijela     { background: #f1f1ef !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #b9cfe6 !important; background: #ebf2f9 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(15,35,60,.10), 0 2px 6px 2px rgba(15,35,60,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #2f6fa8 !important; background: #dce8f5 !important; }
      #bundle-selector .bundle-option-title { color: #1c2a38 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #2f6fa8 !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #2f6fa8 !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #b9cfe6 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #2f6fa8 !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #66778a !important; }
      #bundle-selector .gck-offer-sub { color: #66778a !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #2f6fa8 !important; color: #1c2a38 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-ultrasoniccleaner' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS UltrasonicCleaner: kartice ponud izrazito barvne in zaobljene v zeleni paleti originala (#28a17b / #9fe3c5;
         nasicenost kot rjava #eeddcd / #f7ece2 in modra #dce8f5 / #ebf2f9): izbrana #d3eee3 + obroba #1f8a68, ostale #e8f6f0 +
         obroba #b0dcc9. En sam atribut (Boja: Biserno bijela, Oniks crna kot Pearl White / Onyx Black originala) -> $gck_single_color,
         krogci. Izbornik boje cita nijanso s probnega elementa IZVAN #bundle-selector, zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-biserno-bijela                      { background: #f4f3ef !important; }
      .swatch-circle.color-oniks-crna                          { background: #1d1f23 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #b0dcc9 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #1f8a68 !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.18); }
      #bundle-selector .swatch-circle.color-biserno-bijela     { background: #f4f3ef !important; }
      #bundle-selector .swatch-circle.color-oniks-crna         { background: #1d1f23 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #b0dcc9 !important; background: #e8f6f0 !important; border-radius: 9px !important;
          box-shadow: 0 1px 2px rgba(15,50,38,.10), 0 2px 6px 2px rgba(15,50,38,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #1f8a68 !important; background: #d3eee3 !important; }
      #bundle-selector .bundle-option-title { color: #16181d !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #1f8a68 !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #1f8a68 !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #b0dcc9 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #1f8a68 !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #5f6f69 !important; }
      #bundle-selector .gck-offer-sub { color: #5f6f69 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #1f8a68 !important; color: #16181d !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-pillorganizer' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS PillOrganizer: kartice ponud izrazito barvne in zaobljene v mint/zajbelj zeleni paleti izdelka (privzeta barva
         Mint zelena #8bb79f; nasicenost kot rjava #eeddcd / #f7ece2 in modra #dce8f5 / #ebf2f9): izbrana #d5eadf + obroba #3d7a5c,
         ostale #e9f4ee + obroba #b3d4c2. En sam atribut (Boja, 7 barv originala, nijanse iz trgovine originala) -> $gck_single_color
         + spustni seznam z barvnim vzorcem (orto_alt_dropdowns); cvjetna vzorca kot gradient (kot vzorca originala). Izbornik boje
         cita nijanso s probnega elementa IZVAN #bundle-selector, zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-mint-zelena                         { background: #8bb79f !important; }
      .swatch-circle.color-njezno-ruzicasta                    { background: #edbcd9 !important; }
      .swatch-circle.color-svijetloljubicasta                  { background: #d6bae3 !important; }
      .swatch-circle.color-tamnoplava                          { background: #2c3a72 !important; }
      .swatch-circle.color-crna                                { background: #1f1f1f !important; }
      .swatch-circle.color-zelena-cvjetna                      { background: linear-gradient(135deg, #9aa886 50%, #b7c3ab 50%) !important; background-color: #9aa886 !important; }
      .swatch-circle.color-plava-cvjetna                       { background: linear-gradient(135deg, #88aec6 50%, #b0cad8 50%) !important; background-color: #88aec6 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #b3d4c2 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #3d7a5c !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-mint-zelena        { background: #8bb79f !important; }
      #bundle-selector .swatch-circle.color-njezno-ruzicasta   { background: #edbcd9 !important; }
      #bundle-selector .swatch-circle.color-svijetloljubicasta { background: #d6bae3 !important; }
      #bundle-selector .swatch-circle.color-tamnoplava         { background: #2c3a72 !important; }
      #bundle-selector .swatch-circle.color-crna               { background: #1f1f1f !important; }
      #bundle-selector .swatch-circle.color-zelena-cvjetna     { background: linear-gradient(135deg, #9aa886 50%, #b7c3ab 50%) !important; background-color: #9aa886 !important; }
      #bundle-selector .swatch-circle.color-plava-cvjetna      { background: linear-gradient(135deg, #88aec6 50%, #b0cad8 50%) !important; background-color: #88aec6 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #b3d4c2 !important; background: #e9f4ee !important; border-radius: 9px !important;
          box-shadow: 0 1px 2px rgba(20,50,35,.10), 0 2px 6px 2px rgba(20,50,35,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #3d7a5c !important; background: #d5eadf !important; }
      #bundle-selector .bundle-option-title { color: #1f2e27 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #3d7a5c !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #3d7a5c !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #b3d4c2 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #3d7a5c !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #6c7d74 !important; }
      #bundle-selector .gck-offer-sub { color: #6c7d74 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #3d7a5c !important; color: #1f2e27 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-bottlesling' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS BottleSling: kartice ponud barvne in zaobljene v olivno zeleni paleti (karirana zelena torbica; mocnejsi odtenki
         po vzoru rjave #eeddcd/#f7ece2: izbrana #e1e8d2 + obroba #5e6b48, ostale #eef2e5 + obroba #c8d2b4). En sam atribut
         (Boja, 15 barv originala) -> $gck_single_color + spustni seznam z barvnim vzorcem (orto_alt_dropdowns); karirani in
         leopard vzorci kot gradient (kot vzorci originala). Izbornik boje cita nijanso s probnega elementa IZVAN #bundle-selector,
         zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-karirana-zelena                    { background: conic-gradient(from 90deg, #6f7860 25%, #ffffff 0 50%, #6f7860 0 75%, #ffffff 0) !important; background-color: #6f7860 !important; }
      .swatch-circle.color-karirana-kaki                      { background: conic-gradient(from 90deg, #8ba5a9 25%, #9a503d 0 50%, #e44e2b 0 75%, #fcefef 0) !important; background-color: #9a503d !important; }
      .swatch-circle.color-karirana-bez                       { background: conic-gradient(from 90deg, #e6dccb 25%, #ffffff 0 50%, #e6dccb 0 75%, #ffffff 0) !important; background-color: #f1eade !important; }
      .swatch-circle.color-karirana-sivo-crna                 { background: conic-gradient(from 90deg, #151716 25%, #6a7587 0 50%, #151716 0 75%, #6a7587 0) !important; background-color: #151716 !important; }
      .swatch-circle.color-karirana-crna                      { background: conic-gradient(from 90deg, #1f1f1f 25%, #ffffff 0 50%, #1f1f1f 0 75%, #ffffff 0) !important; background-color: #1f1f1f !important; }
      .swatch-circle.color-crna                               { background: #1f1f1f !important; }
      .swatch-circle.color-smeda                              { background: #6b4f42 !important; }
      .swatch-circle.color-maslinasta                         { background: #445441 !important; }
      .swatch-circle.color-mint                               { background: #a7bdba !important; }
      .swatch-circle.color-bez                                { background: #f1eade !important; }
      .swatch-circle.color-njezno-roza                        { background: #f7e3ec !important; }
      .swatch-circle.color-zarko-roza                         { background: #fb67aa !important; }
      .swatch-circle.color-svijetloljubicasta                 { background: #d6bae3 !important; }
      .swatch-circle.color-leopard-pastelni                   { background: linear-gradient(135deg, #fa98c0 50%, #8ec7f6 50%) !important; background-color: #fa98c0 !important; }
      .swatch-circle.color-leopard-oniks                      { background: linear-gradient(135deg, #4c4e5a 50%, #000000 50%) !important; background-color: #4c4e5a !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #c8d2b4 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #5e6b48 !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-karirana-zelena   { background: conic-gradient(from 90deg, #6f7860 25%, #ffffff 0 50%, #6f7860 0 75%, #ffffff 0) !important; background-color: #6f7860 !important; }
      #bundle-selector .swatch-circle.color-karirana-kaki     { background: conic-gradient(from 90deg, #8ba5a9 25%, #9a503d 0 50%, #e44e2b 0 75%, #fcefef 0) !important; background-color: #9a503d !important; }
      #bundle-selector .swatch-circle.color-karirana-bez      { background: conic-gradient(from 90deg, #e6dccb 25%, #ffffff 0 50%, #e6dccb 0 75%, #ffffff 0) !important; background-color: #f1eade !important; }
      #bundle-selector .swatch-circle.color-karirana-sivo-crna { background: conic-gradient(from 90deg, #151716 25%, #6a7587 0 50%, #151716 0 75%, #6a7587 0) !important; background-color: #151716 !important; }
      #bundle-selector .swatch-circle.color-karirana-crna     { background: conic-gradient(from 90deg, #1f1f1f 25%, #ffffff 0 50%, #1f1f1f 0 75%, #ffffff 0) !important; background-color: #1f1f1f !important; }
      #bundle-selector .swatch-circle.color-crna              { background: #1f1f1f !important; }
      #bundle-selector .swatch-circle.color-smeda             { background: #6b4f42 !important; }
      #bundle-selector .swatch-circle.color-maslinasta        { background: #445441 !important; }
      #bundle-selector .swatch-circle.color-mint              { background: #a7bdba !important; }
      #bundle-selector .swatch-circle.color-bez               { background: #f1eade !important; }
      #bundle-selector .swatch-circle.color-njezno-roza       { background: #f7e3ec !important; }
      #bundle-selector .swatch-circle.color-zarko-roza        { background: #fb67aa !important; }
      #bundle-selector .swatch-circle.color-svijetloljubicasta { background: #d6bae3 !important; }
      #bundle-selector .swatch-circle.color-leopard-pastelni  { background: linear-gradient(135deg, #fa98c0 50%, #8ec7f6 50%) !important; background-color: #fa98c0 !important; }
      #bundle-selector .swatch-circle.color-leopard-oniks     { background: linear-gradient(135deg, #4c4e5a 50%, #000000 50%) !important; background-color: #4c4e5a !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #c8d2b4 !important; background: #eef2e5 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(25,35,15,.10), 0 2px 6px 2px rgba(25,35,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #5e6b48 !important; background: #e1e8d2 !important; }
      #bundle-selector .bundle-option-title { color: #1f2618 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #5e6b48 !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #5e6b48 !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #c8d2b4 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #5e6b48 !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #6f7766 !important; }
      #bundle-selector .gck-offer-sub { color: #6f7766 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #5e6b48 !important; color: #1f2618 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-fleeceshawl' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS FleeceShawl: kartice ponud barvne in zaobljene v topli rjavi paleti (karamel/bez flis; mocnejsi odtenki:
         izbrana #eeddcd + obroba #a9683f, ostale #f7ece2 + obroba #dcc3ad). En sam atribut (Boja, 11 barv originala)
         -> $gck_single_color + spustni seznam z barvnim vzorcem (orto_alt_dropdowns). Izbornik boje cita nijanso s
         probnega elementa IZVAN #bundle-selector, zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-svijetlosiva { background: #a9a9a7 !important; }
      .swatch-circle.color-bez          { background: #e6dccb !important; }
      .swatch-circle.color-karamel      { background: #a86f3c !important; }
      .swatch-circle.color-kaki         { background: #8e7c68 !important; }
      .swatch-circle.color-tamnosiva    { background: #4b4b4e !important; }
      .swatch-circle.color-bordo        { background: #6d1f28 !important; }
      .swatch-circle.color-tamnozelena  { background: #1f4a34 !important; }
      .swatch-circle.color-crna         { background: #1d1d1f !important; }
      .swatch-circle.color-ljubicasta   { background: #5b3552 !important; }
      .swatch-circle.color-tamnoplava   { background: #1f2b47 !important; }
      .swatch-circle.color-bijela       { background: #f3f2ee !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #dcc3ad !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-svijetlosiva { background: #a9a9a7 !important; }
      #bundle-selector .swatch-circle.color-bez          { background: #e6dccb !important; }
      #bundle-selector .swatch-circle.color-karamel      { background: #a86f3c !important; }
      #bundle-selector .swatch-circle.color-kaki         { background: #8e7c68 !important; }
      #bundle-selector .swatch-circle.color-tamnosiva    { background: #4b4b4e !important; }
      #bundle-selector .swatch-circle.color-bordo        { background: #6d1f28 !important; }
      #bundle-selector .swatch-circle.color-tamnozelena  { background: #1f4a34 !important; }
      #bundle-selector .swatch-circle.color-crna         { background: #1d1d1f !important; }
      #bundle-selector .swatch-circle.color-ljubicasta   { background: #5b3552 !important; }
      #bundle-selector .swatch-circle.color-tamnoplava   { background: #1f2b47 !important; }
      #bundle-selector .swatch-circle.color-bijela       { background: #f3f2ee !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-travelpillow' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS TravelPillow: kartice ponud barvne in zaobljene v privzeti topli rjavi paleti NORIKS (mocnejsi odtenki:
         izbrana #eeddcd + obroba #a9683f, ostale #f7ece2 + obroba #dcc3ad). En sam atribut (Boja, 7 barv) -> krogci
         v barvah originala (pri dvobarvnih modelih barva notranjosti). Izbornik boje cita nijansu s probnog elementa
         IZVAN #bundle-selector, zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-crna          { background: #3d3d40 !important; }
      .swatch-circle.color-narancasta    { background: #f0680f !important; }
      .swatch-circle.color-ruzicasta     { background: #eab9bb !important; }
      .swatch-circle.color-zelena        { background: #7cc31f !important; }
      .swatch-circle.color-crvena        { background: #c97f80 !important; }
      .swatch-circle.color-plava         { background: #2f7fd8 !important; }
      .swatch-circle.color-siva          { background: #b7b7ba !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #dcc3ad !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-crna          { background: #3d3d40 !important; }
      #bundle-selector .swatch-circle.color-narancasta    { background: #f0680f !important; }
      #bundle-selector .swatch-circle.color-ruzicasta     { background: #eab9bb !important; }
      #bundle-selector .swatch-circle.color-zelena        { background: #7cc31f !important; }
      #bundle-selector .swatch-circle.color-crvena        { background: #c97f80 !important; }
      #bundle-selector .swatch-circle.color-plava         { background: #2f7fd8 !important; }
      #bundle-selector .swatch-circle.color-siva          { background: #b7b7ba !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-kidspillow' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS KidsPillow: kartice ponud barvne in zaobljene v modri paleti po originalu (bel jastuk z modro obrobo, temno modra
         trgovina; mocnejsi odtenki: izbrana #dce8f5 + obroba #1f568e, ostale #ebf2f9 + obroba #b9cde3). En izbirnik Velicina
         po dobi djeteta (1-3 / 3-8 / 8-18 godina kot Child's Age originala, $gck_single_size + tablica velicin), ena cena za vse. */
      #bundle-selector .bundle-option {
          border: 2px solid #b9cde3 !important; background: #ebf2f9 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(15,35,60,.10), 0 2px 6px 2px rgba(15,35,60,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #1f568e !important; background: #dce8f5 !important; }
      #bundle-selector .bundle-option-title { color: #17263a !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #1f568e !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #1f568e !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #b9cde3 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #1f568e !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #6b7c90 !important; }
      #bundle-selector .gck-offer-sub { color: #6b7c90 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #1f568e !important; color: #17263a !important; background-color: #fff !important; }
      .gck-size-link { color: #1f568e !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-mattresstopper' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS MattressTopper: kartice ponud barvne in zaobljene v privzeti topli rjavi paleti NORIKS (bel/krem nadmadrac;
         mocnejsi odtenki: izbrana #eeddcd + obroba #a9683f, ostale #f7ece2 + obroba #dcc3ad). En izbirnik Velicina
         (5 velicin 90 x 190 … 198 x 203 cm, $gck_single_size + tablica velicin) s ceno po velicini (gck_size_prices). */
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; background-color: #fff !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-silkboxers' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS SilkBoxers: kartice ponud barvne in zaobljene v modri paleti po barvi izdelka (tamnoplave bokserice;
         mocni odtenki: izbrana #dce8f5 + obroba #1f568e, ostale #ebf2f9 + obroba #b9cde3).
         Ena barva (tamnoplava, brez izbirnika) + en izbirnik velicine M–3XL ($gck_single_size + tablica velicin). */
      #bundle-selector .bundle-option {
          border: 2px solid #b9cde3 !important; background: #ebf2f9 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(15,30,50,.10), 0 2px 6px 2px rgba(15,30,50,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #1f568e !important; background: #dce8f5 !important; }
      #bundle-selector .bundle-option-title { color: #1c2430 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #1f568e !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #1f568e !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #b9cde3 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #1f568e !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #6b7686 !important; }
      #bundle-selector .gck-offer-sub { color: #6b7686 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #1f568e !important; color: #1c2430 !important; }
      .gck-size-link { color: #1f568e !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-modalsweatshirt' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS ModalSweatshirt: kartice ponud barvne in zaobljene v modri paleti po barvi izdelka (mocni odtenki:
         izbrana #dce8f5 + obroba #1f568e, ostale #ebf2f9 + obroba #b9cde3). Boja (4 barve, krogci v odtenkih originala)
         + Velicina (S–3XL). Izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-sivoplava     { background: #5d8bb8 !important; }
      .swatch-circle.color-bijela        { background: #f4f3ef !important; }
      .swatch-circle.color-crna          { background: #141518 !important; }
      .swatch-circle.color-tamnoplava    { background: #1d2a5a !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #b9cde3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #1f568e !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-sivoplava     { background: #5d8bb8 !important; }
      #bundle-selector .swatch-circle.color-bijela        { background: #f4f3ef !important; }
      #bundle-selector .swatch-circle.color-crna          { background: #141518 !important; }
      #bundle-selector .swatch-circle.color-tamnoplava    { background: #1d2a5a !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #b9cde3 !important; background: #ebf2f9 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(15,30,50,.10), 0 2px 6px 2px rgba(15,30,50,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #1f568e !important; background: #dce8f5 !important; }
      #bundle-selector .bundle-option-title { color: #1c2430 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #1f568e !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #1f568e !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #b9cde3 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #1f568e !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #6b7686 !important; }
      #bundle-selector .gck-offer-sub { color: #6b7686 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #1f568e !important; color: #1c2430 !important; }
      .gck-size-link { color: #1f568e !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-techtee' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS TechTee: kartice ponud barvne in zaobljene v privzeti topli rjavi paleti NORIKS (mocnejsi odtenki:
         izbrana #eeddcd + obroba #a9683f, ostale #f7ece2 + obroba #dcc3ad). Boja (8 barv, krogci v odtenkih originala)
         + Velicina (S–4XL). Izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-crna          { background: #101419 !important; }
      .swatch-circle.color-bijela        { background: #f2f2f2 !important; }
      .swatch-circle.color-tamnoplava    { background: #16335f !important; }
      .swatch-circle.color-kaki          { background: #5b6133 !important; }
      .swatch-circle.color-nebeskoplava  { background: #a0b0c8 !important; }
      .swatch-circle.color-siva          { background: #a0a098 !important; }
      .swatch-circle.color-lososova      { background: #eaa690 !important; }
      .swatch-circle.color-tirkizna      { background: #c0d0d0 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #dcc3ad !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-crna          { background: #101419 !important; }
      #bundle-selector .swatch-circle.color-bijela        { background: #f2f2f2 !important; }
      #bundle-selector .swatch-circle.color-tamnoplava    { background: #16335f !important; }
      #bundle-selector .swatch-circle.color-kaki          { background: #5b6133 !important; }
      #bundle-selector .swatch-circle.color-nebeskoplava  { background: #a0b0c8 !important; }
      #bundle-selector .swatch-circle.color-siva          { background: #a0a098 !important; }
      #bundle-selector .swatch-circle.color-lososova      { background: #eaa690 !important; }
      #bundle-selector .swatch-circle.color-tirkizna      { background: #c0d0d0 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-minimizerbra' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS MinimizerBra: kartice ponud barvne in zaobljene v privzeti topli rjavi paleti NORIKS (mocnejsi odtenki:
         izbrana #eeddcd + obroba #a9683f, ostale #f7ece2 + obroba #dcc3ad). Boja (4 barve originala, nijanse vzete s slik)
         + Velicina (74 velicin 70C–115G) kot spustna seznama (orto_alt_dropdowns), nijansa boje v polju. Izbornik boje cita
         nijanso s probnega elementa IZVAN #bundle-selector, zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-bez       { background: #d8b896 !important; }
      .swatch-circle.color-crna      { background: #1f1f21 !important; }
      .swatch-circle.color-bijela    { background: #f4f2ee !important; }
      .swatch-circle.color-boja-kave { background: #a9825f !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #dcc3ad !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-bez       { background: #d8b896 !important; }
      #bundle-selector .swatch-circle.color-crna      { background: #1f1f21 !important; }
      #bundle-selector .swatch-circle.color-bijela    { background: #f4f2ee !important; }
      #bundle-selector .swatch-circle.color-boja-kave { background: #a9825f !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-cashmeresweater' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS CashmereSweater: kartice ponud barvne in zaobljene v privzeti topli rjavi paleti NORIKS (mocnejsi odtenki:
         izbrana #eeddcd + obroba #a9683f, ostale #f7ece2 + obroba #dcc3ad). En sam izbirnik (Boja, 14 barv originala, nijanse
         vzete s slik) -> $gck_single_color + spustni seznam z barvnim vzorcem (orto_alt_dropdowns); Velicina ima eno moznost
         (M) in nima izbirnika, tablica velicin ostane ($gck_size_link_force). Izbornik boje cita nijanso s probnega elementa
         IZVAN #bundle-selector, zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-sivosmeda         { background: #7b6e63 !important; }
      .swatch-circle.color-cokoladno-smeda   { background: #3e2a22 !important; }
      .swatch-circle.color-bijela            { background: #efe9df !important; }
      .swatch-circle.color-svijetlosiva      { background: #b5b6b8 !important; }
      .swatch-circle.color-tamnosiva         { background: #4e5051 !important; }
      .swatch-circle.color-crna              { background: #1d1d1f !important; }
      .swatch-circle.color-njezno-ruzicasta  { background: #e6c3dc !important; }
      .swatch-circle.color-ljubicasto-crvena { background: #b0306f !important; }
      .swatch-circle.color-ljubicasta        { background: #8f7bbf !important; }
      .swatch-circle.color-plava             { background: #6f9fe0 !important; }
      .swatch-circle.color-sivoplava         { background: #4a5670 !important; }
      .swatch-circle.color-borovo-zelena     { background: #4f5a2e !important; }
      .swatch-circle.color-crvena            { background: #c8102e !important; }
      .swatch-circle.color-bordo             { background: #5a2240 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #dcc3ad !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-sivosmeda         { background: #7b6e63 !important; }
      #bundle-selector .swatch-circle.color-cokoladno-smeda   { background: #3e2a22 !important; }
      #bundle-selector .swatch-circle.color-bijela            { background: #efe9df !important; }
      #bundle-selector .swatch-circle.color-svijetlosiva      { background: #b5b6b8 !important; }
      #bundle-selector .swatch-circle.color-tamnosiva         { background: #4e5051 !important; }
      #bundle-selector .swatch-circle.color-crna              { background: #1d1d1f !important; }
      #bundle-selector .swatch-circle.color-njezno-ruzicasta  { background: #e6c3dc !important; }
      #bundle-selector .swatch-circle.color-ljubicasto-crvena { background: #b0306f !important; }
      #bundle-selector .swatch-circle.color-ljubicasta        { background: #8f7bbf !important; }
      #bundle-selector .swatch-circle.color-plava             { background: #6f9fe0 !important; }
      #bundle-selector .swatch-circle.color-sivoplava         { background: #4a5670 !important; }
      #bundle-selector .swatch-circle.color-borovo-zelena     { background: #4f5a2e !important; }
      #bundle-selector .swatch-circle.color-crvena            { background: #c8102e !important; }
      #bundle-selector .swatch-circle.color-bordo             { background: #5a2240 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-nursingbra' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS NursingBra: kartice ponud barvne in zaobljene v privzeti topli rjavi paleti NORIKS (mocnejsi odtenki:
         izbrana #eeddcd + obroba #a9683f, ostale #f7ece2 + obroba #dcc3ad). Boja (7 barv originala, nijanse vzete s slik)
         + Velicina (S–4XL) kot spustna seznama (orto_alt_dropdowns), nijansa boje v polju; cena po barvi (gck_size_prices,
         bez cipka drazja kot Nude Lace originala). Izbornik boje cita nijanso s probnega elementa IZVAN #bundle-selector,
         zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-crna        { background: #1f1f21 !important; }
      .swatch-circle.color-bez         { background: #e2c2a6 !important; }
      .swatch-circle.color-zelena      { background: #7f8b69 !important; }
      .swatch-circle.color-sivo-smeda  { background: #8a7366 !important; }
      .swatch-circle.color-ruzicasta   { background: #eac6c6 !important; }
      .swatch-circle.color-bijela      { background: #f4f1ec !important; }
      .swatch-circle.color-bez-cipka   { background: #ead2bf !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #dcc3ad !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-crna        { background: #1f1f21 !important; }
      #bundle-selector .swatch-circle.color-bez         { background: #e2c2a6 !important; }
      #bundle-selector .swatch-circle.color-zelena      { background: #7f8b69 !important; }
      #bundle-selector .swatch-circle.color-sivo-smeda  { background: #8a7366 !important; }
      #bundle-selector .swatch-circle.color-ruzicasta   { background: #eac6c6 !important; }
      #bundle-selector .swatch-circle.color-bijela      { background: #f4f1ec !important; }
      #bundle-selector .swatch-circle.color-bez-cipka   { background: #ead2bf !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-dogbed' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS DogBed: kartice ponud barvne in zaobljene v privzeti topli rjavi paleti NORIKS (mocnejsi odtenki:
         izbrana #eeddcd + obroba #a9683f, ostale #f7ece2 + obroba #dcc3ad). Boja (8 barv, nijanse vzorcene s fotografij
         originala) + Velicina (M / L / XL / 2XL) kot spustna seznama (orto_alt_dropdowns, kot izbirnik Kaching na originalu);
         cena po velikosti (gck_size_prices). Izbornik boje cita nijanso s probnega elementa IZVAN #bundle-selector,
         zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-bez         { background: #c3a589 !important; }
      .swatch-circle.color-tamnosiva   { background: #57504c !important; }
      .swatch-circle.color-bijela      { background: #eae1d3 !important; }
      .swatch-circle.color-ruzicasta   { background: #ddbdc1 !important; }
      .swatch-circle.color-plava       { background: #8ea4bb !important; }
      .swatch-circle.color-tamnozelena { background: #0b3d26 !important; }
      .swatch-circle.color-tamnosmeda  { background: #433021 !important; }
      .swatch-circle.color-smeda       { background: #ab7952 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #dcc3ad !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-bez         { background: #c3a589 !important; }
      #bundle-selector .swatch-circle.color-tamnosiva   { background: #57504c !important; }
      #bundle-selector .swatch-circle.color-bijela      { background: #eae1d3 !important; }
      #bundle-selector .swatch-circle.color-ruzicasta   { background: #ddbdc1 !important; }
      #bundle-selector .swatch-circle.color-plava       { background: #8ea4bb !important; }
      #bundle-selector .swatch-circle.color-tamnozelena { background: #0b3d26 !important; }
      #bundle-selector .swatch-circle.color-tamnosmeda  { background: #433021 !important; }
      #bundle-selector .swatch-circle.color-smeda       { background: #ab7952 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-slingbag' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS SlingBag: kartice ponud barvne in zaobljene v privzeti topli rjavi paleti NORIKS (mocnejsi odtenki:
         izbrana #eeddcd + obroba #a9683f, ostale #f7ece2 + obroba #dcc3ad). Boja (4 barve, nijanse iz swatchev originala
         Kaching: Olive Green #72866f, Natural Beige #f4e4b4, Blaze Orange #fd8617) + Velicina (Mini / Regular / Max) kot
         spustna seznama (orto_alt_dropdowns, kot colorDropdown na originalu); cena po velikosti (gck_size_prices, Max drazji).
         Izbornik boje cita nijanso s probnega elementa IZVAN #bundle-selector, zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-crna              { background: #1c1c1e !important; }
      .swatch-circle.color-maslinasto-zelena { background: #72866f !important; }
      .swatch-circle.color-prirodna-bez      { background: #f4e4b4 !important; }
      .swatch-circle.color-jarko-narancasta  { background: #fd8617 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #dcc3ad !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-crna              { background: #1c1c1e !important; }
      #bundle-selector .swatch-circle.color-maslinasto-zelena { background: #72866f !important; }
      #bundle-selector .swatch-circle.color-prirodna-bez      { background: #f4e4b4 !important; }
      #bundle-selector .swatch-circle.color-jarko-narancasta  { background: #fd8617 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-plushblanket' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS PlushBlanket: kartice ponud barvne in zaobljene v modri paleti (privzeta barva originala Navy; mocnejsi odtenki
         po navodilu: izbrana #dce8f5 + obroba #1f568e, ostale #ebf2f9 + obroba #b9cde3). Boja (17 barv in vzorcev originala,
         ki so na zalogi v vseh velikostih + privzeta Navy; tigrasti vzorci kot dvobarvni krogci) + Velicina (Srednja / Velika /
         XL / Mega) kot spustna seznama (orto_alt_dropdowns), nijansa boje v polju; cena po velikosti (gck_size_prices).
         Izbornik boje cita nijanso s probnega elementa IZVAN #bundle-selector, zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-tamnoplava       { background: #2a2d69 !important; }
      .swatch-circle.color-svijetlosiva     { background: #cacaca !important; }
      .swatch-circle.color-ruzicasti-vrtlog { background: linear-gradient(135deg, #f9c9e6 0 50%, #ef6fb8 50% 100%) !important; }
      .swatch-circle.color-ljubicasti-tigar { background: linear-gradient(135deg, #e7b8d6 0 50%, #6a2457 50% 100%) !important; }
      .swatch-circle.color-sivi-tigar       { background: linear-gradient(135deg, #ece6df 0 50%, #2b2b2b 50% 100%) !important; }
      .swatch-circle.color-bjelokosni-tigar { background: linear-gradient(135deg, #e9cf9f 0 50%, #1f1b17 50% 100%) !important; }
      .swatch-circle.color-plavi-tigar      { background: linear-gradient(135deg, #c9dcef 0 50%, #22406f 50% 100%) !important; }
      .swatch-circle.color-maslinasti-tigar { background: linear-gradient(135deg, #b7ab7c 0 50%, #1f1d14 50% 100%) !important; }
      .swatch-circle.color-bengalski-tigar  { background: linear-gradient(135deg, #d5944a 0 50%, #2a1f17 50% 100%) !important; }
      .swatch-circle.color-jarko-ruzicasta  { background: #f2357a !important; }
      .swatch-circle.color-plavi-val        { background: linear-gradient(135deg, #e8f3fb 0 50%, #7fbde8 50% 100%) !important; }
      .swatch-circle.color-lavanda          { background: #a9a6e0 !important; }
      .swatch-circle.color-ruzicasti-kvarc  { background: linear-gradient(135deg, #fde3e7 0 50%, #f19aa8 50% 100%) !important; }
      .swatch-circle.color-plava            { background: #5b83d6 !important; }
      .swatch-circle.color-bordo            { background: #7b0d16 !important; }
      .swatch-circle.color-mentol           { background: #88c1b4 !important; }
      .swatch-circle.color-ciklama          { background: #c4369a !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #b9cde3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #1f568e !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-tamnoplava       { background: #2a2d69 !important; }
      #bundle-selector .swatch-circle.color-svijetlosiva     { background: #cacaca !important; }
      #bundle-selector .swatch-circle.color-ruzicasti-vrtlog { background: linear-gradient(135deg, #f9c9e6 0 50%, #ef6fb8 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-ljubicasti-tigar { background: linear-gradient(135deg, #e7b8d6 0 50%, #6a2457 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-sivi-tigar       { background: linear-gradient(135deg, #ece6df 0 50%, #2b2b2b 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-bjelokosni-tigar { background: linear-gradient(135deg, #e9cf9f 0 50%, #1f1b17 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-plavi-tigar      { background: linear-gradient(135deg, #c9dcef 0 50%, #22406f 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-maslinasti-tigar { background: linear-gradient(135deg, #b7ab7c 0 50%, #1f1d14 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-bengalski-tigar  { background: linear-gradient(135deg, #d5944a 0 50%, #2a1f17 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-jarko-ruzicasta  { background: #f2357a !important; }
      #bundle-selector .swatch-circle.color-plavi-val        { background: linear-gradient(135deg, #e8f3fb 0 50%, #7fbde8 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-lavanda          { background: #a9a6e0 !important; }
      #bundle-selector .swatch-circle.color-ruzicasti-kvarc  { background: linear-gradient(135deg, #fde3e7 0 50%, #f19aa8 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-plava            { background: #5b83d6 !important; }
      #bundle-selector .swatch-circle.color-bordo            { background: #7b0d16 !important; }
      #bundle-selector .swatch-circle.color-mentol           { background: #88c1b4 !important; }
      #bundle-selector .swatch-circle.color-ciklama          { background: #c4369a !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #b9cde3 !important; background: #ebf2f9 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(15,35,60,.10), 0 2px 6px 2px rgba(15,35,60,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #1f568e !important; background: #dce8f5 !important; }
      #bundle-selector .bundle-option-title { color: #1b2233 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #1f568e !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #1f568e !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #b9cde3 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #1f568e !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #5a6275 !important; }
      #bundle-selector .gck-offer-sub { color: #5a6275 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #1f568e !important; color: #1c2430 !important; }
      .gck-size-link { color: #1f568e !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-bathmat' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS BathMat: kartice ponud barvne in zaobljene v modri paleti (voda / kupaonica; mocnejsi odtenki po navodilu:
         izbrana #dce8f5 + obroba #1f568e, ostale #ebf2f9 + obroba #b9cde3). Boja (Antracit / Svijetloplava / Svijetlosiva /
         Sumsko zelena / Bez = Charcoal / Light Blue / Light Gray / Forest Green / Tan originala, nijanse vzorcene s fotografij:
         rob + sredina tepiha) kot krogci + Velicina (40 x 60 / 50 x 80 cm) kot spustni seznam; cena po velikosti
         (gck_size_prices). Izbornik boje cita nijanso s probnega elementa IZVAN #bundle-selector, zato ista pravila morajo
         obstajati tudi brez predpone. */
      .swatch-circle.color-antracit      { background: linear-gradient(135deg, #717171 0 50%, #4b4b4b 50% 100%) !important; }
      .swatch-circle.color-svijetloplava { background: linear-gradient(135deg, #a9b2bf 0 50%, #60636d 50% 100%) !important; }
      .swatch-circle.color-svijetlosiva  { background: linear-gradient(135deg, #c3c5c9 0 50%, #727476 50% 100%) !important; }
      .swatch-circle.color-sumsko-zelena { background: linear-gradient(135deg, #8b9889 0 50%, #5f655e 50% 100%) !important; }
      .swatch-circle.color-bez           { background: linear-gradient(135deg, #d9c29a 0 50%, #928268 50% 100%) !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #b9cde3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #1f568e !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-antracit      { background: linear-gradient(135deg, #717171 0 50%, #4b4b4b 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-svijetloplava { background: linear-gradient(135deg, #a9b2bf 0 50%, #60636d 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-svijetlosiva  { background: linear-gradient(135deg, #c3c5c9 0 50%, #727476 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-sumsko-zelena { background: linear-gradient(135deg, #8b9889 0 50%, #5f655e 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-bez           { background: linear-gradient(135deg, #d9c29a 0 50%, #928268 50% 100%) !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #b9cde3 !important; background: #ebf2f9 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(15,35,60,.10), 0 2px 6px 2px rgba(15,35,60,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #1f568e !important; background: #dce8f5 !important; }
      #bundle-selector .bundle-option-title { color: #1b2233 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #1f568e !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #1f568e !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #b9cde3 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #1f568e !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #5a6275 !important; }
      #bundle-selector .gck-offer-sub { color: #5a6275 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #1f568e !important; color: #1c2430 !important; }
      .gck-size-link { color: #1f568e !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-travelbag' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS TravelBag: kartice ponud barvne in zaobljene v privzeti topli rjavi paleti NORIKS (mocnejsi odtenki:
         izbrana #eeddcd + obroba #a9683f, ostale #f7ece2 + obroba #dcc3ad). Boja (Ruzicasta / Crna / Bijela = Rose / Charcoal /
         Snow originala, nijanse vzorcene s fotografij izdelka; bijela s smedimi rocaji) + Velicina = model (Classic / Roller)
         kot spustna seznama (orto_alt_dropdowns); cena po modelu (gck_size_prices, Roller drazji kot na originalu).
         Izbornik boje cita nijanso s probnega elementa IZVAN #bundle-selector, zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-ruzicasta { background: #f0a99c !important; }
      .swatch-circle.color-crna      { background: #2b2829 !important; }
      .swatch-circle.color-bijela    { background: linear-gradient(135deg, #f1e7dc 0 58%, #b5532f 58% 100%) !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #dcc3ad !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-ruzicasta { background: #f0a99c !important; }
      #bundle-selector .swatch-circle.color-crna      { background: #2b2829 !important; }
      #bundle-selector .swatch-circle.color-bijela    { background: linear-gradient(135deg, #f1e7dc 0 58%, #b5532f 58% 100%) !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-antitheftbag' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS AntiTheftBag: kartice ponud barvne in zaobljene v privzeti topli rjavi paleti NORIKS (mocnejsi odtenki:
         izbrana #eeddcd + obroba #a9683f, ostale #f7ece2 + obroba #dcc3ad). En sam atribut (Boja, 6 barv originala,
         nijanse iz swatchev originala: Dark Sienn #7c3721, Galaxy Black #2a2a2a, Blue #414b6c, Grey #4e494a,
         Burgundy #5b232a, Red #83242b) -> $gck_single_color, krogci kot na originalu. Izbornik boje cita nijanso s
         probnega elementa IZVAN #bundle-selector, zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-smeda  { background: #7c3721 !important; }
      .swatch-circle.color-crna   { background: #2a2a2a !important; }
      .swatch-circle.color-plava  { background: #414b6c !important; }
      .swatch-circle.color-siva   { background: #4e494a !important; }
      .swatch-circle.color-bordo  { background: #5b232a !important; }
      .swatch-circle.color-crvena { background: #83242b !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #dcc3ad !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-smeda  { background: #7c3721 !important; }
      #bundle-selector .swatch-circle.color-crna   { background: #2a2a2a !important; }
      #bundle-selector .swatch-circle.color-plava  { background: #414b6c !important; }
      #bundle-selector .swatch-circle.color-siva   { background: #4e494a !important; }
      #bundle-selector .swatch-circle.color-bordo  { background: #5b232a !important; }
      #bundle-selector .swatch-circle.color-crvena { background: #83242b !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select { border-color: #a9683f !important; color: #231d19 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-comfortjeans' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS ComfortJeans: kartice ponud barvne in zaobljene v modri paleti trapera (mocnejsi odtenki po navodilu:
         izbrana #dce8f5 + obroba #1f568e, ostale #ebf2f9 + obroba #b9cde3). Boja (7 barv originala, nijanse vzorcene s
         fotografij) + Velicina (XXS–XXL) + Duljina (L26–L36, tretji izbornik $gck_extra_select) kot spustni seznami
         (orto_alt_dropdowns), nijansa boje v polju. Izbornik boje cita nijanso s probnega elementa IZVAN #bundle-selector,
         zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-tamnoplava    { background: #1d2b45 !important; }
      .swatch-circle.color-srednje-plava { background: #2d5480 !important; }
      .swatch-circle.color-vintage-plava { background: #4a7399 !important; }
      .swatch-circle.color-crna          { background: #18181a !important; }
      .swatch-circle.color-svijetloplava { background: #86a6c0 !important; }
      .swatch-circle.color-isprana-crna  { background: #3a3b3f !important; }
      .swatch-circle.color-prljavobijela { background: #ebe7da !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #b9cde3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #1f568e !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-tamnoplava    { background: #1d2b45 !important; }
      #bundle-selector .swatch-circle.color-srednje-plava { background: #2d5480 !important; }
      #bundle-selector .swatch-circle.color-vintage-plava { background: #4a7399 !important; }
      #bundle-selector .swatch-circle.color-crna          { background: #18181a !important; }
      #bundle-selector .swatch-circle.color-svijetloplava { background: #86a6c0 !important; }
      #bundle-selector .swatch-circle.color-isprana-crna  { background: #3a3b3f !important; }
      #bundle-selector .swatch-circle.color-prljavobijela { background: #ebe7da !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #b9cde3 !important; background: #ebf2f9 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(15,35,60,.10), 0 2px 6px 2px rgba(15,35,60,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #1f568e !important; background: #dce8f5 !important; }
      #bundle-selector .bundle-option-title { color: #1b2233 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #1f568e !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #1f568e !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #b9cde3 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #1f568e !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #5a6275 !important; }
      #bundle-selector .gck-offer-sub { color: #5a6275 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #1f568e !important; color: #1c2430 !important; }
      #bundle-selector .bundle-pair .bundle-attr-row { flex-wrap: wrap !important; }
      #bundle-selector .bundle-pair .gck-dd-extra { min-width: 150px !important; }
      @media (max-width: 560px) {
        #bundle-selector .bundle-pair .gck-dd-extra { min-width: 0 !important; }
      }
      .gck-size-link { color: #1f568e !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-hoodiedress' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS HoodieDress: kartice ponud barvne in zaobljene v privzeti topli rjavi paleti NORIKS (mocnejsi odtenki:
         izbrana #eeddcd + obroba #a9683f, ostale #f7ece2 + obroba #dcc3ad). Boja (13 barv originala, nijanse vzete s slik)
         + Velicina (S–3XL) kot spustna seznama (orto_alt_dropdowns), nijansa boje v polju. Izbornik boje cita nijanso s
         probnega elementa IZVAN #bundle-selector, zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-crna                              { background: #26272a !important; }
      .swatch-circle.color-zelena                            { background: #404d44 !important; }
      .swatch-circle.color-tamnoplava                        { background: #1b2d52 !important; }
      .swatch-circle.color-kadulja-zelena                    { background: #7f9680 !important; }
      .swatch-circle.color-crvena                            { background: #7e3247 !important; }
      .swatch-circle.color-ljubicasta                        { background: #ae93b1 !important; }
      .swatch-circle.color-svijetloplava                     { background: #8eacd2 !important; }
      .swatch-circle.color-krem                              { background: #eddec8 !important; }
      .swatch-circle.color-ruzicasta                         { background: #f4c6c8 !important; }
      .swatch-circle.color-tamnosiva                         { background: #5d575f !important; }
      .swatch-circle.color-smeda                             { background: #653c3b !important; }
      .swatch-circle.color-siva                              { background: #a2a2a2 !important; }
      .swatch-circle.color-tamnoljubicasta-s-leptir-rukavima { background: #6f364c !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #dcc3ad !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-crna                              { background: #26272a !important; }
      #bundle-selector .swatch-circle.color-zelena                            { background: #404d44 !important; }
      #bundle-selector .swatch-circle.color-tamnoplava                        { background: #1b2d52 !important; }
      #bundle-selector .swatch-circle.color-kadulja-zelena                    { background: #7f9680 !important; }
      #bundle-selector .swatch-circle.color-crvena                            { background: #7e3247 !important; }
      #bundle-selector .swatch-circle.color-ljubicasta                        { background: #ae93b1 !important; }
      #bundle-selector .swatch-circle.color-svijetloplava                     { background: #8eacd2 !important; }
      #bundle-selector .swatch-circle.color-krem                              { background: #eddec8 !important; }
      #bundle-selector .swatch-circle.color-ruzicasta                         { background: #f4c6c8 !important; }
      #bundle-selector .swatch-circle.color-tamnosiva                         { background: #5d575f !important; }
      #bundle-selector .swatch-circle.color-smeda                             { background: #653c3b !important; }
      #bundle-selector .swatch-circle.color-siva                              { background: #a2a2a2 !important; }
      #bundle-selector .swatch-circle.color-tamnoljubicasta-s-leptir-rukavima { background: #6f364c !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-hikingshoes' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS HikingShoes: kartice ponud barvne in zaobljene v gozdno zeleni paleti (mocnejsi odtenki po navodilu,
         podobna nasicenost kot rjava #eeddcd / #f7ece2): izbrana #dce9d6 + obroba #3f6b45, ostale #edf4ea + obroba #b9d1b3.
         Boja (6 barv, zgornji del + crni potplat) + Velicina (EU 36-46) kot spustna seznama (orto_alt_dropdowns),
         nijansa boje v polju. Izbornik boje cita nijanso s probnega elementa IZVAN #bundle-selector,
         zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-zuta              { background: linear-gradient(135deg, #e3a420 0 55%, #1d1d1f 55% 100%) !important; }
      .swatch-circle.color-svijetlosiva      { background: linear-gradient(135deg, #d2d0cb 0 55%, #1d1d1f 55% 100%) !important; }
      .swatch-circle.color-terakota          { background: linear-gradient(135deg, #c2602f 0 55%, #1d1d1f 55% 100%) !important; }
      .swatch-circle.color-petrolej-plava    { background: linear-gradient(135deg, #2f5f74 0 55%, #1d1d1f 55% 100%) !important; }
      .swatch-circle.color-crna              { background: linear-gradient(135deg, #2c2c2e 0 55%, #111112 55% 100%) !important; }
      .swatch-circle.color-maslinasto-zelena { background: linear-gradient(135deg, #7d9478 0 55%, #1d1d1f 55% 100%) !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #b9d1b3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #3f6b45 !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.14); }
      #bundle-selector .swatch-circle.color-zuta              { background: linear-gradient(135deg, #e3a420 0 55%, #1d1d1f 55% 100%) !important; }
      #bundle-selector .swatch-circle.color-svijetlosiva      { background: linear-gradient(135deg, #d2d0cb 0 55%, #1d1d1f 55% 100%) !important; }
      #bundle-selector .swatch-circle.color-terakota          { background: linear-gradient(135deg, #c2602f 0 55%, #1d1d1f 55% 100%) !important; }
      #bundle-selector .swatch-circle.color-petrolej-plava    { background: linear-gradient(135deg, #2f5f74 0 55%, #1d1d1f 55% 100%) !important; }
      #bundle-selector .swatch-circle.color-crna              { background: linear-gradient(135deg, #2c2c2e 0 55%, #111112 55% 100%) !important; }
      #bundle-selector .swatch-circle.color-maslinasto-zelena { background: linear-gradient(135deg, #7d9478 0 55%, #1d1d1f 55% 100%) !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #b9d1b3 !important; background: #edf4ea !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(20,40,25,.10), 0 2px 6px 2px rgba(20,40,25,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #3f6b45 !important; background: #dce9d6 !important; }
      #bundle-selector .bundle-option-title { color: #1e2a20 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #3f6b45 !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #3f6b45 !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #b9d1b3 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #3f6b45 !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #6e7d70 !important; }
      #bundle-selector .gck-offer-sub { color: #6e7d70 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #3f6b45 !important; color: #1e2a20 !important; }
      .gck-size-link { color: #3f6b45 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-widetoeshoes' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS WideToeShoes: kartice ponud barvne in zaobljene v privzeti topli rjavi paleti NORIKS (mocnejsi odtenki:
         izbrana #eeddcd + obroba #a9683f, ostale #f7ece2 + obroba #dcc3ad). Boja (8 dvobarvnih) + Velicina (EU 37-47)
         kot spustna seznama (orto_alt_dropdowns), nijansa boje v polju (dvobarvni gradient).
         Izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-bijelo-siva           { background: linear-gradient(135deg, #f4f3f0 0 50%, #2a2a2c 50% 100%) !important; }
      .swatch-circle.color-smeda                 { background: linear-gradient(135deg, #e6d5c2 0 50%, #8a6a52 50% 100%) !important; }
      .swatch-circle.color-bez-zelena            { background: linear-gradient(135deg, #efe9de 0 50%, #93ae9c 50% 100%) !important; }
      .swatch-circle.color-bez-crvena            { background: linear-gradient(135deg, #efe9de 0 50%, #8b1c2c 50% 100%) !important; }
      .swatch-circle.color-crno-bijela           { background: linear-gradient(135deg, #1d1d1f 0 50%, #f2eee6 50% 100%) !important; }
      .swatch-circle.color-bez-siva              { background: linear-gradient(135deg, #f1efea 0 50%, #b9b9b7 50% 100%) !important; }
      .swatch-circle.color-kaki                  { background: linear-gradient(135deg, #d8c4a6 0 50%, #8f7f63 50% 100%) !important; }
      .swatch-circle.color-tamnosmeda            { background: linear-gradient(135deg, #4a3a33 0 50%, #1f1d1e 50% 100%) !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #dcc3ad !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.14); }
      #bundle-selector .swatch-circle.color-bijelo-siva { background: linear-gradient(135deg, #f4f3f0 0 50%, #2a2a2c 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-smeda       { background: linear-gradient(135deg, #e6d5c2 0 50%, #8a6a52 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-bez-zelena  { background: linear-gradient(135deg, #efe9de 0 50%, #93ae9c 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-bez-crvena  { background: linear-gradient(135deg, #efe9de 0 50%, #8b1c2c 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-crno-bijela { background: linear-gradient(135deg, #1d1d1f 0 50%, #f2eee6 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-bez-siva    { background: linear-gradient(135deg, #f1efea 0 50%, #b9b9b7 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-kaki        { background: linear-gradient(135deg, #d8c4a6 0 50%, #8f7f63 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-tamnosmeda  { background: linear-gradient(135deg, #4a3a33 0 50%, #1f1d1e 50% 100%) !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-thermoboots' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS ThermoBoots: kartice ponud barvne in zaobljene v privzeti topli rjavi paleti NORIKS (mocnejsi odtenki:
         izbrana #eeddcd + obroba #a9683f, ostale #f7ece2 + obroba #dcc3ad). Boja (crna, siva, svijetlosmeda) +
         Velicina (EU 37-48) kot spustna seznama (orto_alt_dropdowns), nijansa boje v polju. Izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-crna            { background: #1d1d1f !important; }
      .swatch-circle.color-siva            { background: #6e7074 !important; }
      .swatch-circle.color-svijetlosmeda   { background: #c48a46 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #dcc3ad !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.14); }
      #bundle-selector .swatch-circle.color-crna          { background: #1d1d1f !important; }
      #bundle-selector .swatch-circle.color-siva          { background: #6e7074 !important; }
      #bundle-selector .swatch-circle.color-svijetlosmeda { background: #c48a46 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-leatherboots' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS LeatherBoots: kartice ponud barvne in zaobljene v privzeti topli rjavi paleti NORIKS (mocnejsi odtenki:
         izbrana #eeddcd + obroba #a9683f, ostale #f7ece2 + obroba #dcc3ad). Boja (smeda, svijetlosmeda, crna, plava, zelena) +
         Velicina (EU 37-48) kot spustna seznama (orto_alt_dropdowns), nijansa boje v polju. Izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-smeda           { background: #9a5a2b !important; }
      .swatch-circle.color-svijetlosmeda   { background: #a8916b !important; }
      .swatch-circle.color-crna            { background: #1d1d1f !important; }
      .swatch-circle.color-plava           { background: #2f5b8c !important; }
      .swatch-circle.color-zelena          { background: #5d6b55 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #dcc3ad !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.14); }
      #bundle-selector .swatch-circle.color-smeda           { background: #9a5a2b !important; }
      #bundle-selector .swatch-circle.color-svijetlosmeda   { background: #a8916b !important; }
      #bundle-selector .swatch-circle.color-crna            { background: #1d1d1f !important; }
      #bundle-selector .swatch-circle.color-plava           { background: #2f5b8c !important; }
      #bundle-selector .swatch-circle.color-zelena          { background: #5d6b55 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-snugboot' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS SnugBoot: kartice ponud barvne in zaobljene v privzeti topli rjavi paleti NORIKS (mocnejsi odtenki:
         izbrana #eeddcd + obroba #a9683f, ostale #f7ece2 + obroba #dcc3ad). Boja (smeda, crna, svijetlosiva, kava, krem) +
         Velicina (EU 36-46) kot spustna seznama (orto_alt_dropdowns), nijansa boje v polju. Izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-smeda           { background: #b07a48 !important; }
      .swatch-circle.color-crna            { background: #1d1d1f !important; }
      .swatch-circle.color-svijetlosiva    { background: #c8c0b4 !important; }
      .swatch-circle.color-kava            { background: #7a6858 !important; }
      .swatch-circle.color-krem            { background: #e4d5b8 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #dcc3ad !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.14); }
      #bundle-selector .swatch-circle.color-smeda           { background: #b07a48 !important; }
      #bundle-selector .swatch-circle.color-crna            { background: #1d1d1f !important; }
      #bundle-selector .swatch-circle.color-svijetlosiva    { background: #c8c0b4 !important; }
      #bundle-selector .swatch-circle.color-kava            { background: #7a6858 !important; }
      #bundle-selector .swatch-circle.color-krem            { background: #e4d5b8 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-wafflelongsleeve' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS WaffleLongSleeve: kartice ponud barvne in zaobljene v paleti kadulja zelena (privzeta barva originala Sage Green;
         mocnejsi odtenki, podobna nasicenost kot rjava #eeddcd / #f7ece2): izbrana #d5e7d8 + obroba #4d7a5a, ostale #e8f2ea + obroba #b4cfba.
         Boja (17 barv originala, ki so na zalogi, nijanse s fotografij) + Velicina (XS–3XL) kot spustna seznama (orto_alt_dropdowns),
         nijansa boje v polju. Izbornik boje cita nijanso s probnega elementa IZVAN #bundle-selector, zato ista pravila morajo
         obstajati tudi brez predpone. */
      .swatch-circle.color-kadulja-zelena    { background: #9fb2a5 !important; }
      .swatch-circle.color-sivoplava         { background: #5f7f9e !important; }
      .swatch-circle.color-tirkizna          { background: #1e8f8f !important; }
      .swatch-circle.color-bordo             { background: #5a1f2e !important; }
      .swatch-circle.color-lososova          { background: #eeaaa6 !important; }
      .swatch-circle.color-sivosmeda         { background: #8a7470 !important; }
      .swatch-circle.color-crna              { background: #1c1b1d !important; }
      .swatch-circle.color-starinska-roza    { background: #e2a4b0 !important; }
      .swatch-circle.color-svijetloplava     { background: #cde3ef !important; }
      .swatch-circle.color-plava             { background: #6e9ce0 !important; }
      .swatch-circle.color-svijetlozuta      { background: #f3eeb2 !important; }
      .swatch-circle.color-bijela            { background: #f2efe7 !important; }
      .swatch-circle.color-jarko-ruzicasta   { background: #e8438a !important; }
      .swatch-circle.color-svijetloruzicasta { background: #f4cde0 !important; }
      .swatch-circle.color-mentol-zelena     { background: #7fcfbf !important; }
      .swatch-circle.color-krem              { background: #e9dfcc !important; }
      .swatch-circle.color-lila              { background: #e2c9ef !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #b4cfba !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #4d7a5a !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-kadulja-zelena    { background: #9fb2a5 !important; }
      #bundle-selector .swatch-circle.color-sivoplava         { background: #5f7f9e !important; }
      #bundle-selector .swatch-circle.color-tirkizna          { background: #1e8f8f !important; }
      #bundle-selector .swatch-circle.color-bordo             { background: #5a1f2e !important; }
      #bundle-selector .swatch-circle.color-lososova          { background: #eeaaa6 !important; }
      #bundle-selector .swatch-circle.color-sivosmeda         { background: #8a7470 !important; }
      #bundle-selector .swatch-circle.color-crna              { background: #1c1b1d !important; }
      #bundle-selector .swatch-circle.color-starinska-roza    { background: #e2a4b0 !important; }
      #bundle-selector .swatch-circle.color-svijetloplava     { background: #cde3ef !important; }
      #bundle-selector .swatch-circle.color-plava             { background: #6e9ce0 !important; }
      #bundle-selector .swatch-circle.color-svijetlozuta      { background: #f3eeb2 !important; }
      #bundle-selector .swatch-circle.color-bijela            { background: #f2efe7 !important; }
      #bundle-selector .swatch-circle.color-jarko-ruzicasta   { background: #e8438a !important; }
      #bundle-selector .swatch-circle.color-svijetloruzicasta { background: #f4cde0 !important; }
      #bundle-selector .swatch-circle.color-mentol-zelena     { background: #7fcfbf !important; }
      #bundle-selector .swatch-circle.color-krem              { background: #e9dfcc !important; }
      #bundle-selector .swatch-circle.color-lila              { background: #e2c9ef !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #b4cfba !important; background: #e8f2ea !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(20,45,28,.10), 0 2px 6px 2px rgba(20,45,28,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #4d7a5a !important; background: #d5e7d8 !important; }
      #bundle-selector .bundle-option-title { color: #1d2b22 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #4d7a5a !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #4d7a5a !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #b4cfba !important; }
      #bundle-selector .bundle-total-line .line-total { color: #4d7a5a !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #5f6e63 !important; }
      #bundle-selector .gck-offer-sub { color: #5f6e63 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #4d7a5a !important; color: #1d2b22 !important; }
      .gck-size-link { color: #4d7a5a !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-sleepset' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS SleepSet: kartice ponud barvne in zaobljene v rdeci paleti po srcih uzorka originala (Nº 69 Cœur Caché; mocnejsi
         odtenki, podobna nasicenost kot rjava #eeddcd / #f7ece2): izbrana #f4d6da + obroba #a8323e, ostale #fbeaec + obroba #e3b5bc.
         Boja (8 barv/uzorcev originala, vse na zalogi, nijanse s fotografij; uzorca s srci kot pikice) + Velicina (XS–XL) kot
         spustna seznama (orto_alt_dropdowns), nijansa boje v polju. Izbornik boje cita nijanso s probnega elementa IZVAN
         #bundle-selector, zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-bijela-sa-srcima { background: radial-gradient(circle at 30% 32%, #c2303f 0 2.5px, transparent 3px), radial-gradient(circle at 70% 64%, #c2303f 0 2.5px, transparent 3px), #f7f4ef !important; }
      .swatch-circle.color-smeda-sa-srcima  { background: radial-gradient(circle at 30% 32%, #f3ead9 0 2.5px, transparent 3px), radial-gradient(circle at 70% 64%, #f3ead9 0 2.5px, transparent 3px), #4a2c1e !important; }
      .swatch-circle.color-svijetloplava    { background: #bfd4e6 !important; }
      .swatch-circle.color-ruzicasta        { background: #f4c6d2 !important; }
      .swatch-circle.color-crna             { background: #151416 !important; }
      .swatch-circle.color-siva             { background: #a9a9ab !important; }
      .swatch-circle.color-bjelokosna       { background: #efe8d6 !important; }
      .swatch-circle.color-maslinasta       { background: #a8957a !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #e3b5bc !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a8323e !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-bijela-sa-srcima { background: radial-gradient(circle at 30% 32%, #c2303f 0 2.5px, transparent 3px), radial-gradient(circle at 70% 64%, #c2303f 0 2.5px, transparent 3px), #f7f4ef !important; }
      #bundle-selector .swatch-circle.color-smeda-sa-srcima  { background: radial-gradient(circle at 30% 32%, #f3ead9 0 2.5px, transparent 3px), radial-gradient(circle at 70% 64%, #f3ead9 0 2.5px, transparent 3px), #4a2c1e !important; }
      #bundle-selector .swatch-circle.color-svijetloplava    { background: #bfd4e6 !important; }
      #bundle-selector .swatch-circle.color-ruzicasta        { background: #f4c6d2 !important; }
      #bundle-selector .swatch-circle.color-crna             { background: #151416 !important; }
      #bundle-selector .swatch-circle.color-siva             { background: #a9a9ab !important; }
      #bundle-selector .swatch-circle.color-bjelokosna       { background: #efe8d6 !important; }
      #bundle-selector .swatch-circle.color-maslinasta       { background: #a8957a !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #e3b5bc !important; background: #fbeaec !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(70,20,28,.10), 0 2px 6px 2px rgba(70,20,28,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a8323e !important; background: #f4d6da !important; }
      #bundle-selector .bundle-option-title { color: #2a1a1d !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a8323e !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a8323e !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #e3b5bc !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a8323e !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #6e5a5e !important; }
      #bundle-selector .gck-offer-sub { color: #6e5a5e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a8323e !important; color: #2a1a1d !important; }
      .gck-size-link { color: #a8323e !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-cloudclogs' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS CloudClogs (3D klompe; ni NORIKS Cloud jastuk): kartice ponud barvne in zaobljene v modri paleti (mocnejsi odtenki:
         izbrana #dce8f5 + obroba #1f568e, ostale #ebf2f9 + obroba #b9cde3). Boja (Crna / Bijela / Plava / Roza / Siva = Black / White /
         Blue / Pink / Grey originala, nijanse s fotografij) + Velicina (EU 39 – EU 46 s polovicnimi) kot spustna seznama
         (orto_alt_dropdowns), nijansa boje v polju. Izbornik boje cita nijanso s probnega elementa IZVAN #bundle-selector,
         zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-crna    { background: #1d1d1f !important; }
      .swatch-circle.color-bijela  { background: #f3f3f1 !important; }
      .swatch-circle.color-plava   { background: linear-gradient(135deg, #f3f3f1 0 50%, #8ec3ec 50% 100%) !important; }
      .swatch-circle.color-roza    { background: linear-gradient(135deg, #f3f3f1 0 50%, #f1c3d0 50% 100%) !important; }
      .swatch-circle.color-siva    { background: #7f8e9b !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #b9cde3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #1f568e !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.16); }
      #bundle-selector .swatch-circle.color-crna    { background: #1d1d1f !important; }
      #bundle-selector .swatch-circle.color-bijela  { background: #f3f3f1 !important; }
      #bundle-selector .swatch-circle.color-plava   { background: linear-gradient(135deg, #f3f3f1 0 50%, #8ec3ec 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-roza    { background: linear-gradient(135deg, #f3f3f1 0 50%, #f1c3d0 50% 100%) !important; }
      #bundle-selector .swatch-circle.color-siva    { background: #7f8e9b !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #b9cde3 !important; background: #ebf2f9 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(15,35,60,.10), 0 2px 6px 2px rgba(15,35,60,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #1f568e !important; background: #dce8f5 !important; }
      #bundle-selector .bundle-option-title { color: #1b2233 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #1f568e !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #1f568e !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #b9cde3 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #1f568e !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #5a6275 !important; }
      #bundle-selector .gck-offer-sub { color: #5a6275 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #1f568e !important; color: #1c2430 !important; }
      .gck-size-link { color: #1f568e !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-sunover' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS SunOver: en sam atribut Boja (24 model + barva kot na originalu) -> krogci v barvi lec/okvirja. */
      .swatch-circle.color-classic-plavo-zrcalo, #bundle-selector .swatch-circle.color-classic-plavo-zrcalo { background: #2f6fd6 !important; }
      .swatch-circle.color-cross-oniks, #bundle-selector .swatch-circle.color-cross-oniks { background: #2a2a2c !important; }
      .swatch-circle.color-cross-rubin-sljiva, #bundle-selector .swatch-circle.color-cross-rubin-sljiva { background: linear-gradient(135deg, #6b2340 0 50%, #e7a9c0 50% 100%) !important; }
      .swatch-circle.color-cross-svijetloruzicasto-zrcalo, #bundle-selector .swatch-circle.color-cross-svijetloruzicasto-zrcalo { background: #f2b8c6 !important; }
      .swatch-circle.color-cross-ljubicasto-zrcalo, #bundle-selector .swatch-circle.color-cross-ljubicasto-zrcalo { background: #9b6fe0 !important; }
      .swatch-circle.color-cross-crno-ruzicasta, #bundle-selector .swatch-circle.color-cross-crno-ruzicasta { background: linear-gradient(135deg, #1d1d1f 0 50%, #f0b6c8 50% 100%) !important; }
      .swatch-circle.color-cross-ponocni-cvijet, #bundle-selector .swatch-circle.color-cross-ponocni-cvijet { background: linear-gradient(135deg, #1c2440 0 55%, #d46a8a 55% 100%) !important; }
      .swatch-circle.color-cross-cvjetno-zrcalo, #bundle-selector .swatch-circle.color-cross-cvjetno-zrcalo { background: repeating-linear-gradient(45deg, #e46a8a 0 5px, #2a2a2c 5px 9px) !important; }
      .swatch-circle.color-cross-oceansko-tirkizna, #bundle-selector .swatch-circle.color-cross-oceansko-tirkizna { background: #2bb3b8 !important; }
      .swatch-circle.color-cross-sljiva, #bundle-selector .swatch-circle.color-cross-sljiva { background: #6b3a5e !important; }
      .swatch-circle.color-cross-kornjacevina, #bundle-selector .swatch-circle.color-cross-kornjacevina { background: repeating-linear-gradient(45deg, #6b3b1a 0 5px, #c98a3c 5px 9px) !important; }
      .swatch-circle.color-cross-ruzicasta, #bundle-selector .swatch-circle.color-cross-ruzicasta { background: #f0a8bc !important; }
      .swatch-circle.color-xl-svijetloruzicasto-zrcalo, #bundle-selector .swatch-circle.color-xl-svijetloruzicasto-zrcalo { background: #f5c2cf !important; }
      .swatch-circle.color-luna-bordo, #bundle-selector .swatch-circle.color-luna-bordo { background: #7a1f33 !important; }
      .swatch-circle.color-luna-kornjacevina, #bundle-selector .swatch-circle.color-luna-kornjacevina { background: repeating-linear-gradient(45deg, #5a3216 0 5px, #c98a3c 5px 9px) !important; }
      .swatch-circle.color-luna-crveno-crna, #bundle-selector .swatch-circle.color-luna-crveno-crna { background: linear-gradient(135deg, #b3202a 0 50%, #1d1d1f 50% 100%) !important; }
      .swatch-circle.color-luna-ljubicasta, #bundle-selector .swatch-circle.color-luna-ljubicasta { background: #8a5cc4 !important; }
      .swatch-circle.color-luna-smeda, #bundle-selector .swatch-circle.color-luna-smeda { background: #6b4a2e !important; }
      .swatch-circle.color-classic-slim, #bundle-selector .swatch-circle.color-classic-slim { background: #3a3a3c !important; }
      .swatch-circle.color-classic-ruzicasto-zrcalo, #bundle-selector .swatch-circle.color-classic-ruzicasto-zrcalo { background: #f08fb0 !important; }
      .swatch-circle.color-classic-prozirna, #bundle-selector .swatch-circle.color-classic-prozirna { background: #e8e8e6 !important; }
      .swatch-circle.color-classic-crna, #bundle-selector .swatch-circle.color-classic-crna { background: #1d1d1f !important; }
      .swatch-circle.color-classic-crno-ruzicasto-zrcalo, #bundle-selector .swatch-circle.color-classic-crno-ruzicasto-zrcalo { background: linear-gradient(135deg, #1d1d1f 0 50%, #f08fb0 50% 100%) !important; }
      .swatch-circle.color-classic-zeleno-zrcalo, #bundle-selector .swatch-circle.color-classic-zeleno-zrcalo { background: #3fa45a !important; }
      #bundle-selector .color-swatches { display: flex !important; gap: 8px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 38px !important; height: 38px !important; border-radius: 50% !important;
          border: 2px solid #ecdfd3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 26px !important; height: 26px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.14); }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-silkcase' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS SilkCase: Boja (12 barv originala) kot krogci + Velicina (4 mere) kot spustni seznam; cena po velikosti (gck_size_prices). */
      .swatch-circle.color-bijela, #bundle-selector .swatch-circle.color-bijela { background: #f7f6f2 !important; }
      .swatch-circle.color-sampanjac, #bundle-selector .swatch-circle.color-sampanjac { background: #e9dcc0 !important; }
      .swatch-circle.color-srebrna, #bundle-selector .swatch-circle.color-srebrna { background: #c4c5c7 !important; }
      .swatch-circle.color-maslinasto-zelena, #bundle-selector .swatch-circle.color-maslinasto-zelena { background: #86a77d !important; }
      .swatch-circle.color-tresnjin-cvijet, #bundle-selector .swatch-circle.color-tresnjin-cvijet { background: #efc3d0 !important; }
      .swatch-circle.color-nocno-plava, #bundle-selector .swatch-circle.color-nocno-plava { background: #26336b !important; }
      .swatch-circle.color-neon-ruzicasta, #bundle-selector .swatch-circle.color-neon-ruzicasta { background: #f0287a !important; }
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1d1d1f !important; }
      .swatch-circle.color-tamna-tresnja, #bundle-selector .swatch-circle.color-tamna-tresnja { background: #7a1a2c !important; }
      .swatch-circle.color-limun, #bundle-selector .swatch-circle.color-limun { background: #f3e27a !important; }
      .swatch-circle.color-baby-plava, #bundle-selector .swatch-circle.color-baby-plava { background: #b8d3ee !important; }
      .swatch-circle.color-tigar-limitirano-izdanje, #bundle-selector .swatch-circle.color-tigar-limitirano-izdanje { background: repeating-linear-gradient(45deg, #d98a2b 0 5px, #1d1d1f 5px 9px) !important; }
      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #ecdfd3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.14); }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-blato' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS DryStep: Boja (20 barv originala) kot krogci + Velicina (5 mer) kot spustni seznam; cena po velikosti (gck_size_prices). */
      .swatch-circle.color-siva, #bundle-selector .swatch-circle.color-siva { background: #8d8f92 !important; }
      .swatch-circle.color-bez, #bundle-selector .swatch-circle.color-bez { background: #d8c7a8 !important; }
      .swatch-circle.color-cokoladna, #bundle-selector .swatch-circle.color-cokoladna { background: #5a3a26 !important; }
      .swatch-circle.color-atlantski-plava, #bundle-selector .swatch-circle.color-atlantski-plava { background: #2f5d8a !important; }
      .swatch-circle.color-nebesko-plava, #bundle-selector .swatch-circle.color-nebesko-plava { background: #8fc3e6 !important; }
      .swatch-circle.color-morsko-zelena, #bundle-selector .swatch-circle.color-morsko-zelena { background: #8fd0bd !important; }
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #1d1d1f !important; }
      .swatch-circle.color-mornarsko-plava, #bundle-selector .swatch-circle.color-mornarsko-plava { background: #1f2a4d !important; }
      .swatch-circle.color-tamno-siva, #bundle-selector .swatch-circle.color-tamno-siva { background: #4a4c50 !important; }
      .swatch-circle.color-bordo, #bundle-selector .swatch-circle.color-bordo { background: #7a1f2e !important; }
      .swatch-circle.color-zelena, #bundle-selector .swatch-circle.color-zelena { background: #2e7d3c !important; }
      .swatch-circle.color-maslinasto-zelena, #bundle-selector .swatch-circle.color-maslinasto-zelena { background: #5d6b3a !important; }
      .swatch-circle.color-narancasta, #bundle-selector .swatch-circle.color-narancasta { background: #e8792b !important; }
      .swatch-circle.color-bijela, #bundle-selector .swatch-circle.color-bijela { background: #f6f5f1 !important; }
      .swatch-circle.color-tirkizna, #bundle-selector .swatch-circle.color-tirkizna { background: #1aa7a7 !important; }
      .swatch-circle.color-tamno-ljubicasta, #bundle-selector .swatch-circle.color-tamno-ljubicasta { background: #4b2a63 !important; }
      .swatch-circle.color-crvena, #bundle-selector .swatch-circle.color-crvena { background: #c62a2a !important; }
      .swatch-circle.color-ljubicasta, #bundle-selector .swatch-circle.color-ljubicasta { background: #9a6fc4 !important; }
      .swatch-circle.color-svijetlo-ruzicasta, #bundle-selector .swatch-circle.color-svijetlo-ruzicasta { background: #f2bfcf !important; }
      .swatch-circle.color-svijetlo-zuta, #bundle-selector .swatch-circle.color-svijetlo-zuta { background: #f4e48c !important; }
      #bundle-selector .color-swatches { display: flex !important; gap: 8px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 38px !important; height: 38px !important; border-radius: 50% !important;
          border: 2px solid #e7e2cf !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #1d2b5b !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 26px !important; height: 26px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.14); }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-muslin' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Muslin: Boja (10 barv originala) kot krogci + Velicina (4 mere) kot spustni seznam; cena po velikosti (gck_size_prices). */
      .swatch-circle.color-pjescana, #bundle-selector .swatch-circle.color-pjescana { background: #cdb79a !important; }
      .swatch-circle.color-bijela, #bundle-selector .swatch-circle.color-bijela { background: #f6f5f1 !important; }
      .swatch-circle.color-siva, #bundle-selector .swatch-circle.color-siva { background: #a9aaa6 !important; }
      .swatch-circle.color-mint, #bundle-selector .swatch-circle.color-mint { background: #b9d8c8 !important; }
      .swatch-circle.color-plava, #bundle-selector .swatch-circle.color-plava { background: #6f8fb3 !important; }
      .swatch-circle.color-ruzicasta, #bundle-selector .swatch-circle.color-ruzicasta { background: #e6bcc0 !important; }
      .swatch-circle.color-krem, #bundle-selector .swatch-circle.color-krem { background: #efe4cf !important; }
      .swatch-circle.color-koraljna, #bundle-selector .swatch-circle.color-koraljna { background: #e88f7a !important; }
      .swatch-circle.color-zelena, #bundle-selector .swatch-circle.color-zelena { background: #7f9a78 !important; }
      .swatch-circle.color-svijetloplava, #bundle-selector .swatch-circle.color-svijetloplava { background: #b9d3e6 !important; }
      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 40px !important; height: 40px !important; border-radius: 50% !important;
          border: 2px solid #ecdfd3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 28px !important; height: 28px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.14); }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-quiet' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Quiet: en sam atribut (Boja) -> krogci v barvah originala (ljubicasta, bijela, crna, mint). */
      .swatch-circle.color-ljubicasta, #bundle-selector .swatch-circle.color-ljubicasta { background: #b9a6d6 !important; }
      .swatch-circle.color-bijela, #bundle-selector .swatch-circle.color-bijela         { background: #f4f4f2 !important; }
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna             { background: #232325 !important; }
      .swatch-circle.color-mint, #bundle-selector .swatch-circle.color-mint             { background: #a8d8cc !important; }
      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #ecdfd3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.12); }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-sleepearplugs' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS SleepEarplugs: kartice ponud barvne in zaobljene v privzeti topli rjavi paleti NORIKS (kot orto-hands, #a9683f).
         En sam atribut (Boja) -> krogci. Izbornik boje cita nijansu s probnog elementa IZVEN #bundle-selector,
         zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-crna            { background: #232325 !important; }
      .swatch-circle.color-plava           { background: #b8c9e2 !important; }
      .swatch-circle.color-lila            { background: #b9a2dd !important; }
      .swatch-circle.color-breskva         { background: #f0b48f !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #ecdfd3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.12); }
      #bundle-selector .swatch-circle.color-crna            { background: #232325 !important; }
      #bundle-selector .swatch-circle.color-plava           { background: #b8c9e2 !important; }
      #bundle-selector .swatch-circle.color-lila            { background: #b9a2dd !important; }
      #bundle-selector .swatch-circle.color-breskva         { background: #f0b48f !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-litterbox' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS LitterBox: kartice ponud barvne in zaobljene v privzeti topli rjavi paleti NORIKS (kot orto-hands, #a9683f).
         En sam atribut (Boja) -> krogci. Izbornik boje cita nijansu s probnog elementa IZVEN #bundle-selector,
         zato ista pravila morajo obstajati tudi brez predpone. */
      .swatch-circle.color-tamno-siva      { background: #84868b !important; }
      .swatch-circle.color-svijetlo-siva   { background: #cfd0d2 !important; }
      .swatch-circle.color-bijela          { background: #f6f5f2 !important; }
      .swatch-circle.color-ruzicasta       { background: #f0b4b1 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #ecdfd3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.12); }
      #bundle-selector .swatch-circle.color-tamno-siva      { background: #84868b !important; }
      #bundle-selector .swatch-circle.color-svijetlo-siva   { background: #cfd0d2 !important; }
      #bundle-selector .swatch-circle.color-bijela          { background: #f6f5f2 !important; }
      #bundle-selector .swatch-circle.color-ruzicasta       { background: #f0b4b1 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-dishsheets' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS DishSheets: kartice ponud barvne in zaobljene v poudarku z embalaze izdelka (temno modra #1f568e).
         Izdelek nima atributov (paketi 1x / 3x / 6x kom), zato ni izbirnikov. */
      #bundle-selector .bundle-option {
          border: 2px solid #b9cde3 !important; background: #ebf2f9 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(15,35,60,.10), 0 2px 6px 2px rgba(15,35,60,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #1f568e !important; background: #dce8f5 !important; }
      #bundle-selector .bundle-option-title { color: #172433 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #1f568e !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #1f568e !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #b9cde3 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #1f568e !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #6b7a89 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-catfountain' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS CatFountain: kartice ponud barvne in zaobljene v privzeti topli rjavi paleti NORIKS (kot orto-hands, #a9683f).
         Izdelek nima atributov, zato krogcev ni. */
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border: 2px solid #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; font-weight: 700 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-hoodie' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Hoodie: privzeta topla rjava paleta NORIKS (kot orto-hands, #a9683f) - barvne in zaobljene kartice.
         Izbornik boje cita nijansu s probnog elementa IZVEN #bundle-selector,
         zato ista pravila morajo obstajati tudi brez predpone (sicer ostane osnovna temna barva). */
      .swatch-circle.color-crna                   { background: #1c1c1e !important; }
      .swatch-circle.color-tamnoljubicasta        { background: #55445f !important; }
      .swatch-circle.color-zelena                 { background: #2f6b4c !important; }
      .swatch-circle.color-bordo                  { background: #8c1f35 !important; }
      .swatch-circle.color-smeda                  { background: #6a3a27 !important; }
      .swatch-circle.color-ruzicasta              { background: #e3b8aa !important; }
      .swatch-circle.color-krem-bijela            { background: #efe9dc !important; }
      .swatch-circle.color-pepeljasto-siva        { background: #b2a593 !important; }
      .swatch-circle.color-tamnosiva              { background: #66686b !important; }
      .swatch-circle.color-ledeno-plava           { background: #cfe1ee !important; }
      .swatch-circle.color-pudrasto-ljubicasta    { background: #d8b8b6 !important; }
      .swatch-circle.color-medeno-zuta            { background: #efa83a !important; }
      .swatch-circle.color-tamnoplava             { background: #203a6a !important; }
      .swatch-circle.color-malina                 { background: #d42a5c !important; }
      .swatch-circle.color-lavanda                { background: #cbb3c6 !important; }
      .swatch-circle.color-bez                    { background: #a6957a !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #ecdfd3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      #bundle-selector .swatch-circle.color-crna                   { background: #1c1c1e !important; }
      #bundle-selector .swatch-circle.color-tamnoljubicasta        { background: #55445f !important; }
      #bundle-selector .swatch-circle.color-zelena                 { background: #2f6b4c !important; }
      #bundle-selector .swatch-circle.color-bordo                  { background: #8c1f35 !important; }
      #bundle-selector .swatch-circle.color-smeda                  { background: #6a3a27 !important; }
      #bundle-selector .swatch-circle.color-ruzicasta              { background: #e3b8aa !important; }
      #bundle-selector .swatch-circle.color-krem-bijela            { background: #efe9dc !important; }
      #bundle-selector .swatch-circle.color-pepeljasto-siva        { background: #b2a593 !important; }
      #bundle-selector .swatch-circle.color-tamnosiva              { background: #66686b !important; }
      #bundle-selector .swatch-circle.color-ledeno-plava           { background: #cfe1ee !important; }
      #bundle-selector .swatch-circle.color-pudrasto-ljubicasta    { background: #d8b8b6 !important; }
      #bundle-selector .swatch-circle.color-medeno-zuta            { background: #efa83a !important; }
      #bundle-selector .swatch-circle.color-tamnoplava             { background: #203a6a !important; }
      #bundle-selector .swatch-circle.color-malina                 { background: #d42a5c !important; }
      #bundle-selector .swatch-circle.color-lavanda                { background: #cbb3c6 !important; }
      #bundle-selector .swatch-circle.color-bez                    { background: #a6957a !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-trousers' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS zimske hlace: Boja i kroj (3 barve x manšeta / ravna) - nijansa v krogu, tudi brez predpone #bundle-selector. */
      .swatch-circle[class*="color-crna"]       { background: #18191b !important; }
      .swatch-circle[class*="color-tamnoplava"] { background: #1f2c4a !important; }
      .swatch-circle[class*="color-maslinasta"] { background: #59603f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-utilitypants' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS UtilityPants: privzeta topla rjava paleta NORIKS (kot orto-hands, #a9683f) - barvne in zaobljene kartice.
         Izbornik boje cita nijansu s probnog elementa IZVEN #bundle-selector,
         zato ista pravila morajo obstajati tudi brez predpone (sicer ostane osnovna temna barva). */
      .swatch-circle.color-siva               { background: #5f6366 !important; }
      .swatch-circle.color-crna               { background: #1c1c1e !important; }
      .swatch-circle.color-kaki               { background: #b39466 !important; }
      .swatch-circle.color-maslinasta         { background: #2f4a33 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #ecdfd3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      #bundle-selector .swatch-circle.color-siva               { background: #5f6366 !important; }
      #bundle-selector .swatch-circle.color-crna               { background: #1c1c1e !important; }
      #bundle-selector .swatch-circle.color-kaki               { background: #b39466 !important; }
      #bundle-selector .swatch-circle.color-maslinasta         { background: #2f4a33 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-smartjacket' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS SmartJacket: privzeta topla rjava paleta NORIKS (kot orto-hands, #a9683f) - barvne in zaobljene kartice.
         Izbornik boje cita nijanso s probnega elementa IZVEN #bundle-selector,
         zato ista pravila morajo obstajati tudi brez predpone (sicer ostane osnovna temna barva). */
      .swatch-circle.color-crvena             { background: #e8492f !important; }
      .swatch-circle.color-tamnoplava         { background: #27324a !important; }
      .swatch-circle.color-crna               { background: #1c1c1e !important; }
      .swatch-circle.color-bez                { background: #d9bf98 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #ecdfd3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      #bundle-selector .swatch-circle.color-crvena             { background: #e8492f !important; }
      #bundle-selector .swatch-circle.color-tamnoplava         { background: #27324a !important; }
      #bundle-selector .swatch-circle.color-crna               { background: #1c1c1e !important; }
      #bundle-selector .swatch-circle.color-bez                { background: #d9bf98 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #dcc3ad !important; background: #f7ece2 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #a9683f !important; background: #eeddcd !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #dcc3ad !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-sculptbrief' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS SculptBrief: barvni poudarek izdelka - magenta/jagodna kot original in NORIKS Slim (#a3336b) -
         barvne in zaobljene kartice. Izbornik boje cita nijanso s probnega elementa IZVEN #bundle-selector,
         zato ista pravila morajo obstajati tudi brez predpone (sicer ostane osnovna temna barva). */
      .swatch-circle.color-crna       { background: #17161a !important; }
      .swatch-circle.color-bez        { background: #ecd9bd !important; }
      .swatch-circle.color-tamnoplava { background: #232b52 !important; }
      .swatch-circle.color-lila       { background: #d8c1ee !important; }
      .swatch-circle.color-sljiva     { background: #5b2147 !important; }
      .swatch-circle.color-fuksija    { background: #d81b72 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #efdfe7 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a3336b !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      #bundle-selector .swatch-circle.color-crna       { background: #17161a !important; }
      #bundle-selector .swatch-circle.color-bez        { background: #ecd9bd !important; }
      #bundle-selector .swatch-circle.color-tamnoplava { background: #232b52 !important; }
      #bundle-selector .swatch-circle.color-lila       { background: #d8c1ee !important; }
      #bundle-selector .swatch-circle.color-sljiva     { background: #5b2147 !important; }
      #bundle-selector .swatch-circle.color-fuksija    { background: #d81b72 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #efdfe7 !important; background: #fdf9fb !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(58,20,40,.10), 0 2px 6px 2px rgba(58,20,40,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #a3336b !important; background: #fbf1f6 !important; }
      #bundle-selector .bundle-option-title { color: #2b1622 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a3336b !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a3336b !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #f1e3ea !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a3336b !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #a38b97 !important; }
      #bundle-selector .gck-offer-sub { color: #7d6572 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a3336b !important; color: #2b1622 !important; }
      .gck-size-link { color: #a3336b !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-corgifit' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS CorgiFit: 16 boja kot krogci (Red / Brown / Black / Lavender / Bright Pink / Light Pink / Forest Green / Gray / Yellow / Royal Blue / Navy na originalu), barve z vzorcev originala. */
      .swatch-circle.color-crvena, #bundle-selector .swatch-circle.color-crvena { background: #ea2524 !important; }
      .swatch-circle.color-smeda, #bundle-selector .swatch-circle.color-smeda { background: #b57148 !important; }
      .swatch-circle.color-crna, #bundle-selector .swatch-circle.color-crna { background: #212121 !important; }
      .swatch-circle.color-lavanda, #bundle-selector .swatch-circle.color-lavanda { background: #d7c1f1 !important; }
      .swatch-circle.color-fuksija, #bundle-selector .swatch-circle.color-fuksija { background: #ec2678 !important; }
      .swatch-circle.color-puder, #bundle-selector .swatch-circle.color-puder { background: #fac8ba !important; }
      .swatch-circle.color-zelena, #bundle-selector .swatch-circle.color-zelena { background: #497450 !important; }
      .swatch-circle.color-siva, #bundle-selector .swatch-circle.color-siva { background: #cecece !important; }
      .swatch-circle.color-zuta, #bundle-selector .swatch-circle.color-zuta { background: #fad21c !important; }
      .swatch-circle.color-plava, #bundle-selector .swatch-circle.color-plava { background: #7897da !important; }
      .swatch-circle.color-tamnoplava, #bundle-selector .swatch-circle.color-tamnoplava { background: #2e3d5d !important; }
      /* David 16.11.: se 5 barv originala (Orange / Lime / Mint / Aqua / Sand) */
      .swatch-circle.color-narancasta, #bundle-selector .swatch-circle.color-narancasta { background: #f5631c !important; }
      .swatch-circle.color-limeta, #bundle-selector .swatch-circle.color-limeta { background: #c6e94a !important; }
      .swatch-circle.color-menta, #bundle-selector .swatch-circle.color-menta { background: #9fe0c9 !important; }
      .swatch-circle.color-tirkizna, #bundle-selector .swatch-circle.color-tirkizna { background: #3fcfdc !important; }
      .swatch-circle.color-bez, #bundle-selector .swatch-circle.color-bez { background: #d9c6a2 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-harness' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Harness: barvni poudarek izdelka - svez tirkizno-zelen (#2b7a6f) - barvne in zaobljene kartice.
         Izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila moraju postojati i bez prefiksa (inace ostane osnovna tamna boja). */
      .swatch-circle.color-crna                         { background: #1d1d1f !important; }
      .swatch-circle.color-narancasta                   { background: #f26a1b !important; }
      .swatch-circle.color-siva                         { background: #a7a9ac !important; }
      .swatch-circle.color-crvena                       { background: #d42a2a !important; }
      .swatch-circle.color-bez                          { background: #cdb497 !important; }
      .swatch-circle.color-maslinasta                   { background: #5b6b2f !important; }
      .swatch-circle.color-tirkizna                     { background: #4fd1c0 !important; }
      .swatch-circle.color-nebeskoplava                 { background: #4fb3ea !important; }
      .swatch-circle.color-ruzicasta                    { background: #e8458c !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #d6e7e2 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #2b7a6f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      #bundle-selector .swatch-circle.color-crna          { background: #1d1d1f !important; }
      #bundle-selector .swatch-circle.color-narancasta    { background: #f26a1b !important; }
      #bundle-selector .swatch-circle.color-siva          { background: #a7a9ac !important; }
      #bundle-selector .swatch-circle.color-crvena        { background: #d42a2a !important; }
      #bundle-selector .swatch-circle.color-bez           { background: #cdb497 !important; }
      #bundle-selector .swatch-circle.color-maslinasta    { background: #5b6b2f !important; }
      #bundle-selector .swatch-circle.color-tirkizna      { background: #4fd1c0 !important; }
      #bundle-selector .swatch-circle.color-nebeskoplava  { background: #4fb3ea !important; }
      #bundle-selector .swatch-circle.color-ruzicasta     { background: #e8458c !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #d6e7e2 !important; background: #f6fbf9 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(15,40,35,.10), 0 2px 6px 2px rgba(15,40,35,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #2b7a6f !important; background: #e8f3f0 !important; }
      #bundle-selector .bundle-option-title { color: #1f2a28 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #2b7a6f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #2b7a6f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #d6e7e2 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #2b7a6f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #6b7a76 !important; }
      #bundle-selector .gck-offer-sub { color: #6b7a76 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #2b7a6f !important; color: #1f2a28 !important; }
      .gck-size-link { color: #2b7a6f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-seatcover' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS SeatCover: barvni poudarek izdelka - topla opečnata (#b5532c) - barvne in zaobljene kartice, 8 barv brisače.
         Izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila moraju postojati i bez prefiksa (inace ostane osnovna tamna boja). */
      .swatch-circle.color-crna                          { background: #1d1d1f !important; }
      .swatch-circle.color-plava                         { background: #1f4fd1 !important; }
      .swatch-circle.color-pjescana                      { background: #b89c80 !important; }
      .swatch-circle.color-koraljna                      { background: #ec6f86 !important; }
      .swatch-circle.color-zelena                        { background: #c4e21b !important; }
      .swatch-circle.color-svijetloplava                 { background: #9fd4f2 !important; }
      .swatch-circle.color-ruzicasta                     { background: #f2a9c2 !important; }
      .swatch-circle.color-maskirna                      { background: linear-gradient(135deg, #8a7a55 0 33%, #d2bf94 33% 66%, #4f4a33 66% 100%) !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #ecd8cc !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #b5532c !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      #bundle-selector .swatch-circle.color-crna          { background: #1d1d1f !important; }
      #bundle-selector .swatch-circle.color-plava         { background: #1f4fd1 !important; }
      #bundle-selector .swatch-circle.color-pjescana      { background: #b89c80 !important; }
      #bundle-selector .swatch-circle.color-koraljna      { background: #ec6f86 !important; }
      #bundle-selector .swatch-circle.color-zelena        { background: #c4e21b !important; }
      #bundle-selector .swatch-circle.color-svijetloplava { background: #9fd4f2 !important; }
      #bundle-selector .swatch-circle.color-ruzicasta     { background: #f2a9c2 !important; }
      #bundle-selector .swatch-circle.color-maskirna      { background: linear-gradient(135deg, #8a7a55 0 33%, #d2bf94 33% 66%, #4f4a33 66% 100%) !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #ecd8cc !important; background: #fdf7f3 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(60,30,15,.10), 0 2px 6px 2px rgba(60,30,15,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #b5532c !important; background: #f9ece5 !important; }
      #bundle-selector .bundle-option-title { color: #2b211c !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #b5532c !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #b5532c !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #ecd8cc !important; }
      #bundle-selector .bundle-total-line .line-total { color: #b5532c !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #7a6a62 !important; }
      #bundle-selector .gck-offer-sub { color: #7a6a62 !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #b5532c !important; color: #2b211c !important; }
      .gck-size-link { color: #b5532c !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-slippers' ), 'product_cat', $product_id ) ) : $nsl_sw = get_template_directory_uri() . '/img/slippers/'; ?>
    <style>
      /* NORIKS Slippers: barvni poudarek izdelka - zajbljevo zelena (#5f7f57) - barvne in zaobljene kartice, 11 barv papuc
         (crveni in zeleni karo kot vzorec iz slike img/slippers/sw-*.webp).
         Izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila moraju postojati i bez prefiksa (inace ostane osnovna tamna boja). */
      .swatch-circle.color-zelena                        { background: #6f8a64 !important; }
      .swatch-circle.color-plava                         { background: #34497a !important; }
      .swatch-circle.color-smeda                         { background: #6e584b !important; }
      .swatch-circle.color-siva                          { background: #707074 !important; }
      .swatch-circle.color-ljubicasta                    { background: #866b82 !important; }
      .swatch-circle.color-crvena                        { background: #b0101f !important; }
      .swatch-circle.color-crna                          { background: #1b1b1d !important; }
      .swatch-circle.color-roza                          { background: #e08c96 !important; }
      .swatch-circle.color-narancasta                    { background: #d4552a !important; }
      .swatch-circle.color-crveni-karo                   { background: #b51d23 url('<?php echo esc_url( $nsl_sw . 'sw-crveni-karo.webp' ); ?>') center / cover no-repeat !important; }
      .swatch-circle.color-zeleni-karo                   { background: #1f4a36 url('<?php echo esc_url( $nsl_sw . 'sw-zeleni-karo.webp' ); ?>') center / cover no-repeat !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #d6e2d0 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #5f7f57 !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.14); }
      #bundle-selector .swatch-circle.color-zelena        { background: #6f8a64 !important; }
      #bundle-selector .swatch-circle.color-plava         { background: #34497a !important; }
      #bundle-selector .swatch-circle.color-smeda         { background: #6e584b !important; }
      #bundle-selector .swatch-circle.color-siva          { background: #707074 !important; }
      #bundle-selector .swatch-circle.color-ljubicasta    { background: #866b82 !important; }
      #bundle-selector .swatch-circle.color-crvena        { background: #b0101f !important; }
      #bundle-selector .swatch-circle.color-crna          { background: #1b1b1d !important; }
      #bundle-selector .swatch-circle.color-roza          { background: #e08c96 !important; }
      #bundle-selector .swatch-circle.color-narancasta    { background: #d4552a !important; }
      #bundle-selector .swatch-circle.color-crveni-karo   { background: #b51d23 url('<?php echo esc_url( $nsl_sw . 'sw-crveni-karo.webp' ); ?>') center / cover no-repeat !important; }
      #bundle-selector .swatch-circle.color-zeleni-karo   { background: #1f4a36 url('<?php echo esc_url( $nsl_sw . 'sw-zeleni-karo.webp' ); ?>') center / cover no-repeat !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #d6e2d0 !important; background: #f7faf5 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(30,45,25,.10), 0 2px 6px 2px rgba(30,45,25,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #5f7f57 !important; background: #eaf1e6 !important; }
      #bundle-selector .bundle-option-title { color: #26302a !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #5f7f57 !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #5f7f57 !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #d6e2d0 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #5f7f57 !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #66705f !important; }
      #bundle-selector .gck-offer-sub { color: #66705f !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #5f7f57 !important; color: #26302a !important; }
      .gck-size-link { color: #5f7f57 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-anklesleeve' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS AnkleSleeve: barvni poudarek izdelka - temno modra (#24476b) - barvne in zaobljene kartice,
         ena barva (crna, brez izbirnika), en izbirnik velicine S/M/L. */
      #bundle-selector .bundle-option {
          border: 2px solid #d6e0ea !important; background: #f6f9fc !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(20,40,70,.10), 0 2px 6px 2px rgba(20,40,70,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #24476b !important; background: #e8eff6 !important; }
      #bundle-selector .bundle-option-title { color: #1c2733 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #24476b !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #24476b !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #d6e0ea !important; }
      #bundle-selector .bundle-total-line .line-total { color: #24476b !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #5d6b7a !important; }
      #bundle-selector .gck-offer-sub { color: #5d6b7a !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #24476b !important; color: #1c2733 !important; }
      .gck-size-link { color: #24476b !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-corksandals' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS CorkSandals: barvni poudarek izdelka - toplo plutasta (#9e7446) - barvne in zaobljene kartice, 5 barv sandal.
         Izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila moraju postojati i bez prefiksa (inace ostane osnovna tamna boja). */
      .swatch-circle.color-smeda                         { background: #7c6155 !important; }
      .swatch-circle.color-sivosmeda                     { background: #d9c2a3 !important; }
      .swatch-circle.color-bez                           { background: #cab6a8 !important; }
      .swatch-circle.color-crna                          { background: #28252a !important; }
      .swatch-circle.color-bijela                        { background: #ffffff !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #eadccb !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #9e7446 !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.14); }
      #bundle-selector .swatch-circle.color-smeda         { background: #7c6155 !important; }
      #bundle-selector .swatch-circle.color-sivosmeda     { background: #d9c2a3 !important; }
      #bundle-selector .swatch-circle.color-bez           { background: #cab6a8 !important; }
      #bundle-selector .swatch-circle.color-crna          { background: #28252a !important; }
      #bundle-selector .swatch-circle.color-bijela        { background: #ffffff !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #eadccb !important; background: #fcf8f3 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(60,40,20,.10), 0 2px 6px 2px rgba(60,40,20,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #9e7446 !important; background: #f5ebdf !important; }
      #bundle-selector .bundle-option-title { color: #2e241c !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #9e7446 !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #9e7446 !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #eadccb !important; }
      #bundle-selector .bundle-total-line .line-total { color: #9e7446 !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #7a6b5e !important; }
      #bundle-selector .gck-offer-sub { color: #7a6b5e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #9e7446 !important; color: #2e241c !important; }
      .gck-size-link { color: #9e7446 !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-titaniumpan' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS TitaniumPan: privzeta topla rjava paleta NORIKS (#a9683f) - barvne in zaobljene kartice, en izbirnik (velicina). */
      #bundle-selector .bundle-option {
          border: 2px solid #ecdfd3 !important; background: #fdfaf7 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #a9683f !important; background: #f7f2ec !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #ecdfd3 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-raincoat' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Raincoat: privzeta topla rjava paleta NORIKS (kot orto-hands, #a9683f) - barvne in zaobljene kartice.
         Izbornik boje cita nijansu s probnog elementa IZVAN #bundle-selector,
         zato ista pravila moraju postojati i bez prefiksa (inace ostane osnovna tamna boja). */
      .swatch-circle.color-crna                         { background: #1d1d1f !important; }
      .swatch-circle.color-bordo                        { background: #5a1f2b !important; }
      .swatch-circle.color-tamnocrvena                  { background: #7d2023 !important; }
      .swatch-circle.color-smeda                        { background: #4a3328 !important; }
      .swatch-circle.color-sivosmeda                    { background: #b3a596 !important; }
      .swatch-circle.color-biserna                      { background: #e8e1d4 !important; }
      .swatch-circle.color-svijetloruzicasta            { background: #ecd9d6 !important; }
      .swatch-circle.color-tamnoplava                   { background: #232a3d !important; }
      .swatch-circle.color-svijetlozuta                 { background: #f2e6b0 !important; }

      #bundle-selector .color-swatches { display: flex !important; gap: 10px; flex-wrap: wrap; }
      #bundle-selector .color-swatches .swatch { width: 44px !important; height: 44px !important; border-radius: 50% !important;
          border: 2px solid #ecdfd3 !important; background: #fff; }
      #bundle-selector .color-swatches .swatch.active { border-color: #a9683f !important; transform: scale(1.06); }
      #bundle-selector .color-swatches .swatch-circle { width: 32px !important; height: 32px !important; border-radius: 50% !important;
          box-shadow: inset 0 0 0 1px rgba(0,0,0,.10); }
      #bundle-selector .swatch-circle.color-crna               { background: #1d1d1f !important; }
      #bundle-selector .swatch-circle.color-bordo              { background: #5a1f2b !important; }
      #bundle-selector .swatch-circle.color-tamnocrvena        { background: #7d2023 !important; }
      #bundle-selector .swatch-circle.color-smeda              { background: #4a3328 !important; }
      #bundle-selector .swatch-circle.color-sivosmeda          { background: #b3a596 !important; }
      #bundle-selector .swatch-circle.color-biserna            { background: #e8e1d4 !important; }
      #bundle-selector .swatch-circle.color-svijetloruzicasta  { background: #ecd9d6 !important; }
      #bundle-selector .swatch-circle.color-tamnoplava         { background: #232a3d !important; }
      #bundle-selector .swatch-circle.color-svijetlozuta       { background: #f2e6b0 !important; }
      #bundle-selector .bundle-option {
          border: 2px solid #ecdfd3 !important; background: #fdfaf7 !important; border-radius: 8px !important;
          box-shadow: 0 1px 2px rgba(40,25,15,.10), 0 2px 6px 2px rgba(40,25,15,.06) !important; }
      #bundle-selector .bundle-option.active { border-color: #a9683f !important; background: #f7f2ec !important; }
      #bundle-selector .bundle-option-title { color: #231d19 !important; }
      #bundle-selector .bundle-option input[type="radio"] { border-color: #a9683f !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #a9683f !important; }
      #bundle-selector .bundle-option .gck-per-chip { background: #c00 !important; }
      #bundle-selector .bundle-option .gck-discount-badge { background: #2e7d32 !important; }
      #bundle-selector .bundle-pairs { border-top-color: #ecdfd3 !important; }
      #bundle-selector .bundle-total-line .line-total { color: #a9683f !important; }
      #bundle-selector .bundle-total-line .gck-regular-price { color: #8a7a6e !important; }
      #bundle-selector .gck-offer-sub { color: #8a7a6e !important; }
      #bundle-selector .bundle-pair select,
      #bundle-selector .bundle-pair .gck-extra-select { border-color: #a9683f !important; color: #231d19 !important; }
      .gck-size-link { color: #a9683f !important; }
    </style>
    <?php endif; ?>

    <?php if ( has_term( array( 'orto-acryliques' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS Flomasteri: kartice ponud kot na originalu (monpetitcurieux.fr) - sličica kompleta, naslov + podnaslov,
         cena desno s prečrtano pod njo, oznaka "Paket" nad izbirnikom, modri rob, značka na 2. kartici. */
      #bundle-selector .bundle-option {
          display: grid !important; grid-template-columns: auto 56px minmax(0,1fr) auto; grid-template-rows: auto auto auto;
          column-gap: 12px; row-gap: 0; align-items: center; padding: 14px 16px !important;
          border: 1.5px solid #cfe2f1 !important; background: #f7fbfe !important; border-radius: 10px !important;
      }
      #bundle-selector .bundle-option.active { border-color: #2f8fd0 !important; background: #fff !important; box-shadow: 0 0 0 3px rgba(47,143,208,.10); }
      #bundle-selector .bundle-option > input[type="radio"] { grid-column: 1; grid-row: 1 / span 2; align-self: center !important; accent-color: #2f8fd0; border-color: #2f8fd0 !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #2f8fd0 !important; }
      #bundle-selector .bundle-option .gck-offer-img { grid-column: 2; grid-row: 1 / span 2; width: 56px; height: 56px; object-fit: contain; display: block; border-radius: 6px; background: #fff; align-self: center !important; }
      #bundle-selector .bundle-option .gck-offer-head { grid-column: 3; grid-row: 1; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; line-height: 1.2; }
      #bundle-selector .bundle-option .bundle-option-title { font-size: 16px; font-weight: 800; color: #1d2b4f; }
      #bundle-selector .bundle-option .gck-offer-sub { grid-column: 3; grid-row: 2; margin: 2px 0 0 !important; font-size: 12.5px; line-height: 1.25; color: #6b7785; }
      #bundle-selector .bundle-option .bundle-total-line { grid-column: 4; grid-row: 1 / span 2; display: flex !important; flex-direction: column; align-items: flex-end; gap: 2px; margin: 0 !important; text-align: right; }
      #bundle-selector .bundle-option .bundle-total-line .line-total { font-size: 18px; font-weight: 800; color: #1d2b4f; order: 1; }
      #bundle-selector .bundle-option .bundle-total-line .gck-regular-price { font-size: 13px; color: #c0392b; margin: 0 !important; order: 2; }
      #bundle-selector .bundle-option .bundle-total-line > span:not(.line-total):not(.gck-regular-price) { display: none !important; }
      #bundle-selector .bundle-option .gck-per-chip, #bundle-selector .bundle-option .gck-discount-badge { display: none !important; }
      #bundle-selector .bundle-option > br, #bundle-selector .bundle-option .gck-hl-break { display: none !important; }
      /* izbirnik paketa pod naslovom, z oznako "Paket" kot na originalu */
      #bundle-selector .bundle-option .bundle-pairs { grid-column: 1 / -1; grid-row: 3; margin: 12px 0 0 !important; padding: 0 !important; display: flex !important; flex-wrap: wrap; gap: 8px; align-items: flex-end; }
      #bundle-selector .bundle-option .bundle-pairs::before { content: "Paket"; flex-basis: 100%; font-size: 12.5px; color: #4a5563; margin: 0 0 -2px; }
      #bundle-selector .bundle-option:not(.active) .bundle-pairs { display: none !important; }
      #bundle-selector .bundle-option .gck-size-select { font-size: 13.5px !important; padding: 6px 28px 6px 10px !important; min-height: 0 !important; height: auto !important; border-radius: 6px !important; border: 1px solid #cfd8e3 !important; background-color: #fff !important; width: auto !important; }
      #bundle-selector label.bundle-option ~ label.bundle-option { margin-top: 18px !important; }
      /* samo ena značka: "NAJBOLJA PONUDA" na 2. kartici (svetlo modra kot na originalu) */
      #bundle-selector .gck-popular-badge-2 { display: none !important; }
      #bundle-selector .gck-popular-badge {
          position: absolute !important; top: 0 !important; right: 18px !important; left: auto !important; transform: translateY(-50%) !important;
          background: #8fd0f5 !important; color: #fff !important; font-size: 11px !important; font-weight: 800 !important; letter-spacing: .5px !important;
          height: 22px !important; line-height: 22px !important; padding: 0 14px !important; border-radius: 4px !important; text-transform: uppercase; z-index: 3;
      }
      #bundle-selector .gck-popular-badge:not(.gck-popular-badge--offer) { display: none !important; }
      #bundle-selector .bundle-option .bundle-option-content { margin: 0 !important; padding: 0 !important; }
      @media (max-width: 560px) {
          #bundle-selector .bundle-option { grid-template-columns: auto 48px minmax(0,1fr) auto; column-gap: 10px; padding: 12px !important; }
          #bundle-selector .bundle-option .gck-offer-img { width: 48px; height: 48px; }
          #bundle-selector .bundle-option .bundle-option-title { font-size: 14.5px; }
          #bundle-selector .bundle-option .bundle-total-line .line-total { font-size: 16px; }
      }
    </style>
    <?php endif; ?>
    <?php if ( has_term( array( 'orto-seal' ), 'product_cat', $product_id ) ) : ?>
    <style>
      /* NORIKS ChefSeal: kartica ponude sa slicicom paketa, kao na referenci. */
      #bundle-selector .bundle-option {
          display: grid !important;
          grid-template-columns: auto 76px minmax(0,1fr) auto;
          grid-template-rows: auto auto;
          column-gap: 12px; row-gap: 0; align-items: center;
          padding: 14px 16px !important;
      }
      #bundle-selector .bundle-option > input[type="radio"] { grid-column: 1; grid-row: 1 / span 2; }
      #bundle-selector .bundle-option .gck-offer-img {
          grid-column: 2; grid-row: 1 / span 2;
          width: 76px; height: 76px; object-fit: contain; display: block;
          background: #fff; border-radius: 8px; border: 1px solid #ececec;
      }
      #bundle-selector .bundle-option .gck-offer-head {
          grid-column: 3; grid-row: 1; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; line-height: 1.15;
      }
      #bundle-selector .bundle-option .bundle-option-title { font-size: 17px; font-weight: 800; letter-spacing: -.01em; }
      #bundle-selector .bundle-option .gck-offer-sub {
          grid-column: 3; grid-row: 2; margin: 2px 0 0 !important; font-size: 13px; line-height: 1.25; color: #6b6b6b;
      }
      #bundle-selector .bundle-option .bundle-total-line {
          grid-column: 4; grid-row: 1 / span 2;
          display: flex !important; flex-direction: column; align-items: flex-end; gap: 2px;
          margin: 0 !important; text-align: right;
      }
      #bundle-selector .bundle-option .bundle-total-line .line-total { font-size: 20px; font-weight: 800; color: #141414; order: 1; }
      #bundle-selector .bundle-option .bundle-total-line .gck-regular-price { font-size: 14px; color: #9aa3ad; margin: 0 !important; order: 2; }
      #bundle-selector .bundle-option .bundle-total-line > span:not(.line-total):not(.gck-regular-price) { display: none !important; }
      /* cijena po komadu je kod jednog uredaja suvisna */
      #bundle-selector .bundle-option .gck-per-chip { display: none !important; }
      #bundle-selector .bundle-option .gck-discount-badge { margin: 0 !important; }
      /* manje praznog prostora ispod sadrzaja kartice */
      #bundle-selector .bundle-option { padding: 13px 16px !important; align-content: center; }
      /* manji razmak izmedu kartica (inline stil je bio 25px) */
      #bundle-selector label.bundle-option ~ label.bundle-option { margin-top: 22px !important; }
      /* znacka na gornjem rubu kartice, tocno po sredini */
      #bundle-selector .gck-popular-badge,
      #bundle-selector .gck-popular-badge-2 {
          position: absolute !important; top: 0 !important; right: 20px !important;
          left: auto !important; bottom: auto !important; margin: 0 !important;
          transform: translateY(-50%) !important;
          display: inline-flex !important; align-items: center; justify-content: center;
          padding: 0 14px !important; height: 25px !important; line-height: 1 !important;
          letter-spacing: 0 !important; font-size: 11.5px !important; font-weight: 800 !important;
          border-radius: 10px !important; white-space: nowrap; z-index: 3;
          max-width: calc(100% - 24px); overflow: hidden; text-overflow: ellipsis;
      }
      /* obje znacke moraju biti identicne — offer znacka je prije imala inline display */
      /* kartica sa znackom dobije prostor gore da znacka ne pada preko naslova */
      #bundle-selector .bundle-option:has(.gck-popular-badge),
      #bundle-selector .bundle-option:has(.gck-popular-badge-2) { padding-top: 18px !important; }
      /* prazni elementi koji su stvarali dodatni red i gurali sadrzaj gore */
      #bundle-selector .bundle-option > br,
      #bundle-selector .bundle-option .gck-hl-break,
      #bundle-selector .bundle-option .bundle-pairs { display: none !important; }
      #bundle-selector .bundle-option > input[type="radio"] { align-self: center !important; }
      #bundle-selector .bundle-option .gck-offer-img { align-self: center !important; }
      #bundle-selector .bundle-option .gck-popular-badge { position: absolute !important; }
      #bundle-selector .bundle-option .bundle-option-content { margin: 0 !important; padding: 0 !important; }
      #bundle-selector .bundle-option .bundle-pairs { margin: 0 !important; padding: 0 !important; }
      #bundle-selector .bundle-option .bundle-pairs:empty,
      #bundle-selector .bundle-option .bundle-pair:empty,
      #bundle-selector .bundle-option .bundle-attr-row:empty { display: none !important; }
      #bundle-selector .bundle-option > *:last-child,
      #bundle-selector .bundle-option .bundle-option-content > *:last-child { margin-bottom: 0 !important; }
      /* rdeci stil kartica — kao na referenci */
      #bundle-selector .bundle-option {
          border: 2px solid #f0d3d7 !important;
          background: #fff !important;
          border-radius: 12px !important;
      }
      #bundle-selector .bundle-option.active {
          border-color: #c3192a !important;
          background: #fff6f7 !important;
          box-shadow: 0 0 0 3px rgba(195,25,42,.08);
      }
      #bundle-selector .bundle-option input[type="radio"] { accent-color: #c3192a; border-color: #c3192a !important; }
      #bundle-selector .bundle-option input[type="radio"]::before { background: #c3192a !important; }
      #bundle-selector .bundle-option .gck-offer-img { border-color: #f0d3d7; }
      /* podnaslov paketa crno */
      #bundle-selector .bundle-option .gck-offer-sub { color: #151515 !important; font-weight: 600; }
      #bundle-selector .gck-popular-badge,
      #bundle-selector .gck-popular-badge-2 { background: #c3192a !important; color: #fff !important; }
      @media (max-width: 560px) {
          #bundle-selector .gck-popular-badge,
          #bundle-selector .gck-popular-badge-2 {
              right: 10px !important; left: auto !important; top: 0 !important;
              transform: translateY(-50%) !important;
              font-size: 10.5px !important; padding: 0 12px !important; height: 23px !important;
              line-height: 1 !important; letter-spacing: 0 !important;
              border-radius: 10px !important; max-width: calc(100% - 40px);
          }
          #bundle-selector .bundle-option:has(.gck-popular-badge),
          #bundle-selector .bundle-option:has(.gck-popular-badge-2) { padding-top: 18px !important; }
          /* na mobilnom bez slicice — vise prostora za naslov i cijenu */
          #bundle-selector .bundle-option .gck-offer-img { display: none !important; }
          #bundle-selector .bundle-option { grid-template-columns: auto minmax(0,1fr) auto; column-gap: 10px; padding: 11px 12px !important; }
          #bundle-selector .bundle-option .gck-offer-head { grid-column: 2; }
          #bundle-selector .bundle-option .gck-offer-sub { grid-column: 2; }
          #bundle-selector .bundle-option .bundle-total-line { grid-column: 3; }
          #bundle-selector .bundle-option .bundle-option-title { font-size: 15px; }
          #bundle-selector .bundle-option .gck-offer-sub { font-size: 12px; }
          #bundle-selector .bundle-option .bundle-total-line .line-total { font-size: 16.5px; }
          #bundle-selector .bundle-option .bundle-total-line .gck-regular-price { font-size: 12.5px; }
      }
    </style>
    <?php endif; ?>

    <?php if ( $gck_premium_cards ) : ?>
    <style>
      /* Premium kartice ponud (David 29.10.): slicica izdelka, opisni naslov, Ustedite X €, cena desno - kot Kaching na originalih. */
      #bundle-selector label.bundle-option.gck-prem {
          display: grid !important;
          grid-template-columns: auto 64px minmax(0,1fr) auto;
          grid-template-rows: auto auto;
          column-gap: 12px; row-gap: 0; align-items: center;
          padding: 14px 16px !important;
          border: 2px solid #ece4e4 !important; background: #fff !important; border-radius: 14px !important;
          box-shadow: 0 1px 3px rgba(0,0,0,.04);
      }
      #bundle-selector label.bundle-option.gck-prem.active {
          border-color: #c3192a !important; background: #fff7f7 !important;
          box-shadow: 0 0 0 3px rgba(195,25,42,.08);
      }
      #bundle-selector label.gck-prem > input[type="radio"] { grid-column: 1; grid-row: 1 / span 2; align-self: center !important; accent-color: #c3192a; margin: 0 !important; }
      #bundle-selector label.gck-prem .gck-offer-img {
          grid-column: 2; grid-row: 1 / span 2; align-self: center !important;
          width: 64px; height: 64px; object-fit: contain; display: block;
          background: #fff; border-radius: 10px; border: 1px solid #f0e6e6;
      }
      #bundle-selector label.gck-prem .gck-offer-head {
          grid-column: 3; grid-row: 1; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; line-height: 1.2; margin: 0 !important;
      }
      #bundle-selector label.gck-prem .bundle-option-title { font-size: 16.5px; font-weight: 800; letter-spacing: -.01em; color: #141414; }
      #bundle-selector label.gck-prem .gck-offer-prices { display: inline-flex; align-items: center; margin: 0 !important; }
      #bundle-selector label.gck-prem .gck-per-chip,
      #bundle-selector label.gck-prem .gck-hl-break,
      #bundle-selector label.gck-prem > br { display: none !important; }
      #bundle-selector label.gck-prem .gck-discount-badge { margin: 0 !important; }
      #bundle-selector label.gck-prem .gck-offer-sub {
          grid-column: 3; grid-row: 2; display: flex !important; flex-direction: column; gap: 1px;
          margin: 3px 0 0 !important; font-size: 13px; line-height: 1.3; color: #555 !important; font-weight: 500;
      }
      #bundle-selector label.gck-prem .gck-offer-save { color: #1f8a4c; font-weight: 700; font-size: 13px; }
      #bundle-selector label.gck-prem .bundle-total-line {
          grid-column: 4; grid-row: 1 / span 2;
          display: flex !important; flex-direction: column; align-items: flex-end; gap: 2px;
          margin: 0 !important; text-align: right;
      }
      #bundle-selector label.gck-prem .bundle-total-line .line-total { font-size: 20px; font-weight: 800; color: #141414; order: 1; }
      #bundle-selector label.gck-prem .bundle-total-line .gck-regular-price { font-size: 14px; color: #9aa3ad; text-decoration: line-through; margin: 0 !important; order: 2; }
      #bundle-selector label.gck-prem .bundle-total-line > span:not(.line-total):not(.gck-regular-price) { display: none !important; }
      /* izbirniki (velicina/boja) v izbrani kartici cez celo sirino pod vsebino */
      #bundle-selector label.gck-prem .bundle-pairs { grid-column: 2 / -1; grid-row: 3; margin: 10px 0 0 !important; }
      #bundle-selector label.gck-prem .bundle-pairs:empty { display: none !important; }
      #bundle-selector label.gck-prem .bundle-pairs > small { display: none !important; }
      #bundle-selector label.gck-prem ~ label.gck-prem { margin-top: 20px !important; }
      #bundle-selector label.gck-prem .gck-popular-badge,
      #bundle-selector label.gck-prem .gck-popular-badge-2 {
          position: absolute !important; top: 0 !important; right: 18px !important; left: auto !important; bottom: auto !important; margin: 0 !important;
          transform: translateY(-50%) !important;
          display: inline-flex !important; align-items: center; justify-content: center;
          padding: 0 12px !important; height: 24px !important; line-height: 1 !important;
          font-size: 11px !important; font-weight: 800 !important; letter-spacing: .02em !important;
          border-radius: 999px !important; white-space: nowrap; z-index: 3;
          background: #c3192a !important; color: #fff !important;
      }
      #bundle-selector label.gck-prem:has(.gck-popular-badge),
      #bundle-selector label.gck-prem:has(.gck-popular-badge-2) { padding-top: 18px !important; }
      @media (max-width: 560px) {
          #bundle-selector label.bundle-option.gck-prem { grid-template-columns: auto 52px minmax(0,1fr) auto; column-gap: 10px; padding: 12px 12px !important; }
          #bundle-selector label.gck-prem .gck-offer-img { width: 52px; height: 52px; }
          #bundle-selector label.gck-prem .bundle-option-title { font-size: 15px; }
          #bundle-selector label.gck-prem .gck-offer-sub,
          #bundle-selector label.gck-prem .gck-offer-save { font-size: 13px; }
          #bundle-selector label.gck-prem .bundle-total-line .line-total { font-size: 17px; }
          #bundle-selector label.gck-prem .bundle-total-line .gck-regular-price { font-size: 12.5px; }
          #bundle-selector label.gck-prem .bundle-pairs { grid-column: 1 / -1; }
      }
    </style>
    <?php endif; ?>

    <?php
    // Polar NORIKS Cloth: kartica ponude kao na referenci — naslov i naziv paketa lijevo,
    // cijena desno u istom redu, precrtana stara cijena ispod nje.
    if ( has_term( array( 'orto-cloath' ), 'product_cat', $product_id ) ) :
    ?>
        <style>
          #bundle-selector .bundle-option {
              display: grid !important;
              grid-template-columns: auto minmax(0,1fr) auto;
              grid-template-rows: auto auto;
              column-gap: 10px;
              row-gap: 0;
              align-items: center;
              padding: 14px 16px !important;
          }
          #bundle-selector .bundle-option > input[type="radio"] { grid-column: 1; grid-row: 1 / span 2; }
          #bundle-selector .bundle-option .gck-offer-head { grid-column: 2; grid-row: 1; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; line-height: 1.15; }
          #bundle-selector .bundle-option .bundle-option-title { font-size: 17px; font-weight: 800; letter-spacing: -.01em; line-height: 1.15; }
          #bundle-selector .bundle-option .gck-offer-sub { grid-column: 2; grid-row: 2; margin: 1px 0 0 !important; font-size: 13px; line-height: 1.25; color: #6b6b6b; }
          #bundle-selector .bundle-option .gck-offer-prices { display: inline-flex; align-items: center; gap: 8px; position: relative; top: -2px; }
          #bundle-selector .bundle-option .gck-per-chip,
          #bundle-selector .bundle-option .gck-discount-badge { margin: 0 !important; }
          #bundle-selector .bundle-option .bundle-total-line {
              grid-column: 3; grid-row: 1 / span 2;
              display: flex !important; flex-direction: column; align-items: flex-end; gap: 2px;
              margin: 0 !important; text-align: right;
          }
          #bundle-selector .bundle-option .bundle-total-line .line-total { font-size: 20px; font-weight: 800; color: #141414; order: 1; }
          #bundle-selector .bundle-option .bundle-total-line .gck-regular-price { font-size: 14px; margin: 0 !important; order: 2; }
          /* referenca nema "Ukupno:", ni cijene po komadu ni postotka u kartici */
          #bundle-selector .bundle-option .bundle-total-line > span:not(.line-total):not(.gck-regular-price) { display: none !important; }
          #bundle-selector .bundle-option br { display: none !important; }
          #bundle-selector .gck-offer-tag {
              display: inline-block; margin-left: 8px; background: #ececec; color: #333;
              font-size: 12px; font-weight: 700; padding: 2px 9px; border-radius: 999px; vertical-align: middle;
          }
          #bundle-selector .gck-popular-badge { top: -13px; right: 10px; transform: none; border-radius: 8px; font-size: 12px; font-weight: 800; letter-spacing: .02em; padding: 4px 14px; }
          @media (max-width: 520px) {
              #bundle-selector .bundle-option { padding: 12px 8px !important; column-gap: 6px; }
              #bundle-selector .bundle-option .bundle-option-title { font-size: 15.5px; }
              #bundle-selector .bundle-option .gck-offer-sub { font-size: 12.5px; }
              #bundle-selector .bundle-option .bundle-total-line .line-total { font-size: 15.5px; }
              #bundle-selector .bundle-option .bundle-total-line .gck-regular-price { font-size: 12px; margin: 0 !important; }
              #bundle-selector .gck-popular-badge { right: 8px; font-size: 11px; padding: 2px 10px; }
          }
        </style>
    <?php endif; ?>

    <?php
    // NORIKS BRA: uzorak boje je fotografija proizvoda u toj boji (mijenja se s odabirom).
    if ( has_term( array( 'orto-bra', 'orto-ondersteun' ), 'product_cat', $product_id ) ) :
      $bra_img = get_template_directory_uri() . '/img/bra/';
    ?>
        <style>
          .swatch-circle.color-bez,
          .swatch-circle.color-crna,
          .swatch-circle.color-leopard { background-size: cover !important; background-position: center !important; }
          .swatch-circle.color-bez     { background-image: url('<?php echo esc_url( $bra_img . 'bra-sw-bez-v2.webp' ); ?>') !important; }
          .swatch-circle.color-crna    { background-image: url('<?php echo esc_url( $bra_img . 'bra-sw-crna-v2.webp' ); ?>') !important; }
          .swatch-circle.color-leopard { background-image: url('<?php echo esc_url( $bra_img . 'bra-sw-leopard-v2.webp' ); ?>') !important; }
        </style>
    <?php endif; ?>

    <?php
    // NORIKS Cloud: zelena shema izbornika ponuda + sličica paketa u kartici (kao na referenci).
    if ( has_term( array( 'orto-cloud', 'orto-snore' ), 'product_cat', $product_id ) ) :
    ?>
        <style>
          /* Kartica ponude 1:1 po referenci: slicica lijevo, naslov, podnaslov + postotak,
             pa cijena i precrtana stara cijena — sve lijevo poravnato. Radio je skriven. */
          #bundle-selector .bundle-option {
              display: grid !important;
              grid-template-columns: auto minmax(0,1fr) auto;
              column-gap: 12px; row-gap: 3px;
              align-items: center;
              padding: 13px 16px !important;
              border: 1px solid #e3e6ea !important;
              border-radius: 10px !important;
              background-color: #fff !important;
              background-image: none !important;
          }
          #bundle-selector .bundle-option.active { border-color: #12233b !important; background-color: #f2f6fb !important; }
          #bundle-selector .bundle-option > input[type="radio"] { grid-column: 1; grid-row: 1 / span 2; margin: 0 !important; }
          /* naslov i cijena po komadu u ISTOM redu */
          #bundle-selector .bundle-option .gck-offer-head {
              grid-column: 2; grid-row: 1 / span 2; align-self: center;
              display: flex; align-items: center; gap: 8px; flex-wrap: nowrap; line-height: 1.2; min-width: 0;
          }
          #bundle-selector .bundle-option .bundle-option-title {
              font-size: 15.5px; font-weight: 700; color: #141414; line-height: 1.25;
          }
          #bundle-selector .bundle-option .gck-offer-sub { display: none !important; }
          #bundle-selector .bundle-option .gck-offer-prices { display: inline-flex; align-items: center; gap: 6px; flex-wrap: nowrap; white-space: nowrap; }
          #bundle-selector .bundle-option .bundle-option-title { white-space: nowrap; }
          #bundle-selector .bundle-option .bundle-total-line {
              grid-column: 3; grid-row: 1 / span 2; align-self: center;
              display: flex !important; flex-direction: column; align-items: flex-end; gap: 1px;
              margin: 0 !important; text-align: right; white-space: nowrap;
          }
          #bundle-selector .bundle-option .bundle-total-line .line-total { font-size: 18px; font-weight: 800; color: #141414; order: 1; }
          #bundle-selector .bundle-option .bundle-total-line .gck-regular-price { font-size: 13.5px; color: #9aa3ad; margin: 0 !important; order: 2; }
          #bundle-selector .bundle-option .bundle-total-line > span:not(.line-total):not(.gck-regular-price) { display: none !important; }
          #bundle-selector .bundle-option br { display: none !important; }

          /* svijetli cipovi, kao na referenci */
          /* samo cijena po komadu — bez precrtane stare cijene i bez postotka */
          #bundle-selector .gck-per-chip {
              background: #e6effb !important; padding: 5px 11px !important;
              border-radius: 4px !important; margin: 0 !important;
          }
          #bundle-selector .gck-per-chip .gck-per-old { display: none !important; }
          #bundle-selector .gck-per-chip .gck-per-new {
              color: #12233b !important; font-size: 12.5px !important; font-weight: 700 !important;
              text-decoration: none !important; opacity: 1 !important;
          }
          /* mali zeleni cip s popustom, kao na referenci */
          #bundle-selector .gck-discount-badge {
              display: inline-block !important;
              background: #e3f4e8 !important; color: #1e6b3f !important;
              font-size: 12.5px !important; font-weight: 700 !important; padding: 5px 11px !important;
              border-radius: 4px !important; margin: 0 !important; border: 0 !important;
          }
          #bundle-selector .bundle-option input[type="radio"] { border-color: #12233b !important; accent-color: #12233b !important; }
          #bundle-selector .bundle-option input[type="radio"]::before { background: #12233b !important; }
          #bundle-selector .bundle-pairs { border-top-color: #d5e1f0 !important; }

          /* crni kartus iznad kartice, desno — kao na referenci */
          #bundle-selector .gck-popular-badge {
              background: #12233b !important; color: #fff !important;
              top: -12px !important; right: 10px !important; left: auto !important; transform: none !important;
              border-radius: 6px !important; font-size: 11.5px !important; font-weight: 800 !important;
              letter-spacing: .04em !important; padding: 4px 12px !important;
          }



          /* traka "Ogranicena zaliha": svijetlo plava umjesto crvene */
          .gck-countdown { background: #eef4fb !important; border-color: #d5e1f0 !important; border-left-color: #2f6fd0 !important; }
          .gck-countdown__head, .gck-countdown__head * { color: #12233b !important; }
          .gck-countdown__body, .gck-countdown__body strong,
          .gck-countdown__timer { color: #2f6fd0 !important; }

          @media (max-width: 520px) {
              #bundle-selector .bundle-option { padding: 12px 10px !important; column-gap: 8px; }
              #bundle-selector .bundle-option .bundle-option-title { font-size: 14.5px; }
              #bundle-selector .bundle-option .gck-offer-sub { font-size: 12.5px; }
              #bundle-selector .gck-per-chip, #bundle-selector .gck-discount-badge { font-size: 11px !important; padding: 4px 8px !important; }
          }
        </style>
    <?php endif; ?>

<?php
    // NORIKS KneeHeat: iste kartice ponuda kao Cloud, u bojama proizvoda.
    if ( has_term( array( 'orto-kneeheat' ), 'product_cat', $product_id ) ) :
    ?>
        <style>
          /* Kartica ponude 1:1 po referenci: slicica lijevo, naslov, podnaslov + postotak,
             pa cijena i precrtana stara cijena — sve lijevo poravnato. Radio je skriven. */
          #bundle-selector .bundle-option {
              display: grid !important;
              grid-template-columns: auto minmax(0,1fr) auto;
              column-gap: 12px; row-gap: 3px;
              align-items: center;
              padding: 13px 16px !important;
              border: 1px solid #e3e6ea !important;
              border-radius: 10px !important;
              background-color: #fff !important;
              background-image: none !important;
          }
          #bundle-selector .bundle-option.active { border-color: #a8500f !important; background-color: #fdf3ec !important; }
          #bundle-selector .bundle-option > input[type="radio"] { grid-column: 1; grid-row: 1 / span 2; margin: 0 !important; }
          /* naslov i cijena po komadu u ISTOM redu */
          #bundle-selector .bundle-option .gck-offer-head {
              grid-column: 2; grid-row: 1 / span 2; align-self: center;
              display: flex; align-items: center; gap: 8px; flex-wrap: nowrap; line-height: 1.2; min-width: 0;
          }
          #bundle-selector .bundle-option .bundle-option-title {
              font-size: 15.5px; font-weight: 700; color: #141414; line-height: 1.25;
          }
          #bundle-selector .bundle-option .gck-offer-sub { display: none !important; }
          #bundle-selector .bundle-option .gck-offer-prices { display: inline-flex; align-items: center; gap: 6px; flex-wrap: nowrap; white-space: nowrap; }
          #bundle-selector .bundle-option .bundle-option-title { white-space: nowrap; }
          #bundle-selector .bundle-option .bundle-total-line {
              grid-column: 3; grid-row: 1 / span 2; align-self: center;
              display: flex !important; flex-direction: column; align-items: flex-end; gap: 1px;
              margin: 0 !important; text-align: right; white-space: nowrap;
          }
          #bundle-selector .bundle-option .bundle-total-line .line-total { font-size: 18px; font-weight: 800; color: #141414; order: 1; }
          #bundle-selector .bundle-option .bundle-total-line .gck-regular-price { font-size: 13.5px; color: #9aa3ad; margin: 0 !important; order: 2; }
          #bundle-selector .bundle-option .bundle-total-line > span:not(.line-total):not(.gck-regular-price) { display: none !important; }
          #bundle-selector .bundle-option br { display: none !important; }

          /* svijetli cipovi, kao na referenci */
          /* samo cijena po komadu — bez precrtane stare cijene i bez postotka */
          #bundle-selector .gck-per-chip {
              background: #fbe7d8 !important; padding: 5px 11px !important;
              border-radius: 4px !important; margin: 0 !important;
          }
          #bundle-selector .gck-per-chip .gck-per-old { display: none !important; }
          #bundle-selector .gck-per-chip .gck-per-new {
              color: #a8500f !important; font-size: 12.5px !important; font-weight: 700 !important;
              text-decoration: none !important; opacity: 1 !important;
          }
          /* mali zeleni cip s popustom, kao na referenci */
          #bundle-selector .gck-discount-badge {
              display: inline-block !important;
              background: #e3f4e8 !important; color: #1e6b3f !important;
              font-size: 12.5px !important; font-weight: 700 !important; padding: 5px 11px !important;
              border-radius: 4px !important; margin: 0 !important; border: 0 !important;
          }
          #bundle-selector .bundle-option input[type="radio"] { border-color: #a8500f !important; accent-color: #a8500f !important; }
          #bundle-selector .bundle-option input[type="radio"]::before { background: #a8500f !important; }
          #bundle-selector .bundle-pairs { border-top-color: #f0dccb !important; }

          /* crni kartus iznad kartice, desno — kao na referenci */
          #bundle-selector .gck-popular-badge {
              background: #a8500f !important; color: #fff !important;
              top: -12px !important; right: 10px !important; left: auto !important; transform: none !important;
              border-radius: 6px !important; font-size: 11.5px !important; font-weight: 800 !important;
              letter-spacing: .04em !important; padding: 4px 12px !important;
          }



          /* traka "Ogranicena zaliha": svijetlo plava umjesto crvene */
          .gck-countdown { background: #eef4fb !important; border-color: #f0dccb !important; border-left-color: #2f6fd0 !important; }
          .gck-countdown__head, .gck-countdown__head * { color: #a8500f !important; }
          .gck-countdown__body, .gck-countdown__body strong,
          .gck-countdown__timer { color: #2f6fd0 !important; }

          @media (max-width: 520px) {
              #bundle-selector .bundle-option { padding: 12px 10px !important; column-gap: 8px; }
              #bundle-selector .bundle-option .bundle-option-title { font-size: 14.5px; }
              #bundle-selector .bundle-option .gck-offer-sub { font-size: 12.5px; }
              #bundle-selector .gck-per-chip, #bundle-selector .gck-discount-badge { font-size: 11px !important; padding: 4px 8px !important; }
          }
        </style>
    <?php endif; ?>

    <?php
    // NORIKS SNORE: plava shema umjesto narancaste/crvene (uskladena s proizvodom).
    if ( has_term( array( 'orto-snore' ), 'product_cat', $product_id ) ) :
    ?>
        <style>
          /* traka "Ogranicena zaliha": plava umjesto crvene */
          .gck-countdown { background: #eef4fb !important; border-color: #cfe0f0 !important; border-left-color: #1e6fc4 !important; }
          .gck-countdown__head, .gck-countdown__head * { color: #0b2a4a !important; }
          .gck-countdown__body { color: #24384b !important; }
          .gck-countdown__body strong,
          .gck-countdown__timer { color: #1e6fc4 !important; }

          /* izbornik ponuda u istoj plavoj shemi */
          #bundle-selector .bundle-option.active { border-color: #1e6fc4 !important; background-color: #eef4fb !important; }
          #bundle-selector .bundle-option input[type="radio"] { border-color: #1e6fc4 !important; accent-color: #1e6fc4 !important; }
          #bundle-selector .bundle-option input[type="radio"]::before { background: #1e6fc4 !important; }
          #bundle-selector .gck-per-chip { background: #0b2a4a !important; }
          #bundle-selector .gck-discount-badge { background: #1e6fc4 !important; }
          #bundle-selector .bundle-pairs { border-top-color: #cfe0f0 !important; }
          #bundle-selector .gck-popular-badge { background: #0b2a4a !important; color: #fff !important; }
          #bundle-selector .gck-per-chip { background: #e6effb !important; }
          #bundle-selector .gck-per-chip .gck-per-new { color: #0b2a4a !important; }
          #bundle-selector .gck-discount-badge { background: #e3f4e8 !important; color: #1e6b3f !important; }
        </style>
    <?php endif; ?>

    <?php
    // NORIKS HYD: plava shema izbornika ponuda (uskladena s bocom), umjesto narancaste.
    if ( has_term( array( 'orto-hyd' ), 'product_cat', $product_id ) ) :
    ?>
        <style>
          #bundle-selector .bundle-option.active { border-color: #2e7fd4 !important; background: #2e7fd414 !important; }
          #bundle-selector .bundle-option input[type="radio"] { border-color: #2e7fd4 !important; }
          #bundle-selector .bundle-option input[type="radio"]::before { background: #2e7fd4 !important; }
          #bundle-selector .gck-per-chip { background: #0f2f5c !important; }
          #bundle-selector .gck-discount-badge { background: #2e7fd4 !important; }
          #bundle-selector .bundle-pairs { border-top-color: #cfe0f0 !important; }
        </style>
        <style>
          /* Traka ogranicene zalihe: svijetlo plava umjesto crvene. */
          .gck-countdown { background: #eef5fc !important; border-color: #cfe0f0 !important; border-left-color: #2e7fd4 !important; }
          .gck-countdown__head { color: #0f2f5c !important; }
          .gck-countdown__body strong,
          .gck-countdown__timer { color: #2e7fd4 !important; }
        </style>
    <?php endif; ?>

    <?php
    // Wider size select ONLY for compression socks (longer labels like "S/M 36-40").
    if ( has_term( array( 'orto-kompresijske-carape' ), 'product_cat', $product_id ) ) :
    ?>
        <style>
          .bundle-box select { max-width: 195px !important; min-width: 92px !important; padding-right: 26px !important; }
        </style>
    <?php endif; ?>

    <?php
    // SHGIFTS: the čarapa size labels ("35-38" …) are wider than shirt/boxer sizes,
    // so widen just that one size-select so the value isn't clipped/overlapped.
    if ( $gck_shgifts ) :
    ?>
        <style>
          #bundle-selector .gck-size-select[data-size-key="carapa_size"] {
              max-width: 130px !important;
              min-width: 96px !important;
              padding-right: 26px !important;
          }
        </style>
    <?php endif; ?>
    
    
    
        <?php
    // Your extra conditional style block (kept)
    if (  has_term( array( 'orto-starter'), 'product_cat', $product_id )  )   :
    ?>
        <style>
          
          
            .price ins {
                   
                   font-size: 25px !important;
                   font-weight: bold;
               
               }
               
                 .price del {
                   
                   font-size: 25px !important;
               
               }
               
               .price-badge {
                   
                   font-size: 17px !important;
                   margin-top: -7px !important;
               }
               
               
                  .gck-divider span {
        font-size: 17px;
        font-weight: 600;
        color: black;
        padding: 0 12px;
        text-transform: uppercase;
        letter-spacing: -0.2px;
        text-align: center !important;
        line-height: 1.3;
    }
          
           @media (max-width: 991px) {
               
               
                   .gck-divider span {
        font-size: 17px;
        font-weight: 600;
        color: black;
        padding: 0 12px;
        text-transform: uppercase;
        letter-spacing: -0.2px;
        text-align: center !important;
        line-height: 1.3;
    }
               
               #title-buy-now  {
                       font-size: 35px !important;
                       letter-spacing: 0.1px !important;
               
               }
               
               
               
             
               
           }
          
           @media (min-width: 992px) {
               .why-section img {
               
               float: right;
               max-width: 70%;
               }
               
               .why-content{
               
               padding-right: 30px;
               
               }
           }
          
        </style>
    <?php endif; ?>
    
    

    <div class="gck-benefits-box">
        <?php if ( ! has_term( array( 'orto-corrector', 'orto-travelvac', 'orto-corgifit', 'orto-sconces', 'orto-woodsalve', 'orto-cardwallet', 'orto-novaflow', 'orto-biochips', 'orto-bodysculpt', 'orto-sweeper', 'orto-leakbrief', 'orto-tusfilter', 'orto-mamabelt', 'orto-beltfit', 'orto-tactical', 'orto-shiftclog', 'orto-neckgrip', 'orto-steampro', 'orto-tradesman', 'orto-freshseal', 'orto-zipcomp', 'orto-webshot', 'orto-gelcushion', 'orto-noiron', 'orto-sunstep', 'orto-aircircle', 'orto-widebeam', 'orto-wakeband', 'orto-wakealarm', 'orto-earcalm', 'orto-seatsleep', 'orto-sculptleg', 'orto-vinocool', 'orto-odorpro', 'orto-mamafit', 'orto-shapeshorts', 'orto-diskret', 'orto-leash', 'orto-titancrep', 'orto-alpakacrew', 'orto-gelsit', 'orto-struja', 'orto-calm', 'orto-shapetank', 'orto-sunover', 'orto-silkcase', 'orto-muslin', 'orto-quiet', 'orto-daily', 'orto-travel', 'orto-flops', 'orto-classics', 'orto-destapacan', 'orto-acryliques', 'orto-midnight', 'orto-gordura', 'orto-womens', 'orto-draps', 'orto-ritual', 'orto-salon', 'orto-ondersteun', 'orto-snug', 'orto-kompwom', 'orto-pal', 'orto-slim', 'orto-bowl', 'orto-relief', 'orto-gelseat', 'orto-kneebrace', 'orto-kneetape', 'orto-celleg', 'orto-buildshirt', 'orto-hands', 'orto-stepcloud', 'orto-slabproof', 'orto-insoles', 'orto-brassiere', 'orto-blanket', 'orto-bratank', 'orto-floatsuit', 'orto-phonestrap', 'orto-supportsocks', 'orto-tuck', 'orto-winecooler', 'orto-bracelet', 'orto-doggo', 'orto-polo', 'orto-fleecetights', 'orto-sculptbrief', 'orto-smartjacket', 'orto-utilitypants', 'orto-hoodie', 'orto-catfountain', 'orto-dishsheets', 'orto-litterbox', 'orto-sleepearplugs', 'orto-travelpillow', 'orto-fleeceshawl', 'orto-bottlesling', 'orto-pillorganizer', 'orto-ultrasoniccleaner', 'orto-antitheftbag', 'orto-showertowel', 'orto-petdental', 'orto-calmingcollar', 'orto-therapillow', 'orto-grillbasket', 'orto-seatcushion', 'orto-groundingmat', 'orto-neckmassager', 'orto-upholsterycleaner', 'orto-kneelight', 'orto-travelkit', 'orto-breadbag', 'orto-pethairglove', 'orto-dualpillow', 'orto-vacuumsealer', 'orto-airtravel', 'orto-orthomules', 'orto-widetoeshoes', 'orto-thermoboots', 'orto-leatherboots', 'orto-snugboot', 'orto-cloudclogs', 'orto-compressionsocks', 'orto-wafflelongsleeve', 'orto-sleepset', 'orto-plushblanket', 'orto-hikingshoes', 'orto-hoodiedress', 'orto-comfortjeans', 'orto-trousers', 'orto-slingbag', 'orto-travelbag', 'orto-bathmat', 'orto-dogbed', 'orto-minimizerbra', 'orto-nursingbra', 'orto-cashmeresweater', 'orto-techtee', 'orto-modalsweatshirt', 'orto-silkboxers', 'orto-mattresstopper', 'orto-kidspillow', 'orto-maternityleggings', 'orto-dograincoat', 'orto-raincoat', 'orto-titaniumpan', 'orto-harness', 'orto-seatcover', 'orto-corksandals', 'orto-anklesleeve', 'orto-slippers', 'orto-red', 'orto-home', 'orto-seal', 'orto-sr', 'orto-snore', 'orto-cloud', 'orto-cloath', 'orto-bra', 'orto-ondersteun', 'orto-hyd', 'orto-kompresijske-carape', 'orto-ortopas', 'orto-kneefix', 'orto-tacpro', 'orto-controlpro', 'orto-kneeheat', 'orto-pre', 'orto-hug', 'orto-lift', 'orto-cards', 'noriks-cards', 'orto-noriks-cards', 'orto-norikshersbrush', 'orto-norikshershairmagic', 'noriks-dental', 'orto-bunion', 'orto-flomasteri', 'orto-puretitan', 'orto-popuptent', 'orto-ratchet', 'orto-twisthook', 'orto-kneesleeve', 'orto-seamthong', 'orto-slipshort', 'orto-dryseam', 'orto-lumiwand', 'orto-topper', 'orto-brewer', 'orto-elowen', 'orto-runshort', 'orto-comptank', 'orto-capri', 'orto-supreme', 'orto-skinlift', 'orto-gripsocks', 'orto-nyslipper', 'orto-boots', 'orto-tank', 'orto-boxbag', 'orto-pawfence', 'orto-pillow', 'orto-wallet', 'orto-defender', 'orto-lockd', 'orto-straw', 'orto-straw2', 'orto-adapter', 'orto-sheer', 'orto-kneewrap', 'orto-spotminder', 'orto-emsbunion', 'orto-spotpro', 'orto-busyboard', 'orto-leggings', 'orto-mshirt', 'orto-postpartum', 'orto-kleanpro', 'orto-backrelax', 'orto-sleekbrush', 'orto-chewtoy', 'orto-grandpa', 'orto-perfclogs', 'orto-clickwallet', 'orto-pawfile', 'orto-rollpro', 'orto-neurosoothe', 'orto-slouchsocks', 'orto-purifier', 'orto-uvlight', 'orto-periodbelt', 'orto-puncher', 'orto-trainer', 'orto-calmpulse', 'orto-metulje', 'orto-valuables', 'orto-universal', 'orto-nebulizer', 'orto-ioniser', 'orto-cushion', 'orto-warming', 'orto-cozymat', 'orto-bidet', 'orto-saunadecke', 'orto-tummyhush', 'orto-hothug', 'orto-roadpillow', 'orto-nvision', 'orto-survival', 'orto-aparat', 'orto-duoseat', 'orto-filterless', 'orto-vocalmist', 'orto-ginger', 'orto-cupper', 'orto-gripblock', 'orto-glezenj', 'orto-blato', 'orto-fisiorest', 'orto-glasspro', 'orto-norikshers', 'orto-noriks-hers', 'orto-leak-boxers', 'orto-kompresijske-majice', 'orto-ortopedski-jastuk', 'orto-nosilka', 'orto-kidsnest', 'orto-calendar', 'orto-faith', 'orto-devotions', 'orto-retrobox', 'orto-viinia', 'orto-birdie', 'orto-birdie-3' ), 'product_cat', $product_id ) ) : // hide benefits list for compression socks + back belt + bunion + fisiorest + leak boxers + kompresijske majice + orthopedic pillow ?>
        <ul class="gck-benefits-list">
            <?php if ( !has_term( array( 'orto-bokserice', 'orto-bokserice2', 'starter-paketi' ), 'product_cat', $product_id ) ) : ?>
                <li><span class="gck-check">✔</span> <strong>Savršeno pristajanje</strong></li>
            <?php endif; ?>


     <?php if ( has_term( array( 'bokserice-savrsene-za-ispod-kupacih' ), 'product_cat', get_the_ID() )  ): ?>
     
     
  <li><strong>✔ Brzosušeći materijal — savršen za ispod kupaćih</strong></li>
            <li><strong>✔ Lagane kao zrak, udobne cijeli dan na plaži</strong></li>
       
            
            
            <?php else:?>
            
           
            
            
                 <li><strong>✔ Vrhunski materiali precizan kroj</strong></li>
            <li><strong>✔ Udobnost bez kompromisa</strong></li>
            
            
            <?php endif; ?>
            
            

            <?php if ( has_term( array( 'orto-starter' ), 'product_cat', $product_id ) ) : ?>
                <li style="color: #c00;"><strong>✔ Starter paket dostupan samo jednom po osobi</strong></li>
                <li style="color: #c00;"><strong>✔ Limitirano na 1.000 paketa </strong></li>
            <?php endif; ?>
        </ul>
        <?php endif; // /hide benefits list for compression socks ?>

        <?php if ( ! $show_countdown && ( ( ! function_exists( 'noriks_ima_velicine' ) || noriks_ima_velicine( $product_id ) ) && ( $gck_size_link_force || ( ! $gck_no_attrs && ! $gck_single_size ) ) ) && ! has_term( array( 'orto-ondersteun', 'orto-snug', 'orto-pal', 'orto-bowl', 'orto-gelseat', 'orto-phonestrap', 'orto-winecooler', 'orto-catfountain', 'orto-dishsheets', 'orto-litterbox', 'orto-sleepearplugs', 'orto-travelpillow', 'orto-fleeceshawl', 'orto-bottlesling', 'orto-pillorganizer', 'orto-ultrasoniccleaner', 'orto-antitheftbag', 'orto-showertowel', 'orto-petdental', 'orto-calmingcollar', 'orto-therapillow', 'orto-grillbasket', 'orto-seatcushion', 'orto-groundingmat', 'orto-neckmassager', 'orto-upholsterycleaner', 'orto-kneelight', 'orto-travelkit', 'orto-breadbag', 'orto-pethairglove', 'orto-dualpillow', 'orto-vacuumsealer', 'orto-airtravel', 'orto-seatcover', 'orto-bracelet', 'orto-kneebrace', 'orto-kneetape', 'orto-red', 'orto-home', 'orto-seal', 'orto-sr', 'orto-snore', 'orto-cloud', 'orto-cloath', 'orto-hyd', 'orto-kompresijske-carape', 'orto-leak-boxers', 'orto-kompresijske-majice', 'orto-kneefix', 'orto-controlpro', 'orto-kneeheat', 'orto-pre', 'orto-hug', 'orto-lift', 'orto-cards', 'noriks-cards', 'orto-noriks-cards', 'orto-norikshersbrush', 'orto-norikshershairmagic', 'noriks-dental' ), 'product_cat', $product_id ) ) : ?>
        <a id="open-size-chartCustom" href="#size-chart" class="gck-size-link">
            <svg style="margin-right: 5px; width: 23px; height: 23px; display: inline-block; vertical-align: middle;" xmlns="http://www.w3.org/2000/svg" width="18" height="19" viewBox="0 0 18 19" fill="none">
                <path d="M11.4124 2.58464L2.08525 11.9118C1.86558 12.1315 1.86558 12.4876 2.08525 12.7073L5.78977 16.4118C6.00944 16.6315 6.3656 16.6315 6.58527 16.4118L15.9124 7.08466C16.1321 6.86499 16.1321 6.50883 15.9124 6.28916L12.2079 2.58464C11.9883 2.36497 11.6321 2.36497 11.4124 2.58464Z" stroke="#111213" stroke-width="0.84375"></path>
                <path d="M9.28125 4.71875L11.5312 6.96875M6.75 7.25L9 9.5M4.21875 9.78125L6.46875 12.0312" stroke="#111213" stroke-width="0.84375"></path>
            </svg>
            Tablica veličina
        </a>
        <?php endif; ?>
    </div>

    <div class="gck-top-banner-wrap">
        <?php if ( has_term( array( 'orto-starter' ), 'product_cat', $product_id ) ) : ?>
            <!-- divider/timer removed in your current code -->
            
            <div class="gck-divider">
           <!-- <span>Više komada, veća ušteda!</span>-->
           <span>Uzmite svoj ekskluzivni<br/> starter paket</span>
        </div>
        
        
        <?php endif; ?>
    </div>

    <?php if ( has_term( array( 'orto-starter' ), 'product_cat', $product_id ) ) : ?>
        <div class="dev-banner" data-total="1000" data-sold="354">
            <div class="dev-banner__text">
                <span class="dev-banner__icon">📦</span>
                <span>Ograničena količina <b class="sold">0</b> / <b class="total">0</b> (Još <b class="remain">0</b> komada)</span>
            </div>
            <div class="dev-banner__bar" aria-label="Sales progress">
                <div class="dev-banner__fill"></div>
            </div>
        </div>
    <?php elseif ( ! $show_countdown ) : ?>
        <div style="height: 10px;"></div>
    <?php endif; ?>

    <style>
      .dev-banner{   font-size: 14px; color: black; max-width: 100%; margin-bottom: 12px; margin-top: 7px; }
      .dev-banner__text{ display: flex; align-items: center; gap: 8px; margin-bottom: 0px; padding-top: 10px; background: #e9f7f0; padding-bottom: 10px; justify-content: center; border-radius: 3px 0 0 3px; }
      .dev-banner__text b{ color:#333; font-weight:700; }
      .dev-banner__icon{ font-size: 14px; }
      .dev-banner__bar{ height: 12px; border-radius: 3px; overflow: hidden; background: repeating-linear-gradient(135deg,#efefef 0px,#efefef 10px,#e6e6e6 10px,#e6e6e6 20px); }
      .dev-banner__fill{ height: 100%; width: 0%; background: #2e7d32; border-radius: 3px 0 0 3px; }
    </style>

    <script>
      (function () {
        const el = document.querySelector(".dev-banner");
        if (!el) return;
        const total = Number(el.dataset.total) || 1;
        const sold = Math.min(Math.max(Number(el.dataset.sold) || 0, 0), total);
        const remaining = total - sold;
        const pct = (sold / total) * 100;

        el.querySelector(".sold").textContent = sold;
        el.querySelector(".total").textContent = total;
        el.querySelector(".remain").textContent = remaining;
        el.querySelector(".dev-banner__fill").style.width = pct + "%";
      })();
    </script>

    <?php if ( $show_countdown ) : ?>
        <style>
          .gck-countdown{
              background:#fdeeee;
              border:1px solid #f3c9c9;
              border-left:5px solid #c00;
              border-radius:4px; padding:14px 16px; margin:14px 0;
              font-family:'Roboto', sans-serif; color:#333; text-align:left;
          }
          .gck-countdown__head{
              display:flex; align-items:center; gap:8px;
              color:#c00; font-weight:800; font-size:16px;
              margin-bottom:6px; line-height:1.2;
          }
          .gck-countdown__icon{ font-size:18px; line-height:1; animation:gckCdPulse 1.3s ease-in-out infinite; }
          .gck-countdown__body{ font-size:14px; line-height:1.45; color:#333; }
          .gck-countdown__body strong{ color:#c00; font-weight:800; }
          .gck-countdown__timer{ font-weight:800; color:#c00; font-variant-numeric:tabular-nums; white-space:nowrap; }
          @keyframes gckCdPulse{ 0%,100%{ transform:scale(1); } 50%{ transform:scale(1.18); } }
          @media (prefers-reduced-motion: reduce){ .gck-countdown__icon{ animation:none; } }
          @media (max-width: 767px){
              .gck-countdown{ padding:12px 13px; margin:11px 0; }
              .gck-countdown__head{ font-size:15px; }
              .gck-countdown__icon{ font-size:16px; }
              .gck-countdown__body{ font-size:13px; }
          }
        </style>
        <div class="gck-countdown" id="gck-countdown"
             data-minutes="<?php echo esc_attr( $countdown_minutes ); ?>"
             data-key="gck_cd_<?php echo esc_attr( $product_id ); ?>">
            <div class="gck-countdown__head">
                <span class="gck-countdown__icon">🔥</span>
                Ograničena zaliha
            </div>
            <div class="gck-countdown__body">
                Akcija vrijedi samo danas — još <span class="gck-countdown__timer" aria-live="polite">--:--</span>.<?php
                if ( $countdown_stock > 0 ) :
                    ?> Ostalo samo <strong><?php echo esc_html( $countdown_stock ); ?> kom</strong>.<?php
                endif; ?> <strong>Požuri prije nego što ponestane!</strong>
            </div>
        </div>
        <script>
          (function(){
              var el = document.getElementById('gck-countdown');
              if (!el) return;
              var minutes = parseInt(el.getAttribute('data-minutes'), 10) || 10;
              var key = el.getAttribute('data-key') || 'gck_cd_default';
              var timerEl = el.querySelector('.gck-countdown__timer');
              var durationMs = minutes * 60 * 1000;
              var now = Date.now();
              var end;
              try {
                  var stored = window.localStorage.getItem(key);
                  end = stored ? parseInt(stored, 10) : 0;
                  if (!end || isNaN(end) || end <= now) {
                      end = now + durationMs;
                      window.localStorage.setItem(key, String(end));
                  }
              } catch (e) {
                  end = now + durationMs;
              }
              function pad(n){ return (n < 10 ? '0' : '') + n; }
              function tick(){
                  var diff = end - Date.now();
                  if (diff <= 0){
                      end = Date.now() + durationMs;
                      try { window.localStorage.setItem(key, String(end)); } catch (e) {}
                      diff = durationMs;
                  }
                  var totalSec = Math.floor(diff / 1000);
                  var h = Math.floor(totalSec / 3600);
                  var m = Math.floor((totalSec % 3600) / 60);
                  var s = totalSec % 60;
                  timerEl.textContent = h > 0
                      ? (pad(h) + ':' + pad(m) + ':' + pad(s))
                      : (pad(m) + ':' + pad(s));
              }
              tick();
              setInterval(tick, 1000);
          })();
        </script>
    <?php endif; ?>

    <?php if ( $show_countdown && ( ( ! function_exists( 'noriks_ima_velicine' ) || noriks_ima_velicine( $product_id ) ) && ( $gck_size_link_force || ( ! $gck_no_attrs && ! $gck_single_size ) ) ) && ! has_term( array( 'orto-ondersteun', 'orto-snug', 'orto-pal', 'orto-bowl', 'orto-gelseat', 'orto-phonestrap', 'orto-winecooler', 'orto-catfountain', 'orto-dishsheets', 'orto-litterbox', 'orto-sleepearplugs', 'orto-travelpillow', 'orto-fleeceshawl', 'orto-bottlesling', 'orto-pillorganizer', 'orto-ultrasoniccleaner', 'orto-antitheftbag', 'orto-showertowel', 'orto-petdental', 'orto-calmingcollar', 'orto-therapillow', 'orto-grillbasket', 'orto-seatcushion', 'orto-groundingmat', 'orto-neckmassager', 'orto-upholsterycleaner', 'orto-kneelight', 'orto-travelkit', 'orto-breadbag', 'orto-pethairglove', 'orto-dualpillow', 'orto-vacuumsealer', 'orto-airtravel', 'orto-seatcover', 'orto-bracelet', 'orto-kneebrace', 'orto-kneetape', 'orto-red', 'orto-home', 'orto-seal', 'orto-sr', 'orto-snore', 'orto-cloud', 'orto-cloath', 'orto-hyd', 'orto-leak-boxers', 'orto-kompresijske-majice', 'orto-kneefix', 'orto-controlpro', 'orto-kneeheat', 'orto-pre', 'orto-hug', 'orto-lift', 'orto-cards', 'noriks-cards', 'orto-noriks-cards', 'orto-norikshersbrush', 'orto-norikshershairmagic', 'noriks-dental' ), 'product_cat', $product_id ) ) : ?>
    <div class="gck-size-link-wrap" style="text-align:right; margin:0 0 8px 0;">
        <a id="open-size-chartCustom" href="#size-chart" class="gck-size-link">
            <svg style="margin-right: 5px; width: 23px; height: 23px; display: inline-block; vertical-align: middle;" xmlns="http://www.w3.org/2000/svg" width="18" height="19" viewBox="0 0 18 19" fill="none">
                <path d="M11.4124 2.58464L2.08525 11.9118C1.86558 12.1315 1.86558 12.4876 2.08525 12.7073L5.78977 16.4118C6.00944 16.6315 6.3656 16.6315 6.58527 16.4118L15.9124 7.08466C16.1321 6.86499 16.1321 6.50883 15.9124 6.28916L12.2079 2.58464C11.9883 2.36497 11.6321 2.36497 11.4124 2.58464Z" stroke="#111213" stroke-width="0.84375"></path>
                <path d="M9.28125 4.71875L11.5312 6.96875M6.75 7.25L9 9.5M4.21875 9.78125L6.46875 12.0312" stroke="#111213" stroke-width="0.84375"></path>
            </svg>
            Tablica veličina
        </a>
    </div>
    <?php endif; ?>

    <?php if ( $gck_single_size ) : ?>
    <style>
      /* Ortopas: duga imena veličina ("S/M (Opseg bokova 75–110 cm)") — puni širine select,
         manji font, jedan red (bez lomljenja). */
      #bundle-selector.is-single-size .bundle-pairs,
      #bundle-selector.is-single-size .bundle-pair,
      #bundle-selector.is-single-size .bundle-attr-row { width: 100% !important; display: block !important; }
      #bundle-selector.is-single-size .gck-size-select {
          display: block !important;
          width: 50% !important;        /* desktop: 50% */
          max-width: 50% !important;    /* pobijedi bazni .bundle-box select { max-width:150px } */
          min-width: 0 !important;
          flex: 0 0 auto !important;
          box-sizing: border-box;
          font-size: 12px;
          padding: 11px 30px 11px 12px;
          white-space: nowrap;
          text-overflow: ellipsis;
          overflow: hidden;
      }
      @media (max-width: 767px) {
          #bundle-selector.is-single-size .gck-size-select {
              width: 80% !important;    /* mobitel: 80% */
              max-width: 80% !important;
          }
      }
    </style>
    <?php endif; ?>
    <?php // HairMagic+: izbornik paketa 1:1 kao na originalu (rumicosmetiques) —
          // naziv + SAVE cip lijevo, cijena DESNO, po komadu ispod, red "Nijansa"
          // sa slicicom i uskim dropdownom za svaki komad.
          // Kriticni layout se postavlja INLINE iz JS-a jer LiteSpeed UCSS brise
          // pravila za klase kojih nema u statickom HTML-u (.hgm-*).
    if ( has_term( 'orto-norikshershairmagic', 'product_cat', $product_id ) ) :
        $hgm_thumb = get_stylesheet_directory_uri() . '/img/hairmagic/hm_16_pakiranje-1.webp';
    ?>
    <style>
      /* Samo ono sto se ne da postaviti inline (pseudo-elementi, hover, media). */
      #bundle-selector .bundle-option > input[type="radio"]::before {
          position: static !important; inset: auto !important; margin: 0 !important;
          grid-area: 1 / 1 !important; place-self: center !important;
          width: 8px !important; height: 8px !important; border-radius: 50% !important;
          background: #6b3fa0 !important;
      }
      #bundle-selector .bundle-option:hover { border-color: #b79fd6 !important; }
      @media (max-width: 600px) {
          #bundle-selector .hgm-selwrap { flex: 1 1 auto !important; width: auto !important; }
      }
    </style>
    <script>
    (function(){
      var PURPLE = '#6b3fa0';
      var SHADES = {
        'platinasto plava':'#e8dcc4','prirodno plava':'#d8bb85','srednje smeđa':'#8a5a3b',
        'čokoladno smeđa':'#5a3524','grafitno smeđa':'#3a3330','tamno smeđa':'#2a1d16','bakrena':'#a55a2a','svijetlo siva':'#d9d9d9'
      };
      var THUMB = '<?php echo esc_js( $hgm_thumb ); ?>';
      function css(el, obj){ if(!el) return; for(var k in obj){ el.style.setProperty(k, obj[k], 'important'); } }

      function build(){
        var box = document.getElementById('bundle-selector');
        if(!box || box.dataset.hgmDone) return;
        box.dataset.hgmDone = '1';

        var labs = Array.prototype.slice.call(box.querySelectorAll('.bundle-option'));
        labs.forEach(function(lab, i){
          var title = lab.querySelector('.bundle-option-title');
          var save  = lab.querySelector('.gck-discount-badge');
          var per   = lab.querySelector('.gck-per-chip');
          var perN  = lab.querySelector('.gck-per-new');
          var perO  = lab.querySelector('.gck-per-old');
          var total = lab.querySelector('.line-total');
          var reg   = lab.querySelector('.gck-regular-price');
          var tline = lab.querySelector('.bundle-total-line');
          var radio = lab.querySelector('input[type="radio"]');
          if(!title) return;

          /* kartica + radio gumb lijevo (bez preklapanja s naslovom) */
          css(lab, {'display':'block','position':'relative','box-sizing':'border-box',
                    'border':'1px solid #e0e0e0','border-radius':'10px','background':'#fff',
                    'padding':'11px 16px 11px 46px','margin':'0 0 20px','min-height':'0','cursor':'pointer','overflow':'visible'});
          css(radio, {'position':'absolute','left':'16px','top':'13px','margin':'0','flex':'0 0 auto',
                      'width':'18px','height':'18px','box-sizing':'border-box','border-color':PURPLE,
                      'padding':'0','line-height':'0','display':'grid','place-items':'center','place-content':'center'});

          /* zaglavlje: lijevo naziv + SAVE, DESNO cijena */
          var head = document.createElement('div');
          var L = document.createElement('div'), R = document.createElement('div');
          css(head, {'display':'flex','align-items':'flex-start','justify-content':'space-between','gap':'12px','width':'100%'});
          css(L, {'display':'flex','align-items':'center','gap':'8px','flex':'1 1 auto','flex-wrap':'wrap','min-width':'0'});
          css(R, {'flex':'0 0 auto','margin-left':'auto','text-align':'right','white-space':'nowrap'});
          head.appendChild(L); head.appendChild(R);
          title.parentNode.insertBefore(head, title);
          L.appendChild(title);
          if(save) L.appendChild(save);
          if(total) R.appendChild(total);
          if(reg)   R.appendChild(reg);

          css(title, {'display':'inline-block','margin':'0','font-size':'16px','font-weight':'700','color':'#1c1c1c','line-height':'1.25'});
          css(save,  {'position':'static','display':'inline-block','margin':'0','padding':'3px 8px',
                      'background':'#d7f5e2','color':'#12703f','border':'0','border-radius':'5px',
                      'font-size':'11.5px','font-weight':'800','line-height':'1.35','transform':'none','top':'auto','right':'auto'});
          css(total, {'display':'block','font-size':'16px','font-weight':'800','color':'#1c1c1c','line-height':'1.25','margin':'0'});
          css(reg,   {'display':'block','font-size':'13.5px','font-weight':'400','color':'#9a9a9a',
                      'text-decoration':'line-through','margin':'2px 0 0','line-height':'1.2'});
          css(tline, {'display':'none'});

          /* cijena po komadu — u istom redu, odmah iza SAVE cipa */
          if(per){
            L.appendChild(per);
            css(per, {'display':'inline-flex','align-items':'center','margin':'0','padding':'0','background':'none','border':'0','line-height':'1.25'});
            css(perO, {'display':'none'});
            css(perN, {'font-size':'13.5px','font-weight':'500','color':'#6d6d6d','background':'none','padding':'0','white-space':'nowrap'});
          }
          /* prazni <br> u kartici prave veliki razmak — sve ih maknemo */
          lab.querySelectorAll('br').forEach(function(b){ css(b, {'display':'none'}); });

          /* ljubicaste kartuse gore desno: 2. ponuda "Najpopularnije", 3. "Najpovoljniji izbor" */
          var badge = lab.querySelector('.gck-popular-badge');
          var badgeTxt = ( i === 1 ) ? 'Najpopularnije'
                       : ( i === labs.length - 1 && labs.length > 2 ) ? 'Najpovoljniji izbor' : '';
          if(!badge && badgeTxt){
            badge = document.createElement('div');
            badge.className = 'gck-popular-badge';
            lab.insertBefore(badge, lab.firstChild);
          }
          if(badge && badgeTxt) badge.textContent = badgeTxt;
          /* osnovni CSS ima .gck-popular-badge { display:none !important } — zato display MORA biti ovdje */
          css(badge, {'display': badgeTxt ? 'inline-block' : 'none',
                      'position':'absolute','top':'-10px','right':'10px','left':'auto','bottom':'auto','z-index':'3',
                      'background':PURPLE,'color':'#fff','font-size':'11px','font-weight':'700',
                      'padding':'3px 9px','border-radius':'5px','white-space':'nowrap','line-height':'1.35',
                      'transform':'none','box-shadow':'0 0 0 3px #fff','border':'0'});

          /* red s nijansom: [slicica] [uski dropdown s tockom boje] */
          var pairs = lab.querySelector('.bundle-pairs');
          if(pairs){
            /* blok nijanse poravnat lijevo s radio gumbom (kartica ima padding-left 46px) */
            css(pairs, {'border-top':'0','margin-top':'6px','padding-top':'0','padding-bottom':'0',
                        'margin-bottom':'0','margin-left':'-30px','width':'auto'});
            if(!pairs.querySelector('.hgm-collab')){
              var lbl = document.createElement('div');
              lbl.className = 'hgm-collab'; lbl.textContent = 'Nijansa';
              pairs.insertBefore(lbl, pairs.firstChild);
              css(lbl, {'margin':'0 0 5px','font-size':'13px','font-weight':'400','color':'#1c1c1c'});
            }
            /* "Nudimo 30 dana..." — ne treba u kartici ponude */
            pairs.querySelectorAll('small').forEach(function(n){ css(n, {'display':'none'}); });
          }
          lab.querySelectorAll('.bundle-attr-row').forEach(function(row){
            var sel = row.querySelector('.gck-size-select');
            if(!sel || row.querySelector('.hgm-thumb') || row.querySelector('.gck-dd')) return;
            css(row, {'display':'flex','align-items':'center','justify-content':'flex-start','gap':'10px','width':'100%','margin':'0 0 6px'});
            if(row === row.parentNode.parentNode.querySelector('.bundle-pair:last-child .bundle-attr-row')) css(row, {'margin':'0'});

            var img = document.createElement('img');
            img.className = 'hgm-thumb'; img.src = THUMB; img.alt = ''; img.loading = 'lazy';
            css(img, {'flex':'0 0 40px','width':'40px','height':'40px','border-radius':'6px',
                      'object-fit':'cover','border':'1px solid #ece6f3','background':'#faf7fd','margin':'0'});
            row.insertBefore(img, sel);

            /* Prilagodeni dropdown s uzorcima boja (kao na originalu).
               Pravi <select> ostaje u DOM-u (skriven) — on ide u košaricu. */
            var wrap = document.createElement('span');
            wrap.className = 'hgm-selwrap';
            css(wrap, {'position':'relative','display':'inline-block','flex':'0 0 auto','width':'232px','max-width':'100%'});
            row.insertBefore(wrap, sel);
            wrap.appendChild(sel);
            css(sel, {'display':'none'});

            var btn = document.createElement('button');
            btn.type = 'button'; btn.className = 'hgm-dd-btn'; btn.setAttribute('aria-haspopup','listbox'); btn.setAttribute('aria-expanded','false');
            css(btn, {'display':'flex','align-items':'center','gap':'9px','width':'100%','box-sizing':'border-box',
                      'border':'1px solid #d8d8d8','border-radius':'8px','background':'#fff','cursor':'pointer',
                      'padding':'9px 30px 9px 10px','font-size':'14px','color':'#1c1c1c','text-align':'left','min-height':'42px'});
            var bsw = document.createElement('span');
            css(bsw, {'flex':'0 0 18px','width':'18px','height':'18px','border-radius':'4px','border':'1px solid rgba(0,0,0,.15)'});
            var blab = document.createElement('span');
            css(blab, {'flex':'1 1 auto','overflow':'hidden','text-overflow':'ellipsis','white-space':'nowrap','line-height':'1.2'});
            var car = document.createElement('span');
            css(car, {'position':'absolute','right':'11px','top':'50%','transform':'translateY(-50%)','pointer-events':'none',
                      'width':'0','height':'0','border-left':'5px solid transparent','border-right':'5px solid transparent',
                      'border-top':'6px solid #5a5a5a'});
            btn.appendChild(bsw); btn.appendChild(blab);
            wrap.appendChild(btn); wrap.appendChild(car);

            var list = document.createElement('div');
            list.className = 'hgm-dd-list'; list.setAttribute('role','listbox');
            css(list, {'display':'none','position':'absolute','left':'0','top':'calc(100% + 4px)','z-index':'40',
                       'width':'100%','max-height':'274px','overflow-y':'auto','background':'#fff',
                       'border':'1px solid #e0e0e0','border-radius':'8px','box-shadow':'0 10px 26px rgba(42,27,52,.18)','padding':'4px'});
            wrap.appendChild(list);

            function shade(v){ return SHADES[(v||'').toLowerCase()] || '#c9c9c9'; }
            function sync(){
              var o = sel.options[sel.selectedIndex];
              blab.textContent = o ? o.text.trim() : '';
              bsw.style.setProperty('background', shade(sel.value), 'important');
              Array.prototype.forEach.call(list.children, function(el){
                var on = el.dataset.val === sel.value;
                el.setAttribute('aria-selected', on ? 'true' : 'false');
                el.style.setProperty('background', on ? '#f3eefa' : 'transparent', 'important');
                el.style.setProperty('font-weight', on ? '700' : '500', 'important');
              });
            }
            Array.prototype.forEach.call(sel.options, function(o){
              var it = document.createElement('div');
              it.setAttribute('role','option'); it.dataset.val = o.value;
              css(it, {'display':'flex','align-items':'center','gap':'10px','padding':'9px 10px','border-radius':'6px',
                       'cursor':'pointer','font-size':'14px','color':'#1c1c1c','line-height':'1.25'});
              var sw = document.createElement('span');
              css(sw, {'flex':'0 0 20px','width':'20px','height':'20px','border-radius':'4px','border':'1px solid rgba(0,0,0,.15)'});
              sw.style.setProperty('background', shade(o.value), 'important');
              var tx = document.createElement('span'); tx.textContent = o.text.trim();
              it.appendChild(sw); it.appendChild(tx);
              it.addEventListener('mouseenter', function(){ if(it.dataset.val !== sel.value) it.style.setProperty('background','#f7f5fa','important'); });
              it.addEventListener('mouseleave', function(){ if(it.dataset.val !== sel.value) it.style.setProperty('background','transparent','important'); });
              it.addEventListener('click', function(e){
                e.preventDefault(); e.stopPropagation();
                sel.value = o.value;
                sel.dispatchEvent(new Event('change', { bubbles: true }));
                sync(); close();
              });
              list.appendChild(it);
            });
            function open(){
              document.querySelectorAll('.hgm-dd-list').forEach(function(o){ o.style.setProperty('display','none','important'); });
              list.style.setProperty('display','block','important');
              btn.setAttribute('aria-expanded','true');
              btn.style.setProperty('border-color', PURPLE, 'important');
            }
            function close(){
              list.style.setProperty('display','none','important');
              btn.setAttribute('aria-expanded','false');
              btn.style.setProperty('border-color', '#d8d8d8', 'important');
            }
            btn.addEventListener('click', function(e){
              e.preventDefault(); e.stopPropagation();
              if(list.style.display === 'block'){ close(); } else { open(); }
            });
            document.addEventListener('click', function(e){ if(!wrap.contains(e.target)) close(); });
            document.addEventListener('keydown', function(e){ if(e.key === 'Escape') close(); });
            sel.addEventListener('change', sync);
            sync();
          });
        });

        /* aktivna kartica u ljubicastoj */
        function paint(){
          labs.forEach(function(l){
            var on = !!l.querySelector('input[name="bundle_option"]:checked');
            css(l, on ? {'border':'2px solid ' + PURPLE, 'background':'#f7f3fc', 'padding':'10px 15px 10px 45px', 'margin':'0 0 20px'}
                      : {'border':'1px solid #e0e0e0', 'background':'#fff', 'padding':'11px 16px 11px 46px', 'margin':'0 0 20px'});
          });
        }
        box.querySelectorAll('input[name="bundle_option"]').forEach(function(r){ r.addEventListener('change', paint); });
        paint();
      }
      if(document.readyState === 'loading'){ document.addEventListener('DOMContentLoaded', build); } else { build(); }
    })();
    </script>
    <?php endif; ?>
    <?php // NORIKS Dental: kartice ponuda (ljubičasta shema kao na originalu)
          // + boja kao prilagođeni dropdown s uzorkom. Sve kritično se postavlja
          // inline iz JS-a (LiteSpeed UCSS briše pravila za klase kojih nema u HTML-u).
    if ( has_term( 'noriks-dental', 'product_cat', $product_id ) ) : ?>
    <style>
      /* unutarnja točka radio gumba (pseudo-element se ne da postaviti inline) */
      #bundle-selector .bundle-option > input[type="radio"]::before {
          position: static !important; inset: auto !important; margin: 0 !important;
          grid-area: 1 / 1 !important; place-self: center !important;
          width: 9px !important; height: 9px !important; border-radius: 50% !important;
          background: #ffffff !important;
      }
      /* na ovom proizvodu nema tablice veličina */
      .js-open-size-chart, .noriks-global-sizechart, #open-size-chartCustom, .gck-size-link-wrap { display: none !important; }
    </style>
    <script>
    (function(){
      var PURPLE = '#7c5cbf', PURPLE_BG = '#efeafa', LINE = '#111111';
      var COLORS = { 'bijela':'#ffffff', 'bela':'#ffffff', 'crna':'#111111' };
      function css(el, o){ if(!el) return; for(var k in o){ el.style.setProperty(k, o[k], 'important'); } }

      function paint(box){
        box.querySelectorAll('.bundle-option').forEach(function(l){
          var on = !!l.querySelector('input[name="bundle_option"]:checked');
          css(l, { 'background': on ? PURPLE_BG : '#fff', 'border': '2px solid ' + (on ? PURPLE : '#dcdcdc') });
          var r = l.querySelector('input[type="radio"]');
          css(r, { 'border-color': on ? PURPLE : '#c9c9c9', 'background': on ? PURPLE : '#fff' });
          var p = l.querySelector('.bundle-pairs');
          if(p && !p.classList.contains('hidden')) css(p, {'display':'block'});
        });
      }

      function build(){
        var box = document.getElementById('bundle-selector');
        if(!box || box.dataset.ndnDone) return;
        box.dataset.ndnDone = '1';

        box.querySelectorAll('.bundle-option').forEach(function(lab){
          var title = lab.querySelector('.bundle-option-title');
          var total = lab.querySelector('.line-total');
          var reg   = lab.querySelector('.gck-regular-price');
          var save  = lab.querySelector('.gck-discount-badge');
          var per   = lab.querySelector('.gck-per-chip');
          var perN  = lab.querySelector('.gck-per-new');
          var perO  = lab.querySelector('.gck-per-old');
          var tline = lab.querySelector('.bundle-total-line');
          var radio = lab.querySelector('input[type="radio"]');
          if(!title) return;

          css(lab, {'display':'block','position':'relative','box-sizing':'border-box',
                    'border':'2px solid #dcdcdc','border-radius':'14px','background':'#fff',
                    'padding':'13px 16px 10px 52px','margin':'0 0 14px','min-height':'0','cursor':'pointer','overflow':'visible'});
          css(radio, {'position':'absolute','left':'16px','top':'16px','margin':'0','width':'22px','height':'22px',
                      'box-sizing':'border-box','border':'2px solid #c9c9c9','background':'#fff',
                      'display':'grid','place-items':'center','padding':'0','line-height':'0'});
          lab.querySelectorAll('br').forEach(function(b){ css(b, {'display':'none'}); });

          /* zaglavlje: lijevo naziv + popust, desno cijena */
          var head = document.createElement('div');
          var L = document.createElement('div'), R = document.createElement('div');
          css(head, {'display':'flex','align-items':'flex-start','justify-content':'space-between','gap':'12px','width':'100%'});
          css(L, {'display':'flex','align-items':'center','gap':'8px','flex':'1 1 auto','flex-wrap':'wrap','min-width':'0'});
          css(R, {'flex':'0 0 auto','margin-left':'auto','text-align':'right','white-space':'nowrap'});
          head.appendChild(L); head.appendChild(R);
          title.parentNode.insertBefore(head, title);
          L.appendChild(title);
          if(total) R.appendChild(total); if(reg) R.appendChild(reg);

          css(title, {'display':'inline-block','margin':'0','font-size':'16.5px','font-weight':'800','color':'#111','line-height':'1.25'});
          css(save,  {'position':'static','display':'inline-block','margin':'0','padding':'3px 9px','background':'#c0392b',
                      'color':'#fff','border':'0','border-radius':'5px','font-size':'12px','font-weight':'800',
                      'line-height':'1.35','transform':'none','top':'auto','right':'auto'});
          css(total, {'display':'block','font-size':'19px','font-weight':'800','color':'#111','line-height':'1.2','margin':'0'});
          css(reg,   {'display':'block','font-size':'13.5px','font-weight':'400','color':'#9a9a9a',
                      'text-decoration':'line-through','margin':'2px 0 0','line-height':'1.2'});
          css(tline, {'display':'none'});
          if(per){
            L.appendChild(per);
            css(per,  {'display':'inline-flex','align-items':'center','margin':'0','padding':'0','background':'none','border':'0','line-height':'1.25'});
            css(perO, {'display':'none'});
            css(perN, {'font-size':'13px','font-weight':'500','color':'#6d6d6d','background':'none','padding':'0','white-space':'nowrap'});
          }
          /* redoslijed u lijevom stupcu: naziv → cijena po komadu → popust */
          if(save) L.appendChild(save);
          var badge = lab.querySelector('.gck-popular-badge');
          if(badge) css(badge, {'display':'inline-block','position':'absolute','top':'-11px','right':'12px','left':'auto','z-index':'3',
                                'background':PURPLE,'color':'#fff','font-size':'11px','font-weight':'700','padding':'4px 10px',
                                'border-radius':'6px','white-space':'nowrap','line-height':'1.4','transform':'none','box-shadow':'none','border':'0'});

          /* boja — prilagođeni dropdown s uzorkom */
          var pairs = lab.querySelector('.bundle-pairs');
          if(pairs){
            css(pairs, {'border-top':'0','margin-top':'8px','padding-top':'0','padding-bottom':'0','margin-bottom':'0','margin-left':'-36px'});
            if(!pairs.querySelector('.ndn-lbl')){
              var lbl = document.createElement('div');
              lbl.className = 'ndn-lbl'; lbl.textContent = 'Boja';
              pairs.insertBefore(lbl, pairs.firstChild);
              css(lbl, {'margin':'0 0 5px','font-size':'13px','font-weight':'600','color':'#111'});
            }
            pairs.querySelectorAll('small').forEach(function(n){ css(n, {'display':'none'}); });
          }
          lab.querySelectorAll('.bundle-attr-row').forEach(function(row){
            var sel = row.querySelector('.gck-size-select');
            if(!sel || row.querySelector('.ndn-dd')) return;
            css(row, {'display':'flex','align-items':'center','gap':'10px','width':'100%','margin':'0'});
            css(sel, {'display':'none'});

            var wrap = document.createElement('span'); wrap.className = 'ndn-dd';
            css(wrap, {'position':'relative','display':'inline-block','flex':'0 0 auto','width':'210px','max-width':'100%'});
            row.insertBefore(wrap, sel); wrap.appendChild(sel);

            var btn = document.createElement('button'); btn.type = 'button';
            css(btn, {'display':'flex','align-items':'center','gap':'10px','width':'100%','box-sizing':'border-box',
                      'border':'1px solid #d5d5d5','border-radius':'10px','background':'#fff','cursor':'pointer',
                      'padding':'9px 28px 9px 11px','font-size':'14.5px','font-weight':'600','color':'#111',
                      'text-align':'left','min-height':'42px'});
            var sw = document.createElement('span');
            css(sw, {'flex':'0 0 18px','width':'18px','height':'18px','border-radius':'50%','border':'1px solid rgba(0,0,0,.25)'});
            var lb = document.createElement('span');
            css(lb, {'flex':'1 1 auto','overflow':'hidden','text-overflow':'ellipsis','white-space':'nowrap'});
            btn.appendChild(sw); btn.appendChild(lb); wrap.appendChild(btn);
            var car = document.createElement('span');
            css(car, {'position':'absolute','right':'11px','top':'50%','transform':'translateY(-50%)','pointer-events':'none',
                      'width':'0','height':'0','border-left':'5px solid transparent','border-right':'5px solid transparent','border-top':'6px solid #444'});
            wrap.appendChild(car);

            var list = document.createElement('div');
            list.className = 'ndn-dd-list';
            css(list, {'display':'none','position':'absolute','left':'0','top':'calc(100% + 5px)','z-index':'50','width':'100%',
                       'background':'#fff','border':'1px solid #e0e0e0','border-radius':'10px',
                       'box-shadow':'0 12px 28px rgba(0,0,0,.16)','padding':'5px'});
            wrap.appendChild(list);
            function hex(v){ return COLORS[(v||'').toLowerCase()] || '#c9c9c9'; }
            function sync(){
              var o = sel.options[sel.selectedIndex];
              lb.textContent = o ? o.text.trim() : '';
              sw.style.setProperty('background', hex(sel.value), 'important');
              Array.prototype.forEach.call(list.children, function(el){
                var on = el.dataset.val === sel.value;
                css(el, {'background': on ? PURPLE_BG : 'transparent', 'font-weight': on ? '700' : '500'});
              });
            }
            Array.prototype.forEach.call(sel.options, function(o){
              var it = document.createElement('div'); it.dataset.val = o.value;
              css(it, {'display':'flex','align-items':'center','gap':'10px','padding':'9px 11px','border-radius':'8px',
                       'cursor':'pointer','font-size':'14.5px','color':'#111'});
              var cdot = document.createElement('span');
              css(cdot, {'flex':'0 0 18px','width':'18px','height':'18px','border-radius':'50%','border':'1px solid rgba(0,0,0,.25)'});
              cdot.style.setProperty('background', hex(o.value), 'important');
              var t = document.createElement('span'); t.textContent = o.text.trim();
              it.appendChild(cdot); it.appendChild(t);
              it.addEventListener('click', function(e){
                e.preventDefault(); e.stopPropagation();
                sel.value = o.value; sel.dispatchEvent(new Event('change', { bubbles: true }));
                sync(); css(list, {'display':'none'});
              });
              list.appendChild(it);
            });
            btn.addEventListener('click', function(e){
              e.preventDefault(); e.stopPropagation();
              var open = list.style.display === 'block';
              document.querySelectorAll('#bundle-selector .ndn-dd-list').forEach(function(o){ o.style.setProperty('display','none','important'); });
              css(list, {'display': open ? 'none' : 'block'});
            });
            document.addEventListener('click', function(e){ if(!wrap.contains(e.target)) css(list, {'display':'none'}); });
            sel.addEventListener('change', sync);
            sync();
          });
        });

        box.querySelectorAll('input[name="bundle_option"]').forEach(function(r){
          r.addEventListener('change', function(){ paint(box); });
        });
        paint(box);
      }
      if(document.readyState === 'loading'){ document.addEventListener('DOMContentLoaded', function(){ setTimeout(build, 0); }); }
      else { setTimeout(build, 0); }
    })();
    </script>
    <?php endif; ?>
    <?php // Alternativni izbornici: umjesto trake swatcheva -> DVA prilagodena dropdowna
          // (prvo Velicina, zatim Boja s uzorkom boje), isti stil kao na HairMagic+.
          // Ukljucuje se PO PROIZVODU preko ACF prekidaca "Alternativni izbornici"
          // (Orto Bundle – countdown), pa svi ostali proizvodi ostaju nepromijenjeni.
    if ( $gck_alt_dropdowns ) : ?>
    <style>
      #bundle-selector .gck-dd-list::-webkit-scrollbar { width: 8px; }
      #bundle-selector .gck-dd-list::-webkit-scrollbar-thumb { background: #d8d8d8; border-radius: 8px; }
    </style>
    <script>
    (function(){
      var ORANGE = '#ff6d2e';
      /* Okvir izbornika: crn, osim na NORIKS FIT Woman gdje prati roza paletu stranice. */
      var BORDER = <?php
        echo has_term( array( 'orto-kompwom' ), 'product_cat', $product_id ) ? "'#a8536b'"
           : ( has_term( array( 'orto-slim', 'orto-sculptbrief' ), 'product_cat', $product_id ) ? "'#a3336b'"
           : ( has_term( array( 'orto-buildshirt' ), 'product_cat', $product_id ) ? "'#a8705a'"
           : ( has_term( array( 'orto-hands' ), 'product_cat', $product_id ) ? "'#a9683f'"
           : ( has_term( array( 'orto-celleg' ), 'product_cat', $product_id ) ? "'#a4557f'"
           : ( has_term( array( 'orto-stepcloud' ), 'product_cat', $product_id ) ? "'#f0581a'"
           : ( has_term( array( 'orto-slabproof', 'orto-insoles' ), 'product_cat', $product_id ) ? "'#d2632e'"
           : ( has_term( array( 'orto-brassiere' ), 'product_cat', $product_id ) ? "'#a65a5d'"
           : ( has_term( array( 'orto-blanket' ), 'product_cat', $product_id ) ? "'#7a5aa3'"
           : ( has_term( array( 'orto-bratank' ), 'product_cat', $product_id ) ? "'#b57e7e'"
           : ( has_term( array( 'orto-floatsuit' ), 'product_cat', $product_id ) ? "'#0a97d5'"
           : ( has_term( array( 'orto-phonestrap' ), 'product_cat', $product_id ) ? "'#a9683f'"
           : ( has_term( array( 'orto-winecooler' ), 'product_cat', $product_id ) ? "'#a9683f'"
           : ( has_term( array( 'orto-doggo' ), 'product_cat', $product_id ) ? "'#1c3b4b'"
           : ( has_term( array( 'orto-bracelet' ), 'product_cat', $product_id ) ? "'#105a85'"
           : ( has_term( array( 'orto-supportsocks' ), 'product_cat', $product_id ) ? "'#a9683f'"
           : ( has_term( array( 'orto-tuck', 'orto-polo', 'orto-raincoat', 'orto-titaniumpan', 'orto-fleecetights', 'orto-smartjacket', 'orto-utilitypants', 'orto-hoodie', 'orto-catfountain', 'orto-litterbox', 'orto-sleepearplugs', 'orto-travelpillow', 'orto-fleeceshawl', 'orto-orthomules', 'orto-widetoeshoes', 'orto-thermoboots', 'orto-leatherboots', 'orto-snugboot', 'orto-techtee', 'orto-mattresstopper', 'orto-antitheftbag' ), 'product_cat', $product_id ) ? "'#a9683f'"
           : ( has_term( array( 'orto-harness' ), 'product_cat', $product_id ) ? "'#2b7a6f'"
           : ( has_term( array( 'orto-seatcover' ), 'product_cat', $product_id ) ? "'#b5532c'"
           : ( has_term( array( 'orto-corksandals' ), 'product_cat', $product_id ) ? "'#9e7446'"
           : ( has_term( array( 'orto-anklesleeve' ), 'product_cat', $product_id ) ? "'#24476b'"
           : ( has_term( array( 'orto-slippers' ), 'product_cat', $product_id ) ? "'#5f7f57'"
           : ( has_term( array( 'orto-kneetape' ), 'product_cat', $product_id ) ? "'#1f6fd0'"
           : ( has_term( array( 'orto-dishsheets' ), 'product_cat', $product_id ) ? "'#1f568e'"
           : ( has_term( array( 'orto-maternityleggings' ), 'product_cat', $product_id ) ? "'#c9606a'"
           : ( has_term( array( 'orto-dograincoat' ), 'product_cat', $product_id ) ? "'#a87508'"
           : ( has_term( array( 'orto-modalsweatshirt' ), 'product_cat', $product_id ) ? "'#1f568e'"
           : ( has_term( array( 'orto-silkboxers' ), 'product_cat', $product_id ) ? "'#1f568e'"
           : ( has_term( array( 'orto-ultrasoniccleaner' ), 'product_cat', $product_id ) ? "'#1f8a68'"
           : ( has_term( array( 'orto-pillorganizer' ), 'product_cat', $product_id ) ? "'#3d7a5c'"
           : ( has_term( array( 'orto-bottlesling' ), 'product_cat', $product_id ) ? "'#5e6b48'"
           : ( has_term( array( 'orto-showertowel' ), 'product_cat', $product_id ) ? "'#2f6fa8'"
           : ( has_term( array( 'orto-petdental' ), 'product_cat', $product_id ) ? "'#2a8a78'"
           : ( has_term( array( 'orto-calmingcollar' ), 'product_cat', $product_id ) ? "'#594aa5'"
           : ( has_term( array( 'orto-therapillow' ), 'product_cat', $product_id ) ? "'#2c3b4e'"
           : ( has_term( array( 'orto-dualpillow', 'orto-kidspillow' ), 'product_cat', $product_id ) ? "'#1f568e'"
           : ( has_term( array( 'orto-pethairglove' ), 'product_cat', $product_id ) ? "'#1f568e'"
           : ( has_term( array( 'orto-compressionsocks' ), 'product_cat', $product_id ) ? "'#b8264f'"
           : ( has_term( array( 'orto-seatcushion' ), 'product_cat', $product_id ) ? "'#b83a72'"
           : ( has_term( array( 'orto-upholsterycleaner' ), 'product_cat', $product_id ) ? "'#1f568e'"
           : ( has_term( array( 'orto-kneelight' ), 'product_cat', $product_id ) ? "'#bd1e2e'"
           : ( has_term( array( 'orto-travelkit' ), 'product_cat', $product_id ) ? "'#e8590c'"
           : ( has_term( array( 'orto-breadbag' ), 'product_cat', $product_id ) ? "'#a9683f'"
           : ( has_term( array( 'orto-neckmassager' ), 'product_cat', $product_id ) ? "'#a9683f'"
           : ( has_term( array( 'orto-groundingmat' ), 'product_cat', $product_id ) ? "'#2f6b3a'"
           : ( has_term( array( 'orto-grillbasket' ), 'product_cat', $product_id ) ? "'#a33428'"
           : ( has_term( array( 'orto-hikingshoes' ), 'product_cat', $product_id ) ? "'#3f6b45'"
           : ( has_term( array( 'orto-hoodiedress' ), 'product_cat', $product_id ) ? "'#a9683f'"
           : ( has_term( array( 'orto-minimizerbra' ), 'product_cat', $product_id ) ? "'#a9683f'"
           : ( has_term( array( 'orto-cashmeresweater' ), 'product_cat', $product_id ) ? "'#a9683f'"
           : ( has_term( array( 'orto-nursingbra' ), 'product_cat', $product_id ) ? "'#a9683f'"
           : ( has_term( array( 'orto-airtravel' ), 'product_cat', $product_id ) ? "'#b8282e'"
           : ( has_term( array( 'orto-vacuumsealer' ), 'product_cat', $product_id ) ? "'#a9683f'"
           : ( has_term( array( 'orto-dogbed' ), 'product_cat', $product_id ) ? "'#a9683f'"
           : ( has_term( array( 'orto-slingbag' ), 'product_cat', $product_id ) ? "'#a9683f'"
           : ( has_term( array( 'orto-travelbag' ), 'product_cat', $product_id ) ? "'#a9683f'"
           : ( has_term( array( 'orto-wafflelongsleeve' ), 'product_cat', $product_id ) ? "'#4d7a5a'"
           : ( has_term( array( 'orto-sleepset' ), 'product_cat', $product_id ) ? "'#a8323e'"
           : ( has_term( array( 'orto-bathmat', 'orto-cloudclogs', 'orto-plushblanket' ), 'product_cat', $product_id ) ? "'#1f568e'"
           : ( has_term( array( 'orto-comfortjeans' ), 'product_cat', $product_id ) ? "'#1f568e'"
           : ( has_term( array( 'orto-relief' ), 'product_cat', $product_id ) ? "'#2f8f7d'" : "'#111111'" ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ) ); ?>;
      function css(el, o){ if(!el) return; for(var k in o){ el.style.setProperty(k, o[k], 'important'); } }

      /* Jedan prilagodeni dropdown. items = [{value, label, color|null, pick()}] */
      function makeDD(opts){
        var wrap = document.createElement('span');
        wrap.className = 'gck-dd';
        /* fiksne sirine — izbornik boje se NE rasteze preko cijele kartice.
           Na uskim zaslonima red se prelomi (flex-wrap), pa nista ne ispada. */
        css(wrap, {'position':'relative','display':'inline-block','flex':'0 0 auto',
                   'width':opts.width,'min-width':(opts.minWidth || '0'),'max-width':'100%','vertical-align':'middle'});

        var btn = document.createElement('button');
        btn.type = 'button'; btn.className = 'gck-dd-btn';
        btn.setAttribute('aria-haspopup','listbox'); btn.setAttribute('aria-expanded','false');
        /* isti stil kao stari <select>, samo s CRNIM okvirom: 1px, radius 4px, 18px/600 */
        css(btn, {'display':'flex','align-items':'center','gap':'8px','width':'100%','box-sizing':'border-box',
                  'border':'1px solid ' + BORDER,'border-radius':'4px','background':'#fff','cursor':'pointer',
                  'padding':'4px 26px 4px 10px','font-size':'18px','font-weight':'600','color':'#333',
                  'text-align':'left','min-height':'40px','line-height':'1.3','white-space':'nowrap'});
        var sw = document.createElement('span');
        css(sw, {'flex':'0 0 20px','width':'20px','height':'20px','border-radius':'4px',
                 'border':'1px solid rgba(0,0,0,.2)','display':opts.hasColor ? 'block' : 'none'});
        var lab = document.createElement('span');
        css(lab, {'flex':'1 1 auto','overflow':'hidden','text-overflow':'ellipsis','white-space':'nowrap','line-height':'1.2'});
        btn.appendChild(sw); btn.appendChild(lab);

        var car = document.createElement('span');
        css(car, {'position':'absolute','right':'10px','top':'50%','transform':'translateY(-50%)','pointer-events':'none',
                  'width':'0','height':'0','border-left':'5px solid transparent','border-right':'5px solid transparent',
                  'border-top':'6px solid #444'});

        var list = document.createElement('div');
        list.className = 'gck-dd-list'; list.setAttribute('role','listbox');
        css(list, {'display':'none','position':'absolute','left':'0','top':'calc(100% + 4px)','z-index':'60',
                   'width':'max-content','min-width':'100%','max-height':'268px','overflow-y':'auto','background':'#fff',
                   'border':'1px solid #e0e0e0','border-radius':'8px','box-shadow':'0 10px 26px rgba(0,0,0,.16)','padding':'4px'});

        wrap.appendChild(btn); wrap.appendChild(car); wrap.appendChild(list);

        function close(){ css(list, {'display':'none'}); btn.setAttribute('aria-expanded','false'); css(btn, {'border-color':BORDER}); }
        function open(){
          document.querySelectorAll('#bundle-selector .gck-dd-list').forEach(function(o){ o.style.setProperty('display','none','important'); });
          css(list, {'display':'block'}); btn.setAttribute('aria-expanded','true'); css(btn, {'border-color':BORDER});
        }
        btn.addEventListener('click', function(e){ e.preventDefault(); e.stopPropagation(); (list.style.display === 'block') ? close() : open(); });
        document.addEventListener('click', function(e){ if(!wrap.contains(e.target)) close(); });
        document.addEventListener('keydown', function(e){ if(e.key === 'Escape') close(); });

        var items = [];
        opts.items.forEach(function(o){
          var it = document.createElement('div');
          it.setAttribute('role','option'); it.dataset.val = o.value;
          css(it, {'display':'flex','align-items':'center','gap':'10px','padding':'8px 12px 8px 10px','border-radius':'4px',
                   'cursor':'pointer','font-size':'16px','font-weight':'600','color':'#333','line-height':'1.25','white-space':'nowrap'});
          if(o.color){
            var c = document.createElement('span');
            css(c, {'flex':'0 0 20px','width':'20px','height':'20px','border-radius':'4px','border':'1px solid rgba(0,0,0,.15)'});
            c.style.setProperty('background', o.color, 'important');
            if(o.image && o.image !== 'none'){
              css(c, {'background-image':o.image,'background-size':'cover','background-position':'center'});
            }
            it.appendChild(c);
          }
          var tx = document.createElement('span'); tx.textContent = o.label; it.appendChild(tx);
          it.addEventListener('mouseenter', function(){ if(it.dataset.val !== wrap.dataset.val) css(it, {'background':'#f6f6f6'}); });
          it.addEventListener('mouseleave', function(){ if(it.dataset.val !== wrap.dataset.val) css(it, {'background':'transparent'}); });
          it.addEventListener('click', function(e){ e.preventDefault(); e.stopPropagation(); o.pick(); setCurrent(o); close(); });
          list.appendChild(it); items.push({ o: o, el: it });
        });

        function setCurrent(o){
          wrap.dataset.val = o.value;
          lab.textContent = o.label;
          if(o.color) sw.style.setProperty('background', o.color, 'important');
          if(o.image && o.image !== 'none'){
            css(sw, {'background-image':o.image,'background-size':'cover','background-position':'center'});
          } else {
            sw.style.removeProperty('background-image');
          }
          items.forEach(function(x){
            var on = x.o.value === o.value;
            x.el.setAttribute('aria-selected', on ? 'true' : 'false');
            css(x.el, {'background': on ? '#fff1e9' : 'transparent', 'font-weight': on ? '700' : '500'});
          });
        }
        wrap.setCurrent = setCurrent;
        return wrap;
      }

      /* registar svih izbornika velicine — osnovni skript sinkronizira velicine
         tako da drugim <select>-ima postavi .value BEZ 'change' dogadaja, pa
         gumbe moramo osvjeziti sami. */
      var sizeRegs = [];
      function syncAllSizes(){
        sizeRegs.forEach(function(r){
          var cur = r.items.filter(function(i){ return i.value === r.sel.value; })[0];
          if(cur) r.dd.setCurrent(cur);
        });
      }

      function build(){
        var box = document.getElementById('bundle-selector');
        if(!box || box.dataset.gckDdDone) return;
        box.dataset.gckDdDone = '1';

        box.querySelectorAll('.bundle-attr-row').forEach(function(row){
          if(row.querySelector('.gck-dd') || row.querySelector('.hgm-selwrap')) return;
          var sel   = row.querySelector('.gck-size-select');
          var swGrp = row.querySelector('.color-swatches');
          if(!sel && !swGrp) return;

          css(row, {'display':'flex','align-items':'center','gap':'8px','flex-wrap':'wrap','width':'100%'});

          /* 1) VELICINA */
          if(sel){
            var sizeItems = Array.prototype.map.call(sel.options, function(o){
              return { value: o.value, label: o.text.trim(), color: null,
                       pick: function(){ sel.value = o.value; sel.dispatchEvent(new Event('change', { bubbles: true })); } };
            });
            var sizeDD = makeDD({ items: sizeItems, width: 'auto', minWidth: '96px', hasColor: false, grow: false });
            row.insertBefore(sizeDD, row.firstChild);
            css(sel, {'display':'none'});
            var cur = sizeItems.filter(function(i){ return i.value === sel.value; })[0] || sizeItems[0];
            if(cur) sizeDD.setCurrent(cur);
            sizeRegs.push({ sel: sel, dd: sizeDD, items: sizeItems });
            sel.addEventListener('change', function(){
              var c = sizeItems.filter(function(i){ return i.value === sel.value; })[0];
              if(c) sizeDD.setCurrent(c);
            });
          }

          /* 2) BOJA — uzorci se citaju iz postojecih .swatch-circle elemenata */
          if(swGrp){
            var swatches = Array.prototype.slice.call(swGrp.querySelectorAll('.swatch'));
            if(swatches.length){
              var colorItems = swatches.map(function(sw){
                var circle = sw.querySelector('.swatch-circle');
                var bg = circle ? getComputedStyle(circle).backgroundColor : '';
                var bgi = circle ? getComputedStyle(circle).backgroundImage : 'none';
                if(!bg || bg === 'rgba(0, 0, 0, 0)') bg = '#cccccc';
                return { value: sw.dataset.value || '', label: sw.dataset.value || sw.title || '', color: bg, image: bgi,
                         /* NE sw.click(): klik bi doplovio do <label class="bundle-option">
                            i prebacio odabranu ponudu. Ne-bubbling klik pokrece samo
                            slusac na swatchu (postavi hidden input + .active). */
                         pick: function(){ sw.dispatchEvent(new MouseEvent('click', { bubbles: false })); } };
              });
              var colorDD = makeDD({ items: colorItems, width: 'auto', minWidth: '176px', hasColor: true, grow: false });
              /* boja ide ODMAH IZA velicine */
              var sizeEl = row.querySelector('.gck-dd');
              if(sizeEl && sizeEl.nextSibling) row.insertBefore(colorDD, sizeEl.nextSibling);
              else if(sizeEl) row.appendChild(colorDD);
              else row.insertBefore(colorDD, row.firstChild);
              css(swGrp, {'display':'none'});
              var active = swGrp.querySelector('.swatch.active') || swatches[0];
              var cc = colorItems.filter(function(i){ return i.value === (active.dataset.value || ''); })[0] || colorItems[0];
              if(cc){ cc.pick(); colorDD.setCurrent(cc); }
            }
          }

          /* 3) TRECI IZBORNIK (NORIKS FlexShirt: Rukav) — isti prikaz kao velicina i boja.
             Originalni <select> ostaje u DOM-u (samo skriven), pa se meta i dalje salje. */
          var xsel = row.querySelector('.gck-extra-select');
          if(xsel && !xsel.dataset.gckDdDone){
            xsel.dataset.gckDdDone = '1';
            var xItems = Array.prototype.map.call(xsel.options, function(o){
              return { value: o.value, label: o.text.trim(), color: null,
                       pick: function(){ xsel.value = o.value; xsel.dispatchEvent(new Event('change', { bubbles: true })); } };
            });
            var xDD = makeDD({ items: xItems, width: 'auto', minWidth: '152px', hasColor: false, grow: false });
            xDD.classList.add('gck-dd-extra');
            row.appendChild(xDD);
            css(xsel, {'display':'none'});
            var xcur = xItems.filter(function(i){ return i.value === xsel.value; })[0] || xItems[0];
            if(xcur) xDD.setCurrent(xcur);
            xsel.addEventListener('change', function(){
              var c = xItems.filter(function(i){ return i.value === xsel.value; })[0];
              if(c) xDD.setCurrent(c);
            });
          }
        });

        /* promjena velicine u 1. redu -> osnovni skript prepise ostale selectove:
           nakon toga osvjezimo sve gumbe (u sljedecem tick-u). */
        box.addEventListener('change', function(e){
          var t = e.target;
          if(t && t.classList && t.classList.contains('gck-size-select')) setTimeout(syncAllSizes, 0);
        }, true);
        box.querySelectorAll('input[name="bundle_option"]').forEach(function(r){
          r.addEventListener('change', function(){ setTimeout(syncAllSizes, 60); });
        });
      }
      /* Na uskom ekranu svi izbornici moraju biti jednako siroki. makeDD postavlja
         inline width s !important, pa ga ovdje prepisujemo (CSS ga ne moze nadjacati). */
      function fitWidths(){
        <?php if ( ! has_term( array( 'orto-sr' ), 'product_cat', $product_id ) ) : ?>return;<?php endif; ?>
        var narrow = window.matchMedia('(max-width: 560px)').matches;
        document.querySelectorAll('#bundle-selector .bundle-pair .gck-dd').forEach(function(d){
          if(!d.dataset.gckW) d.dataset.gckW = d.style.width || '';
          if(narrow){ d.style.setProperty('width','100%','important'); }
          else if(d.dataset.gckW){ d.style.setProperty('width', d.dataset.gckW, 'important'); }
        });
      }
      /* radi tek kad je osnovni skript vec postavio pocetne swatcheve */
      if(document.readyState === 'loading'){ document.addEventListener('DOMContentLoaded', function(){ setTimeout(function(){ build(); fitWidths(); }, 0); }); }
      else { setTimeout(function(){ build(); fitWidths(); }, 0); }
      window.addEventListener('resize', function(){ setTimeout(fitWidths, 80); });
      document.addEventListener('change', function(e){
        if(e.target && e.target.name === 'bundle_option') setTimeout(fitWidths, 60);
      }, true);
    })();
    </script>
    <?php endif; ?>
    <?php if ( $gck_side_select ) : ?>
    <style>
      /* KneeFix: Veličina + Stranica jedan uz drugi u istom redu, s brojem komada. */
      #bundle-selector .bundle-pairs { counter-reset: kfxpair; }
      #bundle-selector .bundle-pair  { counter-increment: kfxpair; }
      #bundle-selector .bundle-pair .bundle-attr-row {
          display: flex !important;
          flex-wrap: nowrap !important;
          align-items: center;
          justify-content: flex-start;
          gap: 8px;
          width: 100%;
      }
      /* Fiksna sirina broja da se izbornici u svim redovima poravnaju. */
      #bundle-selector .bundle-pair .bundle-attr-row:before {
          content: "#" counter(kfxpair);
          flex: 0 0 24px;
          text-align: right;
          font-size: 13px; font-weight: 700; color: #6b6b6b;
          font-variant-numeric: tabular-nums;
      }
      /* Veličina prva, Stranica druga — kao na referenci; oba uska (širina po sadržaju). */
      #bundle-selector .bundle-pair .gck-size-select {
          order: 1;
          flex: 0 1 auto;
          display: inline-block !important;
          width: auto !important;
          max-width: 60% !important;
          min-width: 0 !important;
          font-size: 14px;
          padding: 9px 26px 9px 10px;
          text-overflow: ellipsis;
      }
      #bundle-selector .bundle-pair .gck-side-select {
          order: 2;
          flex: 0 0 auto;
          display: inline-block !important;
          width: auto !important;
          max-width: 40% !important;
          min-width: 0 !important;
          font-size: 14px;
          padding: 9px 26px 9px 10px;
      }
      @media (max-width: 600px) {
          #bundle-selector .bundle-pair .bundle-attr-row { gap: 6px; }
          #bundle-selector .bundle-pair .gck-side-select,
          #bundle-selector .bundle-pair .gck-size-select { font-size: 13px; padding: 9px 22px 9px 8px; }
      }
    </style>
    <?php endif; ?>
    <?php if ( $gck_single_is_color ) : ?>
    <style>
      /* Jedan izbornik = boja: broj komada (#1, #2 …) + uzorak boje UNUTAR izbornika. */
      #bundle-selector .bundle-pairs { counter-reset: clrpair; }
      #bundle-selector .bundle-pair  { counter-increment: clrpair; }
      #bundle-selector .bundle-pair .bundle-attr-row {
          display: flex !important; flex-wrap: nowrap !important; align-items: center;
          justify-content: flex-start; gap: 8px; width: 100%;
      }
      #bundle-selector .bundle-pair .bundle-attr-row:before {
          content: "#" counter(clrpair);
          flex: 0 0 24px; text-align: right;
          font-size: 13px; font-weight: 700; color: #6b6b6b; font-variant-numeric: tabular-nums;
      }
      #bundle-selector .gck-cdd { position: relative; flex: 1 1 auto; min-width: 0; max-width: 260px; }
      #bundle-selector .gck-cdd-btn {
          display: flex; align-items: center; gap: 9px; width: 100%; box-sizing: border-box;
          border: 1px solid #111; border-radius: 4px; background: #fff; cursor: pointer;
          padding: 8px 26px 8px 10px; font-size: 15px; font-weight: 600; color: #333; text-align: left; min-height: 40px;
      }
      #bundle-selector .gck-cdd-sw { flex: 0 0 20px; width: 20px; height: 20px; border-radius: 4px; border: 1px solid rgba(0,0,0,.2); }
      #bundle-selector .gck-cdd-car { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); pointer-events: none;
          width: 0; height: 0; border-left: 5px solid transparent; border-right: 5px solid transparent; border-top: 6px solid #444; }
      #bundle-selector .gck-cdd-list { display: none; position: absolute; left: 0; top: calc(100% + 4px); z-index: 60;
          width: max-content; min-width: 100%; max-height: 268px; overflow-y: auto; background: #fff;
          border: 1px solid #e0e0e0; border-radius: 8px; box-shadow: 0 10px 26px rgba(0,0,0,.16); padding: 4px; }
      #bundle-selector .gck-cdd-list.is-open { display: block; }
      #bundle-selector .gck-cdd-opt { display: flex; align-items: center; gap: 10px; padding: 8px 12px 8px 10px;
          border-radius: 4px; cursor: pointer; font-size: 15px; font-weight: 600; color: #333; white-space: nowrap; }
      #bundle-selector .gck-cdd-opt:hover { background: #f6f6f6; }
      #bundle-selector .gck-cdd-opt[aria-selected="true"] { background: #fff1e9; font-weight: 700; }
      #bundle-selector .gck-color-select.is-hidden { position: absolute !important; width: 1px !important; height: 1px !important;
          opacity: 0 !important; pointer-events: none !important; }
      @media (max-width: 600px) {
          #bundle-selector .bundle-pair .bundle-attr-row { gap: 6px; }
          #bundle-selector .gck-cdd-btn { font-size: 14px; padding: 8px 24px 8px 9px; }
      }
    </style>
    <script>
    (function(){
      /* Izbornik boje s uzorkom UNUTAR polja — isti princip kao alternativni izbornici na majicama. */
      function slugify(v){
        return (v||'').toString().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'')
          .replace(/\u0111/g,'d').replace(/[^a-z0-9]+/g,'-').replace(/^-+|-+$/g,'');
      }
      var probeCache = {};
      function colorOf(val){
        var slug = slugify(val);
        if(probeCache[slug]) return probeCache[slug];
        var el = document.createElement('span');
        el.className = 'swatch-circle color-' + slug;
        el.style.position = 'absolute'; el.style.left = '-9999px';
        document.body.appendChild(el);
        var cs = getComputedStyle(el);
        var out = { bg: cs.backgroundColor, img: cs.backgroundImage };
        document.body.removeChild(el);
        probeCache[slug] = out;
        return out;
      }
      function paint(node, val){
        var c = colorOf(val);
        node.style.setProperty('background-color', c.bg, 'important');
        if(c.img && c.img !== 'none'){
          node.style.setProperty('background-image', c.img, 'important');
          node.style.setProperty('background-size', 'cover', 'important');
          node.style.setProperty('background-position', 'center', 'important');
        } else {
          node.style.removeProperty('background-image');
        }
      }
      var regs = [];
      function buildOne(sel){
        if(sel.dataset.cddDone) return;
        sel.dataset.cddDone = '1';
        var wrap = document.createElement('span'); wrap.className = 'gck-cdd';
        var btn  = document.createElement('button'); btn.type = 'button'; btn.className = 'gck-cdd-btn';
        btn.setAttribute('aria-haspopup','listbox'); btn.setAttribute('aria-expanded','false');
        var sw   = document.createElement('span'); sw.className = 'gck-cdd-sw';
        var lab  = document.createElement('span'); lab.style.flex = '1 1 auto'; lab.style.overflow = 'hidden';
        lab.style.textOverflow = 'ellipsis'; lab.style.whiteSpace = 'nowrap';
        btn.appendChild(sw); btn.appendChild(lab);
        var car  = document.createElement('span'); car.className = 'gck-cdd-car';
        var list = document.createElement('div'); list.className = 'gck-cdd-list'; list.setAttribute('role','listbox');
        wrap.appendChild(btn); wrap.appendChild(car); wrap.appendChild(list);

        function close(){ list.classList.remove('is-open'); btn.setAttribute('aria-expanded','false'); }
        function open(){
          Array.prototype.forEach.call(document.querySelectorAll('#bundle-selector .gck-cdd-list'), function(o){ o.classList.remove('is-open'); });
          list.classList.add('is-open'); btn.setAttribute('aria-expanded','true');
        }
        btn.addEventListener('click', function(e){ e.preventDefault(); e.stopPropagation(); list.classList.contains('is-open') ? close() : open(); });
        document.addEventListener('click', function(e){ if(!wrap.contains(e.target)) close(); });
        document.addEventListener('keydown', function(e){ if(e.key === 'Escape') close(); });

        var opts = [];
        Array.prototype.forEach.call(sel.options, function(op){
          var it = document.createElement('div');
          it.className = 'gck-cdd-opt'; it.setAttribute('role','option'); it.dataset.val = op.value;
          var c = document.createElement('span'); c.className = 'gck-cdd-sw'; paint(c, op.value);
          var t = document.createElement('span'); t.textContent = op.textContent;
          it.appendChild(c); it.appendChild(t);
          it.addEventListener('click', function(e){
            e.preventDefault(); e.stopPropagation();
            sel.value = op.value;
            sel.dispatchEvent(new Event('change', { bubbles: true }));
            sync(); close();
          });
          list.appendChild(it); opts.push(it);
        });
        function sync(){
          var v = sel.value || (sel.options[0] && sel.options[0].value) || '';
          lab.textContent = (sel.selectedOptions && sel.selectedOptions[0]) ? sel.selectedOptions[0].textContent : v;
          paint(sw, v);
          opts.forEach(function(it){ it.setAttribute('aria-selected', it.dataset.val === v ? 'true' : 'false'); });
        }
        sel.classList.add('is-hidden');
        sel.parentNode.insertBefore(wrap, sel);
        sel.addEventListener('change', sync);
        sync();
        regs.push(sync);
      }
      function build(){
        var box = document.getElementById('bundle-selector');
        if(!box) return;
        Array.prototype.forEach.call(box.querySelectorAll('.gck-color-select'), buildOne);
      }
      function syncAll(){ regs.forEach(function(f){ f(); }); }
      if(document.readyState === 'loading'){ document.addEventListener('DOMContentLoaded', build); } else { build(); }
      setTimeout(build, 400);
      /* osnovni skript mijenja .value bez 'change' dogadaja — osvjezi gumbe sami */
      document.addEventListener('click', function(){ setTimeout(syncAll, 0); });
      var t = 0, iv = setInterval(function(){ syncAll(); if(++t > 12) clearInterval(iv); }, 500);
    })();
    </script>
    <?php endif; ?>
    <?php if ( $gck_no_attrs ) : ?>
    <style>
      /* Bunion (no-attrs): nema selektora — makni divider iznad prazne .bundle-pairs. */
      #bundle-selector.is-no-attrs .bundle-pairs { border-top: 0 !important; padding-top: 0 !important; margin-top: 0 !important; }
      /* Brez atributov nema sto prikazati u .bundle-pairs — prazni redovi su samo dizali visinu odabrane kartice. */
      #bundle-selector.is-no-attrs .bundle-pairs { display: none !important; }
    </style>
    <?php endif; ?>
    <?php // Leak boxers + kompresijske majice: size-chart link top-right, directly above the bundle buttons.
    if ( has_term( array( 'orto-leak-boxers', 'orto-kompresijske-majice' ), 'product_cat', $product_id ) ) : ?>
    <div class="gck-size-link-wrap" style="text-align:right; margin:0 0 10px 0;">
        <a id="open-size-chartCustom" href="#size-chart" class="gck-size-link">
            <svg style="margin-right:5px;width:20px;height:20px;display:inline-block;vertical-align:middle;" xmlns="http://www.w3.org/2000/svg" width="18" height="19" viewBox="0 0 18 19" fill="none"><path d="M11.4124 2.58464L2.08525 11.9118C1.86558 12.1315 1.86558 12.4876 2.08525 12.7073L5.78977 16.4118C6.00944 16.6315 6.3656 16.6315 6.58527 16.4118L15.9124 7.08466C16.1321 6.86499 16.1321 6.50883 15.9124 6.28916L12.2079 2.58464C11.9883 2.36497 11.6321 2.36497 11.4124 2.58464Z" stroke="#111213" stroke-width="0.84375"></path></svg>
            Tablica veličina
        </a>
    </div>
    <?php endif; ?>
    <div id="bundle-selector" class="bundle-box<?php echo $gck_single_size ? ' is-single-size' : ''; ?><?php echo $gck_no_attrs ? ' is-no-attrs' : ''; ?>" data-split-garments="<?php echo $gck_split_garments ? '1' : '0'; ?>">
        <?php
        $default_index = ( $precheck_second && count( $offers ) > 2 ) ? 2 : 0;
        // NORIKS BraTank: kao na originalu je predizbrana srednja ponuda.
        if ( has_term( array( 'orto-bratank' ), 'product_cat', $product_id ) && count( $offers ) > 1 ) { $default_index = 1; }
        // NORIKS ShowerTowel: kao na originalu je predizbrana srednja ponuda (2x kom).
        if ( has_term( array( 'orto-showertowel' ), 'product_cat', $product_id ) && count( $offers ) > 1 ) { $default_index = 1; }
        // NORIKS HoodieDress: kao na originalu (Kaching "Duo") je predizbrana srednja ponuda (2x kom).
        if ( has_term( array( 'orto-hoodiedress' ), 'product_cat', $product_id ) && count( $offers ) > 1 ) { $default_index = 1; }
        // NORIKS DogBed: kao na originalu (Kaching "1 ACHETE = 1 OFFERT", predizbrano) je predizbrana ponuda 2x kom.
        if ( has_term( array( 'orto-dogbed' ), 'product_cat', $product_id ) && count( $offers ) > 1 ) { $default_index = 1; }
        // NORIKS CalmingCollar: kao na originalu (Kaching "Buy 2, get 1 free") je predizbrana srednja ponuda (3x kom).
        if ( has_term( array( 'orto-calmingcollar' ), 'product_cat', $product_id ) && count( $offers ) > 1 ) { $default_index = 1; }
        // NORIKS Tuck: kao na originalu je predizbrana ponuda 2x kom.
        // NORIKS PhoneStrap: kao na originalu je predizbrana zadnja ponuda (4x, "Best Value").
        if ( has_term( array( 'orto-phonestrap' ), 'product_cat', $product_id ) && count( $offers ) > 3 ) { $default_index = 3; }
        // NORIKS GrillBasket: kao na originalu (Kaching "4x Grill Basket", predizbrano) je predizbrana zadnja ponuda (4x kom).
        if ( has_term( array( 'orto-grillbasket' ), 'product_cat', $product_id ) && count( $offers ) > 2 ) { $default_index = 2; }
        // NORIKS PetHairGlove: kao na originalu (Kaching "Duo", predizbrano) je predizbrana ponuda 2x kom.
        if ( has_term( array( 'orto-pethairglove' ), 'product_cat', $product_id ) && count( $offers ) > 1 ) { $default_index = 1; }
        // NORIKS LeatherBoots: kao na originalu (Kaching "2 Pairs", predizbrano) je predizbrana ponuda 2x kom.
        if ( has_term( array( 'orto-leatherboots' ), 'product_cat', $product_id ) && count( $offers ) > 1 ) { $default_index = 1; }
        // NORIKS CloudClogs: kao na originalu (Kaching "2 Pairs", predizbrano) je predizbrana ponuda 2x kom.
        if ( has_term( array( 'orto-cloudclogs' ), 'product_cat', $product_id ) && count( $offers ) > 1 ) { $default_index = 1; }
        // NORIKS KidsPillow: kao na originalu (Moon Bundles "Duo", predizbrano) je predizbrana ponuda 2x kom.
        if ( has_term( array( 'orto-kidspillow' ), 'product_cat', $product_id ) && count( $offers ) > 1 ) { $default_index = 1; }
        // NORIKS BreadBag: kao na originalu (4 Beutel »BELIEBTESTE WAHL«, predizbrano) je predizbrana ponuda 4x kom.
        if ( has_term( array( 'orto-breadbag' ), 'product_cat', $product_id ) && count( $offers ) > 1 ) { $default_index = 1; }
        // NORIKS CompressionSocks: kao na originalu (Kaching "2 Pairs + 2 Pairs FREE" = 4 para, predizbrano) je predizbrana ponuda 4x para.
        if ( has_term( array( 'orto-compressionsocks' ), 'product_cat', $product_id ) && count( $offers ) > 1 ) { $default_index = 1; }
        // NORIKS NursingBra: kao na originalu (Kaching "2+1 FREE", predizbrano) je predizbrana ponuda 3x kom.
        if ( has_term( array( 'orto-nursingbra' ), 'product_cat', $product_id ) && count( $offers ) > 1 ) { $default_index = 1; }
        // NORIKS PillOrganizer: kao na originalu (Kaching "Buy 1 Get 1 Free", predizbrano) je predizbrana ponuda 2x kom.
        if ( has_term( array( 'orto-pillorganizer' ), 'product_cat', $product_id ) && count( $offers ) > 1 ) { $default_index = 1; }
        // NORIKS Polo: kao na originalu je predizbrana zadnja ponuda (6x kom).
        if ( has_term( array( 'orto-polo' ), 'product_cat', $product_id ) && count( $offers ) > 2 ) { $default_index = 2; }
        // NORIKS PopUp: kao na originalu je predizabran veliki sator (do 3 osobe).
        if ( has_term( array( 'orto-popuptent' ), 'product_cat', $product_id ) && count( $offers ) > 1 ) { $default_index = 1; }
        // NORIKS Sweeper: kao na originalu je predizabrana srednja velicina (66 cm / 26 in, "Most popular size").
        if ( has_term( array( 'orto-sweeper' ), 'product_cat', $product_id ) && count( $offers ) > 1 ) { $default_index = 1; }
        // NORIKS GripSocks: predizbrana ponuda 2 para (David 4.11.).
        if ( has_term( array( 'orto-gripsocks' ), 'product_cat', $product_id ) && count( $offers ) > 1 ) { $default_index = 1; }
        $loop_index    = 0;

        foreach ( $offers as $offer_id => $data ) :
            // SHGIFTS is a single fixed set (4+1+1); render only the first offer row
            // even if the bundle meta happens to carry more than one.
            if ( $gck_shgifts && $loop_index > 0 ) break;
            // LumiWand: kot na originalu se kupi samo 1 kom (+ 4 pokloni pod ponudbo) - David 29.10.
            if ( $loop_index > 0 && has_term( 'orto-lumiwand', 'product_cat', $product_id ) ) break;

            $pairs = (int) ( $data['qty'] ?? 0 );
            if ( $pairs <= 0 ) continue;

            $is_default = ( $loop_index === $default_index );

            $offer_p1 = trim((string)($data['p1'] ?? ''));
            $offer_p2 = trim((string)($data['p2'] ?? ''));
            $offer_tip = strtolower(trim((string)($data['tip'] ?? ''))); // NEW

            // Decide which selector OPTIONS to show for each group in 4-attr case.
            // IMPORTANT: we keep group field keys as-is so values do NOT overwrite.
            // - mixed (or empty) => group0 uses group0 options, group1 uses group1 options
            // - majica => BOTH groups show majica options (source group 0), but group1 keeps its own field keys
            // - bokserica => BOTH groups show bokserica options (source group 1), but group0 keeps its own field keys
            $force_source_group = null; // null = normal
            if ( $show_group_titles ) {
                if ( $offer_tip === 'majica' ) {
                    $force_source_group = 0;
                } elseif ( $offer_tip === 'bokserica' || $offer_tip === 'bokserice' ) {
                    $force_source_group = 1;
                } // mixed or empty => null
            }

            // Price highlights: per-piece regular price + discount %.
            // SHBOX split: real piece count is pairs * 2 (majice + bokserice), so per-piece
            // must use total pieces, not just the paid pairs.
            // SHGIFTS: real piece count is 6 (4 majica + 1 bokserica + 1 čarapa),
            // so per-piece pricing reads sensibly, same idea as the SHBOX split.
            $gck_pieces   = $gck_split_garments ? ( $pairs * 2 ) : ( $gck_shgifts ? 6 : $pairs );
            $per_regular  = ( $gck_pieces > 0 ) ? ( (float) $data['regular'] / $gck_pieces ) : 0;
            $gck_per_new  = ( $gck_split_garments || $gck_shgifts )
                ? ( ( $gck_pieces > 0 ) ? ( floor( ( (float) $data['total'] / $gck_pieces ) * 100 ) / 100 ) : 0 )
                : (float) $data['per'];
            $discount_pct = ( (float) $data['regular'] > 0 )
                ? (int) round( ( ( (float) $data['regular'] - (float) $data['total'] ) / (float) $data['regular'] ) * 100 )
                : 0;
        ?>
            <label style="position: relative; <?php if ( ( ( $loop_index == 1 ||  $loop_index == 3 ) && ! $show_group_titles ) || ( ! empty( $gck_offer_badges ) && isset( $gck_offer_badges[ $loop_index ] ) ) ) : ?> margin-top: 25px;  <?php endif; ?>"
                   class="bundle-option<?php echo $is_default ? ' active' : ''; ?><?php echo $gck_premium_cards ? ' gck-prem' : ''; ?>">

                <?php if ( ! empty( $gck_offer_badges ) && isset( $gck_offer_badges[ $loop_index ] ) ) : ?>
                    <div class="gck-popular-badge gck-popular-badge--offer"><?php echo esc_html( $gck_offer_badges[ $loop_index ] ); ?></div>
                <?php endif; ?>

                <?php if ( ! $show_group_titles ) : ?>
                    <?php if ( $loop_index == 1 ) : ?>
                        <div class="gck-popular-badge">Najpopularnije 🔥</div>
                    <?php endif; ?>

                    <?php if ( $loop_index == 3 ) : ?>
                        <div class="gck-popular-badge-2">Najbolja cena 🔥</div>
                    <?php endif; ?>
                <?php endif; ?>

                <input type="radio"
                    required
                    name="bundle_option"
                    value="<?php echo esc_attr( $offer_id ); ?>"
                    data-total="<?php echo esc_attr( $data['total'] ); ?>"
                    data-qty="<?php echo esc_attr( $pairs ); ?>"
                    <?php checked( $is_default ); ?>>
                    
                    
                    
  

<?php if ( ! empty( $gck_offer_imgs ) && isset( $gck_offer_imgs[ $loop_index ] ) ) : ?><img class="gck-offer-img" data-no-lazy="1" src="<?php echo esc_url( 0 === strpos( $gck_offer_imgs[ $loop_index ], 'http' ) ? $gck_offer_imgs[ $loop_index ] : get_template_directory_uri() . ( false !== strpos( $gck_offer_imgs[ $loop_index ], '/' ) ? '/img/' : '/img/seal/' ) . $gck_offer_imgs[ $loop_index ] ); ?>" alt=""><?php endif; ?><span class="gck-offer-head"><span class="bundle-option-title"><?php echo esc_html( $data['title'] ); ?></span><?php
                  if ( ! empty( $gck_offer_tags ) && isset( $gck_offer_tags[ $loop_index ] ) ) : ?><span class="gck-offer-tag"><?php echo esc_html( $gck_offer_tags[ $loop_index ] ); ?></span><?php endif; ?>
                
                  <?php

    if (  !has_term( array( 'orto-starter' ), 'product_cat', $product_id ) 
    
    && !has_term( array( 'starter-paketi' ), 'product_cat', $product_id ) 
    
    )  :  ?>
                <?php
                  // enota na kartici ponudbe: privzeto "/ kom", carape imajo "/ par" (ACF tekst_2)
                  $gck_unit = isset( $data['unit'] ) ? trim( (string) $data['unit'] ) : '';
                  if ( '' === $gck_unit ) { $gck_unit = '/ kom'; }
                ?>
                <?php if ( $show_price_highlights ) : ?>
                    <br class="gck-hl-break">
                    <span class="gck-offer-prices">
                    <span class="gck-per-chip">
                        <?php if ( $per_regular > $gck_per_new ) : ?>
                            <span class="gck-per-old"><?php echo number_format( $per_regular, 2 ); ?>€</span>
                        <?php endif; ?>
                        <span class="gck-per-new" data-unit="<?php echo esc_attr( $gck_unit ); ?>"><?php echo number_format( $gck_per_new, 2 ); ?>€ <?php echo esc_html( $gck_unit ); ?></span>
                    </span>
                    <?php if ( $discount_pct > 0 ) : ?>
                        <span class="gck-discount-badge">−<?php echo (int) $discount_pct; ?>%</span>
                    <?php endif; ?>
                    </span>
                <?php else : ?>
                    — <span class="bundle-option-title" data-unit="<?php echo esc_attr( $gck_unit ); ?>"><?php echo number_format( $gck_per_new, 2 ); ?>€ <?php echo esc_html( $gck_unit ); ?></span>
                <?php endif; ?>

                
                <?php endif; ?>
                </span><!-- /.gck-offer-head -->

                <?php if ( $gck_premium_cards ) : $gck_save = (float) $data['regular'] - (float) $data['total']; ?>
                  <span class="gck-offer-sub"><?php if ( ! empty( $gck_offer_subs[ $loop_index ] ) ) : ?><span class="gck-offer-sub-txt"><?php echo esc_html( $gck_offer_subs[ $loop_index ] ); ?></span><?php endif; ?><?php if ( $gck_save > 0 ) : ?><span class="gck-offer-save">Uštedite <?php echo esc_html( number_format( $gck_save, 2, ',', '.' ) ); ?> €</span><?php endif; ?></span>
                <?php elseif ( ! empty( $gck_offer_subs ) && isset( $gck_offer_subs[ $loop_index ] ) ) : ?>
                  <span class="gck-offer-sub"><?php echo esc_html( $gck_offer_subs[ $loop_index ] ); ?></span>
                <?php endif; ?>

                <br/>

                <!--
                <div class="bundle-total-line">
                    <span style="font-weight:normal;">Ukupno:</span>
                    <span class="line-total"><?php echo number_format( (float) $data['total'], 2 ); ?>€</span>
                </div>

-->

<div class="bundle-total-line">
    <span style="font-weight:normal;">Ukupno:</span>

    <?php if ( ! empty($data['regular']) && (float)$data['regular'] > (float)$data['total'] ) : ?>
        <span class="gck-regular-price">
            <?php echo number_format( (float) $data['regular'], 2 ); ?>€
        </span>
    <?php endif; ?>

    <span class="line-total"><?php echo number_format( (float) $data['total'], 2 ); ?>€</span>
</div>



                <div class="bundle-pairs <?php echo $is_default ? '' : 'hidden'; ?>"
                     data-offer-id="<?php echo esc_attr( $offer_id ); ?>"
                     data-qty="<?php echo esc_attr( $pairs ); ?>">

                    <?php
                    // Gratis labels: parse "X+Y" from offer title (X = paid, Y = gratis).
                    $gck_paid = 0;
                    $gck_free = 0;
                    if ( $show_gratis && preg_match( '/(\d+)\s*\+\s*(\d+)/u', (string) ( $data['title'] ?? '' ), $gck_m ) ) {
                        $gck_paid = (int) $gck_m[1];
                        $gck_free = (int) $gck_m[2];
                    }
                    $gck_show_sections = ( $show_gratis && ! $show_group_titles && ( $gck_paid + $gck_free ) > 0 && ! $gck_no_attrs );
                    ?>
                    <?php if ( $gck_shgifts ) : ?>
                    <?php
                    // ---- SHGIFTS: SHBOX-style split-garment selector, 3 groups (4+1+1) ----
                    // SAME markup/CSS as the SHBOX split path (.gck-pair-label section
                    // headers + .bundle-pair rows with .color-swatches + .gck-size-select).
                    // Colour/size OPTIONS come from the product's REAL (admin-managed)
                    // attributes — "Boja majice"/"Veličina majice", "Boja bokserice"/
                    // "Veličina bokserice", "Boja čarape"/"Veličina čarape" — grouped by
                    // the garment word via the same helper SHBOX uses ($attr_groups).
                    // Form field names stay stable (majica_color …) so cart/label capture
                    // and the socks-width CSS are unaffected. Falls back to hardcoded
                    // options if a garment group can't be resolved, so it never breaks.
                    // Each item gets its own pair index so all 6 selections reach the cart.
                    $gck_sections = array(
                        array(
                            'label'   => 'Izaberi 4 ' . gck_hr_majice_phrase( 4, false, 'majica' ),
                            'gratis'  => false, 'count' => 4, 'gg' => 0, 'garment' => 'majica',
                            'ckey'    => 'majica_color', 'skey' => 'majica_size',
                            'colors'  => array( 'Crna', 'Bijela', 'Siva', 'Bez', 'Tamnoplava', 'Smeđa', 'Zelena' ),
                            'sizes'   => array( 'S', 'M', 'L', 'XL', '2XL', '3XL', '4XL' ),
                        ),
                        array(
                            'label'   => 'Izaberi 1 ' . gck_hr_majice_phrase( 1, false, 'bokserica' ) . ' gratis',
                            'gratis'  => true, 'count' => 1, 'gg' => 1, 'garment' => 'bokserica',
                            'ckey'    => 'bokserica_color', 'skey' => 'bokserica_size',
                            'colors'  => array( 'Crna', 'Plava', 'Siva', 'Zelena', 'Crvena' ),
                            'sizes'   => array( 'S', 'M', 'L', 'XL', '2XL', '3XL', '4XL' ),
                        ),
                        array(
                            'label'   => 'Izaberi boju čarapa (5 parova)',
                            'gratis'  => true, 'count' => 1, 'gg' => 2, 'garment' => 'carapa',
                            'ckey'    => 'carapa_color', 'skey' => 'carapa_size',
                            'colors'  => array( 'Crna', 'Bijela' ),
                            'sizes'   => array( '39-43', '43-46' ),
                        ),
                    );

                    // Real, admin-managed option lists per garment from the grouped
                    // attributes ($attr_groups was built earlier with the SHBOX helper).
                    $gck_real = array();
                    foreach ( (array) $attr_groups as $grp ) {
                        $c   = $grp['color'] ?? null;
                        $s   = $grp['size'] ?? null;
                        $hay = strtolower(
                            (string) ( $c['label'] ?? '' ) . ' ' . (string) ( $c['key'] ?? '' ) . ' ' .
                            (string) ( $s['label'] ?? '' ) . ' ' . (string) ( $s['key'] ?? '' ) . ' ' .
                            (string) ( $grp['token'] ?? '' )
                        );
                        $cv = $c ? array_values( array_filter( array_map( 'strval', (array) ( $c['values'] ?? array() ) ), 'strlen' ) ) : array();
                        $sv = $s ? array_values( array_filter( array_map( 'strval', (array) ( $s['values'] ?? array() ) ), 'strlen' ) ) : array();
                        if ( strpos( $hay, 'majic' ) !== false )        { $gck_real['majica']    = array( 'colors' => $cv, 'sizes' => $sv ); }
                        elseif ( strpos( $hay, 'bokseric' ) !== false ) { $gck_real['bokserica'] = array( 'colors' => $cv, 'sizes' => $sv ); }
                        elseif ( strpos( $hay, 'carap' ) !== false )    { $gck_real['carapa']    = array( 'colors' => $cv, 'sizes' => $sv ); }
                    }

                    $gck_run = 0;
                    ?>
                    <?php foreach ( $gck_sections as $sec ) :
                        $garment    = (string) $sec['garment'];
                        // Prefer real attribute options; fall back to hardcoded per group.
                        $colors_use = ( ! empty( $gck_real[ $garment ]['colors'] ) ) ? $gck_real[ $garment ]['colors'] : $sec['colors'];
                        $sizes_use  = ( ! empty( $gck_real[ $garment ]['sizes'] ) )  ? $gck_real[ $garment ]['sizes']  : $sec['sizes'];
                    ?>
                        <div class="gck-pair-label<?php echo $sec['gratis'] ? ' is-gratis' : ''; ?>"><?php echo esc_html( $sec['label'] ); ?></div>
                        <?php for ( $k = 1; $k <= (int) $sec['count']; $k++ ) : $gck_run++; ?>
                        <div class="bundle-pair">
                            <div class="bundle-attr-row">
                                <?php if ( ! empty( $colors_use ) && $sec['ckey'] !== '' ) : ?>
                                    <div class="color-swatches"
                                         data-attr-key="<?php echo esc_attr( $sec['ckey'] ); ?>"
                                         data-name="pairs[<?php echo esc_attr( $offer_id ); ?>][<?php echo (int) $gck_run; ?>][<?php echo esc_attr( $sec['ckey'] ); ?>]">
                                        <?php foreach ( $colors_use as $val ) : $slug = sanitize_title( $val ); ?>
                                            <div class="swatch" data-value="<?php echo esc_attr( $val ); ?>" title="<?php echo esc_attr( $val ); ?>">
                                                <span class="swatch-circle color-<?php echo esc_attr( $slug ); ?>"></span>
                                            </div>
                                        <?php endforeach; ?>
                                        <input type="hidden" class="swatch-input"
                                               data-attr-key="<?php echo esc_attr( $sec['ckey'] ); ?>"
                                               name="pairs[<?php echo esc_attr( $offer_id ); ?>][<?php echo (int) $gck_run; ?>][<?php echo esc_attr( $sec['ckey'] ); ?>]"
                                               value="">
                                    </div>
                                <?php endif; ?>
                                <?php if ( ! empty( $sizes_use ) && $sec['skey'] !== '' ) : ?>
                                    <select class="gck-size-select"
                                            data-size-key="<?php echo esc_attr( $sec['skey'] ); ?>"
                                            data-garment-group="<?php echo (int) $sec['gg']; ?>"
                                            name="pairs[<?php echo esc_attr( $offer_id ); ?>][<?php echo (int) $gck_run; ?>][<?php echo esc_attr( $sec['skey'] ); ?>]">
                                        <?php foreach ( $sizes_use as $val ) : ?>
                                            <option value="<?php echo esc_attr( $val ); ?>"><?php echo esc_html( $val ); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endfor; ?>
                    <?php endforeach; ?>
                    <?php else : ?>
                    <?php
                    // Render passes. Normal: single pass, all groups interleaved per pair.
                    // SHBOX split (SKU NORIKS-ORTO-SHBOX): two sections — paid majice, then gratis bokserice.
                    if ( $gck_split_garments ) {
                        $gck_passes = array(
                            array( 'group' => 0, 'label' => 'Izaberi ' . (int) $pairs . ' ' . gck_hr_majice_phrase( $pairs, false, 'majica' ), 'gratis' => false ),
                            array( 'group' => 1, 'label' => 'Izaberi još ' . (int) $pairs . ' ' . gck_hr_majice_phrase( $pairs, true, 'bokserica' ), 'gratis' => true ),
                        );
                    } else {
                        $gck_passes = array( array( 'group' => null, 'label' => null, 'gratis' => false ) );
                    }
                    ?>
                    <?php foreach ( $gck_passes as $gck_pass ) : ?>
                        <?php if ( $gck_pass['label'] !== null ) : ?>
                            <div class="gck-pair-label<?php echo $gck_pass['gratis'] ? ' is-gratis' : ''; ?>"><?php echo esc_html( $gck_pass['label'] ); ?></div>
                        <?php endif; ?>
                    <?php
                    // NORIKS SeamThong: komplet = 2 tange, vsaka tanga svoja velikost in barva (David 29.10.).
                    $gck_rows = has_term( 'orto-seamthong', 'product_cat', $product_id ) ? $pairs * 2 : $pairs;
                    ?>
                    <?php for ( $i = 1; $i <= $gck_rows; $i++ ) : ?>
                        <?php if ( $gck_pass['group'] === null && $gck_show_sections && $gck_paid > 0 && $i === 1 ) : ?>
                            <div class="gck-pair-label">Izaberi <?php echo (int) $gck_paid; ?> <?php echo esc_html( gck_hr_majice_phrase( $gck_paid, false, $gck_garment ) ); ?></div>
                        <?php endif; ?>
                        <?php if ( $gck_pass['group'] === null && $gck_show_sections && $gck_free > 0 && $i === ( $gck_paid + 1 ) ) : ?>
                            <div class="gck-pair-label is-gratis">Izaberi još <?php echo (int) $gck_free; ?> <?php echo esc_html( gck_hr_majice_phrase( $gck_free, true, $gck_garment ) ); ?></div>
                        <?php endif; ?>
                        <?php // NORIKS BirthWrap (David 20.11.): v vsaki kartici jasno, kaj pomeni velikost + povezava do tablice velicin.
                        if ( $gck_pass['group'] === null && has_term( 'orto-postpartum', 'product_cat', $product_id ) ) : ?>
                            <?php if ( $i === 1 ) : ?>
                            <div class="gck-vel-info">Veličina = <strong>EU broj odjeće</strong> (S = EU 30 do 34, M = 36 do 38, L = 40 do 42, XL = 44 do 46, 2XL = 48 do 52). Naručite veličinu koju ste nosili <strong>prije trudnoće</strong>. <a href="#size-chart" class="gck-vel-info-link" onclick="event.preventDefault();event.stopPropagation();var o=document.getElementById('open-size-chartCustom');if(o){o.click();}">Tablica veličina ›</a></div>
                            <?php endif; ?>
                            <div class="gck-pair-label gck-vel-label"><?php echo $gck_rows > 1 ? 'Haljina ' . (int) $i . ' – veličina i boja:' : 'Veličina i boja:'; ?></div>
                        <?php endif; ?>
                        <div class="bundle-pair">
                            <?php foreach ( $attr_groups as $g_index => $group ) :
                                if ( $gck_pass['group'] !== null && $g_index !== $gck_pass['group'] ) continue;

                                // Target group (field keys used for saving)
                                $target_c = $group['color'] ?? null;
                                $target_s = $group['size'] ?? null;

                                $target_color_field_key = $target_c ? (string)($target_c['field_key'] ?? '') : '';
                                $target_color_attr_key  = $target_c ? (string)($target_c['key'] ?? '') : '';
                                $target_size_field_key  = $target_s ? (string)($target_s['field_key'] ?? '') : '';
                                $target_size_attr_key   = $target_s ? (string)($target_s['key'] ?? '') : '';

                                // Source group (options shown to user)
                                $source_index = $g_index;
                                if ( $force_source_group !== null && isset($attr_groups[$force_source_group]) ) {
                                    $source_index = (int)$force_source_group;
                                }

                                $source_group = $attr_groups[$source_index] ?? $group;
                                $source_c = $source_group['color'] ?? null;
                                $source_s = $source_group['size'] ?? null;

                                $color_values = $source_c ? (array)($source_c['values'] ?? []) : [];
                                $size_values  = $source_s ? (array)($source_s['values'] ?? []) : [];

                                if ( empty($color_values) && empty($size_values) ) continue;

                                // Headings (p1/p2) in 4-attr case:
                                $group_title = '';
                                if ( $show_group_titles ) {
                                    if ( $g_index === 0 && $offer_p1 !== '' ) $group_title = $offer_p1;
                                    if ( $g_index === 1 && $offer_p2 !== '' ) $group_title = $offer_p2;
                                }
                            ?>
                                <?php if ( $show_group_titles && ! $gck_split_garments && $group_title !== '' ) : ?>
                                    <div class="gck-group-title"><?php echo esc_html($group_title); ?></div>
                                <?php endif; ?>

                                <div class="bundle-attr-row">

                                    <?php if ( ! empty($color_values) && $target_color_field_key !== '' && $gck_side_select ) : ?>
                                        <select class="gck-size-select gck-side-select"
                                                data-size-key="<?php echo esc_attr($target_color_attr_key); ?>"
                                                name="pairs[<?php echo esc_attr( $offer_id ); ?>][<?php echo $i; ?>][<?php echo esc_attr( $target_color_field_key ); ?>]">
                                            <?php foreach ( $color_values as $val ) : ?>
                                                <option value="<?php echo esc_attr( $val ); ?>"><?php echo esc_html( $val ); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    <?php elseif ( ! empty($color_values) && $target_color_field_key !== '' ) : ?>
                                        <div class="color-swatches"
                                             data-attr-key="<?php echo esc_attr($target_color_attr_key); ?>"
                                             data-name="pairs[<?php echo esc_attr( $offer_id ); ?>][<?php echo $i; ?>][<?php echo esc_attr( $target_color_field_key ); ?>]">

                                            <?php foreach ( $color_values as $val ) :
                                                $slug = sanitize_title( $val ); ?>
                                                <div class="swatch<?php echo $val === gck_privzeto( $product_id, 'barva' ) ? ' is-default' : ''; ?>" data-value="<?php echo esc_attr( $val ); ?>" title="<?php echo esc_attr( $val ); ?>">
                                                    <span class="swatch-circle color-<?php echo esc_attr( $slug ); ?>"></span>
                                                </div>
                                            <?php endforeach; ?>

                                            <input type="hidden"
                                                   class="swatch-input"
                                                   data-attr-key="<?php echo esc_attr($target_color_attr_key); ?>"
                                                   name="pairs[<?php echo esc_attr( $offer_id ); ?>][<?php echo $i; ?>][<?php echo esc_attr( $target_color_field_key ); ?>]"
                                                   value="">
                                        </div>
                                    <?php endif; ?>

                                    <?php if ( ! empty($size_values) && $target_size_field_key !== '' ) : ?>
                                        <select
                                            class="gck-size-select<?php echo $gck_single_is_color ? ' gck-color-select' : ''; ?>"
                                            data-size-key="<?php echo esc_attr($target_size_attr_key); ?>"
                                            data-garment-group="<?php echo (int) $g_index; ?>"
                                            name="pairs[<?php echo esc_attr( $offer_id ); ?>][<?php echo $i; ?>][<?php echo esc_attr( $target_size_field_key ); ?>]">
                                            <?php foreach ( $size_values as $val ) : ?>
                                                <option value="<?php echo esc_attr( $val ); ?>"<?php selected( $val, gck_privzeto( $product_id, 'velikost' ) ); ?>>
                                                    <?php // Oznaka „S - 36 do 38" (crka + EU razpon / mera), vrednost ostane gola crka (Dejan 26.10.2026).
                                                    echo esc_html( function_exists( 'noriks_velikost_oznaka' ) ? noriks_velikost_oznaka( $val, $product_id ) : $val ); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    <?php endif; ?>

                                    <?php if ( $gck_extra_attr && $g_index === 0 && ! empty( $gck_extra_attr['values'] ) ) : ?>
                                        <select class="gck-size-select gck-extra-select"
                                                data-size-key="<?php echo esc_attr( $gck_extra_attr['key'] ); ?>"
                                                name="pairs[<?php echo esc_attr( $offer_id ); ?>][<?php echo $i; ?>][<?php echo esc_attr( $gck_extra_attr['field_key'] ); ?>]">
                                            <?php foreach ( (array) $gck_extra_attr['values'] as $val ) : ?>
                                                <option value="<?php echo esc_attr( $val ); ?>"><?php echo esc_html( $val ); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    <?php endif; ?>

                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endfor; ?>
                    <?php // NORIKS ShapeShorts (Dejan 30.11.2026): pod izbirnikom velikosti napis, kaj pomenijo cm (obseg boka).
                    if ( $gck_pass['group'] === null && has_term( 'orto-shapeshorts', 'product_cat', $product_id ) ) : ?>
                        <div class="gck-obseg-hint" style="font-size: 13px; line-height: 1.3; color: #555; margin: 6px 0 2px;"><strong>Brojke uz veličinu = opseg struka u cm.</strong> Izmjerite struk u visini pupka i odaberite veličinu u čiji raspon upadate. Npr. 80 cm → M.</div>
                    <?php endif; ?>
                    <?php endforeach; ?>
                    <?php endif; /* $gck_shgifts vs SHBOX/normal render */ ?>

                    <?php if ( ! $gck_no_attrs ) : ?>
                    <small style="display: block; line-height: 1;"><?php esc_html_e( 'Nudimo 30 dana za povrat novca ili zamjenu proizvoda – bezbrižna kupovina!
', 'gift-card-kompetentnost' ); ?></small>
                    <?php endif; ?>
                </div>
            </label>
        <?php
        $loop_index++;
        endforeach;
        ?>

        <input type="hidden" id="bundle_quantity" name="quantity" value="1">
    </div>

    <?php
    // Tablica velicina smije se izrisati SAMO jednom po stranici — inace nastanu
    // dupli ID-jevi #custom-size-chart-modal i klik otvori obje tablice.
    if ( function_exists( 'noriks_size_chart_once' ) ) {
        noriks_size_chart_once();
    } else {
        get_template_part( 'template_parts/size-chart-modal' );
    }
}

// ============================================================
// FRONTEND JS
// ============================================================

add_action( 'wp_footer', 'gck_bundle_js' );
function gck_bundle_js() {
    if ( ! is_product() ) return;

    global $post;
    if ( ! $post || $post->post_type !== 'product' ) return;
    if ( ! gck_is_orto_bundle_enabled( $post->ID ) ) return;
    ?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const modal   = document.getElementById("custom-size-chart-modal");
    const openBtn = document.getElementById("open-size-chartCustom");
    const closeX  = document.getElementById("close-size-chart-x");
    if (!modal) return;

    openBtn?.addEventListener("click", function (e) { e.preventDefault(); modal.classList.add("show"); });
    closeX?.addEventListener("click", function () { modal.classList.remove("show"); });

    modal.addEventListener("click", function (e) {
        if (e.target === modal) modal.classList.remove("show");
    });

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") modal.classList.remove("show");
    });
});

document.addEventListener('DOMContentLoaded', function () {

    // default color + size
    document.querySelectorAll('.bundle-pairs').forEach(wrap => {
        wrap.querySelectorAll('.bundle-pair').forEach(pair => {
            pair.querySelectorAll('.color-swatches').forEach(swGroup => {
                const firstSwatch = swGroup.querySelector('.swatch.is-default') || swGroup.querySelector('.swatch');
                const hidden      = swGroup.querySelector('.swatch-input');
                if (firstSwatch && hidden) {
                    swGroup.querySelectorAll('.swatch').forEach(s => s.classList.remove('active'));
                    firstSwatch.classList.add('active');
                    hidden.value = firstSwatch.dataset.value || '';
                }
            });
            pair.querySelectorAll('select').forEach(sel => {
                const firstOpt = sel.querySelector('option[selected]') || sel.querySelector('option:nth-child(1)');
                if (firstOpt) sel.value = firstOpt.value;
            });
        });
    });

    const selector = document.getElementById('bundle-selector');
    if (!selector) return;

    const radios   = selector.querySelectorAll('input[name="bundle_option"]');
    const qtyField = document.getElementById('bundle_quantity');

    function updateBundleUI(selectedRadio) {
        const selectedOfferId = selectedRadio.value;

        selector.querySelectorAll('.bundle-option').forEach(card => card.classList.remove('active'));
        selectedRadio.closest('.bundle-option')?.classList.add('active');

        selector.querySelectorAll('.bundle-pairs').forEach(wrap => {
            const oid = wrap.getAttribute('data-offer-id');
            wrap.classList.toggle('hidden', oid !== selectedOfferId);
        });

        if (qtyField) qtyField.value = 1;

        const total = selectedRadio.dataset.total;
        const priceElem = document.querySelector('.cart .summary .price .woocommerce-Price-amount');
        if (priceElem && total) {
            priceElem.innerHTML = total.replace('.', ',') + ' €';
        }

        // gumb "Dodaj u košaricu" ostane brez cene (cena je na kartici ponude)
    }

    radios.forEach(radio => {
        radio.addEventListener('change', function () { updateBundleUI(this); });
        if (radio.checked) updateBundleUI(radio);
    });

    // validation
    const form = document.querySelector('form.cart');
    if (!form) return;

    form.addEventListener('submit', function (e) {
        const selectedRadio = selector.querySelector('input[name="bundle_option"]:checked');
        if (!selectedRadio) return;

        const offerId = selectedRadio.value;
        const wrap  = selector.querySelector('.bundle-pairs[data-offer-id="' + offerId + '"]');
        if (!wrap) return;

        let valid = true;

        wrap.querySelectorAll('.bundle-pair').forEach(pair => {
            pair.querySelectorAll('select').forEach(sel => {
                if (!sel.value) { valid = false; sel.classList.add('woocommerce-invalid'); }
                else sel.classList.remove('woocommerce-invalid');
            });

            pair.querySelectorAll('.swatch-input').forEach(hidden => {
                if (!hidden.value) { valid = false; hidden.classList.add('woocommerce-invalid'); }
                else hidden.classList.remove('woocommerce-invalid');
            });
        });

        if (!valid) {
            e.preventDefault();
            alert('Prosimo, izberite boju/barvu i veličinu za svaki set.');
        }
    });

    // swatches
    document.querySelectorAll('.color-swatches').forEach(swWrap => {
        const hidden = swWrap.querySelector('.swatch-input');
        if (!hidden) return;

        swWrap.querySelectorAll('.swatch').forEach(swatch => {
            swatch.addEventListener('click', () => {
                swWrap.querySelectorAll('.swatch').forEach(s => s.classList.remove('active'));
                swatch.classList.add('active');
                hidden.value = swatch.dataset.value || '';
                hidden.classList.remove('woocommerce-invalid');
            });
        });
    });

});

/* Size sync per size attribute */
document.addEventListener("DOMContentLoaded", function () {
    function activateSizeSync() {
        const selectorEl = document.getElementById('bundle-selector');
        const splitMode  = !!(selectorEl && selectorEl.dataset.splitGarments === '1');

        document.querySelectorAll('.bundle-pairs').forEach(pairBlock => {
            // Which selects act as "drivers" (their change syncs the others):
            // Normal: the first pair's size selects (one per size attribute).
            // Split (SHBOX): only the FIRST size select of each garment group
            // (first majica, first bokserica). The 2nd/3rd stay independent.
            let drivers;
            if (splitMode) {
                const seenGroup = {};
                drivers = [];
                pairBlock.querySelectorAll('select.gck-size-select').forEach(s => {
                    const grp = s.dataset.garmentGroup || '';
                    if (seenGroup[grp]) return;
                    seenGroup[grp] = true;
                    drivers.push(s);
                });
            } else {
                const firstPair = pairBlock.querySelector('.bundle-pair');
                drivers = firstPair ? Array.from(firstPair.querySelectorAll('select.gck-size-select')) : [];
            }

            drivers.forEach(firstSelect => {
                const sizeKey = firstSelect.dataset.sizeKey || '';
                if (!sizeKey) return;

                if (firstSelect.dataset.gckBound === '1') return;
                firstSelect.dataset.gckBound = '1';

                firstSelect.addEventListener('change', function () {
                    const newSize  = this.value;
                    const selector = document.getElementById('bundle-selector');
                    if (!selector) return;

                    // Normal: sync this size across same-attribute selects in ALL pairs/offers.
                    // Split (SHBOX): sync only within the same garment group, so majice and
                    // bokserice are independent and the customer can pick different sizes.
                    let sel;
                    if (splitMode) {
                        const grp = this.dataset.garmentGroup || '';
                        sel = 'select.gck-size-select[data-garment-group="' + CSS.escape(grp) + '"]';
                    } else {
                        sel = 'select.gck-size-select[data-size-key="' + CSS.escape(sizeKey) + '"]';
                    }

                    selector
                        .querySelectorAll(sel)
                        .forEach(s => { if (s !== this) s.value = newSize; });
                });
            });
        });
    }

    activateSizeSync();

    document.querySelectorAll('#bundle-selector input[name="bundle_option"]').forEach(radio => {
        radio.addEventListener('change', function () {
            setTimeout(activateSizeSync, 50);
        });
    });
});
</script>
<?php
    $gck_sp = gck_size_prices( $post->ID );
    if ( $gck_sp ) :
    ?>
<script>
/* Cena po velikosti: kartice ponud, cena pod naslovom in gumb sledijo izbranim velikostim. */
document.addEventListener('DOMContentLoaded', function () {
    const SP = <?php echo wp_json_encode( $gck_sp ); ?>;
    const selector = document.getElementById('bundle-selector');
    if (!selector) return;

    const fmtCard = c => (c / 100).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const fmtHr   = c => (c / 100).toLocaleString('de-DE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    // isto kot gck_size_priced_totals() v PHP
    function totals(sizes) {
        const f = SP.factor[sizes.length];
        if (!sizes.length || !f) return null;
        let sale = 0, reg = 0;
        for (const s of sizes) {
            const p = SP.sizes[s];
            if (!p) return null;
            sale += Math.round(p[0] * 100);
            reg  += Math.round(p[1] * 100);
        }
        if (SP.packs) { // fiksne cene paketov (isto kot PHP)
            let pack = 0;
            for (const s of sizes) {
                const pp = SP.packs[s] && SP.packs[s][sizes.length];
                if (!pp) return null;
                pack += Math.round(pp * 100) / sizes.length;
            }
            pack = Math.round(pack);
            if (pack % 100 !== 99) pack = Math.floor(pack / 100) * 100 - 1;
            return { sale: pack, reg };
        }
        if (sizes.length > 1 && SP.reg_from_sale) reg = sale; // precrtana cena paketa = vsota akcijskih cen
        if (SP.unit_off && SP.unit_off[sizes.length]) sale -= Math.round(SP.unit_off[sizes.length] * 100) * sizes.length; // fiksni popust na kos
        if (sizes.length > 1 && SP.kos99) { // cena na kos na najblizjo ,99, paket = kos x kolicina (isto kot PHP)
            const unit = sale * f / sizes.length, lo = Math.floor(unit / 100) * 100 - 1, hi = lo + 100;
            sale = ((unit - lo <= hi - unit) ? lo : hi) * sizes.length;
        } else if (sizes.length > 1 && SP.exact) sale = Math.round(sale * f); // cene 1:1 z originala (brez .99)
        else if (sizes.length > 1) sale = Math.floor(Math.round(sale * f) / 100) * 100 - 1;
        return { sale, reg };
    }

    function sizesOf(card) {
        return Array.from(card.querySelectorAll('.bundle-pairs select.gck-size-select'))
            .map(s => s.value).filter(v => SP.sizes[v]);
    }

    function refresh() {
        selector.querySelectorAll('.bundle-option').forEach(card => {
            const radio = card.querySelector('input[name="bundle_option"]');
            const qty   = radio ? parseInt(radio.dataset.qty, 10) : 0;
            const sizes = sizesOf(card);
            if (!radio || sizes.length !== qty) return;
            const t = totals(sizes);
            if (!t) return;

            radio.dataset.total = (t.sale / 100).toFixed(2);
            const per = qty > 1 ? Math.floor(t.sale / qty) : t.sale;
            const titles = card.querySelectorAll('.gck-offer-head .bundle-option-title');
            const unitOf = el => (el && el.dataset && el.dataset.unit) ? el.dataset.unit : '/ kom';
            if (titles.length > 1) { const el = titles[titles.length - 1]; el.textContent = fmtCard(per) + '€ ' + unitOf(el); }
            card.querySelectorAll('.gck-per-new').forEach(el => el.textContent = fmtCard(per) + '€ ' + unitOf(el));
            card.querySelectorAll('.gck-per-old').forEach(el => el.textContent = fmtCard(Math.round(t.reg / qty)) + '€');
            card.querySelectorAll('.line-total').forEach(el => el.textContent = fmtCard(t.sale) + '€');
            card.querySelectorAll('.gck-regular-price').forEach(el => el.textContent = fmtCard(t.reg) + '€');
            card.querySelectorAll('.gck-offer-save').forEach(el => el.textContent = 'Uštedite ' + fmtHr(t.reg - t.sale) + ' €');
        });

        const active = selector.querySelector('input[name="bundle_option"]:checked');
        if (!active) return;
        const card  = active.closest('.bundle-option');
        const first = card ? sizesOf(card)[0] : null;
        const one   = first ? totals([first]) : null;

        // cena pod naslovom = 1 kos izbrane velikosti
        const price = document.querySelector('.summary p.price');
        if (price && one) {
            const amt = c => '<bdi>' + fmtHr(c) + '&nbsp;<span class="woocommerce-Price-currencySymbol">€</span></bdi>';
            const del = price.querySelector('del .woocommerce-Price-amount');
            const ins = price.querySelector('ins .woocommerce-Price-amount');
            if (del) del.innerHTML = amt(one.reg);
            if (ins) ins.innerHTML = amt(one.sale);
            const sr = price.querySelectorAll('.screen-reader-text');
            if (sr[0]) sr[0].textContent = 'Izvorna cijena bila je: ' + fmtHr(one.reg) + ' €.';
            if (sr[1]) sr[1].textContent = 'Trenutna cijena je: ' + fmtHr(one.sale) + ' €.';
        }

        // gumb ostane brez cene
    }

    // privzeta velikost kot na originalu
    selector.querySelectorAll('.bundle-pairs select.gck-size-select').forEach(s => {
        if (SP.sizes[SP.default] && Array.from(s.options).some(o => o.value === SP.default)) s.value = SP.default;
    });

    // usklajevanje velikosti (activateSizeSync) vrednosti nastavi brez dogodka, zato osvezi po njem
    selector.addEventListener('change', () => setTimeout(refresh, 0));
    refresh();
});
</script>
<?php
    endif;
}

// ============================================================
// CART / ORDER LOGIC
// ============================================================

/**
 * Build cart/order lines.
 *
 * ✅ 2-attribute case: returns "Crna - L"
 * ✅ 4-attribute case: uses offer p1/p2 and returns TWO lines per pair:
 *   "P1: X - Y"
 *   "P2: X - Y"
 *
 * NOTE: It assumes post order is:
 *   color1, size1, color2, size2
 * (this remains TRUE even when tip=majica/bokserica because we kept distinct field keys)
 */
function gck_build_pair_lines( array $pairs_data, string $p1 = '', string $p2 = '' ) : array {
    $lines = [];

    foreach ( $pairs_data as $index => $attrs ) {
        if ( ! is_array( $attrs ) ) continue;

        $values = array_values( $attrs );
        $clean  = [];

        foreach ( $values as $v ) {
            $v = trim((string)$v);
            if ( $v !== '' ) $clean[] = $v;
        }

        if ( empty($clean) ) continue;

        if ( $p1 !== '' && $p2 !== '' && count($clean) >= 4 ) {
            $g1 = array_slice($clean, 0, 2);
            $g2 = array_slice($clean, 2, 2);

            $lines[] = $p1 . ': ' . implode(' - ', $g1);
            $lines[] = $p2 . ': ' . implode(' - ', $g2);
            continue;
        }

        $lines[] = implode(' - ', $clean);
    }

    return $lines;
}

/**
 * SHGIFTS (orto-majica-darila) line builder.
 *
 * The SHBOX-style 4+1+1 selector submits ONE pair index per chosen item — six in
 * total: majica 1-4 (colour+size), bokserica (colour+size), čarapa (colour+size).
 * Each line is labelled by inspecting its field keys so the cart / order clearly
 * shows which garment was picked, e.g. "Majica: Crna - L", "Bokserica: Plava - M",
 * "Čarapa: Crna - 39-42".
 */
function gck_build_shgifts_lines( array $pairs_data ) : array {
    $lines = [];

    foreach ( $pairs_data as $attrs ) {
        if ( ! is_array( $attrs ) ) continue;

        $label = '';
        foreach ( array_keys( $attrs ) as $k ) {
            $kl = strtolower( (string) $k );
            if ( strpos( $kl, 'majic' ) !== false )    { $label = 'Majica';    break; }
            if ( strpos( $kl, 'bokseric' ) !== false ) { $label = 'Bokserica'; break; }
            if ( strpos( $kl, 'carap' ) !== false )    { $label = 'Čarapa';     break; }
        }

        $clean = [];
        foreach ( $attrs as $v ) {
            $v = trim( (string) $v );
            if ( $v !== '' ) $clean[] = $v;
        }
        if ( empty( $clean ) ) continue;

        $line    = implode( ' - ', $clean );
        $lines[] = ( $label !== '' ) ? ( $label . ': ' . $line ) : $line;
    }

    return $lines;
}

add_filter( 'woocommerce_add_cart_item_data', 'gck_add_cart_item_data', 10, 3 );
function gck_add_cart_item_data( $cart_item_data, $product_id, $variation_id ) {

    $offer_id = isset( $_POST['bundle_option'] ) ? sanitize_text_field( wp_unslash( $_POST['bundle_option'] ) ) : '';

    if ( ! gck_is_orto_bundle_enabled( $product_id ) || $offer_id === '' ) {
        return $cart_item_data;
    }

    $offers = gck_get_bundle_offers( $product_id );
    if ( empty( $offers ) || ! isset( $offers[ $offer_id ] ) ) {
        return $cart_item_data;
    }

    $offer          = $offers[ $offer_id ];
    $pairs_selected = (int) ( $offer['qty'] ?? 0 );
    if ( $pairs_selected <= 0 ) {
        return $cart_item_data;
    }

    $p1 = trim((string)($offer['p1'] ?? ''));
    $p2 = trim((string)($offer['p2'] ?? ''));

    $pairs_all  = isset( $_POST['pairs'] ) ? (array) $_POST['pairs'] : [];
    $pairs_data = isset( $pairs_all[ $offer_id ] ) ? (array) $pairs_all[ $offer_id ] : [];

    // SHGIFTS (orto-majica-darila): 6 items (4 majica + 1 bokserica + 1 čarapa),
    // each under its own pair index, labelled by garment. Strictly gated to that
    // category; SHBOX and every other product keep the original p1/p2 builder.
    if ( has_term( 'orto-majica-darila', 'product_cat', $product_id ) ) {
        $lines = gck_build_shgifts_lines( $pairs_data );
    } else {
        $lines = gck_build_pair_lines( $pairs_data, $p1, $p2 );
    }
    // NORIKS jastuk leptir: zadnja ponudba = 3 jastuka + rezervna jastucnica za vsak jastuk (David 17.11., kot komplet konkurenta)
    // - v kosarici in narocilu mora pisati, da so v paketu tudi jastucnice.
    if ( has_term( 'orto-pillow', 'product_cat', $product_id ) ) {
        $gck_pl_idx = (int) substr( strrchr( (string) $offer_id, '_' ), 1 );
        if ( 3 === $gck_pl_idx ) {
            $lines = array( 'Jastuk leptir', 'Jastuk leptir', 'Jastuk leptir', 'Rezervna jastučnica', 'Rezervna jastučnica', 'Rezervna jastučnica' );
        }
    }
    // NORIKS PopUp: vsaka kartica je svoja velikost - v kosarici in narocilu mora pisati, kateri sator (David 29.10.).
    if ( has_term( 'orto-popuptent', 'product_cat', $product_id ) ) {
        $gck_pu_idx   = (int) substr( strrchr( (string) $offer_id, '_' ), 1 );
        $gck_pu_lines = array(
            // id ponude je "<qty>__<zaporedna st. vrstice od 1>" (prej 0-based - v kosarici napacen sator)
            1 => array( 'Mali šator (do 2 osobe) + cerada' ),
            2 => array( 'Veliki šator (do 3 osobe) + cerada' ),
            3 => array( 'Mali šator (do 2 osobe) + cerada', 'Veliki šator (do 3 osobe) + cerada' ),
        );
        if ( isset( $gck_pu_lines[ $gck_pu_idx ] ) ) { $lines = $gck_pu_lines[ $gck_pu_idx ]; }
    }
    // NORIKS gel jastuk za motor: vsaka kartica ima svojo vsebino (Mitja/David 2.12.) - v kosarici in narocilu pise, kateri jastuki.
    if ( has_term( 'orto-cushion', 'product_cat', $product_id ) ) {
        $gck_cu_idx   = (int) substr( strrchr( (string) $offer_id, '_' ), 1 );
        // id ponude je "<qty>__<zaporedna st. vrstice od 1>"
        $gck_cu_lines = array(
            1 => array( 'Jastuk za vozača 36,5 x 40 cm' ),
            2 => array( 'Jastuk za vozača 36,5 x 40 cm', 'Jastuk za suvozača 21 x 31 cm' ),
            3 => array( 'Jastuk za vozača 36,5 x 40 cm', 'Jastuk za vozača 36,5 x 40 cm' ),
        );
        if ( isset( $gck_cu_lines[ $gck_cu_idx ] ) ) { $lines = $gck_cu_lines[ $gck_cu_idx ]; }
    }
    // NORIKS Sweeper: vsaka kartica je svoja velikost (David 16.11.) - v kosarici in narocilu pise sirina cistaca.
    if ( has_term( 'orto-sweeper', 'product_cat', $product_id ) ) {
        $gck_sw_idx   = (int) substr( strrchr( (string) $offer_id, '_' ), 1 );
        // id ponude je "<qty>__<zaporedna st. vrstice od 1>"
        $gck_sw_lines = array( 1 => array( 'Širina 53 cm' ), 2 => array( 'Širina 66 cm' ), 3 => array( 'Širina 76 cm' ) );
        if ( isset( $gck_sw_lines[ $gck_sw_idx ] ) ) { $lines = $gck_sw_lines[ $gck_sw_idx ]; }
    }
    // NORIKS SeamThong: komplet = 2 tange, vsaka tanga ima svojo velikost in barvo (David 29.10.) - ena vrstica na tango.
    if ( has_term( 'orto-seamthong', 'product_cat', $product_id ) && is_array( $lines ) ) {
        $lines = array_slice( array_values( $lines ), 0, $pairs_selected * 2 );
        foreach ( $lines as $gck_k => $gck_l ) { $lines[ $gck_k ] = 'Tanga ' . ( $gck_k + 1 ) . ': ' . $gck_l; }
    }

    $total      = (float) $offer['total'];

    // Cena po velikosti: paket se izracuna iz izbranih velikosti (na strezniku, ne iz brskalnika).
    $gck_sp = gck_size_prices( $product_id );
    if ( $gck_sp ) {
        $gck_sizes = array();
        foreach ( array_slice( $pairs_data, 0, $pairs_selected ) as $attrs ) {
            foreach ( (array) $attrs as $v ) {
                $v = trim( sanitize_text_field( wp_unslash( (string) $v ) ) );
                if ( isset( $gck_sp['sizes'][ $v ] ) ) { $gck_sizes[] = $v; break; }
            }
        }
        $gck_t = ( count( $gck_sizes ) === $pairs_selected ) ? gck_size_priced_totals( $gck_sp, $gck_sizes ) : null;
        if ( $gck_t ) $total = $gck_t[0];
    }

    $unit_price = $total;

    $cart_item_data['_orto_offer_id']          = $offer_id;
    $cart_item_data['_orto_offer_title']       = (string) ( $offer['title'] ?? '' );
    $cart_item_data['_orto_bundle_pairs']      = $pairs_selected;
    $cart_item_data['_orto_bundle_total']      = $total;
    $cart_item_data['_orto_bundle_unit_price'] = $unit_price;
    $cart_item_data['_orto_pairs_json']        = wp_json_encode( $pairs_data );
    $cart_item_data['_orto_lines']             = $lines;

    $cart_item_data['_orto_p1'] = $p1;
    $cart_item_data['_orto_p2'] = $p2;

    $cart_item_data['orto_unique_key'] = md5( microtime( true ) . wp_rand() . serialize( $cart_item_data ) );

    return $cart_item_data;
}

function gck_apply_price_to_cart_item( $cart_item ) {
    if ( isset( $cart_item['_orto_bundle_unit_price'] ) && $cart_item['data'] instanceof WC_Product ) {
        $price = (float) $cart_item['_orto_bundle_unit_price'];
        if ( $price > 0 ) {
            $cart_item['data']->set_price( $price );
        }
    }
    return $cart_item;
}

add_filter( 'woocommerce_add_cart_item', 'gck_add_cart_item_apply_price', 20, 2 );
function gck_add_cart_item_apply_price( $cart_item, $cart_item_key ) {
    return gck_apply_price_to_cart_item( $cart_item );
}

add_filter( 'woocommerce_get_cart_item_from_session', 'gck_session_cart_item_apply_price', 20, 2 );
function gck_session_cart_item_apply_price( $cart_item, $values ) {
    if ( isset( $values['_orto_bundle_unit_price'] ) ) $cart_item['_orto_bundle_unit_price'] = $values['_orto_bundle_unit_price'];
    if ( isset( $values['_orto_lines'] ) ) $cart_item['_orto_lines'] = $values['_orto_lines'];
    if ( isset( $values['_orto_offer_id'] ) ) $cart_item['_orto_offer_id'] = $values['_orto_offer_id'];
    if ( isset( $values['_orto_offer_title'] ) ) $cart_item['_orto_offer_title'] = $values['_orto_offer_title'];
    if ( isset( $values['_orto_p1'] ) ) $cart_item['_orto_p1'] = $values['_orto_p1'];
    if ( isset( $values['_orto_p2'] ) ) $cart_item['_orto_p2'] = $values['_orto_p2'];
    return gck_apply_price_to_cart_item( $cart_item );
}

add_action( 'woocommerce_before_calculate_totals', 'gck_adjust_bundle_price', 9999 );
function gck_adjust_bundle_price( $cart ) {
    if ( ! $cart instanceof WC_Cart ) return;
    foreach ( $cart->get_cart() as $key => &$item ) {
        $item = gck_apply_price_to_cart_item( $item );
    }
}

add_filter( 'woocommerce_get_item_data', 'gck_display_item_data', 10, 2 );
function gck_display_item_data( $item_data, $cart_item ) {

    if ( empty( $cart_item['_orto_lines'] ) || ! is_array( $cart_item['_orto_lines'] ) ) {
        return $item_data;
    }

    $lines     = array_values( $cart_item['_orto_lines'] );
    $numbered  = [];
    foreach ( $lines as $i => $line ) {
        $numbered[] = ( $i + 1 ) . ': ' . $line;
    }

    $value = implode( '<br>', array_map( 'esc_html', $numbered ) );

    $item_data[] = array(
        'name'    => false,
        'display' => $value,
    );

    return $item_data;
}

add_action( 'woocommerce_checkout_create_order_line_item', 'gck_order_item_meta', 10, 4 );
function gck_order_item_meta( $item, $cart_item_key, $values, $order ) {

    // Proizvodi S atributima: jedan redak meta po komadu (velicina/boja).
    if ( ! empty( $values['_orto_lines'] ) && is_array( $values['_orto_lines'] ) ) {
        $lines = array_values( $values['_orto_lines'] );
        foreach ( $lines as $i => $line ) {
            $item->add_meta_data( (string) ( $i + 1 ), sanitize_text_field( $line ), true );
        }
    } elseif ( ! empty( $values['_orto_bundle_pairs'] ) ) {
        // Proizvodi BEZ atributa (bunion, fisiorest, ControlPro ...): nema izbora
        // velicine/boje, pa se broj komada nigdje ne bi vidio (kolicina retka ostaje 1
        // jer je cijena paketna). Zapisi ISTI oblik mete kao kod proizvoda s atributima
        // — jedan numerirani redak po komadu.
        $qty_pairs = (int) $values['_orto_bundle_pairs'];
        $item_name = '';
        if ( isset( $values['data'] ) && $values['data'] instanceof WC_Product ) {
            $item_name = $values['data']->get_name();
        }
        if ( $item_name === '' ) {
            $item_name = $item->get_name();
        }
        for ( $i = 1; $i <= $qty_pairs; $i++ ) {
            $item->add_meta_data( (string) $i, sanitize_text_field( $item_name ), true );
        }
    }
    // Skrivena meta (izvjestaji) — uvijek, neovisno o atributima.
    if ( ! empty( $values['_orto_bundle_pairs'] ) ) {
        $item->add_meta_data( '_bundle_pairs', (int) $values['_orto_bundle_pairs'], true );
    }

    if ( ! empty( $values['_orto_offer_id'] ) ) {
        $item->add_meta_data( '_offer_id', sanitize_text_field( $values['_orto_offer_id'] ), true );
    }
}

// ============================================================
// SHGIFTS FREE-GIFTS INFO STRIP (display only, orto-majica-darila)
// ============================================================
/**
 * Purely informational "free gifts" strip shown UNDER the add-to-cart button on
 * the SHGIFTS product (category orto-majica-darila). It only DISPLAYS what comes
 * free with the purchase — no inputs, no selects, no swatches, no JS, no cart
 * interaction. Completely self-contained and does not touch the bundle selector
 * or cart logic. Strictly gated to the orto-majica-darila category.
 */
add_action( 'woocommerce_after_add_to_cart_button', 'gck_shgifts_free_gifts_notice', 20 );
function gck_shgifts_free_gifts_notice() {

    if ( ! function_exists( 'is_product' ) || ! is_product() ) {
        return;
    }

    global $product;
    if ( ! $product instanceof WC_Product ) {
        return;
    }
    if ( ! has_term( 'orto-majica-darila', 'product_cat', $product->get_id() ) ) {
        return;
    }

    // Gifts shown: 1x bokserica + 5x par carapa. Images + crossed-out reference
    // prices are editable placeholders — adjust to real photos/prices.
    $boxer_img = 'https://noriks.com/hr/wp-content/uploads/2026/01/StarterPack_2xcrnaboksarica.png';
    $socks_img = 'https://noriks.com/hr/wp-content/uploads/2025/11/stumfi_crni3942-683x1024.jpg.webp';

    $gifts = array(
        array( 'label' => '1x bokserica', 'img' => $boxer_img, 'price' => '19,99 €' ),
    );
    for ( $i = 0; $i < 5; $i++ ) {
        $gifts[] = array( 'label' => '1x par čarapa', 'img' => $socks_img, 'price' => '12,99 €' );
    }
    ?>
    <style>
      .gck-fg{
          margin:16px 0 6px;
          background:#f4f4f4;
          border:1px solid #e2e2e2;
          border-radius:9px;
          overflow:hidden;
      }
      .gck-fg__head{
          background:linear-gradient(90deg,#111 0%,#2b2b2b 55%,#3d3d3d 100%);
          color:#fff;
          font-weight:700;
          font-size:15px;
          text-align:center;
          letter-spacing:.3px;
          padding:12px 14px;
      }
      .gck-fg__grid{
          display:flex;
          flex-wrap:nowrap;
          gap:8px;
          justify-content:center;
          padding:18px 12px 14px;
      }
      .gck-fg__card{
          flex:1 1 0;
          min-width:0;
          box-sizing:border-box;
          background:#fff;
          border:1.5px dashed #c9c9c9;
          border-radius:4px;
          padding:16px 6px 9px;
          text-align:center;
          position:relative;
      }
      .gck-fg__badge{
          position:absolute;
          top:-10px; left:50%; transform:translateX(-50%);
          background:#111;
          color:#fff;
          font-size:10px;
          font-weight:800;
          letter-spacing:1px;
          padding:3px 10px;
          border-radius:4px;
          text-transform:uppercase;
          white-space:nowrap;
          box-shadow:0 1px 2px rgba(0,0,0,.18);
      }
      .gck-fg__img{
          width:100%;
          max-width:100%;
          height:74px;
          object-fit:contain;
          margin:6px auto 8px;
          display:block;
      }
      .gck-fg__label{ font-weight:600; font-size:13px; color:#222; }
      .gck-fg__price{ font-size:12px; margin-top:2px; }
      .gck-fg__price s{ color:#8c8c8c; }
      @media (max-width:600px){
          .gck-fg__grid{ flex-wrap:wrap; }
          .gck-fg__card{ flex:1 1 28%; min-width:88px; }
          .gck-fg__img{ height:60px; }
      }
    </style>
    <div class="gck-fg">
        <div class="gck-fg__head">6 BESPLATNIH komada uz svaku kupnju</div>
        <div class="gck-fg__grid">
            <?php foreach ( $gifts as $g ) : ?>
                <div class="gck-fg__card">
                    <span class="gck-fg__badge">Gratis</span>
                    <img class="gck-fg__img" src="<?php echo esc_url( $g['img'] ); ?>" alt="<?php echo esc_attr( $g['label'] ); ?>" loading="lazy">
                    <div class="gck-fg__label"><?php echo esc_html( $g['label'] ); ?></div>
                    <div class="gck-fg__price"><s><?php echo esc_html( $g['price'] ); ?></s></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
}

// ============================================================
// SWEEPER: PREDNOSTI + UKLJUCENO BESPLATNO (display only, orto-sweeper)
// ============================================================
/**
 * Kot na originalu (ironridgetools.com/products/push-lawn-sweeper), po Davidovem komentarju 16.11.:
 * nad karticami 4 prednosti z ikonami (Works on Grass & Turf, No Gas or Cords, Triangular Formation Brushes,
 * Adjustable Brush Height), pod karticami blok "Included free with every order" (1-year warranty $29, 3 lawn bags $50;
 * USD x 0,89015 na ,99). Samo prikaz, brez vpliva na kosarico.
 */
add_action( 'woocommerce_before_add_to_cart_button', 'gck_sweeper_prednosti', 3 );
function gck_sweeper_prednosti() {
    if ( ! function_exists( 'is_product' ) || ! is_product() ) {
        return;
    }
    global $product;
    if ( ! $product instanceof WC_Product || ! has_term( 'orto-sweeper', 'product_cat', $product->get_id() ) ) {
        return;
    }
    $svg = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%s</svg>';
    $items = array(
        array( 'Radi na travi i umjetnoj travi', '<path d="M3 20h18"/><path d="M6 20c0-4 1-7 3-9"/><path d="M10 20c0-5 .5-9 2-12"/><path d="M14 20c0-4 1-7 3-9"/><path d="M18 20c0-3 .5-5 2-7"/>' ),
        array( 'Bez benzina i kabela', '<path d="M9 7V3M15 7V3"/><path d="M7 7h10v4a5 5 0 0 1-10 0z"/><path d="M12 16v5"/><path d="M4 4l16 16"/>' ),
        array( 'Trostruke V-četke', '<path d="M12 4l8 14H4z"/><circle cx="12" cy="4" r="1.6"/><circle cx="20" cy="18" r="1.6"/><circle cx="4" cy="18" r="1.6"/>' ),
        array( 'Podesiva visina četki', '<path d="M12 3v18"/><path d="M8 7l4-4 4 4"/><path d="M8 17l4 4 4-4"/><path d="M5 12h3M16 12h3"/>' ),
    );
    ?>
    <style>
      .gck-swp{ display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px 14px; margin:6px 0 20px; padding:0; list-style:none; }
      .gck-swp li{ display:flex; align-items:center; gap:9px; margin:0; font-size:15px; font-weight:700; color:#1c1c1c; line-height:1.3; }
      .gck-swp__i{ flex:0 0 36px; width:36px; height:36px; border-radius:50%; background:#fe5603; display:flex; align-items:center; justify-content:center; }
      @media (max-width:480px){ .gck-swp{ gap:10px; } .gck-swp li{ font-size:13.5px; } .gck-swp__i{ flex-basis:32px; width:32px; height:32px; } }
    </style>
    <ul class="gck-swp">
        <?php foreach ( $items as $it ) : ?>
            <li><span class="gck-swp__i"><?php echo sprintf( $svg, $it[1] ); // phpcs:ignore ?></span><?php echo esc_html( $it[0] ); ?></li>
        <?php endforeach; ?>
    </ul>
    <?php
}

add_action( 'woocommerce_before_add_to_cart_button', 'gck_sweeper_ukljuceno', 50 );
function gck_sweeper_ukljuceno() {
    if ( ! function_exists( 'is_product' ) || ! is_product() ) {
        return;
    }
    global $product;
    if ( ! $product instanceof WC_Product || ! has_term( 'orto-sweeper', 'product_cat', $product->get_id() ) ) {
        return;
    }
    $img = get_template_directory_uri() . '/img/sweeper/';
    ?>
    <style>
      .gck-swi{ margin:12px 0 16px; border:1.5px dashed #fe5603; border-radius:12px; background:#fff7f2; padding:12px 12px 14px; box-sizing:border-box; width:100%; }
      .gck-swi__h{ display:flex; align-items:center; justify-content:center; gap:8px; margin:0 0 10px; font-size:13px; font-weight:800; letter-spacing:.08em; text-transform:uppercase; color:#c74303; }
      .gck-swi__g{ display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
      .gck-swi__t{ background:#fff; border-radius:10px; box-shadow:0 4px 14px rgba(0,0,0,.06); padding:10px 8px 12px; text-align:center; }
      .gck-swi__b{ position:relative; height:92px; display:flex; align-items:center; justify-content:center; margin-bottom:6px; }
      .gck-swi__b img, .gck-swi__b svg{ max-height:88px; width:auto; display:block; }
      .gck-swi__v{ position:absolute; top:0; right:0; background:#1c1c1c; color:#fff; font-size:10.5px; font-weight:800; letter-spacing:.04em; padding:3px 6px; border-radius:5px; line-height:1.2; }
      .gck-swi__n{ font-size:14.5px; font-weight:800; color:#1c1c1c; text-transform:uppercase; line-height:1.2; }
      .gck-swi__f{ margin-top:3px; font-size:12.5px; font-weight:800; color:#1f8a4c; text-transform:uppercase; letter-spacing:.04em; }
      @media (max-width:480px){ .gck-swi__h{ font-size:11.5px; letter-spacing:.05em; } .gck-swi__b{ height:76px; } .gck-swi__b img, .gck-swi__b svg{ max-height:72px; } .gck-swi__n{ font-size:13px; } }
    </style>
    <div class="gck-swi">
        <p class="gck-swi__h"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#c74303" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="8" width="18" height="13" rx="2"/><path d="M12 8v13M3 12h18"/><path d="M12 8c-2-4-6-4-6-1.5S9 8 12 8zM12 8c2-4 6-4 6-1.5S15 8 12 8z"/></svg>Uključeno besplatno uz svaku narudžbu</p>
        <div class="gck-swi__g">
            <div class="gck-swi__t">
                <div class="gck-swi__b">
                    <svg width="96" height="90" viewBox="0 0 100 94" role="img" aria-label="1 godina jamstva"><path d="M50 4 L88 18 V44 C88 68 70 84 50 90 C30 84 12 68 12 44 V18 Z" fill="#fff" stroke="#1f5a32" stroke-width="6" stroke-linejoin="round"/><text x="50" y="43" text-anchor="middle" font-family="Arial Black,Arial,sans-serif" font-weight="900" font-size="30" fill="#fe5603">1</text><text x="50" y="57" text-anchor="middle" font-family="Arial,sans-serif" font-weight="900" font-size="10" fill="#1f5a32">GODINA</text><text x="50" y="68" text-anchor="middle" font-family="Arial,sans-serif" font-weight="900" font-size="8.5" fill="#1f5a32">JAMSTVA</text></svg>
                    <span class="gck-swi__v">25,99 €</span>
                </div>
                <div class="gck-swi__n">1 godina jamstva</div>
                <div class="gck-swi__f">Besplatno</div>
            </div>
            <div class="gck-swi__t">
                <div class="gck-swi__b">
                    <img src="<?php echo esc_url( $img . 'noriks-sweeper-poklon-vrece.webp' ); ?>" alt="3 vreće za travnjak napunjene lišćem" width="88" height="88">
                    <span class="gck-swi__v">44,99 €</span>
                </div>
                <div class="gck-swi__n">3 vreće za travnjak</div>
                <div class="gck-swi__f">Besplatno</div>
            </div>
        </div>
    </div>
    <?php
    // Cena pod naslovom sledi izbrani kartici (vsaka kartica je svoja velikost; izdelek ima ceno 1. kartice, privzeta je 66 cm).
    $gck_sw_cene = array();
    foreach ( gck_get_bundle_offers( $product->get_id() ) as $gck_oid => $gck_o ) {
        $gck_sw_cene[ $gck_oid ] = array( (float) $gck_o['total'], (float) $gck_o['regular'] );
    }
    ?>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var C = <?php echo wp_json_encode( $gck_sw_cene ); ?>;
        var fmt = function (v) { return v.toLocaleString('de-DE', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); };
        function osvezi() {
            var r = document.querySelector('#bundle-selector input[name="bundle_option"]:checked');
            var price = document.querySelector('.summary p.price');
            if (!r || !price || !C[r.value]) return;
            var amt = function (v) { return '<bdi>' + fmt(v) + '&nbsp;<span class="woocommerce-Price-currencySymbol">€</span></bdi>'; };
            var del = price.querySelector('del .woocommerce-Price-amount'), ins = price.querySelector('ins .woocommerce-Price-amount');
            if (del) del.innerHTML = amt(C[r.value][1]);
            if (ins) ins.innerHTML = amt(C[r.value][0]);
        }
        document.querySelectorAll('#bundle-selector input[name="bundle_option"]').forEach(function (r) { r.addEventListener('change', osvezi); });
        osvezi();
    });
    </script>
    <?php
}

// ============================================================
// LUMIWAND: 4 POKLONA UZ KUPNJU (display only, orto-lumiwand)
// ============================================================
/**
 * Seznam brezplacnih daril pod kartico ponude, nad gumbom - kot na originalu
 * (mivourr.com/products/vglow, blok "4 FREE Gifts Included"). Samo prikaz,
 * brez vnosov in brez vpliva na kosarico. Cene daril preracunane z originala (USD x 0,89015, na ,99).
 */
add_action( 'woocommerce_before_add_to_cart_button', 'gck_lumiwand_free_gifts', 50 );
function gck_lumiwand_free_gifts() {
    if ( ! function_exists( 'is_product' ) || ! is_product() ) {
        return;
    }
    global $product;
    if ( ! $product instanceof WC_Product || ! has_term( 'orto-lumiwand', 'product_cat', $product->get_id() ) ) {
        return;
    }
    $img   = get_template_directory_uri() . '/img/lumiwand/';
    $gifts = array(
        array( 'E-knjiga: plan transformacije u 12 tjedana', 'noriks-lumiwand-poklon-ebook.webp', '26,99 €' ),
        array( 'Diskretna torbica za pohranu', 'noriks-lumiwand-poklon-torbica.webp', '8,99 €' ),
        array( 'Poklon iznenađenja', 'noriks-lumiwand-poklon-iznenadenja.webp', '44,99 €' ),
        array( 'Besplatna dostava', 'noriks-lumiwand-poklon-dostava.webp', '8,99 €' ),
    );
    ?>
    <style>
      .gck-lmg{ margin:10px 0 14px; background:#faf3f3; border:1.5px solid #93404f; border-radius:8px; padding:4px; box-sizing:border-box; width:100%; }
      .gck-lmg__head{ display:flex; justify-content:space-between; align-items:center; gap:10px; padding:11px 10px 8px; }
      .gck-lmg__title{ margin:0; font-size:16px; font-weight:700; color:#211a28; line-height:1.2; }
      .gck-lmg__sum{ display:flex; align-items:center; gap:8px; flex-shrink:0; }
      .gck-lmg__sum s{ color:#9ca3af; font-size:14px; }
      .gck-lmg__free{ background:#93404f; color:#fff; font-weight:700; font-size:13px; padding:3px 7px; border-radius:4px; text-transform:uppercase; letter-spacing:.3px; line-height:1; }
      .gck-lmg__list{ list-style:none; margin:0; padding:0; }
      .gck-lmg__item{ display:flex; align-items:center; gap:12px; padding:7px 8px; margin:2px 0; border-radius:6px; }
      .gck-lmg__item img{ width:34px; height:34px; object-fit:contain; flex-shrink:0; border-radius:4px; }
      .gck-lmg__name{ flex-grow:1; min-width:0; font-size:14px; font-weight:600; color:#211a28; line-height:1.3; }
      .gck-lmg__price{ display:flex; gap:8px; flex-shrink:0; font-size:13px; white-space:nowrap; }
      .gck-lmg__price s{ color:#9ca3af; }
      .gck-lmg__price b{ color:#211a28; font-weight:600; }
      @media (max-width:480px){
        .gck-lmg__title{ font-size:15px; }
        .gck-lmg__name{ font-size:13px; }
        .gck-lmg__price{ font-size:12px; gap:6px; }
      }
    </style>
    <div class="gck-lmg">
        <div class="gck-lmg__head">
            <p class="gck-lmg__title">4 poklona uz kupnju</p>
            <div class="gck-lmg__sum"><s>89,96 €</s><span class="gck-lmg__free">Besplatno</span></div>
        </div>
        <ul class="gck-lmg__list">
            <?php foreach ( $gifts as $g ) : ?>
                <li class="gck-lmg__item">
                    <img src="<?php echo esc_url( $img . $g[1] ); ?>" alt="<?php echo esc_attr( $g[0] ); ?>" width="34" height="34">
                    <span class="gck-lmg__name"><?php echo esc_html( $g[0] ); ?></span>
                    <span class="gck-lmg__price"><s><?php echo esc_html( $g[2] ); ?></s><b>0,00 €</b></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php
}
// ============================================================
// POPUP: VELIKO JESENSKO SNIZENJE (display only, orto-popuptent)
// ============================================================
/**
 * Jesenski pas nad karticami ponud (David 29.10.: cela stran kot veliko jesensko znizanje,
 * redna cena takega satora je 500 €). Samo prikaz, brez vpliva na kosarico.
 */
add_action( 'woocommerce_before_add_to_cart_button', 'gck_popuptent_autumn_sale', 4 );
function gck_popuptent_autumn_sale() {
    if ( ! function_exists( 'is_product' ) || ! is_product() ) {
        return;
    }
    global $product;
    if ( ! $product instanceof WC_Product || ! has_term( 'orto-popuptent', 'product_cat', $product->get_id() ) ) {
        return;
    }
    ?>
    <style>
      .gck-jes{ margin:4px 0 22px; border-radius:12px; overflow:hidden; background:linear-gradient(100deg,#7a2e0e 0%,#b8501b 45%,#d9822b 100%); color:#fff; position:relative; box-shadow:0 6px 18px rgba(122,46,14,.22); }
      .gck-jes__in{ display:flex; align-items:center; gap:14px; padding:14px 18px; position:relative; z-index:1; }
      .gck-jes__ico{ flex-shrink:0; width:44px; height:44px; border-radius:50%; background:rgba(255,255,255,.16); display:flex; align-items:center; justify-content:center; }
      .gck-jes__txt{ flex-grow:1; min-width:0; }
      .gck-jes__k{ font-size:11px; font-weight:800; letter-spacing:.14em; text-transform:uppercase; opacity:.85; }
      .gck-jes__t{ font-size:19px; font-weight:900; line-height:1.15; letter-spacing:-.01em; text-transform:uppercase; }
      .gck-jes__s{ font-size:13px; opacity:.92; margin-top:2px; }
      .gck-jes__pct{ flex-shrink:0; background:#fff; color:#9b3a12; font-weight:900; font-size:20px; line-height:1; padding:9px 11px; border-radius:10px; text-align:center; }
      .gck-jes__pct small{ display:block; font-size:9.5px; font-weight:800; letter-spacing:.08em; margin-bottom:2px; }
      .gck-jes__leaf{ position:absolute; opacity:.13; z-index:0; }
      @media (max-width:480px){ .gck-jes__in{ padding:12px 13px; gap:10px; } .gck-jes__ico{ width:38px; height:38px; } .gck-jes__t{ font-size:16px; } .gck-jes__s{ font-size:12px; } .gck-jes__pct{ font-size:17px; padding:8px 9px; } }
    </style>
    <div class="gck-jes">
        <svg class="gck-jes__leaf" style="right:70px;top:-14px" width="90" height="90" viewBox="0 0 24 24" fill="#fff" aria-hidden="true"><path d="M12 2l1.6 4.2L17 4l-.6 4.4L21 8l-2.8 3.2L22 13l-4.2 1 1.4 4.2-4-2L13 21h-2l-2.2-4.8-4 2L6.2 14 2 13l3.8-1.8L3 8l4.6.4L7 4l3.4 2.2z"/></svg>
        <div class="gck-jes__in">
            <span class="gck-jes__ico"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg></span>
            <div class="gck-jes__txt">
                <div class="gck-jes__k">Samo ove jeseni</div>
                <div class="gck-jes__t">Veliko jesensko sniženje</div>
                <div class="gck-jes__s">Redovna cijena ovakvog šatora je 499,99 € – sada uz ogroman popust.</div>
            </div>
            <div class="gck-jes__pct"><small>DO</small>−76%</div>
        </div>
    </div>
    <?php
}

/* ChewBuddy (David 20.11.): slicica v kartici ponude sledi izbrani igracki - ko kupec izbere zival,
   se v kartici pokaze slika te zivali (pri 2x/3x slika prve izbrane igracke v kartici).
   Slike: galerija izdelka, ime datoteke vsebuje slug zivali (noriks-chewtoy-NN-<zival>). */
add_action( 'wp_footer', 'gck_chewtoy_offer_img_js', 30 );
function gck_chewtoy_offer_img_js() {
    if ( ! function_exists( 'is_product' ) || ! is_product() ) { return; }
    $pid = get_the_ID();
    if ( ! has_term( 'orto-chewtoy', 'product_cat', $pid ) ) { return; }
    $product = wc_get_product( $pid );
    if ( ! $product ) { return; }
    $ids = array_merge( array( (int) $product->get_image_id() ), $product->get_gallery_image_ids() );
    $map = array();
    foreach ( $product->get_attributes() as $attr ) {
        foreach ( (array) $attr->get_options() as $opt ) {
            $name = is_numeric( $opt ) && ( $t = get_term( (int) $opt ) ) && ! is_wp_error( $t ) ? $t->name : $opt;
            $slug = sanitize_title( remove_accents( $name ) );
            foreach ( $ids as $id ) {
                $file = basename( (string) get_attached_file( $id ) );
                if ( $id && preg_match( '/-\d+-' . preg_quote( $slug, '/' ) . '(-\d+)?\.[a-z]+$/', $file ) ) {
                    $map[ $name ] = wp_get_attachment_image_url( $id, 'woocommerce_thumbnail' );
                    break;
                }
            }
        }
    }
    if ( ! $map ) { return; }
    ?>
<script>
(function(){
  var M = <?php echo wp_json_encode( $map ); ?>;
  function upd(){
    document.querySelectorAll('#bundle-selector .gck-offer-img').forEach(function(img){
      var card = img.closest('.bundle-option') || img.closest('label');
      if(!card) return;
      var sw = card.querySelector('.color-swatches .swatch.active');
      var src = sw && M[sw.getAttribute('data-value')];
      if(src && img.getAttribute('src') !== src){ img.setAttribute('src', src); img.removeAttribute('srcset'); }
    });
  }
  function start(){
    var box = document.getElementById('bundle-selector');
    if(!box) return;
    upd();
    new MutationObserver(upd).observe(box, { subtree: true, attributes: true, attributeFilter: ['class'] });
  }
  if(document.readyState === 'loading'){ document.addEventListener('DOMContentLoaded', start); } else { start(); }
})();
</script>
    <?php
}

/* ShiftClog (Dejan 3.12.): slicica v kartici ponude = toliko klomp, kolikor je parov (1 / 2 / 3), vsaka v izbrani barvi.
   Datoteke kartica-v2-<barve>.webp: c = crna, b = bez (crne vedno prve), npr. cb, ccb. */
add_action( 'wp_footer', 'gck_shiftclog_offer_img_js', 30 );
function gck_shiftclog_offer_img_js() {
    if ( ! function_exists( 'is_product' ) || ! is_product() || ! has_term( 'orto-shiftclog', 'product_cat', get_the_ID() ) ) { return; }
    ?>
<script>
(function(){
  var U = <?php echo wp_json_encode( get_template_directory_uri() . '/img/shiftclog/noriks-shiftclog-kartica-v2-' ); ?>;
  function upd(){
    document.querySelectorAll('#bundle-selector .gck-offer-img').forEach(function(img){
      var card = img.closest('.bundle-option') || img.closest('label');
      if(!card) return;
      var sw = card.querySelectorAll('.color-swatches .swatch.active'), n = sw.length, b = 0;
      if(n < 1 || n > 3) return;
      sw.forEach(function(x){ if(/^(be|bé|μπ)/i.test(x.getAttribute('data-value') || '')) b++; });
      var src = U + 'ccc'.slice(0, n - b) + 'bbb'.slice(0, b) + '.webp';
      if(img.getAttribute('src') !== src){ img.setAttribute('src', src); }
    });
  }
  function start(){
    var box = document.getElementById('bundle-selector');
    if(!box) return;
    upd();
    new MutationObserver(upd).observe(box, { subtree: true, attributes: true, attributeFilter: ['class'] });
  }
  if(document.readyState === 'loading'){ document.addEventListener('DOMContentLoaded', start); } else { start(); }
})();
</script>
    <?php
}

/* 6 izdelkov v dobavi (Dejan 3. 12. 2026): slicica v kartici = toliko kosov, kot jih je v ponudbi, v izbranih barvah
   (datoteke kartica-v2-<barve>.webp); KneeSleeve: bijela samo S-XL (2XL in 3XL bele ni v dobavi). */
function gck_port6_tip( $product_id ) {
    foreach ( array( 'tank', 'utilitypants', 'puretitan', 'gordura', 'leash', 'kneesleeve' ) as $t ) {
        if ( has_term( 'orto-' . $t, 'product_cat', $product_id ) ) { return $t; }
    }
    return '';
}
add_action( 'wp_footer', 'gck_port6_js', 30 );
function gck_port6_js() {
    if ( ! function_exists( 'is_product' ) || ! is_product() ) { return; }
    $t = gck_port6_tip( get_the_ID() );
    if ( ! $t || in_array( $t, array( 'puretitan', 'leash' ), true ) ) { return; }
    ?>
<script>
(function(){
  var U = <?php echo wp_json_encode( get_template_directory_uri() . '/img/' . $t . '/noriks-' . ( 'gordura' === $t ? 'shapebody' : $t ) . '-kartica-v2-' ); ?>,
      B = { 'Crna': 'c', 'Bež': 'b', 'Bijela': 'w', 'Siva': 's' }, OMEJI = <?php echo 'kneesleeve' === $t ? 'true' : 'false'; ?>, RED = 'cbws';
  function upd(){
    document.querySelectorAll('#bundle-selector .bundle-option').forEach(function(card){
      var img = card.querySelector('.gck-offer-img'), sw = card.querySelectorAll('.color-swatches .swatch.active'), o = [];
      sw.forEach(function(x){ var c = B[x.getAttribute('data-value')]; if(c) o.push(c); });
      if(img && o.length && o.length < 4){
        o.sort(function(a,b){ return RED.indexOf(a) - RED.indexOf(b); });
        var src = U + o.join('') + '.webp';
        if(img.getAttribute('src') !== src){ img.setAttribute('src', src); }
      }
      if(!OMEJI) return;
      card.querySelectorAll('.bundle-pair').forEach(function(p){
        var a = p.querySelector('.color-swatches .swatch.active'), s = p.querySelector('select.gck-size-select');
        if(!a || !s) return;
        var w = a.getAttribute('data-value') === 'Bijela';
        Array.from(s.options).forEach(function(x){ if(x.value === '2XL' || x.value === '3XL'){ x.disabled = w; x.hidden = w; } });
        if(w && (s.value === '2XL' || s.value === '3XL')){ s.value = 'XL'; }
      });
    });
  }
  function start(){
    var box = document.getElementById('bundle-selector');
    if(!box) return;
    upd();
    box.addEventListener('change', function(){ setTimeout(upd, 60); });
    new MutationObserver(upd).observe(box, { subtree: true, attributes: true, attributeFilter: ['class'] });
  }
  if(document.readyState === 'loading'){ document.addEventListener('DOMContentLoaded', start); } else { start(); }
})();
</script>
    <?php
}
