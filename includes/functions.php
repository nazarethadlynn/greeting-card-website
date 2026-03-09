<?php

function generateCode($length=6){

return substr(str_shuffle("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"),0,$length);

}