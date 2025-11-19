<!DOCTYPE html>
<html>
<head>
<tittle>Buku Tamu</title>
</head>
<body>
    <?php
// jika tombol submit ditekan, tampilkan data
if (isset($_POST['kirim'])){
    $nama =$_POST['nama'];
    $email =$_POST['email'];
    $komentar =$_POST['komentar'];
?>
<h1>Data komentar</h1>
<hr>
<?php
echo "Nama anda : <b>$nama</b><br>";
echo "Email Anda : <b>$email</b><br>";
echo "Komentar : <b>$komentar</b><br>";
?>
<a href="latihanazamadicahya.php">INPUT DATA LAGI</a>

<?php
} else {
    // jika belum disubmit, tampilkan form
?>
<h1>BUKU TAMU</h1>
<p>Komentar dan Saran anda sangat kami butuhkan.<br>
untuk meningkatkan kualitas situs kami</p>
<form action=""method="post">
    <table>
        <tr>
            <td>Nama Anda :</td>
            <td><input type="text" name="nama" required></td>
</tr>
<td>Email Anda :</td>
<td><input type="email" name="email" required></td>
</tr>
<tr>
    <td>Komentar :</td>
    <td><textarea name="komentar" rows="5" cols="40" required></textarea></td>
</tr>
<td></td>
<td>
    <input type="submit" name="kirim" value="kirim">
    <input type="reset" value="batal">
</td>
</tr>
</table>
</form>
<?php
}
?>
</body>
</html>