<?php
// format nama hari indonesia
function nama_hari_indo($tanggal) {
	$dt = DateTime::createFromFormat('Y-m-d', trim((string)$tanggal));
	if (!$dt) {
		return '';
	}
	$hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
	return $hari[(int)$dt->format('w')] ?? '';
}

// format tanggal indonesia
function tanggal_indo($tanggal){
	$bulan = array (
		1 =>'Januari',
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
	$explode = explode('-', trim((string)$tanggal));
	if (count($explode) !== 3) {
		return (string)$tanggal;
	}
	$idx = (int)$explode[1];
	if (!isset($bulan[$idx])) {
		return (string)$tanggal;
	}
	return $explode[2] . ' ' . $bulan[$idx] . ' ' . $explode[0];
}

// format nama bulan indonesia
function nama_bulan_indo($tanggal){
	$bulan = array (
		1 =>'Januari',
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
	$explode = explode('-', trim((string)$tanggal));
	$idx = (int)($explode[0] ?? 0);
	return $bulan[$idx] ?? '';
}
