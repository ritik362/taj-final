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
    <h1>OIL IMMERSION HEATER</h1>
    <p>Efficient, durable, and energy-saving heating systems by Kunal Electrical Industries</p>
</section>

<!-- Product Section -->
<section class="bh-product-section">
    <div class="bh-image-container">
        <img src="Product and Product categories/6.OIL HEATER/OIL IMMERSION HEATER/20250806_1834_Professional Heater Element_remix_01k1znx4j6f2pby6wamdssbhcd.png" alt="Oil Immersion Heater">
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-content">
        <h2>Quick Look at Oil Immersion Heaters</h2>
        <p>An oil immersion heater represents a dependable heating system that many industries use to maintain the temperature of oils and viscous fluid. Your oil immersion heater is practical, high performance, and durable, all while working in adverse and heavy-duty conditions. As the top Oil Immersion Heater manufacturer in India, Kunal Electrical Industries builds quality products with local and international standards in mind.</p>

        <h2>How Do Oil Immersion Heaters Work?</h2>
        <ul>
            <li>A heating element is immersed directly in the oil for quick and even heating.</li>
            <li>Heat spreads evenly throughout the liquid, minimizing overheating.</li>
            <li>The design improves energy efficiency and reduces power waste.</li>
            <li>They operate continuously, ideal for industrial applications.</li>
        </ul>
        <p>This simple yet effective process ensures consistent performance, making our heaters ideal for demanding industries.</p>
    </div>
</section>

<!-- Similar Products -->
<h2 class="bh-section-title">Our Similar Products</h2>
<div class="bh-products-grid">
    <div class="bh-product-card">
        <img src="Product and Product categories/6.OIL HEATER/OIL IMMERSION HEATER/20250806_1838_Industrial Heater Photoshoot_remix_01k1zp44frekern1djbqhkswfj.png" alt="Finned Tubular Heater">
        <div class="bh-title">FINNED TUBULAR HEATER</div>
        <p class="bh-description">High-efficiency and versatile, ideal for applications requiring fast and uniform heat transfer.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <!-- <div class="bh-product-card">
        <img src="Product and Product categories/6.OIL HEATER/OIL IMMERSION HEATER/20250806_1841_Perfect Industrial Heating Element_remix_01k1zp90xbfe9sh84dxjmt8mz0.png" alt="Griller Heating Element">
        <div class="bh-title">GRILLER HEATING ELEMENT</div>
        <p class="bh-description">Provides high-intensity and consistent heating for grills and toasters, ensuring reliable performance.</p>
    </div> -->

    <!-- <div class="bh-product-card">
        <img src="Product and Product categories/6.OIL HEATER/DEEP FAT FRYER HEATING ELEMENT/20250806_1832_Unique Heating Element_remix_01k1znrv6hfm1s89nm1nn6r3nk.png" alt="Oil Drum Heater">
        <div class="bh-title">Deep Fat Fryer Heating Element</div>
        <p class="bh-description">A solid and effective heating element, the Deep Fat Fryer Heating Element is made to provide commercial and industrial fryers with steady, quick heating.</p>
    </div> -->

    <div class="bh-product-card">
        <img src="Product and Product categories/6.OIL HEATER/DEEP FAT FRYER HEATING ELEMENT/20250806_1826_Professional Photoshoot Object_remix_01k1znegfaf908zxssf38b20e0.png" alt="Oil Drum Heater">
        <div class="bh-title">Oil Fryer Heating Element</div>
        <p class="bh-description">Constructed from premium, corrosion-resistant materials, it guarantees consistent temperature distribution.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

     <div class="bh-product-card">
        <img src="Product and Product categories/6.OIL HEATER/DEEP FAT FRYER HEATING ELEMENT/20250806_1829_Unique Heating Element_remix_01k1znke53e129rdjh1ke5y9za.png" alt="Oil Drum Heater">
        <div class="bh-title">Electric Oil Heater for Fryers</div>
        <p class="bh-description">This energy-efficient and long-lasting heating element is perfect for industrial kitchens, fast-food restaurants.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    
   
</div>

<!-- Additional Sections -->
<section class="bh-content-section">
    <h2>Where Are Oil Immersion Heaters Used?</h2>
    <ul>
        <li>Industrial oil tanks and reservoirs</li>
        <li>Automobile workshops and service centers</li>
        <li>Chemical and process industries</li>
        <li>Food processing and packaging units</li>
        <li>Power generation and transformer industries</li>
    </ul>
    <p>They are the go-to solution wherever regulated, precise heating of oil is essential.</p>
</section>

<section class="bh-content-section">
    <h2>Ensured Safety</h2>
    <p>Safety is not an afterthought; it’s built into every product. Each heater includes top-quality insulation, thermostatic control, and overheat protection. As a leading oil immersion heater supplier in India, we follow strict safety standards to ensure worry-free operation in any setup.</p>
</section>

<section class="bh-content-section">
    <h2>Simple Installation and Easy Maintenance</h2>
    <p>With clear instructions, our oil immersion heaters are easy to install. Regular cleaning and connection checks guarantee long life and smooth performance. Our technical team is always ready to support you for installation or maintenance guidance, ensuring minimal downtime.</p>
</section>

<section class="bh-content-section">
    <h2>Industries That Rely on Our Heaters</h2>
    <ul>
        <li>Oil and gas refineries</li>
        <li>Petrochemical plants</li>
        <li>Food and beverage industries</li>
        <li>Automobile and heavy machinery units</li>
        <li>Electrical and transformer manufacturing</li>
    </ul>
</section>

<section class="bh-connect-section">
  <div class="bh-connect-content">
    <h2>Let's Connect</h2>
    <p>Kunal Electrical Industries is the best oil immersion heater supplier in India. Contact us today to learn how we can power your business with heating solutions that actually work. We customize solutions to meet your exact needs—because reliability and precision are our promise.</p>
    <a href="contact-us.php" class="bh-connect-btn">Get a Quote</a>
  </div>
</section>

<?php include 'footer.php'; ?>
