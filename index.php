<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>masukan data kalian</h1>
    <form method="POST" action="proses.php">
        <table>
            <tr>
                <td>
                    nama: <input type="text" name="nama">
                </td>
            </tr>
            <tr>
                <td>
                    umur: <input type="text" name="umur">
                </td>
            </tr>
            <tr>
                <td>
                    Email: <input type="text" name="email">
                </td>
            </tr>
            <tr>
                <td>
                    <input type="submit" value="kirim" name="kirim">
                </td>
            </tr>
        </table>
    </form>
</body>
</html>