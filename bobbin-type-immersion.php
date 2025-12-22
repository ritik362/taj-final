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

/* Hero Section */
.bh-hero {
    background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7));
    text-align: center;
    padding: 100px 20px;
}
.bh-hero h1 { font-size: 3rem; margin-bottom: 20px; color: white; }
.bh-hero p { font-size: 1.2rem; max-width: 700px; margin: 0 auto; color: var(--gray); }

/* Product Section */
.bh-product-section {
    display: flex; flex-wrap: wrap; gap: 40px; margin: 60px auto;
    padding: 0 20px; max-width: 1200px; align-items: flex-start;
}
.bh-image-container { flex: 1; min-width: 350px; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
.bh-image-container img { width: 100%; height: auto; object-fit: contain; border-radius: 20px; margin-bottom: 20px; }
.bh-btn {
  display: inline-block; margin-top: 12px; background: #ec6e1aff; color: #fff;
  padding: 8px 16px; border-radius: 5px; text-decoration: none; font-weight: 500;
  transition: all 0.3s ease;
}
.bh-btn:hover { background: #0d7ed3; }

.bh-content { flex: 1; min-width: 300px; }
.bh-content h2 {
    font-size: 2rem; margin-bottom: 15px; color: var(--light); position: relative; padding-bottom: 10px;
}
.bh-content h2::after {
    content: ''; position: absolute; bottom: 0; left: 0; width: 70px; height: 3px; background: var(--primary);
}
.bh-content p, .bh-content ul { color: var(--light); margin-bottom: 15px; }
.bh-content ul { list-style: none; margin: 15px 0; }
.bh-content ul li { margin-bottom: 10px; padding-left: 25px; position: relative; }
.bh-content ul li::before {
    content: '✓'; position: absolute; left: 0; color: var(--primary); font-weight: bold;
}

/* Section Title */
.bh-section-title {
    text-align: center; font-size: 2.3rem; margin: 40px 0 20px; position: relative; padding-bottom: 12px;
}
.bh-section-title::after {
    content: ''; position: absolute; bottom: 0; left: 50%; transform: translateX(-50%);
    width: 100px; height: 3px; background: var(--primary);
}

/* Product Grid */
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
.bh-product-card img { width: 100%; height: 18rem; object-fit: contain; border-radius: 20px; margin-bottom: 15px; }
.bh-product-card .bh-title { font-size: 1.2rem; font-weight: bold; margin-bottom: 10px; color: #fff; }
.bh-product-card .bh-description { font-size: 0.95rem; color: #ccc; margin-bottom: 20px; flex-grow: 1; }

/* Content Sections */
.bh-content-section { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
.bh-content-section h2 {
    font-size: 2rem; margin-bottom: 20px; color: var(--light); position: relative; padding-bottom: 10px;
}
.bh-content-section h2::after {
    content: ''; position: absolute; bottom: 0; left: 0; width: 70px; height: 3px; background: var(--primary);
}
.bh-content-section p { margin-bottom: 20px; line-height: 1.7; }

/* Contact Section */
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

<body>

<!-- Hero Section -->
<section class="bh-hero">
    <h1>BOBBIN TYPE IMMERSION HEATER</h1>
    <p>Compact, efficient, and built for industrial reliability — by Kunal Electrical Industries</p>
</section>

<!-- Product Section -->
<section class="bh-product-section">
    <div class="bh-image-container">
        <img src="Product and Product categories/4.ALKALINE AND CHEMICAL HEATERS/BOBBIN-TYPE IMMERSION HEATER (IN SS AND LEAD)/ChatGPT Image Aug 5, 2025, 03_24_17 PM.png" alt="Bobbin Type Immersion Heater">
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-content">
        <h2>A Quick Look at Bobbin Type Immersion Heaters</h2>
        <p>At Kunal Electrical Industries, we take pride in designing heaters that are not only powerful but also built to last. The Bobbin Type Immersion Heater is a compact and reliable heating solution widely used across multiple industries. As a trusted Bobbin Type Immersion Heater manufacturer in India, we focus on creating products that deliver efficiency, safety, and long-term performance.</p>

        <h2>Where Can They Be Used?</h2>
        <ul>
            <li>Chemical processing facilities for heating corrosive liquids</li>
            <li>Oil industry for viscosity reduction</li>
            <li>Industrial and residential water heating systems</li>
            <li>Food and beverage production facilities</li>
            <li>Pharmaceutical manufacturing units</li>
        </ul>
        <p>Their versatility makes them a popular choice for diverse heating needs globally.</p>
    </div>
</section>

<!-- Similar Products -->
<h2 class="bh-section-title">Our Similar Products</h2>
<div class="bh-products-grid">
    <!-- <div class="bh-product-card">
        <img src="Product and Product categories/4.ALKALINE AND CHEMICAL HEATERS/ALKALINE IMMERSION HEATER/20250806_1752_Unique Metal Design_remix_01k1zkg91jfyh8xvg9fbhg320f.png" alt="Tubular Heater">
        <div class="bh-title"> Alkaline Immersion Heater</div>
        <p class="bh-description">The Alkaline Immersion Heater is specifically used for the heating of alkaline solutions in industry. Made from high-grade</p>
    </div> -->

    <div class="bh-product-card">
        <img src="Product and Product categories/4.ALKALINE AND CHEMICAL HEATERS/ALKALINE IMMERSION HEATER/20250806_1752_Unique Metal Design_remix_01k1zkg91jfyh8xvg9fbhg320f.png" alt="Flanged Heater">
        <div class="bh-title">Nickel Plated Immersion Heater</div>
        <p class="bh-description">Nickel Plated Immersion Heaters are designed to resist corrosion and provide long-lasting performance in chemical and alkaline solutions.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-product-card">
        <img src="Product and Product categories/4.ALKALINE AND CHEMICAL HEATERS/ALKALINE IMMERSION HEATER/WhatsApp Image 2025-08-05 at 3.12.47 PM.jpeg" alt="Oil Immersion Heater">
        <div class="bh-title">Electroplating Immersion Heater</div>
        <p class="bh-description">lectroplating Immersion Heaters deliver precise and consistent heating for electroplating baths. Built with high-quality materials,</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <div class="bh-product-card">
        <img src="Product and Product categories/4.ALKALINE AND CHEMICAL HEATERS/ALKALINE IMMERSION HEATER/ChatGPT Image Aug 5, 2025, 03_14_31 PM.png" alt="Oil Immersion Heater">
        <div class="bh-title">Stainless Steel Immersion Heater</div>
        <p class="bh-description">Stainless Steel Immersion Heaters are ideal for industrial liquids, offering superior corrosion resistance and reliable heating performance.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <div class="bh-product-card">
        <img src="Product and Product categories/4.ALKALINE AND CHEMICAL HEATERS/ALKALINE IMMERSION HEATER/ChatGPT Image Aug 5, 2025, 03_13_07 PM.png" alt="Oil Immersion Heater">
        <div class="bh-title">Electric Alkaline Tank Heater</div>
        <p class="bh-description">Electric Alkaline Tank Heaters are specially designed to heat alkaline solutions efficiently and safely. They provide uniform heat distribution.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
</div>

<!-- More Info Sections -->
<section class="bh-content-section">
    <h2>Why Choose Bobbin Immersion Heaters?</h2>
    <ul>
        <li>Highly energy efficient, reducing operational costs</li>
        <li>Compact and easy to install</li>
        <li>Provides quick and even heating</li>
        <li>Durable and built for harsh industrial conditions</li>
    </ul>
    <p>It’s an investment in long-term performance and efficiency.</p>
</section>

<section class="bh-content-section">
    <h2>Built-in Safety You Can Trust</h2>
    <p>Each heater features robust insulation, corrosion-resistant materials, and automatic temperature controls to prevent overheating. As the leading Bobbin Type Immersion Heater supplier in India, we design for reliability and operator safety.</p>
</section>

<section class="bh-content-section">
    <h2>Simple Installation and Maintenance</h2>
    <p>Installation is user-friendly and requires minimal technical work. Maintenance involves simple periodic checks, ensuring smooth operation and longevity. As a top exporter in India, we guarantee reliable after-sales support worldwide.</p>
</section>

<section class="bh-content-section">
    <h2>Industries That Rely on Our Heaters</h2>
    <ul>
        <li>Chemical and petrochemical facilities</li>
        <li>Food and beverage manufacturing</li>
        <li>Water purification and heating plants</li>
        <li>Pharmaceutical and biotechnology units</li>
        <li>Oil and lubricant processing industries</li>
    </ul>
</section>

<section class="bh-connect-section">
  <div class="bh-connect-content">
    <h2>Let's Connect</h2>
    <p>If you're seeking the best Bobbin Type Immersion Heater exporter in India, Kunal Electrical Industries is your reliable partner. Contact us today for product guidance, installation support, and technical assistance. Together, we build heating solutions that last.</p>
    <a href="contact-us.php" class="bh-connect-btn">Get a Quote</a>
  </div>
</section>

<?php include 'footer.php'; ?>
