<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Document</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>
     <div class="container">
           <h1>งานที่ 1 เกษมพงษ์ จันทร์สุวรรณ์ BIT.2/5 เลขที่ 40</h1>
<h3> <a href="while.php">While Loop</a></h3>
    
 <h2><label for="">เลขแม่สูตรคูณ</label> <br></h2>

<form action="">
    
     <input type="number" name="num" id="">
     
<input type="submit" value="คำนวน">
</form>

     <?php
     if(isset($_GET["num"])){
          $num = $_GET["num"];

          echo "สูตรคูณแม่ " . $num . "<br>";
    
          for($i = 1; $i <= 12; $i++){
             echo $num."x". $i . "=".($num * $i)."<br>";
          }
     }
     ?>
     </div>
    

</body>
</html>