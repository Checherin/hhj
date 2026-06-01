<?php
    require_once '../../app/conn/conn.php';
    require_once '../../app/logic/user/yavka_create.php';
    require_once '../../app/form/form_yavka.php';
if(!isset($_COOKIE['login'])){
    header('Location: ../../logout.php');
    exit;
}
if($_COOKIE['isAdmin'] !=0){
    header('Location: ./admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Водить.РФ: Запись на обучение</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/page/user.css">
    <link rel="stylesheet" href="https://unpkg.com/animate.css">
</head>
<body>
    <header>
        <img src="../../img/logo.jpg" alt="логотип">
        <h1>Водить.РФ: Запись на обучение</h1>
    </header>
    <nav>
        <a href="#" class="active_but">Запись на обучение</a>
        <a href="./user_table.php">Мои заявки</a>
        <a href="../../logout.php">Выход</a>
    </nav>
    <main>
        <div class="user_block">
            <!-- Формирование заявки -->
            <div class="user_block_form">
                <h2>Форма записи на обучение</h2>
                <?php
                form_yavka();
                echo $accept_yavka;
                ?>
            </div>
            <!-- Слайдер -->
            <div id="S" class="slider user_block_form">
                <img src="../../img/1.jpg" alt="slide1" class="animate__animated animate__fadeIn">
                <img src="../../img/2.jpg" alt="slide2" class="animate__animated animate__fadeIn" hidden>
                <img src="../../img/3.jpg" alt="slide3" class="animate__animated animate__fadeIn" hidden>
                <br>
                <button onclick="g(-1)">Назад</button>
                <button onclick="g(1)">Вперед</button>
                <br>
            </div>
            <script>
                let i = 0;
                let g = n => {
                    let a = S.querySelectorAll('img');
                    a[i].hidden = 1;
                    i = (i + n + 3) % 3;
                    a[i].hidden = 0;
                };
                setInterval(g, 3000, 1);
            </script>
        </div>

    </main>
    <footer>
        &copy; Водить.РФ 2026
    </footer>
</body>
</html>