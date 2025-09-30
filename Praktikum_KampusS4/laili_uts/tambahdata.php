<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Jastip (Jasa Titip)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: #f8f9fa;
            min-height: 100vh;
            padding-top: 40px;
            padding-bottom: 40px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            max-width: 900px;
        }
        .form-header {
            font-weight: 700;
            color:#f9c4d2;
            margin-bottom: 1.5rem;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .table thead {
            background-color: #f9c4d2;
            color: white;
        }
        .btn-sm {
            min-width: 60px;
        }
        .search-input {
            max-width: 300px;
        }
        .form-control:focus {
            box-shadow: 0 0 5px #f9c4d2;
            border-color: #f9c4d2;
        }
        .footer-text {
            margin-top: 40px;
            text-align: center;
            color: #6c757d;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <section id="portfolio">
    <section id="favorite" class="py-5">
    <div class="container bg-white p-4 shadow rounded">
        <form id="jastipForm" class="row g-3 needs-validation" novalidate>
            <div class="col-md-6">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" placeholder="Nama lengkap" required />
                <div class="invalid-feedback">Nama harus diisi.</div>
            </div>
            <div class="col-md-6">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" class="form-control" id="tanggal" required />
                <div class="invalid-feedback">Tanggal harus diisi.</div>
            </div>
            <div class="col-md-6">
                <label for="domisili" class="form-label">Domisili</label>
                <input type="text" class="form-control" id="domisili" placeholder="Kota/Kabupaten" required />
                <div class="invalid-feedback">Domisili harus diisi.</div>
            </div>
            <div class="col-md-6">
                <label for="barang" class="form-label">Barang yang mau dijastip</label>
                <input type="text" class="form-control" id="barang" placeholder="Deskripsi barang" required />
                <div class="invalid-feedback">Deskripsi barang harus diisi.</div>
            </div>
            <div class="col-md-6">
                <label for="nomerWA" class="form-label">Nomer WA yang bisa dihubungi</label>
                <input type="tel" class="form-control" id="nomerWA" placeholder="08xxxxxxxxxx" pattern="^08[0-9]{8,12}$" required />
                <div class="invalid-feedback">Nomer WA harus valid dan dimulai dengan 08.</div>
            </div>
            <div class="col-md-6 d-flex align-items-end justify-content-end">
                <button type="submit" class="button" id="submitBtn">Tambah</button>
                <button type="button" class="btn btn-secondary ms-2 d-none" id="cancelEditBtn">Batal</button>
            </div>
        </form>

        <hr class="my-4" />

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Daftar Jastip</h5>
            <input type="text" id="searchInput" class="form-control search-input" placeholder="Pencarian..." aria-label="Pencarian" />
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Domisili</th>
                        <th>Barang</th>
                        <th>Nomer WA</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="jastipList">
                    <!-- Data entries will appear here -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        (() => {
            'use strict';

            const form = document.getElementById('jastipForm');
            const submitBtn = document.getElementById('submitBtn');
            const cancelEditBtn = document.getElementById('cancelEditBtn');
            const searchInput = document.getElementById('searchInput');
            const jastipList = document.getElementById('jastipList');

            // Input fields references
            const inputFields = {
                nama: document.getElementById('nama'),
                tanggal: document.getElementById('tanggal'),
                domisili: document.getElementById('domisili'),
                barang: document.getElementById('barang'),
                nomerWA: document.getElementById('nomerWA')
            };

            // Data storage in memory
            let entries = [];
            let editIndex = null;

            // Form validation bootstrap style
            form.addEventListener('submit', e => {
                e.preventDefault();
                if (!form.checkValidity()) {
                    e.stopPropagation();
                    form.classList.add('was-validated');
                    return;
                }
                if (editIndex === null) {
                    addEntry();
                } else {
                    updateEntry();
                }
            });

            cancelEditBtn.addEventListener('click', () => {
                clearForm();
            });

            searchInput.addEventListener('input', () => {
                renderList(getFilteredEntries());
            });

            function addEntry() {
                const newEntry = {
                    nama: inputFields.nama.value.trim(),
                    tanggal: inputFields.tanggal.value,
                    domisili: inputFields.domisili.value.trim(),
                    barang: inputFields.barang.value.trim(),
                    nomerWA: inputFields.nomerWA.value.trim()
                };
                entries.push(newEntry);
                clearForm();
                renderList(entries);
            }

            function updateEntry() {
                if (editIndex !== null && entries[editIndex]) {
                    entries[editIndex] = {
                        nama: inputFields.nama.value.trim(),
                        tanggal: inputFields.tanggal.value,
                        domisili: inputFields.domisili.value.trim(),
                        barang: inputFields.barang.value.trim(),
                        nomerWA: inputFields.nomerWA.value.trim()
                    };
                    clearForm();
                    renderList(entries);
                }
            }

            function clearForm() {
                form.reset();
                form.classList.remove('was-validated');
                editIndex = null;
                submitBtn.textContent = 'Tambah';
                cancelEditBtn.classList.add('d-none');
            }

            function editEntry(index) {
                const entry = entries[index];
                if (!entry) return;
                for (let key in inputFields) {
                    inputFields[key].value = entry[key];
                }
                editIndex = index;
                submitBtn.textContent = 'Simpan';
                cancelEditBtn.classList.remove('d-none');
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }

            function deleteEntry(index) {
                if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                    entries.splice(index, 1);
                    if (editIndex === index) {
                        clearForm();
                    } else if (editIndex !== null && editIndex > index) {
                        editIndex--;
                    }
                    renderList(entries);
                }
            }

            function getFilteredEntries() {
                const query = searchInput.value.trim().toLowerCase();
                if (!query) return entries;
                return entries.filter(e => 
                    e.nama.toLowerCase().includes(query) ||
                    e.tanggal.includes(query) ||
                    e.domisili.toLowerCase().includes(query) ||
                    e.barang.toLowerCase().includes(query) ||
                    e.nomerWA.includes(query)
                );
            }

            function renderList(list) {
                jastipList.innerHTML = '';

                if (list.length === 0) {
                    jastipList.innerHTML = `
                        <tr>
                            <td colspan="6" class="text-center text-muted">Data tidak ditemukan.</td>
                        </tr>
                    `;
                    return;
                }

                list.forEach((entry, index) => {
                    const tr = document.createElement('tr');

                    tr.innerHTML = `
                        <td>${escapeHtml(entry.nama)}</td>
                        <td>${entry.tanggal}</td>
                        <td>${escapeHtml(entry.domisili)}</td>
                        <td>${escapeHtml(entry.barang)}</td>
                        <td>${escapeHtml(entry.nomerWA)}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-primary me-2" title="Edit" aria-label="Edit entry" data-index="${index}">Edit</button>
                            <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Delete entry" data-index="${index}">Hapus</button>
                        </td>
                    `;

                    jastipList.appendChild(tr);
                });

                // Attach event listeners for edit and delete buttons
                jastipList.querySelectorAll('button').forEach(button => {
                    button.addEventListener('click', e => {
                        const idx = parseInt(e.currentTarget.getAttribute('data-index'), 10);
                        if (e.currentTarget.textContent.toLowerCase().includes('edit')) {
                            editEntry(idx);
                        } else {
                            deleteEntry(idx);
                        }
                    });
                });
            }

            // Escape HTML to prevent injection in text
            function escapeHtml(text) {
                return text
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;")
                    .replace(/"/g, "&quot;")
                    .replace(/'/g, "&#039;");
            }

            // Initial render empty
            renderList(entries);

        })();
    </script>
</section>
</section>
</body>
</html>

    