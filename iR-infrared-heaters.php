<?php include 'header.php'; ?>
<style>
:root {
    --primary: #ff3c00;
    --primary-dark: #cc2f00;
    --light: #f5f5f5;
    --gray: #ccc;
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
    background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.75));
    text-align: center;
    padding: 100px 20px;
}
.bh-hero h1 { font-size: 3rem; color: white; margin-bottom: 20px; }
.bh-hero p { font-size: 1.2rem; color: var(--gray); max-width: 700px; margin: 0 auto; }

/* Product Section */
.bh-product-section {
    display: flex; flex-wrap: wrap; gap: 40px;
    margin: 60px auto; max-width: 1200px;
    padding: 0 20px; align-items: flex-start;
}
.bh-image-container { flex: 1; min-width: 350px; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
.bh-image-container img { width: 100%; height: auto; object-fit: contain; border-radius: 20px; margin-bottom: 20px; }
.bh-btn {
  display: inline-block; margin-top: 12px; background: #ec6e1a; color: #fff;
  padding: 8px 16px; border-radius: 5px; text-decoration: none; font-weight: 500;
  transition: var(--transition);
}
.bh-btn:hover { background: #0d7ed3; }

.bh-content { flex: 1; min-width: 300px; }
.bh-content h2 {
    font-size: 2rem; margin-bottom: 15px; color: var(--light);
    position: relative; padding-bottom: 10px;
}
.bh-content h2::after {
    content: ''; position: absolute; bottom: 0; left: 0;
    width: 70px; height: 3px; background: var(--primary);
}
.bh-content p, .bh-content ul { color: var(--light); margin-bottom: 15px; }
.bh-content ul { list-style: none; margin: 15px 0; }
.bh-content ul li { margin-bottom: 10px; padding-left: 25px; position: relative; }
.bh-content ul li::before {
    content: '✓'; position: absolute; left: 0; color: var(--primary); font-weight: bold;
}

/* Section Title */
.bh-section-title {
    text-align: center; font-size: 2.3rem; margin: 40px 0 20px;
    position: relative; padding-bottom: 12px;
}
.bh-section-title::after {
    content: ''; position: absolute; bottom: 0; left: 50%;
    transform: translateX(-50%); width: 100px; height: 3px; background: var(--primary);
}

/* Product Grid */
.bh-products-grid {
    display: flex; flex-wrap: wrap; justify-content: center;
    gap: 25px; padding: 40px 20px; max-width: 1900px; margin: 0 auto;
}
.bh-product-card {
    background: #1c1c1c; border-radius: 12px; padding: 20px; text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.5); display: flex; flex-direction: column;
    width: 350px; transition: transform 0.3s ease;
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
.bh-content-section ul { list-style: none; }
.bh-content-section ul li {
    margin-bottom: 10px; padding-left: 25px; position: relative;
}
.bh-content-section ul li::before {
    content: '✓'; position: absolute; left: 0; color: var(--primary); font-weight: bold;
}

/* Contact Section */
.bh-connect-section {
  background-color: #000; padding: 60px 20px;
  display: flex; justify-content: center; align-items: center; text-align: center;
}
.bh-connect-content { max-width: 800px; }
.bh-connect-content h2 { font-size: 2rem; color: #fff; margin-bottom: 20px; font-weight: 600; }
.bh-connect-content p { font-size: 1rem; color: #fff; line-height: 1.6; margin-bottom: 30px; }
.bh-connect-btn {
  display: inline-block; background: #fa641e; color: #fff;
  padding: 10px 24px; border-radius: 6px; text-decoration: none; font-weight: 500;
  transition: all 0.3s ease;
}
.bh-connect-btn:hover { background: #d30d0d; transform: translateY(-3px); }
</style>

<body>

<!-- Hero Section -->
<section class="bh-hero">
    <h1>IR INFRARED HEATER</h1>
    <p>Smart, energy-efficient, and high-performance infrared heaters by Kunal Electrical Industries.</p>
</section>

<!-- Product Section -->
<section class="bh-product-section">
    <div class="bh-image-container">
        <img src="Product and Product categories/12.INFRARED (IR) HEATERS/MEDIUM-WAVE QUARTZ INFRARED HEATER/20250806_2117_Wire Fittings Display_remix_01k1zz74j8fscs6q1f8be45209.png" alt="IR Infrared Heater">
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-content">
        <h2>A Smarter Way to Heat</h2>
        <p>At Kunal Electrical Industries, we design IR Infrared Heaters that heat smarter and faster. Unlike conventional heaters that warm air, these heaters transfer energy directly to the material that needs it — saving time, power, and cost. As a leading IR infrared heater manufacturer in India, we bring efficiency and precision to every product.</p>

        <h2>How Our Heaters Work</h2>
        <ul>
            <li>Infrared element emits radiant energy when electricity passes through</li>
            <li>Infrared waves heat objects directly, not the surrounding air</li>
            <li>Ensures energy efficiency and uniform heat output</li>
        </ul>
    </div>
</section>

<!-- Similar Products -->
<h2 class="bh-section-title">Our Similar Products</h2>
<div class="bh-products-grid">
    <div class="bh-product-card">
        <img src="Product and Product categories/12.INFRARED (IR) HEATERS/MEDIUM-WAVE QUARTZ INFRARED HEATER/20250806_2119_Professional Lighting Setup_remix_01k1zzb69ne6pv76m5qt8q4amd.png" alt="Infrared Lamp Heater">
        <div class="bh-title">Medium-Wave Quartz Infrared Heater</div>
        <p class="bh-description">The Medium-Wave Quartz Infrared Heater provides effective heat transfer with a medium wavelength infrared, suitable for deep penetration and uniform heating processes.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-product-card">
        <img src="Product and Product categories/12.INFRARED (IR) HEATERS/SHORT-WAVE QUARTZ INFRARED HEATER/20250806_2111_Infrared Heater Components_remix_01k1zywe9de9cb485gbt06yrbb.png" alt="IR Tube Heater">
        <div class="bh-title"> Short-Wave Quartz Infrared Heater</div>
        <p class="bh-description">The Short-Wave Quartz Infrared Heater produces strong, high-heat temperatures for those applications that require quick heating. Due to its short infrared wavelength,</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-product-card">
        <img src="Product and Product categories/12.INFRARED (IR) HEATERS/SHORT-WAVE QUARTZ INFRARED HEATER/20250806_2114_Professional Light Fixtures Display_remix_01k1zz1kvhfjnse8ahy1nwv1se.png" alt="Ceramic Heater">
        <div class="bh-title">CERAMIC INFRARED HEATER</div>
        <p class="bh-description"> Due to its short infrared wavelength, it causes instant surface heating and is ideal for fast curing, welding, and industrial heating .</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
</div>

<!-- Info Sections -->
<section class="bh-content-section">
    <h2>Where You'll See Them In Practice</h2>
    <ul>
        <li>Industrial drying of paints, coatings, and adhesives</li>
        <li>Plastic shaping and thermoforming processes</li>
        <li>Food processing and packaging</li>
        <li>Greenhouses and climate-controlled environments</li>
    </ul>
</section>

<section class="bh-content-section">
    <h2>Our Commitment to Quality</h2>
    <p>Each IR infrared heater is built under strict inspection and international standards. From raw material selection to final performance testing, we ensure safety, reliability, and endurance under tough industrial conditions.</p>
</section>

<section class="bh-content-section">
    <h2>Easy Installation and Maintenance</h2>
    <p>Our heaters are simple to install and require minimal maintenance. With clear setup guidance, they ensure smooth, long-term performance without frequent servicing or downtime.</p>
</section>

<section class="bh-content-section">
    <h2>Industries We Powered With Heat</h2>
    <ul>
        <li>Automobile manufacturing and workshops</li>
        <li>Textile and garment processing</li>
        <li>Food production and packaging</li>
        <li>Plastic molding and thermoforming</li>
        <li>Pharmaceutical and chemical industries</li>
    </ul>
</section>

<section class="bh-content-section">
    <h2>Why Our Heaters Stand Out</h2>
    <ul>
        <li>Faster heating response than conventional heaters</li>
        <li>Lower power consumption and operating costs</li>
        <li>Uniform heating for consistent quality</li>
        <li>Eco-friendly with reduced heat loss</li>
    </ul>
</section>

<!-- Contact Section -->
<section class="bh-connect-section">
  <div class="bh-connect-content">
    <h2>Get in Touch With Us</h2>
    <p>If you're looking for the best IR Infrared Heater exporter in India, Kunal Electrical Industries is your trusted partner. We provide customized heating solutions for factories, workshops, and commercial spaces. Contact us today to discuss your heating needs.</p>
    <a href="contact-us.php" class="bh-connect-btn">Contact Us</a>
  </div>
</section>

<?php include 'footer.php'; ?>
