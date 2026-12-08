
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Example</title>
</head>
<body>
    <h1>สวัสดีชาวโลก</h1>
    <p>นี่คือหน้าเว็บตัวอย่างที่ใช้ภาษา PHP</p>

    <?php

        // วันที่
        echo "<p>วันนี้วันที่: " . date("d/m/Y") . "</p>";

        // ข้อมูลสินค้า
        $productsName = "กาแฟเย็น";
        $productsPrice = 50;

        echo "<p>ชื่อสินค้า: $productsName</p>";
        echo "<p>ราคาสินค้า: $productsPrice บาท</p>";

        // การแสดงตัวแปร
        $name = 'Mouse';

        echo '$name';
        echo '<br>';
        echo "$name";
        echo '<br>';
        echo 'Product: ' . $name;
        echo '<br><br>';

        // ชนิดข้อมูล
        $value = 100;
        var_dump($value);
        echo '<br>';

        $value = 99.50;
        var_dump($value);
        echo '<br>';

        $value = 'PHP';
        var_dump($value);
        echo '<br><br>';

        // เปรียบเทียบข้อมูล
        var_dump(5 == '5');
        echo '<br>';
        var_dump(5 === '5');
        echo '<br><br>';

        // Array
        $products = ['Keyboard', 'Mouse'];

        $products[] = 'Monitor';
        $products[1] = 'Wireless Mouse';

        echo '<pre>';
        print_r($products);
        echo '</pre>';

        // Function แสดงหัวข้อ
        function showTitle(string $title): string {
            return "<h1>$title</h1>";
        }

        echo showTitle("ยินดีเด้อพ่อใหญ่");

        // Function แปลงเซลเซียสเป็นฟาเรนไฮต์
        function celsiusToFahrenheit(float $celsius): float {
            return ($celsius * 9/5) + 32;
        }

        // Function แปลงฟาเรนไฮต์เป็นเซลเซียส
        function fahrenheitToCelsius(float $fahrenheit): float {
            return ($fahrenheit - 32) * 5/9;
        }

        // โปรแกรมแปลงอุณหภูมิ
        echo showTitle("โปรแกรมแปลงอุณหภูมิ");

        $celsius = 25;
        $fahrenheit = 77;

        echo "<hr>";

        echo "<h3>เซลเซียสเป็นฟาเรนไฮต์</h3>";
        echo "อุณหภูมิ $celsius °C<br>";
        echo "เท่ากับ " . celsiusToFahrenheit($celsius) . " °F";

        echo "<hr>";

        echo "<h3>ฟาเรนไฮต์เป็นเซลเซียส</h3>";
        echo "อุณหภูมิ $fahrenheit °F<br>";
        echo "เท่ากับ " . fahrenheitToCelsius($fahrenheit) . " °C";

    ?>

</body>
</html>
