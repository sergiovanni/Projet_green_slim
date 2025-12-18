<?php

namespace App\Controllers;

use App\Models\User;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class AuthController
{
    private $userModel;

    public function __construct($db)
    {
        $this->userModel = new User($db);
    }

    /**
     * Affiche le formulaire de login
     */
    public function showLogin(Request $req, Response $res)
    {
        $error = $req->getQueryParams()['error'] ?? null;

        ob_start();
        include __DIR__ . "/../views/login.php";
        $res->getBody()->write(ob_get_clean());
        return $res;
    }

    /**
     * Traite le formulaire de login
     */
    public function handleLogin(Request $req, Response $res)
    {
        $data = $req->getParsedBody();

        $login = $data['Login'] ?? '';
        $mdp = $data['Mdp'] ?? '';

        $user = $this->userModel->authenticate($login, $mdp);

        if ($user) {
            $_SESSION['login'] = $user['login'];
            $_SESSION['Mdp'] = $mdp;
            $_SESSION['role'] = $user['role'];

            return $res->withHeader('Location', '/')->withStatus(302);
        }

        return $res->withHeader('Location', '/login?error=1')->withStatus(302);
    }

    /**
     * Déconnexion
     */
    public function logout(Request $req, Response $res)
    {
        session_destroy();
        return $res->withHeader('Location', '/')->withStatus(302);
    }
}
