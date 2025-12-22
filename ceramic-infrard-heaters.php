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
    <h1>CERAMIC INFRARED HEATER</h1>
    <p>Precision, energy-efficient heating solutions by Kunal Electrical Industries</p>
</section>

<!-- Product Section -->
<section class="bh-product-section">
    <div class="bh-image-container">
        <img src="img/12.INFRARED (IR) HEATERS/CERAMIC SEALED INFRARED HEATER/20250806_2122_Technical Wires Display_remix_01k1zzgk88fwptb2maev79wmpq.png" alt="Ceramic Infrared Heater">
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-content">
        <h2>An Introduction to Ceramic Infrared Heaters</h2>
        <p>The Ceramic Infrared Heater is a highly efficient heating option for industrial and commercial use. Its advanced ceramic technology ensures precise heating, saving both time and energy. As the top Ceramic Infrared Heater manufacturer in India, we provide durable products that meet high-performance standards and operate reliably under continuous heavy-duty use.</p>

        <h2>How an Infrared Ceramic Heater Operates</h2>
        <ul>
            <li>Electric current heats the resistance coil embedded in ceramic, emitting infrared radiation</li>
            <li>Infrared radiation heats materials directly, minimizing energy loss</li>
            <li>Ensures highly regulated, efficient, and fast heating</li>
        </ul>
    </div>
</section>

<!-- Similar Products -->
<h2 class="bh-section-title">Our Similar Products</h2>
<div class="bh-products-grid">
    <div class="bh-product-card">
        <img src="img/12.INFRARED (IR) HEATERS/CERAMIC SEALED INFRARED HEATER/20250806_2126_Elegant Wiring Setup_remix_01k1zzqzq3eb49n5gzz1y2ea1r.png" alt="High Efficiency Infrared Heater">
        <div class="bh-title">HIGH EFFICIENCY CERAMIC HEATER</div>
        <p class="bh-description">Provides rapid and uniform heating, ideal for precise industrial processes.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <!-- <div class="bh-product-card">
        <img src="Product and Product categories/12.INFRARED (IR) HEATERS/CERAMIC SEALED INFRARED HEATER/red_infrared_element-250x250.webp" alt="Industrial Ceramic Heater">
        <div class="bh-title">INDUSTRIAL CERAMIC HEATER</div>
        <p class="bh-description">Durable and energy-efficient heating solution for continuous heavy-duty applications.</p>
    </div> -->

    <div class="bh-product-card">
        <img src="Product and Product categories/12.INFRARED (IR) HEATERS/CERAMIC SEALED INFRARED HEATER/square-flat-solid-element-ceramic-infrared-heaters-500x500.webp" alt="Bobbin Type Heater">
        <div class="bh-title">BOBBIN TYPE IMMERSION HEATER</div>
        <p class="bh-description">Reliable industrial heating for viscous liquids and heavy-duty applications.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    
</div>

<!-- More Info Sections -->
<!-- <section class="bh-content-section">
    <h2>Uses for Ceramic Infrared Heaters</h2>
    <ul>
        <li>Vacuum, thermal, and plastic forming techniques</li>
        <li>Drying coatings, adhesives, paints, and inks</li>
        <li>Food processing and packaging industries</li>
        <li>Paper and textile drying applications</li>
        <li>Medical and laboratory equipment heating</li>
        <li>Automobile and electrical components processing</li>
    </ul>
</section>

<section class="bh-content-section">
    <h2>Key Benefits</h2>
    <ul>
        <li>Rapid heating with stable temperature output</li>
        <li>Targeted heating that minimizes energy loss</li>
        <li>Long service life and reliable performance</li>
        <li>Available in multiple sizes and designs</li>
        <li>Low maintenance with reduced downtime</li>
    </ul>
</section> -->

<section class="bh-content-section">
    <h2>Assurance of Quality and Standards</h2>
    <p>Every Ceramic Infrared Heater undergoes strict quality control to ensure durability and performance. Tested for heat delivery and long-term reliability, our heaters meet international safety and efficiency standards.</p>
</section>

<section class="bh-content-section">
    <h2>Features for Safety</h2>
    <ul>
        <li>Ceramic structure that is shockproof</li>
        <li>Thermal insulation to reduce excessive heat</li>
        <li>Uniform heat distribution prevents hot spots</li>
        <li>Designed to run continuously and safely</li>
        <li>Durable against wear, damage, and voltage fluctuations</li>
    </ul>
</section>

<section class="bh-content-section">
    <h2>Industries That We Serve</h2>
    <ul>
        <li>Plastics and Packaging</li>
        <li>Automotive and Aerospace</li>
        <li>Electronics and Electricals</li>
        <li>Food and Beverage Processing</li>
        <li>Printing, Coatings, and Textiles</li>
        <li>Medical and Laboratory Applications</li>
    </ul>
</section>

<section class="bh-connect-section">
  <div class="bh-connect-content">
    <h2>Get in Touch</h2>
    <p>For long-lasting, efficient Ceramic Infrared Heaters, Kunal Electrical Industries is your trusted supplier and exporter. Contact us today for expert guidance, technical support, and a solution tailored to your industry’s needs.</p>
    <a href="contact-us.php" class="bh-connect-btn">Get a Quote</a>
  </div>
</section>

<?php include 'footer.php'; ?>
