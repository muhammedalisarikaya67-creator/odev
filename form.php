<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>POST Formu</title>
</head>
<body>
   <center><h1>İş Başvuru Formu </h1></center>
   <form method="post" action="sonuc.php">
      <input type="text" name=" ad " placeholder="adınızı  giriniz">
      <input type="text" name="soyad" placeholder="soyadınızı giriniz"><br>
      <input type="text" name="il" placeholder="il giriniz">
      <input type="text" name="ilçe" placeholder="ilçe giriniz"><br>
      <input type="text" name="adres" placeholder="adres giriniz">
      <input type="text" name="telefon" placeholder="telefon giriniz"><br>
      <textarea name="özgeçmiş" placeholder="Özgeçmiş'nizi giriniz" rows="6" cols="44"></textarea>
      <input type="submit" value="POST ile Gönder">
   </form>
</body>
</html>