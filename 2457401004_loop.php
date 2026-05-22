<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Perulangan (Loop)</title>
    <style>
        /* Desain kotak luar dibuat serasi dan rapi seperti form login */
        .loop-box {
            border: 1px solid #ccc;
            padding: 25px;
            width: 350px;
            margin: 50px auto;
            font-family: Arial, sans-serif;
            background-color: #fcfcfc;
            box-sizing: border-box;
        }
        .loop-box h2 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 22px;
            font-weight: bold;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #999;
            box-sizing: border-box;
            font-size: 14px;
            border-radius: 3px;
        }
        /* Tombol Cetak berwarna biru kotak yang menarik */
        .btn-cetak {
            background-color: #0033cc;
            color: white;
            border: none;
            padding: 8px 20px;
            cursor: pointer;
            font-size: 14px;
            border-radius: 3px;
            width: 100%;
            font-weight: bold;
            margin-top: 5px;
        }
        .btn-cetak:hover {
            background-color: #002299;
        }
        /* Area tempat hasil cetak perulangan muncul */
        .hasil-container {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px dashed #ccc;
        }
        .hasil-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #555;
        }
        .loop-item {
            font-size: 14px;
            color: #222;
            margin-bottom: 5px;
            font-family: 'Courier New', Courier, monospace; /* Membuat urutan teks lebih rapi */
        }
    </style>
</head>
<body>

<div class="loop-box">
    <h2>Form Perulangan</h2>
    
    <div class="form">
        <div class="form-group">
            <label for="teksInput">Teks yang Ingin Dicetak</label>
            <input type="text" id="teksInput" placeholder="Masukkan kalimat di sini...">
        </div>
        
        <div class="form-group">
            <label for="jumlahInput">Jumlah Perulangan</label>
            <input type="number" id="jumlahInput" min="1" placeholder="Contoh: 5">
        </div>
        
        <button type="button" class="btn-cetak" onclick="jalankanPerulangan()">Cetak Teks</button>
    </div>

    <div id="areaHasil" class="hasil-container" style="display: none;">
        <div class="hasil-title">Hasil Cetak Perulangan:</div>
        <div id="listTeks"></div>
    </div>
</div>

<script>
function jalankanPerulangan() {
    // 1. Mengambil nilai input dari form
    var teks = document.getElementById("teksInput").value;
    var jumlah = parseInt(document.getElementById("jumlahInput").value);
    var areaHasil = document.getElementById("areaHasil");
    var listTeks = document.getElementById("listTeks");

    // Validasi sederhana jika input masih kosong
    if (teks.trim() === "" || isNaN(jumlah) || jumlah < 1) {
        alert("Silakan isi teks dan jumlah perulangan dengan benar!");
        return;
    }

    // Ambil nama Anda secara otomatis untuk digabungkan di akhir teks
    var namaMahasiswa = "Doni Cahya Ramadhan";

    // Bersihkan hasil cetakan lama sebelum mencetak yang baru
    listTeks.innerHTML = "";

    // 2. Logika Perulangan (Looping) berurutan
    for (var i = 1; i <= jumlah; i++) {
        // Format teks: "1. Kalimat Anda - Ahmad Safei"
        var kalimatLengkap = i + ". " + teks + " - " + namaMahasiswa;
        
        // Buat elemen HTML baru untuk setiap baris teks
        var barisBaru = document.createElement("div");
        barisBaru.className = "loop-item";
        barisBaru.innerText = kalimatLengkap;
        
        // Masukkan ke dalam list hasil
        listTeks.appendChild(barisBaru);
    }

    // Tampilkan kotak hasil setelah tombol diklik
    areaHasil.style.display = "block";
}
</script>

</body>
</html>