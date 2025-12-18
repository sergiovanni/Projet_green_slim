<?php

namespace App\Controllers;

use App\Models\Article;
use App\Models\Cart;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class CartController
{
    private $articleModel;

    public function __construct($db)
    {
        $this->articleModel = new Article($db);
    }

    /**
     * Affiche le panier
     */
    public function show(Request $req, Response $res)
    {
        $cartContent = Cart::getContent();
        $allArticles = $this->articleModel->getAll();

        // Créer un array indexé par ID
        $articlesById = [];
        foreach ($allArticles as $article) {
            $articlesById[$article['id']] = $article;
        }

        // Calculer le total et les articles du panier
        $cartItems = [];
        $total = 0;

        foreach ($cartContent as $articleId => $quantity) {
            if (isset($articlesById[$articleId])) {
                $article = $articlesById[$articleId];
                $itemTotal = $article['prix'] * $quantity;
                $cartItems[] = [
                    'article' => $article,
                    'quantity' => $quantity,
                    'itemTotal' => $itemTotal,
                ];
                $total += $itemTotal;
            }
        }

        ob_start();
        extract([
            'cartItems' => $cartItems,
            'total' => $total,
            'isEmpty' => empty($cartItems),
        ]);
        include __DIR__ . "/../views/cart.php";
        $res->getBody()->write(ob_get_clean());
        return $res;
    }

    /**
     * Ajoute un article au panier
     */
    public function add(Request $req, Response $res)
    {
        $data = $req->getParsedBody();
        $articleId = $data['panier'] ?? null;

        if ($articleId) {
            Cart::add($articleId);
        }

        return $res->withHeader('Location', '/')->withStatus(302);
    }

    /**
     * Retire un article du panier
     */
    public function remove(Request $req, Response $res)
    {
        $data = $req->getParsedBody();
        $articleId = $data['retire'] ?? null;

        if ($articleId) {
            Cart::remove($articleId);
        }

        return $res->withHeader('Location', '/panier')->withStatus(302);
    }
}
