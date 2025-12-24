<?php
if (isset($_POST['color'])) {
    $color = $_POST['color'];
    setcookie("user_color", $color, time() + 3600); // 1 hour
    echo "Cookie set successfully!";
}
?>

<form method="post">
    Select Color:
    <select name="color">
        <option value="red">Red</option>
        <option value="blue">Blue</option>
        <option value="green">Green</option>
    </select>
    <button type="submit">Save Color</button>
</form>
