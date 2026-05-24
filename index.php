<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Custom Styles</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}

body{
    background:black;
    color:white;
}

/* HEADER */

header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:30px 50px;
    border-bottom:1px solid #333;
}

.logo{
    font-size:50px;
    font-weight:bold;
    letter-spacing:4px;
}

nav a{
    color:white;
    text-decoration:none;
    margin-left:30px;
    font-size:20px;
    transition:0.3s;
}

nav a:hover{
    color:#b3ff00;
}

/* HERO */

.hero{
    height:300px;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
}

.hero h1{
    font-size:70px;
    margin-bottom:20px;
}

.hero p{
    color:#999;
    font-size:20px;
}

/* BIKE GRID */

.bikes{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:30px;
    padding:50px;
}

/* CARD */

.card{
    position:relative;
    height:350px;
    overflow:hidden;
    border-radius:20px;
    cursor:pointer;
    background:#111;
    border:1px solid #333;
    transition:0.3s;
}

.card:hover{
    transform:translateY(-10px);
    box-shadow:0 0 20px #b3ff00;
}

/* IMAGE */

.card img{
    width:100%;
    height:100%;
    object-fit:cover;
    transition:0.5s;
}

.card:hover img{
    transform:scale(1.1);
}

/* OVERLAY */

.overlay{
    position:absolute;
    bottom:-100%;
    left:0;
    width:100%;
    padding:20px;
    background:rgba(0,0,0,0.85);
    transition:0.5s;
}

.card:hover .overlay{
    bottom:0;
}

.overlay h2{
    margin-bottom:10px;
    font-size:28px;
}

.overlay p{
    color:#b3ff00;
    margin-bottom:10px;
}

.overlay span{
    color:#ccc;
}

/* CONTACT FORM */

.contact{
    padding:50px;
    text-align:center;
}

.contact h1{
    margin-bottom:30px;
}

.contact form{
    max-width:500px;
    margin:auto;
    display:flex;
    flex-direction:column;
}

.contact input,
.contact textarea{
    padding:15px;
    margin-bottom:15px;
    background:#111;
    border:none;
    color:white;
}

.contact button{
    padding:15px;
    background:#b3ff00;
    border:none;
    font-weight:bold;
    cursor:pointer;
}

/* FOOTER */

footer{
    padding:40px;
    text-align:center;
    border-top:1px solid #333;
    margin-top:50px;
}

</style>
</head>

<body>

<header>

<div class="logo">
Custom Styles
</div>

<nav>
<a href="#">Home</a>
<a href="#">Bikes</a>
<a href="#">Contact</a>
</nav>

</header>

<section class="hero">

<div>
<h1>CHOOSE YOUR RIDE</h1>
<p>Future Motorcycle Concepts</p>
</div>

</section>

<section class="bikes">

<!-- BIKE 1 -->

<div class="card">
<img src="images/1.jpg">

<div class="overlay">
<h2>Yamaha Mio Lime Green Edition</h2>
<p>Cyber Sport Bike</p>
<span>Neon Style</span>
</div>
</div>

<!-- BIKE 2 -->

<div class="card">
<img src="images/2.jpg">

<div class="overlay">
<h2>Pink Yamaha Mio Style</h2>
<p>Cute Racing Look</p>
<span>Pink Vibes</span>
</div>
</div>

<!-- BIKE 3 -->

<div class="card">
<img src="images/3.jpg">

<div class="overlay">
<h2>Red Mio Night Racer</h2>
<p>Street Racing Style</p>
<span>Night Mode</span>
</div>
</div>

<!-- BIKE 4 -->

<div class="card">
<img src="images/4.jpg">

<div class="overlay">
<h2>Classic Red Mio</h2>
<p>Flame Sport Design</p>
<span>Retro Cool</span>
</div>
</div>

<!-- BIKE 5 -->

<div class="card">
<img src="images/5.jpg">

<div class="overlay">
<h2>Suzuki Crystal Sport</h2>
<p>Retro Racing Build</p>
<span>Old School</span>
</div>
</div>

<!-- BIKE 6 -->

<div class="card">
<img src="images/6.jpg">

<div class="overlay">
<h2>Orange Vespa Edition</h2>
<p>Luxury Retro Ride</p>
<span>Urban Classic</span>
</div>
</div>

<!-- BIKE 7 -->

<div class="card">
<img src="images/7.jpg">

<div class="overlay">
<h2>Yamaha Jupiter Orange</h2>
<p>Classic Street Bike</p>
<span>Bright Energy</span>
</div>
</div>

<!-- BIKE 8 -->

<div class="card">
<img src="images/8.jpg">

<div class="overlay">
<h2>Suzuki Satria Racing</h2>
<p>Performance Street Bike</p>
<span>Speed Setup</span>
</div>
</div>

<!-- BIKE 9 -->

<div class="card">
<img src="images/9.jpg">

<div class="overlay">
<h2>Yellow Satria Shark</h2>
<p>Custom Cat Edition</p>
<span>Fun Style</span>
</div>
</div>

<!-- BIKE 10 -->

<div class="card">
<img src="images/10.jpg">

<div class="overlay">
<h2>Tracker Greenter</h2>
<p>Futuristic Drag Bike</p>
<span>Electric Vibes</span>
</div>
</div>

<!-- BIKE 11 -->

<div class="card">
<img src="images/11.jpg">

<div class="overlay">
<h2>Yamaha NMAX Shimmer</h2>
<p>Premium Maxi Scooter</p>
<span>Luxury Build</span>
</div>
</div>

<!-- BIKE 12 -->

<div class="card">
<img src="images/12.jpg">

<div class="overlay">
<h2>Blue White Satria</h2>
<p>Clean Racing Style</p>
<span>Track Ready</span>
</div>
</div>

</section>

<!-- CONTACT FORM -->

<section class="contact">

<h1>Show Us Your Build</h1>

<form action="save.php" method="POST">

<input type="text" name="name" placeholder="Your Name">

<input type="email" name="email" placeholder="Your Email">

<textarea name="message" placeholder="Describe Your Build Concept"></textarea>

<button type="submit">
Send
</button>

</form>

</section>

<footer>

<h3>SAFE RIDE MGA IDOL 🔥</h3>

</footer>

<link rel="stylesheet" href="style.css">

<script src="script.js"></script>

</body>
</html>