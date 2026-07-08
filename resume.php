<?php
$name = "Roselle Marie S. Malig-on";
$email = "r.roselle123@gmail.com";
$phone = "09478611396";
$year = date("Y");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $name; ?> | Resume</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:'Poppins',sans-serif;
    }

    body{
        background:linear-gradient(135deg,#F8F3E7,#FFF8E8,#F5E6D3);
        padding:40px;
    }

    .resume{
        max-width:1100px;
        margin:auto;
        display:grid;
        grid-template-columns:320px 1fr;
        background:white;
        border-radius:20px;
        overflow:hidden;
        box-shadow:0 20px 40px rgba(0,0,0,.15);
    }

/* LEFT SIDE */

    .left{
        background:#800000;
        color:white;
        padding:35px;
    }

    .profile{
        text-align:center;
    }

    .profile img{
        width:180px;
        height:180px;
        object-fit:cover;
        box-shadow:0 10px 25px rgba(0,0,0,.3);
        margin-bottom:15px;
    }

    .profile h1{
        font-size:26px;
        margin-bottom:8px;
    }

    .profile p{
        font-size:14px;
        margin-bottom:5px;
    }

    .section{
        margin-top:35px;
    }

    .section h2{
        color:#FFD700;
        margin-bottom:10px;
        border-bottom:2px solid rgba(255,215,0,.4);
        padding-bottom:6px;
    }

    .section p,
    .section li{
        font-size:14px;
        line-height:1.8;
        
    }
    

    .section ul{
        
        padding-left: 25px;
    }

/* RIGHT SIDE */

    .right{
        padding:40px;
    }

    .card{
        margin-bottom:30px;
    }

    .card h2{
        color:#800000;
        border-left:6px solid #D4AF37;
        padding-left:12px;
        margin-bottom:12px;
    }

    .card p{
        color:#444;
        line-height:1.8;
    }

    .education{
        margin-bottom:18px;
    }

    .education h3{
        color:#222;
    }

    .education span{
        color:#777;
        font-size:14px;
    }

    .simple-list{
        padding-left: 8px;
    }

.simple-list li{
    margin-bottom:8px;
    font-size:16px;
    line-height:1.6;
}

.card ul{
    margin-left:18px;
}

.projects li{
    margin-bottom:8px;
}


    .footer{
        text-align:center;
        margin-top:25px;
        color:#777;
        font-size:14px;
    }

    @media(max-width:900px){

        .resume{
            grid-template-columns:1fr;
        }

        .skills{
            grid-template-columns:1fr;
        }

        .left{
            text-align:center;
        }

    }

</style>

</head>

<body>

<div class="resume">
<!-- LEFT -->

<div class="left">

    <div class="profile">
        <img src="me.jpg" alt="Profile Picture">
        <h1><?php echo $name; ?></h1>
        <p><?php echo $email; ?></p>
        <p><?php echo $phone; ?></p>
    </div>


    <div class="section">
        <h2>Personal Information</h2>
        <p><strong>Date of Birth:</strong> September 9, 1999</p>
        <p><strong>Gender:</strong> Female</p>
        <p><strong>Nationality:</strong> Filipino</p>
        <p><strong>Religion:</strong> Catholic</p>
        <p><strong>Civil Status:</strong> Single</p>
    </div>


    <div class="section">
        <h2>Languages</h2>
        <ul>
        <li>English (Intermediate)</li>
        <li>Filipino (Intermediate)</li>
        <li>Cebuano</li>
        </ul>
    </div>


    <div class="section">
        <h2>Certification</h2>
        <p>Graphic Design Certificate – Canva (2025)</p>
    </div>

</div>


<!-- RIGHT -->
<div class="right">

    <div class="card">
        <h2>Career Objective</h2>
        <p>
            My goal is to start a career where I can continue learning and gain valuable
            experience. I am eager to explore new technologies, improve my technical and
            professional skills, take on challenges, and contribute positively to the
            organization while growing as an Information Technology professional.
        </p>
    </div>


    <div class="card">

        <h2>Educational Background</h2>
        <div class="education">
            <h3>Cebu Institute of Technology – University</h3>
            <span>Bachelor of Science in Information Technology (2024 – Present)</span>
        </div>


        <div class="education">
            <h3>Asian College of Technology – Bulacao Campus</h3>
            <span>Senior High School (2018 – 2019)</span>
        </div>

        <div class="education">
            <h3>Talisay City National High School</h3>
            <span>Junior High School</span>
        </div>

        <div class="education">
            <h3>Canduman Elementary School</h3>
        <span>Elementary</span>
    </div>

</div>


<div class="card">

    <h2>Technical Skills</h2>

    <ul class="simple-list">
        <li>Programming in C</li>
        <li>HTML</li>
        <li>CSS</li>
        <li>JavaScript</li>
        <li>Microsoft Office</li>
        <li>Networking</li>
        <li>Computer Literacy</li>
        <li>Graphic Design</li>
    </ul>

</div>

<div class="card">

    <h2>Personal Skills</h2>

    <ul class="simple-list">
        <li>Problem Solving</li>
        <li>Communication</li>
        <li>Critical Thinking</li>
        <li>Attention to Detail</li>
        <li>Adaptability</li>
        <li>Time Management</li>
        <li>Teamwork</li>
        <li>Continuous Learning</li>
    </ul>

</div>

<div class="card">

    <h2>Projects</h2>

    <ul class="simple-list">
        <li>Developed a responsive website using HTML and CSS.</li>
        <li>Created C programs for basic calculations and problem solving.</li>
    </ul>

</div>

<div class="card">

    <h2>Character Reference</h2>

    <ul class="simple-list">
        <li>Available upon request.</li>
    </ul>

</div>



</div>


</body>
</html>