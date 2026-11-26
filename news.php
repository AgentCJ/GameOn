<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новости киберспорта - GameON</title>
    <link rel="stylesheet" href="css/style.min.css">
    <style>
        .news-container { 
            max-width: 800px; 
            margin: 50px auto; 
            padding: 40px; 
            background: #fff; 
            border-radius: 12px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.08); 
            border: 2px solid #7B97F6;
        }
        .news-item { 
            border-bottom: 1px solid #eee; 
            padding: 20px 0; 
        }
        .news-item:last-child { 
            border-bottom: none; 
        }
        .news-item h3 { 
            margin-top: 0; 
            color: #2F5DA1; 
        }
        .btn-group {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-top: 30px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 30px;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .btn-main { background: #2F5DA1; }
        .btn-main:hover { background: #6689bd; transform: translateY(-2px); }
        .btn-logout { background: #e74c3c; }
        .btn-logout:hover { background: #c0392b; transform: translateY(-2px); }
    </style>
</head>
<body>
    <div class="news-container">
        <h1>Главная страница новостного сайта</h1>
        <p style="color: #27ae60; font-weight: bold;">Вы успешно авторизовались!</p>
        
        <div class="news-item">
            <h3>Новый сезон Dota 2</h3>
            <p>Начался новый соревновательный сезон. Наши ученики уже показывают отличные результаты на турнирах...</p>
        </div>
        <div class="news-item">
            <h3>Внутренний турнир по CS:GO</h3>
            <p>В следующую субботу состоится турнир школы GameON. Призовой фонд — скидки на обучение и мерч!</p>
        </div>

        <div class="btn-group">
            <a href="index.html" class="btn btn-main">Вернуться на главную</a>
            <a href="logout.php" class="btn btn-logout">Выйти</a>
        </div>
    </div>
</body>
</html>