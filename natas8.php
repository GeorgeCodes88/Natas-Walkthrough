<?php
$encodedSecret = "3d3d516343746d4d6d6c315669563362";

function decode_secret_bix2hex($encodedSecret) {
    $decodedSecret = hex2bin($encodedSecret);
    return $decodedSecret;
}

function decode_secret_base64($encodedSecret) {
    $decodedSecret = base64_decode($encodedSecret);
    return $decodedSecret;
}

$decodedbin2hex = decode_secret_bix2hex($encodedSecret);
$decodedstr = strrev($decodedbin2hex);
$decodedSecret = decode_secret_base64($decodedstr);
echo "Decoded Secret: " . $decodedSecret;

?>

