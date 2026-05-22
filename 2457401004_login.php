<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Form</title>
    <style>
        /* Desain kotak abu-abu luar tipis sesuai gambar soal UTS */
        .login-box {
            border: 1px solid #ccc;
            padding: 25px;
            width: 320px;
            margin: 50px auto;
            font-family: Arial, sans-serif;
            background-color: #fcfcfc;
            box-sizing: border-box;
        }
        .login-box h2 {
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 24px;
            font-weight: bold;
        }
        .form-group {
            margin-bottom: 12px;
        }
        .form-group label {
            display: block;
            font-size: 14px;
            margin-bottom: 4px;
            color: #333;
        }
        .form-group input {
            width: 100%;
            padding: 6px;
            border: 1px solid #999;
            box-sizing: border-box;
            font-size: 14px;
        }
        /* Tombol login kotak warna biru di pojok kiri bawah */
        .btn-login {
            background-color: #0033cc;
            color: white;
            border: none;
            padding: 6px 15px;
            cursor: pointer;
            font-size: 14px;
            border-radius: 2px;
            display: block;
            margin-bottom: 10px;
        }
        .btn-login:hover {
            background-color: #002299;
        }
        /* Tempat memunculkan pesan status login di bawah tombol */
        .notif {
            font-size: 14px;
            margin-top: 10px;
            font-weight: normal;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Login</h2>
    
    <div class="form">
        <div class="form-group">
            <label>Username</label>
            <input type="text" id="username" placeholder="username">
        </div>
        
        <div class="form-group">
            <label>Password</label>
            <input type="password" id="password" placeholder="password">
        </div>
        
        <button type="button" class="btn-login" onclick="prosesLogin()">Login</button>
    </div>

    <div id="pesan-login" class="notif"></div>
</div>

<script>
function prosesLogin() {
    // Mengambil nilai input dari form
    var usernameInput = document.getElementById("username").value;
    var passwordInput = document.getElementById("password").value;
    var tempatPesan = document.getElementById("pesan-login");

    // Data acuan validasi
    var nimBenar = "2457401004";
    var namaBenar = "Doni Cahya Ramadhan";
    var passwordBenar = "2457401004"; // 4 digit terakhir dari NIM

    // 1. Cek apakah Username sudah benar (NIM atau Nama)
    if (usernameInput === nimBenar || usernameInput === namaBenar) {
        
        // Jika username benar, cek jalurnya password
        if (passwordInput === passwordBenar) {
            // JIKA PASSWORD BENAR -> Login Berhasil
            tempatPesan.innerHTML = "Login Berhasil";
            tempatPesan.style.color = "green";
        } else {
            // JIKA PASSWORD SALAH (Diisi selain 4 digit terakhir) -> Error
            tempatPesan.innerHTML = "Username/Password tidak sesuai";
            tempatPesan.style.color = "red";
        }

    } else {
        // 2. JIKA USERNAME SALAH (Selain nama/NIM mahasiswa) -> Langsung Error
        tempatPesan.innerHTML = "Username/Password tidak sesuai";
        tempatPesan.style.color = "red";
    }
}
</script>

</body>
</html>