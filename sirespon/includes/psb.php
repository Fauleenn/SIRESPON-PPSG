<?php

function psbDibuka($db)
{
    $data = $db->get("pengaturan", [
        "nama_pengaturan" => "status_psb"
    ]);

    return ($data["nilai_pengaturan"] ?? "Ditutup") === "Dibuka";
}