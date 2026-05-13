<!DOCTYPE html>
<html lang="id">
<head>
//Putri Nadia F
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Catatan Sederhana</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        .container{
            width: 600px;
            margin: 50px auto;
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.2);
        }

        h1{
            text-align: center;
            color: #333;
        }

        label{
            font-weight: bold;
        }

        input[type=text]{
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #7a9ed4;
            border-radius: 5px;
        }
//Safira Novitasari
        textarea{
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #f0aee1;
            resize: none;
        }

        .btn{
            background-color: #fc9fef;
            color: white;
            border: none;
            padding: 12px 20px;
            margin-top: 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn:hover{
            background-color: #dcb0e0;
        }

        .hasil{
            margin-top: 30px;
            background-color: #f1d3f8;
            padding: 20px;
            border-left: 5px solid green;
            border-radius: 5px;
        }

        .footer{
            margin-top: 20px;
            text-align: center;
            color: gray;
            font-size: 14px;
        }
//Novitasari
    </style>
</head>

<body>

<div class="container">

    <h1>Aplikasi Catatan Harian</h1>

    <form method="GET">

        <label>Nama Pengguna</label>
        <input type="text" name="nama" placeholder="Masukkan nama Anda">

        <label>Judul Catatan</label>
        <input type="text" name="judul" placeholder="Masukkan judul catatan">

        <label>Isi Catatan</label>
        <textarea name="catatan" rows="8" placeholder="Tulis catatan Anda di sini..."></textarea>

        <button type="submit" class="btn">Simpan Catatan</button>

    </form>
//Noviyasari
    <?php

    if(isset($_GET['nama']) && isset($_GET['judul']) && isset($_GET['catatan']))
    {
        $nama = $_GET['nama'];
        $judul = $_GET['judul'];
        $catatan = $_GET['catatan'];
        $tanggal = date("d-m-Y");

        echo "<div class='hasil'>";

        echo "<h2>Hasil Catatan</h2>";

        echo "<p><b>Nama :</b> $nama</p>";

        echo "<p><b>Judul :</b> $judul</p>";

        echo "<p><b>Tanggal :</b> $tanggal</p>";

        echo "<p><b>Isi Catatan :</b></p>";

        echo "<p>$catatan</p>";

        echo "</div>";
    }

    ?>

    <div class="footer">
        Aplikasi Catatan Sederhana | PHP POST Method
    </div>

</div>

</body>
</html>