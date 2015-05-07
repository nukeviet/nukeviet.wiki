### 1. File themes/default/modules/news/viewcat_grid.tpl

Thêm đoạn code

    <!-- BEGIN: featuredloop -->
    <div class="news_column">
    <div class="panel panel-default">
		    <div class="panel-body featurednews">
    			<!-- BEGIN: image -->
    			<a href="{CONTENT.link}" title="{CONTENT.title}"><img  alt="{HOMEIMGALT1}" src="{HOMEIMG1}" width="150px"             class="img-thumbnail pull-left imghome" /></a>
    			<!-- END: image -->
    			<h2>
    				<a href="{CONTENT.link}" title="{CONTENT.title}">{CONTENT.title}</a>
    			</h2>
			    <div class="text-muted">
				    <ul class="list-unstyled list-inline">
    					<li>
    						<em class="fa fa-clock-o">&nbsp;</em> {CONTENT.publtime}
					    </li>
					    <li>
						    <em class="fa fa-eye">&nbsp;</em> {LANG.view}: {CONTENT.hitstotal}
    					</li>
					    <li>
						    <em class="fa fa-comment-o">&nbsp;</em> {LANG.total_comment}: {CONTENT.hitscm}
					    </li>
    				</ul>
			    </div>
    			<p class="text-justify">
    				{CONTENT.hometext}
			    </p>
    			<!-- BEGIN: adminlink -->
			    <p class="text-right">
				    {ADMINLINK}
    			</p>
    			<!-- END: adminlink -->
		    </div>
    	</div>
    </div>
    <!-- END: featuredloop -->   

vào giữa đoạn code `<!-- END: viewdescription -->` và đoạn code này `<!-- BEGIN: viewcatloop -->`

### 2. File themes/default/modules/news/viewcat_page.tpl

   Tìm đến đoạn

    <div class="panel panel-default">
    		<div class="panel-body">
			    <!-- BEGIN: image -->
			    <a href="{CONTENT.link}" title="{CONTENT.title}"><img  alt="{HOMEIMGALT1}" src="{HOMEIMG1}" width="{IMGWIDTH1}" class="img-thumbnail pull-left imghome" /></a>
			    <!-- END: image -->
    			<h3>
    				<a href="{CONTENT.link}" title="{CONTENT.title}">{CONTENT.title}</a>
    				<!-- BEGIN: newday -->
    				<span class="icon_new">&nbsp;</span>
    				<!-- END: newday -->
    			</h3>
			    <div class="text-muted">
    				<ul class="list-unstyled list-inline">
					    <li><em class="fa fa-clock-o">&nbsp;</em> {CONTENT.publtime}</li>
					    <li><em class="fa fa-eye">&nbsp;</em> {LANG.view}: {CONTENT.hitstotal}</li>
    					<li><em class="fa fa-comment-o">&nbsp;</em> {LANG.total_comment}: {CONTENT.hitscm}</li>
				    </ul>
			    </div>
    			<p class="text-justify">
				    {CONTENT.hometext}
			    </p>
			    <!-- BEGIN: adminlink -->
    			<p class="text-right">
    				{ADMINLINK}
    			</p>
			    <!-- END: adminlink -->
    		</div>
	    </div>

  Thêm vào trước đó đoạn

    <!-- BEGIN: featurednews -->
    	<div class="panel panel-default">
    		<div class="panel-body featurednews">
    			<!-- BEGIN: image -->
    			<a href="{CONTENT.link}" title="{CONTENT.title}"><img  alt="{HOMEIMGALT1}" src="{HOMEIMG1}" width="150px" class="img-thumbnail pull-left imghome" /></a>
			    <!-- END: image -->
    			<h2>
				    <a href="{CONTENT.link}" title="{CONTENT.title}">{CONTENT.title}</a>
    				<!-- BEGIN: newday --><span class="icon_new">&nbsp;</span><!-- END: newday -->
				    </h2>
			    <div class="text-muted">
    				<ul class="list-unstyled list-inline">
    					<li>
						    <em class="fa fa-clock-o">&nbsp;</em> {CONTENT.publtime}
    					</li>
					    <li>
						    <em class="fa fa-eye">&nbsp;</em> {LANG.view}: {CONTENT.hitstotal}
					    </li>
    					<li>
						    <em class="fa fa-comment-o">&nbsp;</em> {LANG.total_comment}: {CONTENT.hitscm}
					    </li>
    				</ul>
			    </div>
    			<p class="text-justify">
				    {CONTENT.hometext}
    			</p>
    			<!-- BEGIN: adminlink -->
    			<p class="text-right">
    				{ADMINLINK}
			    </p>
    			<!-- END: adminlink -->
		    </div>
    </div>
    <!-- END: featurednews -->
    	<!-- BEGIN: news -->

 Và sau đó đoạn

`<!-- END: news -->`

### 3. File themes/default/css/news.css

  Thêm vào cuối file đoạn code sau

    .featurednews h2 {
    	font-size: 16px !important;
    	padding-left: 5px !important;
    }
    .featurednews p {
    	font-size: 14px !important;
    	padding-left: 5px !important;
    }