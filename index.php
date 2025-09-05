<?php
// index.php - หน้าหลักแสดงรายการพนักงาน
require_once 'config.php';

// ลบข้อมูล
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: index.php?msg=deleted');
    exit;
}

// ดึงข้อมูลพนักงานทั้งหมด
$stmt = $pdo->query("SELECT * FROM employees ORDER BY created_at DESC");
$employees = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจัดการข้อมูลพนักงาน</title>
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
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .content {
            padding: 30px;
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
            background-color: #4CAF50;
            color: white;
        }

        .btn-primary:hover {
            background-color: #45a049;
        }

        .btn-edit {
            background-color: #2196F3;
            color: white;
        }

        .btn-edit:hover {
            background-color: #1976D2;
        }

        .btn-delete {
            background-color: #f44336;
            color: white;
        }

        .btn-delete:hover {
            background-color: #d32f2f;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f8f9fa;
            font-weight: bold;
            color: #333;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }

        .no-data {
            text-align: center;
            color: #666;
            padding: 40px;
            font-size: 18px;
        }

        .salary {
            font-weight: bold;
            color: #4CAF50;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>ระบบจัดการข้อมูลพนักงาน</h1>
            <p>CRUD System - PHP & MySQL</p>
        </div>

        <div class="content">
            <?php if (isset($_GET['msg'])): ?>
                <?php if ($_GET['msg'] == 'added'): ?>
                    <div class="alert alert-success">เพิ่มข้อมูลพนักงานเรียบร้อยแล้ว!</div>
                <?php elseif ($_GET['msg'] == 'updated'): ?>
                    <div class="alert alert-success">อัพเดตข้อมูลพนักงานเรียบร้อยแล้ว!</div>
                <?php elseif ($_GET['msg'] == 'deleted'): ?>
                    <div class="alert alert-success">ลบข้อมูลพนักงานเรียบร้อยแล้ว!</div>
                <?php endif; ?>
            <?php endif; ?>

            <a href="add.php" class="btn btn-primary">+ เพิ่มพนักงานใหม่</a>

            <?php if (count($employees) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>รหัส</th>
                            <th>ชื่อ-นามสกุล</th>
                            <th>อีเมล</th>
                            <th>ตำแหน่ง</th>
                            <th>เงินเดือน</th>
                            <th>วันที่สร้าง</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($employees as $employee): ?>
                            <tr>
                                <td><?= htmlspecialchars($employee['id']) ?></td>
                                <td><?= htmlspecialchars($employee['name']) ?></td>
                                <td><?= htmlspecialchars($employee['email']) ?></td>
                                <td><?= htmlspecialchars($employee['position']) ?></td>
                                <td class="salary">฿<?= number_format($employee['salary'], 2) ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($employee['created_at'])) ?></td>
                                <td>
                                    <a href="edit.php?id=<?= $employee['id'] ?>" class="btn btn-edit">แก้ไข</a>
                                    <a href="index.php?delete=<?= $employee['id'] ?>"
                                        class="btn btn-delete"
                                        onclick="return confirm('คุณแน่ใจหรือไม่ที่จะลบข้อมูลนี้?')">ลบ</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-data">
                    <p>ไม่มีข้อมูลพนักงาน</p>
                    <p><a href="add.php" class="btn btn-primary">เพิ่มพนักงานคนแรก</a></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>