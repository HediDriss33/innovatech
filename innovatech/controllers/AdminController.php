<?php
require_once 'models/PostManager.php';

class AdminController {
    public function dashboard() {
        
        if ($_SESSION['role'] !== 'admin') {
            die("Accès refusé");
        }

        $manager = new PostManager();
        $posts = $manager->getAllPosts();
        $reports = $manager->getAllReports();

        require 'views/back/dashboard.php';
    }

    public function deletePost($id) {
        if ($_SESSION['role'] === 'admin') {
            $manager = new PostManager();
            $manager->deletePost($id);
            header('Location: index.php?action=admin');
            exit;
        }
    }

    
    public function resolveReport($reportId) {
        if ($_SESSION['role'] !== 'admin') {
            die("Accès refusé");
        }
        
        $manager = new PostManager();
        $manager->deleteReport($reportId);
        
        header('Location: index.php?action=admin');
        exit;
    }
}
?>