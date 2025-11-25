<?php
include "config.php";
if(isset($_POST['submit'])){
   $username=$_POST['username'];
   $email=$_POST['email']; 
   $mobile=$_POST['mobile'];
   $problem=$_POST['problem'];
   $city=$_POST['city'];

   $sql=" insert into `request`(username,email,mobile,problem,city) values('$username','$email','$mobile','$problem','$city')";
   $result=mysqli_query($conn,$sql);
   if($result){
    //echo "Data inserted Sucessfully";
   }else{
    die(mysqli_error($conn));
   }
}
?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title> 
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&libraries=places"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map {
            height: 100vh;
            width: 100%;
        }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
    <

    /* .background-image {
        background-image: url('tyre-repairing.jpg');
        background-size: cover;
        background-repeat: no-repeat;
        
        height: 100vh;

    } */

    *{
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, Helvetica, sans-serif;
    }
    .hero-txt h1{
        font-size: 2.5rem;
        max-width: 600px;
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        margin-top: 50%;
        margin: 5%;
        color: #ace4f1;
    }
    #map {
        height: 100vh;
        width: 100%;
      }
    .hero {
        background: rgba(73, 65, 65, 0.699);
        background-image: url(car.jpg);
        background-size: cover;
        background-repeat: no-repeat;
        background-blend-mode: darken;
        
        height: 70vh;

    }
    .fuel-form{
        background: #ace4f1;
        padding: 20px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        max-width: 300px;
        color: #000;
        text-align: center;
        margin-left:35%;
        margin-top: -9%;
        margin-right: 20%;
        height: auto;
        width: 90%;
        float: right;
    }

    .fuel-form input, .fuel-form button{
        width: 100%;
        margin-top: 10px;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    .fuel-form button {
        color: white;
        background: #004aad;
        border: none;
        cursor: pointer;
    }

    .bton {
        margin: 10px;
        padding: 15px 40px;
        border: none;
        outline: none;
        color: #fff;
        cursor: pointer;
        position: relative;
        z-index: 0;
        border-radius: 12px;
        margin-left: 30px;
        margin-bottom: 30px;

    }

    .bton::after,
    .bton::before{
        content: "";
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        border-radius: 10px;
        z-index: -1;

    }

    .bton::after{
        background: #ec6c6c
    }

    .bton::before{
        width: calc(100% + 4px);
        height: calc(100% + 4px);
        top: -2px;
        left: -2px;
        background: linear-gradient(
            45deg,
            #f00, #f73, #ff0, #4f0,#0fd,#02f,#f03,#f00
        );
        background-size: 600%;
        /* filter: blur(8px); */
        animation: opacity .3s ease-in-out ;
    }

    @keyframes glowing{
        0%, 100% {background-position: 0 0;}
        50% {background-position: 400% 0;}
    }

    .bton:hover::after{
        background: transparent;
    }

    .bton:active{
        color:#f7946c;
    font-weight: bold;
    }

    .section {
        padding: 60px 30px;
        background: white;
    }

    .section-title {
        color:white;
        text-align: left;
        font-size: 2rem;
        margin-bottom: 30px;
        margin-left: 30px;
    }

    .steps{
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: space-around;
        margin-left: 30px;
    }

    .crd{
        background: #f0f4ff;
        flex: 1 1 200px;
        /* padding: 20px; */
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
    }

    .tips-section{
        text-align: center;
        padding: 40px;
        background: #fff;
    }

    .tips-section h2{
        color: #003366;
        font-size: 33px;
        margin-bottom: 40px;
    }

    .tips-container{
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        justify-content: space-around;
    }

    .tip {
        background: #ccf5da;
        padding: 20px;
        width: 22%;
        border-radius: 10px;
        min-width: 200px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
    }

    

    .tip h3{
        font-size: 30px;
        color: rgba(82, 29, 8, 0.452);
        margin-bottom: 10px;
        text-align: left;

    }

    .tip h4{
        text-align: left;
    }

    .tip p{
        font-size: 15px;
        color: #333;
    }

    .tips-section h1{
        color: #051b30;
        font-size: 40px;
        margin-bottom: 40px;
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
    }
    * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: sans-serif;
    }


    body {
    size: 100%;
    background-color: whitesmoke;
    /*background-image: url(pexels-photo-3014002.jpeg);
    backdrop-filter: blur(2px);
    background-size: contain;

    background-repeat: no-repeat;*/
    }



 .background-clip{
    position:absolute;
    height: fit-content;
    margin-left: none;
    width: 100%;
    /*right: 0;
    bottom: 0;*/
    z-index: -1;

    }


    header {
    position: sticky;
    top: 0px;
    }

.navbar {
    text-align: left;
    align-items: left;
    background-color: rgb(90, 170, 143);
    width: 100%;
    height: 75px;


}

.navbar .icon img {
    width: 70px;
    height: 70px;
    border: #666;
    border-radius: 50%;
}

.icon {
    padding-left: 100px;
    width: 200px;
    float: left;
    height: 70px;
}


.logo {

    text-align: left;
    color: rgb(250, 137, 8);
    font-size: 30px;
    font-family: Arial, Helvetica, sans-serif;
    float: left;
    margin-top: none;
}

.menu {
    width: 400px;
    float: left;
    height: 70px;
}


ul {

    float: left;
    display: flex;
    justify-content: center;
    align-items: center;
}

ul li {
    list-style: none;
    margin-left: 62px;
    margin-top:27px;
    font-size: 17px;
}

ul li a {
    text-decoration: none;
    color: black;
    font-family: Arial, Helvetica, sans-serif;
    font-weight: bold;
   transition: 0.4s ease-in-out;
    text-align: center;
}

ul li a:hover {
   
    color: orange;
}

.search {
    font-size: 40px;
    width: 330px;
    float: left;
    margin-left: 270px;
}

.srch {
    font-family: 'Times New Roman', Times, serif;
    width: 200px;
    height: 40px;
    background: transparent;
    border: 1px solid orange;
    margin-top: 13px;
    color: black;
    border-right: none;
    font-size: 16px;
    float: left;
    padding: 10px;
    border-bottom-left-radius: 5px;
    border-top-left-radius: 5px;
}

.btn {
    width: 100px;
    height: 40px;
    background: #ff7200;
    border: 2px solid #ff7200;
    margin-top: 13px;
    color: black;
    font-size: 15px;
    border-bottom-right-radius: 5px;
    border-bottom-left-radius: 5px;
}


.btn:focus {
    outline: none;
        }

    .srch:focus {
    outline: none;
    }
    #map {
      height: 100vh;
      width: 100%;
    }
    </style>
</head>

<body>
    <header>  
        <div class="navbar">

            <div class="icon">

                <img src="depositphotos_446351784-stock-illustration-initial-logo-company-name-colored.jpg" alt="t">

            </div>
            <h2 class="logo">Onroad <br> Breakdown</h2>

            <div class="menu">
                <ul>
                <li><a href="/VSCODE/index.php">HOME</a></li>
                    <li><a href="/VSCODE/about.php">ABOUT</a></li>
                    <li><a href="/VSCODE/service.php">SERVICE</a></li>
                    <li><a href="/VSCODE/form.php">CONTACT</a></li>
                    <li><a href="/VSCODE/plans.php">PLANS</a></li>


                </ul>
            </div>
            <div class="search">
                <a href="login.php"><button type="button" class="btn"> Login</button></a>

            </div>


        </div>
    </header>

 <section class="hero">
    <div class="background-image"></div>
    <div class="hero-txt">
        <h1>Out of Fuel? ONe call and we're on our Way</h1>
        <button class="bton"><a href="plans.php">Check Plan</a> </button>
    </div>
    <form  method="post" class="fuel-form">
        <h3>Get Assistance Now</h3>
        <label for=""></label>
        <input type="text" placeholder="Name" name="username"><br>
        <label for=""></label>
        <input type="email" placeholder="Email" name="email"><br>
        <label for=""></label>
        <input type="number" placeholder="10 digit Mobile Number" name="mobile"><br>
        <label for=""></label>
        <input type="text" placeholder="problem" name="problem">
        <label for=""></label>
        <input type="text-box" placeholder="City" name="city">
        <button type="submit" name="submit">Request A Callback</button>
    </form>
    <h2 class="section-title"> Our Service in Simple Steps</h2> 
    <div class="steps">
        <div class="crd">24/7 Availability</div>
        <div class="crd">Technician Dispatched</div>
        <div class="crd">On the spot fuel Delivery Provided</div>
        <div class="crd">You are Back in the Road</div>
    </div>
    <!-- <div class="img">
        <img src="puncture.jpg" width="400px" height="300px">
    </div> -->
 </section>

 <section class="tips-section">
    <h1>Crucial things to keep in Mind</h1>
    <div class="tips-container">
        <div class="tip">
            <h2>1</h2>
            <p><h3>Pull Over Safely</h3>
            <h4>If you're low on fuel, find a safe spot to stop- ideally away from traffic, on the shoulder or in a parking area.</h4></p>
        </div>
        <div class="tip">
            <h2>2</h2>
            <p><h3>Know Your Fuel Type </h3>
            <h4>Always confirm whether your vhicle uses petrol, diesil, or another type- giving wrong info can cause serious engine damage.</h4></p>
        </div>
        <div class="tip">
            <h2>3</h2>
            <p><h3>Call a Reliable Service</h3>
                <h4>Contact a roadside assitance provider that offers fast and verified fuel delivery in your area.</h4></p>
            
        </div>
        <div class="tip">
            <h2>4</h2>
            <p><h3>Stay With Your Vehicle</h3>
            <h4>Wait inside or near your car in a vissible, safe spot. Turn on hazard lights if it's dark or you're on a roadside.</h4></p>
        </div>
    </div> <br>
    <h1>PETROL PUMP NEAR YOU</h1>
 </section>
 <div id="map"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    function initMap(lat, lon) {
        const map = L.map('map').setView([lat, lon], 14);

        // Load OSM tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Your location marker
        L.marker([lat, lon]).addTo(map).bindPopup("<b>Your Location</b>").openPopup();

        // Overpass API query for petrol pumps
        const query = `
            [out:json];
            (
              node["amenity"="fuel"](around:5000,${lat},${lon});
              way["amenity"="fuel"](around:5000,${lat},${lon});
              relation["amenity"="fuel"](around:5000,${lat},${lon});
            );
            out center;
        `;

        fetch("https://overpass-api.de/api/interpreter", {
            method: "POST",
            body: new URLSearchParams({ data: query })
        })
        .then(res => res.json())
        .then(data => {
            const pumps = data.elements;
            if (pumps.length === 0) {
                alert("No petrol pumps found nearby.");
            }
            pumps.forEach(p => {
                const pumpLat = p.lat || (p.center && p.center.lat);
                const pumpLon = p.lon || (p.center && p.center.lon);
                const name = p.tags && p.tags.name ? p.tags.name : "Unnamed Fuel Station";

                if (pumpLat && pumpLon) {
                    L.marker([pumpLat, pumpLon])
                      .addTo(map)
                      .bindPopup(`<b>${name}</b>`);
                }
            });
        })
        .catch(err => {
            console.error("Error fetching petrol pumps:", err);
            alert("Failed to fetch petrol pumps.");
        });
    }

    // Get user's current location
    if ("geolocation" in navigator) {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                const lat = position.coords.latitude;
                const lon = position.coords.longitude;
                initMap(lat, lon);
            },
            (error) => {
                alert("Location access denied or unavailable. Using default location.");
                // Default to New Delhi if location blocked
                initMap(28.6139, 77.2090);
            }
        );
    } else {
        alert("Geolocation not supported by your browser.");
        initMap(28.6139, 77.2090); // New Delhi fallback
    }
</script>
</body>
    </body>
</html>