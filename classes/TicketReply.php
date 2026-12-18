<?php
class TicketReply
{
    public ?int  $id       = null;
    public int    $ticketId = 0;
    public int    $authorId = 0;
    public string $body     = '';
    public ?string $createdAt = null;

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function add(int $ticketId, int $authorId, string $body): bool
    {
        $check = $this->pdo->prepare("SELECT status FROM tickets WHERE id = ?");
        $check->execute([$ticketId]);
        $status = $check->fetchColumn();

        if ($status === false || $status === 'Closed') {
            return false;
        }

        $sql  = "INSERT INTO ticket_replies (ticket_id, author_id, body)
                 VALUES (?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$ticketId, $authorId, $body]);
    }

    public function getByTicket(int $ticketId): array
    {
        $sql = "SELECT r.*, u.first_name, u.last_name, u.role
                FROM ticket_replies r
                JOIN users u ON r.author_id = u.id
                WHERE r.ticket_id = ?
                ORDER BY r.created_at ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$ticketId]);
        return $stmt->fetchAll();
    }
}
