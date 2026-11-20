<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Material;

class PelajaranLainSeeder extends Seeder
{
    public function run(): void
    {
        $data = [

            'Fisika' => [
                '10' => [
                    [
                        'Besaran, Satuan, dan Pengukuran',
                        'Fisika mempelajari gejala alam melalui pengamatan dan pengukuran. Besaran adalah sesuatu yang dapat diukur dan dinyatakan dengan angka serta satuan.',
                        [
                            ['Besaran pokok', 'Besaran dasar yang satuannya telah ditetapkan.', 'Panjang, massa, waktu'],
                            ['Besaran turunan', 'Besaran yang dibentuk dari besaran pokok.', 'Kecepatan, luas, volume'],
                            ['Alat ukur', 'Alat untuk mendapatkan hasil pengukuran.', 'Mistar, neraca, stopwatch'],
                        ],
                        'Seorang siswa mengukur panjang meja sebesar 120 cm. Dalam satuan SI, panjang tersebut adalah 1,2 meter.'
                    ],
                    [
                        'Gerak Lurus',
                        'Gerak lurus adalah gerakan benda pada lintasan berbentuk garis lurus. Gerak dapat dianalisis berdasarkan jarak, perpindahan, kecepatan, dan percepatan.',
                        [
                            ['Jarak', 'Panjang seluruh lintasan yang ditempuh.', 'Meter (m)'],
                            ['Perpindahan', 'Perubahan posisi dari titik awal ke titik akhir.', 'Meter (m)'],
                            ['Kecepatan', 'Perpindahan setiap satuan waktu.', 'm/s'],
                            ['Percepatan', 'Perubahan kecepatan setiap satuan waktu.', 'm/s²'],
                        ],
                        'Mobil bergerak sejauh 100 meter selama 5 detik. Kelajuan rata-ratanya adalah 100 ÷ 5 = 20 m/s.'
                    ],
                    [
                        'Hukum Newton dan Penerapannya',
                        'Hukum Newton menjelaskan hubungan antara gaya, massa, dan gerak benda. Konsep ini digunakan untuk memahami pergerakan benda dalam kehidupan sehari-hari.',
                        [
                            ['Hukum I', 'Benda mempertahankan keadaan geraknya jika resultan gaya nol.', 'Inersia'],
                            ['Hukum II', 'Percepatan dipengaruhi gaya dan massa benda.', 'F = m × a'],
                            ['Hukum III', 'Setiap aksi memiliki reaksi yang sama besar dan berlawanan arah.', 'Aksi dan reaksi'],
                        ],
                        'Benda bermassa 2 kg diberi gaya 10 N. Percepatannya adalah a = F/m = 10/2 = 5 m/s².'
                    ],
                ],

                '11' => [
                    [
                        'Usaha dan Energi',
                        'Usaha dalam fisika merupakan perpindahan energi akibat gaya yang bekerja pada benda. Energi adalah kemampuan untuk melakukan usaha.',
                        [
                            ['Usaha', 'Hasil perkalian gaya dan perpindahan searah gaya.', 'W = F × s'],
                            ['Energi kinetik', 'Energi yang dimiliki benda karena bergerak.', 'Ek = ½mv²'],
                            ['Energi potensial', 'Energi karena posisi atau ketinggian benda.', 'Ep = mgh'],
                        ],
                        'Benda didorong dengan gaya 20 N sejauh 3 meter. Usaha yang dilakukan adalah 20 × 3 = 60 joule.'
                    ],
                    [
                        'Fluida',
                        'Fluida merupakan zat yang dapat mengalir, meliputi zat cair dan gas. Fluida memberikan tekanan dan dapat mengalami perubahan akibat gaya.',
                        [
                            ['Massa jenis', 'Perbandingan massa terhadap volume.', 'ρ = m/V'],
                            ['Tekanan hidrostatis', 'Tekanan zat cair yang bertambah seiring kedalaman.', 'P = ρgh'],
                            ['Hukum Archimedes', 'Benda dalam fluida memperoleh gaya ke atas.', 'Gaya apung'],
                            ['Hukum Pascal', 'Tekanan pada fluida tertutup diteruskan ke segala arah.', 'Dongkrak hidrolik'],
                        ],
                        'Kapal dapat mengapung karena memperoleh gaya ke atas dari air yang menyeimbangkan berat kapal.'
                    ],
                    [
                        'Gelombang dan Bunyi',
                        'Gelombang adalah getaran yang merambat dan membawa energi. Bunyi merupakan gelombang mekanik yang membutuhkan medium untuk merambat.',
                        [
                            ['Amplitudo', 'Simpangan maksimum gelombang.', 'Meter (m)'],
                            ['Frekuensi', 'Jumlah getaran setiap detik.', 'Hertz (Hz)'],
                            ['Periode', 'Waktu untuk satu getaran.', 'Sekon (s)'],
                            ['Panjang gelombang', 'Jarak antara dua titik sefase berurutan.', 'Meter (m)'],
                        ],
                        'Garpu tala bergetar 20 kali dalam 2 detik. Frekuensinya adalah 20 ÷ 2 = 10 Hz.'
                    ],
                ],

                '12' => [
                    [
                        'Listrik Statis',
                        'Listrik statis mempelajari muatan listrik yang berada dalam keadaan relatif diam. Muatan listrik dapat menimbulkan gaya tarik atau tolak.',
                        [
                            ['Muatan positif', 'Muatan yang kekurangan elektron.', 'Proton'],
                            ['Muatan negatif', 'Muatan yang kelebihan elektron.', 'Elektron'],
                            ['Hukum Coulomb', 'Gaya listrik dipengaruhi besar muatan dan jarak.', 'F = k|q1q2|/r²'],
                        ],
                        'Balon yang digosokkan pada rambut dapat menarik potongan kertas kecil karena terjadi perpindahan muatan listrik.'
                    ],
                    [
                        'Listrik Dinamis',
                        'Listrik dinamis membahas aliran muatan listrik melalui penghantar. Besaran pentingnya meliputi arus, tegangan, dan hambatan.',
                        [
                            ['Arus listrik', 'Banyaknya muatan yang mengalir setiap waktu.', 'I = Q/t'],
                            ['Tegangan', 'Perbedaan potensial listrik.', 'Volt (V)'],
                            ['Hambatan', 'Hambatan terhadap aliran arus listrik.', 'Ohm (Ω)'],
                            ['Hukum Ohm', 'Hubungan tegangan, arus, dan hambatan.', 'V = I × R'],
                        ],
                        'Rangkaian memiliki tegangan 12 V dan hambatan 4 Ω. Arus yang mengalir adalah 12 ÷ 4 = 3 A.'
                    ],
                    [
                        'Induksi Elektromagnetik',
                        'Induksi elektromagnetik adalah peristiwa timbulnya gaya gerak listrik akibat perubahan fluks magnetik pada suatu kumparan.',
                        [
                            ['Fluks magnetik', 'Ukuran banyaknya medan magnet yang menembus bidang.', 'Weber (Wb)'],
                            ['Hukum Faraday', 'GGL induksi dipengaruhi perubahan fluks magnetik.', 'GGL induksi'],
                            ['Hukum Lenz', 'Arah arus induksi menentang perubahan penyebabnya.', 'Arah induksi'],
                        ],
                        'Generator menghasilkan listrik ketika kumparan diputar dalam medan magnet sehingga terjadi perubahan fluks magnetik.'
                    ],
                ],
            ],

            'Kimia' => [
                '10' => [
                    [
                        'Struktur Atom',
                        'Atom merupakan partikel dasar penyusun materi. Atom tersusun atas proton, neutron, dan elektron yang memiliki sifat serta posisi berbeda.',
                        [
                            ['Proton', 'Partikel bermuatan positif.', 'Berada di inti atom'],
                            ['Neutron', 'Partikel tidak bermuatan.', 'Berada di inti atom'],
                            ['Elektron', 'Partikel bermuatan negatif.', 'Berada di sekitar inti'],
                            ['Nomor atom', 'Jumlah proton dalam inti atom.', 'Z'],
                            ['Nomor massa', 'Jumlah proton dan neutron.', 'A'],
                        ],
                        'Atom natrium memiliki nomor atom 11. Artinya, atom natrium memiliki 11 proton.'
                    ],
                    [
                        'Sistem Periodik Unsur',
                        'Sistem periodik unsur menyusun unsur kimia berdasarkan kenaikan nomor atom dan kemiripan sifat. Tabel periodik membantu mempelajari karakteristik setiap unsur.',
                        [
                            ['Periode', 'Baris mendatar dalam tabel periodik.', 'Menunjukkan kulit elektron'],
                            ['Golongan', 'Kolom tegak dalam tabel periodik.', 'Kemiripan sifat unsur'],
                            ['Logam', 'Umumnya menghantarkan listrik dan panas.', 'Besi, tembaga'],
                            ['Nonlogam', 'Umumnya tidak menghantarkan listrik dengan baik.', 'Oksigen, karbon'],
                        ],
                        'Natrium (Na) berada pada golongan 1 dan periode 3 dalam tabel periodik.'
                    ],
                    [
                        'Ikatan Kimia',
                        'Ikatan kimia merupakan gaya yang mengikat atom-atom sehingga membentuk molekul atau senyawa yang lebih stabil.',
                        [
                            ['Ikatan ion', 'Terjadi karena perpindahan elektron.', 'NaCl'],
                            ['Ikatan kovalen', 'Terjadi karena pemakaian pasangan elektron bersama.', 'H₂O'],
                            ['Ikatan logam', 'Terjadi antara atom logam dengan elektron yang bergerak bebas.', 'Fe dan Cu'],
                        ],
                        'Natrium melepaskan satu elektron dan klorin menerima satu elektron sehingga terbentuk senyawa NaCl.'
                    ],
                ],

                '11' => [
                    [
                        'Hidrokarbon',
                        'Hidrokarbon merupakan senyawa organik yang hanya tersusun dari unsur karbon dan hidrogen. Senyawa ini banyak ditemukan dalam bahan bakar.',
                        [
                            ['Alkana', 'Hidrokarbon dengan ikatan tunggal.', 'CnH2n+2'],
                            ['Alkena', 'Hidrokarbon yang memiliki ikatan rangkap dua.', 'CnH2n'],
                            ['Alkuna', 'Hidrokarbon yang memiliki ikatan rangkap tiga.', 'CnH2n-2'],
                        ],
                        'Metana (CH₄) merupakan contoh alkana paling sederhana dan menjadi salah satu komponen utama gas alam.'
                    ],
                    [
                        'Termokimia',
                        'Termokimia mempelajari perubahan kalor yang menyertai reaksi kimia. Reaksi dapat melepaskan atau menyerap energi dari lingkungan.',
                        [
                            ['Eksoterm', 'Reaksi melepaskan kalor.', 'ΔH negatif'],
                            ['Endoterm', 'Reaksi menyerap kalor.', 'ΔH positif'],
                            ['Entalpi', 'Kandungan energi panas suatu sistem pada tekanan tetap.', 'H'],
                        ],
                        'Pembakaran kayu menghasilkan panas dan cahaya. Peristiwa tersebut merupakan contoh reaksi eksoterm.'
                    ],
                    [
                        'Laju Reaksi',
                        'Laju reaksi menyatakan perubahan konsentrasi pereaksi atau produk dalam satuan waktu. Kecepatan reaksi dipengaruhi beberapa faktor.',
                        [
                            ['Konsentrasi', 'Konsentrasi lebih tinggi umumnya meningkatkan frekuensi tumbukan.', 'Jumlah partikel'],
                            ['Suhu', 'Suhu lebih tinggi meningkatkan energi kinetik partikel.', 'Temperatur'],
                            ['Luas permukaan', 'Permukaan lebih luas memperbesar peluang tumbukan.', 'Ukuran partikel'],
                            ['Katalis', 'Mempercepat reaksi dengan menurunkan energi aktivasi.', 'Katalisator'],
                        ],
                        'Serbuk gula lebih cepat larut dan bereaksi dibandingkan gula berbentuk bongkahan karena luas permukaannya lebih besar.'
                    ],
                ],

                '12' => [
                    [
                        'Kesetimbangan Kimia',
                        'Kesetimbangan kimia merupakan keadaan ketika laju reaksi maju sama dengan laju reaksi balik. Konsentrasi zat relatif tetap meskipun reaksi tetap berlangsung.',
                        [
                            ['Reaksi maju', 'Perubahan pereaksi menjadi produk.', 'A → B'],
                            ['Reaksi balik', 'Perubahan produk kembali menjadi pereaksi.', 'B → A'],
                            ['Asas Le Chatelier', 'Sistem kesetimbangan menyesuaikan diri terhadap perubahan.', 'Pergeseran kesetimbangan'],
                        ],
                        'Pada reaksi kesetimbangan, perubahan suhu atau tekanan dapat menggeser posisi kesetimbangan.'
                    ],
                    [
                        'Asam, Basa, dan pH',
                        'Asam dan basa merupakan kelompok zat yang memiliki sifat berbeda. Tingkat keasaman suatu larutan dapat dinyatakan menggunakan skala pH.',
                        [
                            ['Asam', 'Menghasilkan ion H⁺ dalam air menurut konsep Arrhenius.', 'pH kurang dari 7'],
                            ['Netral', 'Memiliki kondisi asam dan basa seimbang.', 'pH = 7 pada 25°C'],
                            ['Basa', 'Menghasilkan ion OH⁻ dalam air menurut konsep Arrhenius.', 'pH lebih dari 7'],
                            ['Indikator', 'Zat untuk mengidentifikasi sifat larutan.', 'Lakmus, indikator universal'],
                        ],
                        'Larutan dengan pH 3 bersifat asam, sedangkan larutan dengan pH 10 bersifat basa.'
                    ],
                    [
                        'Elektrokimia',
                        'Elektrokimia mempelajari hubungan antara reaksi kimia dan energi listrik. Reaksi redoks menjadi dasar berbagai proses elektrokimia.',
                        [
                            ['Oksidasi', 'Pelepasan elektron.', 'Bilangan oksidasi naik'],
                            ['Reduksi', 'Penerimaan elektron.', 'Bilangan oksidasi turun'],
                            ['Sel volta', 'Mengubah energi kimia menjadi energi listrik.', 'Baterai'],
                            ['Elektrolisis', 'Menggunakan energi listrik untuk menjalankan reaksi kimia.', 'Penyepuhan logam'],
                        ],
                        'Baterai menghasilkan energi listrik melalui reaksi redoks spontan yang berlangsung di dalam sel.'
                    ],
                ],
            ],

            'Biologi' => [
                '10' => [
                    [
                        'Keanekaragaman Hayati',
                        'Keanekaragaman hayati adalah variasi makhluk hidup pada tingkat gen, spesies, dan ekosistem. Keanekaragaman ini penting untuk menjaga keseimbangan lingkungan.',
                        [
                            ['Tingkat gen', 'Variasi dalam satu spesies.', 'Berbagai varietas mangga'],
                            ['Tingkat spesies', 'Perbedaan antarjenis makhluk hidup.', 'Kucing dan harimau'],
                            ['Tingkat ekosistem', 'Perbedaan lingkungan beserta komunitasnya.', 'Hutan dan laut'],
                        ],
                        'Berbagai varietas padi merupakan contoh keanekaragaman hayati tingkat gen.'
                    ],
                    [
                        'Klasifikasi Makhluk Hidup',
                        'Klasifikasi makhluk hidup merupakan pengelompokan organisme berdasarkan persamaan dan perbedaan ciri-cirinya agar lebih mudah dipelajari.',
                        [
                            ['Kingdom', 'Tingkatan kelompok taksonomi yang luas.', 'Animalia, Plantae'],
                            ['Filum atau divisi', 'Pengelompokan di bawah kingdom.', 'Chordata'],
                            ['Kelas', 'Pengelompokan di bawah filum atau divisi.', 'Mammalia'],
                            ['Spesies', 'Tingkat dasar dalam klasifikasi.', 'Homo sapiens'],
                        ],
                        'Manusia termasuk kingdom Animalia, filum Chordata, kelas Mammalia, dan spesies Homo sapiens.'
                    ],
                    [
                        'Virus dan Bakteri',
                        'Virus dan bakteri merupakan agen biologis yang berbeda. Bakteri adalah organisme bersel tunggal, sedangkan virus membutuhkan sel inang untuk bereplikasi.',
                        [
                            ['Virus', 'Agen infeksi yang terdiri atas materi genetik dan kapsid.', 'Tidak memiliki struktur sel'],
                            ['Bakteri', 'Organisme prokariotik bersel tunggal.', 'Memiliki struktur sel'],
                            ['Replikasi', 'Proses pembentukan salinan atau keturunan.', 'Virus memerlukan sel inang'],
                        ],
                        'Bakteri Lactobacillus digunakan dalam proses fermentasi yoghurt, sedangkan virus tertentu dapat menyebabkan penyakit.'
                    ],
                ],

                '11' => [
                    [
                        'Struktur dan Fungsi Sel',
                        'Sel merupakan unit struktural dan fungsional terkecil kehidupan. Setiap organel memiliki fungsi khusus untuk mendukung aktivitas sel.',
                        [
                            ['Membran sel', 'Mengatur keluar masuknya zat.', 'Pembatas sel'],
                            ['Nukleus', 'Menyimpan materi genetik dan mengatur aktivitas sel.', 'Pusat pengendali'],
                            ['Mitokondria', 'Tempat utama respirasi sel untuk menghasilkan ATP.', 'Penghasil energi'],
                            ['Ribosom', 'Tempat sintesis protein.', 'Pembentukan protein'],
                        ],
                        'Sel otot membutuhkan banyak energi sehingga memiliki mitokondria yang berperan dalam produksi ATP.'
                    ],
                    [
                        'Sistem Pencernaan Manusia',
                        'Sistem pencernaan mengolah makanan menjadi zat gizi yang dapat diserap tubuh. Proses berlangsung melalui organ pencernaan dan bantuan enzim.',
                        [
                            ['Mulut', 'Mengunyah makanan dan memulai pencernaan karbohidrat.', 'Amilase'],
                            ['Lambung', 'Mengolah makanan dengan asam dan enzim.', 'Pepsin'],
                            ['Usus halus', 'Tempat utama pencernaan lanjutan dan penyerapan nutrisi.', 'Vili usus'],
                            ['Usus besar', 'Menyerap air dan membentuk feses.', 'Penyerapan air'],
                        ],
                        'Nasi mengandung pati yang mulai dicerna oleh enzim amilase di dalam mulut.'
                    ],
                    [
                        'Sistem Peredaran Darah',
                        'Sistem peredaran darah mengangkut oksigen, nutrisi, hormon, dan zat sisa ke seluruh tubuh. Sistem ini melibatkan jantung, pembuluh darah, dan darah.',
                        [
                            ['Jantung', 'Memompa darah ke seluruh tubuh.', 'Organ pemompa'],
                            ['Arteri', 'Membawa darah keluar dari jantung.', 'Pembuluh nadi'],
                            ['Vena', 'Membawa darah menuju jantung.', 'Pembuluh balik'],
                            ['Kapiler', 'Tempat pertukaran zat antara darah dan jaringan.', 'Pembuluh kecil'],
                        ],
                        'Darah membawa oksigen dari paru-paru menuju jaringan tubuh melalui sistem peredaran darah.'
                    ],
                ],

                '12' => [
                    [
                        'Pertumbuhan dan Perkembangan',
                        'Pertumbuhan adalah pertambahan ukuran atau massa organisme, sedangkan perkembangan merupakan perubahan menuju kematangan fungsi dan struktur tubuh.',
                        [
                            ['Pertumbuhan', 'Bersifat kuantitatif dan dapat diukur.', 'Tinggi tanaman bertambah'],
                            ['Perkembangan', 'Bersifat kualitatif menuju kedewasaan.', 'Tanaman mulai berbunga'],
                            ['Faktor internal', 'Faktor dari dalam organisme.', 'Gen dan hormon'],
                            ['Faktor eksternal', 'Faktor dari lingkungan.', 'Air, cahaya, nutrisi'],
                        ],
                        'Tanaman yang memperoleh air, cahaya, dan nutrisi cukup umumnya dapat tumbuh dengan baik.'
                    ],
                    [
                        'Genetika dan Pewarisan Sifat',
                        'Genetika mempelajari gen dan pewarisan sifat dari induk kepada keturunannya. Informasi genetik tersimpan dalam DNA.',
                        [
                            ['Gen', 'Unit pewarisan sifat.', 'Bagian DNA'],
                            ['Alel', 'Bentuk alternatif dari suatu gen.', 'A dan a'],
                            ['Genotipe', 'Susunan genetik individu.', 'AA, Aa, aa'],
                            ['Fenotipe', 'Sifat yang dapat diamati.', 'Warna bunga'],
                        ],
                        'Jika alel A dominan terhadap a, individu dengan genotipe Aa akan menunjukkan sifat dominan.'
                    ],
                    [
                        'Evolusi dan Seleksi Alam',
                        'Evolusi merupakan perubahan karakteristik genetik populasi dari generasi ke generasi. Seleksi alam dapat memengaruhi peluang individu bertahan dan bereproduksi.',
                        [
                            ['Variasi', 'Perbedaan sifat antarindividu dalam populasi.', 'Warna dan ukuran'],
                            ['Adaptasi', 'Karakteristik yang membantu organisme menghadapi lingkungan.', 'Kamuflase'],
                            ['Seleksi alam', 'Perbedaan keberhasilan bertahan dan bereproduksi.', 'Lingkungan'],
                        ],
                        'Serangga yang memiliki warna menyerupai lingkungan lebih sulit terlihat oleh predator sehingga dapat memiliki peluang bertahan lebih besar.'
                    ],
                ],
            ],

            'Bahasa Indonesia' => [
                '10' => [
                    [
                        'Teks Laporan Hasil Observasi',
                        'Teks laporan hasil observasi menyampaikan informasi berdasarkan pengamatan terhadap suatu objek. Informasi disajikan secara objektif, sistematis, dan faktual.',
                        [
                            ['Pernyataan umum', 'Memperkenalkan objek yang diamati.', 'Definisi atau klasifikasi'],
                            ['Deskripsi bagian', 'Menjelaskan ciri dan bagian objek.', 'Karakteristik'],
                            ['Deskripsi manfaat', 'Menjelaskan kegunaan objek.', 'Fungsi dan manfaat'],
                        ],
                        'Laporan tentang tanaman mangga dapat menjelaskan klasifikasi, bentuk daun, batang, buah, dan manfaatnya.'
                    ],
                    [
                        'Teks Eksposisi',
                        'Teks eksposisi bertujuan menyampaikan pendapat atau gagasan disertai alasan dan bukti agar pembaca memahami suatu persoalan.',
                        [
                            ['Tesis', 'Pernyataan pendapat atau sudut pandang penulis.', 'Posisi penulis'],
                            ['Argumentasi', 'Alasan dan bukti yang mendukung tesis.', 'Fakta dan data'],
                            ['Penegasan ulang', 'Penekanan kembali pendapat utama.', 'Kesimpulan'],
                        ],
                        'Pendapat bahwa membaca meningkatkan pengetahuan dapat didukung data tentang manfaat membaca dan contoh penerapannya.'
                    ],
                    [
                        'Teks Anekdot',
                        'Teks anekdot merupakan cerita singkat yang menarik dan biasanya mengandung humor serta kritik terhadap suatu keadaan atau perilaku.',
                        [
                            ['Abstraksi', 'Gambaran awal cerita.', 'Pembuka'],
                            ['Orientasi', 'Pengenalan situasi dan tokoh.', 'Latar cerita'],
                            ['Krisis', 'Munculnya masalah atau kejadian unik.', 'Konflik'],
                            ['Reaksi', 'Tanggapan terhadap masalah.', 'Penyelesaian'],
                            ['Koda', 'Penutup atau pesan cerita.', 'Makna'],
                        ],
                        'Cerita tentang seseorang yang mengkritik pelayanan lambat melalui dialog lucu dapat menjadi contoh teks anekdot.'
                    ],
                ],

                '11' => [
                    [
                        'Teks Prosedur',
                        'Teks prosedur berisi langkah-langkah sistematis untuk melakukan suatu kegiatan atau membuat sesuatu agar tujuan dapat tercapai.',
                        [
                            ['Tujuan', 'Menjelaskan hasil yang ingin dicapai.', 'Membuat minuman'],
                            ['Alat dan bahan', 'Menjelaskan kebutuhan kegiatan.', 'Peralatan'],
                            ['Langkah-langkah', 'Urutan tindakan yang harus dilakukan.', 'Tahapan kerja'],
                            ['Penutup', 'Informasi tambahan atau hasil akhir.', 'Hasil kegiatan'],
                        ],
                        'Prosedur membuat teh dimulai dengan menyiapkan gelas, teh, air panas, lalu menyeduh dan menambahkan gula sesuai selera.'
                    ],
                    [
                        'Karya Ilmiah',
                        'Karya ilmiah merupakan tulisan yang menyajikan hasil pemikiran atau penelitian secara sistematis berdasarkan fakta dan metode yang dapat dipertanggungjawabkan.',
                        [
                            ['Pendahuluan', 'Berisi latar belakang dan rumusan masalah.', 'Dasar penelitian'],
                            ['Pembahasan', 'Menjelaskan metode dan hasil kajian.', 'Analisis'],
                            ['Penutup', 'Berisi kesimpulan dan saran.', 'Hasil akhir'],
                            ['Daftar pustaka', 'Memuat sumber yang digunakan.', 'Referensi'],
                        ],
                        'Penelitian sederhana tentang kebiasaan membaca siswa dapat disusun dengan pendahuluan, metode survei, hasil, dan kesimpulan.'
                    ],
                    [
                        'Proposal Kegiatan',
                        'Proposal kegiatan merupakan rancangan tertulis yang menjelaskan rencana kegiatan, tujuan, pelaksanaan, dan kebutuhan agar memperoleh persetujuan atau dukungan.',
                        [
                            ['Latar belakang', 'Alasan kegiatan perlu dilaksanakan.', 'Permasalahan'],
                            ['Tujuan', 'Hasil yang ingin dicapai.', 'Sasaran'],
                            ['Pelaksanaan', 'Waktu, tempat, dan susunan kegiatan.', 'Jadwal'],
                            ['Anggaran', 'Perkiraan biaya kegiatan.', 'Rincian dana'],
                        ],
                        'Proposal kegiatan seminar sekolah perlu mencantumkan tema, tujuan, peserta, jadwal, panitia, dan anggaran.'
                    ],
                ],

                '12' => [
                    [
                        'Surat Lamaran Pekerjaan',
                        'Surat lamaran pekerjaan merupakan surat resmi yang digunakan seseorang untuk mengajukan diri pada posisi pekerjaan tertentu.',
                        [
                            ['Tempat dan tanggal', 'Menunjukkan waktu penulisan surat.', 'Identitas waktu'],
                            ['Alamat tujuan', 'Menunjukkan penerima surat.', 'Perusahaan'],
                            ['Isi surat', 'Memuat maksud dan kualifikasi pelamar.', 'Pengalaman dan kemampuan'],
                            ['Penutup', 'Berisi harapan dan ucapan terima kasih.', 'Kesopanan'],
                        ],
                        'Pelamar mencantumkan posisi yang dituju, sumber informasi lowongan, kualifikasi, dan lampiran dokumen pendukung.'
                    ],
                    [
                        'Teks Editorial',
                        'Teks editorial berisi pandangan redaksi terhadap isu aktual. Pendapat disampaikan dengan alasan, fakta, dan penilaian yang logis.',
                        [
                            ['Pengenalan isu', 'Memperkenalkan persoalan aktual.', 'Isu utama'],
                            ['Argumentasi', 'Menyampaikan alasan dan bukti.', 'Data pendukung'],
                            ['Penegasan', 'Menegaskan sikap atau pandangan.', 'Kesimpulan'],
                        ],
                        'Editorial tentang pengelolaan sampah dapat memuat data volume sampah, dampak lingkungan, dan usulan kebijakan.'
                    ],
                    [
                        'Novel dan Unsur Intrinsik',
                        'Novel merupakan karya sastra berbentuk prosa panjang yang menggambarkan kehidupan tokoh melalui rangkaian peristiwa dan konflik.',
                        [
                            ['Tema', 'Gagasan utama cerita.', 'Persahabatan'],
                            ['Tokoh dan penokohan', 'Pelaku cerita dan sifatnya.', 'Protagonis'],
                            ['Alur', 'Rangkaian peristiwa dalam cerita.', 'Maju, mundur, campuran'],
                            ['Latar', 'Tempat, waktu, dan suasana cerita.', 'Sekolah, pagi hari'],
                            ['Amanat', 'Pesan yang ingin disampaikan.', 'Nilai kehidupan'],
                        ],
                        'Novel tentang perjuangan seorang siswa dapat mengangkat tema pendidikan dengan amanat tentang kerja keras dan tanggung jawab.'
                    ],
                ],
            ],

            'Bahasa Inggris' => [
                '10' => [
                    [
                        'Descriptive Text',
                        'Descriptive text is a text that describes a particular person, place, animal, or thing. It helps readers imagine the object being described.',
                        [
                            ['Identification', 'Introduces the subject being described.', 'Who or what'],
                            ['Description', 'Explains characteristics and details.', 'Appearance and qualities'],
                            ['Adjectives', 'Words used to describe nouns.', 'Beautiful, tall, friendly'],
                        ],
                        'Example: My school is large and clean. It has twenty classrooms, a library, and a beautiful garden.'
                    ],
                    [
                        'Recount Text',
                        'Recount text tells the reader about past experiences or events in chronological order. It commonly uses the simple past tense.',
                        [
                            ['Orientation', 'Introduces who, where, and when.', 'Background'],
                            ['Events', 'Describes events in sequence.', 'First, then, finally'],
                            ['Reorientation', 'Provides a closing statement.', 'Personal comment'],
                        ],
                        'Example: Last Sunday, I visited the beach with my family. We played in the sand and enjoyed the sunset.'
                    ],
                    [
                        'Simple Present and Present Continuous',
                        'The simple present tense describes habits, facts, and routines. The present continuous tense describes activities happening now or around the present time.',
                        [
                            ['Simple present', 'Subject + verb 1; add s/es for he, she, it.', 'She studies every day.'],
                            ['Present continuous', 'Subject + am/is/are + verb-ing.', 'She is studying now.'],
                            ['Time signals', 'Words that indicate time.', 'Every day, now, at the moment'],
                        ],
                        'I go to school every morning describes a routine, while I am going to school now describes an activity happening now.'
                    ],
                ],

                '11' => [
                    [
                        'Analytical Exposition Text',
                        'Analytical exposition is a text that presents the writer’s opinion about an issue and supports it with logical arguments.',
                        [
                            ['Thesis', 'Introduces the issue and writer’s position.', 'Main opinion'],
                            ['Arguments', 'Provides reasons and supporting evidence.', 'Facts and examples'],
                            ['Reiteration', 'Restates the writer’s position.', 'Conclusion'],
                        ],
                        'Example: Reading books is important because it improves vocabulary, develops knowledge, and strengthens concentration.'
                    ],
                    [
                        'Procedure Text',
                        'Procedure text explains how to do or make something through clear and ordered instructions.',
                        [
                            ['Goal', 'States the purpose of the procedure.', 'How to make tea'],
                            ['Materials', 'Lists tools and ingredients.', 'Tea, water, cup'],
                            ['Steps', 'Gives instructions in order.', 'First, next, finally'],
                        ],
                        'Example: First, boil the water. Next, put the tea bag into a cup. Finally, pour the hot water and serve.'
                    ],
                    [
                        'Passive Voice',
                        'Passive voice emphasizes the action or the receiver of an action rather than the person performing it.',
                        [
                            ['Simple present', 'am/is/are + past participle.', 'The room is cleaned.'],
                            ['Simple past', 'was/were + past participle.', 'The room was cleaned.'],
                            ['Simple future', 'will be + past participle.', 'The room will be cleaned.'],
                        ],
                        'Active: The students clean the classroom. Passive: The classroom is cleaned by the students.'
                    ],
                ],

                '12' => [
                    [
                        'Application Letter',
                        'An application letter is a formal letter written to apply for a job or position. It introduces the applicant and explains relevant qualifications.',
                        [
                            ['Opening', 'States the purpose of the letter.', 'Job application'],
                            ['Body', 'Explains skills and experience.', 'Qualifications'],
                            ['Closing', 'Expresses appreciation and expectation.', 'Interview request'],
                        ],
                        'Example: I am writing to apply for the position of administrative assistant advertised on your company website.'
                    ],
                    [
                        'News Item Text',
                        'News item text reports important events that are considered newsworthy. It presents factual information about what happened.',
                        [
                            ['Newsworthy event', 'Introduces the main event.', 'What happened'],
                            ['Background events', 'Explains details of the event.', 'When, where, why'],
                            ['Sources', 'Provides statements from witnesses or authorities.', 'Who said it'],
                        ],
                        'A school news report may explain the opening of a science exhibition, including the date, location, and statements from organizers.'
                    ],
                    [
                        'Conditional Sentences',
                        'Conditional sentences express situations and their possible results. They commonly use the word if to connect a condition and a result.',
                        [
                            ['Type 0', 'General facts: If + simple present, simple present.', 'If water reaches 100°C, it boils.'],
                            ['Type 1', 'Possible future: If + simple present, will + verb.', 'If it rains, I will stay home.'],
                            ['Type 2', 'Unreal present: If + simple past, would + verb.', 'If I had time, I would travel.'],
                            ['Type 3', 'Unreal past: If + past perfect, would have + V3.', 'If I had studied, I would have passed.'],
                        ],
                        'If you study hard, you will improve your English. This sentence expresses a possible future result.'
                    ],
                ],
            ],
        ];

        foreach ($data as $subjectName => $grades) {

            $subject = Subject::where('name', $subjectName)->first();

            if (!$subject) {
                $this->command->warn(
                    "Mata pelajaran {$subjectName} tidak ditemukan. Dilewati."
                );
                continue;
            }

            foreach ($grades as $grade => $lessons) {

                foreach ($lessons as $index => $lesson) {

                    [$title, $intro, $rows, $example] = $lesson;

                    $tableRows = '';

                    foreach ($rows as $row) {
                        $tableRows .= '<tr>
                            <td>' . e($row[0]) . '</td>
                            <td>' . e($row[1]) . '</td>
                            <td>' . e($row[2]) . '</td>
                        </tr>';
                    }

                    $points = '';

                    foreach ($rows as $row) {
                        $points .= '<li><strong>' .
                            e($row[0]) . ':</strong> ' .
                            e($row[1]) . '</li>';
                    }

                    $content = '
<h2>1. Pengantar</h2>
<p>' . e($intro) . '</p>

<p>Materi ini merupakan bagian dari pembelajaran ' .
e($subjectName) . ' kelas ' . e($grade) .
'. Pelajari setiap bagian secara berurutan agar konsepnya lebih mudah dipahami.</p>

<h2>2. Konsep Utama</h2>
<p>Berikut adalah konsep-konsep penting yang perlu dipahami dalam materi ' .
e($title) . '.</p>

<table>
<thead>
<tr>
<th>Konsep</th>
<th>Penjelasan</th>
<th>Keterangan</th>
</tr>
</thead>
<tbody>
' . $tableRows . '
</tbody>
</table>

<h2>3. Penjelasan Materi</h2>
<p>Untuk memahami materi ini, perhatikan beberapa bagian berikut:</p>
<ul>
' . $points . '
</ul>

<div class="lesson-visual">
    <div class="visual-title">Bagan pembelajaran ' . e($title) . '</div>
    <svg viewBox="0 0 600 150" width="100%" role="img"
         aria-label="Bagan tahapan memahami materi">
        <rect x="5" y="35" width="170" height="75" rx="10"
              fill="#dbeafe" stroke="#2563eb"/>
        <rect x="215" y="35" width="170" height="75" rx="10"
              fill="#dcfce7" stroke="#16a34a"/>
        <rect x="425" y="35" width="170" height="75" rx="10"
              fill="#fef3c7" stroke="#d97706"/>
        <path d="M175 72 H215 M385 72 H425"
              stroke="currentColor" stroke-width="3"
              stroke-linecap="round"/>
        <g fill="#173b57" font-size="15" text-anchor="middle">
            <text x="90" y="78">Konsep</text>
            <text x="300" y="78">Pemahaman</text>
            <text x="510" y="78">Penerapan</text>
        </g>
    </svg>
    <p>Pelajari konsep, pahami penjelasan, kemudian terapkan dalam contoh dan permasalahan sehari-hari.</p>
</div>

<h2>4. Contoh Penerapan</h2>
<div class="lesson-example">
<strong>Contoh:</strong>
<p>' . e($example) . '</p>
<p>Contoh tersebut menunjukkan bagaimana konsep ' .
e($title) . ' dapat digunakan untuk memahami suatu permasalahan.</p>
</div>

<h2>5. Rangkuman</h2>
<ul>
' . $points . '
<li>Materi ' . e($title) . ' dapat dipahami melalui konsep, contoh, dan penerapannya.</li>
<li>Pemahaman akan lebih baik jika disertai latihan dan pengamatan.</li>
</ul>
';

                    Material::updateOrCreate(
                        [
                            'subject_id' => $subject->id,
                            'grade' => (string) $grade,
                            'title' => $title,
                        ],
                        [
                            'content' => $content,
                        ]
                    );
                }
            }

            $this->command->info(
                "Berhasil memperbarui 9 materi {$subjectName}."
            );
        }

        $this->command->info(
            'Seeder seluruh pelajaran selain Matematika selesai.'
        );
    }
}