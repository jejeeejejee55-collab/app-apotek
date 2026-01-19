<?php
// 1. Siapkan variabel dan isis sesuai methode pengiriman
$username = $_POST['email'];
$password = md5($_POST['password']); //tambahkan fungsi MD5() untuk meng-encrypt password

// untuk menguju tampilkan di layar
// echo 'User yang login '.$username;
// echo ' Dengan password '.$password;

//2. membuat koneksi ke database MYSQL
// dengan mysqli_connect(host,user,pass,db);
$koneksi=mysqli_connect('localhost','root','','db_apotek');

// menguju koneksi
if($koneksi) { 
	//echo 'Sukses Konek';
	// 3. Nyari user di MYSQL berdasarkan username dan password
	$sql="SELECT * FROM tbl_user WHERE username='$username' and password='$password'";
	// 4. jalankan perintah diatas
	$query=mysqli_query($koneksi,$sql);
	
	// 5. mengitung jumlah user yang ditemukan
	if(mysqli_num_rows($query)==1){
		// dalam 0.1 detik diarahkan ke halaman dashboard
		echo '<meta http-equiv = "refresh" content = "0.1; url = dashboard.php" />';
		// dalam 0.1 detik diarahkan ke halaman login
	} else {
		echo '<meta http-equiv = "refresh" content = "0.1; url = index.php" />';
	}
} else {
	echo 'Gagal Konek';
}
?>