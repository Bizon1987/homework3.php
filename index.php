<?php
declare(strict_types=1);

// Функция для получения ввода пользователя
function getUserInput(string $prompt): string {
    echo $prompt;
    return trim(fgets(STDIN));
}

// Функция для приведения первой буквы к верхнему регистру (работает с кириллицей)
function capitalizeFirst(string $text): string {
    return mb_strtoupper(mb_substr($text, 0, 1, 'UTF-8'), 'UTF-8') . mb_strtolower(mb_substr($text, 1, null, 'UTF-8'), 'UTF-8');
}

// Запрос данных у пользователя
$firstName = getUserInput("Введите имя: ");
$lastName = getUserInput("Введите фамилию: ");
$middleName = getUserInput("Введите отчество: ");

// Приведение к правильному регистру
$firstName = capitalizeFirst($firstName);
$lastName = capitalizeFirst($lastName);
$middleName = capitalizeFirst($middleName);

// Создание требуемых переменных

// Полное ФИО
$fullName = $lastName . ' ' . $firstName . ' ' . $middleName;

// Фамилия и инициалы
$surnameAndInitials = $lastName . ' ' . mb_substr($firstName, 0, 1, 'UTF-8') . '.' . mb_substr($middleName, 0, 1, 'UTF-8') . '.';

// Аббревиатура (первые буквы ФИО)
$fio = mb_substr($lastName, 0, 1, 'UTF-8') . mb_substr($firstName, 0, 1, 'UTF-8') . mb_substr($middleName, 0, 1, 'UTF-8');

// Вывод результатов
echo "\nРезультаты стандартизации:\n";
echo "Полное имя: '$fullName'\n";
echo "Фамилия и инициалы: '$surnameAndInitials'\n";
echo "Аббревиатура: '$fio'\n";
?>
