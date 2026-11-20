<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Material;
use Illuminate\Support\Facades\DB;

class BahasaIndonesiaKelas11Seeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Bahasa Indonesia')->firstOrFail();

        $materials = [
            [
                'title' => 'Teks Prosedur',
                'content' => <<<'HTML'
<h2>1. Pengertian Teks Prosedur</h2>
<p>Teks prosedur adalah teks yang berisi langkah-langkah atau tahapan untuk melakukan suatu kegiatan, menggunakan suatu alat, atau membuat sesuatu secara berurutan. Teks ini disusun agar pembaca dapat mengikuti petunjuk dengan mudah dan memperoleh hasil sesuai tujuan.</p>
<p>Dalam kehidupan sehari-hari, teks prosedur sering ditemukan pada buku panduan, resep makanan, petunjuk penggunaan perangkat elektronik, tutorial, hingga tata cara pendaftaran suatu layanan. Informasi dalam teks prosedur harus disampaikan secara jelas agar tidak menimbulkan kesalahan dalam pelaksanaannya.</p>
<p>Contohnya adalah petunjuk membuat makanan, cara mengoperasikan komputer, langkah mengirim dokumen melalui surat elektronik, dan prosedur keselamatan di laboratorium.</p>

<h2>2. Tujuan Teks Prosedur</h2>
<ul>
<li>Memberikan petunjuk kepada pembaca dalam melakukan suatu kegiatan.</li>
<li>Menjelaskan tahapan kerja secara runtut dan sistematis.</li>
<li>Membantu pembaca memperoleh hasil sesuai tujuan yang diharapkan.</li>
<li>Mengurangi kemungkinan kesalahan ketika melakukan suatu pekerjaan.</li>
<li>Memberikan informasi mengenai alat, bahan, dan hal-hal yang perlu diperhatikan.</li>
</ul>
<p>Teks prosedur tidak hanya menjelaskan apa yang harus dilakukan, tetapi juga bagaimana suatu kegiatan dilaksanakan dengan benar. Oleh sebab itu, urutan langkah dan kejelasan informasi menjadi hal yang sangat penting.</p>

<h2>3. Ciri-Ciri Teks Prosedur</h2>
<ul>
<li>Berisi langkah-langkah yang harus dilakukan untuk mencapai tujuan tertentu.</li>
<li>Disusun secara sistematis dan berurutan.</li>
<li>Menggunakan kalimat perintah atau imperatif.</li>
<li>Menggunakan kata kerja tindakan yang menunjukkan aktivitas.</li>
<li>Menggunakan kata penghubung yang menunjukkan urutan waktu.</li>
<li>Memuat informasi alat dan bahan apabila kegiatan membutuhkannya.</li>
<li>Menggunakan bahasa yang jelas, singkat, dan mudah dipahami.</li>
</ul>
<p>Misalnya, kalimat "Masukkan berkas ke dalam folder" menunjukkan perintah yang harus dilakukan. Sementara itu, kata "selanjutnya" menunjukkan bahwa terdapat tahapan berikutnya yang harus dikerjakan.</p>

<h2>4. Struktur Teks Prosedur</h2>
<table>
<thead><tr><th>Struktur</th><th>Penjelasan</th></tr></thead>
<tbody>
<tr><td>Tujuan</td><td>Menjelaskan hasil atau kegiatan yang ingin dicapai melalui prosedur.</td></tr>
<tr><td>Alat dan bahan</td><td>Berisi perlengkapan atau bahan yang diperlukan untuk melaksanakan kegiatan, jika dibutuhkan.</td></tr>
<tr><td>Langkah-langkah</td><td>Menjelaskan tahapan kegiatan secara berurutan agar pembaca dapat mengikutinya.</td></tr>
<tr><td>Penutup</td><td>Berisi hasil akhir, saran, atau penegasan setelah seluruh langkah dilakukan.</td></tr>
</tbody>
</table>
<p>Setiap bagian memiliki fungsi yang saling melengkapi. Tujuan memberikan gambaran hasil yang ingin dicapai, alat dan bahan menjelaskan kebutuhan, sedangkan langkah-langkah menjadi inti dari teks prosedur.</p>

<h2>5. Kaidah Kebahasaan</h2>
<ul>
<li>Kalimat imperatif: kalimat yang berisi perintah, misalnya "Masukkan air ke dalam wadah".</li>
<li>Kalimat deklaratif: kalimat yang memberikan informasi atau penjelasan.</li>
<li>Kalimat interogatif: kalimat yang berisi pertanyaan.</li>
<li>Konjungsi temporal: kata penghubung urutan waktu, seperti kemudian, setelah itu, dan selanjutnya.</li>
<li>Kata kerja material: kata kerja yang menunjukkan tindakan, seperti potong, aduk, masukkan, dan tekan.</li>
<li>Kata keterangan: memberikan informasi tambahan mengenai cara, waktu, atau keadaan, seperti secara perlahan dan selama lima menit.</li>
</ul>
<p>Penggunaan kaidah kebahasaan tersebut membantu pembaca memahami petunjuk. Kalimat perintah digunakan untuk mengarahkan tindakan, sedangkan konjungsi temporal membantu menunjukkan urutan kegiatan.</p>

<h2>6. Jenis Teks Prosedur</h2>
<table>
<thead><tr><th>Jenis</th><th>Penjelasan</th></tr></thead>
<tbody>
<tr><td>Prosedur sederhana</td><td>Memiliki sedikit langkah dan mudah dilakukan, misalnya cara menyalakan lampu.</td></tr>
<tr><td>Prosedur kompleks</td><td>Memiliki banyak tahapan yang harus dilakukan secara berurutan, misalnya prosedur pembuatan kartu identitas.</td></tr>
<tr><td>Prosedur protokol</td><td>Langkah-langkahnya relatif fleksibel dan tidak selalu harus dilakukan dengan urutan yang kaku.</td></tr>
</tbody>
</table>
<p>Perbedaan ketiga jenis tersebut terletak pada jumlah tahapan dan tingkat kerumitan kegiatan. Prosedur sederhana lebih mudah dilakukan, sedangkan prosedur kompleks membutuhkan perhatian lebih karena terdiri atas beberapa tahapan.</p>

<h2>7. Contoh Teks Prosedur</h2>
<div class="lesson-example">
<strong>Judul: Cara Membuat Teh Manis</strong>
<h3>Tujuan</h3>
<p>Membuat minuman teh manis yang dapat dinikmati dalam keadaan hangat.</p>
<h3>Alat dan Bahan</h3>
<ul>
<li>Satu kantong teh.</li>
<li>Dua sendok gula.</li>
<li>Air panas secukupnya.</li>
<li>Gelas dan sendok.</li>
</ul>
<h3>Langkah-Langkah</h3>
<ol>
<li>Siapkan gelas dan masukkan gula.</li>
<li>Masukkan kantong teh ke dalam gelas.</li>
<li>Tuangkan air panas secukupnya.</li>
<li>Aduk hingga gula larut.</li>
<li>Diamkan beberapa saat sampai warna teh keluar.</li>
<li>Angkat kantong teh dan aduk kembali jika diperlukan.</li>
<li>Teh manis siap disajikan.</li>
</ol>
<h3>Penutup</h3>
<p>Teh manis dapat dinikmati sesuai selera, baik dalam keadaan hangat maupun dingin.</p>
</div>
<p>Contoh tersebut menunjukkan bahwa teks prosedur memiliki tujuan yang jelas, mencantumkan kebutuhan yang diperlukan, dan menjelaskan langkah-langkah secara berurutan. Jika salah satu tahapan tidak dilakukan, hasil yang diperoleh mungkin tidak sesuai dengan yang diharapkan.</p>

<h2>8. Langkah Menyusun Teks Prosedur</h2>
<ol>
<li>Menentukan kegiatan atau tujuan yang akan dijelaskan.</li>
<li>Mengumpulkan informasi mengenai alat dan bahan yang dibutuhkan.</li>
<li>Mencatat seluruh tahapan kegiatan secara lengkap.</li>
<li>Menyusun tahapan berdasarkan urutan yang logis.</li>
<li>Menggunakan kalimat perintah dan bahasa yang jelas.</li>
<li>Menambahkan peringatan apabila terdapat langkah yang membutuhkan perhatian khusus.</li>
<li>Memeriksa kembali urutan dan kelengkapan langkah sebelum teks digunakan.</li>
</ol>
<p>Penyusunan teks prosedur sebaiknya didasarkan pada kegiatan yang benar-benar dipahami atau telah dicoba. Dengan demikian, petunjuk yang diberikan dapat dilaksanakan dan tidak membingungkan pembaca.</p>

<h2>9. Latihan Pemahaman</h2>
<div class="lesson-example">
<strong>Soal:</strong>
<p>Kata "kemudian", "selanjutnya", dan "setelah itu" termasuk jenis kata apa?</p>
<p><strong>Jawaban:</strong> Konjungsi temporal atau kata penghubung yang menunjukkan urutan waktu.</p>
<strong>Soal:</strong>
<p>Apa fungsi bagian langkah-langkah dalam teks prosedur?</p>
<p><strong>Jawaban:</strong> Menjelaskan tahapan yang harus dilakukan untuk mencapai tujuan.</p>
<strong>Soal:</strong>
<p>Mengapa langkah-langkah dalam teks prosedur harus disusun secara berurutan?</p>
<p><strong>Jawaban:</strong> Agar pembaca dapat mengikuti petunjuk dengan benar dan menghindari kesalahan dalam melakukan kegiatan.</p>
</div>

<h2>10. Kesimpulan</h2>
<ul>
<li>Teks prosedur merupakan teks yang berisi petunjuk atau tahapan untuk melakukan suatu kegiatan secara sistematis.</li>
<li>Tujuan teks prosedur adalah membantu pembaca melaksanakan kegiatan dan memperoleh hasil sesuai yang diharapkan.</li>
<li>Struktur teks prosedur meliputi tujuan, alat dan bahan, langkah-langkah, serta penutup.</li>
<li>Kaidah kebahasaannya meliputi kalimat imperatif, konjungsi temporal, kata kerja material, dan kata keterangan.</li>
<li>Teks prosedur terdiri atas prosedur sederhana, kompleks, dan protokol.</li>
<li>Penyusunan teks prosedur harus memperhatikan kejelasan informasi, kelengkapan tahapan, dan ketepatan urutan.</li>
</ul>
HTML
            ],

            [
                'title' => 'Teks Ceramah',
                'content' => <<<'HTML'
<h2>1. Pengertian Teks Ceramah</h2>
<p>Teks ceramah adalah teks yang berisi penyampaian informasi, pengetahuan, nasihat, atau pesan kepada pendengar secara lisan. Ceramah biasanya disampaikan oleh seseorang yang memiliki pengetahuan mengenai topik tertentu di hadapan individu atau kelompok.</p>
<p>Dalam kegiatan ceramah, pembicara menyampaikan gagasan dengan tujuan memberikan pemahaman, memengaruhi sikap, atau mengajak pendengar melakukan suatu tindakan. Topik ceramah dapat berkaitan dengan pendidikan, kesehatan, lingkungan, sosial, budaya, maupun keagamaan.</p>
<p>Teks ceramah biasanya disiapkan terlebih dahulu agar pembicara dapat menyampaikan materi secara runtut. Walaupun disampaikan secara lisan, isi ceramah tetap perlu memiliki susunan yang jelas dan didukung oleh informasi yang dapat dipercaya.</p>

<h2>2. Tujuan Ceramah</h2>
<ul>
<li>Menyampaikan informasi dan pengetahuan kepada pendengar.</li>
<li>Mengajak pendengar melakukan tindakan yang positif.</li>
<li>Memberikan nasihat dan motivasi dalam kehidupan sehari-hari.</li>
<li>Meningkatkan kesadaran pendengar terhadap suatu permasalahan.</li>
<li>Mengembangkan pemahaman dan cara pandang terhadap suatu topik.</li>
</ul>
<p>Tujuan ceramah dapat berbeda sesuai dengan topik yang dibahas. Ceramah tentang kesehatan, misalnya, bertujuan memberikan pengetahuan mengenai pola hidup sehat sekaligus mendorong pendengar menerapkannya.</p>

<h2>3. Ciri-Ciri Teks Ceramah</h2>
<ul>
<li>Memiliki topik atau tema tertentu.</li>
<li>Disampaikan kepada khalayak atau kelompok pendengar.</li>
<li>Mengandung informasi, gagasan, pendapat, atau pesan.</li>
<li>Menggunakan bahasa yang jelas dan komunikatif.</li>
<li>Dapat disertai fakta, contoh, dan argumentasi.</li>
<li>Memiliki bagian pembukaan, isi, dan penutup.</li>
<li>Sering menggunakan kalimat persuasif untuk mengajak pendengar.</li>
</ul>
<p>Ciri-ciri tersebut membedakan ceramah dari percakapan biasa. Ceramah memiliki tujuan penyampaian yang jelas dan materi yang disusun agar pendengar dapat memahami pesan pembicara.</p>

<h2>4. Struktur Teks Ceramah</h2>
<table>
<thead><tr><th>Struktur</th><th>Penjelasan</th></tr></thead>
<tbody>
<tr><td>Pembukaan</td><td>Berisi salam pembuka, sapaan, pengantar, dan pengenalan topik yang akan dibahas.</td></tr>
<tr><td>Isi</td><td>Berisi penjelasan materi, pendapat, fakta, alasan, dan contoh pendukung.</td></tr>
<tr><td>Penutup</td><td>Berisi kesimpulan, ajakan, permohonan maaf, ucapan terima kasih, dan salam penutup.</td></tr>
</tbody>
</table>
<p>Pembukaan berfungsi menarik perhatian pendengar dan memperkenalkan pokok pembahasan. Bagian isi merupakan bagian utama yang memuat penjelasan secara terperinci. Sementara itu, penutup digunakan untuk menegaskan kembali pesan penting yang ingin disampaikan.</p>

<h2>5. Kaidah Kebahasaan</h2>
<ul>
<li>Kata sapaan: hadirin, saudara-saudara, teman-teman.</li>
<li>Kata ganti orang: kita, saya, Anda.</li>
<li>Konjungsi kausalitas: karena, sebab, sehingga.</li>
<li>Konjungsi argumentatif: oleh karena itu, dengan demikian.</li>
<li>Kalimat persuasif: kalimat yang mengajak atau memengaruhi pendengar.</li>
<li>Kata teknis: istilah khusus sesuai topik ceramah.</li>
<li>Kalimat deklaratif: kalimat yang memberikan informasi atau penjelasan.</li>
</ul>
<p>Bahasa dalam ceramah perlu disesuaikan dengan karakteristik pendengar. Ceramah untuk pelajar, misalnya, dapat menggunakan bahasa yang mudah dipahami dan contoh yang dekat dengan kehidupan sekolah.</p>

<h2>6. Metode Penyampaian Ceramah</h2>
<table>
<thead><tr><th>Metode</th><th>Penjelasan</th></tr></thead>
<tbody>
<tr><td>Impromptu</td><td>Ceramah disampaikan secara spontan tanpa persiapan naskah lengkap.</td></tr>
<tr><td>Menghafal</td><td>Penceramah menghafalkan materi yang telah disiapkan sebelumnya.</td></tr>
<tr><td>Membaca naskah</td><td>Penceramah menyampaikan ceramah dengan membaca teks yang telah dibuat.</td></tr>
<tr><td>Ekstemporan</td><td>Penceramah menggunakan catatan pokok-pokok materi sebagai panduan penyampaian.</td></tr>
</tbody>
</table>
<p>Setiap metode memiliki kelebihan dan kekurangan. Metode membaca naskah membantu menjaga ketepatan isi, sedangkan metode ekstemporan memungkinkan pembicara menyampaikan materi dengan lebih alami karena hanya menggunakan catatan sebagai panduan.</p>

<h2>7. Langkah Menyusun Teks Ceramah</h2>
<ol>
<li>Menentukan tema atau topik ceramah yang sesuai dengan kebutuhan pendengar.</li>
<li>Menentukan tujuan penyampaian, apakah untuk memberikan informasi, nasihat, atau ajakan.</li>
<li>Mengumpulkan fakta dan informasi yang relevan dari sumber terpercaya.</li>
<li>Menyusun kerangka pembukaan, isi, dan penutup.</li>
<li>Mengembangkan kerangka menjadi naskah ceramah yang runtut.</li>
<li>Memeriksa ketepatan informasi dan penggunaan bahasa.</li>
<li>Berlatih menyampaikan ceramah dengan jelas dan percaya diri.</li>
</ol>
<p>Dalam menyusun ceramah, pembicara perlu menghindari informasi yang belum terbukti kebenarannya. Penggunaan contoh nyata dan data yang sesuai dapat membuat materi lebih mudah dipahami serta meningkatkan kepercayaan pendengar.</p>

<h2>8. Contoh Teks Ceramah</h2>
<div class="lesson-example">
<strong>Judul: Pentingnya Disiplin dalam Kehidupan Pelajar</strong>
<h3>Pembukaan</h3>
<p>Selamat pagi dan salam sejahtera bagi kita semua.</p>
<p>Yang saya hormati Bapak dan Ibu Guru serta teman-teman yang saya banggakan. Pada kesempatan ini, saya akan menyampaikan ceramah mengenai pentingnya disiplin dalam kehidupan pelajar.</p>
<h3>Isi</h3>
<p>Disiplin merupakan sikap menaati aturan dan melaksanakan tanggung jawab dengan baik. Sebagai pelajar, kita perlu membiasakan diri untuk datang tepat waktu, mengerjakan tugas, dan mengikuti kegiatan pembelajaran dengan sungguh-sungguh.</p>
<p>Kebiasaan disiplin dapat membantu kita mengatur waktu, meningkatkan tanggung jawab, dan mencapai tujuan belajar. Sebaliknya, kebiasaan menunda pekerjaan dapat membuat tugas menumpuk dan menghambat proses belajar.</p>
<p>Disiplin tidak hanya diperlukan di sekolah, tetapi juga dalam kehidupan sehari-hari. Kita dapat memulainya dengan hal sederhana, seperti menyiapkan perlengkapan sekolah, membuat jadwal belajar, dan menggunakan waktu secara bijaksana.</p>
<p>Oleh karena itu, marilah kita mulai membangun kedisiplinan dari hal-hal sederhana. Jika dilakukan secara konsisten, kebiasaan tersebut dapat membentuk pribadi yang lebih bertanggung jawab.</p>
<h3>Penutup</h3>
<p>Demikian ceramah yang dapat saya sampaikan. Semoga kita semua dapat menjadi pribadi yang lebih disiplin dan bertanggung jawab.</p>
<p>Terima kasih atas perhatian teman-teman. Selamat pagi.</p>
</div>
<p>Contoh tersebut memperlihatkan bahwa ceramah memiliki pembukaan untuk memperkenalkan topik, isi yang menjelaskan gagasan dan alasan, serta penutup yang menegaskan pesan utama.</p>

<h2>9. Teknik Menyampaikan Ceramah</h2>
<ul>
<li>Gunakan suara yang jelas dan dapat didengar seluruh pendengar.</li>
<li>Perhatikan intonasi dan kecepatan berbicara agar tidak monoton.</li>
<li>Gunakan bahasa yang sesuai dengan karakteristik pendengar.</li>
<li>Jaga kontak mata dengan audiens untuk membangun komunikasi.</li>
<li>Gunakan contoh yang dekat dengan kehidupan sehari-hari.</li>
<li>Hindari membaca naskah secara monoton dari awal hingga akhir.</li>
<li>Atur sikap tubuh dan ekspresi agar penyampaian terlihat percaya diri.</li>
<li>Perhatikan durasi agar materi dapat disampaikan secara efektif.</li>
</ul>
<p>Teknik penyampaian yang baik membantu pendengar tetap memperhatikan materi. Pembicara juga perlu memahami isi ceramah sehingga mampu menjelaskan materi tanpa hanya bergantung pada naskah.</p>

<h2>10. Latihan Pemahaman</h2>
<div class="lesson-example">
<strong>Soal:</strong>
<p>Bagian teks ceramah yang berisi salam, sapaan, dan pengenalan topik disebut apa?</p>
<p><strong>Jawaban:</strong> Pembukaan.</p>
<strong>Soal:</strong>
<p>Apa tujuan utama penggunaan kalimat persuasif dalam ceramah?</p>
<p><strong>Jawaban:</strong> Mengajak atau memengaruhi pendengar agar menerima gagasan atau melakukan tindakan tertentu.</p>
<strong>Soal:</strong>
<p>Mengapa informasi dalam teks ceramah perlu didukung fakta?</p>
<p><strong>Jawaban:</strong> Agar informasi lebih dapat dipercaya, tidak menyesatkan, dan dapat dipertanggungjawabkan.</p>
</div>

<h2>11. Kesimpulan</h2>
<ul>
<li>Teks ceramah merupakan teks yang digunakan untuk menyampaikan informasi, pengetahuan, nasihat, dan ajakan kepada pendengar secara lisan.</li>
<li>Tujuan ceramah dapat berupa memberikan informasi, meningkatkan kesadaran, memberikan motivasi, dan mengajak melakukan tindakan positif.</li>
<li>Struktur teks ceramah terdiri atas pembukaan, isi, dan penutup.</li>
<li>Kaidah kebahasaan ceramah meliputi kata sapaan, kata ganti orang, konjungsi, kalimat persuasif, dan kata teknis.</li>
<li>Metode penyampaian ceramah terdiri atas impromptu, menghafal, membaca naskah, dan ekstemporan.</li>
<li>Penyampaian ceramah yang baik membutuhkan penguasaan materi, bahasa yang komunikatif, serta teknik berbicara yang tepat.</li>
</ul>
HTML
            ],

            [
                'title' => 'Karya Ilmiah',
                'content' => <<<'HTML'
<h2>1. Pengertian Karya Ilmiah</h2>
<p>Karya ilmiah adalah tulisan yang membahas suatu masalah berdasarkan kajian, pengamatan, penelitian, atau pengumpulan informasi dengan menggunakan metode dan kaidah ilmiah. Karya ilmiah disusun secara sistematis, logis, objektif, dan didukung oleh sumber yang dapat dipertanggungjawabkan.</p>
<p>Penulisan karya ilmiah bertujuan menyampaikan informasi atau hasil pemikiran secara terstruktur. Isi karya ilmiah tidak hanya berdasarkan pendapat pribadi, tetapi harus didukung oleh data, fakta, teori, dan referensi yang relevan.</p>
<p>Contoh karya ilmiah antara lain makalah, artikel ilmiah, laporan penelitian, skripsi, tesis, dan disertasi. Tingkat kedalaman pembahasannya berbeda-beda sesuai tujuan dan jenjang pendidikan.</p>

<h2>2. Tujuan Karya Ilmiah</h2>
<ul>
<li>Menyampaikan hasil penelitian atau kajian kepada pembaca.</li>
<li>Menjelaskan suatu masalah berdasarkan bukti dan informasi yang relevan.</li>
<li>Menambah pengetahuan serta wawasan pembaca.</li>
<li>Melatih kemampuan berpikir kritis, logis, dan sistematis.</li>
<li>Memberikan solusi atau rekomendasi terhadap suatu permasalahan.</li>
<li>Mengembangkan ilmu pengetahuan melalui hasil kajian dan penelitian.</li>
</ul>
<p>Karya ilmiah juga dapat menjadi sarana untuk menyampaikan temuan baru atau mengembangkan pemahaman terhadap suatu permasalahan. Dengan demikian, penulis perlu memastikan bahwa setiap pembahasan memiliki dasar yang jelas.</p>

<h2>3. Ciri-Ciri Karya Ilmiah</h2>
<ul>
<li>Objektif: berdasarkan data dan fakta, bukan semata-mata pendapat pribadi.</li>
<li>Sistematis: disusun mengikuti urutan dan struktur yang jelas.</li>
<li>Logis: penjelasan dan kesimpulan dapat diterima oleh akal.</li>
<li>Empiris: didukung oleh pengamatan atau bukti jika berkaitan dengan penelitian empiris.</li>
<li>Menggunakan bahasa baku dan formal.</li>
<li>Mencantumkan sumber rujukan yang digunakan.</li>
<li>Dapat dipertanggungjawabkan berdasarkan metode dan sumber informasi.</li>
</ul>
<p>Ciri-ciri tersebut menunjukkan bahwa karya ilmiah harus disusun secara cermat. Penulis tidak boleh membuat kesimpulan yang tidak sesuai dengan data atau mengubah hasil penelitian hanya agar mendukung pendapat tertentu.</p>

<h2>4. Jenis-Jenis Karya Ilmiah</h2>
<table>
<thead><tr><th>Jenis</th><th>Penjelasan</th></tr></thead>
<tbody>
<tr><td>Makalah</td><td>Karya tulis yang membahas suatu topik berdasarkan kajian pustaka atau penelitian.</td></tr>
<tr><td>Artikel ilmiah</td><td>Tulisan ilmiah yang disusun untuk dipublikasikan dalam jurnal atau media ilmiah.</td></tr>
<tr><td>Laporan penelitian</td><td>Tulisan yang menjelaskan proses, metode, dan hasil suatu penelitian.</td></tr>
<tr><td>Skripsi</td><td>Karya ilmiah sebagai salah satu syarat penyelesaian pendidikan sarjana.</td></tr>
<tr><td>Tesis</td><td>Karya ilmiah pada jenjang pendidikan magister.</td></tr>
<tr><td>Disertasi</td><td>Karya ilmiah pada jenjang pendidikan doktor.</td></tr>
</tbody>
</table>
<p>Jenis karya ilmiah dapat dibedakan berdasarkan tujuan, bentuk penyajian, dan tingkat pendidikan. Makalah biasanya digunakan untuk membahas suatu topik secara lebih ringkas, sedangkan laporan penelitian menjelaskan proses penelitian secara lebih terperinci.</p>

<h2>5. Struktur Umum Karya Ilmiah</h2>
<table>
<thead><tr><th>Bagian</th><th>Isi</th></tr></thead>
<tbody>
<tr><td>Judul</td><td>Menggambarkan topik atau masalah yang dibahas.</td></tr>
<tr><td>Pendahuluan</td><td>Berisi latar belakang, rumusan masalah, dan tujuan penulisan.</td></tr>
<tr><td>Tinjauan pustaka</td><td>Berisi teori dan penelitian terdahulu yang relevan.</td></tr>
<tr><td>Metode</td><td>Menjelaskan pendekatan dan cara pengumpulan atau analisis data.</td></tr>
<tr><td>Hasil dan pembahasan</td><td>Menyajikan hasil serta analisis berdasarkan data.</td></tr>
<tr><td>Penutup</td><td>Berisi kesimpulan dan saran.</td></tr>
<tr><td>Daftar pustaka</td><td>Berisi sumber yang digunakan dalam penulisan.</td></tr>
</tbody>
</table>
<p>Susunan tersebut dapat berbeda sesuai jenis karya ilmiah dan pedoman lembaga atau penerbit. Setiap bagian memiliki fungsi tersendiri, mulai dari memperkenalkan masalah hingga menyampaikan hasil pembahasan.</p>
<p>Bagian pendahuluan menjelaskan alasan suatu masalah perlu dikaji. Tinjauan pustaka memberikan dasar teori, sedangkan metode menjelaskan cara memperoleh informasi. Hasil dan pembahasan digunakan untuk menyajikan serta menafsirkan temuan.</p>

<h2>6. Langkah Menyusun Karya Ilmiah</h2>
<ol>
<li>Menentukan topik yang sesuai dan memiliki ruang lingkup yang jelas.</li>
<li>Mengidentifikasi masalah yang akan dibahas.</li>
<li>Merumuskan tujuan dan pertanyaan penelitian.</li>
<li>Mencari sumber informasi yang terpercaya dan relevan.</li>
<li>Menentukan metode yang sesuai dengan tujuan penelitian.</li>
<li>Mengumpulkan dan menganalisis data secara objektif.</li>
<li>Menyusun pembahasan berdasarkan hasil analisis.</li>
<li>Membuat kesimpulan dan saran sesuai hasil pembahasan.</li>
<li>Mencantumkan seluruh sumber rujukan yang digunakan.</li>
<li>Melakukan pemeriksaan dan penyuntingan akhir.</li>
</ol>
<p>Dalam proses penyusunan, penulis harus memastikan bahwa setiap informasi yang digunakan memiliki sumber yang jelas. Data perlu dianalisis sesuai metode yang telah ditentukan agar hasilnya tidak menyimpang dari tujuan penelitian.</p>

<h2>7. Kaidah Kebahasaan</h2>
<ul>
<li>Menggunakan bahasa Indonesia baku.</li>
<li>Menggunakan istilah ilmiah sesuai bidang pembahasan.</li>
<li>Mengutamakan kalimat efektif dan tidak bertele-tele.</li>
<li>Menggunakan kata yang bermakna jelas dan tidak ambigu.</li>
<li>Menghindari bahasa percakapan yang tidak sesuai konteks.</li>
<li>Menggunakan kutipan dan daftar pustaka secara konsisten.</li>
<li>Menggunakan kata penghubung yang sesuai untuk menjelaskan hubungan antargagasan.</li>
</ul>
<p>Bahasa karya ilmiah harus bersifat formal dan mudah dipahami. Kalimat yang terlalu panjang atau memiliki makna ganda sebaiknya diperbaiki agar pembaca dapat memahami isi pembahasan dengan tepat.</p>

<h2>8. Contoh Kerangka Karya Ilmiah</h2>
<div class="lesson-example">
<strong>Judul: Pengaruh Penggunaan Media Digital terhadap Kebiasaan Belajar Siswa</strong>
<h3>A. Pendahuluan</h3>
<p>Perkembangan teknologi digital telah memengaruhi berbagai kegiatan manusia, termasuk proses belajar siswa. Media digital dapat dimanfaatkan untuk memperoleh materi dan informasi pembelajaran.</p>
<h3>B. Rumusan Masalah</h3>
<p>Bagaimana penggunaan media digital memengaruhi kebiasaan belajar siswa?</p>
<h3>C. Tujuan</h3>
<p>Mengetahui hubungan penggunaan media digital dengan kebiasaan belajar siswa.</p>
<h3>D. Metode</h3>
<p>Pengumpulan informasi dapat dilakukan melalui kuesioner dan kajian pustaka. Hasilnya dianalisis sesuai metode yang telah ditentukan.</p>
<h3>E. Kesimpulan</h3>
<p>Kesimpulan disusun berdasarkan hasil pengumpulan dan analisis data, bukan berdasarkan dugaan semata.</p>
</div>
<p>Kerangka tersebut merupakan gambaran sederhana susunan karya ilmiah. Dalam penulisan sebenarnya, setiap bagian perlu dikembangkan sesuai data, teori, dan pedoman penulisan yang digunakan.</p>

<h2>9. Kutipan dan Daftar Pustaka</h2>
<p>Kutipan digunakan ketika penulis mengambil gagasan, teori, atau informasi dari sumber lain. Sumber tersebut harus dicantumkan agar asal informasi dapat diketahui dan pembaca dapat menelusuri referensi yang digunakan.</p>
<p>Kutipan dapat ditulis secara langsung dengan mengambil pernyataan sesuai sumber atau secara tidak langsung dengan menyampaikan kembali gagasan menggunakan kalimat sendiri tanpa mengubah makna aslinya.</p>
<p>Contoh format daftar pustaka buku:</p>
<div class="lesson-visual">
<div class="visual-equation">Nama Belakang, Nama Depan. Tahun. Judul Buku. Kota: Penerbit.</div>
</div>
<p>Format penulisan dapat disesuaikan dengan gaya sitasi yang diminta, seperti APA atau IEEE. Hal terpenting adalah menggunakan format secara konsisten dan mencantumkan sumber yang benar-benar digunakan.</p>

<h2>10. Etika Penulisan Karya Ilmiah</h2>
<ul>
<li>Tidak melakukan plagiarisme atau mengambil karya orang lain tanpa pengakuan.</li>
<li>Mencantumkan sumber informasi yang digunakan.</li>
<li>Tidak memalsukan atau mengubah data penelitian.</li>
<li>Menyajikan hasil secara jujur dan objektif.</li>
<li>Menghargai karya dan pendapat orang lain.</li>
<li>Membedakan pendapat pribadi dengan informasi yang berasal dari sumber rujukan.</li>
</ul>
<p>Etika penulisan merupakan bagian penting dalam karya ilmiah. Penulis bertanggung jawab terhadap keaslian tulisan, ketepatan data, dan kebenaran informasi yang disampaikan.</p>

<h2>11. Latihan Pemahaman</h2>
<div class="lesson-example">
<strong>Soal:</strong>
<p>Apa yang dimaksud dengan plagiarisme?</p>
<p><strong>Jawaban:</strong> Tindakan mengambil atau menggunakan karya maupun gagasan orang lain tanpa memberikan pengakuan atau mencantumkan sumber secara semestinya.</p>
<strong>Soal:</strong>
<p>Bagian karya ilmiah yang berisi tujuan, latar belakang, dan rumusan masalah biasanya disebut apa?</p>
<p><strong>Jawaban:</strong> Pendahuluan.</p>
<strong>Soal:</strong>
<p>Mengapa penulis karya ilmiah harus mencantumkan daftar pustaka?</p>
<p><strong>Jawaban:</strong> Untuk menunjukkan sumber informasi yang digunakan, menghargai karya orang lain, dan membantu pembaca menelusuri referensi.</p>
</div>

<h2>12. Kesimpulan</h2>
<ul>
<li>Karya ilmiah merupakan tulisan yang disusun berdasarkan kajian atau penelitian dengan metode yang dapat dipertanggungjawabkan.</li>
<li>Karya ilmiah bertujuan menyampaikan informasi, menjelaskan masalah, mengembangkan pengetahuan, dan memberikan solusi berdasarkan bukti.</li>
<li>Ciri karya ilmiah meliputi objektif, sistematis, logis, menggunakan bahasa baku, dan didukung sumber rujukan.</li>
<li>Jenis karya ilmiah antara lain makalah, artikel ilmiah, laporan penelitian, skripsi, tesis, dan disertasi.</li>
<li>Struktur umum karya ilmiah meliputi judul, pendahuluan, tinjauan pustaka, metode, hasil dan pembahasan, penutup, serta daftar pustaka.</li>
<li>Penulisan karya ilmiah harus memperhatikan kaidah kebahasaan, ketepatan data, kutipan, dan etika akademik.</li>
</ul>
HTML
            ],
        ];

        DB::transaction(function () use ($subject, $materials) {
            foreach ($materials as $material) {
                Material::updateOrCreate(
                    [
                        'subject_id' => $subject->id,
                        'grade' => '11',
                        'title' => $material['title'],
                    ],
                    [
                        'content' => $material['content'],
                    ]
                );
            }
        });

        $this->command->info('Berhasil memperbarui 3 materi Bahasa Indonesia Kelas 11.');
    }
}
