<!--header start-->
<?php require('top.php'); 
$cat_id=0;
if(isset($_GET['slug']) && $_GET['slug']!='')
{
	$cat_id=get_category_id_by_slug($con,$_GET['slug']);
}
elseif(isset($_GET['id']))
{
	$cat_id=intval($_GET['id']);
}
if($cat_id>0)
{
	$get_product=get_product($con,'',$cat_id,'','');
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
<!-- page-title -->
<div class="cmt-page-title-row">
	<div class="container">
		<div class="row">
			<div class="col-md-12"> 
				<div class="title-box">
					<div class="page-title-heading">
					<?php  if(count($get_product)>0)
					{?>
						<h1 class="title"><?php echo $get_product['0']['categories']; ?></h1>
					<?php }
					  else
					  {
						  ?><h1 class="title">Data Not Found </h1><?php
					  }
					 ?>
					</div><!-- /.page-title-captions -->
					<div class="breadcrumb-wrapper">
						<span>
							<a title="Homepage" href="index"><i class="ti ti-home"></i> Home</a>
						</span>
						<span class="cmt-bread-sep"><i class="fa fa-angle-double-right" aria-hidden="true"></i></span>
						<?php  if(count($get_product)>0)
					{?>
						<span><span><?php echo $get_product['0']['categories']; ?></span></span>
						<?php }
					  else
					  {
						  ?><span><span>Data Not Found</span></span><?php
					  }
					 ?>
					</div>
				</div>
			</div><!-- /.col-md-12 -->  
		</div><!-- /.row -->  
	</div><!-- /.container -->
</div><!-- page-title end-->
    <!--site-main start-->
    <div class="site-main">
        <div class="sidebar cmt-sidebar-left clearfix">
		<?php  if(count($get_product)>0)
		{?>
            <div class="container">
                <!-- row -->
				<?php
				foreach($get_product as $list)
				{
				?>
                <div class="row">
                    <div class="col-lg-6 content-area order-1 order-lg-2">
                        <!-- cmt-service-single-content-are -->
                        <div class="cmt-service-single-content-area">
                            <div class="post-featured-wrapper">
                                <div class="post-featured">
                                    <img class="img-fluid" src="<?php echo PRODUCT_IMAGE_SITE_PATH.$list['image']; ?>" alt="<?php echo $list['name']; ?>">
                                </div>
                            </div>
                        </div><!-- cmt-service-single-content-are end -->
						<div class="post-meta mt-20"><!-- post-meta -->
							<span class="cmt-meta-line comments-link"><i class="fa fa-comment cmt-textcolor-skincolor"></i> Interested in this product?</span>
						   <a class="cmt-btn cmt-btn-size-xs cmt-btn-shape-square cmt-icon-btn-right cmt-btn-bgcolor-darkgrey" href="#" title="">Get Best Quote <i class="ti ti-angle-double-right"></i></a>
						</div>
                    </div>
					<div class="col-lg-6 content-area order-1 order-lg-2">
                        <!-- cmt-service-single-content-are -->
                        <div class="cmt-service-single-content-area"> 
                            <div class="cmt-service-description">
                                <h4 style="font-size: 24px;"><?php echo $list['name']; ?></h4>
                                <div class="">
                                    <p>
									<?php echo $list['short_desc']; ?>
									</p>
                                </div>
                                <div class="accordion mb-20"><!-- accordion -->
                                    <!-- toggle -->
                                    <div class="toggle"></div><!-- toggle end -->
                                    <!-- toggle -->
                                    <div class="toggle cmt-style-classic cmt-toggle-title-bgcolor-grey">
                                        <div class="toggle-title"><a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">Read more...</a></div>
                                        <div class="toggle-content">
											<?php echo $list['description']; ?>
                                        </div>
                                    </div><!-- toggle end -->
                                    <!-- toggle -->
                                </div><!-- accordion -->
								<a class="cmt-btn cmt-btn-size-md cmt-btn-shape-rounded cmt-icon-btn-right cmt-btn-bgcolor-darkgrey" href="#" title="">Yes, I am interested! <i class="ti ti-angle-double-right"></i></a>
                            </div>
                        </div><!-- cmt-service-single-content-are end -->
                    </div>
                </div><!-- row end -->
				<hr>
				<?php } ?>
				<style>
				hr
				{border-top: 5px solid rgba(0,0,0,.1);}
				</style>
            </div>
			<?php }
			  else
			  {
				  echo "Data Not Found";
			  }
			 ?>
        </div>
    </div><!--site-main end-->
<?php require('includes/footer.php'); ?>