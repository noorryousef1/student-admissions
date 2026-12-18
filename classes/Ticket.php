<?php
class Ticket
{
    public ?int  $id        = null;
    public int    $studentId = 0;
    public string $subject   = '';
    public string $category  = '';
    public string $question  = '';
    public string $status    = 'Open';
    public ?string $createdAt = null;

    private PDO $pdo;
    private ?Logger $logger;

    public function __construct(PDO $pdo, ?Logger $logger = null)
    {
        $this->pdo    = $pdo;
        $this->logger = $logger;
    }

    public function open(int $studentId, string $subject, string $category, string $question): int
    {
        $sql  = "INSERT INTO tickets (student_id, subject, category, question, status)
                 VALUES (?, ?, ?, ?, 'Open')";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$studentId, $subject, $category, $question]);

        $id = (int) $this->pdo->lastInsertId();

        if ($this->logger !== null) {
            $this->logger->log('OPENED', $id, $studentId);
        }
        return $id;
    }

    public function close(int $ticketId, int $adminId): bool
    {
        $stmt = $this->pdo->prepare("UPDATE tickets SET status = 'Closed' WHERE id = ?");
        $ok   = $stmt->execute([$ticketId]);

        if ($ok && $this->logger !== null) {
            $this->logger->log('CLOSED', $ticketId, $adminId);
        }
        return $ok;
    }

    public function markInProgress(int $ticketId): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE tickets SET status = 'In Progress' WHERE id = ? AND status = 'Open'"
        );
        return $stmt->execute([$ticketId]);
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM tickets WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function getByStudent(int $studentId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM tickets WHERE student_id = ? ORDER BY created_at DESC"
        );
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }

    public function getAll(?string $status = null, ?string $category = null): array
    {
        $sql = "SELECT t.*, u.first_name, u.last_name
                FROM tickets t
                JOIN users u ON t.student_id = u.id
                WHERE 1 = 1";
        $params = [];

        if (!empty($status)) {
            $sql .= " AND t.status = ?";
            $params[] = $status;
        }
        if (!empty($category)) {
            $sql .= " AND t.category = ?";
            $params[] = $category;
        }
        $sql .= " ORDER BY t.created_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
