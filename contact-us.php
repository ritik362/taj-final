<?php include 'header.php'; ?>
<style>
    :root {
        --primary: #e63946;
        --primary-dark: #c1121f;
        --light: #f5f5f5;
        --gray: #ddd;
        --transition: all 0.3s ease;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #000;
        color: var(--light);
        line-height: 1.6;
    }

    /* Hero Section */
    .bh-hero {
        text-align: center;
        padding: 100px 20px;
    }
    .bh-hero h1 { font-size: 3rem; margin-bottom: 20px; color: white; }
    .bh-hero p { font-size: 1.2rem; max-width: 700px; margin: 0 auto; color: var(--gray); }

    /* Contact Section */
    .bh-contact-section {
        max-width: 1200px;
        margin: 60px auto;
        padding: 0 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 40px;
        align-items: flex-start;
    }

    .bh-contact-form {
        flex: 1;
        min-width: 300px;
        background: linear-gradient(145deg, #1a1a1a, #222);
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }

    .bh-contact-form h2 {
        font-size: 2rem;
        margin-bottom: 20px;
        color: var(--light);
        position: relative;
        padding-bottom: 10px;
    }

    .bh-contact-form h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 70px;
        height: 3px;
        background: var(--primary);
    }

    .bh-contact-form form {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .bh-contact-form input,
    .bh-contact-form textarea {
        padding: 12px;
        border: none;
        border-radius: 6px;
        background: #333;
        color: var(--light);
        font-size: 1rem;
        width: 100%;
    }

    .bh-contact-form input:focus,
    .bh-contact-form textarea:focus {
        outline: none;
        box-shadow: 0 0 5px var(--primary);
    }

    .bh-contact-form textarea {
        resize: vertical;
        min-height: 100px;
    }

    .bh-contact-form button {
        background: var(--primary);
        color: white;
        padding: 12px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        font-size: 1.1rem;
        cursor: pointer;
        transition: var(--transition);
    }

    .bh-contact-form button:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
    }

    /* Contact Info */
    .bh-contact-info {
        flex: 1;
        min-width: 300px;
    }

    .bh-contact-info h2 {
        font-size: 2rem;
        margin-bottom: 20px;
        color: var(--light);
        position: relative;
        padding-bottom: 10px;
    }

    .bh-contact-info h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 70px;
        height: 3px;
        background: var(--primary);
    }

    .bh-contact-info ul {
        list-style: none;
        margin: 15px 0;
    }

    .bh-contact-info ul li {
        margin-bottom: 15px;
        padding-left: 25px;
        position: relative;
        font-size: 1.1rem;
    }

    .bh-contact-info ul li::before {
        content: '✓';
        position: absolute;
        left: 0;
        color: var(--primary);
        font-weight: bold;
    }

    /* Location Section */
    .bh-location-section {
        max-width: 1200px;
        margin: 60px auto;
        padding: 0 20px;
    }

    .bh-location-section h2 {
        font-size: 2rem;
        margin-bottom: 20px;
        color: var(--light);
        position: relative;
        padding-bottom: 10px;
        text-align: center;
    }

    .bh-location-section h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 70px;
        height: 3px;
        background: var(--primary);
    }

    .bh-map-container {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        margin-top: 20px;
    }

    .bh-map-container iframe {
        width: 100%;
        height: 400px;
        border: none;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .bh-contact-section {
            flex-direction: column;
        }
    }

    @media (max-width: 600px) {
        .bh-hero h1 { font-size: 2.2rem; }
        .bh-contact-form h2, .bh-contact-info h2, .bh-location-section h2 { font-size: 1.7rem; }
        .bh-map-container iframe { height: 300px; }
    }
</style>

<body>
<!-- Hero Section -->
<section class="bh-hero">
    <h1>Contact Us</h1>
    <p>Reach out to Kunal Electrical Industries for top-quality industrial heating solutions</p>
</section>

<!-- Contact Form and Info Section -->
<section class="bh-contact-section">
    <div class="bh-contact-form">
        <h2>Get in Touch</h2>
        <form action="submit_contact.php" method="POST">
            <input type="text" name="name" placeholder="Your Name" required>
            <input type="email" name="email" placeholder="Your Email" required>
            <input type="text" name="subject" placeholder="Subject" required>
            <textarea name="message" placeholder="Your Message" required></textarea>
            <button type="submit">Send Message</button>
        </form>
    </div>
    <div class="bh-contact-info">
        <h2>Contact Information</h2>
        <ul>
            <li><strong>Phone:</strong>  +91 8800112310</li>
            <li><strong>Email:</strong> ribco23@gmail.com</li>
            <li><strong>Address:</strong> Kunal Electrical Industries, Khasra No. 30/13/1, Gali No. 4, Master Molalla,, Libaspur, Delhi, 110042 India</li>
            <li><strong>Business Hours:</strong> Monday - Saturday, 9:00 AM - 6:00 PM</li>
        </ul>
    </div>
</section>

<!-- Location Section -->
<section class="bh-location-section">
    <h2>Our Location</h2>
    <div class="bh-map-container">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.835434509374!2d144.9537353153167!3d-37.81627977975171!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad642af0f11fd81%3A0xf0727d1b7c8b3b0!2sMelbourne%20VIC%2C%20Australia!5e0!3m2!1sen!2sus!4v1631234567890" allowfullscreen="" loading="lazy"></iframe>
    </div>
</section>

<?php include 'footer.php'; ?>
