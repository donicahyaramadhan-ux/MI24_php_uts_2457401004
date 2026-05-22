<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Menu Utama Navigasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        /* Kotak luar menu navigasi utama */
        .menu-container {
            border: 1px solid #ccc;
            padding: 30px;
            width: 400px;
            margin: 80px auto;
            background-color: #ffffff;
            box-sizing: border-box;
            text-align: center;
        }
        .menu-container h2 {
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 22px;
            font-weight: bold;
            color: #333;
            border-bottom: 2px solid #0033cc;
            padding-bottom: 10px;
        }
        /* Pembungkus tombol menu */
        .nav-buttons {
            display: flex;
            flex-direction: column;
            gap: 12px; /* Jarak antar tombol ke bawah */
        }
        /* Desain tombol menu kotak standar agar rapi */
        .btn-menu {
            background-color: #ffffff;
            color: #333;
            border: 1px solid #999;
            padding: 10px 15px;
            font-size: 15px;
            cursor: pointer;
            font-weight: bold;
            text-align: center;
            text-decoration: none; /* Menghilangkan garis bawah tautan */
            transition: all 0.2s ease;
            display: block;
            border-radius: 3px;
        }
        /* Efek saat tombol disorot kursor mouse */
        .btn-menu:hover {
            background-color: #0033cc;
            color: white;
            border-color: #002299;
        }
        /* Catatan kaki identitas Anda */
        .footer-identity {
            margin-top: 25px;
            font-size: 12px;
            color: #666;
            border-top: 1px dashed #ccc;
            padding-top: 15px;
        }
    </style>
</head>
<body>

<div class="menu-container">
    <h2>MENU NAVIGASI UTS</h2>
    
    <div class="nav-buttons">
        <a href="#" class="btn-menu">Beranda</a>
        
        <a href="2457401004_login.php" class="btn-menu">Form Login</a>
        
        <a href="2457401004_loop.php" class="btn-menu">Form Loop</a>
        
        <a href="2457401004_profil.php" class="btn-menu">Form Profil</a>
    </div>

    <div class="footer-identity">
        Sistem Informasi &copy; 2026 - Ahmad Safei (2457401014)
    </div>
</div>

</body>
</html>