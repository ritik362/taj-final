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
    <h1>SILICON CARBIDE AND COIL HEATING ELEMENTS</h1>
    <p>High-performance industrial heaters with precise and efficient heat control — by Kunal Electrical Industries</p>
</section>

<!-- Product Section -->
<section class="bh-product-section">
    <div class="bh-image-container">
        <img src="Product and Product categories/15.SILICON CARBIDE AND COIL HEATING ELEMENTS/DUMBELL TYPE SILICON CARBIDE HEATING ELEMENT/20250806_2034_Professional Photoshoot Sticks_remix_01k1zwqan3f60tzrftn97nbcw5.png" alt="Silicon Carbide and Coil Heater">
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-content">
        <h2>Overview</h2>
        <p>Silicon Carbide and Coil Heating Elements provide efficient, even heating for high-temperature industrial applications. They are ideal for furnaces, kilns, and industrial ovens, delivering excellent thermal conductivity, long life, and precise temperature control.</p>

        <h2>Types of Heating Elements</h2>
        <ul>
            <li><strong>Dumbbell Type Silicon Carbide Heating Element:</strong> Special shape for uniform heat distribution, high-purity SiC, ideal for metallurgy, ceramics, and high-temp furnaces.</li>
            <li><strong>Resistance Wire Coil Heating Element:</strong> Fast heat-up, even temperature, durable, suitable for ovens, air heaters, and lab applications.</li>
            <li><strong>Standard Silicon Carbide Heating Element:</strong> Stable and consistent heat for industrial furnaces and kilns, with high oxidation resistance.</li>
            <li><strong>U-Type Silicon Carbide Heating Element:</strong> U-shaped design for symmetric heating, fast temperature response, and easy integration.</li>
            <li><strong>W-Type Silicon Carbide Heating Element:</strong> Triple-leg design for maximum heat, suitable for large furnaces and high-temp processes.</li>
        </ul>
    </div>
</section>

<!-- Similar Products -->
<h2 class="bh-section-title">Our Similar Products</h2>
<div class="bh-products-grid">
    <!-- <div class="bh-product-card">
        <img src="Product and Product categories/15.SILICON CARBIDE AND COIL HEATING ELEMENTS/DUMBELL TYPE SILICON CARBIDE HEATING ELEMENT/20250806_2042_Professional Bar Design_remix_01k1zx7w49f2da0b8a1w3s26b5.png" alt="Silica Glass Heater">
        <div class="bh-title"> Dumbbell Type Silicon Carbide Heating Element</div>
        <p class="bh-description">The Dumbbell Shape Silicon Carbide Heating Element boasts a special shape with the benefits of uniform heat distribution and effective energy transfer.</p>
    </div> -->

    <!-- <div class="bh-product-card">
        <img src="Product and Product categories/15.SILICON CARBIDE AND COIL HEATING ELEMENTS/RESISTANCE WIRE COIL HEATING ELEMENT/20250806_2057_Professional Coil Photoshoot_remix_01k1zy1zdme2c8awbn6x5vwmtc.png" alt="Hot Runner Manifold Heater">
        <div class="bh-title"> Resistance Wire Coil Heating Element</div>
        <p class="bh-description">Resistance Wire Coil Heating Element is suitable for precise heating in industrial and laboratory use.</p>
    </div> -->

    <div class="bh-product-card">
        <img src="Product and Product categories/15.SILICON CARBIDE AND COIL HEATING ELEMENTS/RESISTANCE WIRE COIL HEATING ELEMENT/20250806_2054_Unique Spring Arrangement_remix_01k1zxxcbtfdjv5waxe3nkrxsf.png" alt="Finned Tabular Heater">
        <div class="bh-title">Nichrome Wire Coil Heater</div>
        <p class="bh-description"> Constructed from high-quality resistance alloys, it features fast heat-up, even temperature, and superior durability</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    
    <!-- <div class="bh-product-card">
        <img src="Product and Product categories/15.SILICON CARBIDE AND COIL HEATING ELEMENTS/STANDARD SILICON CARBIDE HEATING ELEMENT/20250806_2028_Professional Photoshoot Tubes_remix_01k1zwckvpf9gammygq05mmktn.png">
        <div class="bh-title"> Standard Silicon Carbide Heating Element</div>
        <p class="bh-description"> Standard Silicon Carbide Heating Element provides stable and consistent heat for industrial furnaces and kilns.</p>
    </div> -->
    <div class="bh-product-card">
        <img src="Product and Product categories/15.SILICON CARBIDE AND COIL HEATING ELEMENTS/STANDARD SILICON CARBIDE HEATING ELEMENT/20250806_2031_Magic Wands Display_remix_01k1zwj1vpftqrfy93mkmyts88.png">
        <div class="bh-title">Industrial Silicon Carbide Heater</div>
        <p class="bh-description"> It has high mechanical strength and oxidation resistance, which makes it efficient under continuous high-temperature applications. </p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

     <div class="bh-product-card">
        <img src="Product and Product categories/15.SILICON CARBIDE AND COIL HEATING ELEMENTS/U-TYPE SILICON CARBIDE HEATING ELEMENT/20250806_2045_Tuning Fork Close-Up_remix_01k1zxcbvzedtsfn4vxdfbr7qb.png">
        <div class="bh-title"> U-Type Silicon Carbide Heating Element</div>
        <p class="bh-description"> The U-Type Silicon Carbide Heating Element is suitable for symmetric heat distribution and simple integration into numerous industrial heat systems.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
     <!-- <div class="bh-product-card">
        <img src="Product and Product categories/15.SILICON CARBIDE AND COIL HEATING ELEMENTS/U-TYPE SILICON CARBIDE HEATING ELEMENT/20250806_2049_Professional Studio Setup_remix_01k1zxj9gxeebsw6vegj50gkfv.png">
        <div class="bh-title">U-Shaped SiC Heating Element</div>
        <p class="bh-description">It has a U-shaped design, offering uniform heating on two sides, and is appropriate for furnaces, kilns, and high-temperature ovens. </p>
    </div> -->
     <div class="bh-product-card">
        <img src="Product and Product categories/15.SILICON CARBIDE AND COIL HEATING ELEMENTS/4d75338307d899fe1795af679f49c9bb.thumb.jpg">
        <div class="bh-title"> W-Type Silicon Carbide Heating Element</div>
        <p class="bh-description">The W-Type Silicon Carbide Heating Element has a triple-leg design to provide maximum heat and even temperature control. </p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
</div>

<!-- Info Sections -->
<section class="bh-content-section">
    <h2>Quality Standards</h2>
    <p>Every Silicon Carbide and Coil Heating Element is rigorously tested for durability, thermal efficiency, and safety. We ensure that our products meet both national and international quality standards.</p>
</section>

<section class="bh-content-section">
    <h2>Easy Installation & Maintenance</h2>
    <p>Designed for simple installation with minimal technical work. Maintenance involves periodic inspection and cleaning, ensuring reliable and efficient operation over long-term use.</p>
</section>

<section class="bh-content-section">
    <h2>Industries That Rely on Us</h2>
    <ul>
        <li>Furnace and kiln manufacturing</li>
        <li>Metallurgy and ceramics</li>
        <li>Plastic and industrial oven applications</li>
        <li>Laboratory and testing equipment</li>
        <li>High-temperature industrial processes</li>
    </ul>
</section>

<section class="bh-connect-section">
  <div class="bh-connect-content">
    <h2>Let’s Connect</h2>
    <p>Looking for a reliable Silicon Carbide and Coil Heating Element manufacturer and exporter in India? Kunal Electrical Industries delivers world-class heating solutions. Contact us today for consultation and support.</p>
    <a href="contact-us.php" class="bh-connect-btn">Get a Quote</a>
  </div>
</section>

<?php include 'footer.php'; ?>
