<?php
if(!empty($orderID)) {
    $safeOrderID = mysqli_real_escape_string($pDB, $orderID);
    $orderData=new Order($safeOrderID,0,0);
  
    if(!$orderData->isEmpty())
    {
        $customerDetails=array_values(array_filter([$orderData->getOrderName(),$orderData->getOrderEmail(),!empty($orderData->getOrderPhone()) ? 'tel:' . $orderData->getOrderPhone() : '']));
        $billingDetails=array_values(array_filter([$orderData->getOrderCompanyname(),!empty($orderData->getOrderPhone()) ? 'tel:' . $orderData->getOrderPhone() : '',$orderData->getOrderAddress(),$orderData->getOrderAddress2(),$orderData->getOrderCity(),$orderData->getOrderPostcode(),$orderData->getOrderCountry()]));
        $deliveryDetails=array_values(array_filter([$orderData->getOrderDcompanyname(),!empty($orderData->getOrderDphone()) ? 'tel:' . $orderData->getOrderPhone() : '',$orderData->getOrderDaddress(),$orderData->getOrderDaddress2(),$orderData->getOrderDcity(),$orderData->getOrderDpostcode(),$orderData->getOrderDcountry()]));
        $xfOptions=$orderData->getOrderInvData();
        //printR(unserialize($orderData->getOrderInvData()));   
        $statusTxt="";
        if($orderData->getOrderPay() !== 'Y'){$statusTxt="NOT PAID";$payStatus = "Order ID: $safeOrderID is NOT PAID<br>Please try again or contact us for more details or to pay with another method.";$showFormToPay=true;}
        else{$statusTxt="PAID";$payStatus="Order ID: $safeOrderID is PAID<br>Thank you.";$showFormToPay=false;}
        //echo '>>>'.$orderData->getOrderProductID().'<<<';
        $product= new Product($orderData->getOrderProductID(),"");
        ?>
        <div class="ss" id="printable">
            <div class="valignb"><h2><?=$payStatus;?></h2></div>
            <div class="orderTop">
                <div><?=implode("<br>",$clearedGenData);?></div>
                <div>
                    <div class="dflexcol gap5">
                        <div class="tAlignR">Order Number: <span class="fntBold fnt15"><?=$safeOrderID;?></span></div>
                        <div class="tAlignR">Date: <span class="fntBold"><?=date('Y-m-d H:i', $orderData->getOrderDate());?></span></div>
                        <div class="tAlignR">Order Total: <span class="fntBold fnt15"><?=$currSymbol.$orderData->getOrderPrice();?></span></div>
                        <div class="paymStatus"><?=$statusTxt;?></div>
                    </div>
                </div>
            </div> 
            <div class="orderProd">
                <div class="ordrercanvas">    
                    <div class="proddetails">
                        <div class="pr">
                            <span class="pcode2">Product code: <?=$product->getProductCode();?></span>
                        </div>
                     <img class="border1" src="<?=$pathslash.$pathToShopimages.$fileUploadSetting["products"]["subfolders"]["normal"]["path"].$product->getProductImages();?>" alt="<?=$product->getProductName().'-'.$product->getProductCode();?>">
                    </div>
                </div>
                <div class="orderRightPannel">
                    <div class="selected_xfprod">
                        <div class="h2 c_orange">You have selected:</div>
                        <div class="sel_prod_name"><?=$product->getProductName();?> (<?=$currSymbol.$product->getProductPrice();?>)</div>    
                    </div>
                    <div id="orderDetails">
                    <?php
                    foreach ($xfOptions as $category => $options) {
                     $id = 'txt' . strtoupper($category);
                     echo '<div class="c_orange sopts">' . htmlspecialchars($category) . ':<span>';
                     foreach ($options as $label => $details) {
                      foreach ($details as $idKey => $values) {
                       $ueVal = !empty($values[1]) ? '[' . $values[1] . ']' : '';
                       $price = (float)($values[0] ?? 0);
                       $priceTxt=' (' .$currSymbol. number_format($price, 2) . ')';
                       echo '<div>' . htmlspecialchars($label).' '.$ueVal.$priceTxt.'</div>';
                      }
                      echo '</span></div>' . PHP_EOL;
                     }
                    }
                    ?>
                    </div>
                    <div>
                        <div class="orderTotalPrice">Order Total: <span>&#163;</span><span class="priceTotal"><?=$orderData->getOrderPrice();?></span></div>
                        <?php
                        if($showFormToPay)
                        {
                            $encryptedId = encrypt_id(intval($safeOrderID));
                            $payButtonSrc = $pathslash . $imagesPath . 'bt_pay.png';
                            $formAction = $pathslash . 'orderPayment.php';     
                            echo <<<HTML
                            <form action="{$formAction}" method="POST">
                               <div class="orderPayMessage">
                                   <div class="dflexcol alitemsC">
                                       <div>{$payStatus}</div>
                                       <button type="submit">
                                           <img class="no-print-img" src="{$payButtonSrc}" alt="Pay Now" style="display: block;">
                                       </button>   
                                   </div>  
                               </div>
                               <input type="hidden" name="secure" value="{$encryptedId}">
                               <input type="hidden" name="id" value="{$safeOrderID}">
                            </form>
                            HTML;     
                        }
                        $printButtonSrc = $pathslash . $imagesPath . 'bt_print.png';
                        echo <<<HTML
                            <div class="dflexcol alitemsC padd_10">
                                <button onclick="printDiv('printable','{$safeOrderID}')"><img class="no-print-img" src="{$printButtonSrc}" alt="Print" style="display: block;"></button>
                            </div>  
                        HTML;
                     ?>
                    </div>
                </div> 
            </div> 
            <div class="orderAddress">
                <div>
                    <div class="orderAHeader">Customer Details</div>
                    <?=implode("<br>",$customerDetails);?>
                </div>
                <div>
                   <div class="orderAHeader">Invoice Details</div>
                   <?=implode("<br>",$billingDetails);?>
                </div>
                <div>
                   <div class="orderAHeader">Delivery Details</div>
                   <?=implode("<br>",$deliveryDetails);?>
                </div>
            </div> 
        </div>   
    <?php   
    }
    else
    {//isEmpty true
        $payStatus="No order found for ID: $safeOrderID.";$showFormToPay=false;
        echo <<<HTML
        <div class="valignb h500">
            <div class="dflexcol alitemsC">
                <div class="fnt15 fntBold">{$payStatus}</div>  
            </div>
        </div>
        HTML;    
    }  
}
else 
{
    $payStatus="Invalid or missing order ID.";$showFormToPay=false;
    echo <<<HTML
    <div class="valignb h500">
        <div class="dflexcol alitemsC">
            <div class="fnt15 fntBold">{$payStatus}</div>  
        </div>
    </div>
    HTML;  
}

