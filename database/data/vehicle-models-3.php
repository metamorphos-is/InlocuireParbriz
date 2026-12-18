<?php

/*
 * Modele noi, etapa 3 (18.12.2026). Volume DataForSEO (Google Ads, România, 18.12.2026), însumate pe
 * „parbriz {model}” + „parbriz {model} pret” (+ formele alternative, ex. „passat b5.5” / „passat b5 5”).
 * Aceleași reguli ca la etapa 2: fără prețuri inventate, afirmații prudente despre dotări („la unele versiuni”),
 * varianta exactă se verifică după seria de șasiu (VIN).
 * `now` = publicat imediat; restul intră în coada de publicare zilnică (`queue`).
 * `brands` = mărci noi (pagina de marcă apare doar când are cel puțin un model publicat).
 */

return [
    'brands' => [
        [
            'brand_slug' => 'peugeot', 'brand_name' => 'Peugeot', 'sort_order' => 100,
            'primary_keyword' => 'parbriz peugeot', 'secondary_keywords' => ['parbrize peugeot', 'parbriz peugeot pret'], 'search_volume' => null,
            'seo_title' => 'Parbriz Peugeot 307, 308, 207: variante | inlocuireparbriz.ro',
            'meta_description' => 'Parbriz Peugeot: ce variante există pe 307, 308 sau 207 (senzor de ploaie, bandă colorată, cameră) și cum primești oferta pe sticla potrivită.',
            'h1' => 'Parbriz Peugeot: 307, 308 și alte modele',
            'intro' => 'Peugeot are câteva modele foarte răspândite în România, iar parbrizul lor se caută pe fiecare generație în parte. Alege modelul ca să vezi ce variante de sticlă există și ce ne trimiți pentru o ofertă corectă.',
            'sections' => [
                ['Ce diferă între parbrizele Peugeot', 'Pe aceeași generație de model poți găsi parbriz simplu, cu senzor de ploaie și lumină, cu bandă colorată în partea de sus sau, la modelele recente, cu suport pentru camera de asistență. Unele versiuni au parbriz foarte înalt, care continuă spre plafon, iar acesta are alt cod decât cel obișnuit.'],
                ['Hatchback, break sau SW', 'Caroseriile derivate din același model au de multe ori același parbriz, dar există excepții. Seria de șasiu rămâne cel mai sigur reper pentru varianta montată din fabrică.'],
            ],
            'faq' => [
                ['Parbrizul de 307 se potrivește la 308?', 'Nu. Chiar dacă modelele sunt înrudite, 308 are alt parbriz. Verificăm întotdeauna varianta după seria de șasiu.'],
            ],
        ],
        [
            'brand_slug' => 'volvo', 'brand_name' => 'Volvo', 'sort_order' => 110,
            'primary_keyword' => 'parbriz volvo', 'secondary_keywords' => ['parbrize volvo', 'parbriz volvo pret'], 'search_volume' => null,
            'seo_title' => 'Parbriz Volvo XC60, XC90, V40: variante | inlocuireparbriz.ro',
            'meta_description' => 'Parbriz Volvo: de ce contează senzorii City Safety și camera de pe parbriz, ce variante există și cum primești oferta corectă pentru mașina ta.',
            'h1' => 'Parbriz Volvo: XC60 și alte modele',
            'intro' => 'Volvo a montat devreme sisteme de siguranță care „privesc” prin parbriz. De aceea, la un Volvo, varianta de sticlă și calibrarea după montaj contează mai mult decât la multe alte mărci.',
            'sections' => [
                ['City Safety și camera de pe parbriz', 'Multe modele Volvo au în spatele oglinzii retrovizoare senzori pentru frânarea automată la viteze mici (City Safety) și, la generațiile recente, o cameră pentru menținerea benzii și recunoașterea indicatoarelor. Parbrizul nou trebuie să aibă suportul și zona optică potrivite, iar după montaj sistemele se verifică și se calibrează.'],
                ['Încălzire și sticlă acustică', 'Unele versiuni au parbriz încălzit, cu fire foarte fine sau cu strat invizibil, și sticlă acustică pentru un habitaclu mai silențios. Seria de șasiu ne arată echiparea exactă.'],
            ],
            'faq' => [
                ['De ce e mai scump un parbriz de Volvo?', 'Din cauza dotărilor: suportul pentru senzori și cameră, încălzirea sau stratul acustic. La acestea se adaugă, de regulă, calibrarea sistemelor de siguranță.'],
            ],
        ],
        [
            'brand_slug' => 'tesla', 'brand_name' => 'Tesla', 'sort_order' => 120,
            'primary_keyword' => 'parbriz tesla', 'secondary_keywords' => ['parbrize tesla', 'parbriz tesla pret'], 'search_volume' => null,
            'seo_title' => 'Parbriz Tesla Model 3: variante și calibrare | inlocuireparbriz.ro',
            'meta_description' => 'Parbriz Tesla: de ce camerele din spatele parbrizului fac înlocuirea diferită, ce verifici la ofertă și ce se întâmplă cu calibrarea după montaj.',
            'h1' => 'Parbriz Tesla: Model 3 și alte modele',
            'intro' => 'La Tesla, parbrizul nu e doar o sticlă: în spatele lui stau camerele pe care se bazează sistemele de asistență. Înlocuirea trebuie făcută cu sticla potrivită și urmată de recalibrarea camerelor.',
            'sections' => [
                ['Camerele din spatele parbrizului', 'Modelele Tesla au un grup de camere frontale montate în partea de sus a parbrizului. Sticla nouă trebuie să aibă suportul corect și o zonă optică fără distorsiuni în dreptul lor. După montaj, camerele se recalibrează, iar sistemele de asistență pot fi limitate o perioadă, până la finalizarea calibrării.'],
            ],
            'faq' => [
                ['Pot conduce imediat după schimbarea parbrizului la Tesla?', 'Da, după ce adezivul s-a întărit suficient. Unele funcții de asistență pot fi indisponibile până se încheie calibrarea camerelor.'],
            ],
        ],
    ],

    'models' => [
        // ——— Volkswagen ———
        [
            'brand' => 'volkswagen', 'slug' => 'passat-b5', 'name' => 'Passat B5 și B5.5', 'years' => '1996–2005', 'bodies' => 'berlină și break (Variant)',
            'adas' => 'none', 'volume' => 300, 'now' => true,
            'primary' => 'parbriz passat b5.5', 'secondary' => ['parbriz passat b5 5', 'parbriz passat b5', 'parbriz passat b5.5 pret', 'parbriz passat b5 pret'],
            'intro' => 'Passat B5 și varianta modernizată B5.5 sunt încă foarte prezente pe drumurile din România. Majoritatea au parbriz simplu, cu tentă verde, dar există și exemplare cu senzor de ploaie sau cu bandă colorată în partea de sus.',
            'variants' => ['Parbriz simplu, cu tentă verde (cea mai frecventă variantă)', 'Cu bandă colorată (degrade) în partea de sus', 'Cu suport pentru senzor de ploaie, la versiunile mai bine echipate', 'Variante cu strat reflectorizant pentru căldură, la unele exemplare'],
            'sections' => [
                ['B5 sau B5.5: au același parbriz?', 'B5.5 este modernizarea din 2000 a lui B5, cu faruri, bară și interior noi. Forma parbrizului a rămas în general aceeași, deci de multe ori sticla e compatibilă între cele două. Contează însă dotările: un exemplar cu senzor de ploaie are nevoie de parbriz cu suport pentru senzor. Audi A4 B5, înrudit tehnic, are alt parbriz.'],
                ['Merită un parbriz nou pe o mașină mai veche?', 'Da, dacă fisura e lungă sau în câmpul vizual al șoferului — e o problemă de siguranță și poate fi motiv de respingere la ITP. Dacă e doar o ciobitură mică, recentă și departe de margine, o reparație păstrează parbrizul original și costă mai puțin.'],
            ],
            'faq' => [
                ['Parbrizul de Passat B5 Variant e diferit de cel de berlină?', 'De regulă nu, berlina și breakul folosesc același parbriz. Dotările (senzor, bandă colorată) se verifică după seria de șasiu.'],
                ['Motorizarea contează pentru parbriz?', 'Nu. Mulți caută „parbriz Passat B5 1.9 TDI”, dar motorul nu influențează sticla; contează anul, caroseria și dotările.'],
            ],
            'image' => 'vedere-prin-parbriz-drum-national',
        ],
        // ——— Audi ———
        [
            'brand' => 'audi', 'slug' => 'a4-b7', 'name' => 'A4 B7', 'years' => '2004–2008', 'bodies' => 'berlină, break (Avant) și cabriolet',
            'adas' => 'none', 'volume' => 240, 'now' => true,
            'primary' => 'parbriz audi a4 b7', 'secondary' => ['parbriz audi a4 b7 pret', 'parbriz a4 b7 cu senzori', 'inlocuire parbriz audi a4 b7'],
            'intro' => 'Audi A4 B7 este una dintre cele mai căutate mașini la capitolul parbriz. Multe exemplare au senzor de ploaie și lumină, iar unele au și parbriz încălzit sau cu strat reflectorizant — de aici diferențele de preț între oferte.',
            'variants' => ['Parbriz simplu, cu tentă verde', 'Cu suport pentru senzor de ploaie și lumină (frecvent)', 'Cu bandă colorată în partea de sus', 'Încălzit sau cu strat reflectorizant, la unele versiuni bine echipate'],
            'sections' => [
                ['A4 B6 și B7: același parbriz?', 'B7 este o evoluție a lui B6, iar forma parbrizului e foarte apropiată. Nu comanda totuși „după generație”: un B7 cu senzor de ploaie și bandă colorată are altă variantă decât un B6 cu parbriz simplu. Cabrioletul are parbriz propriu, diferit de berlină și Avant.'],
                ['Exemplare aduse din alte țări', 'Mulți A4 B7 din România au fost cumpărați second-hand din vest, cu echipări diferite de la un exemplar la altul. Seria de șasiu ne arată varianta din fabrică, iar o fotografie cu zona oglinzii ne arată ce e montat acum.'],
            ],
            'faq' => [
                ['De unde știu dacă A4 B7 are senzor de ploaie?', 'Uită-te în spatele oglinzii retrovizoare, pe exterior: senzorul e o placă mică lipită de sticlă. Dacă ștergătoarele au poziția „auto”, aproape sigur îl ai.'],
                ['Seat Exeo are același parbriz ca A4 B7?', 'Exeo a fost construit pe baza lui A4 B7, iar parbrizul e în general compatibil, dar confirmăm întotdeauna după seria de șasiu.'],
            ],
            'image' => 'parbriz-ploaie-trafic-oras',
        ],
        [
            'brand' => 'audi', 'slug' => 'a4-b6', 'name' => 'A4 B6', 'years' => '2000–2004', 'bodies' => 'berlină, break (Avant) și cabriolet',
            'adas' => 'none', 'volume' => 200, 'queue' => 102,
            'primary' => 'parbriz audi a4 b6', 'secondary' => ['parbriz audi a4 b6 pret', 'parbriz a4 b6 cu senzor', 'schimbare parbriz audi a4 b6'],
            'intro' => 'Pentru Audi A4 B6 se caută des parbrizul simplu, dar există și exemplare cu senzor de ploaie și bandă colorată. Varianta corectă se stabilește după dotări, nu doar după an.',
            'variants' => ['Parbriz simplu, cu tentă verde (frecvent)', 'Cu suport pentru senzor de ploaie', 'Cu bandă colorată în partea de sus', 'Cu strat reflectorizant, la unele exemplare'],
            'sections' => [
                ['Ce variantă are A4 B6 al tău', 'Cel mai simplu reper este zona din spatele oglinzii retrovizoare: dacă vezi un senzor lipit pe sticlă, ai nevoie de parbriz cu suport pentru senzor. Banda colorată de sus se vede din exterior, într-o zi cu lumină. Cu seria de șasiu confirmăm restul.'],
            ],
            'faq' => [
                ['Parbrizul de A4 B6 se potrivește pe B7?', 'Formele sunt apropiate, dar dotările diferă de la un exemplar la altul. Verificăm compatibilitatea după seria de șasiu.'],
            ],
            'image' => 'parbriz-picaturi-ploaie-prim-plan',
        ],
        [
            'brand' => 'audi', 'slug' => 'a3-8p', 'name' => 'A3 8P', 'years' => '2003–2012', 'bodies' => 'hatchback 3 uși, Sportback 5 uși și cabriolet',
            'adas' => 'none', 'volume' => 100, 'queue' => 108,
            'primary' => 'parbriz audi a3 8p', 'secondary' => ['parbriz audi a3 8p pret', 'parbriz a3 8p cu senzori', 'parbriz audi a3 sportback'],
            'intro' => 'Audi A3 8P are mai multe variante de parbriz, în funcție de echipare: simplu, cu senzor de ploaie și lumină sau cu bandă colorată. Cabrioletul are un parbriz propriu, diferit de hatchback și Sportback.',
            'variants' => ['Parbriz simplu', 'Cu suport pentru senzor de ploaie și lumină', 'Cu bandă colorată în partea de sus', 'Parbriz specific pentru versiunea cabriolet'],
            'sections' => [
                ['A3 8P și modelele înrudite', 'A3 8P împarte platforma cu Golf 5 și Golf 6, dar are parbriz propriu, cu altă formă. Nu folosi un parbriz de Golf „pentru că e același grup”: diferențele mici de formă contează la etanșare și la zgomotul din habitaclu.'],
            ],
            'faq' => [
                ['Sportback și varianta cu 3 uși au același parbriz?', 'În general da, în cadrul aceleiași generații, dar dotările se verifică după seria de șasiu.'],
            ],
            'image' => 'soare-in-parbriz-apus',
        ],
        // ——— BMW ———
        [
            'brand' => 'bmw', 'slug' => 'seria-5-f10', 'name' => 'Seria 5 F10', 'years' => '2010–2017', 'bodies' => 'berlină (F10) și break (F11 Touring)',
            'adas' => 'optional', 'volume' => 230, 'now' => true,
            'primary' => 'parbriz bmw f10', 'secondary' => ['parbriz bmw f10 pret', 'parbriz bmw seria 5 f10', 'parbriz bmw f11', 'parbriz bmw f10 head up display'],
            'intro' => 'BMW Seria 5 F10 are multe variante de parbriz: cu senzor de ploaie, încălzit, acustic, cu cameră pentru asistență sau cu zonă specială pentru afișajul head-up. Două oferte pentru „parbriz F10” pot diferi mult tocmai din cauza acestor dotări.',
            'variants' => ['Cu senzor de ploaie și lumină (aproape toate exemplarele)', 'Cu zonă specială pentru head-up display (HUD), la versiunile echipate', 'Cu suport pentru camera de asistență (menținerea benzii, recunoașterea indicatoarelor)', 'Acustic sau încălzit, la unele versiuni', 'Cu bandă colorată în partea de sus'],
            'sections' => [
                ['F10 cu head-up display', 'Afișajul head-up proiectează informații pe parbriz. Pentru ca imaginea să nu apară dublă, parbrizul are o folie intermediară specială, în formă de pană. Un parbriz obișnuit montat pe o mașină cu HUD dă imagine dublă sau neclară. Dacă vezi viteza proiectată pe sticlă, spune-ne de la început.'],
                ['Camera și calibrarea', 'La F10 echipat cu cameră pentru menținerea benzii sau cu recunoașterea indicatoarelor, camera din spatele oglinzii trebuie calibrată după montajul parbrizului nou. Calibrarea apare separat în ofertă.'],
            ],
            'faq' => [
                ['F11 Touring are alt parbriz decât F10?', 'De regulă nu, berlina și breakul folosesc același parbriz; dotările (HUD, cameră, încălzire) fac diferența.'],
                ['Pot monta un parbriz fără HUD pe o mașină cu HUD?', 'Tehnic se montează, dar proiecția va fi dublă sau neclară. Recomandăm varianta corectă, compatibilă cu HUD.'],
            ],
            'image' => 'parbriz-autostrada-amurg',
        ],
        [
            'brand' => 'bmw', 'slug' => 'seria-5-e60', 'name' => 'Seria 5 E60', 'years' => '2003–2010', 'bodies' => 'berlină (E60) și break (E61 Touring)',
            'adas' => 'none', 'volume' => 190, 'queue' => 101,
            'primary' => 'parbriz bmw e60', 'secondary' => ['parbriz bmw e60 pret', 'parbriz bmw seria 5 e60', 'parbriz bmw e61'],
            'intro' => 'BMW E60 are aproape întotdeauna senzor de ploaie, iar unele exemplare au head-up display, parbriz încălzit sau sticlă cu strat reflectorizant. Varianta corectă se alege după echiparea exactă a mașinii.',
            'variants' => ['Cu senzor de ploaie și lumină (cea mai frecventă variantă)', 'Cu zonă pentru head-up display, la exemplarele echipate', 'Cu strat reflectorizant pentru căldură, la unele versiuni', 'Cu bandă colorată în partea de sus'],
            'sections' => [
                ['E60 cu head-up display', 'E60 a fost printre primele BMW cu afișaj proiectat pe parbriz. Exemplarele cu HUD au nevoie de parbriz special, altfel imaginea apare dublă. Seria de șasiu confirmă dacă mașina are această opțiune din fabrică.'],
            ],
            'faq' => [
                ['Cum știu dacă E60 are parbriz cu strat reflectorizant?', 'Uneori se vede o nuanță ușor violet sau aurie în lumina soarelui, iar în colțul sticlei pot apărea marcaje specifice. Cel mai sigur e să verificăm după seria de șasiu.'],
            ],
            'image' => 'parbriz-ploaie-noaptea',
        ],
        [
            'brand' => 'bmw', 'slug' => 'seria-3-e46', 'name' => 'Seria 3 E46', 'years' => '1998–2006', 'bodies' => 'berlină, break (Touring), coupé, cabriolet și Compact',
            'adas' => 'none', 'volume' => 150, 'queue' => 105,
            'primary' => 'parbriz bmw e46', 'secondary' => ['parbriz bmw e46 pret', 'parbriz bmw seria 3 e46', 'parbriz e46 coupe'],
            'intro' => 'BMW E46 a avut multe caroserii, iar parbrizul nu e același pe toate: coupé-ul și cabrioletul au alt parbriz decât berlina și Touring. La aceasta se adaugă senzorul de ploaie și banda colorată, prezente pe multe exemplare.',
            'variants' => ['Berlină și Touring: parbriz comun, simplu sau cu senzor de ploaie', 'Coupé și cabriolet: parbriz propriu, cu altă formă', 'Cu bandă colorată în partea de sus', 'Compact: verificare după seria de șasiu'],
            'sections' => [
                ['Caroseria contează la E46', 'Coupé-ul și cabrioletul E46 au parbrizul mai înclinat și altă formă decât berlina. Când ceri oferta, spune caroseria sau trimite seria de șasiu — un parbriz de berlină nu se potrivește pe coupé.'],
            ],
            'faq' => [
                ['E46 facelift are alt parbriz?', 'Modernizarea din 2001–2002 a schimbat mai ales farurile și interiorul; parbrizul e în general același pe aceeași caroserie, cu diferențe de dotări.'],
            ],
            'image' => 'condus-iarna-drum-zapada',
        ],
        // ——— Opel ———
        [
            'brand' => 'opel', 'slug' => 'astra-g', 'name' => 'Astra G', 'years' => '1998–2009', 'bodies' => 'hatchback, berlină, break (Caravan), coupé și cabriolet',
            'adas' => 'none', 'volume' => 230, 'now' => true,
            'primary' => 'parbriz opel astra g', 'secondary' => ['parbrize opel astra g', 'parbriz opel astra g pret', 'parbriz astra g caravan'],
            'intro' => 'Opel Astra G este încă foarte răspândit în România, iar parbrizul lui e căutat de sute de ori pe lună. Cele mai multe exemplare au parbriz simplu, dar coupé-ul și cabrioletul au sticlă proprie.',
            'variants' => ['Parbriz simplu, cu tentă verde (cea mai frecventă variantă)', 'Cu bandă colorată în partea de sus', 'Parbriz specific pentru coupé și cabriolet (Bertone)', 'Cu suport pentru senzor de ploaie, la puține exemplare'],
            'sections' => [
                ['Astra G Classic', 'După lansarea lui Astra H, Astra G a continuat să fie vândută ca „Classic”, până în 2009. Parbrizul e același ca la Astra G pe caroseria respectivă, deci nu te încurcă anul de fabricație mai nou.'],
                ['Reparație sau parbriz nou?', 'La un Astra G, o ciobitură mică, recentă și departe de margine merită reparată: costă mai puțin și păstrează parbrizul original. Dacă fisura a pornit sau e în dreptul șoferului, înlocuirea e varianta sigură.'],
            ],
            'faq' => [
                ['Astra G Caravan are alt parbriz?', 'De regulă nu, breakul folosește același parbriz ca hatchback-ul și berlina. Coupé-ul și cabrioletul sunt excepțiile.'],
            ],
            'image' => 'curatare-parbriz-mecanic',
        ],
        [
            'brand' => 'opel', 'slug' => 'corsa-c', 'name' => 'Corsa C', 'years' => '2000–2006', 'bodies' => 'hatchback 3 și 5 uși',
            'adas' => 'none', 'volume' => 90, 'queue' => 112,
            'primary' => 'parbriz opel corsa c', 'secondary' => ['parbriz opel corsa c pret', 'parbriz corsa c'],
            'intro' => 'Opel Corsa C are în general parbriz simplu, ușor de identificat. Diferențele apar la banda colorată din partea de sus și, la unele exemplare, la suportul pentru senzor.',
            'variants' => ['Parbriz simplu, cu tentă verde (frecvent)', 'Cu bandă colorată în partea de sus', 'Cu suport pentru senzor de ploaie, la puține exemplare'],
            'sections' => [
                ['Corsa C și Combo', 'Opel Combo din aceeași perioadă e derivat din Corsa C, dar parbrizul nu e întotdeauna interschimbabil. Verificăm după seria de șasiu, ca să nu comanzi o sticlă care doar „pare la fel”.'],
            ],
            'faq' => [
                ['Cât durează schimbarea parbrizului la Corsa C?', 'Montajul propriu-zis durează de regulă sub două ore, plus timpul de întărire a adezivului.'],
            ],
            'image' => 'verificare-stergatoare-parbriz',
        ],
        // ——— Skoda ———
        [
            'brand' => 'skoda', 'slug' => 'fabia-2', 'name' => 'Fabia 2', 'years' => '2007–2014', 'bodies' => 'hatchback și break (Combi)',
            'adas' => 'none', 'volume' => 90, 'queue' => 111,
            'primary' => 'parbriz skoda fabia 2', 'secondary' => ['parbriz skoda fabia 2 pret', 'parbriz fabia 2 cu senzor'],
            'intro' => 'Skoda Fabia 2 are parbriz simplu pe cele mai multe exemplare, dar versiunile mai bine echipate au senzor de ploaie. Roomster, înrudit, are parbriz propriu.',
            'variants' => ['Parbriz simplu (frecvent)', 'Cu suport pentru senzor de ploaie și lumină', 'Cu bandă colorată în partea de sus'],
            'sections' => [
                ['Fabia 2, Roomster și Fabia 3', 'Roomster folosește platforma lui Fabia 2, dar are alt parbriz, mai înalt. Fabia 3 (din 2014) are și ea alt parbriz. Pentru Fabia 2 hatchback și Combi, parbrizul e de regulă comun.'],
            ],
            'faq' => [
                ['Fabia 2 facelift are alt parbriz?', 'Modernizarea din 2010 a schimbat în principal partea din față; parbrizul a rămas în general același, cu diferențe de dotări.'],
            ],
            'image' => 'tehnician-evaluare-masina-atelier',
        ],
        // ——— Renault ———
        [
            'brand' => 'renault', 'slug' => 'megane-4', 'name' => 'Megane 4', 'years' => '2016–2023', 'bodies' => 'hatchback, break (Estate/Grandtour) și berlină (Grand Coupé)',
            'adas' => 'common', 'volume' => 100, 'queue' => 107,
            'primary' => 'parbriz renault megane 4', 'secondary' => ['parbriz megane 4 pret', 'parbriz megane 4 cu camera'],
            'intro' => 'Renault Megane 4 are des cameră pe parbriz pentru menținerea benzii și recunoașterea indicatoarelor, iar unele versiuni au și head-up display. De aceea varianta de sticlă și calibrarea contează mai mult decât la Megane 2 sau 3.',
            'variants' => ['Cu senzor de ploaie și lumină', 'Cu suport pentru camera de asistență (frecvent)', 'Cu zonă pentru head-up display, la unele versiuni', 'Acustic sau încălzit, la unele versiuni'],
            'sections' => [
                ['Megane 4 cu cameră', 'Camera din spatele oglinzii citește marcajele și indicatoarele. După montajul unui parbriz nou, ea trebuie calibrată, altfel avertizările pot apărea greșit sau deloc. Calibrarea apare separat în ofertă.'],
            ],
            'faq' => [
                ['Megane 4 Grand Coupé are alt parbriz?', 'Berlina, hatchback-ul și breakul au de regulă același parbriz; dotările (cameră, HUD) se verifică după seria de șasiu.'],
            ],
            'image' => 'parbriz-ploaie-trafic-oras',
        ],
        // ——— Peugeot ———
        [
            'brand' => 'peugeot', 'slug' => '307', 'name' => '307', 'years' => '2001–2008', 'bodies' => 'hatchback, break (SW și Break) și coupé-cabriolet (CC)',
            'adas' => 'none', 'volume' => 110, 'now' => true,
            'primary' => 'parbriz peugeot 307', 'secondary' => ['parbriz peugeot 307 pret', 'parbriz peugeot 307 sw', 'parbriz 307 cu senzor'],
            'intro' => 'Peugeot 307 are un parbriz mare și foarte înclinat, iar varianta depinde de caroserie și de dotări. Coupé-cabrioletul are parbriz propriu, iar unele exemplare au senzor de ploaie.',
            'variants' => ['Parbriz simplu, cu tentă verde', 'Cu suport pentru senzor de ploaie și lumină', 'Cu bandă colorată în partea de sus', 'Parbriz specific pentru 307 CC'],
            'sections' => [
                ['Un parbriz mare, sensibil la impacturi', 'Parbrizul înclinat al lui 307 are o suprafață mare, expusă pietrelor de pe drum. O ciobitură mică, tratată repede, se poate repara; o fisură lungă, însă, se extinde ușor pe o sticlă atât de mare, mai ales iarna.'],
            ],
            'faq' => [
                ['307 SW are alt parbriz decât hatchback-ul?', 'De regulă parbrizul e comun, dar verificăm după seria de șasiu, mai ales la exemplarele cu senzor de ploaie.'],
            ],
            'image' => 'fisura-stea-sticla',
        ],
        // ——— Volvo ———
        [
            'brand' => 'volvo', 'slug' => 'xc60', 'name' => 'XC60', 'years' => '2008–prezent (două generații)', 'bodies' => 'SUV',
            'adas' => 'common', 'volume' => 130, 'queue' => 103,
            'primary' => 'parbriz volvo xc60', 'secondary' => ['parbriz volvo xc60 pret', 'parbriz xc60 city safety'],
            'intro' => 'Volvo XC60 are, de la prima generație, senzori City Safety în spatele parbrizului, iar a doua generație (din 2017) adaugă o cameră pentru sistemele de asistență. Parbrizul trebuie ales după generație și dotări, iar după montaj sistemele se verifică.',
            'variants' => ['Prima generație (2008–2017): cu suport pentru senzorii City Safety', 'A doua generație (din 2017): cu suport pentru cameră și radar de asistență', 'Încălzit, la unele versiuni', 'Acustic, la unele versiuni', 'Cu zonă pentru head-up display, la unele versiuni ale generației a doua'],
            'sections' => [
                ['De ce contează generația', 'Cele două generații de XC60 au parbrize complet diferite, chiar dacă modelul are același nume. Spune anul și trimite seria de șasiu, ca oferta să fie pe sticla corectă.'],
                ['Calibrarea după montaj', 'Senzorii și camera din spatele parbrizului trebuie verificați și calibrați după montaj. Fără calibrare, frânarea automată sau avertizarea de părăsire a benzii pot funcționa greșit.'],
            ],
            'faq' => [
                ['Pot repara o ciobitură în dreptul senzorilor City Safety?', 'De obicei nu: zona din fața senzorilor trebuie să fie perfect clară. O ciobitură acolo înseamnă de regulă parbriz nou.'],
            ],
            'image' => 'masina-pe-elevator-atelier',
        ],
        // ——— Tesla ———
        [
            'brand' => 'tesla', 'slug' => 'model-3', 'name' => 'Model 3', 'years' => '2017–prezent', 'bodies' => 'berlină',
            'adas' => 'common', 'volume' => 160, 'now' => true,
            'primary' => 'parbriz tesla model 3', 'secondary' => ['parbriz tesla model 3 pret', 'inlocuire parbriz tesla'],
            'intro' => 'La Tesla Model 3, parbrizul găzduiește camerele frontale pe care se bazează sistemele de asistență. De aceea înlocuirea cere sticla corectă pentru versiunea mașinii și o recalibrare a camerelor după montaj.',
            'variants' => ['Parbriz cu suport pentru grupul de camere frontale (toate exemplarele)', 'Variante diferite pentru versiunile mai noi (modernizarea din 2023)', 'Sticlă acustică și cu strat pentru căldură, în funcție de versiune'],
            'sections' => [
                ['Ce se întâmplă după montaj', 'După schimbarea parbrizului, camerele frontale se recalibrează. O parte din calibrare se face în timpul condusului, așa că unele funcții de asistență pot fi indisponibile o perioadă. Îți spunem în ofertă la ce să te aștepți.'],
                ['Încărcare și parcare', 'Spune-ne unde stă mașina și dacă montajul se poate face lângă locul de încărcare. Pentru o mașină cu atât de multe camere, recomandăm de regulă un spațiu acoperit, curat și bine luminat.'],
            ],
            'faq' => [
                ['Parbrizul de Model 3 se potrivește la Model Y?', 'Nu. Model Y are alt parbriz, chiar dacă cele două modele seamănă.'],
                ['Contează anul pentru parbrizul Model 3?', 'Da. Versiunile modernizate au diferențe față de primele exemplare, așa că seria de șasiu e esențială.'],
            ],
            'image' => 'soare-prin-parbriz-habitaclu',
        ],
    ],
];
