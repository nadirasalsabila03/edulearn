<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Material;
use Illuminate\Support\Facades\DB;

class BiologiKelas12Seeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Biologi')->firstOrFail();

        $materials = [

            [
                'title' => 'Pertumbuhan dan Perkembangan',
                'content' => <<<'HTML'
<h2>1. Pengertian Pertumbuhan dan Perkembangan</h2>
<p>Pertumbuhan dan perkembangan merupakan dua proses biologis yang terjadi pada makhluk hidup selama menjalani kehidupannya. Kedua proses ini saling berhubungan, tetapi memiliki pengertian dan karakteristik yang berbeda.</p>

<p><strong>Pertumbuhan</strong> adalah proses bertambahnya ukuran, massa, volume, atau jumlah sel pada makhluk hidup. Pertumbuhan bersifat kuantitatif karena dapat diukur menggunakan angka, misalnya pertambahan tinggi, berat, panjang, atau diameter organisme.</p>

<p><strong>Perkembangan</strong> adalah proses perubahan menuju kematangan struktur dan fungsi organisme. Perkembangan bersifat kualitatif karena berkaitan dengan perubahan kemampuan dan fungsi organ yang tidak selalu dapat dinyatakan menggunakan angka.</p>

<p>Pada tumbuhan, pertumbuhan dapat diamati melalui bertambahnya tinggi batang dan panjang akar. Sementara itu, perkembangan dapat diamati ketika tumbuhan mulai membentuk bunga, menghasilkan buah, dan mengalami pematangan organ reproduksi.</p>

<table>
<thead>
<tr><th>Perbedaan</th><th>Pertumbuhan</th><th>Perkembangan</th></tr>
</thead>
<tbody>
<tr><td>Pengertian</td><td>Pertambahan ukuran, massa, volume, atau jumlah sel.</td><td>Perubahan menuju kematangan struktur dan fungsi.</td></tr>
<tr><td>Sifat</td><td>Kuantitatif.</td><td>Kualitatif.</td></tr>
<tr><td>Pengukuran</td><td>Dapat diukur menggunakan angka.</td><td>Diamati melalui perubahan fungsi dan struktur.</td></tr>
<tr><td>Contoh</td><td>Bertambahnya tinggi tanaman.</td><td>Terbentuknya bunga dan buah.</td></tr>
</tbody>
</table>

<h2>2. Pertumbuhan pada Tumbuhan</h2>
<p>Pertumbuhan tumbuhan terjadi karena adanya pembelahan dan pembesaran sel. Proses tersebut berlangsung pada jaringan meristem, yaitu jaringan yang sel-selnya aktif membelah. Jaringan meristem memungkinkan tumbuhan bertambah panjang maupun bertambah besar diameternya.</p>

<p>Berdasarkan arah pertumbuhannya, pertumbuhan tumbuhan dibedakan menjadi pertumbuhan primer dan pertumbuhan sekunder.</p>

<h3>A. Pertumbuhan Primer</h3>
<p>Pertumbuhan primer adalah pertumbuhan yang menyebabkan bertambahnya panjang akar dan batang. Proses ini berlangsung melalui aktivitas meristem apikal yang terdapat pada ujung akar dan ujung batang.</p>

<p>Meristem apikal menghasilkan sel-sel baru melalui pembelahan. Selanjutnya, sel-sel tersebut mengalami pemanjangan dan diferensiasi sehingga membentuk jaringan yang memiliki fungsi tertentu.</p>

<p>Pertumbuhan primer menyebabkan akar dapat menjangkau sumber air dan mineral di dalam tanah, sedangkan batang bertambah panjang sehingga daun dapat memperoleh cahaya matahari dengan lebih baik.</p>

<h3>B. Pertumbuhan Sekunder</h3>
<p>Pertumbuhan sekunder adalah pertumbuhan yang menyebabkan bertambahnya diameter batang dan akar. Pertumbuhan ini terutama terjadi pada tumbuhan berkayu akibat aktivitas jaringan meristem lateral.</p>

<p>Dua jaringan yang berperan penting dalam pertumbuhan sekunder adalah:</p>
<ul>
<li><strong>Kambium vaskular:</strong> menghasilkan xilem sekunder ke arah dalam dan floem sekunder ke arah luar.</li>
<li><strong>Kambium gabus:</strong> menghasilkan jaringan gabus yang membantu melindungi bagian luar batang atau akar.</li>
</ul>

<p>Pertumbuhan sekunder menyebabkan batang tumbuhan berkayu semakin besar dan kuat. Proses ini dapat diamati pada pohon yang memiliki lingkaran tahun.</p>

<table>
<thead>
<tr><th>Aspek</th><th>Pertumbuhan Primer</th><th>Pertumbuhan Sekunder</th></tr>
</thead>
<tbody>
<tr><td>Hasil</td><td>Bertambahnya panjang akar dan batang.</td><td>Bertambahnya diameter akar dan batang.</td></tr>
<tr><td>Jaringan utama</td><td>Meristem apikal.</td><td>Meristem lateral.</td></tr>
<tr><td>Lokasi</td><td>Ujung akar dan ujung batang.</td><td>Bagian samping batang dan akar.</td></tr>
<tr><td>Contoh</td><td>Pertambahan tinggi tanaman.</td><td>Batang pohon semakin besar.</td></tr>
</tbody>
</table>

<h2>3. Faktor yang Memengaruhi Pertumbuhan</h2>
<p>Pertumbuhan tumbuhan dipengaruhi oleh berbagai faktor yang berasal dari dalam organisme maupun lingkungan. Faktor-faktor tersebut saling berinteraksi dalam menentukan kecepatan dan kualitas pertumbuhan.</p>

<h3>A. Faktor Internal</h3>
<p>Faktor internal merupakan faktor yang berasal dari dalam tubuh organisme. Faktor ini berhubungan dengan informasi genetik dan zat pengatur pertumbuhan.</p>

<ul>
<li><strong>Gen:</strong> mengandung informasi genetik yang menentukan potensi pertumbuhan, bentuk, ukuran, dan karakteristik tumbuhan.</li>
<li><strong>Hormon:</strong> zat pengatur tumbuh yang mengendalikan pembelahan sel, pemanjangan sel, pembentukan organ, perkecambahan, dan berbagai proses perkembangan.</li>
</ul>

<h3>B. Faktor Eksternal</h3>
<p>Faktor eksternal merupakan faktor yang berasal dari lingkungan tempat organisme hidup. Kondisi lingkungan yang sesuai membantu tumbuhan menjalankan proses metabolisme dan pertumbuhan secara optimal.</p>

<ul>
<li><strong>Air:</strong> diperlukan sebagai bahan dalam fotosintesis, pelarut zat, pengangkut mineral, serta menjaga tekanan turgor sel.</li>
<li><strong>Cahaya:</strong> menjadi sumber energi dalam fotosintesis dan memengaruhi arah serta pola pertumbuhan tumbuhan.</li>
<li><strong>Suhu:</strong> memengaruhi aktivitas enzim dan kecepatan reaksi metabolisme.</li>
<li><strong>Unsur hara:</strong> diperlukan untuk pembentukan jaringan, protein, klorofil, dan senyawa penting lainnya.</li>
<li><strong>Kelembapan:</strong> memengaruhi penguapan air dan keseimbangan air pada tumbuhan.</li>
<li><strong>Oksigen:</strong> diperlukan dalam respirasi aerob untuk menghasilkan energi yang digunakan dalam aktivitas sel.</li>
</ul>

<p>Apabila salah satu faktor lingkungan berada di luar kondisi yang sesuai, pertumbuhan tumbuhan dapat terganggu. Misalnya, kekurangan air dapat menyebabkan tanaman layu, sedangkan kekurangan unsur nitrogen dapat menghambat pembentukan protein dan klorofil.</p>

<h2>4. Hormon pada Tumbuhan</h2>
<p>Hormon tumbuhan atau fitohormon merupakan senyawa organik yang berperan mengatur pertumbuhan dan perkembangan. Hormon bekerja dalam konsentrasi relatif rendah, tetapi dapat memberikan pengaruh besar terhadap aktivitas sel dan jaringan.</p>

<table>
<thead>
<tr><th>Hormon</th><th>Fungsi Utama</th><th>Contoh Peran</th></tr>
</thead>
<tbody>
<tr><td>Auksin</td><td>Mendorong pemanjangan sel dan dominansi apikal.</td><td>Pemanjangan batang dan pembentukan akar pada kondisi tertentu.</td></tr>
<tr><td>Giberelin</td><td>Membantu pemanjangan batang dan perkecambahan.</td><td>Merangsang pertumbuhan batang dan membantu mematahkan dormansi biji.</td></tr>
<tr><td>Sitokinin</td><td>Merangsang pembelahan sel.</td><td>Mendukung pembentukan tunas dan menunda penuaan daun.</td></tr>
<tr><td>Etilen</td><td>Berperan dalam pematangan buah.</td><td>Mempercepat pematangan buah tertentu.</td></tr>
<tr><td>Asam absisat</td><td>Membantu respons terhadap stres dan dormansi biji.</td><td>Berperan dalam penutupan stomata ketika tumbuhan mengalami kekurangan air.</td></tr>
</tbody>
</table>

<h3>Penjelasan Peran Hormon</h3>
<p><strong>Auksin</strong> banyak ditemukan pada jaringan yang sedang tumbuh, terutama bagian ujung batang. Hormon ini berperan dalam pemanjangan sel dan dominansi apikal, yaitu keadaan ketika pertumbuhan tunas utama menghambat perkembangan tunas samping.</p>

<p><strong>Giberelin</strong> berperan dalam pemanjangan batang, perkecambahan biji, dan perkembangan buah pada tumbuhan tertentu. Hormon ini dapat membantu mengaktifkan proses pemanfaatan cadangan makanan ketika biji mulai berkecambah.</p>

<p><strong>Sitokinin</strong> berperan dalam pembelahan sel dan perkembangan tunas. Hormon ini juga dapat memperlambat proses penuaan pada daun.</p>

<p><strong>Etilen</strong> merupakan hormon berbentuk gas yang berperan dalam pematangan buah, pengguguran daun, dan respons tumbuhan terhadap kondisi tertentu.</p>

<p><strong>Asam absisat</strong> membantu tumbuhan menghadapi kondisi lingkungan yang kurang menguntungkan. Hormon ini berperan dalam dormansi biji dan respons terhadap kekeringan.</p>

<h2>5. Perkecambahan</h2>
<p>Perkecambahan adalah proses tumbuhnya embrio dalam biji menjadi tumbuhan baru. Proses ini dimulai ketika biji memperoleh kondisi lingkungan yang sesuai, terutama ketersediaan air, oksigen, dan suhu yang mendukung.</p>

<p>Perkecambahan diawali dengan penyerapan air oleh biji yang disebut imbibisi. Air menyebabkan jaringan biji mengembang dan mengaktifkan kembali proses metabolisme yang sebelumnya berada dalam keadaan sangat rendah selama dormansi.</p>

<h3>Tahapan Perkecambahan</h3>
<ol>
<li><strong>Imbibisi:</strong> biji menyerap air sehingga mengembang dan kulit biji dapat melunak.</li>
<li><strong>Aktivasi metabolisme:</strong> aktivitas enzim meningkat dan proses respirasi mulai berlangsung lebih aktif.</li>
<li><strong>Penguraian cadangan makanan:</strong> zat makanan yang tersimpan di dalam biji diuraikan untuk menyediakan energi dan bahan pembangun.</li>
<li><strong>Munculnya radikula:</strong> calon akar keluar terlebih dahulu dan mulai tumbuh menuju tanah.</li>
<li><strong>Perkembangan plumula:</strong> calon batang dan daun mulai berkembang sehingga tumbuhan muda dapat tumbuh lebih lanjut.</li>
</ol>

<p>Cadangan makanan dalam biji sangat penting karena pada awal perkecambahan, tumbuhan muda belum mampu menghasilkan makanan sendiri dalam jumlah yang cukup melalui fotosintesis.</p>

<h2>6. Jenis Perkecambahan</h2>
<p>Berdasarkan posisi kotiledon atau daun lembaga terhadap permukaan tanah, perkecambahan dibedakan menjadi epigeal dan hipogeal.</p>

<h3>A. Perkecambahan Epigeal</h3>
<p>Perkecambahan epigeal merupakan perkecambahan ketika kotiledon terangkat ke atas permukaan tanah. Hal ini terjadi karena bagian hipokotil mengalami pemanjangan.</p>
<p>Contohnya adalah perkecambahan pada kacang hijau dan kacang merah.</p>

<h3>B. Perkecambahan Hipogeal</h3>
<p>Perkecambahan hipogeal merupakan perkecambahan ketika kotiledon tetap berada di bawah permukaan tanah. Kondisi ini terjadi karena bagian epikotil mengalami pemanjangan.</p>
<p>Contohnya adalah perkecambahan pada jagung dan kacang kapri.</p>

<table>
<thead>
<tr><th>Perbedaan</th><th>Epigeal</th><th>Hipogeal</th></tr>
</thead>
<tbody>
<tr><td>Posisi kotiledon</td><td>Terangkat ke atas tanah.</td><td>Tetap berada di bawah tanah.</td></tr>
<tr><td>Bagian yang memanjang</td><td>Hipokotil.</td><td>Epikotil.</td></tr>
<tr><td>Contoh</td><td>Kacang hijau dan kacang merah.</td><td>Jagung dan kacang kapri.</td></tr>
</tbody>
</table>

<h2>7. Pertumbuhan dan Perkembangan pada Hewan</h2>
<p>Pada hewan, pertumbuhan dan perkembangan berlangsung melalui pembelahan sel, pembesaran sel, diferensiasi, serta pembentukan jaringan dan organ. Proses tersebut dimulai sejak perkembangan embrio dan berlanjut setelah hewan dilahirkan atau menetas.</p>

<p>Pembelahan sel menghasilkan banyak sel baru, sedangkan diferensiasi menyebabkan sel berkembang menjadi jenis yang memiliki bentuk dan fungsi khusus. Sel-sel tersebut kemudian membentuk jaringan, organ, dan sistem organ.</p>

<h3>Metamorfosis</h3>
<p>Metamorfosis adalah perubahan bentuk dan struktur tubuh selama perkembangan hewan. Metamorfosis umum ditemukan pada kelompok serangga dan beberapa hewan lainnya.</p>

<h3>A. Metamorfosis Sempurna</h3>
<p>Metamorfosis sempurna atau holometabola memiliki empat tahapan, yaitu telur, larva, pupa, dan imago. Pada proses ini, bentuk larva sangat berbeda dengan bentuk hewan dewasa.</p>
<p>Contohnya adalah kupu-kupu. Telur menetas menjadi ulat, kemudian berubah menjadi pupa atau kepompong, dan akhirnya berkembang menjadi kupu-kupu dewasa.</p>

<h3>B. Metamorfosis Tidak Sempurna</h3>
<p>Metamorfosis tidak sempurna atau hemimetabola memiliki tiga tahapan, yaitu telur, nimfa, dan imago. Nimfa memiliki bentuk yang menyerupai hewan dewasa, tetapi ukuran tubuh dan perkembangan organ tertentu belum sempurna.</p>
<p>Contohnya adalah belalang. Telur menetas menjadi nimfa, kemudian nimfa mengalami beberapa kali pergantian kulit hingga menjadi belalang dewasa.</p>

<table>
<thead>
<tr><th>Perbedaan</th><th>Metamorfosis Sempurna</th><th>Metamorfosis Tidak Sempurna</th></tr>
</thead>
<tbody>
<tr><td>Tahapan</td><td>Telur, larva, pupa, imago.</td><td>Telur, nimfa, imago.</td></tr>
<tr><td>Fase pupa</td><td>Ada.</td><td>Tidak ada.</td></tr>
<tr><td>Bentuk hewan muda</td><td>Berbeda jauh dari hewan dewasa.</td><td>Mirip dengan hewan dewasa.</td></tr>
<tr><td>Contoh</td><td>Kupu-kupu dan nyamuk.</td><td>Belalang dan kecoak.</td></tr>
</tbody>
</table>

<h2>8. Faktor Pertumbuhan Manusia</h2>
<p>Pertumbuhan dan perkembangan manusia dipengaruhi oleh faktor genetik, nutrisi, hormon, kondisi kesehatan, lingkungan, dan kebiasaan hidup. Semua faktor tersebut saling berkaitan dalam menentukan proses perkembangan individu.</p>

<ul>
<li><strong>Genetik:</strong> menentukan potensi pertumbuhan dan karakteristik tubuh yang diwariskan dari orang tua.</li>
<li><strong>Nutrisi:</strong> menyediakan energi dan bahan pembangun jaringan. Protein, vitamin, mineral, serta zat gizi lainnya diperlukan untuk pertumbuhan yang sehat.</li>
<li><strong>Hormon:</strong> mengatur pertumbuhan tulang, perkembangan organ, dan perubahan tubuh selama masa perkembangan.</li>
<li><strong>Istirahat:</strong> mendukung proses pemulihan tubuh dan berbagai aktivitas biologis yang berkaitan dengan pertumbuhan.</li>
<li><strong>Aktivitas fisik:</strong> membantu menjaga kesehatan tulang, otot, dan kebugaran tubuh.</li>
<li><strong>Lingkungan:</strong> kondisi lingkungan, sanitasi, akses makanan, dan kesehatan dapat memengaruhi kualitas pertumbuhan.</li>
</ul>

<h2>9. Contoh Soal dan Pembahasan</h2>
<div class="lesson-example">
<strong>Soal 1:</strong>
<p>Seorang siswa mengukur tinggi tanaman kacang hijau setiap hari selama satu minggu. Kegiatan tersebut digunakan untuk mengamati proses apa?</p>
<strong>Pembahasan:</strong>
<p>Tinggi tanaman merupakan ukuran yang dapat dinyatakan dengan angka. Jika tinggi tanaman bertambah dari hari ke hari, berarti terjadi pertambahan ukuran organisme.</p>
<p>Perubahan tersebut merupakan ciri pertumbuhan karena dapat diukur secara kuantitatif.</p>
<p><strong>Jawaban: Pertumbuhan.</strong></p>


<strong>Soal 2:</strong>
<p>Jaringan yang menyebabkan akar dan batang tumbuhan bertambah panjang adalah apa?</p>
<strong>Pembahasan:</strong>
<p>Pertumbuhan memanjang terjadi akibat aktivitas meristem apikal. Jaringan ini terdapat pada ujung akar dan ujung batang serta menghasilkan sel-sel baru.</p>
<p><strong>Jawaban: Meristem apikal.</strong></p>


<strong>Soal 3:</strong>
<p>Seekor kupu-kupu mengalami tahapan telur, larva, pupa, dan imago. Termasuk jenis metamorfosis apakah proses tersebut?</p>
<strong>Pembahasan:</strong>
<p>Metamorfosis sempurna memiliki empat tahapan, yaitu telur, larva, pupa, dan imago. Adanya tahap pupa merupakan salah satu ciri utamanya.</p>
<p><strong>Jawaban: Metamorfosis sempurna.</strong></p>
</div>

<h2>10. Kesimpulan</h2>
<ul>
<li>Pertumbuhan merupakan pertambahan ukuran, massa, volume, atau jumlah sel, sedangkan perkembangan merupakan perubahan menuju kematangan struktur dan fungsi organisme.</li>
<li>Pertumbuhan tumbuhan terjadi melalui pembelahan dan pembesaran sel pada jaringan meristem.</li>
<li>Pertumbuhan primer menyebabkan akar dan batang bertambah panjang, sedangkan pertumbuhan sekunder menyebabkan diameter akar dan batang bertambah besar.</li>
<li>Faktor internal pertumbuhan meliputi gen dan hormon, sedangkan faktor eksternal meliputi air, cahaya, suhu, unsur hara, dan kelembapan.</li>
<li>Hormon tumbuhan seperti auksin, giberelin, sitokinin, etilen, dan asam absisat memiliki fungsi yang berbeda dalam mengatur pertumbuhan.</li>
<li>Perkecambahan diawali dengan imbibisi, kemudian diikuti aktivasi metabolisme dan perkembangan radikula serta plumula.</li>
<li>Perkecambahan epigeal mengangkat kotiledon ke atas tanah, sedangkan perkecambahan hipogeal mempertahankan kotiledon di bawah tanah.</li>
<li>Metamorfosis sempurna memiliki tahap telur, larva, pupa, dan imago, sedangkan metamorfosis tidak sempurna memiliki tahap telur, nimfa, dan imago.</li>
<li>Pertumbuhan manusia dipengaruhi oleh genetik, nutrisi, hormon, istirahat, aktivitas fisik, dan lingkungan.</li>
</ul>
HTML
            ],

            [
                'title' => 'Metabolisme: Enzim, Respirasi, dan Fotosintesis',
                'content' => <<<'HTML'
<h2>1. Pengertian Metabolisme</h2>
<p>Metabolisme adalah seluruh reaksi kimia yang berlangsung di dalam sel makhluk hidup untuk mempertahankan kehidupan. Melalui metabolisme, organisme memperoleh energi, membentuk komponen sel, menguraikan zat makanan, dan menjalankan berbagai aktivitas biologis.</p>

<p>Metabolisme sangat penting karena sel membutuhkan energi dan bahan penyusun untuk tumbuh, memperbaiki bagian yang rusak, serta mempertahankan fungsi organ. Reaksi metabolisme berlangsung secara teratur dan sebagian besar melibatkan enzim sebagai biokatalis.</p>

<p>Secara umum, metabolisme dibagi menjadi dua kelompok, yaitu anabolisme dan katabolisme.</p>

<table>
<thead>
<tr><th>Jenis</th><th>Pengertian</th><th>Contoh</th></tr>
</thead>
<tbody>
<tr><td>Anabolisme</td><td>Penyusunan molekul sederhana menjadi molekul kompleks dan membutuhkan energi.</td><td>Fotosintesis dan sintesis protein.</td></tr>
<tr><td>Katabolisme</td><td>Penguraian molekul kompleks menjadi molekul lebih sederhana dan menghasilkan energi.</td><td>Respirasi sel dan pemecahan glukosa.</td></tr>
</tbody>
</table>

<h3>A. Anabolisme</h3>
<p>Anabolisme merupakan rangkaian reaksi penyusunan molekul sederhana menjadi molekul yang lebih kompleks. Proses ini membutuhkan energi karena organisme membentuk senyawa baru yang dapat digunakan untuk membangun struktur sel atau menyimpan cadangan makanan.</p>
<p>Contoh anabolisme adalah fotosintesis pada tumbuhan, yaitu proses pembentukan senyawa organik dengan memanfaatkan energi cahaya.</p>

<h3>B. Katabolisme</h3>
<p>Katabolisme merupakan rangkaian reaksi penguraian senyawa kompleks menjadi molekul yang lebih sederhana. Proses ini dapat melepaskan energi yang kemudian ditangkap dalam bentuk ATP atau digunakan dalam berbagai aktivitas sel.</p>
<p>Contoh katabolisme adalah respirasi sel, yaitu penguraian glukosa untuk menghasilkan energi.</p>

<h2>2. Pengertian Enzim</h2>
<p>Enzim adalah biokatalis yang mempercepat reaksi kimia di dalam organisme dengan menurunkan energi aktivasi. Enzim memungkinkan reaksi metabolisme berlangsung pada kondisi yang sesuai dengan kehidupan sel.</p>

<p>Energi aktivasi merupakan energi minimum yang diperlukan agar suatu reaksi kimia dapat berlangsung. Dengan adanya enzim, energi aktivasi yang diperlukan menjadi lebih rendah sehingga reaksi dapat berjalan lebih cepat.</p>

<p>Enzim tidak habis digunakan dalam reaksi. Setelah produk dilepaskan, enzim dapat digunakan kembali untuk membantu reaksi berikutnya selama strukturnya tetap berfungsi.</p>

<h2>3. Sifat-Sifat Enzim</h2>
<p>Enzim memiliki karakteristik khusus yang membedakannya dari zat lain di dalam sel. Karakteristik tersebut berkaitan dengan struktur, cara kerja, dan kondisi lingkungan yang memengaruhi aktivitasnya.</p>

<ul>
<li><strong>Umumnya tersusun atas protein:</strong> sebagian besar enzim merupakan protein yang memiliki struktur tiga dimensi tertentu.</li>
<li><strong>Bersifat spesifik:</strong> enzim bekerja pada substrat atau jenis reaksi tertentu sesuai bentuk dan sifat sisi aktifnya.</li>
<li><strong>Memiliki suhu optimum:</strong> enzim mempunyai rentang suhu yang mendukung aktivitas paling tinggi.</li>
<li><strong>Memiliki pH optimum:</strong> setiap enzim bekerja paling baik pada kondisi keasaman tertentu.</li>
<li><strong>Dapat digunakan kembali:</strong> enzim tidak habis digunakan dalam reaksi yang dikatalisisnya.</li>
<li><strong>Aktivitasnya dapat berubah:</strong> suhu, pH, konsentrasi substrat, inhibitor, dan aktivator dapat memengaruhi kerja enzim.</li>
</ul>

<p>Beberapa enzim juga memerlukan komponen tambahan, seperti ion logam atau molekul organik yang disebut kofaktor dan koenzim. Komponen tersebut membantu enzim menjalankan fungsinya secara optimal.</p>

<h2>4. Cara Kerja Enzim</h2>
<p>Enzim bekerja dengan cara berikatan dengan substrat pada bagian yang disebut sisi aktif. Substrat merupakan zat yang akan diubah melalui reaksi kimia. Setelah berikatan, enzim membantu mengubah substrat menjadi produk.</p>

<p>Secara sederhana, proses kerja enzim dapat digambarkan melalui tahapan berikut:</p>
<ol>
<li>Substrat mendekati enzim dan berikatan dengan sisi aktif.</li>
<li>Terbentuk kompleks enzim-substrat.</li>
<li>Enzim membantu berlangsungnya reaksi dengan menurunkan energi aktivasi.</li>
<li>Substrat diubah menjadi produk.</li>
<li>Produk dilepaskan dan enzim dapat digunakan kembali.</li>
</ol>

<div class="lesson-visual">
<div class="visual-title">Mekanisme Kerja Enzim</div>
<svg viewBox="0 0 520 205" width="100%" xmlns="http://www.w3.org/2000/svg">
<g fill="#2788e8" fill-opacity="0.15" stroke="#2788e8" stroke-width="2">
<path d="M25 65 Q25 25 65 25 H120 Q160 25 160 65 V125 H25 Z"/>
<path d="M360 65 Q360 25 400 25 H455 Q495 25 495 65 V125 H360 Z"/>
</g>
<path d="M65 25 V10 H105 V25" stroke="#e59a32" stroke-width="4" fill="none"/>
<path d="M400 25 V10 H440 V25" stroke="#e59a32" stroke-width="4" fill="none"/>
<path d="M180 85 H335 M325 75 L335 85 L325 95" stroke="currentColor" stroke-width="2" fill="none"/>
<text x="95" y="150" text-anchor="middle" font-size="12" fill="currentColor">Enzim + substrat</text>
<text x="260" y="65" text-anchor="middle" font-size="12" fill="currentColor">Reaksi</text>
<text x="425" y="150" text-anchor="middle" font-size="12" fill="currentColor">Produk + enzim</text>
<text x="260" y="185" text-anchor="middle" font-size="11" fill="currentColor">Enzim membantu reaksi dan dapat digunakan kembali</text>
</svg>
<p>Ilustrasi menunjukkan bahwa enzim berikatan dengan substrat, membantu reaksi, kemudian melepaskan produk.</p>
</div>

<p>Model kerja enzim sering dijelaskan menggunakan dua pendekatan, yaitu model kunci-gembok dan model induced fit. Model kunci-gembok menggambarkan kesesuaian bentuk substrat dengan sisi aktif enzim. Model induced fit menjelaskan bahwa sisi aktif enzim dapat mengalami penyesuaian bentuk ketika substrat berikatan.</p>

<h2>5. Faktor yang Memengaruhi Kerja Enzim</h2>
<p>Aktivitas enzim dipengaruhi oleh kondisi lingkungan dan jumlah zat yang terlibat dalam reaksi. Perubahan kondisi tertentu dapat meningkatkan maupun menurunkan kecepatan reaksi enzimatis.</p>

<table>
<thead>
<tr><th>Faktor</th><th>Pengaruh terhadap Enzim</th></tr>
</thead>
<tbody>
<tr><td>Suhu</td><td>Kenaikan suhu meningkatkan aktivitas sampai mencapai suhu optimum. Suhu terlalu tinggi dapat menyebabkan denaturasi.</td></tr>
<tr><td>pH</td><td>Setiap enzim memiliki pH optimum. Kondisi terlalu asam atau basa dapat mengubah struktur dan aktivitasnya.</td></tr>
<tr><td>Konsentrasi substrat</td><td>Peningkatan substrat dapat meningkatkan laju reaksi hingga enzim mencapai kejenuhan.</td></tr>
<tr><td>Konsentrasi enzim</td><td>Penambahan enzim dapat meningkatkan laju reaksi apabila substrat tersedia dalam jumlah cukup.</td></tr>
<tr><td>Inhibitor</td><td>Zat penghambat yang menurunkan aktivitas enzim.</td></tr>
<tr><td>Aktivator</td><td>Zat atau kondisi yang membantu meningkatkan aktivitas enzim tertentu.</td></tr>
</tbody>
</table>

<h3>A. Pengaruh Suhu</h3>
<p>Ketika suhu meningkat dalam rentang yang sesuai, gerakan molekul menjadi lebih cepat sehingga peluang terjadinya tumbukan antara enzim dan substrat meningkat. Namun, suhu yang terlalu tinggi dapat merusak struktur tiga dimensi enzim. Perubahan struktur ini disebut denaturasi.</p>

<h3>B. Pengaruh pH</h3>
<p>Setiap enzim memiliki pH optimum yang berbeda. Contohnya, pepsin yang bekerja di lambung memiliki kondisi optimum yang sangat asam, sedangkan enzim tertentu di usus bekerja pada kondisi yang lebih basa.</p>

<h3>C. Pengaruh Konsentrasi Substrat</h3>
<p>Ketika konsentrasi substrat meningkat, laju reaksi umumnya ikut meningkat karena lebih banyak substrat tersedia untuk berikatan dengan enzim. Namun, peningkatan tersebut tidak berlangsung terus-menerus. Ketika sebagian besar sisi aktif enzim telah terisi, laju reaksi akan mendekati nilai maksimum.</p>

<h2>6. Respirasi Sel</h2>
<p>Respirasi sel adalah proses penguraian senyawa organik, terutama glukosa, untuk menghasilkan energi dalam bentuk ATP. ATP atau adenosin trifosfat merupakan molekul yang digunakan sel sebagai sumber energi langsung untuk berbagai aktivitas.</p>

<p>Respirasi sel memungkinkan energi kimia yang tersimpan dalam makanan dimanfaatkan untuk proses kehidupan, seperti transportasi aktif, sintesis molekul, kontraksi otot, dan pembelahan sel.</p>

<h3>Persamaan Umum Respirasi Aerob</h3>
<div class="lesson-visual">
<div class="visual-equation">C₆H₁₂O₆ + 6O₂ → 6CO₂ + 6H₂O + energi (ATP)</div>
<p>Persamaan tersebut menunjukkan bahwa glukosa dan oksigen digunakan dalam respirasi aerob, kemudian menghasilkan karbon dioksida, air, dan energi.</p>
</div>

<h2>7. Tahapan Respirasi Aerob</h2>
<p>Respirasi aerob berlangsung melalui beberapa tahap yang saling berhubungan. Pada sel eukariotik, tahapan-tahapan tersebut berlangsung di sitoplasma dan mitokondria.</p>

<h3>A. Glikolisis</h3>
<p>Glikolisis merupakan tahap awal respirasi yang berlangsung di sitoplasma. Pada tahap ini, satu molekul glukosa yang memiliki enam atom karbon dipecah menjadi dua molekul piruvat yang masing-masing memiliki tiga atom karbon.</p>

<p>Hasil bersih glikolisis untuk setiap satu molekul glukosa adalah:</p>
<ul>
<li>2 molekul piruvat.</li>
<li>2 ATP bersih.</li>
<li>2 NADH.</li>
</ul>

<p>Glikolisis tidak membutuhkan oksigen secara langsung sehingga dapat berlangsung baik ketika oksigen tersedia maupun ketika oksigen tidak tersedia.</p>

<h3>B. Oksidasi Piruvat</h3>
<p>Dalam kondisi respirasi aerob, piruvat memasuki mitokondria dan mengalami oksidasi. Setiap molekul piruvat diubah menjadi asetil-KoA. Proses ini menghasilkan karbon dioksida dan NADH.</p>

<p>Asetil-KoA kemudian memasuki siklus Krebs untuk diproses lebih lanjut.</p>

<h3>C. Siklus Krebs</h3>
<p>Siklus Krebs atau siklus asam sitrat berlangsung di matriks mitokondria. Asetil-KoA diuraikan melalui serangkaian reaksi yang menghasilkan karbon dioksida, ATP atau GTP, NADH, dan FADH₂.</p>

<p>NADH dan FADH₂ merupakan molekul pembawa elektron berenergi tinggi yang akan digunakan pada tahap transpor elektron.</p>

<h3>D. Rantai Transpor Elektron</h3>
<p>Rantai transpor elektron berlangsung pada membran dalam mitokondria. Elektron dari NADH dan FADH₂ dialirkan melalui sejumlah kompleks protein. Energi yang dilepaskan digunakan untuk memompa ion hidrogen sehingga terbentuk gradien elektrokimia.</p>

<p>Ion hidrogen kemudian mengalir kembali melalui enzim ATP sintase. Aliran tersebut membantu pembentukan ATP. Pada respirasi aerob, oksigen bertindak sebagai penerima elektron terakhir dan bergabung dengan ion hidrogen membentuk air.</p>

<table>
<thead>
<tr><th>Tahapan</th><th>Lokasi</th><th>Hasil Utama</th></tr>
</thead>
<tbody>
<tr><td>Glikolisis</td><td>Sitoplasma.</td><td>2 piruvat, 2 ATP bersih, dan 2 NADH per glukosa.</td></tr>
<tr><td>Oksidasi piruvat</td><td>Matriks mitokondria.</td><td>Asetil-KoA, CO₂, dan NADH.</td></tr>
<tr><td>Siklus Krebs</td><td>Matriks mitokondria.</td><td>CO₂, ATP/GTP, NADH, dan FADH₂.</td></tr>
<tr><td>Transpor elektron</td><td>Membran dalam mitokondria.</td><td>Menghasilkan sebagian besar ATP dan air.</td></tr>
</tbody>
</table>

<p>Jumlah ATP total pada respirasi aerob dapat berbeda bergantung pada jenis sel dan mekanisme pemindahan elektron dari sitoplasma menuju mitokondria. Pada sel eukariotik, perkiraan yang umum digunakan adalah sekitar 30–32 ATP per molekul glukosa.</p>

<h2>8. Respirasi Anaerob</h2>
<p>Respirasi anaerob dalam pembahasan metabolisme sekolah sering dikaitkan dengan fermentasi. Fermentasi merupakan proses memperoleh energi tanpa menggunakan oksigen sebagai penerima elektron terakhir pada rantai transpor elektron.</p>

<p>Energi yang dihasilkan melalui fermentasi lebih sedikit dibandingkan respirasi aerob. ATP yang diperoleh terutama berasal dari glikolisis, yaitu sebanyak dua ATP bersih untuk setiap molekul glukosa.</p>

<h3>A. Fermentasi Alkohol</h3>
<p>Fermentasi alkohol merupakan proses pengubahan piruvat menjadi etanol dan karbon dioksida. Proses ini dapat dilakukan oleh ragi, seperti Saccharomyces cerevisiae.</p>

<div class="lesson-visual">
<div class="visual-equation">C₆H₁₂O₆ → 2C₂H₅OH + 2CO₂ + energi</div>
<p>Glukosa diubah menjadi etanol, karbon dioksida, dan energi dalam jumlah terbatas.</p>
</div>

<p>Fermentasi alkohol dimanfaatkan dalam industri pangan. Pada pembuatan roti, karbon dioksida yang dihasilkan membantu adonan mengembang.</p>

<h3>B. Fermentasi Asam Laktat</h3>
<p>Fermentasi asam laktat merupakan proses pengubahan piruvat menjadi laktat. Proses ini berlangsung pada berbagai mikroorganisme dan juga dapat terjadi pada sel otot ketika kebutuhan energi meningkat dan pasokan oksigen tidak mencukupi kebutuhan saat itu.</p>

<div class="lesson-visual">
<div class="visual-equation">C₆H₁₂O₆ → 2C₃H₆O₃ + energi</div>
<p>Glukosa diubah menjadi asam laktat atau laktat dengan menghasilkan energi terbatas.</p>
</div>

<table>
<thead>
<tr><th>Perbedaan</th><th>Fermentasi Alkohol</th><th>Fermentasi Asam Laktat</th></tr>
</thead>
<tbody>
<tr><td>Produk utama</td><td>Etanol dan karbon dioksida.</td><td>Laktat.</td></tr>
<tr><td>Organisme atau sel</td><td>Ragi dan beberapa mikroorganisme.</td><td>Bakteri asam laktat dan sel otot dalam kondisi tertentu.</td></tr>
<tr><td>Contoh pemanfaatan</td><td>Pembuatan roti dan produk fermentasi.</td><td>Pembuatan yoghurt dan produk susu fermentasi.</td></tr>
</tbody>
</table>

<h2>9. Fotosintesis</h2>
<p>Fotosintesis adalah proses pembentukan senyawa organik dari karbon dioksida dan air dengan memanfaatkan energi cahaya. Pada tumbuhan, proses ini berlangsung di dalam kloroplas yang mengandung pigmen fotosintetik, terutama klorofil.</p>

<p>Fotosintesis memungkinkan tumbuhan menyimpan energi cahaya dalam bentuk energi kimia. Energi tersebut tersimpan dalam senyawa organik yang dapat dimanfaatkan oleh tumbuhan maupun organisme lain melalui rantai makanan.</p>

<h3>Persamaan Umum Fotosintesis</h3>
<div class="lesson-visual">
<div class="visual-equation">6CO₂ + 6H₂O + cahaya → C₆H₁₂O₆ + 6O₂</div>
<p>Karbon dioksida dan air digunakan untuk membentuk senyawa organik dengan bantuan energi cahaya, serta menghasilkan oksigen.</p>
</div>

<h2>10. Struktur Kloroplas</h2>
<p>Kloroplas merupakan organel tempat berlangsungnya fotosintesis pada tumbuhan dan alga tertentu. Kloroplas memiliki membran luar dan membran dalam yang membungkus bagian internalnya.</p>

<p>Bagian penting kloroplas meliputi:</p>
<ul>
<li><strong>Stroma:</strong> cairan di dalam kloroplas yang menjadi tempat berlangsungnya siklus Calvin.</li>
<li><strong>Tilakoid:</strong> kantong membran yang mengandung klorofil dan komponen penting reaksi terang.</li>
<li><strong>Granum:</strong> tumpukan tilakoid yang memperluas permukaan membran.</li>
<li><strong>Klorofil:</strong> pigmen yang menyerap energi cahaya untuk fotosintesis.</li>
</ul>

<h2>11. Tahapan Fotosintesis</h2>
<p>Fotosintesis berlangsung melalui dua kelompok proses utama, yaitu reaksi terang dan siklus Calvin. Kedua proses tersebut saling berhubungan karena produk dari reaksi terang digunakan dalam siklus Calvin.</p>

<h3>A. Reaksi Terang</h3>
<p>Reaksi terang berlangsung pada membran tilakoid kloroplas. Pada tahap ini, energi cahaya diserap oleh pigmen fotosintetik dan digunakan untuk menjalankan aliran elektron.</p>

<p>Air mengalami fotolisis atau pemecahan dengan bantuan energi cahaya. Proses ini menghasilkan elektron, ion hidrogen, dan oksigen. Elektron kemudian digunakan dalam rangkaian reaksi untuk menghasilkan ATP dan NADPH.</p>

<p>Hasil utama reaksi terang adalah:</p>
<ul>
<li>ATP sebagai sumber energi untuk proses berikutnya.</li>
<li>NADPH sebagai pembawa elektron berenergi tinggi.</li>
<li>Oksigen sebagai hasil dari pemecahan air.</li>
</ul>

<h3>B. Siklus Calvin</h3>
<p>Siklus Calvin berlangsung di stroma kloroplas. Tahap ini menggunakan ATP dan NADPH dari reaksi terang untuk mengolah karbon dioksida menjadi senyawa organik.</p>

<p>Siklus Calvin memiliki tiga tahap utama:</p>
<ol>
<li><strong>Fiksasi karbon:</strong> karbon dioksida diikat oleh RuBP dengan bantuan enzim Rubisco sehingga terbentuk senyawa berkarbon enam yang kemudian terurai menjadi molekul 3-PGA.</li>
<li><strong>Reduksi:</strong> 3-PGA menggunakan ATP dan NADPH untuk diubah menjadi G3P.</li>
<li><strong>Regenerasi:</strong> sebagian G3P digunakan untuk membentuk kembali RuBP agar siklus dapat berlangsung kembali.</li>
</ol>

<p>Sebagian G3P dapat digunakan sebagai bahan pembentuk glukosa dan senyawa organik lainnya.</p>

<table>
<thead>
<tr><th>Perbedaan</th><th>Reaksi Terang</th><th>Siklus Calvin</th></tr>
</thead>
<tbody>
<tr><td>Lokasi</td><td>Membran tilakoid.</td><td>Stroma.</td></tr>
<tr><td>Kebutuhan cahaya langsung</td><td>Membutuhkan energi cahaya secara langsung.</td><td>Tidak membutuhkan cahaya secara langsung.</td></tr>
<tr><td>Bahan utama</td><td>Air, cahaya, ADP, dan NADP⁺.</td><td>CO₂, ATP, dan NADPH.</td></tr>
<tr><td>Hasil atau peran</td><td>Menghasilkan ATP, NADPH, dan O₂.</td><td>Menghasilkan G3P sebagai bahan pembentuk senyawa organik.</td></tr>
</tbody>
</table>

<h2>12. Faktor yang Memengaruhi Fotosintesis</h2>
<p>Kecepatan fotosintesis dipengaruhi oleh faktor lingkungan dan kondisi internal tumbuhan. Apabila salah satu faktor berada dalam kondisi yang tidak sesuai, proses fotosintesis dapat berlangsung lebih lambat.</p>

<ul>
<li><strong>Intensitas cahaya:</strong> memengaruhi jumlah energi yang tersedia untuk reaksi terang. Peningkatan intensitas cahaya dapat meningkatkan laju fotosintesis hingga mencapai kondisi jenuh atau dibatasi faktor lain.</li>
<li><strong>Konsentrasi karbon dioksida:</strong> CO₂ merupakan bahan baku dalam siklus Calvin. Ketersediaan CO₂ dapat memengaruhi laju pembentukan senyawa organik.</li>
<li><strong>Ketersediaan air:</strong> air digunakan dalam reaksi terang. Kekurangan air juga dapat menyebabkan stomata menutup sehingga pemasukan CO₂ berkurang.</li>
<li><strong>Suhu:</strong> memengaruhi aktivitas enzim yang terlibat dalam fotosintesis. Suhu terlalu tinggi atau terlalu rendah dapat menurunkan efisiensi proses.</li>
<li><strong>Kandungan klorofil:</strong> memengaruhi kemampuan tumbuhan menyerap energi cahaya.</li>
</ul>

<h2>13. Perbedaan Respirasi dan Fotosintesis</h2>
<p>Respirasi dan fotosintesis merupakan dua proses metabolisme yang saling berhubungan, tetapi memiliki tujuan dan hasil yang berbeda.</p>

<table>
<thead>
<tr><th>Aspek</th><th>Respirasi Sel</th><th>Fotosintesis</th></tr>
</thead>
<tbody>
<tr><td>Fungsi</td><td>Menguraikan senyawa organik untuk memperoleh energi.</td><td>Menyusun senyawa organik dengan memanfaatkan energi cahaya.</td></tr>
<tr><td>Proses metabolisme</td><td>Katabolisme.</td><td>Anabolisme.</td></tr>
<tr><td>Bahan utama</td><td>Glukosa dan oksigen pada respirasi aerob.</td><td>Karbon dioksida, air, dan cahaya.</td></tr>
<tr><td>Hasil utama</td><td>Karbon dioksida, air, dan ATP.</td><td>Senyawa organik dan oksigen.</td></tr>
<tr><td>Lokasi utama</td><td>Sitoplasma dan mitokondria pada sel eukariotik.</td><td>Kloroplas pada tumbuhan.</td></tr>
</tbody>
</table>

<h2>14. Contoh Soal dan Pembahasan</h2>
<div class="lesson-example">
<strong>Soal 1:</strong>
<p>Organel yang menjadi tempat berlangsungnya fotosintesis pada sel tumbuhan adalah apa?</p>
<strong>Pembahasan:</strong>
<p>Kloroplas mengandung klorofil yang berfungsi menangkap energi cahaya. Energi tersebut digunakan untuk menjalankan reaksi fotosintesis.</p>
<p><strong>Jawaban: Kloroplas.</strong></p>


<strong>Soal 2:</strong>
<p>Dalam respirasi aerob, tahapan yang berlangsung di sitoplasma dan menghasilkan dua molekul piruvat adalah apa?</p>
<strong>Pembahasan:</strong>
<p>Glikolisis merupakan tahap awal respirasi sel yang berlangsung di sitoplasma. Satu molekul glukosa dipecah menjadi dua molekul piruvat, dengan hasil bersih dua ATP dan dua NADH.</p>
<p><strong>Jawaban: Glikolisis.</strong></p>


<strong>Soal 3:</strong>
<p>Suatu enzim bekerja paling baik pada suhu tertentu. Jika suhu dinaikkan terlalu tinggi, aktivitas enzim justru menurun. Mengapa hal tersebut dapat terjadi?</p>
<strong>Pembahasan:</strong>
<p>Suhu yang terlalu tinggi dapat mengubah struktur tiga dimensi enzim. Perubahan ini disebut denaturasi dan dapat menyebabkan sisi aktif tidak lagi sesuai dengan substrat.</p>
<p><strong>Jawaban: Karena enzim mengalami denaturasi akibat suhu yang terlalu tinggi.</strong></p>


<strong>Soal 4:</strong>
<p>Reaksi terang fotosintesis menghasilkan ATP dan NADPH. Kedua senyawa tersebut digunakan dalam proses apa?</p>
<strong>Pembahasan:</strong>
<p>ATP dan NADPH digunakan dalam siklus Calvin untuk membantu pengolahan karbon dioksida menjadi senyawa organik.</p>
<p><strong>Jawaban: Siklus Calvin.</strong></p>
</div>

<h2>15. Kesimpulan</h2>
<ul>
<li>Metabolisme merupakan seluruh reaksi kimia dalam sel yang terdiri atas anabolisme dan katabolisme.</li>
<li>Anabolisme menyusun molekul sederhana menjadi molekul kompleks dan membutuhkan energi, sedangkan katabolisme menguraikan molekul kompleks dan menghasilkan energi.</li>
<li>Enzim merupakan biokatalis yang mempercepat reaksi dengan menurunkan energi aktivasi.</li>
<li>Aktivitas enzim dipengaruhi oleh suhu, pH, konsentrasi substrat, konsentrasi enzim, inhibitor, dan aktivator.</li>
<li>Respirasi sel merupakan proses penguraian senyawa organik untuk menghasilkan ATP.</li>
<li>Respirasi aerob meliputi glikolisis, oksidasi piruvat, siklus Krebs, dan rantai transpor elektron.</li>
<li>Fermentasi alkohol menghasilkan etanol dan karbon dioksida, sedangkan fermentasi asam laktat menghasilkan laktat.</li>
<li>Fotosintesis merupakan proses pembentukan senyawa organik dengan memanfaatkan energi cahaya.</li>
<li>Reaksi terang berlangsung pada membran tilakoid dan menghasilkan ATP, NADPH, serta oksigen.</li>
<li>Siklus Calvin berlangsung di stroma dan menggunakan ATP serta NADPH untuk mengolah karbon dioksida menjadi senyawa organik.</li>
</ul>
HTML
            ],

            [
                'title' => 'Genetika dan Pewarisan Sifat',
                'content' => <<<'HTML'
<h2>1. Pengertian Genetika</h2>
<p>Genetika adalah cabang biologi yang mempelajari gen, variasi, dan pewarisan sifat dari induk kepada keturunannya. Melalui genetika, manusia dapat memahami mengapa keturunan memiliki kemiripan dengan orang tuanya sekaligus memiliki perbedaan tertentu.</p>

<p>Sifat makhluk hidup diwariskan melalui materi genetik yang terdapat dalam DNA. Informasi genetik tersebut berperan dalam menentukan berbagai karakteristik organisme, seperti warna mata, golongan darah, bentuk biji, dan karakteristik biologis lainnya.</p>

<p>Pewarisan sifat terjadi ketika materi genetik dari induk diteruskan kepada keturunannya melalui sel reproduksi. Kombinasi materi genetik dari kedua induk menghasilkan variasi sifat pada keturunan.</p>

<h2>2. DNA, Gen, dan Kromosom</h2>
<p>DNA, gen, dan kromosom merupakan komponen penting dalam sistem pewarisan sifat. Ketiganya saling berkaitan dalam menyimpan dan meneruskan informasi genetik.</p>

<table>
<thead>
<tr><th>Istilah</th><th>Pengertian</th><th>Peran</th></tr>
</thead>
<tbody>
<tr><td>DNA</td><td>Molekul yang menyimpan informasi genetik.</td><td>Menyimpan instruksi biologis untuk aktivitas dan perkembangan organisme.</td></tr>
<tr><td>Gen</td><td>Bagian DNA yang berperan dalam menentukan produk fungsional tertentu.</td><td>Mengatur pembentukan protein atau RNA fungsional.</td></tr>
<tr><td>Kromosom</td><td>Struktur yang tersusun atas DNA dan protein serta membawa informasi genetik.</td><td>Mengatur dan membawa materi genetik dalam sel.</td></tr>
<tr><td>Alel</td><td>Bentuk alternatif dari suatu gen pada lokus yang sama.</td><td>Menimbulkan variasi bentuk suatu sifat.</td></tr>
</tbody>
</table>

<h3>A. DNA</h3>
<p>DNA atau asam deoksiribonukleat merupakan molekul yang menyimpan informasi genetik pada sebagian besar organisme. DNA menjadi dasar pewarisan sifat karena informasi di dalamnya dapat disalin dan diteruskan ketika sel membelah maupun ketika organisme menghasilkan keturunan.</p>

<h3>B. Gen</h3>
<p>Gen merupakan bagian tertentu dari DNA yang mengandung informasi untuk menghasilkan produk fungsional, seperti protein atau RNA. Perbedaan variasi gen dapat berkontribusi terhadap perbedaan sifat antarindividu.</p>

<h3>C. Kromosom</h3>
<p>Kromosom merupakan struktur yang tersusun atas DNA dan protein. Pada sel eukariotik, kromosom berada di dalam nukleus. Kromosom membantu mengemas DNA agar dapat tersimpan dan didistribusikan secara teratur ketika sel membelah.</p>

<h3>D. Alel</h3>
<p>Alel merupakan variasi dari suatu gen yang menempati lokus atau posisi tertentu pada kromosom homolog. Contohnya, pada model pewarisan sifat sederhana, alel B dapat digunakan untuk melambangkan sifat biji bulat dan alel b untuk sifat biji keriput.</p>

<h2>3. Struktur DNA</h2>
<p>DNA memiliki struktur heliks ganda yang tersusun atas dua untai polinukleotida. Setiap nukleotida terdiri atas tiga komponen, yaitu gula deoksiribosa, gugus fosfat, dan basa nitrogen.</p>

<p>DNA memiliki empat jenis basa nitrogen, yaitu:</p>
<ul>
<li>Adenin (A).</li>
<li>Timin (T).</li>
<li>Guanin (G).</li>
<li>Sitosin (C).</li>
</ul>

<p>Pasangan basa nitrogen pada DNA memiliki aturan tertentu. Adenin berpasangan dengan timin, sedangkan guanin berpasangan dengan sitosin.</p>

<table>
<thead>
<tr><th>Basa Nitrogen</th><th>Pasangan</th></tr>
</thead>
<tbody>
<tr><td>Adenin (A)</td><td>Timin (T).</td></tr>
<tr><td>Timin (T)</td><td>Adenin (A).</td></tr>
<tr><td>Guanin (G)</td><td>Sitosin (C).</td></tr>
<tr><td>Sitosin (C)</td><td>Guanin (G).</td></tr>
</tbody>
</table>

<p>Urutan basa nitrogen pada DNA menyimpan informasi genetik. Informasi tersebut dapat digunakan oleh sel dalam proses ekspresi gen, termasuk pembentukan RNA dan protein.</p>

<h2>4. Istilah dalam Pewarisan Sifat</h2>
<p>Dalam mempelajari genetika, terdapat sejumlah istilah yang digunakan untuk menjelaskan susunan genetik dan sifat yang tampak pada organisme.</p>

<table>
<thead>
<tr><th>Istilah</th><th>Pengertian</th><th>Contoh</th></tr>
</thead>
<tbody>
<tr><td>Genotipe</td><td>Susunan genetik suatu individu.</td><td>BB, Bb, dan bb.</td></tr>
<tr><td>Fenotipe</td><td>Sifat yang dapat diamati sebagai hasil interaksi gen dan lingkungan.</td><td>Biji bulat atau keriput.</td></tr>
<tr><td>Dominan</td><td>Alel yang dapat menampilkan pengaruhnya pada kondisi heterozigot dalam pola dominansi penuh.</td><td>Alel B pada model persilangan sederhana.</td></tr>
<tr><td>Resesif</td><td>Alel yang pengaruhnya tertutupi oleh alel dominan pada kondisi heterozigot.</td><td>Alel b pada model persilangan sederhana.</td></tr>
<tr><td>Homozigot</td><td>Memiliki dua alel yang sama.</td><td>BB atau bb.</td></tr>
<tr><td>Heterozigot</td><td>Memiliki dua alel berbeda.</td><td>Bb.</td></tr>
<tr><td>Gamet</td><td>Sel reproduksi yang membawa satu alel dari setiap pasangan gen.</td><td>Gamet B atau b.</td></tr>
</tbody>
</table>

<p>Genotipe menunjukkan susunan genetik, sedangkan fenotipe merupakan karakteristik yang dapat diamati. Fenotipe tidak hanya dipengaruhi oleh gen, tetapi juga dapat dipengaruhi oleh lingkungan.</p>

<h2>5. Hukum Mendel I</h2>
<p>Gregor Johann Mendel merupakan ilmuwan yang dikenal melalui penelitiannya mengenai pewarisan sifat pada tanaman kacang ercis. Penelitiannya menjadi dasar pemahaman genetika klasik.</p>

<p>Hukum Mendel I atau hukum segregasi menyatakan bahwa pasangan alel akan berpisah ketika pembentukan gamet sehingga setiap gamet membawa satu alel dari setiap pasangan gen.</p>

<h3>Persilangan Monohibrid</h3>
<p>Persilangan monohibrid merupakan persilangan yang memperhatikan satu sifat beda. Contohnya adalah persilangan tanaman tinggi dengan tanaman pendek.</p>

<p>Misalkan:</p>
<ul>
<li>T = alel tinggi (dominan).</li>
<li>t = alel pendek (resesif).</li>
</ul>

<p>Jika tanaman tinggi heterozigot disilangkan dengan tanaman tinggi heterozigot, persilangannya adalah Tt × Tt.</p>

<div class="lesson-visual">
<div class="visual-title">Diagram Persilangan Monohibrid</div>
<p><strong>Induk:</strong> Tt × Tt</p>
<p><strong>Gamet:</strong> T dan t × T dan t</p>
<table>
<thead>
<tr><th>Gamet</th><th>T</th><th>t</th></tr>
</thead>
<tbody>
<tr><td>T</td><td>TT</td><td>Tt</td></tr>
<tr><td>t</td><td>Tt</td><td>tt</td></tr>
</tbody>
</table>
<p><strong>Rasio genotipe:</strong> 1 TT : 2 Tt : 1 tt.</p>
<p><strong>Rasio fenotipe:</strong> 3 tinggi : 1 pendek, jika T dominan penuh terhadap t.</p>
</div>

<p>Dari persilangan tersebut diperoleh empat kemungkinan kombinasi genotipe. Tiga kombinasi memiliki setidaknya satu alel dominan T sehingga menunjukkan fenotipe tinggi, sedangkan satu kombinasi tt menunjukkan fenotipe pendek.</p>

<h2>6. Hukum Mendel II</h2>
<p>Hukum Mendel II atau hukum asortasi bebas menyatakan bahwa pasangan alel dari gen yang berbeda dapat memisah secara bebas saat pembentukan gamet apabila gen-gen tersebut tidak terpaut dan memenuhi kondisi segregasi bebas.</p>

<p>Artinya, pewarisan satu sifat dapat berlangsung secara independen terhadap pewarisan sifat lainnya dalam kondisi yang sesuai. Hukum ini menjadi dasar dalam mempelajari persilangan yang melibatkan dua sifat atau lebih.</p>

<p>Asortasi bebas terjadi ketika gen berada pada kromosom yang berbeda atau berada cukup jauh pada kromosom yang sama sehingga perilaku pewarisannya dapat mendekati pola asortasi bebas.</p>

<h2>7. Persilangan Dihibrid</h2>
<p>Persilangan dihibrid merupakan persilangan yang mempelajari pewarisan dua sifat berbeda secara bersamaan. Contohnya adalah pewarisan bentuk dan warna biji pada tanaman.</p>

<p>Misalkan:</p>
<ul>
<li>A = sifat pertama dominan.</li>
<li>a = sifat pertama resesif.</li>
<li>B = sifat kedua dominan.</li>
<li>b = sifat kedua resesif.</li>
</ul>

<p>Persilangan AaBb × AaBb menghasilkan empat kemungkinan jenis gamet dari masing-masing induk, yaitu AB, Ab, aB, dan ab, apabila kedua gen mengalami asortasi bebas.</p>

<div class="lesson-example">
<strong>Contoh Persilangan Dihibrid:</strong>
<p>Persilangan AaBb × AaBb dengan dominansi penuh dan asortasi bebas menghasilkan rasio fenotipe klasik:</p>

<p><strong>9 : 3 : 3 : 1</strong></p>

<ul>
<li>9 memiliki kedua sifat dominan (A_B_).</li>
<li>3 memiliki sifat dominan pertama dan resesif kedua (A_bb).</li>
<li>3 memiliki sifat resesif pertama dan dominan kedua (aaB_).</li>
<li>1 memiliki kedua sifat resesif (aabb).</li>
</ul>

<p>Rasio tersebut diperoleh dari kombinasi kemungkinan genotipe kedua induk. Pola ini berlaku dengan asumsi kedua gen tidak terpaut, dominansi penuh, dan tidak terdapat pengaruh lain yang mengubah pola fenotipe.</p>
</div>

<h2>8. Penyimpangan Pola Mendel Sederhana</h2>
<p>Tidak semua sifat diwariskan melalui pola dominansi penuh yang sederhana. Dalam genetika terdapat beberapa pola pewarisan yang menyebabkan hasil persilangan berbeda dari rasio klasik Mendel.</p>

<h3>A. Dominansi Tidak Sempurna</h3>
<p>Dominansi tidak sempurna atau incomplete dominance terjadi ketika alel dominan tidak sepenuhnya menutupi pengaruh alel lainnya. Akibatnya, individu heterozigot menunjukkan fenotipe perantara antara kedua homozigot.</p>
<p>Contohnya adalah persilangan bunga merah dengan bunga putih yang menghasilkan bunga merah muda pada keturunan heterozigot.</p>

<h3>B. Kodominansi</h3>
<p>Kodominansi terjadi ketika kedua alel diekspresikan secara bersamaan pada individu heterozigot. Kedua alel tidak saling menutupi sehingga keduanya dapat diamati pada fenotipe.</p>
<p>Contohnya adalah golongan darah AB pada manusia yang memiliki antigen A dan antigen B sekaligus.</p>

<h3>C. Alel Ganda</h3>
<p>Alel ganda merupakan keadaan ketika suatu gen memiliki lebih dari dua variasi alel dalam populasi. Setiap individu diploid tetap memiliki dua alel untuk gen tersebut, tetapi variasi alel dalam populasi dapat berjumlah lebih dari dua.</p>
<p>Contohnya adalah sistem golongan darah ABO yang memiliki alel Iᴬ, Iᴮ, dan i.</p>

<h3>D. Epistasis</h3>
<p>Epistasis merupakan interaksi ketika suatu gen memengaruhi atau menutupi ekspresi gen lain yang berada pada lokus berbeda. Interaksi tersebut dapat menghasilkan rasio fenotipe yang berbeda dari pola persilangan Mendel sederhana.</p>

<h3>E. Pautan Gen</h3>
<p>Pautan gen atau linkage terjadi ketika dua gen berada pada kromosom yang sama dan cenderung diwariskan bersama. Semakin dekat posisi kedua gen, semakin kecil kemungkinan terjadinya pemisahan akibat pindah silang.</p>

<table>
<thead>
<tr><th>Pola Pewarisan</th><th>Karakteristik</th></tr>
</thead>
<tbody>
<tr><td>Dominansi tidak sempurna</td><td>Heterozigot menunjukkan fenotipe perantara.</td></tr>
<tr><td>Kodominansi</td><td>Kedua alel diekspresikan secara bersamaan.</td></tr>
<tr><td>Alel ganda</td><td>Suatu gen memiliki lebih dari dua variasi alel dalam populasi.</td></tr>
<tr><td>Epistasis</td><td>Suatu gen memengaruhi ekspresi gen lain.</td></tr>
<tr><td>Pautan gen</td><td>Gen pada kromosom yang sama cenderung diwariskan bersama.</td></tr>
</tbody>
</table>

<h2>9. Pewarisan Golongan Darah ABO</h2>
<p>Golongan darah ABO merupakan salah satu contoh pewarisan sifat pada manusia yang melibatkan alel ganda dan kodominansi. Sistem ini ditentukan oleh tiga alel, yaitu Iᴬ, Iᴮ, dan i.</p>

<p>Alel Iᴬ menghasilkan antigen A pada permukaan sel darah merah, sedangkan alel Iᴮ menghasilkan antigen B. Alel i tidak menghasilkan antigen A maupun B.</p>

<table>
<thead>
<tr><th>Golongan Darah</th><th>Genotipe</th><th>Antigen</th></tr>
</thead>
<tbody>
<tr><td>A</td><td>IᴬIᴬ atau Iᴬi.</td><td>A.</td></tr>
<tr><td>B</td><td>IᴮIᴮ atau Iᴮi.</td><td>B.</td></tr>
<tr><td>AB</td><td>IᴬIᴮ.</td><td>A dan B.</td></tr>
<tr><td>O</td><td>ii.</td><td>Tidak memiliki antigen A dan B.</td></tr>
</tbody>
</table>

<p>Alel Iᴬ dan Iᴮ bersifat kodominan terhadap satu sama lain, sedangkan keduanya dominan terhadap alel i. Oleh karena itu, individu dengan genotipe IᴬIᴮ memiliki golongan darah AB.</p>

<h3>Contoh Persilangan Golongan Darah</h3>
<p>Misalkan seorang ayah memiliki genotipe Iᴬi dan seorang ibu memiliki genotipe Iᴮi. Kemungkinan keturunannya dapat dihitung sebagai berikut:</p>

<div class="lesson-visual">
<div class="visual-title">Persilangan Golongan Darah</div>
<p><strong>Induk:</strong> Iᴬi × Iᴮi</p>
<table>
<thead>
<tr><th>Gamet</th><th>Iᴮ</th><th>i</th></tr>
</thead>
<tbody>
<tr><td>Iᴬ</td><td>IᴬIᴮ (AB)</td><td>Iᴬi (A)</td></tr>
<tr><td>i</td><td>Iᴮi (B)</td><td>ii (O)</td></tr>
</tbody>
</table>
<p>Hasil kemungkinan golongan darah keturunan adalah A, B, AB, dan O dengan peluang masing-masing 25% pada persilangan sederhana ini.</p>
</div>

<p>Perhitungan tersebut menunjukkan bahwa dua orang tua dengan golongan darah A dan B dapat memiliki anak dengan golongan darah O apabila keduanya membawa alel i.</p>

<h2>10. Pewarisan Sifat Terpaut Kromosom Seks</h2>
<p>Beberapa sifat diwariskan melalui gen yang terletak pada kromosom seks. Pada manusia, kromosom seks umumnya terdiri atas XX pada perempuan dan XY pada laki-laki.</p>

<p>Gen yang terletak pada kromosom X dapat menunjukkan pola pewarisan terpaut X. Salah satu contoh yang sering dipelajari adalah buta warna merah-hijau dan hemofilia yang umumnya diwariskan melalui pola resesif terpaut X.</p>

<h3>A. Buta Warna</h3>
<p>Buta warna merah-hijau merupakan kondisi ketika seseorang mengalami kesulitan membedakan warna tertentu, terutama warna merah dan hijau. Kondisi ini umumnya berkaitan dengan perubahan gen yang berperan dalam pembentukan pigmen penglihatan pada kromosom X.</p>

<h3>B. Hemofilia</h3>
<p>Hemofilia merupakan kelainan pembekuan darah yang dapat terjadi akibat kekurangan faktor pembekuan tertentu. Beberapa bentuk hemofilia diwariskan melalui kromosom X dengan pola resesif.</p>

<p>Pada pola resesif terpaut X, laki-laki lebih mudah menunjukkan sifat tersebut karena hanya memiliki satu kromosom X. Perempuan memiliki dua kromosom X sehingga satu alel normal dapat menutupi pengaruh alel resesif pada kondisi pembawa sifat.</p>

<h2>11. Mutasi Genetik</h2>
<p>Mutasi adalah perubahan pada materi genetik, baik berupa perubahan urutan basa DNA maupun perubahan struktur atau jumlah kromosom. Mutasi dapat terjadi secara spontan ketika proses replikasi DNA maupun akibat paparan zat atau faktor lingkungan yang disebut mutagen.</p>

<p>Mutasi dapat memengaruhi fungsi gen dan karakteristik organisme. Dampaknya dapat bersifat netral, merugikan, atau dalam kondisi tertentu memberikan keuntungan bagi organisme.</p>

<h3>Jenis Mutasi Berdasarkan Perubahan Urutan DNA</h3>
<ul>
<li><strong>Substitusi:</strong> penggantian satu basa nitrogen dengan basa nitrogen lainnya.</li>
<li><strong>Insersi:</strong> penambahan satu atau lebih basa nitrogen ke dalam urutan DNA.</li>
<li><strong>Delesi:</strong> hilangnya satu atau lebih basa nitrogen dari urutan DNA.</li>
</ul>

<h3>Mutasi Berdasarkan Dampaknya</h3>
<ul>
<li><strong>Mutasi netral:</strong> perubahan genetik yang tidak memberikan pengaruh berarti terhadap fungsi organisme.</li>
<li><strong>Mutasi merugikan:</strong> perubahan yang dapat mengganggu fungsi protein, sel, atau organisme.</li>
<li><strong>Mutasi menguntungkan:</strong> perubahan yang dalam kondisi lingkungan tertentu dapat memberikan keunggulan bagi organisme.</li>
</ul>

<p>Mutasi pada sel tubuh atau sel somatik umumnya tidak diwariskan kepada keturunan melalui reproduksi seksual. Sebaliknya, mutasi pada sel kelamin atau sel yang membentuk gamet dapat diwariskan kepada generasi berikutnya.</p>

<h2>12. Hubungan Genetika dengan Kehidupan</h2>
<p>Ilmu genetika memiliki banyak penerapan dalam kehidupan sehari-hari, penelitian, kesehatan, pertanian, dan teknologi. Pemahaman mengenai pewarisan sifat membantu manusia mengenali variasi organisme dan mengembangkan berbagai metode untuk meningkatkan kualitas kehidupan.</p>

<ul>
<li><strong>Bidang kesehatan:</strong> membantu memahami penyakit genetik, pola pewarisan penyakit, serta pemeriksaan genetik.</li>
<li><strong>Bidang pertanian:</strong> digunakan dalam pemuliaan tanaman untuk memperoleh varietas yang memiliki sifat unggul.</li>
<li><strong>Bidang peternakan:</strong> membantu memilih induk dengan karakteristik yang diharapkan, seperti pertumbuhan dan produktivitas.</li>
<li><strong>Bidang forensik:</strong> analisis DNA dapat digunakan untuk membantu identifikasi individu.</li>
<li><strong>Bioteknologi:</strong> informasi genetik dimanfaatkan dalam penelitian dan pengembangan organisme dengan karakteristik tertentu.</li>
</ul>

<h2>13. Contoh Soal dan Pembahasan</h2>
<div class="lesson-example">
<strong>Soal 1:</strong>
<p>Tanaman berbiji bulat heterozigot (Bb) disilangkan dengan tanaman berbiji bulat heterozigot (Bb). Jika B dominan terhadap b, tentukan rasio genotipe dan fenotipenya!</p>

<strong>Pembahasan:</strong>
<p>Diketahui:</p>
<ul>
<li>Induk pertama = Bb.</li>
<li>Induk kedua = Bb.</li>
<li>B = bulat (dominan).</li>
<li>b = keriput (resesif).</li>
</ul>

<p>Persilangan: Bb × Bb.</p>
<table>
<thead>
<tr><th>Gamet</th><th>B</th><th>b</th></tr>
</thead>
<tbody>
<tr><td>B</td><td>BB</td><td>Bb</td></tr>
<tr><td>b</td><td>Bb</td><td>bb</td></tr>
</tbody>
</table>
<p>Hasil kombinasi genotipe adalah BB, Bb, Bb, dan bb.</p>
<p>Rasio genotipe = 1 BB : 2 Bb : 1 bb.</p>
<p>Rasio fenotipe = 3 bulat : 1 keriput.</p>
<p><strong>Jawaban: Rasio genotipe 1 : 2 : 1 dan rasio fenotipe 3 : 1.</strong></p>


<strong>Soal 2:</strong>
<p>Jika seorang ayah memiliki golongan darah AB dan seorang ibu memiliki golongan darah O, golongan darah apa saja yang mungkin dimiliki anak mereka?</p>

<strong>Pembahasan:</strong>
<p>Genotipe ayah adalah IᴬIᴮ, sedangkan genotipe ibu adalah ii.</p>
<p>Ayah menghasilkan gamet Iᴬ dan Iᴮ, sedangkan ibu hanya menghasilkan gamet i.</p>
<p>Kemungkinan keturunannya adalah Iᴬi (golongan darah A) dan Iᴮi (golongan darah B).</p>
<p><strong>Jawaban: Golongan darah A atau B.</strong></p>


<strong>Soal 3:</strong>
<p>Perubahan satu basa nitrogen pada urutan DNA yang digantikan oleh basa nitrogen lainnya disebut apa?</p>

<strong>Pembahasan:</strong>
<p>Substitusi merupakan jenis mutasi gen yang terjadi ketika satu basa nitrogen digantikan oleh basa nitrogen lainnya.</p>
<p><strong>Jawaban: Substitusi.</strong></p>


<strong>Soal 4:</strong>
<p>Apabila suatu individu memiliki genotipe Aa, istilah yang tepat untuk keadaan tersebut adalah apa?</p>

<strong>Pembahasan:</strong>
<p>Individu dengan dua alel yang berbeda disebut heterozigot. Pada contoh ini, individu memiliki alel A dan a.</p>
<p><strong>Jawaban: Heterozigot.</strong></p>
</div>

<h2>14. Kesimpulan</h2>
<ul>
<li>Genetika merupakan cabang biologi yang mempelajari gen, variasi, dan pewarisan sifat dari induk kepada keturunannya.</li>
<li>DNA menyimpan informasi genetik, gen merupakan bagian DNA yang memiliki fungsi tertentu, dan kromosom merupakan struktur pembawa materi genetik.</li>
<li>Genotipe menunjukkan susunan genetik, sedangkan fenotipe merupakan sifat yang dapat diamati sebagai hasil interaksi gen dan lingkungan.</li>
<li>Hukum Mendel I menjelaskan pemisahan pasangan alel ketika pembentukan gamet.</li>
<li>Hukum Mendel II menjelaskan asortasi bebas pasangan alel dari gen berbeda apabila memenuhi kondisi pewarisan bebas.</li>
<li>Persilangan monohibrid dengan dominansi penuh dapat menghasilkan rasio fenotipe 3 : 1 pada persilangan heterozigot.</li>
<li>Persilangan dihibrid dengan dominansi penuh dan asortasi bebas dapat menghasilkan rasio fenotipe 9 : 3 : 3 : 1.</li>
<li>Pewarisan sifat juga dapat berlangsung melalui dominansi tidak sempurna, kodominansi, alel ganda, epistasis, dan pautan gen.</li>
<li>Golongan darah ABO diwariskan melalui alel Iᴬ, Iᴮ, dan i, dengan Iᴬ dan Iᴮ bersifat kodominan.</li>
<li>Beberapa sifat seperti buta warna merah-hijau dan hemofilia dapat diwariskan melalui pola resesif terpaut kromosom X.</li>
<li>Mutasi merupakan perubahan materi genetik yang dapat bersifat netral, merugikan, atau menguntungkan.</li>
<li>Genetika diterapkan dalam bidang kesehatan, pertanian, peternakan, forensik, dan bioteknologi.</li>
</ul>
HTML
            ],

        ];

        DB::transaction(function () use ($subject, $materials) {
            foreach ($materials as $material) {
                $content = $material['content'];

                // Tabel materi memenuhi lebar kontainer; tabel visual dipusatkan.
$divStack = [];

$content = preg_replace_callback(
    '/<div\b[^>]*>|<\/div\s*>|<table\b[^>]*>/i',
    function ($matches) use (&$divStack) {
        $tag = $matches[0];

        if (preg_match('/^<div\b/i', $tag)) {
            $isVisual = preg_match(
                '/class\s*=\s*["\'][^"\']*\blesson-visual\b/i',
                $tag
            );

            $divStack[] = (bool) $isVisual;
            return $tag;
        }

        if (preg_match('/^<\/div/i', $tag)) {
            array_pop($divStack);
            return $tag;
        }

        $insideVisual = in_array(true, $divStack, true);

        if ($insideVisual) {
            $style = 'display:table; width:auto; min-width:320px; max-width:100%; margin:20px auto !important; float:none; border-collapse:collapse; table-layout:auto;';
        } else {
            $style = 'width:100%; max-width:100%; margin:20px 0; border-collapse:collapse; table-layout:auto;';
        }

        return preg_replace(
            '/>$/',
            ' style="' . $style . '">',
            $tag
        );
    },
    $content
);

// Tampilan kepala tabel.
$content = preg_replace(
    '/<thead\b[^>]*>/i',
    '<thead style="background:#193f5b; color:#ffffff;">',
    $content
);

// Tampilan header kolom.
$content = preg_replace(
    '/<th\b[^>]*>/i',
    '<th style="padding:12px 15px; border:1px solid #cbd5e1; background:#193f5b; color:#ffffff; text-align:left; vertical-align:middle; white-space:normal;">',
    $content
);

// Tampilan isi tabel.
$content = preg_replace(
    '/<td\b[^>]*>/i',
    '<td style="padding:12px 15px; border:1px solid #cbd5e1; color:#334155; text-align:left; vertical-align:top; line-height:1.6; white-space:normal; overflow-wrap:break-word;">',
    $content
);
                Material::updateOrCreate(
                    [
                        'subject_id' => $subject->id,
                        'grade' => '12',
                        'title' => $material['title'],
                    ],
                    [
                        'content' => $content,
                    ]
                );
            }
        });

        $this->command->info('Berhasil memperbarui 3 materi Biologi Kelas 12.');
    }
}