<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>zadanie domowe - artur jajdelski</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            display: flex;
            font-weight: light;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background: #f3f3f3;
            padding: 50px;
            border-radius: 30px;
            width: 100%;
            max-width: 400px;
        }
        h2 { text-align: center; margin-bottom: 20px; color: #333; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            box-sizing: border-box;
            border: 1px solid #e9e9e9;
            border-radius: 10px;
        }
        textarea { height: 80px; resize: vertical; }
        button {
            width: 100%;
            margin-top: 15px;
            padding: 10px;
            background-color: #dbdbdb;
            color: #000000;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.5s
        }
        button:hover { color: white; background-color: #0056b3; transition: 0.5s;}
        .info { background: #e9ecef; padding: 10px; margin-top: 20px; border-radius: 5px; word-break: break-word; }
        .error { color: #dc3545; background: #f8d7da; padding: 10px; margin-top: 20px; border-radius: 5px; font-weight: bold; }
        .domain-info { color: #000000; margin-top: 10px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h2>formularz</h2>
        <form method="POST">
            <label for="name">imie:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">email</label>
            <input type="email" id="email" name="email" required>

            <label for="message">tresc</label>
            <textarea id="message" name="message" required></textarea>

            <button type="submit">wyslij</button>
        </form>

        <?php
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            
            $rawName = $_POST['name'] ?? '';
            $rawEmail = $_POST['email'] ?? '';
            $rawMessage = $_POST['message'] ?? '';

            
            function sprawdz_domene($email) {
                $parts = explode('@', $email);
                return $parts[1] ?? 'brak';
            }
            $domain = sprawdz_domene($rawEmail);
            echo '<p class="domain-info"> Domena użytkownika: ' . htmlspecialchars($domain, ENT_QUOTES, 'UTF-8') . '</p>';

          
            if (preg_match('/\b(dupa|dupek)\b/i', $rawMessage)) {
                echo '<p class="error"> Uwaga: Wykryto niedozwolone słowo w treści wiadomości!</p>';
            }

          
            $safeName = htmlspecialchars($rawName, ENT_QUOTES, 'UTF-8');
            $safeEmail = htmlspecialchars($rawEmail, ENT_QUOTES, 'UTF-8');
            $safeMessage = htmlspecialchars($rawMessage, ENT_QUOTES, 'UTF-8');

          
            $dataArray = [$safeName, $safeEmail, $safeMessage, "Domena: " . htmlspecialchars($domain, ENT_QUOTES, 'UTF-8')];
            $raport = implode(' | ', $dataArray);
            echo '<div class="info"><strong>📄 Raport:</strong><br>' . $raport . '</div>';
        }
        ?>
    </div>
</body>
</html>