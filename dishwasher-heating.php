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
    background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7));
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

/* Additional Images Section */
.bh-additional-images {
    display: flex;
    gap: 20px;
    margin-top: 30px;
    flex-wrap: wrap;
}

.bh-image-with-caption {
    flex: 1;
    min-width: 250px;
    text-align: center;
}

.bh-image-with-caption img {
    width: 100%;
    height: auto;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    margin-bottom: 10px;
}

.bh-image-caption {
    font-size: 0.9rem;
    color: var(--gray);
    font-style: italic;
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

/* Product Grid */
.bh-products-grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 25px;
    padding: 40px 20px;
    max-width: 1900px;
    margin: 0 auto;
}

.bh-product-card {
    background: #1c1c1c;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.5);
    display: flex;
    flex-direction: column;
    width: 350px;
    transition: transform 0.3s ease;
}

.bh-product-card:hover {
    transform: translateY(-8px);
}

.bh-product-card img {
    width: 100%;
    height: 18rem;
    object-fit: contain;
    border-radius: 20px;
    margin-bottom: 15px;
}

.bh-product-card .bh-title {
    font-size: 1.2rem;
    font-weight: bold;
    margin-bottom: 10px;
    color: #fff;
}

.bh-product-card .bh-description {
    font-size: 0.95rem;
    color: #ccc;
    margin-bottom: 20px;
    flex-grow: 1;
}

.bh-product-card .bh-link {
    display: inline-block;
    background: var(--primary);
    color: white;
    padding: 12px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    transition: background 0.3s ease;
}

.bh-product-card .bh-link:hover {
    background: var(--primary-dark);
}

/* Additional Content Sections */
.bh-content-section {
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 20px;
}

.bh-content-section h2 {
    font-size: 2rem;
    margin-bottom: 20px;
    color: var(--light);
    position: relative;
    padding-bottom: 10px;
}

.bh-content-section h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 70px;
    height: 3px;
    background: var(--primary);
}

.bh-content-section p {
    margin-bottom: 20px;
    line-height: 1.7;
}

/* Responsive */
@media (max-width: 1024px) {
    .bh-product-card { width: 45%; }
    .bh-product-section { flex-direction: column; }
    .bh-additional-images { flex-direction: column; }
}

@media (max-width: 600px) {
    .bh-product-card { width: 100%; }
    .bh-hero h1 { font-size: 2.2rem; }
    .bh-content h2, .bh-content-section h2 { font-size: 1.7rem; }
}
.bh-btn {
  display: inline-block;
  margin-top: 12px;
  background: #ec6e1aff;
  color: #fff;
  padding: 8px 16px;
  border-radius: 5px;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.3s ease;
}
.bh-btn:hover {
  background: #0d7ed3;
}

.bh-connect-section {
  background-color: #000000ff;
  padding: 60px 20px;
  display: flex;
  justify-content: center;
  align-items: center;
  text-align: center;
}

/* Inner Content Box */
.bh-connect-content {
  max-width: 800px;
}

/* Heading */
.bh-connect-content h2 {
  font-size: 2rem;
  
  color: #ffffffff;
  margin-bottom: 20px;
  font-weight: 600;
}

/* Paragraph */
.bh-connect-content p {
  font-size: 1rem;
  color: #ffffffff;
  line-height: 1.6;
  margin-bottom: 30px;
}

/* Button */
.bh-connect-btn {
  display: inline-block;
  background: #fa641eff;
  color: #fff;
  padding: 10px 24px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.3s ease;
}

.bh-connect-btn:hover {
  background: #d30d0dff;
  transform: translateY(-3px);
}
</style>
</head>

<body>

<!-- Hero Section -->
<section class="bh-hero">
    <h1>DISHWASHER HEATING ELEMENT</h1>
    <p>Premium-grade heating elements for efficient dishwasher performance by Kunal Electrical Industries</p>
</section>

<!-- Image + Text Section -->
<section class="bh-product-section">
    <div class="bh-image-container">
        <img src="img/1.IMMERSION WATER HEATER/DISHWASHER HEATING ELEMENT/20250807_1933_Professional Heating Element Photo_remix_01k22bmq3nehxrk1q752begmxm.png">
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <div class="bh-content">
        <h2>Product Overview</h2>
        <p>At Kunal Electrical Industries, we create and manufacture premium-grade elements that combine efficiency with longevity. As a top Dishwasher heating element manufacturer in India, we build solutions that fit both home and industrial applications. Our elements are built to withstand extended usage, provide uniform heating, and provide flawless results. Whether for homes or large commercial kitchens, our solutions stand for quality and reliability. Being an experienced Dishwasher heating element exporter in India, we proudly serve clients across domestic and global markets with long-lasting and reliable products.</p>

        <h2>Procedure of Operation</h2>
        <p>Within a dishwasher, the Dishwasher Heating Element carries out several crucial tasks. It helps dry utensils when the cycle is over, maintains a constant temperature while washing, and heats water for thorough cleaning and sanitization. As the top dishwasher heating element supplier in India, Kunal Electrical Industries designs each component to cooperate with sensors and thermostats for secure functioning.</p>
        
        <p>The dishwasher is indispensable because of its heating element, which drives several internal processes. In this way, it does:</p>
        
        <ul>
            <li>Brings the water's temperature precisely to the right level for efficient cleaning.</li>
            <li>Keeps the temperature constant throughout the cycles of washing and rinsing.</li>
            <li>Creates regulated radiant heat to aid in the drying process.</li>
            <li>Syncs with sensors and thermostats to maximize efficiency.</li>
            <li>Maintains sanitary water temperatures, which inhibits the formation of microorganisms.</li>
        </ul>
        
        <p>The element, in short, makes sure that your dishwasher always provides utensils that are safe, clean, and ready to use.</p>
    </div>
</section>

<!-- Product Grid -->
<h2 class="bh-section-title">Our Similar Products</h2>

<div class="bh-products-grid">
    <div class="bh-product-card">
        <img src="img/1.IMMERSION WATER HEATER/DISHWASHER HEATING ELEMENT/20250807_1933_Professional Heating Element Photo_remix_01k22bmq3qe5vbv0zs1qd2753n.png"
             alt="Standard Dishwasher Heating Element">
        <div class="bh-title">Standard Dishwasher Heating Element</div>
        <p class="bh-description">Reliable heating element for residential dishwashers with uniform heat distribution and energy-efficient performance.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-product-card">
        <img src="img/1.IMMERSION WATER HEATER/DISHWASHER HEATING ELEMENT/download.jpg"
             alt="Commercial Dishwasher Heating Element">
        <div class="bh-title">Commercial Dishwasher Heating Element</div>
        <p class="bh-description">Heavy-duty heating element designed for commercial kitchens and industrial dishwashing applications.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <!-- <div class="bh-product-card">
        <img src=""
             alt="High-Efficiency Dishwasher Element">
        <div class="bh-title">BAIN MARIE HEATING ELEMENT</div>
        <p class="bh-description">A reliable heating solution made for food service equipment and commercial kitchens is the Bain Marie Heating Element. Its precise and durable engineering guarantees steady,</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div> -->
    
    
</div>

<!-- Additional Content Sections -->
<section class="bh-content-section">
    <h2>Where to Use It</h2>
    <p>There is a broad range of personal and professional uses for our heating elements. Household dishwashers work flawlessly with them, providing families with clean dishes daily. They enable hotels and restaurants to manage demanding laundry cycles with minimal downtime. Their ability to sustain continuous performance even under large loads makes them the preferred choice for industrial kitchens and catering facilities. OEMs and bespoke machine builders who want dependable, high-performance heating systems are also served by us.</p>
</section>

<section class="bh-content-section">
    <h2>Industries We Work With</h2>
    <p>With sectors that depend on trustworthy dishwashing solutions, we have developed solid connections over the years. Our goods cater to a broad clientele, ranging from small appliance manufacturers to multinational food service suppliers. And as the best Dishwasher heating element exporter in India, we serve global markets across the hospitality and industrial sectors.</p>
    
    <p>These are a few of the sectors we serve:</p>
    
    <ul>
        <li>Producers of household appliances</li>
        <li>Hotels and restaurants are part of the hospitality industry</li>
        <li>Commercial cooking facilities and catering companies</li>
        <li>Companies that supply industrial dishwashing equipment</li>
        <li>Export customers to foreign marketplaces</li>
    </ul>
</section>

<section class="bh-content-section">
    <h2>The Benefits of Working with Kunal Electrical Industries</h2>
    <p>Kunal Electrical Industries is trusted worldwide as the top Dishwasher heating element manufacturer in India. Choosing to work with Kunal Electrical Industries means deciding on dependability, quality, and experience. Our ability to meet a variety of requests stems from the fact that we are both the top manufacturer and exporter of dishwasher heating elements. Our precision-built goods are tested to meet international standards, guaranteeing unparalleled durability. Customers rely on us because we deliver on time, offer affordable prices, and provide prompt assistance. By providing value-driven solutions, we are dedicated to establishing enduring partnerships.</p>
</section>

<section class="bh-connect-section">
  <div class="bh-connect-content">
    <h2>Contact Us</h2>
    <p>The brand you can trust if you're searching for a trustworthy supplier of dishwasher heating elements in India is Kunal Electrical Industries. We offer strong and effective components for homes, commercial kitchens, and businesses. Being the best dishwasher heating element exporter in India, we also provide top-notch services to clients abroad. We can assist you with replacements, export supplies, or large orders. Get in touch with us right now to have your dishwashing systems powered by our unparalleled dependability.</p>

    <a href="contact-us.php" class="bh-connect-btn">Get a Quote</a>
  </div>
</section>

<?php include 'footer.php'; ?>