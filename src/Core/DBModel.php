<?php

namespace App\Core;

use Exception;
use PDOException;
use PDOStatement;

abstract class DBModel
{
    abstract public static function tableName(): string;
    public static function query(string $sql): PDOStatement
    {
        return App::$app->db->query($sql);
    }

    public static function prepare(string $sql): PDOStatement
    {
        return App::$app->db->prepare($sql);
    }

    public static function findAll(): array
    {
        $table = static::tableName();

        $sql = "SELECT * FROM {$table} ORDER BY id ASC";
        try {
            return self::query($sql)->fetchAll();
        } catch (PDOException $e) {
            throw new Exception('Не удалось выполнить выборку всех данных');
        }
    }

    public static function findOne(array $filter): array|false
    {
        $table = static::tableName();

        $attrs = array_keys($filter);
        foreach ($attrs as $attr) {
            if (!property_exists(static::class, $attr)) {
                throw new Exception('Свойство объекта не найдено, отмена...');
            }
        }

        $clause = implode(' AND ', array_map(fn($item) => "$item = :$item", $attrs));

        $sql = "SELECT * FROM {$table} WHERE {$clause}";
        try {
            $stmt = self::prepare($sql);
            foreach ($filter as $key => $value) {
                $stmt->bindValue(":{$key}", $value);
            }
            $stmt->execute();

            return $stmt->fetch();
        } catch (PDOException $e) {
            throw new Exception('Не удалось выполнить поиск данных, отмена...');
        }
    }

    public static function save(array $data): bool
    {
        $table = static::tableName();

        $fields = '';
        $palceholders = '';
        foreach ($data as $key => $value) {
            $fields .= "{$key},";
            $palceholders .= ":{$key},";
        }

        $fields = rtrim($fields, ',');
        $palceholders = rtrim($palceholders, ',');

        $sql = "INSERT INTO {$table}({$fields}) VALUES({$palceholders})";

        $stmt = self::prepare($sql);

        foreach ($data as $key => $value) {
            $stmt->bindValue(":{$key}", $value);
        }
        try {
            $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception('Не удалось создать запись');
        }

        return true;
    }

    public static function update(array $data): bool
    {
        try {
            $table = static::tableName();

            $setString = '';
            foreach ($data as $attribute => $value) {
                if ($attribute == 'id')
                    continue;
                $setString .= "{$attribute} = :{$attribute},";
            }
            $setString = rtrim($setString, ',');

            $sql = "UPDATE {$table} SET {$setString} WHERE id = :id";

            $stmt = self::prepare($sql);

            foreach ($data as $attribute => $value) {
                $stmt->bindValue(":{$attribute}", $value);
            }

            $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception('Не удалось обновить запись');
        }

        return true;
    }

    public static function delete(int $id): bool
    {
        try {
            $table = static::tableName();

            $sql = "DELETE FROM {$table} WHERE id = :id";

            $stmt = self::prepare($sql);
            $stmt->bindValue(":id", $id);
            $stmt->execute();
        } catch (PDOException $e) {
            throw new Exception('Не удалось удалить запись');
        }

        return true;
    }
}
