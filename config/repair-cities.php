<?php

/*
 * Pagini „Reparații parbrize + oraș” → /reparatie-parbriz-{slug} (etapa 4, 22.12.2026).
 * De ce pagini separate: în Google, „reparații parbrize X” are doar 2–4 rezultate din 10 comune cu „parbrize X”
 * (verificat cu Serper pe 6 orașe), deci e altă intenție: ciobitură / fisură mică, nu sticlă nouă.
 * Doar orașe cu cel puțin 140 de căutări pe lună pe „reparații parbrize + oraș” (DataForSEO).
 * `name` e forma scurtă din titlu; pagina de înlocuire a orașului e legată automat după slug.
 */

return [
    'bucuresti' => [
        'name' => 'București', 'volume' => 1000, 'primary' => 'reparații parbrize București', 'secondary' => ['reparații fisuri parbrize București', 'reparație ciobitură parbriz București'],
        'image' => 'reparatie-ciobitura-parbriz-tehnician', 'image2' => 'ciobitura-parbriz-impact-piatra',
        'meta' => 'Reparații parbrize București: trimite poza ciobiturii sau a fisurii și afli dacă se repară cu rășină ori e nevoie de înlocuire. Toate sectoarele.',
        'intro' => 'Ai o ciobitură în parbriz și ești în București? Fotografiaz-o acum, de aproape, cu o monedă lângă ea. Îți spunem dacă se poate repara cu rășină și te îndrumăm către un atelier partener din sectorul tău sau de pe traseul tău zilnic.',
        'sections' => [
            ['Traficul din oraș și pietrele de pe șantiere', 'În București, multe ciobituri apar la viteză mică: pe lângă șantiere, pe linia de tramvai sau în spatele unei basculante. Urmele sunt de obicei mici și rotunde, exact genul care răspunde bine la reparație. Problema e amânarea: gropile și bordurile răsucesc ușor caroseria, iar fisura pornește la următorul hop.'],
            ['Repari în pauza de prânz', 'O reparație simplă ține în general mai puțin de o oră și nu cere ca mașina să rămână peste noapte. Spune-ne unde lucrezi și unde locuiești, ca să căutăm atelierul cel mai ușor de atins. În centru, parcarea contează mai mult decât distanța.'],
            ['Când înlocuirea e varianta corectă', 'Dacă fisura e mai lungă decât un deget, ajunge la margine sau trece prin fața șoferului, rășina nu te ajută. Același lucru e valabil când sunt lovite ambele straturi. În aceste cazuri îți facem direct oferta pentru parbriz nou, fără să plătești întâi o reparație inutilă.'],
        ],
        'faq' => [
            ['În ce sectoare se pot face reparații?', 'Lucrăm cu ateliere partenere în București, în toate cele șase sectoare. Atelierul exact depinde de adresă și de programul tău.'],
            ['Se poate repara la mine acasă sau la birou?', 'De multe ori, da, dacă nu plouă și mașina stă într-un loc sigur. Scrie adresa în cerere și confirmăm.'],
        ],
    ],
    'timisoara' => [
        'name' => 'Timișoara', 'volume' => 570, 'primary' => 'reparații parbrize Timișoara', 'secondary' => ['reparație parbriz Timișoara', 'reparații parbriz Timișoara'],
        'image' => 'reparatie-ciobitura-parbriz-aplicator', 'image2' => 'fisura-stea-sticla',
        'meta' => 'Reparații parbrize Timișoara: evaluăm ciobitura din fotografie și îți spunem dacă se repară sau nu. Ofertă înainte de programare, fără obligații.',
        'intro' => 'La Timișoara, mulți dintre cei care caută parbriz au nevoie, de fapt, de o reparație. Trimite o fotografie cu urma și spune-ne când a apărut. Primești un răspuns clar: se repară, se poate încerca sau e nevoie de sticlă nouă.',
        'sections' => [
            ['Navetă pe A1 și pe centură', 'Mulți timișoreni ies zilnic din oraș spre fabricile de la margine, spre Arad sau spre Lugoj. La viteză de autostradă, piatra lasă un crater cu raze scurte, numit „stea”. O stea mică se umple bine cu rășină, dacă în ea nu au ajuns apă și praf. Bandă transparentă pe exterior, imediat, și ai rezolvat jumătate din problemă.'],
            ['De ce canicula grăbește totul', 'În verile din Banat, o mașină lăsată la soare se încinge puternic, iar stratul exterior al parbrizului se dilată. O ciobitură stabilă de luni întregi se poate deschide într-o după-amiază. Dacă nu ajungi repede la atelier, parchează la umbră și nu îndrepta aerul rece spre zona lovită.'],
            ['Ce primești după reparație', 'Rășina umple golul și leagă din nou sticla, astfel încât fisura să nu avanseze. Vizual rămâne o urmă discretă, ca o picătură. Dacă atelierul vede pe loc că urma e mai adâncă decât părea în poză, te anunță înainte să înceapă, ca să decizi tu.'],
        ],
        'faq' => [
            ['Cât costă o reparație de parbriz la Timișoara?', 'Depinde de numărul și tipul urmelor. Atelierul îți dă prețul după fotografie și îl confirmă înainte să înceapă.'],
            ['Am o ciobitură de acum trei luni. Mai are rost?', 'Uneori. Murdăria intrată în ea reduce aspectul final, dar o reparație poate opri extinderea. Trimite o poză de aproape.'],
        ],
    ],
    'constanta' => [
        'name' => 'Constanța', 'volume' => 390, 'primary' => 'reparații parbrize Constanța', 'secondary' => ['reparație parbriz Constanța', 'reparații parbriz Constanța'],
        'image' => 'reparatie-fisura-parbriz-rasina', 'image2' => 'drum-litoral-masina',
        'meta' => 'Reparații parbrize Constanța: ciobitură de pe A2 sau fisură mică? Trimite fotografia și afli dacă se poate repara înainte să se întindă.',
        'intro' => 'Ciobitură luată pe A2 sau pe drumul spre Mamaia? În Constanța, aerul umed și sărat pătrunde repede în sticla lovită. Trimite fotografia cât mai devreme și îți spunem dacă urma se mai poate repara curat.',
        'sections' => [
            ['Sarea și umezeala intră în fisură', 'Lângă mare, în ciobitură se adună umezeală și sare. Când se usucă, rămâne un depozit alb pe care rășina nu îl mai poate acoperi. De aceea două urme identice arată diferit după reparație: una tratată în trei zile aproape dispare, alta lăsată o vară rămâne vizibilă.'],
            ['Autostrada Soarelui, sursa principală', 'După weekendurile de vară apar cele mai multe parbrize lovite. Dacă te-ai întors de la București și ai auzit o pocnitură, caută urma cu lanterna, din interior. Cele din dreptul oglinzii retrovizoare se observă cel mai greu, iar acolo pot fi și senzorii.'],
            ['Ciobitură lângă cameră sau senzor', 'Dacă urma e în fața camerei sau a senzorului de ploaie, reparația poate lăsa o mică deformare prin care camera vede prost. În această situație, atelierul recomandă de obicei înlocuirea și, unde e cazul, calibrarea. Spune-ne ce sisteme de asistență are mașina.'],
        ],
        'faq' => [
            ['Sunt la mare câteva zile. Se poate repara repede?', 'Reparația în sine e scurtă, dar contează programul atelierului. Scrie până când stai și îți confirmăm dacă se poate.'],
            ['Faceți reparații și în Năvodari sau Mamaia?', 'Primim cereri din toată zona. Confirmăm atelierul sau deplasarea după adresa trimisă.'],
        ],
    ],
    'ploiesti' => [
        'name' => 'Ploiești', 'volume' => 370, 'primary' => 'reparații parbrize Ploiești', 'secondary' => ['reparație parbriz Ploiești', 'reparații parbriz Ploiești'],
        'image' => 'kit-reparatie-parbriz-aplicator', 'image2' => 'camion-drum-national-parbriz',
        'meta' => 'Reparații parbrize Ploiești: ciobituri și fisuri scurte evaluate din fotografie. Afli dacă se repară și cât costă, înainte de programare.',
        'intro' => 'Ploieștiul e înconjurat de A3, DN1 și centura plină de cisterne, deci ciobiturile sunt la ordinea zilei. Vestea bună: multe se repară. Trimite fotografia, spune-ne pe ce parte a parbrizului e urma și îți dăm un răspuns sincer.',
        'sections' => [
            ['Trei tipuri de urme, trei răspunsuri', 'Craterul simplu, ca o jumătate de lună, se repară cel mai ușor. Steaua, cu raze scurte, se repară dacă e mică. Fisura fără centru, ca un fir de păr, e cea mai înșelătoare: poate părea inofensivă, dar crește cel mai repede. Compară ce ai cu descrierile și scrie-ne ce ai observat.'],
            ['Nu testa reparația cu trusa din supermarket', 'Trusele de casă pot funcționa pe un crater mic, dar dacă rășina se întărește cu aer în ea, atelierul nu o mai poate scoate. Ai o singură șansă bună. Dacă vrei totuși să încerci, citește întâi articolul nostru despre kiturile de reparație și evită urmele din fața volanului.'],
            ['Drumul spre munte, după reparație', 'După întărirea rășinii poți pleca la drum. Totuși, dacă urci pe Valea Prahovei în aceeași zi, evită să dai căldura la maximum pe parbriz. Lasă sticla să se încălzească treptat și verifică urma la întoarcere, din interior și din exterior.'],
        ],
        'faq' => [
            ['Ce e mai bine: reparație la Ploiești sau la București?', 'Dacă urma e mică, orice atelier serios o poate face. Alege-l pe cel mai apropiat, ca să nu parcurgi drumul cu sticla slăbită.'],
            ['Se repară o fisură de 10 centimetri?', 'De regulă, nu. La lungimea asta, recomandarea prudentă e înlocuirea.'],
        ],
    ],
    'sibiu' => [
        'name' => 'Sibiu', 'volume' => 390, 'primary' => 'reparații parbrize Sibiu', 'secondary' => ['reparație parbriz Sibiu', 'reparații parbriz Sibiu'],
        'image' => 'fisura-stea-sticla', 'image2' => 'munti-vazuti-prin-parbriz',
        'meta' => 'Reparații parbrize Sibiu: trimite poza urmei și afli dacă o reparație e sigură sau ai nevoie de parbriz nou. Răspuns înainte de drumul la munte.',
        'intro' => 'Dacă ai parbrizul ciobit în Sibiu, întrebarea e simplă: rezistă până la reparație? Trimite o fotografie de aproape și una cu tot parbrizul. Îți spunem cât de urgent e, ce se poate face și ce atelier partener are disponibilitate.',
        'sections' => [
            ['Valea Oltului și autostrada', 'Sibienii circulă des pe A1 spre Sebeș și pe Valea Oltului spre Râmnicu Vâlcea, două trasee cu mult trafic greu. Pe Vale, coloanele lente înseamnă pietriș aruncat de aproape; pe autostradă, lovituri rare, dar puternice. Primele se repară frecvent, celelalte cer o evaluare atentă a adâncimii.'],
            ['Diferența dintre vale și Păltiniș', 'Urci o mie de metri în mai puțin de o oră. Temperatura scade, presiunea se schimbă, iar sticla lucrează. O ciobitură nereparată e un punct slab pe care muntele îl găsește repede. Programează reparația înaintea weekendului, nu lunea de după.'],
            ['Cum se face, pas cu pas', 'Atelierul curăță urma, scoate aerul cu o pompă mică, introduce rășina sub presiune și o întărește cu lampă ultravioletă. La final șlefuiește suprafața, ca ștergătorul să nu agațe. Nu se demontează nimic, iar parbrizul original rămâne pe mașină, cu etanșarea din fabrică.'],
        ],
        'faq' => [
            ['Se mai vede urma după reparație?', 'Da, puțin. Rămâne de obicei un punct sau o umbră fină. Reparația urmărește rezistența, nu un aspect ca nou.'],
            ['Pot amâna până la primăvară?', 'Nu e recomandat. Iarna aduce exact diferențele de temperatură care întind fisura.'],
        ],
    ],
    'brasov' => [
        'name' => 'Brașov', 'volume' => 310, 'primary' => 'reparații parbrize Brașov', 'secondary' => ['reparație parbriz Brașov', 'reparații parbriz Brașov'],
        'image' => 'sticla-fisurata-impact-central', 'image2' => 'razuire-gheata-parbriz',
        'meta' => 'Reparații parbrize Brașov: oprește ciobitura înainte de ger. Trimite fotografia și îți spunem dacă se repară și ce atelier partener e liber.',
        'intro' => 'La Brașov, frigul decide cât timp ai. O ciobitură găsită în octombrie poate fi o fisură până la primul îngheț serios. Trimite fotografia acum și îți spunem dacă reparația are sens sau dacă e mai bine să schimbi sticla.',
        'sections' => [
            ['Gheața lucrează în interiorul urmei', 'Apa intră în ciobitură ziua și îngheață noaptea. Când îngheață, își mărește volumul și împinge sticla din interior, ca o pană. După câteva nopți, din crater pornesc raze. De aceea, în zona Brașovului, reparația făcută toamna salvează cele mai multe parbrize.'],
            ['Usucă urma înainte de atelier', 'Dacă ai o ciobitură udă, nu o încălzi cu feonul sau cu bricheta. Acoperă-o cu bandă transparentă și lasă mașina la adăpost peste noapte, dacă poți. Atelierul o usucă controlat. Rășina pusă peste umezeală se albește și ține mai puțin.'],
            ['Drumurile spre Poiană, Predeal și Bran', 'Materialul antiderapant e util pentru roți și rău pentru sticlă. Păstrează distanța față de utilajele de deszăpezire și spală parbrizul la întoarcere, ca să vezi urmele noi. Dacă ai două sau trei, trimite-le pe toate într-o singură cerere: se repară la aceeași vizită.'],
        ],
        'faq' => [
            ['Se poate repara parbrizul iarna?', 'Da, într-un spațiu încălzit. Afară, la temperaturi negative, rășina nu pătrunde și nu se întărește corect.'],
            ['Preluați și din Săcele, Codlea sau Râșnov?', 'Da. Trimite localitatea în cerere, iar noi îți confirmăm atelierul disponibil.'],
        ],
    ],
    'cluj-napoca' => [
        'name' => 'Cluj', 'volume' => 340, 'primary' => 'reparații parbrize Cluj', 'secondary' => ['reparație parbriz Cluj', 'reparații parbrize Cluj-Napoca'],
        'image' => 'ciobitura-parbriz-autoturism', 'image2' => 'reparatie-fisura-parbriz-rasina',
        'meta' => 'Reparații parbrize Cluj-Napoca: ciobitură sau fisură mică? Trimite o fotografie și află dacă se repară, fără să pierzi timp prin trafic.',
        'intro' => 'Ca să traversezi Clujul pentru o evaluare de două minute, pierzi o oră. Mai simplu: trimite două fotografii cu ciobitura. Îți spunem dacă merită reparată și, dacă da, ce atelier partener e pe drumul tău.',
        'sections' => [
            ['Evaluare la distanță, decizie la fața locului', 'Dintr-o poză bună se văd mărimea, forma și poziția urmei, adică aproape tot ce contează. Ce nu se vede întotdeauna e adâncimea. De aceea răspunsul nostru e o recomandare, iar atelierul o confirmă înainte să injecteze rășina. Dacă nu e reparabilă, afli pe loc, nu după ce ai plătit.'],
            ['Mașini noi, cu camere pe parbriz', 'În Cluj circulă multe mașini recente. La ele, parbrizul nou înseamnă uneori și calibrarea camerei, deci o reparație făcută la timp economisește mai mult decât sticla. Condiția e ca urma să nu fie în dreptul camerei. Trimite și o fotografie cu zona din spatele oglinzii.'],
            ['După o ploaie, așteaptă puțin', 'Dacă a plouat, urma trebuie să se usuce înainte de reparație. Nu e un capriciu: apa ocupă locul rășinii. Ține mașina la adăpost peste noapte și pune bandă transparentă pe exterior. Lasă banda până la atelier, unde se scoate fără să rămână lipici.'],
        ],
        'faq' => [
            ['Merită reparat sau aștept să se crape și îl schimb?', 'Dacă e reparabil, repară. Păstrezi sticla și lipirea din fabrică și amâni o cheltuială mai mare.'],
            ['Se poate face reparația în Florești sau Apahida?', 'Căutăm atelierul cel mai apropiat de adresa ta și îți confirmăm înainte de programare.'],
        ],
    ],
    'iasi' => [
        'name' => 'Iași', 'volume' => 310, 'primary' => 'reparații parbrize Iași', 'secondary' => ['reparație parbriz Iași', 'reparații parbriz Iași'],
        'image' => 'ciobitura-parbriz-impact-piatra', 'image2' => 'trafic-oras-ploaie-parbriz',
        'meta' => 'Reparații parbrize Iași: află din fotografie dacă urma de piatră se repară cu rășină sau cere parbriz nou. Răspuns clar, fără obligații.',
        'intro' => 'Ai prins o piatră pe drumul spre Iași și ai rămas cu un punct în parbriz? Nu-l ignora și nici nu te grăbi să comanzi sticlă nouă. Trimite fotografia și îți explicăm ce fel de urmă e și ce se poate face cu ea.',
        'sections' => [
            ['Drumurile spre Iași, reparate din mers', 'Pe traseele dinspre Târgu Frumos, Vaslui și Hârlău apar des porțiuni cu criblură. Acolo loviturile vin în serie, câte două sau trei mici. Fiecare se poate evalua separat, dar dacă sunt apropiate una de alta, sticla dintre ele e slăbită, iar reparația devine mai puțin sigură.'],
            ['Poziția contează mai mult decât mărimea', 'O urmă de cinci milimetri fix în fața șoferului e mai problematică decât una dublă în colțul pasagerului. După reparație rămâne o mică deformare, care noaptea prinde lumina. De aceea, pentru zona din dreptul volanului, atelierele serioase recomandă de multe ori înlocuirea.'],
            ['Studenți, mașini vechi, buget mic', 'La o mașină cu buget strâns, tentația e să lași urma în pace. Calculează altfel: reparația costă de regulă mult mai puțin decât parbrizul, dar numai cât timp urma e mică. Dacă bugetul e o problemă, spune-ne, ca să îți arătăm întâi varianta cea mai ieftină care e și sigură.'],
        ],
        'faq' => [
            ['Trec ITP-ul cu o ciobitură reparată?', 'Hotărăște stația ITP, după poziția și mărimea urmei. În afara câmpului șoferului, șansele sunt mai bune.'],
            ['Cât de repede trebuie să vin?', 'Ideal în primele zile. Până atunci acoperă urma și evită spălătoria cu presiune.'],
        ],
    ],
    'craiova' => [
        'name' => 'Craiova', 'volume' => 200, 'primary' => 'reparații parbrize Craiova', 'secondary' => ['reparație parbriz Craiova', 'reparații parbriz Craiova'],
        'image' => 'fisura-lunga-parbriz', 'image2' => 'reparatie-ciobitura-parbriz-aplicator',
        'meta' => 'Reparații parbrize Craiova: ciobitură, stea sau fisură scurtă? Află ce se poate repara și când e mai sigur să pui parbriz nou.',
        'intro' => 'În Craiova, soarele puternic transformă ciobiturile în fisuri mai repede decât crezi. Trimite o fotografie cu urma, făcută la umbră, și îți spunem dacă mai e timp pentru o reparație sau trebuie sticlă nouă.',
        'sections' => [
            ['Testul cu moneda', 'Pune o monedă de 50 de bani peste urmă. Dacă o acoperă complet, reparația merită verificată. Dacă din marginea monedei ies raze lungi, șansele scad. Nu apăsa pe sticlă și nu trece unghia prin crater, pentru că împingi murdăria mai adânc.'],
            ['Drumul Expres și DN65', 'Între Craiova, Slatina și Pitești se circulă acum mai repede, iar impacturile sunt mai puternice. O urmă adâncă, cu centru alb, trebuie văzută la atelier: din afară pare mică, dar stratul de sub ea poate fi crăpat pe o suprafață mai mare.'],
            ['Programează dimineața', 'Vara, rășina se comportă cel mai bine pe o sticlă aflată la temperatură normală. O mașină care a stat în soare trebuie întâi răcită la umbră. Dacă ai de ales, vino la prima oră. Economisești așteptarea și reduci riscul ca fisura să pornească în timpul lucrării.'],
        ],
        'faq' => [
            ['Se poate întinde fisura în timpul reparației?', 'Există un risc mic, mai ales la urmele vechi sau tensionate. Atelierul ți-l explică înainte să înceapă.'],
            ['Reparați și geamuri laterale?', 'Nu, geamurile laterale și lunetele sunt din sticlă securizată, care se înlocuiește, nu se repară.'],
        ],
    ],
    'buzau' => [
        'name' => 'Buzău', 'volume' => 170, 'primary' => 'reparații parbrize Buzău', 'secondary' => ['reparație parbriz Buzău', 'reparații parbriz Buzău'],
        'image' => 'curatare-parbriz-mecanic', 'image2' => 'ciobitura-parbriz-autoturism',
        'meta' => 'Reparații parbrize Buzău: lovit de o piatră pe E85? Trimite poza și află dacă se repară cu rășină, în cât timp și la ce atelier partener.',
        'intro' => 'Pe E85 trece jumătate din Moldova, iar parbrizele din Buzău o simt. Dacă ai o urmă proaspătă de piatră, trimite-ne poza înainte să ajungă apa în ea. Îți spunem dacă se repară și cum să o protejezi până atunci.',
        'sections' => [
            ['Primele zece minute după impact', 'Oprește în siguranță, fotografiază și acoperă urma cu bandă transparentă, nu cu bandă de hârtie sau plasturi. Notează ora și locul, dacă vrei să anunți asigurătorul. Apoi continuă fără viteze mari și fără aer rece sau fierbinte spre sticlă. Atât: restul e treaba atelierului.'],
            ['Lovit de un camion pe E85', 'Dacă piatra a căzut din încărcătură și ai numărul de înmatriculare sau o înregistrare de pe camera de bord, păstrează-le. Pentru pietrele ridicate de roți e mult mai greu de stabilit cine răspunde. În ambele cazuri, asigurătorul tău îți spune ce acte cere; noi îți putem da oferta scrisă.'],
            ['Dealurile Buzăului și drumurile cu piatră', 'Spre Nehoiu, Vulcanii Noroioși sau Bisoca sunt porțiuni pietruite unde ciobiturile vin de la mașina din față. Lasă-l pe celălalt să se depărteze până se așază praful. La întoarcere, spală parbrizul și caută urme noi pe jumătatea de jos, acolo unde ajung cele mai multe pietre.'],
        ],
        'faq' => [
            ['Plătește asigurarea reparația?', 'Prin CASCO, de multe ori da, după condițiile poliței. RCA nu acoperă propria ta mașină. Verifică întâi cu asigurătorul.'],
            ['Pot veni din Râmnicu Sărat?', 'Da, trimite cererea cu localitatea ta și îți spunem care atelier partener e disponibil.'],
        ],
    ],
    'oradea' => [
        'name' => 'Oradea', 'volume' => 170, 'primary' => 'reparații parbrize Oradea', 'secondary' => ['reparație parbriz Oradea', 'reparații parbriz Oradea'],
        'image' => 'parbriz-picaturi-ploaie-prim-plan', 'image2' => 'kit-reparatie-parbriz-aplicator',
        'meta' => 'Reparații parbrize Oradea: înainte de un drum în Ungaria, verifică ciobitura. Trimite fotografia și află dacă se repară sau se schimbă.',
        'intro' => 'Din Oradea ajungi în câteva minute la graniță, iar un parbriz fisurat nu e tovarășul potrivit pentru un drum lung prin Europa. Trimite fotografia cu urma și data plecării. Îți spunem dacă o reparație te acoperă sau ai nevoie de sticlă nouă.',
        'sections' => [
            ['Înainte de un drum în străinătate', 'Fiecare țară are propriile reguli pentru parbrize deteriorate, iar un polițist poate judeca altfel aceeași fisură. O urmă reparată și aflată în afara câmpului șoferului ridică mai puține întrebări. Lasă-ți măcar o săptămână înainte de plecare, ca să ai timp și de înlocuire, dacă e nevoie.'],
            ['Pe drumul spre Cluj', 'Pe DN1, până la Bucea, se merge în coloană după camioane. Impacturile sunt dese, dar moderate. Ce strică socoteala e amânarea: după câteva drumuri cu vibrații și gropi, o stea mică primește o rază lungă, iar din acel moment discutăm despre parbriz nou.'],
            ['Cum recunoști o reparație bună', 'Suprafața e netedă sub deget, ștergătorul trece fără zgomot, iar urma nu are bule de aer. Dacă vezi un punct argintiu în centru, rășina nu a pătruns peste tot. Cere atelierului să verifice pe loc; după câteva zile, corectura e mai greu de făcut.'],
        ],
        'faq' => [
            ['Plec mâine din țară. Ce fac?', 'Acoperă urma, trimite fotografia și spune-ne ora plecării. Dacă nu se găsește loc, îți spunem ce riști și cum conduci prudent.'],
            ['Cât durează reparația?', 'De regulă sub o oră pentru o singură urmă. Pentru mai multe, atelierul îți spune timpul la programare.'],
        ],
    ],
    'bacau' => [
        'name' => 'Bacău', 'volume' => 140, 'primary' => 'reparații parbrize Bacău', 'secondary' => ['reparație parbriz Bacău', 'reparații parbriz Bacău'],
        'image' => 'mecanic-baza-parbriz', 'image2' => 'fisura-stea-sticla',
        'meta' => 'Reparații parbrize Bacău: trimite poza ciobiturii și află în ce condiții se repară, cât rezistă și când trebuie înlocuit parbrizul.',
        'intro' => 'Cât ține o reparație de parbriz? Dacă e făcută la timp și corect, poate ține ani buni. Trimite din Bacău o fotografie cu ciobitura și îți spunem dacă îndeplinește condițiile sau dacă ai arunca banii.',
        'sections' => [
            ['Condițiile pentru o reparație care ține', 'Urma să fie mică, proaspătă, uscată, la distanță de margine și să afecteze doar stratul exterior. Dacă lipsește una, atelierul poate încerca, dar cu rezerve. Dacă lipsesc două, mai bine pui banii deoparte pentru o sticlă nouă. Îți spunem direct în care situație ești.'],
            ['Centura Bacăului și drumurile spre munte', 'Centura a scos o parte din camioane din oraș, dar pe ea se circulă repede. Spre Comănești și Moinești, în schimb, ai curbe și asfalt peticit. Dacă faci ambele trasee, controlează parbrizul săptămânal. Durează cât alimentezi și îți arată urmele înainte să devină fisuri.'],
            ['Garanția și ce întrebi atelierul', 'Întreabă ce se întâmplă dacă fisura avansează după reparație. Unele ateliere scad prețul reparației din cel al parbrizului nou, altele nu. Întreabă și ce rășină folosesc și dacă șlefuiesc la final. Răspunsurile clare sunt un semn bun, și e bine să le ai înainte de programare.'],
        ],
        'faq' => [
            ['Se poate repara de două ori același loc?', 'Rar. Rășina întărită nu se mai scoate complet, deci a doua încercare e de obicei mai slabă decât prima.'],
            ['Ce fac dacă fisura a pornit din nou?', 'Trimite o fotografie nouă. În majoritatea cazurilor urmează înlocuirea, iar oferta o primești pentru sticla exactă.'],
        ],
    ],
    'pitesti' => [
        'name' => 'Pitești', 'volume' => 150, 'primary' => 'reparații parbrize Pitești', 'secondary' => ['reparație parbriz Pitești', 'reparații parbriz Pitești'],
        'image' => 'tehnician-evaluare-masina-atelier', 'image2' => 'reparatie-ciobitura-parbriz-aplicator',
        'meta' => 'Reparații parbrize Pitești: ciobitură de pe A1 sau de pe Valea Oltului? Evaluare din fotografie și ofertă înainte să lași mașina.',
        'intro' => 'Pentru piteștenii care fac naveta pe A1, ciobitura din parbriz e doar o chestiune de timp. Când apare, trimite o fotografie. Îți spunem dacă se repară, cât de repede trebuie să acționezi și cine o poate face în zonă.',
        'sections' => [
            ['Naveta la București și impactul de pe A1', 'La viteză constantă, mult timp în spatele acelorași camioane, crește și numărul de lovituri. Schimbă banda când vezi pietriș pe platformă și evită să rămâi exact în urma roților duble. Dacă ai fost lovit, reparația făcută în aceeași săptămână îți păstrează parbrizul original.'],
            ['Mașini de firmă: o ciobitură pe lună', 'La o flotă, reparațiile făcute imediat costă mai puțin decât parbrizele schimbate la grămadă înainte de ITP. Cere șoferilor să trimită poza în ziua impactului. Noi putem prelua mai multe cereri deodată și le grupăm pe atelier și pe zi, ca mașinile să stea puțin.'],
            ['Dacie simplă sau model cu dotări', 'La modelele fără senzori, diferența dintre reparație și parbriz nou poate fi mai mică decât te aștepți. Cere ambele prețuri. La cele cu cameră sau încălzire, reparația câștigă aproape mereu, dacă urma permite. Seria de șasiu ne ajută să le comparăm corect.'],
        ],
        'faq' => [
            ['Lucrați cu firme din Pitești?', 'Da. Trimite lista mașinilor și fotografiile, iar oferta vine centralizat. Vezi și pagina pentru flote.'],
            ['Merită reparat la o Dacia Logan?', 'Dacă urma e mică, de obicei da. Dacă ai mai multe, compară cu prețul unei sticle noi înainte să decizi.'],
        ],
    ],
    'arad' => [
        'name' => 'Arad', 'volume' => 140, 'primary' => 'reparații parbrize Arad', 'secondary' => ['reparație parbriz Arad', 'reparații parbriz Arad'],
        'image' => 'fisura-parbriz-in-trafic', 'image2' => 'autostrada-dealuri-parbriz',
        'meta' => 'Reparații parbrize Arad: urmă de piatră după un drum lung? Trimite fotografia și află dacă se repară în trecere sau cere parbriz nou.',
        'intro' => 'Aradul e prima oprire în țară pentru mulți care vin dinspre Nădlac. Dacă ai adus din drum și o ciobitură, trimite fotografia. O reparație scurtă aici poate salva restul călătoriei, iar dacă nu e posibilă, afli înainte să te abați din drum.',
        'sections' => [
            ['După o mie de kilometri de autostradă', 'Un drum din Germania sau Italia înseamnă ore întregi la viteză mare și multe insecte pe sticlă. Sub ele se ascund ușor urmele de piatră. Spală parbrizul la prima oprire lungă și verifică-l cu lumina din lateral. Ce găsești atunci e încă proaspăt și, de multe ori, reparabil.'],
            ['Mașini abia cumpărate din vest', 'Dacă ai adus o mașină din afară, uită-te la parbriz înainte de înmatriculare. Unele au urme reparate vizibil sau sticlă schimbată cu una mai simplă. O ciobitură mică se poate rezolva repede; o fisură lungă îți poate complica inspecția tehnică.'],
            ['Vremea din câmpie', 'La Arad, vara e fierbinte și iarna bate vântul. Pentru reparație, ideal e un spațiu închis, unde rășina nu se încălzește prea tare și praful nu intră în urmă. La adresă se poate lucra în zilele liniștite, la umbră. Spune-ne ce condiții ai.'],
        ],
        'faq' => [
            ['Sunt în tranzit prin Arad. Mă puteți programa azi?', 'Încercăm, dar nu putem promite. Trimite fotografia și ora la care ajungi, iar noi verificăm atelierele.'],
            ['O urmă reparată în străinătate se poate reface?', 'De obicei nu. Dacă se întinde sau te deranjează la condus, soluția e parbrizul nou.'],
        ],
    ],
    'baia-mare' => [
        'name' => 'Baia Mare', 'volume' => 140, 'primary' => 'reparații parbrize Baia Mare', 'secondary' => ['reparație parbriz Baia Mare', 'reparații parbriz Baia Mare'],
        'image' => 'atelier-vazut-prin-parbriz', 'image2' => 'parbriz-inghetat-dimineata',
        'meta' => 'Reparații parbrize Baia Mare: ciobitură înainte de iarnă? Trimite poza și află dacă se repară, la ce atelier și cum o protejezi până atunci.',
        'intro' => 'Între ploile de toamnă și gerul din Maramureș ai o fereastră scurtă în care o ciobitură se repară ușor. Trimite din Baia Mare o fotografie cu urma. Îți spunem dacă ești încă în timp și ce faci până la programare.',
        'sections' => [
            ['Oraș ploios, urmă udă', 'În Baia Mare plouă mult, iar o ciobitură neacoperită e udă aproape tot timpul. Atelierul o poate usca, dar dacă apa a intrat între straturi, sticla capătă o pată lăptoasă în jurul urmei. Pata nu se scoate. Banda transparentă pusă din prima zi nu costă aproape nimic și o previne.'],
            ['Spre Sighet, Borșa sau Cavnic', 'Drumurile de munte din județ adună pietre pe curbe, iar iarna, material antiderapant. După fiecare tură, controlează partea de jos a parbrizului. Dacă ai mai multe ciupituri fine, fără raze, nu trebuie reparate toate; îți spunem care contează și care e doar uzură.'],
            ['Dacă nu se poate repara', 'Trecem direct la varianta cu sticlă nouă, fără altă cerere. Avem deja datele mașinii, așa că verificăm codul parbrizului și îți trimitem oferta. Până la montaj condu fără trântit de uși: presiunea din habitaclu e suficientă ca o fisură lungă să mai avanseze.'],
        ],
        'faq' => [
            ['Ce bandă pun peste ciobitură?', 'Bandă adezivă transparentă, obișnuită, pe exterior și pe sticla uscată. Nu folosi superglue sau lac de unghii: împiedică reparația.'],
            ['Se repară ciupiturile foarte mici?', 'Cele fără fisuri pot fi doar supravegheate. Dacă apare o rază, trimite o fotografie.'],
        ],
    ],
    'galati' => [
        'name' => 'Galați', 'volume' => 140, 'primary' => 'reparații parbrize Galați', 'secondary' => ['reparație parbriz Galați', 'reparații parbriz Galați'],
        'image' => 'curatare-parbriz-dupa-montaj', 'image2' => 'ciobitura-parbriz-impact-piatra',
        'meta' => 'Reparații parbrize Galați: urma de piatră se poate opri înainte să devină fisură. Trimite poza și primești recomandarea și oferta.',
        'intro' => 'O ciobitură din Galați arată la fel ca una de oriunde, dar drumurile cu camioane spre port și combinat o pun repede la încercare. Trimite fotografia și îți spunem ce șanse are reparația, fără să te plimbăm între ateliere.',
        'sections' => [
            ['Vibrații, gropi și fisuri care pornesc singure', 'O urmă de piatră rezistă bine pe drum drept. Ce o deschide sunt loviturile repetate: gropi, șine, borduri urcate în grabă. Dacă traseul tău trece zilnic prin zone cu trafic greu, nu conta pe noroc. Programează reparația în săptămâna în care ai observat urma.'],
            ['Praf fin în ciobitură', 'În zonele industriale, praful e mai fin și intră adânc în crater. O urmă veche de câteva luni se repară mai puțin estetic decât una de câteva zile, chiar dacă are aceeași mărime. Nu încerca să o cureți cu acul sau cu aer comprimat; poți rupe marginile și o mărești.'],
            ['Reparație acum, parbriz la timpul lui', 'Dacă parbrizul are deja multe ciupituri și zgârieturi, o reparație îl ține în viață, dar nu îl face mai clar. Spune-ne cât mai vrei să păstrezi mașina. Pentru un an, reparația poate fi suficientă; pentru mai mult, îți arătăm și costul unei sticle noi, ca să compari.'],
        ],
        'faq' => [
            ['Am curățat ciobitura cu apă. Am stricat ceva?', 'Nu, dar las-o să se usuce și acoper-o. Spune atelierului, ca să o usuce bine înainte de injectare.'],
            ['Reparați și pentru cei din Brăila?', 'Da, trimite cererea cu localitatea. Căutăm atelierul disponibil de partea ta de Dunăre.'],
        ],
    ],
];
