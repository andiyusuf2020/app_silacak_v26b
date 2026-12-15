<?= $this->extend('template/layout') ?>

<?= $this->section('styles') ?>
<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.4.0/dist/css/tabulator_bootstrap5.min.css"
    crossorigin="anonymous" />
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid py-3">
    <div id="alert-container"></div>

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2 class="h5 mb-1">Manajemen Pengguna</h2>
                <p class="text-secondary small mb-0"><?= esc($titlepage) ?></p>
            </div>
            <div class="input-group input-group-sm" style="max-width: 20rem">
                <span class="input-group-text">
                    <i class="bi bi-search" aria-hidden="true"></i>
                </span>
                <input
                    id="table-filter"
                    type="search"
                    class="form-control"
                    placeholder="Cari nama, unit, atau NIP..."
                    aria-label="Cari pengguna" />
            </div>
        </div>

        <div class="card-body">
            <div class="d-flex flex-wrap gap-2 mb-3">
                <button id="export-csv" type="button" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>
                    Export CSV
                </button>
                <button id="print-table" type="button" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-printer me-1" aria-hidden="true"></i>
                    Cetak
                </button>
            </div>
            <div id="users-table"></div>
        </div>

        <div class="card-footer text-secondary small">
            Data pengguna SiTAPIS-KAB
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('div-modal') ?>
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="form-edit-user">
                <div class="modal-header">
                    <h5 class="modal-title" id="editUserModalLabel">
                        <i class="bi bi-pencil-square me-1" aria-hidden="true"></i> Edit Nama &amp; NIP User
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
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
                        <i class="bi bi-check-lg me-1" aria-hidden="true"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script
    src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.4.0/dist/js/tabulator.min.js"
    crossorigin="anonymous"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const data = <?= $datajson ?>;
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
            const alert = document.createElement('div');
            alert.className = `alert alert-${type} alert-dismissible fade show`;
            alert.setAttribute('role', 'alert');
            alert.textContent = message;

            const closeButton = document.createElement('button');
            closeButton.type = 'button';
            closeButton.className = 'btn-close';
            closeButton.setAttribute('data-bs-dismiss', 'alert');
            closeButton.setAttribute('aria-label', 'Tutup');
            alert.append(closeButton);

            container.replaceChildren(alert);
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
                        const subUnit = escapeHtml(rowData.sub_unit || '-');
                        const nama = escapeHtml(rowData.nama || '-');
                        const nip = escapeHtml(rowData.nip || '-');
                        return `<small class="text-muted">${subUnit}</small><br>${nama}<br><small class="text-muted">NIP: ${nip}</small>`;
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
                        const active = cell.getValue() == 1;
                        const label = active ? 'Aktif' : 'NonAktif';
                        const badge = active ? 'success' : 'danger';
                        const action = active ? 'menonaktifkan' : 'mengaktifkan';
                        return `<a href="updateuser?token=${rowData.update_token_aktif}" title="Klik untuk ${action}" onclick="return confirm('Apakah Anda yakin ingin ${action} user ini?')"><span class="badge bg-${badge}">${label}</span></a>`;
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
                                <i class="bi bi-pencil-square" aria-hidden="true"></i> Edit Nama &amp; NIP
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

        editForm.addEventListener('submit', async (event) => {
            event.preventDefault();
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
                    result.message || `Data ${updatedNama} (NIP: ${updatedNip}) berhasil disimpan.`
                );
            } catch (error) {
                showModalAlert('danger', error.message || 'Terjadi kesalahan saat menyimpan data.');
            } finally {
                btnSaveUser.disabled = false;
                btnSaveUser.innerHTML = originalBtnHtml;
            }
        });

        document.getElementById('table-filter').addEventListener('input', (event) => {
            const value = event.target.value;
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

        document.getElementById('export-csv').addEventListener('click', () => table.download('csv', 'users.csv'));
        document.getElementById('print-table').addEventListener('click', () => table.print(false, true));
    });
</script>
<?= $this->endSection() ?>
