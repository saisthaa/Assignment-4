<?php
$size = $_POST['size'] ?? "";
$toppings = $_POST['toppings'] ?? [];
$crust = $_POST['crust'] ?? "";
$errors = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($size)) {
        $errors[] = "Please select a pizza size.";
    }
    if (empty($toppings)) {
        $errors[] = "Please select at least one topping.";
    }
    if (empty($errors)) {
        echo "<h3>Order Summary</h3>";
        echo "Size: $size<br>";
        echo "Toppings: " . implode(", ", $toppings) . "<br>";
        echo "Crust Type: $crust<br>";
        exit;
    }
}
?>
<h2>Pizza Order Form</h2>
<?php
if ($errors) {
    echo "<ul style='color:red;'>";
    foreach ($errors as $e) echo "<li>$e</li>";
    echo "</ul>";
}
?>
<form method="POST">
<b>Size:</b><br>
<input type="radio" name="size" value="Small"  <?= $size=='Small'?'checked':'' ?>> Small<br>
<input type="radio" name="size" value="Medium" <?= $size=='Medium'?'checked':'' ?>> Medium<br>
<input type="radio" name="size" value="Large"  <?= $size=='Large'?'checked':'' ?>> Large<br><br>
<b>Toppings:</b><br>
<?php
$top = ["Cheese","Mushroom","Onion","Olive"];
foreach ($top as $t) {
    $chk = in_array($t, $toppings) ? "checked" : "";
    echo "<input type='checkbox' name='toppings[]' value='$t' $chk> $t<br>";
}
?>
<br>
<b>Crust Type:</b><br>
<select name="crust">
    <option value="Thin"    <?= $crust=='Thin'?'selected':'' ?>>Thin</option>
    <option value="Regular" <?= $crust=='Regular'?'selected':'' ?>>Regular</option>
    <option value="Thick"   <?= $crust=='Thick'?'selected':'' ?>>Thick</option>
</select><br><br>
<button type="submit">Order Now</button>
</form>