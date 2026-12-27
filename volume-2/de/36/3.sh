wp post list --post_status=any,trash \
	--post_type=page,post,attachment,wp_navigation,wp_template,\
wp_template_part,wp_global_styles \
	--orderby=modified --order=DESC --posts_per_page=10 \
	--fields=ID,post_title,post_status,post_modified
