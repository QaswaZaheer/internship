<?php
// Guestbook: validate input, save with a prepared statement, escape all output.

$pdo = new PDO("sqlite:" . __DIR__ . "/data.sqlite");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec("CREATE TABLE IF NOT EXISTS messages (
    id INTEGER PRIMARY KEY,
    name TEXT NOT NULL,
    body TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
)");

// Short helper so every printed value is escaped the same way.
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

$errors = [];
$name = "";
$body = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $body = trim($_POST["message"] ?? "");

    if ($name === "") {
        $errors["name"] = "Please enter your name.";
    } elseif (strlen($name) > 50) {
        $errors["name"] = "Name must be 50 characters or fewer.";
    }

    if ($body === "") {
        $errors["message"] = "Please enter a message.";
    } elseif (strlen($body) > 500) {
        $errors["message"] = "Message must be 500 characters or fewer.";
    }

    if (!$errors) {
        // Prepared statement: user input is sent separately from the SQL.
        $stmt = $pdo->prepare("INSERT INTO messages (name, body) VALUES (?, ?)");
        $stmt->execute([$name, $body]);
        header("Location: " . $_SERVER["PHP_SELF"] . "?saved=1");
        exit;
    }
}

$saved = isset($_GET["saved"]);
$messages = $pdo->query("SELECT name, body, created_at FROM messages ORDER BY id DESC LIMIT 20");

$title = "Guestbook";
include "header.php";
?>

<h2>Leave a message</h2>

<?php if ($saved): ?>
  <p class="ok">Thank you! Your message was saved.</p>
<?php endif; ?>

<form method="post" novalidate>
  <label for="name">Name</label>
  <input id="name" name="name" value="<?= e($name) ?>">
  <?php if (isset($errors["name"])): ?><div class="error"><?= e($errors["name"]) ?></div><?php endif; ?>

  <label for="message">Message</label>
  <textarea id="message" name="message" rows="4"><?= e($body) ?></textarea>
  <?php if (isset($errors["message"])): ?><div class="error"><?= e($errors["message"]) ?></div><?php endif; ?>

  <button type="submit">Send</button>
</form>

<h2>Latest messages</h2>
<?php $any = false; foreach ($messages as $row): $any = true; ?>
  <div class="entry">
    <strong><?= e($row["name"]) ?></strong> <small><?= e($row["created_at"]) ?></small>
    <p><?= e($row["body"]) ?></p>
  </div>
<?php endforeach; ?>
<?php if (!$any): ?><p>No messages yet. Be the first!</p><?php endif; ?>

<?php include "footer.php"; ?>