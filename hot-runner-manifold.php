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
    <h1>HOT RUNNER MANIFOLD TUBULAR HEATER</h1>
    <p>Precision, durability, and consistent heat — by Kunal Electrical Industries</p>
</section>

<!-- Product Section -->
<section class="bh-product-section">
    <div class="bh-image-container">
        <img src="Product and Product categories/HOT RUNNER MANIFOLD TUBULAR HEATER/Customized-Flexible-Hot-Runner-Tubular-Heater-for-Manifold-Heating.avif" alt="Hot Runner Manifold Tubular Heater">
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-content">
        <h2>Heating Solutions that Drive Performance</h2>
        <p>At Kunal Electrical Industries, we design and manufacture heating systems that meet the demanding needs of modern industries. The Hot Runner Manifold Tubular Heater is known for precision, durability, and consistent heat distribution, widely trusted in plastic molding and industrial applications.</p>

        <h2>What Makes Our Heaters Special?</h2>
        <p>Designed to maintain consistent temperatures across manifolds in injection molding systems, this heater saves energy, minimizes waste, and enhances production efficiency. Its compact and durable structure supports long operational cycles with minimal maintenance.</p>
    </div>
</section>

<!-- Similar Products -->
<h2 class="bh-section-title">Our Similar Products</h2>
<div class="bh-products-grid">
    

    

    <!-- <div class="bh-product-card">
        <img src="Product and Product categories/3.TUBULAR AIR HEATER/OVEN HEATING ELEMENT/20250807_2058_Heating Element Display_remix_01k22gfs8rftetx33htxjzsym1.png" alt="Hot Runner Nozzle Heater">
        <div class="bh-title">OVEN TUBULAR HEATER</div>
        <p class="bh-description">Oven Tubular Heaters provide efficient and uniform heating for industrial and commercial ovens.
They are durable, corrosion-resistant, and suitable for high-temperature applications.</p>
    </div>
     <div class="bh-product-card">
        <img src="Product and Product categories/3.TUBULAR AIR HEATER/OVEN HEATING ELEMENT/20250807_2101_Industrial Heating Element_remix_01k22gp0kff51tz9fx5s6trgx9.png" alt="Hot Runner Nozzle Heater">
        <div class="bh-title">OVEN STRIP HEATER</div>
        <p class="bh-description">Oven Strip Heaters deliver fast surface heating with consistent temperature control.
Ideal for baking, sealing, and other industrial oven processes.</p>
    </div>
     <div class="bh-product-card">
        <img src="Product and Product categories/3.TUBULAR AIR HEATER/OVEN HEATING ELEMENT/20250807_2103_Stylized Heating Element_remix_01k22gt3gnf91awby2cwxm4zaa.png" alt="Hot Runner Nozzle Heater">
        <div class="bh-title">OVEN CARTRIDGE HEATER</div>
        <p class="bh-description">Oven Cartridge Heaters are compact yet powerful, designed for precise heating in confined spaces.
Perfect for industrial ovens, molds, and laboratory equipment.</p>
    </div> -->

    <div class="bh-product-card">
        <img src="Product and Product categories/3.TUBULAR AIR HEATER/PIZZA OVEN HEATING ELEMENT/20250807_2052_Professional Oven Installation_remix_01k22g69hzfnat5g5bc2ykef6t.png" alt="Hot Runner Nozzle Heater">
        <div class="bh-title">PIZZA OVEN HEATING ELEMENT</div>
        <p class="bh-description">The Pizza Oven Heating Element, made especially for pizza ovens, provides consistent heat for consistently cooked pizzas.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <div class="bh-product-card">
        <img src="img/3.TUBULAR AIR HEATER/TOASTER HEATING ELEMENT/20250807_2108_Heating Element Showcase_remix_01k22h37g4ffy83866qm35cjw5.png" alt="Hot Runner Nozzle Heater">
        <div class="bh-title">Electric Toaster Heater</div>
        <p class="bh-description">Compact heating element designed for quick and even heating Delivers high efficiency with stable and consistent performance Perfect for electric toasters and small heating appliances.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <!-- <div class="bh-product-card">
        <img src="Product and Product categories/3.TUBULAR AIR HEATER/U-SHAPED AIR HEATER/20250807_2022_Heating Element Set_remix_01k22eegc4e2tv2rtq864ned0y.png" alt="Hot Runner Nozzle Heater">
        <div class="bh-title">U-SHAPED AIR HEATER</div>
        <p class="bh-description">A flexible heating option for a range of commercial and industrial uses is the U-shaped air heater. Its distinctive U-shaped design optimizes</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div> -->
    <div class="bh-product-card">
        <img src="Product and Product categories/3.TUBULAR AIR HEATER/U-SHAPED AIR HEATER/20250807_2027_Custom Heating Elements_remix_01k22es0kmf1as2qmj97d009q9.png" alt="Hot Runner Nozzle Heater">
        <div class="bh-title">U-TYPE TUBULAR HEATER</div>
        <p class="bh-description">U-Type Tubular Heaters are designed for efficient and uniform heating in compact spaces Ideal for industrial ovens, dryers, and machinery requiring precise heat distribution.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <div class="bh-product-card">
        <img src="Product and Product categories/3.TUBULAR AIR HEATER/U-SHAPED AIR HEATER/20250807_2040_White Background Transformation_remix_01k22fgj0xe3dbxcf5h5w4rrvb.png" alt="Hot Runner Nozzle Heater">
        <div class="bh-title">U-BEND FINNED HEATER</div>
        <p class="bh-description">U-Bend Finned Heaters provide enhanced surface area for faster and consistent heat transfer Perfect for air heating, duct systems, and industrial applications needing quick temperature rise.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
</div>

<!-- Info Sections -->
<section class="bh-content-section">
    <h2>A Quick Look at How the Heater Works</h2>
    <p>The tubular element is matched to the manifold’s geometry, ensuring even heat distribution. Electric current produces controlled heat, preventing obstructions and enabling precision molding results.</p>
</section>

<section class="bh-content-section">
    <h2>Key Advantages of Using This Heater</h2>
    <ul>
        <li>Uniform and constant heat dispersion</li>
        <li>Energy-efficient operation reducing production costs</li>
        <li>Durable, high-quality construction</li>
        <li>Custom designs for manifold specifications</li>
        <li>Low maintenance and easy installation</li>
    </ul>
</section>

<section class="bh-content-section">
    <h2>Our Guarantee of Quality</h2>
    <p>Each heater undergoes strict quality testing to meet global standards. Our commitment to innovation and craftsmanship ensures consistent, safe, and efficient heating solutions.</p>
</section>

<section class="bh-content-section">
    <h2>Industries That Rely on Us</h2>
    <ul>
        <li>Plastic molding and injection industries</li>
        <li>Automotive component manufacturing</li>
        <li>Consumer goods and packaging sectors</li>
        <li>Electronics and electrical industries</li>
        <li>Industrial machinery producers</li>
    </ul>
</section>

<section class="bh-connect-section">
  <div class="bh-connect-content">
    <h2>Let's Connect and Build Together</h2>
    <p>If you're looking for a reliable Hot Runner Manifold Tubular Heater exporter in India, Kunal Electrical Industries is your trusted partner. We ensure top-quality, long-lasting heating solutions with complete technical assistance and support.</p>
    <a href="contact-us.php" class="bh-connect-btn">Get a Quote</a>
  </div>
</section>

<?php include 'footer.php'; ?>
