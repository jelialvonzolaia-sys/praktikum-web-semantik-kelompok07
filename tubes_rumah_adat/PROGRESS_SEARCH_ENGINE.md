# Analisis Progress Fitur Search Engine — Rumah Adat Sumatera Utara

> **Tanggal Audit:** 26 November 2026  
> **Lokasi Proyek:** `tubes_rumah_adat/` (Repository `web-semantik-kelompok07`)  
> **Commit Terakhir:** `774df70` (*docs: update root README with ontology, reasoner, and setup guide* — termasuk merge PR #54, PR #55, pembaruan ontologi + reasoner, dan pembaruan README)

---

## 1. Ringkasan Eksekutif

Berdasarkan pemeriksaan langsung terhadap kondisi aktual repositori `tubes_rumah_adat/` per commit `774df70`:

- **Seluruh fitur inti aplikasi Web Semantik telah selesai diimplementasikan (`✅`):**
  1. **Fondasi Aplikasi & Validator:** Laravel `13.43.0` + PHP `8.4.12` + Tailwind CSS `^4.0` + Vite `^8.0` + validator Python `rdflib 7.6.0` (`dataset/cek_ttl.py`) + Laravel Boost/Pint & PHPUnit `12.5.45`.
  2. **Ontologi & Knowledge Graph RDF/OWL ([`ontology/rumah_adat.ttl`](ontology/rumah_adat.ttl)):** Final dan valid (`3.188 triples` *asserted*, `0` error di `cek_ttl.py`). Memuat `7` kelas inti, `268` entitas unik (`42 RumahAdat`, `15 Suku`, `107 Marga`, `61 Wilayah`, `17 Tradisi`, `13 Ornamen`, `13 BahasaDaerah`), `12 owl:ObjectProperty`, `9 owl:DatatypeProperty`, pemakaian ulang vocabulary standar (`schema:`, `dct:`, `skos:`), serta aksioma OWL/RDFS (`owl:TransitiveProperty`, `owl:SymmetricProperty`, `owl:inverseOf` pada `ra:memilikiRumahAdat`, `rdfs:subClassOf`, `rdfs:subPropertyOf`).
  3. **Konfigurasi Reasoner & Bukti Inferensi ([`ontology/fuseki-reasoner.ttl`](ontology/fuseki-reasoner.ttl) & [`resources/sparql/reasoning_demo.rq`](resources/sparql/reasoning_demo.rq)):** Assembler Apache Jena Fuseki (`ja:RDFDataset` + `OWLFBRuleReasoner`) untuk endpoint `/rumah_adat_reasoned/query` sudah tersedia. Pengujian *before vs after* (`owlrl.OWLRL_Semantics`) membuktikan peningkatan dari **`17` → `42` rumah adat** (`+27` triple transitif `ra:bagianDariWilayah`), **`+42` triple invers** `ra:memilikiRumahAdat`, dan **`+3.025` triple inferensi** total dengan `0` error konsistensi.
  4. **7 File Query SPARQL di `resources/sparql/`:** `stats.rq`, `filters.rq`, `detail.rq`, `search.rq`, `graph.rq`, `related.rq` (PR #55), dan `reasoning_demo.rq` seluruhnya valid dan teruji.
  5. **Backend Laravel ↔ Fuseki (`app/Services/SparqlService.php`, `RumahAdatController.php`, `routes/web.php`):**
     - Seluruh `6` route aktif (`/`, `/search`, `/api/search/live`, `/detail/{slug}`, `/graph`, `/api/graph`) terhubung langsung ke Fuseki tanpa data dummy.
     - Pencarian semantik *multi-hop* (`search.rq`), koreksi typo gabungan (`resolveTypoKeyword`, `calculateHybridSimilarity`: Damerau-Levenshtein, Sorted-Character Levenshtein, `similar_text`, `metaphone`), ekspansi singkatan/akronim wilayah & budaya (`expandAbbreviation` + cache `ontology_dictionary`), rekomendasi rumah adat terkait berbasis *Property Graph* (`getRelatedHouses()`), serta penyedia graf JSON (`getGraphData()`).
  6. **Frontend & Visualisasi Lengkap:**
     - **Beranda ([`home.blade.php`](resources/views/pages/home.blade.php)):** Statistik real-time Fuseki, *Live Instant Search Dropdown*, *Quick Explore Wilayah*, dan kartu *Cultural Discovery*.
     - **Pencarian ([`search.blade.php`](resources/views/pages/search.blade.php)):** Filter dinamis 6 kategori, banner koreksi typo/singkatan, badge *Alasan kecocokan (`matchPaths`)* & skor relevansi, *Live Search* real-time (`250ms` debounce), serta **seluruh area card clickable** ke `/detail/{slug}` (SSR maupun hasil JS `renderCards()`).
     - **Halaman Detail ([`detail.blade.php`](resources/views/pages/detail.blade.php)):** Atribut historis/arsitektural lengkap, panel relasi klikable, ringkasan Knowledge Graph, tautan `/graph?focus={slug}`, serta section **05 — Related Heritage (`Rumah Adat Terkait`)** berbasis rekomendasi *Property Graph* dengan skor graf, badge alasan relasi, dan seluruh kartu clickable.
     - **Knowledge Graph Interaktif ([`graph.blade.php`](resources/views/pages/graph.blade.php), [`resources/js/app.js`](resources/js/app.js), [`layouts/app.blade.php`](resources/views/layouts/app.blade.php)):** Visualisasi `vis-network` 7 warna/bentuk kelas, kontrol zoom/fit/fisika, legenda filter klikable, filter fokus entitas & kata kunci, serta panel inspektor node + relasi tetangga.
  7. **Dokumentasi & Pengujian Otomatis:** `README.md` di root repo dan `tubes_rumah_adat/README.md` telah diperbarui lengkap; file lama `dataset/rumah_adat.ttl` telah dihapus; aset produksi `public/build/` terkompilasi; `php artisan test` lulus **16 tests / 152 assertions**.

- **Yang Tersisa Menjelang Pengumpulan Laporan & Demo Dosen (`⏳`):**
  1. **Pengujian Live End-to-End dengan Apache Jena Fuseki** (dataset `/rumah_adat` dan `/rumah_adat_reasoned`) sekaligus pengambilan tangkapan layar aplikasi & *before vs after reasoning* untuk **Bab 5 & Lampiran Laporan PDF**.
  2. *(Opsional)* Penambahan koleksi foto lokal tiap rumah adat di `public/images/rumah-adat/{slug}.jpg` (saat ini baru tersedia `hero-rumah-adat.jpeg`).
  3. **Finalisasi Laporan Tugas Besar PDF (Bab 1–7 + Lampiran)** dan checklist QA (`QA_CHECKLIST.md` bila diperlukan untuk arsip kelompok).

---

## 2. Peta Tahapan Progress Fitur Search Engine

| Tahap | Nama Tahapan | Status | Kondisi Aktual di Codebase (`774df70`) |
| :--- | :--- | :---: | :--- |
| **Tahap 1** | Setup Proyek & Toolchain | **Selesai ✅** | Laravel `13.43.0`, PHP `8.4.12`, Vite `^8.0.0`, Tailwind CSS `^4.0.0`, `vis-network ^10.1.5`, SQLite, Laravel Boost/Pint, PHPUnit `12.5.45`, Python `rdflib 7.6.0` & `owlrl`. |
| **Tahap 2** | Ontologi & Dataset RDF/OWL | **Selesai ✅** | `ontology/rumah_adat.ttl` valid (`3.188 triples`, `7` kelas, `268` entitas, `schema:`/`dct:`/`skos:`, `owl:TransitiveProperty`, `owl:SymmetricProperty`, `owl:inverseOf`, `rdfs:subClassOf`, `rdfs:subPropertyOf`) + `ontology/fuseki-reasoner.ttl`. |
| **Tahap 3** | Query SPARQL (`.rq`) & Reasoning | **Selesai ✅** | `7` file `.rq` di `resources/sparql/` (`stats`, `filters`, `detail`, `search`, `graph`, `related`, `reasoning_demo`) lulus validasi terhadap graf *asserted* maupun *OWL RL closure*. |
| **Tahap 4** | Integrasi Backend, Fuzzy & Rekomendasi | **Selesai ✅** | `SparqlService.php`, `RumahAdatController.php`, & `routes/web.php` (6 route) lengkap dengan multi-hop search, fuzzy/abbreviation engine, live JSON search, graph API, dan rekomendasi Property Graph. |
| **Tahap 5** | UI Beranda, Search, Detail & Graph | **Selesai ✅** | `home.blade.php`, `search.blade.php` (live search + full-card clickable), `detail.blade.php` (profil + `Rumah Adat Terkait`), `graph.blade.php` + `app.js` (`vis-network` 7 kelas), dan navbar `layouts/app.blade.php` selesai. |
| **Tahap 6** | Dokumentasi & Automated Testing | **Selesai ✅** | `README.md` (root & `tubes_rumah_adat/`), penghapusan duplikat `dataset/rumah_adat.ttl`, build `public/build/`, `cek_ttl.py` (`0` error), & `php artisan test` (`16/16` lulus, `152` assertions). |
| **Tahap 7** | Uji Live Fuseki, Laporan PDF & Demo | **Tahap Akhir ⏳** | Menjalankan Fuseki live (`/rumah_adat` & `/rumah_adat_reasoned`), verifikasi skenario QA langsung di browser, ambil screenshot laporan Bab 1–7, & *(opsional)* foto lokal rumah adat. |

---

## 3. Audit Terbaru: Daftar 7 File Query SPARQL (`resources/sparql/`)

Seluruh file `.rq` sudah disinkronkan dengan `ontology/rumah_adat.ttl` (`3.188 triples`) dan diverifikasi terhadap graf *asserted* maupun *OWL RL closure*:

| File | Pemanggil Backend | Hasil Uji | Catatan Teknis |
| :--- | :--- | :---: | :--- |
| **`stats.rq`** | `SparqlService::getStats()` | **Lulus (`7` baris)** | Menghitung tepat `42 RumahAdat`, `15 Suku`, `107 Marga`, `61 Wilayah`, `17 Tradisi`, `13 Ornamen`, `13 BahasaDaerah` (identik di *asserted* & *closure*). |
| **`filters.rq`** | `SparqlService::getFilterOptions()` | **Lulus (`226` baris)** | Mengembalikan seluruh opsi filter `suku`, `wilayah`, `tradisi`, `ornamen`, `bahasa`, dan `marga` (identik di *asserted* & *closure*). |
| **`detail.rq`** | `SparqlService::getDetail()` | **Lulus (`42/42` rumah)** | Menarik `9` atribut datatype + `6` relasi `GROUP_CONCAT` untuk tiap entitas `RumahAdat`. |
| **`search.rq`** | `SparqlService::search()` | **Lulus (`Multi-hop`)** | 11 cabang `UNION` (skor `55`–`100`) mencakup nama rumah, marga langsung/kerabat, nama alternatif, suku langsung/kerabat, wilayah transitif, bahasa, tradisi, ornamen, serta atribut deskripsi. |
| **`graph.rq`** | `SparqlService::getGraphData()` | **Lulus (`600` baris)** | Triplet 7 kelas domain (`LIMIT 600`), prioritas node `RumahAdat`, bebas noise TBox (identik di *asserted* & *closure*). |
| **`related.rq`** | `SparqlService::getRelatedHouses()` | **Lulus (`PR #55`)** | Rekomendasi berbasis *Property Graph* 8 cabang `UNION` berbobot (`Suku` `35`, `Wilayah serumpun` `25` non-provinsi, `Ornamen` `20`, `Tradisi` `20`, `Marga` `18`, `Bahasa` `15`, `Suku/Marga berkerabat` `12`); mengembalikan `147` baris kandidat untuk rumah default. |
| **`reasoning_demo.rq`** | *(Demo / Uji Bab 5)* | **Lulus (`17 → 42`)** | Pembuktian inferensi transitif `ra:bagianDariWilayah` (`17` sebelum reasoning → `42` sesudah reasoning), `owl:inverseOf ra:memilikiRumahAdat`, `rdfs:subClassOf schema:LandmarksOrHistoricalBuildings`, & `ra:berkerabatDenganMarga`. |

*(Query inline tambahan di `SparqlService.php`: `getFeaturedRegions()`, `fetchOntologyDictionary()`, `buildBrowseQuery()`, dan `buildFocusedGraphQuery()`.)*

---

## 4. Audit Lingkungan, Route, & Kebersihan Repositori

- **Routing (`routes/web.php`):** `6` route aktif (`/`, `/search`, `/api/search/live`, `/detail/{slug}`, `/graph`, `/api/graph`) teruji melalui `Tests\Feature\RumahAdatSparqlTest` (`16` tests, `152` assertions, lolos).
- **Aset & Environment:**
  - `public/build/manifest.json` tersedia (`npm run build` sudah dijalankan).
  - `public/hot` sudah tidak ada (`False`), sehingga `php artisan serve` langsung memakai bundel produksi tanpa memerlukan Vite dev server.
  - Salinan lama `dataset/rumah_adat.ttl` sudah dihapus bersih; sumber data tunggal adalah `ontology/rumah_adat.ttl` (`3.188 triples`).
  - Foto di `public/images/rumah-adat/`: baru terdapat `hero-rumah-adat.jpeg` (foto khusus per rumah adat masih opsional).

---

## 5. Langkah Terakhir Menjelang Pengumpulan & Demo

1. **Uji Live Browser dengan Fuseki:**
   - Jalankan Fuseki untuk `/rumah_adat` (`ontology/rumah_adat.ttl`) dan `/rumah_adat_reasoned` (`fuseki-server --config=ontology/fuseki-reasoner.ttl`).
   - Jalankan `php artisan serve` lalu uji langsung seluruh alur di `http://127.0.0.1:8000` (Beranda, Live Search, Koreksi Typo/Singkatan, Klik Kartu ke Detail, Rekomendasi *Rumah Adat Terkait*, dan Knowledge Graph `/graph`).
2. **Penyusunan Laporan Tugas Besar (Bab 1–7 + Lampiran):**
   - Ambil tangkapan layar aplikasi, visualisasi graf `/graph`, dan perbandingan hasil `reasoning_demo.rq` di `/rumah_adat` (`17` rumah) vs `/rumah_adat_reasoned` (`42` rumah).
3. *(Opsional)* Lengkapi foto `{slug}.jpg` di `public/images/rumah-adat/` jika ingin menampilkan gambar unik di kartu pencarian, detail, dan rekomendasi terkait.
