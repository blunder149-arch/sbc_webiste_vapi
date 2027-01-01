<?php
require_once('connection.inc.php');
require_once('functions.inc.php');
$cat_res = mysqli_query($con, "select * from categories where status=1 order by id asc");
$cat_arr = array();
while ($row = mysqli_fetch_assoc($cat_res)) {
    $cat_arr[] = $row;
}

if (isset($_SESSION['USER_LOGIN'])) {
    $uid = $_SESSION['USER_ID'];
    if (isset($_GET['wishlist_id'])) {
        $wid = get_safe_value($con, $_GET['wishlist_id']);
        mysqli_query($con, "delete from wishlist where id='$wid' and user_id='$uid'");
    }
    $wishlist_count = mysqli_num_rows(mysqli_query($con, "select product.name,product.image,product.price,product.mrp,wishlist.id from product,wishlist where wishlist.product_id=product.id and wishlist.user_id='$uid'"));
}


$script_name = $_SERVER['SCRIPT_NAME'];
$script_name_arr = explode('/', $script_name);
$mypage = $script_name_arr[count($script_name_arr) - 1];

$meta_title = "Bag Closer Machine & Threads | Shree Balaji Corporation";
$meta_desc = "Wholesale trader & supplier of Bag Closer Machines, Garlon Threads, Armstitch Machines & Spare Parts in Vapi, Gujarat & all over India.";
$meta_keyword = "Bag Closer Machine, Portable Bag Closer Machine, Bag Sewing Machine, Revo Bag Closer Machine, LPI Bag Closer Machine, APL Bag Closer Machine, Bag Closer Machine Spare Parts, Garlon Threads, Threadlon Threads, PP Bag Stitching Thread, Armstitch Machine, Overlock Piece Joining Machine, Conveyor Bag Closing System, Bag Closer Machine Repairing Service, Shree Balaji Corporation, Vapi, Gujarat, India, Pan India Supplier";
$canonical_url = SITE_PATH;
$og_image = SITE_PATH . 'images/logo.svg';

if ($mypage == 'products.php') {
    $product_id = 0;
    if (isset($_GET['slug']) && $_GET['slug'] != '') {
        $product_id = get_category_id_by_slug($con, $_GET['slug']);
    } elseif (isset($_GET['id'])) {
        $product_id = intval($_GET['id']);
    }
    if ($product_id > 0) {
        $cat_info = mysqli_fetch_assoc(mysqli_query($con, "select * from categories where id='$product_id'"));
        $cat_title = $cat_info ? $cat_info['categories'] : '';
        $cat_slug = $cat_title !== '' ? make_slug($cat_title) : '';
        if ($cat_slug !== '') {
            $canonical_url = SITE_PATH . 'products/' . $cat_slug;
        }
        if ($cat_info && !empty($cat_info['image'])) {
            $og_image = PRODUCT_IMAGE_SITE_PATH . $cat_info['image'];
        }

        $cat_prod_names = [];
        $cp_res = mysqli_query($con, "select name from product where categories_id='$product_id' and status=1 order by id asc limit 5");
        if ($cp_res) {
            while ($cp_row = mysqli_fetch_assoc($cp_res)) {
                if (!empty(trim($cp_row['name']))) {
                    $cat_prod_names[] = trim($cp_row['name']);
                }
            }
        }

        if ($cat_info && !empty(trim($cat_info['meta_title'] ?? ''))) {
            $meta_title = trim($cat_info['meta_title']);
        } elseif ($cat_title !== '') {
            $meta_title = $cat_title . ' | Shree Balaji Corporation, India';
            if (strlen($meta_title) > 60) {
                $meta_title = $cat_title . ' | Shree Balaji Corporation';
            }
        }

        if ($cat_info && !empty(trim($cat_info['meta_desc'] ?? ''))) {
            $meta_desc = trim($cat_info['meta_desc']);
        } elseif ($cat_title !== '') {
            $prod_list_str = !empty($cat_prod_names) ? implode(', ', array_slice($cat_prod_names, 0, 3)) : $cat_title;
            $meta_desc = $cat_title . ' by Shree Balaji Corporation, Vapi, Gujarat: ' . $prod_list_str . '. Wholesale supplier across India.';
            if (strlen($meta_desc) > 160) {
                $meta_desc = preg_replace('/\s+\S*$/', '', substr($meta_desc, 0, 156)) . '...';
            }
        }

        if ($cat_info && !empty(trim($cat_info['meta_keyword'] ?? ''))) {
            $meta_keyword = trim($cat_info['meta_keyword']);
        } elseif ($cat_title !== '') {
            $kw_parts = array_unique(array_merge([$cat_title], $cat_prod_names, ['Shree Balaji Corporation', 'Vapi', 'Gujarat', 'India']));
            $meta_keyword = implode(', ', $kw_parts);
        }
    }
} elseif ($mypage == 'all-products.php') {
    $meta_title = 'All Products | Shree Balaji Corporation, Gujarat, India';
    $meta_desc = 'Explore Bag Closer Machines, Garlon Threads, Armstitch, Overlock & Conveyor Systems by Shree Balaji Corporation, Vapi, Gujarat — supplied across India.';
    $canonical_url = SITE_PATH . 'all-products';
} elseif ($mypage == 'about-us.php') {
    $meta_title = 'About Us | Shree Balaji Corporation, Gujarat, India';
    $meta_desc = 'About Shree Balaji Corporation, Vapi, Gujarat — trusted wholesale supplier of Revo & LPI bag closer machines, threads & spare parts across India.';
    $canonical_url = SITE_PATH . 'about-us';
} elseif ($mypage == 'our-services.php') {
    $meta_title = 'Bag Closer Repair & Maintenance | Shree Balaji Corporation';
    $meta_desc = '24-hour Bag Closer Machine repairing and maintenance services with genuine spare parts in Vapi, Gujarat & across India by Shree Balaji Corporation.';
    $canonical_url = SITE_PATH . 'our-services';
} elseif ($mypage == 'contact-us.php') {
    $meta_title = 'Contact Us | Shree Balaji Corporation, Gujarat, India';
    $meta_desc = 'Contact Shree Balaji Corporation in Vapi, Gujarat for Bag Closer Machines, Garlon Threads & spare parts across India. Call +91 97690 60466.';
    $canonical_url = SITE_PATH . 'contact-us';
} elseif ($mypage == 'search-products.php') {
    $meta_title = 'Search Products | Shree Balaji Corporation, India';
    $meta_desc = 'Search Bag Closer Machines, Garlon Threads, Spare Parts, Armstitch & Overlock Machines at Shree Balaji Corporation, Vapi, Gujarat, India.';
    $canonical_url = SITE_PATH . 'search-products';
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <base href="<?php echo SITE_PATH; ?>" />
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="title" content="<?php echo htmlspecialchars($meta_title, ENT_QUOTES, 'UTF-8'); ?>" />
    <meta name="description" content="<?php echo htmlspecialchars($meta_desc, ENT_QUOTES, 'UTF-8'); ?>" />
    <meta name="keywords" content="<?php echo htmlspecialchars($meta_keyword, ENT_QUOTES, 'UTF-8'); ?>" />
    <meta name="author" content="Shree Balaji Corporation" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($meta_title, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="robots" content="index,follow" />
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url, ENT_QUOTES, 'UTF-8'); ?>" />
    <!-- Open Graph / Social Preview -->
    <meta property="og:type" content="website" />
    <meta property="og:title" content="<?php echo htmlspecialchars($meta_title, ENT_QUOTES, 'UTF-8'); ?>" />
    <meta property="og:description" content="<?php echo htmlspecialchars($meta_desc, ENT_QUOTES, 'UTF-8'); ?>" />
    <meta property="og:url" content="<?php echo htmlspecialchars($canonical_url, ENT_QUOTES, 'UTF-8'); ?>" />
    <meta property="og:site_name" content="Shree Balaji Corporation" />
    <meta property="og:image" content="<?php echo htmlspecialchars($og_image, ENT_QUOTES, 'UTF-8'); ?>" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?php echo htmlspecialchars($meta_title, ENT_QUOTES, 'UTF-8'); ?>" />
    <meta name="twitter:description" content="<?php echo htmlspecialchars($meta_desc, ENT_QUOTES, 'UTF-8'); ?>" />
    <?php
    $local_business_schema = [
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        'name' => 'Shree Balaji Corporation',
        'url' => SITE_PATH,
        'logo' => SITE_PATH . 'images/logo.svg',
        'image' => SITE_PATH . 'images/logo.svg',
        'telephone' => '+91-9769060466',
        'email' => 'sbc_vapi@yahoo.co.in',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Plot no. 1101/E, Sun Crane Compound, 3rd Phase, GIDC',
            'addressLocality' => 'Vapi',
            'addressRegion' => 'Gujarat',
            'postalCode' => '396195',
            'addressCountry' => 'IN'
        ],
        'areaServed' => [
            ['@type' => 'City', 'name' => 'Vapi'],
            ['@type' => 'State', 'name' => 'Gujarat'],
            ['@type' => 'Country', 'name' => 'India']
        ],
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                'opens' => '09:00',
                'closes' => '19:00'
            ]
        ]
    ];
    ?>
    <script
        type="application/ld+json"><?php echo json_encode($local_business_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
    <?php if ($mypage !== 'index.php'):
        $crumb_name = $meta_title;
        if ($mypage === 'products.php' && !empty($cat_title))
            $crumb_name = $cat_title;
        elseif ($mypage === 'about-us.php')
            $crumb_name = 'About Us';
        elseif ($mypage === 'all-products.php')
            $crumb_name = 'All Products';
        elseif ($mypage === 'our-services.php')
            $crumb_name = 'Our Services';
        elseif ($mypage === 'contact-us.php')
            $crumb_name = 'Contact Us';
        elseif ($mypage === 'search-products.php')
            $crumb_name = 'Search Products';
        $breadcrumb_schema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => SITE_PATH],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $crumb_name, 'item' => $canonical_url]
            ]
        ];
        ?>
        <script
            type="application/ld+json"><?php echo json_encode($breadcrumb_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
    <?php endif; ?>
    <!-- favicon icon -->
    <link rel="shortcut icon" href="images/fav.svg" />
    <!-- bootstrap -->
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css" />
    <!-- animate -->
    <link rel="stylesheet" type="text/css" href="css/animate.css" />
    <!-- owl-carousel -->
    <link rel="stylesheet" type="text/css" href="css/owl.carousel.css" />
    <!-- fontawesome -->
    <link rel="stylesheet" type="text/css" href="css/font-awesome.css" />
    <!-- themify -->
    <link rel="stylesheet" type="text/css" href="css/themify-icons.css" />
    <!-- flaticon -->
    <link rel="stylesheet" type="text/css" href="css/flaticon.css" />
    <!-- fontello -->
    <link rel="stylesheet" type="text/css" href="css/fontello.css" />
    <!-- REVOLUTION LAYERS STYLES -->
    <link rel="stylesheet" type="text/css" href="revolution/css/layers.css" />
    <link rel="stylesheet" type="text/css" href="revolution/css/settings.css" />
    <!-- prettyphoto -->
    <link rel="stylesheet" type="text/css" href="css/prettyPhoto.css" />
    <!-- shortcodes -->
    <link rel="stylesheet" type="text/css" href="css/shortcodes.css" />
    <!-- main -->
    <link rel="stylesheet" type="text/css" href="css/main.css" />
    <!--Color Switcher Mockup-->
    <link rel="stylesheet" type="text/css" href="css/color-switcher.css" />
    <!--Color Themes-->
    <link id="switcher-color" href="css/colors/default-color.css" rel="stylesheet" />
    <!-- responsive -->
    <link rel="stylesheet" type="text/css" href="css/responsive.css" />
    <!-- Google Tag Manager -->
    <script>(function (w, d, s, l, i) {
            w[l] = w[l] || []; w[l].push({
                'gtm.start':
                    new Date().getTime(), event: 'gtm.js'
            }); var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-PHDKP9L9');</script>
    <!-- End Google Tag Manager -->
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PHDKP9L9" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <!--page start-->
    <div class="page">
        <!--header start-->
        <header id="masthead" class="header cmt-header-style-04">
            <!-- cmt-topbar-wrapper -->
            <div class="cmt-topbar-wrapper cmt-bgcolor-grey clearfix">
                <div class="container">
                    <div class="cmt-topbar-content">
                        <div class="topbar-left text-left top-contact d-none d-sm-block">
                            <ul class="top-contact cmt-textcolor-white cmt-highlight-left">
                                <li class="list-inline-item font-w-500">Your Trusted 24 Hours Service Provider!</li>
                            </ul>
                            <div class="topbar-btn d-inline-block">
                                <a target="_blank" href="https://goo.gl/maps/SeyxUNZyz8xTij8S8"
                                    class="cmt-btn btn-inline cmt-btn-size-sm cmt-icon-btn-right">Find Us On Map <i
                                        class="ti ti-arrow-right"></i></a>
                            </div>
                        </div>
                        <div class="topbar-right text-right">
                            <ul class="top-contact">
                                <li>
                                    <strong class="cmt-textcolor-darkgrey"><i class="fa fa-phone"></i>Talk To Expert
                                        :</strong> <a href="tel:919769060466"><span class="tel-no">+91 97690 60466
                                        </span></a>
                                </li>
                                <li>
                                    <div class="cmt-social-links-wrapper list-inline">
                                        <ul class="social-icons">
                                            <li>
                                                <a href="tel:919737699198"><i class="fa fa-phone"></i></a>
                                            </li>
                                            <li>
                                                <a class="d-xl-none" target="_blank"
                                                    href="whatsapp://send?phone=919769060466"><i
                                                        class="fa fa-whatsapp"></i></a>
                                                <a class="d-none d-sm-block" target="_blank"
                                                    href="https://web.whatsapp.com/send?phone=919769060466"><i
                                                        class="fa fa-whatsapp"></i></a>

                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- cmt-topbar-wrapper end -->
            <!-- cmt-header-wrap -->
            <div class="cmt-header-wrap">
                <!-- cmt-stickable-header-w -->
                <div id="cmt-stickable-header-w" class="cmt-stickable-header-w clearfix">
                    <div id="site-header-menu" class="site-header-menu">
                        <div class="site-header-menu-inner cmt-stickable-header">
                            <div class="container">
                                <!--site-navigation -->
                                <div id="site-navigation" class="site-navigation">
                                    <div class="site-navigation-content d-xl-flex flex-row">
                                        <div class="cmt-menu-toggle">
                                            <input type="checkbox" id="menu-toggle-form" />
                                            <label for="menu-toggle-form" class="cmt-menu-toggle-block">
                                                <span class="toggle-block toggle-blocks-1"></span>
                                                <span class="toggle-block toggle-blocks-2"></span>
                                                <span class="toggle-block toggle-blocks-3"></span>
                                            </label>
                                        </div>
                                        <!-- site-branding -->
                                        <div class="site-branding d-xl-flex flex-colum justify-content-center mr-auto">
                                            <a class="home-link" href="index" title="Shree Balaji Corporation"
                                                rel="home">
                                                <img style="width: 287px;" id="logo" class="img-center"
                                                    src="images/logo.svg" alt="logo" />
                                            </a>
                                        </div>
                                        <!-- site-branding end -->

                                        <!-- nav -->
                                        <nav id="menu" class="menu">
                                            <ul class="dropdown">
                                                <li><a href="index">Home</a></li>
                                                <li><a href="about-us">About Us</a></li>
                                                <li class="has-submenu">
                                                    <a href="javascript:void(0);">Our Products</a>
                                                    <ul class="sub-menu">
                                                        <?php
                                                        foreach ($cat_arr as $list) {
                                                            ?>
                                                            <li><a
                                                                    href="products/<?php echo make_slug($list['categories']); ?>"><?php echo $list['categories']; ?></a>
                                                            </li>
                                                        <?php } ?>

                                                    </ul>
                                                </li>
                                                <li><a href="our-services">Services</a></li>
                                                <li><a href="contact-us">Contact Us</a></li>
                                            </ul>
                                        </nav>
                                        <!-- nav end -->
                                        <!-- header-icons -->
                                        <div class="cmt-header-icons">
                                            <div class="cmt-header-icon cmt-header-search-link">
                                                <a href="#" class="sclose"><i class="fa fa-search"></i></a>
                                                <div class="cmt-search-overlay">
                                                    <form method="get" class="cmt-site-searchform"
                                                        action="search-products">
                                                        <div class="w-search-form-h">
                                                            <div class="w-search-form-row">
                                                                <div class="w-search-input">
                                                                    <input type="search" name="str"
                                                                        class="field searchform-s"
                                                                        placeholder="Type Word Then Enter..." />
                                                                    <button type="submit">
                                                                        <i class="ti ti-search"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- header-icons end -->
                                    </div>
                                </div>
                                <!-- site-navigation end-->
                            </div>
                        </div>
                    </div>
                </div>
                <!-- cmt-stickable-header-w end-->
            </div>
            <!--cmt-header-wrap end -->
        </header>
        <!--header end-->