<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 4</title>
    <style>
        table {
            border-collapse: collapse;
            margin: 20px 0;
        }
        td {
            border: 6px double black;
            padding: 15px;
            vertical-align: middle;
        }
        img {
            max-width: 150px;
            height: auto;
            display: block;
        }
    </style>
</head>
<body>
    <?php if (!empty($jokes)): ?>
        <table>
            <tr>
                <th>Joke Text</th>
                <th>Joke Date</th>
                <th>Image</th>
            </tr>
            <?php foreach ($jokes as $joke): ?>
                <tr>
                    <td>
                        <?php echo htmlspecialchars($joke['joketext']); ?>
                    </td>
                    
                    <td>
                        <?php 
                            if (!empty($joke['jokedate'])) {
                                echo date('D d M Y', strtotime($joke['jokedate'])); 
                            }
                        ?>
                    </td>
                    
                    <td>
                        <?php if (!empty($joke['image'])): ?>
                            <img src="data:image/jpeg;base64,<?php echo base64_encode($joke['image']); ?>" alt="Joke Image">
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>Data connection failed.</p>
    <?php endif; ?>
</body>
</html>