
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabella CSV</title>
</head>
<body>
    <?php
    echo "<table>";
    $path = 'csv/users.csv';
    $handle = fopen($path, "r"); 

    while (($row = fgetcsv($handle)) !== false) {

    // var_dump($row)
    echo "<tr>";
    foreach ($row as $cell) {
        echo "<td>";
        echo htmlspecialchars($cell);
        echo "</td>";
        }
        echo "</tr>";
    }

    fclose($handle); 
    echo "</table>";
    ?>
    
</body>
</html>