<?php
    require_once './app/conn/conn.php';
    require_once './app/logic/auth/auth.php';
    require_once './app/form/form_auth.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Водить.РФ: Авторизация</title>
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/page/reg_auth.css">
</head>
<body>
    <header>
        <img src="./img/logo.jpg" alt="логотип">
        <h1>Водить.РФ: Авторизация</h1>
    </header>
    <nav>
        <a href="#" class="active_but">Авторизация</a>
        <a href="./page_reg.php">Регистрация</a>
    </nav>
    <main>
        <div class="block_form">
            <h2>Форма авторизации</h2>
            <?php
            form_auth();
            echo $error_auth;
            ?>
        </div>
    </main>
    <footer>
        &copy; Водить.РФ 2026
    </footer>
</body>
</html>