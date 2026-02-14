<?php
if(function_exists('curl_version')){
    echo "CURL AKTIF";
}else{
    echo "CURL TIDAK AKTIF";
}
