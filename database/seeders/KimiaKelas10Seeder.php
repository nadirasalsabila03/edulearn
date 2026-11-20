<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Material;
use Illuminate\Support\Facades\DB;

class KimiaKelas10Seeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Kimia')->firstOrFail();

        $materials = [

            // MATERI 1
            [
                'title' => 'Struktur Atom',
                'content' => <<<'HTML'
<h2>1. Pengertian Atom</h2>
<p>Atom adalah partikel terkecil dari suatu unsur yang masih memiliki sifat kimia unsur tersebut. Semua benda yang ada di sekitar kita, seperti air, udara, tanah, tumbuhan, dan tubuh manusia, tersusun atas atom. Atom dapat bergabung dengan atom lain untuk membentuk molekul atau senyawa.</p>

<p>Meskipun ukurannya sangat kecil dan tidak dapat diamati secara langsung menggunakan mata, atom memiliki struktur internal yang terdiri atas inti atom dan elektron yang berada di sekitar inti. Inti atom merupakan bagian pusat atom yang mengandung hampir seluruh massa atom.</p>

<p>Dalam ilmu kimia, pemahaman mengenai struktur atom sangat penting karena sifat suatu unsur ditentukan oleh susunan partikel penyusun atomnya, terutama jumlah proton dan elektron. Perbedaan jumlah proton menyebabkan suatu atom menjadi unsur yang berbeda.</p>

<h2>2. Partikel Penyusun Atom</h2>
<p>Atom tersusun atas tiga partikel utama, yaitu proton, neutron, dan elektron. Ketiga partikel tersebut memiliki muatan listrik, massa, serta lokasi yang berbeda di dalam atom.</p>

<table>
    <thead>
        <tr>
            <th>Partikel</th>
            <th>Muatan</th>
            <th>Lokasi</th>
            <th>Massa Relatif</th>
        </tr>
    </thead>
    <tbody>
        <tr><td>Proton</td><td>+1</td><td>Inti atom</td><td>1 sma</td></tr>
        <tr><td>Neutron</td><td>0</td><td>Inti atom</td><td>1 sma</td></tr>
        <tr><td>Elektron</td><td>-1</td><td>Di sekitar inti</td><td>Sangat kecil</td></tr>
    </tbody>
</table>

<h3>A. Proton</h3>
<p>Proton merupakan partikel bermuatan positif yang terdapat di dalam inti atom. Jumlah proton menentukan identitas suatu unsur. Sebagai contoh, seluruh atom hidrogen memiliki satu proton, sedangkan seluruh atom karbon memiliki enam proton.</p>

<h3>B. Neutron</h3>
<p>Neutron merupakan partikel yang tidak memiliki muatan listrik atau bersifat netral. Neutron berada bersama proton di dalam inti atom. Keberadaan neutron membantu menjaga kestabilan inti atom melalui interaksi di dalam inti.</p>

<h3>C. Elektron</h3>
<p>Elektron merupakan partikel bermuatan negatif yang berada di sekitar inti atom. Elektron memiliki massa jauh lebih kecil dibandingkan proton dan neutron. Elektron berperan penting dalam pembentukan ikatan kimia dan menentukan bagaimana suatu unsur bereaksi dengan unsur lainnya.</p>

<h2>3. Nomor Atom dan Nomor Massa</h2>
<p>Setiap atom memiliki nomor atom dan nomor massa. Kedua besaran ini digunakan untuk menunjukkan jumlah partikel yang terdapat dalam suatu atom.</p>

<p>Nomor atom adalah jumlah proton yang terdapat di dalam inti atom. Pada atom netral, jumlah proton sama dengan jumlah elektron sehingga muatan positif dan negatif saling menyeimbangkan.</p>

<p>Nomor massa adalah jumlah seluruh proton dan neutron yang terdapat di dalam inti atom. Elektron tidak dimasukkan dalam perhitungan nomor massa karena massanya sangat kecil dibandingkan proton dan neutron.</p>

<div class="lesson-visual">
    <div class="visual-title">Notasi Atom</div>
    <div class="visual-equation">ᴬZX</div>
    <ul>
        <li>X = lambang unsur</li>
        <li>A = nomor massa</li>
        <li>Z = nomor atom</li>
    </ul>
    <div class="visual-equation">Nomor Massa = Proton + Neutron</div>
    <div class="visual-equation">Neutron = A - Z</div>
</div>

<p>Dengan mengetahui nomor atom dan nomor massa, jumlah proton, elektron, dan neutron dapat ditentukan. Informasi tersebut membantu dalam memahami susunan atom dan membedakan isotop suatu unsur.</p>

<div class="lesson-example">
    <strong>Contoh:</strong>
    <p>Suatu atom memiliki nomor atom 11 dan nomor massa 23. Tentukan jumlah proton, elektron, dan neutronnya jika atom tersebut netral.</p>
    <strong>Penyelesaian:</strong>
    <ul>
        <li>Jumlah proton = nomor atom = 11.</li>
        <li>Jumlah elektron = jumlah proton = 11.</li>
        <li>Jumlah neutron = nomor massa - nomor atom.</li>
        <li>Jumlah neutron = 23 - 11 = 12.</li>
    </ul>
    <p><strong>Jawaban:</strong> Atom tersebut memiliki 11 proton, 11 elektron, dan 12 neutron.</p>
</div>

<h2>4. Perkembangan Model Atom</h2>
<p>Model atom mengalami perkembangan seiring dengan kemajuan penelitian dan eksperimen para ilmuwan. Setiap model atom memberikan penjelasan yang lebih baik mengenai susunan dan perilaku partikel penyusun atom.</p>

<table>
    <thead>
        <tr><th>Tokoh</th><th>Model Atom</th><th>Penjelasan</th></tr>
    </thead>
    <tbody>
        <tr>
            <td>John Dalton</td>
            <td>Bola pejal</td>
            <td>Atom dianggap sebagai bola pejal yang tidak dapat dibagi lagi.</td>
        </tr>
        <tr>
            <td>J.J. Thomson</td>
            <td>Roti kismis</td>
            <td>Atom berupa bola bermuatan positif dengan elektron tersebar di dalamnya.</td>
        </tr>
        <tr>
            <td>Ernest Rutherford</td>
            <td>Model inti atom</td>
            <td>Atom memiliki inti kecil bermuatan positif dan sebagian besar volumenya berupa ruang kosong.</td>
        </tr>
        <tr>
            <td>Niels Bohr</td>
            <td>Model kulit atom</td>
            <td>Elektron bergerak pada tingkat energi atau kulit tertentu.</td>
        </tr>
        <tr>
            <td>Model Mekanika Kuantum</td>
            <td>Model orbital</td>
            <td>Elektron dijelaskan melalui orbital, yaitu daerah kemungkinan ditemukannya elektron.</td>
        </tr>
    </tbody>
</table>

<h3>A. Model Atom Dalton</h3>
<p>John Dalton menyatakan bahwa materi tersusun atas partikel sangat kecil yang disebut atom. Menurut model ini, atom suatu unsur memiliki sifat yang sama dengan atom lain dari unsur tersebut, sedangkan atom unsur berbeda memiliki sifat berbeda.</p>

<h3>B. Model Atom Thomson</h3>
<p>J.J. Thomson mengembangkan model atom setelah menemukan elektron. Ia menggambarkan atom sebagai bola bermuatan positif yang di dalamnya terdapat elektron bermuatan negatif. Model ini dikenal sebagai model roti kismis karena elektron digambarkan tersebar seperti kismis di dalam roti.</p>

<h3>C. Model Atom Rutherford</h3>
<p>Ernest Rutherford melakukan percobaan hamburan partikel alfa pada lempeng emas. Hasil percobaannya menunjukkan bahwa sebagian besar partikel dapat melewati lempeng emas, sedangkan sebagian kecil dibelokkan. Dari hasil tersebut disimpulkan bahwa atom memiliki inti yang sangat kecil, padat, dan bermuatan positif.</p>

<h3>D. Model Atom Bohr</h3>
<p>Niels Bohr menjelaskan bahwa elektron berada pada lintasan atau tingkat energi tertentu. Elektron dapat berpindah dari satu tingkat energi ke tingkat energi lainnya dengan menyerap atau melepaskan energi.</p>

<h3>E. Model Atom Mekanika Kuantum</h3>
<p>Model mekanika kuantum menjelaskan bahwa posisi elektron tidak dapat ditentukan secara pasti seperti lintasan planet. Elektron dijelaskan melalui daerah kebolehjadian yang disebut orbital. Model ini menjadi dasar pemahaman struktur atom modern.</p>

<h2>5. Konfigurasi Elektron</h2>
<p>Konfigurasi elektron adalah susunan elektron dalam kulit atau tingkat energi atom. Elektron menempati tingkat energi tertentu dengan aturan pengisian yang berlaku. Dalam model kulit atom yang sederhana, kulit elektron diberi lambang K, L, M, N, dan seterusnya.</p>

<table>
    <thead>
        <tr><th>Kulit</th><th>Nomor Kulit</th><th>Kapasitas Maksimum</th></tr>
    </thead>
    <tbody>
        <tr><td>K</td><td>1</td><td>2 elektron</td></tr>
        <tr><td>L</td><td>2</td><td>8 elektron</td></tr>
        <tr><td>M</td><td>3</td><td>18 elektron</td></tr>
        <tr><td>N</td><td>4</td><td>32 elektron</td></tr>
    </tbody>
</table>

<p>Kapasitas maksimum kulit elektron dapat dihitung menggunakan rumus 2n², dengan n merupakan nomor kulit. Rumus tersebut menunjukkan kapasitas maksimum elektron pada suatu kulit dalam model kulit atom.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus Kapasitas Kulit Elektron</div>
    <div class="visual-equation">Jumlah maksimum elektron = 2n²</div>
    <p>n merupakan nomor kulit atom.</p>
</div>

<div class="lesson-example">
    <strong>Contoh:</strong>
    <p>Tentukan kapasitas maksimum elektron pada kulit ketiga!</p>
    <strong>Penyelesaian:</strong>
    <p>Diketahui n = 3.</p>
    <p>Jumlah maksimum elektron = 2n²</p>
    <p>= 2 × 3²</p>
    <p>= 2 × 9</p>
    <p><strong>= 18 elektron.</strong></p>
</div>

<h2>6. Elektron Valensi</h2>
<p>Elektron valensi adalah elektron yang berada pada kulit terluar suatu atom. Elektron ini memiliki peran penting dalam menentukan sifat kimia suatu unsur karena terlibat dalam pembentukan ikatan kimia.</p>

<p>Unsur yang memiliki jumlah elektron valensi sama umumnya berada dalam golongan yang sama pada tabel periodik, khususnya pada unsur golongan utama. Jumlah elektron valensi juga dapat membantu memperkirakan kecenderungan atom untuk melepaskan, menerima, atau menggunakan elektron bersama.</p>

<div class="lesson-example">
    <strong>Contoh:</strong>
    <p>Atom natrium (Na) memiliki nomor atom 11. Susunan elektronnya adalah 2, 8, 1.</p>
    <p>Kulit terluar atom natrium adalah kulit ketiga yang berisi satu elektron.</p>
    <p><strong>Jadi, natrium memiliki satu elektron valensi.</strong></p>
</div>

<h2>7. Isotop, Isobar, dan Isoton</h2>
<p>Atom dari unsur yang sama atau berbeda dapat memiliki hubungan berdasarkan jumlah proton, neutron, dan nomor massanya. Hubungan tersebut dikenal sebagai isotop, isobar, dan isoton.</p>

<h3>A. Isotop</h3>
<p>Isotop adalah atom-atom dari unsur yang sama yang memiliki nomor atom sama, tetapi nomor massa berbeda. Perbedaan nomor massa terjadi karena jumlah neutronnya berbeda.</p>
<p>Contohnya adalah karbon-12 dan karbon-14. Keduanya merupakan atom karbon yang memiliki enam proton, tetapi jumlah neutronnya berbeda.</p>

<h3>B. Isobar</h3>
<p>Isobar adalah atom-atom dari unsur berbeda yang memiliki nomor massa sama, tetapi nomor atom berbeda. Dengan demikian, jumlah proton pada kedua atom tersebut tidak sama.</p>

<h3>C. Isoton</h3>
<p>Isoton adalah atom-atom dari unsur berbeda yang memiliki jumlah neutron sama. Nomor atom dan nomor massanya dapat berbeda, tetapi jumlah neutronnya tetap sama.</p>

<table>
    <thead>
        <tr><th>Istilah</th><th>Kesamaan</th><th>Perbedaan</th></tr>
    </thead>
    <tbody>
        <tr><td>Isotop</td><td>Nomor atom</td><td>Nomor massa</td></tr>
        <tr><td>Isobar</td><td>Nomor massa</td><td>Nomor atom</td></tr>
        <tr><td>Isoton</td><td>Jumlah neutron</td><td>Nomor atom dan nomor massa</td></tr>
    </tbody>
</table>

<h2>8. Contoh Soal dan Pembahasan</h2>
<div class="lesson-example">
    <strong>Soal 1:</strong>
    <p>Suatu atom memiliki nomor atom 17 dan nomor massa 35. Tentukan jumlah proton, elektron, dan neutron jika atom tersebut netral!</p>
    <strong>Penyelesaian:</strong>
    <ul>
        <li>Proton = nomor atom = 17.</li>
        <li>Elektron = proton = 17.</li>
        <li>Neutron = nomor massa - nomor atom.</li>
        <li>Neutron = 35 - 17 = 18.</li>
    </ul>
    <p><strong>Jawaban: 17 proton, 17 elektron, dan 18 neutron.</strong></p>
</div>

<div class="lesson-example">
    <strong>Soal 2:</strong>
    <p>Sebuah atom memiliki nomor atom 12. Tentukan konfigurasi elektron dan jumlah elektron valensinya!</p>
    <strong>Penyelesaian:</strong>
    <p>Jumlah elektron atom netral sama dengan nomor atom, yaitu 12.</p>
    <p>Pengisian kulit elektron: K = 2, L = 8, dan M = 2.</p>
    <p>Konfigurasi elektron = 2, 8, 2.</p>
    <p><strong>Jawaban: Elektron valensinya berjumlah 2.</strong></p>
</div>

<h2>9. Kesimpulan</h2>
<ul>
    <li>Atom merupakan partikel penyusun materi yang terdiri atas inti atom dan elektron.</li>
    <li>Inti atom tersusun atas proton bermuatan positif dan neutron yang bersifat netral.</li>
    <li>Elektron bermuatan negatif dan berada di sekitar inti atom.</li>
    <li>Nomor atom menunjukkan jumlah proton, sedangkan nomor massa merupakan jumlah proton dan neutron.</li>
    <li>Perkembangan model atom meliputi model Dalton, Thomson, Rutherford, Bohr, dan mekanika kuantum.</li>
    <li>Konfigurasi elektron menunjukkan susunan elektron dalam kulit atau tingkat energi atom.</li>
    <li>Elektron valensi merupakan elektron pada kulit terluar yang berperan dalam pembentukan ikatan kimia.</li>
    <li>Isotop memiliki nomor atom sama, isobar memiliki nomor massa sama, dan isoton memiliki jumlah neutron sama.</li>
</ul>
HTML
            ],

            // MATERI 2
            [
                'title' => 'Sistem Periodik Unsur',
                'content' => <<<'HTML'
<h2>1. Pengertian Sistem Periodik Unsur</h2>
<p>Sistem periodik unsur adalah susunan unsur-unsur kimia berdasarkan kenaikan nomor atom dan kemiripan sifat-sifatnya. Unsur-unsur disusun dalam bentuk tabel agar hubungan antara struktur atom dan sifat kimia dapat dipelajari dengan lebih mudah.</p>

<p>Tabel periodik modern memuat berbagai informasi penting, seperti lambang unsur, nomor atom, massa atom relatif, golongan, dan periode. Informasi tersebut dapat digunakan untuk memperkirakan karakteristik suatu unsur serta kecenderungannya ketika bereaksi dengan unsur lain.</p>

<p>Pengelompokan unsur dalam tabel periodik bukan hanya bertujuan untuk memudahkan pencarian unsur. Susunan tersebut juga menunjukkan adanya pola sifat yang berulang secara teratur ketika nomor atom meningkat.</p>

<h2>2. Perkembangan Sistem Periodik</h2>
<p>Sebelum terbentuk tabel periodik modern, para ilmuwan melakukan berbagai penelitian untuk menemukan pola dalam sifat unsur. Perkembangan tersebut menghasilkan beberapa sistem pengelompokan yang menjadi dasar penyusunan tabel periodik saat ini.</p>

<ul>
    <li><strong>Johann Döbereiner:</strong> Mengelompokkan unsur dalam kelompok tiga unsur yang disebut triade. Unsur-unsur dalam satu kelompok memiliki kemiripan sifat.</li>
    <li><strong>John Newlands:</strong> Mengemukakan hukum oktaf, yaitu sifat unsur cenderung berulang setiap unsur kedelapan ketika disusun berdasarkan kenaikan massa atom relatif.</li>
    <li><strong>Dmitri Mendeleev:</strong> Menyusun unsur berdasarkan kenaikan massa atom relatif dan kemiripan sifat. Ia juga menyediakan tempat kosong untuk unsur yang saat itu belum ditemukan.</li>
    <li><strong>Henry Moseley:</strong> Menunjukkan bahwa unsur seharusnya disusun berdasarkan kenaikan nomor atom. Gagasan ini menjadi dasar sistem periodik modern.</li>
</ul>

<p>Sistem periodik modern menggunakan nomor atom sebagai dasar penyusunan unsur. Dengan dasar tersebut, susunan unsur menjadi lebih sesuai dengan struktur atom dan sifat-sifat kimianya.</p>

<h2>3. Periode dan Golongan</h2>
<p>Tabel periodik modern terdiri atas tujuh periode dan delapan belas golongan. Periode merupakan baris horizontal, sedangkan golongan merupakan kolom vertikal.</p>

<h3>A. Periode</h3>
<p>Periode menunjukkan jumlah kulit elektron yang terisi pada atom suatu unsur dalam gambaran konfigurasi elektron dasar. Unsur-unsur yang berada dalam periode yang sama memiliki jumlah kulit elektron utama yang sama.</p>

<h3>B. Golongan</h3>
<p>Golongan menunjukkan pengelompokan unsur yang memiliki kemiripan sifat kimia. Pada unsur golongan utama, jumlah elektron valensi berkaitan dengan nomor golongannya.</p>

<div class="lesson-visual">
    <div class="visual-title">Bagian Tabel Periodik</div>
    <svg viewBox="0 0 520 230" width="100%" xmlns="http://www.w3.org/2000/svg">
        <g fill="#2788e8" opacity="0.85">
            <rect x="35" y="35" width="42" height="25" rx="3"/>
            <rect x="443" y="35" width="42" height="25" rx="3"/>
            <rect x="35" y="65" width="42" height="25" rx="3"/>
            <rect x="443" y="65" width="42" height="25" rx="3"/>
            <rect x="35" y="95" width="42" height="25" rx="3"/>
            <rect x="443" y="95" width="42" height="25" rx="3"/>
            <rect x="35" y="125" width="42" height="25" rx="3"/>
            <rect x="443" y="125" width="42" height="25" rx="3"/>
        </g>
        <g fill="#e59a32" opacity="0.85">
            <rect x="83" y="125" width="42" height="25" rx="3"/>
            <rect x="131" y="125" width="42" height="25" rx="3"/>
            <rect x="179" y="125" width="42" height="25" rx="3"/>
            <rect x="227" y="125" width="42" height="25" rx="3"/>
            <rect x="275" y="125" width="42" height="25" rx="3"/>
            <rect x="323" y="125" width="42" height="25" rx="3"/>
            <rect x="371" y="125" width="42" height="25" rx="3"/>
        </g>
        <text x="260" y="20" text-anchor="middle" font-size="14" fill="currentColor">Golongan (kolom)</text>
        <text x="20" y="100" text-anchor="middle" font-size="12" fill="currentColor" transform="rotate(-90 20 100)">Periode</text>
        <text x="260" y="185" text-anchor="middle" font-size="12" fill="currentColor">Ilustrasi susunan unsur dalam tabel periodik</text>
    </svg>
    <p>Baris horizontal menunjukkan periode, sedangkan kolom vertikal menunjukkan golongan.</p>
</div>

<h2>4. Golongan Unsur Penting</h2>
<p>Beberapa golongan dalam tabel periodik memiliki nama khusus karena unsur-unsur di dalamnya mempunyai kemiripan sifat dan karakteristik kimia.</p>

<table>
    <thead>
        <tr><th>Golongan</th><th>Nama</th><th>Contoh Unsur</th><th>Karakteristik Umum</th></tr>
    </thead>
    <tbody>
        <tr><td>IA</td><td>Logam alkali</td><td>Li, Na, K</td><td>Memiliki satu elektron valensi dan cenderung membentuk ion +1.</td></tr>
        <tr><td>IIA</td><td>Logam alkali tanah</td><td>Be, Mg, Ca</td><td>Memiliki dua elektron valensi dan cenderung membentuk ion +2.</td></tr>
        <tr><td>VIIA</td><td>Halogen</td><td>F, Cl, Br</td><td>Memiliki tujuh elektron valensi dan cenderung menerima satu elektron.</td></tr>
        <tr><td>VIIIA</td><td>Gas mulia</td><td>He, Ne, Ar</td><td>Memiliki konfigurasi elektron yang relatif stabil.</td></tr>
    </tbody>
</table>

<p>Contohnya, natrium termasuk golongan IA sehingga cenderung melepaskan satu elektron. Sementara itu, klorin termasuk golongan VIIA sehingga cenderung menerima satu elektron. Kecenderungan tersebut dapat membantu menjelaskan pembentukan senyawa seperti natrium klorida (NaCl).</p>

<h2>5. Sifat Periodik Unsur</h2>
<p>Sifat periodik unsur adalah sifat-sifat unsur yang berubah secara teratur mengikuti posisi unsur dalam tabel periodik. Perubahan tersebut berkaitan dengan jumlah kulit elektron, muatan inti efektif, dan susunan elektron atom.</p>

<h3>A. Jari-Jari Atom</h3>
<p>Jari-jari atom merupakan ukuran jarak dari inti atom hingga kulit elektron terluarnya. Jari-jari atom dapat digunakan untuk menggambarkan ukuran relatif suatu atom.</p>
<ul>
    <li>Dalam satu periode, dari kiri ke kanan, jari-jari atom cenderung mengecil karena tarikan inti terhadap elektron semakin kuat.</li>
    <li>Dalam satu golongan, dari atas ke bawah, jari-jari atom cenderung membesar karena jumlah kulit elektron bertambah.</li>
</ul>

<h3>B. Energi Ionisasi</h3>
<p>Energi ionisasi adalah energi minimum yang diperlukan untuk melepaskan satu elektron dari atom netral dalam fase gas. Besarnya energi ionisasi menunjukkan seberapa kuat elektron terikat pada atom.</p>
<ul>
    <li>Dalam satu periode, energi ionisasi secara umum meningkat dari kiri ke kanan.</li>
    <li>Dalam satu golongan, energi ionisasi secara umum menurun dari atas ke bawah.</li>
</ul>
<p>Atom dengan energi ionisasi tinggi cenderung lebih sulit melepaskan elektronnya. Sebaliknya, atom dengan energi ionisasi rendah cenderung lebih mudah melepaskan elektron.</p>

<h3>C. Keelektronegatifan</h3>
<p>Keelektronegatifan adalah kemampuan suatu atom untuk menarik pasangan elektron dalam ikatan kimia. Sifat ini penting untuk memahami pembentukan ikatan dan kepolaran suatu molekul.</p>
<ul>
    <li>Dalam satu periode, keelektronegatifan secara umum meningkat dari kiri ke kanan.</li>
    <li>Dalam satu golongan, keelektronegatifan secara umum menurun dari atas ke bawah.</li>
</ul>
<p>Fluorin merupakan unsur dengan nilai keelektronegatifan tertinggi. Unsur ini memiliki kemampuan sangat kuat untuk menarik pasangan elektron dalam ikatan kimia.</p>

<h3>D. Afinitas Elektron</h3>
<p>Afinitas elektron berkaitan dengan perubahan energi ketika atom netral dalam fase gas menerima elektron. Besarnya afinitas elektron menggambarkan kecenderungan suatu atom untuk menerima elektron.</p>
<p>Secara umum, unsur nonlogam tertentu memiliki kecenderungan lebih besar untuk menerima elektron dibandingkan unsur logam. Namun, pola afinitas elektron memiliki beberapa pengecualian sehingga tidak selalu berubah secara teratur.</p>

<h2>6. Logam, Nonlogam, dan Metaloid</h2>
<p>Unsur dalam tabel periodik dapat dikelompokkan menjadi logam, nonlogam, dan metaloid berdasarkan sifat fisika serta sifat kimianya.</p>

<table>
    <thead>
        <tr><th>Jenis</th><th>Sifat Umum</th><th>Contoh</th></tr>
    </thead>
    <tbody>
        <tr><td>Logam</td><td>Mengkilap, umumnya menghantarkan listrik dan panas, serta dapat ditempa.</td><td>Fe, Cu, Al</td></tr>
        <tr><td>Nonlogam</td><td>Umumnya tidak mengkilap dan kurang baik menghantarkan listrik.</td><td>O, N, S</td></tr>
        <tr><td>Metaloid</td><td>Memiliki sifat antara logam dan nonlogam.</td><td>Si, Ge, B</td></tr>
    </tbody>
</table>

<h3>A. Logam</h3>
<p>Logam umumnya memiliki permukaan mengkilap, dapat menghantarkan panas dan listrik, serta dapat ditempa menjadi lembaran atau ditarik menjadi kawat. Contohnya besi digunakan dalam konstruksi, tembaga digunakan sebagai penghantar listrik, dan aluminium digunakan dalam berbagai peralatan.</p>

<h3>B. Nonlogam</h3>
<p>Nonlogam memiliki sifat yang beragam. Banyak unsur nonlogam tidak mengkilap dan tidak menghantarkan listrik dengan baik. Beberapa nonlogam berbentuk gas pada suhu kamar, seperti oksigen dan nitrogen, sedangkan unsur lainnya berbentuk padat.</p>

<h3>C. Metaloid</h3>
<p>Metaloid memiliki karakteristik yang berada di antara logam dan nonlogam. Beberapa metaloid dapat menghantarkan listrik dalam kondisi tertentu sehingga dimanfaatkan sebagai bahan semikonduktor dalam perangkat elektronik. Contohnya adalah silikon yang digunakan dalam pembuatan komponen komputer.</p>

<h2>7. Hubungan Konfigurasi Elektron dengan Letak Unsur</h2>
<p>Konfigurasi elektron dapat digunakan untuk menentukan letak suatu unsur dalam tabel periodik. Jumlah kulit elektron berkaitan dengan periode, sedangkan jumlah elektron valensi pada unsur golongan utama berkaitan dengan golongan.</p>

<p>Dengan memahami konfigurasi elektron, kita dapat memperkirakan sifat kimia suatu unsur, termasuk kecenderungannya untuk melepaskan atau menerima elektron ketika membentuk senyawa.</p>

<div class="lesson-example">
    <strong>Contoh:</strong>
    <p>Unsur natrium memiliki nomor atom 11. Tentukan konfigurasi elektron, jumlah elektron valensi, periode, dan golongannya!</p>
    <strong>Penyelesaian:</strong>
    <ul>
        <li>Jumlah elektron = 11.</li>
        <li>Konfigurasi elektron = 2, 8, 1.</li>
        <li>Jumlah kulit yang terisi = 3, sehingga berada pada periode 3.</li>
        <li>Elektron pada kulit terluar = 1, sehingga termasuk golongan IA atau golongan 1.</li>
    </ul>
    <p><strong>Jawaban:</strong> Natrium memiliki konfigurasi elektron 2, 8, 1, berada pada periode 3 dan golongan IA.</p>
</div>

<h2>8. Contoh Soal dan Pembahasan</h2>
<div class="lesson-example">
    <strong>Soal:</strong>
    <p>Suatu unsur memiliki tujuh elektron valensi dan cenderung menerima satu elektron untuk mencapai konfigurasi stabil. Termasuk golongan apakah unsur tersebut?</p>
    <strong>Penyelesaian:</strong>
    <p>Unsur dengan tujuh elektron valensi berada pada golongan VIIA atau golongan 17.</p>
    <p>Unsur-unsur pada golongan tersebut dikenal sebagai halogen. Contohnya adalah fluorin dan klorin.</p>
    <p><strong>Jawaban: Golongan halogen (VIIA/17).</strong></p>
</div>

<h2>9. Kesimpulan</h2>
<ul>
    <li>Sistem periodik unsur merupakan susunan unsur berdasarkan kenaikan nomor atom dan kemiripan sifat kimia.</li>
    <li>Tabel periodik modern terdiri atas tujuh periode dan delapan belas golongan.</li>
    <li>Periode merupakan baris horizontal, sedangkan golongan merupakan kolom vertikal.</li>
    <li>Unsur dalam golongan yang sama umumnya memiliki kemiripan sifat kimia.</li>
    <li>Golongan penting meliputi logam alkali, logam alkali tanah, halogen, dan gas mulia.</li>
    <li>Sifat periodik unsur meliputi jari-jari atom, energi ionisasi, keelektronegatifan, dan afinitas elektron.</li>
    <li>Unsur dapat dikelompokkan menjadi logam, nonlogam, dan metaloid.</li>
    <li>Konfigurasi elektron dapat digunakan untuk memperkirakan periode, golongan, dan sifat kimia suatu unsur.</li>
</ul>
HTML
            ],

            // MATERI 3
            [
                'title' => 'Ikatan Kimia',
                'content' => <<<'HTML'
<h2>1. Pengertian Ikatan Kimia</h2>
<p>Ikatan kimia adalah gaya tarik-menarik yang mengikat atom-atom sehingga membentuk molekul atau senyawa. Ikatan kimia terbentuk karena atom-atom cenderung mencapai susunan elektron yang lebih stabil.</p>

<p>Sebagian besar atom berusaha mencapai konfigurasi elektron yang menyerupai gas mulia. Untuk mencapai kestabilan tersebut, atom dapat melepaskan elektron, menerima elektron, atau menggunakan pasangan elektron secara bersama-sama dengan atom lain.</p>

<p>Pembentukan ikatan kimia sangat penting dalam kehidupan sehari-hari. Air, garam dapur, gula, oksigen, dan berbagai bahan lainnya merupakan contoh zat yang terbentuk melalui ikatan kimia.</p>

<h2>2. Elektron Valensi dan Kestabilan Atom</h2>
<p>Elektron valensi adalah elektron yang berada pada kulit terluar atom dan berperan penting dalam pembentukan ikatan kimia. Elektron inilah yang terlibat dalam proses perpindahan maupun pemakaian bersama elektron ketika atom berinteraksi.</p>

<p>Atom gas mulia umumnya memiliki konfigurasi elektron yang stabil. Oleh karena itu, atom unsur lain cenderung mencapai susunan elektron yang menyerupai gas mulia melalui pembentukan ikatan kimia.</p>

<h3>A. Aturan Duet</h3>
<p>Aturan duet merupakan kecenderungan atom untuk memiliki dua elektron pada kulit terluarnya. Kestabilan ini terutama berkaitan dengan atom-atom kecil seperti hidrogen yang dapat mencapai konfigurasi stabil seperti helium.</p>

<h3>B. Aturan Oktet</h3>
<p>Aturan oktet merupakan kecenderungan atom untuk memiliki delapan elektron pada kulit valensinya. Banyak unsur golongan utama membentuk ikatan dengan cara melepaskan, menerima, atau menggunakan bersama elektron agar mencapai konfigurasi tersebut.</p>

<div class="lesson-visual">
    <div class="visual-title">Aturan Kestabilan</div>
    <div class="visual-equation">Duet = 2 elektron</div>
    <div class="visual-equation">Oktet = 8 elektron</div>
    <p>Aturan duet dan oktet menjelaskan kecenderungan umum atom untuk mencapai konfigurasi elektron stabil. Namun, terdapat senyawa yang tidak mengikuti aturan oktet secara sederhana.</p>
</div>

<h2>3. Ikatan Ion</h2>
<p>Ikatan ion terbentuk akibat perpindahan elektron dari satu atom ke atom lain sehingga menghasilkan ion positif dan ion negatif yang saling tarik-menarik karena memiliki muatan berlawanan.</p>

<p>Ikatan ion umumnya terbentuk antara unsur logam dan nonlogam. Atom logam cenderung melepaskan elektron dan membentuk ion positif atau kation. Sebaliknya, atom nonlogam cenderung menerima elektron dan membentuk ion negatif atau anion.</p>

<h3>A. Proses Pembentukan Ikatan Ion</h3>
<p>Salah satu contoh pembentukan ikatan ion adalah senyawa natrium klorida (NaCl). Natrium memiliki satu elektron valensi sehingga cenderung melepaskan satu elektron. Klorin memiliki tujuh elektron valensi sehingga cenderung menerima satu elektron.</p>

<div class="lesson-visual">
    <div class="visual-title">Contoh Pembentukan NaCl</div>
    <svg viewBox="0 0 520 180" width="100%" xmlns="http://www.w3.org/2000/svg">
        <circle cx="105" cy="80" r="35" fill="#2788e8"/>
        <text x="105" y="85" fill="white" font-size="20" text-anchor="middle">Na</text>
        <circle cx="400" cy="80" r="35" fill="#e59a32"/>
        <text x="400" y="85" fill="white" font-size="20" text-anchor="middle">Cl</text>
        <path d="M155 80 H345" stroke="currentColor" stroke-width="2" stroke-dasharray="5 5"/>
        <path d="M325 72 L345 80 L325 88" fill="none" stroke="#e59a32" stroke-width="2"/>
        <text x="250" y="60" text-anchor="middle" fill="currentColor" font-size="13">Elektron berpindah</text>
        <text x="105" y="145" text-anchor="middle" fill="currentColor" font-size="13">Na⁺</text>
        <text x="400" y="145" text-anchor="middle" fill="currentColor" font-size="13">Cl⁻</text>
    </svg>
    <p>Natrium melepaskan satu elektron kepada klorin. Setelah perpindahan elektron, terbentuk ion Na⁺ dan Cl⁻ yang saling tarik-menarik.</p>
</div>

<p>Proses pembentukan ion dapat dituliskan sebagai berikut:</p>
<div class="lesson-visual">
    <div class="visual-title">Reaksi Pembentukan Ion</div>
    <div class="visual-equation">Na → Na⁺ + e⁻</div>
    <div class="visual-equation">Cl + e⁻ → Cl⁻</div>
    <div class="visual-equation">Na⁺ + Cl⁻ → NaCl</div>
</div>

<h3>B. Sifat Senyawa Ion</h3>
<p>Senyawa ion memiliki beberapa sifat khas karena tersusun atas ion-ion positif dan negatif yang terikat dalam susunan teratur.</p>
<ul>
    <li>Umumnya berbentuk padatan kristal pada suhu kamar.</li>
    <li>Memiliki titik leleh dan titik didih relatif tinggi.</li>
    <li>Dapat menghantarkan listrik ketika dalam keadaan cair atau terlarut dalam air.</li>
    <li>Tidak menghantarkan listrik dengan baik dalam keadaan padat karena ion-ionnya tidak bebas bergerak.</li>
    <li>Banyak senyawa ion yang dapat larut dalam air.</li>
</ul>

<h2>4. Ikatan Kovalen</h2>
<p>Ikatan kovalen terbentuk ketika dua atom menggunakan pasangan elektron secara bersama. Ikatan ini umumnya terjadi antara atom-atom nonlogam yang membutuhkan elektron untuk mencapai konfigurasi lebih stabil.</p>

<p>Berbeda dengan ikatan ion yang melibatkan perpindahan elektron, ikatan kovalen terjadi melalui pemakaian bersama pasangan elektron. Jumlah pasangan elektron yang digunakan bersama menentukan jenis ikatan kovalen yang terbentuk.</p>

<h3>A. Ikatan Kovalen Tunggal</h3>
<p>Ikatan kovalen tunggal terbentuk ketika dua atom menggunakan satu pasangan elektron secara bersama. Contohnya adalah molekul hidrogen (H₂), yang terbentuk dari dua atom hidrogen yang berbagi satu pasangan elektron.</p>

<div class="lesson-visual">
    <div class="visual-title">Ikatan Kovalen Tunggal</div>
    <div class="visual-equation">H — H</div>
    <p>Dua atom hidrogen menggunakan satu pasangan elektron bersama.</p>
</div>

<h3>B. Ikatan Kovalen Rangkap Dua</h3>
<p>Ikatan kovalen rangkap dua terbentuk ketika dua atom menggunakan dua pasangan elektron secara bersama. Contohnya adalah molekul oksigen (O₂). Setiap atom oksigen menggunakan dua pasangan elektron bersama untuk membentuk ikatan rangkap dua.</p>

<div class="lesson-visual">
    <div class="visual-title">Ikatan Kovalen Rangkap Dua</div>
    <div class="visual-equation">O = O</div>
    <p>Dua pasangan elektron digunakan bersama oleh kedua atom oksigen.</p>
</div>

<h3>C. Ikatan Kovalen Rangkap Tiga</h3>
<p>Ikatan kovalen rangkap tiga terbentuk ketika dua atom menggunakan tiga pasangan elektron secara bersama. Contohnya adalah molekul nitrogen (N₂), yang memiliki ikatan rangkap tiga antara kedua atom nitrogen.</p>

<div class="lesson-visual">
    <div class="visual-title">Ikatan Kovalen Rangkap Tiga</div>
    <div class="visual-equation">N ≡ N</div>
    <p>Tiga pasangan elektron digunakan bersama oleh kedua atom nitrogen.</p>
</div>

<table>
    <thead>
        <tr><th>Senyawa</th><th>Jenis Ikatan</th><th>Contoh Struktur</th></tr>
    </thead>
    <tbody>
        <tr><td>H₂</td><td>Tunggal</td><td>H—H</td></tr>
        <tr><td>O₂</td><td>Rangkap dua</td><td>O=O</td></tr>
        <tr><td>N₂</td><td>Rangkap tiga</td><td>N≡N</td></tr>
    </tbody>
</table>

<h3>D. Sifat Senyawa Kovalen</h3>
<p>Sifat senyawa kovalen bergantung pada struktur molekul dan jenis gaya tarik-menarik antarmolekulnya. Banyak senyawa kovalen molekuler memiliki titik leleh dan titik didih lebih rendah dibandingkan senyawa ion, tetapi terdapat pengecualian seperti struktur kovalen jaringan.</p>
<ul>
    <li>Banyak senyawa kovalen molekuler memiliki titik leleh dan titik didih relatif rendah.</li>
    <li>Umumnya tidak menghantarkan listrik karena tidak menghasilkan ion bebas dalam larutan.</li>
    <li>Dapat berbentuk gas, cair, atau padat pada suhu kamar.</li>
    <li>Kelarutannya bergantung pada kepolaran molekul dan jenis pelarut.</li>
</ul>

<h2>5. Ikatan Kovalen Koordinasi</h2>
<p>Ikatan kovalen koordinasi adalah ikatan kovalen yang pasangan elektron bersamanya berasal dari satu atom saja. Atom yang menyumbangkan pasangan elektron disebut donor, sedangkan atom yang menerima pasangan elektron disebut akseptor.</p>

<p>Contoh pembentukan ikatan kovalen koordinasi dapat ditemukan pada pembentukan ion amonium (NH₄⁺). Molekul amonia (NH₃) memiliki pasangan elektron bebas pada atom nitrogen. Pasangan elektron tersebut dapat digunakan bersama dengan ion hidrogen (H⁺) sehingga terbentuk ion amonium.</p>

<div class="lesson-visual">
    <div class="visual-title">Pembentukan Ion Amonium</div>
    <div class="visual-equation">NH₃ + H⁺ → NH₄⁺</div>
    <p>Pasangan elektron bebas dari atom nitrogen pada NH₃ digunakan untuk membentuk ikatan dengan H⁺.</p>
</div>

<h2>6. Ikatan Logam</h2>
<p>Ikatan logam merupakan gaya tarik-menarik antara ion-ion positif logam dan elektron valensi yang bergerak bebas atau terdelokalisasi di antara ion-ion tersebut. Elektron yang bergerak bebas ini sering digambarkan sebagai lautan elektron.</p>

<p>Dalam struktur logam, elektron valensi tidak terikat hanya pada satu atom tertentu. Elektron tersebut dapat bergerak di antara banyak ion logam sehingga membantu menjelaskan kemampuan logam dalam menghantarkan listrik dan panas.</p>

<p>Ikatan logam menjelaskan beberapa sifat logam, seperti:</p>
<ul>
    <li>Menghantarkan listrik dengan baik karena elektron dapat bergerak membawa muatan.</li>
    <li>Menghantarkan panas dengan baik melalui perpindahan energi dalam struktur logam.</li>
    <li>Dapat ditempa dan dibentuk karena lapisan ion logam dapat bergeser tanpa langsung merusak ikatan logam.</li>
    <li>Umumnya memiliki permukaan mengkilap akibat interaksi elektron dengan cahaya.</li>
</ul>

<h2>7. Perbedaan Jenis Ikatan</h2>
<p>Ikatan ion, kovalen, dan logam memiliki mekanisme pembentukan yang berbeda. Memahami perbedaan ketiganya membantu kita menjelaskan sifat berbagai zat yang ditemukan dalam kehidupan sehari-hari.</p>

<table>
    <thead>
        <tr><th>Jenis Ikatan</th><th>Proses</th><th>Umumnya Terjadi Antara</th><th>Contoh</th></tr>
    </thead>
    <tbody>
        <tr><td>Ion</td><td>Perpindahan elektron</td><td>Logam dan nonlogam</td><td>NaCl, MgO</td></tr>
        <tr><td>Kovalen</td><td>Pemakaian bersama elektron</td><td>Nonlogam dan nonlogam</td><td>H₂O, CO₂</td></tr>
        <tr><td>Logam</td><td>Elektron valensi terdelokalisasi</td><td>Atom-atom logam</td><td>Fe, Cu, Al</td></tr>
    </tbody>
</table>

<h2>8. Kepolaran Ikatan</h2>
<p>Ikatan kovalen dapat bersifat polar atau nonpolar. Perbedaan tersebut berkaitan dengan pembagian pasangan elektron dan perbedaan keelektronegatifan antara atom-atom yang berikatan.</p>

<h3>A. Ikatan Kovalen Polar</h3>
<p>Ikatan kovalen polar terjadi ketika pasangan elektron digunakan bersama secara tidak merata akibat perbedaan keelektronegatifan. Atom yang lebih elektronegatif menarik pasangan elektron lebih kuat sehingga muncul distribusi muatan yang tidak seimbang.</p>
<p>Contohnya adalah ikatan O—H pada molekul air (H₂O), karena oksigen memiliki keelektronegatifan lebih tinggi daripada hidrogen.</p>

<h3>B. Ikatan Kovalen Nonpolar</h3>
<p>Ikatan kovalen nonpolar terjadi ketika pasangan elektron digunakan bersama secara relatif merata. Hal ini umumnya terjadi antara dua atom yang memiliki keelektronegatifan sama atau hampir sama.</p>
<p>Contohnya adalah molekul H₂ dan O₂ yang masing-masing tersusun atas dua atom sejenis.</p>

<p>Kepolaran molekul tidak hanya ditentukan oleh kepolaran ikatannya, tetapi juga oleh bentuk atau geometri molekul. Oleh karena itu, suatu molekul yang memiliki ikatan polar belum tentu selalu bersifat polar secara keseluruhan.</p>

<h2>9. Penerapan Ikatan Kimia dalam Kehidupan</h2>
<p>Ikatan kimia dapat ditemukan dalam berbagai bahan yang digunakan sehari-hari. Perbedaan jenis ikatan menyebabkan setiap zat memiliki karakteristik yang berbeda.</p>

<ul>
    <li><strong>Garam dapur (NaCl):</strong> Memiliki ikatan ion yang terbentuk dari ion natrium dan ion klorida.</li>
    <li><strong>Air (H₂O):</strong> Memiliki ikatan kovalen polar antara atom hidrogen dan oksigen.</li>
    <li><strong>Oksigen (O₂):</strong> Memiliki ikatan kovalen rangkap dua.</li>
    <li><strong>Besi (Fe):</strong> Memiliki ikatan logam yang mendukung sifat penghantaran listrik dan panas.</li>
    <li><strong>Karbon dioksida (CO₂):</strong> Memiliki ikatan kovalen antara atom karbon dan oksigen.</li>
</ul>

<p>Dengan memahami jenis ikatan kimia, kita dapat menjelaskan mengapa garam memiliki struktur kristal, mengapa logam dapat menghantarkan listrik, dan mengapa air memiliki karakteristik yang berbeda dari banyak senyawa lainnya.</p>

<h2>10. Contoh Soal dan Pembahasan</h2>
<div class="lesson-example">
    <strong>Soal 1:</strong>
    <p>Jelaskan jenis ikatan yang terbentuk pada senyawa NaCl dan mengapa ikatan tersebut dapat terbentuk!</p>
    <strong>Penyelesaian:</strong>
    <p>Natrium (Na) merupakan unsur logam yang memiliki satu elektron valensi. Klorin (Cl) merupakan unsur nonlogam yang memiliki tujuh elektron valensi.</p>
    <p>Natrium melepaskan satu elektron dan menjadi Na⁺, sedangkan klorin menerima elektron dan menjadi Cl⁻.</p>
    <p>Kedua ion tersebut saling tarik-menarik karena memiliki muatan yang berlawanan.</p>
    <p><strong>Jawaban: NaCl memiliki ikatan ion.</strong></p>
</div>

<div class="lesson-example">
    <strong>Soal 2:</strong>
    <p>Jelaskan perbedaan ikatan kovalen tunggal dan ikatan kovalen rangkap dua disertai contohnya!</p>
    <strong>Penyelesaian:</strong>
    <p>Ikatan kovalen tunggal terbentuk ketika dua atom menggunakan satu pasangan elektron secara bersama. Contohnya adalah H₂ dengan struktur H—H.</p>
    <p>Ikatan kovalen rangkap dua terbentuk ketika dua atom menggunakan dua pasangan elektron secara bersama. Contohnya adalah O₂ dengan struktur O=O.</p>
    <p><strong>Jawaban:</strong> Perbedaannya terletak pada jumlah pasangan elektron yang digunakan bersama, yaitu satu pasangan pada ikatan tunggal dan dua pasangan pada ikatan rangkap dua.</p>
</div>

<h2>11. Kesimpulan</h2>
<ul>
    <li>Ikatan kimia merupakan gaya tarik-menarik yang mengikat atom-atom untuk membentuk molekul atau senyawa.</li>
    <li>Elektron valensi berperan penting dalam pembentukan ikatan kimia.</li>
    <li>Aturan duet dan oktet menjelaskan kecenderungan atom untuk mencapai konfigurasi elektron yang stabil.</li>
    <li>Ikatan ion terbentuk melalui perpindahan elektron dan tarik-menarik antara ion positif dan ion negatif.</li>
    <li>Ikatan kovalen terbentuk melalui pemakaian pasangan elektron secara bersama.</li>
    <li>Ikatan kovalen dapat berupa ikatan tunggal, rangkap dua, dan rangkap tiga.</li>
    <li>Ikatan kovalen koordinasi terbentuk ketika pasangan elektron bersama berasal dari satu atom saja.</li>
    <li>Ikatan logam terjadi akibat tarik-menarik antara ion positif logam dan elektron valensi yang terdelokalisasi.</li>
    <li>Ikatan kovalen dapat bersifat polar atau nonpolar bergantung pada pembagian elektron dan bentuk molekul.</li>
    <li>Jenis ikatan kimia memengaruhi sifat zat, seperti titik leleh, titik didih, kelarutan, dan kemampuan menghantarkan listrik.</li>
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

        $this->command->info('Berhasil memperbarui 3 materi Kimia Kelas 10.');
    }
}
