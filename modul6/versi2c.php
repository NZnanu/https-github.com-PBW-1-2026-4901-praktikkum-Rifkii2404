<html>
<head>
    <style>
        body {
            font-family: Verdana, Geneva, Tahoma, sans-serif;
        }
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
        }
    </style>
    <link rel="stylesheet"href="style.css">
</head>
<body>
    <h1>Galeri Hewan</h1>
    <table>
        <tr>
            <th>No.</th>
            <th>Nama</th>
            <th>Foto</th>
            <th>Jumlah Kaki</th>
            <th>Cari di Google</th>
        </tr>
        <?php
        $data = array (
            "bebek" => 2, 
            "angsa" => 2, 
            "ayam" => 2, 
            "kambing" => 4, 
            "kalkun" => 2, 
            "domba" => 4, 
            "kelinci" => 4, 
            "kerbau" => 4, 
            "kuda" => 4, 
            "sapi" => 4
            );
        ksort($data);
        
        $i = 1;
        foreach ($data as $item => $kaki) {
        ?>
        <tr>
            <td><?php echo $i ?></td>
            <td><?php echo $item ?></td>
            <td><img src="img/<?php echo $item ?>.jpg" width="50" height="50" alt=""></td>
            <td><?php echo $kaki ?></td>
            <td><a href="https://www.google.com/search?tbm=isch&q=<?php echo $item?>"
            target="_blank">Cari</a></td>
        </tr>
        <?php 
        $i++;
        }   
        ?>
    </table>
</body>
</html>