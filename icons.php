<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accessories Page</title>
    <style>
        /* General styles for the accessories section only */
        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            background-color: #f0f0f0;
            position: relative;
        }

        /* Main container (accessories) */
        .accessories-container1 {
            display: flex;
            justify-content: space-between;
            position: fixed;
            top: 50%;
            left: 0;
            right: 0;
            transform: translateY(-50%);
            padding: 10px;
            z-index: 9999;
            pointer-events: none;
        }

        /* Left section (Mobile and WhatsApp icons) */
        .left-icons1 {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-top: 100px;
            margin-bottom: 20px;
        }

        .left-icons1 .icon-link1 {
            margin: 10px 0;
            pointer-events: all;
        }

        /* Right section (Social Media icons) */
        .right-icons1 {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            margin-top: 200px;
            margin-bottom: 20px;
        }

        .right-icons1 .icon-link1 {
            margin: 10px 0;
            pointer-events: all;
        }

        /* Circular Icons */
        .icon1 {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
        }

        /* Responsiveness */
        @media screen and (max-width: 768px) {
            .accessories-container1 {
                flex-direction: row;
                justify-content: space-between;
                padding: 10px 15px;
                top: auto;
                bottom: 20px; /* Changed from 0 to 20px to give some space from bottom */
                transform: none;
            }

            .left-icons1 {
                order: 1;
                margin-top: 30px; /* Added margin to push icons down */
                margin-bottom: 0;
                flex-direction: column; /* Keep column layout */
            }

            .right-icons1 {
                order: 2;
                margin-top: 0;
                flex-direction: column; /* Keep column layout */
            }

            .left-icons1 .icon-link1, .right-icons1 .icon-link1 {
                margin: 8px 0; /* Adjusted margin */
            }

            .icon1 {
                width: 30px;
                height: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="accessories-container1">
        <!-- Left icons (Mobile and WhatsApp) -->
        <div class="left-icons1">
            <a href="tel:+918252138442" class="icon-link1"><img src="./images/call.png" alt="Mobile Icon" class="icon1"></a>
            <a href="https://wa.me/+918252138442" class="icon-link1" target="_blank"><img src="./images/whatsapp.png" alt="WhatsApp Icon" class="icon1"></a>
        </div>
        
        <!-- Right icons (Social Media icons) -->
        <div class="right-icons1">
            <a href="https://twitter.com" class="icon-link1" target="_blank"><img src="./images/x.png" alt="Twitter Icon" class="icon1"></a>
            <a href="https://instagram.com" class="icon-link1" target="_blank"><img src="./images/insta.png" alt="Instagram Icon" class="icon1"></a>
            <a href="https://youtube.com" class="icon-link1" target="_blank"><img src="./images/yt.png" alt="YouTube Icon" class="icon1"></a>
            <a href="https://linkedin.com" class="icon-link1" target="_blank"><img src="./images/li.png" alt="LinkedIn Icon" class="icon1"></a>
        </div>
    </div>
</body>
</html>