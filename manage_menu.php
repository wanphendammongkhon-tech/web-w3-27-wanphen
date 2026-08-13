<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The piazz company</title>
    <style>
        body {
            font-family: 'Kanit', sans-serif !important;
            background-color: #fdf6f0;
            color: #5c4b43;
            padding: 30px 15px;
        }
        
        /* ปุ่มเพิ่มเมนู */
        .btn-add {
            display: inline-block;
            background-color: #ffb6c1;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 20px;
            box-shadow: 0 4px 10px rgba(255, 182, 193, 0.3);
            transition: background-color 0.2s ease;
        }
        .btn-add:hover {
            background-color: #ff9aab;
        }

        /* คอนเทนเนอร์สำหรับจัดปุ่มให้อยู่ตรงกลาง/หรือชิดขวาตามต้องการ */
        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(255, 182, 193, 0.2);
            border: none !important;
        }

        th {
            background-color: #ffb6c1;
            color: white;
            padding: 18px 16px;
            font-size: 16px;
            font-weight: 500;
            letter-spacing: 0.5px;
            border: none !important;
        }

        td {
            padding: 16px;
            text-align: center;
            font-size: 15px;
            font-weight: 300;
            border: none !important;
        }

        tbody tr {
            border-bottom: 1px solid #f9eaeb; 
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:nth-child(even) {
            background-color: #fffafb;
        }

        tbody tr:hover {
            background-color: #ffeef2;
            transition: background-color 0.2s ease;
        }

        td img {
            width: 80px !important;
            height: 80px;
            object-fit: contain;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            background-color: #ffffff;
            padding: 4px;
        }

        /* ปุ่มจัดการ (แก้ไข/ลบ) */
        .action-btns a {
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            margin: 0 4px;
            display: inline-block;
            transition: all 0.2s ease;
        }
        .btn-edit {
            background-color: #aed9e0; /* สีฟ้าพาสเทล */
            color: #4a686d;
        }
        .btn-edit:hover {
            background-color: #90c8d1;
        }
        .btn-delete {
            background-color: #ffb6b9; /* สีแดงพาสเทล */
            color: #7a4346;
        }
        .btn-delete:hover {
            background-color: #fca3a7;
        }
    </style>
</head>
<body>

    <?php
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);

        include "action/connect.php";

        $sql = "SELECT * FROM menus";
        $result = mysqli_query($con, $sql);
        ?>

    <a href="add_menu.php">เพิ่มเมนู</a>

        <table border=1>
            <thead>
                <th>รหัสเมนู</th>
                <th>ชื่อเมนู</th>
                <th>ราคา</th>
                <th>ภาพ</th>
                <th>ประเภท</th>
                <th>จัดการ</th>
        </thead>

        <?php
        foreach($result as $menu){
        ?>
            <tr>
            <td><?= $menu["menu_id"] ?></td>
            <td><?= $menu["menu_name"] ?></td>
            <td><?= $menu["menu_price"] ?></td>
            <td>
        <img
        src="<?= $menu["menu_image"] ?>"
        alt=""
        style="width:200px"
        >
        </td>
        <td><?= $menu["type_id"] ?></td>

        <td>
        <!-- แก้ไข -->

        <a href="edit_menu.php?id=<?=$menu["menu_id"]?>">แก้ไข</a>

        <!-- ลบ -->

        <a href="action/delete_menu.php?id=<?=$menu["menu_id"]?>">ลบ</a>

        </td>

        </tr>
        <?php
        }
        ?>

        </table>

</body>
</html>