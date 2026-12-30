<?php 
require('connection.inc.php');
require('functions.inc.php');
$cat_res=mysqli_query($con,"select * from categories where status=1 order by id asc limit 6");
$cat_arr=array();
while($row=mysqli_fetch_assoc($cat_res))
{
	$cat_arr[]=$row;
}

if(isset($_SESSION['USER_LOGIN']))
{
	$uid=$_SESSION['USER_ID'];
	if(isset($_GET['wishlist_id']))
	{
		$wid=get_safe_value($con,$_GET['wishlist_id']);
		mysqli_query($con,"delete from wishlist where id='$wid' and user_id='$uid'");
	}
	$wishlist_count=mysqli_num_rows(mysqli_query($con,"select product.name,product.image,product.price,product.mrp,wishlist.id from product,wishlist where wishlist.product_id=product.id and wishlist.user_id='$uid'"));
}


$script_name=$_SERVER['SCRIPT_NAME'];
$script_name_arr=explode('/',$script_name);
$mypage=$script_name_arr[count($script_name_arr)-1];

$meta_title="Shree Balaji Corporation, Vapi - Wholesale Trader of Bag Closer Machine, Portable Bag Closer Machine, Bag Sewing Machine, Revo Bag Closer Machine, Revo Overlock Machine, LPI Bag Closer Machine, Double Stitch Bag Closer Machine, Polyester Threads, PP Threads, Single Stitch Bag Closer Machine, Bag Stitching Machine, Heavy Duty Bag Closer Machine, Garlon Threads, Threadlon Threads";
$meta_desc="Wholesale Trader of Bag Closer Machine, Bag Closer Machine Spare Parts & Garlon Threads offered by Shree Balaji Corporation from Vapi, Gujarat, India";
$meta_keyword="Bag Closer Machine, Bag Closer Machine Spare Parts, Garlon Threads, Overlock Piece Joining Machine, Bag Closer Machine Repairing Service, Bag Closer Machine Maintenance Service, Armstitch Machine, Shree Balaji Corporation, Vapi";

if($mypage=='products.php')
{
	$product_id=0;
	if(isset($_GET['slug']) && $_GET['slug']!='')
	{
		$product_id=get_category_id_by_slug($con,$_GET['slug']);
	}
	elseif(isset($_GET['id']))
	{
		$product_id=intval($_GET['id']);
	}
	if($product_id>0)
	{
		$product_meta=mysqli_fetch_assoc(mysqli_query($con,"select * from product where categories_id='$product_id'"));
		if($product_meta)
		{
			$meta_title=$product_meta['meta_title'];
			$meta_desc=$product_meta['meta_desc'];
			$meta_keyword=$product_meta['meta_keyword'];
		}
	}
}

if($mypage=='contact-us.php')
{
	$meta_title='Contact Us | Shree Balaji Corporation';
}
if($mypage=='about-us.php')
{
	$meta_title='About Us | Shree Balaji Corporation';
}
if($mypage=='our-services.php')
{
	$meta_title='Our Services | Shree Balaji Corporation';
}
	
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <base href="<?php echo SITE_PATH; ?>" />
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="title" content="<?php echo $meta_title; ?>" />
		<meta name="description" content="<?php echo $meta_desc; ?>" />
		<meta name="keywords" content="<?php echo $meta_keyword; ?>" />
        <meta name="author" content="" />
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
        <title><?php echo $meta_title; ?></title>
		<meta name="robots" content="index,follow" />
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
    </head>
<body>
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
                        <a target="_blank" href="https://goo.gl/maps/SeyxUNZyz8xTij8S8" class="cmt-btn btn-inline cmt-btn-size-sm cmt-icon-btn-right">Find Us On Map <i class="ti ti-arrow-right"></i></a>
                    </div>
                </div>
                <div class="topbar-right text-right">
                    <ul class="top-contact">
                        <li>
                            <strong class="cmt-textcolor-darkgrey"><i class="fa fa-phone"></i>Talk To Expert :</strong> <a href="tel:919769060466"><span class="tel-no">+91 97690 60466 </span></a>
                        </li>
                        <li>
                            <div class="cmt-social-links-wrapper list-inline">
                                <ul class="social-icons">
                                    <li>
                                        <a href="tel:919737699198"><i class="fa fa-phone"></i></a>
                                    </li>
                                    <li>
                                        <a class="d-xl-none" target="_blank" href="whatsapp://send?phone=919769060466"><i class="fa fa-whatsapp"></i></a>
                                        <a class="d-none d-sm-block" target="_blank" href="https://web.whatsapp.com/send?phone=919769060466"><i class="fa fa-whatsapp"></i></a>
										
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
                                    <a class="home-link" href="index" title="Shree Balaji Corporation" rel="home">
                                        <img style="width: 287px;" id="logo" class="img-center" src="images/logo.svg" alt="logo" />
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
												foreach($cat_arr as $list)
												{
												?>
													<li><a href="products/<?php echo make_slug($list['categories']); ?>"><?php echo $list['categories']; ?></a></li>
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
                                            <form method="get" class="cmt-site-searchform" action="search-products">
                                                <div class="w-search-form-h">
                                                    <div class="w-search-form-row">
                                                        <div class="w-search-input">
                                                            <input type="search" name="str" class="field searchform-s" placeholder="Type Word Then Enter..." />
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
