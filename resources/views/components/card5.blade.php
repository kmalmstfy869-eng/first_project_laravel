<div class="mb-4 post-list border-bottom pb-4">
	<div class="row no-gutters">
	    <div class="col-md-5">
	    	<a class="post-thumb" href="{{ route('blog') }}">
		      <img src="{{$image}}" alt="" class="img-fluid w-100">
		  	</a>
	    </div>

<div class="col-md-7">
	        <div class="post-article mt-sm-3">
	        	<div class="meta-cat">
					<span class="letter-spacing cat-name font-extra text-uppercase font-sm">{{$name}}</span>
				</div>
				<h3 class="post-title mt-2"><a href="{{ route('blog') }}">{{$title}}</a></h3>

				<div class="post-meta">
					<ul class="list-inline">
						<li class="post-like list-inline-item">
							<span class="font-sm letter-spacing-1 text-uppercase"><i class="ti-time mr-2"></i>{{$readTime}}</span>
						</li>
						<li class="post-view list-inline-item letter-spacing-1">{{$viewCount}} Views</li>
					</ul>
				</div>
				<div class="post-content">
					<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit.Magnam nesciunt architecto quaerat necessitatibus tenetur ratione eius numquam!</p>
				</div>
	        </div>
	    </div>
	</div>
</div>

