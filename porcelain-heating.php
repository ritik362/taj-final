<?php include 'header.php'; ?>
<style>
:root {
    --primary: #e63946;
    --primary-dark: #c1121f;
    --light: #f5f5f5;
    --gray: #ddd;
    --transition: all 0.3s ease;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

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

.bh-content {
    flex: 1;
    min-width: 300px;
}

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

.bh-content p,
.bh-content ul {
    color: var(--light);
    margin-bottom: 15px;
}

.bh-content ul {
    list-style: none;
    margin: 15px 0;
}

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

/* Additional Images Section */
.bh-additional-images {
    display: flex;
    gap: 20px;
    margin-top: 30px;
    flex-wrap: wrap;
}

.bh-image-with-caption {
    flex: 1;
    min-width: 250px;
    text-align: center;
}

.bh-image-with-caption img {
    width: 100%;
    height: auto;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    margin-bottom: 10px;
}

.bh-image-caption {
    font-size: 0.9rem;
    color: var(--gray);
    font-style: italic;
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

.bh-product-card:hover {
    transform: translateY(-8px);
}

.bh-product-card img {
    width: 100%;
    height: 18rem;
    object-fit: contain;
    border-radius: 20px;
    margin-bottom: 15px;
}

.bh-product-card .bh-title {
    font-size: 1.2rem;
    font-weight: bold;
    margin-bottom: 10px;
    color: #fff;
}

.bh-product-card .bh-description {
    font-size: 0.95rem;
    color: #ccc;
    margin-bottom: 20px;
    flex-grow: 1;
}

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

.bh-product-card .bh-link:hover {
    background: var(--primary-dark);
}

/* Additional Content Sections */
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

.bh-content-section p {
    margin-bottom: 20px;
    line-height: 1.7;
}

/* Responsive */
@media (max-width: 1024px) {
    .bh-product-card { width: 45%; }
    .bh-product-section { flex-direction: column; }
    .bh-additional-images { flex-direction: column; }
}

@media (max-width: 600px) {
    .bh-product-card { width: 100%; }
    .bh-hero h1 { font-size: 2.2rem; }
    .bh-content h2, .bh-content-section h2 { font-size: 1.7rem; }
}
.bh-btn {
  display: inline-block;
  margin-top: 12px;
  background: #ec6e1aff;
  color: #fff;
  padding: 8px 16px;
  border-radius: 5px;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.3s ease;
}
.bh-btn:hover {
  background: #0d7ed3;
}

.bh-connect-section {
  background-color: #000000ff;
  padding: 60px 20px;
  display: flex;
  justify-content: center;
  align-items: center;
  text-align: center;
}

/* Inner Content Box */
.bh-connect-content {
  max-width: 800px;
}

/* Heading */
.bh-connect-content h2 {
  font-size: 2rem;
  
  color: #ffffffff;
  margin-bottom: 20px;
  font-weight: 600;
}

/* Paragraph */
.bh-connect-content p {
  font-size: 1rem;
  color: #ffffffff;
  line-height: 1.6;
  margin-bottom: 30px;
}

/* Button */
.bh-connect-btn {
  display: inline-block;
  background: #fa641eff;
  color: #fff;
  padding: 10px 24px;
  border-radius: 6px;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.3s ease;
}

.bh-connect-btn:hover {
  background: #d30d0dff;
  transform: translateY(-3px);
}
</style>
</head>

<body>

<!-- Hero Section -->
<section class="bh-hero">
    <h1>PORCELAIN HEATER</h1>
    <p>Durable, efficient porcelain heating solutions by Kunal Electrical Industries</p>
</section>

<!-- Image + Text Section -->
<section class="bh-product-section">
    <div class="bh-image-container">
        <img src="Product and Product categories/13.PORCELAIN,BOBBIN,CERAMIC/PORCELAIN HEATER/20250805_1656_Copper Cylindrical Components_remix_01k1wxw9gefcsr5f66t6xdk2jr.png"
             alt="Porcelain Heater">
              <a href="contact-us.php" class="bh-btn">Get a Quote</a>
        
        <!-- Additional Images Section -->
       
    </div>
    <div class="bh-content">
        <h2>About Our Porcelain Heaters</h2>
        <p>At Kunal Electrical Industries, we are recognized as a leading porcelain heater manufacturer in India with decades of expertise in electrical heating solutions. Our porcelain heaters are designed with a unique blend of durability, efficiency, and precision to meet industrial heating needs. They are crafted to deliver uniform heat while maintaining safety and energy efficiency. With reliable performance and a long service life, these heaters are trusted across multiple industries. When you choose us, you choose heaters that stand the test of time.</p>

        <h2>The Porcelain Heater's Operating Principle</h2>
        <p>Knowing how porcelain heaters work makes it easier to see why they work so well. To provide longevity and insulation, these heaters use resistance wires implanted inside a solid porcelain body.</p>
        
        <ul>
            <li>Resistance wires allow electrical current to flow across them, producing steady heat.</li>
            <li>Wires are shielded by a porcelain shell, which also withstands heat damage.</li>
            <li>Heat disperses uniformly, reducing energy waste and hot spots.</li>
            <li>Even with extended operation cycles, their performance remains consistent.</li>
            <li>Dependable service and little maintenance are guaranteed by the sturdy construction.</li>
        </ul>
        
        <p>Designed by a leading porcelain heater manufacturer in India, they meet the diverse requirements of industries.</p>
        
        <!-- Additional Content for New Images -->
        <!-- <h2>Advanced Manufacturing & Quality Control</h2> -->
        <!-- <p>Our porcelain heaters undergo rigorous quality checks at every stage of production. The internal structure is carefully designed to ensure optimal heat distribution and electrical insulation. Each component is precision-engineered to deliver consistent performance in demanding industrial environments.</p> -->
        
        <p>We utilize state-of-the-art manufacturing techniques to create heaters that not only meet but exceed industry standards. Our quality control process includes multiple testing phases to guarantee reliability and safety.</p>
    </div>
</section>
<!-- Product Grid -->
<h2 class="bh-section-title">Our Similar Products</h2>

<div class="bh-products-grid">
    <div class="bh-product-card">
        <img src="Product and Product categories/13.PORCELAIN,BOBBIN,CERAMIC/PORCELAIN HEATER/20250805_1659_Bamboo Curtain Rods_remix_01k1wy30s8fhgrnn3sbc0k5164.png"
             alt="Standard Porcelain Heater">
        <div class="bh-title">Standard Porcelain Heater</div>
        <p class="bh-description">Versatile heating solution for general industrial applications with uniform heat distribution and durable construction.</p>
        <a href="contact-us.php" class="bh-link">Get a Quote</a>
    </div>

    <div class="bh-product-card">
        <img src="Product and Product categories/13.PORCELAIN,BOBBIN,CERAMIC/PORCELAIN HEATER/download (1).jpg"
             alt="High Temperature Porcelain Heater">
        <div class="bh-title">High Temperature Porcelain Heater</div>
        <p class="bh-description">Designed for extreme temperature environments with enhanced insulation and extended service life.</p>
        <a href="contact-us.php" class="bh-link">Get a Quote</a>
    </div>

    <div class="bh-product-card">
        <img src="Product and Product categories/13.PORCELAIN,BOBBIN,CERAMIC/PORCELAIN HEATER/images.jpg"
             alt="Custom Porcelain Heater">
        <div class="bh-title">Custom Porcelain Heater</div>
        <p class="bh-description">Tailored solutions for specific industrial requirements with custom shapes, sizes and heating capacities.</p>
        <a href="contact-us.php" class="bh-link">Get a Quote</a>
    </div>
     
</div>

<!-- Additional Content Sections -->
<section class="bh-content-section">
    <h2>The Significance of Porcelain Heating Systems</h2>
    <p>Not only are porcelain heaters adaptable, but they are also essential to many industrial operations. They can be used in high-demand settings because of their endurance and versatility.</p>
    
    <ul>
        <li>Machines for plastic molding and processing</li>
        <li>Heating and drying units for textiles</li>
        <li>Processing equipment for food and beverages</li>
        <li>Machinery for chemicals and pharmaceuticals</li>
        <li>Engineering and packaging sectors</li>
        <li>Applications in automotive testing and production</li>
    </ul>
</section>

<section class="bh-content-section">
    <h2>Advantages That Set Our Porcelain Heaters Apart</h2>
    <p>When you partner with a trusted porcelain heater supplier in India, you expect quality and value—and that's exactly what we deliver. Our heaters are engineered to provide unmatched performance, saving energy and lowering operational costs.</p>
    
    <ul>
        <li>Energy-efficient design reduces electricity consumption</li>
        <li>Uniform heat distribution for better output quality</li>
        <li>Designed for easy mounting and quick replacements</li>
        <li>Cost-effective solution for small and large industries alike</li>
        <li>Backed by expert support and years of manufacturing excellence</li>
    </ul>
</section>

<!-- <section class="bh-content-section">
    <h2>Integrated Security You Can Trust</h2>
    <p>High-quality porcelain insulation used in the construction of our porcelain heaters reduces electrical risks and guarantees steady operation even in the most adverse circumstances. Without sacrificing safety, they are made to resist mechanical stress and heat shocks. They are hence dependable for high-temperature, continuous operations. You invest in peace of mind when you work with Kunal Electrical Industries, not just heaters. This dedication to safety is part of what makes us a preferred porcelain heater supplier in India for businesses that cannot compromise on security.</p>
</section> -->

<!-- <section class="bh-content-section">
    <h2>Simple Installation and Stress-Free Upkeep</h2>
    <p>Because we understand how important your time is, our porcelain heaters are designed to be simple to install. They don't require complicated equipment or a lot of downtime to mount. They are equally easy to maintain; all that is often required is routine dust deposit removal, electrical connection inspection, and porcelain surface inspection. These heaters are an affordable option for industries of all sizes since, with the right maintenance, they provide reliable performance for many years.</p>
</section> -->

<!-- <section class="bh-content-section">
    <h2>Our Heaters' Trusted Industries</h2>
    <p>We are pleased to work with some of the most exacting industries in India, where steady heating is essential, as a reputable porcelain heater provider.</p>
    
    <ul>
        <li>The polymer and plastics sectors</li>
        <li>Production of textiles and apparel</li>
        <li>Units dedicated to chemicals and pharmaceuticals</li>
        <li>Factories that produce labels and packaging</li>
        <li>businesses related to food and drink</li>
        <li>Auto factories and heavy engineering</li>
    </ul>
</section> -->

<!-- <section class="bh-content-section">
    <h2>The Reasons for Choosing Kunal Electrical Industries</h2>
    <p>Your production process may succeed or fail depending on the heating solutions you choose. Being a reputable porcelain heater exporter from India, we guarantee that our heaters satisfy international requirements and are reasonably priced. We are dedicated to providing not just goods but also innovation and long-term dependability. By working with us, you get a partner who is aware of the difficulties facing your sector and offers solutions that will increase productivity and decrease downtime. We are therefore regarded as the preferred porcelain heater manufacturer in India by companies both domestically and internationally.</p>
</section> -->
<section class="bh-connect-section">
  <div class="bh-connect-content">
    <h2>Together, let's connect and build.</h2>
    <p>Your search is over if you're trying to find a trustworthy porcelain heater exporter in India. 
      Our committed staff at <strong>Kunal Electrical Industries</strong> is prepared to help you choose 
      the best product for your unique requirements. We can assist you whether you require ordinary 
      heaters or specially designed solutions. Contact us right now to talk about your needs and 
      discover why so many businesses throughout the world rely on our porcelain heaters.</p>

    <a href="contact.php" class="bh-connect-btn">Get a Quote</a>
  </div>
</section>

<?php include 'footer.php'; ?>