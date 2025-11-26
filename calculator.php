<?php
$result = ""; 

// Handle PHP calculation when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $expression = $_POST["expression"];

    // Basic validation – prevent harmful input
    $expression = preg_replace("/[^0-9+\-.*\/()%]/", "", $expression);

    try {
        // Evaluate expression safely
        $result = eval("return $expression;");
    } catch (Throwable $e) {
        $result = "Error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Calculator</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background: #E3FDFD;  /* 🌸 New pastel background color */
            font-family: Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .calculator {
            background: #ffffff;
            padding: 40px;
            width: 320px;
            border-radius: 15px;
            box-shadow: 0px 5px 20px rgba(0,0,0,0.1);
        }

        .display {
            width: 95%;
            height: 60px;
            font-size: 30px;
            padding: 5px;
            border: none;
            background: #E8F5E9;
            text-align: right;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .btn-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        button {
            padding: 20px;
            font-size: 20px;
            border: none;
            border-radius: 10px;
            background: #ffd9e8; 
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #ffb6d1;
            transform: scale(1.05);
        }

        .equal {
            background: #b4f8c8; 
        }

        .equal:hover {
            background: #98f5b3;
        }

        .operator {
            background: #bae1ff; 
        }

        .operator:hover {
            background: #9fd4ff;
        }
    </style>
</head>

<body>

    <div class="calculator">
        <form method="POST" id="calcForm">
            <input type="text"  class="display"  id="display"  
                   name="expression" 
                   value="<?php echo $result !== '' ? $result : ''; ?>">
        </form>

        <div class="btn-grid">
            <button onclick="clearDisplay()">C</button>
            <button onclick="deleteChar()">DEL</button>
            <button class="operator" onclick="append('%')">%</button>
            <button class="operator" onclick="append('/')">/</button>

            <button onclick="append('7')">7</button>
            <button onclick="append('8')">8</button>
            <button onclick="append('9')">9</button>
            <button class="operator" onclick="append('*')">*</button>

            <button onclick="append('4')">4</button>
            <button onclick="append('5')">5</button>
            <button onclick="append('6')">6</button>
            <button class="operator" onclick="append('-')">-</button>

            <button onclick="append('1')">1</button>
            <button onclick="append('2')">2</button>
            <button onclick="append('3')">3</button>
            <button class="operator" onclick="append('+')">+</button>

            <button onclick="append('0')">0</button>
            <button onclick="append('.')">.</button>
            <button class="equal" onclick="submitPHP()" style="grid-column: span 2;">=</button>
        </div>
    </div>

    <script>
        function append(value) {
            event.preventDefault();
            document.getElementById("display").value += value;
        }

        function clearDisplay() {
            event.preventDefault();
            document.getElementById("display").value = "";
        }

        function deleteChar() {
            event.preventDefault();
            let current = document.getElementById("display").value;
            document.getElementById("display").value = current.slice(0, -1);
        }
        function submitPHP() {
            event.preventDefault();
            document.getElementById("calcForm").submit();
        }
    </script>

</body>
</html>
