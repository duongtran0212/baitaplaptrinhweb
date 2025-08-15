<!DOCTYPE html>
<html>

<head>
    <title>Phép tính</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>PHÉP TÍNH TRÊN HAI SỐ</h2>
        <form action="calculate.php" method="post">
            <table>
                <tr>
                    <td>Chọn phép tính:</td>
                    <td>
                        <input type="radio" name="pheptinh" value="cong" checked> Cộng
                        <input type="radio" name="pheptinh" value="tru"> Trừ
                        <input type="radio" name="pheptinh" value="nhan"> Nhân
                        <input type="radio" name="pheptinh" value="chia"> Chia
                        <input type="radio" name="pheptinh" value="nguyento"> Nguyên tố
                        <input type="radio" name="pheptinh" value="chanle"> Chẵn/Lẻ
                    </td>
                </tr>
                <tr>
                    <td>Số thứ nhất:</td>
                    <td><input type="text" name="so1" required></td>
                </tr>
                <tr>
                    <td>Số thứ hai:</td>
                    <td><input type="text" name="so2"></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" value="Tính"></td>
                </tr>
            </table>
        </form>
    </div>
</body>

</html>