<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Material;
use App\Models\Subject;

class MatematikaKelas12Seeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Matematika')->first();

        if (!$subject) {
            $this->command->error('Mata pelajaran Matematika tidak ditemukan.');
            return;
        }

        $materials = [
            [
                'title' => 'Transformasi Geometri',
                'content' => <<<'HTML'
<h2>1. Pengantar Transformasi Geometri</h2>
<p>Transformasi geometri merupakan proses perubahan posisi, ukuran, atau bentuk suatu objek pada bidang koordinat. Dalam matematika, transformasi digunakan untuk mempelajari bagaimana suatu titik atau bangun berpindah berdasarkan aturan tertentu.</p>
<p>Transformasi geometri banyak ditemukan dalam kehidupan sehari-hari, seperti pencerminan pada cermin, pergeseran gambar, pembesaran foto, serta perputaran suatu benda.</p>
<p>Dalam sistem koordinat Kartesius, setiap titik dinyatakan menggunakan pasangan koordinat (x, y). Transformasi akan mengubah koordinat awal menjadi koordinat baru.</p>

<h2>2. Jenis-Jenis Transformasi Geometri</h2>
<p>Secara umum, transformasi geometri terdiri atas empat jenis utama, yaitu translasi, refleksi, rotasi, dan dilatasi.</p>
<table>
<thead><tr><th>Jenis</th><th>Pengertian</th><th>Perubahan</th></tr></thead>
<tbody>
<tr><td>Translasi</td><td>Pergeseran suatu objek.</td><td>Posisi berubah.</td></tr>
<tr><td>Refleksi</td><td>Pencerminan suatu objek.</td><td>Posisi dan orientasi berubah.</td></tr>
<tr><td>Rotasi</td><td>Perputaran suatu objek.</td><td>Posisi dan orientasi berubah.</td></tr>
<tr><td>Dilatasi</td><td>Perbesaran atau pengecilan objek.</td><td>Ukuran berubah.</td></tr>
</tbody>
</table>

<h2>3. Translasi (Pergeseran)</h2>
<p>Translasi adalah transformasi yang memindahkan suatu titik atau bangun dari posisi awal ke posisi baru tanpa mengubah bentuk dan ukurannya.</p>
<p>Translasi ditentukan oleh dua komponen, yaitu pergeseran horizontal dan pergeseran vertikal.</p>
<div class="lesson-visual">
<div class="visual-title">Rumus translasi</div>
<div class="visual-equation">(x, y) → (x + a, y + b)</div>
<p>a menunjukkan pergeseran horizontal, sedangkan b menunjukkan pergeseran vertikal.</p>
</div>
<div class="lesson-example">
<strong>Contoh soal:</strong>
<p>Titik A(2, 3) ditranslasikan oleh T(4, 2). Tentukan koordinat bayangannya.</p>
<p><strong>Penyelesaian:</strong></p>
<p>x' = 2 + 4 = 6</p>
<p>y' = 3 + 2 = 5</p>
<p>Jadi, bayangan titik A adalah <strong>A'(6, 5)</strong>.</p>
</div>

<h2>4. Refleksi (Pencerminan)</h2>
<p>Refleksi merupakan transformasi yang menghasilkan bayangan suatu objek terhadap garis tertentu. Dalam refleksi, jarak titik terhadap garis cermin sama dengan jarak bayangannya terhadap garis tersebut.</p>
<table>
<thead><tr><th>Garis cermin</th><th>Aturan koordinat</th></tr></thead>
<tbody>
<tr><td>Sumbu X</td><td>(x, y) → (x, -y)</td></tr>
<tr><td>Sumbu Y</td><td>(x, y) → (-x, y)</td></tr>
<tr><td>Titik pusat O</td><td>(x, y) → (-x, -y)</td></tr>
<tr><td>Garis y = x</td><td>(x, y) → (y, x)</td></tr>
<tr><td>Garis y = -x</td><td>(x, y) → (-y, -x)</td></tr>
</tbody>
</table>
<div class="lesson-example">
<strong>Contoh soal:</strong>
<p>Titik B(3, 5) dicerminkan terhadap sumbu Y. Tentukan bayangannya.</p>
<p><strong>Penyelesaian:</strong></p>
<p>Aturan refleksi terhadap sumbu Y adalah (x, y) → (-x, y).</p>
<p>B(3, 5) → B'(-3, 5).</p>
<p>Jadi, koordinat bayangannya adalah <strong>B'(-3, 5)</strong>.</p>
</div>

<h2>5. Rotasi (Perputaran)</h2>
<p>Rotasi adalah transformasi yang memutar suatu titik atau bangun terhadap pusat tertentu dengan sudut dan arah tertentu. Rotasi biasanya dinyatakan dalam derajat.</p>
<p>Jika pusat rotasi berada di titik O(0, 0), aturan koordinatnya adalah sebagai berikut.</p>
<table>
<thead><tr><th>Sudut rotasi</th><th>Aturan koordinat</th></tr></thead>
<tbody>
<tr><td>90° berlawanan arah jarum jam</td><td>(x, y) → (-y, x)</td></tr>
<tr><td>90° searah jarum jam</td><td>(x, y) → (y, -x)</td></tr>
<tr><td>180°</td><td>(x, y) → (-x, -y)</td></tr>
<tr><td>270° berlawanan arah jarum jam</td><td>(x, y) → (y, -x)</td></tr>
</tbody>
</table>
<div class="lesson-example">
<strong>Contoh soal:</strong>
<p>Titik C(2, 3) dirotasikan sebesar 90° berlawanan arah jarum jam terhadap titik pusat O(0, 0).</p>
<p><strong>Penyelesaian:</strong></p>
<p>Aturan rotasi 90° adalah (x, y) → (-y, x).</p>
<p>C(2, 3) → C'(-3, 2).</p>
<p>Jadi, bayangan titik C adalah <strong>C'(-3, 2)</strong>.</p>
</div>

<h2>6. Dilatasi (Perbesaran dan Pengecilan)</h2>
<p>Dilatasi adalah transformasi yang mengubah ukuran suatu objek dengan faktor skala tertentu. Bentuk objek tetap sebangun, tetapi ukurannya dapat menjadi lebih besar atau lebih kecil.</p>
<div class="lesson-visual">
<div class="visual-title">Rumus dilatasi berpusat di O(0, 0)</div>
<div class="visual-equation">(x, y) → (kx, ky)</div>
<p>k merupakan faktor skala dilatasi.</p>
</div>
<table>
<thead><tr><th>Faktor skala</th><th>Pengaruh</th></tr></thead>
<tbody>
<tr><td>k &gt; 1</td><td>Objek diperbesar.</td></tr>
<tr><td>0 &lt; k &lt; 1</td><td>Objek diperkecil.</td></tr>
<tr><td>k = 1</td><td>Ukuran tetap.</td></tr>
<tr><td>k &lt; 0</td><td>Ukuran berubah dan bayangan berada pada arah berlawanan terhadap pusat.</td></tr>
</tbody>
</table>
<div class="lesson-example">
<strong>Contoh soal:</strong>
<p>Titik D(2, 4) didilatasikan terhadap pusat O(0, 0) dengan faktor skala 3.</p>
<p><strong>Penyelesaian:</strong></p>
<p>x' = 3 × 2 = 6</p>
<p>y' = 3 × 4 = 12</p>
<p>Jadi, bayangannya adalah <strong>D'(6, 12)</strong>.</p>
</div>

<h2>7. Komposisi Transformasi</h2>
<p>Komposisi transformasi merupakan penggabungan dua atau lebih transformasi yang dilakukan secara berurutan. Hasil transformasi pertama menjadi objek yang dikenai transformasi berikutnya.</p>
<div class="lesson-example">
<strong>Contoh:</strong>
<p>Titik P(1, 2) ditranslasikan oleh T(2, 1), kemudian dicerminkan terhadap sumbu X.</p>
<p>Langkah pertama, translasi:</p>
<p>P(1, 2) → P'(3, 3).</p>
<p>Langkah kedua, refleksi terhadap sumbu X:</p>
<p>P'(3, 3) → P''(3, -3).</p>
<p>Hasil akhirnya adalah <strong>P''(3, -3)</strong>.</p>
</div>

<h2>8. Penerapan dalam Kehidupan Sehari-hari</h2>
<p>Transformasi geometri digunakan dalam desain grafis, animasi komputer, pemetaan, arsitektur, dan pengolahan gambar digital.</p>
<p>Dalam aplikasi desain, objek dapat digeser, diputar, dicerminkan, atau diperbesar menggunakan prinsip transformasi. Dalam animasi, transformasi membantu mengatur perubahan posisi dan orientasi karakter atau benda.</p>



<h2>9. Rangkuman</h2>
<ul>
<li>Transformasi geometri mengubah posisi atau ukuran objek pada bidang koordinat.</li>
<li>Translasi merupakan pergeseran.</li>
<li>Refleksi merupakan pencerminan.</li>
<li>Rotasi merupakan perputaran.</li>
<li>Dilatasi merupakan perbesaran atau pengecilan.</li>
<li>Komposisi transformasi menggabungkan beberapa transformasi secara berurutan.</li>
</ul>
HTML
            ],

            [
                'title' => 'Statistika',
                'content' => <<<'HTML'
<h2>1. Pengantar Statistika</h2>
<p>Statistika merupakan ilmu yang mempelajari cara mengumpulkan, mengolah, menyajikan, menganalisis, dan menarik kesimpulan dari sekumpulan data.</p>
<p>Dalam kehidupan sehari-hari, statistika digunakan untuk memahami informasi. Contohnya adalah rata-rata nilai siswa, hasil survei masyarakat, jumlah penjualan, perkembangan penduduk, dan data ekonomi.</p>
<p>Statistika membantu seseorang mengambil keputusan berdasarkan informasi yang diperoleh dari data, bukan hanya berdasarkan perkiraan.</p>

<h2>2. Pengertian Data</h2>
<p>Data merupakan kumpulan informasi atau fakta yang diperoleh melalui pengamatan, pengukuran, pencatatan, maupun penelitian.</p>
<table>
<thead><tr><th>Jenis data</th><th>Pengertian</th><th>Contoh</th></tr></thead>
<tbody>
<tr><td>Data kualitatif</td><td>Data berupa kategori atau sifat.</td><td>Jenis kelamin, warna, pekerjaan.</td></tr>
<tr><td>Data kuantitatif</td><td>Data berupa angka atau ukuran.</td><td>Umur, tinggi badan, nilai ujian.</td></tr>
<tr><td>Data diskrit</td><td>Data hasil perhitungan yang umumnya berupa bilangan cacah.</td><td>Jumlah siswa.</td></tr>
<tr><td>Data kontinu</td><td>Data hasil pengukuran yang dapat memiliki nilai pecahan.</td><td>Tinggi badan dan berat badan.</td></tr>
</tbody>
</table>

<h2>3. Pengumpulan dan Penyajian Data</h2>
<p>Data dapat dikumpulkan melalui observasi, wawancara, kuesioner, eksperimen, dan dokumentasi. Setelah dikumpulkan, data perlu disusun agar mudah dibaca dan dianalisis.</p>
<p>Data dapat disajikan dalam bentuk tabel, diagram batang, diagram garis, maupun diagram lingkaran. Pemilihan bentuk penyajian disesuaikan dengan jenis informasi yang ingin ditampilkan.</p>

<h3>A. Tabel Distribusi Frekuensi</h3>
<p>Tabel distribusi frekuensi digunakan untuk mengelompokkan data berdasarkan nilai atau interval tertentu sehingga lebih mudah dibaca.</p>
<table>
<thead><tr><th>Nilai</th><th>Frekuensi</th></tr></thead>
<tbody>
<tr><td>60</td><td>2</td></tr>
<tr><td>70</td><td>4</td></tr>
<tr><td>80</td><td>6</td></tr>
<tr><td>90</td><td>5</td></tr>
<tr><td>100</td><td>3</td></tr>
<tr><td><strong>Total</strong></td><td><strong>20</strong></td></tr>
</tbody>
</table>

<h3>B. Diagram Batang</h3>
<p>Diagram batang menyajikan data dalam bentuk batang dengan panjang atau tinggi sesuai frekuensi setiap kategori.</p>
<div class="lesson-visual">
<div class="visual-title">Contoh diagram batang nilai siswa</div>
<svg viewBox="0 0 340 210" width="100%" role="img" aria-label="Diagram batang frekuensi nilai siswa">
<line x1="40" y1="165" x2="325" y2="165" stroke="currentColor" stroke-width="2"/>
<line x1="40" y1="20" x2="40" y2="165" stroke="currentColor" stroke-width="2"/>
<g stroke="currentColor" stroke-opacity=".2">
<line x1="40" y1="135" x2="325" y2="135"/>
<line x1="40" y1="105" x2="325" y2="105"/>
<line x1="40" y1="75" x2="325" y2="75"/>
<line x1="40" y1="45" x2="325" y2="45"/>
</g>
<g fill="#0ea5e9">
<rect x="58" y="105" width="34" height="60"/>
<rect x="112" y="45" width="34" height="120"/>
<rect x="166" y="15" width="34" height="150"/>
<rect x="220" y="45" width="34" height="120"/>
<rect x="274" y="105" width="34" height="60"/>
</g>
<g fill="currentColor" font-size="11" text-anchor="middle">
<text x="75" y="181">60</text><text x="129" y="181">70</text>
<text x="183" y="181">80</text><text x="237" y="181">90</text>
<text x="291" y="181">100</text>
<text x="24" y="169">0</text><text x="24" y="139">2</text>
<text x="24" y="109">4</text><text x="24" y="79">6</text>
</g>
</svg>
<p>Diagram tersebut memperlihatkan bahwa nilai 80 memiliki frekuensi paling tinggi.</p>
</div>

<h3>C. Diagram Garis</h3>
<p>Diagram garis digunakan untuk menunjukkan perubahan data berdasarkan urutan waktu. Contohnya adalah perkembangan penjualan dari bulan ke bulan atau perubahan jumlah penduduk setiap tahun.</p>

<h3>D. Diagram Lingkaran</h3>
<p>Diagram lingkaran digunakan untuk menggambarkan perbandingan bagian terhadap keseluruhan data. Setiap bagian ditampilkan sebagai sektor lingkaran.</p>
<div class="lesson-visual">
<div class="visual-equation">Sudut sektor = (frekuensi / total data) × 360°</div>
</div>

<h2>4. Mean (Rata-Rata)</h2>
<p>Mean atau rata-rata adalah nilai yang diperoleh dengan menjumlahkan seluruh data, kemudian membaginya dengan banyaknya data.</p>
<div class="lesson-visual">
<div class="visual-title">Rumus mean</div>
<div class="visual-equation">Mean = Σx / n</div>
<p>Σx adalah jumlah seluruh nilai data dan n adalah banyaknya data.</p>
</div>
<div class="lesson-example">
<strong>Contoh:</strong>
<p>Nilai lima siswa adalah 70, 80, 75, 85, dan 90.</p>
<p>Jumlah nilai = 70 + 80 + 75 + 85 + 90 = 400.</p>
<p>Mean = 400/5.</p>
<p><strong>Mean = 80.</strong></p>
</div>

<h2>5. Median (Nilai Tengah)</h2>
<p>Median merupakan nilai tengah dari sekumpulan data yang telah diurutkan dari yang terkecil hingga terbesar.</p>
<p>Jika jumlah data ganjil, median adalah data yang tepat berada di tengah. Jika jumlah data genap, median merupakan rata-rata dari dua data tengah.</p>
<div class="lesson-example">
<strong>Contoh jumlah data ganjil:</strong>
<p>Data: 5, 7, 8, 10, 12.</p>
<p>Nilai tengah adalah 8.</p>
<p><strong>Median = 8.</strong></p>
</div>
<div class="lesson-example">
<strong>Contoh jumlah data genap:</strong>
<p>Data: 4, 6, 8, 10.</p>
<p>Median = (6 + 8)/2.</p>
<p><strong>Median = 7.</strong></p>
</div>

<h2>6. Modus</h2>
<p>Modus merupakan nilai yang paling sering muncul dalam suatu kumpulan data. Suatu data dapat memiliki satu modus, lebih dari satu modus, atau tidak memiliki modus.</p>
<div class="lesson-example">
<strong>Contoh:</strong>
<p>Data: 5, 6, 6, 7, 8, 6, 9.</p>
<p>Angka 6 muncul sebanyak tiga kali dan lebih sering dibandingkan angka lainnya.</p>
<p><strong>Modus = 6.</strong></p>
</div>

<h2>7. Jangkauan dan Kuartil</h2>
<p>Jangkauan atau range adalah selisih antara nilai terbesar dan nilai terkecil dalam suatu kumpulan data.</p>
<div class="lesson-visual">
<div class="visual-equation">Range = nilai maksimum - nilai minimum</div>
</div>
<p>Kuartil merupakan nilai yang membagi data yang telah diurutkan menjadi empat bagian. Terdapat tiga kuartil, yaitu Q1, Q2, dan Q3.</p>
<table>
<thead><tr><th>Kuartil</th><th>Makna</th></tr></thead>
<tbody>
<tr><td>Q1</td><td>Kuartil bawah, sekitar 25% data berada di bawahnya.</td></tr>
<tr><td>Q2</td><td>Kuartil tengah atau median.</td></tr>
<tr><td>Q3</td><td>Kuartil atas, sekitar 75% data berada di bawahnya.</td></tr>
</tbody>
</table>
<div class="lesson-example">
<strong>Contoh jangkauan:</strong>
<p>Data: 4, 6, 7, 8, 10, 12.</p>
<p>Nilai maksimum = 12 dan nilai minimum = 4.</p>
<p>Range = 12 - 4.</p>
<p><strong>Range = 8.</strong></p>
</div>

<h2>8. Ukuran Penyebaran Data</h2>
<p>Selain mengetahui nilai pusat data, statistika juga mempelajari seberapa jauh data tersebar. Ukuran penyebaran membantu mengetahui apakah data cenderung berdekatan atau memiliki perbedaan yang besar.</p>
<p>Salah satu ukuran penyebaran adalah varians, yaitu rata-rata kuadrat selisih setiap data terhadap mean. Simpangan baku merupakan akar kuadrat dari varians.</p>
<div class="lesson-visual">
<div class="visual-equation">Varians populasi = Σ(x - μ)² / N</div>
<div class="visual-equation">Simpangan baku = √varians</div>
<p>μ merupakan rata-rata populasi dan N merupakan jumlah seluruh data.</p>
</div>

<h2>9. Contoh Analisis Data</h2>
<div class="lesson-example">
<strong>Contoh:</strong>
<p>Diketahui data nilai: 60, 70, 70, 80, 90.</p>
<p>Mean = (60 + 70 + 70 + 80 + 90)/5 = 74.</p>
<p>Median = 70.</p>
<p>Modus = 70.</p>
<p>Range = 90 - 60 = 30.</p>
<p>Dari hasil tersebut, dapat diketahui bahwa rata-rata nilai adalah 74, nilai tengahnya 70, dan nilai yang paling sering muncul adalah 70.</p>
</div>

<h2>10. Penerapan Statistika</h2>
<p>Statistika digunakan dalam dunia pendidikan untuk menganalisis hasil belajar siswa. Dalam bidang bisnis, statistika digunakan untuk mengetahui tren penjualan dan perilaku konsumen. Dalam bidang kesehatan masyarakat, statistika dapat membantu menganalisis hasil survei dan perkembangan suatu kondisi.</p>
<p>Dengan penyajian data yang tepat, informasi yang awalnya sulit dipahami dapat menjadi lebih sederhana dan mudah dianalisis.</p>



<h2>11. Rangkuman</h2>
<ul>
<li>Statistika mempelajari pengumpulan dan analisis data.</li>
<li>Data dapat berupa kualitatif maupun kuantitatif.</li>
<li>Data dapat disajikan melalui tabel dan berbagai diagram.</li>
<li>Mean merupakan rata-rata data.</li>
<li>Median merupakan nilai tengah data yang telah diurutkan.</li>
<li>Modus merupakan nilai yang paling sering muncul.</li>
<li>Jangkauan, kuartil, varians, dan simpangan baku membantu menggambarkan penyebaran data.</li>
</ul>
HTML
            ],

            [
                'title' => 'Peluang',
                'content' => <<<'HTML'
<h2>1. Pengantar Peluang</h2>
<p>Peluang merupakan cabang matematika yang mempelajari kemungkinan terjadinya suatu peristiwa. Konsep peluang digunakan ketika hasil suatu kejadian belum dapat diketahui secara pasti.</p>
<p>Contoh sederhana peluang dapat ditemukan ketika melempar koin, melempar dadu, mengambil kartu, atau memperkirakan kemungkinan hujan berdasarkan informasi cuaca.</p>
<p>Peluang membantu mengukur seberapa besar kemungkinan suatu kejadian terjadi dibandingkan dengan seluruh hasil yang mungkin.</p>

<h2>2. Percobaan, Ruang Sampel, dan Kejadian</h2>
<table>
<thead><tr><th>Istilah</th><th>Pengertian</th><th>Contoh</th></tr></thead>
<tbody>
<tr><td>Percobaan</td><td>Proses yang menghasilkan suatu hasil.</td><td>Melempar sebuah dadu.</td></tr>
<tr><td>Ruang sampel</td><td>Seluruh hasil yang mungkin muncul.</td><td>{1, 2, 3, 4, 5, 6}.</td></tr>
<tr><td>Kejadian</td><td>Hasil atau kumpulan hasil tertentu yang diperhatikan.</td><td>Muncul angka genap.</td></tr>
<tr><td>Titik sampel</td><td>Satu hasil tertentu dari percobaan.</td><td>Muncul angka 4.</td></tr>
</tbody>
</table>

<h2>3. Pengertian Peluang Suatu Kejadian</h2>
<p>Jika setiap hasil dalam ruang sampel memiliki kemungkinan yang sama, peluang kejadian A dapat dihitung dengan membandingkan banyaknya hasil yang mendukung A dengan jumlah seluruh hasil dalam ruang sampel.</p>
<div class="lesson-visual">
<div class="visual-title">Rumus peluang</div>
<div class="visual-equation">P(A) = n(A) / n(S)</div>
<p>n(A) adalah banyak hasil yang mendukung kejadian A, sedangkan n(S) adalah banyak seluruh hasil dalam ruang sampel.</p>
</div>
<p>Nilai peluang selalu berada antara 0 dan 1.</p>
<table>
<thead><tr><th>Nilai peluang</th><th>Makna</th></tr></thead>
<tbody>
<tr><td>0</td><td>Kejadian mustahil terjadi.</td></tr>
<tr><td>0 sampai 1</td><td>Kejadian memiliki kemungkinan terjadi.</td></tr>
<tr><td>1</td><td>Kejadian pasti terjadi.</td></tr>
</tbody>
</table>

<h2>4. Peluang pada Pelemparan Koin</h2>
<p>Sebuah koin memiliki dua sisi, yaitu angka dan gambar. Jika koin dilempar satu kali, ruang sampelnya adalah {angka, gambar}.</p>
<div class="lesson-visual">
<div class="visual-title">Ruang sampel pelemparan koin</div>
<svg viewBox="0 0 340 125" width="100%" role="img" aria-label="Dua kemungkinan hasil pelemparan koin">
<circle cx="105" cy="58" r="38" fill="#f59e0b" fill-opacity=".18" stroke="#d97706" stroke-width="3"/>
<circle cx="235" cy="58" r="38" fill="#0ea5e9" fill-opacity=".15" stroke="#0284c7" stroke-width="3"/>
<g fill="currentColor" font-size="13" text-anchor="middle">
<text x="105" y="63">Angka</text><text x="235" y="63">Gambar</text>
</g>
</svg>
</div>
<div class="lesson-example">
<strong>Contoh:</strong>
<p>Tentukan peluang muncul sisi angka ketika sebuah koin dilempar satu kali.</p>
<p>Banyak hasil yang mendukung = 1.</p>
<p>Banyak seluruh hasil = 2.</p>
<p>P(angka) = 1/2.</p>
<p><strong>P(angka) = 0,5 atau 50%.</strong></p>
</div>

<h2>5. Peluang pada Pelemparan Dadu</h2>
<p>Dadu standar mempunyai enam sisi dengan angka 1 sampai 6. Setiap sisi memiliki kemungkinan yang sama untuk muncul ketika dadu dilempar secara adil.</p>
<div class="lesson-visual">
<div class="visual-title">Ruang sampel dadu</div>
<svg viewBox="0 0 340 100" width="100%" role="img" aria-label="Enam kemungkinan hasil dadu">
<g stroke="#0284c7" stroke-width="2" fill="#0ea5e9" fill-opacity=".12">
<rect x="12" y="12" width="42" height="42" rx="7"/>
<rect x="66" y="12" width="42" height="42" rx="7"/>
<rect x="120" y="12" width="42" height="42" rx="7"/>
<rect x="174" y="12" width="42" height="42" rx="7"/>
<rect x="228" y="12" width="42" height="42" rx="7"/>
<rect x="282" y="12" width="42" height="42" rx="7"/>
</g>
<g fill="currentColor" font-size="16" text-anchor="middle">
<text x="33" y="39">1</text><text x="87" y="39">2</text><text x="141" y="39">3</text>
<text x="195" y="39">4</text><text x="249" y="39">5</text><text x="303" y="39">6</text>
</g>
</svg>
</div>
<div class="lesson-example">
<strong>Contoh:</strong>
<p>Tentukan peluang muncul angka genap pada pelemparan sebuah dadu.</p>
<p>Ruang sampel = {1, 2, 3, 4, 5, 6}.</p>
<p>Angka genap = {2, 4, 6}.</p>
<p>P(genap) = 3/6.</p>
<p><strong>P(genap) = 1/2.</strong></p>
</div>

<h2>6. Komplemen Suatu Kejadian</h2>
<p>Komplemen suatu kejadian merupakan kejadian yang terjadi apabila kejadian yang diperhatikan tidak terjadi. Jika A adalah suatu kejadian, komplemennya ditulis A<sup>c</sup> atau A'.</p>
<div class="lesson-visual">
<div class="visual-equation">P(A') = 1 - P(A)</div>
</div>
<div class="lesson-example">
<strong>Contoh:</strong>
<p>Peluang muncul angka genap pada sebuah dadu adalah 1/2. Tentukan peluang tidak muncul angka genap.</p>
<p>P(A') = 1 - 1/2.</p>
<p><strong>P(A') = 1/2.</strong></p>
</div>

<h2>7. Peluang Gabungan Dua Kejadian</h2>
<p>Peluang gabungan digunakan untuk menghitung kemungkinan terjadinya kejadian A atau kejadian B. Rumusnya adalah:</p>
<div class="lesson-visual">
<div class="visual-equation">P(A ∪ B) = P(A) + P(B) - P(A ∩ B)</div>
</div>
<p>Bagian irisan dikurangkan karena hasil yang termasuk kedua kejadian telah dihitung dua kali saat peluang A dan B dijumlahkan.</p>
<div class="lesson-example">
<strong>Contoh:</strong>
<p>Pada pelemparan sebuah dadu, A adalah kejadian muncul angka genap dan B adalah kejadian muncul angka lebih dari 3.</p>
<p>A = {2, 4, 6}.</p>
<p>B = {4, 5, 6}.</p>
<p>A ∩ B = {4, 6}.</p>
<p>A ∪ B = {2, 4, 5, 6}.</p>
<p>P(A ∪ B) = 4/6 = <strong>2/3</strong>.</p>
</div>

<h2>8. Kejadian Saling Lepas</h2>
<p>Dua kejadian disebut saling lepas apabila keduanya tidak dapat terjadi secara bersamaan dalam satu percobaan. Artinya, tidak terdapat hasil yang menjadi anggota kedua kejadian tersebut.</p>
<div class="lesson-visual">
<div class="visual-equation">P(A ∩ B) = 0</div>
<div class="visual-equation">P(A ∪ B) = P(A) + P(B)</div>
</div>
<p>Contohnya, dalam satu kali pelemparan dadu, kejadian muncul angka 2 dan muncul angka 5 merupakan kejadian yang saling lepas.</p>

<h2>9. Kejadian Saling Bebas</h2>
<p>Dua kejadian disebut saling bebas apabila terjadinya satu kejadian tidak memengaruhi peluang kejadian lainnya.</p>
<div class="lesson-visual">
<div class="visual-equation">P(A ∩ B) = P(A) × P(B)</div>
</div>
<div class="lesson-example">
<strong>Contoh:</strong>
<p>Sebuah koin dilempar dua kali. Tentukan peluang muncul angka pada kedua lemparan.</p>
<p>P(angka pada lemparan pertama) = 1/2.</p>
<p>P(angka pada lemparan kedua) = 1/2.</p>
<p>P(keduanya angka) = 1/2 × 1/2.</p>
<p><strong>= 1/4 atau 25%.</strong></p>
</div>

<h2>10. Peluang Bersyarat</h2>
<p>Peluang bersyarat merupakan peluang terjadinya suatu kejadian apabila diketahui bahwa kejadian lainnya telah terjadi. Peluang bersyarat ditulis dengan simbol P(A|B), yang dibaca peluang A dengan syarat B terjadi.</p>
<div class="lesson-visual">
<div class="visual-equation">P(A|B) = P(A ∩ B) / P(B)</div>
<p>Rumus berlaku jika P(B) lebih besar dari nol.</p>
</div>
<div class="lesson-example">
<strong>Contoh:</strong>
<p>Sebuah dadu dilempar satu kali. Diketahui hasil yang muncul lebih besar dari 3. Tentukan peluang bahwa hasilnya merupakan angka genap.</p>
<p>Hasil yang mungkin setelah syarat diketahui = {4, 5, 6}.</p>
<p>Hasil yang genap = {4, 6}.</p>
<p>P(genap | lebih dari 3) = 2/3.</p>
<p><strong>Jadi, peluangnya adalah 2/3.</strong></p>
</div>

<h2>11. Penerapan Peluang dalam Kehidupan Sehari-hari</h2>
<p>Peluang digunakan dalam berbagai bidang. Dalam prakiraan cuaca, peluang membantu menyampaikan kemungkinan terjadinya hujan. Dalam bisnis, peluang digunakan untuk memperkirakan risiko dan kemungkinan keberhasilan suatu keputusan.</p>
<p>Dalam bidang teknologi dan ilmu data, konsep peluang menjadi dasar statistika inferensial, pembelajaran mesin, serta berbagai metode prediksi.</p>
<p>Walaupun peluang dapat digunakan untuk memperkirakan kemungkinan, hasil suatu kejadian acak tetap tidak dapat dipastikan hanya berdasarkan nilai peluangnya.</p>



<h2>12. Rangkuman</h2>
<ul>
<li>Peluang mempelajari kemungkinan terjadinya suatu kejadian.</li>
<li>Ruang sampel berisi seluruh hasil yang mungkin.</li>
<li>Kejadian merupakan hasil tertentu yang menjadi perhatian.</li>
<li>Peluang berada di antara 0 dan 1.</li>
<li>Komplemen menyatakan kejadian ketika suatu kejadian tidak terjadi.</li>
<li>Peluang gabungan menghitung kemungkinan A atau B terjadi.</li>
<li>Kejadian saling bebas tidak saling memengaruhi.</li>
<li>Peluang bersyarat memperhitungkan informasi bahwa kejadian lain telah terjadi.</li>
</ul>
HTML
            ],
        ];

        // Hanya membersihkan materi tambahan pada Matematika kelas 12.
        Material::where('subject_id', $subject->id)
            ->where('grade', '12')
            ->whereNotIn('title', [
                'Transformasi Geometri',
                'Statistika',
                'Peluang',
            ])
            ->delete();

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

        $this->command->info('Berhasil memperbarui 3 materi Matematika kelas 12.');
    }
}