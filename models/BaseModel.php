<?php
// models/BaseModel.php
require_once __DIR__ . '/Database.php';

class BaseModel
{
    protected $db;
    protected $table;

    public function __construct($table)
    {
        $this->db = Database::getInstance()->getPdo();
        $this->table = $table;
    }

    public function getAll()
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function delete($id)
    {
        try {
            $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
            return $stmt->execute(['id' => $id]);
        } catch (PDOException $e) {
            // Обработка ошибки внешнего ключа
            return "Невозможно удалить запись: на неё ссылаются другие данные.";
        }
    }

    public function save($data, $id = null)
    {
        if ($id) {
            // UPDATE
            $fields = [];
            foreach ($data as $key => $value) {
                $fields[] = "$key = :$key";
            }
            $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id";
            $data['id'] = $id;
        } else {
            // INSERT
            $keys = implode(', ', array_keys($data));
            $vals = ':' . implode(', :', array_keys($data));
            $sql = "INSERT INTO {$this->table} ($keys) VALUES ($vals)";
        }
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }
}