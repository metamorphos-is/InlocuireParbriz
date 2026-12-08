# Calendar editorial 2027 (parbriz)

Generat la 08.12.2026: 52 de articole, câte unul pe săptămână (luni), 14.12.2026 – 06.12.2027.

- `plan-parbriz.json`: subiecte, cuvinte cheie (DataForSEO, România), data, pagina de serviciu legată.
- `articole/{n}.json`: textul sursă (Markdown) al fiecărui articol.
- `WRITING-BRIEF.md`: regulile de redactare.
- `merge.mjs`: validatorul (cuvinte, lungimi titlu/meta, FAQ, linkuri interne, paragrafe duplicate,
  diacritice) și convertorul spre fișierul de conținut al site-ului. A rulat din folderul de lucru cu structura
  `out/{site}/{n}.json`; pentru o nouă rulare, copiază `articole/` în `out/parbriz/` și ajustează căile TARGET.

Publicarea e automată: articolul apare singur în ziua lui (ora României), intră în sitemap și e anunțat prin IndexNow.
