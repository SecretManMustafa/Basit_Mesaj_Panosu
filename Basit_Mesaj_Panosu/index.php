<?php
$dosya = "mesajlar.txt";

if(isset($_POST["mesaj"]))
{
    $mesaj = trim($_POST["mesaj"]);

    if(!empty($mesaj))
    {
        file_put_contents($dosya, $mesaj . PHP_EOL, FILE_APPEND);
    }
}

$mesajlar = file_exists($dosya)
    ? file($dosya, FILE_IGNORE_NEW_LINES)
    : [];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Mesaj Panosu</title>
</head>
<body>

<h2>Mesaj Panosu</h2>

<form method="post">
    <input type="text" name="mesaj" required>
    <button type="submit">Gönder</button>
</form>

<hr>

<h3>Mesajlar</h3>

<?php
foreach($mesajlar as $mesaj)
{
    echo "<p>" . htmlspecialchars($mesaj) . "</p>";
}
?>

</body>
</html>