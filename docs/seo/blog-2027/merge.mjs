// Validează cele 3×52 articole din out/{site}/{n}.json și generează fișierele de conținut ale fiecărui site.
// node merge.mjs            -> doar validare (raport)
// node merge.mjs --write    -> validare + scrie fișierele în proiecte (doar dacă nu există erori)
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const DIR = path.dirname(fileURLToPath(import.meta.url));
const WRITE = process.argv.includes('--write');
const SITES = ['electric', 'parbriz', 'peleti'];
const TARGET = {
  electric: 'E:/CursorProjects/Site-uri/ExpertElectric/app/resources/content/blog-scheduled.json',
  parbriz: path.join(DIR, '../ip-repo/database/data/blog-posts-2027.php'),
  peleti: 'E:/CursorProjects/PeletiDeVanzare.ro/apps/web/src/content/scheduled-articles.json',
};
const articleUrl = { electric: (s) => `/blog/${s}`, parbriz: (s) => `/blog/${s}`, peleti: (s) => `/articole/${s}/` };

const errors = [];
const warns = [];
const err = (s, n, m) => errors.push(`${s}#${n}: ${m}`);
const warn = (s, n, m) => warns.push(`${s}#${n}: ${m}`);

const words = (md) => md.replace(/[#*_>\-]|\d+\./g, ' ').split(/\s+/).filter((w) => /[\p{L}\p{N}]/u.test(w)).length;
const norm = (t) => t.toLowerCase().replace(/\[([^\]]+)\]\([^)]+\)/g, '$1').replace(/[^\p{L}\p{N} ]/gu, '').replace(/\s+/g, ' ').trim();

const data = {};
const paraSeen = new Map(); // text normalizat -> "site#n"
const sentSeen = new Map();

for (const site of SITES) {
  const { plan } = JSON.parse(fs.readFileSync(path.join(DIR, `plan-${site}.json`), 'utf8'));
  const links = JSON.parse(fs.readFileSync(path.join(DIR, `links-${site}.json`), 'utf8'));
  const allowed = new Set([...links.pages, ...links.existing_articles.map((a) => a.url)]);
  const planUrl = new Map(plan.map((p) => [articleUrl[site](p.slug), p.date]));
  if (site === 'peleti') allowed.add('/brichete-rumegus/'); // pagină de subcategorie din seo-slugs.ts
  data[site] = [];

  for (const p of plan) {
    const n = p.n;
    let a;
    try {
      a = JSON.parse(fs.readFileSync(path.join(DIR, 'out', site, `${n}.json`), 'utf8').replace(/„([^"”\\]{1,80})\\"/g, '„$1”'));
    } catch (e) {
      err(site, n, `JSON invalid/lipsă: ${e.message}`);
      continue;
    }
    for (const k of ['slug', 'h1', 'seo_title', 'meta_description', 'excerpt', 'body_md', 'faq']) if (!a[k]) err(site, n, `lipsește ${k}`);
    if (a.slug !== p.slug) err(site, n, `slug ${a.slug} ≠ plan ${p.slug}`);
    const w = words(a.body_md || '');
    if (w < 800) err(site, n, `doar ${w} cuvinte`);
    else if (w < 850) warn(site, n, `${w} cuvinte`);
    const len = (k, lo, hi) => { const l = [...(a[k] || '')].length; if (l < lo || l > hi) (Math.abs(l - (l < lo ? lo : hi)) > 5 ? err : warn)(site, n, `${k} are ${l} caractere (${lo}–${hi})`); };
    len('seo_title', 38, 58); len('meta_description', 130, 155); len('excerpt', 140, 230);
    if (!Array.isArray(a.faq) || a.faq.length < 3 || a.faq.length > 5) err(site, n, `FAQ cu ${a.faq?.length} întrebări`);
    else for (const f of a.faq) if (!f.q || !f.a) err(site, n, 'FAQ incomplet');
    const all = JSON.stringify(a);
    if (/[şţŞŢ]/.test(all)) err(site, n, 'diacritice cu sedilă');
    if (/\d[\d.,]*\s*(lei|ron)\b/i.test(all)) err(site, n, 'preț în lei');
    if (/marketplace/i.test(all)) err(site, n, 'cuvântul „marketplace”');
    if (/<[a-z]/i.test(a.body_md)) err(site, n, 'HTML în body_md');

    const hrefs = [...a.body_md.matchAll(/\]\(([^)\s]+)\)/g)].map((m) => m[1]);
    if (hrefs.length < 2 || hrefs.length > 5) warn(site, n, `${hrefs.length} linkuri interne`);
    if (!hrefs.includes(p.service_link)) err(site, n, `lipsește service_link ${p.service_link}`);
    for (const h of hrefs) {
      if (/^https?:/.test(h)) { err(site, n, `link extern ${h}`); continue; }
      if (allowed.has(h)) continue;
      const d = planUrl.get(h);
      if (!d) err(site, n, `link necunoscut ${h}`);
      else if (d >= p.date) err(site, n, `link spre articol încă nepublicat ${h} (${d})`);
    }
    const self = articleUrl[site](p.slug);
    if (hrefs.includes(self)) err(site, n, 'link spre sine');

    for (const para of a.body_md.split(/\n\s*\n/)) {
      const t = norm(para);
      if (t.length < 60 || /^#/.test(para.trim())) continue;
      const prev = paraSeen.get(t);
      if (prev && prev !== `${site}#${n}`) err(site, n, `paragraf duplicat cu ${prev}: „${t.slice(0, 60)}…”`);
      paraSeen.set(t, `${site}#${n}`);
      for (const s of para.split(/(?<=[.!?])\s+/)) {
        const st = norm(s);
        if (st.length < 90) continue;
        const ps = sentSeen.get(st);
        if (ps && ps !== `${site}#${n}`) warn(site, n, `propoziție repetată din ${ps}: „${st.slice(0, 60)}…”`);
        sentSeen.set(st, `${site}#${n}`);
      }
    }
    data[site].push({ p, a });
  }
  const slugs = data[site].map((x) => x.a.slug);
  if (new Set(slugs).size !== slugs.length) err(site, 0, 'sluguri duplicate în plan');
  const existing = new Set(links.existing_articles.map((x) => x.url));
  for (const s of slugs) if (existing.has(articleUrl[site](s))) err(site, 0, `slug deja publicat ${s}`);
  const titles = data[site].map((x) => x.a.seo_title.toLowerCase());
  if (new Set(titles).size !== titles.length) err(site, 0, 'seo_title duplicat');
}

// ---------- Markdown (subsetul din brief) -> HTML ----------
const esc = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
const inline = (s) => esc(s)
  .replace(/\[([^\]]+)\]\(([^)\s]+)\)/g, (_, t, h) => `<a href="${h}">${t}</a>`)
  .replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>')
  .replace(/(^|[^*])\*([^*\s][^*]*)\*(?!\*)/g, '$1<em>$2</em>');
function md2html(md) {
  const out = [];
  let list = null;
  let para = [];
  const flushP = () => { if (para.length) out.push(`<p>${inline(para.join(' '))}</p>`); para = []; };
  const flushL = () => { if (list) out.push(`<${list.t}>${list.items.map((i) => `<li>${inline(i)}</li>`).join('')}</${list.t}>`); list = null; };
  for (const raw of md.split('\n')) {
    const l = raw.trimEnd();
    let m;
    if (!l.trim()) { flushP(); flushL(); continue; }
    if ((m = l.match(/^(#{2,3})\s+(.*)$/))) { flushP(); flushL(); out.push(`<h${m[1].length}>${inline(m[2])}</h${m[1].length}>`); continue; }
    if ((m = l.match(/^\s*[-*+]\s+(.*)$/)) || (m = l.match(/^\s*\d+\.\s+(.*)$/))) {
      flushP();
      const t = /^\s*\d+\./.test(l) ? 'ol' : 'ul';
      if (!list || list.t !== t) { flushL(); list = { t, items: [] }; }
      list.items.push(m[1]);
      continue;
    }
    if (list && /^\s{2,}\S/.test(raw)) { list.items[list.items.length - 1] += ' ' + l.trim(); continue; }
    flushL();
    para.push(l.trim());
  }
  flushP(); flushL();
  return out.join('\n');
}

// ---------- inlocuireparbriz.ro: categorie + imagine ----------
const IP_RULES = [
  [/pret|cost|cat-costa|casco|asigur|rca|franciz|deduct|factur/, 'costuri'],
  [/repara|ciobit|fisur|rasina|kit/, 'reparatii'],
  [/luneta|geam|lateral|trapa|sticla|oglind|panoramic|folie|tractor|utilaj|camion|autocar|duba|rulota/, 'sticla-auto'],
];
const IP_IMAGES = {
  costuri: ['parbriz-deteriorat-dupa-accident', 'inlocuire-parbriz-fisurat-tehnician', 'montaj-parbriz-nou-autoturism-alb'],
  reparatii: ['reparatie-ciobitura-parbriz-aplicator', 'reparatie-fisura-parbriz-rasina', 'kit-reparatie-parbriz-aplicator', 'ciobitura-parbriz-impact-piatra', 'reparatie-ciobitura-parbriz-tehnician', 'fisura-lunga-parbriz'],
  'sticla-auto': ['parbriz-spart-vedere-interior', 'sticla-parbriz-sparta-detaliu', 'montaj-parbriz-ventuze'],
  ghiduri: ['parbriz-ploaie-senzor', 'montaj-parbriz-nou-doi-tehnicieni', 'curatare-parbriz-dupa-montaj', 'parbriz-spart-trafic-oras', 'fisura-parbriz-in-trafic', 'parbriz-spart-autoturism-parcat', 'montaj-parbriz-ventuze', 'parbriz-fisurat-panza-de-paianjen'],
};
const ipCat = (slug) => (IP_RULES.find(([re]) => re.test(slug)) || [null, 'ghiduri'])[1];

// ---------- raport ----------
for (const s of SITES) console.log(`${s}: ${data[s].length} articole, ${data[s].reduce((t, x) => t + words(x.a.body_md), 0)} cuvinte`);
console.log(`\nAvertismente (${warns.length}):\n` + warns.join('\n'));
console.log(`\nErori (${errors.length}):\n` + errors.join('\n'));
if (errors.length) process.exit(1);
if (!WRITE) process.exit(0);

// ExpertElectric
const ee = data.electric.map(({ p, a }) => ({
  slug: a.slug, title: a.seo_title, h1: a.h1, keyword: p.primary_keyword, excerpt: a.excerpt,
  description: a.meta_description, date: p.date, html: md2html(a.body_md), faq: a.faq,
}));
fs.writeFileSync(TARGET.electric, JSON.stringify(ee, null, 1) + '\n');

// inlocuireparbriz.ro
const used = {};
const ip = data.parbriz.map(({ p, a }) => {
  const category = ipCat(a.slug);
  const pool = IP_IMAGES[category];
  used[category] = (used[category] ?? -1) + 1;
  return {
    slug: a.slug, date: p.date, title: a.h1, category, primary_keyword: p.primary_keyword, search_volume: p.volume ?? 0,
    secondary_keywords: [], related_service: p.service_link, image: pool[used[category] % pool.length],
    seo_title: `${a.seo_title} | inlocuireparbriz.ro`, meta_description: a.meta_description, excerpt: a.excerpt,
    body: a.body_md.trim(), faq: a.faq,
  };
});
const json = JSON.stringify(ip, null, 1);
if (json.includes('\nJSON')) throw new Error('delimitator nowdoc în conținut');
fs.writeFileSync(TARGET.parbriz, `<?php\n\n/*\n * Calendarul editorial 2027 (generat la 08.12.2026 de docs/seo/blog-2027/merge.mjs, nu edita manual).\n * 52 de articole, câte unul pe săptămână, luni 07:00 (Europe/Bucharest), 14.12.2026 – 06.12.2027.\n */\n\nreturn json_decode(<<<'JSON'\n${json}\nJSON, true, 512, JSON_THROW_ON_ERROR);\n`);

// PeletiDeVanzare.ro: păstrează articolele programate existente, adaugă cele noi
const cur = JSON.parse(fs.readFileSync(TARGET.peleti, 'utf8'));
const have = new Set(cur.map((x) => x.slug));
const tagsFor = (s) => ['ghid', /brichet/.test(s) ? 'brichete' : /lemn/.test(s) && !/pelet/.test(s) ? 'lemne-de-foc' : 'peleti'];
for (const { p, a } of data.peleti) {
  if (have.has(a.slug)) continue;
  cur.push({ title: a.h1, slug: a.slug, description: a.meta_description, date: p.date, tags: tagsFor(a.slug), body: md2html(a.body_md), seoTitle: a.seo_title, faq: a.faq });
}
cur.sort((x, y) => x.date.localeCompare(y.date));
fs.writeFileSync(TARGET.peleti, JSON.stringify(cur, null, 2) + '\n');
console.log('\nScris:', Object.values(TARGET).join('\n       '));
