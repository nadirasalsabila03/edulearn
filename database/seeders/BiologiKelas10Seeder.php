<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Material;
use Illuminate\Support\Facades\DB;

class BiologiKelas10Seeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Biologi')->firstOrFail();

        $materials = [

            [
                'title' => 'Ruang Lingkup Biologi dan Metode Ilmiah',
                'content' => <<<'HTML'
<h2>1. Pengertian Biologi</h2>
<p>Biologi merupakan salah satu cabang ilmu pengetahuan alam yang secara khusus mempelajari makhluk hidup dan berbagai proses kehidupan. Kata biologi berasal dari bahasa Yunani, yaitu <i>bios</i> yang berarti kehidupan dan <i>logos</i> yang berarti ilmu atau pengetahuan. Dengan demikian, biologi dapat diartikan sebagai ilmu yang mempelajari kehidupan.</p>

<p>Hal-hal yang dipelajari dalam biologi sangat luas. Biologi tidak hanya membahas bentuk dan struktur tubuh makhluk hidup, tetapi juga mempelajari fungsi organ, pertumbuhan, perkembangan, reproduksi, pewarisan sifat, evolusi, serta hubungan antara organisme dengan lingkungannya.</p>

<p>Contoh kajian biologi dapat ditemukan dalam kehidupan sehari-hari. Ketika seseorang mempelajari penyebab penyakit, pertumbuhan tanaman, proses pencernaan makanan, atau hubungan antara hewan dan habitatnya, kegiatan tersebut berkaitan dengan ilmu biologi.</p>

<h2>2. Objek Kajian Biologi</h2>
<p>Objek kajian biologi mencakup seluruh makhluk hidup dan proses kehidupannya. Untuk mempermudah pembelajaran, kehidupan dikelompokkan ke dalam beberapa tingkat organisasi, mulai dari struktur yang paling sederhana hingga tingkat yang paling kompleks.</p>

<table>
<thead>
<tr><th>Tingkat Organisasi</th><th>Penjelasan</th><th>Contoh</th></tr>
</thead>
<tbody>
<tr><td>Molekul</td><td>Komponen kimia penyusun makhluk hidup yang berperan dalam proses kehidupan.</td><td>DNA, protein, karbohidrat.</td></tr>
<tr><td>Sel</td><td>Unit struktural dan fungsional terkecil yang menyusun makhluk hidup.</td><td>Sel darah merah dan sel saraf.</td></tr>
<tr><td>Jaringan</td><td>Kumpulan sel yang memiliki bentuk dan fungsi relatif sama.</td><td>Jaringan otot dan jaringan epidermis.</td></tr>
<tr><td>Organ</td><td>Kumpulan beberapa jaringan yang bekerja menjalankan fungsi tertentu.</td><td>Jantung, paru-paru, dan daun.</td></tr>
<tr><td>Sistem organ</td><td>Gabungan beberapa organ yang bekerja sama menjalankan fungsi tubuh.</td><td>Sistem pencernaan.</td></tr>
<tr><td>Organisme</td><td>Satu individu makhluk hidup.</td><td>Manusia, kucing, dan pohon mangga.</td></tr>
<tr><td>Populasi</td><td>Kumpulan individu sejenis yang hidup di tempat dan waktu tertentu.</td><td>Populasi ikan di sebuah kolam.</td></tr>
<tr><td>Komunitas</td><td>Kumpulan berbagai populasi yang hidup dan berinteraksi di suatu wilayah.</td><td>Populasi ikan, tumbuhan air, dan katak.</td></tr>
<tr><td>Ekosistem</td><td>Interaksi antara komunitas makhluk hidup dengan lingkungan abiotiknya.</td><td>Ekosistem danau dan hutan.</td></tr>
<tr><td>Biosfer</td><td>Seluruh wilayah di Bumi yang mendukung berlangsungnya kehidupan.</td><td>Seluruh ekosistem di Bumi.</td></tr>
</tbody>
</table>

<p>Setiap tingkat organisasi kehidupan saling berhubungan. Sel membentuk jaringan, jaringan membentuk organ, dan beberapa organ bekerja sama membentuk sistem organ. Hubungan tersebut menunjukkan bahwa kehidupan tersusun secara teratur dan memiliki keterkaitan antara bagian yang satu dengan bagian lainnya.</p>

<h2>3. Cabang-Cabang Biologi</h2>
<p>Karena objek kajian biologi sangat luas, ilmu biologi dibagi menjadi beberapa cabang khusus. Setiap cabang mempelajari bagian kehidupan tertentu agar penelitian dan pemahaman dapat dilakukan secara lebih mendalam.</p>

<table>
<thead>
<tr><th>Cabang Biologi</th><th>Bidang yang Dipelajari</th><th>Contoh Kajian</th></tr>
</thead>
<tbody>
<tr><td>Botani</td><td>Tumbuhan.</td><td>Struktur akar, batang, daun, dan proses fotosintesis.</td></tr>
<tr><td>Zoologi</td><td>Hewan.</td><td>Perilaku, struktur tubuh, dan perkembangan hewan.</td></tr>
<tr><td>Mikrobiologi</td><td>Mikroorganisme.</td><td>Bakteri dan mikroorganisme yang berperan dalam fermentasi.</td></tr>
<tr><td>Genetika</td><td>Pewarisan sifat.</td><td>Penurunan warna mata dan golongan darah.</td></tr>
<tr><td>Ekologi</td><td>Hubungan makhluk hidup dengan lingkungannya.</td><td>Interaksi antara tumbuhan, hewan, dan lingkungan.</td></tr>
<tr><td>Anatomi</td><td>Struktur bagian dalam tubuh makhluk hidup.</td><td>Susunan organ tubuh manusia.</td></tr>
<tr><td>Fisiologi</td><td>Fungsi organ dan sistem tubuh.</td><td>Cara kerja jantung dan paru-paru.</td></tr>
<tr><td>Virologi</td><td>Virus.</td><td>Struktur dan perkembangbiakan virus.</td></tr>
<tr><td>Entomologi</td><td>Serangga.</td><td>Kehidupan lebah, kupu-kupu, dan semut.</td></tr>
<tr><td>Taksonomi</td><td>Pengelompokan dan penamaan makhluk hidup.</td><td>Klasifikasi tumbuhan dan hewan.</td></tr>
</tbody>
</table>

<h2>4. Manfaat Biologi dalam Kehidupan</h2>
<p>Ilmu biologi memberikan banyak manfaat bagi manusia. Perkembangan ilmu ini membantu manusia memahami berbagai permasalahan kehidupan dan menemukan solusi yang dapat diterapkan dalam berbagai bidang.</p>

<h3>A. Bidang Kesehatan</h3>
<p>Biologi membantu manusia memahami penyebab penyakit, cara kerja organ tubuh, serta proses penyebaran mikroorganisme. Pengetahuan tersebut dimanfaatkan dalam pengembangan vaksin, antibiotik, obat-obatan, dan metode pemeriksaan kesehatan.</p>

<h3>B. Bidang Pertanian</h3>
<p>Biologi digunakan untuk menghasilkan tanaman unggul, memahami penyakit tanaman, meningkatkan kualitas benih, serta mengembangkan teknik budidaya yang lebih efektif. Contohnya adalah pemuliaan tanaman untuk memperoleh varietas yang memiliki hasil panen lebih baik.</p>

<h3>C. Bidang Peternakan</h3>
<p>Ilmu biologi membantu meningkatkan kualitas hewan ternak melalui pemuliaan, pengelolaan reproduksi, pemberian pakan, dan pencegahan penyakit pada hewan.</p>

<h3>D. Bidang Lingkungan</h3>
<p>Biologi digunakan untuk mempelajari keseimbangan ekosistem, menjaga kelestarian spesies, mengendalikan pencemaran, dan melakukan pemulihan lingkungan yang mengalami kerusakan.</p>

<h3>E. Bidang Industri</h3>
<p>Biologi dimanfaatkan dalam proses fermentasi dan bioteknologi. Contohnya adalah penggunaan mikroorganisme untuk menghasilkan tempe, yoghurt, keju, dan berbagai produk lainnya.</p>

<h2>5. Pengertian Metode Ilmiah</h2>
<p>Metode ilmiah adalah serangkaian langkah yang dilakukan secara sistematis untuk memperoleh pengetahuan melalui pengamatan, pengujian, pengumpulan data, dan analisis. Metode ini digunakan agar suatu kesimpulan tidak hanya didasarkan pada pendapat atau dugaan, tetapi memiliki bukti yang dapat diperiksa.</p>

<p>Dalam penelitian biologi, metode ilmiah digunakan untuk menjawab pertanyaan mengenai fenomena kehidupan. Misalnya, seorang peneliti ingin mengetahui pengaruh cahaya terhadap pertumbuhan tanaman. Peneliti harus melakukan pengamatan dan percobaan dengan prosedur yang terencana agar hasilnya dapat dipercaya.</p>

<h2>6. Langkah-Langkah Metode Ilmiah</h2>
<ol>
<li><strong>Observasi:</strong> melakukan pengamatan terhadap suatu fenomena untuk menemukan informasi awal.</li>
<li><strong>Merumuskan masalah:</strong> menentukan pertanyaan yang akan dijawab melalui penelitian.</li>
<li><strong>Menyusun hipotesis:</strong> membuat dugaan sementara berdasarkan pengamatan dan pengetahuan yang dimiliki.</li>
<li><strong>Merancang eksperimen:</strong> menentukan alat, bahan, variabel, serta prosedur penelitian.</li>
<li><strong>Melakukan eksperimen:</strong> menjalankan percobaan sesuai rancangan dan mengumpulkan data.</li>
<li><strong>Menganalisis data:</strong> mengolah hasil pengamatan untuk menemukan pola atau hubungan.</li>
<li><strong>Menarik kesimpulan:</strong> menentukan jawaban berdasarkan hasil analisis data.</li>
<li><strong>Mengomunikasikan hasil:</strong> menyampaikan hasil penelitian melalui laporan, presentasi, atau publikasi.</li>
</ol>

<div class="lesson-visual">
<div class="visual-title">Alur Metode Ilmiah</div>
<svg viewBox="0 0 520 340" width="100%" xmlns="http://www.w3.org/2000/svg">
<g fill="#2788e8" opacity="0.15" stroke="#2788e8" stroke-width="2">
<rect x="155" y="10" width="210" height="35" rx="8"/>
<rect x="155" y="65" width="210" height="35" rx="8"/>
<rect x="155" y="120" width="210" height="35" rx="8"/>
<rect x="155" y="175" width="210" height="35" rx="8"/>
<rect x="155" y="230" width="210" height="35" rx="8"/>
<rect x="155" y="285" width="210" height="35" rx="8"/>
</g>
<g fill="currentColor" font-size="13" text-anchor="middle">
<text x="260" y="32">Observasi</text>
<text x="260" y="87">Rumusan Masalah</text>
<text x="260" y="142">Hipotesis</text>
<text x="260" y="197">Eksperimen</text>
<text x="260" y="252">Analisis Data</text>
<text x="260" y="307">Kesimpulan</text>
</g>
<g stroke="#e59a32" stroke-width="2" fill="none">
<path d="M260 45 V65 M254 58 L260 65 L266 58"/>
<path d="M260 100 V120 M254 113 L260 120 L266 113"/>
<path d="M260 155 V175 M254 168 L260 175 L266 168"/>
<path d="M260 210 V230 M254 223 L260 230 L266 223"/>
<path d="M260 265 V285 M254 278 L260 285 L266 278"/>
</g>
</svg>
</div>

<h2>7. Variabel Penelitian</h2>
<p>Variabel penelitian adalah faktor atau keadaan yang dapat berubah dan menjadi bagian dari suatu penelitian. Dalam eksperimen, variabel perlu ditentukan dengan jelas agar peneliti mengetahui faktor yang diubah, faktor yang diamati, dan faktor yang harus dijaga tetap.</p>

<table>
<thead>
<tr><th>Jenis Variabel</th><th>Pengertian</th><th>Contoh</th></tr>
</thead>
<tbody>
<tr><td>Variabel bebas</td><td>Faktor yang sengaja diubah oleh peneliti.</td><td>Jumlah air yang diberikan kepada tanaman.</td></tr>
<tr><td>Variabel terikat</td><td>Faktor yang diamati atau diukur sebagai akibat perubahan variabel bebas.</td><td>Tinggi tanaman.</td></tr>
<tr><td>Variabel kontrol</td><td>Faktor yang dibuat tetap agar tidak memengaruhi hasil penelitian.</td><td>Jenis tanaman, media tanam, dan ukuran pot.</td></tr>
</tbody>
</table>

<p>Contohnya, apabila penelitian dilakukan untuk mengetahui pengaruh jumlah air terhadap pertumbuhan tanaman, jumlah air menjadi variabel bebas. Tinggi tanaman menjadi variabel terikat, sedangkan jenis tanaman dan media tanam dapat dijadikan variabel kontrol.</p>

<h2>8. Contoh Penelitian Sederhana</h2>
<div class="lesson-example">
<strong>Judul Penelitian:</strong>
<p>Pengaruh Intensitas Cahaya terhadap Pertumbuhan Tanaman Kacang Hijau.</p>

<strong>Rumusan Masalah:</strong>
<p>Apakah perbedaan intensitas cahaya memengaruhi pertumbuhan tanaman kacang hijau?</p>

<strong>Hipotesis:</strong>
<p>Perbedaan intensitas cahaya akan memengaruhi pertumbuhan tanaman kacang hijau.</p>

<strong>Variabel Penelitian:</strong>
<ul>
<li>Variabel bebas: intensitas cahaya.</li>
<li>Variabel terikat: tinggi tanaman kacang hijau.</li>
<li>Variabel kontrol: jenis benih, jumlah air, media tanam, dan ukuran wadah.</li>
</ul>

<strong>Prosedur Sederhana:</strong>
<ol>
<li>Siapkan beberapa wadah yang berisi media tanam dengan jumlah sama.</li>
<li>Tanam benih kacang hijau dengan jumlah yang sama pada setiap wadah.</li>
<li>Letakkan wadah pada tempat dengan intensitas cahaya berbeda.</li>
<li>Berikan air dengan jumlah yang sama setiap hari.</li>
<li>Ukur tinggi tanaman secara berkala.</li>
<li>Catat dan bandingkan hasil pengamatan.</li>
</ol>

<strong>Pembahasan:</strong>
<p>Hasil pengamatan dapat menunjukkan adanya perbedaan pertumbuhan tanaman pada kondisi pencahayaan yang berbeda. Tanaman yang kekurangan cahaya dapat mengalami etiolasi, yaitu pertumbuhan batang yang memanjang, tetapi biasanya tampak lebih pucat dan lemah. Hasil akhir harus ditentukan berdasarkan data pengamatan, bukan hanya dugaan awal.</p>
</div>

<h2>9. Contoh Soal dan Pembahasan</h2>
<div class="lesson-example">
<strong>Soal:</strong>
<p>Seorang siswa ingin mengetahui pengaruh jumlah air terhadap pertumbuhan tanaman. Dalam penelitian tersebut, faktor yang sengaja diubah oleh siswa disebut apa?</p>

<strong>Pembahasan:</strong>
<p>Dalam penelitian, faktor yang sengaja diubah oleh peneliti disebut variabel bebas. Pada contoh tersebut, jumlah air merupakan faktor yang sengaja dibedakan untuk mengetahui pengaruhnya terhadap pertumbuhan tanaman.</p>

<p><strong>Jawaban: Variabel bebas.</strong></p>
</div>

<h2>10. Kesimpulan</h2>
<ul>
<li>Biologi adalah ilmu yang mempelajari makhluk hidup dan seluruh proses kehidupannya.</li>
<li>Objek kajian biologi mencakup tingkat organisasi kehidupan dari molekul hingga biosfer.</li>
<li>Biologi memiliki berbagai cabang, seperti botani, zoologi, genetika, ekologi, dan mikrobiologi.</li>
<li>Biologi bermanfaat dalam bidang kesehatan, pertanian, peternakan, lingkungan, dan industri.</li>
<li>Metode ilmiah merupakan langkah sistematis untuk memperoleh pengetahuan berdasarkan bukti.</li>
<li>Variabel penelitian terdiri atas variabel bebas, variabel terikat, dan variabel kontrol.</li>
</ul>
HTML
            ],

            [
                'title' => 'Keanekaragaman Hayati',
                'content' => <<<'HTML'
<h2>1. Pengertian Keanekaragaman Hayati</h2>
<p>Keanekaragaman hayati adalah variasi makhluk hidup yang terdapat di Bumi, baik berupa tumbuhan, hewan, maupun mikroorganisme. Keanekaragaman tersebut mencakup perbedaan susunan gen, perbedaan jenis organisme, dan perbedaan ekosistem tempat organisme hidup.</p>

<p>Setiap makhluk hidup mempunyai karakteristik yang berbeda. Perbedaan tersebut dapat terlihat dari bentuk tubuh, ukuran, warna, cara berkembang biak, perilaku, hingga kemampuan beradaptasi terhadap lingkungan.</p>

<p>Indonesia dikenal sebagai salah satu negara dengan tingkat keanekaragaman hayati yang tinggi. Kondisi ini dipengaruhi oleh iklim tropis, curah hujan, wilayah kepulauan yang luas, serta beragam habitat darat dan perairan.</p>

<h2>2. Tingkat Keanekaragaman Hayati</h2>
<p>Keanekaragaman hayati dibedakan menjadi tiga tingkat utama, yaitu keanekaragaman gen, keanekaragaman jenis, dan keanekaragaman ekosistem.</p>

<h3>A. Keanekaragaman Gen</h3>
<p>Keanekaragaman gen adalah variasi susunan gen dalam satu spesies yang menyebabkan adanya perbedaan sifat antarindividu. Walaupun berasal dari spesies yang sama, setiap individu dapat mempunyai karakteristik yang tidak sepenuhnya sama.</p>
<p>Contohnya adalah berbagai varietas mangga, seperti mangga harum manis, manalagi, dan golek. Ketiganya merupakan tanaman mangga, tetapi mempunyai perbedaan rasa, ukuran, bentuk, dan karakteristik buah.</p>
<p>Keanekaragaman gen penting karena menyediakan variasi sifat yang dapat membantu suatu populasi menghadapi perubahan lingkungan dan menjadi bahan dalam proses pemuliaan.</p>

<h3>B. Keanekaragaman Jenis</h3>
<p>Keanekaragaman jenis merupakan variasi berbagai spesies makhluk hidup dalam suatu wilayah. Setiap spesies memiliki ciri khas yang membedakannya dari spesies lain.</p>
<p>Contohnya adalah keberadaan harimau, gajah, orangutan, dan badak dalam suatu kawasan hutan. Hewan-hewan tersebut termasuk spesies yang berbeda dan mempunyai kebutuhan hidup serta peran ekologis masing-masing.</p>

<h3>C. Keanekaragaman Ekosistem</h3>
<p>Keanekaragaman ekosistem merupakan variasi lingkungan tempat hidup organisme yang mempunyai kondisi biotik dan abiotik berbeda. Faktor biotik meliputi makhluk hidup, sedangkan faktor abiotik meliputi air, tanah, suhu, cahaya matahari, dan kelembapan.</p>
<p>Contohnya adalah hutan hujan tropis, hutan mangrove, savana, terumbu karang, sungai, dan danau. Setiap ekosistem memiliki karakteristik lingkungan dan komunitas organisme yang berbeda.</p>

<div class="lesson-visual">
<div class="visual-title">Tiga Tingkat Keanekaragaman Hayati</div>
<svg viewBox="0 0 520 190" width="100%" xmlns="http://www.w3.org/2000/svg">
<g>
<rect x="10" y="25" width="155" height="115" rx="10" fill="#2788e8" opacity="0.15" stroke="#2788e8" stroke-width="2"/>
<rect x="182" y="25" width="155" height="115" rx="10" fill="#e59a32" opacity="0.15" stroke="#e59a32" stroke-width="2"/>
<rect x="354" y="25" width="155" height="115" rx="10" fill="#2788e8" opacity="0.15" stroke="#2788e8" stroke-width="2"/>
<g fill="currentColor" text-anchor="middle">
<text x="87" y="55" font-size="14">Gen</text>
<text x="259" y="55" font-size="14">Jenis</text>
<text x="431" y="55" font-size="14">Ekosistem</text>
<text x="87" y="95" font-size="12">Varietas mangga</text>
<text x="259" y="95" font-size="12">Hewan berbeda</text>
<text x="431" y="95" font-size="12">Hutan dan laut</text>
</g>
</g>
<text x="260" y="170" text-anchor="middle" font-size="12" fill="currentColor">Keanekaragaman pada tiga tingkat kehidupan</text>
</svg>
</div>

<h2>3. Persebaran Flora dan Fauna Indonesia</h2>
<p>Indonesia memiliki persebaran flora dan fauna yang beragam. Perbedaan kondisi geografis, sejarah geologi, dan pemisahan wilayah kepulauan menyebabkan setiap daerah memiliki karakteristik organisme yang berbeda.</p>

<p>Secara umum, persebaran fauna Indonesia dibagi menjadi tiga wilayah utama.</p>

<table>
<thead>
<tr><th>Wilayah</th><th>Ciri-Ciri</th><th>Contoh Fauna</th></tr>
</thead>
<tbody>
<tr><td>Asiatis</td><td>Memiliki kemiripan dengan fauna yang hidup di kawasan Asia. Banyak ditemukan mamalia berukuran besar.</td><td>Gajah Sumatra, harimau Sumatra, orangutan, dan badak.</td></tr>
<tr><td>Peralihan</td><td>Memiliki fauna khas yang merupakan percampuran karakter wilayah barat dan timur.</td><td>Komodo, anoa, babirusa, dan burung maleo.</td></tr>
<tr><td>Australis</td><td>Memiliki kemiripan dengan fauna Australia. Banyak ditemukan hewan berkantung dan burung khas.</td><td>Cenderawasih, kasuari, dan kanguru pohon.</td></tr>
</tbody>
</table>

<h2>4. Garis Persebaran Fauna</h2>
<p>Persebaran fauna Indonesia sering dijelaskan melalui garis-garis biogeografi yang membantu menunjukkan perbedaan wilayah persebaran hewan.</p>

<ul>
<li><strong>Garis Wallace:</strong> memisahkan wilayah fauna bercorak Asiatis dengan wilayah fauna peralihan.</li>
<li><strong>Garis Weber:</strong> menggambarkan wilayah peralihan menuju pengaruh fauna Australis.</li>
<li><strong>Garis Lydekker:</strong> menjadi batas wilayah fauna bercorak Australis.</li>
</ul>

<p>Garis-garis tersebut membantu menjelaskan bahwa fauna Indonesia bagian barat, tengah, dan timur memiliki karakteristik yang berbeda. Perbedaan tersebut berkaitan dengan sejarah geologi dan perkembangan wilayah kepulauan Indonesia.</p>

<h2>5. Manfaat Keanekaragaman Hayati</h2>
<p>Keanekaragaman hayati mempunyai peran penting bagi kehidupan manusia dan kestabilan lingkungan. Manfaatnya tidak hanya berkaitan dengan pemenuhan kebutuhan sehari-hari, tetapi juga berhubungan dengan keseimbangan ekosistem.</p>

<ul>
<li><strong>Sumber pangan:</strong> menyediakan berbagai bahan makanan seperti padi, jagung, sayuran, buah-buahan, ikan, dan daging.</li>
<li><strong>Sumber obat-obatan:</strong> berbagai tumbuhan dan organisme dapat dimanfaatkan sebagai bahan penelitian dan pengembangan obat.</li>
<li><strong>Sumber sandang dan papan:</strong> tumbuhan dan hewan dapat dimanfaatkan sebagai bahan pakaian serta bahan bangunan.</li>
<li><strong>Menjaga keseimbangan ekosistem:</strong> setiap organisme memiliki peran dalam rantai makanan, penyerbukan, penguraian, dan siklus unsur hara.</li>
<li><strong>Sarana pendidikan dan penelitian:</strong> berbagai jenis organisme menjadi objek pembelajaran dan penelitian ilmiah.</li>
<li><strong>Pariwisata:</strong> kekayaan flora, fauna, dan bentang alam dapat mendukung kegiatan ekowisata.</li>
</ul>

<h2>6. Ancaman terhadap Keanekaragaman Hayati</h2>
<p>Keanekaragaman hayati dapat mengalami penurunan apabila lingkungan mengalami kerusakan atau organisme dieksploitasi secara berlebihan. Beberapa ancaman utama terhadap keanekaragaman hayati antara lain:</p>

<h3>A. Kerusakan dan Hilangnya Habitat</h3>
<p>Alih fungsi hutan menjadi permukiman, perkebunan, atau kawasan industri dapat mengurangi tempat hidup organisme. Akibatnya, hewan dan tumbuhan kehilangan sumber makanan serta tempat berkembang biak.</p>

<h3>B. Perburuan Liar</h3>
<p>Perburuan yang tidak terkendali dapat menyebabkan penurunan jumlah populasi hewan. Apabila terus berlangsung, spesies tertentu dapat terancam punah.</p>

<h3>C. Pencemaran Lingkungan</h3>
<p>Limbah industri, sampah plastik, pestisida, dan bahan pencemar lainnya dapat merusak kualitas air, tanah, serta udara. Kondisi tersebut dapat mengganggu kehidupan organisme.</p>

<h3>D. Perubahan Iklim</h3>
<p>Perubahan suhu dan pola curah hujan dapat mengubah kondisi habitat. Beberapa organisme mungkin kesulitan menyesuaikan diri apabila perubahan berlangsung terlalu cepat.</p>

<h3>E. Spesies Invasif</h3>
<p>Spesies invasif merupakan organisme yang masuk ke wilayah baru dan dapat mengganggu keseimbangan ekosistem. Organisme tersebut dapat bersaing dengan spesies lokal dalam memperoleh makanan dan tempat hidup.</p>

<h3>F. Eksploitasi Berlebihan</h3>
<p>Pengambilan sumber daya alam secara berlebihan, seperti penangkapan ikan tanpa memperhatikan kelestarian populasi, dapat mengurangi jumlah organisme dan merusak keseimbangan lingkungan.</p>

<h2>7. Pelestarian Keanekaragaman Hayati</h2>
<p>Pelestarian atau konservasi keanekaragaman hayati merupakan usaha untuk melindungi, menjaga, dan mempertahankan keberadaan berbagai jenis makhluk hidup beserta habitatnya. Konservasi dilakukan agar sumber daya alam tetap tersedia dan keseimbangan ekosistem dapat dipertahankan.</p>

<h3>A. Konservasi In Situ</h3>
<p>Konservasi in situ adalah pelestarian makhluk hidup yang dilakukan di habitat aslinya. Cara ini memungkinkan organisme tetap hidup dan berkembang biak dalam lingkungan alami bersama organisme lain.</p>
<p>Contoh konservasi in situ meliputi taman nasional, cagar alam, dan suaka margasatwa. Salah satu contohnya adalah Taman Nasional Way Kambas yang menjadi kawasan perlindungan berbagai satwa, termasuk gajah Sumatra.</p>

<h3>B. Konservasi Ex Situ</h3>
<p>Konservasi ex situ adalah pelestarian makhluk hidup yang dilakukan di luar habitat aslinya. Metode ini biasanya digunakan untuk melindungi organisme yang membutuhkan perawatan, pengembangbiakan, atau pengawasan khusus.</p>
<p>Contohnya adalah kebun raya, kebun binatang, bank benih, dan tempat penangkaran satwa.</p>

<table>
<thead>
<tr><th>Jenis Konservasi</th><th>Lokasi Pelestarian</th><th>Contoh</th></tr>
</thead>
<tbody>
<tr><td>In situ</td><td>Di habitat asli organisme.</td><td>Taman nasional, cagar alam, dan suaka margasatwa.</td></tr>
<tr><td>Ex situ</td><td>Di luar habitat asli organisme.</td><td>Kebun raya, kebun binatang, dan bank benih.</td></tr>
</tbody>
</table>

<h2>8. Peran Manusia dalam Menjaga Keanekaragaman Hayati</h2>
<p>Pelestarian keanekaragaman hayati membutuhkan keterlibatan pemerintah, masyarakat, lembaga pendidikan, dan berbagai pihak lainnya. Setiap orang dapat berkontribusi melalui tindakan sederhana yang dilakukan secara konsisten.</p>

<ul>
<li>Tidak melakukan perburuan dan perdagangan satwa liar yang dilindungi.</li>
<li>Menjaga kebersihan lingkungan dan tidak membuang sampah sembarangan.</li>
<li>Menanam dan merawat tumbuhan di lingkungan sekitar.</li>
<li>Menggunakan sumber daya alam secara bijaksana.</li>
<li>Mendukung kegiatan konservasi dan perlindungan habitat.</li>
<li>Meningkatkan pengetahuan masyarakat mengenai pentingnya keanekaragaman hayati.</li>
</ul>

<h2>9. Contoh Soal dan Pembahasan</h2>
<div class="lesson-example">
<strong>Soal:</strong>
<p>Variasi warna bunga mawar yang masih termasuk dalam satu spesies merupakan contoh keanekaragaman hayati tingkat apa?</p>

<strong>Pembahasan:</strong>
<p>Perbedaan warna bunga pada organisme yang masih termasuk dalam satu spesies merupakan variasi sifat yang berkaitan dengan perbedaan gen. Oleh karena itu, contoh tersebut termasuk keanekaragaman gen.</p>

<p><strong>Jawaban: Keanekaragaman gen.</strong></p>
</div>

<h2>10. Kesimpulan</h2>
<ul>
<li>Keanekaragaman hayati adalah variasi makhluk hidup yang mencakup tingkat gen, jenis, dan ekosistem.</li>
<li>Keanekaragaman gen menunjukkan variasi sifat dalam satu spesies.</li>
<li>Keanekaragaman jenis menunjukkan perbedaan antarspesies, sedangkan keanekaragaman ekosistem menunjukkan variasi habitat dan lingkungannya.</li>
<li>Fauna Indonesia secara umum dibagi menjadi wilayah Asiatis, peralihan, dan Australis.</li>
<li>Keanekaragaman hayati bermanfaat sebagai sumber pangan, obat-obatan, bahan sandang, serta penjaga keseimbangan ekosistem.</li>
<li>Kerusakan habitat, perburuan liar, pencemaran, dan eksploitasi berlebihan merupakan ancaman bagi kelestarian hayati.</li>
<li>Pelestarian dapat dilakukan melalui konservasi in situ di habitat asli dan ex situ di luar habitat asli.</li>
</ul>
HTML
            ],

            [
                'title' => 'Klasifikasi Makhluk Hidup',
                'content' => <<<'HTML'
<h2>1. Pengertian Klasifikasi Makhluk Hidup</h2>
<p>Klasifikasi makhluk hidup adalah proses pengelompokan organisme berdasarkan persamaan dan perbedaan ciri-cirinya. Organisme yang mempunyai banyak persamaan karakteristik dapat dikelompokkan dalam kelompok yang sama, sedangkan organisme dengan karakteristik berbeda ditempatkan dalam kelompok yang berbeda.</p>

<p>Jumlah makhluk hidup di Bumi sangat banyak dan mempunyai bentuk serta karakteristik yang beragam. Oleh karena itu, diperlukan sistem klasifikasi agar manusia dapat mengenali, mempelajari, dan membandingkan organisme secara lebih teratur.</p>

<p>Dalam ilmu biologi, klasifikasi juga membantu para ilmuwan mempelajari hubungan kekerabatan antarorganisme. Dengan mengetahui persamaan dan perbedaan ciri, manusia dapat memahami hubungan antara berbagai kelompok makhluk hidup.</p>

<h2>2. Tujuan Klasifikasi Makhluk Hidup</h2>
<p>Klasifikasi dilakukan bukan hanya untuk mengelompokkan organisme, tetapi juga untuk mempermudah proses identifikasi dan penyusunan informasi mengenai keanekaragaman hayati.</p>

<ul>
<li>Mempermudah mengenali dan mempelajari berbagai jenis organisme.</li>
<li>Mengetahui persamaan dan perbedaan karakteristik makhluk hidup.</li>
<li>Mengetahui hubungan kekerabatan antarorganisme.</li>
<li>Memudahkan pemberian nama ilmiah yang berlaku secara internasional.</li>
<li>Menyusun informasi mengenai keanekaragaman makhluk hidup secara sistematis.</li>
<li>Membantu proses identifikasi organisme yang belum diketahui jenisnya.</li>
</ul>

<h2>3. Dasar Klasifikasi Makhluk Hidup</h2>
<p>Pengelompokan organisme dapat dilakukan dengan memperhatikan berbagai karakteristik. Semakin banyak informasi yang diperoleh, semakin baik pula proses identifikasi dan pengelompokan organisme tersebut.</p>

<table>
<thead>
<tr><th>Dasar Klasifikasi</th><th>Pengertian</th><th>Contoh Pengamatan</th></tr>
</thead>
<tbody>
<tr><td>Morfologi</td><td>Mempelajari bentuk dan struktur luar tubuh organisme.</td><td>Bentuk daun, warna bunga, dan jumlah kaki.</td></tr>
<tr><td>Anatomi</td><td>Mempelajari susunan bagian dalam tubuh organisme.</td><td>Struktur tulang dan susunan organ.</td></tr>
<tr><td>Fisiologi</td><td>Mempelajari fungsi organ dan proses kerja tubuh.</td><td>Cara bernapas dan proses pencernaan.</td></tr>
<tr><td>Genetik</td><td>Mempelajari persamaan dan perbedaan materi genetik.</td><td>Perbandingan DNA antarorganisme.</td></tr>
<tr><td>Ekologi</td><td>Mempelajari hubungan organisme dengan lingkungan tempat hidupnya.</td><td>Habitat dan pola interaksi organisme.</td></tr>
</tbody>
</table>

<h2>4. Perkembangan Sistem Klasifikasi Makhluk Hidup</h2>
<p>Sistem klasifikasi mengalami perkembangan seiring bertambahnya pengetahuan manusia mengenai struktur tubuh, cara hidup, dan hubungan kekerabatan organisme. Beberapa sistem klasifikasi yang dikenal dalam pembelajaran biologi adalah sistem dua kingdom, lima kingdom, dan tiga domain.</p>

<table>
<thead>
<tr><th>Sistem Klasifikasi</th><th>Kelompok Utama</th><th>Penjelasan</th></tr>
</thead>
<tbody>
<tr><td>Dua kingdom</td><td>Plantae dan Animalia.</td><td>Mengelompokkan makhluk hidup menjadi tumbuhan dan hewan.</td></tr>
<tr><td>Lima kingdom</td><td>Monera, Protista, Fungi, Plantae, dan Animalia.</td><td>Membedakan organisme berdasarkan karakteristik sel dan cara memperoleh makanan.</td></tr>
<tr><td>Tiga domain</td><td>Bacteria, Archaea, dan Eukarya.</td><td>Mengelompokkan organisme berdasarkan perbedaan mendasar pada struktur dan karakteristik sel serta hubungan evolusioner.</td></tr>
</tbody>
</table>

<h2>5. Sistem Klasifikasi Lima Kingdom</h2>
<p>Sistem lima kingdom membagi organisme menjadi lima kelompok utama. Setiap kingdom memiliki ciri khas yang membedakannya dari kelompok lainnya.</p>

<h3>A. Kingdom Monera</h3>
<p>Monera merupakan kelompok organisme prokariotik, yaitu organisme yang tidak memiliki membran inti sel. Organisme dalam kelompok ini umumnya bersel satu dan memiliki struktur sel sederhana.</p>
<p>Contohnya adalah bakteri. Beberapa bakteri dapat membantu manusia, misalnya bakteri yang dimanfaatkan dalam proses fermentasi. Namun, terdapat pula bakteri yang dapat menyebabkan penyakit.</p>

<h3>B. Kingdom Protista</h3>
<p>Protista merupakan kelompok organisme eukariotik yang umumnya memiliki struktur tubuh sederhana. Sebagian besar protista hidup di lingkungan berair atau tempat yang lembap.</p>
<p>Contohnya adalah Amoeba, Paramecium, dan Euglena. Ada protista yang dapat membuat makanan sendiri melalui fotosintesis, sedangkan protista lainnya memperoleh makanan dari organisme lain.</p>

<h3>C. Kingdom Fungi</h3>
<p>Fungi merupakan kelompok jamur yang tidak memiliki klorofil sehingga tidak dapat melakukan fotosintesis. Jamur memperoleh nutrisi dengan menyerap zat organik dari lingkungannya.</p>
<p>Jamur dapat berperan sebagai pengurai bahan organik. Contohnya adalah ragi, jamur tiram, jamur merang, dan kapang. Beberapa jenis jamur dimanfaatkan sebagai bahan pangan maupun dalam proses fermentasi.</p>

<h3>D. Kingdom Plantae</h3>
<p>Plantae merupakan kelompok tumbuhan yang umumnya memiliki klorofil dan mampu melakukan fotosintesis. Tumbuhan berperan penting dalam menyediakan oksigen dan menjadi sumber makanan bagi berbagai organisme.</p>
<p>Contohnya meliputi lumut, tumbuhan paku, dan tumbuhan berbiji. Tumbuhan memiliki struktur tubuh yang beragam sesuai dengan lingkungan dan cara hidupnya.</p>

<h3>E. Kingdom Animalia</h3>
<p>Animalia merupakan kelompok hewan yang bersifat multiseluler dan memperoleh makanan dari organisme lain. Sebagian besar hewan mampu bergerak aktif selama tahap tertentu dalam kehidupannya.</p>
<p>Contohnya adalah serangga, ikan, burung, reptil, amfibi, dan mamalia. Hewan mempunyai bentuk tubuh serta sistem organ yang beragam.</p>

<table>
<thead>
<tr><th>Kingdom</th><th>Tipe Sel</th><th>Jumlah Sel</th><th>Contoh</th></tr>
</thead>
<tbody>
<tr><td>Monera</td><td>Prokariotik</td><td>Umumnya bersel satu.</td><td>Bakteri.</td></tr>
<tr><td>Protista</td><td>Eukariotik</td><td>Umumnya bersel satu, ada yang multiseluler sederhana.</td><td>Amoeba dan Paramecium.</td></tr>
<tr><td>Fungi</td><td>Eukariotik</td><td>Uniseluler atau multiseluler.</td><td>Ragi dan jamur tiram.</td></tr>
<tr><td>Plantae</td><td>Eukariotik</td><td>Multiseluler.</td><td>Lumut dan tumbuhan paku.</td></tr>
<tr><td>Animalia</td><td>Eukariotik</td><td>Multiseluler.</td><td>Ikan dan mamalia.</td></tr>
</tbody>
</table>

<h2>6. Tingkatan Takson</h2>
<p>Dalam klasifikasi, organisme dikelompokkan berdasarkan tingkatan takson. Tingkatan tersebut disusun dari kategori yang luas menuju kategori yang lebih khusus. Semakin rendah tingkatan takson, semakin banyak persamaan ciri yang dimiliki oleh organisme dalam kelompok tersebut.</p>

<table>
<thead>
<tr><th>Tingkatan Takson</th><th>Keterangan</th></tr>
</thead>
<tbody>
<tr><td>Kingdom</td><td>Tingkatan kelompok besar yang mencakup beberapa filum atau divisio.</td></tr>
<tr><td>Filum/Divisio</td><td>Kelompok organisme di bawah kingdom. Istilah filum umumnya digunakan pada hewan, sedangkan divisio pada tumbuhan.</td></tr>
<tr><td>Kelas</td><td>Kelompok yang berada di bawah filum atau divisio.</td></tr>
<tr><td>Ordo</td><td>Kelompok organisme di bawah kelas.</td></tr>
<tr><td>Famili</td><td>Kelompok organisme yang memiliki hubungan kekerabatan lebih dekat.</td></tr>
<tr><td>Genus</td><td>Kelompok yang terdiri atas spesies-spesies yang berkerabat dekat.</td></tr>
<tr><td>Spesies</td><td>Unit dasar klasifikasi yang menunjukkan kelompok organisme dengan karakteristik tertentu.</td></tr>
</tbody>
</table>

<p>Contohnya, manusia memiliki klasifikasi mulai dari kingdom Animalia hingga spesies Homo sapiens. Pengelompokan tersebut membantu menunjukkan posisi manusia dalam sistem klasifikasi makhluk hidup.</p>

<h2>7. Tata Nama Binomial</h2>
<p>Tata nama binomial atau <i>binomial nomenclature</i> adalah sistem penamaan ilmiah organisme menggunakan dua kata. Sistem ini diperkenalkan dan dikembangkan oleh Carolus Linnaeus untuk membantu menyeragamkan penamaan makhluk hidup.</p>

<p>Dua kata dalam nama ilmiah terdiri atas nama genus dan epitet spesifik. Penamaan ilmiah digunakan secara internasional agar organisme yang sama tidak memiliki nama berbeda-beda karena perbedaan bahasa daerah.</p>

<p>Aturan penulisan tata nama binomial adalah sebagai berikut:</p>
<ul>
<li>Menggunakan bahasa Latin atau kata yang dilatinkan.</li>
<li>Kata pertama menunjukkan genus dan diawali huruf kapital.</li>
<li>Kata kedua merupakan epitet spesifik dan diawali huruf kecil.</li>
<li>Nama ilmiah ditulis miring apabila diketik.</li>
<li>Jika ditulis tangan, kedua kata digarisbawahi secara terpisah.</li>
</ul>

<div class="lesson-example">
<strong>Contoh Penulisan:</strong>
<p><i>Homo sapiens</i></p>
<ul>
<li><i>Homo</i> merupakan nama genus dan diawali huruf kapital.</li>
<li><i>sapiens</i> merupakan epitet spesifik dan ditulis dengan huruf kecil.</li>
</ul>
<p>Contoh lainnya adalah <i>Oryza sativa</i> sebagai nama ilmiah padi dan <i>Felis catus</i> sebagai nama ilmiah kucing domestik.</p>
</div>

<h2>8. Kunci Determinasi</h2>
<p>Kunci determinasi merupakan alat bantu yang digunakan untuk mengidentifikasi organisme berdasarkan ciri-ciri yang dapat diamati. Kunci ini membantu seseorang menentukan kelompok atau jenis organisme melalui serangkaian pilihan karakteristik.</p>

<p>Salah satu bentuk kunci determinasi adalah kunci dikotomis. Kunci dikotomis menyediakan dua pilihan ciri yang saling berlawanan pada setiap langkah. Pengguna harus memilih pernyataan yang paling sesuai dengan organisme yang sedang diamati.</p>

<p>Contohnya, ketika mengidentifikasi hewan, seseorang dapat memulai dengan mengamati apakah hewan tersebut memiliki tulang belakang atau tidak. Jika memiliki tulang belakang, hewan tersebut termasuk vertebrata. Jika tidak, hewan tersebut termasuk invertebrata.</p>

<div class="lesson-visual">
<div class="visual-title">Contoh Kunci Dikotomis Sederhana</div>
<svg viewBox="0 0 520 255" width="100%" xmlns="http://www.w3.org/2000/svg">
<g fill="#2788e8" opacity="0.14" stroke="#2788e8" stroke-width="2">
<rect x="155" y="10" width="210" height="38" rx="7"/>
<rect x="15" y="105" width="210" height="45" rx="7"/>
<rect x="295" y="105" width="210" height="45" rx="7"/>
<rect x="15" y="200" width="210" height="38" rx="7"/>
<rect x="295" y="200" width="210" height="38" rx="7"/>
</g>
<g fill="currentColor" font-size="12" text-anchor="middle">
<text x="260" y="33">Amati organisme</text>
<text x="120" y="123">Memiliki tulang belakang</text>
<text x="400" y="123">Tidak memiliki tulang belakang</text>
<text x="120" y="223">Vertebrata</text>
<text x="400" y="223">Invertebrata</text>
</g>
<g stroke="#e59a32" stroke-width="2" fill="none">
<path d="M260 48 V75 H120 V105"/>
<path d="M260 75 H400 V105"/>
<path d="M120 150 V200"/>
<path d="M400 150 V200"/>
</g>
</svg>
</div>

<h2>9. Contoh Penerapan Klasifikasi</h2>
<p>Klasifikasi dapat diterapkan ketika seseorang menemukan organisme yang belum diketahui namanya. Pengamatan dilakukan dengan memperhatikan ciri-ciri tubuh, struktur sel, cara memperoleh makanan, dan karakteristik lainnya.</p>

<div class="lesson-example">
<strong>Contoh:</strong>
<p>Seorang siswa mengamati seekor hewan yang memiliki tulang belakang, tubuh ditutupi rambut, bernapas menggunakan paru-paru, dan menyusui anaknya.</p>

<strong>Pembahasan:</strong>
<p>Ciri-ciri tersebut menunjukkan bahwa hewan tersebut termasuk kelompok mamalia. Adanya tulang belakang menunjukkan bahwa hewan tersebut termasuk vertebrata, sedangkan ciri menyusui anak merupakan karakteristik utama mamalia.</p>
</div>

<h2>10. Contoh Soal dan Pembahasan</h2>
<div class="lesson-example">
<strong>Soal:</strong>
<p>Nama ilmiah manusia adalah Homo sapiens. Bagian manakah yang menunjukkan genus dalam tata nama binomial?</p>

<strong>Pembahasan:</strong>
<p>Dalam tata nama binomial, kata pertama menunjukkan genus, sedangkan kata kedua merupakan epitet spesifik. Pada nama ilmiah Homo sapiens, kata Homo merupakan genus.</p>

<p><strong>Jawaban: Homo.</strong></p>
</div>

<h2>11. Kesimpulan</h2>
<ul>
<li>Klasifikasi makhluk hidup adalah proses pengelompokan organisme berdasarkan persamaan dan perbedaan cirinya.</li>
<li>Tujuan klasifikasi adalah mempermudah identifikasi, pembelajaran, dan pemahaman hubungan kekerabatan organisme.</li>
<li>Dasar klasifikasi dapat berupa morfologi, anatomi, fisiologi, genetik, dan ekologi.</li>
<li>Sistem klasifikasi yang dikenal antara lain sistem dua kingdom, lima kingdom, dan tiga domain.</li>
<li>Sistem lima kingdom terdiri atas Monera, Protista, Fungi, Plantae, dan Animalia.</li>
<li>Tingkatan takson disusun dari kingdom hingga spesies.</li>
<li>Tata nama binomial menggunakan dua kata, yaitu genus dan epitet spesifik.</li>
<li>Kunci determinasi membantu mengidentifikasi organisme melalui pilihan ciri-ciri yang diamati.</li>
</ul>
HTML
            ],

        ];

        DB::transaction(function () use ($subject, $materials) {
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

        $this->command->info('Berhasil memperbarui 3 materi Biologi Kelas 10.');
    }
}
