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
<style type="text/css">.div {position:absolute; left:590px;  min-width:120px; list-style-type:none; visibility:hidden;background-color:#881318;color:white; z-index:50;margin-left:80px; padding:6px; outline:4px solid #881318; border: 1px solid #a3595c;}</style>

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
                                <h1>My Active Bids</h1>
                                <!--<p>(*Note:This is an "at a glance view".For complete details please refer to User Section located at right). </p>-->
                                </div>
                        {assign var="klMode" value=$smarty.request.mode|default:''}
                        <nav class="kl-tabs" aria-label="My active bids">
                            <span class="kl-tabs__label">Items I am currently</span>
                            <div class="kl-tabs__list">
                                <a class="kl-tab kl-tab--all{if $klMode != 'winning' && $klMode != 'losing'} is-active{/if}" href="{$actualPath}/my_bid"{if $klMode != 'winning' && $klMode != 'losing'} aria-current="page"{/if}>
                                    <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>All
                                </a>
                                <a class="kl-tab kl-tab--won{if $klMode == 'winning'} is-active{/if}" href="{$actualPath}/my_bid?mode=winning"{if $klMode == 'winning'} aria-current="page"{/if}>
                                    <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.3a2 2 0 0 0 2-1.7l1.4-9A2 2 0 0 0 19.7 9H14zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Winning
                                </a>
                                <a class="kl-tab kl-tab--lost{if $klMode == 'losing'} is-active{/if}" href="{$actualPath}/my_bid?mode=losing"{if $klMode == 'losing'} aria-current="page"{/if}>
                                    <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path d="M10 15v4a3 3 0 0 0 3 3l4-9V2H5.7a2 2 0 0 0-2 1.7l-1.4 9A2 2 0 0 0 4.3 15H10zM17 2h3a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2h-3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>Losing
                                </a>
                            </div>
                        </nav>
                        <div class="display-listing-main">
                            <div>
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
                            {if $total > 0 && $bidDetails}
                                <ul class="kl-items">
                                {section name=counter loop=$bidDetails}
                                    {assign var="klHref" value="`$actualPath`/buy?mode=poster_details&amp;auction_id=`$bidDetails[counter].auction_id`&amp;live_item=1"}
                                    {assign var="klWin" value=0}
                                    {capture name=klRows}
                                    {section name=bid_count loop=$bidDetails[counter].bids}
                                        {assign var="klRow" value=""}
                                        {if $bidDetails[counter].max_amount_no != '1'}
                                            {if $bidDetails[counter].bids[bid_count].bid_is_won == '1' || $bidDetails[counter].highest_bid <= $bidDetails[counter].bids[bid_count].bid_amount}{assign var="klRow" value="win"}{elseif $bidDetails[counter].highest_bid > $bidDetails[counter].bids[bid_count].bid_amount}{assign var="klRow" value="lose"}{/if}
                                        {else}
                                            {if $bidDetails[counter].highest_bid <= $bidDetails[counter].bids[bid_count].bid_amount && $bidDetails[counter].bids[bid_count].is_proxy == 1}{assign var="klRow" value="win"}
                                            {elseif ($bidDetails[counter].bids[bid_count].bid_is_won == '1' || $bidDetails[counter].highest_bid <= $bidDetails[counter].bids[bid_count].bid_amount) && $bidDetails[counter].auction_is_sold <> '2' && $bidDetails[counter].bids[bid_count].is_proxy == '0'}{assign var="klRow" value="lose"}
                                            {elseif $bidDetails[counter].highest_bid > $bidDetails[counter].bids[bid_count].bid_amount}{assign var="klRow" value="lose"}{/if}
                                        {/if}
                                        {if $klRow == 'win'}{assign var="klWin" value=1}{/if}
                                        {if $klRow}
                                        <tr>
                                            <td>{if $klRow == 'win'}<span class="kl-chip kl-chip--won">Winning</span>{else}<span class="kl-chip kl-chip--lost">Outbid</span>{/if}</td>
                                            <td>{$bidDetails[counter].bids[bid_count].post_date}</td>
                                            <td>{$bidDetails[counter].bids[bid_count].bid_time|date_format:"%I:%M %p"} ET</td>
                                            <td class="kl-num">{if $bidDetails[counter].proxy_amnt > $bidDetails[counter].bids[bid_count].bid_amount}${$bidDetails[counter].proxy_amnt|number_format:2}{else}${$bidDetails[counter].bids[bid_count].bid_amount|number_format:2}{/if}</td>
                                        </tr>
                                        {/if}
                                    {/section}
                                    {/capture}
                                    <li class="kl-item">
                                        <a class="kl-item__thumb" href="{$klHref}"><img src="{$bidDetails[counter].image_path}" alt="{$bidDetails[counter].poster_title|strip_tags|escape:'html'}" loading="lazy" /></a>
                                        <div class="kl-item__body">
                                            <div class="kl-item__head">
                                                <h3 class="kl-item__title"><a class="kl-item__link" href="{$klHref}">{$bidDetails[counter].poster_title}</a></h3>
                                                {if $klMode == 'winning' || ($klMode != 'losing' && $klWin)}<span class="kl-badge kl-badge--won">Winning</span>{else}<span class="kl-badge kl-badge--lost">Outbid</span>{/if}
                                            </div>
                                            <dl class="kl-stats">
                                                <div><dt>Start bid</dt><dd>${$bidDetails[counter].auction_asked_price|number_format:2}</dd></div>
                                                <div><dt>Highest bid</dt><dd>{if $bidDetails[counter].highest_bid > 0}${$bidDetails[counter].highest_bid|number_format:2}{else}<span class="kl-dash">&mdash;</span>{/if}</dd></div>
                                                <div class="kl-pop" tabindex="0"><dt>Bids</dt><dd>{$bidDetails[counter].count_bid}
                                                    {if $bidDetails[counter].bid_popup}
                                                    <ul class="kl-pop__list" role="tooltip">
                                                    {section name=pop_counter loop=$bidDetails[counter].bid_popup}
                                                        <li><span>{$bidDetails[counter].bid_popup[pop_counter].user_name}</span> ${$bidDetails[counter].bid_popup[pop_counter].bid_amount}</li>
                                                    {/section}
                                                    </ul>
                                                    {/if}
                                                </dd></div>
                                                {if $bidDetails[counter].auction_actual_end_datetime}<div><dt>Ends</dt><dd>{$bidDetails[counter].auction_actual_end_datetime|date_format:"%b %e, %I:%M %p"} ET</dd></div>{/if}
                                            </dl>
                                            {if $bidDetails[counter].poster_desc}<div class="kl-item__desc">{$bidDetails[counter].poster_desc}</div>{/if}
                                            {if $smarty.capture.klRows|strip}
                                            <table class="kl-bids kl-bids--hist">
                                                <caption>Your bids</caption>
                                                <thead><tr><th scope="col">Status</th><th scope="col">Date</th><th scope="col">Time</th><th scope="col" class="kl-num">My proxy bid</th></tr></thead>
                                                <tbody>{$smarty.capture.klRows}</tbody>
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
                                    <h3 class="kl-empty__title">{if $klMode == 'winning'}You're not winning any items right now{elseif $klMode == 'losing'}You haven't been outbid on any items{else}No active bids{/if}</h3>
                                    <p class="kl-empty__text">{if $klMode == 'winning' || $klMode == 'losing'}This list only includes items in auctions that are live now.{else}Items you bid on will appear here while their auction is live.{/if}</p>
                                    <div class="kl-empty__actions">
                                        {if $klMode == 'winning' || $klMode == 'losing'}<a class="kl-btn kl-btn--ghost" href="{$actualPath}/my_bid">See all my bids</a>{/if}
                                        <a class="kl-btn kl-btn--primary" href="{$actualPath}/buy?list=weekly">Browse live auctions</a>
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