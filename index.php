<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The piazz company</title>
    <style>
        body {
            font-family: 'Kanit', sans-serif !important;
            background-color: #fdf6f0; /* สีพื้นหลังโทนครีม */
            color: #5c4b43;
            padding: 30px 15px;
        }
        
        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 900px; /* ปรับขนาดความกว้างตาราง */
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 16px; /* ขอบตารางโค้งมน */
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(255, 182, 193, 0.2);
            border: none !important;
        }

        th {
            background-color: #ffb6c1; /* สีชมพูที่หัวตาราง */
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
            border: none !important; /* เอาเส้นขอบแนวตั้งออก */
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
        .top-menu-bar {
            background-color: #ffb7c5;
            border-radius: 18px;
            padding: 16px 20px;
            display: flex;
            justify-content: space-around;
            align-items: center;
            max-width: 800px;
            margin: 0 auto 20px auto;
        }
        .top-menu-bar a {
            color: #4a154b;
            text-decoration: underline;
            font-weight: 500;
            font-size: 15px;
            transition: color 0.2s ease;
        }
        .top-menu-bar a:hover {
            color: #ffffff;
        }
        
    </style>
</head>
<body>
    <div class="top-menu-bar">
        <a href="add_menu.php">add_menu.php</a>
        <a href="edit_menu.php">edit_menu.php</a>
        <a href="manage_menu.php">manage_menu.php</a>
    </div> 
   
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