<?php
include "dp.php";
$result = mysqli_query($conn, "SELECT * FROM `News`");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./style.css">
    <title>Новости</title>
</head>

<!--Шапка-->
<header>
    <div class="horizontal">
        <img class="logo" src="images/Logotip.png" />
        <div class="vertical">
            <h1>ТрансВудСервис</h1>
            <div class="razdelitelshapka"></div>
            <h2>Лесозаготовки</h2>
        </div>
        <div class="menue">
            <a href="index.php"><button class="informburo">Главная</button></a>
            <a href="onas.php"><button class="informburo">О нас</button></a>
            <a href="contacts.php"><button class="informburo">Контакты</button></a>
        </div>
    </div>
    <div class="viborg">
        <a href="filials.php" class="knopka1">Филиалы</a>
        <a href="news.php" class="knopka1">Новости</a>
        <a href="vakansii.php" class="knopka1">Вакансии</a>
        <a href="postavki.php" class="knopka1">Поставщикам</a>
    </div>
    <div class="razdelitel"></div>
    <img class="banner" src="images/banner3.png">
    <div class="razdelitel"></div>    
</header>

<!--Тело получается-->
<body>
<div class="vertical">
    <h1>Новости</h1>
    <div class="razdelitelbody"></div>
        <?php 
        while($new = mysqli_fetch_assoc($result))
        {
        ?>
        <div class="vertical">
            <a class="h2news"><?php echo $new['Заголовок']?><a>
            <a class="newstext"><?php echo $new['Текст']?></a>
            <a class="newsdata"><?php echo $new['Дата']?></a>
            <div class="microchel"></div>
        </div>
        <?php
        }
        ?>
    </div>
</body>

<!--Подвал-->
