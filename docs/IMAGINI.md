# Imagini

- Originalele (zeci de MB fiecare) stau la proprietar: `E:\CursorProjects\Site-uri\InlocuireParbriz\Images`. **Nu intră în Git.**
- Pe site ajung doar variantele optimizate din `public/assets/img/foto/`:
  - `{slug}-720.webp` (mobil, ~30–100 KB), `{slug}-1280.webp` (desktop), `{slug}-og.jpg` (1200×630, thumbnail pentru Google/Facebook).
- Numele fișierelor sunt descriptive, în română (`montaj-parbriz-ventuze`), iar textul `alt` e în `config/images.php`.
- Ce imagine apare unde: `config/images.php` (`pages`, `city_heroes`, `posts`). Orașele și articolele pot primi altă imagine din admin (câmpul „Imagine principală”).
- O imagine nouă: optimizează-o cu ImageMagick, apoi adaug-o în `library`:
  ```sh
  convert original.jpg -auto-orient -strip -resize 1280x -quality 74 slug-1280.webp
  convert original.jpg -auto-orient -strip -resize 720x  -quality 72 slug-720.webp
  convert original.jpg -auto-orient -strip -resize 1200x630^ -gravity center -extent 1200x630 -interlace JPEG -quality 78 slug-og.jpg
  ```
- `tests/Feature/ImagesTest.php` verifică variantele, dimensiunile maxime, `og:image` și `alt` pe pagini.

## Fotografii Pexels (18.12.2026)
15 fotografii de pe [Pexels](https://www.pexels.com/license/) (utilizare gratuită, comercială, fără atribuire obligatorie), descărcate prin API-ul Pexels și optimizate cu `sharp` (WebP 720/1280 + OG 1200×630, EXIF eliminat, cadru ales automat după zona de interes). Sursele, pentru evidență:

| Fișier | Pexels ID | Autor |
|---|---|---|
| parbriz-autostrada-amurg | 10766165 | Stergios Pliampas |
| parbriz-ploaie-noaptea | 1600909 | Lukas Rychvalsky |
| soare-in-parbriz-apus | 2622123 | Malte Luk |
| razuire-gheata-parbriz | 291761 | freestocks.org |
| parbriz-inghetat-dimineata | 30207407 | Jay Brand |
| parbriz-ploaie-trafic-oras | 34242746 | Nothing Ahead |
| vedere-prin-parbriz-drum-national | 35484520 | Axel Sandoval |
| soare-prin-parbriz-habitaclu | 6059741 | Maurício Mascaro |
| tehnician-evaluare-masina-atelier | 6870324 | Gustavo Fring |
| parbriz-picaturi-ploaie-prim-plan | 6872159 | Tima Miroshnichenko |
| fisura-stea-sticla | 7049027 | Prakash Chavda |
| condus-iarna-drum-zapada | 7403875 | Pavel Danilyuk |
| verificare-stergatoare-parbriz | 8478215 | Sergey Meshkov |
| curatare-parbriz-mecanic | 8478224 | Sergey Meshkov |
| masina-pe-elevator-atelier | 8986132 | Artem Podrez |

### Adăugate la 22.12.2026 (etapa 4)

| Fișier | Pexels ID | Autor |
|---|---|---|
| sticla-fisurata-impact-central | 15205623 | Efrem  Efre |
| taiere-adeziv-parbriz-tehnician | 11950155 | UK CAR GLASS |
| mecanic-baza-parbriz | 8478212 | Sergey  Meshkov |
| stergatoare-parbriz-prim-plan | 18371966 | Jonathan Borba |
| trafic-oras-ploaie-parbriz | 27457264 | Hoài  Nam |
| parbriz-nori-ploaie-drum | 20558049 | George  Zografidis |
| frunze-toamna-parbriz | 13865547 | Atlantic Ambience |
| drum-montan-iarna-parbriz | 7404308 | Pavel Danilyuk |
| munti-vazuti-prin-parbriz | 9990573 | Мария Сусоева |
| munte-apus-parbriz | 15711931 | Özkan Keklik |
| atelier-auto-luminos | 33814736 | Renee Razumov |
| atelier-vazut-prin-parbriz | 8985453 | Artem Podrez |
| drum-litoral-masina | 29679513 | Mahmoud Yahyaoui |
| masina-inzapezita-cartier | 15900146 | Vitali Adutskevich |
| autostrada-dealuri-parbriz | 37975965 | zeynepshoots |
| drum-padure-parbriz | 18762305 | Gülsüm Şener |
| camion-drum-national-parbriz | 15886418 | Sami  Aksu |
| centura-oras-parbriz | 20021120 | Thomas  balabaud |
| apus-camp-parbriz | 3576685 | Toni Ferreira |
| drum-toamna-parbriz | 26340873 | Berna |
| ceata-drum-parbriz | 18762336 | Gülsüm Şener |
| drum-ud-ceata-parbriz | 29546715 | Cedé Joey |
| sosea-munte-trafic | 13492197 | Kaan Durmuş |
