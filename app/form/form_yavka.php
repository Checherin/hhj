<?php
function form_yavka(){
    echo '<form method="post">
        <label>Выберите вид транспорта</label>
        <select name="tovar">
            <option disabled selected>Вид транспорта</option>
            <option value="Катер">Катер</option>
            <option value="Круизный лайнер">Круизный лайнер</option>
            <option value="Яхта">Яхта</option>
        </select>
        <label>Выберите дату начала обучения</label>
        <input type="date" name="date">
        <label>Выберите способ оплаты</label>
        <select name="oplata">
            <option disabled selected>Способ</option>
            <option value="Переводом по номеру телефона">Переводом по номеру телефона</option>
            <option value="Наличными">Наличными</option>
        </select>
        <button type="submit">Подать заявку</button>
        <p>Уже есть заявки? <a href="./user_table.php">Мои заявки!</a></p>
    </form>';
}