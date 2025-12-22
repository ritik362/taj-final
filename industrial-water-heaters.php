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
    <h1>INDUSTRIAL WATER HEATER</h1>
    <p>Built for heavy-duty operations with consistent hot water output — by Kunal Electrical Industries</p>
</section>

<!-- Product Section -->
<section class="bh-product-section">
    <div class="bh-image-container">
        <img src="Product and Product categories/1.IMMERSION WATER HEATER/INDUSTRIAL WATER HEATER/WhatsApp Image 2025-08-07 at 7.37.47 PM (1).jpeg" alt="Industrial Water Heater">
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-content">
        <h2>Overview</h2>
        <p>Industrial water heaters are designed to handle demanding operations in factories, plants, and large hotels. Built to withstand long hours and harsh conditions, they deliver reliable hot water consistently, reducing downtime and operational risks.</p>

        <h2>How They Work</h2>
        <p>Cold water passes through a heating system where sophisticated heating elements warm it. Temperature controls and safety mechanisms ensure precise, reliable output, protecting both personnel and equipment.</p>

        <h2>Applications</h2>
        <ul>
            <li>Food processing units for sanitation and cleaning</li>
            <li>Pharmaceutical units requiring sterile procedures</li>
            <li>Textile mills for dyeing and finishing</li>
            <li>Hotels and resorts ensuring uninterrupted hot water supply</li>
            <li>Chemical industries requiring steady heating</li>
        </ul>

        <h2>Why Choose Our Heaters</h2>
        <ul>
            <li>Strong and durable construction</li>
            <li>Energy-efficient performance</li>
            <li>Built for continuous, round-the-clock use</li>
            <li>Simple integration into existing systems</li>
            <li>Backed by genuine after-sales support</li>
        </ul>
    </div>
</section>

<!-- Similar Products -->
<h2 class="bh-section-title">Our Similar Products</h2>
<div class="bh-products-grid">
    <!-- <div class="bh-product-card">
        <img src="Product and Product categories/1.IMMERSION WATER HEATER/COMMERCIAL WATER HEATER/WhatsApp Image 2025-08-07 at 7.37.47 PM.jpeg" alt="Silicon Carbide and Coil Heater">
        <div class="bh-title">COMMERCIAL WATER HEATER</div>
        <p class="bh-description">For businesses, hotels, restaurants, and industrial applications, the Commercial Water Heater is a strong and dependable solution that offers a consistent supply of hot water.</p>
    </div> -->


    <div class="bh-product-card">
        <img src="img/1.IMMERSION WATER HEATER/BAIN MARIE HEATING ELEMENT/20250807_1918_Industrial Heating Element_remix_01k22atgv3fj990pp8nfkh6682.png"
             alt="Custom Dishwasher Heating Element">
        <div class="bh-title">Bain Marie Heating Solution</div>
        <p class="bh-description">Tailored solutions for specific dishwasher models and specialized applications with custom specifications.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    
    <div class="bh-product-card">
        <img src="Product and Product categories/1.IMMERSION WATER HEATER/COFFEE MACHINE HEATING ELEMENT/20250807_1921_Wires and Fittings Close-Up_remix_01k22aymw1ff9ss221v8fn7k1k.png"
             alt="Custom Dishwasher Heating Element">
        <div class="bh-title">COFFEE MACHINE WATER HEATER</div>
        <p class="bh-description">Inline Heaters are designed for fast and efficient water heating inside coffee machines.
They ensure consistent temperature for perfect brewing every time.</p>
<a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <div class="bh-product-card">
        <img src="Product and Product categories/1.IMMERSION WATER HEATER/COFFEE MACHINE HEATING ELEMENT/20250807_1925_Heating Element Close-Up_remix_01k22b73m8f4t954nn01htkb7y.png"
             alt="Custom Dishwasher Heating Element">
        <div class="bh-title">COFFEE MACHINE ELEMENT ASSEMBLY</div>
        <p class="bh-description">Element Assemblies combine heating elements with connectors for easy installation and optimal performance.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <div class="bh-product-card">
        <img src="Product and Product categories/1.IMMERSION WATER HEATER/COFFEE MACHINE HEATING ELEMENT/20250807_1928_Industrial Heating Element_remix_01k22bbdqke46brj28f3mk93cc.png"
             alt="Custom Dishwasher Heating Element">
        <div class="bh-title">COFFEE MACHINE INLINE HEATER</div>
        <p class="bh-description">Water Heaters provide rapid and uniform heating for coffee machines, ensuring quality and taste.Durable, energy-efficient.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <!-- <div class="bh-product-card">
        <img src="Product and Product categories/1.IMMERSION WATER HEATER/KETTLE ELEMENT/20250807_1950_Industrial Light Fitting_remix_01k22cmkp8fp2vtnp1cnd5bzyw.png" alt="Silica Glass Heater">
        <div class="bh-title">KETTLE ELEMENTr</div>
        <p class="bh-description">A high-efficiency heating element called the Kettle Element is made to quickly heat water in electric kettles.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div> -->

   
    <div class="bh-product-card">
        <img src="Product and Product categories/1.IMMERSION WATER HEATER/KETTLE ELEMENT/20250807_1952_Shiny Pipe Illustration_remix_01k22cs4wyerda9kj71jg51cdf.png" alt="Hot Runner Manifold Heater">
        <div class="bh-title">WATER KETTLE HEATING</div>
        <p class="bh-description">It is perfect for both home and commercial kettles because of its precise temperature control and corrosion-resistant design.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <div class="bh-product-card">
        <img src="Product and Product categories/1.IMMERSION WATER HEATER/STEAM AND SAUNA HEATING ELEMENT/20250807_2002_Industrial Heating Element_remix_01k22da3mcf5fb4jm0frn9gyk5.png" alt="Hot Runner Manifold Heater">
        <div class="bh-title">STEAM AND SAUNA HEATING</div>
        <p class="bh-description">The high-performance, durable Steam and Sauna Heating Element is made to effectively produce and sustain heat in saunas and steam rooms.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <!-- <div class="bh-product-card">
        <img src="Product and Product categories/1.IMMERSION WATER HEATER/STEAM AND SAUNA HEATING ELEMENT/20250807_2004_Professional Wire Setup_remix_01k22decstf5qvr0yd4jywzny5.png" alt="Hot Runner Manifold Heater">
        <div class="bh-title">Sauna & Steam Room Heater</div>
        <p class="bh-description"> Its quick and steady temperature rise ensures a safe and comfortable experience even when exposed to high temperatures</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div> -->
    
    <div class="bh-product-card">
        <img src="Product and Product categories/1.IMMERSION WATER HEATER/WASHING MACHINE HEATING ELEMENT/20250807_1943_Professional Heating Element_remix_01k22c7e94evatb5jzgx1qm6wz.png" alt="Hot Runner Manifold Heater">
        <div class="bh-title">WASHER TUB HEATER</div>
        <p class="bh-description">preserving the ideal water temperature for different textiles and detergents, this dependable and long-lasting device guarantees the best possible cleaning. </p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <div class="bh-product-card">
        <img src="img/1.IMMERSION WATER HEATER/WASHING MACHINE HEATING ELEMENT/20250807_1940_Professional Electrical Fitting_remix_01k22c27xnee0a687c3bs97qsh.png">
        <div class="bh-title">WASHING MACHINE WATER HEATER</div>
        <p class="bh-description">It is a necessary component of any washing machine because of its energy-efficient design and corrosion-resistant construction,</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

</div>

<!-- Info Sections -->
<section class="bh-content-section">
    <h2>Quality & Standards</h2>
    <p>Each Industrial Water Heater is manufactured following stringent international standards, tested for durability, energy efficiency, and safe operation. We guarantee superior performance for all industrial applications.</p>
</section>

<section class="bh-content-section">
    <h2>Installation & Maintenance</h2>
    <p>Our heaters are easy to install and maintain. Routine checks of heating elements and pressure valves ensure smooth operation, while our support team is always available for assistance.</p>
</section>

<section class="bh-content-section">
    <h2>Industries That Rely on Us</h2>
    <ul>
        <li>Food & beverage processing units</li>
        <li>Pharmaceutical and healthcare facilities</li>
        <li>Hotels and hospitality industry</li>
        <li>Textile and dyeing industries</li>
        <li>Heavy manufacturing plants</li>
    </ul>
</section>

<section class="bh-connect-section">
  <div class="bh-connect-content">
    <h2>Let’s Connect</h2>
    <p>If you need a reliable Industrial Water Heater manufacturer or exporter in India, Kunal Electrical Industries is your trusted partner. Contact us today to discuss tailored heating solutions.</p>
    <a href="contact-us.php" class="bh-connect-btn">Get a Quote</a>
  </div>
</section>

<?php include 'footer.php'; ?>
