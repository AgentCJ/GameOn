<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require 'init.php';

if (isset($_SESSION['user_id'])) {
    header("Location: news.php");
    exit;
}

$error = '';
$show_captcha = false;

if (isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] >= 3) {
    http_response_code(403);
    die("<h1>403 Forbidden</h1><p>Доступ запрещен. Слишком много попыток входа.</p>");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] > 0) {
        $captcha = (int)($_POST['captcha'] ?? 0);
        $expected = $_SESSION['captcha_result'] ?? -1;
        
        if ($captcha !== $expected) {
            $error = "Неверная капча!";
            $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
            $show_captcha = true;
        }
    }

    if (empty($error)) {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['login_attempts'] = 0;
            unset($_SESSION['captcha_result']);
            header("Location: news.php");
            exit;
        } else {
            $error = "Неверный логин или пароль";
            $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
            $show_captcha = true;
        }
    }
}

$num1 = rand(1, 9);
$num2 = rand(1, 9);
$_SESSION['captcha_result'] = $num1 + $num2;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход - GameON</title>
    <link rel="stylesheet" href="css/registration.css">
</head>
<body>
    <div class="form-container">
        <h2>Вход</h2>
        <?php if ($error): ?><p class="error" style="text-align:center; font-size:14px; margin-bottom:15px;"><?php echo $error; ?></p><?php endif; ?>
        
        <form method="POST">
            <label>E-mail *<input type="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"></label>
            <label>Пароль *<input type="password" name="password" required></label>

            <?php if (isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] > 0): ?>
                <label style="color: #e74c3c; margin-top: 15px;">Капча: <?php echo $num1; ?> + <?php echo $num2; ?> = ?</label>
                <input type="number" name="captcha" required>
            <?php endif; ?>

            <button type="submit">Войти</button>
        </form>
    </div>
</body>
</html>