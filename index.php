<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="">
</head>
<body>

    <table>
        <tbody>
            <?php include 'read.php'; ?>
        </tbody>
    </table>

    <form action="create.php" method="POST">
        <label for="name">Name: </label>
        <input type="text" id="name" name="name">
        <label for="score">Score: </label>
        <input type="number" id="score" name="score">
        <button id="submit">submit</button>
    </form>
</body>
</html>