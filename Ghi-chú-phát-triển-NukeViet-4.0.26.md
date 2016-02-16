# Module page: Thêm phương án hiển thị ảnh minh họa
## Thay đổi giao diện
Mở **themes/ten-theme/modules/page/main.tpl**

Tìm
```
        <!-- BEGIN: description -->
        <div class="hometext margin-bottom-lg">{CONTENT.description}</div>
        <!-- END: description -->
    	<!-- BEGIN: image -->
        <figure class="article center pointer" onclick="modalShowByObj(this);">
    			<p class="text-center"><img alt="{CONTENT.title}" src="{CONTENT.image}" width="{CONTENT.imageWidth}" class="img-thumbnail" /></p>
    			<!-- BEGIN: alt --><figcaption>{CONTENT.imagealt}</figcaption><!-- END: alt -->
   		</figure>
    	<!-- END: image -->
```
Thay bằng
```
        <!-- BEGIN: imageleft -->
        <figure class="article left noncaption pointer" style="width:100px" onclick="modalShow('', '<img src={CONTENT.image} />');">
                <img alt="{CONTENT.title}" src="{CONTENT.image}" width="{CONTENT.imageWidth}" class="img-thumbnail" />
                <!-- BEGIN: alt --><figcaption>{CONTENT.imagealt}</figcaption><!-- END: alt -->
        </figure>
        <!-- END: imageleft -->

        <!-- BEGIN: description -->
        <div class="hometext margin-bottom-lg">{CONTENT.description}</div>
        <!-- END: description -->

    	<!-- BEGIN: imagecenter -->
        <figure class="article center pointer" onclick="modalShowByObj(this);">
    			<p class="text-center"><img alt="{CONTENT.title}" src="{CONTENT.image}" width="{CONTENT.imageWidth}" class="img-thumbnail" /></p>
    			<!-- BEGIN: alt --><figcaption>{CONTENT.imagealt}</figcaption><!-- END: alt -->
   		</figure>
    	<!-- END: imagecenter -->

    	<div class="clear"></div>
```

Nếu tồn tại **themes/ten-theme/modules/page/theme.php**

Tìm
```
    if (! empty($row['image'])) {
        if (! empty($row['imagealt'])) {
            $xtpl->parse('main.image.alt');
        }
        $xtpl->parse('main.image');
    }
```
Thay bằng
```
    if (! empty($row['image'])) {
    	if ($row['imageposition'] > 0) {
    		if ($row['imageposition'] == 1) {
		        if (! empty($row['imagealt'])) {
		            $xtpl->parse('main.imageleft.alt');
		        }
    			$xtpl->parse('main.imageleft');
    		} else {
		        if (! empty($row['imagealt'])) {
		            $xtpl->parse('main.imagecenter.alt');
		        }
    			$xtpl->parse('main.imagecenter');
    		}
    	}
    }
```

## Thay đổi CSDL
```
ALTER TABLE `nv4_vi_page` ADD `imageposition` TINYINT(1) UNSIGNED NOT NULL DEFAULT '0' AFTER `imagealt`;
```
