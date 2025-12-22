<?php include 'header.php'; ?>
<style>
/* (same CSS — unchanged for layout consistency) */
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
.bh-hero p { font-size: 1.2rem; max-width: 700px; margin: 0 auto; color: var(--gray); }
.bh-product-section {
    display: flex; flex-wrap: wrap; gap: 40px; margin: 60px auto;
    padding: 0 20px; max-width: 1200px; align-items: flex-start;
}
.bh-image-container { flex: 1; min-width: 350px; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
.bh-image-container img { width: 100%; height: auto; object-fit: contain; border-radius: 20px; margin-bottom: 20px; }
.bh-content { flex: 1; min-width: 300px; }
.bh-content h2 {
    font-size: 2rem; margin-bottom: 15px; color: var(--light); position: relative; padding-bottom: 10px;
}
.bh-content h2::after {
    content: ''; position: absolute; bottom: 0; left: 0; width: 70px; height: 3px; background: var(--primary);
}
.bh-content p, .bh-content ul { color: var(--light); margin-bottom: 15px; }
.bh-content ul { list-style: none; margin: 15px 0; }
.bh-content ul li {
    margin-bottom: 10px; padding-left: 25px; position: relative;
}
.bh-content ul li::before {
    content: '✓'; position: absolute; left: 0; color: var(--primary); font-weight: bold;
}
.bh-section-title {
    text-align: center; font-size: 2.3rem; margin: 40px 0 20px; position: relative; padding-bottom: 12px;
}
.bh-section-title::after {
    content: ''; position: absolute; bottom: 0; left: 50%; transform: translateX(-50%);
    width: 100px; height: 3px; background: var(--primary);
}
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
.bh-product-card img {
    width: 100%; height: 18rem; object-fit: contain; border-radius: 20px; margin-bottom: 15px;
}
.bh-product-card .bh-title { font-size: 1.2rem; font-weight: bold; margin-bottom: 10px; color: #fff; }
.bh-product-card .bh-description { font-size: 0.95rem; color: #ccc; margin-bottom: 20px; flex-grow: 1; }
.bh-product-card .bh-link {
    display: inline-block; background: var(--primary); color: white; padding: 12px;
    border-radius: 6px; text-decoration: none; font-weight: 600; transition: background 0.3s ease;
}
.bh-product-card .bh-link:hover { background: var(--primary-dark); }
.bh-content-section { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
.bh-content-section h2 {
    font-size: 2rem; margin-bottom: 20px; color: var(--light); position: relative; padding-bottom: 10px;
}
.bh-content-section h2::after {
    content: ''; position: absolute; bottom: 0; left: 0; width: 70px; height: 3px; background: var(--primary);
}
.bh-content-section p { margin-bottom: 20px; line-height: 1.7; }
.bh-btn {
  display: inline-block; margin-top: 12px; background: #ec6e1aff; color: #fff;
  padding: 8px 16px; border-radius: 5px; text-decoration: none; font-weight: 500;
  transition: all 0.3s ease;
}
.bh-btn:hover { background: #0d7ed3; }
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
</head>

<body>

<!-- Hero Section -->
<section class="bh-hero">
    <h1>INDUSTRIAL AIR HEATER</h1>
    <p>Advanced and reliable heating solutions designed for industrial excellence by Kunal Electrical Industries</p>
</section>

<!-- Image + Text Section -->
<section class="bh-product-section">
    <div class="bh-image-container">
        <img src="Product and Product categories/Industrial-Air-Heater/aleteadas-2-modelos.jpg" alt="Industrial Air Heater">
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-content">
        <h2>About Our Industrial Heaters</h2>
        <p>Not only do we manufacture heaters at Kunal Electrical Industries, but we also develop heating solutions that businesses can depend on for years. Our Industrial Air Heaters are designed to provide reliable heat production even in the most taxing circumstances. Whether you are operating a specialized production line, a warehouse, or a manufacturing plant, our heaters are designed to operate flawlessly. We combine innovation and strong engineering as the top industrial air heater manufacturer in India to guarantee that our products are long-lasting and efficient. The precision, performance, and client trust that we strive for are reflected in every product that leaves our factory.</p>

        <h2>Our Industrial Air Heaters' Operation</h2>
        <p>Our heaters are beautiful because they combine sophisticated engineering with simplicity. They work as follows:</p>
        <ul>
            <li>The uniform distribution of hot air throughout the necessary area or procedure is guaranteed by a blower or fan.</li>
            <li>Precision thermostats and intelligent controllers are used to regulate the temperature.</li>
            <li>Automatic overheating risk regulation is provided by built-in safety cutoffs.</li>
            <li>As a consequence, you get dependable, clean heat precisely when and where you need it.</li>
        </ul>
        <p>Kunal Electrical Industries is a reliable brand because of its efficiency and safety. This design makes our products stand out as those from an Industrial air heater supplier in India who understands real industrial needs.</p>
    </div>
</section>

<!-- Product Grid -->
<h2 class="bh-section-title">Our Similar Products</h2>

<div class="bh-products-grid">
    <div class="bh-product-card">
        <img src="Product and Product categories/Industrial-Air-Heater/images (1).jpg" alt="Industrial Air Heater Type A">
        <div class="bh-title">Compact Industrial Air Heater</div>
        <p class="bh-description">Durable, efficient and designed for compact spaces while ensuring consistent air heating performance.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-product-card">
        <img src="Product and Product categories/Industrial-Air-Heater/images.jpg" alt="Industrial Air Heater Type B">
        <div class="bh-title">Heavy-Duty Industrial Air Heater</div>
        <p class="bh-description">Built for large industrial setups, offering powerful heat output and reliability under high workloads.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-product-card">
        <img src="Product and Product categories/Industrial-Air-Heater/Industrial-Air-Heater.jpg" alt="Custom Industrial Air Heater">
        <div class="bh-title">Custom Industrial Air Heater</div>
        <p class="bh-description">Designed and engineered as per client specifications for specific industrial applications.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <!-- <div class="bh-product-card">
        <img src="Product and Product categories/3.TUBULAR AIR HEATER/COMBEY OVEN HEATING ELEMENT/20250807_2050_Professional Wire Setup_remix_01k22g1425egnskn7d561svq00.png" alt="Custom Industrial Air Heater">
        <div class="bh-title">COMBEY OVEN HEATING ELEMENT</div>
        <p class="bh-description">A high-performance part made to deliver steady, accurate heat in combi ovens, the Combi Oven Heating Element guarantees ideal baking, steaming.</p>
    </div> -->

    
     <div class="bh-product-card">
        <img src="Product and Product categories/3.TUBULAR AIR HEATER/FINNED TUBULAR HEATER/20250807_2035_Industrial Heating Element_remix_01k22f6sm0epf8ad9msfb9vd8c.png" alt="Custom Industrial Air Heater">
        <div class="bh-title">U-TYPE TUBULAR HEATER</div>
        <p class="bh-description"> This heater's long-lasting performance, energy efficiency, and dependable operation—even in a demanding environment.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <div class="bh-product-card">
        <img src="Product and Product categories/3.TUBULAR AIR HEATER/FINNED TUBULAR HEATER/20250807_2038_Professional Wire Fitting_remix_01k22fb90gf65b7td4w9mmegbn.png" alt="Custom Industrial Air Heater">
        <div class="bh-title">CARTRIDGE HEATER</div>
        <p class="bh-description"> Are guaranteed by its sturdy, corrosion-resistant construction.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    
</div>

<!-- Additional Content Sections -->
<section class="bh-content-section">
    <h2>The Significance of Industrial Air Heaters</h2>
    <p>Due to their dependability and versatility, our heaters are used to power activities in countless sectors. Ideal for preheating, drying, and curing in various production configurations. Frequently used to heat expansive warehouses, workshops, and industrial halls. A reliable option for textile finishing, rubber processing, and plastic molding. Incorporated into HVAC systems, which are essential for controlled heating. Sufficiently safe for the food and pharmaceutical industries, where the quality of the products cannot be compromised.</p>
    
</section>

<!-- <section class="bh-content-section">
    <h2>The Reasons for Selecting Our Industrial Air Heaters</h2>
    <p>By selecting us, you are committing to dependability, longevity, and genuine value for your money. Our heaters are designed to endure harsh industrial environments, offer custom designs for process-specific needs, feature modern electronics for precise control, and are backed by technical assistance for seamless setup and integration. As an established Industrial Air Heater manufacturer in India, we ensure our products meet diverse requirements while delivering maximum energy efficiency.</p>
</section> -->

<section class="bh-content-section">
    <h2>Integrated Safety You Can Rely On</h2>
    <p>Without safety, no industrial equipment is complete, which is why we go above and beyond. To reduce the chance of short circuits or overheating, we solely utilize premium insulated materials. Safety testing is a must for every heater we manufacture. As a trusted Industrial air heater manufacturer in India, we follow strict quality checks and safety protocols in every step of production. This implies that, in addition to a strong heater, you also gain comfort in knowing that it is made to function safely in any environment.</p>
</section>

<section class="bh-content-section">
    <h2>Easy to Install and Maintain</h2>
    <p>Because industries are time-sensitive, our heaters are made to be easily and quickly installed. Their small size makes them suitable for a variety of configurations, and their straightforward wiring ensures less setup downtime. Maintaining the heater is also simple; regular checks and the occasional cleaning will keep it in excellent condition. To ensure that your investment continues to provide optimal performance for many years to come, our technical support staff also helps you with the right maintenance. As an experienced Industrial air heater supplier in India, we also provide full technical guidance and support, ensuring your heaters deliver maximum performance with minimum effort.</p>
</section>

<section class="bh-content-section">
    <h2>Sectors We Cover</h2>
    <ul>
        <li>Manufacturing facilities for automobiles and aircraft</li>
        <li>Modern packaging facilities and food processing facilities</li>
        <li>The polymer and plastics industries with high heat needs</li>
        <li>The manufacture of paper and textiles requiring constant heating</li>
    </ul>
</section>



<section class="bh-connect-section">
  <div class="bh-connect-content">
    <h2>Contact Us</h2>
    <p>If you're looking for a reliable supplier of Industrial Air Heaters in India, Kunal Electrical Industries is your trusted partner. We provide strong, efficient, and safe heating components for a variety of industries. As the leading Industrial Air Heater exporter in India, we serve both domestic and international clients. Reach out today to experience innovation, reliability, and superior performance in every product.</p>
    <a href="contact-us.php" class="bh-connect-btn">Get a Quote</a>
  </div>
</section>

<?php include 'footer.php'; ?>
