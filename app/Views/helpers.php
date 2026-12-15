<?php
// app/Views/helpers.php
// Kumpulan helper kecil buat dipakai di SEMUA View.
// Di-require sekali secara otomatis oleh Response::view(), jadi View manapun
// nggak perlu require manual dan nggak akan saling tabrakan deklarasi fungsi.

if (!function_exists('e')) {
    // Escape output ke HTML, dipakai buat semua data dinamis yang ditampilkan di View
    function e(mixed $teks): string
    {
        return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('tgl_indo')) {
    // Ubah format tanggal dari database (YYYY-MM-DD) jadi format Indonesia singkat (D Mon YYYY)
    function tgl_indo(string $tgl): string
    {
        $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        [$y, $m, $d] = explode('-', $tgl);
        return (int) $d . ' ' . $bulan[(int) $m] . ' ' . $y;
    }
}

if (!function_exists('pagination_pages')) {
    // Hasilin daftar nomor halaman buat ditampilin, dengan "..." di bagian yang dilompatin.
    // Selalu nampilin halaman pertama, halaman terakhir, dan beberapa di sekitar halaman aktif.
    function pagination_pages(int $current, int $total): array
    {
        if ($total <= 1) {
            return [1];
        }

        $delta = 1;
        $range = [];

        for ($i = 1; $i <= $total; $i++) {
            if ($i === 1 || $i === $total || ($i >= $current - $delta && $i <= $current + $delta)) {
                $range[] = $i;
            }
        }

        $result = [];
        $prev = null;
        foreach ($range as $page) {
            if ($prev !== null && $page - $prev > 1) {
                $result[] = '...';
            }
            $result[] = $page;
            $prev = $page;
        }

        return $result;
    }
}

if (!function_exists('label_role')) {
    // Ubah role dari format database (kesiswaan/guru/kepala_sekolah) jadi label yang enak dibaca
    function label_role(string $role): string
    {
        return match ($role) {
            'kesiswaan'      => 'Kesiswaan',
            'guru'           => 'Guru',
            'kepala_sekolah' => 'Kepala Sekolah',
            default          => $role,
        };
    }
}

if (!function_exists('tgl_panjang')) {
    // Ubah format tanggal dari database (YYYY-MM-DD) jadi format Indonesia panjang (D Bulan YYYY)
    // Dipakai di halaman yang butuh tanggal lengkap (misalnya detail siswa)
    function tgl_panjang(string $tgl): string
    {
        $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        [$y, $m, $d] = explode('-', $tgl);
        return (int) $d . ' ' . $bulan[(int) $m] . ' ' . $y;
    }
}

if (!function_exists('label_status_penebusan')) {
    // Samakan istilah status di database ('pending') dengan istilah yang dipakai di View ('menunggu')
    function label_status_penebusan(string $status): string
    {
        return $status === 'pending' ? 'menunggu' : $status;
    }
}

if (!function_exists('format_tanggal_kejadian')) {
    // Gabungin daftar tanggal jadi teks kayak "15, 27 Agustus, 10 September"
    function format_tanggal_kejadian(array $tanggalList): string
    {
        $bulanNama = ['', 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        sort($tanggalList);

        $groups = [];
        foreach ($tanggalList as $tgl) {
            [$y, $m, $d] = explode('-', $tgl);
            $groups[$y . '-' . $m][] = (int) $d;
        }

        $parts = [];
        foreach ($groups as $key => $hariList) {
            [$y, $m] = explode('-', $key);
            $parts[] = implode(', ', $hariList) . ' ' . $bulanNama[(int) $m] . ' ' . $y;
        }

        return implode(', ', $parts);
    }
}

if (!function_exists('format_poin')) {
    // Format angka poin biar enak dibaca: "20.00" -> "20", "15.50" -> "15.5", "15.25" tetap "15.25"
    function format_poin(int|float|string $poin): string
    {
        $formatted = rtrim(rtrim(number_format((float) $poin, 2, '.', ''), '0'), '.');
        return $formatted === '' ? '0' : $formatted;
    }
}

if (!function_exists('asset')) {
    // Tambahkan ?v=waktu-ubah-file, supaya file yang baru diubah langsung diambil browser
    function asset(string $path): string
    {
        $file = __DIR__ . '/../../public' . $path;
        return is_file($file) ? $path . '?v=' . filemtime($file) : $path;
    }
}