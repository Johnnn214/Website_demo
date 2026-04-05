<?php
error_reporting(0); 

require_once"queryDb.php";


if (isset($_POST["name"])) {
    $name = $_POST['name']; 
    } else {
    $name = "";
    }

if (isset($_POST["tel"])) {
    $phone = $_POST['tel']; 
    } else {
    $phone = "";
    }
if (isset($_POST["email"])) {
    $email = $_POST['email']; 
    } else {
    $email = "";
    }
if (isset($_POST["services"])) {
    $service = $_POST['services']; 
    } else {
    $service = "";
    }
if (isset($_POST["eyebrow"])) {
    $addon1 = $_POST['eyebrow']; 
    } else {
    $addon1 = "";
    }
if (isset($_POST["facemask"])) {
    $addon2 = $_POST['facemask']; 
    } else {
    $addon2 = "";
    }
if (isset($_POST["beard"])) {
    $addon3 = $_POST['beard']; 
    } else {
    $addon3 = "";
    }
if (isset($_POST["stylist"])) {
    $stylist = $_POST['stylist']; 
    } else {
    $stylist = "";
    }

if (isset($_POST["date"])) {
    $date = $_POST['date']; 
    } else {
    $date = "";
    }

if ($_POST["submit"]){
    addCustomer($name, $phone, $email, $service, $addon1,$addon2,$addon3, $stylist, $date);
    }

?>



<! DOCTYPE html>
<html>
    <head>
        <title>Barber Q Booking</title>
        <meta charset="UTF-8"> 
        <meta name="description" content="Barber Q Booking">
        <link rel="stylesheet" href="styles.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <script type="text/javascript" src="script.js" ></script>

    </head>
    <body>
        <div id="page">
            <header>
                <div class="logo">✂Barber Q</div> 
                <div class="navcon"><?php include_once 'navp.php';?></div>
            </header>
            <div class="menu">
                <div class="title"><h1>BOOK WITH US</h1></div>
                <div class="container">
                    <form id= "form" action="booking.php" method="POST">
                        <section>
                            <label for="services">Select Services</label>
                            <select name="services" id="services">
                            <option value="haircut">Haircut $50</option>
                            <option value="fade">Fade $60</option>
                            <option value="restyle">Restyle $65</option>
                            <option value="scissor">Scissor Cut $60</option>
                            </select>
                        </section>
                        <section class="addon">
                            <div> Select Add Ons</div>
                            <div class="addcon">
                                <div>
                                    <input class="add" type="checkbox" id="eyebrow" name="eyebrow" value="eyebrow">
                                    <label for="eyebrow"> Eyebrow $15</label> 
                                </div>
                                <div>
                                    <input class="add" type="checkbox" id="facemask" name="facemask" value="facemask">
                                    <label for="facemask"> Facemask $40</label>
                                </div>
                                <div>
                                    <input class="add" type="checkbox" id="beard" name="beard" value="beard">
                                    <label for="beard"> Beard $30</label>
                                </div>
                            </div>
                        </section>
                        <section>
                            <label for="stylist">Select Stylist</label>
                            <select name="stylist" id="stylist">
                            <option value="O'Shea Jackson">O'Shea Jackson</option>
                            <option value="Lebron James">Lebron James</option>
                            <option value="Keanu Reeves">Keanu Reeves</option>
                            <option value="Henry Cavil">Henry Cavil</option>
                            <option value="any">Anyone</option>
                            </select>
                        </section>
                        <section>
                            <label for="date">Select Date and Time</label>
                            <input type="datetime-local" name="date" id="date">
                        </section>  
                        <section>
                            <label for="name">Name</label>
                            <input type="text" name="name" id="name">
                        </section>
                        <section>
                            <label for="tel">Mobile Number</label>
                            <input type="tel" name="tel" id="tel">
                        </section>
                        <section>
                            <label for="email">Email </label>
                            <input type="email" name="email" id="email">
                        </section>
                        <section>
                            <input type="submit" name="submit"class="submit"  value="Submit"/> 
                        </section>
                    </form>
                </div>
            </div>
            <footer>
            <?php include_once 'footer.php';?>
            </footer>
        </div>
    </body>

</html>