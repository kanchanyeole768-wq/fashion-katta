<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Fashion Katta</title>
  <link rel="stylesheet" href="contact-style.css">
</head>
<body>
  <!-- Header Section -->
  <header>
    <div class="logo">
      <h1>Fashion Katta</h1>
      <p>Your Ultimate Fashion Destination</p>
    </div>
  </header>

  <!-- Contact Section -->
  <section class="contact-section">
    <h2>Contact Us</h2>
    <p>If you have any questions or need assistance, feel free to get in touch with us. We'd love to hear from you!</p>

    <div class="contact-container">
      <!-- Contact Form -->
      <div class="contact-form">
        <h3>Send Us a Message</h3>
        <form action="submit_contact_form.php" method="POST">
          <label for="name">Your Name:</label>
          <input type="text" id="name" name="name" required placeholder="Enter your full name">
          
          <label for="email">Your Email:</label>
          <input type="email" id="email" name="email" required placeholder="Enter your email address">
          
          <label for="message">Your Message:</label>
          <textarea id="message" name="message" required placeholder="Write your message here" rows="5"></textarea>
          
          <button type="submit">Send Message</button>
        </form>
      </div>

      <!-- Contact Information -->
      <div class="contact-info">
        <h3>Our Contact Details</h3>
        <ul>
          <li><strong>Phone:</strong> +1 (555) 123-4567</li>
          <li><strong>Email:</strong> contact@fashionkatta.com</li>
          <li><strong>Address:</strong> 123 Fashion Street, City, State, ZIP</li>
        </ul>
      </div>
    </div>

    <!-- Google Maps Location -->
    <div class="map-container">
      <h3>Find Us Here</h3>
      <iframe src="https://www.google.com/maps/embed?pb=..." width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>
  </section>

  <!-- Footer Section -->
</body>
</html>
