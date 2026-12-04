# LP Blueprint / Mini-site Framework

## Rekomendasi: blueprint, bukan HTML mentah

HTML langsung memang cepat, tetapi:
- tiap regenerate bisa mengubah struktur secara bebas,
- sulit divalidasi (H1 tunggal, section order, schema, mobile),
- tidak bisa dipakai ulang untuk tipe LP/framework lain,
- prompt AI menjadi sangat panjang dan rawan drift.

Blueprint adalah **kontrak struktur + fokus konten**. Plugin yang mengompilasi ke HTML. Hasilnya konsisten, bisa diuji, dan tetap bisa diregenerasi.

Blueprint **bukan**:
- `Frameworks` (AIDA/PAS/FAB dll) → mengurutkan pesan,
- `LpTemplate::MODELS` (editorial/split/pricing/minimal) → kulit visual.

Blueprint menjawab: *blok mana yang ditekankan dan seberapa dalam kontennya*.

## 5 blueprint

| Key | Label | Fokus |
|---|---|---|
| `saas_minisite` | SaaS Mini-site | Workflow, value grid, comparison, pricing 3 kartu, FAQ |
| `local_service` | Local Service | Klaim terikat wilayah, trust rail, 2 kolom, area coverage, contact |
| `product_launch` | Product Launch | Outcome produk, benefit cards, spec table, offer stack, garansi |
| `affiliate_review` | Affiliate Review | Disclosure dulu, verdict, pro/kontra, trade-off, CTA netral |
| `direct_response` | Direct Response | Satu janji, paragraf pendek, CTA berulang, proof, FAQ |

## Field & UI

- Campaign meta baru: `lp_blueprint` (default `saas_minisite`).
- UI: **Kerangka LP / Mini-site** di bagian Copywriting Framework, berupa select + 5 kartu mini-preview (hero, garis, 3 kotak, CTA).
- Save: `CampaignUI::save_meta_data()` → `LpBlueprint::clean()`.
- Render: root LP mendapat `lpg-lpb--<key>` dan `data-lp-blueprint="<key>"`.
- CSS: `public/css/lp-blueprints.css`, di-enqueue dan disisipkan ke preview document.

## Konten lebih dalam

`Prompts::build_lp()` kini:
- `max_tokens` 8192 → **12000**,
- menyisipkan `LP BLUEPRINT: "<label>"`, content focus, depth rule, emphasised blocks, dan CTA positions,
- kedalaman body per section: **180–300 kata** (dulu 120–220),
- mewajibkan minimal satu comparison, satu objection yang dijawab, dan satu next step per section bila relevan,
- tetap melarang harga/testimonial/award rekaan.

`Generator::generate_item()` mengirim `lp_blueprint_focus` ke prompt.

## Acceptance criteria

- 5 blueprint terdaftar; input tidak dikenal jatuh ke default.
- `lp_blueprint` ikut tersimpan & ternormalisasi di `get_campaign()`.
- Setiap blueprint merender class shell + atribut dan tetap satu H1.
- Prompt memuat blueprint dan aturan kedalaman baru.
- CSS shell untuk kelima blueprint tersedia.

## Tests

```text
test-zz-lp-blueprint.php → registry, render, prompt
test-zz-css-contract.php → shell CSS
php tests/run.php → 1120 passed, 0 failed
```
