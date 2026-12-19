<?php
session_start();
require_once 'config.php';

// Include the header
include 'header.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>+AURA</title>
    <link rel="website icon" type="png" href="icon.jpg">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
body{
    margin: 0;
    background-color: #000;
    color: #eee;
    font-family: Poppins;
    font-size: 15px;
    overflow-x: hidden;
    }
.carousel{
    height: 100vh;
    margin-top: -50px;
    width: 100vw;
    overflow: hidden;
    position: relative;
}
.carousel .list .item{
    width: 100%;
    height: 100%;
    position: absolute;
    inset: 0 0 0 0;
}
.carousel .list .item img{
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.carousel .list .item .content{
    position: absolute;
    top: 20%;
    width: 1140px;
    max-width: 100%;
    left: 50%;
    transform: translateX(-50%);
    padding-right: 50%;
    box-sizing: border-box;
    color: #ffffff;
    text-shadow: 0 5px 10px rgba(0, 0, 0, 0.267);
    font-family: Poppins;
}
.carousel .list .item .author{
    font-weight: bold;
    letter-spacing: 10px;
}
.carousel .list .item .title,
.carousel .list .item .topic{
    font-size: 5em;
    font-weight: bold;
    line-height: 1.3em;
}
.carousel .list .item .topic{
    color: #000000;
}
.carousel .list .item .buttons{
    display: grid;
    grid-template-columns: repeat(2, 130px);
    grid-template-rows: 40px;
    gap: 5px;
    margin-top: 20px;
}
.carousel .list .item .buttons button{
    border: none;
    background-color: #eee;
    letter-spacing: 3px;
    font-family: Poppins;
    font-weight: 500;
}
.carousel .list .item .buttons button:nth-child(2){
    background-color: transparent;
    border: 1px solid #fff;
    color: #eee;
}


.thumbnail{
    position: absolute;
    bottom: 50px;
    left: 50%;
    width: max-content;
    z-index: 100;
    display: flex;
    gap: 20px;
}
.thumbnail .item{
    width: 150px;
    height: 220px;
    flex-shrink: 0;
    position: relative;
}
.thumbnail .item img{
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 20px;
}
.thumbnail .item .content{
    color: #fff;
    position: absolute;
    bottom: 10px;
    left: 10px;
    right: 10px;
}
.thumbnail .item .content .title{
    font-weight: 500;
    font-weight: bold;
    font-family: Poppins;
}
.thumbnail .item .content .description{
    font-weight: 300;
    font-family: Poppins;
}


.arrows{
    position: absolute;
    top: 80%;
    right: 52%;
    z-index: 100;
    width: 300px;
    max-width: 30%;
    display: flex;
    gap: 10px;
    align-items: center;
}
.arrows button{
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: rgba(101, 89, 89, 0.267);
    border: none;
    color: #fff;
    font-family: monospace;
    font-weight: bold;
    transition: .5s;
}
.arrows button:hover{
    background-color: #fff;
    color: #000;
}


.carousel .list .item:nth-child(1){
    z-index: 1;
}


.carousel .list .item:nth-child(1) .content .author,
.carousel .list .item:nth-child(1) .content .title,
.carousel .list .item:nth-child(1) .content .topic,
.carousel .list .item:nth-child(1) .content .des,
.carousel .list .item:nth-child(1) .content .buttons
{
    transform: translateY(50px);
    filter: blur(20px);
    opacity: 0;
    animation: showContent .5s 1s linear 1 forwards;
}
@keyframes showContent{
    to{
        transform: translateY(0px);
        filter: blur(0px);
        opacity: 1;
    }
}
.carousel .list .item:nth-child(1) .content .title{
    animation-delay: 1.2s!important;
}
.carousel .list .item:nth-child(1) .content .topic{
    animation-delay: 1.4s!important;
}
.carousel .list .item:nth-child(1) .content .des{
    animation-delay: 1.6s!important;
}
.carousel .list .item:nth-child(1) .content .buttons{
    animation-delay: 1.8s!important;
}

.carousel.next .list .item:nth-child(1) img{
    width: 150px;
    height: 220px;
    position: absolute;
    bottom: 50px;
    left: 50%;
    border-radius: 30px;
    animation: showImage .5s linear 1 forwards;
}
@keyframes showImage{
    to{
        bottom: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border-radius: 0;
    }
}

.carousel.next .thumbnail .item:nth-last-child(1){
    overflow: hidden;
    animation: showThumbnail .5s linear 1 forwards;
}
.carousel.prev .list .item img{
    z-index: 100;
}
@keyframes showThumbnail{
    from{
        width: 0;
        opacity: 0;
    }
}
.carousel.next .thumbnail{
    animation: effectNext .5s linear 1 forwards;
}

@keyframes effectNext{
    from{
        transform: translateX(150px);
    }
}



.carousel .time{
    position: absolute;
    z-index: 1000;
    width: 0%;
    height: 3px;
    background-color: #000000;
    left: 0;
    top: 0;
}

.carousel.next .time,
.carousel.prev .time{
    animation: runningTime 3s linear 1 forwards;
}
@keyframes runningTime{
    from{ width: 100%}
    to{width: 0}
}


.carousel.prev .list .item:nth-child(2){
    z-index: 2;
}

.carousel.prev .list .item:nth-child(2) img{
    animation: outFrame 0.5s linear 1 forwards;
    position: absolute;
    bottom: 0;
    left: 0;
}
@keyframes outFrame{
    to{
        width: 150px;
        height: 220px;
        bottom: 50px;
        left: 50%;
        border-radius: 20px;
    }
}

.carousel.prev .thumbnail .item:nth-child(1){
    overflow: hidden;
    opacity: 0;
    animation: showThumbnail .5s linear 1 forwards;
}
.carousel.next .arrows button,
.carousel.prev .arrows button{
    pointer-events: none;
}
.carousel.prev .list .item:nth-child(2) .content .author,
.carousel.prev .list .item:nth-child(2) .content .title,
.carousel.prev .list .item:nth-child(2) .content .topic,
.carousel.prev .list .item:nth-child(2) .content .des,
.carousel.prev .list .item:nth-child(2) .content .buttons
{
    animation: contentOut 1.5s linear 1 forwards!important;
}

@keyframes contentOut{
    to{
        transform: translateY(-150px);
        filter: blur(20px);
        opacity: 0;
    }
}
@media screen and (max-width: 678px) {
    .carousel .list .item .content{
        padding-right: 0;
    }
    .carousel .list .item .content .title{
        font-size: 30px;
    }
}
*{
    border: 0;
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }
 
  
  body{
    height: 100%;
    font-family: 'Poppins', sans-serif;
    background: #000000;
    #credits {position: fixed; bottom: 10px; right: 10px; color: black; font-size: 12px; font-family:'Poppins', Arial, sans-serif;}
    
  }
  
  .container{
    align-items: flex-start;
    display: flex;
    min-height: 100%;
    justify-content: center;
    padding: 64px 24px;
  }
  
  .card-grid{
    display: grid;
    grid-column-gap: 24px;
    grid-row-gap: 24px;
    max-width: 1200px;
    width: 100%;
  }
  
  @media(min-width: 540px){
    .card-grid{
      grid-template-columns: repeat(2, 1fr); 
    }
  }
  
  @media(min-width: 960px){
    .card-grid{
      grid-template-columns: repeat(4, 1fr); 
    }
  }
  
  .card{
    position: relative;
  }
  
  .card:before{
    content: '';
    display: block;
    padding-bottom: 150%;
    width: 100%;
  }
  
  .background{
    background-position: center;
    background-size: cover;
    border-radius: 24px;
    bottom: 0;
    filter: brightness(0.75) saturate(1.2) 
            contrast(0.85);
    left: 0;
    position: absolute;
    right: 0;
    top: 0;
    transition: 
      filter 200ms linear,
      transform 200ms linear;
  }
  
  .card:hover .background{
    transform: scale(1.05);
    filter: none;
  }
  
  .card-grid:hover > .card:not(:hover) .background{
    filter: brightness(0.6) saturate(1)
            contrast(1.2)   blur(5px);
  }
  
  .card-grid:hover > .card:not(:hover) .content{
    filter: brightness(0.8) blur(2px);
  }
  
  .content{
    padding: 24px;
    position: absolute;
    top: 0;
  }
  
  .category{
    color: #e1e1e1;
    font-size: 0.9rem;
    margin-bottom: 8px;
    text-transform: uppercase;
  }
  
  .heading{
    color: #e1e1e1;
    font-size: 1.8rem;
  }                                         
 
  /* the center */
.latest-cars {
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 400px;
    background-color: #000000; 
    padding: 20px;
    border-radius: 30px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    margin-top: 20px;
}


.text-container {
    width: 45%;
    color: #eee; 
    font-family: 'Arial', sans-serif;
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
    font-family: Poppins;
}

.text-slide {
    display: none;
    animation: fadeIn 1s ease-in-out forwards;
}

.text-slide.active {
    display: block;
}

.text-container h2 {
    font-size: 2.5rem;
    margin: 0 0 10px;
    font-weight: bold;
}

.text-container p {
    font-size: 1.2rem;
    line-height: 1.5;
}


.image-container {
    width: 60%;
    height: 71.9vh;
    position: relative;
    overflow: hidden;
}

.image-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center right ;
    opacity: 0;
    transition: opacity 1s ease-in-out;
    border-radius: 15px;
    
}

.image-slide.active {
    opacity: 1;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}
.contact-section {
    padding: 80px 0;
    background-color: #000000;
    color: #ffffff;
    font-family: Poppins;
}

.contact-container {
    max-width: 1140px;
    margin: 0 auto;
    padding: 0 20px;
}

.contact-title {
    text-align: center;
    font-size: 2.5em;
    margin-bottom: 50px;
    font-weight: 600;
}

.contact-content {
    display: flex;
    justify-content: space-between;
    gap: 50px;
    flex-wrap: wrap;
}

.contact-info {
    flex: 1;
    min-width: 300px;
}

.info-item {
    margin-bottom: 30px;
}

.info-item h3 {
    font-size: 1.2em;
    margin-bottom: 10px;
    color: #ffffff;
}

.info-item p {
    color: #cccccc;
    line-height: 1.6;
}

.contact-form {
    flex: 1;
    min-width: 300px;
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.contact-form input,
.contact-form textarea {
    padding: 15px;
    border-radius: 5px;
    border: 1px solid #333;
    background-color: #111;
    color: #fff;
    font-family: Poppins;
}

.contact-form textarea {
    height: 150px;
    resize: vertical;
}

.contact-form button {
    padding: 15px 30px;
    background-color: #ffffff;
    color: #000000;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: 500;
    font-family: Poppins;
    transition: all 0.3s ease;
}

.contact-form button:hover {
    background-color: #cccccc;
}

@media (max-width: 768px) {
    .contact-content {
        flex-direction: column;
    }
    
    .contact-info,
    .contact-form {
        width: 100%;
    }
}
.form-message {
    margin-bottom: 15px;
    padding: 10px;
    border-radius: 4px;
    font-size: 0.9em;
}

.contact-form button:disabled {
    background-color: #cccccc;
    cursor: not-allowed;
}
</style>
</head>
<body>
    

    <div class="carousel">
        <div class="list">
            <div class="item">
                <img src="front/Jaguar F-Type.jpg">
                <div class="content">
                    <div class="author">AURA ON WHEELS</div>
                    <div class="title">JAGUAR</div>
                    <div class="topic">LUXE CARS</div>
                    <div class="des">
                    Speed like a jaguar, ride like royalty. Experience the perfect harmony of power, elegance, and innovation with Jaguar. Designed to thrill and crafted for those who demand excellence, Jaguar redefines the road with unmatched style and performance.
                    </div>
                    <div class="buttons">
                    <a href="jaguar.php">
                        <button>SEE MORE</button>
                    </a>
                    </div>
                </div>
            </div>
            <div class="item">
                <img src="front/Maserati MC20.jpg">
                <div class="content">
                    <div class="author">MASTERING AURA</div>
                    <div class="title">MASERATI</div>
                    <div class="topic">LUXE CARS</div>
                    <div class="des">
                    Roar with sophistication, drive with passion. Maserati combines Italian craftsmanship with breathtaking performance, creating cars that exude elegance and power. From the track to the road, Maserati stands as a symbol of luxury, innovation, and timeless design.
                    </div>
                    <div class="buttons">
                    <a href="maserati.php">
                        <button>SEE MORE </button>
                    </a>
                    </div>
                </div>
            </div>
            <div class="item">
                <img src="front/RR PH.jpg">
                <div class="content">
                    <div class="author">THE AURA OF LUXURY</div>
                    <div class="title">R ROYCE</div>
                    <div class="topic">LUXE CARS</div>
                    <div class="des">
                    Experience the pinnacle of opulence and craftsmanship with Rolls Royce. Designed for those who seek perfection, every detail reflects unparalleled luxury and elegance. Glide through the world in timeless style, powered by innovation and wrapped in sophistication.
                    </div>
                    <div class="buttons">
                    <a href="rollsroyce.php">
                        <button>SEE MORE</button>
                    </a>
                    </div>
                </div>
            </div>
            <div class="item">
                <img src="front/ben.jpg">
                <div class="content">
                    <div class="author">THE AURA OF EXCELLENCE</div>
                    <div class="title">BENTLEY</div>
                    <div class="topic">LUXE CARS</div>
                    <div class="des">
                    Redefine luxury with Bentley, where power meets sophistication. With an aura of excellence and timeless design, Bentley cars deliver an unparalleled driving experience. Crafted for those who seek elegance and performance, Bentley represents the ultimate in automotive luxury.
                    </div>
                    <div class="buttons">
                    <a href="bentley.php">
                        <button>SEE MORE</button>
                        </a>
                    </div>
                </div>
            </div>
            <div class="item">
                <img src="front/rrt.jpg">
                <div class="content">
                    <div class="author">THE AURA OF PERFORMANCE</div>
                    <div class="title">MASERATI</div>
                    <div class="topic">LUXE CARS</div>
                    <div class="des">
                    Embrace the aura of Italian excellence with Maserati. Known for its breathtaking performance and timeless design, Maserati offers a perfect fusion of luxury and speed. Whether on the road or the track, Maserati cars deliver a driving experience that excites the senses and exudes sophistication.
                    </div>
                    <div class="buttons">
                    <a href="maserati.php">
                        <button>SEE MORE</button>
                     </a>
                    </div>
                </div>
            </div>
            <div class="item">
                <img src="front/cad.jpg">
                <div class="content">
                    <div class="author">THE AURA OF PRESTIGE</div>
                    <div class="title">CADILLAC</div>
                    <div class="topic">LUXE CARS</div>
                    <div class="des">
                    Step into the aura of prestige with Cadillac, a name synonymous with innovation and luxury. From iconic design to cutting-edge technology, Cadillac blends performance and comfort effortlessly. Redefine your journey with elegance and power that only Cadillac can deliver.
                    </div>
                    <div class="buttons">
                    <a href="cadillac.php">
                        <button>SEE MORE</button>
                    </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="thumbnail">
            <div class="item">
                <img src="front/jaguar.jpg">
                <div class="content">
                    <div class="title">
                        JAGUAR
                    </div>
                    <div class="description">
                        Lux
                    </div>
                </div>
            </div>
            <div class="item">
                <img src="front/koenn.jpg">
                <div class="content">
                    <div class="title">
                        KOENIGSEGG
                    </div>
                    <div class="description">
                        Speed
                    </div>
                </div>
            </div>
            <div class="item">
                <img src="front/maz.jpg">
                <div class="content">
                    <div class="title">
                        MASERATI
                    </div>
                    <div class="description">
                        Class
                    </div>
                </div>
            </div>
            <div class="item">
                <img src="front/bugatti.jpg">
                <div class="content">
                    <div class="title">
                        BUGATTI
                    </div>
                    <div class="description">
                        Flash
                    </div>
                </div>
            </div>
            <div class="item">
                <img src="front/merce.jpg">
                <div class="content">
                    <div class="title">
                        MERCEDES
                    </div>
                    <div class="description">
                        Metal
                    </div>
                </div>
            </div>
            <div class="item">
                <img src="front/cad.jpg">
                <div class="content">
                    <div class="title">
                        CADILLAC
                    </div>
                    <div class="description">
                        Beast
                    </div>
                </div>
            </div>
        </div>
        

        <div class="arrows">
            <button id="prev"><</button>
            <button id="next">></button>
        </div>
       
        <div class="time"></div>
    </div>
    <section class="latest-cars">
        <div class="text-container">
            <div class="text-slide active">
                <h2>Unleashing Performance</h2>
                <p>Discover the thrill of McLaren's precision engineering and cutting-edge speed.</p>
            </div>
            <div class="text-slide">
                <h2>Bold Luxury</h2>
                <p>The Lamborghini Aventador combines extravagant style with heart-pounding performance.</p>
            </div>
            <div class="text-slide">
                <h2>Exquisite Engineering</h2>
                <p>The Pagani Huayra offers a perfect balance of design, power, and exclusivity.</p>
            </div>
            <div class="text-slide">
                <h2>Raw Power</h2>
                <p>TThe Dodge Challenger redefines muscle car performance with unrelenting force and attitude.</p>
            </div>
        </div>
    
        <div class="image-container">
            <div class="image-slide active " style="background-image: url('front/late_mclaren.jpg');"></div>
            <div class="image-slide" style="background-image: url('front/late_lambo.jpg');"></div>
            <div class="image-slide" style="background-image: url('front/late_pgani.jpg');"></div>
            <div class="image-slide" style="background-image: url('front/late_dodge.jpg');"></div>
        </div>
    </section>
    
    <section class="container">
        <div class="card-grid">
    
          <a class="card" href="#">
            <div class="background"
              style="background-image: url('front/Jaguar\ F-Type.jpg')">
            </div>
            <div class="content">
              <p class="category">Luxury</p>
              <h3 class="heading">Jaguar F-Type</h3>
            </div>
          </a>
    
          <a class="card" href="#">
            <div class="background"
              style="background-image: url('front/Koenigsegg\ Jesko.jpg')">
            </div>
            <div class="content">
              <p class="category">Hypercar</p>
              <h3 class="heading">Koenigsegg Jesko</h3>
            </div>
          </a>
    
          <a class="card" href="#">
            <div class="background"
              style="background-image: url('front/Maserati\ MC20.jpg')">
            </div>
            <div class="content">
              <p class="category">Sport</p>
              <h3 class="heading">Maserati MC20</h3>
            </div>
          </a>
    
          <a class="card" href="#">
            <div class="background"
              style="background-image: url('front/RR\ PH.jpg')">
            </div>
            <div class="content">
              <p class="category">Luxury</p>
              <h3 class="heading">Rolls Royce Phantom</h3>
            </div>
          </a>
    
          <div>
      </section>
      <section class="contact-section">
    <div class="contact-container">
        <h2 class="contact-title">Contact Us</h2>
        <div class="contact-content">
            <div class="contact-info">
                <div class="info-item">
                    <h3>Address</h3>
                    <p>123 Luxury Avenue<br>Beverly Hills, BA 90210</p>
                </div>
                <div class="info-item">
                    <h3>Phone</h3>
                    <p>+(212)654789600</p>
                </div>
                <div class="info-item">
                    <h3>Email</h3>
                    <p>iric1@aura.com</p>
                </div>
            </div>
    <form class="contact-form" id="contactForm">
    <div class="form-message"></div>
    <input type="text" id="name" name="name" placeholder="Your Name" required>
    <input type="email" id="email" name="email" placeholder="Your Email" required>
    <textarea id="message" name="message" placeholder="Your Message" required></textarea>
    <button type="submit">Send Message</button>
</form>
        </div>
    </div>
</section>
      

    <script src="app.js"></script>
    <script>
       document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const formMessage = form.querySelector('.form-message');
    const submitButton = form.querySelector('button[type="submit"]');
    
    submitButton.disabled = true;
    submitButton.textContent = 'Sending...';
    formMessage.textContent = '';
    
    const formData = new FormData(form);
    
    fetch('process_contact.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json()) 
    .then(data => {
        console.log(data); 
        if (data.status === 'success') {
            formMessage.style.color = '#4CAF50';
            formMessage.textContent = data.message;
            form.reset();
        } else {
            formMessage.style.color = '#f44336';
            formMessage.textContent = data.message || 'An error occurred. Please try again.';
        }
    })
    .catch(error => {
        formMessage.style.color = '#f44336';
        formMessage.textContent = 'An error occurred. Please try again.';
        console.error('Error:', error);
    })
    .finally(() => {
        submitButton.disabled = false;
        submitButton.textContent = 'Send Message';
    });
});
</script>
</body>
</html>