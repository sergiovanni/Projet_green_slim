<?php

namespace App\Controllers;

use App\Models\Article;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\UploadedFileInterface;

class AdminController
{
    private $articleModel;

    public function __construct($db)
    {
        $this->articleModel = new Article($db);
    }

    /**
     * Vérifie que l'utilisateur est admin
     */
    private function checkAdmin(Response $res)
    {
        if (!isset($_SESSION['login']) || $_SESSION['login'] !== 'root') {
            return $res->withStatus(403);
        }
        return null;
    }

    /**
     * Affiche la liste des articles pour édition
     */
    public function editArticles(Request $req, Response $res)
    {
        $error = $this->checkAdmin($res);
        if ($error) return $error;

        $articles = $this->articleModel->getAll();

        ob_start();
        extract(['articles' => $articles]);
        include __DIR__ . "/../views/admin/edit-articles.php";
        $res->getBody()->write(ob_get_clean());
        return $res;
    }

    /**
     * Affiche le formulaire d'ajout d'article
     */
    public function showAdd(Request $req, Response $res)
    {
        $error = $this->checkAdmin($res);
        if ($error) return $error;

        ob_start();
        include __DIR__ . "/../views/admin/add-article.php";
        $res->getBody()->write(ob_get_clean());
        return $res;
    }

    /**
     * Traite l'ajout d'article
     */
    public function handleAdd(Request $req, Response $res)
    {
        $error = $this->checkAdmin($res);
        if ($error) return $error;

        $data = $req->getParsedBody();
        $uploadedFiles = $req->getUploadedFiles();

        $titre = $data['titre'] ?? '';
        $description = $data['descriptioion'] ?? '';
        $prix = $data['prix'] ?? 0;
        $quantite = $data['quantitee'] ?? 0;

        // Gérer l'upload d'image
        $imageFilename = null;
        if (isset($uploadedFiles['image'])) {
            $imageFilename = $this->uploadImage($uploadedFiles['image']);
        }

        if ($imageFilename) {
            $this->articleModel->create($titre, $description, $prix, $imageFilename, $quantite);
            return $res->withHeader('Location', '/admin/articles')->withStatus(302);
        }

        return $res->withHeader('Location', '/admin/ajouter?error=1')->withStatus(302);
    }

    /**
     * Affiche le formulaire de modification d'article
     */
    public function showEdit(Request $req, Response $res, $args)
    {
        $error = $this->checkAdmin($res);
        if ($error) return $error;

        $article = $this->articleModel->getById($args['id']);
        if (!$article) {
            return $res->withStatus(404);
        }

        ob_start();
        extract(['article' => $article]);
        include __DIR__ . "/../views/admin/edit-article.php";
        $res->getBody()->write(ob_get_clean());
        return $res;
    }

    /**
     * Traite la modification d'article
     */
    public function handleEdit(Request $req, Response $res, $args)
    {
        $error = $this->checkAdmin($res);
        if ($error) return $error;

        $data = $req->getParsedBody();
        $uploadedFiles = $req->getUploadedFiles();
        $articleId = $args['id'];

        $titre = $data['titre'] ?? '';
        $description = $data['descriptioion'] ?? '';
        $prix = $data['prix'] ?? 0;
        $quantite = $data['Quantitee'] ?? 0;

        $article = $this->articleModel->getById($articleId);
        $imageFilename = null;

        if (isset($uploadedFiles['image']) && $uploadedFiles['image']->getSize() > 0) {
            $imageFilename = $this->uploadImage($uploadedFiles['image']);
        }

        $this->articleModel->update($articleId, $titre, $description, $prix, $quantite, $imageFilename);

        return $res->withHeader('Location', '/admin/articles')->withStatus(302);
    }

    /**
     * Supprime un article
     */
    public function delete(Request $req, Response $res, $args)
    {
        $error = $this->checkAdmin($res);
        if ($error) return $error;

        $articleId = $args['id'];
        $this->articleModel->delete($articleId);

        return $res->withHeader('Location', '/admin/articles')->withStatus(302);
    }

    /**
     * Upload une image
     */
    private function uploadImage(UploadedFileInterface $uploadedFile)
    {
        $filename = basename($uploadedFile->getClientFilename());
        $fileType = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($fileType, $allowedTypes)) {
            return null;
        }

        $targetDir = __DIR__ . '/../../public/images/';
        $targetFile = $targetDir . $filename;

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $uploadedFile->moveTo($targetFile);

        // Créer une miniature
        $this->createThumbnail($targetFile, $fileType);

        return $filename;
    }

    /**
     * Crée une miniature JPEG
     */
    private function createThumbnail($filePath, $fileType)
    {
        try {
            switch ($fileType) {
                case 'jpg':
                case 'jpeg':
                    $image = imagecreatefromjpeg($filePath);
                    break;
                case 'png':
                    $image = imagecreatefrompng($filePath);
                    break;
                case 'gif':
                    $image = imagecreatefromgif($filePath);
                    break;
                case 'webp':
                    $image = imagecreatefromwebp($filePath);
                    break;
                default:
                    return false;
            }

            if ($image) {
                $thumbPath = dirname($filePath) . '/M' . basename($filePath);
                imagejpeg($image, $thumbPath, 80);
                imagedestroy($image);
            }
        } catch (\Exception $e) {
            // Silencer les erreurs
        }
    }
}
