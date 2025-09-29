<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 50px auto; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], input[type="password"] {
            width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;
        }
        button { 
            background: #007bff; color: white; padding: 12px 20px; 
            border: none; border-radius: 4px; cursor: pointer; width: 100%;
        }
        .error { color: red; margin-bottom: 15px; }
        .success { color: green; margin-bottom: 15px; }
    </style>
</head>
<body>
    <h2>Регистрация</h2>
    
    <form action="register.php" method="POST">
        <div class="form-group">
            <label for="number">Номер телефона:</label>
            <input type="text" id="number" name="number" required>
        </div>
        
        <div class="form-group">
            <label for="pass">Пароль:</label>
            <input type="password" id="pass" name="pass" required>
        </div>
        
        <div class="form-group">
            <label for="repeatpass">Повторите пароль:</label>
            <input type="password" id="repeatpass" name="repeatpass" required>
        </div>
        
        <button type="submit">Зарегистрироваться</button>
    </form>
    
    <div id="message"></div>
    
    <script>
        // Обработка AJAX отправки формы (опционально)
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('register.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                document.getElementById('message').innerHTML = data;
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    </script>
</body>
</html>