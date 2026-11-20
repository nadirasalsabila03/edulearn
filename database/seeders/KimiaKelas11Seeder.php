<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;
use App\Models\Material;
use Illuminate\Support\Facades\DB;

class KimiaKelas11Seeder extends Seeder
{
    public function run(): void
    {
        $subject = Subject::where('name', 'Kimia')->firstOrFail();

        $materials = [

            // MATERI 1
            [
                'title' => 'Hidrokarbon dan Minyak Bumi',
                'content' => <<<'HTML'
<h2>1. Pengertian Hidrokarbon</h2>
<p>Hidrokarbon adalah senyawa organik yang hanya tersusun atas dua jenis unsur, yaitu karbon (C) dan hidrogen (H). Senyawa ini merupakan kelompok senyawa organik paling sederhana, tetapi memiliki variasi struktur yang sangat banyak. Hidrokarbon banyak ditemukan dalam minyak bumi dan gas alam serta menjadi bahan dasar bagi berbagai produk industri.</p>

<p>Karbon dapat membentuk ikatan kovalen dengan hidrogen maupun atom karbon lainnya. Kemampuan tersebut memungkinkan terbentuknya rantai karbon yang panjang, rantai bercabang, dan struktur berbentuk cincin. Perbedaan susunan atom karbon dan jenis ikatannya menyebabkan hidrokarbon memiliki sifat fisika dan kimia yang berbeda.</p>

<p>Hidrokarbon memiliki peranan penting dalam kehidupan manusia. Bahan bakar kendaraan, gas untuk memasak, lilin, pelumas, dan berbagai bahan baku plastik merupakan contoh produk yang berkaitan dengan senyawa hidrokarbon.</p>

<h2>2. Kekhasan Atom Karbon</h2>
<p>Atom karbon memiliki nomor atom 6 dengan konfigurasi elektron 2,4. Artinya, karbon mempunyai empat elektron valensi yang dapat digunakan untuk membentuk empat ikatan kovalen. Kemampuan ini membuat karbon dapat berikatan dengan banyak atom lain secara stabil.</p>

<p>Beberapa sifat khas atom karbon adalah sebagai berikut:</p>
<ul>
    <li><strong>Memiliki empat elektron valensi:</strong> Karbon dapat membentuk empat ikatan kovalen dengan atom lain.</li>
    <li><strong>Mampu berikatan dengan sesama karbon:</strong> Atom karbon dapat membentuk rantai panjang melalui ikatan karbon-karbon.</li>
    <li><strong>Membentuk rantai bercabang:</strong> Susunan atom karbon tidak harus selalu lurus, tetapi dapat memiliki cabang.</li>
    <li><strong>Membentuk cincin:</strong> Atom karbon dapat membentuk struktur melingkar atau siklik.</li>
    <li><strong>Membentuk ikatan tunggal dan rangkap:</strong> Karbon dapat membentuk ikatan tunggal, rangkap dua, maupun rangkap tiga.</li>
</ul>

<p>Kekhasan tersebut menyebabkan jumlah senyawa karbon sangat banyak. Dua senyawa dapat memiliki jumlah atom yang sama, tetapi susunan atomnya berbeda sehingga menghasilkan sifat yang berbeda pula.</p>

<h2>3. Penggolongan Hidrokarbon</h2>
<p>Hidrokarbon dapat dikelompokkan berdasarkan jenis ikatan antaratom karbon. Tiga kelompok utama hidrokarbon rantai terbuka adalah alkana, alkena, dan alkuna.</p>

<table>
    <thead>
        <tr><th>Golongan</th><th>Jenis Ikatan</th><th>Rumus Umum</th><th>Contoh</th></tr>
    </thead>
    <tbody>
        <tr><td>Alkana</td><td>Tunggal</td><td>CₙH₂ₙ₊₂</td><td>Metana (CH₄)</td></tr>
        <tr><td>Alkena</td><td>Rangkap dua</td><td>CₙH₂ₙ</td><td>Etena (C₂H₄)</td></tr>
        <tr><td>Alkuna</td><td>Rangkap tiga</td><td>CₙH₂ₙ₋₂</td><td>Etuna (C₂H₂)</td></tr>
    </tbody>
</table>

<h3>A. Alkana</h3>
<p>Alkana adalah hidrokarbon jenuh yang seluruh ikatan antaratom karbonnya berupa ikatan tunggal. Karena tidak memiliki ikatan rangkap, alkana disebut sebagai hidrokarbon jenuh. Rumus umum alkana rantai terbuka adalah CₙH₂ₙ₊₂.</p>
<p>Contoh alkana adalah metana (CH₄), etana (C₂H₆), propana (C₃H₈), dan butana (C₄H₁₀). Metana merupakan komponen utama gas alam, sedangkan propana dan butana banyak digunakan sebagai komponen bahan bakar LPG.</p>

<h3>B. Alkena</h3>
<p>Alkena merupakan hidrokarbon tidak jenuh yang memiliki sekurang-kurangnya satu ikatan rangkap dua antara atom karbon. Rumus umum alkena rantai terbuka dengan satu ikatan rangkap dua adalah CₙH₂ₙ.</p>
<p>Contoh alkena adalah etena (C₂H₄) dan propena (C₃H₆). Etena digunakan sebagai bahan baku industri plastik polietilena dan juga berperan dalam proses pematangan buah.</p>

<h3>C. Alkuna</h3>
<p>Alkuna merupakan hidrokarbon tidak jenuh yang memiliki sekurang-kurangnya satu ikatan rangkap tiga antara atom karbon. Rumus umum alkuna rantai terbuka dengan satu ikatan rangkap tiga adalah CₙH₂ₙ₋₂.</p>
<p>Contoh alkuna adalah etuna atau asetilena (C₂H₂). Senyawa ini dapat digunakan sebagai bahan bakar dalam proses pengelasan karena menghasilkan nyala api bersuhu tinggi ketika dibakar dengan oksigen.</p>

<h2>4. Tata Nama Senyawa Hidrokarbon</h2>
<p>Penamaan hidrokarbon dilakukan berdasarkan aturan tata nama senyawa organik. Nama senyawa ditentukan dengan memperhatikan jumlah atom karbon pada rantai utama, jenis ikatan, serta posisi cabang atau ikatan rangkap.</p>

<p>Jumlah atom karbon pada rantai utama menentukan awalan nama senyawa. Beberapa awalan yang sering digunakan adalah sebagai berikut:</p>

<table>
    <thead>
        <tr><th>Jumlah C</th><th>Nama Awalan</th><th>Contoh Alkana</th></tr>
    </thead>
    <tbody>
        <tr><td>1</td><td>Met-</td><td>Metana</td></tr>
        <tr><td>2</td><td>Et-</td><td>Etana</td></tr>
        <tr><td>3</td><td>Prop-</td><td>Propana</td></tr>
        <tr><td>4</td><td>But-</td><td>Butana</td></tr>
        <tr><td>5</td><td>Pent-</td><td>Pentana</td></tr>
        <tr><td>6</td><td>Heks-</td><td>Heksana</td></tr>
        <tr><td>7</td><td>Hept-</td><td>Heptana</td></tr>
        <tr><td>8</td><td>Okt-</td><td>Oktana</td></tr>
        <tr><td>9</td><td>Non-</td><td>Nonana</td></tr>
        <tr><td>10</td><td>Dek-</td><td>Dekana</td></tr>
    </tbody>
</table>

<p>Dalam penamaan hidrokarbon, rantai karbon terpanjang dipilih sebagai rantai utama. Penomoran dilakukan dari ujung yang memberikan nomor terkecil bagi cabang atau ikatan rangkap. Akhiran nama menunjukkan jenis ikatan, yaitu -ana untuk alkana, -ena untuk alkena, dan -una untuk alkuna.</p>

<div class="lesson-example">
    <strong>Contoh:</strong>
    <p>Suatu senyawa memiliki rantai utama dengan empat atom karbon dan seluruh ikatannya berupa ikatan tunggal. Apa nama senyawa tersebut?</p>
    <strong>Penyelesaian:</strong>
    <ul>
        <li>Jumlah atom karbon = 4.</li>
        <li>Awalan untuk empat atom karbon adalah but-.</li>
        <li>Seluruh ikatan berupa ikatan tunggal sehingga menggunakan akhiran -ana.</li>
    </ul>
    <p><strong>Jawaban: Butana.</strong></p>
</div>

<h2>5. Isomer</h2>
<p>Isomer adalah senyawa-senyawa yang memiliki rumus molekul sama, tetapi susunan atau struktur atomnya berbeda. Perbedaan struktur tersebut dapat menyebabkan perbedaan sifat fisika maupun kimia.</p>

<p>Salah satu jenis isomer yang sering dipelajari adalah isomer struktur, yaitu isomer yang memiliki perbedaan susunan ikatan antaratom. Pada hidrokarbon, perbedaan tersebut dapat berupa perbedaan bentuk rantai karbon.</p>

<p>Contohnya adalah butana dan 2-metilpropana. Keduanya memiliki rumus molekul C₄H₁₀, tetapi butana memiliki rantai lurus, sedangkan 2-metilpropana memiliki rantai bercabang.</p>

<div class="lesson-visual">
    <div class="visual-title">Contoh Isomer C₄H₁₀</div>
    <div class="visual-equation">CH₃ — CH₂ — CH₂ — CH₃</div>
    <p>Butana: rantai karbon lurus.</p>
    <div class="visual-equation">CH₃ — CH(CH₃) — CH₃</div>
    <p>2-metilpropana: rantai karbon bercabang.</p>
</div>

<p>Keberadaan isomer menunjukkan bahwa satu rumus molekul dapat menggambarkan lebih dari satu senyawa. Oleh karena itu, rumus molekul saja belum cukup untuk menjelaskan struktur suatu hidrokarbon.</p>

<h2>6. Reaksi pada Hidrokarbon</h2>
<p>Senyawa hidrokarbon dapat mengalami berbagai reaksi kimia. Jenis reaksi yang terjadi bergantung pada struktur senyawa dan kondisi reaksi, seperti suhu, tekanan, cahaya, serta keberadaan katalis.</p>

<h3>A. Reaksi Pembakaran</h3>
<p>Pembakaran merupakan reaksi antara hidrokarbon dengan oksigen yang menghasilkan energi. Pada pembakaran sempurna, karbon menghasilkan karbon dioksida dan hidrogen menghasilkan air. Jika oksigen tidak mencukupi, pembakaran tidak sempurna dapat menghasilkan karbon monoksida atau jelaga.</p>

<div class="lesson-example">
    <strong>Contoh pembakaran sempurna metana:</strong>
    <div class="visual-equation">CH₄ + 2O₂ → CO₂ + 2H₂O</div>
    <p>Metana bereaksi dengan oksigen menghasilkan karbon dioksida, air, dan energi berupa kalor.</p>
</div>

<h3>B. Reaksi Substitusi</h3>
<p>Reaksi substitusi adalah reaksi penggantian atom atau gugus atom dalam suatu molekul dengan atom atau gugus atom lain. Reaksi ini dapat terjadi pada alkana, misalnya reaksi antara metana dengan klorin yang berlangsung dengan bantuan cahaya.</p>

<h3>C. Reaksi Adisi</h3>
<p>Reaksi adisi merupakan reaksi penambahan atom atau gugus atom pada senyawa yang memiliki ikatan rangkap. Ikatan rangkap pada alkena atau alkuna dapat berubah menjadi ikatan yang lebih sederhana setelah atom atau gugus baru ditambahkan.</p>

<h3>D. Reaksi Eliminasi</h3>
<p>Reaksi eliminasi merupakan reaksi pelepasan atom atau gugus atom dari suatu molekul sehingga terbentuk ikatan rangkap. Reaksi ini dapat menghasilkan senyawa yang lebih tidak jenuh dibandingkan senyawa awal.</p>

<h2>7. Minyak Bumi</h2>
<p>Minyak bumi merupakan campuran kompleks berbagai senyawa hidrokarbon yang terbentuk dari sisa organisme yang tertimbun di dalam lapisan bumi selama jutaan tahun. Sisa organisme tersebut mengalami perubahan akibat tekanan, suhu, dan proses geologi dalam waktu yang sangat lama.</p>

<p>Minyak bumi termasuk sumber energi fosil yang tidak dapat diperbarui dalam waktu singkat. Proses pembentukannya membutuhkan waktu jutaan tahun, sedangkan penggunaannya berlangsung jauh lebih cepat. Oleh karena itu, pemanfaatan minyak bumi perlu dilakukan secara bijaksana.</p>

<p>Minyak bumi mentah tidak dapat langsung digunakan untuk semua kebutuhan. Campuran tersebut harus melalui proses pengolahan untuk memisahkan berbagai komponen berdasarkan karakteristiknya, terutama perbedaan titik didih.</p>

<h2>8. Pengolahan Minyak Bumi</h2>
<p>Minyak bumi diolah melalui proses distilasi bertingkat atau distilasi fraksional. Dalam proses ini, minyak bumi dipanaskan sehingga sebagian besar komponennya menguap. Uap kemudian masuk ke dalam menara distilasi dan mengalami pemisahan berdasarkan perbedaan titik didih.</p>

<p>Komponen dengan titik didih lebih rendah cenderung terkumpul pada bagian atas menara, sedangkan komponen dengan titik didih lebih tinggi terkumpul pada bagian bawah. Setiap fraksi kemudian dapat diolah lebih lanjut sesuai kebutuhan industri.</p>

<table>
    <thead>
        <tr><th>Fraksi</th><th>Kegunaan</th></tr>
    </thead>
    <tbody>
        <tr><td>Gas petroleum</td><td>Bahan bakar LPG dan bahan baku industri petrokimia.</td></tr>
        <tr><td>Bensin</td><td>Bahan bakar kendaraan bermotor.</td></tr>
        <tr><td>Kerosin</td><td>Bahan bakar minyak tanah dan bahan bakar penerbangan tertentu setelah pengolahan.</td></tr>
        <tr><td>Solar</td><td>Bahan bakar mesin diesel.</td></tr>
        <tr><td>Pelumas</td><td>Mengurangi gesekan pada mesin dan peralatan.</td></tr>
        <tr><td>Aspal</td><td>Bahan pengerasan dan pelapisan jalan.</td></tr>
    </tbody>
</table>

<p>Selain distilasi, pengolahan minyak bumi dapat melibatkan proses lanjutan seperti cracking. Cracking merupakan proses pemecahan molekul hidrokarbon berukuran besar menjadi molekul yang lebih kecil. Proses ini membantu menghasilkan produk yang lebih dibutuhkan, seperti komponen bensin dan bahan baku petrokimia.</p>

<h2>9. Dampak Penggunaan Minyak Bumi</h2>
<p>Minyak bumi memberikan manfaat besar sebagai sumber energi dan bahan baku industri. Namun, penggunaannya juga dapat menimbulkan dampak negatif terhadap lingkungan apabila tidak dikelola dengan baik.</p>

<h3>A. Pencemaran Udara</h3>
<p>Pembakaran bahan bakar minyak dapat menghasilkan karbon dioksida, karbon monoksida, nitrogen oksida, dan berbagai polutan lainnya. Zat-zat tersebut dapat menurunkan kualitas udara dan memberikan dampak buruk terhadap lingkungan maupun kesehatan manusia.</p>

<h3>B. Pemanasan Global</h3>
<p>Karbon dioksida merupakan salah satu gas rumah kaca. Peningkatan konsentrasi gas rumah kaca di atmosfer dapat memperkuat efek rumah kaca dan menyebabkan kenaikan suhu rata-rata bumi.</p>

<h3>C. Pencemaran Air dan Tanah</h3>
<p>Kebocoran minyak selama proses pengeboran, pengangkutan, atau penyimpanan dapat mencemari perairan dan tanah. Tumpahan minyak di laut dapat mengganggu kehidupan organisme perairan serta merusak ekosistem pesisir.</p>

<h3>D. Upaya Mengurangi Dampak</h3>
<ul>
    <li>Menghemat penggunaan bahan bakar fosil.</li>
    <li>Menggunakan transportasi umum atau berbagi kendaraan apabila memungkinkan.</li>
    <li>Mengembangkan energi alternatif yang lebih ramah lingkungan.</li>
    <li>Mengendalikan emisi kendaraan dan industri.</li>
    <li>Mencegah serta menangani kebocoran minyak dengan prosedur yang tepat.</li>
</ul>

<h2>10. Contoh Soal dan Pembahasan</h2>
<div class="lesson-example">
    <strong>Soal:</strong>
    <p>Tentukan rumus molekul alkana yang memiliki lima atom karbon!</p>
    <strong>Penyelesaian:</strong>
    <p>Rumus umum alkana adalah CₙH₂ₙ₊₂.</p>
    <p>Diketahui n = 5.</p>
    <p>Jumlah atom hidrogen = 2(5) + 2 = 12.</p>
    <p><strong>Jawaban: C₅H₁₂ atau pentana.</strong></p>
</div>

<div class="lesson-example">
    <strong>Soal:</strong>
    <p>Mengapa minyak bumi perlu diolah sebelum digunakan sebagai bahan bakar?</p>
    <strong>Penyelesaian:</strong>
    <p>Minyak bumi mentah merupakan campuran berbagai senyawa hidrokarbon dengan titik didih dan sifat yang berbeda. Pengolahan diperlukan untuk memisahkan komponen-komponen tersebut agar dapat dimanfaatkan sesuai kebutuhan.</p>
    <p><strong>Jawaban:</strong> Minyak bumi perlu diolah agar komponen penyusunnya dapat dipisahkan dan digunakan secara tepat sebagai bahan bakar maupun bahan baku industri.</p>
</div>

<h2>11. Kesimpulan</h2>
<ul>
    <li>Hidrokarbon merupakan senyawa organik yang hanya tersusun atas karbon dan hidrogen.</li>
    <li>Atom karbon memiliki empat elektron valensi sehingga mampu membentuk berbagai struktur rantai dan cincin.</li>
    <li>Hidrokarbon rantai terbuka dibagi menjadi alkana, alkena, dan alkuna berdasarkan jenis ikatannya.</li>
    <li>Alkana memiliki ikatan tunggal, alkena memiliki ikatan rangkap dua, sedangkan alkuna memiliki ikatan rangkap tiga.</li>
    <li>Isomer merupakan senyawa dengan rumus molekul sama tetapi struktur berbeda.</li>
    <li>Hidrokarbon dapat mengalami reaksi pembakaran, substitusi, adisi, dan eliminasi.</li>
    <li>Minyak bumi merupakan campuran hidrokarbon yang terbentuk melalui proses geologi selama jutaan tahun.</li>
    <li>Distilasi fraksional memisahkan komponen minyak bumi berdasarkan perbedaan titik didih.</li>
    <li>Penggunaan minyak bumi dapat menyebabkan pencemaran dan peningkatan gas rumah kaca.</li>
    <li>Penghematan energi dan pengembangan energi alternatif diperlukan untuk mengurangi ketergantungan terhadap bahan bakar fosil.</li>
</ul>
HTML
            ],

            // MATERI 2
            [
                'title' => 'Termokimia',
                'content' => <<<'HTML'
<h2>1. Pengertian Termokimia</h2>
<p>Termokimia merupakan cabang ilmu kimia yang mempelajari perubahan energi, khususnya kalor, yang menyertai reaksi kimia dan perubahan fisika. Setiap reaksi kimia melibatkan perubahan energi karena terjadi pemutusan ikatan pada zat pereaksi dan pembentukan ikatan baru pada zat hasil reaksi.</p>

<p>Dalam suatu reaksi, energi dapat dilepaskan ke lingkungan atau diserap dari lingkungan. Perubahan energi tersebut dapat diamati melalui perubahan suhu, meskipun tidak semua perubahan energi selalu mudah diamati secara langsung.</p>

<p>Termokimia penting untuk memahami berbagai proses, seperti pembakaran bahan bakar, pembentukan senyawa, pelarutan zat, dan reaksi yang berlangsung di dalam tubuh. Melalui termokimia, besarnya kalor yang terlibat dalam suatu proses dapat dihitung dan dianalisis.</p>

<h2>2. Sistem dan Lingkungan</h2>
<p>Dalam termokimia, suatu proses dipelajari dengan membedakan bagian yang menjadi objek pengamatan dan bagian di luar objek tersebut.</p>

<ul>
    <li><strong>Sistem:</strong> Bagian dari alam semesta yang menjadi pusat perhatian atau objek yang sedang dipelajari.</li>
    <li><strong>Lingkungan:</strong> Segala sesuatu di luar sistem yang dapat berinteraksi dengan sistem.</li>
</ul>

<p>Contohnya, ketika suatu reaksi kimia berlangsung di dalam gelas kimia, zat-zat yang bereaksi merupakan sistem. Sementara itu, gelas kimia, udara, dan benda lain di sekitarnya merupakan lingkungan.</p>

<p>Perpindahan energi antara sistem dan lingkungan dapat terjadi dalam bentuk kalor. Sistem dapat melepaskan kalor kepada lingkungan atau menyerap kalor dari lingkungan, bergantung pada jenis proses yang berlangsung.</p>

<h2>3. Reaksi Eksoterm dan Endoterm</h2>
<p>Berdasarkan arah perpindahan kalor, reaksi kimia dapat dibedakan menjadi reaksi eksoterm dan reaksi endoterm. Perbedaan keduanya dapat diketahui melalui perubahan energi dan perubahan entalpi.</p>

<h3>A. Reaksi Eksoterm</h3>
<p>Reaksi eksoterm adalah reaksi yang melepaskan kalor dari sistem ke lingkungan. Akibatnya, lingkungan cenderung mengalami kenaikan suhu. Pada reaksi eksoterm, energi yang dilepaskan ketika ikatan baru terbentuk lebih besar daripada energi yang diperlukan untuk memutuskan ikatan pada pereaksi.</p>

<div class="lesson-visual">
    <div class="visual-title">Ciri Reaksi Eksoterm</div>
    <div class="visual-equation">ΔH < 0</div>
    <p>Entalpi produk lebih rendah daripada entalpi reaktan. Sistem melepaskan kalor ke lingkungan.</p>
</div>

<p>Contoh reaksi eksoterm adalah pembakaran kayu, pembakaran bahan bakar, dan reaksi netralisasi antara asam dan basa tertentu. Pada proses tersebut, energi dilepaskan ke lingkungan dalam bentuk kalor.</p>

<h3>B. Reaksi Endoterm</h3>
<p>Reaksi endoterm adalah reaksi yang menyerap kalor dari lingkungan ke dalam sistem. Lingkungan cenderung mengalami penurunan suhu karena sebagian energi berpindah ke sistem.</p>

<div class="lesson-visual">
    <div class="visual-title">Ciri Reaksi Endoterm</div>
    <div class="visual-equation">ΔH > 0</div>
    <p>Entalpi produk lebih tinggi daripada entalpi reaktan. Sistem menyerap kalor dari lingkungan.</p>
</div>

<p>Contoh proses endoterm adalah penguraian kalsium karbonat dengan pemanasan dan beberapa proses pelarutan yang menyerap kalor. Reaksi endoterm membutuhkan masukan energi agar dapat berlangsung.</p>

<table>
    <thead>
        <tr><th>Aspek</th><th>Eksoterm</th><th>Endoterm</th></tr>
    </thead>
    <tbody>
        <tr><td>Perpindahan kalor</td><td>Sistem ke lingkungan</td><td>Lingkungan ke sistem</td></tr>
        <tr><td>Perubahan entalpi</td><td>ΔH negatif</td><td>ΔH positif</td></tr>
        <tr><td>Entalpi produk</td><td>Lebih rendah</td><td>Lebih tinggi</td></tr>
        <tr><td>Suhu lingkungan</td><td>Cenderung meningkat</td><td>Cenderung menurun</td></tr>
    </tbody>
</table>

<h2>4. Entalpi dan Perubahan Entalpi</h2>
<p>Entalpi adalah besaran termodinamika yang menggambarkan kandungan energi suatu sistem pada tekanan tetap. Dalam pembelajaran termokimia, perubahan entalpi digunakan untuk menyatakan kalor yang diserap atau dilepaskan dalam suatu proses pada tekanan tetap.</p>

<p>Perubahan entalpi merupakan selisih antara entalpi produk dan entalpi reaktan. Nilai perubahan entalpi dapat menunjukkan apakah suatu reaksi bersifat eksoterm atau endoterm.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus Perubahan Entalpi</div>
    <div class="visual-equation">ΔH = H produk - H reaktan</div>
    <p>ΔH adalah perubahan entalpi suatu reaksi.</p>
</div>

<p>Jika nilai ΔH negatif, reaksi melepaskan kalor dan termasuk reaksi eksoterm. Jika nilai ΔH positif, reaksi menyerap kalor dan termasuk reaksi endoterm.</p>

<h2>5. Kalor dan Perubahan Suhu</h2>
<p>Kalor adalah energi yang berpindah akibat adanya perbedaan suhu antara dua benda atau sistem. Dalam percobaan kalorimetri, perubahan kalor dapat dihitung dengan memperhatikan massa zat, kalor jenis, dan perubahan suhunya.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus Kalor</div>
    <div class="visual-equation">q = m × c × ΔT</div>
    <ul>
        <li>q = kalor (J)</li>
        <li>m = massa zat (g)</li>
        <li>c = kalor jenis (J/g°C)</li>
        <li>ΔT = perubahan suhu (°C)</li>
    </ul>
</div>

<p>Perubahan suhu dihitung dari suhu akhir dikurangi suhu awal. Apabila suhu zat meningkat, zat tersebut mengalami kenaikan suhu. Apabila suhu menurun, zat mengalami penurunan suhu.</p>

<div class="lesson-example">
    <strong>Contoh:</strong>
    <p>Sebanyak 100 gram air dipanaskan dari 25°C menjadi 35°C. Jika kalor jenis air 4,2 J/g°C, hitung kalor yang diserap air!</p>
    <strong>Penyelesaian:</strong>
    <p>Diketahui:</p>
    <ul>
        <li>m = 100 gram</li>
        <li>c = 4,2 J/g°C</li>
        <li>ΔT = 35 - 25 = 10°C</li>
    </ul>
    <p>q = m × c × ΔT</p>
    <p>q = 100 × 4,2 × 10</p>
    <p><strong>q = 4.200 J</strong></p>
    <p>Jadi, kalor yang diserap air adalah 4.200 joule.</p>
</div>

<h2>6. Persamaan Termokimia</h2>
<p>Persamaan termokimia merupakan persamaan reaksi kimia yang disertai informasi perubahan entalpi. Persamaan ini menunjukkan zat-zat yang bereaksi, koefisien reaksi, wujud zat, serta nilai perubahan entalpi.</p>

<p>Wujud zat biasanya ditulis menggunakan simbol (s) untuk padat, (l) untuk cair, (g) untuk gas, dan (aq) untuk larutan dalam air. Informasi wujud zat penting karena perubahan entalpi dapat berbeda apabila wujud zat yang terlibat berbeda.</p>

<div class="lesson-visual">
    <div class="visual-title">Contoh Persamaan Termokimia</div>
    <div class="visual-equation">C(s) + O₂(g) → CO₂(g)</div>
    <p>Reaksi pembakaran karbon merupakan reaksi eksoterm. Nilai perubahan entalpi standar pembentukan CO₂(g) sekitar -393,5 kJ/mol.</p>
</div>

<p>Koefisien reaksi harus diperhatikan karena perubahan entalpi bergantung pada jumlah zat yang bereaksi. Jika seluruh koefisien persamaan reaksi dikalikan dua, nilai perubahan entalpinya juga dikalikan dua.</p>

<h2>7. Hukum Hess</h2>
<p>Hukum Hess menyatakan bahwa perubahan entalpi suatu reaksi hanya bergantung pada keadaan awal dan keadaan akhir, bukan pada jalur atau tahapan reaksi yang ditempuh.</p>

<p>Artinya, suatu reaksi dapat berlangsung secara langsung atau melalui beberapa tahap. Selama keadaan awal dan keadaan akhirnya sama, jumlah perubahan entalpi totalnya akan tetap sama.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus Hukum Hess</div>
    <div class="visual-equation">ΔH total = ΔH₁ + ΔH₂ + ...</div>
    <p>Perubahan entalpi total merupakan jumlah perubahan entalpi dari setiap tahap reaksi.</p>
</div>

<p>Dalam menggunakan Hukum Hess, terdapat beberapa aturan penting:</p>
<ul>
    <li>Jika persamaan reaksi dibalik, tanda ΔH juga dibalik.</li>
    <li>Jika koefisien reaksi dikalikan suatu bilangan, nilai ΔH dikalikan dengan bilangan yang sama.</li>
    <li>Jika beberapa persamaan reaksi dijumlahkan, perubahan entalpinya juga dijumlahkan.</li>
</ul>

<div class="lesson-example">
    <strong>Contoh:</strong>
    <p>Suatu reaksi berlangsung melalui dua tahap dengan perubahan entalpi masing-masing -100 kJ dan -50 kJ. Tentukan perubahan entalpi totalnya!</p>
    <strong>Penyelesaian:</strong>
    <p>ΔH total = ΔH₁ + ΔH₂</p>
    <p>ΔH total = (-100) + (-50)</p>
    <p><strong>ΔH total = -150 kJ.</strong></p>
    <p>Tanda negatif menunjukkan bahwa reaksi total bersifat eksoterm.</p>
</div>

<h2>8. Energi Ikatan</h2>
<p>Energi ikatan adalah energi yang diperlukan untuk memutuskan satu mol ikatan kimia tertentu dalam fase gas. Pemutusan ikatan membutuhkan energi, sedangkan pembentukan ikatan melepaskan energi.</p>

<p>Perubahan entalpi suatu reaksi dapat diperkirakan menggunakan energi ikatan dengan membandingkan jumlah energi yang diperlukan untuk memutuskan ikatan reaktan dan energi yang dilepaskan ketika ikatan produk terbentuk.</p>

<div class="lesson-visual">
    <div class="visual-title">Perhitungan Perubahan Entalpi</div>
    <div class="visual-equation">ΔH = ΣE ikatan diputus - ΣE ikatan terbentuk</div>
    <p>Σ menunjukkan jumlah energi seluruh ikatan yang terlibat dalam perhitungan.</p>
</div>

<p>Jika energi pembentukan ikatan lebih besar daripada energi pemutusan ikatan, reaksi cenderung melepaskan energi. Sebaliknya, apabila energi pemutusan ikatan lebih besar, reaksi cenderung menyerap energi.</p>

<div class="lesson-example">
    <strong>Contoh:</strong>
    <p>Dalam suatu reaksi, energi untuk memutuskan seluruh ikatan adalah 500 kJ, sedangkan energi yang dilepaskan saat pembentukan ikatan baru adalah 650 kJ. Hitung perubahan entalpinya!</p>
    <strong>Penyelesaian:</strong>
    <p>ΔH = energi ikatan diputus - energi ikatan terbentuk</p>
    <p>ΔH = 500 - 650</p>
    <p><strong>ΔH = -150 kJ.</strong></p>
    <p>Nilai negatif menunjukkan reaksi bersifat eksoterm.</p>
</div>

<h2>9. Penerapan Termokimia dalam Kehidupan</h2>
<p>Konsep termokimia dapat ditemukan dalam berbagai aktivitas dan proses yang terjadi di sekitar kita. Perubahan energi dalam reaksi kimia dimanfaatkan dalam kegiatan rumah tangga, industri, dan proses biologis.</p>

<ul>
    <li><strong>Pembakaran bahan bakar:</strong> Bensin, solar, dan gas LPG menghasilkan energi kalor yang dapat dimanfaatkan untuk menjalankan mesin atau memasak.</li>
    <li><strong>Kompres panas:</strong> Beberapa kompres menghasilkan kalor melalui reaksi eksoterm sehingga dapat digunakan untuk memberikan kehangatan.</li>
    <li><strong>Kompres dingin:</strong> Beberapa produk kompres dingin memanfaatkan proses endoterm yang menyerap kalor dari lingkungan.</li>
    <li><strong>Metabolisme tubuh:</strong> Proses penguraian zat makanan melibatkan perubahan energi yang dibutuhkan untuk aktivitas tubuh.</li>
    <li><strong>Industri:</strong> Perhitungan kalor digunakan untuk mengendalikan suhu dan kebutuhan energi dalam proses produksi.</li>
</ul>

<h2>10. Contoh Soal dan Pembahasan</h2>
<div class="lesson-example">
    <strong>Soal 1:</strong>
    <p>Sebanyak 200 gram air dipanaskan dari 30°C menjadi 40°C. Jika kalor jenis air adalah 4,2 J/g°C, hitung kalor yang diserap air!</p>
    <strong>Penyelesaian:</strong>
    <p>Diketahui:</p>
    <ul>
        <li>m = 200 gram</li>
        <li>c = 4,2 J/g°C</li>
        <li>ΔT = 40 - 30 = 10°C</li>
    </ul>
    <p>q = m × c × ΔT</p>
    <p>q = 200 × 4,2 × 10</p>
    <p><strong>q = 8.400 J.</strong></p>
</div>

<div class="lesson-example">
    <strong>Soal 2:</strong>
    <p>Suatu reaksi memiliki perubahan entalpi sebesar +75 kJ. Termasuk jenis reaksi apakah reaksi tersebut?</p>
    <strong>Penyelesaian:</strong>
    <p>Nilai perubahan entalpi adalah +75 kJ. Tanda positif menunjukkan bahwa sistem menyerap kalor dari lingkungan.</p>
    <p><strong>Jawaban: Reaksi endoterm.</strong></p>
</div>

<h2>11. Kesimpulan</h2>
<ul>
    <li>Termokimia mempelajari perubahan energi, terutama kalor, yang menyertai reaksi kimia dan perubahan fisika.</li>
    <li>Sistem merupakan bagian yang dipelajari, sedangkan lingkungan adalah segala sesuatu di luar sistem.</li>
    <li>Reaksi eksoterm melepaskan kalor dan memiliki perubahan entalpi negatif.</li>
    <li>Reaksi endoterm menyerap kalor dan memiliki perubahan entalpi positif.</li>
    <li>Perubahan entalpi dihitung dari entalpi produk dikurangi entalpi reaktan.</li>
    <li>Kalor dapat dihitung menggunakan persamaan q = m × c × ΔT.</li>
    <li>Persamaan termokimia mencantumkan reaksi, wujud zat, dan perubahan entalpi.</li>
    <li>Hukum Hess menyatakan bahwa perubahan entalpi hanya bergantung pada keadaan awal dan keadaan akhir.</li>
    <li>Energi ikatan digunakan untuk memperkirakan perubahan entalpi berdasarkan energi pemutusan dan pembentukan ikatan.</li>
    <li>Termokimia diterapkan dalam pembakaran bahan bakar, kompres panas, kompres dingin, dan proses industri.</li>
</ul>
HTML
            ],

            // MATERI 3
            [
                'title' => 'Laju Reaksi',
                'content' => <<<'HTML'
<h2>1. Pengertian Laju Reaksi</h2>
<p>Laju reaksi adalah perubahan konsentrasi reaktan atau produk setiap satuan waktu. Laju reaksi menunjukkan seberapa cepat atau lambat suatu reaksi kimia berlangsung.</p>

<p>Dalam reaksi kimia, konsentrasi reaktan umumnya berkurang seiring berlangsungnya reaksi, sedangkan konsentrasi produk bertambah. Perubahan konsentrasi tersebut dapat digunakan untuk mengukur kecepatan reaksi.</p>

<p>Contoh sederhana dapat ditemukan dalam kehidupan sehari-hari. Pembakaran kertas berlangsung relatif cepat, sedangkan proses perkaratan besi membutuhkan waktu lebih lama. Perbedaan tersebut menunjukkan bahwa setiap reaksi memiliki laju yang berbeda.</p>

<h2>2. Persamaan Laju Reaksi</h2>
<p>Untuk reaksi sederhana A → B, zat A berubah menjadi zat B. Selama reaksi berlangsung, konsentrasi A berkurang dan konsentrasi B bertambah. Perubahan konsentrasi tersebut dapat dinyatakan terhadap waktu.</p>

<div class="lesson-visual">
    <div class="visual-title">Rumus Laju Reaksi</div>
    <div class="visual-equation">v = -Δ[A] / Δt</div>
    <div class="visual-equation">v = Δ[B] / Δt</div>
    <p>v = laju reaksi, Δ[A] = perubahan konsentrasi reaktan, Δ[B] = perubahan konsentrasi produk, dan Δt = perubahan waktu.</p>
    <p>Tanda negatif pada reaktan menunjukkan konsentrasinya berkurang, sedangkan konsentrasi produk bertambah.</p>
</div>

<p>Laju reaksi rata-rata dapat dihitung dengan membandingkan perubahan konsentrasi selama selang waktu tertentu. Satuan yang sering digunakan adalah mol/L sekon atau M/s.</p>

<div class="lesson-example">
    <strong>Contoh:</strong>
    <p>Konsentrasi zat A berkurang dari 0,8 M menjadi 0,2 M selama 30 sekon. Hitung laju rata-rata berkurangnya zat A!</p>
    <strong>Penyelesaian:</strong>
    <ul>
        <li>[A] awal = 0,8 M</li>
        <li>[A] akhir = 0,2 M</li>
        <li>Δt = 30 s</li>
    </ul>
    <p>v = -Δ[A] / Δt</p>
    <p>v = -(0,2 - 0,8) / 30</p>
    <p>v = 0,6 / 30</p>
    <p><strong>v = 0,02 M/s.</strong></p>
</div>

<h2>3. Faktor yang Memengaruhi Laju Reaksi</h2>
<p>Kecepatan reaksi kimia dipengaruhi oleh beberapa faktor yang berkaitan dengan frekuensi tumbukan dan jumlah tumbukan efektif antarpartikel. Perubahan faktor-faktor tersebut dapat mempercepat atau memperlambat suatu reaksi.</p>

<h3>A. Konsentrasi</h3>
<p>Konsentrasi menunjukkan banyaknya zat terlarut dalam sejumlah volume larutan. Semakin tinggi konsentrasi reaktan, umumnya semakin banyak partikel yang terdapat dalam suatu volume. Kondisi ini meningkatkan peluang terjadinya tumbukan antarpartikel sehingga reaksi dapat berlangsung lebih cepat.</p>

<h3>B. Luas Permukaan</h3>
<p>Luas permukaan memengaruhi jumlah bagian zat padat yang dapat bersentuhan dengan reaktan lainnya. Zat padat yang berbentuk serbuk memiliki luas permukaan lebih besar dibandingkan bongkahan dengan massa yang sama.</p>
<p>Contohnya, serbuk kapur bereaksi lebih cepat dengan asam dibandingkan bongkahan kapur dengan massa yang sama karena bagian permukaan yang bersentuhan lebih luas.</p>

<h3>C. Suhu</h3>
<p>Kenaikan suhu meningkatkan energi kinetik rata-rata partikel. Partikel bergerak lebih cepat sehingga tumbukan terjadi lebih sering. Selain itu, semakin banyak partikel yang memiliki energi cukup untuk melampaui energi aktivasi.</p>
<p>Contohnya, makanan lebih lambat mengalami pembusukan ketika disimpan dalam lemari pendingin karena suhu rendah memperlambat berbagai reaksi kimia yang berlangsung.</p>

<h3>D. Katalis</h3>
<p>Katalis adalah zat yang mempercepat laju reaksi dengan menyediakan jalur reaksi alternatif yang memiliki energi aktivasi lebih rendah. Katalis tidak habis secara keseluruhan dalam reaksi dan tidak mengubah nilai perubahan entalpi reaksi.</p>
<p>Contoh penggunaan katalis dapat ditemukan pada enzim dalam tubuh dan katalis pada sistem pengendalian emisi kendaraan.</p>

<h3>E. Tekanan</h3>
<p>Pada reaksi yang melibatkan gas, peningkatan tekanan pada suhu tetap dapat meningkatkan konsentrasi gas dalam suatu volume. Akibatnya, partikel gas menjadi lebih berdekatan dan frekuensi tumbukan dapat meningkat sehingga laju reaksi bertambah.</p>

<table>
    <thead>
        <tr><th>Faktor</th><th>Pengaruh terhadap Laju Reaksi</th><th>Contoh</th></tr>
    </thead>
    <tbody>
        <tr><td>Konsentrasi</td><td>Konsentrasi lebih tinggi umumnya mempercepat reaksi.</td><td>Reaksi larutan pekat lebih cepat daripada larutan encer.</td></tr>
        <tr><td>Luas permukaan</td><td>Permukaan lebih luas mempercepat reaksi.</td><td>Serbuk kapur lebih cepat bereaksi.</td></tr>
        <tr><td>Suhu</td><td>Suhu lebih tinggi umumnya mempercepat reaksi.</td><td>Makanan lebih cepat rusak pada suhu ruang dibandingkan dalam lemari pendingin.</td></tr>
        <tr><td>Katalis</td><td>Menurunkan energi aktivasi sehingga mempercepat reaksi.</td><td>Enzim dalam tubuh.</td></tr>
        <tr><td>Tekanan gas</td><td>Tekanan lebih tinggi dapat meningkatkan frekuensi tumbukan.</td><td>Reaksi yang melibatkan gas.</td></tr>
    </tbody>
</table>

<h2>4. Teori Tumbukan</h2>
<p>Teori tumbukan menjelaskan bahwa reaksi kimia dapat berlangsung ketika partikel-partikel reaktan mengalami tumbukan efektif. Tidak semua tumbukan menghasilkan reaksi karena partikel harus memenuhi persyaratan tertentu.</p>

<p>Terdapat dua syarat utama tumbukan efektif:</p>
<ul>
    <li><strong>Energi yang cukup:</strong> Partikel harus memiliki energi yang sama dengan atau lebih besar daripada energi aktivasi.</li>
    <li><strong>Orientasi yang tepat:</strong> Partikel harus bertumbukan dengan susunan atau arah yang memungkinkan ikatan lama terputus dan ikatan baru terbentuk.</li>
</ul>

<p>Jika partikel hanya bertumbukan dengan energi yang terlalu rendah atau orientasi yang tidak sesuai, reaksi tidak akan berlangsung. Oleh sebab itu, jumlah tumbukan efektif sangat menentukan laju suatu reaksi.</p>

<h2>5. Energi Aktivasi</h2>
<p>Energi aktivasi adalah energi minimum yang harus dimiliki partikel agar reaksi kimia dapat berlangsung melalui tumbukan efektif. Sebelum produk terbentuk, reaktan harus melewati keadaan transisi yang membutuhkan energi.</p>

<p>Reaksi dengan energi aktivasi tinggi umumnya lebih sulit berlangsung dibandingkan reaksi dengan energi aktivasi rendah, apabila faktor lainnya sama. Katalis dapat mempercepat reaksi dengan menyediakan jalur alternatif yang membutuhkan energi aktivasi lebih rendah.</p>

<div class="lesson-visual">
    <div class="visual-title">Pengaruh Katalis terhadap Energi Aktivasi</div>
    <svg viewBox="0 0 520 230" width="100%" xmlns="http://www.w3.org/2000/svg">
        <path d="M55 185 H475 M55 185 V25" stroke="currentColor" stroke-width="2" fill="none"/>
        <path d="M55 170 C120 170 140 40 260 40 S390 170 465 170" fill="none" stroke="#e59a32" stroke-width="3"/>
        <path d="M55 170 C120 170 150 100 260 100 S390 170 465 170" fill="none" stroke="#2788e8" stroke-width="3"/>
        <text x="260" y="18" text-anchor="middle" font-size="13" fill="currentColor">Energi</text>
        <text x="260" y="215" text-anchor="middle" font-size="13" fill="currentColor">Koordinat reaksi</text>
        <text x="330" y="48" font-size="12" fill="#e59a32">Tanpa katalis</text>
        <text x="330" y="115" font-size="12" fill="#2788e8">Dengan katalis</text>
    </svg>
    <p>Ilustrasi menunjukkan bahwa jalur reaksi dengan katalis memiliki puncak energi lebih rendah dibandingkan jalur tanpa katalis.</p>
</div>

<h2>6. Persamaan Laju Reaksi</h2>
<p>Untuk reaksi umum aA + bB → produk, persamaan laju reaksi dapat dituliskan berdasarkan konsentrasi zat-zat yang bereaksi.</p>

<div class="lesson-visual">
    <div class="visual-title">Persamaan Laju Reaksi</div>
    <div class="visual-equation">v = k[A]ᵐ[B]ⁿ</div>
    <ul>
        <li>v = laju reaksi.</li>
        <li>k = konstanta laju reaksi.</li>
        <li>[A] dan [B] = konsentrasi reaktan.</li>
        <li>m dan n = orde reaksi terhadap masing-masing reaktan.</li>
    </ul>
</div>

<p>Konstanta laju reaksi merupakan nilai yang menghubungkan konsentrasi reaktan dengan laju reaksi pada suhu tertentu. Nilai konstanta laju dapat berubah apabila suhu atau kondisi reaksi berubah.</p>

<p>Nilai orde reaksi menunjukkan pengaruh perubahan konsentrasi reaktan terhadap laju reaksi. Orde reaksi harus ditentukan melalui percobaan dan tidak selalu sama dengan koefisien pada persamaan reaksi kimia.</p>

<h2>7. Orde Reaksi</h2>
<p>Orde reaksi merupakan pangkat konsentrasi reaktan dalam persamaan laju. Orde reaksi menggambarkan seberapa besar perubahan konsentrasi suatu reaktan memengaruhi laju reaksi.</p>

<table>
    <thead>
        <tr><th>Orde</th><th>Karakteristik</th><th>Persamaan Sederhana</th></tr>
    </thead>
    <tbody>
        <tr><td>Orde nol</td><td>Laju tidak bergantung pada konsentrasi reaktan.</td><td>v = k</td></tr>
        <tr><td>Orde satu</td><td>Laju sebanding dengan konsentrasi pangkat satu.</td><td>v = k[A]</td></tr>
        <tr><td>Orde dua</td><td>Laju sebanding dengan konsentrasi pangkat dua atau hasil kali dua konsentrasi berpangkat satu.</td><td>v = k[A]²</td></tr>
    </tbody>
</table>

<p>Jika suatu reaksi memiliki orde satu terhadap zat A, peningkatan konsentrasi A menjadi dua kali lipat akan menyebabkan laju reaksi menjadi dua kali lipat, dengan kondisi lainnya tetap. Pada reaksi orde dua terhadap A, peningkatan konsentrasi A menjadi dua kali lipat akan menyebabkan laju reaksi menjadi empat kali lipat.</p>

<p>Jumlah seluruh pangkat konsentrasi dalam persamaan laju disebut orde reaksi total. Sebagai contoh, jika persamaan laju adalah v = k[A]²[B], orde terhadap A adalah dua, orde terhadap B adalah satu, dan orde totalnya adalah tiga.</p>

<h2>8. Contoh Soal dan Pembahasan</h2>
<div class="lesson-example">
    <strong>Soal 1:</strong>
    <p>Dalam suatu percobaan, konsentrasi zat A berkurang dari 0,8 M menjadi 0,2 M selama 30 sekon. Hitung laju rata-rata berkurangnya zat A!</p>
    <strong>Penyelesaian:</strong>
    <p>Diketahui:</p>
    <ul>
        <li>[A] awal = 0,8 M</li>
        <li>[A] akhir = 0,2 M</li>
        <li>Δt = 30 s</li>
    </ul>
    <p>v = -Δ[A] / Δt</p>
    <p>v = -(0,2 - 0,8) / 30</p>
    <p>v = 0,6 / 30</p>
    <p><strong>v = 0,02 M/s.</strong></p>
</div>

<div class="lesson-example">
    <strong>Soal 2:</strong>
    <p>Suatu reaksi memiliki persamaan laju v = k[A]²[B]. Tentukan orde reaksi terhadap A, orde reaksi terhadap B, dan orde reaksi total!</p>
    <strong>Penyelesaian:</strong>
    <ul>
        <li>Orde terhadap A = 2.</li>
        <li>Orde terhadap B = 1.</li>
        <li>Orde total = 2 + 1 = 3.</li>
    </ul>
    <p><strong>Jawaban: Orde A = 2, orde B = 1, dan orde total = 3.</strong></p>
</div>

<h2>9. Penerapan dalam Kehidupan Sehari-hari</h2>
<p>Konsep laju reaksi banyak digunakan dalam kehidupan sehari-hari maupun kegiatan industri. Pengaturan laju reaksi dapat membantu mempercepat proses yang dibutuhkan atau memperlambat proses yang tidak diinginkan.</p>

<ul>
    <li><strong>Penyimpanan makanan:</strong> Makanan disimpan di lemari pendingin untuk memperlambat reaksi pembusukan.</li>
    <li><strong>Pembakaran:</strong> Serbuk kayu lebih mudah terbakar daripada kayu berbentuk balok karena luas permukaannya lebih besar.</li>
    <li><strong>Enzim dalam tubuh:</strong> Enzim bertindak sebagai katalis yang mempercepat berbagai reaksi biokimia.</li>
    <li><strong>Industri kimia:</strong> Katalis digunakan untuk meningkatkan kecepatan produksi dan efisiensi proses reaksi.</li>
    <li><strong>Pengendalian emisi kendaraan:</strong> Katalis pada sistem knalpot membantu mempercepat reaksi pengolahan gas buang menjadi zat yang lebih rendah tingkat bahayanya.</li>
</ul>

<h2>10. Kesimpulan</h2>
<ul>
    <li>Laju reaksi merupakan perubahan konsentrasi reaktan atau produk setiap satuan waktu.</li>
    <li>Laju reaksi dapat dihitung menggunakan perubahan konsentrasi dibagi perubahan waktu.</li>
    <li>Faktor yang memengaruhi laju reaksi meliputi konsentrasi, luas permukaan, suhu, katalis, dan tekanan pada sistem gas.</li>
    <li>Teori tumbukan menjelaskan bahwa reaksi terjadi melalui tumbukan efektif antarpartikel.</li>
    <li>Tumbukan efektif membutuhkan energi yang cukup dan orientasi yang tepat.</li>
    <li>Energi aktivasi merupakan energi minimum yang diperlukan agar reaksi dapat berlangsung.</li>
    <li>Katalis mempercepat reaksi dengan menyediakan jalur alternatif yang memiliki energi aktivasi lebih rendah.</li>
    <li>Persamaan laju reaksi menunjukkan hubungan antara konsentrasi reaktan dan kecepatan reaksi.</li>
    <li>Orde reaksi menunjukkan pengaruh konsentrasi reaktan terhadap laju reaksi dan ditentukan melalui percobaan.</li>
    <li>Konsep laju reaksi diterapkan dalam penyimpanan makanan, pembakaran, proses biologis, dan kegiatan industri.</li>
</ul>
HTML
            ],
        ];

        DB::transaction(function () use ($subject, $materials) {
            $titles = collect($materials)->pluck('title')->toArray();

            Material::where('subject_id', $subject->id)
                ->where('grade', '11')
                ->whereNotIn('title', $titles)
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
        });

        $this->command->info('Berhasil memperbarui 3 materi Kimia Kelas 11.');
    }
}
