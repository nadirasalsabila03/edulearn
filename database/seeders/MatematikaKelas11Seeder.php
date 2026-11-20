<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Material;
use App\Models\Subject;

class MatematikaKelas11Seeder extends Seeder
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
                'title' => 'Matriks',
                'content' => <<<'HTML'
<h2>1. Pengantar Matriks</h2>
<p>Matriks merupakan susunan bilangan, simbol, atau ekspresi matematika yang disusun dalam baris dan kolom serta dituliskan di dalam tanda kurung. Matriks digunakan untuk menyajikan data secara terstruktur sehingga lebih mudah dibaca, dibandingkan, dan diolah.</p>
<p>Dalam kehidupan sehari-hari, matriks dapat digunakan untuk menyusun data nilai siswa, jumlah penjualan, data penduduk, hingga pengolahan gambar dalam komputer.</p>

<h2>2. Pengertian dan Ordo Matriks</h2>
<p>Ordo matriks menyatakan ukuran matriks berdasarkan banyaknya baris dan kolom. Ordo ditulis dalam bentuk m × n, dengan m menunjukkan jumlah baris dan n menunjukkan jumlah kolom.</p>
<div class="lesson-visual">
<div class="visual-title">Contoh matriks berordo 2 × 3</div>
<div class="visual-equation">A = [ 2 &nbsp; 4 &nbsp; 6 ]<br>[ 1 &nbsp; 3 &nbsp; 5 ]</div>
<p>Matriks tersebut mempunyai 2 baris dan 3 kolom.</p>
</div>
<p>Setiap bilangan dalam matriks disebut elemen matriks. Elemen biasanya dinyatakan dengan simbol a<sub>ij</sub>, dengan i menunjukkan posisi baris dan j menunjukkan posisi kolom.</p>

<h2>3. Jenis-Jenis Matriks</h2>
<table>
<thead><tr><th>Jenis</th><th>Pengertian</th><th>Contoh</th></tr></thead>
<tbody>
<tr><td>Matriks baris</td><td>Hanya memiliki satu baris.</td><td>[2 4 6]</td></tr>
<tr><td>Matriks kolom</td><td>Hanya memiliki satu kolom.</td><td>[2; 4; 6]</td></tr>
<tr><td>Matriks persegi</td><td>Jumlah baris sama dengan jumlah kolom.</td><td>2 × 2 atau 3 × 3</td></tr>
<tr><td>Matriks nol</td><td>Seluruh elemennya bernilai nol.</td><td>[0 0; 0 0]</td></tr>
<tr><td>Matriks identitas</td><td>Elemen diagonal utama bernilai satu, lainnya nol.</td><td>[1 0; 0 1]</td></tr>
<tr><td>Matriks diagonal</td><td>Elemen di luar diagonal utama bernilai nol.</td><td>[2 0; 0 3]</td></tr>
</tbody>
</table>

<h2>4. Kesamaan Dua Matriks</h2>
<p>Dua matriks dikatakan sama apabila memiliki ordo yang sama dan seluruh elemen yang bersesuaian mempunyai nilai yang sama.</p>
<div class="lesson-example">
<strong>Contoh:</strong>
<p>A = [2 3; 4 5]</p>
<p>B = [2 3; 4 5]</p>
<p>Matriks A sama dengan matriks B karena memiliki ordo yang sama dan setiap elemen pada posisi bersesuaian bernilai sama.</p>
</div>

<h2>5. Transpose Matriks</h2>
<p>Transpose matriks adalah perubahan baris menjadi kolom dan kolom menjadi baris. Transpose matriks A ditulis A<sup>T</sup>.</p>
<div class="lesson-visual">
<div class="visual-equation">A = [1 2 3; 4 5 6]</div>
<div class="visual-equation">A<sup>T</sup> = [1 4; 2 5; 3 6]</div>
</div>
<p>Jika matriks A berordo 2 × 3, maka transpose-nya berordo 3 × 2.</p>

<h2>6. Penjumlahan dan Pengurangan Matriks</h2>
<p>Penjumlahan dan pengurangan matriks dilakukan dengan mengoperasikan elemen-elemen yang menempati posisi sama. Kedua matriks harus memiliki ordo yang sama.</p>
<div class="lesson-example">
<strong>Contoh penjumlahan:</strong>
<p>A = [1 2; 3 4]</p>
<p>B = [5 6; 7 8]</p>
<p>A + B = [1+5 &nbsp; 2+6; 3+7 &nbsp; 4+8]</p>
<p><strong>A + B = [6 8; 10 12]</strong></p>
</div>
<div class="lesson-example">
<strong>Contoh pengurangan:</strong>
<p>A = [8 7; 6 5]</p>
<p>B = [2 3; 1 4]</p>
<p>A - B = [8-2 &nbsp; 7-3; 6-1 &nbsp; 5-4]</p>
<p><strong>A - B = [6 4; 5 1]</strong></p>
</div>

<h2>7. Perkalian Matriks dengan Skalar</h2>
<p>Perkalian matriks dengan skalar dilakukan dengan mengalikan setiap elemen matriks dengan bilangan tersebut.</p>
<div class="lesson-example">
<strong>Contoh:</strong>
<p>Diketahui A = [1 2; 3 4]. Tentukan 3A.</p>
<p>3A = [3×1 &nbsp; 3×2; 3×3 &nbsp; 3×4]</p>
<p><strong>3A = [3 6; 9 12]</strong></p>
</div>

<h2>8. Perkalian Matriks</h2>
<p>Perkalian matriks memiliki aturan yang berbeda dengan penjumlahan. Banyak kolom pada matriks pertama harus sama dengan banyak baris pada matriks kedua.</p>
<p>Jika matriks A berordo m × n dan matriks B berordo n × p, maka hasil perkalian AB memiliki ordo m × p.</p>
<div class="lesson-example">
<strong>Contoh perkalian:</strong>
<p>A = [1 2; 3 4]</p>
<p>B = [2 0; 1 2]</p>
<p>AB = [(1×2)+(2×1) &nbsp; (1×0)+(2×2); (3×2)+(4×1) &nbsp; (3×0)+(4×2)]</p>
<p><strong>AB = [4 4; 10 8]</strong></p>
</div>
<p>Perlu diperhatikan bahwa perkalian matriks pada umumnya tidak bersifat komutatif. Artinya, AB belum tentu sama dengan BA.</p>

<h2>9. Determinan Matriks Ordo 2 × 2</h2>
<p>Determinan adalah nilai khusus yang dapat dihitung dari matriks persegi. Determinan matriks ordo 2 × 2 dihitung dengan mengalikan elemen diagonal utama, kemudian dikurangi hasil perkalian diagonal lainnya.</p>
<div class="lesson-visual">
<div class="visual-title">Rumus determinan</div>
<div class="visual-equation">A = [ a &nbsp; b ]<br>[ c &nbsp; d ]</div>
<div class="visual-equation">det(A) = ad - bc</div>
</div>
<div class="lesson-example">
<strong>Contoh:</strong>
<p>A = [2 3; 4 5]</p>
<p>det(A) = (2 × 5) - (3 × 4)</p>
<p>= 10 - 12</p>
<p><strong>= -2</strong></p>
</div>

<h2>10. Invers Matriks Ordo 2 × 2</h2>
<p>Invers matriks merupakan matriks yang apabila dikalikan dengan matriks asal menghasilkan matriks identitas. Invers hanya ada apabila determinan matriks tidak sama dengan nol.</p>
<div class="lesson-visual">
<div class="visual-title">Rumus invers matriks</div>
<div class="visual-equation">A⁻¹ = 1/(ad-bc) × [ d &nbsp; -b ]<br>[ -c &nbsp; a ]</div>
</div>
<div class="lesson-example">
<strong>Contoh:</strong>
<p>A = [2 1; 1 1]</p>
<p>det(A) = (2 × 1) - (1 × 1) = 1.</p>
<p>Karena determinan tidak nol, invers dapat dihitung:</p>
<p><strong>A⁻¹ = [1 -1; -1 2].</strong></p>
</div>

<h2>11. Penerapan Matriks</h2>
<p>Matriks dapat digunakan untuk mengelola data dalam jumlah besar. Misalnya, sebuah toko mempunyai data penjualan beberapa produk selama beberapa hari. Data tersebut dapat disusun dalam bentuk matriks agar lebih mudah dianalisis.</p>
<table>
<thead><tr><th>Produk</th><th>Senin</th><th>Selasa</th><th>Rabu</th></tr></thead>
<tbody>
<tr><td>Buku</td><td>10</td><td>12</td><td>15</td></tr>
<tr><td>Pensil</td><td>20</td><td>18</td><td>25</td></tr>
<tr><td>Penghapus</td><td>8</td><td>10</td><td>12</td></tr>
</tbody>
</table>
<p>Data tersebut dapat diubah menjadi matriks sehingga proses perhitungan total penjualan dan perbandingan antarproduk menjadi lebih mudah.</p>

<h2>12. Rangkuman</h2>
<ul>
<li>Matriks adalah susunan elemen dalam baris dan kolom.</li>
<li>Ordo menunjukkan ukuran matriks.</li>
<li>Transpose mengubah baris menjadi kolom.</li>
<li>Operasi matriks meliputi penjumlahan, pengurangan, dan perkalian.</li>
<li>Determinan digunakan untuk memperoleh nilai khusus dari matriks persegi.</li>
<li>Invers matriks merupakan kebalikan perkalian dari matriks asal.</li>
<li>Matriks banyak digunakan dalam pengolahan data dan teknologi.</li>
</ul>
HTML
            ],

            [
                'title' => 'Fungsi Komposisi dan Fungsi Invers',
                'content' => <<<'HTML'
<h2>1. Pengantar Fungsi</h2>
<p>Fungsi merupakan hubungan yang memasangkan setiap anggota suatu himpunan asal dengan tepat satu anggota himpunan tujuan. Fungsi menjadi salah satu konsep penting dalam matematika karena digunakan untuk menggambarkan hubungan antara dua besaran.</p>
<p>Contohnya, jumlah biaya pembelian barang bergantung pada banyaknya barang yang dibeli. Jika harga setiap barang tetap, total biaya dapat dinyatakan sebagai fungsi dari jumlah barang.</p>

<h2>2. Pengertian Fungsi</h2>
<p>Fungsi biasanya ditulis dalam bentuk f(x). Simbol x merupakan variabel masukan, sedangkan f(x) merupakan hasil keluaran setelah x dimasukkan ke dalam aturan fungsi.</p>
<div class="lesson-visual">
<div class="visual-title">Ilustrasi proses fungsi</div>
<svg viewBox="0 0 340 125" width="100%" role="img" aria-label="Diagram input proses fungsi dan output">
<rect x="8" y="35" width="85" height="48" rx="8" fill="#0ea5e9" fill-opacity=".15" stroke="#0284c7"/>
<rect x="127" y="35" width="85" height="48" rx="8" fill="#16a34a" fill-opacity=".15" stroke="#16a34a"/>
<rect x="246" y="35" width="85" height="48" rx="8" fill="#0ea5e9" fill-opacity=".15" stroke="#0284c7"/>
<g fill="currentColor" font-size="12" text-anchor="middle">
<text x="50" y="63">Input x</text><text x="170" y="63">f(x)</text><text x="288" y="63">Output</text>
</g>
<g stroke="currentColor" stroke-width="2" fill="none">
<path d="M94 59 L124 59 M117 53 L124 59 L117 65"/>
<path d="M213 59 L243 59 M236 53 L243 59 L236 65"/>
</g>
</svg>
<p>Nilai masukan diproses berdasarkan aturan fungsi sehingga menghasilkan nilai keluaran.</p>
</div>
<div class="lesson-example">
<strong>Contoh:</strong>
<p>Diketahui f(x) = 2x + 3. Tentukan f(4).</p>
<p>f(4) = 2(4) + 3</p>
<p>= 8 + 3</p>
<p><strong>= 11</strong></p>
</div>

<h2>3. Domain, Kodomain, dan Range</h2>
<table>
<thead><tr><th>Istilah</th><th>Pengertian</th></tr></thead>
<tbody>
<tr><td>Domain</td><td>Himpunan semua nilai masukan yang diperbolehkan.</td></tr>
<tr><td>Kodomain</td><td>Himpunan tujuan yang menjadi pasangan nilai masukan.</td></tr>
<tr><td>Range</td><td>Himpunan nilai keluaran yang benar-benar dihasilkan fungsi.</td></tr>
</tbody>
</table>
<p>Memahami domain, kodomain, dan range penting karena tidak semua nilai dapat digunakan sebagai masukan pada setiap fungsi. Sebagai contoh, fungsi yang memiliki penyebut tidak boleh menerima nilai yang menyebabkan penyebutnya nol.</p>
<div class="lesson-example">
<strong>Contoh:</strong>
<p>Jika f(x) = x + 2 dan domainnya {1, 2, 3}, maka:</p>
<p>f(1) = 3, f(2) = 4, dan f(3) = 5.</p>
<p>Range fungsi tersebut adalah {3, 4, 5}.</p>
</div>

<h2>4. Pengertian Fungsi Komposisi</h2>
<p>Fungsi komposisi adalah penggabungan dua fungsi atau lebih sehingga keluaran dari satu fungsi menjadi masukan bagi fungsi berikutnya.</p>
<div class="lesson-visual">
<div class="visual-title">Diagram fungsi komposisi</div>
<svg viewBox="0 0 340 125" width="100%" role="img" aria-label="Diagram fungsi f dilanjutkan fungsi g">
<rect x="8" y="35" width="68" height="48" rx="8" fill="#0ea5e9" fill-opacity=".15" stroke="#0284c7"/>
<rect x="111" y="35" width="68" height="48" rx="8" fill="#16a34a" fill-opacity=".15" stroke="#16a34a"/>
<rect x="214" y="35" width="115" height="48" rx="8" fill="#0ea5e9" fill-opacity=".15" stroke="#0284c7"/>
<g fill="currentColor" font-size="12" text-anchor="middle">
<text x="42" y="63">x</text><text x="145" y="63">f(x)</text><text x="271" y="63">g(f(x))</text>
</g>
<g stroke="currentColor" stroke-width="2" fill="none">
<path d="M77 59 L108 59 M101 53 L108 59 L101 65"/>
<path d="M180 59 L211 59 M204 53 L211 59 L204 65"/>
</g>
</svg>
<p>Nilai x diproses oleh fungsi f terlebih dahulu, kemudian hasilnya diproses oleh fungsi g.</p>
</div>
<p>Fungsi komposisi f dan g ditulis sebagai (g ∘ f)(x), yang dibaca g komposisi f.</p>
<div class="lesson-visual">
<div class="visual-title">Rumus fungsi komposisi</div>
<div class="visual-equation">(g ∘ f)(x) = g(f(x))</div>
</div>

<h2>5. Menghitung Fungsi Komposisi</h2>
<div class="lesson-example">
<strong>Contoh 1:</strong>
<p>Diketahui f(x) = 2x + 1 dan g(x) = x². Tentukan (g ∘ f)(x).</p>
<p>(g ∘ f)(x) = g(f(x))</p>
<p>= g(2x + 1)</p>
<p>= (2x + 1)²</p>
<p>= 4x² + 4x + 1.</p>
<p><strong>Jadi, (g ∘ f)(x) = 4x² + 4x + 1.</strong></p>
</div>
<div class="lesson-example">
<strong>Contoh 2:</strong>
<p>Diketahui f(x) = x + 3 dan g(x) = 2x. Tentukan (f ∘ g)(2).</p>
<p>g(2) = 2(2) = 4.</p>
<p>f(4) = 4 + 3 = 7.</p>
<p><strong>(f ∘ g)(2) = 7.</strong></p>
</div>

<h2>6. Sifat Fungsi Komposisi</h2>
<p>Fungsi komposisi memiliki sifat asosiatif, yaitu pengelompokan fungsi tidak mengubah hasil selama urutan fungsi tetap sama.</p>
<div class="lesson-visual">
<div class="visual-equation">(h ∘ g) ∘ f = h ∘ (g ∘ f)</div>
<p>Namun, fungsi komposisi pada umumnya tidak bersifat komutatif. Urutan penggabungan fungsi dapat memengaruhi hasil.</p>
</div>

<h2>7. Pengertian Fungsi Invers</h2>
<p>Fungsi invers adalah fungsi yang membalikkan proses suatu fungsi. Jika fungsi awal mengubah nilai x menjadi y, maka fungsi invers mengubah y kembali menjadi x.</p>
<p>Fungsi invers ditulis dengan simbol f⁻¹(x). Simbol tersebut bukan berarti 1/f(x), melainkan menyatakan fungsi kebalikan.</p>

<h2>8. Menentukan Fungsi Invers</h2>
<p>Untuk menentukan invers, variabel x dan y ditukar, kemudian persamaan diselesaikan untuk memperoleh y sebagai fungsi dari x.</p>
<div class="lesson-example">
<strong>Contoh 3:</strong>
<p>Diketahui f(x) = 2x + 4. Tentukan inversnya.</p>
<p>y = 2x + 4</p>
<p>Tukar x dan y:</p>
<p>x = 2y + 4</p>
<p>x - 4 = 2y</p>
<p>y = (x - 4)/2</p>
<p><strong>f⁻¹(x) = (x - 4)/2.</strong></p>
</div>
<div class="lesson-example">
<strong>Contoh 4:</strong>
<p>Diketahui f(x) = 3x - 6.</p>
<p>y = 3x - 6</p>
<p>x = 3y - 6</p>
<p>x + 6 = 3y</p>
<p><strong>f⁻¹(x) = (x + 6)/3.</strong></p>
</div>

<h2>9. Hubungan Fungsi dan Invers</h2>
<p>Fungsi dan invers memiliki hubungan yang saling membalikkan. Apabila suatu fungsi memiliki invers, komposisi fungsi dengan inversnya akan menghasilkan nilai masukan semula.</p>
<div class="lesson-visual">
<div class="visual-equation">f⁻¹(f(x)) = x</div>
<div class="visual-equation">f(f⁻¹(x)) = x</div>
</div>
<p>Fungsi harus memenuhi syarat tertentu agar memiliki invers yang juga merupakan fungsi. Salah satu syarat pentingnya adalah fungsi bersifat satu-satu pada domain yang digunakan.</p>

<h2>10. Penerapan dalam Kehidupan Sehari-hari</h2>
<p>Fungsi komposisi dapat menggambarkan proses yang terdiri dari beberapa tahap. Misalnya, harga suatu barang dikenai pajak, kemudian diberikan diskon. Urutan proses tersebut dapat dimodelkan menggunakan komposisi fungsi.</p>
<p>Fungsi invers digunakan ketika seseorang ingin mengetahui nilai awal dari hasil suatu proses. Contohnya, menghitung harga sebelum pajak berdasarkan harga akhir apabila aturan perhitungannya diketahui.</p>
<div class="lesson-example">
<strong>Contoh penerapan:</strong>
<p>Harga barang setelah ditambah biaya tetap Rp5.000 dinyatakan dengan f(x) = x + 5.000. Jika total biaya Rp25.000, maka harga awal dapat dicari dengan invers:</p>
<p>f⁻¹(25.000) = 25.000 - 5.000</p>
<p><strong>= Rp20.000.</strong></p>
</div>

<h2>11. Rangkuman</h2>
<ul>
<li>Fungsi memasangkan setiap masukan dengan tepat satu keluaran.</li>
<li>Domain adalah himpunan masukan, kodomain adalah himpunan tujuan, dan range adalah hasil keluaran.</li>
<li>Fungsi komposisi menggabungkan dua fungsi atau lebih.</li>
<li>Urutan fungsi dalam komposisi sangat penting.</li>
<li>Fungsi invers membalikkan proses fungsi asal.</li>
<li>Fungsi invers harus memenuhi syarat agar hasilnya juga merupakan fungsi.</li>
</ul>
HTML
            ],

            [
                'title' => 'Lingkaran',
                'content' => <<<'HTML'
<h2>1. Pengantar Lingkaran</h2>
<p>Lingkaran merupakan salah satu bentuk bangun datar yang banyak ditemukan dalam kehidupan sehari-hari. Roda kendaraan, jam dinding, piring, dan berbagai benda lainnya memiliki bentuk dasar lingkaran.</p>
<p>Dalam matematika, lingkaran dipelajari melalui unsur-unsur, hubungan sudut, panjang busur, luas juring, keliling, dan luas daerah lingkaran.</p>

<h2>2. Pengertian Lingkaran</h2>
<p>Lingkaran adalah kumpulan titik pada suatu bidang yang memiliki jarak sama terhadap satu titik tertentu. Titik tersebut disebut pusat lingkaran, sedangkan jarak dari pusat ke setiap titik pada lingkaran disebut jari-jari.</p>
<div class="lesson-visual">
<div class="visual-title">Unsur-unsur lingkaran</div>
<svg viewBox="0 0 340 220" width="100%" role="img" aria-label="Diagram lingkaran dengan pusat, jari-jari, dan diameter">
<circle cx="155" cy="105" r="75" fill="#0ea5e9" fill-opacity=".08" stroke="#0284c7" stroke-width="3"/>
<line x1="80" y1="105" x2="230" y2="105" stroke="#16a34a" stroke-width="3"/>
<line x1="155" y1="105" x2="210" y2="54" stroke="#f59e0b" stroke-width="3"/>
<circle cx="155" cy="105" r="4" fill="currentColor"/>
<g fill="currentColor" font-size="12">
<text x="142" y="124">O</text><text x="120" y="94">Diameter</text>
<text x="183" y="73">r</text><text x="238" y="105">Titik pada lingkaran</text>
</g>
</svg>
</div>

<h2>3. Unsur-Unsur Lingkaran</h2>
<table>
<thead><tr><th>Unsur</th><th>Pengertian</th></tr></thead>
<tbody>
<tr><td>Titik pusat</td><td>Titik yang berada di tengah lingkaran.</td></tr>
<tr><td>Jari-jari</td><td>Jarak dari titik pusat ke titik pada lingkaran.</td></tr>
<tr><td>Diameter</td><td>Garis yang melalui pusat dan menghubungkan dua titik pada lingkaran.</td></tr>
<tr><td>Busur</td><td>Bagian lengkung dari keliling lingkaran.</td></tr>
<tr><td>Tali busur</td><td>Garis yang menghubungkan dua titik pada lingkaran.</td></tr>
<tr><td>Juring</td><td>Daerah yang dibatasi dua jari-jari dan sebuah busur.</td></tr>
<tr><td>Apotema</td><td>Jarak tegak lurus dari pusat ke tali busur.</td></tr>
</tbody>
</table>

<h2>4. Jari-Jari dan Diameter</h2>
<p>Jari-jari dinyatakan dengan simbol r, sedangkan diameter dinyatakan dengan simbol d. Diameter selalu dua kali panjang jari-jari.</p>
<div class="lesson-visual">
<div class="visual-equation">d = 2r</div>
<div class="visual-equation">r = d/2</div>
</div>
<div class="lesson-example">
<strong>Contoh 1:</strong>
<p>Sebuah lingkaran memiliki jari-jari 7 cm. Tentukan diameternya.</p>
<p>d = 2 × r</p>
<p>d = 2 × 7</p>
<p><strong>d = 14 cm.</strong></p>
</div>

<h2>5. Keliling Lingkaran</h2>
<p>Keliling lingkaran merupakan panjang seluruh garis lengkung yang membatasi lingkaran. Keliling dapat dihitung menggunakan jari-jari atau diameter.</p>
<div class="lesson-visual">
<div class="visual-title">Rumus keliling lingkaran</div>
<div class="visual-equation">K = 2πr</div>
<div class="visual-equation">K = πd</div>
<p>Nilai π (pi) sering didekati dengan 22/7 atau 3,14.</p>
</div>
<div class="lesson-example">
<strong>Contoh 2:</strong>
<p>Sebuah lingkaran memiliki jari-jari 7 cm. Tentukan kelilingnya.</p>
<p>K = 2 × π × r</p>
<p>K = 2 × 22/7 × 7</p>
<p><strong>K = 44 cm.</strong></p>
</div>

<h2>6. Luas Lingkaran</h2>
<p>Luas lingkaran adalah ukuran daerah yang berada di dalam batas lingkaran. Luas dihitung berdasarkan kuadrat jari-jari.</p>
<div class="lesson-visual">
<div class="visual-title">Rumus luas lingkaran</div>
<div class="visual-equation">L = πr²</div>
</div>
<div class="lesson-example">
<strong>Contoh 3:</strong>
<p>Sebuah lingkaran memiliki jari-jari 14 cm. Tentukan luasnya.</p>
<p>L = πr²</p>
<p>L = 22/7 × 14 × 14</p>
<p>L = 22 × 2 × 14</p>
<p><strong>L = 616 cm².</strong></p>
</div>

<h2>7. Sudut Pusat dan Sudut Keliling</h2>
<p>Sudut pusat adalah sudut yang titik sudutnya berada di pusat lingkaran. Sudut keliling adalah sudut yang titik sudutnya berada pada keliling lingkaran.</p>
<p>Jika sudut pusat dan sudut keliling menghadap busur yang sama, besar sudut pusat adalah dua kali besar sudut keliling.</p>
<div class="lesson-visual">
<div class="visual-equation">Sudut pusat = 2 × sudut keliling</div>
</div>
<div class="lesson-example">
<strong>Contoh 4:</strong>
<p>Sudut keliling yang menghadap busur tertentu adalah 35°. Tentukan sudut pusat yang menghadap busur yang sama.</p>
<p>Sudut pusat = 2 × 35°</p>
<p><strong>= 70°.</strong></p>
</div>

<h2>8. Panjang Busur</h2>
<p>Busur merupakan bagian dari keliling lingkaran. Panjang busur bergantung pada besar sudut pusat dan jari-jari lingkaran.</p>
<div class="lesson-visual">
<div class="visual-title">Rumus panjang busur</div>
<div class="visual-equation">Panjang busur = (θ/360°) × 2πr</div>
<p>θ merupakan besar sudut pusat yang menghadap busur tersebut.</p>
</div>
<div class="lesson-example">
<strong>Contoh 5:</strong>
<p>Sebuah lingkaran memiliki jari-jari 14 cm dan sudut pusat 90°. Tentukan panjang busurnya.</p>
<p>Panjang busur = 90/360 × 2 × 22/7 × 14</p>
<p>= 1/4 × 88</p>
<p><strong>= 22 cm.</strong></p>
</div>

<h2>9. Luas Juring</h2>
<p>Juring merupakan bagian daerah lingkaran yang dibatasi oleh dua jari-jari dan sebuah busur. Besar luas juring sebanding dengan besar sudut pusatnya.</p>
<div class="lesson-visual">
<div class="visual-title">Rumus luas juring</div>
<div class="visual-equation">Luas juring = (θ/360°) × πr²</div>
</div>
<div class="lesson-example">
<strong>Contoh 6:</strong>
<p>Sebuah lingkaran memiliki jari-jari 14 cm dan sudut pusat 90°. Tentukan luas juringnya.</p>
<p>Luas juring = 90/360 × 22/7 × 14²</p>
<p>= 1/4 × 616</p>
<p><strong>= 154 cm².</strong></p>
</div>

<h2>10. Tali Busur dan Apotema</h2>
<p>Tali busur adalah garis lurus yang menghubungkan dua titik pada lingkaran. Apotema adalah jarak terpendek dari pusat lingkaran ke tali busur, yang membentuk sudut 90 derajat.</p>
<p>Apotema membagi tali busur menjadi dua bagian sama panjang. Konsep ini dapat digunakan bersama Teorema Pythagoras untuk menghitung panjang tali busur.</p>
<div class="lesson-example">
<strong>Contoh 7:</strong>
<p>Sebuah lingkaran memiliki jari-jari 13 cm. Jarak pusat ke tali busur adalah 5 cm. Setengah panjang tali busur:</p>
<p>√(13² - 5²) = √(169 - 25)</p>
<p>= √144 = 12 cm.</p>
<p>Panjang seluruh tali busur = 2 × 12.</p>
<p><strong>= 24 cm.</strong></p>
</div>

<h2>11. Penerapan Lingkaran dalam Kehidupan Sehari-hari</h2>
<p>Konsep lingkaran digunakan untuk menghitung kebutuhan bahan pada benda berbentuk bundar, memperkirakan jarak tempuh roda, serta menentukan luas permukaan benda berbentuk lingkaran.</p>
<div class="lesson-example">
<strong>Contoh 8: Penerapan roda</strong>
<p>Sebuah roda sepeda memiliki diameter 70 cm. Jika roda berputar satu kali penuh, jarak yang ditempuh sama dengan keliling roda.</p>
<p>K = π × d</p>
<p>K = 22/7 × 70</p>
<p><strong>K = 220 cm.</strong></p>
<p>Jadi, setiap satu putaran penuh roda menempuh jarak 220 cm.</p>
</div>

<h2>12. Rangkuman</h2>
<ul>
<li>Lingkaran adalah kumpulan titik yang berjarak sama dari pusat.</li>
<li>Diameter merupakan dua kali panjang jari-jari.</li>
<li>Keliling lingkaran dihitung dengan K = 2πr atau K = πd.</li>
<li>Luas lingkaran dihitung dengan L = πr².</li>
<li>Sudut pusat yang menghadap busur sama besarnya dua kali sudut keliling.</li>
<li>Panjang busur dan luas juring bergantung pada sudut pusat.</li>
<li>Tali busur dan apotema merupakan unsur penting dalam lingkaran.</li>
<li>Konsep lingkaran digunakan dalam pengukuran berbagai benda sehari-hari.</li>
</ul>
HTML
            ],
        ];

        // Hanya membersihkan materi tambahan pada Matematika kelas 11.
        Material::where('subject_id', $subject->id)
            ->where('grade', '11')
            ->whereNotIn('title', [
                'Matriks',
                'Fungsi Komposisi dan Fungsi Invers',
                'Lingkaran',
            ])
            ->delete();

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

        $this->command->info('Berhasil memperbarui 3 materi Matematika kelas 11.');
    }
}