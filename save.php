<?php
$file = 'data.json';
$data = [];
if(file_exists($file)){
  $data = json_decode(file_get_contents($file), true);
  if(!is_array($data)) $data = [];
}
$name = $_POST['name'] ?? '';
$status = $_POST['status'] ?? '';
if($name){
  $data[] = ['name'=>$name, 'status'=>$status];
  file_put_contents($file, json_encode($data));
}
?>