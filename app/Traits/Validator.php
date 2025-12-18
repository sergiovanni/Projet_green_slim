<?php

namespace App\Traits;

/**
 * Trait pour la validation des données
 * 
 * Fournit des méthodes de validation courantes
 */
trait Validator
{
    /**
     * Valide un numéro de carte (16 chiffres)
     * 
     * @param string $cardNumber
     * @return bool
     */
    public function validateCardNumber($cardNumber)
    {
        $cardNumber = str_replace(' ', '', $cardNumber);
        return strlen($cardNumber) === 16 && ctype_digit($cardNumber);
    }

    /**
     * Valide une date d'expiration
     * 
     * @param string $expDate Date au format YYYY-MM-DD
     * @param int $monthsBefore Nombre minimum de mois (défaut: 3)
     * @return bool
     */
    public function validateExpirationDate($expDate, $monthsBefore = 3)
    {
        try {
            $expTime = strtotime($expDate);
            $now = strtotime(date('Y-m-d'));
            $diff = $expTime - $now;
            
            // Convertir en secondes (90 jours = 90 * 24 * 60 * 60 = 7776000)
            $secondsRequired = $monthsBefore * 30 * 24 * 60 * 60;
            
            return $diff >= $secondsRequired;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Valide un cryptogramme (3 chiffres)
     * 
     * @param string $crypto
     * @return bool
     */
    public function validateCryptogram($crypto)
    {
        $crypto = str_replace(' ', '', $crypto);
        return strlen($crypto) === 3 && ctype_digit($crypto);
    }

    /**
     * Valide un email
     * 
     * @param string $email
     * @return bool
     */
    public function validateEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Valide une chaîne vide
     * 
     * @param string $value
     * @return bool
     */
    public function isNotEmpty($value)
    {
        return !empty(trim($value));
    }

    /**
     * Valide une quantité positive
     * 
     * @param int $quantity
     * @return bool
     */
    public function isValidQuantity($quantity)
    {
        return is_numeric($quantity) && $quantity > 0;
    }

    /**
     * Valide un prix positif
     * 
     * @param float $price
     * @return bool
     */
    public function isValidPrice($price)
    {
        return is_numeric($price) && $price > 0;
    }
}
