<?php
function form_reg(){
    echo '<form method="post">
        <label>Введите логин</label>
        <input type="text"     name="login"    required placeholder="минимум 6 символов" minlength="6">
        <label>Введите пароль</label>
        <input type="password" name="password" required placeholder="минимум 8 символов" minlength="8">
        <label>Введите ФИО</label>
        <input type="text"     name="fio"      required placeholder="Чечерин Алексаднр Андреевич">
        <label>Введите номер телефона</label>
        <input type="number"   name="phone"    required placeholder="89147121227">
        <label>Введите почтовый ящик</label>
        <input type="email"    name="email"    required placeholder="zefniklpvp@gmail.com">
        <button type="submit">Зарегистрироваться</button>
        <p>Уже есть аккаунт? <a href="./page_auth.php">Войти!</a></p>
    </form>';
}