<?php

require_once __DIR__ . '/../src/functions.php';

$rows = list_submissions();
require __DIR__ . '/_header.php';
?>

<h2>Форма відгуку</h2>

<form action="submit.php" method="post">

    <input type="hidden"
           name="_token"
           value="<?= e(csrf_token()) ?>">

    <p>
        <label>Ім'я</label><br>
        <input type="text"
               name="name"
               required>
    </p>

    <p>
        <label>Email</label><br>
        <input type="email"
               name="email">
    </p>

    <p>
        <label>Повідомлення</label><br>
        <textarea name="message"
                  rows="5"
                  required></textarea>
    </p>

    <button type="submit">
        Надіслати
    </button>

</form>

<hr>

<h2>Повідомлення</h2>

<?php if (!$rows): ?>

<p>Записів поки немає.</p>

<?php else: ?>

<table border="1" cellpadding="8">

    <tr>
        <th>Дата</th>
        <th>Ім'я</th>
        <th>Email</th>
        <th>Повідомлення</th>
    </tr>

    <?php foreach ($rows as $row): ?>

    <tr>
        <td><?= e($row['created_at']) ?></td>
        <td><?= e($row['name']) ?></td>
        <td><?= e($row['email']) ?></td>
        <td><?= e($row['message']) ?></td>
    </tr>

    <?php endforeach; ?>

</table>

<?php endif; ?>

<?php require __DIR__ . '/_footer.php'; ?>