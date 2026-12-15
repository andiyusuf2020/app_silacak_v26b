<?= $this->extend('template/layout') ?>
<?= $this->section('content') ?>

<?php

use App\Models\DataApbdModel\RealApbdModel;

$this->realapbd = new RealApbdModel();
$dataopd = $dataopd ?? [];
$capaianBySubKegiatan = [];
$rasioKeseluruhan = [];

if ($dataopd !== []) {
    $sample = $dataopd[0];
    $detailRasio = $this->realapbd
        ->select('KODE_SUB_GIAT')
        ->select('(TOTAL_REALISASI / TOTAL_ANGGARAN) as isi', false)
        ->where('TAHUN', $sample['TAHUN'])
        ->where('BULAN', $sample['BULAN'])
        ->where('NAMA_UNIT_SKPD', $sample['NAMA_UNIT_SKPD'])
        ->where('CREATE_AT', $sample['CREATE_AT'])
        ->where('(format((TOTAL_REALISASI / TOTAL_ANGGARAN),2)) >', 0.01)
        ->where('TOTAL_REALISASI<>', 0)
        ->get()
        ->getResultArray();

    $rasioPerSubKegiatan = [];
    foreach ($detailRasio as $row) {
        $kodeSubKegiatan = (string) $row['KODE_SUB_GIAT'];
        $rasio = (float) $row['isi'];
        $rasioPerSubKegiatan[$kodeSubKegiatan][] = $rasio;
        $rasioKeseluruhan[] = $rasio;
    }

    foreach ($rasioPerSubKegiatan as $kodeSubKegiatan => $rasioList) {
        $jumlahRasio = count($rasioList);
        $capaianProduk = array_product(array_map(static fn ($rasio) => 1 + $rasio, $rasioList));
        $realisasiProduk = array_product($rasioList);
        $capaianBySubKegiatan[$kodeSubKegiatan] = [
            'capaian' => (pow($capaianProduk, 1 / $jumlahRasio) - 1) * 100,
            'realisasi' => pow($realisasiProduk, 1 / $jumlahRasio) * 100,
        ];
    }

    $croopdTotal = $rasioKeseluruhan === []
        ? 0
        : pow(array_product($rasioKeseluruhan), 1 / count($rasioKeseluruhan)) * 100;
} else {
    $croopdTotal = 0;
}

?>
<!--begin::Container-->
<div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
        <div class="card mb-4">
            <div class="card-header">
                <a class="btn btn-outline-primary mb-2" href="<?= hash_url('adminprov/apbdopd/', [
                                'hal' => 'cetakrekap',
                                'action' => 'opd',
                                'kdSU' => $nama_opd,
                                // 'kdU' => $value['kd_urusan']
                            ]);
                            ?>" target="_blank" rel="noopener">
                    Cetak LRFK <?= esc($nama_opd) ?>
                </a>
                <h2 class="h5 mt-2">Realisasi Anggaran per Sub Kegiatan: <?= esc($nama_opd) ?></h2>
                <button onclick="history.back()" class="btn btn-secondary">Kembali</button>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0" style="max-height: 65vh;">
                <table class="table table-head-fixed table-success table-striped text-wrap">
                    <thead>
                        <tr class="align-middle">
                            <th style="width: 10px">#</th>
                            <th style="width: 15px">Tahun</th>
                            <th>Kode Subkegiatan/Nama Sub Kegiatan</th>
                            <th>Pagu Anggaran<br>Rp.</th>
                            <th>Realisasi Anggaran (SIPD)<br>Rp.
                                <a href="#" data-bs-toggle="tooltip"
                                    data-bs-title="Data ini berdasarkan data Realisasi dari SIPD Penatausahan">
                                    <i class=" bi bi-emoji-sunglasses"></i></a>
                            </th>
                            <th>Realisasi Rill(SPJ)<br>Rp.
                                <a href="#" data-bs-toggle="tooltip"
                                    data-bs-title="Data ini berdasarkan data Realisasi Rill dari SPJ yang diinput oleh OPD">
                                    <i class=" bi bi-emoji-sunglasses"></i></a>
                            </th>
                            <th>Capaian Realisasi Anggaran <br>%</th>
                            <th>Capaian Realisasi Rill Anggaran<br>%</th>
                            <th>Capaian Kinerja belanja(output/fisik)</th>
                            <th>Progress</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dataopd as $key => $value) { ?>
                            <tr>
                                <td><?= esc($key + 1) ?> </td>
                                <td><?= esc($value['TAHUN']) ?></td>
                                <td>
                                    <?= esc($value['KODE_SUB_GIAT']) ?><br>
                                    <?= esc($value['NAMA_SUB_GIAT']) ?>
                                </td>
                                <td style="text-align: right;">
                                    <?= number_format(esc($value['anggaran']), 0, ',', '.') ?>
                                </td>
                                <td style="text-align: right;">
                                    <?= number_format(esc($value['realisasi']), 0, ',', '.') ?>
                                </td>
                                <td style="text-align: right;">
                                    <?= number_format(esc($value['realisasi_spj']), 0, ',', '.') ?>
                                </td>
                                <td>
                                    <?php
                                    if ($value['anggaran'] == 0) {
                                        $capaian = '0';
                                    } else {
                                        $capaian = ($value['realisasi'] / $value['anggaran']) * 100;
                                    } ?>
                                    <?= esc(number_format($capaian, 2, '.', ',')) ?>
                                </td>
                                <td>
                                    <?php
                                    if ($value['anggaran'] == 0) {
                                        $capaian_spj = '0';
                                    } else {
                                        $capaian_spj = ($value['realisasi_spj'] / $value['anggaran']) * 100;
                                    } ?>
                                    <?= esc(number_format($capaian_spj, 2, '.', ',')) ?>
                                </td>
                                <td>
                                    <?php
                                    $metrikKinerja = $capaianBySubKegiatan[(string) $value['KODE_SUB_GIAT']] ?? null;
                                    $dtA = $metrikKinerja['capaian'] ?? 0;
                                    if ($dtA < 50) { ?>
                                        <span class="badge text-bg-danger"><?= esc(number_format($dtA, 2)) ?>%</span>
                                    <?php } elseif ($dtA < 75) { ?>
                                        <span class="badge text-bg-warning"><?= esc(number_format($dtA, 2)) ?>%</span>
                                    <?php } elseif ($dtA < 90) { ?>
                                        <span class="badge text-bg-primary"><?= esc(number_format($dtA, 2)) ?>%</span>
                                    <?php } else { ?>
                                        <span class="badge text-bg-success"><?= esc(number_format($dtA, 2)) ?>%</span>
                                    <?php }

                                    $croopd = $metrikKinerja['realisasi'] ?? null;
                                    if ($croopd !== null) {
                                        if ($croopd < 50) { ?>
                                            <span class="badge text-bg-danger"><?= esc(number_format($croopd, 2)) ?>%</span>
                                        <?php } elseif ($croopd < 75) { ?>
                                            <span class="badge text-bg-warning"><?= esc(number_format($croopd, 2)) ?>%</span>
                                        <?php } elseif ($croopd < 90) { ?>
                                            <span class="badge text-bg-primary"><?= esc(number_format($croopd, 2)) ?>%</span>
                                        <?php } else { ?>
                                            <span class="badge text-bg-success"><?= esc(number_format($croopd, 2)) ?>%</span>
                                    <?php }
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php
                                    if ($capaian < 50) { ?>
                                        <div class="progress progress-xs">
                                            <div class="progress-bar text-bg-danger" style="width: <?= esc(number_format($capaian, 2)) ?>%"></div>
                                        </div>
                                    <?php
                                    } elseif ($capaian >= 50 && $capaian < 75) { ?>
                                        <div class="progress progress-xs">
                                            <div class="progress-bar text-bg-warning" style="width: <?= esc(number_format($capaian, 2)) ?>%"></div>
                                        </div>
                                    <?php
                                    } elseif ($capaian >= 75 && $capaian < 90) { ?>
                                        <div class="progress progress-xs progress-striped active">
                                            <div class="progress-bar text-bg-primary" style="width: <?= esc(number_format($capaian, 2)) ?>%"></div>
                                        </div>
                                    <?php
                                    } else { ?>
                                        <div class="progress progress-xs progress-striped active">
                                            <div class="progress-bar text-bg-success" style="width: <?= esc(number_format($capaian, 2))  ?>%"></div>
                                        </div>
                                    <?php } ?><br>
                                    <a href="<?= hash_url('adminprov/apbdopd/', [
                                                    'hal' => 'detail',
                                                    'action' => 'detailopd',
                                                    'kdSU' => $nama_opd,
                                                    'kdSK' => $value['KODE_SUB_GIAT'],
                                                    'tgldataopd' => $value['CREATE_AT'],
                                                    // 'kdU' => $value['kd_urusan']
                                                ]);
                                                ?>">
                                        <button type="button" class="btn btn-outline-primary mb-2">Detail</button>
                                    </a>
                                </td>

                            </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th style="width: 10px" colspan="3">JUMLAH</th>
                            <th style="text-align: right;">
                                <?php
                                $jumlahAnggaran = array_sum(array_column($dataopd, 'anggaran'));
                                echo esc(number_format($jumlahAnggaran, 0, ',', '.'));
                                ?>
                            </th>
                            <th style="text-align: right;">
                                <?php
                                $jumlahRealisasi = array_sum(array_column($dataopd, 'realisasi'));
                                echo esc(number_format($jumlahRealisasi, 0, ',', '.'));
                                ?>
                            </th>
                            <th style="text-align: right;">
                                <?php
                                $jumlahRealisasiSpj = array_sum(array_column($dataopd, 'realisasi_spj'));
                                echo esc(number_format($jumlahRealisasiSpj, 0, ',', '.'));
                                ?>
                            </th>
                            <th>
                                <?php
                                $capaianTotal = $jumlahAnggaran > 0 ? ($jumlahRealisasi / $jumlahAnggaran) * 100 : 0;
                                echo esc(number_format($capaianTotal, 2)) . '%';
                                ?>
                            </th>
                            <th>
                                <?php
                                $capaianTotalSpj = $jumlahAnggaran > 0 ? ($jumlahRealisasiSpj / $jumlahAnggaran) * 100 : 0;
                                echo esc(number_format($capaianTotalSpj, 3)) . '%';
                                ?>
                            </th>

                            <th>
                                <?php
                                if ($rasioKeseluruhan !== []) {
                                    if ($croopdTotal < 50) { ?>
                                        <span class="badge text-bg-danger"><?= esc(number_format($croopdTotal, 2)) ?>%</span>
                                    <?php } elseif ($croopdTotal < 75) { ?>
                                        <span class="badge text-bg-warning"><?= esc(number_format($croopdTotal, 2)) ?>%</span>
                                    <?php } elseif ($croopdTotal < 90) { ?>
                                        <span class="badge text-bg-primary"><?= esc(number_format($croopdTotal, 2)) ?>%</span>
                                    <?php } else { ?>
                                        <span class="badge text-bg-success"><?= esc(number_format($croopdTotal, 2)) ?>%</span>
                                <?php }
                                }
                                ?>
                            </th>
                            <th>
                                <?php
                                if ($capaianTotal < 50) { ?>
                                    <div class="progress progress-xs">
                                        <div class="progress-bar text-bg-danger" style="width: <?= esc(number_format($capaianTotal, 2)) ?>%"></div>
                                    </div>
                                <?php
                                } elseif ($capaianTotal >= 50 && $capaianTotal < 75) { ?>
                                    <div class="progress progress-xs">
                                        <div class="progress-bar text-bg-warning" style="width: <?= esc(number_format($capaianTotal, 2)) ?>%"></div>
                                    </div>
                                <?php
                                } elseif ($capaianTotal >= 75 && $capaianTotal < 90) { ?>
                                    <div class="progress progress-xs progress-striped active">
                                        <div class="progress-bar text-bg-primary" style="width: <?= esc(number_format($capaianTotal, 2)) ?>%"></div>
                                    </div>
                                <?php
                                } else { ?>
                                    <div class="progress progress-xs progress-striped active">
                                        <div class="progress-bar text-bg-success" style="width: <?= esc(number_format($capaianTotal, 2))  ?>%"></div>
                                    </div>
                                <?php } ?>
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <!-- /.card-body -->
            <div class="card-footer">
                <span class="text-muted">
                    <i class=" bi bi-info-circle-fill"></i>Data realisasi anggaran per-subkegiatan ini
                    berdasarkan https://sipd-ri.kemendagri.go.id TA <?= esc($tahun) ?>. per <?= esc($tglaktif) ?>. ** </span>
            </div>
        </div>
        <!-- /.card -->
    </div>
</div>
<!--end::Container-->

<?= $this->endSection() ?>