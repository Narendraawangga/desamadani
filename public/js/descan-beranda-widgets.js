/**
 * DESCAN BERANDA WIDGETS + STATISTIK EXPLORER (GAYA SENDANGSARI + SPREADSHEET 3 PERIODE)
 * Menyediakan bagian:
 * 1. Berita & Artikel Kegiatan Descan (dengan filter kategori & modal baca)
 * 2. Statistik Penduduk (Monografi, Profil, Potensi)
 * 3. Data Publikasi Desa + Statistik Explorer (Sidebar Kategori, Bar/Pie Graph, Spreadsheet Periode 1, 2, 3, Kemiskinan, dll)
 * 4. Infografis (Perumahan & APBDes)
 * 5. Publikasi Desa Cantik (Pratinjau & Akses Dokumen)
 */
(function () {
    const ARTICLES = [
        {
            id: 'art-1',
            kategori: 'Pembinaan',
            tanggal: '10 November 2026',
            waktu: '10 November 2026 • 09:30 WITA',
            waktuBaca: '3 Menit Baca',
            lokasi: 'Lasusua, Kolaka Utara',
            penulis: 'Tim Redaksi BPS Kab. Kolaka Utara',
            judul: 'Bimbingan Teknis Pembinaan Statistik Sektoral Seri 4',
            ringkasan: 'BPS Kabupaten Kolaka Utara melaksanakan Bimbingan Teknis Pembinaan Statistik Sektoral Seri 4 pada 10 November 2026.',
            gambar: '/images/descan/artikel/kegiatan-bimtek-sektoral.jpg',
            captionFoto: 'Peserta dan narasumber berfoto bersama usai pelaksanaan Bimbingan Teknis Pembinaan Statistik Sektoral Seri 4 di Aula BPS Kabupaten Kolaka Utara.',
            lead: 'BPS Kabupaten Kolaka Utara resmi menyelenggarakan Bimbingan Teknis Pembinaan Statistik Sektoral Seri 4 bertempat di Aula Kantor BPS Kabupaten Kolaka Utara, Selasa (10/11/2026). Kegiatan ini merupakan bagian dari penguatan tata kelola data sektoral serta akselerasi program Desa Cinta Statistik (Desa Cantik).',
            paragraf: [
                'Kegiatan bimbingan teknis ini diikuti oleh perangkat desa, agen statistik dari enam desa binaan, serta perwakilan Organisasi Perangkat Daerah (OPD) terkait di lingkungan Pemerintah Kabupaten Kolaka Utara. Fokus utama pembahasan diarahkan pada penyusunan metadata statistik, standar interoperabilitas Satu Data Indonesia (SDI), serta verifikasi variabel kependudukan dan sosial ekonomi desa.',
                'Dalam pemaparannya, tim pembina statistik sektoral BPS Kabupaten Kolaka Utara menekankan pentingnya konsistensi pencatatan mulai dari tingkat dusun hingga rekapitulasi desa. Data yang akurat menjadi fondasi utama dalam penyusunan Rencana Kerja Pemerintah Desa (RKPDes) dan ketepatan sasaran program pemberdayaan masyarakat.',
                'Melalui seri keempat ini, seluruh agen statistik desa dibekali panduan praktis pemutakhiran data agregat tiga periode (2024–2026) serta teknik penyajian ringkasan statistik dalam bentuk monografi dan infografis yang ramah baca bagi publik.'
            ],
            subjudul: 'Fokus Materi Bimbingan Teknis Seri 4',
            poinPenting: [
                'Standardisasi penyusunan metadata kegiatan dan variabel statistik sektoral tingkat desa.',
                'Sinkronisasi data dasar 6 desa binaan (Kamisi, Koroha, Mala-Mala, Lapolu, Tanggeawo, dan Mattiro Bulu).',
                'Pemanfaatan portal Desa Cantik untuk diseminasi publikasi monografi, tabel tematik, dan infografis.'
            ],
            kutipan: {
                teks: 'Kualitas pembangunan desa sangat ditentukan oleh kualitas datanya. Melalui pembinaan statistik sektoral ini, desa didorong tidak hanya menjadi objek pendataan, tetapi subjek pengelola data yang mandiri.',
                sumber: 'Tim Pembina Statistik Sektoral BPS Kab. Kolaka Utara'
            },
            tags: ['Desa Cantik', 'Statistik Sektoral', 'Bimtek Seri 4', 'Kolaka Utara'],
            konten: 'BPS Kabupaten Kolaka Utara melaksanakan Bimbingan Teknis Pembinaan Statistik Sektoral Seri 4 pada 10 November 2026 di Aula Kantor BPS Kabupaten Kolaka Utara untuk memperkuat kualitas tata kelola data sektoral dan pembinaan Desa Cantik.'
        },
        {
            id: 'art-2',
            kategori: 'Pendataan PODES',
            tanggal: '03 November 2026',
            waktu: '03 November 2026 • 08:30 WITA',
            waktuBaca: '3 Menit Baca',
            lokasi: 'Lasusua, Kolaka Utara',
            penulis: 'Tim Redaksi BPS Kab. Kolaka Utara',
            judul: 'Pelatihan Singkat Petugas Sakernas November 2026',
            ringkasan: 'Selasa, 3 November 2026, BPS Kabupaten Kolaka Utara melaksanakan Pelatihan Singkat Petugas Sakernas guna meningkatkan kesiapan pendataan di lapangan.',
            gambar: '/images/descan/artikel/kegiatan-sakernas-nov2026.jpg',
            captionFoto: 'Jajaran petugas pendata dan instruktur BPS Kabupaten Kolaka Utara dalam sesi dokumentasi Pelatihan Singkat Petugas Sakernas November 2026.',
            lead: 'Badan Pusat Statistik (BPS) Kabupaten Kolaka Utara menggelar Pelatihan Singkat Petugas Survei Angkatan Kerja Nasional (Sakernas) pada Selasa (3/11/2026) guna memastikan seluruh petugas memiliki pemahaman konsep dan kesiapan teknis yang seragam sebelum turun ke lapangan.',
            paragraf: [
                'Pelatihan ini membahas pendalaman konsep ketenagakerjaan terkini, teknik wawancara rumah tangga yang efektif, serta mekanisme pemeriksaan kewajaran isian kuesioner. Ketelitian petugas sangat krusial mengingat indikator ketenagakerjaan menjadi rujukan utama dalam memotret Tingkat Pengangguran Terbuka (TPT) dan struktur lapangan usaha masyarakat, termasuk di wilayah pedesaan.',
                'Instruktur juga melakukan simulasi pengisian kasus-kasus lapangan yang kerap dijumpai di sektor pertanian perkebunan (kakao dan cengkeh) serta perikanan tangkap yang mendominasi mata pencaharian penduduk di Kecamatan Kodeoha dan Kecamatan Tiwu.',
                'Dengan pembekalan ini, BPS Kabupaten Kolaka Utara menargetkan hasil pendataan Sakernas November 2026 dapat selesai tepat waktu dengan tingkat kelengkapan dan akurasi data yang optimal.'
            ],
            subjudul: 'Target & Kesiapan Petugas Lapangan',
            poinPenting: [
                'Penyeragaman definisi dan konsep bekerja, sementara tidak bekerja, serta angkatan kerja.',
                'Mitigasi kesalahan entri dan validasi konsistensi antar-blok kuesioner rumah tangga.',
                'Penguatan etika wawancara dan ketepatan jadwal pencacahan di seluruh kecamatan sampel.'
            ],
            kutipan: {
                teks: 'Pemahaman konsep yang matang di ruang pelatihan adalah kunci agar data ketenagakerjaan yang dikumpulkan di lapangan benar-benar mencerminkan kondisi riil masyarakat Kolaka Utara.',
                sumber: 'Instruktur Daerah Sakernas BPS Kab. Kolaka Utara'
            },
            tags: ['Sakernas 2026', 'Pendataan Lapangan', 'Ketenagakerjaan', 'BPS Kolaka Utara'],
            konten: 'Selasa, 3 November 2026, BPS Kabupaten Kolaka Utara melaksanakan kegiatan Pelatihan Singkat Petugas Sakernas sebagai upaya meningkatkan pemahaman, pengetahuan, dan kesiapan petugas dalam melaksanakan pendataan di lapangan.'
        },
        {
            id: 'art-3',
            kategori: 'Kegiatan Desa',
            tanggal: '11 November 2026',
            waktu: '11 November 2026 • 10:00 WITA',
            waktuBaca: '3 Menit Baca',
            lokasi: 'Lasusua, Kolaka Utara',
            penulis: 'Tim Redaksi BPS Kab. Kolaka Utara',
            judul: 'Briefing Pengolahan SPDT-NTP 2026',
            ringkasan: 'BPS Kolaka Utara melaksanakan briefing pengolahan SPDT-NTP 2026 untuk memastikan proses entri dan pengolahan data berjalan akurat, konsisten, dan berkualitas.',
            gambar: '/images/descan/artikel/kegiatan-briefing-spdt.jpg',
            captionFoto: 'Tim pengolahan data dan pengawas BPS Kabupaten Kolaka Utara mengikuti Briefing Pengolahan SPDT-NTP 2026 di Aula Kantor BPS.',
            lead: 'BPS Kabupaten Kolaka Utara melaksanakan briefing pengolahan Survei Pendataan Harga Produsen dan Nilai Tukar Petani (SPDT-NTP) 2026 di Aula Kantor BPS, Rabu (11/11/2026). Kegiatan ini difokuskan untuk menjaga ketepatan alur validasi, entri, dan tabulasi data komoditas pertanian.',
            paragraf: [
                'Dalam briefing tersebut, tim pengolahan meninjau kembali standar operasional prosedur (SOP) penerimaan dokumen dari lapangan hingga tahapan editing-coding dan entri ke sistem aplikasi pengolahan. Pengawasan berlapis diterapkan guna meminimalkan anomali harga maupun satuan komoditas yang sering bervariasi di tingkat petani.',
                'Data Nilai Tukar Petani (NTP) memiliki keterkaitan erat dengan kesejahteraan masyarakat desa binaan di Kolaka Utara yang mayoritas mengandalkan sektor perkebunan rakyat dan perikanan. Oleh karena itu, ketepatan pencatatan indeks harga yang diterima dan dibayar petani menjadi perhatian utama.',
                'Hasil pengolahan yang telah tervalidasi akan menjadi bahan evaluasi berkala sekaligus memperkuat basis data ekonomi pedesaan pada ekosistem Satu Data Kabupaten Kolaka Utara.'
            ],
            subjudul: 'Tahapan Pengendalian Kualitas Pengolahan',
            poinPenting: [
                'Pemeriksaan kelengkapan dokumen hasil pencacahan sebelum memasuki tahap entri data.',
                'Validasi kewajaran harga komoditas perkebunan dan biaya produksi rumah tangga tani.',
                'Koordinasi harian antara petugas pengawas dan operator entri untuk percepatan penyelesaian.'
            ],
            kutipan: {
                teks: 'Konsistensi dan ketelitian pada tahap pengolahan adalah benteng terakhir penjamin mutu statistik sebelum angka resmi dirilis kepada pemangku kepentingan dan masyarakat.',
                sumber: 'Koordinator Fungsi Statistik Produksi & Distribusi BPS Kolaka Utara'
            },
            tags: ['SPDT-NTP 2026', 'Pengolahan Data', 'Ekonomi Desa', 'BPS Kolaka Utara'],
            konten: 'BPS Kabupaten Kolaka Utara melaksanakan briefing pengolahan SPDT-NTP 2026 di Aula Kantor BPS sebagai upaya memastikan proses entri dan pengolahan data hasil survei berjalan akurat, konsisten, dan berkualitas.'
        },
        {
            id: 'art-4',
            kategori: 'Pelatihan Agen',
            tanggal: '28–29 Oktober 2026',
            waktu: '28–29 Oktober 2026 • 08:30 WITA',
            waktuBaca: '4 Menit Baca',
            lokasi: 'Lasusua, Kolaka Utara',
            penulis: 'Tim Redaksi BPS Kab. Kolaka Utara',
            judul: 'Pelatihan Post Enumeration Survey (PES) Sensus Ekonomi (SE) 2026',
            ringkasan: 'Badan Pusat Statistik Kabupaten Kolaka Utara melaksanakan kegiatan pelatihan Post Enumeration Survey (PES) Sensus Ekonomi (SE) 2026 pada tanggal 28–29 Oktober 2026.',
            gambar: '/images/descan/artikel/kegiatan-pes-se2026.jpg',
            captionFoto: 'Suasana pembekalan petugas Post Enumeration Survey (PES) Sensus Ekonomi 2026 bersama jajaran BPS Kabupaten Kolaka Utara.',
            lead: 'Badan Pusat Statistik (BPS) Kabupaten Kolaka Utara sukses menggelar Pelatihan Petugas Post Enumeration Survey (PES) Sensus Ekonomi (SE) 2026 selama dua hari pada 28–29 Oktober 2026. Survei evaluasi pasca-sensus ini bertujuan mengukur tingkat cakupan (coverage error) dan ketepatan isi (content error) pelaksanaan Sensus Ekonomi.',
            paragraf: [
                'PES merupakan instrumen penjaminan mutu independen yang sangat vital dalam penyelenggaraan sensus berskala nasional. Petugas PES dilatih untuk melakukan pencocokan ulang batas wilayah blok sensus, penelusuran unit usaha atau rumah tangga usaha yang terlewat maupun tercacah ganda, serta verifikasi karakteristik utama usaha.',
                'Selama dua hari pelatihan, peserta menerima materi metodologi pencacahan independen, penggunaan peta digital wilayah kerja, serta studi kasus usaha mikro, kecil, dan menengah (IKM) yang banyak tumbuh di kawasan desa binaan seperti Desa Lapolu, Desa Tanggeawo, hingga Kelurahan Mala-Mala.',
                'Melalui evaluasi PES SE 2026 yang objektif dan transparan, BPS Kabupaten Kolaka Utara memastikan data direktori usaha serta potensi ekonomi daerah tersaji secara akurat untuk mendukung perumusan kebijakan ekonomi lokal.'
            ],
            subjudul: 'Ruang Lingkup Pelaksanaan PES SE 2026',
            poinPenting: [
                'Pencacahan ulang secara independen pada sampel blok sensus terpilih di Kabupaten Kolaka Utara.',
                'Proses matching (pemadanan) antara hasil pencacahan Sensus Ekonomi dengan hasil temuan PES.',
                'Identifikasi cakupan usaha rumah tangga, IKM desa, dan pelaku usaha perdagangan lokal.'
            ],
            kutipan: {
                teks: 'PES menjadi cermin objektivitas penyelenggaraan Sensus Ekonomi 2026 agar setiap potensi usaha masyarakat, termasuk pelaku IKM di tingkat desa, tercatat secara utuh dan dapat dipertanggungjawabkan.',
                sumber: 'Tim Teknis Sensus Ekonomi 2026 BPS Kab. Kolaka Utara'
            },
            tags: ['Sensus Ekonomi 2026', 'PES SE2026', 'IKM Desa', 'Kualitas Data'],
            konten: 'Badan Pusat Statistik Kabupaten Kolaka Utara melaksanakan kegiatan pelatihan Post Enumeration Survey (PES) Sensus Ekonomi (SE) 2026 pada tanggal 28–29 Oktober 2026 sebagai langkah penting menjaga kualitas dan akurasi cakupan sensus.'
        }
    ];

    const CATEGORIES = ['Terbaru', 'Pembinaan', 'Pendataan PODES', 'Pelatihan Agen', 'Publikasi & Infografis', 'Kegiatan Desa'];

    // Bobot penduduk riil Desa Madani (6 Desa Binaan Kolaka Utara, total = 6.872 jiwa)
    const VILLAGE_FACTORS = {
        all: { name: 'Semua 6 Desa Binaan', factor: 1.0, total: 6872 },
        kamisi: { name: 'Desa Kamisi (Kodeoha)', factor: 1576 / 6872, total: 1576 },
        koroha: { name: 'Desa Koroha (Kodeoha)', factor: 1340 / 6872, total: 1340 },
        malamala: { name: 'Kel. Mala-Mala (Kodeoha)', factor: 1272 / 6872, total: 1272 },
        lapolu: { name: 'Desa Lapolu (Tiwu)', factor: 1264 / 6872, total: 1264 },
        tanggeawo: { name: 'Desa Tanggeawo (Tiwu)', factor: 564 / 6872, total: 564 },
        mattirobulu: { name: 'Desa Mattiro Bulu (Tiwu)', factor: 856 / 6872, total: 856 }
    };

    // Dataset Statistik Desa Madani (Periode 1: 2024, Periode 2: 2025, Periode 3: 2026)
    const STAT_DATASETS = {
        umur_rentang: {
            group: 'penduduk',
            label: 'Umur (Rentang)',
            title: 'Demografi Berdasar Umur (Rentang)',
            rows: [
                { k: '0 s/d 5 Tahun (Balita)', p1: 612, p2: 625, p3: 640 },
                { k: '6 s/d 10 Tahun', p1: 584, p2: 592, p3: 605 },
                { k: '11 s/d 15 Tahun', p1: 560, p2: 571, p3: 580 },
                { k: '16 s/d 20 Tahun', p1: 598, p2: 610, p3: 622 },
                { k: '21 s/d 30 Tahun', p1: 1120, p2: 1145, p3: 1172 },
                { k: '31 s/d 40 Tahun', p1: 1095, p2: 1110, p3: 1130 },
                { k: '41 s/d 50 Tahun', p1: 940, p2: 960, p3: 982 },
                { k: '51 s/d 60 Tahun', p1: 645, p2: 662, p3: 681 },
                { k: '61 Tahun ke Atas (Lansia)', p1: 432, p2: 448, p3: 460 }
            ]
        },
        umur_kategori: {
            group: 'penduduk',
            label: 'Umur (Kategori)',
            title: 'Demografi Berdasar Umur (Kategori)',
            rows: [
                { k: 'Anak-anak (0 - 14 Tahun)', p1: 1640, p2: 1672, p3: 1705 },
                { k: 'Pemuda & Remaja (15 - 24 Tahun)', p1: 1185, p2: 1210, p3: 1238 },
                { k: 'Usia Produktif Dewasa (25 - 59 Tahun)', p1: 3180, p2: 3255, p3: 3329 },
                { k: 'Lanjut Usia (60+ Tahun)', p1: 565, p2: 584, p3: 600 }
            ]
        },
        pendidikan: {
            group: 'penduduk',
            label: 'Pendidikan Dalam KK',
            title: 'Statistik Pendidikan Dalam KK',
            rows: [
                { k: 'Belum / Tidak Sekolah', p1: 710, p2: 695, p3: 680 },
                { k: 'Tamat SD / Sederajat', p1: 1840, p2: 1815, p3: 1790 },
                { k: 'SLTP / Sederajat', p1: 1490, p2: 1525, p3: 1560 },
                { k: 'SLTA / Sederajat', p1: 1890, p2: 1965, p3: 2042 },
                { k: 'Diploma / Sarjana (S1 - S2)', p1: 690, p2: 745, p3: 800 }
            ]
        },
        pekerjaan: {
            group: 'penduduk',
            label: 'Pekerjaan',
            title: 'Statistik Mata Pencaharian & Pekerjaan',
            rows: [
                { k: 'Petani Perkebunan (Kakao & Cengkeh)', p1: 2140, p2: 2185, p3: 2230 },
                { k: 'Nelayan & Perikanan Tangkap', p1: 780, p2: 795, p3: 812 },
                { k: 'Pelaku IKM / Wiraswasta / Pedagang', p1: 890, p2: 940, p3: 995 },
                { k: 'ASN / TNI / Polri / Guru / Nakes', p1: 365, p2: 378, p3: 392 },
                { k: 'Pelajar / Mahasiswa', p1: 1420, p2: 1455, p3: 1490 },
                { k: 'Mengurus Rumah Tangga / Lainnya', p1: 915, p2: 935, p3: 953 }
            ]
        },
        perkawinan: {
            group: 'penduduk',
            label: 'Status Perkawinan',
            title: 'Demografi Berdasar Status Perkawinan',
            rows: [
                { k: 'Belum Kawin', p1: 2710, p2: 2765, p3: 2820 },
                { k: 'Kawin Tercatat', p1: 3390, p2: 3470, p3: 3542 },
                { k: 'Cerai Hidup', p1: 142, p2: 138, p3: 135 },
                { k: 'Cerai Mati', p1: 355, p2: 365, p3: 375 }
            ]
        },
        agama: {
            group: 'penduduk',
            label: 'Agama',
            title: 'Demografi Penduduk Menurut Agama',
            rows: [
                { k: 'Islam', p1: 6390, p2: 6515, p3: 6640 },
                { k: 'Kristen Protestan', p1: 145, p2: 148, p3: 152 },
                { k: 'Katolik', p1: 48, p2: 50, p3: 52 },
                { k: 'Hindu / Buddha / Lainnya', p1: 25, p2: 27, p3: 28 }
            ]
        },
        jenis_kelamin: {
            group: 'penduduk',
            label: 'Jenis Kelamin',
            title: 'Demografi Menurut Jenis Kelamin',
            rows: [
                { k: 'Laki-Laki', p1: 3385, p2: 3440, p3: 3498 },
                { k: 'Perempuan', p1: 3255, p2: 3315, p3: 3374 }
            ]
        },
        golongan_darah: {
            group: 'penduduk',
            label: 'Golongan Darah',
            title: 'Statistik Golongan Darah Penduduk',
            rows: [
                { k: 'Golongan Darah O', p1: 2390, p2: 2450, p3: 2510 },
                { k: 'Golongan Darah A', p1: 1480, p2: 1515, p3: 1550 },
                { k: 'Golongan Darah B', p1: 1590, p2: 1625, p3: 1662 },
                { k: 'Golongan Darah AB', p1: 485, p2: 505, p3: 525 },
                { k: 'Belum Tercatat / Proses', p1: 695, p2: 660, p3: 625 }
            ]
        },
        kemiskinan: {
            group: 'bantuan',
            label: 'Kemiskinan & Desil (P3KE)',
            title: 'Statistik Kemiskinan & Kesejahteraan Keluarga (KK)',
            rows: [
                { k: 'Desil 1 (Sangat Miskin / Prioritas)', p1: 118, p2: 96, p3: 74 },
                { k: 'Desil 2 (Miskin)', p1: 185, p2: 162, p3: 141 },
                { k: 'Desil 3 (Hampir Miskin)', p1: 264, p2: 248, p3: 229 },
                { k: 'Desil 4 (Rentan Miskin)', p1: 342, p2: 335, p3: 328 },
                { k: 'Keluarga Sejahtera / Mandiri (Non-DTKS)', p1: 895, p2: 975, p3: 1060 }
            ]
        },
        bantuan_sosial: {
            group: 'bantuan',
            label: 'Bantuan Sosial (PKH/BPNT/BLT)',
            title: 'Statistik Penerima Bantuan Sosial & Jaminan',
            rows: [
                { k: 'Program Keluarga Harapan (PKH)', p1: 215, p2: 198, p3: 182 },
                { k: 'Bantuan Pangan Non Tunai (BPNT)', p1: 295, p2: 274, p3: 256 },
                { k: 'BLT Dana Desa (Kemiskinan Ekstrem)', p1: 112, p2: 94, p3: 74 },
                { k: 'Penerima Bantuan Iuran BPJS (PBI)', p1: 1140, p2: 1215, p3: 1290 }
            ]
        },
        stunting: {
            group: 'bantuan',
            label: 'Stunting & Kesehatan Balita',
            title: 'Pemantauan Stunting & Gizi Balita Desa Madani',
            rows: [
                { k: 'Balita Gizi Baik / Normal', p1: 582, p2: 604, p3: 628 },
                { k: 'Balita Risiko Stunting (Intervensi)', p1: 24, p2: 16, p3: 12 },
                { k: 'Ibu Hamil KEK (Pendampingan)', p1: 14, p2: 9, p3: 6 }
            ]
        },
        keluarga_wilayah: {
            group: 'keluarga',
            label: 'Kepala Keluarga & Sanitasi',
            title: 'Statistik Keluarga, Air Bersih & Sanitasi',
            rows: [
                { k: 'KK Akses Air Bersih Layak', p1: 1640, p2: 1695, p3: 1742 },
                { k: 'KK Memiliki Jamban Sehat', p1: 1580, p2: 1635, p3: 1685 },
                { k: 'KK Pelanggan Listrik PLN', p1: 1755, p2: 1785, p3: 1812 },
                { k: 'Rumah Tidak Layak Huni (RTLH)', p1: 68, p2: 49, p3: 32 }
            ]
        }
    };

    const DATA_PUBLIKASI_SHORTCUTS = [
        { label: 'Jumlah Penduduk Menurut Pendidikan', key: 'pendidikan' },
        { label: 'Jumlah Penduduk Menurut Umur (Rentang)', key: 'umur_rentang' },
        { label: 'Jumlah Penduduk Menurut Pekerjaan', key: 'pekerjaan' },
        { label: 'Jumlah Penduduk Menurut Umur (Kategori)', key: 'umur_kategori' },
        { label: 'Jumlah Penduduk Menurut Status Perkawinan', key: 'perkawinan' },
        { label: 'Jumlah Penduduk Menurut Agama', key: 'agama' },
        { label: 'Jumlah Penduduk Menurut Jenis Kelamin', key: 'jenis_kelamin' },
        { label: 'Data Kemiskinan & Desil Kesejahteraan', key: 'kemiskinan' }
    ];

    const FLIPBOOK_SPREADS = [
        {
            isCover: true,
            pages: 'Sampul / 12',
            cover: {
                brandTop: 'Desa',
                brandAccent: 'Cantik',
                subtitle: '"Potret 6 Desa Binaan Kolaka Utara Tahun 2026"',
                image: '/images/desacan/galeri-sawah.jpg',
                footer: 'Pemerintah Kabupaten Kolaka Utara • BPS Kab. Kolaka Utara'
            }
        },
        {
            pages: '1-2 / 12',
            left: {
                runningHeader: 'DAFTAR ISI',
                tag: 'HALAMAN I',
                title: 'Daftar Isi Publikasi',
                subtitle: 'Edisi Statistik Desa 2026',
                body: 'Kata Pengantar Pembina .................. ii\nBab I. Profil 6 Desa Binaan .............. 1\nBab II. Demografi & Kependudukan ......... 3\nBab III. Kemiskinan & Kesejahteraan ...... 5\nBab IV. Potensi Ekonomi & IKM ............ 7\nBab V. Rekomendasi Satu Data ............. 9',
                highlight: '44 Indikator PODES Tervalidasi',
                pageNum: 'i'
            },
            right: {
                runningHeader: 'KATA PENGANTAR',
                tag: 'HALAMAN II',
                title: 'Kata Pengantar',
                subtitle: 'Badan Pusat Statistik Kab. Kolaka Utara',
                body: 'Publikasi Desa Cantik Kabupaten Kolaka Utara Tahun 2026 disusun sebagai bentuk komitmen menghadirkan data statistik desa yang akurat, mutakhir, dan memenuhi kaidah Satu Data Indonesia untuk mendukung perencanaan pembangunan desa yang tepat sasaran.',
                signature: 'Lasusua, Oktober 2026\nTim Pembina Desa Cantik BPS Kolut',
                highlight: 'BPS Kabupaten Kolaka Utara',
                pageNum: 'ii'
            }
        },
        {
            pages: '3-4 / 12',
            right: {
                runningHeader: 'BAB I • PROFIL WILAYAH',
                tag: 'KEC. KODEOHA & TIWU',
                title: '6 Desa Binaan Desa Cantik',
                subtitle: 'Total 6.872 Jiwa • 1.833 KK',
                body: '• Desa Kamisi: 1.576 Jiwa (394 KK)\n• Desa Koroha: 1.340 Jiwa (335 KK)\n• Kel. Mala-Mala: 1.272 Jiwa (318 KK)\n• Desa Lapolu: 1.264 Jiwa (321 KK)\n• Desa Mattiro Bulu: 856 Jiwa (324 KK)\n• Desa Tanggeawo: 564 Jiwa (141 KK)',
                highlight: '100% Terpetakan Spasial',
                pageNum: '1'
            },
            right: {
                runningHeader: 'BAB II • DEMOGRAFI',
                tag: 'STRUKTUR PENDUDUK',
                title: 'Usia Produktif & SDM',
                subtitle: '48,4% Usia 25–59 Tahun',
                body: '• Anak-anak (0–14 Th): 1.705 Jiwa (24,8%)\n• Pemuda (15–24 Th): 1.238 Jiwa (18,0%)\n• Usia Produktif (25–59 Th): 3.329 Jiwa (48,4%)\n• Lansia (60+ Th): 600 Jiwa (8,7%)\nRasio jenis kelamin seimbang antara 3.498 laki-laki dan 3.374 perempuan.',
                highlight: 'Basis Data SIAK & Lapangan',
                pageNum: '2'
            }
        },
        {
            pages: '5-6 / 12',
            left: {
                runningHeader: 'BAB III • KESEJAHTERAAN',
                tag: 'KEMISKINAN & DESIL P3KE',
                title: 'Penurunan Kemiskinan',
                subtitle: 'Periode 2024 – 2026',
                body: '• Desil 1 (Sangat Miskin): Turun 118 → 74 KK\n• Desil 2 (Miskin): Turun 185 → 141 KK\n• Desil 3 (Hampir Miskin): Turun 264 → 229 KK\n• Keluarga Sejahtera/Mandiri: Naik 895 → 1.060 KK\nPenyaluran PKH (182 KK), BPNT (256 KK), & BLT (74 KK) semakin tepat sasaran.',
                highlight: 'Data Terpadu P3KE & DTKS',
                pageNum: '3'
            },
            right: {
                runningHeader: 'BAB III • PERUMAHAN',
                tag: 'INFRASTRUKTUR DASAR',
                title: 'Sanitasi & Hunian Layak',
                subtitle: 'Capaian Layanan Dasar 2026',
                body: '• Akses Air Bersih Layak: 94% (1.742 KK)\n• Kepemilikan Jamban Sehat: 91% (1.685 KK)\n• Pelanggan Listrik PLN: 98% (1.812 KK)\n• Rumah Tidak Layak Huni (RTLH): Menurun dari 68 menjadi 32 unit rumah.',
                highlight: 'Standar Desa Sehat & Mandiri',
                pageNum: '4'
            }
        },
        {
            pages: '7-8 / 12',
            left: {
                runningHeader: 'BAB IV • POTENSI EKONOMI',
                tag: 'KLASTER KOMODITAS & IKM',
                title: '173 Unit IKM Aktif',
                subtitle: 'Perkebunan & Perikanan',
                body: '• Desa Lapolu: 75 IKM (Cengkeh & Olahan)\n• Desa Tanggeawo: 46 IKM (Kakao Mandiri)\n• Desa Mattiro Bulu: 20 IKM (Nilam & Cengkeh)\n• Desa Koroha: 16 IKM (Kakao & Pesisir)\n• Desa Kamisi: 14 IKM (Perikanan Tangkap)\n• Kel. Mala-Mala: 2 IKM (Jasa & Perdagangan)',
                highlight: 'Penggerak Ekonomi Desa Madani',
                pageNum: '5'
            },
            right: {
                runningHeader: 'BAB IV • APBDES',
                tag: 'TRANSPARANSI ANGGARAN',
                title: 'Realisasi APBDes 2026',
                subtitle: 'Serapan Pembangunan 92,4%',
                body: '• Pendapatan Desa: Rp 1.485.200.000\n• Penyelenggaraan Pemdes: Rp 524.150.000\n• Pelaksanaan Pembangunan: Rp 685.400.000\n• Pembinaan Kemasyarakatan: Rp 148.900.000\n• Pemberdayaan Masyarakat: Rp 112.200.000\n• Penanggulangan Bencana: Rp 72.000.000',
                highlight: 'Akuntabel & Partisipatif',
                pageNum: '6'
            }
        },
        {
            pages: '9-10 / 12',
            left: {
                runningHeader: 'BAB V • EVALUASI',
                tag: 'CAPAIAN PEMBINAAN',
                title: 'Skor Evaluasi Desa Cantik',
                subtitle: 'Rata-rata Kabupaten 85,2 / 100',
                body: 'Seluruh 6 desa binaan telah menyelesaikan Tahap 1 (Persiapan & SK Agen), Tahap 2 (Pengumpulan PODES), Tahap 3 (Pengolahan & Penilaian Mandiri), serta Tahap 4 (Publikasi Monografi & Infografis).',
                highlight: 'Terverifikasi BPS Kolaka Utara',
                pageNum: '7'
            },
            right: {
                runningHeader: 'PENUTUP',
                tag: 'SATU DATA INDONESIA',
                title: 'Menuju Desa Mandiri Data',
                subtitle: 'Kolaka Utara Sejahtera 2026',
                body: 'Pemutakhiran data secara berkala setiap semester oleh agen statistik desa menjadi kunci keberlanjutan pembangunan desa yang terukur, transparan, dan berkeadilan bagi seluruh warga.',
                signature: 'Terima Kasih\nPortal Desa Madani x Desa Cantik',
                highlight: 'Kode Wilayah 7408 • Sultra',
                pageNum: '8'
            }
        }
    ];

    const flipbookState = {
        spreadIndex: 0,
        autoPlay: true,
        timerId: null,
        dragStartX: null
    };

    const infoSlideState = {
        leftIdx: 0,
        rightIdx: 0
    };

    const INFO_LEFT_POSTERS = [
        {
            title: 'INFOGRAFIS GEOGRAFI',
            subtitle: '6 Desa Binaan • Kab. Kolaka Utara',
            accent: 'from-[#f8fafc] via-[#d7ecec] to-[#5ba4a4]',
            statTitle: 'Total Penduduk',
            statVal: '6.872 Jiwa',
            col1Title: 'Kec. Kodeoha',
            col1: ['Desa Kamisi (1.576 Jiwa)', 'Desa Koroha (1.340 Jiwa)', 'Kel. Mala-Mala (1.272 Jiwa)'],
            col2Title: 'Kec. Tiwu',
            col2: ['Desa Lapolu (1.264 Jiwa)', 'Desa Mattiro Bulu (856 Jiwa)', 'Desa Tanggeawo (564 Jiwa)'],
            footerLeft: '1.832 Kepala Keluarga',
            footerRight: '44 Indikator PODES'
        },
        {
            title: 'INFOGRAFIS PERUMAHAN',
            subtitle: 'Sanitasi & Infrastruktur Dasar 2026',
            accent: 'from-[#f8fafc] via-[#d7ecec] to-[#4e9a9a]',
            statTitle: 'Keluarga Terlayani',
            statVal: '1.832 KK',
            col1Title: 'Akses Layanan Dasar',
            col1: ['Air Bersih Layak: 94%', 'Jamban Sehat: 91%', 'Listrik PLN: 98%'],
            col2Title: 'Kualitas Hunian',
            col2: ['Rumah Layak Huni: 98,2%', 'RTLH Intervensi: 32 KK', 'Drainase Lingkungan: 89%'],
            footerLeft: 'Standar Desa Sehat',
            footerRight: 'Terverifikasi SDI 2026'
        },
        {
            title: 'INFOGRAFIS EKONOMI',
            subtitle: 'Potensi Komoditas & Klaster IKM',
            accent: 'from-[#f8fafc] via-[#dcece2] to-[#4F5B45]',
            statTitle: 'Total Unit IKM',
            statVal: '173 IKM',
            col1Title: 'Klaster Unggulan',
            col1: ['Desa Lapolu: 75 IKM', 'Desa Tanggeawo: 46 IKM', 'Desa Mattiro Bulu: 20 IKM'],
            col2Title: 'Pesisir & Perkebunan',
            col2: ['Desa Koroha: 16 IKM', 'Desa Kamisi: 14 IKM', 'Kel. Mala-Mala: 2 IKM'],
            footerLeft: 'Kakao, Cengkeh & Perikanan',
            footerRight: 'PODES BPS 2025/2026'
        }
    ];

    const INFO_RIGHT_POSTERS = [
        {
            badge: 'APBDes',
            year: 'TAHUN ANGGARAN 2026',
            desa: 'RATA-RATA 6 DESA BINAAN KOLAKA UTARA',
            pendapatan: 'Rp 1.485.200.000',
            pad: 'Rp 98.400.000',
            transfer: 'Rp 1.356.800.000',
            lain: 'Rp 30.000.000',
            pembiayaan: 'Rp 112.500.000',
            belanja: 'Rp 1.542.650.000',
            b1: 'Rp 524.150.000',
            b2: 'Rp 685.400.000',
            b3: 'Rp 148.900.000',
            b4: 'Rp 112.200.000',
            b5: 'Rp 72.000.000'
        },
        {
            badge: 'APBDes',
            year: 'TAHUN ANGGARAN 2025',
            desa: 'REALISASI ANGGARAN DESA CANTIK KOLUT',
            pendapatan: 'Rp 1.392.450.000',
            pad: 'Rp 86.200.000',
            transfer: 'Rp 1.280.250.000',
            lain: 'Rp 26.000.000',
            pembiayaan: 'Rp 95.800.000',
            belanja: 'Rp 1.448.100.000',
            b1: 'Rp 492.000.000',
            b2: 'Rp 640.500.000',
            b3: 'Rp 138.600.000',
            b4: 'Rp 108.000.000',
            b5: 'Rp 69.000.000'
        }
    ];

    const explorerState = {
        explorerVisible: false,
        statKey: 'umur_rentang',
        viewMode: 'pie', // 'bar' | 'pie' | 'sheet'
        villageKey: 'all',
        openGroups: { penduduk: true, bantuan: true, keluarga: false }
    };

    const chartInstances = {};

    function getThemeTokens(theme) {
        if (theme === 'madani') {
            return {
                primary: '#4F5B45',
                dark: '#262626',
                accent: '#93A384',
                softBg: '#eff2ec',
                pillActive: 'bg-[#4F5B45] text-white border-[#4F5B45]',
                pillIdle: 'bg-white text-[#262626] border-slate-200 hover:border-[#93A384] hover:bg-[#eff2ec]',
                barGradient: 'from-[#262626] via-[#3a4332] to-[#4F5B45]',
                btnPrimary: 'bg-gradient-to-br from-[#4F5B45] to-[#262626] text-white hover:opacity-95',
                btnSoft: 'bg-[#eff2ec] text-[#4F5B45] border border-[#93A384]/50 hover:bg-[#e8ede4]',
                iconBox: 'bg-[#e8ede4] text-[#4F5B45]',
                textAccent: 'text-[#4F5B45]',
                textDark: 'text-[#262626]',
                chartPalette: ['#4F5B45', '#93A384', '#262626', '#6b7a5e', '#b5c2a8', '#3f4837', '#7d8c6f', '#c7d1bd', '#525252']
            };
        }
        return {
            primary: '#059669',
            dark: '#0f172a',
            accent: '#10b981',
            softBg: '#ecfdf5',
            pillActive: 'bg-emerald-600 text-white border-emerald-600',
            pillIdle: 'bg-white text-slate-700 border-slate-200 hover:border-emerald-300 hover:bg-emerald-50',
            barGradient: 'from-slate-900 via-emerald-900 to-emerald-700',
            btnPrimary: 'bg-emerald-600 hover:bg-emerald-700 text-white',
            btnSoft: 'bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-100',
            iconBox: 'bg-emerald-100 text-emerald-700',
            textAccent: 'text-emerald-700',
            textDark: 'text-slate-900',
            chartPalette: ['#059669', '#0284c7', '#f59e0b', '#0d9488', '#6366f1', '#10b981', '#ea580c', '#64748b', '#0f766e']
        };
    }

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function getScaledRows(statKey, villageKey) {
        const ds = STAT_DATASETS[statKey] || STAT_DATASETS.umur_rentang;
        const factor = (VILLAGE_FACTORS[villageKey] || VILLAGE_FACTORS.all).factor;
        const rows = ds.rows.map(r => ({
            k: r.k,
            p1: Math.max(1, Math.round(r.p1 * factor)),
            p2: Math.max(1, Math.round(r.p2 * factor)),
            p3: Math.max(1, Math.round(r.p3 * factor))
        }));
        const totalP3 = rows.reduce((s, r) => s + r.p3, 0) || 1;
        return {
            title: ds.title,
            rows: rows.map(r => ({
                ...r,
                pct: ((r.p3 / totalP3) * 100).toFixed(1),
                diff: r.p3 - r.p1
            })),
            totalP1: rows.reduce((s, r) => s + r.p1, 0),
            totalP2: rows.reduce((s, r) => s + r.p2, 0),
            totalP3: totalP3
        };
    }

    function drawExplorerChart(mountId, theme) {
        if (typeof Chart === 'undefined') return;
        const canvas = document.getElementById(mountId + '_chartCanvas');
        if (!canvas) return;
        if (chartInstances[mountId]) {
            chartInstances[mountId].destroy();
        }
        const t = getThemeTokens(theme);
        const data = getScaledRows(explorerState.statKey, explorerState.villageKey);
        const labels = data.rows.map(r => r.k);
        const values = data.rows.map(r => r.p3);
        const isBar = explorerState.viewMode === 'bar';

        chartInstances[mountId] = new Chart(canvas.getContext('2d'), {
            type: isBar ? 'bar' : 'doughnut',
            data: {
                labels: labels,
                datasets: isBar ? [
                    { label: 'Periode 1 (2024)', data: data.rows.map(r => r.p1), backgroundColor: '#cbd5e1', borderRadius: 6 },
                    { label: 'Periode 2 (2025)', data: data.rows.map(r => r.p2), backgroundColor: t.accent, borderRadius: 6 },
                    { label: 'Periode 3 (2026)', data: values, backgroundColor: t.primary, borderRadius: 6 }
                ] : [{
                    data: values,
                    backgroundColor: labels.map((_, idx) => t.chartPalette[idx % t.chartPalette.length]),
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: isBar ? 'top' : 'right',
                        labels: { boxWidth: 12, font: { size: 11, family: 'Plus Jakarta Sans' } }
                    }
                },
                scales: isBar ? {
                    y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                    x: { grid: { display: false }, ticks: { font: { size: 10 } } }
                } : {}
            }
        });
    }

    function exportExplorerCsv() {
        const data = getScaledRows(explorerState.statKey, explorerState.villageKey);
        const vName = (VILLAGE_FACTORS[explorerState.villageKey] || VILLAGE_FACTORS.all).name;
        let csv = `"No","Kategori (${vName})","Periode 1 (2024)","Periode 2 (2025)","Periode 3 (2026)","Persentase (%)"\n`;
        data.rows.forEach((r, idx) => {
            csv += `${idx + 1},"${r.k}",${r.p1},${r.p2},${r.p3},${r.pct}%\n`;
        });
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `DesaMadani_${explorerState.statKey}_${explorerState.villageKey}_3Periode.csv`;
        a.click();
        URL.revokeObjectURL(url);
    }

    function navigateTarget(action) {
        if (typeof window.switchNavMenu === 'function') {
            window.switchNavMenu(action);
            return;
        }
        const map = { monografi: '#output', publikasi: '#output', tentang: '#desa', podes: '#dashboard' };
        document.querySelector(map[action] || '#dashboard')?.scrollIntoView({ behavior: 'smooth' });
    }

    function closeArticleModal() {
        const modal = document.getElementById('descanArticleModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        document.body.style.overflow = '';
    }

    function shareArticle(platform, articleId) {
        const art = ARTICLES.find(a => a.id === articleId);
        if (!art) return;
        const pageUrl = window.location.origin + window.location.pathname + '#berita-' + encodeURIComponent(art.id);
        const text = art.judul + ' - Portal Desa Cantik BPS Kab. Kolaka Utara';
        if (platform === 'copy') {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(pageUrl).catch(() => {});
            }
            const toast = document.getElementById('descanArticleShareToast');
            if (toast) {
                toast.classList.remove('hidden');
                setTimeout(() => toast.classList.add('hidden'), 2400);
            }
            return;
        }
        let shareUrl = '';
        if (platform === 'whatsapp') {
            shareUrl = 'https://wa.me/?text=' + encodeURIComponent(text + ' ' + pageUrl);
        } else if (platform === 'facebook') {
            shareUrl = 'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(pageUrl);
        } else if (platform === 'twitter') {
            shareUrl = 'https://twitter.com/intent/tweet?text=' + encodeURIComponent(text) + '&url=' + encodeURIComponent(pageUrl);
        }
        if (shareUrl) {
            window.open(shareUrl, '_blank', 'noopener,noreferrer');
        }
    }

    function openArticleModal(articleId) {
        const art = ARTICLES.find(a => a.id === articleId);
        if (!art) return;
        let modal = document.getElementById('descanArticleModal');
        if (!modal) {
            modal = document.createElement('div');
            modal.id = 'descanArticleModal';
            modal.className = 'fixed inset-0 z-[100] hidden flex flex-col w-full h-full min-h-screen bg-white overflow-hidden';
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeArticleModal();
                }
            });
            document.body.appendChild(modal);
        } else {
            modal.className = 'fixed inset-0 z-[100] hidden flex flex-col w-full h-full min-h-screen bg-white overflow-hidden';
        }

        const relatedArticles = ARTICLES.filter(a => a.id !== art.id);
        const paragrafList = Array.isArray(art.paragraf) && art.paragraf.length ? art.paragraf : [art.konten];
        const poinList = Array.isArray(art.poinPenting) ? art.poinPenting : [];
        const tagList = Array.isArray(art.tags) ? art.tags : ['Desa Cantik', 'BPS Kolaka Utara'];

        modal.innerHTML = `
            <div class="w-full h-full flex flex-col bg-white overflow-hidden animate-[fadeIn_0.15s_ease-out]">
                <!-- Top Sticky Editorial Header (Full Width Edge to Edge) -->
                <header class="w-full bg-white border-b border-slate-200 shrink-0 sticky top-0 z-30 shadow-xs">
                    <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between gap-4">
                        <nav class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-500 overflow-hidden">
                            <button type="button" onclick="window.DescanBerandaWidgets.closeArticleModal()" class="hover:text-emerald-700 transition cursor-pointer shrink-0">Beranda</button>
                            <i class="bi bi-chevron-right text-[10px] text-slate-400 shrink-0"></i>
                            <button type="button" onclick="window.DescanBerandaWidgets.closeArticleModal(); document.getElementById('berita')?.scrollIntoView({behavior:'smooth'});" class="hover:text-emerald-700 transition cursor-pointer truncate">Berita &amp; Kegiatan</button>
                            <i class="bi bi-chevron-right text-[10px] text-slate-400 shrink-0"></i>
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 text-xs font-bold border border-emerald-200/60 shrink-0">${escapeHtml(art.kategori)}</span>
                        </nav>
                        <button type="button" onclick="window.DescanBerandaWidgets.closeArticleModal()" class="inline-flex items-center gap-2 px-3.5 sm:px-4 py-1.5 sm:py-2 rounded-xl bg-slate-100 hover:bg-slate-200 active:scale-95 text-slate-800 text-xs sm:text-sm font-bold transition cursor-pointer shrink-0 shadow-2xs">
                            <i class="bi bi-x-lg text-xs"></i>
                            <span>Tutup</span>
                        </button>
                    </div>
                </header>

                <!-- Scrollable Article Body (Full Viewport Height Edge to Edge) -->
                <main class="overflow-y-auto flex-1 w-full bg-[#FAFCFB]">
                    <div class="w-full max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
                        <!-- Main News Column (8 cols) -->
                        <article class="lg:col-span-8 space-y-5">
                            <!-- Title & Byline -->
                            <header class="space-y-3 border-b border-slate-100 pb-4">
                                <div class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-emerald-700">
                                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                    <span>Warta Statistik Desa Cantik</span>
                                </div>
                                <h2 class="text-xl sm:text-2xl lg:text-3xl font-black text-slate-900 leading-tight tracking-tight">${escapeHtml(art.judul)}</h2>
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500 font-medium">
                                        <span class="font-bold text-slate-800"><i class="bi bi-person-circle text-emerald-700 mr-1"></i>${escapeHtml(art.penulis)}</span>
                                        <span>•</span>
                                        <span><i class="bi bi-calendar3 mr-1"></i>${escapeHtml(art.waktu || art.tanggal)}</span>
                                        <span>•</span>
                                        <span class="text-emerald-700 font-semibold">${escapeHtml(art.waktuBaca || '3 Menit Baca')}</span>
                                    </div>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <span class="text-[11px] font-semibold text-slate-400 mr-1">Bagikan:</span>
                                        <button type="button" onclick="window.DescanBerandaWidgets.shareArticle('whatsapp', '${art.id}')" title="Bagikan ke WhatsApp" class="w-7 h-7 rounded-full bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white flex items-center justify-center transition cursor-pointer"><i class="bi bi-whatsapp text-xs"></i></button>
                                        <button type="button" onclick="window.DescanBerandaWidgets.shareArticle('facebook', '${art.id}')" title="Bagikan ke Facebook" class="w-7 h-7 rounded-full bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white flex items-center justify-center transition cursor-pointer"><i class="bi bi-facebook text-xs"></i></button>
                                        <button type="button" onclick="window.DescanBerandaWidgets.shareArticle('twitter', '${art.id}')" title="Bagikan ke X" class="w-7 h-7 rounded-full bg-slate-100 hover:bg-slate-900 text-slate-700 hover:text-white flex items-center justify-center transition cursor-pointer"><i class="bi bi-twitter-x text-xs"></i></button>
                                        <button type="button" onclick="window.DescanBerandaWidgets.shareArticle('copy', '${art.id}')" title="Salin Tautan" class="w-7 h-7 rounded-full bg-slate-100 hover:bg-emerald-700 text-slate-700 hover:text-white flex items-center justify-center transition cursor-pointer"><i class="bi bi-link-45deg text-sm"></i></button>
                                    </div>
                                </div>
                                <div id="descanArticleShareToast" class="hidden text-[11px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-lg">
                                    <i class="bi bi-check-circle-fill mr-1"></i> Tautan berita berhasil disalin ke papan klip.
                                </div>
                            </header>

                            <!-- Featured Photo + Caption -->
                            <figure class="space-y-2">
                                <div class="aspect-video w-full rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 shadow-xs">
                                    <img src="${escapeHtml(art.gambar)}" alt="${escapeHtml(art.judul)}" class="w-full h-full object-cover object-top">
                                </div>
                                <figcaption class="text-[11px] text-slate-500 leading-relaxed flex items-start gap-1.5 px-1">
                                    <i class="bi bi-camera-fill text-slate-400 mt-0.5 shrink-0"></i>
                                    <span>${escapeHtml(art.captionFoto || art.ringkasan)} <strong class="text-slate-600">(Dok. BPS Kabupaten Kolaka Utara)</strong></span>
                                </figcaption>
                            </figure>

                            <!-- Systematic News Content -->
                            <div class="space-y-4 text-sm sm:text-[15px] text-slate-700 leading-relaxed">
                                <p class="text-slate-800 font-medium leading-relaxed">
                                    <strong class="text-slate-950 font-black">${escapeHtml(art.lokasi || 'Lasusua, Kolaka Utara')} —</strong> ${escapeHtml(art.lead || art.konten)}
                                </p>

                                ${paragrafList.map(p => `<p>${escapeHtml(p)}</p>`).join('')}

                                ${poinList.length ? `
                                    <div class="my-5 p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                                        <h4 class="text-xs sm:text-sm font-black uppercase tracking-wider text-slate-900 flex items-center gap-2">
                                            <i class="bi bi-list-check text-emerald-700 text-base"></i>
                                            <span>${escapeHtml(art.subjudul || 'Poin Penting Kegiatan')}</span>
                                        </h4>
                                        <ul class="space-y-2 text-xs sm:text-sm text-slate-700">
                                            ${poinList.map(pt => `
                                                <li class="flex items-start gap-2.5">
                                                    <i class="bi bi-check-circle-fill text-emerald-600 mt-0.5 shrink-0"></i>
                                                    <span>${escapeHtml(pt)}</span>
                                                </li>
                                            `).join('')}
                                        </ul>
                                    </div>
                                ` : ''}

                                ${art.kutipan ? `
                                    <blockquote class="my-5 pl-4 sm:pl-5 py-2 border-l-4 border-emerald-600 bg-emerald-50/40 rounded-r-xl space-y-1.5">
                                        <p class="text-sm sm:text-[15px] italic font-medium text-slate-800">"${escapeHtml(art.kutipan.teks)}"</p>
                                        <footer class="text-xs font-bold text-emerald-800">— ${escapeHtml(art.kutipan.sumber)}</footer>
                                    </blockquote>
                                ` : ''}
                            </div>

                            <!-- Tags & Bottom Back Button -->
                            <footer class="pt-4 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="text-[11px] font-bold text-slate-400 mr-1">Topik:</span>
                                    ${tagList.map(tag => `<span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-[11px] font-semibold">#${escapeHtml(tag.replace(/\s+/g, ''))}</span>`).join('')}
                                </div>
                                <button type="button" onclick="window.DescanBerandaWidgets.closeArticleModal()" class="px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition cursor-pointer flex items-center gap-1.5">
                                    <i class="bi bi-arrow-left"></i>
                                    <span>Kembali ke Daftar Berita</span>
                                </button>
                            </footer>
                        </article>

                        <!-- Right Sidebar: Pilihan Redaksi / Berita Lainnya (4 cols) -->
                        <aside class="lg:col-span-4 space-y-5 lg:border-l lg:border-slate-200 lg:pl-6">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between border-b-2 border-emerald-700 pb-2">
                                    <h3 class="text-sm font-black uppercase tracking-wider text-slate-900">Pilihan Redaksi</h3>
                                    <span class="text-[11px] font-bold text-emerald-700">${relatedArticles.length} Berita Lain</span>
                                </div>
                                <div class="divide-y divide-slate-100">
                                    ${relatedArticles.map(rel => `
                                        <button type="button" onclick="window.DescanBerandaWidgets.openArticleModal('${rel.id}')" class="w-full py-3 flex items-start gap-3 text-left group cursor-pointer hover:bg-slate-50 rounded-xl px-2 -mx-2 transition">
                                            <div class="w-20 h-14 rounded-lg overflow-hidden bg-slate-100 shrink-0 border border-slate-200">
                                                <img src="${escapeHtml(rel.gambar)}" alt="${escapeHtml(rel.judul)}" class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-300">
                                            </div>
                                            <div class="min-w-0 space-y-1">
                                                <span class="inline-block text-[10px] font-bold text-emerald-700 uppercase tracking-wide">${escapeHtml(rel.kategori)}</span>
                                                <h4 class="text-xs font-bold text-slate-800 group-hover:text-emerald-700 leading-snug line-clamp-2 transition">${escapeHtml(rel.judul)}</h4>
                                                <div class="text-[10px] text-slate-400 font-medium">${escapeHtml(rel.tanggal)}</div>
                                            </div>
                                        </button>
                                    `).join('')}
                                </div>
                            </div>

                            <!-- Quick Info Box -->
                            <div class="p-4 rounded-2xl bg-gradient-to-br from-[#062C22] to-[#0E7C5A] text-white space-y-2.5 shadow-sm">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-200">Portal Resmi Desa Cantik</div>
                                <h4 class="text-sm font-black leading-snug">Statistik Presisi 6 Desa Binaan Kolaka Utara</h4>
                                <p class="text-[11px] text-emerald-100/90 leading-relaxed">Akses data kependudukan 3 periode, monograf desa, serta publikasi flipbook resmi BPS.</p>
                                <button type="button" onclick="window.DescanBerandaWidgets.closeArticleModal(); document.getElementById('output')?.scrollIntoView({behavior:'smooth'});" class="w-full py-2 rounded-xl bg-white text-emerald-900 hover:bg-emerald-50 text-xs font-bold transition cursor-pointer">
                                    Jelajahi Pusat Publikasi →
                                </button>
                            </div>
                        </aside>
                    </div>
                </div>
            </main>
        </div>
        `;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
        const scrollBody = modal.querySelector('main') || modal.querySelector('.overflow-y-auto');
        if (scrollBody) scrollBody.scrollTop = 0;
    }

    function renderSidebarGroup(mountId, theme, groupKey, title, icon) {
        const t = getThemeTokens(theme);
        const isOpen = explorerState.openGroups[groupKey];
        const items = Object.entries(STAT_DATASETS).filter(([, ds]) => ds.group === groupKey);
        return `
            <div class="border border-slate-200 rounded-2xl overflow-hidden bg-white">
                <button type="button" onclick="window.DescanBerandaWidgets.toggleGroup('${mountId}', '${theme}', '${groupKey}')" class="w-full px-3.5 py-2.5 flex items-center justify-between text-xs font-black ${t.textDark} bg-slate-50/80 hover:bg-slate-100 transition cursor-pointer">
                    <span class="flex items-center gap-2">
                        <i class="bi ${icon} ${t.textAccent}"></i>
                        <span>${escapeHtml(title)}</span>
                    </span>
                    <i class="bi bi-chevron-${isOpen ? 'up' : 'down'} text-[11px] text-slate-400"></i>
                </button>
                <div class="${isOpen ? '' : 'hidden'} divide-y divide-slate-100">
                    ${items.map(([key, ds]) => {
            const active = explorerState.statKey === key;
            return `
                            <button type="button" onclick="window.DescanBerandaWidgets.selectStat('${mountId}', '${theme}', '${key}')" class="w-full text-left px-3.5 py-2 text-xs font-semibold transition cursor-pointer ${active ? t.pillActive : 'text-slate-700 hover:bg-slate-50'}">
                                ${escapeHtml(ds.label)}
                            </button>
                        `;
        }).join('')}
                </div>
            </div>
        `;
    }

    function render(mountId, options) {
        const mount = document.getElementById(mountId);
        if (!mount) return;
        const theme = (options && options.theme) || mount.dataset.theme || 'descan';
        const activeCat = (options && options.category) || mount.dataset.category || 'Terbaru';
        mount.dataset.theme = theme;
        mount.dataset.category = activeCat;
        const t = getThemeTokens(theme);

        const filtered = activeCat === 'Terbaru'
            ? ARTICLES.slice(0, 3)
            : ARTICLES.filter(a => a.kategori === activeCat).slice(0, 3);

        const scaled = getScaledRows(explorerState.statKey, explorerState.villageKey);

        mount.innerHTML = `
            <div class="space-y-8">
                <!-- 2. STATISTIK PENDUDUK (MONOGRAFI, PROFIL, POTENSI) -->
                <section class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-xs space-y-5">
                    <div class="rounded-2xl bg-gradient-to-r ${t.barGradient} text-white px-5 py-3 flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <i class="bi bi-bar-chart-line-fill text-base opacity-90"></i>
                            <span class="text-xs sm:text-sm font-black uppercase tracking-wider">Statistik Penduduk</span>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider bg-white/15 px-2.5 py-0.5 rounded-full">PODES &amp; SIAK 2026</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <button type="button" onclick="window.DescanBerandaWidgets.navigateTarget('publikasi')" class="text-left p-5 rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-slate-50 hover:shadow-md hover:-translate-y-0.5 transition cursor-pointer flex items-center gap-4 group">
                            <div class="w-12 h-12 rounded-2xl ${t.iconBox} flex items-center justify-center text-2xl shrink-0 group-hover:scale-105 transition">
                                <i class="bi bi-book-half"></i>
                            </div>
                            <div>
                                <div class="text-[10px] font-black uppercase tracking-wider ${t.textAccent}">Buku Digital</div>
                                <div class="text-base font-black ${t.textDark}">Monografi Desa</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Rekap demografi, wilayah &amp; indikator sektoral</div>
                            </div>
                        </button>

                        <button type="button" onclick="window.DescanBerandaWidgets.navigateTarget('tentang')" class="text-left p-5 rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-slate-50 hover:shadow-md hover:-translate-y-0.5 transition cursor-pointer flex items-center gap-4 group">
                            <div class="w-12 h-12 rounded-2xl ${t.iconBox} flex items-center justify-center text-2xl shrink-0 group-hover:scale-105 transition">
                                <i class="bi bi-buildings-fill"></i>
                            </div>
                            <div>
                                <div class="text-[10px] font-black uppercase tracking-wider ${t.textAccent}">Identitas Wilayah</div>
                                <div class="text-base font-black ${t.textDark}">Profil Desa</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Struktur aparatur, dusun, dan tata batas</div>
                            </div>
                        </button>

                        <button type="button" onclick="window.DescanBerandaWidgets.navigateTarget('podes')" class="text-left p-5 rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-slate-50 hover:shadow-md hover:-translate-y-0.5 transition cursor-pointer flex items-center gap-4 group">
                            <div class="w-12 h-12 rounded-2xl ${t.iconBox} flex items-center justify-center text-2xl shrink-0 group-hover:scale-105 transition">
                                <i class="bi bi-award-fill"></i>
                            </div>
                            <div>
                                <div class="text-[10px] font-black uppercase tracking-wider ${t.textAccent}">Komoditas &amp; IKM</div>
                                <div class="text-base font-black ${t.textDark}">Potensi Desa</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Perkebunan, perikanan, dan usaha rakyat</div>
                            </div>
                        </button>
                    </div>
                </section>

                <!-- 3. DATA PUBLIKASI DESA & STATISTIK EXPLORER (SENDANGSARI + SPREADSHEET 3 PERIODE) -->
                <section id="${mountId}_explorerSection" class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-xs space-y-6">
                    <div class="rounded-2xl bg-gradient-to-r ${t.barGradient} text-white px-5 py-3 flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <i class="bi bi-table text-base opacity-90"></i>
                            <span class="text-xs sm:text-sm font-black uppercase tracking-wider">Data Publikasi Desa &amp; Spreadsheet 3 Periode</span>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider bg-white/15 px-2.5 py-0.5 rounded-full">Periode 1 • 2 • 3</span>
                    </div>

                    <!-- 8 Shortcut Pills (Klik untuk membuka halaman Statistik & Spreadsheet 3 Periode) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        ${DATA_PUBLIKASI_SHORTCUTS.map(item => `
                            <button type="button" onclick="window.DescanBerandaWidgets.openStatistikPage('${theme}', '${item.key}')" class="w-full px-4 py-3 rounded-2xl ${t.btnSoft} text-xs font-extrabold tracking-wide uppercase flex items-center justify-between gap-2 transition cursor-pointer text-left">
                                <span class="flex items-center gap-2.5">
                                    <i class="bi bi-file-earmark-bar-graph-fill text-sm"></i>
                                    <span>${escapeHtml(item.label)}</span>
                                </span>
                                <i class="bi bi-arrow-up-right text-xs opacity-70"></i>
                            </button>
                        `).join('')}
                    </div>
                </section>

                <!-- 4. INFOGRAFIS (2-POSTER VERTICAL CAROUSEL GAYA REFERENSI) -->
                <section class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-xs space-y-6">
                    <div class="rounded-2xl bg-gradient-to-r ${t.barGradient} text-white px-5 py-3 flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <i class="bi bi-pie-chart-fill text-base opacity-90"></i>
                            <span class="text-xs sm:text-sm font-black uppercase tracking-wider">Infografis</span>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider bg-white/15 px-2.5 py-0.5 rounded-full">Poster Visual 2026</span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start max-w-5xl mx-auto">
                        <!-- LEFT POSTER: INFOGRAFIS GEOGRAFI / PERUMAHAN / EKONOMI -->
                        ${(() => {
                const p = INFO_LEFT_POSTERS[infoSlideState.leftIdx] || INFO_LEFT_POSTERS[0];
                return `
                                <div class="space-y-3">
                                    <div class="rounded-2xl border border-slate-200 shadow-lg overflow-hidden bg-gradient-to-b ${p.accent} p-5 sm:p-6 min-h-[470px] flex flex-col justify-between text-slate-900 relative">
                                        <!-- Top Logos -->
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-2">
                                                <img src="/images/logo_kolaka_utara.png" alt="Kolut" class="h-7 w-auto object-contain">
                                                <div class="text-[9px] font-black uppercase leading-tight text-slate-800">Pemkab<br>Kolaka Utara</div>
                                            </div>
                                            <img src="/images/logo_bps.png" alt="BPS" class="h-6 w-auto object-contain">
                                        </div>

                                        <!-- Big Title -->
                                        <div class="pt-3">
                                            <div class="text-2xl sm:text-3xl font-black tracking-tight text-[#0d5c63] leading-none">${escapeHtml(p.title.split(' ')[0])}</div>
                                            <div class="text-2xl sm:text-3xl font-black tracking-tight text-[#c81e2b] leading-tight">${escapeHtml(p.title.split(' ').slice(1).join(' '))}</div>
                                            <div class="text-xs font-bold text-[#0d5c63] mt-0.5">${escapeHtml(p.subtitle)}</div>
                                        </div>

                                        <!-- Center Highlight Map/Badge -->
                                        <div class="my-4 text-center space-y-1">
                                            <div class="text-[11px] font-bold text-slate-700">${escapeHtml(p.statTitle)}</div>
                                            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#0d5c63] text-white text-sm font-black shadow-md">
                                                <i class="bi bi-geo-alt-fill text-amber-300"></i>
                                                <span>${escapeHtml(p.statVal)}</span>
                                            </div>
                                        </div>

                                        <!-- 2-Column Breakdown -->
                                        <div class="grid grid-cols-2 gap-3 text-[11px]">
                                            <div class="bg-white/75 backdrop-blur-xs rounded-xl p-3 border border-white/80 space-y-1">
                                                <div class="px-2 py-0.5 rounded-full bg-[#0d5c63] text-white text-[9px] font-black uppercase inline-block mb-1">${escapeHtml(p.col1Title)}</div>
                                                ${p.col1.map(item => `<div class="font-bold text-slate-800 leading-snug">• ${escapeHtml(item)}</div>`).join('')}
                                            </div>
                                            <div class="bg-white/75 backdrop-blur-xs rounded-xl p-3 border border-white/80 space-y-1">
                                                <div class="px-2 py-0.5 rounded-full bg-[#0d5c63] text-white text-[9px] font-black uppercase inline-block mb-1">${escapeHtml(p.col2Title)}</div>
                                                ${p.col2.map(item => `<div class="font-bold text-slate-800 leading-snug">• ${escapeHtml(item)}</div>`).join('')}
                                            </div>
                                        </div>

                                        <!-- Bottom Strip -->
                                        <div class="pt-3 mt-3 border-t border-slate-900/10 flex items-center justify-between text-[10px] font-black text-slate-800">
                                            <span>${escapeHtml(p.footerLeft)}</span>
                                            <span>${escapeHtml(p.footerRight)}</span>
                                        </div>
                                    </div>

                                    <!-- Pagination Dots -->
                                    <div class="flex items-center justify-center gap-2">
                                        ${INFO_LEFT_POSTERS.map((_, i) => `
                                            <button type="button" onclick="window.DescanBerandaWidgets.setInfoSlide('${mountId}', '${theme}', 'left', ${i})" class="w-2.5 h-2.5 rounded-full transition cursor-pointer ${i === infoSlideState.leftIdx ? 'bg-[#c81e2b] scale-110' : 'bg-slate-300 hover:bg-slate-400'}" title="Slide ${i + 1}"></button>
                                        `).join('')}
                                    </div>
                                </div>
                            `;
            })()}

                        <!-- RIGHT POSTER: APBDes / KEUANGAN DESA -->
                        ${(() => {
                const r = INFO_RIGHT_POSTERS[infoSlideState.rightIdx] || INFO_RIGHT_POSTERS[0];
                return `
                                <div class="space-y-3">
                                    <div class="rounded-2xl border border-amber-300 shadow-lg overflow-hidden bg-gradient-to-b from-[#fcd116] via-[#f7c600] to-[#f2b705] p-5 sm:p-6 min-h-[470px] flex flex-col justify-between text-slate-950">
                                        <!-- Top Header -->
                                        <div class="flex items-center justify-between gap-2 pb-2 border-b border-slate-950/15">
                                            <div class="flex items-center gap-2">
                                                <img src="/images/logo_kolaka_utara.png" alt="Kolut" class="h-8 w-auto object-contain">
                                                <div class="text-[9px] font-black uppercase leading-tight">
                                                    KABUPATEN KOLAKA UTARA<br>
                                                    <span class="text-[8px] font-bold">${escapeHtml(r.desa)}</span>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <div class="text-xl sm:text-2xl font-black tracking-tight leading-none">${escapeHtml(r.badge)}</div>
                                                <div class="text-[9px] font-black uppercase">${escapeHtml(r.year)}</div>
                                            </div>
                                        </div>

                                        <!-- Pendapatan & Pembiayaan Red Pills -->
                                        <div class="space-y-2.5 my-2">
                                            <div class="text-center">
                                                <div class="text-[11px] font-black uppercase tracking-wider">PENDAPATAN</div>
                                                <div class="inline-block px-5 py-1 rounded-full bg-[#c81e2b] text-white text-base sm:text-lg font-black shadow-sm">${escapeHtml(r.pendapatan)}</div>
                                                <div class="grid grid-cols-3 gap-1 mt-1.5 text-[9px] font-bold text-slate-900 bg-white/40 rounded-lg p-1.5">
                                                    <div>PAD: ${escapeHtml(r.pad)}</div>
                                                    <div>Transfer: ${escapeHtml(r.transfer)}</div>
                                                    <div>Lain: ${escapeHtml(r.lain)}</div>
                                                </div>
                                            </div>

                                            <div class="text-center">
                                                <div class="text-[11px] font-black uppercase tracking-wider">PEMBIAYAAN</div>
                                                <div class="inline-block px-5 py-1 rounded-full bg-[#c81e2b] text-white text-sm sm:text-base font-black shadow-sm">${escapeHtml(r.pembiayaan)}</div>
                                            </div>

                                            <div class="text-center pt-1">
                                                <span class="text-xs sm:text-sm font-black uppercase">BELANJA </span>
                                                <span class="text-base sm:text-lg font-black">${escapeHtml(r.belanja)}</span>
                                            </div>
                                        </div>

                                        <!-- Green Bidang Cards -->
                                        <div class="grid grid-cols-2 gap-2 text-[10px]">
                                            <div class="bg-[#4cb718] text-white rounded-xl p-2 shadow-xs">
                                                <div class="font-black text-[9px] uppercase opacity-95">Penyelenggaraan Pemdes</div>
                                                <div class="font-black text-xs">${escapeHtml(r.b1)}</div>
                                            </div>
                                            <div class="bg-[#4cb718] text-white rounded-xl p-2 shadow-xs">
                                                <div class="font-black text-[9px] uppercase opacity-95">Pelaksanaan Pembangunan</div>
                                                <div class="font-black text-xs">${escapeHtml(r.b2)}</div>
                                            </div>
                                            <div class="bg-[#4cb718] text-white rounded-xl p-2 shadow-xs">
                                                <div class="font-black text-[9px] uppercase opacity-95">Pembinaan Kemasyarakatan</div>
                                                <div class="font-black text-xs">${escapeHtml(r.b3)}</div>
                                            </div>
                                            <div class="bg-[#4cb718] text-white rounded-xl p-2 shadow-xs">
                                                <div class="font-black text-[9px] uppercase opacity-95">Pemberdayaan Masyarakat</div>
                                                <div class="font-black text-xs">${escapeHtml(r.b4)}</div>
                                            </div>
                                            <div class="col-span-2 bg-[#4cb718] text-white rounded-xl p-2 shadow-xs flex items-center justify-between">
                                                <span class="font-black text-[9px] uppercase">Penanggulangan Bencana &amp; Mendesak</span>
                                                <span class="font-black text-xs">${escapeHtml(r.b5)}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Pagination Dots -->
                                    <div class="flex items-center justify-center gap-2">
                                        ${INFO_RIGHT_POSTERS.map((_, i) => `
                                            <button type="button" onclick="window.DescanBerandaWidgets.setInfoSlide('${mountId}', '${theme}', 'right', ${i})" class="w-2.5 h-2.5 rounded-full transition cursor-pointer ${i === infoSlideState.rightIdx ? 'bg-[#c81e2b] scale-110' : 'bg-slate-300 hover:bg-slate-400'}" title="Slide ${i + 1}"></button>
                                        `).join('')}
                                    </div>
                                </div>
                            `;
            })()}
                    </div>
                </section>

                <!-- 5. PUBLIKASI DESA CANTIK (INTERACTIVE AUTO-OPEN & SWIPEABLE FLIPBOOK) -->
                <section class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-xs space-y-5">
                    <div class="rounded-2xl bg-gradient-to-r ${t.barGradient} text-white px-5 py-3 flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <i class="bi bi-journal-bookmark-fill text-base opacity-90"></i>
                            <span class="text-xs sm:text-sm font-black uppercase tracking-wider">Publikasi Desa Cantik</span>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider bg-white/15 px-2.5 py-0.5 rounded-full">Buku Terbuka Otomatis • Geser Manual</span>
                    </div>

                    <!-- Dark Framed Flipbook Viewer (Matches Reference) -->
                    <div class="rounded-2xl overflow-hidden border border-slate-800 bg-[#1f2226] shadow-xl">
                        <!-- Top Viewer Bar -->
                        <div class="px-4 py-2 bg-[#2a2e33] border-b border-white/10 flex items-center justify-between text-[11px] text-slate-300">
                            <span class="font-bold flex items-center gap-1.5">
                                <i class="bi bi-book-half text-amber-300"></i>
                                <span>Publikasi Statistik Desa Cantik Kolaka Utara 2026</span>
                            </span>
                            <span id="${mountId}_flipAutoBadge" class="px-2.5 py-0.5 rounded-full bg-white/10 text-[10px] font-bold">
                                ${flipbookState.autoPlay ? 'Auto-Flip Aktif' : 'Mode Manual'}
                            </span>
                        </div>

                        <!-- Book Spread Stage (Swipeable) -->
                        <div id="${mountId}_flipStage"
                             onmousedown="window.DescanBerandaWidgets.flipDragStart(event)"
                             onmouseup="window.DescanBerandaWidgets.flipDragEnd(event, '${mountId}', '${theme}')"
                             ontouchstart="window.DescanBerandaWidgets.flipDragStart(event)"
                             ontouchend="window.DescanBerandaWidgets.flipDragEnd(event, '${mountId}', '${theme}')"
                             class="relative px-4 sm:px-12 py-6 sm:py-8 bg-gradient-to-b from-[#6e5e3e] via-[#8c7853] to-[#5d4f33] select-none cursor-grab active:cursor-grabbing">

                            <!-- Left Arrow -->
                            <button type="button" onclick="window.DescanBerandaWidgets.flipPrev('${mountId}', '${theme}')" class="absolute left-2 sm:left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/35 hover:bg-black/60 text-white flex items-center justify-center transition cursor-pointer z-10" title="Halaman Sebelumnya">
                                <i class="bi bi-chevron-left"></i>
                            </button>

                            <!-- Right Arrow -->
                            <button type="button" onclick="window.DescanBerandaWidgets.flipNext('${mountId}', '${theme}')" class="absolute right-2 sm:right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/35 hover:bg-black/60 text-white flex items-center justify-center transition cursor-pointer z-10" title="Halaman Berikutnya">
                                <i class="bi bi-chevron-right"></i>
                            </button>

                            <!-- Open Book: Cover (Single) OR Realistic 2-Page Spread -->
                            ${(() => {
                const sp = FLIPBOOK_SPREADS[flipbookState.spreadIndex] || FLIPBOOK_SPREADS[0];
                if (sp.isCover) {
                    return `
                                    <div id="${mountId}_flipBook" class="max-w-[330px] mx-auto bg-[#d8f3e5] rounded-r-lg rounded-l-sm shadow-[0_24px_55px_rgba(0,0,0,0.55)] overflow-hidden border-l-[6px] border-[#1b4332] transition-all duration-500">
                                        <div class="pt-5 pb-3 px-5 text-center">
                                            <div class="text-2xl sm:text-3xl font-black tracking-tight text-slate-900">
                                                ${escapeHtml(sp.cover.brandTop)}<span class="text-emerald-600">${escapeHtml(sp.cover.brandAccent)}</span>
                                            </div>
                                            <div class="text-[11px] italic font-semibold text-slate-700 mt-0.5">${escapeHtml(sp.cover.subtitle)}</div>
                                        </div>
                                        <div class="h-52 overflow-hidden bg-slate-200 border-y border-emerald-200/70">
                                            <img src="${escapeHtml(sp.cover.image)}" alt="Sampul Buku Desa Cantik" class="w-full h-full object-cover">
                                        </div>
                                        <div class="py-3.5 px-4 text-center space-y-2">
                                            <div class="flex items-center justify-center gap-3">
                                                <img src="/images/logo_kolaka_utara.png" alt="Kolut" class="h-6 w-auto object-contain">
                                                <img src="/images/logo_bps.png" alt="BPS" class="h-5 w-auto object-contain">
                                                <img src="/images/logo-descan.png" alt="Descan" class="h-6 w-auto object-contain">
                                            </div>
                                            <div class="text-[9px] font-bold text-slate-600">${escapeHtml(sp.cover.footer)}</div>
                                        </div>
                                    </div>
                                `;
                }
                return `
                                    <div id="${mountId}_flipBook" class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 bg-[#fdfcf8] rounded-md shadow-[0_24px_60px_rgba(0,0,0,0.55)] overflow-hidden border-x-[6px] border-y border-slate-300 transition-all duration-500 relative">
                                        <!-- Left Page (Realistic Paper + Center Spine Shadow) -->
                                        <div class="p-6 sm:p-8 bg-gradient-to-r from-[#fdfcf8] via-[#fdfcf8] to-[#ece9df] border-b md:border-b-0 md:border-r border-slate-300 flex flex-col justify-between min-h-[320px] relative">
                                            <div class="space-y-2.5">
                                                <div class="flex items-center justify-between text-[9px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-200 pb-1.5">
                                                    <span>${escapeHtml(sp.left.runningHeader || '')}</span>
                                                    <span class="${t.textAccent}">${escapeHtml(sp.left.tag)}</span>
                                                </div>
                                                <h3 class="text-lg sm:text-xl font-black text-slate-900 leading-snug pt-1">${escapeHtml(sp.left.title)}</h3>
                                                <div class="text-xs font-bold text-slate-500">${escapeHtml(sp.left.subtitle)}</div>
                                                <p class="text-[11px] sm:text-xs text-slate-700 leading-relaxed whitespace-pre-line pt-1">${escapeHtml(sp.left.body)}</p>
                                            </div>
                                            <div class="pt-4 mt-4 border-t border-slate-200/80 flex items-center justify-between text-[10px] font-bold text-slate-500">
                                                <span class="${t.textAccent}">${escapeHtml(sp.left.highlight)}</span>
                                                <span class="font-mono">${escapeHtml(sp.left.pageNum || '')}</span>
                                            </div>
                                        </div>

                                        <!-- Right Page (Realistic Paper + Center Spine Shadow) -->
                                        <div class="p-6 sm:p-8 bg-gradient-to-l from-[#fdfcf8] via-[#fdfcf8] to-[#ece9df] flex flex-col justify-between min-h-[320px] relative">
                                            <div class="space-y-2.5">
                                                <div class="flex items-center justify-between text-[9px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-200 pb-1.5">
                                                    <span class="${t.textAccent}">${escapeHtml(sp.right.tag)}</span>
                                                    <span>${escapeHtml(sp.right.runningHeader || '')}</span>
                                                </div>
                                                <h3 class="text-lg sm:text-xl font-black text-slate-900 leading-snug pt-1">${escapeHtml(sp.right.title)}</h3>
                                                <div class="text-xs font-bold text-slate-500">${escapeHtml(sp.right.subtitle)}</div>
                                                <p class="text-[11px] sm:text-xs text-slate-700 leading-relaxed whitespace-pre-line pt-1">${escapeHtml(sp.right.body)}</p>
                                                ${sp.right.signature ? `<div class="pt-3 text-right text-[10px] font-bold text-slate-700 whitespace-pre-line">${escapeHtml(sp.right.signature)}</div>` : ''}
                                            </div>
                                            <div class="pt-4 mt-4 border-t border-slate-200/80 flex items-center justify-between text-[10px] font-bold text-slate-500">
                                                <span>Desa Cantik 2026</span>
                                                <span class="font-mono">${escapeHtml(sp.right.pageNum || '')}</span>
                                            </div>
                                        </div>
                                    </div>
                                `;
            })()}
                        </div>

                        <!-- Bottom Flipbook Controls Toolbar -->
                        <div class="px-4 py-2.5 bg-[#2a2e33] border-t border-white/10 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-300">
                            <div class="flex items-center gap-1.5">
                                <button type="button" onclick="window.DescanBerandaWidgets.flipToggleAuto('${mountId}', '${theme}')" class="px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-white text-[11px] font-bold cursor-pointer flex items-center gap-1">
                                    <i class="bi bi-${flipbookState.autoPlay ? 'pause-fill' : 'play-fill'}"></i>
                                    <span>${flipbookState.autoPlay ? 'Jeda' : 'Putar Otomatis'}</span>
                                </button>
                            </div>

                            <div class="flex items-center gap-1.5">
                                <button type="button" onclick="window.DescanBerandaWidgets.flipGo('${mountId}', '${theme}', 0)" class="p-1.5 rounded hover:bg-white/10 cursor-pointer" title="Halaman Pertama"><i class="bi bi-chevron-bar-left"></i></button>
                                <button type="button" onclick="window.DescanBerandaWidgets.flipPrev('${mountId}', '${theme}')" class="p-1.5 rounded hover:bg-white/10 cursor-pointer" title="Sebelumnya"><i class="bi bi-arrow-left"></i></button>
                                <span class="px-2.5 py-0.5 rounded bg-white text-slate-900 font-black text-[11px]">${FLIPBOOK_SPREADS[flipbookState.spreadIndex].pages}</span>
                                <button type="button" onclick="window.DescanBerandaWidgets.flipNext('${mountId}', '${theme}')" class="p-1.5 rounded hover:bg-white/10 cursor-pointer" title="Berikutnya"><i class="bi bi-arrow-right"></i></button>
                                <button type="button" onclick="window.DescanBerandaWidgets.flipGo('${mountId}', '${theme}', ${FLIPBOOK_SPREADS.length - 1})" class="p-1.5 rounded hover:bg-white/10 cursor-pointer" title="Halaman Terakhir"><i class="bi bi-chevron-bar-right"></i></button>
                            </div>

                            <div class="flex items-center gap-2">
                                <button type="button" onclick="window.DescanBerandaWidgets.navigateTarget('publikasi')" class="px-3 py-1 rounded-lg ${t.btnPrimary} text-[11px] font-bold cursor-pointer">
                                    Buka Publikasi Lengkap
                                </button>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 6. BERITA & ARTIKEL KEGIATAN DESCAN -->
                <section class="space-y-4 pt-2">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg ${t.iconBox} flex items-center justify-center text-base shrink-0">
                            <i class="bi bi-file-earmark-text-fill"></i>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-black ${t.textDark} tracking-tight">Berita &amp; Artikel Kegiatan Descan</h2>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        ${CATEGORIES.map(cat => `
                            <button type="button" onclick="window.DescanBerandaWidgets.setCategory('${mountId}', '${theme}', '${cat}')" class="px-3.5 py-2 rounded-lg border text-xs font-bold shadow-2xs transition cursor-pointer ${cat === activeCat ? t.pillActive : t.pillIdle}">
                                ${escapeHtml(cat)}${cat === 'Terbaru' ? ' <i class="bi bi-check2 ml-1"></i>' : ''}
                            </button>
                        `).join('')}
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        ${filtered.map(art => `
                            <article onclick="window.DescanBerandaWidgets.openArticleModal('${art.id}')" class="bg-white rounded-2xl border border-slate-200/90 p-4 shadow-2xs hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 cursor-pointer flex flex-col justify-between group space-y-3">
                                <div class="space-y-3">
                                    <div class="h-48 rounded-xl overflow-hidden bg-slate-100">
                                        <img src="${escapeHtml(art.gambar)}" alt="${escapeHtml(art.judul)}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    </div>
                                    <div class="flex flex-wrap items-center gap-3 text-[11px] font-semibold text-slate-500">
                                        <span class="inline-flex items-center gap-1"><i class="bi bi-calendar3 ${t.textAccent}"></i>${escapeHtml(art.tanggal)}</span>
                                        <span class="inline-flex items-center gap-1"><i class="bi bi-person ${t.textAccent}"></i>${escapeHtml(art.penulis)}</span>
                                    </div>
                                    <h3 class="text-sm sm:text-[15px] font-extrabold ${t.textDark} leading-snug group-hover:${t.textAccent} transition">${escapeHtml(art.judul)}</h3>
                                </div>
                                <p class="text-[11px] text-slate-500 leading-relaxed">${escapeHtml(art.ringkasan)}</p>
                            </article>
                        `).join('')}
                    </div>
                </section>
            </div>
        `;
    }

    function openStatistikPage(theme, statKey) {
        const url = '/descan/statistik?stat=' + encodeURIComponent(statKey || 'umur_rentang') + '&theme=' + encodeURIComponent(theme || 'descan');
        window.location.href = url;
    }

    function renderExplorerPage(mountId, options) {
        const mount = document.getElementById(mountId);
        if (!mount) return;
        const theme = (options && options.theme) || mount.dataset.theme || 'descan';
        if (options && options.statKey && STAT_DATASETS[options.statKey]) {
            explorerState.statKey = options.statKey;
            explorerState.openGroups[STAT_DATASETS[options.statKey].group] = true;
        }
        mount.dataset.theme = theme;
        mount.dataset.mode = 'explorerPage';
        const t = getThemeTokens(theme);
        const scaled = getScaledRows(explorerState.statKey, explorerState.villageKey);

        mount.innerHTML = `
            <div class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-xs space-y-6">
                <div class="rounded-2xl bg-gradient-to-r ${t.barGradient} text-white px-5 py-3.5 flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-2.5">
                        <i class="bi bi-table text-base opacity-90"></i>
                        <span class="text-xs sm:text-sm font-black uppercase tracking-wider">Data Publikasi Desa &amp; Spreadsheet 3 Periode</span>
                    </div>
                    <span class="text-[10px] font-bold uppercase tracking-wider bg-white/15 px-2.5 py-0.5 rounded-full">Periode 1 • 2 • 3</span>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                    <div class="lg:col-span-4 space-y-2.5">
                        ${renderSidebarGroup(mountId, theme, 'penduduk', 'Statistik Penduduk', 'bi-people-fill')}
                        ${renderSidebarGroup(mountId, theme, 'bantuan', 'Statistik Kemiskinan & Bantuan', 'bi-heart-pulse-fill')}
                        ${renderSidebarGroup(mountId, theme, 'keluarga', 'Statistik Keluarga & Sanitasi', 'bi-house-heart-fill')}
                    </div>

                    <div class="lg:col-span-8 bg-slate-50/70 rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-200/80">
                            <div>
                                <h3 class="text-base sm:text-lg font-black ${t.textDark}">${escapeHtml(scaled.title)}</h3>
                                <p class="text-[11px] text-slate-500">Data terintegrasi Desa Madani (Periode 1: 2024, Periode 2: 2025, Periode 3: 2026)</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5">
                                <select onchange="window.DescanBerandaWidgets.setVillage('${mountId}', '${theme}', this.value)" class="px-2.5 py-1.5 rounded-xl border border-slate-300 bg-white text-[11px] font-bold text-slate-700 cursor-pointer">
                                    ${Object.entries(VILLAGE_FACTORS).map(([vk, vf]) => `<option value="${vk}" ${explorerState.villageKey === vk ? 'selected' : ''}>${escapeHtml(vf.name)}</option>`).join('')}
                                </select>
                                <button type="button" onclick="window.DescanBerandaWidgets.setMode('${mountId}', '${theme}', 'bar')" class="px-3 py-1.5 rounded-xl border text-[11px] font-bold cursor-pointer ${explorerState.viewMode === 'bar' ? t.pillActive : t.pillIdle}">Bar Graph</button>
                                <button type="button" onclick="window.DescanBerandaWidgets.setMode('${mountId}', '${theme}', 'pie')" class="px-3 py-1.5 rounded-xl border text-[11px] font-bold cursor-pointer ${explorerState.viewMode === 'pie' ? t.pillActive : t.pillIdle}">Pie Graph</button>
                                <button type="button" onclick="window.DescanBerandaWidgets.setMode('${mountId}', '${theme}', 'sheet')" class="px-3 py-1.5 rounded-xl border text-[11px] font-bold cursor-pointer ${explorerState.viewMode === 'sheet' ? t.pillActive : t.pillIdle}">Spreadsheet (P1-P3)</button>
                            </div>
                        </div>

                        ${explorerState.viewMode !== 'sheet' ? `
                            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 h-72 relative">
                                <canvas id="${mountId}_chartCanvas"></canvas>
                            </div>
                        ` : ''}

                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
                            <div class="px-4 py-2.5 bg-slate-100/80 border-b border-slate-200 flex items-center justify-between gap-2">
                                <span class="text-[11px] font-black uppercase tracking-wider ${t.textDark}">
                                    <i class="bi bi-file-earmark-spreadsheet-fill ${t.textAccent} mr-1"></i>
                                    Spreadsheet Data Periode 1, 2 &amp; 3
                                </span>
                                <button type="button" onclick="window.DescanBerandaWidgets.exportExplorerCsv()" class="px-3 py-1 rounded-lg ${t.btnPrimary} text-[11px] font-bold cursor-pointer flex items-center gap-1">
                                    <i class="bi bi-download"></i>
                                    <span>Unduh Excel/CSV</span>
                                </button>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse text-xs">
                                    <thead>
                                        <tr class="border-b border-slate-200 bg-slate-50 text-[10px] uppercase text-slate-500">
                                            <th class="py-2 px-3">No</th>
                                            <th class="py-2 px-3">Kelompok / Indikator</th>
                                            <th class="py-2 px-3 text-right">Periode 1 (2024)</th>
                                            <th class="py-2 px-3 text-right">Periode 2 (2025)</th>
                                            <th class="py-2 px-3 text-right">Periode 3 (2026)</th>
                                            <th class="py-2 px-3 text-right">Proporsi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        ${scaled.rows.map((r, idx) => `
                                            <tr class="hover:bg-slate-50/80">
                                                <td class="py-2 px-3 text-slate-400 font-mono">${idx + 1}</td>
                                                <td class="py-2 px-3 font-bold ${t.textDark}">${escapeHtml(r.k)}</td>
                                                <td class="py-2 px-3 text-right tabular-nums text-slate-600">${r.p1.toLocaleString('id-ID')}</td>
                                                <td class="py-2 px-3 text-right tabular-nums text-slate-600">${r.p2.toLocaleString('id-ID')}</td>
                                                <td class="py-2 px-3 text-right tabular-nums font-black ${t.textAccent}">${r.p3.toLocaleString('id-ID')}</td>
                                                <td class="py-2 px-3 text-right tabular-nums font-semibold text-slate-500">${r.pct}%</td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                    <tfoot>
                                        <tr class="border-t-2 border-slate-200 bg-slate-50 font-black text-xs">
                                            <td class="py-2.5 px-3" colspan="2">Total Keseluruhan</td>
                                            <td class="py-2.5 px-3 text-right tabular-nums">${scaled.totalP1.toLocaleString('id-ID')}</td>
                                            <td class="py-2.5 px-3 text-right tabular-nums">${scaled.totalP2.toLocaleString('id-ID')}</td>
                                            <td class="py-2.5 px-3 text-right tabular-nums ${t.textAccent}">${scaled.totalP3.toLocaleString('id-ID')}</td>
                                            <td class="py-2.5 px-3 text-right">100%</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        if (explorerState.viewMode !== 'sheet') {
            setTimeout(() => drawExplorerChart(mountId, theme), 30);
        }
    }

    function renderFlipbookMarkup(mountId, theme) {
        const t = getThemeTokens(theme);
        const sp = FLIPBOOK_SPREADS[flipbookState.spreadIndex] || FLIPBOOK_SPREADS[0];
        const bookHtml = sp.isCover ? `
            <div id="${mountId}_flipBook" class="max-w-[330px] mx-auto bg-[#d8f3e5] rounded-r-lg rounded-l-sm shadow-[0_24px_55px_rgba(0,0,0,0.55)] overflow-hidden border-l-[6px] border-[#1b4332] transition-all duration-500">
                <div class="pt-5 pb-3 px-5 text-center">
                    <div class="text-2xl sm:text-3xl font-black tracking-tight text-slate-900">
                        ${escapeHtml(sp.cover.brandTop)}<span class="text-emerald-600">${escapeHtml(sp.cover.brandAccent)}</span>
                    </div>
                    <div class="text-[11px] italic font-semibold text-slate-700 mt-0.5">${escapeHtml(sp.cover.subtitle)}</div>
                </div>
                <div class="h-52 overflow-hidden bg-slate-200 border-y border-emerald-200/70">
                    <img src="${escapeHtml(sp.cover.image)}" alt="Sampul Buku Desa Cantik" class="w-full h-full object-cover">
                </div>
                <div class="py-3.5 px-4 text-center space-y-2">
                    <div class="flex items-center justify-center gap-3">
                        <img src="/images/logo_kolaka_utara.png" alt="Kolut" class="h-6 w-auto object-contain">
                        <img src="/images/logo_bps.png" alt="BPS" class="h-5 w-auto object-contain">
                        <img src="/images/logo-descan.png" alt="Descan" class="h-6 w-auto object-contain">
                    </div>
                    <div class="text-[9px] font-bold text-slate-600">${escapeHtml(sp.cover.footer)}</div>
                </div>
            </div>
        ` : `
            <div id="${mountId}_flipBook" class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 bg-[#fdfcf8] rounded-md shadow-[0_24px_60px_rgba(0,0,0,0.55)] overflow-hidden border-x-[6px] border-y border-slate-300 transition-all duration-500 relative">
                <div class="p-6 sm:p-8 bg-gradient-to-r from-[#fdfcf8] via-[#fdfcf8] to-[#ece9df] border-b md:border-b-0 md:border-r border-slate-300 flex flex-col justify-between min-h-[300px] relative">
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between text-[9px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-200 pb-1.5">
                            <span>${escapeHtml(sp.left.runningHeader || '')}</span>
                            <span class="${t.textAccent}">${escapeHtml(sp.left.tag)}</span>
                        </div>
                        <h3 class="text-lg sm:text-xl font-black text-slate-900 leading-snug pt-1">${escapeHtml(sp.left.title)}</h3>
                        <div class="text-xs font-bold text-slate-500">${escapeHtml(sp.left.subtitle)}</div>
                        <p class="text-[11px] sm:text-xs text-slate-700 leading-relaxed whitespace-pre-line pt-1">${escapeHtml(sp.left.body)}</p>
                    </div>
                    <div class="pt-4 mt-4 border-t border-slate-200/80 flex items-center justify-between text-[10px] font-bold text-slate-500">
                        <span class="${t.textAccent}">${escapeHtml(sp.left.highlight)}</span>
                        <span class="font-mono">${escapeHtml(sp.left.pageNum || '')}</span>
                    </div>
                </div>
                <div class="p-6 sm:p-8 bg-gradient-to-l from-[#fdfcf8] via-[#fdfcf8] to-[#ece9df] flex flex-col justify-between min-h-[300px] relative">
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between text-[9px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-200 pb-1.5">
                            <span class="${t.textAccent}">${escapeHtml(sp.right.tag)}</span>
                            <span>${escapeHtml(sp.right.runningHeader || '')}</span>
                        </div>
                        <h3 class="text-lg sm:text-xl font-black text-slate-900 leading-snug pt-1">${escapeHtml(sp.right.title)}</h3>
                        <div class="text-xs font-bold text-slate-500">${escapeHtml(sp.right.subtitle)}</div>
                        <p class="text-[11px] sm:text-xs text-slate-700 leading-relaxed whitespace-pre-line pt-1">${escapeHtml(sp.right.body)}</p>
                        ${sp.right.signature ? `<div class="pt-3 text-right text-[10px] font-bold text-slate-700 whitespace-pre-line">${escapeHtml(sp.right.signature)}</div>` : ''}
                    </div>
                    <div class="pt-4 mt-4 border-t border-slate-200/80 flex items-center justify-between text-[10px] font-bold text-slate-500">
                        <span>Desa Cantik 2026</span>
                        <span class="font-mono">${escapeHtml(sp.right.pageNum || '')}</span>
                    </div>
                </div>
            </div>
        `;
        return `
            <div class="rounded-2xl overflow-hidden border border-slate-200 bg-[#1f2226] shadow-md">
                <div class="px-4 py-2 bg-[#2a2e33] border-b border-white/10 flex items-center justify-between text-[11px] text-slate-300">
                    <span class="font-bold flex items-center gap-1.5"><i class="bi bi-book-half text-emerald-400"></i><span>Publikasi Statistik Desa Cantik Kolaka Utara 2026</span></span>
                    <span class="px-2.5 py-0.5 rounded-full bg-white/10 text-[10px] font-bold">${flipbookState.autoPlay ? 'Auto-Flip Aktif' : 'Mode Manual'}</span>
                </div>
                <div id="${mountId}_flipStage"
                     onmousedown="window.DescanBerandaWidgets.flipDragStart(event)"
                     onmouseup="window.DescanBerandaWidgets.flipDragEnd(event, '${mountId}', '${theme}')"
                     ontouchstart="window.DescanBerandaWidgets.flipDragStart(event)"
                     ontouchend="window.DescanBerandaWidgets.flipDragEnd(event, '${mountId}', '${theme}')"
                     class="relative px-4 sm:px-12 py-6 sm:py-8 bg-gradient-to-b from-[#6e5e3e] via-[#8c7853] to-[#5d4f33] select-none cursor-grab active:cursor-grabbing">
                    <button type="button" onclick="window.DescanBerandaWidgets.flipPrev('${mountId}', '${theme}')" class="absolute left-2 sm:left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/35 hover:bg-black/60 text-white flex items-center justify-center transition cursor-pointer z-10"><i class="bi bi-chevron-left"></i></button>
                    <button type="button" onclick="window.DescanBerandaWidgets.flipNext('${mountId}', '${theme}')" class="absolute right-2 sm:right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-black/35 hover:bg-black/60 text-white flex items-center justify-center transition cursor-pointer z-10"><i class="bi bi-chevron-right"></i></button>
                    ${bookHtml}
                </div>
                <div class="px-4 py-2.5 bg-[#2a2e33] border-t border-white/10 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-300">
                    <button type="button" onclick="window.DescanBerandaWidgets.flipToggleAuto('${mountId}', '${theme}')" class="px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-white text-[11px] font-bold cursor-pointer flex items-center gap-1">
                        <i class="bi bi-${flipbookState.autoPlay ? 'pause-fill' : 'play-fill'}"></i>
                        <span>${flipbookState.autoPlay ? 'Jeda' : 'Putar Otomatis'}</span>
                    </button>
                    <div class="flex items-center gap-1.5">
                        <button type="button" onclick="window.DescanBerandaWidgets.flipGo('${mountId}', '${theme}', 0)" class="p-1.5 rounded hover:bg-white/10 cursor-pointer"><i class="bi bi-chevron-bar-left"></i></button>
                        <button type="button" onclick="window.DescanBerandaWidgets.flipPrev('${mountId}', '${theme}')" class="p-1.5 rounded hover:bg-white/10 cursor-pointer"><i class="bi bi-arrow-left"></i></button>
                        <span class="px-2.5 py-0.5 rounded bg-white text-slate-900 font-black text-[11px]">${FLIPBOOK_SPREADS[flipbookState.spreadIndex].pages}</span>
                        <button type="button" onclick="window.DescanBerandaWidgets.flipNext('${mountId}', '${theme}')" class="p-1.5 rounded hover:bg-white/10 cursor-pointer"><i class="bi bi-arrow-right"></i></button>
                        <button type="button" onclick="window.DescanBerandaWidgets.flipGo('${mountId}', '${theme}', ${FLIPBOOK_SPREADS.length - 1})" class="p-1.5 rounded hover:bg-white/10 cursor-pointer"><i class="bi bi-chevron-bar-right"></i></button>
                    </div>
                </div>
            </div>
        `;
    }

    function renderFlipbookOnly(mountId, options) {
        const mount = document.getElementById(mountId);
        if (!mount) return;
        const theme = (options && options.theme) || mount.dataset.theme || 'descan';
        mount.dataset.theme = theme;
        mount.dataset.mode = 'flipbookOnly';
        mount.innerHTML = renderFlipbookMarkup(mountId, theme);
        if (!flipbookState.timerId && flipbookState.autoPlay) {
            ensureFlipAutoTimer(mountId, theme);
        }
    }

    function renderSpreadsheetLinksOnly(mountId, options) {
        const mount = document.getElementById(mountId);
        if (!mount) return;
        const theme = (options && options.theme) || 'descan';
        const t = getThemeTokens(theme);
        mount.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                ${DATA_PUBLIKASI_SHORTCUTS.map(item => `
                    <button type="button" onclick="window.DescanBerandaWidgets.openStatistikPage('${theme}', '${item.key}')" class="w-full px-4 py-3.5 rounded-xl bg-white hover:bg-emerald-50/70 border border-slate-200 hover:border-emerald-300 text-xs font-bold text-slate-800 flex items-center justify-between gap-2 transition cursor-pointer text-left shadow-2xs">
                        <span class="flex items-center gap-2.5">
                            <i class="bi bi-file-earmark-spreadsheet-fill ${t.textAccent} text-sm"></i>
                            <span>${escapeHtml(item.label)}</span>
                        </span>
                        <span class="text-[11px] font-semibold text-slate-400 flex items-center gap-1">Buka Tabel <i class="bi bi-arrow-up-right"></i></span>
                    </button>
                `).join('')}
            </div>
        `;
    }

    let showAllNews = false;

    function toggleShowAllNews(mountId, theme) {
        showAllNews = !showAllNews;
        renderNewsOnly(mountId, { theme, category: 'Terbaru' });
    }

    function renderNewsOnly(mountId, options) {
        const mount = document.getElementById(mountId);
        if (!mount) return;
        const theme = (options && options.theme) || mount.dataset.theme || 'descan';
        const activeCat = (options && options.category) || mount.dataset.category || 'Terbaru';
        mount.dataset.theme = theme;
        mount.dataset.category = activeCat;
        mount.dataset.mode = 'newsOnly';
        const t = getThemeTokens(theme);
        const filtered = activeCat === 'Terbaru'
            ? (showAllNews ? ARTICLES : ARTICLES.slice(0, 3))
            : ARTICLES.filter(a => a.kategori === activeCat);

        mount.innerHTML = `
            <div class="space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        ${CATEGORIES.filter(c => c !== 'Publikasi & Infografis').map(cat => `
                            <button type="button" onclick="window.DescanBerandaWidgets.setCategory('${mountId}', '${theme}', '${cat}')" class="px-3.5 py-1.5 rounded-lg border text-xs font-bold transition cursor-pointer ${cat === activeCat ? t.pillActive : t.pillIdle}">
                                ${escapeHtml(cat)}
                            </button>
                        `).join('')}
                    </div>
                    ${activeCat === 'Terbaru' && ARTICLES.length > 3 ? `
                        <button type="button" onclick="window.DescanBerandaWidgets.toggleShowAllNews('${mountId}', '${theme}')" class="px-3.5 py-1.5 rounded-lg border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold transition cursor-pointer flex items-center gap-1.5">
                            <span>${showAllNews ? 'Tampilkan 3 Terbaru' : 'Lihat Semua Berita (' + ARTICLES.length + ')'}</span>
                            <i class="bi bi-chevron-${showAllNews ? 'up' : 'down'} text-[11px]"></i>
                        </button>
                    ` : ''}
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    ${filtered.map(art => `
                        <article onclick="window.DescanBerandaWidgets.openArticleModal('${art.id}')" class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 cursor-pointer flex flex-col justify-between group">
                            <div>
                                <div class="aspect-video overflow-hidden bg-slate-100 relative">
                                    <img src="${escapeHtml(art.gambar)}" alt="${escapeHtml(art.judul)}" class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-300">
                                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-white/95 backdrop-blur-xs text-[10px] font-extrabold text-emerald-800 shadow-xs">${escapeHtml(art.kategori)}</span>
                                </div>
                                <div class="p-5 space-y-2">
                                    <div class="text-[11px] font-semibold text-slate-400">
                                        <span>${escapeHtml(art.tanggal)}</span> • <span>${escapeHtml(art.penulis)}</span>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-900 leading-snug group-hover:${t.textAccent} transition">${escapeHtml(art.judul)}</h3>
                                    <p class="text-xs text-slate-500 leading-relaxed line-clamp-2">${escapeHtml(art.ringkasan)}</p>
                                </div>
                            </div>
                            <div class="px-5 pb-4 pt-1 flex items-center justify-between text-xs font-bold text-emerald-700 border-t border-slate-50">
                                <span>Baca Berita Selengkapnya</span>
                                <i class="bi bi-arrow-right group-hover:translate-x-1 transition-transform"></i>
                            </div>
                        </article>
                    `).join('')}
                </div>
            </div>
        `;
    }

    function rerenderTarget(mountId, theme) {
        const mount = document.getElementById(mountId);
        if (!mount) return;
        if (mount.dataset.mode === 'explorerPage') {
            renderExplorerPage(mountId, { theme });
        } else if (mount.dataset.mode === 'flipbookOnly') {
            renderFlipbookOnly(mountId, { theme });
        } else if (mount.dataset.mode === 'newsOnly') {
            renderNewsOnly(mountId, { theme });
        } else {
            render(mountId, { theme });
        }
    }

    function setCategory(mountId, theme, category) {
        const mount = document.getElementById(mountId);
        if (mount && mount.dataset.mode === 'newsOnly') {
            renderNewsOnly(mountId, { theme, category });
        } else {
            render(mountId, { theme, category });
        }
    }

    function selectStat(mountId, theme, statKey) {
        explorerState.statKey = statKey;
        const ds = STAT_DATASETS[statKey];
        if (ds) explorerState.openGroups[ds.group] = true;
        rerenderTarget(mountId, theme);
    }

    function toggleGroup(mountId, theme, groupKey) {
        explorerState.openGroups[groupKey] = !explorerState.openGroups[groupKey];
        rerenderTarget(mountId, theme);
    }

    function setMode(mountId, theme, mode) {
        explorerState.viewMode = mode;
        rerenderTarget(mountId, theme);
    }

    function setVillage(mountId, theme, villageKey) {
        explorerState.villageKey = villageKey;
        rerenderTarget(mountId, theme);
    }

    function ensureFlipAutoTimer(mountId, theme) {
        if (flipbookState.timerId) {
            clearInterval(flipbookState.timerId);
            flipbookState.timerId = null;
        }
        if (flipbookState.autoPlay) {
            flipbookState.timerId = setInterval(() => {
                const stage = document.getElementById(mountId + '_flipStage');
                if (!stage) return;
                flipbookState.spreadIndex = (flipbookState.spreadIndex + 1) % FLIPBOOK_SPREADS.length;
                rerenderTarget(mountId, theme);
            }, 5000);
        }
    }

    function flipNext(mountId, theme) {
        flipbookState.spreadIndex = (flipbookState.spreadIndex + 1) % FLIPBOOK_SPREADS.length;
        rerenderTarget(mountId, theme);
    }

    function flipPrev(mountId, theme) {
        flipbookState.spreadIndex = (flipbookState.spreadIndex - 1 + FLIPBOOK_SPREADS.length) % FLIPBOOK_SPREADS.length;
        rerenderTarget(mountId, theme);
    }

    function flipGo(mountId, theme, idx) {
        flipbookState.spreadIndex = Math.max(0, Math.min(FLIPBOOK_SPREADS.length - 1, idx));
        rerenderTarget(mountId, theme);
    }

    function flipToggleAuto(mountId, theme) {
        flipbookState.autoPlay = !flipbookState.autoPlay;
        ensureFlipAutoTimer(mountId, theme);
        rerenderTarget(mountId, theme);
    }

    function flipDragStart(e) {
        const pt = e.touches ? e.touches[0] : e;
        flipbookState.dragStartX = pt ? pt.clientX : null;
    }

    function flipDragEnd(e, mountId, theme) {
        if (flipbookState.dragStartX === null) return;
        const pt = e.changedTouches ? e.changedTouches[0] : e;
        const endX = pt ? pt.clientX : flipbookState.dragStartX;
        const dx = endX - flipbookState.dragStartX;
        flipbookState.dragStartX = null;
        if (Math.abs(dx) >= 40) {
            if (dx < 0) flipNext(mountId, theme);
            else flipPrev(mountId, theme);
        }
    }

    function setInfoSlide(mountId, theme, side, idx) {
        if (side === 'left') infoSlideState.leftIdx = idx;
        else infoSlideState.rightIdx = idx;
        render(mountId, { theme });
    }

    window.DescanBerandaWidgets = {
        render,
        renderExplorerPage,
        renderFlipbookOnly,
        renderSpreadsheetLinksOnly,
        renderNewsOnly,
        openStatistikPage,
        setCategory,
        selectStat,
        toggleGroup,
        setMode,
        setVillage,
        exportExplorerCsv,
        openArticleModal,
        closeArticleModal,
        shareArticle,
        toggleShowAllNews,
        navigateTarget,
        setInfoSlide,
        flipNext,
        flipPrev,
        flipGo,
        flipToggleAuto,
        flipDragStart,
        flipDragEnd
    };

    const _origRender = render;
    render = function (mountId, options) {
        _origRender(mountId, options);
        const theme = (options && options.theme) || document.getElementById(mountId)?.dataset.theme || 'descan';
        if (!flipbookState.timerId && flipbookState.autoPlay) {
            ensureFlipAutoTimer(mountId, theme);
        }
    };
    window.DescanBerandaWidgets.render = render;
})();
