<?php
class User
{
    public ?int  $id        = null;
    public string $firstName = '';
    public string $lastName  = '';
    public string $email     = '';
    public string $role      = 'student';

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function register(string $firstName, string $lastName, string $email, string $password): bool
    {
        if ($this->findByEmail($email) !== null) {
            return false;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql  = "INSERT INTO users (first_name, last_name, email, password)
                 VALUES (?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $ok   = $stmt->execute([$firstName, $lastName, $email, $hash]);

        if ($ok) {
            $this->id        = (int) $this->pdo->lastInsertId();
            $this->firstName = $firstName;
            $this->lastName  = $lastName;
            $this->email     = $email;
            $this->role      = 'student';
        }
        return $ok;
    }

    public function login(string $email, string $password): bool
    {
        $row = $this->findByEmail($email);

        if ($row !== null && password_verify($password, $row['password'])) {
            $this->fill($row);
            return true;
        }
        return false;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if ($row) {
            $this->fill($row);
        }
        return $row ?: null;
    }

    public function updateProfile(int $id, string $firstName, string $lastName, string $email): bool
    {
        $sql  = "UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$firstName, $lastName, $email, $id]);
    }

    private function fill(array $row): void
    {
        $this->id        = (int) $row['id'];
        $this->firstName = $row['first_name'];
        $this->lastName  = $row['last_name'];
        $this->email     = $row['email'];
        $this->role      = $row['role'];
    }
}
