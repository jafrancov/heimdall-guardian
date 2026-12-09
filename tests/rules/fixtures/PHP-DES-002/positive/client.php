<?php
// Real shape: a helper that decodes client data and rebuilds objects.
function client_data($b64) {
    return unserialize(base64_decode($b64));
}

class SessionStore {
    public function load($raw) {
        return unserialize($raw);
    }

    public function load_inflated($blob) {
        $plain = gzuncompress(urldecode($blob));
        return unserialize($plain);
    }

    public function load_partial($raw) {
        // Allowing some classes still instantiates objects.
        return unserialize($raw, ['allowed_classes' => ['Cart']]);
    }
}

function restore_state($state) {
    return unserialize($state, array('max_depth' => 4));
}
