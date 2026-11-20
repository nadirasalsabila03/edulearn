<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Material;
use Illuminate\Support\Facades\DB;

class BahasaIndonesiaKelas10Seeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Bahasa Indonesia')->firstOrFail();

        $materials = [
            [
                'title' => 'Teks Laporan Hasil Observasi',
                'content' => <<<'HTML'
<h2>1. Pengertian Teks Laporan Hasil Observasi</h2>
<p>Teks Laporan Hasil Observasi (LHO) adalah teks yang berisi informasi mengenai suatu objek berdasarkan hasil pengamatan secara sistematis dan objektif. Teks ini tidak dibuat berdasarkan perkiraan, melainkan berdasarkan data yang diperoleh melalui pengamatan. Oleh sebab itu, penulis perlu memastikan bahwa setiap informasi sesuai dengan keadaan objek yang sebenarnya.</p>
<p>Objek yang diamati dapat berupa hewan, tumbuhan, lingkungan, benda, maupun fenomena alam dan sosial. Pengamatan dapat dilakukan dengan menggunakan pancaindra, alat bantu, pencatatan, maupun dokumentasi. Semakin teliti proses pengamatan, semakin lengkap dan jelas pula informasi yang dapat disampaikan kepada pembaca.</p>

<h2>2. Tujuan Teks Laporan Hasil Observasi</h2>
<ul>
<li>Memberikan informasi berdasarkan fakta hasil pengamatan.</li>
<li>Menjelaskan ciri-ciri suatu objek secara sistematis.</li>
<li>Menambah pengetahuan pembaca mengenai objek yang diamati.</li>
<li>Menyampaikan hasil pengamatan secara objektif.</li>
</ul>

<h2>3. Ciri-Ciri Teks Laporan Hasil Observasi</h2>
<ul>
<li>Bersifat objektif dan berdasarkan fakta.</li>
<li>Membahas objek secara umum.</li>
<li>Disusun secara sistematis.</li>
<li>Menggunakan bahasa baku dan jelas.</li>
<li>Tidak berisi pendapat pribadi yang tidak didukung fakta.</li>
</ul>

<h2>4. Struktur Teks Laporan Hasil Observasi</h2>
<table>
<thead><tr><th>Struktur</th><th>Penjelasan</th></tr></thead>
<tbody>
<tr><td>Pernyataan umum</td><td>Berisi pengenalan, definisi, atau klasifikasi umum objek.</td></tr>
<tr><td>Deskripsi bagian</td><td>Menjelaskan bagian, ciri, sifat, atau karakteristik objek secara terperinci.</td></tr>
<tr><td>Deskripsi manfaat</td><td>Menjelaskan fungsi atau manfaat objek yang diamati.</td></tr>
</tbody>
</table>

<h2>5. Kaidah Kebahasaan</h2>
<ul>
<li>Kata benda: digunakan untuk menyebut objek yang diamati.</li>
<li>Istilah teknis: menggunakan kosakata khusus sesuai bidang pengamatan.</li>
<li>Verba relasional: seperti adalah, merupakan, dan termasuk.</li>
<li>Verba material: menunjukkan tindakan atau aktivitas.</li>
<li>Kalimat definisi: menjelaskan pengertian suatu objek.</li>
<li>Kalimat deskripsi: menggambarkan ciri atau keadaan objek.</li>
</ul>

<h2>6. Langkah Menyusun Teks LHO</h2>
<ol>
<li>Menentukan objek yang akan diamati.</li>
<li>Melakukan pengamatan secara langsung atau melalui sumber yang dapat dipercaya.</li>
<li>Mencatat fakta dan informasi penting.</li>
<li>Mengelompokkan informasi berdasarkan kategori.</li>
<li>Menyusun kerangka sesuai struktur teks.</li>
<li>Mengembangkan kerangka menjadi teks yang utuh.</li>
<li>Memeriksa kembali isi dan penggunaan bahasa.</li>
</ol>

<h2>7. Contoh Teks Laporan Hasil Observasi</h2>
<div class="lesson-example">
<strong>Judul: Kucing</strong>
<h3>Pernyataan Umum</h3>
<p>Kucing merupakan hewan mamalia yang termasuk dalam keluarga Felidae. Hewan ini banyak dipelihara manusia karena memiliki perilaku yang menarik dan kemampuan beradaptasi dengan lingkungan tempat tinggal manusia.</p>
<h3>Deskripsi Bagian</h3>
<p>Kucing memiliki empat kaki, ekor, telinga, kumis, dan cakar. Tubuhnya ditutupi bulu dengan warna yang beragam. Kucing memiliki penglihatan yang baik dalam kondisi cahaya rendah dan pendengaran yang peka.</p>
<h3>Deskripsi Manfaat</h3>
<p>Kucing dapat menjadi hewan peliharaan dan teman bagi manusia. Dalam lingkungan tertentu, kucing juga membantu mengendalikan populasi hewan pengerat.</p>
</div>

<h2>8. Hal yang Harus Dihindari</h2>
<ul>
<li>Menggunakan informasi yang belum terbukti kebenarannya.</li>
<li>Mencampurkan opini pribadi dengan fakta pengamatan.</li>
<li>Menggunakan bahasa tidak baku secara berlebihan.</li>
<li>Menyusun informasi tanpa urutan yang jelas.</li>
</ul>

<h2>9. Latihan Pemahaman</h2>
<div class="lesson-example">
<strong>Soal:</strong>
<p>Bagian teks LHO yang berisi pengenalan atau klasifikasi umum objek disebut apa?</p>
<p><strong>Jawaban:</strong> Pernyataan umum.</p>
<strong>Soal:</strong>
<p>Mengapa teks laporan hasil observasi harus bersifat objektif?</p>
<p><strong>Jawaban:</strong> Karena informasi yang disampaikan harus berdasarkan fakta hasil pengamatan, bukan pendapat pribadi.</p>
</div>

<h2>10. Kesimpulan</h2>
<ul>
    <li>Teks laporan hasil observasi menyampaikan informasi faktual berdasarkan pengamatan terhadap objek.</li>
    <li>Objek observasi dapat berupa hewan, tumbuhan, lingkungan, benda, maupun fenomena sosial.</li>
    <li>Struktur teks terdiri atas pernyataan umum, deskripsi bagian, dan deskripsi manfaat atau simpulan.</li>
    <li>Isi laporan harus objektif, sistematis, jelas, dan didukung data yang dapat dibuktikan.</li>
    <li>Kaidah kebahasaan yang digunakan antara lain istilah teknis, kata benda, kalimat definisi, dan kalimat deskripsi.</li>
    <li>Pengamatan yang teliti dan pencatatan data membantu menghasilkan laporan yang akurat.</li>
</ul>
HTML
            ],

            [
                'title' => 'Teks Eksposisi',
                'content' => <<<'HTML'
<h2>1. Pengertian Teks Eksposisi</h2>
<p>Teks eksposisi adalah teks yang bertujuan menjelaskan informasi, pengetahuan, atau gagasan mengenai suatu topik secara jelas dan logis. Penulis tidak hanya menyampaikan pendapat, tetapi juga perlu menjelaskan alasan yang mendasarinya agar pembaca memahami dasar pemikiran tersebut. Dengan demikian, isi teks tidak sekadar berupa pernyataan, melainkan uraian yang dapat dipertimbangkan secara rasional.</p>
<p>Teks ini biasanya disertai fakta, data, dan argumen untuk memperkuat penjelasan penulis. Topik eksposisi dapat berasal dari berbagai bidang, seperti pendidikan, kesehatan, lingkungan, teknologi, dan kehidupan sosial. Pemilihan fakta serta data yang sesuai akan membuat penjelasan lebih kuat dan membantu pembaca memperoleh pemahaman yang utuh.</p>

<h2>2. Tujuan Teks Eksposisi</h2>
<ul>
<li>Menjelaskan suatu informasi kepada pembaca.</li>
<li>Menambah wawasan dan pengetahuan.</li>
<li>Menyampaikan pendapat dengan alasan yang logis.</li>
<li>Membantu pembaca memahami suatu permasalahan.</li>
</ul>

<h2>3. Ciri-Ciri Teks Eksposisi</h2>
<ul>
<li>Menyampaikan informasi secara jelas dan logis.</li>
<li>Mengandung fakta atau data pendukung.</li>
<li>Menggunakan bahasa baku.</li>
<li>Memiliki gagasan utama yang dikembangkan melalui penjelasan.</li>
<li>Disusun secara sistematis.</li>
</ul>

<h2>4. Struktur Teks Eksposisi</h2>
<table>
<thead><tr><th>Struktur</th><th>Penjelasan</th></tr></thead>
<tbody>
<tr><td>Tesis</td><td>Pernyataan pendapat atau gagasan utama penulis mengenai suatu topik.</td></tr>
<tr><td>Argumentasi</td><td>Alasan, fakta, data, dan penjelasan yang mendukung tesis.</td></tr>
<tr><td>Penegasan ulang</td><td>Penegasan kembali pendapat atau gagasan utama berdasarkan pembahasan.</td></tr>
</tbody>
</table>

<h2>5. Kaidah Kebahasaan</h2>
<ul>
<li>Konjungsi kausalitas: karena, sebab, akibatnya.</li>
<li>Konjungsi penjelas: bahwa, yaitu, yakni.</li>
<li>Konjungsi argumentatif: oleh karena itu, dengan demikian.</li>
<li>Kata teknis: istilah yang berhubungan dengan topik pembahasan.</li>
<li>Kata kerja mental: berpendapat, menganggap, menyimpulkan.</li>
</ul>

<h2>6. Langkah Menulis Teks Eksposisi</h2>
<ol>
<li>Menentukan topik yang akan dibahas.</li>
<li>Menentukan pendapat atau tesis.</li>
<li>Mengumpulkan fakta dan data pendukung.</li>
<li>Menyusun argumen secara logis.</li>
<li>Membuat penegasan ulang.</li>
<li>Memeriksa kembali isi dan tata bahasa.</li>
</ol>

<h2>7. Contoh Teks Eksposisi</h2>
<div class="lesson-example">
<strong>Judul: Pentingnya Membaca Buku</strong>
<h3>Tesis</h3>
<p>Membaca buku merupakan kegiatan penting yang dapat meningkatkan pengetahuan dan kemampuan berpikir seseorang.</p>
<h3>Argumentasi</h3>
<p>Melalui kegiatan membaca, seseorang dapat memperoleh informasi baru, memahami berbagai sudut pandang, serta memperkaya kosakata. Membaca juga dapat membantu meningkatkan kemampuan memahami informasi dan menganalisis suatu permasalahan.</p>
<p>Selain itu, kebiasaan membaca dapat melatih konsentrasi dan membangun kemampuan belajar secara mandiri.</p>
<h3>Penegasan Ulang</h3>
<p>Oleh karena itu, membaca buku perlu dijadikan kebiasaan karena memberikan manfaat bagi perkembangan pengetahuan dan kemampuan berpikir.</p>
</div>

<h2>8. Perbedaan Fakta dan Opini</h2>
<table>
<thead><tr><th>Fakta</th><th>Opini</th></tr></thead>
<tbody>
<tr><td>Dapat dibuktikan kebenarannya.</td><td>Berupa pendapat atau penilaian seseorang.</td></tr>
<tr><td>Didukung data atau bukti.</td><td>Dapat berbeda antara satu orang dan lainnya.</td></tr>
<tr><td>Contoh: Air mendidih pada suhu sekitar 100°C pada tekanan 1 atmosfer.</td><td>Contoh: Membaca buku adalah kegiatan paling menyenangkan.</td></tr>
</tbody>
</table>

<h2>9. Latihan Pemahaman</h2>
<div class="lesson-example">
<strong>Soal:</strong>
<p>Bagian teks eksposisi yang berisi alasan dan bukti untuk mendukung pendapat disebut apa?</p>
<p><strong>Jawaban:</strong> Argumentasi.</p>
<strong>Soal:</strong>
<p>Apa fungsi tesis dalam teks eksposisi?</p>
<p><strong>Jawaban:</strong> Menyampaikan pendapat atau gagasan utama yang akan dijelaskan dalam teks.</p>
</div>

<h2>10. Kesimpulan</h2>
<ul>
    <li>Teks eksposisi bertujuan menjelaskan atau meyakinkan pembaca mengenai suatu gagasan.</li>
    <li>Tesis berisi pendapat atau posisi penulis terhadap permasalahan yang dibahas.</li>
    <li>Argumentasi berisi alasan, fakta, data, dan contoh yang mendukung tesis.</li>
    <li>Penegasan ulang menyampaikan kembali inti pendapat sebagai penutup.</li>
    <li>Bahasa teks eksposisi harus logis, lugas, jelas, dan menggunakan kata penghubung yang tepat.</li>
    <li>Argumen yang kuat harus didukung sumber informasi yang relevan dan dapat dipercaya.</li>
</ul>
HTML
            ],

            [
                'title' => 'Hikayat dan Cerita Rakyat',
                'content' => <<<'HTML'
<h2>1. Pengertian Hikayat</h2>
<p>Hikayat adalah karya sastra lama berbentuk prosa yang menceritakan kehidupan tokoh, kepahlawanan, kesaktian, atau peristiwa luar biasa. Hikayat umumnya berkembang dalam tradisi sastra Melayu. Cerita-cerita tersebut menjadi sarana masyarakat untuk mewariskan pengalaman, kepercayaan, adat istiadat, dan pandangan hidup kepada generasi berikutnya. Karena diwariskan dalam waktu yang panjang, satu cerita terkadang memiliki beberapa versi sesuai daerah dan penuturnya.</p>

<h2>2. Ciri-Ciri Hikayat</h2>
<ul>
<li>Bersifat anonim, yaitu pengarangnya sering tidak diketahui.</li>
<li>Menggunakan bahasa Melayu klasik.</li>
<li>Banyak mengandung kemustahilan atau kejadian luar biasa.</li>
<li>Tokoh sering digambarkan memiliki kesaktian.</li>
<li>Bersifat istana sentris pada banyak cerita.</li>
<li>Mengandung nilai moral dan budaya.</li>
</ul>

<h2>3. Unsur Intrinsik Hikayat</h2>
<table>
<thead><tr><th>Unsur</th><th>Penjelasan</th></tr></thead>
<tbody>
<tr><td>Tema</td><td>Gagasan utama yang mendasari cerita.</td></tr>
<tr><td>Tokoh</td><td>Pelaku yang terlibat dalam cerita.</td></tr>
<tr><td>Penokohan</td><td>Penggambaran watak atau karakter tokoh.</td></tr>
<tr><td>Alur</td><td>Rangkaian peristiwa dalam cerita.</td></tr>
<tr><td>Latar</td><td>Keterangan tempat, waktu, dan suasana.</td></tr>
<tr><td>Sudut pandang</td><td>Posisi pengarang dalam menyampaikan cerita.</td></tr>
<tr><td>Amanat</td><td>Pesan yang ingin disampaikan melalui cerita.</td></tr>
</tbody>
</table>

<h2>4. Unsur Ekstrinsik Hikayat</h2>
<p>Unsur ekstrinsik adalah unsur dari luar cerita yang memengaruhi pembentukan karya sastra. Ketika membaca hikayat atau cerita rakyat, pembaca perlu memperhatikan hubungan antara peristiwa, karakter tokoh, dan pesan yang disampaikan. Pemahaman terhadap unsur-unsur tersebut membantu pembaca melihat nilai budaya sekaligus mengambil pelajaran dari cerita.</p>
<ul>
<li>Nilai agama: berkaitan dengan kepercayaan dan ajaran keagamaan.</li>
<li>Nilai moral: berkaitan dengan perilaku baik dan buruk.</li>
<li>Nilai sosial: berkaitan dengan hubungan antarmanusia.</li>
<li>Nilai budaya: berkaitan dengan adat dan tradisi masyarakat.</li>
<li>Latar belakang pengarang dan kondisi masyarakat pada masa cerita berkembang.</li>
</ul>

<h2>5. Pengertian Cerita Rakyat</h2>
<p>Cerita rakyat adalah cerita yang berkembang dan diwariskan secara turun-temurun dalam masyarakat. Cerita rakyat biasanya disampaikan secara lisan dan menjadi bagian dari kebudayaan suatu daerah.</p>

<h2>6. Jenis-Jenis Cerita Rakyat</h2>
<table>
<thead><tr><th>Jenis</th><th>Pengertian</th><th>Contoh</th></tr></thead>
<tbody>
<tr><td>Legenda</td><td>Cerita yang dipercaya berkaitan dengan asal-usul suatu tempat atau peristiwa.</td><td>Legenda Danau Toba.</td></tr>
<tr><td>Fabel</td><td>Cerita yang menggunakan hewan sebagai tokoh dengan perilaku seperti manusia.</td><td>Kancil dan Buaya.</td></tr>
<tr><td>Mite</td><td>Cerita tradisional yang berhubungan dengan dewa, makhluk gaib, atau kepercayaan masyarakat.</td><td>Cerita Dewi Sri.</td></tr>
<tr><td>Dongeng</td><td>Cerita khayalan yang biasanya mengandung hiburan dan pesan moral.</td><td>Bawang Merah dan Bawang Putih.</td></tr>
</tbody>
</table>

<h2>7. Nilai-Nilai dalam Hikayat dan Cerita Rakyat</h2>
<ul>
<li>Kejujuran: menyampaikan kebenaran dan tidak berbohong.</li>
<li>Keberanian: berani menghadapi kesulitan.</li>
<li>Tanggung jawab: melaksanakan kewajiban.</li>
<li>Kesetiaan: menjaga kepercayaan dan janji.</li>
<li>Kepedulian: membantu orang lain yang membutuhkan.</li>
</ul>

<h2>8. Perbedaan Hikayat dan Cerita Modern</h2>
<table>
<thead><tr><th>Hikayat</th><th>Cerita Modern</th></tr></thead>
<tbody>
<tr><td>Umumnya menggunakan bahasa Melayu klasik.</td><td>Menggunakan bahasa yang lebih modern.</td></tr>
<tr><td>Sering mengandung kesaktian dan kemustahilan.</td><td>Dapat menggambarkan kehidupan realistis.</td></tr>
<tr><td>Pengarang sering tidak diketahui.</td><td>Pengarang umumnya diketahui.</td></tr>
<tr><td>Banyak berkembang dalam tradisi lama.</td><td>Berkembang melalui media dan bentuk sastra modern.</td></tr>
</tbody>
</table>

<h2>9. Contoh Cerita Singkat</h2>
<div class="lesson-example">
<strong>Judul: Si Kancil dan Buaya</strong>
<p>Pada suatu hari, Si Kancil ingin menyeberangi sungai. Namun, sungai tersebut dipenuhi buaya. Si Kancil kemudian mencari cara agar dapat melewati sungai dengan aman.</p>
<p>Ia meminta para buaya berbaris karena mengaku ingin menghitung jumlah mereka. Para buaya pun berbaris dari satu sisi sungai ke sisi lainnya. Si Kancil melompat di atas punggung mereka hingga berhasil mencapai seberang.</p>
<strong>Amanat:</strong>
<p>Kecerdikan dapat membantu seseorang menghadapi kesulitan, tetapi kecerdikan sebaiknya digunakan untuk tujuan yang baik.</p>
</div>

<h2>10. Mengubah Hikayat Menjadi Cerita Modern</h2>
<p>Hikayat dapat diubah menjadi cerita modern dengan mempertahankan tema, tokoh, konflik, dan amanatnya.</p>
<ol>
<li>Memahami isi dan pesan cerita asli.</li>
<li>Mengidentifikasi tokoh serta karakter masing-masing.</li>
<li>Mengubah bahasa klasik menjadi bahasa modern.</li>
<li>Menyesuaikan latar dan dialog jika diperlukan.</li>
<li>Mempertahankan inti cerita dan amanat.</li>
</ol>

<h2>11. Latihan Pemahaman</h2>
<div class="lesson-example">
<strong>Soal:</strong>
<p>Apa yang dimaksud dengan hikayat?</p>
<p><strong>Jawaban:</strong> Karya sastra lama berbentuk prosa yang menceritakan tokoh atau peristiwa, sering kali mengandung kejadian luar biasa.</p>
<strong>Soal:</strong>
<p>Unsur cerita yang berisi pesan yang ingin disampaikan pengarang disebut apa?</p>
<p><strong>Jawaban:</strong> Amanat.</p>
</div>

<h2>12. Kesimpulan</h2>
<ul>
    <li>Hikayat merupakan karya sastra lama berbentuk prosa yang umumnya mengisahkan kehidupan istana, kepahlawanan, atau keajaiban.</li>
    <li>Cerita rakyat berkembang dan diwariskan secara turun-temurun dalam masyarakat.</li>
    <li>Unsur intrinsik cerita meliputi tema, tokoh, penokohan, alur, latar, sudut pandang, dan amanat.</li>
    <li>Hikayat sering memiliki ciri kemustahilan, kesaktian tokoh, dan penggunaan bahasa Melayu klasik.</li>
    <li>Nilai dalam cerita dapat berupa nilai moral, sosial, budaya, dan agama.</li>
    <li>Memahami hikayat dan cerita rakyat membantu melestarikan warisan sastra sekaligus mengambil pelajaran kehidupan.</li>
</ul>
HTML
            ],
        ];

        DB::transaction(function () use ($subject, $materials) {
            $titles = collect($materials)->pluck('title')->toArray();

            Material::where('subject_id', $subject->id)
                ->where('grade', '10')
                ->whereNotIn('title', $titles)
                ->delete();

            foreach ($materials as $material) {
                Material::updateOrCreate(
                    [
                        'subject_id' => $subject->id,
                        'grade' => '10',
                        'title' => $material['title'],
                    ],
                    [
                        'content' => $material['content'],
                    ]
                );
            }
        });

        $this->command->info('Berhasil memperbarui 3 materi Bahasa Indonesia Kelas 10.');
    }
}