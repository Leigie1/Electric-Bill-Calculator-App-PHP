<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Eco-Friendly Electric Bill App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="labExamstyles1.css" rel="stylesheet">
  </head>
  <body>
    <div  class="container">
         <h1 class="text-center text-success">Eco-Friendly Electric Bill App</h1>
         <form action="labExam1.php" method="post">
            <label >Consumer Name</label>
                <input type="text" class="form-control" placeholder="name" name="Name" id="Name" required >
            <label >Previous Reading</label>
                <input type="text" class="form-control" placeholder="kWh" name="Prev_read" id="Prev_read" required>
            <label >Current Reading</label>
                <input type="text" class="form-control" placeholder="kWh" name="Curr_read" id="Curr_read" required>
            <label for="Customer_type">Customer Type</label><br>
                <select style="width:100%" name="Customer_type" id="Customer_type">
                <option value="Residential">Residential</option>
                <option value="Commercial">Commercial</option>   
                </select>
            <button style="width:100%" type="submit" class="btn btn-success " >Calculate Bill</button>
         </form>
</div>
       
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
<?php

function calculateBill($curr_read, $prev_read, $customer_type, $name) {
    $consumption = $curr_read - $prev_read;
    $rate = ($consumption <= 200) ? 10.00 : 15.00;
    $bill = $consumption * $rate;
    
    if($customer_type == "Commercial") {
        $bill += 500;
    }
    
    echo '<div class="alert alert-success text-center custom-alert" role="alert">
            Name: '.$name.'<br>
            Customer Type: '.$customer_type.'<br>
            Usage: '.$consumption.'kWh<br>
            Rate: '.$rate.'Php/kWh<br>
            Bill: '.$bill.'Php
          </div>';
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['Name'];
    $curr_read = $_POST['Curr_read'];
    $prev_read = $_POST['Prev_read'];
    $customer_type = $_POST['Customer_type'];


    if ($curr_read < $prev_read) {
        echo '<div class="alert alert-danger text-center custom-alert" role="alert">Invalid Reading: 
        Current reading cannot be lower than previous</div>';
    } else {
        calculateBill($curr_read, $prev_read, $customer_type, $name);
    }
}
?>
