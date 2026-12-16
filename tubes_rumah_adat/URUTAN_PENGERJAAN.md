# Panduan Urutan Pengerjaan Project — Search Engine Rumah Adat Sumatera Utara

> **Terakhir Diperbarui:** 26 November 2026 (Commit `774df70` — *Sinkronisasi penuh PR #54, PR #55, Ontologi Standar + OWL Reasoner, dan README*)

Dokumen ini menjadi **panduan status dan alur pengerjaan** untuk **Kelompok 07** agar seluruh anggota mengetahui:
1. **Tahap apa saja yang sudah selesai diimplementasikan**,
2. **Pembagian peran dan hasil kerja masing-masing anggota**,
3. **Kontrak file `.rq`, route Laravel, konfigurasi reasoner, serta tugas akhir menjelang demo & pengumpulan laporan PDF**.

---

## 1. Pembagian Peran Tim (Kelompok 07)

| Role | Nama | Fokus Utama | Output yang Sudah Terwujud |
| :--- | :--- | :--- | :--- |
| **Role 1** | **Jeli Alvonzo Laia** | Project Lead & Backend Integration | Integrasi `SparqlService`, Controller, Fuzzy/Typo & Singkatan, Live Search API, Ontologi Reasoner (`fuseki-reasoner.ttl` & `reasoning_demo.rq`), `README.md`, & PHPUnit (`16/16` lulus) |
| **Role 2** | **Chyntia R.A Hutabarat** | Ontology & RDF Dataset Engineer | Skema & dataset `ontology/rumah_adat.ttl` (`3.188 triples`, `7` kelas, `268` entitas, vocabulary `schema:`/`dct:`/`skos:`, aksioma OWL/RDFS lengkap) + validator `cek_ttl.py` |
| **Role 3** | **Vascha U. Lumbantoruan** | SPARQL Query & Semantic Logic Developer | Setup Apache Jena Fuseki serta koleksi query `.rq` (`stats.rq`, `filters.rq`, `detail.rq`, `search.rq`, `graph.rq`) lulus uji terhadap `ontology/rumah_adat.ttl` |
| **Role 4** | **Jona Vebrian Gultom** | UI/UX Designer & Frontend Utama | Tampilan responsif Beranda, Hasil Pencarian (+ badge *match path* & skor), serta Halaman Detail (+ panel relasi semantik & auto-foto lokal) |
| **Role 5** | **Patricia Putri J. S.** | Knowledge Graph, Rekomendasi & QA | Visualisasi interaktif Knowledge Graph `vis-network` (`/graph`, PR #54), navbar menu, Full-Card Clickable, & Rekomendasi *Rumah Adat Terkait* berbasis Property Graph (`related.rq`, PR #55) |

---

## 2. Alur Kerja Sistem & Status Pengerjaan

1. **Chyntia (`SELESAI ✅`):** Menyiapkan `ontology/rumah_adat.ttl` (`3.188 triples`, `7` kelas, `268` entitas) lengkap dengan vocabulary standar (`schema:`, `dct:`, `skos:`) dan aksioma OWL (`owl:TransitiveProperty`, `owl:SymmetricProperty`, `owl:inverseOf`, `rdfs:subClassOf`, `rdfs:subPropertyOf`); duplikat lama `dataset/rumah_adat.ttl` sudah dihapus.
2. **Vascha (`SELESAI ✅`):** Menyusun 5 query utama di `resources/sparql/` (`stats.rq`, `filters.rq`, `detail.rq`, `search.rq`, `graph.rq`) yang seluruhnya tervalidasi terhadap dataset resmi.
3. **Jeli (`SELESAI ✅`):** Membangun `App\Services\SparqlService` & `RumahAdatController`, menambahkan pencarian cerdas (koreksi typo *hybrid similarity*, ekspansi singkatan daerah/budaya, *Live Instant Search* `/api/search/live`), file reasoner `ontology/fuseki-reasoner.ttl` + `resources/sparql/reasoning_demo.rq` (pembuktian `17 → 42` rumah adat), `README.md` root & project, serta test suite (`16` tests / `152` assertions).
4. **Jona (`SELESAI ✅; OPSIONAL FOTO LOKAL`):** Menyelesaikan antarmuka `home.blade.php`, `search.blade.php`, dan `detail.blade.php` dengan data asli Fuseki serta *live search UI*; penambahan foto unik per rumah adat di `public/images/rumah-adat/{slug}.jpg` bersifat opsional.
5. **Patricia (`IMPLEMENTASI UI SELESAI ✅; SISA QA LIVE FUSEKI 🔥`):** Merilis visualisasi *Knowledge Graph* interaktif `vis-network` (`/graph` + `resources/js/app.js` pada PR #54), seluruh kartu pencarian klikable & sistem rekomendasi **"Rumah Adat Terkait"** berbasis *Property Graph* (`related.rq` pada PR #55). Tinggal verifikasi *live* end-to-end dengan server Fuseki aktif + dokumentasi hasil uji untuk laporan.

```mermaid
flowchart LR
    R2["Role 2: Chyntia [SELESAI ✅]<br/>ontology/rumah_adat.ttl (3.188 triples)"] --> R3["Role 3: Vascha [SELESAI ✅]<br/>5 Query .rq + Fuseki Setup"]
    R3 --> R1["Role 1: Jeli [SELESAI ✅]<br/>SparqlService, Fuzzy/Live API, Reasoner, README"]
    R4["Role 4: Jona [SELESAI ✅]<br/>UI Beranda, Search, & Detail"] --> R1
    R1 --> R5["Role 5: Patricia [SELESAI ✅]<br/>Knowledge Graph (/graph), Full-Card, & related.rq"]
    R5 --> QA["Semua Tim & Role 5 [TAHAP AKHIR 🔥]<br/>Uji Live Fuseki, Screenshot, & Foto Opsional"]
    QA --> DEMO["Final [MENJELANG DEADLINE 📄]<br/>Laporan PDF Bab 1-7 & Demo Dosen"]
```

---

## 3. Posisi Kita Sekarang

- **Sudah selesai (`✅`):**
  - Fondasi **Laravel 13.43.0 + PHP 8.4.12 + Tailwind CSS v4 + Vite 8** + `laravel/boost` & Pint + aset produksi `public/build/` terkompilasi (`public/hot` bersih).
  - **Ontologi RDF/OWL `ontology/rumah_adat.ttl`** (`3.188 triples`, `7` kelas, `268` entitas, vocabulary `schema:`/`dct:`/`skos:`, `12 ObjectProperty`, `9 DatatypeProperty`, aksioma `owl:TransitiveProperty`, `owl:SymmetricProperty`, `owl:inverseOf`, `0` error di `dataset/cek_ttl.py`) dan penghapusan file usang `dataset/rumah_adat.ttl`.
  - **Konfigurasi Reasoner & Bukti Inferensi:** `ontology/fuseki-reasoner.ttl` (`OWLFBRuleReasoner`, endpoint `/rumah_adat_reasoned/query`) dan `resources/sparql/reasoning_demo.rq` (teruji via `owlrl`: *asserted* `17` → *OWL RL reasoned* `42` rumah adat).
  - **7 File Query SPARQL di `resources/sparql/`:** `stats.rq`, `filters.rq`, `detail.rq`, `search.rq`, `graph.rq`, `related.rq` (PR #55), dan `reasoning_demo.rq`.
  - **Backend Laravel Lengkap:** `App\Services\SparqlService`, `RumahAdatController`, 6 route (`routes/web.php`), pencarian typo/singkatan + Cache `ontology_dictionary`, `/api/search/live`, `getRelatedHouses()` (*Property Graph*), & `/api/graph`.
  - **Frontend Lengkap:** Beranda + *live dropdown* (`home.blade.php`), pencarian + filter dinamis + *full-card clickable* (`search.blade.php`), profil detail + *"Rumah Adat Terkait"* (`detail.blade.php`), serta visualisasi *Knowledge Graph* interaktif `vis-network` (`graph.blade.php` + `resources/js/app.js` + navbar `layouts/app.blade.php`).
  - **Dokumentasi & Pengujian:** Root [`../README.md`](../README.md), [`README.md`](README.md), serta `php artisan test` (**`16` tests / `152` assertions** lulus).
- **Yang harus diselesaikan sekarang (`⏳`):**
  - Menyalakan server **Apache Jena Fuseki** lokal (`http://localhost:3030`) dengan dataset `/rumah_adat` dan `/rumah_adat_reasoned` untuk **pengujian live di browser** dan mengambil tangkapan layar hasil demo & reasoning untuk **Laporan PDF Bab 1–7 + Lampiran**.
  - *(Opsional)* Mengisi koleksi foto per rumah adat ke `public/images/rumah-adat/{slug}.jpg`.

---

## 4. Ringkasan Tahapan Proyek (Fase 0 – Fase 7)

### FASE 0 — Persiapan Awal & Fondasi Proyek `[STATUS: SUDAH SELESAI ✅]`
- Kerangka Laravel 13, Tailwind CSS v4, Vite 8, `vis-network`, dan layout utama (`layouts/app.blade.php`) siap dan aset produksi sudah ter-build di `public/build/`.

### FASE 1 — Kontrak Data, Route, & Skema Ontologi `[STATUS: SUDAH SELESAI ✅]`
1. **6 Route Aktif (`routes/web.php`):**
   - `GET /` → `home` (`RumahAdatController@index`)
   - `GET /search` → `search` (`RumahAdatController@search`)
   - `GET /api/search/live` → `api.search.live` (`RumahAdatController@liveSearch`)
   - `GET /detail/{slug}` → `detail` (`RumahAdatController@detail`) *(URL `/detail/{slug}`)*
   - `GET /graph` → `graph` (`RumahAdatController@graph`)
   - `GET /api/graph` → `api.graph` (`RumahAdatController@apiGraph`)
2. **7 Kelas Inti & `268` Entitas di `ontology/rumah_adat.ttl`:**
   - `ra:RumahAdat` (`42`, `rdfs:subClassOf schema:LandmarksOrHistoricalBuildings`), `ra:Suku` (`15`), `ra:Marga` (`107`), `ra:BahasaDaerah` (`13`, `rdfs:subClassOf schema:Language`), `ra:Wilayah` (`61`, `rdfs:subClassOf schema:AdministrativeArea`), `ra:Tradisi` (`17`, `rdfs:subClassOf schema:Event`), `ra:Ornamen` (`13`, `rdfs:subClassOf schema:VisualArtwork`).
3. **12 Object Properties & 9 Datatype Properties + Vocabulary Standar (`schema:`, `dct:`, `skos:`):**
   - Object: `ra:berasalDariWilayah` (`rdfs:subPropertyOf schema:containedInPlace`), `ra:bagianDariWilayah` (`owl:TransitiveProperty`), `ra:dimilikiOlehSuku`, `ra:memilikiRumahAdat` (`owl:inverseOf ra:dimilikiOlehSuku`), `ra:memilikiMarga`, `ra:menggunakanBahasa`, `ra:memilikiOrnamen`, `ra:memilikiTradisi`, `ra:menuturkanBahasa`, `ra:bagianDariSuku`, `ra:berkerabatDenganMarga` (`owl:SymmetricProperty`), `ra:berkerabatDenganSuku` (`owl:SymmetricProperty`).
   - Datatype pada `RumahAdat`/`owl:Thing`: `ra:nama` (`rdfs:subPropertyOf schema:name, rdfs:label`), `ra:namaAlternatif` (`rdfs:subPropertyOf skos:altLabel`), `ra:sejarah` (`rdfs:subPropertyOf dct:description`), `ra:fungsi`, `ra:ciriArsitektur`, `ra:bentukAtap`, `ra:bahanBangunan`, `ra:maknaFilosofis`, `ra:referensi`.

### FASE 2 — Pengolahan Data & Validasi `ontology/rumah_adat.ttl` `[STATUS: SUDAH SELESAI ✅]`
- Dataset final `ontology/rumah_adat.ttl` (**`3.188` triples**) lolos `python dataset/cek_ttl.py` (`0` error), dan file lama `dataset/rumah_adat.ttl` telah dihapus bersih.

### FASE 3 — UI Dasar Beranda, Search, & Detail `[STATUS: SUDAH SELESAI ✅]`
- Halaman `home.blade.php`, `search.blade.php`, dan `detail.blade.php` selesai dibangun dengan palet heritage (`#192235`, `#B51A28`, `#FFA586`, `#FFF9F5`, `#FFF4ED`).

### FASE 4 — Setup Apache Jena Fuseki, 7 Query SPARQL, & Reasoner `[STATUS: SUDAH SELESAI ✅]`
- **7 File Query (`resources/sparql/`):**
  - `stats.rq`: menghitung jumlah entitas 7 kelas (`7` baris).
  - `filters.rq`: menarik `226` opsi filter sidebar.
  - `detail.rq`: menarik `9` atribut datatype + `6` `GROUP_CONCAT` relasi (`42/42` rumah).
  - `search.rq`: query pencarian *multi-hop* 11 cabang `UNION` (skor `55`–`100`) + `?matchPath`.
  - `graph.rq`: triplet graf 7 kelas (`LIMIT 600`, bebas TBox).
  - `related.rq`: rekomendasi *Property Graph* 8 cabang `UNION` berbobot (`35`, `25`, `20`, `20`, `18`, `15`, `12`, `12`).
  - `reasoning_demo.rq`: uji *Before vs After Reasoning* (`17` → `42` rumah adat).
- **Konfigurasi Reasoner Fuseki:** `ontology/fuseki-reasoner.ttl` (`OWLFBRuleReasoner` untuk `/rumah_adat_reasoned/query`).

### FASE 5 — Integrasi Backend, Pencarian Cerdas, & Rekomendasi Graf `[STATUS: SUDAH SELESAI ✅]`
- `App\Services\SparqlService` terhubung penuh ke Fuseki (dengan *graceful fallback* jika offline), mendukung koreksi typo multi-kata & akronim daerah (`ontology_dictionary` cache), *live search* `/api/search/live`, rekomendasi `getRelatedHouses()`, serta `/api/graph` (penuh & fokus `?focus=`/`?q=`).

### FASE 6 — Knowledge Graph Interaktif & Penyempurnaan UI/UX `[STATUS: SUDAH SELESAI ✅]`
- **PR #54:** Halaman `/graph` (`graph.blade.php` + `resources/js/app.js` dengan `vis-network`) dilengkapi legenda 7 kelas klikable, kontrol zoom/fit/fisika, filter fokus & kata kunci, dan panel inspektor node + tautan ke detail/pencarian, serta menu **Knowledge Graph** di `layouts/app.blade.php`.
- **PR #55:** Seluruh card rumah adat di `search.blade.php` (SSR maupun JS `renderCards()`) dapat diklik langsung ke `/detail/{slug}`, dan halaman `detail.blade.php` menampilkan section **05 — Related Heritage (`Rumah Adat Terkait`)** berbasis rekomendasi *Property Graph*.

### FASE 7 — Verifikasi Otomatis, Dokumentasi, Uji Live, & Pengumpulan `[STATUS: PENGUJIAN OTOMATIS SELESAI ✅ — SISA UJI LIVE & LAPORAN ⏳]`
1. **Sudah selesai (`✅`):**
   - `php artisan test` lulus **`16` tests (`152` assertions)** via `Http::fake`.
   - `python dataset/cek_ttl.py` lulus (`3.188` triples, `0` error).
   - `README.md` (root repo & `tubes_rumah_adat/`) diperbarui lengkap.
   - `npm run build` selesai dan `public/hot` sudah bersih.
2. **Sisa tugas akhir (`⏳`):**
   - Nyalakan Fuseki live (`/rumah_adat` & `/rumah_adat_reasoned`) + `php artisan serve`, lakukan QA langsung seluruh fitur di browser (termasuk uji query `reasoning_demo.rq` di kedua dataset Fuseki).
   - *(Opsional)* Tambahkan koleksi foto `{slug}.jpg` di `public/images/rumah-adat/`.
   - Susun **Laporan Tugas Besar (Bab 1–7 + Lampiran)** beserta screenshot aplikasi, graf `/graph`, dan bukti *Before vs After Reasoning*, lalu siapkan demo dosen.

---

## 5. Ringkasan Cepat: "Sekarang Saya Harus Ngapain?"

| Anggota | Yang Sudah Selesai ✅ | Tugas Terakhir Menjelang Demo & Laporan 🔥 |
|---|---|---|
| **Chyntia** | `ontology/rumah_adat.ttl` (`3.188 triples`), vocabulary `schema:`/`dct:`/`skos:`, aksioma OWL/RDFS, penghapusan `dataset/rumah_adat.ttl` | Siapkan ringkasan skema 7 kelas, `12 ObjectProperty`, `9 DatatypeProperty`, dan statistik data untuk **Bab 2 & Bab 3 Laporan** |
| **Vascha** | 5 file `.rq` inti (`stats`, `filters`, `detail`, `search`, `graph`) + kesiapan query Fuseki | Jalankan demo query di Fuseki `/rumah_adat` vs `/rumah_adat_reasoned` (`reasoning_demo.rq`) & ambil screenshot **Bab 5** |
| **Jeli** | `SparqlService`, Controller, Fuzzy/Abbreviation, Live Search, `fuseki-reasoner.ttl`, `README.md`, `16/16` PHPUnit | Pastikan Fuseki + `php artisan serve` berjalan mulus di laptop demo & koordinasi finalisasi branch `main` |
| **Jona** | UI Beranda, `/search`, & `/detail/{slug}` tersambung data asli tanpa dummy | *(Opsional)* Tambah foto lokal di `public/images/rumah-adat/{slug}.jpg` + bantu rapikan tampilan/screenshot untuk laporan |
| **Patricia Putri** | Visualisasi Knowledge Graph (`/graph`, PR #54), Full-Card Search & Rekomendasi *Rumah Adat Terkait* (`related.rq`, PR #55) | Lakukan **QA akhir end-to-end di browser saat Fuseki menyala** (cek Search, Detail, Rekomendasi, & Console `/graph`) dan dokumentasikan hasilnya |
