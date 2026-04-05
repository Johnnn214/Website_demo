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
if (isset($_POST["message"])) {
    $message = $_POST['message']; 
    } else {
    $message = "";
    }

if ($_POST["submit"]){
    addContact($name, $phone, $email, $message);
}
    
?>

<! DOCTYPE html>
<html>
    <head>
        <title>Barber Q Contact Information</title>
        <meta charset="UTF-8"> 
        <meta name="description" content="Barber Q Contact Information">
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
                <div class="title"><h1>CONTACT US</h1></div>

                <div class="container" itemscope itemtype="http://schema.org/Person">
                    <div class="a">
                        <div itemprop="address" itemscope itemtype="http://schema.org/PostalAddress">
                            <span>Address:</span>
                            <span itemprop="streetAddress">10 Example Street</span>
                            <span itemprop="addressLocality">Brisbane</span>
                            <span itemprop="addressRegion">QLD</span>
                            <span itemprop="postalCode">4000</span>
                        </div>
                    
                        <div>
                            <span>Telephone:</span>
                            <span itemprop="telephone"> 0412345678</span>
                        </div>
                        <div>
                            <span>Email:</span>
                            <a href="mailto:info@barberq.com.au" itemprop="email">info@barberq.com.au</a>
                        </div>
                    </div>
                </div>
                <div>
                     <form action="contact.php" method="POST">
                         <section>
                            <label for="name">Name</label>
                            <input type="text" name="name" id="name">
                        </section>
                        <section>
                            <label for="tel">Mobile Number </label>
                            <input type="tel" name="tel" id="tel">
                        </section>
                        <section>
                            <label for="email">Email </label>
                            <input type="email" name="email" id="email">
                        </section>
                        <section>
                            <label for="message">Message</label>
                            <textarea id="message" name="message"></textarea>
                        </section>
                 
                        <section>
                            <input name="submit" class="submit" type="submit" value="SEND"> 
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