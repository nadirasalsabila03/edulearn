<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Material;
use Illuminate\Support\Facades\DB;

class KimiaKelas12Seeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Kimia')->firstOrFail();

        $materials = [

            // MATERI 1
            [
                'title' => 'Sifat Koligatif Larutan',
                'content' => <<<'HTML'
<h2>1. Pengertian Sifat Koligatif Larutan</h2>
<p>Sifat koligatif larutan adalah sifat larutan yang bergantung pada jumlah partikel zat terlarut, bukan pada jenis zat terlarutnya. Semakin banyak partikel zat terlarut dalam suatu larutan, semakin besar perubahan sifat koligatif yang terjadi.</p>

<p>Sifat koligatif dipelajari terutama pada larutan yang relatif encer. Zat terlarut dapat berupa elektrolit maupun nonelektrolit. Zat nonelektrolit tidak terurai menjadi ion ketika dilarutkan, sedangkan zat elektrolit dapat terurai menjadi ion-ion sehingga jumlah partikelnya dalam larutan bertambah.</p>

<p>Terdapat empat sifat koligatif utama, yaitu penurunan tekanan uap, kenaikan titik didih, penurunan titik beku, dan tekanan osmotik. Keempat sifat tersebut memiliki penerapan dalam kehidupan sehari-hari maupun bidang industri.</p>

<h2>2. Penurunan Tekanan Uap</h2>
<p>Tekanan uap adalah tekanan yang ditimbulkan oleh uap suatu zat ketika berada dalam kesetimbangan dengan fase cairnya pada suhu tertentu. Ketika zat terlarut yang tidak mudah menguap ditambahkan ke dalam pelarut, tekanan uap larutan menjadi lebih rendah dibandingkan tekanan uap pelarut murni.</p>

<p>Hal tersebut terjadi karena keberadaan partikel zat terlarut mengurangi fraksi molekul pelarut yang berada di permukaan larutan. Akibatnya, jumlah molekul pelarut yang dapat menguap menjadi lebih sedikit.</p>

<div class="lesson-visual">
    <div class="visual-title">Hukum Raoult</div>
    <div class="visual-equation">P = Xpelarut × P°</div>
    <ul>
        <li>P = tekanan uap larutan.</li>
        <li>Xpelarut = fraksi mol pelarut.</li>
        <li>P° = tekanan uap pelarut murni.</li>
    </ul>
    <div class="visual-equation">ΔP = P° - P</div>
    <p>ΔP menunjukkan penurunan tekanan uap larutan.</p>
</div>

<p>Fraksi mol merupakan perbandingan jumlah mol suatu komponen terhadap jumlah mol seluruh komponen dalam larutan. Jumlah fraksi mol seluruh komponen dalam larutan adalah satu.</p>

<div class="lesson-example">
    <strong>Contoh:</strong>
    <p>Suatu larutan memiliki fraksi mol pelarut sebesar 0,8. Jika tekanan uap pelarut murni adalah 100 mmHg, tentukan tekanan uap larutan!</p>
    <strong>Penyelesaian:</strong>
    <ul>
        <li>Xpelarut = 0,8</li>
        <li>P° = 100 mmHg</li>
    </ul>
    <p>P = Xpelarut × P°</p>
    <p>P = 0,8 × 100</p>
    <p><strong>P = 80 mmHg.</strong></p>
    <p>Jadi, tekanan uap larutan adalah 80 mmHg.</p>
</div>

<h2>3. Kenaikan Titik Didih</h2>
<p>Titik didih merupakan suhu ketika tekanan uap suatu cairan sama dengan tekanan di sekitarnya. Penambahan zat terlarut yang tidak mudah menguap menyebabkan tekanan uap larutan menjadi lebih rendah daripada tekanan uap pelarut murni.</p>

<p>Karena tekanan uap larutan lebih rendah, larutan membutuhkan suhu yang lebih tinggi agar tekanan uapnya mencapai tekanan lingkungan. Oleh sebab itu, titik didih larutan menjadi lebih tinggi daripada titik didih pelarut murni.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus Kenaikan Titik Didih</div>
    <div class="visual-equation">ΔTb = i × Kb × m</div>
    <ul>
        <li>ΔTb = kenaikan titik didih.</li>
        <li>i = faktor van't Hoff.</li>
        <li>Kb = tetapan kenaikan titik didih molal.</li>
        <li>m = molalitas larutan (mol/kg).</li>
    </ul>
    <div class="visual-equation">Tb larutan = Tb° + ΔTb</div>
</div>

<p>Molalitas adalah jumlah mol zat terlarut dalam setiap satu kilogram pelarut. Molalitas dapat dihitung dengan membagi jumlah mol zat terlarut dengan massa pelarut dalam kilogram.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus Molalitas</div>
    <div class="visual-equation">m = n / kg pelarut</div>
    <p>n merupakan jumlah mol zat terlarut, sedangkan kg pelarut merupakan massa pelarut dalam satuan kilogram.</p>
</div>

<p>Faktor van't Hoff (i) memperhitungkan jumlah partikel yang dihasilkan ketika zat terlarut mengalami ionisasi atau disosiasi. Untuk zat nonelektrolit, nilai i umumnya sama dengan 1. Pada elektrolit, nilai i dapat lebih besar dari 1 bergantung pada jumlah ion dan kondisi larutannya.</p>

<div class="lesson-example">
    <strong>Contoh:</strong>
    <p>Sebanyak 0,5 mol zat nonelektrolit dilarutkan dalam 1 kg air. Jika tetapan kenaikan titik didih air adalah 0,52°C/m, tentukan kenaikan titik didih larutan!</p>
    <strong>Penyelesaian:</strong>
    <ul>
        <li>n = 0,5 mol.</li>
        <li>Massa pelarut = 1 kg.</li>
        <li>Kb = 0,52°C/m.</li>
        <li>i = 1.</li>
    </ul>
    <p>Molalitas = 0,5 / 1 = 0,5 m</p>
    <p>ΔTb = i × Kb × m</p>
    <p>ΔTb = 1 × 0,52 × 0,5</p>
    <p><strong>ΔTb = 0,26°C.</strong></p>
</div>

<h2>4. Penurunan Titik Beku</h2>
<p>Titik beku merupakan suhu ketika suatu zat cair mulai berubah menjadi padat. Penambahan zat terlarut menyebabkan titik beku larutan menjadi lebih rendah daripada titik beku pelarut murni.</p>

<p>Partikel zat terlarut mengganggu proses penyusunan molekul pelarut menjadi struktur padat. Akibatnya, larutan memerlukan suhu yang lebih rendah agar proses pembekuan dapat berlangsung.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus Penurunan Titik Beku</div>
    <div class="visual-equation">ΔTf = i × Kf × m</div>
    <ul>
        <li>ΔTf = penurunan titik beku.</li>
        <li>i = faktor van't Hoff.</li>
        <li>Kf = tetapan penurunan titik beku molal.</li>
        <li>m = molalitas larutan.</li>
    </ul>
    <div class="visual-equation">Tf larutan = Tf° - ΔTf</div>
</div>

<p>Besarnya penurunan titik beku dipengaruhi oleh jumlah partikel zat terlarut. Semakin tinggi konsentrasi partikel zat terlarut, semakin besar penurunan titik beku yang terjadi pada kondisi yang sama.</p>

<p>Contoh penerapannya adalah penggunaan garam pada campuran es dalam proses pembuatan es krim tradisional. Garam membantu menurunkan titik beku campuran sehingga suhu campuran dapat menjadi lebih rendah daripada titik beku air murni.</p>

<div class="lesson-example">
    <strong>Contoh:</strong>
    <p>Suatu larutan nonelektrolit memiliki molalitas 0,5 m. Jika tetapan penurunan titik beku pelarut adalah 1,86°C/m, tentukan penurunan titik bekunya!</p>
    <strong>Penyelesaian:</strong>
    <ul>
        <li>i = 1.</li>
        <li>Kf = 1,86°C/m.</li>
        <li>m = 0,5 m.</li>
    </ul>
    <p>ΔTf = i × Kf × m</p>
    <p>ΔTf = 1 × 1,86 × 0,5</p>
    <p><strong>ΔTf = 0,93°C.</strong></p>
</div>

<h2>5. Tekanan Osmotik</h2>
<p>Osmosis adalah perpindahan molekul pelarut melalui membran semipermeabel dari larutan yang lebih encer menuju larutan yang lebih pekat. Membran semipermeabel merupakan membran yang dapat dilewati molekul pelarut, tetapi membatasi perpindahan partikel zat terlarut tertentu.</p>

<p>Tekanan osmotik adalah tekanan minimum yang perlu diberikan pada larutan untuk menghentikan proses osmosis. Tekanan osmotik bergantung pada konsentrasi partikel zat terlarut dan suhu larutan.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus Tekanan Osmotik</div>
    <div class="visual-equation">π = i × M × R × T</div>
    <ul>
        <li>π = tekanan osmotik.</li>
        <li>i = faktor van't Hoff.</li>
        <li>M = molaritas larutan (mol/L).</li>
        <li>R = konstanta gas.</li>
        <li>T = suhu mutlak dalam Kelvin.</li>
    </ul>
</div>

<p>Suhu dalam perhitungan tekanan osmotik harus dinyatakan dalam Kelvin. Perubahan suhu dari Celsius ke Kelvin dilakukan dengan menambahkan 273,15.</p>

<p>Tekanan osmotik memiliki peranan penting dalam proses biologis, misalnya perpindahan air melalui membran sel. Larutan infus juga perlu memiliki tekanan osmotik yang sesuai agar tidak menyebabkan gangguan pada sel darah.</p>

<h2>6. Larutan Elektrolit dan Nonelektrolit</h2>
<p>Larutan elektrolit adalah larutan yang dapat menghantarkan listrik karena mengandung ion-ion yang dapat bergerak bebas. Larutan nonelektrolit tidak menghasilkan ion dalam jumlah berarti ketika dilarutkan sehingga tidak dapat menghantarkan listrik dengan baik.</p>

<p>Perbedaan kemampuan menghasilkan ion menyebabkan larutan elektrolit dan nonelektrolit dapat memiliki jumlah partikel berbeda meskipun jumlah mol zat terlarut awalnya sama.</p>

<table>
    <thead>
        <tr><th>Jenis Larutan</th><th>Karakteristik</th><th>Contoh</th></tr>
    </thead>
    <tbody>
        <tr><td>Elektrolit kuat</td><td>Terionisasi atau terdisosiasi hampir sempurna.</td><td>NaCl, HCl.</td></tr>
        <tr><td>Elektrolit lemah</td><td>Terionisasi sebagian.</td><td>CH₃COOH, NH₃.</td></tr>
        <tr><td>Nonelektrolit</td><td>Tidak menghasilkan ion dalam larutan.</td><td>Glukosa, urea.</td></tr>
    </tbody>
</table>

<p>Dalam perhitungan sifat koligatif, larutan elektrolit perlu memperhitungkan faktor van't Hoff. Faktor tersebut menggambarkan jumlah efektif partikel zat terlarut di dalam larutan.</p>

<h2>7. Penerapan Sifat Koligatif dalam Kehidupan</h2>
<p>Sifat koligatif larutan tidak hanya dipelajari dalam teori kimia, tetapi juga dimanfaatkan dalam berbagai kegiatan sehari-hari dan teknologi.</p>

<ul>
    <li><strong>Pembuatan es krim:</strong> Garam dicampurkan dengan es untuk menurunkan titik beku campuran sehingga proses pendinginan menjadi lebih efektif.</li>
    <li><strong>Cairan antibeku:</strong> Zat tertentu ditambahkan ke dalam cairan pendingin kendaraan untuk membantu menurunkan titik beku dan menaikkan titik didih cairan.</li>
    <li><strong>Pengawetan makanan:</strong> Penambahan garam atau gula dalam konsentrasi tinggi dapat memengaruhi perpindahan air dan menghambat pertumbuhan sebagian mikroorganisme.</li>
    <li><strong>Larutan infus:</strong> Tekanan osmotik larutan perlu diperhatikan agar sesuai dengan kondisi cairan tubuh.</li>
    <li><strong>Desalinasi air:</strong> Prinsip osmosis balik digunakan untuk memisahkan air dari zat terlarut dengan memberikan tekanan pada larutan.</li>
</ul>

<h2>8. Perbandingan Empat Sifat Koligatif</h2>
<table>
    <thead>
        <tr><th>Sifat Koligatif</th><th>Perubahan yang Terjadi</th><th>Rumus Utama</th></tr>
    </thead>
    <tbody>
        <tr><td>Penurunan tekanan uap</td><td>Tekanan uap larutan lebih rendah.</td><td>ΔP = P° - P</td></tr>
        <tr><td>Kenaikan titik didih</td><td>Titik didih larutan meningkat.</td><td>ΔTb = i × Kb × m</td></tr>
        <tr><td>Penurunan titik beku</td><td>Titik beku larutan menurun.</td><td>ΔTf = i × Kf × m</td></tr>
        <tr><td>Tekanan osmotik</td><td>Tekanan untuk menghentikan osmosis.</td><td>π = i × M × R × T</td></tr>
    </tbody>
</table>

<h2>9. Contoh Soal dan Pembahasan</h2>
<div class="lesson-example">
    <strong>Soal 1:</strong>
    <p>Sebanyak 0,5 mol zat nonelektrolit dilarutkan dalam 1 kg air. Jika tetapan kenaikan titik didih air adalah 0,52°C/m, tentukan kenaikan titik didih larutan!</p>
    <strong>Penyelesaian:</strong>
    <p>Molalitas = 0,5 / 1 = 0,5 m.</p>
    <p>ΔTb = i × Kb × m</p>
    <p>ΔTb = 1 × 0,52 × 0,5</p>
    <p><strong>ΔTb = 0,26°C.</strong></p>
</div>

<div class="lesson-example">
    <strong>Soal 2:</strong>
    <p>Larutan nonelektrolit memiliki molaritas 0,1 M pada suhu 300 K. Jika konstanta gas R = 0,082 L atm/mol K, tentukan tekanan osmotiknya!</p>
    <strong>Penyelesaian:</strong>
    <ul>
        <li>i = 1.</li>
        <li>M = 0,1 mol/L.</li>
        <li>R = 0,082 L atm/mol K.</li>
        <li>T = 300 K.</li>
    </ul>
    <p>π = i × M × R × T</p>
    <p>π = 1 × 0,1 × 0,082 × 300</p>
    <p><strong>π = 2,46 atm.</strong></p>
</div>

<h2>10. Kesimpulan</h2>
<ul>
    <li>Sifat koligatif larutan bergantung pada jumlah partikel zat terlarut, bukan pada jenis zatnya.</li>
    <li>Empat sifat koligatif utama adalah penurunan tekanan uap, kenaikan titik didih, penurunan titik beku, dan tekanan osmotik.</li>
    <li>Penurunan tekanan uap dapat dijelaskan menggunakan Hukum Raoult.</li>
    <li>Penambahan zat terlarut yang tidak mudah menguap dapat meningkatkan titik didih larutan.</li>
    <li>Penambahan zat terlarut juga dapat menurunkan titik beku larutan.</li>
    <li>Tekanan osmotik berkaitan dengan perpindahan pelarut melalui membran semipermeabel.</li>
    <li>Larutan elektrolit menghasilkan ion sehingga jumlah partikel efektifnya dapat lebih banyak dibandingkan larutan nonelektrolit.</li>
    <li>Faktor van't Hoff digunakan untuk memperhitungkan pengaruh ionisasi atau disosiasi zat elektrolit.</li>
    <li>Sifat koligatif diterapkan dalam pembuatan es krim, cairan antibeku, pengawetan makanan, dan teknologi pengolahan air.</li>
</ul>
HTML
            ],

            // MATERI 2
            [
                'title' => 'Reaksi Redoks dan Elektrokimia',
                'content' => <<<'HTML'
<h2>1. Pengertian Reaksi Redoks</h2>
<p>Reaksi redoks adalah reaksi kimia yang melibatkan proses oksidasi dan reduksi secara bersamaan. Istilah redoks berasal dari gabungan kata reduksi dan oksidasi. Kedua proses tersebut selalu terjadi secara berpasangan karena elektron yang dilepaskan oleh suatu zat akan diterima oleh zat lain.</p>

<ul>
    <li><strong>Oksidasi:</strong> Proses pelepasan elektron atau kenaikan bilangan oksidasi.</li>
    <li><strong>Reduksi:</strong> Proses penerimaan elektron atau penurunan bilangan oksidasi.</li>
</ul>

<p>Reaksi redoks banyak ditemukan dalam kehidupan sehari-hari. Contohnya adalah perkaratan besi, pembakaran bahan bakar, reaksi dalam baterai, dan proses metabolisme. Dalam bidang industri, reaksi redoks digunakan untuk memperoleh logam dari bijihnya serta menghasilkan berbagai bahan kimia.</p>

<h2>2. Bilangan Oksidasi</h2>
<p>Bilangan oksidasi merupakan bilangan yang menggambarkan muatan suatu atom dalam senyawa berdasarkan aturan pembagian elektron. Bilangan oksidasi digunakan untuk mengetahui apakah suatu atom mengalami oksidasi atau reduksi dalam reaksi kimia.</p>

<p>Untuk menentukan bilangan oksidasi, terdapat beberapa aturan dasar yang perlu diperhatikan:</p>
<ul>
    <li>Unsur bebas memiliki bilangan oksidasi 0, misalnya Zn, O₂, dan H₂.</li>
    <li>Ion monoatomik memiliki bilangan oksidasi sama dengan muatannya, misalnya Na⁺ bernilai +1 dan Cl⁻ bernilai -1.</li>
    <li>Bilangan oksidasi oksigen umumnya -2.</li>
    <li>Bilangan oksidasi hidrogen umumnya +1 ketika berikatan dengan nonlogam.</li>
    <li>Logam golongan IA umumnya memiliki bilangan oksidasi +1.</li>
    <li>Logam golongan IIA umumnya memiliki bilangan oksidasi +2.</li>
    <li>Jumlah bilangan oksidasi seluruh atom dalam senyawa netral adalah 0.</li>
    <li>Jumlah bilangan oksidasi dalam ion poliatomik sama dengan muatan ion tersebut.</li>
</ul>

<div class="lesson-example">
    <strong>Contoh menentukan bilangan oksidasi:</strong>
    <p>Tentukan bilangan oksidasi sulfur (S) dalam H₂SO₄!</p>
    <strong>Penyelesaian:</strong>
    <p>Misalkan bilangan oksidasi S = x.</p>
    <p>H₂SO₄ merupakan senyawa netral, sehingga jumlah bilangan oksidasi = 0.</p>
    <p>2(+1) + x + 4(-2) = 0</p>
    <p>2 + x - 8 = 0</p>
    <p>x = 6</p>
    <p><strong>Bilangan oksidasi sulfur adalah +6.</strong></p>
</div>

<h2>3. Menentukan Oksidasi dan Reduksi</h2>
<p>Suatu unsur dikatakan mengalami oksidasi apabila bilangan oksidasinya meningkat. Sebaliknya, unsur mengalami reduksi apabila bilangan oksidasinya menurun.</p>

<div class="lesson-example">
    <strong>Contoh reaksi:</strong>
    <p>Zn + CuSO₄ → ZnSO₄ + Cu</p>
    <p>Seng (Zn) berubah dari bilangan oksidasi 0 menjadi +2, sehingga mengalami oksidasi.</p>
    <p>Tembaga (Cu) berubah dari +2 menjadi 0, sehingga mengalami reduksi.</p>
    <p><strong>Kesimpulan:</strong> Zn mengalami oksidasi, sedangkan Cu²⁺ mengalami reduksi.</p>
</div>

<p>Pada reaksi tersebut, seng melepaskan elektron dan ion tembaga menerima elektron. Perpindahan elektron inilah yang menyebabkan kedua proses berlangsung secara bersamaan.</p>

<div class="lesson-visual">
    <div class="visual-title">Perpindahan Elektron</div>
    <div class="visual-equation">Zn → Zn²⁺ + 2e⁻</div>
    <div class="visual-equation">Cu²⁺ + 2e⁻ → Cu</div>
    <p>Zn melepaskan elektron, sedangkan Cu²⁺ menerima elektron.</p>
</div>

<h2>4. Oksidator dan Reduktor</h2>
<p>Dalam reaksi redoks, terdapat dua istilah penting, yaitu oksidator dan reduktor. Keduanya berperan dalam proses perpindahan elektron.</p>

<table>
    <thead>
        <tr><th>Istilah</th><th>Pengertian</th><th>Perubahan yang Dialami</th></tr>
    </thead>
    <tbody>
        <tr><td>Oksidator</td><td>Zat yang menyebabkan zat lain teroksidasi.</td><td>Mengalami reduksi.</td></tr>
        <tr><td>Reduktor</td><td>Zat yang menyebabkan zat lain tereduksi.</td><td>Mengalami oksidasi.</td></tr>
    </tbody>
</table>

<p>Pada reaksi Zn + CuSO₄ → ZnSO₄ + Cu, ion Cu²⁺ bertindak sebagai oksidator karena menerima elektron. Sementara itu, Zn bertindak sebagai reduktor karena memberikan elektron kepada ion Cu²⁺.</p>

<h2>5. Pengertian Elektrokimia</h2>
<p>Elektrokimia adalah cabang ilmu kimia yang mempelajari hubungan antara reaksi kimia dan energi listrik. Elektrokimia membahas bagaimana energi kimia dapat diubah menjadi energi listrik serta bagaimana energi listrik dapat digunakan untuk menjalankan reaksi kimia.</p>

<p>Elektrokimia mencakup dua sistem utama, yaitu sel volta dan sel elektrolisis. Keduanya melibatkan reaksi redoks, tetapi memiliki arah perubahan energi yang berbeda.</p>

<table>
    <thead>
        <tr><th>Aspek</th><th>Sel Volta</th><th>Sel Elektrolisis</th></tr>
    </thead>
    <tbody>
        <tr><td>Perubahan energi</td><td>Energi kimia menjadi energi listrik.</td><td>Energi listrik menjadi energi kimia.</td></tr>
        <tr><td>Reaksi</td><td>Berlangsung spontan.</td><td>Membutuhkan energi listrik dari luar.</td></tr>
        <tr><td>Anode</td><td>Tempat oksidasi.</td><td>Tempat oksidasi.</td></tr>
        <tr><td>Katode</td><td>Tempat reduksi.</td><td>Tempat reduksi.</td></tr>
    </tbody>
</table>

<h2>6. Sel Volta</h2>
<p>Sel volta atau sel galvanik merupakan perangkat elektrokimia yang mengubah energi kimia dari reaksi redoks spontan menjadi energi listrik. Sel volta dapat ditemukan pada berbagai jenis baterai yang digunakan dalam perangkat elektronik.</p>

<p>Pada sel volta, reaksi oksidasi berlangsung di anode dan reaksi reduksi berlangsung di katode. Elektron mengalir melalui rangkaian luar dari anode menuju katode.</p>

<p>Karakteristik utama sel volta adalah:</p>
<ul>
    <li>Anode merupakan tempat terjadinya oksidasi dan bermuatan negatif.</li>
    <li>Katode merupakan tempat terjadinya reduksi dan bermuatan positif.</li>
    <li>Elektron mengalir dari anode menuju katode melalui rangkaian luar.</li>
    <li>Jembatan garam membantu menjaga keseimbangan muatan dalam kedua larutan.</li>
</ul>

<div class="lesson-visual">
    <div class="visual-title">Skema Sederhana Sel Volta</div>
    <svg viewBox="0 0 520 240" width="100%" xmlns="http://www.w3.org/2000/svg">
        <rect x="45" y="90" width="165" height="115" rx="5" fill="#2788e8" opacity="0.12" stroke="#2788e8" stroke-width="2"/>
        <rect x="310" y="90" width="165" height="115" rx="5" fill="#e59a32" opacity="0.12" stroke="#e59a32" stroke-width="2"/>
        <rect x="105" y="55" width="18" height="100" fill="#2788e8"/>
        <rect x="370" y="55" width="18" height="100" fill="#e59a32"/>
        <path d="M114 55 V25 H379 V55" fill="none" stroke="currentColor" stroke-width="2"/>
        <path d="M245 25 L255 18 L265 25" fill="none" stroke="#2788e8" stroke-width="2"/>
        <text x="245" y="14" text-anchor="middle" font-size="12" fill="currentColor">Aliran elektron</text>
        <path d="M210 145 H310" stroke="#2788e8" stroke-width="3" stroke-dasharray="5 4"/>
        <text x="127" y="180" text-anchor="middle" font-size="13" fill="currentColor">Larutan Zn²⁺</text>
        <text x="390" y="180" text-anchor="middle" font-size="13" fill="currentColor">Larutan Cu²⁺</text>
        <text x="114" y="45" text-anchor="middle" font-size="12" fill="currentColor">Anode (-)</text>
        <text x="379" y="45" text-anchor="middle" font-size="12" fill="currentColor">Katode (+)</text>
    </svg>
    <p>Ilustrasi menunjukkan aliran elektron dari anode menuju katode melalui rangkaian luar.</p>
</div>

<p>Contoh sel volta yang sering dipelajari adalah sel Daniell, yang menggunakan elektroda seng (Zn) dan tembaga (Cu). Seng mengalami oksidasi, sedangkan ion tembaga mengalami reduksi.</p>

<h2>7. Potensial Sel</h2>
<p>Potensial sel merupakan ukuran kemampuan suatu sel elektrokimia untuk menghasilkan beda potensial listrik. Nilai potensial sel dapat dihitung berdasarkan potensial reduksi standar katode dan anode.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus Potensial Sel Standar</div>
    <div class="visual-equation">E°sel = E°katode - E°anode</div>
    <ul>
        <li>E°sel = potensial sel standar.</li>
        <li>E°katode = potensial reduksi standar katode.</li>
        <li>E°anode = potensial reduksi standar anode.</li>
    </ul>
</div>

<p>Apabila nilai E°sel positif, reaksi sel berlangsung spontan dalam kondisi standar. Nilai potensial sel juga dapat digunakan untuk membandingkan kecenderungan suatu reaksi redoks berlangsung.</p>

<div class="lesson-example">
    <strong>Contoh:</strong>
    <p>Dalam sel volta, potensial reduksi standar katode adalah +0,34 V dan anode adalah -0,76 V. Hitung potensial sel standar!</p>
    <strong>Penyelesaian:</strong>
    <p>E°sel = E°katode - E°anode</p>
    <p>E°sel = 0,34 - (-0,76)</p>
    <p><strong>E°sel = 1,10 V.</strong></p>
    <p>Nilai positif menunjukkan bahwa reaksi sel berlangsung spontan pada kondisi standar.</p>
</div>

<h2>8. Sel Elektrolisis</h2>
<p>Sel elektrolisis adalah perangkat elektrokimia yang menggunakan energi listrik dari sumber luar untuk menjalankan reaksi kimia yang tidak berlangsung spontan. Proses ini disebut elektrolisis.</p>

<p>Pada sel elektrolisis, oksidasi tetap berlangsung di anode dan reduksi tetap berlangsung di katode. Namun, tanda muatan elektrodanya berbeda dibandingkan sel volta.</p>

<ul>
    <li>Anode bermuatan positif dan merupakan tempat oksidasi.</li>
    <li>Katode bermuatan negatif dan merupakan tempat reduksi.</li>
    <li>Sumber listrik luar digunakan untuk mendorong berlangsungnya reaksi.</li>
</ul>

<p>Contoh penerapan elektrolisis adalah pelapisan logam, pemurnian logam, dan produksi beberapa bahan kimia. Pada proses penyepuhan, suatu benda dilapisi dengan logam tertentu agar tampilannya lebih menarik atau lebih tahan terhadap korosi.</p>

<h2>9. Hukum Faraday pada Elektrolisis</h2>
<p>Hukum Faraday menjelaskan hubungan antara jumlah zat yang terbentuk pada elektrode dengan muatan listrik yang dialirkan selama proses elektrolisis. Semakin besar muatan listrik yang dialirkan, semakin banyak zat yang dapat terbentuk atau terendapkan, dengan memperhatikan jenis reaksi elektrodanya.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus Elektrolisis</div>
    <div class="visual-equation">Q = I × t</div>
    <div class="visual-equation">m = (Ar × I × t) / (n × F)</div>
    <ul>
        <li>Q = muatan listrik (C).</li>
        <li>I = kuat arus (A).</li>
        <li>t = waktu (s).</li>
        <li>m = massa zat yang terbentuk (g).</li>
        <li>Ar = massa atom relatif.</li>
        <li>n = jumlah elektron dalam reaksi.</li>
        <li>F = konstanta Faraday sekitar 96.500 C/mol.</li>
    </ul>
</div>

<p>Rumus tersebut digunakan untuk menghitung massa zat yang terbentuk pada elektrode berdasarkan kuat arus dan waktu elektrolisis. Satuan harus diperhatikan agar hasil perhitungan sesuai.</p>

<h2>10. Penerapan Redoks dan Elektrokimia</h2>
<p>Reaksi redoks dan prinsip elektrokimia memiliki banyak manfaat dalam kehidupan sehari-hari serta perkembangan teknologi.</p>

<ul>
    <li><strong>Baterai:</strong> Reaksi redoks di dalam baterai mengubah energi kimia menjadi energi listrik untuk mengoperasikan perangkat elektronik.</li>
    <li><strong>Korosi:</strong> Perkaratan besi merupakan proses elektrokimia yang menyebabkan logam mengalami oksidasi.</li>
    <li><strong>Penyepuhan logam:</strong> Elektrolisis digunakan untuk melapisi permukaan benda dengan logam lain.</li>
    <li><strong>Pemurnian logam:</strong> Proses elektrolisis dapat digunakan untuk memperoleh logam dengan tingkat kemurnian lebih tinggi.</li>
    <li><strong>Sel bahan bakar:</strong> Reaksi elektrokimia digunakan untuk menghasilkan energi listrik dari bahan bakar dan oksigen.</li>
</ul>

<h2>11. Contoh Soal dan Pembahasan</h2>
<div class="lesson-example">
    <strong>Soal 1:</strong>
    <p>Dalam sel volta, potensial reduksi standar katode adalah +0,34 V dan anode adalah -0,76 V. Hitung potensial sel standar!</p>
    <strong>Penyelesaian:</strong>
    <p>E°sel = E°katode - E°anode</p>
    <p>E°sel = 0,34 - (-0,76)</p>
    <p><strong>E°sel = 1,10 V.</strong></p>
</div>

<div class="lesson-example">
    <strong>Soal 2:</strong>
    <p>Arus listrik sebesar 2 A dialirkan selama 100 sekon. Hitung jumlah muatan listrik yang mengalir!</p>
    <strong>Penyelesaian:</strong>
    <ul>
        <li>I = 2 A.</li>
        <li>t = 100 s.</li>
    </ul>
    <p>Q = I × t</p>
    <p>Q = 2 × 100</p>
    <p><strong>Q = 200 C.</strong></p>
</div>

<h2>12. Kesimpulan</h2>
<ul>
    <li>Reaksi redoks merupakan reaksi yang melibatkan oksidasi dan reduksi secara bersamaan.</li>
    <li>Oksidasi ditandai dengan pelepasan elektron atau kenaikan bilangan oksidasi.</li>
    <li>Reduksi ditandai dengan penerimaan elektron atau penurunan bilangan oksidasi.</li>
    <li>Oksidator mengalami reduksi, sedangkan reduktor mengalami oksidasi.</li>
    <li>Bilangan oksidasi digunakan untuk mengetahui perubahan yang dialami unsur dalam reaksi redoks.</li>
    <li>Elektrokimia mempelajari hubungan antara reaksi kimia dan energi listrik.</li>
    <li>Sel volta mengubah energi kimia menjadi energi listrik melalui reaksi spontan.</li>
    <li>Sel elektrolisis menggunakan energi listrik untuk menjalankan reaksi kimia.</li>
    <li>Potensial sel standar dihitung dengan mengurangi potensial reduksi anode dari potensial reduksi katode.</li>
    <li>Hukum Faraday menghubungkan jumlah zat yang terbentuk dengan muatan listrik yang dialirkan.</li>
    <li>Prinsip redoks dan elektrokimia digunakan dalam baterai, penyepuhan, pemurnian logam, dan sel bahan bakar.</li>
</ul>
HTML
            ],

            // MATERI 3
            [
                'title' => 'Kimia Unsur dan Senyawa Karbon',
                'content' => <<<'HTML'
<h2>1. Pengertian Kimia Unsur</h2>
<p>Kimia unsur mempelajari sifat, keberadaan, kelimpahan, pembuatan, serta pemanfaatan unsur-unsur kimia dalam kehidupan dan industri. Setiap unsur memiliki karakteristik yang berbeda berdasarkan struktur atom dan posisi dalam tabel periodik.</p>

<p>Unsur kimia dapat dikelompokkan berdasarkan sifat fisika dan kimianya, seperti logam, nonlogam, dan metaloid. Pengelompokan tersebut membantu memahami kecenderungan unsur dalam membentuk ikatan dan bereaksi dengan unsur lainnya.</p>

<p>Pengetahuan mengenai sifat unsur sangat penting dalam berbagai bidang, misalnya pembuatan bahan bangunan, perangkat elektronik, obat-obatan, baterai, dan produk industri lainnya.</p>

<h2>2. Unsur Golongan Alkali</h2>
<p>Unsur golongan IA atau golongan 1 disebut logam alkali. Kelompok ini meliputi litium (Li), natrium (Na), kalium (K), rubidium (Rb), sesium (Cs), dan fransium (Fr).</p>

<p>Logam alkali memiliki satu elektron valensi sehingga cenderung melepaskan satu elektron untuk membentuk ion bermuatan +1. Unsur-unsur ini relatif reaktif, terutama ketika bereaksi dengan air.</p>

<p>Sifat umum logam alkali antara lain:</p>
<ul>
    <li>Memiliki satu elektron valensi.</li>
    <li>Cenderung membentuk ion bermuatan +1.</li>
    <li>Relatif lunak dibandingkan banyak logam lainnya.</li>
    <li>Memiliki sifat reaktif, terutama terhadap air.</li>
    <li>Reaktivitasnya secara umum meningkat dari atas ke bawah dalam golongan.</li>
</ul>

<p>Contoh pemanfaatannya adalah senyawa natrium yang digunakan dalam industri kimia, kalium yang berperan dalam pupuk, serta litium yang digunakan dalam baterai isi ulang.</p>

<h2>3. Unsur Golongan Alkali Tanah</h2>
<p>Unsur golongan IIA atau golongan 2 disebut logam alkali tanah. Kelompok ini meliputi berilium (Be), magnesium (Mg), kalsium (Ca), stronsium (Sr), barium (Ba), dan radium (Ra).</p>

<p>Unsur-unsur alkali tanah memiliki dua elektron valensi dan umumnya membentuk ion bermuatan +2. Dibandingkan logam alkali, kelompok ini umumnya memiliki karakteristik yang berbeda dalam hal kekerasan dan kereaktifan.</p>

<table>
    <thead>
        <tr><th>Unsur</th><th>Lambang</th><th>Contoh Pemanfaatan</th></tr>
    </thead>
    <tbody>
        <tr><td>Berilium</td><td>Be</td><td>Paduan logam untuk aplikasi khusus.</td></tr>
        <tr><td>Magnesium</td><td>Mg</td><td>Paduan logam dan bahan kembang api tertentu.</td></tr>
        <tr><td>Kalsium</td><td>Ca</td><td>Penyusun tulang dan bahan bangunan dalam bentuk senyawa.</td></tr>
        <tr><td>Stronsium</td><td>Sr</td><td>Senyawa tertentu digunakan untuk menghasilkan warna merah pada kembang api.</td></tr>
        <tr><td>Barium</td><td>Ba</td><td>Senyawa barium sulfat digunakan sebagai bahan kontras pemeriksaan medis.</td></tr>
    </tbody>
</table>

<p>Magnesium banyak digunakan dalam paduan logam karena memiliki massa yang relatif ringan. Kalsium merupakan unsur penting bagi pembentukan tulang dan gigi, sedangkan senyawa kalsium banyak dimanfaatkan dalam industri semen.</p>

<h2>4. Unsur Halogen</h2>
<p>Halogen merupakan unsur golongan VIIA atau golongan 17. Kelompok ini meliputi fluorin (F), klorin (Cl), bromin (Br), iodin (I), dan astatin (At).</p>

<p>Unsur halogen memiliki tujuh elektron valensi sehingga cenderung menerima satu elektron untuk mencapai konfigurasi elektron yang lebih stabil. Halogen umumnya membentuk ion bermuatan -1 ketika bereaksi dengan logam.</p>

<p>Sifat umum halogen adalah:</p>
<ul>
    <li>Memiliki tujuh elektron valensi.</li>
    <li>Cenderung menerima satu elektron.</li>
    <li>Banyak membentuk senyawa dengan logam.</li>
    <li>Memiliki sifat oksidator yang kuat, terutama fluorin.</li>
    <li>Wujud fisiknya berbeda-beda pada suhu ruang.</li>
</ul>

<table>
    <thead>
        <tr><th>Unsur</th><th>Lambang</th><th>Contoh Pemanfaatan</th></tr>
    </thead>
    <tbody>
        <tr><td>Fluorin</td><td>F</td><td>Senyawa fluorida digunakan dalam produk perawatan gigi.</td></tr>
        <tr><td>Klorin</td><td>Cl</td><td>Desinfeksi air dalam bentuk senyawa tertentu.</td></tr>
        <tr><td>Bromin</td><td>Br</td><td>Bahan baku beberapa senyawa industri.</td></tr>
        <tr><td>Iodin</td><td>I</td><td>Antiseptik dan bahan penting dalam nutrisi.</td></tr>
    </tbody>
</table>

<p>Salah satu contoh senyawa halogen yang sering ditemukan adalah natrium klorida (NaCl), yaitu garam dapur. Senyawa tersebut terbentuk dari ion natrium dan ion klorida.</p>

<h2>5. Unsur Gas Mulia</h2>
<p>Gas mulia berada pada golongan VIIIA atau golongan 18. Contohnya adalah helium (He), neon (Ne), argon (Ar), kripton (Kr), xenon (Xe), dan radon (Rn).</p>

<p>Gas mulia memiliki konfigurasi elektron terluar yang relatif stabil sehingga umumnya sukar bereaksi dengan unsur lain. Sebagian besar gas mulia ditemukan sebagai atom tunggal atau monoatomik.</p>

<table>
    <thead>
        <tr><th>Unsur</th><th>Lambang</th><th>Contoh Pemanfaatan</th></tr>
    </thead>
    <tbody>
        <tr><td>Helium</td><td>He</td><td>Pengisi balon dan pendingin pada aplikasi tertentu.</td></tr>
        <tr><td>Neon</td><td>Ne</td><td>Lampu reklame dan lampu indikator tertentu.</td></tr>
        <tr><td>Argon</td><td>Ar</td><td>Gas pelindung dalam proses pengelasan.</td></tr>
        <tr><td>Kripton</td><td>Kr</td><td>Digunakan dalam jenis lampu tertentu.</td></tr>
        <tr><td>Xenon</td><td>Xe</td><td>Lampu khusus dan aplikasi medis tertentu.</td></tr>
    </tbody>
</table>

<p>Walaupun umumnya tidak reaktif, beberapa gas mulia seperti xenon dapat membentuk senyawa dalam kondisi tertentu. Oleh karena itu, istilah gas mulia tidak berarti seluruh anggotanya sama sekali tidak dapat bereaksi.</p>

<h2>6. Unsur Periode Ketiga</h2>
<p>Unsur periode ketiga dalam tabel periodik terdiri atas natrium, magnesium, aluminium, silikon, fosfor, sulfur, klorin, dan argon.</p>

<p>Sepanjang periode ketiga dari kiri ke kanan, sifat unsur secara umum berubah dari logam menuju nonlogam. Perubahan tersebut berkaitan dengan peningkatan muatan inti efektif dan perubahan karakteristik elektron valensi.</p>

<table>
    <thead>
        <tr><th>Unsur</th><th>Lambang</th><th>Sifat Umum</th></tr>
    </thead>
    <tbody>
        <tr><td>Natrium</td><td>Na</td><td>Logam</td></tr>
        <tr><td>Magnesium</td><td>Mg</td><td>Logam</td></tr>
        <tr><td>Aluminium</td><td>Al</td><td>Logam</td></tr>
        <tr><td>Silikon</td><td>Si</td><td>Metaloid</td></tr>
        <tr><td>Fosfor</td><td>P</td><td>Nonlogam</td></tr>
        <tr><td>Sulfur</td><td>S</td><td>Nonlogam</td></tr>
        <tr><td>Klorin</td><td>Cl</td><td>Nonlogam</td></tr>
        <tr><td>Argon</td><td>Ar</td><td>Gas mulia</td></tr>
    </tbody>
</table>

<p>Unsur-unsur periode ketiga memiliki berbagai kegunaan. Aluminium digunakan dalam bahan bangunan dan kemasan, silikon digunakan dalam industri semikonduktor, fosfor berperan dalam pupuk, sedangkan klorin digunakan dalam pengolahan air melalui senyawa yang sesuai.</p>

<h2>7. Senyawa Karbon</h2>
<p>Senyawa karbon merupakan senyawa yang mengandung unsur karbon. Sebagian besar senyawa karbon dipelajari dalam kimia organik. Karbon memiliki kemampuan membentuk empat ikatan kovalen sehingga dapat menghasilkan berbagai struktur molekul.</p>

<p>Senyawa karbon banyak ditemukan dalam bahan makanan, bahan bakar, obat-obatan, plastik, serat, dan makhluk hidup. Contohnya adalah glukosa sebagai sumber energi, etanol sebagai alkohol, dan polietilena sebagai bahan plastik.</p>

<p>Senyawa karbon dapat dibedakan menjadi beberapa kelompok berdasarkan struktur dan gugus fungsi yang dimilikinya. Gugus fungsi merupakan atom atau kelompok atom yang menentukan karakteristik reaksi suatu senyawa organik.</p>

<h2>8. Gugus Fungsi Senyawa Organik</h2>
<p>Gugus fungsi adalah bagian tertentu dari struktur molekul yang memberikan sifat kimia khas pada suatu senyawa organik. Perbedaan gugus fungsi dapat menyebabkan senyawa karbon memiliki sifat dan kegunaan yang berbeda meskipun jumlah atom karbonnya hampir sama.</p>

<table>
    <thead>
        <tr><th>Golongan</th><th>Gugus Fungsi</th><th>Contoh</th></tr>
    </thead>
    <tbody>
        <tr><td>Alkohol</td><td>–OH</td><td>Etanol</td></tr>
        <tr><td>Eter</td><td>–O–</td><td>Dimetil eter</td></tr>
        <tr><td>Aldehida</td><td>–CHO</td><td>Etanal</td></tr>
        <tr><td>Keton</td><td>–CO–</td><td>Propanon</td></tr>
        <tr><td>Asam karboksilat</td><td>–COOH</td><td>Asam asetat</td></tr>
        <tr><td>Ester</td><td>–COO–</td><td>Etil asetat</td></tr>
    </tbody>
</table>

<h3>A. Alkohol</h3>
<p>Alkohol merupakan senyawa organik yang memiliki gugus hidroksil (–OH) yang terikat pada atom karbon. Contohnya adalah etanol yang digunakan sebagai pelarut dan terdapat dalam produk tertentu.</p>

<h3>B. Eter</h3>
<p>Eter memiliki atom oksigen yang menghubungkan dua gugus karbon. Salah satu contohnya adalah dimetil eter yang dapat dimanfaatkan sebagai bahan baku atau propelan dalam aplikasi tertentu.</p>

<h3>C. Aldehida</h3>
<p>Aldehida memiliki gugus fungsi –CHO yang terletak pada ujung rantai karbon. Contohnya adalah etanal yang digunakan sebagai bahan antara dalam industri kimia.</p>

<h3>D. Keton</h3>
<p>Keton memiliki gugus karbonil (C=O) yang berada di antara dua atom karbon. Contohnya adalah propanon atau aseton yang banyak digunakan sebagai pelarut.</p>

<h3>E. Asam Karboksilat</h3>
<p>Asam karboksilat memiliki gugus fungsi –COOH. Contohnya adalah asam asetat yang merupakan komponen utama pemberi rasa asam pada cuka.</p>

<h3>F. Ester</h3>
<p>Ester memiliki gugus fungsi –COO– dan banyak ditemukan dalam senyawa yang memiliki aroma khas. Beberapa ester digunakan sebagai bahan pewangi, perisa, dan pelarut.</p>

<h2>9. Polimer</h2>
<p>Polimer adalah molekul berukuran besar yang tersusun dari pengulangan unit-unit kecil yang disebut monomer. Monomer dapat bergabung melalui reaksi polimerisasi sehingga membentuk rantai panjang atau struktur jaringan.</p>

<p>Polimer dapat dibedakan berdasarkan asal pembentukannya menjadi polimer alami dan polimer sintetis. Polimer alami ditemukan pada makhluk hidup, sedangkan polimer sintetis dibuat melalui proses industri.</p>

<table>
    <thead>
        <tr><th>Polimer</th><th>Asal atau Monomer</th><th>Contoh Penggunaan</th></tr>
    </thead>
    <tbody>
        <tr><td>Polietilena</td><td>Etena</td><td>Kantong dan kemasan plastik.</td></tr>
        <tr><td>Polipropilena</td><td>Propena</td><td>Wadah dan peralatan rumah tangga.</td></tr>
        <tr><td>Protein</td><td>Asam amino</td><td>Penyusun jaringan tubuh.</td></tr>
        <tr><td>Selulosa</td><td>Unit glukosa</td><td>Penyusun dinding sel tumbuhan.</td></tr>
        <tr><td>Karet alam</td><td>Isoprena</td><td>Bahan ban dan berbagai produk elastis.</td></tr>
    </tbody>
</table>

<p>Salah satu contoh polimerisasi adalah pembentukan polietilena dari monomer etena. Ikatan rangkap pada etena terbuka dan membentuk rantai panjang yang terdiri atas unit-unit berulang.</p>

<div class="lesson-visual">
    <div class="visual-title">Pembentukan Polietilena</div>
    <div class="visual-equation">n CH₂=CH₂ → (–CH₂–CH₂–)ₙ</div>
    <p>Etena merupakan monomer, sedangkan polietilena merupakan polimer yang terbentuk dari pengulangan unit etena.</p>
</div>

<h2>10. Contoh Soal dan Pembahasan</h2>
<div class="lesson-example">
    <strong>Soal 1:</strong>
    <p>Suatu unsur memiliki tujuh elektron valensi dan cenderung menerima satu elektron untuk mencapai konfigurasi stabil. Termasuk golongan apakah unsur tersebut?</p>
    <strong>Penyelesaian:</strong>
    <p>Unsur dengan tujuh elektron valensi berada pada golongan VIIA atau golongan 17.</p>
    <p>Kelompok tersebut disebut halogen.</p>
    <p><strong>Jawaban: Golongan halogen (VIIA/17).</strong></p>
</div>

<div class="lesson-example">
    <strong>Soal 2:</strong>
    <p>Suatu senyawa organik memiliki gugus fungsi –COOH. Termasuk golongan senyawa apakah zat tersebut?</p>
    <strong>Penyelesaian:</strong>
    <p>Gugus fungsi –COOH merupakan gugus karboksil yang menjadi ciri khas asam karboksilat.</p>
    <p><strong>Jawaban: Asam karboksilat.</strong></p>
</div>

<div class="lesson-example">
    <strong>Soal 3:</strong>
    <p>Polimer yang terbentuk dari penggabungan monomer etena disebut apa?</p>
    <strong>Penyelesaian:</strong>
    <p>Monomer etena mengalami polimerisasi dan membentuk rantai panjang dengan unit berulang –CH₂–CH₂–.</p>
    <p><strong>Jawaban: Polietilena.</strong></p>
</div>

<h2>11. Kesimpulan</h2>
<ul>
    <li>Kimia unsur mempelajari sifat, keberadaan, kelimpahan, pembuatan, dan pemanfaatan unsur kimia.</li>
    <li>Logam alkali berada pada golongan IA dan memiliki satu elektron valensi.</li>
    <li>Logam alkali tanah berada pada golongan IIA dan umumnya membentuk ion bermuatan +2.</li>
    <li>Halogen berada pada golongan VIIA atau 17 dan memiliki tujuh elektron valensi.</li>
    <li>Gas mulia berada pada golongan VIIIA atau 18 dan memiliki konfigurasi elektron terluar yang relatif stabil.</li>
    <li>Unsur periode ketiga terdiri atas Na, Mg, Al, Si, P, S, Cl, dan Ar.</li>
    <li>Senyawa karbon memiliki variasi struktur yang luas karena kemampuan atom karbon membentuk empat ikatan kovalen.</li>
    <li>Gugus fungsi menentukan karakteristik dan sifat kimia suatu senyawa organik.</li>
    <li>Polimer merupakan molekul besar yang tersusun dari pengulangan monomer.</li>
    <li>Unsur dan senyawa karbon dimanfaatkan dalam bidang kesehatan, industri, teknologi, bahan bangunan, dan kehidupan sehari-hari.</li>
</ul>
HTML
            ],
        ];

        DB::transaction(function () use ($subject, $materials) {
            $titles = collect($materials)->pluck('title')->toArray();

            Material::where('subject_id', $subject->id)
                ->where('grade', '12')
                ->whereNotIn('title', $titles)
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
        });

        $this->command->info('Berhasil memperbarui 3 materi Kimia Kelas 12.');
    }
}
