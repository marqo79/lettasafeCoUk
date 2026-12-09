<?php
function listProductTree($parentId = 0) {
	global $pDB;
	$productsTree = [];
	$parentId = (int)$parentId;

	$query = "SELECT id_sec, name, thumbnail, image	FROM sections	WHERE visible = 'Y' AND id_parent = $parentId	ORDER BY position";
	$res = mysqli_query($pDB, $query);
	while ($sec = mysqli_fetch_assoc($res)) {
		$secId = (int)$sec['id_sec'];
		$products = [];
		$qProd = "SELECT p.id_item, p.code, p.codeSKU, p.name, p.image, p.price1, p.retailNetPrice, p.tradeNetPrice	FROM products p	JOIN products_tree t ON p.id_item = t.id_item	WHERE t.id_sec = $secId AND p.visible = 'Y'	ORDER BY t.position";
		$prodRes = mysqli_query($pDB, $qProd);
		while ($prod = mysqli_fetch_assoc($prodRes)) {
			$prod['link'] = create_product_link($prod['name'], $prod['code'],true);
			$products[] = $prod;
		}
		$subsections = listProductTree($secId);
		$productsTree[] = [
			'id_sec'      => $secId,
			'name'        => $sec['name'],
			'thumbnail'   => $sec['thumbnail'],
			'image'       => $sec['image'],
			'link'        => create_section_link($sec['name'], $secId,true),
			'products'    => $products,
			'subsections' => $subsections
		];
	}
	return $productsTree;
}

function listArticleTree($parentId = 0) {
	global $pDB;
	$articlesTree = [];
	$parentId = (int)$parentId;
	$query = "SELECT id_sec, name, image, prefixlink	FROM articles_sections	WHERE visible = 'Y' AND id_parent = $parentId	ORDER BY position";
	$res = mysqli_query($pDB, $query);
	while ($sec = mysqli_fetch_assoc($res)) {
		$secId = (int)$sec['id_sec'];
		$articles = [];
		$qArt = "SELECT a.id_item, a.name, a.image, a.content, a.prefixlink	FROM articles a	JOIN articles_relations r ON a.id_item = r.id_item	WHERE r.id_sec = $secId AND a.visible = 'Y'	ORDER BY r.position";
		$artRes = mysqli_query($pDB, $qArt);
		while ($art = mysqli_fetch_assoc($artRes)) {
			$art['link'] = createLinkForArt($art['name'], $art['id_item'], $secId, $art['prefixlink'],true);
			$articles[] = $art;
		}
		$subsections = listArticleTree($secId);
		$articlesTree[] = [
			'id_sec'      => $secId,
			'name'        => $sec['name'],
			'image'       => $sec['image'],
			'prefixlink'  => $sec['prefixlink'],
			'link'        => createLinkForArticleSection($sec['name'], $secId, $sec['prefixlink'],true),
			'articles'    => $articles,
			'subsections' => $subsections
		];
	}
	return $articlesTree;
}

function listStaticPages() {
	global $pDB;
	$pages = [];
	$q = "SELECT id_item, fileName, linkText, showSitemap	FROM wwwPages WHERE showSitemap='Y'	ORDER BY id_item";
	$res = mysqli_query($pDB, $q);
	while ($row = mysqli_fetch_assoc($res)) {
		$row['link'] = $row['fileName']; // <-- Twoja funkcja generująca link
		$pages[] = $row;
	}
	return $pages;
}

function renderProductsTreeAIGenerator($productsTree) {
	global $pathToShopimages,$fileUploadSetting;
	$html = "<ul>";

	foreach ($productsTree as $section) {
		$html .= "<li>";
		
		// sekcja
		$html .= "<div class=\"listAIsec\">";
   $html .= "<div class=\"secHeader\">";
    $html .= "<div class=\"font19 p5px_r\">{$section['name']}</div>";
    $html .= "<button type=\"button\" class=\"bt_adminAILinkselect\" data-link=\"{$section['link']}\" onclick=\"javascript:setLink(this)\">Select</button>";
   $html .= "</div>";
		$html .= "</div>";

		// produkty
		if (!empty($section['products'])) {
			$html .= "<ul class=\"listProd\">";
			foreach ($section['products'] as $product) {
				$img = checkIfFileExists($pathToShopimages . $fileUploadSetting["products"]["subfolders"]["thumbnails"]["path"], $product["image"], "placeholder.jpg");
				$html .= "<li class=\"listAIpr\">";
     $html .= "<div class=\"productRow flexgrow1\">";
      $html .= "<img class=\"img50\" src=\"{$img["fullPath"]}\">";
      $html .= "<div class=\"prodInfo\">";
       $html .= "<div class=\"font12 fntb\">{$product['name']}</div>";
       $html .= "<div class=\"font11 flexgrow1\">Product Code: <strong>{$product['code']}</strong></div>";
       $html .= "<div class=\"txA_r\"><button type=\"button\" class=\"bt_adminAILinkselect mT5px\" data-link=\"{$product['link']}\" onclick=\"javascript:setLink(this)\">Select</button></div>";
      $html .= "</div>";
     $html .= "</div>";
				$html .= "</li>";
			}
			$html .= "</ul>";
		}

		// subsections rekurencyjnie
		if (!empty($section['subsections'])) {
			$html .= renderProductsTreeAIGenerator($section['subsections']); 
		}

		$html .= "</li>";
	}

	$html .= "</ul>";
	return $html;
}

function renderArtTreeAIGenerator($tree) {
	global $pathToShopimages,$fileUploadSetting;
	$html = "<ul>";

	foreach ($tree as $section) {
		$html .= "<li>";
		
		// sekcja
		$html .= "<div class=\"listAIsec\">";
   $html .= "<div class=\"secHeader\">";
    $html .= "<div class=\"font19 p5px_r\">{$section['name']}</div>";
    $html .= "<button type=\"button\" class=\"bt_adminAILinkselect\" data-link=\"{$section['link']}\" onclick=\"javascript:setLink(this)\">Select</button>";
   $html .= "</div>";
		$html .= "</div>";

		// produkty
		if (!empty($section['articles'])) {
			$html .= "<ul class=\"listProd\">";
			foreach ($section['articles'] as $article) {
				$html .= "<li class=\"listAIpr\">";
     $html .= "<div class=\"productRow flexgrow1\">";
      $html .= "<div class=\"prodInfo\">";
       $html .= "<div class=\"font12 fntb\">{$article['name']}</div>";
       $html .= "<div class=\"font12 flexgrow1\">".previewtxt($article['content'],40)."...</div>";
       //$html .= "<div class=\"font12\">{$article['content']}</div>";
       $html .= "<div class=\"txA_r\"><button type=\"button\" class=\"bt_adminAILinkselect mT5px\" data-link=\"{$article['link']}\" onclick=\"javascript:setLink(this)\">Select</button></div>";
      $html .= "</div>";
     $html .= "</div>";
				$html .= "</li>";
			}
			$html .= "</ul>";
		}

		// subsections rekurencyjnie
		if (!empty($section['subsections'])) {
			$html .= renderArtTreeAIGenerator($section['subsections']); 
		}

		$html .= "</li>";
	}

	$html .= "</ul>";
	return $html;
}
function previewtxt($html, $limit = 120) {
	$text = strip_tags($html);
	$words = preg_split('/\s+/', $text);
	$preview = implode(' ', array_slice($words, 0, $limit));
	return $preview;
}



function renderProductsTree($productsTree) {
	$html = "<ul>";

	foreach ($productsTree as $section) {
		$html .= "<li>";
		$html .= "<a href=\"{$section['link']}\">{$section['name']}</a>";

		if (!empty($section['products'])) {
			$html .= "<ul>";
			foreach ($section['products'] as $product) {
				$html .= "<li><a href=\"{$product['link']}\">{$product['name']}</a></li>";
			}
			$html .= "</ul>";
		}

		if (!empty($section['subsections'])) {
			$html .= renderProductsTree($section['subsections']); // FIXED LINE
		}

		$html .= "</li>";
	}

	$html .= "</ul>";
	return $html;
}

function renderProductsTreeContentOnly($productsTree) {
	$html = "";
	foreach ($productsTree as $section) {
		$html .= "<li><a class='sm_section' href=\"{$section['link']}\">{$section['name']}</a>";
		if (!empty($section['products'])) {
			$html .= "<ul>";
			foreach ($section['products'] as $product) {
				$html .= "<li><a class='sm_item' href=\"{$product['link']}\">{$product['code']} - {$product['name']}</a></li>";
			}
			$html .= "</ul>";
		}
		if (!empty($section['subsections'])) {
			$html .= "<ul>" . renderProductsTreeContentOnly($section['subsections']) . "</ul>";
		}
		$html .= "</li>";
	}
	return $html;
}

function renderArticleTree($tree) {
	$html = "<ul>";

	foreach ($tree as $section) {
		$html .= "<li>";
		$html .= "<a href=\"{$section['link']}\">{$section['name']}</a>";

		if (!empty($section['articles'])) {
			$html .= "<ul>";
			foreach ($section['articles'] as $article) {
				$html .= "<li><a href=\"{$article['link']}\">{$article['name']}</a></li>";
			}
			$html .= "</ul>";
		}

		if (!empty($section['subsections'])) {
			$html .= renderArticleTree($section['subsections']);
		}

		$html .= "</li>";
	}

	$html .= "</ul>";
	return $html;
}

function renderArticleTreeContentOnly($tree) {
	$html = "";
	foreach ($tree as $section) {
		$html .= "<li><a class='sm_section' href=\"{$section['link']}\">{$section['name']}</a>";
		if (!empty($section['articles'])) {
			$html .= "<ul>";
			foreach ($section['articles'] as $article) {
				$html .= "<li><a class='sm_item' href=\"{$article['link']}\">{$article['name']}</a></li>";
			}
			$html .= "</ul>";
		}
		if (!empty($section['subsections'])) {
			$html .= "<ul>" . renderArticleTreeContentOnly($section['subsections']) . "</ul>";
		}
		$html .= "</li>";
	}
	return $html;
}
function renderStaticPages($pages) {
	$html = "<ul>";

	foreach ($pages as $page) {
		$html .= "<li><a href=\"{$page['link']}\">{$page['linkText']}</a></li>";
	}

	$html .= "</ul>";
	return $html;
}

function renderStaticPagesContentOnly($pages) {
	$html = "";
	foreach ($pages as $page) {
		$html .= "<li><a class='sm_section' href=\"{$page['link']}\">{$page['linkText']}</a></li>";
	}
	return $html;
}