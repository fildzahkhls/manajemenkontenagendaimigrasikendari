<?php
function require_status($current_status, $allowed_statuses)
{
    if (is_string($allowed_statuses)) {
        $allowed_statuses = [$allowed_statuses];
    }

    if (!in_array($current_status, $allowed_statuses)) {
        http_response_code(403);
        die('Aksi tidak diizinkan pada status ini');
    }
}

/**
 * Mapping status → role yang boleh aksi
 */
function can_act_on_status($role, $status): bool
{
    $matrix = [
        'pegawai' => [
            'draft',
            'revision_kasubsi',
            'revision_kasi',
        ],
        'kasubsi' => [
            'draft',
            'revision_kasubsi',
        ],
        'kasi' => [
            'approved_kasubsi',
            'revision_kasi',
        ],
        'kakanim' => [
            'video_approved_kasi',
        ],
    ];

    return isset($matrix[$role]) && in_array($status, $matrix[$role]);
}


function can_approve_script(string $role, array $script): bool
{
    // harus status revisi dulu
    if ($role === 'kasubsi' && $script['status'] === 'revision_kasubsi') {
        return $script['updated_at'] > $script['revision_at'];
    }

    if ($role === 'kasi' && $script['status'] === 'revision_kasi') {
        return $script['updated_at'] > $script['revision_at'];
    }

    // approve pertama
    if ($role === 'kasubsi' && $script['status'] === 'draft') {
        return true;
    }

    if ($role === 'kasi' && $script['status'] === 'approved_kasubsi') {
        return true;
    }

    return false;
}



function can_upload_video(string $role, array $script, ?array $video): bool
{
    // hanya pegawai
    if ($role !== 'pegawai') {
        return false;
    }

    // script HARUS approved kasi
    if ($script['status'] !== 'approved_kasi') {
        return false;
    }

    // belum ada video → boleh upload pertama
    if (!$video) {
        return true;
    }

    // boleh upload ulang jika status revisi / draft
    return in_array($video['status'], [
        'draft',
        'revision_kasubsi',
        'revision_kasi',
        'revision_kakanim'
    ]);
}



function can_approve_video(string $role, array $video): bool
{
    // setelah revisi → tunggu pegawai upload ulang
    if ($role === 'kasubsi' && $video['status'] === 'revision_kasubsi') {
        return $video['updated_at'] > $video['revision_at'];
    }

    if ($role === 'kasi' && $video['status'] === 'revision_kasi') {
        return $video['updated_at'] > $video['revision_at'];
    }
    if ($role === 'kakanim' && $video['status'] === 'revision_kakanim') {
        return $video['updated_at'] > $video['revision_at'];
    }

    if ($role === 'kasubsi' && $video['status'] === 'draft') {
        return true;
    }

    if ($role === 'kasi' && $video['status'] === 'approved_kasubsi') {
        return true;
    }
    if ($role === 'kakanim' && $video['status'] === 'approved_kasi') {
        return true;
    }

    return false;
}
