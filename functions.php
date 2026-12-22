<?php
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
function rupiah($v){ return "Rp ".number_format((float)$v,0,",","."); }

// KNN Regression: memprediksi jumlah unit terjual dari K data historis terdekat.
function knnPredict($training, $input, $k){
    if(count($training)<1) throw new Exception("Data latih belum tersedia.");
    if($k<1 || $k>count($training)) throw new Exception("Nilai K harus 1 sampai ".count($training).".");
    $fields=["harga","stok_awal","promo","penjualan_bulan_lalu"];
    $min=[]; $max=[];
    foreach($fields as $f){
        $vals=array_map(fn($r)=>(float)$r[$f],$training);
        $min[$f]=min($vals); $max[$f]=max($vals);
    }
    $dist=[];
    foreach($training as $r){
        $sum=0;
        foreach($fields as $f){
            $range=$max[$f]-$min[$f];
            $a=$range==0?0:(((float)$input[$f]-$min[$f])/$range);
            $b=$range==0?0:(((float)$r[$f]-$min[$f])/$range);
            $sum+=pow($a-$b,2);
        }
        $dist[]=["periode"=>$r["periode"],"nama_ban"=>$r["nama_ban"],
                 "jumlah_terjual"=>(int)$r["jumlah_terjual"],"jarak"=>sqrt($sum)];
    }
    usort($dist,fn($a,$b)=>$a["jarak"]<=>$b["jarak"]);
    $neighbors=array_slice($dist,0,$k);
    $avg=array_sum(array_column($neighbors,"jumlah_terjual"))/$k;
    return ["prediction"=>$avg,"rounded"=>(int)round($avg),"neighbors"=>$neighbors];
}
?>