<?php
// Включаем отображение ошибок для отладки
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Папка для загрузки файлов
$uploadDir = 'upload/';

// 1. Проверяем, не пустое ли поле file_name
if (empty($_POST['file_name'])) {
    header('Location: index.html');
    exit; // Важно остановить выполнение скрипта
}

// 2. Проверяем, был ли файл передан и нет ли ошибок
if (!isset($_FILES['content']) || $_FILES['content']['error'] !== UPLOAD_ERR_OK) {
    header('Location: index.html');
    exit;
}

// Получаем имя файла из формы
$newFileName = $_POST['file_name'];

// Получаем расширение оригинального файла
$fileExtension = pathinfo($_FILES['content']['name'], PATHINFO_EXTENSION);

// Формируем полное имя файла с расширением
if (!empty($fileExtension)) {
    $newFileName .= '.' . $fileExtension;
}

// Полный путь к файлу
$uploadFilePath = $uploadDir . $newFileName;

// 3. Создаём папку upload, если её нет
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// 4. Перемещаем загруженный файл
if (move_uploaded_file($_FILES['content']['tmp_name'], $uploadFilePath)) {
    // Получаем размер файла
    $fileSize = filesize($uploadFilePath);
    
    // Форматируем размер для удобочитаемости
    $formattedSize = formatFileSize($fileSize);
    
    // Отображаем результат
    echo "<h2>Файл успешно загружен!</h2>";
    echo "<p><strong>Путь к файлу:</strong> " . realpath($uploadFilePath) . "</p>";
    echo "<p><strong>Размер файла:</strong> " . $formattedSize . " (" . $fileSize . " байт)</p>";
    echo "<p><a href='index.html'>Загрузить ещё файл</a></p>";
} else {
    echo "<h2>Ошибка при сохранении файла</h2>";
    echo "<p><a href='index.html'>Вернуться к форме</a></p>";
}

/**
 * Функция для форматирования размера файла
 */
function formatFileSize($bytes) {
    $units = ['Б', 'КБ', 'МБ', 'ГБ'];
    $i = 0;
    while ($bytes >= 1024 && $i < count($units) - 1) {
        $bytes /= 1024;
        $i++;
    }
    return round($bytes, 2) . ' ' . $units[$i];
}
?>