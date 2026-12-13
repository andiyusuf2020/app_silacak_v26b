<?= $this->extend('template/layout') ?>
<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <div class="card-header bg-warning py-3">
                        Periode Aktif data, Bulan: <?= $bulan ?> per-tanggal: <?= date('d-m-Y', strtotime($tglapbdaktif['tanggal'])) ?>
                    </div>

                    <h3 class="card-title">PILIH PERIODE DATA REALISASI APBD </h3>
                    <?php if (session()->getFlashdata('message')): ?>
                        <div class="alert alert-primary" role="alert">
                            <ul>
                                <p><?= session()->getFlashdata('message') ?></p>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th style="width: 10px">#</th>
                                    <th>TAHUN</th>
                                    <th>BULAN</th>
                                    <th>TANGGALDATA</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tglapbd as $key => $tgl) : ?>
                                    <tr>
                                        <td><?= $key + 1 ?></td>
                                        <td><?= $tahun ?? null;  ?></td>
                                        <td>
                                            <?= $tgl['BULAN'] ?? null; ?>
                                        </td>
                                        <td>
                                            <?= $tgl['CREATE_AT'] ?? null; ?>
                                        </td>
                                        <td>
                                            <!-- <input type="checkbox" class="form-check-input" id="exampleCheck1" checked />
                                        <label class="form-check-label" for="exampleCheck1"> -->
                                            <a href="<?= hash_url(' ' . $wilayah . '/' . $groupuser, [
                                                            'tgldata' => $tgl['CREATE_AT'],
                                                        ]);
                                                        ?>">
                                                <button type="button" class="btn btn-outline-primary mb-2">Pilih</button>
                                            </a> </label>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- /.card -->
    <?= $this->endSection() ?>