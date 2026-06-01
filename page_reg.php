<?php
    require_once './app/conn/conn.php';
    require_once './app/logic/auth/reg.php';
    require_once './app/form/form_reg.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Водить.РФ: Регистрация</title>
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/page/reg_auth.css">
</head>
<body>
    <header>
        <img src="./img/logo.jpg" alt="логотип">
        <h1>Водить.РФ: Регистрация</h1>
    </header>
    <nav>
        <a href="./page_auth.php">Авторизация</a>
        <a href="#" class="active_but">Регистрация</a>
    </nav>
    <main>
        <div class="block_form">
            <h2>Форма регистрации</h2>
            <?php
            form_reg();
            echo $error_reg;
            ?>
        </div>
    </main>
    <footer>
        &copy; Водить.РФ 2026
    </footer>
</body>
</html>