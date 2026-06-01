<?php
$dbh = $conn->prepare('SELECT * FROM yavka WHERE login = :login');
$dbh->execute(['login'=>$_COOKIE['login']]);
if($dbh->rowCount()>0){
    $yavki = $dbh->fetchAll(PDO::FETCH_ASSOC);
    echo '<table>';
        echo '<thead>
            <tr>
                <th>№</th>
                <th>Вид транспорта</th>
                <th>Дата начала обучения</th>
                <th>Способ оплаты</th>
                <th>Статус</th>
            </tr>
        </thead>';
    foreach($yavki as $yavka){
        echo '<tr>';
        echo '<td>' . $yavka['id'] . '</td>';
        echo '<td>' . $yavka['tovar'] . '</td>';
        echo '<td>' . $yavka['date'] . '</td>';
        echo '<td>' . $yavka['oplata'] . '</td>';
        if($yavka['status'] == 0){
            echo '<td style="background-color:rgba(17, 255, 0, 0.4)">Новая</td>';
        }else if($yavka['status'] == 1){
            echo '<td style="background-color:rgba(0, 4, 255, 0.4)">Идет обучение</td>';
        }else if($yavka['status'] == 2){
            echo '<td style="background-color:rgba(218, 218, 218, 0.89)">Обучение завершено</td>';
        }
        echo '</tr>';
    }
    echo '</table>';
}else{
    echo '<p>У вас нет заявок! <a href="./user.php">Запись на обучение</a></p>';
}