<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
  
  <style>
      body {
          margin: 0;
          background-color: lightyellow;
          font-family: ;
          padding: 0;
        }
    
        /* Top red contact bar */
        .top-bar {
          background-color: red;
          color: white;
          padding: 10px 0;
          font-size: 14px;
        }
    
        .top-bar .container-ope {
          display: flex;
          justify-content: space-between;
          align-items: center;
          max-width: 1200px;
          margin: auto;
          flex-wrap: wrap;
          padding: 0 20px;
        }
    
        /* Header with logo and nav */
        header {
          background-color: white;
          border-bottom: 1px solid #ccc;
          padding: 15px 0;
        }
    
        .header-container {
          max-width: 1200px;
          margin: auto;
          display: flex;
          justify-content: space-between;
          align-items: center;
          padding: 0 20px;
          flex-wrap: wrap;
        }
    
        nav {
        height: 75px;
        display: flex;
        width: 100%;
        justify-content: space-between;
        align-items: center;
    
    }
    
    
    nav ul {
        list-style: none;
        display: flex;
        padding: 20px;
        margin: 30px;
        right: 8px;
    }
    
    nav ul li {
        margin: 0 15px;
    }
    
    nav ul li a {
        color: black;
        text-decoration: none;
    }
    
        .logo {
          font-size: 28px;
          font-weight: bold;
    
          padding: 0 80px;
    
        }
    
        nav ul {
          list-style: none;
          display: flex;
          gap: 20px;
          margin: 0;
          padding: 0;
        }
    
        nav ul li a {
          text-decoration: none;
          color: black;
          font-weight: bold;
          transition: 0.3s;
        }
    
        nav ul li a:hover {
          color: red;
        }


        .div-d
      {
          width: 100%;
          margin: auto;
          border-radius: 20px;
          height: 300px;
      } 
      
      .my-i
      {
          float: right;
          height: 600px;
          width: 400px;
      
  }
  
  .Services {
      width: 80%;
      margin: auto;
      text-align: left;
      padding-top: 100px;
  }
  


  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

.footer {
    margin-top: 150px;
    width: 100%;
    padding: 100px 15%;
    background: #000;
    color: #efefef;
    display: flex;
}

.footer div {
    text-align: center;
}

.col-2 {
   flex-grow: 2;
}

.footer div h3 {
    font-weight: 300;
    margin-bottom: 30px;
letter-spacing: 1px;
}

.col-1 a {
    display: block;
    text-decoration: none;
    color: #efefef;
    margin-bottom: 10px;
}
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

@media(min-width:500px)
{
 
  .container-k{min-width: 500px;}
};
.container-k {
    width: 50%;
    height: 50vw;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    border: #000;

}

form {
    background: red;
    display: flex;
    flex-direction: column;
    padding: 2vw 4vw;
    width: 90%;
    max-width: 600px;
    border-radius: 10px;
}

form h1{
    color: white;
    font-weight: 52px;
    margin-bottom: 20px;
}
form input, form textarea{
    border: 0;
    margin: 10px 0;
    padding: 20px;
    outline: none;
    background: #f5f5f5;
    font-size: 16px;
}

form button {
    padding: 15px;
    background: #ff5361;
    color: #fff;
    font-size: 18px;
    border: 0;
    outline: none;
    cursor: pointer;
    width: 150px;
    margin: 20px auto 0;
    border-radius: 30px;

}


.text-box {
    width: 90%;
    color: #fff;
    position:absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
}

.text-box h1 {
    font-size: 62px;
}

.text-box p {
    margin: 10px 0 40px;
    font-size: 14px;
    color: #fff;
}


.header {
    min-height: 60vh;
    width: 100%;
    background-image: url(images/SGTO.jpg);
    background-size: cover; 
     background-position: 0px;
}


  </style>

</head>
<body>

  <!-- Top Contact Bar -->
  <div class="top-bar">
    <div class="container-ope">
      <div>jjimoh@gmail.com</div>
      <div>+123 6623 9003</div>
      <div>No, 15 YORUBA ROAD, ILORIN</div>
    </div>
  </div>

  <!-- Header with Logo and Navigation -->

  <header>
    <nav>
    <div class="header-container">
      <img src="images/photo taiye.png" alt="jfkddjfdk">
      
    
      <div class="logo">Jim's_Emperor Security</div>
    </div>
        <ul>
          <li><a href="Home.html">Home</a></li>
          <li><a href="About.html">About</a></li> 
          <li><a href="Services.html">Services</a></li>
          <li><a href="Testimonial.html">Testimonial</a></li>
          <li><a href="Contact.php">Contact Us</a></li>
        </ul>

      </div>
      </nav>
    
  </header>

 <section class="header">
    <div. class="text-box">
      <h1 style="float: left; left: 100px
      ">How Can We Help?</h1>

    </div.>
</section> 

  <div class="container-k">
  <form action="submit_me.php" method="post">
  <h1 style="color: white;">Contact Us</h1>
<br><br>
   <label for="name">Your Name:</label><br>
   <input type="text" id="name" name="name"
  required><br><br>
   <label for="email">Your Email:</label><br>
   <input type="email" id="email" name="email"
  required><br><br>
   <label for="phone">Phone:</label><br>
   <input type="phone" id="phone" name="phone"
  required><br><br>
   <label for="message">Message:</label><br>
   <textarea id="message" name="message" rows="4"
  cols="50" required></textarea><br><br>
   <!-- <input type="submit" value="Submit"> -->
   <button onclick="alert('Submitted Successfully')">Submit</button>

  </form>
</div>
    
  <div class="footer">
        <div class="col-1">
            <h3 style="color: red;" >Company</h3>
            <a href="About.html">About</a>
            <a href="Contact.html">Contact</a>
            
            <a href="#">services</a>
    </div>
    <div class="col-2">
    <h3 style="color: red;">Follow us on</h3>
    <p>FACEBOOK, INSTAGRAM, <br> and you can contact us on our email</p>
    <a href="https://web.facebook.com/" target="_blank" style="margin: 0 5px;">
        <img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/facebook.svg" alt="facebook" width="20" style="filter:invert(1); vertical-align: middle;"></a></div>
    <div class="col-3">
      <h3 style="color: red;">CONTACT US</h3><a href="https://mail.google.com/mail/u/0/" style="color: #ccc;">jjimoh342@gmail.com</a><br><br>+234 706 623 9003 or<br> <br>+234 807 889 2390
      <p>123, Araromi road, opposite ilesanmi villa,<br> ilorin kwara state</p>
    </div>
    
    </div>
    <footer style="text-align: center; padding: 10px; color: #fff; background-color: red; font-size: 14px;">
      &copy; 2025 jim's security. All Right Reserved.
    </footer>

</body>
</html>