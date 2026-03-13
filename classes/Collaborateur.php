<?php
// ============================================================
//  Classe Collaborateur — Nexus Hub
// ============================================================

class Collaborateur {
    private int $id;
    private string $nom;
    private int $age;
    private string $role;

    public function __construct(string $nom, int $age, string $role, int $id = 0) {
        $this->nom = $nom;
        $this->age = $age;
        $this->role = $role;
        $this->id = $id;
    }

    // Getters
    public function getId(): int { return $this->id; }
    public function getNom(): string { return $this->nom; }
    public function getAge(): int { return $this->age; }
    public function getRole(): string { return $this->role; }

    // Setters
    public function setNom(string $nom) { $this->nom = $nom; }
    public function setAge(int $age) { $this->age = $age; }
    public function setRole(string $role) { $this->role = $role; }

    // Bonus Directeur
    public function isDirecteur(): bool {
        return strtolower($this->role) === 'directeur';
    }

    // Affichage avec étoile si Directeur
    public function getNomAffiche(): string {
        return $this->isDirecteur() ? $this->nom . ' ⭐' : $this->nom;
    }
}