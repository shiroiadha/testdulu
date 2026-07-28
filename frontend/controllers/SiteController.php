<?php
namespace frontend\controllers;

class SiteController {
    public function actionIndex() {
        $title = "Beranda - JDIH Komnas HAM";
        $actionId = 'index'; // <-- Definisi actionId untuk navbar
        include __DIR__ . '/../views/layouts/main.php';
    }

    public function actionSurvey() {
        $actionId = 'survey'; // <-- Definisi actionId untuk navbar
        
        $host = getenv('DB_HOST') ?: 'ildis_db';
        $db   = getenv('DB_NAME') ?: 'ildis_db';
        $user = getenv('DB_USER') ?: 'ildis_user';
        $pass = getenv('DB_PASSWORD') ?: 'SecretPassword123!';

        try {
            $pdo = new \PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass, [\PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC]);
            $pertanyaanAktif = $pdo->query("SELECT * FROM survey_pertanyaan WHERE aktif = '1' ORDER BY urutan ASC")->fetchAll();
        } catch (\PDOException $e) {
            $pertanyaanAktif = [];
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Jawaban'])) {
            header('Content-Type: application/json');
            try {
                $pdo->beginTransaction();
                $nama = !empty($_POST['nama']) ? trim($_POST['nama']) : 'Anonim';
                $komentar = !empty($_POST['komentar']) ? trim($_POST['komentar']) : NULL;

                $stmt = $pdo->prepare("INSERT INTO survey (nama, komentar) VALUES (?, ?)");
                $stmt->execute([$nama, $komentar]);
                $id_survey = $pdo->lastInsertId();

                $stmtJawaban = $pdo->prepare("INSERT INTO survey_jawaban (id_survey, id_pertanyaan, nilai) VALUES (?, ?, ?)");
                foreach ($_POST['Jawaban'] as $id_pertanyaan => $nilai) {
                    $stmtJawaban->execute([$id_survey, $id_pertanyaan, (int)$nilai]);
                }
                $pdo->commit();
                echo json_encode(['status' => 'success', 'message' => 'Survei berhasil disimpan']);
                exit();
            } catch (\Exception $e) {
                $pdo->rollBack();
                http_response_code(500);
                echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
                exit();
            }
        }

        $title = "IKM - JDIH Komnas HAM";
        include __DIR__ . '/../views/layouts/main.php';
    }
}