<?php

require_once"queryDb.php";


if (isset($_GET["contact"])) {
    $search = $_GET['contact']; 
    } else {
    $search = "";
    }

 $contacts = getContact($search);

?>
<! DOCTYPE html>
<html>
    <head>
        <title>Barber Q Contact List </title>
        <meta charset="UTF-8"> 
        <meta name="description" content="Barber Q Contact List">
        <link rel="stylesheet" href="styles.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    </head>
    <body>
        <div id="page">
            <header>
                <div class="logo">✂Barber Q</div> 
                <div class="navcon"><?php include_once 'navp.php';?></div>
            </header>
            <div class="menu">
                <div class="title"><h1>CONTACT LIST</h1></div>
                
                <form action="contactlist.php" method="get">
                    <input class="list1" type="text" name="contact" id="contact">
                    <input class="list" type="submit" value="Search" />
                </form>

                <div class="container" >
                    <table class="tablelist" >
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Message</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach($contacts as $contact)
                            {
                            ?> 
                                <tr>
                                    <td><?= $contact['NAME'] ?> </td>
                                    <td><?= $contact['PHONE'] ?></td>
                                    <td><?= $contact['EMAIL'] ?></td>
                                    <td><?= $contact['MESSAGE'] ?></td>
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