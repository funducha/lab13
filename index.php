<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторная работа 13: AJAX и fetch</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .user-item { padding: 5px; margin: 2px 0; background-color: #f0f0f0; border-radius: 3px; }
        .form-group { margin-top: 20px; }
        #post-result { margin-top: 10px; font-weight: bold; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>AJAX и fetch: загрузка и отправка данных</h1>

    <h2>GET-запрос: Загрузить список</h2>
    <button id="load-button">Загрузить данные</button>
    <div id="user-list" style="margin-top: 15px;">
        <!-- Здесь будут отображаться загруженные пользователи -->
    </div>

    <h2>POST-запрос: Добавить запись</h2>
    <form id="add-user-form" class="form-group">
        <input type="text" id="name-input" placeholder="Введите имя" required>
        <button type="submit">Отправить</button>
    </form>
    <div id="post-result">
        <!-- Здесь будет отображаться результат отправки -->
    </div>

    <script>
        // --- Логика для GET-запроса ---
        const loadButton = document.getElementById('load-button');
        const userListDiv = document.getElementById('user-list');

        loadButton.addEventListener('click', () => {
            // Используем fetch для GET-запроса к api.php
            fetch('api.php')
                .then(response => {
                    // Проверяем, успешно ли выполнен запрос
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    // Парсим ответ как JSON
                    return response.json();
                })
                .then(data => {
                    // Очищаем контейнер перед вставкой новых данных
                    userListDiv.innerHTML = '';
                    // Перебираем полученный массив объектов и создаем HTML-элементы
                    data.forEach(user => {
                        const userElement = document.createElement('div');
                        userElement.classList.add('user-item');
                        userElement.textContent = user.name;
                        userListDiv.appendChild(userElement);
                    });
                })
                .catch(error => {
                    console.error('Ошибка при загрузке данных:', error);
                    userListDiv.innerHTML = '<p style="color: red;">Ошибка при загрузке данных</p>';
                });
        });

        // --- Логика для POST-запроса ---
        const addUserForm = document.getElementById('add-user-form');
        const nameInput = document.getElementById('name-input');
        const postResultDiv = document.getElementById('post-result');

        addUserForm.addEventListener('submit', (event) => {
            // Отменяем стандартную отправку формы (которая перезагружает страницу)
            event.preventDefault();

            // Формируем объект с данными для отправки
            const userData = {
                name: nameInput.value
            };

            // Используем fetch для POST-запроса
            fetch('api.php', {
                method: 'POST', // Указываем метод POST
                headers: {
                    'Content-Type': 'application/json' // Сообщаем серверу, что отправляем JSON
                },
                body: JSON.stringify(userData) // Преобразуем объект в JSON-строку для отправки
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                // Обрабатываем ответ от сервера
                if (data.status === 'success') {
                    postResultDiv.innerHTML = `<span class="success">${data.message}</span>`;
                    nameInput.value = ''; // Очищаем поле ввода
                } else {
                    postResultDiv.innerHTML = `<span class="error">Ошибка: ${data.message}</span>`;
                }
            })
            .catch(error => {
                console.error('Ошибка при отправке данных:', error);
                postResultDiv.innerHTML = '<span class="error">Ошибка соединения с сервером</span>';
            });
        });
    </script>
</body>
</html>