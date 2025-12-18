<?php

namespace App\Models;

use PDO;

class User
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    /**
     * Authentifie un utilisateur (admin simple: root/root)
     */
    public function authenticate($login, $mdp)
    {
        // Pour ce projet, utilisation d'identifiants simples
        // En production, utiliser une vraie table users avec hash bcrypt
        if ($login === 'root' && $mdp === 'root') {
            return ['id' => 1, 'login' => 'root', 'role' => 'admin'];
        }
        return null;
    }

    /**
     * Récupère un utilisateur par login
     */
    public function getByLogin($login)
    {
        // Implémentation si table users existe
        // $stmt = $this->db->prepare("SELECT * FROM users WHERE login = ?");
        // $stmt->execute([$login]);
        // return $stmt->fetch(PDO::FETCH_ASSOC);
        return null;
    }
}
