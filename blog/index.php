<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Manajemen Blog (CMS)</title>
    <style>
        body { font-family: sans-serif; margin: 0; display: flex; flex-direction: column; height: 100vh; background: #f4f4f9; }
        header { background: #333; color: white; padding: 15px; font-weight: bold; }
        .main { display: flex; flex: 1; overflow: hidden; }
        .sidebar { width: 220px; background: #fff; border-right: 1px solid #ddd; padding: 10px; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar li { padding: 12px; cursor: pointer; border-bottom: 1px solid #eee; transition: 0.2s; }
        .sidebar li:hover { background: #f0f0f0; color: #4CAF50; }
        .content { flex: 1; padding: 30px; overflow-y: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; background: white; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; vertical-align: middle; }
        th { background: #fafafa; }
        button { cursor: pointer; padding: 8px 15px; background: #4CAF50; color: white; border: none; border-radius: 4px; }
        .btn-hapus { background: #f44336; }
        .btn-edit { background: #2196F3; margin-right: 5px; }
        
        /* Modal Style */
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 100; }
        .modal-overlay.aktif { display: flex; }
        .modal-box { background: white; padding: 25px; border-radius: 8px; width: 400px; box-shadow: 0 5px 15px rgba(0,0,0,0.3); }
        .modal-box input, .modal-box textarea, .modal-box select { width: 100%; padding: 10px; margin: 10px 0; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .note { font-size: 12px; color: #666; font-style: italic; }
    </style>
</head>
<body>

<header>Sistem Manajemen Blog (CMS) - UTS Project</header>

<div class="main">
    <div class="sidebar">
        <ul>
            <li onclick="muatKonten('penulis')">Kelola Penulis</li>
            <li onclick="muatKonten('kategori')">Kelola Kategori</li>
            <li onclick="muatKonten('artikel')">Kelola Artikel</li>
        </ul>
    </div>
    <div class="content" id="areaKonten">
        <h2>Selamat Datang</h2>
        <p>Silakan pilih menu di samping untuk mengelola data UTS.</p>
    </div>
</div>

<div class="modal-overlay" id="modalKategori">
    <div class="modal-box">
        <h3 id="judulModalKategori">Tambah Kategori</h3>
        <form id="formKategori">
            <input type="hidden" name="id" id="id_kategori">
            
            <label>Nama Kategori:</label>
            <input type="text" name="nama_kategori" required>
            <label>Keterangan:</label>
            <textarea name="keterangan" rows="3"></textarea>
            <div style="text-align: right; margin-top: 10px;">
                <button type="button" onclick="tutupModal('modalKategori')" style="background: #aaa;">Batal</button>
                <button type="button" onclick="simpanKategori()">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-overlay" id="modalPenulis">
    <div class="modal-box">
        <h3 id="judulModalPenulis">Tambah Penulis</h3>
        <form id="formPenulis" enctype="multipart/form-data">
            <input type="hidden" name="id" id="id_penulis">
            
            <label>Nama Depan:</label>
            <input type="text" name="nama_depan" required>
            <label>Nama Belakang:</label>
            <input type="text" name="nama_belakang" required>
            <label>Username:</label>
            <input type="text" name="user_name" required>
            <label>Password: <span class="note">(kosongkan jika tidak diganti)</span></label>
            <input type="password" name="password">
            <label>Foto Profil: <span class="note">(kosongkan jika tidak diganti)</span></label>
            <input type="file" name="foto">
            <div style="text-align: right; margin-top: 10px;">
                <button type="button" onclick="tutupModal('modalPenulis')" style="background: #aaa;">Batal</button>
                <button type="button" onclick="simpanPenulis()">Simpan Penulis</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-overlay" id="modalArtikel">
    <div class="modal-box" style="width: 500px;">
        <h3 id="judulModalArtikel">Tambah Artikel</h3>
        <form id="formArtikel" enctype="multipart/form-data">
            <input type="hidden" name="id" id="id_artikel">
            
            <label>Penulis:</label>
            <select name="id_penulis" id="selectPenulis" required></select>
            <label>Kategori:</label>
            <select name="id_kategori" id="selectKategori" required></select>
            <label>Judul Artikel:</label>
            <input type="text" name="judul" required>
            <label>Isi Artikel:</label>
            <textarea name="isi" rows="4" required></textarea>
            <label>Gambar Utama: <span class="note">(kosongkan jika tidak diganti)</span></label>
            <input type="file" name="gambar">
            <div style="text-align: right; margin-top: 15px;">
                <button type="button" onclick="tutupModal('modalArtikel')" style="background: #aaa;">Batal</button>
                <button type="button" onclick="simpanArtikel()">Simpan Artikel</button>
            </div>
        </form>
    </div>
</div>

<script>
    // --- FUNGSI UMUM ---
    function tutupModal(id) { 
        document.getElementById(id).classList.remove('aktif'); 
        // Kosongkan form saat ditutup agar bersih saat mau nambah data baru
        if(id === 'modalKategori') document.getElementById('formKategori').reset();
        if(id === 'modalPenulis') document.getElementById('formPenulis').reset();
        if(id === 'modalArtikel') document.getElementById('formArtikel').reset();
    }
    
    function bukaModalTambah(idModal, idJudul, textJudul) { 
        document.getElementById(idJudul).innerText = textJudul;
        // Kosongkan ID hidden karena ini tambah data baru
        if(idModal === 'modalKategori') document.getElementById('id_kategori').value = '';
        if(idModal === 'modalPenulis') document.getElementById('id_penulis').value = '';
        if(idModal === 'modalArtikel') document.getElementById('id_artikel').value = '';
        
        document.getElementById(idModal).classList.add('aktif'); 
    }

    function muatKonten(menu) {
        const area = document.getElementById('areaKonten');
        if (menu === 'kategori') {
            area.innerHTML = `<h2>Data Kategori</h2><button onclick="bukaModalTambah('modalKategori', 'judulModalKategori', 'Tambah Kategori Baru')">+ Tambah Kategori</button><div id="listData">Memuat...</div>`;
            tampilkanKategori();
        } else if (menu === 'penulis') {
            area.innerHTML = `<h2>Data Penulis</h2><button onclick="bukaModalTambah('modalPenulis', 'judulModalPenulis', 'Tambah Penulis Baru')">+ Tambah Penulis Baru</button><div id="listData">Memuat...</div>`;
            tampilkanPenulis();
        } else if (menu === 'artikel') {
            area.innerHTML = `<h2>Data Artikel</h2><button onclick="bukaModalArtikelTambah()">+ Tulis Artikel Baru</button><div id="listData">Memuat...</div>`;
            tampilkanArtikel(); 
        }
    }

    // ==========================================
    // --- MODUL KATEGORI ---
    // ==========================================
    function tampilkanKategori() {
        fetch('ambil_kategori.php').then(r => r.json()).then(data => {
            let html = '<table><tr><th>Nama</th><th>Keterangan</th><th>Aksi</th></tr>';
            if(data.length === 0) html += '<tr><td colspan="3" style="text-align:center;">Kosong</td></tr>';
            else data.forEach(d => {
                html += `<tr>
                    <td>${d.nama_kategori}</td>
                    <td>${d.keterangan}</td>
                    <td>
                        <button class="btn-edit" onclick="bukaModalEditKategori(${d.id})">Edit</button>
                        <button class="btn-hapus" onclick="hapusKategori(${d.id})">Hapus</button>
                    </td>
                </tr>`;
            });
            html += '</table>'; document.getElementById('listData').innerHTML = html;
        });
    }

    function simpanKategori() {
        const form = document.getElementById('formKategori');
        // Logika routing: Jika input ID ada isinya = Update. Jika kosong = Simpan Baru.
        const url = form.id.value ? 'update_kategori.php' : 'simpan_kategori.php';
        
        fetch(url, { method: 'POST', body: new FormData(form) })
            .then(r => r.json()).then(d => {
                if(d.status === 'sukses') { alert('Berhasil!'); tutupModal('modalKategori'); tampilkanKategori(); } 
                else alert('Gagal: ' + d.pesan);
            }).catch(e => alert('Error Server PHP!'));
    }

    function bukaModalEditKategori(id) {
        document.getElementById('judulModalKategori').innerText = 'Edit Kategori';
        fetch(`ambil_satu_kategori.php?id=${id}`).then(r => r.json()).then(d => {
            const form = document.getElementById('formKategori');
            form.id.value = d.id;
            form.nama_kategori.value = d.nama_kategori;
            form.keterangan.value = d.keterangan;
            document.getElementById('modalKategori').classList.add('aktif');
        });
    }

    function hapusKategori(id) {
        if(confirm('Hapus Kategori ini?')) {
            let fd = new FormData(); fd.append('id', id);
            fetch('hapus_kategori.php', { method:'POST', body:fd }).then(r=>r.json()).then(d => {
                if(d.status==='sukses') tampilkanKategori(); else alert(d.pesan);
            });
        }
    }

    // ==========================================
    // --- MODUL PENULIS ---
    // ==========================================
    function tampilkanPenulis() {
        fetch('ambil_penulis.php').then(r => r.json()).then(data => {
            let html = '<table><tr><th>Foto</th><th>Nama</th><th>Username</th><th>Aksi</th></tr>';
            if(data.length === 0) html += '<tr><td colspan="4" style="text-align:center;">Kosong</td></tr>';
            else data.forEach(d => {
                html += `<tr>
                    <td><img src="uploads_penulis/${d.foto}" width="50" style="border-radius:50%;" onerror="this.src='default.png'"></td>
                    <td>${d.nama_depan} ${d.nama_belakang}</td>
                    <td>${d.user_name}</td>
                    <td>
                        <button class="btn-edit" onclick="bukaModalEditPenulis(${d.id})">Edit</button>
                        <button class="btn-hapus" onclick="hapusPenulis(${d.id})">Hapus</button>
                    </td>
                </tr>`;
            });
            html += '</table>'; document.getElementById('listData').innerHTML = html;
        });
    }

    function simpanPenulis() {
        const form = document.getElementById('formPenulis');
        const url = form.id.value ? 'update_penulis.php' : 'simpan_penulis.php';
        
        fetch(url, { method: 'POST', body: new FormData(form) })
            .then(r => r.json()).then(d => {
                if(d.status === 'sukses') { alert('Berhasil!'); tutupModal('modalPenulis'); tampilkanPenulis(); }
                else alert('Gagal: ' + d.pesan);
            }).catch(e => alert('Error Server PHP!'));
    }

    function bukaModalEditPenulis(id) {
        document.getElementById('judulModalPenulis').innerText = 'Edit Penulis';
        fetch(`ambil_satu_penulis.php?id=${id}`).then(r => r.json()).then(d => {
            const form = document.getElementById('formPenulis');
            form.id.value = d.id;
            form.nama_depan.value = d.nama_depan;
            form.nama_belakang.value = d.nama_belakang;
            form.user_name.value = d.user_name;
            // Password dan foto dikosongkan karena jika tidak diganti, dikosongkan saja
            form.password.value = ''; 
            document.getElementById('modalPenulis').classList.add('aktif');
        });
    }

    function hapusPenulis(id) {
        if(confirm('Hapus Penulis ini?')) {
            let fd = new FormData(); fd.append('id', id);
            fetch('hapus_penulis.php', { method:'POST', body:fd }).then(r=>r.json()).then(d => {
                if(d.status==='sukses') tampilkanPenulis(); else alert(d.pesan);
            });
        }
    }

    // ==========================================
    // --- MODUL ARTIKEL ---
    // ==========================================
    function bukaModalArtikelTambah() {
        document.getElementById('judulModalArtikel').innerText = 'Tambah Artikel Baru';
        document.getElementById('id_artikel').value = ''; // Kosongkan ID
        Promise.all([fetch('ambil_penulis.php'), fetch('ambil_kategori.php')])
            .then(res => Promise.all(res.map(r => r.json())))
            .then(([p, k]) => {
                document.getElementById('selectPenulis').innerHTML = p.map(x => `<option value="${x.id}">${x.nama_depan} ${x.nama_belakang}</option>`).join('');
                document.getElementById('selectKategori').innerHTML = k.map(x => `<option value="${x.id}">${x.nama_kategori}</option>`).join('');
                document.getElementById('modalArtikel').classList.add('aktif');
            });
    }

    function tampilkanArtikel() {
        fetch('ambil_artikel.php').then(r => r.json()).then(data => {
            let html = '<table><tr><th>Gambar</th><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Tanggal</th><th>Aksi</th></tr>';
            if(data.length === 0) html += '<tr><td colspan="6" style="text-align:center;">Kosong</td></tr>';
            else data.forEach(d => {
                let sumberGambar = d.gambar ? `uploads_artikel/${d.gambar}` : 'default-artikel.png';
                html += `<tr>
                    <td><img src="${sumberGambar}" width="80" style="border-radius:5px;" onerror="this.src='default.png'"></td>
                    <td>${d.judul}</td>
                    <td>${d.nama_kategori}</td>
                    <td>${d.nama_depan}</td>
                    <td>${d.hari_tanggal}</td>
                    <td>
                        <button class="btn-edit" onclick="bukaModalEditArtikel(${d.id})">Edit</button>
                        <button class="btn-hapus" onclick="hapusArtikel(${d.id})">Hapus</button>
                    </td>
                </tr>`;
            });
            html += '</table>'; document.getElementById('listData').innerHTML = html;
        });
    }

    function simpanArtikel() {
        const form = document.getElementById('formArtikel');
        const url = form.id.value ? 'update_artikel.php' : 'simpan_artikel.php';
        
        fetch(url, { method: 'POST', body: new FormData(form) })
            .then(r => r.json()).then(d => {
                if(d.status === 'sukses') { alert('Berhasil!'); tutupModal('modalArtikel'); tampilkanArtikel(); }
                else alert('Gagal: ' + d.pesan);
            }).catch(e => alert('Error Server PHP!'));
    }

    function bukaModalEditArtikel(id) {
        document.getElementById('judulModalArtikel').innerText = 'Edit Artikel';
        Promise.all([fetch('ambil_penulis.php'), fetch('ambil_kategori.php')])
            .then(res => Promise.all(res.map(r => r.json())))
            .then(([p, k]) => {
                document.getElementById('selectPenulis').innerHTML = p.map(x => `<option value="${x.id}">${x.nama_depan} ${x.nama_belakang}</option>`).join('');
                document.getElementById('selectKategori').innerHTML = k.map(x => `<option value="${x.id}">${x.nama_kategori}</option>`).join('');
                
                // Tarik data spesifik artikel
                return fetch(`ambil_satu_artikel.php?id=${id}`);
            })
            .then(res => res.json())
            .then(data => {
                const form = document.getElementById('formArtikel');
                form.id.value = data.id;
                form.judul.value = data.judul;
                form.isi.value = data.isi;
                form.id_penulis.value = data.id_penulis;
                form.id_kategori.value = data.id_kategori;
                document.getElementById('modalArtikel').classList.add('aktif');
            });
    }

    function hapusArtikel(id) {
        if(confirm('Hapus Artikel ini?')) {
            let fd = new FormData(); fd.append('id', id);
            fetch('hapus_artikel.php', { method:'POST', body:fd }).then(r=>r.json()).then(d => {
                if(d.status==='sukses') tampilkanArtikel(); else alert(d.pesan);
            });
        }
    }
</script>
</body>
</html>