<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The piazz compa</title>
    <style>
        body {
            font-family: 'Kanit', sans-serif !important;
            background-color: #fdf6f0;
            color: #5c4b43;
            padding: 40px 15px;
            margin: 0;
            display: flex;
            justify-content: center;
        }

        .form-container {
            background-color: #ffffff;
            width: 100%;
            max-width: 500px;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(255, 182, 193, 0.3);
        }

        .form-container h2 {
            text-align: center;
            color: #ffb6c1;
            font-weight: 500;
            margin-top: 0;
            margin-bottom: 30px;
            font-size: 24px;
        }

        label {
            display: block;
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 8px;
            color: #7a6358;
        }

        input[type="text"], select {
            width: 100%;
            padding: 14px;
            margin-bottom: 20px;
            border: 1px solid #ffb6c1;
            border-radius: 8px;
            box-sizing: border-box;
            font-family: 'Kanit', sans-serif;
            font-size: 15px;
            background-color: #fffafb;
            color: #5c4b43;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus, select:focus {
            outline: none;
            background-color: #ffffff;
            border-color: #ff9aab;
            box-shadow: 0 0 8px rgba(255, 182, 193, 0.4);
        }

        input[readonly] {
            background-color: #f2e9e4;
            color: #9c8981;
            border-color: #e5d8d3;
            cursor: not-allowed;
        }

        button {
            width: 100%;
            background-color: #ffb6c1;
            color: white;
            padding: 14px;
            font-size: 16px;
            font-weight: 500;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-family: 'Kanit', sans-serif;
            transition: background-color 0.2s ease, transform 0.1s ease;
            margin-top: 10px;
        }

        button:hover {
            background-color: #ff9aab;
        }

        button:active {
            transform: scale(0.98);
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #ffb6c1;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.2s ease;
        }
    </style>
</head>
<body>
    <div class="top-menu-bar">
        <a href="index.php">index.php</a>
        <a href="add_menu.php">add_menu.php</a>
        <a href="edit_menu.php">edit_menu.php</a>
        <a href="manage_menu.php">manage_menu.php</a>
        <a href="menu_type.php">menu_type.php</a>
    </div><a href="add_menu.php"> add_menu.php </a> 

    <?php

    $id = $_GET['id'];

    include "action/connect.php";

    $sql = "SELECT * FROM menus WHERE menu_id = '$id' ";

    $result = mysqli_query($con, $sql);

    $menu = mysqli_fetch_assoc($result);

    //var_dump($menu);
    ?>

        <form action="action/insert_menu.php" method="post"> <br>

        <label for="">รหัสเมนู</label>
        <input type="text" name="menu_id" value="<?= $menu['menu_id'] ?>" ><br>

        <label for="">ชื่อเมนู</label>
        <input type="text" name="menu_name" value="<?= $menu['menu_name'] ?>"> <br>

        <label for="">ราคา</label>
        <input type="text" name="menu_price" value="<?= $menu['menu_price'] ?>"> <br>

        <label for="">รูปภาพ</label>
        <input type="text" name="menu_image" value="<?= $menu['menu_image'] ?>"> <br>

            <?php




            include "action/connect.php";

            $sql = "SELECT * FROM menu_types";

            $result = mysqli_query($con, $sql);

            ?>
        <label for="">ประเถทเมนู</label>
        <select name="type_id">
            <?php
            foreach($result as $type){
            ?>
                <option
            value="<?= $type["type_id"] ?>"
            <?= $type["type_id"] == $menu["type_id"] ? "selected" : ''?>><?= $type["type_name"] ?></option>
                <?php
                }
        ?>
        </select>

<br>

<button>บันทึก</button>


</form>

</body>
</html>