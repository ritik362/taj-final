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
    <h1>SILICA GLASS HEATER</h1>
    <p>High-precision radiant heat, energy-efficient and durable — by Kunal Electrical Industries</p>
</section>

<!-- Product Section -->
<section class="bh-product-section">
    <div class="bh-image-container">
        <img src="Product and Product categories/4.ALKALINE AND CHEMICAL HEATERS/GLASS HEATER/20250805_1518_Immersion Water Heaters_remix_01k1wr9m74ftsb4qt8eaxvhdfa.png" alt="Silica Glass Heater">
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-content">
        <h2>Why Do Silica Glass Heaters Matter?</h2>
        <p>Kunal Electrical Industries specializes in high-performance heating systems. Our Silica Glass Heaters are reliable, precise, and designed to deliver continuous radiant heat for industrial applications. As a leading Silica Glass Heater manufacturer and supplier in India, we ensure efficiency, longevity, and consistent performance for our clients.</p>

        <h2>The Working Principle: Heat and Clarity</h2>
        <p>These heaters employ a high-resistance wire enclosed in a silica glass tube, producing rapid infrared heat. The translucent tube allows efficient heat transfer with minimal energy loss, making them perfect for quick heating cycles and precision-required processes.</p>

        <h2>Applications</h2>
        <ul>
            <li>Paint and coatings drying and curing</li>
            <li>Laboratory and testing equipment heating</li>
            <li>Packaging and shrink-wrapping industries</li>
            <li>Plastic forming, thermoforming, and molding</li>
            <li>Medical equipment requiring constant heat</li>
        </ul>

        <h2>Key Advantages</h2>
        <ul>
            <li>Energy-efficient performance</li>
            <li>Rapid and even heat distribution</li>
            <li>Long service life with robust construction</li>
            <li>Low maintenance, saving time and cost</li>
        </ul>
    </div>
</section>

<!-- Similar Products -->
<h2 class="bh-section-title">Our Similar Products</h2>
<div class="bh-products-grid">
    <div class="bh-product-card">
        <img src="Product and Product categories/4.ALKALINE AND CHEMICAL HEATERS/GLASS HEATER/20250805_1518_Immersion Water Heaters_remix_01k1wr9m75fxd8y0chm6acxm2w.png" alt="Finned Tabular Heater">
        <div class="bh-title">Finned Tabular Heater</div>
        <p class="bh-description">High-efficiency heating solution with rapid heat transfer and long-term durability.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <!-- <div class="bh-product-card">
        <img src="Product and Product categories/4.ALKALINE AND CHEMICAL HEATERS/GLASS HEATER/ChatGPT Image Aug 5, 2025, 03_19_28 PM.png" alt="Bobbin Type Immersion Heater">
        <div class="bh-title">Bobbin Type Immersion Heater</div>
        <p class="bh-description">Compact and reliable heater suitable for liquids and industrial processes.</p>
    </div> -->

   
</div>

<!-- Info Sections -->
<section class="bh-content-section">
    <h2>Quality Standards That You Can Trust</h2>
    <p>Every Silica Glass Heater undergoes rigorous testing to ensure safety, durability, and consistent performance. As a top Silica Glass Heater exporter in India, we maintain global safety certifications and quality assurance standards.</p>
</section>

<section class="bh-content-section">
    <h2>Simple Installation and Maintenance</h2>
    <p>Our heaters are easy to install with minimal adjustments and require low maintenance. Occasional cleaning of the glass tube and checking wiring ensures optimal performance, supported by our after-sales guidance.</p>
</section>

<section class="bh-content-section">
    <h2>Industries That Depend on Us</h2>
    <ul>
        <li>Automobile manufacturing and components</li>
        <li>Food processing and packaging</li>
        <li>Electronic and electrical products</li>
        <li>Pharmaceutical and healthcare</li>
        <li>Research and testing laboratories</li>
    </ul>
</section>

<section class="bh-connect-section">
  <div class="bh-connect-content">
    <h2>Let Us Connect and Power Your Business</h2>
    <p>As a specialized Silica Glass Heater manufacturer and exporter in India, Kunal Electrical Industries delivers long-lasting, energy-efficient heating solutions. Contact us today for consultation, technical support, and reliable products that keep your processes running efficiently.</p>
    <a href="contact-us.php" class="bh-connect-btn">Get a Quote</a>
  </div>
</section>

<?php include 'footer.php'; ?>
