<!doctype html>
<html lang="en">

<head>
    <script>
        (function(w, i, g) {
            w[g] = w[g] || [];
            if (typeof w[g].push == 'function') w[g].push(i)
        })
        (window, 'GTM-WHH7CJ83', 'google_tags_first_party');
    </script>
    <script>
        (function(w, d, s, l) {
            w[l] = w[l] || [];
            (function() {
                w[l].push(arguments);
            })('set', 'developer_id.dYzg1YT', true);
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s);
            j.async = true;
            j.src = '/wzrt/';
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer');
    </script>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="csrf-token-name" content="<?= csrf_token() ?>">
    <meta name="csrf-token-value" content="<?= csrf_hash() ?>">
    <title>SiTAPIS-KAB | Data User </title>

    <!--begin::Theme Init (prevents flash of incorrect theme on load, #6043)-->
    <script>
        (() => {
            'use strict';
            const root = document.documentElement;

            if (root.getAttribute('data-lte-color-mode') === 'off') {
                return;
            }

            const STORAGE_KEY = 'lte-theme';
            let stored = null;
            try {
                stored = localStorage.getItem(STORAGE_KEY);
            } catch {
                // localStorage may be unavailable.
            }
            const authored = root.getAttribute('data-bs-theme');
            let resolved = 'light';
            if (stored === 'dark' || stored === 'light') {
                resolved = stored;
            } else if (authored === 'dark' || authored === 'light') {
                resolved = authored;
            } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
                resolved = 'dark';
            }
            root.setAttribute('data-bs-theme', resolved);
            root.style.colorScheme = resolved;
            if (resolved !== authored) {
                root.setAttribute('data-lte-theme-resolved', '');
            }
        })();
    </script>
    <!--end::Theme Init-->

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="AdminLTE 4 | Data Tables" />
    <meta name="author" content="ColorlibHQ" />
    <meta
        name="description"
        content="AdminLTE is a free Bootstrap 5 admin dashboard template with almost 50 example pages, built with vanilla JS and designed with accessibility in mind." />
    <meta
        name="keywords"
        content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel" />
    <!--end::Primary Meta Tags-->

    <!--begin::Accessibility Features-->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="<?= base_url() ?>dist_v4/css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
        integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
        crossorigin="anonymous"
        media="print"
        onload="this.media = 'all'" />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
        crossorigin="anonymous" />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
        crossorigin="anonymous" />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="<?= base_url() ?>dist_v4/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.4.0/dist/css/tabulator_bootstrap5.min.css"
        crossorigin="anonymous" />
    <script data-cfasync="false" nonce="3a408718-bcc3-4fe8-ad91-641bef2a4679">
        try {
            (function(w, d) {
                ! function(W, X, Y, Z) {
                    if (W.zaraz) console.error("zaraz is loaded twice");
                    else {
                        W[Y] = W[Y] || {};
                        W[Y].executed = [];
                        W.zaraz = {
                            deferred: [],
                            listeners: []
                        };
                        W.zaraz._v = "20";
                        W.zaraz._n = "3a408718-bcc3-4fe8-ad91-641bef2a4679";
                        W.zaraz.q = [];
                        W.zaraz._f = function($) {
                            return async function() {
                                var ba = Array.prototype.slice.call(arguments);
                                W.zaraz.q.push({
                                    m: $,
                                    a: ba
                                })
                            }
                        };
                        for (const bb of ["track", "set", "debug"]) W.zaraz[bb] = W.zaraz._f(bb);
                        W.zaraz.init = () => {
                            var bc = X.getElementsByTagName(Z)[0],
                                bd = X.createElement(Z),
                                be = X.getElementsByTagName("title")[0];
                            be && (W[Y].t = X.getElementsByTagName("title")[0].text);
                            W[Y].x = Math.random();
                            W[Y].w = W.screen.width;
                            W[Y].h = W.screen.height;
                            W[Y].j = W.innerHeight;
                            W[Y].e = W.innerWidth;
                            W[Y].l = W.location.href;
                            W[Y].r = X.referrer;
                            W[Y].k = W.screen.colorDepth;
                            W[Y].n = X.characterSet;
                            W[Y].o = (new Date).getTimezoneOffset();
                            if (W.dataLayer)
                                for (const bf of Object.entries(Object.entries(dataLayer).reduce((bg, bh) => ({
                                        ...bg[1],
                                        ...bh[1]
                                    }), {}))) zaraz.set(bf[0], bf[1], {
                                    scope: "page"
                                });
                            W[Y].q = [];
                            for (; W.zaraz.q.length;) {
                                const bi = W.zaraz.q.shift();
                                W[Y].q.push(bi)
                            }
                            bd.defer = !0;
                            for (const bj of [localStorage, sessionStorage]) Object.keys(bj || {}).filter(bl => bl.startsWith("_zaraz_")).forEach(bk => {
                                try {
                                    W[Y]["z_" + bk.slice(7)] = JSON.parse(bj.getItem(bk))
                                } catch {
                                    W[Y]["z_" + bk.slice(7)] = bj.getItem(bk)
                                }
                            });
                            bd.referrerPolicy = "origin";
                            bd.src = "/cdn-cgi/zaraz/s.js?z=" + btoa(encodeURIComponent(JSON.stringify(W[Y])));
                            bc.parentNode.insertBefore(bd, bc)
                        };
                        ["complete", "interactive"].includes(X.readyState) ? zaraz.init() : W.addEventListener("DOMContentLoaded", zaraz.init)
                    }
                }(w, d, "zarazData", "script");
                window.zaraz._p = async mU => new Promise(mV => {
                    if (mU) {
                        mU.e && mU.e.forEach(mW => {
                            try {
                                const mX = d.querySelector("script[nonce]"),
                                    mY = mX?.nonce || mX?.getAttribute("nonce"),
                                    mZ = d.createElement("script");
                                mY && (mZ.nonce = mY);
                                mZ.innerHTML = mW;
                                mZ.onload = () => {
                                    d.head.removeChild(mZ)
                                };
                                d.head.appendChild(mZ)
                            } catch (m$) {
                                console.error(`Error executing script: ${mW}\n`, m$)
                            }
                        });
                        Promise.allSettled((mU.f || []).map(na => fetch(na[0], na[1])))
                    }
                    mV()
                });
                zaraz._p({
                    "e": ["(function(w,d){})(window,document)"]
                });
            })(window, document)
        } catch (e) {
            throw fetch("/cdn-cgi/zaraz/t"), e;
        };
    </script>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <!--begin::Header-->
        <?php echo view('template/_part/nav'); ?>
        <!--end::Header-->

        <!--begin::Sidebar-->
        <?php
        $wilayah = session()->get('wilayah');
        $groupuser = session()->get('groupuser');
        $groupmenu = session()->get('groupmenu');
        if (!($wilayah != null || $groupuser != null || $groupmenu != null)) {
            return redirect()->to(base_url('logout'));
        }
        if (!($wilayah != '' || $groupuser != '' || $groupmenu != '')) {
            return redirect()->to(base_url('logout'));
        }

        if ($wilayah == 'tanggamus' && $groupuser == 'Adminadbang') {
            echo view('template/_part/menukabtanggamus/menuadminadbang');
        }
        if ($wilayah == 'tanggamus' && $groupuser == 'skpdkab') {
            echo view('template/_part/menukabtanggamus/menuopdkab');
        }
        if ($wilayah == 'lampungutara' && $groupuser == 'skpdkab') {
            echo view('template/_part/menukabtanggamus/menuopdkab');
        }
        if ($wilayah == 'lampungutara' && $groupuser == 'Adminadbang') {
            echo view('template/_part/menukabtanggamus/menuadminadbang');
        }
        if ($wilayah == 'lampungselatan' && $groupuser == 'skpdkab') {
            echo view('template/_part/menukabtanggamus/menuopdkab');
        }
        if ($wilayah == 'lampungselatan' && $groupuser == 'Adminadbang') {
            echo view('template/_part/menukabtanggamus/menuadminadbang');
        }
        if ($wilayah == 'tulangbawangbarat' && $groupuser == 'skpdkab') {
            echo view('template/_part/menukabtanggamus/menuopdkab');
        }
        if ($wilayah == 'tulangbawangbarat' && $groupuser == 'Adminadbang') {
            echo view('template/_part/menukabtanggamus/menuadminadbang');
        }
        if ($wilayah == 'mesuji' && $groupuser == 'skpdkab') {
            echo view('template/_part/menukabtanggamus/menuopdkab');
        }
        if ($wilayah == 'mesuji' && $groupuser == 'Adminadbang') {
            echo view('template/_part/menukabtanggamus/menuadminadbang');
        }
        if ($wilayah == 'waykanan' && $groupuser == 'skpdkab') {
            echo view('template/_part/menukabtanggamus/menuopdkab');
        }
        if ($wilayah == 'waykanan' && $groupuser == 'Adminadbang') {
            echo view('template/_part/menukabtanggamus/menuadminadbang');
        }
        if ($wilayah == 'tulangbawang' && $groupuser == 'skpdkab') {
            echo view('template/_part/menukabtanggamus/menuopdkab');
        }
        if ($wilayah == 'tulangbawang' && $groupuser == 'Adminadbang') {
            echo view('template/_part/menukabtanggamus/menuadminadbang');
        }
        if ($wilayah == 'lampungtimur' && $groupuser == 'skpdkab') {
            echo view('template/_part/menukabtanggamus/menuopdkab');
        }
        if ($wilayah == 'lampungtimur' && $groupuser == 'Adminadbang') {
            echo view('template/_part/menukabtanggamus/menuadminadbang');
        }
        if ($wilayah == 'metro' && $groupuser == 'skpdkab') {
            echo view('template/_part/menukabtanggamus/menuopdkab');
        }
        if ($wilayah == 'metro' && $groupuser == 'Adminadbang') {
            echo view('template/_part/menukabtanggamus/menuadminadbang');
        }
        if ($wilayah == 'lampungtengah' && $groupuser == 'skpdkab') {
            echo view('template/_part/menukabtanggamus/menuopdkab');
        }
        if ($wilayah == 'lampungtengah' && $groupuser == 'Adminadbang') {
            echo view('template/_part/menukabtanggamus/menuadminadbang');
        }
        if ($wilayah == 'pesisirbarat' && $groupuser == 'skpdkab') {
            echo view('template/_part/menukabtanggamus/menuopdkab');
        }
        if ($wilayah == 'pesisirbarat' && $groupuser == 'Adminadbang') {
            echo view('template/_part/menukabtanggamus/menuadminadbang');
        }
        ?>
        <!--end::Sidebar-->

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-9">
                            <h3 class="mb-0"><?= $titlepage ?></h3>
                        </div>
                        <div class="col-sm-3">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb float-sm-end">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page"><?= $groupuser ?></li>
                                </ol>
                                <ol class="breadcrumb float-sm-end">
                                    <?php $tahunX = session()->get('tahun') ?>
                                    <button type="button" class="btn btn-outline-primary mb-2"><?= esc($tahunX) ?></button>
                                    <?php if ($groupuser == 'useropdprov') { ?>
                                        <button type="button" class="btn btn-outline-success mb-2"> <a href="<?= base_url('lrfkopd'); ?>" class="nav-link">LRFK</a> </button>
                                        <button type="button" class="btn btn-outline-info mb-2"><a href="<?= base_url('capkin'); ?>" class="nav-link">CAPKIN</a></button>
                                    <?php } ?>
                                    <?php if ($groupuser == 'superadmin') { ?>
                                        <button type="button" class="btn btn-outline-success mb-2"> <a href="<?= base_url('lrfkadmin'); ?>" class="nav-link">ADMIN</a> </button>
                                    <?php } ?>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div id="alert-container"></div>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Users</h3>
                            <div class="card-tools">
                                <div class="input-group input-group-sm" style="width: 16rem">
                                    <span class="input-group-text">
                                        <i class="bi bi-search" aria-hidden="true"></i>
                                    </span>
                                    <input
                                        id="table-filter"
                                        type="search"
                                        class="form-control"
                                        placeholder="Filter rows&hellip;"
                                        aria-label="Filter rows" />
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="d-flex gap-2 mb-3">
                                <button id="export-csv" type="button" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>
                                    Export CSV
                                </button>
                                <button id="print-table" type="button" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-printer me-1" aria-hidden="true"></i>
                                    Print
                                </button>
                            </div>
                            <div id="users-table"></div>
                        </div>
                        <div class="card-footer text-secondary small">
                            Powered by
                            <a href="https://adbang.lampungprov.go.id/sitapis-kab" target="_blank" rel="noopener">SiTAPIS-KAB</a>
                            &mdash; Biro Administrasi Pembangunan Setda Provinsi Lampung.
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!--begin::Modal Edit Nama & NIP-->
        <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="form-edit-user">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editUserModalLabel">
                                <i class="bi bi-pencil-square me-1"></i> Edit Nama &amp; NIP User
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="edit-user-id" name="id">
                            <input type="hidden" id="edit-token" name="token">

                            <div class="alert alert-light border py-2 mb-3 small">
                                <div><strong>Username:</strong> <span id="info-username">-</span></div>
                                <div><strong>SKPD / Unit:</strong> <span id="info-subunit">-</span></div>
                            </div>

                            <div class="mb-3">
                                <label for="edit-nama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit-nama" name="nama" placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="mb-3">
                                <label for="edit-nip" class="form-label fw-semibold">NIP</label>
                                <input type="text" class="form-control" id="edit-nip" name="nip" placeholder="Contoh: 198501012010011001" maxlength="30">
                                <div class="form-text">Kosongkan atau isi <code>-</code> jika belum memiliki NIP.</div>
                            </div>

                            <div id="modal-alert" class="d-none"></div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary" id="btn-save-user">
                                <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!--end::Modal Edit Nama & NIP-->

        <!--begin::Footer-->
        <footer class="app-footer">
            <div class="float-end d-none d-sm-inline">Anything you want</div>
            <strong>
                Copyright &copy; 2019-2026&nbsp;
                <a href="https://adbang.lampungprov.go.id" class="text-decoration-none">Biro Adbang Prov.Lampung</a>.
            </strong>
            All rights reserved.
        </footer>
        <!--end::Footer-->
    </div>

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
        src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
        crossorigin="anonymous"></script>
    <!--end::Third Party Plugin(OverlayScrollbars)-->
    <!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
        src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        crossorigin="anonymous"></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)-->
    <!--begin::Required Plugin(Bootstrap 5)-->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
        crossorigin="anonymous"></script>
    <!--end::Required Plugin(Bootstrap 5)-->
    <!--begin::Required Plugin(AdminLTE)-->
    <script src="<?= base_url() ?>dist_v4/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->

    <script>
        const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
        const Default = {
            scrollbarTheme: 'os-theme-light',
            scrollbarAutoHide: 'leave',
            scrollbarClickScroll: true,
        };
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
            const isMobile = window.innerWidth <= 992;

            if (
                sidebarWrapper &&
                OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
                !isMobile
            ) {
                OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                    scrollbars: {
                        theme: Default.scrollbarTheme,
                        autoHide: Default.scrollbarAutoHide,
                        clickScroll: Default.scrollbarClickScroll,
                    },
                });
            }
        });
    </script>

    <script>
        (() => {
            'use strict';
            const mode = () =>
                document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light';
            globalThis.Apex ||= {};
            const apex = globalThis.Apex;
            apex.theme = {
                mode: mode()
            };
            apex.chart = Object.assign(apex.chart || {}, {
                background: 'transparent'
            });
            new MutationObserver(() => {
                const next = mode();
                apex.theme = {
                    mode: next
                };
                const instances = apex._chartInstances || [];
                for (const {
                        chart
                    }
                    of instances) {
                    chart.updateOptions({
                        theme: {
                            mode: next
                        }
                    }, false, false);
                }
            }).observe(document.documentElement, {
                attributes: true,
                attributeFilter: ['data-bs-theme'],
            });
        })();
    </script>

    <script
        src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.4.0/dist/js/tabulator.min.js"
        crossorigin="anonymous"></script>
    <script>
        const statusBadge = (cell) => {
            const value = cell.getValue();
            const map = {
                Active: 'success',
                Invited: 'info',
                Suspended: 'secondary'
            };
            const color = map[value] || 'secondary';
            return `<span class="badge text-bg-${color}">${value}</span>`;
        };

        document.addEventListener('DOMContentLoaded', () => {
            const data = <?php echo $datajson; ?>;
            let selectedRow = null;

            let csrfName = document.querySelector('meta[name="csrf-token-name"]')?.content || '';
            let csrfHash = document.querySelector('meta[name="csrf-token-value"]')?.content || '';

            const modalEl = document.getElementById('editUserModal');
            const editModal = new bootstrap.Modal(modalEl);
            const editForm = document.getElementById('form-edit-user');
            const modalAlert = document.getElementById('modal-alert');
            const btnSaveUser = document.getElementById('btn-save-user');

            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = text ?? '';
                return div.innerHTML;
            }

            function showPageAlert(type, message) {
                const container = document.getElementById('alert-container');
                container.innerHTML = `
                    <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
            }

            function showModalAlert(type, message) {
                modalAlert.className = `alert alert-${type} py-2 small`;
                modalAlert.textContent = message;
                modalAlert.classList.remove('d-none');
            }

            function hideModalAlert() {
                modalAlert.classList.add('d-none');
                modalAlert.textContent = '';
            }

            function updateCsrfToken(newName, newHash) {
                if (newName) csrfName = newName;
                if (newHash) {
                    csrfHash = newHash;
                    const metaVal = document.querySelector('meta[name="csrf-token-value"]');
                    if (metaVal) metaVal.content = newHash;
                }
            }

            // Buka modal dan isi data sesuai user yang dipilih
            window.openEditUserModal = function(rowId) {
                const row = table.getRow(rowId);
                if (!row) return;

                selectedRow = row;
                const rowData = row.getData();

                hideModalAlert();
                document.getElementById('edit-user-id').value = rowData.id ?? '';
                document.getElementById('edit-token').value = rowData.update_token_profileuser ?? rowData.update_token_aktif ?? '';
                document.getElementById('info-username').textContent = rowData.username || '-';
                document.getElementById('info-subunit').textContent = rowData.sub_unit || '-';
                document.getElementById('edit-nama').value = (rowData.nama && rowData.nama !== '-') ? rowData.nama : '';
                document.getElementById('edit-nip').value = (rowData.nip && rowData.nip !== '-') ? rowData.nip : '';

                editModal.show();
                modalEl.addEventListener('shown.bs.modal', () => {
                    document.getElementById('edit-nama').focus();
                }, {
                    once: true
                });
            };

            const table = new Tabulator('#users-table', {
                data: data,
                index: 'id',
                layout: 'fitColumns',
                pagination: true,
                paginationSize: 10,
                paginationSizeSelector: [10, 25, 50, 100],
                movableColumns: true,
                columns: [{
                        title: '#',
                        field: 'no',
                        width: 60,
                        headerSort: true
                    },
                    {
                        title: 'Nama User & Email terdaftar',
                        field: 'username',
                        headerFilter: 'input',
                        formatter: function(cell) {
                            const rowData = cell.getRow().getData();
                            const username = escapeHtml(rowData.username || '-');
                            const email = escapeHtml(rowData.email || '-');
                            return `Username: <strong>${username}</strong><br><small class="text-muted">Email: ${email}</small>`;
                        }
                    },
                    {
                        title: 'Nama SKPD, Nama Lengkap & NIP',
                        field: 'nama',
                        headerFilter: 'input',
                        formatter: function(cell) {
                            const rowData = cell.getRow().getData();
                            const sub_unit = escapeHtml(rowData.sub_unit || '-');
                            const nama = escapeHtml(rowData.nama || '-');
                            const nip = escapeHtml(rowData.nip || '-');
                            return `<small class="text-muted">${sub_unit}</small><br>${nama}<br><small class="text-muted">NIP: ${nip}</small>`;
                        }
                    },
                    {
                        title: 'Role',
                        field: 'group_name',
                        headerFilter: 'list',
                        headerFilterParams: {
                            values: ['', 'Adminadbang', 'skpdkab']
                        },
                        width: 120,
                    },
                    {
                        title: 'Status',
                        field: 'active',
                        formatter: function(cell) {
                            const rowData = cell.getRow().getData();
                            const value = cell.getValue();

                            if (value == 1) {
                                return `<a href="updateuser?token=${rowData.update_token_aktif}" 
                                title="Klik untuk menonaktifkan" 
                                onclick="return confirm('Apakah Anda yakin ingin menonaktifkan user ini?')">
                                    <span class="badge bg-success">Aktif</span>
                                </a>`;
                            } else {
                                return `<a href="updateuser?token=${rowData.update_token_aktif}" 
                                title="Klik untuk mengaktifkan" 
                                onclick="return confirm('Apakah Anda yakin ingin mengaktifkan user ini?')">
                                    <span class="badge bg-danger">NonAktif</span>
                                </a>`;
                            }
                        },
                        headerFilter: 'list',
                        headerFilterParams: {
                            values: {
                                '': 'Semua',
                                '1': 'Aktif',
                                '0': 'Non Aktif'
                            }
                        },
                        width: 130,
                        hozAlign: 'center',
                    },
                    {
                        title: 'Joined',
                        field: 'created_at',
                        sorter: 'date',
                        width: 130,
                        formatter: 'textarea'
                    },
                    {
                        title: 'Actions',
                        field: 'id',
                        hozAlign: 'center',
                        width: 195,
                        formatter: function(cell) {
                            const rowData = cell.getRow().getData();
                            const editBtn = `
                                <button type="button" class="btn btn-sm btn-success mb-1" onclick="openEditUserModal('${rowData.id}')">
                                    <i class="bi bi-pencil-square"></i> Edit Nama &amp; NIP
                                </button><br>
                            `;

                            if (rowData.groupuser == 'skpdkab') {
                                return `
                                    <a href="updateuser?token=${rowData.update_token_passuser}" class="btn btn-sm btn-warning">Update Password</a><br>
                                `;
                            }
                            if (rowData.groupuser == 'Adminadbang' || rowData.groupuser == 'superadmin') {
                                return `
                                    ${editBtn}
                                    <a href="updateuser?token=${rowData.update_token_groupuser}" class="btn btn-sm btn-primary mb-1">Update Role</a><br>
                                    <a href="updateuser?token=${rowData.update_token_opduser}" class="btn btn-sm btn-info mb-1">Update OPD</a><br>
                                    <a href="updateuser?token=${rowData.update_token_passuser}" class="btn btn-sm btn-warning mb-1">Update Password</a><br>
                                    <a href="updateuser?token=${rowData.update_token_hapus}" class="btn btn-sm btn-danger">Delete</a>
                                `;
                            }
                            return editBtn;
                        }
                    }
                ],
            });

            // Fungsi simpan perubahan Nama & NIP via AJAX POST
            editForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                hideModalAlert();

                const id = document.getElementById('edit-user-id').value.trim();
                const token = document.getElementById('edit-token').value.trim();
                const nama = document.getElementById('edit-nama').value.trim();
                const nipRaw = document.getElementById('edit-nip').value.trim();
                const nipClean = (nipRaw === '' || nipRaw === '-') ? '-' : nipRaw;

                if (!id) {
                    showModalAlert('danger', 'ID user tidak valid.');
                    return;
                }
                if (!nama) {
                    showModalAlert('danger', 'Nama lengkap wajib diisi.');
                    return;
                }

                btnSaveUser.disabled = true;
                const originalBtnHtml = btnSaveUser.innerHTML;
                btnSaveUser.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...';

                try {
                    const formData = new URLSearchParams();
                    formData.append('id', id);
                    formData.append('token', token);
                    formData.append('nama', nama);
                    formData.append('nip', nipRaw);

                    if (csrfName && csrfHash) {
                        formData.append(csrfName, csrfHash);
                    }

                    const headers = {
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                        'X-Requested-With': 'XMLHttpRequest'
                    };
                    if (csrfHash) {
                        headers['X-CSRF-TOKEN'] = csrfHash;
                    }

                    const response = await fetch("<?= base_url(esc($wilayah) . '/' . esc($groupuser) . '/updateuser/simpan-profil-nip') ?>", {
                        method: 'POST',
                        headers: headers,
                        body: formData.toString()
                    });

                    const result = await response.json().catch(() => ({}));

                    // Perbarui CSRF token jika dikembalikan oleh server
                    if (result.csrfName || result.csrfHash) {
                        updateCsrfToken(result.csrfName, result.csrfHash);
                    }

                    if (!response.ok || result.status === false) {
                        throw new Error(result.message || 'Gagal menyimpan perubahan data user.');
                    }

                    const updatedNama = result.data?.nama ?? nama;
                    const updatedNip = result.data?.nip ?? nipClean;

                    if (selectedRow) {
                        selectedRow.update({
                            nama: updatedNama,
                            nip: updatedNip
                        });
                    }

                    editModal.hide();
                    showPageAlert(
                        'success',
                        result.message || `Data <strong>${escapeHtml(updatedNama)}</strong> (NIP: ${escapeHtml(updatedNip)}) berhasil disimpan.`
                    );
                } catch (err) {
                    showModalAlert('danger', err.message || 'Terjadi kesalahan saat menyimpan data.');
                } finally {
                    btnSaveUser.disabled = false;
                    btnSaveUser.innerHTML = originalBtnHtml;
                }
            });

            document.getElementById('table-filter').addEventListener('input', (e) => {
                const value = e.target.value;
                if (value) {
                    table.setFilter([
                        [{
                                field: 'nama',
                                type: 'like',
                                value: value
                            },
                            {
                                field: 'sub_unit',
                                type: 'like',
                                value: value
                            },
                            {
                                field: 'nip',
                                type: 'like',
                                value: value
                            },
                        ],
                    ]);
                } else {
                    table.clearFilter();
                }
            });

            document
                .getElementById('export-csv')
                .addEventListener('click', () => table.download('csv', 'users.csv'));
            document
                .getElementById('print-table')
                .addEventListener('click', () => table.print(false, true));
        });
    </script>
    <script type="module" src="https://static.cloudflareinsights.com/beacon.min.js/v31edd6df95cf4e85bb4c19e7a9bdbcba1788362987495" integrity="sha512-iIg7k2xntmwu6/uSb5tpc/hySgZc4eoL31yB29W6tJFo2akwjPWcEqnCEdJvGexCL0KEQwVYv5BlowfhVz26hg==" data-cf-beacon='{"version":"2024.11.0","token":"2437d112162f4ec4b63c3ca0eb38fb20","r":1,"spa":2}' crossorigin="anonymous"></script>
</body>

</html>