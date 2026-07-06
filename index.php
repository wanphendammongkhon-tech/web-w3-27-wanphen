<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
                font-family: 'Kanit', sans-serif !important;
                background-color: #fdf6f0;
                color: #5c4b43;
                padding: 30px 15px;
            }
            table {
                font-family: 'Kanit', sans-serif !important;
                border-collapse: collapse;
                width: 100%;
                max-width: 800px;
                margin: 20px auto;
                background-color: #ffffff;
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 8px 20px rgba(255, 182, 193, 0.2);
                border: none !important;
            }
            th {
                background-color: #ffb6c1;
                color: white;
                padding: 14px 16px;
                font-size: 15px;
                font-weight: 500;
                letter-spacing: 0.5px;
                border: none !important;
            }
            td {
                padding: 14px 16px;
                text-align: center;
                border-bottom: 1px solid #f9eaeb;
                font-size: 14px;
                font-weight: 300;
                border-left: none !important;
                border-right: none !important;
                border-top: none !important;
            }
            tbody tr:nth-child(even) {
                background-color: #fffafb;
            }
            tbody tr:hover {
                background-color: #ffeef2;
                transition: background-color 0.2s ease;
            }
            table img {
                width: 90px !important;
                height: 90px;
                object-fit: cover;
                border-radius: 12px;
                box-shadow: 0 4px 8px rgba(0,0,0,0.05);
                border: 2px solid #ffffff;
            }
    </style>
</head>
<body>
    
    <?php
        //แสดง error
        // Report all PHP errors
        error_reporting(E_ALL);

        // Force errors to be displayed on the screen
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);

        include "action/connect.php";

        //      ดึง ทั้งหมด จาก ตาราง menus
        $sql = "SELECT * FROM menus";
        //                   ที่อยู่ฐาน, คิวรี่
        $resul = mysqli_query($con, $sql);
        // ทดสอบ
        // var_dump($resul);
    ?>

    <table border=1>
        <thead>
            <th>รหัสเมนู</th>
            <th>ชื่อเมนู</th>
            <th>ราคา</th>
            <th>ภาพ</th>
            <th>ประเภท</th>
        </thead>

        <?php
            foreach($resul as $menu){
                ?>
                <tr>
                    <td><?= $menu["menu_id"] ?></td>
                    <td><?= $menu["menu_name"] ?></td>
                    <td><?= $menu["menu_price"] ?></td>
                    <td>
                        <img src="<?= $menu["menu_image"] ?>" 
                        alt=""
                        style="width: 150px;"
                        >
                    </td>
                    <td><?= $menu["type_id"] ?></td>
                </tr>
                <?php
            }
        ?>

    </table>


</body>
</html>