<?php namespace AEC; $u = site()['url']; $d = site()['updated']; ?>
<?= '<?xml version="1.0" encoding="UTF-8"?>' ?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url><loc><?= $u ?>/</loc><lastmod><?= $d ?></lastmod><changefreq>monthly</changefreq><priority>1.0</priority></url>
  <url><loc><?= $u ?>/privacidade</loc><lastmod><?= $d ?></lastmod><changefreq>yearly</changefreq><priority>0.3</priority></url>
</urlset>
