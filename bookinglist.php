
<?php

require_once"queryDb.php";


if (isset($_GET["booking"])) {
    $search = $_GET['booking']; 
    } else {
    $search = "";
    }

 $customers = getCustomers($search);

?>
<! DOCTYPE html>
<html>
    <head>
        <title>Booking List </title>
        <meta charset="UTF-8"> 
        <link rel="stylesheet" href="styles.css">
        <meta name="description" content="Barber Q Booking List ">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    </head>
    <body>
        <div id="page">
            <header>
                <div class="logo">✂Barber Q</div> 
                <div class="navcon"><?php include_once 'navp.php';?></div>
            </header>
            <div class="menu">
                <div class="title"><h1>BOOKING LIST</h1></div>
        
                <form action="bookinglist.php" method="get">
                    <input class="list1" type="text" name="booking" id="booking">
                    <input class="list" type="submit" value="Search" />
                </form>
                <div class="container">
                <table class="tablelist">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Service</th>
                            <th>Stylist</th>
                            <th colspan="3">Addons</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody class>
                        <?php
                        foreach($customers as $customer)
                        {
                        ?> 
                            <tr>
                                <td><?= $customer['NAME'] ?> </td>
                                <td><?= $customer['PHONE'] ?></td>
                                <td><?= $customer['EMAIL'] ?></td>
                                <td><?= $customer['SERVICE'] ?></td>
                                <td><?= $customer['STYLIST'] ?></td>
                                <td><?= $customer['ADDON1'] ?></td>
                                <td><?= $customer['ADDON2'] ?></td>
                                <td><?= $customer['ADDON3'] ?></td>
                                <td><?= $customer['DATE'] ?></td>
                            </tr>
                        <?php } 
                        ?>
                    </tbody>
                </table>
                </div>
                
            </div>
        </div>
    </body>

</html>