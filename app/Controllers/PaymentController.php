<?php

namespace App\Controllers;

use App\Models\Article;
use App\Models\Cart;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class PaymentController
{
    private $articleModel;

    public function __construct($db)
    {
        $this->articleModel = new Article($db);
    }

    /**
     * Affiche le formulaire de paiement
     */
    public function show(Request $req, Response $res)
    {
        $error = null;

        ob_start();
        extract(['error' => $error]);
        include __DIR__ . "/../views/payment.php";
        $res->getBody()->write(ob_get_clean());
        return $res;
    }

    /**
     * Traite le paiement
     */
    public function process(Request $req, Response $res)
    {
        $data = $req->getParsedBody();

        $cardNum = str_replace(' ', '', $data['numcatre'] ?? '');
        $expDate = $data['dateexpeiration'] ?? '';
        $crypto = str_replace(' ', '', $data['numCrypto'] ?? '');

        // Validation simple des champs
        if (strlen($cardNum) !== 16 || strlen($crypto) !== 3) {
            return $res->withHeader('Location', '/paiement?error=1')->withStatus(302);
        }

        // Validation de la date d'expiration (min 3 mois)
        $expTime = strtotime($expDate);
        $now = strtotime(date('Y-m-d'));
        $diff = $expTime - $now;

        if ($diff < 7776000) { // 90 jours en secondes
            return $res->withHeader('Location', '/paiement?error=1')->withStatus(302);
        }

        // Récupérer le panier
        $cartContent = Cart::getContent();

        // Diminuer le stock pour chaque article
        foreach ($cartContent as $articleId => $quantity) {
            $this->articleModel->decreaseStock($articleId, $quantity);
        }

        // Vider le panier
        Cart::clear();

        // Rediriger vers une page de succès
        return $res->withHeader('Location', '/paiement-success')->withStatus(302);
    }

    /**
     * Affiche la confirmation de paiement
     */
    public function success(Request $req, Response $res)
    {
        ob_start();
        include __DIR__ . "/../views/payment-success.php";
        $res->getBody()->write(ob_get_clean());
        return $res;
    }
}
