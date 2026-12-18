<?php

/*
 * Orașe noi, etapa 3 (18.12.2026). Volume DataForSEO (Google Ads, România, 18.12.2026), însumate pe
 * „parbrize / parbriz / reparații parbrize + oraș” (inclusiv formele scurte: „mures”, „severin”, „valcea”, „tg jiu”).
 * Toate pornesc cu acoperire „la cerere”: pagina nu promite montaj, ci confirmarea disponibilității unui atelier partener.
 * `primary` = forma cu cel mai mare volum; `image` = fotografie proprie, ca paginile noi să nu repete hero-urile existente.
 * `now` = publicat imediat (volumele cele mai mari); restul intră în coada de publicare zilnică.
 */

return [
    [
        'slug' => 'targu-mures', 'name' => 'Târgu Mureș', 'county' => 'Mureș', 'region' => 'transilvania', 'volume' => 740, 'sort' => 40, 'now' => true,
        'primary' => 'parbrize mures', 'secondary' => ['parbriz mures', 'parbrize tg mures', 'parbrize targu mures', 'reparatii parbrize targu mures'],
        'image' => 'parbriz-autostrada-amurg',
        'intro' => 'Ai nevoie de parbriz nou în Târgu Mureș? Trimite marca, modelul și anul mașinii, iar noi verificăm ce variantă de sticlă se potrivește — cu senzor, cameră sau încălzire — și trimitem cererea unui atelier partener verificat din zonă. Disponibilitatea ți-o confirmăm înainte de orice programare.',
        'areas' => ['Centru', 'Tudor Vladimirescu', 'Dâmbu Pietros', 'Unirii', 'Cornișa', 'Livezeni', 'Sângeorgiu de Mureș', 'Reghin'],
        'sections' => [
            ['Autostrada și drumurile spre Reghin și Sighișoara', 'Mulți șoferi din Mureș fac zilnic drumul pe autostradă spre Cluj sau pe DN15 spre Reghin și pe E60 spre Sighișoara. La viteză, o pietricică ridicată de un camion lasă un impact cu centru adânc. Lipește o bandă transparentă peste el, evită spălătoria cu jet puternic și cere evaluarea cât e mic: o ciobitură proaspătă, departe de margine, se poate repara de multe ori fără să schimbi parbrizul.'],
            ['Ierni reci în Valea Mureșului', 'Diminețile cu ger și ceață din Valea Mureșului înseamnă parbriz înghețat și tentația de a-l dezgheța repede. Apa caldă și aerul fierbinte direct pe sticlă transformă o ciobitură veche în fisură. Pornește ventilația pe treaptă mică, folosește un răzuitor din plastic și, dacă fisura a pornit deja, programează montajul într-un spațiu acoperit, unde adezivul se întărește corect.'],
            ['Ce ne trimiți pentru o ofertă corectă', 'Seria de șasiu (VIN) din talon și o fotografie cu zona din spatele oglinzii retrovizoare. Așa vedem dacă ai senzor de ploaie, cameră pentru menținerea benzii sau parbriz încălzit — dotări care schimbă codul sticlei și prețul. Dacă mașina are cameră, oferta îți arată separat și calibrarea, ca să știi exact ce plătești.'],
        ],
        'faq' => [
            ['Se poate face montajul și în Reghin sau Sângeorgiu de Mureș?', 'Scrie localitatea în cerere. Îți confirmăm disponibilitatea unui atelier partener din zonă odată cu oferta, înainte de orice angajament.'],
            ['Am doar o ciobitură. Trebuie schimbat tot parbrizul?', 'Nu neapărat. Dacă impactul e mai mic decât o monedă, recent și nu e în câmpul vizual al șoferului, de multe ori se poate repara. Trimite o fotografie de aproape și îți spunem ce variantă are sens.'],
        ],
    ],
    [
        'slug' => 'drobeta-turnu-severin', 'name' => 'Drobeta-Turnu Severin', 'county' => 'Mehedinți', 'region' => 'oltenia', 'volume' => 610, 'sort' => 41, 'now' => true,
        'primary' => 'parbrize severin', 'secondary' => ['parbriz severin', 'parbrize drobeta turnu severin', 'parbriz drobeta turnu severin', 'reparatii parbrize severin'],
        'image' => 'vedere-prin-parbriz-drum-national',
        'intro' => 'Parbrize în Drobeta-Turnu Severin: ne spui mașina și ce s-a întâmplat cu geamul, iar noi identificăm sticla potrivită și trimitem cererea unui atelier partener verificat din zonă. Îți confirmăm disponibilitatea și prețul înainte să programezi ceva.',
        'areas' => ['Centru', 'Crihala', 'Schela', 'Gura Văii', 'Banovița', 'Orșova', 'Strehaia'],
        'sections' => [
            ['DN6 și Clisura Dunării', 'Pe E70, spre Timișoara sau spre Craiova, și pe drumul de-a lungul Dunării, spre Orșova și Porțile de Fier, traficul de camioane și versanții stâncoși aduc des pietriș pe carosabil. După un drum lung, verifică parbrizul cu lumina din spate: un impact descoperit în aceeași zi are cele mai mari șanse să fie reparat, fără o sticlă nouă.'],
            ['Veri fierbinți lângă Dunăre', 'Vara, mașinile parcate în soare se încing, iar sticla se dilată. Dacă ai o ciobitură, aerul condiționat pornit la maximum, cu jetul spre parbriz, o poate transforma brusc în fisură. Răcește habitaclul treptat, parchează la umbră și nu amâna evaluarea: o fisură care a ajuns în câmpul vizual al șoferului înseamnă înlocuire și poate fi o problemă la ITP.'],
            ['Montaj la atelier sau la adresă', 'Montajul se poate face în atelier sau, unde condițiile permit, la adresa ta — pe un loc plan, cu spațiu pentru deschiderea ușilor și pe vreme bună. Spune-ne în cerere unde stă mașina și dacă ai cameră pe parbriz: la modelele cu sisteme de asistență, calibrarea se face de regulă în atelier.'],
        ],
        'faq' => [
            ['Faceți și în Orșova sau Strehaia?', 'Trimite localitatea în cerere. Disponibilitatea unui atelier partener din zonă se confirmă odată cu oferta.'],
            ['Cât stă mașina după schimbarea parbrizului?', 'De regulă câteva ore, în funcție de adeziv și de temperatură. Timpul exact îl afli din ofertă și la predare.'],
        ],
    ],
    [
        'slug' => 'targoviste', 'name' => 'Târgoviște', 'county' => 'Dâmbovița', 'region' => 'muntenia', 'volume' => 510, 'sort' => 42, 'now' => true,
        'primary' => 'parbrize targoviste', 'secondary' => ['parbriz targoviste', 'reparatii parbrize targoviste', 'inlocuire parbriz targoviste'],
        'image' => 'tehnician-evaluare-masina-atelier',
        'intro' => 'Cauți parbriz în Târgoviște? Trimite marca, modelul, anul și, dacă îl ai la îndemână, seria de șasiu. Îți spunem ce variantă de sticlă îți trebuie și trimitem cererea unui atelier partener verificat din Dâmbovița. Disponibilitatea o confirmăm înainte de programare.',
        'areas' => ['Centru', 'Micro 6', 'Micro 11', 'Priseaca', 'Matei Voievod', 'Găești', 'Pucioasa', 'Moreni'],
        'sections' => [
            ['Navetiști spre București și Ploiești', 'Mulți târgovișteni fac zilnic drumul pe DN71 spre București sau pe DN72 spre Ploiești, cu mult trafic greu. Un impact apărut pe drum nu înseamnă automat parbriz nou: dacă e mic și recent, de multe ori se repară în mai puțin de o oră. Lipește o bandă transparentă peste el până la evaluare, ca să nu intre apă și murdărie.'],
            ['Drumurile spre munte', 'Weekendurile pe Valea Ialomiței, spre Pucioasa, Moroeni și mai sus spre munte, înseamnă iarna material antiderapant pe carosabil și diferențe mari de temperatură. Nu folosi răzuitoare metalice pe gheață și nu turna apă caldă pe sticlă; dacă ai o ciobitură înainte de drum, rezolv-o înainte de ger.'],
            ['Cum îți pregătești mașina', 'Înainte de montaj, scoate camera de bord sau suportul de telefon de pe parbriz și spune-ne dacă ai rovinieta electronică, un tag sau abțibilduri lipite pe sticlă. După montaj, lasă geamurile întredeschise câteva ore și evită să trântești ușile, ca adezivul proaspăt să nu fie solicitat.'],
        ],
        'faq' => [
            ['Se poate face montajul în Găești sau Moreni?', 'Scrie localitatea în cerere; îți confirmăm disponibilitatea unui atelier partener din zonă odată cu oferta.'],
            ['Trebuie să știu ce parbriz am?', 'Nu. Seria de șasiu și o fotografie cu zona oglinzii retrovizoare ne ajung ca să identificăm varianta corectă.'],
        ],
    ],
    [
        'slug' => 'piatra-neamt', 'name' => 'Piatra Neamț', 'county' => 'Neamț', 'region' => 'moldova', 'volume' => 450, 'sort' => 43, 'now' => true,
        'primary' => 'parbrize piatra neamt', 'secondary' => ['parbriz piatra neamt', 'reparatii parbrize piatra neamt', 'inlocuire parbriz piatra neamt'],
        'image' => 'condus-iarna-drum-zapada',
        'intro' => 'Înlocuire parbriz în Piatra Neamț: trimite datele mașinii și o fotografie cu geamul, iar noi verificăm sticla potrivită și trimitem cererea unui atelier partener verificat din zonă. Îți confirmăm disponibilitatea înainte de orice angajament.',
        'areas' => ['Centru', 'Dărmănești', 'Precista', 'Mărăței', 'Ciritei', 'Văleni', 'Speranța', 'Bicaz'],
        'sections' => [
            ['Drumuri de munte spre Bicaz și Ceahlău', 'Spre Lacul Izvorul Muntelui, Cheile Bicazului sau Durău, drumurile au serpentine, versanți stâncoși și, iarna, mult material antiderapant. Pietrele mici lovesc parbrizul mai ales când urmezi o altă mașină prea aproape. Păstrează distanța, iar dacă apare un impact, verifică-l în aceeași zi: o ciobitură tratată repede poate fi reparată.'],
            ['Gerul din depresiune', 'Piatra Neamț are dimineți reci, iar diferența dintre aerul cald din habitaclu și sticla înghețată pune presiune pe orice ciobitură. Încălzește treptat mașina, folosește spray de degivrare și evită apa caldă. Dacă fisura a pornit, montajul se face de preferință într-un spațiu acoperit.'],
            ['Spune-ne dotările mașinii', 'Senzorul de ploaie, camera pentru menținerea benzii, încălzirea parbrizului sau banda colorată din partea de sus schimbă codul sticlei. Cu seria de șasiu și o fotografie cu zona oglinzii, îți dăm oferta pe varianta corectă din prima, fără drumuri în plus.'],
        ],
        'faq' => [
            ['Faceți montaj și în Bicaz sau Roznov?', 'Scrie localitatea în cerere. Disponibilitatea se confirmă în funcție de atelierul partener din zonă.'],
            ['Se poate schimba parbrizul iarna?', 'Da, într-un spațiu acoperit, unde adezivul se poate întări la temperatura potrivită.'],
        ],
    ],
    [
        'slug' => 'turda', 'name' => 'Turda', 'county' => 'Cluj', 'region' => 'transilvania', 'volume' => 380, 'sort' => 44,
        'primary' => 'parbrize turda', 'secondary' => ['parbriz turda', 'reparatii parbrize turda', 'parbrize campia turzii'],
        'image' => 'parbriz-ploaie-trafic-oras',
        'intro' => 'Parbrize în Turda și Câmpia Turzii: ne trimiți marca, modelul și anul mașinii, iar noi îți spunem ce variantă de sticlă se potrivește și trimitem cererea unui atelier partener verificat din zonă. Îți confirmăm disponibilitatea înainte de programare.',
        'areas' => ['Centru', 'Turda Nouă', 'Oprișani', 'Poiana', 'Câmpia Turzii', 'Mihai Viteazu'],
        'sections' => [
            ['Nod de autostrăzi', 'Turda e la intersecția autostrăzilor spre Cluj, Sebeș și Târgu Mureș, iar mulți șoferi rulează zilnic la viteză mare, în spatele camioanelor. Un impact de piatră pe autostradă are de obicei un centru adânc și fisuri scurte în jur. Dacă e mic și departe de margine, se poate repara; dacă a pornit o fisură lungă, înlocuirea e varianta sigură.'],
            ['Șantiere și praf', 'Lucrările de drum din jurul orașului lasă praf și pietriș pe carosabil. Ștergătoarele pornite pe parbrizul prăfuit fac zgârieturi fine care se văd noaptea, în lumina farurilor. Folosește lichid de parbriz din belșug și schimbă lamelele cel puțin o dată pe an.'],
            ['Turda sau Cluj-Napoca?', 'Dacă lucrezi în Cluj, poți alege locul de montaj care îți convine — lângă casă sau lângă birou. Spune-ne în cerere unde stă mașina ziua, iar disponibilitatea o confirmăm odată cu oferta.'],
        ],
        'faq' => [
            ['Faceți și în Câmpia Turzii?', 'Scrie localitatea în cerere; disponibilitatea se confirmă odată cu oferta.'],
            ['Mașina mea are cameră pe parbriz. Contează?', 'Da: parbrizul nou trebuie să aibă suportul potrivit, iar după montaj camera se calibrează. Oferta îți arată separat calibrarea.'],
        ],
    ],
    [
        'slug' => 'alexandria', 'name' => 'Alexandria', 'county' => 'Teleorman', 'region' => 'muntenia', 'volume' => 310, 'sort' => 45,
        'primary' => 'parbrize alexandria', 'secondary' => ['parbriz alexandria', 'reparatii parbrize alexandria', 'parbrize teleorman'],
        'image' => 'soare-in-parbriz-apus',
        'intro' => 'Ai nevoie de parbriz nou în Alexandria sau în Teleorman? Trimite datele mașinii și o fotografie cu geamul. Verificăm varianta corectă de sticlă și trimitem cererea unui atelier partener verificat; disponibilitatea în zona ta o confirmăm înainte de programare.',
        'areas' => ['Centru', 'Alexandria Nord', 'Roșiorii de Vede', 'Turnu Măgurele', 'Videle', 'Zimnicea'],
        'sections' => [
            ['Drumuri lungi prin câmpie', 'Pe DN6, spre București sau Craiova, și pe drumurile județene spre Turnu Măgurele sau Zimnicea, distanțele sunt mari, iar utilajele agricole lasă pământ și pietriș pe carosabil. Păstrează distanța față de tractoare și camioane și verifică parbrizul după fiecare drum lung.'],
            ['Vara pe câmpia Teleormanului', 'Căldura mare din sezonul cald încinge sticla, iar o ciobitură veche poate „pleca” în fisură când pornești brusc aerul condiționat. Un parasolar și o răcire treptată a habitaclului ajută. Dacă fisura a ajuns în dreptul șoferului, înlocuirea e soluția sigură, inclusiv pentru ITP.'],
            ['O singură discuție pentru ofertă', 'Ca să nu faci drumuri inutile, trimite din prima seria de șasiu și o fotografie cu zona oglinzii retrovizoare. Așa știm dacă ai senzor de ploaie, cameră sau parbriz încălzit, iar oferta vine pe varianta corectă.'],
        ],
        'faq' => [
            ['Faceți montaj și în Roșiorii de Vede sau Turnu Măgurele?', 'Scrie localitatea în cerere. Îți confirmăm disponibilitatea unui atelier partener din zonă odată cu oferta.'],
            ['Pot conduce cu parbrizul fisurat până la montaj?', 'Dacă fisura nu e în câmpul vizual și sticla e stabilă, de obicei da, cu prudență. O fisură în dreptul șoferului sau un parbriz înfundat înseamnă că trebuie înlocuit cât mai repede.'],
        ],
    ],
    [
        'slug' => 'ramnicu-valcea', 'name' => 'Râmnicu Vâlcea', 'county' => 'Vâlcea', 'region' => 'oltenia', 'volume' => 280, 'sort' => 46,
        'primary' => 'parbrize valcea', 'secondary' => ['parbrize ramnicu valcea', 'reparatii parbrize valcea', 'parbriz ramnicu valcea'],
        'image' => 'fisura-stea-sticla',
        'intro' => 'Parbrize în Râmnicu Vâlcea: trimite marca, modelul și anul mașinii, iar noi identificăm sticla potrivită și trimitem cererea unui atelier partener verificat din zonă. Îți confirmăm disponibilitatea și prețul înainte de programare.',
        'areas' => ['Centru', 'Ostroveni', 'Nord', 'Traian', 'Petrișor', 'Călimănești', 'Băbeni', 'Drăgășani'],
        'sections' => [
            ['Valea Oltului', 'Pe DN7, pe Valea Oltului, traficul greu e intens, iar versanții aduc uneori pietre pe carosabil. La un parbriz lovit pe acest drum, impactul are de multe ori o formă de stea, cu fisuri scurte. Lipește o bandă transparentă peste el și cere evaluarea cât încă e mic: reparația e posibilă doar până nu pornește o fisură lungă.'],
            ['Drumuri spre stațiuni', 'Spre Băile Olănești, Călimănești sau Vidra, drumurile urcă, iar iarna diferențele de temperatură sunt mari. Încălzește treptat parbrizul dimineața și nu folosi răzuitoare metalice: zgârieturile rămân și se văd în lumina farurilor.'],
            ['Cameră, senzor sau încălzire', 'Dacă mașina ta are cameră pentru menținerea benzii, senzor de ploaie sau parbriz încălzit, varianta de sticlă e alta decât la versiunea de bază. Trimite seria de șasiu și primești oferta pe varianta corectă, cu eventuala calibrare trecută separat.'],
        ],
        'faq' => [
            ['Faceți și în Drăgășani sau Călimănești?', 'Scrie localitatea în cerere; disponibilitatea se confirmă odată cu oferta.'],
            ['Cât durează montajul?', 'Montajul propriu-zis durează de regulă una-două ore, plus timpul de întărire a adezivului, pe care îl afli din ofertă.'],
        ],
    ],
    [
        'slug' => 'targu-jiu', 'name' => 'Târgu Jiu', 'county' => 'Gorj', 'region' => 'oltenia', 'volume' => 280, 'sort' => 47,
        'primary' => 'parbrize tg jiu', 'secondary' => ['parbrize targu jiu', 'parbriz targu jiu', 'reparatii parbrize tg jiu'],
        'image' => 'masina-pe-elevator-atelier',
        'intro' => 'Înlocuire parbriz în Târgu Jiu: ne spui mașina și ce s-a întâmplat cu geamul, iar noi verificăm ce sticlă se potrivește și trimitem cererea unui atelier partener verificat din Gorj. Disponibilitatea ți-o confirmăm înainte de orice programare.',
        'areas' => ['Centru', '9 Mai', 'Debarcader', 'Victoria', 'Bârsești', 'Rovinari', 'Motru', 'Bumbești-Jiu'],
        'sections' => [
            ['Defileul Jiului și Transalpina', 'Pe drumul prin Defileul Jiului, spre Petroșani, și pe Transalpina, spre Rânca, serpentinele și versanții aduc pietre pe carosabil, iar iarna se împrăștie mult material antiderapant. Un impact în parbriz descoperit devreme se poate repara de multe ori; nu-l lăsa „până la primăvară”.'],
            ['Trafic greu în zona minieră', 'În jurul Rovinariului și Motrului circulă multe camioane și utilaje, care lasă praf și pietriș pe drum. Folosește lichid de parbriz din belșug, schimbă lamelele uzate și verifică sticla după fiecare drum prin zonă.'],
            ['Pregătirea pentru montaj', 'Scoate din spatele oglinzii camera de bord sau suportul de telefon și spune-ne dacă ai abțibilduri ori tag-uri lipite pe parbriz. După montaj, lasă geamurile întredeschise câteva ore, ca presiunea din habitaclu să nu împingă parbrizul proaspăt lipit.'],
        ],
        'faq' => [
            ['Faceți montaj și în Rovinari sau Motru?', 'Scrie localitatea în cerere. Îți confirmăm disponibilitatea unui atelier partener din zonă odată cu oferta.'],
            ['Pot cere doar reparația unei ciobituri?', 'Da. Trimite o fotografie de aproape, cu o monedă lângă impact pentru scară, și îți spunem dacă reparația e realistă.'],
        ],
    ],
    [
        'slug' => 'deva', 'name' => 'Deva', 'county' => 'Hunedoara', 'region' => 'transilvania', 'volume' => 270, 'sort' => 48,
        'primary' => 'parbrize deva', 'secondary' => ['parbriz deva', 'reparatii parbrize deva', 'parbrize hunedoara'],
        'image' => 'parbriz-inghetat-dimineata',
        'intro' => 'Parbrize în Deva și în județul Hunedoara: trimite datele mașinii, iar noi îți spunem ce variantă de sticlă se potrivește și trimitem cererea unui atelier partener verificat. Îți confirmăm disponibilitatea în zona ta înainte de programare.',
        'areas' => ['Centru', 'Dacia', 'Micro 15', 'Zona Gojdu', 'Simeria', 'Hunedoara', 'Orăștie', 'Brad'],
        'sections' => [
            ['Autostrada A1 și DN7', 'Deva e legată prin A1 de Timișoara și de Sebeș, iar pe DN7 circulă mult trafic greu. La viteze mari, o pietricică lasă un impact pe care e bine să-l acoperi cu bandă transparentă până la evaluare. Dacă e mic și departe de marginea parbrizului, se poate repara.'],
            ['Dimineți reci pe Valea Mureșului', 'Iarna, ceața și bruma de pe Valea Mureșului îngheață parbrizul peste noapte. Nu turna apă caldă pe el și nu porni ștergătoarele pe gheață; o husă de parbriz pusă seara te scutește de răzuit și de riscul de a extinde o ciobitură.'],
            ['Deva, Hunedoara sau Simeria', 'Spune-ne în cerere localitatea și unde stă mașina ziua. Montajul se poate face în atelier sau, când condițiile permit, la adresă, iar disponibilitatea o confirmăm odată cu oferta.'],
        ],
        'faq' => [
            ['Faceți și în Hunedoara sau Orăștie?', 'Scrie localitatea în cerere; disponibilitatea unui atelier partener din zonă se confirmă odată cu oferta.'],
            ['Ce acte îmi trebuie pentru ofertă?', 'Doar talonul, pentru seria de șasiu. Pentru o daună pe CASCO, ne spui asigurătorul și te ghidăm cu pașii.'],
        ],
    ],
    [
        'slug' => 'calarasi', 'name' => 'Călărași', 'county' => 'Călărași', 'region' => 'muntenia', 'volume' => 250, 'sort' => 49,
        'primary' => 'parbrize calarasi', 'secondary' => ['parbriz calarasi', 'reparatii parbrize calarasi', 'parbrize oltenita'],
        'image' => 'parbriz-picaturi-ploaie-prim-plan',
        'intro' => 'Cauți parbriz în Călărași? Trimite marca, modelul și anul mașinii, iar noi verificăm sticla potrivită și trimitem cererea unui atelier partener verificat. Disponibilitatea în zona ta ți-o confirmăm înainte de orice angajament.',
        'areas' => ['Centru', 'Mircea Vodă', 'Oltenița', 'Lehliu-Gară', 'Budești', 'Fundulea'],
        'sections' => [
            ['Drumuri agricole și camioane', 'În Bărăgan, drumurile dintre câmpuri sunt pline de utilaje agricole și de camioane cu cereale, mai ales vara și toamna. Pământul și pietrișul ridicate de roți lovesc parbrizul. Păstrează distanța și verifică sticla după fiecare drum; un impact mic, tratat repede, se poate repara.'],
            ['Vânt și praf în Bărăgan', 'Vântul ridică praful pe parbriz, iar ștergătoarele pornite pe sticla uscată lasă zgârieturi fine. Folosește lichid de parbriz înainte de ștergătoare și înlocuiește lamelele când lasă dâre. Dacă zgârieturile sunt adânci și deranjează noaptea, îți spunem sincer dacă are sens un parbriz nou.'],
            ['Spre București sau spre Ostrov', 'Mulți șoferi fac drumul spre București sau trec cu bacul spre Ostrov. Poți alege locul de montaj care îți convine, iar dacă ai cameră pe parbriz, spune-ne de la început, ca oferta să includă și calibrarea.'],
        ],
        'faq' => [
            ['Faceți montaj și în Oltenița?', 'Scrie localitatea în cerere; disponibilitatea se confirmă odată cu oferta.'],
            ['Cât costă un parbriz nou?', 'Depinde de model și de dotări (senzor, cameră, încălzire). Nu dăm prețuri „la ghici”: după seria de șasiu primești oferta pe varianta corectă.'],
        ],
    ],
    [
        'slug' => 'giurgiu', 'name' => 'Giurgiu', 'county' => 'Giurgiu', 'region' => 'muntenia', 'volume' => 250, 'sort' => 50,
        'primary' => 'parbrize giurgiu', 'secondary' => ['parbriz giurgiu', 'reparatii parbrize giurgiu', 'inlocuire parbriz giurgiu'],
        'image' => 'parbriz-ploaie-noaptea',
        'intro' => 'Înlocuire parbriz în Giurgiu: trimite datele mașinii și o fotografie cu geamul, iar noi identificăm sticla potrivită și trimitem cererea unui atelier partener verificat. Îți confirmăm disponibilitatea în zona ta înainte de programare.',
        'areas' => ['Centru', 'Tineretului', 'Smârda', 'Bolintin-Vale', 'Mihăilești', 'Călugăreni'],
        'sections' => [
            ['Trafic greu spre vamă', 'Spre Podul Prieteniei și vama cu Bulgaria circulă zilnic multe camioane, iar pe DN5 spre București traficul e aglomerat. Pietrișul ridicat de roțile camioanelor e cea mai frecventă cauză a impacturilor în parbriz. Dacă apare unul, acoperă-l cu bandă transparentă și cere evaluarea cât e mic.'],
            ['Navetiști spre București', 'Mulți șoferi din Giurgiu lucrează în București. Montajul se poate programa în atelier sau la adresă, unde condițiile permit — spune-ne în cerere unde stă mașina ziua și găsim varianta cea mai comodă.'],
            ['Parbrizul și ITP-ul', 'O fisură sau un impact în câmpul vizual al șoferului poate fi motiv de respingere la ITP. Dacă ai inspecția aproape, trimite o fotografie: îți spunem dacă ajunge o reparație sau dacă e nevoie de parbriz nou.'],
        ],
        'faq' => [
            ['Faceți și în Bolintin-Vale sau Mihăilești?', 'Scrie localitatea în cerere; disponibilitatea se confirmă odată cu oferta.'],
            ['Pot face montajul la birou, în București?', 'Da, dacă locul permite un montaj corect. Precizează adresa în cerere și îți confirmăm varianta.'],
        ],
    ],
    [
        'slug' => 'radauti', 'name' => 'Rădăuți', 'county' => 'Suceava', 'region' => 'moldova', 'volume' => 250, 'sort' => 51,
        'primary' => 'parbrize radauti', 'secondary' => ['parbriz radauti', 'reparatii parbrize radauti', 'parbrize siret'],
        'image' => 'razuire-gheata-parbriz',
        'intro' => 'Parbrize în Rădăuți și în nordul Bucovinei: ne trimiți marca, modelul și anul mașinii, iar noi îți spunem ce sticlă se potrivește și trimitem cererea unui atelier partener verificat. Disponibilitatea ți-o confirmăm înainte de programare.',
        'areas' => ['Centru', 'Gălănești', 'Siret', 'Vicovu de Sus', 'Marginea', 'Milișăuți'],
        'sections' => [
            ['Ierni lungi în Bucovina', 'Nordul județului Suceava are ierni lungi și geroase. Gheața răzuită în grabă și aerul fierbinte pornit direct pe parbriz sunt cauza multor fisuri. Răzuiește cu un răzuitor din plastic, fără presiune mare, și încălzește treptat habitaclul.'],
            ['Drumuri spre Putna, Sucevița și vama Siret', 'Drumurile turistice spre mănăstiri și cele spre vama Siret au trafic variat — de la autocare la camioane. Un impact de piatră se vede cel mai bine cu lumina din spate; verifică parbrizul după drumurile lungi.'],
            ['Mașini aduse din străinătate', 'Mulți șoferi din zonă au mașini cumpărate din alte țări, cu dotări diferite de versiunile vândute în România. Seria de șasiu ne arată varianta exactă din fabrică — încălzire, senzor, cameră sau sticlă acustică — ca să nu comanzi un parbriz care doar „pare la fel”.'],
        ],
        'faq' => [
            ['Faceți și în Siret sau Vicovu de Sus?', 'Scrie localitatea în cerere. Disponibilitatea unui atelier partener din zonă se confirmă odată cu oferta.'],
            ['Mașina e înmatriculată în altă țară. Contează?', 'Nu pentru ofertă: seria de șasiu ne arată dotările, indiferent de țara de înmatriculare.'],
        ],
    ],
    [
        'slug' => 'lugoj', 'name' => 'Lugoj', 'county' => 'Timiș', 'region' => 'banat-crisana', 'volume' => 240, 'sort' => 52,
        'primary' => 'parbrize lugoj', 'secondary' => ['parbriz lugoj', 'reparatii parbrize lugoj', 'inlocuire parbriz lugoj'],
        'image' => 'curatare-parbriz-mecanic',
        'intro' => 'Înlocuire parbriz în Lugoj: trimite datele mașinii, iar noi identificăm sticla potrivită și trimitem cererea unui atelier partener verificat din zonă. Îți confirmăm disponibilitatea și prețul înainte de orice programare.',
        'areas' => ['Centru', 'Cotu Mic', 'Micro 2', 'Buziaș', 'Făget', 'Caransebeș'],
        'sections' => [
            ['Între Timișoara și Deva, pe A1', 'Lugojul e pe autostrada A1, iar mulți șoferi fac zilnic drumul spre Timișoara. Pe autostradă, o piatră lovește la viteză mare; impactul trebuie acoperit cu bandă transparentă și evaluat repede. Dacă e mic și departe de margine, reparația e de multe ori posibilă.'],
            ['Lugoj sau Timișoara pentru montaj?', 'Dacă lucrezi în Timișoara, poți alege locul de montaj care îți convine. Spune-ne în cerere unde stă mașina ziua, iar disponibilitatea o confirmăm odată cu oferta.'],
            ['Ce verifici după montaj', 'Testează ștergătoarele automate și farurile automate, dacă le ai, și uită-te după avertizări pe bord. La mașinile cu cameră pe parbriz, întreabă dacă s-a făcut calibrarea — fără ea, sistemele de asistență pot funcționa greșit.'],
        ],
        'faq' => [
            ['Faceți montaj și în Făget sau Buziaș?', 'Scrie localitatea în cerere; disponibilitatea se confirmă odată cu oferta.'],
            ['Pot spăla mașina imediat după montaj?', 'Nu în primele zile la spălătoria cu jet puternic. Îți spunem exact cât să aștepți, în funcție de adeziv.'],
        ],
    ],
    [
        'slug' => 'resita', 'name' => 'Reșița', 'county' => 'Caraș-Severin', 'region' => 'banat-crisana', 'volume' => 210, 'sort' => 53,
        'primary' => 'parbrize resita', 'secondary' => ['parbriz resita', 'reparatii parbrize resita', 'parbrize caransebes'],
        'image' => 'verificare-stergatoare-parbriz',
        'intro' => 'Parbrize în Reșița: ne spui mașina și ce s-a întâmplat cu geamul, iar noi verificăm sticla potrivită și trimitem cererea unui atelier partener verificat din zonă. Îți confirmăm disponibilitatea înainte de programare.',
        'areas' => ['Centru', 'Govândari', 'Moroasa', 'Lunca Bârzavei', 'Bocșa', 'Anina', 'Caransebeș'],
        'sections' => [
            ['Serpentine și drumuri de munte', 'Drumurile spre Semenic, Anina sau Caransebeș urcă prin pădure, cu serpentine și, iarna, cu mult material antiderapant. Păstrează distanța față de mașina din față și verifică parbrizul după fiecare drum; un impact mic se poate repara dacă e tratat repede.'],
            ['Ștergătoare și vizibilitate', 'Pe drumurile de munte, ceața și ploaia vin repede. Lamelele uzate lasă dâre și zgârieturi fine, care se văd noaptea. Schimbă-le cel puțin o dată pe an și folosește lichid de parbriz de iarnă, care nu îngheață pe sticlă.'],
            ['Oferta pe varianta corectă', 'Senzorul de ploaie, camera sau încălzirea parbrizului schimbă codul sticlei. Trimite seria de șasiu și o fotografie cu zona oglinzii retrovizoare, iar oferta vine pe varianta potrivită mașinii tale.'],
        ],
        'faq' => [
            ['Faceți montaj și în Caransebeș?', 'Scrie localitatea în cerere; disponibilitatea unui atelier partener din zonă se confirmă odată cu oferta.'],
            ['Se poate monta parbrizul la ger?', 'Da, într-un spațiu acoperit și încălzit, unde adezivul se întărește corect.'],
        ],
    ],
    [
        'slug' => 'tulcea', 'name' => 'Tulcea', 'county' => 'Tulcea', 'region' => 'dobrogea', 'volume' => 210, 'sort' => 54,
        'primary' => 'parbrize tulcea', 'secondary' => ['parbriz tulcea', 'reparatii parbrize tulcea', 'inlocuire parbriz tulcea'],
        'image' => 'soare-prin-parbriz-habitaclu',
        'intro' => 'Ai nevoie de parbriz nou în Tulcea? Trimite marca, modelul și anul mașinii, iar noi îți spunem ce variantă de sticlă se potrivește și trimitem cererea unui atelier partener verificat. Disponibilitatea ți-o confirmăm înainte de orice angajament.',
        'areas' => ['Centru', 'Tineretului', 'Babadag', 'Isaccea', 'Măcin', 'Sulina'],
        'sections' => [
            ['Drumuri lungi prin Dobrogea', 'Pe DN22, spre Constanța sau Brăila, distanțele sunt mari, iar camioanele și utilajele agricole ridică pietriș. Verifică parbrizul după fiecare drum lung; un impact acoperit cu bandă transparentă și evaluat repede are cele mai mari șanse să fie reparat.'],
            ['Vânt, praf și soare', 'Vântul din Dobrogea aduce praf pe parbriz, iar soarele puternic încinge sticla vara. Nu porni ștergătoarele pe sticla uscată și răcește treptat habitaclul: o ciobitură veche poate „pleca” în fisură la o diferență mare de temperatură.'],
            ['Programarea montajului', 'Pentru că atelierele partenere pot fi și în afara orașului, e util să trimiți din prima seria de șasiu și o fotografie cu zona oglinzii. Așa primești oferta pe varianta corectă și afli dinainte unde și când se poate face montajul.'],
        ],
        'faq' => [
            ['Faceți montaj și în Babadag sau Măcin?', 'Scrie localitatea în cerere; disponibilitatea se confirmă odată cu oferta.'],
            ['Am o ciobitură mică. Ce fac până la evaluare?', 'Lipește o bandă transparentă peste ea, evită spălătoria cu jet și dezghețarea bruscă, apoi trimite-ne o fotografie de aproape.'],
        ],
    ],
    [
        'slug' => 'roman', 'name' => 'Roman', 'county' => 'Neamț', 'region' => 'moldova', 'volume' => 200, 'sort' => 55,
        'primary' => 'parbrize roman', 'secondary' => ['parbriz roman', 'reparatii parbrize roman', 'inlocuire parbriz roman'],
        'image' => 'fisura-parbriz-in-trafic',
        'intro' => 'Înlocuire parbriz în Roman: trimite datele mașinii și o fotografie cu geamul, iar noi verificăm sticla potrivită și trimitem cererea unui atelier partener verificat din zonă. Îți confirmăm disponibilitatea înainte de programare.',
        'areas' => ['Centru', 'Favorit', 'Nicolae Bălcescu', 'Smirodava', 'Săbăoani', 'Bârgăuani'],
        'sections' => [
            ['Pe E85, între Bacău și Suceava', 'Romanul e pe principala axă rutieră a Moldovei, cu mult trafic de camioane pe E85. Pietrișul ridicat la viteză lovește des parbrizul. Dacă observi un impact, lipește o bandă transparentă peste el și cere evaluarea cât e mic — o reparație costă mult mai puțin decât un parbriz nou.'],
            ['Navetiști spre Bacău și Piatra Neamț', 'Mulți șoferi din Roman fac zilnic drumuri spre orașele vecine. Poți alege locul de montaj care îți convine, iar dacă mașina are cameră pe parbriz, spune-ne de la început, ca oferta să includă și calibrarea.'],
            ['Iarna în Moldova', 'Gerul și dezghețarea bruscă transformă ciobiturile în fisuri. Nu turna apă caldă pe parbriz, folosește un răzuitor din plastic și pornește ventilația pe treaptă mică. Dacă fisura a pornit, montajul se face de preferință într-un spațiu acoperit.'],
        ],
        'faq' => [
            ['Faceți montaj și în Săbăoani sau Bârgăuani?', 'Scrie localitatea în cerere; disponibilitatea se confirmă odată cu oferta.'],
            ['Cât stă mașina după montaj?', 'Câteva ore, în funcție de adeziv și de temperatură. Timpul exact îl afli din ofertă.'],
        ],
    ],
];
