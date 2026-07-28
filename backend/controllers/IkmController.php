<?php
namespace backend\controllers;

class IkmController {
    private $pdo;

    public function __construct() {
        $host = getenv('DB_HOST') ?: 'ildis_db';
        $db   = getenv('DB_NAME') ?: 'ildis_db';
        $user = getenv('DB_USER') ?: 'ildis_user';
        $pass = getenv('DB_PASSWORD') ?: 'SecretPassword123!';

        try {
            $this->pdo = new \PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass, [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC
            ]);
        } catch (\PDOException $e) {
            die("Koneksi DB Gagal: " . $e->getMessage());
        }

        $this->handlePostActions();
    }

    private function handlePostActions() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_type'])) {
            $action = $_POST['action_type'];

            if ($action === 'create') {
                $pertanyaan = trim($_POST['pertanyaan']);
                $urutan_input = (int)$_POST['urutan'];
                $aktif = $_POST['aktif'];

                $stmtCek = $this->pdo->prepare("SELECT id FROM survey_pertanyaan WHERE urutan = ?");
                $stmtCek->execute([$urutan_input]);
                if ($stmtCek->rowCount() > 0) {
                    header("Location: index.php?r=ikm/index&sub=pertanyaan&status=error_duplicate");
                    exit();
                }

                $stmt = $this->pdo->prepare("INSERT INTO survey_pertanyaan (pertanyaan, urutan, aktif) VALUES (?, ?, ?)");
                $stmt->execute([$pertanyaan, $urutan_input, $aktif]);
                header("Location: index.php?r=ikm/index&sub=pertanyaan&status=success_add");
                exit();
            }

            if ($action === 'update') {
                $id = (int)$_POST['id'];
                $pertanyaan = trim($_POST['pertanyaan']);
                $urutan_input = (int)$_POST['urutan'];
                $aktif = $_POST['aktif'];

                $stmtCek = $this->pdo->prepare("SELECT id FROM survey_pertanyaan WHERE urutan = ? AND id != ?");
                $stmtCek->execute([$urutan_input, $id]);
                if ($stmtCek->rowCount() > 0) {
                    header("Location: index.php?r=ikm/index&sub=pertanyaan&status=error_duplicate");
                    exit();
                }

                $stmt = $this->pdo->prepare("UPDATE survey_pertanyaan SET pertanyaan = ?, urutan = ?, aktif = ? WHERE id = ?");
                $stmt->execute([$pertanyaan, $urutan_input, $aktif, $id]);
                header("Location: index.php?r=ikm/index&sub=pertanyaan&status=success_edit");
                exit();
            }

            if ($action === 'toggle_status') {
                $id = (int)$_POST['id'];
                $new_status = ($_POST['current_status'] === '1') ? '0' : '1';
                $stmt = $this->pdo->prepare("UPDATE survey_pertanyaan SET aktif = ? WHERE id = ?");
                $stmt->execute([$new_status, $id]);
                header("Location: index.php?r=ikm/index&sub=pertanyaan&status=success_toggle");
                exit();
            }

            if ($action === 'delete') {
                $stmt = $this->pdo->prepare("DELETE FROM survey_pertanyaan WHERE id = ?");
                $stmt->execute([(int)$_POST['id']]);
                header("Location: index.php?r=ikm/index&sub=pertanyaan&status=success_delete");
                exit();
            }
        }
    }

    public function actionIndex() {
        $pdo = $this->pdo;
        $title = "Kelola Survei IKM";
        $page  = $_GET['page'] ?? 'dashboard';
        $sub   = $_GET['sub'] ?? 'pertanyaan';

        include __DIR__ . '/../views/layouts/main.php';
    }
}