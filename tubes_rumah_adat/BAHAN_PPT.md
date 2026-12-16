# Bahan Presentasi (PPT) — Tugas Besar Web Semantik

> **Target Durasi Presentasi:** 10–15 Menit (12 Slide: ±45–75 detik/slide + Demo Live 3–4 menit)  
> **Palet Warna Rekomendasi (Sinkron dengan UI Aplikasi):** Navy `#192235` • Merah Ulos `#B51A28` • Peach/Gold `#FFA586` • Krim Hangat `#FFF9F5`  
> **Sumber Data:** Seluruh angka, nama file, kelas, properti, dan hasil pengujian pada dokumen ini diekstrak langsung dari repositori aktual `tubes_rumah_adat/` (commit `774df70`).

---

## Ringkasan Pembagian Waktu Presentasi

| Slide | Topik | Estimasi Waktu |
|---|---|---:|
| Slide 1–3 | Sampul, Latar Belakang & Masalah, Alasan Web Semantik vs RDBMS | 2,5 menit |
| Slide 4–6 | Desain Ontologi (`rumah_adat.ttl`), Keputusan Pemodelan, & Statistik RDF Aktual | 3,0 menit |
| Slide 7–9 | Arsitektur Sistem, 7 Query SPARQL, & Bukti Inferensi (*Before vs After Reasoning*) | 3,5 menit |
| Slide 10–12 | Fitur Cerdas, Pengujian & Keterbatasan, Kesimpulan & Alur Demo Live | 4,0 menit |

---

## Slide 1 — Sampul (Cover)

### Judul Slide
**Semantic Search Engine Rumah Adat Sumatera Utara**  
*Penelusuran Pengetahuan Budaya Nusantara Berbasis Ontologi OWL, SPARQL, dan Apache Jena Fuseki*

### Poin-poin Utama di Layar
- **Kelompok 07 — Program Studi S-1 Teknologi Informasi**  
  Fakultas Ilmu Komputer dan Teknologi Informasi (Fasilkom-TI), **Universitas Sumatera Utara**
- **Anggota Kelompok:**
  1. **Jeli Alvonzo Laia** (`251402101`)
  2. **Patricia Putri Josephine Situmeang** (`251402119`)
  3. **Vascha U. Lumbanturuan** (`251402125`)
  4. **Chyntia R.A Hutabarat** (`251402002`)
  5. **Jona Vebrian Gultom** (`251402084`)
- **Repositori GitHub:** `https://github.com/jelialvonzolaia-sys/web-semantik-kelompok07`

### Saran Visual / Tangkapan Layar (Screenshot)
- Gunakan latar gelap navy `#192235` dengan aksen garis gradien `#B51A28` → `#FFA586` (menyerupai Hero Section aplikasi) dan tempelkan **screenshot halaman Beranda (`http://127.0.0.1:8000`)** di sisi kanan/latar transparan bersama logo USU.

### Catatan Pembicara (*Speaker Notes*)
> *"Selamat pagi/siang Bapak/Ibu dosen dan rekan-rekan. Kami dari Kelompok 07 S-1 Teknologi Informasi USU akan mempresentasikan project Tugas Besar Web Semantik berjudul **Semantic Search Engine Rumah Adat Sumatera Utara**—sebuah mesin pencari pengetahuan budaya dan visualisasi Knowledge Graph berbasis ontologi OWL, query SPARQL, dan Apache Jena Fuseki."*

---

## Slide 2 — Latar Belakang, Masalah yang Diselesaikan, & Target Pengguna

### Judul Slide
**Latar Belakang, Permasalahan, & Target Pengguna**

### Poin-poin Utama di Layar
- **Latar Belakang:**
  - Sumatera Utara memiliki beragam warisan arsitektur rumah adat (Batak Toba, Karo, Simalungun, Pakpak, Mandailing, Angkola, Nias, Melayu, Pesisir) yang saling terhubung erat melalui **suku, marga, bahasa daerah, tradisi, ornamen, dan wilayah geografis**.
- **Masalah yang Diselesaikan:**
  1. **Informasi Terfragmentasi:** Pengetahuan sejarah, arsitektur, dan adat tersebar terpisah tanpa keterkaitan terstruktur.
  2. **Pencarian Teks Biasa Gagal Menangkap Relasi Budaya:** Pengguna yang mencari berdasarkan **marga kerabat** (mis. `"Laia"` → kerabat `Gulö`, `Halawa`, `Harefa`), **wilayah induk** (`"Kabupaten Tapanuli Selatan"` → `Sipirok`), atau **singkatan lokal** (`tapteng`, `dnt`) sering mendapat hasil nol.
  3. **Tidak Ada Peta Relasi Interaktif:** Sulit melihat bagaimana satu rumah adat terhubung dengan suku lain, tradisi, maupun ornamen yang sama.
- **Target Pengguna:**
  - Peneliti & akademisi budaya/arsitektur Nusantara
  - Pelajar, mahasiswa, dan masyarakat umum Sumatera Utara
  - Wisatawan & pengelola/kurator informasi pariwisata daerah

### Saran Visual / Tangkapan Layar (Screenshot)
- Tampilkan kolase **2 tangkapan layar aplikasi**: (1) hasil `/search?q=Laia` yang menyorot badge **"Alasan kecocokan: Marga langsung & Marga berkerabat"**, dan (2) potongan graf `/graph` yang memperlihatkan node saling terhubung.

### Catatan Pembicara (*Speaker Notes*)
> *"Sering kali orang hanya tahu nama marga, singkatan kabupaten seperti 'tapteng', atau nama upacara adat seperti 'Maena', tetapi belum tahu rumah adat apa yang terkait dengannya. Pencarian berbasis kata kunci biasa gagal menjawab hubungan semacam ini karena tidak memahami makna dan relasi antar-entitas budaya di baliknya. Sistem ini hadir untuk menjembatani celah tersebut bagi peneliti, pelajar, hingga masyarakat umum."*

---

## Slide 3 — Mengapa Web Semantik? (Keunggulan vs RDBMS / SQL Biasa)

### Judul Slide
**Mengapa Web Semantik? Keunggulan Multi-Hop & Inferensi OWL vs RDBMS/SQL**

### Poin-poin Utama di Layar

| Aspek Perbandingan | RDBMS / SQL Konvensional | Web Semantik (RDF/OWL + SPARQL) |
|---|---|---|
| **Penelusuran *Multi-Hop* & Hierarki** | Butuh banyak `JOIN` tabel penghubung atau *Recursive CTE* yang kaku | Cukup 1 baris *SPARQL Property Path*: `ra:berasalDariWilayah/(ra:bagianDariWilayah)*` & `UNION` 11 jalur |
| **Penalaran / Inferensi (*Reasoning*)** | Data bersifat pasif; hanya mengembalikan baris yang ditulis eksplisit | Reasoner OWL/RDFS menurunkan **fakta baru otomatis** (`owl:TransitiveProperty`, `owl:SymmetricProperty`, `owl:inverseOf`) |
| **Keterhubungan & Explainability** | Hasil hanya daftar baris; alasan relasi sulit dijelaskan | Menghasilkan jalur semantik **`matchPaths`** & skor rekomendasi graf secara transparan |
| **Fleksibilitas & Interoperabilitas** | Perubahan relasi baru menuntut migrasi skema/kolom baru | Skema graf fleksibel & langsung terhubung dengan vocabulary global (`schema:`, `dct:`, `skos:`) |

### Saran Visual / Tangkapan Layar (Screenshot)
- Buat **diagram jalur 3-hop RDF** di sisi kanan:
  - `(ra:Bagas Godang Panyabungan Tonga)` —`ra:berasalDariWilayah`→ `(ra:Desa Panyabungan Tonga)` —`ra:bagianDariWilayah`→ `(ra:Kab. Mandailing Natal)` —`ra:bagianDariWilayah`→ `(ra:Sumatera Utara)`
  - Tambahkan badge perbandingan: *"SQL butuh Recursive CTE & banyak JOIN ↔ SPARQL cukup 1 Property Path / OWL Transitive Reasoner"*.

### Catatan Pembicara (*Speaker Notes*)
> *"Jika menggunakan database relasional biasa, menelusuri relasi bertingkat seperti dari rumah adat ke desa, lalu ke kabupaten, hingga ke provinsi—atau mencari kekerabatan marga dan suku dua arah—memerlukan banyak JOIN dan query rekursif yang kompleks. Dengan Web Semantik berbasis RDF/OWL dan SPARQL, relasi antar-entitas dimodelkan secara alami sebagai graf sehingga penelusuran multi-hop dan penalaran otomatis berjalan jauh lebih ekspresif serta dapat menjelaskan alasan kecocokan datanya."*

---

## Slide 4 — Desain Ontologi (`ontology/rumah_adat.ttl`)

### Judul Slide
**Desain Ontologi: 7 Kelas, Relasi, Vocabulary Standar, & Aksioma OWL**

### Poin-poin Utama di Layar
- **7 Kelas Inti (`owl:Class`) & Pemetaan `rdfs:subClassOf`:**
  - `ra:RumahAdat` ⊑ `schema:LandmarksOrHistoricalBuildings`
  - `ra:Wilayah` ⊑ `schema:AdministrativeArea`
  - `ra:BahasaDaerah` ⊑ `schema:Language`
  - `ra:Tradisi` ⊑ `schema:Event`
  - `ra:Ornamen` ⊑ `schema:VisualArtwork`
  - `ra:Suku` dan `ra:Marga`
- **Properti Ontologi (`12 ObjectProperty` + `9 DatatypeProperty`):**
  - *Relasi Utama (`ObjectProperty`):* `dimilikiOlehSuku`, `memilikiRumahAdat`, `berasalDariWilayah`, `memilikiMarga`, `menggunakanBahasa`, `memilikiTradisi`, `memilikiOrnamen`, `menuturkanBahasa`, `bagianDariSuku`, `bagianDariWilayah`, `berkerabatDenganMarga`, `berkerabatDenganSuku`.
  - *Atribut Teks (`DatatypeProperty`):* `nama`, `namaAlternatif`, `sejarah`, `fungsi`, `ciriArsitektur`, `bentukAtap`, `bahanBangunan`, `maknaFilosofis`, `referensi`.
- **Vocabulary Standar yang Dipakai Ulang:**
  - **`schema:`** (`schema:containedInPlace`, `schema:name`, & 5 kelas `schema.org`)
  - **`dct:`** (`dct:title`, `dct:description`, `dct:creator`, `dct:created`; `ra:sejarah` ⊑ `dct:description`)
  - **`skos:`** (`ra:namaAlternatif` ⊑ `skos:altLabel`) + **`rdfs:label`**
- **Aksioma OWL & RDFS:**
  - `owl:TransitiveProperty` (`ra:bagianDariWilayah`)
  - `owl:SymmetricProperty` (`ra:berkerabatDenganMarga`, `ra:berkerabatDenganSuku`)
  - `owl:inverseOf` (`ra:memilikiRumahAdat` ≡ `(ra:dimilikiOlehSuku)⁻¹`)
  - `rdfs:subClassOf`, `rdfs:subPropertyOf`, `rdfs:domain`, `rdfs:range`

### Saran Visual / Tangkapan Layar (Screenshot)
- Tempelkan **diagram graf skema ontologi (OntoGraf / Protégé / diagram buatan)** yang menampilkan 7 node kelas, panah 12 `ObjectProperty`, serta ikon/label aksioma (`Transitive`, `Symmetric`, `inverseOf`, `subClassOf schema:`).

### Catatan Pembicara (*Speaker Notes*)
> *"Ontologi kami terdiri atas 7 kelas inti yang dihubungkan oleh 12 ObjectProperty dan dilengkapi 9 DatatypeProperty. Untuk menjamin interoperabilitas standar Web Semantik, kami memakai ulang vocabulary schema.org, Dublin Core Terms, dan SKOS melalui rdfs:subClassOf dan rdfs:subPropertyOf, serta menanamkan aksioma OWL seperti TransitiveProperty pada wilayah, SymmetricProperty pada kekerabatan marga/suku, dan inverseOf antara Suku dan RumahAdat."*

---

## Slide 5 — Keputusan Pemodelan Ontologi

### Judul Slide
**Keputusan Pemodelan Ontologi & Alternatif yang Ditolak**

### Poin-poin Utama di Layar
1. **Hierarki Wilayah sebagai Node `ra:Wilayah` + `owl:TransitiveProperty`**
   - *Keputusan:* Desa/Kecamatan, Kabupaten/Kota, dan Provinsi (`ra:wil_sumatera_utara`) dimodelkan sebagai individual `ra:Wilayah` yang terhubung oleh `ra:bagianDariWilayah`.
   - *Alternatif Ditolak:* Menyimpan alamat sebagai string teks datar (gagal *multi-hop* per kabupaten) atau membuat ratusan subkelas per daerah (*class explosion*).
2. **Reifikasi Entitas Budaya (`Suku`, `Marga`, `Tradisi`, `Ornamen`, `BahasaDaerah`) sebagai Kelas**
   - *Keputusan:* Entitas budaya berdiri sebagai node ber-URI sendiri yang dapat dibagi antarrumah adat & dikaitkan lewat relasi simetris (`berkerabatDenganMarga`/`berkerabatDenganSuku`).
   - *Alternatif Ditolak:* Menyimpannya sebagai literal `xsd:string` di dalam `RumahAdat` — karena string biasa memutus graf kekerabatan dan menghambat sistem rekomendasi berbasis *Property Graph*.
3. **`ra:berasalDariWilayah` Tanpa `rdfs:domain` Tunggal & Pemisahan Aset Media**
   - *Keputusan:* `ra:berasalDariWilayah` hanya mendefinisikan `rdfs:range ra:Wilayah` agar dapat dipakai oleh `ra:RumahAdat` (`52` triple) maupun `ra:Marga` (`320` triple). Foto bangunan disimpan terpisah di aset lokal (`public/images/rumah-adat/`).
   - *Alternatif Ditolak:* Mengunci `rdfs:domain ra:RumahAdat` pada `ra:berasalDariWilayah` karena akan memicu *reasoner* menyimpulkan individu `Marga` sebagai `RumahAdat`.

### Saran Visual / Tangkapan Layar (Screenshot)
- Tampilkan **perbandingan visual mini (✅ Dipilih vs ❌ Ditolak)**: kiri memperlihatkan cuplikan graf `Desa → Kab → Provinsi` dan node `Marga` saling terhubung, kanan memperlihatkan kotak merah berlabel *"String datar / Domain terkunci → Gagal inferensi / Polusi kelas"*. Bisa juga tempel cuplikan baris `59–89` dari `ontology/rumah_adat.ttl`.

### Catatan Pembicara (*Speaker Notes*)
> *"Dalam merancang ontologi, ada tiga keputusan penting yang kami ambil. Pertama, kami memodelkan wilayah administratif sebagai node bertingkat dengan TransitiveProperty daripada string alamat biasa. Kedua, marga, tradisi, ornamen, dan bahasa direifikasi menjadi kelas tersendiri agar kekerabatan simetris dan rekomendasi graf bisa bekerja, serta sengaja membiarkan berasalDariWilayah tanpa domain tunggal supaya dapat dipakai oleh RumahAdat maupun Marga tanpa menimbulkan salah tipe saat reasoning."*

---

## Slide 6 — Dataset RDF & Statistik Aktual (`ontology/rumah_adat.ttl`)

### Judul Slide
**Dataset RDF & Statistik Aktual (`ontology/rumah_adat.ttl`)**

### Poin-poin Utama di Layar
- **Statistik Terverifikasi (`python dataset/cek_ttl.py` & `rdflib 7.6.0`):**
  - Ukuran Sumber: **`2.162` baris** Turtle (**`0` syntax error**)
  - Total Triples (*Asserted*): **`3.188` triples**
  - Jumlah Kelas (`owl:Class`): **`7` kelas** | Total Instance Unik: **`268` entitas**
- **Distribusi Instance per Kelas:**
  - `ra:Marga`: **107** • `ra:Wilayah`: **61** • `ra:RumahAdat`: **42** • `ra:Tradisi`: **17** • `ra:Suku`: **15** • `ra:Ornamen`: **13** • `ra:BahasaDaerah`: **13**
- **Cuplikan Nyata Turtle (`ra:rumah_bagas_godang_panyabungan_tonga`):**
  ```turtle
  ra:rumah_bagas_godang_panyabungan_tonga a ra:RumahAdat ;
      ra:nama "Bagas Godang Panyabungan Tonga" ;
      ra:namaAlternatif "Bagas Godang, Sopo Godang, Sopo Eme, Hopuk, Alaman Bolak" ;
      ra:bentukAtap "Atap pelana tipe sarotole dengan tutup ari (oloan ni angin) dan atap ijuk" ;
      ra:berasalDariWilayah ra:wil_desa_panyabungan_tonga ;
      ra:dimilikiOlehSuku ra:suku_batak_mandailing ;
      ra:memilikiMarga ra:marga_nasution, ra:marga_lubis, ra:marga_batubara ;
      ra:menggunakanBahasa ra:bhs_mandailing ;
      ra:memilikiOrnamen ra:orn_bolang ;
      ra:memilikiTradisi ra:trd_horja_godang, ra:trd_mangupa .
  ```

### Saran Visual / Tangkapan Layar (Screenshot)
- Tempelkan **screenshot terminal `python dataset/cek_ttl.py`** yang menampilkan `3188 triples` dan ringkasan 7 kelas (`0` error) + grafik batang kecil populasi 7 kelas atau **kartu statistik Beranda (`/`)**.

### Catatan Pembicara (*Speaker Notes*)
> *"Dataset resmi kami di file `ontology/rumah_adat.ttl` terdiri dari 2.162 baris Turtle dan membentuk tepat 3.188 triple RDF yang 100% valid tanpa error sintaks saat diuji dengan Python rdflib. Di dalamnya tercakup 268 entitas unik lintas 7 kelas—termasuk 42 rumah adat dari seluruh Sumatera Utara dan 107 marga yang terhubung dalam jaringan kekerabatan."*

---

## Slide 7 — Arsitektur Sistem & Alur Kerja

### Judul Slide
**Arsitektur Sistem & Alur Kerja Aplikasi**

### Poin-poin Utama di Layar
- **1. Frontend Layer (`resources/views/pages/*.blade.php` + `resources/js/app.js`):**
  - **Blade + Tailwind CSS v4 + Vite 8:** Halaman Beranda (`/`), Search (`/search`), Detail (`/detail/{slug}`), dan Knowledge Graph (`/graph`).
  - **Vis-Network (`^10.1.5`):** Render graf interaktif *barnesHut physics*, 7 warna/bentuk kelas, legenda klikable, dan panel inspektor relasi.
- **2. Backend Layer (`routes/web.php` → `RumahAdatController` → `SparqlService`):**
  - Laravel `13.43.0` (PHP `8.4.12`), **6 route** Web & JSON API (`/`, `/search`, `/api/search/live`, `/detail/{slug}`, `/graph`, `/api/graph`).
  - `SparqlService` memuat template `.rq`, sanitasi input SPARQL, *Cache* `ontology_dictionary`, algoritma *Fuzzy Search*, agregasi skor *matchPaths* & *Property Graph recommender*, serta *graceful fallback* jika Fuseki mati.
- **3. Triplestore & Reasoning Layer (Apache Jena Fuseki `:3030`):**
  - Dataset standar `/rumah_adat/query` (`ontology/rumah_adat.ttl`) & dataset ber-reasoner `/rumah_adat_reasoned/query` (`ontology/fuseki-reasoner.ttl` dengan `OWLFBRuleReasoner`).
  - Komunikasi via HTTP `POST` (`Accept: application/sparql-results+json`).

### Saran Visual / Tangkapan Layar (Screenshot)
- Buat **diagram arsitektur 3 blok horizontal/vertikal** (`Browser / Vis-Network` ⇄ `Laravel RumahAdatController & SparqlService` ⇄ `Apache Jena Fuseki + OWLFBRuleReasoner`), didampingi **screenshot halaman `/graph`** yang menampilkan kanvas Knowledge Graph beserta legenda dan panel detail node terpilih.

### Catatan Pembicara (*Speaker Notes*)
> *"Secara arsitektur, aplikasi ini memisahkan lapisan presentasi Laravel Blade dan Vis-Network dari lapisan pengetahuan semantik di Apache Jena Fuseki. Seluruh permintaan dari browser—baik halaman HTML maupun endpoint JSON live search dan API graph—diproses oleh `SparqlService` yang mengeksekusi query SPARQL ke Fuseki secara real-time tanpa data dummy statis."*

---

## Slide 8 — Query SPARQL Utama (`resources/sparql/*.rq`) & Pemetaan Fitur

### Judul Slide
**7 Query SPARQL Utama & Pemetaannya ke Fitur Aplikasi**

### Poin-poin Utama di Layar

| File Query (`resources/sparql/`) | Pemanggil di `SparqlService` | Fitur Aplikasi & Logika Inti |
|---|---|---|
| `stats.rq` | `getStats()` | **Beranda (`/`):** Menghitung entitas di ke-7 kelas (`7` baris hasil) |
| `filters.rq` | `getFilterOptions()` | **Sidebar Filter (`/search`):** Menarik `226` opsi filter 6 kategori |
| `search.rq` | `search()` | **Pencarian & Live Search (`/search`, `/api/search/live`):** **11 cabang `UNION`** *multi-hop* (skor **55–100**) + `?matchPath` alasan kecocokan |
| `detail.rq` | `getDetail()` | **Halaman Detail (`/detail/{slug}`):** Menarik `9` atribut teks & `6` relasi `GROUP_CONCAT` |
| `related.rq` | `getRelatedHouses()` | **Rekomendasi Detail:** **8 cabang `UNION`** traversal *Property Graph* berbobot (`12–35`) |
| `graph.rq` | `getGraphData()` | **Knowledge Graph (`/graph`, `/api/graph`):** Triplet bersih `LIMIT 600` (bebas TBox) + subgraf fokus `?focus=` (`LIMIT 250`) |
| `reasoning_demo.rq` | *(Demo Bab 5 / Fuseki)* | **Uji Reasoning:** Menguji inferensi transitif, invers, subkelas, & simetris |

### Saran Visual / Tangkapan Layar (Screenshot)
- Tempelkan **cuplikan kode `search.rq`** (blok `UNION` kekerabatan marga/suku & wilayah transitif dengan `BIND(?relevanceScore)`) di sisi kiri, dan **screenshot hasil eksekusi query di Fuseki Query UI** di sisi kanan.

### Catatan Pembicara (*Speaker Notes*)
> *"Seluruh logika penelusuran semantik dikelola secara modular melalui 7 file query SPARQL di `resources/sparql/`. Sebagai inti pencarian, `search.rq` menggunakan 11 cabang UNION untuk memberi bobot relevansi antara 55 hingga 100—mulai dari kecocokan nama langsung, marga langsung, marga berkerabat, suku berkerabat, hingga wilayah transitif—sekaligus menghasilkan keterangan jalur kecocokannya."*

---

## Slide 9 — Bukti Inferensi: Sebelum vs Sesudah Reasoning

### Judul Slide
**Bukti Inferensi: Sebelum vs Sesudah OWL/RDFS Reasoning**

### Poin-poin Utama di Layar
- **Skenario Pengujian (`resources/sparql/reasoning_demo.rq` tanpa `*`/`+` property path):**
  Menguji rumah adat yang berelasi ke `ra:wil_sumatera_utara` via `ra:bagianDariWilayah`, relasi invers `ra:memilikiRumahAdat`, serta subkelas `schema:LandmarksOrHistoricalBuildings` pada graf *Asserted* vs *OWL RL Reasoned* (`ontology/fuseki-reasoner.ttl`).

| Metrik Bukti Inferensi | Sebelum Reasoning (*Asserted*) | Sesudah Reasoning (*OWL RL*) | Perubahan / Aturan OWL-RDFS |
|---|---:|---:|---|
| **Total Triples dalam Graf** | `3.188` triples | `6.213` triples | **`+3.025` triple inferensi** (`0` error) |
| **Rumah Adat Terjangkau (`ra:wil_sumatera_utara`)** | **`17` rumah adat** | **`42` rumah adat (100%)** | **`+25` rumah baru** (`+27` triple `owl:TransitiveProperty` `ra:bagianDariWilayah`) |
| **Relasi Invers `ra:memilikiRumahAdat`** | `0` hasil (`null`) | Terisi pada **42 / 42 rumah** | **`+42` triple** (`owl:inverseOf ra:dimilikiOlehSuku`) |
| **Klasifikasi `schema:LandmarksOrHistoricalBuildings`** | `false` (`0`) | **`true` (42 / 42 rumah)** | Diturunkan dari `rdfs:subClassOf` (+ `schema:containedInPlace` `+372`, `schema:name` `+268`) |

- **Contoh Rumah yang Baru Ditemukan Sesudah Reasoning (Level Desa/Kecamatan):**
  *Bagas Godang Panyabungan Tonga*, *Bagas Godang Angkola (Sipirok & Muara Tais)*, *Siwaluh Jabu Desa Dokan*, *Rumah Bolon Jangga Dolok*, *Huta Batak TB Silalahi Center*.

### Saran Visual / Tangkapan Layar (Screenshot)
- Tampilkan **2 screenshot hasil query `reasoning_demo.rq` secara bersebelahan**:
  - Kiri (*Before — `/rumah_adat`*): total **17 baris**, kolom `?sukuViaInverseOf` kosong (`None`), `?isSchemaLandmark = false`.
  - Kanan (*After — `/rumah_adat_reasoned` / OWL RL*): total **42 baris**, kolom `?sukuViaInverseOf` terisi otomatis (mis. `Suku Batak Mandailing`), `?isSchemaLandmark = true`.

### Catatan Pembicara (*Speaker Notes*)
> *"Ini adalah bukti nyata kerja OWL reasoner pada dataset kami menggunakan query `reasoning_demo.rq` tanpa property path bintang atau plus. Sebelum reasoning, hanya 17 rumah adat yang terdeteksi berada di Sumatera Utara karena wilayahnya langsung setingkat kabupaten/kota, sedangkan relasi invers `memilikiRumahAdat` bernilai kosong. Setelah OWL reasoning diaktifkan, muncul 27 triple transitif baru dan 42 triple invers sehingga seluruh 42 rumah adat beserta suku pemilik dan tipe Schema.org-nya otomatis terinferensi."*

---

## Slide 10 — Fitur Cerdas Aplikasi

### Judul Slide
**Fitur Cerdas: Fuzzy Search, Akronim Lokal, Live Search, & Property Graph Recommender**

### Poin-poin Utama di Layar
1. **Ultra-Sensitive Hybrid Fuzzy Search (`SparqlService::calculateHybridSimilarity`):**
   - Normalisasi diakritik (`ö`→`o`), ejaan lama (`oe`→`u`, `dj`→`j`), & huruf ganda berurutan (`laiaa`→`laia`).
   - Skor gabungan 4 algoritma: **Damerau-Levenshtein (30%) + Sorted-Character (30%) + `similar_text` (20%) + Fonetik `metaphone` (20%)**, ambang batas token `>= 0.68`, mendukung koreksi multi-kata (mis. `"rmah blon btk"` → `"rumah bolon batak"`).
2. **Ekspansi Singkatan & Akronim Lokal Sumut (`expandAbbreviation`):**
   - Mendukung singkatan wilayah & budaya (`tapteng`, `tapsel`, `taput`, `madina`, `paluta`, `humbahas`, `nisel`, `dnt` → `Dalihan Na Tolu`, `rs`, `ss`, `hombo`, dll.) + **generator akronim dinamis** dari Cache kamus Fuseki (`ontology_dictionary`), tetap terbaca meski singkatan typo (`taptng`).
3. **Live Instant Search & Full-Card Clickable UX:**
   - `GET /api/search/live` (*debounce 250ms*) memperbarui pratinjau Beranda & grid hasil `/search` beserta banner koreksi tanpa reload; **seluruh area card** dapat diklik menuju `/detail/{slug}`.
4. **Rekomendasi *Rumah Adat Terkait* Berbasis Property Graph (`related.rq`):**
   - Traversal graf berbobot di bagian bawah halaman detail: Suku sama (`+35`), Wilayah serumpun non-provinsi (`+25`), Ornamen sama (`+20`), Tradisi sama (`+20`), Marga sama (`+18`), Bahasa sama (`+15`), Suku/Marga berkerabat (`+12`) — lengkap dengan **Skor Graf** & **badge alasan relasi**.

### Saran Visual / Tangkapan Layar (Screenshot)
- Gabungkan **3 tangkapan layar UI nyata**: (1) *Live dropdown* Beranda saat mengetik `"madina"`, (2) banner koreksi typo & hasil full-card di `/search`, dan (3) grid **"Rumah Adat Terkait"** menampilkan badge *"Skor Graf"* & alasan relasi di bawah halaman `/detail/{slug}`.

### Catatan Pembicara (*Speaker Notes*)
> *"Agar ramah pengguna, kami melengkapi mesin pencari ini dengan algoritma hybrid fuzzy search dan kamus singkatan khas Sumatera Utara seperti 'tapteng' atau 'madina' yang langsung berjalan real-time lewat Live Search tanpa menekan tombol cari. Selain itu, di halaman detail kami menerapkan sistem rekomendasi berbasis Property Graph melalui `related.rq` yang menghitung skor kesamaan antar-rumah adat berdasarkan simpul suku, wilayah, ornamen, tradisi, marga, bahasa, dan kekerabatannya."*

---

## Slide 11 — Pengujian Sistem & Keterbatasan

### Judul Slide
**Pengujian Sistem & Keterbatasan Aplikasi/Data**

### Poin-poin Utama di Layar
- **Hasil Pengujian & Validasi Terkini:**
  - **Validasi Dataset (`python dataset/cek_ttl.py`):** **Lulus (`0` syntax error)** pada `3.188` triples; seluruh target `ObjectProperty` terdeklarasi tipenya.
  - **Pengujian Konsistensi Reasoner (`owlrl.OWLRL_Semantics`):** **0 error konsistensi** pada `6.213` triples *closure*; seluruh `5` query utama (`stats`, `filters`, `search`, `detail`, `graph`) konsisten hasilnya.
  - **Automated Feature Test Laravel (`php artisan test`):** **`16` tests / `152` assertions PASSED** (cakupan: Beranda, Search multi-hop, Fuzzy/Typo & Akronim, Live Search JSON, Detail + Related Houses, Knowledge Graph API, & graceful fallback saat Fuseki offline via `Http::fake`).
  - **Build Frontend (`npm run build`):** Bundel Vite 8 + Tailwind v4 + `vis-network` terkompilasi bersih di `public/build/`.
- **Keterbatasan Aplikasi & Data:**
  1. **Ketergantungan Server Fuseki Lokal:** Seluruh query membutuhkan layanan Apache Jena Fuseki aktif di port `:3030` (jika mati, aplikasi menampilkan alert informatif).
  2. **Cakupan Data & Koleksi Foto:** Ontologi saat ini mencakup **42** rumah adat utama Sumatera Utara, dan foto lokal unik per rumah di `public/images/rumah-adat/` masih opsional (tersedia `hero-rumah-adat.jpeg` sebagai gambar utama).
  3. **Cache Kamus Pencarian (`3600` detik):** Penambahan entitas baru di Fuseki memerlukan `php artisan cache:clear` agar kamus fuzzy search langsung diperbarui.

### Saran Visual / Tangkapan Layar (Screenshot)
- Tempelkan **screenshot output hijau `php artisan test` (`16 passed, 152 assertions`)** bersama output `cek_ttl.py`, serta tampilkan cuplikan kecil **alert fallback elegan** saat Fuseki offline sebagai bukti penanganan error.

### Catatan Pembicara (*Speaker Notes*)
> *"Dari sisi kualitas perangkat lunak, dataset ontologi kami lolos validasi 0 error, pengujian reasoning menghasilkan 0 inkonsistensi, dan 16 skenario pengujian otomatis Laravel dengan 152 assertions seluruhnya lulus. Meski demikian, kami mencatat keterbatasan bahwa aplikasi bergantung pada aktifnya server Fuseki di port 3030, koleksi foto lokal per rumah adat masih bersifat opsional, dan kamus fuzzy search di-cache selama 1 jam untuk menjaga performa."*

---

## Slide 12 — Kesimpulan & Alur Demo Live Aplikasi

### Judul Slide
**Kesimpulan & Alur Demo Live Aplikasi**

### Poin-poin Utama di Layar
- **Kesimpulan:**
  1. **Integrasi Penuh Web Semantik:** Berhasil menghubungkan ontologi OWL/RDFS (`3.188 triples`, `7` kelas, `268` entitas) di Apache Jena Fuseki dengan Laravel 13 dan visualisasi graf interaktif `vis-network`.
  2. **Penelusuran Cerdas & Terjelaskan:** Kombinasi *multi-hop* SPARQL (`11` jalur `UNION`), OWL Reasoning (`17 → 42` rumah adat), *Hybrid Fuzzy/Abbreviation Search*, dan *Property Graph Recommender* memberi hasil pencarian akurat beserta alasan keterkaitannya.
- **Alur Demo Live Aplikasi (4 Langkah):**
  1. **Beranda (`/`):** Tunjukkan statistik real-time Fuseki & ketik singkatan/typo di kotak pencarian (*Live Instant Search* `madina` / `rmah blon`).
  2. **Pencarian (`/search`):** Uji pencarian kekerabatan (`Laia` → marga langsung & berkerabat), filter sidebar dinamis, dan klik langsung kartu rumah adat.
  3. **Detail & Rekomendasi (`/detail/{slug}`):** Tunjukkan profil lengkap ontologi, chip relasi klikable, dan section **"Rumah Adat Terkait"** (*Skor Graf* + alasan relasi).
  4. **Knowledge Graph (`/graph`) & Fuseki Reasoning:** Klik *"Jelajahi Relasi Graf"* untuk membuka subgraf fokus di `vis-network`, klik node inspektor, dan tutup dengan demonstrasi query `reasoning_demo.rq` (*Before vs After Reasoning* `17` vs `42`).

### Saran Visual / Tangkapan Layar (Screenshot)
- Tampilkan **peta alur 4 tangkapan layar berurutan** dengan panah bernomor `1 → 2 → 3 → 4`: (`1` Beranda Live Search → `2` Search Cards → `3` Detail + Rumah Adat Terkait → `4` Knowledge Graph Fokus).

### Catatan Pembicara (*Speaker Notes*)
> *"Sebagai penutup, aplikasi Semantic Search Engine Rumah Adat Sumatera Utara ini membuktikan bagaimana ontologi OWL, query multi-hop SPARQL, dan penalaran otomatis dapat diwujudkan menjadi sistem pencarian budaya yang cerdas, informatif, dan visual. Selanjutnya, kami akan mendemonstrasikan alur aplikasi secara langsung mulai dari Beranda, pencarian kekerabatan marga dan fuzzy, rekomendasi berbasis Property Graph di halaman detail, hingga visualisasi Knowledge Graph dan uji reasoning di Fuseki."*
