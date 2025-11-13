<?php
$skor = array(
    "Andi" => "85",
    "Budi" => "92",
    "Citra" => "78",
    "Dewi" => "95"
);


arsort($skor);

?>


<!DOCTYPE html>
<html>
<head>
    <title>Daftar Skor</title>
</head>
<body>

<h2>Daftar Skor</h2>

<table border="1">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Skor</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Menampilkan data yang sudah diurutkan
        foreach ($skor as $nama => $nilai) {
            echo "<tr>";
            echo "<td>" . $nama . "</td>";
            echo "<td>" . $nilai . "</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

</body>
</html>
