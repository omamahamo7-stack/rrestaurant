<?php

function base64url_encode($data){
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function createJWT($payload,$secret){

    $header = [
        "alg"=>"HS256",
        "typ"=>"JWT"
    ];

    $header = base64url_encode(json_encode($header));
    $payload = base64url_encode(json_encode($payload));

    $signature = hash_hmac(
        'sha256',
        "$header.$payload",
        $secret,
        true
    );

    $signature = base64url_encode($signature);

    return "$header.$payload.$signature";
}

function verifyJWT($jwt,$secret){

    $parts = explode('.',$jwt);

    if(count($parts)!=3){
        return false;
    }

    list($header,$payload,$signature) = $parts;

    $valid = base64url_encode(
        hash_hmac(
            'sha256',
            "$header.$payload",
            $secret,
            true
        )
    );

    if($signature !== $valid){
        return false;
    }

    return json_decode(
        base64_decode(
            strtr($payload,'-_','+/')
        ),
        true
    );
}
?>