<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

const VE_LIST_URL = 'https://www.visiteastbourne.com/whats-on';

function ve_fetch(string $url): string {
    $parts = parse_url($url);
    if (!$parts || !in_array(strtolower($parts['host'] ?? ''), ['www.visiteastbourne.com','visiteastbourne.com'], true) || !in_array(strtolower($parts['scheme'] ?? ''), ['https'], true)) {
        throw new RuntimeException('Only Visit Eastbourne event pages can be fetched.');
    }
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER=>true, CURLOPT_FOLLOWLOCATION=>true, CURLOPT_MAXREDIRS=>4, CURLOPT_CONNECTTIMEOUT=>10, CURLOPT_TIMEOUT=>20, CURLOPT_USERAGENT=>'EastbourneUpdatesEventImporter/1.0 (+https://eastbourneupdates.co.uk)', CURLOPT_SSL_VERIFYPEER=>true, CURLOPT_SSL_VERIFYHOST=>2, CURLOPT_HTTPHEADER=>['Accept: text/html,application/xhtml+xml']]);
        $body = curl_exec($ch); $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE); $error = curl_error($ch); curl_close($ch);
        if (!is_string($body) || $status < 200 || $status >= 400) throw new RuntimeException('Visit Eastbourne could not be reached'.($error ? ': '.$error : '.'));
        return $body;
    }
    $context = stream_context_create(['http'=>['timeout'=>20,'header'=>"User-Agent: EastbourneUpdatesEventImporter/1.0\r\nAccept: text/html\r\n"]]);
    $body = @file_get_contents($url, false, $context);
    if (!is_string($body)) throw new RuntimeException('Could not retrieve Visit Eastbourne. Please check that your hosting allows outbound HTTPS requests.');
    return $body;
}
function ve_text(?string $value): string { return trim(html_entity_decode(strip_tags((string)$value), ENT_QUOTES|ENT_HTML5, 'UTF-8')); }
function ve_meta(DOMXPath $xp, string $key): string {
    $nodes = $xp->query('//meta[@property="'.$key.'"]/@content | //meta[@name="'.$key.'"]/@content');
    return $nodes && $nodes->length ? trim($nodes->item(0)->nodeValue) : '';
}
function ve_event_data(string $url): array {
    $html = ve_fetch($url); $dom = new DOMDocument(); @$dom->loadHTML('<?xml encoding="UTF-8">'.$html); $xp = new DOMXPath($dom);
    $data = ['title'=>ve_meta($xp,'og:title'), 'description'=>ve_meta($xp,'og:description'), 'venue'=>'', 'location'=>'Eastbourne', 'start'=>'', 'end'=>'', 'start_time'=>'', 'end_time'=>'', 'category'=>'', 'price'=>''];
    if (!$data['title']) { $n=$xp->query('//h1[1]'); if($n&&$n->length)$data['title']=ve_text($n->item(0)->textContent); }
    if (!$data['description']) { $n=$xp->query('//meta[@name="description"]/@content'); if($n&&$n->length)$data['description']=trim($n->item(0)->nodeValue); }
    $scripts=$xp->query('//script[@type="application/ld+json"]');
    if($scripts) foreach($scripts as $script){ $json=json_decode($script->textContent,true); if(!$json)continue; $queue=[$json]; while($queue){$item=array_shift($queue); if(!is_array($item))continue; if(isset($item['@graph'])&&is_array($item['@graph']))foreach($item['@graph'] as $v)$queue[]=$v; if(isset($item['@type']) && (in_array('Event',(array)$item['@type'],true)||$item['@type']==='Event')){
        $data['title']=$item['name']??$data['title']; $data['description']=$item['description']??$data['description']; $data['start']=$item['startDate']??$data['start']; $data['end']=$item['endDate']??$data['end']; $data['category']=$item['eventType']??$data['category'];
        $loc=$item['location']??[]; if(is_array($loc)){ $data['venue']=$loc['name']??$data['venue']; $addr=$loc['address']??[]; if(is_array($addr)){ $data['location']=implode(', ',array_filter([$addr['streetAddress']??'', $addr['addressLocality']??'', $addr['addressRegion']??'', $addr['postalCode']??''])); } elseif(is_string($addr))$data['location']=$addr; }
        $offers=$item['offers']??[]; if(isset($offers['price']))$data['price']=((string)$offers['price']==='0'?'Free entry':'');
      } foreach($item as $k=>$v)if(is_array($v)&&$k!=='@graph')$queue[]=$v; }}
    $structuredHtml=preg_replace('/<(?:br|\/p|\/div|\/h[1-6]|\/tr|\/td|\/th|\/li)[^>]*>/i', "\n", $html); $body=ve_text($structuredHtml);
    if(!$data['category'] && preg_match('/Type\s*:\s*([^\n]{2,80})/i',$body,$m))$data['category']=trim($m[1]);
    if((!$data['start'] || !$data['end']) && preg_match('/Season\s*\(\s*(\d{1,2}\s+[A-Za-z]+\s+\d{4})\s*-\s*(\d{1,2}\s+[A-Za-z]+\s+\d{4})\s*\)/i',$body,$m)){ $data['start']=$data['start']?:date('Y-m-d',strtotime($m[1])); $data['end']=$data['end']?:date('Y-m-d',strtotime($m[2])); }
    if(!$data['start'] && preg_match('/Season\s*\(\s*(\d{1,2}\s+[A-Za-z]+\s+\d{4})\s*\)/i',$body,$m))$data['start']=$data['end']=date('Y-m-d',strtotime($m[1]));
    if(!$data['venue']) { if(preg_match('/Type\s*:\s*[^\n]+\s+([^\n]{4,150})\s+Opening Times/i',$body,$m)){ $address=trim($m[1]);$data['venue']=preg_replace('/,\s*(Eastbourne|East Sussex).*$/i','',$address);$data['location']=$address; } }
    if(!$data['start_time'] && preg_match('/(?:Opening Times|Openings).*?(\d{1,2}(?::\d{2})?\s*(?:am|pm))\s*[-–]\s*(\d{1,2}(?::\d{2})?\s*(?:am|pm))/is',$body,$m)){ $data['start_time']=$m[1]; $data['end_time']=$m[2]; }
    $data['title']=ve_text($data['title']); $data['description']=ve_text($data['description']);
    if(!$data['venue'])$data['venue']='Eastbourne (venue to confirm)';
    return $data;
}
function ve_date(string $value): string { try { return (new DateTimeImmutable($value))->format('Y-m-d'); } catch(Throwable $e) { return ''; } }
function ve_time(string $value): string { if(preg_match('/(\d{1,2})(?::(\d{2}))?\s*(am|pm)?/i',$value,$m)){ $h=(int)$m[1];$min=(int)($m[2]??0);$ap=strtolower($m[3]??'');if($ap==='pm'&&$h<12)$h+=12;if($ap==='am'&&$h===12)$h=0;return sprintf('%02d:%02d',$h,$min);}return ''; }

$errors=[]; $events=[]; $notice='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  verify_csrf(); $action=$_POST['action']??'';
  if($action==='scan'){
    try {
      $seen=[]; $allLinks=[];
      for($page=1;$page<=5;$page++){
        $pageUrl=VE_LIST_URL.($page===1?'':'?page='.$page); $html=ve_fetch($pageUrl); $dom=new DOMDocument(); @$dom->loadHTML('<?xml encoding="UTF-8">'.$html); $xp=new DOMXPath($dom);
        foreach($xp->query('//a[@href]') as $a){ $allLinks[]=['href'=>$a->getAttribute('href'),'text'=>$a->textContent,'node'=>$a]; }
        if($page===1 && count($allLinks)<5)break;
      }
      foreach($allLinks as $link){ $a=$link['node']; $href=trim($a->getAttribute('href')); if(!$href)continue; $absolute=str_starts_with($href,'http')?$href:'https://www.visiteastbourne.com/'.ltrim($href,'/'); $p=parse_url($absolute); if(strtolower($p['host']??'')!=='www.visiteastbourne.com'||!str_contains($p['path']??'','/whats-on/'))continue; if(preg_match('~^/whats-on/(?:$|events-calendar|whats-on-this-week|major-events|exhibitions|entertainment|theatre|music|sport|family|food-and-drink|markets|christmas)(?:/|$)~i',$p['path']))continue;
        $title=ve_text($a->textContent); if(mb_strlen($title)<4)continue; $key=$absolute; if(isset($seen[$key]))continue;$seen[$key]=true;
        $desc='';$parent=$a;for($i=0;$i<4&&$parent->parentNode;$i++){$parent=$parent->parentNode;$txt=ve_text($parent->textContent);if(mb_strlen($txt)>mb_strlen($title)+35&&mb_strlen($txt)<1800){$desc=$txt;break;}}
        $events[]=['url'=>$absolute,'title'=>$title,'description'=>excerpt($desc,230)];
      }
      if(!$events)$errors[]='No event links were found. The Visit Eastbourne page may have changed its layout or your hosting may be blocking the request.';
    } catch(Throwable $e){$errors[]=$e->getMessage();}
  }
  if($action==='inspect'){
    try{$url=(string)($_POST['source_url']??'');$data=ve_event_data($url);$data['url']=$url;$events=[$data];}catch(Throwable $e){$errors[]=$e->getMessage();}
  }
  if($action==='import'){
    $title=trim((string)($_POST['title']??''));$url=trim((string)($_POST['source_url']??''));$description=trim((string)($_POST['description']??''));$venue=trim((string)($_POST['venue']??''));$location=trim((string)($_POST['location']??''));$type=trim((string)($_POST['event_type']??'Community'));$start=ve_date((string)($_POST['start_date']??''));$end=ve_date((string)($_POST['end_date']??''));$st=ve_time((string)($_POST['start_time']??''));$et=ve_time((string)($_POST['end_time']??''));$price=trim((string)($_POST['entry_info']??''));
    if($title===''||$description===''||$venue===''||!$start)$errors[]='Title, description, venue and a valid start date are required.';
    if(!$end)$end=$start;if($end<$start)$errors[]='The end date cannot be before the start date.';
    if(!filter_var($url,FILTER_VALIDATE_URL)||strtolower(parse_url($url,PHP_URL_HOST)??'')!=='www.visiteastbourne.com')$errors[]='The source URL must be a Visit Eastbourne event page.';
    if(!$errors){$insert=$pdo->prepare('INSERT INTO events (title,slug,event_type,event_date,start_time,end_time,venue,location,description,entry_info,extra_info,booking_url,organizer,status,is_demo) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,0)');$added=0;$skipped=0;$period=new DatePeriod(new DateTimeImmutable($start),new DateInterval('P1D'),(new DateTimeImmutable($end))->modify('+1 day'));
      foreach($period as $day){$date=$day->format('Y-m-d');$check=$pdo->prepare('SELECT id FROM events WHERE title=? AND event_date=? AND venue=? LIMIT 1');$check->execute([$title,$date,$venue]);if($check->fetchColumn()){$skipped++;continue;}$slug=substr(slugify($title).'-'.str_replace('-','',$date).'-'.bin2hex(random_bytes(2)),0,240);$extra='Imported from Visit Eastbourne: '.$url;$insert->execute([$title,$slug,$type?:null,$date,$st?:null,$et?:null,$venue,$location?:'Eastbourne',$description,$price?:null,$extra,$url,null,'draft']);$added++;}
      header('Location: events.php?imported='.$added.'&skipped='.$skipped);exit;
    }
  }
}
?><!doctype html><html lang="en-GB"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Import events | Eastbourne Updates</title><link rel="stylesheet" href="<?=e(site_url('assets/style.css'))?>"></head><body class="admin-body"><header class="admin-top"><a class="footer-brand" href="<?=e(site_url())?>">EASTBOURNE <b>UPDATES</b></a><div><a href="events.php">Back to events</a><a href="logout.php">Log out</a></div></header><?php require dirname(__DIR__).'/includes/admin-nav.php'; ?><div class="admin-layout"><aside class="admin-side"><span class="eyebrow">ADMINISTRATION</span><a href="index.php">Dashboard</a><a href="article-edit.php">Write a story</a><a class="active" href="events.php">Manage events</a><a href="submissions.php">Story submissions</a></aside><section class="admin-main"><div class="admin-heading"><div><span class="eyebrow">VISIT EASTBOURNE</span><h1>Import events</h1><p class="muted">Find local listings, inspect their details and add them to your calendar as drafts.</p></div></div>
<?php if($errors):?><div class="error-box"><ul><?php foreach($errors as $error):?><li><?=e($error)?></li><?php endforeach;?></ul></div><?php endif;?>
<div class="admin-panel importer-intro"><h2>Find events from Visit Eastbourne</h2><p>Searches the official What’s On listings. Select an event to retrieve its details, then review everything before importing. Imported listings remain drafts until you publish them.</p><form method="post"><?=csrf_field()?><input type="hidden" name="action" value="scan"><button class="button" type="submit">Find latest events</button></form><p class="importer-source">Source: <a href="<?=e(VE_LIST_URL)?>" target="_blank" rel="noopener">visiteastbourne.com/whats-on ↗</a></p></div>
<?php if($events && isset($events[0]['url']) && !isset($events[0]['venue'])):?><div class="admin-panel"><div class="panel-heading"><h2>Events found</h2><span class="muted"><?=count($events)?> listings</span></div><div class="importer-results"><?php foreach($events as $item):?><div class="importer-result"><div><strong><?=e($item['title'])?></strong><p><?=e($item['description'])?></p><small><?=e(parse_url($item['url'],PHP_URL_PATH)??'')?></small></div><form method="post"><?=csrf_field()?><input type="hidden" name="action" value="inspect"><input type="hidden" name="source_url" value="<?=e($item['url'])?>"><button class="button button-secondary" type="submit">Review event</button></form></div><?php endforeach;?></div></div><?php endif;?>
<?php if($events && isset($events[0]['venue'])):$v=$events[0];?><div class="admin-panel"><div class="panel-heading"><h2>Review before importing</h2><span class="status status-draft">DRAFT IMPORT</span></div><p class="muted">Check the extracted information carefully. Some Visit Eastbourne listings do not publish a venue, date or time in machine-readable form, so complete any missing details yourself.</p><form method="post" class="event-form importer-form"><?=csrf_field()?><input type="hidden" name="action" value="import"><input type="hidden" name="source_url" value="<?=e($v['url'])?>"><div class="importer-fields"><label>Event title<input name="title" required maxlength="220" value="<?=e($v['title'])?>"></label><label>Event type<input name="event_type" maxlength="80" value="<?=e($v['category']?:'Community')?>"></label><label>First date<input type="date" name="start_date" required value="<?=e(ve_date($v['start'])?:date('Y-m-d'))?>"></label><label>Last date<input type="date" name="end_date" value="<?=e(ve_date($v['end'])?:ve_date($v['start']))?>"><small>For multi-day events, one calendar entry is created for each date in this range.</small></label><label>Start time<input type="time" name="start_time" value="<?=e(ve_time($v['start_time']))?>"></label><label>Finish time<input type="time" name="end_time" value="<?=e(ve_time($v['end_time']))?>"></label><label>Venue<input name="venue" required maxlength="180" value="<?=e($v['venue'])?>"></label><label>Area / location<input name="location" maxlength="220" value="<?=e($v['location'])?>"></label><label class="full">Description<textarea name="description" rows="6" required><?=e($v['description'])?></textarea></label><label class="full">Entry / price information<input name="entry_info" maxlength="220" value="<?=e($v['price'])?>"></label></div><div class="importer-actions"><button class="button" type="submit">Import as draft</button><a class="text-link" href="event-import.php">Cancel</a></div></form></div><?php endif;?>
<div class="notice"><strong>Please note:</strong> This tool imports event information for editorial review. Always check dates, venue, opening times, prices and booking details against the organiser’s own information before publishing. The source website may change its page structure, which can affect automatic detection.</div></section></div></body></html>
