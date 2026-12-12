-- Migrasi SIMORIN: Memisahkan status pembayaran (status) dan status pengiriman (status_kirim + tgl_kirim)
-- Jalankan script ini pada database `orinamia` jika sebelumnya sudah mengimpor orinamia.sql versi lama.

ALTER TABLE `penjualan`
  ADD COLUMN `status_kirim` ENUM('BELUM_KIRIM','TERKIRIM') NOT NULL DEFAULT 'BELUM_KIRIM' AFTER `status`,
  ADD COLUMN `tgl_kirim` DATE NULL DEFAULT NULL AFTER `status_kirim`;

UPDATE `penjualan`
SET `status_kirim` = 'TERKIRIM',
    `tgl_kirim` = COALESCE(`tgl_kirim`, `tgl_jual`)
WHERE `status` = 'TERKIRIM';

UPDATE `penjualan`
SET `status` = CASE
    WHEN `balance_due` <= 0 AND `total` > 0 THEN 'LUNAS'
    WHEN `paid` > 0 THEN 'DP_LUNAS'
    ELSE 'BELUM_BAYAR'
END
WHERE `status` = 'TERKIRIM';

ALTER TABLE `penjualan`
  MODIFY COLUMN `status` ENUM('BELUM_BAYAR','DP_LUNAS','LUNAS') NOT NULL DEFAULT 'BELUM_BAYAR';
