<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
    <link rel="stylesheet" href="reset.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
<div id="container">
<header>
    <div id="banner"></div>
    <nav>
        <ul>
            <li><a href="#">Ana Sayfa</a></li>
            <li><a href="#">Hakkımızda</a></li>
            <li><a href="#">Ürünler</a></li>
            <li><a href="#">İletişim</a></li>
        </ul>
    </nav>
</header>

<h1>FORM ile HESAP İşlemleri</h1>
<br><br>

<form action="formget_kaydet.php" method="post">

Adınız: <br>
<input type="text" name="adi"><br><br>

Soyadınız: <br>
<input type="text" name="soyadi"><br><br>

Kullanıcı Adınız: <br>
<input type="text" name="user_name"><br><br>

Email Adresiniz: <br>
<input type="text" name="email"><br><br>

Şifreniz: <br>
<input type="text" name="password" value="password" ><br><br>

 Maaşınız: <br>
 <input type="text" name="maas"><br>  

<input type="submit" value="Gönder">

</form>

</div>
</body>
</html>