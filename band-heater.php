<?php include 'header.php'; ?>
<style>
:root{
    --primary:#e63946;
    --primary-dark:#c1121f;
    --light:#f5f5f5;
    --gray:#ddd;
}
*{margin:0;padding:0;box-sizing:border-box;}
body{
    font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
    background:#000;
    color:var(--light);
    line-height:1.6;
}
.bh-hero{
    background:linear-gradient(rgba(0,0,0,.75),rgba(0,0,0,.75));
    padding:100px 20px;
    text-align:center;
}
.bh-hero h1{font-size:3rem;color:#fff;margin-bottom:15px;}
.bh-hero p{max-width:800px;margin:auto;color:var(--gray);font-size:1.1rem;}

.bh-product-section{
    max-width:1200px;
    margin:60px auto;
    padding:0 20px;
    display:flex;
    gap:40px;
    flex-wrap:wrap;
}
.bh-image-container{
    flex:1;
    min-width:320px;
    box-shadow:0 10px 30px rgba(0,0,0,.5);
    border-radius:12px;
    overflow:hidden;
}
.bh-image-container img{
    width:100%;
    object-fit:contain;
    border-radius:12px;
}
.bh-content{flex:1;min-width:300px;}
.bh-content h2{
    font-size:2rem;
    margin-bottom:15px;
    position:relative;
    padding-bottom:10px;
}
.bh-content h2::after{
    content:'';
    position:absolute;
    left:0;bottom:0;
    width:70px;height:3px;
    background:var(--primary);
}
.bh-content p,.bh-content ul{margin-bottom:15px;}
.bh-content ul{list-style:none;}
.bh-content ul li{
    padding-left:25px;
    position:relative;
    margin-bottom:10px;
}
.bh-content ul li::before{
    content:'✓';
    position:absolute;
    left:0;
    color:var(--primary);
    font-weight:bold;
}
.bh-btn{
    display:inline-block;
    margin-top:15px;
    background:#fa641e;
    color:#fff;
    padding:10px 22px;
    border-radius:5px;
    text-decoration:none;
}
.bh-btn:hover{background:#d30d0d;}

.bh-content-section{
    max-width:1200px;
    margin:40px auto;
    padding:0 20px;
}
.bh-connect-section{
    background:#000;
    padding:60px 20px;
    text-align:center;
}
.bh-connect-btn{
    background:#fa641e;
    color:#fff;
    padding:12px 26px;
    border-radius:6px;
    text-decoration:none;
}
.bh-connect-btn:hover{background:#d30d0d;}

/* ===============================
   CARD SECTION LAYOUT
================================ */
.card{
    max-width: 1400px;
    margin: 40px auto;
    padding: 0 20px;

    display: flex;
    flex-wrap: wrap;          /* 🔥 RESPONSIVE KEY */
    justify-content: center;
    gap: 25px;
}

/* ===============================
   PRODUCT CARD
================================ */
.bh-product-card{
    background: #1c1c1c;
    border-radius: 14px;
    padding: 20px;
    width: 320px;             /* Desktop card size */
    display: flex;
    flex-direction: column;
    text-align: center;

    box-shadow: 0 6px 18px rgba(0,0,0,0.55);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.bh-product-card:hover{
    transform: translateY(-8px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.8);
}

/* ===============================
   IMAGE
================================ */
.bh-product-card img{
    width: 100%;
    height: 296px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 15px;
    background: #000;
}

/* ===============================
   TEXT
================================ */
.bh-title{
    font-size: 1.15rem;
    font-weight: 600;
    color: #fff;
    margin-bottom: 10px;
}

.bh-description{
    font-size: 0.95rem;
    color: #cfcfcf;
    line-height: 1.6;
    margin-bottom: 18px;
    flex-grow: 1;   /* 🔥 same height cards */
}

/* ===============================
   BUTTON
================================ */
.bh-btn{
    display: inline-block;
    background: #fa641e;
    color: #fff;
    padding: 10px 18px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: background 0.3s ease, transform 0.3s ease;
}

.bh-btn:hover{
    background: #d30d0d;
    transform: translateY(-2px);
}

/* ===============================
   TABLET RESPONSIVE
================================ */
@media (max-width: 992px){
    .bh-product-card{
        width: calc(50% - 25px);   /* 2 cards per row */
    }
}

/* ===============================
   MOBILE RESPONSIVE
================================ */
@media (max-width: 576px){
    .card{
        gap: 20px;
    }

    .bh-product-card{
        width: 100%;               /* 1 card per row */
        max-width: 360px;
    }

    .bh-product-card img{
        height: 200px;
    }
}

</style>

<!-- HERO -->
<section class="bh-hero">
    <h1>BAND HEATER</h1>
    <p>High-performance industrial heaters designed for uniform and efficient heating of cylindrical surfaces.</p>
</section>

<!-- IMAGE + CONTENT -->
<section class="bh-product-section">
    <div class="bh-image-container">
        <img src="img/10.BAND HEATER/MICA BAND HEATER/20250807_1855_Professional Heater Bands_remix_01k229gfmvexn9h9bgn87nxte0.png" alt="Band Heater">
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

    <div class="bh-content">
        <h2>High-Performance Band Heaters</h2>
        <p>Band Heaters are industrial heating elements engineered to provide consistent and uniform heat around cylindrical surfaces such as barrels, pipes, and nozzles. Manufactured using advanced insulation, durable metal sheathing, and high-grade resistance wires, they ensure precise temperature control and excellent energy efficiency.</p>

        <p>These heaters are widely used in plastic processing, extrusion machines, injection molding, blow molding, packaging machinery, pharmaceutical manufacturing, and food processing industries.</p>

        <h2>Benefits</h2>
        <ul>
            <li>Uniform heat distribution for precise temperature control</li>
            <li>High energy efficiency with minimal heat loss</li>
            <li>Durable construction resistant to corrosion and stress</li>
            <li>Fast heat-up time for improved productivity</li>
            <li>Long service life with robust materials</li>
            <li>Customizable sizes, wattages, and insulation types</li>
            <li>Safe and reliable operation with high insulation resistance</li>
            <li>Easy installation on various machinery</li>
        </ul>
    </div>
</section>
<section class="card">
    <!-- <div class="bh-product-card">
        <img src="Product and Product categories/10.BAND HEATER/MICA NOZZLE HEATER/20250807_1858_Futuristic Wire Assembly_remix_01k229mmasfnnv5xzry1t8gwk9.png" alt="Packaging Machinery">
        <div class="bh-title">Mica Nozzle Heater</div>
        <p class="bh-description">The Mica Nozzle Heater is particularly meant for nozzle heating in plastic injection and extrusion machines.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div> -->
     <div class="bh-product-card">
        <img src="Product and Product categories/10.BAND HEATER/POWER SAVE CERAMIC BAND HEATER/20250807_1903_Industrial Component Close-Up_remix_01k229y4tdfc1tnn588ravafcj.png" alt="Packaging Machinery">
        <div class="bh-title">Power Save Ceramic Band Heater</div>
        <p class="bh-description">Power Save Ceramic Band Heater is both energy-efficient and conservational. Its high-end ceramic insulation minimizes heat loss and provides better uniformity of temperature.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
     <div class="bh-product-card">
        <img src="Product and Product categories/10.BAND HEATER/POWER SAVE MICA BAND HEATER/20250807_1905_Polished Metal Assembly_remix_01k22a24sxedyb2cy41f0n4ecf.png" alt="Packaging Machinery">
        <div class="bh-title">Energy Efficient Mica Band Heater</div>
        <p class="bh-description">This heater is designed to reduce power consumption while delivering uniform and reliable heating.</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
     <div class="bh-product-card">
        <img src="img/10.BAND HEATER/SEALED MICA NOZZLE HEATER/20250807_1908_Professional Wires and Fittings_remix_01k22a6x6wf12a881k2g896jx7.png">
        <div class="bh-title"> Sealed Mica Nozzle</div>
        <p class="bh-description">The Power Save Mica Band Heater provides greater energy efficiency from better mica insulation</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    
    <div class="bh-product-card">
        <img src="Product and Product categories/10.BAND HEATER/CERAMIC BAND HEATER/20250807_1844_Industrial Heater Clamp_remix_01k228v58pf7gv24jcbbwt3n5d.png" alt="Packaging Machinery">
        <div class="bh-title">Sealed Mica Nozzle Heater</div>
        <p class="bh-description"> Its ceramic insulation prevents hot spots and energy loss while ensuring even heat transfer, making</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>
    <div class="bh-product-card">
        <img src="Product and Product categories/10.BAND HEATER/MICA BAND HEATER/20250807_1851_Professional Heater Fittings_remix_01k2297srbe5svpqg95c5dbggy.png" alt="Packaging Machinery">
        <div class="bh-title">Spare Power sare jacket</div>
        <p class="bh-description">Mica Band Heater is a dependable and economic heating solution for cylindrical surfaces. Equipped with mica insulation,</p>
        <a href="contact-us.php" class="bh-btn">Get a Quote</a>
    </div>

</section>

<section class="bh-content-section">
    <h2>Band Heater Manufacturer in India</h2>
    <p>As one of the leading Band Heater manufacturers in India, we produce heaters using modern manufacturing techniques and premium-grade materials such as stainless steel, mica insulation, ceramic elements, and nickel-chromium resistance wires. Each heater undergoes strict quality checks to ensure safe operation, consistent heating, and excellent thermal conductivity.</p>
</section>

<section class="bh-content-section">
    <h2>Key Features</h2>
    <ul>
        <li>Mica insulated, ceramic insulated, stainless steel & aluminum variants</li>
        <li>High-grade NiCr resistance wire</li>
        <li>Uniform heating across curved surfaces</li>
        <li>Available in multiple diameters, widths, and wattages</li>
        <li>Optional J / K type thermocouples</li>
        <li>Low heat loss with high thermal efficiency</li>
        <li>Multiple mounting options: clamp, screw, spring-loaded</li>
        <li>Water and contamination resistant design</li>
        <li>Suitable for extreme industrial environments</li>
    </ul>
</section>

<section class="bh-content-section">
    <h2>Band Heater Supplier & Exporter in India</h2>
    <p>We are a trusted Band Heater supplier and exporter in India, delivering high-quality heating solutions to domestic and international markets. Our heaters meet global safety and performance standards and are widely used in plastic, packaging, chemical, pharmaceutical, and automotive industries.</p>
</section>

<section class="bh-connect-section">
    <h2>Need Reliable Band Heaters?</h2>
    <p>Contact us today for high-quality, efficient, and custom-built Band Heater solutions.</p>
    <a href="contact-us.php" class="bh-connect-btn">Get a Quote</a>
</section>

<?php include 'footer.php'; ?>