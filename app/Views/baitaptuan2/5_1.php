<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>5_1.php - Bài tập chia lấy nguyên và dư</title>
<style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    table { margin: 20px 0; }
    input[type="text"] { width: 200px; padding: 8px; }
    input[type="submit"] { padding: 10px 20px; font-size: 16px; margin-top: 10px; }
    .error { color: red; font-weight: bold; }
    .info { color: blue; }
    .result { color: green; font-weight: bold; }
</style>
</head>

<body>
<h2>Bài tập: Nhập a và b, tính phần nguyên và phần dư của a/b</h2>

<?php
$errors = "";
$mes = "";
$meskq = "";

if(isset($_POST["submit"])) {
    // Lấy giá trị từ form và chuyển sang số thực
    $a = isset($_POST["a"]) && trim($_POST["a"]) !== '' ? floatval($_POST["a"]) : null;
    $b = isset($_POST["b"]) && trim($_POST["b"]) !== '' ? floatval($_POST["b"]) : null;

    // Kiểm tra lỗi nhập liệu
    if($a === null && $b === null) {
        $errors .= "Cả a và b đều chưa được nhập!<br>";
    } else {
        if($a === null) {
            $errors .= "Bạn chưa nhập số a!<br>";
        } else {
            if(is_float($a) && $a != floor($a)) {
                $mes .= "a là số thực<br>";
            } else {
                $mes .= "a là số nguyên<br>";
            }
        }
        if($b === null) {
            $errors .= "Bạn chưa nhập số b!<br>";
        }
    }

    // Chỉ tính toán nếu cả a và b đều hợp lệ
    if($a !== null && $b !== null) {
        if($b == 0) {
            $errors .= "Không thể chia cho 0!<br>";
        } else {
            $nguyen = floor($a / $b);
            $du = $a - ($nguyen * $b);  // Tính phần dư chính xác
            // Hoặc dùng toán tử % (chỉ dùng được với số nguyên, nhưng floatval đã xử lý ổn)
            $du2 = fmod($a, $b);

            $meskq .= "Phần nguyên a/b = " . $nguyen . "<br>";
            $meskq .= "Phần dư a%b = " . round($du, 6) . "<br>"; // Làm tròn để đẹp
        }
    }
}
?>

<!-- Form sửa đúng: action="", có name cho input -->
<form method="post" action="">
    <?php
        if(!empty($errors)) echo "<div class='error'>$errors</div>";
        if(!empty($mes)) echo "<div class='info'>$mes</div>";
        if(!empty($meskq)) echo "<div class='result'>$meskq</div>";
    ?>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <td><label>Số a:</label></td>
            <td><input type="text" name="a" value="<?php echo isset($_POST['a']) ? htmlspecialchars($_POST['a']) : ''; ?>" /></td>
        </tr>
        <tr>
            <td><label>Số b:</label></td>
            <td><input type="text" name="b" value="<?php echo isset($_POST['b']) ? htmlspecialchars($_POST['b']) : ''; ?>" /></td>
        </tr>
        <tr>
            <td colspan="2" style="text-align:center;">
                <input type="submit" name="submit" value="Tính toán" />
            </td>
        </tr>
    </table>
</form>

<!-- JavaScript chỉ cho nhập số (tùy chọn) -->
<script>
function validateKey(e) {
    var key = e.key;
    var allowed = ['0','1','2','3','4','5','6','7','8','9','.','-','Backspace','Delete','ArrowLeft','ArrowRight','Tab'];
    if (!allowed.includes(key)) {
        e.preventDefault();
    }
}
// Gắn vào input khi trang load
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('input[type="text"]').forEach(input => {
        input.addEventListener("keypress", validateKey);
    });
});
</script>

</body>
</html>