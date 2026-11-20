<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Material;
use App\Models\Subject;

class FisikaKelas10Seeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Fisika')->first();

        if (!$subject) {
            $this->command->error('Mata pelajaran Fisika tidak ditemukan.');
            return;
        }

        // Hapus materi lama kelas 10 selain tiga materi utama.
        Material::where('subject_id', $subject->id)
            ->where('grade', '10')
            ->whereNotIn('title', [
                'Besaran, Satuan, dan Pengukuran',
                'Gerak Lurus',
                'Hukum Newton dan Penerapannya',
            ])
            ->delete();

        $materials = [

            // MATERI 1
            [
                'title' => 'Besaran, Satuan, dan Pengukuran',
                'content' => <<<'HTML'
<h2>1. Pengantar</h2>

<p>Fisika merupakan ilmu pengetahuan alam yang mempelajari berbagai gejala alam, materi, energi, serta interaksi yang terjadi di dalamnya. Dalam mempelajari fisika, pengukuran menjadi kegiatan yang sangat penting karena hampir seluruh konsep fisika berkaitan dengan besaran yang dapat diukur.</p>

<p>Contohnya adalah mengukur panjang meja, massa benda, waktu perjalanan, suhu ruangan, dan kecepatan kendaraan. Hasil pengukuran digunakan untuk memperoleh informasi yang dapat dinyatakan secara kuantitatif.</p>

<h2>2. Pengertian Besaran Fisika</h2>

<p>Besaran fisika adalah segala sesuatu yang dapat diukur dan dinyatakan menggunakan angka serta satuan. Setiap hasil pengukuran harus memiliki nilai dan satuan agar informasi yang diberikan menjadi jelas.</p>

<div class="lesson-visual">
    <div class="visual-title">Contoh penulisan besaran fisika</div>
    <div class="visual-equation">Panjang = 5 meter</div>
    <p>Angka 5 menunjukkan nilai pengukuran, sedangkan meter merupakan satuan panjang.</p>
</div>

<p>Besaran fisika dibagi menjadi dua kelompok utama, yaitu besaran pokok dan besaran turunan.</p>

<h2>3. Besaran Pokok</h2>

<p>Besaran pokok adalah besaran dasar yang satuannya telah ditentukan terlebih dahulu dan tidak diturunkan dari besaran lain.</p>

<table>
<thead>
<tr>
    <th>No.</th>
    <th>Besaran Pokok</th>
    <th>Satuan SI</th>
    <th>Lambang</th>
</tr>
</thead>
<tbody>
<tr><td>1</td><td>Panjang</td><td>Meter</td><td>m</td></tr>
<tr><td>2</td><td>Massa</td><td>Kilogram</td><td>kg</td></tr>
<tr><td>3</td><td>Waktu</td><td>Sekon</td><td>s</td></tr>
<tr><td>4</td><td>Kuat arus listrik</td><td>Ampere</td><td>A</td></tr>
<tr><td>5</td><td>Suhu</td><td>Kelvin</td><td>K</td></tr>
<tr><td>6</td><td>Jumlah zat</td><td>Mol</td><td>mol</td></tr>
<tr><td>7</td><td>Intensitas cahaya</td><td>Kandela</td><td>cd</td></tr>
</tbody>
</table>

<h2>4. Besaran Turunan</h2>

<p>Besaran turunan adalah besaran yang diperoleh dari gabungan beberapa besaran pokok melalui operasi matematika.</p>

<table>
<thead>
<tr>
    <th>Besaran Turunan</th>
    <th>Rumus</th>
    <th>Satuan SI</th>
</tr>
</thead>
<tbody>
<tr><td>Luas</td><td>panjang × lebar</td><td>m²</td></tr>
<tr><td>Volume</td><td>panjang × lebar × tinggi</td><td>m³</td></tr>
<tr><td>Kecepatan</td><td>jarak / waktu</td><td>m/s</td></tr>
<tr><td>Percepatan</td><td>perubahan kecepatan / waktu</td><td>m/s²</td></tr>
<tr><td>Gaya</td><td>massa × percepatan</td><td>Newton (N)</td></tr>
<tr><td>Massa jenis</td><td>massa / volume</td><td>kg/m³</td></tr>
</tbody>
</table>

<div class="lesson-example">
    <strong>Contoh perhitungan besaran turunan:</strong>
    <p>Sebuah bidang memiliki panjang 5 meter dan lebar 3 meter. Tentukan luas bidang tersebut.</p>
    <p><strong>Penyelesaian:</strong></p>
    <p>Luas = panjang × lebar</p>
    <p>Luas = 5 × 3</p>
    <p><strong>Luas = 15 m²</strong></p>
</div>

<h2>5. Sistem Satuan Internasional (SI)</h2>

<p>Sistem Satuan Internasional atau SI merupakan sistem satuan yang digunakan secara luas dalam kegiatan ilmiah dan pengukuran. Penggunaan satuan yang seragam mempermudah komunikasi hasil pengukuran di berbagai negara.</p>

<p>Contohnya, panjang dinyatakan dalam meter, massa dalam kilogram, dan waktu dalam sekon.</p>

<table>
<thead>
<tr>
    <th>Awalan</th>
    <th>Simbol</th>
    <th>Faktor Pengali</th>
</tr>
</thead>
<tbody>
<tr><td>Kilo</td><td>k</td><td>1.000</td></tr>
<tr><td>Hekto</td><td>h</td><td>100</td></tr>
<tr><td>Deka</td><td>da</td><td>10</td></tr>
<tr><td>Desi</td><td>d</td><td>0,1</td></tr>
<tr><td>Senti</td><td>c</td><td>0,01</td></tr>
<tr><td>Mili</td><td>m</td><td>0,001</td></tr>
</tbody>
</table>

<div class="lesson-example">
    <strong>Contoh konversi satuan:</strong>
    <p>Ubahlah 2,5 kilometer menjadi meter.</p>
    <p>1 kilometer = 1.000 meter</p>
    <p>2,5 × 1.000 = 2.500 meter</p>
    <p><strong>Jawaban: 2.500 m</strong></p>
</div>

<h2>6. Pengukuran dalam Fisika</h2>

<p>Pengukuran adalah kegiatan membandingkan suatu besaran dengan satuan tertentu menggunakan alat ukur. Pemilihan alat ukur harus disesuaikan dengan jenis besaran dan tingkat ketelitian yang dibutuhkan.</p>

<table>
<thead>
<tr>
    <th>Alat Ukur</th>
    <th>Besaran yang Diukur</th>
    <th>Kegunaan</th>
</tr>
</thead>
<tbody>
<tr><td>Mistar</td><td>Panjang</td><td>Mengukur panjang benda sederhana.</td></tr>
<tr><td>Jangka sorong</td><td>Panjang/diameter</td><td>Mengukur diameter dan ketebalan dengan lebih teliti.</td></tr>
<tr><td>Mikrometer sekrup</td><td>Ketebalan</td><td>Mengukur benda berukuran sangat tipis.</td></tr>
<tr><td>Neraca</td><td>Massa</td><td>Mengukur massa benda.</td></tr>
<tr><td>Stopwatch</td><td>Waktu</td><td>Mengukur selang waktu.</td></tr>
<tr><td>Termometer</td><td>Suhu</td><td>Mengukur temperatur.</td></tr>
</tbody>
</table>

<div class="lesson-visual">
    <div class="visual-title">Contoh alat ukur panjang</div>
    <svg viewBox="0 0 340 150" width="100%" role="img" aria-label="Ilustrasi pengukuran benda menggunakan penggaris">
        <rect x="25" y="55" width="290" height="42" rx="5" fill="#0ea5e9" fill-opacity="0.13" stroke="#0284c7" stroke-width="2"/>
        <g stroke="currentColor" stroke-width="1.5">
            <path d="M45 55 V75 M65 55 V67 M85 55 V75 M105 55 V67 M125 55 V75 M145 55 V67 M165 55 V75 M185 55 V67 M205 55 V75 M225 55 V67 M245 55 V75 M265 55 V67 M285 55 V75"/>
        </g>
        <g fill="currentColor" font-size="10" text-anchor="middle">
            <text x="45" y="89">0</text>
            <text x="85" y="89">2</text>
            <text x="125" y="89">4</text>
            <text x="165" y="89">6</text>
            <text x="205" y="89">8</text>
            <text x="245" y="89">10</text>
            <text x="285" y="89">12</text>
        </g>
        <path d="M45 35 V48 M245 35 V48 M45 40 H245" stroke="#16a34a" stroke-width="2"/>
        <text x="145" y="25" text-anchor="middle" fill="currentColor" font-size="12">Panjang benda</text>
    </svg>
    <p>Penggaris digunakan untuk mengukur panjang benda dengan membaca skala yang sesuai.</p>
</div>

<h2>7. Ketelitian dan Kesalahan Pengukuran</h2>

<p>Setiap alat ukur memiliki tingkat ketelitian tertentu. Hasil pengukuran dapat dipengaruhi oleh keterbatasan alat, cara membaca skala, dan kondisi saat pengukuran dilakukan.</p>

<p>Kesalahan paralaks merupakan kesalahan pembacaan skala akibat posisi mata yang tidak tegak lurus terhadap skala alat ukur.</p>

<div class="lesson-example">
    <strong>Contoh ketelitian penggaris:</strong>
    <p>Jika skala terkecil penggaris adalah 1 mm, maka penggaris tersebut memiliki ketelitian skala 1 mm atau 0,1 cm.</p>
    <p>Oleh karena itu, hasil pengukuran harus ditulis dengan memperhatikan ketelitian alat yang digunakan.</p>
</div>

<h2>8. Angka Penting</h2>

<p>Angka penting adalah angka hasil pengukuran yang terdiri atas angka pasti dan satu angka taksiran. Angka penting digunakan untuk menunjukkan tingkat ketelitian hasil pengukuran.</p>

<table>
<thead>
<tr>
    <th>Contoh Angka</th>
    <th>Jumlah Angka Penting</th>
    <th>Keterangan</th>
</tr>
</thead>
<tbody>
<tr><td>25,4</td><td>3</td><td>Semua angka bukan nol termasuk angka penting.</td></tr>
<tr><td>0,25</td><td>2</td><td>Nol di depan bukan angka penting.</td></tr>
<tr><td>2,050</td><td>4</td><td>Nol di antara angka bukan nol dan nol di belakang koma termasuk angka penting.</td></tr>
<tr><td>1200</td><td>Bergantung penulisan</td><td>Notasi ilmiah dapat memperjelas jumlah angka penting.</td></tr>
</tbody>
</table>

<h2>9. Penerapan dalam Kehidupan Sehari-hari</h2>

<p>Besaran dan pengukuran digunakan dalam berbagai aktivitas. Saat membeli bahan makanan, massa diukur menggunakan timbangan. Saat membangun rumah, panjang dan luas diukur untuk menentukan kebutuhan bahan bangunan.</p>

<p>Dalam bidang kesehatan, suhu tubuh diukur menggunakan termometer. Sementara itu, waktu perjalanan dapat diukur menggunakan jam atau stopwatch.</p>

<h2>10. Rangkuman</h2>

<ul>
    <li>Besaran fisika adalah sesuatu yang dapat diukur dan dinyatakan dengan angka serta satuan.</li>
    <li>Besaran pokok terdiri atas tujuh besaran dasar dalam SI.</li>
    <li>Besaran turunan diperoleh dari kombinasi besaran pokok.</li>
    <li>Satuan Internasional digunakan untuk menyeragamkan hasil pengukuran.</li>
    <li>Alat ukur harus dipilih sesuai besaran yang akan diukur.</li>
    <li>Ketelitian alat dan angka penting perlu diperhatikan dalam pengukuran.</li>
</ul>
HTML
            ],

            // MATERI 2
            [
                'title' => 'Gerak Lurus',
                'content' => <<<'HTML'
<h2>1. Pengantar</h2>

<p>Dalam kehidupan sehari-hari, kita sering melihat benda bergerak. Mobil melaju di jalan, kereta berjalan di rel, dan seseorang berlari di lintasan merupakan contoh peristiwa gerak.</p>

<p>Dalam fisika, gerak dipelajari dengan memperhatikan perubahan posisi suatu benda terhadap titik acuan dalam selang waktu tertentu. Gerak lurus merupakan gerak benda yang lintasannya berbentuk garis lurus.</p>

<h2>2. Pengertian Gerak dan Titik Acuan</h2>

<p>Suatu benda dikatakan bergerak apabila posisinya berubah terhadap titik acuan. Sebaliknya, benda dikatakan diam apabila posisinya tidak berubah terhadap titik acuan yang digunakan.</p>

<p>Gerak bersifat relatif karena bergantung pada titik acuan pengamat.</p>

<div class="lesson-visual">
    <div class="visual-title">Ilustrasi gerak benda</div>
    <svg viewBox="0 0 340 130" width="100%" role="img" aria-label="Ilustrasi mobil berpindah dari posisi awal ke posisi akhir">
        <path d="M20 90 H320" stroke="currentColor" stroke-width="2"/>
        <rect x="35" y="48" width="65" height="30" rx="7" fill="#0ea5e9" fill-opacity="0.2" stroke="#0284c7" stroke-width="2"/>
        <circle cx="50" cy="82" r="7" fill="currentColor"/>
        <circle cx="85" cy="82" r="7" fill="currentColor"/>
        <path d="M115 62 H245 M235 52 L245 62 L235 72" fill="none" stroke="#16a34a" stroke-width="3"/>
        <rect x="255" y="48" width="65" height="30" rx="7" fill="#16a34a" fill-opacity="0.15" stroke="#16a34a" stroke-width="2"/>
        <g fill="currentColor" font-size="11" text-anchor="middle">
            <text x="68" y="30">Posisi awal</text>
            <text x="287" y="30">Posisi akhir</text>
        </g>
    </svg>
    <p>Perubahan posisi dari titik awal ke titik akhir menunjukkan bahwa benda mengalami gerak.</p>
</div>

<h2>3. Jarak dan Perpindahan</h2>

<p>Jarak adalah seluruh panjang lintasan yang ditempuh oleh suatu benda. Jarak termasuk besaran skalar karena hanya memiliki nilai tanpa arah.</p>

<p>Perpindahan adalah perubahan posisi benda dari titik awal ke titik akhir. Perpindahan termasuk besaran vektor karena memiliki nilai dan arah.</p>

<table>
<thead>
<tr>
    <th>Aspek</th>
    <th>Jarak</th>
    <th>Perpindahan</th>
</tr>
</thead>
<tbody>
<tr><td>Pengertian</td><td>Total panjang lintasan.</td><td>Perubahan posisi awal ke akhir.</td></tr>
<tr><td>Jenis besaran</td><td>Skalar</td><td>Vektor</td></tr>
<tr><td>Arah</td><td>Tidak diperhitungkan.</td><td>Diperhitungkan.</td></tr>
<tr><td>Nilai</td><td>Selalu tidak negatif.</td><td>Dapat bernilai positif, negatif, atau nol sesuai arah acuan.</td></tr>
</tbody>
</table>

<div class="lesson-example">
    <strong>Contoh soal:</strong>
    <p>Seseorang berjalan 10 meter ke timur, kemudian berbalik 4 meter ke barat. Tentukan jarak dan perpindahannya.</p>
    <p><strong>Penyelesaian:</strong></p>
    <p>Jarak = 10 + 4 = 14 meter.</p>
    <p>Perpindahan = 10 - 4 = 6 meter ke timur.</p>
    <p><strong>Jawaban:</strong> Jarak 14 meter dan perpindahan 6 meter ke timur.</p>
</div>

<h2>4. Kelajuan dan Kecepatan</h2>

<p>Kelajuan merupakan perbandingan antara jarak yang ditempuh dengan waktu tempuh. Kecepatan merupakan perbandingan antara perpindahan dengan waktu yang diperlukan.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus kelajuan dan kecepatan rata-rata</div>
    <div class="visual-equation">Kelajuan = Jarak / Waktu</div>
    <div class="visual-equation">Kecepatan = Perpindahan / Waktu</div>
    <p>Satuan keduanya dalam SI adalah meter per sekon (m/s).</p>
</div>

<table>
<thead>
<tr>
    <th>Kelajuan</th>
    <th>Kecepatan</th>
</tr>
</thead>
<tbody>
<tr><td>Besaran skalar.</td><td>Besaran vektor.</td></tr>
<tr><td>Berdasarkan jarak.</td><td>Berdasarkan perpindahan.</td></tr>
<tr><td>Tidak memiliki arah.</td><td>Memiliki arah.</td></tr>
</tbody>
</table>

<div class="lesson-example">
    <strong>Contoh soal:</strong>
    <p>Sebuah sepeda menempuh jarak 120 meter selama 20 sekon. Berapakah kelajuan rata-ratanya?</p>
    <p><strong>Penyelesaian:</strong></p>
    <p>v = s / t</p>
    <p>v = 120 / 20</p>
    <p><strong>v = 6 m/s</strong></p>
</div>

<h2>5. Gerak Lurus Beraturan (GLB)</h2>

<p>Gerak Lurus Beraturan atau GLB adalah gerak benda pada lintasan lurus dengan kecepatan tetap. Pada gerak ini, benda menempuh jarak yang sama dalam selang waktu yang sama.</p>

<div class="lesson-visual">
    <div class="visual-title">Ilustrasi Gerak Lurus Beraturan</div>
    <svg viewBox="0 0 340 145" width="100%" role="img" aria-label="Diagram posisi benda yang berpindah dengan jarak sama dalam waktu sama">
        <path d="M25 95 H315" stroke="currentColor" stroke-width="2"/>
        <g fill="#0ea5e9" stroke="#0284c7" stroke-width="1.5">
            <circle cx="45" cy="95" r="10"/>
            <circle cx="125" cy="95" r="10"/>
            <circle cx="205" cy="95" r="10"/>
            <circle cx="285" cy="95" r="10"/>
        </g>
        <g fill="currentColor" font-size="11" text-anchor="middle">
            <text x="45" y="65">t = 0 s</text>
            <text x="125" y="65">t = 1 s</text>
            <text x="205" y="65">t = 2 s</text>
            <text x="285" y="65">t = 3 s</text>
        </g>
        <g stroke="#16a34a" stroke-width="2">
            <path d="M55 95 H112 M105 89 L112 95 L105 101"/>
            <path d="M135 95 H192 M185 89 L192 95 L185 101"/>
            <path d="M215 95 H272 M265 89 L272 95 L265 101"/>
        </g>
        <text x="170" y="130" fill="currentColor" font-size="11" text-anchor="middle">Jarak perpindahan setiap sekon sama</text>
    </svg>
</div>

<p>Rumus GLB adalah:</p>

<div class="lesson-visual">
    <div class="visual-equation">s = v × t</div>
    <p>Keterangan:</p>
    <ul>
        <li>s = jarak atau perpindahan (m)</li>
        <li>v = kecepatan (m/s)</li>
        <li>t = waktu (s)</li>
    </ul>
</div>

<div class="lesson-example">
    <strong>Contoh soal GLB:</strong>
    <p>Sebuah mobil bergerak dengan kecepatan tetap 15 m/s selama 10 sekon. Berapakah jarak yang ditempuh?</p>
    <p><strong>Penyelesaian:</strong></p>
    <p>s = v × t</p>
    <p>s = 15 × 10</p>
    <p><strong>s = 150 meter</strong></p>
</div>

<h2>6. Gerak Lurus Berubah Beraturan (GLBB)</h2>

<p>Gerak Lurus Berubah Beraturan atau GLBB adalah gerak benda pada lintasan lurus dengan percepatan tetap. Artinya, kecepatan benda berubah secara teratur dalam setiap selang waktu yang sama.</p>

<p>GLBB dapat berupa gerak dipercepat maupun diperlambat.</p>

<div class="lesson-visual">
    <div class="visual-title">Perubahan kecepatan pada GLBB dipercepat</div>
    <svg viewBox="0 0 340 135" width="100%" role="img" aria-label="Diagram kecepatan bertambah pada gerak dipercepat">
        <path d="M25 95 H315" stroke="currentColor" stroke-width="2"/>
        <g fill="#0ea5e9" stroke="#0284c7" stroke-width="1.5">
            <circle cx="45" cy="95" r="9"/>
            <circle cx="105" cy="95" r="9"/>
            <circle cx="185" cy="95" r="9"/>
            <circle cx="285" cy="95" r="9"/>
        </g>
        <g stroke="#16a34a" stroke-width="3">
            <path d="M58 95 H85 M78 89 L85 95 L78 101"/>
            <path d="M118 95 H165 M158 89 L165 95 L158 101"/>
            <path d="M198 95 H265 M258 89 L265 95 L258 101"/>
        </g>
        <g fill="currentColor" font-size="11" text-anchor="middle">
            <text x="45" y="65">v kecil</text>
            <text x="185" y="65">v sedang</text>
            <text x="285" y="65">v besar</text>
        </g>
        <text x="170" y="125" fill="currentColor" font-size="11" text-anchor="middle">Kecepatan semakin bertambah</text>
    </svg>
</div>

<p>Rumus-rumus GLBB yang sering digunakan:</p>

<table>
<thead>
<tr>
    <th>Rumus</th>
    <th>Kegunaan</th>
</tr>
</thead>
<tbody>
<tr><td>v<sub>t</sub> = v<sub>0</sub> + at</td><td>Mencari kecepatan akhir.</td></tr>
<tr><td>s = v<sub>0</sub>t + ½at²</td><td>Mencari perpindahan.</td></tr>
<tr><td>v<sub>t</sub>² = v<sub>0</sub>² + 2as</td><td>Mencari kecepatan tanpa waktu.</td></tr>
</tbody>
</table>

<p>Keterangan:</p>
<ul>
    <li>v<sub>t</sub> = kecepatan akhir (m/s)</li>
    <li>v<sub>0</sub> = kecepatan awal (m/s)</li>
    <li>a = percepatan (m/s²)</li>
    <li>t = waktu (s)</li>
    <li>s = perpindahan (m)</li>
</ul>

<div class="lesson-example">
    <strong>Contoh soal GLBB:</strong>
    <p>Sebuah sepeda motor memiliki kecepatan awal 5 m/s. Motor tersebut mengalami percepatan tetap 2 m/s² selama 4 sekon. Tentukan kecepatan akhirnya.</p>
    <p><strong>Penyelesaian:</strong></p>
    <p>v<sub>t</sub> = v<sub>0</sub> + at</p>
    <p>v<sub>t</sub> = 5 + (2 × 4)</p>
    <p>v<sub>t</sub> = 5 + 8</p>
    <p><strong>v<sub>t</sub> = 13 m/s</strong></p>
</div>

<h2>7. Percepatan</h2>

<p>Percepatan adalah perubahan kecepatan setiap satuan waktu. Benda mengalami percepatan apabila kecepatannya berubah, baik bertambah maupun berkurang.</p>


<div class="lesson-visual">
    <div class="visual-title">Rumus percepatan rata-rata</div>
    <div class="visual-equation">
        a = (vₜ − v₀) / t
    </div>
    <p>Percepatan memiliki satuan meter per sekon kuadrat (m/s²).</p>
</div>


<div class="lesson-example">
    <strong>Contoh soal:</strong>
    <p>Kecepatan sebuah mobil berubah dari 10 m/s menjadi 20 m/s dalam waktu 5 sekon. Tentukan percepatannya.</p>
    <p><strong>Penyelesaian:</strong></p>
    <p>a = (20 - 10) / 5</p>
    <p>a = 10 / 5</p>
    <p><strong>a = 2 m/s²</strong></p>
</div>

<h2>8. Grafik Gerak Lurus</h2>

<p>Gerak lurus dapat dianalisis menggunakan grafik posisi terhadap waktu dan kecepatan terhadap waktu.</p>

<table>
<thead>
<tr>
    <th>Jenis Grafik</th>
    <th>Makna</th>
</tr>
</thead>
<tbody>
<tr><td>Posisi-waktu pada GLB</td><td>Garis lurus dengan kemiringan tetap.</td></tr>
<tr><td>Kecepatan-waktu pada GLB</td><td>Garis horizontal karena kecepatan tetap.</td></tr>
<tr><td>Kecepatan-waktu pada GLBB</td><td>Garis miring karena kecepatan berubah teratur.</td></tr>
<tr><td>Posisi-waktu pada GLBB</td><td>Berbentuk kurva.</td></tr>
</tbody>
</table>

<h2>9. Penerapan dalam Kehidupan Sehari-hari</h2>

<p>Konsep GLB dapat ditemukan pada kendaraan yang bergerak dengan kecepatan tetap di jalan lurus. Sementara itu, GLBB dapat ditemukan ketika kendaraan mulai bergerak, mempercepat laju, atau melakukan pengereman.</p>

<p>Konsep gerak lurus juga digunakan dalam perancangan transportasi, analisis keselamatan berkendara, dan perhitungan waktu perjalanan.</p>

<div class="lesson-example">
    <strong>Contoh penerapan:</strong>
    <p>Sebuah kendaraan bergerak dengan kecepatan 20 m/s selama 30 sekon tanpa mengalami perubahan kecepatan.</p>
    <p>Jarak = 20 × 30</p>
    <p><strong>Jarak = 600 meter.</strong></p>
    <p>Artinya, kendaraan menempuh jarak 600 meter selama 30 sekon.</p>
</div>

<h2>10. Rangkuman</h2>

<ul>
    <li>Gerak merupakan perubahan posisi benda terhadap titik acuan.</li>
    <li>Jarak adalah panjang lintasan, sedangkan perpindahan adalah perubahan posisi.</li>
    <li>Kelajuan didasarkan pada jarak, sedangkan kecepatan didasarkan pada perpindahan.</li>
    <li>GLB memiliki kecepatan tetap dan percepatan nol.</li>
    <li>GLBB memiliki percepatan tetap sehingga kecepatannya berubah secara teratur.</li>
    <li>Percepatan menunjukkan perubahan kecepatan setiap satuan waktu.</li>
</ul>
HTML
            ],

            // MATERI 3
            [
                'title' => 'Hukum Newton dan Penerapannya',
                'content' => <<<'HTML'
<h2>1. Pengantar</h2>

<p>Setiap hari kita melihat benda bergerak, berhenti, berubah arah, atau mengalami perubahan kecepatan. Ketika seseorang mendorong meja, menarik gerobak, atau menendang bola, terdapat gaya yang bekerja pada benda tersebut.</p>

<p>Hubungan antara gaya dan gerak dijelaskan melalui tiga hukum Newton. Hukum ini menjadi dasar penting dalam mekanika klasik dan digunakan untuk menganalisis gerak berbagai benda.</p>

<h2>2. Pengertian Gaya</h2>

<p>Gaya adalah tarikan atau dorongan yang dapat menyebabkan benda mengalami perubahan gerak, arah, kecepatan, atau bentuk. Gaya merupakan besaran vektor karena memiliki besar dan arah.</p>

<p>Dalam Sistem Internasional, satuan gaya adalah Newton (N).</p>

<div class="lesson-visual">
    <div class="visual-title">Ilustrasi gaya pada benda</div>
    <svg viewBox="0 0 340 145" width="100%" role="img" aria-label="Ilustrasi seseorang memberikan gaya dorong pada sebuah kotak">
        <rect x="115" y="55" width="80" height="60" rx="5" fill="#0ea5e9" fill-opacity="0.18" stroke="#0284c7" stroke-width="2"/>
        <path d="M30 85 H105 M95 75 L105 85 L95 95" stroke="#16a34a" stroke-width="3" fill="none"/>
        <path d="M25 115 H310" stroke="currentColor" stroke-width="2"/>
        <text x="65" y="68" fill="currentColor" font-size="12" text-anchor="middle">Gaya</text>
        <text x="155" y="90" fill="currentColor" font-size="12" text-anchor="middle">Kotak</text>
    </svg>
    <p>Gaya dorong dapat menyebabkan benda bergerak apabila resultan gaya tidak nol.</p>
</div>

<h2>3. Jenis-Jenis Gaya</h2>

<p>Dalam fisika, terdapat berbagai jenis gaya yang dapat bekerja pada suatu benda.</p>

<table>
<thead>
<tr>
    <th>Jenis Gaya</th>
    <th>Pengertian</th>
    <th>Contoh</th>
</tr>
</thead>
<tbody>
<tr><td>Gaya berat</td><td>Gaya gravitasi yang bekerja pada benda.</td><td>Buah jatuh dari pohon.</td></tr>
<tr><td>Gaya normal</td><td>Gaya tegak lurus dari permukaan terhadap benda.</td><td>Meja menopang buku.</td></tr>
<tr><td>Gaya gesek</td><td>Gaya yang menghambat gerak relatif dua permukaan.</td><td>Gesekan ban dengan jalan.</td></tr>
<tr><td>Gaya tegangan tali</td><td>Gaya yang diteruskan melalui tali yang tegang.</td><td>Ember yang ditarik menggunakan tali.</td></tr>
<tr><td>Gaya pegas</td><td>Gaya yang muncul akibat perubahan bentuk pegas.</td><td>Ketapel dan pegas.</td></tr>
</tbody>
</table>

<h2>4. Hukum I Newton (Hukum Kelembaman)</h2>

<p>Hukum I Newton menyatakan bahwa benda akan tetap diam atau bergerak lurus beraturan apabila resultan gaya yang bekerja padanya sama dengan nol.</p>

<div class="lesson-visual">
    <div class="visual-title">Prinsip kelembaman</div>
    <div class="visual-equation">ΣF = 0</div>
    <p>Benda mempertahankan keadaan geraknya selama tidak ada resultan gaya yang mengubah keadaan tersebut.</p>
</div>

<p>Kecenderungan benda untuk mempertahankan keadaan diam atau geraknya disebut kelembaman atau inersia.</p>

<div class="lesson-example">
    <strong>Contoh dalam kehidupan sehari-hari:</strong>
    <p>Ketika bus yang sedang berjalan tiba-tiba direm, tubuh penumpang cenderung terdorong ke depan. Hal ini terjadi karena tubuh mempertahankan keadaan geraknya.</p>
</div>

<h2>5. Hukum II Newton</h2>

<p>Hukum II Newton menjelaskan hubungan antara resultan gaya, massa, dan percepatan benda. Percepatan benda sebanding dengan resultan gaya dan berbanding terbalik dengan massanya.</p>

<div class="lesson-visual">
    <div class="visual-title">Persamaan Hukum II Newton</div>
    <div class="visual-equation">ΣF = m × a</div>
    <p>Keterangan:</p>
    <ul>
        <li>ΣF = resultan gaya (Newton)</li>
        <li>m = massa benda (kg)</li>
        <li>a = percepatan (m/s²)</li>
    </ul>
</div>

<p>Jika gaya yang diberikan semakin besar sementara massa tetap, percepatan benda akan semakin besar. Sebaliknya, untuk gaya yang sama, benda dengan massa lebih besar akan memiliki percepatan lebih kecil.</p>

<div class="lesson-example">
    <strong>Contoh soal Hukum II Newton:</strong>
    <p>Sebuah benda memiliki massa 5 kg dan mengalami percepatan 3 m/s². Berapakah resultan gaya yang bekerja pada benda?</p>
    <p><strong>Penyelesaian:</strong></p>
    <p>ΣF = m × a</p>
    <p>ΣF = 5 × 3</p>
    <p><strong>ΣF = 15 N</strong></p>
</div>

<h2>6. Hukum III Newton (Aksi dan Reaksi)</h2>

<p>Hukum III Newton menyatakan bahwa setiap aksi akan menimbulkan reaksi yang sama besar tetapi berlawanan arah. Gaya aksi dan reaksi bekerja pada dua benda yang berbeda sehingga tidak saling menghilangkan pada satu benda yang sama.</p>

<div class="lesson-visual">
    <div class="visual-title">Ilustrasi gaya aksi dan reaksi</div>
    <svg viewBox="0 0 340 155" width="100%" role="img" aria-label="Dua benda memberikan gaya yang sama besar dan berlawanan arah">
        <rect x="120" y="55" width="100" height="45" rx="5" fill="#0ea5e9" fill-opacity="0.15" stroke="#0284c7" stroke-width="2"/>
        <path d="M120 77 H35 M45 67 L35 77 L45 87" stroke="#16a34a" stroke-width="3" fill="none"/>
        <path d="M220 77 H305 M295 67 L305 77 L295 87" stroke="#f59e0b" stroke-width="3" fill="none"/>
        <g fill="currentColor" font-size="12" text-anchor="middle">
            <text x="77" y="50">Gaya Aksi</text>
            <text x="263" y="50">Gaya Reaksi</text>
            <text x="170" y="83">Benda</text>
            <text x="170" y="130">Sama besar, berlawanan arah</text>
        </g>
    </svg>
</div>

<p>Secara matematis, hubungan gaya aksi dan reaksi dapat ditulis:</p>

<div class="lesson-visual">
    <div class="visual-title">Hukum III Newton</div>

    <div class="visual-equation" style="display:block; text-align:center; white-space:nowrap;">
        F<sub>aksi</sub> = -F<sub>reaksi</sub>
    </div>

    <p>Tanda negatif menunjukkan bahwa kedua gaya memiliki arah yang berlawanan.</p>
</div>

<div class="lesson-example">
    <strong>Contoh dalam kehidupan sehari-hari:</strong>
    <p>Saat seseorang berjalan, kaki mendorong tanah ke arah belakang. Tanah memberikan gaya reaksi ke arah depan sehingga tubuh dapat bergerak maju.</p>
</div>

<h2>7. Gaya Berat dan Gaya Normal</h2>

<p>Gaya berat adalah gaya gravitasi yang bekerja pada benda. Besarnya dipengaruhi oleh massa benda dan percepatan gravitasi.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus gaya berat</div>
    <div class="visual-equation">w = m × g</div>
    <p>Keterangan:</p>
    <ul>
        <li>w = berat benda (N)</li>
        <li>m = massa benda (kg)</li>
        <li>g = percepatan gravitasi (m/s²)</li>
    </ul>
</div>

<p>Gaya normal merupakan gaya yang diberikan permukaan kepada benda dan arahnya tegak lurus terhadap permukaan tersebut.</p>

<div class="lesson-visual">
    <div class="visual-title">Diagram gaya pada benda di atas meja</div>

    <svg viewBox="0 0 500 300" width="100%" role="img"
         aria-label="Diagram gaya normal ke atas dan gaya berat ke bawah pada benda">

        <!-- Permukaan meja -->
        <line x1="100" y1="175" x2="400" y2="175"
              stroke="#475569" stroke-width="5"/>

        <!-- Benda -->
        <rect x="190" y="115" width="120" height="60"
              rx="8" fill="#cce8f7"
              stroke="#0284c7" stroke-width="3"/>

        <text x="250" y="150"
              text-anchor="middle"
              font-size="17" fill="#334155">Benda</text>

        <!-- Panah gaya normal -->
        <line x1="250" y1="115" x2="250" y2="48"
              stroke="#16a34a" stroke-width="4"/>
        <polygon points="250,38 241,53 259,53"
                 fill="#16a34a"/>

        <!-- Label gaya normal -->
        <text x="270" y="48"
              font-size="16" fill="#15803d"
              text-anchor="start">Gaya normal (N)</text>

        <!-- Panah gaya berat -->
        <line x1="250" y1="175" x2="250" y2="240"
              stroke="#f59e0b" stroke-width="4"/>
        <polygon points="250,250 241,235 259,235"
                 fill="#f59e0b"/>

        <!-- Label gaya berat -->
        <text x="270" y="235"
              font-size="16" fill="#b45309"
              text-anchor="start">Gaya berat (w)</text>

        <!-- Label meja -->
        <text x="250" y="200"
              font-size="15" fill="#475569"
              text-anchor="middle">Meja</text>
    </svg>

    <p>Jika benda diam di atas permukaan datar dan tidak ada gaya vertikal lain, besar gaya normal sama dengan berat benda.</p>
</div>

<div class="lesson-example">
    <strong>Contoh soal gaya berat:</strong>
    <p>Sebuah benda memiliki massa 4 kg. Jika percepatan gravitasi 10 m/s², tentukan berat benda tersebut.</p>
    <p><strong>Penyelesaian:</strong></p>
    <p>w = m × g</p>
    <p>w = 4 × 10</p>
    <p><strong>w = 40 N</strong></p>
</div>

<h2>8. Resultan Gaya</h2>

<p>Resultan gaya adalah jumlah seluruh gaya yang bekerja pada suatu benda dengan memperhatikan arah masing-masing gaya.</p>

<p>Apabila dua gaya bekerja pada arah yang sama, besar resultannya diperoleh dengan menjumlahkan kedua gaya. Apabila kedua gaya berlawanan arah, besar resultannya diperoleh dengan mengurangkan gaya yang lebih besar dengan gaya yang lebih kecil.</p>

<table>
<thead>
<tr>
    <th>Kondisi</th>
    <th>Rumus Resultan</th>
    <th>Contoh</th>
</tr>
</thead>
<tbody>
<tr><td>Searah</td><td>R = F₁ + F₂</td><td>5 N + 3 N = 8 N</td></tr>
<tr><td>Berlawanan arah</td><td>R = F₁ - F₂</td><td>10 N - 4 N = 6 N</td></tr>
<tr><td>Seimbang</td><td>R = 0</td><td>5 N - 5 N = 0 N</td></tr>
</tbody>
</table>

<div class="lesson-example">
    <strong>Contoh soal resultan gaya:</strong>
    <p>Dua orang mendorong sebuah meja. Orang pertama memberikan gaya 30 N ke kanan, sedangkan orang kedua memberikan gaya 10 N ke kiri. Tentukan resultan gaya.</p>
    <p><strong>Penyelesaian:</strong></p>
    <p>R = 30 - 10</p>
    <p><strong>R = 20 N ke kanan.</strong></p>
</div>

<h2>9. Penerapan Hukum Newton dalam Kehidupan</h2>

<p>Hukum Newton digunakan untuk menjelaskan berbagai peristiwa yang terjadi di sekitar kita.</p>

<table>
<thead>
<tr>
    <th>Peristiwa</th>
    <th>Hukum Newton</th>
    <th>Penjelasan</th>
</tr>
</thead>
<tbody>
<tr><td>Penumpang terdorong saat bus direm.</td><td>Hukum I</td><td>Tubuh mempertahankan keadaan geraknya.</td></tr>
<tr><td>Troli semakin cepat saat didorong lebih kuat.</td><td>Hukum II</td><td>Gaya resultan memengaruhi percepatan.</td></tr>
<tr><td>Roket meluncur ke atas.</td><td>Hukum III</td><td>Gas didorong ke bawah dan roket mendapat gaya reaksi ke atas.</td></tr>
<tr><td>Berjalan di atas tanah.</td><td>Hukum III</td><td>Kaki mendorong tanah dan tanah memberikan gaya reaksi.</td></tr>
</tbody>
</table>

<h2>10. Rangkuman</h2>

<ul>
    <li>Gaya merupakan tarikan atau dorongan yang dapat memengaruhi gerak benda.</li>
    <li>Hukum I Newton menjelaskan kelembaman atau inersia.</li>
    <li>Hukum II Newton menyatakan hubungan antara gaya, massa, dan percepatan melalui persamaan ΣF = m × a.</li>
    <li>Hukum III Newton menjelaskan bahwa aksi dan reaksi sama besar serta berlawanan arah.</li>
    <li>Gaya berat dipengaruhi oleh massa dan percepatan gravitasi.</li>
    <li>Resultan gaya merupakan jumlah seluruh gaya dengan memperhatikan arahnya.</li>
</ul>
HTML
            ],

        ];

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

        $this->command->info('Berhasil memperbarui tepat 3 materi Fisika kelas 10.');
    }
}