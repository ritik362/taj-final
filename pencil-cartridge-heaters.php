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
    <h1>PENCIL CARTRIDGE HEATER</h1>
    <p>Precision, durability, and high performance by Kunal Electrical Industries</p>
</section>

<!-- Product Section -->
<section class="bh-product-section">
    <div class="bh-image-container">
        <img src="img/Pencil Cartridge Heater.png" alt="Pencil Cartridge Heater">
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-content">
        <h2>A Quick Look into Pencil Cartridge Heaters</h2>
        <p>When it comes to industrial heating, precision and durability are critical. That is exactly what our Pencil Cartridge Heaters offer. They are small, high-performance heaters that withstand harsh industrial conditions while providing precise and consistent heating. As the top Pencil Cartridge Heater manufacturer in India, we design solutions that help industries work smarter and more efficiently.</p>

        <h2>How Do These Heaters Work?</h2>
        <ul>
            <li>A resistance wire generates heat as electrical current flows through it</li>
            <li>Small size allows usage in tight or confined spaces</li>
            <li>Temperature control is precise, ideal for sensitive applications</li>
        </ul>
        <p>This efficient process ensures energy savings, long life, and consistent performance.</p>
    </div>
</section>

<!-- Similar Products -->
<h2 class="bh-section-title">Our Similar Products</h2>
<div class="bh-products-grid">
    <div class="bh-product-card">
        <img src="img/Pencil Cartridge Heater-img1.jpg" alt="Mini Cartridge Heater">
        <div class="bh-title">MINI CARTRIDGE HEATER</div>
        <p class="bh-description">Compact and durable heating solution for tight-space industrial applications.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-product-card">
        <img src="img/Pencil Cartridge Heater-img2.jpg" alt="High Watt Density Heater">
        <div class="bh-title">HIGH WATT DENSITY HEATER</div>
        <p class="bh-description">Designed for rapid heating in critical operations without compromising safety.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-product-card">
        <img src="img/Pencil Cartridge Heater-img3.jpg" alt="Bobbin Type Heater">
        <div class="bh-title">BOBBIN TYPE IMMERSION HEATER</div>
        <p class="bh-description">Reliable industrial heating for viscous liquids and heavy-duty applications.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
</div>

<!-- More Info Sections -->
<section class="bh-content-section">
    <h2>Where Can They Be Used?</h2>
    <ul>
        <li>Plastic injection molding machines</li>
        <li>Sealing bars and packaging machines</li>
        <li>Medical and laboratory equipment</li>
        <li>Automotive molds and tools</li>
    </ul>
</section>

<section class="bh-content-section">
    <h2>Why Prefer Pencil Cartridge Heaters?</h2>
    <ul>
        <li>High watt density for fast heating</li>
        <li>Compact size suitable for small spaces</li>
        <li>Durable stainless steel construction</li>
        <li>Consistent heating for uniform results</li>
        <li>Energy-efficient operation</li>
        <li>Custom designs available</li>
    </ul>
</section>

<section class="bh-content-section">
    <h2>Safety is Always a Priority</h2>
    <p>Our heaters undergo strict quality inspections. Insulation prevents leakage currents, durable sheaths resist wear, and precise temperature control prevents overheating. As a trusted Pencil Cartridge Heater supplier in India, safety is built into every product.</p>
</section>

<section class="bh-content-section">
    <h2>Simple Installation and Maintenance</h2>
    <p>Installation is straightforward — just drill and align properly. Maintenance is easy: clean the sheath surface, check couplings, and prevent overheating. We provide after-sales support and guidance for worry-free operation.</p>
</section>

<section class="bh-content-section">
    <h2>Industries That Rely on Us</h2>
    <ul>
        <li>Plastic and packaging industries</li>
        <li>Automotive manufacturing</li>
        <li>Medical and pharmaceutical industries</li>
        <li>Food production</li>
        <li>Electronics and laboratory equipment</li>
    </ul>
</section>

<section class="bh-connect-section">
  <div class="bh-connect-content">
    <h2>Let's Connect</h2>
    <p>For reliable Pencil Cartridge Heaters in India or for export, Kunal Electrical Industries is your trusted partner. Contact us for technical guidance, product selection, and installation support. Together, we build heating solutions that last.</p>
    <a href="contact-us.php" class="bh-connect-btn">Get a Quote</a>
  </div>
</section>

<?php include 'footer.php'; ?>
