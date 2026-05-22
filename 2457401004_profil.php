<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tugas UTS - NIM_profil</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        /* Kotak luar pembungkus form sesuai dengan lembar soal */
        .main-box {
            border: 1px solid #999;
            padding: 20px;
            width: 480px;
            margin: 30px auto;
            background-color: #ffffff;
            box-sizing: border-box;
        }
        .form-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
        }
        .form-group {
            margin-bottom: 12px;
        }
        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #000;
        }
        .form-group input {
            width: 100%;
            padding: 6px;
            border: 1px solid #999;
            box-sizing: border-box;
            font-size: 14px;
            background-color: #fcfcfc;
        }
        /* Tombol Simpan kotak warna hijau persis seperti di foto soal */
        .btn-simpan {
            background-color: #006600;
            color: white;
            border: none;
            padding: 6px 20px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            border-radius: 2px;
            margin-top: 5px;
            margin-bottom: 15px;
        }
        .btn-simpan:hover {
            background-color: #004400;
        }

        /* --- DESAIN TABEL HASIL (SOAL 5.2) --- */
        .hasil-container {
            margin-top: 15px;
        }
        .profile-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .profile-table td {
            border: 1px solid #777;
            padding: 8px;
            font-size: 14px;
        }
        /* Kolom label sebelah kiri berwarna abu-abu gelap dengan teks putih */
        .profile-table td.label-kolom {
            background-color: #7f7f7f;
            color: white;
            font-weight: bold;
            width: 35%;
        }
        .profile-table td.isi-kolom {
            background-color: #ffffff;
            color: #000;
        }
        /* Teks pembuat di paling bawah halaman */
        .footer-text {
            font-size: 13px;
            color: #000;
            margin-top: 15px;
            text-align: left;
            padding-left: 5px;
        }
    </style>
</head>
<body>

<div class="main-box">
    <div class="form-title">Contoh Form:</div>
    
    <div class="form">
        <div class="form-group">
            <label>NIM</label>
            <input type="text" id="nim" placeholder="Masukkan NIM...">
        </div>
        
        <div class="form-group">
            <label>Nama</label>
            <input type="text" id="nama" placeholder="Masukkan Nama...">
        </div>
        
        <div class="form-group">
            <label>Kelas</label>
            <input type="text" id="kelas" placeholder="Masukkan Kelas...">
        </div>
        
        <div class="form-group">
            <label>Email</label>
            <input type="text" id="email" placeholder="Masukkan Email...">
        </div>
        
        <div class="form-group">
            <label>Nomor HP</label>
            <input type="text" id="nomor_hp" placeholder="Masukkan Nomor HP...">
        </div>
        
        <button type="button" class="btn-simpan" onclick="simpanProfil()">Simpan</button>
    </div>

    <div id="boxHasil" class="hasil-container" style="display: none;">
        <table class="profile-table">
            <tr>
                <td class="label-kolom">NIM</td>
                <td id="res_nim" class="isi-kolom"></td>
            </tr>
            <tr>
                <td class="label-kolom">Nama</td>
                <td id="res_nama" class="isi-kolom"></td>
            </tr>
            <tr>
                <td class="label-kolom">Kelas</td>
                <td id="res_kelas" class="isi-kolom"></td>
            </tr>
            <tr>
                <td class="label-kolom">Email</td>
                <td id="res_email" class="isi-kolom"></td>
            </tr>
            <tr>
                <td class="label-kolom">Nomor Handphone</td>
                <td id="res_hp" class="isi-kolom"></td>
            </tr>
        </table>
        
        <div class="footer-text">
            Dibuat oleh : <span id="footer_nama">Doni Cahya Ramadhan</span> (<span id="footer_nim">2457401004</span>)
        </div>
    </div>
</div>

<script>
function simpanProfil() {
    // 1. Ambil nilai yang diisi user di dalam Form Input
    var txtNim = document.getElementById("nim").value;
    var txtNama = document.getElementById("nama").value;
    var txtKelas = document.getElementById("kelas").value;
    var txtEmail = document.getElementById("email").value;
    var txtHp = document.getElementById("nomor_hp").value;

    // Validasi dasar agar form tidak dikosongkan saat di klik simpan
    if (txtNim.trim() === "" || txtNama.trim() === "") {
        alert("Mohon isi NIM dan Nama terlebih dahulu!");
        return;
    }

    // 2. Masukkan teks inputan tadi ke dalam sel tabel hasil secara otomatis
    document.getElementById("res_nim").innerText = txtNim;
    document.getElementById("res_nama").innerText = txtNama;
    document.getElementById("res_kelas").innerText = txtKelas;
    document.getElementById("res_email").innerText = txtEmail;
    document.getElementById("res_hp").innerText = txtHp;

    // 3. Update teks nama dan NIM pembuat di bagian paling bawah sesuai isi inputan
    document.getElementById("footer_nama").innerText = txtNama;
    document.getElementById("footer_nim").innerText = txtNim;

    // 4. Munculkan kotak tabel hasil yang awalnya tidak kelihatan
    document.getElementById("boxHasil").style.display = "block";
}
</script>

</body>
</html>