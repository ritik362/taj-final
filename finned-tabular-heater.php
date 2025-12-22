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
    <h1>FINNED TABULAR HEATER</h1>
    <p>High thermal efficiency, long-lasting, and energy-saving — by Kunal Electrical Industries</p>
</section>

<!-- Product Section -->
<section class="bh-product-section">
    <div class="bh-image-container">
        <img src="Product and Product categories/3.TUBULAR AIR HEATER/FINNED TUBULAR HEATER/20250807_2035_Industrial Heating Element_remix_01k22f6sm0epf8ad9msfb9vd8c.png" alt="Finned Tabular Heater">
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-content">
        <h2>A Look into Finned Tabular Heaters</h2>
        <p>We at Kunal Electrical Industries manufacture high-quality Finned Tabular Heaters known for excellent thermal performance, durability, and reliable operation at high temperatures. As the top Finned Tabular Heater manufacturer in India, our products are designed for consistent heat distribution across multiple industries.</p>

        <h2>How Do Finned Tabular Heaters Work?</h2>
        <p>Finned Tabular Heaters combine surface area expansion with heat transmission. The tubular element with fins increases the heat transfer area, allowing electricity to generate heat that spreads efficiently and reduces energy consumption. We ensure each product meets strict performance and efficiency standards.</p>

        <h2>Uses for Finned Tabular Heaters</h2>
        <ul>
            <li>Industrial ovens and furnaces</li>
            <li>Air heating for commercial and industrial spaces</li>
            <li>Drying in textile, chemical, and food processing industries</li>
            <li>Temperature control in hydraulic and lubricating systems</li>
            <li>Heat exchangers in power plants and petrochemical industries</li>
        </ul>
    </div>
</section>

<!-- Similar Products -->
<h2 class="bh-section-title">Our Similar Products</h2>
<div class="bh-products-grid">
    <div class="bh-product-card">
        <img src="Product and Product categories/3.TUBULAR AIR HEATER/FINNED TUBULAR HEATER/20250807_2030_Industrial Heating Elements_remix_01k22ex6fhfxk9d99d43tg75ne.png" alt="Hot Runner Manifold Heater">
        <div class="bh-title">Hot Runner Manifold Tubular Heater</div>
        <p class="bh-description">Precision heating for injection molding and industrial applications with uniform heat distribution.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-product-card">
        <img src="Product and Product categories/3.TUBULAR AIR HEATER/FINNED TUBULAR HEATER/20250807_2038_Professional Wire Fitting_remix_01k22fb90gf65b7td4w9mmegbn.png" alt="Mini Coil Heater">
        <div class="bh-title">Mini Coil Heater</div>
        <p class="bh-description">Compact, efficient, and energy-saving heater for high-temperature applications.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-product-card">
        <img src="Product and Product categories/3.TUBULAR AIR HEATER/FINNED TUBULAR HEATER/download (1).jpg" alt="Micro Tubular Coiled Heater">
        <div class="bh-title">Micro Tubular Coiled Heater</div>
        <p class="bh-description">Ensures uniform heating and long-term durability for industrial processes.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
</div>

<!-- Info Sections -->
<section class="bh-content-section">
    <h2>Main Benefits of Finned Tabular Heaters</h2>
    <ul>
        <li>High thermal efficiency with excellent heat transfer</li>
        <li>Compact and space-saving design</li>
        <li>Durable with long operational life</li>
        <li>Quick heating with consistent temperature</li>
        <li>Energy-efficient, reducing operating costs</li>
    </ul>
</section>

<section class="bh-content-section">
    <h2>Quality Control and Standards</h2>
    <p>We are a trusted Finned Tabular Heater exporter in India. All heaters undergo strict testing and follow global safety standards to ensure durability, performance, and reliability at every stage, from material selection to final production.</p>
</section>

<section class="bh-content-section">
    <h2>Industries That We Serve</h2>
    <ul>
        <li>Automotive manufacturing</li>
        <li>Food processing and packaging</li>
        <li>Oil and gas</li>
        <li>Pharmaceuticals</li>
        <li>Textile and chemical industries</li>
        <li>Power generation plants</li>
    </ul>
</section>

<section class="bh-connect-section">
  <div class="bh-connect-content">
    <h2>Get in Touch</h2>
    <p>Kunal Electrical Industries provides high-quality, energy-efficient Finned Tabular Heaters for your industrial needs. Contact us today for personalized consultation, technical support, and reliable heating solutions.</p>
    <a href="contact-us.php" class="bh-connect-btn">Get a Quote</a>
  </div>
</section>

<?php include 'footer.php'; ?>
