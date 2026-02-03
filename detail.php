<?php
// Memanggil atau membutuhkan file function.php
require 'function.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Siswa</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(
                rgba(74, 52, 40, 0.82),
                rgba(255, 255, 255, 0.41)
            );
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .card-detail {
            background-color: #3B2F2F;
            border-radius: 15px;
            padding: 25px;
            margin: auto;
            color: white;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.3);
        }

        .table {
            background-color: #FFFDF8;
            border-radius: 10px;
            overflow: hidden;
        }

        .table th {
            background-color: #5A3E36;
            color: white;
        }

        .table td {
            color: #3B2F2F;
        }
    </style>
</head>

<body>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 card-detail">

            <h4 class="text-center fw-bold mb-4 text-uppercase">Detail Mahasiswa</h4>

            <?php
            // Jika dataSiswa diklik maka
            if (isset($_POST['dataSiswa'])) {
                $output = '';

                // mengambil data siswa dari nis yang berasal dari dataSiswa
                $sql = "SELECT * FROM siswa WHERE nis = '" . $_POST['dataSiswa'] . "'";
                $result = mysqli_query($koneksi, $sql);

                $output .= '<div class="table-responsive">
                                <table class="table table-bordered">';

                foreach ($result as $row) {
                    $output .= '<tr align="center">
                                    <td colspan="2">
                                        <img src="img/' . $row['gambar'] . '" width="50%" class="rounded shadow">
                                    </td>
                                </tr>
                                <tr>
                                    <th width="40%">NIM</th>
                                    <td width="60%">' . $row['nis'] . '</td>
                                </tr>
                                <tr>
                                    <th width="40%">Nama</th>
                                    <td width="60%">' . $row['nama'] . '</td>
                                </tr>
                                <tr>
                                    <th width="40%">Tempat dan Tanggal Lahir</th>
                                    <td width="60%">' . $row['tmpt_Lahir'] . ', ' . date("d M Y", strtotime($row['tgl_Lahir'])) . '</td>
                                </tr>
                                <tr>
                                    <th width="40%">Jenis Kelamin</th>
                                    <td width="60%">' . $row['jekel'] . '</td>
                                </tr>
                                <tr>
                                    <th width="40%">Jurusan</th>
                                    <td width="60%">' . $row['jurusan'] . '</td>
                                </tr>
                                <tr>
                                    <th width="40%">E-Mail</th>
                                    <td width="60%">' . $row['email'] . '</td>
                                </tr>
                                <tr>
                                    <th width="40%">Alamat</th>
                                    <td width="60%">' . $row['alamat'] . '</td>
                                </tr>';
                }

                $output .= '</table></div>';

                // Tampilkan output
                echo $output;
            } else {
                echo "<p class='text-center'>Data siswa belum dipilih.</p>";
            }
            ?>
