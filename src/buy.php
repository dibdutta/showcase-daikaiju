<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);
ob_start();

define ("INCLUDE_PATH", "./");
require_once INCLUDE_PATH."lib/inc.php";
//chkLoginNow();
if(isset($_REQUEST['view_mode']) && $_REQUEST['view_mode'] =='listing') {
	displayList();
}else if(isset($_REQUEST['view_mode']) && $_REQUEST['view_mode'] =='gallery'){
	displayGallery();
}else if(isset($_REQUEST['mode']) && $_REQUEST['mode'] =='select_watchlist'){
	select_watchlist();
}else if(isset($_REQUEST['mode']) && $_REQUEST['mode'] =='poster_details'){
	poster_details();
}else if(isset($_REQUEST['mode']) && $_REQUEST['mode'] =='search'){
	displaySearch();
}else if(isset($_REQUEST['mode']) && $_REQUEST['mode'] =='key_search'){
	if($_REQUEST['keyword'] == '' ||  $_REQUEST['keyword'] == 'Search For Items..' ){
		$_SESSION['Err'] = "Please enter a keyword!";
		header("location: buy.php");
		exit;
	}else{
		displayKeySearch();
	}
}else if(isset($_REQUEST['mode']) && $_REQUEST['mode'] =='key_search_global'){
	if($_REQUEST['keyword'] == '' ||  $_REQUEST['keyword'] == 'Search For Items..' ){
		$_SESSION['Err'] = "Please enter a keyword!";
		header("location: buy.php");
		exit;
	}else{
		displayKeySearchGlobal();
	}
}else if(isset($_REQUEST['mode']) && $_REQUEST['mode'] =='key_search_upcoming'){
	if($_REQUEST['keyword'] == ''){
		$_SESSION['Err'] = "Please enter a keyword!";
		header("location: buy.php?list=upcoming");
		exit;
	}else{
		displayKeySearch_upcoming();
	}
}else if(isset($_REQUEST['mode']) && $_REQUEST['mode'] =='refinesrc'){
	displayRefineSearch();
}else if(isset($_REQUEST['mode']) && $_REQUEST['mode'] =='refinesrcStills'){
	displayRefineSearchStills();
}else if(isset($_REQUEST['mode']) && $_REQUEST['mode'] =='dorefinesrc'){
    $hasFilter = ($_REQUEST['keyword'] ?? '') != ''
        || ($_REQUEST['shop_cat_id'] ?? '') != ''
        || ($_REQUEST['subcategory_id'] ?? '') != ''
        || ($_REQUEST['poster_type'] ?? '') != ''
        || ($_REQUEST['list'] ?? '') != '';
    if(!$hasFilter){
        $_SESSION['Err'] = "Please enter atleast one search criteria!!";
        header("location: buy.php?mode=refinesrc");
        exit;
    }else{
        displayDoRefineSearch();
    }
}else if(isset($_REQUEST['mode']) && $_REQUEST['mode'] =='dorefinesrcStills'){
    if($_REQUEST['keyword'] == '' && $_REQUEST['poster_size_id'] == '' && $_REQUEST['genre_id'] == '' && $_REQUEST['decade_id'] == '' && $_REQUEST['country_id'] == '' ){
		$_SESSION['Err'] = "Please enter atleast one search criteria!!";
		header("location: buy.php?mode=refinesrcStills");
		exit;
	}else{
		displayDoRefineSearchStills();
	}
 }else if(isset($_REQUEST['mode']) && $_REQUEST['mode']=='key_search_stills'){
 		key_search_stills();
 }else if(isset($_REQUEST['mode']) && $_REQUEST['mode']=='react'){
 		return_react_json();
 } else{
	displayList();
}

ob_end_flush();

function displayList()
{
	require_once INCLUDE_PATH."lib/common.php";
    if(isset($_SESSION['sessUserID'])){
        $smarty->assign('user_id', $_SESSION['sessUserID']);
    }else{
        $smarty->assign('user_id', 0);
        
    }
    if(isset($_SESSION['sessAuctionView'])){

    }else{
        $_SESSION['sessAuctionView']='';
    }
    if(isset($_REQUEST['list'])){
        $list = $_REQUEST['list'];
    }else{
        $list ='';
    }
	if(isset($_REQUEST['auction_week_id'])){
        $auction_week_id = $_REQUEST['auction_week_id'];
    }else{
        $auction_week_id ='';
    }
	
    if(isset($_REQUEST['view_mode']) && $_REQUEST['view_mode'] != "" && $_REQUEST['view_mode'] != $_SESSION['sessAuctionView']){
        $_SESSION['sessAuctionView'] = $_REQUEST['view_mode'];
    }
	
	##########################    Overlapping New Add  ##########################
		$auctionWeekObj = new AuctionWeek();
		$objAuction = new Auction();
	    $auctionWeeks = $auctionWeekObj->countLiveAuctionWeekRunning();
		if($auctionWeeks >= 1){
			$smarty->assign('live_count', $auctionWeeks);
			$auctionWeeksData = $auctionWeekObj->fetchLiveAuctionNames();
			$smarty->assign('auctionWeeksData', $auctionWeeksData);
		}
		if($auctionWeeks == 1 || $auctionWeeks == 0){
			$upcomingTotal = $objAuction->countAuctionsForUpcomingNow();
			$smarty->assign('upcomingTotal', $upcomingTotal);
			$latestEndedAuction = $auctionWeekObj->latestEndedAuctions();
			$smarty->assign('latestEndedAuction', $latestEndedAuction[0]["auction_week_title"]);
		}
		$extended = $objAuction->getExtendedAuction();
		$smarty->assign('extendedAuction', $extended);
	##########################    Overlapping New Add  ##########################
	
	
	
	
	if($list == 'upcoming'){
		$total = $objAuction->countAuctionsByStatus('', 'upcoming',$_REQUEST['auction_week']);
		$auctionItems = $objAuction->fetchAuctionsByStatus('', 'upcoming','',$_REQUEST['auction_week']);
		//$posterObj = new Poster();
		//$posterObj->fetchPosterCategories($auctionItems);
		$totalLiveWeekly = $objAuction->countLiveWeeklyAuctions();
		$auctionWeekObj = new AuctionWeek();
	    $aucetionWeeks = $auctionWeekObj->fetchUpcomingWeeksWithItem();
        $smarty->assign('UpcomingAuctionWeeks', $aucetionWeeks);
	}else{
	  if(!isset($_REQUEST['track_is_expired'])){
		$total = $objAuction->countLiveAuctions($list,$auction_week_id);
		
		if($list=='weekly' || $list=='extended'){
			$totalLiveWeekly = $total;
		}else{
			$totalLiveWeekly = $objAuction->countLiveWeeklyAuctions();
		}
		######  Should have these chnaged due to auction deleted ########
		if($list=='weekly' && $total==0 && $auctionWeeks==0){
			$total = $objAuction->countExpiredAuctions($list);
			if($total == 0 && $upcomingTotal > 0){
				header("location: buy?list=upcoming");
				exit;
			}
			$auctionItems = $objAuction->fetchExperiedAuctions($list,'',$_SESSION['sessAuctionView']);
			$smarty->assign('is_expired', '1');
		}elseif($list=='stills' && $total==0){
		
			$totalUpcoming = $objAuction->countUpcomingStillsAuctionsByStatus();
			if($totalUpcoming>=1){
				$total = $totalUpcoming;
				$auctionItems = $objAuction->fetchStillsLiveAuctions($_SESSION['sessAuctionView']);
			}else{
				$total = $objAuction->countExpiredAuctions($list);
				$auctionItems = $objAuction->fetchExperiedAuctions($list,'',$_SESSION['sessAuctionView']);			
				$smarty->assign('is_expired_stills', '1');
			}
		}else{
			$auctionItems = $objAuction->fetchLiveAuctions($list,'',$_SESSION['sessAuctionView'],$auction_week_id);
			$smarty->assign('is_expired', '0');
		}
		
	 }elseif(isset($_REQUEST['track_is_expired']) && $_REQUEST['track_is_expired']=='1'){
	 	$totalLiveNow = $objAuction->countLiveAuctions($list,$auction_week_id);
		if($list=='weekly'){
			$totalLiveWeekly = $totalLiveNow;
		}else{
			$totalLiveWeekly = $objAuction->countLiveWeeklyAuctions();
		}
		
	 	$total = $objAuction->countExpiredAuctions('weekly',$_REQUEST['track_is_expired']);
		$auctionItems = $objAuction->fetchExperiedAuctions('weekly','',$_SESSION['sessAuctionView'],$_REQUEST['track_is_expired']);
		$smarty->assign('is_expired', '1');
	 }
	}
	$smarty->assign('totalLiveWeekly', $totalLiveWeekly);
	$smarty->assign('total', $total);
	$smarty->assign('list',$list);

	// Per-page SEO meta for listing pages
	$_listTitles = [
		'weekly'   => SITE_TITLE.': Our Event Auctions',
		'extended' => SITE_TITLE.': Extended Auction',
		'fixed'    => SITE_TITLE.': Browse Kaiju Memorabilia',
		'stills'   => 'Movie Stills & Photography | ' . SITE_TITLE,
		'monthly'  => 'Monthly Auction — Original Movie Posters | ' . SITE_TITLE,
		'upcoming' => SITE_TITLE.': Upcoming Auctions' ,
	];
	$_listDescriptions = [
		'weekly'   => 'Bid on rare original movie posters in our weekly live auction. Godzilla, kaiju, and classic film memorabilia closing soon.',
		'fixed'    => 'Browse original movie posters and collectibles available for immediate purchase. Godzilla, kaiju, and vintage film art.',
		'stills'   => 'Shop authentic movie stills and photography from classic films. Rare original prints and lobby cards.',
		'monthly'  => 'Join our monthly auction featuring curated original movie posters and rare film collectibles.',
		'upcoming' => 'Preview upcoming original movie poster auctions. Register now to bid on Godzilla, kaiju, and vintage film art.',
	];
	$_listCanonical = [
		'weekly'   => PAGE_LINK . '/buy?list=weekly',
		'extended' => PAGE_LINK . '/buy?list=weekly',
		'fixed'    => PAGE_LINK . '/buy?list=fixed',
		'stills'   => PAGE_LINK . '/buy?list=stills',
		'monthly'  => PAGE_LINK . '/buy?list=monthly',
		'upcoming' => PAGE_LINK . '/buy?list=upcoming',
	];
	$smarty->assign('pageTitle',           $_listTitles[$list]       ?? ('Buy Original Movie Posters | ' . SITE_TITLE));
	$smarty->assign('pageMetaDescription', $_listDescriptions[$list] ?? $GLOBALS['metaDescription']);
	$smarty->assign('canonicalUrl',        $_listCanonical[$list]    ?? (PAGE_LINK . '/buy'));

	if(!empty($auctionItems)) for($i=0;$i<count($auctionItems);$i++){
        /*if($list!='weekly'){*/
            if ($auctionItems[$i]['is_cloud']!='1'){
                if($_SESSION['sessAuctionView']=='list'){
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
                    $auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }else{
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }
            }else{
                if($_SESSION['sessAuctionView']=='list'){
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
                    $auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }else{
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }
            }
        /*}else{
            if($_SESSION['sessAuctionView']=='list'){
                $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
                $auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
            }else{
                $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
            }
        }*/
		if($auctionItems[$i]['fk_auction_type_id'] != 1){
			/*$endDateTime = splitDateTime($auctionItems[$i]['auction_actual_end_datetime']);
			$auctionItems[$i]['auction_countdown'] = '<span id="cd_'.$auctionItems[$i]['auction_id'].'"><script language="javascript">$("#cd_'.$auctionItems[$i]['auction_id'].'").countdown({until: new Date('.$endDateTime['year'].', '.($endDateTime['month'] - 1).', '.$endDateTime['date'].', '.$endDateTime['hour'].', '.$endDateTime['minute'].', '.$endDateTime['second'].'), serverSync: function(){return new Date(\''.date("M j, Y H:i:s O").'\')}});</script></span>';*/
		if(isset($auctionItems[$i]['seconds_left']) && $auctionItems[$i]['seconds_left']!=''){
			$myObj = new stdClass();
			if($list != 'upcoming'){
				$myObj->$auctionItems[$i]['fk_auction_week_id'] =$auctionItems[$i]['auction_week_end_date'] ;
			}			
			$myJSON = json_encode($myObj);
			$smarty->assign('auction_week_end_time',$myJSON);
			$auctionItems[$i]['auction_countdown'] = '<span id="cd_'.$auctionItems[$i]['auction_id'].'"><script language="javascript">$("#cd_'.$auctionItems[$i]['auction_id'].'").countdown({until: dateAdd(\'s\', '.$auctionItems[$i]['seconds_left'].', new Date())});</script></span>';
			}
		}
	}
	if(!isset($_REQUEST['offset'])){
		$offset=0;
	}else{
		$offset=$_REQUEST['offset'];
	}
	if(!isset($_REQUEST['toshow'])){
		$toshow=0;
	}else{
		$toshow=$_REQUEST['toshow'];
	}
	$smarty->assign('offset', $offset);
	$smarty->assign('toshow', $toshow);
	
	foreach ($auctionItems as $i => $item) {
		$auctionItems[$i]['poster_url'] = posterUrl($item['auction_id'], $item['poster_title']);
	}
	$smarty->assign('auctionItems', $auctionItems);
	//var_dump($auctionItems);
	$smarty->assign('json_arr', json_encode($auctionItems));

	$smarty->assign('displayCounterTXT', displayCounter($total, $GLOBALS['offset'], $GLOBALS['toshow'], "headertext", $message="", $start=44, $end=132, $step=44, $use=1));
	$smarty->assign('pageCounterTXT', pageCounter($total, $GLOBALS['offset'], $GLOBALS['toshow'], "headertext", $groupby=10, $showcounter=1, $linkStyle='view_link', $redText='headertext'));
	$Newlink = DOMAIN_PATH.$_SERVER['PHP_SELF'].generateLink($GLOBALS["offset"], $GLOBALS["toshow"], 'shuffle', 'ASC');
	$smarty->assign('displaySortByTXT', displaySortBy("headertext"));
	$smarty->assign('Newlink', $Newlink);
	

    if($_SESSION['sessAuctionView'] == 'list'){
        if($list == 'upcoming'  || (isset($totalUpcoming) && $totalUpcoming>=1)){
            $smarty->display("upcoming_buy_list.tpl");
        }else{
            $smarty->display("buy_list.tpl");
        }

    }else{
        if($list == 'upcoming' || (isset($totalUpcoming) && $totalUpcoming>=1)){
            $smarty->display("upcoming_buy_grid.tpl");
        }else{
            $smarty->display("buy_grid.tpl");
        }

    }
}

function displaySearch()
{
	require_once INCLUDE_PATH."lib/common.php";
	if(isset($_SESSION['sessUserID'])){
		$smarty->assign('user_id', $_SESSION['sessUserID']);
	}else{
		$smarty->assign('user_id', 0);	
	}
	if(isset($_REQUEST['auction_week_id'])){
        $auction_week_id = $_REQUEST['auction_week_id'];
    }else{
        $auction_week_id ='';
    }
	$list = $_REQUEST['list'];
    if(isset($_REQUEST['view_mode']) && $_REQUEST['view_mode'] != "" && $_REQUEST['view_mode'] != $_SESSION['sessAuctionView']){
        $_SESSION['sessAuctionView'] = $_REQUEST['view_mode'];
    }
	##########################    Overlapping New Add  ##########################
		$auctionWeekObj = new AuctionWeek();
		$objAuction = new Auction();
	    $auctionWeeks = $auctionWeekObj->countLiveAuctionWeekRunning();
		if($auctionWeeks >= 1){
			$smarty->assign('live_count', $auctionWeeks);
			$auctionWeeksData = $auctionWeekObj->fetchLiveAuctionNames();
			//echo "<pre>".print_r($auctionWeeksData)."</pre>";
			$smarty->assign('auctionWeeksData', $auctionWeeksData);
		}
		if($auctionWeeks == 1 || $auctionWeeks == 0){
			$upcomingTotal = $objAuction->countAuctionsForUpcomingNow();
			$smarty->assign('upcomingTotal', $upcomingTotal);
			$latestEndedAuction = $auctionWeekObj->latestEndedAuctions();
			$smarty->assign('latestEndedAuction', $latestEndedAuction[0]["auction_week_title"]);
		}
		$extended = $objAuction->getExtendedAuction();
		$smarty->assign('extendedAuction', $extended);
	##########################    Overlapping New Add  ##########################
	
	
	 
	if($_REQUEST['is_expired']==''){
	  $_REQUEST['is_expired']=0;
	}
	if ($_REQUEST['is_expired']=='1'){
	    $poster_ids = $objAuction->searchExpiredPosterIds($list);		
	}else{
		$poster_ids = $objAuction->searchPosterIds($list,$auction_week_id);
		
	}
	
	$total = $objAuction->countSearchLiveAuctions($poster_ids);
	
	$totalLiveWeekly = $objAuction->countLiveWeeklyAuctions();
	
    if($list!='upcoming'){
	 if ($_REQUEST['is_expired']=='1'){
		$auctionItems = $objAuction->fetchSearchExpiredAuctions($poster_ids,$_SESSION['sessAuctionView']);      
	  }else{
		$auctionItems = $objAuction->fetchSearchLiveAuctions($poster_ids,$_SESSION['sessAuctionView'],$_REQUEST['list']);
	  }
    }else{
        $auctionItems = $objAuction->fetchSearchLiveAuctions_upcoming($poster_ids);
		$auctionWeekObj = new AuctionWeek();
	    $aucetionWeeks = $auctionWeekObj->fetchUpcomingWeeksWithItem();
        $smarty->assign('UpcomingAuctionWeeks', $aucetionWeeks);
    }
	// The fetch* calls above can return false on a query failure — normalize so
	// count($auctionItems) below never hits a non-array (PHP 8 fatals on that).
	$auctionItems = is_array($auctionItems) ? $auctionItems : array();
	if($_REQUEST['country_id']!=''){
			$objCategory = new Category();
			$cat_value = $objCategory->selectCategoryName($_REQUEST['country_id']);
			$smarty->assign('cat_value', $cat_value);
	  }elseif($_REQUEST['decade_id']!=''){
			$objCategory = new Category();
			$cat_value = $objCategory->selectCategoryName($_REQUEST['decade_id']);
			$smarty->assign('cat_value', $cat_value);
	  }elseif(($_REQUEST['shop_cat_id'] ?? '')!=''){
			$shopCatObj = new ShopCategory();
			$shopCatRows = $shopCatObj->fetchAll();
			$cat_value = '';
			foreach($shopCatRows as $sc){
				if($sc['shop_cat_id'] == $_REQUEST['shop_cat_id']){ $cat_value = $sc['shop_cat_name']; break; }
			}
			if(($_REQUEST['subcategory_id'] ?? '')!=''){
				$subcatObj = new Subcategory();
				$subcats = $subcatObj->fetchAllWithParent($_REQUEST['shop_cat_id']);
				foreach($subcats as $s){
					if($s['subcat_id'] == $_REQUEST['subcategory_id']){ $cat_value .= ' > '.$s['subcat_value']; break; }
				}
			}
			$smarty->assign('cat_value', $cat_value);
	  }
	//$posterObj = new Poster();
	//$posterObj->fetchPosterCategories($auctionItems);
	//$posterObj->fetchPosterImages($auctionItems);
	
	//$watchObj = new Watch();
	//$watchObj->checkWatchlist($auctionItems);
	$smarty->assign('totalLiveWeekly', $totalLiveWeekly);
	$smarty->assign('total', $total);
	$smarty->assign('is_expired', $_REQUEST['is_expired']);
	
	for($i=0;$i<count($auctionItems);$i++){           
		if(isset($_SESSION['sessAuctionView']) && $_SESSION['sessAuctionView']=='list'){
			$auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
			$auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];                    
		}else{
			$auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
		}           
        
		// Only emit a countdown when there is a real number of seconds to count down from;
		// a NULL/empty seconds_left renders as "NaN NaN NaN" in jquery.countdown.
		if($auctionItems[$i]['fk_auction_type_id'] != 1 && is_numeric($auctionItems[$i]['seconds_left'])){
			$auctionItems[$i]['auction_countdown'] = '<span id="cd_'.$auctionItems[$i]['auction_id'].'"><script language="javascript">$("#cd_'.$auctionItems[$i]['auction_id'].'").countdown({until: dateAdd(\'s\', '.$auctionItems[$i]['seconds_left'].', new Date())});</script></span>';
		}
	}

	foreach ($auctionItems as $i => $item) {
		$auctionItems[$i]['poster_url'] = posterUrl($item['auction_id'], $item['poster_title']);
	}

	$smarty->assign('auctionItems', $auctionItems);
	$smarty->assign('json_arr', json_encode($auctionItems));

	$smarty->assign('displayCounterTXT', displayCounter($total, $GLOBALS['offset'], $GLOBALS['toshow'], "headertext", $message="", $start=33, $end=99, $step=33, $use=1));
	$smarty->assign('pageCounterTXT', pageCounter($total, $GLOBALS['offset'], $GLOBALS['toshow'], "headertext", $groupby=10, $showcounter=1, $linkStyle='view_link', $redText='headertext'));
	$smarty->assign('displaySortByTXT', displaySortBy("headertext"));
	

    if($_SESSION['sessAuctionView'] == 'list'){
        if($list == 'upcoming'){
            $smarty->display("upcoming_buy_list.tpl");
        }else{
            $smarty->display("buy_list.tpl");
        }

    }else{
        if($list == 'upcoming'){
            $smarty->display("upcoming_buy_grid.tpl");
        }else{
            $smarty->display("buy_grid.tpl");
        }

    }
}



function displayKeySearch()
{

	require_once INCLUDE_PATH."lib/common.php";
    $valueNew='';
	if(isset($_SESSION['sessUserID'])){
		$smarty->assign('user_id', $_SESSION['sessUserID']);
	}else{
		$smarty->assign('user_id', 0);	
	}
    if(isset($_REQUEST['search_type'])){

    }else{
        $_REQUEST['search_type']='';
    }
	if(isset($_REQUEST['auction_week_id'])){
        $auction_week_id = $_REQUEST['auction_week_id'];
    }else{
        $auction_week_id ='';
    }
	$list = $_REQUEST['list'];
	$smarty->assign('cat_value', $_REQUEST['keyword']);
    if(isset($_REQUEST['view_mode']) && $_REQUEST['view_mode'] != "" && $_REQUEST['view_mode'] != $_SESSION['sessAuctionView']){
        $_SESSION['sessAuctionView'] = $_REQUEST['view_mode'];
    }
	$objAuction = new Auction();
	##########################    Overlapping New Add  ##########################
		$auctionWeekObj = new AuctionWeek();
		$objAuction = new Auction();
	    $auctionWeeks = $auctionWeekObj->countLiveAuctionWeekRunning();
		if($auctionWeeks >= 1){
			$smarty->assign('live_count', $auctionWeeks);
			$auctionWeeksData = $auctionWeekObj->fetchLiveAuctionNames();
			//echo "<pre>".print_r($auctionWeeksData)."</pre>";
			$smarty->assign('auctionWeeksData', $auctionWeeksData);
		}
		if($auctionWeeks == 1 || $auctionWeeks == 0){
			$upcomingTotal = $objAuction->countAuctionsForUpcomingNow();
			$smarty->assign('upcomingTotal', $upcomingTotal);
			$latestEndedAuction = $auctionWeekObj->latestEndedAuctions();
			$smarty->assign('latestEndedAuction', $latestEndedAuction[0]["auction_week_title"]);
		}
		$extended = $objAuction->getExtendedAuction();
		$smarty->assign('extendedAuction', $extended);
	##########################    Overlapping New Add  ##########################
	
	
	
	 
    if($_REQUEST['is_expired']=='1'){
	    $total_row[] = $objAuction->countKeySearchExpiredAuctions(trim($_REQUEST['keyword']),$list,$_REQUEST['search_type']);		
	}elseif($_REQUEST['is_expired_stills']=='1'){
		if($_REQUEST['search_type']=='stills'){
				$search_type='title';
			}
			if($_REQUEST['search_type']=='stills_desc'){
				$search_type='title_desc';
			}
	    $total_row[] = $objAuction->countKeySearchExpiredAuctions(trim($_REQUEST['keyword']),$list,$search_type);		
	}else{
	   if($list=='stills' || $_REQUEST['search_type']=='stills' || $_REQUEST['search_type']=='stills_desc'){
			$totalUpcoming = $objAuction->countUpcomingStillsAuctionsByStatus();
			$totalLiveStiils = $objAuction->countLiveStillsAuctionsByStatus();
				if($totalUpcoming>=1 && $totalLiveStiils<1){
				header("location: ".PHP_SELF."?list=stills&mode=key_search_upcoming&keyword=".$_REQUEST['keyword']."&search_type=".$_REQUEST['search_type']);
				exit;
			}else{
				//header("location: ".PHP_SELF."?list=stills&mode=key_search_stills&keyword=".$_REQUEST['keyword']."&search_type=".$_REQUEST['search_type']);
				//exit;
				$total_row[] = $objAuction->countKeySearchLiveAuctions(trim($_REQUEST['keyword']),$list,$_REQUEST['search_type'],$auction_week_id);
			}
		}else{
			$total_row[] = $objAuction->countKeySearchLiveAuctions(trim($_REQUEST['keyword']),$list,$_REQUEST['search_type'],$auction_week_id);
		 }
	}
	
	$totalLiveWeekly = $objAuction->countLiveWeeklyAuctions();
	
    if(!empty($total_row[0])){
    $total = count($total_row[0]);
    if(!empty($total_row[0])){
        foreach($total_row as $key=>$val){
            foreach($val as $key=>$value){
                $valueNew .= $value.',';
            }
        }
    }

    $arrayList=substr($valueNew,0,(strLen($valueNew)-1));
    if($_REQUEST['is_expired']=='1'){
		$auctionItems = $objAuction->fetchKeySearchExpiredAuctions(trim($_REQUEST['keyword']),$list,$_REQUEST['search_type'],$arrayList,$_SESSION['sessAuctionView']);
		$smarty->assign('is_expired', 1);
		
	}elseif($_REQUEST['is_expired_stills']=='1'){
		$auctionItems = $objAuction->fetchKeySearchExpiredAuctions(trim($_REQUEST['keyword']),$list,$_REQUEST['search_type'],$arrayList,$_SESSION['sessAuctionView']);
		$smarty->assign('is_expired', $_REQUEST['is_expired']);
		$smarty->assign('is_expired_stills', $_REQUEST['is_expired_stills']);
	}else{
		$auctionItems = $objAuction->fetchKeySearchLiveAuctions(trim($_REQUEST['keyword']),$list,$_REQUEST['search_type'],$arrayList,$_SESSION['sessAuctionView'],$auction_week_id);
		$smarty->assign('is_expired', 0);
	}
	

    //$posterObj = new Poster();
	//$posterObj->fetchPosterCategories($auctionItems);
	//$posterObj->fetchPosterImages($auctionItems);
	
	//$watchObj = new Watch();
	//$watchObj->checkWatchlist($auctionItems);
	$smarty->assign('total', $total);
	
	if(!empty($auctionItems)) for($i=0;$i<count($auctionItems);$i++){
        /*if($list!='weekly'){*/
            if ($auctionItems[$i]['is_cloud']=='1'){
                if($_SESSION['sessAuctionView']=='list'){
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
                    $auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }else{
					$auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }
            }else{
                if($_SESSION['sessAuctionView']=='list'){
					$auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
                    $auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }else{
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }
            }
       /* }else{
            if($_SESSION['sessAuctionView']=='list'){
                $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
                $auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
            }else{
                $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
            }
        }*/
		if($auctionItems[$i]['fk_auction_type_id'] != 1){	
			/*$endDateTime = splitDateTime($auctionItems[$i]['auction_actual_end_datetime']);
			$auctionItems[$i]['auction_countdown'] = '<span id="cd_'.$auctionItems[$i]['auction_id'].'"><script language="javascript">$("#cd_'.$auctionItems[$i]['auction_id'].'").countdown({until: new Date('.$endDateTime['year'].', '.($endDateTime['month'] - 1).', '.$endDateTime['date'].', '.$endDateTime['hour'].', '.$endDateTime['minute'].', '.$endDateTime['second'].'), serverSync: function(){return new Date(\''.date("M j, Y H:i:s O").'\')}});</script></span>';*/
			
			$auctionItems[$i]['auction_countdown'] = '<span id="cd_'.$auctionItems[$i]['auction_id'].'"><script language="javascript">$("#cd_'.$auctionItems[$i]['auction_id'].'").countdown({until: dateAdd(\'s\', '.$auctionItems[$i]['seconds_left'].', new Date())});</script></span>';
		}
	}
	
	
		
	
	if(!empty($auctionItems)) foreach ($auctionItems as $i => $item) {
		$auctionItems[$i]['poster_url'] = posterUrl($item['auction_id'], $item['poster_title']);
	}
	$smarty->assign('auctionItems', $auctionItems);
	$smarty->assign('json_arr', json_encode($auctionItems));

	$smarty->assign('displayCounterTXT', displayCounter($total, $GLOBALS['offset'], $GLOBALS['toshow'], "headertext", $message="", $start=33, $end=99, $step=33, $use=1));
	$smarty->assign('pageCounterTXT', pageCounter($total, $GLOBALS['offset'], $GLOBALS['toshow'], "headertext", $groupby=10, $showcounter=1, $linkStyle='view_link', $redText='headertext'));
	$smarty->assign('displaySortByTXT', displaySortBy("headertext"));
    }else{
        $smarty->assign('total', 0);
    }
	$smarty->assign('totalLiveWeekly', $totalLiveWeekly);
	if($_SESSION['sessAuctionView'] == 'list'){
        $smarty->display("buy_list.tpl");
	}else{
        $smarty->display("buy_grid.tpl");
	}
}

function displayKeySearchGlobal()
{
	require_once INCLUDE_PATH."lib/common.php";
    $valueNew='';
	$valueAuction='';
	$total=0;
	if(isset($_SESSION['sessUserID'])){
		$smarty->assign('user_id', $_SESSION['sessUserID']);
	}else{
		$smarty->assign('user_id', 0);	
	}
    if(isset($_REQUEST['search_type'])){

    }else{
        $_REQUEST['search_type']='';
    }
	if(isset($_REQUEST['auction_week_id'])){
        $auction_week_id = $_REQUEST['auction_week_id'];
    }else{
        $auction_week_id ='';
    }
	$list = $_REQUEST['list'];
	$smarty->assign('cat_value', $_REQUEST['keyword']);
    if(isset($_REQUEST['view_mode']) && $_REQUEST['view_mode'] != "" && $_REQUEST['view_mode'] != $_SESSION['sessAuctionView']){
        $_SESSION['sessAuctionView'] = $_REQUEST['view_mode'];
    }
	$objAuction = new Auction();
	##########################    Overlapping New Add  ##########################
		$auctionWeekObj = new AuctionWeek();
		$objAuction = new Auction();
	    $auctionWeeks = $auctionWeekObj->countLiveAuctionWeekRunning();
		if($auctionWeeks >= 1){
			$smarty->assign('live_count', $auctionWeeks);
			$auctionWeeksData = $auctionWeekObj->fetchLiveAuctionNames();
			//echo "<pre>".print_r($auctionWeeksData)."</pre>";
			$smarty->assign('auctionWeeksData', $auctionWeeksData);
		}
		if($auctionWeeks == 1 || $auctionWeeks == 0){
			$upcomingTotal = $objAuction->countAuctionsForUpcomingNow();
			$smarty->assign('upcomingTotal', $upcomingTotal);
			$latestEndedAuction = $auctionWeekObj->latestEndedAuctions();
			$smarty->assign('latestEndedAuction', $latestEndedAuction[0]["auction_week_title"]);
		}
		$extended = $objAuction->getExtendedAuction();
		$smarty->assign('extendedAuction', $extended);
	##########################    Overlapping New Add  ##########################
	
	
	
	 
    
	$total_row[] = $objAuction->countKeySearchLiveAuctionsGlobal(trim($_REQUEST['keyword']),$list,$_REQUEST['search_type'],$auction_week_id);
			
	$totalLiveWeekly = $objAuction->countLiveWeeklyAuctions();
	
    if(!empty($total_row[0]['others']) || !empty($total_row[0]['auction'])){
		if(!empty($total_row[0]['others'])){
			$total = $total + count($total_row[0]['others']);
			foreach($total_row[0]['others'] as $key=>$val){            
					$valueNew .= $val.',';            
			}
		}
		
		if(!empty($total_row[0]['auction'])){
			$total = $total + count($total_row[0]['auction']);
			foreach($total_row[0]['auction'] as $key=>$val){            
					$valueAuction .= $val.',';            
			}
		}
	
    $arrayList=substr($valueNew,0,(strLen($valueNew)-1));
	
	$arrayListAuction=substr($valueAuction,0,(strLen($valueAuction)-1));
    
	$auctionItemsOthers = $objAuction->fetchKeySearchLiveAuctionsGlobals('fixed',$arrayList,$_SESSION['sessAuctionView']);
	$auctionItemsAuction = $objAuction->fetchKeySearchLiveAuctionsGlobals('weekly',$arrayListAuction,$_SESSION['sessAuctionView']);
	// fetchKeySearchLiveAuctionsGlobals() can return false (query failure) or an empty
	// result — normalize both to an array so count($auctionItems) below never fatals.
	$auctionItemsOthers = is_array($auctionItemsOthers) ? $auctionItemsOthers : array();
	$auctionItemsAuction = is_array($auctionItemsAuction) ? $auctionItemsAuction : array();
	$auctionItems = array_merge($auctionItemsOthers,$auctionItemsAuction);
	$smarty->assign('is_expired', 0);
	

	$smarty->assign('total', $total);
	
	for($i=0;$i<count($auctionItems);$i++){
        /*if($list!='weekly'){*/
            if ($auctionItems[$i]['is_cloud']=='1'){
                if($_SESSION['sessAuctionView']=='list'){
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
                    $auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }else{
					$auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }
            }else{
                if($_SESSION['sessAuctionView']=='list'){
					$auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
                    $auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }else{
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }
            }
       
		if($auctionItems[$i]['fk_auction_type_id'] != 1){	
			/*$endDateTime = splitDateTime($auctionItems[$i]['auction_actual_end_datetime']);
			$auctionItems[$i]['auction_countdown'] = '<span id="cd_'.$auctionItems[$i]['auction_id'].'"><script language="javascript">$("#cd_'.$auctionItems[$i]['auction_id'].'").countdown({until: new Date('.$endDateTime['year'].', '.($endDateTime['month'] - 1).', '.$endDateTime['date'].', '.$endDateTime['hour'].', '.$endDateTime['minute'].', '.$endDateTime['second'].'), serverSync: function(){return new Date(\''.date("M j, Y H:i:s O").'\')}});</script></span>';*/
			
			$auctionItems[$i]['auction_countdown'] = '<span id="cd_'.$auctionItems[$i]['auction_id'].'"><script language="javascript">$("#cd_'.$auctionItems[$i]['auction_id'].'").countdown({until: dateAdd(\'s\', '.$auctionItems[$i]['seconds_left'].', new Date())});</script></span>';
		}
	}
	
	
		
	
	foreach ($auctionItems as $i => $item) {
		$auctionItems[$i]['poster_url'] = posterUrl($item['auction_id'], $item['poster_title']);
	}
	$smarty->assign('auctionItems', $auctionItems);
	$smarty->assign('json_arr', json_encode($auctionItems));

	$smarty->assign('displayCounterTXT', displayCounter($total, $GLOBALS['offset'], $GLOBALS['toshow'], "headertext", $message="", $start=33, $end=99, $step=33, $use=1));
	$smarty->assign('pageCounterTXT', pageCounter($total, $GLOBALS['offset'], $GLOBALS['toshow'], "headertext", $groupby=10, $showcounter=1, $linkStyle='view_link', $redText='headertext'));
	$smarty->assign('displaySortByTXT', displaySortBy("headertext"));
    }else{
        $smarty->assign('total', 0);
    }
	$smarty->assign('totalLiveWeekly', $totalLiveWeekly);
	if($_SESSION['sessAuctionView'] == 'list'){
        $smarty->display("buy_list.tpl");
	}else{
        $smarty->display("buy_grid.tpl");
	}
}


function displayKeySearch_upcoming(){
	require_once INCLUDE_PATH."lib/common.php";
	if(isset($_SESSION['sessUserID'])){
		$smarty->assign('user_id', $_SESSION['sessUserID']);
	}else{
		$smarty->assign('user_id', 0);	
	}
	$list = $_REQUEST['list'];
	if(isset($_REQUEST['view_mode']) && $_REQUEST['view_mode'] != "" && $_REQUEST['view_mode'] != $_SESSION['sessAuctionView']){
        $_SESSION['sessAuctionView'] = $_REQUEST['view_mode'];
    }
	if($_REQUEST['list']=='stills'){
		if($_REQUEST['search_type']=='stills'){
			 $search_type='title';
		}
		if($_REQUEST['search_type']=='stills_desc'){
			$search_type='title_desc';
		}
	}else{
			$search_type=$_REQUEST['search_type'];
	}
	##########################    Overlapping New Add  ##########################
	$auctionWeekObj = new AuctionWeek();
	$objAuction = new Auction();
	$auctionWeeks = $auctionWeekObj->countLiveAuctionWeekRunning();
	if($auctionWeeks >= 1){
		$smarty->assign('live_count', $auctionWeeks);
		$auctionWeeksData = $auctionWeekObj->fetchLiveAuctionNames();
		//echo "<pre>".print_r($auctionWeeksData)."</pre>";
		$smarty->assign('auctionWeeksData', $auctionWeeksData);
	}
	if($auctionWeeks == 1 || $auctionWeeks == 0){
		$upcomingTotal = $objAuction->countAuctionsForUpcomingNow();
		$smarty->assign('upcomingTotal', $upcomingTotal);
		$latestEndedAuction = $auctionWeekObj->latestEndedAuctions();
		$smarty->assign('latestEndedAuction', $latestEndedAuction[0]["auction_week_title"]);
	}
	$extended = $objAuction->getExtendedAuction();
	$smarty->assign('extendedAuction', $extended);
	##########################    Overlapping New Add  ##########################
	
	
	
	 
	$total_row[] = $objAuction->countAuctionsByStatus_upcoming(trim($_REQUEST['keyword']),$search_type,$_REQUEST['auction_week'],$_REQUEST['list']);
	if(!empty($total_row[0])){
	$total = count($total_row[0]);
    if(!empty($total_row[0])){
        foreach($total_row as $key=>$val){
            foreach($val as $key=>$value){
                $valueNew .= $value.',';
            }
        }
    }

    $arrayList=substr($valueNew,0,(strLen($valueNew)-1));
	
	$auctionItems = $objAuction->fetchAuctionsByStatus_upcoming(trim($_REQUEST['keyword']),'',$arrayList,$search_type);
	}else{
	  $smarty->assign('total', 0);
	}
	//$posterObj = new Poster();
	//$posterObj->fetchPosterCategories($auctionItems);
	//$posterObj->fetchPosterImages($auctionItems);
	
	//$watchObj = new Watch();
	//$watchObj->checkWatchlist($auctionItems);
	$smarty->assign('total', $total);
	
	$auctionWeekObj = new AuctionWeek();
	$aucetionWeeks = $auctionWeekObj->fetchUpcomingWeeksWithItem();
    $smarty->assign('UpcomingAuctionWeeks', $aucetionWeeks);
	
	for($i=0;$i<count($auctionItems);$i++){
        /*if($list!='weekly'){*/
            if (file_exists("poster_photo/".$auctionItems[$i]['poster_thumb'])){
                if($_SESSION['sessAuctionView']=='list'){
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
                    $auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }else{
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }
            }else{
                if($_SESSION['sessAuctionView']=='list'){
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
                    $auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }else{
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }
            }
        /*}else{
            if($_SESSION['sessAuctionView']=='list'){
                $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
                $auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
            }else{
                $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
            }
        }*/
		if($auctionItems[$i]['fk_auction_type_id'] != 1){	
			/*$endDateTime = splitDateTime($auctionItems[$i]['auction_actual_end_datetime']);
			$auctionItems[$i]['auction_countdown'] = '<span id="cd_'.$auctionItems[$i]['auction_id'].'"><script language="javascript">$("#cd_'.$auctionItems[$i]['auction_id'].'").countdown({until: new Date('.$endDateTime['year'].', '.($endDateTime['month'] - 1).', '.$endDateTime['date'].', '.$endDateTime['hour'].', '.$endDateTime['minute'].', '.$endDateTime['second'].'), serverSync: function(){return new Date(\''.date("M j, Y H:i:s O").'\')}});</script></span>';*/
			
			$auctionItems[$i]['auction_countdown'] = '<span id="cd_'.$auctionItems[$i]['auction_id'].'"><script language="javascript">$("#cd_'.$auctionItems[$i]['auction_id'].'").countdown({until: dateAdd(\'s\', '.$auctionItems[$i]['seconds_left'].', new Date())});</script></span>';
		}
	}
	
	if(!empty($auctionItems)) foreach ($auctionItems as $i => $item) {
		$auctionItems[$i]['poster_url'] = posterUrl($item['auction_id'], $item['poster_title']);
	}
	$smarty->assign('auctionItems', $auctionItems);
	$smarty->assign('json_arr', json_encode($auctionItems));

	$smarty->assign('displayCounterTXT', displayCounter($total, $GLOBALS['offset'], $GLOBALS['toshow'], "headertext", $message="", $start=33, $end=99, $step=33, $use=1));
	$smarty->assign('pageCounterTXT', pageCounter($total, $GLOBALS['offset'], $GLOBALS['toshow'], "headertext", $groupby=10, $showcounter=1, $linkStyle='view_link', $redText='headertext'));
	$smarty->assign('displaySortByTXT', displaySortBy("headertext"));
	
	
    $totalLiveWeekly = $objAuction->countLiveWeeklyAuctions();
	$smarty->assign('totalLiveWeekly', $totalLiveWeekly);
    if($_SESSION['sessAuctionView'] == 'list'){
        $smarty->display("upcoming_buy_list.tpl");
    }else{
        $smarty->display("upcoming_buy_grid.tpl");
    }

}

function displayRefineSearch()
{
	require_once INCLUDE_PATH."lib/common.php";
	if(isset($_SESSION['sessUserID'])){
		$smarty->assign('user_id', $_SESSION['sessUserID']);
	}else{
		$smarty->assign('user_id', 0);	
	}
	$obj = new Category();
	$catRows = $obj->selectDataCategory(TBL_CATEGORY, array('*'));
	$smarty->assign('catRows', $catRows);

	$shopCatObj = new ShopCategory();
	$smarty->assign('shopCatRows', $shopCatObj->fetchAll());

	$subcatObj = new Subcategory();
	$smarty->assign('subcatJson', json_encode($subcatObj->fetchAllGrouped()));

	$smarty->display("refinesrc_criteria.tpl");
}

function displayDoRefineSearch()
{
	require_once INCLUDE_PATH."lib/common.php";
	if(isset($_SESSION['sessUserID'])){
		$smarty->assign('user_id', $_SESSION['sessUserID']);
	}else{
		$smarty->assign('user_id', 0);	
	}
    if(isset($_REQUEST['poster_type']) && $_REQUEST['poster_type'] != ''){
		$_REQUEST['list'] = $_REQUEST['poster_type'];
    }elseif(!isset($_REQUEST['list'])){
        $_REQUEST['list'] = '';
    }
	if(isset($_REQUEST['auction_week_id'])){
        $auction_week_id = $_REQUEST['auction_week_id'];
    }else{
        $auction_week_id ='';
    }
	
    if(isset($_REQUEST['view_mode']) && $_REQUEST['view_mode'] != "" && $_REQUEST['view_mode'] != $_SESSION['sessAuctionView']){
        $_SESSION['sessAuctionView'] = $_REQUEST['view_mode'];
    }	
	##########################    Overlapping New Add  ##########################
	$auctionWeekObj = new AuctionWeek();
	$objAuction = new Auction();
	$auctionWeeks = $auctionWeekObj->countLiveAuctionWeekRunning();
	if($auctionWeeks >= 1){
		$smarty->assign('live_count', $auctionWeeks);
		$auctionWeeksData = $auctionWeekObj->fetchLiveAuctionNames();
		//echo "<pre>".print_r($auctionWeeksData)."</pre>";
		$smarty->assign('auctionWeeksData', $auctionWeeksData);
	}
	if($auctionWeeks == 1 || $auctionWeeks == 0){
		$upcomingTotal = $objAuction->countAuctionsForUpcomingNow();
		$smarty->assign('upcomingTotal', $upcomingTotal);
		$latestEndedAuction = $auctionWeekObj->latestEndedAuctions();
		$smarty->assign('latestEndedAuction', $latestEndedAuction[0]["auction_week_title"]);
	}
	$extended = $objAuction->getExtendedAuction();
	$smarty->assign('extendedAuction', $extended);
	##########################    Overlapping New Add  ##########################
	
	
    $poster_ids = $objAuction->searchPosterIds($_REQUEST['list'],$auction_week_id);

    $total = $objAuction->countSearchLiveAuctions($poster_ids);
    $auctionItems = $objAuction->fetchSearchLiveAuctions($poster_ids,$_SESSION['sessAuctionView'],$_REQUEST['list']);
	
	$totalLiveWeekly = $objAuction->countLiveWeeklyAuctions();
	$smarty->assign('totalLiveWeekly', $totalLiveWeekly);
	
	$smarty->assign('total', $total);
	
	for($i=0;$i<count($auctionItems);$i++){
        /*if($_REQUEST['list']!='weekly'){*/
            if (file_exists("poster_photo/".$auctionItems[$i]['poster_thumb'])){
                if($_SESSION['sessAuctionView']=='list'){
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
                    $auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }else{
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }
            }else{
                if($_SESSION['sessAuctionView']=='list'){
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
                    $auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }else{
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }
            }
        /*}else{
            if($_SESSION['sessAuctionView']=='list'){
                $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
                $auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
            }else{
                $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
            }
        }*/
		if($auctionItems[$i]['fk_auction_type_id'] != 1){	
			/*$endDateTime = splitDateTime($auctionItems[$i]['auction_actual_end_datetime']);
			$auctionItems[$i]['auction_countdown'] = '<span id="cd_'.$auctionItems[$i]['auction_id'].'"><script language="javascript">$("#cd_'.$auctionItems[$i]['auction_id'].'").countdown({until: new Date('.$endDateTime['year'].', '.($endDateTime['month'] - 1).', '.$endDateTime['date'].', '.$endDateTime['hour'].', '.$endDateTime['minute'].', '.$endDateTime['second'].'), serverSync: function(){return new Date(\''.date("M j, Y H:i:s O").'\')}});</script></span>';*/
			
			$auctionItems[$i]['auction_countdown'] = '<span id="cd_'.$auctionItems[$i]['auction_id'].'"><script language="javascript">$("#cd_'.$auctionItems[$i]['auction_id'].'").countdown({until: dateAdd(\'s\', '.$auctionItems[$i]['seconds_left'].', new Date())});</script></span>';
		}
	}
	
	if(!empty($auctionItems)) foreach ($auctionItems as $i => $item) {
		$auctionItems[$i]['poster_url'] = posterUrl($item['auction_id'], $item['poster_title']);
	}
	$smarty->assign('auctionItems', $auctionItems);
	$smarty->assign('json_arr', json_encode($auctionItems));

	$smarty->assign('displayCounterTXT', displayCounter($total, $GLOBALS['offset'], $GLOBALS['toshow'], "headertext", $message="", $start=33, $end=99, $step=33, $use=1));
	$smarty->assign('pageCounterTXT', pageCounter($total, $GLOBALS['offset'], $GLOBALS['toshow'], "headertext", $groupby=10, $showcounter=1, $linkStyle='view_link', $redText='headertext'));
	$smarty->assign('displaySortByTXT', displaySortBy("headertext"));
	$smarty->assign('is_expired', 0);

    if($_SESSION['sessAuctionView'] == 'list'){
        $smarty->display("buy_list.tpl");
    }else{
        $smarty->display("buy_grid.tpl");
    }
}

function select_watchlist()
{
	$flag = 1;
	if(!isset($_REQUEST['offset'])){
		$offset=0;
	}else{
		$offset=$_REQUEST['offset'];
	}
	if(isset($_REQUEST['toshow']) && $_REQUEST['toshow']<1){
		//$toshow=0;
	}else{
		$toshow=$_REQUEST['toshow'];
	}
	if(isset($_REQUEST['order_by']) && $_REQUEST['order_by']!=''){
		$order_by = $_REQUEST['order_by'];
	}else{
		$order_by = '';
	}
	if(isset($_REQUEST['order_type']) && $_REQUEST['order_type']!=''){
		$order_type = $_REQUEST['order_type'];
	}else{
		$order_type='';
	}
	if(isset($_REQUEST['auction_week_id']) && $_REQUEST['auction_week_id']!=''){
		$auction_week_id = $_REQUEST['auction_week_id'];
	}else{
		$auction_week_id='';
	}
	if($_SESSION['sessUserID']!=''){
		if(count($_REQUEST['auction_ids'] ?? []) >0 && $_REQUEST['is_track']==''){
			foreach($_REQUEST['auction_ids'] as $val){
				$obj = new DBCommon();
				$obj->primaryKey = 'watching_id';
				$where = array('user_id' => $_SESSION['sessUserID'], "auction_id" => $val);
				$count=$obj->countData(TBL_WATCHING,$where);
				if($count < 1){
					$Data = array("auction_id" => $val, "user_id" => $_SESSION['sessUserID'],"add_date"=>date('Y-m-d'));
					$chk=$obj->updateData(TBL_WATCHING,$Data,false);
					if($chk==true){
						$_SESSION['Err']="All items are added to your watchlist.";
					}else{
						$_SESSION['Err'] .="All items are not added to your watchlist.";
					}
				}else{
					$_SESSION['Err']="Items are already added to your watchlist.";
				}
			}
		}elseif($_REQUEST['is_track']!=''){
			$obj = new DBCommon();
			$obj->primaryKey = 'watching_id';
			$where = array('user_id' => $_SESSION['sessUserID'], "auction_id" => $_REQUEST['is_track']);
			$count=$obj->countData(TBL_WATCHING,$where);
			if($count < 1){
				$Data = array("auction_id" => $_REQUEST['is_track'], "user_id" => $_SESSION['sessUserID'],"add_date"=>date('Y-m-d'));
				$chk=$obj->updateData(TBL_WATCHING,$Data,false);
				if($chk==true){
					$_SESSION['Err']="Item is added to your watchlist.";
				}else{
					$_SESSION['Err'] .="Item is not added to your watchlist.";
				}
			}else{
				$_SESSION['Err']="Item is already added to your watchlist.";
			}
		}else{
			$_SESSION['Err']="Please select atleast one item to add to your watchlist.";
			header("location: ".PHP_SELF."?list=".$_REQUEST['list']."&offset=".$offset."&toshow=".$toshow);
			exit;	
		}
	}else{
		$_SESSION['Err']="Please login to add to your watch list";
		header("location: ".PHP_SELF."?list=".$_REQUEST['list']."&offset=".$offset."&toshow=".$toshow);
		exit;
	}
	header("location: ".PHP_SELF."?list=".$_REQUEST['list']."&offset=".$offset."&toshow=".$toshow."&order_by=".$order_by."&order_type=".$order_type."&auction_week_id=".$auction_week_id);
	exit;
}
function poster_details()
{
	require_once INCLUDE_PATH."lib/common.php";
if(isset($_SESSION['sessUserID'])){
		$smarty->assign('user_id', $_SESSION['sessUserID']);
	}else{
		$smarty->assign('user_id', 0);	
	}
	extract($_REQUEST);
	##########################    Overlapping New Add  ##########################
		$auctionWeekObj = new AuctionWeek();
		$objAuction = new Auction();
	    $auctionWeeks = $auctionWeekObj->countLiveAuctionWeekRunning();
		if($auctionWeeks >= 1){
			$smarty->assign('live_count', $auctionWeeks);
			$auctionWeeksData = $auctionWeekObj->fetchLiveAuctionNames();
			//echo "<pre>".print_r($auctionWeeksData)."</pre>";
			$smarty->assign('auctionWeeksData', $auctionWeeksData);
		}
		if($auctionWeeks == 1 || $auctionWeeks == 0){
			$upcomingTotal = $objAuction->countAuctionsForUpcomingNow();
			$smarty->assign('upcomingTotal', $upcomingTotal);
			$latestEndedAuction = $auctionWeekObj->latestEndedAuctions();
			$smarty->assign('latestEndedAuction', $latestEndedAuction[0]["auction_week_title"]);
		}
		$extended = $objAuction->getExtendedAuction();
		$smarty->assign('extendedAuction', $extended);
	    ##########################    Overlapping New Add  ##########################
		
	// Outbid email links carry &live=1 to mark them as tbl_auction_live IDs.
	// After the auction ends, cron deletes from tbl_auction_live and writes the
	// old→new ID into tbl_auction_mapping. Redirect to the correct sold view so
	// the user sees their original item and not a colliding tbl_auction record.
	if(!empty($_REQUEST['live'])){
		$_mapped_new = $objAuction->getAfterSoldAuctionID($auction_id);
		if($_mapped_new){
			header('Location: /buy?mode=poster_details&auction_id='.intval($_mapped_new).'&sold=1');
			exit;
		}
	}

	if(isset($_REQUEST['sold']) && $_REQUEST['sold']==1){
		$auctionDetails=$objAuction->select_details_auction($auction_id,'','',1);
	}elseif(isset($_REQUEST['fixed']) && $_REQUEST['fixed']==1){
		$auctionDetails=$objAuction->select_details_auction($auction_id,1);
	}elseif(isset($_REQUEST['extended']) && $_REQUEST['extended']=="true") {
		$auctionDetails=$objAuction->select_details_auction($auction_id,'',1);
	}elseif((isset($_REQUEST['live_item']) && $_REQUEST['live_item']==1) || !empty($_REQUEST['live'])){
		// Caller knows this is a currently-active live/weekly/monthly auction (e.g. an open bid,
		// a watched live item, or an outbid email link that didn't map to an archived auction
		// above) — check tbl_auction_live first instead of defaulting to tbl_auction.
		$auctionDetails=$objAuction->select_details_auction($auction_id);
	}else{
		// tbl_auction and tbl_auction_live have independent auto-increment sequences so their
		// auction_ids can collide. We use the slug from the URL as a tie-breaker:
		//   1. Try tbl_auction first (master/archive table).
		//   2. If a slug was passed, verify it matches the title found. A mismatch means the
		//      numeric ID belongs to a *different* item in tbl_auction_live, so try that table.
		//   3. If tbl_auction returned nothing, fall back to auto-detect (checks tbl_auction_live).
		$_urlSlug = isset($_REQUEST['poster_slug']) ? trim($_REQUEST['poster_slug']) : '';
		$auctionDetails=$objAuction->select_details_auction($auction_id,1);
		$_needLiveLookup = false;
		if(!empty($auctionDetails[0]['auction_id']) && $_urlSlug !== ''){
			$_foundSlug = generatePosterSlug($auctionDetails[0]['poster_title'] ?? '');
			if($_foundSlug !== $_urlSlug){
				// Slug mismatch: ID collision — this auction_id belongs to a live-table item
				$_needLiveLookup = true;
			}
		}elseif(empty($auctionDetails[0]['auction_id'])){
			// Not in tbl_auction at all — must be an active live auction
			$_needLiveLookup = true;
		}
		if($_needLiveLookup){
			// This ID isn't (correctly) in tbl_auction. It's either a currently-active
			// live-table item, or a stale /poster/{id}/{slug} link (e.g. from the outbid
			// reminder email) pointing at an auction that has since ended and been
			// archived under a different auction_id. Check the mapping table before
			// assuming it's still live, same as the &live=1 query-string links above.
			$_mapped_new = $objAuction->getAfterSoldAuctionID($auction_id);
			if($_mapped_new){
				header('Location: /buy?mode=poster_details&auction_id='.intval($_mapped_new).'&sold=1');
				exit;
			}
			$auctionDetails=$objAuction->select_details_auction($auction_id);
		}
	}
	$smarty->assign('is_sold_view', !empty($_REQUEST['sold']) ? 1 : 0);
	
	 
	$auctionDetails[0]['poster_desc']=strip_slashes($auctionDetails[0]['poster_desc']);
	if($auctionDetails[0]['auction_is_sold']=='1' || $auctionDetails[0]['auction_is_sold']=='2'){
		$auctionDetails[0]['is_selling']=0;
	}
	// A weekly/monthly/stills lot whose auction is over but that never sold (no bids, or the
	// close is still being processed). Its page must say it ended instead of showing the
	// upcoming-style "Start Time" and polling timer, which rendered "Starting Bid: $NaN".
	$_ad = $auctionDetails[0] ?? array();
	$_secsLeft = isset($_ad['seconds_left']) ? (int)$_ad['seconds_left']
	           : (!empty($_ad['auction_actual_end_datetime']) ? strtotime($_ad['auction_actual_end_datetime']) - time() : 1);
	$_isEndedUnsold = !empty($_ad['auction_id'])
	                  && in_array((int)($_ad['fk_auction_type_id'] ?? 1), array(2, 3, 4, 5), true)
	                  && (string)($_ad['auction_is_sold'] ?? '') === '0'
	                  && (int)($_ad['is_selling'] ?? 0) === 0
	                  && !empty($_ad['auction_actual_end_datetime'])
	                  && $_secsLeft <= 0;
	$smarty->assign('is_ended_unsold', $_isEndedUnsold ? 1 : 0);
	// Bids but not yet marked sold: the cron closes the week within a minute or two.
	$smarty->assign('is_ended_pending', ($_isEndedUnsold && max((int)($_ad['bid_count'] ?? 0), (int)($_ad['count_bid'] ?? 0)) > 0) ? 1 : 0);
    if ($auctionDetails[0]['is_cloud']==1){
        list($width, $height, $type, $attr) = @getimagesize("/poster_photo/".$auctionDetails[0]['poster_thumb']);
        $smarty->assign('width', $width);
        $smarty->assign('height', $height);
        $auctionDetails[0]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionDetails[0]['poster_thumb'];
        $auctionDetails[0]['large_image']=CLOUD_POSTER.$auctionDetails[0]['poster_thumb'];
		$auctionDetails[0]['disp_image']=CLOUD_POSTER.$auctionDetails[0]['poster_thumb'];
    }else{
        list($width, $height, $type, $attr) = @getimagesize(CLOUD_POSTER.$auctionDetails[0]['poster_thumb']);
        $smarty->assign('width', $width);
        $smarty->assign('height', $height);
        $auctionDetails[0]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionDetails[0]['poster_thumb'];
        $auctionDetails[0]['large_image']=CLOUD_POSTER.$auctionDetails[0]['poster_thumb'];
        $auctionDetails[0]['disp_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionDetails[0]['poster_thumb'];
		

    }
	if($auctionDetails[0]['auction_is_approved']=='1'){
		if($auctionDetails[0]['fk_auction_type_id'] == 1){
			$smarty->assign('itemType', 'Fixed');
		}elseif($auctionDetails[0]['fk_auction_type_id'] == 2){
			$smarty->assign('itemType', 'Weekly');
		}elseif($auctionDetails[0]['fk_auction_type_id'] == 5){
			$smarty->assign('itemType', 'Stills');
		}
		
	
	if($auctionDetails[0]['fk_auction_type_id'] == 1){
		$offerObj = new Offer();		
		$offerObj->fetch_OfferCount_MaxOffer($auctionDetails);
	}else{
		//echo "hiii";
		//$bidObj = new Bid();
		//$bidObj->fetch_BidCount_MaxBid($auctionDetails);
	}
	if($auctionDetails[0]['auction_is_sold'] == '2'){
		$objAuction->fetchWinnerAndSoldPrice($auctionDetails);
	}elseif($auctionDetails[0]['auction_is_sold'] == '1' && $auctionDetails[0]['fk_auction_type_id'] == 1){
		$objAuction->fetchWinnerAndSoldPrice($auctionDetails);
	}
	
	if($auctionDetails[0]['fk_auction_type_id'] != 1 && $auctionDetails[0]['is_upcoming'] != 1){	
		/*$endDateTime = splitDateTime($auctionDetails[0]['auction_actual_end_datetime']);
		$auctionDetails[0]['auction_countdown'] = '<span id="cd_'.$auctionDetails[0]['auction_id'].'"><script language="javascript">$("#cd_'.$auctionDetails[0]['auction_id'].'").countdown({until: new Date('.$endDateTime['year'].', '.($endDateTime['month'] - 1).', '.$endDateTime['date'].', '.$endDateTime['hour'].', '.$endDateTime['minute'].', '.$endDateTime['second'].'), serverSync: function(){return new Date(\''.date("M j, Y H:i:s O").'\')}});</script></span>';*/
		
		$auctionDetails[0]['auction_countdown'] = '<span id="cd_'.$auctionDetails[0]['auction_id'].'"><script language="javascript">$("#cd_'.$auctionDetails[0]['auction_id'].'").countdown({until: dateAdd(\'s\', '.$auctionDetails[0]['seconds_left'].', new Date())});</script></span>';
	}elseif($auctionDetails[0]['fk_auction_type_id'] != 1 && $auctionDetails[0]['is_upcoming'] != 0){
		$auctionDetails[0]['auction_countdown'] = '<span id="cd_'.$auctionDetails[0]['auction_id'].'"><script language="javascript">$("#cd_'.$auctionDetails[0]['auction_id'].'").countdown({until: dateAdd(\'s\', '.$auctionDetails[0]['seconds_left_to_start'].', new Date())});</script></span>';	
	}
	
	//echo "<pre>";print_r($auctionDetails);
	}else{
		
		$smarty->assign('auction_key_approved', '0');
	}
	$totalLiveWeekly = $objAuction->countLiveWeeklyAuctions();
	$smarty->assign('totalLiveWeekly', $totalLiveWeekly);

	// Per-page SEO meta
	$_posterTitle = $auctionDetails[0]['poster_title'] ?? '';
	$_posterDesc  = strip_tags($auctionDetails[0]['poster_desc'] ?? '');
	$_posterDesc  = preg_replace('/\s+/', ' ', $_posterDesc);
	$_posterDesc  = substr(trim($_posterDesc), 0, 155);
	$_auctionId   = (int)($auctionDetails[0]['auction_id'] ?? $auction_id);
	$_isFixed     = ($auctionDetails[0]['fk_auction_type_id'] ?? '') == 1;
	$_canonicalSuffix = $_isFixed ? '&fixed=1' : '';
	$_posterSlugUrl = posterUrl($_auctionId, $_posterTitle);

	// 301 redirect old query-string URL to the new SEO-friendly URL.
	// When Apache rewrites /poster/ID/slug internally, REQUEST_URI starts with /poster/.
	// When the user hits the old /buy?mode=poster_details URL, REQUEST_URI starts with /buy.
	$_requestUri = $_SERVER['REQUEST_URI'] ?? '';
	if (!empty($_posterTitle) && strpos($_requestUri, '/poster/') !== 0) {
		header('HTTP/1.1 301 Moved Permanently');
		header('Location: ' . $_posterSlugUrl);
		exit;
	}

	$smarty->assign('pageTitle', $_posterTitle . ' | Kaiju Memorabilia | ' . SITE_TITLE);
	$smarty->assign('pageMetaDescription', $_posterDesc);
	$smarty->assign('ogImage', $auctionDetails[0]['large_image'] ?? '');
	$smarty->assign('canonicalUrl', $_posterSlugUrl);

	// JSON-LD structured data (Product schema)
	$_sold      = $auctionDetails[0]['auction_is_sold'] ?? '0';
	$_typeId    = (int)($auctionDetails[0]['fk_auction_type_id'] ?? 1);
	$_price     = $_typeId === 1
	                ? ($auctionDetails[0]['auction_asked_price'] ?? 0)
	                : ($auctionDetails[0]['auction_buynow_price'] > 0
	                    ? $auctionDetails[0]['auction_buynow_price']
	                    : $auctionDetails[0]['auction_asked_price'] ?? 0);
	$_available = ($_sold === '0' || $_sold === '3')
	                ? 'https://schema.org/InStock'
	                : 'https://schema.org/OutOfStock';
	$_canonicalUrl = $_posterSlugUrl;
	$_jsonLd = [
		'@context' => 'https://schema.org',
		'@type'    => 'Product',
		'name'     => $_posterTitle,
		'description' => $_posterDesc,
		'image'    => [$auctionDetails[0]['large_image'] ?? ''],
		'sku'      => $auctionDetails[0]['poster_sku'] ?? '',
		'brand'    => ['@type' => 'Brand', 'name' => SITE_TITLE],
		'offers'   => [
			'@type'           => 'Offer',
			'url'             => $_canonicalUrl,
			'priceCurrency'   => 'USD',
			'price'           => number_format((float)$_price, 2, '.', ''),
			'availability'    => $_available,
			'itemCondition'   => 'https://schema.org/UsedCondition',
			'seller'          => ['@type' => 'Organization', 'name' => SITE_TITLE],
		],
	];
	// Only emit JSON-LD when we have a valid non-zero price — Google rejects price:"0.00"
	if ((float)$_price > 0) {
		$smarty->assign('jsonLd', json_encode($_jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
	}

	$smarty->assign('auctionDetails', $auctionDetails);
	$smarty->assign('json_arr', json_encode($auctionDetails));
	if($auctionDetails[0]['total_poster']>1){
		if($auctionDetails[0]['auction_is_sold']=='0' && $auctionDetails[0]['fk_auction_type_id']==2){
			$itemImageArry=$objAuction->fetchTotalPostersForItem($auctionDetails[0]['poster_id'],'weekly');
		}else{
			$itemImageArry=$objAuction->fetchTotalPostersForItem($auctionDetails[0]['poster_id'],'');
		}
		// A weekly auction that has ended is cleared from tbl_poster_images_live by cron, so the
		// 'weekly' lookup above comes back empty for an ended-but-unsold item. Fall back to the
		// master image table rather than fatalling on count(NULL).
		if(empty($itemImageArry)){
			$itemImageArry=$objAuction->fetchTotalPostersForItem($auctionDetails[0]['poster_id'],'');
		}
		$itemImageArry = is_array($itemImageArry) ? $itemImageArry : array();
		for($i=0;$i<count($itemImageArry);$i++){        
            if ($itemImageArry[$i]['is_cloud']!='1'){                
               $itemImageArry[$i]['image_path']=CLOUD_POSTER_THUMB.$itemImageArry[$i]['poster_image'];  
			   $itemImageArry[$i]['big_image']=CLOUD_POSTER.$itemImageArry[$i]['poster_image'];                 
            }else{
               $itemImageArry[$i]['image_path']=CLOUD_POSTER_THUMB.$itemImageArry[$i]['poster_image'];
			   $itemImageArry[$i]['big_image']=CLOUD_POSTER.$itemImageArry[$i]['poster_image'];
			   $itemImageArry[$i]['large_image']=CLOUD_POSTER.$itemImageArry[$i]['poster_image'];
			   $itemImageArry[$i]['disp_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$itemImageArry[$i]['poster_image'];
            }
		  }
		$smarty->assign('itemImageArry', $itemImageArry);
		
	}
	// Related items matched by shop category (e.g. "Designer Sofubi Vinyl Figures") and/or
	// subcategory (e.g. "M1go"). These are the user-visible "Category / Subcategory" fields.
	// Live items use the _live junction tables; fixed items use the regular ones.
	$_relatedItems = [];
	$_posterId   = (int)($auctionDetails[0]['poster_id'] ?? 0);
	$_isLiveItem = (int)($auctionDetails[0]['fk_auction_type_id'] ?? 1) !== 1;
	$_shopCatJoin = $_isLiveItem ? 'tbl_poster_to_shop_category_live' : 'tbl_poster_to_shop_category';
	$_subcatJoin  = $_isLiveItem ? 'tbl_poster_to_subcategory_live'   : 'tbl_poster_to_subcategory';

	if ($_posterId > 0) {
		// Fetch shop category IDs for this poster
		$_shopCatIds = [];
		$_scRs = mysqli_query($GLOBALS['db_connect'],
			"SELECT fk_shop_cat_id FROM {$_shopCatJoin} WHERE fk_poster_id = $_posterId"
		);
		while ($_scRs && $_scr = mysqli_fetch_assoc($_scRs)) {
			$_shopCatIds[] = (int)$_scr['fk_shop_cat_id'];
		}

		// Fetch subcategory IDs for this poster
		$_subcatIds = [];
		$_suRs = mysqli_query($GLOBALS['db_connect'],
			"SELECT fk_subcat_id FROM {$_subcatJoin} WHERE fk_poster_id = $_posterId"
		);
		while ($_suRs && $_sur = mysqli_fetch_assoc($_suRs)) {
			$_subcatIds[] = (int)$_sur['fk_subcat_id'];
		}

		if (!empty($_shopCatIds) || !empty($_subcatIds)) {
			// Build OR conditions for shop cat and subcat matches
			$_orParts = [];
			if (!empty($_shopCatIds)) $_orParts[] = 'ptsc.fk_shop_cat_id IN (' . implode(',', $_shopCatIds) . ')';
			if (!empty($_subcatIds))  $_orParts[] = 'ptsu.fk_subcat_id IN ('  . implode(',', $_subcatIds)  . ')';
			$_whereOr = implode(' OR ', $_orParts);

			// 1. Fixed-price items for sale from tbl_auction. Closed weekly/monthly lots are archived
			//    into tbl_auction too (unsold ones keep auction_is_sold = '0'), so only type 1 counts here.
			$_excFixed = $_isLiveItem ? '' : "AND p.poster_id != $_posterId";
			$_relFixRs = mysqli_query($GLOBALS['db_connect'],
				"SELECT DISTINCT a.auction_id, p.poster_title, pi.poster_thumb, a.auction_asked_price
				 FROM tbl_auction a
				 JOIN tbl_poster p ON a.fk_poster_id = p.poster_id
				 JOIN tbl_poster_images pi ON p.poster_id = pi.fk_poster_id AND pi.is_default = '1'
				 LEFT JOIN tbl_poster_to_shop_category ptsc ON p.poster_id = ptsc.fk_poster_id
				 LEFT JOIN tbl_poster_to_subcategory   ptsu ON p.poster_id = ptsu.fk_poster_id
				 WHERE ($_whereOr)
				   AND a.auction_is_approved = '1'
				   AND a.auction_is_sold IN ('0','3')
				   AND a.fk_auction_type_id = '1'
				   $_excFixed
				 ORDER BY a.auction_id DESC
				 LIMIT 8"
			);
			while ($_relFixRs && $_rel = mysqli_fetch_assoc($_relFixRs)) {
				$_rel['image_path'] = CLOUD_POSTER_THUMB_BUY . $_rel['poster_thumb'];
				$_rel['poster_url'] = posterUrl($_rel['auction_id'], $_rel['poster_title']);
				$_relatedItems[] = $_rel;
			}

			// 2. Active live auctions from tbl_auction_live (fill remaining slots up to 8)
			$_needed = max(0, 8 - count($_relatedItems));
			if ($_needed > 0) {
				$_excLive = $_isLiveItem ? "AND p.poster_id != $_posterId" : '';
				$_relLiveRs = mysqli_query($GLOBALS['db_connect'],
					"SELECT DISTINCT a.auction_id, p.poster_title, pi.poster_thumb, a.auction_asked_price
					 FROM tbl_auction_live a
					 JOIN tbl_poster_live p ON a.fk_poster_id = p.poster_id
					 JOIN tbl_poster_images_live pi ON p.poster_id = pi.fk_poster_id AND pi.is_default = '1'
					 LEFT JOIN tbl_poster_to_shop_category_live ptsc ON p.poster_id = ptsc.fk_poster_id
					 LEFT JOIN tbl_poster_to_subcategory_live   ptsu ON p.poster_id = ptsu.fk_poster_id
					 WHERE ($_whereOr)
					   AND a.auction_is_approved = '1'
					   AND a.auction_is_sold = '0'
					   $_excLive
					 ORDER BY a.auction_id DESC
					 LIMIT $_needed"
				);
				while ($_relLiveRs && $_rel = mysqli_fetch_assoc($_relLiveRs)) {
					$_rel['image_path'] = CLOUD_POSTER_THUMB_BUY . $_rel['poster_thumb'];
					$_rel['poster_url'] = posterUrl($_rel['auction_id'], $_rel['poster_title']);
					$_relatedItems[] = $_rel;
				}
			}
		}
	}
	$smarty->assign('relatedItems', $_relatedItems);

	if($auctionDetails[0]['is_upcoming'] == 1){
		$smarty->display("upcoming_poster_details.tpl");
	}else{
		$smarty->display("poster_details.tpl");
	}
}
function displayRefineSearchStills()
{
	require_once INCLUDE_PATH."lib/common.php";
	if(isset($_SESSION['sessUserID'])){
		$smarty->assign('user_id', $_SESSION['sessUserID']);
	}else{
		$smarty->assign('user_id', 0);	
	}
	$obj = new Category();	
	$catRows = $obj->selectDataCategoryStills(TBL_CATEGORY, array('*'));
	$smarty->assign('catRows', $catRows);
	
	$smarty->display("refinesrc_criteria_stills.tpl");
}
function displayDoRefineSearchStills()
{
	require_once INCLUDE_PATH."lib/common.php";
	if(isset($_SESSION['sessUserID'])){
		$smarty->assign('user_id', $_SESSION['sessUserID']);
	}else{
		$smarty->assign('user_id', 0);	
	}
    if(isset($_REQUEST['list'])){

    }else{
        $_REQUEST['list']='';
    }

    if(isset($_REQUEST['view_mode']) && $_REQUEST['view_mode'] != "" && $_REQUEST['view_mode'] != $_SESSION['sessAuctionView']){
        $_SESSION['sessAuctionView'] = $_REQUEST['view_mode'];
    }
	##########################    Overlapping New Add  ##########################
		$auctionWeekObj = new AuctionWeek();
		$objAuction = new Auction();
	    $auctionWeeks = $auctionWeekObj->countLiveAuctionWeekRunning();
		if($auctionWeeks >= 1){
			$smarty->assign('live_count', $auctionWeeks);
			$auctionWeeksData = $auctionWeekObj->fetchLiveAuctionNames();
			//echo "<pre>".print_r($auctionWeeksData)."</pre>";
			$smarty->assign('auctionWeeksData', $auctionWeeksData);
		}
		if($auctionWeeks == 1 || $auctionWeeks == 0){
			$upcomingTotal = $objAuction->countAuctionsForUpcomingNow();
			$smarty->assign('upcomingTotal', $upcomingTotal);
			$latestEndedAuction = $auctionWeekObj->latestEndedAuctions();
			$smarty->assign('latestEndedAuction', $latestEndedAuction[0]["auction_week_title"]);
		}
		$extended = $objAuction->getExtendedAuction();
		$smarty->assign('extendedAuction', $extended);
	##########################    Overlapping New Add  ##########################
	
	
	 
	$totalLiveWeekly = $objAuction->countLiveWeeklyAuctions();
	$smarty->assign('totalLiveWeekly', $totalLiveWeekly);	
	//$objAuction->orderType = "ASC";
    $poster_ids = $objAuction->searchPosterIds('stills');
    $total = $objAuction->countSearchLiveAuctions($poster_ids);
    $auctionItems = $objAuction->fetchSearchLiveAuctions($poster_ids,$_SESSION['sessAuctionView']);
	

	$smarty->assign('total', $total);
	
	for($i=0;$i<count($auctionItems);$i++){
        if($_REQUEST['list']!='weekly'){
            if (file_exists("poster_photo/".$auctionItems[$i]['poster_thumb'])){
                if($_SESSION['sessAuctionView']=='list'){
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
                    $auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }else{
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }
            }else{
                if($_SESSION['sessAuctionView']=='list'){
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
                    $auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }else{
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }
            }
        }else{
            if($_SESSION['sessAuctionView']=='list'){
                $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
                $auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
            }else{
                $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
            }
        }
		if($auctionItems[$i]['fk_auction_type_id'] != 1){	
			/*$endDateTime = splitDateTime($auctionItems[$i]['auction_actual_end_datetime']);
			$auctionItems[$i]['auction_countdown'] = '<span id="cd_'.$auctionItems[$i]['auction_id'].'"><script language="javascript">$("#cd_'.$auctionItems[$i]['auction_id'].'").countdown({until: new Date('.$endDateTime['year'].', '.($endDateTime['month'] - 1).', '.$endDateTime['date'].', '.$endDateTime['hour'].', '.$endDateTime['minute'].', '.$endDateTime['second'].'), serverSync: function(){return new Date(\''.date("M j, Y H:i:s O").'\')}});</script></span>';*/
			
			$auctionItems[$i]['auction_countdown'] = '<span id="cd_'.$auctionItems[$i]['auction_id'].'"><script language="javascript">$("#cd_'.$auctionItems[$i]['auction_id'].'").countdown({until: dateAdd(\'s\', '.$auctionItems[$i]['seconds_left'].', new Date())});</script></span>';
		}
	}
	
	if(!empty($auctionItems)) foreach ($auctionItems as $i => $item) {
		$auctionItems[$i]['poster_url'] = posterUrl($item['auction_id'], $item['poster_title']);
	}
	$smarty->assign('auctionItems', $auctionItems);
	$smarty->assign('json_arr', json_encode($auctionItems));

	$smarty->assign('displayCounterTXT', displayCounter($total, $GLOBALS['offset'], $GLOBALS['toshow'], "headertext", $message="", $start=33, $end=99, $step=33, $use=1));
	$smarty->assign('pageCounterTXT', pageCounter($total, $GLOBALS['offset'], $GLOBALS['toshow'], "headertext", $groupby=10, $showcounter=1, $linkStyle='view_link', $redText='headertext'));
	$smarty->assign('displaySortByTXT', displaySortBy("headertext"));
	$totalStillsLive = $objAuction->countLiveWeeklyAuctionsForStills();
	if($totalStillsLive >=1){
		$smarty->assign('is_expired_stills', 0);
		$smarty->assign('is_expired', 0);
	}else{
		$smarty->assign('is_expired_stills', 1);
		$smarty->assign('is_expired', 1);
	}
	
	$objCategory = new Category();
	$cat_value = $objCategory->selectCategoryName($_REQUEST['genre_id']);
	$smarty->assign('cat_value', $cat_value);
	
    if($_SESSION['sessAuctionView'] == 'list'){
        $smarty->display("buy_list.tpl");
    }else{
        $smarty->display("buy_grid.tpl");
    }
}
function key_search_stills(){
 		

	require_once INCLUDE_PATH."lib/common.php";
    $valueNew='';
	if(isset($_SESSION['sessUserID'])){
		$smarty->assign('user_id', $_SESSION['sessUserID']);
	}else{
		$smarty->assign('user_id', 0);	
	}
    if(isset($_REQUEST['search_type'])){

    }else{
        $_REQUEST['search_type']='';
    }
	if(isset($_REQUEST['auction_week_id'])){
        $auction_week_id = $_REQUEST['auction_week_id'];
    }else{
        $auction_week_id ='';
    }
	$list = $_REQUEST['list'];
	$smarty->assign('cat_value', $_REQUEST['keyword']);
    if(isset($_REQUEST['view_mode']) && $_REQUEST['view_mode'] != "" && $_REQUEST['view_mode'] != $_SESSION['sessAuctionView']){
        $_SESSION['sessAuctionView'] = $_REQUEST['view_mode'];
    }
	##########################    Overlapping New Add  ##########################
		$auctionWeekObj = new AuctionWeek();
		$objAuction = new Auction();
	    $auctionWeeks = $auctionWeekObj->countLiveAuctionWeekRunning();
		if($auctionWeeks >= 1){
			$smarty->assign('live_count', $auctionWeeks);
			$auctionWeeksData = $auctionWeekObj->fetchLiveAuctionNames();
			//echo "<pre>".print_r($auctionWeeksData)."</pre>";
			$smarty->assign('auctionWeeksData', $auctionWeeksData);
		}
		if($auctionWeeks == 1 || $auctionWeeks == 0){
			$upcomingTotal = $objAuction->countAuctionsForUpcomingNow();
			$smarty->assign('upcomingTotal', $upcomingTotal);
			$latestEndedAuction = $auctionWeekObj->latestEndedAuctions();
			$smarty->assign('latestEndedAuction', $latestEndedAuction[0]["auction_week_title"]);
		}
		$extended = $objAuction->getExtendedAuction();
		$smarty->assign('extendedAuction', $extended);
	##########################    Overlapping New Add  ##########################
	
	
	 
    if($_REQUEST['is_expired']=='1'){
	    $total_row[] = $objAuction->countKeySearchExpiredAuctions(trim($_REQUEST['keyword']),$list,$_REQUEST['search_type']);		
	}elseif($_REQUEST['is_expired_stills']=='1'){
	    $total_row[] = $objAuction->countKeySearchExpiredAuctions(trim($_REQUEST['keyword']),$list,$_REQUEST['search_type']);		
	}else{
	   if($list=='stills' || ($_REQUEST['search_type']=='stills' || $_REQUEST['search_type']=='stills_desc')){
	   		if($_REQUEST['search_type']=='stills'){
				$search_type='title';
			}
			if($_REQUEST['search_type']=='stills_desc'){
				$search_type='title_desc';
			}
			$totalUpcoming = $objAuction->countUpcomingStillsAuctionsByStatus();
			$totalLiveStiils = $objAuction->countLiveStillsAuctionsByStatus();
				if($totalUpcoming>=1 && $totalLiveStiils<1){
				header("location: ".PHP_SELF."?list=stills&mode=key_search_upcoming&keyword=".$_REQUEST['keyword']."&search_type=".$_REQUEST['search_type']);
				exit;
			}elseif($totalUpcoming<1 && $totalLiveStiils<1){
				$total_row[] = $objAuction->countKeySearchExpiredAuctions(trim($_REQUEST['keyword']),$list,$search_type);	
				$_REQUEST['is_expired_stills']=1;
			}
			else{
				$total_row[] = $objAuction->countKeySearchLiveAuctions(trim($_REQUEST['keyword']),$list,$search_type,$auction_week_id);
			}
		}else{
			$total_row[] = $objAuction->countKeySearchLiveAuctions(trim($_REQUEST['keyword']),$list,$_REQUEST['search_type'],$auction_week_id);
		 }
	}
	
	$totalLiveWeekly = $objAuction->countLiveWeeklyAuctions();
	
    if(!empty($total_row[0])){
    $total = count($total_row[0]);
    if(!empty($total_row[0])){
        foreach($total_row as $key=>$val){
            foreach($val as $key=>$value){
                $valueNew .= $value.',';
            }
        }
    }

    $arrayList=substr($valueNew,0,(strLen($valueNew)-1));
    if($_REQUEST['is_expired']=='1'){
		$auctionItems = $objAuction->fetchKeySearchExpiredAuctions(trim($_REQUEST['keyword']),$list,$_REQUEST['search_type'],$arrayList,$_SESSION['sessAuctionView']);
		$smarty->assign('is_expired', 1);
		
	}elseif($_REQUEST['is_expired_stills']=='1'){
		$auctionItems = $objAuction->fetchKeySearchExpiredAuctions(trim($_REQUEST['keyword']),$list,$search_type,$arrayList,$_SESSION['sessAuctionView']);
		$smarty->assign('is_expired', $_REQUEST['is_expired']);
		$smarty->assign('is_expired_stills', $_REQUEST['is_expired_stills']);
	}else{
		$auctionItems = $objAuction->fetchKeySearchLiveAuctions(trim($_REQUEST['keyword']),$list,$search_type,$arrayList,$_SESSION['sessAuctionView'],$auction_week_id);
		$smarty->assign('is_expired', 0);
	}
	

    //$posterObj = new Poster();
	//$posterObj->fetchPosterCategories($auctionItems);
	//$posterObj->fetchPosterImages($auctionItems);
	
	//$watchObj = new Watch();
	//$watchObj->checkWatchlist($auctionItems);
	$smarty->assign('total', $total);
	
	for($i=0;$i<count($auctionItems);$i++){
        /*if($list!='weekly'){*/
            if (file_exists("poster_photo/".$auctionItems[$i]['poster_thumb'])){
                if($_SESSION['sessAuctionView']=='list'){
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
                    $auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }else{
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }
            }else{
                if($_SESSION['sessAuctionView']=='list'){
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
                    $auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }else{
                    $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
                }
            }
       /* }else{
            if($_SESSION['sessAuctionView']=='list'){
                $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY.$auctionItems[$i]['poster_thumb'];
                $auctionItems[$i]['large_image']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
            }else{
                $auctionItems[$i]['image_path']=CLOUD_POSTER_THUMB_BUY_GALLERY.$auctionItems[$i]['poster_thumb'];
            }
        }*/
		if($auctionItems[$i]['fk_auction_type_id'] != 1){	
			/*$endDateTime = splitDateTime($auctionItems[$i]['auction_actual_end_datetime']);
			$auctionItems[$i]['auction_countdown'] = '<span id="cd_'.$auctionItems[$i]['auction_id'].'"><script language="javascript">$("#cd_'.$auctionItems[$i]['auction_id'].'").countdown({until: new Date('.$endDateTime['year'].', '.($endDateTime['month'] - 1).', '.$endDateTime['date'].', '.$endDateTime['hour'].', '.$endDateTime['minute'].', '.$endDateTime['second'].'), serverSync: function(){return new Date(\''.date("M j, Y H:i:s O").'\')}});</script></span>';*/
			
			$auctionItems[$i]['auction_countdown'] = '<span id="cd_'.$auctionItems[$i]['auction_id'].'"><script language="javascript">$("#cd_'.$auctionItems[$i]['auction_id'].'").countdown({until: dateAdd(\'s\', '.$auctionItems[$i]['seconds_left'].', new Date())});</script></span>';
		}
	}
	
	
		
	
	if(!empty($auctionItems)) foreach ($auctionItems as $i => $item) {
		$auctionItems[$i]['poster_url'] = posterUrl($item['auction_id'], $item['poster_title']);
	}
	$smarty->assign('auctionItems', $auctionItems);
	$smarty->assign('json_arr', json_encode($auctionItems));

	$smarty->assign('displayCounterTXT', displayCounter($total, $GLOBALS['offset'], $GLOBALS['toshow'], "headertext", $message="", $start=33, $end=99, $step=33, $use=1));
	$smarty->assign('pageCounterTXT', pageCounter($total, $GLOBALS['offset'], $GLOBALS['toshow'], "headertext", $groupby=10, $showcounter=1, $linkStyle='view_link', $redText='headertext'));
	$smarty->assign('displaySortByTXT', displaySortBy("headertext"));
    }else{
        $smarty->assign('total', 0);
    }
	$smarty->assign('totalLiveWeekly', $totalLiveWeekly);
	if($_SESSION['sessAuctionView'] == 'list'){
        $smarty->display("buy_list.tpl");
	}else{
        $smarty->display("buy_grid.tpl");
	}

 }
 
 function return_react_json(){
 	require_once INCLUDE_PATH."lib/common.php";
	$objAuction = new Auction();
	$data = $objAuction->reactUpdateJson($_REQUEST['offset'],$_REQUEST['toshow']);
	$json_arr = json_encode($data);
	echo $json_arr;
 }
 mysqli_close($GLOBALS['db_connect']);
?>