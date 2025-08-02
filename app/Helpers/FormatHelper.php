<?php

if (!function_exists('tanggal_indo')) {
    function tanggal_indo($tanggal, $cetak_hari = false)
    {
        $hari = array(
            1 => 'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu',
            'Minggu'
        );

        $bulan = array(
            1 => 'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        );

        $tanggal = date('Y-m-d', strtotime($tanggal));
        $pecahkan = explode('-', $tanggal);

        $tgl = (int) $pecahkan[2];
        $bln = (int) $pecahkan[1];
        $thn = $pecahkan[0];

        $format = $tgl . ' ' . $bulan[$bln] . ' ' . $thn;

        if ($cetak_hari) {
            $urutan_hari = date('N', strtotime($tanggal));
            return $hari[$urutan_hari] . ', ' . $format;
        }

        return $format;
    }
}
