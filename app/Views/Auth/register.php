<?= $this->extend($config->viewLayout) ?>
<?= $this->section('main') ?>

<div class="container">
    <div class="row">
        <div class="col-sm-6 offset-sm-3">

            <div class="card">
                <h2 class="card-header"><?= esc('Anda Registrasi Akun di ') . session()->get('namawilayah')  ?></h2>
                <div class="card-body">

                    <?= view('App\Views\Auth\_message_block') ?>

                    <form action="<?= url_to('register') ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="form-group">
                            <label for="email"><?= lang('Auth.email') ?></label>
                            <input type="email" class="form-control <?php if (session('errors.email')) : ?>is-invalid<?php endif ?>"
                                name="email" aria-describedby="emailHelp" placeholder="<?= lang('Auth.email') ?>" value="<?= old('email') ?>">
                            <small id="emailHelp" class="form-text text-muted"><?= lang('Auth.weNeverShare') ?></small>
                        </div>

                        <div class="form-group">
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

                            use App\Models\KabtbbModel\RealApbdModel as sipdtbb;
                            use App\Models\KabtbbModel\TglApbdModel as  tglapbdtbb;

                            use App\Models\KabMesujiModel\RealApbdModel as sipdmesuji;
                            use App\Models\KabMesujiModel\TglApbdModel as  tglapbdmesuji;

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
                                // $tgldata = $this->tglapbdtanggamus->tgldataaktif();
                                // $listopdadmin = $this->sipdtanggamus->listopduserreg($tgldata['tanggal']);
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
                                $this->sipd = new sipdtbb();
                                $this->tglapbd = new tglapbdtbb();
                                // $tgldata = $this->tglapbdtanggamus->tgldataaktif();
                            }
                            if ($wilayah == 'mesuji') {
                                $this->sipd = new sipdmesuji();
                                $this->tglapbd = new tglapbdmesuji();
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
                            echo '<select name="sub_unit" class="form-control">';
                            $tgldata = $this->tglapbd->tgldataaktif();

                            if ($tgldata == null) {
                                echo '<option value=" " >Data Master Masih Kosong,</option>';
                                echo '<option value="Sekretariat Daerah"  selected>Sekretariat Daerah</option>';
                            } else {
                                echo '<option value=" " >Pilih Perangkat Daerah,</option>';
                                $listopdadmin = $this->sipd->listopduserreg($tgldata['tanggal']);
                                foreach ($listopdadmin as $row) {
                                    $selected = ($row['NAMA_UNIT_SKPD'] == session()->get('wilayah')) ? 'selected' : '';
                                    echo '<option value="' . $row['NAMA_UNIT_SKPD'] . '" ' . $selected . '>' . $row['NAMA_UNIT_SKPD'] . '</option>';
                                }
                            }


                            ?>
                            <input type="hidden" name="wilayah" value="<?= esc($wilayah) ?>">
                            <label for="username"><?= lang('Auth.username') ?></label>
                            <input type="text" class="form-control <?php if (session('errors.username')) : ?>is-invalid<?php endif ?>" name="username" placeholder="<?= lang('Auth.username') ?>" value="<?= old('username') ?>">
                        </div>
                        <div class="form-group">
                            <label for="nama">Nama Lengkap</label>
                            <input type="text" class="form-control <?php if (session('errors.nama')) : ?>is-invalid<?php endif ?>" name="nama" placeholder="Nama Lengkap" value="<?= old('nama') ?>">
                        </div>
                        <div class="form-group">
                            <label for="nip">NIP / NI PPPK</label>
                            <input type="number" class="form-control <?php if (session('errors.nip')) : ?>is-invalid<?php endif ?>" name="nip" placeholder="NIP" value="<?= old('nip') ?>">
                        </div>


                        <div class="form-group">
                            <label for="password"><?= lang('Auth.password') ?></label>
                            <input type="password" name="password" class="form-control <?php if (session('errors.password')) : ?>is-invalid<?php endif ?>" placeholder="<?= lang('Auth.password') ?>" autocomplete="off">
                        </div>

                        <div class="form-group">
                            <label for="pass_confirm"><?= lang('Auth.repeatPassword') ?></label>
                            <input type="password" name="pass_confirm" class="form-control <?php if (session('errors.pass_confirm')) : ?>is-invalid<?php endif ?>" placeholder="<?= lang('Auth.repeatPassword') ?>" autocomplete="off">
                        </div>

                        <br>

                        <button type="submit" class="btn btn-primary btn-block"><?= lang('Auth.register') ?></button>
                    </form>


                    <hr>

                    <p><?= lang('Auth.alreadyRegistered') ?> <a href="<?= url_to('login') ?>"><?= lang('Auth.signIn') ?></a></p>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>