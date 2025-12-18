<?php

namespace App\Models;

class Cart
{
    /**
     * Initialise le panier en session
     */
    public static function init()
    {
        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = [];
        }
    }

    /**
     * Ajoute un article au panier
     */
    public static function add($articleId, $quantity = 1)
    {
        self::init();
        
        if (isset($_SESSION['panier'][$articleId])) {
            $_SESSION['panier'][$articleId] += $quantity;
        } else {
            $_SESSION['panier'][$articleId] = $quantity;
        }
    }

    /**
     * Diminue la quantité d'un article
     */
    public static function remove($articleId)
    {
        self::init();

        if (isset($_SESSION['panier'][$articleId])) {
            if ($_SESSION['panier'][$articleId] > 1) {
                $_SESSION['panier'][$articleId]--;
            } else {
                unset($_SESSION['panier'][$articleId]);
            }
        }
    }

    /**
     * Obtient le contenu du panier
     */
    public static function getContent()
    {
        self::init();
        return $_SESSION['panier'];
    }

    /**
     * Vide le panier
     */
    public static function clear()
    {
        $_SESSION['panier'] = [];
    }

    /**
     * Calcule le total du panier
     */
    public static function getTotal($articles)
    {
        self::init();
        $total = 0;

        foreach ($_SESSION['panier'] as $articleId => $quantity) {
            if (isset($articles[$articleId])) {
                $total += $articles[$articleId]['prix'] * $quantity;
            }
        }

        return $total;
    }

    /**
     * Récupère le nombre d'articles dans le panier
     */
    public static function count()
    {
        self::init();
        return count($_SESSION['panier']);
    }
}
