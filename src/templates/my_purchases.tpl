{include file="header.tpl"}
<script type="text/javascript" src="{$actualPath}/javascript/lightbox/jquery.lightbox-0.5.js"></script>
<link rel="stylesheet" type="text/css" href="{$actualPath}/javascript/lightbox/jquery.lightbox-0.5.css" media="screen" />
<link rel="stylesheet" type="text/css" href="{$actualPath}/javascript/lightbox/lightbox-0.5.css" media="screen" />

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
<style type="text/css">.div {position:absolute;  left: 475px; min-width:100px; list-style-type:none; visibility:hidden;background-color:#006691;color:white; z-index:50;}</style>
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
                
                  
                  	 <div class="left-midbg"> 
                    <div class="right-midbg"> 
                    <div class="mid-rept-bg">
                    
                    <div class="dashboard-main" style="margin-left:0;">
                                <h1>My Closed Items</h1>
                                <!--<p>(*Note:This is an "at a glance view".For complete details please refer to User Section located at right). </p>-->
                                </div>
                    
                    
                    {assign var="klTab" value="purchases"}
                            <nav class="kl-tabs" aria-label="My closed items">
                                <span class="kl-tabs__label">Items I have</span>
                                <div class="kl-tabs__list">
                                    <a class="kl-tab kl-tab--lost{if $klTab == 'losing'} is-active{/if}" href="{$actualPath}/my_bid?mode=closed&amp;type=losing"{if $klTab == 'losing'} aria-current="page"{/if}>
                                        <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path d="M10 15v4a3 3 0 0 0 3 3l4-9V2H5.7a2 2 0 0 0-2 1.7l-1.4 9A2 2 0 0 0 4.3 15H10zM17 2h3a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2h-3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Lost
                                    </a>
                                    <a class="kl-tab kl-tab--won{if $klTab == 'winning'} is-active{/if}" href="{$actualPath}/my_bid?mode=closed&amp;type=winning"{if $klTab == 'winning'} aria-current="page"{/if}>
                                        <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.3a2 2 0 0 0 2-1.7l1.4-9A2 2 0 0 0 19.7 9H14zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Won
                                    </a>
                                    <a class="kl-tab kl-tab--buy{if $klTab == 'purchases'} is-active{/if}" href="{$actualPath}/my_bid?mode=fixed_puchases"{if $klTab == 'purchases'} aria-current="page"{/if}>
                                        <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4zM3 6h18M16 10a4 4 0 0 1-8 0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Purchases
                                    </a>
                                </div>
                            </nav>
                    <!--<div class="light-grey-bg-inner">
                    <input type="button" class="select-all-btn" />
                    <input type="button" class="watch-slctd-btn" />
                    <a href="#"><strong>How to Order?</strong></a>
                    <input type="button" class="place-all-bids-btn" />
                    </div>-->
                    <!-- Poster details start-->
                    
                    <div class="display-listing-main buylist pt20 pb20" id="offers">
                        	<div>
                    {if $auctionRows}
                        <ul class="kl-items">
                        {section name=counter loop=$auctionRows}
                            {assign var="klHref" value="`$actualPath`/buy?mode=poster_details&amp;auction_id=`$auctionRows[counter].auction_id`&amp;fixed=1"}
                            {assign var='offers' value=$auctionRows[counter].offers}
                            <li class="kl-item">
                                <a class="kl-item__thumb" href="{$klHref}"><img src="{$auctionRows[counter].image_path}" alt="{$auctionRows[counter].poster_title|strip_tags|escape:'html'}" loading="lazy" /></a>
                                <div class="kl-item__body">
                                    <div class="kl-item__head">
                                        <h3 class="kl-item__title"><a class="kl-item__link" href="{$klHref}">{$auctionRows[counter].poster_title}</a></h3>
                                    </div>
                                    {if $auctionRows[counter].categories}
                                    <ul class="kl-tags">
                                    {section name=catCounter loop=$auctionRows[counter].categories}
                                        {if $auctionRows[counter].categories[catCounter].fk_cat_type_id == 1}<li><span>Size</span> {$auctionRows[counter].categories[catCounter].cat_value}</li>
                                        {elseif $auctionRows[counter].categories[catCounter].fk_cat_type_id == 2}<li><span>Genre</span> {$auctionRows[counter].categories[catCounter].cat_value}</li>
                                        {elseif $auctionRows[counter].categories[catCounter].fk_cat_type_id == 5}<li><span>Condition</span> {$auctionRows[counter].categories[catCounter].cat_value}</li>
                                        {/if}
                                    {/section}
                                    </ul>
                                    {/if}
                                    {if $auctionRows[counter].count_offer > 0}
                                    <dl class="kl-stats">
                                        <div><dt>Total offers</dt><dd>{$auctionRows[counter].count_offer}</dd></div>
                                        <div><dt>Highest offer</dt><dd>${$auctionRows[counter].highest_offer}</dd></div>
                                    </dl>
                                    {/if}
                                    {if $auctionRows[counter].poster_desc}<div class="kl-item__desc">{$auctionRows[counter].poster_desc}</div>{/if}
                                    <table class="kl-bids">
                                        <caption>Your offers</caption>
                                        <thead><tr><th scope="col" class="kl-num">Offer</th><th scope="col">Status</th><th scope="col" class="kl-num">Counter offer</th><th scope="col">Counter status</th></tr></thead>
                                        <tbody>
                                        {section name=offerCounter loop=$offers}
                                        <tr>
                                            <td class="kl-num">${$offers[offerCounter].offer_amount}</td>
                                            <td><span id="ofr_status_{$offers[offerCounter].offer_id}" class="kl-chip {if $offers[offerCounter].offer_is_accepted == 1}kl-chip--won{elseif $offers[offerCounter].offer_is_accepted == 2}kl-chip--lost{else}kl-chip--muted{/if}">{if $offers[offerCounter].offer_is_accepted == 0}Pending{elseif $offers[offerCounter].offer_is_accepted == 1}Accepted{elseif $offers[offerCounter].offer_is_accepted == 2}Rejected{/if}</span></td>
                                            <td class="kl-num">{if $offers[offerCounter].cntr_offer_id > 0}${$offers[offerCounter].cntr_ofr_offer_amount}{else}<span class="kl-dash">&mdash;</span>{/if}</td>
                                            <td id="cntr_ofr_status_{$offers[offerCounter].offer_id}">
                                            {if $offers[offerCounter].cntr_offer_id > 0}
                                                {if $offers[offerCounter].cntr_ofr_offer_is_accepted == 0}
                                                <span class="kl-actions">
                                                    <button type="button" class="kl-sbtn kl-sbtn--primary" onclick="acceptOffer({$auctionRows[counter].auction_id}, {$offers[offerCounter].offer_id}, {$offers[offerCounter].cntr_offer_id}, 'buyer');">Accept</button>
                                                    <button type="button" class="kl-sbtn" onclick="rejectOffer({$offers[offerCounter].offer_id}, {$offers[offerCounter].cntr_offer_id}, 'buyer');">Reject</button>
                                                </span>
                                                {elseif $offers[offerCounter].cntr_ofr_offer_is_accepted == 1}<span class="kl-chip kl-chip--won">Accepted</span>
                                                {elseif $offers[offerCounter].cntr_ofr_offer_is_accepted == 2}<span class="kl-chip kl-chip--lost">Rejected</span>
                                                {/if}
                                            {else}<span class="kl-dash">&mdash;</span>{/if}
                                            </td>
                                        </tr>
                                        {/section}
                                        </tbody>
                                    </table>
                                </div>
                            </li>
                        {/section}
                        </ul>
                    {else}
                        <div class="kl-empty" role="status">
                            <svg class="kl-empty__icon" viewBox="0 0 64 64" width="56" height="56" aria-hidden="true" focusable="false">
                                <circle cx="32" cy="32" r="30" fill="#fff5f5"/>
                                <path d="M22 20l-4 6v18a2 2 0 0 0 2 2h24a2 2 0 0 0 2-2V26l-4-6zM18 26h28M38 32a6 6 0 0 1-12 0" fill="none" stroke="#bd1a21" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <h3 class="kl-empty__title">No purchases yet</h3>
                            <p class="kl-empty__text">Fixed-price items you buy or make offers on will appear here once the sale closes.</p>
                            <div class="kl-empty__actions">
                                <a class="kl-btn kl-btn--primary" href="{$actualPath}/buy?list=fixed">Shop fixed-price items</a>
                            </div>
                        </div>
                    {/if}
                    	</div>
                    </div>
					{if $total > 0}
                    <div class="top-display-panel2">
								<div class="sortblock">{$displaySortByTXT}</div>
								<div class="left-area">
									<div class="results-area">{$displayCounterTXT}</div>
									<div class="pagination">{$pageCounterTXT}</div>
								</div>                        
							</div>
					{/if}		
                    <!-- poster details end-->
                    
                    <!--<div class="light-grey-bg-inner">
                    <input type="button" class="select-all-btn" />
                    <input type="button" class="watch-slctd-btn" />
                    <a href="#"><strong>How to Order?</strong></a>
                    <input type="button" class="place-all-bids-btn" />
                    </div>-->
                      
                      <div class="clear"></div>  
                    </div>
                    </div>
                    </div>
                    
                    
                    
                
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