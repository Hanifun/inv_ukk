<?php
// footer template
?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Konfirmasi delete button
        document.querySelectorAll('.btn-delete').forEach(function(button) {
            button.addEventListener('click', function(event) {
                if (!confirm('Yakin ingin menghapus data?')) {
                    event.preventDefault();
                }
            });
        });

        // Validasi form barang & transaksi
        document.querySelectorAll('form.validate-form').forEach(function(form) {
            form.addEventListener('submit', function(event) {
                const nama = form.querySelector('[name="nama"]');
                const stok = form.querySelector('[name="stok"]');
                const harga = form.querySelector('[name="harga"]');
                const qty = form.querySelector('[name="qty"]');
                const barangId = form.querySelector('[name="barang_id"]');
                const username = form.querySelector('[name="username"]');
                const password = form.querySelector('[name="password"]');

                // Validasi nama barang
                if (nama) {
                    const namaValue = nama.value.trim();
                    if (namaValue === '') {
                        alert('Nama barang wajib diisi.');
                        nama.focus();
                        event.preventDefault();
                        return;
                    }
                    if (namaValue.length < 3) {
                        alert('Nama barang minimal 3 karakter.');
                        nama.focus();
                        event.preventDefault();
                        return;
                    }
                    if (namaValue.length > 100) {
                        alert('Nama barang maksimal 100 karakter.');
                        nama.focus();
                        event.preventDefault();
                        return;
                    }
                    // Validasi karakter
                    if (!/^[a-zA-Z0-9\s\-\.\/\(\)]+$/.test(namaValue)) {
                        alert('Nama barang hanya boleh mengandung huruf, angka, spasi, dan karakter umum (-, ., /, ())');
                        nama.focus();
                        event.preventDefault();
                        return;
                    }
                }

                // Validasi stok
                if (stok) {
                    const stokValue = Number(stok.value);
                    if (isNaN(stokValue) || !Number.isInteger(stokValue) || stokValue <= 0) {
                        alert('Stok harus berupa angka lebih besar dari 0.');
                        stok.focus();
                        event.preventDefault();
                        return;
                    }
                    if (stokValue > 999999) {
                        alert('Stok tidak boleh lebih dari 999999.');
                        stok.focus();
                        event.preventDefault();
                        return;
                    }
                }

                // Validasi harga
                if (harga) {
                    const hargaValue = Number(harga.value);
                    if (isNaN(hargaValue) || !Number.isInteger(hargaValue) || hargaValue <= 0) {
                        alert('Harga harus berupa angka lebih besar dari 0.');
                        harga.focus();
                        event.preventDefault();
                        return;
                    }
                    if (hargaValue > 999999999) {
                        alert('Harga tidak boleh lebih dari 999999999.');
                        harga.focus();
                        event.preventDefault();
                        return;
                    }
                }

                // Validasi qty (transaksi)
                if (qty) {
                    const qtyValue = Number(qty.value);
                    if (isNaN(qtyValue) || !Number.isInteger(qtyValue) || qtyValue <= 0) {
                        alert('Jumlah transaksi harus angka lebih besar dari 0.');
                        qty.focus();
                        event.preventDefault();
                        return;
                    }
                    if (qtyValue > 999999) {
                        alert('Jumlah transaksi tidak boleh lebih dari 999999.');
                        qty.focus();
                        event.preventDefault();
                        return;
                    }
                }

                // Validasi barang_id (transaksi)
                if (barangId && barangId.value === '') {
                    alert('Pilih barang terlebih dahulu.');
                    barangId.focus();
                    event.preventDefault();
                    return;
                }

                // Validasi username (login)
                if (username) {
                    const usernameValue = username.value.trim();
                    if (usernameValue === '') {
                        alert('Username wajib diisi.');
                        username.focus();
                        event.preventDefault();
                        return;
                    }
                    if (usernameValue.length < 3) {
                        alert('Username minimal 3 karakter.');
                        username.focus();
                        event.preventDefault();
                        return;
                    }
                    if (usernameValue.length > 50) {
                        alert('Username maksimal 50 karakter.');
                        username.focus();
                        event.preventDefault();
                        return;
                    }
                }

                // Validasi password (login)
                if (password) {
                    const passwordValue = password.value;
                    if (passwordValue === '') {
                        alert('Password wajib diisi.');
                        password.focus();
                        event.preventDefault();
                        return;
                    }
                    if (passwordValue.length < 6) {
                        alert('Password minimal 6 karakter.');
                        password.focus();
                        event.preventDefault();
                        return;
                    }
                    if (passwordValue.length > 100) {
                        alert('Password maksimal 100 karakter.');
                        password.focus();
                        event.preventDefault();
                        return;
                    }
                }

                // Semua validasi lolos, tanyakan konfirmasi submit
                let confirmMsg = 'Yakin ingin melanjutkan?';
                if (nama) confirmMsg = 'Yakin ingin menyimpan barang ini?';
                if (qty) confirmMsg = 'Yakin ingin menyimpan transaksi ini?';
                if (username) confirmMsg = 'Yakin ingin login?';

                if (!confirm(confirmMsg)) {
                    event.preventDefault();
                    return;
                }
            });
        });

        // Real-time validasi nama barang
        document.querySelectorAll('input[name="nama"]').forEach(function(input) {
            input.addEventListener('blur', function() {
                const value = this.value.trim();
                let errorMsg = '';

                if (value !== '') {
                    if (value.length < 3) {
                        errorMsg = 'Minimal 3 karakter';
                    } else if (value.length > 100) {
                        errorMsg = 'Maksimal 100 karakter';
                    } else if (!/^[a-zA-Z0-9\s\-\.\/\(\)]+$/.test(value)) {
                        errorMsg = 'Karakter tidak valid';
                    }
                }

                // Hapus pesan error lama
                const oldError = this.parentElement.querySelector('.text-danger.small');
                if (oldError) oldError.remove();

                // Tambah pesan error baru jika ada
                if (errorMsg) {
                    const errorEl = document.createElement('small');
                    errorEl.className = 'text-danger small';
                    errorEl.textContent = '⚠ ' + errorMsg;
                    this.parentElement.appendChild(errorEl);
                }
            });
        });

        // Real-time validasi input angka (stok, harga, qty)
        document.querySelectorAll('input[name="stok"], input[name="harga"], input[name="qty"]').forEach(function(input) {
            input.addEventListener('input', function() {
                const max = this.getAttribute('max');
                const value = this.value;
                
                if (max && value) {
                    const numValue = Number(value);
                    if (!isNaN(numValue) && numValue > Number(max)) {
                        this.value = max;
                    }
                }
            });

            input.addEventListener('blur', function() {
                const value = Number(this.value);
                const min = Number(this.getAttribute('min') || 1);
                const max = this.getAttribute('max');
                
                const oldError = this.parentElement.querySelector('.text-danger.small');
                if (oldError) oldError.remove();

                if (this.value && (isNaN(value) || value < min)) {
                    const errorEl = document.createElement('small');
                    errorEl.className = 'text-danger small';
                    errorEl.textContent = '⚠ Nilai harus lebih dari ' + (min - 1);
                    this.parentElement.appendChild(errorEl);
                }
            });
        });

        // Real-time validasi stok untuk transaksi
        const qtyInput = document.getElementById('qtyInput');
        const tipeSelect = document.getElementById('tipeSelect');
        const barangSelect = document.getElementById('barangSelect');
        const stokWarning = document.getElementById('stokWarning');

        function checkStok() {
            if (!qtyInput || !barangSelect || !tipeSelect || !stokWarning) return;

            const selectedOption = barangSelect.options[barangSelect.selectedIndex];
            if (!selectedOption) return;
            
            const stok = Number(selectedOption.dataset.stok || 0);
            const qty = Number(qtyInput.value) || 0;
            const tipe = tipeSelect.value;

            if (tipe === 'keluar' && qty > 0) {
                if (qty > stok) {
                    stokWarning.style.display = 'block';
                    stokWarning.innerHTML = '⚠ <strong>Stok Tidak Cukup!</strong><br>Stok tersedia: ' + stok + ' unit<br>Diminta: ' + qty + ' unit';
                } else {
                    stokWarning.style.display = 'none';
                }
            } else {
                stokWarning.style.display = 'none';
            }
        }

        if (qtyInput) qtyInput.addEventListener('input', checkStok);
        if (barangSelect) barangSelect.addEventListener('change', checkStok);
        if (tipeSelect) tipeSelect.addEventListener('change', checkStok);

        // Real-time validasi username
        const username = document.getElementById('username');
        if (username) {
            username.addEventListener('blur', function() {
                const value = this.value.trim();
                let errorMsg = '';

                if (value !== '') {
                    if (value.length < 3) {
                        errorMsg = 'Minimal 3 karakter';
                    } else if (value.length > 50) {
                        errorMsg = 'Maksimal 50 karakter';
                    }
                }

                const oldError = this.parentElement.querySelector('.text-danger.small');
                if (oldError) oldError.remove();

                if (errorMsg) {
                    const errorEl = document.createElement('small');
                    errorEl.className = 'text-danger small';
                    errorEl.textContent = '⚠ ' + errorMsg;
                    this.parentElement.appendChild(errorEl);
                }
            });
        }

        // Real-time validasi password
        const password = document.getElementById('password');
        if (password) {
            password.addEventListener('blur', function() {
                const value = this.value;
                let errorMsg = '';

                if (value !== '') {
                    if (value.length < 6) {
                        errorMsg = 'Minimal 6 karakter';
                    } else if (value.length > 100) {
                        errorMsg = 'Maksimal 100 karakter';
                    }
                }

                const oldError = this.parentElement.querySelector('.text-danger.small');
                if (oldError) oldError.remove();

                if (errorMsg) {
                    const errorEl = document.createElement('small');
                    errorEl.className = 'text-danger small';
                    errorEl.textContent = '⚠ ' + errorMsg;
                    this.parentElement.appendChild(errorEl);
                }
            });
        }
    });

    function confirmLogout() {
        return confirm('Apakah Anda yakin ingin logout?');
    }
</script>
</body>
</html>
