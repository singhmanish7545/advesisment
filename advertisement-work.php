<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
 <meta name="description" content="Professional advertisement production services including TV ads, movie casting ads, VFX, sound recording, and graphic design. Get high-quality media solutions for your business.">
 <meta name="keywords" content="advertisement production, TV ads, movie casting ads, VFX, sound recording, graphic design, media services, video production">
    
<title>advertisement | Services</title>
<!-- Stylesheets -->
<link href="css/bootstrap.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<link href="css/responsive.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

<link rel="shortcut icon" href="images/favicon.png" type="image/x-icon">
<link rel="icon" href="images/favicon.png" type="image/x-icon">

<!-- Responsive -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

<style>
/* Modal Styles */
.service-modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.8);
    overflow-y: auto;
}

.modal-content {
    background-color: #fff;
    margin: 5% auto;
    padding: 30px;
    border-radius: 5px;
    width: 80%;
    max-width: 700px;
    position: relative;
    animation: modalopen 0.5s;
}

@keyframes modalopen {
    from {opacity: 0; transform: translateY(-50px)}
    to {opacity: 1; transform: translateY(0)}
}

.close {
    position: absolute;
    right: 20px;
    top: 10px;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    color: #333;
}

.modal-body {
    padding: 20px 0;
}

.modal-body ul {
    margin: 15px 0;
    padding-left: 20px;
}

.modal-body li {
    margin-bottom: 8px;
    line-height: 1.6;
}

.service-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-top: 40px;
}

.service-card {
    background: #fff;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    text-align: center;
    cursor: pointer;
}

.service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.service-icon {
    font-size: 40px;
    margin-bottom: 15px;
    color: #ee6916;
}

.service-title {
    font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
    font-size: 18px;
    margin-bottom: 10px;
    color: #333;
}

.service-desc {
    font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
    font-size: 14px;
    color: #666;
    margin-bottom: 15px;
}

.learn-more-btn {
    background: #ee6916;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 4px;
    cursor: pointer;
    font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
    transition: background 0.3s;
}

.learn-more-btn:hover {
    background: #ee6916;
}

@media (max-width: 992px) {
    .service-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 576px) {
    .service-grid {
        grid-template-columns: 1fr;
    }
    
    .modal-content {
        width: 95%;
        padding: 20px;
    }
}
</style>
</head>

<body class="hidden-bar-wrapper">

<div class="page-wrapper">
 	
    <!-- Preloader -->
    <div class="preloader">
		<span></span>
	</div>
 	
 	<!-- Main Header -->
    <?php include 'header.php'; ?>
    <!-- End Main Header -->
	
	<!-- Sidebar Cart Item -->
	<div class="xs-sidebar-group info-group">
		<div class="xs-overlay xs-bg-black"></div>
		<div class="xs-sidebar-widget">
			<div class="sidebar-widget-container">
				<div class="widget-heading">
					<a href="#" class="close-side-widget">
						X
					</a>
				</div>
				<div class="sidebar-textwidget">
					
					<!-- Sidebar Info Content -->
					<div class="sidebar-info-contents">
						<div class="content-inner">
							
							<div class="content-box">
								<h5>About Us</h5>
								<p class="text">TV advertisement video editing is the process of assembling, trimming, and enhancing video content to create a short, engaging commercial for television. It includes selecting the best shots, adding background music, voiceovers, text, special effects, transitions, and ensuring the video fits the required duration (usually 15–60 seconds). The goal is to deliver a clear, persuasive message that captures viewers' attention and promotes a brand, product, or service effectively.</p>
								<a href="./contact.php" class="theme-btn btn-style-one"><span class="txt">Consultation</span></a>
							</div>
							<div class="contact-info">
								<h5>Contact Info</h5>
								<ul class="list-style-one">
									<li><span class="icon fa fa-location-arrow"></span>Moti Chowk,Arya Nagar Khagaul Patna-801105</li>
									<li><span class="icon fa fa-phone"></span>8252138442</li>
									<li><span class="icon fa fa-envelope"></span>maac.himanshu@gmail.comm</li>
									<li><span class="icon fa fa-clock-o"></span>Week Days: 09.00 to 18.00 Sunday: Closed</li>
								</ul>
							</div>
							<!-- Social Box -->
							<ul class="social-box">
								<li><a href="https://www.facebook.com/" class="fa fa-facebook-f"></a></li>
								<li><a href="https://www.twitter.com/" class="fa fa-twitter"></a></li>
								<li><a href="https://dribbble.com/" class="fa fa-dribbble"></a></li>
								<li><a href="https://www.linkedin.com/" class="fa fa-linkedin"></a></li>
							</ul>
						</div>
					</div>
					
				</div>
			</div>
		</div>
	</div>
	<!-- END sidebar widget item -->
	<!-- Page Title -->
    <section class="page-title" style="background-image: url(images/background/9.jpg)">
        <div class="auto-container">
			<h2>Services</h2>
			<ul class="bread-crumb clearfix">
				<li><a href="index.html">Home</a></li>
				<li>Services</li>
			</ul>
        </div>
    </section>
    <!--End Page Title-->
	
	<!-- Services Section -->
	<section class="services-page-section" style="padding: 60px 0;">
        <div class="auto-container">
            <!-- Sec Title -->
            <div class="sec-title centered">
                <div class="separator"></div>
                <h2 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:35px;">Our Advertisement & Media Services</h2>
                <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:18px; margin-top:15px;">
                    Comprehensive media solutions for all your advertising and production needs
                </p>
            </div>
            <!-- End Sec Title -->
            
            <!-- Services Grid -->
            <div class="service-grid">
                <!-- Service 1 -->
                <div class="service-card" onclick="openModal('companyModal')">
                    <div class="service-icon">
                        <i class="fa fa-building"></i>
                    </div>
                    <h3 class="service-title">Company & Plant TV Ads</h3>
                    <p class="service-desc">Professional small TV advertisement production for companies and industrial plants</p>
                    <div class="button-row">
                        <button class="price-btn">Price: ₹15,000</button>
                       <a href="./payment.php"> <button class="buy-now-btn">Buy Now</button></a>
                    </div>
                </div>
                
                <!-- Service 2 -->
                <div class="service-card" onclick="openModal('movieModal')">
                    <div class="service-icon">
                        <i class="fa fa-film"></i>
                    </div>
                    <h3 class="service-title">Movie Casting Ads</h3>
                    <p class="service-desc">Professional advertisement production for movie casting calls and promotions</p>
                    <div class="button-row">
                        <button class="price-btn">Price: ₹12,500</button>
                        <a href="./payment.php"> <button class="buy-now-btn">Buy Now</button></a>
                    </div>
                </div>
                
                <!-- Service 3 -->
                <div class="service-card" onclick="openModal('vfxModal')">
                    <div class="service-icon">
                        <i class="fa fa-magic"></i>
                    </div>
                    <h3 class="service-title">VFX & After Effects</h3>
                    <p class="service-desc">High-quality visual effects and Adobe After Effects work for your projects</p>
                    <div class="button-row">
                        <button class="price-btn">Price: ₹18,000</button>
                        <a href="./payment.php"> <button class="buy-now-btn">Buy Now</button></a>
                    </div>
                </div>
                
                <!-- Service 4 -->
                <div class="service-card" onclick="openModal('soundModal')">
                    <div class="service-icon">
                        <i class="fa fa-music"></i>
                    </div>
                    <h3 class="service-title">Sound Studio Recording</h3>
                    <p class="service-desc">Professional audio recording and sound production services</p>
                    <div class="button-row">
                        <button class="price-btn">Price: ₹10,000</button>
                        <a href="./payment.php"> <button class="buy-now-btn">Buy Now</button></a>
                    </div>
                </div>
                
                <!-- Service 5 -->
                <div class="service-card" onclick="openModal('graphicsModal')">
                    <div class="service-icon">
                        <i class="fa fa-image"></i>
                    </div>
                    <h3 class="service-title">Poster/Template Graphics</h3>
                    <p class="service-desc">Creative graphic design for posters, templates and marketing materials</p>
                    <div class="button-row">
                        <button class="price-btn">Price: ₹8,000</button>
                        <a href="./payment.php"> <button class="buy-now-btn">Buy Now</button></a>
                    </div>
                </div>
                
                <!-- Service 6 -->
                <div class="service-card" onclick="openModal('albumVideoModal')">
                    <div class="service-icon">
                        <i class="fa fa-video"></i>
                    </div>
                    <h3 class="service-title">Album Video Designing</h3>
                    <p class="service-desc">Professional video production for music albums and entertainment</p>
                    <div class="button-row">
                        <button class="price-btn">Price: ₹20,000</button>
                        <a href="./payment.php"> <button class="buy-now-btn">Buy Now</button></a>
                    </div>
                </div>
                
                <!-- Service 7 -->
                <div class="service-card" onclick="openModal('albumPhotoModal')">
                    <div class="service-icon">
                        <i class="fa fa-camera"></i>
                    </div>
                    <h3 class="service-title">Album Photo Designing</h3>
                    <p class="service-desc">High-quality photo editing and album design services</p>
                    <div class="button-row">
                        <button class="price-btn">Price: ₹7,500</button>
                        <a href="./payment.php"> <button class="buy-now-btn">Buy Now</button></a>
                    </div>
                </div>
                
                <!-- Service 8 -->
                <div class="service-card" onclick="openModal('cameraModal')">
                    <div class="service-icon">
                        <i class="fa fa-video-camera"></i>
                    </div>
                    <h3 class="service-title">Camera Recording</h3>
                    <p class="service-desc">Professional camera recording and lab work in computer</p>
                    <div class="button-row">
                        <button class="price-btn">Price: ₹25,000</button>
                        <a href="./payment.php"> <button class="buy-now-btn">Buy Now</button></a>
                    </div>
                </div>
                
                <!-- Service 9 -->
                <div class="service-card" onclick="openModal('schoolModal')">
                    <div class="service-icon">
                        <i class="fa fa-graduation-cap"></i>
                    </div>
                    <h3 class="service-title">School Programs</h3>
                    <p class="service-desc">Video working and editing for school events and programs</p>
                    <div class="button-row">
                        <button class="price-btn">Price: ₹15,000</button>
                        <a href="./payment.php"> <button class="buy-now-btn">Buy Now</button></a>
                    </div>
                </div>
                
                <!-- Service 10 -->
                <div class="service-card" onclick="openModal('sareeModal')">
                    <div class="service-icon">
                        <i class="fa fa-shopping-bag"></i>
                    </div>
                    <h3 class="service-title">Shop Saree Video Ads</h3>
                    <p class="service-desc">TV advertisement production for saree shops and boutiques</p>
                    <div class="button-row">
                        <button class="price-btn">Price: ₹12,000</button>
                        <a href="./payment.php"> <button class="buy-now-btn">Buy Now</button></a>
                    </div>
                </div>
                
                <!-- Service 11 -->
                <div class="service-card" onclick="openModal('eventModal')">
                    <div class="service-icon">
                        <i class="fa fa-calendar"></i>
                    </div>
                    <h3 class="service-title">Event Video Programs</h3>
                    <p class="service-desc">Computer lab work for dance video programs and events</p>
                    <div class="button-row">
                        <button class="price-btn">Price: ₹18,000</button>
                        <a href="./payment.php"> <button class="buy-now-btn">Buy Now</button></a>
                    </div>
                </div>
            </div>
            <!-- End Services Grid -->
        </div>
    </section>

    <style>
        .button-row {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            gap: 10px;
        }
        
        .price-btn {
            background-color: #f5f5f5;
            color: #333;
            border: 1px solid #ddd;
            padding: 8px 12px;
            border-radius: 4px;
            font-weight: bold;
            flex: 1;
            cursor: default;
        }
        
        .buy-now-btn {
            background-color: #ee6916;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            font-weight: bold;
            flex: 1;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .buy-now-btn:hover {
            background-color: #ee6916;
        }
    </style>
    <!-- End Services Section -->



    <!-- TV Sales Section -->
<section class="tv-sales-section" style="padding: 60px 0; background-color: #f9f9f9;">
    <div class="auto-container">
        <!-- Sec Title -->
        <div class="sec-title centered">
            <div class="separator"></div>
            <h2 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:35px;">Premium Television Collection</h2>
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px; margin-top:15px;">
                Explore our exclusive range of high-quality televisions for your home entertainment
            </p>
        </div>
        <!-- End Sec Title -->
        
        <!-- TV Grid -->
        <div class="tv-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px; margin-top: 40px;">
            
            <!-- TV 1 -->
            <div class="tv-card" style="background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: all 0.3s ease;">
                <div class="tv-image" style="height: 200px; overflow: hidden;">
                    <img src="./images/sony.webp" alt="Sony Bravia 4K" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="tv-content" style="padding: 20px;">
                    <h3 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:18px; margin-bottom: 10px; color: #333;">Sony Bravia 4K Android TV</h3>
                    <ul style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px; color: #666; margin-bottom: 15px; padding-left: 20px;">
                        <li>55-inch 4K Ultra HD Display</li>
                        <li>Google Android TV</li>
                        <li>Dolby Vision & Atmos</li>
                        <li>X1 4K Processor</li>
                    </ul>
                    <div class="tv-price" style="font-size: 22px; font-weight: bold; color: #ee6916; margin: 15px 0; text-align: center; font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">
                        ₹64,999
                    </div>
                    <div class="button-row" style="display: flex; gap: 10px;">
                        <a href="./payment.php" class="theme-btn btn-style-one" style="flex: 1; text-align: center; padding: 10px;">Buy Now</a>
                        <a href="./contact.php" class="theme-btn btn-style-two" style="flex: 1; text-align: center; padding: 10px;">Contact Us</a>
                    </div>
                </div>
            </div>
            
            <!-- TV 2 -->
            <div class="tv-card" style="background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: all 0.3s ease;">
                <div class="tv-image" style="height: 200px; overflow: hidden;">
                    <img src="./images/lg.jpg" alt="LG OLED" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="tv-content" style="padding: 20px;">
                    <h3 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:18px; margin-bottom: 10px; color: #333;">LG OLED C1 Series</h3>
                    <ul style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px; color: #666; margin-bottom: 15px; padding-left: 20px;">
                        <li>65-inch OLED 4K Display</li>
                        <li>α9 Gen4 AI Processor</li>
                        <li>Dolby Vision IQ & Atmos</li>
                        <li>WebOS Smart TV</li>
                    </ul>
                    <div class="tv-price" style="font-size: 22px; font-weight: bold; color: #ee6916; margin: 15px 0; text-align: center; font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">
                        ₹1,29,990
                    </div>
                    <div class="button-row" style="display: flex; gap: 10px;">
                        <a href="./payment.php" class="theme-btn btn-style-one" style="flex: 1; text-align: center; padding: 10px;">Buy Now</a>
                        <a href="./contact.php" class="theme-btn btn-style-two" style="flex: 1; text-align: center; padding: 10px;">Contact Us</a>
                    </div>
                </div>
            </div>
            
            <!-- TV 3 -->
            <div class="tv-card" style="background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: all 0.3s ease;">
                <div class="tv-image" style="height: 200px; overflow: hidden;">
                    <img src="./images/samsung.jpeg" alt="Samsung QLED" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="tv-content" style="padding: 20px;">
                    <h3 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:18px; margin-bottom: 10px; color: #333;">Samsung QLED Q80A</h3>
                    <ul style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px; color: #666; margin-bottom: 15px; padding-left: 20px;">
                        <li>50-inch QLED 4K Display</li>
                        <li>Quantum Processor 4K</li>
                        <li>Dual LED & Object Tracking Sound</li>
                        <li>Tizen Smart TV</li>
                    </ul>
                    <div class="tv-price" style="font-size: 22px; font-weight: bold; color: #ee6916; margin: 15px 0; text-align: center; font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">
                        ₹72,999
                    </div>
                    <div class="button-row" style="display: flex; gap: 10px;">
                        <a href="./payment.php" class="theme-btn btn-style-one" style="flex: 1; text-align: center; padding: 10px;">Buy Now</a>
                        <a href="./contact.php" class="theme-btn btn-style-two" style="flex: 1; text-align: center; padding: 10px;">Contact Us</a>
                    </div>
                </div>
            </div>
            
            <!-- TV 4 -->
            <div class="tv-card" style="background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: all 0.3s ease;">
                <div class="tv-image" style="height: 200px; overflow: hidden;">
                    <img src="./images/oneplus.jpeg" alt="OnePlus TV" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="tv-content" style="padding: 20px;">
                    <h3 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:18px; margin-bottom: 10px; color: #333;">OnePlus U1S Series</h3>
                    <ul style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px; color: #666; margin-bottom: 15px; padding-left: 20px;">
                        <li>43-inch Ultra HD Display</li>
                        <li>Gamma Engine</li>
                        <li>Dolby Audio</li>
                        <li>Android TV</li>
                    </ul>
                    <div class="tv-price" style="font-size: 22px; font-weight: bold; color: #ee6916; margin: 15px 0; text-align: center; font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">
                        ₹32,999
                    </div>
                    <div class="button-row" style="display: flex; gap: 10px;">
                        <a href="./payment.php" class="theme-btn btn-style-one" style="flex: 1; text-align: center; padding: 10px;">Buy Now</a>
                        <a href="./contact.php" class="theme-btn btn-style-two" style="flex: 1; text-align: center; padding: 10px;">Contact Us</a>
                    </div>
                </div>
            </div>
            
            <!-- TV 5 -->
            <div class="tv-card" style="background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: all 0.3s ease;">
                <div class="tv-image" style="height: 200px; overflow: hidden;">
                    <img src="./images/redmi.jpg" alt="Mi TV" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="tv-content" style="padding: 20px;">
                    <h3 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:18px; margin-bottom: 10px; color: #333;">Xiaomi Mi 5X Series</h3>
                    <ul style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px; color: #666; margin-bottom: 15px; padding-left: 20px;">
                        <li>55-inch Ultra HD Display</li>
                        <li>PatchWall 3.0</li>
                        <li>Dolby Vision & DTS-HD</li>
                        <li>20W Speakers</li>
                    </ul>
                    <div class="tv-price" style="font-size: 22px; font-weight: bold; color: #ee6916; margin: 15px 0; text-align: center; font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">
                        ₹39,999
                    </div>
                    <div class="button-row" style="display: flex; gap: 10px;">
                        <a href="./payment.php" class="theme-btn btn-style-one" style="flex: 1; text-align: center; padding: 10px;">Buy Now</a>
                        <a href="./contact.php" class="theme-btn btn-style-two" style="flex: 1; text-align: center; padding: 10px;">Contact Us</a>
                    </div>
                </div>
            </div>
            
            <!-- TV 6 -->
            <div class="tv-card" style="background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1); transition: all 0.3s ease;">
                <div class="tv-image" style="height: 200px; overflow: hidden;">
                    <img src="./images/panasonic.jpg" alt="Panasonic 4K" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="tv-content" style="padding: 20px;">
                    <h3 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:18px; margin-bottom: 10px; color: #333;">Panasonic TH-65HX650DX</h3>
                    <ul style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px; color: #666; margin-bottom: 15px; padding-left: 20px;">
                        <li>65-inch 4K Ultra HD Display</li>
                        <li>Hexa Chroma Drive</li>
                        <li>Dolby Vision & Atmos</li>
                        <li>My Home Screen 5.0</li>
                    </ul>
                    <div class="tv-price" style="font-size: 22px; font-weight: bold; color: #ee6916; margin: 15px 0; text-align: center; font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">
                        ₹79,990
                    </div>
                    <div class="button-row" style="display: flex; gap: 10px;">
                        <a href="./payment.php" class="theme-btn btn-style-one" style="flex: 1; text-align: center; padding: 10px;">Buy Now</a>
                        <a href="./contact.php" class="theme-btn btn-style-two" style="flex: 1; text-align: center; padding: 10px;">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- End TV Grid -->
    </div>
</section>
<!-- End TV Sales Section -->

<style>
    /* Button Styles */
    .theme-btn {
        display: inline-block;
        padding: 10px 20px;
        text-decoration: none;
        font-weight: bold;
        border-radius: 25px;
        transition: all 0.3s ease;
        margin: 5px;
        text-align: center;
        font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
        font-size: 16px;
    }
    
    .btn-style-one {
        background-color: #4CAF50;
        color: white;
        border: 2px solid #4CAF50;
    }
    
    .btn-style-two {
        background-color: #2196F3;
        color: white;
        border: 2px solid #2196F3;
    }
    
    .btn-style-one:hover {
        background-color: white;
        color: #4CAF50;
    }
    
    .btn-style-two:hover {
        background-color: white;
        color: #2196F3;
    }
    
    /* TV Card Hover Effect */
    .tv-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }
    
    /* Responsive Grid */
    @media (max-width: 1200px) {
        .tv-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (max-width: 768px) {
        .tv-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
	
	<!-- Faq Section -->
	<section class="faq-section" style="background-image: url(images/background/4.jpg)">
		<div class="auto-container">
			<div class="row clearfix">
				<!-- Accordion Column -->
				<div class="accordion-column col-lg-5 col-md-12 col-sm-12">
					<div class="inner-column">
						<div class="sec-title">
							<div class="separator"></div>
							<h3 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:20px;">Why Choose Our Professional <br> Media Services</h3>
						</div>
						
						<!-- Accordian Box -->
						<ul class="accordion-box">
							<!--Block-->
							<li class="accordion block">
								<div class="acc-btn"><div class="icon-outer"><span class="icon icon-plus fa fa-plus"></span> <span class="icon icon-minus fa fa-minus"></span></div>Professional Quality Production</div>
								<div class="acc-content">
									<div class="content">
										<div class="text">We use state-of-the-art equipment and professional techniques to deliver high-quality advertisement videos, graphics, and sound production that will make your brand stand out.</div>
									</div>
								</div>
							</li>

							<!--Block-->
							<li class="accordion block active-block">
								<div class="acc-btn active"><div class="icon-outer"><span class="icon icon-plus fa fa-plus"></span> <span class="icon icon-minus fa fa-minus"></span></div>End-to-End Service Solutions</div>
								<div class="acc-content current">
									<div class="content">
										<div class="text">From concept development to final delivery, we handle all aspects of your media projects including scripting, shooting, editing, VFX, sound design, and distribution - all under one roof.</div>
									</div>
								</div>
							</li>
							
							<!--Block-->
							<li class="accordion block">
								<div class="acc-btn"><div class="icon-outer"><span class="icon icon-plus fa fa-plus"></span> <span class="icon icon-minus fa fa-minus"></span></div>Customized Packages for All Budgets</div>
								<div class="acc-content">
									<div class="content">
										<div class="text">Whether you're a small business or a large corporation, we offer flexible pricing and service packages tailored to meet your specific needs and budget requirements.</div>
									</div>
								</div>
							</li>
							
							<!--Block-->
							<li class="accordion block">
								<div class="acc-btn"><div class="icon-outer"><span class="icon icon-plus fa fa-plus"></span> <span class="icon icon-minus fa fa-minus"></span></div>Fast Turnaround Without Compromising Quality</div>
								<div class="acc-content">
									<div class="content">
										<div class="text">Our experienced team and streamlined processes ensure quick project completion times while maintaining the highest standards of quality in all our deliverables.</div>
									</div>
								</div>
							</li>
						</ul>
					</div>
				</div>
				
				<!-- Image Column -->
				<div class="image-column col-lg-7 col-md-12 col-sm-12">
					<div class="inner-column wow fadeInRight" data-wow-delay="0ms" data-wow-duration="1500ms">
						<div class="pattern-layer" style="background-image: url(images/resource/faq-pattern.png)"></div>
						<div class="image">
							<img src="images/resource/faq.png" alt="Professional media production team working">
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- End Faq Section -->
	
	<!-- Main Footer -->
    <?php include 'footer.php'; ?>
	<!-- End Main Footer -->
</div>
<!--End pagewrapper-->

<!-- Search Popup -->
<div class="search-popup">
	<div class="color-layer"></div>
	<button class="close-search"><span class="fa fa-arrow-up"></span></button>
	<form method="post" action="blog.html">
		<div class="form-group">
			<input type="search" name="search-field" value="" placeholder="Search Here" required="">
			<button type="submit"><i class="fa fa-search"></i></button>
		</div>
	</form>
</div>
<!-- End Header Search -->

<!-- Scroll To Top -->
<div class="scroll-to-top scroll-to-target" data-target="html"><span class="fa fa-arrow-up"></span></div>

<!-- All Service Modals -->
<!-- Company & Plant TV Ads Modal -->
<div id="companyModal" class="service-modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('companyModal')">&times;</span>
        <h3 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">Company & Plant TV Ads</h3>
        <div class="modal-body">
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">We specialize in creating professional TV advertisements for companies and industrial plants. Our services include:</p>
            <ul style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">
                <li>Concept development and scripting tailored to your business</li>
                <li>Professional filming on location at your facility</li>
                <li>High-quality editing and post-production</li>
                <li>Custom voice-over and sound design</li>
                <li>Multiple versions optimized for different platforms</li>
                <li>Showcase of your products, services, and facilities</li>
                <li>Highlighting company values and unique selling points</li>
                <li>Professional talent coordination if needed</li>
                <li>Motion graphics and text animations</li>
                <li>Color grading for visual consistency</li>
            </ul>
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">Our team will work closely with you to create ads that effectively showcase your business and attract customers.</p>
            <button class="theme-btn" onclick="closeModal('companyModal')">Close</button>
        </div>
    </div>
</div>

<!-- Movie Casting Ads Modal -->
<div id="movieModal" class="service-modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('movieModal')">&times;</span>
        <h3 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">Movie Casting Ads</h3>
        <div class="modal-body">
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">Professional advertisement production for movie casting calls and promotions. We offer:</p>
            <ul style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">
                <li>Casting call video production with professional direction</li>
                <li>Movie promotion trailers and teasers</li>
                <li>Actor portfolio videos and showreels</li>
                <li>Behind-the-scenes footage editing</li>
                <li>Social media campaign videos</li>
                <li>Character introduction videos</li>
                <li>Audition process documentation</li>
                <li>Director's vision presentation videos</li>
                <li>Film festival submission edits</li>
                <li>Investor pitch videos</li>
            </ul>
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">Let us help you attract the right talent and audience for your film project.</p>
            <button class="theme-btn" onclick="closeModal('movieModal')">Close</button>
        </div>
    </div>
</div>

<!-- VFX & After Effects Modal -->
<div id="vfxModal" class="service-modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('vfxModal')">&times;</span>
        <h3 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">VFX & After Effects</h3>
        <div class="modal-body">
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">Our VFX and Adobe After Effects services include:</p>
            <ul style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">
                <li>Motion graphics and animation for commercials</li>
                <li>Visual effects compositing for films</li>
                <li>Green screen keying and background replacement</li>
                <li>3D animation and modeling integration</li>
                <li>Special effects for films and advertisements</li>
                <li>Title sequences and lower thirds</li>
                <li>Particle effects and simulations</li>
                <li>Digital set extensions</li>
                <li>Color correction and grading</li>
                <li>Rotoscoping and object removal</li>
            </ul>
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">We use industry-standard software to create stunning visual effects that enhance your production.</p>
            <button class="theme-btn" onclick="closeModal('vfxModal')">Close</button>
        </div>
    </div>
</div>

<!-- Sound Studio Recording Modal -->
<div id="soundModal" class="service-modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('soundModal')">&times;</span>
        <h3 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">Sound Studio Recording</h3>
        <div class="modal-body">
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">Professional audio recording and sound production services:</p>
            <ul style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">
                <li>Voice-over recording for commercials and films</li>
                <li>Music recording and production</li>
                <li>Sound effects creation and editing</li>
                <li>Audio post-production for video</li>
                <li>Dialogue cleaning and enhancement</li>
                <li>Audio book recording</li>
                <li>Podcast production</li>
                <li>Jingle creation</li>
                <li>Sound design for multimedia</li>
                <li>Audio restoration services</li>
            </ul>
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">Our state-of-the-art studio ensures crystal clear audio quality for all your projects.</p>
            <button class="theme-btn" onclick="closeModal('soundModal')">Close</button>
        </div>
    </div>
</div>

<!-- Poster/Template Graphics Modal -->
<div id="graphicsModal" class="service-modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('graphicsModal')">&times;</span>
        <h3 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">Poster/Template Graphics</h3>
        <div class="modal-body">
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">Creative graphic design services:</p>
            <ul style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">
                <li>Movie and event poster design</li>
                <li>Marketing collateral templates</li>
                <li>Social media graphics</li>
                <li>Brochure and flyer design</li>
                <li>Logo and branding materials</li>
                <li>Business card design</li>
                <li>Book and album cover design</li>
                <li>Infographic creation</li>
                <li>Print-ready file preparation</li>
                <li>Digital advertising banners</li>
            </ul>
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">We create visually striking designs that communicate your message effectively.</p>
            <button class="theme-btn" onclick="closeModal('graphicsModal')">Close</button>
        </div>
    </div>
</div>

<!-- Album Video Designing Modal -->
<div id="albumVideoModal" class="service-modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('albumVideoModal')">&times;</span>
        <h3 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">Album Video Designing</h3>
        <div class="modal-body">
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">Professional video production for music albums:</p>
            <ul style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">
                <li>Music video production</li>
                <li>Lyric video creation</li>
                <li>Album teaser videos</li>
                <li>Behind-the-scenes footage</li>
                <li>Artist profile videos</li>
                <li>Concert footage editing</li>
                <li>Visualizer creation</li>
                <li>Album trailer production</li>
                <li>Social media video content</li>
                <li>Live session videos</li>
            </ul>
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">We help artists showcase their music through compelling visual content.</p>
            <button class="theme-btn" onclick="closeModal('albumVideoModal')">Close</button>
        </div>
    </div>
</div>

<!-- Album Photo Designing Modal -->
<div id="albumPhotoModal" class="service-modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('albumPhotoModal')">&times;</span>
        <h3 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">Album Photo Designing</h3>
        <div class="modal-body">
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">High-quality photo editing and album design services:</p>
            <ul style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">
                <li>Photo album layout design</li>
                <li>Professional photo retouching</li>
                <li>Color correction and enhancement</li>
                <li>Background removal and replacement</li>
                <li>Photo montage creation</li>
                <li>Digital painting effects</li>
                <li>Photo restoration</li>
                <li>Wedding album design</li>
                <li>Portfolio book design</li>
                <li>Print preparation</li>
            </ul>
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">We transform your photos into beautiful, professional-quality albums.</p>
            <button class="theme-btn" onclick="closeModal('albumPhotoModal')">Close</button>
        </div>
    </div>
</div>

<!-- Camera Recording Modal -->
<div id="cameraModal" class="service-modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('cameraModal')">&times;</span>
        <h3 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">Camera Recording</h3>
        <div class="modal-body">
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">Professional camera recording services:</p>
            <ul style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">
                <li>Multi-camera studio recording</li>
                <li>Location filming</li>
                <li>Interview setup and recording</li>
                <li>Event coverage</li>
                <li>Product videography</li>
                <li>Green screen filming</li>
                <li>Slow motion and time-lapse</li>
                <li>Drone videography</li>
                <li>Live streaming setup</li>
                <li>Professional lighting setup</li>
            </ul>
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">We capture high-quality footage for all your production needs.</p>
            <button class="theme-btn" onclick="closeModal('cameraModal')">Close</button>
        </div>
    </div>
</div>

<!-- School Programs Modal -->
<div id="schoolModal" class="service-modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('schoolModal')">&times;</span>
        <h3 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; ">School Programs</h3>
        <div class="modal-body">
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">Video production for school events and programs:</p>
            <ul style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">
                <li>Annual day event coverage</li>
                <li>Sports day video documentation</li>
                <li>Graduation ceremony videos</li>
                <li>School promotional videos</li>
                <li>Class project video assistance</li>
                <li>Teacher training videos</li>
                <li>Student performance recordings</li>
                <li>School documentary production</li>
                <li>Virtual tour videos</li>
                <li>Alumni event coverage</li>
            </ul> 
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">We help schools preserve and showcase their special moments professionally.</p>
            <button class="theme-btn" onclick="closeModal('schoolModal')">Close</button>
        </div>
    </div>
</div>

<!-- Shop Saree Video Ads Modal -->
<div id="sareeModal" class="service-modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('sareeModal')">&times;</span>
        <h3 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">Shop Saree Video Ads</h3>
        <div class="modal-body">
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">TV advertisement production for saree shops and boutiques:</p>
            <ul style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">
                <li>Product showcase videos</li>
                <li>Seasonal collection promotions</li>
                <li>Fashion show coverage</li>
                <li>Model shoot coordination</li>
                <li>Store tour videos</li>
                <li>Discount campaign ads</li>
                <li>Fabric and design close-ups</li>
                <li>Draping style demonstrations</li>
                <li>Customer testimonial videos</li>
                <li>Social media fashion clips</li>
            </ul>
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">We create visually appealing ads that highlight your saree collections effectively.</p>
            <button class="theme-btn" onclick="closeModal('sareeModal')">Close</button>
        </div>
    </div>
</div>

<!-- Event Video Programs Modal -->
<div id="eventModal" class="service-modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('eventModal')">&times;</span>
        <h3 style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:17px;">Event Video Programs</h3>
        <div class="modal-body">
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;">Computer lab work for dance video programs and events:</p>
            <ul style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif; font-size:16px;">
                <li>Dance performance editing</li>
                <li>Cultural event coverage</li>
                <li>Stage show multi-camera editing</li>
                <li>Performance highlight reels</li>
                <li>Audition tape preparation</li>
                <li>Choreography demonstration videos</li>
                <li>Dance competition coverage</li>
                <li>Music synchronization</li>
                <li>Special effects for dance videos</li>
                <li>DVD authoring for events</li>
            </ul>
            <p style="font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;font-size:16px;">We help capture and present your events in the most engaging way.</p>
            <button class="theme-btn" onclick="closeModal('eventModal')">Close</button>
        </div>
    </div>
</div>

<script src="js/jquery.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
<script src="js/jquery.fancybox.js"></script>
<script src="js/appear.js"></script>
<script src="js/parallax.min.js"></script>
<script src="js/tilt.jquery.min.js"></script>
<script src="js/jquery.paroller.min.js"></script>
<script src="js/owl.js"></script>
<script src="js/wow.js"></script>
<script src="js/nav-tool.js"></script>
<script src="js/jquery-ui.js"></script>
<script src="js/script.js"></script>

<script>
// Modal functions
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'block';
    document.body.style.overflow = 'hidden'; // Prevent scrolling
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
    document.body.style.overflow = 'auto'; // Re-enable scrolling
}

// Close modal when clicking outside content
window.onclick = function(event) {
    if (event.target.className === 'service-modal') {
        event.target.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}
</script>

<!--[if lt IE 9]><script src="https://cdnjs.cloudflare.com/ajax/libs/html5shiv/3.7.3/html5shiv.js"></script><![endif]-->
<!--[if lt IE 9]><script src="js/respond.js"></script><![endif]-->

</body>
</html>