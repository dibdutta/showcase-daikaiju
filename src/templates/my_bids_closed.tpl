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
                        {assign var="klTab" value=$closedType}
                            <nav class="kl-tabs" aria-label="My closed items">
                                <span class="kl-tabs__label">Items I have</span>
                                <div class="kl-tabs__list">
                                    <a class="kl-tab kl-tab--lost{if $klTab == 'losing'} is-active{/if}" href="{$actualPath}/my_bid?mode=closed&amp;type=losing{if $selectedWeekId}&amp;week_id={$selectedWeekId}{/if}"{if $klTab == 'losing'} aria-current="page"{/if}>
                                        <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path d="M10 15v4a3 3 0 0 0 3 3l4-9V2H5.7a2 2 0 0 0-2 1.7l-1.4 9A2 2 0 0 0 4.3 15H10zM17 2h3a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2h-3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Lost
                                    </a>
                                    <a class="kl-tab kl-tab--won{if $klTab == 'winning'} is-active{/if}" href="{$actualPath}/my_bid?mode=closed&amp;type=winning{if $selectedWeekId}&amp;week_id={$selectedWeekId}{/if}"{if $klTab == 'winning'} aria-current="page"{/if}>
                                        <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.3a2 2 0 0 0 2-1.7l1.4-9A2 2 0 0 0 19.7 9H14zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Won
                                    </a>
                                    <a class="kl-tab kl-tab--buy{if $klTab == 'purchases'} is-active{/if}" href="{$actualPath}/my_bid?mode=fixed_puchases"{if $klTab == 'purchases'} aria-current="page"{/if}>
                                        <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4zM3 6h18M16 10a4 4 0 0 1-8 0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Purchases
                                    </a>
                                </div>
                            </nav>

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
                            
                            {if $total > 0}
                            <ul class="kl-items">
                            {section name=counter loop=$bidDetails}
                                {assign var="klHref" value="`$actualPath`/buy?mode=poster_details&amp;auction_id=`$bidDetails[counter].auction_id`&amp;sold=1"}
                                <li class="kl-item">
                                    <a class="kl-item__thumb" href="{$klHref}"><img src="{$bidDetails[counter].image_path}" alt="{$bidDetails[counter].poster_title|strip_tags|escape:'html'}" loading="lazy" /></a>
                                    <div class="kl-item__body">
                                        <div class="kl-item__head">
                                            <h3 class="kl-item__title"><a class="kl-item__link" href="{$klHref}">{$bidDetails[counter].poster_title}</a></h3>
                                            {if $closedType == 'winning'}
                                                {if $bidDetails[counter].auction_is_sold == '2'}<span class="kl-badge kl-badge--warn">Reserve not met</span>{else}<span class="kl-badge kl-badge--won">Won</span>{/if}
                                            {else}
                                                {if $bidDetails[counter].auction_is_sold == '0'}<span class="kl-badge kl-badge--muted">Unsold</span>{else}<span class="kl-badge kl-badge--lost">Outbid</span>{/if}
                                            {/if}
                                        </div>
                                        <dl class="kl-stats">
                                            <div><dt>{if $bidDetails[counter].fk_auction_type_id == 1}Asking price{else}Start bid{/if}</dt><dd>${$bidDetails[counter].auction_asked_price|number_format:2}</dd></div>
                                            <div><dt>Highest bid</dt><dd>{if $bidDetails[counter].highest_bid > 0}${$bidDetails[counter].highest_bid|number_format:2}{else}<span class="kl-dash">&mdash;</span>{/if}</dd></div>
                                            <div><dt>Bids</dt><dd>{$bidDetails[counter].count_bid}</dd></div>
                                        </dl>
                                        {if $bidDetails[counter].poster_desc}<div class="kl-item__desc">{$bidDetails[counter].poster_desc}</div>{/if}
                                        {if $bidDetails[counter].bids}
                                        <table class="kl-bids kl-bids--hist">
                                            <caption>Your bids</caption>
                                            <thead><tr><th scope="col">Result</th><th scope="col">Date</th><th scope="col">Time</th><th scope="col" class="kl-num">Amount</th></tr></thead>
                                            <tbody>
                                            {section name=bid_count loop=$bidDetails[counter].bids}
                                            {if ($bidDetails[counter].bids[bid_count].bid_is_won=='1') && $bidDetails[counter].highest_bid <= $bidDetails[counter].bids[bid_count].bid_amount}
                                            <tr>
                                                <td><span class="kl-chip kl-chip--won">Winning bid</span></td>
                                                <td>{$bidDetails[counter].bids[bid_count].post_date}</td>
                                                <td>{$bidDetails[counter].bids[bid_count].bid_time|date_format:"%I:%M %p"} ET</td>
                                                <td class="kl-num">{if $bidDetails[counter].proxy_amnt > $bidDetails[counter].bids[bid_count].bid_amount}${$bidDetails[counter].proxy_amnt|number_format:2}{else}${$bidDetails[counter].bids[bid_count].bid_amount|number_format:2}{/if}</td>
                                            </tr>
                                            {else}
                                            <tr>
                                                <td><span class="kl-chip kl-chip--{if $bidDetails[counter].auction_is_sold=='0'}muted{else}lost{/if}">{if $bidDetails[counter].auction_is_sold=='0'}Unsold{else}Outbid{/if}</span></td>
                                                <td>{$bidDetails[counter].bids[bid_count].post_date}</td>
                                                <td>{$bidDetails[counter].bids[bid_count].bid_time|date_format:"%I:%M %p"} ET</td>
                                                <td class="kl-num">{if $bidDetails[counter].proxy_amnt > $bidDetails[counter].bids[bid_count].bid_amount}${$bidDetails[counter].proxy_amnt|number_format:2}{else}${$bidDetails[counter].bids[bid_count].bid_amount|number_format:2}{/if}</td>
                                            </tr>
                                            {/if}
                                            {/section}
                                            </tbody>
                                        </table>
                                        {/if}
                                    </div>
                                </li>
                            {/section}
                            </ul>
                            {else}
                                    <div class="kl-empty" role="status">
                                        <svg class="kl-empty__icon" viewBox="0 0 64 64" width="56" height="56" aria-hidden="true" focusable="false">
                                            <circle cx="32" cy="32" r="30" fill="#fff5f5"/>
                                            <path d="M22 26l12-12 8 8-12 12z" fill="none" stroke="#bd1a21" stroke-width="3" stroke-linejoin="round"/>
                                            <path d="M30 30l-12 12" stroke="#bd1a21" stroke-width="3" stroke-linecap="round"/>
                                            <path d="M20 48h24" stroke="#bd1a21" stroke-width="3" stroke-linecap="round"/>
                                        </svg>
                                        <h3 class="kl-empty__title">
                                            {if $closedType == 'losing'}No items you were outbid on{else}No winning items{/if}{if $selectedWeekTitle} in {$selectedWeekTitle|escape:'html'}{/if}
                                        </h3>
                                        <p class="kl-empty__text">
                                            {if $selectedWeekTitle}
                                                {if $closedType == 'losing'}You didn't lose any items in this auction.{else}You didn't win any items in this auction.{/if}
                                            {else}
                                                {if $closedType == 'losing'}Items you bid on but didn't win will appear here once their auction closes.{else}Items you win will appear here once their auction closes.{/if}
                                            {/if}
                                        </p>
                                        <div class="kl-empty__actions">
                                            {if $selectedWeekId}
                                            <a class="kl-btn kl-btn--primary" href="{$actualPath}/my_bid?mode=closed&amp;type={if $closedType == 'losing'}winning{else}losing{/if}&amp;week_id={$selectedWeekId}">{if $closedType == 'losing'}See items I won in this auction{else}See items I was outbid on{/if}</a>
                                            <a class="kl-btn kl-btn--ghost" href="{$actualPath}/my_bid?mode=closed&amp;type={$closedType}">Show all auctions</a>
                                            {else}
                                            <a class="kl-btn kl-btn--primary" href="{$actualPath}/buy?list=weekly">Browse live auctions</a>
                                            {/if}
                                        </div>
                                    </div>
                            {/if}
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