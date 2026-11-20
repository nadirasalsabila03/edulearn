<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Material;
use App\Models\Subject;

class MatematikaKelas10Seeder extends Seeder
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
                'title' => 'Bilangan Berpangkat dan Bentuk Akar',
                'content' => <<<'HTML'
<h2>1. Pengantar</h2>
<p>Bilangan berpangkat dan bentuk akar merupakan konsep dasar matematika yang digunakan untuk menyederhanakan perhitungan. Perpangkatan berkaitan dengan perkalian berulang, sedangkan bentuk akar merupakan kebalikan dari operasi perpangkatan tertentu.</p>
<p>Konsep ini digunakan dalam berbagai bidang, seperti teknologi, ilmu pengetahuan, ekonomi, pengukuran, dan konstruksi. Contohnya adalah menghitung pertumbuhan bakteri, bunga majemuk, kapasitas penyimpanan data, serta panjang diagonal suatu bidang.</p>

<h2>2. Pengertian Bilangan Berpangkat</h2>
<p>Bilangan berpangkat adalah bentuk perkalian berulang dari suatu bilangan yang sama. Bentuk umumnya adalah:</p>
<div class="lesson-visual">
    <div class="visual-title">Bentuk umum perpangkatan</div>
    <div class="visual-equation">a<sup>n</sup> = a × a × ... × a</div>
    <p>a merupakan bilangan pokok atau basis, sedangkan n merupakan pangkat atau eksponen.</p>
</div>
<p>Contoh:</p>
<div class="lesson-example">
<strong>Contoh 1: Menghitung perpangkatan</strong>
<p>2<sup>4</sup> = 2 × 2 × 2 × 2</p>
<p>= 4 × 2 × 2</p>
<p>= 8 × 2</p>
<p><strong>= 16</strong></p>
<p>Artinya, bilangan 2 dikalikan dengan dirinya sendiri sebanyak empat kali.</p>
</div>

<h2>3. Sifat-Sifat Bilangan Berpangkat</h2>
<p>Beberapa sifat perpangkatan dapat digunakan untuk mempermudah operasi hitung tanpa harus mengalikan bilangan satu per satu.</p>
<table>
<thead><tr><th>Sifat</th><th>Rumus</th><th>Keterangan</th></tr></thead>
<tbody>
<tr><td>Perkalian</td><td>a<sup>m</sup> × a<sup>n</sup> = a<sup>m+n</sup></td><td>Pangkat dijumlahkan jika basis sama.</td></tr>
<tr><td>Pembagian</td><td>a<sup>m</sup> : a<sup>n</sup> = a<sup>m-n</sup></td><td>Pangkat dikurangkan jika basis sama dan tidak nol.</td></tr>
<tr><td>Pangkat dari pangkat</td><td>(a<sup>m</sup>)<sup>n</sup> = a<sup>m×n</sup></td><td>Kedua pangkat dikalikan.</td></tr>
<tr><td>Pangkat perkalian</td><td>(a × b)<sup>n</sup> = a<sup>n</sup> × b<sup>n</sup></td><td>Pangkat berlaku pada setiap faktor.</td></tr>
<tr><td>Pangkat nol</td><td>a<sup>0</sup> = 1</td><td>Berlaku untuk a ≠ 0.</td></tr>
<tr><td>Pangkat negatif</td><td>a<sup>-n</sup> = 1/a<sup>n</sup></td><td>Menjadi bentuk kebalikan.</td></tr>
</tbody>
</table>

<div class="lesson-example">
<strong>Contoh 2: Perkalian bilangan berpangkat</strong>
<p>Hitung 3<sup>2</sup> × 3<sup>3</sup>.</p>
<p>Karena basisnya sama, pangkat dijumlahkan:</p>
<p>3<sup>2</sup> × 3<sup>3</sup> = 3<sup>2+3</sup></p>
<p>= 3<sup>5</sup></p>
<p><strong>= 243</strong></p>
</div>

<div class="lesson-example">
<strong>Contoh 3: Pembagian bilangan berpangkat</strong>
<p>Hitung 5<sup>4</sup> : 5<sup>2</sup>.</p>
<p>5<sup>4</sup> : 5<sup>2</sup> = 5<sup>4-2</sup></p>
<p>= 5<sup>2</sup></p>
<p><strong>= 25</strong></p>
</div>

<div class="lesson-example">
<strong>Contoh 4: Pangkat dari pangkat</strong>
<p>Sederhanakan (2<sup>3</sup>)<sup>2</sup>.</p>
<p>(2<sup>3</sup>)<sup>2</sup> = 2<sup>3×2</sup></p>
<p>= 2<sup>6</sup></p>
<p><strong>= 64</strong></p>
</div>

<h2>4. Pangkat Nol, Negatif, dan Pecahan</h2>
<p>Pangkat nol memiliki hasil satu selama bilangan pokok bukan nol. Pangkat negatif menunjukkan kebalikan dari bentuk pangkat positif. Sementara itu, pangkat pecahan berhubungan dengan operasi akar.</p>
<table>
<thead><tr><th>Bentuk</th><th>Aturan</th><th>Contoh</th></tr></thead>
<tbody>
<tr><td>Pangkat nol</td><td>a<sup>0</sup> = 1</td><td>7<sup>0</sup> = 1</td></tr>
<tr><td>Pangkat negatif</td><td>a<sup>-n</sup> = 1/a<sup>n</sup></td><td>2<sup>-3</sup> = 1/8</td></tr>
<tr><td>Pangkat setengah</td><td>a<sup>1/2</sup> = √a</td><td>25<sup>1/2</sup> = 5</td></tr>
<tr><td>Pangkat sepertiga</td><td>a<sup>1/3</sup> = ∛a</td><td>64<sup>1/3</sup> = 4</td></tr>
</tbody>
</table>
<div class="lesson-example">
<strong>Contoh 5: Pangkat negatif</strong>
<p>Hitung 3<sup>-2</sup>.</p>
<p>3<sup>-2</sup> = 1/3<sup>2</sup></p>
<p>= 1/9.</p>
<p>Jadi, hasilnya adalah <strong>1/9</strong>, bukan -9.</p>
</div>

<h2>5. Pengertian Bentuk Akar</h2>
<p>Bentuk akar adalah bentuk bilangan yang menggunakan simbol akar. Akar kuadrat dari suatu bilangan merupakan bilangan yang jika dikuadratkan akan menghasilkan bilangan di dalam tanda akar.</p>
<div class="lesson-visual">
<div class="visual-title">Hubungan perpangkatan dan akar</div>
<div class="visual-equation">5<sup>2</sup> = 25</div>
<div class="visual-equation">√25 = 5</div>
<p>Operasi akar merupakan kebalikan dari perpangkatan.</p>
</div>
<p>Contoh akar kuadrat sempurna:</p>
<table>
<thead><tr><th>Bilangan</th><th>Akar kuadrat</th></tr></thead>
<tbody>
<tr><td>√4</td><td>2</td></tr>
<tr><td>√9</td><td>3</td></tr>
<tr><td>√16</td><td>4</td></tr>
<tr><td>√25</td><td>5</td></tr>
<tr><td>√36</td><td>6</td></tr>
<tr><td>√49</td><td>7</td></tr>
<tr><td>√64</td><td>8</td></tr>
<tr><td>√81</td><td>9</td></tr>
<tr><td>√100</td><td>10</td></tr>
</tbody>
</table>

<h2>6. Menyederhanakan Bentuk Akar</h2>
<p>Bentuk akar dapat disederhanakan dengan memisahkan bilangan di dalam akar menjadi perkalian yang salah satu faktornya merupakan kuadrat sempurna.</p>
<div class="lesson-example">
<strong>Contoh 6: Sederhanakan √72.</strong>
<p>Langkah 1: Tentukan faktor kuadrat sempurna dari 72.</p>
<p>72 = 36 × 2.</p>
<p>Langkah 2: Pisahkan bentuk akar.</p>
<p>√72 = √36 × √2.</p>
<p>Langkah 3: Hitung akar dari 36.</p>
<p>√72 = 6√2.</p>
<p><strong>Jadi, bentuk sederhana √72 adalah 6√2.</strong></p>
</div>
<div class="lesson-example">
<strong>Contoh 7: Sederhanakan √200.</strong>
<p>√200 = √(100 × 2)</p>
<p>= √100 × √2</p>
<p><strong>= 10√2</strong></p>
</div>

<h2>7. Operasi Hitung Bentuk Akar</h2>
<p>Penjumlahan dan pengurangan bentuk akar hanya dapat langsung dilakukan jika bentuk akarnya sejenis. Koefisien dijumlahkan atau dikurangkan, sedangkan bentuk akarnya tetap.</p>
<div class="lesson-example">
<strong>Contoh 8: Penjumlahan bentuk akar</strong>
<p>3√2 + 5√2 = (3 + 5)√2</p>
<p><strong>= 8√2</strong></p>
</div>
<div class="lesson-example">
<strong>Contoh 9: Pengurangan bentuk akar</strong>
<p>7√3 - 2√3 = (7 - 2)√3</p>
<p><strong>= 5√3</strong></p>
</div>
<p>Pada perkalian, bilangan di dalam akar dapat dikalikan. Pada pembagian, bentuk akar dapat dibagi jika memenuhi aturan operasi akar.</p>
<div class="lesson-example">
<strong>Contoh 10: Perkalian bentuk akar</strong>
<p>√3 × √12 = √36</p>
<p><strong>= 6</strong></p>
</div>
<div class="lesson-example">
<strong>Contoh 11: Pembagian bentuk akar</strong>
<p>√48 : √3 = √(48/3)</p>
<p>= √16</p>
<p><strong>= 4</strong></p>
</div>

<h2>8. Merasionalkan Penyebut</h2>
<p>Merasionalkan penyebut adalah mengubah bentuk pecahan yang memiliki akar pada penyebut menjadi pecahan dengan penyebut rasional. Cara ini dilakukan dengan mengalikan pembilang dan penyebut menggunakan bentuk akar yang sesuai.</p>
<div class="lesson-example">
<strong>Contoh 12:</strong>
<p>Sederhanakan 2/√3.</p>
<p>Kalikan pembilang dan penyebut dengan √3:</p>
<p>(2/√3) × (√3/√3) = 2√3/3.</p>
<p><strong>Hasil akhirnya adalah 2√3/3.</strong></p>
</div>

<h2>9. Penerapan dalam Kehidupan Sehari-hari</h2>
<p>Bilangan berpangkat digunakan untuk menyatakan pertumbuhan berulang, misalnya pertumbuhan populasi atau perhitungan bunga majemuk. Dalam teknologi, perpangkatan digunakan untuk menyatakan kapasitas penyimpanan berbasis satuan tertentu.</p>
<p>Bentuk akar digunakan dalam pengukuran panjang diagonal, jarak, dan perhitungan geometri. Salah satu penerapannya adalah menentukan diagonal persegi dengan Teorema Pythagoras.</p>
<div class="lesson-example">
<strong>Contoh 13: Diagonal persegi</strong>
<p>Sebuah persegi memiliki sisi 4 cm. Tentukan panjang diagonalnya.</p>
<p>d = √(4² + 4²)</p>
<p>= √(16 + 16)</p>
<p>= √32</p>
<p><strong>= 4√2 cm</strong></p>
</div>

<h2>10. Rangkuman</h2>
<ul>
<li>Bilangan berpangkat merupakan perkalian berulang dari bilangan yang sama.</li>
<li>Basis adalah bilangan pokok dan eksponen adalah pangkat.</li>
<li>Sifat perpangkatan membantu menyederhanakan operasi hitung.</li>
<li>Pangkat negatif menunjukkan bentuk kebalikan.</li>
<li>Pangkat pecahan berhubungan dengan bentuk akar.</li>
<li>Bentuk akar dapat disederhanakan menggunakan faktor kuadrat sempurna.</li>
<li>Penjumlahan akar dilakukan pada bentuk akar sejenis.</li>
<li>Konsep perpangkatan dan akar digunakan dalam pengukuran, teknologi, serta perhitungan ekonomi.</li>
</ul>
HTML
            ],

            [
                'title' => 'Persamaan dan Pertidaksamaan Linear',
                'content' => <<<'HTML'
<h2>1. Pengantar</h2>
<p>Persamaan dan pertidaksamaan linear merupakan konsep aljabar yang digunakan untuk menyatakan hubungan antara bilangan dan variabel. Konsep ini membantu menyelesaikan persoalan yang melibatkan nilai yang belum diketahui, batas jumlah, serta hubungan antara dua besaran.</p>
<p>Dalam kehidupan sehari-hari, konsep ini digunakan untuk menghitung harga barang, menentukan jumlah pembelian, mengatur anggaran, dan memperkirakan batas penggunaan sumber daya.</p>

<h2>2. Pengertian Persamaan Linear</h2>
<p>Persamaan linear adalah kalimat matematika yang memiliki tanda sama dengan (=) dan variabel dengan pangkat tertinggi satu. Variabel merupakan lambang yang digunakan untuk mewakili nilai yang belum diketahui.</p>
<div class="lesson-visual">
<div class="visual-title">Contoh persamaan linear</div>
<div class="visual-equation">2x + 4 = 10</div>
<p>Huruf x merupakan variabel yang nilainya harus ditentukan.</p>
</div>

<h2>3. Unsur-Unsur Persamaan Linear</h2>
<table>
<thead><tr><th>Unsur</th><th>Pengertian</th><th>Contoh pada 3x + 5 = 20</th></tr></thead>
<tbody>
<tr><td>Variabel</td><td>Lambang nilai yang belum diketahui.</td><td>x</td></tr>
<tr><td>Koefisien</td><td>Angka yang mengalikan variabel.</td><td>3</td></tr>
<tr><td>Konstanta</td><td>Bilangan tanpa variabel.</td><td>5 dan 20</td></tr>
<tr><td>Ruas kiri</td><td>Bagian sebelum tanda sama dengan.</td><td>3x + 5</td></tr>
<tr><td>Ruas kanan</td><td>Bagian setelah tanda sama dengan.</td><td>20</td></tr>
</tbody>
</table>

<h2>4. Persamaan Linear Satu Variabel</h2>
<p>Persamaan linear satu variabel (PLSV) adalah persamaan yang hanya memiliki satu jenis variabel dengan pangkat tertinggi satu. Tujuan penyelesaiannya adalah menemukan nilai variabel yang membuat kedua ruas bernilai sama.</p>
<p>Prinsip utama penyelesaian adalah menjaga keseimbangan persamaan. Operasi yang dilakukan pada satu ruas harus dilakukan juga pada ruas lainnya.</p>
<div class="lesson-example">
<strong>Contoh 1: Menentukan nilai variabel</strong>
<p>Tentukan nilai x dari 3x + 6 = 18.</p>
<p>3x + 6 = 18</p>
<p>3x = 18 - 6</p>
<p>3x = 12</p>
<p>x = 12/3</p>
<p><strong>x = 4</strong></p>
<p>Pemeriksaan: 3(4) + 6 = 18. Hasilnya benar.</p>
</div>
<div class="lesson-example">
<strong>Contoh 2: Persamaan dengan tanda kurung</strong>
<p>Tentukan x dari 2(x + 3) = 14.</p>
<p>2x + 6 = 14</p>
<p>2x = 14 - 6</p>
<p>2x = 8</p>
<p><strong>x = 4</strong></p>
</div>
<div class="lesson-example">
<strong>Contoh 3: Variabel pada kedua ruas</strong>
<p>Tentukan x dari 5x - 4 = 2x + 8.</p>
<p>5x - 2x = 8 + 4</p>
<p>3x = 12</p>
<p><strong>x = 4</strong></p>
</div>

<h2>5. Persamaan Linear Dua Variabel</h2>
<p>Persamaan linear dua variabel (PLDV) adalah persamaan yang memiliki dua variabel dengan pangkat tertinggi satu. Bentuk umumnya adalah:</p>
<div class="lesson-visual">
<div class="visual-equation">ax + by = c</div>
<p>a dan b merupakan koefisien, x dan y merupakan variabel, sedangkan c adalah konstanta.</p>
</div>
<p>Satu persamaan linear dua variabel biasanya memiliki banyak pasangan penyelesaian. Setiap pasangan nilai x dan y yang memenuhi persamaan merupakan penyelesaian.</p>
<div class="lesson-example">
<strong>Contoh 4:</strong>
<p>Diketahui x + y = 6.</p>
<p>Jika x = 2, maka y = 4.</p>
<p>Jika x = 3, maka y = 3.</p>
<p>Jika x = 4, maka y = 2.</p>
<p>Pasangan (2,4), (3,3), dan (4,2) semuanya memenuhi persamaan.</p>
</div>

<h2>6. Sistem Persamaan Linear Dua Variabel</h2>

<p>Sistem persamaan linear dua variabel (SPLDV) terdiri atas dua persamaan linear yang memiliki dua variabel sama. Penyelesaiannya adalah pasangan nilai yang memenuhi kedua persamaan sekaligus.</p>

<p>Metode yang umum digunakan adalah metode eliminasi, substitusi, dan grafik.</p>

<div class="lesson-example">
    <strong>Contoh 5: Metode eliminasi dan substitusi</strong>
    <p>Diketahui:</p>
    <p>x + y = 7</p>
    <p>x - y = 1</p>
    <p>Jumlahkan kedua persamaan:</p>
    <p>2x = 8, sehingga x = 4.</p>
    <p>Substitusikan x = 4 ke persamaan pertama:</p>
    <p>4 + y = 7, sehingga y = 3.</p>
    <p><strong>Jadi, penyelesaiannya adalah x = 4 dan y = 3.</strong></p>
</div>

<p><strong>Metode penyelesaian SPLDV</strong></p>

<table style="width:100%; border-collapse:collapse;">
    <thead>
        <tr>
            <th style="text-align:left !important;">Metode</th>
            <th style="text-align:left !important;">Prinsip</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="text-align:left !important;">Eliminasi</td>
            <td style="text-align:left !important;">Menghilangkan salah satu variabel dengan operasi penjumlahan atau pengurangan.</td>
        </tr>
        <tr>
            <td style="text-align:left !important;">Substitusi</td>
            <td style="text-align:left !important;">Mengganti variabel dengan bentuk yang setara dari persamaan lain.</td>
        </tr>
        <tr>
            <td style="text-align:left !important;">Grafik</td>
            <td style="text-align:left !important;">Menentukan titik potong dua garis pada bidang koordinat.</td>
        </tr>
    </tbody>
</table>

<h2>7. Pengertian Pertidaksamaan Linear</h2>
<p>Pertidaksamaan linear menyatakan hubungan perbandingan antara dua bentuk aljabar. Berbeda dengan persamaan yang menggunakan tanda sama dengan, pertidaksamaan menggunakan tanda berikut:</p>
<table>
<thead><tr><th>Simbol</th><th>Arti</th><th>Contoh</th></tr></thead>
<tbody>
<tr><td>&lt;</td><td>Kurang dari</td><td>x &lt; 5</td></tr>
<tr><td>&gt;</td><td>Lebih dari</td><td>x &gt; 3</td></tr>
<tr><td>≤</td><td>Kurang dari atau sama dengan</td><td>x ≤ 7</td></tr>
<tr><td>≥</td><td>Lebih dari atau sama dengan</td><td>x ≥ 2</td></tr>
</tbody>
</table>

<h2>8. Menyelesaikan Pertidaksamaan Linear</h2>
<p>Penyelesaian pertidaksamaan dilakukan dengan prinsip yang hampir sama seperti persamaan linear. Namun, terdapat aturan penting: apabila kedua ruas dikalikan atau dibagi dengan bilangan negatif, arah tanda pertidaksamaan harus dibalik.</p>
<div class="lesson-example">
<strong>Contoh 6: Pertidaksamaan sederhana</strong>
<p>Tentukan penyelesaian 2x - 4 &gt; 6.</p>
<p>2x - 4 &gt; 6</p>
<p>2x &gt; 6 + 4</p>
<p>2x &gt; 10</p>
<p><strong>x &gt; 5</strong></p>
<p>Artinya, semua bilangan yang lebih besar dari 5 merupakan penyelesaian.</p>
</div>
<div class="lesson-example">
<strong>Contoh 7: Membagi dengan bilangan negatif</strong>
<p>-2x &gt; 8</p>
<p>Bagi kedua ruas dengan -2. Karena dibagi bilangan negatif, tanda pertidaksamaan dibalik.</p>
<p><strong>x &lt; -4</strong></p>
</div>

<h2>9. Grafik Pertidaksamaan pada Garis Bilangan</h2>
<p>Himpunan penyelesaian dapat digambarkan pada garis bilangan. Titik kosong digunakan untuk tanda kurang dari atau lebih dari. Titik penuh digunakan untuk tanda kurang dari atau sama dengan dan lebih dari atau sama dengan.</p>
<div class="lesson-visual">
<div class="visual-title">Ilustrasi x &gt; 5</div>
<svg viewBox="0 0 340 100" width="100%" role="img" aria-label="Garis bilangan x lebih besar dari lima">
<line x1="20" y1="43" x2="320" y2="43" stroke="currentColor" stroke-width="2"/>
<path d="M310 36 L320 43 L310 50" fill="none" stroke="currentColor" stroke-width="2"/>
<line x1="170" y1="43" x2="310" y2="43" stroke="#16a34a" stroke-width="5"/>
<circle cx="170" cy="43" r="7" fill="white" stroke="#16a34a" stroke-width="3"/>
<g fill="currentColor" font-size="12" text-anchor="middle">
<text x="30" y="68">1</text><text x="100" y="68">3</text><text x="170" y="68">5</text><text x="240" y="68">7</text><text x="310" y="68">9</text>
</g>
</svg>
<p>Titik kosong pada angka 5 menunjukkan angka 5 tidak termasuk penyelesaian. Garis ke kanan menunjukkan nilai yang lebih besar dari 5.</p>
</div>

<h2>10. Penerapan dalam Kehidupan Sehari-hari</h2>
<p>Persamaan linear dapat digunakan untuk menentukan harga barang berdasarkan jumlah dan total pembayaran. Pertidaksamaan linear digunakan untuk menyatakan batas, misalnya batas uang belanja, kapasitas tempat, atau jumlah barang yang dapat dibeli.</p>
<div class="lesson-example">
<strong>Contoh 8: Mengatur anggaran</strong>
<p>Harga satu buku adalah Rp10.000. Seseorang memiliki uang Rp50.000. Jika x menyatakan jumlah buku yang dibeli, maka:</p>
<p>10.000x ≤ 50.000</p>
<p>x ≤ 5</p>
<p><strong>Jadi, jumlah buku paling banyak adalah 5 buah.</strong></p>
</div>
<div class="lesson-example">
<strong>Contoh 9: Harga dua barang</strong>
<p>Harga satu pensil adalah x rupiah dan harga satu buku adalah y rupiah. Jika dua pensil dan satu buku berharga Rp14.000, maka model matematikanya:</p>
<p>2x + y = 14.000.</p>
<p>Model tersebut dapat digunakan bersama informasi lain untuk menentukan harga masing-masing barang.</p>
</div>


<h2>11. Rangkuman</h2>
<ul>
<li>Persamaan linear menggunakan tanda sama dengan (=).</li>
<li>Variabel mewakili nilai yang belum diketahui.</li>
<li>Persamaan linear dapat memiliki satu atau dua variabel.</li>
<li>SPLDV dapat diselesaikan menggunakan eliminasi, substitusi, atau grafik.</li>
<li>Pertidaksamaan linear menggunakan tanda perbandingan.</li>
<li>Tanda pertidaksamaan dibalik ketika kedua ruas dikalikan atau dibagi dengan bilangan negatif.</li>
<li>Konsep ini berguna dalam perhitungan harga, anggaran, dan penentuan batas nilai.</li>
</ul>
HTML
            ],

            [
                'title' => 'Trigonometri Dasar',
                'content' => <<<'HTML'
<h2>1. Pengantar</h2>
<p>Trigonometri merupakan cabang matematika yang mempelajari hubungan antara sudut dan panjang sisi pada segitiga. Konsep ini penting dalam geometri dan digunakan dalam arsitektur, teknik sipil, astronomi, pemetaan, navigasi, dan pengukuran.</p>
<p>Melalui trigonometri, seseorang dapat memperkirakan tinggi bangunan, jarak objek, dan kemiringan suatu bidang tanpa harus mengukur seluruh bagian objek secara langsung.</p>

<h2>2. Sudut dan Segitiga Siku-Siku</h2>
<p>Segitiga siku-siku adalah segitiga yang memiliki satu sudut sebesar 90 derajat. Segitiga ini memiliki tiga sisi, yaitu sisi miring, sisi depan, dan sisi samping terhadap sudut yang diamati.</p>
<div class="lesson-visual">
<div class="visual-title">Bagian-bagian segitiga siku-siku</div>
<svg viewBox="0 0 340 215" width="100%" role="img" aria-label="Segitiga siku-siku dengan sisi depan, samping, dan miring">
<path d="M55 165 L275 165 L275 35 Z" fill="#0ea5e9" fill-opacity="0.10" stroke="#0284c7" stroke-width="3"/>
<path d="M258 165 L258 148 L275 148" fill="none" stroke="currentColor" stroke-width="2"/>
<path d="M95 165 A40 40 0 0 0 90 143" fill="none" stroke="#16a34a" stroke-width="2"/>
<g fill="currentColor" font-size="12">
<text x="140" y="185">Sisi samping</text>
<text x="282" y="105">Sisi depan</text>
<text x="130" y="83">Sisi miring</text>
<text x="92" y="154">θ</text>
</g>
</svg>
<p>Sisi miring selalu berada di depan sudut 90 derajat. Sisi depan dan samping ditentukan berdasarkan sudut acuan yang dipilih.</p>
</div>

<h2>3. Perbandingan Trigonometri</h2>
<p>Tiga perbandingan trigonometri dasar adalah sinus, cosinus, dan tangen.</p>
<table>
<thead><tr><th>Perbandingan</th><th>Rumus</th><th>Hubungan sisi</th></tr></thead>
<tbody>
<tr><td>Sinus (sin)</td><td>sin θ = depan / miring</td><td>Sisi depan dibanding sisi miring.</td></tr>
<tr><td>Cosinus (cos)</td><td>cos θ = samping / miring</td><td>Sisi samping dibanding sisi miring.</td></tr>
<tr><td>Tangen (tan)</td><td>tan θ = depan / samping</td><td>Sisi depan dibanding sisi samping.</td></tr>
</tbody>
</table>
<p>Simbol θ (theta) digunakan untuk menyatakan besar sudut yang dihitung. Pemilihan sudut acuan menentukan sisi depan dan sisi samping.</p>

<h2>4. Hubungan Sinus, Cosinus, dan Tangen</h2>
<p>Ketiga perbandingan tersebut memiliki hubungan matematis yang dapat digunakan untuk menyederhanakan perhitungan.</p>
<div class="lesson-visual">
<div class="visual-title">Identitas dasar trigonometri</div>
<div class="visual-equation">sin² θ + cos² θ = 1</div>
<div class="visual-equation">tan θ = sin θ / cos θ</div>
<p>Identitas ini berlaku pada sudut yang nilai perbandingannya terdefinisi.</p>
</div>

<h2>5. Sudut Istimewa</h2>
<p>Sudut istimewa merupakan sudut yang memiliki nilai sinus, cosinus, dan tangen khusus. Nilai ini sering digunakan untuk mempermudah perhitungan tanpa kalkulator.</p>
<table>
<thead><tr><th>Sudut</th><th>Sinus</th><th>Cosinus</th><th>Tangen</th></tr></thead>
<tbody>
<tr><td>0°</td><td>0</td><td>1</td><td>0</td></tr>
<tr><td>30°</td><td>1/2</td><td>√3/2</td><td>√3/3</td></tr>
<tr><td>45°</td><td>√2/2</td><td>√2/2</td><td>1</td></tr>
<tr><td>60°</td><td>√3/2</td><td>1/2</td><td>√3</td></tr>
<tr><td>90°</td><td>1</td><td>0</td><td>Tidak terdefinisi</td></tr>
</tbody>
</table>

<h2>6. Contoh Perhitungan Sinus</h2>
<div class="lesson-example">
<strong>Contoh 1:</strong>
<p>Sebuah segitiga siku-siku memiliki sisi depan 3 cm dan sisi miring 5 cm. Tentukan nilai sinus sudutnya.</p>
<p>sin θ = sisi depan / sisi miring</p>
<p>sin θ = 3/5</p>
<p><strong>sin θ = 0,6</strong></p>
</div>

<h2>7. Contoh Perhitungan Cosinus</h2>
<div class="lesson-example">
<strong>Contoh 2:</strong>
<p>Sebuah segitiga siku-siku memiliki sisi samping 4 cm dan sisi miring 5 cm.</p>
<p>cos θ = sisi samping / sisi miring</p>
<p>cos θ = 4/5</p>
<p><strong>cos θ = 0,8</strong></p>
</div>

<h2>8. Contoh Perhitungan Tangen</h2>
<div class="lesson-example">
<strong>Contoh 3:</strong>
<p>Sebuah segitiga siku-siku memiliki sisi depan 6 cm dan sisi samping 8 cm.</p>
<p>tan θ = sisi depan / sisi samping</p>
<p>tan θ = 6/8</p>
<p><strong>tan θ = 0,75</strong></p>
</div>

<h2>9. Teorema Pythagoras dan Trigonometri</h2>
<p>Teorema Pythagoras menjelaskan hubungan antara ketiga sisi segitiga siku-siku. Jika sisi siku-sikunya adalah a dan b, sedangkan sisi miringnya c, maka:</p>
<div class="lesson-visual">
<div class="visual-equation">a² + b² = c²</div>
</div>
<div class="lesson-example">
<strong>Contoh 4:</strong>
<p>Sebuah segitiga siku-siku memiliki sisi 6 cm dan 8 cm. Tentukan sisi miringnya.</p>
<p>c² = 6² + 8²</p>
<p>c² = 36 + 64 = 100</p>
<p>c = √100</p>
<p><strong>c = 10 cm</strong></p>
</div>

<h2>10. Sudut Elevasi dan Depresi</h2>
<p>Sudut elevasi adalah sudut antara garis horizontal pengamat dan garis pandang menuju objek yang lebih tinggi. Sudut depresi adalah sudut antara garis horizontal pengamat dan garis pandang menuju objek yang lebih rendah.</p>
<p>Keduanya dapat digunakan untuk memperkirakan tinggi atau jarak suatu objek dengan bantuan perbandingan trigonometri.</p>
<div class="lesson-visual">
<div class="visual-title">Ilustrasi pengukuran tinggi gedung</div>
<svg viewBox="0 0 340 205" width="100%" role="img" aria-label="Ilustrasi sudut elevasi untuk mengukur tinggi gedung">
<path d="M35 165 L305 165" stroke="currentColor" stroke-width="2"/>
<rect x="265" y="45" width="35" height="120" fill="#0ea5e9" fill-opacity="0.18" stroke="#0284c7" stroke-width="2"/>
<path d="M65 165 L282 45" stroke="#16a34a" stroke-width="2" stroke-dasharray="5 4"/>
<path d="M105 165 A40 40 0 0 0 100 145" stroke="#16a34a" stroke-width="2" fill="none"/>
<g fill="currentColor" font-size="12">
<text x="74" y="151">θ</text>
<text x="150" y="183">Jarak horizontal</text>
<text x="304" y="100">Tinggi</text>
<text x="35" y="155">Pengamat</text>
<text x="260" y="34">Gedung</text>
</g>
</svg>
<p>Sudut elevasi dan jarak horizontal dapat digunakan untuk memperkirakan tinggi gedung dengan konsep tangen.</p>
</div>
<div class="lesson-example">
<strong>Contoh 5: Menghitung tinggi gedung</strong>
<p>Seseorang berdiri sejauh 10 meter dari gedung. Sudut elevasi menuju puncak gedung adalah 45°. Tinggi mata pengamat diabaikan.</p>
<p>tan 45° = tinggi gedung / 10</p>
<p>1 = tinggi gedung / 10</p>
<p><strong>Tinggi gedung = 10 meter.</strong></p>
</div>

<h2>11. Penerapan Trigonometri</h2>
<p>Trigonometri digunakan dalam pembangunan gedung, pembuatan jalan, pengukuran tanah, navigasi, dan astronomi. Dalam teknik sipil, konsep ini membantu menghitung kemiringan atap, panjang rangka, dan tinggi bangunan.</p>
<p>Dalam navigasi, sudut dan jarak dapat digunakan untuk menentukan posisi atau arah perjalanan. Dalam kehidupan sehari-hari, trigonometri juga membantu memperkirakan tinggi pohon atau tiang tanpa mengukurnya secara langsung.</p>


<h2>12. Rangkuman</h2>
<ul>
<li>Trigonometri mempelajari hubungan sudut dan panjang sisi segitiga.</li>
<li>Segitiga siku-siku memiliki sisi depan, samping, dan miring.</li>
<li>Sinus adalah perbandingan sisi depan dengan sisi miring.</li>
<li>Cosinus adalah perbandingan sisi samping dengan sisi miring.</li>
<li>Tangen adalah perbandingan sisi depan dengan sisi samping.</li>
<li>Sudut istimewa membantu mempermudah perhitungan.</li>
<li>Teorema Pythagoras menghubungkan panjang ketiga sisi segitiga siku-siku.</li>
<li>Trigonometri digunakan untuk mengukur tinggi, jarak, dan kemiringan.</li>
</ul>
HTML
            ],
        ];

        Material::where('subject_id', $subject->id)
            ->where('grade', '10')
            ->whereNotIn('title', [
                'Bilangan Berpangkat dan Bentuk Akar',
                'Persamaan dan Pertidaksamaan Linear',
                'Trigonometri Dasar',
            ])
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

        $this->command->info('Berhasil memperbarui 3 materi Matematika kelas 10.');
    }
}