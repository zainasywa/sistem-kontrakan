<?php
// admin/back/get_penyewa.php

// 1. Proteksi & koneksi
require __DIR__ . '/../../conn/db.php';
require __DIR__ . '/../../auth/auth_admin.php';
require_once __DIR__ . '/../../includes/functions.php';

$sql = "
  SELECT
    u.id            AS user_id,
    u.nama,
    rs.nomor_kamar,
    rs.harga_bulanan,
    rs.tanggal_masuk,
    ps.tagihan      AS total_tagihan,
    ps.total_bayar,
    ps.denda,
    -- Hanya tagihan minus bayar:
    (ps.tagihan - ps.total_bayar) AS sisa_tagihan,
    ps.status,
    ps.tanggal_jatuh_tempo
  FROM users u
  LEFT JOIN riwayat_sewa rs
    ON u.id = rs.user_id
  LEFT JOIN (
    SELECT *
    FROM periode_sewa
    WHERE (user_id, periode_ke) IN (
      SELECT user_id, MAX(periode_ke)
      FROM periode_sewa
      GROUP BY user_id
    )
  ) ps
    ON u.id = ps.user_id
  WHERE u.role != 'admin'
  ORDER BY
    ps.tanggal_jatuh_tempo IS NULL,
    ps.tanggal_jatuh_tempo ASC
";

$result = mysqli_query($conn, $sql);
if (!$result) {
    die('Query error: ' . mysqli_error($conn));
}

// 3. Ambil ke array
$penyewa = [];
while ($row = mysqli_fetch_assoc($result)) {
    // pastikan sisa tidak negatif
    $row['sisa_tagihan'] = max(0, $row['sisa_tagihan']);
    $penyewa[] = $row;
}

// Bebaskan resource
mysqli_free_result($result);