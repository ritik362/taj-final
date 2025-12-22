<?php include 'header.php'; ?>
<style>
/* --- Same CSS as previous page --- */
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
.bh-content { flex: 1; min-width: 300px; }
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
.bh-content p, .bh-content ul { color: var(--light); margin-bottom: 15px; }
.bh-content ul { list-style: none; margin: 15px 0; }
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
.bh-product-card:hover { transform: translateY(-8px); }
.bh-product-card img {
    width: 100%;
    height: 18rem;
    object-fit: contain;
    border-radius: 20px;
    margin-bottom: 15px;
}
.bh-product-card .bh-title { font-size: 1.2rem; font-weight: bold; margin-bottom: 10px; color: #fff; }
.bh-product-card .bh-description { font-size: 0.95rem; color: #ccc; margin-bottom: 20px; flex-grow: 1; }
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
.bh-product-card .bh-link:hover { background: var(--primary-dark); }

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
.bh-content-section p { margin-bottom: 20px; line-height: 1.7; }

@media (max-width: 1024px) {
    .bh-product-card { width: 45%; }
    .bh-product-section { flex-direction: column; }
}
@media (max-width: 600px) {
    .bh-product-card { width: 100%; }
    .bh-hero h1 { font-size: 2.2rem; }
    .bh-content h2, .bh-content-section h2 { font-size: 1.7rem; }
}

.bh-btn {
  display: inline-block;
  margin-top: 12px;
  background: #ec6e1a;
  color: #fff;
  padding: 8px 16px;
  border-radius: 5px;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.3s ease;
}
.bh-btn:hover { background: #0d7ed3; }

.bh-connect-section {
  background-color: #000;
  padding: 60px 20px;
  display: flex;
  justify-content: center;
  align-items: center;
  text-align: center;
}
.bh-connect-content { max-width: 800px; }
.bh-connect-content h2 { font-size: 2rem; color: #fff; margin-bottom: 20px; font-weight: 600; }
.bh-connect-content p { font-size: 1rem; color: #fff; line-height: 1.6; margin-bottom: 30px; }
.bh-connect-btn {
  display: inline-block;
  background: #fa641e;
  color: #fff;
  padding: 10px 24px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.3s ease;
}
.bh-connect-btn:hover { background: #d30d0d; transform: translateY(-3px); }
</style>
</head>

<body>

<!-- Hero Section -->
<section class="bh-hero">
    <h1>ALUMINIUM CAST IN HEATER</h1>
    <p>Reliable heating with aluminum cast-in heaters by Kunal Electrical Industries</p>
</section>

<!-- Image + Text Section -->
<section class="bh-product-section">
    <div class="bh-image-container">
        <img src="Product and Product categories/8.CAST-IN HEATERS/ALUMINIUM CAST-IN HEATER/20250806_1811_Industrial Component Photoshoot_remix_01k1zmjch1fh8rq35trszgsfze.png" alt="Aluminium Cast In Heater">
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <div class="bh-content">
        <h2>Reliable Heating with Aluminum Cast-In Heaters</h2>
        <p>Kunal Electrical Industries designs and manufactures high-performance aluminum cast-in heaters that provide uniform heat and long-term durability. As the best aluminum cast-in heater manufacturer in India, we combine technical experience with high-quality materials to produce solutions that meet international requirements. Our heaters are designed to meet all of your needs, whether you're looking for energy efficiency, dependability, or simple integration into your existing system.</p>

        <h2>How Aluminum Cast Heaters Produce Results</h2>
        <p>An aluminum cast-in heater works on a simple but highly effective premise. The heating element is integrated in cast aluminum, ensuring superior heat transfer and mechanical strength. As current runs through the element, the aluminum body warms uniformly, resulting in consistent performance over long cycles. As the top Aluminium cast-in-heater provider in India, we ensure that these heaters are designed to reduce heat loss while increasing energy savings.</p>

        <ul>
            <li>Superior heat transfer and mechanical strength.</li>
            <li>Uniform heating for consistent performance.</li>
            <li>Reduced heat loss and improved efficiency.</li>
            <li>Ideal for precision-based industrial applications.</li>
        </ul>
    </div>
</section>

<h2 class="bh-section-title">Where These Heaters Can Make A Difference</h2>
<div class="bh-products-grid">
    <div class="bh-product-card">
        <img src="Product and Product categories/8.CAST-IN HEATERS/ALUMINIUM CAST-IN HEATER/20250806_1814_Sleek Metallic Surface_remix_01k1zmqj3sedasn4ys62dvnvgx.png" alt="Plastic Processing Machinery">
        <div class="bh-title">Plastic Processing Machinery</div>
        <p class="bh-description">Used for heating barrels, dies, and extruders to ensure precise temperature control.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <!-- <div class="bh-product-card">
        <img src="Product and Product categories/8.CAST-IN HEATERS/BRASS CAST-IN HEATER/20250805_1741_Industrial Brass Component_remix_01k1x0fe3xe3vsqm3d581apwcj.png" alt="Food Processing Equipment">
        <div class="bh-title"> Brass Cast-In Heater</div>
        <p class="bh-description">The Brass Cast-In Heater consists of a high-performance heating element housed in resilient brass, offering superior thermal conductivit </p>
    </div> -->
    <div class="bh-product-card">
        <img src="Product and Product categories/8.CAST-IN HEATERS/BRASS CAST-IN HEATER/20250806_1821_Unique Component Photoshoot_remix_01k1zn540herd8q6n6qh06p5bj.png" alt="Packaging Machinery">
        <div class="bh-title">Brass Immersion Heater</div>
        <p class="bh-description">Efficient and durable heater for liquids, ideal for industrial and laboratory applications.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <div class="bh-product-card">
        <img src="Product and Product categories/8.CAST-IN HEATERS/BRASS CAST-IN HEATER/20250806_1824_Professional Brass Components_remix_01k1zna02eesdr26c3t67gpd86.png" alt="Packaging Machinery">
        <div class="bh-title">Brass Cartridge Heater</div>
        <p class="bh-description"> High-performance heating solution for precise temperature control in machinery and equipment.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <!-- <div class="bh-product-card">
        <img src="Product and Product categories/8.CAST-IN HEATERS/CAST-IN-MICRO TUBULAR HEATER/20250806_1816_Professional Abstract Photography_remix_01k1zmvnc1ecytma9a2qsx0828.png" alt="Packaging Machinery">
        <div class="bh-title">Cast-In Micro Tubular Heater</div>
        <p class="bh-description">The Cast-In Micro Tubular Heater features compact size combined with high efficiency, including a corrosion-resistant casing for durability over the long term.</p>
    </div>
    <div class="bh-product-card">
        <img src="Product and Product categories/8.CAST-IN HEATERS/MINI COIL HEATER CAST-IN BRASS/20250806_1818_Professional Photoshoot Setup_remix_01k1zn0377fvkaghaq6dmtwep0.png" alt="Packaging Machinery">
        <div class="bh-title"> Mini Coil Heater Cast-In Brass</div>
        <p class="bh-description">The Mini Coil Heater Cast-In Brass provides a compact but strong heating solution in corrosion-resistant brass casing.</p>
    </div> -->
    
</div>

<section class="bh-content-section">
    <h2>Why Choose Our Aluminum Cast-In Heaters</h2>
    <ul>
        <li>Excellent durability and resistance to wear and tear.</li>
        <li>High thermal conductivity for rapid and even heating.</li>
        <li>Customizable designs for specific industrial needs.</li>
        <li>Energy-efficient operation to save long-term costs.</li>
        <li>Reliable performance in hot and low-temperature environments.</li>
    </ul>
</section>

<section class="bh-content-section">
    <h2>Commitment to Quality and Standards</h2>
    <p>Before it reaches our customers, every Aluminium cast-in heater manufactured by Kunal Electrical Industries undergoes stringent quality testing. As an experienced aluminium cast-in-heater exporter in India, we adhere to worldwide manufacturing standards and quality benchmarks.</p>
</section>

<section class="bh-content-section">
    <h2>Industries That Rely On Our Solutions</h2>
    <ul>
        <li>Plastic and rubber processing industry</li>
        <li>Food and beverage manufacturing</li>
        <li>Printing and packaging sectors</li>
        <li>Pharmaceutical and chemical plants</li>
        <li>Medical and laboratory applications</li>
        <li>Heavy industrial machinery manufacturing</li>
    </ul>
</section>

<section class="bh-connect-section">
  <div class="bh-connect-content">
    <h2>Let Us Connect and Build Together</h2>
    <p>Kunal Electrical Industries can provide you with long-lasting, dependable, and high-performance aluminum cast-in heaters. Our team is ready to offer experienced advice, tailored solutions, and heaters that bring long-term value. Contact us today to discuss your needs, and let us help you fuel your processes with unrivaled heating options.</p>
    <a href="contact-us.php" class="bh-connect-btn">Get a Quote</a>
  </div>
</section>

<?php include 'footer.php'; ?>
