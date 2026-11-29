<?php
$title = "Hello World";
$message = "Hello, World!";
$time = date("d-m-Y H:i:s");
?>
<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <style>
        body {
            font-family: system-ui, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            background: #f4f6f8;
            color: #222;
        }
        .box {
            text-align: center;
            background: #fff;
            padding: 2rem 3rem;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        }
        h1 { margin: 0 0 0.5rem; }
        p { color: #666; margin: 0; }
    </style>
</head>
<body>
    <div class="box">
        <h1><?= htmlspecialchars($message) ?></h1>
        <p>Serverens tid: <?= htmlspecialchars($time) ?></p>
        <p>PHP version: <?= htmlspecialchars(PHP_VERSION) ?></p>
    </div>
</body>
</html>
