<?php

namespace Database\Seeders;

use App\Models\ExamPackage;
use App\Models\ExamSession;
use App\Models\ExamSubtest;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::first()?->id ?? 1;
        $subjects = Subject::all()->keyBy('code');

        if ($subjects->isEmpty()) {
            $this->command->warn('Subjects kosong. Jalankan SubjectSeeder terlebih dahulu.');
            return;
        }

        // 1. BANK SOAL DUMMY (5 soal per mata uji across 7 subjects = 35 soal)
        $bankSoal = [
            'PU' => [
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'mudah',
                    'points' => 10,
                    'content' => '<p>Jika hari ini hujan deras, maka jalan raya di depan pesantren tergenang air. Hari ini jalan raya di depan pesantren tidak tergenang air. Simpulan yang paling tepat adalah...</p>',
                    'explanation' => '<p>Menggunakan prinsip modus tollens: P &rarr; Q, &not;Q, maka &not;P. Jadi hari ini tidak hujan deras.</p>',
                    'options' => [
                        ['A', 'Hari ini hujan deras namun saluran air lancar', false],
                        ['B', 'Hari ini tidak hujan deras', true],
                        ['C', 'Kemungkinan besok akan turun hujan', false],
                        ['D', 'Jalan raya sudah diperbaiki pemerintah', false],
                        ['E', 'Semua santri tetap berangkat ke kelas', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'sedang',
                    'points' => 10,
                    'content' => '<p>Perhatikan barisan bilangan berikut: 3, 6, 12, 24, 48, .... Bilangan selanjutnya yang tepat adalah...</p>',
                    'explanation' => '<p>Pola barisan adalah dikalikan 2 pada setiap suku berikutnya (48 &times; 2 = 96).</p>',
                    'options' => [
                        ['A', '72', false],
                        ['B', '84', false],
                        ['C', '96', true],
                        ['D', '108', false],
                        ['E', '120', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda_kompleks',
                    'difficulty' => 'sedang',
                    'points' => 15,
                    'content' => '<p>Semua anggota klub sains wajib mengikuti praktikum fisika. Sebagian peserta olimpiade adalah anggota klub sains. Manakah pernyataan yang pasti benar?</p>',
                    'explanation' => '<p>Karena sebagian peserta olimpiade adalah anggota klub sains, dan seluruh anggota klub sains wajib praktikum fisika, maka sebagian peserta olimpiade wajib praktikum fisika.</p>',
                    'options' => [
                        ['A', 'Sebagian peserta olimpiade wajib mengikuti praktikum fisika', true],
                        ['B', 'Semua peserta olimpiade adalah anggota klub sains', false],
                        ['C', 'Tidak ada anggota klub sains yang mengikuti olimpiade', false],
                        ['D', 'Anggota klub sains yang ikut olimpiade tetap wajib praktikum fisika', true],
                        ['E', 'Semua siswa yang praktikum fisika adalah peserta olimpiade', false],
                    ],
                ],
                [
                    'type' => 'benar_salah',
                    'difficulty' => 'mudah',
                    'points' => 10,
                    'content' => '<p>Diketahui: "Jika Ahmad rajin membaca, maka wawasannya luas." Tentukan pernyataan yang bernilai BENAR berdasarkan implikasi tersebut.</p>',
                    'explanation' => '<p>Kontraposisi dari P &rarr; Q adalah &not;Q &rarr; &not;P (Jika wawasan Ahmad tidak luas, maka ia tidak rajin membaca).</p>',
                    'options' => [
                        ['A', 'Jika wawasan Ahmad tidak luas, maka Ahmad tidak rajin membaca', true],
                        ['B', 'Jika Ahmad tidak rajin membaca, maka wawasannya pasti sempit', false],
                        ['C', 'Ahmad rajin membaca tetapi wawasannya tidak luas', false],
                    ],
                ],
                [
                    'type' => 'isian_singkat',
                    'difficulty' => 'sedang',
                    'points' => 10,
                    'content' => '<p>Dalam sebuah barisan angka: 5, 11, 17, 23, 29, X. Berapakah nilai X?</p>',
                    'explanation' => '<p>Selisih antarsuku adalah +6, sehingga X = 29 + 6 = 35.</p>',
                    'options' => [
                        ['1', '35', true],
                    ],
                ],
            ],
            'PPU' => [
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'mudah',
                    'points' => 10,
                    'content' => '<p>Makna kata <strong>eklektik</strong> dalam kalimat "Arsitektur bangunan tersebut memadukan gaya eklektik Nusantara dan Timur Tengah" adalah...</p>',
                    'explanation' => '<p>Menurut KBBI, eklektik berarti bersifat memilih yang terbaik dari berbagai sumber atau gaya.</p>',
                    'options' => [
                        ['A', 'Memilih yang terbaik dari berbagai sumber', true],
                        ['B', 'Bersifat kaku dan tradisional', false],
                        ['C', 'Menggunakan bahan bangunan modern', false],
                        ['D', 'Menolak unsur budaya luar', false],
                        ['E', 'Dibangun dalam waktu singkat', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'sedang',
                    'points' => 10,
                    'content' => '<p>Pasangan kata yang memiliki hubungan analogi paling tepat dengan <strong>Pena : Menulis</strong> adalah...</p>',
                    'explanation' => '<p>Pena adalah alat yang digunakan untuk menulis, sebagaimana kuas digunakan untuk melukis.</p>',
                    'options' => [
                        ['A', 'Buku : Membaca', false],
                        ['B', 'Kuas : Melukis', true],
                        ['C', 'Kertas : Gunting', false],
                        ['D', 'Meja : Kursi', false],
                        ['E', 'Tinta : Hitam', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'sedang',
                    'points' => 10,
                    'content' => '<p>Kalimat manakah yang menggunakan kata berimbuhan secara tepat sesuai kaidah PUEBI/EYD V?</p>',
                    'explanation' => '<p>Kata dasar "pesona" berawalan huruf P yang luluh ketika mendapat imbuhan me-, menjadi "memesona".</p>',
                    'options' => [
                        ['A', 'Pemandangan di lembah itu sangat mempesona.', false],
                        ['B', 'Pemandangan di lembah itu sangat memesona.', true],
                        ['C', 'Ia menterjemahkan kitab klasik dengan teliti.', false],
                        ['D', 'Panitia mengkoordinir jalannya acara.', false],
                        ['E', 'Kita harus merubah kebiasaan buruk itu.', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'mudah',
                    'points' => 10,
                    'content' => '<p>Antonim dari kata <strong>progresif</strong> adalah...</p>',
                    'explanation' => '<p>Progresif berarti bergerak maju atau meningkat; lawan katanya adalah regresif (mundur).</p>',
                    'options' => [
                        ['A', 'Dinamis', false],
                        ['B', 'Inovatif', false],
                        ['C', 'Regresif', true],
                        ['D', 'Konstruktif', false],
                        ['E', 'Efektif', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'sulit',
                    'points' => 15,
                    'content' => '<p>Kata <strong>baku</strong> di bawah ini yang penulisannya benar adalah...</p>',
                    'explanation' => '<p>Bentuk baku menurut KBBI adalah "apotek", "sistem", "analisis", dan "ijazah".</p>',
                    'options' => [
                        ['A', 'Apotik', false],
                        ['B', 'Analisa', false],
                        ['C', 'Ijasah', false],
                        ['D', 'Sistem', true],
                        ['E', 'Resiko', false],
                    ],
                ],
            ],
            'PBM' => [
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'mudah',
                    'points' => 10,
                    'content' => '<p>Penulisan tanda baca koma (,) yang paling tepat terdapat pada kalimat...</p>',
                    'explanation' => '<p>Tanda koma dipakai di belakang kata penghubung antarkalimat, seperti "Oleh karena itu,".</p>',
                    'options' => [
                        ['A', 'Oleh karena itu kita harus belajar lebih giat.', false],
                        ['B', 'Oleh karena itu, kita harus belajar lebih giat.', true],
                        ['C', 'Oleh karena itu kita, harus belajar lebih giat.', false],
                        ['D', 'Oleh, karena itu kita harus belajar lebih giat.', false],
                        ['E', 'Oleh karena, itu kita harus belajar lebih giat.', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'sedang',
                    'points' => 10,
                    'content' => '<p>Manakah kalimat efektif di bawah ini?</p>',
                    'explanation' => '<p>Kalimat efektif tidak menggunakan kata bermakna ganda atau pleonasme seperti "para hadirin sekalian".</p>',
                    'options' => [
                        ['A', 'Para hadirin sekalian dimohon untuk tenang.', false],
                        ['B', 'Hadirin dimohon untuk tenang.', true],
                        ['C', 'Kepada seluruh para peserta harap berkumpul.', false],
                        ['D', 'Agar supaya acara lancar, mari berdoa.', false],
                        ['E', 'Banyak buku-buku yang tersusun rapi di rak.', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'sedang',
                    'points' => 10,
                    'content' => '<p>Penulisan gabungan kata yang tepat menurut EYD V adalah...</p>',
                    'explanation' => '<p>"Tanggung jawab" ditulis terpisah jika tidak mendapat awalan dan akhiran sekaligus; "bertanggung jawab" juga dipisah, sedangkan "mempertanggungjawabkan" digabung.</p>',
                    'options' => [
                        ['A', 'Tanggungjawab', false],
                        ['B', 'Kerjasama', false],
                        ['C', 'Mempertanggungjawabkan', true],
                        ['D', 'Terimakasih', false],
                        ['E', 'Tandatangan', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'mudah',
                    'points' => 10,
                    'content' => '<p>Penggunaan huruf kapital yang tepat terdapat pada kalimat...</p>',
                    'explanation' => '<p>Nama geografi seperti "Sungai Musi" diawali huruf kapital pada kedua unsurnya.</p>',
                    'options' => [
                        ['A', 'Kami menyeberangi sungai Musi pagi tadi.', false],
                        ['B', 'Kami menyeberangi Sungai Musi pagi tadi.', true],
                        ['C', 'Kami menyeberangi Sungai musi pagi tadi.', false],
                        ['D', 'Ibu membeli jeruk Bali di pasar.', false],
                        ['E', 'Ia belajar bahasa Indonesia di hari senin.', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'sulit',
                    'points' => 15,
                    'content' => '<p>Kata penghubung intrakalimat yang tepat untuk melengkapi kalimat: "Ia tetap berangkat ke perpustakaan ____ hujan turun cukup deras." adalah...</p>',
                    'explanation' => '<p>Hubungan pertentangan dalam satu kalimat menggunakan konjungsi subordinatif "meskipun".</p>',
                    'options' => [
                        ['A', 'sehingga', false],
                        ['B', 'melainkan', false],
                        ['C', 'meskipun', true],
                        ['D', 'padahal', false],
                        ['E', 'oleh sebab itu', false],
                    ],
                ],
            ],
            'PK' => [
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'mudah',
                    'points' => 10,
                    'content' => '<p>Jika 3x + 7 = 22, maka nilai dari 2x - 1 adalah...</p>',
                    'explanation' => '<p>3x = 15 &rarr; x = 5. Maka 2(5) - 1 = 9.</p>',
                    'options' => [
                        ['A', '7', false],
                        ['B', '8', false],
                        ['C', '9', true],
                        ['D', '10', false],
                        ['E', '11', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'sedang',
                    'points' => 10,
                    'content' => '<p>Sebuah persegi panjang memiliki panjang 12 cm dan lebar 8 cm. Luas persegi panjang tersebut adalah...</p>',
                    'explanation' => '<p>Luas = panjang &times; lebar = 12 &times; 8 = 96 cm&sup2;.</p>',
                    'options' => [
                        ['A', '40 cm²', false],
                        ['B', '80 cm²', false],
                        ['C', '96 cm²', true],
                        ['D', '104 cm²', false],
                        ['E', '120 cm²', false],
                    ],
                ],
                [
                    'type' => 'isian_singkat',
                    'difficulty' => 'sedang',
                    'points' => 15,
                    'content' => '<p>Rata-rata nilai dari 5 siswa adalah 80. Jika seorang siswa dengan nilai 92 bergabung, berapakah rata-rata nilai yang baru?</p>',
                    'explanation' => '<p>Total awal = 5 &times; 80 = 400. Total baru = 400 + 92 = 492. Rata-rata baru = 492 / 6 = 82.</p>',
                    'options' => [
                        ['1', '82', true],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'sulit',
                    'points' => 15,
                    'content' => '<p>Persamaan kuadrat x&sup2; - 5x + 6 = 0 memiliki akar-akar x1 dan x2. Nilai dari x1 + x2 adalah...</p>',
                    'explanation' => '<p>Berdasarkan rumus Vieta, x1 + x2 = -b/a = -(-5)/1 = 5.</p>',
                    'options' => [
                        ['A', '-6', false],
                        ['B', '-5', false],
                        ['C', '5', true],
                        ['D', '6', false],
                        ['E', '11', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'mudah',
                    'points' => 10,
                    'content' => '<p>Bentuk sederhana dari 2(3a + 4b) - (a - 2b) adalah...</p>',
                    'explanation' => '<p>6a + 8b - a + 2b = 5a + 10b.</p>',
                    'options' => [
                        ['A', '5a + 6b', false],
                        ['B', '5a + 10b', true],
                        ['C', '7a + 6b', false],
                        ['D', '5a - 10b', false],
                        ['E', '6a + 10b', false],
                    ],
                ],
            ],
            'LBI' => [
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'mudah',
                    'points' => 10,
                    'content' => '<p><strong>Bacalah kutipan berikut:</strong><br>Literasi digital bukan sekadar kemampuan mengoperasikan gawai, melainkan kecakapan memilah informasi yang valid, memahami etika bermedia, serta menjaga keamanan data pribadi.</p><p>Gagasan utama paragraf tersebut adalah...</p>',
                    'explanation' => '<p>Kalimat tunggal tersebut mendefinisikan makna menyeluruh dari literasi digital.</p>',
                    'options' => [
                        ['A', 'Cara mengoperasikan gawai modern', false],
                        ['B', 'Bahaya kebocoran data pribadi', false],
                        ['C', 'Pengertian menyeluruh literasi digital', true],
                        ['D', 'Etika berkomunikasi di media sosial', false],
                        ['E', 'Pentingnya membeli perangkat baru', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'sedang',
                    'points' => 10,
                    'content' => '<p>Dalam teks eksposisi, bagian yang berisi penguatan kembali pendapat penulis berdasarkan argumen yang telah dipaparkan disebut...</p>',
                    'explanation' => '<p>Struktur teks eksposisi terdiri atas tesis, rangkaian argumen, dan penegasan ulang.</p>',
                    'options' => [
                        ['A', 'Orientasi', false],
                        ['B', 'Komplikasi', false],
                        ['C', 'Penegasan ulang', true],
                        ['D', 'Resolusi', false],
                        ['E', 'Abstraksi', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'sedang',
                    'points' => 10,
                    'content' => '<p>Kalimat yang mengandung opini adalah...</p>',
                    'explanation' => '<p>Opini bersifat subjektif dan belum tentu disetujui semua pihak, ditandai kata seperti "sebaiknya" atau "paling efektif".</p>',
                    'options' => [
                        ['A', 'Indonesia merdeka pada 17 Agustus 1945.', false],
                        ['B', 'Air mendidih pada suhu 100 derajat Celsius.', false],
                        ['C', 'Membaca buku setiap pagi merupakan cara paling efektif melatih fokus.', true],
                        ['D', 'Jakarta terletak di Pulau Jawa.', false],
                        ['E', 'Jumlah provinsi di Indonesia lebih dari tiga puluh.', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'mudah',
                    'points' => 10,
                    'content' => '<p>Majas yang membandingkan benda mati seolah-olah memiliki sifat seperti manusia disebut majas...</p>',
                    'explanation' => '<p>Personifikasi adalah gaya bahasa yang menginsankan benda mati.</p>',
                    'options' => [
                        ['A', 'Hiperbola', false],
                        ['B', 'Metafora', false],
                        ['C', 'Personifikasi', true],
                        ['D', 'Litotes', false],
                        ['E', 'Ironi', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'sulit',
                    'points' => 15,
                    'content' => '<p>Tujuan utama penulisan teks resensi buku adalah...</p>',
                    'explanation' => '<p>Resensi bertujuan memberikan gambaran isi, kelebihan, kekurangan, serta penilaian objektif terhadap suatu karya.</p>',
                    'options' => [
                        ['A', 'Menyalin seluruh isi buku secara ringkas', false],
                        ['B', 'Menilai kelebihan dan kekurangan buku bagi calon pembaca', true],
                        ['C', 'Mengkritik penulis buku secara pribadi', false],
                        ['D', 'Mempromosikan penerbit tanpa ulasan isi', false],
                        ['E', 'Mengganti fungsi buku asli', false],
                    ],
                ],
            ],
            'LBE' => [
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'mudah',
                    'points' => 10,
                    'content' => '<p><strong>Read the following sentence:</strong><br>"Despite the heavy rain, the students arrived at the library on time."</p><p>The word <em>Despite</em> is closest in meaning to...</p>',
                    'explanation' => '<p>"Despite" means "in spite of" (meskipun).</p>',
                    'options' => [
                        ['A', 'Because of', false],
                        ['B', 'In spite of', true],
                        ['C', 'Therefore', false],
                        ['D', 'In addition to', false],
                        ['E', 'According to', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'sedang',
                    'points' => 10,
                    'content' => '<p>Choose the grammatically correct sentence:</p>',
                    'explanation' => '<p>"Each of the students" takes a singular verb ("has"), not "have".</p>',
                    'options' => [
                        ['A', 'Each of the students have submitted the essay.', false],
                        ['B', 'Each of the students has submitted the essay.', true],
                        ['C', 'Each of the student has submitted the essay.', false],
                        ['D', 'Each of the students are submitting the essay.', false],
                        ['E', 'Each students have submitted the essay.', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'sedang',
                    'points' => 10,
                    'content' => '<p><strong>Passage:</strong><br>Solar energy is becoming increasingly affordable as technology improves. Many rural schools now rely on solar panels to power their computer labs.</p><p>What is the main idea of the passage?</p>',
                    'explanation' => '<p>The passage highlights the growing affordability and adoption of solar energy in rural schools.</p>',
                    'options' => [
                        ['A', 'Computer labs consume too much electricity.', false],
                        ['B', 'Solar energy is now more affordable and used by rural schools.', true],
                        ['C', 'Rural schools should avoid using modern technology.', false],
                        ['D', 'Solar panels are difficult to install.', false],
                        ['E', 'Technology has made electricity more expensive.', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'mudah',
                    'points' => 10,
                    'content' => '<p>The synonym of the word <strong>crucial</strong> is...</p>',
                    'explanation' => '<p>"Crucial" means extremely important or essential.</p>',
                    'options' => [
                        ['A', 'Optional', false],
                        ['B', 'Minor', false],
                        ['C', 'Essential', true],
                        ['D', 'Temporary', false],
                        ['E', 'Uncertain', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'sulit',
                    'points' => 15,
                    'content' => '<p>If she ____ earlier, she would not have missed the morning seminar.</p>',
                    'explanation' => '<p>Conditional sentence type 3 uses Past Perfect (had left) in the if-clause.</p>',
                    'options' => [
                        ['A', 'leaves', false],
                        ['B', 'left', false],
                        ['C', 'has left', false],
                        ['D', 'had left', true],
                        ['E', 'would leave', false],
                    ],
                ],
            ],
            'PM' => [
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'mudah',
                    'points' => 10,
                    'content' => '<p>Sebuah toko memberikan diskon 20% untuk sebuah buku seharga Rp75.000. Berapakah harga buku setelah diskon?</p>',
                    'explanation' => '<p>Diskon = 20% &times; 75.000 = 15.000. Harga akhir = 75.000 - 15.000 = Rp60.000.</p>',
                    'options' => [
                        ['A', 'Rp55.000', false],
                        ['B', 'Rp60.000', true],
                        ['C', 'Rp62.500', false],
                        ['D', 'Rp65.000', false],
                        ['E', 'Rp70.000', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'sedang',
                    'points' => 10,
                    'content' => '<p>Sebuah kereta api melaju dengan kecepatan tetap 80 km/jam. Waktu yang dibutuhkan untuk menempuh jarak 200 km adalah...</p>',
                    'explanation' => '<p>Waktu = Jarak / Kecepatan = 200 / 80 = 2,5 jam (2 jam 30 menit).</p>',
                    'options' => [
                        ['A', '2 jam', false],
                        ['B', '2 jam 15 menit', false],
                        ['C', '2 jam 30 menit', true],
                        ['D', '2 jam 45 menit', false],
                        ['E', '3 jam', false],
                    ],
                ],
                [
                    'type' => 'isian_singkat',
                    'difficulty' => 'sedang',
                    'points' => 15,
                    'content' => '<p>Perbandingan kelereng Ali dan Budi adalah 3 : 5. Jika jumlah kelereng mereka seluruhnya 40 butir, berapakah jumlah kelereng Budi?</p>',
                    'explanation' => '<p>Kelereng Budi = (5 / (3 + 5)) &times; 40 = (5/8) &times; 40 = 25 butir.</p>',
                    'options' => [
                        ['1', '25', true],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'sulit',
                    'points' => 15,
                    'content' => '<p>Sebuah dadu bersisi enam dilempar sekali. Peluang munculnya mata dadu bilangan genap adalah...</p>',
                    'explanation' => '<p>Bilangan genap pada dadu: {2, 4, 6} (3 kejadian) dari total 6 ruang sampel. Peluang = 3/6 = 1/2.</p>',
                    'options' => [
                        ['A', '1/6', false],
                        ['B', '1/3', false],
                        ['C', '1/2', true],
                        ['D', '2/3', false],
                        ['E', '5/6', false],
                    ],
                ],
                [
                    'type' => 'pilihan_ganda',
                    'difficulty' => 'mudah',
                    'points' => 10,
                    'content' => '<p>Sebuah kolam diisi air dengan debit 15 liter/menit. Dalam waktu 20 menit, berapa liter air yang masuk ke kolam?</p>',
                    'explanation' => '<p>Volume = Debit &times; Waktu = 15 &times; 20 = 300 liter.</p>',
                    'options' => [
                        ['A', '150 liter', false],
                        ['B', '250 liter', false],
                        ['C', '300 liter', true],
                        ['D', '350 liter', false],
                        ['E', '400 liter', false],
                    ],
                ],
            ],
        ];

        $createdCount = 0;
        foreach ($bankSoal as $code => $items) {
            $subject = $subjects->get($code);
            if (!$subject) continue;

            foreach ($items as $item) {
                $exists = Question::where('subject_id', $subject->id)
                    ->where('content', $item['content'])
                    ->exists();

                if ($exists) continue;

                $q = Question::create([
                    'subject_id' => $subject->id,
                    'type' => $item['type'],
                    'content' => $item['content'],
                    'explanation' => $item['explanation'],
                    'difficulty' => $item['difficulty'],
                    'points' => $item['points'],
                    'is_active' => true,
                    'created_by' => $adminId,
                ]);

                foreach ($item['options'] as $idx => $opt) {
                    QuestionOption::create([
                        'question_id' => $q->id,
                        'label' => $opt[0],
                        'content' => $opt[1],
                        'is_correct' => $opt[2],
                        'order' => $idx,
                    ]);
                }
                $createdCount++;
            }
        }

        // 2. PAKET TRYOUT DUMMY (3 Paket)
        $packagesConfig = [
            [
                'title' => 'Tryout Akbar UTBK-SNBT Vol. 1',
                'description' => 'Simulasi lengkap UTBK-SNBT mencakup seluruh subtest TPS dan Literasi sesuai standar seleksi nasional.',
                'type' => 'free',
                'price' => 0,
                'passing_score' => 550,
                'subtest_codes' => ['PU', 'PPU', 'PBM', 'PK', 'LBI', 'LBE', 'PM'],
                'duration_per_subtest' => 20,
            ],
            [
                'title' => 'Tryout Intensif TPS & Penalaran',
                'description' => 'Paket latihan terfokus untuk mengasah Tes Potensi Skolastik (PU, PPU, PBM, PK).',
                'type' => 'free',
                'price' => 0,
                'passing_score' => 500,
                'subtest_codes' => ['PU', 'PPU', 'PBM', 'PK'],
                'duration_per_subtest' => 25,
            ],
            [
                'title' => 'Simulasi Literasi & Penalaran Matematika',
                'description' => 'Paket khusus pendalaman Literasi Bahasa Indonesia, Bahasa Inggris, dan Penalaran Matematika.',
                'type' => 'premium',
                'price' => 25000,
                'passing_score' => 600,
                'subtest_codes' => ['LBI', 'LBE', 'PM'],
                'duration_per_subtest' => 30,
            ],
        ];

        $packages = [];
        foreach ($packagesConfig as $pkgCfg) {
            $package = ExamPackage::firstOrCreate(
                ['title' => $pkgCfg['title']],
                [
                    'slug' => Str::slug($pkgCfg['title']) . '-' . Str::random(5),
                    'description' => $pkgCfg['description'],
                    'type' => $pkgCfg['type'],
                    'price' => $pkgCfg['price'],
                    'passing_score' => $pkgCfg['passing_score'],
                    'max_attempts' => 3,
                    'shuffle_questions' => true,
                    'shuffle_options' => false,
                    'show_result' => true,
                    'show_explanation' => true,
                    'is_active' => true,
                    'created_by' => $adminId,
                ]
            );

            if ($package->subtests()->count() === 0) {
                foreach ($pkgCfg['subtest_codes'] as $order => $code) {
                    $subj = $subjects->get($code);
                    if (!$subj) continue;

                    $subjQuestions = Question::where('subject_id', $subj->id)
                        ->where('is_active', true)
                        ->take(5)
                        ->get();

                    $subtest = ExamSubtest::create([
                        'exam_package_id' => $package->id,
                        'subject_id' => $subj->id,
                        'title' => $subj->name,
                        'duration_minutes' => $pkgCfg['duration_per_subtest'],
                        'total_questions' => $subjQuestions->count(),
                        'order' => $order,
                        'instructions' => 'Kerjakan soal ' . $subj->name . ' dengan teliti sebelum waktu berakhir.',
                    ]);

                    foreach ($subjQuestions as $qIdx => $q) {
                        $subtest->questions()->attach($q->id, ['order' => $qIdx]);
                    }
                }
            }

            $packages[] = $package;
        }

        // 3. SESI UJIAN DUMMY (3 Sesi: 2 Aktif, 1 Terjadwal)
        $sessionsConfig = [
            [
                'exam_package_id' => $packages[0]->id,
                'title' => 'Sesi 1 — Tryout Akbar UTBK-SNBT (Gelombang Aktif)',
                'token' => 'SNBT01',
                'start_time' => now()->subHours(2),
                'end_time' => now()->addDays(7),
                'status' => 'active',
                'is_active' => true,
                'max_participants' => 200,
            ],
            [
                'exam_package_id' => $packages[1]->id,
                'title' => 'Sesi 2 — Latihan Intensif TPS Mandiri',
                'token' => 'TPS002',
                'start_time' => now()->subDay(),
                'end_time' => now()->addDays(14),
                'status' => 'active',
                'is_active' => true,
                'max_participants' => 150,
            ],
            [
                'exam_package_id' => $packages[2]->id,
                'title' => 'Sesi 3 — Simulasi Literasi Akhir Pekan',
                'token' => 'LIT003',
                'start_time' => now()->addDays(2),
                'end_time' => now()->addDays(9),
                'status' => 'scheduled',
                'is_active' => true,
                'max_participants' => 100,
            ],
        ];

        foreach ($sessionsConfig as $sessCfg) {
            ExamSession::firstOrCreate(
                ['title' => $sessCfg['title']],
                array_merge($sessCfg, ['created_by' => $adminId])
            );
        }

        $this->command->info("DummyDataSeeder selesai: +{$createdCount} soal baru, " . ExamPackage::count() . " paket tryout, " . ExamSession::count() . " sesi ujian.");
    }
}
