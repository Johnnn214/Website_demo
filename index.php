<! DOCTYPE html>
<html>
    <head>
        <title>Barber Q Home Page </title>
        <meta charset="UTF-8"> 
        <meta name="description" content="Barber Q Home Page, Come get a haircut ">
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
            <div class="title"><h1>ABOUT US</h1></div>
                <div class="container">
                    <div class="a"><img class="a2" src="images/barbershop.jpeg" alt="barbershop"></div>
                    <div>
                    </div>
                    <div class="b"><p>
                    Lorem ipsum dolor sit amet, consectetuer adipiscing elit.
                    Maecenas porttitor congue massa. Fusce posuere,
                    magna sed pulvinar ultricies, purus lectus malesuada libero, 
                    sit amet commodo magna eros quis urna.
                    </p></div>
                </div>
                <div class="container">
                    <div class="a"><img class="a2" src="images/man_haircut.jpeg" alt="man haircut"></div>
                    <div class="b"><p>
                    Pellentesque habitant morbi tristique senectus
                    et netus et malesuada fames ac turpis egestas.
                    Proin pharetra nonummy pede. Mauris et orci.
                    Aenean nec lorem. In porttitor. Donec laoreet
                    nonummy augue. Suspendisse dui purus, scelerisque at,
                    vulputate vitae, pretium mattis, nunc.
                    </p></div>
                </div>
                <div class="container">
                    <table class="prices">
                        <thead>
                            <tr>
                                <th>Services</th>
                                <th>Prices</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Haircut</td>
                                <td>$50</td>
                            </tr>
                            <tr>
                                <td>Fade</td>
                                <td>$60</td>
                            </tr>    
                            <tr>
                                <td>Restyle</td>
                                <td>$65</td>
                            </tr>                  
                            <tr>
                                <td>Scissor Cut</td>
                                <td>$60</td>
                            </tr>                                    
                            <tr>
                                <td>Eyebrow</td>
                                <td>$15</td>
                            </tr>                    
                            <tr>
                                <td>Facemask</td>
                                <td>$40</td>
                            </tr>                    
                            <tr>
                                <td>Beard</td>
                                <td>$30</td>
                            </tr>
                        </tbody>
                    </table> 
                </div>

                <div class="container">
                    <div class="a">
                        <div class="c">
                            <div>Walk-Ins Welcome</div> 
                            <div class="c1">10 Example St, Brisbane</div>
                        </div> 
                    </div>
                </div>

                
            </div> 
            <footer>
                <?php include_once 'footer.php';?>
            </footer>
        </div>
        
    </body>
</html>