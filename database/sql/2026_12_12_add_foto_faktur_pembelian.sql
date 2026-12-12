-- Revisi #9: upload bukti faktur pada modul Pembelian.
-- Jalankan SEKALI pada database yang sudah ada (orinamia):
--   mysql -u root -p orinamia < database/sql/2026_12_12_add_foto_faktur_pembelian.sql
ALTER TABLE `pembelian`
  ADD COLUMN `foto_faktur` VARCHAR(255) NULL DEFAULT NULL AFTER `no_faktur`;
