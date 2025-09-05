<?php
// edit.php - หน้าแก้ไขข้อมูลพนักงาน
require_once 'config.php';

$errors = [];
$id = (int)($_GET['id'] ?? 0);

if (!$id) {
    header('Location: index.php');
    exit;
}

// ดึงข้อมูลพนักงาน
$stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->execute([$id]);
$employee = $stmt->fetch();

if (!$employee) {
    header('Location: index.php');
    exit;
}

if ($_POST) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $salary = $_POST['salary'] ?? '';

    // ตรวจสอบข้อมูล
    if (empty($name)) {
        $errors[] = 'กรุณากรอกชื่อ-นามสกุล';
    }

    if (empty($email)) {
        $errors[] = 'กรุณากรอกอีเมล';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'รูปแบบอีเมลไม่ถูกต้อง';
    }

    if (empty($position)) {
        $errors[] = 'กรุณากรอกตำแหน่ง';
    }

    if (empty($salary) || !is_numeric($salary) || $salary < 0) {
        $errors[] = 'กรุณากรอกเงินเดือนที่ถูกต้อง';
    }

    // ตรวจสอบอีเมลซ้ำ (ยกเว้นตัวเอง)
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM employees WHERE email = ? AND id != ?");
        $stmt->execute([$email, $id]);
        if ($stmt->fetch()) {
            $errors[] = 'อีเมลนี้มีในระบบแล้ว';
        }
    }

    // อัพเดตข้อมูล
    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE employees SET name = ?, email = ?, position = ?, salary = ? WHERE id = ?");
        if ($stmt->execute([$name, $email, $position, $salary, $id])) {
            header('Location: index.php?msg=updated');
            exit;
        } else {
            $errors[] = 'เกิดข้อผิดพลาดในการอัพเดตข้อมูล';
        }
    }
} else {
    // ใช้ข้อมูลเดิมในฟอร์ม
    $_POST = $employee;
}
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลพนักงาน</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #2196F3 0%, #21CBF3 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2em;
            margin-bottom: 10px;
        }

        .content {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        input[type="text"],
        input[type="email"],
        input[type="number"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: #2196F3;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin: 5px;
            text-decoration: none;
            border-radius: 5px;
            cursor: pointer;
            border: none;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-primary {
            background-color: #2196F3;
            color: white;
        }

        .btn-primary:hover {
            background-color: #1976D2;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #545b62;
        }

        .alert-error {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .alert-error ul {
            margin: 0;
            padding-left: 20px;
        }

        .form-actions {
            margin-top: 30px;
            text-align: center;
        }

        .required {
            color: red;
        }

        .employee-info {
            background-color: #e3f2fd;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #2196F3;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>แก้ไขข้อมูลพนักงาน</h1>
            <p>รหัส: <?= htmlspecialchars($employee['id']) ?></p>
        </div>

        <div class="content">
            <div class="employee-info">
                <strong>ข้อมูลปัจจุบัน:</strong> <?= htmlspecialchars($employee['name']) ?> - <?= htmlspecialchars($employee['position']) ?>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="alert-error">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="name">ชื่อ-นามสกุล <span class="required">*</span></label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">อีเมล <span class="required">*</span></label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="position">ตำแหน่ง <span class="required">*</span></label>
                    <input type="text" id="position" name="position" value="<?= htmlspecialchars($_POST['position'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="salary">เงินเดือน (บาท) <span class="required">*</span></label>
                    <input type="number" id="salary" name="salary" min="0" step="0.01" value="<?= htmlspecialchars($_POST['salary'] ?? '') ?>" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">อัพเดตข้อมูล</button>
                    <a href="index.php" class="btn btn-secondary">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>