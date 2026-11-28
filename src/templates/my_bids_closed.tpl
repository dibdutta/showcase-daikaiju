{include file="header.tpl"}
<script type="text/javascript" src="{$actualPath}/javascript/lightbox/jquery.lightbox-0.5.js"></script>
<link rel="stylesheet" type="text/css" href="{$actualPath}/javascript/lightbox/jquery.lightbox-0.5.css" media="screen" />

{literal}
<script type="text/javascript">
function toggleDiv(id,flagit) {
	if (flagit=="1"){
	if (document.layers) document.layers[''+id+''].visibility = "show"
	else if (document.all) document.all[''+id+''].style.visibility = "visible"
	else if (document.getElementById) document.getElementById(''+id+'').style.visibility = "visible"
	}
	else
	if (flagit=="0"){
	if (document.layers) document.layers[''+id+''].visibility = "hide"
	else if (document.all) document.all[''+id+''].style.visibility = "hidden"
	else if (document.getElementById) document.getElementById(''+id+'').style.visibility = "hidden"
	}
}
</script>
<style type="text/css">.div {position:absolute;  left: 375px; min-width:120px; list-style-type:none; visibility:hidden;background-color:#006691;color:white; z-index:50;margin-left:80px;}</style>

{/literal}
<div id="forinnerpage-container">
    <div id="wrapper">
        <!--Header themepanel Starts-->
        <div id="headerthemepanel">
          <!--Header Theme Starts-->
          {include file="search-login.tpl"} 
          <!--Header Theme Ends-->
        </div>
        <!--Header themepanel Ends-->    
        <div id="inner-container">
        {include file="right-panel.tpl"}
         <div id="center"><div id="squeeze"><div class="right-corner">
        
            <div id="inner-left-container">
                <!--Page body Starts-->
                <div class="innerpage-container-main">
                   <!--<div class="top-mid"><div class="top-left"></div></div>
                <div class="top-right"></div> -->
                   
                    <div class="left-midbg"> 
                    <div class="right-midbg">
                    <div class="mid-rept-bg">
                    <div class="dashboard-main" style="margin-left:0;">
                                <h1>My Closed Items</h1>
                                <!--<p>(*Note:This is an "at a glance view".For complete details please refer to User Section located at right). </p>-->
                                </div>
                        <div class="light-grey-bg-inner">
                        	<div class="inner-grey">
                            <!--<div class="left-submenu">
                                <span class="goto-span"><strong>GO TO: <u>FIXED PRICE</u></strong></span>
                                <ul class="menu">
                                    <li>[<a href="{$actualPath}/offers">My Outgoing Counters</a>]</li>
                                    <li>[<a href="{$actualPath}/offers?mode=incoming_counters">My Incoming Counters</a>]</li>
                                </ul>
                            </div>-->
                            <div class="right-submenu">
                                <span class="goto-span"><strong>ITEMS I HAVE:</strong></span>
                                <ul class="menu">
                                    <li>[<!--  <a href="{$actualPath}/my_bid">My Bids</a>--></li>
                                    <li><img class="imgprpty" src="{$smarty.const.CLOUD_STATIC}losing-bid-img.png" width="13" height="14" border="0"  /><a class="red" href="{$actualPath}/my_bid?mode=closed&type=losing">My Losing</a>|</li>
                                    <li><img class="imgprpty" src="{$smarty.const.CLOUD_STATIC}winning-bid-img.png" width="13" height="14" border="0" /><a class="green" href="{$actualPath}/my_bid?mode=closed&type=winning">My Winning</a>]</li>
                                    <li>[<a href="{$actualPath}/my_bid?mode=fixed_puchases">Purchases</a>]</li>
                                </ul>	
                            </div>
                            
                            </div>
                            <div class="clear"></div>
                        </div>
                        
                        <div class="display-listing-main">
                        	<div>
                            {if $weekOptions}
                            <form method="get" action="{$actualPath}/my_bid" class="kl-cf" role="search" aria-label="Filter closed items by auction">
                                <input type="hidden" name="mode" value="closed" />
                                <input type="hidden" name="type" value="{$closedType}" />
                                {if $smarty.request.toshow}<input type="hidden" name="toshow" value="{$smarty.request.toshow|escape:'html'}" />{/if}
                                <div class="kl-cf__field">
                                    <label for="week_id" class="kl-cf__label">Show {if $closedType == 'losing'}items I lost{else}items I won{/if} in</label>
                                    <div class="kl-cf__select">
                                        <select name="week_id" id="week_id" onchange="this.form.submit()">
                                            <option value="0"{if !$selectedWeekId} selected="selected"{/if}>All weekly auctions</option>
                                            {foreach from=$weekOptions item=wk}
                                            <option value="{$wk.auction_week_id}"{if $selectedWeekId == $wk.auction_week_id} selected="selected"{/if}>{$wk.auction_week_title|escape:'html'} &middot; ended {$wk.auction_week_end_date|date_format:"%b %e, %Y"}</option>
                                            {/foreach}
                                        </select>
                                    </div>
                                    <noscript><button type="submit" class="kl-cf__go">Show</button></noscript>
                                </div>
                                <div class="kl-cf__meta" aria-live="polite">
                                    <span class="kl-cf__count">{$total|default:0} {if $total == 1}item{else}items{/if}</span>
                                    {if $selectedWeekId}<a class="kl-cf__clear" href="{$actualPath}/my_bid?mode=closed&amp;type={$closedType}">Show all auctions</a>{/if}
                                </div>
                            </form>
                            {/if}
                            {if $total > 0}
                            <div class="top-display-panel2">
                                <div class="left-area">
                                    <div class="results-area" style="width:200px;"><span>{$displayCounterTXT}</span></div>
                                    <div class="pagination" style="width:200px;">{$pageCounterTXT}</div>                            
                            </div>                      
                            </div>
                            {/if}
                            <div class="display-listing-main buylist pt20 pb20" id="offers">
                        	<div>
                            
                            <table class="list-bid-det-main" cellpadding="0" cellspacing="0" border="0">
                             {if $total > 0}
                             
                             {section name=counter loop=$bidDetails}
							 	<tr>
                                    <td colspan="4">
                                        <div class="gnrl-listing">
                                         <div >
                                        <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <th width="10%" class="text bold">Bid Won/Lost</th>
                                                <th width="20%" class="text bold">Bid Time</th>
                                                <th width="20%" class="text bold">Bid Date</th>
                                                <th width="20%" class="text bold">Bid Amount/Proxy Bid</th>
                                            </tr>
                                       {section name=bid_count loop=$bidDetails[counter].bids} 
                                            {if ($bidDetails[counter].bids[bid_count].bid_is_won=='1') && $bidDetails[counter].highest_bid <= $bidDetails[counter].bids[bid_count].bid_amount && $bidDetails[counter].auction_is_sold <>'2'}
                                                  <tr class="green">
                                                   <td style="border-left:1px solid #DFDFDF;">
                                                    &nbsp;&nbsp;<img src="{$smarty.const.CLOUD_STATIC}winning-bid-img.png" border="0" title="winning" />
                                                   </td>
                                                   <td class="text">{$bidDetails[counter].bids[bid_count].bid_time|date_format:"%I:%M:00 %p"} EDT</td>
                                                   <td class="text">{*{$bidDetails[counter].bids[bid_count].bid_time|date_format:"%A"} &nbsp;&nbsp;*}{$bidDetails[counter].bids[bid_count].post_date}</td>
                                                   <td class="text">{if $bidDetails[counter].proxy_amnt > $bidDetails[counter].bids[bid_count].bid_amount}${$bidDetails[counter].proxy_amnt|number_format:2}{else}${$bidDetails[counter].bids[bid_count].bid_amount|number_format:2}{/if}</td>
                                                   </tr>
                                                {/if}
                                                {if ($bidDetails[counter].bids[bid_count].bid_is_won=='1') && $bidDetails[counter].highest_bid <= $bidDetails[counter].bids[bid_count].bid_amount && $bidDetails[counter].auction_is_sold =='2'}
                                                   <tr class="green">
                                                    <td style="border-left:1px solid #DFDFDF;">
                                                    &nbsp;&nbsp;<img src="{$smarty.const.CLOUD_STATIC}winning-bid-img.png" border="0" title="winning" />
                                                   </td>
                                                   <td class="text">{$bidDetails[counter].bids[bid_count].bid_time|date_format:"%I:%M:00 %p"} EDT</td>
                                                   <td class="text">{*{$bidDetails[counter].bids[bid_count].bid_time|date_format:"%A"} &nbsp;&nbsp;*}{$bidDetails[counter].bids[bid_count].post_date}</td>
                                                   <td class="text">{if $bidDetails[counter].proxy_amnt > $bidDetails[counter].bids[bid_count].bid_amount}${$bidDetails[counter].proxy_amnt|number_format:2}{else}${$bidDetails[counter].bids[bid_count].bid_amount|number_format:2}{/if}</td>
                                                   </tr>
                                                {/if}
                                                {if $bidDetails[counter].highest_bid > $bidDetails[counter].bids[bid_count].bid_amount}
                                                   <tr class="red">
                                                    <td style="border-left:1px solid #DFDFDF;">
                                                    &nbsp;&nbsp;<img src="{$smarty.const.CLOUD_STATIC}losing-bid-img.png" border="0" title="losing" />
                                                    </td>
                                                    <td class="text">{$bidDetails[counter].bids[bid_count].bid_time|date_format:"%I:%M:00 %p"} EDT</td>
                                                    <td class="text">{*{$bidDetails[counter].bids[bid_count].bid_time|date_format:"%A"} &nbsp;&nbsp;*}{$bidDetails[counter].bids[bid_count].post_date}</td>
                                                    <td class="text">{if $bidDetails[counter].proxy_amnt > $bidDetails[counter].bids[bid_count].bid_amount}${$bidDetails[counter].proxy_amnt|number_format:2}{else}${$bidDetails[counter].bids[bid_count].bid_amount|number_format:2}{/if}
                                                    {if $bidDetails[counter].auction_is_sold=='0'}&nbsp; (Unsold) {/if}
                                                    {if $bidDetails[counter].auction_is_sold!='0' && $bidDetails[counter].highest_bid==$bidDetails[counter].bids[bid_count].bid_amount && $bidDetails[counter].bids[bid_count].is_proxy=='0'}&nbsp; (Outbid) {/if}
                                                    </td>
                                                    </tr>
                                                 {/if}
                                                 {if $bidDetails[counter].highest_bid == $bidDetails[counter].bids[bid_count].bid_amount && $bidDetails[counter].bids[bid_count].bid_is_won=='0'}
                                                 <tr class="red">
                                                    <td style="border-left:1px solid #DFDFDF;">
                                                    &nbsp;&nbsp;<img src="{$smarty.const.CLOUD_STATIC}losing-bid-img.png" border="0" title="losing" />
                                                    </td>
                                                    <td class="text">{$bidDetails[counter].bids[bid_count].bid_time|date_format:"%I:%M:00 %p"} EDT</td>
                                                    <td class="text">{*{$bidDetails[counter].bids[bid_count].bid_time|date_format:"%A"} &nbsp;&nbsp;*}{$bidDetails[counter].bids[bid_count].post_date}</td>
                                                    <td class="text">{if $bidDetails[counter].proxy_amnt > $bidDetails[counter].bids[bid_count].bid_amount}${$bidDetails[counter].proxy_amnt|number_format:2}{else}${$bidDetails[counter].bids[bid_count].bid_amount|number_format:2}{/if}
                                                    {if $bidDetails[counter].auction_is_sold=='0'}&nbsp; (Unsold) {/if}
                                                    {if $bidDetails[counter].auction_is_sold!='0' && $bidDetails[counter].highest_bid==$bidDetails[counter].bids[bid_count].bid_amount && $bidDetails[counter].bids[bid_count].is_proxy=='0'}&nbsp; (Outbid) {/if}
                                                    </td>
                                                    </tr>
                                                {/if} 
                                         {/section}
                                          
                                        </table>
                                        </div>
                                       </div> 
                                    </td>
                                    
                                </tr>
                                <tr>
                                    <td style="width:130px;" valign="top">
                                        <div class="posterdetails">
                                        <div id="gallery_{$smarty.section.counter.index}">
                                        <table align="center"><tbody><tr><td align="left" valign="middle" style="border:none;">
                                                <div class="buylisttb">
                                       <div><img  class="image-brdr" src="{$bidDetails[counter].image_path}" border="0"  border="0" onclick="redirect_poster_details({$bidDetails[counter].auction_id}, 0, 1);" style="cursor:pointer;" /></div></div>
                                       </td></tr></tbody></table>
                                         </div>
                                       </div>
                                    </td>
                                    <td style="width:129px;" valign="top" class="text">
                                    <span style="cursor:pointer;" onclick="redirect_poster_details({$bidDetails[counter].auction_id}, 0, 1);"> &nbsp;&nbsp;{$bidDetails[counter].poster_title}{*$bidDetails[counter].poster_sku*}</span><br/><br/>
                                     {if $bidDetails[counter].fk_auction_type_id==3}
                                        <strong>&nbsp;&nbsp;Start Bid</strong><br />
                                        <span><em>&nbsp;&nbsp;${$bidDetails[counter].auction_asked_price|number_format:2}</em></span><br />
                                     {/if} 
                                     {if $bidDetails[counter].fk_auction_type_id==2}
                                        <strong>&nbsp;&nbsp;Start Bid</strong><br />
                                        <span><em>&nbsp;&nbsp;${$bidDetails[counter].auction_asked_price|number_format:2}</em></span><br />
                                       {* <strong>&nbsp;&nbsp;Buy Now</strong><br />
                                        <span><em>&nbsp;&nbsp;${$bidDetails[counter].auction_buynow_price|number_format:2}</em></span><br />*}
                                     {/if}  
                                     {if $bidDetails[counter].fk_auction_type_id==1}
                                        <strong>Asking Price</strong><br />
                                        <span><em>${$bidDetails[counter].auction_asked_price|number_format:2}</em></span><br />
                                     {/if}
                                    </td>
                                    <td style="width:348px; padding:0 15px;" valign="top">
                                         <p class="poster-txt">{$bidDetails[counter].poster_desc}</p>
                                    </td>
                                    <td style="width:173px;" valign="top" class="poster-txt">
                                    <p >Number of Bids: {$bidDetails[counter].count_bid}</p><br/>
                                    <div id="div_{$bidDetails[counter].auction_id}" class="div">
                                    <ui>
                                    {section name=pop_counter loop=$bidDetails[counter].bid_popup}
                                    <li>&nbsp;<b>{$bidDetails[counter].bid_popup[pop_counter].user_name}:</b>&nbsp;${$bidDetails[counter].bid_popup[pop_counter].bid_amount}&nbsp;</li>
                                    {/section}
                                    </ui>
                                    </div>
                                    <p>Highest Bid: ${$bidDetails[counter].highest_bid|number_format:2}</p>
                                    </td>
                                </tr>
                                
                                {/section}
								<tr>
								  <td colspan="4">&nbsp;
									
								  </td>
								  </tr>
                                {else}
                                 <tr><td colspan="4">
                                    <div class="kl-empty" role="status">
                                        <svg class="kl-empty__icon" viewBox="0 0 64 64" width="56" height="56" aria-hidden="true" focusable="false">
                                            <circle cx="32" cy="32" r="30" fill="#fff5f5"/>
                                            <path d="M22 26l12-12 8 8-12 12z" fill="none" stroke="#bd1a21" stroke-width="3" stroke-linejoin="round"/>
                                            <path d="M30 30l-12 12" stroke="#bd1a21" stroke-width="3" stroke-linecap="round"/>
                                            <path d="M20 48h24" stroke="#bd1a21" stroke-width="3" stroke-linecap="round"/>
                                        </svg>
                                        <h3 class="kl-empty__title">
                                            {if $closedType == 'losing'}No lots you were outbid on{else}No winning lots{/if}{if $selectedWeekTitle} in {$selectedWeekTitle|escape:'html'}{/if}
                                        </h3>
                                        <p class="kl-empty__text">
                                            {if $selectedWeekTitle}
                                                {if $closedType == 'losing'}You didn't lose any lots in this auction.{else}You didn't win any lots in this auction.{/if}
                                            {else}
                                                {if $closedType == 'losing'}Lots you bid on but didn't win will appear here once their auction closes.{else}Lots you win will appear here once their auction closes.{/if}
                                            {/if}
                                        </p>
                                        <div class="kl-empty__actions">
                                            {if $selectedWeekId}
                                            <a class="kl-btn kl-btn--primary" href="{$actualPath}/my_bid?mode=closed&amp;type={if $closedType == 'losing'}winning{else}losing{/if}&amp;week_id={$selectedWeekId}">{if $closedType == 'losing'}See lots I won in this auction{else}See lots I was outbid on{/if}</a>
                                            <a class="kl-btn kl-btn--ghost" href="{$actualPath}/my_bid?mode=closed&amp;type={$closedType}">Show all auctions</a>
                                            {else}
                                            <a class="kl-btn kl-btn--primary" href="{$actualPath}/buy?list=weekly">Browse live auctions</a>
                                            {/if}
                                        </div>
                                    </div>
                                 </td></tr>
                                {/if} 
                            </table>
                            </div>
                            </div>
                            {if $total > 0}
                            <div class="top-display-panel2">
							<div class="left-area">
								<div class="results-area" style="width:200px;"><span>{$displayCounterTXT}</span></div>
								<div class="pagination" style="width:200px;">{$pageCounterTXT}</div>
							</div>                      
							</div>
                            {/if}
                            
                            
                            
                            </div>
                        	</div> 
                        
                        <div class="clear"></div>                       
                    </div>
                    </div>
                    </div>
                    
                    <!--<div class="btm-mid"><div class="btom-left"></div></div><div class="btom-right"></div>-->
                	
            	</div>
                <!--Page body Ends-->
            </div>       
            
             </div></div></div> 
          
        </div>    
		{include file="gavelsnipe.tpl"} 
    </div>
    <div class="clear"></div>
</div>
{include file="foot.tpl"}