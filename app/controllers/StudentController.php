<?php
require_once __DIR__ . '/../models/StudentModel.php';

class StudentController {
    private $model;

    public function __construct() {
        $this->model = new StudentModel();
    }

    // Hiển thị trang chính
    public function index() {
        require_once __DIR__ . '/../views/layout.php';
    }

    // API Ajax trả JSON
    public function api() {
        header('Content-Type: application/json; charset=utf-8');
        $action = $_GET['action'] ?? '';

        try {

            /* ================= LIST ================= */
            if ($action === 'list') {
                $q = trim($_GET['q'] ?? '');
                $data = $q !== '' ? $this->model->search($q) : $this->model->all();

                echo json_encode([
                    'success' => true,
                    'data' => $data
                ]);
                return;
            }

            /* ================= CREATE ================= */
            if ($action === 'create') {

                $errors = [];

                $code = trim($_POST['code'] ?? '');
                $full_name = trim($_POST['full_name'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $dob = !empty($_POST['dob']) ? $_POST['dob'] : null;

                if ($code === '') {
                    $errors['code'] = 'Mã sinh viên không được để trống';
                }

                if ($full_name === '') {
                    $errors['full_name'] = 'Họ tên không được để trống';
                }

                if ($email === '') {
                    $errors['email'] = 'Email không được để trống';
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors['email'] = 'Email không đúng định dạng';
                }

                if (!empty($errors)) {
                    echo json_encode([
                        'success' => false,
                        'errors' => $errors
                    ]);
                    return;
                }

                $this->model->create([
                    'code' => $code,
                    'full_name' => $full_name,
                    'email' => $email,
                    'dob' => $dob
                ]);

                echo json_encode([
                    'success' => true,
                    'message' => 'Thêm sinh viên thành công'
                ]);
                return;
            }

            /* ================= UPDATE ================= */
            if ($action === 'update') {

                $id = (int)($_POST['id'] ?? 0);
                if ($id <= 0) {
                    throw new Exception('ID không hợp lệ');
                }

                $errors = [];

                $code = trim($_POST['code'] ?? '');
                $full_name = trim($_POST['full_name'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $dob = !empty($_POST['dob']) ? $_POST['dob'] : null;

                if ($code === '') {
                    $errors['code'] = 'Mã sinh viên không được để trống';
                }

                if ($full_name === '') {
                    $errors['full_name'] = 'Họ tên không được để trống';
                }

                if ($email === '') {
                    $errors['email'] = 'Email không được để trống';
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors['email'] = 'Email không đúng định dạng';
                }

                if (!empty($errors)) {
                    echo json_encode([
                        'success' => false,
                        'errors' => $errors
                    ]);
                    return;
                }

                // UPDATE ĐÚNG BẢN GHI (KHÔNG PHẢI CREATE)
                $this->model->update($id, [
                    'code' => $code,
                    'full_name' => $full_name,
                    'email' => $email,
                    'dob' => $dob
                ]);

                echo json_encode([
                    'success' => true,
                    'message' => 'Cập nhật thành công'
                ]);
                return;
            }

            /* ================= DELETE ================= */
            if ($action === 'delete') {

                $id = (int)($_POST['id'] ?? 0);
                if ($id <= 0) {
                    throw new Exception('ID không hợp lệ');
                }

                $this->model->delete($id);

                echo json_encode([
                    'success' => true,
                    'message' => 'Xóa thành công'
                ]);
                return;
            }

            throw new Exception('Action không tồn tại');

        } catch (PDOException $e) {

            // BẮT LỖI UNIQUE (CODE / EMAIL)
            if ($e->getCode() == 23000) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Mã sinh viên hoặc Email đã tồn tại'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => $e->getMessage()
                ]);
            }

        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}
