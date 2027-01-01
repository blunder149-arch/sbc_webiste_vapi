		<!-- Header Start -->
		<?php require("top.php"); 
		$str=mysqli_real_escape_string($con,$_GET['str']);
		if($str!=='')
		{
			$get_product=get_product($con,'','','',$str);
		}
		else
		{
			?>
			<script>
			window.location.href='index';
			</script>
			<?php
		}
		?>
		<!-- Header End -->
        <!-- page-title -->
        <div class="cmt-page-title-row">
            <div class="container">
                <div class="row">
                    <div class="col-md-12"> 
                        <div class="title-box">
                            <div class="page-title-heading">
                                <h1 class="title">Search Products</h1>
                            </div><!-- /.page-title-captions -->
                            <div class="breadcrumb-wrapper">
                                <span>
                                    <a title="Homepage" href="index"><i class="ti ti-home"></i> Home</a>
                                </span>
                                <span class="cmt-bread-sep"><i class="fa fa-angle-double-right" aria-hidden="true"></i></span>
                                <span><span>Search Products</span></span>
                            </div>
                        </div>
                    </div><!-- /.col-md-12 -->  
                </div><!-- /.row -->  
            </div><!-- /.container -->
        </div><!-- page-title end-->
    <!--site-main start-->
	 <!--site-main start-->
    <div class="site-main">
		<?php  if(count($get_product)>0)
		{?>
        <div class="sidebar cmt-sidebar-left cmt-bgcolor-grey clearfix">
            <div class="container">
                <!-- row -->
                <div class="row">
                    <div class="col-lg-8 content-area order-1 order-lg-2">
                        <!-- cmt-service-single-content-are -->
						<div class="row">
						<?php
						foreach($get_product as $list)
						{
						?>
                        <div class="col-md-6 col-sm-6 col-lg-6">
							<!-- featured-imagebox-post -->
							<div class="featured-imagebox featured-imagebox-post top-image style2 box-shadow mb-30">
								<div class="featured-thumbnail">
									<!-- featured-image -->
									<img class="img-fluid" loading="lazy" src="<?php echo PRODUCT_IMAGE_SITE_PATH.$list['image']; ?>" alt="<?php echo htmlspecialchars($list['name'], ENT_QUOTES, 'UTF-8'); ?>">
								</div>
								<div class="featured-content text-left box-shadow">
									<!-- featured-content -->
									<div class="post-title featured-title text-center">
										<h5><a href="products/<?php echo make_slug($list['categories']); ?>"><?php echo $list['name']; ?></a></h5>
									</div>
									<div class="post-meta pb-10"><!-- post-meta --></div>
									<!-- post-meta end -->
									<div class="post-desc featured-desc pt-15 text-center">
										<a class="cmt-btn cmt-btn-size-xs cmt-btn-shape-square cmt-icon-btn-right cmt-btn-bgcolor-darkgrey" href="contact-us">INQUIRY NOW <i class="ti ti-angle-double-right"></i></a>
										<a class="cmt-btn cmt-btn-size-xs cmt-btn-shape-square cmt-icon-btn-right cmt-btn-bgcolor-darkgrey" href="products/<?php echo make_slug($list['categories']); ?>">VIEW ALL<i class="ti ti-angle-double-right"></i></a>
									</div>
								</div>
								<!-- featured-content end -->
							</div>
							<!-- featured-imagebox-post end -->
						</div>
						<?php } ?>
						</div>
                    </div>
                    <div class="col-lg-4 widget-area sidebar-left order-2 order-lg-1">
                        <aside class="widget widget-nav-menu">
                            <h3 class="widget-title">Other Products</h3>
                            <ul class="widget-menu">
								<?php
								foreach($cat_arr as $list)
								{
								?>
									<li style="padding: 20px 15px 20px 0px;"><a href="products/<?php echo make_slug($list['categories']); ?>"><?php echo $list['categories']; ?></a></li>
								<?php } ?>
                            </ul>
                        </aside>
                    </div>
                </div><!-- row end -->
            </div>
        </div>
		<?php 
		}
		else
			{
			  echo "<h2 class='sectionTitle__title text-center mt-90 mb-90'>Data Not Found</h2>";
			}
		?>
    </div><!--site-main end-->
	<!--footer start-->
    <?php require('includes/footer.php'); ?>
    <!--footer end-->