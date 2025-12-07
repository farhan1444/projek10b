<?php

$nim            = $_POST["nim"]            ?? "";
$nama           = $_POST["nama"]           ?? "";
$umur           = $_POST["umur"]           ?? "";
$tempat_lahir   = $_POST["tempat_lahir"]   ?? "";
$tanggal_lahir  = $_POST["tanggal_lahir"]  ?? "";
$no_hp          = $_POST["no_hp"]          ?? "";
$alamat         = $_POST["alamat"]         ?? "";
$email          = $_POST["email"]          ?? "";
$hobi           = $_POST["hobi"]           ?? "";
$status_kawin   = $_POST["status_kawin"]   ?? "";
$jenis_kelamin  = $_POST["jenis_kelamin"]  ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Diterima</title>

<style>
    body {
        background: #eaf7e9;
        font-family: Arial;
        padding: 20px;
    }
    .hasil {
        background: white;
        width: 520px;
        margin: auto;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 0 8px rgba(0,0,0,0.2);
        border-left: 5px solid #4CAF50;
    }
    h2 {
        color: #2e8b57;
        text-align:center;
    }
    .data {
        margin: 10px 0;
        font-size: 16px;
    }
    .label {
        font-weight: bold;
    }
</style>

</head>
<body>

<div class="hasil">
<h2>Data Berhasil Diterima</h2>

<div class="data"><span class="label">NIM :</span> <?= $nim ?></div>
<div class="data"><span class="label">Nama :</span> <?= $nama ?></div>
<div class="data"><span class="label">Umur :</span> <?= $umur ?></div>
<div class="data"><span class="label">Tempat Lahir :</span> <?= $tempat_lahir ?></div>
<div class="data"><span class="label">Tanggal Lahir :</span> <?= $tanggal_lahir ?></div>
<div class="data"><span class="label">No HP :</span> <?= $no_hp ?></div>
<div class="data"><span class="label">Alamat :</span> <?= $alamat ?></div>
<div class="data"><span class="label">Email :</span> <?= $email ?></div>
<div class="data"><span class="label">Hobi :</span> <?= $hobi ?></div>
<div class="data"><span class="label">Status Kawin :</span> <?= $status_kawin ?></div>
<div class="data"><span class="label">Jenis Kelamin :</span> <?= $jenis_kelamin ?></div>

</div>

</body>
</html>
