<?php
// کلاس Task: تمام عملیات CRUD با Prepared Statement
class Task
{
    private const PRIORITIES = ['low', 'medium', 'high'];

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Read: همه‌ی کارها (ناتمام‌ها اول)
    public function all(): array
    {
        $sql = 'SELECT * FROM tasks ORDER BY is_done ASC, id DESC';
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Read: یک کار با شناسه
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tasks WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    // Create
    public function create(string $title, string $priority): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO tasks (title, priority) VALUES (:title, :priority)'
        );
        $stmt->execute([
            ':title'    => $title,
            ':priority' => $this->validPriority($priority),
        ]);
    }

    // Update: ویرایش عنوان و اولویت
    public function update(int $id, string $title, string $priority): void
    {
        $stmt = $this->db->prepare(
            'UPDATE tasks SET title = :title, priority = :priority WHERE id = :id'
        );
        $stmt->execute([
            ':title'    => $title,
            ':priority' => $this->validPriority($priority),
            ':id'       => $id,
        ]);
    }

    // Update: تغییر وضعیت انجام‌شده / انجام‌نشده
    public function toggleDone(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE tasks SET is_done = 1 - is_done WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    // Delete
    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM tasks WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    private function validPriority(string $priority): string
    {
        return in_array($priority, self::PRIORITIES, true) ? $priority : 'medium';
    }
}
