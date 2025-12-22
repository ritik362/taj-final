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

    /* Image + Text Section */
    .bh-product-section {
        display: flex;
        flex-wrap: wrap;
        gap: 40px;
        margin: 60px auto;
        padding: 0 20px;
        max-width: 1200px;
        align-items: flex-start;
    }

    .bh-image-container {
        flex: 1;
        min-width: 350px;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }

    .bh-image-container img {
        width: 100%;
        height: auto;
        object-fit: contain;
        border-radius: 20px;
        margin-bottom: 20px;
    }

    .bh-content {
        flex: 1;
        min-width: 300px;
    }

    .bh-content h2 {
        font-size: 2rem;
        margin-bottom: 15px;
        color: var(--light);
        position: relative;
        padding-bottom: 10px;
    }

    .bh-content h2::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 70px;
        height: 3px;
        background: var(--primary);
    }

    .bh-content p,
    .bh-content ul {
        color: var(--light);
        margin-bottom: 15px;
    }

    .bh-content ul {
        list-style: none;
        margin: 15px 0;
    }

    .bh-content ul li {
        margin-bottom: 10px;
        padding-left: 25px;
        position: relative;
    }

    .bh-content ul li::before {
        content: '✓';
        position: absolute;
        left: 0;
        color: var(--primary);
        font-weight: bold;
    }

    /* Section Title */
    .bh-section-title {
        text-align: center;
        font-size: 2.3rem;
        margin: 40px 0 20px;
        position: relative;
        padding-bottom: 12px;
    }

    .bh-section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 3px;
        background: var(--primary);
    }

    /* Features Grid */
    .bh-features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
        margin: 30px 0;
    }

    .bh-feature-card {
        background: linear-gradient(145deg, #1a1a1a, #222);
        padding: 25px;
        border-radius: 10px;
        border-left: 4px solid var(--primary);
    }

    .bh-feature-card h3 {
        color: var(--light);
        margin-bottom: 10px;
        font-size: 1.3rem;
    }

    .bh-feature-card p {
        color: #ccc;
        margin: 0;
    }

    /* Benefits Grid */
    .bh-benefits-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin: 30px 0;
    }

    .bh-benefit-item {
        background: linear-gradient(145deg, #1a1a1a, #222);
        padding: 20px;
        border-radius: 8px;
        text-align: center;
    }

    .bh-benefit-item h4 {
        color: var(--light);
        margin-bottom: 10px;
        font-size: 1.1rem;
    }

    .bh-benefit-item p {
        color: #ccc;
        margin: 0;
        font-size: 0.9rem;
    }

    /* Contact Section */
    .bh-contact-section {
        background: linear-gradient(145deg, #1a1a1a, #222);
        padding: 60px 20px;
        text-align: center;
        margin: 60px 0;
    }

    .bh-contact-section h2 {
        font-size: 2.5rem;
        margin-bottom: 20px;
        color: var(--light);
    }

    .bh-contact-section p {
        font-size: 1.2rem;
        margin-bottom: 30px;
        color: var(--gray);
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
    }

    .bh-contact-button {
        display: inline-block;
        background: var(--primary);
        color: white;
        padding: 15px 30px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        font-size: 1.1rem;
        transition: background 0.3s ease;
    }

    .bh-contact-button:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .bh-product-section { flex-direction: column; }
    }

    @media (max-width: 600px) {
        .bh-hero h1 { font-size: 2.2rem; }
        .bh-content h2, .bh-contact-section h2 { font-size: 1.7rem; }
        .bh-features-grid, .bh-benefits-grid { grid-template-columns: 1fr; }
    }
</style>

<body>
<!-- Hero Section -->
<section class="bh-hero">
    <h1>About Kunal Electrical Industries</h1>
    <p>Leading the way in industrial heating solutions and temperature measurement equipment</p>
</section>

<!-- Image + Text Section -->
<section class="bh-product-section">
    <div class="bh-image-container">
        <img src="Product and Product categories/about-img.png" alt="Kunal Electrical Industries">
    </div>
    <div class="bh-content">
        <h2>Who We Are</h2>
        <p>At Kunal Electrical Industries, we are proud to be among the top producers, distributors, and exporters of high-end industrial heating components and temperature measuring equipment in India. With an unwavering commitment to innovation, quality, and customer satisfaction, we have built a solid reputation for delivering reliable products that power industries worldwide.</p>
        <p>Since our inception, we have continuously innovated to meet the evolving needs of diverse sectors, including plastic processing, packaging, food, pharmaceuticals, chemicals, and textiles. Our goal is to provide efficient, durable, and custom-built heating systems that drive performance.</p>
    </div>
</section>

<!-- What We Do Section -->
<section class="bh-content-section">
    <h2>What We Do</h2>
    <p>We offer a wide range of heating solutions tailored for industrial needs, from compact pencil cartridge heaters to robust porcelain heaters, high-performance oil immersion heaters, thermocouple sensors, and efficient ceramic infrared heaters.</p>
    <p>Every product is crafted using cutting-edge technology, rigorously tested, and customized to meet specific customer requirements by our team of skilled engineers and technicians.</p>
</section>

<!-- Mission and Vision Section -->
<section class="bh-content-section">
    <h2>Our Mission & Vision</h2>
    <div class="bh-features-grid">
        <div class="bh-feature-card">
            <h3>Our Mission</h3>
            <p>To deliver dependable, efficient, and personalized industrial heating solutions while prioritizing innovation, quality, and client satisfaction.</p>
        </div>
        <div class="bh-feature-card">
            <h3>Our Vision</h3>
            <p>To be a globally recognized, trusted brand in industrial heating technology, renowned for precision, reliability, and long-term value.</p>
        </div>
    </div>
</section>

<!-- Strengths Section -->
<section class="bh-content-section">
    <h2>Our Strengths</h2>
    <div class="bh-benefits-grid">
        <div class="bh-benefit-item">
            <h4>Internal Production Facility</h4>
            <p>State-of-the-art manufacturing capabilities ensuring top-notch quality.</p>
        </div>
        <div class="bh-benefit-item">
            <h4>ISO-Level Quality Assurance</h4>
            <p>Adherence to international quality standards for reliable products.</p>
        </div>
        <div class="bh-benefit-item">
            <h4>Personalized Engineering</h4>
            <p>Tailored design and engineering support for unique requirements.</p>
        </div>
        <div class="bh-benefit-item">
            <h4>On-Time Delivery</h4>
            <p>Timely production and delivery at competitive prices.</p>
        </div>
        <div class="bh-benefit-item">
            <h4>Customer-Focused Approach</h4>
            <p>Prioritizing client needs and satisfaction in every project.</p>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="bh-content-section">
    <h2>Why Choose Us</h2>
    <div class="bh-benefits-grid">
        <div class="bh-benefit-item">
            <h4>Reliable Producer & Exporter</h4>
            <p>Proven expertise in delivering industrial heating solutions globally.</p>
        </div>
        <div class="bh-benefit-item">
            <h4>Tailored Solutions</h4>
            <p>Custom-designed heaters to meet your specific requirements.</p>
        </div>
        <div class="bh-benefit-item">
            <h4>Quality Assurance</h4>
            <p>Dependable, durable, and safety-tested products you can trust.</p>
        </div>
        <div class="bh-benefit-item">
            <h4>Broad Product Range</h4>
            <p>Comprehensive solutions, from thermocouples to porcelain heaters.</p>
        </div>
        <div class="bh-benefit-item">
            <h4>Prompt Delivery</h4>
            <p>Fast production, timely delivery, and dedicated support.</p>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="bh-contact-section">
    <h2>Get in Touch</h2>
    <p>Looking for reliable industrial heating solutions? As a leading industrial heating manufacturer and exporter in India, we’re here to power your business with customized, high-quality products. Contact us today to discuss your needs.</p>
    <a href="#" class="bh-contact-button">Contact Us Today</a>
</section>

<?php include 'footer.php'; ?>
