<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Модульное веб-приложение на PHP</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; margin: 0; padding: 0; color: #4e342e; background-color: #f5f0e6; }
        header { background-color: #4e342e; color: #fdfbf7; padding: 20px 30px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        header h1 { margin: 0; font-size: 24px; }
        nav { margin-top: 15px; }
        nav a { color: #fdfbf7; text-decoration: none; margin-right: 20px; font-weight: 500; font-size: 15px; transition: color 0.3s; }
        nav a:hover { color: #d7ccc8; }
        main { padding: 30px; min-height: 400px; max-width: 1200px; margin: 0 auto; background: #fdfbf7; box-shadow: 0 0 10px rgba(78, 52, 46, 0.1); margin-top: 20px; margin-bottom: 20px; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; box-shadow: 0 2px 3px rgba(78, 52, 46, 0.05); }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #e0d5c1; }
        th { background-color: #8d6e63; color: #ffffff; }
        tr:hover { background-color: #f5f0e6; }
        .error-box { background-color: #ffebee; color: #b71c1c; padding: 15px; border-left: 5px solid #b71c1c; border-radius: 4px; margin-top: 20px; }
        footer { background-color: #4e342e; color: #fdfbf7; text-align: center; padding: 15px 0; font-size: 14px; position: relative; bottom: 0; width: 100%; }
    </style>
</head>
<body>
<header>
    <h1>Корпоротивный сайт</h1>
    <nav>
        <a href="index.php?page=home">Главная страница</a>
        <a href="index.php?page=catalog">Каталог продукции</a>
        <a href="index.php?page=about">О компании</a>
        <a href="index.php?page=reviews">Отзывы клиентов</a>  <!-- НОВАЯ ССЫЛКА -->
        <a href="index.php?page=students">Студенты</a>
    </nav>
</header>
<main>
