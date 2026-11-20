<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Material;
use App\Models\Subject;

class FisikaKelas11Seeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Fisika')->first();

        if (!$subject) {
            $this->command->error('Mata pelajaran Fisika tidak ditemukan.');
            return;
        }

        Material::where('subject_id', $subject->id)
            ->where('grade', '11')
            ->whereNotIn('title', [
                'Elastisitas dan Hukum Hooke',
                'Fluida Statis',
                'Suhu, Kalor, dan Perpindahan Kalor',
            ])
            ->delete();

        $materials = [

            // MATERI 1: ELASTISITAS DAN HUKUM HOOKE
            [
                'title' => 'Elastisitas dan Hukum Hooke',
                'content' => <<<'HTML'
<h2>1. Pengantar Elastisitas</h2>
<p>Elastisitas merupakan sifat suatu benda yang memungkinkan benda tersebut kembali ke bentuk dan ukuran semula setelah gaya yang bekerja padanya dihilangkan. Ketika suatu benda diberi gaya, benda dapat mengalami perubahan bentuk, panjang, atau volume. Apabila perubahan tersebut dapat kembali seperti keadaan awal, benda dikatakan memiliki sifat elastis.</p>

<p>Elastisitas banyak ditemukan dalam kehidupan sehari-hari. Contohnya adalah pegas pada kendaraan, karet gelang, kasur pegas, dan busur panah. Ketika benda-benda tersebut diberi gaya, bentuknya berubah. Namun, selama batas elastisnya tidak terlampaui, benda dapat kembali ke bentuk semula.</p>

<h2>2. Benda Elastis dan Plastis</h2>
<p>Berdasarkan kemampuan benda untuk kembali ke bentuk awal, bahan dapat dibedakan menjadi benda elastis dan benda plastis.</p>

<table>
<thead>
<tr><th>Jenis Benda</th><th>Pengertian</th><th>Contoh</th></tr>
</thead>
<tbody>
<tr><td>Elastis</td><td>Dapat kembali ke bentuk semula setelah gaya dihilangkan.</td><td>Pegas, karet gelang, dan busur panah.</td></tr>
<tr><td>Plastis</td><td>Mengalami perubahan bentuk permanen setelah diberi gaya.</td><td>Plastisin, tanah liat, dan adonan.</td></tr>
</tbody>
</table>

<p>Setiap benda elastis memiliki batas elastis. Jika gaya yang diberikan terlalu besar hingga melewati batas tersebut, benda dapat mengalami perubahan bentuk permanen atau bahkan patah.</p>

<h2>3. Tegangan dan Regangan</h2>
<p>Tegangan atau <i>stress</i> adalah besarnya gaya yang bekerja tegak lurus pada setiap satuan luas penampang benda. Tegangan menunjukkan seberapa besar beban yang diterima oleh suatu bahan.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus tegangan</div>
    <div class="visual-equation">σ = F / A</div>
    <p>Keterangan:</p>
    <ul>
        <li>σ = tegangan (Pa atau N/m²)</li>
        <li>F = gaya yang bekerja (N)</li>
        <li>A = luas penampang (m²)</li>
    </ul>
</div>

<p>Regangan atau <i>strain</i> merupakan perbandingan antara perubahan panjang benda dengan panjang awalnya. Regangan tidak memiliki satuan karena merupakan perbandingan dua besaran panjang.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus regangan</div>
    <div class="visual-equation">e = ΔL / L₀</div>
    <p>Keterangan:</p>
    <ul>
        <li>e = regangan</li>
        <li>ΔL = perubahan panjang (m)</li>
        <li>L₀ = panjang awal (m)</li>
    </ul>
</div>

<h2>4. Modulus Young</h2>
<p>Modulus Young merupakan ukuran kemampuan suatu bahan untuk mempertahankan bentuknya ketika diberi gaya tarik atau tekan. Nilai modulus Young menunjukkan tingkat kekakuan suatu bahan. Semakin besar nilai modulus Young, semakin sulit bahan tersebut mengalami perubahan bentuk untuk tegangan yang sama.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus modulus Young</div>
    <div class="visual-equation">E = σ / e</div>
    <div class="visual-equation">E = (F × L₀) / (A × ΔL)</div>
    <p>Keterangan:</p>
    <ul>
        <li>E = modulus Young (Pa)</li>
        <li>F = gaya (N)</li>
        <li>L₀ = panjang awal (m)</li>
        <li>A = luas penampang (m²)</li>
        <li>ΔL = perubahan panjang (m)</li>
    </ul>
</div>

<h2>5. Hukum Hooke</h2>
<p>Hukum Hooke menjelaskan hubungan antara gaya yang diberikan pada pegas dengan perubahan panjang yang dialami pegas. Selama pegas masih berada dalam batas elastisnya, pertambahan panjang pegas berbanding lurus dengan gaya yang diberikan.</p>

<div class="lesson-visual">
    <div class="visual-title">Persamaan Hukum Hooke</div>
    <div class="visual-equation">F = k × Δx</div>
    <p>Keterangan:</p>
    <ul>
        <li>F = gaya pegas (N)</li>
        <li>k = konstanta pegas (N/m)</li>
        <li>Δx = perubahan panjang pegas (m)</li>
    </ul>
</div>

<p>Konstanta pegas menunjukkan tingkat kekakuan suatu pegas. Pegas dengan konstanta besar membutuhkan gaya lebih besar untuk menghasilkan pertambahan panjang yang sama dibandingkan pegas dengan konstanta kecil.</p>

<div class="lesson-visual">
    <div class="visual-title">Ilustrasi perubahan panjang pegas</div>
    <svg viewBox="0 0 340 150" width="100%" role="img" aria-label="Ilustrasi pegas sebelum dan sesudah diberi gaya">
        <g fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20 25 H55 L60 15 L70 35 L80 15 L90 35 L100 15 L110 35 L120 25 H155"/>
            <path d="M20 95 H55 L60 75 L70 115 L80 75 L90 115 L100 75 L110 115 L120 75 L130 115 L140 75 L150 115 L160 75 L170 115 L180 95 H215"/>
            <path d="M20 10 V125 M20 125 H225"/>
        </g>
        <g fill="currentColor" font-size="11">
            <text x="230" y="29">Sebelum</text>
            <text x="230" y="42">ditarik</text>
            <text x="230" y="93">Sesudah</text>
            <text x="230" y="106">ditarik</text>
        </g>
        <path d="M185 95 H210 M203 88 L210 95 L203 102" stroke="#16a34a" stroke-width="2" fill="none"/>
    </svg>
    <p>Ketika gaya diberikan, panjang pegas bertambah. Setelah gaya dihilangkan, pegas dapat kembali ke panjang awal selama batas elastisnya tidak terlampaui.</p>
</div>

<h2>6. Susunan Pegas</h2>
<p>Beberapa pegas dapat disusun secara seri maupun paralel. Susunan tersebut memengaruhi konstanta pegas pengganti.</p>

<h3>a. Susunan Seri</h3>
<p>Pada susunan seri, beberapa pegas dihubungkan secara berurutan. Pertambahan panjang total merupakan jumlah pertambahan panjang masing-masing pegas.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus konstanta pegas seri</div>
    <div class="visual-equation">1/kₛ = 1/k₁ + 1/k₂ + 1/k₃</div>
    <p>Untuk dua pegas:</p>
    <div class="visual-equation">kₛ = (k₁ × k₂) / (k₁ + k₂)</div>
</div>

<h3>b. Susunan Paralel</h3>
<p>Pada susunan paralel, beberapa pegas dipasang berdampingan. Beban terbagi pada beberapa pegas sehingga konstanta pegas pengganti menjadi lebih besar.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus konstanta pegas paralel</div>
    <div class="visual-equation">kₚ = k₁ + k₂ + k₃</div>
</div>

<table>
<thead>
<tr><th>Karakteristik</th><th>Susunan Seri</th><th>Susunan Paralel</th></tr>
</thead>
<tbody>
<tr><td>Susunan</td><td>Berurutan.</td><td>Berdampingan.</td></tr>
<tr><td>Konstanta pengganti</td><td>Lebih kecil.</td><td>Lebih besar.</td></tr>
<tr><td>Pertambahan panjang</td><td>Terbagi pada pegas.</td><td>Pegas mengalami perubahan panjang yang sama.</td></tr>
</tbody>
</table>

<h2>7. Energi Potensial Pegas</h2>
<p>Pegas yang diregangkan atau ditekan dapat menyimpan energi potensial elastis. Energi tersebut tersimpan selama pegas mengalami perubahan bentuk dan dapat dilepaskan ketika pegas kembali ke keadaan awal.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus energi potensial elastis</div>
    <div class="visual-equation">Eₚ = ½ k(Δx)²</div>
    <p>Keterangan:</p>
    <ul>
        <li>Eₚ = energi potensial elastis (J)</li>
        <li>k = konstanta pegas (N/m)</li>
        <li>Δx = perubahan panjang (m)</li>
    </ul>
</div>

<h2>8. Penerapan Elastisitas dalam Kehidupan</h2>
<p>Konsep elastisitas dimanfaatkan dalam berbagai peralatan yang digunakan manusia. Penerapannya antara lain:</p>
<ul>
    <li>Suspensi kendaraan menggunakan pegas untuk membantu meredam guncangan.</li>
    <li>Kasur pegas memanfaatkan sifat elastis untuk menopang tubuh.</li>
    <li>Busur panah menyimpan energi potensial elastis ketika ditarik.</li>
    <li>Timbangan pegas memanfaatkan perubahan panjang pegas untuk mengukur gaya atau berat.</li>
    <li>Peralatan olahraga menggunakan bahan elastis untuk menghasilkan gerakan atau pantulan.</li>
</ul>

<h2>9. Contoh Perhitungan</h2>
<div class="lesson-example">
<strong>Contoh 1: Menghitung gaya pegas</strong>
<p>Sebuah pegas memiliki konstanta 200 N/m. Pegas tersebut ditarik sehingga bertambah panjang 0,05 m. Tentukan gaya yang diperlukan!</p>
<p><strong>Diketahui:</strong></p>
<p>k = 200 N/m</p>
<p>Δx = 0,05 m</p>
<p><strong>Penyelesaian:</strong></p>
<p>F = k × Δx</p>
<p>F = 200 × 0,05</p>
<p><strong>F = 10 N</strong></p>
<p>Jadi, gaya yang diperlukan untuk menarik pegas adalah 10 N.</p>
</div>

<div class="lesson-example">
<strong>Contoh 2: Menghitung energi potensial pegas</strong>
<p>Sebuah pegas memiliki konstanta 100 N/m dan ditekan sejauh 0,2 m. Tentukan energi potensial elastis yang tersimpan!</p>
<p><strong>Penyelesaian:</strong></p>
<p>Eₚ = ½ k(Δx)²</p>
<p>Eₚ = ½ × 100 × (0,2)²</p>
<p>Eₚ = 50 × 0,04</p>
<p><strong>Eₚ = 2 J</strong></p>
<p>Jadi, energi potensial elastis yang tersimpan adalah 2 joule.</p>
</div>

<h2>10. Kesimpulan</h2>
<ul>
<li>Elastisitas adalah kemampuan benda untuk kembali ke bentuk semula setelah gaya dihilangkan.</li>
<li>Benda elastis dapat kembali ke bentuk awal, sedangkan benda plastis mengalami perubahan bentuk permanen.</li>
<li>Tegangan merupakan perbandingan gaya terhadap luas penampang, sedangkan regangan merupakan perbandingan perubahan panjang terhadap panjang awal.</li>
<li>Modulus Young menunjukkan tingkat kekakuan suatu bahan.</li>
<li>Hukum Hooke menjelaskan bahwa gaya pegas sebanding dengan perubahan panjang selama batas elastis belum terlampaui.</li>
<li>Pegas dapat disusun secara seri maupun paralel dengan konstanta pengganti yang berbeda.</li>
<li>Pegas yang diregangkan atau ditekan dapat menyimpan energi potensial elastis.</li>
</ul>
HTML
            ],

            // MATERI 2: FLUIDA STATIS
            [
                'title' => 'Fluida Statis',
                'content' => <<<'HTML'
<h2>1. Pengantar Fluida</h2>
<p>Fluida adalah zat yang dapat mengalir dan mengikuti bentuk wadah yang ditempatinya. Fluida terdiri atas zat cair dan gas. Zat cair memiliki volume yang relatif tetap, tetapi bentuknya mengikuti wadah. Sementara itu, gas memiliki bentuk dan volume yang dapat berubah mengikuti ruang yang ditempatinya.</p>

<p>Dalam kehidupan sehari-hari, fluida dapat ditemukan pada air, minyak, udara, gas dalam tabung, dan berbagai zat lain yang dapat mengalir. Fluida statis mempelajari fluida yang berada dalam keadaan diam atau tidak mengalami aliran.</p>

<h2>2. Massa Jenis</h2>
<p>Massa jenis merupakan ukuran massa suatu zat dalam setiap satuan volume. Setiap zat memiliki massa jenis yang berbeda. Besaran ini dapat digunakan untuk membandingkan kerapatan suatu bahan.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus massa jenis</div>
    <div class="visual-equation">ρ = m / V</div>
    <p>Keterangan:</p>
    <ul>
        <li>ρ = massa jenis (kg/m³)</li>
        <li>m = massa benda (kg)</li>
        <li>V = volume benda (m³)</li>
    </ul>
</div>

<p>Semakin besar massa jenis suatu zat, semakin besar massa yang dimiliki zat tersebut untuk volume yang sama. Massa jenis air secara umum digunakan sebesar 1.000 kg/m³.</p>

<h2>3. Tekanan</h2>
<p>Tekanan adalah besar gaya yang bekerja tegak lurus pada setiap satuan luas permukaan. Tekanan dipengaruhi oleh besar gaya dan luas bidang tekan. Semakin besar gaya yang diberikan, semakin besar tekanan yang dihasilkan. Sebaliknya, semakin luas bidang tekan, semakin kecil tekanannya jika gaya tetap.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus tekanan</div>
    <div class="visual-equation">P = F / A</div>
    <p>Keterangan:</p>
    <ul>
        <li>P = tekanan (Pa)</li>
        <li>F = gaya (N)</li>
        <li>A = luas permukaan (m²)</li>
    </ul>
</div>

<h2>4. Tekanan Hidrostatis</h2>
<p>Tekanan hidrostatis adalah tekanan yang diberikan oleh zat cair akibat berat zat cair itu sendiri. Tekanan ini dipengaruhi oleh massa jenis cairan, percepatan gravitasi, dan kedalaman titik yang diukur.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus tekanan hidrostatis</div>
    <div class="visual-equation">Pₕ = ρ × g × h</div>
    <p>Keterangan:</p>
    <ul>
        <li>Pₕ = tekanan hidrostatis (Pa)</li>
        <li>ρ = massa jenis cairan (kg/m³)</li>
        <li>g = percepatan gravitasi (m/s²)</li>
        <li>h = kedalaman (m)</li>
    </ul>
</div>

<p>Semakin dalam posisi suatu titik dari permukaan air, semakin besar tekanan hidrostatis yang diterimanya. Tekanan hidrostatis pada kedalaman yang sama akan memiliki nilai sama apabila fluida memiliki massa jenis dan kondisi gravitasi yang sama.</p>

<div class="lesson-visual">
    <div class="visual-title">Ilustrasi tekanan hidrostatis</div>
    <svg viewBox="0 0 340 190" width="100%" role="img" aria-label="Ilustrasi tekanan air pada tiga kedalaman">
        <rect x="55" y="25" width="180" height="140" rx="4" fill="#0ea5e9" fill-opacity=".12" stroke="#0284c7" stroke-width="2"/>
        <path d="M56 48 H234" stroke="#0284c7" stroke-width="2"/>
        <g fill="#0284c7">
            <circle cx="95" cy="65" r="5"/>
            <circle cx="95" cy="105" r="5"/>
            <circle cx="95" cy="145" r="5"/>
        </g>
        <g stroke="#16a34a" stroke-width="2" fill="none">
            <path d="M110 65 H155 M148 59 L155 65 L148 71"/>
            <path d="M110 105 H180 M173 99 L180 105 L173 111"/>
            <path d="M110 145 H205 M198 139 L205 145 L198 151"/>
        </g>
        <g fill="currentColor" font-size="11">
            <text x="245" y="69">Dangkal</text>
            <text x="245" y="109">Sedang</text>
            <text x="245" y="149">Dalam</text>
            <text x="58" y="17">Permukaan air</text>
        </g>
    </svg>
    <p>Tekanan hidrostatis bertambah seiring bertambahnya kedalaman titik di dalam zat cair.</p>
</div>

<h2>5. Tekanan Mutlak</h2>
<p>Tekanan mutlak merupakan jumlah tekanan atmosfer dengan tekanan hidrostatis pada suatu titik di dalam zat cair. Tekanan ini memperhitungkan tekanan dari udara di atas permukaan zat cair serta tekanan akibat berat cairan.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus tekanan mutlak</div>
    <div class="visual-equation">P mutlak = P atmosfer + ρgh</div>
</div>

<h2>6. Hukum Pascal</h2>
<p>Hukum Pascal menyatakan bahwa tekanan yang diberikan pada fluida dalam ruang tertutup diteruskan sama besar ke segala arah. Prinsip ini memungkinkan gaya kecil digunakan untuk menghasilkan gaya yang lebih besar melalui perbedaan luas penampang.</p>

<div class="lesson-visual">
    <div class="visual-title">Persamaan Hukum Pascal</div>
    <div class="visual-equation">F₁ / A₁ = F₂ / A₂</div>
    <p>Keterangan:</p>
    <ul>
        <li>F₁ = gaya pada penampang kecil (N)</li>
        <li>F₂ = gaya pada penampang besar (N)</li>
        <li>A₁ = luas penampang kecil (m²)</li>
        <li>A₂ = luas penampang besar (m²)</li>
    </ul>
</div>

<p>Hukum Pascal digunakan pada dongkrak hidrolik, rem hidrolik, dan alat pengangkat kendaraan. Pada alat-alat tersebut, tekanan yang diberikan pada fluida diteruskan ke bagian lain sehingga dapat menghasilkan gaya yang diperlukan.</p>

<h2>7. Hukum Archimedes</h2>
<p>Hukum Archimedes menyatakan bahwa benda yang dicelupkan sebagian atau seluruhnya ke dalam fluida akan mengalami gaya ke atas sebesar berat fluida yang dipindahkan oleh benda tersebut. Gaya ke atas ini disebut gaya apung.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus gaya Archimedes</div>
    <div class="visual-equation">Fₐ = ρ × g × V</div>
    <p>Keterangan:</p>
    <ul>
        <li>Fₐ = gaya Archimedes (N)</li>
        <li>ρ = massa jenis fluida (kg/m³)</li>
        <li>g = percepatan gravitasi (m/s²)</li>
        <li>V = volume fluida yang dipindahkan (m³)</li>
    </ul>
</div>

<h2>8. Keadaan Benda dalam Fluida</h2>
<p>Keadaan benda ketika berada di dalam fluida dipengaruhi oleh perbandingan massa jenis benda dengan massa jenis fluida.</p>

<table>
<thead>
<tr><th>Keadaan</th><th>Perbandingan Massa Jenis</th><th>Penjelasan</th></tr>
</thead>
<tbody>
<tr><td>Terapung</td><td>ρ benda lebih kecil dari ρ fluida.</td><td>Sebagian benda berada di atas permukaan fluida.</td></tr>
<tr><td>Melayang</td><td>ρ benda sama dengan ρ fluida.</td><td>Benda berada di dalam fluida tanpa naik atau tenggelam.</td></tr>
<tr><td>Tenggelam</td><td>ρ benda lebih besar dari ρ fluida.</td><td>Benda bergerak menuju dasar fluida.</td></tr>
</tbody>
</table>

<h2>9. Tegangan Permukaan dan Kapilaritas</h2>
<p>Tegangan permukaan adalah kecenderungan permukaan zat cair untuk bertindak seperti lapisan elastis akibat gaya tarik antarmolekul. Fenomena ini menyebabkan permukaan zat cair seolah-olah memiliki lapisan tipis yang dapat menahan benda ringan.</p>

<p>Contohnya adalah serangga tertentu yang dapat berjalan di atas permukaan air. Hal tersebut terjadi karena adanya tegangan permukaan yang membuat permukaan air tidak mudah ditembus.</p>

<p>Kapilaritas adalah peristiwa naik atau turunnya permukaan zat cair dalam pipa berdiameter kecil. Peristiwa ini terjadi akibat interaksi antara gaya tarik antarmolekul zat cair dan gaya tarik antara zat cair dengan dinding pipa.</p>

<p>Contoh kapilaritas dapat ditemukan pada naiknya air dari akar menuju batang tumbuhan dan penyerapan air oleh tisu atau kain.</p>

<h2>10. Penerapan Fluida Statis dalam Kehidupan</h2>
<ul>
    <li>Dongkrak hidrolik memanfaatkan Hukum Pascal untuk mengangkat kendaraan.</li>
    <li>Kapal laut dapat terapung karena gaya apung berdasarkan Hukum Archimedes.</li>
    <li>Bendungan dibuat lebih tebal pada bagian bawah untuk menahan tekanan air yang lebih besar.</li>
    <li>Infus memanfaatkan perbedaan ketinggian untuk membantu aliran cairan.</li>
    <li>Hidrometer digunakan untuk mengukur massa jenis zat cair.</li>
    <li>Penyerapan air oleh tisu merupakan contoh peristiwa kapilaritas.</li>
</ul>

<h2>11. Contoh Perhitungan</h2>
<div class="lesson-example">
<strong>Contoh 1: Menghitung tekanan hidrostatis</strong>
<p>Sebuah titik berada pada kedalaman 2 meter di dalam air. Jika massa jenis air 1.000 kg/m³ dan gravitasi 10 m/s², tentukan tekanan hidrostatisnya!</p>
<p><strong>Diketahui:</strong></p>
<p>ρ = 1.000 kg/m³</p>
<p>g = 10 m/s²</p>
<p>h = 2 m</p>
<p><strong>Penyelesaian:</strong></p>
<p>Pₕ = ρ × g × h</p>
<p>Pₕ = 1.000 × 10 × 2</p>
<p><strong>Pₕ = 20.000 Pa</strong></p>
<p>Jadi, tekanan hidrostatis pada kedalaman 2 meter adalah 20.000 Pa.</p>
</div>

<div class="lesson-example">
<strong>Contoh 2: Menghitung gaya Archimedes</strong>
<p>Sebuah benda memindahkan air sebanyak 0,003 m³. Jika massa jenis air 1.000 kg/m³ dan gravitasi 10 m/s², tentukan gaya apungnya!</p>
<p><strong>Penyelesaian:</strong></p>
<p>Fₐ = ρ × g × V</p>
<p>Fₐ = 1.000 × 10 × 0,003</p>
<p><strong>Fₐ = 30 N</strong></p>
<p>Jadi, gaya apung yang dialami benda adalah 30 N.</p>
</div>

<h2>12. Kesimpulan</h2>
<ul>
<li>Fluida adalah zat yang dapat mengalir, terdiri atas zat cair dan gas.</li>
<li>Massa jenis merupakan perbandingan massa terhadap volume.</li>
<li>Tekanan dipengaruhi oleh besar gaya dan luas bidang tekan.</li>
<li>Tekanan hidrostatis bertambah seiring bertambahnya kedalaman.</li>
<li>Hukum Pascal menjelaskan penerusan tekanan pada fluida dalam ruang tertutup.</li>
<li>Hukum Archimedes menjelaskan gaya apung yang dialami benda ketika berada di dalam fluida.</li>
<li>Benda dapat terapung, melayang, atau tenggelam bergantung pada perbandingan massa jenisnya dengan fluida.</li>
<li>Tegangan permukaan dan kapilaritas merupakan fenomena yang terjadi pada zat cair.</li>
</ul>
HTML
            ],

            // MATERI 3: SUHU, KALOR, DAN PERPINDAHAN KALOR
            [
                'title' => 'Suhu, Kalor, dan Perpindahan Kalor',
                'content' => <<<'HTML'
<h2>1. Pengantar Suhu dan Kalor</h2>
<p>Suhu dan kalor merupakan dua konsep fisika yang saling berkaitan, tetapi memiliki pengertian berbeda. Suhu menyatakan derajat panas atau dinginnya suatu benda, sedangkan kalor merupakan energi yang berpindah akibat adanya perbedaan suhu.</p>

<p>Dalam kehidupan sehari-hari, konsep suhu dan kalor dapat ditemukan ketika air dipanaskan, es mencair, makanan dimasak, atau tubuh menerima panas dari sinar Matahari.</p>

<h2>2. Pengertian Suhu</h2>
<p>Suhu adalah besaran fisika yang menyatakan derajat panas atau dinginnya suatu benda. Suhu berkaitan dengan energi kinetik rata-rata partikel penyusun benda. Semakin tinggi suhu suatu benda, semakin besar energi kinetik rata-rata partikelnya.</p>

<p>Suhu dapat diukur menggunakan termometer. Dalam Sistem Internasional, satuan suhu adalah Kelvin (K). Selain Kelvin, skala Celsius, Fahrenheit, dan Reamur juga sering digunakan.</p>

<h2>3. Skala dan Konversi Suhu</h2>
<p>Beberapa skala suhu memiliki titik beku dan titik didih air yang berbeda. Perbandingan tersebut dapat digunakan untuk mengubah nilai suhu dari satu skala ke skala lainnya.</p>

<table>
<thead>
<tr><th>Skala</th><th>Titik Beku Air</th><th>Titik Didih Air</th></tr>
</thead>
<tbody>
<tr><td>Celsius</td><td>0°C</td><td>100°C</td></tr>
<tr><td>Fahrenheit</td><td>32°F</td><td>212°F</td></tr>
<tr><td>Reamur</td><td>0°R</td><td>80°R</td></tr>
<tr><td>Kelvin</td><td>273 K</td><td>373 K</td></tr>
</tbody>
</table>

<div class="lesson-visual">
    <div class="visual-title">Rumus konversi suhu</div>
    <div class="visual-equation">F = (9/5 × C) + 32</div>
    <div class="visual-equation">R = 4/5 × C</div>
    <div class="visual-equation">K = C + 273</div>
    <p>Keterangan: C = Celsius, F = Fahrenheit, R = Reamur, dan K = Kelvin.</p>
</div>

<div class="lesson-example">
<strong>Contoh: Mengubah Celsius menjadi Kelvin</strong>
<p>Suhu suatu benda adalah 30°C. Tentukan suhu tersebut dalam Kelvin.</p>
<p>K = C + 273</p>
<p>K = 30 + 273</p>
<p><strong>K = 303 K</strong></p>
</div>

<h2>4. Pengertian Kalor</h2>
<p>Kalor adalah energi yang berpindah dari benda bersuhu lebih tinggi ke benda bersuhu lebih rendah karena adanya perbedaan suhu. Perpindahan kalor akan berlangsung sampai tercapai kesetimbangan termal, yaitu keadaan ketika suhu benda-benda yang berinteraksi menjadi sama.</p>

<p>Kalor bukanlah suhu. Kalor merupakan energi yang berpindah, sedangkan suhu merupakan ukuran keadaan termal suatu benda. Satuan kalor dalam Sistem Internasional adalah joule (J). Satuan lain yang sering digunakan adalah kalori (kal), dengan hubungan 1 kalori = 4,2 joule.</p>

<h2>5. Kalor untuk Mengubah Suhu</h2>
<p>Ketika suatu benda menerima atau melepaskan kalor, suhunya dapat berubah. Besarnya kalor dipengaruhi oleh massa benda, kalor jenis, dan perubahan suhu yang dialami.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus kalor</div>
    <div class="visual-equation">Q = m × c × ΔT</div>
    <p>Keterangan:</p>
    <ul>
        <li>Q = kalor (J)</li>
        <li>m = massa benda (kg)</li>
        <li>c = kalor jenis (J/kg°C)</li>
        <li>ΔT = perubahan suhu (°C)</li>
    </ul>
</div>

<p>Kalor jenis adalah banyaknya kalor yang diperlukan untuk menaikkan suhu satu kilogram zat sebesar satu derajat Celsius. Setiap bahan memiliki kalor jenis yang berbeda.</p>

<h2>6. Kapasitas Kalor</h2>
<p>Kapasitas kalor merupakan banyaknya kalor yang diperlukan untuk menaikkan suhu suatu benda sebesar satu derajat Celsius. Kapasitas kalor bergantung pada massa dan jenis bahan penyusun benda.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus kapasitas kalor</div>
    <div class="visual-equation">C = Q / ΔT</div>
    <div class="visual-equation">C = m × c</div>
    <p>Keterangan:</p>
    <ul>
        <li>C = kapasitas kalor (J/°C)</li>
        <li>Q = kalor (J)</li>
        <li>ΔT = perubahan suhu (°C)</li>
        <li>m = massa (kg)</li>
        <li>c = kalor jenis (J/kg°C)</li>
    </ul>
</div>

<h2>7. Kalor Laten dan Perubahan Wujud</h2>
<p>Kalor laten merupakan kalor yang digunakan untuk mengubah wujud zat tanpa mengubah suhunya selama proses perubahan wujud berlangsung. Energi kalor digunakan untuk mengubah susunan atau ikatan antarmolekul zat.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus kalor laten</div>
    <div class="visual-equation">Q = m × L</div>
    <p>Keterangan:</p>
    <ul>
        <li>Q = kalor (J)</li>
        <li>m = massa zat (kg)</li>
        <li>L = kalor laten (J/kg)</li>
    </ul>
</div>

<p>Perubahan wujud yang melibatkan kalor laten antara lain:</p>
<ul>
    <li>Mencair: perubahan zat padat menjadi cair.</li>
    <li>Membeku: perubahan zat cair menjadi padat.</li>
    <li>Menguap: perubahan zat cair menjadi gas.</li>
    <li>Mengembun: perubahan gas menjadi cair.</li>
    <li>Menyublim: perubahan zat padat menjadi gas.</li>
    <li>Mengkristal: perubahan gas menjadi padat.</li>
</ul>

<h2>8. Asas Black</h2>
<p>Asas Black menyatakan bahwa kalor yang dilepaskan oleh benda bersuhu lebih tinggi sama dengan kalor yang diterima oleh benda bersuhu lebih rendah, apabila tidak ada kalor yang hilang ke lingkungan.</p>

<div class="lesson-visual">
    <div class="visual-title">Persamaan Asas Black</div>
    <div class="visual-equation">Q lepas = Q terima</div>
</div>

<p>Prinsip ini digunakan untuk menentukan suhu akhir campuran dua benda atau dua zat yang memiliki suhu berbeda. Benda yang lebih panas akan melepaskan kalor, sedangkan benda yang lebih dingin akan menerima kalor.</p>

<h2>9. Perpindahan Kalor</h2>
<p>Kalor dapat berpindah dari satu tempat ke tempat lain melalui tiga cara, yaitu konduksi, konveksi, dan radiasi.</p>

<h3>a. Konduksi</h3>
<p>Konduksi adalah perpindahan kalor melalui suatu zat tanpa disertai perpindahan partikel zat secara keseluruhan. Perpindahan ini banyak terjadi pada benda padat, terutama logam.</p>

<p>Contohnya adalah sendok logam yang menjadi panas ketika salah satu ujungnya dimasukkan ke dalam air panas. Kalor merambat dari bagian sendok yang panas menuju bagian lainnya.</p>

<h3>b. Konveksi</h3>
<p>Konveksi adalah perpindahan kalor yang disertai perpindahan partikel zat. Konveksi umumnya terjadi pada zat cair dan gas. Ketika bagian fluida dipanaskan, massa jenisnya dapat berubah sehingga terjadi pergerakan fluida.</p>

<p>Contohnya adalah air yang bergerak ketika dipanaskan dalam panci, angin darat, dan angin laut.</p>

<h3>c. Radiasi</h3>
<p>Radiasi adalah perpindahan kalor melalui gelombang elektromagnetik tanpa memerlukan medium perantara. Karena tidak membutuhkan medium, radiasi dapat terjadi melalui ruang hampa.</p>

<p>Contohnya adalah panas Matahari yang sampai ke Bumi dan panas api unggun yang terasa dari jarak tertentu.</p>

<table>
<thead>
<tr><th>Jenis Perpindahan</th><th>Ciri Utama</th><th>Contoh</th></tr>
</thead>
<tbody>
<tr><td>Konduksi</td><td>Tanpa perpindahan zat secara keseluruhan.</td><td>Sendok logam menjadi panas.</td></tr>
<tr><td>Konveksi</td><td>Disertai perpindahan partikel zat.</td><td>Air mendidih dan angin laut.</td></tr>
<tr><td>Radiasi</td><td>Menggunakan gelombang elektromagnetik.</td><td>Panas Matahari.</td></tr>
</tbody>
</table>

<h2>10. Pemuaian</h2>
<p>Pemuaian merupakan bertambahnya ukuran suatu benda akibat kenaikan suhu. Ketika suhu meningkat, partikel penyusun benda bergerak lebih aktif sehingga jarak rata-rata antarpartikel dapat bertambah. Akibatnya, ukuran benda mengalami perubahan.</p>

<h3>a. Pemuaian Panjang</h3>
<p>Pemuaian panjang terjadi pada benda yang ukuran panjangnya mengalami pertambahan akibat kenaikan suhu.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus pemuaian panjang</div>
    <div class="visual-equation">ΔL = L₀ × α × ΔT</div>
</div>

<h3>b. Pemuaian Luas</h3>
<p>Pemuaian luas terjadi ketika luas permukaan suatu benda bertambah akibat kenaikan suhu.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus pemuaian luas</div>
    <div class="visual-equation">ΔA = A₀ × β × ΔT</div>
</div>

<h3>c. Pemuaian Volume</h3>
<p>Pemuaian volume terjadi ketika volume suatu benda bertambah akibat kenaikan suhu. Pemuaian ini dapat terjadi pada benda padat, cair, maupun gas.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus pemuaian volume</div>
    <div class="visual-equation">ΔV = V₀ × γ × ΔT</div>
    <p>Keterangan:</p>
    <ul>
        <li>ΔL, ΔA, ΔV = perubahan panjang, luas, dan volume</li>
        <li>L₀, A₀, V₀ = ukuran awal</li>
        <li>α, β, γ = koefisien muai</li>
        <li>ΔT = perubahan suhu</li>
    </ul>
</div>

<h2>11. Penerapan Suhu dan Kalor dalam Kehidupan</h2>
<ul>
    <li>Termos dirancang untuk mengurangi perpindahan kalor sehingga suhu minuman dapat bertahan lebih lama.</li>
    <li>Gagang panci dibuat dari bahan isolator agar tidak mudah panas ketika digunakan memasak.</li>
    <li>Celah pada sambungan rel kereta disediakan untuk mengantisipasi pemuaian.</li>
    <li>Panel surya memanfaatkan energi radiasi Matahari.</li>
    <li>Pendinginan ruangan memanfaatkan perpindahan kalor melalui aliran udara.</li>
    <li>Termometer digunakan untuk mengukur suhu suatu benda atau lingkungan.</li>
</ul>

<h2>12. Contoh Perhitungan</h2>
<div class="lesson-example">
<strong>Contoh 1: Menghitung kalor untuk menaikkan suhu</strong>
<p>Sebuah benda bermassa 2 kg dipanaskan dari suhu 25°C menjadi 45°C. Jika kalor jenis benda 500 J/kg°C, berapakah kalor yang dibutuhkan?</p>
<p><strong>Diketahui:</strong></p>
<p>m = 2 kg</p>
<p>c = 500 J/kg°C</p>
<p>ΔT = 45 - 25 = 20°C</p>
<p><strong>Penyelesaian:</strong></p>
<p>Q = m × c × ΔT</p>
<p>Q = 2 × 500 × 20</p>
<p><strong>Q = 20.000 J</strong></p>
<p>Jadi, kalor yang dibutuhkan adalah 20.000 joule.</p>
</div>

<div class="lesson-example">
<strong>Contoh 2: Menghitung kalor untuk perubahan wujud</strong>
<p>Sebanyak 0,5 kg es melebur. Jika kalor lebur es adalah 336.000 J/kg, tentukan kalor yang dibutuhkan!</p>
<p><strong>Penyelesaian:</strong></p>
<p>Q = m × L</p>
<p>Q = 0,5 × 336.000</p>
<p><strong>Q = 168.000 J</strong></p>
<p>Jadi, kalor yang dibutuhkan untuk meleburkan es tersebut adalah 168.000 joule.</p>
</div>

<h2>13. Kesimpulan</h2>
<ul>
<li>Suhu menyatakan derajat panas atau dinginnya suatu benda.</li>
<li>Kalor merupakan energi yang berpindah karena adanya perbedaan suhu.</li>
<li>Kalor untuk mengubah suhu dihitung menggunakan persamaan Q = mcΔT.</li>
<li>Kalor laten digunakan untuk mengubah wujud zat tanpa mengubah suhu selama proses perubahan wujud berlangsung.</li>
<li>Asas Black menyatakan bahwa kalor yang dilepaskan sama dengan kalor yang diterima apabila tidak ada kalor yang hilang.</li>
<li>Kalor berpindah melalui konduksi, konveksi, dan radiasi.</li>
<li>Pemuaian merupakan perubahan ukuran benda akibat perubahan suhu.</li>
<li>Konsep suhu dan kalor digunakan dalam berbagai peralatan dan peristiwa sehari-hari.</li>
</ul>
HTML
            ],
        ];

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

        $this->command->info('Berhasil memperbarui tepat 3 materi Fisika kelas 11.');
    }
}
