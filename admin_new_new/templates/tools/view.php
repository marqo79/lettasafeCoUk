<?php
$subdirItemsSlash="tools/";
$prefix="Tool";
$arrTools=[
	[
		"group"=>"Migrate Orders",
		"sub"=>[
			["link"=>"convertOrdersNew.php",
    "head"=>"Migrate Orders.",
    "desc"=>"Before you start upload full table from old DB OrdersNew.<br>This script will convert old orders to new format.<br>It will create Customwr and move order data."],
  ],
 ],
 [
		"group"=>"Additional Actions",
		"sub"=>[
			["link"=>"addBreadcrumbProd.php","head"=>"Add BreadCrumbs for Products.","desc"=>"Updates 'products' with breadcrumb data."],
			["link"=>"addBreadcrumbSec.php","head"=>"Add BreadCrumbs for Sections.","desc"=>"Updates 'sections' with breadcrumb data."],
			["link"=>"addSectionProdCount.php","head"=>"Add product count to 'sections'.","desc"=>"Updates 'section' with nu,ber of products which are in 'products_tree' and 'products'.<br>Only visible products."],
			["link"=>"productsWithoutColoursData.php","head"=>"Check if product has colours.","desc"=>"Output products not existent in 'products_stock_colours' but existing in 'products'."],
			["link"=>"productsNoInXMLS.php","head"=>"Check if product has XML data.","desc"=>"Makes products IVISIBLE when no in XMLs<br>Outputs products not existent in 'Axpol XML files."],
			["link"=>"removeFromMarkupImportantDeletedProducts.php","head"=>"Clean 'products_markup_important' table.","desc"=>"Remove deleted products from 'products_markup_important' table."],
			["link"=>"moveCustomersAddressToCustomers.php","head"=>"Customer Addresses moving.","desc"=>"Move customer address data to main customer table. This is needed for new construction of customers table."],
			["link"=>"addMetaTitleDescProd.php","head"=>"Add Meta Products","desc"=>"Create META Title and DESCRIPRION for products."],
			["link"=>"createArrayJSVideoHome.php","head"=>"Create JS ARRAY for video","desc"=>"Create JS ARRAY for video of products for HOME page."],
		],
	],
		
];
//printR($arrTools);
?>
<div class="view_canvas">
	<div class="viev_canvas_Header"><?=$prefix;?>s' List</div>
	<div class="mainStructureView h91proc">
		<div class="tool_group">
			<?php
			foreach($arrTools as $t)
			{
			?>
			<div class="itemBox toolgr_head font13">
				<div class="itemBoxHeadDiv"><?=$t["group"];?></div>
			
				<div class="tools">
				<?php
					foreach($t["sub"] as $m2=>$t2)
					{
					?>
					<a class="group_record boxBorder" href="<?=$pathAdminSlash.$subdirItemsSlash.$t2["link"];?>">
						<div class="toolhead font14"><?=$t2["head"];?></div>
						<div class="tooldesc font12"><?=$t2["desc"];?></div>
						<div class="toollink font11"><?=$t2["link"];?></div>
					</a>
					<?php
					}
				?>
				</div>
			</div>
			<?php
			}
			?>
		</div>
	</div>
</div>
<div class="mainCanvasBottom">
	<form id="sForm" method="POST" action="<?=$pathSlashAdmin.$subdirItemsSlash;?>process.php">
		<input type="hidden" name="returnURL" value="<?=$path.$_SERVER['REQUEST_URI'];?>">
	</form>		
</div>