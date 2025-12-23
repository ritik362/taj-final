<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Landing Page</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        xintegrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"> -->
    <!-- GSAP and ScrollTrigger for animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* ===============================
   RESET & BASE
================================ */
        /* * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
} */

        body {
            font-family: "Poppins", sans-serif;
        }

        /* ===============================
   HEADER
================================ */
        .apl-header {
            position: sticky;
            top: 0;
            z-index: 999;
            background: black;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .apl-container {
            max-width: 1320px;
            margin: auto;
            padding: 0 20px;
        }

        /* ===============================
   NAVBAR
================================ */
        .apl-navbar {
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* LOGO */
        .apl-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-size: 18px;
            font-weight: 600;
            color: #111;
        }

        .apl-logo img {
            height: 45px;
        }

        /* ===============================
   NAV LINKS
================================ */
        .apl-nav-links {
            list-style: none;
            display: flex;
            gap: 28px;
        }

        .apl-nav-links li {
            position: relative;
        }

        .apl-nav-links a {
            text-decoration: none;
            color: white;
            font-size: 15px;
            font-weight: 500;
            padding: 8px 0;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: color 0.3s ease;
        }

        .apl-nav-links a:hover {
            color: #0a58ca;
        }

        /* ===============================
   DROPDOWN (MEGA STYLE)
================================ */
        .apl-dropdown-menu {
            position: absolute;
            top: 120%;
            left: 0;
            background: #ffffff;
            min-width: 280px;
            padding: 12px 0;
            border-radius: 10px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        /* SHOW DROPDOWN */
        .apl-dropdown:hover .apl-dropdown-menu {
            opacity: 1;
            visibility: visible;
            top: 100%;
        }

        /* ===============================
   SUB MENU
================================ */
        .apl-submenu {
            position: relative;
        }

        .apl-submenu>a {
            padding: 10px 18px;
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            color: #222;
            white-space: nowrap;
        }

        .apl-submenu>a:hover {
            background: #f2f6ff;
            color: #0a58ca;
        }

        /* SUB MENU CONTENT */
        .apl-submenu-content {
            position: absolute;
            top: 0;
            left: 100%;
            background: #ffffff;
            min-width: 260px;
            padding: 10px 0;
            border-radius: 10px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        /* SHOW SUB MENU */
        .apl-submenu:hover .apl-submenu-content {
            opacity: 1;
            visibility: visible;
        }

        /* SUB MENU LINKS */
        .apl-submenu-content a {
            padding: 8px 18px;
            display: block;
            font-size: 14px;
            color: #333;
            text-decoration: none;
        }

        .apl-submenu-content a:hover {
            background: #f5f7fb;
            color: #0a58ca;
        }

        /* ===============================
   HAMBURGER
================================ */
        .apl-hamburger {
            display: none;
            font-size: 24px;
            cursor: pointer;
        }

        /* ===============================
   RESPONSIVE
================================ */
        @media (max-width: 991px) {
            .apl-nav-links {
                position: fixed;
                top: 80px;
                right: -100%;
                width: 100%;
                height: calc(100vh - 80px);
                background: black;
                flex-direction: column;
                gap: 0;
                padding: 20px;
                transition: right 0.3s ease;
                overflow-y: auto;
            }

            .apl-nav-links.active {
                right: 0;
            }

            .apl-nav-links li {
                width: 100%;
            }

            .apl-dropdown-menu,
            .apl-submenu-content {
                position: static;
                box-shadow: none;
                opacity: 1;
                visibility: visible;
                padding-left: 15px;
            }

            .apl-hamburger {
                display: block;
            }
        }

        @media (max-width: 991px) {

            .apl-dropdown-menu {
                display: none;
            }

            .apl-dropdown.open .apl-dropdown-menu {
                display: block;
            }

            .apl-submenu-content {
                display: none;
            }

            .apl-submenu.open .apl-submenu-content {
                display: block;
            }
        }


        /* ===== PRODUCT POPUP ===== */
        .product-popup-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.75);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .product-popup-box {
            background: #fff;
            width: 90%;
            max-width: 420px;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            position: relative;
        }

        .product-popup-box img {
            width: 100%;
            height: 403px;
            object-fit: cover;
            border-radius: 8px;
        }

        .product-popup-box h3 {
            margin: 15px 0 8px;
            font-size: 20px;
            color: #111;
        }

        .product-popup-box p {
            font-size: 14px;
            color: #555;
            margin-bottom: 15px;
        }

        .popup-btn {
            background: #0a58ca;
            color: #fff;
            border: none;
            padding: 10px 22px;
            border-radius: 6px;
            cursor: pointer;
        }

        .popup-close {
            position: absolute;
            top: 10px;
            right: 14px;
            font-size: 22px;
            cursor: pointer;
            font-weight: 900;
            color: #000;
        }
    </style>
</head>

<body>

    <!-- Header -->
    <!-- Neo Navbar -->
    <header class="apl-header">
        <div class="apl-container">
            <nav class="apl-navbar">

                <!-- LOGO -->
                <a href="index.php" class="apl-logo">
                    <img src="img/logo.png" alt="APL Print Pack India">
                    <!-- <span>APL Print P/ack India</span> -->
                </a>

                <!-- NAV LINKS -->
                <ul class="apl-nav-links">

                    <li><a href="index.php">Home</a></li>

                    <!-- PRODUCTS DROPDOWN -->
                    <li class="apl-dropdown">
                        <a href="#" class="apl-dropdown-toggle">
                            Products <i class="fas fa-chevron-down"></i>
                        </a>

                        <div class="apl-dropdown-menu">



                            <!-- ================= HEATERS ================= -->

                            <div class="apl-submenu">
                                <a href="porcelain-heating.php">Porcelain Heater <i class="fas fa-angle-right"></i></a>
                                <div class="apl-submenu-content">
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Ceramic Cross Heater"
                                        data-img="Product and Product categories/13.PORCELAIN,BOBBIN,CERAMIC/CERAMIC CROSS HEATER/20250805_1653_Ceramic Cross Heater_remix_01k1wxqr9keac8860xza6z1dgy_edited.png"
                                        data-text="The Ceramic Cross Heater is an efficient heating element that is manufactured for uniform heating in multiple directions.">
                                        Ceramic Cross heater
                                    </a>

                                    <!-- <a href="porcelain-heating.php">High Temp Heater</a> -->
                                </div>
                            </div>

                            <div class="apl-submenu">
                                <a href="dishwasher-heating.php">Dishwasher Heating Element</a>
                            </div>

                            <div class="apl-submenu">
                                <a href="industrial-air-heater.php">
                                    Industrial Air Heater <i class="fas fa-angle-right"></i>
                                </a>
                                <div class="apl-submenu-content">
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Combey Oven Heating Element"
                                        data-img="img/3.TUBULAR AIR HEATER/COMBEY OVEN HEATING ELEMENT/20250807_2050_Professional Wire Setup_remix_01k22g1425egnskn7d561svq00.png"
                                        data-text="A high-performance part made to deliver steady, accurate heat in combi ovens, the Combi Oven Heating Element guarantees ideal baking, steaming.">
                                        Combey Oven Heating Element</a>

                                    <a href="#"
                                        class="openProductPopup"
                                        data-title=" Finned Tubular Heater"
                                        data-img="img/3.TUBULAR AIR HEATER/FINNED TUBULAR HEATER/20250807_2030_Industrial Heating Elements_remix_01k22ex6fhfxk9d99d43tg75ne.png"
                                        data-text="This heater's long-lasting performance, energy efficiency, and dependable operation—even in a demanding environment.">
                                        Finned Tubular Heater</a>

                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="GRILLER HEATING ELEMENT"
                                        data-img="img/3.TUBULAR AIR HEATER/GRILLER HEATING ELEMENT/20250807_2113_Professional Wire Setup_remix_01k22hc0x7fjk9ksjycn4m16h8.png"
                                        data-text=" A solid and effective part, the Griller Heating Element is made to provide toasters and grills with steady, high-intensity heat.">
                                        Griller Heating Element</a>

                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Manifold Tubular Heater for Moulds"
                                        data-img="img/3.TUBULAR AIR HEATER/MANIFOLD TUBULAR HEATERS FOR MOULDS/20250807_2043_Industrial Wires and Fittings_remix_01k22fnagne5tvbh3ef4nggm4f.png"
                                        data-text="Efficient heater designed for precise and uniform mould heating Ensures fast heat transfer and reliable temperature control.">
                                        Manifold Tubular Heater for Moulds</a>

                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Oven Heating Element"
                                        data-img="img/3.TUBULAR AIR HEATER/OVEN HEATING ELEMENT/20250807_2055_Professional Heating Element Photoshoot_remix_01k22gbcy1edzvhyqh3j49mcq2.png"
                                        data-text="An excellent, long-lasting part made to ensure steady, uniform heating in electric ovens is the Oven Heating Element.">
                                        Oven Heating Element</a>

                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Pizza Oven Heating Element"
                                        data-img="img/3.TUBULAR AIR HEATER/PIZZA OVEN HEATING ELEMENT/20250807_2052_Professional Oven Installation_remix_01k22g69hzfnat5g5bc2ykef6t.png"
                                        data-text="The Pizza Oven Heating Element, made especially for pizza ovens, provides consistent heat for consistently cooked pizzas.">
                                        Pizza Oven Heating Element</a>

                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Toaster Heating Element"
                                        data-img="img/3.TUBULAR AIR HEATER/TOASTER HEATING ELEMENT/20250807_2106_Professional Metal Fittings_remix_01k22gybz1f4fa2bkcbvvbqyr0.png"
                                        data-text="A precisely engineered part of toasters, the Toaster Heating Element ensures that bread and other baked goods brown consistently">
                                        Toaster Heating Element</a>

                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="U-Shaped Air Heater"
                                        data-img="img/3.TUBULAR AIR HEATER/U-SHAPED AIR HEATER/20250807_2022_Heating Element Set_remix_01k22eegc4e2tv2rtq864ned0y.png"
                                        data-text="A flexible heating option for a range of commercial and industrial uses is the U-shaped air heater. Its distinctive U-shaped design optimizes">
                                        U-Shaped Air Heater</a>
                                </div>
                            </div>


                            <div class="apl-submenu">
                                <a href="therm.php">
                                    Thermocouple Sensors <i class="fas fa-angle-right"></i>
                                </a>
                                <div class="apl-submenu-content">
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="J-Type Thermocouple"
                                        data-img="img/11.THERMOCOUPLES/J-TYPE K-TYPE THERMOCOUPLES/20250806_2108_Professional Probe Photoshoot_remix_01k1zypazmftsb6x67zakv1gfa.png"
                                        data-text="Provides high accuracy and stability in low to medium temperature industrial operations.">
                                        J-Type Thermocouple</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="K-Type Thermocouple"
                                        data-img="img/11.THERMOCOUPLES/J-TYPE K-TYPE THERMOCOUPLES/20250806_2103_Professional Wire Setup_remix_01k1zycxnef4pvcrvmzxs52mb9.png"
                                        data-text="Ideal for general-purpose applications with a wide temperature range and robust performance.">
                                        K-Type Thermocouple</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="PT100 RTD/PT500 RTD/PT1000 RTD/PT500/Thermocouple"
                                        data-img="img/11.THERMOCOUPLES/J-TYPE K-TYPE THERMOCOUPLES/20250806_2100_Professional Thermocouple Setup_remix_01k1zy7ppzfbwtq9pj1z2tztrs.png"
                                        data-text="A flexible heating option for a range of commercial and industrial uses is the U-shaped air heater. Its distinctive U-shaped design optimizes">
                                        PT100 RTD/PT500 RTD/PT1000 RTD/PT500/Thermocouple</a>
                                </div>
                            </div>


                            <div class="apl-submenu">
                                <a href="oil-immersion-heaters.php">
                                    Oil Immersion Heater <i class="fas fa-angle-right"></i>
                                </a>
                                <div class="apl-submenu-content">
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Deep Fat Fryer Heating Element"
                                        data-img="img/6.OIL HEATER/DEEP FAT FRYER HEATING ELEMENT/20250806_1832_Unique Heating Element_remix_01k1znrv6hfm1s89nm1nn6r3nk.png"
                                        data-text="A solid and effective heating element, the Deep Fat Fryer Heating Element is made to provide commercial and industrial fryers with steady, quick heating.">
                                        Deep Fat Fryer Heating Element</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Oil Heater"
                                        data-img="img/6.OIL HEATER/OIL IMMERSION HEATER/20250806_1841_Perfect Industrial Heating Element_remix_01k1zp90xbfe9sh84dxjmt8mz0.png"
                                        data-text="Provides high-intensity and consistent heating for grills and toasters, ensuring reliable performance">
                                        Oil Heater</a>
                                </div>
                            </div>


                            <div class="apl-submenu">
                                <a href="bobbin-type-immersion.php">Bobbin Type Immersion Heater</a>
                            </div>

                            <div class="apl-submenu">
                                <a href="pencil-cartridge-heaters.php">
                                    Pencil Cartridge Heater <i class="fas fa-angle-right"></i>
                                </a>
                                <div class="apl-submenu-content">
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="D-Type Cartridge Heater"
                                        data-img="img/9.CARTRIDGE HEATERS/D-TYPE CARTRIDGE HEATER/20250806_1534_Unique Professional Photoshoot_remix_01k1zbhryje1ztd0b60vgqh07m.png"
                                        data-text="High-efficiency heater designed for precise and uniform heating Offers fast heat transfer with reliable and stable performance.">
                                        D-Type Cartridge Heater</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="High & Medium Watt Density Cartridge Heater"
                                        data-img="img/9.CARTRIDGE HEATERS/HIGH & MEDIUM WATT DENSITY CARTRIDGE HEATER/20250806_1541_Professional Photoshoot Setup_remix_01k1zbzn7xe5fawmsrsaswc8mq.png"
                                        data-text="Designed for applications requiring controlled and efficient heating Provides uniform heat output with high reliability and durability ">
                                        High & Medium Watt Density Cartridge Heater</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Low Watt Density"
                                        data-img="img/9.CARTRIDGE HEATERS/LOW-WATT DENSITY CARTRIDGE HEATER/20250806_1546_Professional Tools Set_remix_01k1zca1ctfrm9z8ypw7rz0f9h.png"
                                        data-text="Designed for gentle and uniform heating to prevent material damage Ideal for continuous operation and long service life applications.">
                                        Low Watt Density</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="L-Type Cartridge Heater"
                                        data-img="img/9.CARTRIDGE HEATERS/L-TYPE CARTRIDGE HEATER/20250806_1553_Custom Heating Elements_remix_01k1zcnt30f288qeap43ayq1h9.png"
                                        data-text="Designed for efficient and uniform heat distribution Ideal for moulds, dies, and precision industrial heating applications.">
                                        L-Type Cartridge Heater</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Square Pipe Cartridge Heater"
                                        data-img="img/9.CARTRIDGE HEATERS/SQUARE PIPE CARTRIDGE HEATER/20250806_1603_Professional Cartridge Heater Photoshoot_remix_01k1zd7jtef36rsfy6d7br8pqt.png"
                                        data-text="Provides uniform and efficient heating with a square pipe design Ideal for moulds, dies, and custom industrial heating applications.">
                                        Square Pipe Cartridge Heater</a>
                                </div>
                            </div>


                            <div class="apl-submenu">
                                <a href="ceramic-infrard-heaters.php">Ceramic Infrared Heater</a>
                            </div>

                            <div class="apl-submenu">
                                <a href="iR-infrared-heaters.php">IR Infrared Heater</a>
                            </div>

                            <div class="apl-submenu">
                                <a href="finned-strip-heaters.php">
                                    Finned Strip Heater <i class="fas fa-angle-right"></i>
                                </a>
                                <div class="apl-submenu-content">
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Ceramic Strip Heater"
                                        data-img="img/2.STRIP HEATER/CERAMIC STRIP HEATER/20250806_2134_Professional Heater Element Diagram_remix_01k2005703erkan86vxf86ann9.png"
                                        data-text="A portable and effective heating option for quick and even heat distribution is the Ceramic Strip Heater. Its superior thermal conductivity, durability.">
                                        Ceramic Strip Heater</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Mica Strip Heater"
                                        data-img="img/2.STRIP HEATER/MICA STRIP HEATER/20250805_1412_Mica Strip Heater_simple_compose_01k1wmh411ee9rn65drxv588vs.png"
                                        data-text="The Mica Strip Heater is a dependable and effective heating element. Its long-lasting mica insulation allows it to withstand high temperatures">
                                        Mica Strip Heater</a>
                                </div>
                            </div>


                            <div class="apl-submenu">
                                <a href="hot-runner-manifold.php">Hot Runner Manifold Tubular Heater</a>
                            </div>

                            <div class="apl-submenu">
                                <a href="finned-tabular-heater.php">Finned Tubular Heater</a>
                            </div>

                            <div class="apl-submenu">
                                <a href="silica-glass-heaters.php">
                                    Silica Glass Heater <i class="fas fa-angle-right"></i>
                                </a>
                                <div class="apl-submenu-content">
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Silica Heater"
                                        data-img="img/4.ALKALINE AND CHEMICAL HEATERS/SILICA HEATER/ChatGPT Image Aug 5, 2025, 03_19_28 PM.png"
                                        data-text="High-temperature heater made from durable silica material Provides fast, uniform heating with excellent thermal efficiency.">
                                        Silica Heater</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Glass Heater"
                                        data-img="img/4.ALKALINE AND CHEMICAL HEATERS/GLASS HEATER/20250805_1518_Immersion Water Heaters_remix_01k1wr9m75fxd8y0chm6acxm2w.png"
                                        data-text="High-efficiency heating solution with rapid heat transfer and long-term durability.">
                                        Glass Heater</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Bobbin Type"
                                        data-img="img/4.ALKALINE AND CHEMICAL HEATERS/BOBBIN-TYPE IMMERSION HEATER (IN SS AND LEAD)/ChatGPT Image Aug 5, 2025, 03_24_17 PM.png"
                                        data-text="Designed for efficient and uniform surface heating Ideal for plastic processing machines and industrial heating applications.">
                                        Bobbin Type</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Alkaline Immersion Heater"
                                        data-img="img/4.ALKALINE AND CHEMICAL HEATERS/ALKALINE IMMERSION HEATER/20250806_1752_Unique Photoshoot Concept_remix_01k1zkfdf6e8mbhcyrjnpqweeq.png"
                                        data-text="The Alkaline Immersion Heater is specifically used for the heating of alkaline solutions in industry. Made from high-grade">
                                        Alkaline Immersion Heater</a>
                                </div>
                            </div>


                            <div class="apl-submenu">
                                <a href="silicon-carbide-heating.php">
                                    Silicon Carbide Heater <i class="fas fa-angle-right"></i>
                                </a>
                                <div class="apl-submenu-content">
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Dumbbell Type"
                                        data-img="img/15.SILICON CARBIDE AND COIL HEATING ELEMENTS/DUMBELL TYPE SILICON CARBIDE HEATING ELEMENT/20250806_2042_Professional Bar Design_remix_01k1zx7w49f2da0b8a1w3s26b5.png"
                                        data-text="The Dumbbell Shape Silicon Carbide Heating Element boasts a special shape with the benefits of uniform heat distribution and effective energy transfer.">
                                        Dumbbell Type</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Resistance Wire Coil Heating"
                                        data-img="img/15.SILICON CARBIDE AND COIL HEATING ELEMENTS/RESISTANCE WIRE COIL HEATING ELEMENT/20250806_2057_Professional Coil Photoshoot_remix_01k1zy1zdme2c8awbn6x5vwmtc.png"
                                        data-text="Resistance Wire Coil Heating Element is suitable for precise heating in industrial and laboratory use.">
                                        Resistance Wire Coil Heating</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Standard Silicon Carbide Heater"
                                        data-img="img/15.SILICON CARBIDE AND COIL HEATING ELEMENTS/STANDARD SILICON CARBIDE HEATING ELEMENT/20250806_2028_Professional Photoshoot Tubes_remix_01k1zwckvpf9gammygq05mmktn.png"
                                        data-text="Standard Silicon Carbide Heating Element provides stable and consistent heat for industrial furnaces and kilns.">
                                        Standard Silicon Carbide Heater</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="U-Type Silicon Carbide Heater"
                                        data-img="img/15.SILICON CARBIDE AND COIL HEATING ELEMENTS/U-TYPE SILICON CARBIDE HEATING ELEMENT/20250806_2049_Professional Studio Setup_remix_01k1zxj9gxeebsw6vegj50gkfv.png"
                                        data-text="It has a U-shaped design, offering uniform heating on two sides, and is appropriate for furnaces, kilns, and high-temperature ovens.">
                                        U-Type Silicon Carbide Heater</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="W-Type Silicon Carbide Heater"
                                        data-img="img/15.SILICON CARBIDE AND COIL HEATING ELEMENTS/W-TYPE SILICON CARBIDE HEATING ELEMENT/20250806_2051_Unique Photoshoot Styling_remix_01k1zxqv5rehbrjpdy557cv5nk.png"
                                        data-text="High-temperature heater designed for extreme heating conditions Offers excellent thermal efficiency and long service life in industrial furnaces.">
                                        W-Type Silicon Carbide Heater</a>
                                </div>
                            </div>


                            <div class="apl-submenu">
                                <a href="industrial-water-heaters.php">
                                    Industrial Water Heater <i class="fas fa-angle-right"></i>
                                </a>
                                <div class="apl-submenu-content">
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Bain Marie Heating Element"
                                        data-img="img/1.IMMERSION WATER HEATER/BAIN MARIE HEATING ELEMENT/20250807_1916_Industrial Component Close-Up_remix_01k22antnze3ssfemh9ybajptm.png"
                                        data-text="Tailored solutions for specific dishwasher models and specialized applications with custom specifications.">
                                        Bain Marie Heating Element</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Coffee Machine Heating Element"
                                        data-img="img/1.IMMERSION WATER HEATER/COFFEE MACHINE HEATING ELEMENT/20250807_1923_Electrical Component Photograph_remix_01k22b2z7afxwtv8zhktqva6cw.png"
                                        data-text="A carefully engineered part, the Coffee Machine Heating Element provides quick and reliable heating for coffee makers.">
                                        Coffee Machine Heating Element</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Commercial Water Heater"
                                        data-img="img/1.IMMERSION WATER HEATER/COMMERCIAL WATER HEATER/WhatsApp Image 2025-08-07 at 7.37.47 PM.jpeg"
                                        data-text="For businesses, hotels, restaurants, and industrial applications, the Commercial Water Heater is a strong and dependable solution that offers a consistent supply of hot water.">
                                        Commercial Water Heater</a>
                                    <!-- <a href="#"
                                        class="openProductPopup"
                                        data-title="Mica Strip Heater"
                                        data-img="img/15.SILICON CARBIDE AND COIL HEATING ELEMENTS/W-TYPE SILICON CARBIDE HEATING ELEMENT/20250806_2051_Unique Photoshoot Styling_remix_01k1zxqv5rehbrjpdy557cv5nk.png"
                                        data-text="High-temperature heater designed for extreme heating conditions Offers excellent thermal efficiency and long service life in industrial furnaces.">
                                        Dishwasher Heating Element</a> -->
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Kettle Element"
                                        data-img="img/1.IMMERSION WATER HEATER/KETTLE ELEMENT/20250807_1950_Industrial Light Fitting_remix_01k22cmkp8fp2vtnp1cnd5bzyw.png"
                                        data-text="A high-efficiency heating element called the Kettle Element is made to quickly heat water in electric kettles.">
                                        Kettle Element</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Steam & Sauna Heating Element"
                                        data-img="img/1.IMMERSION WATER HEATER/STEAM AND SAUNA HEATING ELEMENT/20250807_2002_Industrial Heating Element_remix_01k22da3mcf5fb4jm0frn9gyk5.png"
                                        data-text="The high-performance, durable Steam and Sauna Heating Element is made to effectively produce and sustain heat in saunas and steam rooms.">
                                        Steam & Sauna Heating Element</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Washing Machine Heating Element"
                                        data-img="img/1.IMMERSION WATER HEATER/WASHING MACHINE HEATING ELEMENT/20250807_1946_Electric Heater Element_remix_01k22cdfw2eeytdn6rpysh807j.png"
                                        data-text="A solid and effective part, the washing machine heating element heats water rapidly and reliably throughout wash cycles">
                                        Washing Machine Heating Element</a>
                                </div>
                            </div>


                            <div class="apl-submenu">
                                <a href="aluminum-cast-in.php">
                                    Aluminium Cast-in Heater <i class="fas fa-angle-right"></i>
                                </a>
                                <div class="apl-submenu-content">
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Brass Cast-in Heater"
                                        data-img="img/7.COIL HEATER AND HOT RUNNERS/MINI COIL HEATER/20250806_1807_Professional Coil Photoshoot_remix_01k1zmc174fc7arsa96ymqdrff.png"
                                        data-text=", small appliances, and industrial equipment, it delivers efficient, consistent heating with rapid temperature response.">
                                        Brass Cast-in Heater</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Cast-in Mica Tubular Heater"
                                        data-img="img/8.CAST-IN HEATERS/CAST-IN-MICRO TUBULAR HEATER/20250806_1816_Professional Abstract Photography_remix_01k1zmvnc1ecytma9a2qsx0828.png"
                                        data-text="The Cast-In Micro Tubular Heater features compact size combined with high efficiency, including a corrosion-resistant casing for durability over the long term.">
                                        Cast-in Mica Tubular Heater</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Mini Coil Heater Cast in Brass"
                                        data-img="img/8.CAST-IN HEATERS/MINI COIL HEATER CAST-IN BRASS/20250806_1818_Professional Photoshoot Setup_remix_01k1zn0377fvkaghaq6dmtwep0.png"
                                        data-text="The Mini Coil Heater Cast-In Brass provides a compact but strong heating solution in corrosion-resistant brass casing.">
                                        Mini Coil Heater Cast in Brass</a>
                                </div>
                            </div>


                            <div class="apl-submenu">
                                <a href="coil-nozzle-heater.php">Coil & Nozzle Heater <i class="fas fa-angle-right"></i></a>

                                <div class="apl-submenu-content">
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Micro Tubular Coiled Heater"
                                        data-img="img/8.CAST-IN HEATERS/BRASS CAST-IN HEATER/20250805_1741_Industrial Brass Component_remix_01k1x0fe3xe3vsqm3d581apwcj.png"
                                        data-text="The Brass Cast-In Heater consists of a high-performance heating element housed in resilient brass, offering superior thermal conductivit">
                                         Micro Tubular Coiled Heater</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Mini Coil Heater"
                                        data-img="img/7.COIL HEATER AND HOT RUNNERS/MINI COIL HEATER/20250806_1805_Unique Heat Element_remix_01k1zm75z8fwsscm3536a6mcwn.png"
                                        data-text="Mini Coil Heater is a compact, high-performance heating solution designed for precise and uniform temperature control.">
                                        Mini Coil Heater</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Nozzle Heater"
                                        data-img="img/7.COIL HEATER AND HOT RUNNERS/MICRO TUBULAR COILED HEATER/20250805_1644_Coiled Heating Elements_remix_01k1wx6ts0fbcavedmktrb6ett.png"
                                        data-text="Coil Heaters and Hot Runners are high-precision heating solutions engineered to meet effective heat transfe.">
                                        Nozzle Heater</a>
                                </div>
                            </div>

                             <div class="apl-submenu">
                                <a href="band-heater.php">Band Heater<i class="fas fa-angle-right"></i></a>

                                <div class="apl-submenu-content">
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Aluminium Cast in Band"
                                        data-img="img/10.BAND HEATER/ALUMINIUM CAST-IN BAND HEATER/20250807_1846_Industrial Component Close-Up_remix_01k228z8j8ff4bdger8gn7cw5v.png"
                                        data-text="Aluminium Cast-In Band Heater is a robust and high-efficiency heating solution designed for uniform heat distribution on cylindrical surfaces.">
                                         Aluminium Cast in Band</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Ceramic Band Heate"
                                        data-img="img/10.BAND HEATER/CERAMIC BAND HEATER/20250807_1848_Professional Heater Photoshoot_remix_01k2293n7afkpsg9tdg0xfwxyx.png"
                                        data-text="The Ceramic Band Heater is designed for high-temperature use, providing superior thermal efficiency and durability.">
                                        Ceramic Band Heate</a>
                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Mica Band Heater"
                                        data-img="img/10.BAND HEATER/MICA BAND HEATER/20250807_1853_Professional Heating Elements Display_remix_01k229c41aem3b9bxsr9rrk6g9.png"
                                        data-text="It provides uniform heating, shorter heat-up times, and lower power consumption, making it ideal for industrial applications where energy conservation and consistent">
                                        Mica Band Heater</a>
                                     <a href="#"
                                        class="openProductPopup"
                                        data-title="Mica Nozzle Heater"
                                        data-img="img/10.BAND HEATER/MICA NOZZLE HEATER/20250807_1858_Futuristic Wire Assembly_remix_01k229mmasfnnv5xzry1t8gwk9.png"
                                        data-text="The Mica Nozzle Heater is particularly meant for nozzle heating in plastic injection and extrusion machines.">
                                        Mica Nozzle Heater</a>

                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Power Save Ceramic Band Heater"
                                        data-img="img/10.BAND HEATER/POWER SAVE CERAMIC BAND HEATER/20250807_1903_Industrial Component Close-Up_remix_01k229y4tdfc1tnn588ravafcj.png"
                                        data-text="Power Save Ceramic Band Heater is both energy-efficient and conservational. Its high-end ceramic insulation minimizes heat loss and provides better uniformity of temperature.">
                                        Power Save Ceramic Band Heater</a>

                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Power Save Mica Band Heater"
                                        data-img="img/10.BAND HEATER/POWER SAVE CERAMIC BAND HEATER/20250807_1903_Industrial Component Close-Up_remix_01k229y4tdfc1tnn588ravafcj.png"
                                        data-text="The Power Save Mica Band Heater provides greater energy efficiency from better mica insulation">
                                        Power Save Mica Band Heater</a>

                                    <a href="#"
                                        class="openProductPopup"
                                        data-title="Sealed Mica Nozzle"
                                        data-img="img/10.BAND HEATER/SEALED MICA NOZZLE HEATER/20250807_1908_Professional Wires and Fittings_remix_01k22a6x6wf12a881k2g896jx7.png"
                                        data-text="The Power Save Mica Band Heater provides greater energy efficiency from better mica insulation">
                                        Sealed Mica Nozzle</a>






                                </div>
                            </div>


                        </div>
                    </li>

                    <li><a href="about.php">About</a></li>
                    <li><a href="contact-us.php">Contact</a></li>

                </ul>

                <!-- HAMBURGER -->
                <div class="apl-hamburger">
                    <i class="fas fa-bars"></i>
                </div>

            </nav>
        </div>
    </header>


    <!-- PRODUCT POPUP -->
    <div id="productPopup" class="product-popup-overlay">
        <div class="product-popup-box">
            <span class="popup-close">&times;</span>

            <img id="popupImg" src="" alt="Product">

            <h3 id="popupTitle"></h3>

            <p id="popupText"></p>

            <a href="contact-us.php" class="popup-btn">Get a Quote</a>
        </div>
    </div>



    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const hamburger = document.querySelector(".apl-hamburger");
            const navLinks = document.querySelector(".apl-nav-links");
            const dropdownToggle = document.querySelector(".apl-dropdown-toggle");
            const dropdown = document.querySelector(".apl-dropdown");

            // Hamburger toggle
            hamburger.addEventListener("click", function() {
                navLinks.classList.toggle("active");
            });

            // Products dropdown toggle (mobile)
            dropdownToggle.addEventListener("click", function(e) {
                e.preventDefault();
                dropdown.classList.toggle("open");
            });

            // Submenu toggle (mobile)
            document.querySelectorAll(".apl-submenu > a").forEach(menu => {
                menu.addEventListener("click", function(e) {
                    if (window.innerWidth <= 991) {
                        e.preventDefault();
                        this.parentElement.classList.toggle("open");
                    }
                });
            });

        });



        document.querySelectorAll(".openProductPopup").forEach(item => {
            item.addEventListener("click", function(e) {
                e.preventDefault();

                document.getElementById("popupTitle").innerText = this.dataset.title;
                document.getElementById("popupText").innerText = this.dataset.text;
                document.getElementById("popupImg").src = this.dataset.img;

                document.getElementById("productPopup").style.display = "flex";
            });
        });

        // close popup
        document.querySelector(".popup-close").onclick = () => {
            document.getElementById("productPopup").style.display = "none";
        };

        // outside click close
        document.getElementById("productPopup").onclick = (e) => {
            if (e.target.id === "productPopup") {
                e.target.style.display = "none";
            }
        };
    </script>