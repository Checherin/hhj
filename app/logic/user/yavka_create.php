<?php
if(isset($_POST['tovar']) && isset($_POST['date']) && isset($_POST['oplata'])){
    $dbh = $conn->prepare('INSERT INTO yavka (login, email, tovar, date, oplata)
                            VALUES (:login, :email, :tovar, :date, :oplata)');
    $dbh->execute([
        'login'  =>$_COOKIE['login'],
        'email'  =>$_COOKIE['email'],
        'tovar'  =>$_POST['tovar'],
        'date'   =>$_POST['date'],
        'oplata' =>$_POST['oplata'],
    ]);
    $accept_yavka = '<p style="color:green;margin:10px;">Заявка успешно создана!</p>';
}else{
    $accept_yavka = '';
}