<?php
class Estadistica{

    public function promedio($arr){
        return array_sum($arr)/count($arr);
    }

    public function media($arr){
        sort($arr);
        $n=count($arr);
        if($n%2==0)
            return ($arr[$n/2-1]+$arr[$n/2])/2;
        else
            return $arr[floor($n/2)];
    }

    public function moda($arr){
        $val=array_count_values($arr);
        arsort($val);
        return key($val);
    }
}
?>