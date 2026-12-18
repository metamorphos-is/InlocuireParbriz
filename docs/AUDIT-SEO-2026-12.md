# Audit SEO — inlocuireparbriz.ro (18.12.2026)

_Crawl complet al sitemap-ului (92 URL-uri), Lighthouse 12 mobil pe 4 șabloane, DataForSEO (Labs + Google Ads, România, ~0,48 USD), log-ul Laravel de pe server._

## 1. Rezumat

| Zonă | Stare | Notă |
|---|---|---|
| Disponibilitate | **Critic** | ~1 din 3 cereri simultane dădea **HTTP 500** (conectare MySQL refuzată). Reparat în cod. |
| Vizibilitate | Slabă (normal pentru un site de 3,5 săptămâni) | 30 de cuvinte în top 100, **0 în top 10**, trafic estimat ~18 vizite/lună |
| On-page | Foarte bun | Titluri/descrieri unice și în limite, 1 H1 pe pagină, canonical corect, alt pe toate imaginile, schema pe toate șabloanele |
| Performanță (mobil) | Bună | 86–99; LCP 1,7–3,0 s, CLS 0, TTFB 140–180 ms |
| Accesibilitate | 95–96 → **100** | Contrastul butonului principal și al logo-ului, reparat |
| Conținut | Solid, cu goluri | Orașe mijlocii, modele populare și „parbriz heliomat” neacoperite |

## 2. Probleme tehnice

### 2.1 Erori 500 intermitente (critic) — reparat
- Crawl cu 6 cereri în paralel: **11 din 92 de pagini au răspuns 500** (orașe, modele, articole — la întâmplare). La 30 de cereri simultane: 10 de 500, reproductibil.
- Log: `SQLSTATE[HY000] [2002] Operation not permitted (Host: 127.0.0.1, Port: 3306)` chiar la citirea sesiunii (`select * from sessions`).
- Impact SEO: Googlebot accesează în paralel; un 500 repetat scade bugetul de crawl și poate scoate pagini din index.
- **Reparație (cod):** `App\Database\ResilientMySqlConnector` — reîncercare de până la 4 ori, cu pauze scurte, doar pentru erorile de conectare (2002/2006/1040); ultima încercare pe socketul Unix local, dacă există. Erorile reale (parolă, bază) se aruncă imediat, ca înainte.
- **Recomandat pe server (proprietar, din hPanel → `public_html/.env`):** `SESSION_DRIVER=file` și `CACHE_STORE=file`. Azi fiecare vizită face 2–4 interogări MySQL doar pentru sesiune și cache, chiar și pentru vizitatorii anonimi. Atenție: schimbarea sesiunii deloghează o dată utilizatorii din `/admin` și `/portal`.

### 2.2 Cache pentru resurse statice — reparat
- 12–16 resurse (fonturi, CSS, JS, imagini) aveau `max-age` de 7 zile. Acum (`public/.htaccess`): fonturi 1 an `immutable`, CSS/JS 1 an (sunt versionate cu `?v=`), imagini 30 de zile.

### 2.3 Contrast — reparat
- Butonul „Cere ofertă” avea text alb pe portocaliu (#FF702B): contrast 2,76:1, sub minimul de 4,5:1. Acum text bleumarin (#101827), ~7:1, aceeași culoare de fundal.
- Logo-ul „parbriz” portocaliu pe alb: 2,76:1 → #D9531A (≥ 3:1 pentru text mare).

### 2.4 Rămase (nu blochează, de făcut ulterior)
- `menu.css` blochează randarea (~250–400 ms): de inclus critic sau de unit cu `inlocuireparbriz.css`.
- Pe paginile de model, TBT 470 ms (un script inline greu pe pagină) — de investigat.
- Imaginile de 720 px se încarcă și unde sunt afișate mai mici (~240 KB economie pe paginile de oraș): de adăugat o variantă de 480 px în `srcset`.
- `bootstrap.min.css` nu are `?v=` — dacă se actualizează, trebuie redenumit (are acum cache de un an).

## 3. Vizibilitate (DataForSEO Labs, 18.12.2026)

Cuvinte pe care site-ul apare deja (poziție):

| Cuvânt | Volum | Poz. | Pagina care apare | Pagina care ar trebui |
|---|---|---|---|---|
| parbrize bucuresti | 1.900 | 83 | `/` | `/inlocuire-parbriz-bucuresti` |
| reparatii parbrize / reparatie parbriz | 1.600 / 1.300 | 73–79 | `/` | `/reparatie-parbriz` |
| parbrize la domiciliu | 1.000 | 79 | `/` | `/inlocuire-parbriz-la-domiciliu` |
| parbrize bacau / craiova / oradea | 590–720 | **16 / 19 / 28** | pagina orașului | ✔ |
| parbriz skoda octavia 2 / golf 4 / ford focus 2 | 260–390 | **22 / 29 / 25** | pagina modelului | ✔ |
| silicon parbriz auto | 210 | 23 | articolul | ✔ |

**Concluzie:** paginile de oraș și de model funcționează deja (poziții 16–29 după câteva săptămâni) — de aceea extindem exact aceste tipuri. Pentru cuvintele mari, Google alege încă homepage-ul; am întărit linkul intern spre `/reparatie-parbriz` cu ancoră exactă. Restul vine din autoritate (linkuri externe, recenzii Google Business), nu din mai mult text.

## 4. Pagini noi (etapa 3)

Universul de cuvinte: 1.482 cuvinte, ~212.000 căutări/lună (competitori parbrize.ro, parbrizeacasa.ro, clinicadeparbrize.ro, autoglassfix.ro + sugestii). Am exclus ce e produs/DIY (ștergătoare, lichid de parbriz, Pilkington/Austroglass ca branduri) și ce acoperă deja calendarul editorial 2027.

### 4.1 Orașe (16, ~6.100 căutări/lună)
| Oraș | Volum/lună | Publicare |
|---|---|---|
| Târgu Mureș | 740 | imediat |
| Drobeta-Turnu Severin | 610 | imediat |
| Târgoviște | 510 | imediat |
| Piatra Neamț | 450 | imediat |
| Turda, Alexandria, Râmnicu Vâlcea, Târgu Jiu, Deva, Călărași, Giurgiu, Rădăuți, Lugoj, Reșița, Tulcea, Roman | 200–380 fiecare | coada zilnică |

Fiecare pagină: 3 secțiuni locale unice (drumuri, climă, specific local), zone/localități, 2 întrebări frecvente, imagine proprie, acoperire „la cerere”.

### 4.2 Modele auto (14) + mărci (Peugeot, Volvo, Tesla), ~2.300 căutări/lună
Imediat: Passat B5/B5.5 (300), Audi A4 B7 (240), BMW Seria 5 F10 (230), Opel Astra G (230), Tesla Model 3 (160), Peugeot 307 (110).
În coadă: A4 B6 (200), BMW E60 (190), BMW E46 (150), Volvo XC60 (130), Audi A3 8P (100), Megane 4 (100), Fabia 2 (90), Corsa C (90).

### 4.3 Articol
„Parbriz heliomat” (480) + „folie heliomată parbriz” (390): articolul despre banda colorată, programat pentru martie 2027 pe un cuvânt fără volum, a fost retargetat și publicat acum (`/blog/parbriz-heliomat-banda-colorata`, 301 de la vechiul URL).

### 4.4 Ce **nu** am creat, intenționat
- Pagină separată „parbriz la domiciliu București”: `/inlocuire-parbriz-la-domiciliu` e deja pe București; o a doua pagină ar canibaliza.
- Pagini pe Pilkington/Austroglass: căutări navigaționale spre alte firme.

## 5. SEO pentru fiecare pagină nouă
- `<title>` ≤ 70 de caractere, meta description 110–160, un singur H1, canonical `https://inlocuireparbriz.ro/...`.
- Schema: `Service` + `BreadcrumbList` (orașe), `Service` + `BreadcrumbList` + `FAQPage` (modele), `ItemList` + `FAQPage` (mărci), `BlogPosting` (articol), plus `Organization`/`WebSite` globale.
- Imagini: 15 fotografii noi de pe Pexels, nume descriptive în română, `alt` în română, WebP 720/1280 cu `srcset`, `width`/`height` (CLS 0), JPG 1200×630 pentru `og:image`, EXIF eliminat. Surse în `docs/IMAGINI.md`.
- Toate intră automat în `/sitemap.xml` și în IndexNow la publicare.
- Verificare automată: `tests/Feature/SeoWave3Test.php` (+ testele existente de canibalizare, titluri și imagini) — 79/79 teste trec.

## 6. Pași următori recomandați
1. Pe server: `SESSION_DRIVER=file`, `CACHE_STORE=file` (secțiunea 2.1).
2. Google Business Profile și primele recenzii; 5–10 linkuri locale (anuarul firmelor, parteneri) — cel mai mare câștig pentru cuvintele mari.
3. Google Search Console: retrimite sitemap-ul și urmărește „Erori server (5xx)” în raportul de indexare în zilele de după deploy.
4. Etapa 4: următoarele orașe (Tecuci, Câmpina, Onești, Bârlad, Fălticeni — 100–170/lună) și modele (Superb 3, Peugeot 308/508, RAV4, Tucson, Sprinter, Transit — 70–90/lună).
