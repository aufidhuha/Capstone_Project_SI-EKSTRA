    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-primary">
                <tr>
                    <th>No. Identitas</th>
                    <th>Nama Pembina</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$barisPembina) { ?>
                    <tr>
                        <td colspan="3" class="adm-empty">
                            <i class="bi bi-inbox"></i>
                            <?= $cariPembina !== '' ? 'Tidak ada pembina yang cocok dengan “' . esc($cariPembina) . '”.' : 'Belum ada data pembina.'; ?>
                        </td>
                    </tr>
                <?php } ?>
                <?php foreach ($barisPembina as $d) { ?>
                    <tr class="pilih-baris">
                        <td><span class="adm-kode"><?= esc($d['nip']); ?></span></td>
                        <td><?= esc($d['nama_pembina']); ?></td>
                        <td class="text-end">
                            <button type="button" class="btn btn-primary btn-sm pilih-pembina" data-id="<?= esc($d['nip']); ?>"
                                data-nama="<?= esc($d['nama_pembina']); ?>"><i class="bi bi-check2"></i> Pilih</button>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <?php if ($totalHalamanPembinaAjax > 1) { ?>
        <div class="mt-3">
            <?php renderPagination($halamanPembina, $totalHalamanPembinaAjax, null, 'pembina-page', 'm-0'); ?>
        </div>
    <?php } ?>
