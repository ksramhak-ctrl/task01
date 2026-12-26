<html>
    <head>
        <title>SIMPLE CALCULATOR</title>
        <style>
            form {
               width: 300px;
               margin: 10px auto ;
               padding: 20px;
               border-radius: 5px;
               background: pink;
        }
        h2 {
            color: black;
            text-align: center;

        }
        input, button {
            width: 95%;
            padding: 10px;
            margin: 8px;
            color: red;
        }
        </style>
    </head>
     <body>
        <h2>ENTER TWO NUMBER</h2>
<form method="post">
    <input type="number" name="num1" placeholder="Enter first number" required>
    <br><br>

    <input type="number" name="num2" placeholder="Enter second number" required>
    <br><br>

    <select name="operation" required>
        <option value="">-- Select Operation --</option>
        <option value="add">Addition (+)</option>
        <option value="sub">Subtraction (-)</option>
        <option value="mul">Multiplication (×)</option>
        <option value="div">Division (÷)</option>
    </select>
    <br><br>

    <button type="submit" name="calculate">Calculate</button>
</form>
<?php 
    if (isset($_POST['calculate'])) {

    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operation = $_POST['operation'];
    $result = "";

    if ($operation == "add") {
        $result = $num1 + $num2;
    } elseif ($operation == "sub") {
        $result = $num1 - $num2;
    } elseif ($operation == "mul") {
        $result = $num1 * $num2;
    } elseif ($operation == "div") {
        if ($num2 == 0) {
            $result = "Error: Division by zero!";
        } else {
            $result = $num1 / $num2;
        }
    }

    echo "<h3>Result: $result</h3>";
}
?>
</body>
</html>