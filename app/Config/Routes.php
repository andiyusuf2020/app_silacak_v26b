<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::maintenis');
/*
ROUTE FOR AUTHENTICATION LOGIN==============================================
*/
$routes->get('login', 'AuthController::login');
$routes->get('register', 'AuthController::register');
$routes->post('registerX', 'AuthController::registerX');
$routes->get('logout', 'AuthController::logout');

//=====akses forbidden user ==========================================
$routes->get('user', 'HomeKabController::dilarang');


//=================================================end route for login=========


// Routes for the application SiTAPIS-KAB.
$routes->get('/', 'HomeKabController::index');
$routes->get('pilihakses', 'HomeKabController::pilihakses');
$routes->post('simpantahun', 'HomeKabController::simpantahun');

$routes->get('provinsi', 'HomeKabController::provinsi');
$routes->group('provinsi/superadmin', ['filter' => 'role:superadmin'], function ($routes) {
    $routes->get('', 'ProvinsiController\UtamaController::index');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
});
/** 
 * ROUTE For Provinsi LRFK Sitapis-Kab 2026=======================================================
 * ==============================================================================================
 */
$routes->get('pemprovlampung', 'KabtanggamusController\HomeController::dashboard');
$routes->group('pemprovlampung/Adminadbang', ['filter' => 'role:Adminadbang'], function ($routes) {
    $routes->get('', 'PemprovLpgController\AdminAdbangController::index');
    $routes->get('dataperopd', 'PemprovLpgController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'PemprovLpgController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'PemprovLpgController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'PemprovLpgController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'PemprovLpgController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'PemprovLpgController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'PemprovLpgController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'PemprovLpgController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'PemprovLpgController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'PemprovLpgController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'PemprovLpgController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'PemprovLpgController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'PemprovLpgController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'PemprovLpgController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'PemprovLpgController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'PemprovLpgController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'PemprovLpgController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'PemprovLpgController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'PemprovLpgController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'PemprovLpgController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'PemprovLpgController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'PemprovLpgController\AdminAdbangController::exportPdfRekapSKPD');
});

// Routes for the wilayah.
$routes->get('lambar', 'HomeKabController::lambar');
// $routes->get('lampungtimur', 'HomeKabController::lampungtimur');
// $routes->get('lampungtengah', 'HomeKabController::lampungtengah');
// $routes->get('mesuji', 'HomeKabController::mesuji');
$routes->get('pesawaran', 'HomeKabController::pesawaran');
$routes->get('pringsewu', 'HomeKabController::pringsewu');
/** 
 * ROUTE For Kab Pesisir Barat Sitapis-Kab 2026=======================================================
 * ==============================================================================================
 */
$routes->get('pesisirbarat', 'KabtanggamusController\HomeController::dashboard');
$routes->group('pesisirbarat/Adminadbang', ['filter' => 'role:Adminadbang'], function ($routes) {
    $routes->get('', 'KabPesbarController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KabPesbarController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KabPesbarController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KabPesbarController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KabPesbarController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KabPesbarController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KabPesbarController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KabPesbarController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KabPesbarController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KabPesbarController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KabPesbarController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KabPesbarController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KabPesbarController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KabPesbarController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KabPesbarController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KabPesbarController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KabPesbarController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KabPesbarController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'KabPesbarController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KabPesbarController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KabPesbarController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KabPesbarController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KabPesbarController\AdminAdbangController::exportPdfRekapSKPD');
});
$routes->group('pesisirbarat/skpdkab', ['filter' => 'role:skpdkab'], function ($routes) {
    $routes->get('', 'KabPesbarController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KabPesbarController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KabPesbarController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KabPesbarController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KabPesbarController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KabPesbarController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KabPesbarController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KabPesbarController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KabPesbarController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KabPesbarController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KabPesbarController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KabPesbarController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KabPesbarController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KabPesbarController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KabPesbarController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KabPesbarController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KabPesbarController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KabPesbarController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'KabPesbarController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KabPesbarController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KabPesbarController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KabPesbarController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KabPesbarController\AdminAdbangController::exportPdfRekapSKPD');
});
/** 
 * ROUTE For Kab Lampung Tengah Sitapis-Kab 2026=======================================================
 * ==============================================================================================
 */
$routes->get('lampungtengah', 'KabtanggamusController\HomeController::dashboard');
$routes->group('lampungtengah/Adminadbang', ['filter' => 'role:Adminadbang'], function ($routes) {
    $routes->get('', 'KabLamtengController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KabLamtengController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KabLamtengController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KabLamtengController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KabLamtengController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KabLamtengController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KabLamtengController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KabLamtengController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KabLamtengController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KabLamtengController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KabLamtengController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KabLamtengController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KabLamtengController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KabLamtengController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KabLamtengController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KabLamtengController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KabLamtengController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KabLamtengController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'KabLamtengController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KabLamtengController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KabLamtengController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KabLamtengController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KabLamtengController\AdminAdbangController::exportPdfRekapSKPD');
});
$routes->group('lampungtengah/skpdkab', ['filter' => 'role:skpdkab'], function ($routes) {
    $routes->get('', 'KabLamtengController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KabLamtengController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KabLamtengController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KabLamtengController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KabLamtengController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KabLamtengController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KabLamtengController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KabLamtengController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KabLamtengController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KabLamtengController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KabLamtengController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KabLamtengController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KabLamtengController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KabLamtengController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KabLamtengController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KabLamtengController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KabLamtengController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KabLamtengController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'KabLamtengController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KabLamtengController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KabLamtengController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KabLamtengController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KabLamtengController\AdminAdbangController::exportPdfRekapSKPD');
});
/** 
 * ROUTE For Kab Lampung TImur Sitapis-Kab 2026=======================================================
 * ==============================================================================================
 */
$routes->get('metro', 'KabtanggamusController\HomeController::dashboard');
$routes->group('metro/Adminadbang', ['filter' => 'role:Adminadbang'], function ($routes) {
    $routes->get('', 'KabMetroController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KabMetroController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KabMetroController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KabMetroController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KabMetroController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KabMetroController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KabMetroController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KabMetroController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KabMetroController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KabMetroController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KabMetroController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KabMetroController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KabMetroController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KabMetroController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KabMetroController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KabMetroController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KabMetroController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KabMetroController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'KabMetroController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KabMetroController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KabMetroController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KabMetroController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KabMetroController\AdminAdbangController::exportPdfRekapSKPD');
});
$routes->group('metro/skpdkab', ['filter' => 'role:skpdkab'], function ($routes) {
    $routes->get('', 'KabMetroController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KabMetroController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KabMetroController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KabMetroController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KabMetroController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KabMetroController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KabMetroController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KabMetroController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KabMetroController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KabMetroController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KabMetroController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KabMetroController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KabMetroController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KabMetroController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KabMetroController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KabMetroController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KabMetroController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KabMetroController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'KabMetroController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KabMetroController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KabMetroController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KabMetroController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KabMetroController\AdminAdbangController::exportPdfRekapSKPD');
});
/** 
 * ROUTE For Kab Lampung TImur Sitapis-Kab 2026=======================================================
 * ==============================================================================================
 */
$routes->get('lampungtimur', 'KabtanggamusController\HomeController::dashboard');
$routes->group('lampungtimur/Adminadbang', ['filter' => 'role:Adminadbang'], function ($routes) {
    $routes->get('', 'KabLamtimController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KabLamtimController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KabLamtimController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KabLamtimController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KabLamtimController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KabLamtimController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KabLamtimController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KabLamtimController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KabLamtimController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KabLamtimController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KabLamtimController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KabLamtimController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KabLamtimController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KabLamtimController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KabLamtimController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KabLamtimController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KabLamtimController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KabLamtimController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'KabLamtimController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KabLamtimController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KabLamtimController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KabLamtimController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KabLamtimController\AdminAdbangController::exportPdfRekapSKPD');
});
$routes->group('lampungtimur/skpdkab', ['filter' => 'role:skpdkab'], function ($routes) {
    $routes->get('', 'KabLamtimController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KabLamtimController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KabLamtimController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KabLamtimController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KabLamtimController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KabLamtimController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KabLamtimController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KabLamtimController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KabLamtimController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KabLamtimController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KabLamtimController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KabLamtimController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KabLamtimController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KabLamtimController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KabLamtimController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KabLamtimController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KabLamtimController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KabLamtimController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'KabLamtimController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KabLamtimController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KabLamtimController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KabLamtimController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KabLamtimController\AdminAdbangController::exportPdfRekapSKPD');
});
/**
 * ROUTE For Kab Tulang bawang Sitapis-Kab 2026=======================================================
 * ==============================================================================================
 */
$routes->get('tulangbawang', 'KabtanggamusController\HomeController::dashboard');
$routes->group('tulangbawang/Adminadbang', ['filter' => 'role:Adminadbang'], function ($routes) {
    $routes->get('', 'KabTubaController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KabTubaController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KabTubaController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KabTubaController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KabTubaController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KabTubaController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KabTubaController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KabTubaController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KabTubaController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KabTubaController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KabTubaController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KabTubaController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KabTubaController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KabTubaController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KabTubaController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KabTubaController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KabTubaController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KabTubaController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'KabTubaController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KabTubaController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KabTubaController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KabTubaController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KabTubaController\AdminAdbangController::exportPdfRekapSKPD');
});
$routes->group('tulangbawang/skpdkab', ['filter' => 'role:skpdkab'], function ($routes) {
    $routes->get('', 'KabTubaController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KabTubaController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KabTubaController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KabTubaController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KabTubaController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KabTubaController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KabTubaController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KabTubaController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KabTubaController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KabTubaController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KabTubaController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KabTubaController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KabTubaController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KabTubaController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KabTubaController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KabTubaController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KabTubaController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KabTubaController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'KabTubaController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KabTubaController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KabTubaController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KabTubaController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KabTubaController\AdminAdbangController::exportPdfRekapSKPD');
});
/**
 * ROUTE For Kab Waykanan Sitapis-Kab 2026=======================================================
 * ==============================================================================================
 */
$routes->get('waykanan', 'KabtanggamusController\HomeController::dashboard');
$routes->group('waykanan/Adminadbang', ['filter' => 'role:Adminadbang'], function ($routes) {
    $routes->get('', 'KabWaykananController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KabWaykananController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KabWaykananController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KabWaykananController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KabWaykananController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KabWaykananController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KabWaykananController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KabWaykananController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KabWaykananController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KabWaykananController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KabWaykananController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KabWaykananController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KabWaykananController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KabWaykananController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KabWaykananController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KabWaykananController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KabWaykananController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KabWaykananController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'KabWaykananController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KabWaykananController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KabWaykananController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KabWaykananController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KabWaykananController\AdminAdbangController::exportPdfRekapSKPD');
});
$routes->group('waykanan/skpdkab', ['filter' => 'role:skpdkab'], function ($routes) {
    $routes->get('', 'KabWaykananController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KabWaykananController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KabWaykananController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KabWaykananController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KabWaykananController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KabWaykananController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KabWaykananController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KabWaykananController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KabWaykananController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KabWaykananController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KabWaykananController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KabWaykananController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KabWaykananController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KabWaykananController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KabWaykananController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KabWaykananController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KabWaykananController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KabWaykananController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'KabWaykananController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KabWaykananController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KabWaykananController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KabWaykananController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KabWaykananController\AdminAdbangController::exportPdfRekapSKPD');
});

/**
 * ROUTE For Kab Mesuji Sitapis-Kab 2026=======================================================
 * ==============================================================================================
 */
$routes->get('mesuji', 'KabtanggamusController\HomeController::dashboard');
$routes->group('mesuji/Adminadbang', ['filter' => 'role:Adminadbang'], function ($routes) {
    $routes->get('', 'KabMesujiController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KabMesujiController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KabMesujiController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KabMesujiController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KabMesujiController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KabMesujiController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KabMesujiController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KabMesujiController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KabMesujiController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KabMesujiController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KabMesujiController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KabMesujiController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KabMesujiController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KabMesujiController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KabMesujiController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KabMesujiController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KabMesujiController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KabMesujiController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'KabMesujiController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KabMesujiController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KabMesujiController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KabMesujiController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KabMesujiController\AdminAdbangController::exportPdfRekapSKPD');
});
$routes->group('mesuji/skpdkab', ['filter' => 'role:skpdkab'], function ($routes) {
    $routes->get('', 'KabMesujiController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KabMesujiController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KabMesujiController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KabMesujiController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KabMesujiController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KabMesujiController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KabMesujiController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KabMesujiController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KabMesujiController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KabMesujiController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KabMesujiController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KabMesujiController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KabMesujiController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KabMesujiController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KabMesujiController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KabMesujiController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KabMesujiController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KabMesujiController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'KabMesujiController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KabMesujiController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KabMesujiController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KabMesujiController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KabMesujiController\AdminAdbangController::exportPdfRekapSKPD');
});
/**
 * ROUTE For Kab Tulang Bawang Barat Sitapis-Kab 2026=======================================================
 * ==============================================================================================
 */
$routes->get('tulangbawangbarat', 'KabtanggamusController\HomeController::dashboard');
$routes->group('tulangbawangbarat/Adminadbang', ['filter' => 'role:Adminadbang'], function ($routes) {
    $routes->get('', 'KabtbbController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KabtbbController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KabtbbController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KabtbbController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KabtbbController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KabtbbController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KabtbbController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KabtbbController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KabtbbController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KabtbbController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KabtbbController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KabtbbController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KabtbbController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KabtbbController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KabtbbController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KabtbbController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KabtbbController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KabtbbController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'KabtbbController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KabtbbController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KabtbbController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KabtbbController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KabtbbController\AdminAdbangController::exportPdfRekapSKPD');
});
$routes->group('tulangbawangbarat/skpdkab', ['filter' => 'role:skpdkab'], function ($routes) {
    $routes->get('', 'KabtbbController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KabtbbController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KabtbbController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KabtbbController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KabtbbController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KabtbbController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KabtbbController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KabtbbController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KabtbbController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KabtbbController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KabtbbController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KabtbbController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KabtbbController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KabtbbController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KabtbbController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KabtbbController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KabtbbController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KabtbbController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'KabtbbController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KabtbbController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KabtbbController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KabtbbController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KabtbbController\AdminAdbangController::exportPdfRekapSKPD');
});
/**
 * ROUTE For Kab Lampung Selatan Sitapis-Kab 2026==============================================================
 * ==============================================================================================
 */
$routes->get('lampungselatan', 'KabtanggamusController\HomeController::dashboard');
$routes->group('lampungselatan/Adminadbang', ['filter' => 'role:Adminadbang'], function ($routes) {
    $routes->get('', 'KablamselController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KablamselController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KablamselController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KablamselController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KablamselController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KablamselController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KablamselController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KablamselController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KablamselController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KablamselController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KablamselController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KablamselController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KablamselController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KablamselController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KablamselController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KablamselController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KablamselController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KablamselController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('anggaran-kas/store', 'KablamselController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KablamselController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KablamselController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KablamselController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KablamselController\AdminAdbangController::exportPdfRekapSKPD');
});
$routes->group('lampungselatan/skpdkab', ['filter' => 'role:skpdkab'], function ($routes) {
    $routes->get('', 'KablamselController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KablamselController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KablamselController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KablamselController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KablamselController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KablamselController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KablamselController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KablamselController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KablamselController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KablamselController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KablamselController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KablamselController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KablamselController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KablamselController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KablamselController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KablamselController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KablamselController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KablamselController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'KablamselController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KablamselController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KablamselController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KablamselController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KablamselController\AdminAdbangController::exportPdfRekapSKPD');
});

/**
 * ROUTE FOR Kab Lampung Utara  SiTAPIS-KAB tahun 2026 ===============================================
 * ===================================================================================================
 */
$routes->get('lampungutara', 'KabtanggamusController\HomeController::dashboard');
$routes->group('lampungutara/skpdkab', ['filter' => 'role:skpdkab'], function ($routes) {
    $routes->get('', 'KablampuraController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KablampuraController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KablampuraController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KablampuraController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KablampuraController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KablampuraController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KablampuraController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KablampuraController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KablampuraController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KablampuraController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KablampuraController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KablampuraController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KablampuraController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KablampuraController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KablampuraController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KablampuraController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KablampuraController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KablampuraController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'KablampuraController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KablampuraController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KablampuraController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KablampuraController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KablampuraController\AdminAdbangController::exportPdfRekapSKPD');
});
$routes->group('lampungutara/Adminadbang', ['filter' => 'role:Adminadbang'], function ($routes) {
    $routes->get('', 'KablampuraController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KablampuraController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KablampuraController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KablampuraController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KablampuraController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KablampuraController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KablampuraController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KablampuraController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KablampuraController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KablampuraController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KablampuraController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KablampuraController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KablampuraController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KablampuraController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KablampuraController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KablampuraController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KablampuraController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KablampuraController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'KablampuraController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KablampuraController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KablampuraController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KablampuraController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KablampuraController\AdminAdbangController::exportPdfRekapSKPD');
});

//============================================================================================================================
/*
Route for Kab Tanggamus SiTAPIS-KAB tahun 2026 ===============================================
*/
//============================================================================================================================
$routes->get('tanggamus', 'KabtanggamusController\HomeController::dashboard');

///====for user superadmin
$routes->group('tanggamus/skpdkab', ['filter' => 'role:skpdkab'], function ($routes) {
    $routes->get('', 'KabtanggamusController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KabtanggamusController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KabtanggamusController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KabtanggamusController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KabtanggamusController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KabtanggamusController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KabtanggamusController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KabtanggamusController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KabtanggamusController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KabtanggamusController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KabtanggamusController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KabtanggamusController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KabtanggamusController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KabtanggamusController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KabtanggamusController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KabtanggamusController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KabtanggamusController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KabtanggamusController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('anggaran-kas/store', 'KabtanggamusController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KabtanggamusController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KabtanggamusController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KabtanggamusController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KabtanggamusController\AdminAdbangController::exportPdfRekapSKPD');
});

$routes->group('tanggamus/Adminadbang', ['filter' => 'role:Adminadbang'], function ($routes) {
    $routes->get('', 'KabtanggamusController\AdminAdbangController::index');
    $routes->get('dataperopd', 'KabtanggamusController\AdminAdbangController::dataperopd');
    $routes->post('rekap/update_sro', 'KabtanggamusController\AdminAdbangController::update_sro');
    $routes->get('getChartDataOpdRangking', 'KabtanggamusController\AdminAdbangController::getChartDataOpdRangking');
    $routes->post('uploadapbd', 'KabtanggamusController\AdminAdbangController::uploadapbd');
    $routes->post('exportExcelLrfkOpd', 'KabtanggamusController\AdminAdbangController::exportExcelLrfkOpd');
    $routes->get('realisasi/get-tren-bulanan', 'KabtanggamusController\AdminAdbangController::getTrenBulanan');
    $routes->get('realisasi/get-summary', 'KabtanggamusController\AdminAdbangController::getSummaryByPeriode'); // Endpoint AJAX Filter
    $routes->post('realisasi/store', 'KabtanggamusController\AdminAdbangController::storependapatan'); ///====for user adminadbang
    $routes->get('realisasi/get-detail/(:num)', 'KabtanggamusController\AdminAdbangController::getDetail/$1');
    $routes->post('realisasi/update/(:num)', 'KabtanggamusController\AdminAdbangController::update/$1');
    $routes->post('realisasi/delete/(:num)', 'KabtanggamusController\AdminAdbangController::delete/$1');
    $routes->get('realisasi/data-list', 'KabtanggamusController\AdminAdbangController::listData');
    $routes->post('dashboard-stats/update', 'KabtanggamusController\AdminAdbangController::updatedatadashboard');
    $routes->get('realisasi/export-excel-pendapatan', 'KabtanggamusController\AdminAdbangController::exportExcelPendapatan');
    $routes->post('realisasi/export-pdf-pendapatan', 'KabtanggamusController\AdminAdbangController::exportPdfrealisasiPendapatan');
    $routes->get('tampillaporanperakun', 'KabtanggamusController\AdminAdbangController::getDataperAkun');
    $routes->post('cetakpdfrekap', 'KabtanggamusController\AdminAdbangController::cetakpdfrekapperakun');
    $routes->get('daftaruser', 'UserController\Kabtanggamus\UserController::index');
    $routes->get('updateuser', 'UserController\Kabtanggamus\UserController::updateuser');
    $routes->post('updateuser/simpan-profil-nip', 'UserController\Kabtanggamus\UserController::simpanProfilNip');
    $routes->post('groupset', 'UserController\Kabtanggamus\UserController::changeGroup');
    $routes->post('opdset', 'UserController\Kabtanggamus\UserController::simpanubahopd');
    $routes->post('opdsetpass', 'UserController\Kabtanggamus\UserController::setPassword');
    $routes->post('anggaran-kas/store', 'KabtanggamusController\AdminAdbangController::storeangkas_ajax');
    $routes->get('anggaran-kas/export-pdf', 'KabtanggamusController\AdminAdbangController::exportPdfAnggaranKas');
    $routes->get('anggaran-kas/export-pdf-admin', 'KabtanggamusController\AdminAdbangController::exportPdfLaporanAngkasAdmin');
    $routes->get('rekap/exportXlsx', 'KabtanggamusController\AdminAdbangController::exportXlsxRekapSKPD');
    $routes->get('rekap/exportPdf', 'KabtanggamusController\AdminAdbangController::exportPdfRekapSKPD');
});

/*
End of Route for Kab Tanggamus SiTAPIS-KAB tahun 2026==========================================
*/


// $routes->get('/', 'Sipkabkota\Home::index');
$routes->get('dashboard', 'Sipkabkota\Home::dashboard');
// $routes->get('pilihakses', 'Sipkabkota\Home::pilihakses');
$routes->post('simpantahunsilacak', 'Sipkabkota\Home::simpantahunsilacak');


/*---  ROUTE SILACAK LRFK OPD TUBA --------------------- */
$routes->group('rfkopd', ['filter' => 'role:superadmin'], function ($routes) {
    $routes->get('', 'Silacak\HomeRfk::index');
    // $routes->get('', 'Home::adbang');
    $routes->get('datarfk', 'Silacak\HomeRfk::datarfk');
    $routes->get('cetak', 'Silacak\HomeRfk::cetak');
    $routes->post('simpanrfk', 'Silacak\HomeRfk::simpanprfk');
    $routes->get('profile', 'Silacak\HomeRfk::profile');
    $routes->post('simpanprofile', 'Silacak\HomeRfk::simpanprofile');
});
/*---  ROUTE PORTAL LRFK ADMIN --------------------- */
$routes->group('superadmin', ['filter' => 'role:superadmin'], function ($routes) {
    //$routes->group('lrfkadmin',  function ($routes) {
    // $routes->get('', 'Home::maintenis');

    $routes->get('', 'Sipkabkota\SuperadminController::index');
    $routes->get('jadwal', 'LrfkController\AdminLrfkController::index');
    $routes->get('jadwaladmin', 'LrfkController\AdminLrfkController::jadwal');

    //Manajemen User Sitapis Admin Adbang
    $routes->get('daftaruser', 'UserController\UserSitapisController::index');
    $routes->get('manajemenuser', 'UserController\UserSitapisController::user');
    $routes->post('setpassword', 'UserController\UserSitapisController::setPassword');
    $routes->post('groupset', 'UserController\UserSitapisController::changeGroup');
    $routes->post('ubahopdprov', 'UserController\UserSitapisController::simpanubahopd');

    //manajemen data master
    $routes->get('uploadapbd', 'AdminAdbang\ExcelUploadRApbd::index');
    $routes->post('uploadapbd/upload', 'AdminAdbang\ExcelUploadRApbd::upload');

    //manajemen data apbd opd
    $routes->get('apbdopd', 'AdminAdbang\adminadbang26::index');
    $routes->get('angkasapbd', 'AdminAdbang\adminadbang26::angkasapbd');
});
$routes->group('adminprov', ['filter' => 'role:adminprov'], function ($routes) {
    $routes->get('', 'AdminAdbang\adminadbang::index');
    $routes->get('uploadapbd', 'AdminAdbang\ExcelUploadRApbd::index');
    $routes->post('uploadapbd/upload', 'AdminAdbang\ExcelUploadRApbd::upload');

    $routes->get('uploadsipd', 'AdminAdbang\ExcelUploadRSipd::index');
    $routes->post('uploadrsipd/upload', 'AdminAdbang\ExcelUploadRSipd::upload');

    $routes->get('uploadrealrup', 'AdminAdbang\ExcelUploadRealRup::index');
    $routes->post('uploadrealrup/upload', 'AdminAdbang\ExcelUploadRealRup::upload');

    $routes->get('uploadrup', 'AdminAdbang\ExcelUploadRup::index');
    $routes->post('uploadrup/upload', 'AdminAdbang\ExcelUploadRup::upload');

    $routes->get('uploadpendapatan', 'AdminAdbang\ExcelUploadPend::index');
    $routes->post('uploadpendapatan/upload', 'AdminAdbang\ExcelUploadPend::upload');

    //-------------------------------------------------------------------------------------------------
    ///Route Admin App 2026
    $routes->get('apbdopd', 'AdminAdbang\adminadbang26::index');
    $routes->get('capkin', 'AdminAdbang\adminadbang26::index');
    $routes->get('pendapatan', 'AdminAdbang\adminadbang26::pendapatan');
    $routes->get('angkasapbd', 'AdminAdbang\adminadbang26::angkasapbd');
    $routes->get('realpbj', 'AdminAdbang\adminadbang26::realpbj');
    $routes->get('ruppbj', 'AdminAdbang\adminadbang26::ruppbj');
    $routes->get('laporanapbdopd', 'AdminAdbang\adminadbang26::laporanapbdopd');
});





// end of routes for the application SILACAK.
/*---  ROUTE SILACAK LRFK OPD TUBA --------------------- */





// $routes->get('users', 'Usersx::index');
// $routes->get('users/index', 'Usersx::index');

$routes->get('/', 'Home::appprov');
// $routes->get('/', 'Home::index');
$routes->get('gratech', 'Home::gratech');
// $routes->get('teslogin', 'Home::tesX');

// $routes->get('user', 'Home::user');
$routes->get('user', 'Home::user', ['filter' => 'role:user']);
// $routes->get('ada', 'tes\Home::index');
// $routes->post('ada/close-modal', 'tes\Home::closeModal');

$routes->get('excel-import', 'ExcelImport::index');
$routes->post('excel-import/import', 'ExcelImport::import');

// $routes->get('excel-upload2', 'ExcelUploadApbd::index');
// $routes->post('excel-upload2/upload', 'ExcelUploadApbd::upload');
$routes->get('excel-upload', 'ExcelUpload::index');
// $routes->post('excel-upload2/upload', 'ExcelUpload::upload');



/*---tes hash----- */
// $routes->get('profile/action', 'Profile::action', ['as' => 'profile-action']);
// $routes->get('profile/index', 'Profile::index');

$routes->get('eksekutif', 'Home::index'); //EksekutifController\EksekutifController::index');
$routes->get('eksekutif/capkin', 'Home::eksekutifcapkin'); //EksekutifController\EksekutifController::index');

$routes->get('eksekutif/json', 'EksekutifController\EksekutifController::getLokasiJson');
$routes->get('eksekutif/uploads/lokasi/(:any)', 'EksekutifController\EksekutifController::getImage/$1');



/*---  ROUTE PORTAL APP --------------------- */
$routes->post('simpantahun', 'Home::simpantahun');
//$routes->get('appprov', 'Home::appprov');


/*---  ROUTE PORTAL PROGRAM PRIORITAS --------------------- */
$routes->group('adbang', function ($routes) {
    $routes->get('', 'Home::maintenis');
    // $routes->get('', 'Home::adbang');
    $routes->get('misigub', 'AdbangController\ProgKerjaController::index');
    $routes->get('program_kerja', 'AdbangController\ProgKerjaController::programkerja');
    $routes->get('program_kerja/(:num)', 'AdbangController\ProgKerjaController::programkerja/$1');
    $routes->post('program_kerja/simpan', 'AdbangController\ProgKerjaController::simpanprogkerja');
    $routes->get('arah_kebijakan', 'AdbangController\ProgKerjaController::arahgkebijakan');
    $routes->post('arah_kebijakan/simpan', 'AdbangController\ProgKerjaController::simpanarahkeb');
    $routes->get('opd_prov', 'AdbangController\ProgKerjaController::opdprov');
});

/*---  AKHIR ROUTE PORTAL PROGRAM PRIORITAS --------------------- */


/*---  ROUTE PORTAL LRFK ADMIN --------------------- */
$routes->group('lrfkadmin', ['filter' => 'role:adminprov'], function ($routes) {
    //$routes->group('lrfkadmin',  function ($routes) {
    // $routes->get('', 'Home::maintenis');

    $routes->get('', 'Home::lrfkadmin');
    $routes->get('jadwal', 'LrfkController\AdminLrfkController::index');
    $routes->get('jadwaladmin', 'LrfkController\AdminLrfkController::jadwal');

    //Manajemen User Sitapis Admin Adbang
    $routes->get('usersitapis', 'UserController\UserSitapisController::index');
    $routes->get('manajemenuser', 'UserController\UserSitapisController::user');
    $routes->post('setpassword', 'UserController\UserSitapisController::setPassword');
    $routes->post('groupset', 'UserController\UserSitapisController::changeGroup');
    $routes->post('ubahopdprov', 'UserController\UserSitapisController::simpanubahopd');
});
$routes->group('adminprov', ['filter' => 'role:adminprov'], function ($routes) {
    $routes->get('', 'AdminAdbang\adminadbang::index');
    $routes->get('uploadapbd', 'AdminAdbang\ExcelUploadRApbd::index');
    $routes->post('uploadapbd/upload', 'AdminAdbang\ExcelUploadRApbd::upload');

    $routes->get('uploadsipd', 'AdminAdbang\ExcelUploadRSipd::index');
    $routes->post('uploadrsipd/upload', 'AdminAdbang\ExcelUploadRSipd::upload');

    $routes->get('uploadrealrup', 'AdminAdbang\ExcelUploadRealRup::index');
    $routes->post('uploadrealrup/upload', 'AdminAdbang\ExcelUploadRealRup::upload');

    $routes->get('uploadrup', 'AdminAdbang\ExcelUploadRup::index');
    $routes->post('uploadrup/upload', 'AdminAdbang\ExcelUploadRup::upload');

    $routes->get('uploadpendapatan', 'AdminAdbang\ExcelUploadPend::index');
    $routes->post('uploadpendapatan/upload', 'AdminAdbang\ExcelUploadPend::upload');

    //-------------------------------------------------------------------------------------------------
    ///Route Admin App 2026
    $routes->get('apbdopd', 'AdminAdbang\adminadbang26::index');
    $routes->get('capkin', 'AdminAdbang\adminadbang26::index');
    $routes->get('pendapatan', 'AdminAdbang\adminadbang26::pendapatan');
    $routes->get('angkasapbd', 'AdminAdbang\adminadbang26::angkasapbd');
    $routes->get('realpbj', 'AdminAdbang\adminadbang26::realpbj');
    $routes->get('ruppbj', 'AdminAdbang\adminadbang26::ruppbj');
    $routes->get('laporanapbdopd', 'AdminAdbang\adminadbang26::laporanapbdopd');
});


$routes->group('lrfkopd', ['filter' => 'role:useropdprov'], function ($routes) {
    // $routes->get('', 'Home::maintenis');
    $routes->get('', 'Home::lrfkopd');
    $routes->get('subkegiatan', 'LrfkController\OpdProvController::subkegiatan');
    $routes->get('progresrealisasi', 'LrfkController\OpdProvController::progresrealisasi');
    $routes->post('profile', 'LrfkController\OpdProvController::updateprofile');
    $routes->get('profile', 'LrfkController\OpdProvController::profile');
    $routes->get('opd', 'LrfkController\OpdProvController::index');
    $routes->get('cetak', 'LrfkController\OpdProvController::cetakPdf');
    $routes->post('simpanprogres', 'LrfkController\OpdProvController::saveprogres');
    $routes->get('kinerja', 'LrfkController\CapKinOpdController::kinerja');
    $routes->post('simpaniku', 'LrfkController\CapKinOpdController::saveindikator');
    $routes->post('simpanindisubkeg', 'LrfkController\CapKinOpdController::saveindisk');
    //data pendapatan
    $routes->get('pendapatan', 'LrfkController\PendapatanOPDController::index');
    $routes->post('simpanpendapatan', 'LrfkController\PendapatanOPDController::simpanpendapatan');


    // data p3dn
    $routes->get('pdn', 'PdnController\p3dnController::index');

    // Route Controller App 2026
    $routes->get('apbdopd', 'LrfkController\OpdProvController26::index');
    $routes->post('simpanperubahan', 'LrfkController\OpdProvController26::saveperubahan');
    $routes->get('pbj', 'LrfkController\OpdProvController26::index');
    $routes->post('simpanpendapatanapbd', 'LrfkController\OpdProvController26::simpanpendapatanapbd');
    $routes->post('simpanangkasapbd', 'LrfkController\OpdProvController26::simpanangkasapbd');

    // $routes->get('apbdopd', 'LrfkController\OpdProvController26::direct');
});

$routes->group('capkin', ['filter' => 'role:useropdprov'], function ($routes) {
    // $routes->get('', 'Home::maintenis');

    $routes->get('', 'CapKinController\CapKin::index');
    $routes->get('kegpokok', 'CapKinController\CapKin::kegpokok');
    $routes->post('simpan', 'CapKinController\CapKin::simpancapkin');
    $routes->post('simpankegpokok', 'CapKinController\CapKin::simpankegpokok');
    $routes->post('simpanrealisasikp', 'CapKinController\CapKin::simpanrealisasikp');
    $routes->post('simpandokumentasi', 'CapKinController\CapKin::simpanlokasi');

    //2026
    // $routes->get('2026', 'CapKinController\CapKin26::index');
});
$routes->group('capkin2026', ['filter' => 'role:useropdprov'], function ($routes) {
    $routes->get('', 'CapKinController\CapKin26::index');
    $routes->post('simpansubkeg', 'CapKinController\CapKin26::simpansubkeg');
    $routes->post('pilihprogram', 'CapKinController\CapKin26::pilihprogram');

    $routes->post('simpanrencanaaktifitas', 'CapKinController\CapKin26::simpanrencanaaktifitas');
    $routes->post('simpanrealisasiaktifitas', 'CapKinController\CapKin26::simpanrealisasiaktifitas');
    $routes->post('simpandokumentasi', 'CapKinController\CapKin26::simpanlokasi');
    $routes->post('simpanpermasalahanaktifitas', 'CapKinController\CapKin26::simpanpermasalahanaktifitas');
});

/*---  ROUTE DESAKU MAJU --------------------- */
$routes->get('desakumaju', 'DesaKuMajuController\Home::index');
$routes->group('desakumaju/opd', ['filter' => 'role:userdesakumaju'], function ($routes) {
    $routes->get('', 'DesaKuMajuController\OpdController::index');
    $routes->get('data', 'DesaKuMajuController\OpdController::data');
    $routes->post('simpanketerlibatan', 'DesaKuMajuController\OpdController::simpanketerlibatan');
});

/*---  AKHIR ROUTE DESAKU MAJU --------------------- */
$routes->get('dekontp', 'DekonTPController\Home::index');

/*---  AKHIR ROUTE PORTAL LRFK --------------------- */
// $routes->group('deepseek', function ($routes) { 
//     $routes->get('/', 'Deepseek::index');
//     $routes->post('ask', 'Deepseek::ask');
//     $routes->get('clear-history', 'Deepseek::clearHistory');
//     $routes->post('api/ask', 'Deepseek::apiAsk');
// });
// $routes->get('/lokasi', 'Lokasi::index');
// $routes->get('/lokasi/tambah', 'Lokasi::tambah');
// $routes->post('/lokasi/simpan', 'Lokasi::simpan');
// $routes->get('/lokasi/detail/(:num)', 'Lokasi::detail/$1');
// $routes->get('/lokasi/edit/(:num)', 'Lokasi::edit/$1');
// $routes->post('/lokasi/update/(:num)', 'Lokasi::update/$1');
// $routes->put('/lokasi/update/(:num)', 'Lokasi::update/$1');
// $routes->get('uploads/lokasi/(:any)', 'Lokasi::getImage/$1');
// $routes->delete('/lokasi/hapus/(:num)', 'Lokasi::hapus/$1');
// $routes->get('/lokasi/json', 'Lokasi::getLokasiJson');
