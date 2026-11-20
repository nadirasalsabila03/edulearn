<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Material;
use Illuminate\Support\Facades\DB;

class BahasaIndonesiaKelas12Seeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Bahasa Indonesia')->firstOrFail();

        $materials = [
            [
                'title' => 'Surat Lamaran Pekerjaan',
                'content' => <<<'HTML'
<h2>1. Pengertian Surat Lamaran Pekerjaan</h2>
<p>Surat lamaran pekerjaan adalah surat resmi yang dibuat seseorang untuk mengajukan permohonan bekerja pada suatu perusahaan, instansi, atau organisasi. Surat lamaran menjadi salah satu bentuk komunikasi awal antara pelamar dan pihak pemberi kerja. Karena itu, isi surat perlu menunjukkan kesungguhan, kemampuan yang relevan, serta alasan yang masuk akal mengapa pelamar tertarik pada posisi tersebut.</p>
<p>Surat ini digunakan untuk memperkenalkan diri, menyampaikan kualifikasi, serta menunjukkan minat pelamar terhadap posisi yang ditawarkan. Surat yang baik harus disesuaikan dengan informasi lowongan dan kebutuhan perusahaan. Pelamar sebaiknya menonjolkan kemampuan yang benar-benar dimiliki serta menghindari informasi yang berlebihan atau tidak dapat dibuktikan.</p>

<h2>2. Tujuan Surat Lamaran Pekerjaan</h2>
<ul>
<li>Mengajukan permohonan untuk memperoleh pekerjaan.</li>
<li>Memperkenalkan identitas dan latar belakang pelamar.</li>
<li>Menjelaskan pendidikan, pengalaman, dan keterampilan.</li>
<li>Memberikan kesan profesional kepada pihak perusahaan.</li>
</ul>

<h2>3. Ciri-Ciri Surat Lamaran Pekerjaan</h2>
<ul>
<li>Menggunakan bahasa formal dan baku.</li>
<li>Disusun secara singkat, jelas, dan sopan.</li>
<li>Memiliki tujuan yang jelas.</li>
<li>Mencantumkan identitas pelamar.</li>
<li>Menyertakan dokumen pendukung sesuai kebutuhan.</li>
</ul>

<h2>4. Struktur Surat Lamaran Pekerjaan</h2>
<table>
<thead><tr><th>Bagian</th><th>Isi</th></tr></thead>
<tbody>
<tr><td>Tempat dan tanggal</td><td>Menunjukkan lokasi dan waktu penulisan surat.</td></tr>
<tr><td>Alamat tujuan</td><td>Berisi nama atau alamat perusahaan yang dituju.</td></tr>
<tr><td>Salam pembuka</td><td>Ucapan pembuka yang sopan.</td></tr>
<tr><td>Pembuka</td><td>Menjelaskan sumber informasi lowongan dan posisi yang dilamar.</td></tr>
<tr><td>Isi</td><td>Memuat identitas, pendidikan, pengalaman, dan kemampuan pelamar.</td></tr>
<tr><td>Penutup</td><td>Berisi harapan, ucapan terima kasih, dan salam penutup.</td></tr>
<tr><td>Tanda tangan</td><td>Nama lengkap dan tanda tangan pelamar.</td></tr>
</tbody>
</table>

<h2>5. Kaidah Kebahasaan</h2>
<ul>
<li>Menggunakan kata sapaan yang sopan.</li>
<li>Menggunakan kalimat efektif dan tidak bertele-tele.</li>
<li>Menggunakan ejaan dan tanda baca yang tepat.</li>
<li>Menghindari bahasa percakapan.</li>
<li>Menggunakan ungkapan formal, seperti "Dengan hormat" dan "Atas perhatian Bapak/Ibu".</li>
</ul>

<h2>6. Dokumen Pendukung</h2>
<p>Dokumen yang dapat dilampirkan dalam surat lamaran antara lain:</p>
<ul>
<li>Daftar riwayat hidup atau CV.</li>
<li>Salinan ijazah atau surat keterangan lulus.</li>
<li>Transkrip nilai jika diminta.</li>
<li>Portofolio pekerjaan.</li>
<li>Sertifikat keterampilan atau pelatihan.</li>
<li>Pasfoto jika dipersyaratkan.</li>
</ul>

<h2>7. Contoh Surat Lamaran Pekerjaan</h2>
<div class="lesson-example">
<p>Palembang, 8 November 2026</p>
<p>Yth. HRD PT Maju Bersama<br>di Tempat</p>
<p>Dengan hormat,</p>
<p>Berdasarkan informasi lowongan pekerjaan yang saya peroleh melalui situs resmi perusahaan, saya bermaksud mengajukan lamaran untuk posisi Staf Administrasi di PT Maju Bersama.</p>
<p>Berikut identitas singkat saya:</p>
<ul>
<li>Nama: Andi Pratama</li>
<li>Tempat, tanggal lahir: Palembang, 10 Januari 2005</li>
<li>Pendidikan terakhir: SMA</li>
<li>Alamat: Palembang, Sumatera Selatan</li>
</ul>
<p>Saya memiliki kemampuan mengoperasikan komputer, mengelola dokumen, dan bekerja secara teliti. Sebagai bahan pertimbangan, saya melampirkan daftar riwayat hidup dan dokumen pendukung lainnya.</p>
<p>Demikian surat lamaran ini saya sampaikan. Saya berharap memperoleh kesempatan untuk mengikuti tahap seleksi selanjutnya. Atas perhatian Bapak/Ibu, saya mengucapkan terima kasih.</p>
<p>Hormat saya,</p>
<p>Andi Pratama</p>
</div>

<h2>8. Hal yang Perlu Diperhatikan</h2>
<ul>
<li>Pastikan nama perusahaan dan posisi pekerjaan benar.</li>
<li>Gunakan informasi yang sesuai dengan keadaan sebenarnya.</li>
<li>Periksa kembali ejaan dan tata bahasa.</li>
<li>Sesuaikan isi surat dengan persyaratan lowongan.</li>
<li>Jangan melampirkan dokumen yang tidak diminta jika tidak diperlukan.</li>
</ul>

<h2>9. Latihan Pemahaman</h2>
<div class="lesson-example">
<strong>Soal:</strong>
<p>Apa tujuan utama surat lamaran pekerjaan?</p>
<p><strong>Jawaban:</strong> Mengajukan permohonan untuk memperoleh pekerjaan pada perusahaan atau instansi tertentu.</p>
<strong>Soal:</strong>
<p>Mengapa surat lamaran pekerjaan harus menggunakan bahasa formal?</p>
<p><strong>Jawaban:</strong> Karena surat tersebut merupakan komunikasi resmi antara pelamar dan pihak perusahaan.</p>
</div>

<h2>10. Kesimpulan</h2>
<ul>
<li>Surat lamaran pekerjaan merupakan dokumen resmi untuk mengajukan permohonan kerja.</li>
<li>Penulisannya harus memperhatikan struktur dan kelengkapan informasi.</li>
<li>Bahasa yang digunakan harus sopan, formal, dan baku.</li>
<li>Dokumen pendukung perlu disesuaikan dengan persyaratan pekerjaan.</li>
</ul>
HTML
            ],

            [
                'title' => 'Teks Editorial',
                'content' => <<<'HTML'
<h2>1. Pengertian Teks Editorial</h2>
<p>Teks editorial adalah tulisan yang berisi pandangan atau sikap redaksi media terhadap suatu isu atau peristiwa yang sedang menjadi perhatian masyarakat. Sikap redaksi dalam editorial perlu disampaikan melalui alasan yang dapat dipahami, bukan sekadar pernyataan setuju atau tidak setuju. Fakta yang relevan membantu pembaca menilai persoalan secara lebih menyeluruh dan memahami dasar pandangan yang disampaikan.</p>
<p>Teks editorial biasanya membahas masalah sosial, politik, pendidikan, ekonomi, lingkungan, atau persoalan publik lainnya. Isu yang dibahas dapat berkaitan dengan kepentingan masyarakat luas dan memiliki dampak terhadap kehidupan sehari-hari. Karena itu, penulis editorial perlu memeriksa sumber informasi, memahami berbagai sudut pandang, dan menyampaikan kritik secara bertanggung jawab.</p>

<h2>2. Tujuan Teks Editorial</h2>
<ul>
<li>Menyampaikan pandangan terhadap suatu permasalahan.</li>
<li>Memberikan penjelasan mengenai isu aktual.</li>
<li>Mendorong pembaca berpikir kritis.</li>
<li>Memberikan penilaian dan rekomendasi terhadap suatu persoalan.</li>
</ul>

<h2>3. Ciri-Ciri Teks Editorial</h2>
<ul>
<li>Membahas isu yang aktual atau penting.</li>
<li>Mengandung pendapat atau sikap redaksi.</li>
<li>Didukung fakta dan data yang relevan.</li>
<li>Menggunakan argumentasi yang logis.</li>
<li>Memiliki tujuan memengaruhi cara pandang pembaca.</li>
</ul>

<h2>4. Struktur Teks Editorial</h2>
<table>
<thead><tr><th>Struktur</th><th>Penjelasan</th></tr></thead>
<tbody>
<tr><td>Pengenalan isu</td><td>Memperkenalkan masalah atau peristiwa yang dibahas.</td></tr>
<tr><td>Penyampaian argumentasi</td><td>Berisi pandangan, alasan, fakta, dan bukti yang mendukung sikap redaksi.</td></tr>
<tr><td>Penegasan ulang</td><td>Berisi simpulan, penegasan sikap, atau rekomendasi terhadap isu.</td></tr>
</tbody>
</table>

<h2>5. Kaidah Kebahasaan</h2>
<ul>
<li>Adverbia frekuentatif: sering kali, biasanya, kadang-kadang.</li>
<li>Konjungsi kausalitas: sebab, karena, akibatnya.</li>
<li>Konjungsi pertentangan: tetapi, namun, sedangkan.</li>
<li>Kata kerja mental: menilai, menganggap, memperkirakan.</li>
<li>Kata-kata evaluatif: penting, perlu, memprihatinkan.</li>
<li>Pernyataan argumentatif yang didukung fakta.</li>
</ul>

<h2>6. Fakta dan Opini dalam Editorial</h2>
<table>
<thead><tr><th>Fakta</th><th>Opini</th></tr></thead>
<tbody>
<tr><td>Informasi yang dapat dibuktikan kebenarannya.</td><td>Pandangan atau penilaian terhadap suatu masalah.</td></tr>
<tr><td>Didukung data atau kejadian nyata.</td><td>Dapat berbeda antara satu pihak dan pihak lainnya.</td></tr>
<tr><td>Contoh: Sekolah mengadakan kegiatan kebersihan setiap Jumat.</td><td>Contoh: Kegiatan kebersihan sebaiknya diperbanyak.</td></tr>
</tbody>
</table>

<h2>7. Langkah Menyusun Teks Editorial</h2>
<ol>
<li>Memilih isu yang aktual dan penting.</li>
<li>Mengumpulkan informasi dari sumber terpercaya.</li>
<li>Memisahkan fakta dengan opini.</li>
<li>Menentukan sikap atau pandangan terhadap isu.</li>
<li>Menyusun argumentasi yang logis.</li>
<li>Membuat penegasan ulang atau rekomendasi.</li>
<li>Memeriksa kembali ketepatan informasi dan bahasa.</li>
</ol>

<h2>8. Contoh Teks Editorial</h2>
<div class="lesson-example">
<strong>Judul: Pentingnya Mengurangi Sampah Plastik</strong>
<h3>Pengenalan Isu</h3>
<p>Sampah plastik merupakan salah satu persoalan lingkungan yang perlu mendapat perhatian. Penggunaan plastik sekali pakai dalam kehidupan sehari-hari dapat menambah jumlah sampah yang sulit terurai.</p>
<h3>Argumentasi</h3>
<p>Penggunaan plastik yang berlebihan dapat mencemari tanah dan perairan. Jika tidak dikelola dengan baik, sampah plastik juga dapat mengganggu kehidupan hewan dan merusak ekosistem.</p>
<p>Masyarakat perlu membiasakan diri membawa tas belanja sendiri, menggunakan botol minum yang dapat dipakai ulang, serta memilah sampah berdasarkan jenisnya.</p>
<h3>Penegasan Ulang</h3>
<p>Oleh karena itu, pengurangan penggunaan plastik sekali pakai perlu menjadi kebiasaan bersama. Pemerintah, pelaku usaha, dan masyarakat harus bekerja sama untuk menciptakan lingkungan yang lebih bersih.</p>
</div>

<h2>9. Menganalisis Teks Editorial</h2>
<p>Dalam menganalisis teks editorial, perhatikan beberapa hal berikut:</p>
<ul>
<li>Isu utama yang sedang dibahas.</li>
<li>Sikap atau pendapat redaksi.</li>
<li>Fakta yang digunakan sebagai pendukung.</li>
<li>Alasan yang memperkuat argumentasi.</li>
<li>Simpulan atau rekomendasi yang disampaikan.</li>
</ul>

<h2>10. Latihan Pemahaman</h2>
<div class="lesson-example">
<strong>Soal:</strong>
<p>Apa yang membedakan teks editorial dari berita biasa?</p>
<p><strong>Jawaban:</strong> Teks editorial menyampaikan sikap atau pandangan redaksi terhadap suatu isu, sedangkan berita terutama menyajikan informasi mengenai peristiwa.</p>
<strong>Soal:</strong>
<p>Bagian teks editorial yang berisi alasan dan bukti pendukung disebut apa?</p>
<p><strong>Jawaban:</strong> Argumentasi.</p>
</div>

<h2>11. Kesimpulan</h2>
<ul>
<li>Teks editorial menyampaikan pandangan redaksi mengenai isu aktual.</li>
<li>Isu yang dibahas perlu didukung fakta dan data yang relevan.</li>
<li>Argumentasi digunakan untuk memperkuat pendapat.</li>
<li>Penegasan ulang berisi simpulan atau rekomendasi terhadap isu.</li>
</ul>
HTML
            ],

            [
                'title' => 'Novel Sejarah',
                'content' => <<<'HTML'
<h2>1. Pengertian Novel Sejarah</h2>
<p>Novel sejarah adalah karya sastra berbentuk prosa yang mengangkat peristiwa masa lalu sebagai latar atau bagian penting cerita. Novel sejarah dapat memadukan fakta sejarah dengan unsur imajinasi pengarang. Latar sejarah memberikan gambaran mengenai keadaan masyarakat, kebiasaan, nilai, dan konflik pada masa tertentu. Unsur tersebut membuat cerita terasa memiliki konteks waktu, sekaligus membantu pembaca membayangkan kehidupan pada periode yang berbeda dari masa sekarang.</p>
<p>Tokoh dan peristiwa dalam novel sejarah dapat berupa tokoh nyata, tokoh rekaan, atau gabungan keduanya. Meskipun memanfaatkan peristiwa masa lalu, novel sejarah tetap merupakan karya sastra sehingga tidak semua dialog atau pengalaman tokohnya harus dianggap sebagai fakta. Pembaca perlu membedakan informasi sejarah yang dapat diverifikasi dari bagian rekaan yang digunakan untuk membangun cerita.</p>

<h2>2. Tujuan Novel Sejarah</h2>
<ul>
<li>Menghibur pembaca melalui cerita berlatar masa lalu.</li>
<li>Memperkenalkan peristiwa dan suasana sejarah.</li>
<li>Menggambarkan kehidupan masyarakat pada masa tertentu.</li>
<li>Menyampaikan nilai moral dan pesan kehidupan.</li>
</ul>

<h2>3. Ciri-Ciri Novel Sejarah</h2>
<ul>
<li>Memiliki latar waktu pada masa lampau.</li>
<li>Mengangkat peristiwa atau suasana sejarah.</li>
<li>Mengandung unsur fakta dan imajinasi.</li>
<li>Memiliki tokoh, konflik, dan alur cerita.</li>
<li>Menggambarkan kondisi sosial dan budaya pada zamannya.</li>
</ul>

<h2>4. Struktur Novel Sejarah</h2>
<table>
<thead><tr><th>Bagian</th><th>Penjelasan</th></tr></thead>
<tbody>
<tr><td>Orientasi</td><td>Memperkenalkan tokoh, latar, dan situasi awal cerita.</td></tr>
<tr><td>Pengungkapan peristiwa</td><td>Memperkenalkan kejadian yang mulai menggerakkan cerita.</td></tr>
<tr><td>Menuju konflik</td><td>Menampilkan masalah yang semakin berkembang.</td></tr>
<tr><td>Puncak konflik</td><td>Menampilkan bagian paling menegangkan dalam cerita.</td></tr>
<tr><td>Resolusi</td><td>Menjelaskan penyelesaian konflik.</td></tr>
<tr><td>Koda</td><td>Berisi penutup atau pesan yang dapat dipetik dari cerita, jika disajikan.</td></tr>
</tbody>
</table>

<h2>5. Unsur Intrinsik Novel Sejarah</h2>
<ul>
<li>Tema: gagasan utama cerita.</li>
<li>Tokoh: pelaku dalam cerita.</li>
<li>Penokohan: penggambaran sifat dan karakter tokoh.</li>
<li>Alur: rangkaian peristiwa dalam cerita.</li>
<li>Latar: tempat, waktu, dan suasana.</li>
<li>Sudut pandang: cara pengarang menyampaikan cerita.</li>
<li>Amanat: pesan yang ingin disampaikan.</li>
</ul>

<h2>6. Unsur Ekstrinsik Novel Sejarah</h2>
<p>Unsur ekstrinsik berasal dari luar karya sastra, tetapi dapat memengaruhi isi dan penciptaannya.</p>
<ul>
<li>Latar belakang pengarang.</li>
<li>Kondisi sosial dan budaya masyarakat.</li>
<li>Nilai sejarah dan politik.</li>
<li>Nilai moral, agama, dan pendidikan.</li>
<li>Kondisi zaman ketika karya ditulis.</li>
</ul>

<h2>7. Kaidah Kebahasaan</h2>
<ul>
<li>Konjungsi temporal: kemudian, setelah itu, sebelum.</li>
<li>Kata kerja material: berjalan, menyerang, membawa.</li>
<li>Kalimat langsung: digunakan untuk menggambarkan percakapan tokoh.</li>
<li>Kata ganti: aku, dia, mereka.</li>
<li>Keterangan waktu dan tempat untuk menggambarkan suasana sejarah.</li>
</ul>

<h2>8. Perbedaan Fakta Sejarah dan Imajinasi</h2>
<table>
<thead><tr><th>Fakta Sejarah</th><th>Imajinasi</th></tr></thead>
<tbody>
<tr><td>Berdasarkan peristiwa yang memiliki bukti sejarah.</td><td>Dibuat melalui kreativitas pengarang.</td></tr>
<tr><td>Dapat ditelusuri melalui sumber sejarah.</td><td>Digunakan untuk mengembangkan jalan cerita.</td></tr>
<tr><td>Contoh: Proklamasi Kemerdekaan Indonesia pada 17 Agustus 1945.</td><td>Contoh: Dialog pribadi antartokoh rekaan dalam sebuah novel.</td></tr>
</tbody>
</table>

<h2>9. Contoh Kutipan Novel Sejarah</h2>
<div class="lesson-example">
<strong>Judul: Perjalanan Menuju Kemerdekaan</strong>
<p>Pada pagi yang cerah di bulan Agustus 1945, suasana kota dipenuhi ketegangan. Berbagai kabar mengenai keadaan pemerintahan dan perjuangan kemerdekaan mulai menyebar dari satu tempat ke tempat lainnya.</p>
<p>Raka berdiri di depan rumahnya sambil mendengarkan percakapan warga. Ia menyadari bahwa masa depan bangsa sedang berada pada titik yang sangat menentukan.</p>
<p>"Kita harus tetap berharap dan berani memperjuangkan masa depan," ujar seorang pemuda di dekatnya.</p>
<p>Raka mengangguk. Baginya, kemerdekaan bukan sekadar harapan, melainkan cita-cita yang harus diperjuangkan bersama.</p>
<strong>Catatan:</strong>
<p>Kutipan tersebut merupakan contoh cerita rekaan berlatar suasana sejarah, bukan kutipan dokumen sejarah asli.</p>
</div>

<h2>10. Langkah Menganalisis Novel Sejarah</h2>
<ol>
<li>Membaca novel secara menyeluruh.</li>
<li>Mengidentifikasi peristiwa sejarah yang menjadi latar.</li>
<li>Menentukan tema dan tokoh cerita.</li>
<li>Menganalisis alur, latar, dan sudut pandang.</li>
<li>Mengidentifikasi fakta sejarah dan unsur imajinasi.</li>
<li>Menemukan nilai moral dan amanat cerita.</li>
</ol>

<h2>11. Contoh Novel Sejarah Indonesia</h2>
<ul>
<li>Bumi Manusia karya Pramoedya Ananta Toer.</li>
<li>Arus Balik karya Pramoedya Ananta Toer.</li>
<li>Amba karya Laksmi Pamuntjak.</li>
</ul>

<h2>12. Latihan Pemahaman</h2>
<div class="lesson-example">
<strong>Soal:</strong>
<p>Apa yang dimaksud dengan novel sejarah?</p>
<p><strong>Jawaban:</strong> Karya sastra prosa yang menggunakan peristiwa atau suasana masa lalu sebagai latar cerita dengan memadukan unsur sejarah dan imajinasi.</p>
<strong>Soal:</strong>
<p>Apa perbedaan unsur intrinsik dan ekstrinsik?</p>
<p><strong>Jawaban:</strong> Unsur intrinsik membangun cerita dari dalam, sedangkan unsur ekstrinsik berasal dari luar karya dan memengaruhi penciptaannya.</p>
</div>

<h2>13. Kesimpulan</h2>
<ul>
<li>Novel sejarah merupakan karya sastra yang mengangkat kehidupan masa lalu.</li>
<li>Novel sejarah memadukan fakta sejarah dan imajinasi pengarang.</li>
<li>Unsur intrinsik membangun cerita dari dalam, sedangkan unsur ekstrinsik berasal dari luar karya.</li>
<li>Pembaca perlu membedakan fakta sejarah dengan bagian rekaan dalam cerita.</li>
</ul>
HTML
            ],
        ];

        DB::transaction(function () use ($subject, $materials) {
            foreach ($materials as $material) {
                Material::updateOrCreate(
                    [
                        'subject_id' => $subject->id,
                        'grade' => '12',
                        'title' => $material['title'],
                    ],
                    [
                        'content' => $material['content'],
                    ]
                );
            }
        });

        $this->command->info('Berhasil memperbarui 3 materi Bahasa Indonesia Kelas 12.');
    }
}
