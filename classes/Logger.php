<?php
class Logger
{
    private string $logFile;

    public function __construct(string $logFile)
    {
        $this->logFile = $logFile;
    }

    public function log(string $action, int $ticketId, int $userId): void
    {
        $timestamp = date('Y-m-d H:i');
        $line = "{$timestamp} | {$action} | ticket={$ticketId} | user={$userId}" . PHP_EOL;

        file_put_contents($this->logFile, $line, FILE_APPEND | LOCK_EX);
    }
}
