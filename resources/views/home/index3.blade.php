@extends('layouts.app')

@section('content')


<div class="header-logo py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6 text-center">
        <a class="navbar-brand" href="#"><img src="images/logo.png" alt="" class="img-fluid"></a>
      </div>
    </div>
  </div>
</div>


<!--search overlay start-->
  <div class="search-wrap">
      <div class="overlay">
          <form action="#" class="search-form">
              <div class="container">
                  <div class="row">
                      <div class="col-md-10 col-9">
                          <input type="text" class="form-control" placeholder="Search..."/>
                      </div>
                      <div class="col-md-2 col-3 text-right">
                          <div class="search_toggle toggle-wrap d-inline-block">
                              <i class="ti-close"></i>
                          </div>
                      </div>
                  </div>
              </div>
          </form>
      </div>
  </div>
  <!--search overlay end-->

<section class="banner" >
	<div class="container">
		<div class="banner-img">
			<a href="{{ route('blog') }}"><img src="images/fashion/bg-banner-2.jpg" alt="" class="img-fluid w-100"></a>
		</div>

		<div class="row">
			<div class="col-lg-12">
				<div class="banner-content text-center">
					<div class="meta-cat">
						<span class="text-capitalize letter-spacing-1 cat-name font-extra text-color">Travel</span>
					</div>
					<div class="post-title">
						<h2><a href="{{ route('blog') }}">New summer hotspot in day life</a></h2>
					</div>

					<div class="post-meta footer-meta">
						<ul class="list-inline">
							<li class="post-like list-inline-item">
								<span class="count">197</span> Likes
							</li>
							<li class="post-read list-inline-item">2 mins read</li>
							<li class="post-view list-inline-item">189 Views</li>
						</ul>
					</div>
					<div class="post-content">
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.Magnam nesciunt architecto quaerat necessitatibus tenetur ratione eius numquam!</p>
						<a href="{{ route('blog') }}" class="btn btn-grey mt-3"> read more</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>





<section class="section-padding pt-4">
	<div class="container">

		<div class="row">
			<div class="col-lg-8 col-md-12 col-sm-12 col-xs-12">
<article class="post-list mb-5 pb-4 border-bottom">
	<a class="post-thumb mb-3 d-block" href="{{ route('blog') }}">
		<img src="images/fashion/bg-fashion.jpg" alt="" class="img-fluid w-100">
	</a>
	<div class="meta-cat">
		<span class="letter-spacing cat-name font-extra text-uppercase font-sm">Experience</span>
	</div>
	<h3 class="post-title mt-2"><a href="{{ route('blog') }}">A guide to Duxton Hill</a></h3>

	<div class="post-meta footer-meta">
		<ul class="list-inline">
			<li class="post-like list-inline-item">
				<span class="font-sm letter-spacing-1 text-uppercase"><i class="ti-time mr-2"></i>2 min read</span>
			</li>
			<li class="post-view list-inline-item letter-spacing-1">189 Views</li>
		</ul>
	</div>
	<div class="post-content">
		<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.Magnam nesciunt architecto quaerat necessitatibus tenetur ratione eius numquam! elit. Earum in doloremque, odit quas repellat voluptatum illo nulla ullam sunt, enim animi eaque dolorem possimus saepe! Fuga voluptas sapiente, nemo sit.</p>

	</div>
</article>



<div class="mb-4 post-list border-bottom pb-4">
	<div class="row no-gutters">
	    <div class="col-md-5">
	    	<a class="post-thumb " href="{{ route('blog') }}">
		      <img src="images/fashion/img-1.jpg" alt="" class="img-fluid w-100">
		  	</a>
	    </div>








	    <div class="col-md-7">
	        <div class="post-article mt-sm-3">
	        	<div class="meta-cat">
					<span class="letter-spacing cat-name font-extra text-uppercase font-sm">Explore</span>
				</div>
				<h3 class="post-title mt-2"><a href="{{ route('blog') }}">Launch a New space</a></h3>

				<div class="post-meta">
					<ul class="list-inline">
						<li class="post-like list-inline-item">
							<span class="font-sm letter-spacing-1 text-uppercase"><i class="ti-time mr-2"></i>3 min read</span>
						</li>
						<li class="post-view list-inline-item letter-spacing-1">259 Views</li>
					</ul>
				</div>
				<div class="post-content">
					<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.Magnam nesciunt architecto quaerat necessitatibus tenetur ratione eius numquam!</p>
				</div>
	        </div>
	    </div>
	</div>
</div>

<div class="mb-4 post-list border-bottom pb-4">
	<div class="row no-gutters">
	    <div class="col-md-5">
	    	<a class="post-thumb" href="{{ route('blog') }}">
		      <img src="images/fashion/img-2.jpg" alt="" class="img-fluid w-100">
		  	</a>
	    </div>








	    <div class="col-md-7">
	    	<div class="post-article mt-sm-3">
		        <div class="meta-cat">
					<span class="letter-spacing cat-name font-extra text-uppercase font-sm">lifestyle</span>
				</div>
				<h3 class="post-title mt-2"><a href="{{ route('blog') }}">Bahamas morning</a></h3>

				<div class="post-meta">
					<ul class="list-inline">
						<li class="post-like list-inline-item">
							<span class="font-sm letter-spacing-1 text-uppercase"><i class="ti-time mr-2"></i>2 min read</span>
						</li>
						<li class="post-view list-inline-item letter-spacing-1">320 Views</li>
					</ul>
				</div>
				<div class="post-content">
					<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.Magnam nesciunt architecto quaerat necessitatibus tenetur ratione eius numquam!</p>
				</div>
		    </div>
	    </div>
	</div>
</div>

<x-card5 name="Travel" title="New summer hotspot" readTime="5 min read" viewCount="380" image="images/fashion/img-4.jpg" />
<x-card5 name="Weekends" title="One Week Itinerary" readTime="4 min read" viewCount="89" image="images/fashion/img-5.jpg" />
<x-card5 name="lifestyle" title="Start Living Today" readTime="2 min read" viewCount="572" image="images/fashion/img-6.jpg" />
<x-card5 name="Travel" title="Hint of Spring" readTime="3 min read" viewCount="209" image="images/fashion/img-7.jpg" />



				<div class="pagination mt-5 pt-4">
					<ul class="list-inline">
						<li class="list-inline-item"><a href="#" class="active">1</a></li>
						<li class="list-inline-item"><a href="#">2</a></li>
						<li class="list-inline-item"><a href="#">3</a></li>
						<li class="list-inline-item"><a href="#" class="prev-posts"><i class="ti-arrow-right"></i></a></li>
					</ul>
				</div>
			</div>
@include("layouts.category")
		</div>
	</div>
</section>
@endsection




@section("extrafooter")
<section class="footer-2 section-padding gray-bg pb-5">
	<div class="container">
		<div class="row">
			<div class="col-lg-4 col-md-6">
				<div class="widget footer-widget mb-5 mb-lg-0">
					<h5 class="widget-title text-uppercase letter-spacing-2 mb-4">About me</h5>
					<img src="images/about.jpg" alt="" class="img-fluid">
					<p class="mt-4">It is the best selling Blog & Magazine html Theme of this year on Themefisher.</p>
				</div>
			</div>
			<div class="col-lg-4 col-md-6">
				<div class="widget footer-widget mb-5 mb-lg-0">
					<h5 class="widget-title text-uppercase letter-spacing-2 mb-4">Trending</h5>

			        <div class="media pb-3 sidebar-post-item">
			            <a href="#"><img class="mr-4" src="images/news/thumb-1.jpg" alt=""></a>
			            <div class="media-body">
			            	<span class="text-uppercase font-sm font-extra letter-spacing"> Travel</span>
			                <h4 class="mt-1"><a href="{{ route('blog') }}">Thoughtful living in los Angeles</a></h4>
			            </div>
			        </div>

			        <div class="media py-3 sidebar-post-item">
			            <a href="#"><img class="mr-4" src="images/news/thumb-2.jpg" alt=""></a>
			           <div class="media-body">
			           		<span class="text-uppercase font-sm font-extra letter-spacing"> Travel</span>
			                <h4 class="mt-1"><a href="{{ route('blog') }}">Vivamus molestie gravida turpis.</a></h4>
			            </div>
			        </div>
				</div>
			</div>
			<div class="col-lg-4 col-md-6">
				<div class="widget footer-widget">
					<h5 class="widget-title text-uppercase letter-spacing-2 mb-4">Gallery</h5>

					<div class="row no-gutters">
		                <div class="col-lg-4 col-md-6 col-sm-6 col-6">
		                    <a href="#"><img class="img-fluid" src="images/f1.jpg" alt=""/></a>
		                </div>
		                <div class="col-lg-4 col-md-6 col-sm-6  col-6">
		                    <a href="#"><img class="img-fluid" src="images/f2.jpg" alt=""/></a>
		                </div>
		                <div class="col-lg-4 col-md-6 col-sm-6  col-6">
		                    <a href="#"><img class="img-fluid" src="images/f3.jpg" alt=""/></a>
		                </div>
		                <div class="col-lg-4 col-md-6 col-sm-6  col-6">
		                    <a href="#"><img class="img-fluid" src="images/f4.jpg" alt=""/></a>
		                </div>
		                <div class="col-lg-4 col-md-6 col-sm-6  col-6">
		                    <a href="#"><img class="img-fluid" src="images/f2.jpg" alt=""/></a>
		                </div>
		                <div class="col-lg-4 col-md-6 col-sm-6  col-6">
		                    <a href="#"><img class="img-fluid" src="images/f3.jpg" alt=""/></a>
		                </div>
		            </div>
				</div>
			</div>
		</div>

@endsection


