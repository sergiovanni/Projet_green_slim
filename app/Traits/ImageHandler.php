<?php

namespace App\Traits;

/**
 * Trait pour la gestion des images
 * 
 * Fournit des méthodes utilitaires pour l'upload et le traitement des images
 */
trait ImageHandler
{
    /**
     * Crée une miniature JPEG depuis une image
     * 
     * @param string $sourcePath Chemin complet du fichier source
     * @param string $destPath Chemin complet du fichier destination
     * @param int $quality Qualité JPEG (1-100)
     * @return bool
     */
    public function createThumbnail($sourcePath, $destPath, $quality = 80)
    {
        if (!file_exists($sourcePath)) {
            return false;
        }

        $fileType = strtolower(pathinfo($sourcePath, PATHINFO_EXTENSION));

        try {
            switch ($fileType) {
                case 'jpg':
                case 'jpeg':
                    $image = imagecreatefromjpeg($sourcePath);
                    break;
                case 'png':
                    $image = imagecreatefrompng($sourcePath);
                    break;
                case 'gif':
                    $image = imagecreatefromgif($sourcePath);
                    break;
                case 'webp':
                    $image = imagecreatefromwebp($sourcePath);
                    break;
                default:
                    return false;
            }

            if ($image === false) {
                return false;
            }

            $result = imagejpeg($image, $destPath, $quality);
            imagedestroy($image);

            return $result;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Valide le type d'image
     * 
     * @param string $filename Nom du fichier
     * @param array $allowedTypes Types autorisés (défaut: jpg, png, gif, webp)
     * @return bool
     */
    public function isValidImageType($filename, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'])
    {
        $fileType = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        return in_array($fileType, $allowedTypes);
    }

    /**
     * Génère un nom de fichier unique pour une image
     * 
     * @param string $originalFilename Nom original du fichier
     * @return string
     */
    public function generateUniqueImageName($originalFilename)
    {
        $extension = pathinfo($originalFilename, PATHINFO_EXTENSION);
        $filename = pathinfo($originalFilename, PATHINFO_FILENAME);
        
        return $filename . '_' . uniqid() . '.' . $extension;
    }
}
