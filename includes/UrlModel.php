<?php
class UrlModel
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function create($originalUrl, $shortCode)
    {
        $stmt = $this->pdo->prepare("INSERT INTO urls (original_url, short_code) VALUES (?, ?)");
        return $stmt->execute([$originalUrl, $shortCode]);
    }

    public function getByShortCode($shortCode)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM urls WHERE short_code = ?");
        $stmt->execute([$shortCode]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function incrementClicks($shortCode)
    {
        $stmt = $this->pdo->prepare("UPDATE urls SET clicks = clicks + 1 WHERE short_code = ?");
        return $stmt->execute([$shortCode]);
    }
}

function generateShortCode($length = 6)
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLen = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[random_int(0, $charactersLen - 1)];
    }
    return $randomString;
}