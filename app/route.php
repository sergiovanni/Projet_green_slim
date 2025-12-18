<?php

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controllers\ArticleController;
use App\Controllers\AuthController;
use App\Controllers\CartController;
use App\Controllers\PaymentController;
use App\Controllers\AdminController;

// ============= CATALOGUE =============
$articleCtrl = new ArticleController(db());

$app->get('/', function (Request $req, Response $res) use ($articleCtrl) {
    return $articleCtrl->home($req, $res);
});

// ============= AUTHENTIFICATION =============
$authCtrl = new AuthController(db());

$app->get('/login', function (Request $req, Response $res) use ($authCtrl) {
    return $authCtrl->showLogin($req, $res);
});

$app->post('/login', function (Request $req, Response $res) use ($authCtrl) {
    return $authCtrl->handleLogin($req, $res);
});

$app->get('/logout', function (Request $req, Response $res) use ($authCtrl) {
    return $authCtrl->logout($req, $res);
});

// ============= PANIER =============
$cartCtrl = new CartController(db());

$app->get('/panier', function (Request $req, Response $res) use ($cartCtrl) {
    return $cartCtrl->show($req, $res);
});

$app->post('/', function (Request $req, Response $res) use ($cartCtrl) {
    return $cartCtrl->add($req, $res);
});

$app->post('/panier', function (Request $req, Response $res) use ($cartCtrl) {
    return $cartCtrl->remove($req, $res);
});

// ============= PAIEMENT =============
$paymentCtrl = new PaymentController(db());

$app->get('/paiement', function (Request $req, Response $res) use ($paymentCtrl) {
    return $paymentCtrl->show($req, $res);
});

$app->post('/paiement', function (Request $req, Response $res) use ($paymentCtrl) {
    return $paymentCtrl->process($req, $res);
});

$app->get('/paiement-success', function (Request $req, Response $res) use ($paymentCtrl) {
    return $paymentCtrl->success($req, $res);
});

// ============= ADMIN - GESTION DES ARTICLES =============
$adminCtrl = new AdminController(db());

$app->get('/admin/articles', function (Request $req, Response $res) use ($adminCtrl) {
    return $adminCtrl->editArticles($req, $res);
});

$app->get('/admin/ajouter', function (Request $req, Response $res) use ($adminCtrl) {
    return $adminCtrl->showAdd($req, $res);
});

$app->post('/admin/ajouter', function (Request $req, Response $res) use ($adminCtrl) {
    return $adminCtrl->handleAdd($req, $res);
});

$app->get('/admin/modifier/{id}', function (Request $req, Response $res, $args) use ($adminCtrl) {
    return $adminCtrl->showEdit($req, $res, $args);
});

$app->post('/admin/modifier/{id}', function (Request $req, Response $res, $args) use ($adminCtrl) {
    return $adminCtrl->handleEdit($req, $res, $args);
});

$app->get('/admin/supprimer/{id}', function (Request $req, Response $res, $args) use ($adminCtrl) {
    return $adminCtrl->delete($req, $res, $args);
});
