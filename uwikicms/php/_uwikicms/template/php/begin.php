<?php
/*
 UWiKiCMS is a lightweight web content management system.
 Copyright (C) 2005, 2006, 2007, 2009, 2013, 2015, 2016, 2017, 2018 Christian Mauduit <ufoot@ufoot.org>

 This program is free software; you can redistribute it and/or
 modify it under the terms of the GNU General Public License as
 published by the Free Software Foundation; either version 2 of
 the License, or (at your option) any later version.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 GNU General Public License for more details.

 You should have received a copy of the GNU General Public
 License along with this program; if not, write to the Free
 Software Foundation, Inc., 51 Franklin St, Fifth Floor, Boston,
 MA  02110-1301  USA
*/
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "https://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html lang="<?php echo $this->get_lang(); ?>">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1" />
    <meta http-equiv="Content-Language" content="<?php echo $this->get_lang(); ?>" />
    <title><?php echo $this->get_title(); ?></title>
    <meta name="Author" content="<?php echo $this->get_meta_author(); ?>" />
    <meta name="Description" content="<?php echo $this->get_meta_description(); ?>" />
    <meta name="Keywords" content="<?php echo $this->get_meta_keywords(); ?>" />
    <meta name="Copyright" content="<?php echo $this->get_meta_copyright(); ?>" />
    <meta name="Generator" content="UWiKiCMS" />
<?php if ($this->use_css()) { ?>
    <meta name="viewport" content="width=device-width; initial-scale=1.0;" />
    <link rel="stylesheet" type="text/css" media="screen" href="<?php echo $this->get_css_dir(); ?>/style.css" />
    <link rel="stylesheet" type="text/css" media="screen" href="<?php echo $this->get_css_dir(); ?>/layout.css" />
    <link rel="stylesheet" type="text/css" media="print" href="<?php echo $this->get_css_dir(); ?>/print.css" />
    <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon" />
<?php } else { ?>
    <meta name="viewport" content="width=device-width;" />
<?php } ?>
    <meta property="og:title" content="<?php echo $this->get_title(); ?>"/>
    <meta property="og:description" content="<?php echo $this->get_meta_description(); ?>"/>
    <meta property="og:type" content="article"/>
    <meta property="og:url" content="<?php echo $this->get_absolute_url(); ?>"/>
    <meta name="twitter:card" content="summary"/>
    <meta name="twitter:site" content="<?php echo $this->get_meta_author(); ?>"/>
    <meta name="twitter:title" content="<?php echo $this->get_title(); ?>"/>
    <meta name="twitter:description" content="<?php echo $this->get_meta_description(); ?>"/>
    <meta name="twitter:url" content="<?php echo $this->get_absolute_url(); ?>"/>
<?php if ($this->has_images()) { ?>
    <meta property="og:image" content="<?php echo $this->get_first_image_absolute_url_clean(); ?>"/>
    <meta name="twitter:image" content="<?php echo $this->get_first_image_absolute_url_clean(); ?>"/>
<?php } ?>
  </head>
  <body>

    <div class="page">
      <div class="lang">
        <div class="menu">
          <ul>
<?php foreach ($this->get_translated() as $lang) { ?>
            <li><a href="<?php echo $this->get_translate_url($lang); ?>" hreflang="<?php echo $lang; ?>"><img src="<?php echo $this->get_images_dir()."/flag_".$lang.".png"; ?>" width="<?php echo $this->get_lang_width(); ?>" height="<?php echo $this->get_lang_height(); ?>" alt="<?php echo $this->translate("view_lang_".$lang); ?>" title="<?php echo $this->translate("view_lang_".$lang); ?>" /></a></li>
<?php } ?>
           </ul>
         </div>
      </div>

      <div class="spacer"></div>

      <div class="root">
        <div class="menu">
          <ul>
            <?php $root=$this->get_root();
  if (count($root)==0) {
    $root=$this->get_promote();
  }
  if (count($root)==0) {
    $root=$this->get_news();
  }
  foreach ($root as $item) { ?>
            <li><a href="<?php echo $this->make_url($item["path"]);?>">
<?php
   if ($item["image_id"] && $item["image_icon_w"] && $item["image_icon_h"] && $item["title"]) {
?>
              <div class="icon">
                <img class="icon" src="<?php echo $item[image_preview_url]; ?>" alt="<?php echo $item["title"]; ?>" title="<?php echo $item["title"]; ?>" width="<?php echo $item["image_icon_w"]; ?>" height="<?php echo $item["image_icon_h"]; ?>" />
              </div>
<?php } ?>
              <div class="label"><p>
<?php
   if ($item["title"]) {
     echo uwc_format_text_to_html($item["title"]);
   } else {
     echo $this->translate("no_title");
   }
?>
              </p></div>
            </a></li>
<?php } ?>
          </ul>
        </div>
      </div>

      <div class="spacer"></div>

      <div class="breadcrumbs">
        <div class="menu">
          <ul>
            <?php foreach ($this->get_parents() as $parent) { ?>
            <li><a href="<?php echo $this->make_url($parent["path"]);?>">
<?php
   if ($parent["image_id"] && $parent["image_icon_w"] && $parent["image_icon_h"] && $parent["title"]) {
?>
              <div class="icon">
                <img class="icon" src="<?php echo $parent[image_preview_url]; ?>" alt="<?php echo $parent["title"]; ?>" title="<?php echo $parent["title"]; ?>" width="<?php echo $parent["image_icon_w"]; ?>" height="<?php echo $parent["image_icon_h"]; ?>" />
              </div>
<?php } ?>
              <div class="label"><p>
<?php
   if ($parent["title"]) {
     echo uwc_format_text_to_html($parent["title"]);
   } else {
     echo $this->translate("no_title");
   }
?>
              </p></div>
            </a></li>
<?php } ?>
          </ul>
        </div>
      </div>

      <div class="spacer"></div>

      <div class="title content <?php echo $this->get_status_style(); ?>">
        <h1><?php echo $this->get_title(); ?></h1>
      </div>

      <div class="spacer"></div>

      <div class="sub">
        <div class="menu">
          <ul>
            <?php $children=$this->get_children();
  if (count($children)==0) {
    $children=$this->get_promote();
  }
  if (count($children)==0) {
    $children=$this->get_root();
  }
  foreach ($children as $child) { ?>
            <li><a href="<?php echo $this->make_url($child["path"]);?>">
<?php
   if ($child["image_id"] && $child["image_icon_w"] && $child["image_icon_h"] && $child["title"]) {
?>
              <div class="icon">
                <img class="icon" src="<?php echo $child[image_preview_url]; ?>" alt="<?php echo $child["title"]; ?>" title="<?php echo $child["title"]; ?>" width="<?php echo $child["image_icon_w"]; ?>" height="<?php echo $child["image_icon_h"]; ?>" />
              </div>
<?php } ?>
              <div class="label"><p>
<?php
   if ($child["title"]) {
     echo uwc_format_text_to_html($child["title"]);
   } else {
     echo $this->translate("no_title");
   }
?>
              </p></div>
            </a></li>
<?php } ?>
          </ul>
        </div>
      </div>

      <div class="main content">
        <div class="flow">
