<!DOCTYPE html>
<html >
<head>
    <title>بازی گل یا پوچ </title>
    <meta charset="utf-8">
    <style>
        table{
            margin: 25px auto;
            width: 500px;
            text-align: center;
        }
    </style>
</head>
<body>
<?php
$arr = array('right','left');
shuffle($arr);
if(isset($_GET['right'])){
    if($arr[0]=='right'){ ?>
        <table>
                <tr><td colspan="2"><h4>آفرین درست حدس زدید</h4></td></tr>
                <tr>
                    <td><img src="open1.png" width="150" height="150"></td>
                    <td><img src="right.png" width="150" height="150"></td>
                </tr>
        </table>
 <?php   } else{ ?>
        <table>
            <tr><td colspan="2"><h4>متاسفانه اشتباه حدس زدید</h4></td></tr>
            <tr>
                <td><img src="left.png" width="150" height="150"></td>
                <td><img src="open2.png" width="150" height="150"></td>
            </tr>
        </table>
    <?php }
}
if(isset($_GET['left'])){
    if($arr[0]=='right'){ ?>
    <table>
        <tr><td colspan="2"><h4>آفرین درست حدس زدید</h4></td></tr>
        <tr>
            <td><img src="left.png" width="150" height="150"></td>
            <td><img src="open2.png" width="150" height="150"></td>
        </tr>
    </table>
<?php   } else{ ?>
<table>
    <tr><td colspan="2"><h4>متاسفانه اشتباه حدس زدید</h4></td></tr>
    <tr>
        <td><img src="open1.png" width="150" height="150"></td>
        <td><img src="right.png" width="150" height="150"></td>
    </tr>
</table>
<?php }
}?>
<p align="center"><a href="index.php">بازی مجدد</a></p>
</body>
</html>
