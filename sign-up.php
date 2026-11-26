<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require 'init.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $firstName = trim($_POST['first_name'] ?? '');
    $birthDate = $_POST['birth_date'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $agree = isset($_POST['agree']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Некорректный E-mail";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors['email'] = "Этот E-mail уже зарегистрирован";
        }
    }

    if (!preg_match('/^[А-Яа-яЁё]+$/u', $lastName)) {
        $errors['last_name'] = "Только кириллица";
    }
    
    if (!preg_match('/^[А-Яа-яЁё]+$/u', $firstName)) {
        $errors['first_name'] = "Только кириллица";
    }

    if (!preg_match('/^\+7\d{10}$/', $phone)) {
        $errors['phone'] = "Формат: +7XXXXXXXXXX";
    }

    if (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $errors['password'] = "Пароль от 8 символов, заглавная буква и цифра";
    }
    
    if ($password !== $confirmPassword) {
        $errors['confirm_password'] = "Пароли не совпадают";
    }
    
    if (!$agree) {
        $errors['agree'] = "Необходимо согласие";
    }

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (email, last_name, first_name, birth_date, phone, password) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$email, $lastName, $firstName, $birthDate, $phone, $hashedPassword]);
        
        $_SESSION['registered_email'] = $email;
        $_SESSION['login_attempts'] = 0;
        unset($_SESSION['captcha_result']);
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация - GameON</title>
    <link rel="stylesheet" href="css/registration.css">
</head>
<body>
    <div class="form-container">
        <?php if ($success): ?>
            <div class="success-msg">
                <h2>Регистрация успешна!</h2>
                <p>Теперь вы можете <a href="login.php">войти в систему</a>.</p>
            </div>
        <?php else: ?>
            <h2>Регистрация</h2>
            <form method="POST">
                <label>E-mail *<input type="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"></label>
                <span class="error"><?php echo $errors['email'] ?? ''; ?></span>

                <label>Фамилия *<input type="text" name="last_name" required value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>"></label>
                <span class="error"><?php echo $errors['last_name'] ?? ''; ?></span>

                <label>Имя *<input type="text" name="first_name" required value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>"></label>
                <span class="error"><?php echo $errors['first_name'] ?? ''; ?></span>

                <label>Дата рождения *<input type="date" name="birth_date" required value="<?php echo htmlspecialchars($_POST['birth_date'] ?? ''); ?>"></label>
                
                <label>Телефон *<input type="tel" name="phone" placeholder="+79991234567" required value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"></label>
                <span class="error"><?php echo $errors['phone'] ?? ''; ?></span>

                <label>Пароль *<input type="password" name="password" required></label>
                <span class="error"><?php echo $errors['password'] ?? ''; ?></span>

                <label>Повтор пароля *<input type="password" name="confirm_password" required></label>
                <span class="error"><?php echo $errors['confirm_password'] ?? ''; ?></span>

                <label class="checkbox-label">
                    <input type="checkbox" name="agree" <?php echo isset($_POST['agree']) ? 'checked' : ''; ?>> Согласен на обработку ПД
                </label>
                <span class="error"><?php echo $errors['agree'] ?? ''; ?></span>

                <button type="submit">Зарегистрироваться</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>