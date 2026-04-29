<?php
/**
 * AuthHelper - Centralisation de la sécurité
 * Organise la vérification des rôles de manière professionnelle
 */
class AuthHelper {
    
    /**
     * Initialise la session si nécessaire
     */
    public static function init() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Vérifie si l'utilisateur est connecté
     */
    public static function isLoggedIn() {
        self::init();
        return isset($_SESSION['user_id']);
    }

    /**
     * Vérifie si l'utilisateur est admin, sinon bloque l'accès
     */
    public static function requireAdmin() {
        self::init();
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header('Location: login.php');
            exit();
        }
    }

    /**
     * Vérifie si l'utilisateur est connecté (admin ou etudiant)
     */
    public static function requireLogin() {
        self::init();
        if (!isset($_SESSION['user_id'])) {
            header('Location: login.php');
            exit();
        }
    }

    /**
     * Vérifie si l'utilisateur est un étudiant
     */
    public static function isStudent() {
        self::init();
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'etudiant';
    }

    /**
     * Vérifie si l'utilisateur est un admin
     */
    public static function isAdmin() {
        self::init();
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }
}
