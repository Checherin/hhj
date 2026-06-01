<?php
$dbh = $conn->prepare('SELECT * FROM yavka');
$dbh->execute([]);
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
                <th>Действия</th>
                <th>Удалить</th>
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
        echo '
        <td>
            <a href="?yavka_true=' . $yavka['id'] . '"><button style="background-color:rgba(0, 21, 255, 0.4)">Начать обучение</button></a>
            <a href="?yavka_false=' . $yavka['id'] . '"><button style="background-color:rgba(218, 218, 218, 0.89)">Завершить обучение</button></a>
        </td>';
        echo '
        <td>
            <a href="?yavka_delete=' . $yavka['id'] . '" onclick="return confirm(\'Вы действительно хотите удалить заявку?\')"><button style="background-color:rgba(255, 0, 0, 0.4)">Удалить</button></a>
        </td>';

        echo '</tr>';
    }
    echo '</table>';
}else{
    echo '<p>На данный момент заявок нет!</p>';
}