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
.bh-hero p { font-size: 1.2rem; max-width: 800px; margin: 0 auto; color: var(--gray); }

.bh-product-section {
    display: flex; flex-wrap: wrap; gap: 40px; margin: 60px auto;
    padding: 0 20px; max-width: 1200px; align-items: flex-start;
}
.bh-image-container {
    flex: 1; min-width: 350px; border-radius: 12px; overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
}
.bh-image-container img {
    width: 100%; height: auto; object-fit: contain;
    border-radius: 20px; margin-bottom: 20px;
}
.bh-content { flex: 1; min-width: 300px; }

.bh-content h2 {
    font-size: 2rem; margin-bottom: 15px; color: #e63946;
    position: relative; padding-bottom: 10px;
}
.bh-content h2::after {
    content: ''; position: absolute; bottom: 0; left: 0;
    width: 70px; height: 3px; background: var(--primary);
}
.bh-content p, .bh-content ul { margin-bottom: 15px; }
.bh-content ul { list-style: none; }
.bh-content ul li {
    margin-bottom: 10px; padding-left: 25px; position: relative;
}
.bh-content ul li::before {
    content: '✓'; position: absolute; left: 0;
    color: var(--primary); font-weight: bold;
}

.bh-btn {
    display: inline-block; margin-top: 12px;
    background: #ec6e1a; color: #fff;
    padding: 10px 20px; border-radius: 5px;
    text-decoration: none; transition: 0.3s;
}
.bh-btn:hover { background: #0d7ed3; }

.bh-section-title {
    text-align: center; font-size: 2.3rem;
    margin: 40px 0 20px; position: relative;
}
.bh-section-title::after {
    content: ''; position: absolute; bottom: -10px; left: 50%;
    transform: translateX(-50%);
    width: 100px; height: 3px; background: var(--primary);
}

.bh-products-grid {
    display: flex; flex-wrap: wrap; justify-content: center;
    gap: 25px; padding: 40px 20px;
}
.bh-product-card {
    background: #1c1c1c; border-radius: 12px;
    padding: 20px; text-align: center;
    width: 350px; display: flex; flex-direction: column;
    transition: 0.3s;
}
.bh-product-card:hover { transform: translateY(-8px); }
.bh-product-card img {
    width: 100%; height: 18rem;
    object-fit: contain; margin-bottom: 15px;
}
.bh-title { font-size: 1.2rem; font-weight: bold; }
.bh-description { font-size: 0.95rem; color: #ccc; flex-grow: 1; }

.bh-content-section {
    max-width: 1200px; margin: 40px auto; padding: 0 20px;
}
.bh-connect-section {
    background: #000; padding: 60px 20px; text-align: center;
}
.bh-connect-btn {
    background: #fa641e; color: #fff;
    padding: 12px 28px; border-radius: 6px;
    text-decoration: none; transition: 0.3s;
}
.bh-connect-btn:hover { background: #d30d0d; }
 h2{
    color: #e63946;
}
.card{
    display: flex;
    justify-content: center;
    align-items: stretch;
    gap: 20px;
    flex-wrap: wrap;
    
}

</style>

<!-- HERO -->
<section class="bh-hero">
    <h1>COIL & NOZZLE HEATER</h1>
    <p>High-performance heating solutions delivering precise, uniform, and energy-efficient heat for demanding industrial applications.</p>
</section>

<!-- IMAGE + CONTENT -->
<section class="bh-product-section">
    <div class="bh-image-container">
        <img src="img/7.COIL HEATER AND HOT RUNNERS/MICRO TUBULAR COILED HEATER/20250806_1802_Cylindrical Metal Objects_remix_01k1zm17zeeadt68h8g2q81w4f.png" alt="Coil & Nozzle Heater">
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-content">
        <h2>High-Performance Coil & Nozzle Heaters</h2>
        <p>Coil & Nozzle Heaters are designed to deliver precise and uniform heat transfer in extreme industrial environments. Built with stainless-steel sheathing, high-grade insulation, and optimized heating elements, they ensure stable temperature control and long operational life.</p>

        <p>These heaters are ideal for injection molding machines, hot runner systems, packaging machinery, sealing equipment, and other critical industrial heating applications.</p>

        <h2>Benefits</h2>
        <ul>
            <li>Exceptional heating efficiency with uniform temperature distribution</li>
            <li>Long service life with robust construction</li>
            <li>Compact and flexible design for tight spaces</li>
            <li>Fast heat-up time for reduced downtime</li>
            <li>Corrosion and wear-resistant stainless steel sheath</li>
            <li>Customizable wattage, size, and termination options</li>
        </ul>
    </div>
</section>


<section class = "card">
     <!-- <div class="bh-product-card">
        <img src="Product and Product categories/7.COIL HEATER AND HOT RUNNERS/MICRO TUBULAR COILED HEATER/20250805_1644_Coiled Heating Elements_remix_01k1wx6ts0fbcavedmktrb6ett.png" alt="Oil Drum Heater">
        <div class="bh-title">Coil Heater and Hot Runners</div>
        <p class="bh-description">Coil Heaters and Hot Runners are high-precision heating solutions engineered to meet effective heat transfe.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div> -->

     <div class="bh-product-card">
        <img src="Product and Product categories/7.COIL HEATER AND HOT RUNNERS/MICRO TUBULAR COILED HEATER/20250806_1802_Professional Coil Photoshoot_remix_01k1zm0k0jfc1a29ggpgchs7bk.png" alt="Oil Drum Heater">
        <div class="bh-title">Mold Coil Heater</div>
        <p class="bh-description">Mold Coil Heaters are specially designed for uniform heating in injection and blow molding applications.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <div class="bh-product-card">
        <img src="Product and Product categories/7.COIL HEATER AND HOT RUNNERS/MICRO TUBULAR COILED HEATER/20250806_1802_Cylindrical Metal Objects_remix_01k1zm17zeeadt68h8g2q81w4f.png" alt="Oil Drum Heater">
        <div class="bh-title">Spiral Coil Heating Element</div>
        <p class="bh-description">Spiral Coil Heating Elements provide concentrated and consistent heating for nozzles, dies, and hot runner systems.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <!-- <div class="bh-product-card">
        <img src="Product and Product categories/7.COIL HEATER AND HOT RUNNERS/MICRO TUBULAR COILED HEATER/20250806_1805_Unique Heat Element_remix_01k1zm75z8fwsscm3536a6mcwn.png" alt="Oil Drum Heater">
        <div class="bh-title">Hot Runner Micro Tubular Heater</div>
        <p class="bh-description">The Micro Tubular Coiled Heater is a small and flexible heating component used in applications that need localized and precise heating.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div> -->
    <!-- <div class="bh-product-card">
        <img src="Product and Product categories/7.COIL HEATER AND HOT RUNNERS/MINI COIL HEATER/20250806_1807_Professional Coil Photoshoot_remix_01k1zmc174fc7arsa96ymqdrff.png" alt="Oil Drum Heater">
        <div class="bh-title">Industrial Micro Tubular Heater</div>
        <p class="bh-description">, small appliances, and industrial equipment, it delivers efficient, consistent heating with rapid temperature response.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div> -->
</section>

<!-- EXTRA CONTENT -->
<section class="bh-content-section">
    <h2>Coil & Nozzle Heater Manufacturer in India</h2>
    <p>We are among the leading Coil & Nozzle Heater manufacturers in India, offering custom-engineered solutions built with premium materials and advanced thermal technology. Each heater is rigorously tested to meet global standards of safety, durability, and efficiency.</p>
</section>

<section class="bh-content-section">
    <h2>Key Features</h2>
    <ul>
        <li>Nickel-chromium resistance heating wire</li>
        <li>High-purity MgO insulation</li>
        <li>SS 304 / SS 316 sheath</li>
        <li>Spiral wound construction for uniform heating</li>
        <li>Optional J / K type thermocouples</li>
        <li>Moisture-proof and shock-resistant</li>
        <li>Square, round, and rectangular cross-sections available</li>
    </ul>
</section>

<section class="bh-content-section">
    <h2>Supplier & Exporter in India</h2>
    <p>As a trusted supplier and exporter of Coil & Nozzle Heaters in India, we serve domestic and international markets with reliable delivery, technical support, and consistent quality. Our products are widely used across plastics, packaging, automotive, electronics, and machinery industries.</p>
</section>

<!-- CTA -->
<section class="bh-connect-section">
    <h2>Looking for Reliable Coil & Nozzle Heaters?</h2>
    <p>Contact Kunal Electrical Industries today for customized, efficient, and durable heating solutions.</p>
    <!-- <a href="contact-us.php" class="bh-connect-btn">Get a Quote</a> -->
</section>

<?php include 'footer.php'; ?>
