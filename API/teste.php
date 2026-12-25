<?php

function testeAjax(){
  global $msg, $data, $TF, $classe;
  $data = []; $msg = ""; $TF = false; $classe = "danger";
  try{
    $data = "Olá" . $_POST["nome"];
    $TF = true;
    $msg = "Olá" . $_POST["nome"];
    $classe = "success";
  }catch(Exception $e ){
    $msg = "Erro: " . $e->getMessage();
    $classe = "danger";
    $TF = false;
  }
  
  return['$data' => $data, '$msg'=>$msg,'$TF'=>$TF, '$classe'=>$classe];
}