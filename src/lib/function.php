<?php
//ini_set("display_errors","on");
///////////////   Paging Variables  START here  ///////////

use Aws\S3\S3Client;
use Aws\S3\Exception\S3Exception;


$arr=explode('/',$_SERVER['PHP_SELF']);
$is_admin=$arr[1];
if (isset($_REQUEST['toshow']) && $_REQUEST['toshow']!=""){
    $GLOBALS["toshow"] = $_REQUEST['toshow'];
}elseif(isset($_SESSION['adminLoginID']) && $_SESSION['adminLoginID']!="" && $is_admin=='admin'){
    $GLOBALS["toshow"] = 100;
}else{
	if($_SERVER["PHP_SELF"]=='/buy.php'){
    	$GLOBALS["toshow"] = 99;
	}else{
		$GLOBALS["toshow"] = 33;
	}
}

if(isset($_REQUEST["offset"]) && $_REQUEST["offset"]!="") {
    $GLOBALS["offset"] = $_REQUEST["offset"];
    $offset=$_REQUEST["offset"];
}else {
    $GLOBALS["offset"] = 0;
    $offset=0;
}

if(isset($_REQUEST["order_by"])) {
    $GLOBALS["order_by"] = $_REQUEST["order_by"];
}else{
    $GLOBALS["order_by"]='';
}

if(isset($_REQUEST['order_type'])) {
    $GLOBALS['order_type'] = $_REQUEST['order_type'];
}else{
    $GLOBALS['order_type']='';
}

/*if($_REQUEST["order_by"]!="") {
    $GLOBALS["order_by"] = $_REQUEST["order_by"];
}
else {
    $GLOBALS["order_by"] = '';
}*/
///////////////   Paging Variables  END here  ///////////




////////////   SEO URL helpers START here //////////////
function generatePosterSlug($title) {
    $slug = mb_strtolower($title ?? '', 'UTF-8');
    $slug = preg_replace('/[^\x00-\x7F]/u', '', $slug);   // strip non-ASCII (Japanese etc.)
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);      // non-alphanumeric → hyphen
    $slug = trim($slug, '-');
    return substr($slug, 0, 60);
}

function posterUrl($auctionId, $title) {
    return PAGE_LINK . '/poster/' . (int)$auctionId . '/' . generatePosterSlug($title);
}
////////////   SEO URL helpers END here //////////////

////////////   Redirect Function START here //////////////
function redirect_admin($url) {
    header("Location: ".ADMIN_PAGE_LINK."/".$url."");
    exit();
}
//////////// Redirect Function END here ///////////////


////////////   Redirect Function START here //////////////
function redirect($url) {
    header("Location: ".PAGE_LINK."/".$url."");
    exit();
}
//////////// Redirect Function END here ///////////////

//////////////  escape function START  /////////////////////////

function escape($text){
    return htmlentities(trim(stripslashes($text)));
}

//////////////  escape function START  /////////////////////////


//////////////  ccheckMail  Function START here //////////////
function checkEmail($emailString,$labelEmail){
    $emailstr=strstr($emailString,",");
    $labelemail=strstr($labelEmail,",");
    if($emailstr!="" && $labelemail!="")  //For Multiple Integer Values
    {
          $emailStringArray=explode(",",$emailString);
          $labelEmailArray=explode(",",$labelEmail);
          for($i=0;$i<count($emailStringArray);$i++)
          {
              if(!preg_match("/^[a-z0-9&\'\.\-_\+]+@[a-z0-9\-]+\.([a-z0-9\-]+\.)*+[a-z]{2}/is",$emailString))
              {
                  $GLOBALS["message"]=$GLOBALS["message"].(ucwords($labelEmailArray[$i]))." Not a valid Email Address"."<br>";
                  $emailStringArray[$i]="";
                  $ret=1;
              }else{$ret=0;}
          }
          return $ret;
    }
    else  //For Single Integer Values
    {
          if(!preg_match("/^[a-z0-9&\'\.\-_\+]+@[a-z0-9\-]+\.([a-z0-9\-]+\.)*+[a-z]{2}/is",$emailString))
          {
              $GLOBALS["message"]=$GLOBALS["message"].(ucwords($labelEmail))." Not a valid Email Address."."<br>";
              $emailString="";
              $ret=1;
          }else{$ret=0;}
          return $ret;
    } 
}
//////////////   checkMail Function End here //////////////



/////////////////   ddpagecounter Function START //////////////////

function ddpageCounter($total, $offset, $toshow, $class) {
    $returnTXT = "";
    
    if($total > $toshow) {
        $no_of_pages=ceil($total/$toshow);
        $returnTXT .= "<b><font class=\"".$class."\">Go to page :&nbsp;</font>";
                
        $returnTXT .= "<select name=\"\" onchange=\"window.open(this.options[this.selectedIndex].value,'_top')\" size=1 class=\"look\">";

        for($ii=0; $ii<ceil($total/$toshow); $ii++) {
            if(($ii+1) <= 0 ) {
                
            }
            else{
                $link = DOMAIN_PATH_NEW.$_SERVER["PHP_SELF"].generateLink(($ii*$toshow), $toshow, $GLOBALS['order_by'], $GLOBALS['order_type'])."";
                if($offset == ($ii*$toshow) ) {
                    $returnTXT .= "<option value=\"$link\" selected>".($ii+1)."</option>";      
                }else {
                    $returnTXT .= "<option value=\"$link\">".($ii+1)."</option>";           
                }
            }
        }
        $returnTXT .= "</select><font class=\"".$class."\"> of ".$no_of_pages." Pages.</b>&nbsp;&nbsp;</font>";
    }
    
    return $returnTXT; 
}
/////////////////   ddpagecounter Function END //////////////////



/////////////////   displaycounter Function START //////////////////

function displayCounter($total,$offset,$toshow,$class, $message="Reports Per Page.", $start=5, $end=100, $step=5, $use=1) {
    $returnTXT = "";
        
    $returnTXT .= "<span class=\"".$class."\">Result per page:&nbsp;</span><select name=\"\" onchange=\"window.open(this.options[this.selectedIndex].value,'_top')\" class=\"look\">";
    for ($i=$start; $i <=$end; $i=$i+$step){
        $link = DOMAIN_PATH_NEW.$_SERVER['PHP_SELF'].generateLink(0, $i, $GLOBALS['order_by'], $GLOBALS['order_type'])."";
        if ($toshow == $i){
            $returnTXT .= "<option value=\"$link\" selected>$i</option>";
        }else{
            $returnTXT .= "<option value=\"$link\">$i</option>";
        }
    }
    $returnTXT .= "</select>&nbsp;<font class=\"".$class."\">".$message."</font>";
    
    return $returnTXT;
}

/////////////////  displaycounter Function END //////////////////


/////////////////   displaySortBy Function START //////////////////

function displaySortBy($class) {
    if(isset($_REQUEST['mode'])){

    }else{
        $_REQUEST['mode']='';
    }
    if(isset($_REQUEST['list'])){

    }else{
        $_REQUEST['list']='';
    }
    $returnTXT = "";
	if($_REQUEST['list']!="upcoming"){
		$returnTXT .= "<span class=\"".$class."\">Sort By:&nbsp;</span><select name=\"\" onchange=\"window.open(this.options[this.selectedIndex].value,'_top')\" class=\"look\">";
	}else{
		$returnTXT .= "<select name=\"\" onchange=\"window.open(this.options[this.selectedIndex].value,'_top')\" class=\"look\">";
	}
	if ($_REQUEST['list']=="fixed" && $_SERVER['PHP_SELF']=="/buy.php"){
		//$returnTXT .= "<option value=\"\">Shuffle</option>";
		$returnTXT .= "<option value=\"\">Select</option>";
	}else{
		$returnTXT .= "<option value=\"\">Select</option>";
	}
	
	if ($_REQUEST['list']=="weekly" && $_SERVER['PHP_SELF']=="/buy.php" && $_SERVER['PHP_SELF']!="/offers.php"){
        $link = DOMAIN_PATH_NEW.$_SERVER['PHP_SELF'].generateLink($GLOBALS["offset"], $GLOBALS["toshow"], 'auction_bid_price', 'ASC');
        if(isset($_REQUEST['order_by']) && $_REQUEST['order_by'] == 'auction_bid_price' && $_REQUEST['order_type'] == 'ASC'){
            $returnTXT .= "<option value=\"$link\" selected>Price: Lowest to Highest</option>";
        }else{
            $returnTXT .= "<option value=\"$link\">Price: Lowest to Highest</option>";
        }
    }elseif($_SERVER['PHP_SELF']!="/offers.php"){
        $link = DOMAIN_PATH_NEW.$_SERVER['PHP_SELF'].generateLink($GLOBALS["offset"], $GLOBALS["toshow"], 'auction_asked_price', 'ASC');
        if(isset($_REQUEST['order_by']) && $_REQUEST['order_by'] == 'auction_asked_price' && $_REQUEST['order_type'] == 'ASC'){
            $returnTXT .= "<option value=\"$link\" selected>Price: Lowest to Highest</option>";
        }else{
            $returnTXT .= "<option value=\"$link\">Price: Lowest to Highest</option>";
        }
    }
    if ($_REQUEST['list']=="weekly" && $_SERVER['PHP_SELF']=="/buy.php" && $_SERVER['PHP_SELF']!="/offers.php"){
        $link = DOMAIN_PATH_NEW.$_SERVER['PHP_SELF'].generateLink($GLOBALS["offset"], $GLOBALS["toshow"], 'auction_bid_price', 'DESC');
        if(isset($_REQUEST['order_by']) && $_REQUEST['order_by'] == 'auction_bid_price' && $_REQUEST['order_type'] == 'DESC'){
            $returnTXT .= "<option value=\"$link\" selected>Price: Highest to Lowest</option>";
        }else{
            $returnTXT .= "<option value=\"$link\">Price: Highest to Lowest</option>";
        }
    }elseif($_SERVER['PHP_SELF']!="/offers.php"){
        $link = DOMAIN_PATH_NEW.$_SERVER['PHP_SELF'].generateLink($GLOBALS["offset"], $GLOBALS["toshow"], 'auction_asked_price', 'DESC');
        if(isset($_REQUEST['order_by']) && $_REQUEST['order_by'] == 'auction_asked_price' && $_REQUEST['order_type'] == 'DESC'){
            $returnTXT .= "<option value=\"$link\" selected>Price: Highest to Lowest</option>";
        }else{
            $returnTXT .= "<option value=\"$link\">Price: Highest to Lowest</option>";
        }
    }	
	if ($_SERVER['PHP_SELF']=="/sold_item.php" && $_REQUEST['mode']!='premier' && $_REQUEST['mode']!='search_sold_premier'){
	$link = DOMAIN_PATH_NEW.$_SERVER['PHP_SELF'].generateLink($GLOBALS["offset"], $GLOBALS["toshow"], 'invoice_generated_on', 'ASC');
		if(isset($_REQUEST['order_by']) && $_REQUEST['order_by'] == 'invoice_generated_on' && $_REQUEST['order_type'] == 'ASC'){
			$returnTXT .= "<option value=\"$link\" selected>Sold Time: Earliest</option>";
		}else{
			$returnTXT .= "<option value=\"$link\">Sold Time: Earliest </option>";
		}
	
		$link = DOMAIN_PATH_NEW.$_SERVER['PHP_SELF'].generateLink($GLOBALS["offset"], $GLOBALS["toshow"], 'invoice_generated_on', 'DESC');
		if(isset($_REQUEST['order_by']) && $_REQUEST['order_by'] == 'invoice_generated_on' && $_REQUEST['order_type'] == 'DESC'){
			$returnTXT .= "<option value=\"$link\" selected>Sold Time: Latest</option>";
		}else{
			$returnTXT .= "<option value=\"$link\">Sold Time: Latest</option>";
		}
	}elseif($_REQUEST['mode']!='premier' && $_REQUEST['mode']!='search_sold_premier')
	{
		$link = DOMAIN_PATH_NEW.$_SERVER['PHP_SELF'].generateLink($GLOBALS["offset"], $GLOBALS["toshow"], 'auction_actual_end_datetime', 'ASC');
		if(isset($_REQUEST['order_by']) && $_REQUEST['order_by'] == 'auction_actual_end_datetime' && $_REQUEST['order_type'] == 'ASC'){
			$returnTXT .= "<option value=\"$link\" selected>Time: Earliest</option>";
		}else{
			$returnTXT .= "<option value=\"$link\">Time: Earliest </option>";
		}
	
		$link = DOMAIN_PATH_NEW.$_SERVER['PHP_SELF'].generateLink($GLOBALS["offset"], $GLOBALS["toshow"], 'auction_actual_end_datetime', 'DESC');
		if(isset($_REQUEST['order_by']) && $_REQUEST['order_by'] == 'auction_actual_end_datetime' && $_REQUEST['order_type'] == 'DESC'){
			$returnTXT .= "<option value=\"$link\" selected>Time: Latest</option>";
		}else{
			$returnTXT .= "<option value=\"$link\">Time: Latest</option>";
		}
	}
    if($_REQUEST['mode']!='premier' && $_REQUEST['mode']!='search_sold_premier'){
        $link = DOMAIN_PATH_NEW.$_SERVER['PHP_SELF'].generateLink($GLOBALS["offset"], $GLOBALS["toshow"], 'poster_title', 'ASC');
        if(isset($_REQUEST['order_by']) && $_REQUEST['order_by'] == 'poster_title' && $_REQUEST['order_type'] == 'ASC' &&  $_SERVER['PHP_SELF']!="/offers.php" ){
            $returnTXT .= "<option value=\"$link\" selected>Title: A-Z</option>";
        }elseif($_SERVER['PHP_SELF']!="/offers.php"){
            $returnTXT .= "<option value=\"$link\">Title: A-Z</option>";
        }
	
        $link = DOMAIN_PATH_NEW.$_SERVER['PHP_SELF'].generateLink($GLOBALS["offset"], $GLOBALS["toshow"], 'poster_title', 'DESC');
        if(isset($_REQUEST['order_by']) && $_REQUEST['order_by'] == 'poster_title' && $_REQUEST['order_type'] == 'DESC' &&  $_SERVER['PHP_SELF']!="/offers.php" ){
            $returnTXT .= "<option value=\"$link\" selected>Title: Z-A</option>";
        }elseif($_SERVER['PHP_SELF']!="/offers.php"){
            $returnTXT .= "<option value=\"$link\">Title: Z-A</option>";
        }
    }
    $returnTXT .= "</select>";
    
    return $returnTXT;
}

/////////////////  displaySortBy Function END //////////////////



/////////////////   pagecounter Function END //////////////////
function pageCounter($total, $offset, $toshow, $class, $groupby=10, $showcounter=1, $linkStyle='', $redText='red_text') {
    // $showcounter==0   for Display( 1 of 3) style
    // $showcounter==1   for Display( 1 of 3) << Previous 1 2 3 Next >> style
    // $showcounter==2   for Display( 1 of 3) << Previous Next >> style
    // $showcounter==3   for << Previous 1 2 3 Next >> style
    // $showcounter==4   for << Previous Next >> style
    $groupby=5;
    $returnTXT = "";
    $request = false;
	
    if($_SERVER["PHP_SELF"] =='/buy.php'){
		if(isset($_REQUEST['list']) && $_REQUEST['list']=='fixed' ){
			$request =true;
		}elseif(!isset($_REQUEST['list'])){
			$request =true;
		}else{
			if(isset($_REQUEST['track_is_expired']) && $_REQUEST['track_is_expired']=='1'){
				$request =true;
		  }
		}
	}
    if($showcounter>4){
        $showcounter=1;
    }
    
    if($toshow=="" || $toshow==0) {
        $toshow = 20;
    }
        
    if($total<($offset+$toshow)){
        $dispto=$total;
    }
    else{
        $dispto=$offset+$toshow;
    }
    if($total>0){
        if($showcounter<=2 && !$request){
            $returnTXT .= "<span class=\"".$class."\"> (".($offset+1)." - ".($dispto).") of ".$total."</span>&nbsp;&nbsp;";
        }
        if($total > $toshow && ($showcounter==1 || $showcounter==2 || $showcounter==3 || $showcounter==4)) {
            $no_of_pages=ceil($total/$toshow);
            if($offset != 0) {
                $returnTXT .= "<a href='".DOMAIN_PATH_NEW.$_SERVER["PHP_SELF"].generateLink(($offset - $toshow), $toshow, $GLOBALS['order_by'], $GLOBALS['order_type'])."' class='".$linkStyle."'>&laquo; Prev</a>&nbsp;";
            }
            for($ii=0; $ii<ceil($total/$toshow); $ii++) {
                if(($ii+1) <= 0 ) {
                
                }
                else{
                    if($offset<(($groupby-(floor($groupby/2)))*$toshow-1)){
                        $startindex=0;
                        $endindex=$groupby;
                    }
                    elseif(($total-$offset)<(($groupby-(floor($groupby/2)))*$toshow)){
                        $totalpage=ceil($total/$toshow);
                        $startindex=$totalpage-$groupby+1;
                        $endindex=$totalpage;
                    }
                    else{
                        $currentpage=ceil($offset/$toshow);
                        $startindex=$currentpage-(floor($groupby/2))+2;
                        $endindex=$currentpage+(floor($groupby/2))+1;
                    }
                    if(($ii+1)>=$startindex && ($ii+1)<=$endindex && ($showcounter==1 || $showcounter==3)){
                        $link = DOMAIN_PATH_NEW.$_SERVER["PHP_SELF"].generateLink(($ii*$toshow), $toshow, $GLOBALS['order_by'], $GLOBALS['order_type'])."";
                        if($offset != ($ii*$toshow) ) {
                            $returnTXT .= "<a href=\"".$link."\" class=\"".$linkStyle."\">".($ii+1)."</a>&nbsp;";       
                        }else {
                            $returnTXT .= "<b><span class='".$redText."'>".($ii+1)."</span></b>&nbsp;";         
                        }
                    }
                }
            }
            if(($offset + $toshow)<$total) {
                $returnTXT .= " <a href='".DOMAIN_PATH_NEW.$_SERVER["PHP_SELF"].generateLink(($offset + $toshow), $toshow, $GLOBALS['order_by'], $GLOBALS['order_type'])."' class='".$linkStyle."'>Next &raquo;</a>&nbsp;";
            }
        }
    }
    
    return $returnTXT;
}
/////////////////   pagecounter Function END //////////////////



function generateLink($offset, $toShow, $orderBy, $orderType){
    $linkText='';
    foreach($_GET as $key=>$val){
        if(!($key != "offset" xor $key !="toshow" xor $key != "order_by" xor $key != "order_type")){
            if(is_array($val)){
                foreach($val as $item){
                    $linkText .= $key.urlencode("[]")."=".($item)."&amp;";
                }
            }
            else{
                $linkText .= $key."=".urlencode($val)."&amp;";
            }
        }
    }
    if(isset($offset) && $offset != ""){
        $linkText .= "offset=".$offset."&amp;";
    }
    if(isset($toShow) && $toShow != ""){
        $linkText .= "toshow=".$toShow."&amp;";
    }
    if(isset($orderBy) && $orderBy != ""){
        $linkText .= "order_by=".$orderBy."&amp;";
    }
    if(isset($orderType) && $orderType != ""){
        $linkText .= "order_type=".$orderType."&amp;";
    }
    if(isset($linkText) && substr($linkText, -5) == "&amp;"){
        $linkText = substr($linkText, 0, -5);
    }
    if(isset($linkText) && $linkText != ""){
        $linkText = "?".$linkText;
    }
    return $linkText;
}

////////////////   order_by function start here ///////////////
function orderBy($linkname, $orderby, $imageshow=1, $class){
    $returnTXT = "";
        
    $returnTXT .= "<a href=\"".DOMAIN_PATH_NEW.$_SERVER['PHP_SELF'].generateLink($_REQUEST['offset'], $_REQUEST['toshow'], $orderby, $GLOBALS['order_type_s'])."\" class=\"".$class."\" >".$linkname."";
    if($imageshow==1){
        if($GLOBALS['order_by']==$orderby){
            if($GLOBALS['order_type']=="ASC") {
                $returnTXT .= "&nbsp;<img src=\"".ADMIN_IMAGE_LINK."/down_button.gif\" border=\"0\" alt=\"Descending\" />";     
            }
            elseif($GLOBALS['order_type']=="DESC") {
                $returnTXT .= "&nbsp;<img src=\"".ADMIN_IMAGE_LINK."/up_button.gif\" border=\"0\" alt=\"Ascending\" />";
            }
        }
    }
    $returnTXT .= "</a>";
    
    return $returnTXT;
}
////////////////   order_by function END here ///////////////




//////////////  sendMail function START  /////////////////////////

function sendMail($toMail, $toName, $subject, $textContent) {
    if (empty($toMail) || strpos($toMail, '@') === false) {
        error_log('sendMail skipped: invalid or empty recipient email: ' . var_export($toMail, true));
        return false;
    }

    if (empty(ZEPTOMAIL_SMTP_TOKEN)) {
        error_log('sendMail failed: ZEPTOMAIL_SMTP_TOKEN is not set in environment');
        return false;
    }

    // Sanitize to valid UTF-8 before encoding to prevent silent json_encode failure
    $textContent = mb_convert_encoding($textContent, 'UTF-8', 'UTF-8');

    $payload = json_encode([
        'from'     => ['address' => SITE_EMAIL, 'name' => 'Kaijulink'],
        'to'       => [['email_address' => ['address' => $toMail, 'name' => trim($toName)]]],
        'subject'  => $subject,
        'htmlbody' => $textContent,
    ]);

    if ($payload === false) {
        error_log('sendMail json_encode failed (' . json_last_error_msg() . ') for subject: ' . $subject . ' to: ' . $toMail);
        return false;
    }

    $ch = curl_init(ZEPTOMAIL_API_URL);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_HTTPHEADER     => [
            'Authorization: Zoho-enczapikey ' . ZEPTOMAIL_SMTP_TOKEN,
            'Content-Type: application/json',
            'Accept: application/json',
        ],
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_CONNECTTIMEOUT => 10,
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    curl_close($ch);

    if ($curlErr) {
        error_log('Zeptomail sendMail curl error (to:' . $toMail . '): ' . $curlErr);
        return false;
    }
    if ($httpCode < 200 || $httpCode >= 300) {
        error_log('Zeptomail sendMail HTTP ' . $httpCode . ' (to:' . $toMail . ' subject:' . $subject . '): ' . $response);
        return false;
    }
    return true;
}

////////////// sendMail function END    ///////////////////////////////



///////////////    upload function start here  /////////////
function moveUploadedFile($fieldName, $path, $fileName = '')
{
    if(is_uploaded_file($_FILES[$fieldName]['tmp_name'])){
        if($fileName == ''){
            $fileName = $_FILES[$fieldName]['name'];
        }
        $extParts = explode('.', $_FILES[$fieldName]['name']);
        $ext = strtolower(end($extParts));
        $fileName = $fileName.'.'.$ext;
        @chmod($path, 0777);
        $newpath = $path."/".$fileName;
        if(!file_exists($path)){
            mkdir(str_replace('//','/',$path), 0755, true);
        }
        if(!file_exists($path)){
            mkdir(str_replace('//','/',$path), 0755, true);
        }
        $status = move_uploaded_file($_FILES[$fieldName]['tmp_name'], $newpath);
        @chmod($newpath , 0777);
        //return str_replace('./', '', str_replace('../', '', $newpath));
        return $fileName;
    }else{
        return false;
    }
}

function moveUploadedFile1($fieldName, $path, $fileName = '', $is_array = false, $array_index = 0)
{
    if($is_array){
        $name = $_FILES[$fieldName]['name'][$array_index];
        $tmp_name = $_FILES[$fieldName]['tmp_name'][$array_index];
    }else{
        $name = $_FILES[$fieldName]['name'];
        $tmp_name = $_FILES[$fieldName]['tmp_name'];
    }
    if(is_uploaded_file($tmp_name)){
        if($fileName == ''){
            $fileName = $name;
        }
        $extParts = explode('.', $name);
        $ext = strtolower(end($extParts));

        $fileName = $fileName.'.'.$ext;
        @chmod($path, 0777);
        $newpath = $path."/".$fileName;
        $status = move_uploaded_file($tmp_name, $newpath);

        @chmod($newpath , 0777);
        //return str_replace('./', '', str_replace('../', '', $newpath));
        return $fileName;
    }else{
        return false;
    }
}

///////////////    upload function start here  /////////////


///////////////    makeRandomWord function start here  /////////////
function makeRandomWord($size) {
    $salt = "ABCHEFGHJKMNPQRSTUVWXYZ0123456789abchefghjkmnpqrstuvwxyz";
    srand((double)microtime()*1000000);
    $word = '';
    $i = 0;
    while (strlen($word)<$size) {
        $num = rand() % 59;
        $tmp = substr($salt, $num, 1);
        $word = $word . $tmp;
        $i++;
    }
    return $word;
}
///////////////    makeRandomWord function end here  /////////////


//Encryption function
function easy_crypt($string){
    return base64_encode($string."_@#&!@_");
}

//Decodes encryption
function easy_decrypt($str){
    $str=base64_decode($str);
    return str_replace("_@#&!@_", "", $str);
}



function datediff($interval, $datefrom, $dateto, $using_timestamps = false) {
  /*
    echo datediff('w', '9 July 2003', '4 March 2004', false);
    $interval can be:
    yyyy - Number of full years
    q - Number of full quarters
    m - Number of full months
    y - Difference between day numbers
      (eg 1st Jan 2004 is "1", the first day. 2nd Feb 2003 is "33". The datediff is "-32".)
    d - Number of full days
    w - Number of full weekdays
    ww - Number of full weeks
    h - Number of full hours
    n - Number of full minutes
    s - Number of full seconds (default)
  */
  
  if (!$using_timestamps) {
    $datefrom = strtotime($datefrom, 0);
    $dateto = strtotime($dateto, 0);
  }
  $difference = $dateto - $datefrom; // Difference in seconds
   
  switch($interval) {
   
    case 'yyyy': // Number of full years

      $years_difference = floor($difference / 31536000);
      if (mktime(date("H", $datefrom), date("i", $datefrom), date("s", $datefrom), date("n", $datefrom), date("j", $datefrom), date("Y", $datefrom)+$years_difference) > $dateto) {
        $years_difference--;
      }
      if (mktime(date("H", $dateto), date("i", $dateto), date("s", $dateto), date("n", $dateto), date("j", $dateto), date("Y", $dateto)-($years_difference+1)) > $datefrom) {
        $years_difference++;
      }
      $datediff = $years_difference;
      break;

    case "q": // Number of full quarters

      $quarters_difference = floor($difference / 8035200);
      while (mktime(date("H", $datefrom), date("i", $datefrom), date("s", $datefrom), date("n", $datefrom)+($quarters_difference*3), date("j", $dateto), date("Y", $datefrom)) < $dateto) {
        $months_difference++;
      }
      $quarters_difference--;
      $datediff = $quarters_difference;
      break;

    case "m": // Number of full months

      $months_difference = floor($difference / 2678400);
      while (mktime(date("H", $datefrom), date("i", $datefrom), date("s", $datefrom), date("n", $datefrom)+($months_difference), date("j", $dateto), date("Y", $datefrom)) < $dateto) {
        $months_difference++;
      }
      $months_difference--;
      $datediff = $months_difference;
      break;

    case 'y': // Difference between day numbers

      $datediff = date("z", $dateto) - date("z", $datefrom);
      break;

    case "d": // Number of full days

      $datediff = floor($difference / 86400);
      break;

    case "w": // Number of full weekdays

      $days_difference = floor($difference / 86400);
      $weeks_difference = floor($days_difference / 7); // Complete weeks
      $first_day = date("w", $datefrom);
      $days_remainder = floor($days_difference % 7);
      $odd_days = $first_day + $days_remainder; // Do we have a Saturday or Sunday in the remainder?
      if ($odd_days > 7) { // Sunday
        $days_remainder--;
      }
      if ($odd_days > 6) { // Saturday
        $days_remainder--;
      }
      $datediff = ($weeks_difference * 5) + $days_remainder;
      break;

    case "ww": // Number of full weeks

      $datediff = floor($difference / 604800);
      break;

    case "h": // Number of full hours

      $datediff = floor($difference / 3600);
      break;

    case "n": // Number of full minutes

      $datediff = floor($difference / 60);
      break;

    default: // Number of full seconds (default)

      $datediff = $difference;
      break;
  }    

  return $datediff;

}


function strip_word_html($html) {
    $html = preg_replace('/<!--\[if[^>]*>.*?<!\[endif\]-->/si', '', $html);
    $html = preg_replace('/<\/?(?:o|w|m):[^>]*>/si', '', $html);
    $html = preg_replace('/<xml>.*?<\/xml>/si', '', $html);
    $html = preg_replace('/\s*mso-[^;:"\']+(?::[^;]+)?;?/i', '', $html);
    return $html;
}

////////////   content Function START ///////////////////////
function content() {

    $page = new PageContent();
    if(basename($_SERVER['PHP_SELF'])!='index.php' && basename($_SERVER['PHP_SELF'])!=''){		
    	$page->pageName = basename($_SERVER['PHP_SELF']);
	}else{
		$page->pageName = 'mpe_home_page_cms.php';
	}
    $row = $page->pageContentDetails();
    
    $GLOBALS["sslStatus"] = $row[PAGE_SSL_PERMISSION];
/*    
    if(SSL_URL ==  true && $GLOBALS["sslStatus"] == 1 && $_SERVER['HTTPS'] !="on"){
        header("location: https://".HOST_NAME."/".basename($_SERVER['REQUEST_URI'])."");
        exit();
    }
    elseif((SSL_URL == false or $GLOBALS["sslStatus"] == 0) && $_SERVER['HTTPS'] =="on"){
        header("location: http://".HOST_NAME."/".basename($_SERVER['REQUEST_URI'])."");
        exit();
    }*/

    $GLOBALS["pageContent"] = strip_word_html($row[PAGE_CONTENT]);
    $GLOBALS["pageTitle"] = $row[PAGE_TITLE];
    $GLOBALS["pageHeaderName"] = $row[PAGE_HEADER_NAME];
    $GLOBALS["metaKeywords"] = $row[META_KEYWORDS];
    $GLOBALS["metaDescription"] = $row[META_DESCRIPTION];
    $GLOBALS["metaTags"] = $row[META_TAGS];
    
	$selectGlobalConfig = "SELECT * FROM config_table WHERE config_id = '1'";
    $globalConfigResultSet = mysqli_query($GLOBALS['db_connect'], $selectGlobalConfig);
    $globalConfigInfo = mysqli_fetch_object($globalConfigResultSet);
    
    if($row[META_KEYWORDS] == ""){
      $GLOBALS["metaKeywords"] = $globalConfigInfo->site_global_keywords;
    }    
    if($row[META_DESCRIPTION] == ""){
     $GLOBALS["metaDescription"] = $globalConfigInfo->site_global_description;
    }
    if($row[META_TAGS] == ""){
     $GLOBALS["metaTags"] = $globalConfigInfo->site_global_metatags;
    }
}
//content();
/////////////////   content Function END ////////////////////



////////////  custom content Function START ///////////////////////
function customContent() {
    $page = new pageContent();
    $page->pageContentID = $_REQUEST['pID'];
    $row = $page->pageCustomContentDetails();
    $GLOBALS["sslStatus"] = $row[PAGE_SSL_PERMISSION];
    
    if(SSL_URL ==  true && $GLOBALS["sslStatus"] == 1 && $_SERVER['HTTPS'] !="on"){
        header("location: https://".HOST_NAME."/".basename($_SERVER['REQUEST_URI'])."");
        exit(); 
    }
    elseif((SSL_URL ==  false or $GLOBALS["sslStatus"] == 0) && $_SERVER['HTTPS'] =="on"){
        header("location: http://".HOST_NAME."/".basename($_SERVER['REQUEST_URI'])."");
        exit();
    }

    $GLOBALS["pageContent"] = strip_word_html($row[PAGE_CONTENT]);
    $GLOBALS["pageTitle"] = $row[PAGE_TITLE];
    $GLOBALS["pageHeaderName"] = $row[PAGE_HEADER_NAME];
    $GLOBALS["metaKeywords"] = $row[META_KEYWORDS];
    $GLOBALS["metaDescription"] = $row[META_DESCRIPTION];
    $GLOBALS["metaTags"] = $row[META_TAGS];
}

function generatePassword ($length = 8)
{

  // start with a blank password
  $password = "";

  // define possible characters
  $possible = "0123456789bcdfghjkmnpqrstvwxyz"; 
    
  // set up a counter
  $i = 0; 
    
  // add random characters to $password until $length is reached
  while ($i < $length) { 

    // pick a random character from the possible ones
    $char = substr($possible, mt_rand(0, strlen($possible)-1), 1);
        
    // we don't want this character if it's already in the password
    if (!strstr($password, $char)) { 
      $password .= $char;
      $i++;
    }

  }

  // done!
  return $password;

}

function getCountryList()
{
     $sql = "SELECT * FROM ".COUNTRY_TABLE." ORDER BY country_name";
    $rs = mysqli_query($GLOBALS['db_connect'], $sql);
    return $rs;
}

function getCountryByCountryID($country_id)
{
     $sql = "SELECT * FROM ".COUNTRY_TABLE."
            WHERE ".COUNTRY_ID." = '".mysqli_real_escape_string($GLOBALS['db_connect'], $country_id)."'";
    $rs = mysqli_query($GLOBALS['db_connect'], $sql);
    $row = mysqli_fetch_array($rs);
    return $row['country_name'];
}

/////////////////  custom content Function END ////////////////////

function formatDateTime($date,$time=false){
    $database_date=$date;
    if($time){
        return date('m/d/Y H:i:s',strtotime($database_date));
    }else{
        return date('m/d/Y',strtotime($database_date));
    }
}
function formatOnlyTime($date){
    $database_date=$date;
        return date('H:i:s',strtotime($database_date));
}

function formatDbDateTime($date,$time=false){
    $user_date = $date;
    if($time){
        return date('Y-m-d H:i:s',strtotime($user_date));
    }else{
        return date('Y-m-d',strtotime($user_date));
    }
}

function splitDateTime($datetime)
{
    list($date, $time) = explode(' ', $datetime);
    list($year, $month, $date) = explode('-', $date);
    list($hour, $minute, $second) = explode(':', $time);
    $dateTimeArr = array("year" => $year, "month" => $month, "date" => $date,
                         "hour" => $hour, "minute" => $minute, "second" => $second);

    return $dateTimeArr;
}

function create_thumbnail($newpath,$imgpath,$fileName,$resize_width=100,$resize_height){
    $new_up_path=$newpath."/".$fileName;
    require_once("thumbnail_class.php");
    $thumb=new thumbnail($imgpath);
    $size = getimagesize($imgpath);
    $resize_width=100;
    //$resize_height=78;    
    if ($size[0] >= $size[1]) {
        $img_type = 'landscape';
        if ($size[0] > $resize_width) {
            $thumb->size_width($resize_width);         // set width for thumbnail with 100 pixels
        }
        else {
            $thumb->size_width(83);          // set width for thumbnail with 100 pixels
        }
    }
    else {
        $img_type = 'portrait';
        if ($size[1] > $resize_height) {
            $thumb->size_height($resize_height);           // set width for thumbnail with 100 pixels
        }
        else {
            $thumb->size_height(78);         // set width for thumbnail with 100 pixels
        }
    }
    $thumb->save($new_up_path);
}

function create_thumbnail_for_buy($newpath,$imgpath,$fileName,$resize_width,$resize_height){
    $new_up_path=$newpath."/".$fileName;
    require_once("thumbnail_class.php");
    $thumb=new thumbnail($imgpath);
    $size = getimagesize($imgpath);
    //$resize_width='200';
    //$resize_height=78;    
    if ($size[0] >= $size[1]) {
        $img_type = 'landscape';
        if ($size[0] > $resize_width) {
            $thumb->size_width($resize_width);         // set width for thumbnail with 100 pixels
        }
        else {
            $thumb->size_width(150);          // set width for thumbnail with 100 pixels
        }
    }
    else {
        $img_type = 'portrait';
        if ($size[1] > $resize_height) {
            $thumb->size_height($resize_height);           // set width for thumbnail with 100 pixels
        }
        else {
            $thumb->size_height(150);         // set width for thumbnail with 100 pixels
        }
    }
    
    $thumb->save($new_up_path);    // save my  thumbnail to file "huhu.jpg" in directory "/www/thumb
}

function create_thumbnail_for_buy_gallery($newpath,$imgpath,$fileName,$resize_width,$resize_height){
    $new_up_path=$newpath."/".$fileName;
    require_once("thumbnail_class.php");
    $thumb=new thumbnail($imgpath);
    $size = getimagesize($imgpath);
    //$resize_width='200';
    //$resize_height=78;    
    if ($size[0] >= $size[1]) {
        $img_type = 'landscape';
        if ($size[0] > $resize_width) {
            $thumb->size_width($resize_width);         // set width for thumbnail with 100 pixels
        }
        else {
            $thumb->size_width(200);          // set width for thumbnail with 100 pixels
        }
    }
    else {
        $img_type = 'portrait';
        if ($size[1] > $resize_height) {
            $thumb->size_height($resize_height);           // set width for thumbnail with 100 pixels
        }
        else {
            $thumb->size_height(200);         // set width for thumbnail with 100 pixels
        }
    }
    
    $thumb->save($new_up_path);    // save my  thumbnail to file "huhu.jpg" in directory "/www/thumb
}

function create_thumbnail_for_big_slider($newpath,$imgpath,$fileName,$resize_width,$resize_height){
    $new_up_path=$newpath."/".$fileName;
    require_once("thumbnail_class.php");
    $thumb=new thumbnail($imgpath);
    $size = getimagesize($imgpath);
    //$resize_width='200';
    //$resize_height=78;    
    if ($size[0] >= $size[1]) {
        $img_type = 'landscape';
        if ($size[0] > $resize_width) {
            $thumb->size_width($resize_width);         // set width for thumbnail with 100 pixels
        }
        else {
            $thumb->size_width(570);          // set width for thumbnail with 100 pixels
        }
    }
    else {
        $img_type = 'portrait';
        if ($size[1] > $resize_height) {
            $thumb->size_height($resize_height);           // set width for thumbnail with 100 pixels
        }
        else {
            $thumb->size_height(430);         // set width for thumbnail with 100 pixels
        }
    }
    
    $thumb->save($new_up_path);    // save my  thumbnail to file "huhu.jpg" in directory "/www/thumb
}


function sendMailByUserid($mail_poster_title,$id,$date)
{
    $sql = "SELECT u.username, u.firstname, u.lastname, u.email
                FROM ".USER_TABLE." u
                WHERE u.user_id =".mysqli_real_escape_string($GLOBALS['db_connect'], $id);
        $rs = mysqli_query($GLOBALS['db_connect'], $sql);
        $row = mysqli_fetch_array($rs);
    $toMail = $row['email'];
    $toName = $row['firstname'].' '.$row['lastname'];
    $subject = "Kaijulink::New poster matching your want list";
    $fromMail = ADMIN_EMAIL_ADDRESS;
    $fromName = ADMIN_NAME;
    
    $textContent = 'Dear '.$row['firstname'].' '.$row['lastname'].',<br /><br />';
    if($date!='0000-00-00 00:00:00' && $date > date('Y-m-d H:i:s')){
    $textContent .= 'New poster(Poster Title:<b>'.$mail_poster_title.'</b>) has matched with your want list. Auction starts on '.date('m/d/Y', strtotime($date)).'.<br /><br />';
    }else{
    $textContent .= 'New poster(Poster Title:<b>'.$mail_poster_title.'</b>) has matched with your want list.<br /><br />';	
    }
    $textContent .= 'For more details, please  <a href="http://'.HOST_NAME.'"> login </a><br /><br />';
    
    $textContent .= "<p style='margin:20px 0 0 0; color:#333333;'>Warm regards,<br /><strong>".ADMIN_NAME."</strong><br /><a href='mailto:".ADMIN_EMAIL_ADDRESS."' style='color:#c0392b;'>".ADMIN_EMAIL_ADDRESS."</a></p>";    
    $textContent = MAIL_BODY_TOP.$textContent.MAIL_BODY_BOTTOM; 

    //$check = sendMail($toMail, $toName, $subject, $textContent, $fromMail, $fromName, $html=1);
	$check = sendMailAWS($toMail, $toName, $subject, $textContent);
	
}


function add_slashes($content){
        return(addslashes($content));
    }
function strip_slashes($content){
        return(stripslashes($content));
    }
function check_int($str){
    //return preg_match("/^[0-9]+$/", $str);
    return is_numeric($str);
}
     function addOrdinalNumberSuffix($num) {
    if (!in_array(($num % 100),array(11,12,13))){
      switch ($num % 10) {
        // Handle 1st, 2nd, 3rd
        case 1:  return $num.'ST';
        case 2:  return $num.'ND';
        case 3:  return $num.'RD';
      }
    }
    return $num.'TH';
  }

function datediff_with_presentdate($date)
{
	$curr_month = date('m');
	$curr_year = date('Y');
	$date1 = explode('-',$date);
	$expired_mnth = $date1[0];
	$expired_year = $date1[1];
	if($expired_year > $curr_year){
		return true;
	}elseif($expired_year == $curr_year && $expired_mnth >= $curr_month){
		return true;
	}else{
		return false;
	}
}

function checkCreditCard ($cardnumber, $cardname, &$errornumber, &$errortext) {

  // Define the cards we support. You may add additional card types.
  
  //  Name:      As in the selection box of the form - must be same as user's
  //  Length:    List of possible valid lengths of the card number for the card
  //  prefixes:  List of possible prefixes for the card
  //  checkdigit Boolean to say whether there is a check digit
  
  // Don't forget - all but the last array definition needs a comma separator!
  
  $cards = array (  array ('name' => 'Amex', 
                          'length' => '15', 
                          'prefixes' => '34,37',
                          'checkdigit' => true
                         ),
                   array ('name' => 'Diners Club Carte Blanche', 
                          'length' => '14', 
                          'prefixes' => '300,301,302,303,304,305',
                          'checkdigit' => true
                         ),
                   array ('name' => 'Diners Club', 
                          'length' => '14,16',
                          'prefixes' => '305,36,38,54,55',
                          'checkdigit' => true
                         ),
                   array ('name' => 'Discover', 
                          'length' => '16', 
                          'prefixes' => '6011,622,64,65',
                          'checkdigit' => true
                         ),
                   array ('name' => 'Diners Club Enroute', 
                          'length' => '15', 
                          'prefixes' => '2014,2149',
                          'checkdigit' => true
                         ),
                   array ('name' => 'JCB', 
                          'length' => '16', 
                          'prefixes' => '35',
                          'checkdigit' => true
                         ),
                   array ('name' => 'Maestro', 
                          'length' => '12,13,14,15,16,18,19', 
                          'prefixes' => '5018,5020,5038,6304,6759,6761',
                          'checkdigit' => true
                         ),
                   array ('name' => 'MasterCard', 
                          'length' => '16', 
                          'prefixes' => '51,52,53,54,55',
                          'checkdigit' => true
                         ),
                   array ('name' => 'Solo', 
                          'length' => '16,18,19', 
                          'prefixes' => '6334,6767',
                          'checkdigit' => true
                         ),
                   array ('name' => 'Switch', 
                          'length' => '16,18,19', 
                          'prefixes' => '4903,4905,4911,4936,564182,633110,6333,6759',
                          'checkdigit' => true
                         ),
                   array ('name' => 'VISA', 
                          'length' => '16', 
                          'prefixes' => '4',
                          'checkdigit' => true
                         ),
                   array ('name' => 'VISA Electron', 
                          'length' => '16', 
                          'prefixes' => '417500,4917,4913,4508,4844',
                          'checkdigit' => true
                         ),
                   array ('name' => 'LaserCard', 
                          'length' => '16,17,18,19', 
                          'prefixes' => '6304,6706,6771,6709',
                          'checkdigit' => true
                         )
                );

  $ccErrorNo = 0;

  $ccErrors [0] = "Unknown card type";
  $ccErrors [1] = "No card number provided";
  $ccErrors [2] = "Credit card number has invalid format";
  $ccErrors [3] = "Credit card number is invalid";
  $ccErrors [4] = "Credit card number is wrong length";
               
  // Establish card type
  $cardType = -1;
  for ($i=0; $i<sizeof($cards); $i++) {

    // See if it is this card (ignoring the case of the string)
    if (strtolower($cardname) == strtolower($cards[$i]['name'])) {
      $cardType = $i;
      break;
    }
  }
  
  // If card type not found, report an error
  if ($cardType == -1) {
     $errornumber = 0;     
     $errortext = $ccErrors [$errornumber];
     return false; 
  }
   
  // Ensure that the user has provided a credit card number
  if (strlen($cardnumber) == 0)  {
     $errornumber = 1;     
     $errortext = $ccErrors [$errornumber];
     return false; 
  }
  
  // Remove any spaces from the credit card number
  $cardNo = str_replace (' ', '', $cardnumber);  
   
  // Check that the number is numeric and of the right sort of length.
  if (!preg_match("/^[0-9]{13,19}$/",$cardNo))  {
     $errornumber = 2;     
     $errortext = $ccErrors [$errornumber];
     return false; 
  }
       
  // Now check the modulus 10 check digit - if required
  if ($cards[$cardType]['checkdigit']) {
    $checksum = 0;                                  // running checksum total
    $mychar = "";                                   // next char to process
    $j = 1;                                         // takes value of 1 or 2
  
    // Process each digit one by one starting at the right
    for ($i = strlen($cardNo) - 1; $i >= 0; $i--) {
    
      // Extract the next digit and multiply by 1 or 2 on alternative digits.      
      $calc = $cardNo[$i] * $j;
    
      // If the result is in two digits add 1 to the checksum total
      if ($calc > 9) {
        $checksum = $checksum + 1;
        $calc = $calc - 10;
      }
    
      // Add the units element to the checksum total
      $checksum = $checksum + $calc;
    
      // Switch the value of j
      if ($j ==1) {$j = 2;} else {$j = 1;};
    } 
  
    // All done - if checksum is divisible by 10, it is a valid modulus 10.
    // If not, report an error.
    if ($checksum % 10 != 0) {
     $errornumber = 3;     
     $errortext = $ccErrors [$errornumber];
     return false; 
    }
  }  

  // The following are the card-specific checks we undertake.

  // Load an array with the valid prefixes for this card
  $prefix = explode(',',$cards[$cardType]['prefixes']);
      
  // Now see if any of them match what we have in the card number  
  $PrefixValid = false; 
  for ($i=0; $i<sizeof($prefix); $i++) {
    $exp = '/^' . $prefix[$i] . '/';
    if (preg_match($exp,$cardNo)) {
      $PrefixValid = true;
      break;
    }
  }
      
  // If it isn't a valid prefix there's no point at looking at the length
  if (!$PrefixValid) {
     $errornumber = 3;     
     $errortext = $ccErrors [$errornumber];
     return false; 
  }
    
  // See if the length is valid for this card
  $LengthValid = false;
  $lengths = explode(',',$cards[$cardType]['length']);
  for ($j=0; $j<sizeof($lengths); $j++) {
    if (strlen($cardNo) == $lengths[$j]) {
      $LengthValid = true;
      break;
    }
  }
  
  // See if all is OK by seeing if the length was valid. 
  if (!$LengthValid) {
     $errornumber = 4;     
     $errortext = $ccErrors [$errornumber];
     return false; 
  };   
  
  // The credit card is in the required format.
  return true;
}

function paypalCCValidation($data)
{
	$objPaypal = new Paypal_DoDirectPayment();
	
	$objPaypal->firstName = $data['firstname'];
	$objPaypal->lastName = $data['lastname'];
	$objPaypal->ccType = $data['card_type'];
	$objPaypal->ccNumber = $data['credit_card_no'];
	$objPaypal->cvv2 = $data['security_code'];
	$objPaypal->expdate = $data['expired_mnth'].$data['expired_yr'];
	$objPaypal->amount = "0.01";
	$objPaypal->currencyCode = CURRENCY_CODE;

	$objPaypal->API_Endpoint = API_ENDPOINT;
	$objPaypal->version = VERSION;
	$objPaypal->API_UserName = API_USERNAME;
	$objPaypal->API_Password = API_PASSWORD;
	$objPaypal->API_Signature = API_SIGNATURE;

	$resArray = $objPaypal->hash_call();
	if(preg_match("/success/i",$resArray['ACK']) == 0){
		return false;
	}else{
		return true;
	}
}

function isImage($filename) 
{
	$extArr = array('jpg','jpeg','gif','png');
	$filename = strtolower($filename) ; 
	$exts = preg_split("/[\/\\.]/", $filename) ; 
	$n = count($exts)-1; 
	$exts = $exts[$n];
	$flag = 0;
	foreach($extArr as $key => $value){
		if($value == $exts){
			$flag = 1;
			break;
		}
	}
	if($flag == 1){
		return true;
	}else{
		return false;
	}
} 
function canonicalize_time($time)
{
	return (preg_match('/^((([0]?[1-9]|1[0-2])(:|\.)[0-5][0-9]((:|\.)[0-5][0-9])?( )?(AM|am|aM|Am|PM|pm|pM|Pm))|(([0]?[0-9]|1[0-9]|2[0-3])(:|\.)[0-5][0-9]((:|\.)[0-5][0-9])?))$/', $time, $match)) ? $match : false;
	//return (preg_match('/[\s0]*(\d|1[0-2]):(\d{2})\s*([AaPp][Mm])/xms', $time, $match)) ? $match : false;
}
function extract_time1($time)
{
	//return (preg_match('/^((([0]?[1-9]|1[0-2])(:|\.)[0-5][0-9]((:|\.)[0-5][0-9])?( )?(AM|am|aM|Am|PM|pm|pM|Pm))|(([0]?[0-9]|1[0-9]|2[0-3])(:|\.)[0-5][0-9]((:|\.)[0-5][0-9])?))$/', $time, $match)) ? $match : false;
	return (preg_match('/([0-9]{1,2}):([0-9]{1,2}):([0-9]{1,2}) ([a-zA-Z]+)/', $time, $match))? $match : false;
	//return !$match ? false:array('hours' => $match[1], 'minutes' => $match[2], 'tod' => $match[4]);
}
function extract_time2($time)
{
	//return (preg_match('/^((([0]?[1-9]|1[0-2])(:|\.)[0-5][0-9]((:|\.)[0-5][0-9])?( )?(AM|am|aM|Am|PM|pm|pM|Pm))|(([0]?[0-9]|1[0-9]|2[0-3])(:|\.)[0-5][0-9]((:|\.)[0-5][0-9])?))$/', $time, $match)) ? $match : false;
//	preg_match('/([0-9]{1,2}):([0-9]{1,2}) ([a-zA-Z]+)/', $time, $match);
//	return !$match ? false:array('hours' => $match[1], 'minutes' => $match[2], 'tod' => $match[4]);
return (preg_match('/([0-9]{1,2}):([0-9]{1,2}) ([a-zA-Z]+)/', $time, $match))? $match : false;
}
function increment_amount($buy_now){
 	if($buy_now < 10){
 		return 1;
 	}elseif(10 <= $buy_now && $buy_now <= 29){
 		return 2;
 	}elseif(30 <= $buy_now && $buy_now <= 49){
 		return 3;
 	}elseif(50 <= $buy_now && $buy_now <= 99){
 		return 5;
 	}elseif(100 <= $buy_now && $buy_now <= 199){
 		return 10;
 	}elseif(200 <= $buy_now && $buy_now <= 299){
 		return 20;
 	}elseif(300 <= $buy_now && $buy_now <= 499){
 		return 25;
 	}elseif(500 <= $buy_now && $buy_now <= 999){
 		return 50;
 	}elseif(1000 <= $buy_now && $buy_now <= 1999){
 		return 100;
 	}elseif(2000 <= $buy_now && $buy_now <= 2999){
 		return 200;
 	}elseif(3000 <= $buy_now && $buy_now <= 4999){
 		return 250;
 	}elseif(5000 <= $buy_now && $buy_now <= 9999){
 		return 500;
 	}elseif(10000 <= $buy_now && $buy_now <= 19999){
 		return 1000;
 	}elseif(20000 <= $buy_now && $buy_now <= 29999){
 		return 2000;
 	}elseif(30000 <= $buy_now && $buy_now <= 49999){
 		return 2500;
 	}elseif(50000 <= $buy_now && $buy_now <= 99999){
 		return 5000;
 	}elseif(100000 <= $buy_now && $buy_now <= 199999){
 		return 10000;
 	}elseif(200000 <= $buy_now && $buy_now <= 299999){
 		return 20000;
 	}elseif(300000 <= $buy_now && $buy_now <= 499999){
 		return 25000;
 	}elseif(500000 <= $buy_now && $buy_now <= 999999){
 		return 50000;
 	}elseif(1000000 <= $buy_now && $buy_now <= 1999999){
 		return 100000;
 	}elseif(2000000 <= $buy_now && $buy_now <= 2999999){
 		return 200000;
 	}elseif(3000000 <= $buy_now && $buy_now <= 4999999){
 		return 250000;
 	}elseif(5000000 <= $buy_now && $buy_now <= 9999999){
 		return 500000;
 	}elseif($buy_now >= 10000000){
 		return 1000000;
 	}
 }

/**
 * Read the EXIF Orientation tag (1–8) from a JPEG. Returns 1 when absent.
 * Parses the APP1 segment directly so it works without the exif extension.
 */
function getJpegExifOrientation($path) {
	if (function_exists('exif_read_data')) {
		$exif = @exif_read_data($path);
		if ($exif !== false) {
			$o = (int)($exif['Orientation'] ?? 1);
			return ($o >= 1 && $o <= 8) ? $o : 1;
		}
	}
	$fh = @fopen($path, 'rb');
	if (!$fh) return 1;
	$data = fread($fh, 262144);
	fclose($fh);
	if (substr($data, 0, 2) !== "\xFF\xD8") return 1;

	$pos = 2;
	$len = strlen($data);
	while ($pos + 4 <= $len) {
		if ($data[$pos] !== "\xFF") return 1;
		$marker = ord($data[$pos + 1]);
		if ($marker === 0xDA || $marker === 0xD9) return 1; // start of scan / end of image
		$segLen = unpack('n', substr($data, $pos + 2, 2))[1];
		if ($marker === 0xE1 && substr($data, $pos + 4, 6) === "Exif\0\0") {
			$tiff = substr($data, $pos + 10, $segLen - 8);
			$le   = substr($tiff, 0, 2) === 'II';
			$u16  = function ($s, $o) use ($le) { return unpack($le ? 'v' : 'n', substr($s, $o, 2))[1]; };
			$u32  = function ($s, $o) use ($le) { return unpack($le ? 'V' : 'N', substr($s, $o, 4))[1]; };
			if (strlen($tiff) < 8) return 1;
			$ifd = $u32($tiff, 4);
			if ($ifd + 2 > strlen($tiff)) return 1;
			$count = $u16($tiff, $ifd);
			for ($i = 0; $i < $count; $i++) {
				$entry = $ifd + 2 + $i * 12;
				if ($entry + 12 > strlen($tiff)) break;
				if ($u16($tiff, $entry) === 0x0112) {
					$o = $u16($tiff, $entry + 8);
					return ($o >= 1 && $o <= 8) ? $o : 1;
				}
			}
			return 1;
		}
		$pos += 2 + $segLen;
	}
	return 1;
}

/**
 * Rewrite an image file so its pixels match the given EXIF orientation (2–8).
 * The re-encoded file carries no EXIF, so it displays the same everywhere.
 */
function applyImageOrientation($path, $orientation) {
	$orientation = (int)$orientation;
	if ($orientation < 2 || $orientation > 8) return false;

	$info = @getimagesize($path);
	if (!$info) return false;
	switch ($info[2]) {
		case IMAGETYPE_JPEG: $img = @imagecreatefromjpeg($path); break;
		case IMAGETYPE_PNG:  $img = @imagecreatefrompng($path);  break;
		case IMAGETYPE_GIF:  $img = @imagecreatefromgif($path);  break;
		default: return false;
	}
	if (!$img) return false;

	$rotate = [3 => 180, 5 => -90, 6 => -90, 7 => 90, 8 => 90]; // GD rotates counter-clockwise
	if (isset($rotate[$orientation])) {
		$rotated = imagerotate($img, $rotate[$orientation], 0);
		imagedestroy($img);
		$img = $rotated;
	}
	if (in_array($orientation, [2, 5, 7])) imageflip($img, IMG_FLIP_HORIZONTAL);
	if ($orientation === 4) imageflip($img, IMG_FLIP_VERTICAL);

	switch ($info[2]) {
		case IMAGETYPE_JPEG: $ok = imagejpeg($img, $path, 92); break;
		case IMAGETYPE_PNG:  imagesavealpha($img, true); $ok = imagepng($img, $path); break;
		default:             $ok = imagegif($img, $path); break;
	}
	imagedestroy($img);
	return $ok;
}

/** Bake a JPEG's EXIF rotation into its pixels. Returns true if the file was changed. */
function normalizeImageOrientation($path) {
	$info = @getimagesize($path);
	if (!$info || $info[2] !== IMAGETYPE_JPEG) return false;
	$orientation = getJpegExifOrientation($path);
	return $orientation > 1 ? applyImageOrientation($path, $orientation) : false;
}

 function dynamicPosterUpload($posterArr,$poster_id,$is_default,$src_temp,$dest_poster_photo,$destThumb,$destThumb_buy,$destThumb_buy_gallery,$destThumb_big_slider,$type=''){
	//require('configures.php');
 	//require('cloudfiles/cloudfiles.php');
	//require 'AWS/aws-autoloader.php';

	require_once 'AWS/aws-autoloader.php';

	// Make paths absolute so thumbnail functions can find files
	// Get document root, with fallback for cases where it's empty
	$docRoot = !empty($_SERVER['DOCUMENT_ROOT']) ? rtrim($_SERVER['DOCUMENT_ROOT'], '/') : '/var/www/html';
	$docRoot = $docRoot . '/';

	// Helper function to convert relative path to absolute
	$makeAbsolute = function($path) use ($docRoot) {
		// If path starts with ../ it's relative, convert to absolute
		if (strpos($path, '../') === 0) {
			// Remove ../ and prepend document root
			return $docRoot . ltrim(preg_replace('#^\.\./#', '', $path), '/');
		} elseif (strpos($path, '/') === 0) {
			// Already absolute path starting with /
			return $path;
		} else {
			// Relative path without ../, prepend document root
			return $docRoot . ltrim($path, '/');
		}
	};

	$src_temp = $makeAbsolute($src_temp);
	$dest_poster_photo = $makeAbsolute($dest_poster_photo);
	$destThumb = $makeAbsolute($destThumb);
	$destThumb_buy = $makeAbsolute($destThumb_buy);
	$destThumb_buy_gallery = $makeAbsolute($destThumb_buy_gallery);
	if(!empty($destThumb_big_slider)) $destThumb_big_slider = $makeAbsolute($destThumb_big_slider);

	// Ensure all destination directories exist on EFS
	if (!is_dir($dest_poster_photo)) mkdir($dest_poster_photo, 0777, true);
	if (!is_dir($destThumb)) mkdir($destThumb, 0777, true);
	if (!is_dir($destThumb_buy)) mkdir($destThumb_buy, 0777, true);
	if (!is_dir($destThumb_buy_gallery)) mkdir($destThumb_buy_gallery, 0777, true);
	if (!empty($destThumb_big_slider) && !is_dir($destThumb_big_slider)) mkdir($destThumb_big_slider, 0777, true);

 	//$obj = new Poster();

	$has_default = false;
	if (!empty($is_default)) {
		foreach ($posterArr as $v) {
			if ($v == $is_default) { $has_default = true; break; }
		}
	}

	// If this poster already has a default image, don't auto-assign a new default.
	// The edit flows (edit_myauction.php etc.) handle default assignment explicitly
	// via UPDATE after calling this function. Prevents duplicate is_default=1 rows
	// when images are added to an existing poster.
	// Weekly items use tbl_poster_images_live (not tbl_poster_images) — checking the
	// wrong table would find images from a fixed-price poster that shares the same poster_id
	// and incorrectly suppress the first-image default flag.
	$imageTable = ($type == 'weekly') ? 'tbl_poster_images_live' : 'tbl_poster_images';
	$existingDefaultRs = mysqli_query($GLOBALS['db_connect'],
		"SELECT COUNT(*) AS cnt FROM $imageTable WHERE fk_poster_id = $poster_id AND is_default = '1'");
	$hasExistingDefault = ($existingDefaultRs && mysqli_fetch_assoc($existingDefaultRs)['cnt'] > 0);

	foreach($posterArr as $key => $value){

		$extParts = explode('.', $value);
		$imageExt = $fileExt = end($extParts);
		if ($hasExistingDefault) {
			$set_default = 0;
		} elseif ($has_default) {
			$set_default = ($value == $is_default) ? 1 : 0;
		} else {
			$set_default = ($key === array_key_first($posterArr)) ? 1 : 0;
		}
		mysqli_query($GLOBALS['db_connect'], 'START TRANSACTION');
        //$poster_image_id=$obj->updateData(TBL_POSTER_IMAGES, array("fk_poster_id" => $poster_id, "poster_thumb" => addslashes($value),
                                                  //"poster_image" => addslashes($value), "is_default" => $set_default,"FileExtention"=>$imageExt,"original_filename"=>addslashes($value),"is_cloud"=>'1',"is_big"=>'1'));
		mysqli_query($GLOBALS['db_connect'], "Insert into tbl_poster_images (fk_poster_id,poster_thumb,poster_image,is_default,FileExtention,original_filename,is_cloud,is_big)  Values ($poster_id,'".addslashes($value)."','".addslashes($value)."','".$set_default."','".$imageExt."','".addslashes($value)."','1','1') ");

		$poster_image_id=mysqli_insert_id($GLOBALS['db_connect']);
		$live_poster_image_id = null;
		if($type=='weekly'){
		$sql="select * from tbl_poster_images where poster_image_id=".$poster_image_id;
		$rsImg = mysqli_query($GLOBALS['db_connect'], $sql);
		$rowPosterImages = $rsImg ? mysqli_fetch_array($rsImg) : null;
		// Fall back to computed name if information_schema AUTO_INCREMENT was NULL at trigger time
		$liveThumb = !empty($rowPosterImages['poster_thumb']) ? $rowPosterImages['poster_thumb'] : ($poster_image_id . '.' . $imageExt);

		mysqli_query($GLOBALS['db_connect'], "Insert into tbl_poster_images_live (fk_poster_id,poster_thumb,poster_image,is_default,FileExtention,original_filename,is_cloud,is_big)  Values ($poster_id,'".addslashes($liveThumb)."','".addslashes($liveThumb)."','".$set_default."','".$imageExt."','".addslashes($value)."','1','1') ");
		$live_poster_image_id = mysqli_insert_id($GLOBALS['db_connect']);

		// Live images belong only in tbl_poster_images_live — remove the intermediate tbl_poster_images row
		mysqli_query($GLOBALS['db_connect'], "DELETE FROM tbl_poster_images WHERE poster_image_id=$poster_image_id");
		}

		mysqli_query($GLOBALS['db_connect'], 'COMMIT');										  
			$imgNewName=$poster_image_id.'.'.$imageExt;
			$src = $src_temp.trim($value);
			$fileName = $imgNewName;
			$dest = $dest_poster_photo.$fileName;
			if(rename($src, $dest)){
				// Bake EXIF rotation into the pixels — GD ignores it and drops it from thumbnails
				normalizeImageOrientation($dest);
				create_thumbnail($destThumb,$dest,$fileName,100,100);
				create_thumbnail_for_buy($destThumb_buy,$dest,$fileName,150,150);
				create_thumbnail_for_buy_gallery($destThumb_buy_gallery,$dest,$fileName,200,200);
				create_thumbnail_for_big_slider($destThumb_big_slider,$dest,$fileName,570,430);
			}
			// Upload all variants to S3 and remove local copies (production only)
		if (APP_ENV === 'production') {
			$s3Bucket = getenv('S3_STATIC_BUCKET');
			if ($s3Bucket) {
				try {
					$s3 = new Aws\S3\S3Client(['version' => 'latest', 'region' => 'us-east-1']);
					$mime = mime_content_type($dest) ?: 'image/jpeg';
					$s3uploads = [
						'poster_photo/'                   . $fileName => $dest,
						'poster_photo/thumbnail/'         . $fileName => $destThumb         . '/' . $fileName,
						'poster_photo/thumb_buy/'         . $fileName => $destThumb_buy      . '/' . $fileName,
						'poster_photo/thumb_buy_gallery/' . $fileName => $destThumb_buy_gallery . '/' . $fileName,
					];
					if (!empty($destThumb_big_slider)) {
						$s3uploads['poster_photo/thumb_big_slider/' . $fileName] = $destThumb_big_slider . '/' . $fileName;
					}
					foreach ($s3uploads as $s3Key => $localPath) {
						if (file_exists($localPath)) {
							$s3->putObject([
								'Bucket'       => $s3Bucket,
								'Key'          => $s3Key,
								'SourceFile'   => $localPath,
								'ContentType'  => $mime,
								'CacheControl' => 'max-age=31536000',
							]);
							unlink($localPath);
						}
					}
				} catch (Exception $e) {
					error_log('S3 poster upload failed for ' . $fileName . ': ' . $e->getMessage());
				}
			}
		}
  }
 }
 function decade_calculator($year)
	{
	$yr3=substr($year,0,3);
	$min=$yr3.'0';
	$max=$yr3.'9';
	return $min.'-'.$max;
	}  
function delete_directory($dirname) {
   if (is_dir($dirname))
      $dir_handle = opendir($dirname);
   if (!$dir_handle)
      return false;
   while($file = readdir($dir_handle)) {
      if ($file != "." && $file != "..") {
         if (!is_dir($dirname."/".$file))
            unlink($dirname."/".$file);
         else
            delete_directory($dirname.'/'.$file);    
      }
   }
   closedir($dir_handle);
   rmdir($dirname);
   return true;
}	
 function compareDates($date1,$date2) {
$date1_array = explode("/",$date1);
$date2_array = explode("/",$date2);
$timestamp1 =
mktime(0,0,0,$date1_array[0],$date1_array[1],$date1_array[2]);
$timestamp2 =
mktime(0,0,0,$date2_array[0],$date2_array[1],$date2_array[2]);
if ($timestamp1>=$timestamp2) {
return false;
} else if ($timestamp1<$timestamp2) {
return true;
} else {
return "equal";
}
}
function  linearSearchCount(&$a, $n, $k)
{
    $count = 0;
    for ($i = 0; $i < $n; $i++)
    {
        if ($a[$i] == $k)
        {
            $count++;
        }
    }
    return $count;
}
function  linearSearchTotal(&$a, $n, $k,&$b)
{
    $total = 0;
    for ($i = 0; $i < $n; $i++)
    {
        if ($a[$i] == $k)
        {
            $total=$total+$b[$i];
        }
    }
    return $total;
}
function  linearSearchTotalAuction(&$a, $n, $k,&$b)
{
    //$auction = 0;
    for ($i = 0; $i < $n; $i++)
    {
        if ($a[$i] == $k)
        {

            $auction=$auction.$b[$i].',';

        }
    }
    return $auction;
}
function chkTimeOut(){}
 function clrCartAfterLogout(){
 	$sql_delete = " Delete from ".TBL_CART_HISTORY."  where fk_user_id= '".mysqli_real_escape_string($GLOBALS['db_connect'], $_SESSION['sessUserID'])."' ";
	$res_sql_delete=mysqli_query($GLOBALS['db_connect'], $sql_delete);
 }
 function chkLoginNow(){}
 
 function sendMailAWS($toMail, $toName, $subject, $textContent){
    return sendMail($toMail, $toName, $subject, $textContent);
 }

 /**
  * Copy a paid fixed-price sale (fk_auction_type_id = 1) into tbl_sold_archive, the table
  * behind the Sold Items Archive. Live auctions are archived by cron.php when they close;
  * fixed-price sales are archived here, once the buyer's invoice is paid.
  *
  * Safe to call more than once: an item already archived is skipped. Uses mysqli directly
  * (no DBCommon or die()) so it can run inside JSON endpoints such as paypal_orders.php.
  *
  * Returns 'archived', 'exists', 'skipped' (not fixed price / no paid invoice) or 'error'.
  */
 function syncFixedSoldArchive($auction_id){
    $db = $GLOBALS['db_connect'];
    $auction_id = (int)$auction_id;
    if($auction_id <= 0){ return 'skipped'; }

    $rs = mysqli_query($db, "SELECT 1 FROM tbl_sold_archive WHERE auction_id = $auction_id AND fk_auction_type_id = 1 LIMIT 1");
    if($rs === false){ error_log("[SOLD-ARCHIVE] auction=$auction_id existence check failed: ".mysqli_error($db)); return 'error'; }
    if(mysqli_num_rows($rs) > 0){ return 'exists'; }

    // The buyer's paid, non-cancelled invoice is the proof of sale. The archived amount is the
    // item's line amount on that invoice (the accepted offer or Buy Now price, before shipping/tax).
    $sql = "SELECT a.auction_id, a.fk_poster_id, ita.amount, i.invoice_generated_on,
                   TRIM(CONCAT(COALESCE(u.firstname,''),' ',COALESCE(u.lastname,''))) AS winnerName,
                   (SELECT pi.poster_thumb FROM tbl_poster_images pi
                     WHERE pi.fk_poster_id = a.fk_poster_id AND pi.is_default = '1' LIMIT 1) AS poster_thumb
            FROM tbl_auction a
            JOIN tbl_invoice_to_auction ita ON ita.fk_auction_id = a.auction_id
            JOIN tbl_invoice i ON i.invoice_id = ita.fk_invoice_id
                              AND i.is_buyers_copy = '1' AND i.is_paid = '1' AND i.is_cancelled = '0'
            LEFT JOIN user_table u ON u.user_id = i.fk_user_id
            WHERE a.auction_id = $auction_id AND a.fk_auction_type_id = '1'
            ORDER BY i.paid_on DESC, i.invoice_id DESC
            LIMIT 1";
    $rs = mysqli_query($db, $sql);
    if($rs === false){ error_log("[SOLD-ARCHIVE] auction=$auction_id lookup failed: ".mysqli_error($db)); return 'error'; }
    $row = mysqli_fetch_assoc($rs);
    if(!$row){ return 'skipped'; }

    $insert = "INSERT INTO tbl_sold_archive
                 (auction_id, invoice_generated_on, fk_auction_type_id, poster_id, winnerName, soldamnt, is_cloud, auction_week_id, poster_thumb)
               VALUES ($auction_id,
                       '".mysqli_real_escape_string($db, (string)$row['invoice_generated_on'])."',
                       1,
                       ".(int)$row['fk_poster_id'].",
                       '".mysqli_real_escape_string($db, (string)$row['winnerName'])."',
                       ".(float)$row['amount'].",
                       1,
                       0,
                       '".mysqli_real_escape_string($db, (string)$row['poster_thumb'])."')";
    if(!mysqli_query($db, $insert)){
        error_log("[SOLD-ARCHIVE] auction=$auction_id insert failed: ".mysqli_error($db));
        return 'error';
    }
    error_log("[SOLD-ARCHIVE] auction=$auction_id archived (winner=\"{$row['winnerName']}\", amount={$row['amount']})");
    return 'archived';
 }

 /**
  * Archive the fixed-price items (fk_auction_type_id = 1) on a paid buyer invoice.
  * Weekly auction items (type 2) are skipped here: cron.php archives them when the auction closes.
  */
 function syncFixedSoldArchiveForInvoice($invoice_id){
    $invoice_id = (int)$invoice_id;
    $rs = mysqli_query($GLOBALS['db_connect'],
        "SELECT DISTINCT ita.fk_auction_id
           FROM tbl_invoice_to_auction ita
           JOIN tbl_auction a ON a.auction_id = ita.fk_auction_id AND a.fk_auction_type_id = '1'
          WHERE ita.fk_invoice_id = $invoice_id");
    if($rs === false){ return; }
    while($r = mysqli_fetch_assoc($rs)){ syncFixedSoldArchive($r['fk_auction_id']); }
 }
?>