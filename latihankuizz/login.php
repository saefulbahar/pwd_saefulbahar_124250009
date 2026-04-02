<?php
session_start();

if(isset($_POST['submit'])){
    $_SESSION['login'] = true;
    header("Location: design.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="./assets/style/form-style.css">

        
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-black fixed-top">
            <div class="container-fluid bg-black">
                <a class="navbar-brand text-light" href="login.php">Navbar</a>
                <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNavAltMarkup"
                aria-controls="navbarNavAltMarkup"
                aria-expanded="false"
                aria-label="Toggle navigation"
                >
                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse text-light" id="navbarNavAltMarkup">
                <div class="navbar-nav">
                    <a class="nav-link active text-light" aria-current="page" href="index.php">Home</a>
                    <a class="nav-link text-light" href="#">Daftar</a>
                    <a class="nav-link text-light" href="design.php">Design</a>
                </div>
                </div>
            </div>
        </nav>
         
        <form method="post">
            <h3><b>Pendaftaran Komunitas Kucing</b></h3>
            <table>
                <tr>
                    <td><label for="inputNama">Nama Lengkap</label></td>
                    <td><input type="text" name="inputNama" id=""></td>
                </tr>
                <tr>
                    <td><label for="tanggalLahir">Tanggal Lahir</label></td>
                    <td><input type="date" name="tanggalLahir" id=""></td>
                </tr>
                <tr>
                    <td><label for="kelompokUmur">Kelompok Umur</label></td>
                    <td>
                        <select name="kelompokUmur" id="">
                            <option value="Anak-anak">Anak-anak</option>
                            <option value="Remaja">Remaja</option>
                            <option value="Dewasa">Dewasa</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><label for="jenisKelamin">Jenis Kelamin</label></td>
                    <td>
                        <div class="radio-container">
                            <input type="radio" name="jenisKelamin" id="">
                            <label for="">Laki Laki</label>
                        </div>
                        <div class="radio-container">
                            <input type="radio" name="jenisKelamin" id="">
                            <label for="">Perempuan</label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td><label for="inputNama">Hobi</label></td>
                    <td>
                        <div class="checkbox-container">
                            <input type="checkbox" name="mainGame" id="">
                            <label for="mainGame">Main Game</label>
                        </div>
                        <div class="checkbox-container">
                            <input type="checkbox" name="ngoding" id="">
                            <label for="ngoding">Ngoding</label>
                        </div>
                        <div class="checkbox-container">
                            <input type="checkbox" name="mainKucing" id="">
                            <label for="mainKucing">Main Kucing</label>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td><label for="inputAsal">Asal Daerah</label></td>
                    <td><input type="text" name="inputAsal" id=""></td>
                </tr>
                <tr>
                    <td><label for="inputAlasan">Alasan Ingin Bergabung</label></td>
                    <td><textarea name="inputAlasan" id=""></textarea></td>
                </tr>
            </table>

            <input type="submit" name="submit" value="KIRIM PENDAFTARAN" class="btn btn-success">
        </form>
        

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>