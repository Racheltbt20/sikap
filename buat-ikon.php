<?php
// php buat-ikon.php  (jalankan sekali dari folder proyek)

// Membaca logo asli
$logo = imagecreatefrompng(__DIR__ . '/public/assets/img/logo.png');

imagealphablending($logo, true);

$lw = imagesx($logo);
$lh = imagesy($logo);

$tujuan = __DIR__ . '/public/assets/img/icons/';

function buatIkon($logo, $lw, $lh, $maskable, $ukuran)
{
    $S = 1024;

    $k = imagecreatetruecolor($S, $S);
    imagealphablending($k, false);
    imagesavealpha($k, true);

    imagefill(
        $k, 0, 0,
        imagecolorallocatealpha($k, 0, 0, 0, 127)
    );

    if ($maskable) {
        // Maroon polos, sama dengan background_color di manifest
        imagefilledrectangle($k, 0, 0, $S, $S, imagecolorallocate($k, 138, 38, 38));

        $d = (int) ($S * 0.60);
    } else {
        $d = (int) ($S * 0.96);
    }

    imagealphablending($k, true);

    imagefilledellipse(
        $k, 512, 512, $d, $d,
        imagecolorallocate($k, 255, 255, 255)
    );

    $kotak = $d * 0.68;
    $skala = min($kotak / $lw, $kotak / $lh);

    $nw = (int) ($lw * $skala);
    $nh = (int) ($lh * $skala);

    imagecopyresampled(
        $k, $logo,
        (int) (($S - $nw) / 2),
        (int) (($S - $nh) / 2),
        0, 0, $nw, $nh,
        $lw, $lh
    );

    $kecil = imagecreatetruecolor($ukuran, $ukuran);

    imagealphablending($kecil, false);
    imagesavealpha($kecil, true);

    imagefill(
        $kecil, 0, 0,
        imagecolorallocatealpha($kecil, 0, 0, 0, 127)
    );

    imagecopyresampled(
        $kecil, $k,
        0, 0, 0, 0,
        $ukuran, $ukuran,
        $S, $S
    );

    imagedestroy($k);

    return $kecil;
}

// Membuat tiga ikon
imagepng(
    buatIkon($logo, $lw, $lh, false, 192),
    $tujuan . 'icon-192.png'
);

imagepng(
    buatIkon($logo, $lw, $lh, false, 512),
    $tujuan . 'icon-512.png'
);

imagepng(
    buatIkon($logo, $lw, $lh, true, 512),
    $tujuan . 'icon-maskable-512.png'
);

imagedestroy($logo);

echo "Selesai! 3 ikon berhasil dibuat.\n";