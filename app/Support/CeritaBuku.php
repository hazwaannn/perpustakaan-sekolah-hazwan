<?php

namespace App\Support;

class CeritaBuku
{
    /**
     * Cerita singkat/original untuk setiap kode buku. Bukan cuplikan dari buku asli.
     */
    public const DAFTAR = [
        'B001' => 'Di awal kelas X, Rani mengira fungsi hanya sekadar deretan rumus. Saat ia membantu ayahnya menghitung harga kayu untuk lemari, angka-angka itu berubah menjadi cerita tentang pola, hubungan, dan keputusan sehari-hari.',
        'B002' => 'Melalui persamaan dan pertidaksamaan, kelas XI diajak membaca dunia seperti membaca peta. Setiap langkah penyelesaian mengajarkan kesabaran: bahwa jawaban yang benar lahir dari jejak yang rapi.',
        'B003' => 'Menjelajah limit, turunan, dan integral, kelas XII menemui matematika sebagai bahasa gerak. Dari laju mobil di jalan Garuda hingga luas taman sekolah, semua bisa diterjemahkan dalam simbol.',
        'B004' => 'Buku sakti ini mengumpulkan trik dan konsep yang sering membuat siswa terpaku. Setiap halaman mengajak pembaca membongkar soal, mengenali pola, lalu percaya pada kemampuan sendiri.',
        'B005' => 'Kimia bukan sekadar tabel periodik. Di laboratorium kecil, Nur menemukan bahwa setiap reaksi menyimpan kisah tentang perubahan, energi, dan keseimbangan yang diam-diam mengatur dunia.',
        'B006' => 'Fisika kelas X membuka pintu dari benda yang jatuh hingga listrik yang menyala. Soal demi soal menjadi latihan melihat hukum alam yang bekerja di balik kegiatan sehari-hari.',
        'B007' => 'Dari sel sampai ekosistem, biologi mengajak siswa mengenali jejak kehidupan. Setiap gambar dan pertanyaan mengingatkan bahwa tubuh dan lingkungan adalah satu cerita besar yang saling terhubung.',
        'B008' => 'Bahasa Indonesia mengajarkan cara berpikir lewat kata. Raka belajar bahwa kalimat yang rapi mampu menyelamatkan ide, menyampaikan perasaan, dan menjaga ingatan tetap hidup.',
        'B009' => 'Setiap kosakata baru membuka pintu untuk bercerita tentang diri dan dunia. Di kelas XI, siswa berlatih berani salah agar suatu hari berani bicara dengan percaya diri.',
        'B010' => 'Sejarah kelas X mengajak pembaca mundur sejenak untuk memahami jejak bangsa. Dari kerajaan sampai pergerakan, setiap tanggal menyimpan pilihan manusia yang membentuk hari ini.',
        'B011' => 'Ringkasan ini menjadi peta bagi siswa kelas XII yang ingin mengulang materi dengan cepat. Rumus, contoh, dan strategi disusun ulang supaya mudah diingat tanpa kehilangan makna.',
        'B012' => 'Produk kreatif dan kewirausahaan mengubah ide kecil menjadi sesuatu yang berguna. Siswa belajar menghitung modal, membaca pasar, dan membanggakan karya yang lahir dari tangan sendiri.',
        'B013' => 'Di pantai Belitung, sepuluh anak berjuang menyelamatkan sekolah kecil mereka. Laskar Pelangi bercerita tentang mimpi yang tetap tumbuh meski ruang kelasnya bocor dan guru harus berjuang setiap hari.',
        'B014' => 'Lima pemuda bertemu di pesantren dan menamai persahabatan mereka Negeri 5 Menara. Dari kecamatan kecil mereka belajar bahwa cita jauh memerlukan disiplin, doa, dan keberanian untuk pergi.',
        'B015' => 'Bumi Manusia mengikuti langkah Minke, seorang pemuda yang belajar menulis dan melihat ketidakadilan. Kisah ini menyatukan cinta, pendidikan, dan keberanian untuk mempertanyakan dunia yang diwariskan.',
        'B016' => 'Atomic Habits mengajarkan bahwa perubahan besar jarang datang sekali jalan. Satu kebiasaan kecil yang diulang setiap hari perlahan membentuk identitas, bukan sekadar target.',
        'B017' => 'Hujan membawa kisah perjalanan yang penuh teka-teki dan pengorbanan. Di balik setiap pilihan, ada orang yang rela menanggung diam agar orang lain bisa melangkah.',
        'B018' => 'Rindu bercerita tentang jarak yang tidak selalu bisa diukur dengan kilometer. Ia mengajak pembaca pulang ke tempat yang tersimpan rapi dalam ingatan, meski orang yang dicari sudah berubah.',
        'B019' => 'Laut Bercerita menyimpan suara-suara yang hilang. Lewat surat dan kenangan, kisah ini mengingatkan bahwa kebenaran punya cara untuk kembali ke permukaan, pelan-pelan, seperti ombak.',
        'B020' => 'Pak Jakob membuktikan bahwa peduli bisa dimulai dari hal sederhana. Cerita ini mengajak guru dan siswa melihat potensi kecil yang sering terlewat di antara bangku sekolah.',
        'B021' => 'Katjang Tjina bukan sekadar catatan kuliner. Ia menjadi jejak perjalanan orang, rempah, dan teknik memasak yang menyatu dalam hidangan Nusantara yang akrab di meja keluarga.',
        'B022' => "Al-Qur'an dan terjemahannya menemani pembaca memahami makna setiap ayat dengan lebih dekat. Melalui bahasa yang sederhana, kitab ini menjadi pegangan untuk merenung dan mengamalkan nilainya.",
        'B023' => 'Perjuangan kemerdekaan dirangkum sebagai rentang langkah dari penjajahan hingga pengakuan dunia. Pancasila hadir bukan sebagai hafalan, melainkan janji bersama untuk menjaga kebhinekaan.',
        'B024' => 'Kamus ini menemani siswa memilih kata yang tepat. Setiap entri membuka kemungkinan kalimat yang lebih jelas, sehingga gagasan bisa sampai dengan utuh.',
    ];

    public static function untuk(string $kodeBuku): ?string
    {
        return self::DAFTAR[$kodeBuku] ?? null;
    }
}
