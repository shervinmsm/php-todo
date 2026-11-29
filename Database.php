<?php
// کلاس اتصال به دیتابیس (الگوی Singleton: فقط یک اتصال ساخته می‌شود)
class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            $dsn = 'mysql:host=localhost;dbname=todo_app;charset=utf8mb4';
            // تنظیمات پیش‌فرض XAMPP: کاربر root بدون رمز عبور
            self::$connection = new PDO($dsn, 'root', '', [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }
        return self::$connection;
    }
}
