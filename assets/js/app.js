(function () {
    'use strict';

    function initDataTables() {
        if (typeof window.jQuery === 'undefined' || typeof window.jQuery.fn.DataTable === 'undefined') {
            return;
        }

        var $ = window.jQuery;
        var storageKey = 'dtPanjang:' + window.location.pathname;

        $('.datatable').each(function () {
            var $table = $(this);
            var attrLength = parseInt($table.attr('data-dt-length'), 10);
            var savedLength = parseInt(window.localStorage.getItem(storageKey), 10);
            var defaultLength = !isNaN(savedLength) && savedLength > 0
                ? savedLength
                : (!isNaN(attrLength) && attrLength > 0 ? attrLength : 10);

            var hasNoColumn = $.trim($table.find('thead th').first().text()).toLowerCase() === 'no';
            var hasAksiColumn = $.trim($table.find('thead th').last().text()).toLowerCase() === 'aksi';
            var columnDefs = [];

            if (hasNoColumn) {
                columnDefs.push({ targets: 0, orderable: false, searchable: false });
            }
            if (hasAksiColumn) {
                columnDefs.push({ targets: -1, orderable: false, searchable: false });
            }

            var dt = $table.DataTable({
                responsive: true,
                pageLength: defaultLength,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                order: hasNoColumn ? [[1, 'desc']] : [],
                columnDefs: columnDefs,
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ entri',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data tersedia',
                    infoFiltered: '(disaring dari _MAX_ total data)',
                    zeroRecords: 'Tidak ada data yang cocok',
                    paginate: {
                        previous: '<',
                        next: '>'
                    }
                }
            });

            if (hasNoColumn) {
                dt.on('order.dt search.dt draw.dt', function () {
                    var info = dt.page.info();
                    dt.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, idx) {
                        cell.innerHTML = (info.start + idx + 1);
                    });
                }).draw();
            }

            $table.on('length.dt', function (e, settings, len) {
                if (len > 0) {
                    window.localStorage.setItem(storageKey, String(len));
                }
            });
        });
    }

    function initPasswordToggles() {
        document.addEventListener('click', function (event) {
            var btn = event.target.closest('[data-toggle-password]');
            if (!btn) {
                return;
            }
            var targetId = btn.getAttribute('data-toggle-password');
            var input = document.getElementById(targetId);
            if (!input) {
                return;
            }
            var isPassword = input.getAttribute('type') === 'password';
            input.setAttribute('type', isPassword ? 'text' : 'password');
            btn.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
            btn.textContent = isPassword ? 'Sembunyi' : 'Lihat';
        });
    }

    function initSidebarToggle() {
        var toggleBtn = document.getElementById('sidebarToggleBtn');
        var sidebar = document.getElementById('appSidebar');
        if (!toggleBtn || !sidebar) {
            return;
        }
        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('is-open');
        });
    }

    function initConfirmForms() {
        document.addEventListener('submit', function (event) {
            var form = event.target;
            var msg = form.getAttribute('data-confirm');
            if (msg && !window.confirm(msg)) {
                event.preventDefault();
            }
        });
    }

    function initAiSuggest() {
        var btn = document.getElementById('btnAiSuggest');
        if (!btn) {
            return;
        }

        btn.addEventListener('click', function () {
            var deskripsiInput = document.getElementById('deskripsi');
            var jenisSelect = document.getElementById('jenis');
            var kategoriSelect = document.getElementById('kategori_id');
            var sumberInput = document.getElementById('sumber_input');
            var hintEl = document.getElementById('aiSuggestHint');
            var csrfNameEl = document.getElementById('aiCsrfName');
            var csrfHashEl = document.getElementById('aiCsrfHash');

            var deskripsi = deskripsiInput ? deskripsiInput.value.trim() : '';
            if (deskripsi === '') {
                if (hintEl) {
                    hintEl.textContent = 'Isi deskripsi transaksi terlebih dahulu.';
                }
                return;
            }

            btn.disabled = true;
            btn.textContent = 'Memproses...';

            var body = new URLSearchParams();
            body.append('deskripsi', deskripsi);
            body.append('jenis', jenisSelect ? jenisSelect.value : 'pengeluaran');
            if (csrfNameEl && csrfHashEl) {
                body.append(csrfNameEl.value, csrfHashEl.value);
            }

            fetch(btn.getAttribute('data-url'), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: body.toString()
            })
                .then(function (res) {
                    return res.json();
                })
                .then(function (resp) {
                    if (resp && resp.data && resp.data.csrf_hash && csrfHashEl) {
                        csrfHashEl.value = resp.data.csrf_hash;
                    }
                    if (resp && resp.status && resp.data && resp.data.kategori_id > 0 && kategoriSelect) {
                        kategoriSelect.value = String(resp.data.kategori_id);
                        if (sumberInput) {
                            sumberInput.value = 'ai_assist';
                        }
                        if (hintEl) {
                            hintEl.textContent = 'Disarankan: ' + resp.data.nama_kategori + ' (' + resp.data.alasan + ')';
                        }
                    } else if (hintEl) {
                        hintEl.textContent = 'Tidak dapat menentukan saran kategori secara otomatis.';
                    }
                })
                .catch(function () {
                    if (hintEl) {
                        hintEl.textContent = 'Gagal menghubungi layanan saran kategori.';
                    }
                })
                .finally(function () {
                    btn.disabled = false;
                    btn.textContent = 'Saran Kategori';
                });
        });
    }

    function initToasts() {
        var toasts = document.querySelectorAll('.toast-item');
        if (toasts.length === 0) {
            return;
        }
        window.setTimeout(function () {
            toasts.forEach(function (el) {
                el.style.display = 'none';
            });
        }, 4500);
    }

    document.addEventListener('DOMContentLoaded', function () {
        initDataTables();
        initPasswordToggles();
        initSidebarToggle();
        initConfirmForms();
        initAiSuggest();
        initToasts();
    });
})();
