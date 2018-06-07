delete from uwikicms_legend where legend_image_id not in (select image_id from uwikicms_image);
