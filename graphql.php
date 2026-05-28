<?php
require_once __DIR__ . '/vendor/autoload.php';

use GraphQL\GraphQL;
use GraphQL\Type\Schema;
use GraphQL\Type\Definition\Type;
use GraphQL\Type\Definition\ObjectType;

// 1. Описываем тип данных (например, Пользователь)
$userType = new ObjectType([
    'name' => 'User',
    'fields' => [
        'id' => Type::int(),
        'name' => Type::string(),
        'email' => Type::string(),
    ]
]);

// 2. Описываем корневой запрос (Query) — то, что клиент может запрашивать
$queryType = new ObjectType([
    'name' => 'Query',
    'fields' => [
        'user' => [
            'type' => $userType,
            'args' => [
                'id' => Type::nonNull(Type::int()), // Обязательный аргумент ID
            ],
            // Резолвер — функция, которая идет в БД или массив за данными
            'resolve' => function ($rootValue, array $args) {
                // Имитируем поиск в БД
                $users = [
                    1 => ['id' => 1, 'name' => 'Иван', 'email' => 'ivan@example.com'],
                    2 => ['id' => 2, 'name' => 'Мария', 'email' => 'maria@example.com'],
                ];
                return $users[$args['id']] ?? null;
            }
        ]
    ]
]);

// 3. Создаем схему
$schema = new Schema([
    'query' => $queryType
]);

// 4. Обрабатываем входящий HTTP-запрос
try {
    $rawInput = file_get_contents('php://input');
    $input = json_decode($rawInput, true);
    $query = $input['query'] ?? '';
    $variableValues = $input['variables'] ?? null;

    // Выполняем GraphQL запрос
    $result = GraphQL::executeQuery($schema, $query, null, null, $variableValues);
    $output = $result->toArray();
} catch (\Exception $e) {
    $output = [
        'errors' => [
            ['message' => $e->getMessage()]
        ]
    ];
}

// Отдаем JSON ответ
header('Content-Type: application/json; charset=UTF-8');
echo json_encode($output);