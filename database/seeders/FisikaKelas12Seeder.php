<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Material;
use App\Models\Subject;

class FisikaKelas12Seeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Fisika')->first();

        if (!$subject) {
            $this->command->error('Mata pelajaran Fisika tidak ditemukan.');
            return;
        }

        Material::where('subject_id', $subject->id)
            ->where('grade', '12')
            ->whereNotIn('title', [
                'Listrik Statis',
                'Listrik Arus Searah (DC)',
                'Medan Magnet dan Induksi Elektromagnetik',
            ])
            ->delete();

        $materials = [

            // MATERI 1: LISTRIK STATIS
            [
                'title' => 'Listrik Statis',
                'content' => <<<'HTML'
<h2>1. Pengantar Listrik Statis</h2>
<p>Listrik statis adalah kumpulan muatan listrik yang berada dalam keadaan diam atau tidak mengalir melalui suatu penghantar. Fenomena listrik statis terjadi akibat adanya ketidakseimbangan jumlah muatan positif dan negatif pada suatu benda.</p>

<p>Contoh sederhana listrik statis adalah penggaris plastik yang digosokkan pada rambut kemudian dapat menarik potongan kertas kecil. Peristiwa tersebut terjadi karena penggaris memperoleh muatan listrik akibat perpindahan elektron.</p>

<h2>2. Pengertian Muatan Listrik</h2>
<p>Muatan listrik merupakan sifat dasar partikel yang menyebabkan terjadinya interaksi listrik. Terdapat dua jenis muatan listrik, yaitu positif dan negatif.</p>

<table>
<thead>
<tr><th>Partikel</th><th>Muatan</th><th>Keterangan</th></tr>
</thead>
<tbody>
<tr><td>Proton</td><td>Positif</td><td>Berada di dalam inti atom.</td></tr>
<tr><td>Elektron</td><td>Negatif</td><td>Berada di sekitar inti atom.</td></tr>
<tr><td>Neutron</td><td>Netral</td><td>Tidak memiliki muatan listrik.</td></tr>
</tbody>
</table>

<p>Muatan sejenis saling tolak-menolak, sedangkan muatan yang berbeda jenis saling tarik-menarik. Interaksi tersebut menjadi dasar berbagai peristiwa listrik statis.</p>

<div class="lesson-visual">
    <div class="visual-title">Interaksi antarmuatan</div>
    <svg viewBox="0 0 340 145" width="100%" role="img" aria-label="Ilustrasi tarik menarik dan tolak menolak muatan listrik">
        <circle cx="65" cy="55" r="23" fill="#0ea5e9" fill-opacity=".16" stroke="#0284c7" stroke-width="2"/>
        <circle cx="125" cy="55" r="23" fill="#0ea5e9" fill-opacity=".16" stroke="#0284c7" stroke-width="2"/>
        <g fill="currentColor" font-size="19" text-anchor="middle">
            <text x="65" y="62">+</text>
            <text x="125" y="62">+</text>
        </g>
        <path d="M90 55 H100 M95 49 L100 55 L95 61" stroke="#dc2626" stroke-width="2" fill="none"/>
        <circle cx="215" cy="55" r="23" fill="#16a34a" fill-opacity=".16" stroke="#16a34a" stroke-width="2"/>
        <circle cx="275" cy="55" r="23" fill="#0ea5e9" fill-opacity=".16" stroke="#0284c7" stroke-width="2"/>
        <g fill="currentColor" font-size="19" text-anchor="middle">
            <text x="215" y="62">+</text>
            <text x="275" y="62">−</text>
        </g>
        <path d="M240 55 H250 M245 49 L250 55 L245 61" stroke="#16a34a" stroke-width="2" fill="none"/>
        <g fill="currentColor" font-size="11" text-anchor="middle">
            <text x="95" y="103">Muatan sejenis</text>
            <text x="245" y="103">Muatan berbeda</text>
            <text x="95" y="119">Tolak-menolak</text>
            <text x="245" y="119">Tarik-menarik</text>
        </g>
    </svg>
</div>

<h2>3. Prinsip Kekekalan Muatan</h2>
<p>Prinsip kekekalan muatan menyatakan bahwa jumlah total muatan listrik dalam suatu sistem tertutup tetap. Muatan tidak dapat diciptakan atau dimusnahkan, tetapi dapat berpindah dari satu benda ke benda lainnya.</p>

<p>Ketika penggaris plastik digosokkan pada rambut, elektron dapat berpindah sehingga penggaris dan rambut memiliki muatan yang berbeda. Jumlah total muatan pada sistem tetap, meskipun distribusi muatannya berubah.</p>

<h2>4. Cara Memberikan Muatan Listrik</h2>
<h3>a. Penggosokan</h3>
<p>Muatan listrik dapat diperoleh dengan menggosokkan dua benda berbeda bahan sehingga terjadi perpindahan elektron. Setelah proses penggosokan, kedua benda dapat memiliki jenis muatan yang berbeda.</p>

<h3>b. Konduksi</h3>
<p>Konduksi adalah pemberian muatan melalui kontak langsung antara benda bermuatan dengan benda lain. Ketika kedua benda bersentuhan, sebagian muatan dapat berpindah sehingga benda yang semula netral menjadi bermuatan.</p>

<h3>c. Induksi</h3>
<p>Induksi adalah pemberian muatan tanpa kontak langsung. Benda bermuatan didekatkan ke benda netral sehingga muatan di dalam benda netral mengalami pemisahan. Dengan proses yang tepat, benda tersebut dapat memperoleh muatan tanpa harus bersentuhan langsung dengan benda bermuatan.</p>

<h2>5. Hukum Coulomb</h2>
<p>Hukum Coulomb menjelaskan besar gaya listrik antara dua muatan. Besar gaya listrik berbanding lurus dengan hasil kali kedua muatan dan berbanding terbalik dengan kuadrat jarak antara keduanya.</p>

<div class="lesson-visual">
    <div class="visual-title">Persamaan Hukum Coulomb</div>
    <div class="visual-equation">F = k × |q₁ × q₂| / r²</div>
    <p>Keterangan:</p>
    <ul>
        <li>F = gaya listrik (N)</li>
        <li>k = konstanta Coulomb (9 × 10⁹ Nm²/C²)</li>
        <li>q₁ dan q₂ = besar muatan listrik (C)</li>
        <li>r = jarak antara kedua muatan (m)</li>
    </ul>
</div>

<p>Jika kedua muatan sejenis, gaya yang terjadi adalah tolak-menolak. Jika muatannya berbeda jenis, gaya yang terjadi adalah tarik-menarik. Jarak antara muatan juga sangat memengaruhi besar gaya listrik yang dihasilkan.</p>

<h2>6. Medan Listrik</h2>
<p>Medan listrik adalah daerah di sekitar muatan listrik yang masih dipengaruhi oleh gaya listrik. Medan listrik merupakan besaran vektor karena memiliki besar dan arah.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus kuat medan listrik</div>
    <div class="visual-equation">E = F / q</div>
    <div class="visual-equation">E = k × |Q| / r²</div>
    <p>Keterangan:</p>
    <ul>
        <li>E = kuat medan listrik (N/C)</li>
        <li>F = gaya listrik (N)</li>
        <li>q = muatan uji (C)</li>
        <li>Q = muatan sumber (C)</li>
        <li>r = jarak dari muatan sumber (m)</li>
    </ul>
</div>

<p>Arah medan listrik keluar dari muatan positif dan menuju muatan negatif. Semakin dekat suatu titik dengan muatan sumber, semakin kuat medan listrik yang dapat dirasakan.</p>

<h2>7. Potensial Listrik</h2>
<p>Potensial listrik adalah energi potensial listrik per satuan muatan pada suatu titik. Potensial listrik merupakan besaran skalar dan satuannya adalah volt.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus potensial listrik</div>
    <div class="visual-equation">V = W / q</div>
    <div class="visual-equation">V = k × Q / r</div>
    <p>Keterangan:</p>
    <ul>
        <li>V = potensial listrik (volt)</li>
        <li>W = energi potensial listrik (J)</li>
        <li>q = muatan listrik (C)</li>
        <li>Q = muatan sumber (C)</li>
        <li>r = jarak dari muatan sumber (m)</li>
    </ul>
</div>

<h2>8. Energi Potensial Listrik</h2>
<p>Energi potensial listrik merupakan energi yang dimiliki suatu muatan karena kedudukannya dalam medan listrik. Besarnya energi potensial dipengaruhi oleh besar muatan dan potensial listrik pada titik tersebut.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus energi potensial listrik</div>
    <div class="visual-equation">Eₚ = q × V</div>
    <div class="visual-equation">Eₚ = k × (q₁ × q₂) / r</div>
</div>

<h2>9. Kapasitor</h2>
<p>Kapasitor adalah komponen listrik yang digunakan untuk menyimpan muatan dan energi listrik. Kapasitor terdiri atas dua pelat penghantar yang dipisahkan oleh bahan isolator atau dielektrik.</p>

<p>Kemampuan kapasitor menyimpan muatan disebut kapasitansi. Kapasitansi menunjukkan banyaknya muatan yang dapat disimpan untuk setiap satuan beda potensial.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus kapasitansi</div>
    <div class="visual-equation">C = Q / V</div>
    <p>Keterangan:</p>
    <ul>
        <li>C = kapasitansi (farad)</li>
        <li>Q = muatan listrik (coulomb)</li>
        <li>V = beda potensial (volt)</li>
    </ul>
</div>

<p>Energi yang tersimpan pada kapasitor dapat dihitung dengan persamaan berikut:</p>

<div class="lesson-visual">
    <div class="visual-title">Energi kapasitor</div>
    <div class="visual-equation">E = ½ C V²</div>
</div>

<h2>10. Susunan Kapasitor</h2>
<h3>a. Susunan Paralel</h3>
<p>Pada susunan paralel, setiap kapasitor memiliki beda potensial yang sama. Kapasitansi total diperoleh dengan menjumlahkan kapasitansi setiap kapasitor.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus kapasitor paralel</div>
    <div class="visual-equation">Cₚ = C₁ + C₂ + C₃</div>
</div>

<h3>b. Susunan Seri</h3>
<p>Pada susunan seri, setiap kapasitor memiliki muatan yang sama. Kapasitansi total dihitung menggunakan jumlah kebalikan dari setiap kapasitansi.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus kapasitor seri</div>
    <div class="visual-equation">1/Cₛ = 1/C₁ + 1/C₂ + 1/C₃</div>
</div>

<table>
<thead>
<tr><th>Karakteristik</th><th>Seri</th><th>Paralel</th></tr>
</thead>
<tbody>
<tr><td>Muatan</td><td>Sama pada setiap kapasitor.</td><td>Terbagi pada setiap kapasitor.</td></tr>
<tr><td>Tegangan</td><td>Terbagi.</td><td>Sama.</td></tr>
<tr><td>Kapasitansi total</td><td>Lebih kecil dari kapasitansi terkecil.</td><td>Jumlah seluruh kapasitansi.</td></tr>
</tbody>
</table>

<h2>11. Penerapan Listrik Statis</h2>
<ul>
    <li>Mesin fotokopi menggunakan prinsip muatan listrik untuk memindahkan serbuk toner.</li>
    <li>Printer laser memanfaatkan muatan listrik untuk membentuk gambar dan tulisan.</li>
    <li>Penangkal petir membantu menyalurkan arus akibat sambaran petir menuju tanah.</li>
    <li>Pengendap elektrostatis digunakan untuk mengurangi partikel debu pada gas buang industri.</li>
    <li>Pengecatan elektrostatis membantu cat menempel secara lebih merata pada permukaan benda.</li>
</ul>

<h2>12. Contoh Perhitungan</h2>
<div class="lesson-example">
<strong>Contoh 1: Menghitung gaya Coulomb</strong>
<p>Dua muatan listrik masing-masing sebesar 2 × 10⁻⁶ C dan 3 × 10⁻⁶ C terpisah sejauh 0,3 m. Jika k = 9 × 10⁹ Nm²/C², tentukan besar gaya Coulomb!</p>
<p><strong>Diketahui:</strong></p>
<p>q₁ = 2 × 10⁻⁶ C</p>
<p>q₂ = 3 × 10⁻⁶ C</p>
<p>r = 0,3 m</p>
<p>k = 9 × 10⁹ Nm²/C²</p>
<p><strong>Penyelesaian:</strong></p>
<p>F = k × |q₁ × q₂| / r²</p>
<p>F = (9 × 10⁹ × 2 × 10⁻⁶ × 3 × 10⁻⁶) / (0,3)²</p>
<p><strong>F = 0,6 N</strong></p>
<p>Jadi, besar gaya Coulomb antara kedua muatan adalah 0,6 N.</p>
</div>

<div class="lesson-example">
<strong>Contoh 2: Menghitung potensial listrik</strong>
<p>Sebuah muatan sumber sebesar 4 × 10⁻⁶ C berada pada jarak 0,2 m dari suatu titik. Jika konstanta Coulomb 9 × 10⁹ Nm²/C², tentukan potensial listrik pada titik tersebut!</p>
<p><strong>Penyelesaian:</strong></p>
<p>V = k × Q / r</p>
<p>V = (9 × 10⁹ × 4 × 10⁻⁶) / 0,2</p>
<p><strong>V = 180.000 V</strong></p>
<p>Jadi, potensial listrik pada titik tersebut adalah 180.000 volt.</p>
</div>

<h2>13. Kesimpulan</h2>
<ul>
<li>Listrik statis berkaitan dengan muatan listrik yang tidak mengalir.</li>
<li>Muatan listrik terdiri atas muatan positif dan negatif, sedangkan neutron tidak bermuatan.</li>
<li>Muatan sejenis tolak-menolak dan muatan berbeda jenis tarik-menarik.</li>
<li>Muatan listrik dapat diberikan melalui penggosokan, konduksi, dan induksi.</li>
<li>Hukum Coulomb digunakan untuk menghitung gaya listrik antara dua muatan.</li>
<li>Medan listrik menunjukkan pengaruh gaya listrik di sekitar muatan.</li>
<li>Potensial listrik merupakan energi potensial per satuan muatan.</li>
<li>Kapasitor berfungsi menyimpan muatan dan energi listrik.</li>
</ul>
HTML
            ],

            // MATERI 2: LISTRIK ARUS SEARAH
            [
                'title' => 'Listrik Arus Searah (DC)',
                'content' => <<<'HTML'
<h2>1. Pengantar Listrik Arus Searah</h2>
<p>Arus listrik adalah aliran muatan listrik melalui suatu penghantar dalam selang waktu tertentu. Arus listrik dapat terjadi ketika terdapat perbedaan potensial antara dua titik dan tersedia jalur penghantar yang membentuk rangkaian tertutup.</p>

<p>Arus searah atau Direct Current (DC) merupakan arus listrik yang mengalir dalam satu arah. Contoh sumber arus DC adalah baterai, aki, dan beberapa jenis adaptor yang mengubah arus bolak-balik menjadi arus searah.</p>

<h2>2. Kuat Arus Listrik</h2>
<p>Kuat arus listrik menyatakan banyaknya muatan listrik yang mengalir melalui penampang penghantar setiap satuan waktu. Semakin banyak muatan yang mengalir dalam waktu tertentu, semakin besar kuat arusnya.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus kuat arus listrik</div>
    <div class="visual-equation">I = Q / t</div>
    <p>Keterangan:</p>
    <ul>
        <li>I = kuat arus listrik (ampere)</li>
        <li>Q = muatan listrik (coulomb)</li>
        <li>t = waktu (sekon)</li>
    </ul>
</div>

<p>Satu ampere berarti terdapat aliran muatan sebesar satu coulomb setiap sekon.</p>

<h2>3. Beda Potensial Listrik</h2>
<p>Beda potensial atau tegangan adalah perbedaan energi potensial listrik per satuan muatan antara dua titik. Tegangan menjadi salah satu faktor yang menyebabkan muatan listrik bergerak dalam rangkaian.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus beda potensial</div>
    <div class="visual-equation">V = W / Q</div>
    <p>Keterangan:</p>
    <ul>
        <li>V = tegangan (volt)</li>
        <li>W = energi atau usaha (joule)</li>
        <li>Q = muatan (coulomb)</li>
    </ul>
</div>

<h2>4. Hambatan Listrik</h2>
<p>Hambatan listrik adalah ukuran kemampuan suatu komponen dalam menghambat aliran arus listrik. Hambatan dipengaruhi oleh jenis bahan, panjang penghantar, dan luas penampangnya.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus hambatan penghantar</div>
    <div class="visual-equation">R = ρ × L / A</div>
    <p>Keterangan:</p>
    <ul>
        <li>R = hambatan (ohm)</li>
        <li>ρ = hambatan jenis bahan (Ωm)</li>
        <li>L = panjang penghantar (m)</li>
        <li>A = luas penampang (m²)</li>
    </ul>
</div>

<p>Semakin panjang penghantar, semakin besar hambatannya. Sebaliknya, semakin besar luas penampang, semakin kecil hambatannya. Jenis bahan juga memengaruhi kemampuan penghantar dalam mengalirkan arus listrik.</p>

<h2>5. Hukum Ohm</h2>
<p>Hukum Ohm menjelaskan hubungan antara tegangan, kuat arus, dan hambatan listrik. Pada suhu dan kondisi fisik yang tetap, kuat arus berbanding lurus dengan tegangan dan berbanding terbalik dengan hambatan.</p>

<div class="lesson-visual">
    <div class="visual-title">Persamaan Hukum Ohm</div>
    <div class="visual-equation">V = I × R</div>
    <div class="visual-equation">I = V / R</div>
    <div class="visual-equation">R = V / I</div>
    <p>Keterangan:</p>
    <ul>
        <li>V = tegangan (volt)</li>
        <li>I = kuat arus (ampere)</li>
        <li>R = hambatan (ohm)</li>
    </ul>
</div>

<h2>6. Rangkaian Hambatan Seri</h2>
<p>Rangkaian seri adalah rangkaian yang komponennya disusun secara berurutan dalam satu jalur. Arus yang mengalir melalui setiap hambatan memiliki nilai yang sama karena tidak terdapat percabangan.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus hambatan seri</div>
    <div class="visual-equation">Rₛ = R₁ + R₂ + R₃</div>
    <p>Karakteristik rangkaian seri:</p>
    <ul>
        <li>Arus pada setiap hambatan sama besar.</li>
        <li>Tegangan terbagi pada masing-masing hambatan.</li>
        <li>Hambatan total merupakan jumlah seluruh hambatan.</li>
        <li>Jika salah satu komponen terputus, seluruh rangkaian dapat berhenti bekerja.</li>
    </ul>
</div>

<h2>7. Rangkaian Hambatan Paralel</h2>
<p>Rangkaian paralel adalah rangkaian yang komponennya dipasang pada cabang-cabang berbeda. Setiap hambatan memiliki beda potensial yang sama, sedangkan arus listrik terbagi melalui masing-masing cabang.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus hambatan paralel</div>
    <div class="visual-equation">1/Rₚ = 1/R₁ + 1/R₂ + 1/R₃</div>
    <p>Untuk dua hambatan:</p>
    <div class="visual-equation">Rₚ = (R₁ × R₂) / (R₁ + R₂)</div>
</div>

<p>Karakteristik rangkaian paralel:</p>
<ul>
    <li>Tegangan pada setiap cabang sama besar.</li>
    <li>Arus terbagi pada setiap cabang.</li>
    <li>Hambatan total lebih kecil daripada hambatan terkecil pada cabang.</li>
    <li>Jika satu cabang terputus, cabang lainnya masih dapat bekerja.</li>
</ul>

<table>
<thead>
<tr><th>Karakteristik</th><th>Rangkaian Seri</th><th>Rangkaian Paralel</th></tr>
</thead>
<tbody>
<tr><td>Susunan</td><td>Satu jalur.</td><td>Memiliki beberapa cabang.</td></tr>
<tr><td>Arus</td><td>Sama pada setiap komponen.</td><td>Terbagi pada setiap cabang.</td></tr>
<tr><td>Tegangan</td><td>Terbagi.</td><td>Sama pada setiap cabang.</td></tr>
<tr><td>Hambatan total</td><td>Jumlah hambatan.</td><td>Jumlah kebalikan hambatan.</td></tr>
</tbody>
</table>

<h2>8. Hukum Kirchhoff</h2>
<p>Hukum Kirchhoff digunakan untuk menganalisis rangkaian listrik yang memiliki percabangan atau lebih dari satu sumber tegangan. Terdapat dua hukum utama yang digunakan dalam analisis rangkaian.</p>

<h3>a. Hukum Kirchhoff I</h3>
<p>Hukum Kirchhoff I menyatakan bahwa jumlah arus yang masuk ke suatu titik percabangan sama dengan jumlah arus yang keluar dari titik tersebut. Hukum ini didasarkan pada prinsip kekekalan muatan listrik.</p>

<div class="lesson-visual">
    <div class="visual-title">Persamaan Kirchhoff I</div>
    <div class="visual-equation">ΣI masuk = ΣI keluar</div>
</div>

<h3>b. Hukum Kirchhoff II</h3>
<p>Hukum Kirchhoff II menyatakan bahwa jumlah aljabar perubahan tegangan dalam suatu rangkaian tertutup sama dengan nol. Hukum ini didasarkan pada prinsip kekekalan energi.</p>

<div class="lesson-visual">
    <div class="visual-title">Persamaan Kirchhoff II</div>
    <div class="visual-equation">ΣV = 0</div>
</div>

<h2>9. Daya dan Energi Listrik</h2>
<p>Daya listrik adalah laju penggunaan atau perubahan energi listrik setiap satuan waktu. Daya menunjukkan seberapa cepat suatu perangkat menggunakan energi listrik.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus daya listrik</div>
    <div class="visual-equation">P = V × I</div>
    <div class="visual-equation">P = V² / R</div>
    <div class="visual-equation">P = I² × R</div>
    <p>Keterangan:</p>
    <ul>
        <li>P = daya listrik (watt)</li>
        <li>V = tegangan (volt)</li>
        <li>I = kuat arus (ampere)</li>
        <li>R = hambatan (ohm)</li>
    </ul>
</div>

<p>Energi listrik merupakan kemampuan energi listrik untuk melakukan usaha atau menghasilkan perubahan. Energi listrik yang digunakan bergantung pada besar daya dan lama penggunaan perangkat.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus energi listrik</div>
    <div class="visual-equation">W = P × t</div>
</div>

<h2>10. Alat Ukur Listrik</h2>
<p>Besaran listrik dapat diukur menggunakan alat ukur yang berbeda. Setiap alat memiliki fungsi dan cara pemasangan tertentu agar hasil pengukuran tepat.</p>

<table>
<thead>
<tr><th>Alat Ukur</th><th>Fungsi</th><th>Cara Pemasangan</th></tr>
</thead>
<tbody>
<tr><td>Amperemeter</td><td>Mengukur kuat arus listrik.</td><td>Secara seri.</td></tr>
<tr><td>Voltmeter</td><td>Mengukur tegangan listrik.</td><td>Secara paralel.</td></tr>
<tr><td>Ohmmeter</td><td>Mengukur hambatan listrik.</td><td>Pada komponen tanpa tegangan.</td></tr>
<tr><td>Multimeter</td><td>Mengukur beberapa besaran listrik.</td><td>Disesuaikan dengan jenis pengukuran.</td></tr>
</tbody>
</table>

<h2>11. Keselamatan Penggunaan Listrik</h2>
<p>Penggunaan listrik harus memperhatikan keselamatan agar tidak terjadi korsleting, kebakaran, maupun sengatan listrik. Beberapa hal yang perlu diperhatikan antara lain:</p>
<ul>
    <li>Jangan menyentuh peralatan listrik dengan tangan basah.</li>
    <li>Gunakan kabel dan peralatan sesuai kapasitasnya.</li>
    <li>Hindari penggunaan stopkontak secara berlebihan.</li>
    <li>Pastikan instalasi listrik memiliki sistem pengaman.</li>
    <li>Matikan sumber listrik sebelum memperbaiki perangkat.</li>
</ul>

<h2>12. Penerapan Listrik Arus Searah</h2>
<p>Arus searah banyak digunakan dalam perangkat elektronik karena sejumlah komponen elektronik membutuhkan sumber tegangan dengan polaritas tetap.</p>
<ul>
    <li>Baterai digunakan sebagai sumber energi pada jam, remote, dan perangkat portabel.</li>
    <li>Aki digunakan untuk menyediakan energi listrik pada kendaraan.</li>
    <li>Panel surya menghasilkan energi listrik yang dapat digunakan dalam rangkaian DC.</li>
    <li>Perangkat elektronik menggunakan rangkaian DC untuk mengoperasikan komponen di dalamnya.</li>
</ul>

<h2>13. Contoh Perhitungan</h2>
<div class="lesson-example">
<strong>Contoh 1: Menghitung kuat arus menggunakan Hukum Ohm</strong>
<p>Sebuah hambatan sebesar 6 Ω dihubungkan dengan sumber tegangan 12 V. Tentukan kuat arus yang mengalir!</p>
<p><strong>Diketahui:</strong></p>
<p>V = 12 V</p>
<p>R = 6 Ω</p>
<p><strong>Penyelesaian:</strong></p>
<p>I = V / R</p>
<p>I = 12 / 6</p>
<p><strong>I = 2 A</strong></p>
<p>Jadi, kuat arus yang mengalir adalah 2 ampere.</p>
</div>

<div class="lesson-example">
<strong>Contoh 2: Menghitung daya listrik</strong>
<p>Sebuah alat listrik bekerja pada tegangan 12 V dan dialiri arus 2 A. Tentukan daya listriknya!</p>
<p><strong>Penyelesaian:</strong></p>
<p>P = V × I</p>
<p>P = 12 × 2</p>
<p><strong>P = 24 W</strong></p>
<p>Jadi, daya listrik alat tersebut adalah 24 watt.</p>
</div>

<h2>14. Kesimpulan</h2>
<ul>
<li>Arus listrik merupakan aliran muatan listrik melalui penghantar.</li>
<li>Arus searah atau DC mengalir dalam satu arah.</li>
<li>Kuat arus dihitung menggunakan I = Q/t.</li>
<li>Hukum Ohm menghubungkan tegangan, arus, dan hambatan.</li>
<li>Rangkaian seri memiliki arus yang sama pada setiap komponen.</li>
<li>Rangkaian paralel memiliki tegangan yang sama pada setiap cabang.</li>
<li>Hukum Kirchhoff I membahas arus pada percabangan, sedangkan Hukum Kirchhoff II membahas tegangan pada rangkaian tertutup.</li>
<li>Daya listrik dapat dihitung menggunakan P = VI.</li>
<li>Alat ukur listrik harus dipasang sesuai dengan besaran yang diukur.</li>
</ul>
HTML
            ],

            // MATERI 3: MEDAN MAGNET DAN INDUKSI ELEKTROMAGNETIK
            [
                'title' => 'Medan Magnet dan Induksi Elektromagnetik',
                'content' => <<<'HTML'
<h2>1. Pengantar Medan Magnet</h2>
<p>Medan magnet adalah daerah di sekitar magnet atau penghantar berarus listrik yang masih mengalami pengaruh gaya magnet. Medan magnet dapat digambarkan menggunakan garis-garis gaya magnet untuk menunjukkan arah dan kekuatannya.</p>

<p>Garis gaya magnet di luar magnet mengarah dari kutub utara menuju kutub selatan. Garis-garis tersebut tidak pernah saling berpotongan. Semakin rapat garis-garis gaya magnet, semakin kuat medan magnet pada daerah tersebut.</p>

<h2>2. Sifat-Sifat Magnet</h2>
<p>Magnet memiliki sejumlah sifat yang dapat diamati dalam kehidupan sehari-hari.</p>
<ul>
    <li>Magnet memiliki dua kutub, yaitu utara dan selatan.</li>
    <li>Kutub magnet yang sejenis saling tolak-menolak.</li>
    <li>Kutub magnet yang berbeda jenis saling tarik-menarik.</li>
    <li>Gaya magnet paling kuat berada di sekitar kutub magnet.</li>
    <li>Magnet dapat menarik bahan tertentu seperti besi, nikel, dan kobalt.</li>
</ul>

<h2>3. Jenis Bahan Berdasarkan Sifat Magnet</h2>
<p>Berdasarkan responsnya terhadap medan magnet, bahan dapat dikelompokkan menjadi feromagnetik, paramagnetik, dan diamagnetik.</p>

<table>
<thead>
<tr><th>Jenis Bahan</th><th>Karakteristik</th><th>Contoh</th></tr>
</thead>
<tbody>
<tr><td>Feromagnetik</td><td>Ditarik kuat oleh magnet.</td><td>Besi, nikel, dan kobalt.</td></tr>
<tr><td>Paramagnetik</td><td>Ditarik lemah oleh magnet.</td><td>Aluminium dan magnesium.</td></tr>
<tr><td>Diamagnetik</td><td>Ditolak lemah oleh medan magnet.</td><td>Tembaga dan bismut.</td></tr>
</tbody>
</table>

<h2>4. Medan Magnet di Sekitar Kawat Berarus</h2>
<p>Arus listrik yang mengalir pada kawat penghantar dapat menghasilkan medan magnet di sekitarnya. Fenomena ini menunjukkan hubungan antara listrik dan magnet. Arah medan magnet dapat ditentukan menggunakan kaidah tangan kanan.</p>

<p>Pada kaidah tangan kanan, ibu jari menunjukkan arah arus listrik, sedangkan lengkungan jari menunjukkan arah medan magnet yang mengelilingi kawat.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus medan magnet kawat lurus panjang</div>
    <div class="visual-equation">B = μ₀ I / (2πr)</div>
    <p>Keterangan:</p>
    <ul>
        <li>B = induksi magnetik (tesla)</li>
        <li>μ₀ = permeabilitas ruang hampa</li>
        <li>I = kuat arus listrik (ampere)</li>
        <li>r = jarak dari kawat (meter)</li>
    </ul>
</div>

<p>Medan magnet semakin kuat apabila arus listrik diperbesar. Sebaliknya, semakin jauh titik pengamatan dari kawat, semakin kecil kuat medan magnet yang diterima.</p>

<h2>5. Medan Magnet pada Solenoida</h2>
<p>Solenoida adalah kumparan kawat berbentuk silinder yang terdiri atas banyak lilitan. Ketika dialiri arus listrik, solenoida menghasilkan medan magnet yang menyerupai medan magnet batang. Salah satu ujung solenoida bertindak sebagai kutub utara dan ujung lainnya sebagai kutub selatan.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus medan magnet solenoida panjang</div>
    <div class="visual-equation">B = μ₀ × n × I</div>
    <p>Keterangan:</p>
    <ul>
        <li>B = induksi magnetik (T)</li>
        <li>μ₀ = permeabilitas ruang hampa</li>
        <li>n = jumlah lilitan per satuan panjang (lilitan/m)</li>
        <li>I = kuat arus (A)</li>
    </ul>
</div>

<p>Medan magnet solenoida dapat diperkuat dengan memperbesar arus listrik, menambah jumlah lilitan, atau menggunakan inti besi. Prinsip ini dimanfaatkan dalam pembuatan elektromagnet.</p>

<h2>6. Gaya Lorentz</h2>
<p>Gaya Lorentz adalah gaya yang dialami oleh muatan listrik yang bergerak atau penghantar berarus ketika berada dalam medan magnet. Arah gaya Lorentz tegak lurus terhadap arah gerak muatan dan arah medan magnet apabila keduanya saling tegak lurus.</p>

<div class="lesson-visual">
    <div class="visual-title">Gaya Lorentz pada muatan bergerak</div>
    <div class="visual-equation">F = q × v × B × sin θ</div>
    <div class="visual-title">Gaya Lorentz pada penghantar berarus</div>
    <div class="visual-equation">F = B × I × L × sin θ</div>
    <p>Keterangan:</p>
    <ul>
        <li>F = gaya Lorentz (N)</li>
        <li>q = muatan listrik (C)</li>
        <li>v = kecepatan muatan (m/s)</li>
        <li>B = medan magnet (T)</li>
        <li>I = kuat arus (A)</li>
        <li>L = panjang penghantar (m)</li>
        <li>θ = sudut antara arah gerak atau arus dengan medan magnet</li>
    </ul>
</div>

<p>Gaya Lorentz dimanfaatkan pada motor listrik dan berbagai perangkat elektromagnetik. Pada motor listrik, gaya yang bekerja pada penghantar berarus dalam medan magnet dapat menghasilkan gerakan putar.</p>

<h2>7. Fluks Magnetik</h2>
<p>Fluks magnetik adalah ukuran banyaknya garis medan magnet yang menembus suatu bidang. Fluks magnetik dipengaruhi oleh besar medan magnet, luas bidang, dan sudut antara medan magnet dengan garis normal bidang.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus fluks magnetik</div>
    <div class="visual-equation">Φ = B × A × cos θ</div>
    <p>Keterangan:</p>
    <ul>
        <li>Φ = fluks magnetik (weber)</li>
        <li>B = induksi magnetik (tesla)</li>
        <li>A = luas bidang (m²)</li>
        <li>θ = sudut antara medan magnet dan garis normal bidang</li>
    </ul>
</div>

<h2>8. Induksi Elektromagnetik</h2>
<p>Induksi elektromagnetik adalah peristiwa timbulnya gaya gerak listrik atau arus listrik akibat perubahan fluks magnetik yang menembus suatu rangkaian. Perubahan fluks dapat terjadi karena magnet bergerak terhadap kumparan, kumparan bergerak dalam medan magnet, atau kuat medan magnet berubah.</p>

<p>Fenomena induksi elektromagnetik menjadi dasar kerja generator dan transformator. Melalui prinsip ini, energi mekanik dapat diubah menjadi energi listrik, atau tegangan listrik dapat diubah melalui hubungan antarkumparan.</p>

<h2>9. Hukum Faraday</h2>
<p>Hukum Faraday menyatakan bahwa besar gaya gerak listrik induksi sebanding dengan laju perubahan fluks magnetik yang menembus kumparan. Semakin cepat perubahan fluks magnetik, semakin besar GGL induksi yang dihasilkan.</p>

<div class="lesson-visual">
    <div class="visual-title">Persamaan Hukum Faraday</div>
    <div class="visual-equation">ε = -N × (ΔΦ / Δt)</div>
    <p>Keterangan:</p>
    <ul>
        <li>ε = gaya gerak listrik induksi (volt)</li>
        <li>N = jumlah lilitan</li>
        <li>ΔΦ = perubahan fluks magnetik (weber)</li>
        <li>Δt = selang waktu (sekon)</li>
    </ul>
</div>

<p>Tanda negatif pada persamaan menunjukkan arah induksi yang mengikuti Hukum Lenz.</p>

<h2>10. Hukum Lenz</h2>
<p>Hukum Lenz menyatakan bahwa arah arus induksi selalu menghasilkan medan magnet yang menentang perubahan fluks magnetik yang menyebabkannya. Artinya, arus induksi muncul dengan arah yang berusaha mempertahankan keadaan fluks magnetik semula.</p>

<p>Contohnya, ketika kutub utara magnet didekatkan ke kumparan, arus induksi akan menghasilkan medan magnet yang menolak perubahan tersebut. Sebaliknya, ketika magnet dijauhkan, arah arus induksi berubah untuk menentang perubahan fluks yang terjadi.</p>

<h2>11. GGL Induksi pada Penghantar Bergerak</h2>
<p>Penghantar yang bergerak memotong garis medan magnet dapat menghasilkan gaya gerak listrik induksi. Peristiwa ini terjadi karena muatan listrik di dalam penghantar mengalami gaya akibat gerak penghantar dalam medan magnet.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus GGL induksi pada penghantar bergerak</div>
    <div class="visual-equation">ε = B × L × v</div>
    <p>Keterangan:</p>
    <ul>
        <li>ε = GGL induksi (V)</li>
        <li>B = medan magnet (T)</li>
        <li>L = panjang penghantar (m)</li>
        <li>v = kecepatan penghantar (m/s)</li>
    </ul>
</div>

<p>Persamaan tersebut berlaku ketika penghantar bergerak tegak lurus terhadap medan magnet. Jika arah gerak membentuk sudut tertentu, pengaruh sudut perlu diperhitungkan.</p>

<h2>12. Transformator</h2>
<p>Transformator atau trafo merupakan alat yang digunakan untuk menaikkan atau menurunkan tegangan listrik bolak-balik (AC) melalui induksi elektromagnetik. Transformator memiliki kumparan primer dan kumparan sekunder yang dililitkan pada inti besi.</p>

<div class="lesson-visual">
    <div class="visual-title">Hubungan tegangan dan jumlah lilitan</div>
    <div class="visual-equation">Vₚ / Vₛ = Nₚ / Nₛ</div>
    <p>Keterangan:</p>
    <ul>
        <li>Vₚ = tegangan primer</li>
        <li>Vₛ = tegangan sekunder</li>
        <li>Nₚ = jumlah lilitan primer</li>
        <li>Nₛ = jumlah lilitan sekunder</li>
    </ul>
</div>

<p>Transformator dibedakan menjadi dua jenis utama:</p>
<ul>
    <li>Step-up digunakan untuk menaikkan tegangan. Jumlah lilitan sekunder lebih banyak daripada lilitan primer.</li>
    <li>Step-down digunakan untuk menurunkan tegangan. Jumlah lilitan sekunder lebih sedikit daripada lilitan primer.</li>
</ul>

<h2>13. Generator dan Motor Listrik</h2>
<h3>a. Generator</h3>
<p>Generator adalah alat yang mengubah energi mekanik menjadi energi listrik melalui induksi elektromagnetik. Generator bekerja berdasarkan perubahan fluks magnetik pada kumparan sehingga menghasilkan GGL induksi.</p>

<h3>b. Motor Listrik</h3>
<p>Motor listrik mengubah energi listrik menjadi energi mekanik. Prinsip kerjanya memanfaatkan gaya Lorentz yang bekerja pada penghantar berarus dalam medan magnet sehingga menghasilkan gerakan.</p>

<table>
<thead>
<tr><th>Perangkat</th><th>Perubahan Energi</th><th>Prinsip Kerja</th></tr>
</thead>
<tbody>
<tr><td>Generator</td><td>Energi mekanik menjadi energi listrik.</td><td>Induksi elektromagnetik.</td></tr>
<tr><td>Motor listrik</td><td>Energi listrik menjadi energi mekanik.</td><td>Gaya Lorentz.</td></tr>
<tr><td>Transformator</td><td>Mengubah tingkat tegangan listrik AC.</td><td>Induksi elektromagnetik.</td></tr>
</tbody>
</table>

<h2>14. Penerapan dalam Kehidupan</h2>
<ul>
    <li>Generator digunakan untuk menghasilkan energi listrik.</li>
    <li>Motor listrik digunakan pada kipas angin, mesin cuci, dan pompa air.</li>
    <li>Transformator digunakan dalam sistem distribusi listrik.</li>
    <li>Bel listrik memanfaatkan prinsip elektromagnetisme.</li>
    <li>Speaker memanfaatkan interaksi antara medan magnet dan arus listrik.</li>
    <li>Kompas memanfaatkan medan magnet Bumi untuk menunjukkan arah.</li>
</ul>

<h2>15. Contoh Perhitungan</h2>
<div class="lesson-example">
<strong>Contoh 1: Menghitung GGL induksi</strong>
<p>Sebuah kumparan memiliki 100 lilitan. Fluks magnetik yang menembus setiap lilitan berubah sebesar 0,02 Wb dalam waktu 0,1 sekon. Tentukan besar GGL induksi!</p>
<p><strong>Diketahui:</strong></p>
<p>N = 100 lilitan</p>
<p>ΔΦ = 0,02 Wb</p>
<p>Δt = 0,1 s</p>
<p><strong>Penyelesaian:</strong></p>
<p>|ε| = N × (ΔΦ / Δt)</p>
<p>|ε| = 100 × (0,02 / 0,1)</p>
<p><strong>|ε| = 20 V</strong></p>
<p>Jadi, besar GGL induksi yang dihasilkan adalah 20 volt.</p>
</div>

<div class="lesson-example">
<strong>Contoh 2: Menghitung tegangan transformator</strong>
<p>Sebuah transformator memiliki 500 lilitan primer dan 100 lilitan sekunder. Jika tegangan primer sebesar 220 V, tentukan tegangan sekundernya!</p>
<p><strong>Diketahui:</strong></p>
<p>Nₚ = 500 lilitan</p>
<p>Nₛ = 100 lilitan</p>
<p>Vₚ = 220 V</p>
<p><strong>Penyelesaian:</strong></p>
<p>Vₚ / Vₛ = Nₚ / Nₛ</p>
<p>220 / Vₛ = 500 / 100</p>
<p>220 / Vₛ = 5</p>
<p>Vₛ = 220 / 5</p>
<p><strong>Vₛ = 44 V</strong></p>
<p>Jadi, tegangan sekundernya adalah 44 volt.</p>
</div>

<h2>16. Kesimpulan</h2>
<ul>
<li>Medan magnet merupakan daerah yang dipengaruhi gaya magnet.</li>
<li>Magnet memiliki kutub utara dan selatan serta dapat menarik bahan tertentu.</li>
<li>Arus listrik yang mengalir pada kawat dapat menghasilkan medan magnet.</li>
<li>Solenoida menghasilkan medan magnet yang menyerupai magnet batang.</li>
<li>Gaya Lorentz bekerja pada muatan bergerak atau penghantar berarus dalam medan magnet.</li>
<li>Fluks magnetik menunjukkan banyaknya medan magnet yang menembus bidang.</li>
<li>Induksi elektromagnetik terjadi akibat perubahan fluks magnetik.</li>
<li>Hukum Faraday menjelaskan besar GGL induksi, sedangkan Hukum Lenz menjelaskan arah arus induksi.</li>
<li>Transformator mengubah tegangan listrik AC melalui induksi elektromagnetik.</li>
<li>Generator mengubah energi mekanik menjadi energi listrik, sedangkan motor listrik melakukan kebalikannya.</li>
</ul>
HTML
            ],
        ];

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

        $this->command->info('Berhasil memperbarui tepat 3 materi Fisika kelas 12.');
    }
}
