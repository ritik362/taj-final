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
    <h1>FINNED STRIP HEATER</h1>
    <p>Reliable, efficient, and built for industrial excellence — by Kunal Electrical Industries</p>
</section>

<!-- Product Section -->
<section class="bh-product-section">
    <div class="bh-image-container">
        <img src="Product and Product categories/2.STRIP HEATER/FINNED STRIP HEATER/20250805_1441_Metal Heat Sink_remix_01k1wp5x8afnk9f643aqk126sq.png" alt="Finned Strip Heater">
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-content">
        <h2>Finned Strip Heaters Provide Reliable Heating Solutions</h2>
        <p>A Finned Strip Heater is designed to provide steady, reliable heat across diverse industrial processes. 
           Kunal Electrical Industries understands the importance of efficiency and durability in manufacturing operations. 
           Whether you require heat for drying, baking, or controlled environments, our heaters are built to deliver dependable performance. 
           As a trusted <b>Finned Strip Heater supplier in India</b>, we ensure solutions that perfectly meet your needs.</p>

        <h2>How Finned Strip Heaters Work</h2>
        <p>The heater’s finned design increases surface area for optimal heat transfer. When electricity passes through 
           the resistance element, heat is produced and evenly distributed through the fins — allowing effective 
           convection and conduction heating. As the top <b>Finned Strip Heater exporter in India</b>, we ensure each unit performs 
           with precision even in the toughest industrial environments.</p>
    </div>
</section>

<!-- Similar Products -->
<h2 class="bh-section-title">Our Similar Products</h2>
<div class="bh-products-grid">
    <div class="bh-product-card">
        <img src="Product and Product categories/2.STRIP HEATER/FINNED STRIP HEATER/ChatGPT Image Aug 5, 2025, 02_41_24 PM.png" alt="Strip Heater">
        <div class="bh-title">Strip Heater</div>
        <p class="bh-description">A simple, durable heating element ideal for flat surfaces and air heating applications.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
        
    </div>

    <div class="bh-product-card">
        <img src="Product and Product categories/2.STRIP HEATER/FINNED STRIP HEATER/ChatGPT Image Aug 5, 2025, 02_43_06 PM.png" alt="Finned Air Heater">
        <div class="bh-title">Finned Air Heater</div>
        <p class="bh-description">Designed to heat moving air efficiently, ensuring uniform temperature control in ducts and chambers.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <!-- <div class="bh-product-card">
        <img src="Product and Product categories/2.STRIP HEATER/CERAMIC STRIP HEATER/20250806_2134_Professional Heater Element Diagram_remix_01k2005703erkan86vxf86ann9.png" alt="Finned Tubular Heater">
        <div class="bh-title">CERAMIC STRIP HEATER</div>
        <p class="bh-description">A portable and effective heating option for quick and even heat distribution is the Ceramic Strip Heater. Its superior thermal conductivity, durability.</p>
    </div> -->
    
    <div class="bh-product-card">
        <img src="Product and Product categories/2.STRIP HEATER/CERAMIC STRIP HEATER/ChatGPT Image Aug 5, 2025, 02_35_57 PM.png" alt="Finned Tubular Heater">
        <div class="bh-title">CERAMIC PLATE HEATER</div>
        <p class="bh-description">Ceramic Plate Heaters provide uniform heat distribution and are ideal for high-temperature applications.They are durable, energy-efficient, and designed for long-lasting industrial use.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <div class="bh-product-card">
        <img src="Product and Product categories/2.STRIP HEATER/CERAMIC STRIP HEATER/heaterlogix_ceramic_strip_heater_drawing.jpg" alt="Finned Tubular Heater">
        <div class="bh-title">ALUMINIUM STRIP HEATER</div>
        <p class="bh-description">Aluminium Strip Heaters offer fast and efficient heating with excellent thermal conductivity.
Commonly used in ovens, dryers, and machinery where consistent surface heating is required.</p>
<a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <div class="bh-product-card">
        <img src="Product and Product categories/2.STRIP HEATER/CERAMIC STRIP HEATER/WhatsApp Image 2025-08-05 at 2.35.26 PM.jpeg" alt="Finned Tubular Heater">
        <div class="bh-title">CAST STRIP HEATERR</div>
        <p class="bh-description">Cast Strip Heaters are built from solid aluminum or bronze casting, ensuring superior heat transfer.Perfect for heavy-duty industrial environments requiring stable and reliable heating.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <div class="bh-product-card">
        <img src="Product and Product categories/2.STRIP HEATER/MICA STRIP HEATER/20250805_1412_Mica Strip Heater_simple_compose_01k1wmh412fgvb1sr8wqwdehcx.png" alt="Finned Tubular Heater">
        <div class="bh-title">MICA PLATE HEATER</div>
        <p class="bh-description">Mica Plate Heaters provide even surface heating with excellent heat transfer efficiency.
            Ideal for industrial presses, packaging machines</p>
            <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <div class="bh-product-card">
        <img src="Product and Product categories/2.STRIP HEATER/MICA STRIP HEATER/ChatGPT Image Aug 5, 2025, 02_13_55 PM.png" alt="Finned Tubular Heater">
        <div class="bh-title">MICA FLAT HEATER</div>
        <p class="bh-description">Mica Flat Heaters are compact, efficient, and designed for applications where flat surface heating is needed.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <div class="bh-product-card">
        <img src="Product and Product categories/2.STRIP HEATER/MICA STRIP HEATER/ChatGPT Image Aug 5, 2025, 02_16_56 PM.png" alt="Finned Tubular Heater">
        <div class="bh-title">MICA AIR HEATER</div>
        <p class="bh-description">Mica Air Heaters are built for fast and uniform air heating in ducts or chambers They are energy-efficient and perfect for drying systems, air handling units, and process heating.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
</div>

<!-- More Info Sections -->
<section class="bh-content-section">
    <h2>Why Choose Our Finned Strip Heaters?</h2>
    <ul>
        <li>High heat transfer efficiency due to finned design</li>
        <li>Durable construction for long operational life</li>
        <li>Uniform heating enhances process performance</li>
        <li>Easy to install and integrate with existing systems</li>
        <li>Low maintenance and cost-effective operation</li>
    </ul>
</section>

<section class="bh-content-section">
    <h2>Where You'll Find Them in Practice</h2>
    <ul>
        <li>Industrial drying and baking ovens</li>
        <li>Air heating ducts, chambers, and machinery</li>
        <li>Plastic processing and shaping units</li>
        <li>Food processing and packaging facilities</li>
        <li>Textile drying and chemical industries</li>
    </ul>
    <p>These versatile heaters are essential for consistent heating in both light and heavy industrial applications.</p>
</section>

<section class="bh-content-section">
    <h2>Built with Quality You Can Trust</h2>
    <p>Every Finned Strip Heater undergoes strict quality checks — from material selection to performance testing. 
       As a reputed <b>Finned Strip Heater manufacturer in India</b>, Kunal Electrical Industries delivers heaters that 
       perform reliably in demanding conditions while meeting global standards.</p>
</section>

<section class="bh-content-section">
    <h2>Industries We Power</h2>
    <ul>
        <li>Food and beverage processing</li>
        <li>Plastic molding and forming</li>
        <li>Chemical and pharmaceutical production</li>
        <li>Textile manufacturing</li>
        <li>Electronics and packaging industries</li>
    </ul>
</section>

<!-- Contact Section -->
<section class="bh-connect-section">
  <div class="bh-connect-content">
    <h2>Let’s Connect and Get Started</h2>
    <p>If you're seeking the most reliable <b>Finned Strip Heater exporter in India</b>, 
       Kunal Electrical Industries is your trusted partner. 
       We offer high-quality heating solutions backed by expert support and customization options.</p>
    <a href="contact-us.php" class="bh-connect-btn">Get a Quote</a>
  </div>
</section>

<?php include 'footer.php'; ?>
