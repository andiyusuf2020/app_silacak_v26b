<?= $this->extend('template/layout') ?>
<?= $this->section('content') ?>


<!-- Horizontal Form -->
<div class="card card-info">
    <div class="card-header">
        <h3 class="card-title">Horizontal Form</h3>
    </div>
    <?= form_open_multipart('' . $wilayah . '/' . $groupuser . '/opdset', 'class="form-horizontal'); ?>
    <?= csrf_field(); ?>
    <div class="card-body">
        <div class="form-group row">
            <label class="col-sm-2 col-form-label">Perangkat Daerah</label>
            <div class="col-sm-10">
                <label class="col-sm-5 col-form-label"><?= $listuser['sub_unit'] ?></label>

            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-2 col-form-label">Email </label>
            <div class="col-sm-10">
                <label class="col-sm-5 col-form-label"><?= $listuser['email'] ?></label>
            </div>
        </div>
        <div class="form-group row">
            <label class="col-sm-2 col-form-label">Ubah Perangkat Daerah</label>
            <div class="col-sm-10">
                <?php
                $wilayah = session()->get('wilayah');
                if ($wilayah == null) {
                    return redirect()->to(base_url());
                    // return redirect()->to(base_url());
                }

                use App\Models\KabtanggamusModel\RealApbdModel as sipdtanggamus;
                use App\Models\KabtanggamusModel\TglApbdModel as  tglapbdtanggamus;

                use App\Models\KablampuraModel\RealApbdModel as sipdlampura;
                use App\Models\KablampuraModel\TglApbdModel as  tglapbdlampura;

                use App\Models\KablamselModel\RealApbdModel as sipdlamsel;
                use App\Models\KablamselModel\TglApbdModel as  tglapbdlamsel;

                use App\Models\KabtbbModel\RealApbdModel as sipdTbb;
                use App\Models\KabtbbModel\TglApbdModel as  tglapbdTbb;

                use App\Models\KabMesujiModel\RealApbdModel as sipdMesuji;
                use App\Models\KabMesujiModel\TglApbdModel as  tglapbdMesuji;

                use App\Models\KabWaykananModel\RealApbdModel as sipdwaykanan;
                use App\Models\KabWaykananModel\TglApbdModel as  tglapbdwaykanan;

                use App\Models\KabTubaModel\RealApbdModel as sipdTuba;
                use App\Models\KabTubaModel\TglApbdModel as  tglapbdTuba;

                use App\Models\KabLamtimModel\RealApbdModel as sipdLamtim;
                use App\Models\KabLamtimModel\TglApbdModel as  tglapbdLamtim;

                use App\Models\KabMetroModel\RealApbdModel as sipdMetro;
                use App\Models\KabMetroModel\TglApbdModel as  tglapbdMetro;

                use App\Models\KabLamtengModel\RealApbdModel as sipdLamteng;
                use App\Models\KabLamtengModel\TglApbdModel as  tglapbdLamteng;

                use App\Models\KabPesbarModel\RealApbdModel as sipdPesbar;
                use App\Models\KabPesbarModel\TglApbdModel as  tglapbdPesbar;

                use App\Models\PemprovLpgModel\RealApbdModel as sipdPemprov;
                use App\Models\PemprovLpgModel\TglApbdModel as  tglapbdPemprov;


                if ($wilayah == 'tanggamus') {
                    $this->sipd = new sipdtanggamus();
                    $this->tglapbd = new tglapbdtanggamus();
                    // $tgldata = $this->tglapbd->tgldataaktif();
                    // $listopdadmin = $this->sipd->listopduserreg($tgldata['tanggal']);
                }
                if ($wilayah == 'lampungutara') {
                    $this->sipd = new sipdlampura();
                    $this->tglapbd = new tglapbdlampura();
                    // $tgldata = $this->tglapbdtanggamus->tgldataaktif();
                }
                if ($wilayah == 'lampungselatan') {
                    $this->sipd = new sipdlamsel();
                    $this->tglapbd = new tglapbdlamsel();
                    // $tgldata = $this->tglapbdtanggamus->tgldataaktif();
                }
                if ($wilayah == 'tulangbawangbarat') {
                    $this->sipd = new sipdTbb();
                    $this->tglapbd = new tglapbdTbb();
                    // $tgldata = $this->tglapbdtanggamus->tgldataaktif();
                }
                if ($wilayah == 'mesuji') {
                    $this->sipd = new sipdMesuji();
                    $this->tglapbd = new tglapbdMesuji();
                    // $tgldata = $this->tglapbdtanggamus->tgldataaktif();
                }
                if ($wilayah == 'waykanan') {
                    $this->sipd = new sipdwaykanan();
                    $this->tglapbd = new tglapbdwaykanan();
                    // $tgldata = $this->tglapbdtanggamus->tgldataaktif();
                }
                if ($wilayah == 'tulangbawang') {
                    $this->sipd = new sipdTuba();
                    $this->tglapbd = new tglapbdTuba();
                    // $tgldata = $this->tglapbdtanggamus->tgldataaktif();
                }
                if ($wilayah == 'lampungtimur') {
                    $this->sipd = new sipdLamtim();
                    $this->tglapbd = new tglapbdLamtim();
                    // $tgldata = $this->tglapbdtanggamus->tgldataaktif();
                }
                if ($wilayah == 'metro') {
                    $this->sipd = new sipdMetro();
                    $this->tglapbd = new tglapbdMetro();
                    // $tgldata = $this->tglapbdtanggamus->tgldataaktif();
                }
                if ($wilayah == 'lampungtengah') {
                    $this->sipd = new sipdLamteng();
                    $this->tglapbd = new tglapbdLamteng();
                    // $tgldata = $this->tglapbdtanggamus->tgldataaktif();
                }
                if ($wilayah == 'pesisirbarat') {
                    $this->sipd = new sipdPesbar();
                    $this->tglapbd = new tglapbdPesbar();
                    // $tgldata = $this->tglapbdtanggamus->tgldataaktif();
                }
                if ($wilayah == 'pemprovlampung') {
                    $this->sipd = new sipdPemprov();
                    $this->tglapbd = new tglapbdPemprov();
                    // $tgldata = $this->tglapbdtanggamus->tgldataaktif();
                }
                $tgldata = $this->tglapbd->tgldataaktif();
                $listopdadmin = $this->sipd->listopduserreg($tgldata['tanggal']);
                ?>
                <select name="sub_unit" class="form-control">
                    <option value=" ">pilih sub unit</option>
                    <?php foreach ($listopdadmin as $row) {
                        $selected = ($row['NAMA_UNIT_SKPD'] == session()->get('wilayah')) ? 'selected' : '';
                        echo '<option value="' . $row['NAMA_UNIT_SKPD'] . '" ' . $selected . '>' . $row['NAMA_UNIT_SKPD'] . '</option>';
                    } ?>
                </select>
                <?= form_hidden('id', $listuser['id']) ?>
            </div>

        </div>
    </div>
    <!-- /.card-body -->
    <div class="card-footer">
        <button type="submit" class="btn btn-info">SIMPAN</button>
    </div>
    <!-- /.card-footer -->

    <!-- /.card-footer -->
    <?= form_close(); ?>
</div>
<!-- /.card -->

<?= $this->endSection() ?>