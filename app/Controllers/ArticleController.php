<?php

namespace App\Controllers;

use App\Models\Article;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class ArticleController
{
    private $articleModel;

    public function __construct($db)
    {
        $this->articleModel = new Article($db);
    }

    /**
     * Affiche la page d'accueil avec les articles en stock
     */
    public function home(Request $req, Response $res)
    {
        $articles = $this->articleModel->getAllInStock();

        // Convertir en array indexé par ID pour le calcul du panier
        $articlesById = [];
        foreach ($articles as $article) {
            $articlesById[$article['id']] = $article;
        }

        $res->getBody()->write(
            $this->renderView('home.php', [
                'articles' => $articles,
                'articlesById' => $articlesById,
            ])
        );
        return $res;
    }

    /**
     * Affiche les détails d'un article
     */
    public function show(Request $req, Response $res, $args)
    {
        $article = $this->articleModel->getById($args['id']);

        if (!$article) {
            return $res->withStatus(404);
        }

        ob_start();
        include __DIR__ . "/../views/article-detail.php";
        $res->getBody()->write(ob_get_clean());
        return $res;
    }

    /**
     * Rend une vue PHP
     */
    protected function renderView($view, $data = [])
    {
        ob_start();
        extract($data);
        include __DIR__ . "/../views/$view";
        return ob_get_clean();
    }
}
