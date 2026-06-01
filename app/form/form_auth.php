<?php
function form_auth(){
    echo '<form method="post">
        <label>Введите логин</label>
        <input type="text"     name="login"    required placeholder="login"    minlength="4">
        <label>Введите пароль</label>
        <input type="password" name="password" required placeholder="password" minlength="4">
        <button type="submit">Авторизироваться</button>
        <p>Нет аккаунта? <a href="./page_reg.php">Создай!</a></p>
    </form>';
}