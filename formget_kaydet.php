
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="reset.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div id="container">
        <header>
            <div id="banner"></div>
            <nav>
              <!-- ul>li*4>a -->
                <ul>
                    <li><a href="#">Ana Sayfa</a></li>
                    <li><a href="#">Hakkımızda</a></li>
                    <li><a href="#">Ürünler</a></li>
                    <li><a href="#">İletişim</a></li>
                </ul>
            </nav>
        </header>
        <h1>FORM  İle HESAP İşlemleri</h1><br><br>
       
    <?php
        echo  "Adınız: " , $_GET["adi"], "<br>";
        echo  "Soyadınız: " , $_GET["soyadi"], "<br>";
        echo "Kullanıcı Adınız: " , $_GET["user_name"], "<br>";
        echo  "Email Adresiniz: " , $_GET["email"], "<br>";
        echo "Şifreniz: " , $_GET["password"], "<br>";
      


    ?>
    <a href="formget.php">Geri Dön </a>
        
    </div>
</body>

</html>