<?php
// ============================================================
//  Manager Collaborateur — CRUD
// ============================================================

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Collaborateur.php';

class CollaborateurManager {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = getPDO();
    }

    // Récupère tous les collaborateurs
    public function getAll(): array {
        $stmt = $this->pdo->query("SELECT * FROM collaborateurs ORDER BY id DESC");
        $rows = $stmt->fetchAll();
        $collabs = [];
        foreach ($rows as $row) {
            $collabs[] = new Collaborateur($row['nom'], (int)$row['age'], $row['role'], (int)$row['id']);
        }
        return $collabs;
    }

    // Ajoute un collaborateur
    public function add(Collaborateur $c): bool {
        $stmt = $this->pdo->prepare("INSERT INTO collaborateurs (nom, age, role) VALUES (:nom, :age, :role)");
        return $stmt->execute([
            ':nom' => $c->getNom(),
            ':age' => $c->getAge(),
            ':role'=> $c->getRole(),
        ]);
    }

    // Supprime un collaborateur
    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM collaborateurs WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Recherche par nom ou rôle
    public function search(string $motCle): array {
        $stmt = $this->pdo->prepare("SELECT * FROM collaborateurs WHERE nom LIKE :mot OR role LIKE :mot ORDER BY id DESC");
        $stmt->execute([':mot' => "%$motCle%"]);
        $rows = $stmt->fetchAll();
        $collabs = [];
        foreach ($rows as $row) {
            $collabs[] = new Collaborateur($row['nom'], (int)$row['age'], $row['role'], (int)$row['id']);
        }
        return $collabs;
    }

    // Compte total
    public function count(): int {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM collaborateurs");
        return (int)$stmt->fetchColumn();
    }
}