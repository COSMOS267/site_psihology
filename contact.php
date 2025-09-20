<?php
$nameErr = $emailErr = $msgErr = "";
$name = $email = $message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["name"])) {
        $nameErr = "Введите имя";
    } else {
        $name = htmlspecialchars($_POST["name"]);
    }

    if (empty($_POST["email"]) || !filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Введите корректный email";
    } else {
        $email = htmlspecialchars($_POST["email"]);
    }

    if (empty($_POST["message"])) {
        $msgErr = "Введите сообщение";
    } else {
        $message = htmlspecialchars($_POST["message"]);
    }

    if (!$nameErr && !$emailErr && !$msgErr) {
        echo "<p>Спасибо за ваше сообщение, $name!</p>";
    }
}
?>

<?php include 'includes/header.php'; ?>

<main>
  <h1>Свяжитесь с нами</h1>
  <form method="post" action="">
    <label>Имя: <input type="text" name="name" value="<?= $name ?>"></label>
    <span style="color:red"><?= $nameErr ?></span><br><br>

    <label>Email: <input type="email" name="email" value="<?= $email ?>"></label>
    <span style="color:red"><?= $emailErr ?></span><br><br>

    <label>Сообщение:<br>
      <textarea name="message" rows="5" cols="40"><?= $message ?></textarea>
    </label>
    <span style="color:red"><?= $msgErr ?></span><br><br>

    <input type="submit" value="Отправить">
  </form>
</main>

<?php include 'includes/footer.php'; ?>
