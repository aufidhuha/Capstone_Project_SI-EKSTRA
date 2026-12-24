    <div class="pilih-area">
        <?php if (!$dataK) { ?>
            <div class="pilih-kosong">
                <i class="bi bi-search"></i>
                <strong><?= $qK !== '' ? 'Kelas tidak ditemukan' : 'Belum ada kelas'; ?></strong>
                <span><?= $qK !== '' ? 'Coba kata kunci lain.' : 'Minta Admin menambahkan kelas lebih dulu.'; ?></span>
            </div>
        <?php } ?>
        <?php foreach ($dataK as $k) {
            $dipilihK = ((string) $k['id_kelas'] === $pilihK); ?>
            <button type="button" class="pilih-item<?= $dipilihK ? ' dipilih' : ''; ?>"
                data-id="<?= esc($k['id_kelas']); ?>" data-nama="<?= esc($k['nama_kelas']); ?>">
                <span class="adm-kode"><?= esc($k['id_kelas']); ?></span>
                <span class="pilih-nama"><?= esc($k['nama_kelas']); ?></span>
                <i class="bi <?= $dipilihK ? 'bi-check-circle-fill' : 'bi-circle'; ?>"></i>
            </button>
        <?php } ?>
    </div>
    <div class="pilih-foot">
        <div class="pilih-info">
            <?= $totalK > 0 ? 'Menampilkan <b>' . ($mulaiK + 1) . '&ndash;' . ($mulaiK + count($dataK)) . '</b> dari <b>' . $totalK . '</b> kelas' : 'Tidak ada data'; ?>
        </div>
        <?php if ($totalK > 0) {
            renderPagination($halK, $totalHalK, null, 'kelas-page', 'm-0');
        } ?>
    </div>
