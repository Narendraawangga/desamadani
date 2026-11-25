/**
 * DESA PORTAL ENGINE - SISTEM WEBSITE RESMI DESA & KELURAHAN TERINTEGRASI DESCAN
 * Kabupaten Kolaka Utara (Kecamatan Kodeoha & Kecamatan Tiwu)
 * Mendukung 6 Desa Binaan: Kamisi, Koroha, Mala-Mala, Lapolu, Tanggeawo, Mattiro Bulu
 * Palet Warna: Hijau Zamrud (#D47D8C), Emas/Kuning Lembut, Putih Bersih
 */

const VILLAGE_PORTAL_DATA = {
    kamisi: {
        key: 'kamisi',
        type: 'Desa',
        name: 'Desa Kamisi',
        upperTitle: 'PEMERINTAH DESA KAMISI',
        kecamatan: 'Kodeoha',
        kabupaten: 'Kabupaten Kolaka Utara',
        motto: 'Bahari Mandiri, Sejahtera & Sadar Data',
        kades: {
            title: 'Kepala Desa Kamisi',
            name: 'Baharuddin, S.Pd.',
            period: '2021 - 2027',
            photo: '/images/desa/kamisi.jpg',
            sambutan: 'Puji syukur kita panjatkan ke hadirat Allah SWT, berkat integrasi Program Desa Cantik (Desa Cinta Statistik) BPS Kolaka Utara, kini Desa Kamisi memiliki keterbukaan data dan transparansi publik yang terpercaya. Melalui portal resmi ini, seluruh warga nelayan pesisir dan pekebun kakao dapat mengakses layanan kependudukan secara mandiri, melihat realisasi APBDes, dan memantau kemajuan pembangunan desa secara langsung.'
        },
        stats: {
            penduduk: '1.576',
            kk: '394',
            luas: '14,8 km²',
            dusun: '4 Dusun',
            progresDescan: '98%',
            kemiskinan: '3,1%',
            stunting: '2 Balita',
            ikm: '14 Unit'
        },
        dusunList: [
            { no: 1, nama: 'Dusun I Bahari', kadus: 'Jumardi', rt: 3, kk: 104, fokus: 'Nelayan Tangkap & Dermaga' },
            { no: 2, nama: 'Dusun II Pantai Indah', kadus: 'Amiruddin', rt: 2, kk: 98, fokus: 'Pengeringan Teri & Rumput Laut' },
            { no: 3, nama: 'Dusun III Sejahtera', kadus: 'Muh. Yusuf', rt: 3, kk: 102, fokus: 'Perkebunan Kakao Sambung Pucuk' },
            { no: 4, nama: 'Dusun IV Harapan Baru', kadus: 'Samsir, S.Sos.', rt: 2, kk: 90, fokus: 'Permukiman & Sentra Pertukangan' }
        ],
        perangkatList: [
            { jabatan: 'Kepala Desa', nama: 'Baharuddin, S.Pd.', status: 'Aktif', nipd: '7408032001' },
            { jabatan: 'Sekretaris Desa', nama: 'Ilyas Pratama, S.Si.', status: 'Aktif', nipd: '7408032002' },
            { jabatan: 'Kaur Keuangan (Bendahara)', nama: 'Hasnawati, S.E.', status: 'Aktif', nipd: '7408032003' },
            { jabatan: 'Kaur Tata Usaha & Umum', nama: 'Aris Munandar', status: 'Aktif', nipd: '7408032004' },
            { jabatan: 'Kaur Perencanaan', nama: 'Fadli Akbar, A.Md.', status: 'Aktif', nipd: '7408032005' },
            { jabatan: 'Kasi Pemerintahan', nama: 'Mansyur, S.IP.', status: 'Aktif', nipd: '7408032006' },
            { jabatan: 'Kasi Kesejahteraan', nama: 'Nurlela, S.Pd.', status: 'Aktif', nipd: '7408032007' },
            { jabatan: 'Kasi Pelayanan', nama: 'Zainal Abidin', status: 'Aktif', nipd: '7408032008' }
        ],
        wisataPotensi: {
            kategori: 'Pesisir Bahari & Perikanan Tangkap',
            tagline: 'Kawasan Bahari Unggulan Teluk Bone & Pengeringan Teri Nasi',
            items: [
                {
                    judul: 'Sentra Perikanan Tangkap Teri Nasi & Ikan Karang',
                    deskripsi: 'Desa Kamisi merupakan produsen teri nasi higienis dan ikan segar kualitas pasar ekspor dengan armada nelayan tradisional bermesin gantung ramah lingkungan.',
                    lokasi: 'Pesisir Teluk Bone Dusun Bahari',
                    icon: '🐟'
                },
                {
                    judul: 'Budidaya Rumput Laut Eucheuma Cottonii',
                    deskripsi: 'Hamparan perairan jernih pesisir Kamisi dimanfaatkan oleh kelompok nelayan untuk budidaya rumput laut dengan sistem bentangan rakit apung berkelanjutan.',
                    lokasi: 'Perairan Teluk Bone Bagian Selatan',
                    icon: '🌿'
                },
                {
                    judul: 'Perkebunan Kakao Sambung Pucuk Organik',
                    deskripsi: 'Area dataran Desa Kamisi membentang kebun kakao binaan dengan teknik sambung pucuk varietas unggul yang menghasilkan biji kakao fermentasi bernilai jual tinggi.',
                    lokasi: 'Dusun III Sejahtera',
                    icon: '🍫'
                }
            ]
        }
    },

    koroha: {
        key: 'koroha',
        type: 'Desa',
        name: 'Desa Koroha',
        upperTitle: 'PEMERINTAH DESA KOROHA',
        kecamatan: 'Kodeoha',
        kabupaten: 'Kabupaten Kolaka Utara',
        motto: 'Kemandirian Maritim & Perkebunan Maju',
        kades: {
            title: 'Kepala Desa Koroha',
            name: 'Rustam Effendi, S.IP.',
            period: '2021 - 2027',
            photo: '/images/desa/koroha.jpg',
            sambutan: 'Selamat datang di Website Resmi Desa Koroha. Kolaborasi kami dengan Badan Pusat Statistik (BPS) Kabupaten Kolaka Utara dalam program Desa Cinta Statistik telah melahirkan satu basis data desa yang presisi. Kami berkomitmen memberikan pelayanan terbaik, memajukan sektor perkebunan kakao perbukitan serta menjaga kelestarian pesisir Koroha untuk kesejahteraan bersama.'
        },
        stats: {
            penduduk: '1.340',
            kk: '335',
            luas: '16,2 km²',
            dusun: '3 Dusun',
            progresDescan: '72%',
            kemiskinan: '4,2%',
            stunting: '3 Balita',
            ikm: '16 Unit'
        },
        dusunList: [
            { no: 1, nama: 'Dusun I Kakao Mas', kadus: 'Sudirman K.', rt: 3, kk: 118, fokus: 'Sentra Kakao Sambung Pucuk' },
            { no: 2, nama: 'Dusun II Subur Makmur', kadus: 'Darmansyah', rt: 2, kk: 110, fokus: 'Cengkeh & Tanaman Buah' },
            { no: 3, nama: 'Dusun III Pantai Damai', kadus: 'Muh. Tahir', rt: 2, kk: 107, fokus: 'Perikanan & UMKM Olahan' }
        ],
        perangkatList: [
            { jabatan: 'Kepala Desa', nama: 'Rustam Effendi, S.IP.', status: 'Aktif', nipd: '7408032011' },
            { jabatan: 'Sekretaris Desa', nama: 'M. Ridwan, S.Kom.', status: 'Aktif', nipd: '7408032012' },
            { jabatan: 'Kaur Keuangan', nama: 'Hardianti, A.Md.Ak.', status: 'Aktif', nipd: '7408032013' },
            { jabatan: 'Kaur Umum & Tata Usaha', nama: 'Lukman Hakim', status: 'Aktif', nipd: '7408032014' },
            { jabatan: 'Kaur Perencanaan', nama: 'Suryani, S.P.', status: 'Aktif', nipd: '7408032015' },
            { jabatan: 'Kasi Pemerintahan', nama: 'Ilhamuddin, S.Pd.', status: 'Aktif', nipd: '7408032016' },
            { jabatan: 'Kasi Kesejahteraan', nama: 'Rosmini, S.Pd.I.', status: 'Aktif', nipd: '7408032017' },
            { jabatan: 'Kasi Pelayanan', nama: 'Kaharuddin', status: 'Aktif', nipd: '7408032018' }
        ],
        wisataPotensi: {
            kategori: 'Agrowisata Kakao & Bahari',
            tagline: 'Perpaduan Kebun Kakao Sambung Pucuk & Panorama Pesisir Hijau',
            items: [
                {
                    judul: 'Perkebunan Kakao Sambung Pucuk Varietas Sulawesi',
                    deskripsi: 'Sentra budidaya kakao dengan produktivitas 1,4 ton/hektar per tahun, dilengkapi rumah penjemuran surya dan fermentasi kelompok tani.',
                    lokasi: 'Dusun I Kakao Mas',
                    icon: '🌱'
                },
                {
                    judul: 'Cengkeh Perbukitan Koroha',
                    deskripsi: 'Pohon cengkeh dewasa di lereng bukit menghasilkan cengkeh kering beraroma tajam yang diserap pasar rempah nasional.',
                    lokasi: 'Dusun II Subur Makmur',
                    icon: '🌿'
                },
                {
                    judul: 'Pantai Sunset Teluk Bone Koroha',
                    deskripsi: 'Pesisir alami berpasir lembut dengan panorama matahari terbenam Teluk Bone, sangat potensial untuk rintisan desa wisata bahari.',
                    lokasi: 'Dusun III Pantai Damai',
                    icon: '🌅'
                }
            ]
        }
    },

    malamala: {
        key: 'malamala',
        type: 'Kelurahan',
        name: 'Kelurahan Mala-Mala',
        upperTitle: 'PEMERINTAH KELURAHAN MALA-MALA',
        kecamatan: 'Kodeoha',
        kabupaten: 'Kabupaten Kolaka Utara',
        motto: 'Pusat Niaga, Unggul dalam Pelayanan Digital',
        kades: {
            title: 'Lurah Mala-Mala',
            name: 'H. Syamsul Bahri, S.Sos., M.Si.',
            period: 'Aparatur Sipil Negara (ASN)',
            photo: '/images/desa/malamala.jpg',
            sambutan: 'Assalamu Alaikum Wr. Wb. Sebagai pusat perlintasan dan perekonomian di Kecamatan Kodeoha, Kelurahan Mala-Mala terus berbenah memberikan pelayanan prima kepada masyarakat. Keberadaan program DESCAN dari BPS memperkuat data kependudukan dan memfasilitasi pelaku UMKM kuliner maupun pasar rakyat untuk berkembang dengan dasar data yang valid.'
        },
        stats: {
            penduduk: '1.488',
            kk: '372',
            luas: '9,4 km²',
            dusun: '4 Lingkungan',
            progresDescan: '88%',
            kemiskinan: '2,8%',
            stunting: '1 Balita',
            ikm: '28 Unit'
        },
        dusunList: [
            { no: 1, nama: 'Lingkungan I Pasar Lama', kadus: 'Kahar Muzakkar', rt: 3, kk: 98, fokus: 'Pusat Niaga & Pertokoan' },
            { no: 2, nama: 'Lingkungan II Mekar Jaya', kadus: 'Drs. Usman', rt: 3, kk: 95, fokus: 'Permukiman & Sentra UMKM' },
            { no: 3, nama: 'Lingkungan III Bunga Tanjung', kadus: 'H. Basir', rt: 2, kk: 91, fokus: 'Sentra Kuliner Mekongga' },
            { no: 4, nama: 'Lingkungan IV Karya Bhakti', kadus: 'Zaenal, S.E.', rt: 2, kk: 88, fokus: 'Perkantoran & Pertanian Sayur' }
        ],
        perangkatList: [
            { jabatan: 'Lurah Mala-Mala', nama: 'H. Syamsul Bahri, S.Sos., M.Si.', status: 'Aktif', nipd: '197508122002121004' },
            { jabatan: 'Sekretaris Kelurahan', nama: 'Hj. Mardiana, S.AP.', status: 'Aktif', nipd: '197904152006042011' },
            { jabatan: 'Kasi Pemerintahan & Trantibum', nama: 'Ahmad Yani, S.Sos.', status: 'Aktif', nipd: '198203202009031008' },
            { jabatan: 'Kasi Pemberdayaan Masyarakat', nama: 'Dra. Salmawati', status: 'Aktif', nipd: '198006182008012015' },
            { jabatan: 'Kasi Kesejahteraan Sosial', nama: 'M. Arsyad, S.E.', status: 'Aktif', nipd: '198411052010011022' },
            { jabatan: 'Staf Administrasi Pelayanan', nama: 'Siti Rohani, A.Md.', status: 'Aktif', nipd: '199002142015032007' }
        ],
        wisataPotensi: {
            kategori: 'Pusat UMKM & Pasar Rakyat',
            tagline: 'Sentra Kuliner Khas Kolaka Utara & Niaga Modern',
            items: [
                {
                    judul: 'Sentra Kuliner Mekongga: Sinonggi & Kapurung',
                    deskripsi: 'Pusat kuliner tradisional berbahan sagu dengan kuah kuning ikan bandeng dan palumara segar yang menjadi ikon destinasi rasa di Kodeoha.',
                    lokasi: 'Jalan Poros Trans Sulawesi Mala-Mala',
                    icon: '🍲'
                },
                {
                    judul: 'Pasar Rakyat Tradisional Terintegrasi Kodeoha',
                    deskripsi: 'Pusat distribusi komoditas perkebunan, sayur mayur perbukitan, serta hasil tangkapan laut nelayan antardesa se-Kecamatan Kodeoha.',
                    lokasi: 'Lingkungan I Pasar Lama',
                    icon: '🏪'
                },
                {
                    judul: 'Ruang Terbuka Hijau & Galeri UMKM Kreatif',
                    deskripsi: 'Kawasan publik ramah anak dan sentra penjualan cenderamata kriya olahan limbah batok kelapa serta kerajinan tangan lokal.',
                    lokasi: 'Pusat Lingkungan II Mekar Jaya',
                    icon: '🌳'
                }
            ]
        }
    },

    lapolu: {
        key: 'lapolu',
        type: 'Desa',
        name: 'Desa Lapolu',
        upperTitle: 'PEMERINTAH DESA LAPOLU',
        kecamatan: 'Tiwu',
        kabupaten: 'Kabupaten Kolaka Utara',
        motto: 'Sentra Cengkeh & Industri Mikro Mandiri',
        kades: {
            title: 'Kepala Desa Lapolu',
            name: 'Asrianto, S.Pd.I.',
            period: '2021 - 2027',
            photo: '/images/desa/lapolu.jpg',
            sambutan: 'Bismillahir Rahmanir Rahim. Kami menyambut hangat kehadiran seluruh pengunjung di Website Resmi Desa Lapolu. Terpilihnya Lapolu sebagai salah satu desa percontohan Desa Cantik membuktikan bahwa data adalah kunci kemajuan. Kami berkomitmen menjaga transparansi penyelenggaraan pemerintahan, mendukung petani cengkeh dan kakao, serta memfasilitasi UMKM perdesaan menuju era digital.'
        },
        stats: {
            penduduk: '1.284',
            kk: '321',
            luas: '18,5 km²',
            dusun: '3 Dusun',
            progresDescan: '88%',
            kemiskinan: '3,8%',
            stunting: '2 Balita',
            ikm: '75 Unit'
        },
        dusunList: [
            { no: 1, nama: 'Dusun I Cengkeh Indah', kadus: 'Muh. Kasim', rt: 3, kk: 112, fokus: 'Sentra Perkebunan Cengkeh & Kakao' },
            { no: 2, nama: 'Dusun II Bukit Harapan', kadus: 'Alimuddin, S.Pd.', rt: 2, kk: 105, fokus: 'Industri Gula Aren & Bambu' },
            { no: 3, nama: 'Dusun III Lembah Subur', kadus: 'Basri', rt: 2, kk: 104, fokus: 'Peternakan & Hortikultura' }
        ],
        perangkatList: [
            { jabatan: 'Kepala Desa', nama: 'Asrianto, S.Pd.I.', status: 'Aktif', nipd: '7408042001' },
            { jabatan: 'Sekretaris Desa', nama: 'Jumran, S.Sos.', status: 'Aktif', nipd: '7408042002' },
            { jabatan: 'Kaur Keuangan', nama: 'Hardianti, S.E.', status: 'Aktif', nipd: '7408042003' },
            { jabatan: 'Kaur Umum & TU', nama: 'Syahril', status: 'Aktif', nipd: '7408042004' },
            { jabatan: 'Kaur Perencanaan', nama: 'Irmawati, S.Pd.', status: 'Aktif', nipd: '7408042005' },
            { jabatan: 'Kasi Pemerintahan', nama: 'Arifuddin', status: 'Aktif', nipd: '7408042006' },
            { jabatan: 'Kasi Kesejahteraan', nama: 'Nurhidayah, S.Kom.', status: 'Aktif', nipd: '7408042007' },
            { jabatan: 'Kasi Pelayanan', nama: 'M. Darwis', status: 'Aktif', nipd: '7408042008' }
        ],
        wisataPotensi: {
            kategori: 'Agrowisata Cengkeh & Industri Mikro',
            tagline: 'Harmoni Lembah Hijau Tiwu & Sentra Rempah Nusantara',
            items: [
                {
                    judul: 'Perkebunan Cengkeh Lereng Perbukitan Tiwu',
                    deskripsi: 'Hamparan pohon cengkeh Zanzibar produktif yang menghijaukan lereng perbukitan Tiwu dengan hasil panen berkualitas grade A.',
                    lokasi: 'Dusun I Cengkeh Indah',
                    icon: '🌿'
                },
                {
                    judul: 'Industri Rumah Tangga Gula Aren Murni',
                    deskripsi: 'Pengolahan nira pohon enau alami secara tradisional menghasilkan gula aren cetak dan semut beraroma wangi tanpa pemanis buatan.',
                    lokasi: 'Dusun II Bukit Harapan',
                    icon: '🍯'
                },
                {
                    judul: 'Puncak Panorama Bukit Lembah Tiwu',
                    deskripsi: 'Titik tertinggi di Desa Lapolu yang menyuguhkan pemandangan bentang alam perbukitan hijau berkabut dan udara pegunungan segar.',
                    lokasi: 'Puncak Bukit Lapolu',
                    icon: '⛰️'
                }
            ]
        }
    },

    tanggeawo: {
        key: 'tanggeawo',
        type: 'Desa',
        name: 'Desa Tanggeawo',
        upperTitle: 'PEMERINTAH DESA TANGGEAWO',
        kecamatan: 'Tiwu',
        kabupaten: 'Kabupaten Kolaka Utara',
        motto: 'Lumbung Agrikultur, Berbudaya & Mandiri',
        kades: {
            title: 'Kepala Desa Tanggeawo',
            name: 'Mukhtar, S.Ag.',
            period: '2021 - 2027',
            photo: '/images/desa/tanggeawo.jpg',
            sambutan: 'Assalamu Alaikum Wr. Wb. Melalui keterpaduan data spasial dan demografi program Desa Cantik, Desa Tanggeawo kini melangkah pasti mewujudkan tata kelola desa modern. Kami menyajikan informasi terbuka terkait pembangunan infrastruktur tani, data kependudukan, serta potensi perkebunan kakao dan hortikultura yang menjadi tulang punggung perekonomian masyarakat.'
        },
        stats: {
            penduduk: '1.768',
            kk: '442',
            luas: '21,4 km²',
            dusun: '4 Dusun',
            progresDescan: '84%',
            kemiskinan: '3,2%',
            stunting: '1 Balita',
            ikm: '46 Unit'
        },
        dusunList: [
            { no: 1, nama: 'Dusun I Sumber Jaya', kadus: 'H. Sudarso', rt: 3, kk: 118, fokus: 'Sentra Pembibitan Kakao' },
            { no: 2, nama: 'Dusun II Mekar Sari', kadus: 'Jalaluddin', rt: 3, kk: 112, fokus: 'Hortikultura & Buah Naga' },
            { no: 3, nama: 'Dusun III Tanggeawo Timur', kadus: 'Muh. Idrus', rt: 3, kk: 108, fokus: 'Irigasi Pertanian & Padi' },
            { no: 4, nama: 'Dusun IV Harapan Makmur', kadus: 'Anasir, S.E.', rt: 2, kk: 104, fokus: 'Peternakan Kambing & Sapi' }
        ],
        perangkatList: [
            { jabatan: 'Kepala Desa', nama: 'Mukhtar, S.Ag.', status: 'Aktif', nipd: '7408042021' },
            { jabatan: 'Sekretaris Desa', nama: 'Sahrir, S.Pd.', status: 'Aktif', nipd: '7408042022' },
            { jabatan: 'Kaur Keuangan', nama: 'Mulyati, S.Ak.', status: 'Aktif', nipd: '7408042023' },
            { jabatan: 'Kaur Umum & Tata Usaha', nama: 'Bambang Irawan', status: 'Aktif', nipd: '7408042024' },
            { jabatan: 'Kaur Perencanaan', nama: 'Nurlela, S.E.', status: 'Aktif', nipd: '7408042025' },
            { jabatan: 'Kasi Pemerintahan', nama: 'Kahar Muzakkar, S.IP.', status: 'Aktif', nipd: '7408042026' },
            { jabatan: 'Kasi Kesejahteraan', nama: 'Husna, S.Pd.I.', status: 'Aktif', nipd: '7408042027' },
            { jabatan: 'Kasi Pelayanan', nama: 'Hasran', status: 'Aktif', nipd: '7408042028' }
        ],
        wisataPotensi: {
            kategori: 'Agrikultur Mandiri & Hortikultura',
            tagline: 'Kawasan Perkebunan Kakao Terluas & Sentra Buah Tiwu',
            items: [
                {
                    judul: 'Sentra Pembibitan & Edukasi Kakao Sambung Pucuk',
                    deskripsi: 'Pusat pelatihan petani muda dalam perbanyakan bibit kakao klonal unggul yang menyuplai bibit bersertifikat ke berbagai daerah di Sulawesi Tenggara.',
                    lokasi: 'Dusun I Sumber Jaya',
                    icon: '🌱'
                },
                {
                    judul: 'Perkebunan Buah Durian Montong & Buah Naga',
                    deskripsi: 'Kawasan agrowisata petik buah langsung dari pohon dengan cita rasa manis legit yang menjadi magnet pengunjung saat musim panen.',
                    lokasi: 'Dusun II Mekar Sari',
                    icon: '🍈'
                },
                {
                    judul: 'Kawasan Bendungan Irigasi & Sawah Terpadu',
                    deskripsi: 'Sistem irigasi teknis yang menjamin pasokan air sepanjang tahun bagi sawah padi organik kelompok tani Tanggeawo.',
                    lokasi: 'Dusun III Tanggeawo Timur',
                    icon: '🌾'
                }
            ]
        }
    },

    mattirobulu: {
        key: 'mattirobulu',
        type: 'Desa',
        name: 'Desa Mattiro Bulu',
        upperTitle: 'PEMERINTAH DESA MATTIRO BULU',
        kecamatan: 'Tiwu',
        kabupaten: 'Kabupaten Kolaka Utara',
        motto: 'Menatap Puncak Kesejahteraan Berbasis Nilam & Cengkeh',
        kades: {
            title: 'Kepala Desa Mattiro Bulu',
            name: 'Sudirman J., S.E.',
            period: '2021 - 2027',
            photo: '/images/desa/mattirobulu.jpg',
            sambutan: 'Salam sejahtera untuk kita sekalian. Sesuai makna namanya "Mattiro Bulu" yang berarti memandang keindahan dari puncak bukit, desa kami dianugerahi tanah subur penghasil minyak atsiri nilam dan cengkeh bermutu tinggi. Portal ini hadir sebagai wujud nyata keterbukaan informasi dan pelayanan cerdas Desa Cantik BPS Kolaka Utara bagi kemaslahatan warga.'
        },
        stats: {
            penduduk: '1.278',
            kk: '319',
            luas: '24,6 km²',
            dusun: '3 Dusun',
            progresDescan: '79%',
            kemiskinan: '4,5%',
            stunting: '2 Balita',
            ikm: '20 Unit'
        },
        dusunList: [
            { no: 1, nama: 'Dusun I Bulu Puncak', kadus: 'Ambo Sakka', rt: 3, kk: 110, fokus: 'Puncak Pemandangan & Cengkeh' },
            { no: 2, nama: 'Dusun II Nilam Wangi', kadus: 'Muh. Ilyas', rt: 2, kk: 106, fokus: 'Sentra Penyulingan Minyak Nilam' },
            { no: 3, nama: 'Dusun III Dataran Hijau', kadus: 'Mustafa', rt: 2, kk: 103, fokus: 'Kopi Robusta & Hortikultura' }
        ],
        perangkatList: [
            { jabatan: 'Kepala Desa', nama: 'Sudirman J., S.E.', status: 'Aktif', nipd: '7408042031' },
            { jabatan: 'Sekretaris Desa', nama: 'Lukman, S.Pd.', status: 'Aktif', nipd: '7408042032' },
            { jabatan: 'Kaur Keuangan', nama: 'Suhartini, S.Ak.', status: 'Aktif', nipd: '7408042033' },
            { jabatan: 'Kaur Umum & Tata Usaha', nama: 'Ardiansyah', status: 'Aktif', nipd: '7408042034' },
            { jabatan: 'Kaur Perencanaan', nama: 'Fatmawati, S.Sos.', status: 'Aktif', nipd: '7408042035' },
            { jabatan: 'Kasi Pemerintahan', nama: 'Nasruddin, S.Pd.I.', status: 'Aktif', nipd: '7408042036' },
            { jabatan: 'Kasi Kesejahteraan', nama: 'Hamsiah', status: 'Aktif', nipd: '7408042037' },
            { jabatan: 'Kasi Pelayanan', nama: 'Kamaruddin', status: 'Aktif', nipd: '7408042038' }
        ],
        wisataPotensi: {
            kategori: 'Penyulingan Nilam & Dataran Tinggi',
            tagline: 'Sentra Minyak Atsiri Nilam & Puncak Sejuk Panorama Tiwu',
            items: [
                {
                    judul: 'Sentra Ketel Penyulingan Tradisional Minyak Nilam',
                    deskripsi: 'Penyulingan daun nilam kering menggunakan ketel uap stainless menghasilkan minyak nilam (patchouli oil) kadar PA > 32% standar parfum ekspor.',
                    lokasi: 'Dusun II Nilam Wangi',
                    icon: '🪔'
                },
                {
                    judul: 'Perkebunan Kopi Robusta Pegunungan Kolaka Utara',
                    deskripsi: 'Budidaya tanaman kopi robusta dataran tinggi dengan proses petik merah dan penjemuran alami menghasilkan cita rasa khas beraroma rempah.',
                    lokasi: 'Dusun III Dataran Hijau',
                    icon: '☕'
                },
                {
                    judul: 'Wisata Puncak Negeri di Atas Awan Mattiro Bulu',
                    deskripsi: 'Spot panorama bukit dengan pemandangan hamparan awan putih pagi hari dan lanskap perbukitan hijau yang mempesona.',
                    lokasi: 'Dusun I Bulu Puncak',
                    icon: '☁️'
                }
            ]
        }
    }
};

// Aliases for compatibility
VILLAGE_PORTAL_DATA['cijati'] = VILLAGE_PORTAL_DATA['kamisi'];
VILLAGE_PORTAL_DATA['harapan'] = VILLAGE_PORTAL_DATA['koroha'];
VILLAGE_PORTAL_DATA['lestari'] = VILLAGE_PORTAL_DATA['malamala'];
VILLAGE_PORTAL_DATA['mekarwangi'] = VILLAGE_PORTAL_DATA['lapolu'];
VILLAGE_PORTAL_DATA['sukamaju'] = VILLAGE_PORTAL_DATA['tanggeawo'];
VILLAGE_PORTAL_DATA['tegalasri'] = VILLAGE_PORTAL_DATA['mattirobulu'];
if (typeof window !== 'undefined') window.VILLAGE_PORTAL_DATA = VILLAGE_PORTAL_DATA;
if (typeof global !== 'undefined') global.VILLAGE_PORTAL_DATA = VILLAGE_PORTAL_DATA;


// ==============================================================
// 1. STATE & HELPER FUNCTIONS
// ==============================================================
let currentPortalDesaKey = 'lapolu';
let currentPortalActiveMenu = 'beranda';
let currentPortalActiveSub = 'beranda';

function getActiveDesaData(optionalKey) {
    let key = optionalKey;
    if (!key && typeof currentPortalDesaKey !== 'undefined' && currentPortalDesaKey) {
        key = currentPortalDesaKey;
    }
    if (!key && typeof currentVillageKey !== 'undefined' && currentVillageKey) {
        key = currentVillageKey;
    }
    if (!key && typeof currentTargetVillage !== 'undefined' && currentTargetVillage) {
        key = currentTargetVillage;
    }
    key = key || 'lapolu';
    const raw = (typeof VILLAGE_PORTAL_DATA !== 'undefined' && VILLAGE_PORTAL_DATA[key]) ? VILLAGE_PORTAL_DATA[key] : ((typeof VILLAGE_PORTAL_DATA !== 'undefined' && VILLAGE_PORTAL_DATA['lapolu']) ? VILLAGE_PORTAL_DATA['lapolu'] : { key: 'lapolu', name: 'Desa Lapolu', upperTitle: 'PEMERINTAH DESA LAPOLU', kecamatan: 'Tiwu', kabupaten: 'Kabupaten Kolaka Utara', motto: 'Sentra Cengkeh & IMK' });
    
    // Normalize properties so template strings never fail
    const kadesName = raw.kades ? (raw.kades.name || raw.kades.nama || 'Kepala Desa') : 'Kepala Desa';
    const kadesPhoto = raw.kades ? (raw.kades.photo || raw.kades.foto || ('/images/desa/' + raw.key + '.jpg')) : ('/images/desa/' + raw.key + '.jpg');
    const kadesPeriod = raw.kades ? (raw.kades.period || raw.kades.periode || '2021 - 2027') : '2021 - 2027';
    const kadesTitle = raw.kades ? (raw.kades.title || 'Kepala Desa') : 'Kepala Desa';
    const kadesSambutan = raw.kades ? (raw.kades.sambutan || 'Selamat datang di website resmi kami.') : 'Selamat datang.';

    const perangkat = (raw.perangkatList && raw.perangkatList.length) ? raw.perangkatList : (raw.perangkat || [
        { jabatan: 'Sekretaris Desa', nama: 'Jumran, S.Sos.', status: 'Aktif' },
        { jabatan: 'Kaur Keuangan', nama: 'Hardianti, S.E.', status: 'Aktif' },
        { jabatan: 'Kaur Perencanaan', nama: 'Irmawati, S.Pd.', status: 'Aktif' },
        { jabatan: 'Kasi Pemerintahan', nama: 'Arifuddin', status: 'Aktif' }
    ]);

    const dusun = (raw.dusunList && raw.dusunList.length) ? raw.dusunList : (raw.dusun || [
        { no: 1, nama: 'Dusun I Cengkeh Indah', kadus: 'Muh. Kasim', rt: 3, kk: 110, fokus: 'Perkebunan' },
        { no: 2, nama: 'Dusun II Bukit Harapan', kadus: 'Alimuddin', rt: 2, kk: 105, fokus: 'Pertanian' }
    ]);

    const berita = (raw.berita && raw.berita.length) ? raw.berita : [
        {
            judul: 'Musrenbangdes Penetapan RKPDes 2026',
            kategori: 'Pemerintahan',
            tanggal: '12 Februari 2026',
            foto: '/images/desa/' + raw.key + '.jpg',
            ringkasan: 'Pemerintah desa bersama BPD dan tokoh masyarakat menyepakati prioritas pembangunan infrastruktur tani dan penurunan stunting.'
        },
        {
            judul: 'Pembinaan 44 Indikator Desa Cantik BPS',
            kategori: 'Statistik',
            tanggal: '28 Januari 2026',
            foto: '/images/desa/' + raw.key + '.jpg',
            ringkasan: 'Tim BPS Kolaka Utara melaksanakan pendampingan pengisian data sektoral mikro untuk memperkuat akurasi Satu Data Indonesia.'
        },
        {
            judul: 'Penyaluran Bantuan Saprotan Petani',
            kategori: 'Ekonomi',
            tanggal: '15 Januari 2026',
            foto: '/images/desa/' + raw.key + '.jpg',
            ringkasan: 'Kelompok tani desa menerima bibit unggul dan pupuk organik untuk mendongkrak kualitas komoditas unggulan.'
        }
    ];

    const agenda = (raw.agenda && raw.agenda.length) ? raw.agenda : [
        { tanggal: 'Rabu, 04 Mar 2026', lokasi: 'Balai Pertemuan Desa', kegiatan: 'Rembuk Stunting & Posyandu Balita Terpadu' },
        { tanggal: 'Senin, 09 Mar 2026', lokasi: 'Aula Pertemuan', kegiatan: 'Sosialisasi Administrasi Surat Mandiri Warga' },
        { tanggal: 'Kamis, 19 Mar 2026', lokasi: 'Sentra Produksi', kegiatan: 'Pelatihan Pasca Panen Komoditas Binaan BUMDes' }
    ];

    const apbdes = raw.apbdes || {
        pendapatan: 'Rp 1.185.450.000',
        belanja: 'Rp 1.142.300.000',
        pembiayaan: 'Rp 43.150.000',
        bidang: [
            { nama: 'Bidang Penyelenggaraan Pemerintahan Desa', anggaran: 'Rp 385.200.000' },
            { nama: 'Bidang Pelaksanaan Pembangunan Desa', anggaran: 'Rp 492.600.000' },
            { nama: 'Bidang Pembinaan Kemasyarakatan Desa', anggaran: 'Rp 88.500.000' },
            { nama: 'Bidang Pemberdayaan Masyarakat Desa', anggaran: 'Rp 141.000.000' },
            { nama: 'Bidang Penanggulangan Bencana & Darurat', anggaran: 'Rp 35.000.000' }
        ]
    };

    const regulasi = (raw.regulasi && raw.regulasi.length) ? raw.regulasi : [
        { nomor: 'Perdes No. 01', tahun: '2026', judul: 'Laporan Pertanggungjawaban Realisasi APBDes', tentang: 'Pertanggungjawaban pelaksanaan anggaran pendapatan dan belanja desa tahun anggaran berjalan.' },
        { nomor: 'Perdes No. 02', tahun: '2026', judul: 'Rencana Kerja Pemerintah Desa (RKPDes) 2026', tentang: 'Pedoman arah program kerja dan prioritas pembangunan sektoral desa tahun 2026.' },
        { nomor: 'Perdes No. 04', tahun: '2025', judul: 'Pemanfaatan Data Statistik Sektoral Desa Cantik', tentang: 'Kewajiban penggunaan data presisi BPS dalam penyaluran bansos dan perencanaan desa.' },
        { nomor: 'Perkades No. 03', tahun: '2025', judul: 'Standar Operasional Pelayanan Surat Mandiri', tentang: 'Mekanisme penerbitan SKU, Domisili, dan Pengantar KTP secara digital dan bebas pungutan.' }
    ];

    const profil = raw.profil || {
        topografi: raw.stats?.luas ? ('Perdesaan ' + raw.kecamatan) : 'Perdesaan Agrikultur',
        luasWilayah: raw.stats?.luas || '16,5 km²',
        jumlahDusun: dusun.length + ' Dusun',
        batasUtara: 'Kecamatan Lasusua / Perkebunan',
        batasSelatan: 'Kawasan Pesisir Teluk Bone',
        batasTimur: 'Hamparan Pegunungan Tiwu',
        batasBarat: 'Batas Desa Tetangga'
    };

    const stats = raw.stats || {
        penduduk: '1.284',
        kk: '321',
        luas: '18,5 km²',
        dusun: '3 Dusun',
        progresDescan: '88%',
        kemiskinan: '3,8%',
        stunting: '2 Balita',
        ikm: '75 Unit'
    };

    return {
        ...raw,
        stats: {
            ...stats,
            descanStatus: stats.progresDescan || '90% (Terbina Aktif)'
        },
        kades: {
            title: kadesTitle,
            name: kadesName,
            nama: kadesName,
            period: kadesPeriod,
            periode: kadesPeriod,
            photo: kadesPhoto,
            foto: kadesPhoto,
            sambutan: kadesSambutan
        },
        perangkat,
        perangkatList: perangkat,
        dusun,
        dusunList: dusun,
        berita,
        agenda,
        apbdes,
        regulasi,
        profil,
        wisataPotensi: {
            kategori: raw.wisataPotensi?.kategori || 'Potensi Unggulan',
            tagline: raw.wisataPotensi?.tagline || 'Pemberdayaan Ekonomi Desa',
            items: (raw.wisataPotensi?.items || []).map(it => ({
                ...it,
                kapasitas: it.kapasitas || 'Grade A Unggulan'
            }))
        }
    };
}

// ==============================================================
// 2. DROPDOWN ENGINE & INTERACTION UTILITIES
// ==============================================================
var activeVillageDropdown = null;
var villageDropdownCloseTimeout = null;

function closeAllVillageDropdowns() {
    if (typeof document === 'undefined') return;
    document.querySelectorAll('.village-dropdown-panel').forEach(panel => {
        panel.classList.add('hidden');
    });
    document.querySelectorAll('.vnav-btn').forEach(btn => {
        const key = btn.getAttribute('data-menu-key');
        if (typeof currentPortalActiveMenu !== 'undefined' && key !== currentPortalActiveMenu) {
            btn.classList.remove('bg-[#C36979]', 'text-amber-300');
        }
    });
    activeVillageDropdown = null;
    if (typeof window !== 'undefined') window.activeVillageDropdown = null;
}

function toggleVillageDropdown(menuKey, event) {
    if (event) {
        if (typeof event.preventDefault === 'function') event.preventDefault();
        if (typeof event.stopPropagation === 'function') event.stopPropagation();
    }
    clearTimeout(villageDropdownCloseTimeout);
    if (typeof document === 'undefined') return;
    const targetDropdown = document.getElementById('vdropdown-' + menuKey);
    if (!targetDropdown) return;

    const isCurrentlyOpen = !targetDropdown.classList.contains('hidden');
    closeAllVillageDropdowns();

    if (!isCurrentlyOpen) {
        targetDropdown.classList.remove('hidden');
        activeVillageDropdown = menuKey;
        if (typeof window !== 'undefined') window.activeVillageDropdown = menuKey;
        const btn = document.getElementById('vmenu-' + menuKey);
        if (btn) btn.classList.add('bg-[#C36979]', 'text-amber-300');
    }
}

function openVillageDropdown(menuKey) {
    clearTimeout(villageDropdownCloseTimeout);
    closeAllVillageDropdowns();
    if (typeof document === 'undefined') return;
    const targetDropdown = document.getElementById('vdropdown-' + menuKey);
    if (targetDropdown) {
        targetDropdown.classList.remove('hidden');
        activeVillageDropdown = menuKey;
        if (typeof window !== 'undefined') window.activeVillageDropdown = menuKey;
        const btn = document.getElementById('vmenu-' + menuKey);
        if (btn) btn.classList.add('bg-[#C36979]', 'text-amber-300');
    }
}

function scheduleCloseVillageDropdown(menuKey) {
    clearTimeout(villageDropdownCloseTimeout);
    villageDropdownCloseTimeout = setTimeout(() => {
        closeAllVillageDropdowns();
    }, 280);
}

function cancelCloseVillageDropdown() {
    clearTimeout(villageDropdownCloseTimeout);
}

// Expose globally to window
if (typeof window !== 'undefined') {
    window.closeAllVillageDropdowns = closeAllVillageDropdowns;
    window.toggleVillageDropdown = toggleVillageDropdown;
    window.openVillageDropdown = openVillageDropdown;
    window.scheduleCloseVillageDropdown = scheduleCloseVillageDropdown;
    window.cancelCloseVillageDropdown = cancelCloseVillageDropdown;
    window.activeVillageDropdown = activeVillageDropdown;

    // Global click-outside listener to close dropdowns
    if (!window.__villageDropdownGlobalListener) {
        window.__villageDropdownGlobalListener = true;
        document.addEventListener('click', function(e) {
            if (!e.target.closest || !e.target.closest('.village-dropdown-container')) {
                closeAllVillageDropdowns();
            }
        });
    }
}

// ==============================================================
// 3. HEADER 3 TINGKAT BUILDER
// ==============================================================
function initVillageHeader(desaKey, targetContainerId = null) {
    if (desaKey) currentPortalDesaKey = desaKey;
    const d = getActiveDesaData();

    const headerContainer = (targetContainerId && document.getElementById(targetContainerId)) 
        || document.getElementById('dedicatedVillageHeaderWrapper') 
        || document.getElementById('desaTopHeaderWrapper');
    if (!headerContainer) return;

    // Build Potensi Dropdown Items dynamically based on village
    let potensiItemsHtml = '';
    d.wisataPotensi.items.forEach((item, idx) => {
        potensiItemsHtml += `
            <button type="button" onclick="selectVillageSubmenu('wisata', 'wisata-item-${idx}', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                <i class="bi bi-stars text-[#A84A5C]"></i>
                <span class="truncate">${item.judul}</span>
            </button>
        `;
    });
    potensiItemsHtml += `
        <button type="button" onclick="selectVillageSubmenu('wisata', 'wisata-semua', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-bold text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors border-t border-slate-100 mt-1 pt-1.5">
            <i class="bi bi-stars"></i>
            <span>Katalog Potensi Lengkap</span>
        </button>
    `;

    headerContainer.innerHTML = `
        <!-- ========================================== -->
        <!-- TINGKAT 1: TOP BRANDING & PENCARIAN INSTAN -->
        <!-- ========================================== -->
        <div class="w-full bg-white border-b border-slate-200 shadow-2xs py-2.5 sm:py-3 px-3 sm:px-6 lg:px-10">
            <div class="max-w-[1600px] mx-auto flex flex-col md:flex-row items-center justify-between gap-3 sm:gap-4">
                
                <!-- Logo & Identitas Resmi Desa -->
                <div class="flex items-center gap-3 sm:gap-4 min-w-0 w-full md:w-auto">
                    <div class="flex items-center gap-2 shrink-0 bg-slate-50 p-1.5 rounded-xl border border-slate-200">
                        <img src="/images/logo_kolaka_utara.png" alt="Logo Pemkab Kolaka Utara" class="h-9 sm:h-10 w-auto object-contain">
                        <div class="h-6 w-[1.5px] bg-slate-300"></div>
                        <img src="/images/logo_bps.png" alt="Logo BPS" class="h-8 sm:h-9 w-auto object-contain">
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded text-[9.5px] font-black uppercase tracking-wider bg-rose-50 text-[#A84A5C] border border-rose-200">
                                DESA CANTIK BPS 2026
                            </span>
                            <span class="text-[10px] text-slate-400 hidden sm:inline">• Portal Satu Data Sektoral</span>
                        </div>
                        <h1 class="text-sm sm:text-base lg:text-lg font-black text-slate-900 leading-tight tracking-tight uppercase truncate">
                            ${d.upperTitle}
                        </h1>
                        <p class="text-[10.5px] sm:text-xs text-slate-500 font-medium truncate">
                            Kecamatan ${d.kecamatan}, ${d.kabupaten} • Motto: <span class="text-[#A84A5C] italic font-semibold">"${d.motto}"</span>
                        </p>
                    </div>
                </div>

                <!-- Input Pencarian Instan, Pemilih 6 Desa, & Tombol Kembali -->
                <div class="flex flex-wrap items-center gap-2 sm:gap-3 w-full md:w-auto justify-end">
                    
                    <!-- Dropdown Pemilih 6 Desa Terbina (Village Switcher) -->
                    <div class="flex items-center gap-1.5 shrink-0">
                        <span class="text-[11px] font-black text-slate-500 uppercase tracking-wider hidden xl:inline">Pilih Desa:</span>
                        <select id="villagePortalSwitcherSelect" onchange="switchDedicatedVillage(this.value)" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-300 text-xs font-black text-slate-800 outline-none focus:ring-2 focus:ring-[#D47D8C] cursor-pointer transition shadow-2xs">
                            <option value="lapolu" ${d.key === 'lapolu' ? 'selected' : ''}>Desa Lapolu (Kec. Tiwu)</option>
                            <option value="tanggeawo" ${d.key === 'tanggeawo' ? 'selected' : ''}>Desa Tanggeawo (Kec. Tiwu)</option>
                            <option value="mattirobulu" ${d.key === 'mattirobulu' ? 'selected' : ''}>Desa Mattiro Bulu (Kec. Tiwu)</option>
                            <option value="kamisi" ${d.key === 'kamisi' ? 'selected' : ''}>Desa Kamisi (Kec. Kodeoha)</option>
                            <option value="koroha" ${d.key === 'koroha' ? 'selected' : ''}>Desa Koroha (Kec. Kodeoha)</option>
                            <option value="malamala" ${d.key === 'malamala' ? 'selected' : ''}>Kel. Mala-Mala (Kec. Kodeoha)</option>
                        </select>
                    </div>

                    <!-- Search Input -->
                    <div class="relative flex-1 md:w-60 lg:w-72">
                        <input type="text" id="inputPortalSearch" oninput="filterVillagePortalContent(this.value)" 
                            placeholder="Cari info, regulasi, layanan..." 
                            class="w-full pl-9 pr-4 py-2 text-xs rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:border-[#D47D8C] focus:ring-2 focus:ring-rose-200 outline-none transition-all placeholder:text-slate-400 font-medium">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"><i class="bi bi-search"></i></span>
                        <div id="searchDropdownResults" class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white rounded-2xl shadow-2xl border border-slate-200 p-2 z-50 max-h-80 overflow-y-auto"></div>
                    </div>

                    <!-- Tombol Kembali ke Portal Utama DESCAN -->
                    <button type="button" onclick="closeDedicatedVillagePortal()" class="px-3 sm:px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-[#fdf2f8] hover:text-[#A84A5C] text-slate-700 text-xs font-bold transition flex items-center gap-1.5 shrink-0 border border-slate-200 shadow-2xs hover:border-[#fbcfe8]" title="Kembali ke Beranda Utama Portal DESCAN 6 Desa">
                        <i class="bi bi-arrow-left"></i> <span class="hidden sm:inline">Portal Utama DESCAN</span>
                    </button>

                    <!-- Tombol Masuk Mode Admin / Operator -->
                    <button type="button" onclick="toggleOperatorDashboardModal()" class="px-3 sm:px-3.5 py-2 rounded-xl bg-[#D47D8C] hover:bg-[#C36979] text-white text-xs font-bold transition flex items-center gap-1.5 shrink-0 shadow-sm" title="Buka Alat Operator Desa">
                        <i class="bi bi-gear-fill"></i> <span class="hidden lg:inline">Admin DESCAN</span>
                    </button>
                </div>

            </div>
        </div>

        <!-- ======================================================== -->
        <!-- TINGKAT 2: NAVBAR HIJAU TUA #D47D8C & 13 MENU DROPDOWN    -->
        <!-- ======================================================== -->
        <nav class="w-full bg-[#D47D8C] text-white shadow-md sticky top-0 z-40">
            <div class="max-w-[1600px] mx-auto px-3 sm:px-6 lg:px-8 flex items-center justify-between">
                
                <!-- Desktop Menu List (13 Menu Utama) -->
                <div class="hidden lg:flex items-center flex-wrap gap-0.5 text-xs font-bold">
                    
                    <!-- 1. Beranda Desa -->
                    <button type="button" onclick="selectVillageSubmenu('beranda', 'beranda', event)" id="vmenu-beranda" data-menu-key="beranda"
                        class="vnav-btn vnav-link px-3 py-3 hover:bg-[#C36979] flex items-center gap-1.5 rounded-t-lg transition border-b-2 border-transparent">
                        <i class="bi bi-house-door-fill text-rose-200 mr-1.5"></i><span>Beranda</span>
                    </button>

                    <!-- 2. Profil -->
                    <div class="relative village-dropdown-container" onmouseenter="openVillageDropdown('profil')" onmouseleave="scheduleCloseVillageDropdown('profil')">
                        <button type="button" id="vmenu-profil" data-menu-key="profil" onclick="toggleVillageDropdown('profil', event)" 
                            class="vnav-btn vnav-link px-3 py-3 hover:bg-[#C36979] flex items-center gap-1 transition rounded-t-lg">
                            <span>Profil</span> <i class="bi bi-chevron-down text-[9px] opacity-75"></i>
                        </button>
                        <div id="vdropdown-profil" onmouseenter="cancelCloseVillageDropdown()" onmouseleave="scheduleCloseVillageDropdown('profil')"
                            class="village-dropdown-panel hidden absolute left-0 top-full bg-white text-slate-800 rounded-b-xl shadow-2xl border border-slate-200 p-2 min-w-[250px] z-50 animate-fadeIn">
                            <button type="button" onclick="selectVillageSubmenu('profil', 'profil-umum', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-bank2 text-rose-200"></i> <span>Profil ${d.name}</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('profil', 'profil-peta', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-geo-alt-fill text-rose-200"></i> <span>Peta Wilayah & Batas Dusun</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('profil', 'profil-demografi', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-bar-chart-line-fill text-rose-200"></i> <span>Demografi & Statistik DESCAN</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('profil', 'profil-sejarah', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-journal-bookmark-fill text-rose-200"></i> <span>Sejarah & Asal Usul Desa</span>
                            </button>
                        </div>
                    </div>

                    <!-- 3. Pemerintahan -->
                    <div class="relative village-dropdown-container" onmouseenter="openVillageDropdown('pemerintahan')" onmouseleave="scheduleCloseVillageDropdown('pemerintahan')">
                        <button type="button" id="vmenu-pemerintahan" data-menu-key="pemerintahan" onclick="toggleVillageDropdown('pemerintahan', event)"
                            class="vnav-btn vnav-link px-3 py-3 hover:bg-[#C36979] flex items-center gap-1 transition rounded-t-lg">
                            <span>Pemerintahan</span> <i class="bi bi-chevron-down text-[9px] opacity-75"></i>
                        </button>
                        <div id="vdropdown-pemerintahan" onmouseenter="cancelCloseVillageDropdown()" onmouseleave="scheduleCloseVillageDropdown('pemerintahan')"
                            class="village-dropdown-panel hidden absolute left-0 top-full bg-white text-slate-800 rounded-b-xl shadow-2xl border border-slate-200 p-2 min-w-[270px] z-50 animate-fadeIn">
                            <button type="button" onclick="selectVillageSubmenu('pemerintahan', 'pem-visimisi', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-bullseye text-rose-200"></i> <span>Visi & Misi Desa MADANI</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('pemerintahan', 'pem-kades', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-person-badge-fill text-rose-200"></i> <span>Profil ${d.kades.title}</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('pemerintahan', 'pem-perangkat', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-people-fill text-rose-200"></i> <span>Perangkat Desa / Aparatur</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('pemerintahan', 'pem-tupoksi', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-clipboard2-check-fill text-rose-200"></i> <span>Tugas & Fungsi (Tupoksi)</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('pemerintahan', 'pem-bpd', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-bank2 text-rose-200"></i> <span>Badan Permusyawaratan Desa (BPD)</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('pemerintahan', 'pem-wilayah', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <span>🏘️</span> <span>Wilayah Administratif Dusun & RT</span>
                            </button>
                        </div>
                    </div>

                    <!-- 4. Regulasi -->
                    <div class="relative village-dropdown-container" onmouseenter="openVillageDropdown('regulasi')" onmouseleave="scheduleCloseVillageDropdown('regulasi')">
                        <button type="button" id="vmenu-regulasi" data-menu-key="regulasi" onclick="toggleVillageDropdown('regulasi', event)"
                            class="vnav-btn vnav-link px-3 py-3 hover:bg-[#C36979] flex items-center gap-1 transition rounded-t-lg">
                            <span>Regulasi</span> <i class="bi bi-chevron-down text-[9px] opacity-75"></i>
                        </button>
                        <div id="vdropdown-regulasi" onmouseenter="cancelCloseVillageDropdown()" onmouseleave="scheduleCloseVillageDropdown('regulasi')"
                            class="village-dropdown-panel hidden absolute left-0 top-full bg-white text-slate-800 rounded-b-xl shadow-2xl border border-slate-200 p-2 min-w-[280px] z-50 animate-fadeIn">
                            <button type="button" onclick="selectVillageSubmenu('regulasi', 'reg-perdes', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-balance text-rose-200"></i> <span>Produk Hukum Perdes & Perkades</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('regulasi', 'reg-rancangan', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-file-earmark-text-fill text-rose-200"></i> <span>Rancangan Perdes (Uji Publik)</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('regulasi', 'reg-rpjmdes', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-book-half"></i> <span>RPJMDes 2021 - 2027</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('regulasi', 'reg-rkpdes', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-file-earmark-text-fill text-rose-200"></i> <span>RKPDes Tahun Berjalan 2026</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('regulasi', 'reg-kerjasama', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-hand-thumbs-up-fill text-rose-200"></i> <span>Kerja Sama BPS & Universitas</span>
                            </button>
                        </div>
                    </div>

                    <!-- 5. Laporan -->
                    <div class="relative village-dropdown-container" onmouseenter="openVillageDropdown('laporan')" onmouseleave="scheduleCloseVillageDropdown('laporan')">
                        <button type="button" id="vmenu-laporan" data-menu-key="laporan" onclick="toggleVillageDropdown('laporan', event)"
                            class="vnav-btn vnav-link px-3 py-3 hover:bg-[#C36979] flex items-center gap-1 transition rounded-t-lg">
                            <span>Laporan</span> <i class="bi bi-chevron-down text-[9px] opacity-75"></i>
                        </button>
                        <div id="vdropdown-laporan" onmouseenter="cancelCloseVillageDropdown()" onmouseleave="scheduleCloseVillageDropdown('laporan')"
                            class="village-dropdown-panel hidden absolute left-0 top-full bg-white text-slate-800 rounded-b-xl shadow-2xl border border-slate-200 p-2 min-w-[270px] z-50 animate-fadeIn">
                            <button type="button" onclick="selectVillageSubmenu('laporan', 'lap-lppd', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <span>📄</span> <span>LPPD 2025/2026</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('laporan', 'lap-akhir', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-folder-fill text-rose-200"></i> <span>LPPD Akhir Masa Jabatan</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('laporan', 'lap-kehadiran', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-clock-history text-rose-200"></i> <span>Rekap Kehadiran Aparatur</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('laporan', 'lap-realisasi', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-graph-up-arrow text-rose-200"></i> <span>Realisasi Anggaran & Kinerja</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('laporan', 'lap-descan', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-shield-check"></i> <span>Laporan Pembinaan Desa Cantik</span>
                            </button>
                        </div>
                    </div>

                    <!-- 6. PPID -->
                    <div class="relative village-dropdown-container" onmouseenter="openVillageDropdown('ppid')" onmouseleave="scheduleCloseVillageDropdown('ppid')">
                        <button type="button" id="vmenu-ppid" data-menu-key="ppid" onclick="toggleVillageDropdown('ppid', event)"
                            class="vnav-btn vnav-link px-3 py-3 hover:bg-[#C36979] flex items-center gap-1 transition rounded-t-lg">
                            <span>PPID</span> <i class="bi bi-chevron-down text-[9px] opacity-75"></i>
                        </button>
                        <div id="vdropdown-ppid" onmouseenter="cancelCloseVillageDropdown()" onmouseleave="scheduleCloseVillageDropdown('ppid')"
                            class="village-dropdown-panel hidden absolute left-0 top-full bg-white text-slate-800 rounded-b-xl shadow-2xl border border-slate-200 p-2 min-w-[270px] z-50 animate-fadeIn">
                            <button type="button" onclick="selectVillageSubmenu('ppid', 'ppid-profil', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-info-circle-fill text-rose-200"></i> <span>Profil PPID & SK Pengelola</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('ppid', 'ppid-daftar', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-file-earmark-text-fill text-rose-200"></i> <span>Daftar Informasi Publik Berkala</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('ppid', 'ppid-form', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-pencil-square text-rose-200"></i> <span>Formulir Permohonan Informasi</span>
                            </button>
                        </div>
                    </div>

                    <!-- 7. APBDes -->
                    <div class="relative village-dropdown-container" onmouseenter="openVillageDropdown('apbdes')" onmouseleave="scheduleCloseVillageDropdown('apbdes')">
                        <button type="button" id="vmenu-apbdes" data-menu-key="apbdes" onclick="toggleVillageDropdown('apbdes', event)"
                            class="vnav-btn vnav-link px-3 py-3 hover:bg-[#C36979] flex items-center gap-1 transition rounded-t-lg">
                            <span>APBDes</span> <i class="bi bi-chevron-down text-[9px] opacity-75"></i>
                        </button>
                        <div id="vdropdown-apbdes" onmouseenter="cancelCloseVillageDropdown()" onmouseleave="scheduleCloseVillageDropdown('apbdes')"
                            class="village-dropdown-panel hidden absolute left-0 top-full bg-white text-slate-800 rounded-b-xl shadow-2xl border border-slate-200 p-2 min-w-[270px] z-50 animate-fadeIn">
                            <button type="button" onclick="selectVillageSubmenu('apbdes', 'apbdes-infografis', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-bar-chart-line-fill text-rose-200"></i> <span>Infografis Realisasi 2026</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('apbdes', 'apbdes-rincian', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-cash-stack text-rose-200"></i> <span>Rincian PADes, Dana Desa & ADD</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('apbdes', 'apbdes-belanja', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-tools text-rose-200"></i> <span>Belanja Bidang Pembangunan & Sosial</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('apbdes', 'apbdes-pertanggungjawaban', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-journal-bookmark-fill text-rose-200"></i> <span>Laporan Pertanggungjawaban APBDes</span>
                            </button>
                        </div>
                    </div>

                    <!-- 8. BUMDes -->
                    <div class="relative village-dropdown-container" onmouseenter="openVillageDropdown('bumdes')" onmouseleave="scheduleCloseVillageDropdown('bumdes')">
                        <button type="button" id="vmenu-bumdes" data-menu-key="bumdes" onclick="toggleVillageDropdown('bumdes', event)"
                            class="vnav-btn vnav-link px-3 py-3 hover:bg-[#C36979] flex items-center gap-1 transition rounded-t-lg">
                            <span>BUMDes</span> <i class="bi bi-chevron-down text-[9px] opacity-75"></i>
                        </button>
                        <div id="vdropdown-bumdes" onmouseenter="cancelCloseVillageDropdown()" onmouseleave="scheduleCloseVillageDropdown('bumdes')"
                            class="village-dropdown-panel hidden absolute left-0 top-full bg-white text-slate-800 rounded-b-xl shadow-2xl border border-slate-200 p-2 min-w-[270px] z-50 animate-fadeIn">
                            <button type="button" onclick="selectVillageSubmenu('bumdes', 'bumdes-profil', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-shop text-rose-200"></i> <span>Profil & Badan Hukum BUMDes</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('bumdes', 'bumdes-unit', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-tree-fill text-rose-200"></i> <span>Unit Usaha Unggulan & Inovasi</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('bumdes', 'bumdes-laporan', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-bar-chart-line-fill text-rose-200"></i> <span>Laporan Keuangan & Kontribusi PADes</span>
                            </button>
                        </div>
                    </div>

                    <!-- 9. Lembaga -->
                    <div class="relative village-dropdown-container" onmouseenter="openVillageDropdown('lembaga')" onmouseleave="scheduleCloseVillageDropdown('lembaga')">
                        <button type="button" id="vmenu-lembaga" data-menu-key="lembaga" onclick="toggleVillageDropdown('lembaga', event)"
                            class="vnav-btn vnav-link px-3 py-3 hover:bg-[#C36979] flex items-center gap-1 transition rounded-t-lg">
                            <span>Lembaga</span> <i class="bi bi-chevron-down text-[9px] opacity-75"></i>
                        </button>
                        <div id="vdropdown-lembaga" onmouseenter="cancelCloseVillageDropdown()" onmouseleave="scheduleCloseVillageDropdown('lembaga')"
                            class="village-dropdown-panel hidden absolute left-0 top-full bg-white text-slate-800 rounded-b-xl shadow-2xl border border-slate-200 p-2 min-w-[260px] z-50 animate-fadeIn">
                            <button type="button" onclick="selectVillageSubmenu('lembaga', 'lem-pkk', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-flower1"></i> <span>TP-PKK Desa & Dasawisma</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('lembaga', 'lem-lpmd', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-hand-thumbs-up-fill text-rose-200"></i> <span>LPMD / Pemberdayaan</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('lembaga', 'lem-karangtaruna', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <span>⚡</span> <span>Karang Taruna Desa</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('lembaga', 'lem-posyandu', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-heart-pulse-fill text-rose-200"></i> <span>Posyandu & Kader Kesehatan</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('lembaga', 'lem-linmas', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-shield-check"></i> <span>Satlinmas & Trantibum</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('lembaga', 'lem-poktan', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-tree-fill text-rose-200"></i> <span>Kelompok Tani (Gapoktan)</span>
                            </button>
                        </div>
                    </div>

                    <!-- 10. Wisata & Potensi -->
                    <div class="relative village-dropdown-container" onmouseenter="openVillageDropdown('wisata')" onmouseleave="scheduleCloseVillageDropdown('wisata')">
                        <button type="button" id="vmenu-wisata" data-menu-key="wisata" onclick="toggleVillageDropdown('wisata', event)"
                            class="vnav-btn vnav-link px-3 py-3 hover:bg-[#C36979] flex items-center gap-1 transition rounded-t-lg">
                            <span>Potensi & Wisata</span> <i class="bi bi-chevron-down text-[9px] opacity-75"></i>
                        </button>
                        <div id="vdropdown-wisata" onmouseenter="cancelCloseVillageDropdown()" onmouseleave="scheduleCloseVillageDropdown('wisata')"
                            class="village-dropdown-panel hidden absolute left-0 top-full bg-white text-slate-800 rounded-b-xl shadow-2xl border border-slate-200 p-2 min-w-[260px] z-50 animate-fadeIn">
                            ${potensiItemsHtml}
                        </div>
                    </div>

                    <!-- 11. Budaya -->
                    <div class="relative village-dropdown-container" onmouseenter="openVillageDropdown('budaya')" onmouseleave="scheduleCloseVillageDropdown('budaya')">
                        <button type="button" id="vmenu-budaya" data-menu-key="budaya" onclick="toggleVillageDropdown('budaya', event)"
                            class="vnav-btn vnav-link px-3 py-3 hover:bg-[#C36979] flex items-center gap-1 transition rounded-t-lg">
                            <span>Budaya</span> <i class="bi bi-chevron-down text-[9px] opacity-75"></i>
                        </button>
                        <div id="vdropdown-budaya" onmouseenter="cancelCloseVillageDropdown()" onmouseleave="scheduleCloseVillageDropdown('budaya')"
                            class="village-dropdown-panel hidden absolute left-0 top-full bg-white text-slate-800 rounded-b-xl shadow-2xl border border-slate-200 p-2 min-w-[260px] z-50 animate-fadeIn">
                            <button type="button" onclick="selectVillageSubmenu('budaya', 'budaya-adat', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-flower1 text-rose-200"></i> <span>Adat & Tradisi Leluhur Kolut</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('budaya', 'budaya-seni', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-palette-fill text-rose-200"></i> <span>Seni Tari & Musik Tradisional</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('budaya', 'budaya-kearifan', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-hand-thumbs-up-fill text-rose-200"></i> <span>Kearifan Lokal & Gotong Royong</span>
                            </button>
                        </div>
                    </div>

                    <!-- 12. Masterplan -->
                    <div class="relative village-dropdown-container" onmouseenter="openVillageDropdown('masterplan')" onmouseleave="scheduleCloseVillageDropdown('masterplan')">
                        <button type="button" id="vmenu-masterplan" data-menu-key="masterplan" onclick="toggleVillageDropdown('masterplan', event)"
                            class="vnav-btn vnav-link px-3 py-3 hover:bg-[#C36979] flex items-center gap-1 transition rounded-t-lg">
                            <span>Masterplan</span> <i class="bi bi-chevron-down text-[9px] opacity-75"></i>
                        </button>
                        <div id="vdropdown-masterplan" onmouseenter="cancelCloseVillageDropdown()" onmouseleave="scheduleCloseVillageDropdown('masterplan')"
                            class="village-dropdown-panel hidden absolute left-0 top-full bg-white text-slate-800 rounded-b-xl shadow-2xl border border-slate-200 p-2 min-w-[270px] z-50 animate-fadeIn">
                            <button type="button" onclick="selectVillageSubmenu('masterplan', 'mp-madani', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-geo-alt-fill text-rose-200"></i> <span>Masterplan Kawasan MADANI</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('masterplan', 'mp-descan', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-bar-chart-line-fill text-rose-200"></i> <span>Integrasi Statistik DESCAN BPS</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('masterplan', 'mp-digital', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-globe2 text-rose-200"></i> <span>Rencana Aksi Transformasi Digital</span>
                            </button>
                        </div>
                    </div>

                    <!-- 13. Pelayanan -->
                    <div class="relative village-dropdown-container" onmouseenter="openVillageDropdown('pelayanan')" onmouseleave="scheduleCloseVillageDropdown('pelayanan')">
                        <button type="button" id="vmenu-pelayanan" data-menu-key="pelayanan" onclick="toggleVillageDropdown('pelayanan', event)"
                            class="vnav-btn vnav-link px-3.5 py-3 bg-[#eab308] text-slate-900 hover:bg-[#facc15] font-black rounded-lg flex items-center gap-1.5 transition shadow-sm ml-1">
                            <i class="bi bi-pencil-square mr-1 text-white"></i><span>Pelayanan Online</span> <span class="text-[9px]">▾</span>
                        </button>
                        <div id="vdropdown-pelayanan" onmouseenter="cancelCloseVillageDropdown()" onmouseleave="scheduleCloseVillageDropdown('pelayanan')"
                            class="village-dropdown-panel hidden absolute right-0 top-full bg-white text-slate-800 rounded-b-xl shadow-2xl border border-slate-200 p-2 min-w-[280px] z-50 animate-fadeIn">
                            <div class="px-3 py-1.5 text-[10px] font-black uppercase text-amber-800 bg-amber-50 rounded-md mb-1">
                                Layanan Mandiri & Tiket Instan
                            </div>
                            <button type="button" onclick="selectVillageSubmenu('pelayanan', 'pelayanan-sku', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-briefcase-fill"></i> <span>Surat Keterangan Usaha (SKU)</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('pelayanan', 'pelayanan-domisili', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-house-door-fill text-rose-200"></i> <span>Surat Keterangan Domisili</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('pelayanan', 'pelayanan-ktp', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-card-heading text-rose-200"></i> <span>Pengantar KTP-el</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('pelayanan', 'pelayanan-kk', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-people-fill text-rose-200"></i> <span>Pengantar Kartu Keluarga (KK)</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('pelayanan', 'pelayanan-tidakmampu', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-hand-thumbs-up-fill text-rose-200"></i> <span>Keterangan Tidak Mampu (SKTM)</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('pelayanan', 'pelayanan-akta', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-journal-bookmark-fill text-rose-200"></i> <span>Akta Kelahiran / Kematian</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('pelayanan', 'pelayanan-pengaduan', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-megaphone-fill text-rose-200"></i> <span>Aspirasi & Pengaduan Warga</span>
                            </button>
                            <button type="button" onclick="selectVillageSubmenu('pelayanan', 'pelayanan-pst', event)" class="w-full text-left flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#A84A5C] hover:bg-rose-50 rounded-lg transition-colors">
                                <i class="bi bi-bar-chart-line-fill text-rose-200"></i> <span>Pojok Statistik (PST) BPS</span>
                            </button>
                        </div>
                    </div>

                </div>

                <!-- Mobile Hamburger Button -->
                <div class="flex items-center justify-between w-full lg:hidden py-2.5">
                    <div class="flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-rose-100">
                        <i class="bi bi-compass-fill text-rose-200"></i> <span>Menu Resmi ${d.name}</span>
                    </div>
                    <button type="button" onclick="toggleVillageMobileNav()" class="p-1.5 rounded-lg bg-[#C36979] text-white hover:bg-[#C36979] transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                </div>

            </div>

            <!-- Mobile Nav Collapsible Content -->
            <div id="villageMobileNavContent" class="hidden lg:hidden bg-[#8A3144] border-t border-[#E8A2AF]/30 p-4 max-h-[70vh] overflow-y-auto space-y-1.5 text-xs font-semibold">
                <button type="button" onclick="selectVillageSubmenu('beranda', 'beranda', event); toggleVillageMobileNav();" class="w-full text-left py-2 px-3 rounded hover:bg-[#C36979]"><i class="bi bi-house-door-fill text-rose-200 mr-2"></i>Beranda Desa</button>
                <button type="button" onclick="selectVillageSubmenu('profil', 'profil-umum', event); toggleVillageMobileNav();" class="w-full text-left py-2 px-3 rounded hover:bg-[#C36979]"><i class="bi bi-bank2 text-rose-200 mr-2"></i>Profil Wilayah</button>
                <button type="button" onclick="selectVillageSubmenu('pemerintahan', 'pem-visimisi', event); toggleVillageMobileNav();" class="w-full text-left py-2 px-3 rounded hover:bg-[#C36979]"><i class="bi bi-bullseye text-rose-200 mr-2"></i>Pemerintahan & Visi Misi</button>
                <button type="button" onclick="selectVillageSubmenu('regulasi', 'reg-perdes', event); toggleVillageMobileNav();" class="w-full text-left py-2 px-3 rounded hover:bg-[#C36979]">⚖️ Regulasi & Perdes</button>
                <button type="button" onclick="selectVillageSubmenu('laporan', 'lap-lppd', event); toggleVillageMobileNav();" class="w-full text-left py-2 px-3 rounded hover:bg-[#C36979]">📄 Laporan LPPD & Evaluasi</button>
                <button type="button" onclick="selectVillageSubmenu('ppid', 'ppid-profil', event); toggleVillageMobileNav();" class="w-full text-left py-2 px-3 rounded hover:bg-[#C36979]">ℹ️ PPID Informasi Publik</button>
                <button type="button" onclick="selectVillageSubmenu('apbdes', 'apbdes-infografis', event); toggleVillageMobileNav();" class="w-full text-left py-2 px-3 rounded hover:bg-[#C36979]">📊 Transparansi APBDes</button>
                <button type="button" onclick="selectVillageSubmenu('bumdes', 'bumdes-profil', event); toggleVillageMobileNav();" class="w-full text-left py-2 px-3 rounded hover:bg-[#C36979]">🏢 BUMDes Ekonomi Desa</button>
                <button type="button" onclick="selectVillageSubmenu('lembaga', 'lem-pkk', event); toggleVillageMobileNav();" class="w-full text-left py-2 px-3 rounded hover:bg-[#C36979]">🌸 Kelembagaan (PKK/LPMD)</button>
                <button type="button" onclick="selectVillageSubmenu('wisata', 'wisata-semua', event); toggleVillageMobileNav();" class="w-full text-left py-2 px-3 rounded hover:bg-[#C36979]">🏖️ Potensi & Wisata</button>
                <button type="button" onclick="selectVillageSubmenu('budaya', 'budaya-adat', event); toggleVillageMobileNav();" class="w-full text-left py-2 px-3 rounded hover:bg-[#C36979]">🌿 Budaya & Kearifan Lokal</button>
                <button type="button" onclick="selectVillageSubmenu('masterplan', 'mp-madani', event); toggleVillageMobileNav();" class="w-full text-left py-2 px-3 rounded hover:bg-[#C36979]">🗺️ Masterplan Desa MADANI</button>
                <button type="button" onclick="selectVillageSubmenu('pelayanan', 'pelayanan-sku', event); toggleVillageMobileNav();" class="w-full text-left py-2.5 px-3 rounded bg-amber-500 text-slate-900 font-black mt-2">✍️ Pelayanan Surat Mandiri</button>
            </div>
        </nav>

        <!-- ======================================================== -->
        <!-- TINGKAT 3: SEKILAS INFO RUNNING TEXT (MARQUEE HIJAU LEMBUT) -->
        <!-- ======================================================== -->
        <div class="w-full bg-[#fdf2f8] border-b border-[#fbcfe8]/90 py-1.5 px-3 sm:px-6">
            <div class="max-w-[1600px] mx-auto flex items-center gap-3 text-xs">
                <span class="px-2.5 py-0.5 rounded-md bg-[#D47D8C] text-white text-[10px] font-black uppercase tracking-wider shrink-0 flex items-center gap-1 shadow-2xs">
                    <i class="bi bi-megaphone-fill text-rose-200"></i> <span>SEKILAS INFO</span>
                </span>
                <div class="overflow-hidden relative w-full select-none">
                    <marquee behavior="scroll" direction="left" scrollamount="5" class="text-[#8A3144] font-bold">
                        🌿 [Jadwal Pelayanan] Kantor ${d.name} buka Senin - Jumat pukul 08.00 - 15.30 WITA • 
                        📊 [Satu Data Desa] Pendataan Sektoral & Pemutakhiran Data PODES BPS Kolaka Utara 2026 sedang berlangsung di seluruh Dusun • 
                        📝 [Layanan Mandiri] Pengajuan Surat Keterangan Usaha (SKU), Domisili, dan Pengantar KTP dapat dilakukan online melalui menu Pelayanan dengan nomor tiket instan • 
                        🛡️ [BPS Kolaka Utara] Pembinaan 44 Indikator Desa Cinta Statistik (DESCAN) untuk mewujudkan kemandirian data desa presisi.
                    </marquee>
                </div>
            </div>
        </div>
    `;
}

// ==============================================================
// 4. MAIN 2-COLUMN LAYOUT RENDERER
// ==============================================================
function renderVillageMainLayout(desaKey, activeMenu = 'beranda', activeSub = 'beranda') {
    if (desaKey) currentPortalDesaKey = desaKey;
    currentPortalActiveMenu = activeMenu;
    currentPortalActiveSub = activeSub;
    const d = getActiveDesaData();

    // Container for Village Portal (dedicated view on main portal or inside desacan-menu)
    const hostEl = document.getElementById('dedicatedVillageMainContentHost') || document.getElementById('view-portal-desa');
    if (!hostEl) return;

    hostEl.innerHTML = `
        <div class="w-full max-w-[1600px] mx-auto px-3 sm:px-6 lg:px-8 py-5 sm:py-7">
            <!-- 2-Column Grid: lg:col-span-8 (Content) + lg:col-span-4 (Sidebar Widgets) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                
                <!-- KOLOM KIRI (lg:col-span-8): AREA KONTEN DINAMIS -->
                <div id="desaWebContent" class="lg:col-span-8 space-y-6">
                    <!-- Konten dinamis dirender oleh renderVillageSubmenu() -->
                </div>

                <!-- KOLOM KANAN (lg:col-span-4): SIDEBAR RESMI DESA -->
                <div id="desaWebSidebar" class="lg:col-span-4 space-y-6">
                    <!-- Sidebar Widgets dirender oleh renderVillageSidebarWidgets() -->
                </div>

            </div>
        </div>
    `;

    renderVillageSidebarWidgets(d);
    renderVillageSubmenu(activeMenu, activeSub);
}

// ==============================================================
// 5. SIDEBAR WIDGETS RENDERER (KOLOM KANAN)
// ==============================================================
function renderVillageSidebarWidgets(d) {
    const sidebarEl = document.getElementById('desaWebSidebar');
    if (!sidebarEl) return;

    sidebarEl.innerHTML = `
        <!-- WIDGET 1: LAYANAN MANDIRI / ONLINE (PERSIS GAMBAR 4) -->
        <div class="bg-white rounded-3xl shadow-md border border-slate-200/90 overflow-hidden">
            <div class="bg-[#D47D8C] text-white px-5 py-3.5 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="text-base">🛡️</span>
                    <h3 class="text-sm font-black tracking-tight">Layanan Online ${d.name}</h3>
                </div>
                <span class="text-[10px] font-bold bg-white/20 px-2 py-0.5 rounded-full text-rose-100">Mandiri 24 Jam</span>
            </div>
            <div class="p-5 space-y-4">
                <p class="text-xs text-slate-500 leading-relaxed">
                    Silakan masukkan NIK dan PIN Anda untuk mengakses layanan administrasi online dan permohonan surat warga.
                </p>
                <form onsubmit="handleQuickServiceSubmit(event)" class="space-y-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">NIK / No. KTP</label>
                        <input type="text" id="quickNik" maxlength="16" placeholder="16 Digit NIK KTP..." required
                            class="w-full px-3.5 py-2.5 text-xs rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:border-[#D47D8C] focus:ring-2 focus:ring-rose-200 outline-none transition font-medium">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">PIN Warga</label>
                        <input type="password" id="quickPin" maxlength="6" placeholder="Masukkan 6 Digit PIN..." required
                            class="w-full px-3.5 py-2.5 text-xs rounded-xl bg-slate-50 border border-slate-300 focus:bg-white focus:border-[#D47D8C] focus:ring-2 focus:ring-rose-200 outline-none transition font-medium">
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#D47D8C] hover:bg-[#C36979] text-white font-black text-xs shadow-md transition active:scale-98">
                        Masuk Layanan Mandiri
                    </button>
                    <div class="text-center pt-1">
                        <a href="javascript:void(0)" onclick="alert('Untuk mendapatkan PIN Layanan Mandiri, silakan hubungi Kantor Operator Desa ' + getActiveDesaData().name + ' dengan membawa KTP dan KK asli.')" class="text-[11px] font-semibold text-[#A84A5C] hover:text-[#8A3144] underline">
                            Belum punya PIN / Lupa PIN?
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- WIDGET 2: WILAYAH KALURAHAN / PETA DESA (PERSIS GAMBAR 3 & 4) -->
        <div class="bg-white rounded-3xl shadow-md border border-slate-200/90 overflow-hidden">
            <div class="bg-[#D47D8C] text-white px-5 py-3.5 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="text-base">📍</span>
                    <h3 class="text-sm font-black tracking-tight">Wilayah ${d.name}</h3>
                </div>
                <span class="text-[10px] font-bold bg-white/20 px-2 py-0.5 rounded-full text-rose-100">BPS Kolut</span>
            </div>
            <div class="p-5 space-y-3">
                <div class="relative rounded-2xl overflow-hidden border border-slate-200 aspect-video bg-slate-900 group">
                    <img src="/images/desa/${d.key}.jpg" alt="Peta ${d.name}" class="w-full h-full object-cover opacity-80 group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent flex flex-col justify-end p-3 text-white">
                        <span class="text-[11px] font-extrabold truncate">${d.name}, Kec. ${d.kecamatan}</span>
                        <span class="text-[9.5px] text-slate-300">Luas: ${d.profil.luasWilayah} • ${d.profil.jumlahDusun}</span>
                    </div>
                    <!-- Zoom Button Mockup -->
                    <div class="absolute top-2 left-2 flex flex-col gap-1 bg-white/90 backdrop-blur-xs rounded-lg shadow-sm border border-slate-200 p-0.5 text-slate-800 font-bold text-xs">
                        <button type="button" class="w-5 h-5 flex items-center justify-center hover:bg-slate-100 rounded">+</button>
                        <button type="button" class="w-5 h-5 flex items-center justify-center hover:bg-slate-100 rounded">-</button>
                    </div>
                </div>
                <div class="text-[11px] text-slate-600 flex justify-between pt-1">
                    <span>Koordinat Pusat:</span>
                    <span class="font-mono font-bold text-slate-800">-3.2458°, 121.0542°</span>
                </div>
                <button type="button" onclick="selectVillageSubmenu('profil', 'profil-peta', event)" class="w-full py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition text-center">
                    Buka Peta Wilayah &amp; Batas Dusun →
                </button>
            </div>
        </div>

        <!-- WIDGET 3: AGENDA DESA (PERSIS GAMBAR 2) -->
        <div class="bg-white rounded-3xl shadow-md border border-slate-200/90 overflow-hidden">
            <div class="bg-[#D47D8C] text-white px-5 py-3.5 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="text-base">📅</span>
                    <h3 class="text-sm font-black tracking-tight">Agenda</h3>
                </div>
                <span class="text-[10px] font-bold bg-white/20 px-2 py-0.5 rounded-full text-rose-100">Tahun 2026</span>
            </div>
            
            <!-- Tabs Baru / Lama -->
            <div class="flex border-b border-slate-200 bg-slate-50 text-xs font-bold">
                <button type="button" id="tabAgendaBaru" onclick="switchAgendaTab('baru')" class="flex-1 py-2.5 text-center text-[#A84A5C] border-b-2 border-[#D47D8C] bg-white">
                    Baru
                </button>
                <button type="button" id="tabAgendaLama" onclick="switchAgendaTab('lama')" class="flex-1 py-2.5 text-center text-slate-500 hover:text-slate-800">
                    Lama
                </button>
            </div>

            <div id="agendaContentList" class="p-5 space-y-3.5 max-h-[360px] overflow-y-auto text-xs">
                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1">
                    <div class="flex items-center gap-1.5 text-[#A84A5C] font-extrabold">
                        <i class="bi bi-calendar-event"></i>
                        <span>30 Oktober 2026</span>
                    </div>
                    <div class="font-bold text-slate-900 leading-snug">Kunjungan Peserta Pelatihan Balai Pemerintah Desa</div>
                    <div class="text-[11px] text-slate-500">Waktu: 09:00 WITA • Lokasi: Balai Pertemuan Desa</div>
                </div>

                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1">
                    <div class="flex items-center gap-1.5 text-[#A84A5C] font-extrabold">
                        <i class="bi bi-calendar-event"></i>
                        <span>15 November 2026</span>
                    </div>
                    <div class="font-bold text-slate-900 leading-snug">Sosialisasi Pembinaan Statistik Sektoral BPS DESCAN</div>
                    <div class="text-[11px] text-slate-500">Waktu: 08:30 WITA • Lokasi: Kantor Desa ${d.name}</div>
                </div>

                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1">
                    <div class="flex items-center gap-1.5 text-[#A84A5C] font-extrabold">
                        <i class="bi bi-calendar-event"></i>
                        <span>22 Desember 2026</span>
                    </div>
                    <div class="font-bold text-slate-900 leading-snug">Musyawarah Perencanaan Pembangunan Desa (Musrenbangdes)</div>
                    <div class="text-[11px] text-slate-500">Waktu: 10:00 WITA • Lokasi: Aula Serbaguna</div>
                </div>
            </div>
        </div>

        <!-- WIDGET 4: STATISTIK RINGKAS DESA BINAAN (AUTHENTIC DESCAN DATA) -->
        <div class="bg-white rounded-3xl shadow-md border border-slate-200/90 overflow-hidden">
            <div class="bg-[#D47D8C] text-white px-5 py-3.5 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="text-base">📊</span>
                    <h3 class="text-sm font-black tracking-tight">Statistik Ringkas ${d.name}</h3>
                </div>
                <span class="text-[10px] font-bold bg-white/20 px-2 py-0.5 rounded-full text-rose-100">BPS 2026</span>
            </div>
            <div class="p-5 space-y-3">
                <div class="grid grid-cols-2 gap-2.5 text-center">
                    <div class="p-3 rounded-2xl bg-[#fdf2f8]/70 border border-rose-100">
                        <span class="text-[10px] text-slate-500 font-bold uppercase">Penduduk</span>
                        <div class="text-lg font-black text-slate-900 mt-0.5">${d.stats.penduduk.toLocaleString('id-ID')}</div>
                        <span class="text-[9.5px] text-[#A84A5C] font-semibold">Jiwa</span>
                    </div>
                    <div class="p-3 rounded-2xl bg-[#fdf2f8]/70 border border-rose-100">
                        <span class="text-[10px] text-slate-500 font-bold uppercase">Kepala Keluarga</span>
                        <div class="text-lg font-black text-slate-900 mt-0.5">${d.stats.kk.toLocaleString('id-ID')}</div>
                        <span class="text-[9.5px] text-[#A84A5C] font-semibold">KK</span>
                    </div>
                    <div class="p-3 rounded-2xl bg-amber-50/70 border border-amber-100">
                        <span class="text-[10px] text-slate-500 font-bold uppercase">Kemiskinan</span>
                        <div class="text-lg font-black text-amber-700 mt-0.5">${d.stats.kemiskinan}</div>
                        <span class="text-[9.5px] text-slate-500">Rendah</span>
                    </div>
                    <div class="p-3 rounded-2xl bg-blue-50/70 border border-blue-100">
                        <span class="text-[10px] text-slate-500 font-bold uppercase">Stunting</span>
                        <div class="text-lg font-black text-blue-700 mt-0.5">${d.stats.stunting}</div>
                        <span class="text-[9.5px] text-slate-500">Balita</span>
                    </div>
                </div>
                <button type="button" onclick="selectVillageSubmenu('profil', 'profil-demografi', event)" class="w-full py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition text-center mt-2">
                    Lihat Piramida Penduduk &amp; Demografi →
                </button>
            </div>
        </div>
    `;
}

// ==============================================================
// 6. SUBMENU ROUTER & CONTENT ENGINE (13 MENU LENGKAP & INTERAKTIF)
// ==============================================================
function selectVillageSubmenu(menuKey, subKey, event) {
    if (event) {
        if (typeof event.preventDefault === 'function') event.preventDefault();
        if (typeof event.stopPropagation === 'function') event.stopPropagation();
    }
    closeAllVillageDropdowns();

    currentPortalActiveMenu = menuKey;
    currentPortalActiveSub = subKey || menuKey;

    if (typeof document === 'undefined') return;

    // Switch view containers: ensure view-portal-desa is visible and others hidden
    document.querySelectorAll('.menu-view-container').forEach(el => {
        el.classList.add('hidden');
    });
    const portalView = document.getElementById('view-portal-desa');
    if (portalView) {
        portalView.classList.remove('hidden');
    }

    // Keep top navigation tabs & sidebar buttons synced with beranda
    document.querySelectorAll('.nav-tab').forEach(el => el.classList.remove('active'));
    const dBtn = document.getElementById('nav-beranda') || document.getElementById('nav-portal');
    if (dBtn) dBtn.classList.add('active');

    // Update navbar active buttons
    document.querySelectorAll('.vnav-btn').forEach(el => {
        el.classList.remove('bg-[#C36979]', 'text-amber-300', 'border-b-2', 'border-amber-400');
    });
    const activeNavBtn = document.getElementById('vmenu-' + menuKey);
    if (activeNavBtn) {
        activeNavBtn.classList.add('bg-[#C36979]', 'text-amber-300', 'border-b-2', 'border-amber-400');
    }

    // If main layout has not been rendered yet, initialize it
    const contentEl = document.getElementById('desaWebContent');
    if (!contentEl) {
        renderVillageMainLayout(currentPortalDesaKey, menuKey, currentPortalActiveSub);
    } else {
        renderVillageSubmenu(menuKey, currentPortalActiveSub);
    }

    // Smooth scroll to top of content
    if (typeof window !== 'undefined' && typeof window.scrollTo === 'function') {
        const headerWrapper = document.getElementById('desaTopHeaderWrapper');
        const scrollTarget = headerWrapper ? headerWrapper.offsetTop + 110 : 120;
        window.scrollTo({ top: scrollTarget, behavior: 'smooth' });
    }
}

function renderVillageSubmenu(menuKey, subKey) {

    if (typeof document === 'undefined') return;
    const contentEl = document.getElementById('desaWebContent');
    if (!contentEl) return;
    const d = getActiveDesaData();

    // -------------------------------------------------------------
    // 1. BERANDA DESA
    // -------------------------------------------------------------
    if (menuKey === 'beranda') {
        contentEl.innerHTML = `
            <!-- Hero Banner Selamat Datang Desa -->
            <div class="relative rounded-3xl overflow-hidden shadow-xl border border-slate-200 bg-slate-900 text-white min-h-[300px] sm:min-h-[340px] flex items-end">
                <img src="/images/desa/${d.key}.jpg" alt="${d.name}" class="absolute inset-0 w-full h-full object-cover opacity-60">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/60 to-transparent"></div>
                <div class="relative z-10 p-5 sm:p-8 space-y-3 max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-[#fdf2f8]0 text-white shadow-md">
                        <i class="bi bi-bank2 text-rose-200"></i> <span>Website Resmi Pemerintahan</span>
                    </span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black leading-tight drop-shadow-md">
                        Selamat Datang di ${d.name}
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-200 leading-relaxed drop-shadow line-clamp-3">
                        "${d.kades.sambutan}"
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <button type="button" onclick="selectVillageSubmenu('pelayanan', 'pelayanan-sku', event)" class="px-4 py-2.5 rounded-xl bg-[#D47D8C] hover:bg-[#D47D8C] text-white text-xs font-black transition shadow-lg flex items-center gap-2">
                            <i class="bi bi-pencil-square text-rose-200"></i> <span>Ajukan Surat Mandiri</span>
                        </button>
                        <button type="button" onclick="selectVillageSubmenu('profil', 'profil-umum', event)" class="px-4 py-2.5 rounded-xl bg-white/20 hover:bg-white/30 backdrop-blur-md text-white text-xs font-bold transition flex items-center gap-2 border border-white/20">
                            <i class="bi bi-info-circle-fill text-rose-200"></i> <span>Profil Lengkap</span>
                        </button>
                        <button type="button" onclick="selectVillageSubmenu('apbdes', 'apbdes-infografis', event)" class="px-4 py-2.5 rounded-xl bg-amber-500/90 hover:bg-amber-500 text-slate-900 text-xs font-black transition flex items-center gap-2">
                            <i class="bi bi-bar-chart-line-fill text-rose-200"></i> <span>Transparansi APBDes</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Sambutan Resmi Kepala Desa / Lurah -->
            <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-md border border-slate-200/90 flex flex-col sm:flex-row items-center sm:items-start gap-6">
                <div class="w-28 sm:w-36 h-36 sm:h-44 rounded-2xl overflow-hidden shrink-0 shadow-md border-2 border-[#D47D8C] bg-slate-100">
                    <img src="${d.kades.foto}" alt="${d.kades.nama}" class="w-full h-full object-cover">
                </div>
                <div class="space-y-3 text-center sm:text-left flex-1">
                    <div>
                        <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider bg-[#fdf2f8] px-2 py-0.5 rounded-md border border-[#fbcfe8]">
                            Sambutan Resmi ${d.kades.title}
                        </span>
                        <h3 class="text-lg sm:text-xl font-black text-slate-900 mt-1">${d.kades.nama}</h3>
                        <p class="text-xs text-slate-500 font-semibold">${d.kades.title} ${d.name} • Periode ${d.kades.periode}</p>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed italic">
                        "${d.kades.sambutan}"
                    </p>
                    <div class="flex items-center justify-center sm:justify-start gap-3 pt-1">
                        <button type="button" onclick="selectVillageSubmenu('pemerintahan', 'pem-kades', event)" class="text-xs font-bold text-[#A84A5C] hover:text-[#8A3144] flex items-center gap-1">
                            <span>Biodata Lengkap</span> <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>

            
            <!-- Data Grafik Kependudukan & Publikasi Desa (2 Bar: Bar Graph & Pie Graph - Sesuai Gambar 1 & Gambar 3) -->
            <div id="portalSectionDataGrafikDesa" class="space-y-6 pt-2">
                
                <!-- BANNER DATA PUBLIKASI DESA & STATISTIK PENDUDUK (GAMBAR 3) -->
                <div class="bg-gradient-to-r from-slate-900 via-[#8A3144] to-slate-900 rounded-3xl p-4 sm:p-6 text-white shadow-xl border border-[#E8A2AF]/30 relative overflow-hidden">
                    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#be185d_1px,transparent_1px)] [background-size:16px_16px] pointer-events-none"></div>
                    
                    <div class="flex items-center justify-between pb-4 border-b border-white/10 relative z-10">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-full p-0.5 bg-white shadow-md flex items-center justify-center shrink-0">
                                <div class="w-full h-full rounded-full grid grid-cols-2 grid-rows-2 overflow-hidden">
                                    <div class="bg-amber-400 flex items-center justify-center text-[9px] text-slate-900 font-black"><i class="bi bi-lightbulb-fill"></i></div>
                                    <div class="bg-fuchsia-600 flex items-center justify-center text-[9px] text-white font-black"><i class="bi bi-bullseye"></i></div>
                                    <div class="bg-rose-500 flex items-center justify-center text-[9px] text-white font-black"><i class="bi bi-file-earmark-text-fill"></i></div>
                                    <div class="bg-sky-500 flex items-center justify-center text-[9px] text-white font-black"><i class="bi bi-graph-up"></i></div>
                                </div>
                            </div>
                            <div>
                                <span class="text-[10px] font-black uppercase text-rose-200 tracking-wider">PORTAL SATU DATA BPS KOLAKA UTARA</span>
                                <h3 class="text-base sm:text-xl font-black uppercase tracking-wider text-white">DATA PUBLIKASI &amp; STATISTIK PENDUDUK</h3>
                            </div>
                        </div>

                        <div class="hidden sm:flex items-center gap-2">
                            <span id="portalBannerActiveDesaPill" class="px-3 py-1 rounded-full text-xs font-black bg-[#fdf2f8]0/20 text-rose-200 border border-[#f472b6]/30">
                                ${d.name.toUpperCase()} (KEC. ${d.kecamatan.toUpperCase()})
                            </span>
                            <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-emerald-500 to-teal-300 text-slate-950 flex items-center justify-center text-lg shadow-lg">
                                <i class="bi bi-bar-chart-steps"></i>
                            </div>
                        </div>
                    </div>

                    <!-- 8 Pill Buttons (Persis Gambar 3) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3 pt-4 relative z-10">
                        <button type="button" onclick="selectDesaChartCategory('dusun')" id="portalBtnPill-dusun" class="btn-pub-pill group">
                            <span class="pub-pill-dot"></span>
                            <span class="truncate">JUMLAH PENDUDUK MENURUT DUSUN</span>
                        </button>
                        <button type="button" onclick="selectDesaChartCategory('umur-rentang')" id="portalBtnPill-umur-rentang" class="btn-pub-pill group">
                            <span class="pub-pill-dot"></span>
                            <span class="truncate">JUMLAH PENDUDUK MENURUT UMUR (RENTANG)</span>
                        </button>
                        <button type="button" onclick="selectDesaChartCategory('pendidikan')" id="portalBtnPill-pendidikan" class="btn-pub-pill group">
                            <span class="pub-pill-dot"></span>
                            <span class="truncate">JUMLAH PENDUDUK MENURUT PENDIDIKAN (KK)</span>
                        </button>
                        <button type="button" onclick="selectDesaChartCategory('umur-kategori')" id="portalBtnPill-umur-kategori" class="btn-pub-pill active group">
                            <span class="pub-pill-dot"></span>
                            <span class="truncate">JUMLAH PENDUDUK MENURUT UMUR (KATEGORI)</span>
                        </button>
                        <button type="button" onclick="selectDesaChartCategory('pekerjaan')" id="portalBtnPill-pekerjaan" class="btn-pub-pill group">
                            <span class="pub-pill-dot"></span>
                            <span class="truncate">JUMLAH PENDUDUK MENURUT PEKERJAAN</span>
                        </button>
                        <button type="button" onclick="selectDesaChartCategory('status-perkawinan')" id="portalBtnPill-status-perkawinan" class="btn-pub-pill group">
                            <span class="pub-pill-dot"></span>
                            <span class="truncate">JUMLAH PENDUDUK MENURUT STATUS PERKAWINAN</span>
                        </button>
                        <button type="button" onclick="selectDesaChartCategory('agama')" id="portalBtnPill-agama" class="btn-pub-pill group">
                            <span class="pub-pill-dot"></span>
                            <span class="truncate">JUMLAH PENDUDUK MENURUT AGAMA</span>
                        </button>
                        <button type="button" onclick="selectDesaChartCategory('jenis-kelamin')" id="portalBtnPill-jenis-kelamin" class="btn-pub-pill group">
                            <span class="pub-pill-dot"></span>
                            <span class="truncate">JUMLAH PENDUDUK MENURUT JENIS KELAMIN</span>
                        </button>
                    </div>
                </div>

                <!-- CARD UTAMA STATISTIK: SIDEBAR KATEGORI (KIRI) + KANVAS GRAFIK (KANAN) (GAMBAR 1) -->
                <div class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-xl space-y-6">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        
                        <!-- KOLOM KIRI: MENU KATEGORI STATISTIK (PERSIS GAMBAR 1) -->
                        <div class="lg:col-span-4 xl:col-span-3 space-y-3 border-b lg:border-b-0 lg:border-r border-slate-200 pb-5 lg:pb-0 lg:pr-5">
                            <div class="space-y-1">
                                <div class="flex items-center justify-between text-xs font-black text-slate-800 uppercase tracking-wider py-1.5 px-2">
                                    <span class="flex items-center gap-1.5 text-[#A84A5C]">
                                        <i class="bi bi-people-fill text-sm"></i>
                                        <span>Statistik Penduduk</span>
                                    </span>
                                    <i class="bi bi-chevron-down text-slate-400 text-[10px]"></i>
                                </div>
                                <div class="space-y-1 pl-1">
                                    <button type="button" onclick="selectDesaChartCategory('umur-rentang')" id="portalCatBtn-umur-rentang" class="chart-cat-item">
                                        <span>Umur (Rentang)</span>
                                    </button>
                                    <button type="button" onclick="selectDesaChartCategory('umur-kategori')" id="portalCatBtn-umur-kategori" class="chart-cat-item active">
                                        <span>Umur (Kategori)</span>
                                    </button>
                                    <button type="button" onclick="selectDesaChartCategory('pendidikan')" id="portalCatBtn-pendidikan" class="chart-cat-item">
                                        <span>Pendidikan Dalam KK</span>
                                    </button>
                                    <button type="button" onclick="selectDesaChartCategory('pekerjaan')" id="portalCatBtn-pekerjaan" class="chart-cat-item">
                                        <span>Pekerjaan</span>
                                    </button>
                                    <button type="button" onclick="selectDesaChartCategory('status-perkawinan')" id="portalCatBtn-status-perkawinan" class="chart-cat-item">
                                        <span>Status Perkawinan</span>
                                    </button>
                                    <button type="button" onclick="selectDesaChartCategory('agama')" id="portalCatBtn-agama" class="chart-cat-item">
                                        <span>Agama</span>
                                    </button>
                                    <button type="button" onclick="selectDesaChartCategory('jenis-kelamin')" id="portalCatBtn-jenis-kelamin" class="chart-cat-item">
                                        <span>Jenis Kelamin</span>
                                    </button>
                                    <button type="button" onclick="selectDesaChartCategory('golongan-darah')" id="portalCatBtn-golongan-darah" class="chart-cat-item">
                                        <span>Golongan Darah</span>
                                    </button>
                                </div>
                            </div>

                            <div class="space-y-1 pt-2 border-t border-slate-100">
                                <div class="flex items-center justify-between text-xs font-black text-slate-800 uppercase tracking-wider py-1.5 px-2">
                                    <span class="flex items-center gap-1.5 text-slate-700">
                                        <i class="bi bi-house-door-fill text-sm text-[#A84A5C]"></i>
                                        <span>Statistik Wilayah &amp; Dusun</span>
                                    </span>
                                    <i class="bi bi-chevron-down text-slate-400 text-[10px]"></i>
                                </div>
                                <div class="space-y-1 pl-1">
                                    <button type="button" onclick="selectDesaChartCategory('dusun')" id="portalCatBtn-dusun" class="chart-cat-item">
                                        <span>Sebaran Dusun / Wilayah</span>
                                    </button>
                                </div>
                            </div>

                            <div class="space-y-1 pt-2 border-t border-slate-100">
                                <div class="flex items-center justify-between text-xs font-black text-slate-800 uppercase tracking-wider py-1.5 px-2">
                                    <span class="flex items-center gap-1.5 text-slate-700">
                                        <i class="bi bi-gift-fill text-sm text-amber-600"></i>
                                        <span>Statistik Bantuan Sosial</span>
                                    </span>
                                    <i class="bi bi-chevron-down text-slate-400 text-[10px]"></i>
                                </div>
                                <div class="space-y-1 pl-1">
                                    <button type="button" onclick="selectDesaChartCategory('bantuan-sosial')" id="portalCatBtn-bantuan-sosial" class="chart-cat-item">
                                        <span>Penerima Bantuan Pemerintah</span>
                                    </button>
                                </div>
                            </div>

                            <div class="space-y-1 pt-2 border-t border-slate-100">
                                <div class="flex items-center justify-between text-xs font-black text-slate-800 uppercase tracking-wider py-1.5 px-2">
                                    <span class="flex items-center gap-1.5 text-slate-700">
                                        <i class="bi bi-tree-fill text-sm text-[#A84A5C]"></i>
                                        <span>Sektor Basis &amp; Komoditas</span>
                                    </span>
                                    <i class="bi bi-chevron-down text-slate-400 text-[10px]"></i>
                                </div>
                                <div class="space-y-1 pl-1">
                                    <button type="button" onclick="selectDesaChartCategory('komoditas')" id="portalCatBtn-komoditas" class="chart-cat-item">
                                        <span>Komoditas Unggulan &amp; IKM</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- KOLOM KANAN: AREA GRAFIK DENGAN 2 TOMBOL BAR GRAPH & PIE GRAPH (PERSIS GAMBAR 1) -->
                        <div class="lg:col-span-8 xl:col-span-9 space-y-4">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <h3 id="portalDesaChartMainTitle" class="text-lg sm:text-2xl font-black text-slate-900 tracking-tight">
                                        Demografi Berdasar Umur (Kategori)
                                    </h3>
                                    <p id="portalDesaChartSubTitle" class="text-xs sm:text-sm font-semibold text-slate-500 mt-0.5">
                                        Grafik Umur (Kategori) — <span id="portalDesaChartActiveVillageName" class="text-[#A84A5C] font-extrabold">${d.name}</span> (<span id="portalDesaChartTotalJiwaBadge">${d.stats.penduduk}</span> Jiwa / <span id="portalDesaChartTotalKkBadge">${d.stats.kk}</span> KK)
                                    </p>
                                </div>

                                <!-- 2 TOMBOL GRAPH: BAR GRAPH & PIE GRAPH (PERSIS GAMBAR 1) -->
                                <div class="inline-flex items-center gap-2 p-1 bg-slate-100 rounded-2xl border border-slate-200 self-start sm:self-auto shrink-0 shadow-inner">
                                    <button type="button" id="portalBtnToggleBarGraph" onclick="switchDesaChartType('bar')" class="px-4 py-2 rounded-xl text-xs font-black transition-all flex items-center gap-1.5 border border-[#D47D8C] bg-[#D47D8C] text-white shadow-md cursor-pointer">
                                        <i class="bi bi-bar-chart-fill"></i>
                                        <span>Bar Graph</span>
                                    </button>
                                    <button type="button" id="portalBtnTogglePieGraph" onclick="switchDesaChartType('pie')" class="px-4 py-2 rounded-xl text-xs font-black transition-all flex items-center gap-1.5 border border-transparent bg-transparent text-slate-600 hover:text-[#A84A5C] hover:bg-white cursor-pointer">
                                        <i class="bi bi-pie-chart-fill"></i>
                                        <span>Pie Graph</span>
                                    </button>
                                </div>
                            </div>

                            <div class="border-b border-dashed border-slate-200"></div>

                            <div class="relative w-full h-[340px] sm:h-[400px] bg-slate-50/50 rounded-2xl p-2 sm:p-4 border border-slate-100">
                                <canvas id="portalDesaGraphicCanvas"></canvas>
                            </div>

                            <div class="space-y-2 pt-2">
                                <div class="flex items-center justify-between text-xs font-bold text-slate-500">
                                    <span>Rincian Sebaran Data Terverifikasi:</span>
                                    <span class="text-[#A84A5C] font-bold"><i class="bi bi-patch-check-fill text-xs mr-1"></i>Regsosek &amp; PODES 2026</span>
                                </div>
                                <div id="portalDesaChartSummaryChips" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2.5">
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>


            <!-- Berita & Kabar Terkini Desa -->
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-black uppercase text-slate-400">Informasi Publik</span>
                        <h3 class="text-lg font-black text-slate-900">Kabar & Berita ${d.name}</h3>
                    </div>
                    <span class="text-xs text-slate-400 font-medium">Terverifikasi BPS Kolaka Utara</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    ${d.berita.map(b => `
                        <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-slate-200 flex flex-col hover:shadow-md transition">
                            <div class="h-32 bg-slate-100 relative overflow-hidden">
                                <img src="${b.foto}" alt="${b.judul}" class="w-full h-full object-cover">
                                <span class="absolute top-2 left-2 bg-[#D47D8C] text-white text-[9.5px] font-bold px-2 py-0.5 rounded-md shadow">
                                    ${b.kategori}
                                </span>
                            </div>
                            <div class="p-4 flex flex-col flex-1 justify-between space-y-2">
                                <div>
                                    <span class="text-[10px] text-slate-400 font-medium">${b.tanggal}</span>
                                    <h4 class="text-xs font-black text-slate-900 leading-snug line-clamp-2 mt-0.5">${b.judul}</h4>
                                    <p class="text-[11px] text-slate-500 line-clamp-2 mt-1 leading-relaxed">${b.ringkasan}</p>
                                </div>
                                <button type="button" onclick="previewVillageDoc('${b.judul}', 'BERITA-2026', '2026', '${b.ringkasan}')" class="text-xs font-bold text-[#A84A5C] hover:text-[#8A3144] flex items-center gap-1 pt-2">
                                    <span>Baca Berita</span> <i class="bi bi-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    `).join('')}
                </div>
            </div>

            <!-- Potensi Unggulan 3 Kartu -->
            <div class="space-y-4 pt-2">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-black uppercase text-slate-400">Pemberdayaan Ekonomi</span>
                        <h3 class="text-lg font-black text-slate-900">Potensi Komoditas & Wisata</h3>
                    </div>
                    <button type="button" onclick="selectVillageSubmenu('wisata', 'wisata-semua', event)" class="text-xs font-bold text-[#A84A5C] hover:text-[#8A3144]">
                        Lihat Semua →
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    ${d.wisataPotensi.items.map((it, idx) => `
                        <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-slate-200 p-4 space-y-2.5 flex flex-col justify-between">
                            <div>
                                <div class="w-10 h-10 rounded-xl bg-[#fdf2f8] text-[#A84A5C] font-bold flex items-center justify-center text-xl mb-2">
                                    ${it.icon}
                                </div>
                                <h4 class="text-xs font-black text-slate-900 leading-snug">${it.judul}</h4>
                                <p class="text-[11px] text-slate-500 leading-relaxed mt-1 line-clamp-3">${it.deskripsi}</p>
                            </div>
                            <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-[10px] font-extrabold text-[#A84A5C] bg-[#fdf2f8] px-2 py-0.5 rounded">${it.kapasitas}</span>
                                <button type="button" onclick="selectVillageSubmenu('wisata', 'wisata-item-${idx}', event)" class="text-xs font-bold text-slate-700 hover:text-[#A84A5C]">
                                    Detail →
                                </button>
                            </div>
                        </div>
                    `).join('')}
                </div>
            </div>
        `;
        return;
    }

    // -------------------------------------------------------------
    // 2. PROFIL DESA (profil-umum, profil-peta, profil-demografi, profil-sejarah)
    // -------------------------------------------------------------
    if (menuKey === 'profil') {
        if (subKey === 'profil-peta') {
            contentEl.innerHTML = `
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Pemetaan Wilayah</span>
                            <h2 class="text-xl sm:text-2xl font-black text-slate-900">Peta Wilayah & Batas Dusun ${d.name}</h2>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#fce7f3] text-[#A84A5C]">GIS BPS 2026</span>
                    </div>

                    <div class="rounded-2xl overflow-hidden border border-slate-200 bg-slate-900 relative shadow-inner aspect-video flex items-center justify-center text-white">
                        <img src="/images/desa/${d.key}.jpg" alt="Peta ${d.name}" class="w-full h-full object-cover opacity-60">
                        <div class="absolute inset-0 bg-slate-950/40 flex flex-col items-center justify-center p-6 text-center space-y-3">
                            <span class="text-3xl">🗺️</span>
                            <h3 class="text-base sm:text-lg font-black">Peta Tematik & Batas Administrasi ${d.name}</h3>
                            <p class="text-xs text-slate-200 max-w-md">Kecamatan ${d.kecamatan}, Kabupaten Kolaka Utara, Provinsi Sulawesi Tenggara</p>
                            <div class="p-3 bg-white/20 backdrop-blur-md rounded-xl text-xs font-mono font-bold">
                                Koordinat Balai Desa: -3.2458° S, 121.0542° E
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                            <span class="font-black text-slate-900 block text-xs">Batas-Batas Wilayah Administratif:</span>
                            <ul class="space-y-1 text-slate-600">
                                <li>• <b>Sebelah Utara:</b> ${d.profil.batasUtara}</li>
                                <li>• <b>Sebelah Timur:</b> ${d.profil.batasTimur}</li>
                                <li>• <b>Sebelah Selatan:</b> ${d.profil.batasSelatan}</li>
                                <li>• <b>Sebelah Barat:</b> ${d.profil.batasBarat}</li>
                            </ul>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                            <span class="font-black text-slate-900 block text-xs">Informasi Geospasial & Topografi:</span>
                            <ul class="space-y-1 text-slate-600">
                                <li>• <b>Topografi:</b> ${d.profil.topografi}</li>
                                <li>• <b>Luas Total Wilayah:</b> ${d.profil.luasWilayah}</li>
                                <li>• <b>Pembagian Dusun:</b> ${d.profil.jumlahDusun}</li>
                                <li>• <b>Jarak ke Ibukota Kab (Lasusua):</b> ± 18 - 25 Km</li>
                            </ul>
                        </div>
                    </div>
                </div>
            `;
            return;
        }

        if (subKey === 'profil-demografi') {
            contentEl.innerHTML = `
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Demografi Presisi</span>
                            <h2 class="text-xl sm:text-2xl font-black text-slate-900">Demografi & Struktur Penduduk ${d.name}</h2>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#fce7f3] text-[#A84A5C]">Regsosek 2026</span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="p-4 rounded-2xl bg-[#fdf2f8] border border-rose-100 text-center">
                            <span class="text-[10px] font-bold text-[#A84A5C] uppercase">Total Penduduk</span>
                            <div class="text-xl font-black text-slate-900 mt-1">${d.stats.penduduk.toLocaleString('id-ID')}</div>
                            <span class="text-[10px] text-slate-500">Jiwa</span>
                        </div>
                        <div class="p-4 rounded-2xl bg-[#fdf2f8] border border-rose-100 text-center">
                            <span class="text-[10px] font-bold text-[#A84A5C] uppercase">Jumlah KK</span>
                            <div class="text-xl font-black text-slate-900 mt-1">${d.stats.kk.toLocaleString('id-ID')}</div>
                            <span class="text-[10px] text-slate-500">Kepala Keluarga</span>
                        </div>
                        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-100 text-center">
                            <span class="text-[10px] font-bold text-amber-800 uppercase">Kemiskinan</span>
                            <div class="text-xl font-black text-amber-700 mt-1">${d.stats.kemiskinan}</div>
                            <span class="text-[10px] text-slate-500">Kategori Rendah</span>
                        </div>
                        <div class="p-4 rounded-2xl bg-blue-50 border border-blue-100 text-center">
                            <span class="text-[10px] font-bold text-blue-800 uppercase">Kasus Stunting</span>
                            <div class="text-xl font-black text-blue-700 mt-1">${d.stats.stunting}</div>
                            <span class="text-[10px] text-slate-500">Balita Terbina</span>
                        </div>
                    </div>

                    <!-- Piramida Penduduk Berdasarkan Jenis Kelamin -->
                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">
                        <div class="flex items-center justify-between">
                            <h4 class="text-xs font-black text-slate-800 uppercase tracking-wider">Distribusi Kelompok Umur & Gender</h4>
                            <div class="flex items-center gap-3 text-xs">
                                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-blue-600 inline-block"></span> Laki-laki</span>
                                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-pink-500 inline-block"></span> Perempuan</span>
                            </div>
                        </div>
                        <div class="space-y-2 text-xs">
                            <div class="flex items-center justify-between py-1 border-b border-slate-200">
                                <span class="text-slate-600">Usia 0 - 14 Tahun (Anak-anak):</span>
                                <span class="font-bold text-slate-900">24.5% (Tercukupi Fasilitas PAUD/SD)</span>
                            </div>
                            <div class="flex items-center justify-between py-1 border-b border-slate-200">
                                <span class="text-slate-600">Usia 15 - 64 Tahun (Usia Produktif):</span>
                                <span class="font-bold text-[#A84A5C]">68.2% (Bonus Demografi Petani/Nelayan Muda)</span>
                            </div>
                            <div class="flex items-center justify-between py-1">
                                <span class="text-slate-600">Usia 65+ Tahun (Lanjut Usia):</span>
                                <span class="font-bold text-slate-900">7.3% (Layanan Posyandu Lansia Rutin)</span>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            return;
        }

        if (subKey === 'profil-sejarah') {
            contentEl.innerHTML = `
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Historiografi</span>
                            <h2 class="text-xl sm:text-2xl font-black text-slate-900">Sejarah & Asal Usul ${d.name}</h2>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#fce7f3] text-[#A84A5C]">Arsip Desa</span>
                    </div>

                    <div class="prose prose-sm text-slate-600 leading-relaxed space-y-4">
                        <p>
                            ${d.name} memiliki akar historis yang kuat dalam peradaban pesisir dan agraris Kabupaten Kolaka Utara. Terletak di kawasan geografis yang subur, desa ini mulanya dihuni oleh para perintis perkebunan yang mengolah kekayaan alam lokal secara turun-temurun dengan menjunjung tinggi falsafah gotong royong dan kesetiaan pada tanah leluhur.
                        </p>
                        <p>
                            Nama <b>${d.name}</b> diambil dari perpaduan makna kearifan lokal yang melambangkan keteguhan masyarakat dalam menjaga harmoni sumber daya alam, kerukunan warga, dan keterbukaan terhadap kemajuan zaman.
                        </p>
                        <div class="p-4 rounded-2xl bg-[#fdf2f8] border border-rose-100 text-xs">
                            <span class="font-black text-[#8A3144] block mb-1">Motto Pembangunan:</span>
                            <p class="italic text-[#A84A5C] font-semibold">"${d.motto}"</p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <h4 class="text-xs font-black uppercase text-slate-900 tracking-wider mb-3">Daftar Kepemimpinan ${d.name}:</h4>
                        <div class="space-y-2 text-xs">
                            <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-200">
                                <div><b>${d.kades.nama}</b> (${d.kades.title})</div>
                                <span class="text-[#A84A5C] font-bold bg-[#fce7f3] px-2 py-0.5 rounded">${d.kades.periode} (Menjabat)</span>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            return;
        }

        // DEFAULT PROFIL UMUM (PERSIS GAMBAR REFERENSI 2 & 3: SENDANGSARI STYLE)
        contentEl.innerHTML = `
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                
                <!-- Breadcrumbs & Meta Tag -->
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3 text-xs">
                    <div class="flex items-center gap-1.5 text-slate-500 font-medium">
                        <a href="javascript:void(0)" onclick="selectVillageSubmenu('beranda', 'beranda', event)" class="hover:text-[#A84A5C]">Beranda</a>
                        <span>/</span>
                        <span class="text-slate-400">Profil</span>
                        <span>/</span>
                        <span class="text-[#A84A5C] font-bold">Profil Desa ${d.name}</span>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-rose-50 text-[#A84A5C] border border-rose-200">
                        Terverifikasi BPS Kolaka Utara
                    </span>
                </div>

                <!-- Judul Artikel & Baris Meta Informasi -->
                <div>
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight leading-tight">
                        Profil Desa ${d.name}
                    </h1>
                    <div class="flex flex-wrap items-center gap-3 sm:gap-4 text-xs text-slate-500 mt-2 font-medium">
                        <span class="flex items-center gap-1.5">
                            <i class="bi bi-calendar3 text-[#A84A5C]"></i>
                            <span>24 Januari 2026</span>
                        </span>
                        <span class="flex items-center gap-1.5">
                            <i class="bi bi-person-fill text-[#A84A5C]"></i>
                            <span>Operator BPS DESCAN &amp; Pemdes</span>
                        </span>
                        <span class="flex items-center gap-1.5">
                            <i class="bi bi-eye text-[#A84A5C]"></i>
                            <span>Dibaca 1.420 kali</span>
                        </span>
                    </div>
                </div>

                <!-- Banner Header Geometris / Hero Style (Persis Gambar 2 & 3) -->
                <div class="relative rounded-2xl overflow-hidden border border-slate-200 bg-gradient-to-r from-[#8B1E1E] via-[#A82828] to-[#601212] p-6 sm:p-8 text-white shadow-inner flex items-center justify-between">
                    <div class="relative z-10 max-w-xl space-y-2">
                        <span class="px-2.5 py-1 rounded bg-white/20 text-white text-[10px] font-extrabold uppercase tracking-widest border border-white/30">
                            DOKUMEN RESMI STATISTIK
                        </span>
                        <h3 class="text-lg sm:text-2xl font-black tracking-tight drop-shadow-sm">
                            PROFIL ${d.upperTitle}
                        </h3>
                        <p class="text-xs text-rose-100/90 leading-relaxed font-medium">
                            Kecamatan ${d.kecamatan}, Kabupaten Kolaka Utara, Provinsi Sulawesi Tenggara
                        </p>
                    </div>
                    <div class="hidden md:flex items-center gap-2 opacity-30 text-6xl font-black">
                        🏛️
                    </div>
                </div>

                <!-- Bagian: Berikut Dokumen Profil Desa (3 Cover Buku Berjejer - Persis Gambar 3) -->
                <div class="space-y-4 pt-2">
                    <h3 class="text-center sm:text-left text-sm sm:text-base font-bold text-slate-700">
                        Berikut Dokumen Profil Desa ${d.name}:
                    </h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 sm:gap-6">
                        
                        <!-- COVER 1: TAHUN 2025 -->
                        <div class="flex flex-col items-center bg-slate-50/80 p-3 sm:p-4 rounded-2xl border border-slate-200 hover:shadow-lg transition-all group">
                            <div class="relative w-full aspect-[3/4] rounded-xl overflow-hidden shadow-md border-2 border-slate-300 group-hover:border-[#E8A2AF] transition-colors bg-gradient-to-b from-[#d9eedb] via-[#bfe2c3] to-[#86b98e] flex flex-col justify-between p-3.5 text-center">
                                <div class="flex items-center justify-between">
                                    <img src="/images/logo_kolaka_utara.png" alt="Logo" class="w-6 h-6 object-contain">
                                    <span class="text-[8.5px] font-black uppercase text-[#8A3144] bg-white/70 px-1.5 py-0.5 rounded">BPS DESCAN</span>
                                    <img src="/images/logo_bps.png" alt="BPS" class="w-6 h-6 object-contain">
                                </div>
                                <div class="my-auto py-2">
                                    <div class="text-[10px] font-black uppercase text-[#8A3144] tracking-wider">PEMERINTAH KAB. KOLAKA UTARA</div>
                                    <h4 class="text-xs sm:text-sm font-black text-slate-900 leading-tight mt-1 uppercase">
                                        PROFIL DESA ${d.name.toUpperCase()}<br>TAHUN 2025
                                    </h4>
                                </div>
                                <div class="rounded-lg overflow-hidden h-20 w-full relative">
                                    <img src="/images/desa/${d.key}.jpg" alt="Ilustrasi Desa" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-[#8A3144]/20"></div>
                                </div>
                            </div>
                            <button type="button" onclick="previewVillageDoc('${d.key}', 'profil-2025')" class="mt-3.5 px-5 py-2 rounded-xl bg-white hover:bg-[#fdf2f8] text-[#A84A5C] hover:text-[#8A3144] font-extrabold text-xs border border-[#fbcfe8] shadow-2xs hover:shadow-sm transition flex items-center gap-1.5">
                                <i class="bi bi-download text-xs"></i>
                                <span>Unduh Disini</span>
                            </button>
                        </div>

                        <!-- COVER 2: TAHUN 2024 -->
                        <div class="flex flex-col items-center bg-slate-50/80 p-3 sm:p-4 rounded-2xl border border-slate-200 hover:shadow-lg transition-all group">
                            <div class="relative w-full aspect-[3/4] rounded-xl overflow-hidden shadow-md border-2 border-slate-300 group-hover:border-amber-500 transition-colors bg-gradient-to-b from-[#fff2de] via-[#fae4c3] to-[#e4c28f] flex flex-col justify-between p-3.5 text-center">
                                <div class="flex items-center justify-between">
                                    <img src="/images/logo_kolaka_utara.png" alt="Logo" class="w-6 h-6 object-contain">
                                    <span class="text-[8.5px] font-black uppercase text-amber-900 bg-white/70 px-1.5 py-0.5 rounded">ARSIP DATA</span>
                                    <img src="/images/logo_bps.png" alt="BPS" class="w-6 h-6 object-contain">
                                </div>
                                <div class="my-auto py-2">
                                    <div class="text-[10px] font-black uppercase text-amber-950 tracking-wider">PEMERINTAH KAB. KOLAKA UTARA</div>
                                    <h4 class="text-xs sm:text-sm font-black text-slate-900 leading-tight mt-1 uppercase">
                                        PROFIL DESA ${d.name.toUpperCase()}<br>TAHUN 2024
                                    </h4>
                                </div>
                                <div class="rounded-lg overflow-hidden h-20 w-full relative">
                                    <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=300&q=80" alt="Arsip Desa" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-amber-900/20"></div>
                                </div>
                            </div>
                            <button type="button" onclick="previewVillageDoc('${d.key}', 'profil-2024')" class="mt-3.5 px-5 py-2 rounded-xl bg-white hover:bg-amber-50 text-amber-800 hover:text-amber-900 font-extrabold text-xs border border-amber-300 shadow-2xs hover:shadow-sm transition flex items-center gap-1.5">
                                <i class="bi bi-download text-xs"></i>
                                <span>Unduh Disini</span>
                            </button>
                        </div>

                        <!-- COVER 3: TAHUN 2023 -->
                        <div class="flex flex-col items-center bg-slate-50/80 p-3 sm:p-4 rounded-2xl border border-slate-200 hover:shadow-lg transition-all group">
                            <div class="relative w-full aspect-[3/4] rounded-xl overflow-hidden shadow-md border-2 border-slate-300 group-hover:border-blue-500 transition-colors bg-gradient-to-b from-[#e3f0fb] via-[#c6e1f7] to-[#8cbfe8] flex flex-col justify-between p-3.5 text-center">
                                <div class="flex items-center justify-between">
                                    <img src="/images/logo_kolaka_utara.png" alt="Logo" class="w-6 h-6 object-contain">
                                    <span class="text-[8.5px] font-black uppercase text-blue-900 bg-white/70 px-1.5 py-0.5 rounded">HISTORI</span>
                                    <img src="/images/logo_bps.png" alt="BPS" class="w-6 h-6 object-contain">
                                </div>
                                <div class="my-auto py-2">
                                    <div class="text-[10px] font-black uppercase text-blue-950 tracking-wider">PEMERINTAH KAB. KOLAKA UTARA</div>
                                    <h4 class="text-xs sm:text-sm font-black text-slate-900 leading-tight mt-1 uppercase">
                                        PROFIL DESA ${d.name.toUpperCase()}<br>TAHUN 2023
                                    </h4>
                                </div>
                                <div class="rounded-lg overflow-hidden h-20 w-full relative">
                                    <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=300&q=80" alt="Histori Desa" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-blue-900/20"></div>
                                </div>
                            </div>
                            <button type="button" onclick="previewVillageDoc('${d.key}', 'profil-2023')" class="mt-3.5 px-5 py-2 rounded-xl bg-white hover:bg-blue-50 text-blue-800 hover:text-blue-900 font-extrabold text-xs border border-blue-300 shadow-2xs hover:shadow-sm transition flex items-center gap-1.5">
                                <i class="bi bi-download text-xs"></i>
                                <span>Unduh Disini</span>
                            </button>
                        </div>

                    </div>
                </div>

                <!-- Teks Narasi Lengkap Profil Desa Kolaka Utara -->
                <div class="prose prose-sm text-slate-600 leading-relaxed space-y-4 pt-4 border-t border-slate-100">
                    <h3 class="text-base font-black text-slate-900">1. Gambaran Umum Wilayah</h3>
                    <p>
                        <b>${d.name}</b> merupakan salah satu wilayah strategis di Kecamatan ${d.kecamatan}, Kabupaten Kolaka Utara, Provinsi Sulawesi Tenggara. Desa ini ditetapkan sebagai salah satu lokus binaan utama dalam program <b>Desa Cantik (Desa Cinta Statistik) BPS 2026</b> untuk mewujudkan tata kelola statistik sektoral desa yang presisi, mandiri, dan berstandar Satu Data Indonesia (SDI).
                    </p>
                    <p>
                        Secara topografi, ${d.name} memiliki bentang alam <b>${d.profil.topografi}</b> dengan luas wilayah mencapai <b>${d.profil.luasWilayah}</b> yang secara administratif terbagi menjadi <b>${d.profil.jumlahDusun}</b>. Batas wilayah sebelah Utara berbatasan dengan ${d.profil.batasUtara}, sebelah Selatan dengan ${d.profil.batasSelatan}, sebelah Timur dengan ${d.profil.batasTimur}, dan sebelah Barat berbatasan langsung dengan ${d.profil.batasBarat}.
                    </p>

                    <h3 class="text-base font-black text-slate-900 mt-6">2. Kependudukan &amp; Potensi Sosial Ekonomi</h3>
                    <p>
                        Berdasarkan hasil pemutakhiran data statistik sektoral BPS 2026, total penduduk ${d.name} tercatat sebanyak <b>${d.stats.penduduk.toLocaleString('id-ID')} jiwa</b> yang terhimpun dalam <b>${d.stats.kk.toLocaleString('id-ID')} Kepala Keluarga (KK)</b>. Komposisi penduduk didominasi oleh kelompok usia produktif (15 - 64 tahun) sebesar 68,2%, yang menjadi pendorong utama roda perekonomian lokal.
                    </p>
                    <p>
                        Struktur perekonomian bertumpu pada sektor perkebunan rakyat lestari (komoditas unggulan kakao, cengkeh, dan nilam) serta aktivitas kelautan bahari pesisir Teluk Bone. Angka kemiskinan tercatat pada kategori rendah (${d.stats.kemiskinan}), dengan kasus stunting balita yang terkendali intensif (${d.stats.stunting} kasus terbina).
                    </p>

                    <div class="p-4 rounded-2xl bg-[#fdf2f8] border border-[#fbcfe8] text-xs text-slate-700 space-y-1">
                        <span class="font-black text-[#8A3144] block">Motto Pelayanan &amp; Visi Pembangunan:</span>
                        <p class="italic text-[#A84A5C] font-semibold">"${d.motto}"</p>
                    </div>
                </div>

                <!-- Tombol Cetak Artikel & Bagikan Media Sosial (Persis Gambar 2) -->
                <div class="pt-6 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs flex items-center gap-2 border border-slate-300 w-fit">
                        <i class="bi bi-printer"></i>
                        <span>Cetak Artikel</span>
                    </button>

                    <div class="flex items-center gap-2.5">
                        <span class="text-xs font-bold text-slate-500">Bagikan artikel ini:</span>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(window.location.href)}" target="_blank" class="w-8 h-8 rounded-full bg-blue-600 hover:bg-blue-700 text-white flex items-center justify-center text-xs transition shadow-sm">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?text=${encodeURIComponent('Profil Desa ' + d.name + ' - DESCAN Kolaka Utara')}&url=${encodeURIComponent(window.location.href)}" target="_blank" class="w-8 h-8 rounded-full bg-sky-500 hover:bg-sky-600 text-white flex items-center justify-center text-xs transition shadow-sm">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                        <a href="https://t.me/share/url?url=${encodeURIComponent(window.location.href)}&text=${encodeURIComponent('Profil Desa ' + d.name)}" target="_blank" class="w-8 h-8 rounded-full bg-sky-600 hover:bg-sky-700 text-white flex items-center justify-center text-xs transition shadow-sm">
                            <i class="bi bi-telegram"></i>
                        </a>
                        <a href="https://api.whatsapp.com/send?text=${encodeURIComponent('Profil Desa ' + d.name + ': ' + window.location.href)}" target="_blank" class="w-8 h-8 rounded-full bg-[#D47D8C] hover:bg-[#D47D8C] text-white flex items-center justify-center text-xs transition shadow-sm">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    </div>
                </div>

                <!-- Bagian Kirim Komentar (Persis Gambar 2) -->
                <div class="pt-6 border-t border-slate-200 space-y-4">
                    <h3 class="text-base font-black text-slate-900">Kirim Komentar</h3>
                    
                    <!-- Kotak Pemberitahuan Hijau -->
                    <div class="p-3.5 rounded-xl bg-[#fdf2f8] border-l-4 border-[#D47D8C] text-xs font-semibold text-[#8A3144]">
                        Komentar baru terbit setelah disetujui Admin
                    </div>

                    <!-- Toast Notifikasi Sukses Kirim -->
                    <div id="commentSuccessToast" class="hidden p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-xs font-bold text-blue-900">
                        ✅ Terima kasih! Komentar Anda telah berhasil dikirim dan akan segera ditinjau oleh Administrator Desa.
                    </div>

                    <form onsubmit="handleCommentSubmit(event)" class="space-y-4 text-xs font-bold">
                        <div>
                            <label class="block text-slate-700 mb-1">Komentar *</label>
                            <textarea id="commentText" rows="4" required placeholder="Tulis komentar atau aspirasi Anda di sini..."
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:border-[#D47D8C] focus:ring-2 focus:ring-rose-200 outline-none transition font-normal"></textarea>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-slate-700 mb-1">Nama *</label>
                                <input type="text" id="commentName" required placeholder="Nama Anda..."
                                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:border-[#D47D8C] focus:ring-2 focus:ring-rose-200 outline-none transition font-normal">
                            </div>
                            <div>
                                <label class="block text-slate-700 mb-1">Alamat Email *</label>
                                <input type="email" id="commentEmail" required placeholder="email@contoh.com..."
                                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:border-[#D47D8C] focus:ring-2 focus:ring-rose-200 outline-none transition font-normal">
                            </div>
                            <div>
                                <label class="block text-slate-700 mb-1">No. HP *</label>
                                <input type="tel" id="commentPhone" required placeholder="08xxxxxxxxxx..."
                                    class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:border-[#D47D8C] focus:ring-2 focus:ring-rose-200 outline-none transition font-normal">
                            </div>
                        </div>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#D47D8C] hover:bg-[#C36979] text-white font-black text-xs shadow-md transition active:scale-98">
                            Kirim Komentar
                        </button>
                    </form>
                </div>

            </div>
        `;
        return;
    }

    // -------------------------------------------------------------
    // 3. PEMERINTAHAN (pem-visimisi, pem-kades, pem-perangkat, pem-tupoksi, pem-bpd, pem-wilayah)
    // -------------------------------------------------------------
    if (menuKey === 'pemerintahan') {
        if (subKey === 'pem-kades') {
            contentEl.innerHTML = `
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Pimpinan Desa</span>
                            <h2 class="text-xl sm:text-2xl font-black text-slate-900">Profil ${d.kades.title} ${d.name}</h2>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#fce7f3] text-[#A84A5C]">${d.kades.periode}</span>
                    </div>

                    <div class="flex flex-col md:flex-row items-center md:items-start gap-6">
                        <div class="w-36 h-48 rounded-2xl overflow-hidden shrink-0 border-2 border-[#D47D8C] shadow-lg bg-slate-100">
                            <img src="${d.kades.foto}" alt="${d.kades.nama}" class="w-full h-full object-cover">
                        </div>
                        <div class="space-y-3 flex-1 text-center md:text-left">
                            <div>
                                <span class="text-xs font-black uppercase text-[#A84A5C] bg-[#fdf2f8] px-2.5 py-0.5 rounded-full border border-[#fbcfe8]">
                                    ${d.kades.title} Terpilih
                                </span>
                                <h3 class="text-2xl font-black text-slate-900 mt-1">${d.kades.nama}</h3>
                                <p class="text-xs text-slate-500 font-medium">Kecamatan ${d.kecamatan}, Kabupaten Kolaka Utara</p>
                            </div>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed italic bg-slate-50 p-4 rounded-2xl border border-slate-200">
                                "${d.kades.sambutan}"
                            </p>
                            <div class="grid grid-cols-2 gap-3 text-xs pt-1">
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200"><span class="text-slate-400 block text-[10px]">Masa Jabatan:</span><span class="font-bold text-slate-800">${d.kades.periode}</span></div>
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200"><span class="text-slate-400 block text-[10px]">Status:</span><span class="font-bold text-[#A84A5C]">Definitif</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            return;
        }

        if (subKey === 'pem-perangkat') {
            contentEl.innerHTML = `
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Struktur Organisasi</span>
                            <h2 class="text-xl sm:text-2xl font-black text-slate-900">Perangkat & Aparatur Pemerintahan ${d.name}</h2>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#fce7f3] text-[#A84A5C]">SOTK 2026</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        ${d.perangkat.map(p => `
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col justify-between space-y-2">
                                <div>
                                    <span class="text-[9.5px] font-black uppercase text-[#A84A5C] bg-[#fce7f3] px-2 py-0.5 rounded">${p.jabatan}</span>
                                    <h4 class="text-xs font-black text-slate-900 mt-2">${p.nama}</h4>
                                    <p class="text-[10.5px] text-slate-500 font-medium">${d.name}, Kec. ${d.kecamatan}</p>
                                </div>
                                <div class="pt-2 border-t border-slate-200 flex items-center justify-between text-[10px]">
                                    <span class="text-slate-400">Status: Aktif</span>
                                    <span class="text-[#A84A5C] font-bold">Terverifikasi</span>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;
            return;
        }

        if (subKey === 'pem-tupoksi') {
            contentEl.innerHTML = `
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Tata Kelola Organisasi</span>
                            <h2 class="text-xl sm:text-2xl font-black text-slate-900">Tugas Pokok & Fungsi (Tupoksi) Aparatur</h2>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#fce7f3] text-[#A84A5C]">Permendagri No. 84/2015</span>
                    </div>

                    <div class="space-y-4 text-xs">
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                            <h4 class="font-black text-slate-900 text-sm flex items-center gap-2"><i class="bi bi-person-badge-fill text-rose-200"></i> <span>Kepala Desa / Lurah</span></h4>
                            <p class="text-slate-600 leading-relaxed">Menyelenggarakan Pemerintahan Desa, melaksanakan pembangunan, pembinaan kemasyarakatan, serta memberdayakan masyarakat desa berlandaskan transparansi dan akuntabilitas Satu Data Indonesia.</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                            <h4 class="font-black text-slate-900 text-sm flex items-center gap-2"><i class="bi bi-clipboard2-check-fill text-rose-200"></i> <span>Sekretaris Desa (Sekdes)</span></h4>
                            <p class="text-slate-600 leading-relaxed">Membantu Kepala Desa dalam bidang ketatausahaan, administrasi umum, perencanaan program kerja tahunan, serta pertanggungjawaban keuangan APBDes.</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                            <h4 class="font-black text-slate-900 text-sm flex items-center gap-2"><i class="bi bi-cash-stack text-rose-200"></i> <span>Kaur Keuangan & Perencanaan</span></h4>
                            <p class="text-slate-600 leading-relaxed">Mengelola tata usaha keuangan, penyusunan rancangan APBDes, penatausahaan kas, verifikasi SPJ kegiatan, dan penginputan data sistem keuangan desa (SISKEUDES).</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                            <h4 class="font-black text-slate-900 text-sm flex items-center gap-2"><i class="bi bi-hand-thumbs-up-fill text-rose-200"></i> <span>Kasi Pelayanan & Kesejahteraan</span></h4>
                            <p class="text-slate-600 leading-relaxed">Melayani penerbitan administrasi surat mandiri warga, verifikasi bansos DTKS, koordinasi posyandu balita dan lansia, serta pembinaan kader statistik sektoral desa.</p>
                        </div>
                    </div>
                </div>
            `;
            return;
        }

        if (subKey === 'pem-bpd') {
            contentEl.innerHTML = `
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Mitra Musyawarah</span>
                            <h2 class="text-xl sm:text-2xl font-black text-slate-900">Badan Permusyawaratan Desa (BPD) ${d.name}</h2>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#fce7f3] text-[#A84A5C]">Lembaga Perwakilan</span>
                    </div>

                    <div class="prose prose-sm text-slate-600 leading-relaxed">
                        <p>BPD ${d.name} menjalankan fungsi legislasi perdes, penampung aspirasi masyarakat, dan pengawasan kinerja penyelenggaraan pemerintahan desa secara demokratis dan independen.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="p-4 rounded-2xl bg-[#fdf2f8] border border-rose-100 space-y-2">
                            <span class="font-black text-[#8A3144] block">Pimpinan BPD:</span>
                            <ul class="space-y-1 text-[#8A3144]">
                                <li>• <b>Ketua BPD:</b> Tokoh Masyarakat Terpilih</li>
                                <li>• <b>Wakil Ketua:</b> Perwakilan Keterwakilan Perempuan</li>
                                <li>• <b>Sekretaris BPD:</b> Bidang Administrasi & Notulensi</li>
                            </ul>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                            <span class="font-black text-slate-900 block">Fungsi Utama BPD:</span>
                            <ul class="space-y-1 text-slate-600">
                                <li>• Membahas dan menyepakati Rancangan Perdes bersama Kades</li>
                                <li>• Menampung dan menyalurkan aspirasi warga tiap dusun</li>
                                <li>• Melakukan pengawasan kinerja Kepala Desa dan APBDes</li>
                            </ul>
                        </div>
                    </div>
                </div>
            `;
            return;
        }

        if (subKey === 'pem-wilayah') {
            contentEl.innerHTML = `
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Administratif Kewilayahan</span>
                            <h2 class="text-xl sm:text-2xl font-black text-slate-900">Wilayah Administratif Dusun & Rukun Tetangga (RT)</h2>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#fce7f3] text-[#A84A5C]">${d.dusun.length} Dusun</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        ${d.dusun.map((ds, i) => `
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-black text-slate-900">${ds.nama}</span>
                                    <span class="text-[10px] bg-[#fce7f3] text-[#A84A5C] font-bold px-2 py-0.5 rounded">Aktif</span>
                                </div>
                                <div class="space-y-1 text-slate-600">
                                    <div>• <b>Kepala Dusun:</b> ${ds.kadus}</div>
                                    <div>• <b>Cakupan RT:</b> ${ds.rt} Satuan RT (KK: ${ds.kk})</div>
                                    <div>• <b>Fokus Kegiatan:</b> ${ds.fokus}</div>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;
            return;
        }

        // DEFAULT: VISI & MISI
        contentEl.innerHTML = `
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Arah Pembangunan</span>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900">Visi & Misi ${d.name}</h2>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#fce7f3] text-[#A84A5C]">RPJMDes 2021-2027</span>
                </div>

                <div class="p-5 rounded-2xl bg-gradient-to-r from-emerald-800 to-teal-900 text-white space-y-2 shadow-md">
                    <span class="text-[10px] font-black uppercase tracking-wider text-rose-200">Visi Pembangunan Desa:</span>
                    <h3 class="text-base sm:text-lg font-black leading-snug">
                        "Terwujudnya ${d.name} yang Maju, Mandiri, Berakhlak, dan Sejahtera Berbasis Potensi Lokal dan Ketahanan Statistik Presisi."
                    </h3>
                </div>

                <div class="space-y-3">
                    <h4 class="text-xs font-black uppercase text-slate-900 tracking-wider">Misi Pembangunan Strategis:</h4>
                    <div class="space-y-2 text-xs text-slate-700">
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-[#fce7f3] text-[#A84A5C] font-black flex items-center justify-center shrink-0">1</span>
                            <p class="leading-relaxed">Mewujudkan tata kelola pemerintahan desa yang bersih, transparan, akuntabel, dan berbasis teknologi digital.</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-[#fce7f3] text-[#A84A5C] font-black flex items-center justify-center shrink-0">2</span>
                            <p class="leading-relaxed">Meningkatkan produktivitas komoditas unggulan pertanian dan kelautan melalui penerapan inovasi dan penguatan BUMDes.</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-[#fce7f3] text-[#A84A5C] font-black flex items-center justify-center shrink-0">3</span>
                            <p class="leading-relaxed">Mendorong peningkatan kualitas sumber daya manusia melalui pengentasan kemiskinan, penurunan stunting, dan pendidikan.</p>
                        </div>
                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-start gap-3">
                            <span class="w-6 h-6 rounded-lg bg-[#fce7f3] text-[#A84A5C] font-black flex items-center justify-center shrink-0">4</span>
                            <p class="leading-relaxed">Melestarikan nilai-nilai budaya luhur, kearifan lokal, serta memperkuat ketahanan sosial dan lingkungan hidup berkelanjutan.</p>
                        </div>
                    </div>
                </div>
            </div>
        `;
        return;
    }

    // -------------------------------------------------------------
    // 4. REGULASI (reg-perdes, reg-rancangan, reg-rpjmdes, reg-rkpdes, reg-kerjasama)
    // -------------------------------------------------------------
    if (menuKey === 'regulasi') {
        let subTitle = "Produk Hukum & Peraturan Desa";
        if (subKey === 'reg-rancangan') subTitle = "Rancangan Peraturan Desa (Uji Publik Partisipatif)";
        if (subKey === 'reg-rpjmdes') subTitle = "Rencana Pembangunan Jangka Menengah (RPJMDes 2021-2027)";
        if (subKey === 'reg-rkpdes') subTitle = "Rencana Kerja Pemerintah Desa (RKPDes 2026)";
        if (subKey === 'reg-kerjasama') subTitle = "Kerja Sama BPS Kolaka Utara & Perguruan Tinggi";

        contentEl.innerHTML = `
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Jaringan Dokumentasi Hukum</span>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900">${subTitle}</h2>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#fce7f3] text-[#A84A5C]">JDIH Kolut</span>
                </div>

                <div class="space-y-3">
                    ${d.regulasi.map(r => `
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-[#fdf2f8]/40 transition">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-[9.5px] font-black uppercase text-[#A84A5C] bg-[#fce7f3] px-2 py-0.5 rounded">${r.nomor}</span>
                                    <span class="text-[10px] text-slate-400">Tahun ${r.tahun}</span>
                                </div>
                                <h4 class="text-xs font-black text-slate-900 leading-snug">${r.judul}</h4>
                                <p class="text-[11px] text-slate-500 leading-relaxed">${r.tentang}</p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <button type="button" onclick="previewVillageDoc('${r.judul}', '${r.nomor}', '${r.tahun}', '${r.tentang}')" class="px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold border border-slate-200 transition">
                                    Pratinjau
                                </button>
                                <button type="button" onclick="downloadVillageMockDoc('${r.nomor}')" class="px-3 py-1.5 rounded-xl bg-[#D47D8C] hover:bg-[#C36979] text-white text-xs font-bold shadow-sm transition">
                                    Unduh PDF
                                </button>
                            </div>
                        </div>
                    `).join('')}
                </div>
            </div>
        `;
        return;
    }

    // -------------------------------------------------------------
    // 5. LAPORAN (lap-lppd, lap-akhir, lap-kehadiran, lap-realisasi, lap-descan)
    // -------------------------------------------------------------
    if (menuKey === 'laporan') {
        let titleLap = "Laporan Penyelenggaraan Pemerintahan Desa (LPPD)";
        if (subKey === 'lap-akhir') titleLap = "Laporan Akhir Masa Jabatan (AMJ) Kepala Desa";
        if (subKey === 'lap-kehadiran') titleLap = "Rekapitulasi Kehadiran & Presensi Aparatur Desa";
        if (subKey === 'lap-realisasi') titleLap = "Laporan Realisasi Anggaran & Capaian Kinerja";
        if (subKey === 'lap-descan') titleLap = "Laporan Hasil Evaluasi Pembinaan Desa Cantik BPS";

        contentEl.innerHTML = `
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Akuntabilitas Kinerja</span>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900">${titleLap}</h2>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#fce7f3] text-[#A84A5C]">Transparansi Publik</span>
                </div>

                <div class="prose prose-sm text-slate-600 leading-relaxed">
                    <p>
                        Dokumen laporan ini merupakan bentuk pertanggungjawaban publik Pemerintah ${d.name} kepada Bupati Kolaka Utara, BPD, dan seluruh masyarakat desa sesuai prinsip keterbukaan informasi.
                    </p>
                </div>

                <div class="space-y-3">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                        <div>
                            <span class="text-[9.5px] font-black uppercase bg-[#fce7f3] text-[#A84A5C] px-2 py-0.5 rounded">Dokumen Resmi</span>
                            <h4 class="text-xs font-black text-slate-900 mt-1">${titleLap} ${d.name}</h4>
                            <p class="text-[11px] text-slate-500 mt-0.5">Tahun Anggaran 2025/2026 • Terverifikasi Inspektorat Daerah & BPS</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="previewVillageDoc('${titleLap}', 'LAPORAN-RESMI-2026', '2026', 'Laporan akuntabilitas kinerja dan pembinaan statistik presisi')" class="px-3 py-1.5 rounded-xl bg-white text-slate-700 text-xs font-bold border border-slate-200 hover:bg-slate-100">Pratinjau</button>
                            <button type="button" onclick="downloadVillageMockDoc('LAPORAN-RESMI-2026')" class="px-3 py-1.5 rounded-xl bg-[#D47D8C] text-white text-xs font-bold shadow-sm hover:bg-[#C36979]">Unduh PDF</button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        return;
    }

    // -------------------------------------------------------------
    // 6. PPID DESA (ppid-profil, ppid-daftar, ppid-form)
    // -------------------------------------------------------------
    if (menuKey === 'ppid') {
        if (subKey === 'ppid-form') {
            contentEl.innerHTML = `
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                    <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Layanan Keterbukaan Informasi</span>
                            <h2 class="text-xl sm:text-2xl font-black text-slate-900">Formulir Permohonan Informasi Publik (PPID)</h2>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#fce7f3] text-[#A84A5C]">UU No. 14/2008</span>
                    </div>

                    <form onsubmit="submitPelayananSurat(event)" class="space-y-4 text-xs">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Nomor Induk Kependudukan (NIK)</label>
                                <input type="text" id="suratNik" required maxlength="16" placeholder="16 digit NIK..." class="w-full px-3 py-2.5 rounded-xl border border-slate-300 outline-none focus:border-[#D47D8C]">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Nama Lengkap Pemohon</label>
                                <input type="text" id="suratNama" required placeholder="Nama lengkap..." class="w-full px-3 py-2.5 rounded-xl border border-slate-300 outline-none focus:border-[#D47D8C]">
                            </div>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Rincian Informasi Publik yang Dimohonkan</label>
                            <textarea rows="3" required placeholder="Tuliskan judul dokumen atau data yang ingin dimohonkan..." class="w-full px-3 py-2.5 rounded-xl border border-slate-300 outline-none focus:border-[#D47D8C]"></textarea>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Tujuan Penggunaan Informasi</label>
                            <input type="text" required placeholder="Penelitian, konfirmasi usaha, pelaporan, dll..." class="w-full px-3 py-2.5 rounded-xl border border-slate-300 outline-none focus:border-[#D47D8C]">
                        </div>
                        <input type="hidden" id="suratJenis" value="Permohonan Informasi Publik PPID">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#D47D8C] hover:bg-[#C36979] text-white font-bold text-xs shadow-md">
                            Kirim Permohonan Informasi →
                        </button>
                    </form>
                </div>
            `;
            return;
        }

        // DEFAULT PPID PROFIL / DAFTAR
        contentEl.innerHTML = `
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Pejabat Pengelola Informasi</span>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900">PPID & Layanan Keterbukaan Informasi ${d.name}</h2>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#fce7f3] text-[#A84A5C]">KIP Terbuka</span>
                </div>

                <div class="prose prose-sm text-slate-600 leading-relaxed">
                    <p>
                        Pemerintah ${d.name} berkomitmen melayani pemohon informasi publik secara cepat, tepat waktu, biaya ringan, dan proporsional sesuai Undang-Undang Keterbukaan Informasi Publik.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                        <span class="font-black text-slate-900 block">Struktur Pejabat PPID Desa:</span>
                        <div class="space-y-1 text-slate-600">
                            <div>• <b>Atasan PPID:</b> ${d.kades.title} (${d.kades.nama})</div>
                            <div>• <b>Ketua PPID:</b> Sekretaris Desa</div>
                            <div>• <b>Petugas Meja Informasi:</b> Kasi Pelayanan Umum</div>
                        </div>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                        <span class="font-black text-slate-900 block">Waktu & Maklumat Pelayanan:</span>
                        <div class="space-y-1 text-slate-600">
                            <div>• Senin - Jumat: 08.00 - 15.30 WITA</div>
                            <div>• Waktu Tanggapan: Maksimal 10 Hari Kerja</div>
                            <div>• Biaya Perolehan: Gratis (Tanpa Pungutan)</div>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex gap-3">
                    <button type="button" onclick="selectVillageSubmenu('ppid', 'ppid-form', event)" class="px-4 py-2 rounded-xl bg-[#D47D8C] text-white font-bold text-xs hover:bg-[#C36979]">
                        Ajukan Permohonan Informasi Online →
                    </button>
                </div>
            </div>
        `;
        return;
    }

    // -------------------------------------------------------------
    // 7. APBDES TRANSPARAN (apbdes-infografis, apbdes-rincian, apbdes-belanja, apbdes-pertanggungjawaban)
    // -------------------------------------------------------------
    if (menuKey === 'apbdes') {
        const a = d.apbdes;
        contentEl.innerHTML = `
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Transparansi Anggaran</span>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900">Anggaran Pendapatan & Belanja Desa (APBDes) 2026</h2>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#fce7f3] text-[#A84A5C]">TA 2026</span>
                </div>

                <!-- 3 Kartu Ringkasan APBDes -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="p-4 rounded-2xl bg-[#fdf2f8] border border-rose-100 text-center">
                        <span class="text-[10px] font-bold text-[#A84A5C] uppercase">Total Pendapatan</span>
                        <div class="text-base sm:text-lg font-black text-[#8A3144] mt-1">${a.pendapatan}</div>
                        <span class="text-[10px] text-[#A84A5C] font-semibold">Dana Desa + ADD + PADes</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-100 text-center">
                        <span class="text-[10px] font-bold text-rose-800 uppercase">Total Belanja</span>
                        <div class="text-base sm:text-lg font-black text-rose-950 mt-1">${a.belanja}</div>
                        <span class="text-[10px] text-rose-700 font-semibold">Infrastruktur & Pelayanan</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-blue-50 border border-blue-100 text-center">
                        <span class="text-[10px] font-bold text-blue-800 uppercase">Pembiayaan Neto</span>
                        <div class="text-base sm:text-lg font-black text-blue-950 mt-1">${a.pembiayaan}</div>
                        <span class="text-[10px] text-blue-700 font-semibold">SILPA Terkelola</span>
                    </div>
                </div>

                <!-- Tabel Rincian Belanja per Bidang -->
                <div class="space-y-3">
                    <h4 class="text-xs font-black uppercase text-slate-900 tracking-wider">Alokasi Belanja Prioritas Berdasarkan Bidang:</h4>
                    <div class="space-y-2 text-xs">
                        ${a.bidang.map(b => `
                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                                <div class="font-bold text-slate-800">${b.nama}</div>
                                <div class="font-black text-slate-900">${b.anggaran}</div>
                            </div>
                        `).join('')}
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs text-slate-500">Laporan disahkan oleh BPD & Pemkab Kolaka Utara</span>
                    <button type="button" onclick="previewVillageDoc('Laporan Realisasi APBDes 2026', 'PERDES-APBDES-2026', '2026', 'Rincian pertanggungjawaban APBDes')" class="px-4 py-2 rounded-xl bg-[#D47D8C] text-white font-bold text-xs hover:bg-[#C36979]">
                        Unduh Rincian APBDes PDF →
                    </button>
                </div>
            </div>
        `;
        return;
    }

    // -------------------------------------------------------------
    // 8. BUMDES (bumdes-profil, bumdes-unit, bumdes-laporan)
    // -------------------------------------------------------------
    if (menuKey === 'bumdes') {
        contentEl.innerHTML = `
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Lembaga Ekonomi Desa</span>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900">BUMDes Mandiri Sejahtera ${d.name}</h2>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#fce7f3] text-[#A84A5C]">Badan Hukum Kemenkumham</span>
                </div>

                <div class="prose prose-sm text-slate-600 leading-relaxed">
                    <p>
                        Badan Usaha Milik Desa (BUMDes) ${d.name} berperan sebagai pilar penggerak ekonomi warga, memperkuat rantai pasok komoditas unggulan desa, dan meningkatkan Pendapatan Asli Desa (PADes).
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                    <div class="p-4 rounded-2xl bg-[#fdf2f8] border border-rose-100 space-y-1">
                        <span class="text-slate-500 block text-[10px] uppercase font-bold">Unit Usaha Utama</span>
                        <div class="font-black text-slate-900 text-sm">Pengolahan & Pemasaran Kakao/Hasil Tani</div>
                        <span class="text-[10px] text-[#A84A5C] font-semibold">Kemitraan Petani Lokal</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-[#fdf2f8] border border-rose-100 space-y-1">
                        <span class="text-slate-500 block text-[10px] uppercase font-bold">Unit Jasa Layanan</span>
                        <div class="font-black text-slate-900 text-sm">Agen Keuangan & Logistik Desa</div>
                        <span class="text-[10px] text-[#A84A5C] font-semibold">BRILink & Transaksi Digital</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-[#fdf2f8] border border-rose-100 space-y-1">
                        <span class="text-slate-500 block text-[10px] uppercase font-bold">Kontribusi PADes</span>
                        <div class="font-black text-slate-900 text-sm">Rp 45.000.000 / Tahun</div>
                        <span class="text-[10px] text-[#A84A5C] font-semibold">Tercatat di APBDes 2026</span>
                    </div>
                </div>
            </div>
        `;
        return;
    }

    // -------------------------------------------------------------
    // 9. KELEMBAGAAN DESA (lem-pkk, lem-lpmd, lem-karangtaruna, lem-posyandu, lem-linmas, lem-poktan)
    // -------------------------------------------------------------
    if (menuKey === 'lembaga') {
        contentEl.innerHTML = `
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Mitra Kemasyarakatan</span>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900">Kelembagaan Masyarakat ${d.name}</h2>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#fce7f3] text-[#A84A5C]">Pemberdayaan</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                        <div class="flex items-center gap-2 font-black text-slate-900"><span class="text-base">🌸</span> <span>TP-PKK (Tim Penggerak PKK) Desa & Dasawisma</span></div>
                        <p class="text-slate-600 leading-relaxed">Menjalankan 10 Program Pokok PKK, pembinaan dasawisma, pencegahan stunting balita, dan keterampilan ekonomi wanita tani.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                        <div class="flex items-center gap-2 font-black text-slate-900"><span class="text-base">🤝</span> <span>LPMD / LPMK</span></div>
                        <p class="text-slate-600 leading-relaxed">Lembaga Pemberdayaan Masyarakat Desa yang menjadi wadah partisipasi gotong royong warga dalam pelaksanaan proyek fisik dan sosial.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                        <div class="flex items-center gap-2 font-black text-slate-900"><span class="text-base">⚡</span> <span>Karang Taruna</span></div>
                        <p class="text-slate-600 leading-relaxed">Wadah kreativitas pemuda desa dalam bidang keolahragaan, kepemudaan, kesenian tradisional, dan kewirausahaan generasi muda.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                        <div class="flex items-center gap-2 font-black text-slate-900"><span class="text-base">🩺</span> <span>Posyandu & Kader Kesehatan</span></div>
                        <p class="text-slate-600 leading-relaxed">Melayani pemeriksaan rutin balita, ibu hamil, dan lansia secara terpadu di setiap dusun dengan pemantauan gizi ketat.</p>
                    </div>
                </div>
            </div>
        `;
        return;
    }

    // -------------------------------------------------------------
    // 10. POTENSI & WISATA (wisata-item-*, wisata-semua)
    // -------------------------------------------------------------
    if (menuKey === 'wisata') {
        let itemIndex = 0;
        if (subKey.startsWith('wisata-item-')) {
            itemIndex = parseInt(subKey.replace('wisata-item-', '')) || 0;
        }
        const activeItem = d.wisataPotensi.items[itemIndex] || d.wisataPotensi.items[0] || { judul: 'Potensi Pertanian', deskripsi: 'Komoditas unggulan desa binaan.', icon: '🌱', kapasitas: 'Unggulan' };

        contentEl.innerHTML = `
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Potensi & Komoditas Unggulan</span>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900">${activeItem.judul}</h2>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#fce7f3] text-[#A84A5C]">${activeItem.kapasitas}</span>
                </div>

                <div class="p-6 rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50 border border-rose-100 flex items-start gap-4">
                    <span class="text-4xl p-3 bg-white rounded-2xl shadow-sm">${activeItem.icon}</span>
                    <div class="space-y-2">
                        <h3 class="text-base font-black text-slate-900">${activeItem.judul}</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">${activeItem.deskripsi}</p>
                        <div class="text-xs font-bold text-[#A84A5C]">
                            Estimasi Kapasitas Produksi: <span class="text-slate-900">${activeItem.kapasitas}</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-3">
                    <h4 class="text-xs font-black uppercase text-slate-900 tracking-wider">Daftar Potensi Lainnya di ${d.name}:</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        ${d.wisataPotensi.items.map((it, idx) => `
                            <button type="button" onclick="selectVillageSubmenu('wisata', 'wisata-item-${idx}', event)" class="p-3 rounded-2xl bg-slate-50 hover:bg-[#fdf2f8] border border-slate-200 text-left transition flex items-center gap-2.5">
                                <span class="text-xl">${it.icon}</span>
                                <div class="min-w-0">
                                    <div class="text-xs font-black text-slate-900 truncate">${it.judul}</div>
                                    <div class="text-[10px] text-[#A84A5C] font-bold">${it.kapasitas}</div>
                                </div>
                            </button>
                        `).join('')}
                    </div>
                </div>
            </div>
        `;
        return;
    }

    // -------------------------------------------------------------
    // 11. BUDAYA (budaya-adat, budaya-seni, budaya-kearifan)
    // -------------------------------------------------------------
    if (menuKey === 'budaya') {
        contentEl.innerHTML = `
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Warisan Leluhur</span>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900">Kebudayaan & Kearifan Lokal ${d.name}</h2>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#fce7f3] text-[#A84A5C]">Kolaka Utara</span>
                </div>

                <div class="prose prose-sm text-slate-600 leading-relaxed">
                    <p>
                        Masyarakat ${d.name} menjunjung tinggi tradisi adat istiadat suku Tolaki, Bugis, dan Luwu yang harmonis. Nilai-nilai gotong royong menjadi fondasi utama dalam kehidupan sosial bermasyarakat.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                        <span class="font-black text-slate-900 block text-xs flex items-center gap-1.5"><i class="bi bi-flower1 text-rose-200"></i> <span>Tradisi Mosehe Wonua</span></span>
                        <p class="text-slate-600 leading-relaxed">Upacara syukuran adat dan penyucian desa yang digelar warga pasca panen raya komoditas perkebunan atau perikanan.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                        <span class="font-black text-slate-900 block text-xs flex items-center gap-1.5"><i class="bi bi-palette-fill text-rose-200"></i> <span>Seni Tari Lulo Tradisional</span></span>
                        <p class="text-slate-600 leading-relaxed">Tarian persahabatan melingkar yang mencerminkan kesetaraan, kebersamaan, dan kerukunan antar warga desa binaan.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                        <span class="font-black text-slate-900 block text-xs flex items-center gap-1.5"><i class="bi bi-hand-thumbs-up-fill text-rose-200"></i> <span>Gotong Royong Sambatan</span></span>
                        <p class="text-slate-600 leading-relaxed">Kearifan lokal tolong-menolong dalam membuka lahan pertanian, memanen hasil bumi, dan mendirikan fasilitas umum.</p>
                    </div>
                </div>
            </div>
        `;
        return;
    }

    // -------------------------------------------------------------
    // 12. MASTERPLAN DESA MADANI (mp-madani, mp-descan, mp-digital)
    // -------------------------------------------------------------
    if (menuKey === 'masterplan') {
        contentEl.innerHTML = `
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Perencanaan Masa Depan</span>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900">Masterplan Kawasan Desa MADANI & Desa Cantik BPS</h2>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#fce7f3] text-[#A84A5C]">2026 - 2029</span>
                </div>

                <div class="p-5 rounded-2xl bg-gradient-to-r from-emerald-900 to-slate-900 text-white space-y-2">
                    <span class="text-[10px] font-black uppercase text-rose-200">Peta Jalan Pembangunan:</span>
                    <h3 class="text-base sm:text-lg font-black leading-snug">
                        Transformasi Menuju Desa Berdaya Saing Tinggi Berbasis Satu Data Indonesia
                    </h3>
                </div>

                <div class="space-y-3 text-xs">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-start gap-3">
                        <span class="w-7 h-7 rounded-lg bg-[#fce7f3] text-[#A84A5C] font-black flex items-center justify-center shrink-0">1</span>
                        <div>
                            <div class="font-black text-slate-900">Standardisasi 44 Indikator Sektoral (BPS Kolut)</div>
                            <p class="text-slate-600 mt-0.5 leading-relaxed">Memastikan seluruh data demografi, sosial, dan ekonomi desa terverifikasi sesuai kaidah metadata Satu Data Indonesia.</p>
                        </div>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-start gap-3">
                        <span class="w-7 h-7 rounded-lg bg-[#fce7f3] text-[#A84A5C] font-black flex items-center justify-center shrink-0">2</span>
                        <div>
                            <div class="font-black text-slate-900">Digitalisasi Administrasi & Layanan Mandiri Warga</div>
                            <p class="text-slate-600 mt-0.5 leading-relaxed">Pengajuan surat, dokumen kependudukan, dan pengaduan dilakukan secara paperless dengan nomor tiket tracking otomatis.</p>
                        </div>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-start gap-3">
                        <span class="w-7 h-7 rounded-lg bg-[#fce7f3] text-[#A84A5C] font-black flex items-center justify-center shrink-0">3</span>
                        <div>
                            <div class="font-black text-slate-900">Kemandirian Ekonomi Berbasis Komoditas Presisi</div>
                            <p class="text-slate-600 mt-0.5 leading-relaxed">Pemanfaatan data potensi untuk peningkatan produksi kakao, cengkeh, nilam, dan perikanan dengan penyerapan pasar terjamin.</p>
                        </div>
                    </div>
                </div>
            </div>
        `;
        return;
    }

    // -------------------------------------------------------------
    // 13. PELAYANAN ONLINE (pelayanan-sku, pelayanan-domisili, pelayanan-ktp, pelayanan-kk, pelayanan-tidakmampu, pelayanan-akta, pelayanan-pengaduan, pelayanan-pst)
    // -------------------------------------------------------------
    if (menuKey === 'pelayanan') {
        let labelJenis = 'Surat Keterangan Usaha (SKU)';
        if (subKey === 'pelayanan-domisili') labelJenis = 'Surat Keterangan Domisili';
        if (subKey === 'pelayanan-ktp') labelJenis = 'Surat Pengantar KTP-el';
        if (subKey === 'pelayanan-kk') labelJenis = 'Surat Pengantar Kartu Keluarga';
        if (subKey === 'pelayanan-tidakmampu') labelJenis = 'Surat Keterangan Tidak Mampu (SKTM)';
        if (subKey === 'pelayanan-akta') labelJenis = 'Surat Pengantar Akta Kelahiran/Kematian';
        if (subKey === 'pelayanan-pengaduan') labelJenis = 'Formulir Aspirasi & Pengaduan Warga';
        if (subKey === 'pelayanan-pst') labelJenis = 'Konsultasi Pojok Statistik (PST) BPS';

        contentEl.innerHTML = `
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-6">
                <div class="border-b border-slate-100 pb-4 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Layanan Mandiri Warga</span>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900">${labelJenis}</h2>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Tiket Online</span>
                </div>

                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 flex items-center gap-3">
                    <span class="text-2xl">⚡</span>
                    <div>
                        <b>Layanan Cepat 1x24 Jam:</b> Setelah mengisi formulir ini, Anda akan memperoleh <b>Nomor Tiket Layanan</b> resmi yang dapat digunakan untuk mengambil surat di Kantor Desa atau dicetak langsung.
                    </div>
                </div>

                <form onsubmit="submitPelayananSurat(event)" class="space-y-4 text-xs">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Nomor Induk Kependudukan (NIK)</label>
                            <input type="text" id="suratNik" maxlength="16" required placeholder="16 digit NIK sesuai KTP..."
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 outline-none focus:border-[#D47D8C] focus:ring-2 focus:ring-emerald-100 font-medium">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Nama Lengkap Pemohon</label>
                            <input type="text" id="suratNama" required placeholder="Nama lengkap sesuai KTP..."
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 outline-none focus:border-[#D47D8C] focus:ring-2 focus:ring-emerald-100 font-medium">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Nomor WhatsApp / HP Aktif</label>
                            <input type="tel" required placeholder="08..."
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 outline-none focus:border-[#D47D8C] focus:ring-2 focus:ring-emerald-100 font-medium">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Dusun / RT Tempat Tinggal</label>
                            <input type="text" required placeholder="Misal: Dusun 01 RT 02..."
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 outline-none focus:border-[#D47D8C] focus:ring-2 focus:ring-emerald-100 font-medium">
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Keperluan / Keterangan Tambahan</label>
                        <textarea rows="3" required placeholder="Tuliskan keterangan detail permohonan atau jenis usaha yang dijalankan..."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 outline-none focus:border-[#D47D8C] focus:ring-2 focus:ring-emerald-100 font-medium"></textarea>
                    </div>

                    <input type="hidden" id="suratJenis" value="${labelJenis}">

                    <div class="pt-2 flex items-center justify-between">
                        <span class="text-[11px] text-slate-500">Gratis tanpa biaya administrasi (Bebas Pungli).</span>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#D47D8C] hover:bg-[#C36979] text-white font-black text-xs transition shadow-md flex items-center gap-2">
                            <span>Kirim Permohonan & Ambil Tiket</span> <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </form>
            </div>
        `;
        return;
    }

    // Default fallback
    contentEl.innerHTML = `
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-md space-y-4">
            <h3 class="text-base font-black text-slate-900">${menuKey.toUpperCase()} - ${subKey}</h3>
            <p class="text-xs text-slate-600">Halaman ini menyajikan informasi resmi Pemerintah ${d.name}.</p>
            <button type="button" onclick="selectVillageSubmenu('beranda', 'beranda', event)" class="px-4 py-2 rounded-xl bg-[#D47D8C] text-white text-xs font-bold">
                Kembali ke Beranda Desa
            </button>
        </div>
    `;
}

// ==============================================================
// 7. INTERACTIVE MODAL & SUBMISSION HANDLERS
// ==============================================================
function handleQuickServiceSubmit(e) {
    if (e && typeof e.preventDefault === 'function') e.preventDefault();
    if (typeof document === 'undefined') return;
    const nik = document.getElementById('quickNik')?.value || '';
    const nama = document.getElementById('quickNama')?.value || '';
    const jenis = document.getElementById('quickJenisSurat')?.value || '';

    selectVillageSubmenu('pelayanan', 'pelayanan-sku');
    setTimeout(() => {
        if (document.getElementById('suratNik')) document.getElementById('suratNik').value = nik;
        if (document.getElementById('suratNama')) document.getElementById('suratNama').value = nama;
        if (document.getElementById('suratJenis')) document.getElementById('suratJenis').value = jenis;
    }, 150);
}

function submitPelayananSurat(e) {
    if (e && typeof e.preventDefault === 'function') e.preventDefault();
    if (typeof document === 'undefined') return;
    const d = getActiveDesaData();
    const nama = document.getElementById('suratNama')?.value || 'Warga';
    const nik = document.getElementById('suratNik')?.value || '7408...';
    const jenis = document.getElementById('suratJenis')?.value || 'Surat Keterangan';
    const randomTicket = 'TIKET-' + d.key.toUpperCase() + '-2026-' + Math.floor(1000 + Math.random() * 9000);

    const modalHtml = `
        <div id="ticketSuccessModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-100 text-center space-y-4 animate-scaleUp">
                <div class="w-16 h-16 rounded-full bg-[#fce7f3] text-[#A84A5C] font-black text-2xl mx-auto flex items-center justify-center shadow-inner">
                    ✓
                </div>
                <div>
                    <span class="text-[10px] font-black uppercase text-[#A84A5C] tracking-wider">Pengajuan Berhasil Diterima</span>
                    <h3 class="text-xl font-black text-slate-900 mt-0.5">Nomor Tiket Layanan Mandiri</h3>
                </div>
                <div class="p-4 rounded-2xl bg-slate-900 text-[#f472b6] font-mono text-base font-black tracking-widest border border-slate-800 select-all">
                    ${randomTicket}
                </div>
                <div class="text-xs text-slate-600 text-left bg-slate-50 p-3.5 rounded-2xl space-y-1.5 border border-slate-200">
                    <div><b>Nama Pemohon:</b> ${nama}</div>
                    <div><b>NIK:</b> ${nik}</div>
                    <div><b>Jenis Surat:</b> ${jenis}</div>
                    <div><b>Status:</b> <span class="text-[#A84A5C] font-bold">Diproses Kasi Pelayanan ${d.name}</span></div>
                    <div><b>Estimasi Selesai:</b> 1 x 24 Jam Kerja</div>
                </div>
                <div class="flex gap-2 pt-2">
                    <button type="button" onclick="window.print()" class="flex-1 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs transition">
                        Cetak Bukti Tiket
                    </button>
                    <button type="button" onclick="closeTicketModal()" class="flex-1 py-2.5 rounded-xl bg-[#D47D8C] hover:bg-[#C36979] text-white font-bold text-xs transition shadow-md">
                        Selesai
                    </button>
                </div>
            </div>
        </div>
    `;

    const existingModal = document.getElementById('ticketSuccessModal');
    if (existingModal) existingModal.remove();
    document.body.insertAdjacentHTML('beforeend', modalHtml);
}

function closeTicketModal() {
    if (typeof document === 'undefined') return;
    const m = document.getElementById('ticketSuccessModal');
    if (m) m.remove();
    selectVillageSubmenu('beranda', 'beranda');
}

function previewVillageDoc(judul, nomor, tahun, desc) {
    if (typeof document === 'undefined') return;
    const modalHtml = `
        <div id="villageDocPreviewModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-4 max-h-[85vh] overflow-y-auto">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-xl bg-[#fdf2f8] text-[#A84A5C] font-bold flex items-center justify-center text-sm">📜</span>
                        <div>
                            <span class="text-[10px] font-black uppercase text-[#A84A5C]">Pratinjau Dokumen Resmi</span>
                            <h3 class="text-sm font-black text-slate-900 leading-tight">${nomor}</h3>
                        </div>
                    </div>
                    <button type="button" onclick="document.getElementById('villageDocPreviewModal').remove()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-sm">✕</button>
                </div>

                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-3 text-xs leading-relaxed text-slate-700">
                    <div class="text-center pb-2 border-b border-slate-200">
                        <div class="font-black text-sm uppercase">PEMERINTAH KABUPATEN KOLAKA UTARA</div>
                        <div class="font-bold text-xs uppercase">${getActiveDesaData().upperTitle}</div>
                        <div class="text-[10px] text-slate-500">${nomor} • TAHUN ${tahun}</div>
                    </div>
                    <p class="font-bold text-slate-900 text-center">${judul}</p>
                    <p>${desc}</p>
                    <p>Menimbang bahwa dalam rangka memberikan pelayanan berkualitas dan tertib administrasi, Pemerintah Desa menetapkan keputusan ini dengan mengacu pada peraturan perundang-undangan yang berlaku.</p>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('villageDocPreviewModal').remove()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs">Tutup</button>
                    <button type="button" onclick="downloadVillageMockDoc('${nomor}')" class="px-4 py-2 rounded-xl bg-[#D47D8C] hover:bg-[#C36979] text-white font-bold text-xs shadow-md">Unduh Dokumen Asli (PDF)</button>
                </div>
            </div>
        </div>
    `;
    const existing = document.getElementById('villageDocPreviewModal');
    if (existing) existing.remove();
    document.body.insertAdjacentHTML('beforeend', modalHtml);
}

function downloadVillageMockDoc(docNo) {
    if (typeof document === 'undefined') return;
    const d = getActiveDesaData();
    const blob = new Blob([
        `REPUBLIK INDONESIA\n` +
        `PEMERINTAH KABUPATEN KOLAKA UTARA\n` +
        `${d.upperTitle}\n` +
        `DOKUMEN RESMI: ${docNo}\n\n` +
        `Status: Terverifikasi BPS Kab. Kolaka Utara 2026\n` +
        `Penyelenggara: ${d.name}, Kec. ${d.kecamatan}\n`
    ], { type: 'text/plain;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `Dokumen_${d.key}_${docNo.replace(/[^a-zA-Z0-9]/g, '_')}.txt`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
}

function filterVillagePortalContent(query) {
    if (typeof document === 'undefined') return;
    const resultsContainer = document.getElementById('searchDropdownResults');
    if (!resultsContainer) return;
    if (!query || query.trim().length < 2) {
        resultsContainer.classList.add('hidden');
        return;
    }

    const q = query.toLowerCase().trim();
    const matches = [];

    const searchable = [
        { title: 'Surat Keterangan Usaha (SKU)', menu: 'pelayanan', sub: 'pelayanan-sku', category: 'Layanan' },
        { title: 'Surat Keterangan Domisili', menu: 'pelayanan', sub: 'pelayanan-domisili', category: 'Layanan' },
        { title: 'Pengantar KTP-el', menu: 'pelayanan', sub: 'pelayanan-ktp', category: 'Layanan' },
        { title: 'Pengantar Kartu Keluarga (KK)', menu: 'pelayanan', sub: 'pelayanan-kk', category: 'Layanan' },
        { title: 'Keterangan Tidak Mampu (SKTM)', menu: 'pelayanan', sub: 'pelayanan-tidakmampu', category: 'Layanan' },
        { title: 'Akta Kelahiran & Kematian', menu: 'pelayanan', sub: 'pelayanan-akta', category: 'Layanan' },
        { title: 'Pengaduan Warga & Aspirasi', menu: 'pelayanan', sub: 'pelayanan-pengaduan', category: 'Layanan' },
        { title: 'Pojok Statistik (PST) BPS', menu: 'pelayanan', sub: 'pelayanan-pst', category: 'Layanan' },
        { title: 'Infografis APBDes 2026', menu: 'apbdes', sub: 'apbdes-infografis', category: 'Keuangan' },
        { title: 'Rincian PADes, DD & ADD', menu: 'apbdes', sub: 'apbdes-rincian', category: 'Keuangan' },
        { title: 'Belanja Pembangunan & Sosial', menu: 'apbdes', sub: 'apbdes-belanja', category: 'Keuangan' },
        { title: 'Pertanggungjawaban APBDes', menu: 'apbdes', sub: 'apbdes-pertanggungjawaban', category: 'Keuangan' },
        { title: 'Visi & Misi Desa MADANI', menu: 'pemerintahan', sub: 'pem-visimisi', category: 'Pemerintahan' },
        { title: 'Profil Kepala Desa / Lurah', menu: 'pemerintahan', sub: 'pem-kades', category: 'Pemerintahan' },
        { title: 'Perangkat Desa & Aparatur (SOTK)', menu: 'pemerintahan', sub: 'pem-perangkat', category: 'Pemerintahan' },
        { title: 'Tugas Pokok & Fungsi (Tupoksi)', menu: 'pemerintahan', sub: 'pem-tupoksi', category: 'Pemerintahan' },
        { title: 'Badan Permusyawaratan Desa (BPD)', menu: 'pemerintahan', sub: 'pem-bpd', category: 'Pemerintahan' },
        { title: 'Wilayah Dusun & RT', menu: 'pemerintahan', sub: 'pem-wilayah', category: 'Pemerintahan' },
        { title: 'Peta Wilayah & Batas Dusun', menu: 'profil', sub: 'profil-peta', category: 'Profil' },
        { title: 'Demografi & Statistik Penduduk', menu: 'profil', sub: 'profil-demografi', category: 'Profil' },
        { title: 'Sejarah & Asal Usul Desa', menu: 'profil', sub: 'profil-sejarah', category: 'Profil' },
        { title: 'Produk Hukum Perdes & Perkades', menu: 'regulasi', sub: 'reg-perdes', category: 'Regulasi' },
        { title: 'Rancangan Perdes Uji Publik', menu: 'regulasi', sub: 'reg-rancangan', category: 'Regulasi' },
        { title: 'RPJMDes 2021-2027', menu: 'regulasi', sub: 'reg-rpjmdes', category: 'Regulasi' },
        { title: 'RKPDes Tahun 2026', menu: 'regulasi', sub: 'reg-rkpdes', category: 'Regulasi' },
        { title: 'Kerja Sama BPS & Universitas', menu: 'regulasi', sub: 'reg-kerjasama', category: 'Regulasi' },
        { title: 'Laporan Penyelenggaraan LPPD', menu: 'laporan', sub: 'lap-lppd', category: 'Laporan' },
        { title: 'LPPD Akhir Masa Jabatan', menu: 'laporan', sub: 'lap-akhir', category: 'Laporan' },
        { title: 'Rekap Presensi & Kehadiran Aparatur', menu: 'laporan', sub: 'lap-kehadiran', category: 'Laporan' },
        { title: 'Realisasi Anggaran & Kinerja', menu: 'laporan', sub: 'lap-realisasi', category: 'Laporan' },
        { title: 'Laporan Pembinaan Desa Cantik', menu: 'laporan', sub: 'lap-descan', category: 'Laporan' },
        { title: 'Profil PPID & Maklumat Informasi', menu: 'ppid', sub: 'ppid-profil', category: 'PPID' },
        { title: 'Daftar Informasi Publik Berkala', menu: 'ppid', sub: 'ppid-daftar', category: 'PPID' },
        { title: 'Form Permohonan Informasi Publik', menu: 'ppid', sub: 'ppid-form', category: 'PPID' },
        { title: 'Profil & Legalitas BUMDes', menu: 'bumdes', sub: 'bumdes-profil', category: 'BUMDes' },
        { title: 'Unit Usaha BUMDes', menu: 'bumdes', sub: 'bumdes-unit', category: 'BUMDes' },
        { title: 'Laporan Keuangan BUMDes', menu: 'bumdes', sub: 'bumdes-laporan', category: 'BUMDes' },
        { title: 'TP-PKK & Dasawisma', menu: 'lembaga', sub: 'lem-pkk', category: 'Kelembagaan' },
        { title: 'LPMD Pemberdayaan', menu: 'lembaga', sub: 'lem-lpmd', category: 'Kelembagaan' },
        { title: 'Karang Taruna Pemuda', menu: 'lembaga', sub: 'lem-karangtaruna', category: 'Kelembagaan' },
        { title: 'Posyandu & Kader Kesehatan', menu: 'lembaga', sub: 'lem-posyandu', category: 'Kelembagaan' },
        { title: 'Satlinmas & Trantibum', menu: 'lembaga', sub: 'lem-linmas', category: 'Kelembagaan' },
        { title: 'Kelompok Tani (Gapoktan)', menu: 'lembaga', sub: 'lem-poktan', category: 'Kelembagaan' },
        { title: 'Katalog Potensi & Wisata Lengkap', menu: 'wisata', sub: 'wisata-semua', category: 'Potensi' },
        { title: 'Adat Istiadat Mosehe Wonua', menu: 'budaya', sub: 'budaya-adat', category: 'Budaya' },
        { title: 'Seni Tari Lulo Tradisional', menu: 'budaya', sub: 'budaya-seni', category: 'Budaya' },
        { title: 'Kearifan Lokal Gotong Royong', menu: 'budaya', sub: 'budaya-kearifan', category: 'Budaya' },
        { title: 'Masterplan Kawasan MADANI', menu: 'masterplan', sub: 'mp-madani', category: 'Masterplan' },
        { title: 'Integrasi Statistik Presisi DESCAN', menu: 'masterplan', sub: 'mp-descan', category: 'Masterplan' },
        { title: 'Rencana Transformasi Digital', menu: 'masterplan', sub: 'mp-digital', category: 'Masterplan' }
    ];

    searchable.forEach(item => {
        if (item.title.toLowerCase().includes(q) || item.category.toLowerCase().includes(q)) {
            matches.push(item);
        }
    });

    if (matches.length > 0) {
        resultsContainer.innerHTML = matches.map(m => `
            <div onclick="selectVillageSubmenu('${m.menu}', '${m.sub}', event); document.getElementById('searchDropdownResults').classList.add('hidden');" class="p-2.5 rounded-xl hover:bg-[#fdf2f8] transition cursor-pointer flex items-center justify-between text-xs">
                <div>
                    <span class="text-[9px] font-black uppercase text-[#A84A5C] bg-[#fce7f3] px-1.5 py-0.5 rounded">${m.category}</span>
                    <div class="font-bold text-slate-800 mt-1">${m.title}</div>
                </div>
                <span class="text-[#A84A5C] font-bold">Buka →</span>
            </div>
        `).join('');
        resultsContainer.classList.remove('hidden');
    } else {
        resultsContainer.innerHTML = `
            <div class="p-3 text-center text-xs text-slate-400">
                Tidak ada informasi yang sesuai dengan kata kunci "${query}".
            </div>
        `;
        resultsContainer.classList.remove('hidden');
    }
}

function openOperatorDESCANPortal() {
    if (typeof switchNavMenu === 'function') {
        switchNavMenu('dashboard');
    }
}

function toggleOperatorDashboardModal() {
    openOperatorDESCANPortal();
}

function toggleVillageMobileNav() {
    if (typeof document === 'undefined') return;
    const el = document.getElementById('villageMobileNavContent');
    if (el) el.classList.toggle('hidden');
}

// Auto-run if container already exists on load
if (typeof document !== 'undefined') {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            const el = document.getElementById('desaTopHeaderWrapper');
            if (el && typeof currentPortalDesaKey !== 'undefined') {
                initVillageHeader(currentPortalDesaKey);
            }
        });
    } else {
        const el = document.getElementById('desaTopHeaderWrapper');
        if (el && typeof currentPortalDesaKey !== 'undefined') {
            initVillageHeader(currentPortalDesaKey);
        }
    }
}



// ==============================================================
// SISTEM DATA GRAFIK INTERAKTIF DESA (2 BAR: BAR GRAPH & PIE GRAPH)
// Sesuai Gambar Referensi 1 & Gambar Referensi 3
// ==============================================================

const VILLAGE_DETAILED_STATS = {
    lapolu: {
        name: 'Desa Lapolu',
        kec: 'Tiwu',
        totalJiwa: 1284,
        totalKk: 321,
        dusunCount: 3,
        kategori: {
            'umur-kategori': {
                title: 'Demografi Berdasar Umur (Kategori)',
                sub: 'Grafik Umur (Kategori)',
                labels: ['Anak-Anak (0 - 17 Th)', 'Dewasa (18 - 49 Th)', 'Tua (50 - 59 Th)', 'Tua Sekali (60+ Th)', 'Belum Mengisi'],
                values: [285, 612, 178, 111, 98],
                colors: ['#60a5fa', '#1e293b', '#4ade80', '#fb923c', '#818cf8']
            },
            'umur-rentang': {
                title: 'Demografi Berdasar Umur (Rentang)',
                sub: 'Grafik Rentang Usia Sensus Penduduk',
                labels: ['0 - 14 Th (Belum Produktif)', '15 - 24 Th (Usia Muda)', '25 - 54 Th (Produktif Utama)', '55 - 64 Th (Pra-Lansia)', '65+ Th (Lansia)'],
                values: [262, 263, 502, 146, 111],
                colors: ['#38bdf8', '#0ea5e9', '#be185d', '#f59e0b', '#64748b']
            },
            'pendidikan': {
                title: 'Distribusi Tingkat Pendidikan Dalam KK',
                sub: 'Grafik Jenjang Pendidikan Tertinggi yang Ditamatkan',
                labels: ['SD / Sederajat', 'SMP / Sederajat', 'SMA / SMK / MA', 'Diploma / Sarjana (D3/S1)', 'Tidak / Belum Sekolah'],
                values: [436, 359, 334, 103, 52],
                colors: ['#0284c7', '#0d9488', '#16a34a', '#ca8a04', '#94a3b8']
            },
            'pekerjaan': {
                title: 'Mata Pencaharian & Sektor Pekerjaan',
                sub: 'Grafik Distribusi Profesi dan Lapangan Usaha',
                labels: ['Petani Cengkeh & Kakao', 'Penyuling Minyak Atsiri (IKM)', 'Pedagang / Pengumpul', 'Ibu Rumah Tangga', 'Lainnya / Jasa'],
                values: [590, 411, 128, 103, 52],
                colors: ['#D47D8C', '#0284c7', '#d97706', '#7c3aed', '#64748b']
            },
            'status-perkawinan': {
                title: 'Komposisi Status Perkawinan Penduduk',
                sub: 'Grafik Status Pernikahan Administrasi Kependudukan',
                labels: ['Kawin / Menikah', 'Belum Kawin', 'Cerai Hidup', 'Cerai Mati'],
                values: [682, 512, 48, 42],
                colors: ['#be185d', '#3b82f6', '#f59e0b', '#ef4444']
            },
            'agama': {
                title: 'Komposisi Penduduk Menurut Agama',
                sub: 'Grafik Kerukunan Umat Beragama Desa',
                labels: ['Islam', 'Kristen Protestan', 'Katolik', 'Lainnya'],
                values: [1274, 10, 0, 0],
                colors: ['#D47D8C', '#0284c7', '#8b5cf6', '#f59e0b']
            },
            'jenis-kelamin': {
                title: 'Rasio Jenis Kelamin (Sex Ratio)',
                sub: 'Grafik Perbandingan Laki-Laki & Perempuan',
                labels: ['Laki-Laki', 'Perempuan'],
                values: [648, 636],
                colors: ['#005ea6', '#e11d48']
            },
            'golongan-darah': {
                title: 'Inventarisasi Golongan Darah Warga',
                sub: 'Grafik Kesiapsiagaan Donor Darah Desa',
                labels: ['Golongan A', 'Golongan B', 'Golongan AB', 'Golongan O', 'Belum Diketahui'],
                values: [265, 310, 115, 412, 182],
                colors: ['#ef4444', '#f97316', '#8b5cf6', '#be185d', '#94a3b8']
            },
            'dusun': {
                title: 'Distribusi Penduduk Menurut Dusun',
                sub: 'Grafik Sebaran Penduduk Tiap Wilayah Dusun',
                labels: ['Dusun I Cengkeh Indah', 'Dusun II Bukit Harapan', 'Dusun III Lembah Subur'],
                values: [452, 418, 414],
                colors: ['#D47D8C', '#0284c7', '#d97706']
            },
            'bantuan-sosial': {
                title: 'Penerima Bantuan Sosial Pemerintah',
                sub: 'Grafik Transparansi Keluarga Penerima Manfaat (KPM)',
                labels: ['Penerima PKH', 'Penerima BPNT Sembako', 'BLT Dana Desa', 'Bantuan Alsintan Cengkeh', 'Keluarga Mandiri (Non-Bansos)'],
                values: [42, 68, 35, 75, 101],
                colors: ['#dc2626', '#ea580c', '#ca8a04', '#16a34a', '#0284c7']
            },
            'komoditas': {
                title: 'Potensi Sektor Basis & Komoditas Unggulan',
                sub: 'Grafik Luas Perkebunan & Klaster Industri Desa',
                labels: ['Perkebunan Cengkeh (380 Ha)', 'Perkebunan Kakao (180 Ha)', 'IKM Minyak Atsiri (75 Unit)', 'Pertanian Hortikultura (45 Ha)', 'Peternakan Rakyat'],
                values: [380, 180, 75, 45, 30],
                colors: ['#D47D8C', '#be185d', '#d97706', '#0284c7', '#8b5cf6']
            }
        }
    },
    tanggeawo: {
        name: 'Desa Tanggeawo',
        kec: 'Tiwu',
        totalJiwa: 1342,
        totalKk: 342,
        dusunCount: 3,
        kategori: {
            'umur-kategori': {
                title: 'Demografi Berdasar Umur (Kategori)',
                sub: 'Grafik Umur (Kategori)',
                labels: ['Anak-Anak (0 - 17 Th)', 'Dewasa (18 - 49 Th)', 'Tua (50 - 59 Th)', 'Tua Sekali (60+ Th)', 'Belum Mengisi'],
                values: [298, 644, 182, 114, 104],
                colors: ['#60a5fa', '#1e293b', '#4ade80', '#fb923c', '#818cf8']
            },
            'umur-rentang': {
                title: 'Demografi Berdasar Umur (Rentang)',
                sub: 'Grafik Rentang Usia Sensus Penduduk',
                labels: ['0 - 14 Th', '15 - 24 Th', '25 - 54 Th', '55 - 64 Th', '65+ Th'],
                values: [275, 274, 524, 155, 114],
                colors: ['#38bdf8', '#0ea5e9', '#be185d', '#f59e0b', '#64748b']
            },
            'pendidikan': {
                title: 'Distribusi Tingkat Pendidikan Dalam KK',
                sub: 'Grafik Jenjang Pendidikan Tertinggi yang Ditamatkan',
                labels: ['SD / Sederajat', 'SMP / Sederajat', 'SMA / SMK / MA', 'Diploma / Sarjana (D3/S1)', 'Tidak / Belum Sekolah'],
                values: [462, 385, 342, 98, 55],
                colors: ['#0284c7', '#0d9488', '#16a34a', '#ca8a04', '#94a3b8']
            },
            'pekerjaan': {
                title: 'Mata Pencaharian & Sektor Pekerjaan',
                sub: 'Grafik Distribusi Profesi dan Lapangan Usaha',
                labels: ['Petani Kakao Sambung Pucuk', 'Petani Nilam & Cengkeh', 'Pedagang / UMKM', 'PNS / Guru / Medis', 'Lainnya / Jasa'],
                values: [684, 389, 115, 48, 106],
                colors: ['#D47D8C', '#0284c7', '#d97706', '#7c3aed', '#64748b']
            },
            'status-perkawinan': {
                title: 'Komposisi Status Perkawinan Penduduk',
                sub: 'Grafik Status Pernikahan Administrasi Kependudukan',
                labels: ['Kawin / Menikah', 'Belum Kawin', 'Cerai Hidup', 'Cerai Mati'],
                values: [718, 528, 52, 44],
                colors: ['#be185d', '#3b82f6', '#f59e0b', '#ef4444']
            },
            'agama': {
                title: 'Komposisi Penduduk Menurut Agama',
                sub: 'Grafik Kerukunan Umat Beragama Desa',
                labels: ['Islam', 'Kristen Protestan', 'Katolik', 'Lainnya'],
                values: [1335, 7, 0, 0],
                colors: ['#D47D8C', '#0284c7', '#8b5cf6', '#f59e0b']
            },
            'jenis-kelamin': {
                title: 'Rasio Jenis Kelamin (Sex Ratio)',
                sub: 'Grafik Perbandingan Laki-Laki & Perempuan',
                labels: ['Laki-Laki', 'Perempuan'],
                values: [680, 662],
                colors: ['#005ea6', '#e11d48']
            },
            'golongan-darah': {
                title: 'Inventarisasi Golongan Darah Warga',
                sub: 'Grafik Kesiapsiagaan Donor Darah Desa',
                labels: ['Golongan A', 'Golongan B', 'Golongan AB', 'Golongan O', 'Belum Diketahui'],
                values: [280, 325, 120, 427, 190],
                colors: ['#ef4444', '#f97316', '#8b5cf6', '#be185d', '#94a3b8']
            },
            'dusun': {
                title: 'Distribusi Penduduk Menurut Dusun',
                sub: 'Grafik Sebaran Penduduk Tiap Wilayah Dusun',
                labels: ['Dusun I Kakao Utama', 'Dusun II Harapan Tani', 'Dusun III Subur Makmur'],
                values: [468, 442, 432],
                colors: ['#D47D8C', '#0284c7', '#d97706']
            },
            'bantuan-sosial': {
                title: 'Penerima Bantuan Sosial Pemerintah',
                sub: 'Grafik Transparansi Keluarga Penerima Manfaat (KPM)',
                labels: ['Penerima PKH', 'Penerima BPNT Sembako', 'BLT Dana Desa', 'Bantuan Bibit Kakao', 'Keluarga Mandiri (Non-Bansos)'],
                values: [48, 72, 38, 85, 99],
                colors: ['#dc2626', '#ea580c', '#ca8a04', '#16a34a', '#0284c7']
            },
            'komoditas': {
                title: 'Potensi Sektor Basis & Komoditas Unggulan',
                sub: 'Grafik Luas Perkebunan & Klaster Industri Desa',
                labels: ['Perkebunan Kakao (420 Ha)', 'Perkebunan Nilam (65 Ha)', 'Pertanian Jagung & Horti', 'UMKM Gula Aren (16 Unit)', 'Peternakan Kambing'],
                values: [420, 65, 52, 16, 24],
                colors: ['#D47D8C', '#be185d', '#d97706', '#0284c7', '#8b5cf6']
            }
        }
    },
    mattirobulu: {
        name: 'Desa Mattiro Bulu',
        kec: 'Tiwu',
        totalJiwa: 856,
        totalKk: 324,
        dusunCount: 3,
        kategori: {
            'umur-kategori': {
                title: 'Demografi Berdasar Umur (Kategori)',
                sub: 'Grafik Umur (Kategori)',
                labels: ['Anak-Anak (0 - 17 Th)', 'Dewasa (18 - 49 Th)', 'Tua (50 - 59 Th)', 'Tua Sekali (60+ Th)', 'Belum Mengisi'],
                values: [192, 410, 118, 68, 68],
                colors: ['#60a5fa', '#1e293b', '#4ade80', '#fb923c', '#818cf8']
            },
            'umur-rentang': {
                title: 'Demografi Berdasar Umur (Rentang)',
                sub: 'Grafik Rentang Usia Sensus Penduduk',
                labels: ['0 - 14 Th', '15 - 24 Th', '25 - 54 Th', '55 - 64 Th', '65+ Th'],
                values: [175, 175, 335, 103, 68],
                colors: ['#38bdf8', '#0ea5e9', '#be185d', '#f59e0b', '#64748b']
            },
            'pendidikan': {
                title: 'Distribusi Tingkat Pendidikan Dalam KK',
                sub: 'Grafik Jenjang Pendidikan Tertinggi yang Ditamatkan',
                labels: ['SD / Sederajat', 'SMP / Sederajat', 'SMA / SMK / MA', 'Diploma / Sarjana (D3/S1)', 'Tidak / Belum Sekolah'],
                values: [312, 248, 195, 62, 39],
                colors: ['#0284c7', '#0d9488', '#16a34a', '#ca8a04', '#94a3b8']
            },
            'pekerjaan': {
                title: 'Mata Pencaharian & Sektor Pekerjaan',
                sub: 'Grafik Distribusi Profesi dan Lapangan Usaha',
                labels: ['Petani Cengkeh & Nilam', 'Penyuling Nilam (IKM)', 'Pedagang / UMKM', 'PNS / Guru', 'Lainnya / Jasa'],
                values: [462, 218, 75, 26, 75],
                colors: ['#D47D8C', '#0284c7', '#d97706', '#7c3aed', '#64748b']
            },
            'status-perkawinan': {
                title: 'Komposisi Status Perkawinan Penduduk',
                sub: 'Grafik Status Pernikahan Administrasi Kependudukan',
                labels: ['Kawin / Menikah', 'Belum Kawin', 'Cerai Hidup', 'Cerai Mati'],
                values: [468, 332, 30, 26],
                colors: ['#be185d', '#3b82f6', '#f59e0b', '#ef4444']
            },
            'agama': {
                title: 'Komposisi Penduduk Menurut Agama',
                sub: 'Grafik Kerukunan Umat Beragama Desa',
                labels: ['Islam', 'Kristen Protestan', 'Katolik', 'Lainnya'],
                values: [850, 6, 0, 0],
                colors: ['#D47D8C', '#0284c7', '#8b5cf6', '#f59e0b']
            },
            'jenis-kelamin': {
                title: 'Rasio Jenis Kelamin (Sex Ratio)',
                sub: 'Grafik Perbandingan Laki-Laki & Perempuan',
                labels: ['Laki-Laki', 'Perempuan'],
                values: [432, 424],
                colors: ['#005ea6', '#e11d48']
            },
            'golongan-darah': {
                title: 'Inventarisasi Golongan Darah Warga',
                sub: 'Grafik Kesiapsiagaan Donor Darah Desa',
                labels: ['Golongan A', 'Golongan B', 'Golongan AB', 'Golongan O', 'Belum Diketahui'],
                values: [178, 206, 76, 272, 124],
                colors: ['#ef4444', '#f97316', '#8b5cf6', '#be185d', '#94a3b8']
            },
            'dusun': {
                title: 'Distribusi Penduduk Menurut Dusun',
                sub: 'Grafik Sebaran Penduduk Tiap Wilayah Dusun',
                labels: ['Dusun I Bulu Indah', 'Dusun II Puncak Harapan', 'Dusun III Lembah Hijau'],
                values: [302, 280, 274],
                colors: ['#D47D8C', '#0284c7', '#d97706']
            },
            'bantuan-sosial': {
                title: 'Penerima Bantuan Sosial Pemerintah',
                sub: 'Grafik Transparansi Keluarga Penerima Manfaat (KPM)',
                labels: ['Penerima PKH', 'Penerima BPNT Sembako', 'BLT Dana Desa', 'Bantuan Alsintan Nilam', 'Keluarga Mandiri (Non-Bansos)'],
                values: [38, 56, 32, 45, 153],
                colors: ['#dc2626', '#ea580c', '#ca8a04', '#16a34a', '#0284c7']
            },
            'komoditas': {
                title: 'Potensi Sektor Basis & Komoditas Unggulan',
                sub: 'Grafik Luas Perkebunan & Klaster Industri Desa',
                labels: ['Perkebunan Cengkeh (240 Ha)', 'Perkebunan Nilam (95 Ha)', 'Penyulingan Nilam (20 Unit)', 'Hortikultura Sayur Dataran Tinggi', 'Perkebunan Kakao (80 Ha)'],
                values: [240, 95, 20, 35, 80],
                colors: ['#D47D8C', '#be185d', '#d97706', '#0284c7', '#8b5cf6']
            }
        }
    },
    kamisi: {
        name: 'Desa Kamisi',
        kec: 'Kodeoha',
        totalJiwa: 1576,
        totalKk: 394,
        dusunCount: 4,
        kategori: {
            'umur-kategori': {
                title: 'Demografi Berdasar Umur (Kategori)',
                sub: 'Grafik Umur (Kategori)',
                labels: ['Anak-Anak (0 - 17 Th)', 'Dewasa (18 - 49 Th)', 'Tua (50 - 59 Th)', 'Tua Sekali (60+ Th)', 'Belum Mengisi'],
                values: [348, 752, 218, 136, 122],
                colors: ['#60a5fa', '#1e293b', '#4ade80', '#fb923c', '#818cf8']
            },
            'umur-rentang': {
                title: 'Demografi Berdasar Umur (Rentang)',
                sub: 'Grafik Rentang Usia Sensus Penduduk',
                labels: ['0 - 14 Th', '15 - 24 Th', '25 - 54 Th', '55 - 64 Th', '65+ Th'],
                values: [322, 322, 616, 180, 136],
                colors: ['#38bdf8', '#0ea5e9', '#be185d', '#f59e0b', '#64748b']
            },
            'pendidikan': {
                title: 'Distribusi Tingkat Pendidikan Dalam KK',
                sub: 'Grafik Jenjang Pendidikan Tertinggi yang Ditamatkan',
                labels: ['SD / Sederajat', 'SMP / Sederajat', 'SMA / SMK / MA', 'Diploma / Sarjana (D3/S1)', 'Tidak / Belum Sekolah'],
                values: [535, 441, 410, 126, 64],
                colors: ['#0284c7', '#0d9488', '#16a34a', '#ca8a04', '#94a3b8']
            },
            'pekerjaan': {
                title: 'Mata Pencaharian & Sektor Pekerjaan',
                sub: 'Grafik Distribusi Profesi dan Lapangan Usaha',
                labels: ['Nelayan Tangkap & Teri', 'Petani Kakao & Kelapa', 'IKM Olahan Ikan & Rumput Laut', 'Pedagang Ikan / UMKM', 'PNS / Lainnya'],
                values: [693, 441, 221, 142, 79],
                colors: ['#D47D8C', '#0284c7', '#d97706', '#7c3aed', '#64748b']
            },
            'status-perkawinan': {
                title: 'Komposisi Status Perkawinan Penduduk',
                sub: 'Grafik Status Pernikahan Administrasi Kependudukan',
                labels: ['Kawin / Menikah', 'Belum Kawin', 'Cerai Hidup', 'Cerai Mati'],
                values: [842, 620, 60, 54],
                colors: ['#be185d', '#3b82f6', '#f59e0b', '#ef4444']
            },
            'agama': {
                title: 'Komposisi Penduduk Menurut Agama',
                sub: 'Grafik Kerukunan Umat Beragama Desa',
                labels: ['Islam', 'Kristen Protestan', 'Katolik', 'Lainnya'],
                values: [1568, 8, 0, 0],
                colors: ['#D47D8C', '#0284c7', '#8b5cf6', '#f59e0b']
            },
            'jenis-kelamin': {
                title: 'Rasio Jenis Kelamin (Sex Ratio)',
                sub: 'Grafik Perbandingan Laki-Laki & Perempuan',
                labels: ['Laki-Laki', 'Perempuan'],
                values: [796, 780],
                colors: ['#005ea6', '#e11d48']
            },
            'golongan-darah': {
                title: 'Inventarisasi Golongan Darah Warga',
                sub: 'Grafik Kesiapsiagaan Donor Darah Desa',
                labels: ['Golongan A', 'Golongan B', 'Golongan AB', 'Golongan O', 'Belum Diketahui'],
                values: [330, 380, 140, 502, 224],
                colors: ['#ef4444', '#f97316', '#8b5cf6', '#be185d', '#94a3b8']
            },
            'dusun': {
                title: 'Distribusi Penduduk Menurut Dusun',
                sub: 'Grafik Sebaran Penduduk Tiap Wilayah Dusun',
                labels: ['Dusun I Bahari', 'Dusun II Pantai Indah', 'Dusun III Sejahtera', 'Dusun IV Harapan Baru'],
                values: [416, 392, 408, 360],
                colors: ['#D47D8C', '#0284c7', '#d97706', '#6366f1']
            },
            'bantuan-sosial': {
                title: 'Penerima Bantuan Sosial Pemerintah',
                sub: 'Grafik Transparansi Keluarga Penerima Manfaat (KPM)',
                labels: ['Penerima PKH', 'Penerima BPNT Sembako', 'BLT Dana Desa', 'Bantuan Alat Tangkap Nelayan', 'Keluarga Mandiri (Non-Bansos)'],
                values: [52, 80, 42, 95, 125],
                colors: ['#dc2626', '#ea580c', '#ca8a04', '#16a34a', '#0284c7']
            },
            'komoditas': {
                title: 'Potensi Sektor Basis & Komoditas Unggulan',
                sub: 'Grafik Luas Perkebunan & Klaster Industri Desa',
                labels: ['Perikanan Tangkap & Teri (42 Perahu)', 'Perkebunan Kakao Pesisir (190 Ha)', 'Budidaya Rumput Laut (15 Ha)', 'IKM Olahan Ikan Asin (14 Unit)', 'Kelapa Dalam (60 Ha)'],
                values: [42, 190, 15, 14, 60],
                colors: ['#D47D8C', '#be185d', '#d97706', '#0284c7', '#8b5cf6']
            }
        }
    },
    koroha: {
        name: 'Desa Koroha',
        kec: 'Kodeoha',
        totalJiwa: 1482,
        totalKk: 372,
        dusunCount: 3,
        kategori: {
            'umur-kategori': {
                title: 'Demografi Berdasar Umur (Kategori)',
                sub: 'Grafik Umur (Kategori)',
                labels: ['Anak-Anak (0 - 17 Th)', 'Dewasa (18 - 49 Th)', 'Tua (50 - 59 Th)', 'Tua Sekali (60+ Th)', 'Belum Mengisi'],
                values: [330, 708, 204, 126, 114],
                colors: ['#60a5fa', '#1e293b', '#4ade80', '#fb923c', '#818cf8']
            },
            'umur-rentang': {
                title: 'Demografi Berdasar Umur (Rentang)',
                sub: 'Grafik Rentang Usia Sensus Penduduk',
                labels: ['0 - 14 Th', '15 - 24 Th', '25 - 54 Th', '55 - 64 Th', '65+ Th'],
                values: [304, 302, 580, 170, 126],
                colors: ['#38bdf8', '#0ea5e9', '#be185d', '#f59e0b', '#64748b']
            },
            'pendidikan': {
                title: 'Distribusi Tingkat Pendidikan Dalam KK',
                sub: 'Grafik Jenjang Pendidikan Tertinggi yang Ditamatkan',
                labels: ['SD / Sederajat', 'SMP / Sederajat', 'SMA / SMK / MA', 'Diploma / Sarjana (D3/S1)', 'Tidak / Belum Sekolah'],
                values: [504, 415, 385, 118, 60],
                colors: ['#0284c7', '#0d9488', '#16a34a', '#ca8a04', '#94a3b8']
            },
            'pekerjaan': {
                title: 'Mata Pencaharian & Sektor Pekerjaan',
                sub: 'Grafik Distribusi Profesi dan Lapangan Usaha',
                labels: ['Petani Kakao & Cengkeh', 'Nelayan Pesisir', 'IKM Hasil Kebun & Kelapa', 'Pedagang / UMKM', 'Lainnya / Jasa'],
                values: [652, 385, 192, 148, 105],
                colors: ['#D47D8C', '#0284c7', '#d97706', '#7c3aed', '#64748b']
            },
            'status-perkawinan': {
                title: 'Komposisi Status Perkawinan Penduduk',
                sub: 'Grafik Status Pernikahan Administrasi Kependudukan',
                labels: ['Kawin / Menikah', 'Belum Kawin', 'Cerai Hidup', 'Cerai Mati'],
                values: [792, 582, 58, 50],
                colors: ['#be185d', '#3b82f6', '#f59e0b', '#ef4444']
            },
            'agama': {
                title: 'Komposisi Penduduk Menurut Agama',
                sub: 'Grafik Kerukunan Umat Beragama Desa',
                labels: ['Islam', 'Kristen Protestan', 'Katolik', 'Lainnya'],
                values: [1475, 7, 0, 0],
                colors: ['#D47D8C', '#0284c7', '#8b5cf6', '#f59e0b']
            },
            'jenis-kelamin': {
                title: 'Rasio Jenis Kelamin (Sex Ratio)',
                sub: 'Grafik Perbandingan Laki-Laki & Perempuan',
                labels: ['Laki-Laki', 'Perempuan'],
                values: [748, 734],
                colors: ['#005ea6', '#e11d48']
            },
            'golongan-darah': {
                title: 'Inventarisasi Golongan Darah Warga',
                sub: 'Grafik Kesiapsiagaan Donor Darah Desa',
                labels: ['Golongan A', 'Golongan B', 'Golongan AB', 'Golongan O', 'Belum Diketahui'],
                values: [310, 355, 132, 474, 211],
                colors: ['#ef4444', '#f97316', '#8b5cf6', '#be185d', '#94a3b8']
            },
            'dusun': {
                title: 'Distribusi Penduduk Menurut Dusun',
                sub: 'Grafik Sebaran Penduduk Tiap Wilayah Dusun',
                labels: ['Dusun I Koroha Raya', 'Dusun II Pantai Subur', 'Dusun III Lembah Kakao'],
                values: [512, 488, 482],
                colors: ['#D47D8C', '#0284c7', '#d97706']
            },
            'bantuan-sosial': {
                title: 'Penerima Bantuan Sosial Pemerintah',
                sub: 'Grafik Transparansi Keluarga Penerima Manfaat (KPM)',
                labels: ['Penerima PKH', 'Penerima BPNT Sembako', 'BLT Dana Desa', 'Bantuan Bibit Sambung Pucuk', 'Keluarga Mandiri (Non-Bansos)'],
                values: [49, 76, 40, 88, 119],
                colors: ['#dc2626', '#ea580c', '#ca8a04', '#16a34a', '#0284c7']
            },
            'komoditas': {
                title: 'Potensi Sektor Basis & Komoditas Unggulan',
                sub: 'Grafik Luas Perkebunan & Klaster Industri Desa',
                labels: ['Kakao Sambung Pucuk (360 Ha)', 'Cengkeh Lereng Bukit (120 Ha)', 'Perikanan & Rumput Laut (25 Ha)', 'Kelapa Dalam (85 Ha)', 'IKM Olahan Pangan (12 Unit)'],
                values: [360, 120, 25, 85, 12],
                colors: ['#D47D8C', '#be185d', '#d97706', '#0284c7', '#8b5cf6']
            }
        }
    },
    malamala: {
        name: 'Kelurahan Mala-Mala',
        kec: 'Kodeoha',
        totalJiwa: 2194,
        totalKk: 669,
        dusunCount: 4,
        kategori: {
            'umur-kategori': {
                title: 'Demografi Berdasar Umur (Kategori)',
                sub: 'Grafik Umur (Kategori)',
                labels: ['Anak-Anak (0 - 17 Th)', 'Dewasa (18 - 49 Th)', 'Tua (50 - 59 Th)', 'Tua Sekali (60+ Th)', 'Belum Mengisi'],
                values: [486, 1054, 302, 184, 168],
                colors: ['#60a5fa', '#1e293b', '#4ade80', '#fb923c', '#818cf8']
            },
            'umur-rentang': {
                title: 'Demografi Berdasar Umur (Rentang)',
                sub: 'Grafik Rentang Usia Sensus Penduduk',
                labels: ['0 - 14 Th', '15 - 24 Th', '25 - 54 Th', '55 - 64 Th', '65+ Th'],
                values: [450, 448, 860, 252, 184],
                colors: ['#38bdf8', '#0ea5e9', '#be185d', '#f59e0b', '#64748b']
            },
            'pendidikan': {
                title: 'Distribusi Tingkat Pendidikan Dalam KK',
                sub: 'Grafik Jenjang Pendidikan Tertinggi yang Ditamatkan',
                labels: ['SD / Sederajat', 'SMP / Sederajat', 'SMA / SMK / MA', 'Diploma / Sarjana (D3/S1)', 'Tidak / Belum Sekolah'],
                values: [746, 614, 570, 186, 78],
                colors: ['#0284c7', '#0d9488', '#16a34a', '#ca8a04', '#94a3b8']
            },
            'pekerjaan': {
                title: 'Mata Pencaharian & Sektor Pekerjaan',
                sub: 'Grafik Distribusi Profesi dan Lapangan Usaha',
                labels: ['Pedagang / Jasa & UMKM', 'PNS / TNI / Polri / Guru', 'Petani Kakao & Holti', 'Nelayan Pesisir', 'Buruh / Karyawan'],
                values: [921, 307, 438, 285, 243],
                colors: ['#D47D8C', '#0284c7', '#d97706', '#7c3aed', '#64748b']
            },
            'status-perkawinan': {
                title: 'Komposisi Status Perkawinan Penduduk',
                sub: 'Grafik Status Pernikahan Administrasi Kependudukan',
                labels: ['Kawin / Menikah', 'Belum Kawin', 'Cerai Hidup', 'Cerai Mati'],
                values: [1174, 862, 88, 70],
                colors: ['#be185d', '#3b82f6', '#f59e0b', '#ef4444']
            },
            'agama': {
                title: 'Komposisi Penduduk Menurut Agama',
                sub: 'Grafik Kerukunan Umat Beragama Desa',
                labels: ['Islam', 'Kristen Protestan', 'Katolik', 'Lainnya'],
                values: [2176, 18, 0, 0],
                colors: ['#D47D8C', '#0284c7', '#8b5cf6', '#f59e0b']
            },
            'jenis-kelamin': {
                title: 'Rasio Jenis Kelamin (Sex Ratio)',
                sub: 'Grafik Perbandingan Laki-Laki & Perempuan',
                labels: ['Laki-Laki', 'Perempuan'],
                values: [1108, 1086],
                colors: ['#005ea6', '#e11d48']
            },
            'golongan-darah': {
                title: 'Inventarisasi Golongan Darah Warga',
                sub: 'Grafik Kesiapsiagaan Donor Darah Desa',
                labels: ['Golongan A', 'Golongan B', 'Golongan AB', 'Golongan O', 'Belum Diketahui'],
                values: [460, 526, 195, 701, 312],
                colors: ['#ef4444', '#f97316', '#8b5cf6', '#be185d', '#94a3b8']
            },
            'dusun': {
                title: 'Distribusi Penduduk Menurut Lingkungan',
                sub: 'Grafik Sebaran Penduduk Tiap Wilayah Lingkungan',
                labels: ['Lingkungan I Pasar Lama', 'Lingkungan II Bahari', 'Lingkungan III Perbukitan', 'Lingkungan IV Pelayanan'],
                values: [582, 554, 542, 516],
                colors: ['#D47D8C', '#0284c7', '#d97706', '#6366f1']
            },
            'bantuan-sosial': {
                title: 'Penerima Bantuan Sosial Pemerintah',
                sub: 'Grafik Transparansi Keluarga Penerima Manfaat (KPM)',
                labels: ['Penerima PKH', 'Penerima BPNT Sembako', 'BLT Kelurahan', 'Bantuan Modal UMKM', 'Keluarga Mandiri (Non-Bansos)'],
                values: [68, 110, 55, 120, 316],
                colors: ['#dc2626', '#ea580c', '#ca8a04', '#16a34a', '#0284c7']
            },
            'komoditas': {
                title: 'Potensi Sektor Basis & Komoditas Unggulan',
                sub: 'Grafik Luas Perkebunan & Klaster Industri Kelurahan',
                labels: ['Sentra Perdagangan & UMKM (140 Unit)', 'Perkebunan Kakao (210 Ha)', 'Industri Olahan Ikan (24 Unit)', 'Perikanan Tangkap (30 Perahu)', 'Jasa & Pergudangan'],
                values: [140, 210, 24, 30, 45],
                colors: ['#D47D8C', '#be185d', '#d97706', '#0284c7', '#8b5cf6']
            }
        }
    }
};

let currentDesaChartType = 'bar';
let currentDesaChartCategory = 'umur-kategori';
let currentDesaChartInstance = null;
let currentDesaPortalChartInstance = null;

function renderDesaInteractiveChart(villageKey, categoryKey, chartType) {
    if (villageKey) {
        window.currentTargetVillage = villageKey;
        window.currentVillageKey = villageKey;
    }
    const vKey = villageKey || window.currentTargetVillage || window.currentVillageKey || 'lapolu';
    const cKey = categoryKey || currentDesaChartCategory || 'umur-kategori';
    const cType = chartType || currentDesaChartType || 'bar';

    currentDesaChartCategory = cKey;
    currentDesaChartType = cType;

    const vStats = VILLAGE_DETAILED_STATS[vKey] || VILLAGE_DETAILED_STATS.lapolu;
    const catData = vStats.kategori[cKey] || vStats.kategori['umur-kategori'];

    // List of targets: Main Dashboard (#view-dashboard) and Village Portal (#view-portal-desa)
    const targets = [
        {
            canvasId: 'desaGraphicCanvas',
            chipsId: 'desaChartSummaryChips',
            titleId: 'desaChartMainTitle',
            subId: 'desaChartSubTitle',
            vNameId: 'desaChartActiveVillageName',
            vJiwaId: 'desaChartTotalJiwaBadge',
            vKkId: 'desaChartTotalKkBadge',
            bannerPillId: 'bannerActiveDesaPill',
            btnBarId: 'btnToggleBarGraph',
            btnPieId: 'btnTogglePieGraph',
            pillPrefix: 'btnPill-',
            catPrefix: 'catBtn-',
            getInst: () => currentDesaChartInstance,
            setInst: (inst) => { currentDesaChartInstance = inst; }
        },
        {
            canvasId: 'portalDesaGraphicCanvas',
            chipsId: 'portalDesaChartSummaryChips',
            titleId: 'portalDesaChartMainTitle',
            subId: 'portalDesaChartSubTitle',
            vNameId: 'portalDesaChartActiveVillageName',
            vJiwaId: 'portalDesaChartTotalJiwaBadge',
            vKkId: 'portalDesaChartTotalKkBadge',
            bannerPillId: 'portalBannerActiveDesaPill',
            btnBarId: 'portalBtnToggleBarGraph',
            btnPieId: 'portalBtnTogglePieGraph',
            pillPrefix: 'portalBtnPill-',
            catPrefix: 'portalCatBtn-',
            getInst: () => currentDesaPortalChartInstance,
            setInst: (inst) => { currentDesaPortalChartInstance = inst; }
        }
    ];

    targets.forEach(t => {
        // 1. Text & Titles
        const titleEl = document.getElementById(t.titleId);
        const subEl = document.getElementById(t.subId);
        const vNameBadge = document.getElementById(t.vNameId);
        const totalJiwaBadge = document.getElementById(t.vJiwaId);
        const totalKkBadge = document.getElementById(t.vKkId);
        const bannerDesaPill = document.getElementById(t.bannerPillId);

        if (titleEl) titleEl.textContent = catData.title;
        if (vNameBadge) vNameBadge.textContent = vStats.name;
        if (totalJiwaBadge) totalJiwaBadge.textContent = vStats.totalJiwa.toLocaleString('id-ID');
        if (totalKkBadge) totalKkBadge.textContent = vStats.totalKk.toLocaleString('id-ID');
        if (bannerDesaPill) bannerDesaPill.textContent = `${vStats.name.toUpperCase()} (KEC. ${vStats.kec.toUpperCase()})`;

        // 2. Toggle Buttons
        const btnBar = document.getElementById(t.btnBarId);
        const btnPie = document.getElementById(t.btnPieId);

        if (btnBar && btnPie) {
            if (cType === 'bar') {
                btnBar.className = 'px-4 py-2 rounded-xl text-xs font-black transition-all flex items-center gap-1.5 border border-[#D47D8C] bg-[#D47D8C] text-white shadow-md cursor-pointer';
                btnPie.className = 'px-4 py-2 rounded-xl text-xs font-black transition-all flex items-center gap-1.5 border border-transparent bg-transparent text-slate-600 hover:text-[#A84A5C] hover:bg-white cursor-pointer';
            } else {
                btnPie.className = 'px-4 py-2 rounded-xl text-xs font-black transition-all flex items-center gap-1.5 border border-[#D47D8C] bg-[#D47D8C] text-white shadow-md cursor-pointer';
                btnBar.className = 'px-4 py-2 rounded-xl text-xs font-black transition-all flex items-center gap-1.5 border border-transparent bg-transparent text-slate-600 hover:text-[#A84A5C] hover:bg-white cursor-pointer';
            }
        }

        // 3. Pills in Banner
        const pubPills = ['dusun', 'umur-rentang', 'pendidikan', 'umur-kategori', 'pekerjaan', 'status-perkawinan', 'agama', 'jenis-kelamin'];
        pubPills.forEach(pillKey => {
            const pillBtn = document.getElementById(t.pillPrefix + pillKey);
            if (pillBtn) {
                if (pillKey === cKey) {
                    pillBtn.className = 'btn-pub-pill active group';
                } else {
                    pillBtn.className = 'btn-pub-pill group';
                }
            }
        });

        // 4. Sidebar Category Buttons
        const allCatKeys = ['umur-rentang', 'umur-kategori', 'pendidikan', 'pekerjaan', 'status-perkawinan', 'agama', 'jenis-kelamin', 'golongan-darah', 'dusun', 'bantuan-sosial', 'komoditas'];
        allCatKeys.forEach(k => {
            const catBtn = document.getElementById(t.catPrefix + k);
            if (catBtn) {
                if (k === cKey) {
                    catBtn.className = 'chart-cat-item active';
                } else {
                    catBtn.className = 'chart-cat-item';
                }
            }
        });

        // 5. Canvas Chart.js
        const canvas = document.getElementById(t.canvasId);
        if (canvas && typeof Chart !== 'undefined') {
            const oldInst = t.getInst();
            if (oldInst) {
                try { oldInst.destroy(); } catch (e) {}
            }

            const ctx = canvas.getContext('2d');
            const isBar = (cType === 'bar');
            let newChart;

            if (isBar) {
                newChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: catData.labels,
                        datasets: [{
                            label: 'Jumlah (Jiwa)',
                            data: catData.values,
                            backgroundColor: catData.colors,
                            borderColor: '#ffffff',
                            borderWidth: 2,
                            borderRadius: 8,
                            maxBarThickness: 65
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: { duration: 600 },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0f172a',
                                titleFont: { size: 13, weight: 'bold' },
                                bodyFont: { size: 12 },
                                padding: 12,
                                cornerRadius: 10,
                                callbacks: {
                                    label: function(context) {
                                        const val = context.raw;
                                        const total = catData.values.reduce((a, b) => a + b, 0);
                                        const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
                                        return ` ${val.toLocaleString('id-ID')} (${pct}%)`;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: {
                                    font: { size: 10.5, weight: 'bold' },
                                    color: '#334155'
                                }
                            },
                            y: {
                                grid: { color: '#f1f5f9' },
                                ticks: {
                                    font: { size: 10, weight: '600' },
                                    color: '#64748b',
                                    callback: v => v >= 1000 ? (v/1000) + 'k' : v
                                }
                            }
                        }
                    }
                });
            } else {
                newChart = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: catData.labels,
                        datasets: [{
                            data: catData.values,
                            backgroundColor: catData.colors,
                            borderColor: '#ffffff',
                            borderWidth: 3,
                            hoverOffset: 12
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: { duration: 600 },
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    boxWidth: 14,
                                    padding: 14,
                                    font: { size: 11, weight: 'bold' },
                                    color: '#1e293b'
                                }
                            },
                            tooltip: {
                                backgroundColor: '#0f172a',
                                titleFont: { size: 13, weight: 'bold' },
                                bodyFont: { size: 12 },
                                padding: 12,
                                cornerRadius: 10,
                                callbacks: {
                                    label: function(context) {
                                        const val = context.raw;
                                        const total = catData.values.reduce((a, b) => a + b, 0);
                                        const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
                                        return ` ${context.label}: ${val.toLocaleString('id-ID')} (${pct}%)`;
                                    }
                                }
                            }
                        },
                        cutout: '52%'
                    }
                });
            }
            t.setInst(newChart);
        }

        // 6. Chips Summary
        const chipsContainer = document.getElementById(t.chipsId);
        if (chipsContainer) {
            const total = catData.values.reduce((a, b) => a + b, 0);
            chipsContainer.innerHTML = catData.labels.map((lbl, idx) => {
                const val = catData.values[idx] || 0;
                const pct = total > 0 ? ((val / total) * 100).toFixed(1) : 0;
                const color = catData.colors[idx] || '#be185d';
                return `
                    <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/90 flex flex-col justify-between hover:bg-slate-100 transition">
                        <div class="flex items-center gap-1.5 mb-1">
                            <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: ${color}"></span>
                            <span class="text-[11px] font-bold text-slate-700 truncate" title="${lbl}">${lbl}</span>
                        </div>
                        <div class="flex items-baseline justify-between mt-1">
                            <span class="text-sm font-black text-slate-900">${val.toLocaleString('id-ID')}</span>
                            <span class="text-[10.5px] font-extrabold text-[#A84A5C] bg-[#fdf2f8] px-1.5 py-0.2 rounded border border-[#fbcfe8]">${pct}%</span>
                        </div>
                    </div>
                `;
            }).join('');
        }
    });
}

function switchDesaChartType(type) {
    currentDesaChartType = type;
    renderDesaInteractiveChart(window.currentTargetVillage, currentDesaChartCategory, type);
}

function selectDesaChartCategory(categoryKey) {
    currentDesaChartCategory = categoryKey;
    renderDesaInteractiveChart(window.currentTargetVillage, categoryKey, currentDesaChartType);
    
    // Smooth scroll ke area grafik jika diklik dari banner publikasi
    const chartCard = document.getElementById('sectionDataGrafikDesa') || document.getElementById('portalSectionDataGrafikDesa');
    if (chartCard && window.innerWidth < 1024) {
        chartCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

// Global expose
window.VILLAGE_DETAILED_STATS = VILLAGE_DETAILED_STATS;
window.renderDesaInteractiveChart = renderDesaInteractiveChart;
window.switchDesaChartType = switchDesaChartType;
window.selectDesaChartCategory = selectDesaChartCategory;


// ==============================================================
// 10. DEDICATED FULL-WIDTH VILLAGE PORTAL CONTROLLER (KELOPAK 02)
// ==============================================================
function openDedicatedVillagePortal(desaKey = 'lapolu') {
    currentPortalDesaKey = desaKey;
    currentPortalActiveMenu = 'profil';
    currentPortalActiveSub = 'profil';

    const landing = document.getElementById('mainPortalLanding') || document.querySelector('main');
    const dedicatedView = document.getElementById('view-portal-profil-desa');
    const topNav = document.getElementById('mainDescanNavbar') || document.querySelector('header');

    if (landing) landing.style.display = 'none';
    if (topNav) topNav.style.display = 'none';

    if (dedicatedView) {
        dedicatedView.classList.remove('hidden');
        dedicatedView.style.display = 'block';
        initVillageHeader(desaKey, 'dedicatedVillageHeaderWrapper');
        renderVillageMainLayout(desaKey, 'profil', 'profil');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    } else {
        // Fallback: navigate to dedicated page or switch tab
        window.location.href = '/desacan-menu';
    }
}

function closeDedicatedVillagePortal() {
    const landing = document.getElementById('mainPortalLanding') || document.querySelector('main');
    const dedicatedView = document.getElementById('view-portal-profil-desa');
    const topNav = document.getElementById('mainDescanNavbar') || document.querySelector('header');

    if (dedicatedView) {
        dedicatedView.classList.add('hidden');
        dedicatedView.style.display = 'none';
    }
    if (landing) landing.style.display = '';
    if (topNav) topNav.style.display = '';

    const statSec = document.getElementById('statistik-penduduk');
    if (statSec) {
        statSec.scrollIntoView({ behavior: 'smooth' });
    } else {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

function switchDedicatedVillage(desaKey) {
    currentPortalDesaKey = desaKey;
    initVillageHeader(desaKey, 'dedicatedVillageHeaderWrapper');
    renderVillageMainLayout(desaKey, currentPortalActiveMenu || 'profil', currentPortalActiveSub || 'profil');
    const selector = document.getElementById('villagePortalSwitcherSelect');
    if (selector) selector.value = desaKey;
}

function handleCommentSubmit(event) {
    if (event) event.preventDefault();
    const commentBox = document.getElementById('commentSuccessToast');
    if (commentBox) {
        commentBox.classList.remove('hidden');
        setTimeout(() => commentBox.classList.add('hidden'), 5000);
    } else {
        alert('Terima kasih! Komentar Anda telah terkirim dan akan ditinjau oleh Administrator.');
    }
    event.target.reset();
}

function switchAgendaTab(tabKey) {
    const btnBaru = document.getElementById('tabAgendaBaru');
    const btnLama = document.getElementById('tabAgendaLama');
    const content = document.getElementById('agendaContentList');
    if (!content) return;
    const d = getActiveDesaData();

    if (tabKey === 'baru') {
        if (btnBaru) {
            btnBaru.className = 'flex-1 py-2.5 text-center text-[#A84A5C] border-b-2 border-[#D47D8C] bg-white font-bold';
        }
        if (btnLama) {
            btnLama.className = 'flex-1 py-2.5 text-center text-slate-500 hover:text-slate-800 font-bold';
        }
        content.innerHTML = `
            <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1">
                <div class="flex items-center gap-1.5 text-[#A84A5C] font-extrabold">
                    <i class="bi bi-calendar-event"></i>
                    <span>30 Oktober 2026</span>
                </div>
                <div class="font-bold text-slate-900 leading-snug">Kunjungan Peserta Pelatihan Balai Pemerintah Desa</div>
                <div class="text-[11px] text-slate-500">Waktu: 09:00 WITA • Lokasi: Balai Pertemuan Desa</div>
            </div>
            <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1">
                <div class="flex items-center gap-1.5 text-[#A84A5C] font-extrabold">
                    <i class="bi bi-calendar-event"></i>
                    <span>15 November 2026</span>
                </div>
                <div class="font-bold text-slate-900 leading-snug">Sosialisasi Pembinaan Statistik Sektoral BPS DESCAN</div>
                <div class="text-[11px] text-slate-500">Waktu: 08:30 WITA • Lokasi: Kantor Desa ${d.name}</div>
            </div>
            <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1">
                <div class="flex items-center gap-1.5 text-[#A84A5C] font-extrabold">
                    <i class="bi bi-calendar-event"></i>
                    <span>22 Desember 2026</span>
                </div>
                <div class="font-bold text-slate-900 leading-snug">Musyawarah Perencanaan Pembangunan Desa (Musrenbangdes)</div>
                <div class="text-[11px] text-slate-500">Waktu: 10:00 WITA • Lokasi: Aula Serbaguna</div>
            </div>
        `;
    } else {
        if (btnLama) {
            btnLama.className = 'flex-1 py-2.5 text-center text-[#A84A5C] border-b-2 border-[#D47D8C] bg-white font-bold';
        }
        if (btnBaru) {
            btnBaru.className = 'flex-1 py-2.5 text-center text-slate-500 hover:text-slate-800 font-bold';
        }
        content.innerHTML = `
            <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1 opacity-80">
                <div class="flex items-center gap-1.5 text-slate-500 font-extrabold">
                    <i class="bi bi-calendar-check"></i>
                    <span>10 September 2026 (Selesai)</span>
                </div>
                <div class="font-bold text-slate-800 leading-snug">Bimbingan Teknis Metadata Statistik Desa Cantik</div>
                <div class="text-[11px] text-slate-500">Waktu: 09:00 WITA • BPS Kabupaten Kolaka Utara</div>
            </div>
            <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-1 opacity-80">
                <div class="flex items-center gap-1.5 text-slate-500 font-extrabold">
                    <i class="bi bi-calendar-check"></i>
                    <span>14 Agustus 2026 (Selesai)</span>
                </div>
                <div class="font-bold text-slate-800 leading-snug">Rembuk Stunting &amp; Verifikasi Data Balita Terintegrasi</div>
                <div class="text-[11px] text-slate-500">Waktu: 08:30 WITA • Posyandu Desa ${d.name}</div>
            </div>
        `;
    }
}
