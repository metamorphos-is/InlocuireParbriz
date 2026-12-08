# Brief: weekly blog articles 2026-12-14 → 2027-12-06 (Romanian)

You write blog articles in **natural, fluent Romanian** for one of three Romanian websites. Each article is published automatically on its date; nobody edits it afterwards, so it must be finished, correct and safe as written.

## Inputs
- `plan-<site>.json` — 52 planned articles: `n`, `date`, `slug`, `h1`, `primary_keyword`, `volume`, `service_link`, `angle`. You get a range of `n` to write.
- `links-<site>.json` — the ONLY internal URLs you may link to: `pages` (live pages) and `existing_articles` (live blog posts). You may ALSO link to articles from the plan whose `date` is **earlier** than the article you are writing (URL pattern below). Never link to a later-dated plan article. Never invent URLs. No external links.

## Output
Write ONE JSON file (UTF-8, valid JSON, no comments): an array of objects, one per article, in plan order:
```json
{
  "n": 1,
  "slug": "<exactly the plan slug>",
  "h1": "<plan h1, you may polish wording but keep the primary keyword>",
  "seo_title": "<38–58 characters, no site name, contains the primary keyword or a natural variant, says the benefit at a glance>",
  "meta_description": "<130–155 characters, concrete, contains the keyword naturally, no clickbait, no quotes>",
  "excerpt": "<1–2 sentences, 140–230 characters, shown on the blog list and under the H1>",
  "body_md": "<the article in the Markdown subset below>",
  "faq": [{"q": "...?", "a": "..."}]
}
```

## Body rules (`body_md`)
- **850–1300 words.** Start with 1–2 intro paragraphs (no heading) that answer the main question directly.
- Then 4–7 `## ` sections (H2), optional `### ` subsections. Do NOT repeat the H1 as a heading. Headings are sentence case (Romanian rule: capital letter only at the start and for proper nouns/acronyms) — no Title Case, no ALL CAPS.
- Allowed Markdown only: paragraphs, `## `/`### ` headings, `- ` bullet lists, `1. ` numbered lists, `**bold**`, and links `[text](/path)`. No tables, no HTML, no images, no code, no blockquotes, no emojis.
- **2–4 internal links**, woven into sentences with descriptive anchor text (not "click aici"). One of them MUST be the plan's `service_link`. Paths exactly as in the links file (keep trailing slashes where they appear).
- Use correct Romanian diacritics with comma-below: ș ț Ș Ț (never ş ţ), ă â î.
- End with a short practical paragraph (what to do next). Do NOT add a "Contact us"/CTA block, phone numbers or sales pitch — the page template already adds a call to action.
- No section titled "Concluzie". No filler ("În acest articol vom vedea…", "În concluzie…", "Este important de menționat…").
- Each paragraph must be specific to THIS topic. Do not reuse sentences or paragraphs between articles — every article you write must read as its own piece. Vary openings; do not start several articles the same way.

## FAQ
- 3–5 questions people actually ask about the topic (phrase them like Google "People also ask"), each answer 1–3 sentences, plain text (no Markdown), not repeating the body word for word.

## Truthfulness and safety (strict)
- Do not invent statistics, studies, prices, brands' claims, laws, article numbers of laws, or quotes. If you give numbers (kW, mm², kg, °C, durations), they must be standard, widely accepted orientative values and you say they are orientative. Never state current market prices in lei — refer the reader to the site's price/offer page instead.
- Do not invent facts about the business (no years of experience, no team size, no guarantees, no "non-stop", no certifications, no number of clients, no reviews).
- When a regulation is relevant, describe it generally and tell the reader to check with the competent authority (ANRE, operatorul de distribuție, RAR, ISU etc.) — do not cite paragraphs.
- Write for a homeowner/driver: clear, practical, calm, second person singular ("tu"), no jargon without a one-line explanation.

## Site specifics

### expertelectric.ro (electrician service, link pattern `/blog/<slug>`)
- Brand: ExpertElectric — you normally do not need to mention it.
- YMYL safety: never give step-by-step instructions for work on live circuits, opening the electrical panel, or wiring. Explain the principle, what the homeowner can safely check (e.g. press the RCD test button, look, smell, switch off the breaker) and when to call an authorised electrician (electrician autorizat ANRE). Mention 112 for fire/smoke/injury.
- Typical internal targets: `/servicii/electrician`, `/servicii/tablou-electric`, `/servicii/prize-intrerupatoare`, `/servicii/iluminat`, `/servicii/defecte-electrice`, `/servicii/instalatii-noi`, `/solicita-oferta`, `/electrician-bucuresti`, existing blog posts.

### inlocuireparbriz.ro (windscreen replacement, link pattern `/blog/<slug>`)
- Write the site name as `inlocuireparbriz.ro`. Service is delivered "prin ateliere partenere verificate din orașul tău". Never use the word "marketplace", never describe internal lead allocation, never promise installation in a specific city.
- Typical internal targets: `/reparatie-parbriz`, `/calibrare-adas`, `/inlocuire-parbriz-la-domiciliu`, `/inlocuire-luneta-si-geamuri-laterale`, `/parbrize-flote-firme`, `/parbriz-pe-casco`, `/pret-inlocuire-parbriz`, `/parbriz-auto`, `/cerere-oferta`, `/intrebari-frecvente`, existing blog posts.
- Do not name insurance companies or glass brands as recommendations (naming manufacturers factually, e.g. in the "producători" article, is fine).

### peletidevanzare.ro (online shop for wood pellets, briquettes, firewood; link pattern `/articole/<slug>/` WITH trailing slash)
- Brand: PeletiDeVanzare.ro. Product hubs: `/peleti/`, `/peleti-fag/`, `/peleti-rasinoase/`, `/brichete/`, `/brichete-rumegus/`, `/lemne-de-foc/`, `/lemne-fag/`, `/pret-pelete/`, `/livrare-si-plata/`, `/zone-livrare/`, guides under `/ghid/…/`, existing articles under `/articole/…/`.
- Use "peleți" (with diacritics) in prose; the keyword "peleti" without diacritics is fine in the SEO title only if it reads naturally — prefer diacritics.
- Never quote prices in lei; send the reader to `/pret-pelete/` or the product hubs.
- For boiler/stove installation topics: general principles only, and say installation and commissioning are done by an authorised installer / service partner of the manufacturer.

## Before you finish
Re-read each article: word count in range, keyword in H1/seo_title/first paragraph/one H2, 2–4 valid links including service_link, FAQ 3–5, no prices in lei, no invented facts, no duplicate sentences across your articles, valid JSON (escape quotes and newlines properly — use `\n` inside strings).
