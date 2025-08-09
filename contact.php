<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Contact Us - Jaipuri Nuts Co.</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f0e6; /* Consistent beige background */
            color: #333;
            margin: 0;
            padding: 0;
        }
        /* Styles for the navigation bar - moved from inline to head for better structure */
        .navbar-brand {
            text-transform: capitalize;
            font-size: x-large;
        }
        .nav-link {
            text-transform: capitalize;
        }

        .container {
            max-width: 600px;
            background-color: #fff; /* white contrast */
            margin: 50px auto;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #a67c00; /* dark beige/golden */
            margin-bottom: 30px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #7a5c00;
        }
        input[type="text"],
        input[type="email"],
        input[type="tel"],
        textarea {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 20px;
            border: 1px solid #d9cba3;
            border-radius: 6px;
            font-size: 1rem;
            color: #333;
            background-color: #fefcf7;
            resize: vertical;
        }
        textarea {
            min-height: 100px;
        }
        input[type="submit"] {
            background-color: #a67c00;
            color: white;
            border: none;
            padding: 14px 25px;
            font-size: 1.1rem;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 100%;
        }
        input[type="submit"]:hover {
            background-color: #8c6500;
        }
        .contact-info {
            margin-top: 30px;
            font-size: 0.9rem;
            color: #7a5c00;
        }
        .contact-info p {
            margin: 6px 0;
        }
    </style>
</head>
<?php
require_once('header.php');
?>

    <div class="container">
        <h1>Contact Us</h1>
        <form action="#" method="post" id="contactForm">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" placeholder="Your full name" required />

            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Your email address" required />

            <label for="phone">Phone</label>
            <input type="tel" id="phone" name="phone" placeholder="Your phone number" />

            <label for="message">Message</label>
            <textarea id="message" name="message" placeholder="Write your message here..." required></textarea>

            <input type="submit" value="Send Message" />
        </form>

        <div class="contact-info">
            <p><strong>Jaipuri Nuts Co.</strong></p>
            <p>Email: support@jaipurinuts.com</p>
            <p>Phone: +91 12345 67890</p>
            <p>13/12 Swarn Path MAnsarover Jaipur 302020</p>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
    <script>
        document.getElementById('contactForm').addEventListener('submit', function(event) {
            event.preventDefault(); 

            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const message = document.getElementById('message').value.trim();

            // Basic validation
            if (!name || !email || !message) {
                alert('Please fill in all required fields: Name, Email, and Message.');
                return;
            }

           
            const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
            if (!emailPattern.test(email)) {
                alert('Please enter a valid email address.');
                return;
            }

            alert('Thank you, ' + name + '! Your message has been sent successfully.');

            // Reset the form fields after successful submission
            this.reset();
        });
    </script>
<?php
require_once('footer.php');
?>