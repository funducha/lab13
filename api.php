<?php
// Устанавливаем заголовок, чтобы клиент знал, что мы возвращаем JSON
header("Content-Type: application/json");

// Определяем метод запроса
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Обработка GET-запроса: возвращаем список пользователей
        $users = [
            ["name" => "Иван"],
            ["name" => "Анна"],
            ["name" => "Олег"],
            ["name" => "Мария"]
        ];
        echo json_encode($users);
        break;

    case 'POST':
        // Обработка POST-запроса: получаем данные из тела запроса
        // php://input позволяет прочитать сырые данные POST-запроса
        $inputJSON = file_get_contents("php://input");
        $input = json_decode($inputJSON, true); // Декодируем JSON в ассоциативный массив

        // Извлекаем имя. Если его нет, подставляем пустую строку.
        $name = $input['name'] ?? '';

        // Проверяем, передано ли имя
        if (!empty($name)) {
            // В реальном приложении здесь было бы сохранение в базу данных.
            // Мы же просто имитируем успешное добавление.
            $response = [
                "status" => "success",
                "message" => "Данные добавлены. Имя: " . htmlspecialchars($name)
            ];
        } else {
            // Если имя пустое, возвращаем ошибку
            $response = [
                "status" => "error",
                "message" => "Имя не может быть пустым"
            ];
        }

        echo json_encode($response);
        break;

    default:
        // Обработка других методов (не используется в работе)
        http_response_code(405); // Method Not Allowed
        echo json_encode(["error" => "Method not allowed"]);
        break;
}
?>