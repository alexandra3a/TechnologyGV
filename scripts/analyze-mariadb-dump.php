<?php
$path = $argv[1] ?? '';
if (!is_file($path)) throw new RuntimeException('Dump missing');
$hex = [];
$zeroDates = [];
$nullColumns = [];
$insertCount = 0;
function tupleValues(string $s): array {
    $rows=[]; $n=strlen($s); $i=0;
    while($i<$n){while($i<$n&&(ctype_space($s[$i])||$s[$i]===','))$i++; if($i>=$n)break; if($s[$i]!=='(')break; $i++;$vals=[];$token='';$q=false;
        while($i<$n){$c=$s[$i];if($q){$token.=$c;if($c==='\\'&&$i+1<$n){$token.=$s[++$i];}elseif($c==="'"&&($s[$i+1]??'')==="'"){$token.=$s[++$i];}elseif($c==="'"){$q=false;}$i++;continue;}if($c==="'"){$q=true;$token.=$c;$i++;continue;}if($c===','){$vals[]=$token;$token='';$i++;continue;}if($c===')'){$vals[]=$token;$rows[]=$vals;$i++;break;}$token.=$c;$i++;}
    } return $rows;
}
$raw=file_get_contents($path);$statements=[];$start=0;$quote=null;$lineComment=false;$blockComment=false;$n=strlen($raw);
for($i=0;$i<$n;$i++){$c=$raw[$i];$next=$raw[$i+1]??'';if($lineComment){if($c==="\n")$lineComment=false;continue;}if($blockComment){if($c==='*'&&$next==='/'){$blockComment=false;$i++;}continue;}if($quote!==null){if($quote==="'"&&$c==='\\'&&$i+1<$n){$i++;continue;}if($c===$quote){if(($raw[$i+1]??'')===$quote&&$quote!=='`'){$i++;continue;}$quote=null;}continue;}if($c==='-'&&$next==='-'&&ctype_space($raw[$i+2]??' ')){$lineComment=true;$i++;continue;}if($c==='/'&&$next==='*'){$blockComment=true;$i++;continue;}if($c==="'"||$c==='"'||$c==='`'){$quote=$c;continue;}if($c===';'){$statements[]=substr($raw,$start,$i-$start+1);$start=$i+1;}}
if(trim(substr($raw,$start))!=='')$statements[]=substr($raw,$start);
function cleanStart(string $s): string { $s=ltrim($s); while(str_starts_with($s,'--')){$e=strpos($s,"\n");$s=$e===false?'':ltrim(substr($s,$e+1));} return $s; }
$insertClauses=0;$matchedHeaders=0;
foreach($statements as $line){
    if(stripos($line,'INSERT INTO `')!==false)$insertClauses++;
    $line=cleanStart($line);
    $insertAt=stripos($line, 'INSERT INTO `');
    if($insertAt===false)continue;
    $line=substr($line,$insertAt);
    if(!preg_match('/^INSERT INTO `([^`]+)`\s*\((.*?)\)\s*VALUES\s*(.*);\s*$/is',$line,$m)) { if($insertCount<1){$head=preg_replace('/(?is)(VALUES).*/','$1 [data omitted]',$line); echo 'unmatched: '.substr($head,0,500)."\n";} continue; }
    $insertCount++;$table=$m[1];preg_match_all('/`([^`]+)`/',$m[2],$cm);$columns=$cm[1];
    foreach(tupleValues($m[3]) as $row){foreach($row as $i=>$value){$column=$columns[$i]??('column_'.$i);if(preg_match('/^\s*0x[0-9a-f]+\s*$/i',$value)){$key=$table.'.'.$column;$hex[$key]=($hex[$key]??0)+1;}if(preg_match("/'(.*?)'/s",$value,$vm)&&str_contains($vm[1],'0000-00-00')){$key=$table.'.'.$column;$zeroDates[$key]=($zeroDates[$key]??0)+1;}if (strcasecmp(trim($value), 'NULL') === 0) {$key = $table.'.'.$column;$nullColumns[$key] = ($nullColumns[$key] ?? 0) + 1;}}}
}
echo "insert statements=$insertCount\n";
echo "hex literals by column:\n";foreach($hex as $key=>$count)echo "$key=$count\n";
echo "zero date values by column:\n";foreach($zeroDates as $key=>$count)echo "$key=$count\n";
echo "null values by column:\n";foreach($nullColumns as $key=>$count)echo "$key=$count\n";
echo 'total statements='.count($statements).' insert clauses='.$insertClauses."\n";
