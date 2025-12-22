<?php include 'header.php'; ?>
<style>
:root {
    --primary: #e63946;
    --primary-dark: #c1121f;
    --light: #f5f5f5;
    --gray: #ddd;
    --transition: all 0.3s ease;
}
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #000;
    color: var(--light);
    line-height: 1.6;
}
.bh-hero {
    background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7));
    text-align: center;
    padding: 100px 20px;
}
.bh-hero h1 { font-size: 3rem; margin-bottom: 20px; color: white; }
.bh-hero p { font-size: 1.2rem; max-width: 700px; margin: 0 auto; color: var(--gray); }
.bh-product-section {
    display: flex; flex-wrap: wrap; gap: 40px; margin: 60px auto;
    padding: 0 20px; max-width: 1200px; align-items: flex-start;
}
.bh-image-container { flex: 1; min-width: 350px; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
.bh-image-container img { width: 100%; height: auto; object-fit: contain; border-radius: 20px; margin-bottom: 20px; }
.bh-content { flex: 1; min-width: 300px; }
.bh-content h2 {
    font-size: 2rem; margin-bottom: 15px; color: var(--light); position: relative; padding-bottom: 10px;
}
.bh-content h2::after {
    content: ''; position: absolute; bottom: 0; left: 0; width: 70px; height: 3px; background: var(--primary);
}
.bh-content p, .bh-content ul { color: var(--light); margin-bottom: 15px; }
.bh-content ul { list-style: none; margin: 15px 0; }
.bh-content ul li {
    margin-bottom: 10px; padding-left: 25px; position: relative;
}
.bh-content ul li::before {
    content: '✓'; position: absolute; left: 0; color: var(--primary); font-weight: bold;
}
.bh-section-title {
    text-align: center; font-size: 2.3rem; margin: 40px 0 20px; position: relative; padding-bottom: 12px;
}
.bh-section-title::after {
    content: ''; position: absolute; bottom: 0; left: 50%; transform: translateX(-50%);
    width: 100px; height: 3px; background: var(--primary);
}
.bh-products-grid {
    display: flex; flex-wrap: wrap; justify-content: center; gap: 25px; padding: 40px 20px;
    max-width: 1900px; margin: 0 auto;
}
.bh-product-card {
    background: #1c1c1c; border-radius: 12px; padding: 20px; text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.5); display: flex; flex-direction: column; width: 350px;
    transition: transform 0.3s ease;
}
.bh-product-card:hover { transform: translateY(-8px); }
.bh-product-card img {
    width: 100%; height: 18rem; object-fit: contain; border-radius: 20px; margin-bottom: 15px;
}
.bh-product-card .bh-title { font-size: 1.2rem; font-weight: bold; margin-bottom: 10px; color: #fff; }
.bh-product-card .bh-description { font-size: 0.95rem; color: #ccc; margin-bottom: 20px; flex-grow: 1; }
.bh-product-card .bh-link {
    display: inline-block; background: var(--primary); color: white; padding: 12px;
    border-radius: 6px; text-decoration: none; font-weight: 600; transition: background 0.3s ease;
}
.bh-product-card .bh-link:hover { background: var(--primary-dark); }
.bh-content-section { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
.bh-content-section h2 {
    font-size: 2rem; margin-bottom: 20px; color: var(--light); position: relative; padding-bottom: 10px;
}
.bh-content-section h2::after {
    content: ''; position: absolute; bottom: 0; left: 0; width: 70px; height: 3px; background: var(--primary);
}
.bh-content-section p { margin-bottom: 20px; line-height: 1.7; }
.bh-btn {
  display: inline-block; margin-top: 12px; background: #ec6e1aff; color: #fff;
  padding: 8px 16px; border-radius: 5px; text-decoration: none; font-weight: 500;
  transition: all 0.3s ease;
}
.bh-btn:hover { background: #0d7ed3; }
.bh-connect-section {
  background-color: #000; padding: 60px 20px; display: flex;
  justify-content: center; align-items: center; text-align: center;
}
.bh-connect-content { max-width: 800px; }
.bh-connect-content h2 { font-size: 2rem; color: #fff; margin-bottom: 20px; font-weight: 600; }
.bh-connect-content p { font-size: 1rem; color: #fff; line-height: 1.6; margin-bottom: 30px; }
.bh-connect-btn {
  display: inline-block; background: #fa641e; color: #fff; padding: 10px 24px;
  border-radius: 6px; text-decoration: none; font-weight: 500; transition: all 0.3s ease;
}
.bh-connect-btn:hover { background: #d30d0d; transform: translateY(-3px); }
</style>
</head>

<body>

<!-- Hero Section -->
<section class="bh-hero">
    <h1>THERMOCOUPLE SENSOR</h1>
    <p>Fast, durable, and dependable temperature sensing for critical industrial applications.</p>
</section>

<!-- Image + Text Section -->
<section class="bh-product-section">
    <div class="bh-image-container">
        <img src="Product and Product categories/11.THERMOCOUPLES/J-TYPE K-TYPE THERMOCOUPLES/20250806_2100_Professional Thermocouple Setup_remix_01k1zy7ppzfbwtq9pj1z2tztrs.png" alt="Thermocouple Sensor">
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-content">
        <h2>A Fast and Realistic Look at Thermocouple Sensors</h2>
        <p>Thermocouple sensors are the unsung heroes of industrial temperature monitoring—they are fast, durable, and dependable even under the hardest situations. From furnaces to food lines, they provide exact measurements to help you control quality and reduce downtime.</p>
        <p>As the best thermocouple sensor manufacturer in India, we design for consistency, endurance, and ease of integration, supported by extensive manufacturing experience and a strong focus on precision and reliability.</p>

        <h2>How Our Thermocouple Sensors Function</h2>
        <ul>
            <li>When two dissimilar metal wires are heated, they form a “hot junction,” generating a measurable voltage.</li>
            <li>The voltage varies predictably with temperature, allowing for precise conversion to degrees.</li>
            <li>A cold junction compensates for ambient conditions to maintain accurate measurements.</li>
        </ul>
        <p>Our cable, sheath, and insulation options maintain signal integrity in vibration, moisture, or corrosion. Every thermocouple is tested and calibrated for consistent, reliable results right out of the box.</p>
    </div>
</section>

<!-- Similar Products -->
<h2 class="bh-section-title">Our Similar Products</h2>

<div class="bh-products-grid">
    <div class="bh-product-card">
        <img src="Product and Product categories/11.THERMOCOUPLES/J-TYPE K-TYPE THERMOCOUPLES/20250806_2103_Professional Wire Setup_remix_01k1zycxnef4pvcrvmzxs52mb9.png" alt="Type K Thermocouple">
        <div class="bh-title">Type K Thermocouple</div>
        <p class="bh-description">Ideal for general-purpose applications with a wide temperature range and robust performance.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-product-card">
        <img src="Product and Product categories/11.THERMOCOUPLES/J-TYPE K-TYPE THERMOCOUPLES/20250806_2108_Professional Probe Photoshoot_remix_01k1zypazmftsb6x67zakv1gfa.png" alt="Type J Thermocouple">
        <div class="bh-title">Type J Thermocouple</div>
        <p class="bh-description">Provides high accuracy and stability in low to medium temperature industrial operations.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-product-card">
        <img src="Product and Product categories/download (1).jpg" alt="Thermowell">
        <div class="bh-title">Thermowell Assembly</div>
        <p class="bh-description">Protects thermocouples from high-pressure environments, ensuring longer sensor life.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
</div>

<!-- Additional Sections -->
<section class="bh-content-section">
    <h2>Why Choose Our Thermocouple Sensors</h2>
    <p>Our sensors deliver accuracy and performance that industries can depend on. Designed to endure harsh environments and rapid temperature changes, our thermocouples ensure precise readings and long operational life.</p>
</section>

<section class="bh-content-section">
    <h2>Safety You Can Trust</h2>
    <p>Every thermocouple sensor is engineered with safety as a priority. Built-in protections prevent overheating, electrical failure, and signal degradation. You get reliable measurements that keep processes stable and operators safe.</p>
</section>

<section class="bh-content-section">
    <h2>Industries We Serve</h2>
    <ul>
        <li>Metals and foundry for furnaces, annealing, and heat treatment</li>
        <li>Chemicals and petrochemicals for corrosive and high-temperature duty</li>
        <li>Food and beverage for sanitary and temperature-controlled environments</li>
        <li>Pharmaceutical and biotech for validated, audit-ready temperature systems</li>
    </ul>
</section>

<section class="bh-connect-section">
  <div class="bh-connect-content">
    <h2>Contact Us</h2>
    <p>If you're looking for a reliable supplier of thermocouple sensors in India, Kunal Electrical Industries is your trusted partner. We provide accurate, efficient, and durable sensors for various industries worldwide.</p>
    <a href="contact-us.php" class="bh-connect-btn">Get a Quote</a>
  </div>
</section>

<?php include 'footer.php'; ?>
