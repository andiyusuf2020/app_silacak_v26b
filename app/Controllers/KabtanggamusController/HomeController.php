<?php

namespace App\Controllers\KabtanggamusController;

use App\Models\KabtanggamusModel\RealApbdModel;
use App\Models\KabtanggamusModel\TglApbdModel;
use App\Models\KabtanggamusModel\DataDashboardModel;
use App\Models\KabtanggamusModel\RealisasiPendapatanModel;

use App\Models\KablampuraModel\RealApbdModel as RealApbdModelLampura;
use App\Models\KablampuraModel\TglApbdModel as TglApbdModelLampura;
use App\Models\KablampuraModel\DataDashboardModel as DataDashboardModelLampura;
use App\Models\KablampuraModel\RealisasiPendapatanModel as RealisasiPendapatanModelLampura;

use App\Models\KablamselModel\RealApbdModel as RealApbdModelLamsel;
use App\Models\KablamselModel\TglApbdModel as TglApbdModelLamsel;
use App\Models\KablamselModel\DataDashboardModel as DataDashboardModelLamsel;
use App\Models\KablamselModel\RealisasiPendapatanModel as RealisasiPendapatanModelLamsel;

use App\Models\KabtbbModel\RealApbdModel as RealApbdModelTbb;
use App\Models\KabtbbModel\TglApbdModel as TglApbdModelTbb;
use App\Models\KabtbbModel\DataDashboardModel as DataDashboardModelTbb;
use App\Models\KabtbbModel\RealisasiPendapatanModel as RealisasiPendapatanModelTbb;

use App\Models\KabMesujiModel\RealApbdModel as RealApbdModelMesuji;
use App\Models\KabMesujiModel\TglApbdModel as TglApbdModelMesuji;
use App\Models\KabMesujiModel\DataDashboardModel as DataDashboardModelMesuji;
use App\Models\KabMesujiModel\RealisasiPendapatanModel as RealisasiPendapatanModelMesuji;

use App\Models\KabWaykananModel\RealApbdModel as RealApbdModelWaykanan;
use App\Models\KabWaykananModel\TglApbdModel as TglApbdModelWaykanan;
use App\Models\KabWaykananModel\DataDashboardModel as DataDashboardModelWaykanan;
use App\Models\KabWaykananModel\RealisasiPendapatanModel as RealisasiPendapatanModelWaykanan;

use App\Models\KabTubaModel\RealApbdModel as RealApbdModelTuba;
use App\Models\KabTubaModel\TglApbdModel as TglApbdModelTuba;
use App\Models\KabTubaModel\DataDashboardModel as DataDashboardModelTuba;
use App\Models\KabTubaModel\RealisasiPendapatanModel as RealisasiPendapatanModelTuba;

use App\Models\KabLamtimModel\RealApbdModel as RealApbdModelLamtim;
use App\Models\KabLamtimModel\TglApbdModel as TglApbdModelLamtim;
use App\Models\KabLamtimModel\DataDashboardModel as DataDashboardModelLamtim;
use App\Models\KabLamtimModel\RealisasiPendapatanModel as RealisasiPendapatanModelLamtim;

use App\Models\KabMetroModel\RealApbdModel as RealApbdModelMetro;
use App\Models\KabMetroModel\TglApbdModel as TglApbdModelMetro;
use App\Models\KabMetroModel\DataDashboardModel as DataDashboardModelMetro;
use App\Models\KabMetroModel\RealisasiPendapatanModel as RealisasiPendapatanModelMetro;

use App\Models\KabLamtengModel\RealApbdModel as RealApbdModelLamteng;
use App\Models\KabLamtengModel\TglApbdModel as TglApbdModelLamteng;
use App\Models\KabLamtengModel\DataDashboardModel as DataDashboardModelLamteng;
use App\Models\KabLamtengModel\RealisasiPendapatanModel as RealisasiPendapatanModelLamteng;

use App\Models\KabPesbarModel\RealApbdModel as RealApbdModelPesbar;
use App\Models\KabPesbarModel\TglApbdModel as TglApbdModelPesbar;
use App\Models\KabPesbarModel\DataDashboardModel as DataDashboardModelPesbar;
use App\Models\KabPesbarModel\RealisasiPendapatanModel as RealisasiPendapatanModelPesbar;

use App\Models\PemprovLpgModel\RealApbdModel as RealApbdModelPemprov;
use App\Models\PemprovLpgModel\TglApbdModel as TglApbdModelPemprov;
use App\Models\PemprovLpgModel\DataDashboardModel as DataDashboardModelPemprov;
use App\Models\PemprovLpgModel\RealisasiPendapatanModel as RealisasiPendapatanModelPemprov;

use App\Controllers\BaseController;
use App\Controllers\HomeKabController;

class HomeController extends BaseController
{
    protected $realapbdmodel;
    protected $dataDashboardModel;
    protected $tglapbdmodel;
    protected $realisasiPendapatanModel;
    public function __construct()
    {
        helper(['form', 'url', 'filesystem']);
        if (session()->get('wilayah') === 'lampungutara') {
            $this->realapbdmodel = new RealApbdModelLampura();
            $this->dataDashboardModel = new DataDashboardModelLampura();
            $this->tglapbdmodel = new TglApbdModelLampura();
            $this->realisasiPendapatanModel = new RealisasiPendapatanModelLampura();
        }
        if (session()->get('wilayah') === 'tanggamus') {
            $this->realapbdmodel = new RealApbdModel();
            $this->dataDashboardModel = new DataDashboardModel();
            $this->tglapbdmodel = new TglApbdModel();
            $this->realisasiPendapatanModel = new RealisasiPendapatanModel();
        }
        if (session()->get('wilayah') === 'lampungselatan') {
            $this->realapbdmodel = new RealApbdModelLamsel();
            $this->dataDashboardModel = new DataDashboardModelLamsel();
            $this->tglapbdmodel = new TglApbdModelLamsel();
            $this->realisasiPendapatanModel = new RealisasiPendapatanModelLamsel();
        }
        if (session()->get('wilayah') === 'tulangbawangbarat') {
            $this->realapbdmodel = new RealApbdModelTbb();
            $this->dataDashboardModel = new DataDashboardModelTbb();
            $this->tglapbdmodel = new TglApbdModelTbb();
            $this->realisasiPendapatanModel = new RealisasiPendapatanModelTbb();
        }
        if (session()->get('wilayah') === 'mesuji') {
            $this->realapbdmodel = new RealApbdModelMesuji();
            $this->dataDashboardModel = new DataDashboardModelMesuji();
            $this->tglapbdmodel = new TglApbdModelMesuji();
            $this->realisasiPendapatanModel = new RealisasiPendapatanModelMesuji();
        }
        if (session()->get('wilayah') === 'waykanan') {
            $this->realapbdmodel = new RealApbdModelWaykanan();
            $this->dataDashboardModel = new DataDashboardModelWaykanan();
            $this->tglapbdmodel = new TglApbdModelWaykanan();
            $this->realisasiPendapatanModel = new RealisasiPendapatanModelWaykanan();
        }
        if (session()->get('wilayah') === 'tulangbawang') {
            $this->realapbdmodel = new RealApbdModelTuba();
            $this->dataDashboardModel = new DataDashboardModelTuba();
            $this->tglapbdmodel = new TglApbdModelTuba();
            $this->realisasiPendapatanModel = new RealisasiPendapatanModelTuba();
        }
        if (session()->get('wilayah') === 'lampungtimur') {
            $this->realapbdmodel = new RealApbdModelLamtim();
            $this->dataDashboardModel = new DataDashboardModelLamtim();
            $this->tglapbdmodel = new TglApbdModelLamtim();
            $this->realisasiPendapatanModel = new RealisasiPendapatanModelLamtim();
        }
        if (session()->get('wilayah') === 'metro') {
            $this->realapbdmodel = new RealApbdModelMetro();
            $this->dataDashboardModel = new DataDashboardModelMetro();
            $this->tglapbdmodel = new TglApbdModelMetro();
            $this->realisasiPendapatanModel = new RealisasiPendapatanModelMetro();
        }
        if (session()->get('wilayah') === 'lampungtengah') {
            $this->realapbdmodel = new RealApbdModelLamteng();
            $this->dataDashboardModel = new DataDashboardModelLamteng();
            $this->tglapbdmodel = new TglApbdModelLamteng();
            $this->realisasiPendapatanModel = new RealisasiPendapatanModelLamteng();
        }
        if (session()->get('wilayah') === 'pesisirbarat') {
            $this->realapbdmodel = new RealApbdModelPesbar();
            $this->dataDashboardModel = new DataDashboardModelPesbar();
            $this->tglapbdmodel = new TglApbdModelPesbar();
            $this->realisasiPendapatanModel = new RealisasiPendapatanModelPesbar();
        }
        if (session()->get('wilayah') === 'pemprovlampung') {
            $this->realapbdmodel = new RealApbdModelPemprov();
            $this->dataDashboardModel = new DataDashboardModelPemprov();
            $this->tglapbdmodel = new TglApbdModelPemprov();
            $this->realisasiPendapatanModel = new RealisasiPendapatanModelPemprov();
        }
    }

    public function dashboard()
    {
        // session()->set('tahun', date('Y'));asas
        $tgldata = $this->tglapbdmodel->tgldataaktif();
        if ($tgldata == null) {
            $tgldata = [
                'tahun' => date('Y'),
                'tanggal' => date('Y-m-d')
            ];
        }

        // echo dd($tgldata);
        session()->set('tglaktif', $tgldata['tanggal']);
        $tahun = date('Y');
        $tgldata = session()->get('tglaktif');
        $data['dataopdadmin'] = $this->realapbdmodel->getCapaianKinerjaDenganGeometri($tahun, $tgldata);
        $data['datadashboard'] = $this->dataDashboardModel->first();

        // echo dd($tahun . '-'  . $tgldata);
        // echo dd($data['datadashboard']);
        $tahunSelected = $this->request->getGet('tahun') ?? date('Y');
        $trenBulanan = $this->realisasiPendapatanModel->getTrenPersentaseBulanan($tahunSelected);
        $data['trenBulanan'] = $trenBulanan;
        $data['tahunSelected'] = $tahunSelected;
        $data['logokabkota'] = session()->get('logokabkota');
        $data['logobupati'] = session()->get('logobupati');
        $data['logowakil'] = session()->get('logowakil');
        // // return view('realisasi/form_input', [
        // //     'title'        => 'Input & Grafik Tren Realisasi APBD',
        // //     'tahunSelected' => $tahunSelected,
        // //     'trenBulanan'  => $trenBulanan
        // // ]);
        // return view('KabtanggamusViews/Adminadbang/form_inputpendapatan', $data);
        $tahunSelected = $this->request->getGet('tahun') ?? date('Y');
        $bulanSelected = $this->request->getGet('bulan') ?? 'all';

        $dataRealisasi = $this->realisasiPendapatanModel->getDataFilter($tahunSelected, $bulanSelected);
        $data['dataRealisasi'] = $dataRealisasi;
        $data['tahunSelected'] = $tahunSelected;
        $data['bulanSelected'] = $bulanSelected;
        $data['namawilayah'] = session()->get('namawilayah');        // return view('realisasi/data_list', [
        // echo dd($data['dataRealisasi']);
        return view('KabtanggamusViews/dashboard', $data);
    }
}
