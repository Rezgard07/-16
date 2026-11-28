<?php
/* Основные настройки */
define('DB_HOST', 'localhost');
define('DB_LOGIN', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'gbook');

$link = @mysqli_connect(DB_HOST, DB_LOGIN, DB_PASSWORD, DB_NAME);

// Резервный режим (SQLite) на случай, если локально не запущен MySQL / Open Server
$is_sqlite = false;
$sqlite = null;
if (!$link) {
    $is_sqlite = true;
    $sqlite_path = __DIR__ . '/../gbook/gbook.db';
    $sqlite = new SQLite3($sqlite_path);
    $sqlite->exec("CREATE TABLE IF NOT EXISTS msgs (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name VARCHAR(25) NOT NULL DEFAULT '',
        email VARCHAR(50) NOT NULL DEFAULT '',
        msg TEXT,
        datetime TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    )");
}
/* Основные настройки */

/* Сохранение записи в БД */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim(strip_tags($_POST['name'] ?? ''));
    $email = trim(strip_tags($_POST['email'] ?? ''));
    $msg = trim(strip_tags($_POST['msg'] ?? ''));

    if (!empty($name) && !empty($msg)) {
        if (!$is_sqlite) {
            $name = mysqli_real_escape_string($link, $name);
            $email = mysqli_real_escape_string($link, $email);
            $msg = mysqli_real_escape_string($link, $msg);
            $sql = "INSERT INTO msgs (name, email, msg) VALUES ('$name', '$email', '$msg')";
            mysqli_query($link, $sql);
        } else {
            $stmt = $sqlite->prepare("INSERT INTO msgs (name, email, msg) VALUES (:name, :email, :msg)");
            $stmt->bindValue(':name', $name, SQLITE3_TEXT);
            $stmt->bindValue(':email', $email, SQLITE3_TEXT);
            $stmt->bindValue(':msg', $msg, SQLITE3_TEXT);
            $stmt->execute();
        }
    }
}
/* Сохранение записи в БД */

/* Удаление записи из БД */
if (isset($_GET['del'])) {
    $del = (int)$_GET['del'];
    if ($del > 0) {
        if (!$is_sqlite) {
            $sql = "DELETE FROM msgs WHERE id = $del";
            mysqli_query($link, $sql);
        } else {
            $sqlite->exec("DELETE FROM msgs WHERE id = $del");
        }
    }
}
/* Удаление записи из БД */
?>
<h3>Оставьте запись в нашей Гостевой книге</h3>

<form method="post" action="<?= $_SERVER['REQUEST_URI']?>">
Имя: <br /><input type="text" name="name" /><br />
Email: <br /><input type="text" name="email" /><br />
Сообщение: <br /><textarea name="msg"></textarea><br />

<br />

<input type="submit" value="Отправить!" />

</form>
<?php
/* Вывод записей из БД */
if (!$is_sqlite) {
    $sql = "SELECT id, name, email, msg, UNIX_TIMESTAMP(datetime) as dt FROM msgs ORDER BY id DESC";
    $result = mysqli_query($link, $sql);
    mysqli_close($link);

    $count = $result ? mysqli_num_rows($result) : 0;
    echo "<p>Всего записей в гостевой книге: $count</p>";

    if ($count > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $id = $row['id'];
            $name = htmlspecialchars($row['name']);
            $email = htmlspecialchars($row['email']);
            $msg = nl2br(htmlspecialchars($row['msg']));
            $dt = !empty($row['dt']) ? date('d-m-Y в H:i', (int)$row['dt']) : date('d-m-Y в H:i');

            echo "<p><a href=\"mailto:$email\">$name</a> $dt написал<br />$msg</p>";
            echo "<p align=\"right\"><a href=\"index.php?id=gbook&del=$id\">Удалить</a></p>";
        }
    }
} else {
    $res = $sqlite->query("SELECT id, name, email, msg, strftime('%s', datetime) as dt FROM msgs ORDER BY id DESC");
    $rows = [];
    while ($r = $res->fetchArray(SQLITE3_ASSOC)) {
        $rows[] = $r;
    }
    $sqlite->close();

    $count = count($rows);
    echo "<p>Всего записей в гостевой книге: $count</p>";

    foreach ($rows as $row) {
        $id = $row['id'];
        $name = htmlspecialchars($row['name']);
        $email = htmlspecialchars($row['email']);
        $msg = nl2br(htmlspecialchars($row['msg']));
        $dt = !empty($row['dt']) ? date('d-m-Y в H:i', (int)$row['dt']) : date('d-m-Y в H:i');

        echo "<p><a href=\"mailto:$email\">$name</a> $dt написал<br />$msg</p>";
        echo "<p align=\"right\"><a href=\"index.php?id=gbook&del=$id\">Удалить</a></p>";
    }
}
/* Вывод записей из БД */
?>
