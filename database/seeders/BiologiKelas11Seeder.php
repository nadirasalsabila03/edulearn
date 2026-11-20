<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Material;
use Illuminate\Support\Facades\DB;

class BiologiKelas11Seeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Biologi')->firstOrFail();

        $materials = [

            [
                'title' => 'Struktur dan Fungsi Sel',
                'content' => <<<'HTML'
<h2>1. Pengertian Sel</h2>
<p>Sel adalah unit struktural dan fungsional terkecil penyusun makhluk hidup. Sel disebut sebagai unit struktural karena seluruh makhluk hidup tersusun atas satu atau lebih sel. Sel juga disebut unit fungsional karena berbagai proses kehidupan berlangsung di dalamnya, seperti metabolisme, pertumbuhan, reproduksi, dan respons terhadap perubahan lingkungan.</p>

<p>Makhluk hidup dapat tersusun atas satu sel maupun banyak sel. Organisme bersel satu disebut uniseluler, sedangkan organisme yang tersusun atas banyak sel disebut multiseluler. Contoh organisme uniseluler adalah bakteri dan Amoeba, sedangkan manusia, hewan, dan tumbuhan merupakan organisme multiseluler.</p>

<p>Meskipun ukurannya sangat kecil, sel memiliki struktur yang terorganisasi. Setiap bagian sel mempunyai tugas tertentu yang saling mendukung agar sel dapat menjalankan aktivitas kehidupannya.</p>

<h2>2. Teori Sel</h2>
<p>Teori sel merupakan dasar pemahaman dalam ilmu biologi mengenai struktur dan fungsi kehidupan. Teori ini berkembang melalui berbagai penelitian yang dilakukan oleh para ilmuwan menggunakan mikroskop.</p>

<p>Beberapa prinsip utama teori sel adalah:</p>
<ul>
<li>Semua makhluk hidup tersusun atas satu sel atau lebih.</li>
<li>Sel merupakan unit dasar struktural dan fungsional kehidupan.</li>
<li>Setiap sel berasal dari sel yang telah ada sebelumnya melalui proses pembelahan.</li>
<li>Sel mengandung informasi genetik yang diwariskan kepada sel anak.</li>
<li>Berbagai aktivitas metabolisme berlangsung di dalam sel.</li>
</ul>

<p>Penemuan sel berkaitan erat dengan perkembangan mikroskop. Robert Hooke mengamati irisan gabus dan memperkenalkan istilah cellulae atau sel. Selanjutnya, Matthias Schleiden menyatakan bahwa tumbuhan tersusun atas sel, sedangkan Theodor Schwann menyatakan bahwa hewan juga tersusun atas sel. Rudolf Virchow kemudian mengembangkan gagasan bahwa setiap sel berasal dari sel yang telah ada sebelumnya.</p>

<h2>3. Jenis-Jenis Sel</h2>
<p>Berdasarkan keberadaan membran inti, sel dibedakan menjadi dua jenis utama, yaitu sel prokariotik dan sel eukariotik.</p>

<h3>A. Sel Prokariotik</h3>
<p>Sel prokariotik adalah sel yang tidak memiliki membran inti sehingga materi genetiknya tidak tersimpan di dalam nukleus. DNA berada pada daerah yang disebut nukleoid. Sel prokariotik umumnya mempunyai struktur lebih sederhana dan ukuran lebih kecil dibandingkan sel eukariotik.</p>

<p>Sel prokariotik tidak mempunyai organel bermembran seperti mitokondria dan badan Golgi. Contoh organisme yang memiliki sel prokariotik adalah bakteri dan Archaea.</p>

<h3>B. Sel Eukariotik</h3>
<p>Sel eukariotik adalah sel yang memiliki membran inti sehingga materi genetik tersimpan di dalam nukleus. Sel ini mempunyai berbagai organel bermembran yang menjalankan fungsi khusus.</p>

<p>Sel eukariotik ditemukan pada hewan, tumbuhan, jamur, dan protista. Struktur organelnya memungkinkan berbagai proses kehidupan berlangsung secara lebih terorganisasi.</p>

<table>
<thead>
<tr><th>Perbedaan</th><th>Prokariotik</th><th>Eukariotik</th></tr>
</thead>
<tbody>
<tr><td>Membran inti</td><td>Tidak memiliki.</td><td>Memiliki.</td></tr>
<tr><td>Materi genetik</td><td>Berada di daerah nukleoid.</td><td>Utamanya berada di dalam nukleus.</td></tr>
<tr><td>Organel bermembran</td><td>Tidak memiliki.</td><td>Memiliki.</td></tr>
<tr><td>Ukuran</td><td>Umumnya lebih kecil.</td><td>Umumnya lebih besar.</td></tr>
<tr><td>Contoh</td><td>Bakteri dan Archaea.</td><td>Hewan, tumbuhan, jamur, dan protista.</td></tr>
</tbody>
</table>

<h2>4. Struktur dan Organel Sel</h2>
<p>Sel eukariotik mempunyai berbagai organel yang memiliki bentuk dan fungsi berbeda. Organel-organel tersebut bekerja sama dalam menjalankan aktivitas sel, mulai dari menghasilkan energi hingga memproduksi protein.</p>

<h3>A. Membran Sel</h3>
<p>Membran sel merupakan lapisan pembatas yang memisahkan bagian dalam sel dari lingkungan luar. Membran sel tersusun terutama atas dua lapis fosfolipid dan berbagai protein. Struktur ini bersifat selektif permeabel, artinya hanya zat tertentu yang dapat melewatinya dengan cara tertentu.</p>
<p>Fungsi membran sel antara lain mengatur keluar masuknya zat, melindungi isi sel, menerima sinyal dari lingkungan, dan membantu menjaga keseimbangan kondisi internal sel.</p>

<h3>B. Sitoplasma</h3>
<p>Sitoplasma merupakan bagian sel yang berada di antara membran sel dan nukleus. Di dalamnya terdapat cairan sel atau sitosol serta berbagai organel. Sitoplasma menjadi tempat berlangsungnya berbagai reaksi metabolisme yang diperlukan untuk mempertahankan kehidupan sel.</p>

<h3>C. Nukleus</h3>
<p>Nukleus atau inti sel merupakan pusat pengendali aktivitas sel eukariotik. Di dalam nukleus terdapat DNA yang menyimpan informasi genetik. Informasi tersebut digunakan untuk mengatur pertumbuhan, pembelahan, dan berbagai aktivitas sel.</p>

<h3>D. Ribosom</h3>
<p>Ribosom merupakan organel yang berfungsi sebagai tempat sintesis protein. Ribosom dapat ditemukan bebas di sitoplasma atau menempel pada retikulum endoplasma kasar. Protein yang dihasilkan digunakan untuk membangun struktur sel maupun menjalankan berbagai fungsi biologis.</p>

<h3>E. Mitokondria</h3>
<p>Mitokondria merupakan organel yang berperan penting dalam respirasi sel. Proses respirasi menghasilkan ATP yang digunakan sebagai sumber energi untuk berbagai aktivitas sel. Mitokondria memiliki membran luar dan membran dalam yang membentuk lipatan disebut krista.</p>

<h3>F. Retikulum Endoplasma</h3>
<p>Retikulum endoplasma merupakan jaringan membran di dalam sel yang berhubungan dengan proses sintesis dan pengolahan molekul.</p>
<ul>
<li><strong>Retikulum endoplasma kasar:</strong> permukaannya ditempeli ribosom dan berperan dalam sintesis serta pemrosesan protein.</li>
<li><strong>Retikulum endoplasma halus:</strong> tidak ditempeli ribosom dan berperan dalam sintesis lipid, metabolisme zat tertentu, serta detoksifikasi.</li>
</ul>

<h3>G. Badan Golgi</h3>
<p>Badan Golgi berfungsi memodifikasi, menyortir, mengemas, dan mendistribusikan protein maupun lipid. Molekul yang telah diproses dapat dikirim menuju bagian sel tertentu atau dikeluarkan dari sel.</p>

<h3>H. Lisosom</h3>
<p>Lisosom merupakan organel yang mengandung enzim pencernaan. Organel ini membantu menguraikan bahan yang masuk ke dalam sel, menghancurkan bagian sel yang rusak, dan mendaur ulang komponen tertentu.</p>

<h3>I. Vakuola</h3>
<p>Vakuola merupakan ruang penyimpanan di dalam sel. Vakuola dapat menyimpan air, garam mineral, pigmen, zat makanan, dan sisa metabolisme. Pada sel tumbuhan, vakuola sentral umumnya berukuran besar dan membantu mempertahankan tekanan turgor.</p>

<h3>J. Kloroplas</h3>
<p>Kloroplas merupakan organel yang terdapat pada sel tumbuhan dan organisme fotosintetik tertentu. Di dalamnya terdapat klorofil yang berperan menangkap energi cahaya untuk proses fotosintesis.</p>

<table>
<thead>
<tr><th>Organel</th><th>Fungsi Utama</th></tr>
</thead>
<tbody>
<tr><td>Membran sel</td><td>Mengatur keluar masuknya zat dan melindungi sel.</td></tr>
<tr><td>Sitoplasma</td><td>Tempat berlangsungnya berbagai reaksi metabolisme.</td></tr>
<tr><td>Nukleus</td><td>Menyimpan materi genetik dan mengendalikan aktivitas sel.</td></tr>
<tr><td>Ribosom</td><td>Tempat sintesis protein.</td></tr>
<tr><td>Mitokondria</td><td>Tempat utama respirasi sel dan produksi ATP.</td></tr>
<tr><td>Retikulum endoplasma kasar</td><td>Membantu sintesis dan pemrosesan protein.</td></tr>
<tr><td>Retikulum endoplasma halus</td><td>Membantu sintesis lipid dan detoksifikasi.</td></tr>
<tr><td>Badan Golgi</td><td>Memodifikasi, mengemas, dan mendistribusikan molekul.</td></tr>
<tr><td>Lisosom</td><td>Mencerna bahan dan mendaur ulang komponen sel.</td></tr>
<tr><td>Vakuola</td><td>Menyimpan air dan berbagai zat.</td></tr>
<tr><td>Kloroplas</td><td>Tempat berlangsungnya fotosintesis.</td></tr>
</tbody>
</table>

<h2>5. Ilustrasi Struktur Sel</h2>
<div class="lesson-visual">
<div class="visual-title">Ilustrasi Sederhana Sel Eukariotik</div>
<svg viewBox="0 0 520 270" width="100%" xmlns="http://www.w3.org/2000/svg">
<ellipse cx="250" cy="130" rx="190" ry="105" fill="#2788e8" opacity="0.08" stroke="#2788e8" stroke-width="3"/>
<circle cx="245" cy="125" r="43" fill="#e59a32" opacity="0.65" stroke="#e59a32" stroke-width="2"/>
<circle cx="245" cy="125" r="13" fill="#e59a32"/>
<ellipse cx="135" cy="100" rx="30" ry="12" fill="#2788e8" opacity="0.8"/>
<path d="M115 100 Q135 70 155 100 Q135 130 115 100" fill="none" stroke="#fff" stroke-width="2"/>
<ellipse cx="345" cy="95" rx="28" ry="15" fill="#e59a32" opacity="0.8"/>
<path d="M325 95 Q345 70 365 95 Q345 120 325 95" fill="none" stroke="#fff" stroke-width="2"/>
<path d="M175 165 Q195 145 215 165 T255 165" fill="none" stroke="#2788e8" stroke-width="5"/>
<path d="M280 160 Q300 140 320 160 T355 160" fill="none" stroke="#2788e8" stroke-width="5"/>
<g fill="currentColor" font-size="12">
<text x="225" y="65">Nukleus</text>
<text x="85" y="65">Mitokondria</text>
<text x="360" y="70">Organel</text>
<text x="370" y="190">Sitoplasma</text>
<text x="205" y="245">Membran sel</text>
</g>
</svg>
<p>Ilustrasi menggambarkan membran sel sebagai pembatas, sitoplasma sebagai ruang tempat organel berada, dan nukleus sebagai tempat penyimpanan materi genetik.</p>
</div>

<h2>6. Perbedaan Sel Hewan dan Sel Tumbuhan</h2>
<p>Sel hewan dan sel tumbuhan sama-sama termasuk sel eukariotik. Keduanya memiliki membran sel, sitoplasma, nukleus, mitokondria, ribosom, dan berbagai organel lainnya. Namun, terdapat beberapa perbedaan yang berkaitan dengan fungsi dan kebutuhan masing-masing organisme.</p>

<table>
<thead>
<tr><th>Bagian</th><th>Sel Hewan</th><th>Sel Tumbuhan</th></tr>
</thead>
<tbody>
<tr><td>Dinding sel</td><td>Tidak ada.</td><td>Ada, terutama tersusun atas selulosa.</td></tr>
<tr><td>Kloroplas</td><td>Tidak ada.</td><td>Ada pada sel fotosintetik.</td></tr>
<tr><td>Vakuola</td><td>Umumnya kecil dan dapat lebih dari satu.</td><td>Umumnya memiliki vakuola sentral besar.</td></tr>
<tr><td>Bentuk</td><td>Lebih bervariasi dan fleksibel.</td><td>Lebih kaku karena adanya dinding sel.</td></tr>
<tr><td>Sentriol</td><td>Umumnya terdapat pada sel hewan.</td><td>Tidak terdapat pada sebagian besar tumbuhan tingkat tinggi.</td></tr>
</tbody>
</table>

<p>Dinding sel memberikan perlindungan dan membantu mempertahankan bentuk sel tumbuhan. Kloroplas memungkinkan tumbuhan melakukan fotosintesis, sedangkan vakuola besar berperan dalam penyimpanan zat dan menjaga tekanan turgor.</p>

<h2>7. Transportasi Melalui Membran Sel</h2>
<p>Sel harus melakukan pertukaran zat dengan lingkungannya. Zat seperti air, oksigen, karbon dioksida, ion, dan nutrisi perlu masuk atau keluar sesuai kebutuhan sel. Proses perpindahan zat tersebut terjadi melalui membran sel.</p>

<h3>A. Transpor Pasif</h3>
<p>Transpor pasif merupakan perpindahan zat melalui membran tanpa menggunakan energi langsung dari ATP. Perpindahan umumnya berlangsung mengikuti gradien konsentrasi, yaitu dari konsentrasi lebih tinggi menuju konsentrasi lebih rendah.</p>

<p>Jenis-jenis transpor pasif meliputi:</p>
<ul>
<li><strong>Difusi:</strong> perpindahan partikel dari daerah berkonsentrasi tinggi menuju daerah berkonsentrasi rendah. Contohnya adalah penyebaran aroma parfum di dalam ruangan.</li>
<li><strong>Osmosis:</strong> perpindahan air melalui membran semipermeabel dari daerah dengan potensial air lebih tinggi menuju daerah dengan potensial air lebih rendah.</li>
<li><strong>Difusi terfasilitasi:</strong> perpindahan zat melalui bantuan protein kanal atau protein pembawa pada membran sel tanpa menggunakan ATP secara langsung.</li>
</ul>

<h3>B. Transpor Aktif</h3>
<p>Transpor aktif merupakan perpindahan zat yang membutuhkan energi untuk memindahkan zat melawan gradien elektrokimia. Proses ini biasanya menggunakan protein pembawa khusus yang terdapat pada membran.</p>

<p>Contohnya adalah pompa natrium-kalium yang membantu mempertahankan perbedaan konsentrasi ion natrium dan kalium di dalam serta di luar sel. Pompa ini menggunakan energi ATP untuk memindahkan tiga ion natrium keluar sel dan dua ion kalium masuk ke dalam sel.</p>

<h3>C. Endositosis dan Eksositosis</h3>
<p>Selain difusi dan transpor aktif, sel juga dapat memindahkan molekul berukuran besar melalui mekanisme vesikel.</p>
<ul>
<li><strong>Endositosis:</strong> proses memasukkan bahan dari luar sel dengan membentuk vesikel dari membran sel.</li>
<li><strong>Eksositosis:</strong> proses mengeluarkan bahan dari dalam sel melalui penyatuan vesikel dengan membran sel.</li>
</ul>

<table>
<thead>
<tr><th>Jenis Transpor</th><th>Energi ATP</th><th>Arah Perpindahan</th></tr>
</thead>
<tbody>
<tr><td>Difusi</td><td>Tidak menggunakan ATP secara langsung.</td><td>Mengikuti gradien konsentrasi.</td></tr>
<tr><td>Osmosis</td><td>Tidak menggunakan ATP secara langsung.</td><td>Perpindahan air mengikuti perbedaan potensial air.</td></tr>
<tr><td>Difusi terfasilitasi</td><td>Tidak menggunakan ATP secara langsung.</td><td>Mengikuti gradien elektrokimia melalui protein.</td></tr>
<tr><td>Transpor aktif</td><td>Membutuhkan energi.</td><td>Dapat melawan gradien elektrokimia.</td></tr>
<tr><td>Endositosis</td><td>Membutuhkan energi.</td><td>Memasukkan bahan ke dalam sel.</td></tr>
<tr><td>Eksositosis</td><td>Membutuhkan energi.</td><td>Mengeluarkan bahan dari sel.</td></tr>
</tbody>
</table>

<h2>8. Pembelahan Sel</h2>
<p>Pembelahan sel merupakan proses ketika satu sel menghasilkan sel-sel baru. Proses ini penting untuk pertumbuhan, perbaikan jaringan yang rusak, penggantian sel yang mati, dan reproduksi.</p>

<h3>A. Mitosis</h3>
<p>Mitosis merupakan pembelahan inti sel yang menghasilkan dua sel anak dengan jumlah kromosom yang umumnya sama seperti sel induknya. Mitosis berperan dalam pertumbuhan dan perbaikan jaringan tubuh.</p>

<p>Tahapan mitosis terdiri atas:</p>
<ol>
<li><strong>Profase:</strong> kromatin memadat menjadi kromosom, membran inti mulai terurai, dan benang spindel terbentuk.</li>
<li><strong>Metafase:</strong> kromosom berjajar di bidang ekuator sel.</li>
<li><strong>Anafase:</strong> kromatid saudara berpisah dan bergerak menuju kutub yang berlawanan.</li>
<li><strong>Telofase:</strong> membran inti terbentuk kembali dan kromosom mulai mengendur.</li>
<li><strong>Sitokinesis:</strong> sitoplasma membelah sehingga terbentuk dua sel anak.</li>
</ol>

<h3>B. Meiosis</h3>
<p>Meiosis merupakan pembelahan sel yang berlangsung melalui dua tahap pembelahan dan menghasilkan empat sel haploid. Jumlah kromosom pada sel hasil meiosis menjadi setengah dari jumlah kromosom sel induk diploid.</p>

<p>Meiosis berperan dalam pembentukan sel kelamin pada organisme yang bereproduksi secara seksual. Proses ini juga menghasilkan variasi genetik melalui pindah silang dan pemisahan kromosom secara independen.</p>

<table>
<thead>
<tr><th>Perbedaan</th><th>Mitosis</th><th>Meiosis</th></tr>
</thead>
<tbody>
<tr><td>Jumlah pembelahan</td><td>Satu kali.</td><td>Dua kali.</td></tr>
<tr><td>Jumlah sel anak</td><td>Dua sel.</td><td>Empat sel.</td></tr>
<tr><td>Jumlah kromosom</td><td>Umumnya sama dengan induk.</td><td>Setengah dari induk diploid.</td></tr>
<tr><td>Sifat genetik</td><td>Umumnya identik satu sama lain.</td><td>Memiliki variasi genetik.</td></tr>
<tr><td>Fungsi</td><td>Pertumbuhan dan perbaikan jaringan.</td><td>Pembentukan sel reproduksi dan variasi genetik.</td></tr>
</tbody>
</table>

<h2>9. Contoh Soal dan Pembahasan</h2>
<div class="lesson-example">
<strong>Soal 1:</strong>
<p>Organel sel yang berfungsi sebagai tempat utama respirasi sel dan menghasilkan sebagian besar ATP adalah apa?</p>
<strong>Pembahasan:</strong>
<p>Mitokondria merupakan organel yang berperan penting dalam respirasi sel. Dalam proses ini, energi dari molekul makanan digunakan untuk menghasilkan ATP yang diperlukan untuk aktivitas sel.</p>
<p><strong>Jawaban: Mitokondria.</strong></p>

<strong>Soal 2:</strong>
<p>Perpindahan air melalui membran semipermeabel dari larutan dengan potensial air lebih tinggi menuju potensial air lebih rendah disebut apa?</p>
<strong>Pembahasan:</strong>
<p>Perpindahan air melalui membran semipermeabel disebut osmosis. Proses ini membantu mengatur keseimbangan air di dalam dan di luar sel.</p>
<p><strong>Jawaban: Osmosis.</strong></p>

<strong>Soal 3:</strong>
<p>Jika suatu sel diploid melakukan meiosis, berapa jumlah sel anak yang dihasilkan dan bagaimana jumlah kromosomnya?</p>
<strong>Pembahasan:</strong>
<p>Meiosis terdiri atas dua kali pembelahan sehingga menghasilkan empat sel anak. Setiap sel anak memiliki jumlah kromosom haploid atau setengah dari jumlah kromosom sel induk diploid.</p>
<p><strong>Jawaban: Empat sel anak haploid.</strong></p>
</div>

<h2>10. Kesimpulan</h2>
<ul>
<li>Sel merupakan unit struktural dan fungsional terkecil penyusun makhluk hidup.</li>
<li>Teori sel menjelaskan bahwa semua makhluk hidup tersusun atas sel dan setiap sel berasal dari sel yang telah ada sebelumnya.</li>
<li>Sel dibedakan menjadi prokariotik yang tidak memiliki membran inti dan eukariotik yang memiliki membran inti.</li>
<li>Setiap organel memiliki fungsi khusus, seperti nukleus untuk menyimpan materi genetik dan mitokondria untuk menghasilkan ATP melalui respirasi.</li>
<li>Sel hewan dan sel tumbuhan memiliki persamaan, tetapi berbeda dalam beberapa bagian seperti dinding sel, kloroplas, dan vakuola.</li>
<li>Transportasi membran terdiri atas transpor pasif, transpor aktif, endositosis, dan eksositosis.</li>
<li>Mitosis menghasilkan dua sel anak, sedangkan meiosis menghasilkan empat sel haploid.</li>
</ul>
HTML
            ],

            [
                'title' => 'Sistem Gerak pada Manusia',
                'content' => <<<'HTML'
<h2>1. Pengertian Sistem Gerak</h2>
<p>Sistem gerak manusia merupakan sistem tubuh yang memungkinkan manusia melakukan berbagai gerakan dan mempertahankan posisi tubuh. Aktivitas seperti berjalan, berlari, mengangkat benda, menulis, dan membungkuk dapat terjadi karena kerja sama antara tulang, sendi, dan otot.</p>

<p>Dalam sistem gerak, tulang berperan sebagai alat gerak pasif karena tidak dapat menghasilkan gerakan sendiri. Otot disebut alat gerak aktif karena mampu berkontraksi dan menghasilkan gaya. Sendi menghubungkan tulang satu dengan tulang lainnya sehingga memungkinkan terjadinya gerakan.</p>

<h2>2. Fungsi Rangka Manusia</h2>
<p>Rangka merupakan susunan tulang yang membentuk kerangka tubuh. Selain mendukung pergerakan, rangka mempunyai fungsi penting bagi perlindungan organ dan proses pembentukan sel darah.</p>

<ul>
<li><strong>Menopang tubuh:</strong> memberikan bentuk dan mempertahankan posisi tubuh agar dapat berdiri tegak.</li>
<li><strong>Melindungi organ:</strong> tengkorak melindungi otak, sedangkan tulang rusuk membantu melindungi jantung dan paru-paru.</li>
<li><strong>Tempat melekatnya otot:</strong> tulang menjadi tempat perlekatan otot sehingga gaya kontraksi dapat menghasilkan gerakan.</li>
<li><strong>Membantu pergerakan:</strong> tulang dan sendi bekerja bersama otot untuk menghasilkan gerakan.</li>
<li><strong>Pembentukan sel darah:</strong> sumsum tulang merah berperan dalam pembentukan sel darah.</li>
<li><strong>Penyimpanan mineral:</strong> tulang menyimpan mineral seperti kalsium dan fosfor yang dibutuhkan tubuh.</li>
</ul>

<h2>3. Jenis-Jenis Tulang Berdasarkan Bentuk</h2>
<p>Tulang manusia memiliki bentuk yang berbeda-beda sesuai dengan fungsi dan letaknya. Berdasarkan bentuknya, tulang dapat dikelompokkan menjadi beberapa jenis.</p>

<table>
<thead>
<tr><th>Jenis Tulang</th><th>Ciri-Ciri</th><th>Contoh</th></tr>
</thead>
<tbody>
<tr><td>Tulang pipa</td><td>Berbentuk panjang dan memiliki bagian tengah yang berongga.</td><td>Tulang paha, tulang lengan atas, dan tulang kering.</td></tr>
<tr><td>Tulang pipih</td><td>Berbentuk tipis dan relatif lebar, berfungsi melindungi organ.</td><td>Tulang rusuk, tulang dada, dan tulang tengkorak.</td></tr>
<tr><td>Tulang pendek</td><td>Ukuran panjang, lebar, dan tebalnya relatif hampir sama.</td><td>Tulang pergelangan tangan dan pergelangan kaki.</td></tr>
<tr><td>Tulang tidak beraturan</td><td>Memiliki bentuk kompleks yang tidak termasuk kelompok lainnya.</td><td>Tulang belakang dan beberapa tulang wajah.</td></tr>
</tbody>
</table>

<h2>4. Struktur Tulang</h2>
<p>Tulang merupakan jaringan hidup yang tersusun atas sel-sel tulang dan matriks ekstraseluler. Matriks tersebut mengandung kolagen serta mineral, terutama kalsium dan fosfat, yang membuat tulang kuat tetapi tetap memiliki sifat tertentu yang tidak sepenuhnya kaku.</p>

<p>Beberapa bagian penyusun tulang adalah:</p>
<ul>
<li><strong>Periosteum:</strong> lapisan jaringan ikat yang menyelimuti bagian luar tulang, kecuali pada permukaan sendi tertentu. Periosteum mengandung pembuluh darah dan saraf serta berperan dalam pertumbuhan dan perbaikan tulang.</li>
<li><strong>Tulang kompak:</strong> jaringan tulang yang padat dan kuat. Bagian ini memberikan kekuatan pada tulang.</li>
<li><strong>Tulang spons:</strong> jaringan tulang yang memiliki rongga-rongga sehingga strukturnya lebih ringan.</li>
<li><strong>Sumsum tulang:</strong> jaringan di dalam tulang yang dapat berperan dalam pembentukan sel darah atau penyimpanan lemak, bergantung pada jenis sumsum.</li>
<li><strong>Tulang rawan:</strong> jaringan yang lebih lentur dan terdapat pada bagian tertentu, seperti ujung tulang pada persendian.</li>
</ul>

<h2>5. Jenis-Jenis Sendi</h2>
<p>Sendi merupakan hubungan antara dua tulang atau lebih. Sendi memungkinkan tulang bergerak dengan tingkat kebebasan tertentu. Berdasarkan kemampuan geraknya, sendi dibedakan menjadi tiga kelompok utama.</p>

<table>
<thead>
<tr><th>Jenis Sendi</th><th>Kemampuan Gerak</th><th>Contoh</th></tr>
</thead>
<tbody>
<tr><td>Sinartrosis</td><td>Tidak dapat digerakkan atau hampir tidak bergerak.</td><td>Hubungan antartulang tengkorak.</td></tr>
<tr><td>Amfiartrosis</td><td>Dapat bergerak secara terbatas.</td><td>Hubungan antarruas tulang belakang.</td></tr>
<tr><td>Diartrosis</td><td>Dapat bergerak bebas.</td><td>Sendi bahu, siku, dan lutut.</td></tr>
</tbody>
</table>

<h2>6. Macam-Macam Sendi Gerak</h2>
<p>Sendi gerak atau diartrosis memungkinkan terjadinya berbagai jenis gerakan. Bentuk permukaan tulang dan struktur sendi menentukan arah gerakan yang dapat dilakukan.</p>

<h3>A. Sendi Engsel</h3>
<p>Sendi engsel memungkinkan gerakan terutama dalam satu arah, seperti membuka dan menutup pintu. Contohnya adalah sendi siku dan sendi antarruas jari.</p>

<h3>B. Sendi Peluru</h3>
<p>Sendi peluru memungkinkan gerakan ke berbagai arah karena ujung tulang berbentuk bulat masuk ke dalam rongga tulang lainnya. Contohnya adalah sendi bahu dan sendi panggul.</p>

<h3>C. Sendi Putar</h3>
<p>Sendi putar memungkinkan tulang melakukan gerakan rotasi atau memutar pada sumbu tertentu. Contohnya adalah hubungan antara tulang atlas dan aksis pada leher.</p>

<h3>D. Sendi Pelana</h3>
<p>Sendi pelana memungkinkan gerakan dalam dua arah utama. Contohnya adalah sendi pada pangkal ibu jari yang memungkinkan ibu jari bergerak dengan lebih fleksibel.</p>

<h3>E. Sendi Geser</h3>
<p>Sendi geser memungkinkan permukaan tulang bergeser satu sama lain dalam jarak terbatas. Contohnya terdapat pada beberapa tulang pergelangan tangan dan kaki.</p>

<h3>F. Sendi Kondiloid</h3>
<p>Sendi kondiloid memungkinkan gerakan dalam dua arah, seperti menekuk, meluruskan, dan menggerakkan ke samping secara terbatas. Contohnya adalah sendi pada pergelangan tangan.</p>

<table>
<thead>
<tr><th>Jenis Sendi</th><th>Arah Gerakan</th><th>Contoh</th></tr>
</thead>
<tbody>
<tr><td>Engsel</td><td>Satu arah utama.</td><td>Siku dan jari.</td></tr>
<tr><td>Peluru</td><td>Berbagai arah.</td><td>Bahu dan panggul.</td></tr>
<tr><td>Putar</td><td>Rotasi.</td><td>Atlas dan aksis.</td></tr>
<tr><td>Pelana</td><td>Dua arah utama.</td><td>Pangkal ibu jari.</td></tr>
<tr><td>Geser</td><td>Pergeseran terbatas.</td><td>Antartulang pergelangan.</td></tr>
<tr><td>Kondiloid</td><td>Dua arah utama.</td><td>Pergelangan tangan.</td></tr>
</tbody>
</table>

<h2>7. Otot sebagai Alat Gerak Aktif</h2>
<p>Otot merupakan jaringan yang memiliki kemampuan berkontraksi dan relaksasi. Kontraksi otot menghasilkan gaya yang dapat menarik tulang melalui jaringan penghubung yang disebut tendon. Karena kemampuannya menghasilkan gaya, otot disebut sebagai alat gerak aktif.</p>

<p>Dalam tubuh manusia terdapat tiga jenis jaringan otot, yaitu otot lurik, otot polos, dan otot jantung.</p>

<h3>A. Otot Lurik</h3>
<p>Otot lurik atau otot rangka melekat pada tulang melalui tendon. Otot ini memiliki pola garis melintang dan umumnya bekerja secara sadar. Otot lurik berperan dalam gerakan tubuh, seperti berjalan, berlari, dan mengangkat benda.</p>

<h3>B. Otot Polos</h3>
<p>Otot polos tidak memiliki pola garis melintang yang terlihat seperti otot lurik. Otot ini bekerja secara tidak sadar dan terdapat pada dinding organ dalam, seperti usus, lambung, dan pembuluh darah. Kontraksinya membantu menggerakkan zat di dalam organ.</p>

<h3>C. Otot Jantung</h3>
<p>Otot jantung memiliki pola garis melintang, tetapi bekerja secara tidak sadar. Jaringan ini terdapat pada dinding jantung dan berkontraksi secara teratur untuk memompa darah ke seluruh tubuh.</p>

<table>
<thead>
<tr><th>Jenis Otot</th><th>Ciri-Ciri</th><th>Lokasi</th></tr>
</thead>
<tbody>
<tr><td>Otot lurik</td><td>Bergaris melintang, umumnya bekerja secara sadar.</td><td>Melekat pada tulang.</td></tr>
<tr><td>Otot polos</td><td>Tidak bergaris melintang, bekerja tidak sadar.</td><td>Dinding organ dalam.</td></tr>
<tr><td>Otot jantung</td><td>Bergaris melintang, bekerja tidak sadar dan berirama.</td><td>Dinding jantung.</td></tr>
</tbody>
</table>

<h2>8. Mekanisme Kerja Otot</h2>
<p>Kontraksi otot rangka terjadi melalui interaksi antara protein aktin dan miosin yang terdapat di dalam serat otot. Proses ini dikenal sebagai mekanisme filamen bergeser. Ketika otot menerima rangsangan saraf, ion kalsium dilepaskan di dalam serat otot dan memungkinkan interaksi aktin dengan miosin berlangsung.</p>

<p>Energi dari ATP diperlukan agar kepala miosin dapat melakukan siklus perlekatan dan tarikan terhadap aktin. Akibatnya, unit kontraktil otot memendek dan menghasilkan kontraksi.</p>

<p>Secara sederhana, mekanisme kontraksi otot berlangsung melalui tahapan berikut:</p>
<ol>
<li>Impuls saraf mencapai sambungan antara saraf dan serat otot.</li>
<li>Sinyal memicu perubahan di dalam serat otot.</li>
<li>Ion kalsium dilepaskan dan memungkinkan aktin berinteraksi dengan miosin.</li>
<li>Miosin menarik aktin sehingga serat otot memendek.</li>
<li>ATP digunakan dalam siklus kontraksi dan relaksasi otot.</li>
</ol>

<h2>9. Kerja Otot Antagonis dan Sinergis</h2>
<p>Otot dapat bekerja secara berlawanan maupun bersama-sama untuk menghasilkan gerakan tubuh.</p>

<h3>A. Otot Antagonis</h3>
<p>Otot antagonis merupakan pasangan otot yang menghasilkan gerakan berlawanan. Ketika salah satu otot berkontraksi, otot pasangannya mengalami relaksasi atau memanjang.</p>
<p>Contohnya adalah otot bisep dan trisep pada lengan atas. Saat siku ditekuk, bisep berkontraksi dan trisep relaksasi. Sebaliknya, saat siku diluruskan, trisep berkontraksi dan bisep relaksasi.</p>

<h3>B. Otot Sinergis</h3>
<p>Otot sinergis merupakan beberapa otot yang bekerja bersama-sama untuk menghasilkan gerakan yang searah atau mendukung gerakan yang sama. Contohnya adalah kerja beberapa otot pada lengan bawah ketika seseorang melakukan gerakan tertentu.</p>

<div class="lesson-visual">
<div class="visual-title">Kerja Otot Bisep dan Trisep</div>
<svg viewBox="0 0 520 220" width="100%" xmlns="http://www.w3.org/2000/svg">
<path d="M120 40 L205 120 L145 185" stroke="#2788e8" stroke-width="19" stroke-linecap="round" fill="none"/>
<path d="M120 40 L205 120 L145 185" stroke="currentColor" stroke-width="2" fill="none"/>
<path d="M150 65 Q205 55 210 115" stroke="#e59a32" stroke-width="14" fill="none" stroke-linecap="round"/>
<path d="M170 135 Q205 155 190 185" stroke="#2788e8" stroke-width="10" fill="none" stroke-linecap="round"/>
<text x="285" y="80" fill="currentColor" font-size="14">Bisep: membantu menekuk siku</text>
<text x="285" y="135" fill="currentColor" font-size="14">Trisep: membantu meluruskan siku</text>
<path d="M270 85 L215 85" stroke="#e59a32" stroke-width="2"/>
<path d="M270 140 L195 160" stroke="#2788e8" stroke-width="2"/>
</svg>
<p>Ilustrasi sederhana menunjukkan pasangan otot yang bekerja secara antagonis pada lengan.</p>
</div>

<h2>10. Gangguan pada Sistem Gerak</h2>
<p>Sistem gerak dapat mengalami gangguan akibat cedera, kebiasaan tubuh yang kurang baik, faktor usia, kekurangan nutrisi, maupun kelainan tertentu. Gangguan tersebut dapat memengaruhi tulang, sendi, dan otot.</p>

<table>
<thead>
<tr><th>Gangguan</th><th>Pengertian</th></tr>
</thead>
<tbody>
<tr><td>Fraktur</td><td>Patah atau retaknya tulang akibat benturan, tekanan, atau kondisi tertentu.</td></tr>
<tr><td>Osteoporosis</td><td>Penurunan kepadatan dan kekuatan tulang sehingga tulang lebih mudah patah.</td></tr>
<tr><td>Skoliosis</td><td>Kelengkungan tulang belakang ke arah samping.</td></tr>
<tr><td>Kifosis</td><td>Kelengkungan tulang belakang ke arah belakang yang berlebihan.</td></tr>
<tr><td>Lordosis</td><td>Kelengkungan tulang belakang ke arah depan yang berlebihan pada bagian tertentu.</td></tr>
<tr><td>Artritis</td><td>Peradangan pada sendi yang dapat menyebabkan nyeri dan kekakuan.</td></tr>
<tr><td>Kram otot</td><td>Kontraksi otot yang terjadi secara tiba-tiba dan tidak terkendali.</td></tr>
<tr><td>Tendinitis</td><td>Peradangan atau iritasi pada tendon.</td></tr>
</tbody>
</table>

<h2>11. Cara Menjaga Kesehatan Sistem Gerak</h2>
<p>Kesehatan sistem gerak perlu dijaga agar tulang, sendi, dan otot dapat berfungsi dengan baik. Kebiasaan sehari-hari mempunyai pengaruh terhadap kekuatan tulang dan kemampuan otot dalam melakukan aktivitas.</p>

<ul>
<li>Mengonsumsi makanan bergizi yang mengandung protein, kalsium, dan vitamin D.</li>
<li>Berolahraga secara teratur untuk menjaga kekuatan otot dan tulang.</li>
<li>Menjaga postur tubuh ketika duduk, berdiri, dan mengangkat benda.</li>
<li>Menghindari beban berlebihan yang dapat menyebabkan cedera.</li>
<li>Melakukan pemanasan sebelum berolahraga dan pendinginan setelahnya.</li>
<li>Mendapatkan waktu istirahat yang cukup agar tubuh dapat melakukan pemulihan.</li>
<li>Menggunakan perlengkapan pelindung ketika melakukan aktivitas olahraga berisiko.</li>
</ul>

<h2>12. Contoh Soal dan Pembahasan</h2>
<div class="lesson-example">
<strong>Soal 1:</strong>
<p>Ketika seseorang menekuk siku, otot bisep berkontraksi dan otot trisep mengalami relaksasi. Kerja kedua otot tersebut disebut apa?</p>
<strong>Pembahasan:</strong>
<p>Bisep dan trisep menghasilkan gerakan yang berlawanan. Bisep berperan dalam menekuk siku, sedangkan trisep berperan dalam meluruskan siku. Kerja dua otot yang saling berlawanan disebut antagonis.</p>
<p><strong>Jawaban: Otot antagonis.</strong></p>

<strong>Soal 2:</strong>
<p>Sendi yang memungkinkan tulang bergerak ke berbagai arah, seperti pada bahu dan panggul, disebut apa?</p>
<strong>Pembahasan:</strong>
<p>Sendi peluru memiliki ujung tulang berbentuk bulat yang masuk ke dalam rongga tulang lain. Struktur tersebut memungkinkan gerakan ke berbagai arah.</p>
<p><strong>Jawaban: Sendi peluru.</strong></p>

<strong>Soal 3:</strong>
<p>Jaringan tulang yang berperan dalam pembentukan sel darah adalah apa?</p>
<strong>Pembahasan:</strong>
<p>Sumsum tulang merah merupakan jaringan yang berperan dalam pembentukan sel darah, termasuk sel darah merah, sebagian besar sel darah putih, dan keping darah.</p>
<p><strong>Jawaban: Sumsum tulang merah.</strong></p>
</div>

<h2>13. Kesimpulan</h2>
<ul>
<li>Sistem gerak manusia terdiri atas tulang, sendi, dan otot yang bekerja sama menghasilkan gerakan.</li>
<li>Tulang merupakan alat gerak pasif yang juga berfungsi menopang tubuh, melindungi organ, menyimpan mineral, dan membantu pembentukan sel darah.</li>
<li>Berdasarkan bentuknya, tulang dibedakan menjadi tulang pipa, pipih, pendek, dan tidak beraturan.</li>
<li>Sendi menghubungkan tulang dan memungkinkan gerakan dengan tingkat kebebasan tertentu.</li>
<li>Otot merupakan alat gerak aktif karena mampu berkontraksi dan menghasilkan gaya.</li>
<li>Jenis otot pada manusia terdiri atas otot lurik, otot polos, dan otot jantung.</li>
<li>Kontraksi otot rangka melibatkan interaksi aktin dan miosin serta membutuhkan energi ATP dan ion kalsium.</li>
<li>Otot dapat bekerja secara antagonis maupun sinergis.</li>
<li>Kesehatan sistem gerak dapat dijaga melalui pola makan bergizi, olahraga, postur tubuh yang baik, dan istirahat cukup.</li>
</ul>
HTML
            ],

            [
                'title' => 'Sistem Peredaran Darah Manusia',
                'content' => <<<'HTML'
<h2>1. Pengertian Sistem Peredaran Darah</h2>
<p>Sistem peredaran darah adalah sistem organ yang bertugas mengedarkan darah ke seluruh bagian tubuh. Sistem ini berperan dalam mengangkut oksigen, zat makanan, hormon, serta berbagai zat lain yang dibutuhkan oleh sel. Sistem peredaran darah juga membawa karbon dioksida dan sisa metabolisme menuju organ yang berfungsi mengeluarkannya.</p>

<p>Sistem peredaran darah manusia terdiri atas tiga komponen utama, yaitu jantung, darah, dan pembuluh darah. Ketiganya bekerja sama untuk menjaga agar kebutuhan setiap jaringan tubuh dapat terpenuhi.</p>

<p>Jantung berfungsi sebagai pompa, darah menjadi media pengangkut, sedangkan pembuluh darah menjadi jalur tempat darah mengalir.</p>

<h2>2. Fungsi Sistem Peredaran Darah</h2>
<p>Sistem peredaran darah memiliki beberapa fungsi penting bagi kelangsungan hidup manusia.</p>

<ul>
<li><strong>Mengangkut oksigen:</strong> membawa oksigen dari paru-paru menuju jaringan tubuh untuk mendukung respirasi sel.</li>
<li><strong>Mengangkut karbon dioksida:</strong> membawa karbon dioksida dari jaringan menuju paru-paru untuk dikeluarkan melalui pernapasan.</li>
<li><strong>Mengedarkan nutrisi:</strong> menyalurkan zat makanan hasil pencernaan menuju sel-sel tubuh.</li>
<li><strong>Mengangkut hormon:</strong> membantu hormon mencapai organ atau jaringan sasaran.</li>
<li><strong>Menjaga suhu tubuh:</strong> membantu mendistribusikan panas ke berbagai bagian tubuh.</li>
<li><strong>Melindungi tubuh:</strong> membantu melawan infeksi melalui sel darah putih dan protein pertahanan tubuh.</li>
<li><strong>Membantu pembekuan darah:</strong> mencegah kehilangan darah secara berlebihan ketika pembuluh darah mengalami luka.</li>
</ul>

<h2>3. Komponen Darah</h2>
<p>Darah merupakan jaringan ikat khusus berbentuk cair yang mengalir di dalam pembuluh darah. Darah terdiri atas plasma darah dan unsur-unsur berbentuk, yaitu eritrosit, leukosit, serta trombosit.</p>

<h3>A. Plasma Darah</h3>
<p>Plasma darah merupakan bagian cair darah yang sebagian besar tersusun atas air. Plasma mengandung berbagai zat terlarut, seperti protein, elektrolit, nutrisi, hormon, dan sisa metabolisme.</p>
<p>Plasma berfungsi mengangkut berbagai zat ke seluruh tubuh, membantu menjaga keseimbangan cairan, serta mengandung protein yang berperan dalam pertahanan tubuh dan pembekuan darah.</p>

<h3>B. Eritrosit atau Sel Darah Merah</h3>
<p>Eritrosit merupakan sel darah yang berfungsi utama mengangkut oksigen dengan bantuan hemoglobin. Hemoglobin merupakan protein yang mengandung zat besi sehingga dapat mengikat oksigen secara reversibel.</p>
<p>Pada manusia, eritrosit matang tidak memiliki inti sel dan memiliki bentuk bikonkaf. Bentuk tersebut membantu memperluas permukaan untuk pertukaran gas dan membuat sel lebih fleksibel ketika melewati pembuluh kapiler.</p>

<h3>C. Leukosit atau Sel Darah Putih</h3>
<p>Leukosit berperan dalam sistem pertahanan tubuh. Sel darah putih membantu mengenali dan melawan mikroorganisme penyebab penyakit serta zat asing yang masuk ke dalam tubuh.</p>
<p>Leukosit terdiri atas beberapa jenis, seperti neutrofil, eosinofil, basofil, monosit, dan limfosit. Masing-masing memiliki fungsi khusus dalam mekanisme pertahanan tubuh.</p>

<h3>D. Trombosit atau Keping Darah</h3>
<p>Trombosit merupakan fragmen sel yang berperan dalam proses pembekuan darah. Ketika pembuluh darah terluka, trombosit berkumpul di area cedera dan membantu membentuk sumbat awal untuk mengurangi perdarahan.</p>

<table>
<thead>
<tr><th>Komponen</th><th>Karakteristik</th><th>Fungsi Utama</th></tr>
</thead>
<tbody>
<tr><td>Plasma darah</td><td>Bagian cair darah.</td><td>Mengangkut zat terlarut dan membantu menjaga keseimbangan cairan.</td></tr>
<tr><td>Eritrosit</td><td>Mengandung hemoglobin.</td><td>Mengangkut oksigen.</td></tr>
<tr><td>Leukosit</td><td>Memiliki beberapa jenis dengan fungsi berbeda.</td><td>Melindungi tubuh dari infeksi.</td></tr>
<tr><td>Trombosit</td><td>Fragmen sel yang tidak memiliki inti.</td><td>Membantu proses pembekuan darah.</td></tr>
</tbody>
</table>

<h2>4. Golongan Darah</h2>
<p>Golongan darah merupakan pengelompokan darah berdasarkan keberadaan antigen tertentu pada permukaan sel darah merah. Salah satu sistem penggolongan darah yang umum digunakan adalah sistem ABO.</p>

<h3>A. Sistem Golongan Darah ABO</h3>
<p>Sistem ABO membedakan darah berdasarkan antigen A dan antigen B pada permukaan eritrosit serta antibodi yang terdapat dalam plasma darah.</p>

<table>
<thead>
<tr><th>Golongan Darah</th><th>Antigen pada Eritrosit</th><th>Antibodi dalam Plasma</th></tr>
</thead>
<tbody>
<tr><td>A</td><td>Antigen A.</td><td>Anti-B.</td></tr>
<tr><td>B</td><td>Antigen B.</td><td>Anti-A.</td></tr>
<tr><td>AB</td><td>Antigen A dan B.</td><td>Tidak memiliki anti-A dan anti-B.</td></tr>
<tr><td>O</td><td>Tidak memiliki antigen A dan B.</td><td>Anti-A dan anti-B.</td></tr>
</tbody>
</table>

<p>Ketidakcocokan golongan darah dapat menyebabkan reaksi penggumpalan atau aglutinasi. Reaksi ini terjadi ketika antibodi berinteraksi dengan antigen yang sesuai pada sel darah merah.</p>

<h3>B. Faktor Rhesus</h3>
<p>Selain sistem ABO, terdapat faktor Rhesus atau Rh. Seseorang disebut Rh positif apabila memiliki antigen D pada permukaan sel darah merah, sedangkan Rh negatif apabila tidak memiliki antigen D.</p>

<p>Faktor Rh penting dalam transfusi darah dan kehamilan. Perbedaan Rh antara ibu dan janin dapat menimbulkan masalah apabila tubuh ibu membentuk antibodi terhadap sel darah merah janin.</p>

<p>Dalam praktik medis, transfusi darah harus memperhatikan golongan ABO, faktor Rh, dan hasil uji kecocokan darah. Oleh karena itu, kecocokan darah tidak boleh ditentukan hanya berdasarkan tabel umum.</p>

<h2>5. Struktur dan Fungsi Jantung</h2>
<p>Jantung merupakan organ berotot yang berfungsi memompa darah ke paru-paru dan seluruh tubuh. Jantung manusia terletak di rongga dada, sedikit ke sebelah kiri, di antara kedua paru-paru.</p>

<p>Jantung manusia memiliki empat ruang, yaitu dua serambi atau atrium dan dua bilik atau ventrikel.</p>

<table>
<thead>
<tr><th>Ruang Jantung</th><th>Fungsi</th></tr>
</thead>
<tbody>
<tr><td>Serambi kanan</td><td>Menerima darah dari seluruh tubuh melalui vena kava.</td></tr>
<tr><td>Bilik kanan</td><td>Memompa darah menuju paru-paru melalui arteri pulmonalis.</td></tr>
<tr><td>Serambi kiri</td><td>Menerima darah dari paru-paru melalui vena pulmonalis.</td></tr>
<tr><td>Bilik kiri</td><td>Memompa darah ke seluruh tubuh melalui aorta.</td></tr>
</tbody>
</table>

<p>Jantung memiliki katup yang membantu menjaga aliran darah agar bergerak dalam satu arah. Katup trikuspid berada antara serambi kanan dan bilik kanan, sedangkan katup bikuspid atau mitral berada antara serambi kiri dan bilik kiri. Katup semilunaris terdapat pada pangkal arteri pulmonalis dan aorta.</p>

<h2>6. Ilustrasi Empat Ruang Jantung</h2>
<div class="lesson-visual">
<div class="visual-title">Skema Sederhana Empat Ruang Jantung</div>
<svg viewBox="0 0 520 270" width="100%" xmlns="http://www.w3.org/2000/svg">
<rect x="120" y="35" width="125" height="85" rx="12" fill="#2788e8" opacity="0.2" stroke="#2788e8" stroke-width="2"/>
<rect x="275" y="35" width="125" height="85" rx="12" fill="#e59a32" opacity="0.2" stroke="#e59a32" stroke-width="2"/>
<rect x="120" y="135" width="125" height="85" rx="12" fill="#2788e8" opacity="0.4" stroke="#2788e8" stroke-width="2"/>
<rect x="275" y="135" width="125" height="85" rx="12" fill="#e59a32" opacity="0.4" stroke="#e59a32" stroke-width="2"/>
<g fill="currentColor" font-size="13" text-anchor="middle">
<text x="182" y="82">Serambi kanan</text>
<text x="337" y="82">Serambi kiri</text>
<text x="182" y="182">Bilik kanan</text>
<text x="337" y="182">Bilik kiri</text>
</g>
<path d="M182 120 V135 M337 120 V135" stroke="currentColor" stroke-width="2"/>
<text x="260" y="250" text-anchor="middle" font-size="12" fill="currentColor">Skema sederhana empat ruang jantung</text>
</svg>
<p>Skema ini digunakan untuk mengenali empat ruang jantung dan membedakan bagian kanan serta kiri.</p>
</div>

<h2>7. Pembuluh Darah</h2>
<p>Pembuluh darah merupakan saluran yang menjadi jalur peredaran darah dari dan menuju jantung. Berdasarkan struktur dan fungsinya, pembuluh darah dibedakan menjadi arteri, vena, dan kapiler.</p>

<h3>A. Arteri</h3>
<p>Arteri adalah pembuluh darah yang membawa darah keluar dari jantung. Dinding arteri relatif tebal, kuat, dan elastis karena harus menahan tekanan darah yang cukup tinggi ketika jantung memompa darah.</p>
<p>Sebagian besar arteri membawa darah kaya oksigen. Namun, arteri pulmonalis merupakan pengecualian karena membawa darah yang relatif miskin oksigen dari bilik kanan menuju paru-paru.</p>

<h3>B. Vena</h3>
<p>Vena merupakan pembuluh darah yang membawa darah menuju jantung. Dinding vena umumnya lebih tipis dibandingkan arteri dan memiliki tekanan darah lebih rendah. Banyak vena mempunyai katup untuk membantu mencegah aliran balik darah.</p>
<p>Sebagian besar vena membawa darah miskin oksigen. Pengecualiannya adalah vena pulmonalis yang membawa darah kaya oksigen dari paru-paru menuju serambi kiri.</p>

<h3>C. Kapiler</h3>
<p>Kapiler merupakan pembuluh darah berukuran sangat kecil dengan dinding yang sangat tipis. Kapiler menghubungkan bagian ujung arteriol dengan venula dan menjadi tempat pertukaran oksigen, karbon dioksida, nutrisi, serta zat sisa antara darah dan jaringan tubuh.</p>

<table>
<thead>
<tr><th>Pembuluh Darah</th><th>Arah Aliran</th><th>Ciri-Ciri</th></tr>
</thead>
<tbody>
<tr><td>Arteri</td><td>Keluar dari jantung.</td><td>Dinding tebal dan elastis, tekanan relatif tinggi.</td></tr>
<tr><td>Vena</td><td>Menuju jantung.</td><td>Dinding relatif lebih tipis dan banyak yang memiliki katup.</td></tr>
<tr><td>Kapiler</td><td>Menghubungkan arteriol dan venula.</td><td>Dinding sangat tipis, menjadi tempat pertukaran zat.</td></tr>
</tbody>
</table>

<h2>8. Sistem Peredaran Darah Manusia</h2>
<p>Manusia memiliki sistem peredaran darah tertutup, ganda, dan lengkap. Disebut tertutup karena darah selalu mengalir di dalam pembuluh darah. Disebut ganda karena dalam satu siklus peredaran darah, darah melewati jantung sebanyak dua kali. Disebut lengkap karena darah kaya oksigen dan darah miskin oksigen tidak bercampur secara normal di dalam jantung.</p>

<h3>A. Peredaran Darah Kecil</h3>
<p>Peredaran darah kecil atau pulmonal merupakan peredaran darah dari jantung menuju paru-paru dan kembali ke jantung. Peredaran ini bertujuan melakukan pertukaran gas, yaitu mengambil oksigen dan melepaskan karbon dioksida.</p>

<div class="lesson-visual">
<div class="visual-title">Alur Peredaran Darah Kecil</div>
<div class="visual-equation">Bilik kanan → Arteri pulmonalis → Paru-paru → Vena pulmonalis → Serambi kiri</div>
<p>Darah dari bilik kanan menuju paru-paru untuk pertukaran gas, kemudian kembali ke jantung melalui vena pulmonalis.</p>
</div>

<h3>B. Peredaran Darah Besar</h3>
<p>Peredaran darah besar atau sistemik merupakan peredaran darah dari jantung menuju seluruh jaringan tubuh dan kembali ke jantung. Peredaran ini bertujuan mengirimkan oksigen dan nutrisi ke sel-sel tubuh serta membawa karbon dioksida dan sisa metabolisme.</p>

<div class="lesson-visual">
<div class="visual-title">Alur Peredaran Darah Besar</div>
<div class="visual-equation">Bilik kiri → Aorta → Seluruh tubuh → Vena kava → Serambi kanan</div>
<p>Darah kaya oksigen dipompa dari bilik kiri menuju jaringan tubuh, kemudian darah kembali ke serambi kanan.</p>
</div>

<h2>9. Proses Pembekuan Darah</h2>
<p>Pembekuan darah atau koagulasi merupakan mekanisme tubuh untuk menghentikan perdarahan ketika pembuluh darah mengalami kerusakan. Proses ini melibatkan trombosit dan berbagai faktor pembekuan yang bekerja secara berurutan.</p>

<p>Secara sederhana, tahapan pembekuan darah dapat dijelaskan sebagai berikut:</p>
<ol>
<li><strong>Terjadi luka:</strong> pembuluh darah mengalami kerusakan sehingga darah keluar dari pembuluh.</li>
<li><strong>Aktivasi trombosit:</strong> trombosit menempel pada bagian pembuluh yang rusak dan berkumpul membentuk sumbat awal.</li>
<li><strong>Aktivasi faktor pembekuan:</strong> rangkaian reaksi pembekuan mengaktifkan faktor-faktor yang diperlukan dalam proses koagulasi.</li>
<li><strong>Pembentukan trombin:</strong> protrombin diubah menjadi trombin melalui proses yang melibatkan faktor pembekuan dan ion kalsium.</li>
<li><strong>Pembentukan fibrin:</strong> trombin mengubah fibrinogen yang larut menjadi benang fibrin yang tidak larut.</li>
<li><strong>Terbentuk bekuan:</strong> jaringan fibrin membantu memperkuat sumbat sehingga perdarahan dapat dihentikan.</li>
</ol>

<p>Proses pembekuan darah sangat penting karena membantu mencegah kehilangan darah secara berlebihan. Gangguan pada salah satu faktor pembekuan dapat menyebabkan proses penghentian perdarahan menjadi tidak normal.</p>

<h2>10. Gangguan pada Sistem Peredaran Darah</h2>
<p>Sistem peredaran darah dapat mengalami berbagai gangguan akibat faktor genetik, pola hidup, infeksi, maupun kondisi kesehatan tertentu.</p>

<table>
<thead>
<tr><th>Gangguan</th><th>Pengertian</th></tr>
</thead>
<tbody>
<tr><td>Anemia</td><td>Kondisi ketika kadar hemoglobin atau jumlah sel darah merah tidak mencukupi kebutuhan tubuh.</td></tr>
<tr><td>Leukemia</td><td>Kanker yang memengaruhi jaringan pembentuk darah dan menyebabkan produksi sel darah putih abnormal.</td></tr>
<tr><td>Hemofilia</td><td>Kelainan pembekuan darah yang umumnya bersifat genetik akibat kekurangan faktor pembekuan tertentu.</td></tr>
<tr><td>Hipertensi</td><td>Kondisi tekanan darah yang terus-menerus lebih tinggi dari batas yang dianjurkan.</td></tr>
<tr><td>Aterosklerosis</td><td>Penumpukan plak pada dinding arteri yang dapat mempersempit pembuluh darah.</td></tr>
<tr><td>Varises</td><td>Pelebaran vena yang sering terlihat pada bagian kaki.</td></tr>
<tr><td>Penyakit jantung koroner</td><td>Gangguan akibat penyempitan atau penyumbatan pembuluh darah koroner yang memasok darah ke otot jantung.</td></tr>
<tr><td>Stroke</td><td>Gangguan fungsi otak akibat aliran darah ke bagian otak terganggu atau terjadi perdarahan di otak.</td></tr>
</tbody>
</table>

<h2>11. Cara Menjaga Kesehatan Sistem Peredaran Darah</h2>
<p>Kesehatan jantung dan pembuluh darah perlu dijaga melalui kebiasaan hidup sehat. Kebiasaan tersebut membantu mengurangi risiko gangguan peredaran darah dan menjaga fungsi organ tubuh.</p>

<ul>
<li>Berolahraga secara teratur sesuai kemampuan tubuh.</li>
<li>Mengonsumsi makanan bergizi seimbang yang mengandung sayuran, buah-buahan, protein, dan serat.</li>
<li>Membatasi konsumsi garam, gula, serta lemak jenuh secara berlebihan.</li>
<li>Tidak merokok dan menghindari paparan asap rokok.</li>
<li>Menjaga berat badan dalam rentang yang sehat.</li>
<li>Mengatur waktu istirahat dan mengelola stres.</li>
<li>Memeriksa tekanan darah serta kondisi kesehatan secara berkala.</li>
</ul>

<h2>12. Contoh Soal dan Pembahasan</h2>
<div class="lesson-example">
<strong>Soal 1:</strong>
<p>Ruang jantung yang bertugas memompa darah kaya oksigen menuju seluruh tubuh adalah apa?</p>
<strong>Pembahasan:</strong>
<p>Bilik kiri memiliki dinding otot yang tebal karena harus menghasilkan tekanan untuk memompa darah melalui aorta menuju seluruh bagian tubuh.</p>
<p><strong>Jawaban: Bilik kiri.</strong></p>

<strong>Soal 2:</strong>
<p>Komponen darah yang memiliki fungsi utama dalam proses pembekuan darah adalah apa?</p>
<strong>Pembahasan:</strong>
<p>Trombosit atau keping darah berkumpul pada bagian pembuluh darah yang terluka dan membantu proses pembentukan bekuan darah.</p>
<p><strong>Jawaban: Trombosit.</strong></p>

<strong>Soal 3:</strong>
<p>Pembuluh darah yang membawa darah dari paru-paru menuju serambi kiri adalah apa?</p>
<strong>Pembahasan:</strong>
<p>Vena pulmonalis membawa darah kaya oksigen dari paru-paru menuju serambi kiri. Pembuluh ini merupakan pengecualian dari kebanyakan vena yang membawa darah miskin oksigen.</p>
<p><strong>Jawaban: Vena pulmonalis.</strong></p>
</div>

<h2>13. Kesimpulan</h2>
<ul>
<li>Sistem peredaran darah manusia terdiri atas jantung, darah, dan pembuluh darah.</li>
<li>Fungsi utamanya adalah mengangkut oksigen, nutrisi, hormon, serta membawa karbon dioksida dan sisa metabolisme.</li>
<li>Darah terdiri atas plasma, eritrosit, leukosit, dan trombosit yang memiliki fungsi berbeda.</li>
<li>Golongan darah ABO dibedakan berdasarkan antigen A dan B serta antibodi dalam plasma.</li>
<li>Jantung memiliki empat ruang, yaitu serambi kanan, bilik kanan, serambi kiri, dan bilik kiri.</li>
<li>Pembuluh darah terdiri atas arteri, vena, dan kapiler yang memiliki struktur serta fungsi berbeda.</li>
<li>Peredaran darah kecil berlangsung antara jantung dan paru-paru, sedangkan peredaran darah besar berlangsung antara jantung dan seluruh tubuh.</li>
<li>Pembekuan darah melibatkan trombosit dan faktor pembekuan untuk menghentikan perdarahan.</li>
<li>Kesehatan sistem peredaran darah dapat dijaga melalui olahraga, makanan bergizi, tidak merokok, dan pemeriksaan kesehatan berkala.</li>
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

        $this->command->info('Berhasil memperbarui 3 materi Biologi Kelas 11.');
    }
}
