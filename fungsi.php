<?php 
//hubungkan php dengan database
require "koneksi.php";

function buatAkun($data){
    global $koneksi;
    $username = strtolower(trim(mysqli_real_escape_string($koneksi, $data['username'])));
    $password = trim(mysqli_real_escape_string($koneksi, $data['password']));
    $email = strtolower(trim(mysqli_real_escape_string($koneksi, $data['email'])));
    $peran = "pelamar";

    if($username === '' || $password === '' || $email === ''){
        return -2;
    }

    if($username === $password){
        return -3;
    }

    //cek apakah username sudah terdaftar atau tidak
    $queryCekUser = "SELECT username FROM tbl_user WHERE LOWER(username) = '$username'";
    $cekUser = mysqli_query($koneksi, $queryCekUser);

    if(mysqli_num_rows($cekUser) != 0){
        return -1;
    }else{
        //enkripsi password
        $password = password_hash($password, PASSWORD_DEFAULT);

        //kirim data ke database
        $queryBuatAkun = "INSERT INTO tbl_user (username, password, email, peran)
                        VALUES('$username','$password','$email','$peran')";
                        mysqli_query($koneksi, $queryBuatAkun);
        $hasil = mysqli_affected_rows($koneksi);

        if($hasil > 0){
            return 1;
        }

    }
}

function login($akun){
    global $koneksi;
    $username = strtolower(trim(mysqli_real_escape_string($koneksi, $akun['username'])));
    $password = trim($akun['password']);

    //cek username 
    $cekLoginUser = "SELECT username, password, peran FROM tbl_user WHERE LOWER(username) = '$username'";
    $hasilCekLoginUser = mysqli_query($koneksi, $cekLoginUser);

    if(mysqli_num_rows($hasilCekLoginUser) != 1){ 
        return -1; //usernamenya salah
    }

    $cekPassword = mysqli_fetch_assoc($hasilCekLoginUser);  
    $storedPassword = $cekPassword['password'];

    if(password_verify($password, $storedPassword) || ($password !== '' && $storedPassword === $password)){
        if($cekPassword['peran'] == 'pelamar'){
            return 1;
        }else{
            return 2;
        }
    }else{
        return 0; //username benar, password salah
    }
}

function cekRegistrasi($username){
    global $koneksi;
    $username = strtolower(trim(mysqli_real_escape_string($koneksi, $username)));

    $query = "SELECT username FROM tbl_registrasi WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);

    return mysqli_num_rows($result);
}

//fungsi registrasi
function registrasi($dtregistrasi){
    global $koneksi;
    $username = $dtregistrasi['username'];
    $namaDepan = mysqli_real_escape_string($koneksi, $dtregistrasi['namaDepan']);
    $namaBelakang = mysqli_real_escape_string($koneksi, $dtregistrasi['namaBelakang']);
    $tempatLahir = mysqli_real_escape_string($koneksi, $dtregistrasi['tempatLahir']);
    $tglLahir = mysqli_real_escape_string($koneksi, $dtregistrasi['tglLahir']);
    if(empty($tglLahir) || $tglLahir == ''){
        $tglLahir = date('Y-m-d');
    }
    $jenisKelamin = mysqli_real_escape_string($koneksi, $dtregistrasi['jenisKelamin']);
    $nisn = mysqli_real_escape_string($koneksi, $dtregistrasi['nisn']);
    $agama = mysqli_real_escape_string($koneksi, $dtregistrasi['agama']);
    $sekolahAsal = mysqli_real_escape_string($koneksi, $dtregistrasi['sekolahAsal']);
    $alamat = mysqli_real_escape_string($koneksi, $dtregistrasi['alamat']);
    $telpon = mysqli_real_escape_string($koneksi, $dtregistrasi['telpon']);

    //tangkap data orang tua
    $namaAyah = mysqli_real_escape_string($koneksi, $dtregistrasi['namaAyah']);
    $pekerjaanAyah = mysqli_real_escape_string($koneksi, $dtregistrasi['pekerjaanAyah']);
    $penghasilanAyah = mysqli_real_escape_string($koneksi, $dtregistrasi['penghasilanAyah']);
    $namaIbu = mysqli_real_escape_string($koneksi, $dtregistrasi['namaIbu']);
    $pekerjaanIbu = mysqli_real_escape_string($koneksi, $dtregistrasi['pekerjaanIbu']);
    $penghasilanIbu = mysqli_real_escape_string($koneksi, $dtregistrasi['penghasilanIbu']);

    //masukkan data ke database
    $queryRegistrasi = "INSERT INTO tbl_registrasi (username, namaDepan, namaBelakang, tempatLahir, tglLahir, jenisKelamin, nisn, agama, sekolahAsal, alamat, telpon)
                        VALUES ('$username','$namaDepan', '$namaBelakang', '$tempatLahir', '$tglLahir', '$jenisKelamin', '$nisn', '$agama', '$sekolahAsal', '$alamat', '$telpon')";
                        mysqli_query($koneksi, $queryRegistrasi);
    $hasilRegistrasi = mysqli_affected_rows($koneksi);

    if($hasilRegistrasi == 1){
        //cek data registrasi
        $cekDtRegistrasi = "SELECT id_Regis FROM tbl_registrasi WHERE username = '$username'";
        $hasilCekDtRegistrasi = mysqli_query($koneksi, $cekDtRegistrasi);

        $ambilDtIdRegistrasi = mysqli_fetch_assoc($hasilCekDtRegistrasi);
        $id_Regis = $ambilDtIdRegistrasi["id_Regis"];

        //simpan data pada database
        $inputDtOrtu = "INSERT INTO tbl_orangtua (id_Regis, namaAyah, pekerjaanAyah, penghasilanAyah, namaIbu, pekerjaanIbu, penghasilanIbu)
                        VALUES ('$id_Regis', '$namaAyah', '$pekerjaanAyah', '$penghasilanAyah', '$namaIbu', '$pekerjaanIbu', '$penghasilanIbu')";
        $queryInputDtOrtu = mysqli_query($koneksi, $inputDtOrtu);

        if(mysqli_affected_rows($koneksi) == 1){
            return 1;
        }

    }else{
        return 0;
    }
  
}

//fungsi edit registrasi
function editRegistrasi($dtedit){
    global $koneksi;
    $username = $dtedit['username'];
    $idRegistrasi = $dtedit['idRegistrasi'];
    $namaDepan = mysqli_real_escape_string($koneksi, $dtedit['namaDepan']);
    $namaBelakang = mysqli_real_escape_string($koneksi, $dtedit['namaBelakang']);
    $tempatLahir = mysqli_real_escape_string($koneksi, $dtedit['tempatLahir']);
    $tglLahir = mysqli_real_escape_string($koneksi, $dtedit['tglLahir']);
    $jenisKelamin = mysqli_real_escape_string($koneksi, $dtedit['jenisKelamin']);
    $NISN = mysqli_real_escape_string($koneksi, $dtedit['NISN']);
    $agama = mysqli_real_escape_string($koneksi, $dtedit['agama']);
    $sekolahAsal = mysqli_real_escape_string($koneksi, $dtedit['sekolahAsal']);
    $alamat = mysqli_real_escape_string($koneksi, $dtedit['alamat']);
    $telpon = mysqli_real_escape_string($koneksi, $dtedit['telpon']);

    //tangkap data orang tua
    $namaAyah = mysqli_real_escape_string($koneksi, $dtedit['namaAyah']);
    $pekerjaanAyah = mysqli_real_escape_string($koneksi, $dtedit['pekerjaanAyah']);
    $penghasilanAyah = mysqli_real_escape_string($koneksi, $dtedit['penghasilanAyah']);
    $namaIbu = mysqli_real_escape_string($koneksi, $dtedit['namaIbu']);
    $pekerjaanIbu = mysqli_real_escape_string($koneksi, $dtedit['pekerjaanIbu']);
    $penghasilanIbu = mysqli_real_escape_string($koneksi, $dtedit['penghasilanIbu']);

    //buat query edit data
    $queryEdit = "UPDATE tbl_registrasi
                 SET namaDepan = '$namaDepan',
                     namaBelakang = '$namaBelakang',
                     tempatLahir = '$tempatLahir',
                     tglLahir = '$tglLahir',
                     jenisKelamin = '$jenisKelamin',
                     nisn = '$nisn',
                     agama = '$agama',
                     sekolahAsal = '$sekolahAsal',
                     alamat = '$alamat',
                     telpon = '$telpon'
                 WHERE username = '$username'";
                 mysqli_query($koneksi, $queryEdit);
    $hasilEdit = mysqli_affected_rows($koneksi);

       
    //ubah data orang tua
    $editOrtu = "UPDATE tbl_orangtua
                SET namaAyah = '$namaAyah',
                    pekerjaanAyah = '$pekerjaanAyah',
                    penghasilanAyah = '$penghasilanAyah',
                    namaIbu = '$namaIbu',
                    pekerjaanIbu = '$pekerjaanIbu',
                    penghasilanIbu = '$penghasilanIbu'
                WHERE idRegistrasi = '$idRegistrasi'";
                mysqli_query($koneksi, $editOrtu);
    $hasilEditOrtu = mysqli_affected_rows($koneksi);

    if($hasilEdit != 1 && $hasilEditOrtu != 1){
        return 0;
    }else{
        return 1;
    }

        
    //fungsi hapus pendaftaran
function hapusPendaftaran($username){
    global $koneksi;
    $username = $username;
    
    
    
    //query hapus pendaftaran
    $hapusReg = "DELETE FROM tbl_registrasi WHERE username = '$username'";
                mysqli_query($koneksi, $hapusReg);
    $hasilHapusReg = mysqli_affected_rows($koneksi);  
    
    if($hasilHapusReg == 1){
        return 1;
    }else{
        return 0;
    }
}
}

function tampilPendaftar($pendaftar){
    global $koneksi;
    $username = $pendaftar;

    //ambil data dari database
    $tampilDtPendaftar = "SELECT * FROM tbl_registrasi AS r
                        INNER JOIN tbl_orangtua AS o
                        ON r.id_Regis = o.id_Regis
                        WHERE r.username = '$username'";
    $queryTampilDtPendaftar = mysqli_query($koneksi, $tampilDtPendaftar);
    //$dtPendaftar = mysqli_fetch_assoc($queryTampilDtPendaftar);

    $rows = [];
    while($row = mysqli_fetch_assoc($queryTampilDtPendaftar)){
        $rows[] = $row;
    }
    return $rows;
     

    
}
?>