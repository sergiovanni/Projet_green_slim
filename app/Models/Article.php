<?php

namespace App\Models;

use PDO;

class Article
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    /**
     * Récupère tous les articles en stock
     */
    public function getAllInStock()
    {
        $stmt = $this->db->query("SELECT * FROM Articlephp WHERE qteStocks > 0");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère tous les articles
     */
    public function getAll()
    {
        $stmt = $this->db->query("SELECT * FROM Articlephp");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère un article par ID
     */
    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM Articlephp WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Ajoute un nouvel article
     */
    public function create($titre, $description, $prix, $url, $qteStocks)
    {
        $stmt = $this->db->prepare(
            "INSERT INTO Articlephp (titre, description, prix, url, qteStocks) 
             VALUES (?, ?, ?, ?, ?)"
        );
        return $stmt->execute([$titre, $description, $prix, $url, $qteStocks]);
    }

    /**
     * Met à jour un article
     */
    public function update($id, $titre, $description, $prix, $qteStocks, $url = null)
    {
        $sql = "UPDATE Articlephp SET titre = ?, description = ?, prix = ?, qteStocks = ?";
        $params = [$titre, $description, $prix, $qteStocks];

        if ($url) {
            $sql .= ", url = ?";
            $params[] = $url;
        }

        $sql .= " WHERE id = ?";
        $params[] = $id;

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Supprime un article
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM Articlephp WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Diminue le stock après achat
     */
    public function decreaseStock($id, $quantity)
    {
        $stmt = $this->db->prepare(
            "UPDATE Articlephp SET qteStocks = qteStocks - ? WHERE id = ?"
        );
        return $stmt->execute([$quantity, $id]);
    }

    /**
     * Récupère le prochain ID disponible
     */
    public function getNextId()
    {
        $stmt = $this->db->query("SELECT MAX(id) AS max FROM Articlephp");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return ($result['max'] ?? 0) + 1;
    }
}
